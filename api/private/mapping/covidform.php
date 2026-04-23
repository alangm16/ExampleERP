<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/covidform";

// ================ GET ALL BAHIAS ================= 
	$get_covidform_subscriptores = new GetDBOperation("TBL_CUSTOM_COVID_FORM_SUBSCRIPTORES");
	$get_covidform_subscriptores->columns = "*";
	$get_covidform_subscriptores->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/subscriptores/", function(){
		global $get_covidform_subscriptores;
		$response = $get_covidform_subscriptores->execute();
		print_r(json_encode($response));
	}, $entidad."_get_covidform_subscriptores");
?>