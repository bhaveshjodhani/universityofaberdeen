(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initMobileNav();
    initHeroSlider();
    initModal();
    initRegisterForm();
  });

  function initMobileNav() {
    var toggle = document.querySelector('.menu-toggle');
    var nav = document.getElementById('main-nav');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', function () {
      var isExpanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!isExpanded));
      nav.classList.toggle('is-open');
      document.body.style.overflow = !isExpanded ? 'hidden' : '';
    });

    var navLinks = nav.querySelectorAll('.nav__link');
    navLinks.forEach(function (link) {
      link.addEventListener('click', function () {
        if (window.innerWidth <= 992) {
          toggle.setAttribute('aria-expanded', 'false');
          nav.classList.remove('is-open');
          document.body.style.overflow = '';
        }
      });
    });
  }

  function initHeroSlider() {
    var slides = document.querySelectorAll('.hero-slide');
    var dots = document.querySelectorAll('#hero-dots .hero-dot');
    var prevBtn = document.getElementById('hero-prev');
    var nextBtn = document.getElementById('hero-next');
    var slider = document.getElementById('hero-slider');

    if (!slides.length) return;

    var currentSlide = 0;
    var totalSlides = slides.length;
    var autoplayTimer = null;
    var autoplayInterval = 6000;

    function goToSlide(index) {
      slides[currentSlide].classList.remove('hero-slide--active');
      if (dots[currentSlide]) {
        dots[currentSlide].classList.remove('hero-dot--active');
        dots[currentSlide].setAttribute('aria-selected', 'false');
      }

      currentSlide = (index + totalSlides) % totalSlides;

      slides[currentSlide].classList.add('hero-slide--active');
      if (dots[currentSlide]) {
        dots[currentSlide].classList.add('hero-dot--active');
        dots[currentSlide].setAttribute('aria-selected', 'true');
      }
    }

    function nextSlide() {
      goToSlide(currentSlide + 1);
    }

    function prevSlide() {
      goToSlide(currentSlide - 1);
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        nextSlide();
        resetAutoplay();
      });
    }
    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        prevSlide();
        resetAutoplay();
      });
    }

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () {
        goToSlide(i);
        resetAutoplay();
      });
    });

    function startAutoplay() {
      stopAutoplay();
      autoplayTimer = setInterval(nextSlide, autoplayInterval);
    }

    function stopAutoplay() {
      if (autoplayTimer) clearInterval(autoplayTimer);
    }

    function resetAutoplay() {
      stopAutoplay();
      startAutoplay();
    }

    if (slider) {
      slider.addEventListener('mouseenter', stopAutoplay);
      slider.addEventListener('mouseleave', startAutoplay);

      var touchStartX = 0;
      slider.addEventListener(
        'touchstart',
        function (e) {
          touchStartX = e.touches[0].clientX;
        },
        { passive: true }
      );

      slider.addEventListener(
        'touchend',
        function (e) {
          var diff = touchStartX - e.changedTouches[0].clientX;
          if (Math.abs(diff) > 40) {
            if (diff > 0) nextSlide();
            else prevSlide();
            resetAutoplay();
          }
        },
        { passive: true }
      );
    }

    startAutoplay();
  }

  function initModal() {
    var modal = document.getElementById('register-interest-modal');
    var closeBtn = document.getElementById('modal-close-btn');
    var formView = document.getElementById('modal-form-view');
    var successView = document.getElementById('modal-success-view');

    if (!modal) return;

    function prefillFromTrigger(trigger) {
      if (!trigger) return;
      var levelSlug = trigger.getAttribute('data-program-level');
      var programSlug = trigger.getAttribute('data-program-slug');
      var levelSelect = document.getElementById('level-interest');
      var progSelect = document.getElementById('prog-interest');

      if (levelSlug && levelSelect) {
        for (var i = 0; i < levelSelect.options.length; i++) {
          if (levelSelect.options[i].value === levelSlug) {
            levelSelect.value = levelSlug;
            break;
          }
        }
      }

      if (programSlug && progSelect) {
        for (var j = 0; j < progSelect.options.length; j++) {
          if (progSelect.options[j].value === programSlug) {
            progSelect.value = programSlug;
            break;
          }
        }
      }
    }

    function openModal(trigger) {
      prefillFromTrigger(trigger);
      modal.removeAttribute('hidden');
      void modal.offsetHeight;
      modal.classList.add('is-open');
      document.body.style.overflow = 'hidden';

      var firstInput = modal.querySelector('select, input');
      if (firstInput) {
        setTimeout(function () {
          firstInput.focus();
        }, 120);
      }
    }

    function closeModal() {
      modal.classList.remove('is-open');
      setTimeout(function () {
        modal.setAttribute('hidden', '');
        document.body.style.overflow = '';

        if (formView && successView) {
          formView.removeAttribute('hidden');
          successView.setAttribute('hidden', '');
        }
      }, 220);
    }

    document.addEventListener('click', function (e) {
      var trigger = e.target.closest('.open-apply-modal, #header-apply-btn, #mobile-drawer-apply-btn');
      if (!trigger) return;

      e.preventDefault();
      var nav = document.getElementById('main-nav');
      var toggle = document.querySelector('.menu-toggle');
      if (nav && toggle && nav.classList.contains('is-open')) {
        toggle.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
      }
      openModal(trigger);
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function (e) {
        e.preventDefault();
        closeModal();
      });
    }

    modal.addEventListener('click', function (e) {
      if (e.target === modal) {
        closeModal();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) {
        closeModal();
      }
    });
  }

  function initRegisterForm() {
    var form = document.getElementById('register-form');
    var formView = document.getElementById('modal-form-view');
    var successView = document.getElementById('modal-success-view');
    var phoneInput = document.getElementById('phone-number');
    var phoneError = document.getElementById('phone-number-error');

    if (!form || !formView || !successView) return;

    function isValidPhoneNumber(value) {
      var digits = value.replace(/\D/g, '');
      return /^\+?[0-9\s().-]+$/.test(value) && digits.length >= 7 && digits.length <= 15;
    }

    if (phoneInput) {
      phoneInput.addEventListener('input', function () {
        if (!phoneInput.classList.contains('is-invalid')) return;

        var isValid = isValidPhoneNumber(phoneInput.value.trim());
        phoneInput.classList.toggle('is-invalid', !isValid);
        phoneInput.setAttribute('aria-invalid', String(!isValid));
        if (phoneError) phoneError.hidden = isValid;
      });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var requiredInputs = form.querySelectorAll('[required]');
      var isValid = true;

      requiredInputs.forEach(function (input) {
        var value = input.value ? input.value.trim() : '';
        var validField = value !== '';

        if (validField && input.type === 'email') {
          validField = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
        }

        if (validField && input.type === 'tel') {
          validField = isValidPhoneNumber(value);
        }

        if (!validField) {
          isValid = false;
          input.classList.add('is-invalid');
        } else {
          input.classList.remove('is-invalid');
        }

        if (input === phoneInput) {
          input.setAttribute('aria-invalid', String(!validField));
          if (phoneError) phoneError.hidden = validField;
        }
      });

      if (!isValid) {
        var firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      formView.setAttribute('hidden', '');
      successView.removeAttribute('hidden');
      form.reset();
      if (phoneInput) phoneInput.removeAttribute('aria-invalid');
    });
  }
})();
