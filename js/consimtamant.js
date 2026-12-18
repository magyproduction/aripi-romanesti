// Banner GDPR de consimțământ pentru cookie-uri și preferințe opționale.
document.addEventListener('DOMContentLoaded', () => {
  const CHEIE = 'aripi:consimtamant:v1';
  const banner = document.getElementById('banner-cookie');
  const btnAccept = document.getElementById('cookie-accept');
  const btnRefuz = document.getElementById('cookie-refuz');
  const btnSchimba = document.getElementById('schimba-cookie');
  const btnRetrage = document.getElementById('retrage-consimtamant');
  const stareEl = document.getElementById('stare-consimtamant');

  if (!banner || !btnAccept || !btnRefuz) return;

  function citeste() {
    try {
      const salvat = JSON.parse(localStorage.getItem(CHEIE) || 'null');
      return salvat && typeof salvat.optionale === 'boolean' ? salvat : null;
    } catch (e) {
      return null;
    }
  }

  function actualizeazaStare(alegere) {
    banner.hidden = alegere !== null;
    if (stareEl) {
      if (alegere === null) {
        stareEl.textContent = 'Stare curentă: alegerea nu a fost încă exprimată (module opționale oprite).';
      } else if (alegere.optionale) {
        stareEl.textContent = 'Stare curentă: opționale acceptate la ' + alegere.data.slice(0, 10) + ' (versiune ' + alegere.versiune + ').';
      } else {
        stareEl.textContent = 'Stare curentă: opționale refuzate la ' + alegere.data.slice(0, 10) + ' (doar cookie-uri esențiale).';
      }
    }
  }

  function salveaza(optionale) {
    const inregistrare = {
      optionale: Boolean(optionale),
      data: new Date().toISOString(),
      versiune: 1
    };
    try {
      localStorage.setItem(CHEIE, JSON.stringify(inregistrare));
    } catch (e) {
      // mod privat
    }
    actualizeazaStare(inregistrare);
  }

  function redeschide() {
    try {
      localStorage.removeItem(CHEIE);
    } catch (e) {
      // ignorat
    }
    actualizeazaStare(null);
    btnAccept.focus();
  }

  btnAccept.addEventListener('click', () => salveaza(true));
  btnRefuz.addEventListener('click', () => salveaza(false));
  if (btnSchimba) btnSchimba.addEventListener('click', redeschide);
  if (btnRetrage) btnRetrage.addEventListener('click', redeschide);

  actualizeazaStare(citeste());
});
