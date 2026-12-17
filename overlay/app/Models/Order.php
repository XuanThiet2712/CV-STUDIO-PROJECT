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

    // Link ảnh VietQR; trả về null khi chưa cấu hình tài khoản nhận tiền
    public function qrUrl(): ?string
    {
        ['bank' => $bank, 'account' => $account, 'holder' => $holder] = config('payment');

        if (! $bank || ! $account) {
            return null;
        }

        return 'https://img.vietqr.io/image/'.rawurlencode($bank).'-'.rawurlencode($account).'-compact2.png?'
            .http_build_query(['amount' => $this->total, 'addInfo' => $this->transferCode(), 'accountName' => $holder]);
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
