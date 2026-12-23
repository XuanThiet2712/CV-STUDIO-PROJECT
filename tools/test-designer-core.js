// Chạy: node tools/test-designer-core.js
const assert = require('assert');
const C = require('../overlay/public/js/designer-core.js');
let n = 0; const ok = (name, fn) => { fn(); n++; console.log('✓', name); };

ok('mọi mẫu khởi đầu hợp lệ (sau khi thay ảnh mẫu bằng ảnh PNG nhỏ)', () => {
    const png = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
    for (const [k, f] of Object.entries(C.presets)) {
        const doc = f();
        doc.elements.forEach(e => { if (e.src === '@avatar') e.src = png; });
        assert.deepStrictEqual(C.validate(doc), [], 'preset ' + k);
    }
});
ok('mẫu có ảnh dùng ký hiệu @avatar chưa được thay thì không hợp lệ khi lưu', () => {
    assert.ok(C.validate(C.presets.dark()).length > 0);
});
ok('id phần tử là duy nhất và đúng định dạng', () => {
    const doc = C.presets.pop(); const ids = doc.elements.map(e => e.id);
    assert.strictEqual(new Set(ids).size, ids.length);
    ids.forEach(i => assert.match(i, /^e\d+$/));
});
ok('buildHTML thoát ký tự nguy hiểm trong văn bản và tiêu đề', () => {
    const doc = C.normalize({ page: { bg: '#ffffff' }, elements: [{ type: 'text', x: 0, y: 0, w: 100, h: 30, text: '<script>alert(1)</script> & "x"' }] });
    const html = C.buildHTML(doc, '<b>Tiêu đề</b>');
    assert.ok(!html.includes('<script>alert'));
    assert.ok(html.includes('&lt;script&gt;alert(1)&lt;/script&gt; &amp; &quot;x&quot;'));
    assert.ok(!html.includes('<b>Tiêu đề</b>'));
});
ok('buildHTML bản Word có khai báo Office và khổ A4', () => {
    const html = C.buildHTML(C.presets.blank(), 'x', { word: true });
    assert.ok(html.includes('urn:schemas-microsoft-com:office:word'));
    assert.ok(html.includes('size:A4'));
});
ok('normalize sửa null và id trùng', () => {
    const doc = C.normalize({ elements: [
        { id: 'e1', type: 'text', x: 0, y: 0, w: 10, h: 10, text: null },
        { id: 'e1', type: 'rect', x: 0, y: 0, w: 10, h: 10 },
        { type: 'script', x: 0 },
    ] });
    assert.strictEqual(doc.elements.length, 2);
    assert.strictEqual(doc.elements[0].text, '');
    assert.notStrictEqual(doc.elements[0].id, doc.elements[1].id);
});
ok('validate từ chối màu, phông, ảnh và kích thước sai', () => {
    const bad = (patch) => { const d = C.presets.blank(); d.elements.push(Object.assign(C.make('text', { id: 'e1', x: 0, y: 0, w: 50, h: 20 }), patch)); return C.validate(d).length > 0; };
    assert.ok(bad({ color: 'red' })); assert.ok(bad({ font: 'Comic Sans' })); assert.ok(bad({ w: 0 })); assert.ok(bad({ size: 2 }));
    const img = (src) => { const d = C.presets.blank(); d.elements.push(C.make('image', { id: 'e1', x: 0, y: 0, w: 50, h: 50, src })); return C.validate(d).length > 0; };
    assert.ok(img('javascript:alert(1)')); assert.ok(img('data:image/svg+xml;base64,PHN2Zz48L3N2Zz4='));
});
ok('validate giới hạn số phần tử', () => {
    const d = C.presets.blank();
    for (let i = 0; i < 81; i++) d.elements.push(C.make('rect', { id: 'r' + i, x: 0, y: 0, w: 5, h: 5 }));
    assert.ok(C.validate(d).some(m => m.includes('Tối đa')));
});
ok('slug tạo tên file không dấu', () => assert.strictEqual(C.slug('Thiết kế CV của Đức!'), 'thiet-ke-cv-cua-duc'));
const png = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
const cvSample = (extra) => ({ color: '#0F766E', font: 'Georgia', data: Object.assign({ name: 'Nguyen Van A', job: 'Lap trinh vien', email: 'a@x.com', phone: '0900', address: 'HCM',
    summary: 'Muc tieu '.repeat(20), experience: 'Cong ty A\nLam viec 3 nam\n'.repeat(6), education: 'Dai hoc B', skills: 'PHP, Laravel', projects: 'Du an C', certificates: 'IELTS' }, extra) });
ok('fromCv tạo thiết kế hợp lệ ở cả ba bố cục, có và không có ảnh', () => {
    for (const layout of ['one', 'band', 'sidebar']) for (const photo of ['', png]) {
        const { doc, warnings } = C.fromCv(cvSample({ photo }), { layout });
        assert.deepStrictEqual(C.validate(doc), [], layout + (photo ? ' có ảnh' : ''));
        assert.strictEqual(warnings.length, 0, layout);
        assert.ok(doc.elements.some(e => e.type === 'text' && e.text === 'Nguyen Van A'));
        assert.ok(doc.elements.every(e => e.y + (e.type === 'rect' && e.h > 1000 ? 0 : 0) >= 0));
        assert.strictEqual(doc.elements.some(e => e.type === 'image'), !!photo);
    }
});
ok('fromCv dùng màu và phông của CV, bỏ qua dữ liệu không hợp lệ', () => {
    const { doc } = C.fromCv({ color: 'red', font: 'Comic Sans', data: { name: 'B', photo: 'javascript:alert(1)' } }, { layout: 'one' });
    assert.ok(doc.elements.every(e => e.type !== 'image'));
    assert.ok(doc.elements.filter(e => e.type === 'text').every(e => C.FONTS.includes(e.font)));
    assert.deepStrictEqual(C.validate(doc), []);
    const ok2 = C.fromCv(cvSample(), { layout: 'one' }).doc;
    assert.ok(ok2.elements.some(e => e.type === 'text' && e.color === '#0F766E' && e.font === 'Georgia'));
});
ok('fromCv cảnh báo khi nội dung dài hơn một trang và vẫn hợp lệ', () => {
    const long = 'Dong rat dai '.repeat(120) + '\n';
    const { doc, warnings } = C.fromCv(cvSample({ experience: long.repeat(2), projects: long, summary: long }), { layout: 'one' });
    assert.ok(warnings.length === 1);
    assert.ok(doc.elements.length <= 80);
});
ok('fromCv không phát sinh HTML nguy hiểm khi xuất', () => {
    const { doc } = C.fromCv(cvSample({ name: '<img src=x onerror=alert(1)>' }), { layout: 'one' });
    const html = C.buildHTML(doc, 't');
    assert.ok(!html.includes('<img src=x'));
});
ok('danh sách văn bản mẫu cho máy chủ luôn khớp với các mẫu khởi đầu', () => {
    const ex = require('./export-preset-texts.js');
    assert.deepStrictEqual(JSON.parse(require('fs').readFileSync(ex.file, 'utf8')), ex.list());
});
console.log(`\n${n} bài kiểm tra đạt`);
