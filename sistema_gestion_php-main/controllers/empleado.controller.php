<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/empleado.model.php';
require_once __DIR__ . '/../helpers/toast.php';

class EmpleadoController {
    private $model;

    public function __construct() {
        global $pdo; // USAMOS LA VARIABLE $pdo DE database.php
        $this->model = new EmpleadoModel($pdo);
    }

    // MOSTRARR TODO LOS EMPLEADOS (SE ABRE EN UN MODAL)
    public function index() {
        $empleados = $this->model->getAll();
        require __DIR__ . '/../views/gestion_empleados.view.php';
    }

    // CREAR EMPLEADO NUEVO
public function store($data) {
    $dni = $data['dni'];
    $nombre = $data['nombre'];
    $apellido = $data['apellido'];
    $fecha_nacimiento = $data['fecha_nacimiento'];
    $email = $data['email'];
    $contraseña = $data['contraseña'];
    $rol_id = $data['rol_id'];
    $estado = $data['estado'];

    // ✅ Encriptar la contraseña antes de guardar
    $hash = password_hash($contraseña, PASSWORD_BCRYPT);

    // Guardar empleado en la base
    $result = $this->model->create(
        $dni, 
        $nombre, 
        $apellido, 
        $fecha_nacimiento, 
        $email, 
        $hash, 
        $rol_id, 
        $estado
    );

    // Mostrar notificación
    if ($result) {
        Toast::success('✅ Empleado creado exitosamente (contraseña protegida)');
    } else {
        Toast::info('⚠️ Error al crear el empleado');
    }

    header("Location: index.php?page=gestion_empleados");
    exit;
}

    // ACTUALIZAR DATOS DEL EMPLEADO
public function update($id, $data) {
    $dni = $data['dni'];
    $nombre = $data['nombre'];
    $apellido = $data['apellido'];
    $fecha_nacimiento = $data['fecha_nacimiento'];
    $email = $data['email'];
    $contraseña = $data['contraseña'];
    $rol_id = $data['rol_id'];
    $estado = $data['estado'];

    // ✅ Si la contraseña NO está hasheada (no empieza con "$2y$")
    if (strpos($contraseña, '$2y$') !== 0) {
        $contraseña = password_hash($contraseña, PASSWORD_BCRYPT);
    }

    $result = $this->model->update(
        $id, 
        $dni, 
        $nombre, 
        $apellido, 
        $fecha_nacimiento, 
        $email, 
        $contraseña, 
        $rol_id, 
        $estado
    );

    if ($result) {
        Toast::warning('✏️ Empleado actualizado correctamente');
    } else {
        Toast::info('⚠️ Error al actualizar empleado');
    }

    header("Location: index.php?page=gestion_empleados");
    exit;
}

    // ELIMINAR EMPLEADO
    public function delete($id) {
        //CAPTURO EL RESULTADO DEL PRODUCTO A ELIMINAR
        $result = $this->model->delete($id);

        //MUESTRA UNA NOTIFICACION SI SE ELIMINO O NO SATISFACTORIAMENTE
        if($result) {
            Toast::error('EMPLEADO ELIMINADO CORRECTAMENTE');//ROJO
        } else {
            Toast::info('⚠️ERROR AL ELIMINAR EMPLEADO');//AZUL
        }

        header("Location: index.php?page=gestion_empleados"); // REDIRIGE A ...
        exit;
    }

    public function handleRequest() {
        // ESTE ES EL "CEREBRO"

        if (isset($_POST['create'])) {
            $this->store($_POST);
            return;
        }

        if (isset($_POST['update']) && isset($_POST['id'])) {
            $this->update($_POST['id'], $_POST);
            return;
        }

        if (isset($_POST['delete']) && isset($_POST['id'])) {
            $this->delete($_POST['id']);
            return;
        }

        // Por defecto, mostrar la vista
        $this->index();
    }
}
?>