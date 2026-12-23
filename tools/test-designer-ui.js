// Chạy: npm install jsdom && node tools/test-designer-ui.js
// Dựng trang từ chính file Blade của trình thiết kế rồi mô phỏng thao tác người dùng.
const { JSDOM } = require('jsdom');
const fs = require('fs'), path = require('path'), assert = require('assert');
const root = path.join(__dirname, '../overlay/public/js/');
const blade = fs.readFileSync(path.join(__dirname, '../overlay/resources/views/designs/editor.blade.php'), 'utf8');
const body = blade
    .replace(/@php[\s\S]*?@endphp/g, '').replace(/<script[\s\S]*?<\/script>/g, '')
    .replace(/^@(extends|section|endsection).*$/gm, '').replace(/\{\{[\s\S]*?\}\}/g, '');
const dom = new JSDOM(`<!doctype html><body>${body}</body>`, { runScripts: 'outside-only', pretendToBeVisual: true });
const w = dom.window;

const ctx = new Proxy({}, { get: (t, k) => k === 'measureText' ? (s => ({ width: String(s).length * 6 })) : (typeof k === 'string' ? (() => {}) : undefined), set: () => true });
w.HTMLCanvasElement.prototype.getContext = () => ctx;
w.HTMLCanvasElement.prototype.toDataURL = function (t) { return t === 'image/jpeg' ? 'data:image/jpeg;base64,AAAA' : 'data:image/png;base64,AAAA'; };
w.Image = class { set src(v) { this._s = v; setTimeout(() => this.onload && this.onload(), 0); } get src() { return this._s; } get width() { return 60; } get height() { return 80; } };
w.createImageBitmap = async () => ({ width: 1200, height: 800 });
w.confirm = () => true; w.prompt = () => 'Nhân viên kinh doanh, 3 năm kinh nghiệm'; w.URL.createObjectURL = () => 'blob:x'; w.URL.revokeObjectURL = () => {};
Object.defineProperty(w.document.getElementById('stage'), 'clientWidth', { value: 900 });
const cvJson = { color: '#0F766E', font: 'Georgia', style: 'modern', data: { name: 'Trần Thị B', job: 'Kế toán', email: 'b@x.com', phone: '0900', summary: 'Muc tieu cua toi', experience: 'Cong ty A 3 nam', education: 'Dai hoc B', skills: 'Excel' } };
const calls = [];
w.fetch = async (url, opt) => {
    calls.push({ url, opt });
    const ok = data => ({ ok: true, json: async () => data });
    if (url === '/ai') return ok({ result: 'Nội dung do AI viết lại' });
    if (url.startsWith('/designs/import/')) return ok(cvJson);
    return ok({ id: 7, edit: '/designs/7/edit' });
};
w.history.replaceState = () => {};
w.DESIGNER = { base: '/designs', csrf: 'tok', doc: null, preset: null, origin: 'scratch', aiUrl: '/ai', importBase: '/designs/import', cvs: [{ id: 5, title: 'CV của tôi', style: 'modern' }] };
w.eval(fs.readFileSync(root + 'designer-core.js', 'utf8'));
w.eval(fs.readFileSync(root + 'designer.js', 'utf8'));

const D = w.__designer, $ = s => w.document.querySelector(s), $$ = s => [...w.document.querySelectorAll(s)], sleep = ms => new Promise(r => setTimeout(r, ms));
const fire = (el, type, init = {}) => el.dispatchEvent(new w.MouseEvent(type, Object.assign({ bubbles: true, cancelable: true, button: 0 }, init)));
const input = (el, v) => { el.value = v; el.dispatchEvent(new w.Event('input', { bubbles: true })); };
let n = 0; const ok = async (name, fn) => { await fn(); n++; console.log('✓', name); };

(async () => {
    await ok('khởi động từ chính file Blade: có đủ thanh công cụ, nút quay lại, hoàn tác', () => {
        assert.strictEqual(D.doc.elements.length, 0);
        assert.ok($('a.qbtn[href]'), 'nút quay lại'); assert.ok($('#undoBtn') && $('#redoBtn') && $('#saveBtn'));
        assert.strictEqual($$('.rtab').length, 5); assert.strictEqual($$('.rpanel').length, 5);
        assert.strictEqual($('#zoomLabel').textContent, '100%');
        assert.ok($('#originBadge').textContent.includes('Tự thiết kế'));
    });
    await ok('đổi tab thanh công cụ hiện đúng nhóm nút', () => {
        $('.rtab[data-tab="ai"]').click();
        assert.strictEqual($$('.rpanel').filter(p => !p.hidden).map(p => p.dataset.panel).join(), 'ai');
        $('.rtab[data-tab="home"]').click();
        assert.strictEqual($('.rpanel:not([hidden])').dataset.panel, 'home');
    });
    await ok('nút định dạng bị khóa khi chưa chọn gì', () => {
        assert.ok($('#rbFont').disabled && $('[data-cmd="bold"]').disabled && $('[data-act="del"]').disabled);
    });
    await ok('thêm phần tử bằng tab Chèn', () => {
        ['text', 'rect', 'ellipse', 'line'].forEach(t => $(`[data-add="${t}"]`).click());
        assert.strictEqual(D.doc.elements.length, 4);
        assert.strictEqual($$('#page .de').length, 4);
    });
    await ok('chọn chữ: các nút định dạng sáng lên và in đậm, nghiêng, căn giữa hoạt động', () => {
        const e = D.doc.elements[0]; D.select(e.id);
        assert.ok(!$('#rbFont').disabled && !$('[data-cmd="bold"]').disabled);
        $('[data-cmd="bold"]').click(); assert.strictEqual(e.weight, 700); assert.ok($('[data-cmd="bold"]').classList.contains('on'));
        $('[data-cmd="bold"]').click(); assert.strictEqual(e.weight, 400);
        $('[data-cmd="italic"]').click(); assert.strictEqual(e.italic, true);
        $('[data-cmd="upper"]').click(); assert.strictEqual(e.upper, true);
        $('[data-cmd="align-center"]').click(); assert.strictEqual(e.align, 'center'); assert.ok($('[data-cmd="align-center"]').classList.contains('on'));
    });
    await ok('ô phông chữ, cỡ chữ, màu chữ trên thanh công cụ', () => {
        const e = D.doc.elements[0];
        input($('#rbFont'), 'Georgia'); assert.strictEqual(e.font, 'Georgia');
        input($('#rbSize'), '31'); assert.strictEqual(e.size, 31);
        input($('#rbSize'), '2'); assert.strictEqual(e.size, 31, 'cỡ quá nhỏ bị bỏ qua');
        input($('#rbColor'), '#ff0000'); assert.strictEqual(e.color, '#ff0000');
    });
    await ok('màu nền, bỏ màu nền, bo tròn, độ trong với hình chữ nhật', () => {
        const e = D.doc.elements[1]; D.select(e.id);
        input($('#rbFill'), '#00ff00'); assert.strictEqual(e.fill, '#00ff00');
        $('[data-cmd="fillnone"]').click(); assert.strictEqual(e.fill, 'none');
        $('[data-cmd="round"]').click(); assert.strictEqual(e.radius, 9999);
        input($('#rbOpacity'), '0.5'); assert.strictEqual(e.opacity, 0.5);
        input($('#rbStroke'), '#112233'); assert.strictEqual(e.stroke, '#112233'); assert.ok(e.sw >= 1);
        assert.ok($('[data-act="replace"]').disabled, 'đổi ảnh chỉ dùng cho ảnh');
    });
    await ok('căn theo trang: giữa ngang, sát phải, giữa dọc', () => {
        const e = D.doc.elements[1]; D.select(e.id);
        $('[data-act="pg-hcenter"]').click(); assert.strictEqual(e.x, Math.round((794 - e.w) / 2 * 10) / 10);
        $('[data-act="pg-right"]').click(); assert.strictEqual(e.x, 794 - e.w);
        $('[data-act="pg-vcenter"]').click(); assert.strictEqual(e.y, Math.round((1123 - e.h) / 2 * 10) / 10);
    });
    await ok('lưới và bắt dính lưới: kéo xong tọa độ chia hết cho 10', () => {
        $('[data-cmd="grid"]').click(); assert.ok($('#page').classList.contains('show-grid'));
        $('[data-cmd="snap"]').click();
        const e = D.doc.elements[2]; D.select(e.id);
        fire($(`#page [data-id="${e.id}"]`), 'pointerdown', { clientX: 100, clientY: 100 });
        fire(w, 'pointermove', { clientX: 137, clientY: 123 }); fire(w, 'pointerup');
        assert.strictEqual(e.x % 10, 0); assert.strictEqual(e.y % 10, 0);
        $('[data-cmd="snap"]').click();
    });
    await ok('hoàn tác và làm lại qua nút trên thanh nhanh', () => {
        const n0 = D.doc.elements.length; D.select(D.doc.elements[3].id);
        $('[data-act="del"]').click(); assert.strictEqual(D.doc.elements.length, n0 - 1);
        $('#undoBtn').click(); assert.strictEqual(D.doc.elements.length, n0);
        $('#redoBtn').click(); assert.strictEqual(D.doc.elements.length, n0 - 1);
    });
    await ok('nạp mẫu có sẵn làm thiết kế mất tư cách "tự thiết kế"', async () => {
        assert.strictEqual(D.origin, 'scratch');
        const sel = $('#preset'); sel.value = 'dark'; sel.dispatchEvent(new w.Event('change', { bubbles: true })); await sleep(60);
        assert.ok(D.doc.elements.length > 20); assert.ok(D.doc.elements.every(e => e.src !== '@avatar'));
        assert.strictEqual(D.origin, 'preset'); assert.ok($('#originBadge').textContent.includes('không bán được'));
        sel.value = 'blank'; sel.dispatchEvent(new w.Event('change', { bubbles: true })); await sleep(30);
        assert.strictEqual(D.origin, 'preset', 'xóa trắng không đổi lại thành tự thiết kế');
        sel.value = 'pop'; sel.dispatchEvent(new w.Event('change', { bubbles: true })); await sleep(60);
    });
    await ok('trợ lý AI: chưa chọn chữ thì báo lỗi, không gọi máy chủ', async () => {
        D.select(null); const before = calls.length;
        $('[data-ai="improve"]').click(); await sleep(10);
        assert.strictEqual(calls.length, before); assert.ok($('#status').className.includes('danger'));
    });
    await ok('trợ lý AI: viết lại khối chữ đã chọn, xem kết quả rồi áp dụng', async () => {
        const e = D.doc.elements.find(x => x.type === 'text'); D.select(e.id);
        $('[data-ai="improve"]').click(); await sleep(30);
        const call = calls.at(-1); assert.strictEqual(call.url, '/ai');
        assert.deepStrictEqual(JSON.parse(call.opt.body), { mode: 'improve', text: e.text });
        assert.strictEqual(call.opt.headers['X-CSRF-TOKEN'], 'tok');
        assert.ok(!$('#aiDialog').hidden); assert.strictEqual($('#aiResult').value, 'Nội dung do AI viết lại'); assert.ok(!$('#aiApply').disabled);
        assert.notStrictEqual(e.text, 'Nội dung do AI viết lại', 'chưa áp dụng thì chưa đổi');
        $('#aiApply').click();
        assert.strictEqual(e.text, 'Nội dung do AI viết lại'); assert.ok($('#aiDialog').hidden);
    });
    await ok('trợ lý AI: viết mục tiêu nghề nghiệp khi không chọn gì sẽ tạo khối chữ mới', async () => {
        D.select(null); const n0 = D.doc.elements.length;
        $('[data-ai="summary"]').click(); await sleep(30);
        assert.deepStrictEqual(JSON.parse(calls.at(-1).opt.body).mode, 'summary');
        $('#aiApply').click(); assert.strictEqual(D.doc.elements.length, n0 + 1);
        assert.strictEqual(D.doc.elements.at(-1).text, 'Nội dung do AI viết lại');
    });
    await ok('lưu gửi kèm nguồn gốc "preset" và hợp lệ', async () => {
        D.doc.elements.filter(e => e.type === 'image' && e.src === '@avatar').forEach(e => e.src = 'data:image/png;base64,AAAA');
        const before = calls.length; await D.save();
        const call = calls.slice(before).find(c => c.url === '/designs');
        assert.ok(call, 'đã gọi lưu mới'); assert.strictEqual(call.opt.method, 'POST');
        const sent = JSON.parse(call.opt.body); assert.strictEqual(sent.origin, 'preset'); assert.strictEqual(w.DesignerCore.validate(sent.doc).length, 0);
        await D.save(); assert.strictEqual(calls.at(-1).opt.method, 'PUT'); assert.strictEqual(calls.at(-1).url, '/designs/7');
    });
    await ok('nhập từ CV: chọn CV và bố cục mặc định theo kiểu mẫu, ra thiết kế hợp lệ', async () => {
        $('.rtab[data-tab="ai"]').click(); $('#importCv').click();
        assert.ok(!$('#importDialog').hidden); assert.strictEqual($('#importCvSelect').value, '5'); assert.strictEqual($('#importLayout').value, 'band');
        $('#importGo').click(); await sleep(40);
        assert.strictEqual(calls.at(-1).url, '/designs/import/5'); assert.ok($('#importDialog').hidden);
        assert.ok(D.doc.elements.some(e => e.type === 'text' && e.text === 'Trần Thị B'));
        assert.ok(D.doc.elements.some(e => e.type === 'text' && e.color === '#0F766E' || e.fill === '#0F766E'));
        assert.strictEqual(w.DesignerCore.validate(D.doc).length, 0);
    });
    await ok('thanh công cụ không lỗi khi chuyển qua lại các lớp', () => {
        D.doc.elements.slice(0, 6).forEach(e => { D.select(e.id); }); D.select(null);
        assert.ok($('[data-act="del"]').disabled);
    });
    console.log(`\n${n} bài kiểm tra giao diện đạt`);
    process.exit(0);
})().catch(e => { console.error('THẤT BẠI:', e); process.exit(1); });
