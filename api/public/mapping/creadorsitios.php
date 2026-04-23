<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/creadorsitios"; 

// ================ GET DOCTOR BY SITIO ================= 
	$get_creador_sitios_doctor = new GetByDBOperation("TBL_CUSTOM_CREADOR_SITIOS_DOCTORES");
	$get_creador_sitios_doctor->columns = "*";
	$get_creador_sitios_doctor->where = ["OR" => ["SITIO" => $_REQUEST["sitio"], "DOMINIO" => $_REQUEST["dominio"], ], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/doctor/", function() {
		global $get_creador_sitios_doctor, $database, $INSTANCIA;
		$response = $get_creador_sitios_doctor->execute();
		print_r(json_encode($response));
	}, $entidad."_get_creador_sitios_doctor");

// ================ GET ALL SECCIONES BY DOCTOR BY TIPO ================= 
	$get_creador_sitios_secciones_by_doc_tip = new GetDBOperation("TBL_CUSTOM_CREADOR_SITIOS_SECCIONES");
	$get_creador_sitios_secciones_by_doc_tip->columns = ["ID", "TITULO", "IMAGEN", "VALUE"];
	$get_creador_sitios_secciones_by_doc_tip->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_DOCTOR" => $_REQUEST["doctor"], "TIPO" => $_REQUEST["tipo"]];
	$router->map( 'GET', "$entidad/doctor/secciones/", function() {
		global $get_creador_sitios_secciones_by_doc_tip;
		$response = $get_creador_sitios_secciones_by_doc_tip->execute();
		print_r(json_encode($response));
	}, $entidad."_get_creador_sitios_secciones_by_doc_tip");
?>