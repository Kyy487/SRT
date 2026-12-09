<?php

namespace App\Services;

use App\Enums\DuesBillStatus;
use App\Enums\DuesPaymentStatus;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DuesPaymentService
{
    public function __construct(private ActivityLogger $logger) {}

    public function submit(
        DuesBill $bill,
        User $user,
        int $amount,
        CarbonInterface $paidAt,
        string $proofPath,
    ): DuesPayment {
        return DB::transaction(function () use ($bill, $user, $amount, $paidAt, $proofPath) {
            $locked = DuesBill::whereKey($bill->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === DuesBillStatus::Lunas) {
                throw ValidationException::withMessages(['paid_amount' => 'Tagihan ini sudah lunas.']);
            }

            if ($locked->payments()->where('status', DuesPaymentStatus::Pending)->exists()) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Masih ada bukti pembayaran yang menunggu verifikasi.',
                ]);
            }

            $outstanding = $locked->outstanding();

            if ($amount <= 0 || $amount > $outstanding) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Nominal harus antara 1 dan sisa tagihan (Rp'.number_format($outstanding, 0, ',', '.').').',
                ]);
            }

            $payment = $locked->payments()->create([
                'paid_amount' => $amount,
                'paid_at' => CarbonImmutable::instance($paidAt)->toDateString(),
                'proof_path' => $proofPath,
                'status' => DuesPaymentStatus::Pending,
            ]);

            $this->logger->log($user, 'dues.payment.submit', $payment, 'Bukti pembayaran iuran dikirim.', [
                'bill_id' => $locked->id,
                'amount' => $amount,
            ]);

            return $payment;
        });
    }

    public function verify(DuesPayment $payment, User $actor): void
    {
        DB::transaction(function () use ($payment, $actor) {
            $lockedPayment = DuesPayment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $bill = DuesBill::whereKey($lockedPayment->dues_bill_id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== DuesPaymentStatus::Pending) {
                throw ValidationException::withMessages(['payment' => 'Pembayaran sudah diproses.']);
            }

            if ($lockedPayment->paid_amount > $bill->outstanding()) {
                throw ValidationException::withMessages([
                    'payment' => 'Nominal pembayaran melebihi sisa tagihan.',
                ]);
            }

            $lockedPayment->update([
                'status' => DuesPaymentStatus::Verified,
                'verified_by' => $actor->id,
                'verified_at' => now(),
            ]);

            $bill->recalculate();

            $this->logger->log($actor, 'dues.payment.verify', $lockedPayment, 'Pembayaran iuran diverifikasi.', [
                'bill_id' => $bill->id,
                'amount' => $lockedPayment->paid_amount,
                'bill_status' => $bill->fresh()->status->value,
            ]);
        });
    }

    public function reject(DuesPayment $payment, User $actor, string $notes): void
    {
        DB::transaction(function () use ($payment, $actor, $notes) {
            $lockedPayment = DuesPayment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== DuesPaymentStatus::Pending) {
                throw ValidationException::withMessages(['payment' => 'Pembayaran sudah diproses.']);
            }

            $lockedPayment->update([
                'status' => DuesPaymentStatus::Rejected,
                'verified_by' => $actor->id,
                'verified_at' => now(),
                'admin_notes' => $notes,
            ]);

            $this->logger->log($actor, 'dues.payment.reject', $lockedPayment, 'Pembayaran iuran ditolak.', [
                'bill_id' => $lockedPayment->dues_bill_id,
                'amount' => $lockedPayment->paid_amount,
                'notes' => $notes,
            ]);
        });
    }
}
