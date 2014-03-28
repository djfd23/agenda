<?php

class Parroquias_model extends CI_Model{
	function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	
	public function agregar($estado,$municipio,$nombre)
	{
		$nombre = $this->db->escape($nombre);
		//validamos que no exista otro elemento con el mismo nombre antes de agregarla
		$sql = 'select count(*) as total from parroquias where estado='.(int)$estado.' and municipio='.(int)$municipio.
					' and lower(nombre) = lower('.$nombre.')';
		$query = $this->db->query($sql);
		if ($query->row()->total >0)
			return -2;

		//Buscamos el id mayor de la tabla para asignar el siguiente al nuevo registro
		$sql = 'select max(id) as id from parroquias where estado='.(int)$estado.' and municipio='.(int)$municipio;
		$query = $this->db->query($sql);
		$id = is_numeric($query->row()->id)? $query->row()->id + 1 : 1;
		
		//insertamos el elemento con el id obtenido
		$sql = 'insert into parroquias values('.(int)$estado.','.(int)$municipio.','.(int)$id.','.$nombre.')';
		$this->db->query($sql);
		if ($this->db->affected_rows()>0)
			return $id;
		else
			return -1;
	}

	public function editar($estado,$municipio,$id,$nombre)
	{
		$nombre = $this->db->escape($nombre);

		//validamos que no exista otra elemento con el mismo  nombre antes de editar
		$sql = 'select count(*) as total from parroquias where estado = '.(int)$estado. ' and municipio = '.(int)$municipio.
					' and lower(nombre) = lower('.$nombre.') and id <>'.(int)$id;
		$query = $this->db->query($sql);
		if ($query->row()->total >0)
			return -2;
		
		//Editamos el elemento en la estado
		$sql = 'update parroquias set nombre = '.$nombre.' where estado ='.(int)$estado.' and municipio = '.(int)$municipio.' and id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function eliminar($estado,$municipio,$id)
	{
		//Eliminamos el elemento de la estado
		$sql = 'delete from parroquias where estado = '.(int)$estado.' and municipio = '.(int)$municipio.' and id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}
	
	public function get($estado, $municipio, $id=FALSE)
	{
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select * from parroquias where estado = '.(int)$estado.' and municipio = '.(int)$municipio;
		if($id==FALSE)
		{
			$sql = $sql.' order by id';
			$consulta = $this->db->query($sql);
			return $consulta->result(); 
		}
		else
		{
			$sql = $sql.' and id = '.(int)$id.' order by id';
			$consulta = $this->db->query($sql);
			return $consulta->row();
		}
	}

	public function get_total($estado,$municipio)
	{
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select count(*) as total from parroquias where estado = '.(int)$estado.' and municipio = '.(int)$municipio;
		$consulta = $this->db->query($sql);
		return $consulta->row()->total;
	}
	
	public function filtrar($estado, $municipio, $buscar=FALSE, $offset=0, $limit=10)
	{
		$buscar = $this->db->escape_like_str($buscar);

		$sql = "select * from parroquias where estado = ".(int)$estado.' and municipio = '.(int)$municipio;
		if ($buscar!=FALSE || $buscar !='')
		{
			$sql = $sql." and lower(nombre) like '%".strtolower($buscar)."%'";
			$sql = is_numeric($buscar) ? $sql.' or id = '.(int)$buscar : $sql;
		}
		$sql = $sql." order by id";
		$sql = $sql." limit ".(int)$limit." offset ".(int)$offset;
		$consulta = $this->db->query($sql);
		return $consulta->result(); 
	}

	public function total_filtradas($estado, $municipio, $buscar=FALSE)
	{
		$buscar = $this->db->escape_like_str($buscar);

		$sql = "select count(*) as total from parroquias where estado = ".(int)$estado.' and municipio = '.(int)$municipio;
		if ($buscar!==FALSE)
		{
			$sql = $sql." and lower(nombre) like '%".strtolower($buscar)."%'";
			$sql = is_numeric($buscar) ? $sql.' or id = '.(int)$buscar : $sql;
		}
		$consulta = $this->db->query($sql);
		return $consulta->row()->total; 
	}

}
?>
