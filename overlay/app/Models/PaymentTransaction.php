<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    protected $fillable = ['provider_id', 'order_id', 'amount', 'content', 'status'];
}
