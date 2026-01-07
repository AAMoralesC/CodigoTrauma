<?php
include_once("../clases/template.php");
include_once("../clases/clsConexion.php");
include_once("../clases/clsConsultas.php");
include_once("../clases/clsAppCodTrauma.php");

$obj = new clsAppCodTrauma();
$T=new Template();
$T->set_file(array("Salida" => "seguimiento_emergencia.html"));
$T->set_block("Salida","rowEmergencias","rowEmergenciasT");

   
session_start();
if(isset($_SESSION['usuario']))
{
    

    if($datos=$obj->obtieneListadoEmergencias())
    {
        foreach($datos as $p_datos)
        {

            if($p_datos->nivel_emergencia =="C1-Grave")
                $color="red";
            elseif ($p_datos->nivel_emergencia =="C2-Mediana Gravedad")
                $color="orange";
            elseif ($p_datos->nivel_emergencia =="C3-Menos Grave")
                $color="gold";            
            elseif ($p_datos->nivel_emergencia =="C4-Leve")
                $color="green";                
             elseif ($p_datos->nivel_emergencia =="C5-Atención General")
                $color="lightblue";


            $T->set_var(array("tipo_emergencia"=>$p_datos->nombre_emergencia,
                              "descripcion_emergencia"=>$p_datos->descripcion_emergencia,
                              "nivel_emergencia"=>$p_datos->nivel_emergencia,
                              "color-emergencia"=>$color,
                              "id_emergencia"=>$p_datos->id_emergencia
            ));

            $T->parse("rowEmergenciasT","rowEmergencias",true);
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