<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\MataPelajaran;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::with('guru')
            ->withCount(['siswas', 'jadwals'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tingkat', 'like', "%{$search}%")
                        ->orWhere('nama_kelas', 'like', "%{$search}%")
                        ->orWhere('jurusan', 'like', "%{$search}%")
                        ->orWhere('tahun_ajaran', 'like', "%{$search}%")
                        ->orWhereHas('guru', function ($guru) use ($search) {
                            $guru->where('nama_lengkap', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        $gurus = Guru::orderBy('nama_lengkap')->get();

        return view('admin.kelas.index', compact('kelas', 'gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'wali_kelas' => ['required', 'exists:gurus,id_guru'],
            'tingkat' => ['required', Rule::in(['X', 'XI', 'XII'])],
            'nama_kelas' => ['required', Rule::in(['1', '2', '3', '4'])],
            'jurusan' => ['required', Rule::in(['IPA', 'IPS', 'Bahasa'])],
            'tahun_ajaran' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kelas')->where(function ($query) use ($request) {
                    return $query
                        ->where('tingkat', $request->tingkat)
                        ->where('jurusan', $request->jurusan)
                        ->where('nama_kelas', $request->nama_kelas);
                }),
            ],
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'wali_kelas' => 'required|exists:gurus,id_guru',
            'tingkat' => 'required|in:X,XI,XII',
            'jurusan' => 'required|in:IPA,IPS,Bahasa',
            'nama_kelas' => 'required|in:1,2,3,4',
            'tahun_ajaran' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas')->where(function ($query) use ($request) {
                    return $query
                        ->where('tingkat', $request->tingkat)
                        ->where('jurusan', $request->jurusan)
                        ->where('nama_kelas', $request->nama_kelas)
                        ->where('tahun_ajaran', $request->tahun_ajaran);
                })->ignore($kela->id_kelas, 'id_kelas'),
            ],
        ]);

        $kela->update($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        $memilikiSiswa = DB::table('siswas')
            ->where('id_kelas', $kela->id_kelas)
            ->exists();

        if ($memilikiSiswa) {
            return redirect()->route('kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }

        $kela->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }

    public function show(Kelas $kela)
    {
        $kela->load('guru');

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        $jadwalPerHari = $kela->jadwals()
            ->with(['mataPelajaran', 'guru'])
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();

        $guruList = Guru::with('mataPelajaran')
            ->whereNotNull('id_mapel')
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.kelas.show', compact(
            'kela',
            'hariList',
            'jadwalPerHari',
            'mapelList',
            'guruList'
        ));
    }
}
