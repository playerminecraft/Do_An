<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comments extends Model
{
        use HasFactory;

    // Tên bảng
    protected $table = 'articles_comments';

    // Nếu bạn muốn Eloquent tự động quản lý created_at và updated_at
    public $timestamps = true;

    // Cột nào có thể fillable (mass assignable)
    protected $fillable = [
        'article_id',
        'name',
        'email',
        'phone',
        'detail',
        'status',
    ];

    // Quan hệ với bài viết
    public function article()
    {
        return $this->belongsTo(Articles::class, 'article_id');
    }
}
