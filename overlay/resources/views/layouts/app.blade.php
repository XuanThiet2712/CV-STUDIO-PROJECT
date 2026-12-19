<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CV Studio')</title>
    <meta name="description" content="@yield('description', 'CV Studio: chọn mẫu CV, điền thông tin, xem trước trực tiếp và tải PDF.')">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%234F46E5'/%3E%3Ctext x='16' y='22' font-size='15' font-family='Arial' font-weight='700' text-anchor='middle' fill='white'%3ECV%3C/text%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v=15" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-md py-3">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">CV Studio</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="menu">
                <div class="navbar-nav mx-md-auto">
                    @foreach (['templates.index' => 'Mẫu CV', 'cvs.create' => 'Tạo CV', 'pricing' => 'Bảng giá', 'about' => 'Giới thiệu', 'contact' => 'Liên hệ'] as $route => $label)
                        <a class="nav-link @if(request()->routeIs($route)) active @endif" href="{{ route($route) }}">{{ $label }}</a>
                    @endforeach
                </div>
                <div class="navbar-nav align-items-md-center gap-md-2">
                    @auth
                        <a class="nav-link" href="{{ route('cart.index') }}">Giỏ hàng @if (count(session('cart', [])))<span class="badge text-bg-dark rounded-pill">{{ count(session('cart', [])) }}</span>@endif</a>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Tài khoản</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="dropdown-header">{{ auth()->user()->name }}</li>
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Trang cá nhân</a></li>
                                <li><a class="dropdown-item" href="{{ route('cvs.index') }}">CV của tôi</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}">Đơn hàng</a></li>
                                <li><a class="dropdown-item" href="{{ route('favorites.index') }}">Mẫu yêu thích</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile') }}">Hồ sơ và mật khẩu</a></li>
                                @if (auth()->user()->is_admin)<li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Quản trị</a></li>@endif
                                <li><hr class="dropdown-divider"></li>
                                <li><form method="post" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Đăng xuất</button></form></li>
                            </ul>
                        </div>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Đăng ký</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    <main class="container py-5 flex-grow-1">@yield('content')</main>
    <footer class="border-top py-4 text-center text-secondary small">© {{ date('Y') }} CV Studio · <a href="{{ route('terms') }}">Điều khoản</a> · <a href="{{ route('privacy') }}">Bảo mật</a></footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
