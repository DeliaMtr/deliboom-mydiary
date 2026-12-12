
@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman Dashboard Admin DeliBoOm')

@section('content')

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h5>Total Diary</h5>
            <h2>{{ $totalDiary }}</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4">
            <h5>Total Kategori</h5>
            <h2>{{ $totalKategori }}</h2>
        </div>
    </div>
</div>

@endsection
