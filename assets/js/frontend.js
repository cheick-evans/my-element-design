(function () {
  'use strict';
  document.querySelectorAll('.med-hero-btn').forEach(function (btn) {
    btn.addEventListener('mouseenter', function () { this.style.transform = 'translateY(-2px)'; });
    btn.addEventListener('mouseleave', function () { this.style.transform = ''; });
  });
})();
