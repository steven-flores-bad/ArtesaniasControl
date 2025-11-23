<?php
require_once "app/models/db.class.php";
class Proveedores extends BaseDeDatos
{

    // Crearle el método constructor
    public function __construct() 
    {
        parent::conectar();
    }

    // Obtener todos los proveedores
    public function getAll() {
        return $this->executeQuery("
            SELECT id_proveedor, identificador_unico, nombre_proveedor, direccion_proveedor, telefono_proveedor 
            FROM t_proveedor 
            ORDER BY nombre_proveedor
        ");
    }

    // Guardar nuevo proveedor
    public function save($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            INSERT INTO t_proveedor SET
            nombre_proveedor='{$data["nombre_proveedor"]}',
            direccion_proveedor='{$data["direccion_proveedor"]}',
            telefono_proveedor='{$data["telefono_proveedor"]}'
        ");
    }
    // Obtener proveedor por telefono
    public function getProveedorByTelefono($telefono)
    {
        return $this->executeQuery("
            SELECT id_proveedor, identificador_unico, nombre_proveedor, direccion_proveedor, telefono_proveedor 
            FROM t_proveedor
            WHERE telefono_proveedor='{$telefono}'
        ");
    }

    // Obtener un proveedor por su ID
    public function getOneProveedor($id)
    {
        return $this->executeQuery("
            SELECT id_proveedor, identificador_unico, nombre_proveedor, direccion_proveedor, telefono_proveedor 
            FROM t_proveedor 
            WHERE id_proveedor='{$id}'
        ");
    }
    /////////////////////////////////////
    public function update($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            UPDATE t_proveedor SET
            nombre_proveedor='{$data["nombre_proveedor"]}',
            direccion_proveedor='{$data["direccion_proveedor"]}',
            telefono_proveedor='{$data["telefono_proveedor"]}'
            WHERE id_proveedor={$data["id_proveedor"]}
        ");
    }
    //////////////////////////////////////
    public function deleteProveedor($id)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            DELETE FROM t_proveedor WHERE id_proveedor = '{$id}'
        ");
    }


}





