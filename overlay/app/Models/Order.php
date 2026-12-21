<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'total', 'status'];

    public function transferCode(): string
    {
        return 'CVS'.$this->id;
    }

    public function qrUrl(): ?string
    {
        return \App\Support\TransferQr::url((int) $this->total, $this->transferCode());
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Trạng thái của từng mẫu mà người dùng đã đặt: [template_id => paid|pending]
    public static function templateStatuses(int $userId): array
    {
        return OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.user_id', $userId)
            ->pluck('orders.status', 'order_items.template_id')->all();
    }
}
