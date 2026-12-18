// Slideshow accesibil pe pagina principală, cu respectarea prefers-reduced-motion.
document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('slideshow-expozitie');
  if (!container) return;

  const slideuri = Array.from(container.querySelectorAll('.slide'));
  const btnPrev = container.querySelector('[data-slide="prev"]');
  const btnNext = container.querySelector('[data-slide="next"]');
  const btnPauza = container.querySelector('[data-slide="pauza"]');
  const indicator = container.querySelector('.slideshow-indicator');

  if (slideuri.length <= 1) return;

  let index = 0;
  const redus = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let activ = !redus;
  let timer = null;

  function arata(nou) {
    index = (nou + slideuri.length) % slideuri.length;
    slideuri.forEach((el, i) => {
      el.classList.toggle('activ', i === index);
      el.setAttribute('aria-hidden', String(i !== index));
    });
    if (indicator) {
      indicator.textContent = (index + 1) + ' / ' + slideuri.length;
    }
  }

  function opreste() {
    if (timer !== null) {
      clearInterval(timer);
      timer = null;
    }
  }

  function porneste() {
    opreste();
    if (!activ) return;
    timer = setInterval(() => arata(index + 1), 5000);
  }

  if (btnPrev) {
    btnPrev.addEventListener('click', () => {
      arata(index - 1);
      porneste();
    });
  }
  if (btnNext) {
    btnNext.addEventListener('click', () => {
      arata(index + 1);
      porneste();
    });
  }
  if (btnPauza) {
    btnPauza.textContent = activ ? 'Pauză' : 'Pornește';
    btnPauza.setAttribute('aria-pressed', String(!activ));
    btnPauza.addEventListener('click', () => {
      activ = !activ;
      btnPauza.textContent = activ ? 'Pauză' : 'Pornește';
      btnPauza.setAttribute('aria-pressed', String(!activ));
      if (activ) {
        porneste();
      } else {
        opreste();
      }
    });
  }

  arata(0);
  porneste();
});
