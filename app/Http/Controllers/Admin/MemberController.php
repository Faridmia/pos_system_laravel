<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    /**
     * Display a listing of the members.
     */
    public function index(Request $request)
    {
        $data['header_title'] = 'Member List';
        
        $query = Member::orderBy('id', 'desc');

        if (!empty($request->id)) {
            $query->where('id', '=', $request->id);
        }
        if (!empty($request->code_member)) {
            $query->where('code_member', 'like', '%' . $request->code_member . '%');
        }
        if (!empty($request->name_member)) {
            $query->where('name_member', 'like', '%' . $request->name_member . '%');
        }
        if (!empty($request->address)) {
            $query->where('address', 'like', '%' . $request->address . '%');
        }
        if (!empty($request->telefone)) {
            $query->where('telefone', 'like', '%' . $request->telefone . '%');
        }
        if (!empty($request->created_at)) {
            $query->whereDate('created_at', '=', $request->created_at);
        }
        if (!empty($request->updated_at)) {
            $query->whereDate('updated_at', '=', $request->updated_at);
        }

        $data['members'] = $query->paginate(10);
        return view('admin.member.list', $data);
    }

    /**
     * Show the form for creating a new member.
     */
    public function create()
    {
        $data['header_title'] = 'Add New Member';
        // Generate a random code for member
        $data['code_member'] = 'MEM' . rand(10000, 99999);
        $data['customer_groups'] = \App\Models\CustomerGroup::all();
        return view('admin.member.add', $data);
    }

    /**
     * Store a newly created member in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code_member' => 'required|unique:members',
            'name_member' => 'required',
            'telefone' => 'nullable|numeric',
            'email' => 'nullable|email',
            'customer_group_id' => 'nullable|exists:customer_groups,id',
            'credit_limit' => 'nullable|numeric',
            'due_balance' => 'nullable|numeric'
        ]);

        Member::create($request->all());

        return redirect()->route('admin.member.list')->with('success', 'Member created successfully.');
    }

    /**
     * Show the form for editing the specified member.
     */
    public function edit($id)
    {
        $data['header_title'] = 'Edit Member';
        $data['member'] = Member::findOrFail($id);
        $data['customer_groups'] = \App\Models\CustomerGroup::all();
        return view('admin.member.edit', $data);
    }

    /**
     * Update the specified member in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'code_member' => 'required|unique:members,code_member,' . $id,
            'name_member' => 'required',
            'telefone' => 'nullable|numeric',
            'email' => 'nullable|email',
            'customer_group_id' => 'nullable|exists:customer_groups,id',
            'credit_limit' => 'nullable|numeric',
            'due_balance' => 'nullable|numeric'
        ]);

        $member = Member::findOrFail($id);
        $member->update($request->all());

        return redirect()->route('admin.member.list')->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified member from storage.
     */
    public function delete($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('admin.member.list')->with('success', 'Member deleted successfully.');
    }

    public function pdfList(Request $request)
    {
        $query = Member::orderBy('id', 'desc');

        if (!empty($request->id)) {
            $query->where('id', '=', $request->id);
        }
        if (!empty($request->code_member)) {
            $query->where('code_member', 'like', '%' . $request->code_member . '%');
        }
        if (!empty($request->name_member)) {
            $query->where('name_member', 'like', '%' . $request->name_member . '%');
        }
        if (!empty($request->address)) {
            $query->where('address', 'like', '%' . $request->address . '%');
        }
        if (!empty($request->telefone)) {
            $query->where('telefone', 'like', '%' . $request->telefone . '%');
        }
        if (!empty($request->created_at)) {
            $query->whereDate('created_at', '=', $request->created_at);
        }
        if (!empty($request->updated_at)) {
            $query->whereDate('updated_at', '=', $request->updated_at);
        }

        $data['members'] = $query->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pdf.member_list', $data);
        return $pdf->download('member_list.pdf');
    }

    public function pdfSingle($id)
    {
        $data['member'] = Member::findOrFail($id);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pdf.member_single', $data);
        return $pdf->download('member_'.$id.'.pdf');
    }

    public function bulkAction(Request $request)
    {
        if ($request->bulk_action == 'delete' && !empty($request->ids)) {
            Member::whereIn('id', $request->ids)->delete();
            return redirect()->back()->with('success', 'Selected members deleted successfully.');
        }

        return redirect()->back()->with('error', 'Please select an action and at least one item.');
    }
}
