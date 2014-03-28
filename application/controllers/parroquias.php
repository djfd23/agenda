<?php

/**
 * Description of municipios
 *
 * @author desarrollo
 */
class Parroquias extends CI_Controller{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('parroquias_model');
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
		$data["estados"] = $this->general_model->get('estados');
		$data["limites"] = $this->general_model->get('app_limites');
		$data["lista"] = $this->parroquias_model->filtrar(0,0,FALSE,0,10);
		$data["menu"] = 'administrar';
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu',$data);
		$this->load->view('parroquias_view',$data);
		$this->load->view('templates/pie');
	}
	
	public function get()
	{
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		$this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
		$this->form_validation->set_rules('id', 'id', 'trim|integer');
		if($this->form_validation->run())
		{
			$estado = $this->input->post('estado');
			$municipio = $this->input->post('municipio');
			$id = is_numeric($this->input->post('id'))== TRUE ? $this->input->post('id'): FALSE;
			echo json_encode($this->parroquias_model->get($estado,$municipio,$id));
		}
		else
			return false;
	}

	public function filtrar($i = 0)
	{
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		$this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
		$this->form_validation->set_rules('buscar', 'buscar', 'trim|max_length[100]');
		$this->form_validation->set_rules('limit', 'limit', 'trim|integer');
//		$this->form_validation->set_rules('offset', 'offset', 'trim|integer');
		if($this->form_validation->run())
		{
			$estado = $this->input->post('estado');
			$municipio = $this->input->post('municipio');
			$limit = $this->input->post('limit');
//			$offset = is_numeric($this->input->post($offset)) ? $this->input->post($offset) : 0;
			$buscar = $this->input->post('buscar')!== FALSE && $this->input->post('buscar')!=='' ? $this->input->post('buscar'): FALSE;
			$total = $this->parroquias_model->total_filtradas($estado,$municipio,$buscar);
//			echo json_encode($this->parroquias_model->filtrar($estado,$buscar,$limit,$offset));

			$this->load->library('pagination');
			$config['base_url'] = base_url().'parroquias/filtrar/';
			$config['total_rows'] = $total;
			$config['per_page'] = $limit;
			$this->pagination->initialize($config);

			$json = array("total" => $total,
//					"datos"=>$this->parroquias_model->filtrar($estado,$buscar,$offset,$limit),
					"datos"=>$this->parroquias_model->filtrar($estado,$municipio,$buscar,$i,$limit),
					"paginacion"=>  $this->pagination->create_links());
			echo json_encode($json);
		}
		else
			return false;
	}

	public function eliminar()
	{
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		$this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		if($this->form_validation->run())
		{
			$estado = $this->input->post('estado');
			$municipio = $this->input->post('municipio');
			$id = $this->input->post('id');
			echo $this->parroquias_model->eliminar($estado,$municipio,$id);
		}
	}
	
	public function agregar()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		$this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
		if($this->form_validation->run())
		{
			$nombre = $this->input->post('nombre');
			$estado = $this->input->post('estado');
			$municipio = $this->input->post('municipio');
			echo $this->parroquias_model->agregar($estado,$municipio,$nombre);
		}
		else
			echo '-1';
	}
	
	public function editar()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'Id', 'trim|required|integer');
		$this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		$this->form_validation->set_rules('municipio', 'municipio', 'trim|required|integer');
		if($this->form_validation->run())
		{
			$id = $this->input->post('id');
			$nombre = $this->input->post('nombre');
			$estado = $this->input->post('estado');
			$municipio = $this->input->post('municipio');
			echo $this->parroquias_model->editar($estado,$municipio,$id,$nombre);
		}
		else
			echo '-1';
	}
}
?>
