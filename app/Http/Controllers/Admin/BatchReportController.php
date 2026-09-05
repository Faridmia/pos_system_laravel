<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductBatch;
use Carbon\Carbon;

class BatchReportController extends Controller
{
    public function expiredReport()
    {
        $data['header_title'] = 'Expired Stock Alert';
        $data['batches'] = ProductBatch::with('product')
                            ->where('stock', '>', 0)
                            ->whereDate('expiry_date', '<', Carbon::now())
                            ->orderBy('expiry_date', 'asc')
                            ->get();
                            
        return view('admin.inventory.batch_expired', $data);
    }

    public function nearExpiryReport()
    {
        $data['header_title'] = 'Near Expiry Alert';
        // e.g. expiring within 30 days
        $thirtyDaysFromNow = Carbon::now()->addDays(30);
        $data['batches'] = ProductBatch::with('product')
                            ->where('stock', '>', 0)
                            ->whereDate('expiry_date', '>=', Carbon::now())
                            ->whereDate('expiry_date', '<=', $thirtyDaysFromNow)
                            ->orderBy('expiry_date', 'asc')
                            ->get();
                            
        return view('admin.inventory.batch_near_expiry', $data);
    }
}
