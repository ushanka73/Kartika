<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $guru = DB::table('gurus')->orderBy('id_guru')->pluck('id_guru')->all();
        $i = 0;

        foreach (['X', 'XI', 'XII'] as $tingkat) {
            foreach (['IPA', 'IPS', 'Bahasa'] as $jurusan) {
                foreach (['1', '2', '3'] as $nomor) {
                    DB::table('kelas')->insert([
                        'wali_kelas' => $guru[$i++],
                        'tingkat' => $tingkat,
                        'jurusan' => $jurusan,
                        'nama_kelas' => $nomor,
                        'tahun_ajaran' => '2026/2027',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
