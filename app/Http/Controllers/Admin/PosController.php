<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;
use App\Models\Member;
use App\Models\Sale;
use App\Models\SaleDetail;
use Cart; // darryldecode/cart

class PosController extends Controller
{
    public function index(Request $request)
    {
        // Enforce Shift Management
        $activeRegister = \App\Models\CashRegister::where('user_id', \Auth::id())->where('status', 'open')->first();
        if (!$activeRegister) {
            $data['header_title'] = 'Open Cash Register';
            return view('admin.pos.open_register', $data);
        }

        $categories = Category::orderBy('category_name', 'asc')->get();
        $members = Member::orderBy('name_member', 'asc')->get();
        
        $query = Product::orderBy('id', 'desc');
        
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }
        
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('name_product', 'like', '%'.$request->search.'%')
                  ->orWhere('product_code', 'like', '%'.$request->search.'%');
            });
        }
        
        $products = $query->paginate(12);

        // Evaluate promotions to update session Cart Conditions based on current cart items
        $this->evaluatePromotions($request);

        $cartItems = Cart::getContent();
        $holdSales = Sale::where('status', 'hold')->orderBy('id', 'desc')->get();

        return view('admin.pos.index', compact('categories', 'products', 'members', 'cartItems', 'holdSales', 'activeRegister'));
    }

    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->id);
        
        // Stock Validation
        if ($product->stock <= 0) {
            return response()->json(['success' => false, 'message' => 'Product is out of stock!']);
        }
        
        // Calculate price after discount if product has discount
        $price = $product->selling_price;
        if ($product->discount > 0) {
            $price = $price - ($price * ($product->discount / 100));
        }

        Cart::add(array(
            'id' => $product->id,
            'name' => $product->name_product,
            'price' => $price,
            'quantity' => 1,
            'attributes' => array(
                'original_price' => $product->selling_price,
                'discount' => $product->discount,
                'image' => $product->image
            )
        ));

        return response()->json(['success' => true, 'message' => 'Product added to cart', 'cart_count' => Cart::getTotalQuantity()]);
    }

    public function updateCart(Request $request)
    {
        Cart::update($request->id, array(
          'quantity' => array(
              'relative' => false,
              'value' => $request->quantity
          ),
        ));
        
        return response()->json(['success' => true, 'message' => 'Cart updated']);
    }

    public function removeCart(Request $request)
    {
        Cart::remove($request->id);
        return response()->json(['success' => true, 'message' => 'Product removed']);
    }

    public function applyDiscount(Request $request)
    {
        $discountValue = $request->discount; // percentage
        $condition = new \Darryldecode\Cart\CartCondition(array(
            'name' => 'Discount',
            'type' => 'discount',
            'target' => 'subtotal', 
            'value' => '-'.$discountValue.'%',
        ));
        
        Cart::condition($condition);
        return response()->json(['success' => true, 'message' => 'Discount applied']);
    }

    public function applyTax(Request $request)
    {
        $taxValue = $request->tax; // percentage
        $condition = new \Darryldecode\Cart\CartCondition(array(
            'name' => 'Tax',
            'type' => 'tax',
            'target' => 'subtotal',
            'value' => '+'.$taxValue.'%',
        ));
        
        Cart::condition($condition);
        return response()->json(['success' => true, 'message' => 'Tax applied']);
    }

    public function applyCoupon(Request $request)
    {
        $code = trim($request->code);
        $coupon = \App\Models\Coupon::where('code', $code)
            ->where('status', 1)
            ->where('start_date', '<=', date('Y-m-d'))
            ->where('end_date', '>=', date('Y-m-d'))
            ->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired coupon code']);
        }

        if ($coupon->used_count >= $coupon->usage_limit) {
            return response()->json(['success' => false, 'message' => 'Coupon usage limit reached']);
        }

        $condition = new \Darryldecode\Cart\CartCondition(array(
            'name' => 'Coupon: ' . $coupon->code,
            'type' => 'coupon',
            'target' => 'subtotal',
            'value' => $coupon->type == 'percentage' ? '-'.$coupon->discount_value.'%' : '-'.$coupon->discount_value,
        ));
        
        \Cart::condition($condition);
        return response()->json(['success' => true, 'message' => 'Coupon applied successfully']);
    }

    public function evaluatePromotions(Request $request)
    {
        $member_id = $request->member_id ?? 0;
        
        if ($request->has('member_id')) {
            session(['pos_member_id' => $member_id]);
        } else {
            $member_id = session('pos_member_id', 0);
        }

        $member = \App\Models\Member::find($member_id);
        $customer_group_id = $member ? $member->customer_group_id : null;

        // Keep Tax and Coupon conditions, remove previous Promo conditions
        $conditions = \Cart::getConditions();
        foreach($conditions as $cond) {
            if ($cond->getType() == 'promo' || $cond->getName() == 'Discount') {
                \Cart::removeCartCondition($cond->getName());
            }
        }
        
        $promotions = \App\Models\Promotion::where('status', 1)
            ->where('start_date', '<=', date('Y-m-d'))
            ->where('end_date', '>=', date('Y-m-d'))
            ->where(function($q) use ($customer_group_id) {
                $q->whereNull('customer_group_id')
                  ->orWhere('customer_group_id', $customer_group_id);
            })
            ->get();

        $totalPromoDiscount = 0;
        
        foreach (\Cart::getContent() as $item) {
            $product = \App\Models\Product::find($item->id);
            if(!$product) continue;
            
            $itemDiscount = 0;
            
            // Apply base product discount if exists
            if ($product->discount > 0) {
                $itemDiscount += ($item->price * $product->discount / 100) * $item->quantity;
            }
            
            // Check for applicable promotions for this item (Only take the highest discount)
            $bestPromoDiscount = 0;
            foreach ($promotions as $promo) {
                $apply = false;
                if ($promo->target_type == 'all_products') {
                    $apply = true;
                } elseif ($promo->target_type == 'product' && $promo->target_id == $product->id) {
                    $apply = true;
                } elseif ($promo->target_type == 'category' && $promo->target_id == $product->category_id) {
                    $apply = true;
                }

                if ($apply) {
                    $currentPromoDiscount = 0;
                    if ($promo->type == 'percentage') {
                        $currentPromoDiscount = ($item->price * $promo->discount_value / 100) * $item->quantity;
                    } elseif ($promo->type == 'fixed') {
                        $currentPromoDiscount = $promo->discount_value * $item->quantity;
                    } elseif ($promo->type == 'buy_x_get_y') {
                        if ($item->quantity >= $promo->buy_x) {
                            $freeItems = floor($item->quantity / ($promo->buy_x + $promo->get_y)) * $promo->get_y;
                            $currentPromoDiscount = $freeItems * $item->price;
                        }
                    }
                    if ($currentPromoDiscount > $bestPromoDiscount) {
                        $bestPromoDiscount = $currentPromoDiscount;
                    }
                }
            }
            
            // Combine base product discount with best promo discount
            $totalPromoDiscount += $itemDiscount + $bestPromoDiscount;
        }

        if ($totalPromoDiscount > 0) {
            $condition = new \Darryldecode\Cart\CartCondition(array(
                'name' => 'Discount',
                'type' => 'promo',
                'target' => 'subtotal',
                'value' => '-'.$totalPromoDiscount,
            ));
            \Cart::condition($condition);
        }

        return response()->json([
            'success' => true,
            'subtotal' => \Cart::getSubTotal(),
            'total' => \Cart::getTotal(),
            'promo_discount' => $totalPromoDiscount
        ]);
    }

    public function holdCart(Request $request)
    {
        if (Cart::isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Cart is empty']);
        }

        $sale = new Sale;
        $sale->member_id = $request->member_id ?? 0;
        $sale->total_item = Cart::getTotalQuantity();
        $sale->total_price = Cart::getTotal();
        $sale->status = 'hold';
        $sale->user_id = \Auth::id();
        $sale->save();

        foreach (Cart::getContent() as $item) {
            $saleDetail = new SaleDetail;
            $saleDetail->sales_id = $sale->id;
            $saleDetail->product_id = $item->id;
            $saleDetail->price = $item->price;
            $saleDetail->qty = $item->quantity;
            $saleDetail->total_price = $item->price * $item->quantity;
            $saleDetail->save();
        }

        Cart::clear();
        Cart::clearCartConditions();

        return response()->json(['success' => true, 'message' => 'Sale put on hold']);
    }

    public function resumeCart($id)
    {
        $sale = Sale::findOrFail($id);
        
        if ($sale->status != 'hold') {
            return redirect()->back()->with('error', 'Sale is not on hold');
        }

        Cart::clear();
        Cart::clearCartConditions();

        $saleDetails = SaleDetail::where('sales_id', $sale->id)->get();
        
        foreach ($saleDetails as $detail) {
            $product = Product::find($detail->product_id);
            Cart::add(array(
                'id' => $product->id,
                'name' => $product->name_product,
                'price' => $detail->price,
                'quantity' => $detail->qty,
                'attributes' => array(
                    'original_price' => $product->selling_price,
                    'discount' => $product->discount,
                    'image' => '' 
                )
            ));
        }

        // Delete the hold record
        SaleDetail::where('sales_id', $sale->id)->delete();
        $sale->delete();

        return redirect()->route('admin.pos.index')->with('success', 'Sale resumed');
    }

    public function checkout(Request $request)
    {
        if (Cart::isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Cart is empty']);
        }

        $sale = new Sale;
        $sale->member_id = $request->member_id ?? 0; // 0 for Walk-in Customer
        $sale->total_item = Cart::getTotalQuantity();
        $sale->total_price = Cart::getTotal();
        
        // Calculate total discount from condition if applied
        $discountCondition = Cart::getCondition('Discount');
        $sale->discount = $discountCondition ? $discountCondition->getCalculatedValue(Cart::getSubTotal()) : 0;
        
        // Handle Loyalty Points Redemption
        $redeemDiscount = 0;
        $setting = \App\Models\Setting::first();
        if ($request->member_id > 0 && $request->redeem_points > 0) {
            $member = Member::find($request->member_id);
            if ($member && $member->loyalty_points >= $request->redeem_points) {
                $redeemDiscount = $request->redeem_points * ($setting->point_value ?? 0.10);
                $sale->discount += $redeemDiscount; // Add to total discount
                
                // Deduct points
                $member->loyalty_points -= $request->redeem_points;
                $member->save();
                
                // We will create the transaction record after sale is saved
            }
        }

        // Calculate tax
        $taxCondition = Cart::getCondition('Tax');
        $sale->tax_amount = $taxCondition ? $taxCondition->getCalculatedValue(Cart::getSubTotal()) : 0;
        
        // Update Coupon Used Count
        $couponCondition = Cart::getCondition('Coupon: *'); // Wait, we can't search like this. Let's iterate conditions.
        foreach (Cart::getConditions() as $cond) {
            if ($cond->getType() == 'coupon') {
                $couponCode = str_replace('Coupon: ', '', $cond->getName());
                $coupon = \App\Models\Coupon::where('code', $couponCode)->first();
                if ($coupon) {
                    $coupon->used_count += 1;
                    $coupon->save();
                }
            }
        }
        
        $activeRegister = \App\Models\CashRegister::where('user_id', \Auth::id())->where('status', 'open')->first();
        if ($activeRegister) {
            $sale->cash_register_id = $activeRegister->id;
        }

        $sale->payment_method = $request->payment_method;
        $sale->tendered_amount = $request->tendered_amount;
        $sale->change_amount = $request->change_amount;
        $sale->status = 'completed';
        $sale->accepted = 'Yes';
        $sale->user_id = \Auth::id();
        $sale->save();

        session()->forget('pos_member_id');
        
        \App\Models\ActivityLog::create([
            'user_id' => \Auth::id(),
            'action' => 'Sale Completed',
            'description' => 'Processed sale #'.$sale->id.' for $'.$sale->total_price
        ]);

        if ($request->member_id > 0 && $request->redeem_points > 0 && isset($member) && $member->loyalty_points >= 0) {
            \App\Models\LoyaltyPointTransaction::create([
                'member_id' => $member->id,
                'points' => $request->redeem_points,
                'type' => 'redeem',
                'reference_type' => get_class($sale),
                'reference_id' => $sale->id
            ]);
        }
        
        // Calculate Earned Points
        if ($request->member_id > 0) {
            $finalTotal = $sale->total_price - $sale->discount + $sale->tax_amount;
            $earnedPoints = floor($finalTotal * ($setting->points_per_dollar ?? 0.10));
            
            if ($earnedPoints > 0) {
                $memberToAward = Member::find($request->member_id);
                $memberToAward->loyalty_points += $earnedPoints;
                $memberToAward->save();
                
                \App\Models\LoyaltyPointTransaction::create([
                    'member_id' => $memberToAward->id,
                    'points' => $earnedPoints,
                    'type' => 'earn',
                    'reference_type' => get_class($sale),
                    'reference_id' => $sale->id,
                    'expiry_date' => \Carbon\Carbon::now()->addDays($setting->point_expiry_days ?? 365)
                ]);
            }
        }

        $setting = \App\Models\Setting::first();

        foreach (Cart::getContent() as $item) {
            $remaining_qty = $item->quantity;
            $product = Product::find($item->id);
            
            if ($setting && $setting->module_pharmacy) {
                // FEFO Batch Deduction
                $batches = \App\Models\ProductBatch::where('product_id', $item->id)
                            ->where('stock', '>', 0)
                            ->orderBy('expiry_date', 'asc')
                            ->get();
                
                foreach ($batches as $batch) {
                    if ($remaining_qty <= 0) break;
                    
                    $deduct_qty = min($batch->stock, $remaining_qty);
                    $batch->stock -= $deduct_qty;
                    $batch->save();
                    
                    $saleDetail = new SaleDetail;
                    $saleDetail->sales_id = $sale->id;
                    $saleDetail->product_id = $item->id;
                    $saleDetail->selling_price = $item->price;
                    $saleDetail->amount = $deduct_qty;
                    $saleDetail->subtotal = $item->price * $deduct_qty;
                    $saleDetail->product_batch_id = $batch->id;
                    $saleDetail->save();
                    
                    $remaining_qty -= $deduct_qty;
                }
                
                // If there's still remaining qty (stock mismatch), just create a detail without batch
                if ($remaining_qty > 0) {
                    $saleDetail = new SaleDetail;
                    $saleDetail->sales_id = $sale->id;
                    $saleDetail->product_id = $item->id;
                    $saleDetail->selling_price = $item->price;
                    $saleDetail->amount = $remaining_qty;
                    $saleDetail->subtotal = $item->price * $remaining_qty;
                    $saleDetail->save();
                }
            } else {
                $saleDetail = new SaleDetail;
                $saleDetail->sales_id = $sale->id;
                $saleDetail->product_id = $item->id;
                $saleDetail->selling_price = $item->price;
                $saleDetail->amount = $item->quantity;
                $saleDetail->subtotal = $item->price * $item->quantity;
                $saleDetail->save();
            }

            // Deduct Main Stock
            if ($product) {
                $product->stock = $product->stock - $item->quantity;
                $product->save();
            }
        }

        Cart::clear();
        Cart::clearCartConditions();

        return response()->json(['success' => true, 'message' => 'Sale completed successfully', 'sale_id' => $sale->id]);
    }

    public function invoice($id)
    {
        $data['sale'] = Sale::with(['member', 'user', 'sale_details.product'])->findOrFail($id);
        return view('admin.pos.receipt', $data);
    }
    public function quickView($id)
    {
        $product = Product::with(['category', 'brand', 'unit'])->findOrFail($id);
        return response()->json([
            'status' => 200,
            'product' => $product,
            'imageUrl' => $product->getImageUrl()
        ]);
    }
}
