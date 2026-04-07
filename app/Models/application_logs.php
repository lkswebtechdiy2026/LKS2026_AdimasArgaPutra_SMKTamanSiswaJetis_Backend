<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class application_logs extends Model
{
    use HasUuids;

    protected $fillable = [
        'status_from',
        'status_to',
        'role',
        'notes'
    ];
}
