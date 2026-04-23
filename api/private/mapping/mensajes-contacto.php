<?php

    // =============== RUTA DE SERVICIOS ==================

    $entidad = "private/mensajes-contacto";

// =================== GET MENSAJES CONTACTO ====================
$router->map( 'GET', "$entidad/get_mensajes_contacto/", function(){
	global $database, $INSTANCIA;

	$response = array();

	$codigo_error = "";
	$mensaje_error = "";

	$registros_por_pagina = isset($_REQUEST['registros_pagina']) ? intval($_REQUEST['registros_pagina']) : 20;
	$limit = null;

	if (isset($_REQUEST['p'])) 
	{
		$pagina_solicitada = intval($_REQUEST['p']);
		if ($pagina_solicitada < 1) $pagina_solicitada = 1;
		$offset = ($pagina_solicitada - 1) * $registros_por_pagina;
		$limit = [$offset, $registros_por_pagina];
	}

	$select = [
		"ID", "NOMBRE", "EMAIL", "TELEFONO", "MENSAJE", "FECHA_CREACION", "ORIGEN"
	];

	$from = "TBL_WEBSITE_MENSAJES_CONTACTO";

	$where = [
		"TBL_WEBSITE_MENSAJES_CONTACTO.ID_INSTANCIA" => $INSTANCIA
	];

	if ($limit !== null) 
	{
		$where["LIMIT"] = $limit;
	}

	if(isset($_REQUEST['origen']) && !empty($_REQUEST['origen'])) 
	{
		$where["ORIGEN"] = $_REQUEST['origen'];
	}

	if(isset($_REQUEST['busqueda']) && !empty($_REQUEST['busqueda'])) 
	{
		$busqueda = $_REQUEST['busqueda'];
		$where["OR"] = [
			"NOMBRE[~]" => $busqueda,
			"EMAIL[~]" => $busqueda
		];
	}

	$results = $database->select($from, $select, $where);

	$error_info = $database->error();
	if ($error_info[2]) 
	{
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
	}

	$where_count = [
		"TBL_WEBSITE_MENSAJES_CONTACTO.ID_INSTANCIA" => $INSTANCIA
	];

	if(isset($_REQUEST['origen']) && !empty($_REQUEST['origen'])) 
	{
		$where_count["ORIGEN"] = $_REQUEST['origen'];
	}

	if(isset($_REQUEST['busqueda']) && !empty($_REQUEST['busqueda'])) 
	{
		$busqueda = $_REQUEST['busqueda'];
		$where_count["OR"] = [
			"NOMBRE[~]" => $busqueda,
			"EMAIL[~]" => $busqueda
		];
	}

	$total = $database->count($from, "*", $where_count);

	$error_info = $database->error();
	if ($error_info[2]) {
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
	}

	$origenes_where_simple = [
		"TBL_WEBSITE_MENSAJES_CONTACTO.ID_INSTANCIA" => $INSTANCIA,
		"ORIGEN[!]" => null
	];
	$all_origenes = $database->select($from, ["ORIGEN"], $origenes_where_simple);
	
	$origenes = [];
	$seen = [];
	foreach($all_origenes as $row) 
	{
		if (!in_array($row["ORIGEN"], $seen)) 
		{
			$seen[] = $row["ORIGEN"];
			$origenes[] = ["ORIGEN" => $row["ORIGEN"]];
		}
	}

	if (!$mensaje_error) 
	{
		$response["response"] = "success";
		$response["data"] = $results;
		$response["total"] = $total;
		$response["origenes"] = $origenes;
	} 
	else 
	{
		$response["response"] = "error";           
		$response["title"] = "Error al obtener mensajes de contacto.";
		$response["message"] = ["No se pudieron obtener los mensajes: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
	}

	print_r(json_encode($response));

}, $entidad . "_get_mensajes_contacto");

// =================== GET MENSAJES CONTACTO ====================
$router->map( 'GET', "$entidad/get_registros_webinars/", function(){
	global $database, $INSTANCIA;

	$response = array();

	$pagina_solicitada = intval($_REQUEST['p']);
	$registros_por_pagina = 50;

	$limit = [((($pagina_solicitada-1)*$registros_por_pagina)), ($registros_por_pagina)];

	$select = [
		"ID", "NOMBRE", "EMAIL", "TELEFONO", "FECHA_CREACION"
		];

	$from = "TBL_KUBOTIX_CRM_LEADS";

	$where = [
				"TBL_KUBOTIX_CRM_LEADS.ID_INSTANCIA" => $INSTANCIA, 
				"LIMIT" => $limit
			];
	/* $where["ORDER"] = ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "DESC"]; */

	$results = $database->select($from, $select, $where);
	unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados
	$total = $database->count($from, "*" ,$where);


	$response["response"] = "ok";
	$response["data"] = $results;
	$response["total"] = $total;

	print_r(json_encode($response));

}, $entidad . "_get_registros_webinars");

?>