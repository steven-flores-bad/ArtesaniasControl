<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/../../models/db.class.php";

// Crear una instancia de BaseDeDatos y conectar
$db = new BaseDeDatos();
if (!$db->conectar()) {
    die("Error al conectar con la base de datos");
}

// Inicializa el array de respuesta
$response = [
    'productos_stock' => 0,
    'ventas_recientes' => 0,
];

// Consulta para contar el total de productos registrados
$productosStockQuery = "SELECT SUM(existencia_producto) AS total_unidades FROM t_producto WHERE existencia_producto > 0";
$productosStockResult = $db->executeQuery($productosStockQuery);
if (!empty($productosStockResult)) {
    $response['productos_stock'] = $productosStockResult[0]['total_unidades'] ?? 0;
}

// Consulta para contar las ventas totales
$ventasTotalesQuery = "
    SELECT COUNT(*) AS ventas_totales 
    FROM t_venta
";
$ventasTotalesResult = $db->executeQuery($ventasTotalesQuery);

if (!empty($ventasTotalesResult)) {
    $response['ventas_totales'] = (int) $ventasTotalesResult[0]['ventas_totales'];
} else {
    $response['ventas_totales'] = 0; 
}

// Devuelve la respuesta en formato JSON
header('Content-Type: application/json');
echo json_encode($response);
