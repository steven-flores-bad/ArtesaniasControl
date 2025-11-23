<?php
require_once "app/models/db.class.php";

class Tipousuario extends BaseDeDatos
{
    // Método constructor
    public function __construct() 
    {
        parent::conectar();
    }

    // Obtener todos los tipos de usuario
    public function getAll() 
    {
        return $this->executeQuery("
            SELECT id_tipousuario AS id, nombre_tipousuario AS nombre 
            FROM t_tipousuario 
            ORDER BY nombre_tipousuario
        ");
    }

    // Guardar un nuevo tipo de usuario
    public function save($data)
    {
        return $this->executeInsert("
            INSERT INTO t_tipousuario SET
            nombre_tipousuario='{$data["nombre_tipousuario"]}'
        ");
    }

    // Obtener un tipo de usuario por ID
    public function getTipousuarioById($id)
    {
        return $this->executeQuery("
            SELECT id_tipousuario, nombre_tipousuario 
            FROM t_tipousuario 
            WHERE id_tipousuario='{$id}'
        ");
    }

    // Obtener un tipo de usuario por nombre
    public function getTipousuarioByName($nombre)
    {
        return $this->executeQuery("
            SELECT id_tipousuario, nombre_tipousuario 
            FROM t_tipousuario 
            WHERE nombre_tipousuario='{$nombre}'
        ");
    }

    // Actualizar un tipo de usuario
    public function update($data)
    {
        return $this->executeInsert("
            UPDATE t_tipousuario SET
            nombre_tipousuario='{$data["nombre_tipousuario"]}'
            WHERE id_tipousuario='{$data["id_tipousuario"]}'
        ");
    }

    // Eliminar un tipo de usuario por ID
    public function deleteTipousuario($id)
    {
        return $this->executeInsert("
            DELETE FROM t_tipousuario WHERE id_tipousuario = '{$id}'
        ");
    }

    public function getRelatedUsers($id_tipousuario)
    {
        return $this->executeQuery("
            SELECT * 
            FROM t_usuario 
            WHERE t_tipousuario_id_tipousuario = '{$id_tipousuario}'
        ");
    }

}

