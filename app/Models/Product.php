<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'sub_category_id',
        'product_name',
        'product_code',
        'hsn_code',
        'primary_uom',
        'primary_uom_price',
        'sec_uom',
        'sec_uom_price',
        'discount_percent',
        'discount_amount',
        'cgst_percent',
        'sgst_percent',
        'igst_percent',
        'status',
    ];

    public $timestamps = false;

    public function setProductNameAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['product_name'] = $value === '' ? $value : Str::ucfirst(Str::lower($value));
    }

    public function setProductCodeAttribute($value): void
    {
        $this->attributes['product_code'] = strtoupper(trim((string) $value));
    }

    public function setHsnCodeAttribute($value): void
    {
        $this->attributes['hsn_code'] = strtoupper(trim((string) $value));
    }

    public function setPrimaryUomAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['primary_uom'] = $value === '' ? $value : Str::upper($value);
    }

    public function setSecUomAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['sec_uom'] = $value === '' ? $value : Str::upper($value);
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id', 'sub_category_id');
    }
}
