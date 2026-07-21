<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masukkan PIN Rahasia</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <style>
        body { 
            background: linear-gradient(135deg, #0f172a, #1e293b); 
            font-family: system-ui, -apple-system, sans-serif; 
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

<div class="bg-white p-8 rounded-3xl shadow-2xl w-full max-w-sm text-center border-t-8 border-indigo-500 relative overflow-hidden">
    <!-- Glow effect -->
    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-32 h-32 bg-indigo-500 rounded-full blur-3xl opacity-20 -z-10 mt-[-50px]"></div>

    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
        <svg class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
    </div>

    <h2 class="text-2xl font-extrabold text-gray-800 mb-2" style="font-family: 'Space Grotesk', sans-serif;">Area Terproteksi</h2>
    <p class="text-xs text-gray-500 font-medium mb-6">Tautan ini dilindungi. Masukkan PIN Sakti untuk melanjutkan.</p>

    @if(session('error'))
        <div class="bg-red-50 text-red-600 text-sm p-3 rounded-xl mb-6 font-bold border border-red-200 shadow-sm animate-bounce">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('magic.verify', $link->token) }}" method="POST">
        @csrf
        <div class="mb-6">
            <input type="password" name="pin" placeholder="••••" required autofocus
                class="w-full text-center tracking-[1em] text-3xl font-bold bg-gray-50 border-2 border-gray-200 rounded-xl py-4 focus:outline-none focus:border-indigo-500 focus:bg-white transition shadow-sm" maxlength="10">
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold py-4 rounded-xl shadow-lg transform transition hover:-translate-y-1">
            Buka Kunci Tautan ➔
        </button>
    </form>
</div>

</body>
</html>
