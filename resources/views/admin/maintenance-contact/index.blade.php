@extends('layouts.admin')

@section('title', 'Kontak Maintenance')

@section('content')

@if(session('success'))
<div class="alert alert-success" style="margin-bottom:20px">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    {{ session('success') }}
</div>
@endif

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted);text-decoration:none">Dashboard</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('admin.laporan-kerusakan.index') }}" style="color:var(--text-muted);text-decoration:none">Laporan Kerusakan</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Kontak Maintenance</span>
        </div>
        <h1>Manajemen <span style="background:linear-gradient(90deg,#C25E28,#0D9488);-webkit-background-clip:text;-webkit-text-fill-color:transparent">Kontak Maintenance</span></h1>
        <p>Atur daftar nomor WhatsApp petugas perbaikan fasilitas.</p>
    </div>
    <div>
        <button onclick="toggleModal('modal-add')" class="btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Kontak
        </button>
    </div>
</div>

<div class="card-3d">
    <div style="overflow-x:auto;padding:8px 16px 16px">
        <table class="table-3d">
            <thead>
                <tr>
                    <th>Nama Petugas</th>
                    <th>Nomor WhatsApp</th>
                    <th>Status</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $contact)
                <tr>
                    <td style="font-weight:700;color:var(--text-main)">{{ $contact->nama }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="width:30px;height:30px;border-radius:8px;background:rgba(16,185,129,0.1);display:flex;align-items:center;justify-content:center">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" style="color:#059669"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </div>
                            <span style="font-weight:600;font-family:monospace">+{{ $contact->no_whatsapp }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $contact->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $contact->is_active ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                    </td>
                    <td style="text-align:center">
                        <div style="display:flex;justify-content:center;gap:6px">
                            <button onclick="editContact({{ json_encode($contact) }})" class="icon-btn icon-btn-amber" title="Edit">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <form action="{{ route('admin.maintenance-contacts.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kontak ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding:60px;text-align:center">
                        <p style="color:var(--text-muted)">Belum ada kontak maintenance.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div id="modal-add" class="modal-backdrop hidden">
    <div class="modal-content card-3d" style="max-width:450px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h2 style="font-family:var(--font-display),sans-serif;font-weight:700">Tambah Kontak</h2>
            <button onclick="toggleModal('modal-add')" style="background:none;border:none;color:var(--text-muted);cursor:pointer">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('admin.maintenance-contacts.store') }}" method="POST">
            @csrf
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:0.75rem;font-weight:600;color:var(--text-muted);margin-bottom:8px">Nama Petugas</label>
                <input type="text" name="nama" class="input-3d" placeholder="Contoh: Budi Maintenance" required>
            </div>
            <div style="margin-bottom:20px">
                <label style="display:block;font-size:0.75rem;font-weight:600;color:var(--text-muted);margin-bottom:8px">Nomor WhatsApp</label>
                <input type="text" name="no_whatsapp" class="input-3d" placeholder="Contoh: 08123456789" required>
                <small style="font-size:10px;color:var(--text-muted);margin-top:4px;display:block">Sistem akan otomatis mengubah format ke 62.</small>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px">
                <button type="button" onclick="toggleModal('modal-add')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan Kontak</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="modal-edit" class="modal-backdrop hidden">
    <div class="modal-content card-3d" style="max-width:450px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h2 style="font-family:var(--font-display),sans-serif;font-weight:700">Edit Kontak</h2>
            <button onclick="toggleModal('modal-edit')" style="background:none;border:none;color:var(--text-muted);cursor:pointer">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="form-edit" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:0.75rem;font-weight:600;color:var(--text-muted);margin-bottom:8px">Nama Petugas</label>
                <input type="text" name="nama" id="edit-nama" class="input-3d" required>
            </div>
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:0.75rem;font-weight:600;color:var(--text-muted);margin-bottom:8px">Nomor WhatsApp</label>
                <input type="text" name="no_whatsapp" id="edit-no" class="input-3d" required>
            </div>
            <div style="margin-bottom:20px;display:flex;align-items:center;gap:10px">
                <input type="checkbox" name="is_active" id="edit-active" value="1">
                <label for="edit-active" style="font-size:0.85rem;font-weight:600;color:var(--text-main)">Kontak Aktif</label>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px">
                <button type="button" onclick="toggleModal('modal-edit')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Update Kontak</button>
            </div>
        </form>
    </div>
</div>

<style>
    .modal-backdrop {
        position: fixed; inset: 0; background: rgba(0,0,0,0.8);
        backdrop-filter: blur(8px); z-index: 100;
        display: flex; align-items: center; justify-content: center;
        padding: 20px; transition: all 0.3s;
    }
    .modal-backdrop.hidden { opacity: 0; pointer-events: none; }
    .modal-content { background: var(--bg-card); padding: 30px; width: 100%; }
</style>

<script>
    function toggleModal(id) {
        document.getElementById(id).classList.toggle('hidden');
    }

    function editContact(contact) {
        document.getElementById('form-edit').action = `/admin/maintenance-contacts/${contact.id}`;
        document.getElementById('edit-nama').value = contact.nama;
        document.getElementById('edit-no').value = contact.no_whatsapp;
        document.getElementById('edit-active').checked = contact.is_active;
        toggleModal('modal-edit');
    }
</script>
@endsection
