
<form role="form" id="form_identificacion" class="disabled">
  <fieldset disabled>
  <div class="container">
    <!--<div class="row">-->
    <div class="page-header" style="margin-top: 0px;"><h3><?php echo "Historia del Paciente $paciente->nombre $paciente->apellido"; ?></h3></div>
    <!--</div>-->
    <div class="row" id="row_identificacion">
      <div class="form-group col-md-3">
        <label for="nombre">Nº de Historia</label>
        <input type="hidden" name="id" value="<?php echo $paciente->id; ?>">
        <input type="hidden" name="historia" value="<?php echo $paciente->id; ?>">
        <input type="text" class="form-control" name="nombre" placeholder="Nombre" value="<?php echo $paciente->nombre; ?>" disabled>
      </div>
      <div class="form-group col-md-3">
        <label for="f_ingreso">Fecha de Ingreso</label>
        <input type="text" class="form-control" name="f_ingreso" placeholder="dd-mm-aaaa" data-format="DD-MM-YYYY" value="<?php echo $paciente->f_nacimiento; ?>" required>
      </div>
    </div>
    
    <legend>Antecedentes Perinatales</legend>
    <div class="row" id="row_identificacion">
      <div class="form-group col-md-3">
        <strong>Gestación</strong>
        <div class="checkbox">
          <label><input type="checkbox" name="desado" value="true"> Deseado</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="controlado" value="true"> Controlado</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="normal" value="true"> Normal</label>
        </div>
      </div>
      <div class="form-group col-md-3">
        <label for="status">Tipo de Parto</label>
        <select class="form-control" name="status" required>
          <option value="I">Institucional</option>
          <option value="D">Domiciliado</option>
        </select>
      </div>
      <div class="form-group col-md-6">
        <label for="patologicas">Patologicas</label>
        <input type="text" class="form-control" name="patologicas" value="">
      </div>
      <div class="form-group col-md-9">
        <label for="medicamentos">Medicamentos Recibidos</label>
        <input type="text" class="form-control" name="medicamentos" value="">
      </div>
    </div>

    <legend>Antecedentes de Aborto</legend>
    <div class="row">
      <div class="form-group col-md-3">
        <div class="checkbox">
          <label><input type="checkbox" name="aborto" value="true"> Antecedentes de Aborto</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="forceps" value="true"> Forceps</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="cesarea" value="true"> Cesarea</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="rnt" value="true"> RNT</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="rnpt" value="true"> RNPT</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="itricia" value="true"> Itricia</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="cianosis" value="true"> Cianosis</label>
        </div>
      </div>
      <div class="form-group col-md-3">
        <label for="causa">Causa de aborto</label>
        <input type="text" class="form-control" name="causa" value="">
      </div>
      <div class="form-group col-md-3">
        <label for="motivo">Motivo de cesarea</label>
        <input type="text" class="form-control" name="motivo" value="">
      </div>
      <div class="form-group col-md-3">
        <label for="gestacion">Semanas de gestación</label>
        <input type="text" class="form-control" name="gestacion" value="">
      </div>
      <div class="form-group col-md-3">
        <label for="patologia">Patología</label>
        <input type="text" class="form-control" name="patologia" value="">
      </div>
      <div class="form-group col-md-3">
        <label for="tratamiento">Tratamiento</label>
        <input type="text" class="form-control" name="tratamiento" value="">
      </div>
    </div>

    <legend>Antecedentes Familiares</legend>
    <div class="row">
      <div class="form-group col-md-3">
        <div class="checkbox">
          <label><input type="checkbox" name="madre_sana" value="true"> Madre Sana</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="padre_sano" value="true"> Padre Sano</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="conviven" value="true"> Conviven juntos</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="planificacion" value="true"> Planificación Familiar</label>
        </div>
      </div>
      <div class="form-group col-md-3">
        <div class="checkbox">
          <label><input type="checkbox" name="alcohol" value="true"> Ingestión de Alcohol</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="drogas" value="true"> Drogas</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="consanguinidad" value="true"> Consanguinidad</label>
        </div>
      </div>
      <div class="form-group col-md-6">
        <label for="consideraciones">Consideraciones</label>
        <input type="text" class="form-control" name="consideraciones" value="">
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn btn-primary" name="_guardar" data-loading-text="Guardando...">
          <span class="glyphicon glyphicon-save"></span> Guardar Historia</button>
      </div>
    </div>
  </div>
  </fieldset>
</form>

<script src="<?= base_url(); ?>media/js/fn_telefonos.js"></script>
