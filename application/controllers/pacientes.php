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
//		if($this->session->userdata('logged') != TRUE){
//			if(!$this->input->is_ajax_request())
//				redirect(base_url().'login');
//			else
//				return -3;
//			exit;
//		}
	}

	public function index() {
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

		$data['modal_identificacion'] = $this->load->view('pacientes/modal_identificacion', $data, TRUE);

		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu', $data);
		$this->load->view('pacientes_view', $data);
		$this->load->view('templates/pie');
	}

	public function prueba() {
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

		$data['modal_identificacion'] = $this->load->view('pacientes/modal_identificacion', $data, TRUE);

//		$this->load->view('templates/cabecera');
		$this->load->view('pacientes/prueba_inicio',$data);
//		$this->load->view('templates/pie');
	}

	public function nuevo() {
		$data["menu"] = 'pacientes';
		$data["sexos"] = $this->general_model->get('sexos');
		$data["referentes"] = $this->general_model->get('referentes');
		$data["estados"] = $this->general_model->get1('estados');
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu', $data);
		$this->load->view('pacientes/form_identificacion', $data);
		$this->load->view('templates/pie');
	}

	public function nuevo1() {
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
		$data["menu"] = 'pacientes';
		$data["sexos"] = $this->general_model->get('sexos');
		$data["referentes"] = $this->general_model->get('referentes');
		$data["estados"] = $this->general_model->get1('estados');
		$this->load->model('citas_model');
		$data['especialidades_paciente'] = $this->pacientes_model->get_especialidades($id);
		$data['diagnosticos_paciente'] = $this->pacientes_model->get_diagnosticos($id);

		$data["motivos"] = $this->general_model->get1('motivos_citas');
		$data["status"] = $this->general_model->get1('status_citas');
		$data["status_pacientes"] = $this->general_model->get1('status_pacientes');
		$data["status_especialidades"] = $this->general_model->get1('status_especialidades');
		$data["diagnosticos"] = $this->general_model->get1('diagnosticos');
		$data["especialidades"] = $this->general_model->get1('especialidades');
		$data["especialistas"] = $this->usuarios_model->get_especialistas();

		$data['paciente'] = $this->pacientes_model->get_info($id);
		$data['citas'] = $this->citas_model->citas_pacientes($id, date('d-m-Y'), 0); //ver las citas de hoy

		$data['identificacion'] = $this->load->view('pacientes/identificacion', $data, TRUE);
		$data['modal_diagnosticos'] = $this->load->view('pacientes/modal_diagnosticos', $data, TRUE);
		$data['modal_especialidades'] = $this->load->view('pacientes/modal_especialidades', $data, TRUE);
		$data['diagnostico'] = $this->load->view('pacientes/diagnostico', $data, TRUE);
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
		}
		else
			return false;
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
		}
		else
			return false;
	}

	public function eliminar() {
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		if ($this->form_validation->run()) {
			$id = $this->input->post('id');
			echo $this->pacientes_model->eliminar($id);
		}
	}

	public function agregar() {
		$this->load->library('form_validation');
		$this->form_validation->set_rules('historia', 'historia', 'trim|integer');
		$this->form_validation->set_rules('f_ingreso', 'f_ingreso', 'trim|max_length[12]');
		$this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('apellido', 'Apellido', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('sexo', 'sexo', 'trim|required|integer');
		$this->form_validation->set_rules('f_nacimiento', 'Fecha de Nacimiento', 'trim|required');
		$this->form_validation->set_rules('l_nacimiento', 'Lugar de Nacimiento', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('telefono1', 'telefono1', 'trim|required|max_length[15]');
		$this->form_validation->set_rules('direccion', 'direccion', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		$this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
		$this->form_validation->set_rules('parroquia', 'parroquia', 'trim|required|integer');
		$this->form_validation->set_rules('observaciones', 'observaciones', 'trim');
		$this->form_validation->set_rules('referido', 'referido', 'trim|integer');
		$this->form_validation->set_rules('status', 'status', 'trim|required|integer');
		if ($this->form_validation->run()) {
			$historia = $this->input->post('historia');
			$f_ingreso = $this->input->post('f_ingreso');
			$nombre = $this->input->post('nombre');
			$apellido = $this->input->post('apellido');
			$sexo = $this->input->post('sexo');
			$f_nacimiento = $this->input->post('f_nacimiento');
			$l_nacimiento = $this->input->post('l_nacimiento');
			$telefono1 = $this->input->post('telefono1');
			$telefono2 = $this->input->post('telefono2');
			$direccion = $this->input->post('direccion');
			$estado = $this->input->post('estado');
			$municipio = $this->input->post('municipio');
			$parroquia = $this->input->post('parroquia');
			$observaciones = $this->input->post('observaciones');
			$referido = $this->input->post('referido');
			$status = $this->input->post('status');
			echo $this->pacientes_model->agregar1($historia, $f_ingreso, $nombre, $apellido, $sexo, $f_nacimiento, $l_nacimiento, $direccion, $estado, $municipio, $parroquia, $telefono1, $telefono2, $observaciones, $referido, $status);
		}
		else
			echo '-1';
	}

	public function editar() {
		$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		$this->form_validation->set_rules('historia', 'historia', 'trim|integer');
		$this->form_validation->set_rules('f_ingreso', 'f_ingreso', 'trim|max_length[12]');
		$this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('apellido', 'Apellido', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('sexo', 'sexo', 'trim|required|integer');
		$this->form_validation->set_rules('f_nacimiento', 'Fecha de Nacimiento', 'trim|required');
		$this->form_validation->set_rules('l_nacimiento', 'Lugar de Nacimiento', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('telefono1', 'telefono1', 'trim|required|max_length[15]');
		$this->form_validation->set_rules('direccion', 'direccion', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		$this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
		$this->form_validation->set_rules('parroquia', 'parroquia', 'trim|required|integer');
		$this->form_validation->set_rules('observaciones', 'observaciones', 'trim');
		$this->form_validation->set_rules('referido', 'referido', 'trim|integer');
		$this->form_validation->set_rules('status', 'status', 'trim|required|integer');
		if ($this->form_validation->run()) {
			$id = $this->input->post('id');
			$historia = $this->input->post('historia');
			$f_ingreso = $this->input->post('f_ingreso');
			$nombre = $this->input->post('nombre');
			$apellido = $this->input->post('apellido');
			$sexo = $this->input->post('sexo');
			$f_nacimiento = $this->input->post('f_nacimiento');
			$l_nacimiento = $this->input->post('l_nacimiento');
			$telefono1 = $this->input->post('telefono1');
			$telefono2 = $this->input->post('telefono2');
			$direccion = $this->input->post('direccion');
			$estado = $this->input->post('estado');
			$municipio = $this->input->post('municipio');
			$parroquia = $this->input->post('parroquia');
			$observaciones = $this->input->post('observaciones');
			$referido = $this->input->post('referido');
			$status = $this->input->post('status');
			echo $this->pacientes_model->editar($id, $historia, $f_ingreso, $f_nacimiento, $status, $nombre, $apellido, $sexo, $f_nacimiento, $l_nacimiento, $direccion, $estado, $municipio, $parroquia, $telefono1, $telefono2, $observaciones, $referido);
		}
		else
			echo '-1';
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
		}
		else
			echo '-1';
	}

	public function eliminar_especialidad() {
		$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		$this->form_validation->set_rules('especialidad', 'especialidad', 'trim|required|integer');
		if ($this->form_validation->run()) {
			$id = $this->input->post('id');
			$especialidad = $this->input->post('especialidad');
			echo $this->pacientes_model->eliminar_especialidad($id, $especialidad);
		}
		else
			echo '-1';
	}

	public function get_especialidades_paciente() {
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		if ($this->form_validation->run()) {
			$id = $this->input->post('id');
			echo json_encode($this->pacientes_model->get_especialidades($id));
		}
		else
			return false;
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
		}
		else
			echo '-1';
	}

	public function eliminar_diagnostico() {
		$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		$this->form_validation->set_rules('diagnostico', 'diagnostico', 'trim|required|integer');
		if ($this->form_validation->run()) {
			$id = $this->input->post('id');
			$diagnostico = $this->input->post('diagnostico');
			echo $this->pacientes_model->eliminar_diagnostico($id, $diagnostico);
		}
		else
			echo '-1';
	}

	public function get_diagnosticos_paciente() {
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		if ($this->form_validation->run()) {
			$id = $this->input->post('id');
			echo json_encode($this->pacientes_model->get_diagnosticos($id));
		}
		else
			return false;
	}

}

?>
