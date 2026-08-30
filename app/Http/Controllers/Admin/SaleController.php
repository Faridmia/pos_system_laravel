<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Member;
use App\Models\User;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['member', 'user'])->orderBy('id', 'desc');

        if (!empty($request->id)) {
            $query->where('id', '=', $request->id);
        }

        if (!empty($request->member_name)) {
            $query->whereHas('member', function ($q) use ($request) {
                $q->where('name_member', 'like', '%' . $request->member_name . '%');
            });
        }

        if (!empty($request->total_item)) {
            $query->where('total_item', '=', $request->total_item);
        }

        if (!empty($request->accepted)) {
            $query->where('accepted', '=', $request->accepted);
        }

        if (!empty($request->username)) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->username . '%');
            });
        }

        $getRecord = $query->paginate(20);

        return view('admin.sale.list', compact('getRecord'));
    }

    public function create()
    {
        $members = Member::orderBy('name_member', 'asc')->get();
        $users = User::orderBy('name', 'asc')->get();
        return view('admin.sale.add', compact('members', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required',
            'total_item' => 'required|numeric',
            'total_price' => 'required|numeric',
            'discount' => 'required|numeric',
            'accepted' => 'required',
            'user_id' => 'required'
        ]);

        $sale = new Sale;
        $sale->member_id = $request->member_id;
        $sale->total_item = $request->total_item;
        $sale->total_price = $request->total_price;
        $sale->discount = $request->discount;
        $sale->accepted = $request->accepted;
        $sale->user_id = $request->user_id;
        $sale->save();

        return redirect()->route('admin.sale.list')->with('success', 'Sale successfully created');
    }

    public function edit($id)
    {
        $getRecord = Sale::findOrFail($id);
        $members = Member::orderBy('name_member', 'asc')->get();
        $users = User::orderBy('name', 'asc')->get();
        return view('admin.sale.edit', compact('getRecord', 'members', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'member_id' => 'required',
            'total_item' => 'required|numeric',
            'total_price' => 'required|numeric',
            'discount' => 'required|numeric',
            'accepted' => 'required',
            'user_id' => 'required'
        ]);

        $sale = Sale::findOrFail($id);
        $sale->member_id = $request->member_id;
        $sale->total_item = $request->total_item;
        $sale->total_price = $request->total_price;
        $sale->discount = $request->discount;
        $sale->accepted = $request->accepted;
        $sale->user_id = $request->user_id;
        $sale->save();

        return redirect()->route('admin.sale.list')->with('success', 'Sale successfully updated');
    }

    public function delete($id)
    {
        $sale = Sale::findOrFail($id);
        
        // Delete related records (multiple tables)
        SaleDetail::where('sales_id', $sale->id)->delete();
        
        $sale->delete();

        return redirect()->route('admin.sale.list')->with('success', 'Sale and related details successfully deleted');
    }

    public function truncate()
    {
        // Truncate deletes records for Multiple tables
        SaleDetail::truncate();
        Sale::truncate();
        
        return redirect()->route('admin.sale.list')->with('success', 'Sales and Sale Details tables truncated successfully');
    }

    public function details($id)
    {
        $sale = Sale::with(['member', 'user', 'sale_details.product'])->findOrFail($id);
        
        return view('admin.sale.details', compact('sale'));
    }
}
