<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/blog";


// ================ GET ALL ARTICULOS ================= 
	$get_blog_articulos = new GetDBOperation("TBL_BLOG_ARTICULOS");
	$get_blog_articulos->columns = ["ID", "CATEGORIA", "TITULO_ARTICULO", "AUTOR_ARTICULO", "IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "ARCHIVADO", "FECHA_CREACION", "FECHA_PUBLICACION"];
	$get_blog_articulos->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA],
										 "ORDER" => ["FECHA_CREACION" => "DESC"]];
	$router->map( 'GET', "$entidad/articulos/", function(){
		global $get_blog_articulos;
		$response = $get_blog_articulos->execute();
		print_r(json_encode($response));
	}, $entidad."get_blog_articulos");


// ================ GET SINGLE ARTICULO ================= 

	$get_blog_articulo = new GetByDBOperation("TBL_BLOG_ARTICULOS");
	$get_blog_articulo->columns = ["ID", "CATEGORIA", "TITULO_ARTICULO", "AUTOR_ARTICULO", "RESUMEN", "IMAGEN", "IMAGEN_M", "IMAGEN_S", "CAPTION_IMAGEN", "ALT_IMAGEN", "LINK_IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "FECHA_PUBLICACION", "ARCHIVADO", "FECHA_CREACION","ACTIVO"];
	$get_blog_articulo->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/articulo/", function(){
		global $get_blog_articulo;
		$response = $get_blog_articulo->execute();
		print_r(json_encode($response));
	}, $entidad."_get_blog_articulo");


// ================ INSERT ARTICULO ================= 

	$insert_blog_articulo = new InsertDBOperation("TBL_BLOG_ARTICULOS", ["CATEGORIA", "TITULO_ARTICULO", "AUTOR_ARTICULO", "RESUMEN", "IMAGEN", "IMAGEN_M", "IMAGEN_S", "CAPTION_IMAGEN", "ALT_IMAGEN", "LINK_IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "FECHA_PUBLICACION", "ARCHIVADO"]);
	$insert_blog_articulo->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/articulo/", function(){
		global $insert_blog_articulo, $database, $INSTANCIA;
		$response = $insert_blog_articulo->execute();

		$database->insert("TBL_BLOG_ARTICULO_SECCIONES", 
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID_ARTICULO"=>$response[id],
				"TIPO"=>"texto",
				"VALUE"=>"",
				"ORDEN"=>1,
			]
		);


		print_r(json_encode($response));
	}, $entidad."_insert_blog_articulo");
// ================ UPDATE ARTICULO-ACTIVO ================= 

	$update_blog_articulo_activo = new UpdateDBOperation("TBL_BLOG_ARTICULOS",  ["CATEGORIA", "TITULO_ARTICULO", "AUTOR_ARTICULO", "RESUMEN", "IMAGEN", "IMAGEN_M", "IMAGEN_S", "CAPTION_IMAGEN", "ALT_IMAGEN", "LINK_IMAGEN", "PERMALINK", "ETIQUETAS", "STATUS", "FECHA_PUBLICACION", "ARCHIVADO", "ACTIVO"], "ID");
	$router->map( 'PUT', "$entidad/articulo/activo/", function(){
		global $update_blog_articulo_activo, $database;
		$response = $update_blog_articulo_activo->execute();
		print_r(json_encode($response));
	}, $entidad."_update_blog_articulo_activo");

// ================ GET ALL SECCIONES DE UN ARTICULO ================= 
	$get_secciones_de_aticulo = new GetDBOperation("TBL_BLOG_ARTICULO_SECCIONES");
	$get_secciones_de_aticulo->columns = ["ID", "TIPO", "VALUE", "ORDEN"];
	$get_secciones_de_aticulo->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_ARTICULO" => $_REQUEST["articulo"], "ACTIVO" => 1],
										 "ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/articulo/secciones/", function(){
		global $get_secciones_de_aticulo;
		$response = $get_secciones_de_aticulo->execute();
		// $get_secciones_de_aticulo->print_last_query();
		print_r(json_encode($response));
	}, $entidad."get_secciones_de_aticulo");


// ================ UPDATE SECCION DE ARTICULO ================= 
	$update_blog_articulo_seccion = new UpdateDBOperation("TBL_BLOG_ARTICULO_SECCIONES",  ["VALUE"], "ID");
	$router->map( 'PUT', "$entidad/articulo/seccion/", function(){
		global $update_blog_articulo_seccion;
		$response = $update_blog_articulo_seccion->execute();
		print_r(json_encode($response));
	}, $entidad."_update_blog_articulo_seccion");



// ================ INSERTAR SECCION DE ARTICULO ================= 
	$router->map( 'POST', "$entidad/articulo/seccion/", function(){
		global $database, $INSTANCIA;


		$registro_select = $database->get("TBL_BLOG_ARTICULO_SECCIONES", "*", ["ID"=>$_REQUEST["seccion"]]);
		// var_dump($registro_select);

		// Recorrer +1 el ORDEN de todos los registros posteriores al registro seleccionado
		$database->update("TBL_BLOG_ARTICULO_SECCIONES", 
			["ORDEN[+]"=>1], 
			["ORDEN[>]"=>$registro_select["ORDEN"],  "ID_ARTICULO"=>$registro_select["ID_ARTICULO"]]
		);

		$database->insert("TBL_BLOG_ARTICULO_SECCIONES", 
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID_ARTICULO"=>$registro_select["ID_ARTICULO"],
				"TIPO"=>$_REQUEST["tipo"],
				"VALUE"=>"",
				"ORDEN"=>$registro_select["ORDEN"]+1,
			]
		);
		

		print_r(json_encode($registro_select));

	}, $entidad."_insert_blog_articulo_seccion");




// ================ MOVER SECCION DE ARTICULO ================= 
	$router->map( 'PUT', "$entidad/articulo/seccion/mover/", function(){
		global $database, $INSTANCIA;
		//ORDENAR ARTICULOS SECCION
		$registro = $database->get("TBL_BLOG_ARTICULO_SECCIONES", "*", ["ID"=>$_REQUEST["seccion"]]);
		$articulos =  $database->select("TBL_BLOG_ARTICULO_SECCIONES","*",["ID_INSTANCIA"=>$registro["ID_INSTANCIA"],"ID_ARTICULO"=>$registro["ID_ARTICULO"],"ORDER" => ["ACTIVO"=> "DESC", "ORDEN"]]);
		foreach ($articulos as $key => $value) {
			if ($value["ORDEN"] != ($key+1) && $value["ACTIVO"]==1) {
				$database->update("TBL_BLOG_ARTICULO_SECCIONES", ["ORDEN"=>($key+1)], ["ID"=> $value["ID"]]);	
			}elseif($value["ORDEN"] != ($key+1) && $value["ACTIVO"]==0){
				$database->update("TBL_BLOG_ARTICULO_SECCIONES", ["ORDEN"=>($key+1)], ["ID"=> $value["ID"]]);	
			}
		}
		//MOVER ACTICULO SECCION
		$registro_actual = $database->get("TBL_BLOG_ARTICULO_SECCIONES", "*", ["ID"=>$_REQUEST["seccion"]]);
		$orden_min = 1;
		$orden_max = $database->count("TBL_BLOG_ARTICULO_SECCIONES", "ORDEN",
										["ID_INSTANCIA"=>$registro_actual["ID_INSTANCIA"], 
										"ID_ARTICULO"=>$registro_actual["ID_ARTICULO"],
										"ACTIVO"=> 1]
									);
		 if ($_REQUEST["pos"] == "arriba") {
			if(($registro_actual["ORDEN"]-1) <= 0){
				$response["response"] = "error";
				print_r(json_encode($response));
				die();
			}else{
				$database->update("TBL_BLOG_ARTICULO_SECCIONES", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]-1]);	
				$response[0]["last"] = $database->last();
				$database->update("TBL_BLOG_ARTICULO_SECCIONES", ["ORDEN"=>$registro_actual["ORDEN"]-1], ["ID"=>$registro_actual["ID"]]);
				
				$response["response"] = "success";
				$response[1]["last"] = $database->last();

			}	
		}

		if ($_REQUEST["pos"] == "abajo") {
			if(($registro_actual["ORDEN"]+1) >= ($orden_max + 1)){
				$response["response"] = "error";
				print_r(json_encode($response));
				die();
			}else{
				$database->update("TBL_BLOG_ARTICULO_SECCIONES", ["ORDEN"=>$registro_actual["ORDEN"]], ["ORDEN"=>$registro_actual["ORDEN"]+1]);
				$response[0]["last"] = $database->last();
				$database->update("TBL_BLOG_ARTICULO_SECCIONES", ["ORDEN"=>$registro_actual["ORDEN"]+1], ["ID"=>$registro_actual["ID"]]);
				$response["response"] = "success";
				$response[1]["last"] = $database->last();
			}	
		}
		print_r(json_encode($response));

	}, $entidad."_mover_blog_articulo_seccion");



// ================== DELETE SECCION =======================

	// ================ DELETE ARCHIVO DE PAQUETE ================= 
	$router->map( 'DELETE', "$entidad/articulo/seccion/", function(){ 

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$id_seccion	= 	$_REQUEST["seccion"];
		$response 	= 	array("response"=>"success"); 

		/* $data = $database->delete(
			"TBL_BLOG_ARTICULO_SECCIONES", // FROM
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,"ID"=>$id_seccion]] //WHERE
		); */
		$data = $database->update(
			"TBL_BLOG_ARTICULO_SECCIONES", // FROM
			["ACTIVO"=>0], // SET
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,"ID"=>$id_seccion]] //WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_articulo_seccion");

// ================ GET ALL CATEGORIAS ================= 
	$get_blog_categorias = new GetDBOperation("TBL_BLOG_CATEGORIAS");
	$get_blog_categorias->columns = ["ID", "CATEGORIA", "ID_INSTANCIA"];
	$get_blog_categorias->where = ["AND" => ["ID_INSTANCIA" => $INSTANCIA]];
	$router->map( 'GET', "$entidad/categorias/", function(){
		global $get_blog_categorias;
		$response = $get_blog_categorias->execute();
		print_r(json_encode($response));
	}, $entidad."get_blog_categorias");



?>