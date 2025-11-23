<?php
include_once "app/models/comprasmodel.php";
include_once "vendor/autoload.php";
class ComprasController extends Controller 
{
    private $compra;

    ////////// MÉTODO CONSTRUCTOR ///////////////////////////////////
    public function __construct($parametro)
    {
        $this->compra = new Compras();
        parent::__construct("compras", $parametro, true);
    }
    /////////////////////////////////////////////////////////////////
    // Obtener todos los empleados
    public function get_All()
    {
        // Ahora llamamos al método get_All desde el modelo Compras
        $records = $this->compra->get_All();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }
    // Obtener todas las compras
    public function getAll()
    {
        $records = $this->compra->getAll();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }
    /////////////////////////////////////////////////////////////////
    
    // El nombre de la funcion siempre sera save pero solo servira para actualizar
    public function save() 
{
    $idCompra = $_POST["id_compra"] ?? "0";

    if ($idCompra != "0" && $_SESSION['user_tipo'] !== 'Administrador') {
        $idUsuario = $_SESSION['id_usuario'];
        $modulo = "compras";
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
                AND (id_registro = '$idCompra' OR id_registro IS NULL)";

        $permiso = $db->executeQuery($sql);

        if (empty($permiso)) {
            echo json_encode(['success' => false, 'msg' => 'No tienes permisos para actualizar compras.']);
            return;
        }
    }

    // Si el ID de la compra ya existe, se actualiza la compra
    $this->compra->update($_POST);
    echo json_encode(['success' => true, 'msg' => 'Compra actualizada con éxito']);
}

    /////////////////////////////////////////////////////////////////
    
    // Obtener una compra por su ID
    public function getOneCompra() 
    {
        $records = $this->compra->getOneCompra($_GET["id"]);
        if (count($records)>0) // Verifica si hay resultados
        {
            $info = array('success' => true, 'records' => $records);
        } 
        else
        {
            $info = array('success' => false, 'msg' => 'La compra no existe');
        }
        echo json_encode($info);
    }
    /////////////////////////////////////////////////////////////////
    public function deleteCompra()
    {
        header("Content-Type: application/json");
        $id = $_GET['id'] ?? null;

        // Validación de permiso si no es administrador
        if ($_SESSION['user_tipo'] !== 'Administrador') {
            $idUsuario = $_SESSION['id_usuario'];
            $modulo = "compras";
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
                echo json_encode(['success' => false, 'msg' => 'No tienes permisos para eliminar compras.']);
                return;
            }
        }

        try {
            $result = $this->compra->deleteCompra($id);
            echo json_encode(['success' => true, 'msg' => 'Compra eliminada con éxito']);
        } catch (mysqli_sql_exception $e) {
            if (str_contains($e->getMessage(), 'a foreign key constraint fails')) {
                echo json_encode([
                    'success' => false,
                    'msg' => 'No se puede eliminar la compra porque tiene detalles de compra asociados. Elimínalos primero.'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'msg' => 'Error al eliminar la compra',
                    'error' => $e->getMessage()
                ]);
            }
        }
    }


    public function reporte()
    {
        $this->view->render("reportecompras");
    }
    
    public function getReport()
    {
        // Obtener parámetros GET
        $idproveedor = isset($_GET['idproveedor']) ? $_GET['idproveedor'] : "0";
        $idempleado = isset($_GET['idempleado']) ? $_GET['idempleado'] : "0";
        $fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : null;
        $fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : null;
   
        // Llamar al modelo con los filtros
        $records = $this->compra->getComprasReport($idproveedor, $idempleado, $fecha_inicio, $fecha_fin);
   
        // Encabezado del reporte
        $htmlHeader = "
            <div style='text-align: center; color: #5a3e1b; font-family: Georgia, serif;'>
                <hr style='border: 2px solid #5a3e1b; margin-bottom: 10px;'>
                <h1 style='margin: 0; font-size: 3em; letter-spacing: 2px;'>ARTESANÍAS ADELITA</h1>
                <hr style='border: 2px solid #5a3e1b; margin-bottom: 20px;'>
                <h2 style='margin: 0; font-size: 2em; color: #7a4c24;'>Reporte de Compras Generales</h2>
            </div>
            <hr style='border: 1px solid #7a4c24; margin-top: 20px;'>
        ";
   
        // Estilo de la tabla
        $tableStyle = "
            <style>
                table {
                    width: 100%;
                    border-collapse: collapse;
                    font-family: Georgia, serif;
                }
                thead tr {
                    background-color: #c3a788;
                    color: #ffffff;
                    text-align: center;
                }
                tbody tr:nth-child(odd) {
                    background-color: #f5e8dc;
                }
                tbody tr:nth-child(even) {
                    background-color: #e8d9c6;
                }
                th, td {
                    padding: 10px;
                    border: 1px solid #d8c3a5;
                }
                th {
                    font-size: 1.2em;
                    font-weight: bold;
                    text-align: center;
                }
                td {
                    font-size: 1em;
                    text-align: center;
                }
                tfoot tr {
                    background-color: #c3a788;
                    color: #ffffff;
                    font-weight: bold;
                }
            </style>
        ";
   
        // Cuerpo del informe
        $html = "
            {$tableStyle}
            <table>
                <thead>
                    <tr>
                        <th>ID Compra</th>
                        <th>Proveedor</th>
                        <th>Empleado</th>
                        <th>Fecha de la Compra</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
        ";
   
        $total = 0;
        foreach ($records as $key => $value) {
            $html .= "
                <tr>
                    <td>{$value["id_compra"]}</td>
                    <td>{$value["identificador_unico"]}<hr>{$value["nombre_proveedor"]}</td>
                    <td>{$value["t_empleado_id_empleado"]}<hr>{$value["nombre_empleado"]}</td>
                    <td>{$value["fecha_compra"]}</td>
                    <td>{$value["cantidad_det_compra"]}</td>
                    <td>\${$value["precio_det_compra"]}</td>
                    <td>\${$value["total_compra"]}</td>
                </tr>
            ";
            $total += $value["total_compra"];
        }
   
        $html .= "
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan='6' style='text-align: right;'>Total General</td>
                        <td>\${$total}</td>
                    </tr>
                </tfoot>
            </table>
        ";
   
        // Configuración del PDF
        $mpdfconfig = array(
            'mode' => 'utf-8',
            'format' => 'Letter',
            'default_font_size' => 0,
            'default_font' => '',
            'margin_left' => 10,
            'margin_top' => 50,
            'margin_right' => 10,
            'margin_bottom' => 20,
            'orientation' => 'L',
        );
   
        // Generar PDF
        $mpdf = new \Mpdf\Mpdf($mpdfconfig);
        $mpdf->SetHTMLHeader($htmlHeader);
        $mpdf->WriteHTML($html);
        $mpdf->Output();
    }

    //Se agrego para permisos
    public function solicitarPermiso() {
        $idUsuario = $_SESSION['id_usuario'];
        $modulo = 'compras'; // 👈 este valor debe ser el mismo que enviarás desde el JS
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
        $modulo = 'compras';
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
    

    
}