<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductUnit extends Model
{
    use HasFactory;

    protected $table = 'product_units';

    protected $fillable = [
        'unit_name',
        'symbol',
    ];

    public function products()
    {
        return $this->hasMany(Products::class, 'unit_id');
    }
}
