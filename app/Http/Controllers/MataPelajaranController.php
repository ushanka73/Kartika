<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $mataPelajaran = MataPelajaran::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_mapel', 'like', "%{$search}%")
                        ->orWhere('nama_mapel', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_mapel')
            ->paginate(10)
            ->withQueryString();

        return view('admin.mapel.index', compact('mataPelajaran'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => [
                'required',
                'string',
                'max:20',
                'unique:mata_pelajarans,kode_mapel',
            ],
            'nama_mapel' => [
                'required',
                'string',
                'max:100',
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'kkm' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
        ]);

        MataPelajaran::create($validated);

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $validated = $request->validate([
            'kode_mapel' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_pelajarans', 'kode_mapel')
                    ->ignore($mapel->id_mapel, 'id_mapel'),
            ],
            'nama_mapel' => [
                'required',
                'string',
                'max:100',
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'kkm' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],
        ]);

        $mapel->update($validated);

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $digunakan = DB::table('jadwals')
            ->where('id_mapel', $mapel->id_mapel)
            ->exists()
            || DB::table('materis')
                ->where('id_mapel', $mapel->id_mapel)
                ->exists()
            || DB::table('nilai_akhirs')
                ->where('id_mapel', $mapel->id_mapel)
                ->exists();

        if ($digunakan) {
            return redirect()->route('mata-pelajaran.index')
                ->with('error', 'Mata pelajaran tidak dapat dihapus karena masih digunakan pada jadwal, materi, atau nilai.');
        }

        $mapel->delete();

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
