const { JSDOM } = require('jsdom');
const fs = require('fs'), assert = require('assert');
const root = require('path').join(__dirname, '../overlay/public/js/') ;
const html = `<!doctype html><body>
<input id="title" value="Thử nghiệm"><select id="preset"><option value="">Bắt đầu từ mẫu</option><option value="dark">dark</option><option value="pop">pop</option><option value="mono">mono</option></select>
<button id="undoBtn"></button><button id="redoBtn"></button><button id="zoomOut"></button><span id="zoomLabel"></span><button id="zoomIn"></button><button id="zoomFit"></button>
<span id="status"></span><button id="saveBtn"></button><a id="dlPdf"></a><a id="dlHtml"></a><a id="dlWord"></a>
<button data-add="text"></button><button data-add="rect"></button><button data-add="ellipse"></button><button data-add="line"></button><button id="addImage"></button><button id="addAvatar"></button>
<div id="stage"><div id="pageWrap"><div id="page"></div><div id="selBox" hidden></div></div></div>
<aside><div id="props"></div><div id="layers"></div></aside><input type="file" id="imgFile"></body>`;
const dom = new JSDOM(html, { runScripts: 'outside-only', pretendToBeVisual: true });
const w = dom.window;
const ctx = new Proxy({}, { get: (t, k) => k === 'measureText' ? (s => ({ width: String(s).length * 6 })) : (typeof k === 'string' ? (() => {}) : undefined), set: () => true });
w.HTMLCanvasElement.prototype.getContext = () => ctx;
w.HTMLCanvasElement.prototype.toDataURL = function (t) { return (t === 'image/jpeg' ? 'data:image/jpeg;base64,AAAA' : 'data:image/png;base64,AAAA'); };
w.Image = class { set src(v) { this._s = v; setTimeout(() => this.onload && this.onload(), 0); } get src() { return this._s; } get width() { return 60; } get height() { return 80; } };
w.createImageBitmap = async () => ({ width: 1200, height: 800 });
w.confirm = () => true; w.URL.createObjectURL = () => 'blob:x'; w.URL.revokeObjectURL = () => {};
w.HTMLElement.prototype.scrollIntoView = () => {};
Object.defineProperty(w.document.getElementById('stage'), 'clientWidth', { value: 900 });
const calls = []; w.fetch = async (url, opt) => { calls.push({ url, opt }); return { ok: true, json: async () => ({ id: 7, edit: '/designs/7/edit' }) }; };
w.history.replaceState = () => {};
w.DESIGNER = { base: '/designs', csrf: 'tok', doc: null, preset: null };
w.eval(fs.readFileSync(root + 'designer-core.js', 'utf8'));
w.eval(fs.readFileSync(root + 'designer.js', 'utf8'));
const D = w.__designer, $ = s => w.document.querySelector(s), sleep = ms => new Promise(r => setTimeout(r, ms));
const fire = (el, type, init = {}) => el.dispatchEvent(new w.MouseEvent(type, Object.assign({ bubbles: true, cancelable: true, button: 0 }, init)));
let n = 0; const ok = async (name, fn) => { await fn(); n++; console.log('✓', name); };

(async () => {
    await ok('khởi động: trang trống, thanh thuộc tính hiện màu nền', () => { assert.strictEqual(D.doc.elements.length, 0); assert.ok($('#props').innerHTML.includes('Màu nền trang')); assert.strictEqual($('#zoomLabel').textContent, '100%'); });
    await ok('thêm chữ, hình chữ nhật, hình tròn, đường kẻ', () => {
        ['text', 'rect', 'ellipse', 'line'].forEach(t => $(`[data-add="${t}"]`).click());
        assert.strictEqual(D.doc.elements.length, 4);
        assert.strictEqual(w.document.querySelectorAll('#page .de').length, 4);
        assert.strictEqual($('#layers').querySelectorAll('.layer').length, 4);
    });
    await ok('chọn phần tử và sửa thuộc tính qua bảng', () => {
        const id = D.doc.elements[0].id; D.select(id);
        const ta = $('[data-k="text"]'); ta.value = 'Xin chào <b>'; ta.dispatchEvent(new w.Event('input', { bubbles: true }));
        assert.strictEqual(D.doc.elements[0].text, 'Xin chào <b>');
        assert.ok(!$(`#page [data-id="${id}"]`).innerHTML.includes('<b>'), 'phải thoát HTML');
        const size = $('[data-k="size"]'); size.value = '40'; size.dispatchEvent(new w.Event('input', { bubbles: true }));
        assert.strictEqual(D.doc.elements[0].size, 40);
        const none = $('[data-none="fill"]'); none.checked = false; none.dispatchEvent(new w.Event('input', { bubbles: true }));
    });
    await ok('kéo để di chuyển', async () => {
        const e = D.doc.elements[1]; D.select(e.id); const x0 = e.x, y0 = e.y;
        fire($(`#page [data-id="${e.id}"]`), 'pointerdown', { clientX: 100, clientY: 100 });
        fire(w, 'pointermove', { clientX: 150, clientY: 130 }); fire(w, 'pointerup');
        assert.strictEqual(e.x, x0 + 50); assert.strictEqual(e.y, y0 + 30);
    });
    await ok('đổi kích thước bằng chấm góc dưới phải', () => {
        const e = D.doc.elements[1], w0 = e.w, h0 = e.h;
        fire($('#selBox .h-se'), 'pointerdown', { clientX: 0, clientY: 0 });
        fire(w, 'pointermove', { clientX: 40, clientY: 20 }); fire(w, 'pointerup');
        assert.strictEqual(e.w, w0 + 40); assert.strictEqual(e.h, h0 + 20);
    });
    await ok('hoàn tác và làm lại', () => {
        const e = D.doc.elements[1]; const wNow = e.w;
        D.undo(); assert.notStrictEqual(D.doc.elements[1].w, wNow);
        D.redo(); assert.strictEqual(D.doc.elements[1].w, wNow);
    });
    await ok('nhân bản, đưa lên trên cùng và xóa bằng nút', () => {
        const before = D.doc.elements.length;
        $('[data-act="dup"]').click(); assert.strictEqual(D.doc.elements.length, before + 1);
        const idDup = D.doc.elements.at(-1).id; D.select(D.doc.elements[0].id);
        $('[data-act="front"]').click(); assert.strictEqual(D.doc.elements.at(-1).type, 'text');
        $('[data-act="del"]').click(); assert.strictEqual(D.doc.elements.length, before);
        assert.strictEqual(new Set(D.doc.elements.map(e => e.id)).size, D.doc.elements.length);
    });
    await ok('phím mũi tên và Delete', () => {
        const e = D.doc.elements[0]; D.select(e.id); const x0 = e.x;
        w.document.body.dispatchEvent(new w.KeyboardEvent('keydown', { key: 'ArrowRight', shiftKey: true, bubbles: true }));
        assert.strictEqual(e.x, x0 + 10);
        const n0 = D.doc.elements.length;
        w.document.body.dispatchEvent(new w.KeyboardEvent('keydown', { key: 'Delete', bubbles: true }));
        assert.strictEqual(D.doc.elements.length, n0 - 1);
    });
    await ok('nạp mẫu "dark" có ảnh đại diện mẫu thật sự thay thế @avatar', async () => {
        const sel = $('#preset'); sel.value = 'dark'; sel.dispatchEvent(new w.Event('change', { bubbles: true })); await sleep(50);
        assert.ok(D.doc.elements.length > 20);
        assert.ok(D.doc.elements.every(e => e.src !== '@avatar'));
        assert.ok(D.doc.elements.some(e => e.type === 'image' && e.src.startsWith('data:image/png')));
    });
    await ok('nạp cả ba mẫu không lỗi', async () => {
        for (const k of ['pop', 'mono', 'dark']) { const sel = $('#preset'); sel.value = k; sel.dispatchEvent(new w.Event('change', { bubbles: true })); await sleep(30); assert.ok(D.doc.elements.length > 15, k); }
    });
    await ok('ảnh mẫu: nút thêm ảnh đại diện mẫu', async () => {
        const n0 = D.doc.elements.length; $('#addAvatar').click(); await sleep(30);
        assert.strictEqual(D.doc.elements.length, n0 + 1); assert.strictEqual(D.doc.elements.at(-1).type, 'image');
    });
    await ok('tải ảnh lên: thu nhỏ và thêm vào trang', async () => {
        const n0 = D.doc.elements.length; const f = new w.File(['x'], 'a.jpg', { type: 'image/jpeg' });
        Object.defineProperty($('#imgFile'), 'files', { value: [f], configurable: true });
        $('#imgFile').dispatchEvent(new w.Event('change', { bubbles: true })); await sleep(30);
        assert.strictEqual(D.doc.elements.length, n0 + 1);
    });
    await ok('lưu mới (POST) rồi lưu lại (PUT) với dữ liệu đúng định dạng', async () => {
        await D.save();
        assert.strictEqual(calls[0].opt.method, 'POST'); assert.strictEqual(calls[0].url, '/designs');
        const body = JSON.parse(calls[0].opt.body);
        assert.strictEqual(body.title, 'Thử nghiệm'); assert.ok(body.doc.elements.length > 15); assert.ok(body.thumb.startsWith('data:image/jpeg'));
        assert.strictEqual(calls[0].opt.headers['X-CSRF-TOKEN'], 'tok');
        const core = w.DesignerCore; assert.strictEqual(core.validate(body.doc).length, 0);
        await D.save(); assert.strictEqual(calls[1].opt.method, 'PUT'); assert.strictEqual(calls[1].url, '/designs/7');
        assert.strictEqual($('#status').textContent, 'Đã lưu');
    });
    await ok('tải HTML và Word không lỗi', () => { $('#dlHtml').click(); $('#dlWord').click(); assert.ok(!$('#status').className.includes('danger')); });
    await ok('chặn lưu khi dữ liệu sai', async () => {
        D.doc.elements.find(e => e.type === 'text').color = 'red'; const before = calls.length; await D.save();
        assert.strictEqual(calls.length, before); assert.ok($('#status').className.includes('danger'));
    });
    console.log(`\n${n} bài kiểm tra giao diện đạt`);
    process.exit(0);
})().catch(e => { console.error('THẤT BẠI:', e); process.exit(1); });
