<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'MUA', 'jenis' => 'layanan'],
            ['nama_kategori' => 'Dekorasi', 'jenis' => 'layanan'],
            ['nama_kategori' => 'Fotografi', 'jenis' => 'layanan'],
            ['nama_kategori' => 'Wisuda', 'jenis' => 'layanan'],
            ['nama_kategori' => 'Penyewaan Baju', 'jenis' => 'busana'],
        ];

        foreach ($kategori as $item) {
            Kategori::firstOrCreate($item);
        }
    }
}