<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['title', 'page'];

    public function images()
    {
        return $this->hasMany(BannerImage::class)->orderBy('order');
    }
}
