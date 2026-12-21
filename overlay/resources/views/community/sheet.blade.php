@php
    $data = $listing->data ?? [];
    $shown = false;
@endphp
<div class="sheet-wrap"><div class="sheet {{ $listing->style }}" style="--accent: {{ $listing->color }}" aria-hidden="true">
    <header><b>{{ $data['job'] ?? 'CV mẫu' }}</b>Họ tên và liên hệ được ẩn<small>Mua để nhận bản đầy đủ</small></header>
    @foreach (\App\Models\CvListing::SECTIONS as $key => $title)
        @continue(empty($data[$key]))
        <h4>{{ $title }}</h4>
        @if (! $shown)
            @php($shown = true)
            <p style="white-space: pre-line">{{ \Illuminate\Support\Str::limit($data[$key], 220) }}</p>
        @else
            <p class="locked"><i></i><i></i></p>
        @endif
    @endforeach
</div></div>
