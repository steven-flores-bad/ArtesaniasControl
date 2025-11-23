<?php
include_once "app/models/inventariomodel.php";
class InventarioController extends Controller {
    private $user;
    public function __construct($parametro) {
        $this->user=new Inventario();
        parent::__construct("inventario",$parametro, true);
    }

    public function getAll(){
        $records=$this->user->getAll();
        $info=array("success"=>true,"records"=>$records);
        echo json_encode($info);

    }
}