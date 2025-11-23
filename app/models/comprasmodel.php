<?php
require_once "app/models/db.class.php";

class Compras extends BaseDeDatos 
{
    // Constructor para conectar a la base de datos
    public function __construct()
    {
        parent::conectar();
    }
    /////////////Bloque necesario para poder obtener los empleados y cargarlo dinamicamente en el formulario de compras
    /////////////Es decir poder indicar que empleado es el que esta registrando la compra a cierto proveedor
    public function get_All()
    {
        return $this->executeQuery("
            SELECT id_empleado, nombre_empleado, dui_empleado, fnacimiento_empleado, direccion_empleado,
            telmovil_empleado, correo_empleado, t_cargo_empleado_id_cargo_empleado
            FROM t_empleado
            ORDER BY nombre_empleado
        ");
    }
    /////////////////////////////////// Obtener todas las compras
    public function getAll() 
    {
        return $this->executeQuery("
            SELECT
            id_compra,
            DATE_FORMAT(fecha_compra, '%d-%m-%Y %H:%i:%s') AS fecha_compra,
            total_compra,
            t_proveedor_id_proveedor,
            t_empleado_id_empleado,
            t_proveedor.identificador_unico,
            t_proveedor.nombre_proveedor,
            t_empleado.nombre_empleado
            FROM t_compra
            JOIN t_proveedor ON t_compra.t_proveedor_id_proveedor = t_proveedor.id_proveedor
            JOIN t_empleado ON t_compra.t_empleado_id_empleado = t_empleado.id_empleado
            ORDER BY fecha_compra

        ");
    }
    ///////////////////////////////////////////////////////////////
    // Obtener una compra por su ID
    public function getOneCompra($id)
    {
        return $this->executeQuery("
            SELECT id_compra, fecha_compra, total_compra, t_proveedor_id_proveedor, t_empleado_id_empleado 
            FROM t_compra
            WHERE id_compra = '{$id}'
        ");
    }
    ////////////////////////////POSTGRES.AI_para diseno de bases de datos///////////////////////////////////
    public function update($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        $fecha_compra = $data["fecha_compra"] . " " . date("H:i:s");
        
        return $this->executeInsert("
            UPDATE t_compra SET
            fecha_compra = '{$fecha_compra}',
            total_compra = '{$data["total_compra"]}',
            t_proveedor_id_proveedor = '{$data["t_proveedor_id_proveedor"]}',
            t_empleado_id_empleado = '{$data["t_empleado_id_empleado"]}'
            WHERE id_compra = {$data["id_compra"]}
        ");
    }
    ////////////////////////////////////////////////////////////////
    public function deleteCompra($id)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            DELETE FROM t_compra WHERE id_compra = '{$id}'
        ");
    }
    public function getComprasReport($idproveedor, $idempleado, $fechaInicio = null, $fechaFin = null)
    {
        $condicion = "";
    
        // Filtros dinámicos
        if ($idproveedor != "0") {
            $condicion .= " AND t_proveedor_id_proveedor = '{$idproveedor}'";
        }
        if ($idempleado != "0") {
            $condicion .= " AND t_empleado_id_empleado = '{$idempleado}'";
        }
        if ($fechaInicio && $fechaFin) {
            $fechaInicio .= " 00:00:00";
            $fechaFin .= " 23:59:59";
            // Validar que ambas fechas estén presentes para filtrar por rango
            $condicion .= " AND fecha_compra BETWEEN '{$fechaInicio}' AND '{$fechaFin}'";
        }
    
        // Consulta SQL
        return $this->executeQuery("
            SELECT
                id_compra, 
                DATE_FORMAT(fecha_compra, '%d-%m-%Y %H:%i:%s') AS fecha_compra,
                total_compra, 
                t_proveedor_id_proveedor,
                identificador_unico,
                nombre_proveedor,
                t_empleado_id_empleado,
                nombre_empleado,
                cantidad_det_compra,
                precio_det_compra
            FROM t_compra
            JOIN t_detalle_compra ON id_compra = t_compra_id_compra
            JOIN t_proveedor ON t_proveedor_id_proveedor = id_proveedor
            JOIN t_empleado ON t_empleado_id_empleado = id_empleado
            WHERE 1=1 {$condicion}
            ORDER BY id_compra;
        ");
    }
}
