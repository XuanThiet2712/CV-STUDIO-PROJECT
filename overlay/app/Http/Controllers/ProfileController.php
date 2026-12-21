<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $request->user()->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($request->user()->id)],
        ]));

        return back()->with('status', 'Đã lưu hồ sơ.');
    }

    public function avatar(Request $request)
    {
        $data = $request->validate([
            'avatar' => ['nullable', 'string', 'max:60000', 'regex:#^data:image/jpeg;base64,[A-Za-z0-9+/=]+$#'],
        ]);

        $request->user()->forceFill(['avatar' => $data['avatar'] ?? null])->save();

        return back()->with('status', 'Đã cập nhật ảnh đại diện.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'Đã đổi mật khẩu.');
    }
}
