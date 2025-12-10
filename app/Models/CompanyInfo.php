<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyInfo extends Model
{
   protected $table = 'company_info';

    protected $fillable = [
        'email',
        'phone',
        'address',
        'facebook_url',
        'zalo_url',
        'youtube_url',
        'tiktok_url',
        'instagram_url',
        'map_url',
        'working_hours',
    ];

    protected $casts = [
        'working_hours' => 'array',
    ];

    /**
     * Lấy thông tin công ty (chỉ có 1 record)
     */
    public static function getCompanyInfo()
    {
        return self::first() ?? new self();
    }
}
