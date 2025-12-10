<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserType extends Model
{
    protected $table = 'user_type';  // <-- tên bảng thực tế trong DB

    protected $fillable = ['name', 'descriptions'];

     public function users()
    {
        return $this->hasMany(User::class);
    }


    public function roles()
    {
        return $this->hasMany(Role::class);
    }
}
