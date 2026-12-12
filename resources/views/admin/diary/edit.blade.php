@extends('layout.admin')
 
@section('title', 'Edit Diary')
@section('subtitle', 'Perbarui data diary yang dipilih')
 
@section('content')
  <div class="text-start">
    <form action="{{ route('admin.diary.update', $diary) }}"method="POST"enctype="multipart/form-data">
    @csrf
    @method('PUT')
 
      @include('admin.diary._form')
 
      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
       <a href="{{ route('admin.data-diary') }}" class="btn-custom btn-custom-secondary">
          Batal
        </a>
      </div>
    </form>
  </div>
@endsection