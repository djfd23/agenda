<?php

/**
 * Description of municipios
 *
 * @author desarrollo
 */
class Pacientes extends CI_Controller {

  function __construct() {
    parent::__construct();
    $this->load->helper('url');
    $this->load->model('pacientes_model');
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

  public function inicio() {
    if ($this->session->userdata('grupo_usuario') == 3 || is_numeric($this->session->userdata('especialidad'))) {
      redirect(base_url().'citas');
      exit();
    }
    if($this->session->userdata('grupo_usuario') == 2){
      redirect(base_url().'pacientes');
      exit();
    }
    if($this->session->userdata('grupo_usuario') == 4){
      redirect(base_url().'pacientes');
      exit();
    }
    $this->index();
  }

  public function index() {
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'pacientes';
    $this->load->library('pagination');

    $data["limites"] = $this->general_model->get('app_limites');
    $data["sexos"] = $this->general_model->get('sexos');
    $data["referentes"] = $this->general_model->get('referentes');
    $data["estados"] = $this->general_model->get1('estados');
    $data["status_pacientes"] = $this->general_model->get1('status_pacientes');
    $data["lista"] = $this->pacientes_model->filtrar(FALSE, 0, 10);

    $total = $this->pacientes_model->total_filtradas('');
    $config['base_url'] = base_url() . 'pacientes/filtrar/';
    $config['total_rows'] = $total;
    $config['per_page'] = 10;
    $this->pagination->initialize($config);
    $data["enlaces"] = $this->pagination->create_links();

    $paciente = new stdClass();
    $paciente->id = '';
    $paciente->historia = '';
    $paciente->f_ingreso = date('d-m-Y');
    $paciente->nombre = '';
    $paciente->apellido = '';
    $paciente->sexo = '';
    $paciente->f_nacimiento = '';
    $paciente->l_nacimiento = '';
    $paciente->telefonos = '';
    $paciente->direccion = '';
    $paciente->estado = '';
    $paciente->municipio = '';
    $paciente->parroquia = '';
    $paciente->observaciones = '';
    $paciente->referido = '';
    $paciente->status = '';
    $paciente->f_status = date('d-m-Y');

    $data["paciente"] = $paciente;
    $data['modal_identificacion'] = $this->load->view('pacientes/modal_identificacion', $data, TRUE);

    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    $this->load->view('pacientes_view', $data);
    $this->load->view('templates/pie');
  }

  public function historia() {
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'pacientes';
    $data["sexos"] = $this->general_model->get('sexos');
    $data["referentes"] = $this->general_model->get('referentes');
    $data["estados"] = $this->general_model->get('estados');
    $data["status_pacientes"] = $this->general_model->get('status_pacientes');
    $paciente = new stdClass();
    $paciente->id = '';
    $paciente->nombre = '';
    $paciente->apellido = '';
    $paciente->sexo = '';
    $paciente->f_nacimiento = '';
    $paciente->l_nacimiento = '';
    $paciente->telefonos = array('');
    $paciente->direccion = '';
    $paciente->estado = '';
    $paciente->municipio = '';
    $paciente->parroquia = '';
    $paciente->observaciones = '';
    $paciente->referido = '';
    $paciente->status = '';
    $paciente->f_status = '';
    $data['paciente'] = $paciente;
    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    $this->load->view('pacientes/form_historia', $data);
    $this->load->view('templates/pie');
  }

  public function nuevo1() {
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'pacientes';
    $data["sexos"] = $this->general_model->get('sexos');
    $data["status_pacientes"] = $this->general_model->get('status_pacientes');
    $data["referentes"] = $this->general_model->get('referentes');
    $data["estados"] = $this->general_model->get1('estados');
    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    $this->load->view('pacientes/nuevo_historia', $data);
    $this->load->view('templates/pie');
  }

  public function ver($id = FALSE) {
    if ($id === FALSE or !is_numeric($id)) {
      show_404();
      return;
    }
    
    $this->load->model('municipios_model');
    $this->load->model('parroquias_model');
    $this->load->model('citas_model');
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'pacientes';

    $data["sexos"] = $this->general_model->get('sexos');
    $data["referentes"] = $this->general_model->get('referentes');
    $data["estados"] = $this->general_model->get('estados');
    $data["motivos"] = $this->general_model->get('motivos_citas');
    $data["status"] = $this->general_model->get('status_citas');
    $data["status_pacientes"] = $this->general_model->get('status_pacientes');
    $data["status_especialidades"] = $this->general_model->get('status_especialidades');
    $data["diagnosticos"] = $this->general_model->get('diagnosticos');
    $data["especialidades"] = $this->general_model->get('especialidades');
    

		$data["especialistas"] = $this->usuarios_model->get_especialistas();

    $data['paciente'] = $this->pacientes_model->get_info($id);
		$data['especialidades_paciente'] = $this->pacientes_model->get_especialidades($id);
		$data['diagnosticos_paciente'] = $this->pacientes_model->get_diagnosticos($id);
    //quitamos las llaves de los telefonos para poder trabajar mas facil
    $data['paciente']->telefonos = str_replace(array('{', '}'), array('', ''), $data['paciente']->telefonos);
    $data['municipios'] = $this->municipios_model->get($data['paciente']->estado);
    $data['parroquias'] = $this->parroquias_model->get($data['paciente']->estado, $data['paciente']->municipio);
    
		$data['citas'] = $this->citas_model->citas_pacientes($id, date('d-m-Y'), 0); //ver las citas de hoy

    $data['tabla_citas'] = $this->load->view('citas/tabla_citas', $data, TRUE);
    $data['identificacion'] = $this->load->view('pacientes/identificacion', $data, TRUE);
    $data['diagnostico'] = $this->load->view('pacientes/diagnostico', $data, TRUE);

    $data['modal_diagnosticos'] = $this->load->view('pacientes/modal_diagnosticos', $data, TRUE);
    $data['modal_especialidades'] = $this->load->view('pacientes/modal_especialidades', $data, TRUE);
    $data['modal_nueva_cita'] = $this->load->view('citas/modal_nueva', $data, TRUE);
    $data['modal_editar_cita'] = $this->load->view('citas/modal_editar', $data, TRUE);
    $data['modal_identificacion'] = $this->load->view('pacientes/modal_identificacion', $data, TRUE);
    
    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    $this->load->view('pacientes/ver_1', $data);
    $this->load->view('templates/pie');
  }

  public function ver_diagnostico_paciente() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if (!$this->form_validation->run()) {
      return false;
    } else {
      $id = $this->input->post('id');
      $data['especialidades_paciente'] = $this->pacientes_model->get_especialidades($id);
      $data['diagnosticos_paciente'] = $this->pacientes_model->get_diagnosticos($id);
      $this->load->view('pacientes/diagnostico', $data);
    }
  }

  public function ver_info_paciente() {
    $this->form_validation->set_rules('id', 'id', 'trim|integer');
    if (!$this->form_validation->run()) {
      return false;
    } else {
      $id = is_numeric($this->input->post('id')) ? $this->input->post('id') : FALSE;
      $data["sexos"] = $this->general_model->get('sexos');
      $data["referentes"] = $this->general_model->get('referentes');
      $data["estados"] = $this->general_model->get('estados');
      $data["status_pacientes"] = $this->general_model->get('status_pacientes');

      $data['paciente'] = $this->pacientes_model->get_info($id);
      $this->load->view('pacientes/identificacion', $data);
    }
  }

  public function get() {
    $this->form_validation->set_rules('id', 'id', 'trim|integer');
    if ($this->form_validation->run()) {
      $id = is_numeric($this->input->post('id')) == TRUE ? $this->input->post('id') : FALSE;
      echo json_encode($this->pacientes_model->get($id));
    } else {
      return false;
    }
  }

  public function filtrar($i = 0) {
    $this->form_validation->set_rules('buscar', 'buscar', 'trim|max_length[100]');
    $this->form_validation->set_rules('limit', 'limit', 'trim|integer');
//		$this->form_validation->set_rules('offset', 'offset', 'trim|integer');
    if ($this->form_validation->run()) {
      $limit = $this->input->post('limit');
//			$offset = is_numeric($this->input->post($offset)) ? $this->input->post($offset) : 0;
      $buscar = $this->input->post('buscar') !== FALSE && $this->input->post('buscar') !== '' ? $this->input->post('buscar') : FALSE;
      $total = $this->pacientes_model->total_filtradas($buscar);
//			echo json_encode($this->pacientes_model->filtrar($estado,$buscar,$limit,$offset));

      $this->load->library('pagination');
      $config['base_url'] = base_url() . 'pacientes/filtrar/';
      $config['total_rows'] = $total;
      $config['per_page'] = $limit;
      $this->pagination->initialize($config);

      $json = array("total" => $total,
//					"datos"=>$this->pacientes_model->filtrar($estado,$buscar,$offset,$limit),
        "datos" => $this->pacientes_model->filtrar($buscar, $i, $limit),
        "paginacion" => $this->pagination->create_links());
      echo json_encode($json);
    } else {
      return false;
    }
  }

  public function eliminar() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      echo $this->pacientes_model->eliminar($this->input->post('id'));
    }
  }

  public function guardar() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('f_ingreso', 'f_ingreso', 'trim|max_length[12]');
    $this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
    $this->form_validation->set_rules('apellido', 'Apellido', 'trim|required|max_length[100]');
    $this->form_validation->set_rules('sexo', 'sexo', 'trim|required|integer');
    $this->form_validation->set_rules('f_nacimiento', 'Fecha de Nacimiento', 'trim|required');
    $this->form_validation->set_rules('l_nacimiento', 'Lugar de Nacimiento', 'trim|required|max_length[255]');
    $this->form_validation->set_rules('direccion', 'direccion', 'trim|required|max_length[255]');
    $this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
    $this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
    $this->form_validation->set_rules('parroquia', 'parroquia', 'trim|required|integer');
    $this->form_validation->set_rules('observaciones', 'observaciones', 'trim');
    $this->form_validation->set_rules('referido', 'referido', 'trim|integer');
    $this->form_validation->set_rules('status', 'status', 'trim|integer');
    if ($this->form_validation->run()) {
      $paciente = $this->input->post();
      echo $this->pacientes_model->guardar($paciente);
    } else {
      echo -1;
    }
  }

  public function agregar_especialidad() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'id', 'trim|integer');
    $this->form_validation->set_rules('especialidad', 'especialidad', 'trim|required|integer');
    $this->form_validation->set_rules('status', 'status', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      $especialidad = $this->input->post('especialidad');
      $status = $this->input->post('status');
      echo $this->pacientes_model->agregar_especialidad($id, $especialidad, $status);
    } else {
      echo '-1';
    }
  }

  public function eliminar_especialidad() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    $this->form_validation->set_rules('especialidad', 'especialidad', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      $especialidad = $this->input->post('especialidad');
      echo $this->pacientes_model->eliminar_especialidad($id, $especialidad);
    } else {
      echo '-1';
    }
  }

  public function get_especialidades_paciente() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      echo json_encode($this->pacientes_model->get_especialidades($id));
    } else {
      return false;
    }
  }

  public function agregar_diagnostico() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'id', 'trim|integer');
    $this->form_validation->set_rules('diagnostico', 'diagnostico', 'trim|required|integer');
    $this->form_validation->set_rules('diagnostico_nombre', 'diagnostico_nombre', 'trim|max_length[100]');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      $diagnostico = $this->input->post('diagnostico');
      $diagnostico_nombre = $this->input->post('diagnostico_nombre');
      echo $this->pacientes_model->agregar_diagnostico($id, $diagnostico, $diagnostico_nombre);
    } else {
      echo '-1';
    }
  }

  public function eliminar_diagnostico() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    $this->form_validation->set_rules('diagnostico', 'diagnostico', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      $diagnostico = $this->input->post('diagnostico');
      echo $this->pacientes_model->eliminar_diagnostico($id, $diagnostico);
    } else {
      echo '-1';
    }
  }

  public function get_diagnosticos_paciente() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      echo json_encode($this->pacientes_model->get_diagnosticos($id));
    } else {
      return false;
    }
  }

}
