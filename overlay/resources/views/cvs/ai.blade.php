@extends('layouts.app')
@section('title', 'Trợ lý AI')

@section('content')
<div class="col-lg-8 mx-auto">
    <h1 class="h3 fw-bold">Trợ lý AI</h1>
    <p class="text-secondary">CV: {{ $cv->title }} (bản đã lưu). Nội dung CV được gửi đến Google Gemini, trừ các ô họ tên, email, điện thoại, địa chỉ.</p>
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('ai.run', $cv) }}" class="card p-3 mb-4">
        @csrf
        <select class="form-select mb-2" name="task">
            @foreach (\App\Services\AiService::TASKS as $value => $label)<option value="{{ $value }}" @selected(($task ?? old('task')) === $value)>{{ $label }}</option>@endforeach
        </select>
        <textarea class="form-control mb-2" name="job" rows="5" placeholder="Dán Job Description (bắt buộc khi so khớp)">{{ $job ?? old('job') }}</textarea>
        <button class="btn btn-primary">Thực hiện</button>
    </form>
    @isset($result)<div class="card p-4 mb-3" style="white-space: pre-wrap">{{ $result }}</div>@endisset
    <a href="{{ route('cvs.edit', $cv) }}">← Quay lại sửa CV</a>
</div>
@endsection
