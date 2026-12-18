<?php

namespace Database\Seeders;

use App\Models\BudgetCategory;
use App\Models\Expense;
use App\Models\Income;
use App\Models\PaymentPlan;
use Illuminate\Database\Seeder;

class TambunBudgetSeeder extends Seeder
{
    public static function defaultCategories(): array
    {
        return [
            ['code' => 'cat_1', 'name' => 'Sewa & Tempat', 'budget' => 40000000, 'description' => 'Sewa ruko/kios tahunan & deposit', 'sort_order' => 1],
            ['code' => 'cat_2', 'name' => 'Renovasi & Konstruksi', 'budget' => 25000000, 'description' => 'Pengecatan, partisi, listrik & neon box', 'sort_order' => 2],
            ['code' => 'cat_3', 'name' => 'Peralatan & Mesin Toko', 'budget' => 20000000, 'description' => 'Rak gondola, POS kasir, AC & CCTV', 'sort_order' => 3],
            ['code' => 'cat_4', 'name' => 'Perizinan & Legalitas', 'budget' => 3500000, 'description' => 'NIB OSS & perizinan lingkungan', 'sort_order' => 4],
            ['code' => 'cat_5', 'name' => 'Stok Barang Dagangan Awal', 'budget' => 35000000, 'description' => 'Pembelian barang stok awal & ekspedisi', 'sort_order' => 5],
            ['code' => 'cat_6', 'name' => 'Pemasaran & Grand Opening', 'budget' => 5000000, 'description' => 'Spanduk, brosur, seragam & syukuran', 'sort_order' => 6],
            ['code' => 'cat_7', 'name' => 'Operasional Awal & Kas Kecil', 'budget' => 6500000, 'description' => 'WiFi, kantong sablon, ATK & petty cash', 'sort_order' => 7],
            ['code' => 'cat_8', 'name' => 'Biaya Tak Terduga (Cadangan)', 'budget' => 5000000, 'description' => 'Dana darurat kontinjensi lapangan', 'sort_order' => 8],
        ];
    }

    public static function defaultIncomes(): array
    {
        return [
            [
                'code' => 'in_1',
                'tanggal' => '2026-09-25',
                'sumber' => 'Modal Pribadi Pemilik',
                'kategori' => 'Modal Awal',
                'jumlah' => 100000000,
                'metode' => 'Transfer Bank BCA',
                'ref' => 'TRF-BCA-001',
                'ket' => 'Setoran Modal Awal Rekening Toko',
            ],
            [
                'code' => 'in_2',
                'tanggal' => '2026-10-10',
                'sumber' => 'Mitra Usaha / Partner',
                'kategori' => 'Tambahan Modal',
                'jumlah' => 35000000,
                'metode' => 'Transfer Mandiri',
                'ref' => 'TRF-MND-044',
                'ket' => 'Penyertaan Modal Mitra Kerja Tambun',
            ],
            [
                'code' => 'in_3',
                'tanggal' => '2026-11-05',
                'sumber' => 'Kas Operasional Cadangan',
                'kategori' => 'Dana Talangan',
                'jumlah' => 5000000,
                'metode' => 'Tunai / Kasir',
                'ref' => 'KAS-IN-01',
                'ket' => 'Dana Cadangan Tunai Kas Toko',
            ],
        ];
    }

    public function run(): void
    {
        foreach (self::defaultCategories() as $cat) {
            BudgetCategory::updateOrCreate(
                ['code' => $cat['code']],
                $cat
            );
        }

        if (Income::count() === 0) {
            foreach (self::defaultIncomes() as $inc) {
                Income::updateOrCreate(
                    ['code' => $inc['code']],
                    $inc
                );
            }
        }
    }

    public static function resetAllToDefault(): void
    {
        Expense::query()->delete();
        PaymentPlan::query()->delete();
        Income::query()->delete();
        BudgetCategory::query()->delete();

        foreach (self::defaultCategories() as $cat) {
            BudgetCategory::create($cat);
        }

        foreach (self::defaultIncomes() as $inc) {
            Income::create($inc);
        }
    }
}
