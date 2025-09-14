<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatans';
    protected $casts = [
        'tanggal' => 'date', // ⬅ ini penting
        'waktu' => 'datetime:H:i', // ⬅ ini penting
    ];
    protected $fillable = [
        'nama_kegiatan', 'deskripsi', 'tanggal',
        'waktu', 'lokasi', 'gambar', 'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function media()
    {
        return $this->hasMany(Media::class);
    }
}
