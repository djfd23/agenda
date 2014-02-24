<?php

class Pacientes_model extends CI_Model {

	function __construct() {
		parent::__construct();
		$this->load->database();
	}

	public function agregar($nombre, $apellido, $sexo, $f_nacimiento, $l_nacimiento, $direccion, $estado, $municipio, $parroquia, $telefono1, $telefono2, $observaciones, $referido) {
		$nombre = $this->db->escape($nombre);
		$apellido = $this->db->escape($apellido);
		$f_nacimiento = $this->db->escape($f_nacimiento);
		$l_nacimiento = $this->db->escape($l_nacimiento);
		$direccion = $this->db->escape($direccion);
		$telefono1 = $this->db->escape($telefono1);
		$telefono2 = $this->db->escape($telefono2);
		$observaciones = $this->db->escape($observaciones);
		$referido = !is_numeric($referido) ? 'null' : $referido;

		//insertamos el elemento con el id obtenido
		$sql = 'insert into pacientes (nombre,apellido,sexo,fecha_nacimiento,lugar_nacimiento,direccion,estado,municipio,' .
						'parroquia,telefono1,telefono2,observaciones,referido,status,fh_registro)' .
						' values(' . $nombre . ',' . $apellido . ',' . (int) $sexo . ',' . $f_nacimiento . ',' . $l_nacimiento . ',' . $direccion . ',' . (int) $estado . ',' .
						(int) $municipio . ',' . (int) $parroquia . ',' . $telefono1 . ',' . $telefono2 . ',' . $observaciones . ',' . $referido . ',1, localtimestamp)';
		$this->db->query($sql);
		if ($this->db->affected_rows() > 0) {
			$sql = 'SELECT LASTVAL() as id';
			$query = $this->db->query($sql);
			return $query->row()->id;
		}
		else
			return -1;
	}

	public function agregar1($historia, $f_ingreso, $nombre, $apellido, $sexo, $f_nacimiento, $l_nacimiento, $direccion, $estado, $municipio, $parroquia, $telefono1, $telefono2, $observaciones, $referido, $status) {
		$nombre = $this->db->escape($nombre);
		$apellido = $this->db->escape($apellido);
		$f_nacimiento = $this->db->escape($f_nacimiento);
		$l_nacimiento = $this->db->escape($l_nacimiento);
		$direccion = $this->db->escape($direccion);
		$telefono1 = $this->db->escape($telefono1);
		$telefono2 = $this->db->escape($telefono2);
		$observaciones = $this->db->escape($observaciones);
		$referido = !is_numeric($referido) ? 'null' : $referido;
		$historia = !is_numeric($historia) ? 'null' : $historia;
		$f_ingreso = !strtotime($f_ingreso) ? 'null' : $this->db->escape($f_ingreso);

		//insertamos el elemento con el id obtenido
		$sql = 'insert into pacientes (historia,fecha_ingreso,nombre,apellido,sexo,fecha_nacimiento,lugar_nacimiento,direccion,estado,municipio,' .
						'parroquia,telefono1,telefono2,observaciones,referido,status,fh_registro)' .
						' values(' . $historia . ',' . $f_ingreso . ',' . $nombre . ',' . $apellido . ',' . $sexo . ',' . $f_nacimiento . ',' . $l_nacimiento . ',' . $direccion . ',' . $estado . ',' .
						$municipio . ',' . $parroquia . ',' . $telefono1 . ',' . $telefono2 . ',' . $observaciones . ',' . $referido . ',' . $status . ', localtimestamp)';
//		return $sql;
		$this->db->query($sql);
		if ($this->db->affected_rows() > 0) {
			$sql = 'SELECT LASTVAL() as id';
			$query = $this->db->query($sql);
			return $query->row()->id;
		}
		else
			return -1;
	}

	public function editar($id, $historia, $f_ingreso, $f_nacimiento, $status, $nombre, $apellido, $sexo, $f_nacimiento, $l_nacimiento, $direccion, $estado, $municipio, $parroquia, $telefono1, $telefono2, $observaciones, $referido) {
		$nombre = $this->db->escape($nombre);
		$apellido = $this->db->escape($apellido);
		$f_nacimiento = $this->db->escape($f_nacimiento);
		$l_nacimiento = $this->db->escape($l_nacimiento);
		$direccion = $this->db->escape($direccion);
		$telefono1 = $this->db->escape($telefono1);
		$telefono2 = $this->db->escape($telefono2);
		$observaciones = $this->db->escape($observaciones);
		$referido = is_numeric($referido) ? $referido : 'null';
		$historia = !is_numeric($historia) ? 'null' : $historia;
		$f_ingreso = !strtotime($f_ingreso) ? 'null' : $this->db->escape($f_ingreso);

		//Editamos el elemento en la estado
		$sql = 'update pacientes set' .
						' historia = ' . $historia . ',' .
						' fecha_ingreso = ' . $f_ingreso . ',' .
						' status = ' . $status . ',' .
						' nombre = ' . $nombre . ',' .
						' apellido = ' . $apellido . ',' .
						' sexo = ' . $sexo . ',' .
						' fecha_nacimiento = ' . $f_nacimiento . ',' .
						' lugar_nacimiento = ' . $l_nacimiento . ',' .
						' direccion = ' . $direccion . ',' .
						' estado = ' . $estado . ',' .
						' municipio = ' . $municipio . ',' .
						' parroquia = ' . $parroquia . ',' .
						' telefono1 = ' . $telefono1 . ',' .
						' telefono2 = ' . $telefono2 . ',' .
						' observaciones = ' . $observaciones . ',' .
						' referido = ' . $referido .
						' where id = ' . (int) $id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function eliminar($id) {
		//Eliminamos el elemento de la estado
		$sql = 'delete from pacientes where id = ' . (int) $id;
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function get($id = FALSE) {
		$this->db->query("SET datestyle TO postgres, dmy;");
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select * from pacientes';
		if ($id == FALSE) {
			$sql = $sql . ' order by id';
			$consulta = $this->db->query($sql);
			return $consulta->result();
		} else {
			$sql = $sql . ' where id = ' . (int) $id . ' order by id desc';
			$consulta = $this->db->query($sql);
			return $consulta->row();
		}
	}

	public function get_info($id = FALSE) {
		$this->db->query("SET datestyle TO postgres, dmy;");
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select * from pacientes_info';
		if ($id == FALSE) {
			$sql = $sql . ' order by id';
			$consulta = $this->db->query($sql);
			return $consulta->result();
		} else {
			$sql = $sql . ' where id = ' . (int) $id . ' order by id desc';
			$consulta = $this->db->query($sql);
			return $consulta->row();
		}
	}

	public function get_total() {
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = 'select count(*) as total from pacientes';
		$consulta = $this->db->query($sql);
		return $consulta->row()->total;
	}

	public function filtrar($buscar = FALSE, $offset = 0, $limit = 10) {
		$this->db->query("SET datestyle TO postgres, dmy;");
//		$buscar = $this->db->escape_like_str($buscar);

		$sql = "select * from pacientes_lista";
		if ($buscar != FALSE || $buscar != '') {
			$palabras = preg_split("/[\s,]+/", $buscar);
			$i = 0;
			foreach ($palabras as $row) {
				$row = $this->db->escape_like_str($row);
				if ($i++ == 0)
					$sql .= " where";
				else
					$sql .= " and";
				$sql .= " (lower(nombre) like '%" . strtolower($row) . "%'";
				$sql .= " or lower(apellido) like '%" . strtolower($row) . "%'";
				if (is_numeric($row))
					$sql .= " or historia = " . (int) $row;
				$sql .= ')';
			}
//			$sql = $sql." where lower(nombre) like '%".strtolower($buscar)."%'";
//			$sql = $sql." or lower(apellido) like '%".strtolower($buscar)."%'";
//			if(is_numeric($buscar))
//				$sql = $sql." or historia = ".(int)$buscar;
		}
		$sql = $sql . " order by id desc";
		$sql = $sql . " limit " . (int) $limit . " offset " . (int) $offset;
		$consulta = $this->db->query($sql);
		return $consulta->result();
	}

	public function total_filtradas($buscar = FALSE) {
//		$buscar = $this->db->escape_like_str($buscar);

		$sql = "select count(*) as total from pacientes_lista";
		if ($buscar != FALSE || $buscar != '') {
			$palabras = preg_split("/[\s,]+/", $buscar);
			$i = 0;
			foreach ($palabras as $row) {
				$row = $this->db->escape_like_str($row);
				if ($i++ == 0)
					$sql .= " where";
				else
					$sql .= " and";
				$sql .= " (lower(nombre) like '%" . strtolower($row) . "%'";
				$sql .= " or lower(apellido) like '%" . strtolower($row) . "%'";
				if (is_numeric($row))
					$sql .= " or historia = " . (int) $row;
				$sql .= ')';
			}
		}
		$consulta = $this->db->query($sql);
		return $consulta->row()->total;
	}

	public function get_especialidades($id) {
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = "select * from pacientes_especialidades_lista where paciente = $id order by especialidad_nombre";
		$consulta = $this->db->query($sql);
		return $consulta->result();
	}

	public function get_diagnosticos($id) {
		//En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
		$sql = "select * from pacientes_diagnosticos_lista where paciente = $id order by diagnostico_nombre";
		$consulta = $this->db->query($sql);
		return $consulta->result();
	}

	public function agregar_diagnostico($id, $diagnostico, $nuevo) {
		if($diagnostico == -100){
			$this->load->model('general_model');
			$diagnostico = $this->general_model->agregar('diagnosticos',$nuevo);
			if ($diagnostico < 1)
				return $diagnostico;
		}
		$sql = "insert into pacientes_diagnosticos values($id,$diagnostico)";
		if ($this->db->query($sql))
			return $this->db->affected_rows();
		else
			return -1;
	}

	public function agregar_especialidad($id, $especialidad, $status) {
		//Si ya esta relacionado el paciente con la especialidad simplemente editamos el status
		$sql = "select count(*) as total from pacientes_especialidades where paciente=$id and especialidad=$especialidad";
		$consulta = $this->db->query($sql);

		if ($consulta->row()->total == 0)
			$sql = "insert into pacientes_especialidades values($id,$especialidad,$status)";
		else
			$sql = "update pacientes_especialidades set status=$status where paciente=$id and especialidad=$especialidad";

		if ($this->db->query($sql))
			return $this->db->affected_rows();
		else
			return -1;
	}

	public function eliminar_especialidad($id, $especialidad) {
		//Eliminamos el elemento 
		$sql = "delete from pacientes_especialidades where paciente = $id and especialidad = $especialidad";
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

	public function eliminar_diagnostico($id, $diagnostico) {
		//Eliminamos el elemento 
		$sql = "delete from pacientes_diagnosticos where paciente = $id and diagnostico = $diagnostico";
		$this->db->query($sql);
		return $this->db->affected_rows();
	}

}

?>
