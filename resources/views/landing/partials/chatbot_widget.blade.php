{{-- ══════════════════════════════════════════════════════════════
     PAKUBOT AI CONCIERGE WIDGET (ANIMATED ROBOT & MOBILE FULLSCREEN)
══════════════════════════════════════════════════════════════ --}}

<div id="pakubot-widget" class="pakubot-wrapper avatar-robot" data-avatar="robot">
    {{-- Pop-up Tooltip Sambutan (Muncul diawal) --}}
    <div id="pakubot-tooltip" class="pakubot-welcome-tooltip">
        <div class="d-flex align-items-center gap-2">
            <span class="tooltip-wave">👋</span>
            <div class="flex-grow-1">
                <p class="mb-0 fw-bold" style="font-size: 0.8rem; color: #1e1b4b;" id="tooltipTitle">Halo! Butuh bantuan?</p>
                <p class="mb-0 text-muted" style="font-size: 0.72rem;" id="tooltipDesc">Tanya kios kosong, menu, atau sewa ke AI yuk!</p>
            </div>
            <button type="button" class="btn-close-tooltip" onclick="dismissPakubotTooltip(event)">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </div>

    {{-- Tombol Mengambang (Animated Character FAB) --}}
    <div id="pakubot-drag-handle" class="pakubot-drag-container">
        <button type="button" id="pakubot-launcher" class="pakubot-fab-character" onclick="togglePakubot()" aria-label="Buka Chat AI" title="Chat dengan AI Assistant">
            <div class="fab-pulse-ring"></div>
            
            {{-- Icon Container: Animasi Robot Bergerak & AI Nadia --}}
            <div class="fab-character-box">
                {{-- Robot Avatar Gambar Karakter Animasi Bergerak --}}
                <div class="avatar-icon-mode avatar-robot-icon">
                    <img src="{{ asset('images/pakubot-character.png') }}" alt="PakuBot" class="pakubot-character-img">
                </div>
                {{-- AI Female Persona Icon --}}
                <div class="avatar-icon-mode avatar-female-icon">
                    <span class="female-avatar-emoji">👩‍💼</span>
                </div>
                <i class="bi bi-x-lg fab-icon-close"></i>
            </div>

            <span class="fab-online-dot"></span>
        </button>
    </div>

    {{-- Modal / Panel Chatbot (Fullscreen di Layar Mobile) --}}
    <div id="pakubot-panel" class="pakubot-card">
        {{-- Header Chatbot --}}
        <div class="pakubot-header" id="pakubotPanelHeader">
            <div class="d-flex align-items-center gap-2.5">
                <div class="pakubot-avatar-wrap">
                    <div class="pakubot-avatar" id="headerAvatarBox">
                        <span class="header-avatar-robot">
                            <img src="{{ asset('images/pakubot-character.png') }}" alt="PakuBot" class="header-robot-img">
                        </span>
                        <span class="header-avatar-female">👩‍💼</span>
                    </div>
                    <span class="avatar-status-dot"></span>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-1.5">
                        <h6 class="mb-0 fw-extrabold text-white" style="font-size: 0.95rem; letter-spacing: -0.01em;" id="headerBotName">PakuBot AI</h6>
                        <span class="badge rounded-pill bg-warning text-dark px-2 py-0.5 fw-bold" style="font-size: 0.65rem;">
                            <i class="bi bi-stars"></i> Smart AI
                        </span>
                    </div>
                    <small class="text-white-50" style="font-size: 0.72rem;" id="headerSubText">Asisten Virtual Pakuan Food Court • 24 Jam</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-1">
                {{-- Tombol Toggle Avatar Robot / Perempuan --}}
                <button type="button" class="pakubot-header-btn avatar-toggle-btn" onclick="toggleAvatarMode()" title="Ganti Tampilan: Robot / Asisten Perempuan">
                    <span class="toggle-icon-to-female" title="Ganti ke Asisten Perempuan">👩‍💼</span>
                    <span class="toggle-icon-to-robot" title="Ganti ke Robot AI">🤖</span>
                </button>
                <button type="button" class="pakubot-header-btn" onclick="resetPakubotChat()" title="Reset Percakapan">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
                <button type="button" class="pakubot-header-btn btn-close-chat" onclick="togglePakubot()" title="Tutup Chat">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        {{-- Switch Banner Mini Info --}}
        <div class="avatar-switch-banner">
            <div class="d-flex align-items-center justify-content-between px-3 py-1.5" style="font-size: 0.72rem; background: rgba(81, 22, 208, 0.06); border-bottom: 1px solid rgba(81, 22, 208, 0.08);">
                <span class="text-muted">
                    <i class="bi bi-palette me-1 text-primary"></i> Karakter: <strong id="currentCharLabel" class="text-dark">Robot Pintar</strong>
                </span>
                <button type="button" class="btn btn-link p-0 text-decoration-none fw-bold" style="font-size: 0.72rem; color: #5116d0;" onclick="toggleAvatarMode()">
                    Ganti Karakter <i class="bi bi-arrow-repeat"></i>
                </button>
            </div>
        </div>

        {{-- Body / Message Scroll Area --}}
        <div class="pakubot-body" id="pakubotMessages">
            <div class="chat-date-divider">
                <span>Hari ini</span>
            </div>

            {{-- Pesan Sambutan Awal dari Bot --}}
            <div class="chat-msg bot-msg">
                <div class="chat-avatar-mini" id="msgAvatarMini">
                    <span class="msg-avatar-robot">
                        <img src="{{ asset('images/pakubot-character.png') }}" alt="PakuBot" class="mini-robot-img">
                    </span>
                    <span class="msg-avatar-female">👩‍💼</span>
                </div>
                <div class="chat-bubble">
                    <p class="mb-2" id="welcomeGreeting">Halo! 👋 Saya <strong>PakuBot</strong>, asisten virtual resmi Pakuan Food Court.</p>
                    <p class="mb-2">Ada yang bisa saya bantu hari ini? Anda bisa menanyakan info ketersediaan stan/kios, rekomendasi makanan enak, jam buka, hingga sewa kios!</p>
                    <div class="quick-chip-container mt-2" id="initialChips">
                        <button type="button" class="quick-chip highlight-chip" onclick="sendQuickQuestion('Apakah ada tenant atau kios kosong?')">
                            🏢 Ada Tenant Kosong?
                        </button>
                        <button type="button" class="quick-chip" onclick="sendQuickQuestion('Bagaimana cara dan syarat sewa kios kemitraan?')">
                            📋 Syarat Sewa Kios
                        </button>
                        <button type="button" class="quick-chip" onclick="sendQuickQuestion('Rekomendasikan menu makanan enak dan favorit di sini!')">
                            🍽️ Menu Favorit
                        </button>
                        <button type="button" class="quick-chip" onclick="sendQuickQuestion('Daftar tenant kuliner apa saja yang buka?')">
                            🏪 Daftar Tenant Buka
                        </button>
                        <button type="button" class="quick-chip" onclick="sendQuickQuestion('Jam berapa food court buka dan tutup?')">
                            📍 Jam Buka & Lokasi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Typing Indicator --}}
        <div id="pakubotTyping" class="pakubot-typing-box" style="display: none;">
            <div class="chat-avatar-mini" id="typingAvatarMini">
                <span class="msg-avatar-robot">
                    <img src="{{ asset('images/pakubot-character.png') }}" alt="PakuBot" class="mini-robot-img">
                </span>
                <span class="msg-avatar-female">👩‍💼</span>
            </div>
            <div class="typing-bubble">
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
            </div>
            <small class="text-muted ms-2" style="font-size: 0.72rem;" id="typingLabel">Sedang menyiapkan jawaban...</small>
        </div>

        {{-- Footer Input Bar --}}
        <div class="pakubot-footer">
            <form id="pakubotForm" onsubmit="handlePakubotSubmit(event)">
                <div class="pakubot-input-group">
                    <input type="text" id="pakubotInput" class="pakubot-input"
                        placeholder="Tanya kios kosong, menu, sewa..." autocomplete="off">
                    <button type="submit" id="pakubotSendBtn" class="pakubot-send-btn" title="Kirim Pesan">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </form>
            <div class="d-flex justify-content-between align-items-center mt-1.5 px-1">
                <small class="text-muted" style="font-size: 0.68rem;">
                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i>Respon Kilat AI
                </small>
                <a href="https://wa.me/6281398082771" target="_blank" class="admin-direct-link">
                    <i class="bi bi-whatsapp text-success me-1"></i>Admin WA
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* ══════════════════════════════════════════════════════════
       PAKUBOT CHATBOT STYLES (CLEAN CIRCULAR FAB & RESPONSIVE)
    ══════════════════════════════════════════════════════════ */
    .pakubot-wrapper {
        position: fixed;
        z-index: 9999;
        bottom: 24px;
        right: 24px;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        user-select: none;
    }
    @media (max-width: 767px) {
        .pakubot-wrapper {
            bottom: 78px; /* Di atas App Bottom Nav mobile */
            right: 16px;
        }
    }

    /* Avatar State Display Rules */
    .avatar-robot .avatar-female-icon,
    .avatar-robot .header-avatar-female,
    .avatar-robot .msg-avatar-female,
    .avatar-robot .toggle-icon-to-robot {
        display: none !important;
    }
    .avatar-robot .avatar-robot-icon,
    .avatar-robot .header-avatar-robot,
    .avatar-robot .msg-avatar-robot,
    .avatar-robot .toggle-icon-to-female {
        display: inline-block !important;
    }

    .avatar-female .avatar-robot-icon,
    .avatar-female .header-avatar-robot,
    .avatar-female .msg-avatar-robot,
    .avatar-female .toggle-icon-to-female {
        display: none !important;
    }
    .avatar-female .avatar-female-icon,
    .avatar-female .header-avatar-female,
    .avatar-female .msg-avatar-female,
    .avatar-female .toggle-icon-to-robot {
        display: inline-block !important;
    }

    /* Animated Floating Action Button (Character FAB) */
    .pakubot-drag-container {
        cursor: grab;
        display: inline-block;
    }
    .pakubot-drag-container.is-dragging {
        cursor: grabbing;
    }

    .pakubot-fab-character {
        position: relative;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4318ff 0%, #3b82f6 50%, #06b6d4 100%);
        color: #ffffff;
        border: 2.5px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 10px 28px rgba(67, 24, 255, 0.42), 0 0 20px rgba(59, 130, 246, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease;
        touch-action: none;
    }
    @media (max-width: 575px) {
        .pakubot-fab-character {
            width: 56px;
            height: 56px;
        }
    }

    .pakubot-wrapper.avatar-female .pakubot-fab-character {
        background: linear-gradient(135deg, #86198f 0%, #c026d3 50%, #4338ca 100%);
        box-shadow: 0 10px 28px rgba(192, 38, 211, 0.42);
    }

    .pakubot-fab-character:hover {
        transform: scale(1.08) translateY(-2px);
        box-shadow: 0 14px 34px rgba(67, 24, 255, 0.52);
    }
    .pakubot-fab-character:active {
        transform: scale(0.95);
    }

    .fab-pulse-ring {
        position: absolute;
        inset: -6px;
        border-radius: 50%;
        border: 2px solid rgba(67, 24, 255, 0.45);
        animation: fabPulse 2.4s infinite ease-out;
        pointer-events: none;
    }
    @keyframes fabPulse {
        0% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.2); opacity: 0.3; }
        100% { transform: scale(1.35); opacity: 0; }
    }

    .fab-character-box {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    /* ANIMASI ROBOT BERGERAK-GERAK (BOUNCING + FLOATING + WOBBLE) */
    .pakubot-character-img {
        width: 44px;
        height: 44px;
        object-fit: contain;
        display: block;
        filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.25));
        animation: robotFloating 2.8s ease-in-out infinite;
        transform-origin: center bottom;
    }
    @media (max-width: 575px) {
        .pakubot-character-img {
            width: 38px;
            height: 38px;
        }
    }

    @keyframes robotFloating {
        0% {
            transform: translateY(0px) rotate(0deg) scale(1);
        }
        20% {
            transform: translateY(-4px) rotate(-3deg) scale(1.02);
        }
        40% {
            transform: translateY(-6px) rotate(3deg) scale(1.04);
        }
        60% {
            transform: translateY(-2px) rotate(-2deg) scale(1.02);
        }
        80% {
            transform: translateY(2px) rotate(1deg) scale(0.98);
        }
        100% {
            transform: translateY(0px) rotate(0deg) scale(1);
        }
    }

    .female-avatar-emoji {
        font-size: 1.75rem;
        line-height: 1;
        display: inline-block;
        animation: femaleWaving 2.5s ease-in-out infinite;
    }
    @keyframes femaleWaving {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(-8deg) scale(1.05); }
        75% { transform: rotate(8deg) scale(1.05); }
    }

    .fab-icon-close { 
        display: none; 
        font-size: 1.35rem;
        font-weight: bold;
    }
    .pakubot-wrapper.open .avatar-icon-mode { display: none !important; }
    .pakubot-wrapper.open .fab-icon-close { display: inline-block !important; }

    .fab-online-dot {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #10b981;
        border: 2.5px solid #ffffff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    /* Welcome Tooltip */
    .pakubot-welcome-tooltip {
        position: absolute;
        bottom: 74px;
        right: 0;
        width: 270px;
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.14);
        border-radius: 18px;
        padding: 10px 14px;
        box-shadow: 0 12px 30px rgba(30, 27, 75, 0.12);
        margin-bottom: 8px;
        animation: tooltipFloat 0.3s ease-out;
        transition: opacity 0.3s, transform 0.3s;
    }
    @keyframes tooltipFloat {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .btn-close-tooltip {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 1.1rem;
        cursor: pointer;
        padding: 0 4px;
        line-height: 1;
    }
    .btn-close-tooltip:hover { color: #1e1b4b; }

    /* Chat Card / Modal (Desktop: floating card; Mobile: full-screen native app) */
    .pakubot-card {
        display: none;
        position: absolute;
        bottom: 76px;
        right: 0;
        width: 400px;
        height: 590px;
        max-height: calc(100vh - 120px);
        background: #ffffff;
        border-radius: 26px;
        border: 1px solid rgba(81, 22, 208, 0.12);
        box-shadow: 0 24px 60px rgba(30, 27, 75, 0.2);
        flex-direction: column;
        overflow: hidden;
        animation: chatOpenDesktop 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        user-select: text;
    }
    @keyframes chatOpenDesktop {
        from { opacity: 0; transform: translateY(16px) scale(0.96); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* MODE MOBILE: SATU LAYAR PENUH (FULLSCREEN NATIVE APP EXPERIENCE) */
    @media (max-width: 767px) {
        .pakubot-card {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100vw !important;
            height: 100% !important;
            height: 100dvh !important;
            max-height: 100dvh !important;
            border-radius: 0 !important;
            border: none !important;
            box-shadow: none !important;
            z-index: 100000 !important;
            animation: chatOpenMobile 0.32s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }

        /* Hilangkan launcher saat fullscreen agar tidak mengganggu */
        .pakubot-wrapper.open .pakubot-drag-container {
            display: none !important;
        }
    }
    @keyframes chatOpenMobile {
        from { opacity: 0; transform: translateY(100%); }
        to { opacity: 1; transform: translateY(0); }
    }

    .pakubot-wrapper.open .pakubot-card {
        display: flex;
    }

    /* Header */
    .pakubot-header {
        padding: 14px 18px;
        background: linear-gradient(135deg, #1e1b4b 0%, #31107f 40%, #065f46 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
        cursor: move;
    }
    @media (max-width: 767px) {
        .pakubot-header {
            padding-top: calc(14px + env(safe-area-inset-top, 0px));
            cursor: default;
        }
    }
    .pakubot-wrapper.avatar-female .pakubot-header {
        background: linear-gradient(135deg, #581c87 0%, #a21caf 55%, #be123c 100%);
    }

    .pakubot-avatar-wrap {
        position: relative;
    }
    .pakubot-avatar {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #ffffff;
        overflow: hidden;
    }
    .header-robot-img {
        width: 32px;
        height: 32px;
        object-fit: contain;
    }
    .mini-robot-img {
        width: 22px;
        height: 22px;
        object-fit: contain;
    }
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
        cursor: move;
    }
    .pakubot-wrapper.avatar-female .pakubot-header {
        background: linear-gradient(135deg, #581c87 0%, #a21caf 55%, #be123c 100%);
    }

    .pakubot-avatar-wrap {
        position: relative;
    }
    .pakubot-avatar {
        width: 40px;
        height: 40px;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #ffffff;
    }
    .avatar-status-dot {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #10b981;
        border: 2px solid #5116d0;
    }

    .pakubot-header-btn {
        background: rgba(255, 255, 255, 0.14);
        border: none;
        color: #ffffff;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s, transform 0.2s;
        font-size: 0.95rem;
    }
    .pakubot-header-btn:hover {
        background: rgba(255, 255, 255, 0.28);
        transform: scale(1.05);
    }
    .avatar-toggle-btn {
        font-size: 1.1rem;
        background: rgba(255, 255, 255, 0.22);
    }

    /* Body Messages */
    .pakubot-body {
        flex: 1;
        padding: 16px;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 14px;
        scroll-behavior: smooth;
    }

    .chat-date-divider {
        text-align: center;
        margin: 2px 0 8px;
    }
    .chat-date-divider span {
        background: #e2e8f0;
        color: #64748b;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .chat-msg {
        display: flex;
        gap: 10px;
        max-width: 90%;
        animation: msgIn 0.22s ease-out;
    }
    @keyframes msgIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .bot-msg {
        align-self: flex-start;
    }
    .user-msg {
        align-self: flex-end;
        flex-direction: row-reverse;
    }

    .chat-avatar-mini {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        background: rgba(81, 22, 208, 0.12);
        color: #5116d0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .pakubot-wrapper.avatar-female .chat-avatar-mini {
        background: rgba(192, 38, 211, 0.12);
        color: #a21caf;
    }

    .chat-bubble {
        padding: 11px 14px;
        border-radius: 18px;
        font-size: 0.86rem;
        line-height: 1.52;
        word-break: break-word;
    }
    .bot-msg .chat-bubble {
        background: #ffffff;
        color: #1e293b;
        border-top-left-radius: 4px;
        border: 1px solid rgba(81, 22, 208, 0.1);
        box-shadow: 0 4px 12px rgba(30, 27, 75, 0.04);
    }
    .user-msg .chat-bubble {
        background: linear-gradient(135deg, #5116d0 0%, #6d28d9 100%);
        color: #ffffff;
        border-top-right-radius: 4px;
        box-shadow: 0 4px 14px rgba(81, 22, 208, 0.25);
    }
    .pakubot-wrapper.avatar-female .user-msg .chat-bubble {
        background: linear-gradient(135deg, #9333ea 0%, #c026d3 100%);
    }

    .chat-bubble a {
        color: #5116d0;
        font-weight: 700;
        text-decoration: underline;
    }
    .user-msg .chat-bubble a {
        color: #fde68a;
    }

    /* Quick Chips */
    .quick-chip-container {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .quick-chip {
        padding: 5px 11px;
        border-radius: 50px;
        font-size: 0.74rem;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
    }
    .quick-chip:hover {
        background: rgba(81, 22, 208, 0.08);
        border-color: #5116d0;
        color: #5116d0;
        transform: translateY(-1px);
    }
    .highlight-chip {
        background: #fef3c7;
        color: #92400e;
        border-color: #fde68a;
    }
    .highlight-chip:hover {
        background: #fde68a;
        border-color: #d97706;
        color: #78350f;
    }

    /* Typing Indicator */
    .pakubot-typing-box {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 4px 16px 8px;
        background: #f8fafc;
    }
    .typing-bubble {
        padding: 8px 12px;
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.1);
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .typing-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #8b5cf6;
        animation: typingDot 1.4s infinite ease-in-out;
    }
    .typing-dot:nth-child(1) { animation-delay: 0s; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typingDot {
        0%, 80%, 100% { transform: scale(0.6); opacity: 0.4; }
        40% { transform: scale(1); opacity: 1; }
    }

    /* Footer Input */
    .pakubot-footer {
        padding: 12px 14px;
        background: #ffffff;
        border-top: 1px solid rgba(81, 22, 208, 0.08);
        flex-shrink: 0;
    }
    .pakubot-input-group {
        display: flex;
        align-items: center;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 3px 6px 3px 14px;
        transition: all 0.2s ease;
    }
    .pakubot-input-group:focus-within {
        border-color: #5116d0;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(81, 22, 208, 0.1);
    }
    .pakubot-input {
        flex: 1;
        border: none;
        background: transparent;
        padding: 8px 0;
        font-size: 0.88rem;
        color: #1e293b;
        outline: none;
    }
    .pakubot-send-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #5116d0;
        color: #ffffff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    .pakubot-send-btn:hover {
        background: #4312ab;
        transform: scale(1.05);
    }
    .admin-direct-link {
        font-size: 0.72rem;
        font-weight: 700;
        color: #10b981;
        text-decoration: none;
    }
    .admin-direct-link:hover { text-decoration: underline; }
</style>

<script>
    let pakubotHistory = [];
    let isWidgetDragging = false;
    let dragStartX = 0, dragStartY = 0;
    let initialLeft = 0, initialTop = 0;

    // Inisialisasi Avatar Mode (Default robot, tersimpan di localStorage)
    let currentAvatarMode = localStorage.getItem('pakubot_avatar_mode') || 'robot';

    function applyAvatarMode(mode) {
        currentAvatarMode = mode;
        localStorage.setItem('pakubot_avatar_mode', mode);
        
        const widget = document.getElementById('pakubot-widget');
        const charLabel = document.getElementById('currentCharLabel');
        const botName = document.getElementById('headerBotName');
        const botSub = document.getElementById('headerSubText');
        const tooltipTitle = document.getElementById('tooltipTitle');
        const tooltipDesc = document.getElementById('tooltipDesc');
        const greeting = document.getElementById('welcomeGreeting');

        if (mode === 'female') {
            widget.classList.remove('avatar-robot');
            widget.classList.add('avatar-female');
            if (charLabel) charLabel.innerText = 'Nadia (Customer Service AI)';
            if (botName) botName.innerText = 'Nadia AI Concierge';
            if (botSub) botSub.innerText = 'Customer Service Ramah Pakuan Food Court';
            if (tooltipTitle) tooltipTitle.innerText = 'Hai! Saya Kak Nadia 👋';
            if (tooltipDesc) tooltipDesc.innerText = 'Mau tanya stan kosong atau menu favorit? Chat yuk!';
            if (greeting) greeting.innerHTML = 'Halo! 👋 Saya <strong>Nadia</strong>, asisten virtual ramah Pakuan Food Court.';
        } else {
            widget.classList.remove('avatar-female');
            widget.classList.add('avatar-robot');
            if (charLabel) charLabel.innerText = 'PakuBot (Robot AI)';
            if (botName) botName.innerText = 'PakuBot AI';
            if (botSub) botSub.innerText = 'Asisten Virtual Pakuan Food Court • 24 Jam';
            if (tooltipTitle) tooltipTitle.innerText = 'Halo! Butuh bantuan? 👋';
            if (tooltipDesc) tooltipDesc.innerText = 'Tanya kios kosong, menu, atau sewa ke AI yuk!';
            if (greeting) greeting.innerHTML = 'Halo! 👋 Saya <strong>PakuBot</strong>, asisten virtual resmi Pakuan Food Court.';
        }
    }

    function toggleAvatarMode() {
        const nextMode = (currentAvatarMode === 'robot') ? 'female' : 'robot';
        applyAvatarMode(nextMode);
    }

    // Toggle Buka/Tutup Chat
    function togglePakubot() {
        if (isWidgetDragging) return;
        const widget = document.getElementById('pakubot-widget');
        widget.classList.toggle('open');
        
        dismissPakubotTooltip();

        if (widget.classList.contains('open')) {
            setTimeout(() => {
                const input = document.getElementById('pakubotInput');
                if (input) input.focus();
                scrollPakubotToBottom();
            }, 150);
        }
    }

    function dismissPakubotTooltip(e) {
        if (e) e.stopPropagation();
        const tooltip = document.getElementById('pakubot-tooltip');
        if (tooltip) {
            tooltip.style.opacity = '0';
            tooltip.style.pointerEvents = 'none';
            setTimeout(() => tooltip.remove(), 250);
        }
    }

    function scrollPakubotToBottom() {
        const msgContainer = document.getElementById('pakubotMessages');
        if (msgContainer) {
            msgContainer.scrollTop = msgContainer.scrollHeight;
        }
    }

    function sendQuickQuestion(questionText) {
        const input = document.getElementById('pakubotInput');
        if (input) {
            input.value = questionText;
            handlePakubotSubmit(new Event('submit'));
        }
    }

    function handlePakubotSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('pakubotInput');
        const question = (input?.value || '').trim();
        if (!question) return;

        // 1. Tampilkan pesan user di chat window
        appendMessage('user', question);
        input.value = '';

        // Simpan ke riwayat lokal
        pakubotHistory.push({ role: 'user', text: question });

        // 2. Tampilkan typing indicator
        showTypingIndicator(true);

        // 3. Ambil CSRF Token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        // 4. Request AJAX ke backend controller
        fetch("{{ route('chatbot.ask') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                question: question,
                history: pakubotHistory.slice(-4)
            })
        })
        .then(async response => {
            const data = await response.json().catch(() => null);
            if (!response.ok) {
                const errMsg = data?.reply || data?.message || 'Status ' + response.status;
                throw new Error(errMsg);
            }
            return data;
        })
        .then(data => {
            showTypingIndicator(false);
            if (data && data.reply) {
                appendMessage('bot', data.reply);
                pakubotHistory.push({ role: 'model', text: data.reply });
            } else {
                appendMessage('bot', 'Maaf, terjadi kendala saat merespons. Anda dapat bertanya kembali atau menghubungi Admin WhatsApp.');
            }
        })
        .catch(err => {
            showTypingIndicator(false);
            console.error('PakuBot Error:', err);
            appendMessage('bot', 'Mohon maaf, respon AI sedang diproses atau terjadi kendala. Anda juga dapat langsung bertanya ke Admin via WhatsApp: <a href="https://wa.me/6281398082771" target="_blank">0813-9808-2771</a>.');
        });
    }

    function showTypingIndicator(show) {
        const typingEl = document.getElementById('pakubotTyping');
        if (typingEl) {
            typingEl.style.display = show ? 'flex' : 'none';
            if (show) scrollPakubotToBottom();
        }
    }

    function appendMessage(sender, text) {
        const msgContainer = document.getElementById('pakubotMessages');
        if (!msgContainer) return;

        const msgDiv = document.createElement('div');
        msgDiv.className = 'chat-msg ' + (sender === 'user' ? 'user-msg' : 'bot-msg');

        let formattedText = formatChatText(text);

        if (sender === 'bot') {
            msgDiv.innerHTML = `
                <div class="chat-avatar-mini">
                    <span class="msg-avatar-robot"><i class="bi bi-robot"></i></span>
                    <span class="msg-avatar-female">👩‍💼</span>
                </div>
                <div class="chat-bubble">
                    ${formattedText}
                </div>
            `;
        } else {
            msgDiv.innerHTML = `
                <div class="chat-bubble">
                    ${formattedText}
                </div>
            `;
        }

        msgContainer.appendChild(msgDiv);
        scrollPakubotToBottom();
    }

    function formatChatText(raw) {
        let safe = raw
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        safe = safe.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        safe = safe.replace(/\[(.*?)\]\((https?:\/\/.*?|\/.*?)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');
        safe = safe.replace(/^[•*]\s*(.*)$/gm, '• $1');
        safe = safe.replace(/\n/g, '<br>');

        return safe;
    }

    function resetPakubotChat() {
        pakubotHistory = [];
        const msgContainer = document.getElementById('pakubotMessages');
        if (msgContainer) {
            msgContainer.innerHTML = `
                <div class="chat-date-divider">
                    <span>Percakapan Baru</span>
                </div>
                <div class="chat-msg bot-msg">
                    <div class="chat-avatar-mini">
                        <span class="msg-avatar-robot"><i class="bi bi-robot"></i></span>
                        <span class="msg-avatar-female">👩‍💼</span>
                    </div>
                    <div class="chat-bubble">
                        <p class="mb-2">Halo kembali! 👋 Ada yang ingin ditanyakan lagi tentang Pakuan Food Court?</p>
                        <div class="quick-chip-container mt-2">
                            <button type="button" class="quick-chip highlight-chip" onclick="sendQuickQuestion('Apakah ada tenant atau kios kosong?')">🏢 Ada Tenant Kosong?</button>
                            <button type="button" class="quick-chip" onclick="sendQuickQuestion('Rekomendasikan menu makanan enak!')">🍽️ Menu Favorit</button>
                            <button type="button" class="quick-chip" onclick="sendQuickQuestion('Bagaimana cara sewa kios kemitraan?')">📋 Sewa Kios</button>
                        </div>
                    </div>
                </div>
            `;
        }
    }

    // =========================================================================
    // FITUR DRAGGABLE (BISA DIGESER / DIPINDAHKAN POSISINYA)
    // =========================================================================
    function initDraggableWidget() {
        const widget = document.getElementById('pakubot-widget');
        const handle = document.getElementById('pakubot-launcher');
        if (!widget || !handle) return;

        function onPointerDown(e) {
            // Jika di mobile layar kecil, jangan aktifkan dragging agar tidak bentrok dengan tap/scroll
            if (window.innerWidth <= 767) return;

            if (widget.classList.contains('open') && !e.target.closest('#pakubotPanelHeader')) return;

            isWidgetDragging = false;
            dragStartX = e.clientX || (e.touches && e.touches[0].clientX);
            dragStartY = e.clientY || (e.touches && e.touches[0].clientY);

            const rect = widget.getBoundingClientRect();
            initialLeft = rect.left;
            initialTop = rect.top;

            window.addEventListener('mousemove', onPointerMove, { passive: false });
            window.addEventListener('touchmove', onPointerMove, { passive: false });
            window.addEventListener('mouseup', onPointerUp);
            window.addEventListener('touchend', onPointerUp);
        }

        function onPointerMove(e) {
            const currentX = e.clientX || (e.touches && e.touches[0].clientX);
            const currentY = e.clientY || (e.touches && e.touches[0].clientY);

            const deltaX = currentX - dragStartX;
            const deltaY = currentY - dragStartY;

            if (Math.abs(deltaX) > 6 || Math.abs(deltaY) > 6) {
                isWidgetDragging = true;
                document.getElementById('pakubot-drag-handle')?.classList.add('is-dragging');

                let newLeft = initialLeft + deltaX;
                let newTop = initialTop + deltaY;

                const maxLeft = window.innerWidth - widget.offsetWidth - 12;
                const maxTop = window.innerHeight - widget.offsetHeight - 12;
                newLeft = Math.max(12, Math.min(newLeft, maxLeft));
                newTop = Math.max(12, Math.min(newTop, maxTop));

                widget.style.right = 'auto';
                widget.style.bottom = 'auto';
                widget.style.left = newLeft + 'px';
                widget.style.top = newTop + 'px';

                localStorage.setItem('pakubot_pos_x', newLeft);
                localStorage.setItem('pakubot_pos_y', newTop);
            }
        }

        function onPointerUp() {
            window.removeEventListener('mousemove', onPointerMove);
            window.removeEventListener('touchmove', onPointerMove);
            window.removeEventListener('mouseup', onPointerUp);
            window.removeEventListener('touchend', onPointerUp);

            document.getElementById('pakubot-drag-handle')?.classList.remove('is-dragging');
            setTimeout(() => { isWidgetDragging = false; }, 80);
        }

        handle.addEventListener('mousedown', onPointerDown);
        handle.addEventListener('touchstart', onPointerDown, { passive: true });

        const panelHeader = document.getElementById('pakubotPanelHeader');
        if (panelHeader) {
            panelHeader.addEventListener('mousedown', onPointerDown);
            panelHeader.addEventListener('touchstart', onPointerDown, { passive: true });
        }

        // Restore posisi sebelumnya jika ada (hanya untuk desktop)
        if (window.innerWidth > 767) {
            const savedX = localStorage.getItem('pakubot_pos_x');
            const savedY = localStorage.getItem('pakubot_pos_y');
            if (savedX && savedY) {
                const posX = parseInt(savedX, 10);
                const posY = parseInt(savedY, 10);
                if (posX >= 0 && posX < window.innerWidth - 60 && posY >= 0 && posY < window.innerHeight - 60) {
                    widget.style.right = 'auto';
                    widget.style.bottom = 'auto';
                    widget.style.left = posX + 'px';
                    widget.style.top = posY + 'px';
                }
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        applyAvatarMode(currentAvatarMode);
        initDraggableWidget();
    });

    setTimeout(() => {
        dismissPakubotTooltip();
    }, 8000);
</script>
