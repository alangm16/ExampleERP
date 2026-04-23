<?php
require "../../../functions/apiserver.php";
$token= '98c29c20f90a9cf47f6717b31de9f05e';

$id = $_REQUEST["id"];
$opts = [
	"http" => [
		"method" => "GET",
		"header" =>
			"token: ".$token." \r\n"
	]
];
$context = stream_context_create($opts);

$response = file_get_contents($global_apiserver.'/public/buzzmexico/redireccion/?ID='.$id, false, $context);
$response = json_decode($response);

if ($response->response == "error") {
	header('Location: https://hola.buzz/conecta?r='.$id);
	exit();
}

$permalink = $response->data[0]->PERMALINK;

header('Location: ../c/'.$permalink);
