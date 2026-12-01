<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $siswas = Siswa::with(['user', 'kelas'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('nisn', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.siswa.index', compact('siswas', 'kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8'],

            'nisn' => ['required', 'string', 'digits:10', 'unique:siswas,nisn'],
            'nama_lengkap' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s]+$/u'],
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat' => ['required', 'string', 'max:1000'],
            'no_telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'email' => ['required', 'email', 'max:255', 'unique:siswas,email'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => $validated['username'],
                'password' => $validated['password'],
                'role' => 'siswa',
                'status' => 'active',
            ]);

            $user->siswa()->create([
                'nisn' => $validated['nisn'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'],
                'email' => $validated['email'],
                'id_kelas' => $validated['id_kelas'],
                'tahun_ajaran' => $validated['tahun_ajaran'],
            ]);
        });

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')
                    ->ignore($siswa->id_user, 'id_user'),
            ],

            'password' => ['nullable', 'string', 'min:8'],

            'nisn' => [
                'required',
                'string',
                'digits:10',
                Rule::unique('siswas', 'nisn')
                    ->ignore($siswa->id_siswa, 'id_siswa'),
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
                Rule::unique('siswas', 'email')
                    ->ignore($siswa->id_siswa, 'id_siswa'),
            ],

            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($validated, $siswa) {
            $siswa->user->update([
                'username' => $validated['username'],
            ]);

            if (!empty($validated['password'])) {
                $siswa->user->update([
                    'password' => $validated['password'],
                ]);
            }

            $siswa->update([
                'nisn' => $validated['nisn'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'],
                'email' => $validated['email'],
                'id_kelas' => $validated['id_kelas'],
                'tahun_ajaran' => $validated['tahun_ajaran'],
            ]);
        });

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->user()->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
