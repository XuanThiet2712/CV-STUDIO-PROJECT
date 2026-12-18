@extends('layouts.app')
@section('title', $template->name.' - CV Studio')

@section('content')
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / <a href="{{ route('templates.index') }}">Mẫu CV</a> / {{ $template->name }}</nav>
<div class="row g-5">
    <div class="col-lg-5">
        @include('templates.sheet', ['style' => $template->style])
        @auth
            <form class="mt-3" method="post" action="{{ route('favorites.toggle', $template) }}">@csrf
                <button class="btn btn-outline-danger btn-sm">{{ \Illuminate\Support\Facades\DB::table('favorites')->where(['user_id' => auth()->id(), 'template_id' => $template->id])->exists() ? '♥ Bỏ yêu thích' : '♡ Yêu thích' }}</button>
            </form>
        @endauth
    </div>
    <div class="col-lg-7">
        <p class="small text-secondary mb-1">{{ $template->category?->name ? $template->category->name.' · ' : '' }}{{ $template->styleLabel() }}</p>
        <h1 class="page-title">{{ $template->name }}</h1>
        <p class="lead text-secondary mb-4">{{ $template->description }}</p>
        @include('templates.panel', ['detail' => true])
    </div>
</div>
<section class="mt-5">
    <h2 class="h5 fw-bold">Đánh giá @if ($reviews->count())<span class="text-secondary fw-normal">· {{ number_format($reviews->avg('rating'), 1) }}/5 ({{ $reviews->count() }})</span>@endif</h2>
    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if ($canReview)
        <form method="post" action="{{ route('reviews.store', $template) }}" class="card py-3 mb-3">
            @csrf
            <div class="d-flex gap-2 mb-2">
                <select class="form-select w-auto" name="rating" aria-label="Số sao">@foreach ([5, 4, 3, 2, 1] as $n)<option value="{{ $n }}">{{ $n }} ★</option>@endforeach</select>
                <input class="form-control" name="comment" maxlength="1000" placeholder="Nhận xét của bạn (không bắt buộc)">
                <button class="btn btn-primary text-nowrap">Gửi</button>
            </div>
            @error('rating')<div class="text-danger small">{{ $message }}</div>@enderror
            @error('comment')<div class="text-danger small">{{ $message }}</div>@enderror
        </form>
    @endif
    @forelse ($reviews as $review)
        <div class="card py-3"><strong>{{ $review->user->name }} · <span class="text-warning">{{ str_repeat('★', $review->rating) }}</span></strong><p class="mb-0">{{ $review->comment }}</p></div>
    @empty
        <p class="text-secondary">Chưa có đánh giá. Chỉ người đã mua mẫu mới đánh giá được.</p>
    @endforelse
</section>
@endsection
