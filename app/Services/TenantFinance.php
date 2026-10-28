<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Pembayaran;
use App\Models\TenantMasuk;
use Illuminate\Database\Eloquent\Builder;

class TenantFinance
{
    public function invoices(TenantMasuk $tenant): Builder
    {
        return Invoice::where(function ($query) use ($tenant) {
            $query->where('tenant_masuk_id', $tenant->id)
                ->orWhere(function ($legacy) use ($tenant) {
                    $legacy->whereNull('tenant_masuk_id')
                        ->where('nama_tenant', $tenant->nama_tenant)
                        ->where('kode_tenant', $tenant->kode_tenant);
                });
        })->withSum('pembayarans', 'jumlah_dibayar');
    }

    public function payments(TenantMasuk $tenant): Builder
    {
        return Pembayaran::where(function ($query) use ($tenant) {
            $query->whereIn('invoice_id', $this->invoices($tenant)->select('invoices.id'))
                ->orWhere(function ($legacy) use ($tenant) {
                    $legacy->whereNull('invoice_id')
                        ->where('nama_tenant', $tenant->nama_tenant)
                        ->where('kode_tenant', $tenant->kode_tenant);
                });
        });
    }

    public function remaining(Invoice $invoice): float
    {
        // Calculate each invoice in cents; an overpayment must not cancel another invoice.
        $billed = (int) round((float) $invoice->jumlah_tagihan * 100);
        $paid = (int) round((float) $invoice->pembayarans_sum_jumlah_dibayar * 100);

        return max(0, $billed - $paid) / 100;
    }

    public function summary(TenantMasuk $tenant): array
    {
        $outstanding = 0;
        $overdue = 0;
        $unpaidCount = 0;

        foreach ($this->invoices($tenant)->get() as $invoice) {
            $cents = (int) round($this->remaining($invoice) * 100);
            $outstanding += $cents;
            if ($cents > 0) {
                $unpaidCount++;
                if ($invoice->tanggal_jatuh_tempo && $invoice->tanggal_jatuh_tempo->lt(today())) {
                    $overdue += $cents;
                }
            }
        }

        return [
            'outstanding' => $outstanding / 100,
            'overdue' => $overdue / 100,
            'unpaid_count' => $unpaidCount,
            'paid' => (float) $this->payments($tenant)->sum('jumlah_dibayar'),
        ];
    }
}
