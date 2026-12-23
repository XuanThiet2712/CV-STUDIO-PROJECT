@extends('layouts.workspace')
@section('title', 'Đơn hàng')

@section('workspace')
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<h1 class="h3 fw-bold mb-4">Đơn hàng của tôi</h1>
@forelse ($orders as $order)
    <div class="card p-3 mb-3">
        <div class="d-flex justify-content-between">
            <a class="fw-bold text-dark" href="{{ route('orders.show', $order) }}">Đơn {{ $order->transferCode() }} · {{ $order->created_at->format('d/m/Y') }}</a>
            <span class="badge {{ $order->status === 'paid' ? 'text-bg-success' : 'text-bg-warning' }}">{{ $order->status === 'paid' ? 'Đã sở hữu' : 'Chờ xác nhận thanh toán' }}</span>
        </div>
        <ul class="my-2">@foreach ($order->items as $item)<li><a href="{{ route('templates.show', $item->template_id) }}">{{ $item->name }}</a></li>@endforeach</ul>
        @if ($order->status === 'pending')
            @if ($order->qrUrl())
                <div class="border-top pt-3 mb-3 text-center">
                    <img src="{{ $order->qrUrl() }}" alt="Mã QR chuyển khoản đơn {{ $order->id }}" class="img-fluid" style="max-width: 260px">
                    <p class="mb-0">Chuyển đúng số tiền, nội dung <strong>{{ $order->transferCode() }}</strong>.</p>
                    <p class="small text-secondary mb-0">Đơn được duyệt thủ công sau khi kiểm tra tài khoản.</p>
                </div>
            @else
                <p class="small text-secondary">Chưa cấu hình tài khoản nhận tiền.</p>
            @endif
        @endif
        <div class="d-flex justify-content-between align-items-center">
            <span>{{ number_format($order->total, 0, ',', '.') }} ₫</span>
            @if ($order->status === 'pending')
                <form method="post" action="{{ route('orders.destroy', $order) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hủy đơn</button></form>
            @endif
        </div>
    </div>
@empty
    <p>Bạn chưa có đơn hàng.</p>
@endforelse
@endsection
