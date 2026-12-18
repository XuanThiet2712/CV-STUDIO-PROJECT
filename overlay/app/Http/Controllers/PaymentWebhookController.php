<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentWebhookController extends Controller
{
    public function sepay(Request $request)
    {
        $key = (string) config('payment.webhook_key');
        abort_unless($key !== '' && hash_equals('Apikey '.$key, (string) $request->header('Authorization')), 401);

        $ok = response()->json(['success' => true]);

        // Chỉ xử lý tiền vào; bỏ qua tiền ra hoặc dữ liệu thiếu mã giao dịch
        if ($request->input('transferType') !== 'in' || ! $request->filled('id')) {
            return $ok;
        }

        $amount = (int) $request->input('transferAmount');
        $content = (string) $request->input('content');

        // Mỗi giao dịch chỉ xử lý một lần, kể cả khi SePay gửi lại
        $transaction = PaymentTransaction::createOrFirst(
            ['provider_id' => (string) $request->input('id')],
            ['amount' => $amount, 'content' => mb_substr($content, 0, 500), 'status' => 'unmatched']
        );

        if (! $transaction->wasRecentlyCreated) {
            return $ok;
        }

        $account = (string) config('payment.account');
        $sameAccount = $account === '' || ! $request->filled('accountNumber') || (string) $request->input('accountNumber') === $account;

        if (! $sameAccount || ! preg_match('/CVS(\d+)/i', $request->input('code').' '.$content, $match)) {
            return $ok;
        }

        DB::transaction(function () use ($transaction, $match, $amount) {
            $order = Order::lockForUpdate()->find((int) $match[1]);

            if (! $order) {
                return;
            }

            $matched = $order->status === 'pending' && $amount >= $order->total;

            if ($matched) {
                $order->update(['status' => 'paid']);
            }

            $transaction->update(['order_id' => $order->id, 'status' => $matched ? 'matched' : 'mismatch']);
        });

        return $ok;
    }
}
