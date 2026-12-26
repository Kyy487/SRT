<?php

namespace App\Services;

use App\Enums\DuesBillStatus;
use App\Models\Family;
use App\Support\CsvSanitizer;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DuesExportService
{
    public function csv(Collection $bills): StreamedResponse
    {
        $filename = 'iuran-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($bills) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Periode Mulai', 'Periode Selesai', 'Frekuensi', 'Jenis',
                'No KK', 'Kepala Keluarga', 'Blok', 'Nominal', 'Terbayar',
                'Sisa', 'Status', 'Jatuh Tempo',
            ]);

            foreach ($bills as $bill) {
                fputcsv($out, CsvSanitizer::escapeRow([
                    $bill->period_start->toDateString(),
                    $bill->period_end->toDateString(),
                    $bill->frequency->label(),
                    $bill->type->label(),
                    $bill->family->maskedNoKk(),
                    $bill->family->head_of_family_name,
                    $bill->family->address_block,
                    $bill->amount,
                    $bill->paid_amount,
                    $bill->outstanding(),
                    $bill->status->label(),
                    $bill->due_date->toDateString(),
                ]));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function arrearsByFamily(?int $limit = 100): Collection
    {
        $query = Family::query()
            ->join('dues_bills', 'dues_bills.family_id', '=', 'families.id')
            ->where('dues_bills.status', '!=', DuesBillStatus::Lunas->value)
            ->selectRaw('families.id, families.no_kk_last4, families.head_of_family_name, families.address_block, SUM(dues_bills.amount - dues_bills.paid_amount) as outstanding, COUNT(dues_bills.id) as open_bills')
            ->groupBy('families.id', 'families.no_kk_last4', 'families.head_of_family_name', 'families.address_block')
            ->orderByDesc('outstanding');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }
}
