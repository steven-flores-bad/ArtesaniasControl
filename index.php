<?php
date_default_timezone_set('America/El_Salvador');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
define("URL","/Artesania/");

// LÍNEA NECESARIA PARA QUE FUNCIONE MPDF
require_once __DIR__ . '/vendor/autoload.php';
require_once "app/controllers/controller.php";
require_once "app/controllers/errorescontroller.php";
$url=$_GET["action"] ?? "";
$url=rtrim($url,"/");
$url=explode("/",$url);

//echo $url;
//print_r($url);
if (empty($url[0])) {
 //   echo "Metodo Main";
    $archivoController="app/controllers/login";
    $url[0]="login";
}else {
  //  echo "Metodo {$url[0]}";
    $archivoController= "app/controllers/{$url[0]}";

}
$archivoController.="controller.php";
//echo $archivoController;
if (file_exists($archivoController)) {
    require_once $archivoController;
    $url[0].="controller";
    $parametro=$url[1] ?? "";
    new $url[0]($parametro);//creamos el objeto del controlador
} else {
   new ErroresController();
}
