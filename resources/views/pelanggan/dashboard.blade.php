@extends('layouts.pelangganapp')
@section('title', 'Dashboard Pelanggan')

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        /* HERO BANNER MODERNISED */
        .hero-banner {
            background: linear-gradient(135deg, #005bea 0%, #3f8cff 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 91, 234, 0.15);
        }

        /* TIMELINE TRACK SLIDER */
        .progress-timeline {
            display: flex;
            align-items: center;
            overflow-x: auto;
            padding: 24px 12px;
            gap: 8px;
            scrollbar-width: thin;
            -webkit-overflow-scrolling: touch;
            /* Smooth scroll iOS */
        }

        .progress-step {
            min-width: 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            flex-shrink: 0;
        }

        .progress-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #f1f3f7;
            color: #98a6ad;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            z-index: 2;
            border: 3px solid #fff;
        }

        .progress-icon.active {
            background: #22c55e;
            color: white;
            box-shadow: 0 0 15px rgba(34, 197, 94, 0.4);
            transform: scale(1.05);
        }

        .progress-line {
            height: 4px;
            background: #e2e8f0;
            min-width: 50px;
            flex-grow: 1;
            flex-shrink: 0;
            border-radius: 2px;
            margin-bottom: 28px;
            /* Menjaga garis tetap center searah icon */
        }

        .progress-line.active {
            background: #22c55e;
        }

        /* MAP BLOCK */
        .map {
            height: 380px;
            width: 100%;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        /* CUSTOM UTILITIES FOR RESPONSIVENESS */
        @media (min-width: 576px) {
            .border-start-sm {
                border-left: 1px solid #dee2e6 !important;
            }
        }

        /* CSS EFEK BINTANG FORM ULASAN */
        .rating-stars input:checked~label,
        .rating-stars label:hover,
        .rating-stars label:hover~label {
            color: #ffc107 !important;
            font-family: "Bootstrap-Icons" !important;
        }

        .rating-stars input:checked~label::before,
        .rating-stars label:hover::before,
        .rating-stars label:hover~label::before {
            content: "\f586";
            /* Mengubah bintang kosong jadi bintang isi full */
        }

        .pointer {
            cursor: pointer;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .pointer:hover {
            transform: scale(1.2);
        }
    </style>
@endsection

@section('content')
    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="hero-banner mb-4 d-flex align-items-center justify-content-between">
        <div>
            <h3 class="fw-bold mb-1">Cucian Bersih & Cepat 🚀</h3>
            <p class="mb-0 text-white-50">Pantau proses pengerjaan dan pergerakan kurir secara realtime di sini.</p>
        </div>
        <div class="fs-1 opacity-25 d-none d-md-block"><i class="bi bi-activity"></i></div>
    </div>
    <div class="container-fluid">
        <div class="row">

        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card-modern">
                    <h5>Tips Perawatan Pakaian</h5>
                    <p>Mencuci pakaian dengan benar dapat memperpanjang usia bahan baju Anda. Berikut adalah beberapa
                        tips...</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-modern">
                    <h5>Informasi Penting</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success me-2"></i> Gratis antar jemput</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i> Proses 1x24 jam</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <h5 class="fw-bold mb-4 text-dark">
        <i class="bi bi-clock-history me-2 text-primary"></i>Status Laundry Aktif
    </h5>
    @forelse ($laundries as $l)
        @php
            $fixId = $l->_id ?? ($l->id ?? '');
            $steps = [
                ['icon' => '📦', 'title' => 'Laundry Diterima'],
                ['icon' => '⚖️', 'title' => 'Ditimbang'],
                ['icon' => '💳', 'title' => 'Pembayaran Diterima'],
                ['icon' => '🧺', 'title' => 'Sedang Dicuci'],
                ['icon' => '☀️', 'title' => 'Sedang Dikeringkan'],
                ['icon' => '👔', 'title' => 'Sedang Disetrika'],
                ['icon' => '✔️', 'title' => 'Quality Control'],
                ['icon' => '📦', 'title' => 'Packing'],
                ['icon' => '🚚', 'title' => 'Diantar'],
                ['icon' => '🏁', 'title' => 'Selesai'],
            ];

            $currentStatus = $l->status ?? 'Laundry Diterima';
            $currentIndex = collect($steps)->search(function ($item) use ($currentStatus) {
                return trim(strtolower($item['title'])) == trim(strtolower($currentStatus));
            });
            $currentIndex = $currentIndex === false ? 0 : $currentIndex;
        @endphp

        <div class="card card-body border-0 shadow-sm rounded-4 mb-4 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-4 gap-2">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">{{ $l->customer_name }}</h5>
                    <span class="text-muted small"><i class="bi bi-tag me-1"></i>Layanan: <span
                            class="fw-semibold text-dark">{{ $l->service_type }}</span></span>
                </div>

                <div class="d-flex gap-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-3 fw-semibold">
                        <i class="bi bi-hourglass-split me-1"></i>{{ $currentStatus }}
                    </span>
                    <span
                        class="badge bg-{{ ($l->payment_status ?? '') == 'Lunas' ? 'success' : 'danger' }} px-3 py-2 rounded-3 fw-semibold">
                        <i
                            class="bi {{ ($l->payment_status ?? '') == 'Lunas' ? 'bi-check-circle' : 'bi-x-circle' }} me-1"></i>
                        {{ ($l->payment_status ?? '') == 'Lunas' ? 'Lunas' : 'Belum Bayar' }}
                    </span>
                </div>
            </div>

            @if (($l->payment_status ?? '') != 'Lunas')
                <div
                    class="alert alert-light border border-warning-subtle bg-warning-start bg-opacity-10 p-3 rounded-4 mb-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-wallet2 me-2 text-warning"></i>Selesaikan Pembayaran
                        Anda</h6>
                    <form method="POST" action="/laundries/{{ $l->id }}/bayar" enctype="multipart/form-data">
                        @csrf
                        <div class="input-group">
                            <input type="file" name="bukti" class="form-control" required>
                            <button class="btn btn-dark px-4" type="submit"><i class="bi bi-upload me-1"></i>Kirim
                                Bukti</button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="row g-3 bg-light rounded-4 p-3 mb-4 mx-0 text-center text-sm-start">
                <div class="col-sm-4">
                    <span class="text-muted small d-block">⚖️ Berat Cucian</span>
                    <strong class="fs-5 text-dark">{{ $l->weight ?? 0 }} Kg</strong>
                </div>
                <div class="col-sm-4 border-start-sm">
                    <span class="text-muted small d-block">💰 Total Biaya</span>
                    <strong class="fs-5 text-primary">Rp {{ number_format($l->total ?? 0) }}</strong>
                </div>
                <div class="col-sm-4 border-start-sm">
                    <span class="text-muted small d-block">🚚 Kurir Pengantar</span>
                    <strong class="fs-5 text-dark">{{ $l->kurir_name ?? '-' }}</strong>
                </div>
            </div>

            @if (!empty($l->message))
                <div class="alert alert-warning border-0 shadow-sm p-3 rounded-4 mb-4 bg-warning bg-opacity-10 text-dark">
                    <div class="fw-bold text-warning-emphasis mb-1"><i class="bi bi-chat-square-text-fill me-2"></i>Pesan
                        Terakhir Dari Kurir:</div>
                    <p class="mb-1 small">"{{ $l->message }}"</p>
                    <span class="text-muted d-block text-end" style="font-size:11px;"><i
                            class="bi bi-clock me-1"></i>{{ $l->message_time ?? 'Baru saja' }}</span>
                </div>
            @endif

            <div class="border rounded-4 bg-white mb-4">
                <div class="progress-timeline">
                    @foreach ($steps as $index => $step)
                        <div class="progress-step">
                            <div class="progress-icon {{ $index <= $currentIndex ? 'active' : '' }}">
                                {{ $step['icon'] }}
                            </div>
                            <div class="mt-2 fw-semibold text-dark text-truncate w-100" style="font-size:11px;">
                                {{ $step['title'] }}</div>
                        </div>
                        @if (!$loop->last)
                            <div class="progress-line {{ $index < $currentIndex ? 'active' : '' }}"></div>
                        @endif
                    @endforeach
                </div>
            </div>

            @if (trim(strtolower($currentStatus)) == 'selesai')
                @if (!isset($l->kurir_rating))
                    <div class="bg-light rounded-4 p-4 mt-2 border border-warning-subtle text-center text-sm-start mb-4">
                        <h6
                            class="fw-bold mb-1 text-dark d-flex align-items-center justify-content-center justify-content-sm-start">
                            <i class="bi bi-star-fill text-warning me-2"></i> Berikan Penilaian Pengantaran Kurir
                        </h6>
                        <p class="text-muted small mb-3">
                            Pakaian Anda telah diterima. Yuk, laporkan performa kurir
                            <strong>{{ $l->kurir_name ?? 'Kurir' }}</strong> ke admin!
                        </p>

                        <form action="{{ url('/laundries/' . $fixId . '/rating') }}" method="POST">
                            @csrf

                            <div class="mb-3 d-flex justify-content-center justify-content-sm-start">
                                <div class="rating-stars d-flex flex-row-reverse gap-2 fs-2">
                                    <input type="radio" name="rating" value="5" id="star5-{{ $fixId }}"
                                        class="d-none" required />
                                    <label for="star5-{{ $fixId }}" class="bi bi-star pointer text-muted"></label>

                                    <input type="radio" name="rating" value="4" id="star4-{{ $fixId }}"
                                        class="d-none" />
                                    <label for="star4-{{ $fixId }}" class="bi bi-star pointer text-muted"></label>

                                    <input type="radio" name="rating" value="3" id="star3-{{ $fixId }}"
                                        class="d-none" />
                                    <label for="star3-{{ $fixId }}" class="bi bi-star pointer text-muted"></label>

                                    <input type="radio" name="rating" value="2" id="star2-{{ $fixId }}"
                                        class="d-none" />
                                    <label for="star2-{{ $fixId }}" class="bi bi-star pointer text-muted"></label>

                                    <input type="radio" name="rating" value="1" id="star1-{{ $fixId }}"
                                        class="d-none" />
                                    <label for="star1-{{ $fixId }}" class="bi bi-star pointer text-muted"></label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small text-muted fw-semibold">Pesan / Catatan Tambahan Untuk
                                    Admin:</label>
                                <textarea class="form-control rounded-3 border-0 shadow-sm small p-3" name="catatan_kurir" rows="2"
                                    placeholder="Tulis masukan Anda tentang kurir di sini (opsional)..."></textarea>
                            </div>

                            <form action="{{ url('/laundries/' . $fixId . '/rating') }}" method="POST">
                                @csrf

                                <div class="rating-stars ...">
                                </div>

                                <button type="submit"
                                    class="btn btn-warning text-dark w-100 py-2 rounded-3 fw-bold small shadow-sm">
                                    <i class="bi bi-send me-1"></i> Kirim Laporan ke Admin
                                </button>
                            </form>
                        </form>
                    </div>
                @else
                    <div class="alert alert-success border-0 rounded-4 p-3 mb-4 small shadow-sm d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2 fs-5 text-success"></i>
                        <div>
                            Anda telah memberikan ulasan bintang <strong>{{ $l->kurir_rating }}</strong> untuk pengantaran
                            ini. Terima kasih atas laporan Anda!
                        </div>
                    </div>
                @endif
            @endif
            @if (trim(strtolower($currentStatus)) == 'diantar')
                <div class="mt-2">
                    <h6 class="fw-bold mb-3 text-dark d-flex align-items-center">
                        <span class="spinner-grow spinner-grow-sm text-danger me-2" role="status"></span>
                        Live Lokasi Kurir Pengantar
                    </h6>

                    <div id="map-{{ $l->_id ?? $l->id }}"
                        style="height: 230px; width: 100%; border-radius: 12px; z-index: 1;">
                    </div>
                </div>
            @endif

        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4 py-5 px-4 text-center bg-white">
            <div class="d-inline-block p-4 bg-light rounded-circle mb-3">
                <i class="bi bi-inbox fs-1 text-secondary"></i>
            </div>
            <h5 class="fw-bold text-dark">Belum ada pesanan</h5>
            <p class="text-muted mb-0 mx-auto" style="max-width: 300px;">
                Riwayat pesanan Anda akan muncul di sini setelah Anda melakukan transaksi di kios laundry.
            </p>
        </div>
    @endforelse
    <br>
    <br>
    
    <h5 class="fw-bold mb-4 text-dark">
        <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Pesanan
    </h5>

    @forelse ($riwayat as $l)
        <div class="card border-0 shadow-sm mb-4 overflow-hidden rounded-4">
            {{-- Header Card dengan sedikit warna latar --}}
            <div class="card-header bg-light border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-primary">ID: #{{ substr($l->id, -6) }}</h6>
                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                    <i class="bi bi-check2-circle me-1"></i> {{ $l->status }}
                </span>
            </div>

            <div class="card-body p-4">
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-primary-subtle text-primary rounded-circle p-3 me-3">
                        <i class="bi bi-person-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">{{ $l->customer_name }}</h6>
                        <small class="text-muted">{{ $l->service_type ?? 'Layanan Umum' }} •
                            {{ $l->package_speed ?? 'Reguler' }}</small>
                    </div>
                </div>

                <div class="row bg-light rounded-3 p-3 g-2">
                    <div class="col-4 text-center">
                        <small class="d-block text-muted">Berat</small>
                        <span class="fw-bold">{{ $l->weight ?? 0 }} Kg</span>
                    </div>
                    <div class="col-4 text-center border-start border-end">
                        <small class="d-block text-muted">Harga/Kg</small>
                        <span class="fw-bold">Rp {{ number_format($l->price ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-4 text-center">
                        <small class="d-block text-muted">Total</small>
                        <span class="fw-bold text-success">Rp
                            {{ number_format(($l->weight ?? 0) * ($l->price ?? 0), 0, ',', '.') }}</span>
                    </div>
                </div>

                @if (isset($l->kurir_rating))
                    <div class="mt-4 p-3 border-start border-4 border-warning rounded-end bg-warning-subtle">
                        <div class="d-flex align-items-center mb-1">
                            <span class="fw-bold text-dark me-2">Ulasan Kurir</span>
                            <div class="text-warning">
                                @for ($i = 0; $i < $l->kurir_rating; $i++)
                                    <i class="bi bi-star-fill"></i>
                                @endfor
                            </div>
                        </div>
                        @if (!empty($l->kurir_feedback))
                            <p class="mb-0 fst-italic text-secondary small">"{{ $l->kurir_feedback }}"</p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Footer Card untuk Aksi --}}
            <div class="card-footer bg-white border-0 pb-3 px-4 text-end">
                <form action="{{ route('riwayat.hapus', $l->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus riwayat ini?')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="bi bi-trash"></i> Hapus Riwayat
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 text-muted"></i>
            <p class="text-muted mt-2">Belum ada riwayat pesanan.</p>
        </div>
    @endforelse
    </div>
@endsection
@section('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @foreach ($laundries as $l)
                @php
                    $fixId = $l->_id ?? ($l->id ?? '');
                @endphp

                @if (isset($l->status) && str_contains(strtolower($l->status), 'antar'))
                    (function() {
                        // ================= 1. PEMBACAAN KOORDINAT (DEFAULT BANDUNG) =================
                        @php
                            // JIKA MONGODB KOSONG: Default diarahkan ke Bandung (-6.921832, 107.611139)
                            $latStart = -6.921832;
                            $lngStart = 107.611139;
                            if (isset($l->tracking)) {
                                $dataTracking = is_string($l->tracking) ? json_decode($l->tracking, true) : $l->tracking;
                                $latStart = $dataTracking['lat'] ?? -6.921832;
                                $lngStart = $dataTracking['lng'] ?? 107.611139;
                            }

                            $latEnd = -6.921832;
                            $lngEnd = 107.611139;
                            if (isset($l->destination)) {
                                $dataDestination = is_string($l->destination) ? json_decode($l->destination, true) : $l->destination;
                                $latEnd = $dataDestination['lat'] ?? -6.921832;
                                $lngEnd = $dataDestination['lng'] ?? 107.611139;
                            }
                        @endphp

                        // Kita paksa langsung isi dengan koordinat Bandung (Contoh: Alun-alun Bandung ke Gedung Sate)
                        let startPos = [-6.921832, 107.611139]; // Titik Start Kurir di Bandung
                        let endPos = [-6.902481, 107.618783]; // Titik Tujuan Rumah di Bandung

                        // ================= 2. INISIALISASI MAPS & LAYER =================
                        const containerId = 'map-{{ $fixId }}';
                        const mapEl = document.getElementById(containerId);
                        if (!mapEl) return;

                        // Zoom awal diset cukup dekat (level 14) fokus di Bandung
                        let map_{{ $fixId }} = L.map(containerId).setView(startPos, 14);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors'
                        }).addTo(map_{{ $fixId }});

                        // ================= 3. CUSTOM ICON UNTUK KURIR & RUMAH =================
                        let deliveryIcon = L.icon({
                            iconUrl: 'https://cdn-icons-png.flaticon.com/512/2972/2972185.png', // Icon Motor Kurir
                            iconSize: [38, 38],
                            iconAnchor: [19, 19]
                        });

                        let homeIcon = L.icon({
                            iconUrl: 'https://cdn-icons-png.flaticon.com/512/619/619153.png', // Icon Rumah
                            iconSize: [38, 38],
                            iconAnchor: [19, 19]
                        });

                        // ================= 4. MEMBUAT RUTE JALAN REALTIME (BUKAN GARIS LURUS) =================
                        let ruteKontrol_{{ $fixId }} = L.Routing.control({
                            waypoints: [
                                L.latLng(startPos[0], startPos[1]), // Titik Awal Kurir
                                L.latLng(endPos[0], endPos[1]) // Titik Akhir Tujuan
                            ],
                            router: L.Routing.osrmv1({
                                serviceUrl: 'https://router.project-osrm.org/route/v1' // Server rute jalan gratis
                            }),
                            lineOptions: {
                                styles: [{
                                    color: '#005bea',
                                    opacity: 0.8,
                                    weight: 6
                                }] // Desain garis rute jalan
                            },
                            createMarker: function(i, waypoint, n) {
                                // Pasang icon custom agar marker bawaan Leaflet Routing yang jelek tidak muncul
                                if (i === 0) {
                                    return L.marker(waypoint.latLng, {
                                            icon: deliveryIcon,
                                            draggable: false
                                        })
                                        .bindPopup("<b>Kurir Sedang Menuju Ke Sini</b>");
                                } else {
                                    return L.marker(waypoint.latLng, {
                                            icon: homeIcon,
                                            draggable: false
                                        })
                                        .bindPopup("<b>Rumah Anda (Tujuan Paket)</b>");
                                }
                            },
                            show: false, // Sembunyikan panel teks instruksi belok kanan-kiri di pojok peta
                            addWaypoints: false // Kunci rute agar tidak bisa digeser-geser manual oleh user
                        }).addTo(map_{{ $fixId }});

                        // Refresh peta agar ukuran container pas
                        setTimeout(() => {
                            map_{{ $fixId }}.invalidateSize()
                        }, 600);

                        // ================= 5. LIVE POLLING & UPDATE POSISI RUTE KURIR =================
                        setInterval(() => {
                            fetch('/api/tracking/{{ $fixId }}')
                                .then(response => response.json())
                                .then(data => {
                                    if (!data || !data.tracking || !data.tracking.lat || !data
                                        .tracking.lng) return;

                                    let newLat = parseFloat(data.tracking.lat);
                                    let newLng = parseFloat(data.tracking.lng);

                                    // Ambil waypoint rute saat ini
                                    let currentWaypoints = ruteKontrol_{{ $fixId }}
                                        .getWaypoints();
                                    let oldLat = currentWaypoints[0].latLng.lat;
                                    let oldLng = currentWaypoints[0].latLng.lng;

                                    // Jika koordinat kurir di database berubah, gambar ulang rute jalannya
                                    if (oldLat !== newLat || oldLng !== newLng) {
                                        console.log(
                                            `[Rute Bandung] Kurir bergerak ke jalan baru: ${newLat}, ${newLng}`
                                        );

                                        ruteKontrol_{{ $fixId }}.setWaypoints([
                                            L.latLng(newLat,
                                                newLng
                                            ), // Update posisi titik awal kurir yang baru
                                            L.latLng(endPos[0], endPos[
                                                1]) // Tujuan tetap sama (Rumah)
                                        ]);
                                    }
                                })
                                .catch(error => console.error("Gagal memperbarui rute jalan:", error));
                        }, 5000); // Sinkronisasi rute setiap 5 detik
                    })();
                @endif
            @endforeach
        });
    </script>
