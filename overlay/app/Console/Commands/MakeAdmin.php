<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'admin:make {email}';
    protected $description = 'Cấp quyền Admin cho một tài khoản đã đăng ký';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Không tìm thấy email này.');

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => true])->save();
        $this->info('Đã cấp quyền Admin.');

        return self::SUCCESS;
    }
}
