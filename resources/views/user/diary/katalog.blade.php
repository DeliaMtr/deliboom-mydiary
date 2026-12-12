@extends('layout.user')

@section('title', 'Jelajahi Diary - DeliBoOm')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight"
                    data-wow-duration="1s"
                    data-wow-delay="0.3s"
                    data-wow-offset="0">
                    <h1>Jelajahi Diary</h1>
                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Beranda</a></li>
                        <li> / Jelajahi Diary</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <!-- START JELAJAHI DIARY -->
    <section class="section-padding">
        <div class="container">
            <div class="row">

                <!-- Diary 1 -->
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="single_course">
                        <div class="single_c_img">
                            <img src="{{ asset('assetsUser/img/course/1.png') }}"
                                class="img-fluid"
                                alt="Wisata Pantai" />
                            <span>Diary #1</span>
                        </div>
                        <h4><a href="#">Liburan ke Pantai</a></h4>
                        <p><span class="ti-location-pin"> </span> Wisata Pantai</p>
                        <p><span class="ti-calendar"> </span> Kenangan Perjalanan</p>
                        <div class="price">Kategori - Wisata Pantai</div>
                    </div>
                </div>
                <!-- END COL -->

                <!-- Diary 2 -->
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="single_course">
                        <div class="single_c_img">
                            <img src="{{ asset('assetsUser/img/course/2.png') }}"
                                class="img-fluid"
                                alt="Wisata Alam" />
                            <span>Diary #2</span>
                        </div>
                        <h4><a href="#">Menjelajahi Curug</a></h4>
                        <p><span class="ti-location-pin"> </span> Wisata Alam</p>
                        <p><span class="ti-calendar"> </span> Kenangan Perjalanan</p>
                        <div class="price">Kategori - Wisata Alam</div>
                    </div>
                </div>
                <!-- END COL -->

                <!-- Diary 3 -->
                <div class="col-lg-4 col-sm-6 col-xs-12">
                    <div class="single_course">
                        <div class="single_c_img">
                            <img src="{{ asset('assetsUser/img/course/3.png') }}"
                                class="img-fluid"
                                alt="Momen Berharga" />
                            <span>Diary #3</span>
                        </div>
                        <h4><a href="#">Cerita Akhir Pekan</a></h4>
                        <p><span class="ti-location-pin"> </span> Momen Berharga</p>
                        <p><span class="ti-calendar"> </span> Kenangan Perjalanan</p>
                        <div class="price">Kategori - Momen Berharga</div>
                    </div>
                </div>
                <!-- END COL -->
            </div>
        </div>
    </section>
    <!-- END JELAJAHI DIARY -->
@endsection