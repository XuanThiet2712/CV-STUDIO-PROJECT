<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:free,premium'],
            'category' => ['nullable', 'exists:categories,id'],
            'style' => ['nullable', Rule::in(array_keys(Template::STYLES))],
            'sort' => ['nullable', 'in:price_asc,price_desc,newest,name'],
            'selected' => ['nullable', 'integer'],
        ]);

        $query = Template::with('category')
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('price', $type === 'free' ? '=' : '>', 0))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->when($filters['style'] ?? null, fn ($query, $style) => $query->where('style', $style));

        match ($filters['sort'] ?? 'price_asc') {
            'price_desc' => $query->orderByDesc('price'),
            'newest' => $query->orderByDesc('id'),
            'name' => $query->orderBy('name'),
            default => $query->orderBy('price')->orderBy('name'),
        };

        $templates = $query->get();

        $selected = $templates->firstWhere('id', (int) ($filters['selected'] ?? 0)) ?? $templates->first();
        return view('templates.index', [
            'templates' => $templates,
            'filters' => $filters,
            'categories' => Category::orderBy('name')->get(),
        ] + $this->panelData($selected));
    }

    public function show(Template $template)
    {
        $template->loadMissing('category');
        $reviews = Review::with('user')->where('template_id', $template->id)->latest()->get();
        $canReview = auth()->check()
            && (Order::templateStatuses(auth()->id())[$template->id] ?? null) === 'paid';

        return view('templates.show', compact('template', 'reviews', 'canReview') + $this->panelData($template));
    }

    // Dữ liệu cho khung "Mẫu đang chọn" (dùng ở trang danh sách và trang chi tiết)
    private function panelData(?Template $selected): array
    {
        if (! $selected) {
            return ['selected' => null, 'status' => null, 'canUse' => false, 'inCart' => false, 'ratingAvg' => null, 'ratingCount' => 0];
        }

        $status = auth()->check() ? (Order::templateStatuses(auth()->id())[$selected->id] ?? null) : null;

        return [
            'selected' => $selected,
            'status' => $status,
            'canUse' => auth()->check() && ((int) $selected->price === 0 || $status === 'paid'),
            'inCart' => in_array($selected->id, session('cart', [])),
            'ratingAvg' => Review::where('template_id', $selected->id)->avg('rating'),
            'ratingCount' => Review::where('template_id', $selected->id)->count(),
        ];
    }
}
