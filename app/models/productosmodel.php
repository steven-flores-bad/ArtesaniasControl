<?php
require_once "app/models/db.class.php";

class Productos extends BaseDeDatos
{
    // Método constructor
    public function __construct() 
    {
        parent::conectar();
    }

    // Obtener todos los productos (incluyendo la foto)
    public function getAll()
    {
        return $this->executeQuery("
            SELECT 
                p.id_producto,
                p.nombre_producto,
                p.material_producto,
                p.proceso_de_fabricacion,
                p.existencia_producto,
                tp.cod_tipolinproducto,
                tp.nombre_linproducto AS nombre_linea,
                pr.identificador_unico,
                pr.nombre_proveedor,
                p.foto_producto,
                p.foto_producto_trasera
                
            FROM 
                t_producto p
            INNER JOIN 
                t_tipolinproducto tp ON p.t_tipolinproducto_cod_tipolinproducto = tp.cod_tipolinproducto
            INNER JOIN 
                t_proveedor pr ON p.t_proveedor_id_proveedor = pr.id_proveedor
            ORDER BY p.id_producto
        ");
    }
    


    // Guardar un nuevo producto (ahora incluye la foto)
    public function save($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert(" 
            INSERT INTO t_producto SET
            nombre_producto='{$data["nombre_producto"]}',
            material_producto='{$data["material_producto"]}',
            proceso_de_fabricacion='{$data["proceso_de_fabricacion"]}',
            existencia_producto='{$data["existencia_producto"]}',
            t_tipolinproducto_cod_tipolinproducto='{$data["t_tipolinproducto_cod_tipolinproducto"]}',
            t_proveedor_id_proveedor='{$data["t_proveedor_id_proveedor"]}',
            foto_producto='{$data["foto_producto"]}',
            foto_producto_trasera='{$data["foto_producto_trasera"]}'
        ");
    }

    // Obtener un producto por ID (incluye la foto)
    public function getProductoById($id)
    {
        return $this->executeQuery(" 
            SELECT 
                id_producto, 
                nombre_producto, material_producto, 
                proceso_de_fabricacion,
                existencia_producto, 
                t_tipolinproducto_cod_tipolinproducto, 
                t_proveedor_id_proveedor, 
                foto_producto,
                foto_producto_trasera 
            FROM 
                t_producto
            WHERE id_producto='{$id}'
        ");
    }

    public function getProductoByName($nombre)
    {
        return $this->executeQuery(" 
            SELECT 
                id_producto, 
                nombre_producto, 
                material_producto, 
                proceso_de_fabricacion,
                existencia_producto, 
                t_tipolinproducto_cod_tipolinproducto, 
                t_proveedor_id_proveedor, 
                foto_producto,
                foto_producto_trasera 
            FROM 
                t_producto
            WHERE nombre_producto='{$nombre}'
        ");
    }

    public function getProductoByNameAndProveedor($nombre, $proveedor)
    {
        return $this->executeQuery(" 
            SELECT id_producto 
            FROM t_producto 
            WHERE nombre_producto = '{$nombre}' AND t_proveedor_id_proveedor = '{$proveedor}'
        ");
    }

    public function getProductoByNameAndProveedorExcept($nombre, $proveedor, $id)
    {
        return $this->executeQuery(" 
            SELECT id_producto 
            FROM t_producto 
            WHERE nombre_producto = '{$nombre}' 
            AND t_proveedor_id_proveedor = '{$proveedor}'
            AND id_producto != '{$id}'
        ");
    }

    // Actualizar un producto (incluye actualización de foto)
    public function update($data)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        $sql = "UPDATE t_producto SET
            nombre_producto='{$data["nombre_producto"]}',
            material_producto='{$data["material_producto"]}',
            proceso_de_fabricacion='{$data["proceso_de_fabricacion"]}',
            existencia_producto='{$data["existencia_producto"]}',
            t_tipolinproducto_cod_tipolinproducto='{$data["t_tipolinproducto_cod_tipolinproducto"]}',
            t_proveedor_id_proveedor='{$data["t_proveedor_id_proveedor"]}'";
    
        // Solo actualizar foto si viene una nueva
        if (!empty($data["foto_producto"])) {
            $sql .= ", foto_producto='{$data["foto_producto"]}'";
        }

        // INICIO NUEVO - imagen trasera
        if (!empty($data["foto_producto_trasera"])) {
            $sql .= ", foto_producto_trasera='" . addslashes($data["foto_producto_trasera"]) . "'";
        }
        // FIN NUEVO - imagen trasera
    
        $sql .= " WHERE id_producto='{$data["id_producto"]}'";
    
        return $this->executeInsert($sql);
    }
    
    // Eliminar un producto por ID
    public function deleteProducto($id)
    {
        $usuario = $_SESSION['nombre_usuario'] ?? 'desconocido';
        $this->conexion->query("SET @usuario = '$usuario'");
        return $this->executeInsert(" 
            DELETE FROM t_producto WHERE id_producto = '{$id}'
        ");
    }
}
?>
