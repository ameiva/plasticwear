@extends('plasticwear.layout')

@section('title','Edit Produk')

@section('content')

<h3>Edit Produk</h3>

<form action="{{ route('plasticwear.admin.products.update', $product->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text"
               class="form-control"
               name="name"
               value="{{ old('name', $product->name) }}"
               required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea class="form-control"
                  name="description">
            {{ old('description', $product->description) }}
        </textarea>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number"
               class="form-control"
               name="price"
               value="{{ old('price', $product->price) }}"
               required>
    </div>

    <div class="mb-3">
        <label>Gambar Sekarang</label><br>

        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" width="100">
        @else
            <span class="text-muted">Tidak ada</span>
        @endif
    </div>

    <div class="mb-3">
        <label>Ganti Gambar</label>
        <input type="file" class="form-control" name="image">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('plasticwear.admin.products.index') }}" class="btn btn-secondary">Batal</a>

</form>

@endsection
