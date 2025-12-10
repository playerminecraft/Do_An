<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $table = 'page_sections';

    protected $fillable = [
        'section_id',
        'image',
        'title',
        'sub_title',
        'desc_title',
        'content',
    ];

    public function sections()
    {
        return $this->belongsTo(Sections::class, 'section_id');
    }

}
