<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| AREA PUBLIK (Siapapun bisa buka)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $showcase_products = \App\Models\Product::inRandomOrder()->limit(3)->get();
    
    return view('welcome', compact('showcase_products'));
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login-proses', function (Request $request) {
    $credentials = $request->only('member_id', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        // Pengecekan Admin vs Member
        if (auth()->user()->role == 'admin') {
            return redirect('/products'); 
        } else {
            return redirect('/home'); 
        }
    }

    return back()->withErrors([
        'member_id' => 'Access Denied: Member ID atau Access Key tidak valid.',
    ]);
});


/*
|--------------------------------------------------------------------------
| AREA TERKUNCI (Wajib Login Dulu)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/home', function (Request $request) {
        $query = Product::query();

        // 1. SEARCHING
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('merk_jam', 'like', "%{$search}%")
                  ->orWhere('tipe_jam', 'like', "%{$search}%");
            });
        }

        // 2. FILTER BRAND & MOVEMENT
        if ($request->filled('brand')) {
            $query->where('merk_jam', $request->brand);
        }
        if ($request->filled('movement')) {
            $query->where('movement', $request->movement);
        }

        // 3. SORTING
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('harga', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('harga', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('merk_jam', 'asc')->orderBy('tipe_jam', 'asc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(9)->withQueryString();

        // AJAX Response untuk Live Search, Filter, Sort & Pagination
        if ($request->ajax()) {
            return response()->json([
                'html'  => view('_watch_list', compact('products'))->render(),
                'total' => $products->total()
            ]);
        }

        // Data unik untuk dropdown filter
        $brands = Product::select('merk_jam')->distinct()->orderBy('merk_jam')->pluck('merk_jam');
        $movements = Product::select('movement')->whereNotNull('movement')->distinct()->pluck('movement');

        return view('home', compact('products', 'brands', 'movements'));
    });

    Route::get('/detail/{id}', function ($id) {
        $product = Product::findOrFail($id);
        $similar_products = Product::where('id', '!=', $id)->inRandomOrder()->limit(3)->get();
        return view('detail', compact('product', 'similar_products'));
    });

    Route::get('/checkout/{id}', function ($id) {
        $product = Product::findOrFail($id);
        return view('checkout', compact('product'));
    })->name('checkout');

    // PROSES CHECKOUT: Kurangi Stok & Simpan Order
    Route::post('/checkout/{id}/process', function ($id) {
        $product = Product::findOrFail($id);

        if ($product->stok <= 0) {
            return back()->with('error', 'Maaf, stok masterpiece ini sudah habis.');
        }

        // 1. Kurangi stok otomatis
        $product->decrement('stok', 1);

        // 2. Simpan riwayat transaksi
        $order = \App\Models\Order::create([
            'invoice_code' => 'INV-' . strtoupper(uniqid()),
            'user_id'      => auth()->id(),
            'product_id'   => $product->id,
            'total_harga'  => $product->harga,
            'status'       => 'Acquired',
        ]);

        return redirect()->route('success')->with('order', $order);
    })->name('checkout.process');

    Route::get('/success', function () {
        return view('success');
    })->name('success');

    Route::get('/profile', function () {
        $orders = \App\Models\Order::with('product')
                    ->where('user_id', auth()->id())
                    ->latest()
                    ->get();
        return view('profile', compact('orders'));
    })->name('profile');

    Route::get('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');

    // AREA KHUSUS ADMIN
    Route::middleware(\App\Http\Middleware\CekAdmin::class)->group(function () {
        
        Route::resource('products', ProductController::class);

        // EXPORT LAPORAN INVENTARIS KE CSV
        Route::get('/products-export', function () {
            $fileName = 'watchco_vault_inventory_' . date('Y-m-d') . '.csv';
            $products = Product::all();

            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $callback = function() use ($products) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['ID', 'Merk Jam', 'Tipe Jam', 'Movement', 'Harga (Rp)', 'Stok', 'Total Valuasi (Rp)']);

                foreach ($products as $p) {
                    fputcsv($file, [
                        $p->id,
                        $p->merk_jam,
                        $p->tipe_jam,
                        $p->movement,
                        $p->harga,
                        $p->stok,
                        $p->harga * $p->stok
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        })->name('products.export');

        Route::get('/add-collector', function () {
            return view('add_collector');
        })->name('add_collector');

        Route::post('/store-collector', function (Request $request) {
            $request->validate([
                'name' => 'required',
                'member_id' => 'required|unique:users',
                'password' => 'required',
            ]);

            $user = new \App\Models\User();
            $user->name = $request->name;
            $user->member_id = $request->member_id;
            $user->email = strtolower($request->member_id) . '@vault.com';
            $user->password = bcrypt($request->password); 
            $user->role = 'member';
            $user->save(); 

            return redirect('/add-collector')->with('success', 'New Collector Authorized Successfully!');
        });

    });
});