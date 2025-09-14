<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Warga extends Model
{
    use HasFactory;

    protected $table = 'wargas';

     protected $casts = [
        'tanggal_lahir' => 'date', // ⬅ ini penting
    ];
    protected $fillable = [
        'nik', 'nama', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'alamat', 'agama', 'status_perkawinan',
        'pekerjaan', 'kartu_keluarga_id', 'hubungan_keluarga'
    ];

    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class);
    }

    public function surat()
    {
        return $this->hasMany(Surat::class);
    }
}
