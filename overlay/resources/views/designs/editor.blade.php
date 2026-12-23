@extends('layouts.app')
@section('title', 'Trình thiết kế CV - CV Studio')
@section('wide', 'yes')

@section('content')
<style media="print">
    @page { size: A4; margin: 0; }
    body:has(#page) * { visibility: hidden !important; }
    body:has(#page) #page, body:has(#page) #page * { visibility: visible !important; }
    body:has(#page) #page { position: fixed !important; left: 0; top: 0; transform: none !important; box-shadow: none !important; }
    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
</style>

<div class="ribbon">
    <div class="qat">
        <a class="qbtn" href="{{ route('designs.index') }}" title="Quay lại danh sách thiết kế" aria-label="Quay lại danh sách thiết kế"><i class="bi bi-arrow-left" aria-hidden="true"></i></a>
        <button type="button" id="saveBtn" class="qbtn" title="Lưu (Ctrl+S)" aria-label="Lưu"><i class="bi bi-floppy" aria-hidden="true"></i></button>
        <button type="button" id="undoBtn" class="qbtn" title="Hoàn tác (Ctrl+Z)" aria-label="Hoàn tác"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i></button>
        <button type="button" id="redoBtn" class="qbtn" title="Làm lại (Ctrl+Y)" aria-label="Làm lại"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></button>
        <input id="title" class="form-control form-control-sm" value="{{ $design->title }}" maxlength="100" aria-label="Tên thiết kế">
        <span id="originBadge" class="chip" title="Chỉ thiết kế tự vẽ từ trang trắng mới đăng bán được"></span>
        <span id="status" class="small text-secondary" role="status"></span>
        <div class="ms-auto d-flex align-items-center gap-2">
            <select id="preset" class="form-select form-select-sm w-auto" aria-label="Nạp mẫu có sẵn">
                <option value="">Nạp mẫu có sẵn...</option>
                <option value="blank">Trang trắng</option>
                <option value="dark">Cột tối và ảnh tròn</option>
                <option value="pop">Nhiều màu, khối hình</option>
                <option value="mono">Đen trắng hai cột</option>
            </select>
            <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-download" aria-hidden="true"></i> Tải về</button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#" id="dlPdf"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> PDF (in rồi chọn Lưu dưới dạng PDF)</a></li>
                    <li><a class="dropdown-item" href="#" id="dlHtml"><i class="bi bi-filetype-html" aria-hidden="true"></i> HTML (.html)</a></li>
                    <li><a class="dropdown-item" href="#" id="dlWord"><i class="bi bi-file-earmark-word" aria-hidden="true"></i> Word (.doc, bố cục có thể lệch)</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="rtabs" role="tablist"><button type="button" class="rtab on" data-tab="home" role="tab">Trang đầu</button><button type="button" class="rtab" data-tab="insert" role="tab">Chèn</button><button type="button" class="rtab" data-tab="arrange" role="tab">Sắp xếp</button><button type="button" class="rtab" data-tab="view" role="tab">Xem</button><button type="button" class="rtab" data-tab="ai" role="tab"><i class="bi bi-stars" aria-hidden="true"></i> Trợ lý AI</button></div>
    <div class="rbody"><div class="rpanel" data-panel="home" role="tabpanel"><div class="rg"><div class="rg-items"><div class="rrow"><select id="rbFont" class="form-select form-select-sm" data-needs="text" aria-label="Phông chữ"><option>Inter</option><option>Arial</option><option>Georgia</option><option>Times New Roman</option><option>Courier New</option><option>Trebuchet MS</option></select><input id="rbSize" type="number" min="6" max="600" class="form-control form-control-sm" data-needs="text" aria-label="Cỡ chữ" title="Cỡ chữ"></div><div class="rrow"><button type="button" class="rsm" title="In đậm" aria-label="In đậm" data-cmd="bold" data-state="bold" data-needs="text"><i class="bi bi-type-bold" aria-hidden="true"></i></button><button type="button" class="rsm" title="Nghiêng" aria-label="Nghiêng" data-cmd="italic" data-state="italic" data-needs="text"><i class="bi bi-type-italic" aria-hidden="true"></i></button><button type="button" class="rsm" title="IN HOA" aria-label="IN HOA" data-cmd="upper" data-state="upper" data-needs="text"><i class="bi bi-fonts" aria-hidden="true"></i></button><label class="rcolor" title="Màu chữ"><i class="bi bi-palette" aria-hidden="true"></i><input id="rbColor" type="color" data-needs="text" aria-label="Màu chữ"></label></div></div><div class="rg-label">Phông chữ</div></div><div class="rg"><div class="rg-items"><div class="rrow"><button type="button" class="rsm" title="Căn trái" aria-label="Căn trái" data-cmd="align-left" data-state="align-left" data-needs="text"><i class="bi bi-text-left" aria-hidden="true"></i></button><button type="button" class="rsm" title="Căn giữa" aria-label="Căn giữa" data-cmd="align-center" data-state="align-center" data-needs="text"><i class="bi bi-text-center" aria-hidden="true"></i></button><button type="button" class="rsm" title="Căn phải" aria-label="Căn phải" data-cmd="align-right" data-state="align-right" data-needs="text"><i class="bi bi-text-right" aria-hidden="true"></i></button></div></div><div class="rg-label">Căn lề</div></div><div class="rg"><div class="rg-items"><div class="rrow"><label class="rcolor" title="Màu nền"><i class="bi bi-paint-bucket" aria-hidden="true"></i><input id="rbFill" type="color" data-needs="any" aria-label="Màu nền"></label><button type="button" class="rsm" title="Bỏ màu nền" aria-label="Bỏ màu nền" data-cmd="fillnone" data-needs="any"><i class="bi bi-slash-circle" aria-hidden="true"></i></button><label class="rcolor" title="Màu viền"><i class="bi bi-border-outer" aria-hidden="true"></i><input id="rbStroke" type="color" data-needs="any" aria-label="Màu viền"></label><button type="button" class="rsm" title="Bo tròn góc" aria-label="Bo tròn góc" data-cmd="round" data-state="round" data-needs="any"><i class="bi bi-app" aria-hidden="true"></i></button></div><div class="rrow"><i class="bi bi-circle-half" aria-hidden="true"></i><input id="rbOpacity" type="range" min="0" max="1" step="0.05" class="form-range" data-needs="any" aria-label="Độ trong" title="Độ trong"></div></div><div class="rg-label">Màu và viền</div></div></div><div class="rpanel" data-panel="insert" role="tabpanel" hidden><div class="rg"><div class="rg-items"><button type="button" class="rbtn" data-add="text"><i class="bi bi-type" aria-hidden="true"></i><span>Chữ</span></button><button type="button" class="rbtn" data-add="rect"><i class="bi bi-square" aria-hidden="true"></i><span>Chữ nhật</span></button><button type="button" class="rbtn" data-add="ellipse"><i class="bi bi-circle" aria-hidden="true"></i><span>Hình tròn</span></button><button type="button" class="rbtn" data-add="line"><i class="bi bi-dash-lg" aria-hidden="true"></i><span>Đường kẻ</span></button></div><div class="rg-label">Chữ và hình</div></div><div class="rg"><div class="rg-items"><button type="button" class="rbtn" id="addImage"><i class="bi bi-image" aria-hidden="true"></i><span>Tải ảnh</span></button><button type="button" class="rbtn" id="addAvatar"><i class="bi bi-person-bounding-box" aria-hidden="true"></i><span>Ảnh mẫu</span></button></div><div class="rg-label">Hình ảnh</div></div></div><div class="rpanel" data-panel="arrange" role="tabpanel" hidden><div class="rg"><div class="rg-items"><button type="button" class="rbtn" data-act="front" data-needs="any"><i class="bi bi-front" aria-hidden="true"></i><span>Lên trên cùng</span></button><button type="button" class="rbtn" data-act="up" data-needs="any"><i class="bi bi-layer-forward" aria-hidden="true"></i><span>Lên một lớp</span></button><button type="button" class="rbtn" data-act="down" data-needs="any"><i class="bi bi-layer-backward" aria-hidden="true"></i><span>Xuống một lớp</span></button><button type="button" class="rbtn" data-act="back" data-needs="any"><i class="bi bi-back" aria-hidden="true"></i><span>Xuống dưới cùng</span></button></div><div class="rg-label">Thứ tự lớp</div></div><div class="rg"><div class="rg-items"><div class="rrow"><button type="button" class="rsm" title="Sát trái trang" aria-label="Sát trái trang" data-act="pg-left" data-needs="any"><i class="bi bi-align-start" aria-hidden="true"></i></button><button type="button" class="rsm" title="Giữa trang theo chiều ngang" aria-label="Giữa trang theo chiều ngang" data-act="pg-hcenter" data-needs="any"><i class="bi bi-align-center" aria-hidden="true"></i></button><button type="button" class="rsm" title="Sát phải trang" aria-label="Sát phải trang" data-act="pg-right" data-needs="any"><i class="bi bi-align-end" aria-hidden="true"></i></button></div><div class="rrow"><button type="button" class="rsm" title="Sát trên trang" aria-label="Sát trên trang" data-act="pg-top" data-needs="any"><i class="bi bi-align-top" aria-hidden="true"></i></button><button type="button" class="rsm" title="Giữa trang theo chiều dọc" aria-label="Giữa trang theo chiều dọc" data-act="pg-vcenter" data-needs="any"><i class="bi bi-align-middle" aria-hidden="true"></i></button><button type="button" class="rsm" title="Sát dưới trang" aria-label="Sát dưới trang" data-act="pg-bottom" data-needs="any"><i class="bi bi-align-bottom" aria-hidden="true"></i></button></div></div><div class="rg-label">Căn theo trang</div></div><div class="rg"><div class="rg-items"><button type="button" class="rbtn" data-act="dup" data-needs="any"><i class="bi bi-copy" aria-hidden="true"></i><span>Nhân bản</span></button><button type="button" class="rbtn" data-act="replace" data-needs="image"><i class="bi bi-arrow-repeat" aria-hidden="true"></i><span>Đổi ảnh</span></button><button type="button" class="rbtn" data-act="del" data-needs="any"><i class="bi bi-trash" aria-hidden="true"></i><span>Xóa</span></button></div><div class="rg-label">Phần tử</div></div></div><div class="rpanel" data-panel="view" role="tabpanel" hidden><div class="rg"><div class="rg-items"><button type="button" class="rbtn" id="zoomOut"><i class="bi bi-zoom-out" aria-hidden="true"></i><span>Thu nhỏ</span></button><button type="button" class="rbtn" id="zoomFit"><i class="bi bi-arrows-fullscreen" aria-hidden="true"></i><span id="zoomLabel">100%</span></button><button type="button" class="rbtn" id="zoomIn"><i class="bi bi-zoom-in" aria-hidden="true"></i><span>Phóng to</span></button></div><div class="rg-label">Thu phóng</div></div><div class="rg"><div class="rg-items"><button type="button" class="rbtn" data-cmd="grid"><i class="bi bi-grid-3x3" aria-hidden="true"></i><span>Hiện lưới</span></button><button type="button" class="rbtn" data-cmd="snap"><i class="bi bi-magnet" aria-hidden="true"></i><span>Bắt dính lưới</span></button></div><div class="rg-label">Hiển thị</div></div></div><div class="rpanel" data-panel="ai" role="tabpanel" hidden><div class="rg"><div class="rg-items"><button type="button" class="rbtn" data-ai="improve"><i class="bi bi-stars" aria-hidden="true"></i><span>Viết hay hơn</span></button><button type="button" class="rbtn" data-ai="shorten"><i class="bi bi-arrows-collapse" aria-hidden="true"></i><span>Rút gọn</span></button><button type="button" class="rbtn" data-ai="spelling"><i class="bi bi-spellcheck" aria-hidden="true"></i><span>Sửa chính tả</span></button><button type="button" class="rbtn" data-ai="bullets"><i class="bi bi-list-ul" aria-hidden="true"></i><span>Gạch đầu dòng</span></button><button type="button" class="rbtn" data-ai="english"><i class="bi bi-translate" aria-hidden="true"></i><span>Dịch sang tiếng Anh</span></button></div><div class="rg-label">Viết lại khối chữ đã chọn</div></div><div class="rg"><div class="rg-items"><button type="button" class="rbtn" data-ai="summary"><i class="bi bi-lightbulb" aria-hidden="true"></i><span>Viết mục tiêu nghề nghiệp</span></button></div><div class="rg-label">Tạo mới</div></div><div class="rg"><div class="rg-items"><button type="button" class="rbtn" id="importCv"><i class="bi bi-file-earmark-person" aria-hidden="true"></i><span>Nhập từ CV của tôi</span></button></div><div class="rg-label">Nội dung của tôi</div></div></div></div>
</div>

<div class="designer">
    <div class="stage" id="stage"><div id="pageWrap"><div id="page"></div><div id="selBox" hidden></div></div></div>
    <aside class="props">
        <div id="props"></div>
        <hr>
        <h2 class="h6 fw-bold">Các lớp</h2>
        <div id="layers"></div>
    </aside>
</div>
<input type="file" id="imgFile" accept="image/*" hidden>

<div class="dlg" id="aiDialog" hidden role="dialog" aria-modal="true" aria-labelledby="aiTitle">
    <div class="dlg-box">
        <h2 id="aiTitle" class="h6 fw-bold"><i class="bi bi-stars" aria-hidden="true"></i> Trợ lý AI</h2>
        <p id="aiNote" class="small text-secondary"></p>
        <p class="small text-secondary"><i class="bi bi-shield-check" aria-hidden="true"></i> Đoạn chữ đã chọn được gửi tới Google Gemini để xử lý.</p>
        <textarea id="aiResult" class="form-control" rows="8" maxlength="3000" aria-label="Kết quả của trợ lý AI"></textarea>
        <div class="d-flex justify-content-end gap-2 mt-3"><button type="button" id="aiCancel" class="btn btn-outline-secondary btn-sm">Đóng</button><button type="button" id="aiApply" class="btn btn-primary btn-sm" disabled>Áp dụng</button></div>
    </div>
</div>
<div class="dlg" id="importDialog" hidden role="dialog" aria-modal="true" aria-labelledby="importTitle">
    <div class="dlg-box">
        <h2 id="importTitle" class="h6 fw-bold"><i class="bi bi-file-earmark-person" aria-hidden="true"></i> Nhập từ CV của tôi</h2>
        <p class="small text-secondary">Lấy nội dung một CV trong CV Builder và xếp thành thiết kế để bạn kéo thả, đổi màu cho đẹp theo ý mình.</p>
        <label class="pl" for="importCvSelect">CV</label><select id="importCvSelect" class="form-select form-select-sm"></select>
        <label class="pl" for="importLayout">Kiểu bố cục</label>
        <select id="importLayout" class="form-select form-select-sm"><option value="one">Một cột</option><option value="band">Dải màu ở đầu trang</option><option value="sidebar">Cột màu bên trái</option></select>
        <p class="small text-secondary mt-3 mb-0"><i class="bi bi-info-circle" aria-hidden="true"></i> Thiết kế nhập từ CV chỉ dùng cho bản thân, không đăng bán được.</p>
        <div class="d-flex justify-content-end gap-2 mt-3"><button type="button" id="importCancel" class="btn btn-outline-secondary btn-sm">Đóng</button><button type="button" id="importGo" class="btn btn-primary btn-sm">Nhập</button></div>
    </div>
</div>

@php
    $config = ['id' => $design->id, 'base' => route('designs.index'), 'csrf' => csrf_token(), 'doc' => $design->doc, 'preset' => $preset, 'origin' => $origin, 'cvs' => $cvs, 'aiUrl' => route('designs.ai'), 'importBase' => url('/designs/import')];
@endphp
<script>window.DESIGNER = @json($config);</script>
<script src="{{ asset('js/designer-core.js') }}?v=2"></script>
<script src="{{ asset('js/designer.js') }}?v=2"></script>
@endsection
