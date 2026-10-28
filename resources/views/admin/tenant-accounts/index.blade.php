@extends('layouts.admin')

@section('title', 'Akun Tenant')

@section('content')

    <!-- Header -->
    <header class="bg-white shadow-md p-4 rounded-lg flex justify-between items-center border border-gray-200 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
            <span class="mr-2">🔑</span> Akun Tenant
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
            <li class="text-gray-800 font-medium">Akun Tenant</li>
        </ol>
    </nav>

    <!-- Alert -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 relative">
            <span>{{ session('success') }}</span>
            <button class="absolute top-1 right-2 text-green-700" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <!-- Add Button -->
    <div class="mb-6">
        <a href="{{ route('admin.tenant-accounts.create') }}"
           class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 rounded-lg hover:from-blue-600 hover:to-blue-700 flex items-center w-fit transition-all duration-300 shadow hover:shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            + Tambah Akun Tenant
        </a>
    </div>

    <!-- Table Container -->
    <div class="bg-white p-4 rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">No.</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama Tenant</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($accounts as $account)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 max-w-xs truncate"
                            title="{{ optional($account->tenantMasuk)->nama_tenant ?? '-' }}">
                            {{ optional($account->tenantMasuk)->nama_tenant ?? 'Tenant Tidak Ditemukan' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                @if($account->status === 'aktif')
                                    bg-green-100 text-green-800
                                @else
                                    bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($account->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <a href="{{ route('admin.tenant-accounts.edit', $account) }}"
                               class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                Edit
                            </a>
                            |
                            <form action="{{ route('admin.tenant-accounts.destroy', $account) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus akun {{ optional($account->tenantMasuk)->nama_tenant ?? 'ini' }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-500">
                                <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <p class="text-lg font-medium">Tidak ada akun tenant</p>
                                <p class="mt-1 text-sm">Buat akun tenant untuk tenant yang aktif.</p>
                                <a href="{{ route('admin.tenant-accounts.create') }}"
                                   class="mt-3 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors">
                                    Buat Akun
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($accounts->hasPages())
            <div class="mt-4 px-4">
                {{ $accounts->links() }}
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="mt-8 text-center text-gray-500 text-sm py-4 border-t border-gray-200">
        <p>&copy; {{ date('Y') }} Pakuan Food Court Admin Panel</p>
    </footer>

@endsection
