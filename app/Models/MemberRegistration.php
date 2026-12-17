<?php

namespace App\Models;

use App\Services\ImageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nik',
        'no_hp',
        'email',
        'nama_usaha',
        'jenis_usaha',
        'bentuk_usaha',
        'lokasi_pasar',
        'blok_nomor',
        'alamat_domisili',
        'foto_ktp',
        'foto_usaha',
        'status',
        'catatan_admin',
    ];

    public function getFotoKtpUrlAttribute(): ?string
    {
        return ImageService::resolvePublicUrl($this->foto_ktp);
    }

    public function getFotoUsahaUrlAttribute(): ?string
    {
        return ImageService::resolvePublicUrl($this->foto_usaha);
    }
}
