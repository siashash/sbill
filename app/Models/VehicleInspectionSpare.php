<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleInspectionSpare extends Model
{
    protected $fillable = [
        'vehicle_inspection_id',
        'product_id',
        'spare_name',
        'quantity',
        'unit_price',
        'total_price',
    ];

    public function inspection()
    {
        return $this->belongsTo(VehicleInspection::class, 'vehicle_inspection_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
