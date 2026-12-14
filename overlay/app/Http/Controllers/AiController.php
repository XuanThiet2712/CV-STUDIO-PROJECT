<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AiController extends Controller
{
    public function show(Cv $cv)
    {
        Gate::authorize('update', $cv);

        return view('cvs.ai', compact('cv'));
    }

    public function run(Request $request, Cv $cv, AiService $ai)
    {
        Gate::authorize('update', $cv);

        $data = $request->validate([
            'task' => ['required', Rule::in(array_keys(AiService::TASKS))],
            'job' => ['nullable', 'required_if:task,match', 'string', 'max:5000'],
        ], ['job.required_if' => 'Hãy dán Job Description để so khớp.']);

        if (! config('ai.key')) {
            return back()->withInput()->withErrors(['task' => 'Chưa cấu hình GEMINI_API_KEY trong file .env.']);
        }

        set_time_limit(90);

        try {
            $result = $ai->ask($data['task'], $cv->data, $data['job'] ?? null);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(['task' => 'Không gọi được AI. Xem storage/logs/laravel.log.']);
        }

        return view('cvs.ai', ['cv' => $cv, 'result' => $result, 'task' => $data['task'], 'job' => $data['job'] ?? '']);
    }
}
