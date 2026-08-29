<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Supplier;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $data['header_title'] = 'Purchase List';
        
        $query = Purchase::with('supplier')->orderBy('id', 'desc');

        if (!empty($request->id)) {
            $query->where('id', '=', $request->id);
        }
        if (!empty($request->supplier_name)) {
            $query->whereHas('supplier', function($q) use ($request) {
                $q->where('supplier_name', 'like', '%' . $request->supplier_name . '%');
            });
        }
        if (!empty($request->total_item)) {
            $query->where('total_item', '=', $request->total_item);
        }
        if (!empty($request->price)) {
            $query->where('price', '=', $request->price);
        }
        if (!empty($request->discount)) {
            $query->where('discount', '=', $request->discount);
        }

        $data['purchases'] = $query->paginate(10);
        $data['total_all_items'] = $query->sum('total_item');
        $data['total_all_price'] = $query->sum('price');
        $data['total_all_discount'] = $query->sum('discount'); // assuming sum of percentage or value
        $data['total_all_net_discount'] = $query->sum('net_discount');
        $data['total_all_final_price'] = $query->sum('total_price');

        return view('admin.purchase.list', $data);
    }

    public function create()
    {
        $data['header_title'] = 'Add Purchase';
        $data['suppliers'] = Supplier::orderBy('supplier_name', 'asc')->get();
        return view('admin.purchase.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required',
        ]);

        $purchase = Purchase::create($request->all());

        return redirect()->route('admin.purchase.list')->with('success', 'Purchase created successfully.');
    }

    public function edit($id)
    {
        $data['header_title'] = 'Edit Purchase';
        $data['purchase'] = Purchase::findOrFail($id);
        $data['suppliers'] = Supplier::orderBy('supplier_name', 'asc')->get();
        return view('admin.purchase.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'supplier_id' => 'required',
        ]);

        $purchase = Purchase::findOrFail($id);
        $purchase->update($request->all());

        return redirect()->route('admin.purchase.list')->with('success', 'Purchase updated successfully.');
    }

    public function delete($id)
    {
        $purchase = Purchase::findOrFail($id);
        $purchase->purchaseDetails()->delete(); // cascade delete
        $purchase->delete();

        return redirect()->back()->with('success', 'Purchase deleted successfully.');
    }

    public function bulkAction(Request $request)
    {
        if ($request->bulk_action == 'delete' && !empty($request->ids)) {
            $purchases = Purchase::whereIn('id', $request->ids)->get();
            foreach ($purchases as $purchase) {
                $purchase->purchaseDetails()->delete();
                $purchase->delete();
            }
            return redirect()->back()->with('success', 'Selected purchases deleted successfully.');
        }

        return redirect()->back()->with('error', 'Please select an action and at least one item.');
    }
}
