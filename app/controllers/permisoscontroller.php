<?php
require_once "app/models/db.class.php";

class PermisosController extends Controller {

    public function __construct($parametro) {
        parent::__construct("permisos", $parametro, true);
    }

    public function getAll() {
        $db = new BaseDeDatos();
        $db->conectar();

        $filtros = [];

        if (!empty($_GET['modulo'])) {
            $modulo = $db->escape($_GET['modulo']);
            $filtros[] = "pt.modulo = '$modulo'";
        }

        if (!empty($_GET['estado'])) {
            $estado = $db->escape($_GET['estado']);
            $filtros[] = "pt.estado = '$estado'";
        }

        if (!empty($_GET['usuario'])) {
            $usuario = $db->escape($_GET['usuario']);
            $filtros[] = "(pt.id_usuario LIKE '%$usuario%' OR u.nombre_usuario LIKE '%$usuario%')";
        }

        $where = count($filtros) > 0 ? "WHERE " . implode(" AND ", $filtros) : "";

        $sql = "SELECT pt.*, u.nombre_usuario,
        CASE 
            WHEN pt.modulo = 'proveedores' THEN 
                (SELECT p.identificador_unico 
                FROM t_proveedor p 
                WHERE p.id_proveedor = CAST(pt.id_registro AS UNSIGNED))
            ELSE pt.id_registro
        END AS registro_visible
        FROM t_permisos_temporales pt
        INNER JOIN t_usuario u ON pt.id_usuario = u.id_usuario
        $where
        ORDER BY pt.fecha_solicitud DESC";

        $permisos = $db->executeQuery($sql);
        echo json_encode(["records" => $permisos]);
    }

    public function aprobar() {
        $id = $_GET['id'];
        $sql = "UPDATE t_permisos_temporales SET estado = 'aceptado' WHERE id_permiso = $id";

        $db = new BaseDeDatos();
        $db->conectar();
        $db->executeUpdate($sql);

        echo json_encode(["success" => true]);
    }

    public function rechazar() {
        $id = $_GET['id'];
        $sql = "UPDATE t_permisos_temporales SET estado = 'rechazado' WHERE id_permiso = $id";

        $db = new BaseDeDatos();
        $db->conectar();
        $db->executeUpdate($sql);

        echo json_encode(["success" => true]);
    }
    public function eliminar() {
        if (!isset($_GET['id'])) {
            echo "Opción no válida";
            return;
        }
    
        $id = intval($_GET['id']);
        $sql = "DELETE FROM t_permisos_temporales WHERE id_permiso = $id";
    
        $db = new BaseDeDatos();
        $db->conectar();
        $db->executeDelete($sql);
    
        echo json_encode(['success' => true, 'msg' => 'Permiso eliminado correctamente']);
    }
    
}
