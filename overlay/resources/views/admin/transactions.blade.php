@extends('admin.layout')

@section('panel')
@unless (config('payment.webhook_key'))
    <div class="alert alert-warning">Chưa bật tự xác nhận. Thêm SEPAY_WEBHOOK_KEY vào .env để nhận thông báo giao dịch.</div>
@endunless
<div class="table-responsive"><table class="table bg-white align-middle">
    <tr><th>Thời gian</th><th>Số tiền</th><th>Nội dung chuyển khoản</th><th>Đơn</th><th>Kết quả</th></tr>
    @forelse ($transactions as $tx)
        <tr>
            <td>{{ $tx->created_at->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</td>
            <td>{{ number_format($tx->amount, 0, ',', '.') }} ₫</td>
            <td>{{ $tx->content }}</td>
            <td>{{ $tx->order_id ? 'CVS'.$tx->order_id : '' }}</td>
            <td>{{ ['matched' => 'Đã duyệt đơn', 'mismatch' => 'Cần kiểm tra (thiếu tiền hoặc đơn đã xử lý)', 'unmatched' => 'Không khớp đơn nào'][$tx->status] ?? $tx->status }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-secondary">Chưa có giao dịch.</td></tr>
    @endforelse
</table></div>
{{ $transactions->links('pagination::bootstrap-5') }}
@endsection
