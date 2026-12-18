@extends('admin.layout')

@section('panel')
<form method="post" action="{{ $editing->exists ? route('admin.plans.update', $editing) : route('admin.plans.store') }}" class="card p-3 mb-4">
    @csrf
    @if ($editing->exists) @method('PUT') @endif
    <div class="row g-2">
        <div class="col-md-5"><input class="form-control" name="name" placeholder="Tên gói" value="{{ old('name', $editing->name) }}" required></div>
        <div class="col-md-4"><input class="form-control" type="number" min="0" name="price" placeholder="Giá (₫)" value="{{ old('price', $editing->price) }}" required></div>
        <div class="col-md-3"><button class="btn btn-primary w-100">{{ $editing->exists ? 'Lưu' : 'Thêm' }}</button></div>
        <div class="col-12"><textarea class="form-control" name="features" rows="4" placeholder="Mỗi dòng là một quyền lợi" required>{{ old('features', implode("\n", $editing->features ?? [])) }}</textarea></div>
    </div>
</form>
@foreach ($plans as $plan)
    <div class="card p-3 mb-2 flex-row justify-content-between align-items-center gap-2">
        <span>{{ $plan->name }} · {{ number_format($plan->price, 0, ',', '.') }} ₫ · {{ count($plan->features) }} quyền lợi</span>
        <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.plans.edit', $plan) }}">Sửa</a>
            <form method="post" action="{{ route('admin.plans.destroy', $plan) }}" onsubmit="return confirm('Xóa gói này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button></form>
        </div>
    </div>
@endforeach
@endsection
