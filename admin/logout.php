<?php
// Deconectare securizată (exclusiv POST + token CSRF).
require __DIR__ . '/../includes/functii.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verifica(parametru_post('csrf_token'))) {
    header('Location: index.php', true, 303);
    exit;
}

deconecteaza_utilizator();
header('Location: login.php?deconectat=1', true, 303);
exit;
