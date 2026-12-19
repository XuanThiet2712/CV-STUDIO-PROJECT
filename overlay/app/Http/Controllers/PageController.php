<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Template;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['templates' => Template::with('category')->latest('id')->take(3)->get()]);
    }

    public function dashboard(Request $request)
    {
        $userId = $request->user()->id;

        return view('account.dashboard', [
            'cvs' => Cv::where('user_id', $userId)->latest('updated_at')->take(3)->get(),
            'pendingOrders' => Order::where('user_id', $userId)->where('status', 'pending')->count(),
        ]);
    }

    public function pricing()
    {
        return view('pricing', ['plans' => Plan::orderBy('price')->get()]);
    }
}
