@extends('admin.layout')

@section('panel')
<div class="row g-3">
    @foreach ($stats as $label => $value)
        <div class="col-6 col-lg-3"><div class="card p-3"><span class="text-secondary">{{ $label }}</span><strong class="fs-3">{{ $value }}</strong></div></div>
    @endforeach
</div>
@endsection
