@extends('layouts.kurirapp')
@section('title', 'Dashboard Kurir')
@section('subtitle', 'Kelola pengiriman pakaian pelanggan secara realtime')

@section('content')
    <div class="row g-4">

        {{-- HERO GREETING --}}
        <div class="col-12">
            <div class="hero p-4 shadow-sm d-flex align-items-center justify-content-between"
                style="
            background: linear-gradient(135deg, #005bea, #3f8cff);
            border-radius: 20px;
            color: white;
        ">
                <div>
                    <h4 class="fw-bold mb-1">
                        Semangat Kerja, {{ session('name') }}!
                    </h4>
                    <p class="mb-0 text-white-50 small">
                        Selalu perbarui koordinat GPS Anda saat mengantarkan pakaian.
                    </p>
                </div>
                <div class="d-none d-md-block fs-1 opacity-50">
                    <i class="bi bi-truck"></i>
                </div>
            </div>
        </div>

        {{-- STATS PANELS --}}
        <div class="col-12 mt-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="row align-items-center">
                    <div class="col-md-6 border-end">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3 me-3">
                                <i class="bi bi-star-fill fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted">Rating Anda Hari Ini</small>
                                <h6 class="fw-bold mb-0">4.9 / 5.0 (Bintang)</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-md-center">
                            <div class="bg-success bg-opacity-10 text-success p-3 rounded-3 me-3">
                                <i class="bi bi-check-all fs-4"></i>
                            </div>
                            <div>
                                <small class="text-muted">Total Antaran Selesai</small>
                                <h6 class="fw-bold mb-0">{{ $riwayat->count() }} Paket</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3 d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted d-block text-uppercase fw-semibold tracking-wider">Satelit GPS</small>
                    <h3 class="fw-bold mb-0 mt-1 text-success small">Sistem Siap</h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle fs-4">
                    <i class="bi bi-geo-alt"></i>
                </div>
            </div>
        </div>


        <div class="col-md-6">
            <div class="card p-3 d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted d-block text-uppercase fw-semibold tracking-wider">Status Kurir</small>
                    <h3 class="fw-bold mb-0 mt-1 text-info small">Siap Mengantar</h3>
                </div>
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle fs-4">
                    <i class="bi bi-bicycle"></i>
                </div>
            </div>
        </div>


        <div class="col-12">
            {{-- Header Section --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-list-task me-2 text-primary"></i>Daftar Tugas Pengantaran
                </h5>
            </div>
            <div class="row g-4">
                @forelse ($laundries as $l)
                    @php $fixId = $l->_id ?? ($l->id ?? ''); @endphp
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100 rounded-4 p-4 border-start border-5 border-primary">
                            {{-- Tanggapan Admin Alert --}}
                            @if (!empty($l->pesan_dari_admin))
                                <div class="alert alert-success border-0 rounded-3 p-3 mb-4 bg-success-subtle text-success">
                                    <div class="d-flex">
                                        <i class="bi bi-shield-check fs-5 me-3"></i>
                                        <div>
                                            <small class="fw-bold d-block text-uppercase"
                                                style="font-size: 0.7rem;">Tanggapan Admin:</small>
                                            <p class="mb-0 small fw-medium">"{{ $l->pesan_dari_admin }}"</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            {{-- Customer Info --}}
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">{{ $l->customer_name }}</h5>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3">
                                        {{ $l->service_type }}
                                    </span>
                                </div>
                                <span class="badge bg-primary text-white rounded-pill px-3 py-2">
                                    <i class="bi bi-truck me-1"></i> {{ $l->status ?? 'Dalam Perjalanan' }}
                                </span>
                            </div>
                            <div class="text-secondary small mb-4">
                                <div class="mb-2"><i
                                        class="bi bi-telephone-fill me-2 text-primary"></i>{{ $l->phone }}</div>
                                <div class="d-flex"><i class="bi bi-geo-alt-fill me-2 text-primary"></i>
                                    <span>{{ $l->address ?? '-' }}</span>
                                </div>
                            </div>
                            {{-- Action Area --}}
                            <div class="mt-auto">
                                <form method="POST" action="/laundries/{{ $fixId }}/message" class="mb-3">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text" name="message" class="form-control rounded-start-pill ps-3"
                                            placeholder="Pesan singkat untuk pelanggan...">
                                        <button class="btn btn-primary rounded-end-pill px-3" type="submit">
                                            <i class="bi bi-send-fill"></i>
                                        </button>
                                    </div>
                                </form>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <button id="btn-gps-{{ $fixId }}"
                                            onclick="kirimLokasi('{{ $fixId }}')"
                                            class="btn btn-outline-secondary w-100 rounded-pill">
                                            <i class="bi bi-compass me-1"></i> Update GPS
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <form method="POST" action="/laundries/{{ $fixId }}/selesai">
                                            @csrf
                                            <button class="btn btn-success w-100 rounded-pill text-white" type="submit">
                                                <i class="bi bi-check2-circle me-1"></i> Selesai
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- <div class="col-12 text-center py-5">
                        <div class="card border-0 shadow-sm rounded-4 p-5 bg-white">
                            <div class="mb-4">
                                <img src="https://cdn-icons-png.flaticon.com/512/3475/3475143.png" alt="No Order"
                                    style="width: 120px; opacity: 0.8;">
                            </div>
                            <h4 class="fw-bold text-dark">Waktunya Santai!</h4>
                            <p class="text-muted">Saat ini tidak ada pesanan baru yang perlu diantar. Tetap standby untuk
                                order berikutnya.</p>
                            <div class="mt-3">
                                <span class="badge bg-light text-secondary border rounded-pill px-3 py-2">
                                    <i class="bi bi-clock"></i> Status: Standby
                                </span>
                            </div>
                        </div>
                    </div> --}}
                    <div class="card p-5 mt-4 border-0 shadow-sm" style="border-radius: 24px;">
                        <div class="text-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" width="120"
                                class="mb-4">
                            <h4 class="fw-bold">Waktunya Santai!</h4>
                            <p class="text-muted">Saat ini tidak ada pesanan baru. Tetap standby untuk order berikutnya.</p>

                            {{-- Status Badge yang lebih cantik --}}
                            <div class="mt-3">
                                <span class="badge rounded-pill bg-primary px-3 py-2">
                                    <i class="bi bi-clock-fill me-1"></i> Status: Standby
                                </span>
                            </div>
                        </div>
                    </div>
                @endforelse
                <div class="mt-5 text-center">
                    <button class="btn btn-outline-primary border-2 rounded-pill px-4 py-2 shadow-sm" type="button"
                        data-bs-toggle="collapse" data-bs-target="#riwayatKurir"
                        style="font-size: 0.9rem; letter-spacing: 0.5px;">

                        <i class="bi bi-list-ul me-2"></i>
                        Riwayat Pengantaran
                    </button>
                </div>

                {{-- Section Riwayat (Collapse) --}}
                <div class="collapse mt-4" id="riwayatKurir">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden"
                        style="background-color: #1e293b !important;">
                        {{-- Header --}}
                        <div class="card-header border-0 py-3" style="background-color: #334155 !important;">
                            <h5 class="fw-bold mb-0 text-white">
                                <i class="bi bi-clock-history me-2"></i>
                                Riwayat Pengantaran Selesai
                                <span class="badge bg-primary ms-2">{{ $riwayat->count() }}</span>
                            </h5>
                        </div>

                        {{-- Body --}}
                        <div class="card-body p-4">
                            <div class="row g-4">
                                @forelse ($riwayat as $r)
                                    <div class="col-lg-6">
                                        <div class="card h-100 border-0 p-3"
                                            style="background-color: #0f172a !important; border-radius: 16px !important;">
                                            {{-- Header Kartu --}}
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div>
                                                    <h5 class="fw-bold text-white mb-1">{{ $r->customer_name }}</h5>
                                                    <small class="text-muted d-block"><i
                                                            class="bi bi-geo-alt-fill me-1"></i>{{ $r->address ?? '-' }}</small>
                                                    <small class="text-muted d-block mt-1"><i
                                                            class="bi bi-calendar-check me-1"></i>{{ isset($r->updated_at) ? \Carbon\Carbon::parse($r->updated_at)->format('d M Y H:i') : '-' }}</small>
                                                </div>
                                                <span class="badge bg-success px-3 py-2 rounded-pill">Selesai</span>
                                            </div>

                                            <hr style="border-color: rgba(255,255,255,0.1) !important;">

                                            {{-- Statistik Singkat --}}
                                            <div class="row text-center mb-3">
                                                <div class="col-4"><small class="text-muted d-block">Berat</small><strong
                                                        class="text-white">{{ $r->weight ?? 0 }} Kg</strong></div>
                                                <div class="col-4"><small
                                                        class="text-muted d-block">Layanan</small><strong
                                                        class="text-white">{{ $r->service_type ?? '-' }}</strong></div>
                                                <div class="col-4"><small
                                                        class="text-muted d-block">Status</small><strong
                                                        class="text-success">Selesai</strong></div>
                                            </div>

                                            {{-- Rating --}}
                                            <div class="mt-auto p-3 rounded-3"
                                                style="background-color: #1e293b !important;">
                                                <div class="fw-bold text-warning mb-2"><i
                                                        class="bi bi-star-fill me-1"></i> Rating Pelanggan</div>

                                                @if (isset($r->kurir_rating) && $r->kurir_rating > 0)
                                                    <div class="text-white">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <i
                                                                class="bi bi-star{{ $i <= $r->kurir_rating ? '-fill text-warning' : ' text-secondary' }}"></i>
                                                        @endfor
                                                        <span class="ms-2 fw-bold">{{ $r->kurir_rating }}/5</span>
                                                    </div>
                                                    @if (!empty($r->kurir_feedback))
                                                        <div class="mt-2 text-muted fst-italic">"{{ $r->kurir_feedback }}"
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="d-flex align-items-center text-muted">
                                                        <i class="bi bi-star me-2"></i>
                                                        <small>Belum ada rating dari pelanggan</small>
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Hapus --}}
                                            <div class="pt-3 text-end">
                                                <form action="{{ route('kurir.riwayat.hapus', $r->_id ?? $r->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus riwayat {{ $r->customer_name }}?')">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-outline-danger btn-sm rounded-pill">
                                                        <i class="bi bi-trash me-1"></i> Hapus Riwayat
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted py-5">
                                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                        Belum ada riwayat pengantaran selesai.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> {{-- Akhir ROW G-4 UTAMA --}}

@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Objek untuk menyimpan interval tracker otomatis berdasarkan ID Laundry
        const activeTrackers = {};
        document.addEventListener("DOMContentLoaded", function() {
            // Otomatis daftarkan pelacakan untuk semua laundry yang sedang diantar saat halaman dibuka
            @foreach ($laundries as $l)
                @php
                    $fixId = $l->_id ?? ($l->id ?? '');
                    $status = strtolower($l->status ?? 'diantar');
                @endphp

                // Hanya aktifkan tracking otomatis jika statusnya berisi kata 'antar' (cth: Diantar, Sedang Diantar)
                @if (str_contains($status, 'antar'))
                    mulaiTrackingOtomatis('{{ $fixId }}');
                @endif
            @endforeach
        });

        // ================= STRATEGI 1: LIVE BACKGROUND WATCHPOSITION =================
        function mulaiTrackingOtomatis(id) {
            const btn = document.getElementById(`btn-gps-${id}`);

            if (!navigator.geolocation) {
                if (btn) btn.innerHTML = `<i class="bi bi-exclamation-triangle-fill"></i> GPS Tidak Didukung`;
                return;
            }

            // Beri visual tanda ke kurir bahwa Live Tracking Aktif
            if (btn) {
                btn.className = "btn btn-success w-100 disabled animate-pulse";
                btn.innerHTML = `<span class="spinner-grow spinner-grow-sm me-1" role="status"></span> Live Tracking Aktif`;
            }

            // Hapus tracking lama jika ada untuk mencegah tabrakan interval/watch
            if (activeTrackers[id]) {
                navigator.geolocation.clearWatch(activeTrackers[id]);
            }

            // Gunakan watchPosition untuk mengunci hardware GPS HP secara realtime
            activeTrackers[id] = navigator.geolocation.watchPosition(
                function(pos) {
                    // Berhasil dapat koordinat, langsung kirim ke Laravel via AJAX
                    fetch(`/laundries/${id}/tracking`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                lat: pos.coords.latitude,
                                lng: pos.coords.longitude
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            console.log(`[Live GPS Sukses] ID ${id}:`, pos.coords.latitude, pos.coords.longitude);
                            // Jika sempat memerah karena gps lemah, kembalikan menjadi hijau live
                            if (btn && btn.classList.contains('btn-danger')) {
                                btn.className = "btn btn-success w-100 disabled animate-pulse";
                                btn.innerHTML =
                                    `<span class="spinner-grow spinner-grow-sm me-1" role="status"></span> Live Tracking Aktif`;
                            }
                        })
                        .catch(err => console.error("Gagal sinkronisasi ke server:", err));
                },
                function(error) {
                    console.warn(`[GPS Warning Code ${error.code}]: ${error.message}`);

                    // Code 3 adalah Timeout Expired. Kita biarkan hijau karena watchPosition akan mencoba lagi di latar belakang.
                    if (error.code !== 3 && btn) {
                        btn.className = "btn btn-danger w-100";
                        btn.innerHTML = `<i class="bi bi-geo-alt-fill"></i> GPS Lemah/Mati (Cek HP)`;
                    }
                }, {
                    enableHighAccuracy: true,
                    timeout: 27000,
                    maximumAge: 10000
                }
            );
        }

        // ================= STRATEGI 2: FALLBACK KLIK MANUAL =================
        function kirimLokasi(id) {
            console.log("Memicu ulang pelacakan live untuk ID:", id);
            mulaiTrackingOtomatis(id);
        }
    </script>
    </script>

    <style>
        /* Efek animasi berkedip pada tombol kurir menandakan GPS sedang memancar realtime */
        @keyframes pulse {
            0% {
                opacity: 1;
            }

            50% {
                opacity: 0.75;
            }

            100% {
                opacity: 1;
            }
        }

        .animate-pulse {
            animation: pulse 2s infinite;
        }
    </style>
@endsection
