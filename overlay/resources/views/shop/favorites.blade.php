@extends('layouts.workspace')
@section('title', 'Mẫu yêu thích')

@section('workspace')
<h1 class="h3 fw-bold mb-4">Mẫu yêu thích</h1>
<div class="row g-4">
    @forelse ($templates as $template)
        @include('templates.card')
    @empty
        <p>Chưa có mẫu yêu thích. <a href="{{ route('templates.index') }}">Xem kho mẫu</a></p>
    @endforelse
</div>
@endsection
