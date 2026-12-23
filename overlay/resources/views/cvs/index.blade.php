@extends('layouts.workspace')
@section('title', 'CV của tôi')

@section('workspace')
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<div class="d-flex justify-content-between mb-4">
    <h1 class="h3 fw-bold">CV của tôi</h1>
    <div class="d-flex gap-2"><a class="btn btn-outline-primary" href="{{ route('designs.index') }}">Thiết kế tự do</a><a class="btn btn-primary" href="{{ route('cvs.create') }}">Tạo CV mới</a></div>
</div>
@forelse ($cvs as $cv)
    <div class="card p-3 mb-3 flex-row justify-content-between align-items-center gap-2">
        <div><strong>{{ $cv->title }}</strong><div class="small text-secondary">Sửa lúc {{ $cv->updated_at->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</div></div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-primary" href="{{ route('cvs.edit', $cv) }}">Sửa</a>
            <form method="post" action="{{ route('cvs.duplicate', $cv) }}">@csrf<button class="btn btn-outline-primary">Nhân bản</button></form>
            <form method="post" action="{{ route('cvs.destroy', $cv) }}" onsubmit="return confirm('Xóa CV này?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Xóa</button></form>
        </div>
    </div>
@empty
    <p class="text-secondary">Bạn chưa có CV nào. Chọn mẫu và tạo bản đầu tiên, bạn có thể sửa lại bất cứ lúc nào.</p>
@endforelse
@endsection
