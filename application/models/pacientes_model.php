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

  public function filtrar($buscar = FALSE, $offset = 0, $limit = 10, $referido = -1) {
    $this->db->query("SET datestyle TO postgres, dmy;");
//		$buscar = $this->db->escape_like_str($buscar);

    $sql = "select *,telefonos[1] as telefono from pacientes_lista";
    if ($referido == -2) {
      $sql .= " where historia > 0";
    }else{
      if($referido >=0){
        $sql .= " where referido = ". (int)$referido;
      }else{
        $sql .= " where referido >= 0";
      }

    }
    if ($buscar != FALSE || $buscar != '') {
      $palabras = preg_split("/[\s,]+/", $buscar);
      foreach ($palabras as $row) {
        $row = $this->db->escape_like_str($row);
        $sql .= " and (lower(nombre) like '%" . strtolower($row) . "%'";
        $sql .= " or lower(apellido) like '%" . strtolower($row) . "%'";
        if (is_numeric($row)) {
          $sql .= " or historia = " . $row;
        }
        $sql .= ')';
      }
    }
    $sql = $sql . " order by historia desc, id desc";
    $sql = $sql . " limit " . $limit . " offset " . $offset;
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function total_filtradas($buscar = FALSE,$referido=-1) {
//		$buscar = $this->db->escape_like_str($buscar);

    $sql = "select count(*) as total from pacientes_lista";
    if ($referido == -2) {
      $sql .= " where historia > 0";
    }else{
      if($referido >=0){
        $sql .= " where referido = ". (int)$referido;
      }else{
        $sql .= " where referido >= 0";
      }

    }
    if ($buscar != FALSE || $buscar != '') {
      $palabras = preg_split("/[\s,]+/", $buscar);
      foreach ($palabras as $row) {
        $row = $this->db->escape_like_str($row);
        $sql .= " and (lower(nombre) like '%" . strtolower($row) . "%'";
        $sql .= " or lower(apellido) like '%" . strtolower($row) . "%'";
        if (is_numeric($row)) {
          $sql .= " or historia = " . $row;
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

  public function get_hermanos($paciente) {
    $sql = "select * from pacientes_hermanos_lista where paciente = $paciente order by id";
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function get_hermano($id) {
    $sql = "select * from pacientes_hermanos where id = $id";
    $consulta = $this->db->query($sql);
    return $consulta->row();
  }

  public function get_datos_representante($cedula) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    $cedula = $this->db->escape($cedula);
    $sql = "select * from representantes where lower(cedula) = lower($cedula)";
    $consulta = $this->db->query($sql);
    return $consulta->row();
  }

  public function get_representante($paciente, $representante) {
    $this->db->query("SET datestyle TO postgres, dmy;");
    $sql = "select * from pacientes_representantes_lista where paciente = $paciente and representante = $representante";
    $consulta = $this->db->query($sql);
    return $consulta->row();
  }

  public function get_especialidades($id) {
    $this->db->query("SET datestyle TO postgres, dmy;");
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
    $sql = "select count(*) as total from pacientes_diagnosticos where paciente = $id and diagnostico = $diagnostico";
    $consulta = $this->db->query($sql);
    if ($consulta->row()->total > 0) {
      return -2;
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

  public function eliminar_representante($id, $representante) {
    //Eliminamos el elemento 
    $sql = "delete from pacientes_representantes where paciente = $id and representante = $representante";
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function eliminar_hermano($id) {
    //Eliminamos el elemento 
    $sql = "delete from pacientes_hermanos where id = $id";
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

//Recibe el representante
  public function agregar_representante($rep) {
    $rep = (object) $rep;
    $rep->cedula = $this->db->escape($rep->cedula);
    $rep->nombre = $this->db->escape($rep->nombre);
    $rep->apellido = $this->db->escape($rep->apellido);
    $rep->f_nacimiento = !strtotime($rep->f_nacimiento) ? 'null' : $this->db->escape($rep->f_nacimiento);
    $rep->l_nacimiento = $this->db->escape($rep->l_nacimiento);
    $rep->direccion = $this->db->escape($rep->direccion);
    $rep->grado_instruccion = $this->db->escape($rep->grado_instruccion);
    $rep->ocupacion = $this->db->escape($rep->ocupacion);
    if (!is_numeric($rep->representante) && !is_numeric($rep->representante1)) {
      $sql = "insert into representantes (cedula,nombre,apellido,sexo,f_nacimiento,l_nacimiento,direccion,grado_instruccion,ocupacion)" .
        " values($rep->cedula,$rep->nombre,$rep->apellido,$rep->sexo,$rep->f_nacimiento,$rep->l_nacimiento,$rep->direccion," .
        "$rep->grado_instruccion,$rep->ocupacion)";
    } else {
      $id = is_numeric($rep->representante) ? $rep->representante : $rep->representante1;
      $sql = "update representantes set cedula = $rep->cedula, nombre = $rep->nombre, apellido = $rep->apellido, sexo = $rep->sexo," .
        " f_nacimiento = $rep->f_nacimiento, l_nacimiento = $rep->l_nacimiento, direccion = $rep->direccion, grado_instruccion = $rep->grado_instruccion," .
        " ocupacion = $rep->ocupacion where id = $id";
    }
//    return $sql;
    $this->db->query($sql);
    if ($this->db->affected_rows() > 0) {
      if (!is_numeric($rep->representante) && !is_numeric($rep->representante1)) {
        $sql = 'SELECT LASTVAL() as id';
        $query = $this->db->query($sql);
        $id = $query->row()->id;
      }
      if (!is_numeric($rep->representante)) {
        $sql = "insert into pacientes_representantes values ($rep->paciente,$id,$rep->parentesco,localtimestamp," . $this->session->userdata('id') . ")";
      } else {
        $sql = "update pacientes_representantes set parentesco = $rep->parentesco, fh_registro = localtimestamp, u_registro = " . $this->session->userdata('id') .
          " where paciente = $rep->paciente and representante = $rep->representante";
      }
      if ($this->db->query($sql))
        return 1;
      else
        return -1;
    } else {
      return -1;
    }
  }

  public function get_antecedentes($id) {
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = "select * from antecedentes where paciente = $id";
    $query = $this->db->query($sql);
    if (count($query->row()) > 0) {
      $antecedentes = $query->row();
      $antecedentes->aborto = str_split(decbin($antecedentes->aborto));
      $antecedentes->familiares = str_split(decbin($antecedentes->familiares));
    } else {
      $antecedentes = new stdClass();
      $antecedentes->paciente = $id;
      $antecedentes->gestacion = '';
      $antecedentes->aborto = str_split('00000000');
      $antecedentes->familiares = str_split('00000000');
      $antecedentes->parto = '';
      $antecedentes->controlado = '';
      $antecedentes->complicaciones = '';
      $antecedentes->causa = '';
      $antecedentes->motivo = '';
      $antecedentes->s_gestacion = '';
      $antecedentes->patologias = '';
      $antecedentes->madre_patologia = '';
      $antecedentes->padre_patologia = '';
      $antecedentes->embarazo_actual = '';
      $antecedentes->grupo_familiar = '';
      $antecedentes->observaciones = '';
      $antecedentes->vacunacion = '';
      $antecedentes->personales = '';
      $antecedentes->ocupacion = '';
      $antecedentes->vivienda = '';
      $antecedentes->construccion = '';
      $antecedentes->aguas_blancas = '';
      $antecedentes->excretas = '';
      $antecedentes->nro_ambientes = '';
      $antecedentes->nro_ambientes_dormir = '';
      $antecedentes->grafar = '';
    }
    return $antecedentes;
  }

  public function guardar_antecedentes($ant) {
    $ant->gestacion = $this->db->escape($ant->gestacion);
    $ant->aborto = array_sum($ant->aborto);
    $ant->familiares = array_sum($ant->familiares);
    $ant->parto = $this->db->escape($ant->parto);
    $ant->controlado = $this->db->escape($ant->controlado);
    $ant->complicaciones = $this->db->escape($ant->complicaciones);
    $ant->causa = $this->db->escape($ant->causa);
    $ant->motivo = $this->db->escape($ant->motivo);
    $ant->s_gestacion = is_numeric($ant->s_gestacion) ? $ant->s_gestacion : 'null';
    $ant->patologias = $this->db->escape($ant->patologias);
    $ant->madre_patologia = $this->db->escape($ant->madre_patologia);
    $ant->padre_patologia = $this->db->escape($ant->padre_patologia);
    $ant->embarazo_actual = $this->db->escape($ant->embarazo_actual);
    $ant->grupo_familiar = $this->db->escape($ant->grupo_familiar);
    $ant->observaciones = $this->db->escape($ant->observaciones);
    $ant->vacunacion = $this->db->escape($ant->vacunacion);
    $ant->personales = $this->db->escape($ant->personales);
    $ant->ocupacion = $this->db->escape($ant->ocupacion);
    $ant->vivienda = $this->db->escape($ant->vivienda);
    $ant->construccion = $this->db->escape($ant->construccion);
    $ant->aguas_blancas = $this->db->escape($ant->aguas_blancas);
    $ant->excretas = $this->db->escape($ant->excretas);
    $ant->nro_ambientes = is_numeric($ant->nro_ambientes) ? $ant->nro_ambientes : 'null';
    $ant->nro_ambientes_dormir = is_numeric($ant->nro_ambientes_dormir) ? $ant->nro_ambientes_dormir : 'null';
    $ant->grafar = is_numeric($ant->grafar) ? $ant->grafar : 'null';

    $sql = "select count(*) as total from antecedentes where paciente = $ant->paciente";
    $consulta = $this->db->query($sql);
    if ($consulta->row()->total == 0) {
      $sql = "insert into antecedentes (paciente,gestacion,aborto,familiares,parto,controlado,complicaciones,causa,motivo,s_gestacion,patologias," .
        "madre_patologia,padre_patologia,embarazo_actual,grupo_familiar,observaciones,vacunacion,personales,ocupacion,vivienda,construccion," .
        "aguas_blancas,excretas,nro_ambientes,nro_ambientes_dormir,grafar,fh_registro,u_registro) values (" .
        "$ant->paciente,$ant->gestacion,$ant->aborto,$ant->familiares,$ant->parto,$ant->controlado,$ant->complicaciones,$ant->causa,$ant->motivo," .
        "$ant->s_gestacion,$ant->patologias,$ant->madre_patologia,$ant->padre_patologia,$ant->embarazo_actual,$ant->grupo_familiar,$ant->observaciones," .
        "$ant->vacunacion,$ant->personales,$ant->ocupacion,$ant->vivienda,$ant->construccion,$ant->aguas_blancas,$ant->excretas,$ant->nro_ambientes," .
        "$ant->nro_ambientes_dormir,$ant->grafar,localtimestamp," . $this->session->userdata('id') . ")";
    } else {
      $sql = "update antecedentes set " .
        " gestacion = $ant->gestacion," .
        " aborto = $ant->aborto," .
        " familiares = $ant->familiares," .
        " parto = $ant->parto," .
        " controlado = $ant->controlado," .
        " complicaciones = $ant->complicaciones," .
        " causa = $ant->causa," .
        " motivo = $ant->motivo," .
        " s_gestacion = $ant->s_gestacion," .
        " patologias = $ant->patologias," .
        " madre_patologia = $ant->madre_patologia," .
        " padre_patologia = $ant->padre_patologia," .
        " embarazo_actual = $ant->embarazo_actual," .
        " grupo_familiar = $ant->grupo_familiar," .
        " observaciones = $ant->observaciones," .
        " vacunacion = $ant->vacunacion," .
        " personales = $ant->personales," .
        " ocupacion = $ant->ocupacion," .
        " vivienda = $ant->vivienda," .
        " construccion = $ant->construccion," .
        " aguas_blancas = $ant->aguas_blancas," .
        " excretas = $ant->excretas," .
        " nro_ambientes = $ant->nro_ambientes," .
        " nro_ambientes_dormir = $ant->nro_ambientes_dormir," .
        " grafar = $ant->grafar," .
        " fh_modificacion = localtimestamp," .
        " u_modificacion = " . $this->session->userdata('id') .
        " where paciente = $ant->paciente";
    }
//    return $sql;
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function guardar_hermano($hermano) {
    $hermano = (object) $hermano;
    $hermano->edad = !is_numeric($hermano->edad) ? 'null' : $hermano->edad;
    $hermano->sexo = !is_numeric($hermano->sexo) ? 'null' : $hermano->sexo;
    $hermano->sano = $this->db->escape($hermano->sano);
    $hermano->patologia = $this->db->escape($hermano->patologia);
    if (!is_numeric($hermano->id)) {
      $sql = "insert into pacientes_hermanos (paciente,edad,sexo,sano,patologia)" .
        " values($hermano->paciente,$hermano->edad,$hermano->sexo,$hermano->sano,$hermano->patologia)";
    } else {
      $sql = "update pacientes_hermanos set".
        " edad = $hermano->edad,".
        " sexo = $hermano->sexo,".
        " sano = $hermano->sano,".
        " patologia = $hermano->patologia".
        " where id = $hermano->id";
    }
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  
}
