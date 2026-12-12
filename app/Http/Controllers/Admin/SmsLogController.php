<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmsLog;
use Illuminate\Http\Request;

class SmsLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = SmsLog::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->where('mobile', 'like', '%'.fa_to_en($s).'%'))
            ->latest()->paginate(30)->withQueryString();

        return view('admin.sms.index', compact('logs'));
    }
}
