<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/publicidad";


// ================ GET ALL ANUNCIOS ================= 
	$get_publicidad_anuncios = new GetDBOperation("TBL_PUBLICIDAD_ANUNCIOS");
	$get_publicidad_anuncios->columns = ["ID", "NOMBRE", "TIPO", "LINK", "IMAGEN", "PROPIETARIO", "ACTIVO", "TIPO_LIMITE", "FECHA_LIMITE", "CANTIDAD_LIMITE", "CONTADOR_VISTAS", "CONTADOR_CLICKS"];
	$get_publicidad_anuncios->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/anuncios/", function(){
		global $get_publicidad_anuncios;
		$response = $get_publicidad_anuncios->execute();
		print_r(json_encode($response));
	}, $entidad."get_publicidad_anuncios");


// ================ GET SINGLE ANUNCIO ================= 

	$get_publicidad_anuncio = new GetByDBOperation("TBL_PUBLICIDAD_ANUNCIOS");
	$get_publicidad_anuncio->columns =  ["ID", "NOMBRE", "TIPO", "LINK", "IMAGEN", "PROPIETARIO", "ACTIVO", "TIPO_LIMITE", "FECHA_LIMITE", "CANTIDAD_LIMITE", "CONTADOR_VISTAS", "CONTADOR_CLICKS"];
	$get_publicidad_anuncio->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/anuncio/", function(){
		global $get_publicidad_anuncio;
		$response = $get_publicidad_anuncio->execute();
		print_r(json_encode($response));
	}, $entidad."_get_publicidad_anuncio");


// ================ INSERT ANUNCIO ================= 

	$insert_publicidad_anuncio = new InsertDBOperation("TBL_PUBLICIDAD_ANUNCIOS", []);
	$insert_publicidad_anuncio->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/anuncio/", function(){
		global $insert_publicidad_anuncio, $database, $INSTANCIA;
		$response = $insert_publicidad_anuncio->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_publicidad_anuncio");

// ================ UPDATE ANUNCIO ================= 

	$update_blog_publicidad_anuncio = new UpdateDBOperation("TBL_PUBLICIDAD_ANUNCIOS",  [], "ID");
	$router->map( 'PUT', "$entidad/anuncio/", function(){
		global $update_blog_publicidad_anuncio, $database;
		$response = $update_blog_publicidad_anuncio->execute();
		print_r(json_encode($response));
	}, $entidad."_update_blog_publicidad_anuncio");

// ================== DELETE ANUNCIO =======================
	$router->map( 'DELETE', "$entidad/anuncio/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$id_anuncio	= 	$_REQUEST["anuncio"];
		$response 	= 	array("response"=>"success"); 

		$data = $database->update(
			"TBL_PUBLICIDAD_ANUNCIOS", // FROM
			["ARCHIVADO" => 1, "ACTIVO" => 0], //SET
			["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_anuncio]] // WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_anuncio");


?>