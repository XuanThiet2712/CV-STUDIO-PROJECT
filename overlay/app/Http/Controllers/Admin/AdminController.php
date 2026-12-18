<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Review;
use App\Models\Template;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pending = Order::with('items')->where('status', 'pending')->latest()->take(10)->get();

        return view('admin.dashboard', [
            'stats' => [
                'Người dùng' => User::count(),
                'Mẫu CV' => Template::count(),
                'Đơn chờ duyệt' => Order::where('status', 'pending')->count(),
                'Doanh thu' => number_format(Order::where('status', 'paid')->sum('total'), 0, ',', '.').' ₫',
            ],
            'pending' => $pending,
            'emails' => User::whereIn('id', $pending->pluck('user_id'))->pluck('email', 'id'),
        ]);
    }

    public function orders()
    {
        $orders = Order::with('items')->latest()->paginate(20);
        $emails = User::whereIn('id', $orders->pluck('user_id'))->pluck('email', 'id');

        return view('admin.orders', compact('orders', 'emails'));
    }

    public function approve(Order $order)
    {
        abort_unless($order->status === 'pending', 422);
        $order->update(['status' => 'paid']);

        return back()->with('status', 'Đã duyệt đơn.');
    }

    public function users()
    {
        return view('admin.users', ['users' => User::latest()->paginate(20)]);
    }

    public function toggleBlock(User $user)
    {
        abort_if($user->is_admin, 403, 'Không thể khóa tài khoản Admin.');
        $user->forceFill(['is_blocked' => ! $user->is_blocked])->save();

        return back()->with('status', $user->is_blocked ? 'Đã khóa tài khoản.' : 'Đã mở khóa tài khoản.');
    }

    public function transactions()
    {
        return view('admin.transactions', ['transactions' => \App\Models\PaymentTransaction::latest()->paginate(20)]);
    }

    public function reviews()
    {
        return view('admin.reviews', ['reviews' => Review::with(['user', 'template'])->latest()->paginate(20)]);
    }

    public function destroyReview(Review $review)
    {
        $review->delete();

        return back()->with('status', 'Đã xóa đánh giá.');
    }

    public function messages()
    {
        return view('admin.messages', ['messages' => ContactMessage::latest()->paginate(20)]);
    }
}
