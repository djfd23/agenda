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

  function get($f_ini = FALSE, $f_fin = FALSE) {
    //primero si no recibimos ninguna fecha asignamos la fecha de hoy a f_ini y f_fin
    $f_ini = !strtotime($f_ini) ? date("Y-m-d") : date("Y-m-d", strtotime($f_ini));
    $f_ini = $this->db->escape($f_ini);
    $f_fin = !strtotime($f_fin) ? date("Y-m-d") : date("Y-m-d", strtotime($f_fin));
    $f_fin = $this->db->escape($f_fin);

    $result = new stdClass();

    /* Cifras Generales sin importar el status */

    //Total de citas generadas en el periodo
    $sql = "select count(*) as total from citas_lista3 where fecha >= $f_ini and fecha <= $f_fin";
    $consulta = $this->db->query($sql);
    $result->total_citas_generadas = $consulta->row()->total;

    //Total de Pacientes citados
    $sql = "select count(distinct(paciente)) as total from citas_lista3" .
            " where fecha >= $f_ini and fecha <= $f_fin";
    $consulta = $this->db->query($sql);
    $result->total_pacientes_citados = $consulta->row()->total;

    //Total de citas por Status
    $sql = "select a.id as id,a.nombre as status, count(b.id) as total" .
            " from status_citas a" .
            " left join (select * from citas where fecha >= $f_ini and fecha <= $f_fin)" .
            " as b on a.id = b.status" .
            " group by a.id, a.nombre order by a.nombre";
    $consulta = $this->db->query($sql);
    $result->total_citas_por_status = $consulta->result();

    //Cifras en base a los pacientes atendidos
    //Total Atendidos de citas por Motivo
    $sql = "select a.id as id,a.nombre as motivo, count(b.id) as total" .
            " from motivos_citas a" .
            " left join (select * from citas" .
            " where fecha >= $f_ini and fecha <= $f_fin and (status = 2 or status = 3))" .
            " as b on a.id = b.motivo" .
            " group by a.id, a.nombre order by a.nombre";
    $consulta = $this->db->query($sql);
    $result->total_atendidos_por_motivos = $consulta->result();

    //Total de consultas y pacientes atendidos por especialidad
    $sql = "select a.*, count(b.id) as consultas, count(distinct(paciente,especialista)) as pacientes
         from especialidades a
         join (select c.id, c.paciente, c.especialista, e.especialidad
         from citas c join usuarios e on c.especialista = e.id
         where fecha >= $f_ini and fecha <= $f_fin and (c.status = 2 or c.status = 3) and especialidad < 8)
         as b on a.id = b.especialidad
         group by a.id, a.nombre
        union
        select a.*, count(b.id) as consultas, count(distinct(paciente)) as pacientes
         from especialidades a
         join (select c.id, c.paciente, c.especialista, e.especialidad
         from citas c join usuarios e on c.especialista = e.id
         where fecha >= $f_ini and fecha <= $f_fin and (c.status = 2 or c.status = 3) and especialidad = 8)
         as b on a.id = b.especialidad
         group by a.id, a.nombre
         order by id
        ";


/*    $sql = "select a.*, count(b.id) as consultas, count(distinct(paciente,especialista)) as pacientes" .
            " from especialidades a" .
            " left join (select c.id, c.paciente, c.especialista, e.especialidad" .
            " from citas c join usuarios e on c.especialista = e.id" .
            " where fecha >= $f_ini and fecha <= $f_fin and (c.status = 2 or c.status = 3) and especialidad < 8)" .
            " as b on a.id = b.especialidad" .
            " group by a.id, a.nombre";
    $sql .= " union select a.*, count(b.id) as consultas, count(distinct(paciente)) as pacientes" .
            " from especialidades a" .
            " left join (select c.id, c.paciente, c.especialista, e.especialidad" .
            " from citas c join usuarios e on c.especialista = e.id" .
            " where fecha >= $f_ini and fecha <= $f_fin and (c.status = 2 or c.status = 3) and especialidad = 8)" .
            " as b on a.id = b.especialidad" .
            " group by a.id, a.nombre order by id";
 */
    $consulta = $this->db->query($sql);
    $result->total_atendidos_por_especialidad = $consulta->result();

    //Total de pacientes atendidos por especialidad distribuidos por parroquias del Municipio Caroni
//    $sql = "(select a.nombre,count(distinct(b1))as total,count(distinct(b1.paciente)) as total_global" .
    $sql = "(select a.nombre,count(b1)as consultas,count(distinct(b1.paciente)) as pacientes" .
            " from parroquias a" .
            " left join(select paciente,especialidad,p.estado,p.municipio,p.parroquia from pacientes p join" .
            " (select paciente, especialidad from citas c" .
//            " (select distinct on (paciente,especialidad) paciente, especialidad from citas c" .
            " join usuarios u on c.especialista=u.id" .
            " where fecha >=$f_ini and fecha <=$f_fin and (c.status=2 or c.status=3)" .
//            " group by paciente,especialidad" .
            " order by paciente,especialidad) as b on b.paciente = p.id where estado = 6 and municipio = 1)" .
            " as b1 on a.estado = b1.estado and a.municipio = b1.municipio and a.id =b1.parroquia" .
            " where a.estado = 6 and a.municipio = 1 and b1.especialidad <> 9" .
            " group by a.nombre order by nombre)";
    $consulta = $this->db->query($sql);
    $result->total_atendidos_por_parroquias = $consulta->result();

    //Otros Municipios del estado bolivar
    $sql = "(select cast('Foraneos' as varchar) as nombre,count(b1) as consultas," .
            " count(distinct(b1.paciente)) as pacientes from" .
            " (select paciente,especialidad,p.estado,p.municipio from pacientes p join" .
            " (select paciente, especialidad from citas c" .
//            " (select distinct on (paciente,especialidad) paciente, especialidad from citas c" .
            " join usuarios u on c.especialista=u.id" .
            " where fecha >=$f_ini and fecha <=$f_fin and (c.status=2 or c.status=3)" .
//            " group by paciente,especialidad" .
            " order by paciente,especialidad) as b on b.paciente = p.id where estado = 6 and municipio <> 1 and b.especialidad <> 9) as b1)";
    $consulta = $this->db->query($sql);
    $result->total_atendidos_otros_municipios = $consulta->row();

    //Otros Estados
    $sql = "(select cast('Otros Estados' as varchar)as nombre,count(b1) as consultas," .
            " count(distinct(b1.paciente)) as pacientes from" .
            " (select paciente,especialidad,p.estado from pacientes p join" .
            " (select paciente, especialidad from citas c" .
//            " (select distinct on (paciente,especialidad) paciente, especialidad from citas c" .
            " join usuarios u on c.especialista=u.id" .
            " where fecha >=$f_ini and fecha <=$f_fin and (c.status=2 or c.status=3)" .
//            " group by paciente,especialidad" .
            " order by paciente,especialidad) as b on b.paciente = p.id where estado <> 6  and b.especialidad <> 9) as b1)";
    $consulta = $this->db->query($sql);
    $result->total_atendidos_otros_estados = $consulta->row();
    
    return $result;
  }

}
