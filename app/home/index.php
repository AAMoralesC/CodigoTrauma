<?php
include_once("../clases/template.php");
include_once("../clases/clsConexion.php");
include_once("../clases/clsConsultas.php");
include_once("../clases/clsLogin.php");

$objLogin = new clsLogin();
$T=new Template();
$T->set_file(array("Salida" => "home.html"));
$T->set_block("Salida","listaTour","listaTourT");

  
session_start();
if(isset($_SESSION['usuario']))
{
    /*if($datos_tour=$objLogin->obtieneTours())
    {
        foreach($datos_tour as $p_datos_tour)
        {
            $T->set_var(array("nombre"=>$p_datos_tour->nombre_tour,
                              "tipo"=>$p_datos_tour->descripcion,
                              "destino"=>$p_datos_tour->destino,
                              "ejecutivo"=>$p_datos_tour->nombre." ".$p_datos_tour->apPaterno,
                              "valor"=>$p_datos_tour->valor
            )); //

            $T->parse("listaTourT","listaTour",true);
        }
    }*/
    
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