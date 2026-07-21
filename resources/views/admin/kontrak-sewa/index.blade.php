@extends('layouts.admin')

@section('title', 'Daftar Kontrak Sewa')

@section('content')
<header class="bg-white shadow-sm p-4 flex justify-between items-center rounded-lg mb-6">
    <h1 class="text-xl font-bold text-gray-800">Daftar Kontrak Sewa Digital</h1>
    <div class="flex items-center space-x-4">
        <div class="flex flex-col text-right">
            <span class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</span>
            <span class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</span>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="text-gray-600 hover:text-red-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </button>
        </form>
    </div>
</header>

<div class="mt-6 text-sm text-gray-600">
    <span class="text-gray-400">Dashboards /</span>
    <span class="text-gray-600">Kontrak Sewa</span>
</div>

@if(session('success'))
<div class="mt-4 bg-green-100 text-green-800 p-3 rounded-lg text-sm border border-green-200">
    {{ session('success') }}
</div>
@endif

<div class="mt-4">
    <a href="{{ route('admin.kontrak-sewa.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition shadow-md inline-block">+ Buat Kontrak Baru</a>
</div>

<div class="mt-6 bg-white p-4 rounded-lg shadow overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No.</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tenant</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Masa Sewa</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($kontrak as $item)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ $item->tenantMasuk->nama_tenant }}</div>
                    <div class="text-xs text-gray-500">{{ $item->tenantMasuk->kode_tenant }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }} -
                    {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $item->keterangan ?? '-' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                    <!-- Tombol Lihat Kontrak Digital -->
                    <a href="{{ route('admin.kontrak-sewa.show', $item) }}" class="text-green-600 hover:text-green-900 bg-green-50 px-2 py-1 rounded">Lihat Kontrak</a>

                    <a href="{{ route('admin.kontrak-sewa.edit', $item) }}" class="text-blue-600 hover:text-blue-900">Edit</a>

                    <form action="{{ route('admin.kontrak-sewa.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kontrak ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada kontrak yang dibuat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
