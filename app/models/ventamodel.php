<?php
require_once "app/models/db.class.php";

class Venta extends BaseDeDatos {
    // Constructor para conectar a la base de datos
    public function __construct() {
        parent::conectar();
    }

    // Obtener todas las ventas
    public function getAllVentas() {
        return $this->executeQuery("
            SELECT 
                v.id_venta, 
                v.fecha_venta, 
                v.total_venta, 
                v.t_cliente_id_cliente, 
                c.nombre_cliente, 
                v.t_empleado_id_empleado, 
                e.nombre_empleado
            FROM 
                t_venta v
            LEFT JOIN 
                t_cliente c ON v.t_cliente_id_cliente = c.id_cliente
            JOIN 
                t_empleado e ON v.t_empleado_id_empleado = e.id_empleado
            ORDER BY 
                v.fecha_venta DESC
        ");
    }
    

    // Guardar una nueva venta
    public function saveVenta($data) {
        $fecha_venta = $data["fecha_venta"] . " " . date("H:i:s");

        // Verificar si t_cliente_id_cliente está definido y no está vacío
        $t_cliente_id_cliente = isset($data["t_cliente_id_cliente"]) && !empty($data["t_cliente_id_cliente"]) 
        ? "'{$data["t_cliente_id_cliente"]}'" 
        : "NULL";

        return $this->executeInsert("
            INSERT INTO t_venta SET
            fecha_venta = '{$fecha_venta}',
            total_venta = '{$data["total_venta"]}',
            t_cliente_id_cliente = {$t_cliente_id_cliente},
            t_empleado_id_empleado = '{$data["t_empleado_id_empleado"]}'
        ");
    }

    public function updateVenta($data) {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        $cliente = !empty($data["t_cliente_id_cliente"]) ? "'{$data["t_cliente_id_cliente"]}'" : "NULL";
    
        return $this->executeUpdate("
            UPDATE t_venta SET
            fecha_venta = '{$data["fecha_venta"]}',
            total_venta = '{$data["total_venta"]}',
            t_cliente_id_cliente = $cliente,
            t_empleado_id_empleado = '{$data["t_empleado_id_empleado"]}'
            WHERE id_venta = '{$data["id_venta"]}'
        ");
    }
    

    // Eliminar una venta por ID
    public function deleteVenta($id) {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeDelete("
            DELETE FROM t_venta 
            WHERE id_venta = '{$id}'
        ");
    }

    // Obtener una venta por su ID
    public function getVentaById($id) {
        return $this->executeQuery("
            SELECT id_venta, fecha_venta, total_venta, t_cliente_id_cliente, t_empleado_id_empleado
            FROM t_venta
            WHERE id_venta = '{$id}'
        ");
    }

    // Obtener todos los clientes
    public function getAllClientes() {
        return $this->executeQuery("
            SELECT id_cliente, nombre_cliente 
            FROM t_cliente
            ORDER BY nombre_cliente ASC
        ");
    }

    // Obtener todos los empleados
    public function getAllEmpleados() {
        return $this->executeQuery("
            SELECT id_empleado, nombre_empleado 
            FROM t_empleado
            ORDER BY nombre_empleado ASC
        ");
    }

    // Obtener reportes de ventas con filtros dinámicos
    public function getVentasReport($idCliente, $idEmpleado, $mes)
    {
        $condicion = "1=1";
    
        if ($idCliente != "0") {
            $condicion .= " AND t_cliente_id_cliente='{$idCliente}'";
        }
        if ($idEmpleado != "0") {
            $condicion .= " AND t_empleado_id_empleado='{$idEmpleado}'";
        }
        if ($mes != "0") {
            $condicion .= " AND MONTH(fecha_venta)='{$mes}'";
        }
    
        return $this->executeQuery("
            SELECT
                v.id_venta,
                v.fecha_venta,
                v.total_venta,
                v.t_cliente_id_cliente,
                c.nombre_cliente,
                v.t_empleado_id_empleado,
                e.nombre_empleado
            FROM 
                t_venta v
            LEFT JOIN 
                t_cliente c ON v.t_cliente_id_cliente = c.id_cliente
            JOIN 
                t_empleado e ON v.t_empleado_id_empleado = e.id_empleado
            WHERE {$condicion}
            ORDER BY v.fecha_venta DESC
        ");
    }    
}
