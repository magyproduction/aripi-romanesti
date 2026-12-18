// Lightbox accesibil pentru galeria de imagini de pe pagina exponatului.
document.addEventListener('DOMContentLoaded', () => {
  const lightbox = document.getElementById('lightbox');
  const imgMare = document.getElementById('lightbox-img');
  const titluEl = document.getElementById('lightbox-titlu');
  const creditEl = document.getElementById('lightbox-credit');
  const btnInchide = document.getElementById('lightbox-inchide');
  const btnPrev = document.getElementById('lightbox-prev');
  const btnNext = document.getElementById('lightbox-next');
  const imaginePrincipala = document.getElementById('imagine-principala');
  const butonPrincipala = document.getElementById('buton-galerie-principala');
  const legendaPrincipala = document.getElementById('legenda-principala');
  const miniaturi = Array.from(document.querySelectorAll('.miniaturi a[data-index]'));

  if (!lightbox || !imgMare || !btnInchide || !imaginePrincipala) return;

  const elemente = miniaturi.length > 0
    ? miniaturi.map((a) => ({
        src: a.getAttribute('href') || '',
        alt: a.dataset.alt || '',
        credit: a.dataset.credit || ''
      }))
    : [{
        src: imaginePrincipala.getAttribute('src') || '',
        alt: imaginePrincipala.getAttribute('alt') || '',
        credit: legendaPrincipala ? legendaPrincipala.textContent : ''
      }];

  let curent = 0;
  let declansator = null;

  function actualizeazaPrincipala(idx) {
    const it = elemente[idx];
    if (!it) return;
    imaginePrincipala.src = it.src;
    imaginePrincipala.alt = it.alt;
    if (legendaPrincipala) {
      legendaPrincipala.textContent = it.credit;
    }
    miniaturi.forEach((a, i) => a.classList.toggle('activa', i === idx));
  }

  function afiseazaInLightbox(idx) {
    curent = (idx + elemente.length) % elemente.length;
    const it = elemente[curent];
    imgMare.src = it.src;
    imgMare.alt = it.alt;
    if (titluEl) titluEl.textContent = it.alt + ' (' + (curent + 1) + ' / ' + elemente.length + ')';
    if (creditEl) creditEl.textContent = it.credit;
    actualizeazaPrincipala(curent);
  }

  function deschide(idx, sursa) {
    declansator = sursa || document.activeElement;
    afiseazaInLightbox(idx);
    lightbox.hidden = false;
    btnInchide.focus();
  }

  function inchide() {
    lightbox.hidden = true;
    if (declansator && typeof declansator.focus === 'function') {
      declansator.focus();
    }
  }

  if (butonPrincipala) {
    butonPrincipala.addEventListener('click', () => deschide(curent, butonPrincipala));
  }

  miniaturi.forEach((a) => {
    a.addEventListener('click', (ev) => {
      ev.preventDefault();
      const idx = parseInt(a.dataset.index || '0', 10) || 0;
      actualizeazaPrincipala(idx);
      deschide(idx, a);
    });
  });

  btnInchide.addEventListener('click', inchide);
  if (btnPrev) btnPrev.addEventListener('click', () => afiseazaInLightbox(curent - 1));
  if (btnNext) btnNext.addEventListener('click', () => afiseazaInLightbox(curent + 1));

  lightbox.addEventListener('click', (ev) => {
    if (ev.target === lightbox) inchide();
  });

  document.addEventListener('keydown', (ev) => {
    if (lightbox.hidden) return;
    if (ev.key === 'Escape') {
      ev.preventDefault();
      inchide();
    } else if (ev.key === 'ArrowLeft') {
      ev.preventDefault();
      afiseazaInLightbox(curent - 1);
    } else if (ev.key === 'ArrowRight') {
      ev.preventDefault();
      afiseazaInLightbox(curent + 1);
    }
  });
});
