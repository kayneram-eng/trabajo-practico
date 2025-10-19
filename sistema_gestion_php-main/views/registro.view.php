<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config.php'; // 👈 para usar $base_url en los enlaces
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h3 class="text-center text-primary mb-4">Registro de Usuario</h3>

                    <?php if (isset($_SESSION['error_message'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['success_message'])): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                <form action="<?= $base_url ?>index.php?page=registro_usuario" method="POST">
                     <div class="mb-3">
                       <label class="form-label">Usuario (ID único)</label>
                       <input type="text" name="usuario" class="form-control" required>
                    </div>

                    <div class="mb-3">
                      <label for="nombre" class="form-label">Nombre</label>
                      <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Tu nombre" required>
                    </div>

                   <div class="mb-3">
                      <label for="apellido" class="form-label">Apellido</label>
                      <input type="text" name="apellido" id="apellido" class="form-control" placeholder="Tu apellido" required>
                   </div>

                   <div class="mb-3">
                      <label for="dni" class="form-label">DNI</label>
                      <input type="text" class="form-control" id="dni" name="dni" placeholder="Ingresa tu número de documento" required>
                   </div>

    <div class="mb-3">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <input type="password" name="password" class="form-control" required>
        <div class="form-text">Debe tener al menos 8 caracteres, una mayúscula, un número y un símbolo.</div>
    </div>

    <div class="mb-3">
        <label class="form-label">Perfil</label>
        <select name="perfil" class="form-select" required>
            <option value="">Seleccionar perfil...</option>
            <option value="Gerente">Gerente</option>
            <option value="Empleado">Empleado</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary w-100">Registrar</button>
    
    <div class="text-center mt-3">
        <a href="<?= $base_url ?>index.php?page=login">← Volver al Login</a>
    </div>
</form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
