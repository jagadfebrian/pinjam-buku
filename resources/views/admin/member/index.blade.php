@extends('layouts.app')
@section('judul', 'Manajemen Member')
@section('konten')
<x-page-header eyebrow="Pengguna" judul="Manajemen Member" sub="Kelola akun admin (petugas) dan anggota perpustakaan.">
    <a href="{{ route('admin.member.create') }}" data-modal-url="{{ route('admin.member.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Tambah Pengguna</a>
</x-page-header>

<x-filter :kunci="['q', 'role']">
    <div class="col-md-7 col-lg-5">
        <label class="form-label">Cari</label>
        <div class="input-ikon"><i class="bi bi-search"></i><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama atau email"></div>
    </div>
    <div class="col-md-5 col-lg-4">
        <label class="form-label">Peran</label>
        <select name="role[]" multiple data-ts data-placeholder="Semua peran" data-cari="Cari peran...">
            <option value="admin" @selected(in_array('admin', (array) request('role'), true))>Admin</option>
            <option value="user" @selected(in_array('user', (array) request('role'), true))>Anggota</option>
        </select>
    </div>
</x-filter>

<div class="kartu p-3">
    <div class="tabel-wrap"><div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>No.</th><th>Nama</th><th>Email</th><th>Peran</th><th>Pinjaman Aktif</th><th>Terdaftar</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($member as $m)
                <tr>
                    <td class="text-muted">{{ $member->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar" style="width:32px;height:32px;font-size:.8rem">{{ strtoupper(mb_substr($m->name, 0, 1)) }}</span>
                            <span class="fw-semibold">{{ $m->name }}</span>
                        </div>
                    </td>
                    <td>{{ $m->email }}</td>
                    <td><span class="pill {{ $m->isAdmin() ? 'pill-dark' : 'pill-primary' }}">{{ $m->isAdmin() ? 'Admin' : 'Anggota' }}</span></td>
                    <td>{{ $m->isAdmin() ? '-' : $m->pinjaman_aktif_count.' / '.config('perpustakaan.maks_pinjaman_aktif') }}</td>
                    <td class="text-nowrap">{{ tgl($m->created_at) }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.member.edit', $m) }}" data-modal-url="{{ route('admin.member.edit', $m) }}" class="btn btn-sm btn-outline-primary btn-ikon" title="Ubah"><i class="bi bi-pencil"></i></a>
                        @if($m->id !== auth()->id())
                            @include('partials.hapus', ['url' => route('admin.member.destroy', $m), 'pesan' => "Hapus pengguna {$m->name}?"])
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="kosong"><i class="bi bi-people"></i>Data pengguna tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="mt-3">{{ $member->links() }}</div>
</div>
@endsection
