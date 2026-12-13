<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DeliBoOm - My Diary</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">
     <link rel="stylesheet" href="{{ asset('assetsUser/css/main.css') }}">
     
    
</head>

<body>

    <!-- Navbar  -->
    <nav class="navbar d-flex justify-content-between align-items-center">
        <div class="brand">
            <img src="{{ asset('assetsAdmin/images/logo.png') }}"
            alt="Logo DeliBoOm"
            class="logo-deliboom">
        </div>

        <!-- Mengarah ke halaman login dan register -->
        <div class="auth-buttons">
            <a href="{{ route('login') }}" class="btn-login">Login</a>
            <a href="{{ route('register') }}" class="btn-register">Register</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Every Journey Has a Story</h1>

        <p>
            Simpan setiap perjalanan, abadikan setiap kenangan.
            <br>
            Mulai ceritakan kisah perjalananmu bersama DeliBoOm.
        </p>

        <a href="{{ route('register') }}" class="btn-register">
            Mulai Sekarang
        </a>
    </section>

    <section class="gallery">
        <img src="{{ asset('assetsUser/img/tampilan-1.jpeg') }}">
        <img src="{{ asset('assetsUser/img/tampilan-2.jpeg') }}"> 
        <img src="{{ asset('assetsUser/img/tampilan-4.jpeg') }}">
        <img src="{{ asset('assetsUser/img/tampilan-5.jpeg') }}">
        <img src="{{ asset('assetsUser/img/tampilan-6.jpeg') }}">
        <img src="{{ asset('assetsUser/img/tampilan-7.jpeg') }}">
       
    </section>
    
</body>
</html>