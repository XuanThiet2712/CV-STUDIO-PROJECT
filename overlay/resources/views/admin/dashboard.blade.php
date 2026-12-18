@extends('admin.layout')

@section('panel')
<div class="row g-3 mb-4">
    @foreach ($stats as $label => $value)
        <div class="col-6 col-xl-3"><div class="panel panel-body"><div class="small text-secondary">{{ $label }}</div><div class="sum-total">{{ $value }}</div></div></div>
    @endforeach
</div>

<div class="panel">
    <div class="panel-title d-flex justify-content-between align-items-baseline">
        <span>Đơn chờ duyệt</span>
        <a class="text-link fw-normal small" href="{{ route('admin.orders') }}">Tất cả đơn hàng</a>
    </div>
    @forelse ($pending as $order)
        <div class="line-item">
            <div class="flex-grow-1">
                <strong>{{ $order->transferCode() }}</strong> · {{ $emails[$order->user_id] ?? '' }}
                <div class="small text-secondary">{{ $order->items->pluck('name')->join(', ') }} · {{ $order->created_at->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</div>
            </div>
            <strong>{{ number_format($order->total, 0, ',', '.') }} ₫</strong>
            <form method="post" action="{{ route('admin.orders.approve', $order) }}" onsubmit="return confirm('Bạn đã nhận được tiền cho đơn {{ $order->transferCode() }}?')">@csrf @method('PUT')<button class="btn btn-sm btn-primary">Duyệt</button></form>
        </div>
    @empty
        <div class="panel-body text-secondary">Không có đơn nào đang chờ.</div>
    @endforelse
</div>
<p class="small text-secondary mt-3">Chỉ duyệt đơn sau khi đã thấy tiền về tài khoản, với đúng mã đơn trong nội dung chuyển khoản.</p>
@endsection
