<?php
include_once "app/models/detallecomprasmodel.php";

class DetalleComprasController extends Controller
{
    private $detallecompra;

    ////////// MÉTODO CONSTRUCTOR ///////////////////////////////////
    public function __construct($parametro)
    {
        $this->detallecompra = new Detallecompras();
        parent::__construct("detallecompras", $parametro, true);
    }

    /////////////////////////////////////////////////////////////////
    // Obtener todos los detalles de compras
    public function getAll()
    {
        $records = $this->detallecompra->getAll();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }

    public function getComprasWithAssociationStatus()
    {
        $records = $this->detallecompra->getComprasWithAssociationStatus();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }

    /////////////////////////////////////////////////////////////////////////
    // Mostrar vista del iframe con filtros

    public function reporte() {
        $this->view->render("reportedetallecompra"); // este archivo debe existir
    }

    public function getProductos()
    {
        header('Content-Type: application/json');
        try {
            $records = $this->detallecompra->getProductos();
            $info = array("success" => true, "records" => $records);
            echo json_encode($info);
        } catch (Exception $e) {
            echo json_encode(["success" => false, "msg" => $e->getMessage()]);
        }
    }

    public function getCompras()
    {
        header('Content-Type: application/json');
        try {
            $records = $this->detallecompra->getCompras();
            $info = array("success" => true, "records" => $records);
            echo json_encode($info);
        } catch (Exception $e) {
            echo json_encode(["success" => false, "msg" => $e->getMessage()]);
        }
    }

    /////////////////////////////////////////////////////////////////
    // Guardar un nuevo detalle de compra
    public function save()
{
    // Si se está actualizando y no es Administrador
    if (isset($_POST["cod_det_compra"]) && $_SESSION['user_tipo'] !== 'Administrador') {
        $id = $_POST["cod_det_compra"];
        $idUsuario = $_SESSION['id_usuario'];
        $modulo = "detallecompras";
        $accion = "editar";
        $horaAhora = date('Y-m-d H:i:s');

        $db = new BaseDeDatos();
        $db->conectar();
        $sql = "SELECT * FROM t_permisos_temporales
                WHERE id_usuario = '$idUsuario'
                AND modulo = '$modulo'
                AND accion = '$accion'
                AND estado = 'aceptado'
                AND fecha_expiracion > '$horaAhora'
                AND (id_registro = '$id' OR id_registro IS NULL)";
        $permiso = $db->executeQuery($sql);
        
        if (empty($permiso)) {
            echo json_encode(['success' => false, 'msg' => 'No tienes permisos para actualizar detalles de compra.']);
            return;
        }
    }

    try {
        // Validación de campos requeridos
        $fecha = $_POST['fecha_compra'] ?? null;
        $total = $_POST['total_compra'] ?? null;
        $proveedor = $_POST['t_proveedor_id_proveedor'] ?? null;
        $empleado = $_POST['t_empleado_id_empleado'] ?? null;
        $detalles = isset($_POST['detalles']) ? json_decode($_POST['detalles'], true) : null;

        if (!$fecha || !$total || !$proveedor || !$empleado || !$detalles) {
            echo json_encode(['success' => false, 'msg' => 'Todos los campos de la compra general y los detalles son obligatorios.']);
            return;
        }

        foreach ($detalles as $detalle) {
            if (empty($detalle["cantidad_det_compra"]) || empty($detalle["precio_det_compra"]) || empty($detalle["t_producto_id_producto"])) {
                echo json_encode(['success' => false, 'msg' => 'Faltan campos en uno o más detalles.']);
                return;
            }
        }

        $success = $this->detallecompra->save($fecha, $total, $proveedor, $empleado, $detalles);

        if ($success) {
            echo json_encode(['success' => true, 'msg' => 'Compra y detalles guardados correctamente.']);
        } else {
            echo json_encode(['success' => false, 'msg' => 'Error al guardar la compra y sus detalles.']);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'msg' => 'Error inesperado: ' . $e->getMessage()]);
    }
}

    ////////////////////////////////////////////////////////////////////////////////////////////////////////////
    public function edit()
    {
        // Obtener el ID del detalle desde la URL
        $id = isset($_GET['id']) ? $_GET['id'] : null;

        // Validar que venga el ID
        if ($id === null) {
            echo "ID de detalle de compra no proporcionado.";
            exit;
        }

        // Cargar la vista específica para actualizar, enviando el ID como parámetro si es necesario
        $this->view->render("editdetallecompra");
    }
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////
    public function updateDetalleCompra()
    {
        try {
            if (!isset($_POST["cod_det_compra"]) || empty($_POST["cod_det_compra"])) {
                echo json_encode(['success' => false, 'msg' => 'Falta el ID del detalle de compra.']);
                return;
            }

            $this->detallecompra->update($_POST);
            $info = array('success' => true, 'msg' => 'Detalle de compra actualizado con éxito');
            echo json_encode($info);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'msg' => 'Error inesperado: ' . $e->getMessage()]);
        }
    }

    /////////////////////////////////////////////////////////////////
    // Obtener un detalle de compra por su ID
    public function getOneDetallecompra() 
    {
        $records = $this->detallecompra->getOneDetallecompra($_GET["id"]);
        if (count($records) > 0) {
            $info = array('success' => true, 'records' => $records);
        } else {
            $info = array('success' => false, 'msg' => 'El detalle de compra no existe');
        }
        echo json_encode($info);
    }

    public function deleteDetalleCompra()
{
    $id = $_GET['id'] ?? null;

    // Validar permisos si no es Administrador
    if ($_SESSION['user_tipo'] !== 'Administrador') {
        $idUsuario = $_SESSION['id_usuario'];
        $modulo = "detallecompras";
        $accion = "eliminar";
        $horaAhora = date('Y-m-d H:i:s');

        $db = new BaseDeDatos();
        $db->conectar();

        $sql = "SELECT * FROM t_permisos_temporales
                WHERE id_usuario = '$idUsuario'
                AND modulo = '$modulo'
                AND accion = '$accion'
                AND estado = 'aceptado'
                AND fecha_expiracion > '$horaAhora'
                AND (id_registro = '$id' OR id_registro IS NULL)";
        $permiso = $db->executeQuery($sql);

        if (empty($permiso)) {
            echo json_encode(['success' => false, 'msg' => 'No tienes permisos para eliminar detalles de compra.']);
            return;
        }
    }

    $records = $this->detallecompra->deleteDetalleCompra($id);
    $info = array('success' => true, 'msg' => 'Detalle de compra eliminado con éxito');
    echo json_encode($info);
}
//Se agrego para permisos
public function solicitarPermiso() {
    $idUsuario = $_SESSION['id_usuario'];
    $modulo = 'detallecompras';
    $accion = $_POST['accion'];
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
    $modulo = 'detallecompras';
    $accion = $_GET['accion'];
    $idRegistro = $_GET['id_registro'];
    $horaAhora = date('Y-m-d H:i:s');

    require_once "app/models/db.class.php";
    $db = new BaseDeDatos();
    $db->conectar();

    $sql = "SELECT * FROM t_permisos_temporales
            WHERE id_usuario = '$idUsuario'
            AND modulo = '$modulo'
            AND accion = '$accion'
            AND estado = 'aceptado'
            AND fecha_expiracion > '$horaAhora'
            AND id_registro = '$idRegistro'";

    $resultado = $db->executeQuery($sql);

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
        'permiso_encontrado' => $permiso
    ]);
    exit;
}

        // Generar reporte en PDF con MPDF
public function getReport()
    {
        $idProducto = $_GET['idProducto'] ?? 0;
        $idCompra = $_GET['idCompra'] ?? 0;
        $mes = $_GET['mes'] ?? 0;
        $fechaInicio = $_GET['fechaInicio'] ?? '';
        $fechaFin = $_GET['fechaFin'] ?? '';

        // Pasar también las fechas al modelo
        $records = $this->detallecompra->getDetalleCompraReport($idProducto, $idCompra, $mes, $fechaInicio, $fechaFin);

        $htmlHeader = "
            <div style='text-align: center; font-family: Arial, sans-serif;'>
                <h1 style='color: #6E4B2E;'>ARTESANÍAS ADELITA</h1>
                <h2 style='color: #6E4B2E;'>Reporte de Detalles de Compra</h2>
            </div>
        ";

        $html = "
            <table style='width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; text-align: center;'>
                <thead>
                    <tr style='background-color: #B08C5A; color: white;'>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Código</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>ID# de la compra y fecha</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Producto</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Cantidad</th>
                        <th style='padding: 8px; border: 1px solid #ddd;'>Precio</th>
                    </tr>
                </thead>
                <tbody>
        ";

        $total = 0;
        $rowColor = ['#FDF3E4', '#FFF7EB'];
        $i = 0;

        if (!empty($records)) {
            foreach ($records as $value) {
                $fecha = date("d/m/Y H:i:s", strtotime($value["fecha_compra"]));
                $html .= "
                    <tr style='background-color: {$rowColor[$i % 2]};'>
                        <td style='padding: 8px; border: 1px solid #ddd;'>{$value["cod_det_compra"]}</td>
                        <td style='padding: 8px; border: 1px solid #ddd;'>#{$value["id_compra"]} - {$fecha}</td>
                        <td style='padding: 8px; border: 1px solid #ddd;'>{$value["nombre_producto"]}</td>
                        <td style='padding: 8px; border: 1px solid #ddd;'>{$value["cantidad_det_compra"]}</td>
                        <td style='padding: 8px; border: 1px solid #ddd;'>$" . number_format($value["precio_det_compra"], 2) . "</td>
                    </tr>
                ";
                $total += $value["precio_det_compra"];
                $i++;
            }
        } else {
            $html .= "<tr><td colspan='5'>No hay datos disponibles</td></tr>";
        }

        $html .= "
                <tr style='background-color: #B08C5A; color: white;'>
                    <th colspan='4' style='text-align: right;'>Total General</th>
                    <td style='padding: 8px; border: 1px solid #ddd;'>$" . number_format($total, 2) . "</td>
                </tr>
            </tbody>
            </table>
        ";

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'Letter',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 40,
            'margin_bottom' => 20,
            'margin_header' => 10,
            'margin_footer' => 10,
            'orientation' => 'L'
        ]);
        $mpdf->SetHTMLHeader($htmlHeader);
        $mpdf->WriteHTML($html);
        $mpdf->Output();
    }

}
