<?php
include_once "app/models/tipolinproductosmodel.php";
require_once "app/models/db.class.php";

class TipolinproductosController extends Controller 
{
    private $tipolinproducto;

    public function __construct($parametro) 
    {
        $this->tipolinproducto = new Tipolinproductos();
        parent::__construct("tipolinproductos", $parametro, true);
    }

    public function getAll()
    {
        $records = $this->tipolinproducto->getAll();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }
////////////////////////////////////////////////////////////////////////////////////////////////
    //cambios realizados de permisos
    public function save() 
    {
        header("Content-Type: application/json");
        $data = $_POST;

        try {
            if (!isset($data["nombre_linproducto"]) || !isset($data["descripcion_linproducto"])) {
                throw new Exception("Faltan datos obligatorios.");
            }

            if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $data["nombre_linproducto"])) {
                throw new Exception("El nombre solo puede contener letras y espacios.");
            }

            if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $data["descripcion_linproducto"])) {
                throw new Exception("La descripción solo puede contener letras y espacios.");
            }

            // Verificar permiso si no es administrador y se intenta editar
            if (isset($data["cod_tipolinproducto"]) && $data["cod_tipolinproducto"] != "0") {
                if ($_SESSION['user_tipo'] !== 'Administrador') {
                    $idUsuario = $_SESSION['id_usuario'];
                    $idRegistro = $data["cod_tipolinproducto"];
                    $modulo = 'tipolinproductos';
                    $accion = 'editar';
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
                        echo json_encode(['success' => false, 'msg' => 'No tienes permisos para editar este registro.']);
                        return;
                    }
                }

                $this->tipolinproducto->update($data);
                $info = array('success' => true, 'msg' => 'Tipo de línea de producto actualizado con éxito');
            } else {
                $this->tipolinproducto->save($data);
                $info = array('success' => true, 'msg' => 'Tipo de línea de producto guardado con éxito');
            }

        } catch (Exception $e) {
            $info = array('success' => false, 'msg' => 'Error al procesar la solicitud', 'error' => $e->getMessage());
        }

        echo json_encode($info);
    }

    public function getOneTipolinProducto() 
    {
        $records = $this->tipolinproducto->getTipolinProductoById($_GET["id"]);
        if (count($records) > 0) {
            $info = array('success' => true, 'records' => $records);
        } else {
            $info = array('success' => false, 'msg' => 'El tipo de línea de producto no existe');
        }
        echo json_encode($info);
    }

    ///////////////////////////////////////////////////////////////////////////////////////
    //cambios realizados de permisos
    public function deleteTipolinProducto()
    {
        header("Content-Type: application/json");
    
        if ($_SESSION['user_tipo'] !== 'Administrador') {
            $idUsuario = $_SESSION['id_usuario'];
            $idRegistro = $_GET["id"];
            $horaAhora = date('Y-m-d H:i:s');
            $modulo = 'tipolinproductos';
            $accion = 'eliminar';
    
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
                echo json_encode(['success' => false, 'msg' => 'No tienes permisos para eliminar este registro.']);
                return;
            }
        }
    
        try {
            $this->tipolinproducto->deleteTipolinProducto($_GET["id"]);
            echo json_encode(['success' => true, 'msg' => 'Tipo de línea de producto eliminado con éxito']);
        } catch (Exception $e) {
            $msg = $e->getMessage();
            if (strpos($msg, 'foreign key constraint fails') !== false) {
                echo json_encode([
                    'success' => false,
                    'msg' => 'No se puede eliminar esta línea de producto porque está relacionada con productos registrados. Primero elimina esos productos o cambia su tipo.'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'msg' => 'Ocurrió un error al eliminar: ' . $msg
                ]);
            }
        }
    }
    
////////////////////////////////////////cambios realizados de permisos/////////////////////////////////////////////////
    
    public function solicitarPermiso() {
        header("Content-Type: application/json");
    
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            echo json_encode(['success' => false, 'msg' => 'Método no permitido']);
            return;
        }
    
        $idUsuario = $_SESSION['id_usuario'];
        $modulo = $_POST['modulo'] ?? '';
        $accion = $_POST['accion'] ?? '';
        $idRegistro = isset($_POST['id_registro']) ? trim($_POST['id_registro']) : null;
    
        // CORREGIDO: soporte para tipo CHAR, incluso si es vacío
        $idRegistroSQL = ($idRegistro !== null && $idRegistro !== '') ? "'" . addslashes($idRegistro) . "'" : "NULL";
    
        $fechaSolicitud = date('Y-m-d H:i:s');
        $fechaExp = date('Y-m-d H:i:00', strtotime('+10 minutes'));
    
        $sql = "INSERT INTO t_permisos_temporales 
                (id_usuario, modulo, id_registro, accion, fecha_solicitud, fecha_expiracion)
                VALUES ('$idUsuario', '$modulo', $idRegistroSQL, '$accion', '$fechaSolicitud', '$fechaExp')";
    
        try {
            $db = new BaseDeDatos();
            $db->conectar();
    
            // ACTIVAR ERRORES
            $resultado = $db->executeInsert($sql);
            if (!$resultado) {
                throw new Exception("Error en la inserción SQL. Verifica la consulta o los valores.");
            }
    
            echo json_encode(['success' => true, 'msg' => 'Solicitud enviada correctamente']);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'msg' => 'Error al guardar la solicitud',
                'error' => $e->getMessage(), // 🔍 mostrar el error real
                'sql' => $sql,               // 🛠 opcional, para depurar
                'registro' => $idRegistro    // para ver qué se está enviando
            ]);
        }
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
    
}
///////////////////////////////////////////////////////////////////////////////////////