<link href="<?php echo base_url(); ?>media/bootstrap/css/dashboard.css" rel="stylesheet" media="screen">
<div class="container-fluid">
  <div class="row">

    <div class="col-sm-5 col-md-5  sidebar" id="especialista">
      <h3 style="margin-top: 0px;">Historial de evolución</h3>
      <div class="panel-group" id="accordion">
        <?php
        $i = 0;
        foreach ($lista_citas as $row) {
          $i++;
          echo '<div class="panel panel-default">'
          . '<div class="panel-heading"><h4 class="panel-title">'
          . '<a data-toggle="collapse" data-parent="#accordion" href="#collapse' . $i . '" style="color: #dd4814">'
          . $row->especialista_nombre . ' (' . $row->especialidad_nombre . ') <small>' . $row->fecha .' ('.$row->motivo_nombre.') '.$row->status_nombre. '</small>'
          . '</a></h4></div><div id="collapse' . $i . '" class="panel-collapse collapse">'
          . '<div class="panel-body"><strong>Observaciones:</strong> ' . $row->observaciones . '<br><strong>Evolución:</strong> ' . $row->evolucion . '</div></div></div>';
        }
        ?>
      </div>
    </div>

    <div class="col-sm-7  col-sm-offset-5 col-md-7 col-md-offset-5 main">
      <h3 style="margin-top: 0px;"><?php echo $info_cita->paciente_nombre;
        if (is_numeric($info_cita->historia)) echo ' #' . $info_cita->historia; ?></h3>
      <form  id="form_atender" class="row">	
        <div class="panel panel-default">
          <div class="panel-heading"><strong>Observaciones</strong></div>
          <div class="panel-body">
            <?php echo $info_cita->observaciones; ?>
          </div>
        </div>
        <div class="panel panel-default">
          <div class="panel-heading"><strong>Evolución</strong></div>
          <div class="panel-body">
            <input type="hidden" name="id" value="<?php echo $info_cita->id;?>">
            <input type="hidden" name="status" value="<?php echo $info_cita->status;?>">
            <textarea name="evolucion" class="form-control"><?php echo $info_cita->evolucion;?></textarea>
          </div>
        </div>

        <div class="btn-group pull-right"  style="margin-top: 10px;">
          <button class="btn btn-primary" type="button" id="_guardar"><i class="icon-ok icon-white"></i><span class="glyphicon glyphicon-save"></span> Guardar</button>
          <button class="btn btn-success" type="button" id="_finalizar"><i class="icon-ok icon-white"></i><span class="glyphicon glyphicon-ok"></span> Finalizar Consulta</button>
        </div>
      </form>
    </div>

  </div>
</div>
<link rel="stylesheet" href="<?php echo base_url(); ?>media/jquery-editor/jquery-te-1.4.0.css" type="text/css" media="all">
<script src="<?php echo base_url(); ?>media/jquery-editor/jquery-te-1.4.0.min.js"></script>
<script src="<?php echo base_url(); ?>media/js/validaciones.js"></script>
<script>
  $("textarea").jqte();
  var f_atencion = '#form_atender';
  
  function guardar_consulta(i) {
  var post = $(f_atencion).serialize();
  var enlace = base_url + "citas/atencion_cita";
  $.ajax({
    url: enlace,
    data: post,
    processData: 'false',
    type: "POST",
    success: function(datos) {
      if (!$.isNumeric(datos) || datos < 0)
      {
        $('.main').append(alerta('alert-danger', '<strong>Problemas al guardar</strong>. Verifique los datos he intente de nuevo'));
        return false;
      } else {
        $('.main').append(alerta('alert-info', '<strong>Evolución guardada exitosamente.</strong>'));
        if(i == 1)
          parent.location = base_url + 'citas';
      }
    },
    error: function() {
      $('.main').append(alerta('alert-danger', '<strong>En estos momentos no podemos cumplir sus requerimientos, intente luego.</strong>'));
    }
  });
}

  $('#_guardar').click(function(){
    guardar_consulta(0);
  });
  $('#_finalizar').click(function(){
    $(f_atencion+' [name=status]').val('3');
    guardar_consulta(1);
  });
</script>