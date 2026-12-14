<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    protected $fillable = ['user_id', 'title', 'color', 'font', 'layout', 'data'];
    protected $casts = ['data' => 'array'];
}
