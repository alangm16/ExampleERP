<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/publicidad";


// ================ GET ANUNCIO RANDOM ================= 

	$router->map( 'GET', "$entidad/anuncio/aleatorio/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$response = array();
		$tipo = $_REQUEST["tipo"];

		$results = $database->select("TBL_PUBLICIDAD_ANUNCIOS", 
			"*", 
			[
				"ACTIVO" => 1,
				"TIPO" => $tipo,
				"ID_INSTANCIA" => $INSTANCIA
			]
		);

		$selected_index = random_int(0, count($results)-1);

		// print_r($database->last());

		$database->update("TBL_PUBLICIDAD_ANUNCIOS", ["CONTADOR_VISTAS[+]"=>1], ["ID"=>$results[$selected_index]["ID"]]);

		$response["response"] = "ok";
		$response["data"] = $results[$selected_index];

		print_r(json_encode($response));

	}, $entidad."_anuncio_aleatorio");


// ================ REGISTER CLICK ================= 

	$router->map( 'GET', "$entidad/anuncio/click/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$response = array();
		$id = $_REQUEST["id"];

		$result = $database->update("TBL_PUBLICIDAD_ANUNCIOS", ["CONTADOR_CLICKS[+]"=>1], ["ID"=>$id, "ID_INSTANCIA" => $INSTANCIA]);

		$response["response"] = "ok";
		//$response["data"] = $result;

		print_r(json_encode($response));

	}, $entidad."_registra_click");

?>