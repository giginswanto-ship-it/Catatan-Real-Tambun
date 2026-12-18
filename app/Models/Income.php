<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    protected $table = 'incomes';

    protected $fillable = [
        'code',
        'tanggal',
        'sumber',
        'kategori',
        'jumlah',
        'metode',
        'ref',
        'ket',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'jumlah' => 'integer',
    ];

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->code,
            'tanggal' => $this->tanggal ? $this->tanggal->format('Y-m-d') : '',
            'sumber' => $this->sumber,
            'kategori' => $this->kategori,
            'jumlah' => (int) $this->jumlah,
            'metode' => $this->metode ?? '',
            'ref' => $this->ref ?? '',
            'ket' => $this->ket ?? '',
        ];
    }
}
