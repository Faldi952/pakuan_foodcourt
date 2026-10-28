<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AdminMenuSubmissionController;
use App\Http\Controllers\TenantAuthController;
use App\Models\Invoice;
use App\Models\JenisTenant;
use App\Models\MenuSubmission;
use App\Models\Pembayaran;
use App\Models\TenantAccount;
use App\Models\TenantMasuk;
use App\Models\User;
use App\Services\TenantFinance;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class TenantDashboardFeaturesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // These tests create only disposable, in-memory tables, never the application database.
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertSame('sqlite', config('database.default'));
        Event::fake();
        Schema::create('tenant_masuks', function (Blueprint $t) {
            $t->id(); $t->string('nama_tenant'); $t->string('kode_tenant');
            $t->string('nama_pemilik')->default('Pemilik'); $t->string('no_whatsapp')->nullable(); $t->timestamps();
        });
        Schema::create('invoices', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('tenant_masuk_id')->nullable();
            $t->string('nama_tenant')->nullable(); $t->string('kode_tenant')->nullable();
            $t->decimal('jumlah_tagihan', 14, 2); $t->date('tanggal_jatuh_tempo')->nullable();
            $t->string('status')->default('unpaid'); $t->timestamps();
        });
        Schema::create('pembayarans', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('invoice_id')->nullable();
            $t->string('nama_tenant')->nullable(); $t->string('kode_tenant')->nullable();
            $t->decimal('jumlah_dibayar', 14, 2); $t->date('tanggal_pembayaran')->nullable(); $t->timestamps();
        });
        Schema::create('jenis_tenants', function (Blueprint $t) {
            $t->id(); $t->string('jenis_tenant'); $t->string('kode_tenant');
            $t->integer('jumlah_tenant')->default(1); $t->decimal('harga_sewa', 14, 2); $t->timestamps();
        });
        Schema::create('menu_submissions', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('tenant_masuk_id'); $t->string('nama_pengaju');
            $t->string('no_whatsapp')->nullable(); $t->text('catatan_tenant')->nullable();
            $t->string('status'); $t->json('payload_json'); $t->text('catatan_admin')->nullable();
            $t->unsignedBigInteger('reviewed_by')->nullable(); $t->timestamp('reviewed_at')->nullable(); $t->timestamps();
        });
    }

    private function tenant(string $code = 'TB 01'): TenantMasuk
    {
        return TenantMasuk::create(['nama_tenant' => 'Kopi Bersama', 'kode_tenant' => $code, 'nama_pemilik' => 'Mitra']);
    }

    private function request(array $data): Request
    {
        $request = Request::create('/tenant/relocation-submission', 'POST', $data);
        $request->setLaravelSession(app('session')->driver());

        return $request;
    }

    public function test_partial_payments_overpayments_and_all_invoices_are_counted(): void
    {
        $tenant = $this->tenant();
        for ($i = 0; $i < 12; $i++) {
            Invoice::create(['tenant_masuk_id' => $tenant->id, 'jumlah_tagihan' => 100.25, 'tanggal_jatuh_tempo' => today()->subDay()]);
        }
        Pembayaran::create(['invoice_id' => 1, 'jumlah_dibayar' => 40.10]);
        Pembayaran::create(['invoice_id' => 2, 'jumlah_dibayar' => 150]);
        $service = new TenantFinance();
        $summary = $service->summary($tenant);
        $this->assertEquals(1062.65, $summary['outstanding']);
        $this->assertEquals(1062.65, $summary['overdue']);
        $this->assertSame(11, $summary['unpaid_count']);
        $this->assertEquals(190.10, $summary['paid']);
        $this->assertCount(8, $service->invoices($tenant)->paginate(8));
    }

    public function test_financial_records_do_not_leak_between_same_named_tenants(): void
    {
        $tenant = $this->tenant();
        $other = $this->tenant('TK 02');
        $own = Invoice::create(['tenant_masuk_id' => $tenant->id, 'jumlah_tagihan' => 100]);
        $foreign = Invoice::create(['tenant_masuk_id' => $other->id, 'nama_tenant' => $tenant->nama_tenant, 'jumlah_tagihan' => 900]);
        Invoice::create(['nama_tenant' => $tenant->nama_tenant, 'kode_tenant' => 'TK 02', 'jumlah_tagihan' => 900]);
        Invoice::create(['nama_tenant' => $tenant->nama_tenant, 'kode_tenant' => 'TB 01', 'jumlah_tagihan' => 50]);
        Pembayaran::create(['invoice_id' => $own->id, 'jumlah_dibayar' => 25]);
        Pembayaran::create(['invoice_id' => $foreign->id, 'nama_tenant' => $tenant->nama_tenant, 'kode_tenant' => 'TB 01', 'jumlah_dibayar' => 800]);
        Pembayaran::create(['nama_tenant' => $tenant->nama_tenant, 'kode_tenant' => 'TK 02', 'jumlah_dibayar' => 500]);
        $summary = (new TenantFinance())->summary($tenant);
        $this->assertEquals(125, $summary['outstanding']);
        $this->assertEquals(25, $summary['paid']);
    }

    private function relocation(): array
    {
        $tenant = $this->tenant();
        $account = new TenantAccount();
        $account->setRelation('tenantMasuk', $tenant);
        Auth::guard('tenant')->setUser($account);
        $type = JenisTenant::create(['jenis_tenant' => 'Tenant Kecil', 'kode_tenant' => 'TK', 'harga_sewa' => 500000]);

        return [$tenant, $type];
    }

    public function test_relocation_is_saved_for_admin_without_moving_the_tenant(): void
    {
        [$tenant, $type] = $this->relocation();
        (new TenantAuthController())->submitRelocationRequest($this->request(['jenis_tenant_id' => $type->id, 'catatan_tenant' => 'Butuh ruang baru']));
        $submission = MenuSubmission::firstOrFail();
        $this->assertSame('pending', $submission->status);
        $this->assertSame('pindah_lokasi', $submission->payload_json[0]['action_type']);
        $this->assertSame($type->id, $submission->payload_json[0]['jenis_tenant_id']);
        $this->assertSame('TB 01', $tenant->fresh()->kode_tenant);
    }

    public function test_duplicate_pending_relocation_is_rejected(): void
    {
        [, $type] = $this->relocation();
        $data = ['jenis_tenant_id' => $type->id, 'catatan_tenant' => 'Pindah'];
        $controller = new TenantAuthController();
        $controller->submitRelocationRequest($this->request($data));
        $this->expectException(ValidationException::class);
        $controller->submitRelocationRequest($this->request($data));
    }

    public function test_invalid_destination_type_is_rejected(): void
    {
        $this->relocation();
        $this->expectException(ValidationException::class);
        (new TenantAuthController())->submitRelocationRequest($this->request(['jenis_tenant_id' => 999, 'catatan_tenant' => 'Pindah']));
    }

    public function test_admin_approval_of_relocation_never_runs_catalog_replacement(): void
    {
        [$tenant, $type] = $this->relocation();
        (new TenantAuthController())->submitRelocationRequest($this->request(['jenis_tenant_id' => $type->id, 'catatan_tenant' => 'Pindah']));
        $user = new User(); $user->id = 1;
        Auth::guard('web')->setUser($user);
        $submission = MenuSubmission::firstOrFail();
        // No menus table exists: accidentally entering catalog sync would fail this approval.
        (new AdminMenuSubmissionController())->approve($this->request(['catatan_admin' => 'Penempatan akan dikonfirmasi setelah tersedia.']), $submission->id);
        $this->assertSame('approved', $submission->fresh()->status);
        $this->assertSame('TB 01', $tenant->fresh()->kode_tenant);
    }

    public function test_relocation_cannot_enter_test_food(): void
    {
        [, $type] = $this->relocation();
        (new TenantAuthController())->submitRelocationRequest($this->request(['jenis_tenant_id' => $type->id, 'catatan_tenant' => 'Pindah']));
        $submission = MenuSubmission::firstOrFail();
        (new AdminMenuSubmissionController())->testFood($this->request([]), $submission->id);
        $this->assertSame('pending', $submission->fresh()->status);
    }

    public function test_dashboard_renders_financial_data_and_compact_menu_editors(): void
    {
        $tenant = $this->tenant();
        $tenant->setRelation('menus', collect(range(1, 7))->map(function ($id) {
            $menu = new \App\Models\MenuTenant([
                'nama_menu' => 'Menu '.$id, 'harga_menu' => 15000,
                'jenis_menu' => 'Minuman', 'kategori_menu' => 'Kopi',
            ]);
            $menu->id = $id;
            $menu->setRelation('variants', collect());

            return $menu;
        }));
        $tenant->setRelation('barangs', collect());
        Invoice::create(['tenant_masuk_id' => $tenant->id, 'jumlah_tagihan' => 100000, 'tanggal_jatuh_tempo' => today()->subDay()]);
        Pembayaran::create(['invoice_id' => 1, 'jumlah_dibayar' => 25000, 'tanggal_pembayaran' => today()]);
        $finance = new TenantFinance();
        view()->share('errors', new \Illuminate\Support\ViewErrorBag());
        $html = view('tenant.dashboard', [
            'tenant' => $tenant, 'finance' => $finance,
            'financialSummary' => $finance->summary($tenant),
            'invoices' => $finance->invoices($tenant)->paginate(8),
            'pembayarans' => $finance->payments($tenant)->with('invoice')->paginate(8),
            'submissions' => collect(), 'jenisTenants' => collect(),
        ])->render();
        foreach (['Total piutang', 'Rp 75.000', 'Riwayat pembayaran', 'menuSearch', 'menuPrev', 'menuNext', 'tenant/relocation-submission', 'const initialPanel = "profil"'] as $expected) {
            $this->assertStringContainsString($expected, $html);
        }
        $this->assertSame(7, substr_count($html, '<details class="menu-editor">'));
        $dom = new \DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        $this->assertSame(7, $xpath->query('//details[@class="menu-editor"]/form')->length);
        $this->assertSame(0, $xpath->query('//form//form')->length);
    }

    public function test_admin_review_displays_relocation_details_and_hides_food_testing(): void
    {
        [$tenant, $type] = $this->relocation();
        (new TenantAuthController())->submitRelocationRequest($this->request(['jenis_tenant_id' => $type->id, 'catatan_tenant' => 'Pindah']));
        $submission = MenuSubmission::firstOrFail();
        $submission->setRelation('tenant', $tenant);
        $menus = $submission->payload_json;
        $source = file_get_contents(resource_path('views/admin/pengajuan-menu/show.blade.php'));
        // Render the review body independently of the unrelated admin navigation/layout.
        $source = str_replace("@extends('layouts.admin')", '', $source)."\n@yield('content')";
        $html = \Illuminate\Support\Facades\Blade::render($source, compact('submission', 'menus'));
        $this->assertStringContainsString('Tenant Kecil', $html);
        $this->assertStringContainsString('Setujui Pengajuan Pindah Lokasi', $html);
        $this->assertStringNotContainsString('Set Status: Test Food', $html);
        $this->assertStringNotContainsString('Tidak ada menu dalam pengajuan ini.', $html);
    }
}
