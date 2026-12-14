<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    protected $fillable = ['user_id', 'title', 'color', 'font', 'layout', 'data', 'template_id'];
    protected $casts = ['data' => 'array'];

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
