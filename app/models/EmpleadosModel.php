<?php 
require_once "app/models/db.class.php";

class Empleado extends BaseDeDatos {

    public function __construct() {
        parent::conectar(); 
    }

    public function crearEmpleado($id_empleado, $nombre_empleado, $dui_empleado, $fnacimiento_empleado, $direccion_empleado, $telmovil_empleado, $correo_empleado, $cargo) {
        $query = "INSERT INTO t_empleado (id_empleado, nombre_empleado, dui_empleado, fnacimiento_empleado, direccion_empleado, telmovil_empleado, correo_empleado, t_cargo_empleado_id_cargo_empleado, estado_empleado)
                  VALUES ('{$id_empleado}', '{$nombre_empleado}', '{$dui_empleado}', '{$fnacimiento_empleado}', '{$direccion_empleado}', '{$telmovil_empleado}', '{$correo_empleado}', '{$cargo}', 'activo')";
        return $this->conexion->query($query);
    }

    // Método actualizado para obtener empleados con filtro de estado
    // Método actualizado para obtener empleados con filtro de estado
    public function obtenerEmpleados($estado = "activo") {
        try {
            if ($estado === 'todos') {
                // Consulta para todos los empleados sin filtrar por estado
                $sql = "SELECT id_empleado, nombre_empleado, dui_empleado, 
                               DATE_FORMAT(fnacimiento_empleado, '%d-%m-%Y') AS fnacimiento_empleado,
                               direccion_empleado, telmovil_empleado, correo_empleado, 
                               t_cargo_empleado_id_cargo_empleado, estado_empleado 
                        FROM t_empleado";
                $stmt = $this->conexion->prepare($sql);
            } else {
                // Consulta con filtro de estado
                $sql = "SELECT id_empleado, nombre_empleado, dui_empleado, 
                               DATE_FORMAT(fnacimiento_empleado, '%d-%m-%Y') AS fnacimiento_empleado,
                               direccion_empleado, telmovil_empleado, correo_empleado, 
                               t_cargo_empleado_id_cargo_empleado, estado_empleado 
                        FROM t_empleado 
                        WHERE estado_empleado = ?";
                $stmt = $this->conexion->prepare($sql);
                $stmt->bind_param("s", $estado); // Filtrar el estado con un parámetro preparado
            }
    
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC); // Devuelve un array asociativo con los resultados
        } catch (Exception $e) {
            error_log("Error al obtener empleados: " . $e->getMessage());
            return [];
        }
    } 
    
    
    public function obtenerEmpleadoPorId($id) {
        $query = "SELECT * FROM t_empleado WHERE id_empleado = '{$id}'";
        $result = $this->conexion->query($query);
        return $result->fetch_assoc();
    }

    public function actualizarEmpleado($id_empleado, $nombre_empleado, $dui_empleado, $fnacimiento_empleado, $direccion_empleado, $telmovil_empleado, $correo_empleado, $cargo) {
        $query = "UPDATE t_empleado SET 
                  nombre_empleado = '{$nombre_empleado}', dui_empleado = '{$dui_empleado}', fnacimiento_empleado = '{$fnacimiento_empleado}', direccion_empleado = '{$direccion_empleado}', 
                  telmovil_empleado = '{$telmovil_empleado}', correo_empleado = '{$correo_empleado}', t_cargo_empleado_id_cargo_empleado = '{$cargo}'
                  WHERE id_empleado = '{$id_empleado}'";
        return $this->conexion->query($query);
    }

    // Método para desactivar un empleado en lugar de eliminarlo
    public function desactivarEmpleado($id) {
        // Verificar si el empleado está asociado a otras tablas
        $queryCompra = "SELECT COUNT(*) as total FROM t_compra WHERE t_empleado_id_empleado = '{$id}'";
        $resultCompra = $this->conexion->query($queryCompra);
        $dataCompra = $resultCompra->fetch_assoc();

        $queryVenta = "SELECT COUNT(*) as total FROM t_venta WHERE t_empleado_id_empleado = '{$id}'";
        $resultVenta = $this->conexion->query($queryVenta);
        $dataVenta = $resultVenta->fetch_assoc();

        $queryUsuario = "SELECT COUNT(*) as total FROM t_usuario WHERE t_empleado_id_empleado = '{$id}'";
        $resultUsuario = $this->conexion->query($queryUsuario);
        $dataUsuario = $resultUsuario->fetch_assoc();

        // Validar si existen relaciones
        if ($dataCompra['total'] > 0 || $dataVenta['total'] > 0 || $dataUsuario['total'] > 0) {
            // Actualizar el estado del empleado a "desactivado" en lugar de eliminarlo
            $query = "UPDATE t_empleado SET estado_empleado = 'desactivado' WHERE id_empleado = '{$id}'";
            $this->conexion->query($query);
            return ['success' => true, 'message' => 'Empleado desactivado con éxito'];
        } else {
            // Si no tiene relaciones, se puede eliminar directamente
            try {
                $query = "DELETE FROM t_empleado WHERE id_empleado = '{$id}'";
                $this->conexion->query($query);
                return ['success' => true, 'message' => 'Empleado eliminado con éxito'];
            } catch (mysqli_sql_exception $e) {
                return ['success' => false, 'message' => 'Error al eliminar el empleado: ' . $e->getMessage()];
            }
        }
    }

    // Función para verificar si el ID de empleado ya existe
    public function verificarId($id_empleado) {
        $query = "SELECT COUNT(*) as total FROM t_empleado WHERE id_empleado = '{$id_empleado}'";
        $result = $this->conexion->query($query);
        $data = $result->fetch_assoc();
        return $data['total'] > 0; // Retorna verdadero si el ID ya existe
    }
} 
