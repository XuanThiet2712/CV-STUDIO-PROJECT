@extends('layouts.app')

@section('content')
<section class="row align-items-center g-5 pb-5">
    <div class="col-lg-6">
        <h1 class="hero-title">Chọn mẫu, điền thông tin, tải CV dạng PDF.</h1>
        <p class="lead text-secondary my-4">Dành cho sinh viên và người đi làm. Bạn xem CV thay đổi ngay khi gõ, mẫu cơ bản miễn phí.</p>
        <div class="d-flex flex-wrap align-items-center gap-4">
            <a class="btn btn-primary btn-lg" href="{{ route('cvs.create') }}">Tạo CV miễn phí</a>
            <a class="text-link" href="{{ route('templates.index') }}">Xem các mẫu</a>
        </div>
    </div>
    <div class="col-lg-6"><div class="sheet-stack">
        @include('templates.sheet', ['style' => 'classic'])
        @include('templates.sheet', ['style' => 'modern'])
    </div></div>
</section>
<section class="pt-5">
    <div class="d-flex justify-content-between align-items-baseline mb-4">
        <h2 class="h4 fw-bold mb-0">Mẫu CV mới nhất</h2>
        <a class="text-link" href="{{ route('templates.index') }}">Tất cả mẫu</a>
    </div>
    <div class="row g-4 g-lg-5">@foreach ($templates as $template) @include('templates.card') @endforeach</div>
</section>
@endsection
