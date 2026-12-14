@extends('layouts.app')
@section('title', 'Quên mật khẩu - CV Studio')

@section('content')
<div class="col-md-6 col-lg-5 mx-auto card p-4">
<h1 class="h4 fw-bold mb-3">Quên mật khẩu</h1>
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<form method="post" action="{{ route('password.email') }}">
@csrf
@include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email'])
<button class="btn btn-primary w-100">Gửi liên kết</button>
</form>

</div>
@endsection
