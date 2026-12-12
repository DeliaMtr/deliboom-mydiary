
@extends('layout.user')

@section('content')

<!-- START EXPLORE -->
<section class="section-top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Explore Our Memories</h1>
                <p>
                    Temukan berbagai cerita dan kenangan
                    dari setiap perjalanan yang pernah dilakukan.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- END EXPLORE -->

<!-- START GALLERY -->
<section class="container pb-5">
    <div class="row">

        @forelse ($diaries as $item)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="single-blog">

                    <img src="{{ asset('storage/' . $item->foto) }}"
                        class="img-fluid"
                        alt="{{ $item->judul }}">
                    <div class="blog-text">

                        <h3>{{ $item->judul }}</h3>
                        <p>{{ $item->deskripsi }}</p>
                        <form action="{{ route('diary.like', $item->id) }}" method="POST">
                            @csrf

                            <button type="submit"
                                    style="border: none; background: none; cursor: pointer;">

                                <i class="ti-heart"
                                style="color: {{ $item->likes->isNotEmpty() ? '#a855f7' : '#888' }};">
                                </i>

                                {{ $item->likes_count }} suka
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>Belum ada diary perjalanan.</p>
            </div>
        @endforelse

    </div>
</section>
<!-- END GALLERY -->

@endsection
