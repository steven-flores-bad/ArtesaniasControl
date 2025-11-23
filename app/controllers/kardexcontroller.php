<?php
require_once "app/models/kardexmodel.php";
require_once "vendor/autoload.php";

class KardexController extends Controller
{
    private $kardex;

    public function __construct($parametro)
    {
        $this->kardex = new Kardex();
        parent::__construct("kardex", $parametro, true);
    }

    // Cargar vista
    public function reporte()
    {
        $this->view->render("reportekardex");
    }

    // Generar reporte PDF
    public function getReport()
    {
        $producto = $_GET['producto'] ?? "";
        $fechaInicio = $_GET['fecha_inicio'] ?? null;
        $fechaFin = $_GET['fecha_fin'] ?? null;

        $records = $this->kardex->getMovimientosKardex($producto, $fechaInicio, $fechaFin);

        if (empty($records)) {
            echo "No se encontraron movimientos para los filtros aplicados.";
            return;
        }

        // Encabezado
        $htmlHeader = "
            <div style='text-align: center; font-family: Georgia, serif; color: #2e2e2e;'>
                <h1>ARTESANÍAS ADELITA</h1>
                <h2>Reporte de Movimientos de KARDEX</h2>
                <hr>
            </div>
        ";

        // Estilo tabla
        $tableStyle = "
            <style>
                table {
                    width: 100%;
                    border-collapse: collapse;
                    font-family: Georgia, serif;
                }
                thead {
                    background-color: #a47963;
                    color: #fff;
                    text-align: center;
                }
                tbody tr:nth-child(odd) {
                    background-color: #f5f5f5;
                }
                tbody tr:nth-child(even) {
                    background-color: #e0dcdc;
                }
                th, td {
                    padding: 8px;
                    border: 1px solid #ccc;
                    text-align: center;
                }
            </style>
        ";

        // Contenido tabla
        $html = "$tableStyle<table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Código Detalle</th>
                    <th>Cantidad</th>
                    <th>ID Producto</th>
                    <th>Nombre Producto</th>
                    <th>Existencia Acumulada</th>
                </tr>
            </thead>
            <tbody>";

        // Obtener existencia inicial antes del rango de fechas
        $existencia = $this->kardex->getStockInicial($producto, $fechaInicio);
        // Fila de stock inicial (opcional visualmente)

        $fechaInicioFormatted = date('d/m/Y', strtotime($fechaInicio));

        $html .= "
            <tr style='font-weight:bold; background-color:#d9edf7;'>
                <td colspan='6'>Stock acumulado antes del {$fechaInicioFormatted}</td>
                <td>{$existencia}</td>
            </tr>
        ";
        // Recorremos los movimientos para actualizar existencia acumulada
        foreach ($records as $r) {
            $cantidad = intval($r['cantidad']);
            $tipo = $r['tipo'];

            if ($tipo === 'Entrada') {
                $existencia += $cantidad;
            } else if ($tipo === 'Salida') {
                $existencia -= $cantidad;
            }

            // Convertir fecha al formato d/m/Y H:i:s
            $fechaFormateada = date('d/m/Y H:i:s', strtotime($r['fecha']));

            $html .= "
                <tr>
                    <td>{$fechaFormateada}</td>
                    <td>{$tipo}</td>
                    <td>{$r['cod_detalle']}</td>
                    <td>{$cantidad}</td>
                    <td>{$r['id_producto']}</td>
                    <td>{$r['nombre_producto']}</td>
                    <td>{$existencia}</td>
                </tr>
            ";
        }
        // Calcular los movimientos posteriores
        $stockPosterior = $this->kardex->getStockPosterior($producto, $fechaFin);

        // Sumamos o restamos al stock acumulado para obtener el stock final
        $stockFinalCompleto = $existencia + $stockPosterior;

        $fechaFinFormatted = date('d/m/Y', strtotime($fechaFin));

        // Mostrar la fila de stock final después del rango
        $html .= "
            <tr style='font-weight:bold; background-color:#d9edf7;'>
                <td colspan='6'>Stock acumulado después del {$fechaFinFormatted}</td>
                <td>" . abs($stockPosterior) . "</td>
            </tr>
        ";
        // Cerrar la tabla correctamente
        $html .= "</tbody></table>";

        // Crear PDF con mPDF
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'Letter',
            'orientation' => 'P'
        ]);

        $mpdf->WriteHTML($htmlHeader . $html);
        $mpdf->Output();
    }
}
