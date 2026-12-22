@extends('layouts.app')
@section('title', 'Hồ sơ - CV Studio')

@section('content')
<div class="col-lg-6 mx-auto">
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<form method="post" action="{{ route('profile.avatar') }}" class="card p-4 mb-4" id="avatarForm">
@csrf @method('PUT')
<h1 class="h5 fw-bold">Ảnh đại diện</h1>
<div class="d-flex align-items-center gap-3 mb-3">
    <img id="avatarPreview" class="avatar-lg" alt="Ảnh đại diện" src="{{ auth()->user()->avatar }}" @unless (auth()->user()->avatar) hidden @endunless>
    @unless (auth()->user()->avatar)<span id="avatarFallback" class="avatar avatar-lg">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>@endunless
    <div>
        <input type="file" id="avatarFile" class="form-control form-control-sm" accept="image/*" aria-label="Chọn ảnh đại diện">
        <p class="small text-secondary mb-0 mt-1">Ảnh được cắt vuông và thu nhỏ ngay trên trình duyệt.</p>
    </div>
</div>
<input type="hidden" name="avatar" id="avatarField" value="">
<div class="d-flex gap-2">
    <button class="btn btn-primary" id="avatarSave" hidden>Lưu ảnh</button>
    @if (auth()->user()->avatar)<button type="button" class="btn btn-outline-danger" onclick="document.getElementById('avatarField').value = ''; document.getElementById('avatarForm').submit()">Xóa ảnh</button>@endif
</div>
</form>
<script>
document.getElementById('avatarFile').addEventListener('change', async e => {
    if (!e.target.files[0]) return;
    try {
        const img = await createImageBitmap(e.target.files[0]);
        const canvas = Object.assign(document.createElement('canvas'), { width: 200, height: 200 });
        const scale = Math.max(200 / img.width, 200 / img.height);
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, 200, 200);
        ctx.drawImage(img, (200 - img.width * scale) / 2, (200 - img.height * scale) / 2, img.width * scale, img.height * scale);
        const url = canvas.toDataURL('image/jpeg', 0.85);
        document.getElementById('avatarField').value = url;
        const preview = document.getElementById('avatarPreview');
        preview.src = url;
        preview.hidden = false;
        document.getElementById('avatarFallback')?.remove();
        document.getElementById('avatarSave').hidden = false;
    } catch (err) {
        e.target.setCustomValidity('Không đọc được ảnh này.');
        e.target.reportValidity();
        e.target.setCustomValidity('');
    }
});
</script>
<form method="post" action="{{ route('profile.update') }}" class="card p-4 mb-4">
@csrf @method('PUT')
<h1 class="h5 fw-bold">Thông tin cá nhân</h1>
@include('partials.field', ['name' => 'name', 'label' => 'Họ tên', 'value' => auth()->user()->name])
@include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => auth()->user()->email])
<button class="btn btn-primary">Lưu</button>
</form>
<form method="post" action="{{ route('profile.password') }}" class="card p-4">
@csrf @method('PUT')
<h2 class="h5 fw-bold">Đổi mật khẩu</h2>
@include('partials.field', ['name' => 'current_password', 'label' => 'Mật khẩu hiện tại', 'type' => 'password'])
@include('partials.field', ['name' => 'password', 'label' => 'Mật khẩu mới', 'type' => 'password'])
@include('partials.field', ['name' => 'password_confirmation', 'label' => 'Nhập lại mật khẩu', 'type' => 'password'])
<button class="btn btn-primary">Đổi mật khẩu</button>
</form>
</div>
@endsection
