@extends('layouts.app')
@section('title', 'Mẫu CV - CV Studio')

@section('content')
@php
    $styles = \App\Models\Template::STYLES;
    $chips = [];
    if (! empty($filters['q'])) $chips['q'] = '“'.$filters['q'].'”';
    if (! empty($filters['type'])) $chips['type'] = $filters['type'] === 'free' ? 'Miễn phí' : 'Premium';
    if (! empty($filters['category'])) $chips['category'] = $categories->firstWhere('id', $filters['category'])?->name;
    if (! empty($filters['style'])) $chips['style'] = $styles[$filters['style']];
    $query = collect($filters)->except('selected')->filter()->all();
    $submit = "document.getElementById('filters').submit()";
@endphp
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / Mẫu CV</nav>
<form id="filters" method="get" action="{{ route('templates.index') }}"></form>
<div class="row g-3 align-items-end page-head">
    <div class="col-lg-7"><h1 class="page-title">Tìm mẫu CV phù hợp</h1><p class="text-secondary mb-0">Lọc theo danh mục, kiểu trình bày và giá.</p></div>
    <div class="col-lg-5"><div class="input-group">
        <input form="filters" class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm theo tên mẫu" aria-label="Tìm theo tên mẫu">
        <button form="filters" class="btn btn-dark">Tìm kiếm</button>
    </div></div>
</div>

<div class="row g-4">
    <aside class="col-lg-3"><div class="panel">
        <div class="panel-title d-flex justify-content-between"><span>Bộ lọc</span>@if ($chips)<a class="text-link fw-normal small" href="{{ route('templates.index') }}">Xóa lọc</a>@endif</div>
        <div class="panel-body">
            @foreach ([
                'category' => ['Danh mục', $categories->pluck('name', 'id')->all()],
                'style' => ['Kiểu trình bày', $styles],
                'type' => ['Giá', ['free' => 'Miễn phí', 'premium' => 'Premium']],
            ] as $name => [$label, $options])
                @if ($options)
                <fieldset class="filter-group">
                    <legend>{{ $label }}</legend>
                    <label><input form="filters" type="radio" name="{{ $name }}" value="" onchange="{{ $submit }}" @checked(empty($filters[$name]))> Tất cả</label>
                    @foreach ($options as $value => $text)
                        <label><input form="filters" type="radio" name="{{ $name }}" value="{{ $value }}" onchange="{{ $submit }}" @checked(($filters[$name] ?? '') == $value)> {{ $text }}</label>
                    @endforeach
                </fieldset>
                @endif
            @endforeach
            <noscript><button form="filters" class="btn btn-primary w-100">Áp dụng</button></noscript>
        </div>
    </div></aside>

    <section class="col-lg-5">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
            <h2 class="h5 fw-bold mb-0">{{ $templates->count() }} kết quả</h2>
            <select form="filters" name="sort" class="form-select w-auto" aria-label="Sắp xếp" onchange="{{ $submit }}">
                @foreach (['price_asc' => 'Giá tăng dần', 'price_desc' => 'Giá giảm dần', 'newest' => 'Mới nhất', 'name' => 'Tên A-Z'] as $value => $text)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'price_asc') === $value)>{{ $text }}</option>
                @endforeach
            </select>
        </div>
        @if ($chips)
            <div class="d-flex flex-wrap gap-2 mb-3">
                @foreach ($chips as $key => $text)
                    <a class="chip" href="{{ route('templates.index', collect($query)->except($key)->all()) }}" aria-label="Bỏ lọc {{ $text }}">{{ $text }} ✕</a>
                @endforeach
            </div>
        @endif
        <div class="row g-3">
            @forelse ($templates as $item)
                @php($on = $selected && $selected->id === $item->id)
                <div class="col-6">
                    <a class="pick {{ $on ? 'on' : '' }}" href="{{ route('templates.index', $query + ['selected' => $item->id]) }}" @if ($on) aria-current="true" @endif>
                        @include('templates.sheet', ['style' => $item->style])
                        <div class="small text-secondary mt-2">{{ $item->category?->name ? $item->category->name.' · ' : '' }}{{ $item->styleLabel() }}</div>
                        <div class="fw-semibold">{{ $item->name }}</div>
                        <div>{{ $item->priceLabel() }}</div>
                        <div class="pick-foot {{ $on ? 'on' : '' }}"><span>{{ $on ? 'Đang xem mẫu này' : 'Chọn mẫu' }}</span><span aria-hidden="true">{{ $on ? '✓' : '→' }}</span></div>
                    </a>
                </div>
            @empty
                <p class="text-secondary">Không có mẫu phù hợp. Thử bỏ bớt bộ lọc.</p>
            @endforelse
        </div>
    </section>

    <aside class="col-lg-4">@include('templates.panel')</aside>
</div>
@endsection
