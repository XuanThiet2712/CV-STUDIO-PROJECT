@extends('layouts.app')
@section('title', 'Đăng nhập - CV Studio')

@section('content')
<div class="row justify-content-center align-items-center g-5">
<div class="col-md-8 col-lg-5">
<h1 class="h4 fw-bold mb-3">Đăng nhập</h1>
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<form method="post" action="{{ route('login') }}">
@csrf
@include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email'])
@include('partials.field', ['name' => 'password', 'label' => 'Mật khẩu', 'type' => 'password'])
<label class="mb-3"><input type="checkbox" name="remember" value="1"> Ghi nhớ đăng nhập</label>
<button class="btn btn-primary w-100">Đăng nhập</button>
</form>
<div class="d-flex justify-content-between mt-3 small"><a href="{{ route('password.request') }}">Quên mật khẩu?</a><a href="{{ route('register') }}">Đăng ký</a></div>
</div>
<div class="col-lg-3 d-none d-lg-block">@include('templates.sheet', ['style' => 'classic'])</div>
</div>
@endsection
