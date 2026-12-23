@extends('layouts.app')
@section('title', 'Đơn '.$order->transferCode())

@section('content')
@php($paid = $order->status === 'paid')
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / <a href="{{ route('community.purchases') }}">CV đã mua</a> / {{ $order->transferCode() }}</nav>
<div class="panel mx-auto" style="max-width: 760px">
    <div class="panel-hero">
        <h1 class="h2 fw-bold mb-2">{{ $paid ? 'Đã nhận CV mẫu' : 'Đã tạo đơn hàng' }}</h1>
        <p class="mb-0 opacity-75">{{ $paid ? 'Bấm nút bên dưới để nhận bản sao về tài khoản.' : 'Hãy chuyển khoản theo mã QR bên dưới. Đơn được duyệt sau khi chúng tôi nhận được tiền.' }}</p>
    </div>
    <div class="panel-body">
        <div class="row g-3 mb-3">
            <div class="col-sm-4"><div class="small text-secondary">Mã đơn</div><div class="fs-5 fw-bold">{{ $order->transferCode() }}</div></div>
            <div class="col-sm-4"><div class="small text-secondary">CV</div><div class="fs-5 fw-bold">{{ $order->listing->title }}</div></div>
            <div class="col-sm-4"><div class="small text-secondary">{{ $paid ? 'Đã thanh toán' : 'Cần thanh toán' }}</div><div class="fs-5 fw-bold">{{ number_format($order->price, 0, ',', '.') }} ₫</div></div>
        </div>
        @unless ($paid)
            <hr>
            @if ($order->qrUrl())
                <div class="text-center">
                    <img src="{{ $order->qrUrl() }}" alt="Mã QR chuyển khoản đơn {{ $order->transferCode() }}" class="img-fluid" style="max-width: 260px">
                    <p class="mb-0">Chuyển đúng số tiền, nội dung <strong>{{ $order->transferCode() }}</strong>.</p>
                </div>
            @else
                <p class="text-secondary">Chưa cấu hình tài khoản nhận tiền. Hãy liên hệ quản trị viên.</p>
            @endif
        @endunless
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            @if ($paid)
                <form method="post" action="{{ route('community.claim', $order) }}">@csrf<button class="btn btn-primary">{{ ($order->cv_id || $order->design_id) ? 'Mở bản sao của tôi' : 'Nhận bản sao về tài khoản' }}</button></form>
            @endif
            <a class="btn btn-outline-primary" href="{{ route('community.purchases') }}">Tất cả CV đã mua</a>
            <a class="btn btn-outline-primary" href="{{ route('community.index') }}">Xem thêm CV</a>
        </div>
    </div>
</div>
@endsection
