<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Models\Template;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'in:free,premium'],
            'category' => ['nullable', 'exists:categories,id'],
            'style' => ['nullable', 'in:classic,modern,expert'],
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
        $status = $selected && auth()->check() ? (Order::templateStatuses(auth()->id())[$selected->id] ?? null) : null;

        return view('templates.index', [
            'templates' => $templates,
            'filters' => $filters,
            'categories' => Category::orderBy('name')->get(),
            'selected' => $selected,
            'status' => $status,
            'canUse' => $selected && auth()->check() && ((int) $selected->price === 0 || $status === 'paid'),
            'inCart' => $selected && in_array($selected->id, session('cart', [])),
            'ratingAvg' => $selected ? Review::where('template_id', $selected->id)->avg('rating') : null,
            'ratingCount' => $selected ? Review::where('template_id', $selected->id)->count() : 0,
        ]);
    }

    public function show(Template $template)
    {
        $reviews = Review::with('user')->where('template_id', $template->id)->latest()->get();
        $canReview = auth()->check()
            && (Order::templateStatuses(auth()->id())[$template->id] ?? null) === 'paid';

        return view('templates.show', compact('template', 'reviews', 'canReview'));
    }
}
