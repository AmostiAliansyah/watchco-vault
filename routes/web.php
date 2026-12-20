<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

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

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register-proses', function (Request $request) {
    $request->validate([
        'name'     => 'required|string|max:100',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ], [
        'name.required'      => 'Nama lengkap wajib diisi.',
        'email.unique'       => 'Email ini sudah terdaftar di Vault.',
        'password.min'       => 'Access Key minimal 6 karakter.',
        'password.confirmed' => 'Konfirmasi Access Key tidak cocok.',
    ]);

    // Generate Member ID unik format WCV-XXXX
    do {
        $memberId = 'WCV-' . random_int(1000, 9999);
    } while (\App\Models\User::where('member_id', $memberId)->exists());

    $user = new \App\Models\User();
    $user->name      = $request->name;
    $user->email     = $request->email;
    $user->member_id = $memberId;
    $user->password  = bcrypt($request->password);
    $user->role      = 'member'; // Default: Standard Member (belum verified toko)
    $user->save();

    return redirect()->route('register')->with([
        'generated_member_id' => $memberId,
        'registered_name'     => $user->name,
    ]);
})->name('register.proses');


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

        // EXPORT LAPORAN INVENTARIS KE PDF
        Route::get('/products-export-pdf', function () {
            $products = Product::orderBy('id', 'asc')->get();
            $totalStok = $products->sum('stok');
            $totalValuasi = $products->sum(fn($p) => $p->harga * $p->stok);

            $pdf = Pdf::loadView('products.pdf', compact('products', 'totalStok', 'totalValuasi'))
                ->setPaper('a4', 'landscape');

            return $pdf->download('watchco_vault_inventory_' . date('Y-m-d') . '.pdf');
        })->name('products.export.pdf');

        // EXPORT LAPORAN INVENTARIS KE XLSX
        Route::get('/products-export-xlsx', function () {
            $products = Product::orderBy('id', 'asc')->get();
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Inventory');

            // Judul Laporan
            $sheet->mergeCells('A1:G1');
            $sheet->setCellValue('A1', 'WATCHCO VAULT - MASTER COLLECTION INVENTORY');
            $sheet->getStyle('A1:G1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('D4AF37');
            $sheet->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('030303');
            $sheet->getStyle('A1:G1')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getRowDimension(1)->setRowHeight(28);

            $sheet->mergeCells('A2:G2');
            $sheet->setCellValue('A2', 'Generated: ' . date('d M Y, H:i'));
            $sheet->getStyle('A2:G2')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('666666');
            $sheet->getStyle('A2:G2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Header Tabel
            $headers = ['ID', 'Merk Jam', 'Tipe Jam', 'Movement', 'Harga (Rp)', 'Stok', 'Total Valuasi (Rp)'];
            $sheet->fromArray($headers, null, 'A4');
            $sheet->getStyle('A4:G4')->getFont()->setBold(true)->getColor()->setRGB('D4AF37');
            $sheet->getStyle('A4:G4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('030303');
            $sheet->getStyle('A4:G4')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A4:G4')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet->getRowDimension(4)->setRowHeight(22);

            // Isi Data
            $row = 5;
            foreach ($products as $p) {
                $sheet->setCellValue("A{$row}", $p->id);
                $sheet->setCellValue("B{$row}", $p->merk_jam);
                $sheet->setCellValue("C{$row}", $p->tipe_jam);
                $sheet->setCellValue("D{$row}", $p->movement ?? '-');
                $sheet->setCellValue("E{$row}", (float) $p->harga);
                $sheet->setCellValue("F{$row}", (int) $p->stok);
                $sheet->setCellValue("G{$row}", "=E{$row}*F{$row}");

                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("E{$row}:G{$row}")->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("A{$row}:G{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $row++;
            }

            // Baris Total
            if ($row > 5) {
                $lastRow = $row - 1;
                $sheet->mergeCells("A{$row}:E{$row}");
                $sheet->setCellValue("A{$row}", 'TOTAL KESELURUHAN');
                $sheet->setCellValue("F{$row}", "=SUM(F5:F{$lastRow})");
                $sheet->setCellValue("G{$row}", "=SUM(G5:G{$lastRow})");

                $sheet->getStyle("A{$row}:G{$row}")->getFont()->setBold(true);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("F{$row}:G{$row}")->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle("A{$row}:G{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F4EFE0');
                $sheet->getStyle("A{$row}:G{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            }

            foreach (range('A', 'G') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $fileName = 'watchco_vault_inventory_' . date('Y-m-d') . '.xlsx';

            return response()->streamDownload(function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            }, $fileName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]);
        })->name('products.export.xlsx');

        // LIST DATA PENJUALAN / ORDERS (ADMIN)
        Route::get('/orders', function (Request $request) {
            $query = \App\Models\Order::with(['user', 'product'])->latest();

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_code', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%")
                             ->orWhere('member_id', 'like', "%{$search}%");
                      })
                      ->orWhereHas('product', function ($pq) use ($search) {
                          $pq->where('merk_jam', 'like', "%{$search}%")
                             ->orWhere('tipe_jam', 'like', "%{$search}%");
                      });
                });
            }

            $orders = $query->paginate(10)->withQueryString();
            $totalOrders = \App\Models\Order::count();
            $totalRevenue = \App\Models\Order::sum('total_harga');

            return view('orders.index', compact('orders', 'totalOrders', 'totalRevenue'));
        })->name('admin.orders');

        // EXPORT DATA PENJUALAN KE CSV
        Route::get('/orders-export', function () {
            $fileName = 'watchco_vault_sales_' . date('Y-m-d') . '.csv';
            $orders = \App\Models\Order::with(['user', 'product'])->latest()->get();

            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];

            $callback = function () use ($orders) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Invoice', 'Pembeli', 'Member ID', 'Merk Jam', 'Tipe Jam', 'Total Harga (Rp)', 'Status', 'Tanggal']);

                foreach ($orders as $o) {
                    fputcsv($file, [
                        $o->invoice_code,
                        $o->user->name ?? 'User Dihapus',
                        $o->user->member_id ?? '-',
                        $o->product->merk_jam ?? 'Produk Dihapus',
                        $o->product->tipe_jam ?? '-',
                        $o->total_harga,
                        $o->status,
                        $o->created_at ? $o->created_at->format('d M Y, H:i') : '-'
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        })->name('orders.export');

        // EXPORT DATA PENJUALAN KE PDF
        Route::get('/orders-export-pdf', function () {
            $orders = \App\Models\Order::with(['user', 'product'])->latest()->get();
            $totalOrders = $orders->count();
            $totalRevenue = $orders->sum('total_harga');

            $pdf = Pdf::loadView('orders.pdf', compact('orders', 'totalOrders', 'totalRevenue'))
                ->setPaper('a4', 'landscape');

            return $pdf->download('watchco_vault_sales_' . date('Y-m-d') . '.pdf');
        })->name('orders.export.pdf');

        // EXPORT DATA PENJUALAN KE XLSX
        Route::get('/orders-export-xlsx', function () {
            $orders = \App\Models\Order::with(['user', 'product'])->latest()->get();
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Sales Log');

            // Judul Laporan
            $sheet->mergeCells('A1:H1');
            $sheet->setCellValue('A1', 'WATCHCO VAULT - SALES & ACQUISITION LOG');
            $sheet->getStyle('A1:H1')->getFont()->setBold(true)->setSize(14)->getColor()->setRGB('D4AF37');
            $sheet->getStyle('A1:H1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('030303');
            $sheet->getStyle('A1:H1')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getRowDimension(1)->setRowHeight(28);

            $sheet->mergeCells('A2:H2');
            $sheet->setCellValue('A2', 'Generated: ' . date('d M Y, H:i'));
            $sheet->getStyle('A2:H2')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('666666');
            $sheet->getStyle('A2:H2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Header Tabel
            $headers = ['Invoice', 'Pembeli', 'Member ID', 'Merk Jam', 'Tipe Jam', 'Total Harga (Rp)', 'Status', 'Tanggal'];
            $sheet->fromArray($headers, null, 'A4');
            $sheet->getStyle('A4:H4')->getFont()->setBold(true)->getColor()->setRGB('D4AF37');
            $sheet->getStyle('A4:H4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('030303');
            $sheet->getStyle('A4:H4')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A4:H4')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            $sheet->getRowDimension(4)->setRowHeight(22);

            // Isi Data
            $row = 5;
            foreach ($orders as $o) {
                $sheet->setCellValue("A{$row}", $o->invoice_code);
                $sheet->setCellValue("B{$row}", $o->user->name ?? 'User Dihapus');
                $sheet->setCellValue("C{$row}", $o->user->member_id ?? '-');
                $sheet->setCellValue("D{$row}", $o->product->merk_jam ?? 'Produk Dihapus');
                $sheet->setCellValue("E{$row}", $o->product->tipe_jam ?? '-');
                $sheet->setCellValue("F{$row}", (float) $o->total_harga);
                $sheet->setCellValue("G{$row}", $o->status);
                $sheet->setCellValue("H{$row}", $o->created_at ? $o->created_at->format('d M Y, H:i') : '-');

                $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("G{$row}:H{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A{$row}:H{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $row++;
            }

            // Baris Total
            if ($row > 5) {
                $lastRow = $row - 1;
                $sheet->mergeCells("A{$row}:E{$row}");
                $sheet->setCellValue("A{$row}", 'TOTAL PENDAPATAN');
                $sheet->setCellValue("F{$row}", "=SUM(F5:F{$lastRow})");
                $sheet->mergeCells("G{$row}:H{$row}");
                $sheet->setCellValue("G{$row}", $orders->count() . ' Transaksi');

                $sheet->getStyle("A{$row}:H{$row}")->getFont()->setBold(true);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A{$row}:H{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F4EFE0');
                $sheet->getStyle("A{$row}:H{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            }

            foreach (range('A', 'H') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $fileName = 'watchco_vault_sales_' . date('Y-m-d') . '.xlsx';

            return response()->streamDownload(function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            }, $fileName, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]);
        })->name('orders.export.xlsx');

        // LIST KOLEKTOR & UPGRADE/REVOKE ROLE (ADMIN)
        Route::get('/collectors', function (Request $request) {
            $query = \App\Models\User::where('role', '!=', 'admin')->latest();

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('member_id', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            if ($request->filled('role') && in_array($request->role, ['member', 'verified'])) {
                $query->where('role', $request->role);
            }

            $collectors = $query->paginate(10)->withQueryString();
            $totalMembers = \App\Models\User::where('role', 'member')->count();
            $totalVerified = \App\Models\User::where('role', 'verified')->count();

            return view('collectors.index', compact('collectors', 'totalMembers', 'totalVerified'));
        })->name('admin.collectors');

        Route::patch('/collectors/{id}/toggle-verify', function ($id) {
            $user = \App\Models\User::where('id', $id)
                ->where('role', '!=', 'admin')
                ->firstOrFail();

            $user->role = $user->role === 'verified' ? 'member' : 'verified';
            $user->save();

            $statusLabel = $user->role === 'verified' ? 'VERIFIED COLLECTOR' : 'STANDARD MEMBER';
            return back()->with('success', "Status {$user->name} ({$user->member_id}) berhasil diubah menjadi {$statusLabel}.");
        })->name('collectors.toggle');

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
            $user->role = 'verified';
            $user->save(); 

            return redirect('/add-collector')->with('success', 'New Collector Authorized Successfully!');
        });

    });
});