@extends('layouts.app')
@section('title', 'Giỏ hàng')

@section('content')
@include('shop.head', ['crumb' => 'Giỏ hàng', 'title' => 'Giỏ hàng', 'sub' => 'Kiểm tra các mẫu CV trước khi thanh toán.', 'step' => 1])
@if ($templates->isEmpty())
    <p class="text-secondary">Giỏ hàng đang trống.</p>
    <a class="btn btn-primary" href="{{ route('templates.index') }}">Chọn mẫu CV</a>
@else
<div class="row g-4">
    <div class="col-lg-8"><div class="panel">
        <div class="panel-title d-flex justify-content-between"><span>Mẫu trong giỏ</span><span class="text-secondary fw-normal">{{ $templates->count() }} mẫu</span></div>
        @foreach ($templates as $template)
            <div class="line-item">
                <div class="thumb">@include('templates.sheet', ['style' => $template->style])</div>
                <div class="flex-grow-1">
                    <a class="fw-semibold text-dark" href="{{ route('templates.show', $template) }}">{{ $template->name }}</a>
                    <div class="small text-secondary">{{ $template->category?->name ? $template->category->name.' · ' : '' }}{{ $template->styleLabel() }}</div>
                    <form method="post" action="{{ route('cart.remove', $template) }}" class="mt-1">@csrf @method('DELETE')<button class="btn btn-link btn-sm p-0 text-danger">Xóa khỏi giỏ</button></form>
                </div>
                <strong>{{ $template->priceLabel() }}</strong>
            </div>
        @endforeach
    </div></div>
    <div class="col-lg-4">
        @include('shop.summary', ['action' => 'cart'])
    </div>
</div>
@endif
@endsection
