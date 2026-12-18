@extends('admin.layout')

@section('panel')
<form method="post" action="{{ $editing->exists ? route('admin.templates.update', $editing) : route('admin.templates.store') }}" class="card p-3 mb-4">
    @csrf
    @if ($editing->exists) @method('PUT') @endif
    <div class="row g-2">
        <div class="col-md-3"><input class="form-control" name="name" placeholder="Tên mẫu" value="{{ old('name', $editing->name) }}" required></div>
        <div class="col-md-3"><input class="form-control" name="description" placeholder="Mô tả" value="{{ old('description', $editing->description) }}" required></div>
        <div class="col-md-2"><select class="form-select" name="style" aria-label="Kiểu trình bày">@foreach (['classic' => 'Cơ bản', 'modern' => 'Hiện đại', 'expert' => 'Chuyên gia'] as $value => $label)<option value="{{ $value }}" @selected(old('style', $editing->style) === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-2"><input class="form-control" type="number" min="0" name="price" placeholder="Giá (₫)" value="{{ old('price', $editing->price) }}" required></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">{{ $editing->exists ? 'Lưu' : 'Thêm' }}</button></div>
    </div>
    <div class="row g-2 mt-1"><div class="col-md-3">
        <select class="form-select" name="category_id" aria-label="Danh mục">
            <option value="">Chưa phân loại</option>
            @foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $editing->category_id) == $category->id)>{{ $category->name }}</option>@endforeach
        </select>
    </div></div>
</form>
@foreach ($templates as $template)
    <div class="card p-3 mb-2 flex-row justify-content-between align-items-center gap-2">
        <span>{{ $template->name }} · {{ $template->priceLabel() }}</span>
        <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.templates.edit', $template) }}">Sửa</a>
            <form method="post" action="{{ route('admin.templates.destroy', $template) }}" onsubmit="return confirm('Xóa mẫu này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button></form>
        </div>
    </div>
@endforeach
@endsection
