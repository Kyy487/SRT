<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\ChangeType;
use App\Enums\ComplaintStatus;
use App\Enums\DuesPaymentStatus;
use App\Enums\LetterStatus;
use App\Enums\RequestStatus;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Complaint;
use App\Models\DataUpdateRequest;
use App\Models\DuesPayment;
use App\Models\LetterRequest;
use Illuminate\Http\JsonResponse;

class QueueController extends ApiController
{
    public function __invoke(): JsonResponse
    {
        $verifications = DataUpdateRequest::with('requester.family')
            ->where('change_type', ChangeType::Verifikasi)
            ->where('status', RequestStatus::Pending)
            ->latest()
            ->get()
            ->map(fn (DataUpdateRequest $item) => [
                'type' => 'verifikasi',
                'id' => $item->id,
                'title' => $item->requester?->name ?? 'Verifikasi akun',
                'subtitle' => $item->requester?->family?->address_block,
                'created_at' => optional($item->created_at)->toIso8601String(),
            ]);

        $letters = LetterRequest::with('user')
            ->whereIn('status', [LetterStatus::MenungguVerifikasi, LetterStatus::Diproses])
            ->latest()
            ->get()
            ->map(fn (LetterRequest $item) => [
                'type' => 'surat',
                'id' => $item->id,
                'title' => $item->letter_type->label(),
                'subtitle' => $item->user?->name,
                'created_at' => optional($item->created_at)->toIso8601String(),
            ]);

        $complaints = Complaint::with('reporter')
            ->whereIn('status', [ComplaintStatus::Baru, ComplaintStatus::Diproses])
            ->latest()
            ->get()
            ->map(fn (Complaint $item) => [
                'type' => 'pengaduan',
                'id' => $item->id,
                'title' => $item->title,
                'subtitle' => $item->reporter?->name,
                'created_at' => optional($item->created_at)->toIso8601String(),
            ]);

        $payments = DuesPayment::with('bill.family')
            ->where('status', DuesPaymentStatus::Pending)
            ->latest()
            ->get()
            ->map(fn (DuesPayment $item) => [
                'type' => 'iuran',
                'id' => $item->id,
                'title' => $item->bill?->type->label() ?? 'Pembayaran iuran',
                'subtitle' => $item->bill?->family?->head_of_family_name,
                'created_at' => optional($item->created_at)->toIso8601String(),
            ]);

        $data = $verifications
            ->concat($letters)
            ->concat($complaints)
            ->concat($payments)
            ->sortByDesc('created_at')
            ->values();

        return $this->ok([
            'counts' => [
                'verifikasi' => $verifications->count(),
                'surat' => $letters->count(),
                'pengaduan' => $complaints->count(),
                'iuran' => $payments->count(),
            ],
            'data' => $data,
        ]);
    }
}
