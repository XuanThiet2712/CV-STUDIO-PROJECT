<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Console\Command;

class SimulatePayment extends Command
{
    protected $signature = 'payment:simulate {order : Mã số đơn hàng, là số đứng sau chữ CVS}';
    protected $description = 'Giả lập ngân hàng báo đã nhận đủ tiền cho một đơn (chỉ để thử trên máy)';

    public function handle(PaymentService $payments): int
    {
        if (app()->isProduction()) {
            $this->error('Không dùng được trên môi trường production.');

            return self::FAILURE;
        }

        $order = Order::find($this->argument('order'));

        if (! $order || $order->status !== 'pending') {
            $this->error('Không có đơn đang chờ thanh toán với mã này.');

            return self::FAILURE;
        }

        $result = $payments->record('SIM-'.now()->timestamp.'-'.$order->id, (int) $order->total, 'GIA LAP '.$order->transferCode());
        $this->info('Đã giả lập chuyển khoản cho đơn '.$order->transferCode().' (kết quả: '.$result.').');

        return self::SUCCESS;
    }
}
