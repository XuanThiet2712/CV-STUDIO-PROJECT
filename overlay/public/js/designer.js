/* Giao diện trình thiết kế CV: kéo thả, đổi kích thước, thuộc tính, lớp, lưu, tải về. */
(() => {
    'use strict';
    const C = window.DesignerCore, cfg = window.DESIGNER || {};
    const $ = (s, r = document) => r.querySelector(s);
    const X = {
        page: $('#page'), wrap: $('#pageWrap'), stage: $('#stage'), box: $('#selBox'), props: $('#props'),
        layers: $('#layers'), status: $('#status'), title: $('#title'), file: $('#imgFile'), zoom: $('#zoomLabel'),
    };

    let doc = C.normalize(cfg.doc || C.presets.blank());
    let selId = null, zoom = 1, hist = [JSON.stringify(doc)], hi = 0, dirty = false, saving = false;
    let designId = cfg.id || null, autosaveTimer = null, commitTimer = null, replacing = false;
    let origin = cfg.origin || 'preset';
    const state = { grid: false, snap: false };

    const cur = () => doc.elements.find(e => e.id === selId) || null;
    const node = id => X.page.querySelector(`[data-id="${id}"]`);
    const round = v => Math.round(v * 10) / 10;
    const sn = v => (state.snap ? Math.round(v / 10) * 10 : round(v));
    const title = () => (X.title.value || '').trim() || 'Thiết kế chưa đặt tên';
    const TYPE_LABEL = { text: 'Chữ', rect: 'Hình chữ nhật', ellipse: 'Hình tròn', image: 'Ảnh' };

    function status(msg, bad) { X.status.textContent = msg; X.status.className = 'small ' + (bad ? 'text-danger' : 'text-secondary'); }

    /* ---------- Vẽ ---------- */
    function render() {
        X.page.style.background = doc.page.bg;
        X.page.replaceChildren(...doc.elements.map(e => {
            const d = document.createElement('div');
            d.dataset.id = e.id; d.className = 'de'; d.style.cssText = C.cssText(e); d.innerHTML = C.inner(e);
            return d;
        }));
        renderBox(); renderLayers();
    }
    function refreshNode(e) {
        const d = node(e.id);
        if (d) { d.style.cssText = C.cssText(e); d.innerHTML = C.inner(e); }
        renderBox();
    }
    function renderBox() {
        syncRibbon();
        const e = cur();
        if (!e) { X.box.hidden = true; return; }
        X.box.hidden = false;
        Object.assign(X.box.style, { left: e.x * zoom + 'px', top: e.y * zoom + 'px', width: e.w * zoom + 'px', height: e.h * zoom + 'px' });
    }
    ['nw', 'n', 'ne', 'e', 'se', 's', 'sw', 'w'].forEach(h => {
        const d = document.createElement('i'); d.className = 'h h-' + h; d.dataset.h = h; X.box.append(d);
    });

    function setZoom(z) {
        zoom = Math.min(2, Math.max(0.3, Math.round(z * 100) / 100));
        X.wrap.style.width = C.PW * zoom + 'px'; X.wrap.style.height = C.PH * zoom + 'px';
        X.page.style.transform = `scale(${zoom})`;
        X.zoom.textContent = Math.round(zoom * 100) + '%';
        renderBox();
    }
    const fit = () => setZoom(Math.min(1, (X.stage.clientWidth - 48) / C.PW));

    /* ---------- Lịch sử ---------- */
    function syncUndo() { $('#undoBtn').disabled = hi <= 0; $('#redoBtn').disabled = hi >= hist.length - 1; }
    function markDirty() {
        dirty = true; status('Chưa lưu');
        clearTimeout(autosaveTimer);
        if (designId) autosaveTimer = setTimeout(save, 4000);
    }
    function snapshot() {
        clearTimeout(commitTimer);
        const s = JSON.stringify(doc);
        if (s === hist[hi]) return;
        hist = hist.slice(0, hi + 1); hist.push(s);
        if (hist.length > 25) hist.shift();
        hi = hist.length - 1; markDirty(); syncUndo();
    }
    const commitSoon = () => { clearTimeout(commitTimer); commitTimer = setTimeout(snapshot, 400); };
    function restore(i) {
        if (i < 0 || i >= hist.length) return;
        hi = i; doc = JSON.parse(hist[hi]);
        if (!cur()) selId = null;
        render(); renderPanel(); markDirty(); syncUndo();
    }
    const undo = () => { snapshot(); restore(hi - 1); };
    const redo = () => restore(hi + 1);

    /* ---------- Chọn, kéo, đổi kích thước ---------- */
    function select(id) { selId = id; renderBox(); renderPanel(); renderLayers(); }

    X.stage.addEventListener('pointerdown', ev => {
        if (ev.pointerType === 'mouse' && ev.button !== 0) return;
        const h = ev.target.closest('[data-h]'), de = ev.target.closest('.de');
        if (h) return startDrag(ev, 'resize', h.dataset.h);
        if (de) { select(de.dataset.id); return startDrag(ev, 'move'); }
        select(null);
    });
    X.stage.addEventListener('dblclick', ev => {
        const de = ev.target.closest('.de');
        if (!de) return;
        select(de.dataset.id);
        const t = $('[data-k="text"]', X.props);
        if (t) { t.focus(); t.select(); }
    });

    function startDrag(ev, mode, handle) {
        const e = cur();
        if (!e) return;
        ev.preventDefault();
        const d = { sx: ev.clientX, sy: ev.clientY, o: { x: e.x, y: e.y, w: e.w, h: e.h }, moved: false };
        const move = m => {
            const dx = (m.clientX - d.sx) / zoom, dy = (m.clientY - d.sy) / zoom;
            if (!d.moved && Math.hypot(dx, dy) < 2) return;
            d.moved = true;
            if (mode === 'move') { e.x = sn(d.o.x + dx); e.y = sn(d.o.y + dy); }
            else {
                let { x, y, w, h } = d.o;
                if (handle.includes('e')) w = Math.max(8, d.o.w + dx);
                if (handle.includes('s')) h = Math.max(8, d.o.h + dy);
                if (handle.includes('w')) { w = Math.max(8, d.o.w - dx); x = d.o.x + d.o.w - w; }
                if (handle.includes('n')) { h = Math.max(8, d.o.h - dy); y = d.o.y + d.o.h - h; }
                Object.assign(e, { x: sn(x), y: sn(y), w: sn(w), h: sn(h) });
            }
            refreshNode(e); syncGeometry();
        };
        const up = () => {
            removeEventListener('pointermove', move); removeEventListener('pointerup', up); removeEventListener('pointercancel', up);
            if (d.moved) snapshot();
        };
        addEventListener('pointermove', move); addEventListener('pointerup', up); addEventListener('pointercancel', up);
    }

    /* ---------- Bảng thuộc tính ---------- */
    const isText = e => e.type === 'text', isImg = e => e.type === 'image', notEllipse = e => e.type !== 'ellipse';
    const CONTROLS = [
        { k: 'text', t: 'area', label: 'Nội dung', when: isText },
        { k: 'font', t: 'select', label: 'Phông chữ', when: isText, opts: C.FONTS.map(f => [f, f]) },
        { k: 'size', t: 'num', label: 'Cỡ chữ', when: isText, min: 6, max: 600, step: 1 },
        { k: 'weight', t: 'select', label: 'Độ đậm', when: isText, opts: [[400, 'Thường'], [500, 'Vừa'], [600, 'Đậm vừa'], [700, 'Đậm'], [800, 'Rất đậm']] },
        { k: 'align', t: 'select', label: 'Căn lề', when: isText, opts: [['left', 'Trái'], ['center', 'Giữa'], ['right', 'Phải']] },
        { k: 'color', t: 'color', label: 'Màu chữ', when: isText },
        { k: 'italic', t: 'check', label: 'Chữ nghiêng', when: isText },
        { k: 'upper', t: 'check', label: 'IN HOA', when: isText },
        { k: 'lh', t: 'num', label: 'Giãn dòng', when: isText, min: 0.8, max: 3, step: 0.05 },
        { k: 'ls', t: 'num', label: 'Giãn chữ (px)', when: isText, min: -5, max: 40, step: 0.5 },
        { k: 'fit', t: 'select', label: 'Cách đặt ảnh', when: isImg, opts: [['cover', 'Lấp đầy khung'], ['contain', 'Vừa khung']] },
        { k: 'fill', t: 'color', label: 'Màu nền', none: true },
        { k: 'stroke', t: 'color', label: 'Màu viền', none: true },
        { k: 'sw', t: 'num', label: 'Độ dày viền', min: 0, max: 60, step: 1 },
        { k: 'radius', t: 'num', label: 'Bo góc', when: notEllipse, min: 0, max: 10000, step: 1 },
        { k: 'opacity', t: 'range', label: 'Độ trong', min: 0, max: 1, step: 0.05 },
    ];

    function field(c, e) {
        const v = e[c.k], id = 'f-' + c.k, E = C.esc;
        const label = `<label class="pl" for="${id}">${c.label}</label>`;
        if (c.t === 'area') return label + `<textarea id="${id}" class="form-control form-control-sm" data-k="${c.k}" rows="4" maxlength="${C.LIMITS.text}">${E(v)}</textarea>`;
        if (c.t === 'select') return label + `<select id="${id}" class="form-select form-select-sm" data-k="${c.k}">${c.opts.map(([val, lab]) => `<option value="${E(val)}"${String(val) === String(v) ? ' selected' : ''}>${E(lab)}</option>`).join('')}</select>`;
        if (c.t === 'num' || c.t === 'range') return label + `<input id="${id}" class="${c.t === 'range' ? 'form-range' : 'form-control form-control-sm'}" type="${c.t === 'range' ? 'range' : 'number'}" data-k="${c.k}" min="${c.min}" max="${c.max}" step="${c.step}" value="${E(v)}">`;
        if (c.t === 'check') return `<label class="form-check small"><input type="checkbox" class="form-check-input" data-k="${c.k}"${v ? ' checked' : ''}> ${c.label}</label>`;
        const none = v === 'none';
        return label + `<div class="d-flex align-items-center gap-3"><input id="${id}" type="color" class="form-control form-control-color" data-k="${c.k}" value="${none ? '#ffffff' : E(v)}"${none ? ' disabled' : ''}>` +
            (c.none ? `<label class="form-check small mb-0"><input type="checkbox" class="form-check-input" data-none="${c.k}"${none ? ' checked' : ''}> Không</label>` : '') + '</div>';
    }

    function renderPanel() {
        const e = cur();
        if (!e) {
            X.props.innerHTML = `<h2 class="h6 fw-bold">Trang</h2><label class="pl" for="f-bg">Màu nền trang</label><input id="f-bg" type="color" class="form-control form-control-color" data-k="bg" value="${C.esc(doc.page.bg)}">` +
                '<p class="small text-secondary mt-3 mb-0">Bấm vào một phần tử trên trang để chỉnh. Kéo để di chuyển, kéo các chấm ở viền để đổi kích thước, bấm đúp vào chữ để sửa nội dung.</p>';
            return;
        }
        const geo = ['x', 'y', 'w', 'h'].map(k => `<div class="col-3"><label class="pl" for="g-${k}">${k.toUpperCase()}</label><input id="g-${k}" type="number" class="form-control form-control-sm px-1" data-k="${k}" value="${round(e[k])}" step="1"></div>`).join('');
        const act = (a, t) => `<button type="button" class="btn btn-sm btn-outline-secondary" data-act="${a}">${t}</button>`;
        X.props.innerHTML =
            `<h2 class="h6 fw-bold mb-2">${TYPE_LABEL[e.type]}</h2>` +
            `<div class="d-flex flex-wrap gap-1 mb-3">${act('front', 'Lên trên cùng')}${act('up', 'Lên')}${act('down', 'Xuống')}${act('back', 'Xuống dưới cùng')}${act('dup', 'Nhân bản')}${isImg(e) ? act('replace', 'Đổi ảnh') : ''}<button type="button" class="btn btn-sm btn-outline-danger" data-act="del">Xóa</button></div>` +
            `<label class="pl" for="f-name">Tên lớp</label><input id="f-name" class="form-control form-control-sm mb-2" data-k="name" maxlength="${C.LIMITS.name}" value="${C.esc(e.name)}">` +
            `<div class="row g-2 mb-2">${geo}</div>` +
            CONTROLS.filter(c => !c.when || c.when(e)).map(c => `<div class="mb-2">${field(c, e)}</div>`).join('');
    }

    function syncGeometry() {
        const e = cur();
        if (!e) return;
        ['x', 'y', 'w', 'h'].forEach(k => { const i = $(`[data-k="${k}"]`, X.props); if (i && document.activeElement !== i) i.value = round(e[k]); });
    }

    X.props.addEventListener('input', ev => {
        const t = ev.target;
        if (t.dataset.k === 'bg') { doc.page.bg = t.value; X.page.style.background = t.value; commitSoon(); return; }
        const e = cur();
        if (!e) return;
        if (t.dataset.none) {
            const ci = t.closest('div').querySelector('input[type=color]');
            e[t.dataset.none] = t.checked ? 'none' : ci.value; ci.disabled = t.checked;
        } else if (t.dataset.k) {
            const k = t.dataset.k;
            if (t.type === 'checkbox') e[k] = t.checked;
            else if (t.type === 'number' || t.type === 'range') { const n = parseFloat(t.value); if (!isFinite(n)) return; e[k] = n; }
            else e[k] = k === 'weight' ? +t.value : t.value;
            if (k === 'name') renderLayers();
        } else return;
        refreshNode(e); commitSoon();
    });
    function alignToPage(e, a) {
        if (a === 'pg-left') e.x = 0;
        else if (a === 'pg-right') e.x = round(C.PW - e.w);
        else if (a === 'pg-hcenter') e.x = round((C.PW - e.w) / 2);
        else if (a === 'pg-top') e.y = 0;
        else if (a === 'pg-bottom') e.y = round(C.PH - e.h);
        else if (a === 'pg-vcenter') e.y = round((C.PH - e.h) / 2);
    }
    function act(a) {
        const arr = doc.elements, i = arr.findIndex(e => e.id === selId);
        if (i < 0) return;
        if (a === 'del') { arr.splice(i, 1); selId = null; }
        else if (a === 'dup') {
            if (arr.length >= C.LIMITS.elements) return status('Đã đạt số phần tử tối đa', true);
            const c = JSON.parse(JSON.stringify(arr[i])); c.id = C.nextId(doc); c.x += 20; c.y += 20; arr.push(c); selId = c.id;
        } else if (a === 'front') arr.push(arr.splice(i, 1)[0]);
        else if (a === 'back') arr.unshift(arr.splice(i, 1)[0]);
        else if (a === 'up' && i < arr.length - 1) [arr[i], arr[i + 1]] = [arr[i + 1], arr[i]];
        else if (a === 'down' && i > 0) [arr[i], arr[i - 1]] = [arr[i - 1], arr[i]];
        else if (a === 'replace') { if (arr[i].type !== 'image') return; replacing = true; X.file.click(); return; }
        else if (a.startsWith('pg-')) alignToPage(arr[i], a);
        else return;
        render(); renderPanel(); snapshot();
    }
    document.addEventListener('click', ev => { const b = ev.target.closest('[data-act]'); if (b && !b.disabled) act(b.dataset.act); });

    function renderLayers() {
        X.layers.innerHTML = doc.elements.slice().reverse().map(e =>
            `<button type="button" class="layer${e.id === selId ? ' on' : ''}" data-sel="${C.esc(e.id)}"><span class="layer-type">${TYPE_LABEL[e.type]}</span> ${C.esc(e.name || (e.type === 'text' ? (e.text || '').slice(0, 24) : ''))}</button>`).join('') ||
            '<p class="small text-secondary mb-0">Chưa có phần tử nào.</p>';
    }
    X.layers.addEventListener('click', ev => { const b = ev.target.closest('[data-sel]'); if (b) select(b.dataset.sel); });

    /* ---------- Thêm phần tử ---------- */
    function add(type, extra) {
        if (doc.elements.length >= C.LIMITS.elements) return status(`Đã đạt tối đa ${C.LIMITS.elements} phần tử`, true);
        const base = {
            text: { type: 'text', name: 'Văn bản', x: 80, y: 80, w: 300, h: 60, text: 'Nhập nội dung', size: 22 },
            rect: { type: 'rect', name: 'Hình chữ nhật', x: 80, y: 80, w: 240, h: 120, fill: '#4F46E5' },
            ellipse: { type: 'ellipse', name: 'Hình tròn', x: 80, y: 80, w: 160, h: 160, fill: '#4F46E5' },
            line: { type: 'rect', name: 'Đường kẻ', x: 80, y: 80, w: 300, h: 3, fill: '#111827' },
            image: { type: 'image', name: 'Ảnh', x: 80, y: 80, w: 200, h: 200 },
        }[type];
        const e = C.make(base.type, Object.assign({}, base, extra));
        e.id = C.nextId(doc); doc.elements.push(e); selId = e.id;
        render(); renderPanel(); snapshot();
    }
    document.querySelectorAll('[data-add]').forEach(b => b.addEventListener('click', () => add(b.dataset.add)));

    /* ---------- Ảnh ---------- */
    const loadImage = src => new Promise((res, rej) => { const i = new Image(); i.onload = () => res(i); i.onerror = rej; i.src = src; });

    async function readImage(file) {
        let max = 900;
        for (let tries = 0; tries < 3; tries++) {
            const bmp = await createImageBitmap(file), s = Math.min(1, max / Math.max(bmp.width, bmp.height));
            const c = Object.assign(document.createElement('canvas'), { width: Math.round(bmp.width * s), height: Math.round(bmp.height * s) });
            const ctx = c.getContext('2d'), png = file.type === 'image/png' && tries === 0;
            if (!png) { ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, c.width, c.height); }
            ctx.drawImage(bmp, 0, 0, c.width, c.height);
            const url = c.toDataURL(png ? 'image/png' : 'image/jpeg', 0.85);
            if (url.length <= C.LIMITS.image) return { url, w: c.width, h: c.height };
            max = Math.round(max * 0.7);
        }
        throw new Error('Ảnh quá lớn, hãy chọn ảnh nhỏ hơn');
    }
    $('#addImage').addEventListener('click', () => { replacing = false; X.file.click(); });
    X.file.addEventListener('change', async () => {
        const f = X.file.files[0];
        X.file.value = '';
        if (!f) return;
        try {
            const img = await readImage(f);
            if (replacing && cur() && cur().type === 'image') { cur().src = img.url; refreshNode(cur()); snapshot(); }
            else { const k = Math.min(1, 260 / Math.max(img.w, img.h)); add('image', { src: img.url, w: Math.round(img.w * k), h: Math.round(img.h * k) }); }
        } catch (err) { status(err.message || 'Không đọc được ảnh này', true); }
        replacing = false;
    });

    // Ảnh đại diện mẫu: hình người vẽ đơn giản, tạo ngay trên trình duyệt
    const AVATARS = [
        ['#F2C9A5', '#2B2D42', true, '#4F46E5'], ['#E0AC83', '#1F1F1F', false, '#0F766E'],
        ['#F5D3B8', '#4A3427', true, '#B45309'], ['#C98F66', '#1F1F1F', false, '#1E3A8A'],
    ];
    async function avatarPng(i = 0) {
        const [skin, hair, long, shirt] = AVATARS[i % AVATARS.length];
        const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 80" width="300" height="400"><rect width="60" height="80" fill="#E6EAF7"/>` +
            (long ? `<path d="M15 36c-2-15 6-26 15-26s17 11 15 26c1 9-1 17-4 22H19c-3-5-5-13-4-22z" fill="${hair}"/>` : '') +
            `<path d="M6 80c0-18 10-26 24-26s24 8 24 26z" fill="${shirt}"/><rect x="25" y="44" width="10" height="12" rx="4" fill="${skin}"/>` +
            `<ellipse cx="30" cy="33" rx="12" ry="14" fill="${skin}"/><path d="M17 31c-1-13 7-21 14-21s14 6 13 20c-3-6-7-9-13-9s-10 3-14 10z" fill="${hair}"/></svg>`;
        const im = await loadImage('data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg));
        const c = Object.assign(document.createElement('canvas'), { width: 300, height: 400 });
        c.getContext('2d').drawImage(im, 0, 0, 300, 400);
        return c.toDataURL('image/png');
    }
    $('#addAvatar').addEventListener('click', async () => {
        try { add('image', { name: 'Ảnh đại diện mẫu', src: await avatarPng(Math.floor(Math.random() * AVATARS.length)), w: 150, h: 200 }); }
        catch (err) { status('Không tạo được ảnh mẫu', true); }
    });
    async function resolveAvatars(d) {
        let i = 0;
        for (const e of d.elements) if (e.src === '@avatar') e.src = await avatarPng(i++);
        return d;
    }

    /* ---------- Mẫu khởi đầu ---------- */
    async function applyPreset(key, ask) {
        if (!C.presets[key]) return;
        if (ask && doc.elements.length && !confirm('Thay toàn bộ thiết kế hiện tại bằng mẫu này?')) return;
        try { doc = await resolveAvatars(C.presets[key]()); } catch (err) { return status('Không tải được mẫu', true); }
        if (key !== 'blank') taint('preset');
        selId = null; render(); renderPanel(); snapshot();
    }
    $('#preset').addEventListener('change', async ev => { const k = ev.target.value; ev.target.value = ''; if (k) await applyPreset(k, true); });

    /* ---------- Ảnh thu nhỏ (vẽ lại bằng canvas) ---------- */
    function rrect(ctx, x, y, w, h, r) {
        r = Math.max(0, Math.min(r, w / 2, h / 2));
        ctx.beginPath(); ctx.moveTo(x + r, y); ctx.arcTo(x + w, y, x + w, y + h, r); ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r); ctx.arcTo(x, y, x + w, y, r); ctx.closePath();
    }
    function drawText(ctx, e) {
        ctx.fillStyle = e.color; ctx.textBaseline = 'top';
        ctx.font = `${e.italic ? 'italic ' : ''}${e.weight} ${e.size}px '${e.font}', Arial, sans-serif`;
        const text = e.upper ? (e.text || '').toUpperCase() : (e.text || ''), lh = e.size * e.lh, lines = [];
        text.split('\n').forEach(par => {
            let line = '';
            par.split(' ').forEach(w => { const t = line ? line + ' ' + w : w; if (ctx.measureText(t).width > e.w && line) { lines.push(line); line = w; } else line = t; });
            lines.push(line);
        });
        let y = e.y;
        lines.forEach(l => {
            if (y > e.y + e.h) return;
            const w = ctx.measureText(l).width, x = e.align === 'center' ? e.x + (e.w - w) / 2 : e.align === 'right' ? e.x + e.w - w : e.x;
            ctx.fillText(l, x, y + (lh - e.size) / 2); y += lh;
        });
    }
    async function drawEl(ctx, e) {
        ctx.save(); ctx.globalAlpha = e.opacity;
        const r = e.type === 'ellipse' ? Math.min(e.w, e.h) / 2 : (e.radius || 0);
        rrect(ctx, e.x, e.y, e.w, e.h, r);
        if (e.fill !== 'none') { ctx.fillStyle = e.fill; ctx.fill(); }
        ctx.save(); ctx.clip();
        if (e.type === 'image' && e.src) {
            try {
                const im = await loadImage(e.src), k = (e.fit === 'contain' ? Math.min : Math.max)(e.w / im.width, e.h / im.height);
                ctx.drawImage(im, e.x + (e.w - im.width * k) / 2, e.y + (e.h - im.height * k) / 2, im.width * k, im.height * k);
            } catch (err) { /* bỏ qua ảnh lỗi */ }
        }
        if (e.type === 'text') drawText(ctx, e);
        ctx.restore();
        if (e.sw > 0 && e.stroke !== 'none') {
            ctx.lineWidth = e.sw; ctx.strokeStyle = e.stroke;
            rrect(ctx, e.x + e.sw / 2, e.y + e.sw / 2, e.w - e.sw, e.h - e.sw, r - e.sw / 2); ctx.stroke();
        }
        ctx.restore();
    }
    async function thumbnail(width = 360) {
        const s = width / C.PW, c = Object.assign(document.createElement('canvas'), { width, height: Math.round(C.PH * s) });
        const ctx = c.getContext('2d');
        ctx.scale(s, s); ctx.fillStyle = doc.page.bg; ctx.fillRect(0, 0, C.PW, C.PH);
        for (const e of doc.elements) await drawEl(ctx, e);
        return c.toDataURL('image/jpeg', 0.8);
    }

    /* ---------- Lưu ---------- */
    async function save() {
        if (saving) return;
        clearTimeout(autosaveTimer); snapshot();
        if (doc.elements.some(e => e.src === '@avatar')) return status('Ảnh mẫu chưa sẵn sàng, thử lại sau ít giây', true);
        const errs = C.validate(doc);
        if (errs.length) return status(errs[0], true);
        saving = true; status('Đang lưu...');
        try {
            let thumb = null;
            try { thumb = await thumbnail(); } catch (err) { /* vẫn lưu được khi không tạo được ảnh thu nhỏ */ }
            const res = await fetch(designId ? `${cfg.base}/${designId}` : cfg.base, {
                method: designId ? 'PUT' : 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': cfg.csrf },
                body: JSON.stringify({ title: title(), doc, thumb, origin: origin === 'purchased' ? undefined : origin }),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(data.message || ('Lỗi ' + res.status));
            designId = data.id; dirty = false; status('Đã lưu');
            if (data.edit) history.replaceState(null, '', data.edit);
        } catch (err) { status('Lưu thất bại: ' + err.message, true); }
        finally { saving = false; }
    }
    $('#saveBtn').addEventListener('click', save);
    X.title.addEventListener('input', markDirty);
    addEventListener('beforeunload', ev => { if (dirty) { ev.preventDefault(); ev.returnValue = ''; } });

    /* ---------- Tải về ---------- */
    function download(name, mime, text) {
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([text], { type: mime })); a.download = name;
        document.body.append(a); a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    }
    const ready = () => { const bad = C.validate(doc); if (bad.length) { status(bad[0], true); return false; } return true; };
    $('#dlHtml').addEventListener('click', ev => { ev.preventDefault(); if (ready()) download(C.slug(title()) + '.html', 'text/html;charset=utf-8', C.buildHTML(doc, title())); });
    $('#dlWord').addEventListener('click', ev => { ev.preventDefault(); if (ready()) download(C.slug(title()) + '.doc', 'application/msword', '\ufeff' + C.buildHTML(doc, title(), { word: true })); });
    $('#dlPdf').addEventListener('click', ev => { ev.preventDefault(); select(null); setTimeout(() => window.print(), 80); });

    /* ---------- Điều khiển chung ---------- */
    $('#undoBtn').addEventListener('click', undo);
    $('#redoBtn').addEventListener('click', redo);
    $('#zoomIn').addEventListener('click', () => setZoom(zoom + 0.1));
    $('#zoomOut').addEventListener('click', () => setZoom(zoom - 0.1));
    $('#zoomFit').addEventListener('click', fit);

    addEventListener('keydown', ev => {
        const mod = ev.ctrlKey || ev.metaKey, key = (ev.key || '').toLowerCase();
        if (mod && key === 's') { ev.preventDefault(); return save(); }
        if (/^(INPUT|TEXTAREA|SELECT)$/.test(ev.target.tagName)) return;
        const e = cur();
        if (mod && key === 'z') { ev.preventDefault(); ev.shiftKey ? redo() : undo(); }
        else if (mod && key === 'y') { ev.preventDefault(); redo(); }
        else if (mod && key === 'd' && e) { ev.preventDefault(); X.props.querySelector('[data-act="dup"]')?.click(); }
        else if ((ev.key === 'Delete' || ev.key === 'Backspace') && e) { ev.preventDefault(); X.props.querySelector('[data-act="del"]')?.click(); }
        else if (e && ev.key.startsWith('Arrow')) {
            ev.preventDefault();
            const s = ev.shiftKey ? 10 : 1;
            if (ev.key === 'ArrowLeft') e.x -= s; if (ev.key === 'ArrowRight') e.x += s;
            if (ev.key === 'ArrowUp') e.y -= s; if (ev.key === 'ArrowDown') e.y += s;
            refreshNode(e); syncGeometry(); commitSoon();
        }
    });

    /* ---------- Nguồn gốc thiết kế (chỉ thiết kế tự vẽ từ trang trắng mới bán được) ---------- */
    const ORIGIN_TEXT = { scratch: ['Tự thiết kế, có thể bán', 'ok'], preset: ['Từ mẫu có sẵn, không bán được', 'wait'], import: ['Nhập từ CV, không bán được', 'wait'], purchased: ['Đã mua, không bán lại được', 'wait'] };
    function showOrigin() {
        const b = $('#originBadge'), t = ORIGIN_TEXT[origin] || ORIGIN_TEXT.preset;
        if (b) { b.textContent = t[0]; b.className = 'chip ' + t[1]; }
    }
    function taint(kind) { if (origin === 'scratch') { origin = kind; showOrigin(); } }

    /* ---------- Thanh công cụ kiểu Word ---------- */
    const stateOf = (k, e) => ({ bold: e.weight >= 700, italic: !!e.italic, upper: !!e.upper, 'align-left': e.align === 'left', 'align-center': e.align === 'center', 'align-right': e.align === 'right', round: e.type === 'ellipse' || e.radius >= 9999 })[k];
    function syncRibbon() {
        const e = cur(), isTxt = !!e && e.type === 'text';
        document.querySelectorAll('[data-needs]').forEach(n => {
            const need = n.dataset.needs;
            n.disabled = !e || (need === 'text' && !isTxt) || (need === 'image' && e.type !== 'image');
        });
        const val = (id, v) => { const n = $(id); if (n && n !== document.activeElement && v !== undefined) n.value = v; };
        if (e) {
            val('#rbFont', isTxt ? e.font : undefined); val('#rbSize', isTxt ? e.size : undefined); val('#rbColor', isTxt ? e.color : undefined);
            val('#rbFill', e.fill !== 'none' ? e.fill : '#ffffff'); val('#rbStroke', e.stroke !== 'none' ? e.stroke : '#111827'); val('#rbOpacity', e.opacity);
        }
        document.querySelectorAll('[data-state]').forEach(n => n.classList.toggle('on', !!e && !!stateOf(n.dataset.state, e)));
        document.querySelectorAll('[data-cmd="grid"]').forEach(n => n.classList.toggle('on', state.grid));
        document.querySelectorAll('[data-cmd="snap"]').forEach(n => n.classList.toggle('on', state.snap));
    }
    const quick = obj => { const e = cur(); if (!e) return; Object.assign(e, obj); refreshNode(e); commitSoon(); };
    document.addEventListener('click', ev => {
        const b = ev.target.closest('[data-cmd]');
        if (!b || b.disabled) return;
        const c = b.dataset.cmd, e = cur();
        if (c === 'grid') { state.grid = !state.grid; X.page.classList.toggle('show-grid', state.grid); return syncRibbon(); }
        if (c === 'snap') { state.snap = !state.snap; return syncRibbon(); }
        if (!e) return;
        const map = { bold: { weight: e.weight >= 700 ? 400 : 700 }, italic: { italic: !e.italic }, upper: { upper: !e.upper }, 'align-left': { align: 'left' }, 'align-center': { align: 'center' }, 'align-right': { align: 'right' }, round: { radius: e.radius >= 9999 ? 0 : 9999 }, fillnone: { fill: 'none' } };
        if (map[c]) { quick(map[c]); renderPanel(); }
    });
    const onInput = (id, fn) => { const n = $(id); if (n) n.addEventListener('input', ev => { if (cur()) { fn(ev.target.value); renderPanel(); } }); };
    onInput('#rbFont', v => quick({ font: v }));
    onInput('#rbSize', v => { const n = parseFloat(v); if (n >= 6 && n <= 600) quick({ size: n }); });
    onInput('#rbColor', v => quick({ color: v }));
    onInput('#rbFill', v => quick({ fill: v }));
    onInput('#rbStroke', v => quick({ stroke: v, sw: Math.max(cur().sw, 1) }));
    onInput('#rbOpacity', v => quick({ opacity: parseFloat(v) }));
    document.querySelectorAll('.rtab').forEach(t => t.addEventListener('click', () => {
        document.querySelectorAll('.rtab').forEach(x => x.classList.toggle('on', x === t));
        document.querySelectorAll('.rpanel').forEach(p => { p.hidden = p.dataset.panel !== t.dataset.tab; });
    }));

    /* ---------- Trợ lý AI và nhập từ CV ---------- */
    const dlgAi = $('#aiDialog'), dlgImport = $('#importDialog');
    let aiTarget = null;
    const jsonHeaders = () => ({ 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': cfg.csrf });

    async function runAi(mode) {
        let e = cur(), text = e && e.type === 'text' ? (e.text || '') : '';
        if (mode === 'summary' && !text.trim()) {
            text = (window.prompt('Bạn ứng tuyển vị trí nào, có kinh nghiệm và điểm mạnh gì?') || '').trim();
            if (!text) return;
            e = null;
        } else if (!text.trim()) return status('Hãy chọn một khối chữ có nội dung trước khi dùng trợ lý AI', true);
        aiTarget = e ? e.id : null;
        $('#aiNote').textContent = 'Đang nhờ trợ lý AI...'; $('#aiResult').value = ''; $('#aiApply').disabled = true; dlgAi.hidden = false;
        try {
            const res = await fetch(cfg.aiUrl, { method: 'POST', headers: jsonHeaders(), body: JSON.stringify({ mode, text }) });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(data.message || ('Lỗi ' + res.status));
            $('#aiResult').value = data.result;
            $('#aiNote').textContent = 'Xem kết quả, sửa nếu cần rồi bấm Áp dụng. Kết quả của AI chỉ để tham khảo.';
            $('#aiApply').disabled = false;
        } catch (err) { $('#aiNote').textContent = 'Không làm được: ' + err.message; }
    }
    document.querySelectorAll('[data-ai]').forEach(b => b.addEventListener('click', () => runAi(b.dataset.ai)));
    $('#aiCancel').addEventListener('click', () => { dlgAi.hidden = true; });
    $('#aiApply').addEventListener('click', () => {
        const text = $('#aiResult').value.trim().slice(0, C.LIMITS.text);
        if (!text) return;
        const t = aiTarget && doc.elements.find(e => e.id === aiTarget);
        if (t) { t.text = text; refreshNode(t); renderPanel(); snapshot(); }
        else add('text', { name: 'Mục tiêu nghề nghiệp', w: 460, h: 120, size: 14, text });
        dlgAi.hidden = true;
    });

    const layoutFor = style => (style === 'sidebar' ? 'sidebar' : (style === 'modern' || style === 'bold') ? 'band' : 'one');
    $('#importCvSelect').addEventListener('change', ev => { const o = ev.target.selectedOptions[0]; if (o) $('#importLayout').value = layoutFor(o.dataset.style); });
    $('#importCv').addEventListener('click', () => {
        if (!cfg.cvs || !cfg.cvs.length) return status('Bạn chưa có CV nào trong CV Builder để nhập', true);
        $('#importCvSelect').innerHTML = cfg.cvs.map(c => `<option value="${+c.id}" data-style="${C.esc(c.style)}">${C.esc(c.title)}</option>`).join('');
        $('#importLayout').value = layoutFor(cfg.cvs[0].style);
        dlgImport.hidden = false;
    });
    $('#importCancel').addEventListener('click', () => { dlgImport.hidden = true; });
    $('#importGo').addEventListener('click', async () => {
        const id = $('#importCvSelect').value, layout = $('#importLayout').value;
        if (doc.elements.length && !confirm('Thay toàn bộ thiết kế hiện tại bằng nội dung từ CV này?')) return;
        try {
            const res = await fetch(`${cfg.importBase}/${id}`, { headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error('Lỗi ' + res.status);
            const { doc: next, warnings } = C.fromCv(await res.json(), { layout });
            doc = next; selId = null; taint('import');
            render(); renderPanel(); snapshot(); dlgImport.hidden = true;
            status(warnings[0] || 'Đã nhập nội dung từ CV. Giờ bạn kéo thả, đổi màu cho đẹp theo ý mình.', warnings.length > 0);
        } catch (err) { status('Không nhập được CV: ' + err.message, true); }
    });
    addEventListener('keydown', ev => { if (ev.key === 'Escape') { dlgAi.hidden = true; dlgImport.hidden = true; } });

    /* ---------- Khởi động ---------- */
    showOrigin();
    render(); renderPanel(); fit(); syncUndo();
    status(designId ? 'Đã lưu' : 'Chưa lưu');
    if (!cfg.doc && cfg.preset) applyPreset(cfg.preset, false);
    window.__designer = { get doc() { return doc; }, get origin() { return origin; }, select, add, save, undo, redo, thumbnail, runAi };
})();
