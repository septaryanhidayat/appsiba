<?php

namespace App\Models;

use App\Services\ImageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nik',
        'nomor_anggota',
        'nama_usaha',
        'jenis_usaha',
        'bentuk_usaha',
        'lokasi_pasar',
        'blok_nomor',
        'no_hp',
        'email',
        'alamat_domisili',
        'foto',
        'foto_usaha',
        'terdaftar_sejak',
        'status',
        'catatan',
    ];

    protected $casts = [
        'terdaftar_sejak' => 'date',
    ];

    public function getFotoUrlAttribute(): string
    {
        return (string) ImageService::resolvePublicUrl($this->foto, 'assets/images/default-avatar-gray.png');
    }

    public function getFotoUsahaUrlAttribute(): string
    {
        return (string) ImageService::resolvePublicUrl($this->foto_usaha, 'assets/images/appsi-logo.png');
    }
}
