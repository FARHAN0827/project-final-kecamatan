<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KartuKeluarga extends Model
{
    use HasFactory;

    protected $table = 'kartu_keluargas';
    protected $fillable = [
        'no_kk', 'kepala_keluarga', 'alamat', 'rt', 'rw',
        'kode_pos', 'kelurahan', 'kecamatan', 'kabupaten', 'provinsi'
    ];

    public function warga()
    {
        return $this->hasMany(Warga::class);
    }
}
