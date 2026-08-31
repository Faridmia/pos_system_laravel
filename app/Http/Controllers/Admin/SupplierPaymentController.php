<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use Illuminate\Support\Facades\Auth;

class SupplierPaymentController extends Controller
{
    public function dues(Request $request)
    {
        $data['header_title'] = 'Supplier Dues';
        
        $query = Supplier::where('due_balance', '>', 0)->orderBy('due_balance', 'desc');
        $data['suppliers'] = $query->paginate(10);
        $data['total_dues'] = Supplier::sum('due_balance');

        return view('admin.supplier_payment.dues', $data);
    }

    public function pay($id)
    {
        $data['header_title'] = 'Pay Supplier';
        $data['supplier'] = Supplier::findOrFail($id);
        return view('admin.supplier_payment.pay', $data);
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required'
        ]);

        $supplier = Supplier::findOrFail($request->supplier_id);
        
        if ($request->amount > $supplier->due_balance) {
            return redirect()->back()->with('error', 'Payment amount cannot exceed the due balance.');
        }

        // Record payment
        SupplierPayment::create([
            'supplier_id' => $supplier->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
            'created_by' => Auth::id()
        ]);

        // Reduce due balance
        $supplier->due_balance -= $request->amount;
        $supplier->save();

        return redirect()->route('admin.supplier_payment.dues')->with('success', 'Payment recorded successfully.');
    }

    public function history(Request $request)
    {
        $data['header_title'] = 'Supplier Payment History';
        $query = SupplierPayment::with(['supplier', 'creator'])->orderBy('id', 'desc');
        $data['payments'] = $query->paginate(15);
        return view('admin.supplier_payment.history', $data);
    }

    public function ledger($id)
    {
        $data['header_title'] = 'Supplier Ledger';
        $data['supplier'] = Supplier::findOrFail($id);
        
        // Fetch purchases
        $purchases = \App\Models\Purchase::where('supplier_id', $id)
            ->where('type', 'purchase')
            ->select('id', 'total_price as amount', 'created_at as date')
            ->selectRaw("'purchase' as type, 'Purchase #' as description");
            
        // Fetch returns
        $returns = \App\Models\PurchaseReturn::where('supplier_id', $id)
            ->where('refund_type', 'due_adjustment')
            ->select('id', 'total_return_amount as amount', 'return_date as date')
            ->selectRaw("'return' as type, 'Return Adjustment' as description");
            
        // Fetch payments
        $payments = SupplierPayment::where('supplier_id', $id)
            ->select('id', 'amount', 'payment_date as date')
            ->selectRaw("'payment' as type, 'Payment via ' as description");
            
        $data['ledger'] = collect($purchases->get())
            ->merge($returns->get())
            ->merge($payments->get())
            ->sortBy('date');

        return view('admin.supplier_payment.ledger', $data);
    }

    public function dueReport()
    {
        $data['header_title'] = 'Supplier Due Report';
        $data['suppliers'] = Supplier::where('due_balance', '>', 0)->get();
        return view('admin.supplier_payment.due_report', $data);
    }
}
