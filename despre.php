<?php
// Despre expoziție: introducere narativă, motivul colecției, traseul vizitei și licențele fișierelor media.
require __DIR__ . '/includes/functii.php';

$titlu_pagina = 'Despre expoziție · Aripi românești';
$descriere_pagina = 'Povestea expoziției virtuale Aripi românești, traseul vizitei prin cele patru secțiuni și licențele fișierelor media folosite.';
$canonical_cale = 'despre.php';
$pagina_curenta = 'despre';
require __DIR__ . '/includes/header.php';
?>
  <main id="continut" class="container pagina descriere">
    <nav class="fir" aria-label="Fir de navigare">
      <ol>
        <li><a href="index.php">Acasă</a></li>
        <li aria-current="page">Despre expoziție</li>
      </ol>
    </nav>

    <h1>Despre expoziție</h1>

    <section aria-labelledby="t-concept">
      <h2 id="t-concept">Introducere și motivul colecției</h2>
      <p>„Aripi românești — 12 repere ale zborului” adună într-un spațiu digital unitar momente definitorii din istoria
        aviației și cosmonauticii românești. Ideea a pornit din dorința de a pune în dialog repere cunoscute, precum
        aparatele lui Vuia, Vlaicu și Coandă sau avionul IAR-80, cu documente tehnice mai puțin vizibile publicului larg,
        precum manuscrisul lui Conrad Haas din secolul al XVI-lea și tratatul lui Hermann Oberth.</p>
      <p>Fiecare exponat are o fișă tehnică structurată, o planșă principală, o schemă grafică de detaliu, legături către
        personalitățile implicate și surse bibliografice verificate.</p>
    </section>

    <section aria-labelledby="t-traseu">
      <h2 id="t-traseu">Traseul vizitei</h2>
      <ol>
        <li><strong>Pionierii zborului (1906–1910):</strong> primele aparate construite de Traian Vuia, Henri Coandă și Aurel Vlaicu.</li>
        <li><strong>Rachete și cosmos (1529–1981):</strong> de la racheta în trepte a lui Conrad Haas și teoria lui Hermann Oberth la misiunea Soiuz 40.</li>
        <li><strong>Aviație militară (1937–1985):</strong> evoluția industriei aeronautice autohtone de la IAR-37 și IAR-80 la IAR-93 Vultur și IAR-99 Șoim.</li>
        <li><strong>Transport aerian (1975–1982):</strong> programele de cooperare industrială IAR-330 Puma și Rombac 1-11.</li>
      </ol>
      <p>Expoziția poate fi parcursă tematic în pagina <a href="colectie.php">Colecție</a> sau în ordine istorică în
        <a href="cronologie.php">Cronologie</a>.</p>
    </section>

    <section aria-labelledby="t-autor">
      <h2 id="t-autor">Autorul</h2>
      <p>Marius Gabriel Ion, grupa 951 GID, Facultatea de Inginerie Aerospațială, UNSTPB. Proiect realizat pentru
        disciplina Web Design, anul universitar 2026–2027.</p>
    </section>

    <section aria-labelledby="t-licente">
      <h2 id="t-licente">Licențele fișierelor media și ale fonturilor</h2>
      <ul>
        <li><strong>Planșele grafice și schemele tehnice SVG (<code>img/exponate/*.svg</code>, <code>img/og-aripi.png</code>):</strong> ilustrații vectoriale originale create de autor pentru această expoziție, distribuite sub licența Creative Commons Atribuire 4.0 (CC BY 4.0).</li>
        <li><strong>Secvența audio ambientală (<code>media/ambianta-zbor.wav</code>):</strong> material audio sintetic original creat de autor, licență CC BY 4.0, găzduit local.</li>
        <li><strong>Fonturi găzduite local (<code>fonts/</code>):</strong> Barlow Condensed, IBM Plex Sans și IBM Plex Mono, distribuite sub licența SIL Open Font License 1.1 (OFL-1.1).</li>
        <li><strong>Date documentare și bibliografie:</strong> verificate în lucrările tipărite și articolele de referință citate individual pe pagina fiecărui exponat.</li>
      </ul>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
