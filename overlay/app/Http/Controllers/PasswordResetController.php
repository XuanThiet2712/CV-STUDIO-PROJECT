<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email']]);

        try {
            Password::sendResetLink($data);
        } catch (\Throwable $e) {
            // Ghi lỗi gửi mail vào log, người dùng vẫn thấy thông báo chung
            report($e);
        }

        // Luôn trả cùng một thông báo để không lộ email nào đã đăng ký
        return back()->with('status', 'Nếu email tồn tại, liên kết đặt lại mật khẩu đã được gửi.');
    }

    public function edit(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $status = Password::reset($data, function ($user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Đã đổi mật khẩu. Hãy đăng nhập.')
            : back()->withErrors(['email' => 'Liên kết không hợp lệ hoặc đã hết hạn.']);
    }
}
