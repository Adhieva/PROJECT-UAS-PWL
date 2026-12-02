<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KasirController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $daftarKasir = User::where('usertype', 'kasir')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%");
            }))
            ->orderBy('name')
            ->get();

        return view('admin.kasir.index', compact('daftarKasir', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(null, true), $this->pesan());

        $kasir = new User;
        $kasir->forceFill([
            'name' => $data['name'],
            'username' => $data['username'],
            'password' => $data['password'],
            'status' => $data['status'],
            'usertype' => 'kasir',
        ])->save();

        return redirect()->route('admin.kasir.index')->with('toast', 'Berhasil ditambahkan');
    }

    public function update(Request $request, User $kasir)
    {
        abort_unless($kasir->usertype === 'kasir', 404);

        $data = $request->validate($this->aturan($kasir->id, false), $this->pesan());

        // Password kosong saat edit = tidak diganti.
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $kasir->forceFill($data)->save();

        return redirect()->route('admin.kasir.index')->with('toast', 'Perubahan berhasil disimpan');
    }

    public function destroy(User $kasir)
    {
        abort_unless($kasir->usertype === 'kasir', 404);

        $kasir->delete();

        return redirect()->route('admin.kasir.index')->with('toast', 'Berhasil dihapus');
    }

    private function aturan(?int $abaikanId, bool $wajibPassword): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($abaikanId)],
            'password' => [$wajibPassword ? 'required' : 'nullable', 'string', 'min:6', 'max:100'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ];
    }

    private function pesan(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah dipakai.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan underscore.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}