<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller
{
    public function index()
    {
        $data['header_title'] = 'Branch Management';
        $data['getRecord'] = Branch::orderBy('id', 'desc')->paginate(20);
        return view('admin.branch.list', $data);
    }

    public function create()
    {
        $data['header_title'] = 'Add New Branch';
        return view('admin.branch.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        Branch::create($request->all());

        return redirect('admin/branches')->with('success', 'Branch successfully created.');
    }

    public function edit($id)
    {
        $data['header_title'] = 'Edit Branch';
        $data['getRecord'] = Branch::findOrFail($id);
        return view('admin.branch.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        $branch = Branch::findOrFail($id);
        $branch->update($request->all());

        return redirect('admin/branches')->with('success', 'Branch successfully updated.');
    }

    public function delete($id)
    {
        $branch = Branch::findOrFail($id);
        $branch->delete();

        return redirect('admin/branches')->with('success', 'Branch successfully deleted.');
    }
}
