<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model data tanaman kebun.
 */
class Tanaman extends Model
{
    protected $table = 'tanaman';

    protected $primaryKey = 'id_tanaman';

    public const JENIS = [
        'Sayuran',
        'Buah',
        'Bunga',
        'Tanaman Obat',
        'Tanaman Hias',
    ];

    protected $fillable = [
        'gambar',
        'nama_tanaman',
        'jenis',
        'umur',
        'lokasi_penanaman',
        'jenis_perawatan',
    ];

    protected function casts(): array
    {
        return [
            'umur' => 'integer',
        ];
    }

    /**
     * Format kode tampilan ID tanaman, misal TNM-001.
     */
    public function getKodeAttribute(): string
    {
        return 'TNM-' . str_pad((string) $this->id_tanaman, 3, '0', STR_PAD_LEFT);
    }

    /**
     * URL publik gambar tanaman.
     */
    public function getGambarUrlAttribute(): string
    {
        return asset('uploads/tanaman/' . $this->gambar);
    }
}
