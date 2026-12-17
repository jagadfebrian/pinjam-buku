<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Label Eksemplar · PinjamBuku.id</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <style>
        body { background: #fff; }
        .label-wrap { display: grid; grid-template-columns: repeat(auto-fill, 6.2cm); gap: .3cm; }
        .label { width: 6.2cm; border: 1px dashed #999; padding: .25cm; text-align: center; page-break-inside: avoid; }
        .label .judul { font-size: 9pt; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .label .kode { font-family: monospace; font-size: 11pt; font-weight: 700; letter-spacing: .05em; }
        .label .rak { font-size: 8pt; color: #555; }
        .label svg { max-width: 100%; height: 1.3cm; }
        @media print { .no-print { display: none !important; } body { margin: 0; } }
    </style>
</head>
<body class="p-3">
<div class="no-print d-flex justify-content-between align-items-center mb-3">
    <div><strong>Label Kode Eksemplar</strong> · {{ $eksemplar->count() }} label</div>
    <button onclick="window.print()" class="btn btn-sm" style="background:#0F766E;color:#fff">Cetak</button>
</div>
<div class="label-wrap">
    @forelse($eksemplar as $e)
        <div class="label">
            <div class="small fw-bold">PinjamBuku.id</div>
            <div class="judul">{{ $e->buku->judul }}</div>
            {!! \App\Support\Barcode39::svg($e->kode_eksemplar) !!}
            <div class="kode">{{ $e->kode_eksemplar }}</div>
            <div class="rak">{{ $e->lokasi_rak }}</div>
        </div>
    @empty
        <p class="text-muted">Tidak ada eksemplar dipilih.</p>
    @endforelse
</div>
</body>
</html>
