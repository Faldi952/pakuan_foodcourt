<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Tenant - Pakuan Food Court</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            500: '#1d4ed8',
                            600: '#1e40af',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.3);
            border-color: #3b82f6;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-center">
            <div class="flex justify-center mb-4">
                <div class="bg-white/20 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-white">Login Tenant</h1>
            <p class="text-blue-100 mt-1">Pakuan Food Court Management</p>
        </div>

        <!-- Form -->
        <div class="p-6">
            @if ($errors->any())
                <div class="mb-5 bg-red-50 text-red-700 text-sm p-3 rounded-lg border border-red-200">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('tenant.login.submit') }}">
                @csrf

                <div class="mb-5">
                    <label for="nama_tenant" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Tenant <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="nama_tenant"
                        name="nama_tenant"
                        value="{{ old('nama_tenant') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                        placeholder="Contoh: Bakso Pak Joko"
                    >
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition"
                        placeholder="••••••••"
                    >
                </div>

                <div class="flex items-center justify-between mb-5">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="remember" class="rounded text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-300 shadow-md hover:shadow-lg"
                >
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-gray-200 text-center">
                <p class="text-sm text-gray-600">
                    Belum punya akun? Hubungi <span class="font-medium text-blue-600">Admin Food Court</span>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-6 py-3 text-center border-t border-gray-200">
            <p class="text-xs text-gray-500">
                &copy; {{ date('Y') }} Pakuan Food Court. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
