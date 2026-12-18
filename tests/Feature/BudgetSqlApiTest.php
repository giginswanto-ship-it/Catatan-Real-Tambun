<?php

namespace Tests\Feature;

use Database\Seeders\TambunBudgetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetSqlApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_exact_design_with_initial_sql_state(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('BIAYA BUKA TOKO TAMBUN');
        $response->assertSee('Ringkasan & Monitoring Budget', false);
        $response->assertSee('Sewa & Tempat', false);
        $response->assertSee('Total Uang Masuk dari Investor', false);
    }

    public function test_full_sql_crud_workflow_for_categories_expenses_incomes_and_payment_plans(): void
    {
        $this->seed(TambunBudgetSeeder::class);

        // 1. Fetch initial seeded real data state
        $state = $this->getJson('/api/state')
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->assertCount(8, $state->json('data.categories'));
        $this->assertCount(1, $state->json('data.uangMasuk'));
        $this->assertCount(65, $state->json('data.uangKeluar'));
        $this->assertCount(1, $state->json('data.rencanaPelunasan'));

        // 2. Create Category
        $catRes = $this->postJson('/api/categories', [
            'name' => 'Dekorasi Khusus',
            'budget' => 7500000,
            'desc' => 'Hiasan grand opening',
        ])->assertCreated();

        $createdCat = collect($catRes->json('data.categories'))
            ->firstWhere('name', 'Dekorasi Khusus');
        $this->assertNotNull($createdCat);

        // 3. Create Expense linked to new category
        $expRes = $this->postJson('/api/expenses', [
            'tanggal' => '2026-12-18',
            'kategori' => 'Dekorasi Khusus',
            'item' => 'Neon Sign Custom',
            'qty' => 2,
            'satuan' => 'Unit',
            'harga' => 1500000,
            'metode' => 'Transfer BCA',
            'nota' => 'INV-001',
            'ket' => 'Pemasangan depan ruko',
        ])->assertCreated();

        $createdExp = collect($expRes->json('data.uangKeluar'))
            ->firstWhere('item', 'Neon Sign Custom');
        $this->assertNotNull($createdExp);
        $this->assertEquals(1500000, $createdExp['harga']);

        // 4. Rename Category -> verify cascade update on expense
        $renameRes = $this->putJson('/api/categories/' . $createdCat['id'], [
            'name' => 'Dekorasi & Branding',
            'budget' => 8000000,
            'desc' => 'Diperbarui',
        ])->assertOk();

        $renamedExp = collect($renameRes->json('data.uangKeluar'))
            ->firstWhere('item', 'Neon Sign Custom');
        $this->assertEquals('Dekorasi & Branding', $renamedExp['kategori']);

        // 5. Create Payment Plan with DP auto-recorded to expenses
        $planRes = $this->postJson('/api/payment-plans', [
            'vendor' => 'Workshop Mebel Tambun',
            'item' => 'Meja Kasir HPL',
            'kategori' => 'Renovasi & Konstruksi',
            'total' => 10000000,
            'sudahBayar' => 3000000,
            'jatuhTempo' => '2026-12-30',
            'syarat' => 'Lunas setelah kirim',
            'catatKeluar' => true,
        ])->assertCreated();

        $plan = collect($planRes->json('data.rencanaPelunasan'))
            ->firstWhere('vendor', 'Workshop Mebel Tambun');
        $this->assertNotNull($plan);
        $this->assertCount(67, $planRes->json('data.uangKeluar'));

        // 6. Pay remaining balance -> verify settled & auto-recorded to expenses
        $payRes = $this->postJson('/api/payment-plans/' . $plan['id'] . '/pay', [
            'tanggal' => '2026-12-20',
            'bayarJumlah' => 7000000,
            'metode' => 'Transfer BCA',
            'nota' => 'LUNAS-01',
            'catatan' => 'Pelunasan akhir',
            'catatKeluar' => true,
        ])->assertOk();

        $this->assertEquals(0, $payRes->json('sisaBaru'));
        $this->assertCount(68, $payRes->json('data.uangKeluar'));

        // 7. Create & Delete Income
        $incRes = $this->postJson('/api/incomes', [
            'tanggal' => '2026-12-18',
            'sumber' => 'Setoran Tambahan',
            'kategori' => 'Tambahan Modal',
            'jumlah' => 10000000,
            'metode' => 'Transfer Bank BCA',
        ])->assertCreated();

        $this->assertCount(2, $incRes->json('data.uangMasuk'));
        $newInc = collect($incRes->json('data.uangMasuk'))->firstWhere('sumber', 'Setoran Tambahan');
        $this->deleteJson('/api/incomes/' . $newInc['id'])->assertOk();

        // 8. Delete Category -> verify expense falls back to Cadangan
        $delCatRes = $this->deleteJson('/api/categories/' . $createdCat['id'])->assertOk();
        $reassigned = collect($delCatRes->json('data.uangKeluar'))->firstWhere('item', 'Neon Sign Custom');
        $this->assertEquals('Biaya Tak Terduga (Cadangan)', $reassigned['kategori']);

        // 9. Sync endpoint
        $this->postJson('/api/sync', [])->assertOk()->assertJsonPath('ok', true);
    }
}
