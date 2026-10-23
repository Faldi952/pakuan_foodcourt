<?php

namespace App\Http\Controllers;

use App\Models\TenantMasuk;
use App\Models\MenuTenant;
use App\Models\MenuRekomendasi;
use App\Models\FloorPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PublicChatbotController extends Controller
{
    /**
     * Endpoint untuk menerima pertanyaan dari widget chatbot.
     */
    public function ask(Request $request)
    {
        $question = trim($request->input('question', ''));
        $history = $request->input('history', []);

        if (empty($question)) {
            return response()->json([
                'status' => 'error',
                'reply' => 'Silakan ketikkan pertanyaan Anda ya! 😊',
                'suggestions' => $this->getDefaultSuggestions(),
            ], 400);
        }

        // =========================================================================
        // JALUR 1: FAST INSTANT MATCHER (KILAT 0 DETIK)
        // Pertanyaan umum seperti ketersediaan tenant/kios, cara sewa, jam buka,
        // sapaan, dan fasilitas langsung dijawab INSTAN tanpa menunggu Google AI.
        // =========================================================================
        $instantReply = $this->tryInstantMatch($question);
        if ($instantReply !== null) {
            return response()->json([
                'status' => 'success',
                'reply' => $instantReply['text'],
                'source' => 'instant-engine',
                'suggestions' => $instantReply['suggestions'] ?? $this->detectSuggestionsFromContext($question),
            ]);
        }

        // =========================================================================
        // JALUR 2: GOOGLE GEMINI AI (TURBO / LOW LATENCY)
        // Untuk pertanyaan bebas, curhat, rekomendasi selera, atau pertanyaan kompleks.
        // =========================================================================
        $geminiKey = trim(config('services.gemini.api_key') ?: env('GEMINI_API_KEY', ''));

        if (!empty($geminiKey)) {
            try {
                $context = $this->buildFoodCourtContext();
                $geminiReply = $this->askGeminiTurbo($question, $context, $geminiKey);
                if (!empty($geminiReply)) {
                    return response()->json([
                        'status' => 'success',
                        'reply' => $geminiReply,
                        'source' => 'gemini-ai',
                        'suggestions' => $this->detectSuggestionsFromContext($question),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('Gemini Turbo call failed, falling back to smart engine: ' . $e->getMessage());
            }
        }

        // =========================================================================
        // JALUR 3: FALLBACK SMART ENGINE
        // =========================================================================
        $context = $context ?? $this->buildFoodCourtContext();
        $fallbackReply = $this->smartRuleEngine($question, $context);

        return response()->json([
            'status' => 'success',
            'reply' => $fallbackReply['text'],
            'source' => 'smart-engine',
            'suggestions' => $fallbackReply['suggestions'] ?? $this->detectSuggestionsFromContext($question),
        ]);
    }

    /**
     * Fast Instant Matcher: Menjawab pertanyaan populer dalam hitungan 0 detik!
     */
    private function tryInstantMatch(string $question): ?array
    {
        $q = strtolower($question);

        // 1. Pertanyaan: Tenant Kosong / Kios Kosong / Slot Kosong / Mau Buka Stan
        if (
            preg_match('/\b(tenant kosong|kios kosong|slot kosong|stan kosong|stand kosong|ada yang kosong|ada tenant kosong|ketersediaan kios|ketersediaan stan|ketersediaan slot)\b/i', $q) ||
            (str_contains($q, 'kosong') && (str_contains($q, 'tenant') || str_contains($q, 'kios') || str_contains($q, 'stan') || str_contains($q, 'slot')))
        ) {
            return [
                'text' => "🏢 **Informasi Ketersediaan Kios & Tenant di Pakuan Food Court**:\n\n"
                    . "Pengajuan stan/kios saat ini menggunakan **Sistem Antrean (Waiting List)**.\n\n"
                    . "📋 **Ketentuan Kemitraan**:\n"
                    . "• Seluruh pengisian stan dikurasi secara berkala oleh manajemen (Supervisor, MO, dan General Manager) untuk memastikan variasi menu tidak saling bentrok.\n"
                    . "• Ketersediaan stan bersifat dinamis sesuai periode sewa aktif dan kategori produk kuliner yang Anda ajukan.\n\n"
                    . "👉 **Langkah Cepat Bergabung**:\n"
                    . "1. Isi berkas & konsep menu via [**Formulir Pengajuan Kemitraan Stan**](/#form-proposal).\n"
                    . "2. Cek tata letak stan di [**Denah 3D Interaktif**](/info-sewa#denah-3d-section).\n"
                    . "3. Atau konfirmasi langsung ketersediaan slot terkini dengan **Admin Kemitraan via WhatsApp di [0813-9808-2771](https://wa.me/6281398082771?text=Halo%20Admin,%20apakah%20ada%20slot%20kios%20kosong%20di%20Pakuan%20Food%20Court?)**.",
                'suggestions' => ['📝 Formulir Kemitraan Stan', '🗺️ Cek Denah 3D Kios', '💬 Chat WhatsApp Admin'],
            ];
        }

        // 2. Pertanyaan: Cara Sewa / Syarat Sewa / Alur Kemitraan / Biaya Sewa
        if (
            preg_match('/\b(cara sewa|syarat sewa|syarat proposal|biaya sewa|tarif sewa|harga sewa|alur kemitraan|alur sewa|prosedur sewa|buka stan|buka kios)\b/i', $q)
        ) {
            return [
                'text' => "📋 **Alur & Syarat Pengajuan Sewa Kios Kemitraan**:\n\n"
                    . "Pakuan Food Court menerapkan **3 Tahapan Seleksi Kemitraan**:\n"
                    . "1. **Registrasi & Kirim Berkas**: Lengkapi data pengaju, konsep menu, perkiraan harga, dan foto produk via [**Formulir Pengajuan Kemitraan Stan**](/#form-proposal).\n"
                    . "2. **Kurasi Manajemen**: Penilaian oleh tim SPV, MO, dan General Manager terkait kelayakan rasa, keunikan, dan slot yang tersedia.\n"
                    . "3. **Food Testing & Kontrak**: Pengumuman hasil kurasi, jadwal uji rasa, dan penandatanganan kontrak sewa stan.\n\n"
                    . "💬 Butuh panduan format proposal? Hubungi Admin di **[0813-9808-2771](https://wa.me/6281398082771)**.",
                'suggestions' => ['📝 Formulir Kemitraan Stan', '🏢 Ada Tenant Kosong?', '💬 Hubungi Admin WhatsApp'],
            ];
        }

        // 3. Sapaan Ramah (Halo, Hai, Pagi, Siang, Malam, Tes)
        if (preg_match('/^(halo|hai|hallo|hei|pagi|siang|sore|malam|assalamualaikum|tes|test|bot|pakubot)[\s!.]*$/i', trim($q))) {
            $hour = (int) date('H');
            if ($hour >= 5 && $hour < 11) $waktu = 'Selamat pagi';
            elseif ($hour >= 11 && $hour < 15) $waktu = 'Selamat siang';
            elseif ($hour >= 15 && $hour < 18) $waktu = 'Selamat sore';
            else $waktu = 'Selamat malam';

            return [
                'text' => "👋 {$waktu}! Saya **PakuBot**, asisten virtual resmi Pakuan Food Court.\n\nAda yang bisa saya bantu?\n"
                    . "• 🏢 **Info ketersediaan kios & sewa tenant**\n"
                    . "• 🍽️ **Rekomendasi makanan & minuman enak**\n"
                    . "• 🏪 **Daftar tenant yang sedang buka**\n"
                    . "• 📍 **Jam operasional (Senin – Sabtu 07.00 - 18.00 WIB | Tgl Merah Libur)**\n"
                    . "• 🏢 **Jam kantor pengelola (Senin – Jumat 08.00 - 17.00 WIB)**",
                'suggestions' => ['🏢 Ada Tenant Kosong?', '🍽️ Rekomendasi Menu Enak', '🏪 Daftar Tenant Buka', '📍 Jam Buka & Lokasi'],
            ];
        }

        // 4. Jam Operasional & Lokasi
        if (preg_match('/\b(jam buka|jam operasional|jam berapa buka|buka sampai jam|tutup jam berapa|lokasi dimana|alamat dimana|gedung apa|jam kantor|jam office)\b/i', $q)) {
            return [
                'text' => "📍 **Jadwal Operasional Pakuan Food Court**:\n\n"
                    . "🍴 **Pakuan Food Court (Tenant & Kuliner)**:\n"
                    . "• Hari: **Senin – Sabtu** (Tanggal Merah / Libur Nasional Libur)\n"
                    . "• Jam: **07.00 – 18.00 WIB**\n\n"
                    . "🏢 **Office / Kantor Pengelola (Administrasi & Kemitraan)**:\n"
                    . "• Hari: **Senin – Jumat**\n"
                    . "• Jam: **08.00 – 17.00 WIB**\n\n"
                    . "📍 **Lokasi**: Gedung Graha Pakuan Siliwangi (GPS) **Lantai 3**, Universitas Pakuan, Jl. Pakuan No. 1, Ciheuleut, Kota Bogor.\n"
                    . "• Akses: Tersedia lift dan tangga utama langsung menuju lantai 3.",
                'suggestions' => ['🗺️ Lihat Denah 3D', '🍽️ Rekomendasi Menu', '🏢 Info Sewa Kios'],
            ];
        }

        // 5. Fasilitas
        if (preg_match('/\b(toilet|wc|mushola|smoking area|area merokok|non smoking|colokan|stopkontak|wifi|lift|tangga|minimarket)\b/i', $q)) {
            return [
                'text' => "✨ **Fasilitas di Pakuan Food Court (Lantai 3)**:\n\n"
                    . "• 🚻 **Toilet Pria & Wanita**: Di dekat area lift & tangga utama.\n"
                    . "• 🚬 **Area Smoking (Oranye)**: Area semi-outdoor terbuka.\n"
                    . "• 🚭 **Area Non-Smoking (Hijau)**: Ruang makan utama berpendingin udara nyaman.\n"
                    . "• 🪜 **Tangga & 🛗 Lift**: Akses vertikal langsung dari lantai dasar.\n"
                    . "• 🛒 **Minimarket & Gudang**: Belanja kebutuhan harian & logistik stan.\n"
                    . "• 🔌 **Stopkontak & WiFi**: Banyak tersedia untuk belajar atau kerja kelompok.\n\n"
                    . "Posisi lengkapnya bisa dilihat di [**Denah 3D Interaktif**](/info-sewa#denah-3d-section).",
                'suggestions' => ['🗺️ Buka Denah 3D', '🍽️ Menu Rekomendasi', '💬 Hubungi Admin'],
            ];
        }

        return null; // Lanjut ke Gemini AI jika bukan pola instan
    }

    /**
     * Memanggil Google Gemini AI dengan optimasi Turbo (Tanpa Thinking Delay).
     */
    private function askGeminiTurbo(string $question, array $context, string $apiKey): ?string
    {
        // Prompt dibuat sangat terarah agar Gemini langsung menjawab to the point
        $prompt = "Anda adalah PakuBot, asisten resmi Pakuan Food Court di Universitas Pakuan Bogor.\n"
            . "Konteks Resmi:\n"
            . "- Lokasi: Gedung Graha Pakuan Siliwangi Lantai 3, Universitas Pakuan Bogor.\n"
            . "- Jam Operasional Food Court (Tenant & Kuliner): Senin – Sabtu pukul 07.00 - 18.00 WIB (Tanggal Merah / Libur Nasional Libur).\n"
            . "- Jam Operasional Office Management (Administrasi & Sewa): Senin – Jumat pukul 08.00 - 17.00 WIB.\n"
            . "- Sewa Kios: Sistem Waiting List 3 Tahap (Formulir Pengajuan Kemitraan Stan di /#form-proposal). Hubungi Admin WA: 0813-9808-2771 jika ingin tanya slot kosong.\n"
            . "- Fasilitas: Area Smoking/Non-Smoking, Toilet, Lift, Tangga, Minimarket, WiFi & Stopkontak, Denah 3D di /info-sewa#denah-3d-section.\n"
            . "- Tenant: " . implode(', ', array_slice($context['tenants_list'], 0, 10)) . ".\n"
            . "- Menu Pilihan: " . implode(', ', array_slice($context['recommended_menus'], 0, 6)) . ".\n\n"
            . "Instruksi: Jawab pertanyaan berikut dengan ramah, padat, singkat (maksimal 2-3 paragraf), dan sertakan emoji yang relevan.\n\n"
            . "Pertanyaan: " . $question;

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.6,
                'maxOutputTokens' => 350,
                'thinkingConfig' => [
                    'thinkingBudget' => 0 // HAPUS THINKING DELAY: Langsung keluarkan respon!
                ]
            ]
        ];

        $models = ['gemini-3.8-flash', 'gemini-3.5-flash', 'gemini-flash-latest'];

        foreach ($models as $model) {
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
            
            try {
                $response = Http::timeout(6)->post($endpoint, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                    if (!empty($reply)) {
                        return trim($reply);
                    }
                } else {
                    Log::warning("Gemini {$model} returned status: " . $response->status());
                }
            } catch (\Throwable $err) {
                Log::warning("Gemini {$model} request exception: " . $err->getMessage());
            }
        }

        return null;
    }

    /**
     * Smart Rule Engine (Fallback jika internet/API key mengalami kendala).
     */
    private function smartRuleEngine(string $question, array $context): array
    {
        $q = strtolower($question);

        // Pencarian Menu
        $foodKeywords = ['ayam', 'bebek', 'mie', 'bakso', 'nasi', 'kopi', 'coffee', 'teh', 'tea', 'es', 'juice', 'jus', 'pedas', 'goreng', 'bakar', 'soto', 'burger', 'dimsum', 'snack', 'roti', 'seblak'];
        foreach ($foodKeywords as $kw) {
            if (str_contains($q, $kw)) {
                $foundMenus = collect();
                try {
                    $foundMenus = MenuTenant::where('nama_menu', 'like', "%{$kw}%")
                        ->orWhere('jenis_menu', 'like', "%{$kw}%")
                        ->with('tenant')
                        ->limit(4)
                        ->get();
                } catch (\Throwable $e) {}

                if ($foundMenus->isNotEmpty()) {
                    $list = "";
                    foreach ($foundMenus as $m) {
                        $tName = $m->tenant ? $m->tenant->nama_tenant : 'Tenant FC';
                        $harga = 'Rp ' . number_format($m->harga_menu, 0, ',', '.');
                        $list .= "• **{$m->nama_menu}** ({$harga}) di *{$tName}*\n";
                    }
                    return [
                        'text' => "🍽️ **Rekomendasi Menu dengan kata kunci '{$kw}'**:\n\n{$list}\nSemua menu di atas bisa dinikmati langsung di Pakuan Food Court Lantai 3! 😋",
                        'suggestions' => ['☕ Minuman & Kopi', '🍗 Menu Ayam', '🏪 Cek Daftar Tenant'],
                    ];
                }
            }
        }

        // Daftar Tenant
        if (preg_match('/\b(tenant|stan|stand|toko|warung|jual apa|ada apa aja|daftar tenant)\b/i', $q)) {
            $tenants = collect();
            try {
                $tenants = TenantMasuk::where('is_open', true)->limit(6)->get();
                if ($tenants->isEmpty()) $tenants = TenantMasuk::limit(6)->get();
            } catch (\Throwable $e) {}

            if ($tenants->isNotEmpty()) {
                $list = "";
                foreach ($tenants as $t) {
                    $status = $t->is_open ? '🟢 Buka' : '🔴 Istirahat';
                    $list .= "• **{$t->nama_tenant}** [{$status}]\n";
                }
                return [
                    'text' => "🏪 **Daftar Stan & Tenant di Pakuan Food Court**:\n\n{$list}\n👉 Lihat menu lengkap setiap tenant di halaman [**Tenant & Menu**](/tenants).",
                    'suggestions' => ['🍽️ Rekomendasi Menu', '🏢 Info Sewa Kios', '📍 Lokasi & Jam Buka'],
                ];
            }
        }

        return [
            'text' => "Terima kasih atas pertanyaannya! 😊\n\nSebagai asisten virtual Pakuan Food Court, saya dapat membantu Anda mengetahui:\n• 🏢 **Informasi ketersediaan kios & sewa tenant**\n• 🍽️ **Rekomendasi menu makanan & minuman**\n• 🏪 **Daftar tenant kuliner yang buka**\n• 📍 **Jam operasional Food Court (Senin – Sabtu 07.00 - 18.00 WIB | Tgl Merah Libur)**\n• 🏢 **Jam kantor pengelola (Senin – Jumat 08.00 - 17.00 WIB)**\n\nAtau langsung terhubung ke staf pengelola kami via WhatsApp: **[0813-9808-2771](https://wa.me/6281398082771)**.",
            'suggestions' => ['🏢 Ada Tenant Kosong?', '🍽️ Rekomendasi Menu', '🏪 Daftar Tenant Buka', '💬 Chat WhatsApp Admin'],
        ];
    }

    /**
     * Hitung ringkasan ketersediaan kios.
     */
    private function getOccupancySummary(): string
    {
        // Cek jika database aktif dan terhubung cepat
        if (config('database.default') === 'mysql') {
            try {
                // Timeout connection guard
                $activePlan = FloorPlan::on()->where('is_active', true)->first();
                if ($activePlan && !empty($activePlan->layout_data)) {
                    $booths = array_filter($activePlan->layout_data, fn($item) => ($item['type'] ?? '') === 'booth');
                    $total = count($booths);
                    $occupied = count(array_filter($booths, fn($b) => !empty($b['tenant_id']) || ($b['status'] ?? '') === 'terisi'));
                    $available = max(0, $total - $occupied);

                    if ($available > 0) {
                        return "Terdapat sekitar **{$available} slot stan yang berpotensi tersedia** dari total {$total} slot stan di denah.";
                    } else {
                        return "Saat ini seluruh **{$total} slot stan utama terisi penuh**. Pendaftaran dialihkan ke antrean seleksi (*Waiting List*).";
                    }
                }
            } catch (\Throwable $e) {}
        }

        return "Ketersediaan slot kios dikurasi berkala oleh manajemen. Calon mitra diwajibkan mendaftar melalui antrean seleksi *Waiting List*.";
    }

    /**
     * Ringkasan data dari database.
     */
    private function buildFoodCourtContext(): array
    {
        $defaultTenants = ['Ayam Geprek Sambal Korek', 'Kopi Pakuan & Minuman Segar', 'Bakso & Mie Ayam Siliwangi', 'Nasi Goreng Spesial', 'Snack & Dimsum Corner'];
        $defaultRecommended = ['Ayam Geprek Spesial (Rp 18.000)', 'Kopi Susu Gula Aren (Rp 15.000)', 'Mie Ayam Bakso Komplit (Rp 20.000)'];
        $defaultSamples = [
            'Ayam Geprek Sambal Matah (Rp 20.000)',
            'Es Kopi Susu Aren (Rp 15.000)',
            'Mie Goreng Spesial (Rp 18.000)',
            'Bakso Kuah Urat (Rp 22.000)'
        ];

        try {
            $tenants = TenantMasuk::select('nama_tenant', 'is_open')
                ->limit(15)
                ->get()
                ->map(fn($t) => $t->nama_tenant . ($t->is_open ? ' (Buka)' : ''))
                ->toArray();

            $recommended = MenuRekomendasi::select('nama_menu', 'harga_menu', 'asal_tenant_nama')
                ->limit(8)
                ->get()
                ->map(fn($m) => "{$m->nama_menu} (Rp " . number_format($m->harga_menu, 0, ',', '.') . " - {$m->asal_tenant_nama})")
                ->toArray();

            return [
                'tenants_list' => !empty($tenants) ? $tenants : $defaultTenants,
                'recommended_menus' => !empty($recommended) ? $recommended : $defaultRecommended,
                'menu_samples' => $defaultSamples,
            ];
        } catch (\Throwable $e) {
            Log::info('Context query skipped: ' . $e->getMessage());
        }

        return [
            'tenants_list' => $defaultTenants,
            'recommended_menus' => $defaultRecommended,
            'menu_samples' => $defaultSamples,
        ];
    }

    private function getDefaultSuggestions(): array
    {
        return [
            '🏢 Ada Tenant Kosong?',
            '🍽️ Rekomendasi Menu Enak',
            '🏪 Daftar Tenant yang Buka',
            '📋 Cara Sewa Kios',
            '📍 Jam Buka & Lokasi',
        ];
    }

    private function detectSuggestionsFromContext(string $q): array
    {
        $q = strtolower($q);
        if (str_contains($q, 'sewa') || str_contains($q, 'kios') || str_contains($q, 'kosong') || str_contains($q, 'slot')) {
            return ['📝 Formulir Proposal Online', '🗺️ Denah 3D Kios', '💬 Chat WhatsApp Admin'];
        }
        if (str_contains($q, 'menu') || str_contains($q, 'makan') || str_contains($q, 'harga')) {
            return ['🍗 Rekomendasi Menu Ayam', '☕ Minuman Segar & Kopi', '💰 Menu Hemat di Bawah 20rb'];
        }
        return $this->getDefaultSuggestions();
    }
}
