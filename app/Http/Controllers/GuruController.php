<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\MataPelajaran;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $gurus = Guru::with('user')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        $mapels = MataPelajaran::orderBy('nama_mapel')->get();

        return view('admin.guru.index', compact('gurus', 'mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8'],
            'nip' => ['required', 'string', 'max:255', 'unique:gurus,nip'],
            'nama_lengkap' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s]+$/u'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat' => ['required', 'string', 'max:1000'],
            'no_telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'email' => ['required', 'email', 'max:255', 'unique:gurus,email'],
            'pendidikan_terakhir' => ['required', 'string', 'max:100'],
            'id_mapel' => ['required', 'exists:mata_pelajarans,id_mapel'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => $validated['username'],
                'password' => $validated['password'],
                'role' => 'guru',
                'status' => 'active',
            ]);

            $user->guru()->create([
                'nip' => $validated['nip'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'],
                'email' => $validated['email'],
                'pendidikan_terakhir' => $validated['pendidikan_terakhir'],
                'id_mapel' => $validated['id_mapel'],
            ]);
        });

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')
                    ->ignore($guru->id_user, 'id_user'),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'nip' => [
                'required',
                'string',
                'max:255',
                Rule::unique('gurus', 'nip')
                    ->ignore($guru->id_guru, 'id_guru'),
            ],
            'nama_lengkap' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s]+$/u'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat' => ['required', 'string', 'max:1000'],
            'no_telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('gurus', 'email')
                    ->ignore($guru->id_guru, 'id_guru'),
            ],
            'pendidikan_terakhir' => ['required', 'string', 'max:100'],
            'id_mapel' => ['required', 'exists:mata_pelajarans,id_mapel'],
        ]);

        DB::transaction(function () use ($validated, $guru) {
            $guru->user->update([
                'username' => $validated['username'],
            ]);

            if (!empty($validated['password'])) {
                $guru->user->update([
                    'password' => $validated['password'],
                ]);
            }

            $guru->update([
                'nip' => $validated['nip'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'],
                'email' => $validated['email'],
                'pendidikan_terakhir' => $validated['pendidikan_terakhir'],
                'id_mapel' => $validated['id_mapel'],
            ]);
        });

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        DB::transaction(function () use ($guru) {
            $guru->user()->delete();
        });

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
