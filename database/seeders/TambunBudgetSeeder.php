<?php

namespace Database\Seeders;

use App\Models\BudgetCategory;
use App\Models\Expense;
use App\Models\Income;
use App\Models\PaymentPlan;
use Illuminate\Database\Seeder;

class TambunBudgetSeeder extends Seeder
{
    public static function loadRealData(): array
    {
        $path = database_path('seeders/data/tambun_real_data.json');
        if (is_file($path)) {
            $json = json_decode((string) file_get_contents($path), true);
            if (is_array($json) && ! empty($json['categories'])) {
                return $json;
            }
        }

        return [
            'categories' => [
                ['id' => 'cat_1', 'name' => 'Sewa & Tempat', 'budget' => 40000000, 'desc' => 'Sewa ruko/kios tahunan & deposit'],
            ],
            'uangMasuk' => [],
            'uangKeluar' => [],
            'rencanaPelunasan' => [],
        ];
    }

    public function run(): void
    {
        self::seedFromData(self::loadRealData(), false);
    }

    public static function resetAllToDefault(): void
    {
        self::seedFromData(self::loadRealData(), true);
    }

    public static function seedFromData(array $data, bool $truncateFirst = false): void
    {
        if ($truncateFirst) {
            Expense::query()->delete();
            PaymentPlan::query()->delete();
            Income::query()->delete();
            BudgetCategory::query()->delete();
        }

        $categoryMap = [];
        foreach (($data['categories'] ?? []) as $idx => $cat) {
            $code = (string) ($cat['id'] ?? ('cat_' . ($idx + 1)));
            $name = trim((string) ($cat['name'] ?? ('Kategori ' . ($idx + 1))));
            $model = BudgetCategory::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'budget' => (int) round((float) ($cat['budget'] ?? 0)),
                    'description' => (string) ($cat['desc'] ?? ''),
                    'sort_order' => $idx + 1,
                ]
            );
            $categoryMap[$name] = $model->id;
        }

        if ($truncateFirst || Income::count() === 0) {
            foreach (($data['uangMasuk'] ?? []) as $idx => $inc) {
                $code = (string) ($inc['id'] ?? ('in_' . ($idx + 1)));
                Income::updateOrCreate(
                    ['code' => $code],
                    [
                        'tanggal' => ! empty($inc['tanggal']) ? $inc['tanggal'] : now()->format('Y-m-d'),
                        'sumber' => (string) ($inc['sumber'] ?? '-'),
                        'kategori' => (string) ($inc['kategori'] ?? 'Modal Awal'),
                        'jumlah' => (int) round((float) ($inc['jumlah'] ?? 0)),
                        'metode' => (string) ($inc['metode'] ?? ''),
                        'ref' => (string) ($inc['ref'] ?? ''),
                        'ket' => (string) ($inc['ket'] ?? ''),
                    ]
                );
            }
        }

        if ($truncateFirst || Expense::count() === 0) {
            foreach (($data['uangKeluar'] ?? []) as $idx => $exp) {
                $code = (string) ($exp['id'] ?? ('out_' . ($idx + 1)));
                $kat = (string) ($exp['kategori'] ?? '');
                $qty = (float) ($exp['qty'] ?? 1);
                $harga = (int) round((float) ($exp['harga'] ?? 0));
                Expense::updateOrCreate(
                    ['code' => $code],
                    [
                        'category_id' => $categoryMap[$kat] ?? null,
                        'tanggal' => ! empty($exp['tanggal']) ? $exp['tanggal'] : now()->format('Y-m-d'),
                        'kategori' => $kat,
                        'item' => (string) ($exp['item'] ?? '-'),
                        'qty' => $qty,
                        'satuan' => (string) ($exp['satuan'] ?? 'Unit'),
                        'harga' => $harga,
                        'total' => (int) round($qty * $harga),
                        'metode' => (string) ($exp['metode'] ?? ''),
                        'nota' => (string) ($exp['nota'] ?? ''),
                        'ket' => (string) ($exp['ket'] ?? ''),
                    ]
                );
            }
        }

        if ($truncateFirst || PaymentPlan::count() === 0) {
            foreach (($data['rencanaPelunasan'] ?? []) as $idx => $plan) {
                $code = (string) ($plan['id'] ?? ('pel_' . ($idx + 1)));
                $kat = (string) ($plan['kategori'] ?? '');
                PaymentPlan::updateOrCreate(
                    ['code' => $code],
                    [
                        'category_id' => $categoryMap[$kat] ?? null,
                        'vendor' => (string) ($plan['vendor'] ?? '-'),
                        'item' => (string) ($plan['item'] ?? '-'),
                        'kategori' => $kat,
                        'total' => (int) round((float) ($plan['total'] ?? 0)),
                        'sudah_bayar' => (int) round((float) ($plan['sudahBayar'] ?? 0)),
                        'jatuh_tempo' => ! empty($plan['jatuhTempo']) ? $plan['jatuhTempo'] : null,
                        'syarat' => (string) ($plan['syarat'] ?? ''),
                    ]
                );
            }
        }
    }
}
