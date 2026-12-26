@extends('landing.layout')
@section('title', 'Suara Pengunjung & Saran - Pakuan Food Court')

@section('content')
    <div class="saran-showcase-page">
        {{-- ══════════════ HERO SECTION ══════════════ --}}
        <section class="saran-hero-section">
            <div class="saran-hero-orb orb-1"></div>
            <div class="saran-hero-orb orb-2"></div>
            <div class="container position-relative" style="z-index: 2;">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8 mx-auto text-center">
                        <div class="saran-hero-pill">
                            <i class="bi bi-chat-heart-fill text-warning"></i>
                            <span>SUARA & MASUKAN PENGUNJUNG</span>
                        </div>
                        <h1 class="saran-hero-title">
                            Setiap Masukan Anda Berharga untuk <span class="text-highlight-warm">Kenyamanan Bersama</span>
                        </h1>
                        <p class="saran-hero-desc">
                            Ceritakan pengalaman bersantap Anda di Pakuan Food Court. Baik itu pujian, saran menu baru, kritik fasilitas, hingga kepuasan pelayanan, kami siap mendengar dan terus berbenah.
                        </p>
                        
                        {{-- Trust Badges --}}
                        <div class="d-flex justify-content-center align-items-center gap-3 gap-md-4 flex-wrap mt-4">
                            <div class="saran-trust-badge">
                                <i class="bi bi-shield-check text-success fs-5"></i>
                                <span>Privasi Terjaga</span>
                            </div>
                            <div class="saran-trust-badge">
                                <i class="bi bi-lightning-charge-fill text-warning fs-5"></i>
                                <span>Ditindaklanjuti Manajemen</span>
                            </div>
                            <div class="saran-trust-badge">
                                <i class="bi bi-heart-fill text-danger fs-5"></i>
                                <span>Fokus Kenyamanan Anda</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ══════════════ MAIN CONTENT ══════════════ --}}
        <div class="container saran-content-container pb-5">
            <div class="row g-4 g-xl-5">

                {{-- KOLOM KIRI: FORMULIR INTERAKTIF --}}
                <div class="col-lg-7">
                    <div class="saran-form-card">
                        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom" style="border-color: rgba(81, 22, 208, 0.08) !important;">
                            <div>
                                <h4 class="fw-bold mb-1" style="color: #1e1b4b; letter-spacing: -0.01em;">Tuliskan Masukan Anda</h4>
                                <p class="text-muted small mb-0">Isi formulir di bawah ini dengan lengkap dan santun.</p>
                            </div>
                            <div class="saran-form-icon-wrap">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                        </div>

                        {{-- Alert Success --}}
                        @if (session('success'))
                            <div class="alert border-0 shadow-sm p-4 rounded-4 mb-4" style="background: #ecfdf5; border-left: 5px solid #10b981 !important;">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-check-circle-fill text-success fs-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-success">Terima Kasih!</h6>
                                        <p class="mb-0 small" style="color: #065f46;">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Alert Validation / Security Errors --}}
                        @if ($errors->any())
                            <div class="alert border-0 shadow-sm p-3 rounded-4 mb-4" style="background: #fef2f2; border-left: 5px solid #ef4444 !important;">
                                <div class="fw-bold small text-danger mb-1">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa masukan Anda:
                                </div>
                                <ul class="mb-0 ps-3 small text-danger">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('saran.store') }}" method="POST" id="saranForm">
                            @csrf
                            {{-- Anti-Bot Honeypot & Timestamp Token --}}
                            <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                                <label for="saran_website_url">Website</label>
                                <input type="text" name="website_url" id="saran_website_url" tabindex="-1" autocomplete="off" value="">
                            </div>
                            <input type="hidden" name="_form_started_at" value="{{ $saranGuard['started_at'] ?? '' }}">

                            {{-- INTERACTIVE TOPIC CHIPS --}}
                            <div class="mb-4">
                                <label class="saran-form-label mb-2">
                                    <i class="bi bi-tags-fill me-1 text-primary"></i> Pilih Kategori Masukan (Opsional)
                                </label>
                                <div class="d-flex flex-wrap gap-2" id="topicChips">
                                    <button type="button" class="saran-chip" data-topic="🍽️ Cita Rasa & Kualitas Menu">
                                        🍽️ Menu & Rasa
                                    </button>
                                    <button type="button" class="saran-chip" data-topic="✨ Kebersihan Area & Meja">
                                        ✨ Kebersihan Area
                                    </button>
                                    <button type="button" class="saran-chip" data-topic="🤝 Pelayanan Stan & Kasir">
                                        🤝 Pelayanan Stan
                                    </button>
                                    <button type="button" class="saran-chip" data-topic="💡 Fasilitas & Suasana">
                                        💡 Fasilitas & Meja
                                    </button>
                                    <button type="button" class="saran-chip" data-topic="⚡ Kecepatan Penyajian">
                                        ⚡ Kecepatan Saji
                                    </button>
                                </div>
                            </div>

                            {{-- INTERACTIVE MOOD RATING --}}
                            <div class="mb-4">
                                <label class="saran-form-label mb-2">
                                    <i class="bi bi-emoji-smile-fill me-1 text-warning"></i> Bagaimana Kepuasan Anda? (Opsional)
                                </label>
                                <div class="saran-mood-wrapper">
                                    <button type="button" class="saran-mood-btn" data-mood="😍 Sangat Puas">
                                        <span class="mood-emoji">😍</span>
                                        <span class="mood-text">Sangat Puas</span>
                                    </button>
                                    <button type="button" class="saran-mood-btn" data-mood="😊 Puas">
                                        <span class="mood-emoji">😊</span>
                                        <span class="mood-text">Puas</span>
                                    </button>
                                    <button type="button" class="saran-mood-btn" data-mood="😐 Cukup">
                                        <span class="mood-emoji">😐</span>
                                        <span class="mood-text">Cukup</span>
                                    </button>
                                    <button type="button" class="saran-mood-btn" data-mood="😟 Perlu Perbaikan">
                                        <span class="mood-emoji">😟</span>
                                        <span class="mood-text">Perlu Perbaikan</span>
                                    </button>
                                </div>
                            </div>

                            <div class="row g-3">
                                {{-- NAMA --}}
                                <div class="col-md-6">
                                    <label for="nama" class="saran-form-label">
                                        Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <div class="saran-input-wrap">
                                        <i class="bi bi-person-fill input-icon"></i>
                                        <input type="text" name="nama" id="nama" class="saran-input-field"
                                            placeholder="Contoh: Rian Pratama" required value="{{ old('nama') }}">
                                    </div>
                                    @error('nama')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- NO WHATSAPP --}}
                                <div class="col-md-6">
                                    <label for="no_hp" class="saran-form-label">
                                        No. WhatsApp / HP <span class="text-muted fw-normal small">(Opsional)</span>
                                    </label>
                                    <div class="saran-input-wrap">
                                        <i class="bi bi-whatsapp input-icon text-success"></i>
                                        <input type="tel" name="no_hp" id="no_hp" class="saran-input-field"
                                            placeholder="Contoh: 081234567890" value="{{ old('no_hp') }}">
                                    </div>
                                    @error('no_hp')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- PESAN --}}
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="pesan" class="saran-form-label mb-0">
                                            Pesan Saran, Kritik, atau Pertanyaan <span class="text-danger">*</span>
                                        </label>
                                        <span class="small text-muted" id="charCount">0 karakter</span>
                                    </div>
                                    <div class="saran-textarea-wrap">
                                        <textarea name="pesan" id="pesan" rows="5" class="saran-textarea-field"
                                            placeholder="Ceritakan dengan jelas pengalaman Anda, nama tenant yang dikunjungi (jika ada), atau saran perbaikan fasilitas..."
                                            required oninput="updateCharCount()">{{ old('pesan') }}</textarea>
                                    </div>
                                    <small class="text-muted mt-1 d-block" style="font-size: 0.78rem;">
                                        <i class="bi bi-info-circle me-1"></i> Masukan Anda akan langsung tersimpan ke sistem admin & manajemen Pakuan Food Court.
                                    </small>
                                    @error('pesan')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- VERIFIKASI KEAMANAN ANTI-SPAM --}}
                                <div class="col-12">
                                    <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                        <div class="row align-items-center g-2">
                                            <div class="col-md-7">
                                                <label for="saran_captcha_answer" class="saran-form-label mb-1">
                                                    <i class="bi bi-shield-lock-fill me-1 text-success"></i>
                                                    Verifikasi Keamanan: Berapa hasil <strong>{{ $saranGuard['question'] ?? '4 + 3' }}</strong>? <span class="text-danger">*</span>
                                                </label>
                                                <small class="text-muted d-block" style="font-size: 0.76rem;">Untuk mencegah pengiriman otomatis (spam bot).</small>
                                            </div>
                                            <div class="col-md-5">
                                                <input type="number" name="captcha_answer" id="saran_captcha_answer"
                                                    class="form-control rounded-3" placeholder="Masukkan angka hasil"
                                                    inputmode="numeric" autocomplete="off" required>
                                            </div>
                                        </div>
                                        @error('captcha_answer')
                                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- SUBMIT BUTTON --}}
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn-saran-submit">
                                        <span>Kirim Masukan Sekarang</span>
                                        <i class="bi bi-arrow-right-short fs-4"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- KOLOM KANAN: SIDEBAR KONTAK & EMBED MAP --}}
                <div class="col-lg-5">
                    <div class="saran-sidebar-stack">
                        
                        {{-- KARTU WHATSAPP CEPAT --}}
                        <div class="saran-info-card">
                            <div class="d-flex align-items-start gap-3">
                                <div class="saran-info-icon-box" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="badge rounded-pill px-2.5 py-1 mb-1 fw-bold" style="background: rgba(16, 185, 129, 0.15); color: #059669; font-size: 0.72rem;">
                                        Respon Cepat
                                    </div>
                                    <h6 class="fw-bold mb-1" style="color: #1e1b4b;">Customer Service & Hotline</h6>
                                    <p class="text-muted small mb-2">Butuh bantuan darurat atau respons kilat terkait operasional?</p>
                                    <a href="https://wa.me/6281398082771?text={{ urlencode('Halo Admin Pakuan Food Court, saya ingin bertanya seputar layanan food court.') }}" target="_blank" class="saran-action-link text-success">
                                        <span>Chat WhatsApp 0813-9808-2771</span>
                                        <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- KARTU EMAIL RESMI --}}
                        <div class="saran-info-card">
                            <div class="d-flex align-items-start gap-3">
                                <div class="saran-info-icon-box" style="background: rgba(81, 22, 208, 0.12); color: #5116d0;">
                                    <i class="bi bi-envelope-check-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="badge rounded-pill px-2.5 py-1 mb-1 fw-bold" style="background: rgba(81, 22, 208, 0.15); color: #5116d0; font-size: 0.72rem;">
                                        Administrasi & Kerjasama
                                    </div>
                                    <h6 class="fw-bold mb-1" style="color: #1e1b4b;">Email Manajemen Resmi</h6>
                                    <p class="text-muted small mb-2">Untuk korespondensi formal, proposal kerjasama, dan surat menyurat.</p>
                                    <a href="mailto:pkm.office@unpak.ac.id" class="saran-action-link" style="color: #5116d0;">
                                        <span>pkm.office@unpak.ac.id</span>
                                        <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- KARTU JAM OPERASIONAL --}}
                        <div class="saran-info-card">
                            <div class="d-flex align-items-start gap-3">
                                <div class="saran-info-icon-box" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">
                                    <i class="bi bi-clock-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-1" style="color: #1e1b4b;">Jam Buka & Operasional</h6>
                                    <p class="text-muted small mb-2">Jadwal layanan Food Court dan Kantor Manajemen:</p>
                                    
                                    {{-- Jadwal Food Court --}}
                                    <div class="p-2.5 rounded-3 mb-2" style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.83rem;">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <span class="fw-bold text-dark"><i class="bi bi-shop me-1 text-primary"></i> Pakuan Food Court</span>
                                            <span class="badge bg-success bg-opacity-15 text-success fw-bold px-2 py-0.5">07.00 – 18.00 WIB</span>
                                        </div>
                                        <small class="text-muted d-block" style="font-size: 0.74rem;">Senin – Sabtu (Tanggal Merah Libur)</small>
                                    </div>

                                    {{-- Jadwal Office Management --}}
                                    <div class="p-2.5 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.83rem;">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <span class="fw-bold text-dark"><i class="bi bi-building me-1 text-primary"></i> Office Management</span>
                                            <span class="badge bg-primary bg-opacity-15 text-primary fw-bold px-2 py-0.5">08.00 – 17.00 WIB</span>
                                        </div>
                                        <small class="text-muted d-block" style="font-size: 0.74rem;">Senin – Jumat (Administrasi & Kemitraan)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- EMBED MAP LOKASI --}}
                        <div class="saran-map-card">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.428613470762!2d106.81057867499347!3d-6.593524693399723!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c67e2b1702f1%3A0x67699d45e43a9b9a!2sUniversitas%20Pakuan!5e0!3m2!1sid!2sid!4v1709600000000!5m2!1sid!2sid"
                                width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                            <div class="saran-map-footer">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="map-pin-pulse">
                                        <i class="bi bi-geo-alt-fill text-danger"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold" style="font-size: 0.88rem; color: #1e1b4b;">Gedung Graha Pakuan Siliwangi Lt. 3</h6>
                                        <small class="text-muted">Jl. Pakuan No. 1, Ciheuleut, Kota Bogor</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .saran-showcase-page {
            background: #f8f7fc;
            min-height: 85vh;
        }

        /* Hero Banner */
        .saran-hero-section {
            position: relative;
            overflow: hidden;
            padding: 3.5rem 0 4.5rem;
            background: linear-gradient(135deg, #1e1145 0%, #4c1d95 50%, #064e3b 100%);
            color: #ffffff;
        }

        .saran-hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
        }
        .saran-hero-orb.orb-1 {
            width: 340px; height: 340px;
            background: rgba(245, 158, 11, 0.22);
            top: -100px; right: 10%;
        }
        .saran-hero-orb.orb-2 {
            width: 320px; height: 320px;
            background: rgba(16, 185, 129, 0.22);
            bottom: -120px; left: 8%;
        }

        .saran-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 18px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            margin-bottom: 16px;
            backdrop-filter: blur(8px);
        }

        .saran-hero-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(2rem, 4.2vw, 3rem);
            line-height: 1.2;
            letter-spacing: -0.025em;
            color: #ffffff !important;
            margin-bottom: 14px;
        }

        .saran-hero-desc {
            color: rgba(255, 255, 255, 0.85);
            font-size: 1.02rem;
            line-height: 1.65;
            max-width: 680px;
            margin: 0 auto;
        }

        .saran-trust-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            font-size: 0.84rem;
            font-weight: 600;
            color: #ffffff;
        }

        /* Content Container */
        .saran-content-container {
            margin-top: -1.8rem;
            position: relative;
            z-index: 5;
        }

        /* Formulir Card */
        .saran-form-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 32px 36px;
            border: 1px solid rgba(81, 22, 208, 0.1);
            box-shadow: 0 16px 40px rgba(30, 27, 75, 0.06);
        }
        @media (max-width: 767px) {
            .saran-form-card {
                padding: 24px 20px;
            }
        }

        .saran-form-icon-wrap {
            width: 46px; height: 46px;
            border-radius: 14px;
            background: rgba(81, 22, 208, 0.08);
            color: #5116d0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .saran-form-label {
            font-size: 0.86rem;
            font-weight: 700;
            color: #334155;
            display: block;
            margin-bottom: 6px;
        }

        /* Topic Chips */
        .saran-chip {
            padding: 7px 14px;
            border-radius: 50px;
            background: #f1f5f9;
            border: 1.5px solid transparent;
            font-size: 0.82rem;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .saran-chip:hover {
            background: #e2e8f0;
            color: #1e1b4b;
        }
        .saran-chip.active {
            background: rgba(81, 22, 208, 0.1);
            border-color: #5116d0;
            color: #5116d0;
            font-weight: 700;
        }

        /* Mood Selector */
        .saran-mood-wrapper {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }
        @media (max-width: 575px) {
            .saran-mood-wrapper {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        .saran-mood-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 10px 8px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .saran-mood-btn:hover {
            background: #f1f5f9;
            transform: translateY(-2px);
        }
        .saran-mood-btn.active {
            background: #fffbeb;
            border-color: #f59e0b;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        }
        .mood-emoji {
            font-size: 1.45rem;
            margin-bottom: 2px;
        }
        .mood-text {
            font-size: 0.74rem;
            font-weight: 700;
            color: #475569;
        }
        .saran-mood-btn.active .mood-text {
            color: #b45309;
        }

        /* Inputs */
        .saran-input-wrap {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 4px 14px;
            transition: all 0.2s ease;
        }
        .saran-input-wrap:focus-within {
            background: #ffffff;
            border-color: #5116d0;
            box-shadow: 0 0 0 3px rgba(81, 22, 208, 0.12);
        }
        .saran-input-wrap .input-icon {
            font-size: 1rem;
            color: #64748b;
            margin-right: 10px;
        }
        .saran-input-field {
            width: 100%;
            border: none;
            background: transparent;
            padding: 10px 0;
            font-size: 0.92rem;
            font-weight: 600;
            color: #1e293b;
            outline: none;
        }

        /* Textarea */
        .saran-textarea-wrap {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 12px 14px;
            transition: all 0.2s ease;
        }
        .saran-textarea-wrap:focus-within {
            background: #ffffff;
            border-color: #5116d0;
            box-shadow: 0 0 0 3px rgba(81, 22, 208, 0.12);
        }
        .saran-textarea-field {
            width: 100%;
            border: none;
            background: transparent;
            font-size: 0.92rem;
            font-weight: 500;
            color: #1e293b;
            outline: none;
            resize: vertical;
            line-height: 1.6;
        }

        /* Submit Button */
        .btn-saran-submit {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 24px;
            border-radius: 16px;
            background: linear-gradient(135deg, #5116d0 0%, #7c3aed 100%);
            color: #ffffff;
            border: none;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(81, 22, 208, 0.28);
            transition: all 0.25s ease;
        }
        .btn-saran-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(81, 22, 208, 0.38);
        }

        /* Right Sidebar Stack */
        .saran-sidebar-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .saran-info-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            border: 1px solid rgba(81, 22, 208, 0.1);
            box-shadow: 0 10px 28px rgba(30, 27, 75, 0.04);
            transition: all 0.25s ease;
        }
        .saran-info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(30, 27, 75, 0.08);
        }

        .saran-info-icon-box {
            width: 46px; height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .saran-action-link {
            display: inline-flex;
            align-items: center;
            font-weight: 700;
            font-size: 0.88rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .saran-action-link:hover {
            text-decoration: underline;
        }

        /* Map Card */
        .saran-map-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid rgba(81, 22, 208, 0.1);
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(30, 27, 75, 0.05);
        }
        .saran-map-footer {
            padding: 14px 18px;
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
        }
        .map-pin-pulse {
            width: 34px; height: 34px;
            border-radius: 10px;
            background: rgba(239, 68, 68, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
    </style>
    @endpush

    <script>
        let selectedTopic = '';
        let selectedMood = '';

        // Interactive Topic Chips
        document.querySelectorAll('#topicChips .saran-chip').forEach(btn => {
            btn.addEventListener('click', function() {
                const topic = this.getAttribute('data-topic');
                if (selectedTopic === topic) {
                    selectedTopic = '';
                    this.classList.remove('active');
                } else {
                    document.querySelectorAll('#topicChips .saran-chip').forEach(c => c.classList.remove('active'));
                    selectedTopic = topic;
                    this.classList.add('active');
                }
                syncPesanTemplate();
            });
        });

        // Interactive Mood Buttons
        document.querySelectorAll('.saran-mood-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const mood = this.getAttribute('data-mood');
                if (selectedMood === mood) {
                    selectedMood = '';
                    this.classList.remove('active');
                } else {
                    document.querySelectorAll('.saran-mood-btn').forEach(m => m.classList.remove('active'));
                    selectedMood = mood;
                    this.classList.add('active');
                }
                syncPesanTemplate();
            });
        });

        function syncPesanTemplate() {
            const textarea = document.getElementById('pesan');
            let currentText = textarea.value;

            // Remove existing prefix if any: [Kategori: ... | Kepuasan: ...]
            currentText = currentText.replace(/^\[.*?\]\s*/g, '');

            let prefixParts = [];
            if (selectedTopic) prefixParts.push('Kategori: ' + selectedTopic);
            if (selectedMood) prefixParts.push('Kepuasan: ' + selectedMood);

            if (prefixParts.length > 0) {
                const prefix = '[' + prefixParts.join(' | ') + ']\n\n';
                textarea.value = prefix + currentText.trim();
            } else {
                textarea.value = currentText.trim();
            }

            updateCharCount();
        }

        function updateCharCount() {
            const textarea = document.getElementById('pesan');
            const counter = document.getElementById('charCount');
            if (textarea && counter) {
                const len = textarea.value.length;
                counter.innerText = len + ' karakter';
            }
        }

        document.addEventListener('DOMContentLoaded', updateCharCount);
    </script>
@endsection
