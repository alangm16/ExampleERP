<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/crowfounding";  

// ================ GET ALL PROYECTOS ================= 
	$get_crowfounding_proyectos = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS");
	$get_crowfounding_proyectos->columns = "*";
	$router->map( 'GET', "$entidad/proyectos/", function() {
		global $get_crowfounding_proyectos, $INSTANCIA, $database;
		$where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ORDER" => ["ID" => "DESC"]];
		if($_REQUEST['limite']) $where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "LIMIT" => $_REQUEST['limite'], "ORDER" => ["ID" => "DESC"]];
		$get_crowfounding_proyectos->where = $where;
		$response = $get_crowfounding_proyectos->execute();
		foreach ($response['data'] as $key => $proyecto) {
			$inversionistas_id = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "ID", ["ID_PROYECTO" => $proyecto['ID'], "ARCHIVADO" => 0]);
			$acumulado = $database->sum("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS", "PAGO", ["ID_PROYECTO_INVERSIONISTA" => $inversionistas_id, "ARCHIVADO" => 0]);
			$response['data'][$key]['MONTO_CONSEGUIDO'] = $acumulado;
			$response['data'][$key]['MONTO_CONSEGUIDO_PORCETAJE'] = ($acumulado * 100) / $proyecto['INVERSION_TOTAL'];
		}
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_proyectos");

// =================== GET PROYECTO BY ID =================== 
	$get_crowfounding_proyecto = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS");
	$get_crowfounding_proyecto->columns = "*";
	if (is_numeric($_REQUEST["permalink"])) { // Si es "int" buscamos por ID
		$get_crowfounding_proyecto->where = ["ID" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	}
	else { // Por ahora no sirve éste caso hasta que tengamos permalinks
		$get_crowfounding_proyecto->where = ["PERMALINK" => $_REQUEST["permalink"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	}
	$router->map( 'GET', "$entidad/proyecto/", function(){
		global $get_crowfounding_proyecto, $database, $INSTANCIA;
		$response = $get_crowfounding_proyecto->execute();
		foreach ($response['data'] as $key => $proyecto) {
			$inversionistas_id = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "ID", ["ID_PROYECTO" => $proyecto['ID'], "ARCHIVADO" => 0]);
			$acumulado = $database->sum("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS", "PAGO", ["ID_PROYECTO_INVERSIONISTA" => $inversionistas_id, "ARCHIVADO" => 0]);
			$response['data'][$key]['MONTO_CONSEGUIDO'] = $acumulado;
			// Antigua línea
			//$response['data'][$key]['MONTO_CONSEGUIDO_PORCETAJE'] = ($acumulado * 100) / $proyecto['INVERSION_TOTAL'];
			// Nueva línea
			$response['data'][$key]['MONTO_CONSEGUIDO_PORCETAJE'] = (str_replace(array(","), '', $proyecto['CAPITAL_RECAUDADO']) * 100) / $proyecto['INVERSION_TOTAL'];
		}

		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_proyecto");

// ================ GET ALL PROYECTOS BY INVERSIONISTA ================= 
	$get_crowfounding_proyectos_by_user = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS");
	$get_crowfounding_proyectos_by_user->join = ["[><]TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA" => ["ID" => "ID_PROYECTO"]];
	$get_crowfounding_proyectos_by_user->columns = "*";
	$get_crowfounding_proyectos_by_user->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ID_INVERSIONISTA"=>$_REQUEST["user"], "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/proyectos_by_user/", function(){
		global $get_crowfounding_proyectos_by_user;
		$response = $get_crowfounding_proyectos_by_user->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_proyectos_by_user");

// ================ GET INVERSIONISTA BY PUBLIC USER ================= 
	$get_crowfounding_inver_by_user = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS");
	$get_crowfounding_inver_by_user->columns = "*";
	$get_crowfounding_inver_by_user->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ID_USUARIO_PUBLICO"=>$_REQUEST["user"]];
	$router->map( 'GET', "$entidad/inver_by_user/", function(){
		global $get_crowfounding_inver_by_user;
		$response = $get_crowfounding_inver_by_user->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_inver_by_user");

// =================== CHECK PROYECTO - INVERSIONISTA =================== 
	$router->map( 'GET', "$entidad/proyecto_inversionista/", function(){

		global $database, $INSTANCIA;

		$inversionista = $_REQUEST["user"];
		$proyecto = $_REQUEST["proyecto"];

		$response = [];
		$data = false;

		$where = ["ID_INVERSIONISTA" => $inversionista, "ID_PROYECTO" => $proyecto];
        $res = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "*", $where);
        if ($res) {
        	$data = true;
        }

		$response["response"] = "success";
		$response["data"] = $data;

		print_r(json_encode($response));
	}, $entidad."_materiales_not_in_project");

// ================ GET ALL GESTOR DE ARCHIVOS ================= 
	$get_crowfounding_proyecto_archivos = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS");
	$router->map( 'GET', "$entidad/proyecto/archivos/", function() {
		global $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Dato(s) Obtenidos"];
		
		$proyectos = [$_REQUEST["proyecto"]];
		if($_REQUEST["proyecto"] == 'todos') {
			$proyectos = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA","ID_PROYECTO",["ID_INVERSIONISTA" => $_REQUEST["inversionista"]]);
		}

		$archivos_generales = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS", 
			[
				"[><]TBL_CUSTOM_CROWFOUNDING_PROYECTOS" => ["ID_PROYECTO" => "ID"]
			], 
			[
				"INVERSIONISTA" => Medoo\Medoo::raw("CONCAT('Documentos en general', '')"),"TBL_CUSTOM_CROWFOUNDING_PROYECTOS.NOMBRE(NOMBRE_PROYECTO)","TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS.ID(ID_ARCHIVO)", "TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS.TITULO", "TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS.DESCRIPCION", "TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS.ARCHIVO", "TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS.FECHA_CREACION"
			], 
			[
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS.ID_INSTANCIA" => $INSTANCIA, 
				"ID_PROYECTO" => $proyectos, 
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS.ACTIVO" => 1
			]
		);
		$archivos_proyecto_inversionista = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS", 
			[
				"[><]TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA" => ["ID_PROYECTO_INVERSIONISTA" => "ID"],
				"[><]TBL_CUSTOM_CROWFOUNDING_PROYECTOS" => ["TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID_PROYECTO" => "ID"],
				"[><]TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS" => ["TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID_INVERSIONISTA" => "ID"],
			], 
			[
				"TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS.NOMBRE(INVERSIONISTA)","TBL_CUSTOM_CROWFOUNDING_PROYECTOS.NOMBRE(NOMBRE_PROYECTO)","TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS.ID(ID_ARCHIVO)", "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS.TITULO", "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS.DESCRIPCION", "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS.ARCHIVO", "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS.FECHA_CREACION"
			], 
			[
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS.ID_INSTANCIA" => $INSTANCIA, 
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID_PROYECTO" => $proyectos,  
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID_INVERSIONISTA" => $_REQUEST["inversionista"],
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_ARCHIVOS.ARCHIVADO" => 0
			]
		);
		$archivos_pago_inversionista =  $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS",
			[
				"[><]TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA" => ["ID_PROYECTO_INVERSIONISTA" => "ID"],
				"[><]TBL_CUSTOM_CROWFOUNDING_PROYECTOS" => ["TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID_PROYECTO" => "ID"],
				"[><]TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS" => ["TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID_INVERSIONISTA" => "ID"],
			],
			[
				"TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS.NOMBRE(INVERSIONISTA)","TBL_CUSTOM_CROWFOUNDING_PROYECTOS.NOMBRE(NOMBRE_PROYECTO)","TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS.ID(ID_PAGOS)", "TITULO" => Medoo\Medoo::raw("CONCAT('Comprobantes de pago', '')"), "DESCRIPCION" => Medoo\Medoo::raw("CONCAT('--', '')"), "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS.ARCHIVO", "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS.FECHA_CREACION"
			],
			[
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS.ID_INSTANCIA" => $INSTANCIA, 
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID_PROYECTO" => $proyectos,  
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID_INVERSIONISTA" => $_REQUEST["inversionista"],
				"TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS.ARCHIVADO" => 0,
			]
		);
		$response['data'] = array_merge($archivos_generales, $archivos_proyecto_inversionista, $archivos_pago_inversionista);
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_archivos");

// ================ GET ALL NOTICIAS DE PROYECTO ================= 
	$get_crowfounding_proyecto_noticias = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_NOTICIAS");
	$get_crowfounding_proyecto_noticias->columns = ["ID", "TITULO", "DESCRIPCION", "IMAGEN", "FECHA_CREACION"];
	$router->map( 'GET', "$entidad/proyecto/noticias/", function() {
		global $get_crowfounding_proyecto_noticias, $database, $INSTANCIA;
		$proyectos = [];
		if($_REQUEST['proyecto'] == 'todos') {
			$proyectos = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "ID_PROYECTO", ["ID_INVERSIONISTA" => $_REQUEST["inversionista"]]);
		}else {
			$proyectos = [$_REQUEST['proyecto']];
		}
		$get_crowfounding_proyecto_noticias->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $proyectos, "ACTIVO" => 1, "ORDER" => ["FECHA_CREACION" => "DESC"]];
		$response = $get_crowfounding_proyecto_noticias->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_noticias");

// =================== GET SINGLE PROYECTO INVERSIONISTA =================== 
	$get_crowfounding_proyecto_inver = new GetByDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA");
	$get_crowfounding_proyecto_inver->columns = "*";
	$get_crowfounding_proyecto_inver->where = ["ID_PROYECTO" => $_REQUEST["proyecto"], "ID_INVERSIONISTA" => $_REQUEST["inversionista"]];
	$router->map( 'GET', "$entidad/proyecto/inversionista/", function() {
		global $get_crowfounding_proyecto_inver;
		$response = $get_crowfounding_proyecto_inver->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_proyecto_inver");

// =================== GET ALL PAGOS PROYECTO INVERSIONISTA SEMANALES =================== 
	$router->map( 'GET', "$entidad/proyecto/inversionista/pagos/semanales/", function() {
		global $database, $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Dato(s) Obtenidos"];
		
		$proyectos = [];
		if($_REQUEST["proyecto"] == 'todos') {
			$proyectos = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "ID_PROYECTO", ["ID_INVERSIONISTA" => $_REQUEST["inversionista"],"ARCHIVADO" =>0]);
		}else {
			$proyectos = [$_REQUEST['proyecto']];
		}

		$pagos = [];

		foreach ($proyectos as $key => $p) {

			$rendimiento = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", ["ID", "MESES[Int]", "MONTO_INVERTIDO[Number]", "DEUDA[Number]", "CAPITAL[Number]", "VAL_DEUDA[Number]", "VAL_CAPITAL[Number]", "FECHA_INVERSION"], ["ID_PROYECTO" => $p, "ID_INVERSIONISTA" => $_REQUEST["inversionista"]]);

			// DEUDA
			$inversion_en_deuda = ($rendimiento['DEUDA'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$deuda_ganancia = ($inversion_en_deuda * $rendimiento['VAL_DEUDA']) / 100;

			// CAPITAL
			$inversion_en_capital = ($rendimiento['CAPITAL'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$capital_ganancia = ($inversion_en_capital * $rendimiento['VAL_CAPITAL']) / 100;

			$ganancia = $deuda_ganancia;
			$meses = $rendimiento['MESES'];
			$fecha_actual = date('Y-m-d');

			$fecha_inversion = date($rendimiento['FECHA_INVERSION']);
			$fecha_termino_inversion = date("Y-m-d", strtotime($fecha_inversion."+ ". $meses ." months"));

			$datetime1 = new DateTime($fecha_inversion);
			$datetime2 = new DateTime($fecha_termino_inversion);
			$dias_de_inversion = $datetime2->diff($datetime1)->format("%a");;

			$ganancia_por_dia = $ganancia / $dias_de_inversion;
			$ganancia_por_semana = round($ganancia_por_dia * 7, 2);

			// FILTROS 
			$filtro = $_REQUEST['filtro'];
			
			$primer_dia_semana_actual = date('Y-m-d', strtotime("this week"));
			$ultimo_dia_semana_acutal = date("Y-m-d", strtotime($primer_dia_semana_actual."+ 6 days"));
			

			for ($i=0; $i < $filtro; $i++) { 
				$pago = new stdClass();
				$pago->FECHA = date("Y-m-d", strtotime($primer_dia_semana_actual."- ". $i ." week"));;
				if($pago->FECHA >= $primer_dia_semana_actual && $pago->FECHA <= $ultimo_dia_semana_acutal ) {
					$datetime1 = new DateTime($pago->FECHA);
					$datetime2 = new DateTime($fecha_actual);
					$dias = $datetime2->diff($datetime1)->format("%a");
					if($dias == 0) {
						$pago->TOTAL = round($ganancia_por_dia, 2);	
					}else {
						$pago->TOTAL = round($ganancia_por_dia * ($dias + 1), 2);	
					}
				}else if($pago->FECHA < $fecha_inversion) {
					$primer_dia_semana_fi = date('Y-m-d', strtotime("this week", strtotime($fecha_inversion)));
					if($pago->FECHA < $primer_dia_semana_fi) {
						break;
					}
					$lastDay = date("Y-m-d", strtotime($pago->FECHA."+ 6 days"));
					$datetime1 = new DateTime($lastDay);
					$datetime2 = new DateTime($fecha_inversion);
					$dias = $datetime2->diff($datetime1)->format("%a");
					if($dias == 0) {
						$pago->TOTAL = round($ganancia_por_dia, 2);	
					}else {
						$pago->TOTAL = round($ganancia_por_dia * ($dias + 1), 2);	
					}
					$pago->ULTIMO = $primer_dia_semana_fi;
					array_push($pagos, $pago);
					break;
				}
				else {
					$pago->TOTAL = $ganancia_por_semana;
				}
				array_push($pagos, $pago);
			}
		}
		
		$response['data'] = $pagos;

		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_pagos_proyecto_inver_semanales");

// =================== GET ALL PAGOS PROYECTO INVERSIONISTA DIARIOS =================== 
	$router->map( 'GET', "$entidad/proyecto/inversionista/pagos/diarios/", function() {
		global $database, $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Dato(s) Obtenidos"];
		
		$proyectos = [];
		if($_REQUEST["proyecto"] == 'todos') {
			$proyectos = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "ID_PROYECTO", ["ID_INVERSIONISTA" => $_REQUEST["inversionista"],"ARCHIVADO" =>0]);
		}else {
			$proyectos = [$_REQUEST['proyecto']];
		}

		$pagos = [];

		foreach ($proyectos as $key => $p) {
			
			$rendimiento = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", ["ID", "MESES[Int]", "MONTO_INVERTIDO[Number]", "DEUDA[Number]", "CAPITAL[Number]", "VAL_DEUDA[Number]", "VAL_CAPITAL[Number]", "FECHA_INVERSION"], ["ID_PROYECTO" => $p, "ID_INVERSIONISTA" => $_REQUEST["inversionista"]]);

			// DEUDA
			$inversion_en_deuda = ($rendimiento['DEUDA'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$deuda_ganancia = ($inversion_en_deuda * $rendimiento['VAL_DEUDA']) / 100;

			// CAPITAL
			$inversion_en_capital = ($rendimiento['CAPITAL'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$capital_ganancia = ($inversion_en_capital * $rendimiento['VAL_CAPITAL']) / 100;

			$ganancia = $deuda_ganancia;
			$meses = $rendimiento['MESES'];
			$fecha_actual = date('Y-m-d');

			$fecha_inversion = date($rendimiento['FECHA_INVERSION']);
			$fecha_termino_inversion = date("Y-m-d", strtotime($fecha_inversion."+ ". $meses ." months"));

			$datetime1 = new DateTime($fecha_inversion);
			$datetime2 = new DateTime($fecha_termino_inversion);
			$dias_de_inversion = $datetime2->diff($datetime1)->format("%a");;

			$ganancia_por_dia = $ganancia / $dias_de_inversion;

			// FILTROS 
			$meses = $_REQUEST['meses'];
			if($meses == 'todos') {
				$meses = 100000;
			}
			$fecha_termino_filtro = date("Y-m-d", strtotime($fecha_actual."- ". $meses ." months"));
			$datetime1 = new DateTime($fecha_termino_filtro);
			$datetime2 = new DateTime($fecha_actual);
			$numero_dias = $datetime2->diff($datetime1)->format("%a");


			$fecha_comienzo = "";
			if($fecha_actual <= $fecha_termino_inversion) {
				$fecha_comienzo = $fecha_actual;
			}else {
				$fecha_comienzo = $fecha_termino_inversion;
			}

			$aux = 0;
			if($fecha_actual === $fecha_termino_inversion) {
				$aux = 1;
			}

			for ($i = 0; $i < $numero_dias; $i++) { 
				$pago = new stdClass();
				$pago->FECHA = date("Y-m-d", strtotime($fecha_comienzo."- ". ($i + $aux) ." days"));
				if($pago->FECHA < $fecha_inversion) {
					break;
				}
				$pago->TOTAL = $ganancia_por_dia;
				array_push($pagos, $pago);
			}
		}

		// $rendimiento = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", ["ID", "MESES[Int]", "MONTO_INVERTIDO[Number]", "DEUDA[Number]", "CAPITAL[Number]", "VAL_DEUDA[Number]", "VAL_CAPITAL[Number]", "FECHA_INVERSION"], ["ID_PROYECTO" => $_REQUEST["proyecto"], "ID_INVERSIONISTA" => $_REQUEST["inversionista"]]);

		// // DEUDA
		// $inversion_en_deuda = ($rendimiento['DEUDA'] * $rendimiento['MONTO_INVERTIDO']) / 100;
		// $deuda_ganancia = ($inversion_en_deuda * $rendimiento['VAL_DEUDA']) / 100;

		// // CAPITAL
		// $inversion_en_capital = ($rendimiento['CAPITAL'] * $rendimiento['MONTO_INVERTIDO']) / 100;
		// $capital_ganancia = ($inversion_en_capital * $rendimiento['VAL_CAPITAL']) / 100;

		// $ganancia = $deuda_ganancia + $capital_ganancia;
		// $meses = $rendimiento['MESES'];
		// $fecha_actual = date('Y-m-d');

		// $fecha_inversion = date($rendimiento['FECHA_INVERSION']);
		// $fecha_termino_inversion = date("Y-m-d", strtotime($fecha_inversion."+ ". $meses ." months"));

		// $datetime1 = new DateTime($fecha_inversion);
		// $datetime2 = new DateTime($fecha_termino_inversion);
		// $dias_de_inversion = $datetime2->diff($datetime1)->format("%a");;

		// $ganancia_por_dia = $ganancia / $dias_de_inversion;

		// // FILTROS 
		// $meses = $_REQUEST['meses'];
		// if($meses == 'todos') {
		// 	$meses = 100000;
		// }
		// $fecha_termino_filtro = date("Y-m-d", strtotime($fecha_actual."- ". $meses ." months"));
		// $datetime1 = new DateTime($fecha_termino_filtro);
		// $datetime2 = new DateTime($fecha_actual);
		// $numero_dias = $datetime2->diff($datetime1)->format("%a");

		// $pagos = [];

		// $fecha_comienzo = "";
		// if($fecha_actual <= $fecha_termino_inversion) {
		// 	$fecha_comienzo = $fecha_actual;
		// }else {
		// 	$fecha_comienzo = $fecha_termino_inversion;
		// }

		// $aux = 0;
		// if($fecha_actual === $fecha_termino_inversion) {
		// 	$aux = 1;
		// }

		// for ($i = 0; $i < $numero_dias; $i++) { 
		// 	$pago = new stdClass();
		// 	$pago->FECHA = date("Y-m-d", strtotime($fecha_comienzo."- ". ($i + $aux) ." days"));
		// 	if($pago->FECHA < $fecha_inversion) {
		// 		break;
		// 	}
		// 	$pago->TOTAL = $ganancia_por_dia;
		// 	array_push($pagos, $pago);
		// }
		
		$response['data'] = $pagos;

		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_pagos_proyecto_inver_diarios");

// ================ GET TABLERO INVERSIONES DE UN PROYECTO ================= 
	$router->map( 'GET', "$entidad/proyecto/inversionista/tablero_inversiones/", function() {
		global $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Dato(s) Obtenidos"];

		$proyectos = [];
		if($_REQUEST["proyecto"] == 'todos') {
			$proyectos = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "ID_PROYECTO", ["ID_INVERSIONISTA" => $_REQUEST["inversionista"],"ARCHIVADO" =>0]);
		}else {
			$proyectos = [$_REQUEST['proyecto']];
		}

		// VARIABLES
		$proyecto_inversion_total = 0;
		$proyecto_total_pagos = 0;
		$proyecto_deuda_porcentaje = 0;
		$proyecto_capital_porcentaje = 0;

		$inversionista_portafolio = 0;
		$inversionista_invertido_deuda_porcentaje = 0;
		$inversionista_invertido_capital_porcentaje = 0;
		$inversionista_invertido_deuda_porcentaje_personalizado = 0;
		$inversionista_invertido_capital_porcentaje_personalizado = 0;

		$inversionista_deuda = 0;
		$inversionista_deuda_ganancia = 0;

		$inversionista_capital = 0;
		$inversionista_capital_ganancia = 0;

		$proyectos_datos = [];
		$inversion_todos_proyectos = 0;

		foreach ($proyectos as $key => $p) {
			$proyecto = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTOS", ["NOMBRE", "COLOR", "INVERSION_TOTAL[Number]", "DEUDA[Number]", "CAPITAL[Number]"], ["ID" => $p, "ID_INSTANCIA" => $INSTANCIA]);
			
			// Obtener total de pagos que se han hecho de todos los inversionistas
			$ids = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "ID", ["ID_PROYECTO" => $p]);
			$total_pagos = $database->sum("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS", "PAGO", ["ID_PROYECTO_INVERSIONISTA" => $ids, "ID_INSTANCIA" => $INSTANCIA]);

			// Obtener rendimiendo (deuda y capital) que definio el inversionista
			$rendimiento = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", ["ID", "MONTO_INVERTIDO[Number]", "DEUDA[Number]", "CAPITAL[Number]", "VAL_DEUDA[Number]", "VAL_CAPITAL[Number]"], ["ID_PROYECTO" => $p, "ID_INVERSIONISTA" => $_REQUEST["inversionista"]]);

			$proyecto_inversion_total += $proyecto['INVERSION_TOTAL'];
			$proyecto_total_pagos += $total_pagos;

			$proyecto_deuda_porcentaje += $rendimiento['VAL_DEUDA'];
			$proyecto_capital_porcentaje += $rendimiento['VAL_CAPITAL'];

			// INFORMACIÓN DE INVERSION DE USUARIO
			$inversionista_portafolio += $rendimiento['MONTO_INVERTIDO'];
			$inversionista_invertido_deuda_porcentaje += $rendimiento['DEUDA'];
			$inversionista_invertido_capital_porcentaje += $rendimiento['CAPITAL'];
			$inversionista_invertido_deuda_porcentaje_personalizado += $rendimiento['VAL_DEUDA'];
			$inversionista_invertido_capital_porcentaje_personalizado += $rendimiento['VAL_CAPITAL'];

			// DEUDA
			$inversion_en_deuda = ($rendimiento['DEUDA'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$inversionista_deuda += $inversion_en_deuda;
			$inversionista_deuda_ganancia += ($inversion_en_deuda * $rendimiento['VAL_DEUDA']) / 100;
			//echo $inversion_en_deuda. '   ';

			// CAPITAL
			$inversion_en_capital = ($rendimiento['CAPITAL'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$inversionista_capital += $inversion_en_capital;
			$inversionista_capital_ganancia += ($inversion_en_capital * $rendimiento['VAL_CAPITAL']) / 100;

			array_push($proyectos_datos, [
				'NOMBRE' => $proyecto['NOMBRE'],
				'INVERSION' => $rendimiento['MONTO_INVERTIDO'],
				'COLOR' => $proyecto['COLOR'],
			]);
			$inversion_todos_proyectos += $rendimiento['MONTO_INVERTIDO'];
		}

		$count_proyectos = count($proyectos);
		if($count_proyectos >= 2) {
			$inversionista_invertido_deuda_porcentaje = ($inversionista_invertido_deuda_porcentaje * 100) / (100 * $count_proyectos);
			$inversionista_invertido_capital_porcentaje = ($inversionista_invertido_capital_porcentaje * 100) / (100 * $count_proyectos);
		}

		$data = new stdClass();
		$data->PROYECTO = new stdClass();
		$data->PROYECTO->INVERSION_TOTAL = $proyecto_inversion_total;
		$data->PROYECTO->TOTAL_PAGOS = $proyecto_total_pagos;
		$data->PROYECTO->DEUDA_PROCENTAJE = $proyecto_deuda_porcentaje;
		$data->PROYECTO->CAPITAL_PROCENTAJE = $proyecto_capital_porcentaje;

		// INFORMACIÓN DE INVERSION DE USUARIO
		$data->INVERSIONISTA = new stdClass();
		$data->INVERSIONISTA->PORTAFOLIO = $inversionista_portafolio;
		$data->INVERSIONISTA->INVERTIDO_A_DEUDA_PORCENTAJE = $inversionista_invertido_deuda_porcentaje;
		$data->INVERSIONISTA->INVERTIDO_A_CAPITAL_PROCENTAJE = $inversionista_invertido_capital_porcentaje;
		$data->INVERSIONISTA->INVERTIDO_A_DEUDA_PORCENTAJE_PERSONALIZADO = $inversionista_invertido_deuda_porcentaje_personalizado;
		$data->INVERSIONISTA->INVERTIDO_A_CAPITAL_PROCENTAJE_PERSONALIZADO = $inversionista_invertido_capital_porcentaje_personalizado;

		// DEUDA
		$data->INVERSIONISTA->DEUDA = $inversionista_deuda;
		$data->INVERSIONISTA->DEUDA_GANANCIA = $inversionista_deuda_ganancia;

		// CAPITAL
		$data->INVERSIONISTA->CAPITAL = $inversionista_capital;
		$data->INVERSIONISTA->CAPITAL_GANANCIA = $inversionista_capital_ganancia;
	
		//Proyectos Inversion en todos los proyectos
		$count_proyectos = count($proyectos);
		if($count_proyectos >= 1 && $_REQUEST["proyecto"] == 'todos') {
			$data->PROYECTOS->INVERSION_TOTAL = $inversion_todos_proyectos;
			foreach ($proyectos_datos as $key => $value) {
				$proyectos_datos[$key]['PORCENTAJE'] = $value['INVERSION'] * 100 / $inversion_todos_proyectos;
			}
			$data->PROYECTOS->RESUMEN_INVERSION = $proyectos_datos;
		}

		$response["data"] = $data;
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_inverionista_capital");

// ================ GET ALL NOTICIAS GENERALES================= 
	$get_crowfounding_noticias_generales = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_NOTICIAS");
	$get_crowfounding_noticias_generales->columns = "*";
	$get_crowfounding_noticias_generales->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/noticias/generales/", function(){
		global $get_crowfounding_noticias_generales;
		$response = $get_crowfounding_noticias_generales->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_noticias_generales");

// ================ GET ALL NOTICIAS PROYECTOS POR ID================= 
	//CONSULTAR NOTICIAS PROYECTO POR ID
	$get_crowfounding_noticias_proyectos_actualizaciones = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_NOTICIAS");
	$get_crowfounding_noticias_proyectos_actualizaciones->columns = "*";
	$get_crowfounding_noticias_proyectos_actualizaciones->where = ["ID_PROYECTO" => $_REQUEST["id"],"ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/noticias/proyectos/actualizaciones/", function(){
		global $get_crowfounding_noticias_proyectos_actualizaciones;
		$response = $get_crowfounding_noticias_proyectos_actualizaciones->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_noticias_proyectos_actualizaciones");

// ================ GET ALL FOTOS DE PROYECTO ================= 
	$get_crowfounding_fotos_proyecto_id = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_FOTOS");
	$get_crowfounding_fotos_proyecto_id->columns = ["ID", "IMAGEN", "ORDEN"];
	$get_crowfounding_fotos_proyecto_id->where = ["ID_PROYECTO" => $_REQUEST["id"],"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/proyecto/fotos/id/", function(){
		global $get_crowfounding_fotos_proyecto_id;
		$response = $get_crowfounding_fotos_proyecto_id->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_fotos_proyecto_id");

// =========== GET PROYECTOS TERMINADOS POR FECHA ===========
	$get_crowfounding_proyectos_terminados = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS");
	$get_crowfounding_proyectos_terminados->columns = ["NOMBRE", "IMAGEN_PRINCIPAL","PERMALINK"];
	$get_crowfounding_proyectos_terminados->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "PLAZO_ESTIMADO_FIN[<]" => date("Y-m-d")];
	$router->map('GET',"$entidad/proyectos/terminados/plazo_fin/", function(){
		global $get_crowfounding_proyectos_terminados;
		$response = $get_crowfounding_proyectos_terminados->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyectos_terminados_plazo_fin");

// ================ GET ALL PROYECTOS ACTIVOS ================= 
	$get_crowfounding_proyectos_activos = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS");
	$get_crowfounding_proyectos_activos->columns = "*";
	$get_crowfounding_proyectos_activos->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyectos_activos/", function(){
		global $get_crowfounding_proyectos_activos;
		$response = $get_crowfounding_proyectos_activos->execute();
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_proyectos_activos");

// ================ NOTIFICAR INVERSION =================
	$router->map( 'POST', "$entidad/notificacion/nuevo/", function(){
		global $INSTANCIA, $mailjet, $mailjet_resources;

		$get_sitio_mail = new GetByDBOperation("TBL_WEBSITE_SITIOS");
		$get_sitio_mail->columns = ["ID", "NOMBRE", "DOMINIO", "EMAILS"];
		$get_sitio_mail->where = ["ID_INSTANCIA" => $INSTANCIA];
		$response = $get_sitio_mail->execute();
		
		$nombre = $_REQUEST["nombre"];
		$correo = $_REQUEST["correo"];
		$nombre_proyecto = $_REQUEST["nombre_proyecto"];
		$cantidad_invertir = $_REQUEST["cantidad_invertir"];
		$tasa = $_REQUEST["tasa"];
		$aux = explode(",",$_REQUEST["porcentaje"]);
		if($tasa=='capital'){$porcentaje = $aux[0];}else{$porcentaje = $aux[1];};
		//$correoN = $_REQUEST["correoN"];
		

		$additional_variables = [
			"name"=>$nombre,
			"email"=>$correo,
			"proyectname"=>$nombre_proyecto,
			"amountinvest"=>$cantidad_invertir,
			"cup"=>$tasa,
			"por"=>$porcentaje."% "
		];

		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => "noreplay@clevertechnology.com.mx",
						'Name' => "TRECE INVERSIONES"
					],
					'To' => [
						[
							'Email' => $response["data"]["EMAILS"],
							//'Email' => 'urieljaeng@gmail.com',
							'Name' => $response["data"]["NOMBRE"]
						]
					],
					'TemplateID' => 4529709,
					'TemplateLanguage' => true,
        			'Subject' => "NUEVA INVERSIÓN",
        			'Variables' => $additional_variables
				]
			]
		];

		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

		$envio_response = $email_result->getData()['Messages'][0];
		if($envio_response['Status'] === 'success'){
			$response = ["response"=>"success", "message"=>"Se ha enviado correctamente el email"];
		} else {
			$response = ["response"=>"error", "message"=>"No se ha enviado el mensaje"];
		}

		//var_dump($data->nombre);
		$response['data'] = ['email_info' => $envio_response];
		print_r(json_encode($response));
	}, $entidad."_notificacion_new_inversionista");

// =========== GET ETAPA REGISTRO INVERSIONISTA ===========
	$get_etapa_inversionista_registro = new GetByDBOperation("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS");
	$get_etapa_inversionista_registro->columns = ["ETAPA","EMAIL"];
	$get_etapa_inversionista_registro->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["id"]];
	$router->map('GET',"$entidad/etapa/inversionista/", function(){
		global $get_etapa_inversionista_registro;
		$response = $get_etapa_inversionista_registro->execute();
		print_r(json_encode($response));
	}, $entidad."get_etapa_inversionista_registro");

// =================== INSERT INVERSIONISTA ===================
	$router->map( 'POST', "$entidad/insert/inversionista/", function(){
		global $database,$INSTANCIA,$email, $mailjet, $mailjet_resources, $email_result;
		$json = file_get_contents("php://input"); 
		$inversionista = json_decode($json);	
		$response = [];
		$password = password_hash($inversionista->CONTRASEÑA, PASSWORD_DEFAULT);
		$comprobacion = $database->get("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS", "*", ["EMAIL"=>$inversionista->EMAIL]);
		$usuario_registrado = $database->get("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS", "*", ["EMAIL"=>$inversionista->EMAIL,"ETAPA" => "finalizado"]);
		$data = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",["PASSWORD","EMAIL"],["EMAIL"=>$inversionista->EMAIL, "ID_INSTANCIA" => $INSTANCIA]);	
		$verify = 0;
		if(password_verify($inversionista->CONTRASEÑA,$data["PASSWORD"])){
			$verify = 1;
		}
		if($usuario_registrado){
			$response = ["response" => "problem", "message" => "Inversionista existente con registro completo", "data" => "1"];
		}else {
		if($comprobacion){
				if (!$data && $verify == 0) {
					$response = ["response" => "error", "message" => "No existe el inversionista"];
				}else if ($data && $verify == 0) {
					$response = ["response" => "error", "message" => "Inversionista existente pero no coincide la contraseña registrada", "data" => "1"];
				}else if ($data && $verify == 1){		
					$response = ["response" => "problem", "message" => "Inversionista existente" , "data" => $comprobacion];
				}
		}else if(!$comprobacion){	
		$response = [];
		$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
				[
					"NOMBRE" => $inversionista->NOMBRE,
					"APELLIDOS" => $inversionista->APELLIDOS,
					"ID_INSTANCIA" => $INSTANCIA,
					"EMAIL" => $inversionista->EMAIL,
					"PASSWORD" => $password
				]);	
		$id_usuario_publico = $database->id();
		$permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyz';
		$codigo_verificacion = substr(str_shuffle($permitted_chars), 0, 6);
		$database->insert("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",
							[
							"ID_USUARIO_PUBLICO"=>$id_usuario_publico,
							"NOMBRE" => $inversionista->NOMBRE,
							"APELLIDOS" => $inversionista->APELLIDOS,
							"EMAIL"=>$inversionista->EMAIL,
							"ETAPA"=>"verificar_correo",
							"ID_INSTANCIA"=>$INSTANCIA,
							"CODIGO_VERIFICACION"=> $codigo_verificacion,
							]);
		$id_inversionista = $database->id();
		$template = 4529722;
		$additional_variables = [
			"codigo"=>$codigo_verificacion
		];

		$body = [
		    'Messages' => [
		      [
		        'From' => [
		          'Email' =>"noreplay@clevertechnology.com.mx",
		          'Name' => "Trece Inversiones"
		        ],
		        'To' => [
		          [
		            'Email' => $inversionista->EMAIL,
		            'Name' => 'Usuario'
		          ]
		        ],
		        'TemplateID' => $template,
		        'TemplateLanguage'=> true,
		        'Subject' => "Tu código para verificar",
		        'Variables' => $additional_variables
		        
		      ]
		    ]
		  ];

		  $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);	

		$response = ["response" => "success", "message" => "Datos registrados correctamente", "data" => $id_inversionista];
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>"No se registraron los datos", "error"=>$database->error()[2]];	
			}							
		}
	}
		print_r(json_encode($response));
 	}, $entidad."_insert_inversionista_nuevo_");

// ================== VERIFICAR CORREO ============================
$router->map('PUT', "$entidad/verificar/correo/inversionista/", function(){
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input"); 
    $inversionista = json_decode($json);	
    $response = [];
    $comprobacion = $database->select("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",
        [
            "CODIGO_VERIFICACION",
        ],
        [
            "ID" => $inversionista->ID, 
            "CODIGO_VERIFICACION" => $inversionista->CODIGO_VERIFICACION
        ]
    );
    if($comprobacion){
    	$database->update("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",
	        [
	            "CODIGO_VERIFICACION" => "",
	            "ETAPA" => "generales"
	        ],
	        [
	            "ID" => $inversionista->ID, 
	            "CODIGO_VERIFICACION" => $inversionista->CODIGO_VERIFICACION
	        ]
	    );
    	$response = ["response" => "success", "message" => "Correo verificado correctamente", "data" => $inversionista->ID];
    	$response["last"] = $database; 
    } else if(!$comprobacion){	
        $response = ["response"=>"error", "message"=>"No se verifico el correo", "error"=>$database->error()[2]];
        $response["last"] = $database->last(); 
    }
    print_r(json_encode($response));
}, $entidad."update_verificar_correo_inversionista");	

// ================== UPDATE DATOS INVERSIONISTA============================
$router->map('PUT', "$entidad/actualizar/datos/inversionista/", function(){
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input"); 
    $inversionista = json_decode($json);	
    $response = [];
    $actualizar = $inversionista->ACTUALIZAR;
	if($actualizar == "archivos"){
		if($inversionista->ARCHIVO=='INE'){
			$database->update("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",
		        [
		        	"ARCHIVO_INE" => $inversionista->ARCHIVO_INE,
		            "RFC" => $inversionista->RFC,
		            "CURP" => $inversionista->CURP,
		            "ETAPA" => "perfil"
		        ],
		        [
		            "ID" => $inversionista->ID
		        ]
		    );
		}else if($inversionista->ARCHIVO=='PASAPORTE'){
			$database->update("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",
		        [
		            "PASAPORTE" => $inversionista->PASAPORTE,
		            "ARCHIVO_PASAPORTE" => $inversionista->ARCHIVO_PASAPORTE,
		            "RFC" => $inversionista->RFC,
		            "CURP" => $inversionista->CURP,
		            "ETAPA" => "perfil"
		        ],
		        [
		            "ID" => $inversionista->ID
		        ]
		    );
		}else if($inversionista->ARCHIVO=='CONSTANCIA'){
			$database->update("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",
		        [
		        	"ARCHIVO_SITUACION_FISCAL" => $inversionista->ARCHIVO_SITUACION_FISCAL,
		            "RFC" => $inversionista->RFC,
		            "CURP" => $inversionista->CURP,
		            "ETAPA" => "perfil"
		        ],
		        [
		            "ID" => $inversionista->ID
		        ]
		    );
		}

    }
    if($actualizar == "generales"){
	    $database->update("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",
	        [
	            "GENERO" => $inversionista->GENERO,
                "FECHA_DE_NACIMIENTO" => $inversionista->FECHA_DE_NACIMIENTO,
                "ESTADO_NACIMIENTO" => $inversionista->ESTADO_NACIMIENTO,
                "NACIONALIDAD" => $inversionista->NACIONALIDAD,
                "TELEFONO" => $inversionista->TELEFONO,
	            "ETAPA" => "curp"
	        ],
	        [
	            "ID" => $inversionista->ID
	        ]
	    );
	}else if($actualizar == "perfil"){
	    $database->update("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",
	        [
	            "INVERSION" => $inversionista->INVERSION,
	            "REPRESENTANTE_LEGAL" => $inversionista->REPRESENTANTE_LEGAL,
	            "PROPIETARIO" => $inversionista->PROPIETARIO,
	            "ETAPA" => "domicilio"
	        ],
	        [
	            "ID" => $inversionista->ID
	        ]
	    );
	}else if($actualizar == "domicilio"){
	    $database->update("TBL_CUSTOM_CROWFOUNDING_INVERSIONISTAS",
	        [
	            "DOMICILIO" => $inversionista->DOMICILIO,
	            "ETAPA" => "finalizado"
	        ],
	        [
	            "ID" => $inversionista->ID
	        ]
	    );
	}
    	$response = ["response" => "success", "message" => "Datos actualizados correctamente", "data" => $inversionista->ID];
	    if ($database->error()[1] > 0) {
	        $response = ["response"=>"error", "message"=>"No se actualizaron los datos ", "error"=>$database->error()[2]];
	    }
    print_r(json_encode($response));
}, $entidad."update_actualizar_datos_inversionista");

// ================ GET ALL SECCIONES DE UN PROYECTO ================= 
	$router->map( 'GET', "$entidad/proyecto/secciones/", function(){
		global $database, $INSTANCIA;

		$id_proyecto = $_REQUEST["id_proyecto"];
		$categorias = $database->query("SELECT DISTINCT CATEGORIA FROM TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES WHERE ID_INSTANCIA = $INSTANCIA AND ID_PROYECTO = $id_proyecto AND ACTIVO = 1")->fetchAll();
		for($i = 0; $i < count($categorias); $i++){
			$seccionesXcategoria = $database->select("TBL_CUSTOM_CROWFOUNDING_BLOG_SECCIONES", "*", ["AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["id_proyecto"], "CATEGORIA" => $categorias[$i]["CATEGORIA"], "ACTIVO" => 1], "ORDER" => "ORDEN"]);
			$response[$categorias[$i]["CATEGORIA"]] = $seccionesXcategoria;
		}

		print_r(json_encode($response));
	}, $entidad."_get_proyecto_secciones");

// ================ GET ALL ARCHIVOS DE PROYECTO ================= 
	$get_crowfounding_proyecto_all_archivos = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTO_ARCHIVOS");
	$get_crowfounding_proyecto_all_archivos->columns = ["ID", "TITULO", "DESCRIPCION", "ARCHIVO"];
	$get_crowfounding_proyecto_all_archivos->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PROYECTO" => $_REQUEST["proyecto"], "ACTIVO" => 1];
	$router->map( 'GET', "$entidad/proyecto/all/archivos/", function() {
		global $get_crowfounding_proyecto_all_archivos;
		$response = $get_crowfounding_proyecto_all_archivos->execute();
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_all_archivos");

// ================ GET ALL PAGOS BY INVERSIONISTA ================= 
	$get_crowfounding_pagos_by_user = new GetDBOperation("TBL_CUSTOM_CROWFOUNDING_PROYECTOS");
	$get_crowfounding_pagos_by_user->join = ["[><]TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA" => ["ID" => "ID_PROYECTO"], "[><]TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS" => ["TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ID" => "ID_PROYECTO_INVERSIONISTA"]];
	$get_crowfounding_pagos_by_user->columns = "*";
	$get_crowfounding_pagos_by_user->where = ["TBL_CUSTOM_CROWFOUNDING_PROYECTOS.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_CROWFOUNDING_PROYECTOS.ACTIVO" => 1, "ID_INVERSIONISTA"=>$_REQUEST["user"], "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA.ARCHIVADO" => 0, "TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA_PAGOS.ARCHIVADO" => 0];
	$router->map( 'GET', "$entidad/pagos_by_user/", function(){
		global $get_crowfounding_pagos_by_user;
		$response = $get_crowfounding_pagos_by_user->execute();
		for($i = 0; $i < count($response["data"]); $i++){
			if($response["data"][$i]["TIPO_PAGO"] == "Capital"){
				$response["data"][$i]["T_CAPITAL"] = $response["data"][$i]["PAGO"];
				$response["data"][$i]["T_INTERESES"] = "";
			}else if($response["data"][$i]["TIPO_PAGO"] == "Intereses"){
				$response["data"][$i]["T_CAPITAL"] = "";
				$response["data"][$i]["T_INTERESES"] = $response["data"][$i]["PAGO"];
			}else if($response["data"][$i]["TIPO_PAGO"] == "Capital/Intereses"){
				$response["data"][$i]["T_CAPITAL"] = $response["data"][$i]["PAGO"];
				$response["data"][$i]["T_INTERESES"] = $response["data"][$i]["PAGO"];
			}else if($response["data"][$i]["TIPO_PAGO"] == ""){
				$response["data"][$i]["T_CAPITAL"] = $response["data"][$i]["PAGO"];
				$response["data"][$i]["T_INTERESES"] = "";
			}
			$response["data"][$i]["CANT_RECIBIDA"] = number_format($response["data"][$i]["PAGO"] - $response["data"][$i]["IVA_RETENIDO"] - $response["data"][$i]["ISR_RETENIDO"], 2, ".", "");
		}
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_pagos_by_user");

// ================ GET RETORNOS GENERADOS DE INVERSIONISTA ================= 
	$router->map( 'GET', "$entidad/proyecto/inversionista/retornos_generados/", function() {
		global $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Dato(s) Obtenidos"];
	
		$proyectos = [];
		if($_REQUEST["proyecto"] == 'todos') {
			$proyectos = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "ID_PROYECTO", ["ID_INVERSIONISTA" => $_REQUEST["inversionista"],"ARCHIVADO" =>0]);
		}else {
			$proyectos = [$_REQUEST['proyecto']];
		}
	
		// VARIABLES
		$inversionista_deuda_ganancia = 0;
		$inversionista_capital_ganancia = 0;
		$proyectos_datos = [];
	
		foreach ($proyectos as $key => $p) {
			$proyecto = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTOS", ["NOMBRE","COLOR"], ["ID" => $p, "ID_INSTANCIA" => $INSTANCIA]);
		
			$rendimiento = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", ["ID", "MONTO_INVERTIDO[Number]", "DEUDA[Number]", "CAPITAL[Number]", "VAL_DEUDA[Number]", "VAL_CAPITAL[Number]"], ["ID_PROYECTO" => $p, "ID_INVERSIONISTA" => $_REQUEST["inversionista"]]);
		
			// DEUDA
			$inversion_en_deuda = ($rendimiento['DEUDA'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$inversionista_deuda_ganancia_temp = ($inversion_en_deuda * $rendimiento['VAL_DEUDA']) / 100;
			$inversionista_deuda_ganancia += ($inversion_en_deuda * $rendimiento['VAL_DEUDA']) / 100;
		
			// CAPITAL
			$inversion_en_capital = ($rendimiento['CAPITAL'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$inversionista_capital_ganancia_temp = ($inversion_en_capital * $rendimiento['VAL_CAPITAL']) / 100;
			$inversionista_capital_ganancia += ($inversion_en_capital * $rendimiento['VAL_CAPITAL']) / 100;
		
			$proyeccion = [];
			$retorno_generado = $inversionista_deuda_ganancia_temp + $inversionista_capital_ganancia_temp;
			$retorno_generado_dividido = $retorno_generado / 12;
			$retorno_generado_acumulado = 0;
			array_push($proyeccion, $retorno_generado_acumulado);
			for($i = 1; $i < 12; $i++){
				$retorno_generado_acumulado += $retorno_generado_dividido;
				array_push($proyeccion, $retorno_generado_acumulado);
			}
			array_push($proyeccion, $retorno_generado);
		
			array_push($proyectos_datos, [
				'NOMBRE' => $proyecto['NOMBRE'],
				'COLOR' => $proyecto['COLOR'],
				'PROYECCION' => $proyeccion,
			]);
		}
	
		if(count($proyectos) > 1){
			$proyeccion = [];
			$retorno_generado = $inversionista_deuda_ganancia + $inversionista_capital_ganancia;
			$retorno_generado_dividido = $retorno_generado / 12;
			$retorno_generado_acumulado = 0;
			array_push($proyeccion, $retorno_generado_acumulado);
			for($i = 1; $i < 12; $i++){
				$retorno_generado_acumulado += $retorno_generado_dividido;
				array_push($proyeccion, $retorno_generado_acumulado);
			}
			array_push($proyeccion, $retorno_generado);
		
			array_unshift($proyectos_datos, [
				'NOMBRE' => 'Total',
				'PROYECCION' => $proyeccion,
			]);
		}
	
		$response["data"] = $proyectos_datos;
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_inverionista_retornos_generados");

// ================ GET TABLA RESULTADOS DE INVERSIONISTA ================= 
	$router->map( 'GET', "$entidad/proyecto/inversionista/tabla_resultados/", function() {
		global $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Dato(s) Obtenidos"];
		$response["data"] = [["FIRST_COL" => "Invertido"], ["FIRST_COL" => "Intereses ganados"], ["FIRST_COL" => "Rendimientos"], ["FIRST_COL" => "Balance"]];
		$response["header"] = [];

		$proyectos = [];
		if($_REQUEST["proyecto"] == 'todos') {
			$proyectos = $database->select("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", "ID_PROYECTO", ["ID_INVERSIONISTA" => $_REQUEST["inversionista"],"ARCHIVADO" =>0]);
			if(count($proyectos) > 1){
				$response["header"] = ["", "Inicial"];
			}else{
				$response["header"] = [""];
			}
		}else {
			$proyectos = [$_REQUEST['proyecto']];
			$response["header"] = [""];
		}

		// VARIABLES
		$inversionista_deuda_ganancia = 0;
		$inversionista_capital_ganancia = 0;
		$rendimiento_porcentaje_acumulado = 0;
		$monto_invertido_acumulado = 0;
		$proyectos_datos = [];

		foreach ($proyectos as $key => $p) {
			$proyecto = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTOS", ["NOMBRE"], ["ID" => $p, "ID_INSTANCIA" => $INSTANCIA]);
		
			$rendimiento = $database->get("TBL_CUSTOM_CROWFOUNDING_PROYECTO_INVERSIONISTA", ["ID", "MONTO_INVERTIDO[Number]", "DEUDA[Number]", "CAPITAL[Number]", "VAL_DEUDA[Number]", "VAL_CAPITAL[Number]"], ["ID_PROYECTO" => $p, "ID_INVERSIONISTA" => $_REQUEST["inversionista"]]);
			
			array_push($response["header"],$proyecto['NOMBRE']);

			$monto_invertido_acumulado += $rendimiento['MONTO_INVERTIDO'];
			$response["data"][0][str_replace(' ', '_', $proyecto['NOMBRE'])] = "$" . number_format($rendimiento['MONTO_INVERTIDO'],2,".",",");

			// DEUDA
			$inversion_en_deuda = ($rendimiento['DEUDA'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$inversionista_deuda_ganancia_temp = ($inversion_en_deuda * $rendimiento['VAL_DEUDA']) / 100;
			$inversionista_deuda_ganancia += $inversionista_deuda_ganancia_temp;
		
			// CAPITAL
			$inversion_en_capital = ($rendimiento['CAPITAL'] * $rendimiento['MONTO_INVERTIDO']) / 100;
			$inversionista_capital_ganancia_temp = ($inversion_en_capital * $rendimiento['VAL_CAPITAL']) / 100;
			$inversionista_capital_ganancia += $inversionista_capital_ganancia_temp;

			$retorno_generado = $inversionista_deuda_ganancia_temp + $inversionista_capital_ganancia_temp;
			$response["data"][1][str_replace(' ', '_', $proyecto['NOMBRE'])] = "$" . number_format($retorno_generado,2,".",",");

			$rendimiento_porcentaje = $retorno_generado / $rendimiento['MONTO_INVERTIDO'] * 100;
			$rendimiento_porcentaje_acumulado += $rendimiento_porcentaje;
			$response["data"][2][str_replace(' ', '_', $proyecto['NOMBRE'])] = number_format($rendimiento_porcentaje,2,".",",")."%";
			
			if(count($proyectos) > 1){
				$response["data"][3][str_replace(' ', '_', $proyecto['NOMBRE'])] = "";
			}else{
				$balance_total_indv = $rendimiento['MONTO_INVERTIDO'] + $retorno_generado;
				$response["data"][3][str_replace(' ', '_', $proyecto['NOMBRE'])] = "$" . number_format($balance_total_indv,2,".",",");
			}
		}

		if(count($proyectos) > 1){
			$response["data"][0]["INICIAL"] = "$" . number_format($monto_invertido_acumulado,2,".",",");
			$retorno_generado = $inversionista_deuda_ganancia + $inversionista_capital_ganancia;
			$response["data"][1]["INICIAL"] = "$" . number_format($retorno_generado,2,".",",");
			$promedio_rendimiento_porcentaje = $rendimiento_porcentaje_acumulado / count($proyectos);
			$response["data"][2]["INICIAL"] = number_format($promedio_rendimiento_porcentaje,2,".",",")."%";
			$balance_total = $monto_invertido_acumulado + $retorno_generado;
			$response["data"][3]["INICIAL"] = "$" . number_format($balance_total,2,".",",");
		}

		//$response["data"] = $proyectos_datos;
		print_r(json_encode($response));
	}, $entidad."get_crowfounding_proyecto_inverionista_tabla_resultados");


	// ================ GET ALL PROYECTOS ACTIVOS FILT================= 
	$router->map( 'GET', "$entidad/proyectos_activos_filter/", function(){
		global $database, $INSTANCIA;
		if($_REQUEST["filtro"]){
			if($_REQUEST["filtro"] == 'disp'){
				$proyectos_filtrados = $database ->query(
					"SELECT * , (CASE WHEN INVERSION_TOTAL = CAPITAL_RECAUDADO THEN'NO DISPONIBLE'  ELSE 'DISPONIBLE' END) AS 'DISPONIBILIDAD'
					FROM TBL_CUSTOM_CROWFOUNDING_PROYECTOS 
					WHERE ID_INSTANCIA = $INSTANCIA AND INVERSION_TOTAL != CAPITAL_RECAUDADO AND ACTIVO = 1"
				)->fetchAll();
			}else if($_REQUEST["filtro"] == 'todos'){
				$proyectos_filtrados = $database ->query(
					"SELECT * , (CASE WHEN INVERSION_TOTAL = CAPITAL_RECAUDADO THEN'NO DISPONIBLE'  ELSE 'DISPONIBLE' END) AS 'DISPONIBILIDAD'
					FROM TBL_CUSTOM_CROWFOUNDING_PROYECTOS 
					WHERE ID_INSTANCIA = $INSTANCIA AND ACTIVO = 1"
				)->fetchAll();
			}
			else{
				$proyectos_filtrados = $database ->query(
					"SELECT * , (CASE WHEN INVERSION_TOTAL = CAPITAL_RECAUDADO THEN'NO DISPONIBLE'  ELSE 'DISPONIBLE' END) AS 'DISPONIBILIDAD'
					FROM TBL_CUSTOM_CROWFOUNDING_PROYECTOS 
					WHERE ID_INSTANCIA = $INSTANCIA AND INVERSION_TOTAL = CAPITAL_RECAUDADO AND ACTIVO = 1"
				)->fetchAll();
			}
		}else{
			$proyectos_filtrados = $database ->query(
				"SELECT * , (CASE WHEN INVERSION_TOTAL = CAPITAL_RECAUDADO THEN'NO DISPONIBLE'  ELSE 'DISPONIBLE' END) AS 'DISPONIBILIDAD'
				FROM TBL_CUSTOM_CROWFOUNDING_PROYECTOS 
				WHERE ID_INSTANCIA = $INSTANCIA AND ACTIVO = 1"
			)->fetchAll();
		}
		$response["data"] = $proyectos_filtrados;
		print_r(json_encode($response));
	}, $entidad."_get_crowfounding_proyectos_activos_filter");

?>