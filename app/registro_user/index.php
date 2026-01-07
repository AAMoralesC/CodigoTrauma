<?php
include_once("../clases/template.php");
include_once("../clases/clsConexion.php");
include_once("../clases/clsConsultas.php");
include_once("../clases/clsAppCodTrauma.php");

$obj = new clsAppCodTrauma();
$T=new Template();
$T->set_file(array("Salida" => "registro_usuario.html"));
$T->set_block("Salida","rowCargo","rowCargoT");
$T->set_block("Salida","rowEspecialidad","rowEspecialidadT");

   
session_start();
if(isset($_SESSION['usuario']))
{
    
    if(isset($_POST['registrar']))
    {
        //ingresar registro de emergencia
        if($obj->registroUsuario($_POST['rut'],$_POST['nombre'],$_POST['paterno'],$_POST['cargo'],$_POST['especialidad'],$_POST['direccion'],$_POST['correo'],$_POST['celular'],$_POST['clave']))
        {
           
        }
    }

    if($datos=$obj->obtieneListadoCargos())
    {
        foreach($datos as $p_datos)
        {
            $T->set_var(array("id_cargo"=>$p_datos->id_cargo,
                              "descripcion_cargo"=>$p_datos->nombre_cargo
            ));

            $T->parse("rowCargoT","rowCargo",true);
        }
    }

    if($datos=$obj->obtieneListadoEspecialidad())
    {
        foreach($datos as $p_datos)
        {
            $T->set_var(array("id_especialidad"=>$p_datos->id_especialidad,
                              "descripcion_especialidad"=>$p_datos->nombre_especialidad
            ));

            $T->parse("rowEspecialidadT","rowEspecialidad",true);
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