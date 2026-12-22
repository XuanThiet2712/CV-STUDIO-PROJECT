/* Phần lõi của trình thiết kế CV: không phụ thuộc giao diện, dùng được cả trên trình duyệt và Node. */
(function (root, factory) {
    if (typeof module === 'object' && module.exports) module.exports = factory();
    else root.DesignerCore = factory();
})(typeof self !== 'undefined' ? self : this, function () {
    'use strict';

    const PW = 794, PH = 1123; // khổ A4 ở 96 dpi
    const FONTS = ['Inter', 'Arial', 'Georgia', 'Times New Roman', 'Courier New', 'Trebuchet MS'];
    const LIMITS = { elements: 80, text: 3000, name: 60, image: 900000, total: 3000000 };
    const COLOR = /^#[0-9a-fA-F]{6}$/;
    const OPT_COLOR = /^(#[0-9a-fA-F]{6}|none)$/;
    const IMG = /^data:image\/(png|jpeg|webp);base64,/;

    const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const num = (v, d) => (typeof v === 'number' && isFinite(v) ? v : d);
    const slug = t => (String(t).normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/gi, 'd').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'thiet-ke-cv');

    function make(type, o) {
        const e = Object.assign({ id: '', type, name: '', x: 0, y: 0, w: 100, h: 100, fill: 'none', stroke: 'none', sw: 0, radius: 0, opacity: 1 }, o || {});
        if (type === 'text') Object.assign(e, { text: 'Văn bản', font: 'Inter', size: 16, weight: 400, italic: false, align: 'left', color: '#111827', lh: 1.4, ls: 0, upper: false }, o || {});
        if (type === 'image') Object.assign(e, { src: '', fit: 'cover' }, o || {});
        return e;
    }

    function cssText(e) {
        const b = ['position:absolute', `left:${e.x}px`, `top:${e.y}px`, `width:${e.w}px`, `height:${e.h}px`, 'box-sizing:border-box', `opacity:${e.opacity}`];
        if (e.fill && e.fill !== 'none') b.push(`background:${e.fill}`);
        if (e.sw > 0 && e.stroke && e.stroke !== 'none') b.push(`border:${e.sw}px solid ${e.stroke}`);
        if (e.type === 'ellipse') b.push('border-radius:50%');
        else if (e.radius > 0) b.push(`border-radius:${e.radius}px`);
        if (e.type === 'text') {
            b.push(`font-family:'${e.font}',Arial,sans-serif`, `font-size:${e.size}px`, `font-weight:${e.weight}`,
                `font-style:${e.italic ? 'italic' : 'normal'}`, `text-align:${e.align}`, `color:${e.color}`, `line-height:${e.lh}`,
                `letter-spacing:${e.ls}px`, `text-transform:${e.upper ? 'uppercase' : 'none'}`, 'white-space:pre-wrap', 'overflow:hidden', 'overflow-wrap:anywhere', 'margin:0');
        } else if (e.type === 'image') b.push('overflow:hidden');
        return b.join(';');
    }

    function inner(e) {
        if (e.type === 'text') return esc(e.text || '');
        if (e.type === 'image' && e.src) return `<img src="${esc(e.src)}" alt="" style="width:100%;height:100%;object-fit:${e.fit === 'contain' ? 'contain' : 'cover'};display:block;border-radius:inherit">`;
        return '';
    }

    function buildHTML(doc, title, opts) {
        opts = opts || {};
        const body = doc.elements.map(e => `<div style="${esc(cssText(e))}">${inner(e)}</div>`).join('\n');
        const css = `@page{size:A4;margin:0}html,body{margin:0;padding:0}body{background:${opts.word ? '#ffffff' : '#E5E7EB'}}` +
            `.page{position:relative;width:${PW}px;height:${PH}px;margin:0 auto;overflow:hidden;background:${doc.page.bg};-webkit-print-color-adjust:exact;print-color-adjust:exact}` +
            '@media print{body{background:#ffffff}}';
        const ns = opts.word ? ' xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40"' : '';
        const mso = opts.word ? '<!--[if gte mso 9]><xml><w:WordDocument><w:View>Print</w:View><w:Zoom>100</w:Zoom></w:WordDocument></xml><![endif]-->' : '';
        return `<!doctype html>\n<html lang="vi"${ns}>\n<head>\n<meta charset="utf-8">\n<title>${esc(title)}</title>\n${mso}\n` +
            '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">\n' +
            `<style>${css}</style>\n</head>\n<body>\n<div class="page">\n${body}\n</div>\n</body>\n</html>\n`;
    }

    function nextId(doc) {
        let max = 0;
        doc.elements.forEach(e => { const m = /^e(\d+)$/.exec(e.id || ''); if (m) max = Math.max(max, +m[1]); });
        return 'e' + (max + 1);
    }

    // Đưa dữ liệu về dạng đầy đủ: điền giá trị mặc định, sửa null thành chuỗi rỗng, bảo đảm mã phần tử không trùng.
    function normalize(raw) {
        const doc = { v: 1, page: { bg: (raw && raw.page && COLOR.test(raw.page.bg)) ? raw.page.bg : '#ffffff' }, elements: [] };
        const seen = new Set();
        ((raw && raw.elements) || []).forEach(r => {
            if (!r || !['text', 'rect', 'ellipse', 'image'].includes(r.type)) return;
            const e = make(r.type, r);
            ['text', 'src', 'name'].forEach(k => { if (k in e && e[k] == null) e[k] = ''; });
            ['x', 'y', 'w', 'h', 'sw', 'radius', 'opacity', 'size', 'lh', 'ls'].forEach(k => { if (k in e) e[k] = num(+e[k], make(r.type)[k]); });
            if (!e.id || seen.has(e.id)) e.id = '';
            if (e.id) seen.add(e.id);
            doc.elements.push(e);
        });
        doc.elements.forEach(e => { if (!e.id) { e.id = nextId(doc); } });
        return doc;
    }

    // Quy tắc kiểm tra phía trình duyệt, khớp với DesignRequest ở máy chủ.
    function validate(doc) {
        const err = [];
        if (!doc || !COLOR.test(doc.page && doc.page.bg)) err.push('Màu nền trang không hợp lệ');
        const els = (doc && doc.elements) || [];
        if (els.length > LIMITS.elements) err.push(`Tối đa ${LIMITS.elements} phần tử`);
        const ids = new Set();
        els.forEach((e, i) => {
            const at = `Phần tử ${i + 1}`;
            if (!/^[A-Za-z0-9_-]{1,20}$/.test(e.id || '') || ids.has(e.id)) err.push(`${at}: mã không hợp lệ`);
            ids.add(e.id);
            if (!['text', 'rect', 'ellipse', 'image'].includes(e.type)) err.push(`${at}: loại không hợp lệ`);
            ['x', 'y'].forEach(k => { if (!(e[k] >= -3000 && e[k] <= 5000)) err.push(`${at}: ${k} ngoài phạm vi`); });
            ['w', 'h'].forEach(k => { if (!(e[k] >= 1 && e[k] <= 5000)) err.push(`${at}: ${k} ngoài phạm vi`); });
            ['fill', 'stroke'].forEach(k => { if (!OPT_COLOR.test(e[k])) err.push(`${at}: màu ${k} không hợp lệ`); });
            if (!(e.sw >= 0 && e.sw <= 60)) err.push(`${at}: độ dày viền`);
            if (!(e.radius >= 0 && e.radius <= 10000)) err.push(`${at}: bo góc`);
            if (!(e.opacity >= 0 && e.opacity <= 1)) err.push(`${at}: độ trong`);
            if (e.type === 'text') {
                if ((e.text || '').length > LIMITS.text) err.push(`${at}: văn bản quá dài`);
                if (!FONTS.includes(e.font)) err.push(`${at}: phông chữ`);
                if (!(e.size >= 6 && e.size <= 600)) err.push(`${at}: cỡ chữ`);
                if (![400, 500, 600, 700, 800].includes(+e.weight)) err.push(`${at}: độ đậm`);
                if (!['left', 'center', 'right'].includes(e.align)) err.push(`${at}: căn lề`);
                if (!COLOR.test(e.color)) err.push(`${at}: màu chữ`);
                if (!(e.lh >= 0.8 && e.lh <= 3)) err.push(`${at}: giãn dòng`);
                if (!(e.ls >= -5 && e.ls <= 40)) err.push(`${at}: giãn chữ`);
            }
            if (e.type === 'image' && e.src) {
                if (!IMG.test(e.src)) err.push(`${at}: ảnh không hợp lệ`);
                if (e.src.length > LIMITS.image) err.push(`${at}: ảnh quá lớn`);
            }
        });
        if (JSON.stringify(doc).length > LIMITS.total) err.push('Thiết kế quá nặng, hãy giảm số ảnh hoặc kích thước ảnh');
        return err;
    }

    /* ===== Mẫu khởi đầu (thiết kế gốc, lấy cảm hứng về bố cục) ===== */
    const T = o => make('text', o), R = o => make('rect', o), O = o => make('ellipse', o), I = o => make('image', o);
    const finish = (bg, els) => normalize({ v: 1, page: { bg }, elements: els });

    function presetBlank() { return finish('#ffffff', []); }

    function presetDark() {
        const els = [
            R({ name: 'Cột trái', x: 0, y: 0, w: 300, h: PH, fill: '#1B3550' }),
            I({ name: 'Ảnh đại diện', src: '@avatar', x: 45, y: 45, w: 210, h: 210, radius: 9999, stroke: '#FFFFFF', sw: 5 }),
            T({ name: 'Họ tên', x: 20, y: 276, w: 260, h: 40, text: 'NGUYỄN HOÀI AN', size: 24, weight: 800, align: 'center', color: '#FFFFFF' }),
            T({ name: 'Vị trí', x: 20, y: 320, w: 260, h: 28, text: 'Lập trình viên web', size: 15, align: 'center', color: '#BFD3E6' }),
            T({ name: 'Liên hệ', x: 30, y: 385, w: 245, h: 100, text: '0900 000 000\nhoaian@email.com\nQuận 1, TP. Hồ Chí Minh', size: 13, color: '#FFFFFF', lh: 1.9 }),
            T({ name: 'Tiêu đề mục tiêu', x: 30, y: 530, w: 240, h: 24, text: 'MỤC TIÊU', size: 15, weight: 700, color: '#FFFFFF', ls: 2 }),
            T({ name: 'Mục tiêu', x: 30, y: 565, w: 240, h: 150, text: 'Trở thành lập trình viên full-stack, đóng góp vào những sản phẩm có người dùng thật và liên tục học hỏi.', size: 12.5, color: '#E6EEF6', lh: 1.65 }),
            T({ name: 'Tiêu đề kỹ năng', x: 30, y: 750, w: 240, h: 24, text: 'KỸ NĂNG', size: 15, weight: 700, color: '#FFFFFF', ls: 2 }),
        ];
        [['Laravel', 0.9], ['JavaScript', 0.8], ['MySQL', 0.75]].forEach(([label, pct], i) => {
            const y = 790 + i * 52;
            els.push(T({ name: 'Kỹ năng ' + label, x: 30, y, w: 240, h: 22, text: label, size: 13, color: '#FFFFFF' }));
            els.push(R({ name: 'Thanh nền', x: 30, y: y + 26, w: 240, h: 8, fill: '#34536F', radius: 4 }));
            els.push(R({ name: 'Thanh mức', x: 30, y: y + 26, w: Math.round(240 * pct), h: 8, fill: '#F2B84B', radius: 4 }));
        });
        els.push(
            T({ name: 'Tiêu đề học vấn', x: 330, y: 50, w: 430, h: 30, text: 'HỌC VẤN', size: 20, weight: 800, color: '#1B3550', ls: 1 }),
            R({ name: 'Đường kẻ', x: 330, y: 86, w: 430, h: 2, fill: '#1B3550' }),
            T({ name: 'Học vấn', x: 330, y: 104, w: 430, h: 90, text: 'Đại học Bách khoa, ngành Công nghệ thông tin\n2018 - 2022\n• Tốt nghiệp loại Giỏi\n• Học bổng khuyến khích học tập', size: 13, lh: 1.7 }),
            T({ name: 'Tiêu đề kinh nghiệm', x: 330, y: 230, w: 430, h: 30, text: 'KINH NGHIỆM', size: 20, weight: 800, color: '#1B3550', ls: 1 }),
            R({ name: 'Đường kẻ', x: 330, y: 266, w: 430, h: 2, fill: '#1B3550' }),
            T({ name: 'Kinh nghiệm 1', x: 330, y: 286, w: 430, h: 220, text: 'Lập trình viên web, Công ty Công nghệ X\n2022 - nay\n• Xây dựng và bảo trì website bán hàng bằng Laravel và MySQL\n• Phối hợp với nhóm thiết kế để hoàn thiện giao diện\n• Viết kiểm thử tự động cho các chức năng quan trọng', size: 13, lh: 1.7 }),
            T({ name: 'Kinh nghiệm 2', x: 330, y: 530, w: 430, h: 200, text: 'Thực tập sinh lập trình, Công ty Phần mềm Y\n2021 - 2022\n• Tham gia sửa lỗi và viết tài liệu cho dự án nội bộ\n• Học quy trình làm việc nhóm với Git', size: 13, lh: 1.7 })
        );
        return finish('#FFFFFF', els);
    }

    function presetPop() {
        const pill = (name, y, label) => [
            R({ name: 'Nhãn ' + name, x: 48, y, w: 400, h: 44, fill: '#FFF8E7', stroke: '#111827', sw: 2, radius: 22 }),
            T({ name, x: 76, y: y + 9, w: 350, h: 28, text: label, size: 18, weight: 800 }),
        ];
        const els = [
            R({ name: 'Khối vàng', x: 520, y: 0, w: 274, h: 230, fill: '#FFC21A' }),
            R({ name: 'Khối xanh', x: 470, y: 340, w: 304, h: 560, fill: '#12C2A8', radius: 28 }),
            I({ name: 'Ảnh đại diện', src: '@avatar', x: 505, y: 100, w: 240, h: 300, radius: 24, stroke: '#111827', sw: 4 }),
            T({ name: 'Họ tên', x: 48, y: 60, w: 430, h: 140, text: 'LÊ BẢO\nCHÂU', size: 62, weight: 800, lh: 1.05, upper: true, color: '#111827' }),
            ...pill('Vị trí', 232, 'ART DIRECTOR'),
            ...pill('Tiêu đề kinh nghiệm', 330, 'KINH NGHIỆM'),
            T({ name: 'Kinh nghiệm 1', x: 48, y: 396, w: 400, h: 120, text: 'QUẢN LÝ THIẾT KẾ\n2020 - nay\nDẫn dắt nhóm 5 người, thiết kế nhận diện và chiến dịch hình ảnh cho các khóa học mới.', size: 13, lh: 1.6 }),
            T({ name: 'Kinh nghiệm 2', x: 48, y: 520, w: 400, h: 100, text: 'THỰC TẬP SINH MARKETING\n2019 - 2020\nHỗ trợ nhóm nội dung, thiết kế ấn phẩm cho mạng xã hội.', size: 13, lh: 1.6 }),
            ...pill('Tiêu đề học vấn', 650, 'HỌC VẤN'),
            T({ name: 'Học vấn', x: 48, y: 716, w: 400, h: 80, text: 'Cử nhân Thiết kế đồ họa\n2015 - 2019\n• Đại học Mỹ thuật Công nghiệp', size: 13, lh: 1.6 }),
            ...pill('Tiêu đề kỹ năng', 830, 'KỸ NĂNG'),
            T({ name: 'Kỹ năng', x: 48, y: 896, w: 400, h: 150, text: '• Thiết kế nhận diện thương hiệu\n• Quản lý nhóm\n• Copywriting\n• Adobe Photoshop, Illustrator', size: 13, lh: 1.7 }),
            R({ name: 'Nhãn giới thiệu', x: 494, y: 430, w: 256, h: 44, fill: '#FFF8E7', stroke: '#111827', sw: 2, radius: 22 }),
            T({ name: 'Tiêu đề giới thiệu', x: 520, y: 439, w: 210, h: 28, text: 'GIỚI THIỆU', size: 17, weight: 800 }),
            T({ name: 'Giới thiệu', x: 494, y: 495, w: 256, h: 250, text: 'Hơn 5 năm làm việc trong thiết kế và sáng tạo hình ảnh. Tôi thích làm việc nhóm, đặt sự hài lòng của khách hàng lên trước và luôn tìm cách làm cho sản phẩm dễ nhìn hơn.', size: 13, lh: 1.6, color: '#06352E' }),
            R({ name: 'Thẻ liên hệ', x: 494, y: 930, w: 260, h: 150, fill: '#FFF8E7', stroke: '#111827', sw: 3, radius: 10 }),
            R({ name: 'Thanh thẻ liên hệ', x: 497, y: 933, w: 254, h: 28, fill: '#F05A28', radius: 7 }),
            T({ name: 'Liên hệ', x: 514, y: 975, w: 225, h: 90, text: '0900 000 000\nbaochau@email.com\nQuận 3, TP. Hồ Chí Minh', size: 13, lh: 1.9 }),
        ];
        return finish('#F3F0EA', els);
    }

    function presetMono() {
        const job = (y, date, title, company, desc) => [
            T({ name: 'Thời gian', x: 285, y, w: 470, h: 20, text: date, size: 12, ls: 2 }),
            T({ name: 'Chức danh', x: 285, y: y + 26, w: 470, h: 22, text: title, size: 13, weight: 700, upper: true }),
            T({ name: 'Công ty', x: 285, y: y + 48, w: 470, h: 22, text: company, size: 13, color: '#6B7280' }),
            T({ name: 'Mô tả', x: 285, y: y + 74, w: 470, h: 60, text: desc, size: 12, color: '#6B7280', lh: 1.55 }),
        ];
        const els = [
            R({ name: 'Cột đen', x: 0, y: 0, w: 250, h: PH, fill: '#000000' }),
            I({ name: 'Ảnh đại diện', src: '@avatar', x: 30, y: 40, w: 190, h: 190, radius: 9999, stroke: '#FFFFFF', sw: 4 }),
            T({ name: 'Họ tên', x: 285, y: 48, w: 480, h: 100, text: 'PHAN GIA KHÁNH', size: 42, weight: 800, lh: 1.1, upper: true, color: '#000000', ls: -1 }),
            R({ name: 'Đường kẻ', x: 250, y: 160, w: 544, h: 2, fill: '#000000' }),
            T({ name: 'Tiêu đề liên hệ', x: 30, y: 300, w: 200, h: 24, text: 'LIÊN HỆ', size: 14, weight: 700, color: '#FFFFFF', ls: 4 }),
            T({ name: 'Liên hệ', x: 30, y: 340, w: 200, h: 110, text: '0900 000 000\ngiakhanh@email.com\nQuận 7, TP. Hồ Chí Minh', size: 11.5, color: '#FFFFFF', lh: 1.9 }),
            T({ name: 'Tiêu đề kỹ năng', x: 30, y: 520, w: 200, h: 24, text: 'KỸ NĂNG', size: 14, weight: 700, color: '#FFFFFF', ls: 4 }),
            T({ name: 'Kỹ năng', x: 30, y: 560, w: 200, h: 130, text: 'Quản lý nhóm\nChiến lược\nQuản lý dự án\nGiao tiếp', size: 11.5, color: '#FFFFFF', lh: 2 }),
            T({ name: 'Tiêu đề ngôn ngữ', x: 30, y: 740, w: 200, h: 24, text: 'NGÔN NGỮ', size: 14, weight: 700, color: '#FFFFFF', ls: 4 }),
            T({ name: 'Ngôn ngữ', x: 30, y: 780, w: 200, h: 100, text: 'Tiếng Việt: bản ngữ\nTiếng Anh: thành thạo\nTiếng Nhật: cơ bản', size: 11.5, color: '#FFFFFF', lh: 2 }),
            T({ name: 'Tiêu đề kinh nghiệm', x: 285, y: 220, w: 480, h: 24, text: 'KINH NGHIỆM', size: 14, weight: 700, ls: 5 }),
            ...job(262, '05 / 2020 - NAY', 'Quản lý Marketing', 'Công ty Momo', 'Dẫn dắt nhóm, xây dựng chiến dịch, nghiên cứu thị trường và hợp tác với đối tác.'),
            ...job(412, '02 / 2018 - 04 / 2020', 'Chuyên viên Marketing', 'Công ty Borcel', 'Lập kế hoạch dự án, triển khai chiến dịch và quản lý mạng xã hội.'),
            T({ name: 'Tiêu đề học vấn', x: 285, y: 600, w: 480, h: 24, text: 'HỌC VẤN', size: 14, weight: 700, ls: 5 }),
            T({ name: 'Học vấn 1', x: 285, y: 640, w: 480, h: 70, text: 'Thạc sĩ Quản trị Marketing\nĐại học Kinh tế\n2013 - 2015', size: 12.5, lh: 1.6, color: '#374151' }),
            T({ name: 'Học vấn 2', x: 285, y: 730, w: 480, h: 70, text: 'Cử nhân Quản trị Kinh doanh\nĐại học Kinh tế\n2010 - 2013', size: 12.5, lh: 1.6, color: '#374151' }),
        ];
        return finish('#FFFFFF', els);
    }

    const presets = { blank: presetBlank, dark: presetDark, pop: presetPop, mono: presetMono };
    const PRESET_NAMES = { blank: 'Trang trắng', dark: 'Cột tối và ảnh tròn', pop: 'Nhiều màu, khối hình', mono: 'Đen trắng hai cột' };

    return { PW, PH, FONTS, LIMITS, esc, slug, make, cssText, inner, buildHTML, normalize, validate, nextId, presets, PRESET_NAMES };
});
