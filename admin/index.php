<?php
// Panou de administrare protejat: gestionare exponate (CRUD) și mesaje de contact.
require __DIR__ . '/../includes/functii.php';

$utilizator = cere_autentificare();
$pdo = db();

$exponate = $pdo->query(
    'SELECT e.id_exponat, e.titlu, e.slug, e.an, e.datare, e.tip, e.recomandat, c.nume AS sectiune
       FROM exponate e
       JOIN categorii c ON c.id_categorie = e.id_categorie
      ORDER BY e.an, e.id_exponat'
)->fetchAll();

$mesaje = $pdo->query(
    'SELECT id_mesaj, nume, email, subiect, mesaj, citit, DATE_FORMAT(trimis_la, "%d.%m.%Y %H:%i") AS data_ro
       FROM mesaje
      ORDER BY trimis_la DESC, id_mesaj DESC'
)->fetchAll();

$notificari = [
    'adaugat' => 'Exponatul a fost adăugat în baza de date.',
    'actualizat' => 'Modificările exponatului au fost salvate.',
    'sters' => 'Exponatul a fost șters din baza de date.',
    'mesaj_citit' => 'Starea mesajului a fost actualizată.',
    'mesaj_sters' => 'Mesajul a fost șters.',
    'csrf' => 'Acțiunea a fost respinsă: token CSRF invalid.',
];
$cod_mesaj = parametru_get('mesaj');
$notificare = $notificari[$cod_mesaj] ?? '';

$baza_cale = '../';
$titlu_pagina = 'Panou de administrare · Aripi românești';
$descriere_pagina = 'Administrarea exponatelor și a mesajelor primite prin formularul de contact al expoziției Aripi românești.';
$canonical_cale = 'admin/index.php';
$pagina_curenta = 'admin';
require __DIR__ . '/../includes/header.php';
?>
  <main id="continut" class="container pagina">
    <nav class="fir" aria-label="Fir de navigare">
      <ol>
        <li><a href="../index.php">Acasă</a></li>
        <li aria-current="page">Administrare</li>
      </ol>
    </nav>

    <div class="admin-bara">
      <div>
        <h1>Panou de administrare</h1>
        <p class="numar">Autentificat ca <strong><?= e($utilizator['nume']) ?></strong> (<?= e($utilizator['email']) ?>)</p>
      </div>
      <div class="actiuni-rand">
        <a class="buton" href="exponat_form.php">+ Adaugă exponat</a>
        <form action="logout.php" method="post">
          <?= csrf_camp() ?>
          <button class="buton-secundar" type="submit">Deconectare</button>
        </form>
      </div>
    </div>

<?php if ($notificare !== ''): ?>
    <p class="<?= $cod_mesaj === 'csrf' ? 'stare-eroare' : 'confirmare' ?>" role="status"><?= e($notificare) ?></p>
<?php endif; ?>

    <section aria-labelledby="t-admin-exponate">
      <h2 id="t-admin-exponate">Exponate (<?= count($exponate) ?>)</h2>
      <div class="tabel-wrap">
        <table class="tabel-admin">
          <thead>
            <tr>
              <th>Titlu</th>
              <th>An / Datare</th>
              <th>Secțiune</th>
              <th>Tip</th>
              <th>Acțiuni</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($exponate as $x): ?>
            <tr>
              <td>
                <strong><?= e($x['titlu']) ?></strong>
<?php if ((int) $x['recomandat'] === 1): ?>
                <span class="ecuson ecuson-nou">recomandat</span>
<?php endif; ?>
              </td>
              <td><?= e($x['datare']) ?></td>
              <td><?= e($x['sectiune']) ?></td>
              <td><?= e(tip_text($x['tip'])) ?></td>
              <td>
                <div class="actiuni-rand">
                  <a class="buton-secundar" href="../<?= e(url_exponat($x['slug'])) ?>">Vezi</a>
                  <a class="buton-secundar" href="exponat_form.php?id=<?= (int) $x['id_exponat'] ?>">Editează</a>
                  <form action="exponat_sterge.php" method="post">
                    <?= csrf_camp() ?>
                    <input type="hidden" name="id_exponat" value="<?= (int) $x['id_exponat'] ?>">
                    <button class="buton-secundar" type="submit">Șterge</button>
                  </form>
                </div>
              </td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section aria-labelledby="t-admin-mesaje">
      <h2 id="t-admin-mesaje">Mesaje din formularul de contact (<?= count($mesaje) ?>)</h2>
<?php if (!$mesaje): ?>
      <p>Nu există mesaje înregistrate.</p>
<?php else: ?>
      <div class="tabel-wrap">
        <table class="tabel-admin">
          <thead>
            <tr>
              <th>Data</th>
              <th>Expeditor</th>
              <th>Subiect și mesaj</th>
              <th>Stare</th>
              <th>Acțiuni</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($mesaje as $m): ?>
            <tr>
              <td><?= e($m['data_ro']) ?></td>
              <td>
                <strong><?= e($m['nume']) ?></strong><br>
                <span><?= e($m['email']) ?></span>
              </td>
              <td>
<?php if ($m['subiect']): ?>
                <strong><?= e($m['subiect']) ?></strong><br>
<?php endif; ?>
                <?= e($m['mesaj']) ?>
              </td>
              <td>
                <span class="ecuson<?= (int) $m['citit'] === 0 ? ' ecuson-nou' : '' ?>"><?= (int) $m['citit'] === 1 ? 'citit' : 'nou' ?></span>
              </td>
              <td>
                <div class="actiuni-rand">
                  <form action="mesaj_actiune.php" method="post">
                    <?= csrf_camp() ?>
                    <input type="hidden" name="id_mesaj" value="<?= (int) $m['id_mesaj'] ?>">
                    <input type="hidden" name="actiune" value="citit">
                    <button class="buton-secundar" type="submit"><?= (int) $m['citit'] === 1 ? 'Marchează nou' : 'Marchează citit' ?></button>
                  </form>
                  <form action="mesaj_actiune.php" method="post">
                    <?= csrf_camp() ?>
                    <input type="hidden" name="id_mesaj" value="<?= (int) $m['id_mesaj'] ?>">
                    <input type="hidden" name="actiune" value="sterge">
                    <button class="buton-secundar" type="submit">Șterge</button>
                  </form>
                </div>
              </td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
<?php endif; ?>
    </section>
  </main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
