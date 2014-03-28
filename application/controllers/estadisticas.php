<?php

class Estadisticas extends CI_Controller {

	function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('general_model');
		$this->load->model('estadisticas_model');
		
		if($this->session->userdata('logged') != TRUE){
			if (!$this->input->is_ajax_request()) {
        redirect(base_url() . 'login');
      } else {
        return -3;
      }
      exit;
		}
	}
/* ------------------------------------------------------------Estadisticas--------------------------------------------------------------------------------- */
	public function main(){
		$data['usuario'] = (object) $this->session->all_userdata();
		$data['menu'] = 'estadisticas';
		
		$data['total_pacientes'] = $this->estadisticas_model->total_pacientes();
		$data['total_citas'] = $this->estadisticas_model->total_citas();
		$data['total_general_status'] = $this->estadisticas_model->total_general_status();
		$data['total_general_motivo'] = $this->estadisticas_model->total_general_motivo();
		$data['total_general_motivo_status'] = $this->estadisticas_model->total_general_motivo_status();
		$data['total_especialidades'] = $this->estadisticas_model->total_especialidades();
		
		$data['general'] = $this->load->view('estadisticas/general', $data, TRUE);
		$data['especialidades'] = $this->load->view('estadisticas/especialidades', $data, TRUE);
		
		$this->load->view('templates/cabecera');
		$this->load->view('templates/menu',$data);
		$this->load->view('estadisticas/estadisticas', $data);
		$this->load->view('templates/pie');
		//$total = $this->estadisticas_model->total_citas(false , '07-03-2014');
//		echo json_encode($this->estadisticas_model->total_general_motivo_status(FALSE, '07-03-2014'));
		
	}
	/*---------------------------------------------------------Actualizacion por fecha ---.------------------------------------------------*/
	public  function get_total_citas(){
		$fecha_inicio = $this->input->post('fecha_inicio');
		$fecha_fin = $this->input->post('fecha_fin');
		echo $this->estadisticas_model->total_citas($fecha_inicio, $fecha_fin)->total;
	}

	public  function get_total_pacientes(){
		$fecha_inicio = $this->input->post('fecha_inicio');
		$fecha_fin = $this->input->post('fecha_fin');
		echo $this->estadisticas_model->total_pacientes($fecha_inicio, $fecha_fin)->total;
	}
	
	public function get_total_general_status()
	{
		$fecha_inicio = $this->input->post('fecha_inicio');
		$fecha_fin = $this->input->post('fecha_fin');
		echo json_encode($this->estadisticas_model->total_general_status($fecha_inicio, $fecha_fin));
	}
	
	public function get_total_general_motivo()
	{
		$fecha_inicio = $this->input->post('fecha_inicio');
		$fecha_fin = $this->input->post('fecha_fin');
		echo json_encode($this->estadisticas_model->total_general_motivo($fecha_inicio, $fecha_fin));
	}
	
	public function get_total_general_motivo_status()
	{
		$fecha_inicio = $this->input->post('fecha_inicio');
		$fecha_fin = $this->input->post('fecha_fin');
		echo json_encode($this->estadisticas_model->total_general_motivo_status($fecha_inicio, $fecha_fin));
	}
	
	
	public function get_total_especialidades()
	{
		$fecha_inicio = $this->input->post('fecha_inicio_e');
		$fecha_fin = $this->input->post('fecha_fin_e');
		echo json_encode($this->estadisticas_model->total_especialidades($fecha_inicio, $fecha_fin));
	}

	/* ------------------------------------------------------------Manejo PDF--------------------------------------------------------------------------------- */
	public function general_pdf() {
		$this->load->library('mpdf');
		$this->load->library('fecha_letra');
		
		$data['actas_salidas_detalles'] = $this->actas_salidas_model->get($id);
		$data['lista_articulo'] = $this->actas_salidas_model->ver_articulos($id);
		
		$fecha = $this->actas_salidas_model->get($id);
		$fecha_letra= new Fecha_letra();
		$fecha1 = $fecha->fecha_entrega;
		$data['fecha_letra'] =  $fecha_letra->fechaALetras($fecha1);
		

		$header = $this->load->view('pdf/pdf_header', null, TRUE);
		$html = $this->load->view('pdf/acta_salida', $data, TRUE);
		$pie = $this->load->view('pdf/pdf_pie', null, TRUE);

		
		$mpdf = new mPDF('utf-8', 'LETTER'); //, 0, '', 15, 15, 15, 15, 8, 8);
		$mpdf->SetTopMargin(40);

		//SALTO DE PAGINA AUTOMATICO, INCLUYE DETECCION DE CABECERA DE TABLAS
		$mpdf->SetAutoPageBreak(true, 50);

		$mpdf->SetHTMLHeader($header);
		$mpdf->setHTMLFooter($pie);
		$mpdf->WriteHTML($html);
		$nombre = 'Acta_Salida_' . $id . '.pdf';
		$mpdf->Output($nombre, 'I');
	}

}
