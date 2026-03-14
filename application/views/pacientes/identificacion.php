<form class="form-horizontal" role="form">
  <div class="container-fluid">
    <?php
    if(is_numeric($paciente->historia)){
      echo '<div class="row">'.
      '<div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Historia</label>
        <p>'.$paciente->historia.'</p>
      </div>'.
      '<div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Fecha de Ingreso</label>
        <p>'.date('d-m-Y', strtotime($paciente->f_ingreso)).'</p>
      </div>'.
      '</div>';
    }
    ?>
    <div class="row">
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Nombre</label>
        <p><?php echo $paciente->nombre; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Apellido</label>
        <p><?php echo $paciente->apellido; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Sexo</label>
        <p><?php echo $paciente->sexo_nombre; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Fecha de Nacimiento</label>
        <p><?php echo date('d-m-Y', strtotime($paciente->f_nacimiento)); ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Edad</label>
        <p><?php echo $paciente->edad; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Lugar de Nacimiento</label>
        <p><?php echo $paciente->l_nacimiento; ?></p>
      </div>
      <div class="form-group col-md-6 col-sm-4 col-xs-6">
        <label class="control-label">Teléfonos</label>
        <p><?php echo str_replace(",", ", ", $paciente->telefonos); ?></p>
      </div>
      <div class="form-group col-md-12">
        <label class="control-label">Dirección de Residencia</label>
        <p><?php echo $paciente->direccion; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Estado</label>
        <p><?php echo $paciente->estado_nombre; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Municipio</label>
        <p><?php echo $paciente->municipio_nombre; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Parroquia</label>
        <p><?php echo $paciente->parroquia_nombre; ?></p>
      </div>
      <div class="form-group col-md-12">
        <label class="control-label">Observaciones</label>
        <p><?php echo $paciente->observaciones; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Referido</label>
        <p><?php echo $paciente->referido_nombre; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Status</label>
        <p><?php echo $paciente->status_nombre; ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Fecha de Status</label>
        <p><?php echo date('d-m-Y', strtotime($paciente->f_status)); ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Registrado</label>
        <p><?php echo date('d-m-Y H:i:s', strtotime($paciente->fh_registro)); ?></p>
      </div>
      <div class="form-group col-md-3 col-sm-4 col-xs-6">
        <label class="control-label">Ultima Modificación</label>
        <p><?php echo $paciente->fh_modificacion != '' ? date('d-m-Y H:i:s', strtotime($paciente->fh_modificacion)) : 'No modificado'; ?></p>
      </div>

      <div class="form-group col-md-12">
        <?php
        if($usuario->grupo_usuario != 3){
        echo '<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editar_identificacion">'.
          '<span class="glyphicon glyphicon-edit"></span> Editar Paciente</button> ';
        }
        if (($usuario->especialidad == 1 || $usuario->grupo_usuario == 2)&& !is_numeric($paciente->historia)){
          echo ' <a href="'.  base_url().'pacientes/asignar_historia/'.$paciente->id.'" class="btn btn-info"><span class="glyphicon glyphicon-ok"></span> Asignar Historia</a>';
        } ?>
      </div>

    </div>
  </div>
</form>

