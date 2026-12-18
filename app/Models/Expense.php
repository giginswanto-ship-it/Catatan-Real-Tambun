<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $table = 'expenses';

    protected $fillable = [
        'code',
        'category_id',
        'tanggal',
        'kategori',
        'item',
        'qty',
        'satuan',
        'harga',
        'total',
        'metode',
        'nota',
        'ket',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'qty' => 'float',
        'harga' => 'integer',
        'total' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BudgetCategory::class, 'category_id');
    }

    public function toFrontendArray(): array
    {
        $qty = (float) $this->qty;
        if (floor($qty) == $qty) {
            $qty = (int) $qty;
        }

        return [
            'id' => $this->code,
            'tanggal' => $this->tanggal ? $this->tanggal->format('Y-m-d') : '',
            'kategori' => $this->kategori,
            'item' => $this->item,
            'qty' => $qty,
            'satuan' => $this->satuan ?? 'Unit',
            'harga' => (int) $this->harga,
            'metode' => $this->metode ?? '',
            'nota' => $this->nota ?? '',
            'ket' => $this->ket ?? '',
        ];
    }
}
