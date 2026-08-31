<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Transaction::with('user');

        if (!empty($request->id)) {
            $query->where('id', $request->id);
        }
        if (!empty($request->amount)) {
            $query->where('amount', $request->amount);
        }
        if (!empty($request->description)) {
            $query->where('description', 'like', '%' . $request->description . '%');
        }
        if (!empty($request->created_at)) {
            $query->whereDate('created_at', date('Y-m-d', strtotime($request->created_at)));
        }
        if (!empty($request->username)) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->username . '%');
            });
        }

        $getRecord = $query->orderBy('id', 'desc')->paginate(20);

        $data['getRecord'] = $getRecord;
        return view('admin.transaction.list', $data);
    }

    public function create()
    {
        $data['users'] = \App\Models\User::where('is_delete', 0)->get();
        return view('admin.transaction.add', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'amount' => 'required|numeric',
        ]);

        $transaction = new \App\Models\Transaction;
        $transaction->user_id = $request->user_id;
        $transaction->amount = $request->amount;
        $transaction->description = $request->description;
        $transaction->payment_type = $request->payment_type ?? 'Completed';
        $transaction->save();

        // Minus from user wallets
        $user = \App\Models\User::find($request->user_id);
        if($user) {
            $user->wallets = $user->wallets - $request->amount;
            $user->save();
        }

        return redirect('admin/transaction/list')->with('success', 'Transaction successfully created');
    }

    public function edit($id)
    {
        $data['getRecord'] = \App\Models\Transaction::find($id);
        return view('admin.transaction.edit_description', $data);
    }

    public function update($id, Request $request)
    {
        $transaction = \App\Models\Transaction::find($id);
        if($transaction) {
            if ($request->has('description')) {
                $transaction->description = $request->description;
            }
            if ($request->has('payment_type')) {
                $transaction->payment_type = $request->payment_type;
            }
            $transaction->save();
        }
        
        return redirect('admin/transaction/list')->with('success', 'Transaction successfully updated');
    }

    public function delete($id)
    {
        $transaction = \App\Models\Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->back()->with('success', 'Transaction deleted successfully.');
    }

    public function pdfSingle($id)
    {
        $data['transaction'] = \App\Models\Transaction::with('user')->findOrFail($id);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pdf.transaction_single', $data);
        return $pdf->download('transaction_'.$id.'.pdf');
    }

    public function bulkAction(Request $request)
    {
        if ($request->ids) {
            \App\Models\Transaction::whereIn('id', $request->ids)->delete();
        }
        return redirect()->back()->with('success', 'Transactions successfully deleted');
    }
}
