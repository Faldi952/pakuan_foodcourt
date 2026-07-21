<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keterangan Tenant Keluar • {{ $tenantKeluar->nama_tenant }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'fc-primary': '#0D8ABC',
                        'fc-dark': '#1E293B',
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 0;
            }
            body {
                margin: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print { display: none !important; }
            .a4-container {
                width: 210mm !important;
                height: 296mm !important;
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
                overflow: hidden !important;
                page-break-after: avoid !important;
                page-break-inside: avoid !important;
            }
        }
        @media screen {
            .a4-container {
                width: 210mm;
                height: 297mm;
                margin: 20px auto;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }
        }
    </style>
    @php
        if (!function_exists('getHpanelImage')) {
            function getHpanelImage($filename) {
                $paths = [
                    public_path($filename),
                    base_path('../public_html/' . $filename),
                    base_path('public_html/' . $filename),
                    base_path('../../public_html/' . $filename)
                ];

                if (isset($_SERVER['DOCUMENT_ROOT'])) {
                    $paths[] = $_SERVER['DOCUMENT_ROOT'] . '/' . $filename;
                }

                foreach ($paths as $path) {
                    if (file_exists($path)) {
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        return 'data:image/' . $type . ';base64,' . base64_encode($data);
                    }
                }

                // Fallback URL if file not physically found (e.g., standard asset link)
                return asset($filename);
            }
        }
    @endphp
</head>
<body class="bg-gray-100 p-4">
    <!-- Floating Print Button -->
    <div class="fixed top-4 right-4 z-50 no-print flex gap-2">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg flex items-center transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Dokumen
        </button>
        <button onclick="window.close()" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-4 rounded-xl shadow-lg transition">
            Tutup
        </button>
    </div>

    <div class="bg-white border-gray-300 relative a4-container"
         style="background-image: url('{{ getHpanelImage('images/kop-surat.jpeg') }}'); background-position: top center; background-repeat: no-repeat; background-size: 100% 100%;">

        <!-- Konten Surat (Diberi padding-top agar tidak menabrak header Kop Surat yang ada di gambar) -->
        <div class="px-12 pt-[110px] pb-4 flex flex-col h-full">
            <div class="text-right mb-4">
                <h2 class="text-lg font-bold text-red-600 uppercase tracking-widest border-2 border-red-600 px-3 py-1 bg-white/80 backdrop-blur-sm rounded shadow-sm inline-block">TENANT KELUAR</h2>
            </div>
            <!-- Judul Dokumen -->
            <div class="text-center mb-6">
                <h3 class="text-base font-bold text-gray-800 uppercase underline decoration-2">Surat Keterangan Berhenti Sewa</h3>
                <p class="text-xs text-gray-600 mt-1">Nomor: T-OUT/{{ date('Y/m', strtotime($tenantKeluar->tanggal_keluar)) }}/{{ str_pad($tenantKeluar->id, 3, '0', STR_PAD_LEFT) }}</p>
            </div>

            <!-- Paragraf Pembuka -->
            <div class="mb-5 text-gray-800 leading-relaxed text-justify text-sm">
                Dengan hormat,<br>
                Berdasarkan data operasional Pakuan Food Court, dengan ini menerangkan bahwa pengelolaan tenant di bawah ini telah resmi berakhir/berhenti menyewa.
            </div>

            <!-- Detail Tenant -->
            <div class="mb-8 pl-4 border-l-4 border-fc-primary">
                <table class="w-full text-sm">
                    <tbody>
                        <tr>
                            <td class="w-40 py-1.5 font-semibold text-gray-700">Nama Tenant</td>
                            <td class="w-4 text-center">:</td>
                            <td class="py-1.5 text-gray-800 font-bold uppercase">{{ $tenantKeluar->nama_tenant }}</td>
                        </tr>
                        <tr>
                            <td class="w-40 py-1.5 font-semibold text-gray-700">Kode Tenant</td>
                            <td class="w-4 text-center">:</td>
                            <td class="py-1.5 text-gray-800">
                                <span class="bg-red-50 text-red-700 px-2 py-0.5 rounded border border-red-200 font-mono">{{ $tenantKeluar->kode_tenant }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="w-40 py-1.5 font-semibold text-gray-700">Tanggal Keluar</td>
                            <td class="w-4 text-center">:</td>
                            <td class="py-1.5 text-gray-800 font-medium">
                                {{ \Carbon\Carbon::parse($tenantKeluar->tanggal_keluar)->translatedFormat('d F Y') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="w-40 py-1.5 font-semibold text-gray-700 align-top">Keterangan / Alasan</td>
                            <td class="w-4 text-center align-top">:</td>
                            <td class="py-1.5 text-gray-800 align-top italic">
                                "{{ $tenantKeluar->keterangan ?? 'Tidak ada keterangan' }}"
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Paragraf Penutup -->
            <div class="mb-4 text-gray-800 leading-relaxed text-justify text-sm">
                Demikian surat keterangan ini diterbitkan sebagai bukti sah pemberhentian operasional tenant di lingkungan PT. Pakuan Karya Mandiri (Pakuan Food Court) dan dapat dipergunakan sebagaimana mestinya. Seluruh kewajiban atau tagihan yang belum terselesaikan harap diselesaikan sesuai dengan ketentuan yang berlaku.
            </div>

            <!-- Tanda Tangan -->
            <div class="flex justify-between px-8 mt-2">
                <div class="text-center w-56 flex flex-col justify-between items-center h-44">
                    <div>
                        <p class="text-transparent mb-1 no-print">.</p>
                        <p class="font-bold text-gray-800 text-sm">Pemilik Tenant</p>
                    </div>
                    @if($tenantKeluar->ttd_tenant_path)
                        <img src="{{ getHpanelImage($tenantKeluar->ttd_tenant_path) }}" alt="Tanda Tangan Tenant" class="h-20 max-w-full object-contain">
                    @else
                        <div class="h-20"></div>
                    @endif
                    <div class="w-full">
                        <div class="border-b border-gray-800 w-full mb-1"></div>
                        <p class="font-bold text-gray-800 text-sm uppercase leading-none">{{ $tenantKeluar->tenantMasuk->nama_pemilik ?? '.....................................' }}</p>
                        <p class="text-[10px] text-gray-500 uppercase">Pihak Kedua</p>
                    </div>
                </div>

                <div class="text-center w-56 flex flex-col justify-between items-center h-44">
                    <div>
                        <p class="text-gray-700 mb-1 text-xs">Bogor, {{ \Carbon\Carbon::parse($tenantKeluar->tanggal_keluar)->translatedFormat('d F Y') }}</p>
                        <p class="font-bold text-gray-800 text-sm">Spv FC & PM</p>
                    </div>
                    @if($tenantKeluar->ttd_admin_path)
                        <img src="{{ getHpanelImage($tenantKeluar->ttd_admin_path) }}" alt="Tanda Tangan Admin" class="h-20 max-w-full object-contain">
                    @else
                        <div class="h-20"></div>
                    @endif
                    <div class="w-full">
                        <div class="border-b border-gray-800 w-full mb-1"></div>
                        <p class="font-bold text-gray-800 text-sm uppercase leading-none">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-gray-500 uppercase">{{ str_replace('_', ' ', Auth::user()->role) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="absolute bottom-0 w-full py-4 text-center text-xs text-gray-400 bg-gray-50 border-t border-gray-200">
            Dokumen ini dicetak secara otomatis dari Sistem Informasi Pakuan Food Court pada {{ now()->format('d/m/Y H:i') }}.
        </div>
    </div>

    <script>
        // Logika auto close dihapus karena menggunakan tombol navigasi Tutup / Cetak
    </script>


    </script>
</body>
</html>
