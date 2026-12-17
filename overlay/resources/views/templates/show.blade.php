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
@endsection
