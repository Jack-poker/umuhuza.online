(function () {
  const page = document.querySelector('.about-page');
  const revealTargets = page && page.querySelectorAll(
    '.about-intro, .about-section, .about-step, .about-plan-card, .accordion-item'
  );
  const prefersReducedMotion = window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (!page || !revealTargets || !revealTargets.length || prefersReducedMotion || !('IntersectionObserver' in window)) {
    return;
  }

  page.classList.add('about-page--animate');

  const observer = new IntersectionObserver((entries, currentObserver) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        currentObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -24px 0px' });

  revealTargets.forEach((target) => {
    target.classList.add('about-reveal');
    observer.observe(target);
  });
})();
