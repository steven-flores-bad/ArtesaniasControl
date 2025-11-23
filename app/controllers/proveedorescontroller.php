<?php
include_once "app/models/proveedoresmodel.php";
require_once "app/models/db.class.php";


class ProveedoresController extends Controller 
{
    private $proveedor;
    //////////METODO CONSTRUCTOR/////////////////////////////////
    public function __construct($parametro) 
    {
        $this->proveedor = new Proveedores();
        parent::__construct("proveedores", $parametro, true);
        
    }
    ////////////////////////////////////////////////////////////
    public function getAll()
    {
        $records = $this->proveedor->getAll();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }
    ////////////////////////////////////////////////////////////
    public function save() 
    {
        if ($_POST["id_proveedor"] != "0" && $_SESSION['user_tipo'] !== 'Administrador') {
            $idUsuario = $_SESSION['id_usuario'];
            $idRegistro = $_POST['id_proveedor'];
            $horaAhora = date('Y-m-d H:i:s');
            $modulo = 'proveedores';
            $accion = 'editar';
        
            $db = new BaseDeDatos();
            $db->conectar();
        
            // Verificar permiso específico
            $sql = "SELECT * FROM t_permisos_temporales
                    WHERE id_usuario = '$idUsuario'
                    AND modulo = '$modulo'
                    AND accion = '$accion'
                    AND estado = 'aceptado'
                    AND fecha_expiracion > '$horaAhora'
                    AND (id_registro = '$idRegistro' OR id_registro IS NULL)";
        
            $permiso = $db->executeQuery($sql);
        
            if (empty($permiso)) {
                echo json_encode(['success' => false, 'msg' => 'No tienes permisos para editar proveedores.']);
                return;
            }
        }
        
    
        if ($_POST["id_proveedor"] == "0")
        {
            $dataProveedor = $this->proveedor->getProveedorByTelefono($_POST["telefono_proveedor"]);
            if (count($dataProveedor) > 0)
            {
                $info = array('success' => false, 'msg' => 'El número de teléfono del proveedor que desea ingresar ya existe.');
            }
            else 
            {
                $this->proveedor->save($_POST);
                $info = array('success' => true, 'msg' => 'Proveedor guardado con éxito');
            }
        } 
        else // Actualización de proveedor
        {
            $dataProveedor = $this->proveedor->getProveedorByTelefono($_POST["telefono_proveedor"]);
    
            // Validar que el número de teléfono no pertenezca a otro proveedor
            if (count($dataProveedor) > 0 && $dataProveedor[0]['id_proveedor'] != $_POST["id_proveedor"])
            {
                $info = array('success' => false, 'msg' => 'El número de teléfono del proveedor que desea actualizar ya está asociado a otro proveedor.');
            }
            else
            {
                $this->proveedor->update($_POST);
                $info = array('success' => true, 'msg' => 'Proveedor actualizado con éxito');
            }
        }
        
        echo json_encode($info);
    }
    
    ///////////////////////////////////////////////////////////
    public function getOneProveedor() 
    {
        $records = $this->proveedor->getOneProveedor($_GET["id"]);
        if (count($records)>0) // Verifica explícitamente si tiene más de 0 elementos.
        {
            $info = array('success' => true, 'records' => $records);
        } 
        else
        {
            $info = array('success' => false, 'msg' => 'El proveedor no existe');
        }
        echo json_encode($info);
    }
    //Cambios por los permisos de usuarios
  public function deleteProveedor()
{
    header('Content-Type: application/json');

    $id = $_GET['id'] ?? null;

    if (!$id) {
        echo json_encode(['success' => false, 'msg' => 'ID de proveedor no especificado.']);
        return;
    }

    // Validar permiso temporal si no es administrador
    if ($_SESSION['user_tipo'] !== 'Administrador') {
        $idUsuario = $_SESSION['id_usuario'];
        $modulo = "proveedores";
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
            echo json_encode(['success' => false, 'msg' => 'No tienes permisos para eliminar proveedores.']);
            return;
        }
    }

    try {
        $resultado = $this->proveedor->deleteProveedor($id);
        echo json_encode([
            'success' => $resultado,
            'msg' => $resultado ? 'Proveedor eliminado con éxito' : 'No se pudo eliminar el proveedor.'
        ]);
    } catch (mysqli_sql_exception $e) {
        // Captura error por claves foráneas u otros errores SQL
        $msg = $e->getMessage();

        if (str_contains($msg, 'a foreign key constraint fails') || str_contains($msg, 'Cannot delete or update a parent row')) {
            $mensaje = 'Este proveedor no se puede eliminar porque está relacionado con productos o registros de compras.';
        } else {
            $mensaje = 'Error inesperado al intentar eliminar el proveedor.';
        }

        echo json_encode([
            'success' => false,
            'msg' => $mensaje
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'msg' => 'Ocurrió un error inesperado al eliminar el proveedor.',
            'error' => $e->getMessage()
        ]);
    }
}

    //Se agrego para permisos 
    
    public function solicitarPermiso() {
        $idUsuario = $_SESSION['id_usuario']; // ahora se usa el ID del usuario
        $modulo = $_POST['modulo'];
        $accion = $_POST['accion'];
        $idRegistro = $_POST['id_registro'] ?? null;
        $fechaSolicitud = date('Y-m-d H:i:s'); // ahora sí usa El Salvador
        $fechaExp = date('Y-m-d H:i:00', strtotime('+10 minutes'));
        $idRegistroSQL = $idRegistro !== '' ? "'$idRegistro'" : "NULL";

        $sql = "INSERT INTO t_permisos_temporales (id_usuario, modulo, id_registro, accion, fecha_solicitud, fecha_expiracion)
        VALUES ('$idUsuario', '$modulo', $idRegistroSQL, '$accion', '$fechaSolicitud', '$fechaExp')";


        require_once "app/models/db.class.php";
        $db = new BaseDeDatos();
        $db->conectar();
        $db->executeInsert($sql);

        echo json_encode(['success' => true, 'msg' => 'Solicitud enviada correctamente']);
    }

    public function verificarPermiso() {
        $idUsuario = $_SESSION['id_usuario'];
        $modulo = $_GET['modulo'];
        $accion = $_GET['accion'];
        $idRegistro = $_GET['id_registro'];
        $horaAhora = date('Y-m-d H:i:s');
    
        require_once "app/models/db.class.php";
        $db = new BaseDeDatos();
        $db->conectar();
    
        // 1. Buscar permiso específico (por id_registro)
        $sql = "SELECT * FROM t_permisos_temporales
                WHERE id_usuario = '$idUsuario'
                AND modulo = '$modulo'
                AND accion = '$accion'
                AND estado = 'aceptado'
                AND fecha_expiracion > '$horaAhora'
                AND id_registro = '$idRegistro'";
    
        $resultado = $db->executeQuery($sql);
    
        // 2. Si no encontró permiso específico, buscar permiso global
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
            'fecha_php' => $horaAhora,
            'permiso_encontrado' => $permiso,
            'usuario' => $idUsuario,
            'modulo' => $modulo,
            'accion' => $accion,
            'idRegistro' => $idRegistro
        ]);
        exit;
    }
    

   
        
        ///////////////////////////////////////////////////////////
    }

