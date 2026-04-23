<?php

$entidad = "public/config";


// =============== GET BY TOKEN ==================

	$getallconfig = new GetDBOperation("TBL_SUPERADMIN_INSTANCIA_CONFIG");
	$getallconfig->columns = ["ID", "KEY", "VALUE", "DESCRIPCION"];
	$getallconfig->where = ["ID_INSTANCIA"=>$INSTANCIA];
	$router->map( 'GET', "$entidad/getall/", function(  ){
		global $getallconfig;
		$response = [];
		$config = $getallconfig->execute()[data];

		for ($i=0; $i < count($config); $i++) { 
			$response[$config[$i][KEY]] = $config[$i];
		}

		print_r(json_encode($response));
	}, $entidad."_get_all_config");


?>