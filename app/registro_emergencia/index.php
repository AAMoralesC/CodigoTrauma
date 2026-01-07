<?php
include_once("../clases/template.php");
include_once("../clases/clsConexion.php");
include_once("../clases/clsConsultas.php");
include_once("../clases/clsAppCodTrauma.php");
include_once("../clases/api.php");

$obj = new clsAppCodTrauma();
$objApi = new API();
$T=new Template();
$T->set_file(array("Salida" => "registro_emergencia.html"));
$T->set_block("Salida","listaEmergencia","listaEmergenciaT");

   
session_start();
$ocultaAlerta='hidden';
if(isset($_SESSION['usuario']))
{  
    if(isset($_POST['registrar']))
    {
        //ingresar registro de emergencia
        if($id=$obj->ingresaRegistroEmergencia($_POST['id_tipo_emergencia'],$_POST['descripcion_emergencia'],$_POST['cant_pacientes'],$_POST['nivel_emergencia'],$_SESSION['id_usuario']))
        {
            //AQUI RUTINA PARA ENVIAR MENSAJE DE TEXTO
            if($_POST['nivel_emergencia'] =='C1-Grave')
            {
                //obtener todos los usuarios del turno
                if($usuarios=$obj->obtieneUsuariosTurno())
                {
                    foreach($usuarios as $pUsuarios)
                    {
                        //insertar todos los usuarios a tabla alerta para realizar el seguimiento
                        if($obj->ingresaUsuariosSeguimientos($id,$pUsuarios->id_usuario))
                        {
                           //if($pUsuarios->id_usuario==1)
                           //{
                             $objApi->enviaNotificacion('{"to":"'.$pUsuarios->telefono.'"}',$_POST['nivel_emergencia'],$id,$pUsuarios->id_usuario);
                             $ocultaAlerta='visible';
                           //}                        
                        }
                    }
                }  
            }
        }
    }



    if($datos=$obj->obtieneListadoDeEmergencias())
    {
        foreach($datos as $p_datos)
        {
            $T->set_var(array("id_tipo_emergencia"=>$p_datos->id_tipo_emergencia,
                              "descripcion_emergencia"=>$p_datos->nombre_emergencia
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
                      "oculta"=>$oculta,
                      "ocultaAlerta"=>$ocultaAlerta));
}
else
{
    header('Location: ../login/');
    exit();
}




$T->parse("Salida","Salida");
$T->p("Salida");
?>