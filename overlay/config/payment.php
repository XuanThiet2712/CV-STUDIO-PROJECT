<?php

return [
    'bank' => env('PAYMENT_BANK'),
    'account' => env('PAYMENT_ACCOUNT'),
    'holder' => env('PAYMENT_HOLDER'),
    // Khóa xác thực webhook của SePay. Để trống nghĩa là tắt tự xác nhận.
    'webhook_key' => env('SEPAY_WEBHOOK_KEY'),
];
