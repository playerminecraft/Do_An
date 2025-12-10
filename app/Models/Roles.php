<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
    protected $table = 'roles';  // <-- tên bảng thực tế trong DB

    protected $fillable = ['functions_id', 'user_type_id'];

    // public function userType()
    // {
    //     return $this->belongsTo(UserType::class, 'user_type_id');
    // }

    // public function functions()
    // {
    //     return $this->belongsTo(Functions::class, 'functions_id');
    // }
}
