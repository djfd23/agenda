<div class="row">
  <div class="col-md-12" style="margin-bottom: 10px;">
    <button type="button" class="btn btn-primary" id="btn_cita" data-toggle="modal" data-target="#citaModal">
      <span class="glyphicon glyphicon-calendar"></span> Crear Cita</button>
  </div>

  <div class="col-md-12" id="row_citas_info">
    <ul class="nav nav-tabs">
      <li class="active" id="l0"><a href="#">Citas para hoy</a></li>
      <li id="l1"><a href="#">Citas Programadas</a></li>
      <li id="l2"><a href="#">Citas Anteriores</a></li>
    </ul>

    <div class="table-responsive">
      <table class="table table-hover table-bordered table-condensed" id="tabla_citas_paciente" style="background: #fff;">
        <thead>
          <tr class="active">
            <th class="col-xs-2">Fecha</th><th class="col-xs-1">Turno</th><th class="col-xs-4">Especialista</th>
            <th class="col-xs-2">Motivo</th><th class="col-xs-2">Estatus</th><th class="col-xs-1">Opciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          foreach ($citas as $row) {
            echo '<tr>' .
            '<td>' . $row->fecha . '</td>' .
            '<td>' . $row->turno . '</td>';
            if($row->especialidad_nombre == 'Trabajo Social')
              echo '<td>Trabajo Social</td>';
            else  
              echo '<td>' . $row->especialista_nombre . '(' . $row->especialidad_nombre . ')' . '</td>';
            echo '<td>' . $row->motivo_nombre . '</td>' .
            '<td>' . $row->status_nombre . '</td>' .
            '<td> ';
            if (!is_numeric($row->turno) && ($usuario->grupo_usuario == 1 || $usuario->grupo_usuario == 2 || $usuario->grupo_usuario == 4)) {
              echo' <button type="button" class="btn btn-xs btn-success" onclick="citas_asignar_turno(' . $row->id . ');"><span class="glyphicon glyphicon-tag"></span></button>';
            }
            echo ' <button type="button" class="btn btn-xs btn-info" onclick="citas_get(' . $row->id . ');"><span class="glyphicon glyphicon-edit"></span></button>' ;
            if(!is_numeric($row->turno))
              echo ' <button type="button" class="btn btn-xs btn-danger" onclick="citas_eliminar(' . $row->id . ');"><span class="glyphicon glyphicon-minus-sign"></span></button>';
            echo '</td>' .
            '</tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>