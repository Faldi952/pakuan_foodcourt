<div class="finance-overview">
    <button type="button" class="finance-tile" onclick="openPage('tagihan', 'Piutang & Inventaris')"><span>Total piutang</span><strong class="amount-due">Rp {{ number_format($financialSummary['outstanding'], 0, ',', '.') }}</strong><small>{{ $financialSummary['unpaid_count'] }} invoice belum lunas &middot; Lihat rincian &#8599;</small></button>
    <button type="button" class="finance-tile" onclick="openPage('tagihan', 'Piutang & Inventaris')"><span>Lewat jatuh tempo</span><strong class="amount-due">Rp {{ number_format($financialSummary['overdue'], 0, ',', '.') }}</strong><small>Bagian piutang yang melewati jatuh tempo</small></button>
    <button type="button" class="finance-tile" onclick="openPage('pembayaran', 'Riwayat Pembayaran')"><span>Total pembayaran tercatat</span><strong class="amount-paid">Rp {{ number_format($financialSummary['paid'], 0, ',', '.') }}</strong><small>Lihat riwayat pembayaran &#8599;</small></button>
</div>
