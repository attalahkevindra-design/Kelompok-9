<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $primaryKey = 'id_siswa';

    public $timestamps = false;

    protected $fillable = [
        'nis',
        'nama_siswa',
        'kelas_siswa',
    ];

    public function absens(): HasMany
    {
        return $this->hasMany(Absen::class, 'id_siswa', 'id_siswa');
    }
}
