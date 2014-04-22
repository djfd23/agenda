<div class="container" >
  <input type="hidden" name="especialista" value="<?php echo $usuario->id; ?>">
  <input type="hidden" name="fecha" value="<?php echo date('d-m-Y'); ?>">
	<div class="page-header" style="margin-top: 0px;">
    <h3><span class="glyphicon glyphicon-calendar"></span>
      Hola <?php echo $this->session->userdata('nombre').' '. $this->session->userdata('apellido');?>, estos son tus pacientes del día 
      </h3></div>
	<div class="table-responsive">
		
		<table class="table table-hover table-bordered table-condensed" id="tabla_mis_citas">
			<thead>
				<tr class="active">
					<th>Turno</th><th>Hist</th><th>Paciente</th><th>Diagnostico</th>
					<th>Motivo</th><th>Observaciones</th><th>Opciones</th>
				</tr>
			</thead>
			<tbody>
			<?php
			foreach ($citas as $row) {
        switch ($row->status) {
    case 4: $cadena = "<tr class='danger'>";
            break;
    case 3: $cadena = "<tr class='success'>";
            break;
    case 2: $cadena = "<tr class='info'>";
            break;

    default: $cadena = "<tr>";
            break;
        }
        
				$cadena .= "<td>$row->turno</td><td>$row->historia</td>";
        $cadena .= $row->referido == 0 ? "<td>$row->paciente_nombre</td>" : "<td>$row->paciente_nombre ($row->referido_nombre)</td>";
        $cadena .= "<td>$row->diagnostico</td>".
					"<td>$row->motivo_nombre</td><td>$row->observaciones</td>".
					"<td>";
					if (is_numeric($row->turno) && $row->status != 4)
						$cadena .= '<a class="btn btn-xs btn-success" href="'.  base_url().'citas/atender/'.$row->id.'" title="Atender Paciente"> <span class="glyphicon glyphicon-ok"> </span></a> ';
					$cadena .= '<a class="btn btn-xs btn-info" href="'.  base_url().'pacientes/ver/'.$row->paciente.'" title="Ver datos del Paciente"> <span class="glyphicon glyphicon-info-sign"></span></a> ';
					//$cadena .= '<button type="button" class="btn btn-xs btn-info" onclick="citas2_get('.$row->id.');" title="Editar Cita"> <span class="glyphicon glyphicon-edit"></span></a> ';
				
				$cadena .= "</td></tr>";
				echo $cadena;
			}
			?>
				
			</tbody>
		</table>
	</div>

</div>
<?php echo $modal_cita; ?>

<script src="<?php echo base_url(); ?>media/jquery.maskedinput.min.js"></script>
<script src="<?php echo base_url(); ?>media/moment-2.4.0.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.js"></script>
<script src="<?php echo base_url(); ?>media/bootstrap-datetimepicker.es.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
<script src="<?php echo base_url(); ?>media/js/fn_citas2.js"></script>
