<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - CV Studio</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%234F46E5'/%3E%3Ctext x='16' y='22' font-size='15' font-family='Arial' font-weight='700' text-anchor='middle' fill='white'%3ECV%3C/text%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v=15" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar py-3"><div class="container"><a class="navbar-brand" href="{{ url('/') }}">CV Studio</a></div></nav>
    <main class="container py-5 flex-grow-1">
        <p class="text-secondary mb-2">Lỗi {{ $code }}</p>
        <h1 class="hero-title mb-3">{{ $title }}</h1>
        <p class="lead text-secondary mb-4" style="max-width: 36rem">{{ $text }}</p>
        <div class="d-flex flex-wrap align-items-center gap-4">
            <a class="btn btn-primary" href="{{ url('/') }}">Về trang chủ</a>
            <a class="text-link" href="{{ url('/templates') }}">Xem các mẫu CV</a>
        </div>
    </main>
</body>
</html>
