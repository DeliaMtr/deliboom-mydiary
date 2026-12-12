@extends('layout.admin')

@section('title', 'Detail Diary')
@section('subtitle', 'Informasi lengkap kenangan perjalanan')

@section('content')
  <div class="text-start">
    <h4 class="mb-3">{{ $diary->judul }}</h4>

    @if ($diary->foto)
      <div class="mb-4">
        <img src="{{ asset('storage/' . $diary->foto) }}"
             alt="{{ $diary->judul }}"
             style="max-width: 400px; width: 100%; border-radius: 10px;">
      </div>
    @endif

    <table class="table table-borderless" style="max-width: 560px;">
      <tr>
        <th style="width: 160px;">Kategori</th>
        <td>{{ $diary->kategori->nama_kategori }}</td>
      </tr>
      <tr>
        <th>Tanggal Perjalanan</th>
        <td>{{ $diary->tanggal }}</td>
      </tr>
      <tr>
        <th>Cerita Perjalanan</th>
        <td>{{ $diary->deskripsi }}</td>
      </tr>
    </table>

    <div class="d-flex gap-2">
      <a href="{{ route('admin.diary.edit', $diary) }}" class="btn-custom btn-custom-warning">
        <i class="bi bi-pencil"></i> Edit
      </a>
      <a href="{{ route('admin.data-diary') }}" class="btn-custom btn-custom-secondary">
        Kembali
      </a>
    </div>
  </div>
@endsection