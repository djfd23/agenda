<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

//$route['default_controller'] = "welcome";

$route['general/get'] = "general/get";
$route['general/get1'] = "general/get1";
$route['general/agregar'] = "general/agregar";
$route['general/editar'] = "general/editar";
$route['general/eliminar'] = "general/eliminar";
$route['general/filtrar/(:any)'] = "general/filtrar/$1";
$route['general/(:any)'] = "general/index/$1";


$route['municipios/get'] = "municipios/get";
$route['municipios/agregar'] = "municipios/agregar";
$route['municipios/editar'] = "municipios/editar";
$route['municipios/eliminar'] = "municipios/eliminar";
$route['municipios/filtrar/(:any)'] = "municipios/filtrar/$1";
$route['municipios'] = "municipios/index";

$route['parroquias/get'] = "parroquias/get";
$route['parroquias/agregar'] = "parroquias/agregar";
$route['parroquias/editar'] = "parroquias/editar";
$route['parroquias/eliminar'] = "parroquias/eliminar";
$route['parroquias/filtrar/(:any)'] = "parroquias/filtrar/$1";
$route['parroquias'] = "parroquias/index";

$route['usuarios/get'] = "usuarios/get";
$route['usuarios/restaurar_clave'] = "usuarios/restaurar_clave";
$route['usuarios/guardar'] = "usuarios/guardar";
$route['usuarios/eliminar'] = "usuarios/eliminar";
$route['usuarios/login'] = "usuarios/login";
$route['logout'] = "usuarios/cerrar_session";
$route['login'] = "usuarios/login";
$route['usuarios/filtrar/(:any)'] = "usuarios/filtrar/$1";
$route['usuarios'] = "usuarios/index";

$route['pacientes/get'] = "pacientes/get";
$route['pacientes/restaurar_clave'] = "pacientes/restaurar_clave";
$route['pacientes/agregar'] = "pacientes/agregar";
$route['pacientes/agregar1'] = "pacientes/agregar1";
$route['pacientes/editar'] = "pacientes/editar";
$route['pacientes/eliminar'] = "pacientes/eliminar";
$route['pacientes/filtrar/(:any)'] = "pacientes/filtrar/$1";
$route['pacientes/ver/(:any)'] = "pacientes/ver/$1";
$route['pacientes/'] = "pacientes/index/";
$route['pacientes/(\-*\d+)'] = "pacientes/index/$1";

$route['citas/get'] = "citas/get";
$route['citas/citas_especialistas'] = "citas/citas_especialistas";
$route['citas/citas_pacientes'] = "citas/citas_pacientes";
$route['citas/agregar'] = "citas/agregar";
$route['citas/editar'] = "citas/editar";
$route['citas/eliminar'] = "citas/eliminar";
$route['citas/filtrar/(:any)'] = "citas/filtrar/$1";
$route['citas/cal_esp/(:any)'] = "citas/cal_esp/$1";
$route['citas/calendario'] = "citas/calendario";
$route['citas'] = "citas/index";

$route['estadisticas/get/(:any)'] = "estadisticas/get/$1/$2";

$route['default_controller'] = "pacientes/inicio";
$route['404_override'] = '';


/* End of file routes.php */
/* Location: ./application/config/routes.php */
