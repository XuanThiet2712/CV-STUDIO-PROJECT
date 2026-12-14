<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = ['name', 'description', 'price'];

    public function priceLabel(): string
    {
        return $this->price > 0 ? number_format($this->price, 0, ',', '.').' ₫' : 'Miễn phí';
    }
}
