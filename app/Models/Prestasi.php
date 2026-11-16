<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Prestasi extends Model
{
    protected $fillable = [
        'judul',
        'prestasi_seo',
        'divisi',
        'lomba',
        'hadiah',
        'tanggal',
        'foto',
        'jenis',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'hadiah' => 'integer',
    ];

    // Satu prestasi punya banyak foto galeri
    public function galleries()
    {
        return $this->hasMany(Gallery::class, 'prestasi_id', 'id');
    }
    public static function buatSlug(string $judul, ?int $ignoreId = null): string
    {
        $dasar = Str::slug($judul) ?: 'prestasi';
        $slug  = $dasar;
        $i     = 2;

        while (
            static::where('prestasi_seo', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }

}