@extends('layouts.app')
@section('title', 'CV cộng đồng - CV Studio')
@section('wide', 'yes')
@section('description', 'CV mẫu do cộng đồng chia sẻ. Mua một bản và chỉnh lại thành CV của bạn.')

@section('content')
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / CV cộng đồng</nav>
<div class="row g-3 align-items-end page-head">
    <div class="col-lg-7">
        <h1 class="page-title">CV mẫu từ cộng đồng</h1>
        <p class="text-secondary mb-0">Những bản CV thật do người dùng chia sẻ, đã được ẩn họ tên và thông tin liên hệ. Mua một bản, nhận bản sao và chỉnh lại thành CV của bạn.</p>
    </div>
    <div class="col-lg-5"><form method="get" class="input-group">
        <input class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm theo tên CV" aria-label="Tìm theo tên CV">
        <select class="form-select" name="sort" style="max-width: 9.5rem" aria-label="Sắp xếp" onchange="this.form.submit()">
            @foreach (['newest' => 'Mới nhất', 'price_asc' => 'Giá tăng', 'price_desc' => 'Giá giảm'] as $value => $text)
                <option value="{{ $value }}" @selected(($filters['sort'] ?? 'newest') === $value)>{{ $text }}</option>
            @endforeach
        </select>
        <button class="btn btn-dark">Tìm</button>
    </form></div>
</div>

<div class="tpl-grid">
    @forelse ($listings as $listing)
        <a class="pick text-decoration-none" href="{{ route('community.show', $listing) }}">
            @if ($listing->kind === 'design')<img class="design-thumb" src="{{ $listing->thumb }}" alt="Xem trước {{ $listing->title }}" loading="lazy">@else @include('community.sheet', ['listing' => $listing]) @endif
            <div class="fw-semibold mt-2">{{ $listing->title }}</div>
            <div class="small text-secondary">@if ($listing->kind === 'design')Thiết kế tự do · @endif Người bán: {{ $listing->user->name }}</div>
            <div class="fw-semibold">{{ $listing->priceLabel() }}</div>
        </a>
    @empty
        <div style="grid-column: 1 / -1">
            <p class="text-secondary">Chưa có CV nào phù hợp.</p>
            <a class="text-link" href="{{ route('seller.index') }}">Trở thành người bán và đăng CV của bạn</a>
        </div>
    @endforelse
</div>
<div class="mt-4">{{ $listings->links('pagination::bootstrap-5') }}</div>
@endsection
