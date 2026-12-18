<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CV Studio')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v=7" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-md bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">CV Studio</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="menu">
                <div class="navbar-nav ms-auto">
                    @foreach (['templates.index' => 'Mẫu CV', 'cvs.create' => 'Tạo CV', 'pricing' => 'Bảng giá', 'about' => 'Giới thiệu', 'contact' => 'Liên hệ'] as $route => $label)
                        <a class="nav-link @if(request()->routeIs($route)) active fw-semibold @endif" href="{{ route($route) }}">{{ $label }}</a>
                    @endforeach
                    @auth
                        <a class="nav-link" href="{{ route('cvs.index') }}">CV của tôi</a>
                        @if (auth()->user()->is_admin)<a class="nav-link" href="{{ route('admin.dashboard') }}">Quản trị</a>@endif
                        <a class="nav-link" href="{{ route('cart.index') }}">Giỏ hàng ({{ count(session('cart', [])) }})</a>
                        <a class="nav-link" href="{{ route('dashboard') }}">Trang cá nhân</a>
                        <form method="post" action="{{ route('logout') }}">@csrf<button class="nav-link btn btn-link">Đăng xuất</button></form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
                        <a class="nav-link text-primary fw-semibold" href="{{ route('register') }}">Đăng ký</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    <main class="container py-5 flex-grow-1">@yield('content')</main>
    <footer class="border-top bg-white py-4 text-center text-secondary small">© {{ date('Y') }} CV Studio · <a href="{{ route('terms') }}">Điều khoản</a> · <a href="{{ route('privacy') }}">Bảo mật</a></footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
