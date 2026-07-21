@extends('layouts.admin')

@section('title', 'Jadwal Event')

@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Jadwal Event</h1>
        <p>Kelola semua pendaftaran event di Food Court.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card-3d p-4">
    <div class="table-responsive">
        <table class="table-3d">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Asal Event</th>
                    <th>Nama Event</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>PIC</th>
                    <th>No WhatsApp</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge badge-purple">{{ $event->asal_event }}</span></td>
                    <td class="font-bold">{{ $event->nama_event }}</td>
                    <td>{{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($event->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($event->jam_selesai)->format('H:i') }}</td>
                    <td>{{ $event->pic }}</td>
                    <td>
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $event->no_whatsapp) }}" target="_blank" class="badge badge-success">
                            {{ $event->no_whatsapp }}
                        </a>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('admin.jadwal-event.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada jadwal event yang didaftarkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
