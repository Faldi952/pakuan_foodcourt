@extends('layouts.admin')

@section('title', 'Manajemen Sistem')

@section('content')
<div class="page-header">
    <div>
        <h1>Manajemen Sistem</h1>
        <p>Kelola pengguna dan hak akses modul per Individu User.</p>
    </div>
    <div class="filter-tabs" id="main-tabs">
        <button class="filter-tab active" onclick="switchTab('users')">Daftar User</button>
        <button class="filter-tab" onclick="switchTab('features')">Hak Akses User (Matrix)</button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <svg style="width:20px;height:20px" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

<!-- TAB: USERS -->
<div id="tab-users" class="tab-content">
    <div style="display: flex; justify-content: flex-end; margin-bottom: 20px">
        <a href="{{ route('admin.users.create') }}" class="btn-primary">
            <svg style="width:18px;height:18px" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah User
        </a>
    </div>

    <div class="card-3d">
        <div style="padding: 24px; overflow-x: auto;">
            <table class="table-3d">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat Pada</th>
                        <th style="text-align: center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:12px">
                                <div style="width:36px;height:36px;border-radius:10px;background:var(--accent);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span style="font-weight:600">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge @if($user->role == 'admin') badge-danger @elseif($user->role == 'spv') badge-warning @else badge-info @endif">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div style="display:flex; justify-content:center; gap:8px">
                                <button onclick="openPermissionModal({{ $user->id }}, '{{ $user->name }}')" class="icon-btn icon-btn-purple" title="Hak Akses User">
                                    <svg style="width:16px;height:16px" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </button>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="icon-btn icon-btn-blue" title="Edit">
                                    <svg style="width:16px;height:16px" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                        <svg style="width:16px;height:16px" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TAB: USER FEATURES (MATRIX) -->
<div id="tab-features" class="tab-content hidden">
    <div class="card-3d" style="padding: 24px; overflow-x: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <div style="color: var(--accent); font-weight: 600;">
                <svg style="width:16px;height:16px;vertical-align:middle;margin-right:4px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Matriks Hak Akses Individu (Semua User)
            </div>
            <div style="position: relative; width: 250px;">
                <input type="text" id="featureSearch" placeholder="Cari fitur..." 
                    style="width: 100%; padding: 8px 12px 8px 35px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-main); border-radius: 8px; color: white; font-size: 12px; outline: none;"
                    onkeyup="filterFeatureMatrix()">
                <svg style="width:14px;height:14px;position:absolute;left:12px;top:10px;color:var(--text-muted)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>
        <table class="table-3d">
            <thead>
                <tr>
                    <th style="width: 200px">Modul / Fitur</th>
                    @foreach($users as $user)
                    <th style="text-align: center; font-size: 10px; min-width: 80px;">
                        {{ $user->name }}
                        <div style="font-size: 8px; color: var(--text-muted); font-weight: 400;">({{ $user->role }})</div>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($features as $feature)
                <tr>
                    <td>
                        <div style="font-weight: 600">{{ $feature->name }}</div>
                        <div style="font-size: 10px; color: var(--text-muted)">{{ $feature->slug }}</div>
                    </td>
                    @foreach($users as $user)
                    <td style="text-align: center">
                        <label class="switch">
                            <input type="checkbox" 
                                {{ $user->features->contains('id', $feature->id) ? 'checked' : '' }} 
                                onchange="toggleUserFeatureMatrix({{ $feature->id }}, {{ $user->id }}, this)"
                                @if($user->role == 'admin' && $feature->slug == 'sys-mgmt') disabled checked @endif
                            >
                            <span class="slider round"></span>
                        </label>
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    .tab-content.hidden { display: none; }
    
    /* Switch component */
    .switch {
        position: relative;
        display: inline-block;
        width: 38px;
        height: 20px;
    }

    .switch input { opacity: 0; width: 0; height: 0; }

    .slider {
        position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0;
        background-color: rgba(10, 11, 20, 0.6);
        border: 1px solid var(--dark-border);
        transition: .4s;
    }

    .slider:before {
        position: absolute; content: ""; height: 14px; width: 14px; left: 2px; bottom: 2px;
        background-color: var(--text-muted);
        transition: .4s;
    }

    input:checked + .slider {
        background-color: rgba(16,185,129, 0.15);
        border-color: var(--neon-green);
    }

    input:checked + .slider:before {
        transform: translateX(18px);
        background-color: var(--neon-green);
        box-shadow: 0 0 10px var(--neon-green);
    }

    input:disabled + .slider { opacity: 0.5; cursor: not-allowed; }

    .slider.round { border-radius: 34px; }
    .slider.round:before { border-radius: 50%; }

    /* Modal Backdrop */
    .modal-backdrop {
        position: fixed; inset: 0; background: rgba(0,0,0,0.8);
        backdrop-filter: blur(8px); z-index: 1000;
        display: flex; align-items: center; justify-content: center;
        opacity: 0; pointer-events: none; transition: 0.3s;
    }
    .modal-backdrop.show { opacity: 1; pointer-events: auto; }
</style>

<!-- MODAL PERMISSION PER USER -->
<div id="modal-permission" class="modal-backdrop">
    <div class="card-3d" style="width: 100%; max-width: 600px; padding: 30px">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px">
            <div>
                <h2 style="font-family:var(--font-display),sans-serif">Hak Akses <span id="modal-user-name" style="color:var(--accent)">User</span></h2>
                <p style="font-size: 0.8rem; color: var(--text-muted)">Aktifkan modul khusus untuk user ini (Override Role).</p>
            </div>
            <button onclick="closePermissionModal()" style="background:none; border:none; color:#fff; cursor:pointer">
                <svg style="width:24px;height:24px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div style="max-height: 400px; overflow-y: auto; padding-right: 10px">
            <table class="table-3d">
                <thead>
                    <tr>
                        <th>Nama Fitur</th>
                        <th style="text-align: center">Akses</th>
                    </tr>
                </thead>
                <tbody id="modal-permission-body">
                    <!-- Dinamis via JS -->
                </tbody>
            </table>
        </div>

        <div style="margin-top: 25px; text-align: right">
            <button onclick="closePermissionModal()" class="btn-primary">Selesai</button>
        </div>
    </div>
</div>

<script>
let currentEditingUserId = null;
const userPermissions = {
    @foreach($users as $user)
    "{{ $user->id }}": @json($user->features->pluck('id')),
    @endforeach
};
const allFeatures = @json($features);

function openPermissionModal(userId, userName) {
    currentEditingUserId = userId;
    document.getElementById('modal-user-name').innerText = userName;
    
    const body = document.getElementById('modal-permission-body');
    body.innerHTML = '';

    allFeatures.forEach(feature => {
        const isChecked = userPermissions[userId].includes(feature.id);
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <div style="font-weight:600">${feature.name}</div>
                <div style="font-size:10px; color:var(--text-muted)">${feature.slug}</div>
            </td>
            <td style="text-align:center">
                <label class="switch">
                    <input type="checkbox" ${isChecked ? 'checked' : ''} onchange="toggleUserFeature(${feature.id}, this)">
                    <span class="slider round"></span>
                </label>
            </td>
        `;
        body.appendChild(tr);
    });

    document.getElementById('modal-permission').classList.add('show');
}

function closePermissionModal() {
    document.getElementById('modal-permission').classList.remove('show');
}

function filterFeatureMatrix() {
    const input = document.getElementById('featureSearch');
    const filter = input.value.toLowerCase();
    const table = document.querySelector('.table-3d');
    const tr = table.getElementsByTagName('tr');

    for (let i = 1; i < tr.length; i++) {
        const td = tr[i].getElementsByTagName('td')[0];
        if (td) {
            const textContent = td.textContent || td.innerText;
            if (textContent.toLowerCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

function toggleUserFeatureMatrix(featureId, userId, checkbox) {
    const url = `{{ url('/admin/features/toggle-user') }}`;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            feature_id: featureId,
            user_id: userId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update local state for modal if needed
            if (userPermissions[userId]) {
                if (data.is_active) {
                    if (!userPermissions[userId].includes(featureId)) {
                        userPermissions[userId].push(featureId);
                    }
                } else {
                    userPermissions[userId] = userPermissions[userId].filter(id => id !== featureId);
                }
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal mengubah hak akses user.');
        checkbox.checked = !checkbox.checked;
    });
}

function toggleUserFeature(featureId, checkbox) {
    toggleUserFeatureMatrix(featureId, currentEditingUserId, checkbox);
}

function switchTab(tabId) {
    document.querySelectorAll('#main-tabs .filter-tab').forEach(btn => {
        btn.classList.remove('active');
    });
    // Gunakan find untuk mencari tombol yang diklik berdasarkan teks jika event tidak terdeteksi
    if (event && event.currentTarget) {
        event.currentTarget.classList.add('active');
    }

    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    document.getElementById('tab-' + tabId).classList.remove('hidden');
}
</script>
@endsection
