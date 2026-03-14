<?php

/**
 * Description of municipios
 *
 * @author desarrollo
 */
class Citas extends CI_Controller {

  function __construct() {
    parent::__construct();
    $this->load->helper('url');
    $this->load->model('pacientes_model');
    $this->load->model('citas_model');
    $this->load->model('usuarios_model');
    $this->load->model('general_model');
    $this->load->library('form_validation');
    if ($this->session->userdata('logged') != TRUE) {
      if (!$this->input->is_ajax_request()) {
        redirect(base_url() . 'login');
      } else {
        return -3;
      }
      exit;
    }
  }

  public function index() {
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'mis_citas';
    $data["motivos"] = $this->general_model->get('motivos_citas');
    $data["especialistas"] = $this->usuarios_model->get_especialistas();
    $data['v_pacientes'] = 2;
    $data['modal_cita'] = $this->load->view('citas/modal_cita', $data, TRUE);
    if($this->session->userdata('especialidad') != 8)
      $data["citas"] = $this->citas_model->citas_especialistas($this->session->userdata('id'), date('d-m-Y'));
    else
      $data["citas"] = $this->citas_model->citas_especialidad(8, date('d-m-Y'));      
    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    $this->load->view('citas/mis_citas', $data);
    $this->load->view('templates/pie');
  }

  public function especialistas() {
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'especialistas';
    $data["especialistas_dia"] = $this->usuarios_model->get_especialistas(1);
    $data["especialistas_tarde"] = $this->usuarios_model->get_especialistas(2);
    $data["especialistas_completo"] = $this->usuarios_model->get_especialistas(3);
    $data["especialistas"] = $this->usuarios_model->get_especialistas();
    $data["motivos"] = $this->general_model->get1('motivos_citas');
    $data["status"] = $this->general_model->get1('status_citas');
    $data['v_pacientes'] = 0;
    $data['modal_cita'] = $this->load->view('citas/modal_cita', $data, TRUE);
    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    $this->load->view('citas/especialistas', $data);
    $this->load->view('templates/pie');
  }

  public function get() {
    $this->form_validation->set_rules('id', 'id', 'trim|integer');
    if ($this->form_validation->run()) {
      $id = is_numeric($this->input->post('id')) == TRUE ? $this->input->post('id') : FALSE;
      echo json_encode($this->citas_model->get_info($id));
    } else
      return false;
  }

  public function citas_especialistas() {
    $this->form_validation->set_rules('especialista', 'especialista', 'trim|required|integer');
    $this->form_validation->set_rules('fecha', 'fecha', 'trim|required|max_length[12]');
    if ($this->form_validation->run()) {
      $especialista = $this->input->post('especialista');
      $fecha = $this->input->post('fecha');
      $especialista = $this->usuarios_model->get($especialista);
      if ($especialista->especialidad != 8)
        echo json_encode($this->citas_model->citas_especialistas($especialista->id, $fecha));
      else
        echo json_encode($this->citas_model->citas_especialidad(8, $fecha));        
    } else
      return false;
  }

  public function citas_pacientes() {
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('fecha', 'fecha', 'trim|max_length[12]');
    $this->form_validation->set_rules('condicion', 'condicion', 'trim|integer');
    if ($this->form_validation->run()) {
      $paciente = $this->input->post('paciente');
      $fecha = $this->input->post('fecha');
      $condicion = $this->input->post('condicion');
      echo json_encode($this->citas_model->citas_pacientes($paciente, $fecha, $condicion));
    } else
      return false;
  }

  public function eliminar() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      echo $this->citas_model->eliminar($id);
    }
  }

  public function guardar() {
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('id', 'id', 'trim|integer');
    $this->form_validation->set_rules('fecha', 'fecha', 'trim|max_length[12]');
    $this->form_validation->set_rules('especialista', 'especialista', 'trim|integer');
    $this->form_validation->set_rules('motivo', 'motivo', 'trim|required|integer');
    $this->form_validation->set_rules('status', 'status', 'trim|integer');
    $this->form_validation->set_rules('turno', 'turno', 'trim|integer');
    $this->form_validation->set_rules('observaciones', 'observaciones', 'trim|max_length[255]');
    if ($this->form_validation->run()) {
      echo $this->citas_model->guardar((object) $this->input->post());
    } else
      echo '-1';
  }

  public function asignar_turno() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'id', 'trim|integer|required');
    if ($this->form_validation->run()) {
      echo $this->citas_model->asignar_turno($this->input->post('id'));
    } else
      echo '-1';
  }

  public function finalizar_consulta() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'Id', 'trim|required|integer');
    $this->form_validation->set_rules('evolucion', 'evolucion', 'trim|required');
    if ($this->form_validation->run()) {
      echo $this->citas_model->finalizar_consulta((Object) $this->input->post());
    } else
      echo '-1';
  }

  public function atender($id) {
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'atender';
    $data["motivos"] = $this->general_model->get_motivos($data["usuario"]->especialidad);
    if($this->session->userdata('especialidad') == 8)
      $data["especialistas"] = $this->usuarios_model->get_especialistas(3);

    $this->citas_model->atender_cita($id);
    $data["info_cita"] = $this->citas_model->get_info($id);
    $data["lista_citas"] = $this->citas_model->get_evolucion($id);

    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    $this->load->view('consulta/consulta', $data);
    $this->load->view('templates/pie');
  }

  public function atencion_cita() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'Id', 'trim|required|integer');
    $this->form_validation->set_rules('status', 'status', 'trim|required|integer');
    $this->form_validation->set_rules('motivo', 'motivo', 'trim|required|integer');
    $this->form_validation->set_rules('especialista', 'especialista', 'trim|integer');
    $this->form_validation->set_rules('evolucion', 'evolucion', 'trim');
    $this->form_validation->set_rules('observaciones', 'observaciones', 'trim');
    if ($this->form_validation->run()) {
      echo $this->citas_model->atencion_cita((Object) $this->input->post());
    } else
      echo '-1';
  }

  public function cal_esp($especialista) {
    $lista = $this->citas_model->calendario_especialistas($especialista,  $this->input->get('from'),$this->input->get('to'));
    $out = array();
    foreach ($lista as $row) {
      $out[] = array(
        'id' => $row->id,
        'title' => $row->paciente_nombre.' ('.$row->historia.') '.$row->motivo_nombre. '. -'.$row->diagnostico,
        'url' => base_url().'pacientes/ver/'.$row->paciente,
        'class' => $row->motivo == 2 ? 'event-info' : 'event-warning',
        'start' => strtotime($row->fecha) . '000',
        'end' => strtotime($row->fecha) . '000'
      );
    }
    echo json_encode(array('success' => 1, 'result' => $out));
//$this->load->view('pagina/events_json', $data);
  }

  public function calendario() {
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'calendario';
    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    // aqui va vista de eventos
    $this->load->view('citas/calendario');
  }

  public function calendario2() {
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'calendario';
    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    // aqui va vista de eventos
    $data["especialistas_dia"] = $this->usuarios_model->get_especialistas(1);
    $data["especialistas_tarde"] = $this->usuarios_model->get_especialistas(2);
    $data["especialistas_completo"] = $this->usuarios_model->get_especialistas(3);
    $this->load->view('citas/calendario_esp',$data);
  }
  
}
