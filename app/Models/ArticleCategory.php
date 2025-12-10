<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ArticleCategory extends Model
{
    use HasFactory;

    // Nếu bảng tên `product-categories` có dấu -
    protected $table = 'article_categories';

    // Nếu không có timestamps
    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
    ];
    // App\Models\ArticleCategory.php

    public function articles()
    {
        return $this->hasMany(Articles::class, 'category_id', 'id');
    }

}
