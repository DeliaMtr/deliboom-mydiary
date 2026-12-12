@extends ('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman dashboard admin')

@section('content')
    <div class="row g-4">
        <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h6 class="card-title">Total Diary</h6>
                <h3 class="card-value">{{ $totalDiary }}</h3>
            </div>
            <i class="bi bi-jurnal-image card-icon text-primary"></i>
            </div>
        </div>
        </div>

        <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h6 class="card-title">Total Foto</h6>
                <h3 class="card-value">{{ $totalFoto }}</h3>
            </div>
            <i class="bi bi-images card-icon text-success"></i>
            </div>
        </div>
        </div>
        <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h6 class="card-title">Total Kategori</h6>
                <h3 class="card-value">{{ $totalKategori }}</h3>
            </div>
            <i class="bi bi-geo-alt card-icon text-danger"></i>
            </div>
        </div>
        </div>
        <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h6 class="card-title">Diary Terbaru</h6>
                <h3 class="card-value">{{ $diaryTerbaru ? $diaryTerbaru->judul : 'Belum ada diary' }}</h3>
            </div>
            <i class="bi bi-calender-heart card-icon text-warning"></i>
            </div>
        </div>
        </div>
    </div>
@endsection