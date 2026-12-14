@extends('layouts.app')
@section('title', 'Đặt lại mật khẩu - CV Studio')

@section('content')
<div class="col-md-6 col-lg-5 mx-auto card p-4">
<h1 class="h4 fw-bold mb-3">Đặt lại mật khẩu</h1>
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<form method="post" action="{{ route('password.update') }}">
@csrf
<input type="hidden" name="token" value="{{ $token }}">
@include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $email])
@include('partials.field', ['name' => 'password', 'label' => 'Mật khẩu', 'type' => 'password'])
@include('partials.field', ['name' => 'password_confirmation', 'label' => 'Nhập lại mật khẩu', 'type' => 'password'])
<button class="btn btn-primary w-100">Đổi mật khẩu</button>
</form>

</div>
@endsection
