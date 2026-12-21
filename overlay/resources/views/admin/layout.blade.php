@extends('layouts.app')
@section('title', 'Quản trị - CV Studio')

@section('content')
<div class="row g-4">
<div class="col-md-3 col-lg-2"><ul class="nav flex-md-column admin-nav">
    @foreach (['admin.dashboard' => 'Thống kê', 'admin.orders' => 'Đơn hàng', 'admin.templates.index' => 'Mẫu CV', 'admin.categories.index' => 'Danh mục', 'admin.plans.index' => 'Gói dịch vụ', 'admin.transactions' => 'Giao dịch', 'admin.community' => 'CV cộng đồng', 'admin.users' => 'Người dùng', 'admin.reviews' => 'Đánh giá', 'admin.messages' => 'Lời nhắn'] as $route => $label)
        <li class="nav-item"><a class="nav-link @if(request()->routeIs(str_ends_with($route, '.index') ? substr($route, 0, -5).'*' : $route)) active @endif" href="{{ route($route) }}">{{ $label }}</a></li>
    @endforeach
</ul></div>
<div class="col-md-9 col-lg-10">
@if (session('status'))<div class="alert alert-info">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@yield('panel')
</div>
</div>
@endsection
