
<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../models/db.class.php');

// Instanciar la base de datos y conectar
$db = new BaseDeDatos();
if (!$db->conectar()) {
    echo json_encode(["error" => "No se pudo conectar a la base de datos"]);
    exit;
}

try {
    // 📊 **Gráfico de Barras** (Productos en Stock por Categoría)
    $barData = $db->executeQuery("
    SELECT tp.nombre_linproducto AS categoria, 
       SUM(p.existencia_producto) AS cantidad
        FROM t_producto p
        JOIN t_tipolinproducto tp ON p.t_tipolinproducto_cod_tipolinproducto = tp.cod_tipolinproducto
        GROUP BY tp.nombre_linproducto;
    ");

    // 🥧 **Gráfico de Pastel** (Distribución de Ventas por Categoría)
    $pieData = $db->executeQuery("
        

    SELECT 
    tp.nombre_linproducto AS categoria, 
    IFNULL(SUM(dv.cantidad_det_venta), 0) AS total_vendidos
FROM t_tipolinproducto tp
LEFT JOIN t_producto p ON tp.cod_tipolinproducto = p.t_tipolinproducto_cod_tipolinproducto
LEFT JOIN t_detalle_venta dv ON p.id_producto = dv.t_producto_id_producto
GROUP BY tp.nombre_linproducto


    ");




    

    // 📈 **Gráfico de Líneas** (Tendencia de Ventas Mensuales)
    $lineData = $db->executeQuery("
       SELECT MONTH(t_venta.fecha_venta) AS mes, 
       SUM(t_venta.total_venta) AS ventas 
FROM t_venta 
GROUP BY mes
ORDER BY mes

    ");
/// Grafica de top 5
    $top5 = $db->executeQuery("
    SELECT p.nombre_producto, SUM(dv.cantidad_det_venta) AS total_vendido
    FROM t_detalle_venta dv
    INNER JOIN t_producto p ON dv.t_producto_id_producto = p.id_producto
    INNER JOIN t_venta v ON dv.t_venta_id_venta = v.id_venta
    WHERE MONTH(v.fecha_venta) = MONTH(CURRENT_DATE()) 
      AND YEAR(v.fecha_venta) = YEAR(CURRENT_DATE())
    GROUP BY p.nombre_producto
    ORDER BY total_vendido DESC
    LIMIT 5
");


    // 📡 **Devolver datos en JSON**
    echo json_encode([
        "bar" => $barData,
        "pie" => $pieData,
        "line" => $lineData,
        'top5' => $top5
    ]);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
