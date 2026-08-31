<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnDetail;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseReturnController extends Controller
{
    public function index(Request $request)
    {
        $data['header_title'] = 'Purchase Returns';
        $query = PurchaseReturn::with(['supplier', 'creator'])->orderBy('id', 'desc');
        $data['returns'] = $query->paginate(15);
        return view('admin.purchase_return.list', $data);
    }

    public function create($purchase_id = null)
    {
        $data['header_title'] = 'Process Purchase Return';
        $data['purchase'] = null;
        
        if ($purchase_id) {
            $data['purchase'] = Purchase::with(['supplier', 'purchaseDetails.product'])->where('type', 'purchase')->findOrFail($purchase_id);
        }
        
        $data['purchases'] = Purchase::where('type', 'purchase')->orderBy('id', 'desc')->get();
        
        return view('admin.purchase_return.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'return_date' => 'required|date',
            'refund_type' => 'required',
            'items' => 'required|array',
        ]);

        $purchase = Purchase::findOrFail($request->purchase_id);
        
        DB::beginTransaction();
        try {
            $total_return = 0;

            $purchaseReturn = PurchaseReturn::create([
                'purchase_id' => $purchase->id,
                'supplier_id' => $purchase->supplier_id,
                'return_date' => $request->return_date,
                'refund_type' => $request->refund_type,
                'notes' => $request->notes,
                'total_return_amount' => 0, // Calculate below
                'created_by' => Auth::id()
            ]);

            foreach ($request->items as $item) {
                if (!empty($item['return_qty']) && $item['return_qty'] > 0) {
                    $qty = $item['return_qty'];
                    $price = $item['unit_price'];
                    $line_total = $qty * $price;
                    $total_return += $line_total;

                    PurchaseReturnDetail::create([
                        'purchase_return_id' => $purchaseReturn->id,
                        'product_id' => $item['product_id'],
                        'return_quantity' => $qty,
                        'unit_price' => $price,
                        'total_price' => $line_total
                    ]);

                    // Update Stock (Decrease)
                    $product = Product::find($item['product_id']);
                    if ($product) {
                        $product->stock -= $qty;
                        $product->save();

                        StockMovement::create([
                            'product_id' => $product->id,
                            'movement_type' => 'out',
                            'quantity' => -$qty,
                            'reference_type' => 'Purchase Return',
                            'reference_id' => $purchaseReturn->id,
                            'reason' => 'Returned to Supplier',
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            }

            if ($total_return == 0) {
                DB::rollBack();
                return redirect()->back()->with('error', 'No items selected for return.');
            }

            $purchaseReturn->total_return_amount = $total_return;
            $purchaseReturn->save();

            // Handle Refund
            if ($request->refund_type == 'due_adjustment') {
                $supplier = Supplier::find($purchase->supplier_id);
                if ($supplier) {
                    $supplier->due_balance -= $total_return;
                    $supplier->save();
                }
            }
            // If 'cash', we assume the supplier gave cash back and we might update the till/wallet in a real scenario, but for now we do nothing to dues.

            DB::commit();
            return redirect()->route('admin.purchase_return.list')->with('success', 'Purchase Return processed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error processing return: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $data['header_title'] = 'Purchase Return Details';
        $data['return'] = PurchaseReturn::with(['supplier', 'creator', 'details.product'])->findOrFail($id);
        return view('admin.purchase_return.show', $data);
    }
}
