<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Keluhan;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $jumlahSiswa   = Siswa::count();
            $jumlahGuru    = Guru::count();
            $jumlahKelas   = Kelas::count();
            $jumlahKeluhan = Keluhan::count();

            return view('dashboard', compact(
                'jumlahSiswa',
                'jumlahGuru',
                'jumlahKelas',
                'jumlahKeluhan'
            ));
        }

        $hariIni       = Jadwal::hariIni();
        $jadwalPerHari = Jadwal::milikUser($user);

        return view('dashboard', compact('hariIni', 'jadwalPerHari'));
    }
}
