@if ($selected)
    <div class="panel {{ ($detail ?? false) ? '' : 'sticky-panel' }}">
        <div class="panel-head"><span>{{ ($detail ?? false) ? 'Mua mẫu này' : 'Mẫu đang chọn' }}</span><span>{{ $selected->styleLabel() }}</span></div>
        <div class="panel-body">
            <div class="d-flex gap-3 mb-3">
                <div class="thumb">@include('templates.sheet', ['style' => $selected->style])</div>
                <div>
                    <h2 class="h4 fw-bold mb-1">{{ $selected->name }}</h2>
                    <div class="small text-secondary">{{ $selected->category?->name ?? 'Chưa phân loại' }}</div>
                    @if ($ratingCount)<div class="small mt-1"><span class="text-warning">★</span> {{ number_format($ratingAvg, 1) }} ({{ $ratingCount }} đánh giá)</div>@endif
                </div>
            </div>
            <p class="text-secondary">{{ $selected->description }}</p>
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary">Giá</span><span class="sum-total">{{ $selected->priceLabel() }}</span>
            </div>
            @guest
                <a class="btn btn-primary w-100" href="{{ route('login') }}">Đăng nhập để dùng mẫu này</a>
            @else
                @if ($canUse)
                    <a class="btn btn-primary w-100" href="{{ route('cvs.create', ['template' => $selected->id]) }}">Dùng mẫu này</a>
                @elseif ($status === 'pending')
                    <a class="btn btn-outline-primary w-100" href="{{ route('orders.index') }}">Đơn đang chờ xác nhận thanh toán</a>
                @elseif ($inCart)
                    <a class="btn btn-outline-primary w-100" href="{{ route('cart.index') }}">Đã trong giỏ, xem giỏ hàng</a>
                @else
                    <form method="post" action="{{ route('cart.add', $selected) }}">@csrf<button class="btn btn-primary w-100">Thêm vào giỏ</button></form>
                @endif
            @endguest
            @unless ($detail ?? false)
                <a class="d-block text-center mt-3 text-link" href="{{ route('templates.show', $selected) }}">Xem chi tiết và đánh giá</a>
            @endunless
        </div>
    </div>
@endif
