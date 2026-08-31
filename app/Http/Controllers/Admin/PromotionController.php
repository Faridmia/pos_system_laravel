<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Promotion;
use App\Models\Category;
use App\Models\Product;
use App\Models\CustomerGroup;

class PromotionController extends Controller
{
    public function index()
    {
        $data['header_title'] = 'Promotional Campaigns';
        $data['getRecord'] = Promotion::orderBy('id', 'desc')->paginate(20);
        return view('admin.promotions.list', $data);
    }

    public function add()
    {
        $data['header_title'] = 'Add New Promotion';
        $data['categories'] = Category::all();
        $data['products'] = Product::all();
        $data['customerGroups'] = CustomerGroup::all();
        return view('admin.promotions.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'target_type' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $promo = new Promotion;
        $promo->name = trim($request->name);
        $promo->type = trim($request->type);
        $promo->discount_value = $request->discount_value ?? 0;
        $promo->buy_x = $request->buy_x;
        $promo->get_y = $request->get_y;
        $promo->target_type = trim($request->target_type);
        $promo->target_id = $request->target_id;
        $promo->customer_group_id = $request->customer_group_id;
        $promo->start_date = trim($request->start_date);
        $promo->end_date = trim($request->end_date);
        $promo->status = $request->status;
        $promo->save();

        return redirect('admin/promotions')->with('success', 'Promotion successfully created');
    }

    public function edit($id)
    {
        $data['header_title'] = 'Edit Promotion';
        $data['getRecord'] = Promotion::findOrFail($id);
        $data['categories'] = Category::all();
        $data['products'] = Product::all();
        $data['customerGroups'] = CustomerGroup::all();
        return view('admin.promotions.edit', $data);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'target_type' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $promo = Promotion::findOrFail($id);
        $promo->name = trim($request->name);
        $promo->type = trim($request->type);
        $promo->discount_value = $request->discount_value ?? 0;
        $promo->buy_x = $request->buy_x;
        $promo->get_y = $request->get_y;
        $promo->target_type = trim($request->target_type);
        $promo->target_id = $request->target_id;
        $promo->customer_group_id = $request->customer_group_id;
        $promo->start_date = trim($request->start_date);
        $promo->end_date = trim($request->end_date);
        $promo->status = $request->status;
        $promo->save();

        return redirect('admin/promotions')->with('success', 'Promotion successfully updated');
    }

    public function delete($id)
    {
        $promo = Promotion::findOrFail($id);
        $promo->delete();
        return redirect()->back()->with('success', 'Promotion successfully deleted');
    }
}
