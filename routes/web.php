<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaundryController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// ============================================================================
// =================================== HOME ===================================
// ============================================================================
Route::get('/', function () {
    return view('home');
});

// ============================================================================
// =================================== AUTH ===================================
// ============================================================================
Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);

// ============================================================================
// ================================== ADMIN ===================================
// ============================================================================
Route::middleware(['cekLogin', 'role:admin'])->group(function () {
    // DASHBOARD MAIN
    Route::get('/admin', [LaundryController::class, 'index']);
    Route::get('/admin/laundry', [LaundryController::class, 'data']);
    // MANAJEMEN TRANSAKSI LAUNDRY
    Route::post('/admin/laundry/store', [LaundryController::class, 'store'])->name('laundry.store');
    Route::post('/admin/laundry/{id}/update', [LaundryController::class, 'update']);
    Route::post('/admin/laundry/{id}/delete', [LaundryController::class, 'delete']);
    Route::post('/admin/laundry/{id}/invoice', [LaundryController::class, 'invoice']);
    Route::get('/admin/laundry/{id}/print', [LaundryController::class, 'print']);
    Route::post('/admin/laundry/{id}/selesai', [LaundryController::class, 'adminLaundrySelesai']);

    Route::post('/admin/laundry/{id}/assign', [LaundryController::class, 'assignKurir']);
    Route::post('/admin/laundry/{id}/status', [LaundryController::class, 'updateStatus'])->name('laundry.status');

    // DATA PELANGGAN & KURIR
    Route::get('/admin/pelanggan', [LaundryController::class, 'dataPelanggan']);
    Route::get('/admin/kurir', [LaundryController::class, 'dataKurir']);
    Route::get('/admin/kurir/detail/{id}', [LaundryController::class, 'showKurir']);
    Route::get('/admin/kurir/edit/{id}', [LaundryController::class, 'editKurir']);
    Route::delete('/admin/kurir/hapus/{id}', [LaundryController::class, 'destroyKurir']);

    // LAPORAN UTAMA (DATA PELANGGAN TAMBAHAN)
    Route::get('/admin/laporan', [LaundryController::class, 'laporan']);

    // AKSI NOTIFIKASI HUBUNGAN ADMIN & KURIR
    Route::post('/admin/laundry/hapus-notif/{id}', [LaundryController::class, 'hapusNotifAdmin']);
    Route::post('/admin/laundry/kirim-pesan-balik', [LaundryController::class, 'kirimPesanBalik']);
});

// ============================================================================
// ============================= KURIR DASHBOARD ==============================
// ============================================================================
Route::middleware(['cekLogin', 'role:kurir'])->group(function () {
    // Halaman Utama Dashboard Kurir
    Route::get('/kurir', [LaundryController::class, 'kurir']);

    // Aksi Kerja Kurir
    Route::post('/laundries/{id}/selesai', [LaundryController::class, 'selesaiAntar']);
    Route::post('/laundries/{id}/message', [LaundryController::class, 'message']);

    // Kurir update posisi GPS via AJAX Kurir Dashboard
    Route::post('/laundries/{id}/tracking', [LaundryController::class, 'tracking']);
    Route::post('/kurir/riwayat/{id}/hapus', [LaundryController::class, 'hapusRiwayatKurir'])
    ->name('kurir.riwayat.hapus');
});

// ============================================================================
// ============================ PELANGGAN DASHBOARD ===========================
// ============================================================================
Route::middleware(['cekLogin', 'role:pelanggan'])->group(function () {
    Route::get('/pelanggan', [LaundryController::class, 'pelanggan']);
    Route::post('/profile/update', [LaundryController::class, 'updateProfile']);

    // Order Laundry via Pelanggan
    Route::post('/laundries', [LaundryController::class, 'store']);
    Route::post('/admin/laundries', [LaundryController::class, 'store']); // Fallback rute form lama
    Route::post('/laundries/{id}/bayar', [LaundryController::class, 'bayar']);

    // raiting & review setelah selesai
    Route::post('/laundries/{id}/rating', [LaundryController::class, 'simpanRating']);
    Route::post('/riwayat/{id}/hapus', [LaundryController::class, 'hapusRiwayat'])
    ->name('riwayat.hapus');
});

// ============================================================================
// ========================== TRACKING SYSTEM REALTIME ========================
// ============================================================================

// 1. Kurir kirim posisi (Bypass publik tanpa token web untuk flexibilitas device)
Route::post('/laundries/{id}/tracking', [LaundryController::class, 'tracking']);

// 2. API JSON data tracking realtime yang dipanggil AJAX halaman pelanggan (Menghindari 404 Alphanumeric)
Route::get('/api/tracking/{id}', function ($id) {
    $data = \DB::connection('mongodb')
        ->table('laundries')
        ->where('_id', $id)
        ->orWhere('id', $id)
        ->first();

    if (! $data) {
        return response()->json(['error' => 'Data tidak ditemukan'], 404);
    }

    return response()->json([
        'status' => $data->status ?? 'Laundry Diterima',
        'tracking' => isset($data->tracking) ? (array) $data->tracking : [],
    ]);
});

// ============================================================================
// ========================== DEBUGGING & UTILITIES ===========================
// ============================================================================
Route::get('/cek-koneksi-mongo', function () {
    try {
        $dbName = DB::connection('mongodb')->getDatabaseName();
        $dataLaundries = DB::connection('mongodb')->table('laundries')->get();

        return response()->json([
            'status' => 'Koneksi Berhasil!',
            'nama_database_di_env_laravel' => $dbName,
            'jumlah_data_laundry_terbaca' => $dataLaundries->count(),
            'semua_data_laundry' => $dataLaundries,
        ]);
    } catch (Exception $e) {
        return response()->json([
            'status' => 'Gagal Koneksi!',
            'pesan_error' => $e->getMessage(),
        ], 500);
    }
});
