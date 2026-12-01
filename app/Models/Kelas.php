<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'wali_kelas',
        'tingkat',
        'jurusan',
        'nama_kelas',
        'tahun_ajaran',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'wali_kelas', 'id_guru');
    }
}
