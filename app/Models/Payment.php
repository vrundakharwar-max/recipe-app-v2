<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [

    'user_id',

    'plan_name',

    'amount',

    'original_amount',

    'discount_amount',

    'final_amount',

    'coupon_code',

    'transaction_id',

    'payment_method',

    'status',

    'paid_at',

];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}