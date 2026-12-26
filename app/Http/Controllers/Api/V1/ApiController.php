<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\DataUpdateRequest;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\Event;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\GuestReport;
use App\Models\LetterRequest;
use App\Models\User;
use App\Services\AgeCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class ApiController extends Controller
{
    protected function ok(array $data = [], int $status = 200): JsonResponse
    {
        return response()->json($data, $status);
    }

    protected function paginated(LengthAwarePaginator $paginator, callable $map): JsonResponse
    {
        return response()->json([
            'data' => collect($paginator->items())->map($map)->values(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    protected function pagination(Request $request, int $default = 15): int
    {
        $perPage = (int) $request->integer('per_page', $default);

        return max(1, min($perPage, 50));
    }

    protected function userPayload(User $user): array
    {
        $user->loadMissing('family.members');

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone_whatsapp' => $user->phone_whatsapp,
            'role' => $user->role->value,
            'jabatan_label' => $user->jabatan?->label(),
            'verification_status' => $user->verification_status->value,
            'verification_label' => $user->verification_status->label(),
            'family' => $user->family ? $this->familyPayload($user->family) : null,
        ];
    }

    protected function familyPayload(Family $family, bool $withMembers = true): array
    {
        if ($withMembers) {
            $family->loadMissing(['members' => fn ($query) => $query->where('is_alive', true)]);
        }

        $missingCounts = [];
        if ($family->getAttribute('members_count') === null) {
            $missingCounts['members'] = fn ($query) => $query->where('is_alive', true);
        }
        if ($family->getAttribute('users_count') === null) {
            $missingCounts[] = 'users';
        }
        if ($missingCounts !== []) {
            $family->loadCount($missingCounts);
        }

        $age = app(AgeCategory::class);

        return [
            'id' => $family->id,
            'no_kk' => $family->maskedNoKk(),
            'head_of_family_name' => $family->head_of_family_name,
            'address_block' => $family->address_block,
            'occupancy_label' => $family->occupancy_status->label(),
            'is_bansos_recipient' => (bool) $family->is_bansos_recipient,
            'members_count' => (int) $family->members_count,
            'users_count' => (int) $family->users_count,
            'members' => $withMembers
                ? $family->members->where('is_alive', true)->map(fn (FamilyMember $member) => $this->memberPayload($member, $age))->values()
                : [],
        ];
    }

    protected function memberPayload(FamilyMember $member, ?AgeCategory $age = null): array
    {
        $age ??= app(AgeCategory::class);

        return [
            'id' => $member->id,
            'full_name' => $member->full_name,
            'nik' => $member->maskedNik(),
            'gender_label' => $member->gender->label(),
            'birth_date' => optional($member->birth_date)->toDateString(),
            'age' => $member->birth_date ? $member->age() : null,
            'relationship_label' => $member->relationship->label(),
            'occupation' => $member->occupation,
        ];
    }

    protected function letterPayload(LetterRequest $letter): array
    {
        $letter->loadMissing(['member', 'user.family']);

        return [
            'id' => $letter->id,
            'letter_type' => $letter->letter_type->value,
            'letter_type_label' => $letter->letter_type->label(),
            'status' => $letter->status->value,
            'status_label' => $letter->status->label(),
            'purpose_description' => $letter->purpose_description,
            'letter_number' => $letter->letter_number,
            'verify_url' => $letter->qr_token ? route('verify.letter', $letter->qr_token) : null,
            'has_pdf' => ! blank($letter->generated_pdf_path),
            'has_attachment' => ! blank($letter->attachment_path),
            'rejection_reason' => $letter->rejection_reason,
            'approved_at' => optional($letter->approved_at)->toIso8601String(),
            'created_at' => optional($letter->created_at)->toIso8601String(),
            'member_name' => $letter->member?->full_name,
            'applicant' => $letter->user ? [
                'name' => $letter->user->name,
                'address_block' => $letter->user->family?->address_block,
            ] : null,
        ];
    }

    protected function complaintPayload(Complaint $complaint, bool $withTransitions = false): array
    {
        $complaint->loadMissing(['updates.actor', 'reporter.family', 'family']);

        $transitions = $withTransitions
            ? collect($complaint->status->transitions())
                ->map(fn ($status) => ['value' => $status->value, 'label' => $status->label()])
                ->values()
            : [];

        return [
            'id' => $complaint->id,
            'category' => $complaint->category->value,
            'category_label' => $complaint->category->label(),
            'title' => $complaint->title,
            'description' => $complaint->description,
            'status' => $complaint->status->value,
            'status_label' => $complaint->status->label(),
            'location_text' => $complaint->location_text,
            'latitude' => $complaint->latitude,
            'longitude' => $complaint->longitude,
            'has_photo' => ! blank($complaint->photo_path),
            'created_at' => optional($complaint->created_at)->toIso8601String(),
            'reporter_name' => $complaint->reporter?->name,
            'reporter_address' => $complaint->family?->address_block ?? $complaint->reporter?->family?->address_block,
            'updates' => $complaint->updates->map(fn ($update) => [
                'status' => $update->status_after->value,
                'note' => $update->note,
                'actor' => $update->actor?->name,
                'actor_name' => $update->actor?->name,
                'created_at' => optional($update->created_at)->toIso8601String(),
            ])->values(),
            'transitions' => $transitions,
        ];
    }

    protected function billPayload(DuesBill $bill, bool $withPayments = false): array
    {
        $relations = ['pendingPayment', 'family'];
        if ($withPayments) {
            $relations[] = 'payments.verifier';
        }
        $bill->loadMissing($relations);

        return [
            'id' => $bill->id,
            'type' => $bill->type->value,
            'type_label' => $bill->type->label(),
            'period_label' => $bill->periodLabel(),
            'amount' => $bill->amount,
            'paid_amount' => $bill->paid_amount,
            'outstanding' => $bill->outstanding(),
            'due_date' => optional($bill->due_date)->toDateString(),
            'status' => $bill->status->value,
            'status_label' => $bill->status->label(),
            'family_head' => $bill->family?->head_of_family_name,
            'family_address' => $bill->family?->address_block,
            'family' => $bill->family ? [
                'head_of_family_name' => $bill->family->head_of_family_name,
                'address_block' => $bill->family->address_block,
            ] : null,
            'has_pending_payment' => $bill->pendingPayment !== null,
            'payments' => $withPayments ? $bill->payments->sortByDesc('id')->values()->map(fn (DuesPayment $payment) => $this->paymentPayload($payment, false))->values() : [],
        ];
    }

    protected function paymentPayload(DuesPayment $payment, bool $withBill = true): array
    {
        $payment->loadMissing(['bill.family', 'verifier']);

        return [
            'id' => $payment->id,
            'paid_amount' => $payment->paid_amount,
            'amount' => $payment->paid_amount,
            'paid_at' => optional($payment->paid_at)->toDateString(),
            'status' => $payment->status->value,
            'status_label' => $payment->status->label(),
            'has_proof' => ! blank($payment->proof_path),
            'admin_notes' => $payment->admin_notes,
            'note' => $payment->admin_notes,
            'created_at' => optional($payment->created_at)->toIso8601String(),
            'bill' => $withBill && $payment->bill ? $this->billPayload($payment->bill) : null,
        ];
    }

    protected function guestPayload(GuestReport $guest): array
    {
        return [
            'id' => $guest->id,
            'guest_name' => $guest->guest_name,
            'guest_phone' => $guest->guest_phone,
            'guest_count' => $guest->guest_count,
            'guest_address' => $guest->guest_address,
            'purpose' => $guest->purpose,
            'visit_at' => optional($guest->visit_at)->format('Y-m-d H:i:s'),
            'leave_at' => optional($guest->leave_at)->format('Y-m-d H:i:s'),
            'vehicle_plate' => $guest->vehicle_plate,
            'notes' => $guest->notes,
            'status' => $guest->status->value,
            'status_label' => $guest->status->label(),
        ];
    }

    protected function announcementPayload(Announcement $announcement): array
    {
        $announcement->loadMissing('author');

        return [
            'id' => $announcement->id,
            'title' => $announcement->title,
            'content' => $announcement->content,
            'priority' => $announcement->priority->value,
            'priority_label' => $announcement->priority->label(),
            'published_at' => optional($announcement->published_at)->toIso8601String(),
            'author' => $announcement->author?->name,
        ];
    }

    protected function eventPayload(Event $event): array
    {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'category' => $event->category->value,
            'category_label' => $event->category->label(),
            'description' => $event->description,
            'location' => $event->location,
            'start_time' => optional($event->start_time)->toIso8601String(),
            'end_time' => optional($event->end_time)->toIso8601String(),
        ];
    }

    protected function verificationPayload(DataUpdateRequest $request): array
    {
        $request->loadMissing('requester.family');
        $payload = $request->payload ?? [];

        return [
            'id' => $request->id,
            'status' => $request->status->value,
            'status_label' => $request->status->label(),
            'admin_notes' => $request->admin_notes,
            'created_at' => optional($request->created_at)->toIso8601String(),
            'nik_last4' => $payload['nik_last4'] ?? null,
            'gender' => $payload['gender'] ?? null,
            'birth_date' => $payload['birth_date'] ?? null,
            'relationship' => $payload['relationship'] ?? null,
            'requester' => $request->requester ? [
                'name' => $request->requester->name,
                'email' => $request->requester->email,
                'phone_whatsapp' => $request->requester->phone_whatsapp,
                'no_kk' => $request->requester->family?->maskedNoKk(),
                'address_block' => $request->requester->family?->address_block,
            ] : null,
        ];
    }

    protected function fileResponse(string $path, ?string $downloadName = null)
    {
        abort_unless(Storage::disk('local')->exists($path), 404);

        if ($downloadName) {
            return Storage::disk('local')->download($path, $downloadName);
        }

        return Storage::disk('local')->response($path);
    }

    protected function dateTimeString($value): ?string
    {
        if (! $value) {
            return null;
        }

        return Carbon::parse($value)->format('Y-m-d H:i:s');
    }
}
