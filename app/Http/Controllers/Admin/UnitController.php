<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Unit;

class UnitController extends Controller
{
    public function index()
    {
        $getRecord = Unit::orderBy('id', 'desc')->paginate(20);
        return view('admin.unit.list', compact('getRecord'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:units']);
        Unit::create($request->all());
        return redirect()->route('admin.unit.index')->with('success', 'Unit created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|unique:units,name,'.$id]);
        Unit::findOrFail($id)->update($request->all());
        return redirect()->route('admin.unit.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy($id)
    {
        Unit::findOrFail($id)->delete();
        return redirect()->route('admin.unit.index')->with('success', 'Unit deleted successfully.');
    }
}
