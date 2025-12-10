<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'user';

    protected $fillable = [
        'user_type_id',
        'name',
        'password',
        'email',
        'phone',
    ];

    public static function buildFullUser($id)
{
    return DB::table('user')
        ->join('user_type', 'user.user_type_id', '=', 'user_type.id')
        ->leftJoin('roles', 'user_type.id', '=', 'roles.user_type_id')
        ->leftJoin('functions', 'roles.functions_id', '=', 'functions.id')
        ->where('user.id', $id)
        ->select(
            'user.id as user_id',
            'user.name as user_name',
            'user.email',
            'user.phone',
            'user_type.id as user_type_id',
            'user_type.name as user_type_name',
            'functions.id as function_id',
            'functions.name as function_name'
        )
        ->get(); // ❗ Trả về Collection
}
 protected $hidden = [
        'password',
        'remember_token',
    ];

    public function userType()
    {
        return $this->belongsTo(UserType::class, 'user_type_id');
    }

}
