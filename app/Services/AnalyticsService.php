<?php

namespace App\Services;

use App\Enums\ComplaintCategory;
use App\Enums\ComplaintStatus;
use App\Enums\DuesBillStatus;
use App\Enums\DuesType;
use App\Enums\GuestReportStatus;
use App\Enums\LetterStatus;
use App\Enums\LetterType;
use App\Enums\OccupancyStatus;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function __construct(private AgeCategory $ageCategory) {}

    /**
     * @return array<string, string>
     */
    public static function periodOptions(): array
    {
        return [
            'month' => 'Bulan Ini',
            'quarter' => '3 Bulan Terakhir',
            'year' => 'Tahun Ini',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function summary(string $period): array
    {
        if (! array_key_exists($period, self::periodOptions())) {
            $period = 'month';
        }

        [$start, $end, $label] = $this->range($period);
        $startDateTime = $start->copy()->startOfDay();
        $endDateTime = $end->copy()->endOfDay();
        $startDate = $start->toDateString();
        $endDate = $end->toDateString();

        $occupancyCounts = DB::table('families')
            ->selectRaw('occupancy_status, COUNT(*) as total')
            ->groupBy('occupancy_status')
            ->pluck('total', 'occupancy_status');

        $bansosCount = (int) DB::table('families')->where('is_bansos_recipient', true)->count();
        $familiesCount = (int) $occupancyCounts->sum();

        $ageCounts = $this->ageCounts();
        $membersCount = (int) collect($ageCounts)->sum('count');

        $letterRows = DB::table('letter_requests')
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->selectRaw('letter_type, status, COUNT(*) as total')
            ->groupBy('letter_type', 'status')
            ->get();
        $letterStatusCounts = $letterRows->groupBy('status')->map(fn (Collection $rows) => (int) $rows->sum('total'));
        $letterTypeCounts = $letterRows->groupBy('letter_type')->map(fn (Collection $rows) => (int) $rows->sum('total'));

        $billRows = DB::table('dues_bills')
            ->whereBetween('period_start', [$startDate, $endDate])
            ->selectRaw('type, status, SUM(amount) as billed, SUM(paid_amount) as paid, COUNT(*) as total')
            ->groupBy('type', 'status')
            ->get();
        $billed = (int) $billRows->sum('billed');
        $paid = (int) $billRows->sum('paid');
        $outstanding = max(0, $billed - $paid);

        $complaintRows = DB::table('complaints')
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->selectRaw('category, status, COUNT(*) as total')
            ->groupBy('category', 'status')
            ->get();
        $complaintStatusCounts = $complaintRows->groupBy('status')->map(fn (Collection $rows) => (int) $rows->sum('total'));
        $complaintCategoryCounts = $complaintRows->groupBy('category')->map(fn (Collection $rows) => (int) $rows->sum('total'));

        $guestStatusCounts = DB::table('guest_reports')
            ->whereBetween('visit_at', [$startDateTime, $endDateTime])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $guestTotals = DB::table('guest_reports')
            ->whereBetween('visit_at', [$startDateTime, $endDateTime])
            ->selectRaw('COUNT(*) as reports, COALESCE(SUM(guest_count), 0) as guests')
            ->first();
        $guestRows = DB::table('guest_reports')
            ->whereBetween('visit_at', [$startDateTime, $endDateTime])
            ->get(['visit_at', 'guest_count']);
        $guestTrend = $this->guestTrend($guestRows, $period);

        return [
            'period' => $period,
            'period_label' => $label,
            'start' => $start,
            'end' => $end,
            'population' => [
                'families' => $familiesCount,
                'members' => $membersCount,
                'bansos' => $bansosCount,
                'occupancy' => $this->enumCountRows(OccupancyStatus::cases(), $occupancyCounts),
                'age' => $ageCounts,
            ],
            'letters' => [
                'total' => (int) $letterRows->sum('total'),
                'by_status' => $this->enumCountRows(LetterStatus::cases(), $letterStatusCounts),
                'by_type' => $this->enumCountRows(LetterType::cases(), $letterTypeCounts),
            ],
            'dues' => [
                'billed' => $billed,
                'paid' => $paid,
                'outstanding' => $outstanding,
                'collection_rate' => $billed > 0 ? round(($paid / $billed) * 100, 1) : 0.0,
                'by_status' => $this->duesStatusRows($billRows),
                'by_type' => $this->duesByType($billRows),
            ],
            'complaints' => [
                'total' => (int) $complaintRows->sum('total'),
                'by_status' => $this->enumCountRows(ComplaintStatus::cases(), $complaintStatusCounts),
                'by_category' => $this->enumCountRows(ComplaintCategory::cases(), $complaintCategoryCounts),
            ],
            'guests' => [
                'total' => (int) ($guestTotals->reports ?? 0),
                'guests' => (int) ($guestTotals->guests ?? 0),
                'by_status' => $this->enumCountRows(GuestReportStatus::cases(), $guestStatusCounts),
                'trend' => $guestTrend,
                'trend_max' => max(1, (int) $guestTrend->max('reports')),
                'trend_unit' => $period === 'month' ? 'hari' : 'bulan',
            ],
        ];
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: string}
     */
    private function range(string $period): array
    {
        $now = now();

        return match ($period) {
            'year' => [
                $now->copy()->startOfYear(),
                $now->copy()->endOfYear(),
                'Tahun '.$now->year,
            ],
            'quarter' => [
                $now->copy()->subMonths(2)->startOfMonth(),
                $now->copy()->endOfMonth(),
                $now->copy()->subMonths(2)->translatedFormat('M Y').' - '.$now->translatedFormat('M Y'),
            ],
            default => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
                $now->translatedFormat('F Y'),
            ],
        };
    }

    /**
     * @param  array<int, \BackedEnum>  $cases
     * @param  Collection<int|string, mixed>  $counts
     * @return array<int, array{value: string, label: string, count: int}>
     */
    private function enumCountRows(array $cases, Collection $counts): array
    {
        return collect($cases)
            ->map(fn ($case) => [
                'value' => $case->value,
                'label' => $case->label(),
                'count' => (int) ($counts[$case->value] ?? 0),
            ])
            ->all();
    }

    /**
     * @param  Collection<int, object>  $billRows
     * @return array<int, array{value: string, label: string, count: int}>
     */
    private function duesStatusRows(Collection $billRows): array
    {
        $counts = $billRows->groupBy('status')->map(fn (Collection $rows) => (int) $rows->sum('total'));

        return $this->enumCountRows(DuesBillStatus::cases(), $counts);
    }

    /**
     * @return array<int, array{label: string, count: int}>
     */
    private function ageCounts(): array
    {
        $counts = DB::table('family_members')
            ->where('is_alive', true)
            ->pluck('birth_date')
            ->map(fn ($birthDate) => $this->ageCategory->of(Carbon::parse($birthDate)))
            ->countBy();

        return collect(['balita', 'anak', 'produktif', 'lansia'])
            ->map(fn (string $category) => [
                'label' => $this->ageCategory->label($category),
                'count' => (int) ($counts[$category] ?? 0),
            ])
            ->all();
    }

    /**
     * @param  Collection<int, object>  $billRows
     * @return array<int, array{label: string, billed: int, paid: int, outstanding: int}>
     */
    private function duesByType(Collection $billRows): array
    {
        return collect(DuesType::cases())->map(function (DuesType $type) use ($billRows) {
            $rows = $billRows->where('type', $type->value);
            $billed = (int) $rows->sum('billed');
            $paid = (int) $rows->sum('paid');

            return [
                'label' => $type->label(),
                'billed' => $billed,
                'paid' => $paid,
                'outstanding' => max(0, $billed - $paid),
            ];
        })->all();
    }

    /**
     * @param  Collection<int, object>  $guests
     * @return Collection<int, array{label: string, reports: int, guests: int}>
     */
    private function guestTrend(Collection $guests, string $period): Collection
    {
        $monthly = $period !== 'month';

        return $guests
            ->groupBy(function (object $guest) use ($monthly) {
                $visitAt = Carbon::parse($guest->visit_at);

                return $monthly ? $visitAt->format('Y-m') : $visitAt->format('Y-m-d');
            })
            ->map(function (Collection $group, string $key) use ($monthly) {
                $date = $monthly
                    ? Carbon::createFromFormat('Y-m', $key)->startOfMonth()
                    : Carbon::createFromFormat('Y-m-d', $key)->startOfDay();

                return [
                    'key' => $key,
                    'label' => $date->translatedFormat($monthly ? 'M Y' : 'd M'),
                    'reports' => $group->count(),
                    'guests' => (int) $group->sum('guest_count'),
                ];
            })
            ->sortBy('key')
            ->values();
    }
}
