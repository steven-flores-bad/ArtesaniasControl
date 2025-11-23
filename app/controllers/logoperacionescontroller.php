<?php
require_once "app/models/logoperacionesmodel.php";

class LogoperacionesController extends Controller 
{
    private $logs;

    public function __construct($parametro)
    {
        $this->logs = new Operaciones(); // modelo: logoperacionesmodel.php
        parent::__construct("logoperaciones", $parametro, true);
    }

    public function mostrarOperaciones()
    {
        header("Content-Type: application/json");
        $datos = $this->logs->getAllLogs();
        echo json_encode([
            "success" => true,
            "records" => $datos
        ]);
    }
}
