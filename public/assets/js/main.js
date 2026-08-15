document.addEventListener('DOMContentLoaded', function () {

  /* ---------------- MOBILE NAV ---------------- */
  var navToggle = document.querySelector('.nav-toggle');
  var navLinks = document.querySelector('.nav-links');
  if (navToggle) {
    navToggle.addEventListener('click', function () { navLinks.classList.toggle('is-open'); });
    navLinks.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { navLinks.classList.remove('is-open'); });
    });
  }

  /* ---------------- HERO CAROUSEL ---------------- */
  var heroSlides = document.querySelectorAll('.hero-slide');
  var heroIndex = 0;
  function showHero(i) {
    heroSlides.forEach(function (s, idx) { s.classList.toggle('is-active', idx === i); });
    heroIndex = i;
  }
  var heroPrev = document.querySelector('[data-hero="prev"]');
  var heroNext = document.querySelector('[data-hero="next"]');
  if (heroSlides.length > 1) {
    setInterval(function () { showHero((heroIndex + 1) % heroSlides.length); }, 5000);
    if (heroNext) heroNext.addEventListener('click', function () { showHero((heroIndex + 1) % heroSlides.length); });
    if (heroPrev) heroPrev.addEventListener('click', function () { showHero((heroIndex - 1 + heroSlides.length) % heroSlides.length); });
  }

  /* ---------------- PRODUK SLIDER (foto gerak sendiri, caption nempel di foto) ---------------- */
  document.querySelectorAll('.produk-card').forEach(function (card) {
    var track = card.querySelector('.produk-slider-track');
    var slides = card.querySelectorAll('.produk-slide');
    var dots = card.querySelectorAll('.produk-dots-overlay button');
    var total = slides.length;
    var current = 0;
    var timer = null;

    function go(i) {
      current = (i + total) % total;
      track.style.transform = 'translateX(-' + (current * 100) + '%)';
      dots.forEach(function (d, idx) { d.classList.toggle('is-active', idx === current); });
    }

    if (total > 1) timer = setInterval(function () { go(current + 1); }, 3200);
    dots.forEach(function (dot, idx) {
      dot.addEventListener('click', function () {
        go(idx);
        if (timer) clearInterval(timer);
        timer = setInterval(function () { go(current + 1); }, 3200);
      });
    });
    if (total) go(0);
  });

  /* ---------------- GALERI — bertumpuk, gerak sendiri + bisa digeser ---------------- */
  document.querySelectorAll('.galeri-stack-wrap').forEach(function (wrap) {
    var stack = wrap.querySelector('.galeri-stack');
    var items = Array.prototype.slice.call(stack.querySelectorAll('.galeri-stack-item'));
    var frame = wrap.closest('.galeri-frame');
    var total = items.length;
    var centerIndex = Math.min(1, total - 1);
    var timer = null;

    function render() {
      var mobile = window.innerWidth <= 700;
      var step = mobile ? 130 : 190;
      items.forEach(function (item, idx) {
        var offset = idx - centerIndex;
        var abs = Math.abs(offset);
        item.classList.toggle('is-center', offset === 0);
        if (abs > 3) { item.style.opacity = '0'; item.style.pointerEvents = 'none'; item.style.zIndex = 0; }
        else { item.style.opacity = (1 - abs * 0.28).toString(); item.style.pointerEvents = 'auto'; item.style.zIndex = String(10 - abs); }
        item.style.transform = 'translate(-50%,-50%) translateX(' + (offset * step) + 'px)';
      });
    }
    function goTo(i) { centerIndex = (i + total) % total; render(); }
    function autoplay() { if (timer) clearInterval(timer); if (total > 1) timer = setInterval(function () { goTo(centerIndex + 1); }, 3000); }

    var prevBtn = frame.querySelector('[data-galeri="prev"]');
    var nextBtn = frame.querySelector('[data-galeri="next"]');
    if (nextBtn) nextBtn.addEventListener('click', function () { goTo(centerIndex + 1); autoplay(); });
    if (prevBtn) prevBtn.addEventListener('click', function () { goTo(centerIndex - 1); autoplay(); });
    items.forEach(function (item, idx) { item.addEventListener('click', function () { goTo(idx); autoplay(); }); });

    var startX = 0, dragging = false, moved = false;
    function dragStart(x) { dragging = true; moved = false; startX = x; wrap.classList.add('is-dragging'); if (timer) clearInterval(timer); }
    function dragMove(x) { if (!dragging) return; if (Math.abs(x - startX) > 6) moved = true; }
    function dragEnd(x) {
      if (!dragging) return;
      dragging = false;
      wrap.classList.remove('is-dragging');
      var diff = x - startX;
      if (moved) { if (diff > 40) goTo(centerIndex - 1); else if (diff < -40) goTo(centerIndex + 1); }
      autoplay();
    }
    wrap.addEventListener('mousedown', function (e) { dragStart(e.clientX); });
    window.addEventListener('mousemove', function (e) { dragMove(e.clientX); });
    window.addEventListener('mouseup', function (e) { dragEnd(e.clientX); });
    wrap.addEventListener('touchstart', function (e) { dragStart(e.touches[0].clientX); }, { passive: true });
    wrap.addEventListener('touchmove', function (e) { dragMove(e.touches[0].clientX); }, { passive: true });
    wrap.addEventListener('touchend', function (e) { dragEnd(e.changedTouches[0].clientX); });

    window.addEventListener('resize', render);
    render();
    autoplay();
  });

  /* ---------------- NEWSLETTER FORM (belum terhubung ke backend) ---------------- */
  var newsletterForm = document.querySelector('.newsletter-form');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', function (e) {
      e.preventDefault();
      alert('Form ini belum terhubung ke backend — sambungkan ke Controller/Model kalau sudah siap.');
    });
  }

});
