<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'vr_no',
        'ch_no',
        'brand',
        'model',
        'type',
        'mfg_year',
        'customer_name',
        'mobile_number',
        'place',
    ];

    public function setVrNoAttribute($value): void
    {
        $this->attributes['vr_no'] = strtoupper((string) $value);
    }

    public function setChNoAttribute($value): void
    {
        $this->attributes['ch_no'] = strtoupper((string) $value);
    }

    public function setBrandAttribute($value): void
    {
        $this->attributes['brand'] = strtoupper((string) $value);
    }

    public function setModelAttribute($value): void
    {
        $this->attributes['model'] = strtoupper((string) $value);
    }

    public function setCustomerNameAttribute($value): void
    {
        $this->attributes['customer_name'] = strtoupper((string) $value);
    }

    public function setPlaceAttribute($value): void
    {
        $this->attributes['place'] = strtoupper((string) $value);
    }
}
