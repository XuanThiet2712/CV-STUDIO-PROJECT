<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerProfile extends Model
{
    protected $fillable = ['user_id', 'status', 'pitch', 'payout_info'];
    protected $casts = ['payout_info' => 'encrypted'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
