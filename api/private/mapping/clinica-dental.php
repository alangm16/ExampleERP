<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/clinicadental";


// ================ GET ALL PACIENTES ================= 
	$getall_pacientes = new GetDBOperation("VI_DENTAL_PACIENTES_Y_ADEUDO");
	$getall_pacientes->columns = ["ID", "ID_INSTANCIA", "NOMBRE", "SEXO", "EDAD", "FECHA_NACIMIENTO", "ESTADO_CIVIL", "OCUPACION", "NACIONALIDAD", "DIRECCION", "COLONIA", "MUNICIPIO", "ESTADO", "CODIGO_POSTAL", "TELEFONO_FIJO", "TELEFONO_CELULAR", "TELEFONO_TRABAJO", "NOTAS", "ADEUDO"];
	$getall_pacientes->where = ["AND"=>["ID_INSTANCIA" => $INSTANCIA], "ORDER"=>["ID"=>"DESC"]];
	$router->map( 'GET', "$entidad/pacientes/", function(){
		global $getall_pacientes;
		$response = $getall_pacientes->execute();
		print_r(json_encode($response));
	}, $entidad."getall_pacientes");


// ================ GET SINGLE PACIENTE ================= 
	$get_dental_paciente = new GetByDBOperation("TBL_DENTAL_PACIENTES");
	$get_dental_paciente->columns = ["ID", "NOMBRE", "SEXO", "EDAD", "FECHA_NACIMIENTO", "ESTADO_CIVIL", "OCUPACION", "NACIONALIDAD", "DIRECCION", "COLONIA", "MUNICIPIO", "ESTADO", "CODIGO_POSTAL", "TELEFONO_FIJO", "TELEFONO_CELULAR", "TELEFONO_TRABAJO", "NOTAS"];
	$get_dental_paciente->where = ["TBL_DENTAL_PACIENTES.ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/paciente/", function(){
		global $get_dental_paciente;
		$response = $get_dental_paciente->execute();
		print_r(json_encode($response));
	}, $entidad."_get_dental_paciente");


// ================ INSERT PACIENTES ================= 
	$insert_dental_pacientes = new InsertDBOperation("TBL_DENTAL_PACIENTES", 
		["NOMBRE", "SEXO", "EDAD", "FECHA_NACIMIENTO", "ESTADO_CIVIL", "OCUPACION", "NACIONALIDAD", "DIRECCION", "COLONIA", "MUNICIPIO", "ESTADO", "CODIGO_POSTAL", "TELEFONO_FIJO", "TELEFONO_CELULAR", "TELEFONO_TRABAJO", "NOTAS"]);
	$insert_dental_pacientes->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_dental_pacientes->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/pacientes/", function(){
		global $insert_dental_pacientes;
		$response = $insert_dental_pacientes->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_dental_pacientes");


// ================ UPDATE PACIENTES ================= 
	$update_dental_pacientes = new UpdateDBOperation("TBL_DENTAL_PACIENTES", ["NOMBRE", "SEXO", "EDAD", "FECHA_NACIMIENTO", "ESTADO_CIVIL", "OCUPACION", "NACIONALIDAD", "DIRECCION", "COLONIA", "MUNICIPIO", "ESTADO", "CODIGO_POSTAL", "TELEFONO_FIJO", "TELEFONO_CELULAR", "TELEFONO_TRABAJO", "NOTAS"], "ID");
	$update_dental_pacientes->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/pacientes/", function(){
		global $update_dental_pacientes;
		$response = $update_dental_pacientes->execute();
		// $update_dental_pacientes->last_query();
		print_r(json_encode($response));
	}, $entidad."_update_dental_pacientes");



// ================ GET ALL ADEUDOS/PAGOS ================= 
	$getall_pacientes_pagos_adeudos = new GetDBOperation("TBL_DENTAL_PACIENTE_PAGOS");
	$getall_pacientes_pagos_adeudos->columns = ["ID","ID_INSTANCIA","ID_PACIENTE","TIPO","CANTIDAD","CONCEPTO","DOCTOR","FECHA"];
	$getall_pacientes_pagos_adeudos->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PACIENTE" => $_REQUEST["paciente"], "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/pacientes/pagos/", function(){
		global $getall_pacientes_pagos_adeudos;
		$response = $getall_pacientes_pagos_adeudos->execute();
		print_r(json_encode($response));
	}, $entidad."getall_pacientes_pagos_adeudos");


// ================ GET ADEUDOS NOS PAGADOS ================= 

	$router->map( 'GET', "$entidad/paciente/adeudos_no_pagados/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$id_paciente = $_REQUEST["id"];

		$adeudos = $database->select("TBL_DENTAL_PACIENTE_PAGOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "ID_PACIENTE" => $id_paciente, "TIPO"=>"adeudo", "ACTIVO" => 1]);

		$pagos = $database->query(
		    "SELECT `CONCEPTO`,SUM(`CANTIDAD`) CANTIDAD
		    FROM `TBL_DENTAL_PACIENTE_PAGOS`
		    WHERE `ID_INSTANCIA` = '$INSTANCIA'
		    	AND `ID_PACIENTE` = '$id_paciente'
		    	AND `TIPO` = 'pago'
		    GROUP BY `CONCEPTO`"
		)->fetchAll();

		$adeudos_no_pagados = [];
		// var_dump($pagos);
		for ($i=0; $i < count($adeudos); $i++) {
			$concepto_encontrado = 0;
			for ($j=0; $j < count($pagos); $j++) {
				// Buscamos el registros donde coincida el concepto
				if (array_search($adeudos[$i]["CONCEPTO"], $pagos[$j]) == "CONCEPTO") { 
					$pago = $pagos[$j];
					// var_dump($pagos[$j]);
					if ($pago["CANTIDAD"] < $adeudos[$i]["CANTIDAD"]) {
						array_push($adeudos_no_pagados, $adeudos[$i]);
					}
					$concepto_encontrado = 1;
					break;
				}
			}
			if (!$concepto_encontrado) {
				array_push($adeudos_no_pagados, $adeudos[$i]);
			}
		}


		print_r(json_encode($adeudos_no_pagados));

	}, $entidad."paciente_adeudos_no_pagados");







// ================ GET ALL ADEUDOS/PAGOS BALANCE ================= 
	$getall_pacientes_pagos_adeudos_balance = new GetDBOperation("TBL_DENTAL_PACIENTE_PAGOS");
	$getall_pacientes_pagos_adeudos_balance->columns = ["ID","ID_INSTANCIA","ID_PACIENTE","TIPO","CANTIDAD","CONCEPTO","DOCTOR", "FECHA"];
	$getall_pacientes_pagos_adeudos_balance->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PACIENTE" => $_REQUEST["paciente"], "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/paciente/pagos/balance/", function(){
		global $getall_pacientes_pagos_adeudos_balance;
		$response = $getall_pacientes_pagos_adeudos_balance->execute();
		$balance = 0.0;

		for ($i=0; $i < count($response["data"]) ; $i++) { 
			if ($response["data"][$i]["TIPO"] == 'pago') {
				$balance = $balance + floatval($response["data"][$i]["CANTIDAD"]);
			}
			else if ($response["data"][$i]["TIPO"] == 'adeudo') {
				$balance = $balance - floatval($response["data"][$i]["CANTIDAD"]);
			}
		}

		$response["data"] = $balance;

		print_r(json_encode($response));
	}, $entidad."getall_pacientes_pagos_adeudos_balance");


// ================ INSERT PAGOS/ADEUDOS PACIENTES ================= 
	$insert_dental_pacientes_pagos = new InsertDBOperation("TBL_DENTAL_PACIENTE_PAGOS", 
		["ID_PACIENTE", "TIPO", "CANTIDAD", "CONCEPTO", "DOCTOR"]);
	$insert_dental_pacientes_pagos->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_dental_pacientes_pagos->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/pacientes/pagos/", function(){
		global $insert_dental_pacientes_pagos;
		$response = $insert_dental_pacientes_pagos->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_dental_pacientes_pagos");


// ================ UPDATE PAGOS/ADEUDOS PACIENTES ================= 
	$update_dental_pacientes_pagos = new UpdateDBOperation("TBL_DENTAL_PACIENTE_PAGOS", 
		["FECHA", "CANTIDAD", "DOCTOR"], "ID");
	$update_dental_pacientes_pagos->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map( 'PUT', "$entidad/pacientes/pagos/", function(){
		global $update_dental_pacientes_pagos;
		$response = $update_dental_pacientes_pagos->execute();
		// $update_dental_pacientes_pagos->print_last_query();
		print_r(json_encode($response));
	}, $entidad."_update_dental_pacientes_pagos");


// ================ DELETE ADEUDO / PAGO ================= 
	$router->map( 'DELETE', "$entidad/pacientes/pagos/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->update(
			"TBL_DENTAL_PACIENTE_PAGOS", // FROM
			["ACTIVO" => 0],
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,"ID"=>$objeto->ID]] //WHERE
		);

		$response["data"] = $data->errorInfo();
		print_r(json_encode($response));

	}, $entidad."_delete_dental_adeudo_pago");

?>