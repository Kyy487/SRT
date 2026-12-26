<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Surat - {{ config('app.name') }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            padding: 16px;
            background: #fff1f2;
            color: #4c0519;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            -webkit-font-smoothing: antialiased;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            width: 100%;
            max-width: 512px;
            background: #ffffff;
            border: 1px solid rgba(159, 18, 57, 0.3);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(76, 5, 25, 0.06);
        }
        .header {
            background: #831843;
            color: #ffffff;
            padding: 24px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(159, 18, 57, 0.15);
        }
        .kicker {
            display: inline-block;
            background: #fecdd3;
            color: #831843;
            border-radius: 4px;
            padding: 3px 10px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .badge-wrap {
            margin-top: 16px;
            display: flex;
            justify-content: center;
        }
        .badge {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
        }
        .badge.valid { background: #059669; }
        .badge.invalid { background: #e11d48; }
        .header h1 {
            margin: 12px 0 0;
            font-size: 17px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .header p {
            margin: 6px 0 0;
            font-size: 12px;
            color: #fecdd3;
        }
        .body {
            padding: 20px;
        }
        dl {
            margin: 0;
            padding: 0 16px;
            border: 1px solid rgba(159, 18, 57, 0.2);
            border-radius: 8px;
            background: rgba(255, 241, 242, 0.45);
            font-size: 12px;
        }
        .row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 0;
            border-top: 1px solid rgba(159, 18, 57, 0.15);
        }
        .row:first-child { border-top: 0; }
        dt {
            flex-shrink: 0;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #831843;
        }
        dd {
            margin: 0;
            text-align: right;
            font-weight: 700;
            color: #4c0519;
            word-break: break-word;
        }
        dd.signer { color: #831843; }
        .alert {
            border: 1px solid rgba(225, 29, 72, 0.3);
            background: rgba(254, 205, 211, 0.35);
            border-radius: 8px;
            padding: 16px;
            text-align: center;
            font-size: 12px;
            line-height: 1.6;
            color: #831843;
        }
        .footer {
            margin: 20px 0 0;
            padding-top: 16px;
            border-top: 1px solid rgba(159, 18, 57, 0.15);
            text-align: center;
            font-size: 11px;
            line-height: 1.5;
            color: rgba(131, 24, 67, 0.8);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <span class="kicker">SRT DIGITAL &middot; RT {{ config('srt.rt') }} / RW {{ config('srt.rw') }}</span>

            <div class="badge-wrap">
                <span class="badge {{ $letter ? 'valid' : 'invalid' }}">
                    {{ $letter ? '✓' : '!' }}
                </span>
            </div>

            <h1>{{ $letter ? 'Dokumen Terverifikasi Sah' : 'Dokumen Tidak Ditemukan' }}</h1>
            <p>{{ $letter ? 'Tanda tangan elektronik & nomor registrasi valid' : 'Kode verifikasi tidak terdaftar di sistem RT' }}</p>
        </div>

        <div class="body">
            @if ($letter)
                <dl>
                    <div class="row">
                        <dt>Nomor Surat</dt>
                        <dd>{{ $letter->letter_number }}</dd>
                    </div>
                    <div class="row">
                        <dt>Jenis Surat</dt>
                        <dd>{{ $letter->letter_type->label() }}</dd>
                    </div>
                    <div class="row">
                        <dt>Atas Nama</dt>
                        <dd>{{ $letter->member?->full_name ?? $letter->user->name }}</dd>
                    </div>
                    <div class="row">
                        <dt>Tanggal Terbit</dt>
                        <dd>{{ $letter->approved_at?->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="row">
                        <dt>Penandatangan</dt>
                        <dd class="signer">{{ $letter->approver?->name }}</dd>
                    </div>
                </dl>
            @else
                <div class="alert">
                    Surat dengan kode verifikasi ini tidak ditemukan, belum diterbitkan, atau telah dibatalkan oleh pengurus RT.
                </div>
            @endif

            <p class="footer">
                Halaman resmi ini digunakan untuk memeriksa keaslian surat pengantar yang diterbitkan melalui sistem SRT Digital.
            </p>
        </div>
    </div>
</body>
</html>
