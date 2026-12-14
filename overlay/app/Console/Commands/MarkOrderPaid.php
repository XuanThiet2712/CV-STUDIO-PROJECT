<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class MarkOrderPaid extends Command
{
    protected $signature = 'orders:paid {id}';
    protected $description = 'Xác nhận đơn hàng đã thanh toán (dùng tạm khi chưa có trang Admin)';

    public function handle(): int
    {
        $updated = Order::whereKey($this->argument('id'))->where('status', 'pending')->update(['status' => 'paid']);
        $updated ? $this->info('Đã xác nhận.') : $this->error('Không có đơn đang chờ với mã này.');

        return $updated ? self::SUCCESS : self::FAILURE;
    }
}
