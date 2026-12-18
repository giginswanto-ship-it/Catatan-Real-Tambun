<?php

use App\Http\Controllers\BudgetApiController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('api')->group(function () {
    Route::get('/state', [BudgetApiController::class, 'state']);

    Route::post('/categories', [BudgetApiController::class, 'storeCategory']);
    Route::put('/categories/{code}', [BudgetApiController::class, 'updateCategory']);
    Route::delete('/categories/{code}', [BudgetApiController::class, 'destroyCategory']);

    Route::post('/expenses', [BudgetApiController::class, 'storeExpense']);
    Route::put('/expenses/{code}', [BudgetApiController::class, 'updateExpense']);
    Route::delete('/expenses/{code}', [BudgetApiController::class, 'destroyExpense']);
    Route::delete('/expenses', [BudgetApiController::class, 'clearExpenses']);

    Route::post('/incomes', [BudgetApiController::class, 'storeIncome']);
    Route::put('/incomes/{code}', [BudgetApiController::class, 'updateIncome']);
    Route::delete('/incomes/{code}', [BudgetApiController::class, 'destroyIncome']);

    Route::post('/payment-plans', [BudgetApiController::class, 'storePaymentPlan']);
    Route::put('/payment-plans/{code}', [BudgetApiController::class, 'updatePaymentPlan']);
    Route::post('/payment-plans/{code}/pay', [BudgetApiController::class, 'payPaymentPlan']);
    Route::delete('/payment-plans/{code}', [BudgetApiController::class, 'destroyPaymentPlan']);

    Route::post('/sync', [BudgetApiController::class, 'sync']);
    Route::post('/restore', [BudgetApiController::class, 'restore']);
    Route::post('/reset', [BudgetApiController::class, 'reset']);
    Route::post('/clear-all', [BudgetApiController::class, 'clearAll']);
});
