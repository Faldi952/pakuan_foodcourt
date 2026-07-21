@extends('layouts.admin')

@section('title', 'Edit Akun Tenant')

@section('content')

    <!-- Header -->
    <header class="bg-white shadow-md p-4 rounded-lg flex justify-between items-center border border-gray-200 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
            <span class="mr-2">✏️</span> Edit Akun Tenant
        </h1>
        <div class="flex items-center space-x-4">
            <div class="flex items-center space-x-2 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-200">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
                     alt="User Avatar" class="h-8 w-8 rounded-full shadow">
                <div class="leading-tight min-w-0">
                    <p class="block text-sm font-semibold text-gray-700 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                @csrf
                <button type="submit"
                        class="p-2 rounded-full hover:bg-red-100 transition-colors duration-200 group"
                        title="Logout">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5 text-gray-600 group-hover:text-red-600 transition-colors duration-200"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-600 mb-6">
        <ol class="flex items-center space-x-1">
            <li><a href="{{ route('admin.dashboard') }}" class="text-blue-500 hover:underline">Dashboard</a></li>
            <li class="flex items-center">
                <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </li>
            <li><a href="{{ route('admin.tenant-accounts.index') }}" class="text-blue-500 hover:underline">Akun Tenant</a></li>
            <li class="flex items-center">
                <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </li>
            <li class="text-gray-800 font-medium">Edit</li>
        </ol>
    </nav>

    <!-- Alert -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 relative">
            <strong class="font-bold">Error!</strong>
            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button class="absolute top-1 right-2 text-red-700" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white p-6 rounded-xl shadow border border-gray-200 max-w-2xl">
        <h2 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">
            Edit Akun: <span class="text-blue-600">{{ $tenantAccount->tenantMasuk->nama_tenant }}</span>
        </h2>

        <form method="POST" action="{{ route('admin.tenant-accounts.update', $tenantAccount) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama Tenant -->
            <div>
                <label for="tenant_masuk_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Tenant <span class="text-red-500">*</span>
                </label>
                <select id="tenant_masuk_id" name="tenant_masuk_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        required>
                    <option value="">-- Pilih Tenant --</option>
                    @foreach($availableTenants as $tenant)
                        <option value="{{ $tenant->id }}"
                            {{ old('tenant_masuk_id', $tenantAccount->tenant_masuk_id) == $tenant->id ? 'selected' : '' }}>
                            {{ $tenant->nama_tenant }}
                        </option>
                    @endforeach
                </select>
                @error('tenant_masuk_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password (Opsional) -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Password Baru <span class="text-gray-500">(Kosongkan jika tidak diubah)</span>
                </label>
                <input type="password" id="password" name="password"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                       placeholder="Minimal 6 karakter">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                    Konfirmasi Password Baru
                </label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                       placeholder="Ulangi password baru">
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Status Akun <span class="text-red-500">*</span>
                </label>
                <div class="flex space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="status" value="aktif"
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500"
                               {{ old('status', $tenantAccount->status) == 'aktif' ? 'checked' : '' }}
                               required>
                        <span class="ml-2 text-sm text-gray-700">Aktif</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="status" value="nonaktif"
                               class="h-4 w-4 text-red-600 focus:ring-red-500"
                               {{ old('status', $tenantAccount->status) == 'nonaktif' ? 'checked' : '' }}
                               required>
                        <span class="ml-2 text-sm text-gray-700">Nonaktif</span>
                    </label>
                </div>
                @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="flex space-x-3 pt-4">
                <button type="submit"
                        class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-5 py-2.5 rounded-lg hover:from-blue-600 hover:to-blue-700 flex items-center transition-all duration-300 shadow hover:shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Perbarui Akun
                </button>
                <a href="{{ route('admin.tenant-accounts.index') }}"
                   class="bg-gray-200 text-gray-800 px-5 py-2.5 rounded-lg hover:bg-gray-300 flex items-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <footer class="mt-8 text-center text-gray-500 text-sm py-4 border-t border-gray-200">
        <p>&copy; {{ date('Y') }} Pakuan Food Court Admin Panel</p>
    </footer>

@endsection
