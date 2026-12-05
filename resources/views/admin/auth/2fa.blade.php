<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi 2FA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 h-screen flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg p-8 w-full max-w-md">
        <h1 class="text-xl font-bold text-center mb-2">🔒 Verifikasi Dua Langkah</h1>
        <p class="text-gray-500 text-sm text-center mb-6">Masukkan kode 6 digit dari aplikasi authenticator Anda.</p>
        
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/admin/two-factor-challenge">
            @csrf
            <input type="text" name="code" placeholder="123456" maxlength="6" required
                   class="w-full text-center text-2xl tracking-widest px-3 py-3 border rounded mb-4 focus:outline-none focus:ring focus:border-green-500">
            <button type="submit" 
                    class="w-full bg-green-700 text-white py-2 rounded hover:bg-green-800 transition">
                Verifikasi
            </button>
        </form>
    </div>
</body>
</html>