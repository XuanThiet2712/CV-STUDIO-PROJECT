@extends('layouts.workspace')
@section('title', 'CV cộng đồng đã mua')

@section('workspace')
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / CV đã mua</nav>
<h1 class="page-title mb-4">CV cộng đồng đã mua</h1>
@forelse ($orders as $order)
    <div class="card py-3 flex-row justify-content-between align-items-center gap-3">
        <div>
            <a class="fw-semibold text-dark" href="{{ route('community.orders.show', $order) }}">{{ $order->listing->title }}</a>
            <div class="small text-secondary">{{ $order->transferCode() }} · {{ number_format($order->price, 0, ',', '.') }} ₫ · {{ $order->created_at->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y') }}</div>
        </div>
        @if ($order->status === 'paid')
            <form method="post" action="{{ route('community.claim', $order) }}">@csrf<button class="btn btn-sm btn-primary">{{ ($order->cv_id || $order->design_id) ? 'Mở bản sao' : 'Nhận bản sao' }}</button></form>
        @else
            <span class="chip wait">Chờ thanh toán</span>
        @endif
    </div>
@empty
    <p class="text-secondary">Bạn chưa mua CV nào. <a class="text-link" href="{{ route('community.index') }}">Xem CV cộng đồng</a></p>
@endforelse
@endsection
