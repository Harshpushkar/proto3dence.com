
    document.addEventListener('DOMContentLoaded', () => {
      const revealEls = document.querySelectorAll('.reveal');
      const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      if (prefersReduced) {
        revealEls.forEach(el => { el.style.opacity = 1; el.style.transform = 'none'; });
        return;
      }

      const io = new IntersectionObserver((entries, obs) => {
        entries.forEach(e => {
          if (e.isIntersecting) {
            e.target.style.transition = 'opacity .6s ease, transform .6s ease';
            e.target.style.opacity = 1;
            e.target.style.transform = 'translateY(0)';
            obs.unobserve(e.target);
          }
        });
      }, {threshold: 0.12});

      revealEls.forEach(el => {
        el.style.opacity = 0;
        el.style.transform = 'translateY(18px)';
        io.observe(el);
      });
    });