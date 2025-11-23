<?php
require_once "app/models/db.class.php";

class DetalleVenta extends BaseDeDatos 
{
    public function __construct() 
    {
        parent::conectar();
    }

    public function getAllDetalleVentas() 
    {
        return $this->executeQuery("
            SELECT 
                dv.cod_det_venta, 
                dv.cantidad_det_venta, 
                dv.precio_det_venta, 
                dv.descuento_aplicado, 
                CONCAT(p.id_producto, ' - ', p.nombre_producto) AS producto, 
                dv.t_venta_id_venta
            FROM 
                t_detalle_venta dv
            JOIN 
                t_producto p ON dv.t_producto_id_producto = p.id_producto
            ORDER BY 
                dv.cod_det_venta
        ");
    }

    // Guardar múltiples detalles de venta usando procedimiento almacenado
    public function save($fecha, $total, $cliente, $empleado, $detalles)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        // Agregar la hora actual a la fecha proporcionada
        $fechaHora = $fecha . " " . date("H:i:s");

        // Convertir los detalles a JSON
        $detallesJson = json_encode($detalles);

        // Armar la consulta al procedimiento
        $sql = "CALL InsertarDetallesVenta('$fechaHora', $total, $cliente, '$empleado', '$detallesJson')";

        try {
            return $this->executeInsert($sql); // Suponiendo que esta ejecuta procedimientos
        } catch (Exception $e) {
            return false;
        }
    }

    // Obtener las ventas y verificar si ya tienen detalles asociados
    public function getVentasWithAssociationStatus() 
    {
        return $this->executeQuery("
            SELECT 
                v.id_venta, 
                v.fecha_venta, 
                v.total_venta,
                EXISTS (
                    SELECT 1 
                    FROM t_detalle_venta dv 
                    WHERE dv.t_venta_id_venta = v.id_venta
                ) AS isAssociated
            FROM t_venta v
        ");
    }
    
    public function updateDetalleVenta($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        $sql = "
            UPDATE t_detalle_venta SET
                cantidad_det_venta = '{$data["cantidad_det_venta"]}',
                precio_det_venta = '{$data["precio_det_venta"]}',
                descuento_aplicado = '{$data["descuento_aplicado"]}',
                t_producto_id_producto = '{$data["t_producto_id_producto"]}'
            WHERE cod_det_venta = '{$data["cod_det_venta"]}'
        ";

        return $this->executeUpdate($sql);
    }        

    // Obtener el total de una venta específica
    public function getTotalVentaById($id_venta) 
    {
        return $this->executeQuery("
            SELECT total_venta 
            FROM t_venta 
            WHERE id_venta = '{$id_venta}'
        ");
    }

    // Obtener un detalle específico
    public function getDetalleVentaById($cod_det_venta)
    {
        return $this->executeQuery("
            SELECT *
            FROM t_detalle_venta
            WHERE cod_det_venta = '{$cod_det_venta}'
        ");
    }

    public function getAllProductos() 
    {
        return $this->executeQuery("
            SELECT id_producto, nombre_producto 
            FROM t_producto
            ORDER BY nombre_producto
        ");
    }

    public function getDetalleVentaReport($idProducto, $idVenta, $mes)
    {
        $condicion = "";

        if ($idProducto != 0) {
            $condicion .= " AND t_producto_id_producto='{$idProducto}'";
        }
        if ($idVenta != 0) {
            $condicion .= " AND t_venta_id_venta='{$idVenta}'";
        }
        if ($mes != 0) {
            $condicion .= " AND MONTH(fecha_venta)='{$mes}'";
        }

        return $this->executeQuery("
            SELECT
                dv.cod_det_venta,
                dv.cantidad_det_venta,
                dv.precio_det_venta,
                dv.descuento_aplicado,
                p.nombre_producto,
                v.id_venta,
                v.fecha_venta
            FROM t_detalle_venta dv
            JOIN t_producto p ON dv.t_producto_id_producto = p.id_producto
            JOIN t_venta v ON dv.t_venta_id_venta = v.id_venta
            WHERE 1=1 {$condicion}
            ORDER BY dv.cod_det_venta;
        ");
    }    
    public function validarExistenciaProducto($idProducto, $cantidadSolicitada)
    {
        $sql = "SELECT existencia_producto FROM t_producto WHERE id_producto = '$idProducto'";
        $resultado = $this->executeQuery($sql);

        if (empty($resultado)) {
            return ['success' => false, 'msg' => "Producto con ID $idProducto no encontrado."];
        }

        $existencia = intval($resultado[0]['existencia_producto']);

        if ($cantidadSolicitada > $existencia) {
            return ['success' => false, 'msg' => "Solo hay $existencia unidades disponibles del producto $idProducto."];
        }

        return ['success' => true];
    }
    public function validarExistenciaAlActualizar($idDetalle, $nuevoIdProducto, $nuevaCantidad)
    {
        // Obtener la cantidad actual del detalle
        $detalle = $this->executeQuery("SELECT cantidad_det_venta FROM t_detalle_venta WHERE cod_det_venta = '$idDetalle'");
        if (empty($detalle)) {
            return ['success' => false, 'msg' => "Detalle con código $idDetalle no encontrado."];
        }

        $cantidadAnterior = intval($detalle[0]['cantidad_det_venta']);

        // Obtener la existencia actual del producto
        $producto = $this->executeQuery("SELECT existencia_producto FROM t_producto WHERE id_producto = '$nuevoIdProducto'");
        if (empty($producto)) {
            return ['success' => false, 'msg' => "Producto con ID $nuevoIdProducto no encontrado."];
        }

        $existencia = intval($producto[0]['existencia_producto']);

        // Calcular si hay suficiente para cubrir el incremento
        $diferencia = $nuevaCantidad - $cantidadAnterior;

        if ($diferencia > $existencia) {
            return ['success' => false, 'msg' => "No hay suficiente existencia para actualizar. Solo hay $existencia unidades disponibles del producto $nuevoIdProducto."];
        }

        return ['success' => true];
    }
}
?>
