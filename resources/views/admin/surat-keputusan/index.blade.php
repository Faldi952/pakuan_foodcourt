@extends('layouts.admin')
@section('title', 'Daftar Surat Keputusan')
@section('content')

<div class="page-header">
    <div>
        <h1>Daftar Surat Keputusan</h1>
        <p>Riwayat Surat Keputusan Tenant Keluar</p>
    </div>
    <div>
        <a href="{{ route('admin.surat-keputusan.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Surat Keputusan
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card-3d">
    <div class="overflow-x-auto">
        <table class="table-3d">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Tenant</th>
                    <th>Kode Tenant</th>
                    <th>Alasan Keluar</th>
                    <th>Nominal Piutang</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($surats as $index => $sk)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="font-medium">{{ $sk->tenantMasuk->nama_tenant ?? '-' }}</div>
                        <div class="text-xs text-muted">{{ $sk->tenantMasuk->nama_pemilik ?? '-' }}</div>
                    </td>
                    <td><span class="badge badge-info">{{ $sk->tenantMasuk->kode_tenant ?? '-' }}</span></td>
                    <td>{{ Str::limit($sk->alasan_keluar, 50) }}</td>
                    <td>Rp {{ number_format($sk->nominal_piutang, 0, ',', '.') }}</td>
                    <td>{{ $sk->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <div style="display: flex; gap: 6px;">
                            <a href="{{ route('admin.surat-keputusan.show', $sk->id) }}" class="icon-btn icon-btn-blue" title="Lihat">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('admin.surat-keputusan.print', $sk->id) }}" target="_blank" class="icon-btn icon-btn-amber" title="Print">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            </a>
                            <form action="{{ route('admin.surat-keputusan.destroy', $sk->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus SK ini?');" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-8">Belum ada data Surat Keputusan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
