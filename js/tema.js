// Temă luminoasă / întunecată salvată în localStorage.
document.addEventListener('DOMContentLoaded', () => {
  const CHEIE = 'aripi:tema';
  const buton = document.getElementById('buton-tema');
  if (!buton) return;

  function aplica(tema) {
    const esteIntunecat = tema === 'intunecat';
    if (esteIntunecat) {
      document.documentElement.setAttribute('data-tema', 'intunecat');
    } else {
      document.documentElement.removeAttribute('data-tema');
    }
    buton.setAttribute('aria-pressed', String(esteIntunecat));
    buton.textContent = esteIntunecat ? 'Temă luminoasă' : 'Temă întunecată';
  }

  let temaInitiala = 'luminos';
  try {
    if (localStorage.getItem(CHEIE) === 'intunecat') {
      temaInitiala = 'intunecat';
    }
  } catch (e) {
    temaInitiala = 'luminos';
  }
  aplica(temaInitiala);

  buton.addEventListener('click', () => {
    const urm = document.documentElement.getAttribute('data-tema') === 'intunecat'
      ? 'luminos'
      : 'intunecat';
    try {
      localStorage.setItem(CHEIE, urm);
    } catch (e) {
      // stocare indisponibilă în mod privat
    }
    aplica(urm);
  });
});
