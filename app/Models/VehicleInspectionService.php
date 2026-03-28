<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleInspectionService extends Model
{
    protected $fillable = [
        'vehicle_inspection_id',
        'service_job_id',
        'service_name',
        'amount',
    ];

    public function inspection()
    {
        return $this->belongsTo(VehicleInspection::class, 'vehicle_inspection_id');
    }

    public function serviceJob()
    {
        return $this->belongsTo(VehicleServiceJob::class, 'service_job_id');
    }
}
