<?php
require_once "app/models/db.class.php";

class Tipolinproductos extends BaseDeDatos
{
    // Método constructor
    public function __construct() 
    {
        parent::conectar();
    }

    // Obtener todos los tipos de línea de productos
    public function getAll() 
    {
        return $this->executeQuery("
            SELECT cod_tipolinproducto, nombre_linproducto, descripcion_linproducto 
            FROM t_tipolinproducto 
            ORDER BY nombre_linproducto
        ");
    }

    // Guardar un nuevo tipo de línea de producto
    public function save($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            INSERT INTO t_tipolinproducto SET
            nombre_linproducto='{$data["nombre_linproducto"]}',
            descripcion_linproducto='{$data["descripcion_linproducto"]}'
        ");
    }

    // Obtener un tipo de línea de producto por ID
    public function getTipolinProductoById($id)
    {
        return $this->executeQuery("
            SELECT cod_tipolinproducto, nombre_linproducto, descripcion_linproducto 
            FROM t_tipolinproducto 
            WHERE cod_tipolinproducto='{$id}'
        ");
    }

    // Actualizar un tipo de línea de producto
    public function update($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            UPDATE t_tipolinproducto SET
            nombre_linproducto='{$data["nombre_linproducto"]}',
            descripcion_linproducto='{$data["descripcion_linproducto"]}'
            WHERE cod_tipolinproducto='{$data["cod_tipolinproducto"]}'
        ");
    }

    // Eliminar un tipo de línea de producto por ID
    public function deleteTipolinProducto($id)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert("
            DELETE FROM t_tipolinproducto WHERE cod_tipolinproducto = '{$id}'
        ");
    }

    // Verificar si un nombre ya existe
public function exists($nombre, $id = null)
{
    $query = "SELECT COUNT(*) as count FROM t_tipolinproducto WHERE nombre_linproducto = ?";
    $params = [$nombre];

    if ($id) {
        $query .= " AND cod_tipolinproducto != ?";
        $params[] = $id;
    }

    $stmt = $this->conexion->prepare($query);
    $stmt->bind_param(str_repeat("s", count($params)), ...$params); // Vincula los parámetros
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    return $result['count'] > 0; // Devuelve true si ya existe
}

    
}



