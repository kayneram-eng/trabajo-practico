<?php
// Evita iniciar la sesión más de una vez
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificación simple de autenticación
if (!isset($_SESSION['usuario'])) {
    header('Location: ../index.php?page=login');
    exit;
}
