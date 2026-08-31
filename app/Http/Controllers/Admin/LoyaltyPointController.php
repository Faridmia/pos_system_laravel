<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\LoyaltyPointTransaction;

class LoyaltyPointController extends Controller
{
    public function report()
    {
        // Show all members with their current point balances
        $data['getRecord'] = Member::orderBy('loyalty_points', 'desc')->paginate(20);
        $data['header_title'] = 'Customer Reward Report';
        return view('admin.loyalty.report', $data);
    }

    public function history($id)
    {
        $data['member'] = Member::findOrFail($id);
        $data['transactions'] = LoyaltyPointTransaction::where('member_id', $id)->orderBy('id', 'desc')->paginate(20);
        $data['header_title'] = 'Loyalty Point History';
        return view('admin.loyalty.history', $data);
    }

    public function adjust(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'points' => 'required|numeric|min:1',
            'action' => 'required|in:add,deduct',
        ]);

        $member = Member::findOrFail($request->member_id);
        $setting = \App\Models\Setting::first();

        if ($request->action == 'add') {
            $member->loyalty_points += $request->points;
            LoyaltyPointTransaction::create([
                'member_id' => $member->id,
                'points' => $request->points,
                'type' => 'earn',
                'reference_type' => 'Manual Adjustment',
                'reference_id' => null,
                'expiry_date' => \Carbon\Carbon::now()->addDays($setting->point_expiry_days ?? 365)
            ]);
            $msg = 'Points successfully added.';
        } else {
            if ($member->loyalty_points < $request->points) {
                return redirect()->back()->with('error', 'Customer does not have enough points to deduct.');
            }
            $member->loyalty_points -= $request->points;
            LoyaltyPointTransaction::create([
                'member_id' => $member->id,
                'points' => $request->points,
                'type' => 'redeem',
                'reference_type' => 'Manual Deduction',
                'reference_id' => null
            ]);
            $msg = 'Points successfully deducted.';
        }
        
        $member->save();

        return redirect()->back()->with('success', $msg);
    }
}
