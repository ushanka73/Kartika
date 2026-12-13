<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = DB::table('kelas')->orderBy('id_kelas')->pluck('id_kelas')->all();

        $siswas = [
            ['siswa1', '0091234561', 'Andi Pratama', 'Laki-laki', 'Jakarta', '2010-02-11', 0],
            ['siswa2', '0091234562', 'Dewi Lestari', 'Perempuan', 'Bogor', '2010-05-23', 0],
            ['siswa3', '0081234563', 'Rizky Ramadhan', 'Laki-laki', 'Depok', '2009-09-07', 13],
            ['siswa4', '0081234564', 'Putri Anggraini', 'Perempuan', 'Bekasi', '2009-12-30', 13],
            ['siswa5', '0071234565', 'Fajar Nugroho', 'Laki-laki', 'Tangerang', '2008-04-18', 20],
            ['siswa6', '0071234566', 'Nabila Zahra', 'Perempuan', 'Bandung', '2008-07-02', 20],
        ];

        foreach ($siswas as $i => [$username, $nisn, $nama, $jk, $tempat, $tgl, $kelasIndex]) {
            DB::table('siswas')->insert([
                'id_user' => DB::table('users')->where('username', $username)->value('id_user'),
                'nisn' => $nisn,
                'nama_lengkap' => $nama,
                'jenis_kelamin' => $jk,
                'tempat_lahir' => $tempat,
                'tanggal_lahir' => $tgl,
                'alamat' => 'Jl. Pendidikan No. ' . ($i + 1) . ', ' . $tempat,
                'no_telepon' => '08573333000' . ($i + 1),
                'email' => $username . '@siswa.sekolah.sch.id',
                'id_kelas' => $kelas[$kelasIndex],
                'tahun_ajaran' => '2026/2027',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $faker = \Faker\Factory::create('id_ID');
        $faker->seed(2026);

        $tahunLahir = ['X' => 2010, 'XI' => 2009, 'XII' => 2008];
        $no = 7;

        foreach (DB::table('kelas')->orderBy('id_kelas')->get() as $k) {
            $sisa = 30 - DB::table('siswas')->where('id_kelas', $k->id_kelas)->count();

            for ($i = 0; $i < $sisa; $i++, $no++) {
                $jk       = $faker->randomElement(['Laki-laki', 'Perempuan']);
                $gender   = $jk === 'Laki-laki' ? 'male' : 'female';
                $tahun    = $tahunLahir[$k->tingkat];
                $tempat   = $faker->city();
                $username = 'siswa' . $no;

                DB::table('siswas')->insert([
                    'id_user' => DB::table('users')->where('username', $username)->value('id_user'),
                    // NISN 10 digit: 009/008/007 sesuai tahun lahir + nomor urut 7 digit
                    'nisn' => '00' . ($tahun - 2001) . sprintf('%07d', $no),
                    'nama_lengkap' => $faker->firstName($gender) . ' ' . $faker->lastName($gender),
                    'jenis_kelamin' => $jk,
                    'tempat_lahir' => $tempat,
                    'tanggal_lahir' => $faker->dateTimeBetween("$tahun-01-01", "$tahun-12-31")->format('Y-m-d'),
                    'alamat' => 'Jl. Pendidikan No. ' . $no . ', ' . $tempat,
                    'no_telepon' => '0857' . sprintf('%08d', $no),
                    'email' => $username . '@siswa.sekolah.sch.id',
                    'id_kelas' => $k->id_kelas,
                    'tahun_ajaran' => '2026/2027',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
