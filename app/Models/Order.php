<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total',
        'status',
        'payment_status',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
