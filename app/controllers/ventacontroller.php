<?php
include_once "app/models/ventamodel.php";
include_once "vendor/autoload.php";

class VentaController extends Controller 
{
    private $venta;

    // Constructor
    public function __construct($parametro)
    {
        $this->venta = new Venta();
        parent::__construct("venta", $parametro, true);
    }

    // Obtener todas las ventas
    public function getAllVentas() {
        $records = $this->venta->getAllVentas();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }
    
///////////////////////////////////////////////////////////////////////////////////////////////
    // Guardar o actualizar una venta
  // Guardar o actualizar una venta
    //cambio con permisos
    public function saveVenta() 
    {
        $totalVenta = floatval($_POST["total_venta"]);
    
        // Validación: total no puede ser mayor a 1000
        if ($totalVenta > 1000) {
            echo json_encode([
                'success' => false,
                'msg' => 'La venta ha superado el precio admitido de $1000.'
            ]);
            return;
        }
    
        // Validar permiso si es una edición y el usuario no es administrador
        if ($_POST["id_venta"] != "0" && $_SESSION['user_tipo'] !== 'Administrador') {
            $idUsuario = $_SESSION['id_usuario'];
            $idRegistro = $_POST['id_venta'];
            $horaAhora = date('Y-m-d H:i:s');
            $modulo = 'venta';
            $accion = 'editar';
    
            require_once "app/models/db.class.php";
            $db = new BaseDeDatos();
            $db->conectar();
    
            $sql = "SELECT * FROM t_permisos_temporales
                    WHERE id_usuario = '$idUsuario'
                    AND modulo = '$modulo'
                    AND accion = '$accion'
                    AND estado = 'aceptado'
                    AND fecha_expiracion > '$horaAhora'
                    AND (id_registro = '$idRegistro' OR id_registro IS NULL)";
    
            $permiso = $db->executeQuery($sql);
    
            if (empty($permiso)) {
                echo json_encode([
                    'success' => false,
                    'msg' => 'No tienes permisos para actualizar ventas.'
                ]);
                return;
            }
        }
    
        // Guardar o actualizar
        if ($_POST["id_venta"] == "0") {
            $this->venta->saveVenta($_POST);
            $info = ['success' => true, 'msg' => 'Venta guardada con éxito'];
        } else {
            $this->venta->updateVenta($_POST);
            $info = ['success' => true, 'msg' => 'Venta actualizada con éxito'];
        }
    
        echo json_encode($info);
    }

    ///////////////////////////////////////////////////////////////////////////////////////////
    // Obtener una venta por su ID
    public function getVentaById() 
    {
        $records = $this->venta->getVentaById($_GET["id"]);
        if (count($records) > 0) 
        {
            $info = array('success' => true, 'records' => $records);
        } 
        else 
        {
            $info = array('success' => false, 'msg' => 'La venta no existe');
        }
        echo json_encode($info);
    }

////////////////////////////////////////////////////////////////////////////////////////////
    // Eliminar una venta por su ID
// Eliminar una venta por su ID cambio
public function deleteVenta()  
{
    header("Content-Type: application/json");

    // Verificar permisos si no es Administrador
    if ($_SESSION['user_tipo'] !== 'Administrador') {
        $idUsuario = $_SESSION['id_usuario'];
        $idRegistro = $_GET['id_venta'];
        $horaAhora = date('Y-m-d H:i:s');
        $modulo = 'venta';
        $accion = 'eliminar';

        require_once "app/models/db.class.php";
        $db = new BaseDeDatos();
        $db->conectar();

        $sql = "SELECT * FROM t_permisos_temporales
                WHERE id_usuario = '$idUsuario'
                AND modulo = '$modulo'
                AND accion = '$accion'
                AND estado = 'aceptado'
                AND fecha_expiracion > '$horaAhora'
                AND (id_registro = '$idRegistro' OR id_registro IS NULL)";

        $permiso = $db->executeQuery($sql);

        if (empty($permiso)) {
            echo json_encode(['success' => false, 'msg' => 'No tienes permisos para eliminar ventas.']);
            return;
        }
    }

    // Validar ID de venta
    if (!isset($_GET["id_venta"]) || !is_numeric($_GET["id_venta"])) {
        echo json_encode(['success' => false, 'msg' => 'ID de venta no proporcionado o inválido']);
        return;
    }

    $id = $_GET["id_venta"];

    try {
        $resultado = $this->venta->deleteVenta($id);
        if ($resultado) {
            echo json_encode(['success' => true, 'msg' => 'Venta eliminada con éxito']);
        } else {
            echo json_encode(['success' => false, 'msg' => 'No se pudo eliminar la venta']);
        }
    } catch (Exception $e) {
        // Personalizar el mensaje si es error por clave foránea
        if (strpos($e->getMessage(), 'a foreign key constraint fails') !== false) {
            echo json_encode([
                'success' => false,
                'msg' => 'No se puede eliminar esta venta porque tiene detalles de venta asociados. Primero elimina esos detalles.'
            ]);
        } else {
            // Otro error no identificado
            echo json_encode([
                'success' => false,
                'msg' => 'Error al eliminar la venta: ' . $e->getMessage()
            ]);
        }
    }
}
///////////////////////////////////////////////////////////////////////////////////////////

    // Obtener todos los clientes para el formulario de ventas
    public function getClientes() {
        $clientes = $this->venta->getAllClientes();
        $info = array("success" => true, "records" => $clientes);
        echo json_encode($info);
    }

    // Obtener todos los empleados para el formulario de ventas
    public function getEmpleados() {
        $empleados = $this->venta->getAllEmpleados();
        $info = array("success" => true, "records" => $empleados);
        echo json_encode($info);
    }

    // Redirigir a la vista de reportes
    public function reporte()
    {
        $this->view->render("reporteventa");
    }

// Generar reporte de ventas con filtros
public function getReport()
    {
        // Capturar los parámetros de los filtros
        $idCliente = $_GET["idCliente"] ?? "0";
        $idEmpleado = $_GET["idEmpleado"] ?? "0";
        $mes = $_GET["mes"] ?? "0"; // Nuevo filtro de mes

        // Obtener los datos del reporte con los filtros aplicados
        $records = $this->venta->getVentasReport($idCliente, $idEmpleado, $mes);

        // Encabezado del reporte
        $htmlHeader = "
            <div style='text-align: center; font-family: Arial, sans-serif;'>
                <h1 style='color: #6E4B2E;'>ARTESANÍAS ADELITA</h1>
                <h3 style='color: #6E4B2E;'>Reporte de Ventas Generales</h3>
            </div>
        ";

        // Cuerpo del informe
        $html = "
            <table style='width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; text-align: center;'>
                <thead>
                    <tr style='background-color: #B08C5A; color: white;'>
                        <th style='padding: 8px; border: 1px solid #ddd;'>ID Venta</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Cliente</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Empleado</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Fecha</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Total</th>
                    </tr>
                </thead>
                <tbody>
        ";
        $total = 0;

        if (!empty($records)) {
            $rowColor = ['#FDF3E4', '#FFF7EB']; // Colores alternados para las filas
            $i = 0;

            foreach ($records as $value) {
                // Formatear la fecha al formato deseado
                $fechaOriginal = new DateTime($value["fecha_venta"]);
                $fechaFormateada = $fechaOriginal->format('d/m/Y H:i:s'); // Día/Mes/Año Hora:Minuto:Segundo

                $html .= "
                    <tr style='background-color: {$rowColor[$i % 2]};'>
                        <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$value["id_venta"]}</td>
                        <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$value["nombre_cliente"]}</td>
                        <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$value["nombre_empleado"]}</td>
                        <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$fechaFormateada}</td>
                        <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>$ " . number_format($value["total_venta"], 2) . "</td>
                    </tr>
                ";
                $total += $value["total_venta"];
                $i++;
            }
        } else {
            $html .= "<tr><td colspan='5' style='text-align: center; padding: 8px;'>No hay datos disponibles</td></tr>";
        }

        $html .= "
                <tr style='background-color: #B08C5A; color: white;'>
                    <th colspan='4' style='padding: 8px; border: 1px solid #ddd; text-align: right;'>Total General</th>
                    <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>$ " . number_format($total, 2) . "</td>
                </tr>
            </tbody>
            </table>
        ";

        // Configuración de MPDF
        $mpdfconfig = array(
            'mode' => 'utf-8',
            'format' => 'Letter',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 40,
            'margin_bottom' => 20,
            'margin_header' => 10,
            'margin_footer' => 10,
            'orientation' => 'L'
        );

        // Generar el PDF
        try {
            $mpdf = new \Mpdf\Mpdf($mpdfconfig);
            $mpdf->SetHTMLHeader($htmlHeader);
            $mpdf->WriteHTML($html);
            $mpdf->Output();
        } catch (\Mpdf\MpdfException $e) {
            echo "Error al generar el PDF: " . $e->getMessage();
        }
    }
//////////////////////////////////////////////////////////////////////////////////////////////
  //agregar permisos cambios permisos
  public function solicitarPermiso() {
    $idUsuario = $_SESSION['id_usuario'];
    $modulo = $_POST['modulo']; // debería llegar como "venta"
    $accion = $_POST['accion']; // "editar" o "eliminar"
    $idRegistro = $_POST['id_registro'] ?? null;

    $fechaSolicitud = date('Y-m-d H:i:s');
    $fechaExp = date('Y-m-d H:i:00', strtotime('+10 minutes'));
    $idRegistroSQL = $idRegistro !== '' ? "'$idRegistro'" : "NULL";

    require_once "app/models/db.class.php";
    $db = new BaseDeDatos();
    $db->conectar();

    $sql = "INSERT INTO t_permisos_temporales (id_usuario, modulo, id_registro, accion, fecha_solicitud, fecha_expiracion)
            VALUES ('$idUsuario', '$modulo', $idRegistroSQL, '$accion', '$fechaSolicitud', '$fechaExp')";
    $db->executeInsert($sql);

    echo json_encode(['success' => true, 'msg' => 'Solicitud enviada correctamente']);
}

public function verificarPermiso() {
    $idUsuario = $_SESSION['id_usuario'];
    $modulo = $_GET['modulo'];
    $accion = $_GET['accion'];
    $idRegistro = $_GET['id_registro'];
    $horaAhora = date('Y-m-d H:i:s');

    require_once "app/models/db.class.php";
    $db = new BaseDeDatos();
    $db->conectar();

    // Buscar permiso específico
    $sql = "SELECT * FROM t_permisos_temporales
            WHERE id_usuario = '$idUsuario'
            AND modulo = '$modulo'
            AND accion = '$accion'
            AND estado = 'aceptado'
            AND fecha_expiracion > '$horaAhora'
            AND id_registro = '$idRegistro'";

    $resultado = $db->executeQuery($sql);

    // Si no hay permiso específico, buscar permiso global
    if (empty($resultado)) {
        $sql = "SELECT * FROM t_permisos_temporales
                WHERE id_usuario = '$idUsuario'
                AND modulo = '$modulo'
                AND accion = '$accion'
                AND estado = 'aceptado'
                AND fecha_expiracion > '$horaAhora'
                AND id_registro IS NULL";
        $resultado = $db->executeQuery($sql);
    }

    $permiso = $resultado[0] ?? null;

    echo json_encode([
        'autorizado' => $permiso ? true : false,
        'permiso_encontrado' => $permiso,
        'fecha_php' => $horaAhora,
        'usuario' => $idUsuario,
        'modulo' => $modulo,
        'accion' => $accion,
        'idRegistro' => $idRegistro
    ]);
}

}
//////////////////////////////////////////////////////////////////////////////////////////////