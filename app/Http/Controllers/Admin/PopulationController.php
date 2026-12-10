<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OccupancyStatus;
use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Services\FamilyExportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PopulationController extends Controller
{
    public function index(Request $request): View
    {
        $families = $this->filtered($request)->withCount(['members', 'users'])->paginate(15)->withQueryString();

        return view('admin.kependudukan.index', [
            'families' => $families,
            'occupancyOptions' => OccupancyStatus::options(),
        ]);
    }

    public function export(Request $request, FamilyExportService $export)
    {
        return $export->csv($this->filtered($request)->with('members')->get());
    }

    private function filtered(Request $request): Builder
    {
        $query = Family::query();

        if ($q = $request->string('q')->toString()) {
            $query->where(function ($w) use ($q) {
                $w->where('no_kk', 'like', "%{$q}%")
                    ->orWhere('head_of_family_name', 'like', "%{$q}%")
                    ->orWhere('address_block', 'like', "%{$q}%");
            });
        }

        if ($occupancy = $request->string('occupancy')->toString()) {
            $query->where('occupancy_status', $occupancy);
        }

        match ($request->string('category')->toString()) {
            'balita' => $query->whereHas('members', fn ($m) => $m->where('birth_date', '>', now()->subYears(5))),
            'lansia' => $query->whereHas('members', fn ($m) => $m->where('birth_date', '<=', now()->subYears(60))),
            'bansos' => $query->where('is_bansos_recipient', true),
            default => null,
        };

        return $query;
    }
}
