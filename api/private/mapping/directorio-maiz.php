<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/directorio-maiz";

// ================ GET ALL PROYECTOS ================= 
	$get_directorio_maiz_proyectos = new GetDBOperation("TBL_CUSTOM_TORTILLA_PROYECTOS");
	$get_directorio_maiz_proyectos->columns = ["ID","ID_CATEGORIA_N1","ID_CATEGORIA_N2","ID_UBICACION_N1","ID_UBICACION_N2", "NOMBRE_PROYECTO","IMAGEN_PRINCIPAL","PERMALINK","DESCRIPCION_PROYECTO","PRODUCTOS_SERVICIOS","DIRECCION_COMPLETA","MAPA_GOOGLE","TELEFONO","EMAIL","FACEBOOK_TEXTO","FACEBOOK","INSTAGRAM_TEXTO","INSTAGRAM","WEBSITE","HORARIOS","TIPO_MAIZ","ENTREGAS_DOMICILIO","ENVIOS","ACTIVO","FECHA_CREACION"];
	$get_directorio_maiz_proyectos->where = ["ORDER" => ["ID" => "DESC"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/proyectos/", function(){
		global $get_directorio_maiz_proyectos;
		$response = $get_directorio_maiz_proyectos->execute();
		print_r(json_encode($response));
	}, $entidad."get_proyectos");

// ================ GET SINGLE PROYECTO ================= 

	$get_directorio_maiz_proyecto = new GetByDBOperation("TBL_CUSTOM_TORTILLA_PROYECTOS");

	$get_directorio_maiz_proyecto->columns = ["ID","ID_CATEGORIA_N1","ID_CATEGORIA_N2","ID_UBICACION_N1","ID_UBICACION_N2", "NOMBRE_PROYECTO","IMAGEN_PRINCIPAL","PERMALINK","DESCRIPCION_PROYECTO","PRODUCTOS_SERVICIOS","DIRECCION_COMPLETA","MAPA_GOOGLE","TELEFONO","EMAIL","FACEBOOK_TEXTO","FACEBOOK","INSTAGRAM_TEXTO","INSTAGRAM","WEBSITE","HORARIOS","TIPO_MAIZ","ENTREGAS_DOMICILIO","ENVIOS", "ACTIVO"];
	if (is_numeric($_REQUEST["proyecto"])) { // Si es "int" buscamos por ID
		$get_directorio_maiz_proyecto->where = ["ID" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA];
	}
	else { // Si no es "int" buscamos por permalink
		$get_directorio_maiz_proyecto->where = ["PERMALINK" => $_REQUEST["proyecto"], "ID_INSTANCIA" => $INSTANCIA];
	}
	$router->map( 'GET', "$entidad/proyecto/", function(){
		global $get_directorio_maiz_proyecto;
		$response = $get_directorio_maiz_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."_get_proyecto");

// ================ GET ALL CATEGORIAS WITH SUBCATEGORIAS ================= 
	$get_directorio_categorias_subcategorias = new GetDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1");
	$get_directorio_categorias_subcategorias->columns = ["ID(ID_CATEGORIA)", "NOMBRE_CATEGORIA_N1", "ORDEN"];
	$get_directorio_categorias_subcategorias->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/categorias/subcategorias/", function(){
		global $get_directorio_categorias_subcategorias, $INSTANCIA;
		$response = $get_directorio_categorias_subcategorias->execute();
		if($response["response"] == "success") {
			$categorias = $response["data"];
			foreach ($categorias as $key => $categoria) {
				$get_directorio_subcategorias = new GetDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2");
				$get_directorio_subcategorias->columns = ["ID(ID_SUBCATEGORIA)", "NOMBRE_CATEGORIA_N2", "ORDEN"];
				$get_directorio_subcategorias->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_CATEGORIA_N1" => $categoria["ID_CATEGORIA"], "ACTIVO" => 1, "ORDER" => "ORDEN"];
				$subcategorias = $get_directorio_subcategorias->execute();
				if($subcategorias["response"] == "success") {
					$categorias[$key]["SUBCATEGORIAS"] = $subcategorias["data"];
				}else {
					$categorias[$key]["SUBCATEGORIAS"] = [];
				}
			}
			$response["data"] = $categorias;
		}
		print_r(json_encode($response));
	}, $entidad."get_directorio_categorias_con_subcategorias");

// ================ GET SINGLE CATEGORIA ================= 
	$get_directorio_categoria = new GetByDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1");
	$get_directorio_categoria->columns = ["NOMBRE_CATEGORIA_N1"];
	$get_directorio_categoria->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["categoria"]];
	$router->map( 'GET', "$entidad/categoria/", function(){
		global $get_directorio_categoria;
		$response = $get_directorio_categoria->execute();
		print_r(json_encode($response));
	}, $entidad."_get_directorio_categoria");

// ================ INSERT CATEGORIA ================= 
	$insert_directorio_categoria = new InsertDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", ["NOMBRE_CATEGORIA_N1"]);
	$insert_directorio_categoria->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_directorio_categoria->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/categoria/", function() {
		global $insert_directorio_categoria, $database;
		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", "ORDEN");
		$insert_directorio_categoria->add_external_value("ORDEN", $orden_max + 1);
		$response = $insert_directorio_categoria->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_directorio_categoria");

// ================ UPDATE CATEGORIA ================= 
	$update_directorio_categoria = new UpdateDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", ["NOMBRE_CATEGORIA_N1"],"ID");
	$update_directorio_categoria->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$update_directorio_categoria->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/categoria/", function() {
		global $update_directorio_categoria;
		$response = $update_directorio_categoria->execute();
		print_r(json_encode($response));
	}, $entidad."_update_directorio_categoria");

// ================ DELETE CATEGORIA ================= 
	$router->map( 'DELETE', "$entidad/categoria/", function() {
		global $database, $USUARIO;
		$response = ["response" => "success", "message" => "Datos eliminados"];
		$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", ["ACTIVO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID"=>$_REQUEST["categoria"]]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_delete_directorio_categoria");
// =========== DELETE PROYECTO ============
	$router->map('PUT', "$entidad/proyecto/eliminar/", function() {
		global $database, $USUARIO;
		$json =	file_get_contents("php://input"); 
		$subcategoria =	json_decode($json); 
		$response = ["response" => "success", "message" => "Datos eliminados"];
		$database->update("TBL_CUSTOM_TORTILLA_PROYECTOS", ["ARCHIVADO"=> 1,"ACTIVO" => 0],["ID"=>$subcategoria->ID]);
		//$response["last"]= $database->last();
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_delete_proyecto_");

// ================ MOVER CATEGORIA ================= 
	$router->map( 'GET', "$entidad/categoria/mover/", function(){
		global $database, $INSTANCIA;
		$response = ["response"=>"success","message"=>"Registros actualizados"];
		$registro_actual = $database->get("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", "*", ["ID"=>$_REQUEST["categoria"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", "ORDEN", ["ID_INSTANCIA"=>$INSTANCIA]);
		if ($_REQUEST["pos"] == "arriba" && $registro_actual["ORDEN"] > $orden_min) {
			$registro_anterior = $database->get("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", "*", ["ORDEN[<]"=>$registro_actual["ORDEN"], "ACTIVO" => 1, "ORDER" => ["ORDEN" => "DESC"]]);
			$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID"=>$registro_anterior["ID"]]);
			//print_r($database->last());
			$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", ["ORDEN"=>$registro_anterior["ORDEN"]], ["ID"=>$registro_actual["ID"]]);	
		}
		if ($_REQUEST["pos"] == "abajo" && $registro_actual["ORDEN"] < $orden_max) {
			$registro_siguiente = $database->get("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", "*", ["ORDEN[>]"=>$registro_actual["ORDEN"], "ACTIVO" => 1, "ORDER" => ["ORDEN" => "ASC"]]);
			$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID"=>$registro_siguiente["ID"]]);
			$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1", ["ORDEN"=>$registro_siguiente["ORDEN"]], ["ID"=>$registro_actual["ID"]]);	
		}
		print_r(json_encode($response));
	}, $entidad."_mover_categoria");

// ================ GET SINGLE SUBCATEGORIA ================= 
	$get_directorio_subcategoria = new GetByDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2");
	$get_directorio_subcategoria->columns = ["ID_CATEGORIA_N1","NOMBRE_CATEGORIA_N2"];
	$get_directorio_subcategoria->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["subcategoria"]];
	$router->map( 'GET', "$entidad/subcategoria/", function(){
		global $get_directorio_subcategoria;
		$response = $get_directorio_subcategoria->execute();
		print_r(json_encode($response));
	}, $entidad."_get_directorio_subcategoria");

// ================ INSERT SUBCATEGORIA ================= 
	$insert_directorio_subcategoria = new InsertDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", ["ID_CATEGORIA_N1","NOMBRE_CATEGORIA_N2"]);
	$insert_directorio_subcategoria->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_directorio_subcategoria->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/subcategoria/", function() {
		global $insert_directorio_subcategoria, $database, $INSTANCIA;
		$json =	file_get_contents("php://input"); 
		$subcategoria =	json_decode($json); 
		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", "ORDEN", ["ID_INSTANCIA"=>$INSTANCIA,"ID_CATEGORIA_N1"=>$subcategoria->ID_CATEGORIA_N1]);
		$insert_directorio_subcategoria->add_external_value("ORDEN", $orden_max + 1);
		$response = $insert_directorio_subcategoria->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_directorio_subcategoria");

// ================ UPDATE SUBCATEGORIA ================= 
	$update_directorio_subcategoria = new UpdateDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", ["ID_CATEGORIA_N1","NOMBRE_CATEGORIA_N1"],"ID");
	$update_directorio_subcategoria->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$update_directorio_subcategoria->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/subcategoria/", function() {
		global $update_directorio_subcategoria;
		$response = $update_directorio_subcategoria->execute();
		print_r(json_encode($response));
	}, $entidad."_update_directorio_subcategoria");

// ================ DELETE SUBCATEGORIA ================= 
	$router->map( 'DELETE', "$entidad/subcategoria/", function() {
		global $database, $USUARIO;
		$response = ["response" => "success", "message" => "Datos eliminados"];
		$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", ["ACTIVO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID"=>$_REQUEST["subcategoria"]]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_delete_directorio_subcategoria");

// ================ MOVER SUBCATEGORIA ================= 
	$router->map( 'GET', "$entidad/subcategoria/mover/", function(){
		global $database, $INSTANCIA;
		$response = ["response"=>"success","message"=>"Registros actualizados"];
		$registro_actual = $database->get("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", "*", ["ID"=>$_REQUEST["subcategoria"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", "ORDEN", ["ID_INSTANCIA"=>$INSTANCIA,"ID_CATEGORIA_N1"=>$registro_actual["ID_CATEGORIA_N1"]]);
		if ($_REQUEST["pos"] == "arriba" && $registro_actual["ORDEN"] > $orden_min) {
			$registro_anterior = $database->get("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", "*", ["ID_CATEGORIA_N1"=>$registro_actual["ID_CATEGORIA_N1"], "ORDEN[<]"=>$registro_actual["ORDEN"], "ACTIVO" => 1, "ORDER" => ["ORDEN" => "DESC"]]);
			$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID" => $registro_anterior["ID"]]);
			//print_r($database->last());
			$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", ["ORDEN"=>$registro_anterior["ORDEN"]], ["ID"=>$registro_actual["ID"]]);	
		}
		if ($_REQUEST["pos"] == "abajo" && $registro_actual["ORDEN"] < $orden_max) {
			$registro_siguiente = $database->get("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", "*", ["ID_CATEGORIA_N1"=>$registro_actual["ID_CATEGORIA_N1"],"ORDEN[>]"=>$registro_actual["ORDEN"], "ACTIVO" => 1, "ORDER" => ["ORDEN" => "ASC"]]);
			$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID" => $registro_siguiente["ID"]]);
			$database->update("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2", ["ORDEN"=>$registro_siguiente["ORDEN"]], ["ID"=>$registro_actual["ID"]]);	
		}
		print_r(json_encode($response));
	}, $entidad."_mover_subcategoria");

// ================ GET ALL CATEGORIAS ================= 
	$get_directorio_categorias = new GetDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N1");
	$get_directorio_categorias->columns = ["ID", "NOMBRE_CATEGORIA_N1"];
	$get_directorio_categorias->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER"=>"ORDEN"];
	$router->map( 'GET', "$entidad/categorias/", function(){
		global $get_directorio_categorias;
		$response = $get_directorio_categorias->execute();
		print_r(json_encode($response));
	}, $entidad."get_directorio_categorias");

// ================ GET ALL SUBCATEGORIAS ================= 
	$get_directorio_subcategorias = new GetDBOperation("TBL_CUSTOM_TORTILLA_CATEGORIAS_N2");
	$get_directorio_subcategorias->columns = ["ID", "NOMBRE_CATEGORIA_N2"];
	$get_directorio_subcategorias->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_CATEGORIA_N1" => $_REQUEST["id_cat1"]], "a" => 1, "ORDER"=>"ORDEN"];
	$router->map( 'GET', "$entidad/subcategorias/", function(){
		global $get_directorio_subcategorias;
		$response = $get_directorio_subcategorias->execute();
		print_r(json_encode($response));
	}, $entidad."get_directorio_subcategorias");

// ================ GET ALL CATEGORIAS BY PROYECTO ================= 
	$get_directorio_categorias_byproyecto = new GetDBOperation("TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS");
	$get_directorio_categorias_byproyecto->columns = ["ID_CATEGORIA_N1", "ID_CATEGORIA_N2"];
	$get_directorio_categorias_byproyecto->where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/categorias_byproyecto/", function(){
		global $get_directorio_categorias_byproyecto;
		$response = $get_directorio_categorias_byproyecto->execute();
		print_r(json_encode($response));
	}, $entidad."get_directorio_categorias_byproyecto");

// ================ GET ALL UBICACIONES_N1 WITH UBICACIONES_N2 ================= 
	$get_directorio_ubicaciones_n1 = new GetDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N1");
	$get_directorio_ubicaciones_n1->columns = ["ID(ID_UBICACION_N1)", "NOMBRE_UBICACION_N1", "ORDEN"];
	$get_directorio_ubicaciones_n1->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/ubicaciones_n1/ubicaciones_n2/", function(){
		global $get_directorio_ubicaciones_n1, $INSTANCIA, $database;
		$response = $get_directorio_ubicaciones_n1->execute();
		if($response["response"] == "success") {
			$ubicaciones_n1 = $response["data"];
			foreach ($ubicaciones_n1 as $key => $ubicacion_n1) {
				$get_directorio_ubicaciones_n2 = new GetDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N2");
				$get_directorio_ubicaciones_n2->columns = ["ID(ID_UBICACION_N2)", "NOMBRE_UBICACION_N2", "ORDEN"];
				$get_directorio_ubicaciones_n2->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_UBICACION_N1" => $ubicacion_n1["ID_UBICACION_N1"], "ACTIVO" => 1, "ORDER" => "ORDEN"];
				$ubicaciones_n2 = $get_directorio_ubicaciones_n2->execute();
				if($ubicaciones_n2["response"] == "success") {
					$ubicaciones_n1[$key]["UBICACIONES_N2"] = $ubicaciones_n2["data"];
				}else {
					$ubicaciones_n1[$key]["UBICACIONES_N2"] = [];
				}
			}
			$response["data"] = $ubicaciones_n1;
		}
		print_r(json_encode($response));
	}, $entidad."get_directorio_ubicaciones_m1_n2");

// ================ GET ALL UBICACION_N1 ================= 
	$get_directorio_ubiN1 = new GetDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N1");
	$get_directorio_ubiN1->columns = ["ID", "NOMBRE_UBICACION_N1"];
	$get_directorio_ubiN1->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/ubicacion_n1/", function(){
		global $get_directorio_ubiN1;
		$response = $get_directorio_ubiN1->execute();
		print_r(json_encode($response));
	}, $entidad."get_directorio_ubiN1");

// ================ GET SINGLE UBICACION_N1 ================= 
	$get_directorio_ubicacion_n1 = new GetByDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N1");
	$get_directorio_ubicacion_n1->columns = ["NOMBRE_UBICACION_N1"];
	$get_directorio_ubicacion_n1->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["ubicacion_n1"]];
	$router->map( 'GET', "$entidad/ubicacion__n1/", function(){
		global $get_directorio_ubicacion_n1;
		$response = $get_directorio_ubicacion_n1->execute();
		print_r(json_encode($response));
	}, $entidad."_get_directorio_ubicacion_n1");

// ================ INSERT UBICACION_N1 ================= 
	$insert_directorio_ubicacion_n1 = new InsertDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N1", ["NOMBRE_UBICACION_N1"]);
	$insert_directorio_ubicacion_n1->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_directorio_ubicacion_n1->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/ubicacion_n1/", function() {
		global $insert_directorio_ubicacion_n1, $database;
		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_UBICACION_N1", "ORDEN");
		$insert_directorio_ubicacion_n1->add_external_value("ORDEN", $orden_max + 1);
		$response = $insert_directorio_ubicacion_n1->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_directorio_ubicacion_n1");

// ================ UPDATE UBICACION_N1 ================= 
	$update_directorio_ubicacion_n1 = new UpdateDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N1", ["NOMBRE_UBICACION_N1"],"ID");
	$update_directorio_ubicacion_n1->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/ubicacion_n1/", function() {
		global $update_directorio_ubicacion_n1;
		$response = $update_directorio_ubicacion_n1->execute();
		print_r(json_encode($response));
	}, $entidad."_update_directorio_ubicacion_n1");

// ================ DELETE UBICACION_N1 ================= 
	$router->map( 'DELETE', "$entidad/ubicacion_n1/", function() {
		global $database, $USUARIO;
		$response = ["response" => "success", "message" => "Datos eliminados"];
		$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N1", ["ACTIVO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID"=>$_REQUEST["ubicacion_n1"]]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_delete_directorio_ubicacion_n1");

// ================ MOVER UBICACION_N1 ================= 
	$router->map( 'GET', "$entidad/ubicacion_n1/mover/", function(){
		global $database, $INSTANCIA;
		$response = ["response"=>"success","message"=>"Registros actualizados"];
		$registro_actual = $database->get("TBL_CUSTOM_TORTILLA_UBICACION_N1", "*", ["ID"=>$_REQUEST["ubicacion_n1"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_UBICACION_N1", "ORDEN", ["ID_INSTANCIA"=>$INSTANCIA]);
		if ($_REQUEST["pos"] == "arriba" && $registro_actual["ORDEN"] > $orden_min) {
			$registro_anterior = $database->get("TBL_CUSTOM_TORTILLA_UBICACION_N1", "*", ["ORDEN[<]"=>$registro_actual["ORDEN"], "ACTIVO" => 1, "ORDER" => ["ORDEN" => "DESC"]]);
			$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N1", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID"=>$registro_anterior["ID"]]);
			//print_r($database->last());
			$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N1", ["ORDEN"=>$registro_anterior["ORDEN"]], ["ID"=>$registro_actual["ID"]]);	
		}
		if ($_REQUEST["pos"] == "abajo" && $registro_actual["ORDEN"] < $orden_max) {
			$registro_siguiente = $database->get("TBL_CUSTOM_TORTILLA_UBICACION_N1", "*", ["ORDEN[>]"=>$registro_actual["ORDEN"], "ACTIVO" => 1, "ORDER" => ["ORDEN" => "ASC"]]);
			$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N1", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID"=>$registro_siguiente["ID"]]);
			$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N1", ["ORDEN"=>$registro_siguiente["ORDEN"]], ["ID"=>$registro_actual["ID"]]);	
		}
		print_r(json_encode($response));
	}, $entidad."_mover_ubicacion_n1");

// ================ GET ALL UBICACION_N2 ================= 
	$get_directorio_ubiN2 = new GetDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N2");
	$get_directorio_ubiN2->columns = ["ID", "NOMBRE_UBICACION_N2"];
	$get_directorio_ubiN2->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ID_UBICACION_N1" => $_REQUEST["id_ub1"]], "ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/ubicacion_n2/", function(){
		global $get_directorio_ubiN2;
		$response = $get_directorio_ubiN2->execute();
		print_r(json_encode($response));
	}, $entidad."get_directorio_ubiN2");

// ================ GET SINGLE UBICACION_N2 ================= 
	$get_directorio_ubicacion_n2 = new GetByDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N2");
	$get_directorio_ubicacion_n2->columns = ["ID_UBICACION_N1","NOMBRE_UBICACION_N2"];
	$get_directorio_ubicacion_n2->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["ubicacion_n2"]];
	$router->map( 'GET', "$entidad/ubicacion__n2/", function(){
		global $get_directorio_ubicacion_n2;
		$response = $get_directorio_ubicacion_n2->execute();
		print_r(json_encode($response));
	}, $entidad."_get_directorio_ubicacion_n2");

// ================ INSERT UBICACION_N2 ================= 
	$insert_directorio_ubicacion_n2 = new InsertDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N2", ["ID_UBICACION_N1","NOMBRE_UBICACION_N2"]);
	$insert_directorio_ubicacion_n2->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_directorio_ubicacion_n2->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/ubicacion_n2/", function() {
		global $insert_directorio_ubicacion_n2, $database, $INSTANCIA;
		$json =	file_get_contents("php://input"); 
		$ubicacion_n2 =	json_decode($json); 
		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_UBICACION_N2", "ORDEN", ["ID_INSTANCIA"=>$INSTANCIA,"ID_UBICACION_N1"=>$ubicacion_n2->ID_UBICACION_N1]);
		$insert_directorio_ubicacion_n2->add_external_value("ORDEN", $orden_max + 1);
		$response = $insert_directorio_ubicacion_n2->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_directorio_ubicacion_n2");

// ================ UPDATE UBICACION_N2 ================= 
	$update_directorio_ubicacion_n2 = new UpdateDBOperation("TBL_CUSTOM_TORTILLA_UBICACION_N2", ["ID_UBICACION_N1","NOMBRE_UBICACION_N2"],"ID");
	$update_directorio_ubicacion_n2->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$update_directorio_ubicacion_n2->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/ubicacion_n2/", function() {
		global $update_directorio_ubicacion_n2;
		$response = $update_directorio_ubicacion_n2->execute();
		print_r(json_encode($response));
	}, $entidad."_update_directorio_ubicacion_n2");

// ================ DELETE UBICACION_N2 ================= 
	$router->map( 'DELETE', "$entidad/ubicacion_n2/", function() {
		global $database, $USUARIO;
		$response = ["response" => "success", "message" => "Datos eliminados"];
		$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N2", ["ACTIVO" => 0, "USUARIO_ACTUALIZACION" => $USUARIO], ["ID"=>$_REQUEST["ubicacion_n2"]]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_delete_directorio_ubicacion_n2");

// ================ MOVER UBICACION_N2 ================= 
	$router->map( 'GET', "$entidad/ubicacion_n2/mover/", function(){
		global $database, $INSTANCIA;
		$response = ["response"=>"success","message"=>"Registros actualizados"];
		$registro_actual = $database->get("TBL_CUSTOM_TORTILLA_UBICACION_N2", "*", ["ID"=>$_REQUEST["ubicacion_n2"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_UBICACION_N2", "ORDEN", ["ID_INSTANCIA"=>$INSTANCIA,"ID_UBICACION_N1"=>$registro_actual["ID_UBICACION_N1"]]);
		if ($_REQUEST["pos"] == "arriba" && $registro_actual["ORDEN"] > $orden_min) {
			$registro_anterior = $database->get("TBL_CUSTOM_TORTILLA_UBICACION_N2", "*", ["ID_UBICACION_N1"=>$registro_actual["ID_UBICACION_N1"], "ORDEN[<]"=>$registro_actual["ORDEN"], "ACTIVO" => 1, "ORDER" => ["ORDEN" => "DESC"]]);
			$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N2", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID" => $registro_anterior["ID"]]);
			//print_r($database->last());
			$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N2", ["ORDEN"=>$registro_anterior["ORDEN"]], ["ID"=>$registro_actual["ID"]]);	
		}
		if ($_REQUEST["pos"] == "abajo" && $registro_actual["ORDEN"] < $orden_max) {
			$registro_siguiente = $database->get("TBL_CUSTOM_TORTILLA_UBICACION_N2", "*", ["ID_UBICACION_N1"=>$registro_actual["ID_UBICACION_N1"],"ORDEN[>]"=>$registro_actual["ORDEN"], "ACTIVO" => 1, "ORDER" => ["ORDEN" => "ASC"]]);
			$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N2", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID" => $registro_siguiente["ID"]]);
			$database->update("TBL_CUSTOM_TORTILLA_UBICACION_N2", ["ORDEN"=>$registro_siguiente["ORDEN"]], ["ID"=>$registro_actual["ID"]]);	
		}
		print_r(json_encode($response));
	}, $entidad."_mover_ubicacion_n2");

// ================ GET ALL UBICACIONES BY PROYECTO ================= 
	$get_directorio_ubicaciones_byproyecto = new GetDBOperation("TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES");
	$get_directorio_ubicaciones_byproyecto->columns = ["ID_UBICACION_N1", "ID_UBICACION_N2"];
	$get_directorio_ubicaciones_byproyecto->where = ["ID_PROYECTO" => $_REQUEST["proyecto"]];
	$router->map( 'GET', "$entidad/ubicaciones_byproyecto/", function(){
		global $get_directorio_ubicaciones_byproyecto;
		$response = $get_directorio_ubicaciones_byproyecto->execute();
		print_r(json_encode($response));
	}, $entidad."get_directorio_ubicaciones_byproyecto");

// ================ INSERT PROYECTO ================= 
	$insert_directorio_proyecto = new InsertDBOperation("TBL_CUSTOM_TORTILLA_PROYECTOS", ["ID_CATEGORIA_N1","ID_CATEGORIA_N2","ID_UBICACION_N1","ID_UBICACION_N2", "NOMBRE_PROYECTO","IMAGEN_PRINCIPAL","PERMALINK","DESCRIPCION_PROYECTO","PRODUCTOS_SERVICIOS","DIRECCION_COMPLETA","MAPA_GOOGLE","TELEFONO","EMAIL","FACEBOOK_TEXTO","FACEBOOK","INSTAGRAM","INSTAGRAM_TEXTO","HORARIOS","TIPO_MAIZ","ENTREGAS_DOMICILIO","ENVIOS"]);
	$insert_directorio_proyecto->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/proyecto/", function(){
		global $insert_directorio_proyecto, $database, $INSTANCIA;
		$response = $insert_directorio_proyecto->execute();
		print_r(json_encode($response));

	}, $entidad."_insert_ecomm_proyecto");

// ================ UPDATE PROYECTO ================= 
	$update_directorio_proyecto = new UpdateDBOperation("TBL_CUSTOM_TORTILLA_PROYECTOS",  ["ID_CATEGORIA_N1","ID_CATEGORIA_N2","ID_UBICACION_N1","ID_UBICACION_N2", "NOMBRE_PROYECTO","IMAGEN_PRINCIPAL","PERMALINK","DESCRIPCION_PROYECTO","PRODUCTOS_SERVICIOS","DIRECCION_COMPLETA","MAPA_GOOGLE","TELEFONO","EMAIL","FACEBOOK_TEXTO","FACEBOOK","INSTAGRAM_TEXTO","INSTAGRAM","HORARIOS","TIPO_MAIZ","ENTREGAS_DOMICILIO","ENVIOS","ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/proyecto/", function(){
		global $update_directorio_proyecto, $database;
		$response = $update_directorio_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."_update_ecomm_proyecto");

// ================ GET ALL FOTOS DE PROYECTO ================= 
	$get_fotos_proyecto = new GetDBOperation("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS");
	$get_fotos_proyecto->columns = ["ID", "IMAGEN", "ORDEN"];
	$get_fotos_proyecto->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"]],
										 "BORRADO" => 0,"ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/proyecto/fotos/", function(){
		global $get_fotos_proyecto;
		$response = $get_fotos_proyecto->execute();
		print_r(json_encode($response));
	}, $entidad."get_fotos_proyecto");
		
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
				// DEFAULT NAME
				$file = $_FILES["file"]["name"];

				// FORMAT NAME
				$fileName = str_replace(" ", "_", $file);
				$ext = pathinfo($fileName, PATHINFO_EXTENSION);
				$fileName = str_replace(".webp", "", $fileName);
				$fileName = str_replace(".png", "", $fileName);
				$fileName = str_replace(".jpg", "", $fileName);
				$fileName = str_replace(".jpeg", "", $fileName);
				$fileName = $fileName . "_directorio_del_maiz_" . md5(date("YmdHisu").uniqid()) . "." . $ext;

		 		$moved = move_uploaded_file($_FILES["file"]["tmp_name"],$output_dir."/".$fileName);
		 		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", "ORDEN",
										["ID_INSTANCIA"=>$INSTANCIA, 
										"ID_PROYECTO"=>$_POST["id_proyecto"]]
									);
		 		if ($moved) {

		 			print_r($_POST["padre"]);
					$insert_carpeta_archivo = new InsertDBOperation("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", []);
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

// ================== DELETE FOTO_PROYECTO =======================
	$router->map( 'PUT', "$entidad/proyecto/borrar/foto/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID, $response, $id_foto;

		$id_foto	= 	$_REQUEST["foto"];
		$response 	= 	array("response"=>"success");
		
		$database->action(function($database) {
			
			global $INSTANCIA, $response, $id_foto;
			$registro_select = $database->get("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", "*", ["ID"=>$_REQUEST["foto"]]);
			if ($database->error) {
				$response = ["response"=>"error", "message" => "Datos Obtenidos","error"=>$database->error()[2]];
				return false;
			}

			// Recorrer -1 el ORDEN de todos los registros posteriores al registro seleccionado
			$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", 
				["ORDEN[-]"=>1], 
				["ORDEN[>]"=>$registro_select["ORDEN"],  "ID_PROYECTO"=>$registro_select["ID_PROYECTO"]]
			);
			if ($database->error) {
				$response = ["response"=>"error", "message" => "Datos Obtenidos","error"=>$database->error()[2]];
				return false;
			}

			$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS",
				[
					"ORDEN" => 0,
					"BORRADO" => 1
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_PROYECTO" => $registro_select["ID_PROYECTO"],
					"ID" => $id_foto
				] //WHERE
			);
			if ($database->error) {
				$response = ["response"=>"error", "message" => "Datos Obtenidos","error"=>$database->error()[2]];
				return false;
			}

		});

		print_r(json_encode($response));

	}, $entidad."_delete_foto_proyecto");

// ================== DELETE FOTO_PROYECTO =======================
$router->map( 'PUT', "$entidad/proyecto/eliminar/fotos/", function(){

	global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

	$id_proyecto	= 	$_REQUEST["proyecto"];
	$response 	= 	array("response"=>"success");

		$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS",
			[
				"ORDEN" => 0,
				"BORRADO" => 1
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PROYECTO" => $id_proyecto
			] //WHERE
		);
		if ($database->error) {
			$response = ["response"=>"error", "message" => "Datos Obtenidos","error"=>$database->error()[2]];
			return false;
		}

	print_r(json_encode($response));

}, $entidad."_delete_photo_project");



// ================ MOVER FOTO DE PROYECTO ================= 
	$router->map( 'PUT', "$entidad/proyecto/foto/mover/", function(){
		global $database, $INSTANCIA;


		$registro_actual = $database->get("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", "*", ["ID"=>$_REQUEST["foto"]]);
		$orden_min = 1;
		$orden_max = $database->max("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", "ORDEN",
										["ID_INSTANCIA"=>$registro_actual["ID_INSTANCIA"], 
										"ID_PROYECTO"=>$registro_actual["ID_PROYECTO"]]
									);
		if ($_REQUEST["pos"] == "izquierda") {
			$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "ORDEN"=>$registro_actual["ORDEN"]-1]);	
			$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]-1], ["ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "ID"=>$registro_actual["ID"]]);	
		}

		if ($_REQUEST["pos"] == "derecha") {
			$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]], ["ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "ORDEN"=>$registro_actual["ORDEN"]+1]);
			$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", ["ORDEN"=>$registro_actual["ORDEN"]+1], ["ID_PROYECTO" => $registro_actual["ID_PROYECTO"], "ID"=>$registro_actual["ID"]]);	
		}

		print_r(json_encode($registro_actual));

	}, $entidad."_mover_proyecto_foto");

// ================ UPDATE ORDEN FOTOS PROYECTOS ================= 
	// EL servicio actualizara el orden de las fotos de los proyectos de acuerdo al proyecto y al id 
	$router->map( 'PUT', "$entidad/fotos_proyecto/orden/", function() {
		global $database, $INSTANCIA, $response, $proyectos_id, $USUARIO;
		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
		$proyectos_id = $database->select("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", ['ID_PROYECTO' => Medoo\Medoo::raw('DISTINCT(ID_PROYECTO)')], ["ID_INSTANCIA" => $INSTANCIA, "ORDER" => ["ID_PROYECTO" => "ASC"]]);
		$database->action(function($database) {
			global $INSTANCIA, $response, $proyectos_id, $USUARIO;
			$error = false;			
			foreach ($proyectos_id as $key1 => $proyecto_id) {
				$fotos_proyecto_id = $database->select("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", "ID", ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $proyecto_id["ID_PROYECTO"], "ORDER" => ["ID" => "ASC"]]);
				foreach ($fotos_proyecto_id as $key2 => $foto_proyecto_id) {
					$orden = $key2 + 1;
					$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_FOTOS", ["ORDEN" => $orden, "USUARIO_ACTUALIZACION" => $USUARIO],["ID" => $foto_proyecto_id,"ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $proyecto_id["ID_PROYECTO"]]);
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


// ================ INSERT PROYECTO-CATEGORIA ================= 
	$insert_proyecto_categoria = new InsertDBOperation("TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS", 
															["ID_PROYECTO", "ID_CATEGORIA_N1"]);
	$router->map( 'POST', "$entidad/proyecto-categoria/", function(){
		global $insert_proyecto_categoria;
		$response = $insert_proyecto_categoria->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_proyecto_categoria");

// ================ INSERT PROYECTO-CATEGORIA-SUBCATEGORIA ================= 
	$insert_proyecto_categoria_subcategoria = new InsertDBOperation("TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS", 
															["ID_PROYECTO", "ID_CATEGORIA_N1", "ID_CATEGORIA_N2"]);
	$router->map( 'POST', "$entidad/proyecto-categoria-subcategoria/", function(){
		global $insert_proyecto_categoria_subcategoria;
		$response = $insert_proyecto_categoria_subcategoria->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_proyecto_categoria_subcategoria");

// ================ DELETE PROYECTO-CATEGORIA ================= 
	$router->map( 'DELETE', "$entidad/proyecto-categoria/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS",
			[
				"ARCHIVADO" => 1,
			],
			[
				"ID_PROYECTO"=>$objeto->ID_PROYECTO,
				"ID_CATEGORIA_N1"=>$objeto->ID_CATEGORIA_N1,
			] //WHERE
		);

		$response["operation"] = "DELETE";
		$response["data"] = $objeto;
		$response["message"] = $data;
		print_r(json_encode($response));

	}, $entidad."_delete_proyecto_categoria");

// ================ DELETE PROYECTO-CATEGORIA-SUBCATEGORIA ================= 
	$router->map( 'DELETE', "$entidad/proyecto-categoria-subcategoria/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$database->update("TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS",
			[
				"ARCHIVADO" => 1,
			],
			[
				"ID_PROYECTO"=>$objeto->ID_PROYECTO,
				"ID_CATEGORIA_N1"=>$objeto->ID_CATEGORIA_N1,
				"ID_CATEGORIA_N2"=>$objeto->ID_CATEGORIA_N2,
			] //WHERE
		);

		$response["operation"] = "DELETE";
		$response["data"] = $objeto;
		$response["message"] = $data;
		print_r(json_encode($response));

	}, $entidad."_delete_proyecto_categoria_subcategoria");

// ================ INSERT PROYECTO-UBICACION-N1 ================= 
	$insert_proyecto_ubicacion_n1 = new InsertDBOperation("TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES", 
															["ID_PROYECTO", "ID_UBICACION_N1"]);
	$router->map( 'POST', "$entidad/proyecto-ubicacion-n1/", function(){
		global $insert_proyecto_ubicacion_n1;
		$response = $insert_proyecto_ubicacion_n1->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_proyecto_ubicacion_n1");

// ================ INSERT PROYECTO-UBICACION-N1-UBIACION-N2 ================= 
	$insert_proyecto_ubicacion_n1_ubicacion_n2 = new InsertDBOperation("TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES", 
															["ID_PROYECTO", "ID_UBICACION_N1", "ID_UBICACION_N2"]);
	$router->map( 'POST', "$entidad/proyecto-ubicacion-n1-ubicacion-n2/", function(){
		global $insert_proyecto_ubicacion_n1_ubicacion_n2;
		$response = $insert_proyecto_ubicacion_n1_ubicacion_n2->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_proyecto_ubicacion_n1_ubicacion_n2");

// ================ DELETE PROYECTO-UBICACION-N1 ================= 
	$router->map( 'DELETE', "$entidad/proyecto-ubicacion-n1/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->delete(
			"TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES", // FROM
			["AND" => ["ID_PROYECTO"=>$objeto->ID_PROYECTO,
						"ID_UBICACION_N1"=>$objeto->ID_UBICACION_N1,
						]
					] //WHERE
		);

		$response["operation"] = "DELETE";
		$response["data"] = $objeto;
		$response["message"] = $data;
		print_r(json_encode($response));

	}, $entidad."_delete_proyecto_ubicacion_n1");

// ================ DELETE PROYECTO-UBICACION-N1-UBIACION-N2 ================= 
	$router->map( 'DELETE', "$entidad/proyecto-ubicacion-n1-ubicacion-n2/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->delete(
			"TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES", // FROM
			["AND" => ["ID_PROYECTO"=>$objeto->ID_PROYECTO,
						"ID_UBICACION_N1"=>$objeto->ID_UBICACION_N1,
						"ID_UBICACION_N2"=>$objeto->ID_UBICACION_N2,
						]
					] //WHERE
		);

		$response["operation"] = "DELETE";
		$response["data"] = $objeto;
		$response["message"] = $data;
		print_r(json_encode($response));

	}, $entidad."_delete_proyecto_ubicacion_n1_ubicacion_n2");


// ================ GET REPORTE CATEGORIA UBICACION =================
$router->map( 'GET', "$entidad/reporte-categoria-ubicacion/", function() {
	global $database, $INSTANCIA;
	
	$data_categorias = $database->query(
		"SELECT MIN(C.ID) AS 'ID', C.NOMBRE_CATEGORIA_N1, COUNT(DISTINCT P.ID_PROYECTO) AS 'CANTIDAD'
		FROM TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS P
		LEFT JOIN TBL_CUSTOM_TORTILLA_CATEGORIAS_N1 C
		ON P.ID_CATEGORIA_N1 = C.ID
		WHERE P.ARCHIVADO = 0
		GROUP BY C.NOMBRE_CATEGORIA_N1
		ORDER BY ID"
	)->fetchAll();
	
	$data_subcategorias = $database->query(
		"SELECT MIN(C.ID) AS 'ID', C.NOMBRE_CATEGORIA_N2, COUNT(DISTINCT P.ID_PROYECTO) AS 'CANTIDAD'
		FROM TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS P
		LEFT JOIN TBL_CUSTOM_TORTILLA_CATEGORIAS_N2 C
		ON P.ID_CATEGORIA_N2 = C.ID
		WHERE P.ARCHIVADO = 0
		GROUP BY C.NOMBRE_CATEGORIA_N2
		ORDER BY ID"
	)->fetchAll();

	$data_ubicaciones = $database->query(
		"SELECT MIN(C.ID) AS 'ID', C.NOMBRE_UBICACION_N1, COUNT(DISTINCT P.ID_PROYECTO) AS 'CANTIDAD'
		FROM TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES P
		LEFT JOIN TBL_CUSTOM_TORTILLA_UBICACION_N1 C
		ON P.ID_UBICACION_N1 = C.ID
		WHERE P.ARCHIVADO = 0
		GROUP BY C.NOMBRE_UBICACION_N1
		ORDER BY ID"
	)->fetchAll();

	$data_ubicaciones_n2 = $database->query(
		"SELECT MIN(C.ID) AS 'ID', C.NOMBRE_UBICACION_N2, COUNT(DISTINCT P.ID_PROYECTO) AS 'CANTIDAD'
		FROM TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES P
		LEFT JOIN TBL_CUSTOM_TORTILLA_UBICACION_N2 C
		ON P.ID_UBICACION_N2 = C.ID
		WHERE P.ARCHIVADO = 0
		GROUP BY C.NOMBRE_UBICACION_N2
		ORDER BY ID"
	)->fetchAll();

	$data = array(
		"success" => true,
		"data" => array(
			"categorias" => $data_categorias,
			"subcategorias" => $data_subcategorias,
			"ubicaciones_n1" => $data_ubicaciones,
			"ubicaciones_n2" => $data_ubicaciones_n2
		)
	);

	echo json_encode($data);
}, $entidad."_get_reporte_catetoria_ubicacion");

// ================ GET REPORTE CATEGORIA UBICACION (PROYECTOS) =================
$router->map( 'GET', "$entidad/reporte-categoria-ubicacion/proyecto", function() {
	global $database;

	$id = $_GET["id"];
	$type = $_GET["type"];

	if($id == "null") $id = null;

	$data = "";
	 
	//Consultas nueva
	 if($type == "categoria_n1"){
		$data = $database->select(
			'TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS', //FROM
			['[>]TBL_CUSTOM_TORTILLA_PROYECTOS' => ['ID_PROYECTO' => 'ID']], //LEFT JOIN
			'TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO', // GET
			[
				'TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS.ARCHIVADO' => 0,
				'TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS.ID_CATEGORIA_N1' => $id,
				'GROUP' => 'TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO',
				'ORDER' => [
					'TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS.ID_PROYECTO' => 'ASC'
				]
			] // WHERE
		);
	 }else if($type == "categoria_n2"){
		$data = $database->select(
			'TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS', //FROM
			['[>]TBL_CUSTOM_TORTILLA_PROYECTOS' => ['ID_PROYECTO' => 'ID']], //LEFT JOIN
			'TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO', // GET
			// ['TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO' => Medoo\Medoo::raw(" DISTINCT (TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO)")], // GET
			[
				'TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS.ARCHIVADO' => 0,
				'TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS.ID_CATEGORIA_N2' => $id,
				'GROUP' => 'TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO',
				'ORDER' => [
					'TBL_CUSTOM_TORTILLA_PROYECTO_CATEGORIAS.ID_PROYECTO' => 'ASC'
				]
			] // WHERE
		);
	 }else if($type == "ubicacion_n1"){
		 $data = $database->select(
			 'TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES', // FROM
			 // LEFT JOIN
			 [
				 '[>]TBL_CUSTOM_TORTILLA_PROYECTOS' => ['ID_PROYECTO' => 'ID']
			 ],
			 //GET
			 'TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO',
			 // WHERE
			 [
				'TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ARCHIVADO' => 0,
				 'TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ID_UBICACION_N1' => $id,
				 'GROUP' => 'TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO',
				 'ORDER' => [
					 'TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ID_PROYECTO' => 'ASC'
				 ]
			 ]
		 );
	 }else if($type == "ubicacion_n2"){
		$data = $database->select(
			'TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES', //FROM
			['[>]TBL_CUSTOM_TORTILLA_PROYECTOS' => ['ID_PROYECTO' => 'ID']], //LEFT JOIN
			'TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO', // GET
			[
				'TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ARCHIVADO' => 0,
				'TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ID_UBICACION_N2' => $id,
				'GROUP' => 'TBL_CUSTOM_TORTILLA_PROYECTOS.NOMBRE_PROYECTO',
				'ORDER' => [
					'TBL_CUSTOM_TORTILLA_PROYECTO_UBICACIONES.ID_PROYECTO' => 'ASC',
				]
			] // WHERE
		);
	 }

	//  if($type == "categoria_n1"){
	// 		$data = $database->select(
	//  		'TBL_CUSTOM_TORTILLA_PROYECTOS',
	//  		'NOMBRE_PROYECTO',
	//  		["ID_CATEGORIA_N1" => $id]
	//  	);
	//  }else if($type == "categoria_n2"){
	//  	$data = $database->select(
	//  		'TBL_CUSTOM_TORTILLA_PROYECTOS',
	//  		'NOMBRE_PROYECTO',
	//  		["ID_CATEGORIA_N2" => $id]
	//  	);
	//  }else if($type == "ubicacion_n1"){
	//  	$data = $database->select(
	//  		'TBL_CUSTOM_TORTILLA_PROYECTOS',
	//  		'NOMBRE_PROYECTO',
	//  		["ID_UBICACION_N1" => $id]
	//  	);
	//  }else if($type == "ubicacion_n2"){
	//  	$data = $database->select(
	//  		'TBL_CUSTOM_TORTILLA_PROYECTOS',
	//  		'NOMBRE_PROYECTO',
	//  		["ID_UBICACION_N2" => $id]
	//  	);
	//  }

	$data = array(
		"success" => true,
		"data" => $data
	);

	echo json_encode($data);
}, $entidad."_get_reporte_catetoria_ubicacion_proyecto");
?>
