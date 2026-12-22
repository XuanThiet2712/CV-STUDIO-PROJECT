@extends('layouts.app')
@section('title', 'Thiết kế của tôi - CV Studio')
@section('wide', 'yes')

@section('content')
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / Thiết kế của tôi</nav>
<div class="page-head">
    <h1 class="page-title">Thiết kế CV tự do</h1>
    <p class="text-secondary mb-0">Tự vẽ bố cục CV trên trang A4: thêm chữ, hình, ảnh, kéo thả và đổi màu thoải mái. Tải về dạng PDF, HTML hoặc Word.</p>
</div>
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif

<h2 class="h5 fw-bold mb-3">Bắt đầu một thiết kế mới</h2>
<div class="tpl-grid mb-5" style="--min: 220px">
    @foreach (['blank' => ['Trang trắng', 'Tự bố trí từ đầu.'], 'dark' => ['Cột tối và ảnh tròn', 'Cột thông tin bên trái, thanh mức kỹ năng.'], 'pop' => ['Nhiều màu, khối hình', 'Khối màu, nhãn bo tròn, thẻ liên hệ.'], 'mono' => ['Đen trắng hai cột', 'Tên lớn, cột đen, tiêu đề giãn chữ.']] as $key => [$name, $text])
        <a class="pick text-decoration-none" href="{{ route('designs.create', ['preset' => $key]) }}">
            <div class="fw-semibold">{{ $name }}</div>
            <div class="small text-secondary mb-2">{{ $text }}</div>
            <div class="pick-foot"><span>Bắt đầu</span><span aria-hidden="true">→</span></div>
        </a>
    @endforeach
</div>

<h2 class="h5 fw-bold mb-3">Thiết kế của tôi</h2>
<div class="tpl-grid">
    @forelse ($designs as $design)
        <div class="pick">
            <a href="{{ route('designs.edit', $design) }}" class="d-block">
                @if ($design->thumb)<img src="{{ $design->thumb }}" alt="Xem trước {{ $design->title }}" class="design-thumb" loading="lazy">@else<div class="design-thumb design-thumb-empty">Chưa có hình xem trước</div>@endif
            </a>
            <div class="fw-semibold mt-2">{{ $design->title }}</div>
            <div class="small text-secondary mb-2">Sửa lúc {{ $design->updated_at->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</div>
            <div class="d-flex gap-2">
                <a class="btn btn-sm btn-primary" href="{{ route('designs.edit', $design) }}">Mở</a>
                <form method="post" action="{{ route('designs.duplicate', $design) }}">@csrf<button class="btn btn-sm btn-outline-primary">Nhân bản</button></form>
                <form method="post" action="{{ route('designs.destroy', $design) }}" onsubmit="return confirm('Xóa thiết kế này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button></form>
            </div>
        </div>
    @empty
        <p class="text-secondary" style="grid-column: 1 / -1">Bạn chưa có thiết kế nào. Chọn một mẫu ở trên để bắt đầu.</p>
    @endforelse
</div>
@endsection
