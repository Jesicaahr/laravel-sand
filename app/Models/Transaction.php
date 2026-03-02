<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_email',
        'midtrans_order_id',
        'final_price',
        'json_payload',
        'payment_status'
    ];
}
