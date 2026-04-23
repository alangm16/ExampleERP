<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/bienes-raices";


// ================ GET ALL PROPIEDADES =================
	$get_bienes_propiedades = new GetDBOperation("TBL_BIENES_RAICES_PROPIEDADES");
	$get_bienes_propiedades->columns = ["ID", "NOMBRE", "IMAGEN", "PRECIO", "PRECIO_ORIGINAL", "EXISTENCIAS", "PERMALINK", "DESCRIPCION", "CATEGORIA", "CATEGORIA_2", "ACTIVO"];
	$get_bienes_propiedades->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/productos/", function(){
		global $get_bienes_propiedades;
		$response = $get_bienes_propiedades->execute();		
		print_r(json_encode($response));
	}, $entidad."get_bienes_propiedades");		

// ================ GET SINGLE PROPIEDAD =================

	$get_bienes_propiedad = new GetByDBOperation("TBL_BIENES_RAICES_PROPIEDADES");
	$get_bienes_propiedad->columns = ["ID", "NOMBRE", "IMAGEN", "PRECIO", "PERMALINK", "DESCRIPCION", "SKU", "CATEGORIA","CATEGORIA_2", "ACTIVO", "PRECIO_2"];
	$get_bienes_propiedad->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/producto/", function(){
		global $get_bienes_propiedad;
		$response = $get_bienes_propiedad->execute();
		print_r(json_encode($response));
	}, $entidad."_get_bienes_propiedad");


// ================ INSERT PROPIEDAD=================

	$router->map( 'POST', "$entidad/producto/", function(){
		global $database, $INSTANCIA;

		$request_data = file_get_contents("php://input");
		$json_data = json_decode($request_data, true);
		$propiedad = json_decode($request_data);

		// validacion de campos
		$validadores = [
			"CATEGORIA" 	  => FILTER_DEFAULT,
			"DESCRIPCION"     => FILTER_DEFAULT,
			// "EXISTENCIAS"     => FILTER_VALIDATE_INT,
			"IMAGEN"          => FILTER_DEFAULT,
			"NOMBRE"          => FILTER_DEFAULT,
			"PERMALINK"       => FILTER_DEFAULT,
			// "PRECIO_FLOAT"    => FILTER_VALIDATE_FLOAT,
			//"PRECIO_ORIGINAL" => FILTER_DEFAULT,
		];
		$errors = [];
		foreach( $json_data as $key => $val) {
			if($key=="PRECIO_ORIGINAL" and $val == null) {
				continue;
			}
			if( array_key_exists($key, $validadores) ) {
				$validation = filter_var($val, $validadores[$key]);
				if($key == "EXISTENCIAS") {
					$validation = filter_var($val, $validadores[$key]) === 0 || filter_var($val, $validadores[$key]);
				}
				if (!$validation) {
					$errors[] = $key;
				}
			}
		}
		if(sizeof($errors) > 0) {
			print_r(json_encode(["response" => "warning","errors" =>$errors, "message" => "Algunos campos faltan o son incorrectos"]));
			die();
		}
		$database->insert("TBL_BIENES_RAICES_PROPIEDADES", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $propiedad ->NOMBRE, 
				"IMAGEN" => $propiedad ->IMAGEN, 
				"PRECIO"  => $propiedad ->PRECIO, 
				"PRECIO_FLOAT"  => $propiedad ->PRECIO_FLOAT, 
				"PRECIO_2"  => $propiedad ->PRECIO_2, 
				"PRECIO_FLOAT_2"  => $propiedad ->PRECIO_FLOAT_2,
				"PERMALINK"  => $propiedad ->PERMALINK, 
				"SKU"  => $propiedad ->SKU,
				"DESCRIPCION"  => $propiedad ->DESCRIPCION, 
				"CATEGORIA"  => $propiedad ->CATEGORIA, 
				"CATEGORIA_2"  => $propiedad ->CATEGORIA_2, 
				"ACTIVO" => 1
			]);
		$idPropiedad = $database->id();

		$response = ["response" => "success", "message" => "Datos registrados correctamente", "data"=>$idPropiedad];
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se registraron los datos", "error"=>$database->error()[2]];	
			}

		print_r(json_encode($response));
	}, $entidad."_insert_bienes_propiedad");

// ================ UPDATE PROPIEDAD =================

	$update_bienes_propiedad = new UpdateDBOperation("TBL_BIENES_RAICES_PROPIEDADES",  ["NOMBRE", "IMAGEN", "PRECIO", "PRECIO_ORIGINAL", "EXISTENCIAS", "PRECIO_FLOAT", "PERMALINK", "DESCRIPCION", "CATEGORIA","CATEGORIA_2", "ACTIVO", "PRECIO_2", "PRECIO_FLOAT_2"], "ID");
	$router->map( 'PUT', "$entidad/producto/", function(){

		global $update_bienes_propiedad, $database;

		$request_data = file_get_contents("php://input");
		$json_data = json_decode($request_data, true);

		// validacion de campos
		$validadores = [
			"CATEGORIA" 	  => FILTER_DEFAULT,
			"DESCRIPCION"     => FILTER_DEFAULT,
			// "EXISTENCIAS"     => FILTER_VALIDATE_INT,
			"IMAGEN"          => FILTER_DEFAULT,
			"NOMBRE"          => FILTER_DEFAULT,
			"PERMALINK"       => FILTER_DEFAULT,
			// "PRECIO_FLOAT"    => FILTER_VALIDATE_FLOAT,
			"PRECIO_ORIGINAL" => FILTER_DEFAULT,
		];
		$errors = [];
		foreach( $json_data as $key => $val) {
			if($key=="PRECIO_ORIGINAL" and $val == null) {
				continue;
			}
			if( array_key_exists($key, $validadores) ) {
				$validation = filter_var($val, $validadores[$key]);
				if($key == "EXISTENCIAS") {
					$validation = filter_var($val, $validadores[$key]) === 0 || filter_var($val, $validadores[$key]);
				}
				if (!$validation) {
					$errors[] = $key;
				}
			}
		}
		if(sizeof($errors) > 0) {
			print_r(json_encode(["response" => "warning","errors" =>$errors, "message" => "Algunos campos faltan o son incorrectos"]));
			die();
		}


		$response = $update_bienes_propiedad->execute();
		print_r(json_encode($response));
	}, $entidad."_update_bienes_propiedad");

// ================ GET ALL CATEGORIAS =================
	$get_propiedades_categorias = new GetDBOperation("TBL_BIENES_RAICES_CATEGORIAS");
	$get_propiedades_categorias->columns = ["ID", "CATEGORIA"];
	$get_propiedades_categorias->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/categorias/", function(){
		global $get_propiedades_categorias;
		$response = $get_propiedades_categorias->execute();
		print_r(json_encode($response));
	}, $entidad."get_propiedades_categorias");


// ================ GET ALL FOTOS DE PROPIEDAD =================
	$get_fotos_de_propiedad = new GetDBOperation("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES");
	$get_fotos_de_propiedad->columns = ["ID", "IMAGEN", "ORDEN"];
	$get_fotos_de_propiedad->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_PROPIEDAD" => $_REQUEST["producto"]],
										 "ORDER" => "ORDEN", "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/producto/fotos/", function(){
		global $get_fotos_de_propiedad;
		$response = $get_fotos_de_propiedad->execute();
		print_r(json_encode($response));
	}, $entidad."get_fotos_de_propiedad");


// ================ GET ALL CARACTERISTICAS =================
	$get_bienes_caracteristicas = new GetDBOperation("TBL_BIENES_RAICES_CARACTERISTICAS");
	$get_bienes_caracteristicas->columns = ["ID", "CARACTERISTICA"];
	$get_bienes_caracteristicas->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/caracteristicas/", function(){
		global $get_bienes_caracteristicas;
		$response = $get_bienes_caracteristicas->execute();
		print_r(json_encode($response));
	}, $entidad."get_bienes_caracteristicas");


// ================ GET ALL CARACTERISTICAS NO ASIGNADAS =================
	$router->map( 'GET', "$entidad/caracteristicas/no-asignadas/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$id_producto = 	$_REQUEST["producto"];  
		$response 	 = 	array("response"=>"success"); 

		$data = $database->query(
			"SELECT ID, CARACTERISTICA
			FROM TBL_BIENES_RAICES_CARACTERISTICAS
			WHERE ID NOT IN (
				SELECT ID_CARACTERISTICA
				FROM TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL
				WHERE ID_INSTANCIA=:id_instancia
					AND ID_PROPIEDAD=:id_producto
			) AND ID_INSTANCIA = :id_instancia;",
			 [
				":id_producto" => $id_producto,
				":id_instancia" => $INSTANCIA
			]
		)->fetchAll();

		$response["data"] = $data;
		print_r(json_encode($response));
	}, $entidad."get_caracteristicas_no_asignadas_propiedades");

// ================ INSERT PROPIEDAD CAR-VAL =================
	$insert_propiedad_car = new InsertDBOperation("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", ["ID_PROPIEDAD", "ID_CARACTERISTICA"]);
	$insert_propiedad_car->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/producto/caracteristica/", function(){
		global $insert_propiedad_car, $database, $INSTANCIA;
		$response = $insert_propiedad_car->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_propiedad_car");


// ================ GET CAR-VAL DE PROPIEDAD =================
	$get_car_val_de_propiedad = new GetDBOperation("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL");
	$get_car_val_de_propiedad->columns = ["TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL.ID", "ID_CARACTERISTICA", "CARACTERISTICA","TIPO", "OPCIONES", "PLACEHOLDER", "TOOLTIP", "VALOR"];
	$get_car_val_de_propiedad->where = ["TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL.ID_INSTANCIA" => $INSTANCIA, "ID_PROPIEDAD" => $_REQUEST["producto"]];
	$get_car_val_de_propiedad->join = ["[><]TBL_BIENES_RAICES_CARACTERISTICAS" => ["ID_CARACTERISTICA" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$router->map( 'GET', "$entidad/producto/car-val/", function(){
		global $get_car_val_de_propiedad,$database,$INSTANCIA;
		$id_producto = 	$_REQUEST["producto"];  
		$data = $database->query(
			"SELECT ID, CARACTERISTICA
			FROM TBL_BIENES_RAICES_CARACTERISTICAS
			WHERE ID NOT IN (
				SELECT ID_CARACTERISTICA
				FROM TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL
				WHERE ID_INSTANCIA=:id_instancia
					AND ID_PROPIEDAD=:id_producto
			) AND ID_INSTANCIA = :id_instancia;",
			 [
				":id_producto" => $id_producto,
				":id_instancia" => $INSTANCIA
			]
		)->fetchAll();
		if(count($data)>0){
			foreach ($data as $key => $value) {
				$database->insert("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROPIEDAD" => $id_producto,
					"ID_CARACTERISTICA" => $data[$key]["ID"]
				]);	
			}			
		}
		$response = $get_car_val_de_propiedad->execute();
		print_r(json_encode($response));
	}, $entidad."get_car_val_de_propiedad");


// ================ UPDATE CAR-VAL DE PROPIEDAD =================
	$update_propiedad_car_val = new UpdateDBOperation("TBL_BIENES_RAICES_PROPIEDADES_CAR_VAL",  ["VALOR"], "ID");
	$router->map( 'PUT', "$entidad/producto/car-val/", function(){
		global $update_propiedad_car_val;
		$response = $update_propiedad_car_val->execute();
		print_r(json_encode($response));
	}, $entidad."update_propiedad_car_val");

// ================ UPLOAD FOTOS A PROPIEDAD=================
	$router->map( 'POST', "$entidad/producto/fotos/upload/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$output_dir = $global_repopath."/public/foto_producto";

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
		 		$orden_max = $database->max("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", "ORDEN",
										["ID_INSTANCIA"=>$INSTANCIA, 
										"ID_PROPIEDAD"=>$_POST["id_producto"],"ARCHIVADO" => 0]
									);
		 		if ($moved) {

		 			print_r($_POST["padre"]);
					$insert_carpeta_archivo = new InsertDBOperation("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", []);
					$insert_carpeta_archivo->add_external_value("ID_PROPIEDAD", $_POST["id_producto"]);
					$insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);					
					$insert_carpeta_archivo->add_external_value("NOMBRE_ORI", $_FILES["file"]["name"]);
					$insert_carpeta_archivo->add_external_value("TIPO", $ext);
					$insert_carpeta_archivo->add_external_value("PESO", $_FILES["file"]["size"]);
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
	}, $entidad."upload_fotos_propiedad");

// ================ MOVER FOTO DE PROPIEDAD =================
	$router->map( 'PUT', "$entidad/producto/foto/mover/", function(){
		global $database, $INSTANCIA;


		$registro_actual = $database->get("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", "*", ["ID"=>$_REQUEST["foto"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", "ORDEN",
										["ID_INSTANCIA"=>$registro_actual["ID_INSTANCIA"], 
										"ID_PROPIEDAD"=>$registro_actual["ID_PROPIEDAD"], "ARCHIVADO" => 0]
									);
		if ($_REQUEST["pos"] == "izquierda") {
			$database->update("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]-1]);	
			$database->update("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", ["ORDEN"=>$registro_actual["ORDEN"]-1], ["ID"=>$registro_actual["ID"]]);	
		}

		if ($_REQUEST["pos"] == "derecha") {
			$database->update("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]+1]);
			$database->update("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", ["ORDEN"=>$registro_actual["ORDEN"]+1], ["ID"=>$registro_actual["ID"]]);	
		}

		print_r(json_encode($registro_actual));

	}, $entidad."_mover_bienes_propiedad_foto");

// ================== DELETE FOTO_PROPIEDAD =======================
	$router->map( 'DELETE', "$entidad/producto/foto/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$id_foto	= 	$_REQUEST["foto"];
		$response 	= 	array("response"=>"success"); 
		$registro_select = $database->get("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", "*", ["ID"=>$_REQUEST["foto"]]);

		// Recorrer -1 el ORDEN de todos los registros posteriores al registro seleccionado
		$database->update("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", 
			["ORDEN[-]"=>1], 
			["ORDEN[>]"=>$registro_select["ORDEN"],  "ID_PROPIEDAD"=>$registro_select["ID_PROPIEDAD"], "ARCHIVADO" => 0]
		);

		$data = $database->update("TBL_BIENES_RAICES_PROPIEDADES_IMAGENES", // FROM
			[
				"ARCHIVADO" => 1
			],
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,"ID"=>$id_foto]] //WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_foto_propiedad");

// ================ UPDATE ARTICULO-ACTIVO =================
	$update_propiedad_activo = new UpdateDBOperation("TBL_BIENES_RAICES_PROPIEDADES",  ["ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/producto/activo/", function(){
		global $update_propiedad_activo, $database;
		$response = $update_propiedad_activo->execute();
		print_r(json_encode($response));
	}, $entidad."_update_propiedad_activo");

//================= GET PERMALINK COMPROBACION ==================
	$router->map( 'GET', "$entidad/comprobar/permalink/", function() {
		global $database,$INSTANCIA;
		$comprobacion = $database->get("TBL_BIENES_RAICES_PROPIEDADES", "*", ["PERMALINK"=>$_REQUEST["permalink"], "ID_INSTANCIA"=>$INSTANCIA]);
		if($comprobacion){
				$num = 0;
				$permalink = "";
				do {
					$num = $num +1;
					$permalink = $_REQUEST["permalink"].'-'.$num;
					$comp = $database->get("TBL_BIENES_RAICES_PROPIEDADES", "*", ["PERMALINK"=>$permalink, "ID_INSTANCIA"=>$INSTANCIA]);
				} while ($comp);
				$response = ["response"=>"error", "message"=>"Permalink existente", "data"=>$permalink];		
			} else{
				$response = ["response" => "success", "message" => "Permalink disponible" , "data" =>$_REQUEST["permalink"]];
			}
		print_r(json_encode($response));
	}, $entidad."_comprobar_permalink_");
?>