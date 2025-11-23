<?php
require_once "app/models/db.class.php";

class CargoEmpleado extends BaseDeDatos {

    public function __construct() {
        parent::conectar(); 
    }

    // Método para crear un nuevo cargo COMENTARIO AGREGADO DESDE GITHUB
    public function crearCargo($id, $nombre, $descripcion) {
        $query = "INSERT INTO t_cargo_empleado (id_cargo_empleado, nombre_cargo_empleado, descripcion_cargo_empleado) 
                  VALUES ('{$id}', '{$nombre}', '{$descripcion}')";
        return $this->conexion->query($query);
    }

    // Método para verificar si el ID del cargo ya existe
    public function idExiste($id_cargo_empleado) {
        $query = "SELECT COUNT(*) as total FROM t_cargo_empleado WHERE id_cargo_empleado = '{$id_cargo_empleado}'";
        $result = $this->conexion->query($query);
        $data = $result->fetch_assoc();
        return $data['total'] > 0; // Retorna true si el ID ya existe, de lo contrario false
    }
    

    // Método para obtener todos los cargos
    public function obtenerCargos() {
        $query = "SELECT * FROM t_cargo_empleado";
        $result = $this->conexion->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Método para obtener un cargo por su ID
    public function obtenerCargoPorId($id) {
        $query = "SELECT * FROM t_cargo_empleado WHERE id_cargo_empleado = '{$id}'";
        $result = $this->conexion->query($query);
        return $result->fetch_assoc();
    }

    // Método para actualizar un cargo
    public function actualizarCargo($id, $nombre, $descripcion) {
        $query = "UPDATE t_cargo_empleado 
                  SET nombre_cargo_empleado = '{$nombre}', descripcion_cargo_empleado = '{$descripcion}' 
                  WHERE id_cargo_empleado = '{$id}'";
        return $this->conexion->query($query);
    }

    // Método para eliminar un cargo
    // Método para eliminar un cargo
    public function Eliminar($id) {
        try {
            $query = "DELETE FROM t_cargo_empleado WHERE id_cargo_empleado = '{$id}'";
            $this->conexion->query($query);
            return ['success' => true, 'message' => 'Cargo eliminado con éxito'];
        } catch (mysqli_sql_exception $e) {
            // Verifica si el error es de restricción de clave foránea (código de error 1451)
            if ($e->getCode() == 1451) {
                return [
                    'success' => false, 
                    'message' => 'No se puede eliminar este cargo porque está asociado a uno o más empleados. Elimina primero los empleados relacionados.'
                ];
            } else {
                // Devuelve cualquier otro mensaje de error para ayudar en la depuración
                return [
                    'success' => false, 
                    'message' => 'Error al eliminar el cargo: ' . $e->getMessage()
                ];
            }
        }
    }
    
    
public function verificarId($id_cargo_empleado) {
    $query = "SELECT COUNT(*) as total FROM t_cargo_empleado WHERE id_cargo_empleado = '{$id_cargo_empleado}'";
    $result = $this->conexion->query($query);
    $data = $result->fetch_assoc();
    return $data['total'] > 0; // Retorna verdadero si el ID ya existe
}

}
