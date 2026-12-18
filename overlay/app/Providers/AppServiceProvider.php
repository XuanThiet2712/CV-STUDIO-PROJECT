<?php

namespace App\Providers;

use App\Http\Middleware\LogoutBlockedUser;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->app->make('router')->pushMiddlewareToGroup('web', SecurityHeaders::class);
        $this->app->make('router')->pushMiddlewareToGroup('web', LogoutBlockedUser::class);

        ResetPassword::toMailUsing(function ($user, string $token) {
            $url = route('password.reset', ['token' => $token, 'email' => $user->email]);

            return (new MailMessage)
                ->subject('Đặt lại mật khẩu CV Studio')
                ->greeting('Xin chào '.$user->name.',')
                ->line('Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.')
                ->action('Đặt lại mật khẩu', $url)
                ->line('Liên kết hết hạn sau 60 phút. Nếu bạn không yêu cầu, hãy bỏ qua email này.')
                ->salutation('CV Studio');
        });
    }
}
