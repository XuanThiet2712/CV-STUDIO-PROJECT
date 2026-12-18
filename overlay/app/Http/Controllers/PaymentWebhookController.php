<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function sepay(Request $request, PaymentService $payments)
    {
        $key = (string) config('payment.webhook_key');
        abort_unless($key !== '' && hash_equals('Apikey '.$key, (string) $request->header('Authorization')), 401);

        // Chỉ xử lý tiền vào; bỏ qua tiền ra hoặc dữ liệu thiếu mã giao dịch
        if ($request->input('transferType') === 'in' && $request->filled('id')) {
            $payments->record(
                (string) $request->input('id'),
                (int) $request->input('transferAmount'),
                (string) $request->input('content'),
                $request->input('code'),
                $request->input('accountNumber'),
            );
        }

        return response()->json(['success' => true]);
    }
}
