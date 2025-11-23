<?php
require_once "app/models/db.class.php";

class UsuariosModel extends BaseDeDatos {

    // Método constructor para conectar a la base de datos
    public function __construct() {
        parent::conectar();
    }

    
    // Validar login
    public function validarLogin($user, $pass) {
        $sql = "
            SELECT 
                u.id_usuario, 
                u.nombre_usuario, 
                u.fechacreacion_usuario, 
                u.t_tipousuario_id_tipousuario, 
                tu.nombre_tipousuario AS user_tipo, -- Obtener el nombre del tipo de usuario
                u.t_empleado_id_empleado
            FROM t_usuario u
            LEFT JOIN t_tipousuario tu ON u.t_tipousuario_id_tipousuario = tu.id_tipousuario
            WHERE u.nombre_usuario = '{$user}' 
            AND u.contraseña_usuario = sha1('{$pass}')
        ";
    
        $result = $this->conexion->query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    
    
    public function getAllUsers() {
        $query = "
            SELECT 
                u.id_usuario, 
                u.nombre_usuario, 
                DATE_FORMAT(u.fechacreacion_usuario, '%d-%m-%Y') AS fechacreacion_usuario, 
                tu.nombre_tipousuario AS tipo_usuario_nombre, -- Asegúrate de incluir este campo
                e.nombre_empleado
            FROM t_usuario u
            LEFT JOIN t_tipousuario tu ON u.t_tipousuario_id_tipousuario = tu.id_tipousuario
            LEFT JOIN t_empleado e ON u.t_empleado_id_empleado = e.id_empleado
        ";
        $result = $this->conexion->query($query);
    
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC); // Devuelve los registros como un arreglo asociativo
        } else {
            return [];
        }
    }
    
       

    //Obtener usuarios por ID de usuario
    public function getAll() {
        $query = "
            SELECT 
                u.id_usuario, 
                u.nombre_usuario, 
                DATE_FORMAT(u.fechacreacion_usuario, '%d-%m-%Y') AS fechacreacion_usuario, 
                tu.nombre_tipousuario AS tipo_usuario_nombre,
                e.nombre_empleado
            FROM t_usuario u
            LEFT JOIN t_tipousuario tu ON u.t_tipousuario_id_tipousuario = tu.id_tipousuario
            LEFT JOIN t_empleado e ON u.t_empleado_id_empleado = e.id_empleado
        ";
        $result = $this->conexion->query($query);
    
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC); // Devuelve los registros como un arreglo asociativo
        } else {
            // Manejo de errores
            return [];
        }
    }
    
     // Guardar un nuevo usuario
     public function save($data) {
        // Validar longitud mínima de la contraseña solo si se proporciona una nueva
        if (!empty($data['contraseña_usuario']) && $data['contraseña_usuario'] !== '********' && strlen($data['contraseña_usuario']) < 6) {
            return [
                "success" => false,
                "msg" => "La contraseña debe tener al menos 6 caracteres."
            ];
        }

        //Validar longitud máxima de caracteres para la contraseña
        if (!empty($data['contraseña_usuario']) && strlen($data['contraseña_usuario']) > 30) {
            return [
                "success" => false,
                "msg" => "La contraseña no puede tener más de 30 caracteres."
            ];
        }

        // Validar que el nombre de usuario solo contenga letras y números
        if (!preg_match('/^[a-zA-Z0-9\s]+$/', $data['nombre_usuario'])) {
            return [
                "success" => false,
                "msg" => "El nombre de usuario solo puede contener letras, números y espacios."
            ];
        }
        
        
    
        // Bloquear cambios en el nombre del Administrador
        if ($data['id_usuario'] == 1 && $data['nombre_usuario'] !== 'Lilian Yolanda') {
            return false;
        }
        
        // Verificar si el nombre de usuario ya existe
        if ($this->isUsernameTaken($data['nombre_usuario'], $data['id_usuario'])) {
            return [
                "success" => false,
                "msg" => "El nombre de usuario ya está en uso. Por favor, elige otro."
            ];
        }
    
        // Encriptar la contraseña solo si se proporciona una nueva y no es "********"
        $contraseñaHash = !empty($data['contraseña_usuario']) && $data['contraseña_usuario'] !== '********'
            ? sha1($data['contraseña_usuario'])
            : null;
    
        if ($data['id_usuario'] == 0) {
            // Inserción de nuevo usuario
            $sql = "INSERT INTO t_usuario (nombre_usuario, contraseña_usuario, fechacreacion_usuario, 
                                           t_tipousuario_id_tipousuario, t_empleado_id_empleado) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conexion->prepare($sql);
    
            $stmt->bind_param(
                "sssss",
                $data['nombre_usuario'],
                $contraseñaHash,
                $data['fechacreacion_usuario'],
                $data['t_tipousuario_id_tipousuario'],
                $data['t_empleado_id_empleado']
            );
    
            if (!$stmt->execute()) {
                return [
                    "success" => false,
                    "msg" => "Error al ejecutar el INSERT: " . $stmt->error
                ];
            }
    
            return true;
        } else {
            // Actualización de usuario existente
            $sql = $contraseñaHash
                ? "UPDATE t_usuario SET nombre_usuario = ?, contraseña_usuario = ?, fechacreacion_usuario = ?, 
                    t_tipousuario_id_tipousuario = ?, t_empleado_id_empleado = ? WHERE id_usuario = ?"
                : "UPDATE t_usuario SET nombre_usuario = ?, fechacreacion_usuario = ?, 
                    t_tipousuario_id_tipousuario = ?, t_empleado_id_empleado = ? WHERE id_usuario = ?";
            $stmt = $this->conexion->prepare($sql);
    
            if ($contraseñaHash) {
                $stmt->bind_param(
                    "sssssi",
                    $data['nombre_usuario'],
                    $contraseñaHash,
                    $data['fechacreacion_usuario'],
                    $data['t_tipousuario_id_tipousuario'],
                    $data['t_empleado_id_empleado'],
                    $data['id_usuario']
                );
            } else {
                $stmt->bind_param(
                    "ssssi",
                    $data['nombre_usuario'],
                    $data['fechacreacion_usuario'],
                    $data['t_tipousuario_id_tipousuario'],
                    $data['t_empleado_id_empleado'],
                    $data['id_usuario']
                );
            }
    
            if (!$stmt->execute()) {
                return [
                    "success" => false,
                    "msg" => "Error al ejecutar el UPDATE: " . $stmt->error
                ];
            }
    
            return true;
        }
    }
    

    // Actualizar un usuario existente sin cambiar la contraseña
    public function update($data) {
        $sql = "
            UPDATE t_usuario 
            SET 
                nombre_usuario = '{$data['nombre_usuario']}',
                fechacreacion_usuario = '{$data['fechacreacion_usuario']}',
                t_tipousuario_id_tipousuario = '{$data['t_tipousuario_id_tipousuario']}',
                t_empleado_id_empleado = '{$data['t_empleado_id_empleado']}'
            WHERE id_usuario = '{$data['id_usuario']}'
        ";
        return $this->conexion->query($sql);
    }

    // Actualizar solo la contraseña de un usuario
    public function actualizarContraseña($id_usuario, $nueva_contraseña) {
        // Validar longitud mínima y maxima de la nueva contraseña
        if (strlen($nueva_contraseña) < 6 || strlen($nueva_contraseña) > 30) {
        return false; 
        }

    
        $sql = "
            UPDATE t_usuario 
            SET contraseña_usuario = sha1('{$nueva_contraseña}')
            WHERE id_usuario = '{$id_usuario}'
        ";
        return $this->conexion->query($sql);
    }
    

    // Verificar la contraseña actual del usuario
    public function verificarContraseñaActual($id_usuario, $contraseña_actual) {
        $sql = "
            SELECT id_usuario 
            FROM t_usuario 
            WHERE id_usuario = '{$id_usuario}' 
            AND contraseña_usuario = sha1('{$contraseña_actual}')
        ";
        $result = $this->conexion->query($sql);
        return $result->num_rows > 0;
    }

    
    public function getUserByName($user) {
        $sql = "SELECT id_usuario, nombre_usuario FROM t_usuario WHERE nombre_usuario = '{$user}'";
        return $this->executeQuery($sql);
    }
    

    public function getOneUser($id) {
        $sql = "
            SELECT 
                u.id_usuario, 
                u.nombre_usuario, 
                u.t_tipousuario_id_tipousuario, -- Incluir este campo para asignar el ID en el formulario
                tu.nombre_tipousuario AS tipo_usuario_nombre, -- Alias para el nombre del tipo de usuario
                u.fechacreacion_usuario,
                u.t_empleado_id_empleado
            FROM t_usuario u
            LEFT JOIN t_tipousuario tu ON u.t_tipousuario_id_tipousuario = tu.id_tipousuario
            WHERE u.id_usuario = ?
        ";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }
         

    // Obtener tipos de usuario
    public function getTiposUsuario() {
        $sql = "SELECT id_tipousuario, nombre_tipousuario FROM t_tipousuario";
        $result = $this->conexion->query($sql);
        
        if ($result) {
            $tipos = [];
            while ($row = $result->fetch_assoc()) {
                $tipos[] = $row;
            }
            return $tipos;
        } else {
            die("Error al obtener tipos de usuario: " . $this->conexion->error);
        }
    }
    
    
    // Obtener lista de empleados
    public function getEmpleados() {
        $result = $this->conexion->query("SELECT id_empleado, nombre_empleado FROM t_empleado");
        $empleados = array();
        while ($row = $result->fetch_assoc()) {
            $empleados[] = $row;
        }
        return $empleados;
    }
    
    public function deleteUser($id) {
        $sql = "DELETE FROM t_usuario WHERE id_usuario = {$id}";
        return $this->conexion->query($sql);
    }
    public function isUsernameTaken($nombre_usuario, $id_usuario = 0) {
        $sql = "SELECT COUNT(*) as total FROM t_usuario WHERE nombre_usuario = ? AND id_usuario != ?";
        $stmt = $this->conexion->prepare($sql);
    
        if (!$stmt) {
            die("Error en la preparación de la consulta: " . $this->conexion->error);
        }
    
        $stmt->bind_param("si", $nombre_usuario, $id_usuario);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
    
        return $result['total'] > 0; // Retorna true si el nombre ya está tomado
    }
       


}
