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

<div class="designer-bar">
    <a class="btn btn-sm btn-outline-secondary" href="{{ route('designs.index') }}">&larr; Thiết kế của tôi</a>
    <input id="title" class="form-control form-control-sm" value="{{ $design->title }}" maxlength="100" aria-label="Tên thiết kế">
    <select id="preset" class="form-select form-select-sm w-auto" aria-label="Bắt đầu từ mẫu">
        <option value="">Nạp mẫu có sẵn...</option>
        <option value="blank">Trang trắng</option>
        <option value="dark">Cột tối và ảnh tròn</option>
        <option value="pop">Nhiều màu, khối hình</option>
        <option value="mono">Đen trắng hai cột</option>
    </select>
    <div class="btn-group btn-group-sm"><button type="button" id="undoBtn" class="btn btn-outline-secondary" title="Hoàn tác (Ctrl+Z)">Hoàn tác</button><button type="button" id="redoBtn" class="btn btn-outline-secondary" title="Làm lại (Ctrl+Y)">Làm lại</button></div>
    <div class="btn-group btn-group-sm"><button type="button" id="zoomOut" class="btn btn-outline-secondary" aria-label="Thu nhỏ">&minus;</button><button type="button" id="zoomFit" class="btn btn-outline-secondary"><span id="zoomLabel">100%</span></button><button type="button" id="zoomIn" class="btn btn-outline-secondary" aria-label="Phóng to">+</button></div>
    <span id="status" class="small text-secondary" role="status"></span>
    <div class="ms-auto d-flex gap-2">
        <button type="button" id="saveBtn" class="btn btn-primary btn-sm">Lưu</button>
        <div class="dropdown">
            <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Tải về</button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#" id="dlPdf">PDF (in và chọn Lưu dưới dạng PDF)</a></li>
                <li><a class="dropdown-item" href="#" id="dlHtml">HTML (.html)</a></li>
                <li><a class="dropdown-item" href="#" id="dlWord">Word (.doc, bố cục có thể lệch)</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="designer">
    <div class="tools" aria-label="Thêm phần tử">
        <button type="button" class="btn btn-outline-primary" data-add="text">Chữ</button>
        <button type="button" class="btn btn-outline-primary" data-add="rect">Hình chữ nhật</button>
        <button type="button" class="btn btn-outline-primary" data-add="ellipse">Hình tròn</button>
        <button type="button" class="btn btn-outline-primary" data-add="line">Đường kẻ</button>
        <button type="button" class="btn btn-outline-primary" id="addImage">Tải ảnh</button>
        <button type="button" class="btn btn-outline-primary" id="addAvatar">Ảnh mẫu</button>
    </div>
    <div class="stage" id="stage"><div id="pageWrap"><div id="page"></div><div id="selBox" hidden></div></div></div>
    <aside class="props">
        <div id="props"></div>
        <hr>
        <h2 class="h6 fw-bold">Các lớp</h2>
        <div id="layers"></div>
    </aside>
</div>
<input type="file" id="imgFile" accept="image/*" hidden>

@php
    $config = ['id' => $design->id, 'base' => route('designs.index'), 'csrf' => csrf_token(), 'doc' => $design->doc, 'preset' => $preset];
@endphp
<script>window.DESIGNER = @json($config);</script>
<script src="{{ asset('js/designer-core.js') }}?v=1"></script>
<script src="{{ asset('js/designer.js') }}?v=1"></script>
@endsection
