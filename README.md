# Aripi românești — 12 repere ale zborului

Expoziție virtuală realizată în PHP 8, MySQL 8, HTML5 semantic, CSS3 și JavaScript (fără framework-uri externe și fără dependențe de CDN), dedicată istoriei aviației și cosmonauticii românești. Proiect final pentru disciplina **Web Design**, UNSTPB — Facultatea de Inginerie Aerospațială, Master An I, grupa **951 GID**, anul universitar 2026–2027.

Depozit Git: `https://github.com/magyproduction/aripi-romanesti`

---

## Cerințe

- **PHP 8.0+** cu extensiile `pdo_mysql`, `mbstring`, `dom`, `simplexml` (testat local pe MAMP 7.4, PHP 8.3.30 și verificat pentru compatibilitate PHP 8.0)
- **MySQL 8.0+** / MariaDB 10.6+ (motor InnoDB, `utf8mb4_romanian_ci`)
- **Apache 2.4** (cu `mod_rewrite`, `mod_headers`, `mod_expires`) — funcționare integral offline, fără acces la internet

---

## Instalare și rulare locală (MAMP)

1. Copiați folderul `aripi-romanesti/` în `/Applications/MAMP/htdocs/` (sau creați un link simbolic) și porniți serverele Apache + MySQL din MAMP.
2. Copiați `includes/config.example.php` în `includes/config.php` și verificați datele de conectare (fișierul `includes/config.php` este ignorat de Git și blocat prin `.htaccess`).
3. Creați și populați baza de date `aripi_romanesti`:
   - din linie de comandă:
     ```bash
     mysql -u root -proot -h 127.0.0.1 -P 8889 < sql/schema.sql
     mysql -u root -proot -h 127.0.0.1 -P 8889 aripi_romanesti < sql/seed.sql
     ```
   - sau importați direct exportul complet `sql/aripi_romanesti_export.sql` din phpMyAdmin (`http://localhost:8888/phpMyAdmin5/`).
4. Deschideți expoziția în browser la `http://localhost:8888/aripi-romanesti/`.

### Cont de test pentru zona de administrare

- **Adresă:** `http://localhost:8888/aripi-romanesti/admin/login.php`
- **Email:** `admin@aripi-romanesti.local`
- **Parolă:** `Aripi2026!` (stocată în baza de date exclusiv ca hash `bcrypt` prin `password_hash()`)

---

## Structura proiectului

```text
aripi-romanesti/
├── index.php                  Pagina principală (slideshow, audio local, secțiuni, cronologie)
├── colectie.php               Catalog cu filtrare multi-criteriu (server + fetch API)
├── exponat.php                Fișă completă exponat (galerie, lightbox, specificații, persoane, surse, JSON-LD)
├── cronologie.php             Axa cronologică completă (1529–1985)
├── despre.php                 Concept, traseul vizitei, autor și licențe media/fonturi
├── contact.php                Formular de contact protejat CSRF + cartea de oaspeți
├── cautare.php                Căutare după titlu, rezumat sau an
├── confidentialitate.php      Politica de confidențialitate și administrarea consimțământului GDPR
├── api/
│   └── exponate.php           Endpoint JSON pentru filtrare și căutare fără reîncărcare
├── admin/
│   ├── login.php              Autentificare administrator (password_verify + CSRF)
│   ├── logout.php             Deconectare securizată (POST + CSRF)
│   ├── index.php              Panou administrare exponate și mesaje
│   ├── exponat_form.php       Adăugare / editare exponat (validare server + PRG)
│   ├── exponat_sterge.php     Ștergere exponat (POST + CSRF)
│   └── mesaj_actiune.php      Marcare citit/nou și ștergere mesaje (POST + CSRF)
├── includes/
│   ├── .htaccess              Blochează accesul direct din browser (403 Forbidden)
│   ├── config.example.php     Șablon de configurare (versionat)
│   ├── db.php                 Conexiune PDO cu emulare oprită și funcția e()
│   ├── securitate.php         Sesiuni sigure, CSRF, autentificare și antete HTTP
│   ├── functii.php            Funcții comune, carduri exponate și pagina 404
│   ├── header.php             Antet comun, SEO, Open Graph, JSON-LD, comutator temă
│   └── footer.php             Subsol comun și banner GDPR de consimțământ
├── css/style.css              Design responsiv, fonturi locale, temă luminoasă/întunecată, reduced-motion
├── js/
│   ├── meniu.js               Meniu mobil accesibil (aria-expanded)
│   ├── tema.js                Comutator temă luminoasă / întunecată (localStorage)
│   ├── slideshow.js           Slideshow accesibil pe pagina principală (Anterior/Următor/Pauză)
│   ├── colectie.js            Filtrare și căutare live prin fetch() către api/exponate.php
│   ├── lightbox.js            Galerie modală pe pagina exponatului (tastatură Esc/săgeți + focus)
│   └── consimtamant.js        Banner GDPR cu Accept/Refuz egale și retragere consimțământ
├── fonts/                     Fonturi găzduite local (Barlow Condensed, IBM Plex Sans, IBM Plex Mono)
├── img/exponate/              24 de planșe și scheme tehnice SVG originale (2 per exponat) + og-aripi.png
├── media/ambianta-zbor.wav    Secvență audio ambientală găzduită local (fără autoplay)
├── sql/
│   ├── .htaccess              Blochează accesul direct din browser (403 Forbidden)
│   ├── schema.sql             Structura celor 9 tabele relaționale
│   ├── seed.sql               Datele complete ale celor 12 exponate, cont admin și mesaje inițiale
│   └── aripi_romanesti_export.sql  Export SQL complet din MySQL 8
├── docs/                      Capturi de ecran și prezentarea finală (PPTX + PDF)
├── .htaccess                  Securitate Apache, antete HTTP, blocare fișiere sensibile, cache static
├── robots.txt                 Reguli pentru motoarele de căutare
├── sitemap.xml                Harta XML a tuturor paginilor și exponatelor
└── audit.php                  Script CLI de verificare automată SEO, accesibilitate și securitate
```

---

## Funcționalități implementate (Etapele 1–6)

1. **Structură, conținut și media locală (Etapele 1–4):**
   - 9 tabele normalizate (`categorii`, `exponate`, `imagini`, `specificatii`, `persoane`, `exponat_persoana`, `surse`, `utilizatori`, `mesaje`) și 12 exponate complete grupate în 4 secțiuni.
   - 24 de ilustrații vectoriale originale SVG (planșa principală + planșa tehnică de detaliu pentru fiecare exponat), imagine Open Graph (`img/og-aripi.png`) și ambianță sonoră locală (`media/ambianta-zbor.wav`, controlată de utilizator).
   - Fonturi găzduite integral local în `fonts/` — site-ul funcționează fără internet.
   - Design responsiv (desktop, tabletă, mobil 390 px), tranziții fine și suport complet pentru `@media (prefers-reduced-motion: reduce)`.
2. **Interactivitate JavaScript și API JSON (Etapa 5):**
   - Comutator temă luminoasă / întunecată cu persistență în `localStorage` și script anti-FOUC.
   - Slideshow accesibil pe pagina principală cu butoane Anterior / Următor / Pauză.
   - Filtrare multi-criteriu (secțiune + tip exponat + căutare text/an + sortare) fără reîncărcarea paginii prin `fetch()` către `api/exponate.php`, cu stare de încărcare/eroare (`aria-live="polite"`) și degradare grațioasă fără JavaScript.
   - Galerie cu lightbox modal accesibil pe `exponat.php` (navigare cu mouse și tastatură: `Esc`, `ArrowLeft`, `ArrowRight`, restaurarea focusului).
3. **Formulare, autentificare și administrare CRUD (Etapa 5):**
   - Formular de contact cu validare server, păstrarea valorilor la eroare, PRG (`303 See Other`) și afișarea mesajelor recente în cartea de oaspeți fără expunerea adreselor de email.
   - Zonă de administrare protejată prin sesiune (`admin/`) pentru adăugarea, editarea și ștergerea exponatelor, respectiv marcarea ca citit/ștergerea mesajelor.
4. **Securitate, SEO tehnic, GDPR și verificare finală (Etapa 6):**
   - Interogări pregătite PDO (`ATTR_EMULATE_PREPARES => false`), escape HTML (`e()`), protecție CSRF pe toate formularele POST (`hash_equals`), parole cu `password_hash`/`password_verify`, regenerarea ID-ului de sesiune la autentificare, cookie-uri `HttpOnly` + `SameSite=Lax`, `display_errors=0` când `debug=false`.
   - Antete HTTP (`X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options`, `Content-Security-Policy`) și blocarea accesului la `includes/`, `sql/`, `.git/`, `.env`, `*.sql`, `audit.php` (`403 Forbidden`).
   - SEO complet: `title` și `meta description` unice pe fiecare pagină, `canonical`, Open Graph, date structurate JSON-LD (`ExhibitionEvent` pe acasă, `CreativeWork` pe fiecare exponat), `robots.txt` și `sitemap.xml`.
   - GDPR: pagina `confidentialitate.php` și bannerul de consimțământ cu butoane egale (`Accept opționale` / `Refuz opționale`), salvarea alegerii cu dată și versiune și buton de retragere disponibil în subsol și în pagina de confidențialitate.

---

## Verificări efectuate înainte de predare

- **Audit automat CLI (`php audit.php http://localhost:8888/aripi-romanesti/`):** `143 verificări trecute, 0 probleme`.
- **Sintaxă PHP (`php -l`) și compatibilitate PHP 8.0:** 0 erori pe toate cele 23 de fișiere `.php`.
- **Sintaxă JavaScript (`node --check`):** 0 erori pe toate cele 6 fișiere `.js`.
- **Validare HTML5 și structură semantică:** 0 erori pe toate paginile publice și de administrare.
- **Testare în browser (Chrome DevTools):** 0 erori în consolă, testate fluxurile de filtrare AJAX, lightbox, comutare temă, banner GDPR, trimitere formular contact (respingere 403 fără CSRF / succes 303 cu CSRF) și autentificare + CRUD în `admin/`.

---

## Capturi de ecran

![Pagina principală](docs/acasa.png)

![Temă întunecată](docs/dark.png)

![Banner consimțământ GDPR](docs/gdpr.png)

![Colecția cu filtrare multi-criteriu](docs/colectie.png)

![Pagina exponatului IAR-80](docs/exponat.png)

![Panou de administrare](docs/admin.png)

![Versiune mobilă](docs/mobil.png)

---

## Autor

**Marius Gabriel Ion** — Master An I, grupa **951 GID**, Facultatea de Inginerie Aerospațială, UNSTPB.
