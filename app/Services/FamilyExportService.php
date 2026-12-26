<?php

namespace App\Services;

use App\Support\CsvSanitizer;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FamilyExportService
{
    public function csv(Collection $families): StreamedResponse
    {
        $filename = 'kependudukan-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($families) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'No KK', 'Kepala Keluarga', 'Blok', 'Status Hunian',
                'Penerima Bansos', 'Jumlah Anggota', 'Balita', 'Lansia',
            ]);

            foreach ($families as $family) {
                $members = $family->members->where('is_alive', true);
                $balita = $members->filter(fn ($m) => $m->birth_date->age < 5)->count();
                $lansia = $members->filter(fn ($m) => $m->birth_date->age >= 60)->count();

                fputcsv($out, CsvSanitizer::escapeRow([
                    $family->maskedNoKk(),
                    $family->head_of_family_name,
                    $family->address_block,
                    $family->occupancy_status->label(),
                    $family->is_bansos_recipient ? 'Ya' : 'Tidak',
                    $members->count(),
                    $balita,
                    $lansia,
                ]));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
