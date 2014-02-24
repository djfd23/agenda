<?php

class Usuarios_model extends CI_Model{
	function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	
	public function agregar($cedula,$nombre,$apellido,$sexo,$correo,$grupo,$especialidad,$turno,$status)
	{
		$clave = $this->db->escape(sha1(md5($cedula)));
		$cedula = $this->db->escape($cedula);
		$nombre = $this->db->escape($nombre);
		$apellido = $this->db->escape($apellido);
		$correo = $this->db->escape($correo);
		$especialidad = !is_numeric($especialidad)? 'null': $especialidad;
		$turno = !is_numeric($turno)? 'null': $turno;
		//validamos que no exista otro usuario con la misma cedula o correo
		$sql = 'select count(*) as total from usuarios where lower(cedula)=lower('.$cedula.') or lower(correo)=lower('.$correo.')';
		$query = $this->db->query($sql);
		if ($query->row()->total >0)
			return -2;
		
		//insertamos el elemento con el id obtenido
		$sql = 'insert into usuarios (cedula,nombre,apellido,sexo,correo,clave,grupo_usuario,especialidad,turno,status,fh_registro)'.
						' values('.$cedula.','.$nombre.','.$apellido.','.(int)$sexo.','.$correo.','.$clave.','.(int)$grupo.','.
						$especialidad.','.$turno.','.(int)$status.', localtimestamp)';
		$this->db->query($sql);
		if ($this->db->affected_rows() > 0)
		{
			$sql = 'SELECT LASTVAL() as id';
			$query = $this->db->query($sql);
			return $query->row()->id;
		}
		else
			return -1;
	}

	public function editar($id,$cedula,$nombre,$apellido,$sexo,$correo,$grupo,$especialidad,$turno,$status)
	{
		$cedula = $this->db->escape($cedula);
		$nombre = $this->db->escape($nombre);
		$apellido = $this->db->escape($apellido);
		$correo = $this->db->escape($correo);
		$especialidad = !is_numeric($especialidad)? 'null': $especialidad;
		$turno = !is_numeric($turno)? 'null': $turno;

		//validamos que no exista otra elemento con el mismo  nombre antes de editar
		$sql = 'select count(*) as total from usuarios where id <>'.(int)$id.' and (lower(cedula)=lower('.$cedula.') or lower(correo)=lower('.$correo.'))';
		$query = $this->db->query($sql);
		if ($query->row()->total >0)
			return -2;
		
		//Editamos el elemento en la estado
		$sql = 'update usuarios set'.
						' cedula = '.$cedula.','.
						' nombre = '.$nombre.','.
						' apellido = '.$apellido.','.
						' sexo = '.(int)$sexo.','.
						' correo = '.$correo.','.
						' grupo_usuario = '.(int)$grupo.','.
						' especialidad = '.$especialidad.','.
						' turno = '.$turno.','.
						' status = '.(int)$status.
						' where id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function eliminar($id)
	{
		//Eliminamos el elemento de la estado
		$sql = 'delete from usuarios where id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}
	
	public function get($id=FALSE)
	{
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select * from usuarios';
		if($id==FALSE)
		{
			$sql = $sql.' order by id desc';
			$consulta = $this->db->query($sql);
			return $consulta->result(); 
		}
		else
		{
			$sql = $sql.' where id = '.(int)$id.' order by id desc';
			$consulta = $this->db->query($sql);
			return $consulta->row();
		}
	}

	public function get_especialistas($id=FALSE)
	{
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select * from usuarios_lista where especialidad > 0 and status = 1';
		if($id==FALSE)
		{
			$sql = $sql.' order by especialidad, id';
			$consulta = $this->db->query($sql);
			return $consulta->result(); 
		}
		else
		{
			$sql = $sql.' and id = '.(int)$id.' order by id desc';
			$consulta = $this->db->query($sql);
			return $consulta->row();
		}
	}

	public function get_total()
	{
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select count(*) as total from usuarios';
		$consulta = $this->db->query($sql);
		return $consulta->row()->total;
	}
	
	public function filtrar($buscar=FALSE, $offset=0, $limit=10)
	{
		$buscar = $this->db->escape_like_str($buscar);

		$sql = "select * from usuarios_lista";
		if ($buscar!=FALSE || $buscar !='')
		{
			$sql = $sql." where lower(nombre) like '%".strtolower($buscar)."%'";
			$sql = $sql." or lower(apellido) like '%".strtolower($buscar)."%'";
			$sql = $sql." or lower(cedula) like '%".strtolower($buscar)."%'";
			$sql = $sql." or lower(grupo_usuario_nombre) like '%".strtolower($buscar)."%'";
			$sql = $sql." or lower(especialidad_nombre) like '%".strtolower($buscar)."%'";
		}
		$sql = $sql." order by id desc";
		$sql = $sql." limit ".(int)$limit." offset ".(int)$offset;
		$consulta = $this->db->query($sql);
		return $consulta->result(); 
	}

	public function total_filtradas($buscar=FALSE)
	{
		$buscar = $this->db->escape_like_str($buscar);

		$sql = "select count(*) as total from usuarios_lista";
		if ($buscar!==FALSE)
		{
			$sql = $sql." where lower(nombre) like '%".strtolower($buscar)."%'";
			$sql = $sql." or lower(apellido) like '%".strtolower($buscar)."%'";
			$sql = $sql." or lower(cedula) like '%".strtolower($buscar)."%'";
			$sql = $sql." or lower(grupo_usuario_nombre) like '%".strtolower($buscar)."%'";
			$sql = $sql." or lower(especialidad_nombre) like '%".strtolower($buscar)."%'";
		}
		$consulta = $this->db->query($sql);
		return $consulta->row()->total; 
	}

	public function restaurar_clave($id)
	{
		//buscamos la cedula
		$sql = 'select * from usuarios where id='.(int)$id;
		$consulta = $this->db->query($sql);
		$clave = $this->db->escape(sha1(md5($consulta->row()->cedula)));
		
		$sql = 'update usuarios set clave='.$clave.
					' where id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

}
?>
