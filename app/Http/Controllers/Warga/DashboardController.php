<?php

namespace App\Http\Controllers\Warga;

use App\Enums\ComplaintStatus;
use App\Enums\DuesBillStatus;
use App\Enums\GuestReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\DuesBill;
use App\Models\Event;
use App\Models\GuestReport;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load('family.members');

        $totalOutstanding = (int) DuesBill::where('family_id', $user->family_id)
            ->where('status', '!=', DuesBillStatus::Lunas)
            ->selectRaw('COALESCE(SUM(amount - paid_amount), 0) as total')
            ->value('total');

        $openComplaints = Complaint::where('family_id', $user->family_id)
            ->whereNotIn('status', [ComplaintStatus::Selesai, ComplaintStatus::Ditolak])
            ->count();

        $today = today();

        $todayGuests = GuestReport::where('family_id', $user->family_id)
            ->whereBetween('visit_at', [$today->copy()->startOfDay(), $today->copy()->endOfDay()])
            ->where('status', GuestReportStatus::Dilaporkan)
            ->count();

        return view('warga.dashboard', [
            'user' => $user,
            'family' => $user->family,
            'letters' => $user->letterRequests()->latest()->take(5)->get(),
            'upcoming' => Event::where('end_time', '>=', now())->orderBy('start_time')->take(5)->get(),
            'announcements' => Announcement::published()->latest('published_at')->take(3)->get(),
            'totalOutstanding' => $totalOutstanding,
            'openComplaints' => $openComplaints,
            'todayGuests' => $todayGuests,
        ]);
    }
}
