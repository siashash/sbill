<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SubCategory extends Model
{
    protected $primaryKey = 'sub_category_id';

    protected $fillable = [
        'category_id',
        'name',
        'status',
    ];

    public $timestamps = false;

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function setNameAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['name'] = $value === '' ? null : Str::upper($value);
    }
}
