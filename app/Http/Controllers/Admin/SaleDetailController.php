<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SaleDetail;

class SaleDetailController extends Controller
{
    public function index(Request $request)
    {
        $query = SaleDetail::with('product')->orderBy('id', 'desc');

        if (!empty($request->product_name)) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('name_product', 'like', '%' . $request->product_name . '%');
            });
        }
        
        if (!empty($request->selling_price)) {
            $query->where('selling_price', '=', $request->selling_price);
        }
        
        if (!empty($request->amount)) {
            $query->where('amount', '=', $request->amount);
        }
        
        if (!empty($request->discount)) {
            $query->where('discount', '=', $request->discount);
        }

        $getRecord = $query->paginate(20);
        
        return view('admin.sale_detail.list', compact('getRecord'));
    }

    public function edit($id)
    {
        $getRecord = SaleDetail::findOrFail($id);
        $products = \App\Models\Product::orderBy('name_product', 'asc')->get();
        return view('admin.sale_detail.edit', compact('getRecord', 'products'));
    }

    public function update(Request $request, $id)
    {
        $saleDetail = SaleDetail::findOrFail($id);
        $saleDetail->product_id = $request->product_id;
        $saleDetail->selling_price = $request->selling_price;
        $saleDetail->amount = $request->amount;
        $saleDetail->discount = $request->discount;
        $saleDetail->subtotal = $request->subtotal;
        $saleDetail->save();

        return redirect()->route('admin.sale_detail.list')->with('success', 'Sale Detail updated successfully');
    }

    public function delete($id)
    {
        // Single table delete by id
        $saleDetail = SaleDetail::findOrFail($id);
        $saleDetail->delete();

        return redirect()->route('admin.sale_detail.list')->with('success', 'Sale Detail successfully deleted');
    }
}
