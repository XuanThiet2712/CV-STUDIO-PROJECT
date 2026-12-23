@extends('admin.layout')

@section('panel')
<div class="panel mb-4">
    <div class="panel-title">Đăng ký người bán chờ duyệt ({{ $applications->count() }})</div>
    @forelse ($applications as $profile)
        <div class="line-item">
            <div class="flex-grow-1"><strong>{{ $profile->user->name }}</strong> · {{ $profile->user->email }}
                <div class="small text-secondary" style="white-space: pre-line">{{ $profile->pitch }}</div>
                <div class="small">Nhận tiền: {{ $profile->payout_info }}</div></div>
            <form method="post" action="{{ route('admin.community.sellers.decide', ['profile' => $profile, 'decision' => 'approved']) }}">@csrf @method('PUT')<button class="btn btn-sm btn-primary">Duyệt</button></form>
            <form method="post" action="{{ route('admin.community.sellers.decide', ['profile' => $profile, 'decision' => 'rejected']) }}">@csrf @method('PUT')<button class="btn btn-sm btn-outline-danger">Từ chối</button></form>
        </div>
    @empty
        <div class="panel-body text-secondary">Không có đăng ký nào.</div>
    @endforelse
</div>

<div class="panel mb-4">
    <div class="panel-title">CV chờ duyệt ({{ $listings->count() }})</div>
    @forelse ($listings as $listing)
        <div class="line-item d-block">
            <div class="d-flex justify-content-between gap-3">
                <div><strong>{{ $listing->title }}</strong> · {{ $listing->priceLabel() }} · {{ $listing->user->name }}
                    <div class="small text-secondary" style="white-space: pre-line">{{ $listing->description }}</div></div>
            </div>
            @if ($listing->kind === 'design' && $listing->design_doc)<div class="design-view my-2" data-doc="{{ json_encode($listing->design_doc) }}"></div><p class="small text-secondary">Thiết kế tự vẽ từ trang trắng, không trùng nội dung mẫu có sẵn (đã kiểm tra khi gửi duyệt).</p>@endif
            @if ($listing->kind !== 'design')<details class="my-2"><summary class="small">Xem toàn bộ nội dung trước khi duyệt</summary>
                @foreach ($listing->data as $key => $value)
                    <div class="small mt-2"><strong>{{ \App\Models\CvListing::SECTIONS[$key] ?? 'Vị trí' }}</strong><div style="white-space: pre-line">{{ $value }}</div></div>
                @endforeach
            </details>@endif
            <div class="d-flex flex-wrap gap-2">
                <form method="post" action="{{ route('admin.community.listings.decide', ['listing' => $listing, 'decision' => 'approved']) }}">@csrf @method('PUT')<button class="btn btn-sm btn-primary">Duyệt</button></form>
                <form class="d-flex gap-2" method="post" action="{{ route('admin.community.listings.decide', ['listing' => $listing, 'decision' => 'rejected']) }}">@csrf @method('PUT')
                    <input class="form-control form-control-sm" name="note" maxlength="300" placeholder="Lý do từ chối">
                    <button class="btn btn-sm btn-outline-danger text-nowrap">Từ chối</button></form>
            </div>
        </div>
    @empty
        <div class="panel-body text-secondary">Không có CV nào chờ duyệt.</div>
    @endforelse
</div>

<div class="panel mb-4">
    <div class="panel-title">Đơn CV cộng đồng chờ duyệt ({{ $orders->count() }})</div>
    @forelse ($orders as $order)
        <div class="line-item">
            <div class="flex-grow-1"><strong>{{ $order->transferCode() }}</strong> · {{ $order->user->email }}
                <div class="small text-secondary">{{ $order->listing->title }}</div></div>
            <strong>{{ number_format($order->price, 0, ',', '.') }} ₫</strong>
            <form method="post" action="{{ route('admin.community.orders.approve', $order) }}" onsubmit="return confirm('Bạn đã nhận được tiền cho đơn {{ $order->transferCode() }}?')">@csrf @method('PUT')<button class="btn btn-sm btn-primary">Duyệt</button></form>
        </div>
    @empty
        <div class="panel-body text-secondary">Không có đơn nào chờ.</div>
    @endforelse
</div>

<div class="panel">
    <div class="panel-title">Người bán đang hoạt động</div>
    @forelse ($sellers as $profile)
        <div class="line-item">
            <div class="flex-grow-1"><strong>{{ $profile->user->name }}</strong> · {{ $profile->user->email }}
                <div class="small">Nhận tiền: {{ $profile->payout_info }}</div></div>
            <div class="text-end"><div class="small text-secondary">Đã ghi nhận</div><strong>{{ number_format($earned[$profile->user_id] ?? 0, 0, ',', '.') }} ₫</strong></div>
        </div>
    @empty
        <div class="panel-body text-secondary">Chưa có người bán.</div>
    @endforelse
</div>
<p class="small text-secondary mt-3">Số "đã ghi nhận" là tổng tiền người bán được nhận. Web chưa theo dõi các lần chuyển tiền cho người bán, bạn tự ghi lại các khoản đã chi.</p>
@if ($listings->contains('kind', 'design'))
<script src="{{ asset('js/designer-core.js') }}?v=2"></script>
<script>document.querySelectorAll('.design-view').forEach(b => DesignerCore.renderInto(b, DesignerCore.normalize(JSON.parse(b.dataset.doc)), 420));</script>
@endif
@endsection
