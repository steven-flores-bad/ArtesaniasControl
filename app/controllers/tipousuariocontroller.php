<?php
include_once "app/models/tipousuariomodel.php";

class TipousuarioController extends Controller 
{
    private $tipousuario;

    // Método constructor
    public function __construct($parametro) 
    {
        $this->tipousuario = new Tipousuario();
        parent::__construct("tipousuario", $parametro, true);
    }

    // Obtener todos los tipos de usuario
    public function getAll()
    {
        $records = $this->tipousuario->getAll();
        $info = array("success" => true, "records" => $records);
        echo json_encode($info);
    }


    // Guardar o actualizar un tipo de usuario
    public function save() 
{
    try {
        $nombre = trim($_POST["nombre_tipousuario"]); // Eliminar espacios al inicio y al final
        $id_tipousuario = $_POST["id_tipousuario"];


        // No permitir modificar el nombre "Administrador"
        
        // Verificar si es "Administrador" durante la edición
        if ($id_tipousuario !== "0") { 
            $dataTipousuario = $this->tipousuario->getTipousuarioById($id_tipousuario);
            if (count($dataTipousuario) > 0 && strtolower($dataTipousuario[0]["nombre_tipousuario"]) === "administrador" && strtolower($nombre) !== "Administrador") {
                echo json_encode([
                    'success' => false, 
                    'msg' => 'No se puede modificar el tipo de usuario "Administrador".'
                ]);
                return;
            }
        }

        // Validación: no permitir nombres vacíos o compuestos solo de espacios
        if (empty($nombre)) {
            echo json_encode(['success' => false, 'msg' => 'El nombre no puede estar vacío ni contener solo espacios.']);
            return;
        }

        // Validar si el nombre ya existe y no pertenece al mismo ID
        $dataTipousuario = $this->tipousuario->getTipousuarioByName($nombre);
        if (count($dataTipousuario) > 0 && $dataTipousuario[0]["id_tipousuario"] != $id_tipousuario) {
            echo json_encode(['success' => false, 'msg' => 'El nombre ya está en uso por otro tipo de usuario.']);
            return;
        }

        // Guardar o actualizar el registro
        if ($id_tipousuario == "0") { // Nuevo registro
            $this->tipousuario->save($_POST);
            echo json_encode(['success' => true, 'msg' => 'Tipo de usuario guardado con éxito.']);
        } else { // Actualización
            $this->tipousuario->update($_POST);
            echo json_encode(['success' => true, 'msg' => 'Tipo de usuario actualizado con éxito.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'msg' => 'Error inesperado: ' . $e->getMessage()]);
    }
}


    // Obtener un tipo de usuario por su ID
    public function getOneTipousuario() 
    {
        $id = $_GET["id"] ?? null;
        error_log("ID recibido: " . $id); // Verifica el ID recibido en los logs
    
        $records = $this->tipousuario->getTipousuarioById($id);
        error_log("Registros obtenidos: " . print_r($records, true)); // Verifica los registros obtenidos
    
        if (count($records) > 0) {
            echo json_encode(['success' => true, 'records' => $records]);
        } else {
            echo json_encode(['success' => false, 'msg' => 'El tipo de usuario no existe.']);
        }
    }
    
    // Eliminar un tipo de usuario por su ID
    public function deleteTipousuario()
    {
    $id_tipousuario = $_GET["id"];

      
     // Obtener datos del tipo de usuario
     $dataTipousuario = $this->tipousuario->getTipousuarioById($id_tipousuario);

     // Verificar si es "Administrador"
     if (count($dataTipousuario) > 0 && strtolower($dataTipousuario[0]["nombre_tipousuario"]) === "administrador") {
         echo json_encode([
             'success' => false, 
             'msg' => 'No se puede eliminar el tipo de usuario "Administrador".'
         ]);
         return;
     }

    // Verificar si el tipo de usuario está asociado a usuarios
    $relatedUsers = $this->tipousuario->getRelatedUsers($id_tipousuario); // Método en el modelo
    if (count($relatedUsers) > 0) {
        $info = array(
            'success' => false, 
            'msg' => 'No se puede eliminar el tipo de usuario porque está asociado a usuarios.'
        );
        echo json_encode($info);
        return; // Detener la ejecución si hay usuarios asociados
    }

    // Si no hay asociaciones, proceder con la eliminación
    $this->tipousuario->deleteTipousuario($id_tipousuario);
    $info = array('success' => true, 'msg' => 'Tipo de usuario eliminado con éxito.');
    echo json_encode($info);
}

}

