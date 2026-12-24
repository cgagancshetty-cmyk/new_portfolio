document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.querySelector('.menu-toggle');
  const links = document.querySelector('.nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      const open = links.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  const form = document.querySelector('#registrationForm');
  if (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
      }
    });
  }
  if (window.jQuery) {
    $('.info-card').on('mouseenter', function () { $(this).addClass('card-hover'); });
    $('.info-card').on('mouseleave', function () { $(this).removeClass('card-hover'); });
  }
});
