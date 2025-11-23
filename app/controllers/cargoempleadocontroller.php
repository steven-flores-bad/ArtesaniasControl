<?php 
require_once "app/models/CargoEmpleadoModel.php";

class CargoEmpleadoController extends Controller {
    private $cargoModel;

    public function __construct($parametro) {
        parent::__construct("cargos", $parametro, true);
    }

    // Mostrar la lista de cargos
    public function mostrarCargos() {
        if ($_SESSION['user_tipo'] != 'Administrador') {
            // return to hompage view
            header('Location: '.URL.'dashboard');
            exit;
        }
        $this->cargoModel = new CargoEmpleado();
        $cargos = $this->cargoModel->obtenerCargos();
        include __DIR__ . '/../views/listaCargosView.php';
    }
    public function crearCargo() {
        include __DIR__ . '/../views/cargoempleadoview.php';
    }
    // Guardar un nuevo cargo o editar uno existente
    // CargoEmpleadoController.php
    public function guardarCargo() {
        $this->cargoModel = new CargoEmpleado();
    
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_cargo = $_POST['id_cargo_empleado'];
            $nombre = $_POST['nombre_cargo_empleado'];
            $descripcion = $_POST['descripcion_cargo_empleado'];
            
            // Verificar si es una edición o creación
            $esEdicion = isset($_POST['esEdicion']) && $_POST['esEdicion'] === 'true';
    
            // Solo verificar si el ID existe en el caso de una creación
            if (!$esEdicion && $this->cargoModel->idExiste($id_cargo)) {
                echo json_encode(['success' => false, 'message' => 'El ID del cargo ya existe. Por favor, use un ID diferente.']);
                exit;
            }
    
            if ($esEdicion) {
                // Actualizar el cargo
                $resultado = $this->cargoModel->actualizarCargo($id_cargo, $nombre, $descripcion);
                if ($resultado) {
                    echo json_encode(['success' => true, 'message' => 'Cargo actualizado con éxito.']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al actualizar el cargo.']);
                }
            } else {
                // Crear un nuevo cargo
                $resultado = $this->cargoModel->crearCargo($id_cargo, $nombre, $descripcion);
                if ($resultado) {
                    echo json_encode(['success' => true, 'message' => 'Cargo registrado con éxito.']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al crear el cargo.']);
                }
            }
            exit;
        }
    }
    
    // Editar un cargo existente
    public function editarCargo() {
        $id_cargo = $_GET['id'];
        $this->cargoModel = new CargoEmpleado();
    
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Obtener los datos enviados por el formulario
            $nombre_cargo = $_POST['nombre_cargo_empleado'];
            $descripcion_cargo = $_POST['descripcion_cargo_empleado'];
    
            // Actualizar el cargo en la base de datos
            $resultado = $this->cargoModel->actualizarCargo($id_cargo, $nombre_cargo, $descripcion_cargo);
    
            // Si la actualización es exitosa, redirigir a la lista de cargos o mostrar mensaje de éxito
            if ($resultado) {
                $this->mostrarCargos();
            } else {
                echo "Error al actualizar el cargo.";
            }
        } else {
            // Obtener los datos del cargo para mostrarlos en el formulario de edición
            $cargo = $this->cargoModel->obtenerCargoPorId($id_cargo);
    
            // Cargar la vista del formulario de edición con los datos del cargo
            include __DIR__ . '/../views/cargoempleadoview.php';
        }
    }
    

    // Eliminar un cargo
   // Eliminar un cargo
   public function eliminarCargo() {
    if (isset($_GET['id'])) {
        $id_cargo = $_GET['id'];
        $cargoModel = new CargoEmpleado();
        
        // Llamar al método eliminar del modelo y recibir un arreglo con 'success' y 'message'
        $resultado = $cargoModel->Eliminar($id_cargo);
        
        header('Content-Type: application/json');
        
        // Verificar si la eliminación fue exitosa o si hubo un problema de clave foránea
        if ($resultado['success']) {
            echo json_encode(['success' => true, 'message' => $resultado['message']]);
        } else {
            echo json_encode(['success' => false, 'message' => $resultado['message']]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'ID no proporcionado.']);
    }
    exit;
}


         // Verificar si un ID de cargo ya existe (método AJAX)
 // Verificar si un ID de cargo ya existe
public function verificarId() {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $this->cargoModel = new CargoEmpleado();
        $existe = $this->cargoModel->verificarId($id);

        header('Content-Type: application/json');
        echo json_encode(['exists' => $existe]);
    } else {
        echo json_encode(['exists' => false, 'message' => 'ID no proporcionado']);
    }
   exit;
}

}