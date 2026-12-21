@extends('layouts.app')
@section('title', 'Đăng CV mới - CV Studio')

@section('content')
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / <a href="{{ route('seller.index') }}">Gian hàng</a> / Đăng CV mới</nav>
<h1 class="page-title mb-4">Đăng CV mới</h1>
@if ($cvs->isEmpty())
    <p class="text-secondary">Bạn cần có một CV đã lưu để đăng bán.</p>
    <a class="btn btn-primary" href="{{ route('cvs.create') }}">Tạo CV</a>
@else
<div class="col-lg-7">
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('seller.listings.store') }}" class="panel panel-body">
        @csrf
        <label class="form-label">CV muốn đăng</label>
        <select class="form-select mb-1" name="cv_id" required>
            @foreach ($cvs as $cv)<option value="{{ $cv->id }}" @selected(old('cv_id') == $cv->id)>{{ $cv->title }}</option>@endforeach
        </select>
        <p class="small text-secondary">Hệ thống chụp lại nội dung hiện tại của CV. Sửa CV sau này không làm thay đổi bản đang bán. Họ tên, email, điện thoại, địa chỉ và ảnh được loại bỏ.</p>
        <label class="form-label">Tên hiển thị trên cửa hàng</label>
        <input class="form-control mb-3" name="title" maxlength="100" value="{{ old('title') }}" required>
        <label class="form-label">Mô tả (CV này hợp với ai, ngành nào)</label>
        <textarea class="form-control mb-3" name="description" rows="4" maxlength="800" required>{{ old('description') }}</textarea>
        <label class="form-label">Giá (₫, từ 10.000 đến 2.000.000)</label>
        <input class="form-control mb-3" type="number" name="price" min="10000" max="2000000" step="1000" value="{{ old('price', 30000) }}" required>
        <label class="mb-3 small"><input type="checkbox" name="confirm" value="1" required> Tôi xác nhận nội dung là của tôi, và đã bỏ các thông tin nhạy cảm (số CCCD, địa chỉ nhà, tài khoản...) khỏi phần chữ trong CV.</label>
        <button class="btn btn-primary w-100">Gửi để duyệt</button>
    </form>
</div>
@endif
@endsection
