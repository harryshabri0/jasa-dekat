document.documentElement.classList.add('motion-ready');
document.body?.classList.add('motion-enabled');

document.addEventListener('DOMContentLoaded', () => {
  const revealItems = document.querySelectorAll('.motion-reveal');

  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    revealItems.forEach((item) => item.classList.add('is-visible'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, {
    rootMargin: '0px 0px -8% 0px',
    threshold: 0.14,
  });

  revealItems.forEach((item) => observer.observe(item));
});

window.trackJasaDekatEvent = (name, params = {}) => {
  if (typeof window.gtag !== 'function' || !name) {
    return;
  }

  window.gtag('event', name, {
    app_name: 'JasaDekat',
    page_path: window.location.pathname,
    ...params,
  });
};

document.addEventListener('click', (event) => {
  const target = event.target.closest('[data-analytics-event]');

  if (!target) {
    return;
  }

  window.trackJasaDekatEvent(target.dataset.analyticsEvent, {
    event_label: target.dataset.analyticsLabel || target.textContent.trim().slice(0, 80),
  });
});

document.addEventListener('submit', (event) => {
  const form = event.target.closest('form[data-analytics-event]');

  if (!form) {
    return;
  }

  window.trackJasaDekatEvent(form.dataset.analyticsEvent, {
    event_label: form.dataset.analyticsLabel || form.getAttribute('action') || window.location.pathname,
  });
});
