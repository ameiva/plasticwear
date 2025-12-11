@extends('plasticwear.layout')

@section('title','Daftar Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Produk</h3>
    <a href="{{ route('plasticwear.product.create') }}" class="btn btn-primary">+ Tambah Produk</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Gambar</th><th>Nama</th><th>Harga</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $p)
        <tr>
            <td>{{ $p->id }}</td>

            <td>
                <img src="{{ asset('uploads/product/'.$p->image) }}" width="70">
            </td>

            <td>{{ $p->name }}</td>
            <td>Rp {{ number_format($p->price) }}</td>

            <td>
                <a href="{{ route('plasticwear.product.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('plasticwear.product.destroy', $p->id) }}" 
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus produk ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
