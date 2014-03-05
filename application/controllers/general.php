<?php

/**
 * Description of general
 *
 * @author desarrollo
 */
class General extends CI_Controller{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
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

	public function index($tabla='invalida')
	{
    $data['usuario'] = (object) $this->session->all_userdata();
		$data['menu'] = 'administrar';
		if (!$this->general_model->validar($tabla))
		{
			show_404();
			return;
		}
		$this->load->library('pagination');
		$config['base_url'] = base_url().'general/filtrar/';
		$config['total_rows'] = $this->general_model->get_total($tabla);
		$config['per_page'] = "10";
		$this->pagination->initialize($config);
		
		$data["limites"] = $this->general_model->get('app_limites');
		$data["lista"] = $this->general_model->filtrar($tabla,FALSE,0,10);
		$data["tb"] = $tabla;
		$data["titulo"] = $this->general_model->get_titulo($tabla);
		$data["titulo_singular"] = $this->general_model->get_titulo_singular($tabla);
		$data["paginacion"] = $this->pagination->create_links();
		$data["modal_general"] = $this->load->view('modal_general',$data,TRUE);
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu',$data);
		$this->load->view('general_view',$data);
		$this->load->view('templates/pie');
	}
	
	public function get()
	{
		$this->form_validation->set_rules('tabla', 'Tabla', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('id', 'id', 'trim|integer');
		if($this->form_validation->run())
		{
			$tabla = $this->input->post('tabla');
			$id = is_numeric($this->input->post('id'))== TRUE ? $this->input->post('id'): FALSE;
			if (!$this->general_model->validar($tabla))
			{
				echo -1;
				return;
			}
			echo json_encode($this->general_model->get($tabla,$id));
		}
		else
			return false;
	}

	public function get1()
	{
		$this->form_validation->set_rules('tabla', 'Tabla', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('id', 'id', 'trim|integer');
		if($this->form_validation->run())
		{
			$tabla = $this->input->post('tabla');
			$id = is_numeric($this->input->post('id'))== TRUE ? $this->input->post('id'): FALSE;
			if (!$this->general_model->validar($tabla))
			{
				echo -1;
				return;
			}
			echo json_encode($this->general_model->get1($tabla,$id));
		}
		else
			return false;
	}

	public function filtrar($i = 0)
	{
		$this->form_validation->set_rules('tabla', 'tabla', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('buscar', 'buscar', 'trim|max_length[100]');
		$this->form_validation->set_rules('limit', 'limit', 'trim|integer');
//		$this->form_validation->set_rules('offset', 'offset', 'trim|integer');
		if($this->form_validation->run())
		{
			$tabla = $this->input->post('tabla');
			$limit = $this->input->post('limit');
//			$offset = is_numeric($this->input->post($offset)) ? $this->input->post($offset) : 0;
			$buscar = $this->input->post('buscar')!== FALSE && $this->input->post('buscar')!=='' ? $this->input->post('buscar'): FALSE;
			$total = $this->general_model->total_filtradas($tabla,$buscar);
//			echo json_encode($this->general_model->filtrar($tabla,$buscar,$limit,$offset));

			$this->load->library('pagination');
			$config['base_url'] = base_url().'general/filtrar/';
			$config['total_rows'] = $total;
			$config['per_page'] = $limit;
			$this->pagination->initialize($config);

			$json = array("total" => $total,
//					"datos"=>$this->general_model->filtrar($tabla,$buscar,$offset,$limit),
					"datos"=>$this->general_model->filtrar($tabla,$buscar,$i,$limit),
					"paginacion"=>  $this->pagination->create_links());
			echo json_encode($json);
		}
		else
			return false;
	}

	public function eliminar()
	{
		$this->form_validation->set_rules('tabla', 'Tabla', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		if($this->form_validation->run())
		{
			$tabla = $this->input->post('tabla');
			$id = $this->input->post('id');
			if (!$this->general_model->validar($tabla) || !$id)
			{
				echo -1;
				return;
			}
			echo $this->general_model->eliminar($tabla,$id);
		}
	}
	
	public function agregar()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('tabla', 'Tabla', 'trim|required|max_length[100]');
		if($this->form_validation->run())
		{
			$nombre = $this->input->post('nombre');
			$tabla = $this->input->post('tabla');
			if (!$this->general_model->validar($tabla))
			{
				echo -1;
				return;
			}
			echo $this->general_model->agregar($tabla,$nombre);
		}
		else
			echo '-1';
	}
	
	public function editar()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'Id', 'trim|required|integer');
		$this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('tabla', 'Tabla', 'trim|required|max_length[100]');
		if($this->form_validation->run())
		{
			$id = $this->input->post('id');
			$nombre = $this->input->post('nombre');
			$tabla = $this->input->post('tabla');
			if (!$this->general_model->validar($tabla))
			{
				echo -1;
				return;
			}
			echo $this->general_model->editar($tabla,$id,$nombre);
		}
		else
			echo '-1';
	}

}
?>
