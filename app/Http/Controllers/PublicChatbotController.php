<?php

namespace App\Http\Controllers;

use App\Models\TenantMasuk;
use App\Models\MenuTenant;
use App\Models\MenuRekomendasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PublicChatbotController extends Controller
{
    /**
     * Endpoint untuk menerima pertanyaan dari widget chatbot publik.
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

        // 1. Ambil data real-time dari database/cache untuk konteks AI
        $context = $this->buildFoodCourtContext();

        // 2. Cek apakah ada GEMINI_API_KEY (support config caching & env)
        $geminiKey = trim(config('services.gemini.api_key') ?: env('GEMINI_API_KEY', ''));

        if (!empty($geminiKey)) {
            try {
                $geminiReply = $this->askGemini($question, $context, $geminiKey);
                if (!empty($geminiReply)) {
                    return response()->json([
                        'status' => 'success',
                        'reply' => $geminiReply,
                        'source' => 'gemini-ai',
                        'suggestions' => $this->detectSuggestionsFromContext($question),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('Gemini API call failed, falling back to smart rule engine: ' . $e->getMessage());
            }
        }

        // 3. Fallback cerdas: Smart Rule Engine
        $localReply = $this->smartRuleEngine($question, $context);

        return response()->json([
            'status' => 'success',
            'reply' => $localReply['text'],
            'source' => 'knowledge-engine',
            'suggestions' => $localReply['suggestions'] ?? $this->detectSuggestionsFromContext($question),
        ]);
    }

    /**
     * Memanggil Google Gemini API dengan prompt konteks database.
     */
    private function askGemini(string $question, array $context, string $apiKey): ?string
    {
        $prompt = "Anda adalah PakuBot, asisten virtual resmi Pakuan Food Court di Universitas Pakuan Bogor.\n"
            . "Tugas Anda adalah melayani pengunjung, mahasiswa, dosen, dan calon mitra dengan ramah, informatif, dan santun dalam bahasa Indonesia.\n\n"
            . "Data Resmi Pakuan Food Court:\n"
            . "- Lokasi: Gedung Graha Pakuan Siliwangi (GPS) Lantai 3, Universitas Pakuan, Jl. Pakuan No. 1, Ciheuleut, Bogor.\n"
            . "- Jam Operasional: Buka setiap hari (Senin - Minggu) pukul 09.00 - 21.00 WIB.\n"
            . "- Fasilitas: Area Smoking & Area Non-Smoking, Toilet Pria/Wanita, Tangga & Lift ke Lt.3, Toko Minimarket, Gudang logistik, Stopkontak & WiFi gratis, Mushola kampus terdekat.\n"
            . "- Prosedur Sewa Kios: Sistem Waiting List 3 Tahap (1. Pengajuan proposal online di /formulir-proposal -> 2. Seleksi kurasi SPV, MO, GM -> 3. Food testing & kontrak sewa). Bisa juga langsung konsultasi ke Admin WA.\n"
            . "- Kontak CS & Admin WhatsApp: 0813-9808-2771 (https://wa.me/6281398082771)\n"
            . "- Email Resmi: pkm.office@unpak.ac.id\n"
            . "- Halaman Saran & Kritik: /saran\n"
            . "- Halaman Denah 3D: /info-sewa#denah-3d-section\n"
            . "- Daftar Tenant Kuliner: " . implode(', ', $context['tenants_list']) . "\n"
            . "- Rekomendasi Menu: " . implode(', ', $context['recommended_menus']) . "\n"
            . "- Sampel Menu & Harga: " . implode('; ', array_slice($context['menu_samples'], 0, 25)) . "\n\n"
            . "Panduan Gaya Menjawab:\n"
            . "1. Jawab secara ringkas, luwes, dan nyaman dibaca (hindari paragraf terlalu panjang).\n"
            . "2. Gunakan emoji yang cocok dan tebalkan (bold) poin penting.\n"
            . "3. Jika pengunjung bertanya rekomendasi makanan/minuman, berikan saran spesifik dari data di atas beserta nama stan dan harganya.\n"
            . "4. Jika bertanya di luar topik Pakuan Food Court, tanggapi dengan sopan bahwa Anda adalah asisten khusus Pakuan Food Court.\n\n"
            . "Pertanyaan Pengunjung:\n" . $question;

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 800,
            ]
        ];

        // Model Gemini aktif (gemini-3.8-flash adalah model standar terbaru Google AI Studio)
        $models = [
            'gemini-3.8-flash',
            'gemini-3.5-flash',
            'gemini-flash-latest',
            'gemini-2.5-flash-lite',
            'gemini-3.1-flash-lite'
        ];

        foreach ($models as $model) {
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
            
            try {
                $response = Http::timeout(10)->post($endpoint, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                    if (!empty($reply)) {
                        return trim($reply);
                    }
                } else {
                    Log::warning("Gemini {$model} returned status: " . $response->status() . " Body: " . substr($response->body(), 0, 200));
                }
            } catch (\Throwable $err) {
                Log::warning("Gemini {$model} request exception: " . $err->getMessage());
            }
        }

        return null;
    }

    /**
     * Smart Rule Engine (Selalu aktif 100% jika Gemini tidak merespons atau offline).
     */
    private function smartRuleEngine(string $question, array $context): array
    {
        $q = strtolower($question);

        // 1. Salam / Sapaan
        if (preg_match('/\b(halo|hai|pagi|siang|sore|malam|assalamualaikum|ass|bot|tes|test|paku|pakubot)\b/i', $q)) {
            $hour = (int) date('H');
            if ($hour >= 5 && $hour < 11) $waktu = 'Selamat pagi';
            elseif ($hour >= 11 && $hour < 15) $waktu = 'Selamat siang';
            elseif ($hour >= 15 && $hour < 18) $waktu = 'Selamat sore';
            else $waktu = 'Selamat malam';

            return [
                'text' => "👋 {$waktu}! Saya **PakuBot**, asisten virtual pintar Pakuan Food Court. Ada yang bisa saya bantu hari ini?\n\nAnda bisa menanyakan seputar:\n• 🍽️ **Rekomendasi menu & harga**\n• 🏪 **Daftar tenant kuliner yang buka**\n• 📍 **Jam buka, denah 3D, & fasilitas**\n• 📋 **Syarat & alur pengajuan sewa kios**\n• 💬 **Kontak langsung admin pengelola**",
                'suggestions' => ['🍽️ Rekomendasi Menu Enak', '🏪 Tenant yang Buka', '📍 Jam Buka & Lokasi', '📋 Cara Sewa Kios'],
            ];
        }

        // 2. Pertanyaan Sewa Kios / Kemitraan / Proposal
        if (preg_match('/\b(sewa|kios|stan|stand|slot|mitra|kemitraan|kontrak|buka toko|daftar tenant|proposal|harga sewa|tarif|waiting list)\b/i', $q)) {
            return [
                'text' => "🏢 **Informasi Sewa Kios & Kemitraan Pakuan Food Court**\n\nPengajuan kios menggunakan **Sistem Antrean (Waiting List)** 3 tahap:\n1. **Pengajuan Berkas**: Kirim proposal usaha kuliner Anda melalui formulir online atau admin.\n2. **Kurasi & Seleksi**: Ditinjau oleh tim SPV, MO, dan General Manager (menu, konsep, keunikan rasa).\n3. **ACC & Penempatan**: Food testing, penandatanganan kontrak, dan serah terima kunci stan.\n\n👉 **Ingin mengajukan proposal langsung?**\nSilakan kunjungi menu [**Formulir Proposal**](/formulir-proposal) atau konsultasikan ketersediaan kios dengan Admin Kemitraan via WhatsApp di **[0813-9808-2771](https://wa.me/6281398082771)**.",
                'suggestions' => ['📝 Ajukan Proposal Online', '🗺️ Cek Slot di Denah 3D', '💬 Chat WhatsApp Admin'],
            ];
        }

        // 3. Jam Operasional & Lokasi
        if (preg_match('/\b(jam|buka|tutup|lokasi|alamat|lantai|gedung|tempat|dimana|posisi|operasional)\b/i', $q)) {
            return [
                'text' => "📍 **Lokasi & Jam Buka Pakuan Food Court**\n\n• **Lokasi**: Gedung Graha Pakuan Siliwangi (GPS) **Lantai 3**, Kampus Universitas Pakuan, Jl. Pakuan No. 1, Ciheuleut, Kota Bogor.\n• **Jam Operasional**: Buka setiap hari (**Senin – Minggu**) pukul **09.00 – 21.00 WIB**.\n• **Akses**: Tersedia lift dan tangga utama langsung menuju lantai 3.",
                'suggestions' => ['🗺️ Lihat Denah 3D', '🍽️ Menu Rekomendasi', '💬 Hubungi Admin'],
            ];
        }

        // 4. Fasilitas
        if (preg_match('/\b(toilet|wc|mushola|sholat|solat|smoking|merokok|rokok|non smoking|wifi|colokan|stopkontak|lift|tangga|minimarket|gudang|fasilitas)\b/i', $q)) {
            return [
                'text' => "✨ **Fasilitas di Pakuan Food Court (Lt. 3)**:\n\n• 🚻 **Toilet Pria & Wanita**: Terletak dekat lorong lift & tangga.\n• 🚬 **Area Smoking**: Tersedia di sisi terbuka/semi-outdoor.\n• 🚭 **Area Non-Smoking (AC)**: Area utama bersantap yang nyaman & sejuk.\n• 🪜 **Tangga & 🛗 Lift**: Akses mudah langsung dari lantai dasar.\n• 🛒 **Toko Minimarket & Gudang**: Belanja kebutuhan ringan & logistik.\n• 🔌 **Stopkontak & WiFi**: Banyak tersedia di area meja untuk kenyamanan nugas/bekerja.\n• 🕌 **Mushola**: Tersedia di gedung utama kampus berjarak dekat dari food court.\n\nAnda dapat melihat posisi presisi fasilitas di [**Denah 3D Interaktif**](/info-sewa#denah-3d-section).",
                'suggestions' => ['🗺️ Buka Denah 3D', '🍽️ Rekomendasi Menu', '🏪 Daftar Tenant'],
            ];
        }

        // 5. Menu Hemat / Murah
        if (preg_match('/\b(murah|hemat|budget|terjangkau|harga|di bawah 20|di bawah 15|di bawah 25|10 ribu|20 ribu)\b/i', $q)) {
            $cheapMenus = collect();
            try {
                $cheapMenus = MenuTenant::where('harga_menu', '<=', 25000)
                    ->with('tenant')
                    ->inRandomOrder()
                    ->limit(5)
                    ->get();
            } catch (\Throwable $e) {}

            if ($cheapMenus->isNotEmpty()) {
                $list = "";
                foreach ($cheapMenus as $m) {
                    $tenantName = $m->tenant ? $m->tenant->nama_tenant : 'Tenant FC';
                    $hargaFmt = 'Rp ' . number_format($m->harga_menu, 0, ',', '.');
                    $list .= "• **{$m->nama_menu}** — {$hargaFmt} *(Stan: {$tenantName})*\n";
                }

                return [
                    'text' => "💰 **Rekomendasi Menu Hemat (Di Bawah Rp 25.000)**:\n\n{$list}\nCocok untuk santap siang hemat mahasiswa & civitas akademika! Mau pesan sekarang? Langsung kunjungi stannya di Lantai 3 ya! 😋",
                    'suggestions' => ['🍽️ Menu Lainnya', '🏪 Semua Tenant', '📍 Lokasi Kios'],
                ];
            }
        }

        // 6. Pencarian Menu Berdasarkan Kata Kunci
        $foodKeywords = ['ayam', 'bebek', 'mie', 'bakso', 'nasi', 'kopi', 'coffee', 'teh', 'tea', 'es', 'juice', 'jus', 'pedas', 'goreng', 'bakar', 'soto', 'burger', 'dimsum', 'snack', 'roti', 'seblak'];
        $matchedKeyword = null;
        foreach ($foodKeywords as $kw) {
            if (str_contains($q, $kw)) {
                $matchedKeyword = $kw;
                break;
            }
        }

        if ($matchedKeyword) {
            $foundMenus = collect();
            try {
                $foundMenus = MenuTenant::where('nama_menu', 'like', "%{$matchedKeyword}%")
                    ->orWhere('jenis_menu', 'like', "%{$matchedKeyword}%")
                    ->orWhere('kategori_menu', 'like', "%{$matchedKeyword}%")
                    ->with('tenant')
                    ->limit(5)
                    ->get();
            } catch (\Throwable $e) {}

            if ($foundMenus->isNotEmpty()) {
                $list = "";
                foreach ($foundMenus as $m) {
                    $tenantName = $m->tenant ? $m->tenant->nama_tenant : 'Tenant FC';
                    $hargaFmt = 'Rp ' . number_format($m->harga_menu, 0, ',', '.');
                    $list .= "• **{$m->nama_menu}** — {$hargaFmt} *(Stan: {$tenantName})*\n";
                }

                return [
                    'text' => "🍽️ **Menu Pilihan dengan Kata Kunci '{$matchedKeyword}'**:\n\n{$list}\nSemua menu di atas bisa Anda nikmati langsung di Pakuan Food Court Lt. 3. Mau cari rekomendasi lainnya?",
                    'suggestions' => ['☕ Minuman & Kopi', '🍗 Menu Ayam', '🏪 Cek Daftar Tenant'],
                ];
            }
        }

        // 7. Daftar Tenant
        if (preg_match('/\b(tenant|stan|stand|toko|warung|jual apa|ada apa aja|daftar tenant)\b/i', $q)) {
            $tenants = collect();
            try {
                $tenants = TenantMasuk::where('is_open', true)->limit(8)->get();
                if ($tenants->isEmpty()) {
                    $tenants = TenantMasuk::limit(8)->get();
                }
            } catch (\Throwable $e) {}

            if ($tenants->isNotEmpty()) {
                $list = "";
                foreach ($tenants as $t) {
                    $status = $t->is_open ? '🟢 Buka' : '🔴 Istirahat';
                    $list .= "• **{$t->nama_tenant}** [{$status}]\n";
                }

                return [
                    'text' => "🏪 **Daftar Stan & Tenant Kuliner di Pakuan Food Court**:\n\n{$list}\n👉 Untuk melihat foto menu lengkap tiap tenant, Anda bisa langsung buka halaman [**Tenant & Menu**](/tenants).",
                    'suggestions' => ['🍽️ Rekomendasi Menu', '📍 Jam Buka & Lokasi', '📋 Cara Sewa Kios'],
                ];
            }
        }

        // 8. Komplain / Saran
        if (preg_match('/\b(komplain|keluhan|saran|kritik|kecewa|masukan|lapor)\b/i', $q)) {
            return [
                'text' => "🙏 **Kami Sangat Menghargai Masukan Anda**\n\nUntuk menyampaikan kritik, saran fasilitas, atau keluhan pelayanan stan secara resmi kepada manajemen, Anda dapat:\n1. Mengisi [**Formulir Saran & Masukan**](/saran).\n2. Menghubungi langsung Customer Service via WhatsApp di **[0813-9808-2771](https://wa.me/6281398082771)**.\n\nSetiap masukan akan segera ditindaklanjuti untuk kenyamanan bersama.",
                'suggestions' => ['✍️ Buka Form Saran', '💬 Chat WhatsApp CS'],
            ];
        }

        // 9. Default Fallback
        return [
            'text' => "Terima kasih atas pertanyaannya! 😊\n\nSebagai asisten virtual Pakuan Food Court, saya dapat membantu Anda mengetahui:\n• 🍽️ **Rekomendasi menu & kisaran harga**\n• 🏪 **Daftar tenant kuliner aktif**\n• 📍 **Jam operasional (09.00 - 21.00 WIB) & lokasi Lt. 3**\n• 🏢 **Informasi antrean sewa kios & proposal kemitraan**\n\nAtau jika Anda membutuhkan bantuan staf langsung, silakan klik tombol di bawah untuk terhubung ke WhatsApp Admin pengelola ya!",
            'suggestions' => ['🍽️ Rekomendasi Menu', '🏪 Daftar Tenant', '📋 Info Sewa Kios', '💬 Chat Admin WhatsApp'],
        ];
    }

    /**
     * Ringkasan data dari database dengan caching ringan dan proteksi koneksi.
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
            $tenants = TenantMasuk::select('nama_tenant', 'is_open', 'kode_tenant')
                ->limit(20)
                ->get()
                ->map(fn($t) => $t->nama_tenant . ($t->is_open ? ' (Buka)' : ''))
                ->toArray();

            $recommended = MenuRekomendasi::select('nama_menu', 'harga_menu', 'asal_tenant_nama')
                ->limit(10)
                ->get()
                ->map(fn($m) => "{$m->nama_menu} (Rp " . number_format($m->harga_menu, 0, ',', '.') . " - {$m->asal_tenant_nama})")
                ->toArray();

            $menuSamples = MenuTenant::with('tenant:id,nama_tenant')
                ->select('nama_menu', 'harga_menu', 'tenant_masuk_id')
                ->inRandomOrder()
                ->limit(30)
                ->get()
                ->map(function ($m) {
                    $tName = $m->tenant ? $m->tenant->nama_tenant : 'Tenant FC';
                    return "{$m->nama_menu} (Rp " . number_format($m->harga_menu, 0, ',', '.') . " di {$tName})";
                })
                ->toArray();

            return [
                'tenants_list' => !empty($tenants) ? $tenants : $defaultTenants,
                'recommended_menus' => !empty($recommended) ? $recommended : $defaultRecommended,
                'menu_samples' => !empty($menuSamples) ? $menuSamples : $defaultSamples,
            ];
        } catch (\Throwable $e) {
            Log::info('Database query skipped in context build: ' . $e->getMessage());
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
            '🍽️ Rekomendasi Menu Enak',
            '🏪 Daftar Tenant yang Buka',
            '💰 Menu Hemat di Bawah 20rb',
            '📍 Jam Buka & Lokasi',
            '📋 Cara Sewa Kios',
        ];
    }

    private function detectSuggestionsFromContext(string $q): array
    {
        $q = strtolower($q);
        if (str_contains($q, 'sewa') || str_contains($q, 'kios') || str_contains($q, 'proposal')) {
            return ['📝 Formulir Proposal Online', '🗺️ Denah 3D Kios', '💬 Chat WhatsApp Admin'];
        }
        if (str_contains($q, 'menu') || str_contains($q, 'makan') || str_contains($q, 'harga')) {
            return ['🍗 Rekomendasi Menu Ayam', '☕ Minuman Segar & Kopi', '💰 Menu Hemat di Bawah 20rb'];
        }
        return $this->getDefaultSuggestions();
    }
}
