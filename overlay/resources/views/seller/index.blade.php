@extends('layouts.workspace')
@section('title', 'Gian hàng của tôi - CV Studio')

@section('workspace')
@php($statusText = ['pending' => ['Chờ duyệt', 'wait'], 'approved' => ['Đang bán', 'ok'], 'rejected' => ['Bị từ chối', 'bad'], 'unlisted' => ['Đã gỡ', '']])
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / Gian hàng của tôi</nav>
<h1 class="page-title mb-4">Gian hàng của tôi</h1>
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif

@if ($profile?->status === 'approved')
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="panel panel-body"><div class="small text-secondary">Thu nhập đã ghi nhận</div><div class="sum-total">{{ number_format($earnings, 0, ',', '.') }} ₫</div></div></div>
        <div class="col-md-4"><div class="panel panel-body"><div class="small text-secondary">CV đã đăng</div><div class="sum-total">{{ $listings->count() }}</div></div></div>
        <div class="col-md-4"><div class="panel panel-body"><div class="small text-secondary">Lượt bán</div><div class="sum-total">{{ $salesCount->sum() }}</div></div></div>
    </div>
    <p class="small text-secondary">Thu nhập là số tiền sau khi trừ {{ $commission }}% phí nền tảng. Việc chuyển tiền cho bạn do quản trị viên thực hiện thủ công vào tài khoản bạn đã đăng ký.</p>
    <div class="d-flex justify-content-between align-items-baseline mb-3">
        <h2 class="h5 fw-bold mb-0">CV của tôi trên cửa hàng</h2>
        <div class="d-flex gap-2"><a class="btn btn-outline-primary" href="{{ route('seller.designs.create') }}">Đăng thiết kế</a><a class="btn btn-primary" href="{{ route('seller.listings.create') }}">Đăng CV mới</a></div>
    </div>
    @forelse ($listings as $listing)
        <div class="card py-3 flex-row justify-content-between align-items-center gap-3">
            <div>
                <a class="fw-semibold text-dark" href="{{ route('community.show', $listing) }}">{{ $listing->title }}</a>@if ($listing->kind === 'design') <span class="chip">Thiết kế tự do</span>@endif
                <div class="small text-secondary">{{ $listing->priceLabel() }} · {{ $salesCount[$listing->id] ?? 0 }} lượt bán @if ($listing->review_note) · Lý do từ chối: {{ $listing->review_note }}@endif</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="chip {{ $statusText[$listing->status][1] ?? '' }}">{{ $statusText[$listing->status][0] ?? $listing->status }}</span>
                @if (in_array($listing->status, ['pending', 'approved'], true))
                    <form method="post" action="{{ route('seller.listings.destroy', $listing) }}" onsubmit="return confirm('Gỡ CV này khỏi cửa hàng?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Gỡ</button></form>
                @endif
            </div>
        </div>
    @empty
        <p class="text-secondary">Bạn chưa đăng CV nào.</p>
    @endforelse
@elseif ($profile?->status === 'pending')
    <div class="alert alert-info">Đăng ký của bạn đang chờ xem xét. Chúng tôi sẽ duyệt sớm nhất có thể, bạn xem lại trang này sau.</div>
@else
    <div class="row g-5">
        <div class="col-lg-6">
            <p class="lead text-secondary">Có một bản CV tốt? Chia sẻ để người khác tham khảo và nhận tiền mỗi khi có người mua.</p>
            <ul class="tick-list">
                <li>Đăng CV đã làm trong CV Studio, đặt giá từ 10.000 ₫</li>
                <li>Họ tên, email, điện thoại, địa chỉ và ảnh của bạn được tự động loại bỏ</li>
                <li>Mỗi CV được quản trị viên xem trước khi công khai</li>
                <li>Bạn nhận {{ 100 - $commission }}% giá bán, nền tảng giữ {{ $commission }}%</li>
                <li>Tiền được chuyển thủ công vào tài khoản bạn đăng ký</li>
            </ul>
            <p class="small text-secondary">Bạn chịu trách nhiệm về nội dung mình đăng. Chỉ đăng nội dung của chính bạn và bỏ các thông tin nhạy cảm như số CCCD hay địa chỉ nhà.</p>
        </div>
        <div class="col-lg-6">
            @if ($profile?->status === 'rejected')<div class="alert alert-warning">Đăng ký trước của bạn chưa được duyệt. Bạn có thể bổ sung và gửi lại.</div>@endif
            @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            <form method="post" action="{{ route('seller.apply') }}" class="panel panel-body">
                @csrf
                <label class="form-label">Bạn làm trong lĩnh vực nào, CV bạn định đăng có gì nổi bật?</label>
                <textarea class="form-control mb-3" name="pitch" rows="4" maxlength="600" required>{{ old('pitch') }}</textarea>
                <label class="form-label">Thông tin nhận tiền (ngân hàng, số tài khoản, tên chủ tài khoản)</label>
                <textarea class="form-control mb-1" name="payout_info" rows="2" maxlength="300" required>{{ old('payout_info') }}</textarea>
                <p class="small text-secondary">Thông tin này được lưu mã hóa và chỉ quản trị viên xem được khi chuyển tiền.</p>
                <label class="mb-3 small"><input type="checkbox" name="terms" value="1" required> Tôi đồng ý với các điều kiện dành cho người bán trong <a href="{{ route('terms') }}" target="_blank">Điều khoản</a></label>
                <button class="btn btn-primary w-100">Gửi đăng ký</button>
            </form>
        </div>
    </div>
@endif
@endsection
