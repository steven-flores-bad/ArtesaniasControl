<?php
require_once "app/models/usuariosmodel.php";

class LoginController extends Controller {
    private $user;

    public function __construct($parametro) {
        $this->user = new UsuariosModel();
        parent::__construct("login", $parametro);
    }

    public function validar() {
        $user = $_POST["nombre_usuario"] ?? "";
        $pass = $_POST["contraseña_usuario"] ?? "";
        
        // Llamada al método validarLogin
        $record = $this->user->validarLogin($user, $pass);

        if ($record) {
            // Si el usuario es correcto
            $info = array('success' => true, 'msg' => "Usuario correcto", 'url' => URL . "dashboard");

            if (!isset($_SESSION)) {
                session_start();
            }

            $_SESSION["id_usuario"] = $record["id_usuario"];
            $_SESSION["tipo_usuario_id"] = $record["t_tipousuario_id_tipousuario"]; // ID del tipo de usuario
            $_SESSION["nombre_usuario"] = $record["nombre_usuario"];
            $_SESSION["empleado_id"] = $record["t_empleado_id_empleado"];
            $_SESSION["user"] = "{$record["nombre_usuario"]}";
            $_SESSION["user_tipo"] = $record["user_tipo"]; // Tipo de usuario


     
            

        } else {
            // Si el usuario no es encontrado o la contraseña es incorrecta
            $info = array('success' => false, 'msg' => "El Nombre de usuario o la Contraseña son incorrectos");
        }

        // Devolver la respuesta en formato JSON
        echo json_encode($info);
    }

    public function cerrar() {
        if (!isset($_SESSION)) {
            session_start();
        }
        session_destroy();
        $this->view->render("login");
    }
}

