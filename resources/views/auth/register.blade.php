<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-400 to-cyan-500 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-lg shadow-lg flex overflow-hidden max-w-4xl w-full">
        <!-- Ilustrasi kiri -->
        <div class="w-1/2 hidden md:flex items-center justify-center bg-white">
            <img src="{{ asset('icons/imga1.png') }}" alt="Ilustrasi Login" class="max-w-[70%] h-auto">
        </div>

        <!-- Form kanan -->
        <div class="w-full md:w-1/2 p-8">
            <h2 class="text-gray-700 text-lg">Selamat Datang!</h2>
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Form Registrasi</h1>

            @if ($errors->any())
                <div class="text-red-600 text-sm mb-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}"
                    class="w-full px-4 py-2 border rounded-full" required>

                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                    class="w-full px-4 py-2 border rounded-full" required>

                <input type="text" name="username" placeholder="Username" value="{{ old('username') }}"
                    class="w-full px-4 py-2 border rounded-full" required>

                <input type="password" name="password" placeholder="Password"
                    class="w-full px-4 py-2 border rounded-full" required>

                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password"
                    class="w-full px-4 py-2 border rounded-full" required>

               <input type="hidden" name="role" value="pegawai">

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-full font-semibold hover:bg-blue-700">
                    Register
                </button>
            </form>

            <p class="mt-4 text-sm text-center text-gray-600">
                Sudah punya akun? <a href="{{ route('login') }}"
                    class="text-blue-700 font-semibold hover:underline">Login di sini</a>
            </p>
        </div>
    </div>

</body>

</html>