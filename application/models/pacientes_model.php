<?php

class Pacientes_model extends CI_Model {

  function __construct() {
    parent::__construct();
    $this->load->database();
  }

  //inserta o actualiza el paciente en la base de datos, segun sea el caso
  public function guardar($p) {
    $claves = '';
    $valores = '';
    $update = '';
    foreach ($p as $key => $value) {
      if ($key == 'id' || $key == 'historia' || $key == 'f_ingreso') {
        continue;
      }
      if ($key != 'telefonos') {
        $claves .= $claves == '' ? $key : ',' . $key;
        $valores .= $valores == '' ? $this->db->escape($value) : ',' . $this->db->escape($value);
        $update .= $update == '' ? $key . ' = ' . $this->db->escape($value) : ',' . $key . ' = ' . $this->db->escape($value);
      } else {
        $claves .= $claves == '' ? $key : ',' . $key;
        $valores .= $valores == '' ? $key : ',' . 'ARRAY' . str_replace('"', "'", json_encode($value));
        $update .= $update == '' ? $key . ' = ' . 'ARRAY' . str_replace('"', "'", json_encode($value)) : ',' . $key . ' = ' . 'ARRAY' . str_replace('"', "'", json_encode($value));
      }
    }

    if ($this->session->userdata('grupo_usuario') == 1 || $this->session->userdata('grupo_usuario') == 2) {
      $p['historia'] = !is_numeric($p['historia']) ? 'null' : $p['historia'];
      $p['f_ingreso'] = !strtotime($p['f_ingreso']) ? 'null' : $this->db->escape($p['f_ingreso']);
      $sql = "insert into pacientes ($claves ,historia,f_ingreso,u_registro,fh_registro) values (" . $valores . "," .
        $p['historia'] . "," . $p['f_ingreso'] . "," . $this->session->userdata('id') . ",localtimestamp)";
      $sql2 = "update pacientes set " . $update .
        " ,historia = " . $p['historia'] .
        " ,f_ingreso = " . $p['f_ingreso'] .
        " ,u_modificacion = " . $this->session->userdata('id') .
        " ,fh_modificacion = localtimestamp" .
        " where id =" . $p['id'];
    } else {
    $sql = "insert into pacientes ($claves ,u_registro,fh_registro) values (" . $valores . "," .
      $this->session->userdata('id') . ",localtimestamp)";
    $sql2 = "update pacientes set " . $update .
      " ,u_modificacion = " . $this->session->userdata('id') .
      " ,fh_modificacion = localtimestamp" .
      " where id =" . $p['id'];
    }



    if (!is_numeric($p['id'])) {
      $this->db->query($sql);
      if ($this->db->affected_rows() > 0) {
        $sql = 'SELECT LASTVAL() as id';
        $query = $this->db->query($sql);
        return $query->row()->id;
      } else {
        return -1;
      }
    } else {
      if ($this->db->query($sql2)) {
        return $this->db->affected_rows();
      } else {
        return -1;
      }
    }
  }

  public function eliminar($id) {
    //Eliminamos el elemento de la estado
    $sql = 'delete from pacientes where id = ' . $id;
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function get($id = FALSE) {
//    $this->db->query("SET datestyle TO postgres, dmy;");
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select * from pacientes';
    if ($id == FALSE) {
      $sql = $sql . ' order by id';
      $consulta = $this->db->query($sql);
      return $consulta->result();
    } else {
      $sql = $sql . ' where id = ' . $id . ' order by id desc';
      $consulta = $this->db->query($sql);
      return $consulta->row();
    }
  }

  public function get_info($id = FALSE) {
//    $this->db->query("SET datestyle TO postgres, dmy;");
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select * from pacientes_lista';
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

    $sql = "select *,telefonos[1] as telefono from pacientes_lista";
    if ($buscar != FALSE || $buscar != '') {
      $palabras = preg_split("/[\s,]+/", $buscar);
      $i = 0;
      foreach ($palabras as $row) {
        $row = $this->db->escape_like_str($row);
        if ($i++ == 0) {
          $sql .= " where";
        } else {
          $sql .= " and";
        }
        $sql .= " (lower(nombre) like '%" . strtolower($row) . "%'";
        $sql .= " or lower(apellido) like '%" . strtolower($row) . "%'";
        if (is_numeric($row)) {
          $sql .= " or historia = " . $row;
        }
        $sql .= ')';
      }
    }
    $sql = $sql . " order by id desc";
    $sql = $sql . " limit " . $limit . " offset " . $offset;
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
        if ($i++ == 0) {
          $sql .= " where";
        } else {
          $sql .= " and";
        }
        $sql .= " (lower(nombre) like '%" . strtolower($row) . "%'";
        $sql .= " or lower(apellido) like '%" . strtolower($row) . "%'";
        if (is_numeric($row)) {
          $sql .= " or historia = " . (int) $row;
        }
        $sql .= ')';
      }
    }
    $consulta = $this->db->query($sql);
    return $consulta->row()->total;
  }

  //Devuelve la lista de especialidades a las que esta asociado el paciente
  public function get_representantes($id) {
    $sql = "select * from pacientes_representantes_lista where paciente = $id order by representante_nombre";
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function get_especialidades($id) {
    $sql = "select * from pacientes_especialidades_lista where paciente = $id order by especialidad_nombre";
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  //Devuelve la lista de diagnosticos que posee el paciente
  public function get_diagnosticos($id) {
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = "select * from pacientes_diagnosticos_lista where paciente = $id order by diagnostico_nombre";
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function agregar_diagnostico($id, $diagnostico, $nuevo) {
    if ($diagnostico == -100) {
      $this->load->model('general_model');
      $diagnostico = $this->general_model->agregar('diagnosticos', $nuevo);
      if ($diagnostico < 1) {
        return $diagnostico;
      }
    }
    $sql = "insert into pacientes_diagnosticos values($id,$diagnostico,localtimestamp," . $this->session->userdata('id') . ")";
    if ($this->db->query($sql)) {
      return $this->db->affected_rows();
    } else {
      return -1;
    }
  }

  public function agregar_especialidad($id, $especialidad, $status, $f_status) {
    $f_status = $this->db->escape($f_status);
    //Si ya esta relacionado el paciente con la especialidad simplemente editamos el status
    $sql = "select count(*) as total from pacientes_especialidades where paciente=$id and especialidad=$especialidad";
    $consulta = $this->db->query($sql);

    if ($consulta->row()->total == 0) {
      $sql = "insert into pacientes_especialidades values($id,$especialidad,$status,localtimestamp," . $this->session->userdata('id') . ",$f_status)";
    } else {
      $sql = "update pacientes_especialidades set status=$status, f_status=$f_status where paciente=$id and especialidad=$especialidad";
    }

    if ($this->db->query($sql)) {
      return $this->db->affected_rows();
    } else {
      return -1;
    }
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

  public function asignar_historia($paciente) {
    //Si ya hay un paciente o el numero de historia 
    $consulta = $this->db->query("select max(historia) as total from pacientes");

    $f_ingreso = $this->db->escape(date('d-m-Y'));
    $historia = !is_numeric($consulta->row()->total) ? 1 : $consulta->row()->total + 1;

    $sql = "update pacientes set historia = $historia , f_ingreso = $f_ingreso, fh_modificacion = localtimestamp," .
      " u_modificacion = " . $this->session->userdata('id') . " where id = $paciente";
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

}
