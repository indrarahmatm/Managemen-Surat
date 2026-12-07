<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->canViewActivity(), 403, 'Anda tidak memiliki izin melihat log aktivitas.');

        $logs = ActivityLog::with('user')->latest()->paginate(20);

        return view('activity.index', ['logs' => $logs]);
    }
}
