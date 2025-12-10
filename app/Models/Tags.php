<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tags extends Model
{
    
    use HasFactory;

    // Nếu bảng tên `product-categories` có dấu -
    protected $table = 'tags';

    // Nếu không có timestamps
    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
    ];

        public function articles()
    {
        return $this->belongsToMany(Articles::class, 'article_tag', 'tag_id', 'article_id');
    }
}
