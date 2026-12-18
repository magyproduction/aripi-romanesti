<?php
// Ștergere exponat din zona de administrare (exclusiv POST + CSRF).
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

$id = (int) parametru_post('id_exponat');
if ($id > 0) {
    $st = db()->prepare('DELETE FROM exponate WHERE id_exponat = ?');
    $st->execute([$id]);
}

header('Location: index.php?mesaj=sters', true, 303);
exit;
