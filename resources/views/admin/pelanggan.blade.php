{{-- @extends('layouts.app')

@section('title','Data Pelanggan')
@section('subtitle','Daftar Pelanggan Laundry')

@section('content')

<h3 class="mb-4 fw-bold">👥 Data Pelanggan</h3>

<div class="card-modern p-4">

<div class="d-flex justify-content-between mb-3">
    <h5 class="fw-semibold">Daftar Pelanggan</h5>
    <span class="badge bg-primary">{{ count($pelanggan) }} Orang</span>
</div>

<table class="table align-middle">

<thead class="table-light">
<tr>
<th>#</th>
<th>Nama</th>
<th>Email</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($pelanggan as $i => $p)
<tr>

<td>{{ $i+1 }}</td>

<td>
<div class="fw-bold">{{ $p->customer_name }}</div>
<small class="text-muted">Pelanggan</small>
</td>

<td>{{ $p->phone ?? '-' }}</td>

<td>
<span class="badge bg-{{ $p->status == 'Selesai' ? 'success' : 'warning' }}">
{{ $p->status }}
</span>
</td>

<td>
<div class="d-flex gap-2">

<button class="btn btn-info btn-sm">
<i class="bi bi-eye"></i>
</button>

<button class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i>
</button>

<button class="btn btn-danger btn-sm"
onclick="return confirm('Hapus pelanggan?')">
<i class="bi bi-trash"></i>
</button>

</div>
</td>

</tr>
@endforeach

</tbody>

</table>

</div>

@endsection --}}