# 02 — Skema Database (MySQL 8)

InnoDB, utf8mb4. 14 tabel: 8 tabel inti Fase 1 + 5 tabel Fase 2 (CR-02) + 1 tabel Fase 3 (CR-04).

## ERD
```
families 1---N users            (users.member_id -> family_members, UNIQUE, NULLABLE)
families 1---N family_members
families 1---N data_update_requests
users    1---N data_update_requests (requested_by / verified_by)
users    1---N letter_requests
family_members 1---N letter_requests (nullable)
users    1---N events
users    1---N announcements
letter_sequences (independen)
families 1---N complaints
users    1---N complaints (reported_by)
complaints 1---N complaint_updates
users    1---N complaint_updates (actor_id)
families 1---N dues_bills
dues_bills 1---N dues_payments
users    1---N dues_payments (verified_by, nullable)
users    1---N activity_logs (actor_id, nullable)
families 1---N guest_reports
users    1---N guest_reports (reported_by)
```

## Urutan Migrasi
```
families -> family_members -> users -> data_update_requests
         -> letter_sequences -> letter_requests -> events -> announcements
         -> complaints -> complaint_updates -> dues_bills -> dues_payments
         -> activity_logs -> guest_reports
```
(`users` dibuat setelah `family_members` karena FK `member_id`.)

## DDL
```sql
CREATE TABLE families (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  no_kk VARCHAR(16) NOT NULL, -- CR-09A: plaintext sementara (kompatibilitas), read-path beralih ke hash (CR-09B)
  no_kk_hash CHAR(64) NULL,
  no_kk_encrypted TEXT NULL,
  no_kk_last4 CHAR(4) NULL,
  head_of_family_name VARCHAR(150) NOT NULL,
  address_block VARCHAR(100) NOT NULL,
  occupancy_status ENUM('tetap','kontrak','kos') NOT NULL DEFAULT 'tetap',
  is_bansos_recipient TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_families_no_kk (no_kk),
  UNIQUE KEY families_no_kk_hash_unique (no_kk_hash),
  KEY idx_families_occupancy (occupancy_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE family_members (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  family_id BIGINT UNSIGNED NOT NULL,
  nik VARCHAR(16) NOT NULL, -- CR-09A: plaintext sementara (kompatibilitas), read-path beralih ke hash (CR-09B)
  nik_hash CHAR(64) NULL,
  nik_encrypted TEXT NULL,
  nik_last4 CHAR(4) NULL,
  full_name VARCHAR(150) NOT NULL,
  gender ENUM('L','P') NOT NULL,
  birth_date DATE NOT NULL,
  relationship ENUM('kepala_keluarga','istri','anak','famili_lain') NOT NULL,
  occupation VARCHAR(100) NULL,
  is_alive TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_members_nik (nik),
  UNIQUE KEY family_members_nik_hash_unique (nik_hash),
  KEY idx_members_family (family_id),
  KEY idx_members_birth (birth_date),
  CONSTRAINT fk_members_family FOREIGN KEY (family_id)
    REFERENCES families(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  family_id BIGINT UNSIGNED NOT NULL,
  member_id BIGINT UNSIGNED NULL,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone_whatsapp VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('warga','pengurus') NOT NULL DEFAULT 'warga',
  jabatan ENUM('ketua_rt','sekretaris') NULL,
  verification_status ENUM('unverified','pending','approved','rejected')
        NOT NULL DEFAULT 'unverified',
  verified_by BIGINT UNSIGNED NULL,
  verified_at TIMESTAMP NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_phone (phone_whatsapp),
  UNIQUE KEY uq_users_member (member_id),
  KEY idx_users_family (family_id),
  KEY idx_users_verification (verification_status),
  CONSTRAINT fk_users_family FOREIGN KEY (family_id)
    REFERENCES families(id) ON DELETE CASCADE,
  CONSTRAINT fk_users_member FOREIGN KEY (member_id)
    REFERENCES family_members(id) ON DELETE SET NULL,
  CONSTRAINT fk_users_verifier FOREIGN KEY (verified_by)
    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE data_update_requests (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  family_id BIGINT UNSIGNED NOT NULL,
  requested_by BIGINT UNSIGNED NOT NULL,
  change_type ENUM('verifikasi','kelahiran','kematian','pindah','ubah_data') NOT NULL,
  payload JSON NOT NULL,
  supporting_doc_path VARCHAR(255) NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  verified_by BIGINT UNSIGNED NULL,
  admin_notes TEXT NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  KEY idx_dur_status (status),
  KEY idx_dur_type (change_type),
  KEY idx_dur_family (family_id),
  CONSTRAINT fk_dur_family FOREIGN KEY (family_id) REFERENCES families(id) ON DELETE CASCADE,
  CONSTRAINT fk_dur_requester FOREIGN KEY (requested_by) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_dur_verifier FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE letter_sequences (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  year SMALLINT UNSIGNED NOT NULL,
  last_number INT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY uq_seq_year (year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE letter_requests (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  family_member_id BIGINT UNSIGNED NULL,
  letter_type ENUM('domisili','ktp_kk','skck','usaha','kematian') NOT NULL,
  purpose_description TEXT NOT NULL,
  attachment_path VARCHAR(255) NOT NULL,
  status ENUM('menunggu_verifikasi','diproses','selesai','ditolak')
         NOT NULL DEFAULT 'menunggu_verifikasi',
  letter_number VARCHAR(50) NULL,
  qr_token VARCHAR(64) NULL,
  generated_pdf_path VARCHAR(255) NULL,
  approved_by BIGINT UNSIGNED NULL,
  rejection_reason TEXT NULL,
  approved_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_letter_number (letter_number),
  UNIQUE KEY uq_letter_qr (qr_token),
  KEY idx_letter_user (user_id),
  KEY idx_letter_status (status),
  CONSTRAINT fk_letter_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_letter_member FOREIGN KEY (family_member_id) REFERENCES family_members(id) ON DELETE SET NULL,
  CONSTRAINT fk_letter_approver FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  created_by BIGINT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  category ENUM('kerja_bakti','rapat','sampah','posyandu','bansos') NOT NULL,
  description TEXT NULL,
  location VARCHAR(150) NOT NULL,
  start_time DATETIME NOT NULL,
  end_time DATETIME NOT NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  KEY idx_events_start (start_time),
  CONSTRAINT fk_events_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE announcements (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  author_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  content TEXT NOT NULL,
  priority ENUM('normal','penting','darurat') NOT NULL DEFAULT 'normal',
  published_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
  KEY idx_ann_published (published_at),
  CONSTRAINT fk_ann_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## Catatan
- CR-09A (additive): `families.no_kk` dan `family_members.nik` mendapat kolom `*_hash` (HMAC SHA-256, unique), `*_encrypted` (Laravel Crypt), `*_last4`; plaintext masih disimpan sementara untuk kompatibilitas.
- CR-09B: lookup/login/register/verifikasi/search/export memakai hash/masked; plaintext belum di-drop (CR-09C setelah verifikasi data).
- Kategori usia dihitung dari `birth_date`, bukan kolom.
- `users.family_id` TIDAK unik; satu KK dapat memiliki banyak akun.
- `users.member_id` UNIQUE; satu anggota `family_members` hanya dapat memiliki satu akun.
- `member_id` NULL selama belum `approved`; UNIQUE mengizinkan banyak NULL.

## DDL Tambahan CR-02 (Fase 2)

- `complaints`: `id`, `family_id` FK, `reported_by` FK users, `category`, `title`,
  `description`, `photo_path` NULL, `latitude` DECIMAL(10,7) NULL,
  `longitude` DECIMAL(10,7) NULL, `location_text` NULL, `status`, timestamps.
  Index: `family_id`, `status`, `category`.
- `complaint_updates`: `id`, `complaint_id` FK cascade, `actor_id` FK users,
  `status_after`, `note` NULL, timestamps.
- `dues_bills`: `id`, `family_id` FK cascade, `type` enum `sampah|kas`,
  `frequency` enum `mingguan|bulanan`, `period_start` DATE, `period_end` DATE,
  `amount` UNSIGNED INT, `paid_amount` UNSIGNED INT default 0, `due_date` DATE,
  `status` enum `belum_bayar|sebagian|lunas`, timestamps.
  UNIQUE (`family_id`,`type`,`frequency`,`period_start`); index status, (type,frequency),
  period_start, due_date.
- `dues_payments`: `id`, `dues_bill_id` FK cascade, `paid_amount` UNSIGNED INT,
  `paid_at` DATE, `proof_path` NULL, `status` enum `pending|verified|rejected`,
  `verified_by` FK users NULL, `verified_at` NULL, `admin_notes` NULL, timestamps.
  Index: (`dues_bill_id`,`status`), status.
- `activity_logs`: `id`, `actor_id` FK users NULL, `action`, `subject_type` NULL,
  `subject_id` NULL, `description`, `properties` JSON NULL, `ip_address` NULL,
  `created_at` saja (tanpa updated_at). Index: actor_id, action, (subject_type,subject_id), created_at.

## DDL Tambahan CR-04 (Fase 3)

- `guest_reports`: `id`, `family_id` FK cascade, `reported_by` FK users cascade,
  `guest_name` VARCHAR(150), `guest_phone` VARCHAR(20), `guest_count` TINYINT UNSIGNED
  default 1, `guest_address` VARCHAR(255), `purpose` VARCHAR(150), `visit_at` DATETIME,
  `leave_at` DATETIME NULL, `vehicle_plate` VARCHAR(15) NULL, `notes` TEXT NULL,
  `status` ENUM('dilaporkan','selesai','dibatalkan') default 'dilaporkan', timestamps.
  Index: `family_id`, `reported_by`, `status`, `visit_at`.
- Tidak ada tabel riwayat tamu terpisah; alasan pembatalan/transisi disimpan di `activity_logs`.

## Catatan CR-05 (Fase 3)
- Dashboard analitik tidak menambah tabel/kolom. Semua metrik diagregasi langsung dari
  `families`, `family_members`, `letter_requests`, `dues_bills`, `complaints`, dan
  `guest_reports`.

## Catatan CR-06 (Fase 3)
- Multi-akun per KK tidak menambah tabel/kolom baru.
- `users.family_id` non-unik; registrasi dengan `no_kk` existing memakai baris `families`
  yang sudah ada.
- `users.member_id` UNIQUE dan `family_members.nik` UNIQUE menjadi pengaman akhir
  terhadap akun ganda per anggota/NIK.
- Approve verifikasi mengunci baris `families` (`lockForUpdate`) sebelum cek NIK,
  penautan anggota, dan pengecekan kepala keluarga ganda.
