@extends('layouts.app')

@section('title', '-')

@section('content')

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .printable-area,
            .printable-area * {
                visibility: visible;
            }

            .printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .btn-outline-primary {
                display: none !important;
            }

            .table th,
            .table td {
                border: 1px solid #000 !important;
            }
        }

        .header-surat {
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
    </style>

    <div class="printable-area p-4 bg-white">
        <div class="header-surat text-center">
            <h2 class="fw-bold text-uppercase">Laundry Mahasiswa</h2>
            <p class="mb-0">Jl. Telekomunikasi No. 06, Bandung, Jawa Barat</p>
            <p>Telepon: 0812-666-666 | Email: laundrymahasiswa@gmail.com</p>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold">LAPORAN TRANSAKSI LAUNDRY</h4>
                <p class="text-muted">Tanggal Cetak: {{ date('d F Y') }}</p>
            </div>
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="bi bi-printer"></i> Cetak Laporan
            </button>
        </div>

        <div class="card border-0">
            <table class="table table-bordered align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Pelanggan</th>
                        <th>Status</th>
                        <th>Berat</th>
                        <th>Harga/Kg</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Cek apakah data ada agar tidak error jika kosong --}}
                    @if ($laundries->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center">Data laundry belum tersedia.</td>
                        </tr>
                    @else
                        @foreach ($laundries as $l)
                            <tr>
                                <td>{{ $l->customer_name ?? 'Tanpa Nama' }}</td>
                                <td class="text-center">{{ $l->status ?? '-' }}</td>
                                <td class="text-center">{{ $l->weight ?? 0 }} kg</td>
                                <td class="text-end">Rp {{ number_format($l->price ?? 0, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    {{ isset($l->created_at) ? \Carbon\Carbon::parse($l->created_at)->format('d M Y') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
                @php
                    // Cek apakah data memiliki nilai total
                    // dd($laundries->first());
                @endphp

                <tfoot class="table-light">
                    <tr>
                        <td colspan="2" class="text-end fw-bold">TOTAL PELANGGAN</td>
                        <td class="text-center fw-bold">{{ $laundries->count() }}</td>
                        <td class="text-end fw-bold">PENDAPATAN</td>
                        <td class="text-end fw-bold">Rp
                            {{ number_format($laundries->where('status', 'Selesai')->sum('total'), 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
            <style>
                @media print {
                    .card-cetak {
                        border: 1px solid #000 !important;
                    }

                    .bg-light {
                        background-color: #f8f9fa !important;
                        -webkit-print-color-adjust: exact;
                    }
                }
            </style>

            <div class="row mt-4 g-3">
                <div class="col-md-6">
                    <div class="card-cetak p-3 border border-dark rounded-0">
                        <h6 class="text-uppercase fw-bold text-muted mb-2">Transaksi Selesai</h6>
                        <h2 class="fw-bold">{{ $laundries->where('status', 'Selesai')->count() }}</h2>
                        <p class="small text-muted mb-0">Total pesanan yang telah dikirim ke pelanggan.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card-cetak p-3 border border-dark rounded-0">
                        <h6 class="text-uppercase fw-bold text-muted mb-2">Volume Produksi</h6>
                        <h2 class="fw-bold">{{ $laundries->sum('weight') }} <small class="fs-6">KG</small></h2>
                        <p class="small text-muted mb-0">Total berat pakaian yang telah diproses.</p>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-3 border-top border-bottom border-dark">
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 70%; vertical-align: top;">
                            <h6 class="fw-bold">Catatan Pimpinan:</h6>
                            <p class="small text-justify">
                                Laporan ini merupakan ringkasan aktivitas operasional Laundry Mahasiswa per tanggal
                                {{ date('d F Y') }}.
                                Data menunjukkan tingkat produktivitas yang stabil dengan total beban kerja sebesar
                                <strong>{{ $laundries->sum('weight') }} kg</strong>.
                                Seluruh transaksi yang berstatus "Selesai" telah diverifikasi oleh tim kurir untuk menjaga
                                kualitas layanan.
                            </p>
                        </td>
                        {{-- <td style="width: 30%; text-align: right; vertical-align: middle;">
                            <div class="p-2 border border-secondary d-inline-block">
                                <small class="text-muted">STATUS DOKUMEN</small>
                                <p class="fw-bold mb-0 text-success">VALID & TERVERIFIKASI</p>
                            </div>
                        </td> --}}
                    </tr>
                </table>
            </div>
            <div class="row mt-5">
                <div class="col-8"></div>
                <div class="col-4 text-center">
                    <p>Bandung, {{ date('d F Y') }}</p>
                    <p>Pimpinan Laundry</p>
                    <br><br><br>
                    <p class="fw-bold">( ________ )</p>
                </div>
            </div>
        </div>

    @endsection
