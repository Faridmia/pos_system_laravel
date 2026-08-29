<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $data['header_title'] = 'Expense List';
        
        $query = Expense::orderBy('id', 'desc');

        if (!empty($request->id)) {
            $query->where('id', '=', $request->id);
        }
        if (!empty($request->description)) {
            $query->where('description', 'like', '%' . $request->description . '%');
        }
        if (!empty($request->amount)) {
            $query->where('amount', '=', $request->amount);
        }
        if (!empty($request->created_at)) {
            $query->whereDate('created_at', '=', $request->created_at);
        }
        if (!empty($request->updated_at)) {
            $query->whereDate('updated_at', '=', $request->updated_at);
        }

        $data['expenses'] = $query->paginate(10);
        
        // Sum total amount for all matched records
        $data['total_amount'] = clone $query;
        $data['total_amount'] = $data['total_amount']->sum('amount');

        return view('admin.expense.list', $data);
    }

    public function create()
    {
        $data['header_title'] = 'Add Expense';
        return view('admin.expense.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric'
        ]);

        Expense::create($request->all());

        return redirect()->route('admin.expense.list')->with('success', 'Expense created successfully.');
    }

    public function edit($id)
    {
        $data['header_title'] = 'Edit Expense';
        $data['expense'] = Expense::findOrFail($id);
        return view('admin.expense.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric'
        ]);

        $expense = Expense::findOrFail($id);
        $expense->update($request->all());

        return redirect()->route('admin.expense.list')->with('success', 'Expense updated successfully.');
    }

    public function delete($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return redirect()->back()->with('success', 'Expense deleted successfully.');
    }

    public function bulkAction(Request $request)
    {
        if ($request->bulk_action == 'delete' && !empty($request->ids)) {
            Expense::whereIn('id', $request->ids)->delete();
            return redirect()->back()->with('success', 'Selected expenses deleted successfully.');
        }

        return redirect()->back()->with('error', 'Please select an action and at least one item.');
    }
}
