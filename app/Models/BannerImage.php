<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerImage extends Model
{
    protected $fillable = [
        'banner_id',
        'image_url',
        'caption',
        'order',
        'active',
    ];

    public function banner()
    {
        return $this->belongsTo(Banner::class);
    }
}
