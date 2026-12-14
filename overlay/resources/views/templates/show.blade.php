@extends('layouts.app')
@section('title', $template->name.' - CV Studio')

@section('content')
<div class="row g-5">
    <div class="col-md-5"><div class="preview rounded-4 hero"><div class="paper"><b></b><i></i><i></i><i></i><b></b><i></i><i></i><b></b><i></i></div></div></div>
    <div class="col-md-7">
        <h1 class="fw-bold">{{ $template->name }}</h1>
        <p class="lead text-secondary">{{ $template->description }}</p>
        <p class="h3 text-primary mb-4">{{ $template->priceLabel() }}</p>
        <a class="btn btn-outline-primary" href="{{ route('templates.index') }}">← Quay lại danh sách</a>
    </div>
</div>
@endsection
