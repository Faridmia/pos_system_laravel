<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index()
    {
        $data['header_title'] = 'Coupon Management';
        $data['getRecord'] = Coupon::orderBy('id', 'desc')->paginate(20);
        return view('admin.coupons.list', $data);
    }

    public function add()
    {
        $data['header_title'] = 'Add New Coupon';
        return view('admin.coupons.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:coupons',
            'type' => 'required',
            'discount_value' => 'required|numeric',
            'usage_limit' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $coupon = new Coupon;
        $coupon->code = trim($request->code);
        $coupon->type = trim($request->type);
        $coupon->discount_value = trim($request->discount_value);
        $coupon->usage_limit = trim($request->usage_limit);
        $coupon->start_date = trim($request->start_date);
        $coupon->end_date = trim($request->end_date);
        $coupon->status = $request->status;
        $coupon->save();

        return redirect('admin/coupons')->with('success', 'Coupon successfully created');
    }

    public function edit($id)
    {
        $data['header_title'] = 'Edit Coupon';
        $data['getRecord'] = Coupon::findOrFail($id);
        return view('admin.coupons.edit', $data);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'code' => 'required|unique:coupons,code,'.$id,
            'type' => 'required',
            'discount_value' => 'required|numeric',
            'usage_limit' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $coupon = Coupon::findOrFail($id);
        $coupon->code = trim($request->code);
        $coupon->type = trim($request->type);
        $coupon->discount_value = trim($request->discount_value);
        $coupon->usage_limit = trim($request->usage_limit);
        $coupon->start_date = trim($request->start_date);
        $coupon->end_date = trim($request->end_date);
        $coupon->status = $request->status;
        $coupon->save();

        return redirect('admin/coupons')->with('success', 'Coupon successfully updated');
    }

    public function delete($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();
        return redirect()->back()->with('success', 'Coupon successfully deleted');
    }
}
