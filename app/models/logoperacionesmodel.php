<?php
require_once "app/models/db.class.php";

class Operaciones extends BaseDeDatos 
{
    public function __construct() 
    {
        parent::conectar();
    }

    public function getAllLogs() 
    {
        return $this->executeQuery("
            SELECT 
                id_log,
                CASE tabla_afectada
                    WHEN 't_cliente' THEN 'Clientes'
                    WHEN 't_proveedor' THEN 'Proveedores'
                    WHEN 't_tipolinproducto' THEN 'Linea de Productos'
                    WHEN 't_producto' THEN 'Productos'
                    WHEN 't_compra' THEN 'Compras'
                    WHEN 't_detalle_compra' THEN 'Detalles de Compra'
                    WHEN 't_venta' THEN 'Ventas'
                    WHEN 't_detalle_venta' THEN 'Detalles de Venta'
                    ELSE tabla_afectada
                END AS tabla_afectada,
                id_registro_afectado,
                tipo_operacion,
                datos_anteriores,
                datos_nuevos,
                DATE_FORMAT(fecha_operacion, '%d/%m/%Y %H:%i:%s') AS fecha_operacion,
                usuario
            FROM log_operaciones
            ORDER BY fecha_operacion DESC
        ");
    }
}
