<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** Manajemen Member: kelola akun admin dan anggota. */
class MemberController extends Controller
{
    public function index(Request $request)
    {
        $member = User::query()
            ->withCount(['peminjaman as pinjaman_aktif_count' => fn ($q) => $q->aktif()])
            ->when($request->q, fn ($q, $cari) => $q->where(fn ($w) => $w->where('name', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%")))
            ->when(array_filter((array) $request->role), fn ($q, $r) => $q->whereIn('role', $r))
            ->orderBy('role')->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('admin.member.index', compact('member'));
    }

    public function create()
    {
        return view('admin.member.form', ['member' => new User(['role' => 'user'])]);
    }

    public function store(Request $request)
    {
        User::create($this->validasi($request));

        return redirect()->route('admin.member.index')->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $member)
    {
        return view('admin.member.form', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        $data = $this->validasi($request, $member);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if ($member->id === $request->user()->id && $data['role'] !== 'admin') {
            return back()->withInput()->with('gagal', 'Anda tidak bisa mengubah peran akun Anda sendiri.');
        }
        $member->update($data);

        return redirect()->route('admin.member.index')->with('sukses', 'Data pengguna berhasil diubah.');
    }

    public function destroy(Request $request, User $member)
    {
        if ($member->id === $request->user()->id) {
            return back()->with('gagal', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }
        if ($member->peminjaman()->exists() || $member->peminjamanDicatat()->exists()) {
            return back()->with('gagal', "Pengguna \"{$member->name}\" tidak bisa dihapus karena sudah punya riwayat transaksi.");
        }
        $member->delete();

        return back()->with('sukses', 'Pengguna berhasil dihapus.');
    }

    private function validasi(Request $request, ?User $member = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($member?->id)],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => [$member ? 'nullable' : 'required', 'confirmed', Password::min(6)],
        ]);
    }
}
