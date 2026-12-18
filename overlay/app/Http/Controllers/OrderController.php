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

    public function checkout(Request $request)
    {
        $templates = $this->cartTemplates($request->user()->id);

        if ($templates->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('shop.checkout', compact('templates'));
    }

    public function store(Request $request)
    {
        $userId = $request->user()->id;
        $templates = $this->cartTemplates($userId);

        if ($templates->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $order = DB::transaction(function () use ($templates, $userId) {
            // Giá luôn lấy từ database, không nhận từ trình duyệt
            $total = $templates->sum('price');
            $order = Order::create(['user_id' => $userId, 'total' => $total, 'status' => $total > 0 ? 'pending' : 'paid']);

            foreach ($templates as $template) {
                $order->items()->create(['template_id' => $template->id, 'name' => $template->name, 'price' => $template->price]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order);
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        return view('shop.order', ['order' => $order->load('items')]);
    }

    public function status(Order $order)
    {
        Gate::authorize('view', $order);

        return response()->json(['status' => $order->status]);
    }

    public function destroy(Order $order)
    {
        Gate::authorize('delete', $order);
        $order->delete();

        return redirect()->route('orders.index')->with('status', 'Đã hủy đơn.');
    }

    private function cartTemplates(int $userId)
    {
        return Template::with('category')->findMany(session('cart', []))
            ->except(array_keys(Order::templateStatuses($userId)));
    }
}
