<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-500 to-cyan-500 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-xl shadow-lg flex overflow-hidden max-w-4xl w-full">

        <!-- Bagian Gambar (Kiri) -->
        <div class="w-1/2 hidden md:flex items-center justify-center bg-white">
            <img src="{{ asset('icons/imga1.png') }}" alt="Ilustrasi Login" class="max-w-[60%] h-auto">
        </div>

        <!-- Form Login (Kanan) -->
        <div class="w-full md:w-1/2 p-8">
            <h2 class="text-sm text-gray-600">Selamat Datang!</h2>
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Silahkan Login</h1>

            @if(session('error'))
                <div class="mb-4 text-red-600">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="mb-4 text-red-600">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <input type="text" name="username" placeholder="Username"
                    class="w-full px-4 py-2 border rounded-full focus:outline-none focus:ring" required>

                <input type="password" name="password" placeholder="Password"
                    class="w-full px-4 py-2 border rounded-full focus:outline-none focus:ring" required>

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-full font-semibold hover:bg-blue-700">
                    Login
                </button>
            </form>
        </div>
    </div>

</body>

</html>