<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / {{ $crumb }}</nav>
<div class="row g-3 align-items-end page-head">
    <div class="col-lg-7"><h1 class="page-title">{{ $title }}</h1><p class="text-secondary mb-0">{{ $sub }}</p></div>
    <div class="col-lg-5 d-flex justify-content-lg-end">@include('shop.steps')</div>
</div>
