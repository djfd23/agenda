var tlf = '<div class="form-group col-md-3 telefonos">' + '\
<input type="tel" class="form-control" name="telefonos[]" placeholder="codi-numero" maxlength="15" required>';

var btn = '<button type="button" class="btn btn-danger btn-xs"><span class="glyphicon glyphicon-minus"></span> Eliminar</button>';
tlf += btn + '</div>';

function btn_eliminar() {
  $('#telefonos .btn-danger').click(function() {
    if($(this).parent('div').children('input').val()==='')
      $(this).parent('div').remove();
    else{
      if(confirm("Seguro quiere eliminar el telefono "+$(this).parent('div').children('input').val()))
        $(this).parent('div').remove();
    }
    if ($('[type=tel]').length === 1)
      $('.telefonos').children('button').remove();

  });
}

$(document).ready(function() {
	$.mask.definitions[',']='[24]';
	$.mask.definitions[';']='[1-9]';

  btn_eliminar();
  $('[type=tel]').mask('0,9;-9999999');

  $('[name=_telefono]').click(function() {
    if ($('[type=tel]').length === 1)
      $('.telefonos').append(btn);
    $('#telefonos').append(tlf);
    btn_eliminar();
    $('[type=tel]').mask('0,9;-9999999');
  });

});