<?php

class General_model extends CI_Model{
	function __construct(){
		parent::__construct();
		$this->load->database();

		$this->lista = array('diagnosticos','especialidades','estados','grupos_usuarios','motivos_citas','parentescos',
			'referentes','status_citas','status_pacientes','status_usuarios','app_limites','sexos','turnos','status_especialidades');

		$this->lista_titulos = array('diagnosticos'=>'Diagnosticos','especialidades'=>'especialidades','estados'=>'Estados',
			'grupos_usuarios'=>'Grupos de Usuarios','motivos_citas'=>'Motivos de Citas','parentescos'=>'Parentescos',
			'referentes'=>'Referentes','status_citas'=>'Estatus de Citas','status_pacientes'=>'Estatus de Pacientes',
			'status_usuarios'=>'Estatus de Usuarios','app_limites'=>'Limites para busquedas','sexos'=>'Sexos','turnos'=>'Turnos',
			'status_especialidades'=>'Estatus por Especialidades');

		$this->lista_titulos_singular = array('diagnosticos'=>'Diagnostico','especialidades'=>'especialidad','estados'=>'Estado',
			'grupos_usuarios'=>'Grupo de Usuario','motivos_citas'=>'Motivo de Cita','parentescos'=>'Parentesco',
			'referentes'=>'Referente','status_citas'=>'Estatus de Cita','status_pacientes'=>'Estatus de Paciente',
			'status_usuarios'=>'Estatus de Usuario','app_limites'=>'Limites para busqueda','sexos'=>'Sexo','turnos'=>'Turno',
			'status_especialidades'=>'Estatus por especialidad');
	}
	
	public function validar($tabla)
	{
		foreach ($this->lista as $elemento)
		{
			if ($elemento == $tabla)
				return true;
		}
		return false;
	}
	
	public function agregar($tabla,$nombre)
	{
		if(!$this->validar($tabla))
			return false;
		$nombre = $this->db->escape($nombre);

		//validamos que no exista otro elemento con el mismo nombre antes de agregarla
		$sql = 'select count(*) as total from '.$tabla.' where lower(nombre) = lower('.$nombre.')';
		$query = $this->db->query($sql);
		if ($query->row()->total >0)
			return -2;
		
		//insertamos el elemento en la tabla y retornamos el id con el que se agrego
		$sql = 'insert into '.$tabla.' (nombre) values('.$nombre.')';
		$this->db->query($sql);
		if ($this->db->affected_rows() > 0)
		{
			$sql = 'SELECT LASTVAL() as id';
			$query = $this->db->query($sql);
			return $query->row()->id;
		}
		return 0;
	}

	public function editar($tabla,$id,$nombre)
	{
		if(!$this->validar($tabla))
			return false;
		$nombre = $this->db->escape($nombre);

		//validamos que no exista otra elemento con el mismo  nombre antes de editar
		$sql = 'select count(*) as total from '.$tabla.' where lower(nombre) = lower('.$nombre.') and id <>'.(int)$id;
		$query = $this->db->query($sql);
		if ($query->row()->total >0)
			return -2;
		
		//Editamos el elemento en la tabla
		$sql = 'update '.$tabla.' set nombre = '.$nombre.' where id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function eliminar($tabla,$id)
	{
		if(!$this->validar($tabla))
			return false;
		
		//Eliminamos el elemento de la tabla
		$sql = 'delete from '.$tabla.' where id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}
	
	public function get($tabla, $id=FALSE)
	{
		if(!$this->validar($tabla))
			return false;	
		
		//En dado caso que no exista id se devolvera la tabla completa, caso contrario se devolvera el registro especificado
		$sql = 'select * from '.$tabla;
		if($id==FALSE)
		{
			$sql = $sql.' order by id';
			$consulta = $this->db->query($sql);
			return $consulta->result(); 
		}
		else
		{
			$sql = $sql.' where id = '.(int)$id;
			$consulta = $this->db->query($sql);
			return $consulta->row();
		}
	}

	public function get1($tabla, $id=FALSE)
	{
		if(!$this->validar($tabla))
			return false;	
		
		//En dado caso que no exista id se devolvera la tabla completa, caso contrario se devolvera el registro especificado
		$sql = 'select * from '.$tabla;
		if($id==FALSE)
		{
			$sql = $sql.' order by nombre';
			$consulta = $this->db->query($sql);
			return $consulta->result(); 
		}
		else
		{
			$sql = $sql.' where id = '.(int)$id;
			$consulta = $this->db->query($sql);
			return $consulta->row();
		}
	}

	public function get_total($tabla)
	{
		if(!$this->validar($tabla))
			return false;	
		
		//En dado caso que no exista id se devolvera la tabla completa, caso contrario se devolvera el registro especificado
		$sql = 'select count(*) as total from '.$tabla;
		$consulta = $this->db->query($sql);
		return $consulta->row()->total;
	}
	
	public function get_titulo($tabla)
	{
		if(!$this->validar($tabla))
			return false;
		return $this->lista_titulos[$tabla];
	}

	public function get_titulo_singular($tabla)
	{
		if(!$this->validar($tabla))
			return false;
		return $this->lista_titulos_singular[$tabla];
	}

	public function filtrar($tabla, $buscar=FALSE, $offset=0, $limit=10)
	{
		if(!$this->validar($tabla))
			return false;	
		$buscar = $this->db->escape_like_str($buscar);

		$sql = "select * from ".$tabla;
		if ($buscar!=FALSE || $buscar !='')
		{
			$sql = $sql." where lower(nombre) like '%".strtolower($buscar)."%'";
			$sql = is_numeric($buscar) ? $sql.' or id = '.(int)$buscar : $sql;
		}
		$sql = $sql." order by id";
		$sql = $sql." limit ".(int)$limit." offset ".(int)$offset;
		$consulta = $this->db->query($sql);
		return $consulta->result(); 
	}

	public function total_filtradas($tabla, $buscar=FALSE)
	{
		if(!$this->validar($tabla))
			return false;	
		$buscar = $this->db->escape_like_str($buscar);

		$sql = "select count(*) as total from ".$tabla;
		if ($buscar!==FALSE)
		{
			$sql = $sql." where lower(nombre) like '%".strtolower($buscar)."%'";
			$sql = is_numeric($buscar) ? $sql.' or id = '.(int)$buscar : $sql;
		}
		$consulta = $this->db->query($sql);
		return $consulta->row()->total; 
	}

	public function get_motivos($especialidad){
		switch ($especialidad) {
			case 1:	case 2:	case 3:	case 4: case 6: case 7: 
				$sql = "select * from motivos_citas where id <= 3";
				break;
			case 5:
				$sql = "select * from motivos_citas where id <= 4";
				break;
			case 8:
				$sql = "select * from motivos_citas where id <= 2 or id >= 5";
				break;
			case 9:
				$sql = "select * from motivos_citas where id = 6";
				break;
			
			default:
				$sql = "select * from motivos_citas";
				break;
		}
		$consulta = $this->db->query($sql);
		return $consulta->result();
	}

}
?>
