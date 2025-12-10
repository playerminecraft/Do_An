<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'company_name',
        'contact_name',
        'token_id',
        'email',
        'phone',
        'address',
        'customer_id',
        'order_date',
        'status',
        'note',
        'payment_method',
        'payment_status',
    ];

    public function guestToken()
    {
        return $this->belongsTo(GuestToken::class);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

}
