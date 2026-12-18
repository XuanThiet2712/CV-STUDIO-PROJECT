@extends('admin.layout')

@section('panel')
@forelse ($reviews as $review)
    <div class="card p-3 mb-2 flex-row justify-content-between gap-3">
        <div>
            <strong>{{ $review->template->name }}</strong> · {{ str_repeat('★', $review->rating) }} · {{ $review->user->name }}
            <p class="mb-0 mt-1">{{ $review->comment }}</p>
        </div>
        <form method="post" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Xóa đánh giá này?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button></form>
    </div>
@empty
    <p>Chưa có đánh giá.</p>
@endforelse
{{ $reviews->links('pagination::bootstrap-5') }}
@endsection
