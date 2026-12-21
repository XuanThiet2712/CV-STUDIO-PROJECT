@if ($selected)
    <div class="panel {{ ($detail ?? false) ? '' : 'sticky-panel' }}">
        <div class="panel-head"><span>{{ ($detail ?? false) ? 'Mua mẫu này' : 'Mẫu đang chọn' }}</span><span>{{ $selected->styleLabel() }}</span></div>
        <div class="panel-body">
            <div class="d-flex gap-3 mb-3">
                <button type="button" class="thumb thumb-btn" data-bs-toggle="modal" data-bs-target="#sheetModal" aria-label="Phóng to mẫu {{ $selected->name }}">@include('templates.sheet', ['style' => $selected->style])<span class="thumb-zoom" aria-hidden="true">Phóng to</span></button>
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
    <div class="modal fade" id="sheetModal" tabindex="-1" aria-labelledby="sheetModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 600px">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0"><h2 class="h5 fw-bold mb-0" id="sheetModalTitle">{{ $selected->name }} · {{ $selected->styleLabel() }}</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button></div>
                <div class="modal-body">@include('templates.sheet', ['style' => $selected->style])<p class="small text-secondary mt-3 mb-0">Họ tên, ảnh và nội dung trong hình chỉ là ví dụ minh họa.</p></div>
            </div>
        </div>
    </div>
@endif
