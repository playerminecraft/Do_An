<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductsComments extends Model
{
     use HasFactory;

    protected $table = 'product_comments';

    protected $fillable = [
        'products_id',
        'name',
        'email',
        'phone',
        'detail',
        'status',
    ];

    // Quan hệ với sản phẩm
    public function product()
    {
        return $this->belongsTo(Products::class, 'products_id');
    }
}
