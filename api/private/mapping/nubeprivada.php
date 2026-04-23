<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/nubeprivada";



// ================ GET CARPETAS Y ARCHIVOS BY PADRE ID ================= 
	$get_archivos_por_padre = new GetDBOperation("TBL_NUBEPRIVADA_ARCHIVOS");
	$get_archivos_por_padre->columns = ["ID", "TIPO", "NOMBRE", "PESO", "FECHA_ACTUALIZACION", "FILENAME"];
	$get_archivos_por_padre->where = ["TBL_NUBEPRIVADA_ARCHIVOS.ID_INSTANCIA" => $INSTANCIA, 
										"ID_PADRE" => $_REQUEST["padre"],
										"ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/archivos/", function(){
		global $get_archivos_por_padre;
		$response = $get_archivos_por_padre->execute();
		print_r(json_encode($response));
	}, $entidad."_get_archivos_por_padre");


// ================ GET CARPETAS en ROOT ================= 
	$get_carpetas_nivel_zero = new GetDBOperation("TBL_NUBEPRIVADA_ARCHIVOS");
	$get_carpetas_nivel_zero->columns = ["ID", "TIPO", "NOMBRE", "PESO", "FECHA_ACTUALIZACION", "FILENAME", "OWNER"];
	$get_carpetas_nivel_zero->join = ["[><]TBL_NUBEPRIVADA_PERMISOS" => ["ID" => "ID_CARPETA", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_carpetas_nivel_zero->where = ["TBL_NUBEPRIVADA_ARCHIVOS.ID_INSTANCIA" => $INSTANCIA, 
										"ID_PADRE" => $_REQUEST["padre"], 
										"TBL_NUBEPRIVADA_PERMISOS.ID_USUARIO" => $USUARIO,
									"ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/archivos/carpetas/root/", function(){
		global $get_carpetas_nivel_zero;
		$response = $get_carpetas_nivel_zero->execute();
		print_r(json_encode($response));
	}, $entidad."_get_carpetas_nivel_zero");


// ================ GET SINGLE CARPETA ================= 

	$get_single_carpeta = new GetByDBOperation("TBL_NUBEPRIVADA_ARCHIVOS");
	$get_single_carpeta->columns = ["ID", "TIPO", "NOMBRE", "PESO", "FECHA_ACTUALIZACION", "OWNER"];
	$get_single_carpeta->join = ["[><]TBL_NUBEPRIVADA_PERMISOS" => ["ID" => "ID_CARPETA", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_single_carpeta->where = ["TBL_NUBEPRIVADA_ARCHIVOS.ID_INSTANCIA" => $INSTANCIA, 
										"TBL_NUBEPRIVADA_PERMISOS.ID_USUARIO" => $USUARIO,
										"TBL_NUBEPRIVADA_ARCHIVOS.ID" => $_REQUEST["carpeta"],
									];
	$router->map( 'GET', "$entidad/carpeta/", function(){
		global $get_single_carpeta;
		$response = $get_single_carpeta->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_carpeta");


// ================ GET PERMISOS DE USUARIO ARRAY ================= 
	$get_permisos_usuario_array = new GetDBOperation("TBL_NUBEPRIVADA_PERMISOS");
	$get_permisos_usuario_array->columns = "ID_USUARIO";
	$get_permisos_usuario_array->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CARPETA" => $_REQUEST["carpeta"]];
	$router->map( 'GET', "$entidad/permisos/byusuario/array/", function(){
		global $get_permisos_usuario_array;
		$response = $get_permisos_usuario_array->execute();
		print_r(json_encode($response));
	}, $entidad."get_permisos_usuario_array");




// ================ INSERT PERMISOS ================= 
	$insert_permisos_archivos = new InsertDBOperation("TBL_NUBEPRIVADA_PERMISOS", ["ID_CARPETA", "ID_USUARIO"]);
	$insert_permisos_archivos->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/permisos/", function(){
		global $insert_permisos_archivos;
		$response = $insert_permisos_archivos->execute();
		$response["message"] = "Permiso agregado";
		print_r(json_encode($response));
	}, $entidad."_insert_permisos_archivos");


// ================ DELETE ARCHIVO/CARPETA ================= 
	$router->map( 'DELETE', "$entidad/archivo/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->update(
			"TBL_NUBEPRIVADA_ARCHIVOS", // FROM
			["ARCHIVADO" => 1],
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,"ID"=>$objeto->ID_ARCHIVO]] //WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_archivo");


// ================ DELETE PERMISOS ================= 
	$router->map( 'DELETE', "$entidad/permisos/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->delete(
			"TBL_NUBEPRIVADA_PERMISOS", // FROM
			["AND" => ["ID_CARPETA"=>$objeto->ID_CARPETA,"ID_USUARIO"=>$objeto->ID_USUARIO,"ID_INSTANCIA"=>$INSTANCIA]] //WHERE
		);

		// $response["data"] = $database->last();
		$response["message"] = "Permiso eliminado";
		print_r(json_encode($response));

	}, $entidad."_delete_permisos_archivos");





// ================ GET MAPA DE CARPETAS BY PADRE ID ================= 
	$router->map( 'GET', "$entidad/archivos/mapa/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$id = $_REQUEST["archivo"];

		$response["response"] = "success";
		$response["message"] = "Datos Obtenidos";
		$response["data"] = [];

		$archivo_original = $data = $database->get(  
			"TBL_NUBEPRIVADA_ARCHIVOS", // FROM
			["ID", "ID_PADRE", "TIPO", "NOMBRE", "NIVEL"], // SELECT
			[
				"AND" => ["ID_INSTANCIA"=>$INSTANCIA,
						"ID"=>$id,
						]
					] //WHERE
		);

		$id_padre = $archivo_original["ID_PADRE"];

		$contador = 0;
		while ($id_padre or $contador > 10) {
			$data = $database->get(
				"TBL_NUBEPRIVADA_ARCHIVOS", // FROM
				["ID", "ID_PADRE", "TIPO", "NOMBRE"],
				[
					"AND" => ["ID_INSTANCIA"=>$INSTANCIA,
							"ID"=>$id_padre,
							]
						] //WHERE
			);
			// print_r($data);
			array_unshift($response["data"], $data);
			$contador = $contador + 1;
			$id_padre = $data["ID_PADRE"];
		}

		

		// print_r($archivo_original);
		array_push($response["data"], $archivo_original);
		print_r(json_encode($response));

	}, $entidad."get_mapa_archivos");



// ================ INSERT CARPETA-ARCHIVO ================= 
	$insert_carpeta_archivo = new InsertDBOperation("TBL_NUBEPRIVADA_ARCHIVOS", ["ID_PADRE", "NIVEL", "TIPO", "NOMBRE", "PESO"]);
	$insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/archivos/", function(){
		global $insert_carpeta_archivo, $database, $USUARIO, $INSTANCIA;
		$response = $insert_carpeta_archivo->execute();
		
		$objeto = json_decode(file_get_contents("php://input")); 
		if ($objeto->NIVEL == '0' && $objeto->TIPO == 'carpeta') {
			$id_carpeta = $response["id"];
		}
		$database->insert("TBL_NUBEPRIVADA_PERMISOS", ["ID_INSTANCIA"=>$INSTANCIA, 
														"ID_USUARIO"=>$USUARIO,
														"ID_CARPETA"=>$id_carpeta,
														"OWNER"=>1]);
		
		print_r(json_encode($response));
	}, $entidad."_insert_carpeta_archivo");


// ================ UPDATE CARPETA-ARCHIVO (nombre y peso) ================= 
	$update_carpeta_archivo = new UpdateDBOperation("TBL_NUBEPRIVADA_ARCHIVOS", ["NOMBRE", "PESO"], "ID");
	$router->map( 'PUT', "$entidad/archivos/", function(){
		global $update_carpeta_archivo;
		$response = $update_carpeta_archivo->execute();
		print_r(json_encode($response));
	}, $entidad."_update_carpeta_archivo");


?>