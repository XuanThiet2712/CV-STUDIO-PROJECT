<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Template;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('shop.cart', ['templates' => Template::with('category')->findMany(session('cart', []))]);
    }

    public function add(Request $request, Template $template)
    {
        if (isset(Order::templateStatuses($request->user()->id)[$template->id])) {
            return redirect()->route('orders.index')->with('status', 'Bạn đã đặt mẫu này.');
        }

        session(['cart' => array_values(array_unique([...session('cart', []), $template->id]))]);

        return redirect()->route('cart.index');
    }

    public function remove(Template $template)
    {
        session(['cart' => array_values(array_diff(session('cart', []), [$template->id]))]);

        return back();
    }
}
