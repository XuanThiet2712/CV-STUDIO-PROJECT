@php($sum = $templates->sum('price'))
<div class="panel sticky-panel">
    <div class="panel-head"><span>Tổng chi phí</span><span>{{ $templates->count() }} mẫu</span></div>
    <div class="panel-body">
        <div class="sum-row"><span class="text-secondary">Tạm tính</span><span>{{ number_format($sum, 0, ',', '.') }} ₫</span></div>
        <div class="sum-row"><span class="text-secondary">Phí</span><span class="text-success">Không có</span></div>
        <hr>
        <div class="d-flex justify-content-between align-items-end mb-1"><span class="fw-semibold">Tổng thanh toán</span><span class="sum-total">{{ number_format($sum, 0, ',', '.') }} ₫</span></div>
        <p class="small text-secondary">Mẫu CV là sản phẩm số, không có phí giao hàng.</p>
        @if ($action === 'cart')
            <a class="btn btn-primary w-100" href="{{ route('checkout') }}">Tiếp tục thanh toán</a>
            <a class="d-block text-center mt-3 text-link" href="{{ route('templates.index') }}">Tiếp tục xem mẫu</a>
        @else
            <form method="post" action="{{ route('orders.store') }}">@csrf
                <button class="btn btn-primary w-100">{{ $sum > 0 ? 'Đặt hàng '.number_format($sum, 0, ',', '.').' ₫' : 'Nhận mẫu miễn phí' }}</button>
            </form>
            <a class="d-block text-center mt-3 text-link" href="{{ route('cart.index') }}">Quay lại giỏ hàng</a>
        @endif
    </div>
</div>
