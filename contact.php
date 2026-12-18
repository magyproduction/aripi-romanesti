<?php
// Contact și cartea de oaspeți: formular cu protecție CSRF, validare server, PRG și mesaje recente.
require __DIR__ . '/includes/functii.php';

$campuri = ['nume' => 100, 'email' => 190, 'subiect' => 150, 'mesaj' => 5000];
$date = array_fill_keys(array_keys($campuri), '');
$erori = [];
$eroare_generala = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verifica(parametru_post('csrf_token'))) {
        http_response_code(403);
        $eroare_generala = 'Sesiunea formularului a expirat sau tokenul CSRF nu este valid. Reîncărcați pagina și încercați din nou.';
    } else {
        foreach ($campuri as $camp => $max) {
            $date[$camp] = parametru_post($camp);
            if (mb_strlen($date[$camp]) > $max) {
                $erori[$camp] = "Textul poate avea cel mult $max de caractere.";
            }
        }
        if ($date['nume'] === '') {
            $erori['nume'] = 'Completați numele.';
        }
        if (!filter_var($date['email'], FILTER_VALIDATE_EMAIL)) {
            $erori['email'] = 'Completați o adresă de email validă.';
        }
        if ($date['mesaj'] === '') {
            $erori['mesaj'] = 'Completați mesajul.';
        }
        if (!$erori) {
            $st = db()->prepare('INSERT INTO mesaje (nume, email, subiect, mesaj) VALUES (?, ?, ?, ?)');
            $st->execute([$date['nume'], $date['email'], $date['subiect'] !== '' ? $date['subiect'] : null, $date['mesaj']]);
            header('Location: contact.php?trimis=1', true, 303);
            exit;
        }
    }
}

$mesaje_recente = db()->query(
    'SELECT nume, subiect, mesaj, DATE_FORMAT(trimis_la, "%d.%m.%Y") AS data_ro
       FROM mesaje
      ORDER BY trimis_la DESC, id_mesaj DESC
      LIMIT 6'
)->fetchAll();

function camp(string $nume, string $eticheta, array $date, array $erori, string $tip = 'text', bool $obligatoriu = true): string
{
    $id = 'c-' . $nume;
    $atribute = ' id="' . $id . '" name="' . $nume . '"' . ($obligatoriu ? ' required' : '')
        . (isset($erori[$nume]) ? ' aria-invalid="true" aria-describedby="' . $id . '-eroare"' : '');
    $control = $tip === 'textarea'
        ? '<textarea' . $atribute . '>' . e($date[$nume]) . '</textarea>'
        : '<input type="' . $tip . '"' . $atribute . ' value="' . e($date[$nume]) . '">';
    return '<div><label for="' . $id . '">' . $eticheta . '</label>' . $control
        . (isset($erori[$nume]) ? '<p class="eroare" id="' . $id . '-eroare">' . e($erori[$nume]) . '</p>' : '') . '</div>';
}

$titlu_pagina = 'Contact și cartea de oaspeți · Aripi românești';
$descriere_pagina = 'Trimite un mesaj sau lasă o impresie în cartea de oaspeți a expoziției virtuale Aripi românești.';
$canonical_cale = 'contact.php';
$pagina_curenta = 'contact';
require __DIR__ . '/includes/header.php';
?>
  <main id="continut" class="container pagina">
    <nav class="fir" aria-label="Fir de navigare">
      <ol>
        <li><a href="index.php">Acasă</a></li>
        <li aria-current="page">Contact</li>
      </ol>
    </nav>

    <h1>Contact și cartea de oaspeți</h1>
<?php if (parametru_get('trimis') === '1'): ?>
    <p class="confirmare" role="status">Mesajul a fost înregistrat. Vă mulțumim pentru vizită!</p>
<?php elseif ($eroare_generala !== ''): ?>
    <p class="stare-eroare" role="alert"><?= e($eroare_generala) ?></p>
<?php else: ?>
    <p>Aveți întrebări, observații sau o impresie despre expoziție? Adresa de email nu este afișată public.</p>
<?php endif; ?>

    <form class="formular" action="contact.php" method="post" novalidate>
      <?= csrf_camp() ?>

      <?= camp('nume', 'Nume', $date, $erori) ?>

      <?= camp('email', 'Email (rămâne privat)', $date, $erori, 'email') ?>

      <?= camp('subiect', 'Subiect (opțional)', $date, $erori, 'text', false) ?>

      <?= camp('mesaj', 'Mesaj', $date, $erori, 'textarea') ?>

      <div><button class="buton" type="submit">Trimite mesajul</button></div>
    </form>

    <section aria-labelledby="t-oaspeti">
      <h2 id="t-oaspeti">Mesaje recente ale vizitatorilor</h2>
<?php if (!$mesaje_recente): ?>
      <p>Nu există încă mesaje publicate.</p>
<?php else: ?>
      <ul class="mesaje-lista">
<?php foreach ($mesaje_recente as $m): ?>
        <li>
          <div class="mesaj-antet">
            <strong><?= e($m['nume']) ?></strong>
            <span><?= e($m['data_ro']) ?><?= $m['subiect'] ? ' · ' . e($m['subiect']) : '' ?></span>
          </div>
          <p><?= e($m['mesaj']) ?></p>
        </li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
