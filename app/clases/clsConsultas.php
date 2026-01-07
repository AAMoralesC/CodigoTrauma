<?php
class clsConsultas extends clsConexion
{
	function generaRestricciones($donde)
	{
		if ($donde)
		{
			$restriccion=" Where ".$donde;
		}
		else
		{
			$restriccion="";
		}
		
		return $restriccion;
	} 

	function generaCampos($campos)
	{
		if ($campos)
		{
			$camposSQl=$campos;
		}
		else
		{
			$camposSQl=" * ";
		}
		
		return $camposSQl;
	}

	function generaOrden($ordenadoPor)
	{
		if ($ordenadoPor)
		{
			$ordenadoPorSQl=" Order By ".$ordenadoPor;
		}
		else
		{
			$ordenadoPorSQl=" ";
		}
		
		return $ordenadoPorSQl;
	}

	function generaColeccionDeResultado($tipoColeccion,$result,$arregloBool)
	{
		$tipoColeccion=strtolower($tipoColeccion);
		$i=0;

		if (mysqli_num_rows($result)>0)
		{
			if ($tipoColeccion=="array")
			{
				if (mysqli_num_rows($result)==1)
				{  
					if ($arregloBool)
					{
						$retorno[0]=mysqli_fetch_array($result);   
					}
					else
					{
						$retorno=mysqli_fetch_array($result);
					}
				}
				else
				{
					while ($coleccion=mysqli_fetch_array($result))
					{
						$retorno[$i]=$coleccion;
						$i++;
					}
				}
			}
			elseif ($tipoColeccion=="object")
			{
				if (mysqli_num_rows($result)==1)
				{  
					if ($arregloBool)
					{
						$retorno[0]=mysqli_fetch_object($result);   
					}
					else
					{
						$retorno=$retorno=mysqli_fetch_object($result);
					}
				}
				else
				{
					while ($coleccion=mysqli_fetch_object($result))
					{
						$retorno[$i]=$coleccion;
						$i++;
					}
				}
			}
			else
			{
				if (mysqli_num_rows($result)==1)
				{  
					if ($arregloBool)
					{
						$retorno[0]=mysqli_fetch_object($result);   
					}
					else
					{
						$retorno=$retorno=mysqli_fetch_object($result);
					}
				}
				else
				{
					while ($coleccion = mysqli_fetch_object($result))
					{
						$retorno[$i] = $coleccion;
						$i++;
					}
				}
			}
			
			return $retorno;
		}
		else
		{
			return false;
		}
	}
		#INICIO LIMPIADOR DE PARAMETROS
	function cleanParameters($params)
	{
		//$params = str_replace("'", " ", $params);	
		$params = str_ireplace("SELECT"," ",$params);
		$params = str_ireplace("COPY"," ",$params);
		$params = str_ireplace("DELETE"," ",$params);
		$params = str_ireplace("DROP"," ",$params);
		$params = str_ireplace("DUMP"," ",$params);
		//$params = str_ireplace(" OR "," ",$params);
		//$params = str_ireplace("LIKE"," ",$params);
		$params = str_ireplace("SLEEP"," ",$params);	
		$params = str_replace("--"," ",$params);
		$params = str_replace("^"," ",$params);
		$params = str_replace("["," ",$params);
		$params = str_replace("]"," ",$params);
		$params = str_replace("[\]"," ",$params);
		//$params = str_replace("!"," ",$params);
		$params = str_replace("¡"," ",$params);
		$params = str_ireplace("UNION"," ",$params);
		//$params = str_ireplace("ALL"," ",$params);
		$params = str_ireplace("NULL"," ",$params);
		$params = str_ireplace("CURRENT_USER"," ",$params);
		
		return $params;
	}
	#FIN LIMPIADOR DE PARAMETROS
		function cleanParameters2($params)
	{
		$params = str_ireplace("SELECT"," ",$params);
		$params = str_ireplace("COPY"," ",$params);
		$params = str_ireplace("DELETE"," ",$params);
		$params = str_ireplace("DROP"," ",$params);
		$params = str_ireplace("DUMP"," ",$params);
		$params = str_ireplace("SLEEP"," ",$params);	
		$params = str_replace("--"," ",$params);
		$params = str_ireplace("UNION"," ",$params);
		$params = str_ireplace("NULL"," ",$params);
		$params = str_ireplace("CURRENT_USER"," ",$params);
		
		return $params;
	}
 

	function obtieneDatos($campos, $tabla, $donde, $ordenadoPor, $tipoColeccion, $arregloSiEsUno, $debugSQL)
	{
	    $restriccion = $this->generaRestricciones($donde);
	    $camposSQL = $this->generaCampos($campos);
	    $ordenadoPorSQL = $this->generaOrden($ordenadoPor);

	    $sql = "SELECT $camposSQL FROM $tabla $restriccion $ordenadoPorSQL";

	    $stmt = $this->link->prepare($sql);

	    if (!$stmt) {
	        if ($debugSQL) {
	            echo "Error en la preparación de la consulta: " . $this->link->error;
	        }
	        return false;
	    }

	    // Vincula parámetros si es necesario
	    if ($donde) {
	        $stmt->bind_param("s", $donde);
	    }

	    $stmt->execute();

	    $result = $stmt->get_result();


	    if (!$result) {
	        if ($debugSQL) {
	            echo "Error al ejecutar la consulta: " . $stmt->error;
	        }
	        $stmt->close();
	        return false;
	    }

	    $arreglo = $this->generaColeccionDeResultado($tipoColeccion, $result, $arregloSiEsUno);

	    $stmt->close();

	    return $arreglo;
	}



	function ingresaDatos($campos,$valores,$tabla,$devolverID,$debugSQL)
	{                       
		// sanitizo los parametros antes de realizar la consulta a la BBDD 
		// mysqli_real_escape_string sirve para eliminar caracteres de uso común para la inyección SQL
		// strip_tags sirve para evitar tag de JavaScript y PHP para uso malicioso
		// preg_replace elimino los \ y los saltos de linea \r \n una vez sanitizados los parametros
		
		$pattern = '/\\r\\n/';
		$campos = preg_replace($pattern, '',$campos);
		$pattern = '/\\\\/';
		$campos = preg_replace($pattern, '', strip_tags(mysqli_real_escape_string($this->link,$campos)));

		$campos = $this->cleanParameters2($campos);
		
		$pattern = '/\\r\\n/';
		$valores = preg_replace($pattern, '',$valores);
		$pattern = '/\\\\/';
		$valores = preg_replace($pattern, '', strip_tags(mysqli_real_escape_string($this->link,$valores)));
			
		$pattern = '/\\r\\n/';
		$tabla = preg_replace($pattern, '',$tabla);
		$pattern = '/\\\\/';
		$tabla = preg_replace($pattern, '', strip_tags(mysqli_real_escape_string($this->link,$tabla)));
		
		$devolverID = strip_tags(mysqli_real_escape_string($this->link,$devolverID));
		
		$debugSQL = strip_tags(mysqli_real_escape_string($this->link,$debugSQL));
		
		//$bd = new clsConexion(); 
		
		$sql = "Insert Into ".$tabla." (".$campos.") values (".$valores." )";
		
		//if ($debugSQL)
		//{ echo $sql."<br>"; }

		$result = mysqli_query($this->link, $sql);

		if ($debugSQL)
		{
			echo $sql."<br>"; 
			echo mysqli_insert_id($this->link); 
			echo "<br>";
		}

		if ($result)
		{ 
			if ($devolverID)
			{
				return mysqli_insert_id($this->link);
			}
			else
			{
				return true;
			}
		}
		else
		{
			return false;
		}
	}
 
	function actualizaDatos($campos,$tabla,$donde,$debugSQL)
	{		
		// sanitizo los parametros antes de realizar la consulta a la BBDD 
		// mysqli_real_escape_string sirve para eliminar caracteres de uso común para la inyección SQL
		// strip_tags sirve para evitar tag de JavaScript y PHP para uso malicioso
		// preg_replace elimino los \ y los saltos de linea \r \n una vez sanitizados los parametros
		
		$pattern = '/\\r\\n/';
		$campos = preg_replace($pattern, '',$campos);
		$pattern = '/\\\\/';
		$campos = preg_replace($pattern, '', strip_tags(mysqli_real_escape_string($this->link,$campos)));

		$campos = $this->cleanParameters2($campos);
			
		$pattern = '/\\r\\n/';
		$tabla = preg_replace($pattern, '',$tabla);
		$pattern = '/\\\\/';
		$tabla = preg_replace($pattern, '', strip_tags(mysqli_real_escape_string($this->link,$tabla)));
		
		$pattern = '/\\r\\n/';
		$donde = preg_replace($pattern, '',$donde);	
		$pattern = '/\\\\/';
		$donde = preg_replace($pattern, '', strip_tags(mysqli_real_escape_string($this->link,$donde)));

		$donde = $this->cleanParameters($donde);
		
		$debugSQL = strip_tags(mysqli_real_escape_string($this->link,$debugSQL));
		
		//$bd = new clsConexion();
		
		$restriccion = $this->generaRestricciones($donde);
		$sql = "Update ".$tabla." Set ".$campos." ".$restriccion;
		
		//if ($debugSQL)
		//{ echo $sql."<br>"; }
		
		$result = mysqli_query($this->link, $sql);

		if ($debugSQL)
		{
			echo $sql."<br>"; 
			echo mysqli_insert_id($this->link); 
			echo "<br>";
		}

		if ($result)
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	function eliminaDatos($tabla,$donde,$debugSQL)
	{
		// sanitizo los parametros antes de realizar la consulta a la BBDD 
		// mysqli_real_escape_string sirve para eliminar caracteres de uso común para la inyección SQL
		// strip_tags sirve para evitar tag de JavaScript y PHP para uso malicioso
		// preg_replace elimino los \ y los saltos de linea \r \n una vez sanitizados los parametros
		
		$pattern = '/\\r\\n/';
		$tabla = preg_replace($pattern, '',$tabla);
		$pattern = '/\\\\/';
		$tabla = preg_replace($pattern, '', strip_tags(mysqli_real_escape_string($this->link,$tabla)));
		
		$pattern = '/\\r\\n/';
		$donde = preg_replace($pattern, '',$donde);
		$pattern = '/\\\\/';
		$donde = preg_replace($pattern, '', strip_tags(mysqli_real_escape_string($this->link,$donde)));
		$donde = $this->cleanParameters($donde);
		
		$debugSQL = strip_tags(mysqli_real_escape_string($this->link,$debugSQL));		
		
		//$bd = new clsConexion();
		
		$restriccion = $this->generaRestricciones($donde);
		$sql = "Delete From ".$tabla." ".$restriccion;
		
		//if ($debugSQL)
		//{ echo $sql."<br>"; }
		
		$result = mysqli_query($this->link, $sql);

		if ($debugSQL)
		{
			echo $sql."<br>"; 
			echo mysqli_insert_id($this->link); 
			echo "<br>";
		}

		if ($result)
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
