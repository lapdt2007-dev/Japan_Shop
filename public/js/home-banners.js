// Xoay ảnh banner sau 3–8 giây ngẫu nhiên (chuyển từ hook useRandomRotation của bản React).
// Dừng khi rê chuột/focus vào ô, khi tab bị ẩn, hoặc khi người dùng bật "giảm chuyển động".
(function () {
  var MIN_MS = 3000, MAX_MS = 8000;
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('[data-banner-slot]').forEach(function (slot) {
    var images = slot.querySelectorAll('.banner-slot-image');
    if (images.length < 2 || reduceMotion) return;

    var current = 0, paused = false, timer = null;

    function schedule() {
      clearTimeout(timer);
      timer = setTimeout(tick, MIN_MS + Math.random() * (MAX_MS - MIN_MS));
    }

    function tick() {
      if (paused || document.hidden) { schedule(); return; }
      images[current].classList.remove('active');
      current = (current + 1) % images.length;
      images[current].classList.add('active');
      schedule();
    }

    ['mouseenter', 'focus'].forEach(function (e) { slot.addEventListener(e, function () { paused = true; }); });
    ['mouseleave', 'blur'].forEach(function (e) { slot.addEventListener(e, function () { paused = false; }); });

    schedule();
  });
})();
