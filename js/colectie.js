// Filtrare și căutare fără reîncărcarea paginii prin fetch către api/exponate.php.
document.addEventListener('DOMContentLoaded', () => {
  const formular = document.getElementById('form-filtre');
  const grila = document.getElementById('grila-exponate');
  const contor = document.getElementById('numar-exponate');
  const stare = document.getElementById('stare-filtrare');
  const linkuriSectiuni = Array.from(document.querySelectorAll('.filtre a[data-sectiune]'));

  if (!formular || !grila || !contor || !stare) return;

  const inputSectiune = formular.querySelector('input[name="sectiune"]');
  const selectTip = formular.querySelector('select[name="tip"]');
  const inputQ = formular.querySelector('input[name="q"]');
  const selectSort = formular.querySelector('select[name="sortare"]');

  let cerereCurenta = 0;

  function creeazaCard(x) {
    const art = document.createElement('article');
    art.className = 'card';

    const a = document.createElement('a');
    a.href = 'exponat.php?slug=' + encodeURIComponent(x.slug);

    const img = document.createElement('img');
    img.src = x.imagine_principala;
    img.alt = '';
    img.width = 800;
    img.height = 500;
    img.loading = 'lazy';

    const h2 = document.createElement('h2');
    h2.className = 'card-titlu';
    h2.textContent = x.titlu;

    const p = document.createElement('p');
    p.className = 'card-meta';
    p.textContent = x.datare + ' · ' + x.tip_text;

    a.appendChild(img);
    a.appendChild(h2);
    a.appendChild(p);
    art.appendChild(a);
    return art;
  }

  function actualizeazaLinkuriActive(sectiune) {
    linkuriSectiuni.forEach((a) => {
      if (a.dataset.sectiune === sectiune) {
        a.setAttribute('aria-current', 'page');
      } else {
        a.removeAttribute('aria-current');
      }
    });
  }

  async function incarca() {
    const id = ++cerereCurenta;
    const params = new URLSearchParams();
    const sectiune = inputSectiune ? inputSectiune.value.trim() : '';
    const tip = selectTip ? selectTip.value.trim() : '';
    const q = inputQ ? inputQ.value.trim() : '';
    const sortare = selectSort ? selectSort.value.trim() : 'asc';

    if (sectiune) params.set('sectiune', sectiune);
    if (tip) params.set('tip', tip);
    if (q) params.set('q', q);
    if (sortare === 'desc') params.set('sortare', 'desc');

    stare.className = 'stare-incarcare';
    stare.textContent = 'Se încarcă exponatele…';
    stare.hidden = false;
    grila.setAttribute('aria-busy', 'true');

    try {
      const resp = await fetch('api/exponate.php?' + params.toString(), {
        headers: { 'Accept': 'application/json' }
      });
      if (!resp.ok) {
        throw new Error('Cod HTTP ' + resp.status);
      }
      const date = await resp.json();
      if (id !== cerereCurenta) return;

      grila.innerHTML = '';
      if (!date.exponate || date.exponate.length === 0) {
        const gol = document.createElement('p');
        gol.textContent = 'Nu există exponate care să corespundă criteriilor selectate.';
        grila.appendChild(gol);
      } else {
        date.exponate.forEach((x) => grila.appendChild(creeazaCard(x)));
      }
      contor.textContent = date.total + (date.total === 1 ? ' exponat' : ' exponate');
      stare.hidden = true;
      stare.textContent = '';

      const urlNou = 'colectie.php' + (params.toString() ? '?' + params.toString() : '');
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', urlNou);
      }
      actualizeazaLinkuriActive(sectiune);
    } catch (err) {
      if (id !== cerereCurenta) return;
      stare.className = 'stare-eroare';
      stare.textContent = 'Nu s-au putut încărca exponatele. Verificați conexiunea locală și încercați din nou.';
      stare.hidden = false;
    } finally {
      if (id === cerereCurenta) {
        grila.removeAttribute('aria-busy');
      }
    }
  }

  formular.addEventListener('submit', (ev) => {
    ev.preventDefault();
    incarca();
  });

  if (selectTip) selectTip.addEventListener('change', incarca);
  if (selectSort) selectSort.addEventListener('change', incarca);

  let timerCautare = null;
  if (inputQ) {
    inputQ.addEventListener('input', () => {
      clearTimeout(timerCautare);
      timerCautare = setTimeout(incarca, 250);
    });
  }

  linkuriSectiuni.forEach((a) => {
    a.addEventListener('click', (ev) => {
      ev.preventDefault();
      if (inputSectiune) {
        inputSectiune.value = a.dataset.sectiune || '';
      }
      incarca();
    });
  });
});
