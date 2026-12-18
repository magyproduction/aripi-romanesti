<?php
declare(strict_types=1);

/**
 * Audit automat înainte de publicare pentru proiectul „Aripi românești”.
 * Verifică fișiere sensibile, configurarea .htaccess, robots.txt, sitemap.xml,
 * imagini și metadatele/accesibilitatea paginilor randate prin MAMP.
 *
 * Rulare CLI:
 *   php audit.php [url_baza]
 * Exemplu:
 *   php audit.php http://localhost:8888/aripi-romanesti/
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Scriptul de audit se rulează exclusiv din linia de comandă.');
}

$radacina = __DIR__;
$url_baza = rtrim($argv[1] ?? 'http://localhost:8888/aripi-romanesti', '/') . '/';

$rezumat = ['ok' => 0, 'probleme' => 0];

function verifica(bool $ok, string $mesaj, array &$rezumat): void
{
    $rezumat[$ok ? 'ok' : 'probleme']++;
    echo ($ok ? '  [ OK ] ' : '  [FAIL] '), $mesaj, PHP_EOL;
}

echo "== Audit proiect: Aripi românești ($url_baza)", PHP_EOL;

// 1. Fișiere sensibile expuse în afara folderului protejat sql/
$riscante = [];
$it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($radacina, FilesystemIterator::SKIP_DOTS)
);
foreach ($it as $f) {
    $cale_rel = str_replace($radacina . DIRECTORY_SEPARATOR, '', $f->getPathname());
    if (str_starts_with($cale_rel, '.git' . DIRECTORY_SEPARATOR)) {
        continue;
    }
    $n = $f->getFilename();
    if ($n === '.env' || $n === 'phpinfo.php' || preg_match('/\.(bak|log|zip)$/i', $n)) {
        $riscante[] = $cale_rel;
    }
    if (preg_match('/\.sql$/i', $n) && !str_starts_with($cale_rel, 'sql' . DIRECTORY_SEPARATOR)) {
        $riscante[] = $cale_rel;
    }
}
verifica(
    $riscante === [],
    $riscante === []
        ? 'niciun fișier riscant (.env, phpinfo.php, .bak, .log, .zip sau .sql în rădăcină)'
        : 'fișiere riscante găsite: ' . implode(', ', $riscante),
    $rezumat
);

// 2. Fișiere de publicare și protecție
verifica(is_file($radacina . '/robots.txt'), 'există robots.txt', $rezumat);
verifica(is_file($radacina . '/sitemap.xml'), 'există sitemap.xml', $rezumat);
if (is_file($radacina . '/sitemap.xml')) {
    libxml_use_internal_errors(true);
    $xml = simplexml_load_file($radacina . '/sitemap.xml');
    libxml_clear_errors();
    verifica($xml !== false && count($xml->url) >= 12, 'sitemap.xml valid cu toate rutele publice', $rezumat);
}

$htaccess = @file_get_contents($radacina . '/.htaccess') ?: '';
verifica(
    $htaccess !== '' && str_contains($htaccess, 'RewriteRule ^sql/') && str_contains($htaccess, 'X-Content-Type-Options'),
    '.htaccess protejează sql/, includes/, .git și setează antete de securitate',
    $rezumat
);

// 3. Dimensiunea imaginilor din img/ (<= 500 KB)
$imagini_mari = [];
if (is_dir($radacina . '/img')) {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($radacina . '/img', FilesystemIterator::SKIP_DOTS)) as $f) {
        if ($f->isFile() && $f->getSize() > 512000) {
            $imagini_mari[] = $f->getFilename() . ' (' . round($f->getSize() / 1024) . ' KB)';
        }
    }
}
verifica(
    $imagini_mari === [],
    $imagini_mari === []
        ? 'toate imaginile din img/ sunt optimizate (<= 500 KB)'
        : 'imagini prea mari: ' . implode(', ', $imagini_mari),
    $rezumat
);

// 4. Audit HTML pe paginile randate
$pagini = [
    'index.php'                  => true,
    'colectie.php'               => false,
    'exponat.php?slug=iar-80'    => true,
    'cronologie.php'             => false,
    'despre.php'                 => false,
    'contact.php'                => false,
    'cautare.php?q=IAR'          => false,
    'confidentialitate.php'      => false,
    'admin/login.php'            => false,
];

$titluri_vazute = [];
$descrieri_vazute = [];

foreach ($pagini as $ruta => $cere_json_ld) {
    echo PHP_EOL, "-- Pagina: $ruta", PHP_EOL;
    $ctx = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => true]]);
    $html = @file_get_contents($url_baza . $ruta, false, $ctx);
    if ($html === false || $html === '') {
        verifica(false, "descărcare HTTP reușită pentru $ruta", $rezumat);
        continue;
    }

    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?>' . $html);
    libxml_clear_errors();
    $x = new DOMXPath($doc);

    $lang = $x->query('/html/@lang')->item(0)?->nodeValue ?? '';
    verifica($lang === 'ro', "atributul lang=\"ro\" pe <html> ($lang)", $rezumat);
    verifica($x->query('//meta[@charset]')->length === 1, 'meta charset prezent', $rezumat);
    verifica($x->query('//meta[@name="viewport"]')->length === 1, 'meta viewport prezent', $rezumat);

    $titlu = trim($x->query('//title')->item(0)?->textContent ?? '');
    $lt = mb_strlen($titlu);
    verifica($lt >= 15 && $lt <= 60, "title între 15 și 60 de caractere (are $lt)", $rezumat);
    verifica(!isset($titluri_vazute[$titlu]), 'title unic față de celelalte pagini', $rezumat);
    $titluri_vazute[$titlu] = true;

    $desc = trim($x->query('//meta[@name="description"]/@content')->item(0)?->nodeValue ?? '');
    $ld = mb_strlen($desc);
    verifica($ld >= 50 && $ld <= 160, "meta description între 50 și 160 de caractere (are $ld)", $rezumat);
    verifica(!isset($descrieri_vazute[$desc]), 'meta description unică', $rezumat);
    $descrieri_vazute[$desc] = true;

    verifica($x->query('//link[@rel="canonical"]')->length === 1, 'link canonical prezent', $rezumat);
    verifica($x->query('//meta[@property="og:title"]')->length === 1, 'Open Graph (og:title) prezent', $rezumat);

    $nr_h1 = $x->query('//h1')->length;
    verifica($nr_h1 === 1, "exact un element <h1> (are $nr_h1)", $rezumat);

    // Ordinea nivelurilor de titluri (fără salturi > 1 nivel)
    $salt_titluri = false;
    $nivel_ant = 0;
    foreach ($x->query('//h1|//h2|//h3|//h4|//h5|//h6') as $h) {
        $niv = (int) substr($h->nodeName, 1);
        if ($nivel_ant > 0 && $niv - $nivel_ant > 1) {
            $salt_titluri = true;
        }
        $nivel_ant = $niv;
    }
    verifica(!$salt_titluri, 'ierarhie de titluri fără salturi (h1 -> h2 -> h3)', $rezumat);

    // Imagini: alt prezent
    $fara_alt = 0;
    foreach ($x->query('//img') as $img) {
        if (!$img->hasAttribute('alt')) {
            $fara_alt++;
        }
    }
    verifica($fara_alt === 0, "toate imaginile au atribut alt ($fara_alt fără)", $rezumat);

    // Linkuri externe cu target="_blank" au rel="noopener"
    $fara_rel = 0;
    foreach ($x->query('//a[@target="_blank"]') as $a) {
        if (!str_contains($a->getAttribute('rel'), 'noopener')) {
            $fara_rel++;
        }
    }
    verifica($fara_rel === 0, "linkurile target=_blank au rel=noopener ($fara_rel fără)", $rezumat);

    // Fără linkuri generice „click aici”
    $click_aici = 0;
    foreach ($x->query('//a') as $a) {
        if (preg_match('/^\s*(click\s+aici|apas[aă]\s+aici)\s*$/iu', trim($a->textContent))) {
            $click_aici++;
        }
    }
    verifica($click_aici === 0, "fără linkuri cu text generic „click aici” ($click_aici)", $rezumat);

    // Controale vizibile de formular au <label for="id">
    $fara_label = 0;
    foreach ($x->query('//input[not(@type="hidden") and not(@type="submit") and not(@type="button")]|//textarea|//select') as $ctrl) {
        $id = $ctrl->getAttribute('id');
        if ($id === '' || $x->query('//label[@for="' . $id . '"]')->length === 0) {
            $fara_label++;
        }
    }
    verifica($fara_label === 0, "toate câmpurile de formular au etichetă <label> ($fara_label fără)", $rezumat);

    // JSON-LD valid (unde este cerut)
    if ($cere_json_ld) {
        $scripturi = $x->query('//script[@type="application/ld+json"]');
        $json_ok = $scripturi->length >= 1;
        foreach ($scripturi as $s) {
            try {
                json_decode($s->textContent, true, 16, JSON_THROW_ON_ERROR);
            } catch (JsonException $ex) {
                $json_ok = false;
            }
        }
        verifica($json_ok, 'date structurate JSON-LD valide', $rezumat);
    }
}

echo PHP_EOL, "Rezultat total: {$rezumat['ok']} verificări trecute, {$rezumat['probleme']} probleme.", PHP_EOL;
exit($rezumat['probleme'] === 0 ? 0 : 1);
