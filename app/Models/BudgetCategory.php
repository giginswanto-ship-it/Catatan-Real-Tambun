<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetCategory extends Model
{
    protected $table = 'budget_categories';

    protected $fillable = [
        'code',
        'name',
        'budget',
        'description',
        'sort_order',
    ];

    protected $casts = [
        'budget' => 'integer',
        'sort_order' => 'integer',
    ];

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'category_id');
    }

    public function paymentPlans(): HasMany
    {
        return $this->hasMany(PaymentPlan::class, 'category_id');
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->code,
            'name' => $this->name,
            'budget' => (int) $this->budget,
            'desc' => $this->description ?? '',
        ];
    }
}
