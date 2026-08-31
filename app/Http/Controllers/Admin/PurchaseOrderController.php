<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $data['header_title'] = 'Purchase Orders';
        
        $query = Purchase::with('supplier')->where('type', 'order')->orderBy('id', 'desc');

        if (!empty($request->id)) {
            $query->where('id', '=', $request->id);
        }
        if (!empty($request->supplier_name)) {
            $query->whereHas('supplier', function($q) use ($request) {
                $q->where('supplier_name', 'like', '%' . $request->supplier_name . '%');
            });
        }
        if (!empty($request->status)) {
            $query->where('status', '=', $request->status);
        }

        $data['orders'] = $query->paginate(10);

        return view('admin.purchase_order.list', $data);
    }

    public function create()
    {
        $data['header_title'] = 'Create Purchase Order';
        $data['suppliers'] = Supplier::orderBy('supplier_name', 'asc')->get();
        return view('admin.purchase_order.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required',
        ]);

        $purchase = new Purchase();
        $purchase->type = 'order';
        $purchase->status = 'pending';
        $purchase->supplier_id = $request->supplier_id;
        $purchase->total_item = $request->total_item ?? 0;
        $purchase->price = $request->price ?? 0;
        $purchase->discount = $request->discount ?? 0;
        $purchase->net_discount = $request->net_discount ?? 0;
        $purchase->total_price = $request->total_price ?? 0;
        $purchase->due_amount = $purchase->total_price;
        $purchase->save();

        return redirect()->route('admin.purchase_order.list')->with('success', 'Purchase Order created successfully.');
    }

    public function approve($id)
    {
        $order = Purchase::findOrFail($id);
        
        if ($order->type != 'order' || $order->status != 'pending') {
            return redirect()->back()->with('error', 'Only pending orders can be approved.');
        }

        $order->status = 'approved';
        $order->save();

        return redirect()->back()->with('success', 'Purchase Order approved successfully.');
    }

    public function convertToPurchase($id)
    {
        $order = Purchase::with('purchaseDetails')->findOrFail($id);
        
        if ($order->type != 'order' || $order->status != 'approved') {
            return redirect()->back()->with('error', 'Only approved orders can be converted.');
        }

        // Convert to purchase
        $order->type = 'purchase';
        $order->status = 'completed';
        $order->save();

        // Add due to supplier
        $supplier = Supplier::find($order->supplier_id);
        if ($supplier) {
            $supplier->due_balance += $order->total_price;
            $supplier->save();
        }

        // Update inventory for all details
        foreach ($order->purchaseDetails as $detail) {
            $product = Product::find($detail->product_id);
            if ($product) {
                $product->stock += $detail->qty;
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'movement_type' => 'in',
                    'quantity' => $detail->qty,
                    'reference_type' => 'Purchase',
                    'reference_id' => $order->id,
                    'reason' => 'PO Converted to Purchase',
                    'created_by' => Auth::id(),
                ]);
            }
        }

        return redirect()->route('admin.purchase.list')->with('success', 'Purchase Order successfully converted to Purchase! Inventory and Supplier Due updated.');
    }
}
