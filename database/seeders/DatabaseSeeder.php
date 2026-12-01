<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/watches.csv');
        $file = fopen($path, 'r');
        $header = fgetcsv($file); // Lewati baris header CSV

        $styles = ['Luxury', 'Sport', 'Diver', 'Classic', 'Dress'];
        $genders = ['Men', 'Unisex', 'Women'];
        $functions = ['Hours, Minutes, Seconds, Date', 'Chronograph, Date', 'Hours, Minutes, Seconds'];

        while (($row = fgetcsv($file)) !== false) {
            // Skip baris kosong
            if (empty($row[0]) || empty($row[1])) {
                continue;
            }

            // Cek kombinasi merk & tipe: kalau sudah ada, otomatis di-skip (anti-dupe)
            Product::firstOrCreate(
                [
                    'merk_jam' => trim($row[0]),
                    'tipe_jam' => trim($row[1]),
                ],
                [
                    'harga'            => rand(45, 850) * 1000000,
                    'stok'             => rand(1, 15),
                    'gambar'           => null,
                    'movement'         => trim($row[4] ?? 'Automatic'),
                    'style'            => $styles[array_rand($styles)],
                    'diameter'         => ($row[6] ?? '40') . ' mm',
                    'ref_number'       => 'REF-' . strtoupper(substr(trim($row[0]), 0, 3)) . '-' . rand(1000, 9999),
                    'gender'           => $genders[array_rand($genders)],
                    'water_resistance' => trim($row[5] ?? '100 meters'),
                    'calibre'          => 'Calibre ' . rand(1000, 9999),
                    'power_reserve'    => rand(42, 72) . ' Hours',
                    'material'         => trim($row[2] ?? 'Stainless Steel'),
                    'function'         => $functions[array_rand($functions)],
                    'strap'            => trim($row[3] ?? 'Leather'),
                    'dial'             => trim($row[9] ?? 'Black'),
                ]
            );
        }

        fclose($file);
    }
}