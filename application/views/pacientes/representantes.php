<div class="row">
  <div class="form-group col-md-12">
    <?php
    if ($usuario->especialidad == 1 || $usuario->grupo_usuario == 1 || $usuario->grupo_usuario == 2 || $usuario->grupo_usuario == 4) {
      echo '<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#representanteModal">' .
      '<span class="glyphicon glyphicon-plus"></span> Agregar Representante</button>';
    }
    ?>
  </div>


  <div class="col-xs-12 table-responsive" id="info_representantes">
    <table class="table table-hover table-bordered table-condensed" id="tabla_representantes">
      <thead>
        <tr>
          <th class="col-xs-2">Cedula</th><th class="col-xs-4">Nombre</th><th class="col-xs-2">Parentesco</th>
          <th class="col-xs-2">Ocupación</th><th class="col-xs-2">Opciones</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach ($representantes as $row) {
          echo '<tr>' .
          '<td>' . $row->cedula . '</td>' .
          '<td>' . $row->representante_nombre . '</td>' .
          '<td>' . $row->parentesco_nombre . '</td>' .
          '<td>' . $row->ocupacion . '</td>' .
          '<td> ' .
          ' <button type="button" class="btn btn-xs btn-info" onclick="representante_editar(' . $row->representante . ');"><span class="glyphicon glyphicon-edit"></span></button>' .
          ' <button type="button" class="btn btn-xs btn-danger" onclick="representante_eliminar(' . $row->representante . ');"><span class="glyphicon glyphicon-minus-sign"></span></button>' .
          '</td>' .
          '</tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
