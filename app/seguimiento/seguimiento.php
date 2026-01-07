<?php
include_once("../clases/template.php");
include_once("../clases/clsConexion.php");
include_once("../clases/clsConsultas.php");
include_once("../clases/clsAppCodTrauma.php");
include_once("../clases/api.php");

$obj = new clsAppCodTrauma();
$objApi = new API();
$T=new Template();
$T->set_file(array("Salida" => "seguimiento.html"));
$T->set_block("Salida","listaEmergencia","listaEmergenciaT");

   
session_start();
$ocultaAlerta='hidden';
if(isset($_SESSION['usuario']))
{  
    if($datos=$obj->obtieneListadoDeUsuariosNotificados($_GET['id_emergencia']))
    {
        $i=0;
        foreach($datos as $p_datos)
        {
            $i++;
            $estado="2.png";
            if($p_datos->responde=="si")
            {
                 $estado="1.png";
            }


            $T->set_var(array("nombre"=>$p_datos->nombre." ".$p_datos->apellidoP,
                              "notificacion"=>"Enviada",
                              "estado"=>$estado,
                              "i"=>$i
            ));

            $T->parse("listaEmergenciaT","listaEmergencia",true);
        }
    }
    
    
    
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