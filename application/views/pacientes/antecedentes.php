
<form role="form" id="form_antecedentes" class="disabled">
  <fieldset <?php if ($usuario->grupo_usuario == 3 && $usuario->especialidad !=1) echo 'disabled'; ?>>
    <input type="hidden" name="paciente" value="<?php echo $paciente->id; ?>">
    <!--<div class="row">-->
    <legend>Antecedentes Perinatales</legend>
    <div class="row" id="row_identificacion">
      <div class="form-group col-md-3">
        <label for="gestacion">Gestacion</label>
        <input type="text" class="form-control" name="gestacion" value="<?php echo $antecedentes->gestacion; ?>" maxlength="40">
      </div>
      <div class="form-group col-md-3">
        <label for="controlado">Controlado</label>
        <select class="form-control" name="controlado">
          <option value="" <?php if ($antecedentes->controlado == "") echo 'selected'; ?>>Seleccione</option>
          <option value="S" <?php if ($antecedentes->controlado == "S") echo 'selected'; ?>>Si</option>
          <option value="N" <?php if ($antecedentes->controlado == "N") echo 'selected'; ?>>No</option>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="parto">Tipo de Parto</label>
        <select class="form-control" name="parto">
          <option value="" <?php if ($antecedentes->parto == "") echo 'selected'; ?>>Seleccione</option>
          <option value="I" <?php if ($antecedentes->parto == "I") echo 'selected'; ?>>Institucional</option>
          <option value="D" <?php if ($antecedentes->parto == "D") echo 'selected'; ?>>Domiciliado</option>
        </select>
      </div>
      <div class="form-group col-md-12">
        <label for="complicaciones">Complicaciones</label>
        <input type="text" class="form-control" name="complicaciones" value="<?php echo $antecedentes->complicaciones; ?>" maxlength="100">
      </div>
    </div>

    <div class="row">
      <div class="form-group col-md-3">
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="1" <?php if ($antecedentes->aborto[7] == 1) echo 'checked'; ?>> Llanto Inmediato</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="2" <?php if ($antecedentes->aborto[6] == 1) echo 'checked'; ?>> Forceps</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="4" <?php if ($antecedentes->aborto[5] == 1) echo 'checked'; ?>> Cesarea</label>
        </div>
        <div class="radio">
          <label><input type="radio" name="aborto[]" value="8" <?php if ($antecedentes->aborto[4] == 1) echo 'checked'; ?>> RNT</label>
        </div>
        <div class="radio">
          <label><input type="radio" name="aborto[]" value="16" <?php if ($antecedentes->aborto[3] == 1) echo 'checked'; ?>> RNPT</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="32" <?php if ($antecedentes->aborto[2] == 1) echo 'checked'; ?>> Ictericia</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="aborto[]" value="64" <?php if ($antecedentes->aborto[1] == 1) echo 'checked'; ?>> Cianosis</label>
          <input type="hidden" name="aborto[]" value="128">
        </div>
      </div>
      <div class="form-group col-md-3">
        <label for="causa">Aborto</label>
        <input type="text" class="form-control" name="causa" value="<?php echo $antecedentes->causa; ?>" maxlength="100">
      </div>
      <div class="form-group col-md-3">
        <label for="motivo">Motivo de Cesarea</label>
        <input type="text" class="form-control" name="motivo" value="<?php echo $antecedentes->motivo; ?>" maxlength="100">
      </div>
      <div class="form-group col-md-3">
        <label for="s_gestacion">Semanas de gestación</label>
        <input type="text" class="form-control positive-integer" name="s_gestacion" value="<?php echo $antecedentes->s_gestacion; ?>">
      </div>
      <div class="form-group col-md-6">
        <label for="patologias">Patologías</label>
        <input type="text" class="form-control" name="patologias" value="<?php echo $antecedentes->patologias; ?>" maxlength="100">
      </div>
    </div>

    <legend>Antecedentes Familiares</legend>
    <div class="row">
      <div class="form-group col-md-3">
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="1" <?php if ($antecedentes->familiares[7] == 1) echo 'checked'; ?>> Madre Sana</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="2" <?php if ($antecedentes->familiares[6] == 1) echo 'checked'; ?>> Padre Sano</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="4" <?php if ($antecedentes->familiares[5] == 1) echo 'checked'; ?>> Conviven juntos</label>
        </div>
      </div>
      <div class="form-group col-md-3">
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="16" <?php if ($antecedentes->familiares[3] == 1) echo 'checked'; ?>> Ingestión de Alcohol</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="32" <?php if ($antecedentes->familiares[2] == 1) echo 'checked'; ?>> Drogas</label>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="familiares[]" value="64" <?php if ($antecedentes->familiares[1] == 1) echo 'checked'; ?>> Consanguinidad</label>
          <input type="hidden" name="familiares[]" value="128">
        </div>
      </div>
      <div class="form-group col-md-3">
        <label for="madre_patologia">Patología de la madre</label>
        <input type="text" class="form-control" name="madre_patologia" value="<?php echo $antecedentes->madre_patologia; ?>" maxlength="100">
      </div>
      <div class="form-group col-md-3">
        <label for="padre_patologia">Patología del padre</label>
        <input type="text" class="form-control" name="padre_patologia" value="<?php echo $antecedentes->padre_patologia; ?>" maxlength="100">
      </div>
      <div class="form-group col-md-6">
        <label for="embarazo_actual">Embarazo actual controlado</label>
        <input type="text" class="form-control" name="embarazo_actual" value="<?php echo $antecedentes->embarazo_actual; ?>" maxlength="100">
      </div>
      <div class="form-group col-md-12">
        <label for="grupo_familiar">Grupo Familiar</label>
        <input type="text" class="form-control" name="grupo_familiar" value="<?php echo $antecedentes->grupo_familiar; ?>" maxlength="100">
      </div>

      <div class="form-group col-md-12">
        <?php
        if ($usuario->especialidad == 1 || $usuario->grupo_usuario == 1 || $usuario->grupo_usuario == 2) {
          echo '<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#hermanosModal">' .
          '<span class="glyphicon glyphicon-plus"></span> Agregar Hermano</button>';
        }
        ?>
      </div>
      <div class="col-xs-12 table-responsive" id="info_hermanos">
        <table class="table table-hover table-bordered table-condensed" id="tabla_hermanos">
          <thead>
            <tr>
              <th class="col-xs-1">Edad</th><th class="col-xs-2">Sexo</th><th class="col-xs-3">Sano</th>
              <th class="col-xs-4">Patología</th><th class="col-xs-2">Opciones</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($hermanos as $row) {
              echo '<tr>' .
              '<td>' . $row->edad . '</td>' .
              '<td>' . $row->sexo_nombre . '</td>' .
              '<td>' . $row->sano . '</td>' .
              '<td>' . $row->patologia . '</td>' .
              '<td> ' .
              ' <button type="button" class="btn btn-xs btn-info" onclick="hermano_editar(' . $row->id . ');"><span class="glyphicon glyphicon-edit"></span></button>' .
              ' <button type="button" class="btn btn-xs btn-danger" onclick="hermano_eliminar(' . $row->id . ');"><span class="glyphicon glyphicon-minus-sign"></span></button>' .
              '</td>' .
              '</tr>';
            }
            ?>
          </tbody>
        </table>
      </div>


      <div class="form-group col-md-12">
        <label for="observaciones">Observaciones</label>
        <input type="text" class="form-control" name="observaciones" value="<?php echo $antecedentes->observaciones; ?>" maxlength="200">
      </div>
    </div>

    <legend>Antecedentes Personales</legend>
    <div class="row">
      <div class="form-group col-md-12">
        <label for="vacunacion">Esquema de Vacunacion</label>
        <input type="text" class="form-control" name="vacunacion" value="<?php echo $antecedentes->vacunacion; ?>" maxlength="200">
      </div>
      <div class="form-group col-md-12">
        <label for="personales">Antecedentes Personales</label>
        <input type="text" class="form-control" name="personales" value="<?php echo $antecedentes->personales; ?>" maxlength="200">
      </div>
    </div>

    <legend>Datos Socio-Económicos</legend>
    <div class="row">
      <div class="form-group col-md-3">
        <label for="ocupacion">Ocupacion</label>
        <select class="form-control" name="ocupacion">
          <option value="" <?php if ($antecedentes->ocupacion == "") echo 'selected'; ?>>Seleccione</option>
          <option value="P" <?php if ($antecedentes->ocupacion == "P") echo 'selected'; ?>>Propia</option>
          <option value="A" <?php if ($antecedentes->ocupacion == "A") echo 'selected'; ?>>Alquilada</option>
          <option value="F" <?php if ($antecedentes->ocupacion == "F") echo 'selected'; ?>>Familiar</option>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="vivienda">Vivienda</label>
        <select class="form-control" name="vivienda">
          <option value="" <?php if ($antecedentes->vivienda == "") echo 'selected'; ?>>Seleccione</option>
          <option value="C" <?php if ($antecedentes->vivienda == "C") echo 'selected'; ?>>Casa</option>
          <option value="A" <?php if ($antecedentes->vivienda == "A") echo 'selected'; ?>>Apartamento</option>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="construccion">Construccion</label>
        <select class="form-control" name="construccion">
          <option value="" <?php if ($antecedentes->construccion == "") echo 'selected'; ?>>Seleccione</option>
          <option value="B" <?php if ($antecedentes->construccion == "B") echo 'selected'; ?>>Bloque</option>
          <option value="M" <?php if ($antecedentes->construccion == "M") echo 'selected'; ?>>Madera</option>
          <option value="R" <?php if ($antecedentes->construccion == "R") echo 'selected'; ?>>Barro</option>
          <option value="Z" <?php if ($antecedentes->construccion == "Z") echo 'selected'; ?>>Zinc</option>
          <option value="O" <?php if ($antecedentes->construccion == "O") echo 'selected'; ?>>Otros</option>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="aguas_blancas">Aguas Blancas</label>
        <input type="text" class="form-control" name="aguas_blancas" value="<?php echo $antecedentes->aguas_blancas; ?>" maxlength="40">
      </div>
      <div class="form-group col-md-3">
        <label for="excretas">Disposición de Excretas</label>
        <select class="form-control" name="excretas">
          <option value="" <?php if ($antecedentes->excretas == "") echo 'selected'; ?>>Seleccione</option>
          <option value="1" <?php if ($antecedentes->excretas == "1") echo 'selected'; ?>>Baño Interno</option>
          <option value="2" <?php if ($antecedentes->excretas == "2") echo 'selected'; ?>>Baño Externo</option>
          <option value="3" <?php if ($antecedentes->excretas == "3") echo 'selected'; ?>>Pozo Septico</option>
          <option value="4" <?php if ($antecedentes->excretas == "4") echo 'selected'; ?>>Otros</option>
        </select>
      </div>
      <div class="form-group col-md-3">
        <label for="nro_ambientes">Nº de Ambientes</label>
        <input type="text" class="form-control positive-integer" name="nro_ambientes" value="<?php echo $antecedentes->nro_ambientes; ?>" maxlength="2">
      </div>
      <div class="form-group col-md-3">
        <label for="nro_ambientes_dormir">Nº de Amb. usados para dormir</label>
        <input type="text" class="form-control positive-integer" name="nro_ambientes_dormir" value="<?php echo $antecedentes->nro_ambientes_dormir; ?>" maxlength="2">
      </div>
      <div class="form-group col-md-3">
        <label for="grafar">Grafar</label>
        <input type="text" class="form-control positive-integer" name="grafar" value="<?php echo $antecedentes->grafar; ?>" maxlength="2">
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn btn-success" data-loading-text="Guardando...">
          <span class="glyphicon glyphicon-save"></span> Guardar Antecedentes</button>
      </div>
    </div>
  </fieldset>
</form>

