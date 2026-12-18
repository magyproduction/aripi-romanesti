<?php
// Autentificare în zona de administrare: verificare parolă cu password_verify și protecție CSRF.
require __DIR__ . '/../includes/functii.php';

if (utilizator_curent() !== null) {
    header('Location: index.php', true, 303);
    exit;
}

$email = '';
$eroare = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verifica(parametru_post('csrf_token'))) {
        http_response_code(403);
        $eroare = 'Token CSRF invalid sau sesiune expirată. Încercați din nou.';
    } else {
        $email = parametru_post('email');
        $parola = $_POST['parola'] ?? '';
        if (!is_string($parola)) {
            $parola = '';
        }

        if ($email === '' || $parola === '') {
            $eroare = 'Date de autentificare incorecte.';
        } else {
            $st = db()->prepare('SELECT id_utilizator, email, parola_hash, nume, rol FROM utilizatori WHERE email = ?');
            $st->execute([$email]);
            $u = $st->fetch();
            if ($u && password_verify($parola, $u['parola_hash'])) {
                conecteaza_utilizator($u);
                header('Location: index.php', true, 303);
                exit;
            }
            $eroare = 'Date de autentificare incorecte.';
        }
    }
}

$baza_cale = '../';
$titlu_pagina = 'Autentificare administrare · Aripi românești';
$descriere_pagina = 'Pagină de autentificare pentru zona de administrare a expoziției virtuale Aripi românești.';
$canonical_cale = 'admin/login.php';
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

    <h1>Autentificare administrare</h1>
<?php if (parametru_get('deconectat') === '1'): ?>
    <p class="confirmare" role="status">V-ați deconectat în siguranță.</p>
<?php endif; ?>
<?php if ($eroare !== ''): ?>
    <p class="stare-eroare" role="alert"><?= e($eroare) ?></p>
<?php else: ?>
    <p>Introduceți datele contului de administrator pentru a gestiona exponatele și mesajele.</p>
<?php endif; ?>

    <form class="formular" action="login.php" method="post" novalidate>
      <?= csrf_camp() ?>

      <div>
        <label for="l-email">Email</label>
        <input id="l-email" name="email" type="email" value="<?= e($email) ?>" autocomplete="username" required>
      </div>
      <div>
        <label for="l-parola">Parolă</label>
        <input id="l-parola" name="parola" type="password" autocomplete="current-password" required>
      </div>
      <div>
        <button class="buton" type="submit">Autentificare</button>
      </div>
    </form>
  </main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
