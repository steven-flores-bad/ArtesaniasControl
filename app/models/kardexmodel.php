<?php
require_once "app/models/db.class.php";

class Kardex extends BaseDeDatos
{
    public function __construct()
    {
        parent::conectar();
    }

    public function getStockInicial($producto, $fechaInicio)
    {
        $fechaLimite = $fechaInicio . " 00:00:00";

        $sql = "
            SELECT
                SUM(entrada) - SUM(salida) AS stock_inicial
            FROM (
                SELECT
                    dc.t_producto_id_producto AS id_producto,
                    SUM(dc.cantidad_det_compra) AS entrada,
                    0 AS salida
                FROM t_detalle_compra dc
                JOIN t_compra c ON dc.t_compra_id_compra = c.id_compra
                WHERE dc.t_producto_id_producto = '{$producto}'
                AND c.fecha_compra < '{$fechaLimite}'

                UNION ALL

                SELECT
                    dv.t_producto_id_producto AS id_producto,
                    0 AS entrada,
                    SUM(dv.cantidad_det_venta) AS salida
                FROM t_detalle_venta dv
                JOIN t_venta v ON dv.t_venta_id_venta = v.id_venta
                WHERE dv.t_producto_id_producto = '{$producto}'
                AND v.fecha_venta < '{$fechaLimite}'
            ) AS historial
        ";

        $resultado = $this->executeQuery($sql);
        return intval($resultado[0]['stock_inicial'] ?? 0);
    }


    /**
     * Obtener movimientos del KARDEX por producto y rango de fechas
     */
    public function getMovimientosKardex($producto, $fechaInicio, $fechaFin)
    {
        $condicionProductoCompra = "";
        $condicionProductoVenta = "";
        $condicionFechaCompra = "";
        $condicionFechaVenta = "";

        if (!empty($producto)) {
            $condicionProductoCompra .= " AND p.id_producto = '{$producto}'";
            $condicionProductoVenta .= " AND p.id_producto = '{$producto}'";
        }

        if (!empty($fechaInicio) && !empty($fechaFin)) {
            $fechaInicio .= " 00:00:00";
            $fechaFin .= " 23:59:59";
            $condicionFechaCompra .= " AND c.fecha_compra BETWEEN '{$fechaInicio}' AND '{$fechaFin}'";
            $condicionFechaVenta .= " AND v.fecha_venta BETWEEN '{$fechaInicio}' AND '{$fechaFin}'";
        }

        $sql = "
            SELECT * FROM (
                SELECT 
                    dc.cod_det_compra AS cod_detalle,
                    dc.cantidad_det_compra AS cantidad,
                    c.fecha_compra AS fecha,
                    'Entrada' AS tipo,
                    dc.t_producto_id_producto AS id_producto,
                    p.nombre_producto
                FROM t_detalle_compra dc
                JOIN t_compra c ON dc.t_compra_id_compra = c.id_compra
                JOIN t_producto p ON dc.t_producto_id_producto = p.id_producto
                WHERE 1=1 $condicionProductoCompra $condicionFechaCompra

                UNION ALL

                SELECT 
                    dv.cod_det_venta AS cod_detalle,
                    dv.cantidad_det_venta AS cantidad,
                    v.fecha_venta AS fecha,
                    'Salida' AS tipo,
                    dv.t_producto_id_producto AS id_producto,
                    p.nombre_producto
                FROM t_detalle_venta dv
                JOIN t_venta v ON dv.t_venta_id_venta = v.id_venta
                JOIN t_producto p ON dv.t_producto_id_producto = p.id_producto
                WHERE 1=1 $condicionProductoVenta $condicionFechaVenta
            ) AS movimientos
            ORDER BY fecha ASC
        ";

        return $this->executeQuery($sql);
    }
    public function getStockPosterior($id_producto, $fechaFin)
    {
        $fechaLimite = $fechaFin . " 23:59:59";

        $sql = "
            SELECT tipo, cantidad FROM (
                SELECT 
                    'Entrada' AS tipo,
                    dc.cantidad_det_compra AS cantidad,
                    c.fecha_compra AS fecha
                FROM t_detalle_compra dc
                JOIN t_compra c ON dc.t_compra_id_compra = c.id_compra
                WHERE dc.t_producto_id_producto = '$id_producto' AND c.fecha_compra > '$fechaLimite'

                UNION ALL

                SELECT 
                    'Salida' AS tipo,
                    dv.cantidad_det_venta AS cantidad,
                    v.fecha_venta AS fecha
                FROM t_detalle_venta dv
                JOIN t_venta v ON dv.t_venta_id_venta = v.id_venta
                WHERE dv.t_producto_id_producto = '$id_producto' AND v.fecha_venta > '$fechaLimite'
            ) AS posteriores
        ";
        $result = $this->executeQuery($sql);
        $total = 0;
        foreach ($result as $row) {
            $cantidad = intval($row['cantidad']);
            $total += ($row['tipo'] === 'Entrada') ? $cantidad : -$cantidad;
        }
        return $total;
    }
}
