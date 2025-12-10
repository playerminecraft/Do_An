<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestToken extends Model
{
    protected $fillable = ['token', 'expires_at'];

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }


        public function orders()
    {
        return $this->hasMany(Order::class, 'token_id');
    }

}
