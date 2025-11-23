<?php
require_once "app/models/db.class.php";

class Cliente extends BaseDeDatos 
{
    // Constructor para conectar a la base de datos
    public function __construct() 
    {
        parent::conectar();
    }

    // Obtener todos los clientes
    public function getAllClientes() 
    {
        return $this->executeQuery("
            SELECT id_cliente, dui_cliente, nombre_cliente, telefono_cliente
            FROM t_cliente
            ORDER BY nombre_cliente
        ");
    }

    // Guardar un nuevo cliente
    public function saveCliente($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            INSERT INTO t_cliente SET
            dui_cliente = '{$data["dui_cliente"]}',
            nombre_cliente = '{$data["nombre_cliente"]}',
            telefono_cliente = '{$data["telefono_cliente"]}'
        ");
    }

        // Obtener proveedor por DUI
    public function getClienteByDUI($dui)
    {
        return $this->executeQuery("
            SELECT id_cliente, dui_cliente, nombre_cliente, telefono_cliente
            FROM t_cliente
            WHERE dui_cliente='{$dui}'
        ");
    }
        // Obtener proveedor por telefono
    public function getClienteByTelefono($telefono)
    {
        return $this->executeQuery("
            SELECT id_cliente, dui_cliente, nombre_cliente, telefono_cliente
            FROM t_cliente
            WHERE telefono_cliente='{$telefono}'
        ");
    }

    // Obtener un cliente por su ID
    public function getClienteById($id)
    {
        return $this->executeQuery("
            SELECT id_cliente, dui_cliente, nombre_cliente, telefono_cliente
            FROM t_cliente
            WHERE id_cliente = '{$id}'
        ");
    }

    // Eliminar un cliente por su ID
    public function deleteCliente($id)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeDelete("
            DELETE FROM t_cliente
            WHERE id_cliente = '{$id}'
        ");
    }

    // Actualizar un cliente existente
    public function updateCliente($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeQuery("
            UPDATE t_cliente SET
            dui_cliente = '{$data["dui_cliente"]}',
            nombre_cliente = '{$data["nombre_cliente"]}',
            telefono_cliente = '{$data["telefono_cliente"]}'
            WHERE id_cliente = '{$data["id_cliente"]}'
        ");
    }
}
?>


