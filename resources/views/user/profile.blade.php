
@extends('layout.user')

@section('content')

<!-- START PROFILE -->
<section class="profile_area">
    <div class="container">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="profile_header">
            <div class="profile_photo">
                <i class="ti-user"></i>
            </div>

            <!-- Mengambil data like milik user -->
            <div class="profile_info">
                <h2>{{ auth()->user()->name }}</h2>
                <p>{{ auth()->user()->email }}</p>
                <p>
                    Bergabung sejak
                    {{ auth()->user()->created_at->format('d F Y') }}
                </p>

                <a href="{{ route('user.profile.edit') }}" class="btn btn-primary">
                    Edit Profile
                </a>
            </div>
        </div>

        <!-- BAGIAN DI SUKAI -->
        <div class="profile_diary">

            <h3>Disukai 💜</h3>
            <p>Kumpulan kenangan perjalanan yang kamu sukai.</p>

            <div class="row mt-4">

                @forelse ($likes as $like)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="single-blog">

                            <img src="{{ asset('storage/' . $like->diary->foto) }}"
                                 class="img-fluid"
                                 alt="{{ $like->diary->judul }}">

                            <div class="blog-text">
                                <h3>{{ $like->diary->judul }}</h3>

                                <p>{{ $like->diary->deskripsi }}</p>

                                <form action="{{ route('diary.like', $like->diary->id) }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit"
                                            style="border:none; background:none; cursor:pointer;">
                                        <i class="ti-heart"
                                           style="color:#a855f7;"></i>
                                        Batal suka
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Belum ada diary yang kamu sukai.</p>
                        <a href="{{ route('user.explore') }}">
                            Jelajahi Diary
                        </a>
                    </div>
                @endforelse

            </div>
        </div>

    </div>
</section>
<!-- END PROFILE -->

@endsection
