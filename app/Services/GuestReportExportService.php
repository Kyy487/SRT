<?php

namespace App\Services;

use App\Models\GuestReport;
use App\Support\CsvSanitizer;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestReportExportService
{
    /**
     * @param  Collection<int, GuestReport>  $reports
     */
    public function csv(Collection $reports): StreamedResponse
    {
        return response()->streamDownload(function () use ($reports) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Waktu Kunjung',
                'Nama Tamu',
                'Jumlah',
                'Telepon',
                'Alamat/Asal',
                'Tujuan',
                'Rencana Pulang',
                'Kendaraan',
                'Status',
                'No KK',
                'Kepala Keluarga',
                'Pelapor',
                'Catatan',
            ]);

            foreach ($reports as $report) {
                fputcsv($out, CsvSanitizer::escapeRow([
                    $report->visit_at->format('Y-m-d H:i'),
                    $report->guest_name,
                    $report->guest_count,
                    $report->guest_phone,
                    $report->guest_address,
                    $report->purpose,
                    $report->leave_at?->format('Y-m-d H:i') ?? '',
                    $report->vehicle_plate ?? '',
                    $report->status->label(),
                    $report->family?->maskedNoKk() ?? '',
                    $report->family?->head_of_family_name ?? '',
                    $report->reporter?->name ?? '',
                    $report->notes ?? '',
                ]));
            }

            fclose($out);
        }, 'tamu-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
