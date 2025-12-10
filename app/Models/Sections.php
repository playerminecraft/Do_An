<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sections extends Model
{
    protected $table = 'sections';

    protected $fillable = ['page_id','name'];


    public function page()
    {
        return $this->belongsTo(Pages::class, 'page_id');
    }

    public function pageSections()
    {
        return $this->hasMany(PageSection::class, 'section_id');
    }
}
