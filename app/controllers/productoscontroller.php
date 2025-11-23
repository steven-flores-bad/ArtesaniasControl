<?php
include_once "app/models/productosmodel.php";
require_once "app/models/db.class.php";

class ProductosController extends Controller 
{
    private $producto;

    public function __construct($parametro) 
    {
        $this->producto = new Productos();
        parent::__construct("productos", $parametro, true);
    }

    // Obtener todos los productos
    public function getAll()
    {
        $records = $this->producto->getAll();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }

    //////////////////////////////////////////////////////////////////////////////////////////
    //cambio con permisos realizado
    public function save() 
    {
        try {
            if ($_POST["id_producto"] != "0" && $_SESSION['user_tipo'] !== 'Administrador') {
                $idUsuario = $_SESSION['id_usuario'];
                $idRegistro = $_POST['id_producto'];
                $modulo = 'productos';
                $accion = 'editar';
                $horaAhora = date('Y-m-d H:i:s');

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
                    echo json_encode(['success' => false, 'msg' => 'No tienes permisos para actualizar este producto.']);
                    return;
                }
            }

            if (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $_POST["nombre_producto"])) {
                $info = array('success' => false, 'msg' => 'El nombre del producto solo puede contener letras y espacios.');
                echo json_encode($info);
                return;
            }

            if (!empty($_POST["material_producto"]) && !preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $_POST["material_producto"])) {
                $info = array('success' => false, 'msg' => 'El material del producto solo puede contener letras y espacios.');
                echo json_encode($info);
                return;
            }

            // Si no se sube una nueva imagen, mantener la imagen anterior
            $foto_producto = isset($_POST["foto_producto"]) ? $_POST["foto_producto"] : "";
            $foto_producto_trasera = isset($_POST["foto_producto_trasera"]) ? $_POST["foto_producto_trasera"] : "";

            // Se agrego
            // Si se está actualizando, verifica si se quitó una imagen anterior
            if ($_POST["id_producto"] != "0") {
            $productoActual = $this->producto->getProductoById($_POST["id_producto"]);
            $fotoAnterior = $productoActual[0]["foto_producto"];
            $fotoTraseraAnterior = $productoActual[0]["foto_producto_trasera"];

            if (empty($_POST["foto_producto"]) && !empty($fotoAnterior) && file_exists($fotoAnterior)) {
                unlink($fotoAnterior);
                $foto_producto = "";
            }

            if (empty($_POST["foto_producto_trasera"]) && !empty($fotoTraseraAnterior) && file_exists($fotoTraseraAnterior)) {
                unlink($fotoTraseraAnterior);
                $foto_producto_trasera = "";
            }
         }
         
        // Si se sube una nueva imagen, procesarla
        if (isset($_FILES['foto_producto']) && $_FILES['foto_producto']['error'] == 0) {

            //VALIDAR TAMAÑO MÁXIMO (5 MB)
            if ($_FILES['foto_producto']['size'] > 5 * 1024 * 1024) {
                 echo json_encode(['success' => false, 'msg' => 'La imagen frontal no debe superar 5 MB.']);
                 return;
            }

            $directorio_destino = "uploads/productos/";

            // Si no existe el directorio, lo creamos
            if (!file_exists($directorio_destino)) {
                mkdir($directorio_destino, 0777, true);
            }

            $nombre_archivo = time() . "_" . basename($_FILES['foto_producto']['name']);
            $ruta_archivo = $directorio_destino . $nombre_archivo;

            // Mover el archivo subido al destino final
            if (move_uploaded_file($_FILES['foto_producto']['tmp_name'], $ruta_archivo)) {
                $foto_producto = $ruta_archivo; // Si la subida fue exitosa, actualizamos la imagen
            } else {
                // Si ocurre un error, mantén la imagen anterior
                $foto_producto = $_POST["foto_producto"];
            }
        }

        // INICIO NUEVO - imagen trasera
        if (isset($_FILES['foto_producto_trasera']) && $_FILES['foto_producto_trasera']['error'] == 0) {
           
            // VALIDACIÓN DE TAMAÑO (máximo 5 MB)
            if ($_FILES['foto_producto_trasera']['size'] > 5 * 1024 * 1024) {
                echo json_encode(['success' => false, 'msg' => 'La imagen trasera no debe superar 5 MB.']);
            return;
            }

            $directorio_destino_trasera = "uploads/productos/";

            if (!file_exists($directorio_destino_trasera)) {
                mkdir($directorio_destino_trasera, 0777, true);
            }

            $nombre_archivo_trasera = time() . "_" . basename($_FILES['foto_producto_trasera']['name']);
            $ruta_archivo_trasera = $directorio_destino_trasera . $nombre_archivo_trasera;

            if (move_uploaded_file($_FILES['foto_producto_trasera']['tmp_name'], $ruta_archivo_trasera)) {
                $foto_producto_trasera = $ruta_archivo_trasera;
            }
        }
        // FIN NUEVO - imagen trasera

            // Asignamos la imagen al producto
            $_POST["foto_producto"] = $foto_producto;
            $_POST["foto_producto_trasera"] = $foto_producto_trasera;

            // Si estamos creando un nuevo producto
            if ($_POST["id_producto"] == "0") { 
                $this->producto->save($_POST);
                $info = array('success' => true, 'msg' => 'Producto guardado con éxito');
            } else {
                $this->producto->update($_POST);
                $info = array('success' => true, 'msg' => 'Producto actualizado con éxito');
            }
        } catch (Exception $e) {
            $info = array('success' => false, 'msg' => 'Ocurrió un error: ' . $e->getMessage());
        }

        echo json_encode($info);
    }

    public function getOneProducto() 
    {
        $records = $this->producto->getProductoById($_GET["id"]);
        if (count($records) > 0) {
            $info = array('success' => true, 'records' => $records);
        } else {
            $info = array('success' => false, 'msg' => 'El producto no existe');
        }
        echo json_encode($info);
    }

    //cambio con permisos
/////////////////////////////////////////////////////////////////////////////////////////////
  // cambio con permisos
  public function deleteProducto()
  {
      header("Content-Type: application/json");
  
      if ($_SESSION['user_tipo'] !== 'Administrador') {
          $idUsuario = $_SESSION['id_usuario'];
          $idRegistro = $_GET["id"];
          $horaAhora = date('Y-m-d H:i:s');
          $modulo = 'productos';
          $accion = 'eliminar';
  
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
              echo json_encode(['success' => false, 'msg' => 'No tienes permisos para eliminar este producto.']);
              return;
          }
      }
  
      $idProducto = $_GET["id"];
      $db = new BaseDeDatos();
      $db->conectar();
  
      // Verificar relaciones
      $relaciones = [];
  
      $checkCompra = $db->executeQuery("SELECT 1 FROM t_detalle_compra WHERE t_producto_id_producto = '$idProducto' LIMIT 1");
      if (!empty($checkCompra)) {
          $relaciones[] = "detalles de compra";
      }
  
      $checkVenta = $db->executeQuery("SELECT 1 FROM t_detalle_venta WHERE t_producto_id_producto = '$idProducto' LIMIT 1");
      if (!empty($checkVenta)) {
          $relaciones[] = "detalles de venta";
      }
  
      if (!empty($relaciones)) {
          $msg = "No se puede eliminar este producto porque está relacionado con: " . implode(", ", $relaciones) . ". Primero elimine esos registros.";
          echo json_encode(['success' => false, 'msg' => $msg]);
          return;
      }
  
      // Eliminar si no hay relaciones
      try {
          $this->producto->deleteProducto($idProducto);
          echo json_encode(['success' => true, 'msg' => 'Producto eliminado con éxito']);
      } catch (Exception $e) {
          echo json_encode(['success' => false, 'msg' => 'Error inesperado: ' . $e->getMessage()]);
      }
  }
  

/////////////////////////////////////// //se agrego para permisos estos cambios//////////////////////////////////////////////////////
   
    public function solicitarPermiso() {
        header("Content-Type: application/json");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            echo json_encode(['success' => false, 'msg' => 'Método no permitido']);
            return;
        }

        $idUsuario = $_SESSION['id_usuario'];
        $modulo = $_POST['modulo'] ?? '';
        $accion = $_POST['accion'] ?? '';
        $idRegistro = isset($_POST['id_registro']) ? trim($_POST['id_registro']) : null;
        $idRegistroSQL = ($idRegistro !== null && $idRegistro !== '') ? "'" . addslashes($idRegistro) . "'" : "NULL";

        $fechaSolicitud = date('Y-m-d H:i:s');
        $fechaExp = date('Y-m-d H:i:00', strtotime('+10 minutes'));

        $sql = "INSERT INTO t_permisos_temporales 
                (id_usuario, modulo, id_registro, accion, fecha_solicitud, fecha_expiracion)
                VALUES ('$idUsuario', '$modulo', $idRegistroSQL, '$accion', '$fechaSolicitud', '$fechaExp')";

        try {
            $db = new BaseDeDatos();
            $db->conectar();
            $resultado = $db->executeInsert($sql);
            if (!$resultado) {
                throw new Exception("Error en la inserción SQL. Verifica la consulta o los valores.");
            }

            echo json_encode(['success' => true, 'msg' => 'Solicitud enviada correctamente']);
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'msg' => 'Error al guardar la solicitud',
                'error' => $e->getMessage(),
                'sql' => $sql,
                'registro' => $idRegistro
            ]);
        }
    }

    //cambios
    public function verificarPermiso() {
        $idUsuario = $_SESSION['id_usuario'];
        $modulo = $_GET['modulo'];
        $accion = $_GET['accion'];
        $idRegistro = $_GET['id_registro'];
        $horaAhora = date('Y-m-d H:i:s');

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
            'fecha_php' => $horaAhora,
            'permiso_encontrado' => $permiso,
            'usuario' => $idUsuario,
            'modulo' => $modulo,
            'accion' => $accion,
            'idRegistro' => $idRegistro
        ]);
        exit;
    }
}
/////////////////////////////////////////////////////////////////////////////////////////////
?>
