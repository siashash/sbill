<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VehicleServiceJob extends Model
{
    protected $fillable = [
        'job_name',
        'amount',
        'is_active',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public $timestamps = false;

    public function setJobNameAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['job_name'] = $value === '' ? null : Str::upper($value);
    }
}
