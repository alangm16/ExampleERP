<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/calendario";
// ================ GET EVENTOS POR AÑO NO BORRADOS ==========
	$get_eventos_no_borrados = new GetDBOperation("TBL_CALENDARIO_EVENTOS");
	$get_eventos_no_borrados->columns = ["ID", "ID_INSTANCIA", "TITULO", "FECHA_INICIO", "FECHA_FIN"];
	$get_eventos_no_borrados->where = [
		"OR" => [
			"FECHA_INICIO[<>]" => [date("Y-m-d H:i:s", mktime(0,0,0,1,1,$_REQUEST["year"])), date("Y-m-d H:i:s", mktime(23,59,59,12,31,$_REQUEST["year"]))],
			"FECHA_FIN[<>]" => [date("Y-m-d H:i:s", mktime(0,0,0,1,1,$_REQUEST["year"])), date("Y-m-d H:i:s", mktime(23,59,59,12,31,$_REQUEST["year"]))]
		], 
		"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO"=> 0];
	$router->map( 'GET', "$entidad/eventos/no_borrados/", function(){
		global $get_eventos_no_borrados;
		$response = $get_eventos_no_borrados->execute();
		print_r(json_encode($response));
	}, $entidad."get_eventos_no_borrados");

// ================ GET EVENTOS POR RANGO NO BORRADOS ==========
$get_eventos_no_borrados = new GetDBOperation("TBL_CALENDARIO_EVENTOS");
$get_eventos_no_borrados->columns = ["ID", "ID_INSTANCIA", "TITULO", "FECHA_INICIO", "FECHA_FIN"];
$get_eventos_no_borrados->where = [
	"OR" => [
		"FECHA_INICIO[<>]" => [$_REQUEST["start"], $_REQUEST["end"]],
		"FECHA_FIN[<>]" => [$_REQUEST["start"], $_REQUEST["end"]]
	], 
	"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO"=> 0];
$router->map( 'GET', "$entidad/eventos/no_borrados/rango/", function(){
	global $get_eventos_no_borrados;
	$response = $get_eventos_no_borrados->execute();
	print_r(json_encode($response));
}, $entidad."get_eventos_rango_no_borrados");

// ================ GET SINGLE EVENTO ============
	$get_evento = new GetByDBOperation("TBL_CALENDARIO_EVENTOS");
	$get_evento->columns = ["ID", "ID_INSTANCIA", "TITULO", "FECHA_INICIO", "FECHA_FIN"];
	$get_evento->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/evento/", function(){
		global $get_evento;
		$response = $get_evento->execute();
		print_r(json_encode($response));
	}, $entidad."_get_evento");

// ================ INSERT EVENTO ================
	$insert_evento = new InsertDBOperation("TBL_CALENDARIO_EVENTOS", ["TITULO", "FECHA_INICIO", "FECHA_FIN"]);
	$insert_evento->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/evento/", function(){
		global $insert_evento, $database, $INSTANCIA;
		$response = $insert_evento->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_evento");

// ================ UPDATE EVENTO ================
	$update_evento = new UpdateDBOperation("TBL_CALENDARIO_EVENTOS", ["TITULO", "FECHA_INICIO", "FECHA_FIN"], "ID");
	$router->map( 'PUT', "$entidad/evento/", function(){
		global $update_evento, $database;
		$response = $update_evento->execute();
		print_r(json_encode($response));
	}, $entidad."_update_evento");

// ================ DELETE EVENTO ================
	$del_evento = new UpdateDBOperation("TBL_CALENDARIO_EVENTOS", ["ARCHIVADO"], "ID");
	$router->map( 'PUT', "$entidad/evento/eliminar/", function(){
		global $del_evento, $database;
		$response = $del_evento->execute();
		print_r(json_encode($response));
	}, $entidad."_del_evento");

	?>