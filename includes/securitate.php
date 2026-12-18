<?php
// Sesiuni sigure, protecție CSRF, autentificare și antete HTTP de securitate.

function seteaza_antete_securitate(): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }
    $debug = false;
    try {
        $debug = (bool) (config()['debug'] ?? false);
    } catch (Throwable $ex) {
        $debug = false;
    }
    if (!$debug) {
        ini_set('display_errors', '0');
    }
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; font-src 'self'; media-src 'self'; script-src 'self' 'unsafe-inline'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'");
}

function porneste_sesiune(): void
{
    if (PHP_SAPI === 'cli' || session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $este_https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $este_https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    porneste_sesiune();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_camp(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verifica(?string $token): bool
{
    porneste_sesiune();
    if (!is_string($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function utilizator_curent(): ?array
{
    porneste_sesiune();
    return isset($_SESSION['utilizator']) && is_array($_SESSION['utilizator'])
        ? $_SESSION['utilizator']
        : null;
}

function conecteaza_utilizator(array $u): void
{
    porneste_sesiune();
    session_regenerate_id(true);
    $_SESSION['utilizator'] = [
        'id'    => (int) $u['id_utilizator'],
        'email' => (string) $u['email'],
        'nume'  => (string) ($u['nume'] ?? $u['email']),
        'rol'   => (string) ($u['rol'] ?? 'editor'),
    ];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function deconecteaza_utilizator(): void
{
    porneste_sesiune();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => (bool) $p['secure'],
            'httponly' => (bool) $p['httponly'],
            'samesite' => $p['samesite'] ?: 'Lax',
        ]);
    }
    session_destroy();
}

function cere_autentificare(string $cale_login = 'login.php'): array
{
    $u = utilizator_curent();
    if ($u === null) {
        header('Location: ' . $cale_login, true, 303);
        exit;
    }
    return $u;
}
