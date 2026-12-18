<?php
// Formular protejat de adăugare și editare a unui exponat (CRUD + CSRF + validare server).
require __DIR__ . '/../includes/functii.php';

$utilizator = cere_autentificare();
$pdo = db();

$categorii = $pdo->query('SELECT id_categorie, nume FROM categorii ORDER BY ordine')->fetchAll();
$categorii_valide = array_column($categorii, 'nume', 'id_categorie');
$tipuri_valide = ['aeronava' => 'Aeronavă', 'document' => 'Document', 'misiune' => 'Misiune'];

$id_edit = (int) ($_REQUEST['id'] ?? 0);
$mod_editare = $id_edit > 0;

$date = [
    'titlu'              => '',
    'slug'               => '',
    'id_categorie'       => (string) ($categorii[0]['id_categorie'] ?? ''),
    'an'                 => '',
    'datare'             => '',
    'tip'                => 'aeronava',
    'rezumat'            => '',
    'descriere'          => '',
    'imagine_principala' => 'img/exponate/iar-80.svg',
    'recomandat'         => '0',
];

if ($mod_editare && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $st = $pdo->prepare('SELECT * FROM exponate WHERE id_exponat = ?');
    $st->execute([$id_edit]);
    $existent = $st->fetch();
    if (!$existent) {
        header('Location: index.php', true, 303);
        exit;
    }
    foreach ($date as $k => $v) {
        $date[$k] = (string) ($existent[$k] ?? '');
    }
}

$erori = [];
$eroare_generala = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verifica(parametru_post('csrf_token'))) {
        http_response_code(403);
        $eroare_generala = 'Token CSRF invalid sau sesiune expirată. Reîncărcați pagina.';
    } else {
        $date['titlu'] = parametru_post('titlu');
        $date['slug'] = strtolower(parametru_post('slug'));
        $date['id_categorie'] = parametru_post('id_categorie');
        $date['an'] = parametru_post('an');
        $date['datare'] = parametru_post('datare');
        $date['tip'] = parametru_post('tip');
        $date['rezumat'] = parametru_post('rezumat');
        $date['descriere'] = parametru_post('descriere');
        $date['imagine_principala'] = parametru_post('imagine_principala');
        $date['recomandat'] = isset($_POST['recomandat']) ? '1' : '0';

        if ($date['titlu'] === '' || mb_strlen($date['titlu']) > 150) {
            $erori['titlu'] = 'Titlul este obligatoriu (maxim 150 de caractere).';
        }
        if ($date['slug'] === '' && $date['titlu'] !== '') {
            $trans = strtr(mb_strtolower($date['titlu']), [
                'ă' => 'a', 'â' => 'a', 'î' => 'i', 'ș' => 's', 'ş' => 's', 'ț' => 't', 'ţ' => 't',
            ]);
            $date['slug'] = trim((string) preg_replace('/[^a-z0-9]+/', '-', $trans), '-');
        }
        if ($date['slug'] === '' || !preg_match('/^[a-z0-9-]+$/', $date['slug']) || mb_strlen($date['slug']) > 150) {
            $erori['slug'] = 'Slug-ul trebuie să conțină doar litere mici, cifre și cratime.';
        } else {
            $stSlug = $pdo->prepare('SELECT id_exponat FROM exponate WHERE slug = ? AND id_exponat <> ?');
            $stSlug->execute([$date['slug'], $id_edit]);
            if ($stSlug->fetch()) {
                $erori['slug'] = 'Există deja un exponat cu acest slug.';
            }
        }
        if (!isset($categorii_valide[(int) $date['id_categorie']])) {
            $erori['id_categorie'] = 'Selectați o secțiune validă.';
        }
        $an_int = filter_var($date['an'], FILTER_VALIDATE_INT);
        if ($an_int === false || $an_int < 1400 || $an_int > 2100) {
            $erori['an'] = 'Introduceți un an valid (între 1400 și 2100).';
        }
        if ($date['datare'] === '' || mb_strlen($date['datare']) > 40) {
            $erori['datare'] = 'Datarea este obligatorie (maxim 40 de caractere).';
        }
        if (!isset($tipuri_valide[$date['tip']])) {
            $erori['tip'] = 'Selectați un tip valid.';
        }
        if (mb_strlen($date['rezumat']) > 300) {
            $erori['rezumat'] = 'Rezumatul poate avea cel mult 300 de caractere.';
        }
        if ($date['imagine_principala'] === '' || !preg_match('#^img/[a-zA-Z0-9._/-]+$#', $date['imagine_principala'])) {
            $erori['imagine_principala'] = 'Folosiți o cale locală validă din folderul img/ (ex. img/exponate/iar-80.svg).';
        }

        if (!$erori) {
            if ($mod_editare) {
                $st = $pdo->prepare(
                    'UPDATE exponate
                        SET id_categorie = ?, titlu = ?, slug = ?, an = ?, datare = ?, tip = ?,
                            rezumat = ?, descriere = ?, imagine_principala = ?, recomandat = ?
                      WHERE id_exponat = ?'
                );
                $st->execute([
                    (int) $date['id_categorie'],
                    $date['titlu'],
                    $date['slug'],
                    (int) $an_int,
                    $date['datare'],
                    $date['tip'],
                    $date['rezumat'] !== '' ? $date['rezumat'] : null,
                    $date['descriere'] !== '' ? $date['descriere'] : null,
                    $date['imagine_principala'],
                    (int) $date['recomandat'],
                    $id_edit,
                ]);
                header('Location: index.php?mesaj=actualizat', true, 303);
                exit;
            } else {
                $st = $pdo->prepare(
                    'INSERT INTO exponate
                        (id_categorie, titlu, slug, an, datare, tip, rezumat, descriere, imagine_principala, recomandat)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $st->execute([
                    (int) $date['id_categorie'],
                    $date['titlu'],
                    $date['slug'],
                    (int) $an_int,
                    $date['datare'],
                    $date['tip'],
                    $date['rezumat'] !== '' ? $date['rezumat'] : null,
                    $date['descriere'] !== '' ? $date['descriere'] : null,
                    $date['imagine_principala'],
                    (int) $date['recomandat'],
                ]);
                $id_nou = (int) $pdo->lastInsertId();
                $stImg = $pdo->prepare('INSERT INTO imagini (id_exponat, fisier, text_alternativ, credit, ordine) VALUES (?, ?, ?, ?, 1)');
                $stImg->execute([$id_nou, $date['imagine_principala'], $date['titlu'] . ' (' . $date['datare'] . ')', 'Planșă expoziție · CC BY 4.0']);
                header('Location: index.php?mesaj=adaugat', true, 303);
                exit;
            }
        }
    }
}

$baza_cale = '../';
$titlu_pagina = ($mod_editare ? 'Editare exponat' : 'Adăugare exponat') . ' · Aripi românești';
$descriere_pagina = 'Formular de administrare pentru adăugarea sau modificarea exponatelor din expoziția Aripi românești.';
$canonical_cale = 'admin/exponat_form.php';
$pagina_curenta = 'admin';
require __DIR__ . '/../includes/header.php';
?>
  <main id="continut" class="container pagina">
    <nav class="fir" aria-label="Fir de navigare">
      <ol>
        <li><a href="../index.php">Acasă</a></li>
        <li><a href="index.php">Administrare</a></li>
        <li aria-current="page"><?= $mod_editare ? 'Editare exponat' : 'Adăugare exponat' ?></li>
      </ol>
    </nav>

    <h1><?= $mod_editare ? 'Editare exponat' : 'Adăugare exponat' ?></h1>
<?php if ($eroare_generala !== ''): ?>
    <p class="stare-eroare" role="alert"><?= e($eroare_generala) ?></p>
<?php endif; ?>

    <form class="formular" action="exponat_form.php<?= $mod_editare ? '?id=' . $id_edit : '' ?>" method="post" novalidate>
      <?= csrf_camp() ?>
<?php if ($mod_editare): ?>
      <input type="hidden" name="id" value="<?= $id_edit ?>">
<?php endif; ?>

      <div>
        <label for="e-titlu">Titlu</label>
        <input id="e-titlu" name="titlu" type="text" value="<?= e($date['titlu']) ?>" required>
<?php if (isset($erori['titlu'])): ?><p class="eroare"><?= e($erori['titlu']) ?></p><?php endif; ?>
      </div>

      <div>
        <label for="e-slug">Slug URL (lăsat gol se generează din titlu)</label>
        <input id="e-slug" name="slug" type="text" value="<?= e($date['slug']) ?>">
<?php if (isset($erori['slug'])): ?><p class="eroare"><?= e($erori['slug']) ?></p><?php endif; ?>
      </div>

      <div>
        <label for="e-cat">Secțiune</label>
        <select id="e-cat" name="id_categorie">
<?php foreach ($categorii as $c): ?>
          <option value="<?= (int) $c['id_categorie'] ?>"<?= (string) $c['id_categorie'] === $date['id_categorie'] ? ' selected' : '' ?>><?= e($c['nume']) ?></option>
<?php endforeach; ?>
        </select>
<?php if (isset($erori['id_categorie'])): ?><p class="eroare"><?= e($erori['id_categorie']) ?></p><?php endif; ?>
      </div>

      <div>
        <label for="e-an">An (numeric, pentru ordonare cronologică)</label>
        <input id="e-an" name="an" type="number" min="1400" max="2100" value="<?= e($date['an']) ?>" required>
<?php if (isset($erori['an'])): ?><p class="eroare"><?= e($erori['an']) ?></p><?php endif; ?>
      </div>

      <div>
        <label for="e-datare">Datare afișată (ex. 1939 sau 1529–1555)</label>
        <input id="e-datare" name="datare" type="text" value="<?= e($date['datare']) ?>" required>
<?php if (isset($erori['datare'])): ?><p class="eroare"><?= e($erori['datare']) ?></p><?php endif; ?>
      </div>

      <div>
        <label for="e-tip">Tip exponat</label>
        <select id="e-tip" name="tip">
<?php foreach ($tipuri_valide as $cod => $eticheta): ?>
          <option value="<?= e($cod) ?>"<?= $date['tip'] === $cod ? ' selected' : '' ?>><?= e($eticheta) ?></option>
<?php endforeach; ?>
        </select>
<?php if (isset($erori['tip'])): ?><p class="eroare"><?= e($erori['tip']) ?></p><?php endif; ?>
      </div>

      <div>
        <label for="e-img">Imagine principală (cale locală)</label>
        <input id="e-img" name="imagine_principala" type="text" value="<?= e($date['imagine_principala']) ?>" required>
<?php if (isset($erori['imagine_principala'])): ?><p class="eroare"><?= e($erori['imagine_principala']) ?></p><?php endif; ?>
      </div>

      <div>
        <label for="e-rezumat">Rezumat (afișat în cronologie și SEO)</label>
        <input id="e-rezumat" name="rezumat" type="text" value="<?= e($date['rezumat']) ?>">
<?php if (isset($erori['rezumat'])): ?><p class="eroare"><?= e($erori['rezumat']) ?></p><?php endif; ?>
      </div>

      <div>
        <label for="e-descriere">Descriere detaliată (paragrafe separate prin linie goală)</label>
        <textarea id="e-descriere" name="descriere"><?= e($date['descriere']) ?></textarea>
      </div>

      <div class="formular-bifa">
        <input id="e-recomandat" name="recomandat" type="checkbox" value="1"<?= $date['recomandat'] === '1' ? ' checked' : '' ?>>
        <label for="e-recomandat">Exponat recomandat pe pagina principală</label>
      </div>

      <div class="actiuni-rand">
        <button class="buton" type="submit"><?= $mod_editare ? 'Salvează modificările' : 'Adaugă exponatul' ?></button>
        <a class="buton-secundar" href="index.php">Renunță</a>
      </div>
    </form>
  </main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
