<?php

if (session_status() === PHP_SESSION_NONE) {
    // Tiempo de vida de la sesión (30 días) configurable
    $dias_expiracion = 30;
    $tiempo_sesion = $dias_expiracion * 24 * 60 * 60;

    session_set_cookie_params([
        'lifetime' => $tiempo_sesion,
        'path' => '/',
        'domain' => '',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    ini_set('session.gc_maxlifetime', $tiempo_sesion);
    ini_set('session.cookie_lifetime', $tiempo_sesion);

    session_start();

    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } else if (time() - $_SESSION['created'] > 24 * 60 * 60) {
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}