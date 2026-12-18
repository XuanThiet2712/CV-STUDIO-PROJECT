<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Ghi nhận một giao dịch tiền vào và khớp với đơn hàng.
     *
     * @return string duplicate | unmatched | mismatch | matched
     */
    public function record(string $providerId, int $amount, string $content, ?string $code = null, ?string $account = null): string
    {
        // Mỗi giao dịch chỉ xử lý một lần, kể cả khi dịch vụ gửi lại
        $transaction = PaymentTransaction::createOrFirst(
            ['provider_id' => $providerId],
            ['amount' => $amount, 'content' => mb_substr($content, 0, 500), 'status' => 'unmatched']
        );

        if (! $transaction->wasRecentlyCreated) {
            return 'duplicate';
        }

        $configured = (string) config('payment.account');
        $sameAccount = $configured === '' || ! $account || $account === $configured;

        if (! $sameAccount || ! preg_match('/CVS(\d+)/i', $code.' '.$content, $match)) {
            return 'unmatched';
        }

        return DB::transaction(function () use ($transaction, $match, $amount) {
            $order = Order::lockForUpdate()->find((int) $match[1]);

            if (! $order) {
                return 'unmatched';
            }

            $matched = $order->status === 'pending' && $amount >= $order->total;

            if ($matched) {
                $order->update(['status' => 'paid']);
            }

            $transaction->update(['order_id' => $order->id, 'status' => $matched ? 'matched' : 'mismatch']);

            return $matched ? 'matched' : 'mismatch';
        });
    }
}
