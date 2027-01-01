const reducedStarMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
let starOffset = -Math.max(0, window.scrollY) * 0.35;
let starFrame = null;
let previousStarTime = null;

const drawStars = time => {
  const target = -Math.max(0, window.scrollY) * 0.35;
  const elapsed = time - (previousStarTime ?? time - 16);
  starOffset += (target - starOffset) * (1 - Math.exp(-elapsed / 120));

  if (Math.abs(target - starOffset) < 0.1) {
    starOffset = target;
    starFrame = null;
    previousStarTime = null;
  } else {
    previousStarTime = time;
    starFrame = window.requestAnimationFrame(drawStars);
  }

  document.body.style.setProperty('--star-scroll-offset', `${starOffset}px`);
};

const queueStarFrame = () => {
  if (!reducedStarMotion.matches && starFrame === null) {
    starFrame = window.requestAnimationFrame(drawStars);
  }
};

const updateStarTravel = () => {
  const page = document.scrollingElement;
  const travel = Math.max(0, page.scrollHeight - page.clientHeight) * 0.35;
  document.body.style.setProperty('--star-scroll-travel', `${Math.ceil(travel)}px`);
  queueStarFrame();
};

window.addEventListener('scroll', queueStarFrame, { passive: true });
window.addEventListener('resize', updateStarTravel);
window.addEventListener('pageshow', updateStarTravel);
new ResizeObserver(updateStarTravel).observe(document.body);
reducedStarMotion.addEventListener('change', () => {
  if (starFrame !== null) window.cancelAnimationFrame(starFrame);
  starFrame = null;
  previousStarTime = null;
  starOffset = -Math.max(0, window.scrollY) * 0.35;
  queueStarFrame();
});
updateStarTravel();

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
