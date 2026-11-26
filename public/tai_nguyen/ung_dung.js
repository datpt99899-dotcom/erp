// Giao diện nhiều tab của khu vực công ty: mở trang trong tab, menu lớn, thanh biểu tượng, hộp xác nhận.
(function () {
  'use strict';
  var E = window.ERP;
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var vungTab = $('#vung-tab'), thanhTab = $('#thanh-tab');
  var tabs = [], hienTai = null, idTiep = 1, yeuThich = [];
  var KHOA_LUU = 'erp_tabs_' + String(E.csrf).slice(0, 10);

  // ---------- Tiện ích ----------
  function h(tag, thuoc, con) {
    var el = document.createElement(tag);
    Object.keys(thuoc || {}).forEach(function (k) {
      if (k === 'text') el.textContent = thuoc[k]; else if (k === 'class') el.className = thuoc[k]; else el.setAttribute(k, thuoc[k]);
    });
    (con || []).forEach(function (c) { el.appendChild(typeof c === 'string' ? document.createTextNode(c) : c); });
    return el;
  }
  function toast(loai, nd) {
    var t = h('div', { 'class': 'toast', 'data-loai': loai }, [h('span', { text: nd }), h('button', { type: 'button', text: '×' })]);
    t.lastChild.onclick = function () { t.remove(); };
    $('#vung-toast').appendChild(t);
    setTimeout(function () { t.remove(); }, loai === 'loi' ? 12000 : 7000);
  }
  function gomThongBao(goc) {
    $$('.thong-bao-noi', goc).forEach(function (n) { toast(n.getAttribute('data-loai'), n.textContent); n.remove(); });
  }
  function duongNoiBo(href) {
    try {
      var u = new URL(href, location.href);
      if (u.origin !== location.origin) return null;
      return u.pathname + u.search;
    } catch (e) { return null; }
  }
  function luu(k, v) { try { sessionStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
  function doc(k) { try { return JSON.parse(sessionStorage.getItem(k)); } catch (e) { return null; } }
  var tienDo = $('#thanh-tien-do');
  function batTienDo(b) {
    if (b) { tienDo.style.width = '70%'; } else { tienDo.style.width = '100%'; setTimeout(function () { tienDo.style.width = '0'; }, 250); }
  }

  // ---------- Hộp xác nhận ----------
  function xacNhan(nd) {
    return new Promise(function (xong) {
      var hop = $('#hop-xac-nhan');
      $('#xn-noi-dung').textContent = nd;
      hop.classList.add('hien');
      function dong(kq) { hop.classList.remove('hien'); $('#xn-dong-y').onclick = $('#xn-huy').onclick = null; xong(kq); }
      $('#xn-dong-y').onclick = function () { dong(true); };
      $('#xn-huy').onclick = function () { dong(false); };
      $('#xn-dong-y').focus();
    });
  }

  // ---------- Tab ----------
  function veTab() {
    thanhTab.textContent = '';
    tabs.forEach(function (t) {
      var d = h('div', { 'class': 'tab' + (t === hienTai ? ' dang-chon' : ''), title: t.tieuDe }, [
        h('span', { 'class': 'tieu-de', text: t.tieuDe || 'Đang tải…' })
      ]);
      var x = h('button', { 'class': 'dong-tab', type: 'button', title: 'Đóng tab' });
      x.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
      x.onclick = function (e) { e.stopPropagation(); dongTab(t); };
      d.appendChild(x);
      d.onclick = function () { chonTab(t); };
      d.onauxclick = function (e) { if (e.button === 1) dongTab(t); };
      thanhTab.appendChild(d);
    });
    luu(KHOA_LUU, { tabs: tabs.map(function (t) { return { url: t.url, tieuDe: t.tieuDe }; }), hienTai: tabs.indexOf(hienTai) });
  }
  function taoTab(url, tieuDe, el) {
    var t = { id: idTiep++, url: url, tieuDe: tieuDe || '', el: el || h('div', { 'class': 'tab-noi-dung' }), daTai: !!el };
    if (!el) vungTab.appendChild(t.el);
    tabs.push(t);
    return t;
  }
  function chonTab(t) {
    hienTai = t;
    tabs.forEach(function (x) { x.el.classList.toggle('dang-chon', x === t); });
    document.title = (t.tieuDe || '') + ' · ' + E.tenHeThong;
    try { history.replaceState(null, '', t.url); } catch (e) {}
    veTab();
    if (!t.daTai) tai(t, t.url);
    capNhatSidebar(t.url);
    t.el.scrollIntoView && vungTab.scrollTo(0, 0);
    ganBoLoc();
  }
  function dongTab(t) {
    var i = tabs.indexOf(t);
    t.el.remove(); tabs.splice(i, 1);
    if (!tabs.length) { var m = taoTab(E.trangChu, ''); chonTab(m); return; }
    if (t === hienTai) chonTab(tabs[Math.min(i, tabs.length - 1)]); else veTab();
  }
  function moTab(url) {
    var co = tabs.filter(function (t) { return t.url === url; })[0];
    if (co) { chonTab(co); return; }
    chonTab(taoTab(url, ''));
  }

  // ---------- Tải nội dung vào tab ----------
  function tai(t, url, tuyChon) {
    tuyChon = tuyChon || {};
    var hd = Object.assign({ 'X-Yeu-Cau-Tab': '1', 'X-Requested-With': 'XMLHttpRequest' }, tuyChon.headers || {});
    t.el.classList.add('dang-tai'); batTienDo(true);
    return fetch(url, Object.assign({ credentials: 'same-origin', headers: hd }, tuyChon, { headers: hd }))
      .then(function (r) {
        if (r.status === 401) { location.href = r.headers.get('X-Vi-Tri') || E.goc + '/dang-nhap'; return null; }
        return r.text().then(function (txt) { return { r: r, txt: txt }; });
      })
      .then(function (kq) {
        if (!kq) return;
        var tmp = h('div'); tmp.innerHTML = kq.txt;
        var nd = tmp.querySelector('.noi-dung-trang');
        if (!nd) { location.href = kq.r.url; return; }
        var moi = duongNoiBo(kq.r.url) || url;
        // Nếu địa chỉ sau chuyển hướng đã mở ở tab khác thì dùng tab đó và đóng tab này.
        var trung = tabs.filter(function (x) { return x !== t && x.url === moi; })[0];
        t.url = moi; t.tieuDe = nd.getAttribute('data-tieu-de') || '';
        t.el.innerHTML = nd.innerHTML; t.daTai = true;
        gomThongBao(t.el);
        if (trung) { trung.el.innerHTML = t.el.innerHTML; trung.daTai = true; trung.tieuDe = t.tieuDe; dongTab(t); chonTab(trung); return; }
        if (t === hienTai) { document.title = t.tieuDe + ' · ' + E.tenHeThong; try { history.replaceState(null, '', t.url); } catch (e) {} capNhatSidebar(t.url); ganBoLoc(); }
        veTab();
      })
      .catch(function () { toast('loi', 'Không kết nối được máy chủ. Hãy kiểm tra mạng rồi thử lại.'); })
      .then(function () { t.el.classList.remove('dang-tai'); batTienDo(false); });
  }

  // ---------- Bắt thao tác bấm liên kết và gửi biểu mẫu ----------
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey) return;
    if (a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-toan-trang')) return;
    var href = a.getAttribute('href');
    if (!href || href.charAt(0) === '#' || /^(mailto|tel|javascript):/i.test(href)) return;
    var url = duongNoiBo(href);
    if (!url) return;
    e.preventDefault();
    if (a.hasAttribute('data-mo-tab')) { dongMenu(); dongNgan(); $('#menu-tai-khoan').classList.remove('hien'); moTab(url); }
    else if (hienTai) { dongNgan(); if (url.split('#')[0] === hienTai.url) { tai(hienTai, url); } else { tai(hienTai, url); } }
  });

  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (e.defaultPrevented || !(f instanceof HTMLFormElement)) return;
    var msg = f.getAttribute('data-xac-nhan');
    if (msg && !f._daXacNhan) {
      e.preventDefault();
      var nguoiGui = e.submitter;
      xacNhan(msg).then(function (ok) { if (ok) { f._daXacNhan = true; f.requestSubmit(nguoiGui || undefined); f._daXacNhan = false; } });
      return;
    }
    if (f.hasAttribute('data-toan-trang')) { try { sessionStorage.removeItem(KHOA_LUU); } catch (x) {} return; }
    var tabCuaForm = tabs.filter(function (t) { return t.el.contains(f); })[0] || hienTai;
    if (!tabCuaForm) return;
    e.preventDefault();
    var phuongThuc = (f.getAttribute('method') || 'get').toUpperCase();
    var dich = f.getAttribute('action') || tabCuaForm.url;
    var du = new FormData(f, e.submitter || undefined);
    if (phuongThuc === 'GET') {
      var u = new URL(dich, location.href), p = new URLSearchParams();
      du.forEach(function (v, k) { if (typeof v === 'string' && v !== '') p.append(k, v); });
      tai(tabCuaForm, u.pathname + (p.toString() ? '?' + p.toString() : ''));
    } else {
      var coTep = f.enctype === 'multipart/form-data';
      var tm = Array.prototype.slice.call(f.querySelectorAll('button[type=submit],input[type=submit]'));
      tm.forEach(function (b) { b.disabled = true; });
      tai(tabCuaForm, dich, { method: 'POST', body: coTep ? du : new URLSearchParams(du) }).then(function () { tm.forEach(function (b) { b.disabled = false; }); });
    }
  });
  document.addEventListener('change', function (e) {
    var f = e.target.form;
    if (f && f.hasAttribute('data-tu-gui') && e.target.matches('select,input[type=date]')) f.requestSubmit();
    if (e.target.matches('input[type=color][data-dong-bo]')) { var o = $(e.target.getAttribute('data-dong-bo'), e.target.form); if (o) o.value = e.target.value.toUpperCase(); }
    if (e.target.matches('[data-chon-het]')) { $$('input[type=checkbox]', e.target.closest('[data-nhom-chon]')).forEach(function (c) { c.checked = e.target.checked; }); }
  });

  // ---------- Bảng nhập nhiều dòng (thêm/xóa dòng) ----------
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-in-trang]')) { window.print(); return; }
    var them = e.target.closest('[data-them-dong]');
    if (them) {
      var bang = $(them.getAttribute('data-them-dong')), mau = $(them.getAttribute('data-mau'));
      if (!bang || !mau) return;
      var chiSo = parseInt(bang.getAttribute('data-chi-so') || '0', 10);
      bang.setAttribute('data-chi-so', String(chiSo + 1));
      var tr = document.createElement('tbody'); tr.innerHTML = mau.innerHTML.split('__i__').join(String(chiSo));
      var dong = tr.firstElementChild; $('tbody', bang).appendChild(dong);
      var o = $('input', dong); if (o) o.focus();
      return;
    }
    var xoa = e.target.closest('[data-xoa-dong]');
    if (xoa) {
      var tr2 = xoa.closest('tr'), tb = tr2.parentNode;
      if (tb.children.length > 1) tb.removeChild(tr2); else $$('input[type=text],input[type=email]', tr2).forEach(function (i) { i.value = ''; });
    }
  });

  // ---------- Form đơn hàng: gợi ý khách hàng, mặt hàng và tính tiền tức thì ----------
  var boGoiY = {}; // khóa datalist -> {nhãn: dữ liệu}
  function r2(x) { return Math.round(parseFloat((x * 100).toPrecision(12))) / 100; } // làm tròn nửa lên giống PHP round()
  function dinhDang(n) { return r2(n).toLocaleString('vi-VN', { maximumFractionDigits: 2 }); }
  function soTu(v) { var x = parseFloat(String(v || '').replace(/,/g, '').replace(/\s/g, '')); return isNaN(x) ? 0 : x; }
  function tinhDon(form) {
    var hang = 0, ck = 0, thue = 0;
    $$('#bang-dong tbody tr', form).forEach(function (tr) {
      var sl = soTu($('.o-sl', tr).value), dg = soTu($('.o-gia', tr).value), c = soTu($('.o-ck', tr).value), t = soTu(tr.getAttribute('data-thue'));
      var goc = r2(sl * dg), tienCk = r2(goc * c / 100), sau = r2(goc - tienCk), tienThue = r2(sau * t / 100);
      $('.o-tien', tr).textContent = dinhDang(sau); hang += goc; ck += tienCk; thue += tienThue;
    });
    $('#tong-hang', form).textContent = dinhDang(hang); $('#tong-ck', form).textContent = dinhDang(ck);
    $('#tong-thue', form).textContent = dinhDang(thue); $('#tong-tt', form).textContent = dinhDang(r2(hang - ck + thue));
    var tg = tyGiaForm(form), hv = $('.o-vnd-hang', form); if (hv) { hv.style.display = tg > 0 ? '' : 'none'; $('#tong-vnd', form).textContent = dinhDang(r2((hang - ck + thue) * tg)); }
  }
  var hen = {};
  function goiY(o, url, dsId) {
    clearTimeout(hen[dsId]);
    hen[dsId] = setTimeout(function () {
      fetch(url + encodeURIComponent(o.value), { headers: { 'X-Yeu-Cau-Tab': '0' }, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
        var dl = document.getElementById(dsId), map = {}; dl.innerHTML = '';
        (j.ket_qua || []).forEach(function (k) { var nhan = k.ma + ' — ' + k.ten; map[nhan] = k; var op = document.createElement('option'); op.value = nhan; dl.appendChild(op); });
        boGoiY[dsId] = map;
      }).catch(function () {});
    }, 200);
  }
  document.addEventListener('input', function (e) {
    var f = e.target.closest && e.target.closest('form[data-don-hang],form[data-phieu-kho],form[data-phieu-tc],form[data-crm]'); if (!f) return;
    if (e.target.matches('.o-mat-hang')) { var ma = e.target.parentNode.querySelector('input[type=hidden]'); var map = boGoiY['dl-mat-hang'] || {}; if (!map[e.target.value]) ma.value = ''; goiY(e.target, E.goc + '/mat-hang/tim-goi-y?q=', 'dl-mat-hang'); }
    else if (e.target.matches('.o-khach-hang')) { var kh = $('input[name=khach_hang_id]', f); var map2 = boGoiY['dl-khach-hang'] || {}; if (!map2[e.target.value]) kh.value = ''; goiY(e.target, E.goc + '/khach-hang/tim-goi-y?q=', 'dl-khach-hang'); }
    else if (e.target.matches('.o-ncc')) { var nc = $('input[name=nha_cung_cap_id]', f); var map4 = boGoiY['dl-ncc'] || {}; if (!map4[e.target.value]) nc.value = ''; goiY(e.target, E.goc + '/nha-cung-cap/tim-goi-y?q=', 'dl-ncc'); }
    if (e.target.matches('.o-khach-crm')) { var kc = $('input[name=khach_hang_id]', f); var mapc = boGoiY['dl-khach-crm'] || {}; if (!mapc[e.target.value]) kc.value = ''; goiY(e.target, E.goc + '/crm/khach-hang-goi-y?q=', 'dl-khach-crm'); }
    if (e.target.matches('.o-doi-tac')) { var dt = $('input[name=doi_tac_id]', f); var map3 = boGoiY['dl-doi-tac'] || {}; if (!map3[e.target.value]) dt.value = ''; goiY(e.target, E.goc + '/doi-tac/tim-goi-y?q=', 'dl-doi-tac'); }
    if (f.hasAttribute('data-don-hang') && e.target.matches('.o-sl,.o-gia,.o-ck')) { if (e.target.matches('.o-gia')) e.target.closest('tr').removeAttribute('data-gia-bang'); tinhDon(f); if (e.target.matches('.o-sl') && e.target.closest('tr').hasAttribute('data-gia-bang')) layGiaBang(f, e.target.closest('tr')); }
  });
  /* Hỏi bảng giá khi chọn mặt hàng hoặc đổi số lượng/đối tác trên đơn; không có bảng nào thì giữ giá mặt hàng. */
  function layGiaBang(f, tr) {
    var mh = $('input[type=hidden]', tr); if (!mh || !mh.value) return;
    var mua = f.hasAttribute('data-gia-mua'), dt = $('input[name=' + (mua ? 'nha_cung_cap_id' : 'khach_hang_id') + ']', f), ng = $('input[name=ngay]', f), sl = $('.o-sl', tr);
    var q = 'loai=' + (mua ? 'mua' : 'ban') + '&mat_hang_id=' + encodeURIComponent(mh.value) + '&doi_tac_id=' + encodeURIComponent(dt ? dt.value : '') + '&ngay=' + encodeURIComponent(ng ? ng.value : '') + '&so_luong=' + encodeURIComponent(sl ? sl.value : '1');
    fetch(E.goc + '/bang-gia/tra-gia?' + q, { headers: { 'X-Yeu-Cau-Tab': '0' }, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
      if (j && j.gia !== null && j.gia !== undefined) { $('.o-gia', tr).value = doiGia(f, j.gia); tr.setAttribute('data-gia-bang', '1'); tinhDon(f); }
    }).catch(function () {});
  }
  // ---------- Gợi ý số thuế phải nộp ----------
  function goiYThue(f) {
    var o = $('.o-goi-y-thue', f); if (!o) return;
    var l = $('[name=loai_thue]', f).value, t = $('[name=thang]', f).value, n = $('[name=nam]', f).value;
    o.textContent = ''; if (l !== 'gtgt' && l !== 'tncn') return;
    fetch(E.goc + '/nop-thue/goi-y?loai_thue=' + l + '&thang=' + encodeURIComponent(t) + '&nam=' + encodeURIComponent(n), { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); }).then(function (j) {
        if (!j.ok) return; var f2 = function (x) { return Number(x).toLocaleString('vi-VN'); };
        o.appendChild(document.createTextNode('Theo tờ khai tháng ' + t + '/' + n + ': phải nộp ' + f2(j.phai_nop) + ', đã nộp ' + f2(j.da_nop) + ', còn ' + f2(j.con_lai) + ' '));
        if (j.con_lai > 0) { var b = h('button', { type: 'button', 'class': 'nut nut-nho', text: 'Dùng số còn lại' }); b.addEventListener('click', function () { $('[name=so_tien]', f).value = String(j.con_lai); }); o.appendChild(b); }
      }).catch(function () { });
  }
  document.addEventListener('focusin', function (e) { var f = e.target.closest && e.target.closest('form[data-nop-thue]'); if (f && e.target.matches('[name=so_tien]') && !$('.o-goi-y-thue', f).textContent) goiYThue(f); });
  document.addEventListener('change', function (e) { var f = e.target.closest && e.target.closest('form[data-nop-thue]'); if (f && e.target.matches('[name=loai_thue],[name=thang],[name=nam]')) goiYThue(f); });
  // ---------- Biên lợi nhuận trên form mặt hàng ----------
  function tinhBienLN(f) {
    var o = $('.o-bien-ln-so', f), gb = $('input[name=gia_ban]', f), gm = $('input[name=gia_mua]', f); if (!o || !gb || !gm) return;
    var b = soTu(gb.value), m = soTu(gm.value);
    o.textContent = (b > 0 && m > 0) ? (Math.round((b - m) / b * 1000) / 10).toLocaleString('vi-VN') + '%' + (b < m ? ' (bán lỗ)' : '') : '—';
    o.style.color = (b > 0 && m > b) ? '#B3261E' : '';
  }
  document.addEventListener('input', function (e) { if (e.target.matches && e.target.matches('input[name=gia_ban],input[name=gia_mua]')) { var f = e.target.closest('form'); if (f) tinhBienLN(f); } });
  document.addEventListener('DOMContentLoaded', function () { $$('form').forEach(tinhBienLN); });
  // ---------- Phiếu thu/chi bằng ngoại tệ ----------
  function tinhPhieu(f) {
    var s = $('.o-tien-te', f), v = $('.o-vnd', f); if (!s || !v) return;
    var nt = s.value ? true : false;
    var a = $('.o-ngoai-te-o', f), b = $('.o-ghi-chu-vnd', f); if (a) a.style.display = nt ? '' : 'none'; if (b) b.style.display = nt ? '' : 'none';
    if (nt) { v.readOnly = true; v.required = false; v.value = String(Math.round(soTu($('.o-ngoai-te', f).value) * soTu($('.o-ty-gia', f).value) * 100) / 100); } else { v.readOnly = false; v.required = true; }
  }
  function layTyGiaPhieu(f) {
    var s = $('.o-tien-te', f), o = $('.o-ty-gia', f), box = $('.o-ty-gia-o', f); if (!s || !o) return;
    if (box) box.style.display = s.value ? '' : 'none';
    if (!s.value) { tinhPhieu(f); return; }
    var ng = $('input[name=ngay]', f);
    fetch(E.goc + '/ty-gia/tra?tien_te_id=' + encodeURIComponent(s.value) + '&ngay=' + encodeURIComponent(ng ? ng.value : ''), { headers: { 'X-Yeu-Cau-Tab': '0' }, credentials: 'same-origin' })
      .then(function (r) { return r.json(); }).then(function (j) { if (j && j.ty_gia && !o.hasAttribute('data-tay')) o.value = String(j.ty_gia); tinhPhieu(f); }).catch(function () { tinhPhieu(f); });
  }
  document.addEventListener('change', function (e) {
    var f = e.target.closest && e.target.closest('form[data-phieu-tc]'); if (!f) return;
    if (e.target.matches('.o-tien-te')) { $('.o-ty-gia', f).removeAttribute('data-tay'); layTyGiaPhieu(f); }
    else if (e.target.matches('input[name=ngay]')) { layTyGiaPhieu(f); }
    else if (e.target.matches('.o-ty-gia')) { e.target.setAttribute('data-tay', '1'); tinhPhieu(f); }
  });
  document.addEventListener('input', function (e) {
    var f = e.target.closest && e.target.closest('form[data-phieu-tc]'); if (f && e.target.matches('.o-ngoai-te,.o-ty-gia')) tinhPhieu(f);
  });
  // ---------- Đơn hàng bằng ngoại tệ ----------
  function tyGiaForm(f) { var s = $('.o-tien-te', f); return (s && s.value) ? soTu($('.o-ty-gia', f).value) : 0; }
  function doiGia(f, vnd) { var tg = tyGiaForm(f); var v = parseFloat(vnd) || 0; return tg > 0 ? String(Math.round(v / tg * 10000) / 10000) : vnd; }
  function layTyGia(f) {
    var s = $('.o-tien-te', f), o = $('.o-ty-gia', f), box = $('.o-ty-gia-o', f); if (!s || !o) return;
    if (box) box.style.display = s.value ? '' : 'none';
    if (!s.value) { tinhDon(f); return; }
    var ng = $('input[name=ngay]', f);
    fetch(E.goc + '/ty-gia/tra?tien_te_id=' + encodeURIComponent(s.value) + '&ngay=' + encodeURIComponent(ng ? ng.value : ''), { headers: { 'X-Yeu-Cau-Tab': '0' }, credentials: 'same-origin' })
      .then(function (r) { return r.json(); }).then(function (j) { if (j && j.ty_gia && !o.hasAttribute('data-tay')) o.value = String(j.ty_gia); tinhDon(f); }).catch(function () { tinhDon(f); });
  }
  document.addEventListener('change', function (e) {
    var f = e.target.closest && e.target.closest('form[data-don-hang]'); if (!f) return;
    if (e.target.matches('.o-tien-te')) { $('.o-ty-gia', f).removeAttribute('data-tay'); layTyGia(f); }
    else if (e.target.matches('input[name=ngay]')) { layTyGia(f); }
    else if (e.target.matches('.o-ty-gia')) { e.target.setAttribute('data-tay', '1'); tinhDon(f); }
  });
  function tinhBangLuong(f) {
    var chuan = soTu(f.getAttribute('data-ngay-chuan')), tc = 0, tt = 0, tk = 0;
    $$('.o-ngay-cong', f).forEach(function (i) { var v = soTu(i.value); tc += v; i.style.color = (chuan > 0 && v > chuan) ? '#B3261E' : ''; i.style.fontWeight = (chuan > 0 && v > chuan) ? '700' : ''; });
    $$('.o-thuong', f).forEach(function (i) { tt += soTu(i.value); });
    $$('.o-kt', f).forEach(function (i) { tk += soTu(i.value); });
    var g = function (c, v) { var o = $(c, f); if (o) o.textContent = v.toLocaleString('vi-VN', { maximumFractionDigits: 2 }); };
    g('.o-tong-cong', tc); g('.o-tong-thuong', tt); g('.o-tong-kt', tk);
  }
  (function () { var fb = document.querySelector('form[data-bang-luong]'); if (fb) { tinhBangLuong(fb); fb.addEventListener('input', function () { tinhBangLuong(fb); }); } })();
  function tinhChenh(tr) {
    var t = tr.getAttribute('data-ton'), c = $('.o-chenh', tr); if (!c) return;
    if (t === null) { c.textContent = '—'; return; }
    var ck = tr.closest('form').hasAttribute('data-chuyen-kho'), d = ck ? Number(t) - soTu($('.o-sl', tr).value) : soTu($('.o-sl', tr).value) - Number(t); c.textContent = (d > 0 && !ck ? '+' : '') + d.toLocaleString('vi-VN', { maximumFractionDigits: 4 });
    c.style.color = d < 0 ? '#B3261E' : (ck || d === 0 ? '' : '#2F7D4A');
  }
  function layTonSach(f, tr) {
    var kho = ($('select[name=kho_id]', f) || $('select[name=kho_di_id]', f)).value, mh = $('input[type=hidden]', tr).value, o = $('.o-ton-sach', tr);
    tr.removeAttribute('data-ton'); if (o) o.textContent = '—'; tinhChenh(tr);
    if (!kho || !mh || !o) return;
    fetch(E.goc + '/ton-kho/nhanh?kho=' + kho + '&mh=' + mh, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(function (r) { return r.json(); }).then(function (j) {
      if (!j.ok) return; tr.setAttribute('data-ton', j.ton); o.textContent = Number(j.ton).toLocaleString('vi-VN', { maximumFractionDigits: 4 }); tinhChenh(tr);
    }).catch(function () { });
  }
  (function () { var fk = document.querySelector('form[data-kiem-ke]'); if (fk) $$('#bang-dong tbody tr', fk).forEach(function (tr) { if ($('input[type=hidden]', tr) && $('input[type=hidden]', tr).value) layTonSach(fk, tr); }); })();
  document.addEventListener('input', function (e) {
    var f = e.target.closest && e.target.closest('form[data-kiem-ke]'); if (f && e.target.matches('.o-sl')) tinhChenh(e.target.closest('tr'));
  });
  document.addEventListener('change', function (e) {
    var fk = e.target.closest && e.target.closest('form[data-kiem-ke]');
    if (fk && e.target.matches('select[name=kho_id],select[name=kho_di_id]')) $$('#bang-dong tbody tr', fk).forEach(function (tr) { layTonSach(fk, tr); });
    var f = e.target.closest && e.target.closest('form[data-don-hang],form[data-phieu-kho],form[data-phieu-tc],form[data-crm]'); if (!f) return;
    if (e.target.matches('.o-mat-hang')) {
      var k = (boGoiY['dl-mat-hang'] || {})[e.target.value], tr = e.target.closest('tr');
      if (k) {
        $('input[type=hidden]', tr).value = k.id; $('.o-dvt', tr).textContent = k.ten_don_vi || '';
        if (f.hasAttribute('data-kiem-ke')) layTonSach(f, tr);
        if (f.hasAttribute('data-don-hang')) { $('.o-gia', tr).value = doiGia(f, f.hasAttribute('data-gia-mua') ? k.gia_mua : k.gia_ban); tr.setAttribute('data-thue', k.ty_le_thue); $('.o-thue', tr).textContent = k.ty_le_thue + '%'; layGiaBang(f, tr); }
      }
      if (f.hasAttribute('data-don-hang')) tinhDon(f);
    } else if (e.target.matches('.o-khach-hang')) {
      var kk = (boGoiY['dl-khach-hang'] || {})[e.target.value];
      if (kk) { $('input[name=khach_hang_id]', f).value = kk.id; if (kk.dieu_khoan_id) $('.o-dieu-khoan', f).value = kk.dieu_khoan_id; $('.o-han', f).value = kk.han_thanh_toan_ngay;
        var cn = $('.o-cong-no-nhanh', f);
        if (cn) { cn.textContent = ''; fetch(E.goc + '/cong-no-khach-hang/nhanh?id=' + kk.id, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(function (r) { return r.json(); }).then(function (j) {
          if (!j.ok) return; var f2 = function (x) { return Number(x).toLocaleString('vi-VN'); };
          var vuot = j.han_muc > 0 && j.con_no > j.han_muc; cn.textContent = 'Đang nợ: ' + f2(j.con_no) + (j.han_muc > 0 ? ' / hạn mức ' + f2(j.han_muc) : '') + (j.qua_han > 0 ? ' · quá hạn ' + f2(j.qua_han) : '') + (vuot ? ' · ĐÃ VƯỢT HẠN MỨC' : '');
          cn.style.color = (vuot || j.qua_han > 0) ? '#B3261E' : ''; }).catch(function () { }); }
      }
    } else if (e.target.matches('.o-ncc')) {
      var nn = (boGoiY['dl-ncc'] || {})[e.target.value];
      if (nn) { $('input[name=nha_cung_cap_id]', f).value = nn.id; if (nn.dieu_khoan_id) $('.o-dieu-khoan', f).value = nn.dieu_khoan_id; $('.o-han', f).value = nn.han_thanh_toan_ngay; }
    } else if (e.target.matches('.o-khach-crm')) {
      var kcc = (boGoiY['dl-khach-crm'] || {})[e.target.value]; if (kcc) $('input[name=khach_hang_id]', f).value = kcc.id;
    } else if (e.target.matches('.o-doi-tac')) {
      var dd = (boGoiY['dl-doi-tac'] || {})[e.target.value]; if (dd) $('input[name=doi_tac_id]', f).value = dd.id;
    } else if (e.target.matches('.o-dieu-khoan')) {
      var op = e.target.selectedOptions[0]; if (op && op.value) $('.o-han', f).value = op.getAttribute('data-ngay');
    }
  });
  // Sau khi thêm/xóa dòng: tính lại. Dùng MutationObserver để không phụ thuộc thứ tự sự kiện.
  var quanSat = new MutationObserver(function () {
    quanSat.disconnect(); $$('form[data-don-hang]').forEach(tinhDon); quanSat.observe(document.body, { childList: true, subtree: true });
  });
  quanSat.observe(document.body, { childList: true, subtree: true });

  // ---------- Menu lớn bên trái ----------
  var phuMenu = $('#phu-menu'), menuLon = $('#menu-lon');
  function dongMenu() { menuLon.classList.remove('hien'); phuMenu.classList.remove('hien'); $$('.muc-nhom').forEach(function (b) { b.classList.remove('dang-mo'); }); }
  function moMenu(khoa, nut) {
    var dangMo = nut.classList.contains('dang-mo');
    dongMenu();
    if (dangMo) return;
    $$('[data-bang]', menuLon).forEach(function (p) { p.hidden = p.getAttribute('data-bang') !== khoa; });
    if (khoa === 'nhanh') veNhanh();
    menuLon.classList.add('hien'); phuMenu.classList.add('hien'); nut.classList.add('dang-mo');
  }
  $$('#thanh-ben .muc-nhom[data-nhom]').forEach(function (b) { b.addEventListener('click', function () { moMenu(b.getAttribute('data-nhom'), b); }); });
  phuMenu.addEventListener('click', dongMenu);
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { dongMenu(); dongNgan(); $('#menu-tai-khoan').classList.remove('hien'); } });
  $('#nut-thu-gon').addEventListener('click', function () {
    var b = document.body.classList.toggle('thu-gon'); try { localStorage.setItem('erp_thu_gon', b ? '1' : '0'); } catch (e) {}
  });
  try { if (localStorage.getItem('erp_thu_gon') === '1') document.body.classList.add('thu-gon'); } catch (e) {}

  function capNhatSidebar(url) {
    var khop = E.phang.filter(function (m) { return m.url === url.split('?')[0] || m.url === url; })[0];
    $$('#thanh-ben .muc-nhom[data-nhom]').forEach(function (b) { b.classList.remove('hien-tai'); });
    if (!khop) return;
    $$('#menu-lon [data-bang]').forEach(function (p) {
      if (p.querySelector('[data-khoa="' + khop.khoa + '"]')) { var b = $('#thanh-ben [data-nhom="' + p.getAttribute('data-bang') + '"]'); if (b) b.classList.add('hien-tai'); }
    });
  }

  // ---------- Yêu thích ----------
  function veSao() {
    $$('.sao-nut[data-sao]').forEach(function (b) { b.classList.toggle('bat', yeuThich.indexOf(b.getAttribute('data-sao')) >= 0); });
  }
  function veNhanh() {
    var kv = $('#danh-sach-nhanh'); kv.textContent = '';
    var ds = E.phang.filter(function (m) { return yeuThich.indexOf(m.khoa) >= 0; });
    var cot = h('div', { 'class': 'cot-menu' }, [h('h3', { text: 'Trang chủ và mục đã ghim' }), (function () {
      var d = h('div', { 'class': 'muc-menu' }, [h('a', { href: E.trangChu, 'data-mo-tab': '', text: 'Bảng điều khiển' })]); return d;
    })()]);
    ds.forEach(function (m) { cot.appendChild(h('div', { 'class': 'muc-menu' }, [h('a', { href: m.url, 'data-mo-tab': '', text: m.ten })])); });
    if (!ds.length) cot.appendChild(h('p', { 'class': 'chu-phu nho', text: 'Chưa có mục nào được ghim.' }));
    kv.appendChild(cot);
  }
  fetch(E.goc + '/thanh-phai/yeu-thich', { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(function (r) { return r.json(); }).then(function (j) { yeuThich = j.khoa || []; veSao(); }).catch(function () {});
  menuLon.addEventListener('click', function (e) {
    var b = e.target.closest('.sao-nut[data-sao]'); if (!b) return;
    var f = new URLSearchParams({ khoa: b.getAttribute('data-sao'), _csrf: E.csrf });
    fetch(E.goc + '/thanh-phai/yeu-thich', { method: 'POST', body: f, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); }).then(function (j) { if (j.ok) { yeuThich = j.khoa; veSao(); } });
  });

  // ---------- Ngăn kéo bên phải ----------
  var ngan = $('#ngan-keo'), nganThan = $('#ngan-than'), nganLoai = null;
  function dongNgan() { ngan.classList.remove('hien'); nganLoai = null; $$('#thanh-bieu-tuong .nut-bt').forEach(function (b) { b.classList.remove('dang-mo'); }); }
  function dongBoNganLienKet(ds) {
    nganThan.textContent = '';
    if (!ds.length) { nganThan.appendChild(h('p', { 'class': 'chu-phu', style: 'padding:12px', text: 'Chưa có gì để hiển thị.' })); return; }
    ds.forEach(function (m) {
      var a = h('a', { 'class': 'dong-keo' + (m.chuaDoc ? ' chua-doc' : ''), href: m.url || '#', 'data-mo-tab': '' }, [document.createTextNode(m.ten)]);
      if (m.phu) a.appendChild(h('small', { text: m.phu }));
      nganThan.appendChild(a);
    });
  }
  function moNgan(loai, nut) {
    if (nganLoai === loai) { dongNgan(); return; }
    dongNgan(); nganLoai = loai; nut.classList.add('dang-mo'); ngan.classList.add('hien');
    nganThan.textContent = '';
    var tieu = { tim: 'Tìm nhanh', thong_bao: 'Thông báo', lich_su: 'Lịch sử đã mở', yeu_thich: 'Yêu thích' }[loai];
    $('#ngan-tieu-de').textContent = tieu;
    if (loai === 'tim') {
      var o = h('input', { id: 'o-tim', type: 'search', placeholder: 'Gõ tên chức năng, khách hàng, mặt hàng, số chứng từ…', autocomplete: 'off' });
      var kq = h('div'); nganThan.appendChild(o); nganThan.appendChild(kq);
      var ve = function () {
        var q = o.value.trim().toLowerCase(); kq.textContent = '';
        E.phang.filter(function (m) { return q === '' || m.ten.toLowerCase().indexOf(q) >= 0 || m.nhom.toLowerCase().indexOf(q) >= 0; }).slice(0, 30).forEach(function (m) {
          kq.appendChild(h('a', { 'class': 'dong-keo', href: m.url, 'data-mo-tab': '' }, [document.createTextNode(m.ten), h('small', { text: m.nhom + (m.sap ? ' · sắp có' : '') })]));
        });
      };
      var kqDu = h('div'); nganThan.appendChild(kqDu); var hen = null, lanCuoi = 0;
      var timDu = function () {
        var q = o.value.trim(); clearTimeout(hen);
        if (q.length < 2) { kqDu.textContent = ''; return; }
        hen = setTimeout(function () {
          var lan = ++lanCuoi;
          fetch(E.goc + '/thanh-phai/tim?q=' + encodeURIComponent(q), { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); }).then(function (j) {
              if (lan !== lanCuoi) return;
              kqDu.textContent = '';
              if ((j.muc || []).length) kqDu.appendChild(h('div', { 'class': 'dong-keo', style: 'font-weight:600;cursor:default', text: 'Khách hàng, hàng hóa, chứng từ' }));
              (j.muc || []).forEach(function (m) { kqDu.appendChild(h('a', { 'class': 'dong-keo', href: m.url, 'data-mo-tab': '' }, [document.createTextNode(m.ten), h('small', { text: m.phu })])); });
            }).catch(function () { });
        }, 250);
      };
      o.addEventListener('input', function () { ve(); timDu(); }); ve(); o.focus();
    } else if (loai === 'yeu_thich') {
      dongBoNganLienKet(E.phang.filter(function (m) { return yeuThich.indexOf(m.khoa) >= 0; }).map(function (m) { return { ten: m.ten, url: m.url, phu: m.nhom }; }));
    } else {
      fetch(E.goc + '/thanh-phai/' + (loai === 'lich_su' ? 'lich-su' : 'thong-bao'), { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); }).then(function (j) {
          if (loai === 'lich_su') dongBoNganLienKet(j.muc.map(function (m) { return { ten: m.tieu_de, url: m.url, phu: m.luc }; }));
          else {
            var ds = (j.he_thong || []).map(function (m) { return { ten: m.tieu_de, phu: m.noi_dung || 'Thông báo hệ thống' }; })
              .concat((j.muc || []).map(function (m) { return { ten: m.tieu_de, url: m.duong_dan ? E.goc + m.duong_dan : '#', phu: m.noi_dung || m.ngay_tao, chuaDoc: !+m.da_doc }; }));
            dongBoNganLienKet(ds);
            if (j.chua_doc) fetch(E.goc + '/thanh-phai/doc-het', { method: 'POST', body: new URLSearchParams({ _csrf: E.csrf }), credentials: 'same-origin' }).then(function () { capNhatSoThongBao(0); });
          }
        });
    }
  }
  $$('#thanh-bieu-tuong [data-ngan]').forEach(function (b) { b.addEventListener('click', function () { moNgan(b.getAttribute('data-ngan'), b); }); });
  $('#dong-ngan').addEventListener('click', dongNgan);
  function capNhatSoThongBao(n) { var s = $('#so-thong-bao'); s.hidden = !n; s.textContent = n > 99 ? '99+' : n; }
  function hoiThongBao() {
    fetch(E.goc + '/thanh-phai/thong-bao', { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.ok ? r.json() : null; }).then(function (j) { if (j) capNhatSoThongBao(j.chua_doc || 0); }).catch(function () {});
  }
  hoiThongBao(); setInterval(hoiThongBao, 120000);

  // ---------- Tài khoản, tải lại, bộ lọc ----------
  $('#nut-tai-khoan').addEventListener('click', function (e) { e.stopPropagation(); $('#menu-tai-khoan').classList.toggle('hien'); });
  document.addEventListener('click', function (e) { if (!e.target.closest('#menu-tai-khoan') && !e.target.closest('#nut-tai-khoan')) $('#menu-tai-khoan').classList.remove('hien'); });
  $('#nut-tai-lai').addEventListener('click', function () { if (hienTai) tai(hienTai, hienTai.url); });
  var anBoLoc = window.innerWidth < 1500; try { var luuBL = localStorage.getItem('erp_an_bo_loc'); if (luuBL !== null) anBoLoc = luuBL === '1'; } catch (e) {}
  function ganBoLoc() { if (hienTai) $$('.bo-loc', hienTai.el).forEach(function (p) { p.classList.toggle('an', anBoLoc); }); }
  $('#nut-bo-loc').addEventListener('click', function () { anBoLoc = !anBoLoc; try { localStorage.setItem('erp_an_bo_loc', anBoLoc ? '1' : '0'); } catch (e) {} ganBoLoc(); });

  // ---------- Khởi động ----------
  var dau = $('.tab-noi-dung');
  gomThongBao(document);
  var daLuu = doc(KHOA_LUU);
  var tabHienTai = { id: idTiep++, url: E.url, tieuDe: E.tieuDe, el: dau, daTai: true };
  tabs.push(tabHienTai); hienTai = tabHienTai;
  if (daLuu && daLuu.tabs) {
    var danhSach = [];
    daLuu.tabs.forEach(function (x) { if (x.url === E.url) { danhSach.push(tabHienTai); } else if (x.url && !danhSach.some(function (d) { return d.url === x.url; })) { var t = taoTab(x.url, x.tieuDe); tabs.pop(); danhSach.push(t); } });
    if (danhSach.indexOf(tabHienTai) < 0) danhSach.unshift(tabHienTai);
    tabs = danhSach;
  }
  veTab(); capNhatSidebar(E.url); ganBoLoc();
})();
