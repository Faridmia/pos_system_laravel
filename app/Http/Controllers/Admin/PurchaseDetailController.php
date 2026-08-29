<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Product;

class PurchaseDetailController extends Controller
{
    public function index($purchase_id)
    {
        $data['header_title'] = 'Purchase Details';
        $data['purchase'] = Purchase::with('supplier')->findOrFail($purchase_id);
        $data['purchase_details'] = PurchaseDetail::with('product')->where('purchase_id', $purchase_id)->get();
        $data['products'] = Product::orderBy('name_product', 'asc')->get();

        return view('admin.purchase_detail.list', $data);
    }

    public function store(Request $request, $purchase_id)
    {
        $request->validate([
            'product_id' => 'required',
            'amount' => 'required|numeric',
            'purchase_price' => 'required|numeric',
        ]);

        $subtotal = $request->amount * $request->purchase_price;

        PurchaseDetail::create([
            'purchase_id' => $purchase_id,
            'product_id' => $request->product_id,
            'amount' => $request->amount,
            'purchase_price' => $request->purchase_price,
            'subtotal' => $subtotal
        ]);

        $this->updatePurchaseTotals($purchase_id);

        return redirect()->back()->with('success', 'Purchase Detail added successfully.');
    }

    public function edit($id)
    {
        $detail = PurchaseDetail::with('product')->findOrFail($id);
        $data['header_title'] = 'Edit Purchase Detail';
        $data['detail'] = $detail;
        $data['products'] = Product::orderBy('name_product', 'asc')->get();
        return view('admin.purchase_detail.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required',
            'amount' => 'required|numeric',
            'purchase_price' => 'required|numeric',
        ]);

        $detail = PurchaseDetail::findOrFail($id);
        $subtotal = $request->amount * $request->purchase_price;

        $detail->update([
            'product_id' => $request->product_id,
            'amount' => $request->amount,
            'purchase_price' => $request->purchase_price,
            'subtotal' => $subtotal
        ]);

        $this->updatePurchaseTotals($detail->purchase_id);

        return redirect()->route('admin.purchase_detail.list', $detail->purchase_id)->with('success', 'Purchase Detail updated successfully.');
    }

    public function delete($id)
    {
        $detail = PurchaseDetail::findOrFail($id);
        $purchase_id = $detail->purchase_id;
        $detail->delete();

        $this->updatePurchaseTotals($purchase_id);

        return redirect()->back()->with('success', 'Purchase Detail deleted successfully.');
    }

    private function updatePurchaseTotals($purchase_id)
    {
        $purchase = Purchase::findOrFail($purchase_id);
        $details = PurchaseDetail::where('purchase_id', $purchase_id)->get();

        $total_item = $details->sum('amount');
        $price = $details->sum('subtotal');

        // Keeping discount as is, calculating net_discount and total_price
        $discount_value = ($purchase->discount / 100) * $price;
        $net_discount = $discount_value;
        $total_price = $price - $net_discount;

        $purchase->update([
            'total_item' => $total_item,
            'price' => $price,
            'net_discount' => $net_discount,
            'total_price' => $total_price
        ]);
    }
}
