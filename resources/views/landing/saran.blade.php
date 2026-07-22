@extends('landing.layout')
@section('title', 'Saran & Kritik - Pakuan Food Court')

@section('content')

    <div class="saran-page-wrapper">
        <div class="container">
            <!-- Header Page -->
            <div class="text-center mb-5 reveal">
                <span class="saran-badge">
                    <i class="bi bi-chat-dots-fill me-2"></i>Feedback Center
                </span>
                <h1 class="saran-title-script" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(3rem, 7vw, 4.8rem); color: var(--text-primary) !important; text-shadow: none;">
                    Suara Anda, <span style="font-family: 'Alex Brush', cursive; font-weight: normal; color: var(--primary); text-transform: none; font-size: clamp(4rem, 9vw, 5.8rem); line-height: 1;">Prioritas Kami</span>
                </h1>
                <p class="saran-subtitle">Bantu kami meningkatkan kualitas layanan Pakuan Food Court.</p>
            </div>

            <div class="row g-4 g-lg-5">

                <!-- KOLOM KIRI: FORMULIR -->
                <div class="col-lg-7 reveal-3d">
                    <div class="form-card-3d">
                        <div class="form-glow"></div>
                        <h4 class="fw-bold mb-4 text-gradient">Formulir Saran & Kritik</h4>

                        @if (session('success'))
                            <div class="alert alert-success-3d" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('saran.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama" class="form-label-3d">Nama Lengkap</label>
                                    <div class="input-group-3d">
                                        <span class="input-icon-3d"><i class="bi bi-person"></i></span>
                                        <input type="text" name="nama" class="form-input-3d" id="nama"
                                            placeholder="Nama Anda" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="no_hp" class="form-label-3d">WhatsApp (Opsional)</label>
                                    <div class="input-group-3d">
                                        <span class="input-icon-3d"><i class="bi bi-whatsapp"></i></span>
                                        <input type="number" name="no_hp" class="form-input-3d" id="no_hp"
                                            placeholder="08xx...">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="pesan" class="form-label-3d">Pesan Saran / Kritik</label>
                                    <textarea name="pesan" class="form-textarea-3d" id="pesan" rows="6"
                                        placeholder="Tuliskan pengalaman atau masukan Anda di sini..." required></textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn-submit-3d">
                                        <i class="bi bi-send-fill me-2"></i> Kirim Masukan
                                        <div class="btn-shine"></div>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- KOLOM KANAN: INFO KONTAK & MAP -->
                <div class="col-lg-5">
                    <div class="info-sidebar">

                        <!-- Kartu Kontak -->
                        <div class="contact-card-3d mb-4 reveal" style="transition-delay: 0.1s;">
                            <div class="contact-icon-wrapper icon-green">
                                <i class="bi bi-headset"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-white">Layanan Pelanggan</h6>
                                <p class="text-muted small mb-0">Butuh respons cepat? Hubungi kami.</p>
                                <a href="https://wa.me/6281398082771" target="_blank"
                                    class="d-inline-block mt-2 text-decoration-none fw-bold contact-link-green">
                                    <i class="bi bi-whatsapp me-1"></i> 0813-9808-2771
                                </a>
                            </div>
                        </div>

                        <!-- Kartu Email -->
                        <div class="contact-card-3d mb-4 reveal" style="transition-delay: 0.2s;">
                            <div class="contact-icon-wrapper icon-blue">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-white">Email Resmi</h6>
                                <p class="text-muted small mb-0">Untuk kerjasama & proposal.</p>
                                <a href="mailto:pkm.office@unpak.ac.id"
                                    class="d-inline-block mt-2 text-decoration-none fw-bold contact-link-blue">
                                    pkm.office@unpak.ac.id
                                </a>
                            </div>
                        </div>

                        <!-- Embed Map -->
                        <div class="map-card-3d mt-4 reveal" style="transition-delay: 0.3s;">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.428613470762!2d106.81057867499347!3d-6.593524693399723!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c67e2b1702f1%3A0x67699d45e43a9b9a!2sUniversitas%20Pakuan!5e0!3m2!1sid!2sid!4v1709600000000!5m2!1sid!2sid"
                                width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                            <div class="map-footer-3d">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                <small class="fw-semibold text-white">Gedung Graha Pakuan Siliwangi Lt.3</small>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .saran-page-wrapper {
            padding: 3rem 0 5rem;
            background: radial-gradient(ellipse at 30% 20%, rgba(99, 102, 241, 0.06) 0%, transparent 50%),
                radial-gradient(ellipse at 70% 80%, rgba(245, 158, 11, 0.04) 0%, transparent 50%),
                var(--bg-dark);
            min-height: 80vh;
        }

        .saran-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(var(--primary-rgb), 0.1);
            border: 1px solid rgba(var(--primary-rgb), 0.2);
            color: var(--primary-light);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 16px;
            backdrop-filter: blur(10px);
        }

        .saran-title-script {
            font-family: 'Dancing Script', 'Caveat', cursive;
            font-weight: 700;
            font-size: clamp(3rem, 6.5vw, 4.5rem);
            line-height: 1.15;
            margin-bottom: 14px;
            color: #ffffff !important;
            letter-spacing: 0.01em;
            text-shadow: 0 6px 20px rgba(81, 22, 208, 0.4);
        }

        .saran-subtitle {
            color: #475569;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Form Card 3D */
        .form-card-3d {
            background: #ffffff;
            padding: 2.5rem;
            border-radius: 32px;
            border: 1px solid rgba(81, 22, 208, 0.14);
            box-shadow: 0 16px 40px rgba(81, 22, 208, 0.08);
            position: relative;
            overflow: hidden;
        }

        .form-card-3d::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(var(--primary-rgb), 0.5), transparent);
        }

        .form-glow {
            position: absolute;
            top: -100px;
            right: -100px;
            width: 250px;
            height: 250px;
            background: rgba(var(--primary-rgb), 0.06);
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
        }

        .form-label-3d {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .input-group-3d {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-3d {
            position: absolute;
            left: 16px;
            color: var(--text-secondary);
            font-size: 1rem;
            z-index: 1;
        }

        .form-input-3d {
            width: 100%;
            background: #F1F3F5;
            border: 1.5px solid transparent;
            border-radius: 12px;
            padding: 14px 16px 14px 44px;
            color: var(--text-primary);
            font-size: 0.95rem;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input-3d:focus {
            background: #ffffff;
            border-color: #5116d0;
            box-shadow: 0 0 0 3px rgba(81, 22, 208, 0.18);
        }

        .form-input-3d::placeholder {
            color: rgba(148, 163, 184, 0.5);
        }

        .form-textarea-3d {
            width: 100%;
            background: #F1F3F5;
            border: 1.5px solid transparent;
            border-radius: 12px;
            padding: 14px 16px;
            color: var(--text-primary);
            font-size: 0.95rem;
            transition: all 0.3s ease;
            outline: none;
            resize: vertical;
            font-family: inherit;
        }

        .form-textarea-3d:focus {
            background: #ffffff;
            border-color: #5116d0;
            box-shadow: 0 0 0 3px rgba(81, 22, 208, 0.18);
        }

        .form-textarea-3d::placeholder {
            color: rgba(148, 163, 184, 0.5);
        }

        .btn-submit-3d {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            border: none;
            border-radius: 24px;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 12px 24px -8px rgba(81, 22, 208, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-submit-3d:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -8px rgba(81, 22, 208, 0.4);
        }

        .btn-shine {
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: left 0.6s ease;
        }

        .btn-submit-3d:hover .btn-shine {
            left: 100%;
        }

        .alert-success-3d {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
            padding: 14px 20px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        /* Contact Cards */
        .contact-card-3d {
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.8) 100%);
            padding: 1.25rem;
            border-radius: 32px;
            display: flex;
            align-items: center;
            gap: 1rem;
            border: 1px solid var(--border);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        .contact-card-3d:hover {
            transform: translateY(-4px) translateX(4px);
            box-shadow: var(--shadow-card);
            border-color: rgba(var(--primary-rgb), 0.3);
        }

        .contact-icon-wrapper {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .icon-green {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: #34d399;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.15);
        }

        .icon-blue {
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.2) 0%, rgba(var(--primary-rgb), 0.05) 100%);
            color: var(--primary-light);
            box-shadow: 0 0 15px rgba(var(--primary-rgb), 0.15);
        }

        .contact-link-green {
            color: #34d399 !important;
            transition: all 0.3s ease;
        }

        .contact-link-green:hover {
            color: #10b981 !important;
            transform: translateX(3px);
        }

        .contact-link-blue {
            color: var(--primary-light) !important;
            transition: all 0.3s ease;
        }

        .contact-link-blue:hover {
            color: var(--primary) !important;
            transform: translateX(3px);
        }

        /* Map Card */
        .map-card-3d {
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid var(--border-light);
            box-shadow: var(--shadow-card);
        }

        .map-card-3d iframe {
            filter: grayscale(60%) brightness(0.7) contrast(1.2);
            transition: filter 0.4s ease;
        }

        .map-card-3d:hover iframe {
            filter: grayscale(30%) brightness(0.8) contrast(1.1);
        }

        .map-footer-3d {
            background: rgba(15, 23, 42, 0.9);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            border-top: 1px solid var(--border);
        }
    </style>

@endsection
