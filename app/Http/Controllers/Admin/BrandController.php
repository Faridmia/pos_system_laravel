<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Brand;

class BrandController extends Controller
{
    public function index()
    {
        $getRecord = Brand::orderBy('id', 'desc')->paginate(20);
        return view('admin.brand.list', compact('getRecord'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:brands']);
        Brand::create($request->all());
        return redirect()->route('admin.brand.index')->with('success', 'Brand created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|unique:brands,name,'.$id]);
        Brand::findOrFail($id)->update($request->all());
        return redirect()->route('admin.brand.index')->with('success', 'Brand updated successfully.');
    }

    public function destroy($id)
    {
        Brand::findOrFail($id)->delete();
        return redirect()->route('admin.brand.index')->with('success', 'Brand deleted successfully.');
    }
}
