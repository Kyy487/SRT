<?php

namespace App\Console\Commands;

use App\Enums\DuesBillStatus;
use App\Enums\DuesPaymentStatus;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use Illuminate\Console\Command;

class RecalculateDuesCommand extends Command
{
    protected $signature = 'srt:dues:recalculate';

    protected $description = 'Hitung ulang paid_amount dan status seluruh tagihan iuran dari pembayaran terverifikasi.';

    public function handle(): int
    {
        $verifiedTotals = DuesPayment::query()
            ->where('status', DuesPaymentStatus::Verified)
            ->selectRaw('dues_bill_id, SUM(paid_amount) as paid')
            ->groupBy('dues_bill_id')
            ->pluck('paid', 'dues_bill_id');

        $count = 0;

        DuesBill::query()->select(['id', 'amount'])->chunkById(200, function ($bills) use (&$count, $verifiedTotals): void {
            foreach ($bills as $bill) {
                $paid = (int) ($verifiedTotals[$bill->id] ?? 0);
                $status = match (true) {
                    $paid >= $bill->amount => DuesBillStatus::Lunas,
                    $paid > 0 => DuesBillStatus::Sebagian,
                    default => DuesBillStatus::BelumBayar,
                };

                $bill->update([
                    'paid_amount' => $paid,
                    'status' => $status,
                ]);

                $count++;
            }
        });

        $this->info("Selesai menghitung ulang {$count} tagihan.");

        return self::SUCCESS;
    }
}
