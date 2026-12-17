@extends('admin.layout')

@section('panel')
<div class="table-responsive"><table class="table bg-white align-middle">
    <tr><th>Đơn</th><th>Khách</th><th>Mẫu</th><th>Tổng</th><th>Trạng thái</th></tr>
    @foreach ($orders as $order)
        <tr><td>#{{ $order->id }}<div class="small text-secondary">{{ $order->transferCode() }}</div></td><td>{{ $emails[$order->user_id] ?? '' }}</td><td>{{ $order->items->pluck('name')->join(', ') }}</td><td>{{ number_format($order->total, 0, ',', '.') }} ₫</td>
        <td>@if ($order->status === 'pending')
            <form method="post" action="{{ route('admin.orders.approve', $order) }}" onsubmit="return confirm('Bạn đã nhận được tiền cho đơn này?')">@csrf @method('PUT')<button class="btn btn-sm btn-primary">Duyệt</button></form>
        @else Đã thanh toán @endif</td></tr>
    @endforeach
</table></div>
{{ $orders->links('pagination::bootstrap-5') }}
@endsection
