<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        .kop { border-bottom: 3px solid #2f5e3f; padding-bottom: 6px; margin-bottom: 10px; }
        .kop h1 { margin: 0; font-size: 16px; color: #2f5e3f; }
        .kop p { margin: 2px 0 0; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #2f5e3f; color: #fff; padding: 5px; text-align: left; }
        td { padding: 4px 5px; border-bottom: 1px solid #cfdcd2; }
        tr:nth-child(even) td { background: #e8f2ea; }
        tfoot td { font-weight: bold; background: #e8f2ea; border-top: 2px solid #2f5e3f; }
        .kanan { text-align: right; }
        .footer { margin-top: 12px; font-size: 9px; color: #666; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>PoktanSawit — {{ $judul }}</h1>
        <p>{{ $subjudul }}</p>
    </div>
    @include('laporan.tabel.'.$jenis)
    <div class="footer">Dicetak pada {{ $dicetak }} oleh {{ auth()->user()->nama_user }} · Sistem Informasi Kelompok Tani Kelapa Sawit</div>
</body>
</html>
