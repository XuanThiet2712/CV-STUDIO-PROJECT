<?php

namespace App\Http\Controllers;

use App\Http\Requests\DesignRequest;
use App\Models\Design;
use Illuminate\Http\Request;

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

        return view('designs.editor', ['design' => new Design(['title' => 'Thiết kế chưa đặt tên']), 'preset' => $preset]);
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

        $design = Design::create(['user_id' => $user->id, 'title' => $data['title'], 'doc' => $data['doc'], 'thumb' => $data['thumb'] ?? null]);

        return response()->json(['id' => $design->id, 'edit' => route('designs.edit', $design)]);
    }

    public function edit(Request $request, Design $design)
    {
        $this->own($request, $design);

        return view('designs.editor', ['design' => $design, 'preset' => null]);
    }

    public function update(DesignRequest $request, Design $design)
    {
        $this->own($request, $design);
        $data = $request->validated();

        if ($this->tooBig($data['doc'])) {
            return $this->tooBigResponse();
        }

        $design->update(['title' => $data['title'], 'doc' => $data['doc'], 'thumb' => $data['thumb'] ?? $design->thumb]);

        return response()->json(['id' => $design->id, 'edit' => route('designs.edit', $design)]);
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
