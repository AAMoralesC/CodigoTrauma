<?php
include_once("../clases/template.php");
include_once("../clases/clsConexion.php");
include_once("../clases/clsConsultas.php");
include_once("../clases/clsLogin.php");

$objLogin = new clsLogin();
$T=new Template();
$T->set_file(array("Salida" => "turnos.html"));
$T->set_block("Salida","listaTour","listaTourT");

  
session_start();
if(isset($_SESSION['usuario']))
{
    $oculta='hidden';
    if($_SESSION['id_cargo']==1)
    {
        $oculta='visible';  
    }

    $T->set_var(array("usuario"=>$_SESSION['usuario'],
                      "oculta"=>$oculta));
}
else
{
    header('Location: ../login/');
    exit();
}




$T->parse("Salida","Salida");
$T->p("Salida");
?>