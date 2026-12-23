<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingOrder extends Model
{
    protected $fillable = ['user_id', 'listing_id', 'price', 'seller_amount', 'status', 'cv_id', 'design_id'];

    public function listing()
    {
        return $this->belongsTo(CvListing::class, 'listing_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transferCode(): string
    {
        return 'CVM'.$this->id;
    }

    public function qrUrl(): ?string
    {
        return \App\Support\TransferQr::url((int) $this->price, $this->transferCode());
    }
}
