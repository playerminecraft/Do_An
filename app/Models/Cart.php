<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['guest_token_id'];

    public function guestToken()
    {
        return $this->belongsTo(GuestToken::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
}
