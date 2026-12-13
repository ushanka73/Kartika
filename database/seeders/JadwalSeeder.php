<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan kelas: X IPA 1, X IPA 2, ..., XII Bahasa 3 (27 kelas)
        $kelas = DB::table('kelas')->orderBy('id_kelas')->get()->values();
        $mapel = DB::table('mata_pelajarans')->pluck('id_mapel', 'kode_mapel');
        $guruNip = DB::table('gurus')->pluck('id_guru', 'nip');
        $guru = DB::table('gurus')
            ->join('users', 'users.id_user', '=', 'gurus.id_user')
            ->pluck('gurus.id_guru', 'users.username');

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $jamList = [
            ['07:00', '08:30'],
            ['08:30', '10:00'],
            ['10:15', '11:45'],
            ['12:30', '14:00'],
            ['14:00', '15:30'],
        ];

        // Semua kemungkinan waktu dalam seminggu: 6 hari x 5 jam = 30 slot
        $slotList = [];
        foreach ($hariList as $hari) {
            foreach ($jamList as [$mulai, $selesai]) {
                $slotList[] = [$hari, $mulai, $selesai];
            }
        }

        // Mapel umum untuk semua kelas, ditambah mapel peminatan sesuai jurusan
        $mapelUmum = ['MTK', 'BIN', 'BIG', 'PKN', 'SEJ', 'PJOK', 'SBD', 'PKY', 'INF', 'AGM'];
        $peminatan = [
            'IPA'    => ['MTKP', 'FIS', 'KIM', 'BIO'],
            'IPS'    => ['EKO', 'GEO', 'SOS'],
            'Bahasa' => ['BIGP'],
        ];

        // Guru pengampu setiap mapel (username)
        $pengajar = [
            'MTK'  => ['guru1', 'guru21'],
            'MTKP' => ['guru4'],
            'BIN'  => ['guru2', 'guru22'],
            'BIG'  => ['guru7', 'guru23'],
            'BIGP' => ['guru8'],
            'FIS'  => ['guru3'],
            'KIM'  => ['guru6', 'guru25'],
            'BIO'  => ['guru5', 'guru24'],
            'SEJ'  => ['guru9'],
            'PKN'  => ['guru11'],
            'PJOK' => ['guru10', 'guru26'],
            'PKY'  => ['guru12'],
            'SBD'  => ['guru13'],
            'AGM'  => ['guru14', 'guru15', 'guru16', 'guru27'],
            'EKO'  => ['guru17'],
            'GEO'  => ['guru18'],
            'SOS'  => ['guru19'],
            'INF'  => ['guru20'],
        ];

        // Mapel yang memakai ruang khusus; mapel lain di ruang kelas masing-masing
        $ruangKhusus = [
            'FIS'  => 'Lab Fisika',
            'KIM'  => 'Lab Kimia',
            'BIO'  => 'Lab Biologi',
            'INF'  => 'Lab Komputer',
            'PJOK' => 'Lapangan',
        ];

        // Ruang kelas: R-1xx untuk kelas X, R-2xx untuk XI, R-3xx untuk XII.
        // Tiga kelas lama tetap memakai ruang lamanya.
        $ruangKelas = [
            $kelas[0]->id_kelas  => 'R-101', // X IPA 1
            $kelas[13]->id_kelas => 'R-201', // XI IPS 2
            $kelas[20]->id_kelas => 'R-301', // XII IPA 3
        ];
        foreach ($kelas as $i => $k) {
            if (isset($ruangKelas[$k->id_kelas])) {
                continue;
            }
            $lantai = intdiv($i, 9) + 1;
            $nomor = 1;
            while (in_array(sprintf('R-%d%02d', $lantai, $nomor), $ruangKelas)) {
                $nomor++;
            }
            $ruangKelas[$k->id_kelas] = sprintf('R-%d%02d', $lantai, $nomor);
        }

        // Catatan siapa yang sudah terpakai di setiap slot, supaya tidak bentrok
        $kelasSibuk = [];
        $guruSibuk = [];
        $ruangSibuk = [];
        $bebanGuru = [];

        $simpan = function ($idKelas, $idMapel, $idGuru, $hari, $mulai, $selesai, $ruang)
            use (&$kelasSibuk, &$guruSibuk, &$ruangSibuk, &$bebanGuru) {
            DB::table('jadwals')->insert([
                'id_kelas' => $idKelas,
                'id_mapel' => $idMapel,
                'id_guru' => $idGuru,
                'hari' => $hari,
                'jam_mulai' => $mulai,
                'jam_selesai' => $selesai,
                'ruang' => $ruang,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2026/2027',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $slot = "$hari $mulai";
            $kelasSibuk[$idKelas][$slot] = true;
            $guruSibuk[$idGuru][$slot] = true;
            $ruangSibuk[$ruang][$slot] = true;
            $bebanGuru[$idGuru] = ($bebanGuru[$idGuru] ?? 0) + 1;
        };

        // 1. Jadwal lama tetap persis sama
        // [index kelas, kode mapel, nip guru, hari, jam mulai, jam selesai, ruang]
        $jadwalLama = [
            [0, 'MTK', '198501012010011001', 'Senin', '07:00', '08:30', 'R-101'],
            [0, 'BIN', '198703152011012002', 'Selasa', '08:30', '10:00', 'R-101'],
            [0, 'FIS', '199008202015011003', 'Rabu', '10:15', '11:45', 'Lab Fisika'],
            [13, 'MTK', '198501012010011001', 'Senin', '08:30', '10:00', 'R-201'],
            [13, 'BIN', '198703152011012002', 'Kamis', '07:00', '08:30', 'R-201'],
            [13, 'BIG', '198703152011012002', 'Jumat', '07:00', '08:30', 'R-201'],
            [20, 'MTK', '198501012010011001', 'Selasa', '07:00', '08:30', 'R-301'],
            [20, 'FIS', '199008202015011003', 'Kamis', '10:15', '11:45', 'Lab Fisika'],
            [20, 'BIG', '198703152011012002', 'Sabtu', '07:00', '08:30', 'R-301'],
        ];

        $sudahAda = [];
        foreach ($jadwalLama as [$k, $kode, $nip, $hari, $mulai, $selesai, $ruang]) {
            $simpan($kelas[$k]->id_kelas, $mapel[$kode], $guruNip[$nip], $hari, $mulai, $selesai, $ruang);
            $sudahAda[$kelas[$k]->id_kelas][$kode] = true;
        }

        // 2. Lengkapi semua kelas. Mapel yang gurunya sedikit dijadwalkan lebih dulu,
        //    karena paling sulit mendapat slot kosong.
        $urutanMapel = array_keys($pengajar);
        usort($urutanMapel, fn ($a, $b) => count($pengajar[$a]) <=> count($pengajar[$b]));

        foreach ($urutanMapel as $m => $kode) {
            foreach ($kelas as $i => $k) {
                $mapelKelas = array_merge($mapelUmum, $peminatan[$k->jurusan]);
                if (! in_array($kode, $mapelKelas) || isset($sudahAda[$k->id_kelas][$kode])) {
                    continue;
                }

                $ruang = $ruangKhusus[$kode] ?? $ruangKelas[$k->id_kelas];

                // Guru dengan jadwal paling sedikit dicoba lebih dulu
                $calonGuru = array_map(fn ($u) => $guru[$u], $pengajar[$kode]);
                usort($calonGuru, fn ($a, $b) => ($bebanGuru[$a] ?? 0) <=> ($bebanGuru[$b] ?? 0));

                // Mulai mencari dari slot yang berbeda-beda supaya jadwal tersebar
                $dapat = false;
                for ($n = 0; $n < count($slotList) && ! $dapat; $n++) {
                    [$hari, $mulai, $selesai] = $slotList[($i * 7 + $m * 11 + $n) % count($slotList)];
                    $slot = "$hari $mulai";

                    if (isset($kelasSibuk[$k->id_kelas][$slot]) || isset($ruangSibuk[$ruang][$slot])) {
                        continue;
                    }

                    foreach ($calonGuru as $idGuru) {
                        if (! isset($guruSibuk[$idGuru][$slot])) {
                            $simpan($k->id_kelas, $mapel[$kode], $idGuru, $hari, $mulai, $selesai, $ruang);
                            $dapat = true;
                            break;
                        }
                    }
                }

                if (! $dapat) {
                    throw new \RuntimeException("Tidak ada slot kosong untuk $kode di kelas $k->tingkat $k->jurusan $k->nama_kelas");
                }
            }
        }
    }
}
