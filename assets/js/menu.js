document.addEventListener('DOMContentLoaded', () => {
  const navigation = document.querySelector('#site-navigation');
  const toggle = navigation?.querySelector('.menu-toggle');
  const menu = navigation?.querySelector('.main-menu-container');

  if (!navigation || !toggle || !menu) {
    return;
  }

  const closeMenu = () => {
    navigation.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
  };

  toggle.addEventListener('click', () => {
    const isOpen = navigation.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(isOpen));
  });

  menu.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMenu);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeMenu();
      toggle.focus();
    }
  });

  window.addEventListener('resize', () => {
    if (window.matchMedia('(min-width: 768px)').matches) {
      closeMenu();
    }
  });

  const header = document.querySelector('#masthead.site-header');
  const inverseSections = document.querySelectorAll('.introduction_text_inverse');

  if (header && inverseSections.length && 'IntersectionObserver' in window) {
    const headerObserver = new IntersectionObserver((entries) => {
      const intersecting = entries.some((entry) => entry.isIntersecting);
      header.classList.toggle('is-inverted', intersecting);
    }, {
      rootMargin: '-20% 0px -55% 0px',
      threshold: 0,
    });

    inverseSections.forEach((section) => headerObserver.observe(section));
  }

  const desktopMenuLinks = document.querySelectorAll('#masthead .main-menu a, #masthead .nav-desktop__page-name');

  desktopMenuLinks.forEach((link) => {
    const computed = window.getComputedStyle(link);
    const originalWeight = computed.fontWeight;

    link.style.fontWeight = '500';
    const reservedWidth = Math.ceil(link.getBoundingClientRect().width);
    link.style.removeProperty('font-weight');

    if (window.matchMedia('(min-width: 768px)').matches) {
      link.style.width = `${reservedWidth}px`;
      link.style.justifyContent = 'center';
    }
  });

  document.querySelectorAll('.more-facts-desktop').forEach((component) => {
    const button = component.querySelector('.more-facts-desktop__preview');

    if (!button) return;

    button.addEventListener('click', () => {
      const isOpen = component.classList.toggle('is-open');
      button.setAttribute('aria-expanded', String(isOpen));
    });

    component.addEventListener('mouseleave', () => {
      if (component.classList.contains('is-open')) {
        component.classList.remove('is-open');
        button.setAttribute('aria-expanded', 'false');
      }
    });
  });

  if (window.matchMedia('(max-width: 767.98px)').matches) {
    document.querySelectorAll('.more-facts-desktop').forEach((component, index) => {
      if (index > 1) return;
      const button = component.querySelector('.more-facts-desktop__preview');
      component.classList.add('is-open');
      button?.setAttribute('aria-expanded', 'true');
    });
  }
});
