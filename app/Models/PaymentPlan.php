<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentPlan extends Model
{
    protected $table = 'payment_plans';

    protected $fillable = [
        'code',
        'category_id',
        'vendor',
        'item',
        'kategori',
        'total',
        'sudah_bayar',
        'jatuh_tempo',
        'syarat',
    ];

    protected $casts = [
        'total' => 'integer',
        'sudah_bayar' => 'integer',
        'jatuh_tempo' => 'date:Y-m-d',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BudgetCategory::class, 'category_id');
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->code,
            'vendor' => $this->vendor,
            'item' => $this->item,
            'kategori' => $this->kategori,
            'total' => (int) $this->total,
            'sudahBayar' => (int) $this->sudah_bayar,
            'jatuhTempo' => $this->jatuh_tempo ? $this->jatuh_tempo->format('Y-m-d') : '',
            'syarat' => $this->syarat ?? '',
        ];
    }
}
