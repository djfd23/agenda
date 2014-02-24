<?php

class Citas_model extends CI_Model{
	function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	
	public function agregar($especialista,$paciente,$fecha,$motivo,$observaciones)
	{
		$fecha = $this->db->escape($fecha);
		$observaciones = $this->db->escape($observaciones);
		
		$sql = 'select count(*) as total from citas where especialista = '.$especialista.' and paciente = '.$paciente.' and fecha = '.$fecha;
		$consulta = $this->db->query($sql);
		if($consulta->row()->total>0)
			return -2;

		$sql = 'select * from pacientes where id = '.(int)$paciente;
		$consulta = $this->db->query($sql);
		$historia = is_numeric($consulta->row()->historia)?$consulta->row()->historia:'null';
		$referido = $consulta->row()->referido;

		//insertamos el elemento con el id obtenido
		$sql = "insert into citas (especialista,paciente,historia,referido,fecha,motivo,observaciones,status)
						values($especialista,$paciente,$historia,$referido,$fecha,$motivo,$observaciones,1)";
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

	public function editar($id,$observaciones)
	{
		$observaciones = $this->db->escape($observaciones);
		
		//Editamos el elemento en la estado
		$sql = "update citas set
						observaciones = $observaciones
						where id = $id";
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function eliminar($id)
	{
		//Eliminamos el elemento de la estado
		$sql = "delete from citas where id = $id";
		$this->db->query($sql);
		return $this->db->affected_rows();
	}
	
	public function citas_especialistas($especialista=FALSE, $fecha=FALSE)
	{
		$this->db->query("SET datestyle TO postgres, dmy;");
		$fecha = $this->db->escape($fecha);
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select * from citas_lista3';
		$sql = $sql.' where especialista = '.$especialista.' and fecha = '.$fecha;
		$sql = $sql.' order by turno,historia,id';
		$consulta = $this->db->query($sql);
		return $consulta->result(); 
	}

	public function citas_pacientes($paciente=FALSE, $fecha=FALSE, $condicion=0)
	{
		$this->db->query("SET datestyle TO postgres, dmy;");
		if($fecha===FALSE)
			$fecha = date('d-m-Y');
		$fecha = $this->db->escape($fecha);
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select * from citas_lista';
		$sql .= ' where paciente = '.$paciente;
		if($condicion == 0)
			$sql .= ' and fecha = '.$fecha;
		if($condicion == -1)
			$sql .= ' and fecha < '.$fecha;
		if($condicion == 1)
			$sql .= ' and fecha > '.$fecha;
		$sql = $sql.' order by fecha,turno,id';
		$consulta = $this->db->query($sql);
		return $consulta->result(); 
	}

	public function especialista_disponible($especialista=FALSE, $fecha=FALSE)
	{
		//Si el especialista esta atendiendo a un paciente estara ocupado de lo contrario estara disponible
		$fecha = $this->db->escape($fecha);
		$sql = 'select count(*) as total from citas_lista';
		$sql = $sql.' where especialita = '.$especialista.' and fecha = '.$fecha. ' and status = 2';
		$consulta = $this->db->query($sql);
		return ($consulta->row()->total===0); 
	}

	public function paciente_disponible($paciente=FALSE, $fecha=FALSE)
	{
		//Si el especialista esta atendiendo a un paciente estara ocupado de lo contrario estara disponible
		$fecha = $this->db->escape($fecha);
		$sql = 'select count(*) as total from citas_lista';
		$sql = $sql.' where paciente = '.$paciente.' and fecha = '.$fecha. ' and status = 2';
		$consulta = $this->db->query($sql);
		return ($consulta->row()->total===0); 
	}

	public function atender_cita($id,$status=2)
	{
	//para suspender la cita le pasamos el valor de 4 al status
		$sql = 'update citas set'.
						' status = '.$status.
						' where id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function finalizar_consulta($id,$observaciones)
	{
		$observaciones = $this->db->escape($observaciones);
		$sql = 'update citas set'.
						' status = 3'.','.
						' observaciones = '.$observaciones.
						' where id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function asignar_turno($id)
	{
		$fecha = date('Y-m-d');
		$sql = 'select * from citas where id = '.$id;
		$consulta = $this->db->query($sql);
		$cita = $consulta->row();
		
		if($cita->fecha !== $fecha)
			return -2;

		$fecha = $this->db->escape($fecha);
		$sql = 'select max(turno) as turno from citas where especialista = '.$cita->especialista.' and fecha = '.$fecha;
		$consulta = $this->db->query($sql);
		$turno = !is_numeric($consulta->row()->turno) ? 1: $consulta->row()->turno + 1;
		
		$sql = 'update citas set'.
						' turno = '.$turno.
						' where id = '.(int)$id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function get_info($id=FALSE)
	{
		if($id===FALSE)
			return FALSE;
		$sql = 'select * from citas_lista where id = '.(int)$id;
		$consulta = $this->db->query($sql);
		return $consulta->row();
	}

	public function get($id=FALSE)
	{
		if($id===FALSE)
			return FALSE;
		$sql = 'select * from citas where id = '.(int)$id;
		$consulta = $this->db->query($sql);
		return $consulta->row();
	}

}
?>
