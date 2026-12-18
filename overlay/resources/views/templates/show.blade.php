@extends('layouts.app')
@section('title', $template->name.' - CV Studio')

@section('content')
<div class="row g-5">
    <div class="col-md-5"><div class="preview rounded-4 hero {{ $template->style }}"><div class="paper"><b></b><i></i><i></i><i></i><b></b><i></i><i></i><b></b><i></i></div></div></div>
    <div class="col-md-7">
        <h1 class="fw-bold">{{ $template->name }}</h1>
        <p class="lead text-secondary">{{ $template->description }}</p>
        <p class="h3 text-primary mb-4">{{ $template->priceLabel() }}</p>
        @auth
            <form class="d-inline" method="post" action="{{ route('favorites.toggle', $template) }}">@csrf<button class="btn btn-outline-danger me-2">{{ \Illuminate\Support\Facades\DB::table('favorites')->where(['user_id' => auth()->id(), 'template_id' => $template->id])->exists() ? '♥ Bỏ yêu thích' : '♡ Yêu thích' }}</button></form>
            @if (\App\Models\Template::availableFor(auth()->id())->contains($template))
                <a class="btn btn-primary me-2" href="{{ route('cvs.create', ['template' => $template->id]) }}">Dùng mẫu này</a>
            @endif
            @php($status = \App\Models\Order::templateStatuses(auth()->id())[$template->id] ?? null)
            @if ($status)
                <a class="btn btn-success me-2" href="{{ route('orders.index') }}">{{ $status === 'paid' ? 'Bạn đã sở hữu' : 'Đang chờ xác nhận' }}</a>
            @else
                <form class="d-inline" method="post" action="{{ route('cart.add', $template) }}">@csrf<button class="btn btn-primary me-2">Thêm vào giỏ</button></form>
            @endif
        @else
            <a class="btn btn-primary me-2" href="{{ route('login') }}">Đăng nhập để mua</a>
        @endauth
        <a class="btn btn-outline-primary" href="{{ route('templates.index') }}">← Quay lại danh sách</a>
    </div>
</div>
<section class="mt-5">
    <h2 class="h5 fw-bold">Đánh giá @if ($reviews->count())<span class="text-secondary fw-normal">· {{ number_format($reviews->avg('rating'), 1) }}/5 ({{ $reviews->count() }})</span>@endif</h2>
    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if ($canReview)
        <form method="post" action="{{ route('reviews.store', $template) }}" class="card p-3 mb-3">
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
        <div class="card p-3 mb-2"><strong>{{ $review->user->name }} · <span class="text-warning">{{ str_repeat('★', $review->rating) }}</span></strong><p class="mb-0">{{ $review->comment }}</p></div>
    @empty
        <p class="text-secondary">Chưa có đánh giá. Chỉ người đã mua mẫu mới đánh giá được.</p>
    @endforelse
</section>
@endsection
