<?php
// Politica de confidențialitate și administrarea consimțământului GDPR.
require __DIR__ . '/includes/functii.php';

$titlu_pagina = 'Politica de confidențialitate · Aripi românești';
$descriere_pagina = 'Informații despre datele personale colectate, cookie-urile de sesiune, stocarea locală și drepturile GDPR în expoziția Aripi românești.';
$canonical_cale = 'confidentialitate.php';
$pagina_curenta = '';
require __DIR__ . '/includes/header.php';
?>
  <main id="continut" class="container pagina">
    <nav class="fir" aria-label="Fir de navigare">
      <ol>
        <li><a href="index.php">Acasă</a></li>
        <li aria-current="page">Confidențialitate</li>
      </ol>
    </nav>

    <h1>Politica de confidențialitate</h1>
    <p>Expoziția virtuală <strong>Aripi românești</strong> este un proiect academic care funcționează integral local, fără servicii de analiză terțe și fără transferuri de date către terți.</p>

    <section class="descriere" aria-labelledby="t-date">
      <h2 id="t-date">1. Ce date colectăm</h2>
      <ul>
        <li><strong>Formularul de contact / cartea de oaspeți:</strong> nume, adresă de email, subiect (opțional) și conținutul mesajului, salvate în tabelul <code>mesaje</code> din baza de date locală. Adresa de email nu se afișează public.</li>
        <li><strong>Zona de administrare:</strong> adresa de email și parola criptată (<code>password_hash</code>) pentru conturile editorilor, precum și un cookie strict necesar de sesiune (<code>PHPSESSID</code>, <code>HttpOnly</code>, <code>SameSite=Lax</code>).</li>
        <li><strong>Preferințe locale în browser (<code>localStorage</code>):</strong> tema vizuală aleasă (<code>aripi:tema</code>) și decizia privind modulele opționale (<code>aripi:consimtamant:v1</code>).</li>
      </ul>
    </section>

    <section class="descriere" aria-labelledby="t-scop">
      <h2 id="t-scop">2. Scopul și durata stocării</h2>
      <p>Datele din formularul de contact sunt păstrate exclusiv pentru gestionarea mesajelor și afișarea impresiilor vizitatorilor (fără adresa de email) pe durata evaluării academice a proiectului. Cookie-ul de sesiune expiră la închiderea browserului sau la deconectare.</p>
    </section>

    <section class="descriere" aria-labelledby="t-acces">
      <h2 id="t-acces">3. Cine are acces la date</h2>
      <p>Accesul la baza de date locală și la panoul de administrare aparține exclusiv autorului proiectului (Marius Gabriel Ion) și cadrului didactic evaluator. Site-ul nu integrează scripturi terțe, fonturi externe sau pixeli de urmărire.</p>
    </section>

    <section class="descriere" aria-labelledby="t-drepturi">
      <h2 id="t-drepturi">4. Drepturile utilizatorilor (GDPR)</h2>
      <p>Conform Regulamentului (UE) 2016/679, aveți dreptul de acces la datele transmise, dreptul la rectificare, dreptul la ștergere și dreptul de a vă retrage consimțământul în orice moment. Pentru ștergerea unui mesaj transmis din formular, ne puteți contacta prin pagina <a href="contact.php">Contact</a> sau prin administratorul proiectului.</p>
    </section>

    <section class="descriere" aria-labelledby="t-preferinte">
      <h2 id="t-preferinte">5. Administrarea consimțământului</h2>
      <p id="stare-consimtamant" role="status">Stare curentă: se verifică preferințele salvate în browser…</p>
      <p><button id="retrage-consimtamant" class="buton-secundar" type="button">Retrage sau modifică preferințele cookie</button></p>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
