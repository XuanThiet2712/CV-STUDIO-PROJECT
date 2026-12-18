@extends('layouts.app')
@section('title', 'Thanh toán')

@section('content')
@include('shop.head', ['crumb' => 'Thanh toán', 'title' => 'Thanh toán', 'sub' => 'Kiểm tra đơn hàng và chọn cách thanh toán.', 'step' => 2])
@php($total = $templates->sum('price'))
<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel mb-4">
            <div class="panel-title d-flex justify-content-between"><span>Mẫu CV</span><a class="text-link fw-normal" href="{{ route('cart.index') }}">Chỉnh sửa</a></div>
            @foreach ($templates as $template)
                <div class="line-item">
                    <div class="thumb">@include('templates.sheet', ['style' => $template->style])</div>
                    <div class="flex-grow-1"><strong>{{ $template->name }}</strong><div class="small text-secondary">{{ $template->styleLabel() }}</div></div>
                    <strong>{{ $template->priceLabel() }}</strong>
                </div>
            @endforeach
        </div>
        <div class="panel mb-4">
            <div class="panel-title d-flex justify-content-between"><span>Tài khoản nhận mẫu</span><a class="text-link fw-normal" href="{{ route('profile') }}">Chỉnh sửa</a></div>
            <div class="panel-body"><strong>{{ auth()->user()->name }}</strong><div class="text-secondary">{{ auth()->user()->email }}</div>
            <p class="small text-secondary mb-0 mt-2">Mẫu được thêm vào tài khoản này, không cần địa chỉ giao hàng.</p></div>
        </div>
        <div class="panel">
            <div class="panel-title">Phương thức thanh toán</div>
            <div class="panel-body">
                @if ($total > 0)
                    <label class="pay-option on"><input type="radio" checked disabled> <span><strong>Chuyển khoản bằng mã QR</strong><br><span class="small text-secondary">Mã QR hiện ngay sau khi đặt hàng. {{ config('payment.webhook_key') ? 'Đơn tự được duyệt khi ngân hàng báo đã nhận tiền.' : 'Đơn được duyệt thủ công khi nhận được tiền.' }}</span></span></label>
                @else
                    <p class="mb-0">Đơn chỉ có mẫu miễn phí nên không cần thanh toán. Mẫu được thêm vào tài khoản ngay.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        @include('shop.summary', ['action' => 'checkout'])
    </div>
</div>
@endsection
