<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class installments extends Model
{
    use HasUuids;

    protected $fillable = [
        'installment_number',
        'jatuh_tempo',
        'nominal_pokok',
        'nominal_bunga',
        'total_cicilan',
        'status'
    ];
}
