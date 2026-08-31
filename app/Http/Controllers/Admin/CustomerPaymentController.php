<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerPayment;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;

class CustomerPaymentController extends Controller
{
    public function index()
    {
        $data['getRecord'] = Member::where('due_balance', '>', 0)->get();
        $data['header_title'] = 'Customer Dues';
        return view('admin.customer_payment.index', $data);
    }

    public function pay($id)
    {
        $data['member'] = Member::findOrFail($id);
        $data['header_title'] = 'Receive Customer Payment';
        return view('admin.customer_payment.pay', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date'
        ]);

        $member = Member::findOrFail($request->member_id);

        if($request->amount > $member->due_balance) {
            return redirect()->back()->with('error', 'Amount cannot be greater than due balance');
        }

        CustomerPayment::create([
            'member_id' => $member->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
            'created_by' => Auth::id()
        ]);

        $member->due_balance -= $request->amount;
        $member->save();

        return redirect()->route('admin.customer_payment.index')->with('success', 'Payment received successfully');
    }

    public function ledger($id)
    {
        $data['member'] = Member::with(['sales', 'payments'])->findOrFail($id);
        $data['header_title'] = 'Customer Ledger';
        return view('admin.customer_payment.ledger', $data);
    }
}
