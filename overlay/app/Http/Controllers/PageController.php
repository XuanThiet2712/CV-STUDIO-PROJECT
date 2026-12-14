<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Template;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['templates' => Template::orderBy('price')->take(3)->get()]);
    }

    public function pricing()
    {
        return view('pricing', ['plans' => Plan::orderBy('price')->get()]);
    }
}
