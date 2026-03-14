<?php

class Estadisticas extends CI_Controller {

  function __construct() {
    parent::__construct();
    $this->load->helper('url');
    $this->load->model('estadisticas_model');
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
		$data['menu'] = 'estadisticas';

    //$e = estadisticas
    $data["e"] = $this->estadisticas_model->get();
    $data["view_estadisticas"] = $this->load->view('estadisticas/estadisticas', $data, TRUE);

    //cargamos la vista enviando los respectivos datos
    $this->load->view('templates/cabecera');
		$this->load->view('templates/menu',$data);
		$this->load->view('estadisticas/formulario',$data);
		$this->load->view('estadisticas/graficos',$data);
		$this->load->view('templates/pie');
  }

  public function get($f_ini,$f_fin) {
    //$e = estadisticas
    $data["e"] = $this->estadisticas_model->get($f_ini, $f_fin);

    //cargamos la vista enviando los respectivos datos
    $this->load->view('estadisticas/estadisticas', $data);
    $this->load->view('estadisticas/graficos',$data);
  }

}
