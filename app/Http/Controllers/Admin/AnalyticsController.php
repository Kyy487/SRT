<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __construct(private AnalyticsService $analytics) {}

    public function __invoke(Request $request): View
    {
        abort_unless($request->user()->isPengurus(), 403);

        $period = $request->string('period')->toString();

        if (! array_key_exists($period, AnalyticsService::periodOptions())) {
            $period = 'month';
        }

        return view('admin.analitik.index', [
            'period' => $period,
            'periodOptions' => AnalyticsService::periodOptions(),
            'data' => $this->analytics->summary($period),
        ]);
    }
}
