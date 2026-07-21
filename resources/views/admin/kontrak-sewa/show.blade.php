@extends('layouts.admin')

@section('title', 'Cetak Kontrak - ' . $kontrakSewa->tenantMasuk->nama_tenant)

@section('content')
<!-- Tombol Navigasi (Sembunyi saat Print) -->
<div class="max-w-5xl mx-auto mb-6 flex justify-between items-center no-print">
    <a href="{{ route('admin.kontrak-sewa.index') }}" class="flex items-center text-gray-600 hover:text-black">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar
    </a>
    <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700 transition">
        Cetak Dokumen / Simpan PDF
    </button>
</div>

<!-- KOP SURAT UNTUK PRINT (hanya muncul saat print di setiap halaman) -->
<div class="hidden print:block fixed top-0 left-0 right-0 z-50">
    <img src="{{ asset('images/kop-surat.jpeg') }}" alt="Kop Surat" class="w-full max-h-32 object-contain">
</div>

<!-- CONTAINER DOKUMEN -->
<div class="max-w-5xl mx-auto bg-white p-20 shadow-2xl border printable-area mb-10 relative">
    <!-- SPASI UNTUK KOP SURAT DI TAMPILAN NORMAL -->
    <div class="print:hidden h-32"></div>

    <div class="document-body" style="font-family: 'Times New Roman', Times, serif; color: black; line-height: 1.5; font-size: 12pt;">

        <!-- JUDUL UTAMA -->
        <div class="text-center mb-8">
            <h1 class="text-xl font-bold underline uppercase">KONTRAK PERJANJIAN PENYEWAAN TENANT PAKUAN FOOD COURT</h1>
            <p class="font-bold">No. {{ str_pad($kontrakSewa->id, 2, '0', STR_PAD_LEFT) }}/KPPT/PKM/{{ date('m/Y', strtotime($kontrakSewa->tanggal_mulai)) }}</p>
        </div>

        <!-- PEMBUKA -->
        <p class="mb-6 text-justify">
            Pada hari ini, <strong>{{ \Carbon\Carbon::parse($kontrakSewa->tanggal_mulai)->translatedFormat('l') }}</strong>
            tanggal <strong>{{ \Carbon\Carbon::parse($kontrakSewa->tanggal_mulai)->translatedFormat('d') }}</strong>
            bulan <strong>{{ \Carbon\Carbon::parse($kontrakSewa->tanggal_mulai)->translatedFormat('F') }}</strong>
            tahun <strong>{{ \Carbon\Carbon::parse($kontrakSewa->tanggal_mulai)->translatedFormat('Y') }}</strong>
            telah dibuat dan ditandatangani kontrak perjanjian penyewaan tenant Pakuan Food Court, oleh dan antara:
        </p>

        <!-- PIHAK PERTAMA -->
        <table class="w-full mb-4 border-none border-spacing-0">
            <tr>
                <td width="30" valign="top">1.</td>
                <td width="130" valign="top">Nama</td>
                <td width="20" valign="top">:</td>
                <td class="font-bold">Dadang Rohendi S.H</td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">Pekerjaan</td>
                <td valign="top">:</td>
                <td>Direktur</td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">Alamat</td>
                <td valign="top">:</td>
                <td>Gedung Graha Pakuan Siliwangi Lt.2 Universitas Pakuan, Bogor</td>
            </tr>
            <tr>
                <td></td>
                <td colspan="3" class="pt-2 italic font-bold">Untuk selanjutnya disebut sebagai PIHAK PERTAMA.</td>
            </tr>
        </table>

        <!-- PIHAK KEDUA -->
        <table class="w-full mb-6 border-none border-spacing-0">
            <tr>
                <td width="30" valign="top">2.</td>
                <td width="130" valign="top">Nama</td>
                <td width="20" valign="top">:</td>
                <td class="font-bold uppercase">{{ $kontrakSewa->tenantMasuk->nama_pemilik }}</td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">No Ktp</td>
                <td valign="top">:</td>
                <td>{{ $kontrakSewa->tenantMasuk->no_ktp ?? '............................................' }}</td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">Alamat</td>
                <td valign="top">:</td>
                <td>{{ $kontrakSewa->tenantMasuk->alamat ?? '................................................................................' }}</td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">No Tlp</td>
                <td valign="top">:</td>
                <td>{{ $kontrakSewa->tenantMasuk->no_whatsapp }}</td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">Nama Tenant</td>
                <td valign="top">:</td>
                <td class="font-bold">{{ $kontrakSewa->tenantMasuk->nama_tenant }}</td>
            </tr>
            <tr>
                <td></td>
                <td valign="top">Jenis Tenant</td>
                <td valign="top">:</td>
                <td>{{ $kontrakSewa->tenantMasuk->jenisTenant->nama_jenis ?? 'Tenant Sedang' }}</td>
            </tr>
            <tr>
                <td></td>
                <td colspan="3" class="pt-2 italic font-bold">Untuk selanjutnya disebut sebagai PIHAK KEDUA.</td>
            </tr>
        </table>

        <!-- PENDAHULUAN -->
        <p class="mb-6 text-justify">Kedua belah pihak sepakat untuk mengikat diri satu sama lain dalam perjanjian, dengan ketentuan dan syarat-syarat yang akan dijelaskan lebih lanjut dalam perjanjian ini :</p>

        <!-- PASAL 1 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 1<br>LINGKUP PERJANJIAN</h3>

            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        PIHAK PERTAMA menyewakan kepada PIHAK KEDUA satu (1) unit
                        <strong>Tenant Sedang</strong> beserta fasilitas sebagai berikut:
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>Daya listrik sebesar 1.300 (seribu tiga ratus) watt.</td></tr>
                            <tr><td valign="top">•</td><td>Meja tenant.</td></tr>
                            <tr><td valign="top">•</td><td>Meja kompor.</td></tr>
                            <tr><td valign="top">•</td><td>Wastafel pencuci piring.</td></tr>
                            <tr><td valign="top">•</td><td>Akses air dan listrik.</td></tr>
                            <tr><td valign="top">•</td><td>Kebersihan area luar tenant dan area Food Court.</td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td class="italic text-sm">
                        Fasilitas tersebut digunakan oleh PIHAK KEDUA untuk kegiatan usaha
                        penjualan makanan dan/atau minuman.
                    </td>
                </tr>
            </table>
        </div>

        <!-- PASAL 2 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 2<br>JANGKA WAKTU PERJANJIAN</h3>

            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        Masa sewa berlaku selama
                        <strong>
                            {{ \Carbon\Carbon::parse($kontrakSewa->tanggal_mulai)->diffInMonths(
                                \Carbon\Carbon::parse($kontrakSewa->tanggal_selesai)
                            ) }} (dua) bulan
                        </strong>,
                        terhitung sejak tanggal
                        <strong>{{ \Carbon\Carbon::parse($kontrakSewa->tanggal_mulai)->translatedFormat('d F Y') }}</strong>
                        sampai dengan tanggal
                        <strong>{{ \Carbon\Carbon::parse($kontrakSewa->tanggal_selesai)->translatedFormat('d F Y') }}</strong>.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        Pembayaran sewa tetap dilakukan setiap bulan oleh PIHAK KEDUA
                        selama masa perjanjian berlangsung.
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td>
                        Perpanjangan masa sewa dapat dilakukan dengan ketentuan sebagai berikut:
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>Seluruh kewajiban pembayaran telah diselesaikan.</td></tr>
                            <tr><td valign="top">•</td><td>Permohonan perpanjangan disampaikan paling lambat 7 (tujuh) hari sebelum masa sewa berakhir.</td></tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <!-- PASAL 3 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 3<br>WAKTU OPERASIONAL</h3>

            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        Hari Senin sampai dengan Sabtu, pukul 07.00 – 18.00 WIB.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        Hari Minggu dan hari libur nasional mengikuti jadwal libur
                        kampus Universitas Pakuan dan dinyatakan tutup.
                    </td>
                </tr>
            </table>
        </div>

        <!-- PASAL 4 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 4<br>BIAYA SEWA, DEPOSIT, DAN PEMBAYARAN</h3>

            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        Biaya sewa tenant ditetapkan sebesar
                        <strong>Rp 1.998.000 (satu juta sembilan ratus sembilan puluh delapan ribu rupiah)</strong>
                        per bulan, sudah termasuk pajak.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        Deposit ditetapkan sebesar
                        <strong>Rp 1.998.000</strong> dan akan dikembalikan paling lambat
                        7 (tujuh) hari kerja setelah masa sewa berakhir, setelah
                        dikurangi biaya kerusakan atau kehilangan inventaris, apabila ada.
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td>
                        Apabila terjadi penambahan daya listrik atau area tenant dari
                        ketentuan awal, maka dikenakan biaya tambahan sebagai berikut:
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>Penambahan daya hingga 300 watt: Rp100.000/bulan.</td></tr>
                            <tr><td valign="top">•</td><td>Penambahan daya 300 – 500 watt: Rp200.000/bulan.</td></tr>
                            <tr><td valign="top">•</td><td>Penambahan daya 500 – 700 watt: Rp300.000/bulan.</td></tr>
                            <tr><td valign="top">•</td><td>Penambahan daya 700 – 1.000 watt: Rp500.000/bulan.</td></tr>
                            <tr><td valign="top">•</td><td>Penambahan area tenant: Rp100.000/m²/bulan.</td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td valign="top">4.</td>
                    <td>
                        Pembayaran dilakukan melalui transfer ke rekening
                        <strong>PT. Pakuan Karya Mandiri
                        No. Rekening 133 0000 8778 78</strong>.
                    </td>
                </tr>
            </table>
        </div>

        <!-- PASAL 5 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 5<br>HAK &amp; KEWAJIBAN</h3>

            <p class="font-bold underline mb-2">HAK PIHAK PERTAMA :</p>
            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        PIHAK PERTAMA berhak menerima pembayaran sewa tenant dari PIHAK KEDUA
                        sebesar Rp 1.998.000 (satu juta sembilan ratus sembilan puluh delapan ribu rupiah)
                        setiap bulan serta deposit sebesar Rp 1.998.000.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        PIHAK PERTAMA berhak memberikan Surat Janji Bayar kepada PIHAK KEDUA
                        apabila terjadi keterlambatan pembayaran sewa tenant.
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td>
                        PIHAK PERTAMA berhak mengeluarkan peraturan di area Food Court
                        guna menjaga keamanan, ketertiban, kenyamanan, dan kebersihan.
                    </td>
                </tr>
                <tr>
                    <td valign="top">4.</td>
                    <td>
                        PIHAK PERTAMA berhak melakukan pemantauan dan evaluasi menu
                        setiap tenant secara berkala.
                    </td>
                </tr>
            </table>

            <br>

            <p class="font-bold underline mb-2">HAK PIHAK KEDUA :</p>
            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        PIHAK KEDUA berhak menjual makanan dan/atau minuman sesuai menu
                        yang telah disetujui oleh PIHAK PERTAMA dan tercantum dalam perjanjian ini.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        PIHAK KEDUA berhak menerima kwitansi resmi atas setiap transaksi pembayaran
                        yang telah dilakukan.
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td>
                        PIHAK KEDUA berhak mendapatkan informasi resmi dan lengkap terkait
                        sosialisasi dan kebijakan yang dikeluarkan oleh PIHAK PERTAMA.
                    </td>
                </tr>
            </table>

            <br>

            <p class="font-bold underline mb-2">KEWAJIBAN PIHAK PERTAMA :</p>
            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        PIHAK PERTAMA berkewajiban mereview proposal yang diajukan oleh PIHAK KEDUA
                        serta memberikan persetujuan menu yang dapat dijual sesuai ketentuan yang berlaku.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        PIHAK PERTAMA berkewajiban mengeluarkan invoice dan bukti pembayaran
                        atas setiap transaksi sewa tenant.
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td>
                        PIHAK PERTAMA berkewajiban menyelenggarakan rapat evaluasi tenant
                        dan sosialisasi paling lambat 6 (enam) bulan sekali.
                    </td>
                </tr>
            </table>

            <br>

            <p class="font-bold underline mb-2">KEWAJIBAN PIHAK KEDUA :</p>
            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        PIHAK KEDUA berkewajiban membayar sewa tenant sebesar Rp 1.998.000
                        setiap bulan paling lambat tanggal 25.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        PIHAK KEDUA berkewajiban menandatangani Surat Janji Bayar bermaterai
                        apabila terjadi keterlambatan pembayaran sewa tenant.
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td>
                        PIHAK KEDUA berkewajiban mematuhi seluruh peraturan yang dikeluarkan
                        oleh PIHAK PERTAMA.
                    </td>
                </tr>
                <tr>
                    <td valign="top">4.</td>
                    <td>
                        PIHAK KEDUA berkewajiban mengajukan persetujuan kepada PIHAK PERTAMA
                        atas setiap penambahan atau perubahan menu yang akan dijual.
                    </td>
                </tr>
                <tr>
                    <td valign="top">5.</td>
                    <td>
                        PIHAK KEDUA berkewajiban menjaga kebersihan tenant dengan memisahkan
                        sampah basah dan kering serta menggunakan fasilitas tenant dengan baik dan benar.
                    </td>
                </tr>
                <tr>
                    <td valign="top">6.</td>
                    <td>
                        PIHAK KEDUA berkewajiban mengikuti rapat evaluasi tenant
                        yang diselenggarakan oleh PIHAK PERTAMA.
                    </td>
                </tr>
            </table>
        </div>

        <!-- PAGE BREAK -->
        <div class="page-break"></div>

        <!-- KOP SURAT DI ATAS PAGE BREAK (untuk konsistensi) -->
        <div class="hidden print:block fixed top-0 left-0 right-0 z-50">
            <img src="{{ asset('images/kop-surat.jpeg') }}" alt="Kop Surat" class="w-full max-h-32 object-contain">
        </div>
        <div class="print:hidden h-32"></div>

        <!-- PASAL 6 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 6<br>SANKSI, TERMINASI, DAN PENAHANAN BARANG</h3>

            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%" class="font-bold">Keterlambatan Pembayaran Sewa</td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>Keterlambatan 1 (satu) hari dikenakan teguran lisan.</td></tr>
                            <tr><td valign="top">•</td><td>2 (dua) hari setelah teguran lisan diberikan Surat Peringatan (SP) 1.</td></tr>
                            <tr><td valign="top">•</td><td>2 (dua) hari setelah SP 1 diberikan Surat Peringatan (SP) 2.</td></tr>
                            <tr><td valign="top">•</td><td>1 (satu) hari setelah SP 2 diberikan Surat Peringatan (SP) 3.</td></tr>
                            <tr><td valign="top">•</td><td>Apabila setelah diterbitkannya SP 3 PIHAK KEDUA masih belum melunasi kewajibannya, maka PIHAK PERTAMA berhak melakukan pemutusan kontrak secara sepihak.</td></tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td valign="top">2.</td>
                    <td class="font-bold">Terminasi karena Menunggak 2 (dua) Bulan</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Apabila PIHAK KEDUA tidak melakukan pembayaran sewa tenant selama 2 (dua) bulan berturut-turut, maka PIHAK PERTAMA berhak memutus kontrak secara sepihak tanpa perlu menunggu berakhirnya masa sewa.</td>
                </tr>

                <tr>
                    <td valign="top">3.</td>
                    <td class="font-bold">Penahanan Barang</td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>Apabila setelah kontrak berakhir atau diputus PIHAK KEDUA masih memiliki tunggakan pembayaran, maka PIHAK PERTAMA berhak menahan barang milik PIHAK KEDUA sebagai jaminan.</td></tr>
                            <tr><td valign="top">•</td><td>Penahanan barang dilakukan dengan jangka waktu maksimal 1 (satu) bulan.</td></tr>
                            <tr><td valign="top">•</td><td>Apabila dalam jangka waktu tersebut kewajiban PIHAK KEDUA tidak diselesaikan, maka PIHAK PERTAMA berhak melakukan pelelangan atas barang yang ditahan.</td></tr>
                            <tr><td valign="top">•</td><td>Hasil pelelangan digunakan untuk melunasi seluruh kewajiban PIHAK KEDUA, dan apabila terdapat kelebihan dana, maka kelebihan tersebut akan dikembalikan kepada PIHAK KEDUA.</td></tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <!-- PASAL 7 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 7<br>FORCE MAJEURE</h3>

            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        Apabila terjadi bencana alam, pandemi, kebijakan pemerintah,
                        atau keadaan darurat lainnya yang berada di luar kemampuan
                        para pihak, maka PIHAK PERTAMA dan PIHAK KEDUA sepakat
                        untuk melakukan musyawarah guna penyesuaian sewa
                        atau terminasi perjanjian tanpa dikenakan sanksi.
                    </td>
                </tr>
            </table>
        </div>

        <!-- PASAL 8 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 8<br>SERAH TERIMA TENANT</h3>

            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        <strong>Awal Kontrak :</strong> PIHAK PERTAMA menyerahkan tenant
                        kepada PIHAK KEDUA dalam kondisi siap pakai.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        <strong>Akhir Kontrak :</strong> PIHAK KEDUA wajib mengosongkan tenant
                        paling lambat dalam waktu 1 x 24 (satu kali dua puluh empat) jam
                        setelah kontrak berakhir, di mana barang yang masih berada di dalam
                        tenant dapat dijadikan jaminan pembayaran kepada PIHAK PERTAMA.
                    </td>
                </tr>
            </table>
        </div>

        <!-- PASAL 9 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 9<br>LAIN-LAIN</h3>

            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        Perjanjian ini tidak dapat dialihkan kepada pihak lain tanpa
                        persetujuan tertulis dari PIHAK PERTAMA.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        Apabila PIHAK KEDUA melakukan perubahan konstruksi bangunan
                        yang mengakibatkan perubahan area tenant, maka seluruh hasil
                        perubahan tersebut secara otomatis menjadi hak milik
                        PIHAK PERTAMA.
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td>
                        Hal-hal lain yang belum diatur dalam perjanjian ini akan
                        diselesaikan secara musyawarah untuk mufakat oleh
                        kedua belah pihak.
                    </td>
                </tr>
            </table>
        </div>

        <!-- PASAL 10 -->
        <div class="pasal mt-8 text-justify">
            <h3 class="font-bold text-center uppercase mb-4">Pasal 10<br>PENYELESAIAN SENGKETA</h3>

            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%">
                        Apabila timbul perselisihan yang berkaitan dengan pelaksanaan
                        perjanjian ini, baik mengenai hak maupun kewajiban para pihak,
                        maka akan diselesaikan terlebih dahulu secara musyawarah
                        untuk mufakat.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td>
                        Apabila penyelesaian secara musyawarah untuk mufakat tidak
                        tercapai, maka para pihak sepakat memilih domisili hukum
                        yang tetap dan umum di Kantor Panitera
                        Pengadilan Negeri Kota Bogor.
                    </td>
                </tr>
            </table>
        </div>

        <!-- PENUTUP -->
        <p class="mt-10 text-justify">
            Demikian Perjanjian Sewa-Menyewa ini dibuat rangkap 2 (dua),
            masing-masing mempunyai kekuatan hukum yang sama, dan
            ditandatangani oleh kedua belah pihak di Bogor,
            pada tanggal {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}.
        </p>

        <!-- TANDA TANGAN -->
        <div class="mt-20 text-center">
            <p class="mb-12">Bogor, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>

            <div class="flex justify-center gap-80 mb-6">
                <div class="text-center">
                    <p class="font-bold uppercase">PIHAK PERTAMA</p>
                </div>
                <div class="text-center">
                    <p class="font-bold uppercase">PIHAK KEDUA</p>
                </div>
            </div>

            <div class="h-24"></div>

            <div class="flex justify-center gap-80">
                <div class="text-center">
                    <p class="font-bold underline mb-1">DADANG ROHENDI S.H</p>
                    <p class="text-sm italic">Direktur</p>
                </div>
                <div class="text-center">
                    <p class="font-bold underline uppercase mb-1">{{ $kontrakSewa->tenantMasuk->nama_pemilik }}</p>
                    <p class="text-sm italic">Penyewa Tenant</p>
                </div>
            </div>
        </div>

        <!-- PAGE BREAK UNTUK TATA TERTIB -->
        <div class="page-break"></div>

        <!-- KOP SURAT UNTUK HALAMAN TATA TERTIB -->
        <div class="hidden print:block fixed top-0 left-0 right-0 z-50">
            <img src="{{ asset('images/kop-surat.jpeg') }}" alt="Kop Surat" class="w-full max-h-32 object-contain">
        </div>
        <div class="print:hidden h-32"></div>

        <!-- TATA TERTIB SEWA TENANT -->
        <div class="mt-8" style="font-family:'Times New Roman', Times, serif; font-size:11pt; line-height:1.5; color:black">
            <h2 class="text-center font-bold underline uppercase mb-6">TATA TERTIB SEWA TENANT</h2>

            <!-- A. KETENTUAN UMUM -->
            <p class="font-bold uppercase mb-2">A. KETENTUAN UMUM</p>
            <table width="100%" cellpadding="4" cellspacing="0" style="margin-bottom: 16px;">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%" class="text-justify">
                        Dilarang menjual minuman beralkohol, air mineral merek apa pun,
                        makanan/minuman tidak halal, serta produk di luar daftar menu
                        yang telah disetujui oleh Pengelola Food Court.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td class="text-justify">
                        Operasional:
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>Waktu operasional tenant: 07.00 – 18.00 WIB.</td></tr>
                            <tr><td valign="top">•</td><td>Waktu loading barang: 08.00 – 15.00 WIB (Senin – Jumat).</td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td class="text-justify">
                        Kebersihan Tenant:
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>Tenant wajib menjaga kebersihan dengan memisahkan sampah basah dan kering.</td></tr>
                            <tr><td valign="top">•</td><td>Sampah wajib dikemas dalam plastik tertutup sebelum dibuang ke TPS.</td></tr>
                            <tr><td valign="top">•</td><td>Dilarang membuang sampah dan minyak ke dalam saluran pembuangan.</td></tr>
                        </table>
                    </td>
                </tr>
            </table>

            <!-- B. PENGGUNAAN FASILITAS -->
            <p class="font-bold uppercase mb-2">B. PENGGUNAAN FASILITAS</p>
            <table width="100%" cellpadding="4" cellspacing="0" style="margin-bottom: 16px;">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%" class="text-justify">
                        Tabung gas dan regulator wajib bersertifikat SNI serta dilengkapi pengaman otomatis.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td class="text-justify">
                        Selang gas wajib diganti setiap 1 (satu) bulan atau apabila ditemukan kerusakan.
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td class="text-justify">
                        Dilarang menyimpan tabung gas di area umum Food Court.
                    </td>
                </tr>
                <tr>
                    <td valign="top">4.</td>
                    <td class="text-justify">
                        Daya listrik sesuai tipe tenant:
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>Kecil: 900 watt</td></tr>
                            <tr><td valign="top">•</td><td>Sedang: 1.300 watt</td></tr>
                            <tr><td valign="top">•</td><td>Besar: 2.200 watt</td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td valign="top">5.</td>
                    <td class="text-justify">
                        Penambahan daya listrik dikenakan biaya tambahan sesuai ketentuan:
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>≤ 300 watt: Rp100.000/bulan</td></tr>
                            <tr><td valign="top">•</td><td>300 – 500 watt: Rp200.000/bulan</td></tr>
                            <tr><td valign="top">•</td><td>500 – 700 watt: Rp300.000/bulan</td></tr>
                            <tr><td valign="top">•</td><td>700 – 1000 watt: Rp500.000/bulan</td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td valign="top">6.</td>
                    <td class="text-justify">
                        Penambahan area tenant dikenakan biaya sebesar Rp100.000/m²/bulan.
                    </td>
                </tr>
                <tr>
                    <td valign="top">7.</td>
                    <td class="text-justify">
                        Tenant wajib mematikan seluruh lampu dan keran air pada saat operasional berakhir.
                    </td>
                </tr>
            </table>

            <!-- C. SANKSI & PENGAWASAN -->
            <p class="font-bold uppercase mb-2">C. SANKSI & PENGAWASAN</p>
            <table width="100%" cellpadding="4" cellspacing="0" style="margin-bottom: 16px;">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%" class="text-justify">
                        Apabila terjadi keterlambatan pembayaran sewa, maka dikenakan tahapan sanksi sebagai berikut:
                        <table width="100%" cellpadding="3" cellspacing="0">
                            <tr><td width="4%" valign="top">•</td><td>Teguran lisan.</td></tr>
                            <tr><td valign="top">•</td><td>2 hari setelah teguran → Surat Peringatan (SP) 1.</td></tr>
                            <tr><td valign="top">•</td><td>2 hari setelah SP 1 → SP 2.</td></tr>
                            <tr><td valign="top">•</td><td>1 hari setelah SP 2 → SP 3.</td></tr>
                            <tr><td valign="top">•</td><td>Setelah SP 3 belum dilakukan pembayaran → Pemutusan kontrak.</td></tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td class="text-justify">
                        Daftar menu yang dijual wajib disetujui Pengelola Food Court dan akan dilakukan pengawasan secara berkala.
                        Pembaruan menu (penambahan atau pengurangan) wajib mendapatkan persetujuan maksimal
                        3 (tiga) hari kerja setelah pengajuan.
                    </td>
                </tr>
            </table>

            <!-- D. LAIN-LAIN -->
            <p class="font-bold uppercase mb-2">D. LAIN-LAIN</p>
            <table width="100%" cellpadding="4" cellspacing="0">
                <tr>
                    <td width="4%" valign="top">1.</td>
                    <td width="96%" class="text-justify">
                        Konstruksi bangunan tambahan yang dilakukan oleh tenant menjadi milik Pengelola
                        setelah kontrak berakhir.
                    </td>
                </tr>
                <tr>
                    <td valign="top">2.</td>
                    <td class="text-justify">
                        Barang yang tertinggal lebih dari 1 × 24 jam setelah kontrak berakhir
                        bukan menjadi tanggung jawab Pengelola.
                    </td>
                </tr>
                <tr>
                    <td valign="top">3.</td>
                    <td class="text-justify">
                        Penyabotasean atau tindakan yang mengganggu operasional tenant lain
                        akan dikenakan sanksi hingga pemutusan kontrak.
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<style>
    /* ATURAN KHUSUS UNTUK TAMPILAN PRINT */
    @media print {
        body {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .no-print {
            display: none !important;
        }
        .printable-area {
            box-shadow: none !important;
            border: none !important;
            margin: 0 !important;
            padding-top: 5cm !important; /* Tambah padding atas untuk kop surat */
            width: 100% !important;
        }
        .page-break {
            page-break-before: always;
            padding-top: 5cm !important; /* Tambah padding atas untuk kop surat di halaman baru */
        }
        @page {
            size: A4;
            margin: 0; /* Hapus margin default karena kita gunakan padding */
        }
        table {
            page-break-inside: avoid;
        }
        .pasal {
            page-break-inside: avoid;
        }
    }
</style>
@endsection
