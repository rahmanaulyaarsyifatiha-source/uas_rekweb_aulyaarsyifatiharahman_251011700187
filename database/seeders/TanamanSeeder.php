<?php

namespace Database\Seeders;

use App\Models\Tanaman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class TanamanSeeder extends Seeder
{
    /**
     * Isi data awal tanaman kebun beserta gambar contohnya.
     */
    public function run(): void
    {
        if (Tanaman::count() > 0) {
            return;
        }

        $targetDir = public_path('uploads/tanaman');
        File::ensureDirectoryExists($targetDir);

        $items = [
            [
                'slug' => 'cabai-rawit',
                'nama_tanaman' => 'Cabai Rawit',
                'jenis' => 'Sayuran',
                'umur' => 90,
                'lokasi_penanaman' => 'Bedengan A1',
                'jenis_perawatan' => 'Siram pagi & sore, pupuk NPK tiap 2 minggu',
            ],
            [
                'slug' => 'tomat-cherry',
                'nama_tanaman' => 'Tomat Cherry',
                'jenis' => 'Buah',
                'umur' => 75,
                'lokasi_penanaman' => 'Greenhouse 1',
                'jenis_perawatan' => 'Pasang ajir, pangkas tunas air',
            ],
            [
                'slug' => 'selada-hijau',
                'nama_tanaman' => 'Selada Hijau',
                'jenis' => 'Sayuran',
                'umur' => 35,
                'lokasi_penanaman' => 'Rak Hidroponik B',
                'jenis_perawatan' => 'Cek nutrisi AB Mix setiap hari',
            ],
            [
                'slug' => 'mawar-merah',
                'nama_tanaman' => 'Mawar Merah',
                'jenis' => 'Bunga',
                'umur' => 180,
                'lokasi_penanaman' => 'Taman Depan',
                'jenis_perawatan' => 'Pangkas rutin, semprot fungisida',
            ],
            [
                'slug' => 'lidah-buaya',
                'nama_tanaman' => 'Lidah Buaya',
                'jenis' => 'Tanaman Obat',
                'umur' => 240,
                'lokasi_penanaman' => 'Pot Teras Samping',
                'jenis_perawatan' => 'Siram 3 hari sekali, hindari genangan',
            ],
            [
                'slug' => 'jahe-merah',
                'nama_tanaman' => 'Jahe Merah',
                'jenis' => 'Tanaman Obat',
                'umur' => 150,
                'lokasi_penanaman' => 'Polybag Area C',
                'jenis_perawatan' => 'Pembumbunan & pupuk kompos',
            ],
            [
                'slug' => 'anggrek-bulan',
                'nama_tanaman' => 'Anggrek Bulan',
                'jenis' => 'Bunga',
                'umur' => 365,
                'lokasi_penanaman' => 'Rumah Paranet',
                'jenis_perawatan' => 'Semprot kabut, pupuk daun mingguan',
            ],
            [
                'slug' => 'monstera',
                'nama_tanaman' => 'Monstera',
                'jenis' => 'Tanaman Hias',
                'umur' => 300,
                'lokasi_penanaman' => 'Ruang Teduh',
                'jenis_perawatan' => 'Lap daun, siram 2x seminggu',
            ],
        ];

        foreach ($items as $item) {
            $slug = $item['slug'];
            unset($item['slug']);

            $source = database_path("seeders/images/{$slug}.jpg");
            $filename = "seed-{$slug}.jpg";
            $destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

            if (File::exists($source)) {
                File::copy($source, $destination);
            }

            $item['gambar'] = $filename;
            Tanaman::create($item);
        }
    }
}
