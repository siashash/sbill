<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyInformation extends Model
{
    protected $table = 'company_information';

    protected $fillable = [
        'company_name',
        'sub_heading',
        'address',
        'telephone',
        'website',
        'email',
        'gst_no',
        'company_ac_upi_id',
        'bank_name',
        'bank_branch',
        'bank_account_no',
        'bank_ifsc',
        'logo_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }
}
