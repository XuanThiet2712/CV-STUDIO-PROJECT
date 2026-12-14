@extends('admin.layout')

@section('panel')
@forelse ($messages as $item)
    <div class="card p-3 mb-2"><strong>{{ $item->name }} · {{ $item->email }}</strong><p class="mb-0 mt-2">{{ $item->message }}</p></div>
@empty
    <p>Chưa có lời nhắn.</p>
@endforelse
{{ $messages->links('pagination::bootstrap-5') }}
@endsection
