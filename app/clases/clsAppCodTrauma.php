<?php
class clsAppCodTrauma
{
	
	public function ingresaRegistroEmergencia($id_tipo_emergencia,$descripcion_emergencia,$cant_pacientes,$nivel_emergencia,$id_usuario)
	{
		$ObjConsultas=new clsConsultas();
		$tabla=" emergencia ";
		$campos=" id_tipo_emergencia,descripcion_emergencia,cant_pacientes,nivel_emergencia,fecha_emergencia,id_usuario";
		$valores=" '$id_tipo_emergencia','$descripcion_emergencia','$cant_pacientes','$nivel_emergencia',NOW(),'$id_usuario'";
		$devolverID=true;
		$debugSQL=false;
		if ($id=$ObjConsultas->ingresaDatos($campos,$valores,$tabla,$devolverID,$debugSQL))
		{
			return $id;
		}
		else
		{
			return false;
		}
	}

	public function registroUsuario($rut,$nombre,$apellidoP,$id_cargo,$id_especialidad,$direccion,$correo,$celular,$clave)
	{
		$PassEncriptada = hash_hmac('md5',$clave,'secret');	
		$ObjConsultas=new clsConsultas();
		$tabla=" usuario ";
		$campos=" rut,nombre,apellidoP,id_cargo,id_especialidad,direccion,email,telefono,clave";
		$valores=" '$rut','$nombre','$apellidoP','$id_cargo','$id_especialidad','$direccion','$correo','$celular','$PassEncriptada'";
		$devolverID=true;
		$debugSQL=false;
		if ($id=$ObjConsultas->ingresaDatos($campos,$valores,$tabla,$devolverID,$debugSQL))
		{
			return true;
		}
		else
		{
			return false;
		}
	}


	public function obtieneListadoDeEmergencias()
	{
		$ObjConsultas=new clsConsultas();
		$campos="*";
		$tabla=" tipo_emergencia ";
		$donde=false; 
		$ordenadoPor=" nombre_emergencia ASC";
		$tipoColeccion="object";
		$siEsUnSoloDatoSaqueIgualArreglo=true;
		$debugSQL=false;
		if ($datos=$ObjConsultas->obtieneDatos($campos,$tabla,$donde,$ordenadoPor,$tipoColeccion,$siEsUnSoloDatoSaqueIgualArreglo,$debugSQL))
		{
			return $datos;
		}
		else
		{
			return false;
		}
	}

	public function obtieneListadoCargos()
	{
		$ObjConsultas=new clsConsultas();
		$campos="*";
		$tabla=" cargo ";
		$donde=false; 
		$ordenadoPor=" nombre_cargo ASC";
		$tipoColeccion="object";
		$siEsUnSoloDatoSaqueIgualArreglo=true;
		$debugSQL=false;
		if ($datos=$ObjConsultas->obtieneDatos($campos,$tabla,$donde,$ordenadoPor,$tipoColeccion,$siEsUnSoloDatoSaqueIgualArreglo,$debugSQL))
		{
			return $datos;
		}
		else
		{
			return false;
		}
	}

	public function obtieneListadoEspecialidad()
	{
		$ObjConsultas=new clsConsultas();
		$campos="*";
		$tabla=" especialidad ";
		$donde=false; 
		$ordenadoPor=" nombre_especialidad ASC";
		$tipoColeccion="object";
		$siEsUnSoloDatoSaqueIgualArreglo=true;
		$debugSQL=false;
		if ($datos=$ObjConsultas->obtieneDatos($campos,$tabla,$donde,$ordenadoPor,$tipoColeccion,$siEsUnSoloDatoSaqueIgualArreglo,$debugSQL))
		{
			return $datos;
		}
		else
		{
			return false;
		}
	}

	public function obtieneListadoEmergencias()
	{
		$ObjConsultas=new clsConsultas();
		$campos=" b.nombre_emergencia,a.fecha_emergencia,a.descripcion_emergencia,a.nivel_emergencia,a.id_emergencia";
		$tabla=" emergencia a, tipo_emergencia b";
		$donde=" b.id_tipo_emergencia=a.id_tipo_emergencia "; 
		$ordenadoPor=" a.fecha_emergencia DESC";
		$tipoColeccion="object";
		$siEsUnSoloDatoSaqueIgualArreglo=true;
		$debugSQL=false;
		if ($datos=$ObjConsultas->obtieneDatos($campos,$tabla,$donde,$ordenadoPor,$tipoColeccion,$siEsUnSoloDatoSaqueIgualArreglo,$debugSQL))
		{
			return $datos;
		}
		else
		{
			return false;
		}
	}


	public function obtieneUsuariosTurno()
	{
		$ObjConsultas=new clsConsultas();
		$campos=" b.id_usuario,b.telefono";
		$tabla=" conformacion_turno a, usuario b";
		$donde=" a.id_turno=1 and b.id_usuario=a.id_usuario "; 
		$ordenadoPor=false;
		$tipoColeccion="object";
		$siEsUnSoloDatoSaqueIgualArreglo=true;
		$debugSQL=false;
		if ($datos=$ObjConsultas->obtieneDatos($campos,$tabla,$donde,$ordenadoPor,$tipoColeccion,$siEsUnSoloDatoSaqueIgualArreglo,$debugSQL))
		{
			return $datos;
		}
		else
		{
			return false;
		}
	}

	public function ingresaUsuariosSeguimientos($id_emergencia,$id_usuario)
	{
		
		$ObjConsultas=new clsConsultas();
		$tabla=" alerta ";
		$campos=" id_emergencia,id_usuario";
		$valores=" '$id_emergencia','$id_usuario'";
		$devolverID=false;
		$debugSQL=false;
		if ($id=$ObjConsultas->ingresaDatos($campos,$valores,$tabla,$devolverID,$debugSQL))
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	public function obtieneListadoDeUsuariosNotificados($id_emergencia)
	{
		$ObjConsultas=new clsConsultas();
		$campos=" b.nombre,b.apellidoP,a.responde";
		$tabla=" alerta a, usuario b";
		$donde=" a.id_emergencia='$id_emergencia' and b.id_usuario=a.id_usuario "; 
		$ordenadoPor=false;
		$tipoColeccion="object";
		$siEsUnSoloDatoSaqueIgualArreglo=true;
		$debugSQL=false;
		if ($datos=$ObjConsultas->obtieneDatos($campos,$tabla,$donde,$ordenadoPor,$tipoColeccion,$siEsUnSoloDatoSaqueIgualArreglo,$debugSQL))
		{
			return $datos;
		}
		else
		{
			return false;
		}
	}


	public function actualizaEstado($id_emergencia, $id_usuario)
   {
        $ObjConsultas=new clsConsultas();
		$tabla=" alerta ";
		$campos=" responde = 'si' ";
		$donde = " id_emergencia = '$id_emergencia' AND id_usuario = '$id_usuario'";
		$debugSQL=false;
		if ($id=$ObjConsultas->actualizaDatos($campos,$tabla,$donde,$debugSQL))
		{
		   return true;
		}
		else
		{
		   return false;
		}
		
	}

}
?>