@extends('layouts.admin')

@section('title', 'Manajemen Fitur')

@section('content')
<div class="page-header">
    <div>
        <h1>Manajemen Fitur</h1>
        <p>Aktifkan atau matikan modul sistem secara global.</p>
    </div>
</div>

<div class="card-3d" style="padding: 24px">
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px">
        @foreach($features as $feature)
        <div class="stat-card" style="display: flex; flex-direction: column; justify-content: space-between">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px">
                <div>
                    <h3 style="font-family:var(--font-display), sans-serif; font-size: 1.1rem; font-weight: 700; color:var(--text-main)">{{ $feature->name }}</h3>
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px">{{ $feature->description }}</p>
                </div>
                <div class="feature-toggle" data-id="{{ $feature->id }}">
                    <label class="switch">
                        <input type="checkbox" {{ $feature->is_active ? 'checked' : '' }} onchange="toggleFeature({{ $feature->id }})">
                        <span class="slider round"></span>
                    </label>
                </div>
            </div>
            
            <div style="display: flex; align-items: center; gap: 8px">
                <span id="status-badge-{{ $feature->id }}" class="badge {{ $feature->is_active ? 'badge-success' : 'badge-danger' }}">
                    {{ $feature->is_active ? 'Aktif' : 'Non-Aktif' }}
                </span>
                <span style="font-size: 10px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em">Slug: {{ $feature->slug }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    /* Switch component */
    .switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
    }

    .switch input { 
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(10, 11, 20, 0.6);
        border: 1px solid var(--dark-border);
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: var(--text-muted);
        transition: .4s;
    }

    input:checked + .slider {
        background-color: rgba(16,185,129, 0.15);
        border-color: var(--neon-green);
    }

    input:checked + .slider:before {
        transform: translateX(20px);
        background-color: var(--neon-green);
        box-shadow: 0 0 10px var(--neon-green);
    }

    .slider.round {
        border-radius: 34px;
    }

    .slider.round:before {
        border-radius: 50%;
    }
</style>

<script>
function toggleFeature(id) {
    const url = `{{ url('/admin/features') }}/${id}/toggle`;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const badge = document.getElementById(`status-badge-${id}`);
            if (data.is_active) {
                badge.className = 'badge badge-success';
                badge.innerText = 'Aktif';
            } else {
                badge.className = 'badge badge-danger';
                badge.innerText = 'Non-Aktif';
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal mengubah status fitur.');
    });
}
</script>
@endsection
