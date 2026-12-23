@extends('layouts.app')
@section('title', $listing->title.' - CV cộng đồng')

@section('content')
@php($statusText = ['pending' => 'Chờ duyệt', 'approved' => 'Đang bán', 'rejected' => 'Bị từ chối', 'unlisted' => 'Đã gỡ'])
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / <a href="{{ route('community.index') }}">CV cộng đồng</a> / {{ $listing->title }}</nav>
@if ($listing->status !== 'approved')
    <div class="alert alert-warning">CV này chưa công khai: {{ $statusText[$listing->status] ?? $listing->status }}.@if ($listing->review_note) Lý do: {{ $listing->review_note }}@endif</div>
@endif
<div class="row g-5">
    <div class="col-lg-5">@if ($listing->kind === 'design')<img class="design-thumb" src="{{ $listing->thumb }}" alt="Xem trước {{ $listing->title }}">@else @include('community.sheet', ['listing' => $listing]) @endif</div>
    <div class="col-lg-7">
        <h1 class="page-title">{{ $listing->title }}</h1>
        <div class="d-flex align-items-center gap-2 mb-3">
            @if ($listing->user->avatar)<img class="avatar" src="{{ $listing->user->avatar }}" alt="">@else<span class="avatar">{{ mb_strtoupper(mb_substr($listing->user->name, 0, 1)) }}</span>@endif
            <span class="text-secondary">Người bán: {{ $listing->user->name }}</span>
        </div>
        <p class="lead text-secondary" style="white-space: pre-line">{{ $listing->description }}</p>
        @if ($listing->kind === 'design')
            <p class="small text-secondary">Bản đầy đủ là thiết kế trang A4 sửa được: đổi chữ, ảnh, màu, hình khối, rồi tải về PDF, HTML hoặc Word.</p>
        @else
            <p class="small text-secondary">Bản đầy đủ gồm: {{ collect(\App\Models\CvListing::SECTIONS)->filter(fn ($t, $k) => ! empty($listing->data[$k]))->implode(', ') }}.</p>
        @endif

        <div class="panel mt-4">
            <div class="panel-head"><span>Mua CV mẫu</span><span>{{ $listing->kind === 'design' ? 'Thiết kế tự do' : (\App\Models\Template::STYLES[$listing->style] ?? '') }}</span></div>
            <div class="panel-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-secondary">Giá</span><span class="sum-total">{{ $listing->priceLabel() }}</span>
                </div>
                @guest
                    <a class="btn btn-primary w-100" href="{{ route('login') }}">Đăng nhập để mua</a>
                @else
                    @if ($isOwner)
                        <p class="mb-0 text-secondary">Đây là CV của bạn.</p>
                    @elseif ($order && $order->status === 'paid')
                        <form method="post" action="{{ route('community.claim', $order) }}">@csrf<button class="btn btn-primary w-100">{{ ($order->cv_id || $order->design_id) ? 'Mở bản sao của tôi' : 'Nhận bản sao về tài khoản' }}</button></form>
                    @elseif ($order)
                        <a class="btn btn-outline-primary w-100" href="{{ route('community.orders.show', $order) }}">Xem đơn đang chờ thanh toán</a>
                    @elseif ($listing->status === 'approved')
                        <form method="post" action="{{ route('community.buy', $listing) }}">@csrf<button class="btn btn-primary w-100">Mua CV này</button></form>
                    @endif
                @endguest
                <p class="small text-secondary mt-3 mb-0">@if ($listing->kind === 'design')Bạn nhận một bản sao thiết kế trong tài khoản để sửa chữ, ảnh và màu. Thiết kế đã mua chỉ để bạn dùng, không được đăng bán lại.@else Bạn nhận một bản sao chỉnh sửa được trong tài khoản. Họ tên và thông tin liên hệ của người bán không đi kèm, hãy chỉnh lại nội dung cho đúng với bản thân bạn.@endif</p>
            </div>
        </div>
    </div>
</div>
@endsection
