<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $data['header_title'] = 'Activity Log';
        $data['getRecord'] = ActivityLog::with('user')->orderBy('id', 'desc')->paginate(30);
        return view('admin.reports.activity_log', $data);
    }
}
