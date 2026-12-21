<?php

namespace App\Http\Controllers;

use App\Http\Requests\CvRequest;
use App\Models\Cv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CvController extends Controller
{
    public function index(Request $request)
    {
        return view('cvs.index', ['cvs' => Cv::where('user_id', $request->user()->id)->latest('updated_at')->get()]);
    }

    public function create(Request $request)
    {
        $cv = new Cv(['title' => 'CV của tôi', 'color' => '#4F46E5', 'font' => 'Inter', 'layout' => 'one',
            'template_id' => $request->integer('template') ?: null,
            'data' => ['name' => $request->user()->name, 'email' => $request->user()->email]]);

        return view('cvs.form', compact('cv'));
    }

    public function store(CvRequest $request)
    {
        $cv = Cv::create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('cvs.edit', $cv)->with('status', 'Đã lưu CV.');
    }

    public function edit(Cv $cv)
    {
        Gate::authorize('update', $cv);

        return view('cvs.form', compact('cv'));
    }

    public function update(CvRequest $request, Cv $cv)
    {
        Gate::authorize('update', $cv);
        $cv->update($request->validated());

        return back()->with('status', 'Đã lưu CV.');
    }

    public function duplicate(Cv $cv)
    {
        Gate::authorize('update', $cv);

        $copy = $cv->replicate(['created_at', 'updated_at']);
        $copy->title = mb_substr($cv->title, 0, 80).' (bản sao)';
        $copy->save();

        return redirect()->route('cvs.edit', $copy)->with('status', 'Đã nhân bản CV.');
    }

    public function destroy(Cv $cv)
    {
        Gate::authorize('delete', $cv);
        $cv->delete();

        return redirect()->route('cvs.index')->with('status', 'Đã xóa CV.');
    }
}
