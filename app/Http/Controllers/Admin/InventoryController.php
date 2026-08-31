<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalStockValuation = Product::sum(DB::raw('stock * purchase_price'));
        $lowStockCount = Product::whereRaw('stock <= min_stock')->where('stock', '>', 0)->count();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();

        // Recent movements
        $recentMovements = StockMovement::with('product', 'user')
                            ->orderBy('id', 'desc')
                            ->limit(10)
                            ->get();

        return view('admin.inventory.dashboard', compact(
            'totalProducts', 
            'totalStockValuation', 
            'lowStockCount', 
            'outOfStockCount',
            'recentMovements'
        ));
    }

    public function stockIn(Request $request)
    {
        $query = StockMovement::with('product', 'user')->where('movement_type', 'in')->orderBy('id', 'desc');
        
        if (!empty($request->product_name)) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('name_product', 'like', '%' . $request->product_name . '%');
            });
        }
        
        $getRecord = $query->paginate(20);
        return view('admin.inventory.stock_in', compact('getRecord'));
    }

    public function stockOut(Request $request)
    {
        $query = StockMovement::with('product', 'user')->where('movement_type', 'out')->orderBy('id', 'desc');
        
        if (!empty($request->product_name)) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('name_product', 'like', '%' . $request->product_name . '%');
            });
        }

        $getRecord = $query->paginate(20);
        return view('admin.inventory.stock_out', compact('getRecord'));
    }

    public function adjustment()
    {
        $products = Product::orderBy('name_product', 'asc')->get();
        return view('admin.inventory.adjustment', compact('products'));
    }

    public function storeAdjustment(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|numeric',
            'adjustment_type' => 'required|in:add,subtract',
            'reason' => 'required|string'
        ]);

        DB::beginTransaction();
        try {
            $product = Product::findOrFail($request->product_id);
            
            $quantity = $request->quantity;
            if ($request->adjustment_type == 'subtract') {
                $quantity = -$quantity;
                if ($product->stock + $quantity < 0) {
                    return redirect()->back()->with('error', 'Cannot subtract more than available stock.');
                }
            }

            // Update Product Stock
            $product->stock += $quantity;
            $product->save();

            // Log Movement
            $movement = new StockMovement();
            $movement->product_id = $product->id;
            $movement->movement_type = 'adjustment';
            $movement->quantity = $quantity;
            $movement->reference_type = 'Manual';
            $movement->reason = $request->reason;
            $movement->created_by = Auth::id();
            $movement->save();

            DB::commit();
            return redirect()->back()->with('success', 'Stock adjusted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function history(Request $request)
    {
        $query = StockMovement::with('product', 'user')->orderBy('id', 'desc');

        if (!empty($request->product_name)) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('name_product', 'like', '%' . $request->product_name . '%');
            });
        }

        if (!empty($request->movement_type)) {
            $query->where('movement_type', '=', $request->movement_type);
        }

        if (!empty($request->start_date) && !empty($request->end_date)) {
            $query->whereDate('created_at', '>=', $request->start_date)
                  ->whereDate('created_at', '<=', $request->end_date);
        }

        $getRecord = $query->paginate(20);
        return view('admin.inventory.history', compact('getRecord'));
    }

    public function alerts()
    {
        // Products with stock <= min_stock but > 0
        $lowStock = Product::whereRaw('stock <= min_stock')->where('stock', '>', 0)->get();
        
        // Products with stock <= 0
        $outOfStock = Product::where('stock', '<=', 0)->get();

        return view('admin.inventory.alerts', compact('lowStock', 'outOfStock'));
    }

    public function ledger(Request $request)
    {
        $products = Product::orderBy('name_product', 'asc')->get();
        $getRecord = null;
        $selectedProduct = null;

        if (!empty($request->product_id)) {
            $selectedProduct = Product::find($request->product_id);
            $getRecord = StockMovement::with('user')
                            ->where('product_id', $request->product_id)
                            ->orderBy('id', 'asc') // Ascending to see flow
                            ->get();
        }

        return view('admin.inventory.ledger', compact('products', 'getRecord', 'selectedProduct'));
    }

    public function valuationReport(Request $request)
    {
        $query = Product::with('category', 'brand');
        
        if (!empty($request->category_id)) {
            $query->where('category_id', '=', $request->category_id);
        }

        $getRecord = $query->orderBy('name_product', 'asc')->get();
        
        $categories = \App\Models\Category::all();

        return view('admin.inventory.valuation', compact('getRecord', 'categories'));
    }

    public function openingStock()
    {
        $products = Product::orderBy('name_product', 'asc')->get();
        return view('admin.inventory.opening_stock', compact('products'));
    }

    public function storeOpeningStock(Request $request)
    {
        $request->validate([
            'opening_stock' => 'required|array'
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->opening_stock as $product_id => $qty) {
                if ($qty > 0) {
                    $product = Product::find($product_id);
                    if ($product) {
                        // Assume setting opening stock overwrites existing stock
                        $product->stock = $qty;
                        $product->save();

                        $movement = new StockMovement();
                        $movement->product_id = $product->id;
                        $movement->movement_type = 'opening';
                        $movement->quantity = $qty;
                        $movement->reference_type = 'Manual';
                        $movement->reason = 'Opening Stock Entry';
                        $movement->created_by = Auth::id();
                        $movement->save();
                    }
                }
            }
            DB::commit();
            return redirect()->back()->with('success', 'Opening stock successfully saved.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error saving opening stock.');
        }
    }
}
