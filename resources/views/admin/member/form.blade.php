@extends(request()->ajax() ? 'layouts.modal' : 'layouts.app')
@section('judul', $member->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('konten')
<x-form-shell eyebrow="Manajemen Member" :judul="$member->exists ? 'Ubah Pengguna' : 'Tambah Pengguna'" :kembali="route('admin.member.index')" lebar="680px">
    @if(session('gagal') && request()->ajax())
        <div class="alert alert-danger small py-2">{{ session('gagal') }}</div>
    @endif
    <form method="POST" action="{{ $member->exists ? route('admin.member.update', $member) : route('admin.member.store') }}" data-kunci-simpan>
        @csrf
        @if($member->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label wajib">Nama</label>
                <div class="input-ikon"><i class="bi bi-person"></i>
                    <input type="text" name="name" value="{{ old('name', $member->name) }}" class="form-control @error('name') is-invalid @enderror" maxlength="255" required>
                </div>
                @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-7">
                <label class="form-label wajib">Email</label>
                <div class="input-ikon"><i class="bi bi-envelope"></i>
                    <input type="email" name="email" value="{{ old('email', $member->email) }}" class="form-control @error('email') is-invalid @enderror" maxlength="255" required>
                </div>
                @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
                <label class="form-label wajib">Peran</label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="user" @selected(old('role', $member->role) === 'user')>Anggota</option>
                    <option value="admin" @selected(old('role', $member->role) === 'admin')>Admin (petugas)</option>
                </select>
                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label {{ $member->exists ? '' : 'wajib' }}">Kata Sandi</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="6" {{ $member->exists ? '' : 'required' }} autocomplete="new-password" placeholder="{{ $member->exists ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter' }}">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Ulangi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
            </div>
        </div>
        @include('partials.form-aksi', ['batal' => route('admin.member.index')])
    </form>
</x-form-shell>
@endsection