<?php

$entidad = "private/ordenes";


// ================ GET ALL PACIENTES ================= 
	$getall_ordenes = new GetDBOperation("TBL_ORDENES_CLIENTE_EQUIPO");
	$getall_ordenes->columns = ["ID", "RUT_CLIENTE", "NOMBRE_CLIENTE", "EMAIL_CLIENTE", "TELEFONO_CLIENTE", "DIRECCION_CLIENTE", "TIPO_EQUIPO", "MARCA_EQUIPO", "MODELO_EQUIPO", "NUMERO_SERIE_EQUIPO", "CHEQUEO_VISUAL_EQUIPO", "DIAGNOSTICO_EQUIPO", "PANTALLA_QUEBRADA_EQUIPO", "DANHIO_SUPERFICIAL_EQUIPO", "TECLADO_MALO_EQUIPO", "FALTAN_TECLAS_EQUIPO", "TOUCH_PAD_MALO_EQUIPO", "ENCIENDE_EQUIPO", "ADJUNTA_BATERIA_EQUIPO", "ADJUNTA_CARGADOR_EQUIPO", "OTRO", "DETALLE", "FECHA_CREACION"];
	$getall_ordenes->where = ["AND"=>["ID_INSTANCIA" => $INSTANCIA], "ORDER"=>["ID"=>"DESC"]];
	$router->map( 'GET', "$entidad/", function(){
		global $getall_ordenes;
		$response = $getall_ordenes->execute();
		print_r(json_encode($response));
	}, $entidad."getall_ordenes");


// ================ GET SINGLE PACIENTE ================= 
	$get_single_orden = new GetByDBOperation("TBL_ORDENES_CLIENTE_EQUIPO");
	$get_single_orden->columns = ["ID", "RUT_CLIENTE", "NOMBRE_CLIENTE", "EMAIL_CLIENTE", "TELEFONO_CLIENTE", "DIRECCION_CLIENTE", "TIPO_EQUIPO", "MARCA_EQUIPO", "MODELO_EQUIPO", "NUMERO_SERIE_EQUIPO", "CHEQUEO_VISUAL_EQUIPO", "DIAGNOSTICO_EQUIPO", "PANTALLA_QUEBRADA_EQUIPO", "DANHIO_SUPERFICIAL_EQUIPO", "TECLADO_MALO_EQUIPO", "FALTAN_TECLAS_EQUIPO", "TOUCH_PAD_MALO_EQUIPO", "ENCIENDE_EQUIPO", "ADJUNTA_BATERIA_EQUIPO", "ADJUNTA_CARGADOR_EQUIPO", "OTRO", "DETALLE", "FECHA_CREACION"];
	$get_single_orden->where = ["TBL_ORDENES_CLIENTE_EQUIPO.ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/byid/", function(){
		global $get_single_orden;
		$response = $get_single_orden->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_orden");


// ================ INSERT PACIENTES ================= 
	$insert_orden = new InsertDBOperation("TBL_ORDENES_CLIENTE_EQUIPO", 
		["ID", "RUT_CLIENTE", "NOMBRE_CLIENTE", "EMAIL_CLIENTE", "TELEFONO_CLIENTE", "DIRECCION_CLIENTE", "TIPO_EQUIPO", "MARCA_EQUIPO", "MODELO_EQUIPO", "NUMERO_SERIE_EQUIPO", "CHEQUEO_VISUAL_EQUIPO", "DIAGNOSTICO_EQUIPO", "PANTALLA_QUEBRADA_EQUIPO", "DANHIO_SUPERFICIAL_EQUIPO", "TECLADO_MALO_EQUIPO", "FALTAN_TECLAS_EQUIPO", "TOUCH_PAD_MALO_EQUIPO", "ENCIENDE_EQUIPO", "ADJUNTA_BATERIA_EQUIPO", "ADJUNTA_CARGADOR_EQUIPO", "OTRO", "DETALLE", "FECHA_CREACION"]);
	$insert_orden->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_orden->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/", function(){
		global $insert_orden;
		$response = $insert_orden->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_orden");


// ================ UPDATE PACIENTES ================= 
	$update_orden = new UpdateDBOperation("TBL_ORDENES_CLIENTE_EQUIPO", ["ID", "RUT_CLIENTE", "NOMBRE_CLIENTE", "EMAIL_CLIENTE", "TELEFONO_CLIENTE", "DIRECCION_CLIENTE", "TIPO_EQUIPO", "MARCA_EQUIPO", "MODELO_EQUIPO", "NUMERO_SERIE_EQUIPO", "CHEQUEO_VISUAL_EQUIPO", "DIAGNOSTICO_EQUIPO", "PANTALLA_QUEBRADA_EQUIPO", "DANHIO_SUPERFICIAL_EQUIPO", "TECLADO_MALO_EQUIPO", "FALTAN_TECLAS_EQUIPO", "TOUCH_PAD_MALO_EQUIPO", "ENCIENDE_EQUIPO", "ADJUNTA_BATERIA_EQUIPO", "ADJUNTA_CARGADOR_EQUIPO", "OTRO", "DETALLE", "FECHA_CREACION"], "ID");
	$update_orden->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/", function(){
		global $update_orden;
		$response = $update_orden->execute();
		// $update_orden->last_query();
		print_r(json_encode($response));
	}, $entidad."_update_orden");


?>