@php
    // FIX: Taruh query di paling atas agar variabel $notifKurir langsung terbaca secara global di bawah
    $notifKurir = \DB::connection('mongodb')
        ->table('laundries')
        ->whereNotNull('notif_admin')
        ->orderBy('updated_at', 'desc')
        ->get();
@endphp

@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Kelola Laundry Modern')

@section('content')
    <style>
        /* Efek hover untuk baris tabel */
        .table-hover tbody tr:hover {
            background-color: #f1f7ff !important;
            /* Warna biru muda lembut */
            transition: all 0.3s ease;
            cursor: pointer;
        }

        /* Tambahkan sedikit shadow saat hover agar terlihat 'angkat' */
        .table-hover tbody tr:hover td {
            color: #005bea;
            /* Warna teks berubah sedikit lebih gelap/tegas */
            font-weight: 500;
        }

        /* Mempercantik tampilan kolom Aksi */
        .btn-action {
            transition: transform 0.2s;
        }

        .btn-action:hover {
            transform: scale(1.1);
        }
    </style>

    {{-- KOTAK NOTIFIKASI DARI KURIR (DITARUH DI PALING ATAS AGAR LANGSUNG TERLIHAT) --}}
    @if ($notifKurir->count() > 0)
        <div class="dark-card border-0 shadow-sm rounded-3 overflow-hidden mb-4 animate__animated animate__fadeIn">
            <div
                class="card-header bg-white py-3 border-bottom border-light d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning p-2 rounded-circle me-3 d-flex align-items-center justify-content-center"
                        style="width: 42px; height: 42px;">
                        <i class="bi bi-bell-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Pemberitahuan dari Kurir</h6>
                        <small class="text-muted small">Aktivitas pengantaran selesai secara realtime</small>
                    </div>
                </div>
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 small fw-semibold">
                    {{ $notifKurir->count() }} Baru
                </span>
            </div>

            <div class="list-group list-group-flush">
                @foreach ($notifKurir as $n)
                    <div
                        class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3 border-bottom border-light">
                        <div class="d-flex align-items-center">
                            <span
                                class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2 py-1 me-3 small">
                                <i class="bi bi-check-circle-fill me-1"></i> Selesai
                            </span>
                            <span class="text-secondary fw-medium small">{{ $n->notif_admin }}</span>
                        </div>
                        <small class="text-muted text-nowrap ms-3 small" style="font-size: 11px;">
                            <i class="bi bi-clock me-1"></i>
                            {{ isset($n->updated_at) ? \Carbon\Carbon::parse($n->updated_at)->diffForHumans() : 'Baru saja' }}
                        </small>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- BARIS KARTU STATISTIK (ANGKA UTAMA) --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3 mb-md-0">
            <div class="stat-card stat-blue p-4 shadow-sm rounded-3">
                <h6 class="text-uppercase text-muted small fw-bold">Total Laundry</h6>
                <h2 class="fw-bold mb-0 mt-2">{{ $total }}</h2>
            </div>
        </div>

        <div class="col-md-3 mb-3 mb-md-0">
            <div class="stat-card stat-cyan p-4 shadow-sm rounded-3">
                <h6 class="text-uppercase text-muted small fw-bold">Diproses</h6>
                <h2 class="fw-bold mb-0 mt-2">{{ $diproses }}</h2>
            </div>
        </div>

        <div class="col-md-3 mb-3 mb-md-0">
            <div class="stat-card stat-green p-4 shadow-sm rounded-3">
                <h6 class="text-uppercase text-muted small fw-bold">Diantar</h6>
                <h2 class="fw-bold mb-0 mt-2">{{ $diantar }}</h2>
            </div>
        </div>

        <div class="col-md-3 mb-3 mb-md-0">
            <div class="stat-card stat-orange p-4 shadow-sm rounded-3">
                <h6 class="text-uppercase text-muted small fw-bold">Selesai</h6>
                <h2 class="fw-bold mb-0 mt-2">{{ $selesai }}</h2>
            </div>
        </div>
    </div>

    {{-- KARTU TOTAL PENDAPATAN --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="stat-card p-4 shadow-sm rounded-3 border-0 text-white"
                style="background: linear-gradient(45deg, #11998e, #38ef7d);">
                <h6 class="text-uppercase small fw-bold opacity-75">Total Pendapatan (Lunas)</h6>
                <h2 class="fw-bold mb-0 mt-2">Rp {{ number_format($pendapatan) }}</h2>
            </div>
        </div>
    </div>

    {{-- KARTU GRAFIK: PREMIUM DARK MODE --}}
    {{-- STATISTIK RATING KURIR --}}
    <div class="container-fluid">
        @php
            $totalPendapatan = $laundries->sum(function ($item) {
                return ($item->weight ?? 0) * ($item->price ?? 0);
            });
        @endphp
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-pie-chart-fill text-primary me-2"></i>
                Analisis Transaksi Laundry
            </h5>

            <div style="height:350px;">
                <canvas id="laporanChart"></canvas>
            </div>
        </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark mb-0">
                <i class="bi bi-star-fill text-warning me-2"></i>
                Statistik Rating Kurir
            </h5>

            <span class="badge bg-primary px-3 py-2">
                {{ $laundries->whereNotNull('kurir_rating')->count() }} Ulasan
            </span>
        </div>

        <div style="height:350px;">
            <canvas id="ratingChart"></canvas>
        </div>
    </div>


    <br>
    <br>
    <div>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 p-3">
                    <div class="text-center mb-2.5">
                    <h6 class="text-muted">Total Berat</h6>
                        <h3 class="fw-bold text-primary">
                            {{ $laundries->sum('weight') }} Kg
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 p-3">
                    <div class="text-center mb-=2.5">
                    <h6 class="text-muted">Total Transaksi</h6>
                    <h3 class="fw-bold text-success">
                        {{ $laundries->count() }}
                    </h3>
                </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@php
    $rating1 = $laundries->where('kurir_rating', 1)->count();
    $rating2 = $laundries->where('kurir_rating', 2)->count();
    $rating3 = $laundries->where('kurir_rating', 3)->count();
    $rating4 = $laundries->where('kurir_rating', 4)->count();
    $rating5 = $laundries->where('kurir_rating', 5)->count();
@endphp
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('chart').getContext('2d');

            // Membuat warna gradien estetik untuk area chart bawah garis
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(0, 91, 234, 0.4)');
            gradient.addColorStop(1, 'rgba(0, 91, 234, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Diproses', 'Diantar', 'Selesai'],
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: [{{ $diproses }}, {{ $diantar }}, {{ $selesai }}],
                        borderColor: '#005bea',
                        borderWidth: 3,
                        pointBackgroundColor: '#005bea',
                        pointBorderColor: '#fff',
                        pointHoverRadius: 6,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                stepSize: 1
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
    {{-- // Script untuk chart rating kurir --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const ratingCtx = document.getElementById('ratingChart');

            if (ratingCtx) {

                new Chart(ratingCtx, {
                    type: 'bar',
                    data: {
                        labels: [
                            '⭐ 1',
                            '⭐⭐ 2',
                            '⭐⭐⭐ 3',
                            '⭐⭐⭐⭐ 4',
                            '⭐⭐⭐⭐⭐ 5'
                        ],
                        datasets: [{
                            label: 'Jumlah Rating',
                            data: [
                                {{ $rating1 }},
                                {{ $rating2 }},
                                {{ $rating3 }},
                                {{ $rating4 }},
                                {{ $rating5 }}
                            ],
                            backgroundColor: [
                                '#dc3545',
                                '#fd7e14',
                                '#ffc107',
                                '#20c997',
                                '#0d6efd'
                            ],
                            borderRadius: 12,
                            borderSkipped: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                display: false
                            }
                        },

                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });

            }

        });
    </script>
    {{-- // Script untuk chart laporan transaksi --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            let selesai = {{ $laundries->where('status', 'Selesai')->count() }};
            let diantar = {{ $laundries->where('status', 'Diantar')->count() }};
            let diproses = {{ $laundries->whereNotIn('status', ['Selesai', 'Diantar'])->count() }};

            const laporanCtx = document.getElementById('laporanChart');

            if (laporanCtx) {

                new Chart(laporanCtx, {
                    type: 'doughnut',
                    data: {
                        labels: [
                            'Diproses',
                            'Diantar',
                            'Selesai'
                        ],
                        datasets: [{
                            data: [
                                diproses,
                                diantar,
                                selesai
                            ],
                            backgroundColor: [
                                '#f59e0b',
                                '#0ea5e9',
                                '#10b981'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        },

                        cutout: '70%'
                    }
                });

            }

        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const ctx = document.getElementById('chart').getContext('2d');
            Chart.register(ChartDataLabels);

            new Chart(laporanCtx, {
                type: 'doughnut',

                data: {
                    labels: [
                        'Diproses',
                        'Diantar',
                        'Selesai'
                    ],

                    datasets: [{
                        data: [
                            diproses,
                            diantar,
                            selesai
                        ],

                        backgroundColor: [
                            '#f59e0b',
                            '#0ea5e9',
                            '#10b981'
                        ],

                        borderWidth: 0
                    }]
                },

                plugins: [ChartDataLabels],

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    cutout: '65%',

                    plugins: {

                        legend: {
                            position: 'bottom'
                        },

                        datalabels: {
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 16
                            },

                            formatter: function(value, context) {
                                return context.chart.data.labels[
                                    context.dataIndex
                                ] + '\n' + value;
                            }
                        }
                    }
                }
            });

        });
    </script>
@endpush
