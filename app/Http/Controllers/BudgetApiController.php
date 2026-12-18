<?php

namespace App\Http\Controllers;

use App\Models\BudgetCategory;
use App\Models\Expense;
use App\Models\Income;
use App\Models\PaymentPlan;
use Database\Seeders\TambunBudgetSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BudgetApiController extends Controller
{
    public function state(): JsonResponse
    {
        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    // ==================== CATEGORIES ====================

    public function storeCategory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'budget' => ['required', 'numeric', 'min:0'],
            'desc' => ['nullable', 'string'],
        ]);

        $name = trim($validated['name']);
        $exists = BudgetCategory::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->exists();
        if ($exists) {
            return response()->json([
                'ok' => false,
                'message' => "Kategori dengan nama \"{$name}\" sudah ada. Silakan gunakan nama lain.",
            ], 422);
        }

        $maxOrder = (int) BudgetCategory::max('sort_order');
        BudgetCategory::create([
            'code' => 'cat_' . (int) round(microtime(true) * 1000),
            'name' => $name,
            'budget' => (int) round($validated['budget']),
            'description' => trim((string) ($validated['desc'] ?? '')),
            'sort_order' => $maxOrder + 1,
        ]);

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ], 201);
    }

    public function updateCategory(Request $request, string $code): JsonResponse
    {
        $category = BudgetCategory::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'budget' => ['required', 'numeric', 'min:0'],
            'desc' => ['nullable', 'string'],
        ]);

        $newName = trim($validated['name']);
        $duplicate = BudgetCategory::whereRaw('LOWER(name) = ?', [mb_strtolower($newName)])
            ->where('id', '!=', $category->id)
            ->exists();

        if ($duplicate) {
            return response()->json([
                'ok' => false,
                'message' => "Kategori dengan nama \"{$newName}\" sudah ada. Silakan gunakan nama lain.",
            ], 422);
        }

        DB::transaction(function () use ($category, $newName, $validated) {
            $oldName = $category->name;

            $category->update([
                'name' => $newName,
                'budget' => (int) round($validated['budget']),
                'description' => trim((string) ($validated['desc'] ?? '')),
            ]);

            if ($oldName !== $newName) {
                Expense::where('category_id', $category->id)
                    ->orWhere('kategori', $oldName)
                    ->update([
                        'category_id' => $category->id,
                        'kategori' => $newName,
                    ]);

                PaymentPlan::where('category_id', $category->id)
                    ->orWhere('kategori', $oldName)
                    ->update([
                        'category_id' => $category->id,
                        'kategori' => $newName,
                    ]);
            }
        });

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    public function destroyCategory(string $code): JsonResponse
    {
        $category = BudgetCategory::where('code', $code)->firstOrFail();

        if (BudgetCategory::count() <= 1) {
            return response()->json([
                'ok' => false,
                'message' => 'Minimal harus ada 1 kategori di dalam sistem.',
            ], 422);
        }

        DB::transaction(function () use ($category) {
            $fallback = BudgetCategory::where('id', '!=', $category->id)
                ->where(function ($q) {
                    $q->where('name', 'like', '%Cadangan%')
                        ->orWhere('name', 'like', '%Tak Terduga%');
                })
                ->first();

            if (! $fallback) {
                $fallback = BudgetCategory::where('id', '!=', $category->id)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->first();
            }

            if ($fallback) {
                Expense::where('category_id', $category->id)
                    ->orWhere('kategori', $category->name)
                    ->update([
                        'category_id' => $fallback->id,
                        'kategori' => $fallback->name,
                    ]);

                PaymentPlan::where('category_id', $category->id)
                    ->orWhere('kategori', $category->name)
                    ->update([
                        'category_id' => $fallback->id,
                        'kategori' => $fallback->name,
                    ]);
            }

            $category->delete();
        });

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    // ==================== EXPENSES (UANG KELUAR) ====================

    public function storeExpense(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:150'],
            'item' => ['required', 'string', 'max:191'],
            'qty' => ['required', 'numeric', 'min:0.01'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'harga' => ['required', 'numeric', 'min:0'],
            'metode' => ['nullable', 'string', 'max:100'],
            'nota' => ['nullable', 'string', 'max:150'],
            'ket' => ['nullable', 'string'],
        ]);

        $cat = BudgetCategory::where('name', $validated['kategori'])->first();
        $qty = (float) $validated['qty'];
        $harga = (int) round($validated['harga']);

        Expense::create([
            'code' => 'out_' . (int) round(microtime(true) * 1000),
            'category_id' => $cat?->id,
            'tanggal' => $validated['tanggal'],
            'kategori' => $validated['kategori'],
            'item' => trim($validated['item']),
            'qty' => $qty,
            'satuan' => trim((string) ($validated['satuan'] ?: 'Unit')),
            'harga' => $harga,
            'total' => (int) round($qty * $harga),
            'metode' => $validated['metode'] ?? 'Transfer BCA',
            'nota' => $validated['nota'] ?? '',
            'ket' => $validated['ket'] ?? '',
        ]);

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ], 201);
    }

    public function updateExpense(Request $request, string $code): JsonResponse
    {
        $expense = Expense::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:150'],
            'item' => ['required', 'string', 'max:191'],
            'qty' => ['required', 'numeric', 'min:0.01'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'harga' => ['required', 'numeric', 'min:0'],
            'metode' => ['nullable', 'string', 'max:100'],
            'nota' => ['nullable', 'string', 'max:150'],
            'ket' => ['nullable', 'string'],
        ]);

        $cat = BudgetCategory::where('name', $validated['kategori'])->first();
        $qty = (float) $validated['qty'];
        $harga = (int) round($validated['harga']);

        $expense->update([
            'category_id' => $cat?->id,
            'tanggal' => $validated['tanggal'],
            'kategori' => $validated['kategori'],
            'item' => trim($validated['item']),
            'qty' => $qty,
            'satuan' => trim((string) ($validated['satuan'] ?: 'Unit')),
            'harga' => $harga,
            'total' => (int) round($qty * $harga),
            'metode' => $validated['metode'] ?? 'Transfer BCA',
            'nota' => $validated['nota'] ?? '',
            'ket' => $validated['ket'] ?? '',
        ]);

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    public function destroyExpense(string $code): JsonResponse
    {
        Expense::where('code', $code)->firstOrFail()->delete();

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    public function clearExpenses(): JsonResponse
    {
        Expense::query()->delete();

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    // ==================== INCOMES (UANG MASUK) ====================

    public function storeIncome(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'sumber' => ['required', 'string', 'max:191'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'numeric', 'min:1'],
            'metode' => ['nullable', 'string', 'max:100'],
            'ref' => ['nullable', 'string', 'max:120'],
            'ket' => ['nullable', 'string'],
        ]);

        Income::create([
            'code' => 'in_' . (int) round(microtime(true) * 1000),
            'tanggal' => $validated['tanggal'],
            'sumber' => trim($validated['sumber']),
            'kategori' => $validated['kategori'],
            'jumlah' => (int) round($validated['jumlah']),
            'metode' => $validated['metode'] ?? 'Transfer Bank BCA',
            'ref' => $validated['ref'] ?? '',
            'ket' => $validated['ket'] ?? '',
        ]);

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ], 201);
    }

    public function updateIncome(Request $request, string $code): JsonResponse
    {
        $income = Income::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'sumber' => ['required', 'string', 'max:191'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'numeric', 'min:1'],
            'metode' => ['nullable', 'string', 'max:100'],
            'ref' => ['nullable', 'string', 'max:120'],
            'ket' => ['nullable', 'string'],
        ]);

        $income->update([
            'tanggal' => $validated['tanggal'],
            'sumber' => trim($validated['sumber']),
            'kategori' => $validated['kategori'],
            'jumlah' => (int) round($validated['jumlah']),
            'metode' => $validated['metode'] ?? 'Transfer Bank BCA',
            'ref' => $validated['ref'] ?? '',
            'ket' => $validated['ket'] ?? '',
        ]);

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    public function destroyIncome(string $code): JsonResponse
    {
        Income::where('code', $code)->firstOrFail()->delete();

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    // ==================== PAYMENT PLANS (RENCANA PELUNASAN) ====================

    public function storePaymentPlan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vendor' => ['required', 'string', 'max:191'],
            'item' => ['required', 'string', 'max:191'],
            'kategori' => ['required', 'string', 'max:150'],
            'total' => ['required', 'numeric', 'min:1'],
            'sudahBayar' => ['nullable', 'numeric', 'min:0'],
            'jatuhTempo' => ['nullable', 'date'],
            'syarat' => ['nullable', 'string'],
            'catatKeluar' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $cat = BudgetCategory::where('name', $validated['kategori'])->first();
            $vendor = trim($validated['vendor']);
            $item = trim($validated['item']);
            $sudahBayar = (int) round($validated['sudahBayar'] ?? 0);

            PaymentPlan::create([
                'code' => 'pel_' . (int) round(microtime(true) * 1000),
                'category_id' => $cat?->id,
                'vendor' => $vendor,
                'item' => $item,
                'kategori' => $validated['kategori'],
                'total' => (int) round($validated['total']),
                'sudah_bayar' => $sudahBayar,
                'jatuh_tempo' => ! empty($validated['jatuhTempo']) ? $validated['jatuhTempo'] : null,
                'syarat' => trim((string) ($validated['syarat'] ?? '')),
            ]);

            if (! empty($validated['catatKeluar']) && $sudahBayar > 0) {
                Expense::create([
                    'code' => 'out_' . ((int) round(microtime(true) * 1000) + 1),
                    'category_id' => $cat?->id,
                    'tanggal' => now()->setTimezone('Asia/Jakarta')->format('Y-m-d'),
                    'kategori' => $validated['kategori'],
                    'item' => "DP: {$item} ({$vendor})",
                    'qty' => 1,
                    'satuan' => 'Paket',
                    'harga' => $sudahBayar,
                    'total' => $sudahBayar,
                    'metode' => 'Transfer BCA',
                    'nota' => 'DP-' . strtoupper(mb_substr($vendor, 0, 5)),
                    'ket' => "Uang muka / termin awal untuk {$item}",
                ]);
            }
        });

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ], 201);
    }

    public function updatePaymentPlan(Request $request, string $code): JsonResponse
    {
        $plan = PaymentPlan::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'vendor' => ['required', 'string', 'max:191'],
            'item' => ['required', 'string', 'max:191'],
            'kategori' => ['required', 'string', 'max:150'],
            'total' => ['required', 'numeric', 'min:1'],
            'sudahBayar' => ['nullable', 'numeric', 'min:0'],
            'jatuhTempo' => ['nullable', 'date'],
            'syarat' => ['nullable', 'string'],
        ]);

        $cat = BudgetCategory::where('name', $validated['kategori'])->first();

        $plan->update([
            'category_id' => $cat?->id,
            'vendor' => trim($validated['vendor']),
            'item' => trim($validated['item']),
            'kategori' => $validated['kategori'],
            'total' => (int) round($validated['total']),
            'sudah_bayar' => (int) round($validated['sudahBayar'] ?? 0),
            'jatuh_tempo' => ! empty($validated['jatuhTempo']) ? $validated['jatuhTempo'] : null,
            'syarat' => trim((string) ($validated['syarat'] ?? '')),
        ]);

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    public function payPaymentPlan(Request $request, string $code): JsonResponse
    {
        $plan = PaymentPlan::where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'bayarJumlah' => ['required', 'numeric', 'min:1'],
            'metode' => ['nullable', 'string', 'max:100'],
            'nota' => ['nullable', 'string', 'max:150'],
            'catatan' => ['nullable', 'string'],
            'catatKeluar' => ['nullable', 'boolean'],
        ]);

        $bayarJumlah = (int) round($validated['bayarJumlah']);

        DB::transaction(function () use ($plan, $validated, $bayarJumlah) {
            $plan->sudah_bayar = (int) $plan->sudah_bayar + $bayarJumlah;
            $plan->save();

            if (! empty($validated['catatKeluar'])) {
                $cat = $plan->category_id
                    ? BudgetCategory::find($plan->category_id)
                    : BudgetCategory::where('name', $plan->kategori)->first();

                $nota = trim((string) ($validated['nota'] ?? ''));
                $catatan = trim((string) ($validated['catatan'] ?? ''));

                Expense::create([
                    'code' => 'out_' . (int) round(microtime(true) * 1000),
                    'category_id' => $cat?->id,
                    'tanggal' => $validated['tanggal'],
                    'kategori' => $plan->kategori,
                    'item' => "Pelunasan: {$plan->item} ({$plan->vendor})",
                    'qty' => 1,
                    'satuan' => 'Paket',
                    'harga' => $bayarJumlah,
                    'total' => $bayarJumlah,
                    'metode' => $validated['metode'] ?? 'Transfer BCA',
                    'nota' => $nota !== '' ? $nota : ('LUNAS-' . strtoupper(mb_substr($plan->vendor, 0, 5))),
                    'ket' => $catatan !== '' ? $catatan : "Pembayaran angsuran/pelunasan tagihan vendor {$plan->vendor}",
                ]);
            }
        });

        $sisaBaru = max(0, (int) $plan->total - (int) $plan->sudah_bayar);

        return response()->json([
            'ok' => true,
            'sisaBaru' => $sisaBaru,
            'data' => DashboardController::buildState(),
        ]);
    }

    public function destroyPaymentPlan(string $code): JsonResponse
    {
        PaymentPlan::where('code', $code)->firstOrFail()->delete();

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    // ==================== SYNC / RESTORE / RESET / CLEAR ====================

    public function sync(Request $request): JsonResponse
    {
        // Verifies live SQL connectivity and returns freshest committed state
        DB::connection()->getPdo();

        return response()->json([
            'ok' => true,
            'message' => 'Seluruh data terverifikasi dan tersimpan permanen di database SQL.',
            'data' => DashboardController::buildState(),
        ]);
    }

    public function restore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'categories' => ['required', 'array', 'min:1'],
            'uangMasuk' => ['present', 'array'],
            'uangKeluar' => ['present', 'array'],
            'rencanaPelunasan' => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($validated) {
            Expense::query()->delete();
            PaymentPlan::query()->delete();
            Income::query()->delete();
            BudgetCategory::query()->delete();

            $categoryMap = [];
            foreach ($validated['categories'] as $idx => $cat) {
                $code = ! empty($cat['id']) ? (string) $cat['id'] : 'cat_' . ($idx + 1);
                $name = trim((string) ($cat['name'] ?? 'Kategori ' . ($idx + 1)));
                $model = BudgetCategory::create([
                    'code' => $code,
                    'name' => $name,
                    'budget' => (int) round((float) ($cat['budget'] ?? 0)),
                    'description' => (string) ($cat['desc'] ?? ''),
                    'sort_order' => $idx + 1,
                ]);
                $categoryMap[$name] = $model->id;
            }

            foreach ($validated['uangMasuk'] as $idx => $inc) {
                Income::create([
                    'code' => ! empty($inc['id']) ? (string) $inc['id'] : 'in_' . ($idx + 1),
                    'tanggal' => ! empty($inc['tanggal']) ? $inc['tanggal'] : now()->format('Y-m-d'),
                    'sumber' => (string) ($inc['sumber'] ?? '-'),
                    'kategori' => (string) ($inc['kategori'] ?? 'Modal Awal'),
                    'jumlah' => (int) round((float) ($inc['jumlah'] ?? 0)),
                    'metode' => (string) ($inc['metode'] ?? ''),
                    'ref' => (string) ($inc['ref'] ?? ''),
                    'ket' => (string) ($inc['ket'] ?? ''),
                ]);
            }

            foreach ($validated['uangKeluar'] as $idx => $exp) {
                $kat = (string) ($exp['kategori'] ?? '');
                $qty = (float) ($exp['qty'] ?? 1);
                $harga = (int) round((float) ($exp['harga'] ?? 0));
                Expense::create([
                    'code' => ! empty($exp['id']) ? (string) $exp['id'] : 'out_' . ($idx + 1),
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
                ]);
            }

            foreach (($validated['rencanaPelunasan'] ?? []) as $idx => $plan) {
                $kat = (string) ($plan['kategori'] ?? '');
                PaymentPlan::create([
                    'code' => ! empty($plan['id']) ? (string) $plan['id'] : 'pel_' . ($idx + 1),
                    'category_id' => $categoryMap[$kat] ?? null,
                    'vendor' => (string) ($plan['vendor'] ?? '-'),
                    'item' => (string) ($plan['item'] ?? '-'),
                    'kategori' => $kat,
                    'total' => (int) round((float) ($plan['total'] ?? 0)),
                    'sudah_bayar' => (int) round((float) ($plan['sudahBayar'] ?? 0)),
                    'jatuh_tempo' => ! empty($plan['jatuhTempo']) ? $plan['jatuhTempo'] : null,
                    'syarat' => (string) ($plan['syarat'] ?? ''),
                ]);
            }
        });

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    public function reset(): JsonResponse
    {
        DB::transaction(function () {
            TambunBudgetSeeder::resetAllToDefault();
        });

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }

    public function clearAll(): JsonResponse
    {
        DB::transaction(function () {
            Expense::query()->delete();
            PaymentPlan::query()->delete();
            Income::query()->delete();
        });

        return response()->json([
            'ok' => true,
            'data' => DashboardController::buildState(),
        ]);
    }
}
