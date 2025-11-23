<?php

include_once 'app/models/EmpleadosModel.php';
include_once 'app/models/CargoEmpleadoModel.php';

class EmpleadosController extends Controller {
    public function __construct($parametro) {
        parent::__construct("empleados", $parametro, true);
    }

    // Método para crear un nuevo empleado
    public function crearEmpleado() {
        $empleadoModel = new Empleado();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Obtener los datos enviados por el formulario
            $id_empleado = $_POST['id_empleado'];
            $nombre_empleado = $_POST['nombre_empleado'];
            $dui_empleado = $_POST['dui_empleado'];
            $fnacimiento_empleado = $_POST['fnacimiento_empleado'];
            $direccion_empleado = $_POST['direccion_empleado'];
            $telmovil_empleado = $_POST['telmovil_empleado'];
            $correo_empleado = $_POST['correo_empleado'];
            $cargo_empleado = $_POST['t_cargo_empleado_id_cargo_empleado'];

            // Llamada al método de creación en el modelo
            $resultado = $empleadoModel->crearEmpleado(
                $id_empleado, 
                $nombre_empleado, 
                $dui_empleado, 
                $fnacimiento_empleado, 
                $direccion_empleado, 
                $telmovil_empleado, 
                $correo_empleado, 
                $cargo_empleado
            );

            // Redirección después de la creación
            if ($resultado) {
                $this->mostrarEmpleados();
            } else {
                echo "Error al registrar el empleado.";
            }
        } else {
            // Cargar los cargos desde el modelo CargoEmpleado
            $cargoModel = new CargoEmpleado();
            $cargos = $cargoModel->obtenerCargos();

            // Mostrar formulario de creación de empleado
            include __DIR__ . '/../views/empleadosview.php';
        }
    }

    // Método para mostrar la lista de empleados
    public function mostrarEmpleados() {
        ///codigo de bloqueo de los botones
        if ($_SESSION['user_tipo'] != 'Administrador') {
            // return to hompage view
            header('Location: '.URL.'dashboard');
            exit;
        }
        $estado = isset($_GET['estado']) ? $_GET['estado'] : 'activo';
        $empleadoModel = new Empleado();
        
        if ($estado === 'todos') {
            // Obtener todos los empleados sin filtrar por estado
            $empleados = $empleadoModel->obtenerEmpleados('todos');
        } else {
            // Obtener empleados según el estado especificado
            $empleados = $empleadoModel->obtenerEmpleados($estado);
        }
    
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['records' => $empleados]);
        } else {
            include __DIR__ . '/../views/listaEmpleadoView.php';
        }
        exit;
    }

    public function mostrarEmpleadosTabla() {
        $estado = isset($_GET['estado']) ? $_GET['estado'] : 'activo';
        $empleadoModel = new Empleado();
        
        if ($estado === 'todos') {
            // Obtener todos los empleados sin filtrar por estado
            $empleados = $empleadoModel->obtenerEmpleados('todos');
        } else {
            // Obtener empleados según el estado especificado
            $empleados = $empleadoModel->obtenerEmpleados($estado);
        }
    
        header('Content-Type: application/json');
        echo json_encode(['records' => $empleados]);
        exit; // Termina la ejecución aquí para evitar cargar la vista
    
    }
    
    
    

    // Método para editar un empleado existente
    public function editarEmpleado() {
        $id_empleado = $_GET['id'];
        $empleadoModel = new Empleado();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre_empleado = $_POST['nombre_empleado'];
            $dui_empleado = $_POST['dui_empleado'];
            $fnacimiento_empleado = $_POST['fnacimiento_empleado'];
            $direccion_empleado = $_POST['direccion_empleado'];
            $telmovil_empleado = $_POST['telmovil_empleado'];
            $correo_empleado = $_POST['correo_empleado'];
            $cargo_empleado = $_POST['t_cargo_empleado_id_cargo_empleado'];

            $resultado = $empleadoModel->actualizarEmpleado(
                $id_empleado, 
                $nombre_empleado, 
                $dui_empleado, 
                $fnacimiento_empleado, 
                $direccion_empleado, 
                $telmovil_empleado, 
                $correo_empleado, 
                $cargo_empleado
            );

            if ($resultado) {
                $this->mostrarEmpleados();
            } else {
                echo "Error al actualizar el empleado.";
            }
        } else {
            $empleado = $empleadoModel->obtenerEmpleadoPorId($id_empleado);
            $cargoModel = new CargoEmpleado();
            $cargos = $cargoModel->obtenerCargos();
            include __DIR__ . '/../views/empleadosview.php';
        }
    }

    public function guardarEmpleado() {
        $empleadoModel = new Empleado();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_empleado = $_POST['id_empleado'];
            $nombre_empleado = $_POST['nombre_empleado'];
            $dui_empleado = $_POST['dui_empleado'];
            $fnacimiento_empleado = $_POST['fnacimiento_empleado'];
            $direccion_empleado = $_POST['direccion_empleado'];
            $telmovil_empleado = $_POST['telmovil_empleado'];
            $correo_empleado = $_POST['correo_empleado'];
            $cargo_empleado = $_POST['t_cargo_empleado_id_cargo_empleado'];

            $empleadoExistente = $empleadoModel->obtenerEmpleadoPorId($id_empleado);

            if ($empleadoExistente) {
                $resultado = $empleadoModel->actualizarEmpleado(
                    $id_empleado,
                    $nombre_empleado,
                    $dui_empleado,
                    $fnacimiento_empleado,
                    $direccion_empleado,
                    $telmovil_empleado,
                    $correo_empleado,
                    $cargo_empleado
                );

                if ($resultado) {
                    $this->mostrarEmpleados();
                } else {
                    echo "Error al actualizar el empleado.";
                }
            } else {
                $resultado = $empleadoModel->crearEmpleado(
                    $id_empleado,
                    $nombre_empleado,
                    $dui_empleado,
                    $fnacimiento_empleado,
                    $direccion_empleado,
                    $telmovil_empleado,
                    $correo_empleado,
                    $cargo_empleado
                );

                if ($resultado) {
                    $this->mostrarEmpleados();
                } else {
                    echo "Error al crear el empleado.";
                }
            }
            exit;
        }
    }

    // Método para desactivar o eliminar un empleado
    public function desactivarEmpleado() {
        if (isset($_GET['id'])) {
            $id_empleado = $_GET['id'];
            $empleadoModel = new Empleado();
            $resultado = $empleadoModel->desactivarEmpleado($id_empleado);
    
            header('Content-Type: application/json');
            echo json_encode($resultado);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID no proporcionado.']);
        }
        exit;
    }
    

    // Método en el controlador para verificar si un ID ya existe
    public function verificarId() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $empleadoModel = new Empleado();
            $existe = $empleadoModel->verificarId($id);

            header('Content-Type: application/json');
            echo json_encode(['exists' => $existe]);
        } else {
            echo json_encode(['exists' => false, 'message' => 'ID no proporcionado']);
        }
        exit;
    } 
}
