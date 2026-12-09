<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeluhanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'siswa') {
            $keluhans = $user->siswa?->keluhans()->latest()->get() ?? collect();
            return view('keluhan.siswa', compact('keluhans'));
        }else if ($user->role === 'guru') {
            $keluhans = Keluhan::with('siswa')->latest()->get();
            return view('keluhan.guru', compact('keluhans'));
        } else {
            $keluhans = Keluhan::with('siswa')->latest()->get();
            return view('keluhan.admin', compact('keluhans'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|in:Akademik,Fasilitas,Pelayanan,Lainnya',
        ]);

        $validated['id_siswa'] = auth()->user()->siswa->id_siswa;
        $validated['status'] = 'Menunggu';

        Keluhan::create($validated);

        return redirect()
            ->route('keluhan')
            ->with('success', 'Keluhan sudah dilaporkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Keluhan $keluhan)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai,Ditolak',
        ]);

        $keluhan->update($validated);

        return redirect()
            ->route('keluhan')
            ->with('success', 'Keluhan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Keluhan $keluhan)
    {
        $keluhan->delete();

        return redirect()
            ->route('keluhan')
            ->with('success', 'Keluhan berhasil dihapus');
    }
}
