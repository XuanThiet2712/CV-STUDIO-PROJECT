<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CvListing extends Model
{
    public const SECTIONS = [
        'summary' => 'Mục tiêu nghề nghiệp',
        'experience' => 'Kinh nghiệm',
        'education' => 'Học vấn',
        'skills' => 'Kỹ năng',
        'projects' => 'Dự án',
        'certificates' => 'Chứng chỉ',
    ];

    protected $fillable = ['user_id', 'template_id', 'title', 'description', 'price', 'style', 'color', 'font', 'layout', 'data', 'status', 'review_note', 'kind', 'design_doc', 'thumb'];
    protected $casts = ['data' => 'array', 'design_doc' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function priceLabel(): string
    {
        return number_format($this->price, 0, ',', '.').' ₫';
    }
}
