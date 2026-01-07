<?
class clsConexion
{
	function clsConexion()
	{	
		
		if (!($this->link = mysqli_connect("localhost", "root", "Duoc2023.,", "cod_trauma")))
		{
			header('Location: ../../error/');
			exit();
		}
		
		if (!mysqli_select_db($this->link, "cod_trauma"))
		{
			header('Location: ../../error/');
			exit();
		}

		mysqli_set_charset($this->link, "utf8");
		
		return $this->link;	   
	}	 
}
?>
