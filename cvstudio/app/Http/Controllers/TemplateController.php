<?php

namespace App\Http\Controllers;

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
        ]);

        $templates = Template::query()
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->where('name', 'like', "%{$q}%"))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('price', $type === 'free' ? '=' : '>', 0))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->orderBy('price')
            ->get();

        return view('templates.index', ['templates' => $templates, 'filters' => $filters, 'categories' => \App\Models\Category::orderBy('name')->get()]);
    }

    public function show(Template $template)
    {
        $reviews = Review::with('user')->where('template_id', $template->id)->latest()->get();
        $canReview = auth()->check()
            && (Order::templateStatuses(auth()->id())[$template->id] ?? null) === 'paid';

        return view('templates.show', compact('template', 'reviews', 'canReview'));
    }
}
