<?php
require_once "app/models/db.class.php";
class Inventario extends BaseDeDatos {

        //Crearle el metodo constructor
        public function __construct() {
            parent::conectar();
        }

        public function validarLogin($user, $pass) {
            //Ejecutamos la consulta
            $result = $this->conexion->query("Select id_user, usuario, nombres, apellidos, tipo, foto from usuarios where usuario='{$user}' and password=sha1('{$pass}') ");
            // Select id_user, usuario, nombres, apellidos, tipo, foto from usuarios where usuario='admin' and password=sha1('catolica')
            // usuario = admin' and 1=1; update usuarios set password  # 
            // Select id_user, usuario, nombres, apellidos, tipo, foto from usuarios where usuario='admin' and 1=1 #' and password=sha1('catolica')
            if ($record=$result->fetch_assoc()) {
                return $record;
            } else {
                return false;
            }
        }

        public function getAll(){
            $result = $this->conexion->query("Select id_user, usuario, nombres, 
            apellidos, tipo from usuarios order by usuario");
            echo $this->conexion->error;
            $records=array();
            while ($row=$result->fetch_assoc()){
                $records[]=$row;
            }
            return $records;
        }
}