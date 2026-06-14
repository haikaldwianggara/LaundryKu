<?php

namespace App\Http\Controllers;

// use App\Models\Income;
use App\Models\Laundry;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\ObjectId;

class LaundryController extends Controller
{
    // ================= CREATE (MENANGANI MEMBER & NON-MEMBER) =================
    public function store(Request $r)
    {
        // 1. Validasi
        $r->validate([
            'customer_type' => 'required|in:member,non-member',
            'customer_name' => 'required_if:customer_type,non-member',
            'phone' => 'required|string|max:20',
            'service_type' => 'required|string',
            'package_speed' => 'required|in:reguler,express',
        ]);

        // 2. Logika Penentu Harga
        $price = 0;
        if ($r->package_speed === 'reguler') {
            $price = ($r->service_type === 'Cuci') ? 5000 : ($r->service_type === 'Cuci + Setrika' ? 7000 : 2000);
        } else {
            $price = ($r->service_type === 'Cuci') ? 7000 : ($r->service_type === 'Cuci + Setrika' ? 9000 : 4000);
        }

        // 3. Logika User/Member
        $userId = ($r->customer_type === 'member') ? $r->user_id : null;
        $customerName = $r->customer_name;

        if ($r->customer_type === 'member' && $userId) {
            $member = DB::connection('mongodb')->table('users')->where('_id', $userId)->first();
            if ($member) {
                $customerName = $member->name ?? $member->customer_name ?? $r->customer_name;
            }
        }

        // 4. Simpan ke MongoDB (SATU KALI PROSES)
        $uniqueId = uniqid();
        DB::connection('mongodb')->table('laundries')->insert([
            '_id' => uniqid(),
            'customer_type' => $r->customer_type,
            'customer_name' => $customerName,
            'phone' => $r->phone,
            'service_type' => $r->service_type,
            'package_speed' => $r->package_speed,
            'address' => $r->address ?? '-',
            'weight' => 0,
            'price' => $price,
            'total' => 0,
            'status' => 'Laundry Diterima',
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Pesanan berhasil disimpan!');
    }

    // ================= ADMIN DASHBOARD =================
    public function index()
    {
        $search = request('search');
        $laundries = DB::connection('mongodb')
            ->table('laundries')
            ->where('weight', '>', 0)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhere('service_type', 'like', "%{$search}%");
                });
            })
            ->get();
        $collections = DB::connection('mongodb')->listCollections();

        $kurirs = DB::connection('mongodb')->table('users')->where('role', 'kurir')->get();
        $members = DB::connection('mongodb')->table('users')->where('role', 'pelanggan')->get();

        // 2. Hitung statistik untuk Dashboard
        $total = $laundries->count();
        $diproses = $laundries->filter(fn ($i) => in_array(strtolower($i->status ?? ''), [
            'laundry diterima', 'ditimbang', 'pembayaran diterima', 'sedang dicuci',
            'sedang dikeringkan', 'sedang disetrika', 'quality control', 'packing', 'diproses',
        ]))->count();

        $diantar = $laundries->filter(fn ($i) => strtolower($i->status ?? '') === 'diantar')->count();
        $selesai = $laundries->filter(fn ($i) => strtolower($i->status ?? '') === 'selesai')->count();
        $pendapatan = $laundries->filter(fn ($i) => in_array(strtolower($i->status ?? ''), [
            'pembayaran diterima', 'sedang dicuci', 'sedang dikeringkan', 'sedang disetrika',
            'quality control', 'packing', 'diantar', 'selesai',
        ]))->sum(fn ($i) => (float) ($i->total ?? 0));

        // 3. Tentukan view berdasarkan URL yang diakses
        // Jika user mengakses /admin, kirim ke dashboard
        // Jika user mengakses /admin/laundry, kirim ke halaman laundry
        if (request()->is('admin')) {
            return view('admin.dashboard', compact('laundries', 'total', 'diproses', 'diantar', 'selesai', 'pendapatan'));
        }

        return view('admin.laundry', compact('laundries', 'kurirs', 'members', 'total', 'diproses', 'diantar', 'selesai', 'pendapatan'));
    }

    // 1. FUNGSI MENGHAPUS NOTIFIKASI KURIR DARI TAMPILAN ADMIN
    public function hapusNotifAdmin($id)
    {
        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id)
            ->orWhere('id', $id)
            ->update([
                'notif_admin' => null, // Menghapus isi string notif agar tidak muncul lagi
            ]);

        return redirect()->back()->with('success', 'Pemberitahuan kurir berhasil dibersihkan.');
    }

    // 2. FUNGSI KIRIM PESAN BALIK DARI ADMIN KE KURIR SEBAGAI TANGGAPAN NOTIFIKASI
    public function kirimPesanBalik(Request $request)
    {
        // 1. Validasi data yang masuk dari form modal
        $request->validate([
            'laundry_id' => 'required',
            'pesan_balasan' => 'required',
        ]);

        // 2. Update data transaksi laundry di MongoDB
        // Kita simpan pesan dari admin ke field 'pesan_dari_admin'
        // dan kita juga bisa kosongkan 'notif_admin' agar notifikasi tersebut hilang dari halaman admin karena sudah direspon.
        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $request->laundry_id)
            ->update([
                'pesan_dari_admin' => $request->pesan_balasan,
                'notif_admin' => null, // Menghapus notif di admin karena sudah selesai dibalas
                'updated_at' => now(),
            ]);

        // 3. Kembalikan ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Pesan balasan berhasil dikirim ke Kurir!');
    }

    public function data()
    {
        $search = request('search');

        $members = DB::connection('mongodb')
            ->table('users')
            ->where('role', 'pelanggan')
            ->get();

        $kurirs = DB::connection('mongodb')
            ->table('users')
            ->where('role', 'kurir')
            ->get();

        $laundries = DB::connection('mongodb')
            ->table('laundries')
            ->get();

        // Filter manual karena MongoDB Query Builder sering bermasalah dengan LIKE
        if ($search) {
            $laundries = $laundries->filter(function ($item) use ($search) {

                return str_contains(
                    strtolower($item->customer_name ?? ''),
                    strtolower($search)
                )
                ||
                str_contains(
                    strtolower($item->phone ?? ''),
                    strtolower($search)
                )
                ||
                str_contains(
                    strtolower($item->status ?? ''),
                    strtolower($search)
                )
                ||
                str_contains(
                    strtolower($item->service_type ?? ''),
                    strtolower($search)
                );
            });
        }

        return view('admin.laundry', compact(
            'members',
            'laundries',
            'kurirs'
        ));
    }

    // ================= UPDATE =================
    public function update(Request $r, $id)
    {
        $total = (int) $r->weight * (int) $r->price;

        DB::connection('mongodb')->table('laundries')
            ->where('_id', $id) // FIX: Menggunakan _id MongoDB
            ->update([
                'service_type' => $r->service_type,
                'weight' => (int) $r->weight,
                'price' => (int) $r->price,
                'total' => $total,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Data berhasil diupdate');
    }

    // ================= UPDATE STATUS (BARU) =================
    public function updateStatus(Request $request, $id)
    {
        $laundry = Laundry::findOrFail($id);
        $oldStatus = $laundry->status;
        $newStatus = $request->status;

        // Update status
        $laundry->status = $newStatus;
        $laundry->save();

        // Logika jika baru saja berubah menjadi "Pembayaran Diterima"
        // Cek agar tidak ganda jika admin klik update berkali-kali
        // if ($newStatus === 'Pembayaran Diterima' && $oldStatus !== 'Pembayaran Diterima') {
        //     $totalHarga = (float) ($laundry->weight * $laundry->price);

        //     Income::create([
        //         'laundry_id' => $laundry->id,
        //         'amount' => $totalHarga, // Sekarang tersimpan sebagai angka murni di MongoDB
        //         'description' => 'Pendapatan dari Laundry ID: '.$laundry->id,
        //         'date' => now(),
        //     ]);
        // }

        return back()->with('success', 'Status berhasil diperbarui!');
    }

    // ================= DELETE =================
    public function delete($id)
    {
        DB::connection('mongodb')->table('laundries')
            ->where('_id', $id) // FIX: Menggunakan _id MongoDB
            ->delete();

        return back()->with('success', 'Data dihapus');
    }

    // ================= INVOICE =================
    public function Printinvoice($id)
    {
        $l = DB::connection('mongodb')->table('laundries')->where('_id', $id)->first(); // FIX: Menggunakan _id MongoDB

        $total = $l->weight * $l->price;

        DB::connection('mongodb')->table('laundries')
            ->where('_id', $id) // FIX: Menggunakan _id MongoDB
            ->update([
                'invoice' => [
                    'total' => $total,
                    'status' => 'Lunas',
                ],
                'status' => 'Lunas',
                'payment_status' => 'Lunas',
                'updated_at' => now(),
            ]);

        $this->updateHistory($id, 'Lunas');

        $pdf = Pdf::loadView('admin.invoice', [
            'l' => $l,
            'total' => $total,
        ]);

        return $pdf->stream('invoice.pdf');
    }

    public function Invoice($id)
    {
        $l = DB::connection('mongodb')->table('laundries')->where('_id', $id)->first(); // FIX: Menggunakan _id MongoDB

        if (! $l) {
            return back()->with('error', 'Data tidak ditemukan');
        }

        if (($l->weight ?? 0) == 0 || ($l->price ?? 0) == 0) {
            return back()->with('error', 'Isi berat & harga dulu!');
        }

        $total = $l->weight * $l->price;

        DB::connection('mongodb')->table('laundries')
            ->where('_id', $id) // FIX: Menggunakan _id MongoDB
            ->update([
                'invoice' => [
                    'total' => $total,
                    'status' => 'Belum Bayar',
                ],
                'updated_at' => now(),
            ]);

        $pdf = Pdf::loadView('admin.invoice', [
            'l' => $l,
            'total' => $total,
        ]);

        return $pdf->stream('invoice.pdf');
    }

    // ================= SELESAI =================
    public function adminLaundrySelesai($id)
    {
        DB::connection('mongodb')->table('laundries')
            ->where('_id', $id) // FIX: Menggunakan _id MongoDB
            ->update([
                'status' => 'Selesai',
                'updated_by' => 'admin',
                'updated_at' => now(),
            ]);

        $this->updateHistory($id, 'Selesai');

        return back()->with('success', 'Diselesaikan oleh admin');
    }

    // ================= ASSIGN KURIR =================
    public function assignKurir(Request $request, $id)
    {
        $kurir = DB::connection('mongodb')
            ->table('users')
            ->where('_id', $request->kurir_id) // FIX: Menggunakan _id MongoDB
            ->first();

        if (! $kurir) {
            return back()->with('error', 'Kurir tidak ditemukan');
        }

        // Ambil data ID kurir secara dinamis baik string kustom ataupun ObjectId asli mongo
        $fixKurirId = $kurir->id ?? $kurir->_id;

        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id) // FIX: Menggunakan _id MongoDB
            ->update([
                'weight' => (int) $request->weight,
                'price' => (int) $request->price,
                'total' => ((int) $request->weight) * ((int) $request->price),
                'kurir_id' => $fixKurirId,
                'kurir_name' => $kurir->name,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Data berhasil disimpan');
    }

    // ================= KURIR DASHBOARD =================
    public function kurir()
    {
        $semuaLaundry = DB::connection('mongodb')
            ->table('laundries')
            ->where('kurir_id', session('user_id'))
            ->orderBy('updated_at', 'desc')
            ->get();

        // Tugas aktif
        $laundries = $semuaLaundry->filter(function ($item) {

            $status = strtolower(trim($item->status ?? ''));

            return $status !== 'selesai';
        });

        // Riwayat selesai
        $riwayat = $semuaLaundry->filter(function ($item) {

            $status = strtolower(trim($item->status ?? ''));

            return $status === 'selesai';
        });

        return view('kurir.dashboard', compact(
            'laundries',
            'riwayat'
        ));
    }

    public function hapusRiwayatKurir($id)
    {
        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id)
            ->orWhere('id', $id)
            ->update([
                'hidden_by_kurir' => true,
            ]);

        return redirect('/kurir')
            ->with('success', 'Riwayat berhasil disembunyikan.');
    }

    // ================= UPDATE STATUS SELESAI (KURIR) =================
    public function selesaiAntar($id)
    {
        $laundry = DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id)
            ->orWhere('id', $id)
            ->first();

        if (! $laundry) {
            return redirect('/kurir')->with('error', 'Data laundry tidak ditemukan!');
        }

        $history = isset($laundry->history) ? (array) $laundry->history : [];
        $history['Selesai'] = now()->toDateTimeString();

        // Proses update data laundry ke MongoDB
        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id)
            ->orWhere('id', $id)
            ->update([
                'status' => 'Selesai',
                'history' => $history,
                'updated_by' => 'kurir', // Menandai bahwa kurir yang menyelesaikan
                'notif_admin' => 'Pesanan milik '.$laundry->customer_name.' telah selesai diantar oleh kurir.', // Notifikasi untuk Admin
                'updated_at' => now(),
            ]);

        return redirect('/kurir')
            ->with('success', 'Selamat! Tugas pengantaran pakaian telah selesai dilakukan.');
    }

    // ================= TRACKING =================
    // ================= TRACKING =================
    public function tracking(Request $r, $id)
    {
        // Pastikan lat dan lng dikonversi ke float murni agar Leaflet JS tidak error membaca string
        $latitude = floatval($r->lat);
        $longitude = floatval($r->lng);

        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id)
            ->orWhere('id', $id) // Menjaga kompabilitas struktur ID dokumen
            ->update([
                'tracking' => [
                    'lat' => $latitude,
                    'lng' => $longitude,
                ],
                'updated_at' => now(),
            ]);

        return response()->json(['ok' => true, 'saved_lat' => $latitude, 'saved_lng' => $longitude]);
    }

    // ================= MESSAGE (FIXED TYPO & TIME FORMAT) =================
    public function message(Request $request, $id)
    {
        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id)
            ->update([
                'message' => $request->message,
                'message_time' => now()->translatedFormat('H:i'), // Diubah ke format jam string (contoh: 14:20) agar terbaca di Blade
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Pesan berhasil dikirim');
    }

    // ================= SELESAI KURIR =================
    public function selesai($id)
    {
        DB::connection('mongodb')->table('laundries')
            ->where('_id', $id) // FIX: Menggunakan _id MongoDB
            ->update([
                'status' => 'Selesai',
                'notif_admin' => 'Pesanan telah selesai diantar',
                'updated_at' => now(),
            ]);

        $this->updateHistory($id, 'Selesai');

        return back()->with('success', 'Pesanan selesai');
    }

    // ================= PELANGGAN DASHBOARD (OPTIMIZED QUERY) =================
    public function pelanggan()
    {
        // Mengambil ID pelanggan dari session atau auth regular Laravel untuk akurasi tinggi
        $currentUserId = session('user_id') ?? auth()->id();
        $currentPhone = session('phone') ?? (auth()->user()->phone ?? null);

        $semuaLaundry = DB::connection('mongodb')
            ->table('laundries')
            ->where(function ($q) use ($currentUserId, $currentPhone) {
                if ($currentUserId) {
                    $q->where('user_id', $currentUserId);
                }
                if ($currentPhone) {
                    $q->orWhere('phone', $currentPhone);
                }
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // ================= STATUS LAUNDRY AKTIF =================
        // Semua yang BELUM selesai
        $laundries = $semuaLaundry->filter(function ($item) {

            $status = trim(strtolower($item->status ?? ''));

            return $status !== 'selesai';
        });

        // ================= RIWAYAT PESANAN =================
        // Semua yang SUDAH selesai
        $riwayat = $semuaLaundry->filter(function ($item) {

            $status = trim(strtolower($item->status ?? ''));

            return $status === 'selesai';
        });

        return view('pelanggan.dashboard', compact(
            'laundries',
            'riwayat'
        ));
    }

    public function hapusRiwayat($id)
    {
        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id)
            ->orWhere('id', $id)

            ->delete();

        return back()->with('success', 'Riwayat berhasil dihapus');

    }

    public function updateProfile(Request $r)
    {
        DB::connection('mongodb')->table('users')
            ->where('_id', session('user_id')) // FIX: Menggunakan _id MongoDB
            ->update([
                'name' => $r->name,
                'phone' => $r->phone,
                'address' => $r->address,
            ]);

        session([
            'name' => $r->name,
            'phone' => $r->phone,
            'address' => $r->address,
        ]);

        return back();
    }

    // ================= SIMPAN RATING KURIR =================
    public function simpanRating(Request $request, $id)
    {
        // 1. Validasi Input
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'catatan_kurir' => 'nullable|string|max:500',
        ]);

        try {
            // 2. Mencari data berdasarkan ID (Handling untuk format ObjectId MongoDB)
            $query = DB::connection('mongodb')->table('laundries');

            // Coba cari dengan ObjectId, jika gagal gunakan string biasa
            try {
                $query->where('_id', new ObjectId($id));
            } catch (\Exception $e) {
                $query->where('_id', $id)->orWhere('id', $id);
            }

            // 3. Update data rating
            $updated = $query->update([
                'kurir_rating' => (int) $request->rating,
                'kurir_feedback' => $request->catatan_kurir,
                'rating_at' => now()->toDateTimeString(),
            ]);

            // 4. Berikan feedback sukses ke user
            if ($updated) {
                return redirect()->back()->with('success', 'Terima kasih! Penilaian Anda telah dikirim ke admin.');
            } else {
                return redirect()->back()->with('error', 'Gagal menyimpan: Data pesanan tidak ditemukan.');
            }

        } catch (\Exception $e) {
            // Logging error jika perlu
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: '.$e->getMessage());
        }
    }

    // ================= DATA KURIR =================
    public function dataKurir()
    {
        $kurir = DB::connection('mongodb')
            ->table('users')
            ->where('role', 'kurir')
            ->get();

        return view('admin.kurir', compact('kurir'));
    }

    // ================= AKSI BARU: DETAIL KURIR =================
    public function showKurir($id)
    {
        $kurirData = DB::connection('mongodb')->table('users')->where('_id', $id)->first();

        if (! $kurirData) {
            return redirect()->back()->with('error', 'Data kurir tidak ditemukan.');
        }

        $kurir = DB::connection('mongodb')->table('users')->where('role', 'kurir')->get();

        return view('admin.kurir', compact('kurirData', 'kurir'));
    }

    // ================= AKSI BARU: EDIT KURIR =================
    public function editKurir($id)
    {
        $kurirData = DB::connection('mongodb')->table('users')->where('_id', $id)->first();

        if (! $kurirData) {
            return redirect()->back()->with('error', 'Data kurir tidak ditemukan.');
        }

        $kurir = DB::connection('mongodb')->table('users')->where('role', 'kurir')->get();

        return view('admin.kurir', compact('kurirData', 'kurir'));
    }

    // ================= AKSI BARU: HAPUS KURIR =================
    public function destroyKurir($id)
    {
        $kurirData = DB::connection('mongodb')->table('users')->where('_id', $id)->first();

        if ($kurirData) {
            DB::connection('mongodb')->table('users')->where('_id', $id)->delete();

            return redirect()->back()->with('success', 'Data kurir '.$kurirData->name.' berhasil dihapus secara permanen!');
        }

        return redirect()->back()->with('error', 'Gagal menghapus, data kurir tidak ditemukan.');
    }

    // ================= LAPORAN =================
    public function laporan()
    {
        // 1. Ambil semua laundry
        $laundries = DB::connection('mongodb')->table('laundries')->get();

        // 3. Gabungkan ulasan ke dalam setiap item laundry
        foreach ($laundries as $item) {
            // Cari ulasan yang memiliki laundry_id yang sama dengan _id laundry ini

            // Tambahkan properti 'ulasan' ke objek laundry
            $item->ulasan = $reviewData->ulasan ?? 'Belum ada ulasan';
        }

        return view('admin.laporan', compact('laundries'));
    }

    // ================= HISTORY UPDATE (FIXED FOR OBJECT) =================
    private function updateHistory($id, $status)
    {
        $data = DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id)
            ->first();

        $history = isset($data->history) ? (array) $data->history : [];

        $history[$status] = now()->toDateTimeString();

        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id)
            ->update([
                'history' => $history,
            ]);
    }

    // ================= BAYAR =================
    public function bayar(Request $r, $id)
    {
        $filePath = null;

        if ($r->hasFile('bukti')) {
            $file = $r->file('bukti');
            $filePath = $file->store('bukti', 'public');
        }

        DB::connection('mongodb')
            ->table('laundries')
            ->where('_id', $id) // FIX: Menggunakan _id MongoDB
            ->update([
                'payment_status' => 'Lunas',
                'status' => 'Pembayaran Diterima',
                'payment_proof' => $filePath,
                'paid_at' => now(),
                'updated_at' => now(),
            ]);

        $this->updateHistory($id, 'Pembayaran Diterima');

        return back()->with('success', 'Pembayaran berhasil!');
    }
}
