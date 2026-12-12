@extends('layout.admin')
 
@section('title', 'Tambah Diary')
@section('subtitle', 'Isi formulir berikut untuk menambah diary baru')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.diary.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
 
      @include('admin.diary._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.data-diary') }}" class="btn-custom btn-custom-secondary">
           Batal
        </a>
      </div>
    </form>
  </div>
@endsection