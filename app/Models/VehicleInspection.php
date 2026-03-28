<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleInspection extends Model
{
    protected $fillable = [
        'jobcard_id',
        'inspection_notes',
        'estimate_cost',
        'customer_approved',
    ];

    protected $casts = [
        'customer_approved' => 'boolean',
        'estimate_cost' => 'decimal:2',
    ];

    public function jobcard()
    {
        return $this->belongsTo(VehicleJobcard::class, 'jobcard_id');
    }

    public function services()
    {
        return $this->hasMany(VehicleInspectionService::class);
    }

    public function spares()
    {
        return $this->hasMany(VehicleInspectionSpare::class);
    }
}
