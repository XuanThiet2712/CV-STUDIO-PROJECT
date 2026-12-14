<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $ids = DB::table('favorites')->where('user_id', $request->user()->id)->pluck('template_id');

        return view('shop.favorites', ['templates' => Template::findMany($ids)]);
    }

    public function toggle(Request $request, Template $template)
    {
        $key = ['user_id' => $request->user()->id, 'template_id' => $template->id];

        if (! DB::table('favorites')->where($key)->delete()) {
            DB::table('favorites')->insert($key);
        }

        return back();
    }
}
