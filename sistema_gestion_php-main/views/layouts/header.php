<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sistema_gestion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.5/css/buttons.bootstrap5.css">

    <style>
        #toast-container>.toast {
            background-image: none !important;
        }

        #toast-container .toast {
            padding: 15px !important;
        }

        .row>* {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        @media (max-width: 767px) {
            div.dt-container>div.row {
                justify-content: center !important;
                flex-wrap: wrap;
            }

            div.dt-container .dataTables_filter {
                text-align: center !important;
                width: 100%;
            }
        }
    </style>
</head>

<?php
// ================================
// 🔹 INICIO CONFIGURACIÓN GLOBAL
// ================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Cargar config.php desde raíz del proyecto
require_once $_SERVER['DOCUMENT_ROOT'] . '/sistema_gestion_php-main/config.php';

// ✅ Si no se definió $base_url, usar valor por defecto
if (!isset($base_url)) {
    $base_url = '/sistema_gestion_php-main/';
}

// ✅ Asegurar que el usuario siga logueado
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // ⚠️ Si no está logueado, redirigir al login solo si no estamos ya ahí
    $currentPage = basename($_SERVER['PHP_SELF']);
    if ($currentPage !== 'index.php') {
        header("Location: {$base_url}index.php?page=login");
        exit;
    }
}

// ✅ Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ✅ Determinar usuario actual
$isLoggedIn = isset($_SESSION['usuario']) && !empty($_SESSION['usuario']);
if ($isLoggedIn) {
    $nombreCompleto = trim(($_SESSION['nombre'] ?? '') . ' ' . ($_SESSION['apellido'] ?? ''));
    $nombreUsuario = !empty($nombreCompleto) ? $nombreCompleto : ($_SESSION['usuario'] ?? 'Usuario');
} else {
    $nombreUsuario = 'Invitado';
}
$nombreUsuario = htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8');
?>

<!-- ============================= -->
<!-- 🔹 NAVBAR SUPERIOR DEL SISTEMA -->
<!-- ============================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <!-- 🔹 Botón que lleva al Dashboard Gerencial -->
        <a href="<?= $base_url ?>index.php?page=gerente" 
           class="btn btn-light fw-semibold d-flex align-items-center">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard Gerencial
        </a>

        <!-- 🔹 Botón responsive -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- 🔹 Usuario y Cerrar Sesión -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if ($isLoggedIn): ?>
                    <li class="nav-item">
                        <span class="navbar-text me-3 text-white">
                            <i class="bi bi-person-circle me-1"></i>
                            <strong><?= $nombreUsuario ?></strong>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base_url ?>logout.php" class="nav-link btn btn-outline-light border-0">
                            <i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<body>
