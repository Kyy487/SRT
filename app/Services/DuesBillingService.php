<?php

namespace App\Services;

use App\Enums\DuesBillStatus;
use App\Enums\DuesFrequency;
use App\Enums\DuesType;
use App\Models\DuesBill;
use App\Models\Family;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DuesBillingService
{
    public function __construct(private ActivityLogger $logger) {}

    /**
     * @return array{created:int,skipped:int,conflicts:int,period_start:string,period_end:string,amount:int}
     */
    public function generate(
        DuesType $type,
        DuesFrequency $frequency,
        CarbonInterface $periodStart,
        ?int $amount,
        ?CarbonInterface $dueDate,
        User $actor,
    ): array {
        $start = $frequency->normalizeStart($periodStart);
        $end = $frequency->periodEnd($start);
        $amount = $amount ?? $type->defaultAmount($frequency);
        $due = $dueDate ? CarbonImmutable::instance($dueDate)->startOfDay() : $end;

        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Nominal tagihan harus lebih dari 0.']);
        }

        $result = ['created' => 0, 'skipped' => 0, 'conflicts' => 0];

        DB::transaction(function () use ($type, $frequency, $start, $end, $amount, $due, $actor, &$result) {
            $familyIds = Family::query()->orderBy('id')->pluck('id');
            $startDate = $start->toDateString();
            $endDate = $end->toDateString();

            $existing = DuesBill::query()
                ->whereIn('family_id', $familyIds)
                ->where('type', $type)
                ->where('frequency', $frequency)
                ->whereDate('period_start', '<=', $endDate)
                ->whereDate('period_end', '>=', $startDate)
                ->get(['family_id', 'period_start', 'period_end']);

            $exactStarts = $existing
                ->filter(fn (DuesBill $bill) => $bill->period_start->toDateString() === $startDate)
                ->pluck('family_id')
                ->flip();
            $overlapping = $existing->pluck('family_id')->flip();

            foreach ($familyIds as $familyId) {
                if (isset($exactStarts[$familyId])) {
                    $result['skipped']++;

                    continue;
                }

                if (isset($overlapping[$familyId])) {
                    $result['conflicts']++;

                    continue;
                }

                DuesBill::create([
                    'family_id' => $familyId,
                    'type' => $type,
                    'frequency' => $frequency,
                    'period_start' => $startDate,
                    'period_end' => $endDate,
                    'amount' => $amount,
                    'paid_amount' => 0,
                    'due_date' => $due->toDateString(),
                    'status' => DuesBillStatus::BelumBayar,
                ]);

                $result['created']++;
            }

            $this->logger->log($actor, 'dues.generate', null, 'Generate tagihan iuran.', [
                'type' => $type->value,
                'frequency' => $frequency->value,
                'period_start' => $startDate,
                'period_end' => $endDate,
                'amount' => $amount,
                'created' => $result['created'],
                'skipped' => $result['skipped'],
                'conflicts' => $result['conflicts'],
            ]);
        });

        return $result + [
            'period_start' => $start->toDateString(),
            'period_end' => $end->toDateString(),
            'amount' => $amount,
        ];
    }
}
