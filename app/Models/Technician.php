<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Technician extends Model
{
    protected $fillable = [
        'Name',
        'Tech_Profile',
        'is_active',
    ];

    public $timestamps = false;

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function setNameAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['Name'] = $value === '' ? null : Str::upper($value);
    }

    public function setTechProfileAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['Tech_Profile'] = $value === '' ? null : Str::upper($value);
    }
}
