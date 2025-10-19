<?php
// index.php - Punto de entrada único del sistema

// 🔹 Forzar misma sesión en todo el dominio local
ini_set('session.cookie_path', '/');

// 🔹 Iniciar sesión (solo una vez)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔹 Incluir el router principal
require_once __DIR__ . '/routers/web.php';
?>
