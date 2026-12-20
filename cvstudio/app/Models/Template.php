<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = ['name', 'description', 'price', 'style', 'category_id'];

    // Mẫu người dùng được phép áp dụng: miễn phí hoặc đã thanh toán
    public const STYLES = [
        'classic' => 'Cơ bản',
        'modern' => 'Hiện đại',
        'expert' => 'Chuyên gia',
        'minimal' => 'Tối giản',
        'sidebar' => 'Thanh bên',
        'bold' => 'Nổi bật',
        'elegant' => 'Thanh lịch',
        'timeline' => 'Dòng thời gian',
        'compact' => 'Gọn gàng',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function styleLabel(): string
    {
        return self::STYLES[$this->style] ?? $this->style;
    }

    public static function availableFor(int $userId)
    {
        $owned = array_keys(Order::templateStatuses($userId), 'paid');

        return static::where('price', 0)->orWhereIn('id', $owned)->orderBy('name')->get();
    }

    public function priceLabel(): string
    {
        return $this->price > 0 ? number_format($this->price, 0, ',', '.').' ₫' : 'Miễn phí';
    }
}
