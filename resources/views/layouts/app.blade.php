<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Beranda') · PinjamBuku.id</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/tom-select/tom-select.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=5">
    @stack('head')
</head>
<body>
@php($u = auth()->user())
<header class="topbar d-flex align-items-center justify-content-between px-3 px-md-4">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-link text-dark d-md-none p-0 me-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Menu">
            <i class="bi bi-list fs-3"></i>
        </button>
        @include('partials.logo', ['href' => route('home')])
    </div>
    <div class="dropdown">
        <a href="#" class="user-toggle d-flex align-items-center gap-2 text-dark text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="d-none d-sm-flex flex-column text-end lh-sm">
                <span class="fw-semibold">{{ $u->name }}</span>
                <span class="small text-muted">{{ $u->isAdmin() ? 'Admin' : 'Anggota' }}</span>
            </span>
            <span class="avatar">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
            <i class="bi bi-chevron-down small text-muted"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><span class="dropdown-item-text small text-muted">{{ $u->email }}</span></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button>
                </form>
            </li>
        </ul>
    </div>
</header>

<div class="d-flex">
    <nav id="sidebar" class="sidebar offcanvas-md offcanvas-start" tabindex="-1">
        <div class="offcanvas-header d-md-none border-bottom">
            @include('partials.logo', ['href' => route('home')])
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3">
            @if($u->isAdmin())
                <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary btn-sidebar">
                    <i class="bi bi-plus-lg"></i> <span>Tambah Peminjaman</span>
                </a>
                <div class="menu-label">Menu Utama</div>
                @include('partials.menu-item', ['route' => 'admin.dashboard', 'aktif' => 'admin.dashboard', 'ikon' => 'grid-1x2', 'label' => 'Dashboard'])
                @php($dataBukuAktif = request()->routeIs('admin.kategori.*', 'admin.buku.*', 'admin.eksemplar.*'))
                <div class="menu-link {{ $dataBukuAktif ? 'induk-aktif' : '' }}"><i class="bi bi-journal-bookmark"></i> <span>Data Buku</span></div>
                <div class="submenu">
                    <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">Kategori</a>
                    <a href="{{ route('admin.buku.index') }}" class="{{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">Buku</a>
                    <a href="{{ route('admin.eksemplar.index') }}" class="{{ request()->routeIs('admin.eksemplar.*') ? 'active' : '' }}">Eksemplar</a>
                </div>
                @include('partials.menu-item', ['route' => 'admin.peminjaman.index', 'aktif' => 'admin.peminjaman.*', 'ikon' => 'arrow-left-right', 'label' => 'Peminjaman Buku'])
                @include('partials.menu-item', ['route' => 'riwayat.index', 'aktif' => 'riwayat.*', 'ikon' => 'clock-history', 'label' => 'Riwayat Peminjaman'])
                @include('partials.menu-item', ['route' => 'katalog.index', 'aktif' => 'katalog.*', 'ikon' => 'search', 'label' => 'Katalog Buku'])
                <div class="menu-label mt-2">Pengguna</div>
                @include('partials.menu-item', ['route' => 'admin.member.index', 'aktif' => 'admin.member.*', 'ikon' => 'people', 'label' => 'Manajemen Member'])
            @else
                <div class="menu-label">Menu</div>
                @include('partials.menu-item', ['route' => 'pinjaman-saya.index', 'aktif' => 'pinjaman-saya.*', 'ikon' => 'bookmark-check', 'label' => 'Pinjaman Saya'])
                @include('partials.menu-item', ['route' => 'katalog.index', 'aktif' => 'katalog.*', 'ikon' => 'search', 'label' => 'Katalog Buku'])
                @include('partials.menu-item', ['route' => 'riwayat.index', 'aktif' => 'riwayat.*', 'ikon' => 'clock-history', 'label' => 'Riwayat Peminjaman'])
            @endif
            <div class="sidebar-footer mt-auto">
                <div class="fw-semibold text-tema">PinjamBuku.id</div>
                Sistem Peminjaman Buku Perpustakaan
            </div>
        </div>
    </nav>

    <main class="konten flex-grow-1 p-3 p-md-4">
        @include('partials.flash')
        @yield('konten')
    </main>
</div>

{{-- Modal untuk form tambah/ubah (isi dimuat lewat AJAX) --}}
<div class="modal fade" id="modal-form" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"></div></div>
</div>

{{-- Modal konfirmasi --}}
<div class="modal fade" id="modal-konfirmasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center">
            <div class="modal-body pt-4">
                <div class="ikon-konfirmasi"><i class="bi bi-question-lg"></i></div>
                <div class="fw-bold fs-6 mb-1">Konfirmasi</div>
                <p class="pesan text-muted small mb-3"></p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary ya">Ya, lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

@if(old('_modal') && $errors->any())
    {{-- Validasi form di modal gagal: simpan pesan error untuk satu permintaan lagi, lalu buka ulang modalnya --}}
    @php(session()->reflash())
    <script>window.PB_BUKA_MODAL = @json(['url' => old('_modal'), 'ukuran' => old('_modal_ukuran')]);</script>
@endif
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('vendor/flatpickr/id.js') }}"></script>
<script src="{{ asset('vendor/tom-select/tom-select.complete.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}?v=5"></script>
@stack('scripts')
</body>
</html>
