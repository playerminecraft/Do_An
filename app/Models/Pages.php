<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pages extends Model
{
    protected $table = 'pages';

    protected $fillable = [
        'slug',
        'template_name',
    ];

    /**
     * Một Page có nhiều PageSection
     */
    // MỖI PAGE có nhiều SECTION
    public function sections()
    {
        return $this->hasMany(Sections::class, 'page_id');
    }
}
