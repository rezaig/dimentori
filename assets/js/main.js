document.querySelector('#plan-summary')?.addEventListener('show.bs.modal', event => {
  const plan = document.querySelector('.subscription-plan input:checked').closest('label');
  event.currentTarget.querySelector('[data-plan-details]').textContent = plan.dataset.summary;
});

document.querySelectorAll('.home-courses').forEach(section => {
  const strip = section.querySelector('.home-course-strip');
  const previous = section.querySelector('[data-course-previous]');
  const next = section.querySelector('[data-course-next]');
  const [first, second] = strip.children;
  if (!second) return;

  const updateControls = () => {
    const end = strip.scrollWidth - strip.clientWidth;
    previous.disabled = strip.scrollLeft <= 1;
    next.disabled = strip.scrollLeft >= end - 1;
  };

  const scrollByCourse = direction => {
    const step = second.getBoundingClientRect().left - first.getBoundingClientRect().left;
    strip.scrollBy({ left: direction * step });
  };

  previous.addEventListener('click', () => scrollByCourse(-1));
  next.addEventListener('click', () => scrollByCourse(1));
  strip.addEventListener('scroll', updateControls, { passive: true });
  new ResizeObserver(updateControls).observe(strip);
  updateControls();
});
