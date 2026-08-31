<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard(Request $request)
    {
        $data['header_title'] = 'POS Dashboard';   
        
        $branchId = $request->get('branch_id');
        $data['branches'] = \App\Models\Branch::where('status', 1)->get();
        
        // Base Query Setup for filtering
        $saleQuery = clone \App\Models\Sale::query();
        $productQuery = clone \App\Models\Product::query();
        $memberQuery = clone \App\Models\Member::query();
        $expenseQuery = clone \App\Models\Expense::query();
        $supplierQuery = clone \App\Models\Supplier::query();

        if (\Auth::user()->branch_id === null && $branchId) {
            $saleQuery->where('branch_id', $branchId);
            $productQuery->where('branch_id', $branchId);
            $memberQuery->where('branch_id', $branchId);
            $expenseQuery->where('branch_id', $branchId);
            $supplierQuery->where('branch_id', $branchId);
        }

        // Metrics
        $data['total_sales'] = (clone $saleQuery)->count();
        $data['total_sales_amount'] = (clone $saleQuery)->sum('total_price');
        $data['total_sales_today'] = (clone $saleQuery)->today()->sum('total_price');
        $data['total_products'] = (clone $productQuery)->count();
        $data['total_members'] = (clone $memberQuery)->count();
        $data['total_expenses'] = (clone $expenseQuery)->sum('amount');
        $data['total_wallets'] = \App\Models\User::sum('wallets');
        $data['total_suppliers'] = (clone $supplierQuery)->count();
        
        // Product Bar Chart Data (Top 5 Products by selling price)
        $topProducts = (clone $productQuery)->orderBy('selling_price', 'desc')->limit(5)->get();
        $data['chart_labels'] = $topProducts->pluck('name_product');
        $data['chart_data'] = $topProducts->pluck('selling_price');

        // Recent Sales Table
        $data['recent_sales'] = (clone $saleQuery)->with(['member', 'user'])->orderBy('id', 'desc')->limit(5)->get();

        return view('admin.dashboard', $data);
    }
}
