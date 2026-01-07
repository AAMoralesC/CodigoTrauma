<?php
class clsLogin
{


	public function validaIngreso($rut,$clave)
	{
		$PassEncriptada = hash_hmac('md5',$clave,'secret'); 
		$ObjConsultas=new clsConsultas();
		$campos=false;
		$tabla=" usuario ";
		$donde=" rut = '".$rut."' and clave='".$PassEncriptada."' "; 
		$ordenadoPor=false;
		$tipoColeccion="object";
		$siEsUnSoloDatoSaqueIgualArreglo=false;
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
	
	


	public function obtieneTours()
	{
		$ObjConsultas=new clsConsultas();
		$campos="a.*,b.descripcion,c.nombre,c.apPaterno";
		$tabla=" tour a, tipo_tour b, usuarios c ";
		$donde=" b.id_tipo_tour=a.id_tipo_tour and c.id_usuario=a.id_usuario "; 
		$ordenadoPor=false;
		$tipoColeccion="object";
		$siEsUnSoloDatoSaqueIgualArreglo=false;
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

}
?>