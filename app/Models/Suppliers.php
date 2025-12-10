<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Suppliers extends Model
{       
        use HasFactory;

    protected $table = 'suppliers';  
    
    protected $fillable = [
        'supplier_name',
        'contact_name',
        'email',
        'phone',
        'address',
        'description',
    ];
    public function products()
    {
        return $this->hasMany(Product::class, 'supplier_id', 'supplier_id');
    }

}
