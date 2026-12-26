@extends('landing.layout')
@section('title', 'Suara Pengunjung & Saran - Pakuan Food Court')

@section('content')
    <div class="saran-showcase-page">
        {{-- ══════════════ HERO SECTION (WARM ARCHITECTURAL EMERALD) ══════════════ --}}
        <section class="saran-hero-section">
            <div class="saran-hero-grid-bg" aria-hidden="true"></div>
            <div class="container position-relative" style="z-index: 2;">
                <div class="row align-items-center g-4">
                    <div class="col-lg-9 mx-auto text-center">
                        <div class="saran-hero-pill">
                            <span class="saran-eyebrow-dot"></span>
                            <span>SUARA &amp; MASUKAN PENGUNJUNG</span>
                        </div>
                        <h1 class="saran-hero-title">
                            Setiap Masukan Anda Berharga untuk <span class="text-highlight-warm">Kenyamanan Bersama</span>
                        </h1>
                        <p class="saran-hero-desc">
                            Ceritakan pengalaman bersantap Anda di Pakuan Food Court. Baik itu pujian, saran menu baru, kritik fasilitas, hingga kepuasan pelayanan, kami siap mendengar dan terus berbenah.
                        </p>

                        {{-- Tactile Trust Badges --}}
                        <div class="d-flex justify-content-center align-items-center gap-2 gap-md-3 flex-wrap mt-4">
                            <div class="saran-trust-badge">
                                <i class="bi bi-shield-check"></i>
                                <span>Privasi Terjaga</span>
                            </div>
                            <div class="saran-trust-badge">
                                <i class="bi bi-lightning-charge-fill"></i>
                                <span>Ditindaklanjuti Manajemen</span>
                            </div>
                            <div class="saran-trust-badge">
                                <i class="bi bi-heart-fill"></i>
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

                {{-- KOLOM KIRI: FORMULIR INTERAKTIF TACTILE 3D --}}
                <div class="col-lg-7">
                    <div class="saran-form-card">
                        <div class="saran-form-header">
                            <div>
                                <span class="saran-form-eyebrow">FORMULIR RESMI</span>
                                <h4 class="saran-form-title mb-1">Tuliskan Masukan Anda</h4>
                                <p class="saran-form-sub mb-0">Isi formulir di bawah ini dengan lengkap dan santun.</p>
                            </div>
                            <span class="saran-icon-3d">
                                <svg width="26" height="26" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="saran3d-chat-bg" x1="4" y1="4" x2="24" y2="23" gradientUnits="userSpaceOnUse">
                                            <stop offset="0%" stop-color="#214B40"/>
                                            <stop offset="100%" stop-color="#132A24"/>
                                        </linearGradient>
                                        <linearGradient id="saran3d-chat-heart" x1="10" y1="9" x2="18" y2="18" gradientUnits="userSpaceOnUse">
                                            <stop offset="0%" stop-color="#F5A36A"/>
                                            <stop offset="100%" stop-color="#C25E28"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M14 4.2C8.3 4.2 3.8 8.2 3.8 13.2C3.8 15.8 5 18.1 7 19.8L5.8 23.6C5.6 24.2 6.2 24.7 6.8 24.4L11.2 22.1C12.1 22.3 13 22.4 14 22.4C19.7 22.4 24.2 18.3 24.2 13.3C24.2 8.2 19.7 4.2 14 4.2Z" fill="url(#saran3d-chat-bg)"/>
                                    <path d="M14 17.5C14 17.5 9.8 14.9 9.8 12.2C9.8 10.9 10.8 10 12 10C12.9 10 13.6 10.5 14 11.2C14.4 10.5 15.1 10 16 10C17.2 10 18.2 10.9 18.2 12.2C18.2 14.9 14 17.5 14 17.5Z" fill="url(#saran3d-chat-heart)"/>
                                    <path d="M7.6 8.2C9.1 6.8 11.3 6 13.8 6" stroke="rgba(255,255,255,0.45)" stroke-width="1.2" stroke-linecap="round"/>
                                </svg>
                            </span>
                        </div>

                        {{-- Alert Success --}}
                        @if (session('success'))
                            <div class="saran-alert-3d saran-alert-success mb-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="saran-alert-puck puck-ok"><i class="bi bi-check-circle-fill"></i></span>
                                    <div>
                                        <h6 class="fw-bold mb-1" style="color: #065F46;">Terima Kasih!</h6>
                                        <p class="mb-0 small" style="color: #14532D;">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Alert Validation / Security Errors --}}
                        @if ($errors->any())
                            <div class="saran-alert-3d saran-alert-error mb-4">
                                <div class="fw-bold small mb-1" style="color: #991B1B;">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa masukan Anda:
                                </div>
                                <ul class="mb-0 ps-3 small" style="color: #991B1B;">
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

                            {{-- INTERACTIVE TACTILE TOPIC CHIPS --}}
                            <div class="mb-4">
                                <label class="saran-form-label mb-2">
                                    <i class="bi bi-tags-fill me-1" style="color: #C25E28;"></i> Pilih Kategori Masukan (Opsional)
                                </label>
                                <div class="d-flex flex-wrap gap-2" id="topicChips">
                                    <button type="button" class="saran-chip" data-topic="🍽️ Cita Rasa & Kualitas Menu">
                                        🍽️ Menu &amp; Rasa
                                    </button>
                                    <button type="button" class="saran-chip" data-topic="✨ Kebersihan Area & Meja">
                                        ✨ Kebersihan Area
                                    </button>
                                    <button type="button" class="saran-chip" data-topic="🤝 Pelayanan Stan & Kasir">
                                        🤝 Pelayanan Stan
                                    </button>
                                    <button type="button" class="saran-chip" data-topic="💡 Fasilitas & Suasana">
                                        💡 Fasilitas &amp; Meja
                                    </button>
                                    <button type="button" class="saran-chip" data-topic="⚡ Kecepatan Penyajian">
                                        ⚡ Kecepatan Saji
                                    </button>
                                </div>
                            </div>

                            {{-- INTERACTIVE TACTILE MOOD RATING --}}
                            <div class="mb-4">
                                <label class="saran-form-label mb-2">
                                    <i class="bi bi-emoji-smile-fill me-1" style="color: #D97706;"></i> Bagaimana Kepuasan Anda? (Opsional)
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
                                        <i class="bi bi-whatsapp input-icon" style="color: #187C4E;"></i>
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
                                        <span class="small fw-semibold" style="color: #78716C;" id="charCount">0 karakter</span>
                                    </div>
                                    <div class="saran-textarea-wrap">
                                        <textarea name="pesan" id="pesan" rows="5" class="saran-textarea-field"
                                            placeholder="Ceritakan dengan jelas pengalaman Anda, nama tenant yang dikunjungi (jika ada), atau saran perbaikan fasilitas..."
                                            required oninput="updateCharCount()">{{ old('pesan') }}</textarea>
                                    </div>
                                    <small class="d-block mt-1" style="font-size: 0.77rem; color: #78716C;">
                                        <i class="bi bi-info-circle me-1"></i> Masukan Anda akan langsung tersimpan ke sistem admin &amp; manajemen Pakuan Food Court.
                                    </small>
                                    @error('pesan')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- VERIFIKASI KEAMANAN ANTI-SPAM --}}
                                <div class="col-12">
                                    <div class="saran-security-box">
                                        <div class="row align-items-center g-2">
                                            <div class="col-md-7">
                                                <label for="saran_captcha_answer" class="saran-form-label mb-1">
                                                    <i class="bi bi-shield-lock-fill me-1" style="color: #059669;"></i>
                                                    Verifikasi Keamanan: Berapa hasil <strong>{{ $saranGuard['question'] ?? '4 + 3' }}</strong>? <span class="text-danger">*</span>
                                                </label>
                                                <small class="d-block" style="font-size: 0.75rem; color: #6B655D;">Untuk mencegah pengiriman otomatis (spam bot).</small>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="saran-input-wrap">
                                                    <input type="number" name="captcha_answer" id="saran_captcha_answer"
                                                        class="saran-input-field" placeholder="Masukkan angka hasil"
                                                        inputmode="numeric" autocomplete="off" required>
                                                </div>
                                            </div>
                                        </div>
                                        @error('captcha_answer')
                                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                {{-- SUBMIT BUTTON --}}
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn-saran-submit">
                                        <span>Kirim Masukan Sekarang</span>
                                        <i class="bi bi-arrow-right-short fs-4"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- KOLOM KANAN: SIDEBAR KONTAK 3D & EMBED MAP --}}
                <div class="col-lg-5">
                    <div class="saran-sidebar-stack">

                        {{-- KARTU WHATSAPP CEPAT --}}
                        <div class="saran-info-card">
                            <div class="d-flex align-items-start gap-3">
                                <span class="saran-icon-3d">
                                    <svg width="26" height="26" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="saran3d-wa-grad" x1="4" y1="4" x2="24" y2="24" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#34D399"/>
                                                <stop offset="100%" stop-color="#059669"/>
                                            </linearGradient>
                                        </defs>
                                        <circle cx="14" cy="14" r="10.2" fill="url(#saran3d-wa-grad)"/>
                                        <path d="M10.2 10.6C10.5 9.9 11.2 9.8 11.6 10.3L12.5 11.5C12.8 11.9 12.7 12.4 12.3 12.7L11.8 13.1C12.4 14.3 13.5 15.4 14.7 16L15.1 15.5C15.4 15.1 16 15 16.4 15.3L17.6 16.2C18.1 16.6 18 17.3 17.3 17.6C16.2 18.1 14.5 17.8 12.4 15.7C10.3 13.6 9.9 11.8 10.2 10.6Z" fill="#FFFDF9"/>
                                        <path d="M8.4 8.6C9.9 7.1 11.9 6.3 14.1 6.3" stroke="rgba(255,255,255,0.55)" stroke-width="1.2" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <div class="flex-grow-1 min-w-0">
                                    <span class="saran-pill-badge pill-wa">Respon Cepat</span>
                                    <h6 class="saran-card-heading">Customer Service &amp; Hotline</h6>
                                    <p class="saran-card-text">Butuh bantuan darurat atau respons kilat terkait operasional?</p>
                                    <a href="https://wa.me/6281398082771?text={{ urlencode('Halo Admin Pakuan Food Court, saya ingin bertanya seputar layanan food court.') }}" target="_blank" rel="noopener noreferrer" class="saran-action-link link-wa">
                                        <span>Chat WhatsApp 0813-9808-2771</span>
                                        <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- KARTU EMAIL RESMI --}}
                        <div class="saran-info-card">
                            <div class="d-flex align-items-start gap-3">
                                <span class="saran-icon-3d">
                                    <svg width="26" height="26" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="saran3d-mail-body" x1="4" y1="6" x2="24" y2="22" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#F5A36A"/>
                                                <stop offset="100%" stop-color="#C25E28"/>
                                            </linearGradient>
                                        </defs>
                                        <rect x="3.5" y="6.2" width="21" height="15.6" rx="3.5" fill="url(#saran3d-mail-body)"/>
                                        <path d="M5.2 8.2L14 14.8L22.8 8.2" stroke="#FFFDF9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <div class="flex-grow-1 min-w-0">
                                    <span class="saran-pill-badge pill-warm">Administrasi &amp; Kerjasama</span>
                                    <h6 class="saran-card-heading">Email Manajemen Resmi</h6>
                                    <p class="saran-card-text">Untuk korespondensi formal, proposal kerjasama, dan surat menyurat.</p>
                                    <a href="mailto:pkm.office@unpak.ac.id" class="saran-action-link link-terra">
                                        <span>pkm.office@unpak.ac.id</span>
                                        <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- KARTU JAM OPERASIONAL --}}
                        <div class="saran-info-card">
                            <div class="d-flex align-items-start gap-3">
                                <span class="saran-icon-3d">
                                    <svg width="26" height="26" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="saran3d-clock-ring" x1="4" y1="4" x2="24" y2="24" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#214B40"/>
                                                <stop offset="100%" stop-color="#132A24"/>
                                            </linearGradient>
                                        </defs>
                                        <circle cx="14" cy="14" r="10.2" fill="url(#saran3d-clock-ring)"/>
                                        <circle cx="14" cy="14" r="7.2" fill="#FFFDF9"/>
                                        <path d="M14 9.8V14.3L17.2 16.2" stroke="#C25E28" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="14" cy="14" r="1.2" fill="#132A24"/>
                                    </svg>
                                </span>
                                <div class="flex-grow-1 min-w-0">
                                    <h6 class="saran-card-heading">Jam Buka &amp; Operasional</h6>
                                    <p class="saran-card-text">Jadwal layanan Food Court dan Kantor Manajemen:</p>

                                    <div class="saran-hours-row mb-2">
                                        <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-1">
                                            <span class="hours-name"><i class="bi bi-shop me-1"></i> Pakuan Food Court</span>
                                            <span class="hours-time time-open">07.00 – 18.00 WIB</span>
                                        </div>
                                        <small class="hours-sub">Senin – Sabtu (Tanggal Merah Libur)</small>
                                    </div>

                                    <div class="saran-hours-row">
                                        <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap mb-1">
                                            <span class="hours-name"><i class="bi bi-building me-1"></i> Office Management</span>
                                            <span class="hours-time time-office">08.00 – 17.00 WIB</span>
                                        </div>
                                        <small class="hours-sub">Senin – Jumat (Administrasi &amp; Kemitraan)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- EMBED MAP LOKASI --}}
                        <div class="saran-map-card">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.428613470762!2d106.81057867499347!3d-6.593524693399723!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c67e2b1702f1%3A0x67699d45e43a9b9a!2sUniversitas%20Pakuan!5e0!3m2!1sid!2sid!4v1709600000000!5m2!1sid!2sid"
                                width="100%" height="220" style="border:0; display:block;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                            <div class="saran-map-footer">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="map-pin-3d">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h6 class="mb-0 fw-bold" style="font-size: 0.88rem; color: #132A24;">Gedung Graha Pakuan Siliwangi Lt. 3</h6>
                                        <small style="color: #6B655D;">Jl. Pakuan No. 1, Ciheuleut, Kota Bogor</small>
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
            background: #F6F3EC;
            min-height: 85vh;
            color: #1C1917;
        }

        /* ══════════════ HERO BANNER (WARM ARCHITECTURAL EMERALD) ══════════════ */
        .saran-hero-section {
            position: relative;
            overflow: hidden;
            padding: 3.3rem 0 4.6rem;
            background: linear-gradient(148deg, #132A24 0%, #1C3E35 58%, #10241F 100%);
            color: #FFFDF9;
            border-bottom: 1px solid rgba(255, 253, 249, 0.08);
        }

        .saran-hero-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 253, 249, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 253, 249, 0.04) 1px, transparent 1px);
            background-size: 36px 36px;
            mask-image: radial-gradient(ellipse at 50% 40%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse at 50% 40%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            pointer-events: none;
        }

        .saran-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            border-radius: 999px;
            background: rgba(255, 253, 249, 0.1);
            border: 1px solid rgba(255, 253, 249, 0.18);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.09em;
            color: #F4EFE6;
            margin-bottom: 16px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }

        .saran-eyebrow-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #F5A36A;
            box-shadow: 0 0 0 4px rgba(245, 163, 106, 0.25);
        }

        .saran-hero-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(1.9rem, 4vw, 2.9rem);
            line-height: 1.18;
            letter-spacing: -0.028em;
            color: #FFFDF9 !important;
            margin-bottom: 14px;
        }

        .text-highlight-warm {
            color: #F4A26B;
        }

        .saran-hero-desc {
            color: rgba(246, 243, 236, 0.82);
            font-size: 0.98rem;
            line-height: 1.65;
            max-width: 660px;
            margin: 0 auto;
        }

        .saran-trust-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border-radius: 999px;
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.14) 0%, rgba(255, 253, 249, 0.07) 100%);
            border: 1px solid rgba(255, 253, 249, 0.2);
            font-size: 0.8rem;
            font-weight: 700;
            color: #FFFDF9;
            box-shadow: 0 4px 12px -4px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }
        .saran-trust-badge i {
            color: #F4A26B;
            font-size: 0.95rem;
        }

        /* ══════════════ CONTENT & TACTILE 3D FORM CARD ══════════════ */
        .saran-content-container {
            margin-top: -2.2rem;
            position: relative;
            z-index: 5;
        }

        .saran-form-card {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border-radius: 24px;
            padding: 30px 32px;
            border: 1px solid #E5DDD0;
            box-shadow:
                0 18px 38px -14px rgba(19, 42, 36, 0.16),
                0 5px 0 #DFD6C5,
                inset 0 1.5px 0 #FFFFFF;
        }

        .saran-form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid #EAE2D4;
        }

        .saran-form-eyebrow {
            display: block;
            color: #C25E28;
            font-size: 0.69rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            margin-bottom: 3px;
        }

        .saran-form-title {
            font-weight: 800;
            color: #132A24;
            letter-spacing: -0.015em;
        }

        .saran-form-sub {
            font-size: 0.84rem;
            color: #6B655D;
        }

        .saran-icon-3d {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(155deg, #FFFFFF 0%, #ECE4D6 100%);
            border: 1px solid #FFFFFF;
            box-shadow:
                0 6px 12px -4px rgba(28, 25, 23, 0.18),
                0 2.5px 0 #D5C9B6,
                inset 0 1px 1px #FFFFFF;
        }
        .saran-icon-3d svg {
            width: 26px;
            height: 26px;
            display: block;
            filter: drop-shadow(0 1.5px 1.5px rgba(28, 25, 23, 0.14));
        }

        /* Alerts */
        .saran-alert-3d {
            border-radius: 16px;
            padding: 15px 18px;
        }
        .saran-alert-success {
            background: linear-gradient(180deg, #F0FDF4 0%, #DCFCE7 100%);
            border: 1px solid #86EFAC;
            box-shadow: 0 3px 0 #86EFAC;
        }
        .saran-alert-error {
            background: linear-gradient(180deg, #FEF2F2 0%, #FEE2E2 100%);
            border: 1px solid #FECACA;
            box-shadow: 0 3px 0 #FCA5A5;
        }
        .saran-alert-puck {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            color: #FFFDF9;
            flex-shrink: 0;
        }
        .saran-alert-puck.puck-ok {
            background: linear-gradient(155deg, #34D399 0%, #059669 100%);
            box-shadow: 0 3px 0 #065F46;
        }

        .saran-form-label {
            font-size: 0.84rem;
            font-weight: 700;
            color: #292524;
            display: block;
            margin-bottom: 6px;
        }

        /* Tactile 3D Topic Chips */
        .saran-chip {
            padding: 7px 13px;
            border-radius: 999px;
            background: linear-gradient(180deg, #FFFFFF 0%, #F4EFE5 100%);
            border: 1px solid #DFD6C5;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.79rem;
            font-weight: 700;
            color: #44403C;
            cursor: pointer;
            box-shadow: 0 3px 0 #D8CEBC, inset 0 1px 0 #FFFFFF;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease, color 0.16s ease;
        }
        .saran-chip:hover {
            transform: translateY(-2px);
            color: #132A24;
            border-color: #CBBFA8;
        }
        .saran-chip:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #D8CEBC;
        }
        .saran-chip.active {
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            border-color: #132A24;
            color: #FFFDF9;
            box-shadow: 0 3px 0 #091814, inset 0 1px 0 rgba(255, 255, 255, 0.24);
        }

        /* Tactile 3D Mood Selector */
        .saran-mood-wrapper {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 9px;
        }

        .saran-mood-btn {
            min-width: 0;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 11px 8px;
            border-radius: 15px;
            background: linear-gradient(180deg, #FFFFFF 0%, #F4EFE5 100%);
            border: 1px solid #DFD6C5;
            cursor: pointer;
            box-shadow: 0 3px 0 #D8CEBC, inset 0 1px 0 #FFFFFF;
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.18s ease, background 0.18s ease, border-color 0.18s ease;
        }
        .saran-mood-btn:hover {
            transform: translateY(-2px);
            border-color: #CBBFA8;
            box-shadow: 0 5px 0 #D1C5B1;
        }
        .saran-mood-btn:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #D8CEBC;
        }
        .saran-mood-btn.active {
            background: linear-gradient(180deg, #FFF7ED 0%, #FFEDD5 100%);
            border-color: #C25E28;
            transform: translateY(-2px);
            box-shadow: 0 4px 0 #C25E28, inset 0 1px 0 #FFFFFF;
        }
        .mood-emoji {
            font-size: 1.45rem;
            margin-bottom: 3px;
            line-height: 1.1;
        }
        .mood-text {
            font-size: 0.72rem;
            font-weight: 700;
            color: #44403C;
            text-align: center;
        }
        .saran-mood-btn.active .mood-text {
            color: #9A3412;
        }

        /* Recessed Warm Inputs */
        .saran-input-wrap {
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border: 1.5px solid #DED6C6;
            border-radius: 14px;
            padding: 4px 14px;
            box-shadow: inset 0 2px 4px rgba(28, 25, 23, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .saran-input-wrap:focus-within {
            border-color: #132A24;
            box-shadow: 0 0 0 3px rgba(19, 42, 36, 0.1);
        }
        .saran-input-wrap .input-icon {
            font-size: 0.98rem;
            color: #8A8175;
            margin-right: 10px;
        }
        .saran-input-field {
            width: 100%;
            min-width: 0;
            border: none;
            background: transparent;
            padding: 9px 0;
            font-size: 0.9rem;
            font-weight: 600;
            color: #1C1917;
            outline: none;
        }

        .saran-textarea-wrap {
            background: #FFFFFF;
            border: 1.5px solid #DED6C6;
            border-radius: 16px;
            padding: 12px 14px;
            box-shadow: inset 0 2px 4px rgba(28, 25, 23, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .saran-textarea-wrap:focus-within {
            border-color: #132A24;
            box-shadow: 0 0 0 3px rgba(19, 42, 36, 0.1);
        }
        .saran-textarea-field {
            width: 100%;
            border: none;
            background: transparent;
            font-size: 0.9rem;
            font-weight: 500;
            color: #1C1917;
            outline: none;
            resize: vertical;
            line-height: 1.6;
        }

        /* Security Captcha Box */
        .saran-security-box {
            background: linear-gradient(180deg, #F8F4EC 0%, #F1EAE0 100%);
            border: 1px solid #DFD5C5;
            border-radius: 16px;
            padding: 14px 16px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }

        /* Tactile 3D Submit Button */
        .btn-saran-submit {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 24px;
            border-radius: 15px;
            background: linear-gradient(180deg, #DC763D 0%, #C25E28 100%);
            color: #FFFDF9;
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.98rem;
            cursor: pointer;
            box-shadow:
                0 12px 24px -8px rgba(194, 94, 40, 0.55),
                0 4px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.32);
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.18s ease;
        }
        .btn-saran-submit:hover {
            transform: translateY(-2px);
            box-shadow:
                0 16px 28px -8px rgba(194, 94, 40, 0.62),
                0 6px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.36);
        }
        .btn-saran-submit:active {
            transform: translateY(2px);
            box-shadow: 0 4px 10px -4px rgba(194, 94, 40, 0.45), 0 1px 0 #8E3F16;
        }

        /* ══════════════ RIGHT SIDEBAR TACTILE 3D CARDS ══════════════ */
        .saran-sidebar-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .saran-info-card {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border-radius: 22px;
            padding: 20px;
            border: 1px solid #E5DDD0;
            box-shadow:
                0 14px 28px -14px rgba(19, 42, 36, 0.15),
                0 4px 0 #DFD6C5,
                inset 0 1.5px 0 #FFFFFF;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .saran-info-card:hover {
            transform: translateY(-3px);
            box-shadow:
                0 18px 34px -14px rgba(19, 42, 36, 0.22),
                0 5px 0 #D5C9B6,
                inset 0 1.5px 0 #FFFFFF;
        }

        .saran-pill-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 800;
            margin-bottom: 6px;
        }
        .pill-wa { background: #DCFCE7; color: #065F46; border: 1px solid #A7F3D0; }
        .pill-warm { background: #FFF7ED; color: #A64B1C; border: 1px solid #F3D4C0; }

        .saran-card-heading {
            font-weight: 800;
            color: #132A24;
            margin-bottom: 4px;
            font-size: 0.96rem;
        }

        .saran-card-text {
            font-size: 0.82rem;
            color: #6B655D;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .saran-action-link {
            display: inline-flex;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            text-decoration: none;
            word-break: break-word;
        }
        .saran-action-link:hover {
            text-decoration: underline;
        }
        .link-wa { color: #157347; }
        .link-terra { color: #C25E28; }

        .saran-hours-row {
            background: #FFFFFF;
            border: 1px solid #EAE2D4;
            border-radius: 13px;
            padding: 10px 12px;
            box-shadow: 0 2px 0 #E5DDD0;
        }
        .hours-name {
            font-size: 0.81rem;
            font-weight: 700;
            color: #132A24;
        }
        .hours-name i { color: #C25E28; }
        .hours-time {
            font-size: 0.71rem;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 999px;
        }
        .time-open { background: #DCFCE7; color: #065F46; }
        .time-office { background: #EFE9DC; color: #132A24; }
        .hours-sub {
            display: block;
            font-size: 0.73rem;
            color: #78716C;
        }

        /* Map Card */
        .saran-map-card {
            background: #FFFDF9;
            border-radius: 22px;
            border: 1px solid #E5DDD0;
            overflow: hidden;
            box-shadow:
                0 14px 28px -14px rgba(19, 42, 36, 0.16),
                0 4px 0 #DFD6C5;
        }
        .saran-map-footer {
            padding: 14px 18px;
            background: linear-gradient(180deg, #FFFDF9 0%, #F7F2E9 100%);
            border-top: 1px solid #EAE2D4;
        }
        .map-pin-3d {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(155deg, #E07A42 0%, #C25E28 100%);
            color: #FFFDF9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
            box-shadow: 0 3px 0 #8E3F16, inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }

        @media (max-width: 767.98px) {
            .saran-hero-section {
                padding: 2.2rem 0 3.8rem;
            }
            .saran-form-card {
                padding: 22px 18px;
                border-radius: 20px;
            }
            .saran-info-card,
            .saran-map-card {
                border-radius: 19px;
            }
        }

        @media (max-width: 575.98px) {
            .saran-mood-wrapper {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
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
