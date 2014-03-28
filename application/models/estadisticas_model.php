<?php

/**
 * Description of administracion_general1
 *
 * @author desarrollo
 * 

 */
class Estadisticas_model extends CI_Model {

	function __construct() {
		parent::__construct();
		$this->load->database();
	}

	/* --------------------------------------------------------Consultas General----------------------------------------------------------------------- */

	public function total_pacientes($fecha_inicio = FALSE, $fecha_final = FALSE) {
		$sql = 'select count(*) as total from (select distinct paciente from citas where id > 0';

		if ($fecha_inicio != FALSE) {
			$fecha_inicio = $this->db->escape($fecha_inicio);
			$sql = $sql . ' and  fecha >= ' . $fecha_inicio;
		}

		if ($fecha_final != FALSE) {
			$fecha_final = $this->db->escape($fecha_final);
			$sql = $sql . ' and  fecha <= ' . $fecha_final;
		}

		$sql = $sql . ' ) as pacientes';
		$consulta = $this->db->query($sql);
		return $consulta->row();
	}

	public function total_citas($fecha_inicio = FALSE, $fecha_final = FALSE) {
		$sql = 'select count(*) as total from data_citas where id > 0';

		if ($fecha_inicio != FALSE) {
			$fecha_inicio = $this->db->escape($fecha_inicio);
			$sql = $sql . ' and  fecha >= ' . $fecha_inicio;
		}

		if ($fecha_final != FALSE) {
			$fecha_final = $this->db->escape($fecha_final);
			$sql = $sql . ' and  fecha <= ' . $fecha_final;
		}

		$consulta = $this->db->query($sql);
		return $consulta->row();
	}

	public function total_general_status($fecha_inicio = FALSE, $fecha_final = FALSE) {
		$fecha = ' ';

		if ($fecha_inicio != FALSE) {
			$fecha_inicio = $this->db->escape($fecha_inicio);
			$fecha = $fecha . ' and  fecha >= ' . $fecha_inicio;
		}

		if ($fecha_final != FALSE) {
			$fecha_final = $this->db->escape($fecha_final);
			$fecha = $fecha . ' and  fecha <= ' . $fecha_final;
		}

		$sql = 'select id, nombre_status, total from'
						. ' (select id, nombre as nombre_status from status_citas where id != 2) as status_citas left join'
						. ' (select status, count(*) as total from data_citas where id > 0 '.$fecha.'  group by status) as total'
						. ' on status_citas.id = total.status ';
		$consulta = $this->db->query($sql);
		return $consulta->result();
	}

	public function total_general_motivo($fecha_inicio = FALSE, $fecha_final = FALSE) {
		$fecha = ' ';

		if ($fecha_inicio != FALSE) {
			$fecha_inicio = $this->db->escape($fecha_inicio);
			$fecha = $fecha . ' and  fecha >= ' . $fecha_inicio;
		}

		if ($fecha_final != FALSE) {
			$fecha_final = $this->db->escape($fecha_final);
			$fecha = $fecha . ' and  fecha <= ' . $fecha_final;
		}

		$sql = 'select id, nombre_motivo, total from'
						. ' (select id, nombre as nombre_motivo from motivos_citas) as motivos_citas left join'
						. ' (select motivo, count(*) as total from data_citas where id > 0 '.$fecha.'  group by motivo) as total'
						. ' on motivos_citas.id = total.motivo ';
		$consulta = $this->db->query($sql);
		return $consulta->result();
	}

	public function total_general_motivo_status ($fecha_inicio = FALSE, $fecha_final = FALSE) {
		$fecha = ' ';
		
		if ($fecha_inicio != FALSE) {
			$fecha_inicio = $this->db->escape($fecha_inicio);
			$fecha = $fecha . ' and  fecha >= ' . $fecha_inicio;
		}

		if ($fecha_final != FALSE) {
			$fecha_final = $this->db->escape($fecha_final);
			$fecha = $fecha . ' and  fecha <= ' . $fecha_final;
		}

		$sql = 'select id, nombre, total_inasistente, total_suspendida, total_atendido from'
				.' (select id, nombre, total_inasistente, total_suspendida from'
				.' (select id, nombre, total_inasistente from'
				.' (select id, nombre from motivos_citas) as base left join'
				.' (select motivo, count(*) as total_inasistente from citas where status = 1 '.$fecha.' group by motivo) as inasistente'
				.' on base.id = inasistente.motivo) as base left join'
				.' (select motivo, count(*) as total_suspendida from citas where status = 4 '.$fecha.' group by motivo) as suspendida'
				.' on base.id = suspendida.motivo) as base left join'
				.' (select motivo, count(*) as total_atendido from citas where status = 3 '.$fecha.' group by motivo) as atendido'
				.' on base.id = atendido.motivo ';
		$consulta = $this->db->query($sql);
		return $consulta->result();
	}
	
	public function total_especialidades ($fecha_inicio = FALSE, $fecha_final = FALSE) {
		$fecha = ' ';
		
		if ($fecha_inicio != FALSE) {
			$fecha_inicio = $this->db->escape($fecha_inicio);
			$fecha = $fecha . ' and  fecha >= ' . $fecha_inicio;
		}

		if ($fecha_final != FALSE) {
			$fecha_final = $this->db->escape($fecha_final);
			$fecha = $fecha . ' and  fecha <= ' . $fecha_final;
		}

		$sql = ' select id, nombre, total, total_evaluacion, total_tratamiento, total_reevaluacion from'
						. ' (select id, nombre, total, total_evaluacion, total_tratamiento from'
						. ' (select id, nombre, total, total_evaluacion from'
						. ' (select id, nombre, total from'
						. ' (select id, nombre from especialidades) as especialidades left join'
						. ' (select especialidad, count(*) as total from  data_citas where id > 0 and status = 3 '.$fecha.' group by especialidad) as total'
						. ' on especialidades.id = total.especialidad) as base left join'
						. ' (select especialidad, count(*) as total_evaluacion from  data_citas where id > 0 and status = 3 and motivo = 1  '.$fecha.' group by especialidad) as total_evaluacion'
						. ' on base.id = total_evaluacion.especialidad) as base left join'
						. ' (select especialidad, count(*) as total_tratamiento from  data_citas where id > 0 and status = 3 and motivo = 2  '.$fecha.' group by especialidad) as total_tratamiento'
						. ' on base.id = total_tratamiento.especialidad) as base left join'
						. ' (select especialidad, count(*) as total_reevaluacion from  data_citas where id > 0 and status = 3 and motivo = 3 '.$fecha.' group by especialidad) as total_reevaluacion'
						. ' on base.id = total_reevaluacion.especialidad';

		$consulta = $this->db->query($sql);
		return $consulta->result();
	}

}

?>
