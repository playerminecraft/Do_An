<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ArticleCategory;

class Articles extends Model
{
    use HasFactory;

    // Nếu bảng tên `product-categories` có dấu -
    protected $table = 'articles';

    // Nếu không có timestamps
    public $timestamps = true;

    protected $fillable = [
        'title',
        'thumbnail',
        'content',
        'status',
        'category_id',
        'article_id',
    ];

      public function comments()
    {
        return $this->hasMany(Comments::class, 'article_id', 'id');
    }
       public function category()
        {
            return $this->belongsTo(ArticleCategory::class, 'category_id');
        }


        public function tags()
    {
        return $this->belongsToMany(Tags::class, 'article_tag', 'article_id', 'tag_id');
    }
}