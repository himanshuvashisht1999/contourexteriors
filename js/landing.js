(function () {
  'use strict';

  function initAccordion() {
    document.querySelectorAll('.faq-accordion .accordion-title').forEach(function (title) {
      title.addEventListener('click', function () {
        var acc = this.closest('.accordion');
        var grp = this.closest('.faq-accordion');
        if (!acc || !grp) return;
        grp.querySelectorAll('.accordion').forEach(function (a) {
          if (a !== acc) a.classList.remove('active');
        });
        acc.classList.toggle('active');
      });
    });
  }

  function initProgressBars() {
    var bars = document.querySelectorAll('.progress-box__bar__inner.count-bar');
    if (!bars.length) return;
    var run = function (el) {
      var pct = (el.getAttribute('data-percent') || '0').replace('%', '');
      el.style.width = pct + '%';
    };
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) {
            run(e.target);
            io.unobserve(e.target);
          }
        });
      }, { threshold: 0.2 });
      bars.forEach(function (b) { io.observe(b); });
    } else {
      bars.forEach(run);
    }
  }

  function initGateToggles() {
    document.querySelectorAll('.lp-quote-form').forEach(function (form) {
      var suffix = form.getAttribute('data-form-suffix');
      var gates = document.getElementById('requireGates' + suffix);
      var gateField = document.getElementById('gateCountField' + suffix);
      if (!gates || !gateField) return;
      gates.addEventListener('change', function () {
        var input = gateField.querySelector('input');
        if (this.checked) {
          gateField.style.display = 'block';
          input.setAttribute('required', 'required');
        } else {
          gateField.style.display = 'none';
          input.removeAttribute('required');
          input.value = '';
        }
      });
    });
  }

  function initForms() {
    document.querySelectorAll('.lp-quote-form').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var suffix = form.getAttribute('data-form-suffix');
        var btn = document.getElementById('submitBtn' + suffix);
        var btnText = document.getElementById('btnText' + suffix);
        var btnLoader = document.getElementById('btnLoader' + suffix);
        var responseMsg = document.getElementById('responseMessage' + suffix);

        btn.disabled = true;
        btnText.textContent = 'Sending...';
        btnLoader.style.display = 'inline-block';
        responseMsg.innerHTML = '';

        fetch('send_mail.php', { method: 'POST', body: new FormData(form) })
          .then(function (r) { return r.json(); })
          .then(function (data) {
            if (data.status === 'success') {
              window.location.href = 'thank-you.php';
            } else {
              responseMsg.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
            }
          })
          .catch(function () {
            responseMsg.innerHTML = '<div class="alert alert-danger">Something went wrong. Please try again.</div>';
          })
          .finally(function () {
            btn.disabled = false;
            btnText.textContent = 'send message';
            btnLoader.style.display = 'none';
          });
      });
    });
  }

  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(function (a) {
      a.addEventListener('click', function (e) {
        var id = this.getAttribute('href');
        if (!id || id === '#') return;
        var t = document.querySelector(id);
        if (t) {
          e.preventDefault();
          t.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

  function initLazyImages() {
    if ('loading' in HTMLImageElement.prototype) return;
    var imgs = document.querySelectorAll('img[loading="lazy"]');
    if (!('IntersectionObserver' in window)) return;
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          var img = e.target;
          if (img.dataset.src) {
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
          }
          io.unobserve(img);
        }
      });
    });
    imgs.forEach(function (img) { io.observe(img); });
  }

  function onReady() {
    initAccordion();
    initProgressBars();
    initGateToggles();
    initForms();
    initSmoothScroll();
    initLazyImages();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', onReady);
  } else {
    onReady();
  }
})();
