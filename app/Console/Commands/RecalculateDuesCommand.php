<?php

namespace App\Console\Commands;

use App\Models\DuesBill;
use Illuminate\Console\Command;

class RecalculateDuesCommand extends Command
{
    protected $signature = 'srt:dues:recalculate';

    protected $description = 'Hitung ulang paid_amount dan status seluruh tagihan iuran dari pembayaran terverifikasi.';

    public function handle(): int
    {
        $count = 0;

        DuesBill::query()->chunkById(200, function ($bills) use (&$count) {
            foreach ($bills as $bill) {
                $bill->recalculate();
                $count++;
            }
        });

        $this->info("Selesai menghitung ulang {$count} tagihan.");

        return self::SUCCESS;
    }
}
