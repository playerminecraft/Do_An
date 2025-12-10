<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WarehouseCategories extends Model
{
    use HasFactory;

    // Nếu bảng tên `product-categories` có dấu -
    protected $table = 'warehouse_categories';

    // Nếu không có timestamps
    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
    ];

        public function warehouses()
    {
        return $this->hasMany(Warehouse::class, 'category_id');
    }
}
