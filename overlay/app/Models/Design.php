<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Design extends Model
{
    protected $fillable = ['user_id', 'title', 'doc', 'thumb'];
    protected $casts = ['doc' => 'array'];
}
