<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'beritas';
    protected $casts = [
        'published_at' => 'datetime'
    ];
    protected $fillable = [
        'judul', 'slug', 'konten', 'gambar', 
        'user_id', 'status', 'published_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
