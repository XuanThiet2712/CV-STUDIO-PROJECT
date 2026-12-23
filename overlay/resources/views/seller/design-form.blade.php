@extends('layouts.app')
@section('title', 'Đăng thiết kế - CV Studio')

@section('content')
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / <a href="{{ route('seller.index') }}">Gian hàng</a> / Đăng thiết kế</nav>
<h1 class="page-title mb-3">Đăng thiết kế tự vẽ</h1>
<div class="col-lg-7">
    <div class="alert alert-info">Chỉ bán được thiết kế <strong>bạn tự vẽ từ trang trắng</strong>. Thiết kế bắt đầu từ mẫu có sẵn, nhập từ CV của bạn hoặc đã mua không được đăng bán, dù đã sửa nhiều hay ít.@if ($blocked) Hiện có {{ $blocked }} thiết kế của bạn không đủ điều kiện bán.@endif</div>
    @if ($designs->isEmpty())
        <p class="text-secondary">Bạn chưa có thiết kế tự vẽ nào. Tạo một thiết kế mới từ <strong>Trang trắng</strong>, vẽ xong bấm Lưu rồi quay lại đây.</p>
        <a class="btn btn-primary" href="{{ route('designs.create', ['preset' => 'blank']) }}">Vẽ thiết kế mới</a>
    @else
        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <form method="post" action="{{ route('seller.designs.store') }}" class="panel panel-body">
            @csrf
            <label class="form-label">Thiết kế muốn đăng</label>
            <select class="form-select mb-3" name="design_id" required>
                @foreach ($designs as $design)<option value="{{ $design->id }}" @selected(old('design_id') == $design->id)>{{ $design->title }}</option>@endforeach
            </select>
            <label class="form-label">Tên hiển thị trên cửa hàng</label>
            <input class="form-control mb-3" name="title" maxlength="100" value="{{ old('title') }}" required>
            <label class="form-label">Mô tả (phong cách, hợp với ai)</label>
            <textarea class="form-control mb-3" name="description" rows="4" maxlength="800" required>{{ old('description') }}</textarea>
            <label class="form-label">Giá (₫, từ 10.000 đến 2.000.000)</label>
            <input class="form-control mb-3" type="number" name="price" min="10000" max="2000000" step="1000" value="{{ old('price', 49000) }}" required>
            <label class="mb-3 small"><input type="checkbox" name="confirm" value="1" required> Tôi xác nhận đây là thiết kế do chính tôi vẽ từ trang trắng, không sao chép của người khác, và không chứa thông tin cá nhân nhạy cảm.</label>
            <button class="btn btn-primary w-100">Gửi để duyệt</button>
        </form>
        <p class="small text-secondary mt-3">Người mua nhận một bản sao để sửa chữ, ảnh và màu. Hình xem trước là ảnh chụp lúc bạn bấm Lưu gần nhất.</p>
    @endif
</div>
@endsection
