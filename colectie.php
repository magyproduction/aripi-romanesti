<?php
// Colecția: exponatele din baza de date, cu filtrare multi-criteriu (server + fetch API) și sortare.
require __DIR__ . '/includes/functii.php';

$pdo = db();
$categorii = $pdo->query('SELECT id_categorie, nume, slug FROM categorii ORDER BY ordine')->fetchAll();

$slug = parametru_get('sectiune');
$tip = parametru_get('tip');
$q = parametru_get('q');
$sortare = parametru_get('sortare') === 'desc' ? 'desc' : 'asc';

$tipuri_valide = ['aeronava' => 'Aeronave', 'document' => 'Documente', 'misiune' => 'Misiuni'];
if ($tip !== '' && !isset($tipuri_valide[$tip])) {
    $tip = '';
}

$categorie = null;
foreach ($categorii as $c) {
    if ($c['slug'] === $slug) {
        $categorie = $c;
    }
}
if ($slug !== '' && $categorie === null) {
    pagina_negasita('Secțiunea cerută nu există.');
}

$conditii = [];
$parametri = [];
if ($categorie) {
    $conditii[] = 'e.id_categorie = ?';
    $parametri[] = $categorie['id_categorie'];
}
if ($tip !== '') {
    $conditii[] = 'e.tip = ?';
    $parametri[] = $tip;
}
if ($q !== '') {
    $conditii[] = "(e.titlu LIKE ? ESCAPE '!' OR e.rezumat LIKE ? ESCAPE '!' OR CAST(e.an AS CHAR) = ?)";
    $model = '%' . addcslashes($q, '%_!') . '%';
    $parametri[] = $model;
    $parametri[] = $model;
    $parametri[] = $q;
}

$sql = 'SELECT e.titlu, e.slug, e.datare, e.tip, e.imagine_principala FROM exponate e'
     . ($conditii ? ' WHERE ' . implode(' AND ', $conditii) : '')
     . ' ORDER BY e.an ' . ($sortare === 'desc' ? 'DESC' : 'ASC') . ', e.id_exponat';
$st = $pdo->prepare($sql);
$st->execute($parametri);
$exponate = $st->fetchAll();

function url_filtru(string $slug, string $tip, string $q, string $sortare): string
{
    $param = array_filter([
        'sectiune' => $slug,
        'tip'      => $tip,
        'q'        => $q,
        'sortare'  => $sortare === 'desc' ? 'desc' : '',
    ]);
    return 'colectie.php' . ($param ? '?' . http_build_query($param) : '');
}

$titlu_pagina = ($categorie ? $categorie['nume'] . ' · ' : '') . 'Colecția · Aripi românești';
$descriere_pagina = $categorie
    ? 'Exponatele din secțiunea ' . $categorie['nume'] . ' ale expoziției virtuale Aripi românești, cu filtrare după tip, text și an.'
    : 'Explorează toate cele 12 exponate ale expoziției Aripi românești, cu filtrare după secțiune, tip de exponat, căutare și sortare cronologică.';
$canonical_cale = $categorie ? 'colectie.php?sectiune=' . rawurlencode($categorie['slug']) : 'colectie.php';
$pagina_curenta = 'colectie';
$scripturi_extra = ['js/colectie.js'];

require __DIR__ . '/includes/header.php';
?>
  <main id="continut" class="container pagina">
    <nav class="fir" aria-label="Fir de navigare">
      <ol>
        <li><a href="index.php">Acasă</a></li>
<?php if ($categorie): ?>
        <li><a href="colectie.php">Colecție</a></li>
        <li aria-current="page"><?= e($categorie['nume']) ?></li>
<?php else: ?>
        <li aria-current="page">Colecție</li>
<?php endif; ?>
      </ol>
    </nav>

    <h1>Colecția</h1>
    <p>Exponatele expoziției, cu filtrare după secțiune, tip, titlu sau an și sortare cronologică.</p>

    <div class="instrumente">
      <nav class="filtre" aria-label="Filtru pe secțiuni">
        <ul>
          <li><a href="<?= e(url_filtru('', $tip, $q, $sortare)) ?>" data-sectiune=""<?= $categorie ? '' : ' aria-current="page"' ?>>Toate</a></li>
<?php foreach ($categorii as $c): ?>
          <li><a href="<?= e(url_filtru($c['slug'], $tip, $q, $sortare)) ?>" data-sectiune="<?= e($c['slug']) ?>"<?= $categorie && $categorie['slug'] === $c['slug'] ? ' aria-current="page"' : '' ?>><?= e($c['nume']) ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>

      <form id="form-filtre" class="filtre-form" action="colectie.php" method="get">
        <input type="hidden" name="sectiune" value="<?= e($categorie ? $categorie['slug'] : '') ?>">

        <div class="camp-grup">
          <label for="f-tip">Tip exponat</label>
          <select id="f-tip" name="tip">
            <option value="">Toate tipurile</option>
<?php foreach ($tipuri_valide as $cod => $eticheta): ?>
            <option value="<?= e($cod) ?>"<?= $tip === $cod ? ' selected' : '' ?>><?= e($eticheta) ?></option>
<?php endforeach; ?>
          </select>
        </div>

        <div class="camp-grup">
          <label for="f-q">Cuvânt-cheie sau an</label>
          <input id="f-q" name="q" type="search" value="<?= e($q) ?>" placeholder="ex. IAR, 1910, rachetă">
        </div>

        <div class="camp-grup">
          <label for="f-sortare">Sortare</label>
          <select id="f-sortare" name="sortare">
            <option value="asc"<?= $sortare === 'asc' ? ' selected' : '' ?>>după an, crescător</option>
            <option value="desc"<?= $sortare === 'desc' ? ' selected' : '' ?>>după an, descrescător</option>
          </select>
        </div>

        <button class="buton-secundar" type="submit">Aplică filtrele</button>
      </form>
    </div>

    <p id="numar-exponate" class="numar"><?= count($exponate) === 1 ? '1 exponat' : count($exponate) . ' exponate' ?></p>
    <div id="stare-filtrare" role="status" aria-live="polite" hidden></div>

    <div id="grila-exponate" class="grila">
<?php if (!$exponate): ?>
      <p>Nu există exponate care să corespundă criteriilor selectate.</p>
<?php else: ?>
<?php foreach ($exponate as $x): ?>
      <?= card_exponat($x, 2) ?>

<?php endforeach; ?>
<?php endif; ?>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
