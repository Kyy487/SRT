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
use App\Models\Complaint;
use App\Models\DuesBill;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\GuestReport;
use App\Models\LetterRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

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
        [$start, $end, $label] = $this->range($period);

        $families = Family::get(['occupancy_status', 'is_bansos_recipient']);
        $members = FamilyMember::where('is_alive', true)->get(['birth_date']);

        $letters = LetterRequest::whereBetween('created_at', [$start, $end])
            ->get(['letter_type', 'status']);

        $bills = DuesBill::whereBetween('period_start', [
            $start->toDateString(),
            $end->toDateString(),
        ])->get(['type', 'status', 'amount', 'paid_amount']);

        $complaints = Complaint::whereBetween('created_at', [$start, $end])
            ->get(['category', 'status']);

        $guests = GuestReport::whereBetween('visit_at', [$start, $end])
            ->get(['visit_at', 'guest_count', 'status']);

        $billed = (int) $bills->sum('amount');
        $paid = (int) $bills->sum('paid_amount');
        $outstanding = max(0, $billed - $paid);

        $guestTrend = $this->guestTrend($guests, $period);

        return [
            'period' => $period,
            'period_label' => $label,
            'start' => $start,
            'end' => $end,
            'population' => [
                'families' => $families->count(),
                'members' => $members->count(),
                'bansos' => $families->where('is_bansos_recipient', true)->count(),
                'occupancy' => $this->collectionCounts(OccupancyStatus::cases(), $families, 'occupancy_status'),
                'age' => $this->ageCounts($members),
            ],
            'letters' => [
                'total' => $letters->count(),
                'by_status' => $this->enumCounts(LetterStatus::cases(), $letters, 'status'),
                'by_type' => $this->enumCounts(LetterType::cases(), $letters, 'letter_type'),
            ],
            'dues' => [
                'billed' => $billed,
                'paid' => $paid,
                'outstanding' => $outstanding,
                'collection_rate' => $billed > 0 ? round(($paid / $billed) * 100, 1) : 0.0,
                'by_status' => $this->enumCounts(DuesBillStatus::cases(), $bills, 'status'),
                'by_type' => $this->duesByType($bills),
            ],
            'complaints' => [
                'total' => $complaints->count(),
                'by_status' => $this->enumCounts(ComplaintStatus::cases(), $complaints, 'status'),
                'by_category' => $this->enumCounts(ComplaintCategory::cases(), $complaints, 'category'),
            ],
            'guests' => [
                'total' => $guests->count(),
                'guests' => (int) $guests->sum('guest_count'),
                'by_status' => $this->enumCounts(GuestReportStatus::cases(), $guests, 'status'),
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
     * @param  Collection<int, mixed>  $items
     * @return array<int, array{value: string, label: string, count: int}>
     */
    private function enumCounts(array $cases, Collection $items, string $field): array
    {
        $counts = $items->countBy(function ($item) use ($field) {
            $value = $item->{$field};

            return $value instanceof \BackedEnum ? $value->value : (string) $value;
        });

        return collect($cases)
            ->map(fn ($case) => [
                'value' => $case->value,
                'label' => $case->label(),
                'count' => (int) ($counts[$case->value] ?? 0),
            ])
            ->all();
    }

    /**
     * @param  array<int, \BackedEnum>  $cases
     * @param  Collection<int, mixed>  $items
     * @return array<int, array{value: string, label: string, count: int}>
     */
    private function collectionCounts(array $cases, Collection $items, string $field): array
    {
        return $this->enumCounts($cases, $items, $field);
    }

    /**
     * @param  Collection<int, FamilyMember>  $members
     * @return array<int, array{label: string, count: int}>
     */
    private function ageCounts(Collection $members): array
    {
        $counts = $members->countBy(fn (FamilyMember $member) => $this->ageCategory->of($member->birth_date));

        return collect(['balita', 'anak', 'produktif', 'lansia'])
            ->map(fn (string $category) => [
                'label' => $this->ageCategory->label($category),
                'count' => (int) ($counts[$category] ?? 0),
            ])
            ->all();
    }

    /**
     * @param  Collection<int, DuesBill>  $bills
     * @return array<int, array{label: string, billed: int, paid: int, outstanding: int}>
     */
    private function duesByType(Collection $bills): array
    {
        return collect(DuesType::cases())->map(function (DuesType $type) use ($bills) {
            $subset = $bills->filter(fn (DuesBill $bill) => $bill->type === $type);
            $billed = (int) $subset->sum('amount');
            $paid = (int) $subset->sum('paid_amount');

            return [
                'label' => $type->label(),
                'billed' => $billed,
                'paid' => $paid,
                'outstanding' => max(0, $billed - $paid),
            ];
        })->all();
    }

    /**
     * @param  Collection<int, GuestReport>  $guests
     * @return Collection<int, array{label: string, reports: int, guests: int}>
     */
    private function guestTrend(Collection $guests, string $period): Collection
    {
        $monthly = $period !== 'month';

        return $guests
            ->groupBy(fn (GuestReport $guest) => $monthly
                ? $guest->visit_at->format('Y-m')
                : $guest->visit_at->format('Y-m-d'))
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
