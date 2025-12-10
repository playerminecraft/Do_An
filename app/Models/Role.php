<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'roles'; // tên bảng thực tế
    protected $fillable = ['user_type_id', 'functions_id'];
    // Role thuộc về một UserType
    public function userType()
    {
        return $this->belongsTo(UserType::class, 'user_type_id');
    }

    // Role thuộc về một Function
    public function function()
    {
        return $this->belongsTo(Functions::class, 'functions_id');
    }
}
