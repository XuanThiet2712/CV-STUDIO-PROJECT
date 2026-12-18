@extends('admin.layout')

@section('panel')
<form method="post" action="{{ route('admin.categories.store') }}" class="card p-3 mb-4 flex-row gap-2">
    @csrf
    <input class="form-control" name="name" placeholder="Tên danh mục" maxlength="60" required>
    <button class="btn btn-primary text-nowrap">Thêm</button>
</form>
@foreach ($categories as $category)
    <div class="card p-3 mb-2 flex-row justify-content-between align-items-center">
        <span>{{ $category->name }}</span>
        <form method="post" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Xóa danh mục này? Các mẫu thuộc danh mục sẽ thành chưa phân loại.')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button></form>
    </div>
@endforeach
@endsection
