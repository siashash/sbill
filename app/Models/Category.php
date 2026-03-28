<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $primaryKey = 'category_id';

    protected $fillable = [
        'name',
        'status',
    ];

    public $timestamps = false;

    public function subCategories()
    {
        return $this->hasMany(SubCategory::class, 'category_id', 'category_id');
    }

    public function setNameAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['name'] = $value === '' ? null : Str::upper($value);
    }
}
