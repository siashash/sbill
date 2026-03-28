<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VehicleJobcard extends Model
{
    protected $fillable = [
        'date',
        'jcno',
        'veh_regno',
        'odo_reading',
        'time_in',
        'time_out',
        'jobs',
        'vehicle_body_report',
        'advisor_name',
        'remarks',
        'inspection_checklist',
    ];

    public $timestamps = false;

    protected $casts = [
        'date' => 'date',
        'jobs' => 'array',
        'vehicle_body_report' => 'array',
        'inspection_checklist' => 'array',
    ];

    public function setJcnoAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['jcno'] = $value === '' ? null : Str::upper($value);
    }

    public function setVehRegnoAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['veh_regno'] = $value === '' ? null : Str::upper($value);
    }

    public function setOdoReadingAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['odo_reading'] = $value === '' ? null : Str::upper($value);
    }

    public function setAdvisorNameAttribute($value): void
    {
        $value = trim((string) $value);
        $this->attributes['advisor_name'] = $value === '' ? null : Str::upper($value);
    }

    public function getTimeInAttribute($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Carbon::parse($value)->format('H:i');
    }

    public function getTimeOutAttribute($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Carbon::parse($value)->format('H:i');
    }
}
