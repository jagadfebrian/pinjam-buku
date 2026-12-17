<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · PinjamBuku.id</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=4">
</head>
<body>
<div class="row g-0 login-wrap">
    {{-- Kiri: identitas + ilustrasi rak buku (disembunyikan di layar kecil) --}}
    <div class="col-lg-6 login-kiri d-none d-lg-flex flex-column p-5">
        @include('partials.logo', ['href' => url('/')])
        <div class="mt-5 pt-4" style="max-width: 460px; position: relative; z-index: 2">
            <h2>Pinjam buku jadi lebih mudah dan tertib.</h2>
            <p class="mt-3 mb-4">Cari koleksi, cek ketersediaan, dan pantau jatuh tempo pinjaman dalam satu aplikasi perpustakaan.</p>
            <ul class="list-unstyled fitur">
                <li><i class="bi bi-check-circle-fill"></i> Katalog dengan lokasi rak dan stok tersedia</li>
                <li><i class="bi bi-check-circle-fill"></i> Pengingat jatuh tempo di dashboard</li>
                <li><i class="bi bi-check-circle-fill"></i> Perpanjangan pinjaman dari halaman anggota</li>
            </ul>
        </div>
        <svg class="rak" viewBox="0 0 800 300" preserveAspectRatio="xMidYMax meet" aria-hidden="true">
            <defs>
                <linearGradient id="kayu" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#0A4A45"/><stop offset="1" stop-color="#063532"/></linearGradient>
            </defs>
            {{-- rak atas --}}
            <g opacity=".55">
                <rect x="40" y="60" width="22" height="80" rx="3" fill="#5EEAD4"/>
                <rect x="66" y="48" width="18" height="92" rx="3" fill="#99F6E4"/>
                <rect x="88" y="70" width="26" height="70" rx="3" fill="#2DD4BF"/>
                <rect x="118" y="56" width="16" height="84" rx="3" fill="#CCFBF1"/>
                <rect x="140" y="64" width="22" height="76" rx="3" fill="#14B8A6" transform="rotate(-10 151 140)"/>
                <rect x="210" y="52" width="20" height="88" rx="3" fill="#FDE68A"/>
                <rect x="234" y="66" width="28" height="74" rx="3" fill="#5EEAD4"/>
                <rect x="266" y="44" width="18" height="96" rx="3" fill="#F0FDFA"/>
                <rect x="288" y="60" width="24" height="80" rx="3" fill="#2DD4BF"/>
                <rect x="560" y="58" width="22" height="82" rx="3" fill="#99F6E4"/>
                <rect x="586" y="70" width="18" height="70" rx="3" fill="#FDE68A"/>
                <rect x="608" y="50" width="26" height="90" rx="3" fill="#5EEAD4"/>
                <rect x="638" y="62" width="20" height="78" rx="3" fill="#CCFBF1"/>
                <rect x="662" y="54" width="24" height="86" rx="3" fill="#14B8A6"/>
                <rect x="690" y="68" width="18" height="72" rx="3" fill="#99F6E4"/>
                <rect x="0" y="140" width="800" height="12" fill="url(#kayu)"/>
            </g>
            {{-- rak bawah --}}
            <g>
                <rect x="30" y="196" width="26" height="92" rx="3" fill="#2DD4BF"/>
                <rect x="60" y="180" width="20" height="108" rx="3" fill="#F0FDFA"/>
                <rect x="84" y="204" width="30" height="84" rx="3" fill="#5EEAD4"/>
                <rect x="118" y="188" width="18" height="100" rx="3" fill="#FDE68A"/>
                <rect x="140" y="198" width="24" height="90" rx="3" fill="#99F6E4"/>
                <rect x="168" y="184" width="22" height="104" rx="3" fill="#14B8A6"/>
                <rect x="194" y="210" width="26" height="78" rx="3" fill="#CCFBF1" transform="rotate(12 207 288)"/>
                <rect x="330" y="192" width="22" height="96" rx="3" fill="#5EEAD4"/>
                <rect x="356" y="178" width="18" height="110" rx="3" fill="#F0FDFA"/>
                <rect x="378" y="200" width="28" height="88" rx="3" fill="#2DD4BF"/>
                <rect x="410" y="186" width="20" height="102" rx="3" fill="#99F6E4"/>
                <rect x="434" y="196" width="24" height="92" rx="3" fill="#FDE68A"/>
                <rect x="600" y="190" width="24" height="98" rx="3" fill="#99F6E4"/>
                <rect x="628" y="204" width="20" height="84" rx="3" fill="#14B8A6"/>
                <rect x="652" y="182" width="28" height="106" rx="3" fill="#CCFBF1"/>
                <rect x="684" y="196" width="18" height="92" rx="3" fill="#5EEAD4"/>
                <rect x="706" y="188" width="24" height="100" rx="3" fill="#2DD4BF"/>
                <rect x="734" y="200" width="20" height="88" rx="3" fill="#F0FDFA"/>
                <rect x="0" y="288" width="800" height="12" fill="url(#kayu)"/>
            </g>
        </svg>
    </div>

    {{-- Kanan: form login --}}
    <div class="col-lg-6 login-kanan d-flex align-items-center justify-content-center p-4 p-md-5">
        <div class="login-form">
            <div class="d-lg-none mb-4">@include('partials.logo', ['href' => url('/')])</div>
            <h1>Selamat datang</h1>
            <p class="text-muted mb-4">Masuk untuk mengelola dan meminjam buku perpustakaan.</p>

            @if(session('sukses'))
                <div class="alert alert-success py-2 small"><i class="bi bi-check-circle-fill me-1"></i> {{ session('sukses') }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-ikon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus autocomplete="username">
                    </div>
                    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Kata sandi</label>
                    <div class="input-ikon">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" id="password" class="form-control form-control-lg pe-5 @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" required autocomplete="current-password">
                        <button type="button" class="btn-intip" data-intip="password" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                    </div>
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-primary btn-lg w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</button>
            </form>

            <div class="text-center small text-muted mt-5">© {{ date('Y') }} PinjamBuku.id · Sistem Peminjaman Buku Perpustakaan</div>
        </div>
    </div>
</div>
<script src="{{ asset('js/app.js') }}?v=3"></script>
</body>
</html>
