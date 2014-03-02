<div class="container">
  <div class="page-header" style="margin-top: 0px;"><h3><?php echo 'Administración de ' . $titulo; ?></h3></div>

  <form class='form-inline' role='form' style='margin-bottom: 10px;' id='formBuscar'>
    <input type="hidden" name="tabla" value="<?= $tb ?>">

    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#generalModal">
      <span class="glyphicon glyphicon-plus-sign"></span> Agregar <?= $titulo_singular; ?></button>

    <div class='form-group'>
      <label class='sr-only'>Límite</label>
      <select class='form-control' name='limit'>
        <?php
        foreach ($limites as $row) {
          echo '<option value="' . $row->nombre . '">' . $row->nombre . '</option>';
        }
        ?>
      </select>
    </div>
    <div class='form-group'>
      <label class='sr-only'>Buscar </label>
      <input type='text' class='form-control' name='buscar' placeholder='Buscar'>
    </div>
    <button type="submit" class="btn btn-default" name='_buscar' data-loading-text="Buscando..."><span class="glyphicon glyphicon-search"></span> Buscar</button>
  </form>

  <div class="table-responsive">
    <table class="table table-hover table-bordered" id="tabla_general">
      <thead>
        <tr class="active"><th class="col-xs-2">Id</th><th class="col-xs-8">Nombre</th><th class="col-xs-2">Opciones</th></tr>
      </thead>
      <tbody>
        <?php foreach ($lista as $row) { ?>
          <tr>
            <td><?php echo $row->id; ?></td>
            <td><?php echo $row->nombre; ?></td>
            <td>
              <button type="button" class="btn btn-xs" onclick="get(<?= $row->id; ?>);"><span class="glyphicon glyphicon-edit"></span></button>
              <button type="button" class="btn btn-xs" onclick="eliminar(<?= $row->id; ?>);"><span class="glyphicon glyphicon-minus-sign"></span></button>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
    <?= $paginacion; ?>
  </div>
</div>

<?php echo $modal_general; ?>

<script src="<?= base_url(); ?>media/js/validaciones.js"></script>
<script src="<?= base_url(); ?>media/js/fn_general.js"></script>
