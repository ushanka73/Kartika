<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $mapels = [
            ['MTK',  'Matematika', 'Aljabar, geometri, trigonometri, dan statistika.', 75],
            ['MTKP', 'Matematika Peminatan', 'Fungsi, limit, turunan, integral, dan vektor.', 75],
            ['BIN',  'Bahasa Indonesia', 'Keterampilan membaca, menulis, berbicara, dan menyimak.', 75],
            ['BIG',  'Bahasa Inggris', 'Grammar, reading, writing, dan speaking.', 75],
            ['BIGP', 'Bahasa Inggris Peminatan', 'Sastra, academic writing, dan public speaking.', 75],
            ['FIS',  'Fisika', 'Mekanika, termodinamika, gelombang, dan listrik.', 75],
            ['KIM',  'Kimia', 'Struktur atom, stoikiometri, dan reaksi kimia.', 75],
            ['BIO',  'Biologi', 'Sel, genetika, ekologi, dan sistem organ.', 75],
            ['SEJ',  'Sejarah', 'Sejarah Indonesia dan dunia.', 75],
            ['PKN',  'Pendidikan Pancasila dan Kewarganegaraan', 'Pancasila, UUD 1945, dan kehidupan berbangsa.', 75],
            ['PJOK', 'Pendidikan Jasmani, Olahraga, dan Kesehatan', 'Olahraga, kebugaran, dan pola hidup sehat.', 75],
            ['PKY',  'Prakarya', 'Kerajinan, rekayasa, budidaya, dan pengolahan.', 75],
            ['SBD',  'Seni Budaya', 'Seni rupa, musik, tari, dan teater.', 75],
            ['PAI',  'Pendidikan Agama Islam', 'Akidah, akhlak, fikih, dan Al-Qur\'an.', 75],
            ['PAKT', 'Pendidikan Agama Katolik', 'Iman Katolik, Kitab Suci, dan kehidupan menggereja.', 75],
            ['PAKR', 'Pendidikan Agama Kristen', 'Iman Kristen, Alkitab, dan budi pekerti.', 75],
            ['EKO',  'Ekonomi', 'Konsep ekonomi, pasar, dan akuntansi dasar.', 75],
            ['GEO',  'Geografi', 'Bumi, peta, dan sumber daya alam.', 75],
            ['SOS',  'Sosiologi', 'Interaksi sosial, kelompok, dan perubahan sosial.', 75],
            ['INF',  'Informatika', 'Berpikir komputasional, algoritma, dan pemrograman.', 75],
        ];

        foreach ($mapels as [$kode, $nama, $deskripsi, $kkm]) {
            DB::table('mata_pelajarans')->insert([
                'kode_mapel' => $kode,
                'nama_mapel' => $nama,
                'deskripsi' => $deskripsi,
                'kkm' => $kkm,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
