@extends('layouts.app')
@section('title', 'Giới thiệu - CV Studio')
@section('description', 'CV Studio giúp sinh viên và người đi làm chọn mẫu, viết, xem trước và tải CV dạng PDF.')

@section('content')
<nav class="crumbs mb-3"><a href="{{ route('home') }}">Trang chủ</a> / Giới thiệu</nav>

<section class="pb-5">
    <h1 class="page-title" style="max-width: 18ch">CV Studio giúp bạn làm CV gọn, đẹp và đúng việc.</h1>
    <p class="lead text-secondary lead-wide mt-3 mb-0">Một bản CV tốt không cần nhiều màu mè. Nó cần rõ ràng, dễ đọc và cho nhà tuyển dụng thấy bạn làm được gì. CV Studio gom việc chọn mẫu, viết nội dung và xuất PDF vào một nơi.</p>
</section>

<section class="py-5">
    <h2 class="h4 fw-bold mb-4">Bạn làm được gì với CV Studio</h2>
    <div class="row g-4">
        @foreach ([
            ['Chọn mẫu', 'Nhiều kiểu trình bày: một cột, hai cột, thanh bên, tối giản, dòng thời gian... Lọc theo danh mục, kiểu và giá. Có mẫu miễn phí.'],
            ['Điền từng bước', 'Nhập thông tin cá nhân, kinh nghiệm, học vấn, kỹ năng, dự án và chứng chỉ theo từng bước, không bị ngợp.'],
            ['Xem trước trực tiếp', 'CV bên cạnh thay đổi ngay khi bạn gõ, nên bạn thấy trước kết quả trên giấy.'],
            ['Tùy chỉnh', 'Đổi màu chủ đạo, phông chữ, bố cục một hoặc hai cột, và thêm ảnh đại diện.'],
            ['Tải PDF', 'Xuất khổ A4 ngay trên trình duyệt để nộp hồ sơ hoặc gửi email.'],
            ['Trợ lý AI', 'Gợi ý viết mục tiêu nghề nghiệp, cải thiện nội dung, kiểm tra chính tả, so khớp CV với mô tả công việc.'],
        ] as $i => [$title, $text])
            <div class="col-md-6 col-lg-4"><div class="how">
                <span class="how-num">{{ $i + 1 }}</span>
                <h3 class="h5 fw-bold">{{ $title }}</h3>
                <p class="text-secondary mb-0">{{ $text }}</p>
            </div></div>
        @endforeach
    </div>
</section>

<section class="py-5">
    <h2 class="h4 fw-bold mb-4">Dành cho ai</h2>
    <div class="row g-4">
        @foreach ([
            ['Sinh viên', 'Chưa có nhiều kinh nghiệm? Dùng mẫu một cột để làm nổi bật học vấn, dự án và hoạt động.'],
            ['Người mới tốt nghiệp', 'Trình bày dự án, chứng chỉ và kỹ năng gọn trong một trang, kèm mục tiêu nghề nghiệp rõ ràng.'],
            ['Người đi làm', 'Cập nhật kinh nghiệm, chọn mẫu chuyên nghiệp hoặc mẫu gọn để chứa nhiều nội dung hơn.'],
        ] as [$title, $text])
            <div class="col-md-4"><div class="how"><h3 class="h5 fw-bold">{{ $title }}</h3><p class="text-secondary mb-0">{{ $text }}</p></div></div>
        @endforeach
    </div>
</section>

<section class="py-5">
    <h2 class="h4 fw-bold mb-4">Nguyên tắc của chúng tôi</h2>
    <div class="row g-4">
        @foreach ([
            ['Rõ ràng trước, đẹp sau', 'Mọi mẫu đều ưu tiên khả năng đọc: chữ đủ lớn, khoảng cách hợp lý, thông tin quan trọng nằm ở chỗ dễ thấy.'],
            ['Riêng tư', 'Khi dùng Trợ lý AI, họ tên, email, số điện thoại, địa chỉ và ảnh của bạn không được gửi đi. Xem chi tiết trong Chính sách bảo mật.'],
            ['Minh bạch về giá', 'Giá từng mẫu hiển thị rõ trước khi bạn thêm vào giỏ. Mẫu miễn phí dùng đầy đủ, không giới hạn.'],
        ] as [$title, $text])
            <div class="col-md-4"><div class="how"><h3 class="h5 fw-bold">{{ $title }}</h3><p class="text-secondary mb-0">{{ $text }}</p></div></div>
        @endforeach
    </div>
</section>

<section class="py-5">
    <h2 class="h4 fw-bold mb-4">Câu hỏi thường gặp</h2>
    <div class="faq">
        <details><summary>Có mẫu miễn phí không?</summary><p>Có. Các mẫu ghi "Miễn phí" dùng được ngay sau khi đăng nhập, không giới hạn số CV.</p></details>
        <details><summary>Tôi thanh toán mẫu trả phí như thế nào?</summary><p>Sau khi đặt hàng, bạn quét mã QR để chuyển khoản, nhớ ghi đúng mã đơn. Chúng tôi duyệt đơn sau khi nhận được tiền, mẫu sẽ xuất hiện trong tài khoản của bạn.</p></details>
        <details><summary>Làm sao để tải CV dạng PDF?</summary><p>Trong trang Tạo CV, bấm "Xuất PDF", ở hộp thoại in chọn "Lưu dưới dạng PDF". Nếu thấy ngày giờ hoặc đường dẫn ở mép giấy, hãy tắt tùy chọn "Đầu trang và chân trang".</p></details>
        <details><summary>Tôi có đổi mẫu cho CV đã viết được không?</summary><p>Được. Mở CV, chọn mẫu khác ở đầu form, nội dung bạn đã nhập được giữ nguyên.</p></details>
        <details><summary>Dữ liệu CV của tôi được dùng thế nào?</summary><p>CV được lưu trong tài khoản của bạn để bạn mở lại và chỉnh sửa. Khi dùng Trợ lý AI, nội dung CV (trừ thông tin liên hệ và ảnh) được gửi tới dịch vụ AI để xử lý. Chi tiết nằm trong <a href="{{ route('privacy') }}">Chính sách bảo mật</a>.</p></details>
        <details><summary>Tôi có thể tự thiết kế bố cục CV không?</summary><p>Được. Mục "Thiết kế của tôi" cho bạn một trang A4 trống hoặc một mẫu khởi đầu, trên đó bạn thêm chữ, hình, ảnh, kéo thả, đổi màu và phông chữ. Bạn tải được bản PDF, HTML và Word. Bản Word có thể lệch bố cục so với bản xem trên web, nên nếu cần đúng từng chi tiết hãy dùng PDF.</p></details>
        <details><summary>Tôi có thể bán thiết kế do mình vẽ không?</summary><p>Được, nếu bạn đã đăng ký làm người bán và thiết kế do chính bạn vẽ từ trang trắng. Thiết kế bắt đầu từ mẫu có sẵn, nhập từ CV của bạn hoặc đã mua thì chỉ dùng cho bản thân, không đăng bán được.</p></details>
        <details><summary>Tôi có thể bán CV của mình không?</summary><p>Được. Bạn đăng ký làm người bán ở mục "Gian hàng của tôi". Sau khi được duyệt, bạn đăng một CV đã làm, đặt giá, và nhận tiền mỗi khi có người mua. Họ tên, liên hệ và ảnh của bạn được loại bỏ khỏi bản bán.</p></details>
        <details><summary>Mua CV cộng đồng thì tôi nhận được gì?</summary><p>Một bản sao chỉnh sửa được trong tài khoản của bạn. Bạn điền thông tin cá nhân của mình và sửa nội dung cho phù hợp.</p></details>
        <details><summary>Kết quả của Trợ lý AI có chính xác không?</summary><p>Chỉ để tham khảo. AI có thể sai hoặc chưa phù hợp, bạn cần tự đọc lại và chỉnh trước khi nộp.</p></details>
    </div>
</section>

<section class="py-5">
    <div class="panel"><div class="panel-hero text-start">
        <h2 class="h4 fw-bold mb-2">Bắt đầu với một mẫu miễn phí</h2>
        <p class="opacity-75 mb-3">Có thắc mắc hoặc góp ý? Hãy nhắn cho chúng tôi.@if (config('legal.owner')) Đơn vị vận hành: {{ config('legal.owner') }}.@endif</p>
        <div class="d-flex flex-wrap gap-3">
            <a class="btn btn-light" href="{{ route('templates.index') }}">Xem các mẫu</a>
            <a class="btn btn-outline-light" href="{{ route('contact') }}">Liên hệ</a>
        </div>
    </div></div>
</section>
@endsection
