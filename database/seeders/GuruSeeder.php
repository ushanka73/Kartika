<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $mapel = DB::table('mata_pelajarans')->pluck('id_mapel', 'kode_mapel');

        $gurus = [
            ['Budi Santoso, S.Pd.',        'Laki-laki', 'Bandung',         '1985-01-01', 2010, 'S1 Pendidikan Matematika'],
            ['Siti Aminah, S.Pd.',         'Perempuan', 'Yogyakarta',      '1987-03-15', 2011, 'S1 Pendidikan Bahasa Indonesia'],
            ['Agus Wijaya, M.Pd.',         'Laki-laki', 'Surabaya',        '1990-08-20', 2015, 'S2 Pendidikan Fisika'],
            ['Rahmat Hidayat, S.Pd.',      'Laki-laki', 'Malang',          '1986-06-12', 2011, 'S1 Pendidikan Matematika'],
            ['Wulan Sari, S.Pd.',          'Perempuan', 'Semarang',        '1988-09-03', 2013, 'S1 Pendidikan Biologi'],
            ['Hendra Gunawan, S.Si.',      'Laki-laki', 'Medan',           '1984-11-21', 2009, 'S1 Kimia'],
            ['Maria Ulfa, S.Pd.',          'Perempuan', 'Jember',          '1989-04-17', 2014, 'S1 Pendidikan Bahasa Inggris'],
            ['Kevin Saputra, S.S.',        'Laki-laki', 'Denpasar',        '1991-02-08', 2016, 'S1 Sastra Inggris'],
            ['Dian Puspita, S.Pd.',        'Perempuan', 'Surakarta',       '1987-07-25', 2012, 'S1 Pendidikan Sejarah'],
            ['Yoga Prasetyo, S.Pd.',       'Laki-laki', 'Madiun',          '1990-10-30', 2015, 'S1 Pendidikan Jasmani, Kesehatan, dan Rekreasi'],
            ['Lestari Handayani, S.Pd.',   'Perempuan', 'Kediri',          '1985-12-14', 2010, 'S1 Pendidikan Pancasila dan Kewarganegaraan'],
            ['Bambang Susilo, S.Pd.',      'Laki-laki', 'Klaten',          '1983-05-09', 2008, 'S1 Pendidikan Teknik Mesin'],
            ['Ayu Rahmawati, S.Sn.',       'Perempuan', 'Gianyar',         '1992-01-19', 2017, 'S1 Seni Rupa'],
            ['Ahmad Fauzi, S.Pd.I.',       'Laki-laki', 'Pasuruan',        '1986-08-01', 2011, 'S1 Pendidikan Agama Islam'],
            ['Yohanes Kristanto, S.Ag.',   'Laki-laki', 'Kupang',          '1988-12-24', 2013, 'S1 Pendidikan Agama Katolik'],
            ['Ruth Simanjuntak, S.Th.',    'Perempuan', 'Pematangsiantar', '1989-03-11', 2014, 'S1 Pendidikan Agama Kristen'],
            ['Indah Permata, S.Pd.',       'Perempuan', 'Palembang',       '1990-06-06', 2015, 'S1 Pendidikan Ekonomi'],
            ['Teguh Santosa, S.Pd.',       'Laki-laki', 'Probolinggo',     '1985-09-18', 2010, 'S1 Pendidikan Geografi'],
            ['Nurul Hidayah, S.Sos.',      'Perempuan', 'Banyuwangi',      '1991-11-02', 2016, 'S1 Sosiologi'],
            ['Fikri Ramadhan, S.Kom.',     'Laki-laki', 'Bogor',           '1993-04-27', 2018, 'S1 Informatika'],
            ['Ratna Marlina, S.Pd.',       'Perempuan', 'Cirebon',         '1988-02-20', 2013, 'S1 Pendidikan Matematika'],
            ['Joko Purnomo, S.Pd.',        'Laki-laki', 'Magelang',        '1984-07-07', 2009, 'S1 Pendidikan Bahasa Indonesia'],
            ['Sari Wulandari, S.Pd.',      'Perempuan', 'Lumajang',        '1992-09-09', 2017, 'S1 Pendidikan Bahasa Inggris'],
            ['Eko Wibowo, S.Pd.',          'Laki-laki', 'Blitar',          '1987-10-15', 2012, 'S1 Pendidikan Biologi'],
            ['Fitri Anggraeni, S.Si.',     'Perempuan', 'Tasikmalaya',     '1990-01-28', 2015, 'S1 Kimia'],
            ['Dimas Aditya, S.Pd.',        'Laki-laki', 'Situbondo',       '1994-05-05', 2019, 'S1 Pendidikan Jasmani, Kesehatan, dan Rekreasi'],
            ['Abdul Karim, S.Pd.I.',       'Laki-laki', 'Bondowoso',       '1983-03-03', 2008, 'S1 Pendidikan Agama Islam'],
        ];

        foreach ($gurus as $i => [$nama, $jk, $tempat, $tglLahir, $tahunMulai, $pendidikan]) {
            $no = $i + 1;

            DB::table('gurus')->insert([
                'id_user' => DB::table('users')->where('username', 'guru' . $no)->value('id_user'),
                'nip' => str_replace('-', '', $tglLahir) . $tahunMulai . '01' . ($jk === 'Laki-laki' ? '1' : '2') . sprintf('%03d', $no),
                'nama_lengkap' => $nama,
                'jenis_kelamin' => $jk,
                'tempat_lahir' => $tempat,
                'tanggal_lahir' => $tglLahir,
                'alamat' => 'Jl. Pendidikan No. ' . $no . ', ' . $tempat,
                'no_telepon' => '0812111100' . sprintf('%02d', $no),
                'email' => Str::slug(Str::before($nama, ','), '.') . '@sekolah.sch.id',
                'pendidikan_terakhir' => $pendidikan,
                'created_at' => now(),
                'updated_at' => now(),
          ]);
        }
    }
}
