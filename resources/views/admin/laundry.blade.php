@extends('layouts.app')
@section('title', 'Data Laundry')
@section('subtitle', 'Kelola Pesanan Laundry')
@section('content')

    {{-- ALERT NOTIFIKASI SYSTEM --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    {{-- VALIDASI ERROR INPUT --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div>
        {{-- Form Tambah Pesanan --}}
    <div class="row mb-3">

        <div class="col-md-3">
            <button class="btn btn-primary w-100" type="button" data-bs-toggle="collapse"
                data-bs-target="#formTambahPesanan">
                <i class="bi bi-plus-circle"></i> Tambah Pesanan
            </button>
        </div>
       {{-- Search --}}
        <div class="col-md-9">
            <form method="GET" action="{{ url('/admin/laundry') }}">
                <div class="input-group">

                    <input type="text" name="search" class="form-control"
                        placeholder="Cari pelanggan, nomor HP, status..." value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ url('/admin/laundry') }}" class="btn btn-secondary">
                        Reset
                    </a>

                </div>
            </form>
        </div>

    </div>
        {{-- Form Tambah Pesanan --}}
        <div class="collapse" id="formTambahPesanan">
            <div class="card-modern p-4 shadow-sm bg-white rounded">

                <h5 class="fw-bold mb-3">Tambah Pesanan</h5>

                <form action="{{ route('laundry.store') }}" method="POST">
                    @csrf

                    {{-- Tipe Pelanggan --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipe Pelanggan</label>
                        <select name="customer_type" id="customerType" class="form-select">
                            <option value="non-member">Non Member</option>
                            <option value="member">Member</option>
                        </select>
                    </div>

                    {{-- Nama Pelanggan --}}
                    <div class="mb-3">
                        <label id="label_customer_name" class="form-label fw-semibold">
                            Nama Pelanggan
                        </label>

                        <input type="text" name="customer_name" id="namaInputText" class="form-control"
                            placeholder="Masukkan nama pelanggan" required>

                        <select name="user_id" id="memberSelect" class="form-control mt-2" style="display:none;">
                            <option value="">-- Pilih Member --</option>

                            @foreach ($members as $member)
                                <option value="{{ $member->id }}" data-name="{{ $member->name }}"
                                    data-phone="{{ $member->phone }}" data-address="{{ $member->address }}">
                                    {{ $member->name }} | {{ $member->phone }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nomor HP --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor HP</label>
                        <input type="text" name="phone" id="phone" class="form-control"
                            placeholder="Contoh: 0812345678" required>
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <input type="text" id="address" name="address" class="form-control"
                            placeholder="Alamat lengkap">
                    </div>

                    {{-- Jenis Layanan --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Layanan</label>
                        <select name="service_type" id="service_type" class="form-select" required>
                            <option value="Cuci">Cuci</option>
                            <option value="Setrika">Setrika</option>
                            <option value="Cuci + Setrika">Cuci + Setrika</option>
                        </select>
                    </div>

                    {{-- Kecepatan Paket --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kecepatan Paket</label>
                        <select name="package_speed" class="form-select" required>
                            <option value="reguler">Reguler</option>
                            <option value="express">Express</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Simpan Pesanan
                    </button>

                </form>

            </div>
        </div>

    </div>
    {{-- ================= TABLE DATA LAUNDRY ================= --}}
    
    <div class="col-md-12">
        <div class="card-modern p-4 shadow-sm bg-white rounded">
            <h5 class="fw-bold mb-3">Data Laundry</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Layanan</th>
                            <th>Detail</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laundries as $l)
                            <tr>
                                <td>
                                    <div class="fw-bold">
                                        {{ $l->customer_name ?? 'Tanpa Nama' }}
                                        @php
                                            // Menggunakan operator null coalescing (??) agar tidak crash jika data kosong
                                            $type = strtolower(trim($l->customer_type ?? 'non-member'));
                                        @endphp
                                        @if ($type == 'member')
                                            <span class="badge bg-success ms-1">Member</span>
                                        @else
                                            <span class="badge bg-secondary ms-1">Non Member</span>
                                        @endif
                                    </div>
                                    <div>
                                        <small class="text-muted">
                                            {{-- Menangani jika service_type atau package_speed kosong --}}
                                            {{ $l->service_type ?? 'Cuci' }} |
                                            <span class="text-capitalize">{{ $l->package_speed ?? 'reguler' }}</span>
                                        </small>
                                    </div>
                                </td>
                                {{-- KOLOM LAYANAN --}}
                                <td>
                                    {{ $l->service_type ?? 'Layanan Umum' }}
                                    <br>
                                    <span class="badge bg-dark text-capitalize">
                                        {{ $l->package_speed ?? 'reguler' }}
                                    </span>
                                </td>
                                {{-- KOLOM DETAIL TRANSAKSI --}}
                                <td>
                                    Kg: {{ $l->weight ?? 0 }} <br>
                                    Harga/Kg: Rp {{ number_format($l->price ?? 0) }} <br>
                                    <b>Total: Rp {{ number_format($l->total ?? 0) }}</b>
                                    @if (isset($l->kurir_name))
                                        <div class="text-primary mt-1">
                                            🚚 {{ $l->kurir_name }}
                                        </div>
                                    @endif
                                </td>
                                {{-- KOLOM STATUS --}}
                                <td>
                                    <span
                                        class="badge bg-{{ $l->status == 'Selesai' ? 'success' : ($l->status == 'Diantar' ? 'info' : 'warning text-dark') }}">
                                        {{ $l->status }}
                                    </span>
                                </td>
                                {{-- KOLOM AKSI --}}
                                <td style="min-width: 300px">
                                    <div class="d-flex flex-column gap-2">
                                        {{-- FORM UPDATE STATUS --}}
                                        <form method="POST"
                                            action="{{ url('/admin/laundry/' . ($l->id ?? $l->_id) . '/status') }}">
                                            @csrf
                                            <select name="status" class="form-select form-select-sm mb-2">
                                                <option value="Laundry Diterima"
                                                    {{ $l->status == 'Laundry Diterima' ? 'selected' : '' }}>
                                                    Laundry Diterima</option>
                                                <option value="Ditimbang"
                                                    {{ $l->status == 'Ditimbang' ? 'selected' : '' }}>Ditimbang
                                                </option>
                                                <option value="Pembayaran Diterima"
                                                    {{ $l->status == 'Pembayaran Diterima' ? 'selected' : '' }}>
                                                    Pembayaran Diterima</option>
                                                <option value="Sedang Dicuci"
                                                    {{ $l->status == 'Sedang Dicuci' ? 'selected' : '' }}>Sedang
                                                    Dicuci
                                                </option>
                                                <option value="Sedang Dikeringkan"
                                                    {{ $l->status == 'Sedang Dikeringkan' ? 'selected' : '' }}>Sedang
                                                    Dikeringkan</option>
                                                <option value="Sedang Disetrika"
                                                    {{ $l->status == 'Sedang Disetrika' ? 'selected' : '' }}>
                                                    Sedang
                                                    Disetrika</option>
                                                <option value="Quality Control"
                                                    {{ $l->status == 'Quality Control' ? 'selected' : '' }}>
                                                    Quality
                                                    Control</option>
                                                <option value="Packing" {{ $l->status == 'Packing' ? 'selected' : '' }}>
                                                    Packing</option>
                                                <option value="Diantar" {{ $l->status == 'Diantar' ? 'selected' : '' }}>
                                                    Diantar</option>
                                                <option value="Selesai" {{ $l->status == 'Selesai' ? 'selected' : '' }}>
                                                    Selesai</option>
                                            </select>
                                            <button type="submit" class="btn btn-primary btn-sm w-100">Update
                                                Status</button>
                                        </form>
                                        {{-- FORM ASSIGN BERAT, HARGA, & KURIR --}}
                                        <form method="POST" action="/admin/laundry/{{ $l->id ?? $l->_id }}/assign"
                                            class="assign-form">
                                            @csrf
                                            <div class="row g-1">
                                                <div class="col-3">
                                                    <input type="number" step="0.1" name="weight" placeholder="Kg"
                                                        class="form-control form-control-sm input-weight"
                                                        value="{{ $l->weight ?? '' }}" required>
                                                </div>
                                                <div class="col-4">
                                                    <input type="number" name="price" placeholder="Harga/Kg"
                                                        class="form-control form-control-sm input-price"
                                                        value="{{ $l->price ?? '' }}" readonly required>
                                                </div>
                                                <div class="col-5">
                                                    <select name="kurir_id" class="form-select form-select-sm" required>
                                                        <option value="">Pilih Kurir</option>
                                                        @foreach ($kurirs as $k)
                                                            <option value="{{ $k->id ?? $k->_id }}"
                                                                {{ isset($l->kurir_id) && $l->kurir_id == ($k->id ?? $k->_id) ? 'selected' : '' }}>
                                                                {{ $k->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="alert alert-info mt-2 mb-2 p-2" style="font-size: 0.85rem;">
                                                <b>Total perkiraan:</b> Rp <span
                                                    class="label-total">{{ number_format(($l->weight ?? 0) * ($l->price ?? 0)) }}</span>
                                            </div>
                                            <button type="submit" class="btn btn-success btn-sm w-100">

                                                🚚 Simpan Data & Assign Kurir
                                            </button>
                                        </form>

                                        {{-- TOMBOL INVOICE, SELESAI, DELETE --}}
                                        <div class="d-flex gap-1">
                                            <form method="POST" action="/admin/laundry/{{ $l->id ?? $l->_id }}/invoice"
                                                class="w-100">
                                                @csrf
                                                <button type="submit" class="btn btn-secondary btn-sm w-100"
                                                    title="Invoice">
                                                    <i class="bi bi-receipt"></i> Invoice
                                                </button>
                                            </form>
                                            <form method="POST" action="/admin/laundry/{{ $l->id ?? $l->_id }}/selesai"
                                                class="w-100">
                                                @csrf
                                                <button type="submit" class="btn btn-info btn-sm w-100 text-white"
                                                    onclick="return confirm('Selesaikan pesanan?')" title="Selesai">
                                                    <i class="bi bi-check-circle"></i> Selesai
                                                </button>
                                            </form>
                                            <form method="POST" action="/admin/laundry/{{ $l->id ?? $l->_id }}/delete"
                                                class="w-100">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm w-100"
                                                    onclick="return confirm('Yakin hapus?')" title="Hapus">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>

    {{-- ================= JAVASCRIPT LOGIC SYSTEM ================= --}}

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Mengambil semua elemen yang dibutuhkan
                const customerType = document.getElementById('customerType');
                const namaInputText = document.getElementById('namaInputText');
                const memberSelect = document.getElementById('memberSelect');
                const phone = document.getElementById('phone');
                const address = document.getElementById('address');
                const label = document.getElementById('label_customer_name');
                //Fungsi untuk mengatur tampilan form (Member vs Non-Member)
                function jalankanEfekSwitch() {
                    const isMember = customerType.value === 'member';
                    // Ubah label
                    if (label) label.innerText = isMember ? "Pilih Pelanggan" : "Nama Pelanggan";
                    // Set input nama menjadi readOnly jika member agar tidak bisa diubah manual
                    if (namaInputText) {
                        namaInputText.readOnly = isMember;
                    }
                    // Tampilkan/Sembunyikan dropdown member
                    if (memberSelect) {
                        memberSelect.style.display = isMember ? 'block' : 'none';
                        memberSelect.disabled = !isMember;
                    }
                }
                // Event listener saat pilihan tipe pelanggan berubah
                customerType.addEventListener('change', function() {
                    jalankanEfekSwitch();
                    // Reset isi input saat pindah tipe
                    namaInputText.value = '';
                    phone.value = '';
                    address.value = '';
                });
                // Event listener untuk pengisian data otomatis saat member dipilih dari dropdown
                memberSelect.addEventListener('change', function() {
                    let opsi = this.options[this.selectedIndex];
                    if (opsi && opsi.value !== '') {
                        // Mengambil data dari atribut data-* di HTML
                        namaInputText.value = opsi.getAttribute('data-name') || '';
                        phone.value = opsi.getAttribute('data-phone') || '';
                        address.value = opsi.getAttribute('data-address') || '';
                    } else {
                        // Kosongkan jika pilihan dibatalkan
                        namaInputText.value = '';
                        phone.value = '';
                        address.value = '';
                    }
                });
                // Jalankan fungsi saat pertama kali halaman dimuat
                jalankanEfekSwitch();
            });
        </script>


        <script>
            function toggleForm() {
                let form = document.getElementById('formTambahPesanan');

                if (form.style.display === 'none' || form.style.display === '') {
                    form.style.display = 'block';
                } else {
                    form.style.display = 'none';
                }
            }
        </script>
    @endpush
@endsection
