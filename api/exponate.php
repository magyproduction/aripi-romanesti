<?php
// Endpoint JSON pentru filtrarea și căutarea exponatelor fără reîncărcarea paginii.
require __DIR__ . '/../includes/functii.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = db();
$slug = parametru_get('sectiune');
$tip = parametru_get('tip');
$q = parametru_get('q');
$sortare = parametru_get('sortare') === 'desc' ? 'desc' : 'asc';

$tipuri_valide = ['aeronava', 'document', 'misiune'];
if ($tip !== '' && !in_array($tip, $tipuri_valide, true)) {
    $tip = '';
}

$conditii = [];
$parametri = [];

if ($slug !== '') {
    $conditii[] = 'c.slug = ?';
    $parametri[] = $slug;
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

$sql = 'SELECT e.titlu, e.slug, e.an, e.datare, e.tip, e.rezumat, e.imagine_principala, c.nume AS sectiune, c.slug AS sectiune_slug
          FROM exponate e
          JOIN categorii c ON c.id_categorie = e.id_categorie'
     . ($conditii ? ' WHERE ' . implode(' AND ', $conditii) : '')
     . ' ORDER BY e.an ' . ($sortare === 'desc' ? 'DESC' : 'ASC') . ', e.id_exponat';

$st = $pdo->prepare($sql);
$st->execute($parametri);
$randuri = $st->fetchAll();

$exponate = [];
foreach ($randuri as $r) {
    $exponate[] = [
        'titlu'              => $r['titlu'],
        'slug'               => $r['slug'],
        'an'                 => (int) $r['an'],
        'datare'             => $r['datare'],
        'tip'                => $r['tip'],
        'tip_text'           => tip_text($r['tip']),
        'rezumat'            => $r['rezumat'],
        'imagine_principala' => $r['imagine_principala'],
        'sectiune'           => $r['sectiune'],
        'sectiune_slug'      => $r['sectiune_slug'],
    ];
}

echo json_encode(
    [
        'total'    => count($exponate),
        'exponate' => $exponate,
    ],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);
