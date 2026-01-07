<?php
include_once("../clases/clsConexion.php");
include_once("../clases/clsConsultas.php");
include_once("../clases/clsAppCodTrauma.php");
include_once("../clases/template.php");

$obj = new clsAppCodTrauma();
$T=new Template();
$T->set_file(array("Salida" => "confirma.html"));

//echo "emergencia ".$_GET['id_emergencia']." usuario".$_GET['id_usuario'];
if (isset($_POST['carga'])) 
{
    if($obj->actualizaEstado($_GET['id_emergencia'],$_GET['id_usuario']))
    {
        header('Location: confirmaOK.html');
        exit();
    }
    
}

$T->parse("Salida","Salida");
$T->p("Salida");

?>