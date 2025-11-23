<?php
include_once "app/models/usuariosmodel.php";

class UsuariosController extends Controller {
    private $user;

    public function __construct($parametro) {
        // Instancia del modelo de usuario
       
        $this->user = new UsuariosModel();
        parent::__construct("usuarios", $parametro, true);

        
    }
    public function validarLogin() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
    
        // Llama al modelo para validar las credenciales
        $loginResult = $this->user->validarLogin($username, $password);
    
        if ($loginResult = $this->user->validarLogin($username, $password)) {
            if (!isset($loginResult['t_tipousuario_id_tipousuario'])) {
                echo json_encode([
                    "success" => false,
                    "msg" => "Error: No se encontró el tipo de usuario para este usuario."
                ]);
                return;
            }
        
            $_SESSION['user'] = $loginResult['nombre_usuario'];
            $_SESSION['user_tipo'] = $loginResult['user_tipo']; // Almacenar el tipo de usuario
            echo json_encode([
                "success" => true,
                "msg" => "Usuario correcto",
                "url" => URL . "dashboard"
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Usuario o contraseña incorrectos"
            ]);
        }
        
        
    }
    
    public function mostrarUsuarios() {
        // Verificar si el usuario tiene permisos de administrador
        if ($_SESSION['user_tipo'] !== 'Administrador') { // Basado en el tipo de usuario
            // Redirigir al dashboard si no es administrador
            header('Location: ' . URL . 'dashboard');
            exit;
        }
    
        // Instanciar el modelo de usuarios
        $this->user = new UsuariosModel();
        $usuarios = $this->user->getAllUsers(); // Método para obtener todos los usuarios
    
        // Incluir la vista para mostrar la lista de usuarios
        include __DIR__ . '/../views/usuariosview.php';
    }
    
    

    // Obtener todos los usuarios
    public function getAll() {
        $records = $this->user->getAll();
        if ($records) {
            echo json_encode(["success" => true, "records" => $records]);
        } else {
            echo json_encode(["success" => false, "msg" => "No se encontraron usuarios."]);
        }
    }
    public function save() {
        $data = $_POST;

         // Validar que la fecha de creación no esté vacía
        if (!isset($data['fechacreacion_usuario']) || empty($data['fechacreacion_usuario'])) {
            echo json_encode([
                "success" => false,
                "msg" => "La fecha de creación es obligatoria."
            ]);
            return; // Detenemos la ejecución si no cumple la validación
        }
        // Validar que el nombre de usuario solo contenga letras y números
        if (!preg_match('/^[a-zA-Z0-9\s]+$/', $data['nombre_usuario'])) {
            echo json_encode([
                "success" => false,
                "msg" => "El nombre de usuario solo puede contener letras, números y espacios."
            ]);
            return; // Detenemos la ejecución si no cumple la validación
        }
        
        // Validar que la contraseña tenga al menos 6 caracteres
        if (strlen($data['contraseña_usuario']) < 6) {
            echo json_encode([
                "success" => false,
                "msg" => "La contraseña debe tener al menos 6 caracteres."
            ]);
            return; // Detenemos la ejecución si no cumple la validación
        }
        //máximo
        if (strlen($data['contraseña_usuario']) > 30) {
        echo json_encode([
            "success" => false,
            "msg" => "La contraseña no puede tener más de 30 caracteres."
        ]);
        return;
        }
    
        // Continuamos con la lógica existente
        $result = $this->user->save($data);
    
        if ($result === true) {
            echo json_encode([
                "success" => true,
                "msg" => "Usuario guardado correctamente."
            ]);
        } elseif (is_array($result)) {
            echo json_encode([
                "success" => false,
                "msg" => $result['msg']
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Error al guardar el usuario."
            ]);
        }
    }
    
   

    public function getOneUser() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $user = $this->user->getOneUser($id); // Llama al modelo para obtener el usuario
    
            if ($user) {
                echo json_encode([
                    "success" => true,
                    "records" => $user
                ]);
            } else {
                echo json_encode([
                    "success" => false,
                    "msg" => "Usuario no encontrado."
                ]);
            }
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "ID no especificado."
            ]);
        }
    }
    
    // Eliminar un usuario
    public function deleteUser() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            // Verificar si el usuario es Administrador antes de eliminar
            $user = $this->user->getOneUser($id);
            if ($user && $user['tipo_usuario_nombre'] === 'Administrador') {
                echo json_encode(['success' => false, 'msg' => 'No se puede eliminar a un usuario con rol Administrador']);
                return;
            }
    
            $result = $this->user->deleteUser($id);
            if ($result) {
                echo json_encode(['success' => true, 'msg' => 'Usuario eliminado con éxito']);
            } else {
                echo json_encode(['success' => false, 'msg' => 'Error al eliminar el usuario']);
            }
        } else {
            echo json_encode(['success' => false, 'msg' => 'ID de usuario no especificado']);
        }
    }

    // Obtener datos del formulario (tipos de usuario y empleados)
    public function obtenerDatosFormulario() {
        $tiposUsuario = $this->user->getTiposUsuario(); 
        $empleados = $this->user->getEmpleados(); 
    
        $info = array('tiposUsuario' => $tiposUsuario, 'empleados' => $empleados);
        echo json_encode($info); 
    }
    //Cambio
    // Método para cambiar la contraseña sin pedir la contraseña actual
public function cambiarContraseña() {
    $id_usuario = $_POST['id_usuario'] ?? null;
    $nueva_contraseña = $_POST['nueva_contraseña'] ?? '';

    // Validaciones básicas
        if (!$id_usuario || strlen($nueva_contraseña) < 6 || strlen($nueva_contraseña) > 30) {
            echo json_encode(['success' => false, 'msg' => 'La contraseña debe tener entre 6 y 30 caracteres.']);
            return;
        }

    // Cargar el modelo
    $modelo = new UsuariosModel();
    $resultado = $modelo->actualizarContraseña($id_usuario, $nueva_contraseña);

    // Respuesta al cliente
    if ($resultado) {
        echo json_encode(['success' => true, 'msg' => 'Contraseña actualizada correctamente.']);
        } else {
            echo json_encode(['success' => false, 'msg' => 'No se pudo actualizar la contraseña.']);
        }
    } 
   
}
