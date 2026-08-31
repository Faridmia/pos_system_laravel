<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CashRegister;
use App\Models\Sale;
use App\Models\ActivityLog;
use Auth;
use Carbon\Carbon;

class CashierShiftController extends Controller
{
    public function openShift(Request $request)
    {
        $request->validate([
            'opening_balance' => 'required|numeric'
        ]);

        $register = CashRegister::create([
            'user_id' => Auth::id(),
            'opened_at' => Carbon::now(),
            'opening_balance' => $request->opening_balance,
            'status' => 'open'
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Opened Register',
            'description' => 'Opened register with balance: $' . $request->opening_balance
        ]);

        return redirect()->back()->with('success', 'Register opened successfully. You can now use the POS.');
    }

    public function closeShiftForm()
    {
        $register = CashRegister::where('user_id', Auth::id())->where('status', 'open')->first();
        
        if (!$register) {
            return redirect('admin/pos')->with('error', 'No open register found.');
        }

        // Calculate expected closing balance
        // Opening + Cash Sales
        $cashSales = Sale::where('cash_register_id', $register->id)
            ->where('payment_method', 'cash')
            ->where('status', 'completed')
            ->sum('total_price'); // This should ideally be tendered_amount - change_amount but total_price minus discount plus tax is the final paid amount
            // Actually, we can sum the exact final payment.
        
        // Exact cash received:
        // We'll calculate total cash received:
        $sales = Sale::where('cash_register_id', $register->id)
            ->where('payment_method', 'cash')
            ->where('status', 'completed')
            ->get();
            
        $totalCashSales = 0;
        foreach($sales as $sale) {
            $totalCashSales += ($sale->total_price - $sale->discount + $sale->tax_amount);
        }

        $expectedBalance = $register->opening_balance + $totalCashSales;

        $data['header_title'] = 'Close Register';
        $data['register'] = $register;
        $data['cashSales'] = $totalCashSales;
        $data['expectedBalance'] = $expectedBalance;

        return view('admin.pos.close_register', $data);
    }

    public function closeShiftSubmit(Request $request)
    {
        $request->validate([
            'actual_closing_balance' => 'required|numeric'
        ]);

        $register = CashRegister::where('user_id', Auth::id())->where('status', 'open')->first();
        
        if (!$register) {
            return redirect('admin/pos')->with('error', 'No open register found.');
        }

        $sales = Sale::where('cash_register_id', $register->id)
            ->where('payment_method', 'cash')
            ->where('status', 'completed')
            ->get();
            
        $totalCashSales = 0;
        foreach($sales as $sale) {
            $totalCashSales += ($sale->total_price - $sale->discount + $sale->tax_amount);
        }

        $expectedBalance = $register->opening_balance + $totalCashSales;
        $actualBalance = $request->actual_closing_balance;
        $shortExcess = $actualBalance - $expectedBalance;

        $register->update([
            'closed_at' => Carbon::now(),
            'closing_balance' => $expectedBalance,
            'actual_closing_balance' => $actualBalance,
            'short_excess' => $shortExcess,
            'status' => 'closed',
            'notes' => $request->notes
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Closed Register',
            'description' => 'Closed register. Expected: $'.$expectedBalance.', Actual: $'.$actualBalance.', Short/Excess: $'.$shortExcess
        ]);

        return redirect('admin/pos')->with('success', 'Register closed successfully.');
    }

    // Reports
    public function closingReport()
    {
        $data['header_title'] = 'Cash Closing Report';
        $data['getRecord'] = CashRegister::orderBy('id', 'desc')->paginate(20);
        return view('admin.reports.cash_closing', $data);
    }

    public function cashierSalesReport()
    {
        $data['header_title'] = 'Cashier-wise Sales Report';
        $data['getRecord'] = CashRegister::with('user')->orderBy('id', 'desc')->paginate(20);
        
        // Calculate total sales for each register
        foreach($data['getRecord'] as $reg) {
            $reg->total_sales = Sale::where('cash_register_id', $reg->id)->where('status', 'completed')->sum(\DB::raw('total_price - discount + tax_amount'));
            $reg->total_orders = Sale::where('cash_register_id', $reg->id)->where('status', 'completed')->count();
        }
        
        return view('admin.reports.cashier_sales', $data);
    }
}
