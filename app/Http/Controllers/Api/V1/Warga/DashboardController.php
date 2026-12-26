<?php

namespace App\Http\Controllers\Api\V1\Warga;

use App\Enums\ComplaintStatus;
use App\Enums\DuesBillStatus;
use App\Enums\GuestReportStatus;
use App\Enums\LetterStatus;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\DuesBill;
use App\Models\Event;
use App\Models\GuestReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends ApiController
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user()->load(['family.members' => fn ($query) => $query->where('is_alive', true)]);

        $nextBill = DuesBill::where('family_id', $user->family_id)
            ->where('status', '!=', DuesBillStatus::Lunas)
            ->with(['pendingPayment', 'family'])
            ->orderBy('due_date')
            ->orderByDesc('id')
            ->first();

        $totalOutstanding = (int) DuesBill::where('family_id', $user->family_id)
            ->where('status', '!=', DuesBillStatus::Lunas)
            ->selectRaw('COALESCE(SUM(amount - paid_amount), 0) as total')
            ->value('total');

        $openComplaints = Complaint::where('family_id', $user->family_id)
            ->whereNotIn('status', [ComplaintStatus::Selesai, ComplaintStatus::Ditolak])
            ->count();

        $activeLetters = $user->letterRequests()
            ->whereIn('status', [LetterStatus::MenungguVerifikasi, LetterStatus::Diproses])
            ->count();

        $today = today();
        $todayGuests = GuestReport::where('family_id', $user->family_id)
            ->whereBetween('visit_at', [$today->copy()->startOfDay(), $today->copy()->endOfDay()])
            ->where('status', GuestReportStatus::Dilaporkan)
            ->count();

        $recentLetters = $user->letterRequests()->with(['member', 'user.family'])->latest()->take(5)->get();
        $announcements = Announcement::published()->with('author')->latest('published_at')->take(3)->get();
        $events = Event::where('end_time', '>=', now())->orderBy('start_time')->take(5)->get();

        return $this->ok([
            'user' => $this->userPayload($user),
            'outstanding_total' => $totalOutstanding,
            'next_bill' => $nextBill ? $this->billPayload($nextBill) : null,
            'open_complaints' => $openComplaints,
            'active_letters' => $activeLetters,
            'today_guests' => $todayGuests,
            'recent_letters' => $recentLetters->map(fn ($letter) => $this->letterPayload($letter))->values(),
            'announcements' => $announcements->map(fn ($announcement) => $this->announcementPayload($announcement))->values(),
            'upcoming_events' => $events->map(fn ($event) => $this->eventPayload($event))->values(),
        ]);
    }
}
