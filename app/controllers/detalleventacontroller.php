<?php
include_once "app/models/detalleventamodel.php";
require_once 'vendor/autoload.php';

class DetalleVentaController extends Controller
{
    private $detalleVenta;

    public function __construct($parametro)
    {
        $this->detalleVenta = new DetalleVenta();
        parent::__construct("detalleventa", $parametro, true);
    }

    /////////////////////// Obtener todos los detalles /////////////////////////
    public function getAllDetalleVentas()
    {
        $records = $this->detalleVenta->getAllDetalleVentas();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }

    /////////////////////// Obtener ventas con estado de asociación /////////////////////////
    public function getVentasWithAssociationStatus()
    {
        $records = $this->detalleVenta->getVentasWithAssociationStatus();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }


    ////////////////////////////////////////////////////////////////////////////////
    ///cambios de permisos en el save///////////////////////////////////////////////
    /////////////////////// Guardar múltiples detalles de venta /////////////////////////
    public function save()
    {
            // Verificar permisos si es una edición y no es administrador
            if (isset($_POST["cod_det_venta"]) && $_POST["cod_det_venta"] != "0" && $_SESSION['user_tipo'] !== 'Administrador') {
                $idUsuario = $_SESSION['id_usuario'];
                $idRegistro = $_POST['cod_det_venta'];
                $horaAhora = date('Y-m-d H:i:s');
                $modulo = 'detalleventa';
                $accion = 'editar';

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
                    echo json_encode(['success' => false, 'msg' => 'No tienes permisos para actualizar detalles de venta.']);
                    return;
                }
            }
            try {
                // Validación de campos requeridos
                $fecha = $_POST['fecha_venta'] ?? null;
                $total = $_POST['total_venta'] ?? null;
                $cliente = $_POST['t_cliente_id_cliente'] ?? null;
                $empleado = $_POST['t_empleado_id_empleado'] ?? null;
                $detalles = isset($_POST['detalles']) ? json_decode($_POST['detalles'], true) : null;
        
                if (!$fecha || !$total || !$empleado || !$detalles) {
                    echo json_encode(['success' => false, 'msg' => 'Todos los campos de la venta general y los detalles son obligatorios.']);
                    return;
                }
                // Si no hay cliente, lo dejamos como NULL (para que no se rompa el procedimiento)
                if (empty($cliente)) {
                    $cliente = "NULL";
                } else {
                    $cliente = "'$cliente'";
                }
        
                // Validar estructura de los detalles
                foreach ($detalles as $detalle) {
                    if (empty($detalle["cantidad_det_venta"]) || empty($detalle["precio_det_venta"]) || empty($detalle["t_producto_id_producto"])) {
                        echo json_encode(['success' => false, 'msg' => 'Faltan campos en uno o más detalles.']);
                        return;
                    }
                    // Si no viene descuento, le damos 0 por defecto
                    if (!isset($detalle["descuento_aplicado"]) || $detalle["descuento_aplicado"] === '') {
                        $detalle["descuento_aplicado"] = 0;
                    }
                    $validacion = $this->detalleVenta->validarExistenciaProducto(
                        $detalle["t_producto_id_producto"],
                        $detalle["cantidad_det_venta"]
                    );
                    if (!$validacion['success']) {
                        echo json_encode($validacion);
                        return;
                    }
                }
        
                // Llamar al modelo para ejecutar el procedimiento almacenado
                $success = $this->detalleVenta->save($fecha, $total, $cliente, $empleado, $detalles);
        
                if ($success) {
                    echo json_encode(['success' => true, 'msg' => 'Venta y detalles guardados correctamente.']);
                } else {
                    echo json_encode(['success' => false, 'msg' => 'Error al guardar la venta y sus detalles.']);
                }
        
            } catch (Exception $e)
                {
                    echo json_encode(['success' => false, 'msg' => 'Error inesperado: ' . $e->getMessage()]);
                }
    }
///////////////////////////////finaliza//////////////////////////////////////////////////////////


    /////////////////////////////////////////////////////////////////////////////
    public function edit()
    {
        // Obtener el ID desde la URL
        $id = isset($_GET['id']) ? $_GET['id'] : null;

        // Validar si el ID viene
        if ($id === null) {
            echo "ID de detalle de venta no proporcionado.";
            exit;
        }
        // Cargar la vista para editar
        $this->view->render("editdetalleventa"); // Asegúrate que este sea el nombre correcto de tu vista
    }
    /////////////////////// Obtener detalle específico /////////////////////////
    public function getDetalleVentaById()
    {
        $records = $this->detalleVenta->getDetalleVentaById($_GET["cod_det_venta"]);
        if (count($records) > 0) {
            $info = array('success' => true, 'records' => $records);
        } else {
            $info = array('success' => false, 'msg' => 'El detalle de venta no existe');
        }
        echo json_encode($info);
    }

    /////////////////////// Actualizar detalle individual /////////////////////////
    public function updateDetalleVenta()
    {
        try {
            if (!isset($_POST["cod_det_venta"]) || empty($_POST["cod_det_venta"])) {
                echo json_encode(['success' => false, 'msg' => 'Falta el ID del detalle de venta.']);
                return;
            }

            // Normalizar descuento vacío
            if (!isset($_POST['descuento_aplicado']) || $_POST['descuento_aplicado'] === '') {
                $_POST['descuento_aplicado'] = 0;
            }
            $validacion = $this->detalleVenta->validarExistenciaAlActualizar(
                $_POST['cod_det_venta'],
                $_POST['t_producto_id_producto'],
                $_POST['cantidad_det_venta']
            );

            if (!$validacion['success']) {
                echo json_encode($validacion);
                return;
            }

            $this->detalleVenta->updateDetalleVenta($_POST);
            $info = array('success' => true, 'msg' => 'Detalle de venta actualizado con éxito');
            echo json_encode($info);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'msg' => 'Error inesperado: ' . $e->getMessage()]);
        }
    }



    /////////////////////// Eliminar un detalle con permisos /////////////////////////
    public function deleteDetalleVenta()
{
    header("Content-Type: application/json");

    // Verificar permisos si no es Administrador
    if ($_SESSION['user_tipo'] !== 'Administrador') {
        $idUsuario = $_SESSION['id_usuario'];
        $idRegistro = $_GET['id'];
        $horaAhora = date('Y-m-d H:i:s');
        $modulo = 'detalleventa';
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
            echo json_encode(['success' => false, 'msg' => 'No tienes permisos para eliminar detalles de venta.']);
            return;
        }
    }

    // Ejecutar eliminación con try-catch
    if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
        $id = $_GET["id"];

        try {
            $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
            $this->detalleVenta->executeQuery("SET @usuario = '$usuario'");
            $result = $this->detalleVenta->executeDelete("DELETE FROM t_detalle_venta WHERE cod_det_venta = '$id'");

            if ($result) {
                echo json_encode(['success' => true, 'msg' => 'Detalle de venta eliminado con éxito']);
            } else {
                echo json_encode(['success' => false, 'msg' => 'No se pudo eliminar el detalle de venta']);
            }
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'msg' => 'Error al eliminar el detalle de venta: ' . $e->getMessage()
            ]);
        }

    } else {
        echo json_encode(['success' => false, 'msg' => 'ID no válido para eliminar']);
    }
}


    /////////////////////// Obtener ventas para select /////////////////////////
    public function getVentas()
    {
        $ventas = $this->detalleVenta->getVentasWithAssociationStatus();
        echo json_encode(["success" => true, "records" => $ventas]);
    }

    /////////////////////// Obtener productos /////////////////////////
    public function getProductos()
    {
        $productos = $this->detalleVenta->getAllProductos();
        echo json_encode(["success" => true, "records" => $productos]);
    }

    // Redirigir a la vista de reportes
    public function reporte()
    {
        $this->view->render("reportedetalleventa");
    }


    public function getReport()
    {
        $idProducto = $_GET['idProducto'] ?? 0;
        $idVenta = $_GET['idVenta'] ?? 0;
        $mes = $_GET['mes'] ?? 0;
    
        // Consultar los datos necesarios
        $records = $this->detalleVenta->getDetalleVentaReport($idProducto, $idVenta, $mes);
    
        // Encabezado del reporte
        $htmlHeader = "
            <div style='text-align: center; font-family: Arial, sans-serif;'>
                <h1 style='color: #6E4B2E;'>ARTESANÍAS ADELITA</h1>
                <h2 style='color: #6E4B2E;'>Reporte de Detalles de Venta</h2>
            </div>
        ";
    
        // Tabla del reporte
        $html = "
            <table style='width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; text-align: center;'>
                <thead>
                    <tr style='background-color: #B08C5A; color: white;'>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Código</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>ID# de la venta y fecha</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Producto</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Cantidad</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Descuento</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Precio</th>
                    </tr>
                </thead>
                <tbody>
        ";
    
        $total = 0;
    
        if (!empty($records)) {
            $rowColor = ['#FDF3E4', '#FFF7EB']; // Colores alternados para las filas
            $i = 0;
    
            foreach ($records as $value) {
                // Convertir la fecha al formato día/mes/año hora:minuto:segundo
                $fechaVentaFormateada = date("d/m/Y H:i:s", strtotime($value["fecha_venta"]));
    
                $html .= "
                    <tr style='background-color: {$rowColor[$i % 2]};'>
                        <td style='padding: 8px; border: 1px solid #ddd;'>{$value["cod_det_venta"]}</td>
                        <td style='padding: 8px; border: 1px solid #ddd;'>#{$value["id_venta"]} - {$fechaVentaFormateada}</td>
                        <td style='padding: 8px; border: 1px solid #ddd;'>{$value["nombre_producto"]}</td>
                        <td style='padding: 8px; border: 1px solid #ddd;'>{$value["cantidad_det_venta"]}</td>
                        <td style='padding: 8px; border: 1px solid #ddd;'>{$value["descuento_aplicado"]}%</td>
                        <td style='padding: 8px; border: 1px solid #ddd;'>$" . number_format($value["precio_det_venta"], 2) . "</td>
                    </tr>
                ";
                $total += $value["precio_det_venta"];
                $i++;
            }
        } else {
            $html .= "<tr><td colspan='6' style='text-align: center; padding: 8px;'>No hay datos disponibles</td></tr>";
        }
    
        $html .= "
                <tr style='background-color: #B08C5A; color: white;'>
                    <th colspan='5' style='padding: 8px; text-align: right;'>Total General</th>
                    <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>$" . number_format($total, 2) . "</td>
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

     /////////////////////// Solicitar permiso agregar funcion///////////////////////
public function solicitarPermiso() {
    $idUsuario = $_SESSION['id_usuario'];
    $modulo = $_POST['modulo'];
    $accion = $_POST['accion'];
    $idRegistro = $_POST['id_registro'] ?? null;
    $fechaSolicitud = date('Y-m-d H:i:s');
    $fechaExpiracion = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    $idRegistroSQL = $idRegistro !== '' ? "'$idRegistro'" : "NULL";

    $sql = "INSERT INTO t_permisos_temporales 
            (id_usuario, modulo, id_registro, accion, fecha_solicitud, fecha_expiracion)
            VALUES ('$idUsuario', '$modulo', $idRegistroSQL, '$accion', '$fechaSolicitud', '$fechaExpiracion')";

    require_once "app/models/db.class.php";
    $db = new BaseDeDatos();
    $db->conectar();
    $db->executeInsert($sql);

    echo json_encode(['success' => true, 'msg' => 'Solicitud de permiso enviada correctamente.']);
}

/////////////////////// Verificar permiso ///////////////////////
public function verificarPermiso() {
    $idUsuario = $_SESSION['id_usuario'];
    $modulo = $_GET['modulo'];
    $accion = $_GET['accion'];
    $idRegistro = $_GET['id_registro'];
    $horaAhora = date('Y-m-d H:i:s');

    require_once "app/models/db.class.php";
    $db = new BaseDeDatos();
    $db->conectar();

    // Primero intenta con permiso específico
    $sql = "SELECT * FROM t_permisos_temporales
            WHERE id_usuario = '$idUsuario'
            AND modulo = '$modulo'
            AND accion = '$accion'
            AND estado = 'aceptado'
            AND fecha_expiracion > '$horaAhora'
            AND id_registro = '$idRegistro'";

    $resultado = $db->executeQuery($sql);

    // Si no hay permiso específico, busca permiso global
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
        'fecha_php' => $horaAhora,
        'permiso_encontrado' => $permiso,
        'usuario' => $idUsuario,
        'modulo' => $modulo,
        'accion' => $accion,
        'idRegistro' => $idRegistro
    ]);
}
    
}
////////////////////////////////////////////////////////////////////////////////////////////
?> 
