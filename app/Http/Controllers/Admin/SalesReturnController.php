<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\SalesReturn;
use App\Models\SalesReturnDetail;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalesReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = SalesReturn::with('sale.member')->orderBy('id', 'desc');

        if (!empty($request->return_id)) {
            $query->where('id', '=', $request->return_id);
        }
        if (!empty($request->sale_id)) {
            $query->where('sale_id', '=', $request->sale_id);
        }
        if (!empty($request->start_date) && !empty($request->end_date)) {
            $query->whereBetween('return_date', [$request->start_date, $request->end_date]);
        }

        $getRecord = $query->paginate(20);

        return view('admin.sales_return.index', compact('getRecord'));
    }

    public function create()
    {
        return view('admin.sales_return.create');
    }

    public function search(Request $request)
    {
        $request->validate(['sale_id' => 'required|numeric']);
        
        $sale = Sale::find($request->sale_id);
        
        if (!$sale) {
            return redirect()->back()->with('error', 'Invoice ID not found.');
        }

        return redirect()->route('admin.sales_return.show', $sale->id);
    }

    public function show($id)
    {
        $sale = Sale::with(['member', 'user', 'sale_details.product'])->findOrFail($id);
        return view('admin.sales_return.process', compact('sale'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'return_quantity' => 'required|array',
            'refund_method' => 'required|in:cash,credit',
            'note' => 'nullable|string'
        ]);

        $sale = Sale::with('sale_details')->findOrFail($id);
        $returnQuantities = $request->return_quantity;
        
        $totalRefundAmount = 0;
        $itemsToReturn = [];

        // Validate quantities
        foreach ($sale->sale_details as $detail) {
            if (isset($returnQuantities[$detail->id]) && $returnQuantities[$detail->id] > 0) {
                $qty = $returnQuantities[$detail->id];
                $maxReturnable = $detail->amount - $detail->returned_quantity;

                if ($qty > $maxReturnable) {
                    return redirect()->back()->with('error', 'Cannot return more than purchased quantity for product: ' . ($detail->product ? $detail->product->name_product : 'Unknown'));
                }

                $subtotal = $qty * $detail->selling_price;
                // If there's a discount on the line item, we should factor it in, but for simplicity assuming price after discount or simple price
                // We'll calculate refund based on unit price (selling_price) * qty
                
                $totalRefundAmount += $subtotal;

                $itemsToReturn[] = [
                    'detail' => $detail,
                    'qty' => $qty,
                    'subtotal' => $subtotal
                ];
            }
        }

        if (empty($itemsToReturn)) {
            return redirect()->back()->with('error', 'No items selected for return.');
        }

        DB::beginTransaction();
        try {
            // Create Return Record
            $salesReturn = new SalesReturn();
            $salesReturn->sale_id = $sale->id;
            $salesReturn->return_date = date('Y-m-d');
            $salesReturn->total_return_amount = $totalRefundAmount;
            $salesReturn->refund_method = $request->refund_method;
            $salesReturn->note = $request->note;
            $salesReturn->created_by = Auth::id();
            $salesReturn->save();

            $allFullyReturned = true;
            $anyReturned = false;

            foreach ($itemsToReturn as $item) {
                // Update Sale Detail
                $detail = $item['detail'];
                $detail->returned_quantity += $item['qty'];
                $detail->save();

                // Create Return Detail
                $returnDetail = new SalesReturnDetail();
                $returnDetail->sales_return_id = $salesReturn->id;
                $returnDetail->sale_detail_id = $detail->id;
                $returnDetail->product_id = $detail->product_id;
                $returnDetail->return_quantity = $item['qty'];
                $returnDetail->unit_price = $detail->selling_price;
                $returnDetail->return_subtotal = $item['subtotal'];
                $returnDetail->save();

                // Check if all items in the invoice are fully returned
                if ($detail->returned_quantity < $detail->amount) {
                    $allFullyReturned = false;
                }
                if ($detail->returned_quantity > 0) {
                    $anyReturned = true;
                }
            }

            // Update Sale Status
            $allDetails = SaleDetail::where('sales_id', $sale->id)->get();
            $allFullyReturned = true;
            foreach ($allDetails as $d) {
                if ($d->returned_quantity < $d->amount) {
                    $allFullyReturned = false;
                    break;
                }
            }

            $sale->return_status = $allFullyReturned ? 'full' : 'partial';
            $sale->save();

            // Handle Refund
            if ($request->refund_method == 'credit' && $sale->member_id) {
                $member = Member::find($sale->member_id);
                if ($member) {
                    $member->wallet_balance += $totalRefundAmount;
                    $member->save();
                }
            }

            DB::commit();
            return redirect()->route('admin.sales_return.index')->with('success', 'Sales return processed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function report(Request $request)
    {
        $query = SalesReturn::with('sale.member')->orderBy('return_date', 'desc');

        if (!empty($request->start_date) && !empty($request->end_date)) {
            $query->whereBetween('return_date', [$request->start_date, $request->end_date]);
        }
        
        if (!empty($request->refund_method)) {
            $query->where('refund_method', '=', $request->refund_method);
        }

        $getRecord = $query->get();

        return view('admin.sales_return.report', compact('getRecord'));
    }
}
