<?php

/**
 * Description of municipios
 *
 * @author desarrollo
 */
class Municipios extends CI_Controller{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('municipios_model');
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
		$data["limites"] = $this->general_model->get('app_limites');
		$data["estados"] = $this->general_model->get('estados');
		$data["lista"] = $this->municipios_model->filtrar(0,FALSE,0,10);
		$data["menu"] = 'administrar';
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu',$data);
		$this->load->view('municipios_view',$data);
		$this->load->view('templates/pie');
	}
	
	public function get()
	{
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		$this->form_validation->set_rules('id', 'id', 'trim|integer');
		if($this->form_validation->run())
		{
			$estado = $this->input->post('estado');
			$id = is_numeric($this->input->post('id'))== TRUE ? $this->input->post('id'): FALSE;
			echo json_encode($this->municipios_model->get($estado,$id));
		}
		else
			return false;
	}

	public function filtrar($i = 0)
	{
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		$this->form_validation->set_rules('buscar', 'buscar', 'trim|max_length[100]');
		$this->form_validation->set_rules('limit', 'limit', 'trim|integer');
//		$this->form_validation->set_rules('offset', 'offset', 'trim|integer');
		if($this->form_validation->run())
		{
			$estado = $this->input->post('estado');
			$limit = $this->input->post('limit');
//			$offset = is_numeric($this->input->post($offset)) ? $this->input->post($offset) : 0;
			$buscar = $this->input->post('buscar')!== FALSE && $this->input->post('buscar')!=='' ? $this->input->post('buscar'): FALSE;
			$total = $this->municipios_model->total_filtradas($estado,$buscar);
//			echo json_encode($this->municipios_model->filtrar($estado,$buscar,$limit,$offset));

			$this->load->library('pagination');
			$config['base_url'] = base_url().'municipios/filtrar/';
			$config['total_rows'] = $total;
			$config['per_page'] = $limit;
			$this->pagination->initialize($config);

			$json = array("total" => $total,
//					"datos"=>$this->municipios_model->filtrar($estado,$buscar,$offset,$limit),
					"datos"=>$this->municipios_model->filtrar($estado,$buscar,$i,$limit),
					"paginacion"=>  $this->pagination->create_links());
			echo json_encode($json);
		}
		else
			return false;
	}

	public function eliminar()
	{
		$this->form_validation->set_rules('estado', 'estados', 'trim|required|integer');
		$this->form_validation->set_rules('id', 'id', 'trim|required|integer');
		if($this->form_validation->run())
		{
			$estado = $this->input->post('estado');
			$id = $this->input->post('id');
			echo $this->municipios_model->eliminar($estado,$id);
		}
	}
	
	public function agregar()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('nombre', 'Nombre', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('estado', 'estado', 'trim|required|integer');
		if($this->form_validation->run())
		{
			$nombre = $this->input->post('nombre');
			$estado = $this->input->post('estado');
			echo $this->municipios_model->agregar($estado,$nombre);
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
		if($this->form_validation->run())
		{
			$id = $this->input->post('id');
			$nombre = $this->input->post('nombre');
			$estado = $this->input->post('estado');
			echo $this->municipios_model->editar($estado,$id,$nombre);
		}
		else
			echo '-1';
	}
}
?>
