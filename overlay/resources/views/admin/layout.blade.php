@extends('layouts.app')
@section('title', 'Quản trị - CV Studio')

@section('content')
<ul class="nav nav-pills mb-4">
    @foreach (['admin.dashboard' => 'Thống kê', 'admin.orders' => 'Đơn hàng', 'admin.templates.index' => 'Mẫu CV', 'admin.users' => 'Người dùng', 'admin.messages' => 'Lời nhắn'] as $route => $label)
        <li class="nav-item"><a class="nav-link @if(request()->routeIs($route)) active @endif" href="{{ route($route) }}">{{ $label }}</a></li>
    @endforeach
</ul>
@if (session('status'))<div class="alert alert-info">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@yield('panel')
@endsection
