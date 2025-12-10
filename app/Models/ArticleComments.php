<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleComments extends Model
{
use HasFactory;

    protected $table = 'articles_comments';

    // Bởi vì migration có timestamps, nên không tắt chúng
    public $timestamps = true;

    protected $fillable = [
        'article_id',
        'name',
        'email',
        'phone',
        'detail',
        'status',
    ];

        public function article()
    {
        return $this->belongsTo(Articles::class, 'article_id');
    }
}
