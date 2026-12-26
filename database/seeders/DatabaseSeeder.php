<?php

namespace Database\Seeders;

use App\Enums\AnnouncementPriority;
use App\Enums\ChangeType;
use App\Enums\ComplaintCategory;
use App\Enums\ComplaintStatus;
use App\Enums\DuesFrequency;
use App\Enums\DuesPaymentStatus;
use App\Enums\DuesType;
use App\Enums\EventCategory;
use App\Enums\Gender;
use App\Enums\GuestReportStatus;
use App\Enums\Jabatan;
use App\Enums\LetterStatus;
use App\Enums\LetterType;
use App\Enums\OccupancyStatus;
use App\Enums\Relationship;
use App\Enums\RequestStatus;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\ComplaintUpdate;
use App\Models\DataUpdateRequest;
use App\Models\DuesBill;
use App\Models\DuesPayment;
use App\Models\Event;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\GuestReport;
use App\Models\LetterRequest;
use App\Models\LetterSequence;
use App\Models\User;
use App\Support\IdentityNumber;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ketua = $this->pengurus('Budi Santoso', 'ketua@srt.test', '6281200000001', Jabatan::KetuaRt, '3273010101010001', 'Blok A No. 1');
        $this->pengurus('Siti Aminah', 'sekretaris@srt.test', '6281200000002', Jabatan::Sekretaris, '3273010101010002', 'Blok A No. 2');

        $warga = [];
        $families = [];

        $data = [
            ['Agus Pratama', '3273010101010010', 'Blok B No. 3', Gender::L, '1988-04-12'],
            ['Dewi Lestari', '3273010101010011', 'Blok B No. 4', Gender::P, '1990-08-21'],
            ['Rudi Hartono', '3273010101010012', 'Blok C No. 5', Gender::L, '1975-01-30'],
            ['Nina Marlina', '3273010101010013', 'Blok C No. 6', Gender::P, '1995-11-09'],
            ['Joko Widodo', '3273010101010014', 'Blok D No. 7', Gender::L, '1968-06-17'],
        ];

        foreach ($data as $i => [$name, $nik, $block, $gender, $birth]) {
            $family = Family::create([
                'no_kk' => $nik,
                'head_of_family_name' => $name,
                'address_block' => $block,
                'occupancy_status' => $i === 4 ? OccupancyStatus::Kos : OccupancyStatus::Tetap,
                'is_bansos_recipient' => $i === 4,
            ]);

            $member = FamilyMember::create([
                'family_id' => $family->id,
                'nik' => $nik,
                'full_name' => $name,
                'gender' => $gender,
                'birth_date' => $birth,
                'relationship' => Relationship::KepalaKeluarga,
                'occupation' => 'Karyawan',
            ]);

            $family->members()->create([
                'nik' => substr($nik, 0, 14).str_pad((string) ($i + 90), 2, '0', STR_PAD_LEFT),
                'full_name' => 'Anak '.explode(' ', $name)[0],
                'gender' => $i % 2 === 0 ? Gender::P : Gender::L,
                'birth_date' => now()->subYears(8 + $i)->toDateString(),
                'relationship' => Relationship::Anak,
            ]);

            $warga[] = User::create([
                'family_id' => $family->id,
                'member_id' => $member->id,
                'name' => $name,
                'email' => 'warga'.($i + 1).'@srt.test',
                'phone_whatsapp' => '62813000000'.($i + 10),
                'password' => 'password',
                'role' => Role::Warga,
                'verification_status' => VerificationStatus::Approved,
                'verified_by' => $ketua->id,
                'verified_at' => now(),
            ]);

            $families[] = $family;
        }

        $pendingUser = User::create([
            'family_id' => Family::first()->id,
            'name' => 'Calon Warga',
            'email' => 'pending@srt.test',
            'phone_whatsapp' => '6281400000000',
            'password' => 'password',
            'role' => Role::Warga,
            'verification_status' => VerificationStatus::Pending,
        ]);

        $pendingNik = '3273010101010099';
        $pendingKkPath = $this->demoVerificationPhoto($pendingUser->id, 'kk');
        $pendingKtpPath = $this->demoVerificationPhoto($pendingUser->id, 'ktp');

        DataUpdateRequest::create([
            'family_id' => $pendingUser->family_id,
            'requested_by' => $pendingUser->id,
            'change_type' => ChangeType::Verifikasi,
            'payload' => [
                'nik' => $pendingNik,
                'nik_hash' => IdentityNumber::hash($pendingNik),
                'nik_last4' => IdentityNumber::last4($pendingNik),
                'gender' => Gender::L->value,
                'birth_date' => '1994-05-15',
                'relationship' => Relationship::Anak->value,
                'kk_photo_path' => $pendingKkPath,
                'ktp_photo_path' => $pendingKtpPath,
            ],
            'supporting_doc_path' => $pendingKkPath,
            'status' => RequestStatus::Pending,
        ]);

        $this->seedDues($families, $warga, $ketua);
        $this->seedComplaints($warga, $ketua);
        $this->seedGuestReports($warga);

        LetterSequence::updateOrCreate(
            ['year' => 2026],
            ['last_number' => 1],
        );

        LetterRequest::create([
            'user_id' => $warga[0]->id,
            'family_member_id' => $warga[0]->member_id,
            'letter_type' => LetterType::Domisili,
            'purpose_description' => 'Pembuatan rekening bank.',
            'attachment_path' => $this->demoAttachment(),
            'status' => LetterStatus::Selesai,
            'letter_number' => '001/RT'.config('srt.rt').'-RW'.config('srt.rw').'/XII/2026',
            'qr_token' => Str::random(40),
            'approved_by' => $ketua->id,
            'approved_at' => now(),
        ]);

        LetterRequest::create([
            'user_id' => $warga[1]->id,
            'family_member_id' => $warga[1]->member_id,
            'letter_type' => LetterType::Skck,
            'purpose_description' => 'Melamar pekerjaan.',
            'attachment_path' => $this->demoAttachment(),
            'status' => LetterStatus::MenungguVerifikasi,
        ]);

        DataUpdateRequest::create([
            'family_id' => $warga[2]->family_id,
            'requested_by' => $warga[2]->id,
            'change_type' => ChangeType::Kelahiran,
            'payload' => [
                'description' => 'Kelahiran anak ketiga.',
                'member' => [
                    'nik' => '3273010101019912',
                    'full_name' => 'Bayi Hartono',
                    'gender' => 'P',
                    'birth_date' => now()->subMonth()->toDateString(),
                    'relationship' => 'anak',
                ],
            ],
            'status' => RequestStatus::Pending,
        ]);

        Event::create([
            'created_by' => $ketua->id,
            'title' => 'Kerja Bakti Bulanan',
            'category' => EventCategory::KerjaBakti,
            'description' => 'Membersihkan saluran air dan area taman RT.',
            'location' => 'Lapangan RT',
            'start_time' => now()->addDays(3)->setTime(7, 0),
            'end_time' => now()->addDays(3)->setTime(10, 0),
        ]);

        Event::create([
            'created_by' => $ketua->id,
            'title' => 'Posyandu Balita',
            'category' => EventCategory::Posyandu,
            'description' => 'Pemeriksaan rutin balita dan imunisasi.',
            'location' => 'Balai RW',
            'start_time' => now()->addDays(7)->setTime(8, 0),
            'end_time' => now()->addDays(7)->setTime(12, 0),
        ]);

        Announcement::create([
            'author_id' => $ketua->id,
            'title' => 'Iuran Keamanan Bulan Ini',
            'content' => 'Mohon partisipasi iuran keamanan sebesar Rp50.000 paling lambat tanggal 25. Terima kasih.',
            'priority' => AnnouncementPriority::Penting,
            'published_at' => now(),
        ]);

        Announcement::create([
            'author_id' => $ketua->id,
            'title' => 'Jadwal Pengambilan Air Bersih',
            'content' => 'Pengambilan air bersih dilakukan setiap Selasa dan Jumat pukul 16.00 di pos RT.',
            'priority' => AnnouncementPriority::Normal,
            'published_at' => now(),
        ]);
    }

    /**
     * @param  array<int, Family>  $families
     * @param  array<int, User>  $warga
     */
    private function seedDues(array $families, array $warga, User $ketua): void
    {
        $frequency = DuesFrequency::Bulanan;
        $current = $frequency->normalizeStart(now());
        $previous = $current->subMonth();

        foreach ($families as $family) {
            foreach ([DuesType::Sampah, DuesType::Kas] as $type) {
                DuesBill::create([
                    'family_id' => $family->id,
                    'type' => $type,
                    'frequency' => $frequency,
                    'period_start' => $current,
                    'period_end' => $frequency->periodEnd($current),
                    'amount' => $type->defaultAmount($frequency),
                    'paid_amount' => 0,
                    'due_date' => $frequency->periodEnd($current),
                    'status' => 'belum_bayar',
                ]);
            }

            DuesBill::create([
                'family_id' => $family->id,
                'type' => DuesType::Sampah,
                'frequency' => $frequency,
                'period_start' => $previous,
                'period_end' => $frequency->periodEnd($previous),
                'amount' => DuesType::Sampah->defaultAmount($frequency),
                'paid_amount' => 0,
                'due_date' => $frequency->periodEnd($previous),
                'status' => 'belum_bayar',
            ]);
        }

        $currentBills = DuesBill::where('period_start', $current)->get()
            ->keyBy(fn ($bill) => $bill->family_id.'-'.$bill->type->value);
        $previousBills = DuesBill::where('period_start', $previous)->get()
            ->keyBy(fn ($bill) => $bill->family_id.'-'.$bill->type->value);

        $verifiedPartial = DuesPayment::create([
            'dues_bill_id' => $currentBills[$warga[0]->family_id.'-sampah']->id,
            'paid_amount' => 20000,
            'paid_at' => now()->subDays(3),
            'proof_path' => $this->demoProof(),
            'status' => DuesPaymentStatus::Verified,
            'verified_by' => $ketua->id,
            'verified_at' => now()->subDays(2),
        ]);
        $verifiedPartial->bill->recalculate();

        DuesPayment::create([
            'dues_bill_id' => $currentBills[$warga[1]->family_id.'-kas']->id,
            'paid_amount' => 20000,
            'paid_at' => now()->subDay(),
            'proof_path' => $this->demoProof(),
            'status' => DuesPaymentStatus::Pending,
        ]);

        DuesPayment::create([
            'dues_bill_id' => $currentBills[$warga[2]->family_id.'-sampah']->id,
            'paid_amount' => 25000,
            'paid_at' => now()->subDays(4),
            'proof_path' => $this->demoProof(),
            'status' => DuesPaymentStatus::Rejected,
            'verified_by' => $ketua->id,
            'verified_at' => now()->subDays(3),
            'admin_notes' => 'Nominal tidak sesuai dengan bukti transfer.',
        ]);

        $paidOff = DuesPayment::create([
            'dues_bill_id' => $previousBills[$warga[3]->family_id.'-sampah']->id,
            'paid_amount' => DuesType::Sampah->defaultAmount($frequency),
            'paid_at' => $previous->addDays(10),
            'proof_path' => $this->demoProof(),
            'status' => DuesPaymentStatus::Verified,
            'verified_by' => $ketua->id,
            'verified_at' => $previous->addDays(11),
        ]);
        $paidOff->bill->recalculate();

        ActivityLog::create([
            'actor_id' => $ketua->id,
            'action' => 'dues.payment.verify',
            'subject_type' => $verifiedPartial->getMorphClass(),
            'subject_id' => $verifiedPartial->id,
            'description' => 'Verifikasi pembayaran iuran sebagian.',
            'properties' => ['paid_amount' => 20000],
            'ip_address' => '127.0.0.1',
        ]);
    }

    /**
     * @param  array<int, User>  $warga
     */
    private function seedComplaints(array $warga, User $ketua): void
    {
        $baru = Complaint::create([
            'family_id' => $warga[0]->family_id,
            'reported_by' => $warga[0]->id,
            'category' => ComplaintCategory::Kebersihan,
            'title' => 'Sampah menumpuk di dekat pos ronda',
            'description' => 'Sampah tidak diangkut sejak tiga hari lalu dan mulai berbau.',
            'location_text' => 'Dekat pos ronda Blok B',
            'status' => ComplaintStatus::Baru,
        ]);

        $diproses = Complaint::create([
            'family_id' => $warga[1]->family_id,
            'reported_by' => $warga[1]->id,
            'category' => ComplaintCategory::Keamanan,
            'title' => 'Lampu jalan mati di Blok B',
            'description' => 'Lampu penerangan padam sehingga gang gelap pada malam hari.',
            'location_text' => 'Gang Blok B No. 4',
            'latitude' => -6.914744,
            'longitude' => 107.609810,
            'status' => ComplaintStatus::Diproses,
        ]);
        ComplaintUpdate::create([
            'complaint_id' => $diproses->id,
            'actor_id' => $ketua->id,
            'status_after' => ComplaintStatus::Diproses,
            'note' => 'Sudah diteruskan ke petugas kelurahan.',
        ]);

        $selesai = Complaint::create([
            'family_id' => $warga[2]->family_id,
            'reported_by' => $warga[2]->id,
            'category' => ComplaintCategory::Infrastruktur,
            'title' => 'Saluran air tersumbat',
            'description' => 'Air tidak mengalir saat hujan sehingga jalan tergenang.',
            'location_text' => 'Depan Blok C No. 5',
            'status' => ComplaintStatus::Selesai,
        ]);
        ComplaintUpdate::create([
            'complaint_id' => $selesai->id,
            'actor_id' => $ketua->id,
            'status_after' => ComplaintStatus::Diproses,
            'note' => 'Petugas akan mengecek lokasi.',
        ]);
        ComplaintUpdate::create([
            'complaint_id' => $selesai->id,
            'actor_id' => $ketua->id,
            'status_after' => ComplaintStatus::Selesai,
            'note' => 'Saluran sudah dibersihkan bersama warga.',
        ]);

        $ditolak = Complaint::create([
            'family_id' => $warga[3]->family_id,
            'reported_by' => $warga[3]->id,
            'category' => ComplaintCategory::Lain,
            'title' => 'Permintaan pindah rumah',
            'description' => 'Mohon bantuan pindah rumah ke luar RT.',
            'status' => ComplaintStatus::Ditolak,
        ]);
        ComplaintUpdate::create([
            'complaint_id' => $ditolak->id,
            'actor_id' => $ketua->id,
            'status_after' => ComplaintStatus::Ditolak,
            'note' => 'Bukan kewenangan pengurus RT.',
        ]);

        ActivityLog::create([
            'actor_id' => $warga[0]->id,
            'action' => 'complaint.create',
            'subject_type' => $baru->getMorphClass(),
            'subject_id' => $baru->id,
            'description' => 'Pengaduan baru dibuat.',
            'ip_address' => '127.0.0.1',
        ]);

        ActivityLog::create([
            'actor_id' => $ketua->id,
            'action' => 'complaint.status',
            'subject_type' => $diproses->getMorphClass(),
            'subject_id' => $diproses->id,
            'description' => 'Status pengaduan diubah menjadi Diproses.',
            'properties' => ['to' => 'diproses'],
            'ip_address' => '127.0.0.1',
        ]);
    }

    /**
     * @param  array<int, User>  $warga
     */
    private function seedGuestReports(array $warga): void
    {
        $today = GuestReport::create([
            'family_id' => $warga[0]->family_id,
            'reported_by' => $warga[0]->id,
            'guest_name' => 'Hendra Gunawan',
            'guest_phone' => '6281555000111',
            'guest_count' => 2,
            'guest_address' => 'Jl. Melati No. 8, Bandung',
            'purpose' => 'Silaturahmi keluarga',
            'visit_at' => now()->setTime(16, 0),
            'leave_at' => now()->setTime(19, 0),
            'vehicle_plate' => 'D 1234 AB',
            'notes' => 'Membawa dua anak.',
            'status' => GuestReportStatus::Dilaporkan,
        ]);

        GuestReport::create([
            'family_id' => $warga[1]->family_id,
            'reported_by' => $warga[1]->id,
            'guest_name' => 'Rina Kurnia',
            'guest_phone' => '6281555000222',
            'guest_count' => 1,
            'guest_address' => 'Jl. Kenanga No. 12, Bandung',
            'purpose' => 'Mengantar paket',
            'visit_at' => now()->addDay()->setTime(10, 0),
            'leave_at' => now()->addDay()->setTime(11, 0),
            'vehicle_plate' => 'B 5678 CD',
            'status' => GuestReportStatus::Dilaporkan,
        ]);

        GuestReport::create([
            'family_id' => $warga[2]->family_id,
            'reported_by' => $warga[2]->id,
            'guest_name' => 'Tamu Batal',
            'guest_phone' => '6281555000333',
            'guest_count' => 3,
            'guest_address' => 'Jl. Anggrek No. 3, Bandung',
            'purpose' => 'Acara keluarga',
            'visit_at' => now()->subDay()->setTime(9, 0),
            'leave_at' => now()->subDay()->setTime(12, 0),
            'status' => GuestReportStatus::Dibatalkan,
            'notes' => 'Acara keluarga dibatalkan.',
        ]);

        ActivityLog::create([
            'actor_id' => $warga[0]->id,
            'action' => 'guest_report.create',
            'subject_type' => $today->getMorphClass(),
            'subject_id' => $today->id,
            'description' => 'Laporan tamu dibuat oleh warga.',
            'ip_address' => '127.0.0.1',
        ]);
    }

    private function demoAttachment(): string
    {
        $path = 'letters/seed/contoh.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\nContoh lampiran demo SRT Digital.\n%%EOF");

        return $path;
    }

    private function demoProof(): string
    {
        $path = 'dues/seed/bukti.txt';
        Storage::disk('local')->put($path, 'Bukti pembayaran demo SRT Digital.');

        return $path;
    }

    private function demoVerificationPhoto(int $userId, string $type): string
    {
        $path = "verifications/{$userId}/{$type}.jpg";
        Storage::disk('local')->put($path, 'Foto verifikasi demo SRT Digital.');

        return $path;
    }

    private function pengurus(
        string $name,
        string $email,
        string $phone,
        Jabatan $jabatan,
        string $noKk,
        string $block,
    ): User {
        $family = Family::create([
            'no_kk' => $noKk,
            'head_of_family_name' => $name,
            'address_block' => $block,
            'occupancy_status' => OccupancyStatus::Tetap,
        ]);

        $member = FamilyMember::create([
            'family_id' => $family->id,
            'nik' => $noKk,
            'full_name' => $name,
            'gender' => $jabatan === Jabatan::KetuaRt ? Gender::L : Gender::P,
            'birth_date' => now()->subYears(45)->toDateString(),
            'relationship' => Relationship::KepalaKeluarga,
            'occupation' => 'Pengurus RT',
        ]);

        return User::create([
            'family_id' => $family->id,
            'member_id' => $member->id,
            'name' => $name,
            'email' => $email,
            'phone_whatsapp' => $phone,
            'password' => 'password',
            'role' => Role::Pengurus,
            'jabatan' => $jabatan,
            'verification_status' => VerificationStatus::Approved,
            'verified_at' => now(),
        ]);
    }
}
