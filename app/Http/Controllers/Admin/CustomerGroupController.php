<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerGroup;

class CustomerGroupController extends Controller
{
    public function index()
    {
        $data['getRecord'] = CustomerGroup::all();
        $data['header_title'] = 'Customer Groups';
        return view('admin.customer_group.index', $data);
    }

    public function create()
    {
        $data['header_title'] = 'Add Customer Group';
        return view('admin.customer_group.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:customer_groups,name',
            'discount_percent' => 'nullable|numeric|min:0|max:100'
        ]);

        CustomerGroup::create([
            'name' => $request->name,
            'discount_percent' => $request->discount_percent ?? 0
        ]);

        return redirect()->route('admin.customer_group.index')->with('success', 'Customer Group created successfully');
    }

    public function edit($id)
    {
        $data['group'] = CustomerGroup::findOrFail($id);
        $data['header_title'] = 'Edit Customer Group';
        return view('admin.customer_group.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $group = CustomerGroup::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:customer_groups,name,'.$group->id,
            'discount_percent' => 'nullable|numeric|min:0|max:100'
        ]);

        $group->name = $request->name;
        $group->discount_percent = $request->discount_percent ?? 0;
        $group->save();

        return redirect()->route('admin.customer_group.index')->with('success', 'Customer Group updated successfully');
    }

    public function delete($id)
    {
        $group = CustomerGroup::findOrFail($id);
        $group->delete();

        return redirect()->route('admin.customer_group.index')->with('success', 'Customer Group deleted successfully');
    }
}
