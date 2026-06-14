@extends('layouts.app')

@section('title', 'Data Kurir')
@section('subtitle', 'Kelola Kurir Laundry')

@php
    // 1. Ambil data notifikasi
    $notifKurir = \DB::connection('mongodb')
        ->table('laundries')
        ->whereNotNull('notif_admin')
        ->orderBy('updated_at', 'desc')
        ->get();

    // 2. AMBIL DATA LAUNDRIES (Fix untuk Error Undefined variable $laundries)
    $laundries = \DB::connection('mongodb')->table('laundries')->orderBy('updated_at', 'desc')->get();
@endphp

@section('content')
    
    <div class="alert border-0 shadow-sm p-4 mb-4"
        style="background: linear-gradient(135deg, #f8f9fa, #e9ecef); border-left: 5px solid #0d6efd;">
        <div class="d-flex align-items-center">
            <div class="me-3 fs-2"><i class="bi bi-graph-up-arrow text-primary"></i></div>
            <div>
                <h5 class="fw-bold mb-1">Optimasi Manajemen Kurir</h5>
                <p class="text-muted mb-0 small">
                    Data kurir mencakup performa pengantaran, rating kepuasan pelanggan, dan status aktif. Pastikan untuk
                    selalu memantau
                    <strong>ulasan pelanggan</strong> sebagai bahan evaluasi kualitas layanan pengantaran harian.
                    Data yang valid membantu menjaga ritme operasional laundry tetap efisien.
                </p>
            </div>
        </div>
    </div>

    

    {{-- ================= LIVE PREVIEW 1: FORM EDIT DATA KURIR (OTOMATIS MUNCUL JIKA KLIK EDIT) ================= --}}
    @if (request()->is('admin/kurir/edit/*') && isset($kurirData))
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4 border-start border-warning border-4">
            <div
                class="card-header bg-white py-3 border-bottom border-light d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning p-2 rounded-circle me-3 d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px;">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Ubah Data Kurir: {{ $kurirData->name }}</h6>
                        <small class="text-muted small">Perbarui data informasi akun kurir aktif Anda</small>
                    </div>
                </div>
                <a href="{{ url('/admin/kurir') }}" class="btn btn-sm btn-secondary rounded-pill px-3">
                    <i class="bi bi-x-circle me-1"></i> Batal
                </a>
            </div>
            <div class="card-body bg-white p-4">
                {{-- Sesuaikan action form ini dengan route update proses di sistem Anda --}}
                <form
                    action="{{ url('/admin/kurir/update-proses/' . (isset($kurirData->_id) ? (string) $kurirData->_id : $kurirData->id ?? '')) }}"
                    method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary small">Nama Kurir</label>
                            <input type="text" name="name" class="form-control rounded-3"
                                value="{{ $kurirData->name ?? '' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary small">Email</label>
                            <input type="email" name="email" class="form-control rounded-3"
                                value="{{ $kurirData->email ?? '' }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary small">No. HP / WhatsApp</label>
                            <input type="text" name="phone" class="form-control rounded-3"
                                value="{{ $kurirData->phone ?? '' }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-secondary small">Alamat Tinggal</label>
                            <textarea name="address" class="form-control rounded-3" rows="2">{{ $kurirData->address ?? '' }}</textarea>
                        </div>
                        <div class="col-12 text-end mt-3">
                            <button type="submit" class="btn btn-warning px-4 text-white rounded-pill fw-bold btn-sm">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ================= LIVE PREVIEW 2: DETAIL DATA KURIR (OTOMATIS MUNCUL JIKA KLIK DETAIL) ================= --}}
    @if (request()->is('admin/kurir/detail/*') && isset($kurirData))
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4 border-start border-info border-4">
            <div
                class="card-header bg-white py-3 border-bottom border-light d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-info bg-opacity-10 text-info p-2 rounded-circle me-3 d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px;">
                        <i class="bi bi-info-circle-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Detail Profil Kurir</h6>
                        <small class="text-muted small">Informasi lengkap data rekam kurir terpilih</small>
                    </div>
                </div>
                <a href="{{ url('/admin/kurir') }}" class="btn btn-sm btn-secondary rounded-pill px-3">
                    <i class="bi bi-x-circle me-1"></i> Tutup Detail
                </a>
            </div>
            <div class="card-body bg-white p-4">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center mb-3 mb-md-0">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm"
                            style="width: 80px; height: 80px;">
                            <i class="bi bi-person-badge fa-2x text-info fs-1"></i>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="row g-3">
                            <div class="col-sm-4">
                                <strong class="text-secondary small d-block mb-1">Nama Lengkap</strong>
                                <span class="fw-bold text-dark">{{ $kurirData->name ?? '-' }}</span>
                            </div>
                            <div class="col-sm-4">
                                <strong class="text-secondary small d-block mb-1">Email Aktif</strong>
                                <span class="text-dark">{{ $kurirData->email ?? '-' }}</span>
                            </div>
                            <div class="col-sm-4">
                                <strong class="text-secondary small d-block mb-1">No. Handphone</strong>
                                <span class="text-dark">{{ $kurirData->phone ?? '-' }}</span>
                            </div>
                            <div class="col-sm-4">
                                <strong class="text-secondary small d-block mb-1">Status Sistem</strong>
                                <span
                                    class="badge bg-success bg-opacity-10 text-success text-capitalize border border-success border-opacity-10">Kurir
                                    Aktif</span>
                            </div>
                            <div class="col-sm-8">
                                <strong class="text-secondary small d-block mb-1">Alamat Tinggal</strong>
                                <span class="text-muted small">{{ $kurirData->address ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    

    {{-- ================= KOTAK NOTIFIKASI KURIR & AKSI BALASAN ================= --}}
    @if ($notifKurir->count() > 0)
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
            <div
                class="card-header bg-white py-3 border-bottom border-light d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning p-2 rounded-circle me-3 d-flex align-items-center justify-content-center"
                        style="width: 40px; height: 40px;">
                        <i class="bi bi-bell-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Pemberitahuan Tugas Selesai</h6>
                        <small class="text-muted small">Konfirmasi pengantaran masuk dari kurir</small>
                    </div>
                </div>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 small fw-semibold">
                    {{ $notifKurir->count() }} Perlu Respon
                </span>
            </div>

            <div class="list-group list-group-flush">
                @foreach ($notifKurir as $n)
                    @php
                        $laundryId = isset($n->_id) ? (string) $n->_id : $n->id ?? '';
                    @endphp
                    <div
                        class="list-group-item p-3 border-bottom border-light d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-start gap-2">
                            <span
                                class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2 py-1 small mt-1">
                                Selesai
                            </span>
                            <div>
                                <span class="text-secondary fw-medium d-block small">{{ $n->notif_admin }}</span>
                                <small class="text-muted style-clock" style="font-size: 11px;">
                                    <i
                                        class="bi bi-clock me-1"></i>{{ isset($n->updated_at) ? \Carbon\Carbon::parse($n->updated_at)->diffForHumans() : 'Baru saja' }}
                                </small>
                            </div>
                        </div>

                        {{-- Tombol Aksi Notifikasi Laundry --}}
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button"
                                class="btn btn-outline-primary btn-sm px-3 rounded-pill d-flex align-items-center gap-1"
                                onclick="bukaModalPilihanBalas('{{ $laundryId }}')">
                                <i class="bi bi-reply-fill"></i> Kirim Pesan Balik
                            </button>

                            <form action="{{ url('/admin/laundry/hapus-notif/' . $laundryId) }}" method="POST"
                                onsubmit="return confirm('Hapus notifikasi ini dari daftar?')">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-2">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif


    {{-- ================= DAFTAR UTAMA DATA KURIR ================= --}}
    <div class="card p-4 shadow-sm bg-white rounded-3 mb-5 border-0">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">Daftar Kurir</h5>
            <span class="badge bg-primary px-3 py-2 rounded-pill">
                {{ is_countable($kurir) ? count($kurir) : 0 }} Kurir Terdaftar
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kurir</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kurir as $i => $k)
                        @php
                            $kurirId = isset($k->_id) ? (string) $k->_id : $k->id ?? '';

                            // Mengambil rata-rata rating
                            $stats = \DB::connection('mongodb')
                                ->table('laundries')
                                ->where('kurir_id', $kurirId)
                                ->whereNotNull('kurir_rating');

                            $avgRating = $stats->avg('kurir_rating');
                            $countRating = $stats->count();
                        @endphp

                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width:40px;height:40px; flex-shrink: 0;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-nowrap">{{ $k->name }}</div>
                                        <small class="text-muted">Kurir Aktif</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $k->email }}</td>
                            <td class="text-nowrap">{{ $k->phone ?? '-' }}</td>
                            <td>
                                <div class="text-muted small"
                                    style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                    title="{{ $k->address ?? '-' }}">
                                    {{ $k->address ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <span
                                    class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-3 py-2">
                                    ✔️ Aktif
                                </span>
                            </td>

                            {{-- KOLOM RATING --}}
                            <td>
                                @if (isset($avgRating) && $avgRating > 0)
                                    <div class="text-warning fw-bold small">
                                        <i class="bi bi-star-fill"></i> {{ number_format($avgRating, 1) }}
                                    </div>
                                    <div class="text-muted" style="font-size: 10px;">{{ $countRating ?? 0 }} ulasan</div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>

                            <td>
                                {{-- 3 KOMPONEN AKSI DATA KURIR --}}
                                <div class="d-flex gap-2">
                                    <a href="{{ url('/admin/kurir/detail/' . $kurirId) }}"
                                        class="btn btn-info btn-sm text-white rounded-3">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ url('/admin/kurir/edit/' . $kurirId) }}"
                                        class="btn btn-warning btn-sm text-white rounded-3">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ url('/admin/kurir/hapus/' . $kurirId) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data kurir {{ $k->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm rounded-3">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                🚫 Belum ada data kurir
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    {{-- ================= MODAL JENDELA PILIHAN BALAS PESAN ================= --}}
    <div id="modalBalasPesanManual"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 9999; overflow-x: hidden; overflow-y: auto; background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered modal-md" style="margin: 1.75rem auto; max-width: 500px;">
            <div class="modal-content border-0 shadow-lg rounded-3 bg-white"
                style="position: relative; display: flex; flex-direction: column; width: 100%; pointer-events: auto; background-clip: padding-box;">

                <div class="modal-header bg-primary text-white py-3 d-flex align-items-center justify-content-between px-4"
                    style="border-top-left-radius: calc(0.3rem - 1px); border-top-right-radius: calc(0.3rem - 1px);">
                    <h6 class="modal-title fw-bold mb-0"><i class="bi bi-chat-dots-fill me-2"></i>Kirim Pesan Balasan Ke
                        Kurir</h6>
                    <button type="button" class="btn-close btn-close-white shadow-none"
                        onclick="tutupModalPilihanBalas()"
                        style="background-color: transparent; border: 0; font-size: 20px; color: white; line-height: 1;">&times;</button>
                </div>

                <form action="{{ url('/admin/laundry/kirim-pesan-balik') }}" method="POST">
                    @csrf
                    <input type="hidden" name="laundry_id" id="modal_laundry_id_manual">

                    <div class="modal-body p-4" style="max-height: 380px; overflow-y: auto;">
                        <p class="text-muted small mb-3">Pilih salah satu template pesan terima kasih di bawah ini untuk
                            dikirimkan kembali ke aplikasi kurir:</p>

                        <div class="d-flex flex-column gap-2">
                            <label class="form-check p-3 border rounded-3 custom-radio-box" for="p1">
                                <input class="form-check-input me-2" type="radio" name="pesan_balasan" id="p1"
                                    value="Terima kasih banyak atas kerja kerasnya hari ini! Pengantaran sukses diproses. 👍"
                                    checked>
                                <span class="fw-medium small text-dark">👍 "Terima kasih banyak atas kerja kerasnya hari
                                    ini! Pengantaran sukses diproses."</span>
                            </label>

                            <label class="form-check p-3 border rounded-3 custom-radio-box" for="p2">
                                <input class="form-check-input me-2" type="radio" name="pesan_balasan" id="p2"
                                    value="Mantap! Terima kasih sudah mengantarkan pakaian konsumen dengan selamat dan tepat waktu. 🚀">
                                <span class="fw-medium small text-dark">🚀 "Mantap! Terima kasih sudah mengantarkan pakaian
                                    konsumen dengan selamat dan tepat waktu."</span>
                            </label>

                            <label class="form-check p-3 border rounded-3 custom-radio-box" for="p3">
                                <input class="form-check-input me-2" type="radio" name="pesan_balasan" id="p3"
                                    value="Kerja bagus! Notifikasi selesai telah admin konfirmasi. Silakan ambil istirahat sejenak. ☕">
                                <span class="fw-medium small text-dark">☕ "Kerja bagus! Notifikasi selesai telah admin
                                    konfirmasi. Silakan ambil istirahat sejenak."</span>
                            </label>

                            <label class="form-check p-3 border rounded-3 custom-radio-box" for="p4">
                                <input class="form-check-input me-2" type="radio" name="pesan_balasan" id="p4"
                                    value="Terima kasih, kurir! Tugas selesai 100%. Silakan kembali ke outlet untuk mengambil orderan berikutnya. 🏢">
                                <span class="fw-medium small text-dark">🏢 "Terima kasih, kurir! Tugas selesai 100%.
                                    Silakan kembali ke outlet untuk mengambil orderan berikutnya."</span>
                            </label>

                            <label class="form-check p-3 border rounded-3 custom-radio-box" for="p5">
                                <input class="form-check-input me-2" type="radio" name="pesan_balasan" id="p5"
                                    value="Luar biasa cepat perilisan tugasnya. Terima kasih banyak, tetap utamakan keselamatan di jalan! 🏍️">
                                <span class="fw-medium small text-dark">🏍️ "Luar biasa cepat perilisan tugasnya. Terima
                                    kasih banyak, tetap utamakan keselamatan di jalan!"</span>
                            </label>
                        </div>
                    </div>

                    <div class="modal-footer bg-light py-3 px-4 d-flex justify-content-between border-top">
                        <button type="button" class="btn btn-sm btn-light text-secondary border fw-semibold"
                            onclick="tutupModalPilihanBalas()">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 rounded-pill fw-bold">
                            <i class="bi bi-send-fill me-1"></i> Kirim ke Kurir
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- KARTU ULASAN PELANGGAN TERBARU --}}
    <div class="card border-0 shadow-sm rounded-3 p-4 mt-4">
        <h5 class="fw-bold text-dark mb-3">Ulasan Kurir Terbaru</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-muted small">
                        <th>Pelanggan</th>
                        <th>Kurir</th>
                        <th>Rating</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laundries->whereNotNull('kurir_rating')->take(5) as $l)
                        <tr>
                            <td class="fw-semibold small">{{ $l->customer_name }}</td>
                            <td class="small">{{ $l->kurir_name ?? '-' }}</td>
                            <td>
                                <div class="text-warning">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star-{{ $i <= $l->kurir_rating ? 'fill' : 'style' }}"></i>
                                    @endfor
                                </div>
                            </td>
                            <td class="text-muted small italic">"{{ $l->kurir_feedback ?? '-' }}"</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function bukaModalPilihanBalas(id) {
            document.getElementById('modal_laundry_id_manual').value = id;
            document.getElementById('modalBalasPesanManual').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function tutupModalPilihanBalas() {
            document.getElementById('modalBalasPesanManual').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    </script>

    <style>
        .custom-radio-box {
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            margin-bottom: 0px !important;
            padding-left: 40px !important;
            position: relative;
            display: block;
            background-color: #ffffff;
        }

        .custom-radio-box:hover {
            background-color: rgba(0, 91, 234, 0.04) !important;
            border-color: #005bea !important;
        }

        .custom-radio-box input[type="radio"] {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            margin-top: 0;
        }

        .custom-radio-box input[type="radio"]:checked {
            border-color: #005bea;
            background-color: #005bea;
        }
    </style>

@endsection
