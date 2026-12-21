<?php

namespace App\Support;

class TransferQr
{
    // Link ảnh VietQR; trả về null khi chưa cấu hình tài khoản nhận tiền
    public static function url(int $amount, string $code): ?string
    {
        $bank = config('payment.bank');
        $account = config('payment.account');

        if (! $bank || ! $account) {
            return null;
        }

        return 'https://img.vietqr.io/image/'.rawurlencode($bank).'-'.rawurlencode($account).'-compact2.png?'
            .http_build_query(['amount' => $amount, 'addInfo' => $code, 'accountName' => config('payment.holder')]);
    }
}
