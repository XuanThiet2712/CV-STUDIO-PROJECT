@extends('layouts.app')
@section('title', 'Đăng ký - CV Studio')

@section('content')
<div class="row justify-content-center align-items-center g-5">
<div class="col-md-8 col-lg-5">
<h1 class="h4 fw-bold mb-3">Đăng ký</h1>
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<form method="post" action="{{ route('register') }}">
@csrf
@include('partials.field', ['name' => 'name', 'label' => 'Họ tên'])
@include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email'])
@include('partials.field', ['name' => 'password', 'label' => 'Mật khẩu', 'type' => 'password'])
@include('partials.field', ['name' => 'password_confirmation', 'label' => 'Nhập lại mật khẩu', 'type' => 'password'])
<label class="mb-3 small"><input type="checkbox" name="terms" value="1" required @checked(old('terms'))> Tôi đã đọc và đồng ý với <a href="{{ route('terms') }}" target="_blank">Điều khoản</a> và <a href="{{ route('privacy') }}" target="_blank">Chính sách bảo mật</a></label>
@error('terms')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
<button class="btn btn-primary w-100">Tạo tài khoản</button>
</form>
<a class="mt-3 small" href="{{ route('login') }}">Đã có tài khoản? Đăng nhập</a>
</div>
<div class="col-lg-3 d-none d-lg-block">@include('templates.sheet', ['style' => 'classic'])</div>
</div>
@endsection
