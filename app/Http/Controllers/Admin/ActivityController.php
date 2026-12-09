<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $action = $request->string('action')->toString();
        $q = $request->string('q')->toString();

        $logs = ActivityLog::with('actor')
            ->when($action, fn ($query) => $query->where('action', $action))
            ->when($q, fn ($query) => $query->where('description', 'like', "%{$q}%"))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.aktivitas.index', [
            'logs' => $logs,
            'action' => $action,
            'q' => $q,
            'actions' => ActivityLog::query()->distinct()->orderBy('action')->pluck('action'),
        ]);
    }
}
