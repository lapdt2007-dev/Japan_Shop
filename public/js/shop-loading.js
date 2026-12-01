// Hiện thẻ loading sau data-loading-delay ms. Form có data-loading="<id>" sẽ tự bật khi gửi
// (đồng thời chặn bấm gửi 2 lần).
window.ShopLoading = {
  timers: {},
  show: function (id) {
    var el = document.getElementById(id);
    if (!el) return;
    var delay = Number(el.dataset.loadingDelay || 200);
    clearTimeout(this.timers[id]);
    this.timers[id] = setTimeout(function () {
      el.style.display = el.classList.contains('loading-page') ? 'flex' : 'block';
    }, delay);
  },
  hide: function (id) {
    clearTimeout(this.timers[id]);
    var el = document.getElementById(id);
    if (el) el.style.display = 'none';
  }
};

document.addEventListener('submit', function (e) {
  var form = e.target;
  var id = form && form.dataset && form.dataset.loading;
  if (!id || e.defaultPrevented) return;
  if (form.dataset.submitting === '1') { e.preventDefault(); return; }
  form.dataset.submitting = '1';
  ShopLoading.show(id);
});

// Bấm Back (bfcache) thì tắt loading và cho phép gửi lại
window.addEventListener('pageshow', function (e) {
  if (!e.persisted) return;
  document.querySelectorAll('[data-loading-delay]').forEach(function (el) { el.style.display = 'none'; });
  document.querySelectorAll('form[data-submitting]').forEach(function (f) { delete f.dataset.submitting; });
});
