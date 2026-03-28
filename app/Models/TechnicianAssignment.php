<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TechnicianAssignment extends Model
{
    protected $fillable = [
        'jobcard_id',
        'technician_id',
        'assigned_date',
        'status',
        'remarks',
    ];

    protected $casts = [
        'assigned_date' => 'date',
    ];

    public function jobcard()
    {
        return $this->belongsTo(VehicleJobcard::class, 'jobcard_id');
    }

    public function technician()
    {
        return $this->belongsTo(Technician::class, 'technician_id');
    }
}
