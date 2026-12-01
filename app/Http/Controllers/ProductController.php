<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Tambahan library buat ngecek dan hapus file gambar

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // 1. SEARCHING
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('merk_jam', 'like', "%{$search}%")
                  ->orWhere('tipe_jam', 'like', "%{$search}%");
            });
        }

        // 2. SORTING
        $sort = $request->get('sort', 'id_desc');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('harga', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('harga', 'desc');
                break;
            case 'stock_asc':
                $query->orderBy('stok', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('merk_jam', 'asc');
                break;
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        // 3. PAGINATION (10 data per halaman)
        $products = $query->paginate(10)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        // 1. Tambahin validasi gambar (maksimal 2MB, formatnya khusus foto)
        $request->validate([
            'merk_jam' => 'required',
            'tipe_jam' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240', 
        ]);

        $data = $request->all();

        // 2. Logika upload gambar baru
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            // Bikin nama file unik pakai kombinasi waktu sekarang + nama asli file
            $namaFile = time() . '_' . $file->getClientOriginalName();
            // Pindahin gambarnya ke folder public/images
            $file->move(public_path('images'), $namaFile);
            $data['gambar'] = $namaFile;
        }

        Product::create($data);
        return redirect()->route('products.index');
    }

    public function show(Product $product)
    {
        
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // 1. Tambahin validasi gambar
        $request->validate([
            'merk_jam' => 'required',
            'tipe_jam' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
        ]);

        $data = $request->all();

        // 2. Logika update gambar
        if ($request->hasFile('gambar')) {
            // Cek kalau sebelumnya udah ada foto, hapus dulu foto lamanya
            if ($product->gambar && file_exists(public_path('images/' . $product->gambar))) {
                unlink(public_path('images/' . $product->gambar));
            }

            // Upload foto yang baru
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $data['gambar'] = $namaFile;
        }

        $product->update($data);
        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        // Sebelum hapus data di database, hapus dulu file fotonya dari folder public/images
        if ($product->gambar && file_exists(public_path('images/' . $product->gambar))) {
            unlink(public_path('images/' . $product->gambar));
        }

        $product->delete();
        return redirect()->route('products.index');
    }
}