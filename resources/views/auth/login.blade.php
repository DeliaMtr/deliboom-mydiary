<!-- Memanggil layout khusus halaman tamu/pengunjung -->
<x-guest-layout>
    <div class="text-center mb-4">
        <h2 style="color: #8054a6; font-weight: bold;">DeliBoOm</h2>
        <p style="color: #777;">Welcome Back!</p>
        <p>Silakan pilih jenis akun untuk masuk.</p>
    </div>

    <div class="mb-4">
        <div class="text-center mb-2">
            <strong>Login sebagai:</strong>
        </div>

        <!-- Tombol untuk memilih login sebagai Admin -->
        <div class="flex gap-3">
            <button type="button" id="adminButton"
                onclick="pilihLogin('admin')"
                class="w-1/2 py-3 rounded-lg border"
                style="background-color: #8054a6; color: white; border-color: #8054a6;">
                Admin
            </button>

            <!-- Tombol untuk memilih login sebagai Admin -->
            <button type="button" id="userButton"
                onclick="pilihLogin('user')"
                class="w-1/2 py-3 rounded-lg border"
                style="background-color: white; color: #8054a6; border-color: #8054a6;">
                User
            </button>
        </div>
    </div>

    <div class="text-center mb-4">
        <p id="loginDescription" style="color: #777;">
            Login untuk mengelola data diary.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Untuk mengirimkan data login -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Kolom email -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required autofocus
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Kolom password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Membuat checkbox untuk pilihan mengingat sesi login -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-purple-600 shadow-sm"
                    name="remember">

                <span class="ms-2 text-sm text-gray-600">
                    Ingat saya
                </span>
            </label>
        </div>

        <!-- Tombol login -->
        <div class="mt-4">
            <x-primary-button class="w-full justify-center"
                style="background-color: #8054a6;">
                Login
            </x-primary-button>
        </div>
    </form>

    <!-- Mengarah ke route register -->
    <div class="text-center mt-4">
        <p>Belum punya akun?
            <a href="{{ route('register') }}" style="color: #8054a6;">
                Daftar di sini
            </a>
        </p>
    </div>

    <!-- JS untuk pilihan admin/user -->
    <script>
        function pilihLogin(role) {
            const adminButton = document.getElementById('adminButton');
            const userButton = document.getElementById('userButton');
            const description = document.getElementById('loginDescription');

            if (role === 'admin') {
                adminButton.style.backgroundColor = '#8054a6';
                adminButton.style.color = 'white';

                userButton.style.backgroundColor = 'white';
                userButton.style.color = '#8054a6';

                description.innerText = 'Login untuk mengelola data diary.';
            } else {
                userButton.style.backgroundColor = '#8054a6';
                userButton.style.color = 'white';

                adminButton.style.backgroundColor = 'white';
                adminButton.style.color = '#8054a6';

                description.innerText = 'Login untuk menyimpan kenangan perjalananmu.';
            }
        }
    </script>
</x-guest-layout>
