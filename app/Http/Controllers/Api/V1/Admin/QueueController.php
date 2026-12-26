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
use Illuminate\Http\Request;

class QueueController extends ApiController
{
    public function __invoke(Request $request): JsonResponse
    {
        $limit = max(1, min((int) $request->integer('limit', 50), 100));

        $verificationsQuery = DataUpdateRequest::query()
            ->where('change_type', ChangeType::Verifikasi)
            ->where('status', RequestStatus::Pending);
        $verificationsCount = (clone $verificationsQuery)->count();
        $verifications = $verificationsQuery
            ->with('requester.family')
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (DataUpdateRequest $item) => [
                'type' => 'verifikasi',
                'id' => $item->id,
                'title' => $item->requester?->name ?? 'Verifikasi akun',
                'subtitle' => $item->requester?->family?->address_block,
                'created_at' => optional($item->created_at)->toIso8601String(),
            ]);

        $lettersQuery = LetterRequest::query()
            ->whereIn('status', [LetterStatus::MenungguVerifikasi, LetterStatus::Diproses]);
        $lettersCount = (clone $lettersQuery)->count();
        $letters = $lettersQuery
            ->with('user')
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (LetterRequest $item) => [
                'type' => 'surat',
                'id' => $item->id,
                'title' => $item->letter_type->label(),
                'subtitle' => $item->user?->name,
                'created_at' => optional($item->created_at)->toIso8601String(),
            ]);

        $complaintsQuery = Complaint::query()
            ->whereIn('status', [ComplaintStatus::Baru, ComplaintStatus::Diproses]);
        $complaintsCount = (clone $complaintsQuery)->count();
        $complaints = $complaintsQuery
            ->with('reporter')
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (Complaint $item) => [
                'type' => 'pengaduan',
                'id' => $item->id,
                'title' => $item->title,
                'subtitle' => $item->reporter?->name,
                'created_at' => optional($item->created_at)->toIso8601String(),
            ]);

        $paymentsQuery = DuesPayment::query()
            ->where('status', DuesPaymentStatus::Pending);
        $paymentsCount = (clone $paymentsQuery)->count();
        $payments = $paymentsQuery
            ->with('bill.family')
            ->latest()
            ->limit($limit)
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
            ->take($limit)
            ->values();

        return $this->ok([
            'counts' => [
                'verifikasi' => $verificationsCount,
                'surat' => $lettersCount,
                'pengaduan' => $complaintsCount,
                'iuran' => $paymentsCount,
            ],
            'data' => $data,
        ]);
    }
}
