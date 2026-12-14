@extends('layouts.app')
@section('title', 'Hồ sơ - CV Studio')

@section('content')
<div class="col-lg-6 mx-auto">
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<form method="post" action="{{ route('profile.update') }}" class="card p-4 mb-4">
@csrf @method('PUT')
<h1 class="h5 fw-bold">Thông tin cá nhân</h1>
@include('partials.field', ['name' => 'name', 'label' => 'Họ tên', 'value' => auth()->user()->name])
@include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => auth()->user()->email])
<button class="btn btn-primary">Lưu</button>
</form>
<form method="post" action="{{ route('profile.password') }}" class="card p-4">
@csrf @method('PUT')
<h2 class="h5 fw-bold">Đổi mật khẩu</h2>
@include('partials.field', ['name' => 'current_password', 'label' => 'Mật khẩu hiện tại', 'type' => 'password'])
@include('partials.field', ['name' => 'password', 'label' => 'Mật khẩu mới', 'type' => 'password'])
@include('partials.field', ['name' => 'password_confirmation', 'label' => 'Nhập lại mật khẩu', 'type' => 'password'])
<button class="btn btn-primary">Đổi mật khẩu</button>
</form>
</div>
@endsection
