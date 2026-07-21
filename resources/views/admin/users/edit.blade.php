@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit User: {{ $user->name }}</h1>
        <p>Perbarui informasi user atau hak akses mereka.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn-secondary">
        <svg style="width:18px;height:18px" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
</div>

<div style="max-width: 600px; margin: 0 auto">
    <div class="card-3d">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" style="padding: 32px">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 20px">
                <label style="display:block; font-size:12px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:8px">Nama Lengkap</label>
                <input type="text" name="name" class="input-3d @error('name') border-red-500 @enderror" value="{{ old('name', $user->name) }}" required>
                @error('name') <p style="color:#f87171; font-size:12px; margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom: 20px">
                <label style="display:block; font-size:12px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:8px">Alamat Email</label>
                <input type="email" name="email" class="input-3d @error('email') border-red-500 @enderror" value="{{ old('email', $user->email) }}" required>
                @error('email') <p style="color:#f87171; font-size:12px; margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom: 20px">
                <label style="display:block; font-size:12px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:8px">Role / Hak Akses</label>
                <select name="role" class="input-3d @error('role') border-red-500 @enderror" required>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin (Full Access)</option>
                    <option value="mo" {{ old('role', $user->role) == 'mo' ? 'selected' : '' }}>Marketing Officer</option>
                    <option value="gm" {{ old('role', $user->role) == 'gm' ? 'selected' : '' }}>General Manager</option>
                    <option value="spv" {{ old('role', $user->role) == 'spv' ? 'selected' : '' }}>Supervisor</option>
                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Staff / User</option>
                </select>
                @error('role') <p style="color:#f87171; font-size:12px; margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom: 8px">
                <label style="display:block; font-size:12px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:8px">Password Baru (Kosongkan jika tidak ingin diubah)</label>
            </div>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom: 24px">
                <div>
                    <input type="password" name="password" class="input-3d @error('password') border-red-500 @enderror" placeholder="••••••••">
                </div>
                <div>
                    <input type="password" name="password_confirmation" class="input-3d" placeholder="Konfirmasi ••••••••">
                </div>
            </div>
            @error('password') <p style="color:#f87171; font-size:12px; margin-top:-16px; margin-bottom:16px">{{ $message }}</p> @enderror

            <div style="display:flex; justify-content:flex-end; gap:12px">
                <button type="submit" class="btn-primary" style="width:100%; justify-content:center">
                    Update User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
