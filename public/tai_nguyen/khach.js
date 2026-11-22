// Dùng cho trang đăng nhập và khu vực quản trị hệ thống: thông báo nổi và hỏi xác nhận.
(function () {
  function toast(loai, nd) {
    var v = document.getElementById('vung-toast');
    if (!v) return;
    var t = document.createElement('div');
    t.className = 'toast'; t.setAttribute('data-loai', loai);
    var s = document.createElement('span'); s.textContent = nd; t.appendChild(s);
    var b = document.createElement('button'); b.type = 'button'; b.textContent = '×'; b.onclick = function () { t.remove(); };
    t.appendChild(b); v.appendChild(t);
    setTimeout(function () { t.remove(); }, loai === 'loi' ? 12000 : 7000);
  }
  document.querySelectorAll('.thong-bao-noi').forEach(function (n) { toast(n.getAttribute('data-loai'), n.textContent); n.remove(); });
  document.addEventListener('submit', function (e) {
    var f = e.target, m = f.getAttribute && f.getAttribute('data-xac-nhan');
    if (m && !window.confirm(m)) e.preventDefault();
  });
})();
