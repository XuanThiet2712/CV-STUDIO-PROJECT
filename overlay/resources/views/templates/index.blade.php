@extends('layouts.app')
@section('title', 'Mẫu CV - CV Studio')

@section('content')
<h1 class="h3 fw-bold mb-4">Mẫu CV</h1>
<form class="row g-2 mb-4">
    <div class="col-md-6"><input class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm theo tên"></div>
    <div class="col-md-3">
        <select class="form-select" name="type">
            <option value="">Tất cả</option>
            <option value="free" @selected(($filters['type'] ?? '') === 'free')>Free</option>
            <option value="premium" @selected(($filters['type'] ?? '') === 'premium')>Premium</option>
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-primary w-100">Lọc</button></div>
</form>
<div class="row g-4">
    @forelse ($templates as $template)
        @include('templates.card')
    @empty
        <p>Không tìm thấy mẫu phù hợp.</p>
    @endforelse
</div>
@endsection
