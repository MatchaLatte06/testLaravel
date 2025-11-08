@extends('layout.app')

@section('title', 'about')
@section('content')
<div class="container-fluid">
        <h1 class="mt-4">Selamat Datang di Halaman About!</h1>
        <p class="lead mb-4">
            about sudah oke.
        </p>

        {{-- Anda bisa menambahkan konten lainnya di sini --}}
        <div class="alert alert-info">
            Ini adalah konten dari file <strong>about.blade.php</strong> yang dimasukkan ke dalam template utama.
        </div>
    </div>
@endsection