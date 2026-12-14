@extends('layouts.app')
@section('title', 'Bảng giá - CV Studio')

@section('content')
<h1 class="h2 fw-bold text-center">Bảng giá</h1>
<p class="text-center text-secondary mb-5">Thanh toán trực tuyến chưa mở. Gói trả phí đang được phát triển.</p>
<div class="row g-4 justify-content-center">
    @foreach ($plans as $plan)
        <div class="col-md-4"><div class="card h-100 p-4">
            <h2 class="h5">{{ $plan->name }}</h2>
            <p class="display-6 fw-bold">{{ number_format($plan->price, 0, ',', '.') }} ₫</p>
            <ul class="text-secondary">@foreach ($plan->features as $feature)<li>{{ $feature }}</li>@endforeach</ul>
        </div></div>
    @endforeach
</div>
@endsection
