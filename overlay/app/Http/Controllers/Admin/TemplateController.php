<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TemplateController extends Controller
{
    public function index()
    {
        return $this->edit(new Template);
    }

    public function edit(Template $template)
    {
        return view('admin.templates', ['editing' => $template, 'templates' => Template::orderBy('name')->get(), 'categories' => \App\Models\Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Template::create($this->data($request, new Template));

        return back()->with('status', 'Đã thêm mẫu.');
    }

    public function update(Request $request, Template $template)
    {
        $template->update($this->data($request, $template));

        return redirect()->route('admin.templates.index')->with('status', 'Đã lưu.');
    }

    public function destroy(Template $template)
    {
        if (OrderItem::where('template_id', $template->id)->exists()) {
            return back()->with('status', 'Mẫu đã có đơn hàng nên không thể xóa.');
        }

        $template->delete();

        return redirect()->route('admin.templates.index')->with('status', 'Đã xóa.');
    }

    private function data(Request $request, Template $template): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('templates')->ignore($template->id)],
            'description' => ['required', 'string', 'max:1000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'style' => ['required', Rule::in(array_keys(Template::STYLES))],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
        ]);
    }
}
