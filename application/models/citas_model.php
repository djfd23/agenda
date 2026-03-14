<?php

class Citas_model extends CI_Model {

  function __construct() {
    parent::__construct();
    $this->load->database();
  }

  public function guardar($cita) {
    $cita->observaciones = $this->db->escape($cita->observaciones);
    if (!isset($cita->turno) || !is_numeric($cita->turno))
      $cita->turno = 'null';
    if (!isset($cita->status))
      $cita->status = 1;
    if ($cita->turno == 'null' && !in_array($cita->status, array(1,4)))
      $cita->status = 1;

    //verificamos que no tenga otra cita con el mismo especialista el mismo dia
    if (!is_numeric($cita->id)) {
      $cita->fecha = $this->db->escape($cita->fecha);
      $sql = 'select count(*) as total from citas where especialista = ' . $cita->especialista .' and paciente = ' . $cita->paciente . ' and fecha = ' . $cita->fecha;
      $consulta = $this->db->query($sql);
      if ($consulta->row()->total > 0)
        return -2;
    }

    //buscamos los datos de paciente para anexarlos a la historia
    $sql = 'select id,historia,referido from pacientes where id = ' . $cita->paciente;
    $consulta = $this->db->query($sql);
    $historia = is_numeric($consulta->row()->historia) ? $consulta->row()->historia : 'null';
    $referido = $consulta->row()->referido;

    //si es una cita nueva
    if (!is_numeric($cita->id)) {
      //insertamos el elemento con el id obtenido
      $sql = "insert into citas (especialista,paciente,historia,referido,fecha,motivo,observaciones,status,fh_registro,u_registro)" .
        " values($cita->especialista,$cita->paciente,$historia,$referido,$cita->fecha,$cita->motivo,$cita->observaciones,$cita->status,localtimestamp," .
        $this->session->userdata('id') . ")";
    } else {
      if ($this->session->userdata('grupo_usuario') <=2){
        $sql = "update citas set motivo = $cita->motivo, status = $cita->status, turno = $cita->turno, especialista=$cita->especialista, " .
          " observaciones = $cita->observaciones, fh_modificacion = localtimestamp, u_modificacion = " . $this->session->userdata('id') .
          " where id = $cita->id";        
      }else{
        $sql = "update citas set motivo = $cita->motivo, status = $cita->status, " .
          " observaciones = $cita->observaciones, fh_modificacion = localtimestamp, u_modificacion = " . $this->session->userdata('id') .
          " where id = $cita->id";                
      }
    }
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function eliminar($cita) {
    //Eliminamos el elemento de la estado
    $sql = "delete from citas where id = $cita";
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function atender_cita($cita) {
    //para suspender la cita le pasamos el valor de 4 al status
    $sql = 'update citas set' .
      ' status = 2,' .
      ' fh_modificacion = localtimestamp,' .
      ' u_modificacion = ' . $this->session->userdata('id') .
      ' where status = 1 and id = ' . $cita;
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
    $sql = 'select * from citas_lista where id = ' . $id;
    $consulta = $this->db->query($sql);
    $cita = $consulta->row();

    //Si no es el día de la cita o ya tiene un turno asignado
    if (date('d-m-Y', strtotime($cita->fecha)) !== date('d-m-Y') || is_numeric($cita->turno))
      return -2;

    $cita->fecha = $this->db->escape($cita->fecha);
    if ($cita->especialidad != 8)
      $sql = 'select max(turno) as turno from citas where especialista = ' . $cita->especialista . ' and fecha = ' . $cita->fecha;
    else
      $sql = 'select max(turno) as turno from citas_lista where especialidad = 8 and fecha = ' . $cita->fecha;
    $consulta = $this->db->query($sql);
    $turno = !is_numeric($consulta->row()->turno) ? 1 : $consulta->row()->turno + 1;

    $sql = 'update citas set' .
      ' turno = ' . $turno .
      ' where id = ' . $cita->id;
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function get_info($id = FALSE) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    if ($id === FALSE)
      return FALSE;
    $sql = 'select * from citas_lista where id = ' . (int) $id;
    $consulta = $this->db->query($sql);
    return $consulta->row();
  }

  public function get($id = FALSE) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    if ($id === FALSE)
      return FALSE;
    $sql = 'select * from citas where id = ' . (int) $id;
    $consulta = $this->db->query($sql);
    return $consulta->row();
  }

  public function citas_especialistas($especialista = FALSE, $fecha = FALSE) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    $fecha = !strtotime($fecha) ? $this->db->escape(date('d-m-Y')) : $this->db->escape($fecha);
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select * from citas_lista3';
    $sql = $sql . ' where especialista = ' . $especialista . ' and fecha = ' . $fecha;
    $sql = $sql . ' order by turno,historia,id';
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function citas_especialidad($especialidad = FALSE, $fecha = FALSE) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    $fecha = !strtotime($fecha) ? $this->db->escape(date('d-m-Y')) : $this->db->escape($fecha);
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select * from citas_lista3';
    $sql = $sql . ' where especialidad = ' . $especialidad . ' and fecha = ' . $fecha;
    $sql = $sql . ' order by turno,historia,id';
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function calendario_especialistas($especialista = FALSE, $start = FALSE ,$end = FALSE) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    $start = $this->db->escape(date('d-m-Y',$start/1000));
    $end = $this->db->escape(date('d-m-Y',$end/1000));
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select id,paciente,historia,paciente_nombre,fecha,status_nombre,motivo,motivo_nombre,referido_nombre,telefonos,diagnostico from citas_lista3';
    if ($especialista == 15 or $especialista == 16)
      $sql = $sql . ' where (especialista = 15 or especialista =16) and fecha >= ' . $start. ' and fecha <= '. $end;
    else
      $sql = $sql . ' where especialista = ' . $especialista . ' and fecha >= ' . $start. ' and fecha <= '. $end;
    $sql = $sql . ' order by historia,id';
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function citas_pacientes($paciente = FALSE, $fecha = FALSE, $condicion = 0) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    $fecha = !strtotime($fecha) ? $this->db->escape(date('d-m-Y')) : $this->db->escape($fecha);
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

  public function atencion_cita($cita) {

    $sql = 'update citas set' .
      ' fh_modificacion = localtimestamp,' .
      ' status = ' . $cita->status .','.
      ' motivo = ' . $cita->motivo .',';
    if (isset($cita->especialista) && is_numeric($cita->especialista)) 
      $sql .= 'especialista = '. $cita->especialista.',';

    $sql .= ' u_modificacion = ' . $this->session->userdata('id') . ',';

    if (($cita->status == 2) || ($cita->status == 3)) {
      $cita->observaciones = $this->db->escape($cita->observaciones);
      $cita->evolucion = $this->db->escape($cita->evolucion);
      $sql = $sql . ' evolucion = ' . $cita->evolucion. ','.
      'observaciones = '. $cita->observaciones;
    }

    if ($cita->status == 4) {
      $cita->observaciones = $this->db->escape($cita->observaciones);
      $sql = $sql . ' observaciones = ' . $cita->observaciones;
    }

    $sql = $sql . ' where id = ' . $cita->id;

    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function get_evolucion($id = FALSE) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    if ($id === FALSE)
      return FALSE;
    $sql = 'select * from citas_lista where id = ' . (int) $id;
    $consulta = $this->db->query($sql);
    $paciente = $consulta->row()->paciente;

    $sql = 'select * from citas_lista where paciente = ' . (int) $paciente . ' and fecha <= localtimestamp order by fecha desc';
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function get_historial_evolucion($id = FALSE) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    $sql = 'select * from citas_lista where paciente = ' . (int) $id . ' and fecha <= localtimestamp order by fecha desc';
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

}
