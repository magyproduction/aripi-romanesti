<?php
/** @var string $titlu_pagina */
/** @var string $descriere_pagina */
/** @var string $canonical_cale */
/** @var string $pagina_curenta */
/** @var string $baza_cale */
/** @var string $tip_og */
/** @var string $imagine_og */
/** @var array|null $json_ld */
/** @var array $scripturi_extra */

$baza_cale = $baza_cale ?? '';
$titlu_pagina = $titlu_pagina ?? 'Aripi românești — 12 repere ale zborului';
$descriere_pagina = $descriere_pagina ?? 'Expoziție virtuală cu 12 repere ale aviației și cosmonauticii românești, de la Conrad Haas la Dumitru Prunariu.';
$canonical_cale = $canonical_cale ?? 'index.php';
$pagina_curenta = $pagina_curenta ?? '';
$tip_og = $tip_og ?? 'website';
$imagine_og = $imagine_og ?? 'img/og-aripi.png';
$scripturi_extra = $scripturi_extra ?? [];

$url_canonic = url_baza_site() . ltrim($canonical_cale, '/');
$url_imagine_og = url_baza_site() . ltrim($imagine_og, '/');
$este_autentificat = utilizator_curent() !== null;

$meniu = [
    'acasa'      => [$baza_cale . 'index.php', 'Acasă'],
    'colectie'   => [$baza_cale . 'colectie.php', 'Colecție'],
    'cronologie' => [$baza_cale . 'cronologie.php', 'Cronologie'],
    'despre'     => [$baza_cale . 'despre.php', 'Despre'],
    'contact'    => [$baza_cale . 'contact.php', 'Contact'],
    'admin'      => [$baza_cale . ($este_autentificat ? 'admin/index.php' : 'admin/login.php'), 'Administrare'],
];
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titlu_pagina) ?></title>
  <meta name="description" content="<?= e($descriere_pagina) ?>">
  <link rel="canonical" href="<?= e($url_canonic) ?>">
  <meta property="og:title" content="<?= e($titlu_pagina) ?>">
  <meta property="og:description" content="<?= e($descriere_pagina) ?>">
  <meta property="og:type" content="<?= e($tip_og) ?>">
  <meta property="og:url" content="<?= e($url_canonic) ?>">
  <meta property="og:image" content="<?= e($url_imagine_og) ?>">
  <meta property="og:locale" content="ro_RO">
  <link rel="stylesheet" href="<?= e($baza_cale) ?>css/style.css">
  <script>document.documentElement.classList.add('js');try{if(localStorage.getItem('aripi:tema')==='intunecat'){document.documentElement.setAttribute('data-tema','intunecat');}}catch(e){}</script>
  <script src="<?= e($baza_cale) ?>js/meniu.js" defer></script>
  <script src="<?= e($baza_cale) ?>js/tema.js" defer></script>
  <script src="<?= e($baza_cale) ?>js/consimtamant.js" defer></script>
<?php foreach ($scripturi_extra as $src): ?>
  <script src="<?= e($baza_cale . $src) ?>" defer></script>
<?php endforeach; ?>
<?php if (isset($json_ld) && is_array($json_ld)): ?>
  <script type="application/ld+json">
<?= json_encode($json_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
  </script>
<?php endif; ?>
</head>
<body>
  <a class="sari" href="#continut">Sari la conținut</a>
  <header class="antet">
    <div class="container antet-rand">
      <a class="logo" href="<?= e($baza_cale) ?>index.php">Aripi românești</a>
      <div class="antet-actiuni">
        <button id="buton-tema" class="buton-tema" type="button" aria-pressed="false">Temă întunecată</button>
        <button class="buton-meniu" type="button" aria-expanded="false" aria-controls="meniu">Meniu</button>
      </div>
      <nav id="meniu" class="meniu" aria-label="Meniul principal">
        <ul>
<?php foreach ($meniu as $cheie => $item): ?>
          <li><a href="<?= e($item[0]) ?>"<?= $cheie === $pagina_curenta ? ' aria-current="page"' : '' ?>><?= e($item[1]) ?></a></li>
<?php endforeach; ?>
        </ul>
        <form class="cautare-antet" action="<?= e($baza_cale) ?>cautare.php" method="get" role="search">
          <label class="ascuns" for="q-antet">Caută în expoziție</label>
          <input id="q-antet" name="q" type="search" placeholder="Caută…" value="<?= e(parametru_get('q')) ?>">
          <button class="ascuns" type="submit">Caută</button>
        </form>
      </nav>
    </div>
  </header>
