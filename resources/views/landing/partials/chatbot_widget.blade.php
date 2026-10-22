{{-- ══════════════════════════════════════════════════════════════
     PAKUBOT AI CONCIERGE WIDGET (FLOATING CHATBOT 24 JAM)
══════════════════════════════════════════════════════════════ --}}

<div id="pakubot-widget" class="pakubot-wrapper">
    {{-- Pop-up Tooltip Sambutan (Muncul diawal) --}}
    <div id="pakubot-tooltip" class="pakubot-welcome-tooltip">
        <div class="d-flex align-items-center gap-2">
            <span class="tooltip-wave">👋</span>
            <div class="flex-grow-1">
                <p class="mb-0 fw-bold" style="font-size: 0.8rem; color: #1e1b4b;">Hai! Butuh bantuan?</p>
                <p class="mb-0 text-muted" style="font-size: 0.72rem;">Tanya menu, jam buka, atau sewa kios ke AI yuk!</p>
            </div>
            <button type="button" class="btn-close-tooltip" onclick="dismissPakubotTooltip(event)">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </div>

    {{-- Tombol Mengambang (Launcher) --}}
    <button type="button" id="pakubot-launcher" class="pakubot-fab" onclick="togglePakubot()" aria-label="Buka Chat AI">
        <div class="fab-pulse-ring"></div>
        <div class="fab-icon-box">
            <i class="bi bi-robot fs-4 fab-icon-open"></i>
            <i class="bi bi-chevron-down fs-4 fab-icon-close"></i>
        </div>
        <span class="fab-label d-none d-sm-inline">Tanya PakuBot AI</span>
        <span class="fab-online-dot"></span>
    </button>

    {{-- Modal / Panel Chatbot --}}
    <div id="pakubot-panel" class="pakubot-card">
        {{-- Header Chatbot --}}
        <div class="pakubot-header">
            <div class="d-flex align-items-center gap-2.5">
                <div class="pakubot-avatar-wrap">
                    <div class="pakubot-avatar">
                        <i class="bi bi-robot"></i>
                    </div>
                    <span class="avatar-status-dot"></span>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-1.5">
                        <h6 class="mb-0 fw-extrabold text-white" style="font-size: 0.95rem; letter-spacing: -0.01em;">PakuBot AI</h6>
                        <span class="badge rounded-pill bg-warning text-dark px-2 py-0.5 fw-bold" style="font-size: 0.65rem;">
                            <i class="bi bi-stars"></i> Smart AI
                        </span>
                    </div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Asisten Pintar Pakuan Food Court • 24 Jam</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-1">
                <button type="button" class="pakubot-header-btn" onclick="resetPakubotChat()" title="Reset Percakapan">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
                <button type="button" class="pakubot-header-btn" onclick="togglePakubot()" title="Tutup Chat">
                    <i class="bi bi-dash-lg"></i>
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
                <div class="chat-avatar-mini">
                    <i class="bi bi-robot"></i>
                </div>
                <div class="chat-bubble">
                    <p class="mb-2">Halo! 👋 Saya <strong>PakuBot</strong>, asisten virtual pintar Pakuan Food Court.</p>
                    <p class="mb-2">Ada yang bisa saya bantu hari ini? Anda bisa menanyakan rekomendasi kuliner, daftar tenant, jam buka, fasilitas, atau prosedur sewa stan kios!</p>
                    <div class="quick-chip-container mt-2" id="initialChips">
                        <button type="button" class="quick-chip" onclick="sendQuickQuestion('Rekomendasikan menu makanan enak dan favorit di sini!')">
                            🍽️ Menu Favorit
                        </button>
                        <button type="button" class="quick-chip" onclick="sendQuickQuestion('Daftar tenant kuliner apa saja yang ada?')">
                            🏪 Daftar Tenant
                        </button>
                        <button type="button" class="quick-chip" onclick="sendQuickQuestion('Ada rekomendasi menu hemat di bawah 25 ribu?')">
                            💰 Menu Hemat < 25rb
                        </button>
                        <button type="button" class="quick-chip" onclick="sendQuickQuestion('Jam berapa food court buka dan tutup?')">
                            📍 Jam Buka & Lokasi
                        </button>
                        <button type="button" class="quick-chip" onclick="sendQuickQuestion('Bagaimana cara dan syarat sewa kios kemitraan?')">
                            📋 Syarat Sewa Kios
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Typing Indicator --}}
        <div id="pakubotTyping" class="pakubot-typing-box" style="display: none;">
            <div class="chat-avatar-mini">
                <i class="bi bi-robot"></i>
            </div>
            <div class="typing-bubble">
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
            </div>
            <small class="text-muted ms-2" style="font-size: 0.72rem;">PakuBot sedang berpikir...</small>
        </div>

        {{-- Dynamic Chips Container --}}
        <div id="pakubotDynamicChips" class="pakubot-dynamic-chips" style="display: none;"></div>

        {{-- Footer Input Bar --}}
        <div class="pakubot-footer">
            <form id="pakubotForm" onsubmit="handlePakubotSubmit(event)">
                <div class="pakubot-input-group">
                    <input type="text" id="pakubotInput" class="pakubot-input"
                        placeholder="Tanya menu, tenant, sewa kios..." autocomplete="off">
                    <button type="submit" id="pakubotSendBtn" class="pakubot-send-btn" title="Kirim Pesan">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </form>
            <div class="d-flex justify-content-between align-items-center mt-1.5 px-1">
                <small class="text-muted" style="font-size: 0.68rem;">
                    <i class="bi bi-shield-check text-success me-1"></i>Didukung Database Real-Time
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
       PAKUBOT CHATBOT STYLES
    ══════════════════════════════════════════════════════════ */
    .pakubot-wrapper {
        position: fixed;
        z-index: 1050;
        bottom: 28px;
        right: 28px;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
    }
    @media (max-width: 767px) {
        .pakubot-wrapper {
            bottom: 84px; /* Supaya tidak menutupi Bottom Navigation bar mobile */
            right: 16px;
        }
    }

    /* Floating Action Button (FAB) */
    .pakubot-fab {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 18px 10px 14px;
        border-radius: 50px;
        background: linear-gradient(135deg, #5116d0 0%, #059669 100%);
        color: #ffffff;
        border: none;
        cursor: pointer;
        box-shadow: 0 10px 28px rgba(81, 22, 208, 0.38);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        user-select: none;
    }
    .pakubot-fab:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 14px 34px rgba(81, 22, 208, 0.48);
    }
    .pakubot-fab:active {
        transform: scale(0.97);
    }

    .fab-pulse-ring {
        position: absolute;
        inset: -4px;
        border-radius: 50px;
        border: 2px solid rgba(81, 22, 208, 0.45);
        animation: fabPulse 2.2s infinite;
        pointer-events: none;
    }
    @keyframes fabPulse {
        0% { transform: scale(1); opacity: 0.8; }
        50% { transform: scale(1.08); opacity: 0.2; }
        100% { transform: scale(1.15); opacity: 0; }
    }

    .fab-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
    }
    .fab-icon-close { display: none; }
    .pakubot-wrapper.open .fab-icon-open { display: none; }
    .pakubot-wrapper.open .fab-icon-close { display: inline-block; }

    .fab-label {
        font-size: 0.88rem;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .fab-online-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 0 2px #5116d0;
    }

    /* Welcome Tooltip */
    .pakubot-welcome-tooltip {
        position: absolute;
        bottom: 64px;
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

    /* Chat Card / Modal */
    .pakubot-card {
        display: none;
        position: absolute;
        bottom: 68px;
        right: 0;
        width: 380px;
        height: 560px;
        max-height: calc(100vh - 120px);
        background: #ffffff;
        border-radius: 26px;
        border: 1px solid rgba(81, 22, 208, 0.12);
        box-shadow: 0 22px 55px rgba(30, 27, 75, 0.18);
        flex-direction: column;
        overflow: hidden;
        animation: chatOpen 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @media (max-width: 480px) {
        .pakubot-card {
            width: calc(100vw - 32px);
            right: 0;
            height: 500px;
        }
    }
    @keyframes chatOpen {
        from { opacity: 0; transform: translateY(16px) scale(0.96); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .pakubot-wrapper.open .pakubot-card {
        display: flex;
    }

    /* Header */
    .pakubot-header {
        padding: 14px 18px;
        background: linear-gradient(135deg, #32107d 0%, #5116d0 55%, #065f46 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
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
        transition: background 0.2s;
        font-size: 0.95rem;
    }
    .pakubot-header-btn:hover {
        background: rgba(255, 255, 255, 0.28);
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
        margin: 4px 0 10px;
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
        max-width: 88%;
        animation: msgIn 0.25s ease-out;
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
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .chat-bubble {
        padding: 11px 14px;
        border-radius: 18px;
        font-size: 0.86rem;
        line-height: 1.5;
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

    /* Dynamic Chips below message area */
    .pakubot-dynamic-chips {
        padding: 6px 14px;
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        display: flex;
        gap: 6px;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .pakubot-dynamic-chips::-webkit-scrollbar { display: none; }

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

    function togglePakubot() {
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
            setTimeout(() => tooltip.remove(), 300);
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

                // Render saran cepat baru jika ada
                if (data.suggestions && data.suggestions.length > 0) {
                    renderDynamicChips(data.suggestions);
                }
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

        // Parse markdown sederhana (bold, line breaks, bullet points)
        let formattedText = formatChatText(text);

        if (sender === 'bot') {
            msgDiv.innerHTML = `
                <div class="chat-avatar-mini">
                    <i class="bi bi-robot"></i>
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
        // Escape HTML tags
        let safe = raw
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        // Bold: **text**
        safe = safe.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

        // Links: [Text](url)
        safe = safe.replace(/\[(.*?)\]\((https?:\/\/.*?|\/.*?)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');

        // Bullet points: • or *
        safe = safe.replace(/^[•*]\s*(.*)$/gm, '• $1');

        // Line breaks
        safe = safe.replace(/\n/g, '<br>');

        return safe;
    }

    function renderDynamicChips(suggestions) {
        const container = document.getElementById('pakubotDynamicChips');
        if (!container) return;

        container.innerHTML = '';
        suggestions.forEach(sug => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'quick-chip';
            btn.innerText = sug;
            btn.onclick = () => sendQuickQuestion(sug);
            container.appendChild(btn);
        });
        container.style.display = 'flex';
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
                        <i class="bi bi-robot"></i>
                    </div>
                    <div class="chat-bubble">
                        <p class="mb-2">Halo kembali! 👋 Ada yang ingin ditanyakan lagi tentang Pakuan Food Court?</p>
                        <div class="quick-chip-container mt-2">
                            <button type="button" class="quick-chip" onclick="sendQuickQuestion('Rekomendasikan menu makanan enak!')">🍽️ Menu Favorit</button>
                            <button type="button" class="quick-chip" onclick="sendQuickQuestion('Daftar tenant yang buka apa saja?')">🏪 Tenant Buka</button>
                            <button type="button" class="quick-chip" onclick="sendQuickQuestion('Bagaimana cara sewa kios kemitraan?')">📋 Sewa Kios</button>
                        </div>
                    </div>
                </div>
            `;
        }
        const dynamicChips = document.getElementById('pakubotDynamicChips');
        if (dynamicChips) dynamicChips.style.display = 'none';
    }

    // Auto dismiss tooltip after 9 seconds if not opened
    setTimeout(() => {
        dismissPakubotTooltip();
    }, 9000);
</script>
