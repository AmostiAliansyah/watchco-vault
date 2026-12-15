<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class FillSpecsSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil produk asli yang punya data spesifikasi lengkap
        $templates = Product::whereNotNull('diameter')
            ->where('diameter', '!=', '')
            ->where('diameter', '!=', '-')
            ->get()
            ->groupBy('merk_jam');

        $allTemplates = $templates->flatten();

        if ($allTemplates->isEmpty()) {
            $this->command->warn('Tidak ditemukan produk referensi dengan spesifikasi lengkap.');
            return;
        }

        // Cari produk yang spesifikasinya masih kosong / null / '-'
        $emptyProducts = Product::whereNull('diameter')
            ->orWhere('diameter', '')
            ->orWhere('diameter', '-')
            ->get();

        foreach ($emptyProducts as $item) {
            // Pilih referensi dari brand yang sama kalau ada, kalau tidak ambil acak
            $source = isset($templates[$item->merk_jam])
                ? $templates[$item->merk_jam]->random()
                : $allTemplates->random();

            $item->update([
                'style'            => $item->style ?: $source->style,
                'diameter'         => $item->diameter ?: $source->diameter,
                'ref_number'       => $item->ref_number ?: ($source->ref_number . '-' . rand(10, 99)),
                'gender'           => $item->gender ?: $source->gender,
                'material'         => $item->material ?: $source->material,
                'water_resistance' => $item->water_resistance ?: $source->water_resistance,
                'calibre'          => $item->calibre ?: $source->calibre,
                'function'         => $item->function ?: $source->function,
                'power_reserve'    => $item->power_reserve ?: $source->power_reserve,
                'strap'            => $item->strap ?: $source->strap,
                'dial'             => $item->dial ?: $source->dial,
                'gambar'           => $item->gambar ?: $source->gambar,
            ]);
        }

        $this->command->info('Berhasil melengkapi spesifikasi ' . $emptyProducts->count() . ' jam tangan.');
    }
}
