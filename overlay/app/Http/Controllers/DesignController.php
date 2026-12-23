<?php

namespace App\Http\Controllers;

use App\Http\Requests\DesignRequest;
use App\Models\Cv;
use App\Models\Design;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DesignController extends Controller
{
    private const PRESETS = ['blank', 'dark', 'pop', 'mono'];
    private const MAX_DESIGNS = 30;
    private const MAX_BYTES = 3000000;

    public function index(Request $request)
    {
        return view('designs.index', [
            'designs' => Design::where('user_id', $request->user()->id)->latest('updated_at')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $preset = in_array($request->query('preset'), self::PRESETS, true) ? $request->query('preset') : 'blank';

        return view('designs.editor', ['design' => new Design(['title' => 'Thiết kế chưa đặt tên']), 'preset' => $preset, 'origin' => $preset === 'blank' ? 'scratch' : 'preset', 'cvs' => $this->cvOptions($request)]);
    }

    public function store(DesignRequest $request)
    {
        $user = $request->user();

        if (Design::where('user_id', $user->id)->count() >= self::MAX_DESIGNS) {
            return response()->json(['message' => 'Bạn đã đạt tối đa '.self::MAX_DESIGNS.' thiết kế. Hãy xóa bớt trước khi tạo mới.'], 422);
        }

        $data = $request->validated();

        if ($this->tooBig($data['doc'])) {
            return $this->tooBigResponse();
        }

        $design = Design::create(['user_id' => $user->id, 'title' => $data['title'], 'doc' => $data['doc'], 'thumb' => $data['thumb'] ?? null, 'origin' => $data['origin'] ?? 'preset']);

        return response()->json(['id' => $design->id, 'edit' => route('designs.edit', $design)]);
    }

    public function edit(Request $request, Design $design)
    {
        $this->own($request, $design);

        return view('designs.editor', ['design' => $design, 'preset' => null, 'origin' => $design->origin, 'cvs' => $this->cvOptions($request)]);
    }

    public function update(DesignRequest $request, Design $design)
    {
        $this->own($request, $design);
        $data = $request->validated();

        if ($this->tooBig($data['doc'])) {
            return $this->tooBigResponse();
        }

        // Nguồn gốc chỉ đi một chiều: đã là mẫu có sẵn, nhập từ CV hoặc đã mua thì không quay lại thành "tự thiết kế"
        $origin = $design->origin === 'scratch' ? ($data['origin'] ?? 'scratch') : $design->origin;
        $design->update(['title' => $data['title'], 'doc' => $data['doc'], 'thumb' => $data['thumb'] ?? $design->thumb, 'origin' => $origin]);

        return response()->json(['id' => $design->id, 'edit' => route('designs.edit', $design)]);
    }

    public function ai(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'mode' => ['required', Rule::in(array_keys(AiService::REWRITE))],
            'text' => ['required', 'string', 'max:3000'],
        ]);

        if (! config('ai.key')) {
            return response()->json(['message' => 'Chưa cấu hình GEMINI_API_KEY trong file .env.'], 422);
        }

        try {
            return response()->json(['result' => $ai->rewrite($data['mode'], $data['text'])]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['message' => 'Không gọi được AI. Hãy thử lại sau.'], 502);
        }
    }

    public function importCv(Request $request, Cv $cv)
    {
        abort_unless($cv->user_id === $request->user()->id, 403);
        $cv->loadMissing('template');

        return response()->json(['data' => $cv->data, 'color' => $cv->color, 'font' => $cv->font, 'style' => $cv->template?->style ?? 'classic']);
    }

    public function destroy(Request $request, Design $design)
    {
        $this->own($request, $design);
        $design->delete();

        return redirect()->route('designs.index')->with('status', 'Đã xóa thiết kế.');
    }

    public function duplicate(Request $request, Design $design)
    {
        $this->own($request, $design);

        if (Design::where('user_id', $request->user()->id)->count() >= self::MAX_DESIGNS) {
            return back()->with('status', 'Bạn đã đạt tối đa '.self::MAX_DESIGNS.' thiết kế.');
        }

        $copy = $design->replicate(['created_at', 'updated_at']);
        $copy->title = mb_substr($design->title, 0, 80).' (bản sao)';
        $copy->save();

        return redirect()->route('designs.edit', $copy)->with('status', 'Đã nhân bản thiết kế.');
    }

    private function cvOptions(Request $request): array
    {
        return Cv::with('template')->where('user_id', $request->user()->id)->latest('updated_at')->get()
            ->map(fn ($cv) => ['id' => $cv->id, 'title' => $cv->title, 'style' => $cv->template?->style ?? 'classic'])->all();
    }

    private function own(Request $request, Design $design): void
    {
        abort_unless($design->user_id === $request->user()->id, 403);
    }

    private function tooBig(array $doc): bool
    {
        return strlen(json_encode($doc)) > self::MAX_BYTES;
    }

    private function tooBigResponse()
    {
        return response()->json(['message' => 'Thiết kế quá nặng. Hãy giảm số ảnh hoặc dùng ảnh nhỏ hơn.'], 422);
    }
}
