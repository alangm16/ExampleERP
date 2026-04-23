<?php

// =============== SERVICIOS STANDARD ==================

$entidad = "private/internship";

// =============== RECUPERAR LISTADO DE CERTIFICADOS ==================

$router->map( 'GET', "$entidad/buscar/certificado/", function(){
    global $database, $TOKEN, $INSTANCIA, $global_repopath;

    $response = array();
    $busqueda = $_REQUEST["b"];

    $pagina_solicitada = intval($_REQUEST['p']);
    $registros_por_pagina = 50;

    $offset = (($pagina_solicitada-1)*$registros_por_pagina);
    $limit = ($registros_por_pagina);

    $busqueda = "NOMBRE_INTERN LIKE '%$busqueda%' 
                OR HASH_VALIDACION LIKE '%$busqueda%'
                OR PERIODO LIKE '%$busqueda%'";

    $select = "*";

    $from = "TBL_CERTIFICADOS_VALIDACION";

    $where_to_count =  Medoo\Medoo::raw( "WHERE ($busqueda)
            AND TBL_CERTIFICADOS_VALIDACION.ID_INSTANCIA = $INSTANCIA 
            AND TBL_CERTIFICADOS_VALIDACION.ARCHIVADO = 0" );

    $where_to_select = Medoo\Medoo::raw( "WHERE ($busqueda)
            AND TBL_CERTIFICADOS_VALIDACION.ID_INSTANCIA = $INSTANCIA 
            AND TBL_CERTIFICADOS_VALIDACION.ARCHIVADO = 0 
            ORDER BY TBL_CERTIFICADOS_VALIDACION.ID DESC 
            LIMIT $limit OFFSET $offset" );

    $total = $database->count($from, "*", $where_to_count); 
    $results = $database->select($from, $select, $where_to_select); 

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;
    // $response["buscar"] = $busqueda;
    // $response["query"] = $database->last();

    print_r(json_encode($response));

}, $entidad."_search_certificados");


// =============== INSERTAR CERTIFICADO ==================

$router->map( 'POST', "$entidad/certificado/", function(){
	global $database, $INSTANCIA;

	$certificado = file_get_contents('php://input');
	$certificado = json_decode($certificado, true);
    $hash = md5(date("Ymd").$certificado["NOMBRE"]);
	
	$database->action(function($database) use (&$INSTANCIA, &$certificado,&$hash) {

		$response = array();
		
		$response["response"] = "success";
		$response["message"] = "Se creado correctamente un nuevo producto";

		$database->insert("TBL_CERTIFICADOS_VALIDACION", [
			"ID_INSTANCIA" => $INSTANCIA,
			"NOMBRE_INTERN" => $certificado["NOMBRE"],
			"EQUIPO" => $certificado["EQUIPO"],
			"PERIODO" => $certificado["PERIODO"],
			"HASH_VALIDACION" => $hash,
			"FECHA_CREACION" => $database->raw("CURRENT_TIMESTAMP")
		]);

		// Obtenemos el id del registro recién insertado
		$id_nuevo_producto = $database->id();

		// Si falla la sentencia SQL cancelamos toda la operación y regresamos un error
		if ($database->error()[2]) {
			$response["response"] = "error";
			$response["message"] = "Ocurrió un error al insertar el producto";
			$response["error"] = $database->error()[2];
			print_r(json_encode($response));
			return false;
		}
		$response["hash"] = $hash;
		
		print_r(json_encode($response)); 

	});

}, $entidad."insert_certificado");

// ================ GET SINGLE CERTIFICADO ================= 

$get_single_certificado = new GetByDBOperation("TBL_CERTIFICADOS_VALIDACION");
$get_single_certificado->columns ="*";
$get_single_certificado->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
$router->map( 'GET', "$entidad/certificado_by_id/", function(){
	global $get_single_certificado;
	$response = $get_single_certificado->execute();
	print_r(json_encode($response));
}, $entidad."_get_single_certificado");

// =============== ELIMINAR PRODUCTO ==================

$router->map( 'DELETE', "$entidad/certificado/", function(){
	global $database, $INSTANCIA;
	$database->action(function($database) use (&$INSTANCIA, &$producto) {
		$response = array();
		$response["response"] = "success";
		$response["message"] = "Se eliminó correctamente el producto";

		$database->update("TBL_CERTIFICADOS_VALIDACION",
							[
								"ARCHIVADO" => "1"
							],
							[
								"ID" => $_REQUEST["ID"]
							]
		);

		// Si falla la sentencia SQL cancelamos toda la operación y regresamos un error
		if ($database->error()[2]) {
			$response["response"] = "error";
			$response["message"] = "Ocurrió un error al eliminar el producto";
			$response["error"] = $database->error()[2];
			print_r(json_encode($response));
			return false;
		}
		
		print_r(json_encode($response)); 

	});

}, $entidad."delete_certificado");