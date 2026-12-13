<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Keluhan;
use App\Models\Siswa;
use App\Models\Pengumuman;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pengumuman = Pengumuman::latest()->take(5)->get();

        if ($user->role === 'admin') {
            $jumlahSiswa   = Siswa::count();
            $jumlahGuru    = Guru::count();
            $jumlahKelas   = Kelas::count();
            $jumlahKeluhan = Keluhan::count();

            return view('dashboard', compact(
                'jumlahSiswa',
                'jumlahGuru',
                'jumlahKelas',
                'jumlahKeluhan',
                'pengumuman'
            ));
        }

        $hariIni       = Jadwal::hariIni();
        $jadwalPerHari = Jadwal::milikUser($user);

        return view('dashboard', compact('hariIni', 'jadwalPerHari', 'pengumuman'));
    }
}
