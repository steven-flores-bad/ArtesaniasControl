<?php
include_once "app/models/clientemodel.php";

class ClienteController extends Controller 
{
    private $cliente;

    public function __construct($parametro)
    {
        $this->cliente = new Cliente();
        parent::__construct("cliente", $parametro, true);
    }

    // Función para validar formato de DUI
    private function validarDui($dui) 
    {
        // Verificar formato de 8 dígitos, guión y 1 dígito final
        return preg_match("/^\d{8}-\d{1}$/", $dui);
    }

    // Función para validar el teléfono
    private function validarTelefono($telefono) 
    {
        // Verificar que tenga 8 dígitos y un guion después de los primeros 4
        return preg_match("/^\d{4}-\d{4}$/", $telefono);
    }

    // Función para validar que el nombre contenga exactamente un nombre y un apellido
    private function validarNombre($nombre)
    {
        // Validar que el campo tenga solo dos palabras separadas por un espacio
        return preg_match("/^[a-zA-Z]+ [a-zA-Z]+$/", $nombre);
    }

    // Guardar un nuevo cliente o actualizar uno existente
   // Guardar un nuevo cliente o actualizar uno existente cambiosssss
// Guardar un nuevo cliente o actualizar uno existente
public function saveCliente() 
{
    header("Content-Type: application/json");

    try {
        $data = $_POST;

        // Validar que todos los campos existen en $data
        if (!isset($data["dui_cliente"]) || !isset($data["nombre_cliente"]) || !isset($data["telefono_cliente"])) {
            throw new Exception("Faltan datos necesarios para guardar o actualizar el cliente.");
        }

        // Validar el formato del DUI
        if (!$this->validarDui($data["dui_cliente"])) {
            throw new Exception("El DUI no tiene un formato válido. Debe ser 12345678-9");
        }

        // Validar el formato del teléfono
        if (!$this->validarTelefono($data["telefono_cliente"])) {
            throw new Exception("El teléfono debe tener el formato 1234-5678 y solo aceptar números.");
        }

        // Validar que el nombre contenga solo un nombre y un apellido
        if (!$this->validarNombre($data["nombre_cliente"])) {
            throw new Exception("El nombre debe contener solo un nombre y un apellido.");
        }
        // Si está editando y no es admin, validar permiso temporal
        if (isset($data["id_cliente"]) && $data["id_cliente"] != "0" && $_SESSION['user_tipo'] !== 'Administrador') {
            $idUsuario = $_SESSION['id_usuario'];
            $idRegistro = $data["id_cliente"];
            $modulo = "clientes";
            $accion = "editar";
            $horaAhora = date('Y-m-d H:i:s');

            $db = new BaseDeDatos();
            $db->conectar();

            $sql = "SELECT * FROM t_permisos_temporales
                    WHERE id_usuario = '$idUsuario'
                    AND modulo = '$modulo'
                    AND accion = '$accion'
                    AND estado = 'aceptado'
                    AND fecha_expiracion > '$horaAhora'
                    AND (id_registro = '$idRegistro' OR id_registro IS NULL)";

            $permiso = $db->executeQuery($sql);

            if (empty($permiso)) {
                echo json_encode(['success' => false, 'msg' => 'No tienes permisos para editar clientes.']);
                return;
            }
        }

        // Guardar o actualizar
        if ($_POST["id_cliente"] == "0") {
            // Validar DUI
            $data = $this->cliente->getClienteByDUI($_POST["dui_cliente"]);
            if (count($data) > 0) {
                $info = ['success' => false, 'msg' => 'El DUI ya está registrado para otro cliente.'];
            }
            // Validar Teléfono
            else {
                $data = $this->cliente->getClienteByTelefono($_POST["telefono_cliente"]);
                if (count($data) > 0) {
                    $info = ['success' => false, 'msg' => 'El número de teléfono ya está registrado para otro cliente.'];
                } else {
                    $this->cliente->saveCliente($_POST);
                    $info = ['success' => true, 'msg' => 'Cliente guardado con éxito'];
                }
            }
        } else {
    // Validación al actualizar
    $idClienteActual = $_POST["id_cliente"];
    $dui = $_POST["dui_cliente"];
    $telefono = $_POST["telefono_cliente"];

    $db = new BaseDeDatos();
    $db->conectar();

    $sqlDuplicado = "SELECT * FROM t_cliente 
                     WHERE (dui_cliente = '$dui' OR telefono_cliente = '$telefono') 
                     AND id_cliente != '$idClienteActual'";

    $existe = $db->executeQuery($sqlDuplicado);

    if (!empty($existe)) {
        $info = ['success' => false, 'msg' => 'Ya existe otro cliente con ese DUI o teléfono.'];
    } else {
        $this->cliente->updateCliente($_POST);
        $info = ['success' => true, 'msg' => 'Cliente actualizado con éxito'];
   }
    } 
} catch (Exception $e) {
    $info = ['success' => false, 'msg' => 'Error al guardar o actualizar el cliente', 'error' => $e->getMessage()];
}

echo json_encode($info);
}


    // Obtener todos los clientes
    public function getAllClientes()
    {
        header("Content-Type: application/json");
        $records = $this->cliente->getAllClientes();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }

    // Obtener un cliente por su ID
    public function getClienteById() 
    {
        header("Content-Type: application/json");
        $id = $_GET["id"] ?? null;
    
        if ($_SESSION['user_tipo'] !== 'Administrador') {
            // Validar permiso temporal
            $idUsuario = $_SESSION['id_usuario'];
            $modulo = "clientes";
            $accion = "editar";
            $horaAhora = date('Y-m-d H:i:s');
    
            require_once "app/models/db.class.php";
            $db = new BaseDeDatos();
            $db->conectar();
    
            $sql = "SELECT * FROM t_permisos_temporales
                    WHERE id_usuario = '$idUsuario'
                    AND modulo = '$modulo'
                    AND accion = '$accion'
                    AND estado = 'aceptado'
                    AND fecha_expiracion > '$horaAhora'
                    AND (id_registro = '$id' OR id_registro IS NULL)";
    
            $permiso = $db->executeQuery($sql);
    
            if (empty($permiso)) {
                echo json_encode(['success' => false, 'msg' => 'No tienes permisos para ver datos de este cliente.']);
                return;
            }
        }
    
        try {
            $records = $this->cliente->getClienteById($id);
            if (count($records) > 0) {
                $info = array('success' => true, 'records' => $records);
            } else {
                $info = array('success' => false, 'msg' => 'El cliente no existe');
            }
        } catch (Exception $e) {
            $info = array('success' => false, 'msg' => 'Error al obtener el cliente', 'error' => $e->getMessage());
        }
        
        echo json_encode($info);
    }
    

    // Eliminar un cliente por su ID
    // Función para eliminar cliente (solo Administrador) cambiosss
 public function deleteCliente() {
    header('Content-Type: application/json');
    $id = $_GET['id_cliente'] ?? null;

    if (!$id) {
        echo json_encode(['success' => false, 'msg' => 'ID de cliente no especificado.']);
        return;
    }
    // Validar permiso temporal si no es administrador
    if ($_SESSION['user_tipo'] !== 'Administrador') {
        $idUsuario = $_SESSION['id_usuario'];
        $modulo = "clientes";
        $accion = "eliminar";
        $horaAhora = date('Y-m-d H:i:s');

        $db = new BaseDeDatos();
        $db->conectar();

        $sql = "SELECT * FROM t_permisos_temporales
                WHERE id_usuario = '$idUsuario'
                AND modulo = '$modulo'
                AND accion = '$accion'
                AND estado = 'aceptado'
                AND fecha_expiracion > '$horaAhora'
                AND (id_registro = '$id' OR id_registro IS NULL)";
        $permiso = $db->executeQuery($sql);

        if (empty($permiso)) {
            echo json_encode(['success' => false, 'msg' => 'No tienes permisos para eliminar clientes.']);
            return;
        }
    }

    try {
        $resultado = $this->cliente->deleteCliente($id);
        echo json_encode([
            'success' => $resultado,
            'msg' => $resultado ? 'Cliente eliminado con éxito' : 'No se pudo eliminar el cliente.'
        ]);
    } catch (mysqli_sql_exception $e) {
        if (str_contains($e->getMessage(), 'a foreign key constraint fails')) {
            echo json_encode([
                'success' => false,
                'msg' => 'Este cliente no se puede eliminar porque tiene ventas asociadas.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'msg' => 'Error inesperado al intentar eliminar el cliente.',
                'error' => $e->getMessage()
            ]);
        }
    }
}


  ////Se agrego para permisos

  public function verificarPermiso() {
    $idUsuario = $_SESSION['id_usuario'];
    $modulo = $_GET['modulo'];
    $accion = $_GET['accion'];
    $idRegistro = $_GET['id_registro'];
    $horaAhora = date('Y-m-d H:i:s');

    require_once "app/models/db.class.php";
    $db = new BaseDeDatos();
    $db->conectar();

    $sql = "SELECT * FROM t_permisos_temporales
            WHERE id_usuario = '$idUsuario'
            AND modulo = '$modulo'
            AND accion = '$accion'
            AND estado = 'aceptado'
            AND fecha_expiracion > '$horaAhora'
            AND id_registro = '$idRegistro'";
    $resultado = $db->executeQuery($sql);

    if (empty($resultado)) {
        $sql = "SELECT * FROM t_permisos_temporales
                WHERE id_usuario = '$idUsuario'
                AND modulo = '$modulo'
                AND accion = '$accion'
                AND estado = 'aceptado'
                AND fecha_expiracion > '$horaAhora'
                AND id_registro IS NULL";
        $resultado = $db->executeQuery($sql);
    }

    $permiso = $resultado[0] ?? null;

    echo json_encode([
        'autorizado' => $permiso ? true : false,
        'permiso_encontrado' => $permiso
    ]);
    exit;
}
public function solicitarPermiso() {
    $idUsuario = $_SESSION['id_usuario'];
    $modulo = $_POST['modulo'];
    $accion = $_POST['accion'];
    $idRegistro = $_POST['id_registro'] ?? null;
    $fechaSolicitud = date('Y-m-d H:i:s');
    $fechaExp = date('Y-m-d H:i:00', strtotime('+10 minutes'));
    $idRegistroSQL = $idRegistro !== '' ? "'$idRegistro'" : "NULL";

    require_once "app/models/db.class.php";
    $db = new BaseDeDatos();
    $db->conectar();

    $sql = "INSERT INTO t_permisos_temporales (id_usuario, modulo, id_registro, accion, fecha_solicitud, fecha_expiracion)
            VALUES ('$idUsuario', '$modulo', $idRegistroSQL, '$accion', '$fechaSolicitud', '$fechaExp')";

    $db->executeInsert($sql);
    echo json_encode(['success' => true, 'msg' => 'Solicitud enviada correctamente']);
}

   
}


