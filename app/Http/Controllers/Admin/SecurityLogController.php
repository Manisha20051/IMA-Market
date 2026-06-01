<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SecurityLog;
use Illuminate\Http\Request;

class SecurityLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = SecurityLog::with('user')
            ->when($request->filled('event'), fn ($query) => $query->where('event', $request->event))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $events = SecurityLog::query()->distinct()->orderBy('event')->pluck('event');

        return view('admin.security-logs.index', compact('logs', 'events'));
    }
}
