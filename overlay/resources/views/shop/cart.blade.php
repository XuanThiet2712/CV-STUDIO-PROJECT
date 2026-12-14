@extends('layouts.app')
@section('title', 'Giỏ hàng')

@section('content')
<h1 class="h3 fw-bold mb-4">Giỏ hàng</h1>
@forelse ($templates as $template)
    <div class="card p-3 mb-2 flex-row justify-content-between align-items-center">
        <span>{{ $template->name }} · <strong>{{ $template->priceLabel() }}</strong></span>
        <form method="post" action="{{ route('cart.remove', $template) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Bỏ</button></form>
    </div>
@empty
    <p>Giỏ hàng trống. <a href="{{ route('templates.index') }}">Chọn mẫu CV</a></p>
@endforelse
@if ($templates->isNotEmpty())
    <p class="h5 mt-4">Tổng: {{ number_format($templates->sum('price'), 0, ',', '.') }} ₫</p>
    <form method="post" action="{{ route('orders.store') }}">@csrf<button class="btn btn-primary">Đặt hàng</button></form>
@endif
@endsection
