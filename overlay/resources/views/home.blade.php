@extends('layouts.app')

@section('content')
<section class="row align-items-center g-5 py-4">
    <div class="col-lg-7">
        <h1 class="display-4 fw-bolder">CV chuyên nghiệp cho <span class="text-primary">bước tiếp theo</span></h1>
        <p class="lead text-secondary my-4">Khám phá mẫu CV rõ ràng, hiện đại dành cho sinh viên và người đi làm.</p>
        <a class="btn btn-primary btn-lg me-2" href="{{ route('cvs.create') }}">Tạo CV miễn phí</a>
        <a class="btn btn-outline-primary btn-lg me-2" href="{{ route('templates.index') }}">Xem mẫu CV</a>
    </div>
    <div class="col-lg-5"><div class="preview rounded-4 hero"><div class="paper"><b></b><i></i><i></i><i></i><b></b><i></i><i></i><b></b><i></i></div></div></div>
</section>
<section class="pt-5">
    <h2 class="h4 fw-bold mb-4">Mẫu CV gợi ý</h2>
    <div class="row g-4">@foreach ($templates as $template) @include('templates.card') @endforeach</div>
</section>
@endsection
