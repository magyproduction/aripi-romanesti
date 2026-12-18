<?php
// Acțiuni pe mesajele din formularul de contact: marcare citit/nou și ștergere (POST + CSRF).
require __DIR__ . '/../includes/functii.php';

cere_autentificare();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php', true, 303);
    exit;
}

if (!csrf_verifica(parametru_post('csrf_token'))) {
    header('Location: index.php?mesaj=csrf', true, 303);
    exit;
}

$id = (int) parametru_post('id_mesaj');
$actiune = parametru_post('actiune');

if ($id > 0 && $actiune === 'citit') {
    $st = db()->prepare('UPDATE mesaje SET citit = 1 - citit WHERE id_mesaj = ?');
    $st->execute([$id]);
    header('Location: index.php?mesaj=mesaj_citit', true, 303);
    exit;
}

if ($id > 0 && $actiune === 'sterge') {
    $st = db()->prepare('DELETE FROM mesaje WHERE id_mesaj = ?');
    $st->execute([$id]);
    header('Location: index.php?mesaj=mesaj_sters', true, 303);
    exit;
}

header('Location: index.php', true, 303);
exit;
