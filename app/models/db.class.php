<?php
class BaseDeDatos {
    // Propiedades
    protected $conexion;
    protected $isConnected = false;

    // Método para conectar a la base de datos
    public function conectar() {
        // Conectar a la base de datos 'bd_artesanias' con el usuario 'root'
        $this->conexion = new mysqli("localhost", "root", "catolica", "Artesanias_Adelita");

        if ($this->conexion->connect_error) {
            echo "Error de conexión: {$this->conexion->connect_error}";
            $this->isConnected = false;
        } else {
            $this->isConnected = true;
        }
        return $this->isConnected;
    }

    // Método para ejecutar una consulta que puede devolver o no resultados
    public function executeQuery($sql) {
        $result = $this->conexion->query($sql);
       
        // Si el resultado es "true", fue una consulta que no devuelve filas (como INSERT, UPDATE o DELETE)
        if ($result === true) {
            return true;
        }

        // Si el resultado es falso, hubo un error en la consulta
        if ($result === false) {
            error_log("Error en la consulta SQL: " . $this->conexion->error . " | Consulta: " . $sql);
            throw new Exception("Error en la consulta SQL: " . $this->conexion->error);
        }

        // Si llega aquí, es una consulta SELECT que devolvió un conjunto de resultados
        $records = array();
        while ($row = $result->fetch_assoc()) {
            $records[] = $row;
        }
        return $records; 
    }

    public function executeInsert($sql) {
        $resultado = $this->conexion->query($sql);
        if ($this->conexion->error) {
            throw new Exception("Error en la inserción SQL: " . $this->conexion->error);
        }
        return $resultado === true; // Retorna `true` si la inserción fue exitosa
    }

    public function executeDelete($sql) {
        $this->conexion->query($sql);
        if ($this->conexion->error) {
            throw new Exception("Error en la eliminación SQL: " . $this->conexion->error);
        }
        return $this->conexion->affected_rows;
    }

    public function executeUpdate($sql) {
        $this->conexion->query($sql);
        if ($this->conexion->error) {
            throw new Exception("Error en la actualización SQL: " . $this->conexion->error);
        }
        return $this->conexion->affected_rows;
    }

    // Método para manejar transacciones y ejecutar múltiples consultas
    public function executeTransaction($queries) {
        $this->conexion->begin_transaction();
        try {
            foreach ($queries as $query) {
                $this->conexion->query($query);
                if ($this->conexion->error) {
                    throw new Exception("Error en la consulta: " . $query . " | " . $this->conexion->error);
                }
            }
            $this->conexion->commit();
            return true;
        } catch (Exception $e) {
            $this->conexion->rollback();
            error_log("Transacción fallida: " . $e->getMessage());
            return false;
        }
    }
    //Para permisos(no borrar)
    public function escape($valor) {
    return $this->conexion->real_escape_string($valor);
    }
}




