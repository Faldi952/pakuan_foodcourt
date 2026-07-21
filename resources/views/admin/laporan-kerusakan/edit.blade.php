@extends('layouts.admin')

@section('title', 'Edit Laporan Kerusakan')

@section('content')

@if ($errors->any())
    <div class="alert alert-error">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>Mohon periksa kembali form Anda.</span>
    </div>
@endif

<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.laporan-kerusakan.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='var(--text-muted)'">Laporan Kerusakan</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Edit Data</span>
        </div>
        <h1>Koreksi Laporan <span style="color:#818cf8">{{ $laporanKerusakan->kode_laporan }}</span></h1>
        <p>Pastikan data kerusakan dan dokumentasi sudah sesuai.</p>
    </div>
</div>

<div class="card-3d" style="padding:32px">
    <form method="POST" action="{{ route('admin.laporan-kerusakan.update', $laporanKerusakan) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:32px">
            
            {{-- DATA DASAR --}}
            <div style="display:flex;flex-direction:column;gap:20px">
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-muted);margin-bottom:8px">Kode Laporan</label>
                    <input type="text" value="{{ $laporanKerusakan->kode_laporan }}" readonly class="input-3d" style="background:rgba(255,255,255,0.02);color:var(--text-muted)">
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-muted);margin-bottom:8px">Tanggal Rusak</label>
                    <input type="text" value="{{ $laporanKerusakan->tanggal_rusak->format('d F Y') }}" readonly class="input-3d" style="background:rgba(255,255,255,0.02);color:var(--text-muted)">
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Kerusakan</label>
                    <input type="text" name="nama_kerusakan" value="{{ old('nama_kerusakan', $laporanKerusakan->nama_kerusakan) }}" required class="input-3d">
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Lokasi Kerusakan</label>
                    <input type="text" name="lokasi_kerusakan" value="{{ old('lokasi_kerusakan', $laporanKerusakan->lokasi_kerusakan) }}" required class="input-3d">
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Ketersediaan Barang</label>
                    <select name="status_barang" required class="input-3d">
                        <option value="tersedia" {{ old('status_barang', $laporanKerusakan->status_barang) == 'tersedia' ? 'selected' : '' }}>Tersedia / Ready</option>
                        <option value="tidak_tersedia" {{ old('status_barang', $laporanKerusakan->status_barang) == 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia (Harus Beli)</option>
                        <option value="proses_pembelian" {{ old('status_barang', $laporanKerusakan->status_barang) == 'proses_pembelian' ? 'selected' : '' }}>Sedang Proses Pembelian</option>
                    </select>
                </div>
            </div>

            {{-- PROSES & STATUS --}}
            <div style="display:flex;flex-direction:column;gap:20px">
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Status Proses</label>
                    <select name="status_proses" required class="input-3d" style="font-weight:600">
                        <option value="belum_dikerjakan" {{ old('status_proses', $laporanKerusakan->status_proses) == 'belum_dikerjakan' ? 'selected' : '' }}>🔴 Belum Dikerjakan</option>
                        <option value="proses" {{ old('status_proses', $laporanKerusakan->status_proses) == 'proses' ? 'selected' : '' }}>🟡 Sedang Proses</option>
                        <option value="sudah_dikerjakan" {{ old('status_proses', $laporanKerusakan->status_proses) == 'sudah_dikerjakan' ? 'selected' : '' }}>🟢 Sudah Dikerjakan</option>
                    </select>
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal Pengerjaan Selesai</label>
                    <input type="date" name="tanggal_pengerjaan" value="{{ old('tanggal_pengerjaan', $laporanKerusakan->tanggal_pengerjaan ? $laporanKerusakan->tanggal_pengerjaan->format('Y-m-d') : '') }}" class="input-3d">
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Solusi / Tindakan</label>
                    <textarea name="solusi" rows="4" class="input-3d" style="resize:vertical">{{ old('solusi', $laporanKerusakan->solusi) }}</textarea>
                </div>
            </div>
        </div>

        <div class="glow-divider" style="margin:32px 0"></div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:32px">
            {{-- FOTO SEBELUM --}}
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Foto Sebelum Kerusakan</label>
                @if($laporanKerusakan->foto_sebelum_path)
                    <div style="width:100%;height:180px;border-radius:16px;overflow:hidden;border:1px solid var(--dark-border);margin-bottom:12px">
                        <img src="{{ Storage::url($laporanKerusakan->foto_sebelum_path) }}" style="width:100%;height:100%;object-fit:cover">
                    </div>
                @endif
                <input type="file" name="foto_sebelum" accept="image/*" capture="environment" class="input-3d" style="padding:8px">
                <p style="font-size:10px;color:var(--text-muted);margin-top:6px;font-style:italic">*Pilih file baru untuk mengganti foto lama</p>
            </div>

            {{-- FOTO SESUDAH --}}
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Foto Sesudah Pengerjaan</label>
                @if($laporanKerusakan->foto_setelah_path)
                    <div style="width:100%;height:180px;border-radius:16px;overflow:hidden;border:1px solid var(--dark-border);margin-bottom:12px">
                        <img src="{{ Storage::url($laporanKerusakan->foto_setelah_path) }}" style="width:100%;height:100%;object-fit:cover">
                    </div>
                @else
                    <div style="width:100%;height:180px;border-radius:16px;border:2px dashed var(--dark-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);background:rgba(10,11,20,0.4);margin-bottom:12px;font-size:0.85rem">
                        Belum ada foto sesudah
                    </div>
                @endif
                <input type="file" name="foto_setelah" accept="image/*" capture="environment" class="input-3d" style="padding:8px">
            </div>
        </div>

        <div style="margin-top:24px">
            <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Catatan Tambahan</label>
            <textarea name="keterangan" rows="3" class="input-3d" style="resize:vertical">{{ old('keterangan', $laporanKerusakan->keterangan) }}</textarea>
        </div>

        <div class="glow-divider" style="margin:32px 0"></div>

        <div style="display:flex;justify-content:flex-end;gap:12px">
            <a href="{{ route('admin.laporan-kerusakan.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
            <button type="submit" class="btn-primary" style="padding:12px 32px">Update Laporan</button>
        </div>
    </form>
</div>
@endsection
