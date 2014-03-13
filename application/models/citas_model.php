<?php

class Citas_model extends CI_Model {

  function __construct() {
    parent::__construct();
    $this->load->database();
  }

  public function agregar($cita) {
    $cita->fecha = $this->db->escape($cita->fecha);
    $cita->observaciones = $this->db->escape($cita->observaciones);

    //verificamos que no tenga otra cita con el mismo especialista el mismo dia
    $sql = 'select count(*) as total from citas where especialista = ' . $cita->especialista . ' and paciente = ' . $cita->paciente . ' and fecha = ' . $cita->fecha;
    $consulta = $this->db->query($sql);
    if ($consulta->row()->total > 0)
      return -2;

    //buscamos los datos de paciente para anexarlos a la historia
    $sql = 'select id,historia,referido from pacientes_lista where id = ' . $cita->paciente;
    $consulta = $this->db->query($sql);
    $historia = is_numeric($consulta->row()->historia) ? $consulta->row()->historia : 'null';
    $referido = $consulta->row()->referido;

    //insertamos el elemento con el id obtenido
    $sql = "insert into citas (especialista,paciente,historia,referido,fecha,motivo,observaciones,status,fh_registro,u_registro)
						values($cita->especialista,$cita->paciente,$historia,$referido,$cita->fecha,$cita->motivo,$cita->observaciones,1,localtimestamp," .
      $this->session->userdata('id') . ")";
    $this->db->query($sql);
    if ($this->db->affected_rows() > 0) {
      $sql = 'SELECT LASTVAL() as id';
      $query = $this->db->query($sql);
      //devolvemos el id de la consulta creada
      return $query->row()->id;
    } else
      return -1;
  }

  public function editar($cita) {
    $cita->observaciones = $this->db->escape($cita->observaciones);

    $sql = "update citas set observaciones = $cita->observaciones, motivo = $cita->motivo, fh_modificacion = localtimestamp," .
      " u_modificacion = " . $this->session->userdata('id') . "  where id = $cita->id";
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function eliminar($cita) {
    //Eliminamos el elemento de la estado
    $sql = "delete from citas where id = $cita->id";
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function atender_cita($cita) {
    //para suspender la cita le pasamos el valor de 4 al status
    $sql = 'update citas set' .
      ' status = 2,' .
      ' fh_modificacion = localtimestamp,' .
      ' u_modificacion = ' . $this->session->userdata('id') .
      ' where id = ' . $cita->id;
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function finalizar_consulta($cita) {
    $cita->evolucion = $this->db->escape($cita->evolucion);
    $sql = 'update citas set' .
      ' status = 3,' .
      ' fh_modificacion = localtimestamp,' .
      ' u_modificacion = ' . $this->session->userdata('id') . ',' .
      ' evolucion = ' . $cita->evolucion .
      ' where id = ' . $cita->id;
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function asignar_turno($id) {
    $sql = 'select * from citas where id = ' . $id;
    $consulta = $this->db->query($sql);
    $cita = $consulta->row();

    //Si no es el día de la cita o ya tiene un turno asignado
    if (date('d-m-Y',  strtotime($cita->fecha)) !== date('d-m-Y') || is_numeric($cita->turno))
      return -2;

    $cita->fecha = $this->db->escape($cita->fecha);
    $sql = 'select max(turno) as turno from citas where especialista = ' . $cita->especialista . ' and fecha = ' . $cita->fecha;
    $consulta = $this->db->query($sql);
    $turno = !is_numeric($consulta->row()->turno) ? 1 : $consulta->row()->turno + 1;

    $sql = 'update citas set' .
      ' turno = ' . $turno .
      ' where id = ' . $cita->id;
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function get_info($id = FALSE) {
    if ($id === FALSE)
      return FALSE;
    $sql = 'select * from citas_lista where id = ' . (int) $id;
    $consulta = $this->db->query($sql);
    return $consulta->row();
  }

  public function get($id = FALSE) {
    if ($id === FALSE)
      return FALSE;
    $sql = 'select * from citas where id = ' . (int) $id;
    $consulta = $this->db->query($sql);
    return $consulta->row();
  }

  public function citas_especialistas($especialista = FALSE, $fecha = FALSE) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    $fecha = $this->db->escape($fecha);
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select * from citas_lista3';
    $sql = $sql . ' where especialista = ' . $especialista . ' and fecha = ' . $fecha;
    $sql = $sql . ' order by turno,historia,id';
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function citas_pacientes($paciente = FALSE, $fecha = FALSE, $condicion = 0) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    if ($fecha === FALSE)
      $fecha = date('d-m-Y');
    $fecha = $this->db->escape($fecha);
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select * from citas_lista';
    $sql .= ' where paciente = ' . $paciente;
    if ($condicion == 0)
      $sql .= ' and fecha = ' . $fecha;
    if ($condicion == -1)
      $sql .= ' and fecha < ' . $fecha;
    if ($condicion == 1)
      $sql .= ' and fecha > ' . $fecha;
    $sql = $sql . ' order by fecha,turno,id';
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

}
