<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\SalesReturn;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function profitLoss(Request $request)
    {
        $start_date = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $end_date = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Parse dates for inclusive filtering
        $start = Carbon::parse($start_date)->startOfDay();
        $end = Carbon::parse($end_date)->endOfDay();

        // 1. Total Sales
        $totalSales = Sale::whereBetween('created_at', [$start, $end])
            ->where('accepted', 'Yes')
            ->sum('total_price');

        // 2. Cost of Goods Sold (COGS)
        $cogs = DB::table('sale_details')
            ->join('sales', 'sale_details.sales_id', '=', 'sales.id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->whereBetween('sales.created_at', [$start, $end])
            ->where('sales.accepted', 'Yes')
            ->sum(DB::raw('sale_details.amount * products.purchase_price'));

        // 3. Gross Profit
        $grossProfit = $totalSales - $cogs;

        // 4. Total Expenses
        $totalExpenses = Expense::whereBetween('created_at', [$start, $end])
            ->sum('amount');

        // 5. Total Sales Returns
        $totalReturns = SalesReturn::whereBetween('created_at', [$start, $end])
            ->sum('total_return_amount');

        // 6. Net Profit
        $netProfit = $grossProfit - $totalExpenses - $totalReturns;

        return view('admin.report.profit_loss', compact(
            'start_date', 
            'end_date',
            'totalSales',
            'cogs',
            'grossProfit',
            'totalExpenses',
            'totalReturns',
            'netProfit'
        ));
    }
}
