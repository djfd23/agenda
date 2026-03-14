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
    $this->load->model('municipios_model');
    $this->load->model('parroquias_model');
    $this->load->model('citas_model');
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
      redirect(base_url() . 'citas');
      exit();
    }
    if ($this->session->userdata('grupo_usuario') == 2) {
      redirect(base_url() . 'pacientes');
      exit();
    }
    if ($this->session->userdata('grupo_usuario') == 4) {
      redirect(base_url() . 'pacientes');
      exit();
    }
    $this->index();
  }

  public function index($referido=-1) {
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'pacientes';
    $this->load->library('pagination');

    $data["referido"] = $referido;
    $data["limites"] = $this->general_model->get('app_limites');
    $data["sexos"] = $this->general_model->get('sexos');
    $data["referentes"] = $this->general_model->get('referentes');
    $data["estados"] = $this->general_model->get1('estados');
    $data["municipios"] = array();
    $data["parroquias"] = array();
    $data["status_pacientes"] = $this->general_model->get1('status_pacientes');

    $total = $this->pacientes_model->total_filtradas('',$referido);
    $config['base_url'] = base_url() . 'pacientes/filtrar/'.$referido;
    $config['total_rows'] = $total;
    $config['per_page'] = 10;
    $this->pagination->initialize($config);
    $data["enlaces"] = $this->pagination->create_links();

    $data["lista"] = $this->pacientes_model->filtrar(FALSE, 0, 10,$referido);

    $paciente = new stdClass();
    $paciente->id = '';
    $paciente->historia = '';
    $paciente->f_ingreso = '';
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

  public function ver($id = FALSE) {
    if ($id === FALSE or !is_numeric($id)) {
      show_404();
      return;
    }

    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'pacientes';

    $data["sexos"] = $this->general_model->get('sexos');
    $data["referentes"] = $this->general_model->get('referentes');
    $data["estados"] = $this->general_model->get('estados');
    $data["motivos"] = $this->general_model->get('motivos_citas');
    $data["status"] = $this->general_model->get('status_citas');
    $data['paciente'] = $this->pacientes_model->get_info($id);
    $data['paciente']->telefonos = str_replace(array('{', '}'), array('', ''), $data['paciente']->telefonos);
    $data['municipios'] = $this->municipios_model->get($data['paciente']->estado);
    $data['parroquias'] = $this->parroquias_model->get($data['paciente']->estado, $data['paciente']->municipio);

    //Solo cargamos esto si el paciente tiene historia y el usuario no es recepcion
    $data["parentescos"] = $this->general_model->get('parentescos');
    $data["status_pacientes"] = $this->general_model->get('status_pacientes');
    $data["status_especialidades"] = $this->general_model->get('status_especialidades');
    $data["diagnosticos"] = $this->general_model->get1('diagnosticos');
    $data["especialidades"] = $this->general_model->get('especialidades');
    $data["especialistas"] = $this->usuarios_model->get_especialistas();
    $data['especialidades_paciente'] = $this->pacientes_model->get_especialidades($id);
    $data['diagnosticos_paciente'] = $this->pacientes_model->get_diagnosticos($id);
    $data['representantes'] = $this->pacientes_model->get_representantes($id);
    $data['hermanos'] = $this->pacientes_model->get_hermanos($id);
    $data['diagnosticos_tab'] = $this->load->view('pacientes/diagnostico', $data, TRUE);
    $data['especialidades_tab'] = $this->load->view('pacientes/especialidades', $data, TRUE);
    $data['representantes_tab'] = $this->load->view('pacientes/representantes', $data, TRUE);
    $data['antecedentes'] = $this->pacientes_model->get_antecedentes($id);
    $data['antecedentes_tab'] = $this->load->view('pacientes/antecedentes', $data, TRUE);
    $data["historial_evolucion"] = $this->citas_model->get_historial_evolucion($id);
    $data['historial_tab'] = $this->load->view('pacientes/historial_evolucion', $data, TRUE);
    $data['modal_representante'] = $this->load->view('pacientes/modal_representante', $data, TRUE);
    $data['modal_hermanos'] = $this->load->view('pacientes/modal_hermanos', $data, TRUE);


    $data['citas'] = $this->citas_model->citas_pacientes($id, date('d-m-Y'), 0); //ver las citas de hoy
    $data['tabla_citas'] = $this->load->view('citas/tabla_citas', $data, TRUE);
    $data['identificacion'] = $this->load->view('pacientes/identificacion', $data, TRUE);
    $data['v_pacientes'] = 1;
    $data['modal_cita'] = $this->load->view('citas/modal_cita', $data, TRUE);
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

  public function get_paciente() {
    $this->form_validation->set_rules('id', 'id', 'trim|integer');
    if ($this->form_validation->run()) {
      $id = is_numeric($this->input->post('id')) == TRUE ? $this->input->post('id') : FALSE;
      echo json_encode($this->pacientes_model->get($id));
    } else {
      return false;
    }
  }

  public function filtrar($referido = -1,$i=0) {
    $this->form_validation->set_rules('buscar', 'buscar', 'trim|max_length[100]');
    $this->form_validation->set_rules('limit', 'limit', 'trim|integer');
//		$this->form_validation->set_rules('offset', 'offset', 'trim|integer');
    if ($this->form_validation->run()) {
      $limit = $this->input->post('limit');
//			$offset = is_numeric($this->input->post($offset)) ? $this->input->post($offset) : 0;
      $buscar = $this->input->post('buscar') !== FALSE && $this->input->post('buscar') !== '' ? $this->input->post('buscar') : FALSE;
      $total = $this->pacientes_model->total_filtradas($buscar,$referido);
//			echo json_encode($this->pacientes_model->filtrar($estado,$buscar,$limit,$offset));

      $this->load->library('pagination');
      $config['base_url'] = base_url() . 'pacientes/filtrar/'.$referido;
      $config['total_rows'] = $total;
      $config['per_page'] = $limit;
      $config['cur_page'] = $i;
      $config['uri_segment'] = $i;
      $this->pagination->initialize($config);

      $json = array("total" => $total,
//					"datos"=>$this->pacientes_model->filtrar($estado,$buscar,$offset,$limit),
        "datos" => $this->pacientes_model->filtrar($buscar, $i, $limit,$referido),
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
    if ($this->session->userdata('grupo_usuario') == 4 || is_numeric($this->input->post('id') && !is_numeric($this->pacientes_model->get($this->input->post('id'))->historia))) {
      $this->form_validation->set_rules('direccion', 'direccion', 'trim|required|max_length[200]');
      $this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
      $this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
      $this->form_validation->set_rules('parroquia', 'parroquia', 'trim|required|integer');
    } else {
      $this->form_validation->set_rules('f_ingreso', 'f_ingreso', 'trim|max_length[12]');
      $this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
      $this->form_validation->set_rules('apellido', 'Apellido', 'trim|required|max_length[100]');
      $this->form_validation->set_rules('sexo', 'sexo', 'trim|required|integer');
      $this->form_validation->set_rules('f_nacimiento', 'Fecha de Nacimiento', 'trim|required');
      $this->form_validation->set_rules('l_nacimiento', 'Lugar de Nacimiento', 'trim|max_length[100]');
      $this->form_validation->set_rules('direccion', 'direccion', 'trim|required|max_length[200]');
      $this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
      $this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
      $this->form_validation->set_rules('parroquia', 'parroquia', 'trim|required|integer');
      $this->form_validation->set_rules('observaciones', 'observaciones', 'trim');
      $this->form_validation->set_rules('referido', 'referido', 'trim|integer');
      $this->form_validation->set_rules('status', 'status', 'trim|integer');
    }
    if ($this->form_validation->run()) {
      $paciente = $this->input->post();
      echo $this->pacientes_model->guardar($paciente);
    } else {
      echo -1;
    }
  }

  public function agregar_especialidad() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('especialidad', 'especialidad', 'trim|required|integer');
    $this->form_validation->set_rules('status', 'status', 'trim|required|integer');
    $this->form_validation->set_rules('f_status', 'f_status', 'trim|required|max_length[10]');
    if ($this->form_validation->run()) {
      $id = $this->input->post('paciente');
      $especialidad = $this->input->post('especialidad');
      $status = $this->input->post('status');
      $f_status = $this->input->post('f_status');
      echo $this->pacientes_model->agregar_especialidad($id, $especialidad, $status, $f_status);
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
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('diagnostico', 'diagnostico', 'trim|required|integer');
    $this->form_validation->set_rules('nombre', 'nombre', 'trim|max_length[40]');
    if ($this->form_validation->run()) {
      $paciente = $this->input->post('paciente');
      $diagnostico = $this->input->post('diagnostico');
      $nombre = $this->input->post('nombre');
      echo $this->pacientes_model->agregar_diagnostico($paciente, $diagnostico, $nombre);
    } else {
      echo '-1';
    }
  }

  public function eliminar_diagnostico() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('diagnostico', 'diagnostico', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('paciente');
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

  public function asignar_historia($id) {
    if (!is_numeric($id))
      return show_404();
    $this->pacientes_model->asignar_historia($id);
    redirect(base_url() . 'pacientes/ver/' . $id);
  }

  public function agregar_representante() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('representante', 'representante', 'trim|integer');
    $this->form_validation->set_rules('representante1', 'representante', 'trim|integer'); //para indicar si ya el representante esta registrado
    $this->form_validation->set_rules('cedula', 'cedula', 'trim|max_length[15]');
    $this->form_validation->set_rules('nombre', 'nombre', 'trim|required|max_length[40]');
    $this->form_validation->set_rules('apellido', 'apellido', 'trim|required|max_length[40]');
    $this->form_validation->set_rules('sexo', 'sexo', 'trim|required|integer');
    $this->form_validation->set_rules('f_nacimiento', 'f_nacimiento', 'trim|max_length[10]');
    $this->form_validation->set_rules('l_nacimiento', 'l_nacimiento', 'trim|max_length[100]');
    $this->form_validation->set_rules('direccion', 'direccion', 'trim|max_length[200]');
    $this->form_validation->set_rules('grado_instruccion', 'grado de instruccion', 'trim|max_length[40]');
    $this->form_validation->set_rules('ocupacion', 'ocupacion', 'trim|max_length[40]');
    $this->form_validation->set_rules('parentesco', 'parentesco', 'trim|required|integer');
    if ($this->form_validation->run()) {
      echo $this->pacientes_model->agregar_representante($this->input->post());
    } else {
      echo '-1';
    }
  }

  public function get_representantes_paciente() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      echo json_encode($this->pacientes_model->get_representantes($id));
    } else {
      return false;
    }
  }

  public function eliminar_representante() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('representante', 'representante', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('paciente');
      $representante = $this->input->post('representante');
      echo $this->pacientes_model->eliminar_representante($id, $representante);
    } else {
      echo '-1';
    }
  }

  public function get_datos_representante() {
    $this->form_validation->set_rules('cedula', 'cedula', 'trim|required|max_length[15]');
    if ($this->form_validation->run()) {
      $cedula = $this->input->post('cedula');
      echo json_encode($this->pacientes_model->get_datos_representante($cedula));
    } else {
      return false;
    }
  }

  public function get_representante() {
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('representante', 'representante', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $paciente = $this->input->post('paciente');
      $representante = $this->input->post('representante');
      echo json_encode($this->pacientes_model->get_representante($paciente, $representante));
    } else {
      return false;
    }
  }

  public function guardar_antecedentes() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('s_gestacion', 's_gestacion', 'trim|integer');
    if ($this->form_validation->run()) {
      echo $this->pacientes_model->guardar_antecedentes((object) $this->input->post());
    } else {
      echo '-1';
    }
  }

  public function guardar_hermano() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'id', 'trim|integer');
    $this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
    $this->form_validation->set_rules('edad', 'edad', 'trim|integer');
    $this->form_validation->set_rules('sexo', 'sexo', 'trim|integer');
    $this->form_validation->set_rules('sano', 'sano', 'trim|max_length[40]');
    $this->form_validation->set_rules('patologia', 'patologia', 'trim|max_length[100]');
    if ($this->form_validation->run()) {
      echo $this->pacientes_model->guardar_hermano($this->input->post());
    } else {
      echo '-1';
    }
  }

  public function get_hermanos() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      echo json_encode($this->pacientes_model->get_hermanos($id));
    } else {
      return false;
    }
  }

  public function eliminar_hermano() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      echo $this->pacientes_model->eliminar_hermano($id);
    } else {
      echo '-1';
    }
  }

  public function get_hermano() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      echo json_encode($this->pacientes_model->get_hermano($id));
    } else {
      return false;
    }
  }

}
