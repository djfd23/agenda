var tlf = '<div class="form-group col-md-3 telefonos">' + '\
<input type="text" class="form-control phone" name="telefonos[]" placeholder="0###-#######" required>';

var btn = '<button type="button" class="btn btn-danger btn-xs"><span class="glyphicon glyphicon-minus"></span> Eliminar</button>';
tlf += btn + '</div>';

function btn_eliminar() {
  $('#telefonos .btn-danger').click(function() {
    $(this).parent('div').remove();
    if ($('.phone').length === 1)
      $('.telefonos').children('button').remove();

  });
}

$(document).ready(function() {
  btn_eliminar();

  $('[name=_telefono]').click(function() {
    if ($('.phone').length === 1)
      $('.telefonos').append(btn);
    $('#telefonos').append(tlf);
    btn_eliminar();
    $.mask.definitions[','] = '[24]';
    $.mask.definitions[';'] = '[1-9]';
    $('.phone').mask('0,9;-9999999');
  });

});