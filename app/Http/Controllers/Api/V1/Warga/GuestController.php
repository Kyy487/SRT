<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Enums\GuestReportStatus;
use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\CancelGuestReportRequest;
use App\Http\Requests\StoreGuestReportRequest;
use App\Models\GuestReport;
use App\Services\GuestReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GuestController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = GuestReport::where('family_id', $request->user()->family_id)->latest('visit_at');

        return $this->paginated($query->paginate($this->pagination($request)), fn (GuestReport $guest) => $this->guestPayload($guest));
    }

    public function store(StoreGuestReportRequest $request, GuestReportService $service): JsonResponse
    {
        $guest = $service->create($request->user(), $request->validated());

        return $this->ok(['guest' => $this->guestPayload($guest)], 201);
    }

    public function cancel(CancelGuestReportRequest $request, GuestReport $tamu, GuestReportService $service): JsonResponse
    {
        $this->authorize('cancel', $tamu);

        $guest = $service->transition($tamu, $request->user(), GuestReportStatus::Dibatalkan, $request->validated('note'));

        return $this->ok(['guest' => $this->guestPayload($guest)]);
    }
}
