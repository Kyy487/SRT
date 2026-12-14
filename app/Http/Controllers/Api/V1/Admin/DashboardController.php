<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Enums\ChangeType;
use App\Enums\ComplaintStatus;
use App\Enums\DuesBillStatus;
use App\Enums\DuesPaymentStatus;
use App\Enums\GuestReportStatus;
use App\Enums\LetterStatus;
use App\Enums\RequestStatus;
use App\Enums\Role;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Complaint;
use App\Models\DataUpdateRequest;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\Family;
use App\Models\GuestReport;
use App\Models\LetterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends ApiController
{
    public function __invoke(Request $request): JsonResponse
    {
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $monthBilled = (int) DuesBill::whereBetween('period_start', [$monthStart, $monthEnd])->sum('amount');
        $monthPaid = (int) DuesBill::whereBetween('period_start', [$monthStart, $monthEnd])->sum('paid_amount');

        return $this->ok([
            'user' => $this->userPayload($request->user()),
            'families' => Family::count(),
            'citizens' => User::where('role', Role::Warga)->count(),
            'pending_verifications' => DataUpdateRequest::where('change_type', ChangeType::Verifikasi)->where('status', RequestStatus::Pending)->count(),
            'pending_letters' => LetterRequest::where('status', LetterStatus::MenungguVerifikasi)->count(),
            'pending_complaints' => Complaint::where('status', ComplaintStatus::Baru)->count(),
            'pending_payments' => DuesPayment::where('status', DuesPaymentStatus::Pending)->count(),
            'today_guests' => GuestReport::whereBetween('visit_at', [today()->startOfDay(), today()->endOfDay()])->where('status', GuestReportStatus::Dilaporkan)->count(),
            'unpaid_total' => (int) DuesBill::where('status', '!=', DuesBillStatus::Lunas)->selectRaw('COALESCE(SUM(amount - paid_amount), 0) as total')->value('total'),
            'month_billed' => $monthBilled,
            'month_paid' => $monthPaid,
        ]);
    }
}
