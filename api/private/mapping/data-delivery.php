<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/data-delivery";



// ================ GET ALL CLIENTES ================= 
	$get_data_delivery_clientes = new GetDBOperation("TBL_DATADELIVERY_CLIENTES");
	$get_data_delivery_clientes->columns = ["ID", "NOMBRE"];
	$get_data_delivery_clientes->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/clientes/", function(){
		global $get_data_delivery_clientes;
		$response = $get_data_delivery_clientes->execute();
		print_r(json_encode($response));
	}, $entidad."get_data_delivery_clientes");


// ================ GET ALL USUARIOS FROM CLIENTE ================= 
//JOIN
	$get_data_delivery_usuarios = new GetDBOperation("TBL_DATADELIVERY_CLIENTE_USUARIO");
	$get_data_delivery_usuarios->columns = ["TBL_SUPERADMIN_USUARIOS.ID", 
		"USUARIO" => $database::raw("CONCAT(<NOMBRE>, '\<br\>', <EMAIL>)"),
		"TBL_DATADELIVERY_CLIENTE_USUARIO.PASSWORD"];
	$get_data_delivery_usuarios->join = ["[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]];
	$get_data_delivery_usuarios->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CLIENTE"=>$_REQUEST["cliente"], "TBL_DATADELIVERY_CLIENTE_USUARIO.ACTIVO" => 1];
	$router->map( 'GET', "$entidad/usuarios/", function(){
		global $get_data_delivery_usuarios;
		$response = $get_data_delivery_usuarios->execute();
		print_r(json_encode($response));
	}, $entidad."get_data_delivery_usuarios");



// ================ INSERT CLIENTE ================= 

	$insert_data_delivery_cliente = new InsertDBOperation("TBL_DATADELIVERY_CLIENTES", ["NOMBRE"]);
	$insert_data_delivery_cliente->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/cliente/", function(){
		global $insert_data_delivery_cliente, $database, $INSTANCIA;
		$response = $insert_data_delivery_cliente->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_data_delivery_cliente");


// ================ INSERT USUARIO ================= 


	$router->map( 'POST', "$entidad/usuario/", function(){
		global $database, $INSTANCIA;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 


		$data = $database->count("TBL_SUPERADMIN_USUARIOS", ["EMAIL" => $objeto->EMAIL]);

		if ($data > 0) {
			$response 	= 	array("response"=>"error",
							"message"=>"Ya existe un usuario con este email.");
			print_r(json_encode($response));
			die();
		}

		$password = password_hash($objeto->PASSWORD, PASSWORD_DEFAULT);

		$data = $database->insert(
			"TBL_SUPERADMIN_USUARIOS", 
			[
				"NOMBRE" => $objeto->NOMBRE,
				"USUARIO" => NULL,
				"EMAIL" => $objeto->EMAIL,
				"PASSWORD" => $password,
				"TOKEN" => NULL,
				"NOTAS" => "Creado como cliente de Analyse",
			]
		);
		$usuario_id = $database->id();

		$data = $database->insert(
			"TBL_DATADELIVERY_CLIENTE_USUARIO", 
			[
				"ID_INSTANCIA" =>  $INSTANCIA,
				"ID_CLIENTE" => $objeto->ID_CLIENTE,
				"ID_USUARIO" => $usuario_id,
				"PASSWORD" => $objeto->PASSWORD,
			]
		);
		$datadelivery_cliente_usuario = $database->id();

		$data = $database->insert(
			"TBL_SUPERADMIN_INSTANCIA_USUARIO", 
			[
				"ID_INSTANCIA" =>  $INSTANCIA,
				"ID_USUARIO" => $usuario_id
			]
		);

		$data = $database->insert(
			"TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", 
			[
				"ID_INSTANCIA" =>  $INSTANCIA,
				"ID_USUARIO" => $usuario_id,
				"ID_MODULO" => 5,
			]
		);

		$data = $database->insert(
			"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", 
			[
				"ID_INSTANCIA" =>  $INSTANCIA,
				"ID_USUARIO" => $usuario_id,
				"ID_VISTA" => 39,
			]
		);

		$response["error"] = $data->errorInfo();

		print_r(json_encode($response));
	}, $entidad."_insert_data_delivery_usuario");




// ================ UPDATE PASSWORD  ================= 


	$router->map( 'PUT', "$entidad/password/", function(){
		global $database, $INSTANCIA;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 


		$data = $database->count("TBL_DATADELIVERY_CLIENTE_USUARIO", ["ID_USUARIO" => $objeto->ID_USUARIO]);

		if ($data == 0) {
			$response 	= 	array("response"=>"error",
							"message"=>"El usuario debe ser parte del módulo de entregas");
			print_r(json_encode($response));
			die();
		}

		$password = password_hash($objeto->PASSWORD, PASSWORD_DEFAULT);

		$data = $database->update(
			"TBL_SUPERADMIN_USUARIOS", 
			[
				"PASSWORD" => $password,
			],
			["ID"=>$objeto->ID_USUARIO]
		);

		$data = $database->update(
			"TBL_DATADELIVERY_CLIENTE_USUARIO", 
			[
				"PASSWORD" => $objeto->PASSWORD,
			],
			["ID_USUARIO"=>$objeto->ID_USUARIO, "ID_CLIENTE"=>$objeto->ID_CLIENTE, "ID_INSTANCIA"=>$INSTANCIA]
		);

		$response["error"] = $data->errorInfo();

		print_r(json_encode($response));
	}, $entidad."_update_data_delivery_usuario_password");




// ================ ARCHIVAR CLIENTE ================= 

	$router->map( 'DELETE', "$entidad/cliente/", function(){
		global $database, $INSTANCIA;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->update("TBL_DATADELIVERY_CLIENTES", ["ACTIVO" => 0], ["ID"=>$objeto->ID_CLIENTE]);

		$response["data"] = $data;
		$response["error"] = $data->errorInfo();

		print_r(json_encode($response));

	}, $entidad."_delete_data_delivery_cliente");


// ================ ARCHIVAR USUARIO ================= 

	$router->map( 'DELETE', "$entidad/usuario/", function(){
		global $database, $INSTANCIA;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->update("TBL_DATADELIVERY_CLIENTE_USUARIO", ["ACTIVO" => 0], 
			["ID_USUARIO"=>$objeto->ID_USUARIO, 
				"ID_CLIENTE"=>$objeto->ID_CLIENTE, 
				"ID_INSTANCIA"=>$INSTANCIA]
			);

		$response["data"] = $data;
		$response["error"] = $data->errorInfo();

		print_r(json_encode($response));

	}, $entidad."_delete_data_delivery_usuario");


// ================ GET ALL PAQUETES ================= 
	$get_data_delivery_paquetes = new GetDBOperation("TBL_DATADELIVERY_PAQUETES");
	$get_data_delivery_paquetes->columns = ["ID", "NOMBRE", "DESCRIPCION"];
	$get_data_delivery_paquetes->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1];
	$router->map( 'GET', "$entidad/paquetes/", function(){
		global $get_data_delivery_paquetes;
		$response = $get_data_delivery_paquetes->execute();
		print_r(json_encode($response));
	}, $entidad."get_data_delivery_paquetes");


// ================ GET SINGLE PAQUETE ================= 

	$get_data_delivery_paquete = new GetByDBOperation("TBL_DATADELIVERY_PAQUETES");
	$get_data_delivery_paquete->columns = ["ID", "NOMBRE", "DESCRIPCION"];
	$get_data_delivery_paquete->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO"=>1];
	$router->map( 'GET', "$entidad/paquete/", function(){
		global $get_data_delivery_paquete;
		$response = $get_data_delivery_paquete->execute();
		print_r(json_encode($response));
	}, $entidad."_get_data_delivery_paquete");


// ================ INSERT PAQUETE ================= 

	$insert_data_delivery_paquete = new InsertDBOperation("TBL_DATADELIVERY_PAQUETES", ["ID", "NOMBRE", "DESCRIPCION"]);
	$insert_data_delivery_paquete->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/paquete/", function(){
		global $insert_data_delivery_paquete, $database, $INSTANCIA;
		$response = $insert_data_delivery_paquete->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_data_delivery_paquete");



// ================ UPDATE PAQUETE ================= 

	$update_data_delivery_paquete = new UpdateDBOperation("TBL_DATADELIVERY_PAQUETES",  ["ID", "NOMBRE", "DESCRIPCION"], "ID");
	$update_data_delivery_paquete->not_empty_constraint = ["ID", "NOMBRE", "DESCRIPCION"];
	$router->map( 'PUT', "$entidad/paquete/", function(){
		global $update_data_delivery_paquete;
		$response = $update_data_delivery_paquete->execute();
		print_r(json_encode($response));
	}, $entidad."_update_data_delivery_paquete");



// ================ GET ALL ARCHIVOS DE PAQUETE ================= 
	$get_data_delivery_paquete_archivos = new GetDBOperation("TBL_DATADELIVERY_PAQUETE_ARCHIVOS");
	$get_data_delivery_paquete_archivos->columns = ["ID", "ID_PAQUETE", "NOMBRE", "TIPO", "ARCHIVO", "PESO"];
	$get_data_delivery_paquete_archivos->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PAQUETE" => $_REQUEST["paquete"]];
	$router->map( 'GET', "$entidad/paquete/archivos/", function(){
		global $get_data_delivery_paquete_archivos;
		$response = $get_data_delivery_paquete_archivos->execute();
		print_r(json_encode($response));
	}, $entidad."get_data_delivery_paquete_archivos");


// ================ GET SINGLE PAQUETE ================= 

	$get_data_delivery_paquete_archivo = new GetByDBOperation("TBL_DATADELIVERY_PAQUETE_ARCHIVOS");
	$get_data_delivery_paquete_archivo->columns = ["ID", "ID_PAQUETE", "NOMBRE", "TIPO", "ARCHIVO", "PESO"];
	$get_data_delivery_paquete_archivo->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/paquete/archivo/", function(){
		global $get_data_delivery_paquete_archivo;
		$response = $get_data_delivery_paquete_archivo->execute();
		print_r(json_encode($response));
	}, $entidad."_get_data_delivery_paquete_archivo");


// ================ GET PAQUETES DE CLIENTE  ================= 
	$get_datadelivery_paquetes_cliente = new GetDBOperation("TBL_DATADELIVERY_PAQUETE_USUARIO");
	$get_datadelivery_paquetes_cliente->columns = ["TBL_DATADELIVERY_PAQUETES.ID", "TBL_DATADELIVERY_PAQUETES.NOMBRE", "TBL_DATADELIVERY_PAQUETES.DESCRIPCION"];
	$get_datadelivery_paquetes_cliente->join = ["[><]TBL_DATADELIVERY_PAQUETES" => ["ID_PAQUETE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_datadelivery_paquetes_cliente->where = ["TBL_DATADELIVERY_PAQUETE_USUARIO.ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $_REQUEST["usuario"], "TBL_DATADELIVERY_PAQUETES.ACTIVO"=>1];
	$router->map( 'GET', "$entidad/paquetes/byusuario/", function(){
		global $get_datadelivery_paquetes_cliente;
		$response = $get_datadelivery_paquetes_cliente->execute();
		print_r(json_encode($response));
	}, $entidad."get_datadelivery_paquetes_cliente");


// ================ GET PAQUETES DE CLIENTE ARRAY ================= 
	$get_data_delivery_paquetes_cliente_array = new GetDBOperation("TBL_DATADELIVERY_PAQUETE_USUARIO");
	$get_data_delivery_paquetes_cliente_array->columns = "ID_PAQUETE";
	$get_data_delivery_paquetes_cliente_array->join = ["[><]TBL_DATADELIVERY_PAQUETES" => ["ID_PAQUETE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_data_delivery_paquetes_cliente_array->where = ["TBL_DATADELIVERY_PAQUETE_USUARIO.ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $_REQUEST["usuario"], "TBL_DATADELIVERY_PAQUETES.ACTIVO"=>1];
	$router->map( 'GET', "$entidad/paquetes/byusuario/array/", function(){
		global $get_data_delivery_paquetes_cliente_array;
		$response = $get_data_delivery_paquetes_cliente_array->execute();
		print_r(json_encode($response));
	}, $entidad."get_data_delivery_paquetes_cliente_array");


// ================ INSERT PAQUETE ================= 

	// $insert_data_delivery_paquete = new InsertDBOperation("TBL_DATADELIVERY_PAQUETES", ["ID", "NOMBRE", "DESCRIPCION"]);
	// $insert_data_delivery_paquete->add_external_value("ID_INSTANCIA", $INSTANCIA);
	// $router->map( 'POST', "$entidad/paquete/", function(){
	// 	global $insert_data_delivery_paquete, $database, $INSTANCIA;
	// 	$response = $insert_data_delivery_paquete->execute();
	// 	print_r(json_encode($response));
	// }, $entidad."_insert_data_delivery_paquete");

// ================ UPDATE PAQUETE ================= 

	// $update_data_delivery_paquete = new UpdateDBOperation("TBL_DATADELIVERY_PAQUETES",  ["ID", "NOMBRE", "DESCRIPCION"], "ID");
	// $update_data_delivery_paquete->not_empty_constraint = ["ID", "NOMBRE", "DESCRIPCION"];
	// $router->map( 'PUT', "$entidad/paquete/", function(){
	// 	global $update_data_delivery_paquete;
	// 	$response = $update_data_delivery_paquete->execute();
	// 	print_r(json_encode($response));
	// }, $entidad."_update_data_delivery_paquete");



// ================ UPLOAD ARCHIVOS A PAQUETE ================= 
	$router->map( 'POST', "$entidad/archivos/upload/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$output_dir = $global_repopath."/data_delivery";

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
		 		if ($moved) {

		 			print_r($_POST["padre"]);
					$insert_carpeta_archivo = new InsertDBOperation("TBL_DATADELIVERY_PAQUETE_ARCHIVOS", []);
					$insert_carpeta_archivo->add_external_value("ID_PAQUETE", $_POST["id_paquete"]);
					$insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);					
					$insert_carpeta_archivo->add_external_value("NOMBRE", $_FILES["file"]["name"]);
					$insert_carpeta_archivo->add_external_value("TIPO", $ext);
					$insert_carpeta_archivo->add_external_value("PESO", $_FILES["file"]["size"]);
					$insert_carpeta_archivo->add_external_value("ARCHIVO", $fileName);
					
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
	}, $entidad."upload_data_delivery_archivos");


// ================ DELETE ARCHIVO DE PAQUETE ================= 
	$router->map( 'DELETE', "$entidad/archivo/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->delete(
			"TBL_DATADELIVERY_PAQUETE_ARCHIVOS", // FROM
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,"ID_PAQUETE"=>$objeto->ID_PAQUETE,"ID"=>$objeto->ID_ARCHIVO]] //WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_paquete_archivo");


// ================ ARCHIVAR PAQUETE ================= 
	$router->map( 'DELETE', "$entidad/paquete/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->update(
			"TBL_DATADELIVERY_PAQUETES", // FROM
			["ACTIVO"=>0],
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA, "ID"=>$objeto->ID_PAQUETE]] //WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_archivar_paquete");


// ================ INSERT PAQUETE-CLIENTE ================= 
	$insert_paquete_cliente = new InsertDBOperation("TBL_DATADELIVERY_PAQUETE_USUARIO", ["ID_PAQUETE", "ID_USUARIO"]);
	$insert_paquete_cliente->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/paquete-cliente/", function(){
		global $insert_paquete_cliente;
		$response = $insert_paquete_cliente->execute();
		$response["message"] = "Paquete agregado para este cliente";
		print_r(json_encode($response));
	}, $entidad."_insert_paquete_cliente");
	


// ================ DELETE PAQUETE-CLIENTE ================= 
	$router->map( 'DELETE', "$entidad/paquete-cliente/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->delete(
			"TBL_DATADELIVERY_PAQUETE_USUARIO", // FROM
			["AND" => ["ID_PAQUETE"=>$objeto->ID_PAQUETE,"ID_USUARIO"=>$objeto->ID_USUARIO,"ID_INSTANCIA"=>$INSTANCIA]] //WHERE
		);

		// $response["data"] = $database->last();
		$response["message"] = "Paquete elimnado para este cliente";
		print_r(json_encode($response));

	}, $entidad."_delete_paquete_usuario");

?>