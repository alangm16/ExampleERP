<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/ubari";


// =============== INSERT LOTE ==================
	
	$ubari_insert_lote = new InsertDBOperation("TBL_CUSTOM_UBARI_LOTES",["NOMBRE", "MANZANA","LOTE","AREA_M2","SECCION"]);
	$ubari_insert_lote->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$ubari_insert_lote->add_external_value("USUARIO_CREACION", $USUARIO);
	
	$router->map("POST","$entidad/lote/",function() { 

		global $ubari_insert_lote, $database, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$lote =	json_decode($json); 

		if($database->has("TBL_CUSTOM_UBARI_LOTES",["ID_INSTANCIA"=> $INSTANCIA, "NOMBRE"=>$lote->NOMBRE])){
			$response = ["response"=>"error", "message"=>"Existe un lote con el mismo nombre"];
			print_r(json_encode($response));
			die();
		}

		$response = $ubari_insert_lote->execute();
		print_r(json_encode($response));

	}, $entidad."_ubari_insert_lote");

// =============== UPDATE LOTE ==================

	$ubari_update_lote = new UpdateDBOperation("TBL_CUSTOM_UBARI_LOTES",["NOMBRE", "MANZANA","LOTE","AREA_M2","SECCION"],"ID");
	$ubari_update_lote->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);

	$router->map("PUT","$entidad/lote/", function() {
		
		global $ubari_update_lote, $database, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$lote =	json_decode($json); 

		if($database->has("TBL_CUSTOM_UBARI_LOTES",["ID_INSTANCIA"=> $INSTANCIA, "NOMBRE"=>$lote->NOMBRE,"ID[!]"=>$lote->ID])){
			$response = ["response"=>"error", "message"=>"Existe un lote con el mismo nombre"];
			print_r(json_encode($response));
			die();
		}

		$response = $ubari_update_lote->execute();
		print_r(json_encode($response));

	}, $entidad."_ubari_update_lote");

// =============== UPDATE LOTE "pagos" ==================

    $router->map("PUT", "$entidad/lote/estatus/", function () {

    	global  $INSTANCIA, $USUARIO, $database;
		
		$response = ["response"=>"success", "message"=>"Lote cerrado"];

		$database->update("TBL_CUSTOM_UBARI_LOTES", 
			[
				"ESTATUS"=>"pagos",
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $_REQUEST["id_lote"],
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

    }, $entidad.'_ubari_put_lotee_estatus');

// =============== GET ALL LOTES ==================

	$ubari_get_lotes = new GetDBOperation("TBL_CUSTOM_UBARI_LOTES");
	$ubari_get_lotes->columns = "*";
	$ubari_get_lotes->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => [ "ID" => "DESC" ]];

	$router->map("GET", "$entidad/lotes/", function() {

		global $ubari_get_lotes;
		$response = $ubari_get_lotes->execute();
		print_r(json_encode($response));

	}, $entidad."_ubari_get_lotes");

// =============== GET COUNT(LOTES) BY STATUS ==================

	$router->map("GET", "$entidad/lotes/count/bystatus/", function() {

		global $INSTANCIA, $database;
		$response = ["response"=>"success", "message"=>"Datos Obtenidos","data"=>[]];
		$estatus_array = ["disponible","vendido","reservado"];
		foreach ($estatus_array as $key => $estatus) {
			
			$cantidad = $database->count("TBL_CUSTOM_UBARI_LOTES", 
				["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ESTATUS" => $estatus]
			);
			
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
			array_push($response["data"], ["estatus" => $estatus, "cantidad" => $cantidad]);

		}
		print_r(json_encode($response));

	}, $entidad."_ubari_get_lotes_count_by_status");

// =============== GET SINGLE LOTE ==================

	$ubari_get_lote = new GetByDBOperation("TBL_CUSTOM_UBARI_LOTES");
	$ubari_get_lote->columns = "*";
	$ubari_get_lote->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id_lote"]];

	$router->map("GET", "$entidad/lote/", function() {

	global $ubari_get_lote;
	$response = $ubari_get_lote->execute();
	print_r(json_encode($response));

	}, $entidad."_ubari_get_lote");

// =============== GET, SEARCH LOTES ==================

	$router->map("GET","$entidad/lotes/buscar/", function (){
		
		global $database, $INSTANCIA;

		$estatus = $_REQUEST["estatus"];

		$response = [];
		$data = [];

		$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => "1"];
		$where_estatus = [];

		if ($estatus != "") {
			$where_estatus = ["ESTATUS" => $estatus];
		}

		$where = array_merge($where, $where_estatus);

		
		$where = ["AND"=>$where, "ORDER"=>["ID"=>"DESC"]];

		$data = $database->select("TBL_CUSTOM_UBARI_LOTES","*", $where);

		//print( $database->last());

		$response["data"] = $data;
		$response["response"] = "success";
		
		print_r(json_encode($response));

	}, $entidad."_ubari_get_serch_lotes");

// =============== GET, ESTATUS LOTES ==================

	$router->map("GET","$entidad/lotes/estatus/", function (){
		
		global $database, $INSTANCIA;

		$where_estatus = [];

		$data = $database->select("TBL_CUSTOM_UBARI_LOTES",["ESTATUS"=>Medoo\Medoo::raw('DISTINCT ESTATUS')], ["ID_INSTANCIA" => $INSTANCIA, "ESTATUS[!]" => "", "ACTIVO" => 1, "ORDER" => ["ESTATUS" => "ASC"] ]);

		//print( $database->last());

		$response["data"] = $data;
		$response["response"] = "success";
		
		print_r(json_encode($response));

	}, $entidad."_ubari_get_serch_lotes_ESTATUS");

// =============== INACTIVE: DELETE LOTE ==================

	$router->map("DELETE", "$entidad/lote/", function() {

		global  $INSTANCIA, $USUARIO, $database;
		$response = ["response"=>"success", "message"=>"Se ha eliminado el lote"];

		if(!$database->has("TBL_CUSTOM_UBARI_LOTES", ["ID_INSTANCIA"=> $INSTANCIA, "ID"=> $_REQUEST["id_lote"]])){
			$response = ["response"=>"error", "message"=>"El lote que buscas no existe"];
			print_r(json_encode($response));
			die();	
		}
		
		$database->update("TBL_CUSTOM_UBARI_LOTES",["ACTIVO"=>0, "USUARIO_ACTUALIZACION"=> $USUARIO],
			[
				"ID_INSTANCIA"=> $INSTANCIA,
				"ID"=> $_REQUEST["id_lote"]
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		if($database->has("TBL_CUSTOM_UBARI_EXPEDIENTES",["ID_INSTANCIA"=> $INSTANCIA, "ID_LOTE"=>$_REQUEST["id_lote"]])){
			$database->update("TBL_CUSTOM_UBARI_EXPEDIENTES",["ACTIVO"=>0, "USUARIO_ACTUALIZACION"=> $USUARIO],
				[
					"ID_INSTANCIA"=> $INSTANCIA,
					"ID_LOTE"=> $_REQUEST["id_lote"]
				]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}

		print_r(json_encode($response));

	}, $entidad."_ubari_inactive_lote");
	
// =============== ACTIVE LOTE ==================

    $router->map("PATCH", "$entidad/active/lote/", function() {

        global  $INSTANCIA, $USUARIO, $database;
        $response = ["response"=>"success", "message"=>"Se ha activado el lote"];

        if(!$database->has("TBL_CUSTOM_UBARI_LOTES", ["ID_INSTANCIA"=> $INSTANCIA, "ID"=> $_REQUEST["id_lote"]])){
            $response = ["response"=>"error", "message"=>"El lote que buscas no existe"];
            print_r(json_encode($response));
            die();    
        }
        
        $database->update("TBL_CUSTOM_UBARI_LOTES",["ACTIVO"=>1, "USUARIO_ACTUALIZACION"=> $USUARIO],
            [
                "ID_INSTANCIA"=> $INSTANCIA,
                "ID"=> $_REQUEST["id_lote"]
            ]
        );
        if ( $database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>$database->error()[2]];
            print_r(json_encode($response));
            die();
        }
        print_r(json_encode($response));

    }, $entidad."_ubari_active_lote");

// =============== INSERT EXPEDIENTE ==================

    $router->map("POST", "$entidad/expediente/", function () {

    	global  $INSTANCIA, $USUARIO, $database, $cliente, $expediente, $pagos;
		$json = file_get_contents("php://input"); 
		$nuevo_expediente = json_decode($json);
		$cliente = $nuevo_expediente->CLIENTE;
		$expediente = $nuevo_expediente->EXPEDIENTE;
		$pagos = $nuevo_expediente->PAGOS;

		$response = ["response"=>"success", "message"=>"Cambios Guardados"];

		if($database->has("TBL_CUSTOM_UBARI_EXPEDIENTES",["ID_INSTANCIA"=> $INSTANCIA, "ID_LOTE"=>$expediente->ID_LOTE, "ACTIVO" => 1] )){
			$response = ["response"=>"error", "message"=>"El lote ya fue apartado"];
			print_r(json_encode($response));
			die();
		}

		$database->action(function($database) {
			global  $INSTANCIA, $USUARIO, $database, $cliente, $expediente, $pagos;
			$database->insert("TBL_CUSTOM_UBARI_CLIENTES", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $cliente->NOMBRE,
					"TELEFONO" => $cliente->TELEFONO,
					"EMAIL" => $cliente->EMAIL,
					"INE" => $cliente->INE,
					"RFC" => $cliente->RFC,
					"COMPROBANTE_DOMICILIO" => $cliente->COMPROBANTE_DOMICILIO,
					"ACTA_NACIMIENTO" => $cliente->ACTA_NACIMIENTO,
					"ACTA_MATRIMONIO" => $cliente->ACTA_MATRIMONIO,
					"SOLICITUD_COMPRA" => $cliente->SOLICITUD_COMPRA,
					"REFERENCIA_A" => $cliente->REFERENCIA_A,
					"REFERENCIA_B" => $cliente->REFERENCIA_B,			
					"USUARIO_CREACION" => $USUARIO
				]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				return false;
			}
			$ID_CLIENTE = $database->id();

			$database->insert("TBL_CUSTOM_UBARI_EXPEDIENTES", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_CLIENTE" => $ID_CLIENTE,
					"ID_LOTE" => $expediente->ID_LOTE,
					"NOTA" => $expediente->NOTA,
					"ESTATUS" => "incompleto",
					"USUARIO_CREACION" => $USUARIO
				]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				return false;
			}
			$ID_EXPEDIENTE = $database->id();

			$database->update("TBL_CUSTOM_UBARI_LOTES", 
				[
					"ESTATUS" => "reservado",
					"USUARIO_ACTUALIZACION" => $USUARIO
				], 
				["ID" => $expediente->ID_LOTE]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				return false;
			}

			for ($i=0; $i < count($pagos) ; $i++) { 
				$database->insert("TBL_CUSTOM_UBARI_PAGOS", 
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_EXPEDIENTE" => $ID_EXPEDIENTE,
						"ORDEN" => $pagos[$i]->ORDEN,
						"PAGO" => $pagos[$i]->PAGO,
						"CANTIDAD" => $pagos[$i]->CANTIDAD,
						"ESTATUS"=>$pagos[$i]->ESTATUS,
						"FECHA_LIMITE"=>$pagos[$i]->FECHA_LIMITE,
						"USUARIO_CREACION" => $USUARIO
					]
				);
				// print_r($database->last());
				// return false;
				if ( $database->error()[1] > 0) {
					$response = ["response"=>"error", "message"=>$database->error()[2]];
					print_r(json_encode($response));
					return false;
				}
			}
		});
		
		print_r(json_encode($response));

    }, $entidad.'_ubari_insert_expediente');

// =============== UPDATE EXPEDIENTE ==================

    $router->map("PUT", "$entidad/expediente/", function () {

    	global  $INSTANCIA, $USUARIO, $database;
		$json = file_get_contents("php://input"); 
		$nuevo_expediente = json_decode($json);
		$cliente = $nuevo_expediente->CLIENTE;
		$expediente = $nuevo_expediente->EXPEDIENTE;
		$pagos = $nuevo_expediente->PAGOS;

		$response = ["response"=>"success", "message"=>"Cambios Guardados"];

		$database->update("TBL_CUSTOM_UBARI_CLIENTES", 
			[
				"NOMBRE" => $cliente->NOMBRE,
				"TELEFONO" => $cliente->TELEFONO,
				"EMAIL" => $cliente->EMAIL,
				"INE" => $cliente->INE,
				"RFC" => $cliente->RFC,
				"COMPROBANTE_DOMICILIO" => $cliente->COMPROBANTE_DOMICILIO,			
				"ACTA_NACIMIENTO" => $cliente->ACTA_NACIMIENTO,
				"ACTA_MATRIMONIO" => $cliente->ACTA_MATRIMONIO,
				"SOLICITUD_COMPRA" => $cliente->SOLICITUD_COMPRA,
				"REFERENCIA_A" => $cliente->REFERENCIA_A,
				"REFERENCIA_B" => $cliente->REFERENCIA_B,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $cliente->ID,
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$database->update("TBL_CUSTOM_UBARI_EXPEDIENTES", 
			[
				"NOTA" => $expediente->NOTA,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $expediente->ID,
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		
		print_r(json_encode($response));

    }, $entidad.'_ubari_put_expediente');

// =============== UPDATE EXPEDIENTE ESTATUS ==================

    $router->map("PUT", "$entidad/expediente/estatus/", function () {

    	global  $INSTANCIA, $USUARIO, $database;
		$json = file_get_contents("php://input"); 
		$expediente = json_decode($json);

		$response = ["response"=>"success", "message"=>"Cambios Guardados"];

		if($expediente->ESTATUS != "incompleto" && $expediente->ESTATUS != "completo") {
			$response = ["response"=>"error", "message"=>"El estatus solo puede ser incompleto o completo"];
			print_r(json_encode($response));
			die();
		}
		
		$database->update("TBL_CUSTOM_UBARI_EXPEDIENTES", 
			[
				"ESTATUS" => $expediente->ESTATUS,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $expediente->ID,
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		
		print_r(json_encode($response));

    }, $entidad.'_ubari_put_expediente_estatus');

// =============== GET EXPEDIENTE ==================

    $ubari_get_expediente = new GetByDBOperation("TBL_CUSTOM_UBARI_EXPEDIENTES");
    $ubari_get_expediente->join = ["[><]TBL_CUSTOM_UBARI_CLIENTES" => ["ID_CLIENTE" => "ID"]];
	$ubari_get_expediente->columns = ["NOMBRE","TELEFONO","EMAIL","INE","RFC","COMPROBANTE_DOMICILIO","ACTA_NACIMIENTO", "ACTA_MATRIMONIO","SOLICITUD_COMPRA","REFERENCIA_A","REFERENCIA_B","TBL_CUSTOM_UBARI_EXPEDIENTES.ID","ID_CLIENTE","NOTA", "ESTATUS"];
	$ubari_get_expediente->where = ["TBL_CUSTOM_UBARI_EXPEDIENTES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_UBARI_EXPEDIENTES.ACTIVO" => 1, "ID_LOTE" => $_REQUEST['id_lote']];

    $router->map("GET", "$entidad/expediente/", function () {

    	global $ubari_get_expediente;
		$response = $ubari_get_expediente->execute();
		print_r(json_encode($response));

    }, $entidad.'_ubari_get_expediente');

// =============== GET PAGOS ==================

    $ubari_get_pagos = new GetDBOperation("TBL_CUSTOM_UBARI_PAGOS");
	$ubari_get_pagos->columns = ["ID","ORDEN","PAGO","CANTIDAD","ESTATUS","FECHA_LIMITE"];
	$ubari_get_pagos->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_EXPEDIENTE" => $_REQUEST['id_expediente']];

    $router->map("GET", "$entidad/pagos/", function () {

    	global $ubari_get_pagos;
		$response = $ubari_get_pagos->execute();
		print_r(json_encode($response));

    }, $entidad.'_ubari_get_pagos');

// =============== GET SUM(PAGOS) BY MONTH ==================

	$router->map("GET", "$entidad/pagos/sum/bymonth/", function() {

		global $INSTANCIA, $database;
		$response = ["response"=>"success", "message"=>"Datos Obtenidos","data"=>[]];
		$date = date('Y');
		
		$ingresos_esperados = $database->select("TBL_CUSTOM_UBARI_PAGOS", ["TOTAL"=>Medoo\Medoo::raw('SUM(CANTIDAD)'), "MES"=>Medoo\Medoo::raw("DATE_FORMAT(FECHA_LIMITE, '%m')")], Medoo\Medoo::raw("WHERE YEAR(FECHA_LIMITE) = ".$date." GROUP BY DATE_FORMAT(FECHA_LIMITE, '%m') ORDER BY MES ASC"));
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$ingresos_esperados_mes = array_column($ingresos_esperados, 'MES');
		$ingresos_esperados_data = [];
		for ($i = 1; $i <= 12 ; $i++) { 
			if(in_array($i, $ingresos_esperados_mes)) {
				$index = array_search($i, $ingresos_esperados_mes);
				array_push($ingresos_esperados_data, floatval($ingresos_esperados[$index]["TOTAL"]));
			}else {
				array_push($ingresos_esperados_data, 0);
			}
		}

		$response["data"]["ingresos_esperados"] = $ingresos_esperados_data;

		$ingresos_reales = $database->select("TBL_CUSTOM_UBARI_PAGOS", ["TOTAL"=>Medoo\Medoo::raw('SUM(CANTIDAD)'), "MES"=>Medoo\Medoo::raw("DATE_FORMAT(FECHA_LIMITE, '%m')")], Medoo\Medoo::raw("WHERE YEAR(FECHA_LIMITE) = ".$date." AND ESTATUS = 'pagado' GROUP BY DATE_FORMAT(FECHA_LIMITE, '%m') ORDER BY MES ASC"));
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$ingresos_reales_mes = array_column($ingresos_reales, 'MES');
		$ingresos_reales_data = [];
		for ($i = 1; $i <= 12 ; $i++) { 
			if(in_array($i, $ingresos_reales_mes)) {
				$index = array_search($i, $ingresos_reales_mes);
				array_push($ingresos_reales_data, floatval($ingresos_reales[$index]["TOTAL"]));
			}else{
				array_push($ingresos_reales_data, 0);
			}
		}

		$response["data"]["ingresos_reales"] = $ingresos_reales_data;

		print_r(json_encode($response));

	}, $entidad."_ubari_get_pagos_sum_by_month");

// =============== UPDATE PAGO ESTATUS ==================

    $router->map("PUT", "$entidad/pago/estatus/", function () {

    	global  $INSTANCIA, $USUARIO, $database;
		
		$response = ["response"=>"success", "message"=>"Estatus cambiado"];

		$json =	file_get_contents("php://input"); 
		$pago =	json_decode($json); 
		
		if($pago->ESTATUS != "adeudo" && $pago->ESTATUS != "pagado") {
			$response = ["response"=>"error", "message"=>"El estatus solo puede ser adeudo o pagado"];
			print_r(json_encode($response));
			die();
		}

		$database->update("TBL_CUSTOM_UBARI_PAGOS", 
			[
				"ESTATUS"=>$pago->ESTATUS,
				"FECHA_ACREDITADA"=>$pago->FECHA_ACREDITADA,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $pago->ID,
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

    }, $entidad.'_ubari_update_estatus_pago');


// =============== UBARI GET PAGOS-EXPEDIENTE-CLIENTE ==================

    $ubari_get_pagos_exp_cliente = new GetDBOperation("TBL_CUSTOM_UBARI_EXPEDIENTES");
    $ubari_get_pagos_exp_cliente->join = ["[><]TBL_CUSTOM_UBARI_PAGOS" => ["ID" => "ID_EXPEDIENTE"], "[><]TBL_CUSTOM_UBARI_CLIENTES" => ["ID_CLIENTE"=>"ID"] ];
	$ubari_get_pagos_exp_cliente->columns = ["TBL_CUSTOM_UBARI_EXPEDIENTES.ESTATUS (ESTATUS_EXPEDIENTE)","ID_LOTE","NOMBRE","TELEFONO","EMAIL","ID_EXPEDIENTE","ORDEN","PAGO","CANTIDAD","TBL_CUSTOM_UBARI_PAGOS.ID (ID_PAGO)","TBL_CUSTOM_UBARI_PAGOS.ESTATUS (ESTATUS_PAGO)","FECHA_LIMITE","FECHA_ACREDITADA"];
	$ubari_get_pagos_exp_cliente->where = ["TBL_CUSTOM_UBARI_PAGOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_UBARI_EXPEDIENTES.ACTIVO" => 1,
		"TBL_CUSTOM_UBARI_PAGOS.ESTATUS" => "adeudo", "ORDER" => [ "FECHA_LIMITE" => "ASC"]];

    $router->map("GET", "$entidad/pagos/expedientes/clientes/", function () {

    	global $ubari_get_pagos_exp_cliente;
		$response = $ubari_get_pagos_exp_cliente->execute();
		print_r(json_encode($response));

    }, $entidad.'_ubari_get_pagos_exp_cliente');


// =============== GET CONFIGURACION ==================

    $ubari_get_configuracion = new GetByDBOperation("TBL_CUSTOM_UBARI_CONFIGURACION");
	$ubari_get_configuracion->columns = ["ID","PRECIO_M2", "APARTADO", "ENGANCHE", "ANUALIDAD_1", "ANUALIDAD_2"];
	$ubari_get_configuracion->where = ["ID_INSTANCIA" => $INSTANCIA];

    $router->map("GET", "$entidad/configuracion/", function () {

    	global $ubari_get_configuracion;
		$response = $ubari_get_configuracion->execute();
		print_r(json_encode($response));

    }, $entidad.'_ubari_get_configuracion');

// =============== INSERT CONFIGURACION ==================
	
	$ubari_insert_configuracion = new InsertDBOperation("TBL_CUSTOM_UBARI_CONFIGURACION",["PRECIO_M2", "APARTADO","ENGANCHE","ANUALIDAD_1","ANUALIDAD_2"]);
	$ubari_insert_configuracion->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$ubari_insert_configuracion->add_external_value("USUARIO_CREACION", $USUARIO);
	
	$router->map("POST","$entidad/configuracion/",function() { 

		global $ubari_insert_configuracion, $database, $INSTANCIA;

		if($database->has("TBL_CUSTOM_UBARI_CONFIGURACION", ["ID_INSTANCIA" => $INSTANCIA])) {
			$response = ["response"=>"error", "message"=>"No puedes agregar más de una configuración"];
			print_r(json_encode($response));
			die();
		}

		$response = $ubari_insert_configuracion->execute();
		print_r(json_encode($response));

	}, $entidad."_ubari_insert_configuracion");

// =============== UPDATE CONFIGURACION ==================

	$ubari_update_configuracion = new UpdateDBOperation("TBL_CUSTOM_UBARI_CONFIGURACION",["PRECIO_M2", "APARTADO","ENGANCHE","ANUALIDAD_1","ANUALIDAD_2"],"ID");
	$ubari_update_configuracion->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);

	$router->map("PUT","$entidad/configuracion/", function() {
		
		global $ubari_update_configuracion;

		$response = $ubari_update_configuracion->execute();
		print_r(json_encode($response));

	}, $entidad."_ubari_update_configuracion");

// =============== GET PROMOCIONES ==================

    $ubari_get_promociones = new GetDBOperation("TBL_CUSTOM_UBARI_PROMOCIONES");
	$ubari_get_promociones->columns = ["ID","TIPO_PROMOCION", "VALOR_PROMOCION"];
	$ubari_get_promociones->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => $_REQUEST["activo"]];

    $router->map("GET", "$entidad/promociones/", function () {

    	global $ubari_get_promociones;
		$response = $ubari_get_promociones->execute();
		print_r(json_encode($response));

    }, $entidad.'_ubari_get_promociones');

// =============== GET SINGLE PROMOCION ==================

	$ubari_get_promocion = new GetByDBOperation("TBL_CUSTOM_UBARI_PROMOCIONES");
	$ubari_get_promocion->columns = "*";
	$ubari_get_promocion->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"], "ACTIVO" => 1];

	$router->map("GET", "$entidad/promocion/", function() {

	global $ubari_get_promocion;
	$response = $ubari_get_promocion->execute();
	print_r(json_encode($response));

	}, $entidad."_ubari_get_promocion");


// =============== INSERT PROMOCION ==================
	
	$ubari_insert_promocion = new InsertDBOperation("TBL_CUSTOM_UBARI_PROMOCIONES",["TIPO_PROMOCION", "VALOR_PROMOCION"]);
	$ubari_insert_promocion->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$ubari_insert_promocion->add_external_value("USUARIO_CREACION", $USUARIO);
	
	$router->map("POST","$entidad/promocion/",function() { 

		global $ubari_insert_promocion, $database, $INSTANCIA;

		$response = $ubari_insert_promocion->execute();
		print_r(json_encode($response));

	}, $entidad."_ubari_insert_promocion");

// =============== UPDATE PROMOCION ==================

	$ubari_update_promocion = new UpdateDBOperation("TBL_CUSTOM_UBARI_PROMOCIONES",["TIPO_PROMOCION", "VALOR_PROMOCION"],"ID");
	$ubari_update_promocion->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);

	$router->map("PUT","$entidad/promocion/", function() {
		
		global $ubari_update_promocion;

		$response = $ubari_update_promocion->execute();
		print_r(json_encode($response));

	}, $entidad."_ubari_update_promocion");

// =============== INACTIVAR PROMOCION ==================

	$router->map("PUT","$entidad/promocion/inactivar/", function() {
		
		global  $INSTANCIA, $USUARIO, $database;
		$response = ["response"=>"success", "message"=>"Datos inactivados"];
		
		$database->update("TBL_CUSTOM_UBARI_PROMOCIONES",["ACTIVO"=>0, "USUARIO_ACTUALIZACION"=> $USUARIO],
			[
				"ID_INSTANCIA"=> $INSTANCIA,
				"ID"=> $_REQUEST["id"]
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

	}, $entidad."_ubari_desactivar_promocion");

// =============== ACTIVAR PROMOCION ==================

	$router->map("PUT","$entidad/promocion/activar/", function() {
		
		global  $INSTANCIA, $USUARIO, $database;
		$response = ["response"=>"success", "message"=>"Datos inactivados"];
		
		$database->update("TBL_CUSTOM_UBARI_PROMOCIONES",["ACTIVO"=>1, "USUARIO_ACTUALIZACION"=> $USUARIO],
			[
				"ID_INSTANCIA"=> $INSTANCIA,
				"ID"=> $_REQUEST["id"]
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

	}, $entidad."_ubari_activar_promocion");

// =============== GET ALL PLANOS ==================

	$ubari_get_planos = new GetDBOperation("TBL_CUSTOM_UBARI_PLANOS");
	$ubari_get_planos->columns = ["ID","IMAGEN"];
	$ubari_get_planos->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map("GET", "$entidad/planos/", function() {
		global $ubari_get_planos;
		$response = $ubari_get_planos->execute();
		print_r(json_encode($response));
	}, $entidad."_ubari_get_planos");

// =============== INSERT PLANO ==================
	
	$ubari_insert_plano = new InsertDBOperation("TBL_CUSTOM_UBARI_PLANOS",["IMAGEN"]);
	$ubari_insert_plano->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$ubari_insert_plano->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map("POST","$entidad/plano/",function() { 
		global $ubari_insert_plano;
		$response = $ubari_insert_plano->execute();
		print_r(json_encode($response));
	}, $entidad."_ubari_insert_plano");

// ================== DELETE PLANO =======================
	$router->map( 'DELETE', "$entidad/plano/", function() {
		global $database, $INSTANCIA;
		$id_plano = $_REQUEST["plano"];
		$response = ["response"=>"success", "message"=>"Plano eliminado"];
		$database->delete("TBL_CUSTOM_UBARI_PLANOS",["ID_INSTANCIA"=>$INSTANCIA,"ID"=>$id_plano]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));

	}, $entidad."_ubari_delete_plano");

?>