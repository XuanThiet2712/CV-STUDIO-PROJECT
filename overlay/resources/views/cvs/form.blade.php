@extends('layouts.app')
@section('title', 'Tạo CV')

@section('content')
@if (session('status'))<div class="alert alert-success no-print">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="alert alert-danger no-print">{{ $errors->first() }}</div>@endif
<div class="row g-4">
<form id="cv" class="col-lg-5 no-print" method="post" action="{{ $cv->exists ? route('cvs.update', $cv) : route('cvs.store') }}">
    @csrf
    @if ($cv->exists) @method('PUT') @endif
    <label class="form-label">Tên bản CV</label>
    <input class="form-control mb-2" name="title" value="{{ old('title', $cv->title) }}" required>
    <select class="form-select mb-2" name="template_id" aria-label="Mẫu CV">
        <option value="" data-style="classic">Mẫu mặc định</option>
        @php($list = \App\Models\Template::availableFor(auth()->id()))
        @if ($cv->template && ! $list->contains($cv->template)) @php($list->push($cv->template)) @endif
        @foreach ($list as $item)<option value="{{ $item->id }}" data-style="{{ $item->style }}" @selected(old('template_id', $cv->template_id) == $item->id)>{{ $item->name }}</option>@endforeach
    </select>
    <div class="row g-2 mb-3">
        <div class="col-2"><input type="color" class="form-control form-control-color w-100" name="color" value="{{ old('color', $cv->color) }}" title="Màu"></div>
        <div class="col-5"><select class="form-select" name="font">@foreach (['Inter', 'Arial', 'Georgia'] as $font)<option @selected(old('font', $cv->font) === $font)>{{ $font }}</option>@endforeach</select></div>
        <div class="col-5"><select class="form-select" name="layout">@foreach (['one' => 'Một cột', 'two' => 'Hai cột'] as $value => $label)<option value="{{ $value }}" @selected(old('layout', $cv->layout) === $value)>{{ $label }}</option>@endforeach</select></div>
    </div>
    @php($steps = ['Cá nhân' => [], 'Kinh nghiệm' => ['summary' => 'Mục tiêu nghề nghiệp', 'experience' => 'Kinh nghiệm'], 'Học vấn' => ['education' => 'Học vấn'], 'Kỹ năng' => ['skills' => 'Kỹ năng', 'projects' => 'Dự án', 'certificates' => 'Chứng chỉ']])
    <div class="d-flex flex-wrap gap-2 mb-3" id="stepTabs">
        @foreach (array_keys($steps) as $i => $name)<button type="button" class="btn btn-sm btn-outline-primary" data-tab="{{ $i }}">{{ $i + 1 }}. {{ $name }}</button>@endforeach
    </div>
    <div data-step>
    <label class="form-label" for="photo">Ảnh đại diện</label>
    <div class="input-group mb-2">
        <input type="file" id="photo" class="form-control" accept="image/*">
        <button type="button" id="removePhoto" class="btn btn-outline-danger">Bỏ ảnh</button>
    </div>
    <input type="hidden" name="data[photo]" value="{{ old('data.photo', $cv->data['photo'] ?? '') }}">
    @foreach (['name' => 'Họ tên', 'job' => 'Vị trí ứng tuyển', 'email' => 'Email', 'phone' => 'Điện thoại', 'address' => 'Địa chỉ'] as $field => $label)
        <input class="form-control mb-2" name="data[{{ $field }}]" value="{{ old("data.$field", $cv->data[$field] ?? '') }}" placeholder="{{ $label }}" aria-label="{{ $label }}">
    @endforeach
    </div>
    @foreach (array_slice($steps, 1) as $name => $fields)
        <div data-step hidden>
            @foreach ($fields as $field => $label)
                <label class="form-label mt-2">{{ $label }}</label>
                <textarea class="form-control" rows="5" name="data[{{ $field }}]" data-title="{{ $label }}">{{ old("data.$field", $cv->data[$field] ?? '') }}</textarea>
            @endforeach
        </div>
    @endforeach
    <button type="button" class="btn btn-outline-primary mt-3" id="nextStep">Tiếp theo →</button>
    <div class="d-flex gap-2 mt-3">
        <button class="btn btn-primary">Lưu CV</button>
        <button type="button" class="btn btn-outline-primary" onclick="window.print()">Xuất PDF</button>
        @if ($cv->exists)<a class="btn btn-outline-primary" href="{{ route('ai.show', $cv) }}">Trợ lý AI</a>@endif
        <a class="btn btn-link" href="{{ route('cvs.index') }}">Danh sách</a>
    </div>
</form>
<div class="col-lg-7 builder-side"><div class="desk"><div id="paper">
    <header><img id="avatar" alt="Ảnh đại diện" hidden><h1 data-out="name"></h1><h2 data-out="job"></h2><p><span data-out="email"></span> <span data-out="phone"></span> <span data-out="address"></span></p></header>
    <div id="sections"></div>
</div></div></div>
</div>
<script>
const form = document.getElementById('cv'), paper = document.getElementById('paper');
function render() {
    paper.className = form.elements.template_id.selectedOptions[0].dataset.style;
    paper.style.setProperty('--accent', form.color.value);
    paper.style.fontFamily = form.elements.font.value;
    paper.querySelectorAll('[data-out]').forEach(el => el.textContent = form.elements[`data[${el.dataset.out}]`].value);
    const avatar = document.getElementById('avatar'), photo = form.elements['data[photo]'].value;
    avatar.hidden = !photo;
    if (photo) avatar.src = photo;
    const box = document.getElementById('sections');
    box.className = form.layout.value;
    box.replaceChildren(...[...form.querySelectorAll('textarea')].filter(t => t.value.trim()).map(t => {
        const s = document.createElement('section'), h = document.createElement('h3'), p = document.createElement('p');
        h.textContent = t.dataset.title;
        p.textContent = t.value;
        s.append(h, p);
        return s;
    }));
}
form.addEventListener('input', render);
document.getElementById('photo').addEventListener('change', async e => {
    if (!e.target.files[0]) return;
    try {
        const img = await createImageBitmap(e.target.files[0]);
        const canvas = Object.assign(document.createElement('canvas'), { width: 300, height: 400 });
        const scale = Math.max(300 / img.width, 400 / img.height);
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, 300, 400);
        ctx.drawImage(img, (300 - img.width * scale) / 2, (400 - img.height * scale) / 2, img.width * scale, img.height * scale);
        form.elements['data[photo]'].value = canvas.toDataURL('image/jpeg', 0.85);
        render();
    } catch {
        e.target.setCustomValidity('Không đọc được ảnh này.');
        e.target.reportValidity();
        e.target.setCustomValidity('');
    }
});
document.getElementById('removePhoto').addEventListener('click', () => {
    form.elements['data[photo]'].value = '';
    document.getElementById('photo').value = '';
    render();
});
render();
const stepBoxes = [...form.querySelectorAll('[data-step]')], tabs = [...document.querySelectorAll('[data-tab]')];
let current = 0;
function showStep(i) {
    current = i;
    stepBoxes.forEach((box, n) => box.hidden = n !== i);
    tabs.forEach((tab, n) => { tab.classList.toggle('btn-primary', n === i); tab.classList.toggle('btn-outline-primary', n !== i); });
    document.getElementById('nextStep').hidden = i === stepBoxes.length - 1;
}
tabs.forEach(tab => tab.addEventListener('click', () => showStep(+tab.dataset.tab)));
document.getElementById('nextStep').addEventListener('click', () => showStep(current + 1));
showStep(0);
</script>
@endsection
