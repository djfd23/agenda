<?php

/**
 * Description of municipios
 *
 * @author desarrollo
 */
class Usuarios extends CI_Controller {

  function __construct() {
    parent::__construct();
    $this->load->helper('url');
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
    $data['usuario'] = (object) $this->session->all_userdata();
    $data["menu"] = 'administrar';
    $data["limites"] = $this->general_model->get('app_limites');
    $data["grupos"] = $this->general_model->get('grupos_usuarios');
    $data["status"] = $this->general_model->get('status_usuarios');
    $data["sexos"] = $this->general_model->get('sexos');
    $data["turnos"] = $this->general_model->get('turnos');
    $data["especialidades"] = $this->general_model->get('especialidades');
    $data["lista"] = $this->usuarios_model->filtrar(FALSE, 0, 10);

    $this->load->library('pagination');
      $config['base_url'] = base_url() . 'usuarios/filtrar/';
      $config['total_rows'] = $this->usuarios_model->total_filtradas(FALSE);
      $config['per_page'] = 10;
      $this->pagination->initialize($config);
    $data['paginacion'] = $this->pagination->create_links();
    $this->load->view('templates/cabecera');
    $this->load->view('templates/menu', $data);
    $this->load->view('usuarios_view', $data);
    $this->load->view('templates/pie');
  }

  public function get() {
    $this->form_validation->set_rules('id', 'id', 'trim|integer');
    if ($this->form_validation->run()) {
      $id = is_numeric($this->input->post('id')) == TRUE ? $this->input->post('id') : FALSE;
      echo json_encode($this->usuarios_model->get($id));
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
      $total = $this->usuarios_model->total_filtradas($buscar);
//			echo json_encode($this->usuarios_model->filtrar($estado,$buscar,$limit,$offset));

      $this->load->library('pagination');
      $config['base_url'] = base_url() . 'usuarios/filtrar/';
      $config['total_rows'] = $total;
      $config['per_page'] = $limit;
      $this->pagination->initialize($config);

      $json = array("total" => $total,
//					"datos"=>$this->usuarios_model->filtrar($estado,$buscar,$offset,$limit),
        "datos" => $this->usuarios_model->filtrar($buscar, $i, $limit),
        "paginacion" => $this->pagination->create_links());
      echo json_encode($json);
    } else {
      return false;
    }
  }

  public function eliminar() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      echo $this->usuarios_model->eliminar($id);
    }
  }

  public function guardar() {
    $this->load->library('form_validation');
    $this->form_validation->set_rules('id', 'Id', 'trim|integer');
    $this->form_validation->set_rules('cedula', 'Cedula', 'trim|required|max_length[12]');
    $this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
    $this->form_validation->set_rules('apellido', 'Apellido', 'trim|required|max_length[100]');
    $this->form_validation->set_rules('sexo', 'sexo', 'trim|required|integer');
    $this->form_validation->set_rules('correo', 'Correo', 'trim|required|valid_email');
    $this->form_validation->set_rules('grupo_usuario', 'Grupo', 'trim|required|integer');
    $this->form_validation->set_rules('especialidad', 'Especialidad', 'trim|integer');
    $this->form_validation->set_rules('turno', 'turno', 'trim|integer');
    $this->form_validation->set_rules('status', 'Status', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $usuario = $this->input->post();
      echo $this->usuarios_model->guardar($usuario);
    } else {
      echo validation_errors();
      echo '-1';
    }
  }

  public function restaurar_clave() {
    $this->form_validation->set_rules('id', 'id', 'trim|required|integer');
    if ($this->form_validation->run()) {
      $id = $this->input->post('id');
      echo json_encode($this->usuarios_model->restaurar_clave($id));
    } else
      return false;
  }

  public function login() {
    if ($this->session->userdata('logged') == TRUE) {
      redirect(base_url());
      exit();
    } else {
      $data["menu"] = '';
      $this->load->view('templates/cabecera');
      $this->load->view('templates/menu', $data);
      $this->load->view('login_view', $data);
      $this->load->view('templates/pie');
    }
  }
  
	public function iniciar_session(){
		$this->form_validation->set_rules('cedula', 'Usuario', 'trim|required|xss_clean');
		$this->form_validation->set_rules('clave', 'Clave', 'trim|required|xss_clean');
		if($this->form_validation->run())
		{
			$userdata = $this->usuarios_model->iniciar_session($this->input->post('cedula'),$this->input->post('clave'));
			if($userdata == FALSE)
			{
				echo 0;
			}
			else
			{
				$newdata = array(
					'id' => $userdata->id,
					'cedula' => $userdata->cedula,
					'nombre' => $userdata->nombre,
					'apellido' => $userdata->apellido,
					'sexo' => $userdata->sexo,
					'correo' => $userdata->correo,
					'grupo_usuario' => $userdata->grupo_usuario,
					'especialidad' => $userdata->especialidad,
					'turno' => $userdata->turno,
					'logged' => TRUE
					);
					$this->session->set_userdata($newdata);
					echo 1;
			}
		}
	}
	
	public function cerrar_session(){
		$this->session->sess_destroy();
		redirect(base_url().'login');
	}
  
  public function cambiar_clave(){
    if ($this->input->is_ajax_request()){
      $this->form_validation->set_rules('id', 'Id', 'trim|integer|required');
      $this->form_validation->set_rules('clave', 'clave', 'trim|required');
      $this->form_validation->set_rules('clave2', 'clave2', 'trim|required|matches[clave]');
      if ($this->form_validation->run()) {
        $usuario = $this->input->post();
        echo $this->usuarios_model->cambiar_clave($usuario);
      } else {
        echo validation_errors();
        echo '-1';
      }
    }else{
      $data['usuario'] = (object) $this->session->all_userdata();
      $data["menu"] = 'mis_citas';
      $this->load->view('templates/cabecera');
      $this->load->view('templates/menu', $data);
      $this->load->view('cambiar_clave');
      $this->load->view('templates/pie');

    }


  }

}
