<?php

/**
 * Description of municipios
 *
 * @author desarrollo
 */
class Citas extends CI_Controller{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('pacientes_model');
		$this->load->model('citas_model');
		$this->load->model('usuarios_model');
		$this->load->model('general_model');
		$this->load->library('form_validation');
		if($this->session->userdata('logged') != TRUE){
			if (!$this->input->is_ajax_request()) {
        redirect(base_url() . 'login');
      } else {
        return -3;
      }
      exit;
		}
	}

	public function index()
	{
    $data['usuario'] = (object) $this->session->all_userdata();
		$data["menu"] = 'mis_citas';
		$data["motivos"] = $this->general_model->get1('motivos_citas');
		$data["status"] = $this->general_model->get1('status_citas');
		$data['modal_editar_cita'] = $this->load->view('citas/modal_editar', $data, TRUE);
		$data["citas"] = $this->citas_model->citas_especialistas(2,date('d-m-Y'));
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu',$data);
		$this->load->view('citas/mis_citas',$data);
		$this->load->view('templates/pie');
	}
	
	public function login()
	{
    $data['usuario'] = (object) $this->session->all_userdata();
		$data["menu"] = '';
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu',$data);
		$this->load->view('login_view');
		$this->load->view('templates/pie');
	}
	
	public function especialistas()
	{
    $data['usuario'] = (object) $this->session->all_userdata();
		$data["menu"] = 'especialistas';
		$data["especialistas_dia"] = $this->usuarios_model->get_especialistas(1);
		$data["especialistas_tarde"] = $this->usuarios_model->get_especialistas(2);
		$data["especialistas_completo"] = $this->usuarios_model->get_especialistas(3);
		$data["motivos"] = $this->general_model->get1('motivos_citas');
		$data["status"] = $this->general_model->get1('status_citas');
		$data['modal_editar_cita'] = $this->load->view('citas/modal_editar', $data, TRUE);
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu',$data);
		$this->load->view('citas/especialistas',$data);
		$this->load->view('templates/pie');
	}
	
	public function mis_citas()
	{
    $data['usuario'] = (object) $this->session->all_userdata();
		$data["menu"] = 'especialistas';
		$data["especialistas"] = $this->usuarios_model->get_especialistas();
		$data["motivos"] = $this->general_model->get1('motivos_citas');
		$data["status"] = $this->general_model->get1('status_citas');
		$data['modal_editar_cita'] = $this->load->view('citas/modal_editar', $data, TRUE);
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu',$data);
		$this->load->view('citas/especialistas',$data);
		$this->load->view('templates/pie');
	}
	
	public function nuevo()
	{
    $data['usuario'] = (object) $this->session->all_userdata();
		$data["sexos"] = $this->general_model->get('sexos');
		$data["referentes"] = $this->general_model->get('referentes');
		$data["estados"] = $this->general_model->get('estados');
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu');
		$this->load->view('pacientes/nuevo',$data);
		$this->load->view('templates/pie');
	}

	public function get()
	{
 		$this->form_validation->set_rules('id', 'id', 'trim|integer');
		if($this->form_validation->run())
		{
			$id = is_numeric($this->input->post('id'))== TRUE ? $this->input->post('id'): FALSE;
			echo json_encode($this->citas_model->get_info($id));
		}
		else
			return false;
	}

	public function citas_especialistas()
	{
		$this->form_validation->set_rules('especialista', 'especialista', 'trim|required|integer');
		$this->form_validation->set_rules('fecha', 'fecha', 'trim|required|max_length[12]');
		if($this->form_validation->run())
		{
			$especialista = $this->input->post('especialista');
			$fecha = $this->input->post('fecha');
			echo json_encode($this->citas_model->citas_especialistas($especialista,$fecha));
		}
		else
			return false;
	}

	public function citas_pacientes()
	{
		$this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
		$this->form_validation->set_rules('fecha', 'fecha', 'trim|max_length[12]');
		$this->form_validation->set_rules('condicion', 'condicion', 'trim|integer');
		if($this->form_validation->run())
		{
			$paciente = $this->input->post('paciente');
			$fecha = $this->input->post('fecha');
			$condicion = $this->input->post('condicion');
			echo json_encode($this->citas_model->citas_pacientes($paciente,$fecha,$condicion));
		}
		else
			return false;
	}


	public function eliminar()
	{
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		if($this->form_validation->run())
		{
			$id = $this->input->post('id');
			echo $this->citas_model->eliminar($id);
		}
	}
	
	public function agregar()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('especialista', 'especialista', 'trim|required|integer');
		$this->form_validation->set_rules('paciente', 'paciente', 'trim|required|integer');
		$this->form_validation->set_rules('fecha', 'fecha', 'trim|required|max_length[12]');
		$this->form_validation->set_rules('motivo', 'motivo', 'trim|required|integer');
		$this->form_validation->set_rules('observaciones', 'observaciones', 'trim|max_length[255]');
		if($this->form_validation->run())
		{
			$especialista = $this->input->post('especialista');
			$paciente = $this->input->post('paciente');
			$fecha = $this->input->post('fecha');
			$motivo = $this->input->post('motivo');
			$observaciones = $this->input->post('observaciones');
			echo $this->citas_model->agregar($especialista,$paciente,$fecha,$motivo,$observaciones);
		}
		else
			echo '-1';
	}
	
	public function editar()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'Id', 'trim|required|integer');
		$this->form_validation->set_rules('observaciones', 'observaciones', 'trim');
		if($this->form_validation->run())
		{
			$id = $this->input->post('id');
			$observaciones = $this->input->post('observaciones');
			echo $this->citas_model->editar($id,$observaciones);
		}
		else
			echo '-1';
	}

	public function asignar_turno()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'id', 'trim|integer|required');
		if($this->form_validation->run())
		{
			$id = $this->input->post('id');
			echo $this->citas_model->asignar_turno($id);
		}
		else
			echo '-1';
	}
	
	
}
