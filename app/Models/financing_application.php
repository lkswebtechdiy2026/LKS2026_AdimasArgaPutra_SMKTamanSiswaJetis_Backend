<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class financing_application extends Model
{
    use HasUuids;

    protected $fillable = [
        'jumlah_pembiayaan',
        'tenor_bulan',
        'tujuan_pembiayaan',
        'skor_kelayakan',
        'rekomendasi_limit',
        'catatan_analisis',
        'status',
        'rejected_reason'
    ];

    public function Installments() {
        $this->hasMany(installments::class);
    }

    public function Logs() {
        $this->hasMany(application_logs::class);
    }
}
