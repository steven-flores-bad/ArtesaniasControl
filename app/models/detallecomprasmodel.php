<?php
require_once "app/models/db.class.php";

class Detallecompras extends BaseDeDatos
{
    // Constructor para conectar a la base de datos
    public function __construct() 
    {
        parent::conectar();
    }

    /////////////////////////////////// Obtener todos los detalles de las compras
    public function getAll() 
    {
        return $this->executeQuery("
            SELECT cod_det_compra, cantidad_det_compra, precio_det_compra,
            t_producto_id_producto, t_compra_id_compra, nombre_producto
            FROM t_detalle_compra
            INNER JOIN t_producto ON t_producto_id_producto = id_producto
            ORDER BY cod_det_compra
        ");
    }

    public function getComprasWithAssociationStatus() 
    {
        return $this->executeQuery("
            SELECT 
                c.id_compra, 
                c.fecha_compra, 
                c.total_compra,
                EXISTS (
                    SELECT 1 
                    FROM t_detalle_compra dc 
                    WHERE dc.t_compra_id_compra = c.id_compra
                ) AS isAssociated
            FROM t_compra c
        ");
    }
    
    public function getTotalCompraById($id_compra) {
        return $this->executeQuery("
            SELECT total_compra 
            FROM t_compra 
            WHERE id_compra = '{$id_compra}'
        ");
    }

    ////////////////////////////////////////////////////////////////////////////////////////
   //CAMBIOS QUE SE HAN HECHO EN EL MODELO 
    public function getProductos() {
        return $this->executeQuery("SELECT id_producto, nombre_producto FROM t_producto");
    }

    public function getCompras() {
        return $this->executeQuery("SELECT id_compra, fecha_compra FROM t_compra");
    }

    ///////////////////////////////////////////////////////////////
    // Guardar múltiples detalles de compra usando el procedimiento almacenado
    public function save($fecha, $total, $proveedor, $empleado, $detalles)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        // Agregar la hora actual a la fecha proporcionada
        $fechaHora = $fecha . " " . date("H:i:s");

        // Convertir los detalles a JSON
        $detallesJson = json_encode($detalles);

        // Armar la consulta al procedimiento
        $sql = "CALL InsertarDetallesCompra('$fechaHora', $total, '$proveedor', '$empleado', '$detallesJson')";

        try {
            return $this->executeInsert($sql); // Suponiendo que esta ejecuta procedimientos
        } catch (Exception $e) {
            return false;
        }
    }
    ///////////////////////////////////////////////////////////////
    // Obtener un detalle de compra por su id
    public function getOneDetallecompra($id)
    {
        return $this->executeQuery("
            SELECT cod_det_compra, cantidad_det_compra, precio_det_compra, t_producto_id_producto, t_compra_id_compra
            FROM t_detalle_compra
            WHERE cod_det_compra = '{$id}'
        ");
    }

    ///////////////////////////////////////////////////////////////
    // Actualizar un detalle de compra
    public function update($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            UPDATE t_detalle_compra SET
            cantidad_det_compra = '{$data["cantidad_det_compra"]}',
            precio_det_compra = '{$data["precio_det_compra"]}',
            t_producto_id_producto = '{$data["t_producto_id_producto"]}',
            t_compra_id_compra = '{$data["t_compra_id_compra"]}'
            WHERE cod_det_compra = {$data["cod_det_compra"]}
        ");
    }

    ///////////////////////////////////////////////////////////////
    // Eliminar un detalle de compra por su id
    public function deleteDetalleCompra($id)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            DELETE FROM t_detalle_compra 
            WHERE cod_det_compra = '{$id}'
        ");
    }
/////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////
    public function getDetalleCompraReport($idProducto, $idCompra, $mes, $fechaInicio = '', $fechaFin = '')
    {
        $condiciones = [];

        if ($idProducto !== "0") {
            $condiciones[] = "p.id_producto = '$idProducto'";
        }

        if ($idCompra !== "0") {
            $condiciones[] = "c.id_compra = $idCompra";
        }

        if ($mes !== "0") {
            $condiciones[] = "MONTH(c.fecha_compra) = $mes";
        }

        if (!empty($fechaInicio) && !empty($fechaFin)) {
            $condiciones[] = "c.fecha_compra BETWEEN '$fechaInicio 00:00:00' AND '$fechaFin 23:59:59'";
        }

        $where = (count($condiciones) > 0)
            ? "WHERE " . implode(" AND ", $condiciones)
            : "";

        return $this->executeQuery("
            SELECT 
                dc.cod_det_compra,
                dc.cantidad_det_compra,
                dc.precio_det_compra,
                p.id_producto,
                p.nombre_producto,
                c.id_compra,
                c.fecha_compra
            FROM t_detalle_compra dc
            INNER JOIN t_producto p ON dc.t_producto_id_producto = p.id_producto
            INNER JOIN t_compra c ON dc.t_compra_id_compra = c.id_compra
            $where
        ");
    }
}
