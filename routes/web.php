<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UnitRumahController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenghuniController;
use App\Models\User;
use App\Models\Laporan;
use App\Models\UnitRumah;

// Redirect ke login
Route::get('/', fn() => redirect('login'));

// Auth routes
Auth::routes();

// Redirect setelah login
Route::get('/home', fn() => redirect()->route('dashboard'))->name('home');

// Dashboard wajib login
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Semua route wajib login
Route::middleware('auth')->group(function () {

    // ============================
    // Unit Rumah (admin only)
    // ============================
    Route::prefix('unit_rumah')->group(function () {
        Route::get('/', function () {
            if (auth()->user()->role !== 'admin') return redirect()->route('dashboard')->with('error','Akses ditolak.');

            $unitRumah = UnitRumah::with('penghuni')->orderBy('id_unit','DESC')->get();
            return view('unit_rumah.index', compact('unitRumah'));
        })->name('unit_rumah.index');

        Route::get('/create', function () {
            if (auth()->user()->role !== 'admin') return redirect()->route('dashboard')->with('error','Akses ditolak.');

            $users = User::orderBy('name','ASC')->get();
            return view('unit_rumah.create', compact('users'));
        })->name('unit_rumah.create');

        Route::post('/', [UnitRumahController::class, 'store'])->name('unit_rumah.store');
        Route::get('/{id}/edit', [UnitRumahController::class, 'edit'])->name('unit_rumah.edit');
        Route::put('/{id}', [UnitRumahController::class, 'update'])->name('unit_rumah.update');
        Route::delete('/{id}', [UnitRumahController::class, 'destroy'])->name('unit_rumah.destroy');
    });

    // ============================
    // Penghuni (admin only)
    // ============================
    Route::prefix('penghuni')->group(function () {
        Route::get('/', function () {
            if (auth()->user()->role !== 'admin') return redirect()->route('dashboard')->with('error','Akses ditolak.');

            $penghuni = User::orderBy('name','ASC')->get();
            return view('penghuni.index', compact('penghuni'));
        })->name('penghuni.index');

        Route::get('/create', function () {
            if (auth()->user()->role !== 'admin') return redirect()->route('dashboard')->with('error','Akses ditolak.');

            $users = User::orderBy('name','ASC')->get();
            return view('penghuni.create', compact('users'));
        })->name('penghuni.create');

        Route::post('/', [PenghuniController::class, 'store'])->name('penghuni.store');
        Route::get('/{id}/edit', [PenghuniController::class, 'edit'])->name('penghuni.edit');
        Route::put('/{id}', [PenghuniController::class, 'update'])->name('penghuni.update');
        Route::delete('/{id}', [PenghuniController::class, 'destroy'])->name('penghuni.destroy');
    });

    // ============================
    // Laporan
    // ============================

    // Semua user bisa lihat index
    Route::get('/laporan', function () {
        if (!auth()->check()) return redirect('login'); // cek login
        $laporans = Laporan::with('user')->orderBy('id_laporan','DESC')->get();
        return view('laporan.index', compact('laporans'));
    })->name('laporan.index');

    // Admin bisa create
    Route::get('/laporan/create', function () {
        if (!auth()->check()) return redirect('login');
        if (auth()->user()->role !== 'admin') return redirect()->route('dashboard')->with('error','Akses ditolak.');

        $users = User::orderBy('name','ASC')->get();
        return view('laporan.create', compact('users'));
    })->name('laporan.create');

    // Simpan laporan baru
    
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
    // Admin bisa edit
    Route::get('/laporan/{id_laporan}/edit', function ($id_laporan) {
        if (!auth()->check()) return redirect('login');
        if (auth()->user()->role !== 'admin') return redirect()->route('dashboard')->with('error','Akses ditolak.');

        $laporan = Laporan::findOrFail($id_laporan);
        $users = User::orderBy('name','ASC')->get();
        return view('laporan.edit', compact('laporan','users'));
    })->name('laporan.edit');

    // Update laporan
    Route::put('/laporan/{id_laporan}', [LaporanController::class, 'update']);

    // Hapus laporan
    Route::delete('/laporan/{id_laporan}', [LaporanController::class, 'destroy'])
    ->name('laporan.destroy'); // tambahkan name

    // ============================
    // Tagihan (admin only)
    // ============================
    Route::prefix('tagihan')->group(function () {

        // INDEX (admin & user bisa lihat)
        Route::get('/', function () {
            if (!auth()->check()) return redirect('login');

            // Admin lihat semua tagihan
            if (auth()->user()->role === 'admin') {
                $tagihans = \App\Models\Tagihan::with('unit')->orderBy('id_tagihan', 'DESC')->get();
            } else {
                // User hanya lihat tagihan unit miliknya
                $userUnit = \App\Models\UnitRumah::where('user_id', auth()->id())->first();

                $tagihans = \App\Models\Tagihan::where('id_unit', $userUnit->id_unit)->get();
            }

            return view('tagihan.index', compact('tagihans'));
        })->name('tagihan.index');

        // CREATE (admin only)
        Route::get('/create', function () {
            if (auth()->user()->role !== 'admin')
                return redirect()->route('dashboard')->with('error','Akses ditolak.');

            $units = \App\Models\UnitRumah::orderBy('blok', 'ASC')->get();
            return view('tagihan.create', compact('units'));
        })->name('tagihan.create');

        // STORE
        Route::post('/', [\App\Http\Controllers\TagihanController::class, 'store'])
            ->name('tagihan.store');

        // EDIT (admin only)
        Route::get('/{id_tagihan}/edit', function ($id_tagihan) {
            if (auth()->user()->role !== 'admin')
                return redirect()->route('dashboard')->with('error','Akses ditolak.');

            $tagihans = \App\Models\Tagihan::findOrFail($id_tagihan);
            $units = \App\Models\UnitRumah::orderBy('blok')->get();

            return view('tagihan.edit', compact('tagihans', 'units'));
        })->name('tagihan.edit');

        // UPDATE
        Route::put('/{id_tagihan}', [\App\Http\Controllers\TagihanController::class, 'update'])
            ->name('tagihan.update');

        // DELETE
        Route::delete('/{id_tagihan}', [\App\Http\Controllers\TagihanController::class, 'destroy'])
            ->name('tagihan.destroy');
    });

    // ============================
    // Pembayaran (user & admin)
    // ============================
    Route::prefix('pembayaran')->group(function () {

        // Halaman pembayaran (dari tagihan)
        Route::get('/{id_tagihan}', [\App\Http\Controllers\PembayaranController::class, 'index'])
            ->name('pembayaran.index');

        // Proses bayar
        Route::post('/', [\App\Http\Controllers\PembayaranController::class, 'store'])
            ->name('pembayaran.store');
    });
});
