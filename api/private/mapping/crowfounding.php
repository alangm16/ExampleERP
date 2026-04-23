<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/crowfounding";  

// ================ GET ALL PROYECTOS ================= 
	$get_crowfounding_proyectos = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS");
	$get_crowfounding_proyectos->columns = "*";
	$get_crowfounding_proyectos->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyectos/", function(){
		global $get_crowfounding_proyectos;
		$response = $get_crowfounding_proyectos->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_proyectos");

// =================== GET PROYECTO BY ID =================== 
	$get_crowfounding_proyecto = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS");
	$get_crowfounding_proyecto->columns = "*";
	$get_crowfounding_proyecto->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyecto/", function(){
		global $get_crowfounding_proyecto;
		$response = $get_crowfounding_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_proyecto");

// ================ GET ALL FOTOS DE PROYECTO ================= 
	$get_crowfounding_fotos_proyecto = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS");
	$get_crowfounding_fotos_proyecto->columns = ["ID", "IMAGEN", "ORDEN"];
	$get_crowfounding_fotos_proyecto->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"] ,"ARCHIVADO" => 0],
										 "ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/proyecto/fotos/", function(){
		global $get_crowfounding_fotos_proyecto;
		$response = $get_crowfounding_fotos_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_fotos_proyecto");

// =================== GET ALL INVERSIONISTAS IN PROYECTO =================== 
	$get_crowfounding_inversionistas_in_project = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS");
	$get_crowfounding_inversionistas_in_project->columns = ["TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID(ID_INVERSIONISTA)","ID_USUARIO_PUBLICO","NOMBRE","ACTIVO","TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID(ID_PROYECTO_INVERSIONISTA)","MONTO_INVERTIDO","DEUDA","CAPITAL","FECHA_INVERSION", "FECHA_INVERSION_FIN","GANANCIA","VAL_DEUDA","VAL_CAPITAL", "TASA_ANUAL", "TIR_ESTIMADA", "PAGO_INTERESES"];
	$get_crowfounding_inversionistas_in_project->join = ["[><]TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA" => ["ID" => "ID_INVERSIONISTA"]];
	$get_crowfounding_inversionistas_in_project->where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/inversionistas_in_project/", function(){
		global $get_crowfounding_inversionistas_in_project;
		$response = $get_crowfounding_inversionistas_in_project->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_inversionistas_in_project");

// =================== GET ALL PAGOS PROYECTO INVERSIONISTA =================== 
	$get_crowfounding_pagos_proyecto_inver = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS");
	$get_crowfounding_pagos_proyecto_inver->columns = "*";
	$get_crowfounding_pagos_proyecto_inver->where = ["ID_PROYECTO_INVERSIONISTA" => $_REQUEST["proyecto_inversionista"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ORDER" => ["FECHA_CREACION" => "DESC"]];
	$router->map( 'GET', "$entidad/proyecto/inversionista/pagos/", function() {
		global $get_crowfounding_pagos_proyecto_inver, $database, $INSTANCIA;
		$response = $get_crowfounding_pagos_proyecto_inver->execute();
		if($response["response"] == "success") {
		   $response["total_pagos"] = $database->sum("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS", "PAGO", ["ID_PROYECTO_INVERSIONISTA" => $_REQUEST["proyecto_inversionista"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
		}
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_pagos_proyecto_inver");

// =================== DELETE PAGO PROYECTO INVERSIONISTA ===================
	$router->map( 'DELETE', "$entidad/proyecto/inversionista/pago/", function() {
		global $database, $INSTANCIA;
		$response = ['response' => 'success', 'message' => 'Datos eliminado(s)'];
		$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS",
			["ARCHIVADO" => 1], 
			["ID" => $_REQUEST['id'], "ID_INSTANCIA" => $INSTANCIA]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_delete_proyecto_inversionista_pago");

// =================== INSERT PAGO PROYECTO INVERSIONISTA =================== 
	$insert_crowfounding_pago_proyecto_inver = new InsertDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS", ["ID_PROYECTO_INVERSIONISTA", "PAGO", "IVA", "IVA_RETENIDO", "ISR_RETENIDO", "TIPO_PAGO"]);
	$insert_crowfounding_pago_proyecto_inver->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_crowfounding_pago_proyecto_inver->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/proyecto/inversionista/pago/", function() {
		global $insert_crowfounding_pago_proyecto_inver;
		$response = $insert_crowfounding_pago_proyecto_inver->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_crowfounding_pago_proyecto_inver");

// =================== GET ALL INVERSIONISTAS NOT IN PROYECTO =================== 
	$router->map( 'GET', "$entidad/inversionistas_not_in_project/", function(){

		global $database, $INSTANCIA;

		$response = ["response" => "success", "message" => "Datos obtenidos"];
		$data = [];
		$idsInversionista = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA","ID_INVERSIONISTA",["ID_PROYECTO" => $_REQUEST["proyecto"], "ARCHIVADO" => 0]);
		$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
		if(count($idsInversionista) > 0) {
			$where = array_merge($where, ["ID[!]" => $idsInversionista]);
		}
		$data = $database->select("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS","*", $where);
		$response["data"] = $data;
		print_r(json_encode($response));

	}, $entidad."_inversionistas_not_in_project");

// ================ GET ALL PROYECTOS BY INVERSIONISTA ================= 
	$get_crowfounding_proyectos_by_user = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS");
	$get_crowfounding_proyectos_by_user->join = ["[><]TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA" => ["ID" => "ID_PROYECTO"]];
	$get_crowfounding_proyectos_by_user->columns = "*";
	$get_crowfounding_proyectos_by_user->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ID_INVERSIONISTA"=>$_REQUEST["user"]];
	$router->map( 'GET', "$entidad/proyectos_by_user/", function(){
		global $get_crowfounding_proyectos_by_user;
		$response = $get_crowfounding_proyectos_by_user->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_proyectos_by_user");
		
// ================ UPLOAD FOTOS A PROYECTO ================= 
	$router->map( 'POST', "$entidad/proyecto/fotos/upload/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$output_dir = $global_repopath."/public/foto_proyecto";

		if (!file_exists($output_dir)) {
		    mkdir($output_dir, 0755, true);
		}
		
		if(!empty($_FILES))
		{
			$ret = array();
			$response= array();
			
			
			$error =$_FILES["file"]["error"];
			//You need to handle  both cases
			//If Any browser does not support serializing of multiple files using FormData() 
			if(!is_array($_FILES["file"]["name"])) //single file
			{
				$ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
		 	 	$fileName = md5(date("YmdHis") . $_FILES["file"]["name"]).".".$ext;
		 		$moved = move_uploaded_file($_FILES["file"]["tmp_name"],$output_dir."/".$fileName);
		 		$orden_max = $database->max("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", "ORDEN",
										["ID_INSTANCIA"=>$INSTANCIA, 
										"ID_PROYECTO"=>$_POST["id_proyecto"]]
									);
		 		if ($moved) {

		 			print_r($_POST["padre"]);
					$insert_carpeta_archivo = new InsertDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", []);
					$insert_carpeta_archivo->add_external_value("ID_PROYECTO", $_POST["id_proyecto"]);
					$insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
					$insert_carpeta_archivo->add_external_value("IMAGEN", $fileName);
					$insert_carpeta_archivo->add_external_value("ORDEN", $orden_max+1);
					
					$response = $insert_carpeta_archivo->execute();

		 			$response["response"] = "ok";
			    	$response["message"] = "El archivo se ha guardado correctamente";
					$response["filename"] = $fileName;
				  	echo json_encode($response);
		 		}
		    	else{
		    		$response["response"] = "error";
			    	$response["message"] = "No se guardó el archivo";
			    	$response["error"] = $error;
				  	echo json_encode($response);
		    	}
			}
			else  //Multiple files, file[]
			{
				$response["response"] = "error";
				$response["message"] = "No se aceptan multiples archivos";
				$response["error"] = $error;
			  	echo json_encode($response);
				die();
			
			}
		   
		 }
	}, $entidad."upload_fotos_proyecto");

// ================ MOVER FOTO DE PROYECTO ================= 
	$router->map( 'PUT', "$entidad/proyecto/foto/mover/", function(){
		global $database, $INSTANCIA;


		$registro_actual = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", "*", ["ID"=>$_REQUEST["foto"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", "ORDEN",
										["ID_INSTANCIA"=>$registro_actual["ID_INSTANCIA"], 
										"ID_PROYECTO"=>$registro_actual["ID_PROYECTO"]]
									);
		if ($_REQUEST["pos"] == "izquierda") {
			$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "ORDEN"=>$registro_actual["ORDEN"]-1]);	
			$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]-1], ["ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "ID"=>$registro_actual["ID"]]);	
		}

		if ($_REQUEST["pos"] == "derecha") {
			$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "ORDEN"=>$registro_actual["ORDEN"]+1]);
			$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]+1], ["ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "ID"=>$registro_actual["ID"]]);	
		}

		print_r(json_encode($registro_actual));

	}, $entidad."_mover_proyecto_foto");

// ================ UPDATE ORDEN FOTOS PROYECTOS ================= 
	// EL servicio actualizara el orden de las fotos de los proyectos de acuerdo al proyecto y al id 
	$router->map( 'PUT', "$entidad/fotos_proyecto/orden/", function() {
		global $database, $INSTANCIA, $response, $proyectos_id, $USUARIO;
		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
		$proyectos_id = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", ['ID_PROYECTO' => Medoo\Medoo::raw('DISTINCT(ID_PROYECTO)')], ["ID_INSTANCIA" => $INSTANCIA, "ORDER" => ["ID_PROYECTO" => "ASC"]]);
		$database->action(function($database) {
			global $INSTANCIA, $response, $proyectos_id, $USUARIO;
			$error = false;			
			foreach ($proyectos_id as $key1 => $proyecto_id) {
				$fotos_proyecto_id = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $proyecto_id["ID_PROYECTO"], "ORDER" => ["ID" => "ASC"]]);
				foreach ($fotos_proyecto_id as $key2 => $foto_proyecto_id) {
					$orden = $key2 + 1;
					$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", ["ORDEN" => $orden, "USUARIO_ACTUALIZACION" => $USUARIO],["ID" => $foto_proyecto_id,"ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $proyecto_id["ID_PROYECTO"]]);
					if ($database->error()[1] > 0) {
						$response = ["response"=>"error", "message"=>$database->error()[2]];
						$error = true;
						break;
					}
				}
			}
			if($error) {
				return false;
			}
		});
		print_r(json_encode($response));
	}, $entidad."_update_fotos_proyecto_orden");

// =================== INSERT PROYECTO ===================
	$insert_crowfounding_proyecto = new InsertDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS",["NOMBRE", "IMAGEN_PRINCIPAL","PERMALINK", "DESCRIPCION", "INVERSION_TOTAL", "PLAZO_ESTIMADO", "CAMPANIA_ESTIMADO_INI", "CAMPANIA_ESTIMADO_FIN", "CARACTERISTICAS", "ACTUALIZACIONES", "COMENTARIOS", "DEUDA", "CAPITAL", "MESES"]);
	$insert_crowfounding_proyecto->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/proyecto/", function(){
		global $insert_crowfounding_proyecto, $database, $INSTANCIA;
		$response = $insert_crowfounding_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_crowfounding_proyecto");

// =================== INSERT INVERSIONISTA ===================
	$insert_crowfounding_inversionista = new InsertDBOperation("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",["ID_USUARIO_PUBLICO", "NOMBRE"]);
	$insert_crowfounding_inversionista->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/inversionista/", function(){
		global $insert_crowfounding_inversionista, $database, $INSTANCIA;
		$response = $insert_crowfounding_inversionista->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_crowfounding_inversionista");

// =================== GET SINGLE PROYECTO-INVERSIONISTA ===================
	$get_inversionista_in_project = new GetByDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA");
	$get_inversionista_in_project->columns = "*";
	$get_inversionista_in_project->where = ["ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/inv_in_project/", function(){
		global $get_inversionista_in_project;
		$response = $get_inversionista_in_project->execute();
		print_r(json_encode($response));
	}, $entidad."_get_inversionista_in_project");

// =================== INSERT INVERSIONISTA IN PROYECTO ===================
	$insert_inversionista_in_project = new InsertDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", ["ID_PROYECTO", "ID_INVERSIONISTA", "MONTO_INVERTIDO", "DEUDA", "CAPITAL","FECHA_INVERSION", "FECHA_INVERSION_FIN","VAL_DEUDA", "VAL_CAPITAL", "TASA_ANUAL", "TIR_ESTIMADA", "PAGO_INTERESES"]);
	$router->map( 'POST', "$entidad/inv_in_project/", function(){
		global $insert_inversionista_in_project;
		$response = $insert_inversionista_in_project->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_inversionista_in_project");

// =================== UPDATE INVERSIONISTA IN PROYECTO ===================
	$update_inversionista_in_project = new UpdateDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", ["DEUDA", "VAL_DEUDA", "MONTO_INVERTIDO", "CAPITAL", "VAL_CAPITAL","FECHA_INVERSION", "FECHA_INVERSION_FIN", "TASA_ANUAL", "TIR_ESTIMADA", "PAGO_INTERESES"], "ID");
	$router->map( 'PUT', "$entidad/inv_in_project/", function() {
		global $update_inversionista_in_project;
		$response = $update_inversionista_in_project->execute();
		print_r(json_encode($response));
	}, $entidad."_update_inversionista_in_project");

// =================== DELETE INVERSIONISTA IN PROYECTO ===================
	$router->map( 'DELETE', "$entidad/inv_in_project/", function() {
		global $database;
		$response = ['response' => 'success', 'message' => 'Datos eliminado(s)'];
		$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA",
			["ARCHIVADO" => 1], 
			["ID" => $_REQUEST['id']]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_delete_inversionista_in_project");

// =================== UPDATE PROYECTO =================== 
	$update_crowfounding_proyecto = new UpdateDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS", ["NOMBRE", "IMAGEN_PRINCIPAL","PERMALINK", "DESCRIPCION", "INVERSION_TOTAL", "PLAZO_ESTIMADO","CAMPANIA_ESTIMADO_INI", "CAMPANIA_ESTIMADO_FIN", "CARACTERISTICAS", "ACTUALIZACIONES", "COMENTARIOS", "ACTIVO", "CAPITAL_RECAUDADO", "INVERSIONISTAS_ENLISTADOS", "DEUDA", "CAPITAL", "MESES"], "ID");
	$router->map( 'PUT', "$entidad/proyecto/", function(){
		global $update_crowfounding_proyecto, $database;
		$response = $update_crowfounding_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."_update_crowfounding_proyecto"); 

// =================== UPDATE INVERSIONISTA =================== 
	$update_crowfounding_inversionista = new UpdateDBOperation("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS", ["NOMBRE"], "ID_USUARIO_PUBLICO");
	$router->map( 'PUT', "$entidad/inversionista/", function(){
		global $update_crowfounding_inversionista, $database;
		$response = $update_crowfounding_inversionista->execute();
		print_r(json_encode($response));
	}, $entidad."_update_crowfounding_inversionista"); 

// =================== DELETE PROYECTO =================== 
		$router->map( 'DELETE', "$entidad/proyecto/", function(){

		global $database;

		$id_proyecto = $_REQUEST["proyecto"];
		$response = array("response"=>"success"); 
		$data = $database->delete(
			"TBL_CUSTOM_CROWFOUNDING_PROYECTOS", // FROM
			["ID"=>$id_proyecto] //WHERE
		);
		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_proyecto");

// ================== DELETE FOTO_PROYECTO =======================
	$router->map( 'PUT', "$entidad/proyecto/foto/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$id_foto	= 	$_REQUEST["foto"];
		$response 	= 	array("response"=>"success"); 
		$registro_select = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", "*", ["ID"=>$_REQUEST["foto"]]);

		// Recorrer -1 el ORDEN de todos los registros posteriores al registro seleccionado
		$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", 
			["ORDEN[-]"=>1], 
			["ORDEN[>]"=>$registro_select["ORDEN"],  "ID_PROYECTO"=>$registro_select["ID_PROYECTO"]]
		);

		$data = $database->update(
			"TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS", // FROM
			["ORDEN"=>0,"ARCHIVADO"=>1],
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,"ID"=>$id_foto]] //WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_update_foto_proyecto");

// ================ GET ALL ARCHIVOS DE PROYECTO ================= 
	$get_crowfounding_proyecto_archivos = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS");
	$get_crowfounding_proyecto_archivos->columns = ["ID", "TITULO", "DESCRIPCION", "ARCHIVO"];
	$get_crowfounding_proyecto_archivos->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"], "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyecto/archivos/", function() {
		global $get_crowfounding_proyecto_archivos;
		$response = $get_crowfounding_proyecto_archivos->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_archivos");

// ================ GET SINGLE ARCHIVOS DE PROYECTO ================= 
	$get_crowfounding_proyecto_archivo = new GetByDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS");
	$get_crowfounding_proyecto_archivo->columns = ["ID", "TITULO", "DESCRIPCION", "ARCHIVO"];
	$get_crowfounding_proyecto_archivo->where = ["ID" => $_REQUEST["archivo"], "ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"], "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyecto/archivo/", function() {
		global $get_crowfounding_proyecto_archivo;
		$response = $get_crowfounding_proyecto_archivo->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_archivo");

// ================ INSERT ARCHIVO DE PROYECTO ================= 
	$insert_crowfounding_proyecto_archivo = new InsertDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS", ["TITULO", "DESCRIPCION", "ARCHIVO"]);
	$insert_crowfounding_proyecto_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_crowfounding_proyecto_archivo->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/proyecto/archivo/", function() {
		global $insert_crowfounding_proyecto_archivo;
		$response = $insert_crowfounding_proyecto_archivo->execute();
		print_r(json_encode($response));
	}, $entidad."insert_crowfounding_proyecto_archivo");

// ================ UPDATE NOTICIA DE PROYECTO ================= 
	$update_crowfounding_proyecto_archivo = new UpdateDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS", ["TITULO", "DESCRIPCION", "ARCHIVO"], "ID");
	$update_crowfounding_proyecto_archivo->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/proyecto/archivo/", function() {
		global $update_crowfounding_proyecto_archivo;
		$response = $update_crowfounding_proyecto_archivo->execute();
		print_r(json_encode($response));
	}, $entidad."update_crowfounding_proyecto_archivo");

// ================ DELETE NOTICIA DE PROYECTO ================= 
	$router->map( 'DELETE', "$entidad/proyecto/archivo/", function() {
		global $database, $USUARIO, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Registro(s) Actualizado(s)"];
		$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS", 
			[
				"ACTIVO" => 0,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PROYECTO" => $_REQUEST["proyecto"],
				"ID" => $_REQUEST["archivo"]
			]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."delete_crowfounding_proyecto_archivo");

// ================ GET ALL NOTICIAS DE PROYECTO ================= 
	$get_crowfounding_proyecto_noticias = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_NOTICIAS");
	$get_crowfounding_proyecto_noticias->columns = ["ID", "TITULO", "DESCRIPCION", "IMAGEN"];
	$get_crowfounding_proyecto_noticias->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"], "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyecto/noticias/", function() {
		global $get_crowfounding_proyecto_noticias;
		$response = $get_crowfounding_proyecto_noticias->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_noticias");

// ================ GET SINGLE NOTICIAS DE PROYECTO ================= 
	$get_crowfounding_proyecto_noticia = new GetByDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_NOTICIAS");
	$get_crowfounding_proyecto_noticia->columns = ["ID", "TITULO","FECHA_CREACION", "DESCRIPCION", "IMAGEN"];
	$get_crowfounding_proyecto_noticia->where = ["ID" => $_REQUEST["noticia"], "ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"], "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyecto/noticia/", function() {
		global $get_crowfounding_proyecto_noticia;
		$response = $get_crowfounding_proyecto_noticia->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_noticia");

// ================ INSERT NOTICIA DE PROYECTO ================= 
	$insert_crowfounding_proyecto_noticia = new InsertDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_NOTICIAS", ["TITULO", "DESCRIPCION", "IMAGEN"]);
	$insert_crowfounding_proyecto_noticia->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_crowfounding_proyecto_noticia->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/proyecto/noticia/", function() {
		global $insert_crowfounding_proyecto_noticia;
		$response = $insert_crowfounding_proyecto_noticia->execute();
		print_r(json_encode($response));
	}, $entidad."insert_crowfounding_proyecto_noticia");

// ================ UPDATE NOTICIA DE PROYECTO ================= 
	$update_crowfounding_proyecto_noticia = new UpdateDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_NOTICIAS", ["TITULO", "DESCRIPCION", "IMAGEN"], "ID");
	$update_crowfounding_proyecto_noticia->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/proyecto/noticia/", function() {
		global $update_crowfounding_proyecto_noticia;
		$response = $update_crowfounding_proyecto_noticia->execute();
		print_r(json_encode($response));
	}, $entidad."update_crowfounding_proyecto_noticia");

// ================ DELETE NOTICIA DE PROYECTO ================= 
	$router->map( 'DELETE', "$entidad/proyecto/noticia/", function() {
		global $database, $USUARIO, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Registro(s) Actualizado(s)"];
		$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_NOTICIAS", 
			[
				"ACTIVO" => 0,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $_REQUEST["noticia"],
				"ID_PROYECTO" => $_REQUEST["proyecto"]
			]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."_delete_crowfounding_proyecto_noticia");

// ================ GET INFO PROYECTO-INVERSIONISTA BY ID ================= 
	$get_crowfounding_info_proyecto_inversionista_by_id = new GetByDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA");
	$get_crowfounding_info_proyecto_inversionista_by_id->join = ["[><]TBL_CUSTOM_CROWFOUNDING_PROYECTOS" => ["ID_PROYECTO" => "ID"], "[><]TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS" => ["ID_INVERSIONISTA" => "ID"]];
	$get_crowfounding_info_proyecto_inversionista_by_id->columns = ["TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID", "TBL_CUSTOM_CROWFOUNDING_PROYECTOS.NOMBRE(NOMBRE_PROYECTO)", "TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS.NOMBRE(NOMBRE_INVERSIONISTA)"];
	$get_crowfounding_info_proyecto_inversionista_by_id->where = ["TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID" => $_REQUEST['proyecto_inversionista']];
	$router->map( 'GET', "$entidad/proyecto_inversionista/", function(){
		global $get_crowfounding_info_proyecto_inversionista_by_id;
		$response = $get_crowfounding_info_proyecto_inversionista_by_id->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_info_proyecto_inversionista_by_id");

// ================ GET ALL ARCHIVOS DE PROYECTO-INVERSIONISTA ================= 
	$get_crowfounding_proyecto_inversionista_archivos = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS");
	$get_crowfounding_proyecto_inversionista_archivos->columns = ["ID", "TITULO", "DESCRIPCION", "ARCHIVO", "FECHA_CREACION"];
	$get_crowfounding_proyecto_inversionista_archivos->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO_INVERSIONISTA" => $_REQUEST["proyecto_inversionista"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/proyecto/inversionista/archivos/", function() {
		global $get_crowfounding_proyecto_inversionista_archivos;
		$response = $get_crowfounding_proyecto_inversionista_archivos->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_inversionista_archivos");

// ================ GET SINGLE ARCHIVOS DE PROYECTO-INVERSIONISTA ================= 
	$get_crowfounding_proyecto_inversionista_archivo = new GetByDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS");
	$get_crowfounding_proyecto_inversionista_archivo->columns = ["ID", "TITULO", "DESCRIPCION", "ARCHIVO"];
	$get_crowfounding_proyecto_inversionista_archivo->where = ["ID" => $_REQUEST["archivo"], "ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO_INVERSIONISTA" => $_REQUEST["proyecto_inversionista"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/proyecto/inversionista/archivo/", function() {
		global $get_crowfounding_proyecto_inversionista_archivo;
		$response = $get_crowfounding_proyecto_inversionista_archivo->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_inversionista_archivo");

// ================ INSERT ARCHIVO DE PROYECTO-INVERSIONISTA ================= 
	$insert_crowfounding_proyecto_inversionista_archivo = new InsertDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS", ["TITULO", "DESCRIPCION", "ARCHIVO"]);
	$insert_crowfounding_proyecto_inversionista_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_crowfounding_proyecto_inversionista_archivo->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/proyecto/inversionista/archivo/", function() {
		global $insert_crowfounding_proyecto_inversionista_archivo;
		$response = $insert_crowfounding_proyecto_inversionista_archivo->execute();
		print_r(json_encode($response));
	}, $entidad."insert_crowfounding_proyecto_inversionista_archivo");

// ================ UPDATE NOTICIA DE PROYECTO-INVERSIONISTA ================= 
	$update_crowfounding_proyecto_inversionista_archivo = new UpdateDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS", ["TITULO", "DESCRIPCION", "ARCHIVO"], "ID");
	$update_crowfounding_proyecto_inversionista_archivo->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/proyecto/inversionista/archivo/", function() {
		global $update_crowfounding_proyecto_inversionista_archivo;
		$response = $update_crowfounding_proyecto_inversionista_archivo->execute();
		print_r(json_encode($response));
	}, $entidad."update_crowfounding_proyecto_inversionista_archivo");

// ================ DELETE NOTICIA DE PROYECTO-INVERSIONISTA ================= 
	$router->map( 'PUT', "$entidad/proyecto/inversionista/archivar/archivo/", function() {
		global $database, $USUARIO, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Registro(s) Actualizado(ss)"];
		$database->update("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS", 
			[
				"ARCHIVADO" => 1,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PROYECTO_INVERSIONISTA" => $_REQUEST["proyecto_inversionista"],
				"ID" => $_REQUEST["archivo"]
			]);
		$response['last'] = $database->last();
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
		}
		print_r(json_encode($response));
	}, $entidad."delete_crowfounding_proyecto_inversionista_archivo");
// ================ GET ALL NOTICIAS ================= 
	$get_crowfounding_noticias = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_NOTICIAS");
	$get_crowfounding_noticias->columns = "*";
	$get_crowfounding_noticias->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/noticias/", function(){
		global $get_crowfounding_noticias;
		$response = $get_crowfounding_noticias->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_noticias");

// =================== INSERT NOTICIA ===================
	$insert_crowfounding_noticia = new InsertDBOperation("TBL_CUSTOM_CROWFOUNDING_NOTICIAS",["IMAGEN", "TITULO","DESCRIPCION"]);
	$insert_crowfounding_noticia->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/noticia/", function(){
		global $insert_crowfounding_noticia, $database, $INSTANCIA;
		$response = $insert_crowfounding_noticia->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_crowfounding_noticia");

// =================== DELETE NOTICIA =================== 
		$router->map( 'PUT', "$entidad/noticia/archivado/", function(){

		global $database;

		$ID = $_REQUEST["noticia"];
		$response = array("response"=>"success"); 
		$data = $database->update(
			"TBL_CUSTOM_CROWFOUNDING_NOTICIAS", ["ARCHIVADO"=>1],
			["ID"=>$ID]
		);
		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_noticia");

// =================== GET NOTICIA BY ID =================== 
	$get_crowfounding_noticia = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_NOTICIAS");
	$get_crowfounding_noticia->columns = "*";
	$get_crowfounding_noticia->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/noticia/buscar/", function(){
		global $get_crowfounding_noticia;
		$response = $get_crowfounding_noticia->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_noticia_id");

// ================ UPDATE NOTICIA ================= 
	$update_crowfounding_noticia = new UpdateDBOperation("TBL_CUSTOM_CROWFOUNDING_NOTICIAS", ["IMAGEN","TITULO", "DESCRIPCION",], "ID");
	$update_crowfounding_noticia->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/noticia/editar/", function() {
		global $update_crowfounding_noticia;
		$response = $update_crowfounding_noticia->execute();
		print_r(json_encode($response));
	}, $entidad."update_crowfounding_noticia_id");


	// =================== GET ALL INVERSIONISTAS =================== 
	$get_crowfounding_inversionistas= new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS");
	$get_crowfounding_inversionistas->columns = "*";
	$get_crowfounding_inversionistas->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/inversionistas/", function(){
		global $get_crowfounding_inversionistas;

		$response = $get_crowfounding_inversionistas->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_crowfounding_inversionistas");

	// =================== GET SINGLE INVERSIONISTA =================== 
	$get_crowfounding_inversionista= new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS");
	$get_crowfounding_inversionista->columns = "*";
	$get_crowfounding_inversionista->where = ["AND"=>["ID"=> $_REQUEST["ID"],"ACTIVO" => 1]];
	$router->map( 'GET', "$entidad/inversionista/", function(){
		global $get_crowfounding_inversionista;
		$response = $get_crowfounding_inversionista->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_crowfounding_inversionista");

	//=================== UPDATE FULL INVERSIONISTA =================== 
	$update_crowfounding_inversionista_editar = new UpdateDBOperation("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS", ["NOMBRE", "APELLIDOS", "TELEFONO", "GENERO", "FECHA_DE_NACIMIENTO", "ESTADO_NACIMIENTO", "NACIONALIDAD", "CURP", "PASAPORTE", "RFC", "ARCHIVO_INE", "ARCHIVO_PASAPORTE", "ARCHIVO_SITUACION_FISCAL", "INVERSION", "REPRESENTANTE_LEGAL", "PROPIETARIO","DOMICILIO","ETAPA"], "ID");
	$router->map( 'PUT', "$entidad/inversionista/editar/", function() {
		global $update_crowfounding_inversionista_editar;
		$response = $update_crowfounding_inversionista_editar->execute();
		print_r(json_encode($response));
	}, $entidad."update_crowfounding_inversionista_editar");

// ================ INSERTAR SECCION DE PROYECTO ================= 
	$router->map( 'POST', "$entidad/proyecto/seccion/", function(){
		global $database, $INSTANCIA;

		if($_REQUEST["id_seccion"] == "-1"){
			$secciones = $database->select("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", "*", ["ID_INSTANCIA"=>$INSTANCIA, "ID_PROYECTO"=>$_REQUEST["id_proyecto"], "CATEGORIA"=>$_REQUEST["categoria"], "ACTIVO" => 1]);
		
			if(count($secciones)>0){
				$maxorden = $database->max("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", "ORDEN", ["ID_INSTANCIA"=>$INSTANCIA, "ID_PROYECTO"=>$_REQUEST["id_proyecto"], "CATEGORIA"=>$_REQUEST["categoria"], "ACTIVO" => 1]);
				$neworden = $maxorden + 1;
				$database->insert("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES",
					[
						"ID_INSTANCIA"=>$INSTANCIA,
						"ID_PROYECTO"=>$_REQUEST["id_proyecto"],
						"CATEGORIA"=>$_REQUEST["categoria"],
						"TIPO"=>$_REQUEST["tipo"],
						"VALUE"=>"",
						"ORDEN"=>$neworden,
					]
				);
				$idSeccion = $database->id();
				if($idSeccion == null || $idSeccion == ""){
					$response = ["response" => "error"];
				}else{
					$response = ["response" => "success", "id_seccion" => $idSeccion];
				}
			}else{
				$database->insert("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES",
					[
						"ID_INSTANCIA"=>$INSTANCIA,
						"ID_PROYECTO"=>$_REQUEST["id_proyecto"],
						"CATEGORIA"=>$_REQUEST["categoria"],
						"TIPO"=>$_REQUEST["tipo"],
						"VALUE"=>"",
						"ORDEN"=>1,
					]
				);
				$idSeccion = $database->id();
				if($idSeccion == null || $idSeccion == ""){
					$response = ["response" => "error"];
				}else{
					$response = ["response" => "success", "id_seccion" => $idSeccion];
				}
			}
		}else{
			$seccion_actual = $database->get("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", "*", ["ID"=>$_REQUEST["id_seccion"]]);

			$database->update("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", 
				["ORDEN[+]"=>1], 
				["ORDEN[>]"=>$seccion_actual["ORDEN"], "ID_PROYECTO"=>$_REQUEST["id_proyecto"], "CATEGORIA"=>$_REQUEST["categoria"], "ACTIVO" => 1]
			);

			$database->insert("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES",
				[
					"ID_INSTANCIA"=>$INSTANCIA,
					"ID_PROYECTO"=>$_REQUEST["id_proyecto"],
					"CATEGORIA"=>$_REQUEST["categoria"],
					"TIPO"=>$_REQUEST["tipo"],
					"VALUE"=>"",
					"ORDEN"=>$seccion_actual["ORDEN"]+1,
				]
			);
			$idSeccion = $database->id();
			if($idSeccion == null || $idSeccion == ""){
				$response = ["response" => "error"];
			}else{
				$response = ["response" => "success", "id_seccion" => $idSeccion];
			}
		}
		
		print_r(json_encode($response));
	}, $entidad."_insert_proyecto_seccion");

// ================ GET ALL SECCIONES DE UN PROYECTO ================= 
	$router->map( 'GET', "$entidad/proyecto/secciones/", function(){
		global $database, $INSTANCIA;

		$id_proyecto = $_REQUEST["id_proyecto"];
		$categorias = $database->query("SELECT DISTINCT CATEGORIA FROM TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES WHERE ID_INSTANCIA = $INSTANCIA AND ID_PROYECTO = $id_proyecto AND ACTIVO = 1")->fetchAll();
		for($i = 0; $i < count($categorias); $i++){
			$seccionesXcategoria = $database->select("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", "*", ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["id_proyecto"], "CATEGORIA" => $categorias[$i]["CATEGORIA"], "ACTIVO" => 1], "ORDER" => "ORDEN"]);
			$response[$categorias[$i]["CATEGORIA"]] = $seccionesXcategoria;
		}

		print_r(json_encode($response));
	}, $entidad."_get_proyecto_secciones");

// ================ MOVER SECCION DE PROYECTO ================= 
	$router->map( 'PUT', "$entidad/proyecto/seccion/mover/", function(){
		global $database;


		$registro_actual = $database->get("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", "*", ["ID"=>$_REQUEST["seccion"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", "ORDEN",
										["ID_INSTANCIA" => $registro_actual["ID_INSTANCIA"], 
										"ID_PROYECTO" => $registro_actual["ID_PROYECTO"],
										"CATEGORIA" => $registro_actual["CATEGORIA"],
										"ACTIVO" => 1]
									);

		if ($_REQUEST["pos"] == "arriba" && $registro_actual["ORDEN"] > $orden_min) {
			$database->update("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", ["ORDEN" => $registro_actual["ORDEN"]], ["ORDEN" => $registro_actual["ORDEN"]-1, "ID_INSTANCIA" => $registro_actual["ID_INSTANCIA"], "ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "CATEGORIA" => $registro_actual["CATEGORIA"], "ACTIVO" => 1]);	
			$database->update("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", ["ORDEN" => $registro_actual["ORDEN"]-1], ["ID" => $registro_actual["ID"]]);	
		}

		if ($_REQUEST["pos"] == "abajo" && $registro_actual["ORDEN"] < $orden_max) {
			$database->update("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", ["ORDEN" => $registro_actual["ORDEN"]], ["ORDEN" => $registro_actual["ORDEN"]+1, "ID_INSTANCIA" => $registro_actual["ID_INSTANCIA"], "ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "CATEGORIA" => $registro_actual["CATEGORIA"], "ACTIVO" => 1]);
			$database->update("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", ["ORDEN" => $registro_actual["ORDEN"]+1], ["ID" => $registro_actual["ID"]]);	
		}
		
		$response = ["response" => "success", "id_seccion" => $registro_actual["ID"]];

		print_r(json_encode($response));

	}, $entidad."_mover_proyecto_seccion");

// ================ DELETE SECCION DE PROYECTO ================= 
	$router->map( 'DELETE', "$entidad/proyecto/seccion/", function(){ 

		global $database, $INSTANCIA;

		$id_seccion	= $_REQUEST["seccion"];
		$response = array("response"=>"success");

		$seccion_actual = $database->get("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", "*", ["ID" => $id_seccion]);

		$database->update("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", 
			["ORDEN[-]" => 1], 
			["ORDEN[>]" => $seccion_actual["ORDEN"], "ID_PROYECTO" => $seccion_actual["ID_PROYECTO"], "CATEGORIA" => $seccion_actual["CATEGORIA"], "ACTIVO" => 1]
		);

		$data = $database->update("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", ["ACTIVO" => 0], ["AND" => ["ID_INSTANCIA" => $INSTANCIA,"ID" => $id_seccion]]);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));
	}, $entidad."_delete_proyecto_seccion");

// ================ UPDATE SECCION DE PROYECTO ================= 
	$update_proyecto_seccion = new UpdateDBOperation("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES",  ["VALUE"], "ID");
	$router->map( 'PUT', "$entidad/proyecto/seccion/", function(){
		global $update_proyecto_seccion;
		$response = $update_proyecto_seccion->execute();
		print_r(json_encode($response));
	}, $entidad."_update_proyecto_seccion");

// ================ DELETE USUARIOS ===================
$router->map ('DELETE', "$entidad/usuarios/archivado/", function(){
	global $database , $INSTANCIA;
	$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ACTIVO" => 1], ["ID" => $_REQUEST["id"]]);
	$database->where(["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA]);
	$response = ["success" => "success"];
	print_r(json_encode($response));
}, $entidad."_delete_usuarios_archivado");

// ================  GET ALL USUARIOS ================= 

$get_usuarios = new GetDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS");
$get_usuarios->columns = "*";
$get_usuarios->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1];
$router->map( 'GET', "$entidad/getusuarios/", function(){
	global $get_usuarios;
	$response = $get_usuarios->execute();
	print_r(json_encode($response)); 
}, $entidad."get_usuarios_publicos");
?>