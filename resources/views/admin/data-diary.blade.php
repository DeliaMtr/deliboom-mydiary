@extends('layout.admin')

@section('title', 'Data Diary')
@section('subtitle', 'Dokumentasi perjalanan')

@section('content')
@include('admin.alert')
 
  
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

    <form action="{{ route('admin.data-diary') }}" method="GET" class="d-flex gap-2">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari judul, deskripsi, atau kategori..."
            value="{{ $keyword ?? '' }}"
        >
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-search"></i> Search
        </button>
        @if(!empty($keyword))
            <a href="{{ route('admin.data-diary') }}" class="btn btn-secondary">
                Reset
            </a>
        @endif
    </form>
    <a href="{{ route('admin.diary.create') }}" class="btn-custom btn-custom-primary">
        <i class="bi bi-plus-lg"></i> Tambah Diary
    </a>
</div>

 
  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Judul Diary</th>
            <th>Kategori</th>
            <th>Tanggal Perjalanan</th>
            <th>Foto</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($diary as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->judul }}</td>
              <td>{{ $item->kategori->nama_kategori }}</td>
              <td>{{ $item->tanggal}}</td>
              <td>
                @if ($item->foto)
                  <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Diary" class="img-thumbnail" width="100">
                @else
                  <span class="text-muted">Tidak ada foto</span>
                @endif
              </td>
            
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.diary.show', $item) }}"
                     class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>
                  <a href="{{ route('admin.diary.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.diary.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Hapus diary ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center">Belum ada data diary.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection