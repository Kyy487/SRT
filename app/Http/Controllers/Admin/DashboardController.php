<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChangeType;
use App\Enums\ComplaintStatus;
use App\Enums\DuesBillStatus;
use App\Enums\DuesPaymentStatus;
use App\Enums\GuestReportStatus;
use App\Enums\LetterStatus;
use App\Enums\RequestStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\DataUpdateRequest;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\GuestReport;
use App\Models\LetterRequest;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $unpaidTotal = (int) DuesBill::where('status', '!=', DuesBillStatus::Lunas)
            ->selectRaw('COALESCE(SUM(amount - paid_amount), 0) as total')
            ->value('total');

        return view('admin.dashboard', [
            'families' => Family::count(),
            'members' => FamilyMember::count(),
            'citizens' => User::where('role', Role::Warga)->count(),
            'pendingVerifications' => DataUpdateRequest::where('change_type', ChangeType::Verifikasi)
                ->where('status', RequestStatus::Pending)->count(),
            'pendingDataUpdates' => DataUpdateRequest::where('change_type', '!=', ChangeType::Verifikasi)
                ->where('status', RequestStatus::Pending)->count(),
            'lettersByStatus' => LetterRequest::selectRaw('status, count(*) as total')
                ->groupBy('status')->pluck('total', 'status'),
            'pendingLetters' => LetterRequest::where('status', LetterStatus::MenungguVerifikasi)->count(),
            'pendingComplaints' => Complaint::where('status', ComplaintStatus::Baru)->count(),
            'pendingDuesPayments' => DuesPayment::where('status', DuesPaymentStatus::Pending)->count(),
            'todayGuests' => GuestReport::whereBetween('visit_at', [today()->startOfDay(), today()->endOfDay()])
                ->where('status', GuestReportStatus::Dilaporkan)->count(),
            'unpaidTotal' => $unpaidTotal,
        ]);
    }
}
