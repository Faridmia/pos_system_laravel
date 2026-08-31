<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $data['header_title'] = 'Product List';
        $data['categories'] = \App\Models\Category::all();
        $data['brands'] = \App\Models\Brand::all();
        $data['units'] = \App\Models\Unit::all();
        return view('admin.product.index', $data);
    }

    public function fetch(Request $request)
    {
        $query = Product::with(['category', 'brand', 'unit'])->orderBy('id', 'desc');

        if ($request->has('search_category') && $request->search_category != '') {
            $query->where('category_id', $request->search_category);
        }
        if ($request->has('search_code') && $request->search_code != '') {
            $query->where('product_code', 'like', '%' . $request->search_code . '%');
        }
        if ($request->has('search_name') && $request->search_name != '') {
            $query->where('name_product', 'like', '%' . $request->search_name . '%');
        }

        $products = $query->paginate(10);

        return response()->json([
            'products' => $products->items(),
            'pagination' => (string) $products->links('pagination::bootstrap-5')
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_product' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/product/'), $filename);
            $data['image'] = $filename;
        }

        $product = Product::create($data);

        return response()->json([
            'status' => 200,
            'message' => 'Product Created Successfully'
        ]);
    }

    public function edit($id)
    {
        $product = Product::find($id);
        if($product) {
            return response()->json([
                'status' => 200,
                'product' => $product
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Product Not Found'
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name_product' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product = Product::find($id);
        if($product) {
            $data = $request->all();
            
            if ($request->hasFile('image')) {
                if (!empty($product->image) && file_exists(public_path('upload/product/'.$product->image))) {
                    unlink(public_path('upload/product/'.$product->image));
                }
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('upload/product/'), $filename);
                $data['image'] = $filename;
            }

            $product->update($data);
            
            return response()->json([
                'status' => 200,
                'message' => 'Product Updated Successfully'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Product Not Found'
            ]);
        }
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if($product) {
            $product->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Product Deleted Successfully'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Product Not Found'
            ]);
        }
    }

    public function bulkAction(Request $request)
    {
        if (!empty($request->ids)) {
            Product::whereIn('id', $request->ids)->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Selected products deleted successfully!'
            ]);
        }
        return response()->json([
            'status' => 400,
            'message' => 'No items selected.'
        ]);
    }
}
