@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<h2>Contact Us</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="/contact/send" method="post">
    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input name="nama" type="text" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Pesan</label>
        <textarea name="pesan" class="form-control" rows="4" required></textarea>
    </div>

    <button class="btn btn-primary">Kirim</button>
</form>

@endsection
