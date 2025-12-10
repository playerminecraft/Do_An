<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouses extends Model
{
    protected $table = 'warehouses';

    protected $fillable = [
        'name',
        'address',
        'note',
        'size',
        'category_id',
        'status_id',
    ];

    public function category()
    {
        return $this->belongsTo(WarehouseCategories::class, 'category_id');
    }

    public function status()
    {
        return $this->belongsTo(WarehouseStatus::class, 'status_id');
    }
}
