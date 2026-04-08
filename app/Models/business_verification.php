<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class business_verification extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'nama_usaha',
        'nib',
        'npwp',
        'omzet_bulanan',
        'jumlah_karyawan',
        'lama_usaha_tahun',
        'status',
        'rejected_reason',
        'verified_by'
    ];

    public function user() {
        $this->belongsTo(User::class);
    }
}
