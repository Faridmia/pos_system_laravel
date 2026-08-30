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
    public function dashboard()
    {
        $data['header_title'] = 'POS Dashboard';   
        
        // Metrics
        $data['total_sales'] = \App\Models\Sale::count();
        $data['total_sales_amount'] = \App\Models\Sale::sum('total_price');
        $data['total_sales_today'] = \App\Models\Sale::today()->sum('total_price');
        $data['total_products'] = \App\Models\Product::count();
        $data['total_members'] = \App\Models\Member::count();
        $data['total_expenses'] = \App\Models\Expense::sum('amount');
        $data['total_wallets'] = \App\Models\User::sum('wallets');
        $data['total_suppliers'] = \App\Models\Supplier::count();
        
        // Product Bar Chart Data (Top 5 Products by selling price)
        $topProducts = \App\Models\Product::orderBy('selling_price', 'desc')->limit(5)->get();
        $data['chart_labels'] = $topProducts->pluck('name_product');
        $data['chart_data'] = $topProducts->pluck('selling_price');

        // Recent Sales Table
        $data['recent_sales'] = \App\Models\Sale::with(['member', 'user'])->orderBy('id', 'desc')->limit(5)->get();

        return view('admin.dashboard', $data);
    }
}
