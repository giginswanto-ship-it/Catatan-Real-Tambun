<?php

namespace App\Http\Controllers;

use App\Models\BudgetCategory;
use App\Models\Expense;
use App\Models\Income;
use App\Models\PaymentPlan;
use Database\Seeders\TambunBudgetSeeder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public static function buildState(): array
    {
        return [
            'categories' => BudgetCategory::orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (BudgetCategory $c) => $c->toFrontendArray())
                ->values()
                ->all(),
            'uangMasuk' => Income::orderByDesc('tanggal')
                ->orderByDesc('id')
                ->get()
                ->map(fn (Income $i) => $i->toFrontendArray())
                ->values()
                ->all(),
            'uangKeluar' => Expense::orderByDesc('tanggal')
                ->orderByDesc('id')
                ->get()
                ->map(fn (Expense $e) => $e->toFrontendArray())
                ->values()
                ->all(),
            'rencanaPelunasan' => PaymentPlan::orderBy('id')
                ->get()
                ->map(fn (PaymentPlan $p) => $p->toFrontendArray())
                ->values()
                ->all(),
            'savedAt' => now()->setTimezone('Asia/Jakarta')->format('H:i:s') . ' WIB',
            'dbDriver' => config('database.default'),
            'dbName' => config('database.connections.' . config('database.default') . '.database'),
        ];
    }

    public function index(): View
    {
        if (BudgetCategory::count() === 0) {
            (new TambunBudgetSeeder())->run();
        }

        return view('dashboard', [
            'initialState' => self::buildState(),
        ]);
    }
}
