@extends('plasticwear.layout')

@section('title','Detail Pesan')

@section('content')
<h3>Detail Pesan</h3>

<p><strong>Nama:</strong> {{ $message->name }}</p>
<p><strong>Email:</strong> {{ $message->email }}</p>
<p><strong>Pesan:</strong><br>{{ $message->message }}</p>

<a href="{{ route('plasticwear.contact.index') }}" class="btn btn-secondary">Batal</a>
<a href="{{ route('plasticwear.contact.edit', $message->id) }}" class="btn btn-warning">Edit</a>
@endsection