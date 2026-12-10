<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 40px 48px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 12px; color: #1f2937; line-height: 1.5; }
        .kop { text-align: center; border-bottom: 3px double #065f46; padding-bottom: 8px; margin-bottom: 18px; }
        .kop .rt { font-size: 16px; font-weight: bold; letter-spacing: 1px; }
        .kop .sub { font-size: 11px; color: #374151; }
        .title { text-align: center; margin: 18px 0 4px; }
        .title h1 { font-size: 15px; text-decoration: underline; margin: 0; letter-spacing: .5px; }
        .title .no { font-size: 11px; margin-top: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin: 14px 0; }
        table.data td { padding: 3px 0; vertical-align: top; }
        table.data td.label { width: 140px; color: #374151; }
        table.data td.sep { width: 10px; }
        .purpose { margin: 12px 0; text-align: justify; }
        .sign { width: 100%; margin-top: 26px; }
        .sign td { vertical-align: top; }
        .sign .right { text-align: center; width: 240px; }
        .qr { margin: 6px auto; }
        .muted { color: #6b7280; font-size: 10px; }
    </style>
</head>
<body>
    <div class="kop">
        <div class="rt">PENGURUS RT {{ $srt['rt'] }} / RW {{ $srt['rw'] }}</div>
        <div class="sub">Kelurahan {{ $srt['kelurahan'] }}, Kecamatan {{ $srt['kecamatan'] }}</div>
        <div class="sub">{{ $srt['city'] }}</div>
    </div>

    <div class="title">
        <h1>{{ strtoupper($letter->letter_type->label()) }}</h1>
        <div class="no">Nomor: {{ $letter->letter_number }}</div>
    </div>

    <p>Yang bertanda tangan di bawah ini, Pengurus RT {{ $srt['rt'] }} / RW {{ $srt['rw'] }}, menerangkan bahwa:</p>

    <table class="data">
        <tr>
            <td class="label">Nama</td><td class="sep">:</td>
            <td>{{ $letter->member?->full_name ?? $letter->user->name }}</td>
        </tr>
        <tr>
            <td class="label">NIK</td><td class="sep">:</td>
            <td>{{ $letter->member?->maskedNik() ?? $letter->user->member?->maskedNik() ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Nomor KK</td><td class="sep">:</td>
            <td>{{ $letter->user->family?->maskedNoKk() ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Alamat</td><td class="sep">:</td>
            <td>RT {{ $srt['rt'] }} / RW {{ $srt['rw'] }}, {{ $letter->user->family?->address_block ?? '-' }}</td>
        </tr>
    </table>

    <div class="purpose">
        Adalah benar warga yang berdomisili di wilayah RT {{ $srt['rt'] }} / RW {{ $srt['rw'] }}. Surat keterangan ini
        dibuat untuk keperluan: <strong>{{ $letter->purpose_description }}</strong>.
    </div>

    <p>Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

    <table class="sign">
        <tr>
            <td>
                <div class="muted">Dokumen ini ditandatangani secara elektronik.<br>
                    Verifikasi: {{ $verifyUrl }}</div>
            </td>
            <td class="right">
                <div>{{ $srt['city'] }}, {{ $letter->approved_at?->translatedFormat('d F Y') }}</div>
                <div>{{ $signer?->jabatan?->label() ?? 'Pengurus RT' }}</div>
                <div class="qr"><img src="{{ $qrDataUri }}" width="110" height="110" alt="QR"></div>
                <div style="text-decoration: underline; font-weight: bold;">{{ $signer?->name ?? '-' }}</div>
            </td>
        </tr>
    </table>
</body>
</html>

