@extends('layouts.app')
@section('wide', 'yes')

@section('content')
<div class="ws">
    <nav class="ws-nav" aria-label="Không gian làm việc">
        <a class="ws-new" href="{{ route('cvs.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i><span>Tạo CV mới</span></a>
        @foreach ([
            ['dashboard', 'dashboard', 'bi-grid', 'Tổng quan'],
            ['cvs.index', 'cvs.*', 'bi-file-earmark-person', 'CV của tôi'],
            ['designs.index', 'designs.*', 'bi-vector-pen', 'Thiết kế tự do'],
            ['community.purchases', 'community.purchases', 'bi-bag-check', 'CV đã mua'],
            ['orders.index', 'orders.*', 'bi-receipt', 'Đơn hàng'],
            ['favorites.index', 'favorites.*', 'bi-heart', 'Yêu thích'],
            ['seller.index', 'seller.*', 'bi-shop', 'Gian hàng'],
            ['profile', 'profile', 'bi-person-circle', 'Hồ sơ'],
        ] as [$route, $match, $icon, $label])
            <a class="ws-link @if (request()->routeIs($match)) active @endif" href="{{ route($route) }}" @if (request()->routeIs($match)) aria-current="page" @endif><i class="bi {{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span></a>
        @endforeach
    </nav>
    <div class="ws-main">@yield('workspace')</div>
</div>
@endsection
