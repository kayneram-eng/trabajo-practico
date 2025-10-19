<?php
// Permitir acceso directo a los controladores y helpers
$request = $_SERVER['REQUEST_URI'];

// Permitir solo accesos directos a archivos PHP en controllers o helpers
if (preg_match('#/sistema_gestion_php-main/(controllers|helpers)/[^?]*\.php#', $request)) {
    return false; // Deja que Apache sirva el archivo si se llama directamente
}

// Obtener la página solicitada
$page = $_GET['page'] ?? 'login';

// ✅ Iniciar sesión si aún no se ha iniciado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Router principal
switch ($page) {

    case 'gerente':
        // Verificar sesión (opcional)
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        require_once 'config.php';
        require_once 'database.php';
        require_once 'models/empleado.model.php';
        require_once 'models/product.model.php';

        $empleadoModel = new EmpleadoModel($pdo);
        $empleados = $empleadoModel->getAll();

        // 🔄 CONSULTAS FIJAS: se ejecutan SIEMPRE que se entra al panel
        try {
            // Total empleados
            $stmt = $pdo->query("SELECT COUNT(*) AS total_empleados FROM empleados");
            $total_empleados = (int) $stmt->fetch()['total_empleados'];

            // Total productos
            $stmt = $pdo->query("SELECT COUNT(*) AS total_productos FROM productos");
            $total_productos = (int) $stmt->fetch()['total_productos'];

            // Empleados activos
            $stmt = $pdo->query("SELECT COUNT(*) AS total_empleados_activos FROM empleados WHERE Estado = 'activo'");
            $total_empleados_activos = (int) $stmt->fetch()['total_empleados_activos'];

            // Empleados inactivos
            $stmt = $pdo->query("SELECT COUNT(*) AS total_empleados_inactivos FROM empleados WHERE Estado = 'inactivo'");
            $total_empleados_inactivos = (int) $stmt->fetch()['total_empleados_inactivos'];

        } catch (PDOException $e) {
            // Evita errores si la base todavía no respondió
            $total_empleados = $total_empleados_activos = $total_empleados_inactivos = $total_productos = 0;
        }

        // 🔁 Si se pidió AJAX (actualización dinámica)
        if (isset($_GET['ajax']) && $_GET['ajax'] === 'stats') {
            header('Content-Type: application/json');
            echo json_encode([
                'empleados'  => $total_empleados,
                'activos'    => $total_empleados_activos,
                'inactivos'  => $total_empleados_inactivos,
                'productos'  => $total_productos
            ]);
            exit;
        }

        // Clasificación de empleados
        $empleados_activos = array_filter($empleados, fn($e) => isset($e['estado']) && strtolower($e['estado']) === 'activo');
        $empleados_inactivos = array_filter($empleados, fn($e) => isset($e['estado']) && strtolower($e['estado']) === 'inactivo');

        include 'views/gerente.view.php';
        break;

    case 'gestion_empleados':
        // Cargar y ejecutar controlador de empleados
        require_once 'database.php';
        require_once 'controllers/empleado.controller.php';

        $controller = new EmpleadoController();
        $controller->handleRequest(); // El controlador maneja su propia lógica
        break;

    case 'productos':
        // Cargar y ejecutar controlador de productos
        require_once 'config.php';
        require_once 'database.php';
        require_once 'controllers/product.controller.php';

        $controller = new ProductoController();
        $controller->handleRequest(); // El controlador maneja su propia lógica
        break;

    case 'login':
    require_once 'config.php';
    require_once 'database.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $usuario = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';

        // Buscar usuario en la base de datos
        $stmt = $pdo->prepare("SELECT * FROM empleados WHERE Usuario = :usuario LIMIT 1");
        $stmt->execute([':usuario' => $usuario]);
        $empleado = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($empleado && password_verify($password, $empleado['Contraseña'])) {
    // ✅ Inicio de sesión correcto
    $_SESSION['user_id'] = $empleado['ID'];
    $_SESSION['usuario'] = $empleado['Usuario'];
    $_SESSION['rol_id'] = $empleado['Rol_ID'];
    $_SESSION['nombre'] = $empleado['Nombre'] ?? '';
    $_SESSION['apellido'] = $empleado['Apellido'] ?? '';
    $_SESSION['success_message'] = '¡Bienvenido al sistema Genesys!';

    header('Location: index.php?page=gerente');
    exit;
        } else {
            $_SESSION['error_message'] = 'Usuario o contraseña incorrectos';
            header('Location: index.php?page=login');
            exit;
        }
    }

    if (isset($_SESSION['user_id'])) {
        header('Location: index.php?page=gerente');
        exit;
    }

    include 'views/login.view.php';
    break;

    case 'logout':
        // Cerrar sesión
        session_destroy();
        session_start();
        $_SESSION['success_message'] = 'Sesión cerrada correctamente';
        header('Location: index.php?page=login');
        exit;
        break;
    case 'desbloquear_usuario':
        require_once 'controllers/desbloquear_usuario_controller.php';
        break;

        case 'accesos':
    require_once __DIR__ . '/../views/accesos.view.php';
    break;

    case 'forgot_password':
        include 'views/forgot_password.view.php';
        break;

    case 'registro':
        include 'views/registro.view.php';
        break;
    
    case 'registro_usuario':
    require_once 'config.php';
    require_once 'database.php';

    // Obtener los datos del formulario
    $usuario = $_POST['usuario'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $dni = $_POST['dni'] ?? '';
    $email = $_POST['email'] ?? '';
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
    $password = $_POST['password'] ?? '';
    $perfil = $_POST['perfil'] ?? '';

    // Asignar Rol_ID según el perfil seleccionado
    $rol_id = ($perfil === 'Gerente') ? 1 : 2;

    try {
        // Inserta el nuevo usuario con todos los datos correctos
        $stmt = $pdo->prepare("INSERT INTO empleados 
            (Nombre, Apellido, DNI, Email, Fecha_nacimiento, Usuario, Contraseña, Rol_ID, Estado)
            VALUES (:nombre, :apellido, :dni, :email, :fecha_nacimiento, :usuario, :contrasena, :rol_id, 'activo')");

        $stmt->execute([
            ':nombre' => $nombre,
            ':apellido' => $apellido,
            ':dni' => $dni,
            ':email' => $email,
            ':fecha_nacimiento' => $fecha_nacimiento,
            ':usuario' => $usuario,
            ':contrasena' => password_hash($password, PASSWORD_DEFAULT),
            ':rol_id' => $rol_id
        ]);

        $_SESSION['success_message'] = 'Usuario registrado correctamente.';
        header('Location: index.php?page=login');
        exit;

    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Error al registrar el usuario: ' . $e->getMessage();
        header('Location: index.php?page=registro');
        exit;
    }
    break;

    default:
        // Por defecto, ir a productos
        header('Location: index.php?page=login');
        exit;
   
}
