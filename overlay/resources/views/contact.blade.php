@extends('layouts.app')
@section('title', 'Liên hệ - CV Studio')

@section('content')
<div class="col-lg-6 mx-auto">
    <h1 class="h2 fw-bold mb-4">Liên hệ</h1>
    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <form method="post" action="{{ route('contact.store') }}" class="card p-4">
        @csrf
        @foreach (['name' => 'Họ tên', 'email' => 'Email', 'message' => 'Lời nhắn'] as $field => $label)
            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
            @if ($field === 'message')
                <textarea class="form-control" id="{{ $field }}" name="{{ $field }}" rows="5" required>{{ old($field) }}</textarea>
            @else
                <input class="form-control" id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ old($field) }}" required>
            @endif
            <div class="text-danger small mb-3">@error($field){{ $message }}@enderror</div>
        @endforeach
        <button class="btn btn-primary">Gửi lời nhắn</button>
    </form>
</div>
@endsection
