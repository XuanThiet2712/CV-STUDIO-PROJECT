// Tạo danh sách văn bản mẫu có sẵn để máy chủ nhận biết thiết kế chép lại từ mẫu.
// Chạy lại mỗi khi sửa mẫu khởi đầu: node tools/export-preset-texts.js
const fs = require('fs'), path = require('path');
const C = require('../overlay/public/js/designer-core.js');
const norm = s => String(s).replace(/\s+/g, ' ').trim().toLowerCase();
function list() {
    const set = new Set();
    for (const k of ['dark', 'pop', 'mono']) C.presets[k]().elements.forEach(e => { if (e.type === 'text') { const t = norm(e.text); if (t.length >= 8) set.add(t); } });
    return [...set].sort();
}
const file = path.join(__dirname, '../overlay/resources/data/preset-texts.json');
if (require.main === module) { fs.writeFileSync(file, JSON.stringify(list(), null, 1) + '\n'); console.log('Đã ghi', list().length, 'dòng vào', file); }
module.exports = { list, file };
