<?php

namespace App\Models;

use App\Services\ImageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'penulis',
        'ringkasan',
        'konten',
        'gambar',
        'status',
        'views_count',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function getGambarUrlAttribute(): string
    {
        return (string) ImageService::resolvePublicUrl($this->gambar, 'assets/images/appsi-logo.png', true);
    }
}
