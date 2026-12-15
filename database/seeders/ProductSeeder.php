<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $existing = Product::all();

        $variants = [
            '36mm Steel', '40mm Ceramic', '41mm Oystersteel', 'Rose Gold Edition',
            'Titanium Case', 'Blue Sunburst Dial', 'Obsidian Black Dial',
            'Silver Chronometer', 'Two-Tone Gold', 'Limited Heritage',
            '38mm Classic', '42mm Diver', 'Platinum Edition', 'GMT Dual Time',
            'Skeleton Dial', 'Chronograph Special'
        ];

        $movements = ['Automatic', 'Manual Winding', 'Quartz', 'Co-Axial Chronometer'];

        while (Product::count() < 1000) {
            $base = $existing->random();
            $v = $variants[array_rand($variants)];
            $newType = $base->tipe_jam . ' (' . $v . ')';

            if (!Product::where('merk_jam', $base->merk_jam)->where('tipe_jam', $newType)->exists()) {
                Product::create([
                    'merk_jam' => $base->merk_jam,
                    'tipe_jam' => $newType,
                    'movement' => $base->movement ?: $movements[array_rand($movements)],
                    'harga'    => max(5000000, $base->harga + (rand(-3, 5) * 1500000)),
                    'stok'     => rand(1, 12),
                ]);
            }
        }
    }
}
