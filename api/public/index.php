<?php

//  error_reporting(E_ALL);
//  ini_set("display_errors",1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, token, sesion");
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');

require  '../common/conn-altorouter.php';
require  '../common/conn-apiserver.php';
require  '../common/conn-medoo.php';
require  '../common/conn-sendgrid.php';
require  '../common/conn-mailjet.php';
require  '../common/functions.php';
require  '../common/common-db-operations.php';
require  '../common/security.php';
require  '../common/conn-stripe.php';
require  '../common/conn-google-api.php';
require '../common/facturacion/facturacion.php';

valida_config();
valida_instancia();

foreach (glob("mapping/*.php") as $filename)
{
    include $filename;
}

// match current request url
$match = $router->match();
// print($router->generate("public/ecommerce_search_all_by_coordenada")); // Con esta linea revisamos la URL valida de un servicio
// var_dump($match);
// print_r($TOKEN);

// call closure or throw 404 status
if( is_array($match) && is_callable( $match['target'] ) ) {
	call_user_func_array( $match['target'], $match['params'] ); 
} else {
	// no route was matched
	print(json_encode(array('response' => 'error', 'message' => "Web service not found")));
}


// response {success, warning, error}

?>