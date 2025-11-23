<?php
class MainController extends Controller {
    public function __construct($parametro) {
        // require_once "app/views/mainview.php";
        parent::__construct("main",$parametro);
    }

    public function listar() {
        $this->view->render("listar");
    }

    public function acercade() {
        echo "<h4>Acerca de</h4>";
    }
}