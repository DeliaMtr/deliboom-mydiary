@extends('layout.user')

@section('content')

<section class="profile_area">
    <div class="container edit-profile-container">

        <h2>Edit Profile</h2>
        <p>Perbarui informasi akun DeliBoOm kamu.</p>

        <form action="{{ route('user.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ auth()->user()->name }}">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ auth()->user()->email }}">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('user.profile') }}" class="btn btn-secondary">
                Batal
            </a>
        </form>
    </div>
</section>
@endsection