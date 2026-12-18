<?php
// Acasă: slideshow cu exponatele recomandate, ambianță audio offline, secțiuni și cronologie.
require __DIR__ . '/includes/functii.php';

$pdo = db();
$sectiuni = $pdo->query(
    'SELECT c.nume, c.slug, COUNT(e.id_exponat) AS nr_exponate
       FROM categorii c
       LEFT JOIN exponate e ON e.id_categorie = c.id_categorie
      GROUP BY c.id_categorie, c.nume, c.slug, c.ordine
      ORDER BY c.ordine'
)->fetchAll();
$recomandate = $pdo->query(
    'SELECT titlu, slug, datare, tip, rezumat, imagine_principala
       FROM exponate
      WHERE recomandat = 1
      ORDER BY an, id_exponat
      LIMIT 4'
)->fetchAll();
$cronologie = $pdo->query('SELECT titlu, slug, an FROM exponate ORDER BY an, id_exponat')->fetchAll();

$titlu_pagina = 'Aripi românești — 12 repere ale zborului';
$descriere_pagina = 'Expoziție virtuală cu 12 repere ale aviației și cosmonauticii românești, de la manuscrisul lui Conrad Haas (1555) la zborul lui Dumitru Prunariu (1981).';
$canonical_cale = 'index.php';
$pagina_curenta = 'acasa';
$scripturi_extra = ['js/slideshow.js'];
$json_ld = [
    '@context' => 'https://schema.org',
    '@type' => 'ExhibitionEvent',
    'name' => 'Aripi românești — 12 repere ale zborului',
    'description' => $descriere_pagina,
    'inLanguage' => 'ro',
    'url' => url_baza_site() . 'index.php',
    'image' => url_baza_site() . 'img/og-aripi.png',
    'organizer' => [
        '@type' => 'Person',
        'name' => 'Marius Gabriel Ion',
    ],
];

require __DIR__ . '/includes/header.php';
?>
  <main id="continut">
    <section class="erou">
      <div class="container erou-rand">
        <div>
          <h1>Aripi românești</h1>
          <p class="erou-text">12 repere ale zborului, de la rachetele lui Conrad Haas la zborul cosmic al lui Dumitru Prunariu.</p>
          <div class="erou-actiuni">
            <a class="buton" href="colectie.php">Intră în expoziție</a>
            <a class="buton-secundar" href="cronologie.php">Vezi cronologia</a>
          </div>
          <div class="audio-caseta">
            <p><strong>Ambianță sonoră de hangar</strong> (fișier local, fără redare automată)</p>
            <audio controls preload="none">
              <source src="media/ambianta-zbor.wav" type="audio/wav">
              Browserul nu suportă elementul audio HTML5.
            </audio>
          </div>
        </div>

        <div id="slideshow-expozitie" class="slideshow" role="region" aria-label="Exponate recomandate în prim-plan">
          <div class="slideshow-cadru">
<?php foreach ($recomandate as $idx => $s): ?>
            <div class="slide<?= $idx === 0 ? ' activ' : '' ?>">
              <a href="<?= e(url_exponat($s['slug'])) ?>">
                <img src="<?= e($s['imagine_principala']) ?>" alt="<?= e($s['titlu']) ?> (<?= e($s['datare']) ?>) — planșă tehnică din expoziție" width="800" height="500">
                <div class="slide-legenda">
                  <strong><?= e($s['titlu']) ?></strong>
                  <span><?= e($s['datare']) ?> · <?= e(tip_text($s['tip'])) ?></span>
                </div>
              </a>
            </div>
<?php endforeach; ?>
          </div>
<?php if (count($recomandate) > 1): ?>
          <div class="slideshow-controale">
            <button class="buton-secundar" type="button" data-slide="prev">← Anterior</button>
            <span class="slideshow-indicator" aria-live="polite">1 / <?= count($recomandate) ?></span>
            <button class="buton-secundar" type="button" data-slide="pauza" aria-pressed="false">Pauză</button>
            <button class="buton-secundar" type="button" data-slide="next">Următor →</button>
          </div>
<?php endif; ?>
        </div>
      </div>
    </section>

    <div class="container">
      <section aria-labelledby="t-sectiuni">
        <h2 id="t-sectiuni">Secțiunile expoziției</h2>
        <ul class="sectiuni">
<?php foreach ($sectiuni as $s): ?>
          <li><a href="colectie.php?sectiune=<?= e($s['slug']) ?>"><strong><?= e($s['nume']) ?></strong><?= (int) $s['nr_exponate'] ?> exponate</a></li>
<?php endforeach; ?>
        </ul>
      </section>

      <section aria-labelledby="t-recomandate">
        <h2 id="t-recomandate">Exponate recomandate</h2>
        <div class="grila grila-plina">
<?php foreach (array_slice($recomandate, 0, 3) as $x): ?>
          <?= card_exponat($x) ?>

<?php endforeach; ?>
        </div>
      </section>

      <section aria-labelledby="t-cronologie">
        <div class="titlu-rand">
          <h2 id="t-cronologie">Fragment din cronologie</h2>
          <a href="cronologie.php">Vezi cronologia →</a>
        </div>
        <div class="axa-scroll">
          <ol class="axa">
<?php foreach ($cronologie as $x): ?>
            <li><a href="<?= e(url_exponat($x['slug'])) ?>"><?= (int) $x['an'] ?><span class="ascuns">: <?= e($x['titlu']) ?></span></a></li>
<?php endforeach; ?>
          </ol>
        </div>
      </section>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
