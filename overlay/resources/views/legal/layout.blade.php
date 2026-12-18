@extends('layouts.app')
@section('title', trim($__env->yieldContent('doc')).' - CV Studio')

@section('content')
<div class="col-lg-8 mx-auto">
    <h1 class="h2 fw-bold">@yield('doc')</h1>
    <p class="small text-secondary">Bản nháp, cần được người có chuyên môn pháp lý xem lại trước khi dùng chính thức. Đơn vị vận hành: {{ config('legal.owner') ?: '(chưa cập nhật)' }}. Liên hệ: {{ config('legal.email') ?: '(chưa cập nhật)' }}.</p>
    @yield('body')
</div>
@endsection
