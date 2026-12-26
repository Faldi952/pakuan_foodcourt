@extends('landing.layout')
@section('title', 'Info Event - Pakuan Food Court')

@section('content')

    <!-- Header Section 3D -->
    <div class="sewa-header-3d">
        <div class="header-grid-bg"></div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="header-content text-center reveal">
                <span class="sewa-badge">
                    <i class="bi bi-calendar-event me-2"></i>Jadwal Kegiatan
                </span>
                <h1 class="sewa-title-script" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(3rem, 7vw, 4.8rem); color: var(--text-primary) !important; text-shadow: none;">
                    Info & Jadwal <span style="font-family: 'Playfair Display', serif; font-style: italic; font-weight: 500; color: var(--primary); text-transform: none;">Event</span>
                </h1>
                <p class="sewa-subtitle">
                    Temukan berbagai kegiatan seru di Pakuan Food Court. Anda juga dapat mengajukan event organisasi atau komunitas Anda di sini.
                </p>
                
                <div class="mt-4">
                    <button class="btn-hero-3d" data-bs-toggle="modal" data-bs-target="#eventModal">
                        <span><i class="bi bi-plus-circle me-2"></i>Ajukan Event Baru</span>
                    </button>
                </div>
            </div>
        </div>
        <div class="header-orb orb-s1"></div>
        <div class="header-orb orb-s2"></div>
    </div>

    <!-- Event List Section -->
    <div class="container py-5 mt-4">
        
        @if(session('success'))
            <div class="alert alert-success bg-success bg-opacity-10 text-success border-success border-opacity-25 mb-5 reveal">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-danger border-opacity-25 mb-5 reveal">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-danger border-opacity-25 mb-5 reveal">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="text-center mb-5 reveal">
            <h2 class="section-title-3d">Riwayat & Jadwal Mendatang</h2>
            <div class="title-line-3d mx-auto"></div>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse($events as $event)
                <div class="col-lg-4 col-md-6 reveal">
                    <div class="event-card-3d h-100">
                        <div class="event-date-badge">
                            <span class="day">{{ \Carbon\Carbon::parse($event->tanggal_event)->format('d') }}</span>
                            <span class="month">{{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('M') }}</span>
                        </div>
                        <div class="event-body-3d">
                            <div class="event-asal">
                                <i class="bi bi-tag-fill me-1"></i> {{ $event->asal_event }}
                            </div>
                            <h3 class="event-name">{{ $event->nama_event }}</h3>
                            
                            <ul class="event-details list-unstyled">
                                <li>
                                    <i class="bi bi-clock"></i> 
                                    {{ \Carbon\Carbon::parse($event->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($event->jam_selesai)->format('H:i') }}
                                </li>
                                <li>
                                    <i class="bi bi-person"></i> PIC: {{ $event->pic }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 reveal">
                    <div class="glass-card d-inline-block p-5 rounded-4">
                        <i class="bi bi-calendar-x text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-dark-bold">Belum ada jadwal event</h4>
                        <p class="text-muted">Jadilah yang pertama mengadakan event di Pakuan Food Court!</p>
                        <button class="btn btn-outline-primary mt-3" data-bs-toggle="modal" data-bs-target="#eventModal">Ajukan Sekarang</button>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- MODAL PENGAJUAN EVENT -->
    <div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-3d border-0 overflow-hidden" style="background: #ffffff;">
                <div class="modal-header border-0 p-4" style="background: rgba(81, 22, 208, 0.08); border-bottom: 1px solid rgba(81, 22, 208, 0.15) !important;">
                    <div>
                        <h4 class="modal-title fw-black text-dark-bold uppercase tracking-tighter">Form Pengajuan Event</h4>
                        <p class="text-muted small mb-0">Lengkapi data di bawah untuk mendaftarkan kegiatan Anda.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <form action="{{ route('event.store') }}" method="POST">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-dark-bold">Asal Event</label>
                                <select class="form-select bg-dark border-secondary text-white" name="asal_event" required>
                                    <option value="">-- Pilih Asal --</option>
                                    <option value="Kampus Universitas Pakuan">Kampus Universitas Pakuan</option>
                                    <option value="Eksternal">Eksternal</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white-50">Nama Event</label>
                                <input type="text" class="form-control bg-dark border-secondary text-white" name="nama_event" required placeholder="Contoh: BEM Festival">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label text-white-50">Tanggal Event</label>
                                <input type="text" class="form-control bg-dark border-secondary text-white" id="tanggal_event" name="tanggal_event" required placeholder="Pilih Tanggal">
                                <small class="text-muted">Tanggal yang pudar berarti sudah dibooking.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white-50">Jam Mulai</label>
                                <input type="time" class="form-control bg-dark border-secondary text-white" name="jam_mulai" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white-50">Jam Selesai</label>
                                <input type="time" class="form-control bg-dark border-secondary text-white" name="jam_selesai" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white-50">Nama PIC</label>
                                <input type="text" class="form-control bg-dark border-secondary text-white" name="pic" required placeholder="Nama Penanggung Jawab">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-white-50">No. WhatsApp</label>
                                <input type="text" class="form-control bg-dark border-secondary text-white" name="no_whatsapp" required placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-top border-secondary text-end">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #5116d0, #4e0ccc); border: none; border-radius: 9999px;">Kirim Pengajuan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Flatpickr for Date Input -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch('{{ route('event.booked_dates') }}')
                .then(response => response.json())
                .then(bookedDates => {
                    flatpickr("#tanggal_event", {
                        minDate: "today",
                        disable: bookedDates,
                        dateFormat: "Y-m-d",
                    });
                })
                .catch(error => console.error('Error fetching booked dates:', error));
        });
    </script>

    @push('styles')
    <style>
        /* ========== SEWA HEADER 3D (Reused for consistent styling) ========== */
        .sewa-header-3d {
            padding: 4rem 0 7rem;
            background: radial-gradient(ellipse at 50% 30%, rgba(108, 71, 255, 0.08) 0%, transparent 50%), var(--bg-dark);
            position: relative;
            overflow: hidden;
        }

        .header-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(108, 71, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(108, 71, 255, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 70%);
            -webkit-mask-image: radial-gradient(ellipse at center, black 30%, transparent 70%);
        }

        .header-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
        }

        .orb-s1 {
            width: 400px;
            height: 400px;
            background: rgba(108, 71, 255, 0.1);
            top: -200px;
            right: -100px;
        }

        .orb-s2 {
            width: 300px;
            height: 300px;
            background: rgba(0, 216, 255, 0.06);
            bottom: -150px;
            left: -100px;
        }

        .sewa-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(108, 71, 255, 0.1);
            border: 1px solid rgba(108, 71, 255, 0.2);
            color: #8b6dff;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .sewa-title {
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 16px;
            letter-spacing: -0.03em;
            color: #fff;
        }

        .sewa-title-script {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(3rem, 7vw, 4.8rem);
            line-height: 1.15;
            margin-bottom: 14px;
            color: var(--text-primary) !important;
            letter-spacing: -0.01em;
            text-shadow: none;
        }

        .sewa-subtitle {
            font-size: 1.1rem;
            color: #94a3b8;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #6c47ff, #00d8ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ========== EVENT CARD 3D ========== */
        .event-card-3d {
            background: #ffffff;
            border: 1px solid rgba(81, 22, 208, 0.14);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 16px 40px rgba(81, 22, 208, 0.08);
            position: relative;
            transition: all 0.3s ease;
        }

        .event-card-3d::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #5116d0, #006d37);
            opacity: 0;
            transition: opacity 0.3s;
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
        }

        .event-card-3d:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1), 0 0 15px rgba(81, 22, 208, 0.2);
            border-color: rgba(81, 22, 208, 0.4);
        }
        
        .event-card-3d:hover::before {
            opacity: 1;
        }

        .event-date-badge {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: linear-gradient(135deg, rgba(81, 22, 208, 0.1), rgba(0, 109, 55, 0.1));
            border: 1px solid rgba(81, 22, 208, 0.3);
            border-radius: 12px;
            width: 60px;
            height: 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .event-date-badge .day {
            font-size: 1.4rem;
            font-weight: 800;
            color: #fff;
            line-height: 1;
        }
        
        .event-date-badge .month {
            font-size: 0.75rem;
            font-weight: 600;
            color: #5116d0;
            text-transform: uppercase;
        }

        .event-asal {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #006d37;
            font-weight: 600;
            margin-bottom: 10px;
            display: inline-block;
            background: rgba(0, 109, 55, 0.1);
            padding: 4px 10px;
            border-radius: 4px;
        }

        .event-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 1rem;
            padding-right: 70px; /* space for date badge */
        }

        .event-details {
            margin: 0;
            padding: 1rem 0 0;
            border-top: 1px dashed rgba(255, 255, 255, 0.1);
        }

        .event-details li {
            color: #94a3b8;
            font-size: 0.9rem;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }
        
        .event-details li i {
            color: #5116d0;
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }

        /* ========== MODAL 3D ========== */
        .modal-content-3d {
            background: var(--bg-dark);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
    </style>
    @endpush

@endsection
