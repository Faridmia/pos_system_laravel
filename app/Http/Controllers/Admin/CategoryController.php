<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $data['header_title'] = 'Category List';
        return view('admin.category.index', $data);
    }

    public function fetch(Request $request)
    {
        $query = Category::orderBy('id', 'desc');
        $categories = $query->paginate(10);
        return response()->json([
            'categories' => $categories->items(),
            'pagination' => (string) $categories->links('pagination::bootstrap-5')
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|unique:categories'
        ]);

        Category::create($request->all());

        return response()->json([
            'status' => 200,
            'message' => 'Category Added Successfully!'
        ]);
    }

    public function edit($id)
    {
        $category = Category::find($id);
        if($category) {
            return response()->json([
                'status' => 200,
                'category' => $category
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Category Not Found'
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|unique:categories,category_name,' . $id
        ]);

        $category = Category::find($id);
        if($category) {
            $category->update($request->all());
            return response()->json([
                'status' => 200,
                'message' => 'Category Updated Successfully!'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Category Not Found'
            ]);
        }
    }

    public function destroy($id)
    {
        $category = Category::find($id);
        if($category) {
            $category->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Category Deleted Successfully!'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Category Not Found'
            ]);
        }
    }

    public function bulkAction(Request $request)
    {
        if (!empty($request->ids)) {
            Category::whereIn('id', $request->ids)->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Selected categories deleted successfully!'
            ]);
        }
        return response()->json([
            'status' => 400,
            'message' => 'No items selected.'
        ]);
    }
}
