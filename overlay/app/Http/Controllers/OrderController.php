<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return view('shop.orders', ['orders' => Order::with('items')->where('user_id', $request->user()->id)->latest()->get()]);
    }

    public function store(Request $request)
    {
        $userId = $request->user()->id;
        // Giá luôn lấy từ database, không nhận từ trình duyệt
        $templates = Template::findMany(session('cart', []))
            ->except(array_keys(Order::templateStatuses($userId)));

        if ($templates->isEmpty()) {
            return redirect()->route('cart.index');
        }

        DB::transaction(function () use ($templates, $userId) {
            $total = $templates->sum('price');
            $order = Order::create(['user_id' => $userId, 'total' => $total, 'status' => $total > 0 ? 'pending' : 'paid']);

            foreach ($templates as $template) {
                $order->items()->create(['template_id' => $template->id, 'name' => $template->name, 'price' => $template->price]);
            }
        });

        session()->forget('cart');

        return redirect()->route('orders.index')->with('status', 'Đã tạo đơn hàng.');
    }

    public function destroy(Order $order)
    {
        Gate::authorize('delete', $order);
        $order->delete();

        return back()->with('status', 'Đã hủy đơn.');
    }
}
