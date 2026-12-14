<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiController;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends ApiController
{
    public function __invoke(Request $request, AnalyticsService $service): JsonResponse
    {
        $period = $request->string('period', 'month')->toString();
        if (! in_array($period, ['month', 'quarter', 'year'], true)) {
            $period = 'month';
        }

        $summary = $service->summary($period);

        return $this->ok([
            'period' => $summary['period'],
            'period_label' => $summary['period_label'],
            'families' => $summary['population']['families'],
            'members' => $summary['population']['members'],
            'bansos' => $summary['population']['bansos'],
            'occupancy' => $summary['population']['occupancy'],
            'age' => $summary['population']['age'],
            'letters_total' => $summary['letters']['total'],
            'letter_status' => $summary['letters']['by_status'],
            'letter_types' => $summary['letters']['by_type'],
            'billed' => $summary['dues']['billed'],
            'paid' => $summary['dues']['paid'],
            'outstanding' => $summary['dues']['outstanding'],
            'collection_rate' => $summary['dues']['collection_rate'],
            'dues_status' => $summary['dues']['by_status'],
            'dues_types' => $summary['dues']['by_type'],
            'complaints_total' => $summary['complaints']['total'],
            'complaint_status' => $summary['complaints']['by_status'],
            'complaint_categories' => $summary['complaints']['by_category'],
            'guests_total' => $summary['guests']['total'],
            'guest_people_total' => $summary['guests']['guests'],
            'guest_status' => $summary['guests']['by_status'],
        ]);
    }
}
