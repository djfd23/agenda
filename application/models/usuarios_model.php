<?php

class Usuarios_model extends CI_Model {

  function __construct() {
    parent::__construct();
    $this->load->database();
  }

  public function guardar($p) {
    //primero validamos que no este registrado otro usuario con la misma cedula o correo
    if (!is_numeric($p['id'])) {
      $sql = 'select count(*) as total from usuarios where lower(cedula)=lower(' . $this->db->escape($p['cedula']) .
        ') or lower(correo)=lower(' . $this->db->escape($p['correo']) . ')';
    } else {
      $sql = 'select count(*) as total from usuarios where id<>' . $p['id'] . ' and (lower(cedula)=lower(' . $this->db->escape($p['cedula']) .
        ') or lower(correo)=lower(' . $this->db->escape($p['correo']) . '))';
    }
    $query = $this->db->query($sql);
    if ($query->row()->total > 0) {
      return -2;
    }
    //fin de la validacion. 		

    $claves = '';
    $valores = '';
    $update = '';
    foreach ($p as $key => $value) {
      if ($key == 'id') {
        continue;
      }
      if ($key != 'especialidad' && $key != 'turno') {
        $claves .= $claves == '' ? $key : ',' . $key;
        $valores .= $valores == '' ? $this->db->escape($value) : ',' . $this->db->escape($value);
        $update .= $update == '' ? $key . ' = ' . $this->db->escape($value) : ',' . $key . ' = ' . $this->db->escape($value);
      } else {
        $claves .= ',' . $key;
        $valores .= $valores == '' ? '' : ',';
        $valores .=!is_numeric($value) ? 'null' : $this->db->escape($value);
        $update .= ',' . $key . ' = ';
        $update .=!is_numeric($value) ? 'null' : $this->db->escape($value);
      }
    }

    $sql_insert = "insert into usuarios (" . $claves . ",clave,fh_registro) values (" . $valores . "," .
      $this->db->escape(sha1(md5($p['cedula']))) . ",localtimestamp)";
    $sql_update = "update usuarios set " . $update . ", fh_modificacion = localtimestamp where id =" . $p['id'];
    if (!is_numeric($p['id'])) {//Si no tiene un id numerico significa que debemos agregarlo
      $this->db->query($sql_insert);
      if ($this->db->affected_rows() > 0) {
        $sql = 'SELECT LASTVAL() as id';
        $query = $this->db->query($sql);
        return $query->row()->id; //Devolvemos el id con el que fue insertado el usuario
      } else {
        return -1;
      }
    } else {
      if ($this->db->query($sql_update)) {
        return $this->db->affected_rows();
      } else {
        return -1;
      }
    }
  }

  public function eliminar($id) {
    //Eliminamos el elemento de la estado
    $sql = 'delete from usuarios where id = ' . (int) $id;
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function get($id = FALSE) {
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select * from usuarios';
    if ($id == FALSE) {
      $sql = $sql . ' order by id desc';
      $consulta = $this->db->query($sql);
      return $consulta->result();
    } else {
      $sql = $sql . ' where id = ' . (int) $id . ' order by id desc';
      $consulta = $this->db->query($sql);
      return $consulta->row();
    }
  }

  public function get_especialistas($turno = FALSE ) {
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select * from usuarios_lista where especialidad > 0 and status = 1';
    if ($turno !== FALSE) {
      $sql .= ' and turno = '. (int)$turno;
    }
    $sql = $sql . ' order by especialidad, id';
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function get_total() {
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select count(*) as total from usuarios';
    $consulta = $this->db->query($sql);
    return $consulta->row()->total;
  }

  public function filtrar($buscar = FALSE, $offset = 0, $limit = 10) {
    $buscar = $this->db->escape_like_str($buscar);

    if ($this->session->userdata('grupo_usuario') == 1) {
      $sql = "select * from usuarios_lista where grupo_usuario > 0";
    } else {
      $sql = "select * from usuarios_lista where grupo_usuario > 1";
    }
    if ($buscar != FALSE || $buscar != '') {
      $sql = $sql . " and (lower(nombre) like '%" . strtolower($buscar) . "%'";
      $sql = $sql . " or lower(apellido) like '%" . strtolower($buscar) . "%'";
      $sql = $sql . " or lower(cedula) like '%" . strtolower($buscar) . "%'";
      $sql = $sql . " or lower(grupo_usuario_nombre) like '%" . strtolower($buscar) . "%'";
      $sql = $sql . " or lower(especialidad_nombre) like '%" . strtolower($buscar) . "%')";
    }
    $sql = $sql . " order by id desc";
    $sql = $sql . " limit " . (int) $limit . " offset " . (int) $offset;
    $consulta = $this->db->query($sql);
    return $consulta->result();
  }

  public function total_filtradas($buscar = FALSE) {
    $buscar = $this->db->escape_like_str($buscar);

    if ($this->session->userdata('grupo_usuario') == 1) {
      $sql = "select count(*) as total from usuarios_lista where grupo_usuario > 0";
    } else {
      $sql = "select count(*) as total from usuarios_lista where grupo_usuario > 1";
    }
    if ($buscar !== FALSE) {
      $sql = $sql . " and (lower(nombre) like '%" . strtolower($buscar) . "%'";
      $sql = $sql . " or lower(apellido) like '%" . strtolower($buscar) . "%'";
      $sql = $sql . " or lower(cedula) like '%" . strtolower($buscar) . "%'";
      $sql = $sql . " or lower(grupo_usuario_nombre) like '%" . strtolower($buscar) . "%'";
      $sql = $sql . " or lower(especialidad_nombre) like '%" . strtolower($buscar) . "%')";
    }
    $consulta = $this->db->query($sql);
    return $consulta->row()->total;
  }

  public function restaurar_clave($id) {
    //buscamos la cedula
    $sql = 'select * from usuarios where id=' . (int) $id;
    $consulta = $this->db->query($sql);
    $clave = $this->db->escape(sha1(md5($consulta->row()->cedula)));

    $sql = 'update usuarios set clave = ' . $clave . ' , fh_modificacion = localtimestamp' .
      ' where id = ' . (int) $id;
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

  public function iniciar_session($cedula = FALSE, $clave = FALSE) {
    //En dado caso que no exista id se devolvera la estado completa, caso contrario se devolvera el registro especificado
    $sql = 'select * from usuarios where status = 1 and cedula = ' . $this->db->escape($cedula) . ' and clave = ' . $this->db->escape(sha1(md5($clave)));
    $query = $this->db->query($sql);
    return count($query->row()) > 0 ? $query->row() : FALSE;
  }

  public function editar_clave($p) {
    $id = $this->db->escape($p['id']);
    $new_clave = $this->db->escape(sha1(md5($id['clave'])));

    //Editamos el elemento en la tabla
    $sql = 'update usuarios set ' .
      'clave = ' . $new_clave . ',' .
      ' fh_modificacion = localtimestamp' .
      ' where id = ' . $id;
    $this->db->query($sql);
    return $this->db->affected_rows();
  }

}
