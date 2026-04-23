<?php
http_response_code(301);

require "../../functions/apiserver.php";
$token = 'b08e7da607b0e355d466ec948bbdfafb';
$opts_get = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$token." \r\n"
    ]
];
$context = stream_context_create($opts_get);
$articulo = $_REQUEST["articulo"];
$response = file_get_contents($global_apiserver.'/public/blog/articulo/?articulo='.$articulo, false, $context);
$categoria = json_decode($response)->data->CATEGORIA;

header("Location: https://fundaciontortilla.org/$categoria/$articulo", true, 301);
?>
