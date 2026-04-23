<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/golfhub";

// ============== REGISTRO NUEVO CLIENTE ==============

$router->map("POST", "$entidad/clientes/", function () {
	global $database, $INSTANCIA;
	$response = ["response" => "success", "message" => "Datos guardados correctamente"];

	$json = file_get_contents("php://input");
	$cliente = json_decode($json);

	// Corroborar que no exista usuario ese email
	if ($database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", ["EMAIL" => $cliente->email, "ID_INSTANCIA" => $INSTANCIA])) {
		$response = ["response" => "registered", "message" => "Este usuario ya está registrado", "id" => 0];
		print_r(json_encode($response));
		die();
	}

	// if ($cliente->pais != "México") {
	if (
		is_null($cliente->name) || $cliente->name == ""
		|| is_null($cliente->email) || $cliente->email == ""
		|| is_null($cliente->whatsapp) || $cliente->whatsapp == ""
		|| is_null($cliente->fechaNacimiento) || $cliente->fechaNacimiento == ""
		|| is_null($cliente->password) || $cliente->password == ""
		// || is_null($cliente->sexo) || $cliente->sexo == ""
		// || is_null($cliente->ciudad) || $cliente->ciudad == ""
		// || is_null($cliente->comoNosConociste) || $cliente->comoNosConociste == ""
		|| is_null($cliente->politicaPrivacidad) || $cliente->politicaPrivacidad == ""
		|| is_null($cliente->terminosCondiciones) || $cliente->terminosCondiciones == ""
	) {
		$response = ["response" => "not data", "message" => "Por favor, completa todos los campos del formulario.", "data" => $cliente];
		print_r(json_encode($response));
		die();
	}
	// }
	// if ($cliente->pais == "México") {
	// 	if (
	// 		is_null($cliente->name) || $cliente->name == ""
	// 		|| is_null($cliente->email) || $cliente->email == ""
	// 		|| is_null($cliente->whatsapp) || $cliente->whatsapp == ""
	// 		|| is_null($cliente->fechaNacimiento) || $cliente->fechaNacimiento == ""
	// 		|| is_null($cliente->sexo) || $cliente->sexo == ""
	// 		|| is_null($cliente->ciudad) || $cliente->ciudad == ""
	// 		|| is_null($cliente->cp) || $cliente->cp == ""
	// 		|| is_null($cliente->comoNosConociste) || $cliente->comoNosConociste == ""
	// 	) {
	// 		$response = ["response" => "error", "message" => "Por favor, completa todos los campos del formulario."];
	// 		print_r(json_encode($response));
	// 		die();
	// 	}
	// }

	$password = password_hash((string)$cliente->password, PASSWORD_DEFAULT);


	$database->insert(
		"TBL_CUSTOM_GOLFHUB_USUARIOS",
		[
			"NOMBRE" => $cliente->name,
			"EMAIL" => $cliente->email,
			"WHATSAPP" => $cliente->whatsapp,
			"FECHA_NACIMIENTO" => $cliente->fechaNacimiento,
			"PASSWORD" => $password,
			"SEXO" => NULL,
			"PAIS" => NULL,
			"CIUDAD" => NULL,
			"CODIGO_POSTAL" => NULL,
			"COMO_NOS_CONOCISTE" => $cliente->comoNosConociste,
			"ID_INSTANCIA" => $INSTANCIA
		]
	);
	$response["id"] = $database->id();
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "Por favor, ponte en contacto con el dueño de la página. " . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$database->insert(
		"TBL_WEBSITE_USUARIOS_PUBLICOS",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"NOMBRE" => $cliente->name,
			"EMAIL" => $cliente->email,
		]
	);
	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "Por favor, ponte en contacto con el dueño de la página. " . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	print_r(json_encode($response));
}, $entidad . "_insert_golfhub_cliente");

// ================ GET ALL PISOS ================= 

$get_golfhub_pisos = new GetDBOperation("TBL_CUSTOM_GOLFHUB_PISOS");
$get_golfhub_pisos->columns = ["ID", "NOMBRE", "COSTO_EXTRA"];
$get_golfhub_pisos->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map('GET', "$entidad/pisos/", function () {
	global $get_golfhub_pisos, $INSTANCIA;
	$response = $get_golfhub_pisos->execute();
	print_r(json_encode($response));
}, $entidad . "_get_golfhub_pisos");


// ================ GET BAHIAS DISPONIBLES BY PISO  ================= 

$get_golfhub_bahias_disponibles_by_piso = new GetDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS");
$get_golfhub_bahias_disponibles_by_piso->columns = ["ID", "NOMBRE", "PRECIO"];
$router->map('GET', "$entidad/bahias_disponibles_by_piso/", function () {
	global $get_golfhub_bahias_disponibles_by_piso, $database, $INSTANCIA;
	$where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PISO" => $_REQUEST["piso"]];
	if (count($_REQUEST["bahias_reservadas"]) > 0) {
		$where_not_id = ["ID[!]" => $_REQUEST["bahias_reservadas"]];
		$where = array_merge($where, $where_not_id);
	}
	$get_golfhub_bahias_disponibles_by_piso->where = $where;
	$response = $get_golfhub_bahias_disponibles_by_piso->execute();
	if ($response["response"] === "error") {
		print_r(json_encode($response));
		die();
	}
	$bahias = $response["data"];
	$bahias_disponibles = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
	$fecha = date("d/m/Y", strtotime($_REQUEST["fecha"]));
	foreach ($bahias as $key => $bahia) {
		$json_search = "JSON_CONTAINS(BAHIAS->'$[*].ID', JSON_ARRAY('" . $bahia["ID"] . "'))";
		$where_validate = "WHERE (`ID_INSTANCIA` = '" . $INSTANCIA . "' AND `FECHA` = '" . $_REQUEST["fecha"] . "' AND " . $json_search . " AND (DATE_ADD(CAST(CONCAT(STR_TO_DATE('" . $fecha . "','%d/%m/%Y'),' ','" . $_REQUEST["hora_entrada"] . "') AS DATETIME),INTERVAL 1 MINUTE) <= CAST(CONCAT(FECHA,' ',HORA_SALIDA) AS DATETIME) AND DATE_SUB(CAST(CONCAT(STR_TO_DATE('" . $fecha . "','%d/%m/%Y'),' ','" . $_REQUEST["hora_salida"] . "') AS DATETIME),INTERVAL 1 MINUTE) >= CAST(CONCAT(FECHA,' ',HORA_ENTRADA) AS DATETIME)))";
		if (!$database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES", Medoo\Medoo::raw($where_validate)) && !$database->has("TBL_CUSTOM_GOLFHUB_CHECKIN", Medoo\Medoo::raw($where_validate))) {
			array_push($bahias_disponibles["data"], $bahia);
		}
		//echo ($database->last());
	}
	print_r(json_encode($bahias_disponibles));
}, $entidad . "_get_bahias_disponibles_by_piso");


// ================ GET HORARIOS GENERALES =================
// Variables globales para almacenar los horarios
$global_horariosGenerales = [];

$get_golfhub_horariosGenerales = new GetDBOperation("TBL_CUSTOM_GOLFHUB_HORARIO_GENERAL");
$get_golfhub_horariosGenerales->columns = ["DIA_HABIL", "HORA_INICIAL", "HORA_FINAL", "ULTIMA_HORA", "DIA_SEMANA"];
$get_golfhub_horariosGenerales->where = ["ID_INSTANCIA" => $INSTANCIA];

$router->map('GET', "$entidad/horarios-generales/", function () {
	global $get_golfhub_horariosGenerales, $global_horariosGenerales;
	$response = $get_golfhub_horariosGenerales->execute();

	// Resultado en la variable global
	$global_horariosGenerales = $response;

	print_r(json_encode($response));
}, $entidad . "get_golfhub_horarios_generales");

// ================ GET HORARIOS ESPECIALES =================
$global_horariosEspeciales = [];

$get_golfhub_horariosEspeciales = new GetDBOperation("TBL_CUSTOM_GOLFHUB_HORARIOS_ESPECIALES");
$get_golfhub_horariosEspeciales->columns = ["DIA_HABIL", "HORA_INICIAL", "HORA_FINAL", "FECHA_INICIO", "FECHA_FIN", "ULTIMA_HORA", "DESCRIPCION", "MENSAJE"];
$get_golfhub_horariosEspeciales->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
$router->map('GET', "$entidad/horarios-especiales/", function () {
	global $get_golfhub_horariosEspeciales, $global_horariosEspeciales;
	$response = $get_golfhub_horariosEspeciales->execute();

	// Resultado en la variable global
	$global_horariosEspeciales = $response;

	print_r(json_encode($response));
}, $entidad . "get_golfhub_horarios_especiales");

// ================ INSERT RESERVACION ================= 

$insert_golfhub_reservacion = new InsertDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES", ["ID_CLIENTE", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS"]);
$insert_golfhub_reservacion->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map('POST', "$entidad/reservacion/", function () {
	global $insert_golfhub_reservacion, $database, $INSTANCIA, $global_horariosGenerales, $get_golfhub_horariosGenerales, $global_horariosEspeciales, $get_golfhub_horariosEspeciales;
	$json = file_get_contents("php://input");
	$reservacion = json_decode($json);
	$bahias = $reservacion->BAHIAS;
	$diaSemana = date('w', strtotime($reservacion->FECHA));
	$fecha = date("d/m/Y", strtotime($reservacion->FECHA));
	// if ($diaSemana == 1) {
	// 	$response = new stdClass();
	// 	$response->response = "error";
	// 	$response->message = "La fecha elegida es día lunes, no se pueden hacer reservaciones los lunes";
	// } else {
		foreach ($bahias as $key => $bahia) {
			$json_search = "JSON_CONTAINS(BAHIAS->'$[*].ID', JSON_ARRAY('" . $bahia["ID"] . "'))";
			$where_validate = "WHERE (`ID_INSTANCIA` = '" . $INSTANCIA . "' AND `FECHA` = '" . $reservacion->FECHA . "' AND " . $json_search . " AND (DATE_ADD(CAST(CONCAT(STR_TO_DATE('" . $fecha . "','%d/%m/%Y'),' ','" . $reservacion->HORA_ENTRADA . "') AS DATETIME),INTERVAL 1 MINUTE) <= CAST(CONCAT(FECHA,' ',HORA_SALIDA) AS DATETIME) AND DATE_SUB(CAST(CONCAT(STR_TO_DATE('" . $fecha . "','%d/%m/%Y'),' ','" . $reservacion->HORA_SALIDA . "') AS DATETIME),INTERVAL 1 MINUTE) >= CAST(CONCAT(FECHA,' ',HORA_ENTRADA) AS DATETIME)))";
			if ($database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES", Medoo\Medoo::raw($where_validate)) || $database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES", Medoo\Medoo::raw($where_validate))) {
				$response = ["response" => "error", "message" => "No se pudo reservar, bahias ocupadas"];
				print_r(json_encode($response));
				die();
			}
		}
	// }


	// === Restriccion evitar reservar 15 minutos antes de la hora		

	date_default_timezone_set("America/Mexico_City");

	$fecha_actual = date("Y-m-d");

	//$horaActual = new DateTime("16:47:00");
	$horaActual = new DateTime();
	$horaActual->format("i");

	//$horaReservacion = new DateTime("17:00:00");
	$horaReservacion = new DateTime($reservacion->HORA_ENTRADA);
	$horaReservacion->format("i");

	if ((($horaActual->format("H") + 1) == $horaReservacion->format("H")) && ($fecha_actual == $reservacion->FECHA)) {		//Si no entra, no reserva en la hora siguiente a la actual, puede avanzar sin problema
		$minutos = $horaActual->diff($horaReservacion)->format("%i");

		if ($minutos <= 5) {			//Si no entra, aun faltan mas de 15 minutos para la siguiente hora, puede reservar			
			$response = "-1";
			print_r(json_encode($response));
			die();
		}
	}

	// === Validacion cruce de horario ===
	// Validar cruce en tabla TBL_CUSTOM_GOLFHUB_RESERVACIONES
	$revisar_cruce_reservaciones = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
	FROM `TBL_CUSTOM_GOLFHUB_RESERVACIONES`
	WHERE (STATUS = 'pagada' || STATUS = 'reservada' || STATUS = 'creada') AND FECHA = '" . $reservacion->FECHA . "' AND ((HORA_ENTRADA <= '" . $reservacion->HORA_ENTRADA . "' && HORA_SALIDA >= '" . $reservacion->HORA_SALIDA . "') || ('" . $reservacion->HORA_ENTRADA . "' < HORA_ENTRADA && '" . $reservacion->HORA_SALIDA . "' > HORA_ENTRADA && '" . $reservacion->HORA_SALIDA . "' < HORA_SALIDA) || ('" . $reservacion->HORA_ENTRADA . "' < HORA_SALIDA && '" . $reservacion->HORA_SALIDA . "' > HORA_SALIDA && '" . $reservacion->HORA_ENTRADA . "' > HORA_ENTRADA) || ('" . $reservacion->HORA_ENTRADA . "' <= HORA_ENTRADA && '" . $reservacion->HORA_SALIDA . "' >= HORA_SALIDA))")->fetchAll();

	foreach ($revisar_cruce_reservaciones as $key) {
		foreach (json_decode($bahias) as $value) {
			for ($i = 0; $i < count($key); $i++) {

				if (json_decode($key['ID'])[$i]	==  $value->ID) {

					//print_r("\nParece que la bahia " . $value->NOMBRE . " ya esta ocupada");
					$response = "0";
					print_r(json_encode($response));
					die();
				}
			}
		}
	}

	//Validar hora de entrada no cruza con reservacion
	/* $revisar_hora_entrada = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
	FROM `TBL_CUSTOM_GOLFHUB_RESERVACIONES`
	WHERE FECHA = '" . $reservacion->FECHA . "' AND HORA_ENTRADA BETWEEN '" . $reservacion->HORA_ENTRADA . "' AND '" . $reservacion->HORA_SALIDA . "'")->fetchAll();


		foreach ($revisar_hora_entrada as $key) {

			foreach (json_decode($bahias) as $value) {
				for ($i = 0; $i < count($key); $i++) {

					if (json_decode($key['ID'])[$i]	==  $value->ID) {

						//print_r("\nParece que la bahia " . $value->NOMBRE . " ya esta ocupada");
						$response = "0";
						print_r(json_encode($response));
						die();
					}
				}
			}
		} */

	//Validar hora de salida no cruza con reservacion
	/* $revisar_hora_salida = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
	FROM `TBL_CUSTOM_GOLFHUB_RESERVACIONES`
	WHERE FECHA = '" . $reservacion->FECHA . "' AND HORA_SALIDA BETWEEN '" . $reservacion->HORA_ENTRADA . "' AND '" . $reservacion->HORA_SALIDA . "'")->fetchAll();


		foreach ($revisar_hora_salida as $key) {

			foreach (json_decode($bahias) as $value) {
				for ($i = 0; $i < count($key); $i++) {

					if (json_decode($key['ID'])[$i]	==  $value->ID) {

						//print_r("\nParece que la bahia " . $value->NOMBRE . " ya esta ocupada");
						$response = "0";
						print_r(json_encode($response));
						die();
					}
				}
			}
		} */

	// Validar cruce en tabla TBL_CUSTOM_GOLFHUB_CHECKIN
	$revisar_cruce_checkin = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
	FROM `TBL_CUSTOM_GOLFHUB_CHECKIN`
	WHERE FECHA = '" . $reservacion->FECHA . "' AND ((HORA_ENTRADA <= '" . $reservacion->HORA_ENTRADA . "' && HORA_SALIDA >= '" . $reservacion->HORA_SALIDA . "') || ('" . $reservacion->HORA_ENTRADA . "' < HORA_ENTRADA && '" . $reservacion->HORA_SALIDA . "' > HORA_ENTRADA && '" . $reservacion->HORA_SALIDA . "' < HORA_SALIDA) || ('" . $reservacion->HORA_ENTRADA . "' < HORA_SALIDA && '" . $reservacion->HORA_SALIDA . "' > HORA_SALIDA && '" . $reservacion->HORA_ENTRADA . "' > HORA_ENTRADA) || ('" . $reservacion->HORA_ENTRADA . "' <= HORA_ENTRADA && '" . $reservacion->HORA_SALIDA . "' >= HORA_SALIDA))")->fetchAll();

	foreach ($revisar_cruce_checkin as $key) {
		foreach (json_decode($bahias) as $value) {
			for ($i = 0; $i < count($key); $i++) {

				if (json_decode($key['ID'])[$i]	==  $value->ID) {

					//print_r("\nParece que la bahia " . $value->NOMBRE . " ya esta ocupada");
					$response = "0";
					print_r(json_encode($response));
					die();
				}
			}
		}
	}

	//Validar hora de entrada no cruza con checkin
	/* $revisar_hora_entrada = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
	FROM `TBL_CUSTOM_GOLFHUB_CHECKIN`
	WHERE FECHA = '" . $reservacion->FECHA . "' AND HORA_ENTRADA BETWEEN '" . $reservacion->HORA_ENTRADA . "' AND '" . $reservacion->HORA_SALIDA . "'")->fetchAll();


	foreach ($revisar_hora_entrada as $key) {

		foreach (json_decode($bahias) as $value) {
			for ($i = 0; $i < count($key); $i++) {

				if (json_decode($key['ID'])[$i]	==  $value->ID) {

					//print_r("\nParece que la bahia " . $value->NOMBRE . " ya esta ocupada");
					$response = "0";
					print_r(json_encode($response));
					die();
				}
			}
		}
	} */

	//Validar hora de salida no cruza con checkin
	/* $revisar_hora_salida = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
	FROM `TBL_CUSTOM_GOLFHUB_CHECKIN`
	WHERE FECHA = '" . $reservacion->FECHA . "' AND HORA_SALIDA BETWEEN '" . $reservacion->HORA_ENTRADA . "' AND '" . $reservacion->HORA_SALIDA . "'")->fetchAll();


	foreach ($revisar_hora_salida as $key) {

		foreach (json_decode($bahias) as $value) {
			for ($i = 0; $i < count($key); $i++) {

				if (json_decode($key['ID'])[$i]	==  $value->ID) {

					//print_r("\nParece que la bahia " . $value->NOMBRE . " ya esta ocupada");
					$response = "0";
					print_r(json_encode($response));
					die();
				}
			}
		}
	} */

	// Validar que el horario de reserva cumpla con las reglas de negocios ---------------------------------------

	date_default_timezone_set('America/Mexico_City');

	$date = new DateTime($reservacion->FECHA);

	$diasSemana = array('domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado');
	// Obtener el nombre del día de la semana en español
	$dia = $diasSemana[$date->format('w')];

	// Obtener la hora de entrada y salida desde la request
	$horaEntrada = $reservacion->HORA_ENTRADA;
	$horaSalida = $reservacion->HORA_SALIDA;

	// ------------------------------------------
	// TEST
	// Si los horarios no están cargados, ejecuta la consulta de horarios
	if (empty($global_horariosGenerales)) {
		$global_horariosGenerales = $get_golfhub_horariosGenerales->execute();
	}
	if (empty($global_horariosEspeciales)) {
		$global_horariosEspeciales = $get_golfhub_horariosEspeciales->execute();
	}

	$horariosGen = json_encode($global_horariosGenerales);
	$horariosGenArray = json_decode($horariosGen, true);

	$horariosEsp = json_encode($global_horariosEspeciales);
	$horariosEspArray = json_decode($horariosEsp, true);

	$horariosPermitidos = [];

	foreach ($horariosGenArray["data"] as $key) {

		if ($key['DIA_HABIL'] == '0') {
			$horariosPermitidos[$key['DIA_SEMANA']] = null;
		} else {
			$horariosPermitidos[$key['DIA_SEMANA']] = [$key['HORA_INICIAL'], $key['ULTIMA_HORA']];
		}
	}
	// ------------------------------------------
	$fechaActualInit = date('Y-m-d');
	$fechaActualInit = new DateTime($fechaActualInit);
	$fechaActual = $fechaActualInit->format('Y-m-d');

	$fechaSelect = $reservacion->FECHA;
	// print_r($fechaSelect);
	// print_r($fechaActual);

	// Genera un para posterior obtener los dias, para el array de validación
	$horEsp = [];
	foreach ($horariosEspArray['data'] as $horario) {

		$fechaInicio = new DateTime($horario['FECHA_INICIO']);
		$fechaInicio = $fechaInicio->format('Y-m-d');

		$fechaFinal = new DateTime($horario['FECHA_FIN']);
		$fechaFinal = $fechaFinal->format('Y-m-d');

		if ($fechaSelect >= $fechaInicio && $fechaSelect <= $fechaFinal) {

			$fechaInicioArr = explode('-', $horario['FECHA_INICIO']);
			$fechaFinArr = explode('-', $horario['FECHA_FIN']);

			$minFecha = (int)$fechaInicioArr[2];
			$maxFecha = (int)$fechaFinArr[2];

			for ($i = $minFecha; $i <= $maxFecha; $i++) {
				$fechaInicioArr[2] = str_pad($i, 2, '0', STR_PAD_LEFT);
				array_push($horEsp, [implode("-", $fechaInicioArr), $horario['HORA_INICIAL'], $horario['ULTIMA_HORA']]);
			}
		}
	}

	// print_r(json_encode($horEsp));

	if (!empty($horEsp)) {
		$diasSemanaEspanol = [
			'Monday' => 'lunes',
			'Tuesday' => 'martes',
			'Wednesday' => 'miércoles',
			'Thursday' => 'jueves',
			'Friday' => 'viernes',
			'Saturday' => 'sábado',
			'Sunday' => 'domingo',
		];
		foreach ($horEsp as $key) {

			$fecha = new DateTime($key[0]);
			$dia = $diasSemanaEspanol[$fecha->format('l')];

			if ($key[1] == '00:00:00') {
				$horariosPermitidos[$dia] = null;
			} else {
				$horariosPermitidos[$dia] = [$key[1], $key[2]];
			}
		}
	}

	// ------------------------------------------

	// print_r(json_encode($horariosPermitidos));

	// Validar según las reglas de negocio
	// if (isset($horariosPermitidos[$dia])) {
	if (array_key_exists($dia, $horariosPermitidos)) {
		$rango = $horariosPermitidos[$dia];
		if (is_null($rango)) {
			// Si el rango es null, no se permiten reservaciones en ese día
			$response = ['response' => 'error horario', "message" => "La fecha elegida es día $dia, no se pueden hacer reservaciones"];
		} elseif ($horaEntrada < $rango[0] || $horaSalida > $rango[1]) {
			// Si la hora de entrada o salida no están dentro del rango permitido
			$response = ['response' => 'error horario', "message" => "El horario permitido para reservaciones los $dia es de {$rango[0]} a {$rango[1]}"];
		} else {
			// Procesar la reservación
			$insert_golfhub_reservacion->add_external_value("NOTIFICACION", md5(date("YmdHmis") . $reservacion->ID_CLIENTE . "-" . $INSTANCIA . "-" . $bahias[0]->ID . "-" . $reservacion->HORA_ENTRADA . "-" . $reservacion->HORA_SALIDA. "-" . $reservacion->TOTAL));
			$response = $insert_golfhub_reservacion->execute();
			$response["ID"] = $database->id();
		}
	}

	//print_r("\nBahias reservadas"); 	
	print_r(json_encode($response));
}, $entidad . "_insert_golfhub_reservacion");

// ================ GET USUARIO BY EMAIL ================= 

$get_golfhub_usuario_by_email = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_USUARIOS");
$get_golfhub_usuario_by_email->columns = ["ID", "NOMBRE", "EMAIL", "WHATSAPP", "FECHA_NACIMIENTO", "SEXO", "PAIS", "CIUDAD"];
$get_golfhub_usuario_by_email->where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $_REQUEST["email"]];
$router->map('GET', "$entidad/usuario/", function () {
	global $get_golfhub_usuario_by_email, $INSTANCIA;
	$response = $get_golfhub_usuario_by_email->execute();
	print_r(json_encode($response));
}, $entidad . "_get_golfhub_usuario_by_email");






// ================ GET USUARIO BY EMAIL en PREPAGOS ================= 

$get_golfhub_usuario_by_email_prepago = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_PREPAGOS");
$get_golfhub_usuario_by_email_prepago->columns = ["ID", "ID_PAQUETE_PREPAGO", "NOMBRE", "VISITAS", "CATEGORIA"];
$get_golfhub_usuario_by_email_prepago->where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $_REQUEST["email"]];
$router->map('GET', "$entidad/usuarioprepago/", function () {
	global $get_golfhub_usuario_by_email_prepago, $INSTANCIA;
	$response = $get_golfhub_usuario_by_email_prepago->execute();
	print_r(json_encode($response));
}, $entidad . "_get_golfhub_usuario_by_email_prepago");



// ================ RESTAR VALOR VISITAS =================
$router->map('PUT', "$entidad/reducir_visitas/", function () {
	global $database, $INSTANCIA;
	$id_usuario = $_REQUEST["usuario"];
	$userExists = $database->has(
		"TBL_CUSTOM_GOLFHUB_PREPAGOS",
		["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_usuario]
	);
	if ($userExists) {
		$database->update(
			"TBL_CUSTOM_GOLFHUB_PREPAGOS",
			["VISITAS[-]" => 1],
			["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_usuario]
		);
		$response = ["response" => "success", "message" => "se restó 1 en VISITAS"];
	} else {
		$response = ["response" => "error", "message" => "El usuario no existe"];
	}

	print_r(json_encode($response));
}, $entidad . "_reducir_visitas");




// ================ GET SINGLE RESERVA CON DATOS DEL CLIENTE =================
$get_golfhub_reservacion_cliente = new GetDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
$get_golfhub_reservacion_cliente->join = ["[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
$get_golfhub_reservacion_cliente->columns = ["NOMBRE", "EMAIL", "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID", "ID_CLIENTE", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS", "LINK_QR", "NOTIFICACION", "TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA_CREACION","STATUS"];
$get_golfhub_reservacion_cliente->where = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID" => $_REQUEST['id']];
$router->map('GET', "$entidad/reservacion/by_id/", function () {
	global $get_golfhub_reservacion_cliente;
	$response = $get_golfhub_reservacion_cliente->execute();
	print_r(json_encode($response));
}, $entidad . "_get_golfhub_reservacion_cliente");

// ================ UPDATE STATUS RESERVACIÓN ================= 
$router->map('PUT', "$entidad/reservacion/status/", function () {
	global  $INSTANCIA, $database;
	$json 	= 	file_get_contents("php://input");
	$reservacion 	= 	json_decode($json);
	$response 	= 	array("response" => "success", "message" => "Status actualizado");
	// Actualizar el status en la tabla de pagos
	$database->update(
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES",
		[
			"STATUS" => $reservacion->STATUS,
		],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $reservacion->ID
		]
	);
	$response = ["response" => "success", "message" => "Se ha cambiado el status a la reservación"];
	// print($database->last());
	print_r(json_encode($response));
}, $entidad . "_update_golfhub_tatus_reservacion");

$router->map('GET', "$entidad/bahias/", function () {
	global $INSTANCIA, $database;
	$get_bahias = new GetDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS");
	$get_bahias->columns = ["ID", "IMAGEN", "NOMBRE", "NOTAS", "ID_PISO", "PRECIO", "TIPO", "PISO", "PUBLICA"];
	$get_bahias->where = ["ID_INSTANCIA" => $INSTANCIA];
	$response = $get_bahias->execute();
	print_r(json_encode($response));
}, $entidad . "_get_all_bahias");


// ================ GET RESERVACIONES BY DATE ================= 
$router->map('GET', "$entidad/reservaciones/bydate/", function () {
	global $INSTANCIA;
	$get_reservaciones_by_date = new GetDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
	$get_reservaciones_by_date->join = ["[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_reservaciones_by_date->columns = ["NOMBRE", "EMAIL", "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS"];
	$get_reservaciones_by_date->where = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA, "FECHA" => $_REQUEST['fecha'], "STATUS" => ["pagada", "reservada"]];

	$response = $get_reservaciones_by_date->execute();
	print_r(json_encode($response));
}, $entidad . "get_reservaciones_by_date");

// ================ GET Check-ins BY DATE ================= 
$router->map('GET', "$entidad/checkins/bydate/", function () {

	global $INSTANCIA;

	$get_checkins_by_date = new GetDBOperation("TBL_CUSTOM_GOLFHUB_CHECKIN");
	$get_checkins_by_date->join = ["[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_checkins_by_date->columns = ["NOMBRE", "EMAIL", "TBL_CUSTOM_GOLFHUB_CHECKIN.ID", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS"];
	$get_checkins_by_date->where = ["TBL_CUSTOM_GOLFHUB_CHECKIN.ID_INSTANCIA" => $INSTANCIA, "FECHA" => $_REQUEST['fecha']];

	$response = $get_checkins_by_date->execute();
	print_r(json_encode($response));
}, $entidad . "get_checkins_by_date");


// ================ Send mail de reservación ================= 
$router->map('POST', "$entidad/reservacion/email-qr/", function () {
	global $INSTANCIA, $mailjet, $mailjet_resources;

	$response = ["response" => "success", "message" => "Se ha enviado correctamente el email"];
	$json = file_get_contents("php://input");
	$data = json_decode($json, true);

	$correo = $_REQUEST['correo'];
	$additional_variables = $data;

	$body = [
		'Messages' => [
			[
				'From' => [
					'Email' => 'pagos@vistaalbosque.com',
					'Name' => 'Vista al Bosque'
				],
				'To' => [
					[
						'Email' => $correo,
						'Name' => $data->name,
					]
				],
				'TemplateID' => $additional_variables['templateId'],
				'TemplateLanguage' => true,
				'Subject' => 'Detalles de tu reservación',
				'Variables' => $additional_variables
			]
		]
	];

	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

	// end envio de email
	$envio_response = $email_result->getData()['Messages'][0];
	if ($envio_response['Status'] === 'success') {
		$response['message'] = 'Se ha enviado el mensaje';
	} else {
		$response['success'] = 'warning';
		$response['message'] = 'No se ha enviado el mensaje';
	}

	$response['data'] = ['email_info' => $envio_response];
	print_r(json_encode($response));
}, $entidad . "send_mail_qr");



// ================ UPDATE STATUS RESERVACIÓN ================= 
$router->map('PUT', "$entidad/reservacion/code-qr/", function () {
	global  $INSTANCIA, $database;
	$json 	= 	file_get_contents("php://input");
	$reservacion 	= 	json_decode($json);
	$response 	= 	array("response" => "success", "message" => "Reservacion actualizada");
	// Actualizar el status en la tabla de pagos
	$database->update(
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES",
		[
			"LINK_QR" => $reservacion->LINK_QR,
		],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $reservacion->ID
		]
	);
	$response = ["response" => "success", "message" => "Se ha cambiado el QR de la reservación"];
	// print($database->last());
	print_r(json_encode($response));
}, $entidad . "_update_golfhub_QR_reservacion");

// ================ GET ALL CONFIGURACIONES ================= 
$router->map('GET', "$entidad/configuraciones/", function () {
	global $INSTANCIA;

	$get_golfhub_configuraciones = new GetDBOperation("TBL_CUSTOM_GOLFHUB_CONFIGURACIONES");
	$get_golfhub_configuraciones->columns = ["ID", "KEY", "ZONA", "TIEMPO", "JUGADORES", "CATEGORIA", "PRECIO", "EXTRA"];
	$get_golfhub_configuraciones->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
	$response = $get_golfhub_configuraciones->execute();
	print_r(json_encode($response));
}, $entidad . "_get_golfhub_configuraciones");


// ================ IS CHECKOUT BAHIA BY RESERVACION  ================= 
$router->map('GET', "$entidad/reservacion/hascheckout/byBahia/", function () {
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Ya se hizo checkout"];
	$json = file_get_contents("php://input");
	$data = json_decode($json);
	if ($database->has("TBL_CUSTOM_GOLFHUB_CHECKOUT_RESERVACION", ["ID_INSTANCIA" => $INSTANCIA, "ID_RESERVACION" => $_REQUEST['RESERVACION'], "ID_BAHIA" => $_REQUEST['BAHIA']])) {
		print_r(json_encode($response));
		die();
	} else {
		$response = ["response" => "error", "message" => "Ya se ha hecho checkout"];
	}
	print_r(json_encode($response));
}, $entidad . "is_checkout_bahia_by_reservacion");

// ================ IS CHECKOUT BAHIA BY CHECKIN  ================= 
$router->map('GET', "$entidad/checkin/hascheckout/byBahia/", function () {
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Ya se hizo checkout"];
	$json = file_get_contents("php://input");
	$data = json_decode($json);
	if ($database->has("TBL_CUSTOM_GOLFHUB_CHECKOUT_CHECKIN", ["ID_INSTANCIA" => $INSTANCIA, "ID_CHECKIN" => $_REQUEST['CHECKIN'], "ID_BAHIA" => $_REQUEST['BAHIA']])) {
		print_r(json_encode($response));
		die();
	} else {
		$response = ["response" => "error", "message" => "Ya se ha hecho checkout"];
	}
	print_r(json_encode($response));
}, $entidad . "is_checkout_bahia_by_checkin");

// ================ PUT ALL RESEVACIONES PAGADAS QUE NO LLEGO EL CLIENTE ================= 
$router->map('PUT', "$entidad/reservaciones/status/", function () {
	global  $database, $INSTANCIA, $mailjet, $mailjet_resources;
	$response = ["response" => "success", "errors_send_email" => [], 'emails_enviados' => 0];

	$reservaciones_pagadas = $database->select(
		'TBL_CUSTOM_GOLFHUB_RESERVACIONES', //TABLE
		['ID', 'STATUS', 'HORA_ENTRADA', 'HORA_SALIDA', 'ID_CLIENTE', 'FECHA', 'TOTAL', 'ZONA', 'BAHIAS'], //COLUMS
		['ID_INSTANCIA' => $INSTANCIA, "STATUS" => 'pagada', "FECHA[<]" => date('Y-m-d')]
	); //WHERE

	foreach ($reservaciones_pagadas as $key => $value) {
		$cliente = $database->get(
			"TBL_CUSTOM_GOLFHUB_USUARIOS",
			["ID", "NOMBRE", "EMAIL"],
			["ID_INSTANCIA" => $INSTANCIA, "ID" => $value["ID_CLIENTE"]]
		);

		$database->update(
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES",
			[
				"STATUS" => "no-show",
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $value["ID"]
			]
		);
		$bahias = array_column(json_decode($value["BAHIAS"]), 'NOMBRE');

		$additional_variables = [
			"name" => $cliente["NOMBRE"],
			"fecha" => $value["FECHA"],
			"hora_entrada" => $value["HORA_ENTRADA"],
			"hora_salida" => $value["HORA_SALIDA"],
			"bahias" => implode(", ", $bahias),
		];
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => "pagos@vistaalbosque.com",
						'Name' => "Vista al Bosque"
					],
					'To' => [
						[
							'Email' => $cliente["EMAIL"],
							'Name' => $cliente["NOMBRE"],
						]
					],
					'TemplateID' => 4527518, // Id de template para reservaciones que no llegaron
					'TemplateLanguage' => true,
					'Subject' => 'Detalles de reservación perdida',
					'Variables' => $additional_variables
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		if ($email_result->getData()["Messages"][0]["Status"] == "error") {
			$data = new stdClass();
			$data->ESTATUS_EMAIL = $email_result->getData()["Messages"][0];
			$data->CLIENTE_EMAIL = $cliente["EMAIL"];
			$data->CLIENTE_ID = $cliente["ID"];
			$data->RESERVA_ID = $cliente["ID"];
			array_push($response['errors_send_email'], $data);
		} else {
			$response['emails_enviados'] += 1;
		}
	}
	print_r(json_encode($response));
}, $entidad . "put_reservaciones_status");


// ================ GET EVENTOS POR AÑO NO BORRADOS ==========
$get_eventos_no_borrados = new GetDBOperation("TBL_CALENDARIO_EVENTOS");
$get_eventos_no_borrados->columns = ["ID", "ID_INSTANCIA", "TITULO", "FECHA_INICIO", "FECHA_FIN"];
$get_eventos_no_borrados->where = [
	"OR" => [
		"FECHA_INICIO[<>]" => [date("Y-m-d H:i:s", mktime(0, 0, 0, 1, 1, $_REQUEST["year"])), date("Y-m-d H:i:s", mktime(23, 59, 59, 12, 31, $_REQUEST["year"]))],
		"FECHA_FIN[<>]" => [date("Y-m-d H:i:s", mktime(0, 0, 0, 1, 1, $_REQUEST["year"])), date("Y-m-d H:i:s", mktime(23, 59, 59, 12, 31, $_REQUEST["year"]))]
	],
	"ID_INSTANCIA" => $INSTANCIA,
	"ARCHIVADO" => 0
];
$router->map('GET', "$entidad/eventos/no_borrados/", function () {
	global $get_eventos_no_borrados;
	$response = $get_eventos_no_borrados->execute();
	print_r(json_encode($response));
}, $entidad . "get_eventos_no_borrados");

// ================ GET EVENTOS POR RANGO NO BORRADOS ==========
$get_eventos_no_borrados = new GetDBOperation("TBL_CALENDARIO_EVENTOS");
$get_eventos_no_borrados->columns = ["ID", "ID_INSTANCIA", "TITULO", "FECHA_INICIO", "FECHA_FIN"];
$get_eventos_no_borrados->where = [
	"OR" => [
		"FECHA_INICIO[<>]" => [$_REQUEST["start"], $_REQUEST["end"]],
		"FECHA_FIN[<>]" => [$_REQUEST["start"], $_REQUEST["end"]]
	],
	"ID_INSTANCIA" => $INSTANCIA,
	"ARCHIVADO" => 0
];
$router->map('GET', "$entidad/eventos/no_borrados/rango/", function () {
	global $get_eventos_no_borrados;
	$response = $get_eventos_no_borrados->execute();
	print_r(json_encode($response));
}, $entidad . "get_eventos_rango_no_borrados");

// ================ GET SINGLE EVENTO ============
$get_evento = new GetByDBOperation("TBL_CALENDARIO_EVENTOS");
$get_evento->columns = ["ID", "ID_INSTANCIA", "TITULO", "FECHA_INICIO", "FECHA_FIN"];
$get_evento->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
$router->map('GET', "$entidad/evento/", function () {
	global $get_evento;
	$response = $get_evento->execute();
	print_r(json_encode($response));
}, $entidad . "_get_evento");

// ================ GET POPUP ================= 
$getpopup = new GetByDBOperation("TBL_WEBSITE_POPUP");
$getpopup->columns = ["TITULO", "SUBTITULO", "TEXTO", "BOTON_LINK", "BOTON_TEXTO", "IMAGEN", "ACTIVO", "ID"];
$getpopup->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map('GET', "$entidad/PopUp/", function () {
	global $getpopup;

	$response = $getpopup->execute();
	print_r(json_encode($response));
}, $entidad . "Pop_Up");

// ================ GET PAGOS RECHAZADOS ================= 
$router->map('GET', "$entidad/pagos_rechazados/", function () {
	global $database, $INSTANCIA;

	$response = array();

	$select = [
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA",
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA",
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.TOTAL",
		"TBL_CUSTOM_GOLFHUB_USUARIOS.NOMBRE",
		"TBL_CUSTOM_GOLFHUB_USUARIOS.EMAIL",
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS"
	];

	$join = [
		"[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID"]
	];

	$from = "TBL_CUSTOM_GOLFHUB_RESERVACIONES";

	$where = [
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA,
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS" => "pago rechazado",
	];

	$results = $database->select($from, $join, $select, $where);

	$response["response"] = "ok";
	$response["data"] = $results;

	print_r(json_encode($response));
}, $entidad . "get_pagos_rechazados");

// ================ GET ARRAY DE ZONAS DE UNA RESERVACIÓN  =================
$router->map('GET', "$entidad/zona_reservacion/", function () {
	global $database, $INSTANCIA;

	$lista_zona = ['driving zone', 'simulador', 'mini-golf'];
	$response["response"] = "success";
	$response["data"] = $lista_zona;

	print_r(json_encode($response));
}, $entidad . "_get_zona_reservacion");

// ================ GET PAGOS REALIZADOS CORRECTAMENTE ================= 
$router->map('GET', "$entidad/pagos_realizados_correctamente/", function () {
	global $database, $INSTANCIA;

	// Lectura de parámetros de filtrado
	$zona = $_REQUEST["zona"];
	$fecha_inicial = $_REQUEST["fecha_inicial"];
	$fecha_final = $_REQUEST["fecha_final"];
	$procedencia = $_REQUEST["procedencia"];
	$pago = $_REQUEST["pago"];

	$where_reservaciones = [
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA,
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS" => ["pagada", "reservada"],
		"ORDER" => ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA" => "DESC"]
	];

	$where_checkin = [
		"TBL_CUSTOM_GOLFHUB_CHECKIN.ID_INSTANCIA" => $INSTANCIA,
		// "TBL_CUSTOM_GOLFHUB_CHECKIN.STATUS" => "show",
		"ORDER" => ["TBL_CUSTOM_GOLFHUB_CHECKIN.FECHA" => "DESC"]
	];

	if ($zona != 'null' && $zona != '') {
		$where_reservaciones["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA"] = $zona;
		$where_checkin["TBL_CUSTOM_GOLFHUB_CHECKIN.ZONA"] = $zona;
		if ($zona == "Mini-golf") {
			$where_checkin["TBL_CUSTOM_GOLFHUB_CHECKIN.ZONA"] = "mini golf";
		}
	}
	if ($fecha_inicial != 'null' && $fecha_inicial != "") {
		$where_reservaciones["TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA[>=]"] = $fecha_inicial . " 00:00:00";
		$where_checkin["TBL_CUSTOM_GOLFHUB_CHECKIN.FECHA[>=]"] = $fecha_inicial . " 00:00:00";
	}
	if ($fecha_final != 'null' && $fecha_final != "") {
		$where_reservaciones["TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA[<=]"] = $fecha_final . " 23:59:59";
		$where_checkin["TBL_CUSTOM_GOLFHUB_CHECKIN.FECHA[<=]"] = $fecha_final . " 23:59:59";
	}

	$lista_reservaciones_p = $database->select(
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES",
		[
			"[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID"]
		],
		[
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA",
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA",
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.TOTAL",
			"TBL_CUSTOM_GOLFHUB_USUARIOS.NOMBRE",
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS"
		],
		$where_reservaciones
	);

	$lista_checkin_p = $database->select(
		"TBL_CUSTOM_GOLFHUB_CHECKIN",
		[
			"[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID"]
		],
		[
			"TBL_CUSTOM_GOLFHUB_CHECKIN.FECHA",
			"TBL_CUSTOM_GOLFHUB_CHECKIN.ZONA",
			"TBL_CUSTOM_GOLFHUB_CHECKIN.TOTAL",
			"TBL_CUSTOM_GOLFHUB_USUARIOS.NOMBRE",
			"TBL_CUSTOM_GOLFHUB_CHECKIN.STATUS",
			"TBL_CUSTOM_GOLFHUB_CHECKIN.TIPO_PAGO"
		],
		$where_checkin
	);

	// Formatear registros según su procedencia 
	foreach ($lista_reservaciones_p as &$reservacion) {
		if ($reservacion["STATUS"] == "pagada") {
			$reservacion["PROCEDENCIA"] = "Sitio Web";
		} else if ($reservacion["STATUS"] == "reservada") {
			$reservacion["PROCEDENCIA"] = "Range";
		}
	}
	unset($reservacion);

	foreach ($lista_checkin_p as &$checkin) {
		$checkin["PROCEDENCIA"] = "Range";
	}
	unset($checkin);


	// Formatear el tipo de pago de reservaciones
	foreach ($lista_reservaciones_p as &$reservacion) {
		$reservacion["TIPO_PAGO"] = "tarjeta";
	}
	unset($reservacion);

	// Concatenamos ambos resultados de las consultas
	$data = array_merge($lista_reservaciones_p, $lista_checkin_p);

	// Filtrado por procedencia
	if ($procedencia != 'null' && $procedencia != "") {
		$data = array_values(array_filter($data, function ($item) use ($procedencia) {
			return $item['PROCEDENCIA'] === $procedencia;
		}));
	}

	// Filtrado por tipo de pago
	if ($pago != 'null' && $pago != "") {
		$data = array_values(array_filter($data, function ($item) use ($pago) {
			return $item['TIPO_PAGO'] === $pago;
		}));
	}

	// Filtrar por total diferente a 0
	$data = array_values(array_filter($data, function ($item) use ($pago) {
		return $item['TOTAL'] != 0;
	}));


	// Formateo de mayuscula al principio 
	foreach ($data as &$p) {
		if ($p["ZONA"] == "mini-golf" || $p["ZONA"] == "mini golf") {
			$p["ZONA"] = "Minigolf";
		}
		$p["ZONA"] = ucfirst($p["ZONA"]);
		$p["TIPO_PAGO"] = ucfirst($p["TIPO_PAGO"]);
	}
	unset($p);



	$error_info = $database->error();
	if ($error_info[2]) {
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
	}

	if (!$mensaje_error) {
		$response["response"] = "ok";
		$response["data"] = $data;
	} else {
		$response["response"] = "error";
		$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
	}

	print_r(json_encode($response));
}, $entidad . "get_pagos_realizados_correctamente");

// =============== Actualiza reservacion con id de usuario =============
$router->map('PUT', "$entidad/reservacion/id_cliente/", function () {
	global  $INSTANCIA, $database;
	$id_reservacion = $_REQUEST["id_reservacion"];
	$id_usuario = $_REQUEST["id_cliente"];
	$response = array("response" => "success", "message" => "id de cliente actualizado");

	// Verifica que la orden no este asignada a otro usuario
	if ($database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES", ["ID" => $id_reservacion, "ID_INSTANCIA" => $INSTANCIA, "ID_CLIENTE" => 0]) || (!($database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES", ["ID" => $id_reservacion, "ID_INSTANCIA" => $INSTANCIA, "ID_CLIENTE" => 0])) && $database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES", ["ID" => $id_reservacion, "ID_INSTANCIA" => $INSTANCIA, "STATUS" => "CREADA"]))) {
		// Actualizar el id de cliente en la tabla de reservaciones
		$database->update(
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES",
			[
				"ID_CLIENTE" => $id_usuario,
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $id_reservacion
			]
		);
		$response = ["response" => "success", "message" => "Se ha cambiado el id de cliente de la reservación"];
		print_r(json_encode($response));
		die();
	}
	$response = ["response" => "error", "message" => "Esta reservacion ya tiene un cliente registrado"];
	print_r(json_encode($response));
	die();
}, $entidad . "_update_golfhub_id_cliente_reservacion");


// ================ Send mail para compartir reservación ================= 
$router->map('POST', "$entidad/reservacion/compartir-email/", function () {
	global $INSTANCIA, $mailjet, $mailjet_resources;

	$response = ["response" => "success", "message" => "Se ha enviado correctamente el email"];

	try {
		// Get and decode JSON input
		$json = file_get_contents("php://input");
		$data = json_decode($json);

		if (!$data) {
			throw new Exception("Invalid JSON data");
		}

		// Validate required fields
		$requiredFields = ['id_reserva', 'fecha', 'hora_entrada', 'hora_salida', 'bahias', 'link', 'remitenteCorreo', 'remitenteNombre'];
		foreach ($requiredFields as $field) {
			if (!isset($data->$field) || empty($data->$field)) {
				throw new Exception("Missing required field: $field");
			}
		}

		// Check for either 'correo' or 'destinatarioCorreo'
		if (!isset($data->correo) && !isset($data->destinatarioCorreo)) {
			throw new Exception("Missing required field: correo or destinatarioCorreo");
		}
		$correo = isset($data->correo) ? $data->correo : $data->destinatarioCorreo;

		// Check for either 'name' or 'destinatarioNombre'
		if (!isset($data->name) && !isset($data->destinatarioNombre)) {
			throw new Exception("Missing required field: name or destinatarioNombre");
		}
		$name = isset($data->name) ? $data->name : $data->destinatarioNombre;

		// Ensure 'cliente' field exists
		if (!isset($data->cliente)) {
			$data->cliente = $name; // Use recipient's name if 'cliente' is not provided
		}

		$additional_variables = (array)$data;
		$additional_variables['name'] = $data->cliente; // Ensure 'name' in template refers to the original client

		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'pagos@vistaalbosque.com',
						'Name' => 'Vista al Bosque'
					],
					'ReplyTo' => [
						'Email' => $data->remitenteCorreo,
						'Name' => $data->remitenteNombre
					],
					'To' => [
						[
							'Email' => $correo,
						]
					],
					'TemplateID' => 4527521,
					'TemplateLanguage' => true,
					'Subject' => 'Detalles de la reservación en Golfhub',
					'Variables' => $additional_variables
				]
			]
		];

		// Send email
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

		// Handle email sending response
		$envio_response = $email_result->getData()['Messages'][0];
		if ($envio_response['Status'] === 'success') {
			$response['message'] = 'Se ha enviado el mensaje';
		} else {
			$response['response'] = 'warning';
			$response['message'] = 'No se ha enviado el mensaje';
		}

		$response['data'] = ['email_info' => $envio_response];
	} catch (Exception $e) {
		$response = [
			"response" => "error",
			"message" => $e->getMessage()
		];
		http_response_code(400);
	}

	// Send JSON response
	header('Content-Type: application/json');
	echo json_encode($response);
}, $entidad . "share_reservation_email");

// ================ GET RESERVACIONES PAGADAS ================= 
$router->map('GET', "$entidad/reservacionesPagadas/", function () {
	global $database, $INSTANCIA;

	// Lectura de parámetros de filtrado
	$fecha = $_REQUEST["fecha"];
	$zona = $_REQUEST["zona"];

	if (empty($fecha) || empty($zona)) {
		$response["response"] = "error";
		$response["data"] = "Los parámetros 'fecha' y 'zona' son requeridos.";
		print_r(json_encode($response));
		return;
	}

	$where = [
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA,
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA" => $fecha,
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA" => $zona,
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS" => ["pagada", "reservada"],
		"ORDER" => ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_ENTRADA" => "ASC"]
	];

	$lista_reservaciones_p = $database->select(
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES",
		[
			"[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID"]
		],
		[
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_ENTRADA",
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_SALIDA",
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA",
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA",
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS",
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES.BAHIAS"
		],
		$where
	);

	// Decodificar JSON de 'BAHIAS' si está presente
	foreach ($lista_reservaciones_p as &$reservacion) {
		if (!empty($reservacion["BAHIAS"])) {
			$reservacion["BAHIAS"] = json_decode($reservacion["BAHIAS"], true);
		}
	}

	$error_info = $database->error();
	if ($error_info[2]) {
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
	}

	if (!$mensaje_error) {
		$response["response"] = "ok";
		$response["data"] = $lista_reservaciones_p;
	} else {
		$response["response"] = "error";
		$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
	}

	print_r(json_encode($response));
}, $entidad . "get_reservaciones_pagadas");

// ================ GET RESERVACIONES CREADAS =======================
$router->map('GET', "$entidad/reservaciones_creadas/", function() {
	global $INSTANCIA, $database;
	$fecha = $_REQUEST["fecha"];
	$zona = $_REQUEST["zona"];
	$response = array();
	$lista_reservaciones = "";

	$mensaje_error = "";
	$codigo_error = "";
	$tipo_error = "";

	$respuesta = $database->action(function($database) use ($INSTANCIA, &$fecha, &$zona, &$lista_reservaciones, &$mensaje_error, &$codigo_error, &$tipo_error) {
		if (empty($fecha) || empty($zona)) 
		{
			$codigo_error = "BDS-000100";
            $mensaje_error = "Los parámetros 'fecha' y 'zona' son requeridos.";
            $tipo_error = "EMPTY FIELDS";
			return false;
		}

		$lista_reservaciones = $database->select("TBL_CUSTOM_GOLFHUB_RESERVACIONES",
												[
													"ID_CLIENTE",
													"HORA_ENTRADA",
													"HORA_SALIDA",
													"FECHA",
													"ZONA",
													"STATUS",
													"BAHIAS",
													"FECHA_CREACION"
												],
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"FECHA" => $fecha,
													"ZONA" => $zona,
													"STATUS" => "creada",
													"ORDER" => ["FECHA_CREACION" => "ASC"]
												]
		);

		if(empty($lista_reservaciones)) {
			$codigo_error = "BDS-000101";
            $mensaje_error = "No se cuentan con reservaciones en proceso de selección o pago.";
            $tipo_error = "NO REGISTERS";
			return false;
		}

		foreach ($lista_reservaciones as &$reservacion) {
			if (!empty($reservacion["BAHIAS"])) {
				$reservacion["BAHIAS"] = json_decode($reservacion["BAHIAS"], true);
			}
		}

		return true;
	}, true);

	if ($respuesta) 
	{
        $response = [
            "response" => "success",
            "message" => "Se cuentan con las siguientes reservaciones en proceso de selección o pago",
            "data" => $lista_reservaciones
        ];
    } else 
	{
        $response = [
            "response" => "error",
            "message" => "No se pudo generar la solicitud correctamente: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>",
        ];
    }

	print_r(json_encode($response));
}, $entidad."get_reservaciones_creadas");

// ================ GET BAHIAS DISPONIBLES POR PISO ================= 

$router->map('GET', "$entidad/bahias_by_piso/[i:piso]", function ($piso) {
	global $INSTANCIA;
	$get_bahias = new GetDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS");
	$get_bahias->columns = ["ID", "NOMBRE", "PUBLICA"];
	$get_bahias->where = [
		"ID_INSTANCIA" => $INSTANCIA,
		"ID_PISO" => $piso
	];
	$response = $get_bahias->execute();
	print_r(json_encode($response));
}, $entidad . "_get_bahias_by_piso");

// ================ INSERTAR REGISTRO TyC DE UNA RESERVA ================= 

$router->map('POST', "$entidad/reserva/TyC/", function () {
	global $database, $INSTANCIA;

	$response = ["response" => "success", "message" => "Los datos se han insertado correctamente"];
	$json = file_get_contents("php://input");
	$data = json_decode($json);

	// Variables
	$ID_CLIENTE = $data->id_cliente;
	$ID_RESERVA = $data->id_reserva;
	$FECHA_ACEPTACION = date("Y-m-d H:i:s");
	$ORIGEN = $data->origen;

	$database->insert('TBL_CUSTOM_GOLFHUB_TERMINOS_ACEPTADOS', [
		'ID_INSTANCIA' => $INSTANCIA,
		'ID_CLIENTE' => $ID_CLIENTE,
		'ID_RESERVA' => $ID_RESERVA,
		'FECHA_ACEPTACION' => $FECHA_ACEPTACION,
		'ORIGEN' => $ORIGEN,
		'ARCHIVADO' => 0
	]);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => "Error al insertar datos. ID_CLIENTE: $ID_CLIENTE, ID_RESERVA: $ID_RESERVA"  . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$response["message"] = "Datos insertados correctamente.";
	print_r(json_encode($response));
}, $entidad . "_post_reserva_TyC");

//================ CONFIRMAR USUARIO CON CONTRASEÑA =================
$router->map("GET", "$entidad/usuario/contrasenia/", function () {
	global $database, $INSTANCIA;

	// Lectura de parámetros de filtrado
	$id_user = $_REQUEST["id"];

	if (empty($id_user)) {
		$response["response"] = "error";
		$response["data"] = "El id del cliente es requerido";
		print_r(json_encode($response));
		return;
	}

	$response = $database->count("TBL_CUSTOM_GOLFHUB_USUARIOS", [
		"ID" => $id_user,
		"PASSWORD[!]" => null,
		"PASSWORD[!]" => ""
	]);


	$error_info = $database->error();
	if ($error_info[2]) {
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
	}

	if (!$mensaje_error) {
		$response["response"] = "ok";
		$response["data"] = $response;
	} else {
		$response["response"] = "error";
		$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
	}

	print_r(json_encode($response));
}, $entidad . "_get_usuario_contrasenia");

//================ GUARDAR CONTRASEÑA DEL USUARIO =================
$router->map("PUT", "$entidad/usuario/contrasenia/", function () {
	global $database, $INSTANCIA;

	// Lectura de parámetros de filtrado
	$id_user = $_REQUEST["id"];

	$json = file_get_contents("php://input");
	$data = json_decode($json);

	$password = password_hash($data->PASSWORD, PASSWORD_DEFAULT);

	if (empty($id_user)) {
		$response["response"] = "error";
		$response["data"] = "El id del cliente es requerido";
		print_r(json_encode($response));
		return;
	}

	// Actualizar el status en la tabla de pagos
	$database->update(
		"TBL_CUSTOM_GOLFHUB_USUARIOS",
		[
			"PASSWORD" => $password,
		],
		[
			"ID" => $id_user
		]
	);

	$error_info = $database->error();
	if ($error_info[2]) {
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
	}

	if (!$mensaje_error) {
		$response["response"] = "ok";
		$response["data"] = $data->PASSWORD;
	} else {
		$response["response"] = "error";
		$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
	}

	print_r(json_encode($response));
}, $entidad . "_put_usuario_contrasenia");

//================ VALIDAR CREDENCIALES =================
$router->map("GET", "$entidad/login/", function () {
	global $database, $INSTANCIA;

	// Lectura de parámetros de filtrado
	$email = $_REQUEST["email"];
	$pass = $_REQUEST["pass"];

	$valido = false;

	if (empty($email) && empty($pass)) {
		$response["response"] = "error";
		$response["data"] = "Las credenciales son requeridas";
		print_r(json_encode($response));
		return;
	}

	$credenciales = $database->get(
		"TBL_CUSTOM_GOLFHUB_USUARIOS",
		[
			"ID",
			"EMAIL",
			"NOMBRE",
			"PASSWORD",
		],
		[
			"EMAIL" => $email
		]
	);


	if ($email == $credenciales["EMAIL"]) {
		$valido = password_verify((string)$pass, $credenciales["PASSWORD"]);
	}

	$error_info = $database->error();
	if ($error_info[2]) {
		$codigo_error = $error_info[1];
		$mensaje_error = $error_info[2];
	}

	if (!$mensaje_error) {

		if ($credenciales["NOMBRE"]) {
			if ($credenciales["PASSWORD"]) {
				$response["response"] = "success";
				$response["authorization"] = $valido;
				$response["data"] = array(
					"email" => $email,
					"nombre" => explode(" ", $credenciales["NOMBRE"])[0],
					"id" => $credenciales["ID"]
				);
			} else {
				$response["response"] = "not password";
				$response["data"] = array(
					"id" => $credenciales["ID"]
				);
			}
		} else {
			$response["response"] = "not account";
		}
	} else {
		$response["response"] = "error";
		$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
	}

	print_r(json_encode($response));
}, $entidad . "_post_loggin");
// =============== EMAIL RECUPERA CONTRASEÑA(MailJet) USUARIOS GOLFHUB ==================

$router->map('GET', "$entidad/recuperarpass/", function () {
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
	$data_personalizable = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", ["KEY", "VALUE"], ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "MailjetPersonalizado"]);
	$e = $_REQUEST["email"];
	$link = $_REQUEST["link"];
	$einstancia = $_REQUEST["einstancia"];
	$template = (int)$_REQUEST["template"];
	$titulo_instancia = $_REQUEST["titulo"];
	$tipo = $_REQUEST["tipo"];
	$id_user = $_REQUEST["id"];
	$pago = $_REQUEST["pago"];


	if ($data_personalizable != false) {
		$data_template['info'] = json_decode($data_personalizable['VALUE'], true);
		$asunto = $data_template['info']['asunto'];
	} else {
		if ($tipo == "recupera") {
			$asunto = '' . $titulo_instancia . " - Recupera contraseña";
		} else {
			$asunto = '' . $titulo_instancia . " - Asignacion contraseña";
		}
	}

	$email_token = md5($e . microtime());
	$r_update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", ["TOKEN" => $email_token], ["EMAIL" => $e, "ID_INSTANCIA" => $INSTANCIA]);
	$nombre = $database->select("TBL_WEBSITE_USUARIOS_PUBLICOS", "NOMBRE", ["EMAIL" => $e]);

	if (!$r_update->rowCount()) {
		$response["response"]	=	"error";
		$response["message"]	=	"Usuario no encontrado";
		print_r(json_encode($response));
		die();
	}
	if ($tipo == "recupera") {
		$email_token = $email_token;
	} else {
		$email_token = $email_token . "&tipo=asigna";
	}
	$additional_variables = [
		"name" => $nombre[0],
		"link" => '' . $link . '&id=' . $id_user . "&email=" . $e
	];

	$body = [
		'Messages' => [
			[
				'From' => [
					'Email' => 'contacto@vistaalbosque.com',
					'Name' => 'Vista al Bosque'
				],
				'To' => [
					[
						'Email' => $e,
						'Name' => 'Usuario'
					]
				],
				'TemplateID' => $template,
				'TemplateLanguage' => true,
				'Subject' => $asunto,
				'Variables' => $additional_variables

			]
		]
	];

	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
	//print_r(json_encode($email_result->getData()));

	$response["response"] = "success";
	$response["message"] = "Correo enviado";
	print_r(json_encode($response));
}, $entidad . "_recuperapass");
// =============== Editar info de usuario =============
$update_info_usr = new UpdateDBOperation("TBL_CUSTOM_GOLFHUB_USUARIOS", ["FECHA_NACIMIENTO", "EMAIL", "WHATSAPP", "SEXO", "CIUDAD", "PAIS"], "ID");
$router->map('PUT', "$entidad/actualizar/usuario/", function () {
	global $INSTANCIA, $update_info_usr;
	$json = file_get_contents("php://input");
	$data = json_decode($json, true);
	$email = $data['EMAIL'];
	$fecha = $data['FECHA_NACIMIENTO'];
	$hoy = new DateTime();
	$tel = $data['WHATSAPP'];
	// $sexo = $data['SEXO'];
	// print_r($data);

	$validacion = true;
	// <--Valida que llegen todos los atributos...
	// $attributos = ["FECHA_NACIMIENTO", "EMAIL", "WHATSAPP", "SEXO", "CIUDAD", "PAIS", "ID"];
	$attributos = ["FECHA_NACIMIENTO", "EMAIL", "WHATSAPP", "ID"];
	$attributosData = [];
	foreach ($data as $key => $value) {
		array_push($attributosData, $key);
	}
	$attrVal = array_diff($attributos, $attributosData);
	if (!empty($attrVal)) {
		$response = ['response' => 'error', 'message' => 'Faltan atributos'];
		$validacion = false;
	}
	// ...Valida que llegen todos los atributos-->
	// <--Valida el correo..
	$emailRegex = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
	if (!preg_match($emailRegex, $email)) {
		$response = ['response' => 'error', 'message' => 'Correo inválido'];
		$validacion = false;
	}
	// ...Valida el correo-->
	// <--Valida la fecha de nacimiento...
	$fechaRegex = '/^(19|20)\d{2}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/';
	if (!preg_match($fechaRegex, $fecha)) {
		$response = ['response' => 'error', 'message' => 'Formato de fecha inválido'];
		$validacion = false;
	} else if (new DateTime($fecha) >= $hoy) {
		$response = ['response' => 'error', 'message' => 'Fecha invalida'];
		$validacion = false;
	}
	// ...Valida fecha de nacimiento-->
	// <--Valida el numero celular...
	$telRegex = '/^\d+$/';
	if (!preg_match($telRegex, $tel)) {
		$response = ['response' => 'error', 'message' => 'Número inválido'];
		$validacion = false;
	}
	// ...Valida el numero celular-->
	//<--Valida el sexo...
	// if (!in_array($sexo, ['M', 'F', 'N'])) {
	// 	$response = ['response' => 'error', 'message' => 'Sexo inválido'];
	// 	$validacion = false;
	// }
	//...Valida el sexo-->

	// <--Valida que los atributos NO esten basios...
	foreach ($data as $key => $value) {

		if ($key != 'SEXO' && $key != 'CIUDAD' && $key != 'PAIS') {
			if ((trim($value) === '' || !$value)) {
				$response = ['response' => 'error', 'message' => 'Algunos datos estan vacios'];
				$validacion = false;
			}
		}
	}
	// ...Valida que los atributos NO esten basios-->

	if ($validacion) {
		$response = $update_info_usr->execute();
		$response = ['response' => 'success', 'message' => 'Se han actualizado los datos del usuario'];
	}
	print_r(json_encode($response));
}, $entidad . "_put_actualizar_usuario");

// =============== CAMBIAR CONTRASEÑA =============
$change_password = new UpdateDBOperation("TBL_CUSTOM_GOLFHUB_USUARIOS", ['PASSWORD'], 'ID');
$router->map('PUT', "$entidad/changepassword/", function () {
	global $INSTANCIA, $change_password, $database;
	$json = file_get_contents("php://input");
	$data = json_decode($json, true);
	$idUsr = $data['ID'];
	$passwordUsr = $data['PASSWORD_USR'];
	$newPassword = $data['NEW_PASSWORD'];

	// <-- GET de la password del Usuario...
	$get_password = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_USUARIOS");
	$get_password->columns = ['PASSWORD'];
	$get_password->where = ['ID' => $idUsr, "ID_INSTANCIA" => $INSTANCIA];

	$resPassword = $get_password->execute();
	$passwordDB = json_decode(json_encode($resPassword['data']['PASSWORD']));
	//...GET de la password del Usuario -->

	if (password_verify($passwordUsr, $passwordDB)) {
		// print_r('Contraseña válida -> ');
		$NEW_PASSWORD_DB = password_hash($newPassword, PASSWORD_DEFAULT);
		// print_r($NEW_PASSWORD_DB);

		$userExists = $database->has(
			"TBL_CUSTOM_GOLFHUB_USUARIOS",
			["ID_INSTANCIA" => $INSTANCIA, "ID" => $idUsr]
		);
		if ($userExists) {
			$database->update(
				"TBL_CUSTOM_GOLFHUB_USUARIOS",
				["PASSWORD" => $NEW_PASSWORD_DB],
				["ID_INSTANCIA" => $INSTANCIA, "ID" => $idUsr]
			);
			$response = ['response' => 'success', 'message' => 'Contraseñas actualizada con éxito'];
		} else {
			// print_r('No existe el usr');
			$response = ['response' => 'error', 'message' => 'El usuarios no existe'];
		}
	} else {
		// print_r('Contraseña inválida');
		$response = ['response' => 'error', 'message' => 'Contraseña inválida'];
	}

	print_r(json_encode($response));
}, $entidad . "put_changepassword");

// =============== GET SERVICIOS ADICIONALES =============
	$router->map("GET", "$entidad/obtenerServiciosEsp/", function () {
		global $database, $INSTANCIA;
		$where = [
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS.ID_INSTANCIA" => $INSTANCIA,
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS.ARCHIVADO" => 0,
			"ORDER" => ["TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS.ID_BAHIA" => "ASC"]
		];
		$lista_serv_esp = $database->select(
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS",
			[
				"[><]TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES" => ["ID_SERVICIO_ADICIONAL" => "ID"]
			],
			[
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS.ID_BAHIA",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS.ID_SERVICIO_ADICIONAL",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.NOMBRE",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.DESCRIPCION",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.PRECIO_ADICIONAL",
			],
			$where
		);
		$error_info = $database->error();
		if ($error_info[2]) {
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
		}
		if (!$mensaje_error) {
			$response["response"] = "ok";
			$response["data"] = $lista_serv_esp;
		} else {
			$response["response"] = "error";
			$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
		}
		print_r(json_encode($response));
	}, $entidad . "get_all_servicios_adicionales");

// =============== GET VALIDACIÓN ENVÍO ÚNICO Y VIGENTE DEL CORREO DE RESERVACIÓN =============
$router->map('GET', "$entidad/reservacion/by_id/correo_enviado/", function () {
    global $database;

    $response = array();
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if (!$id) {
        $response["response"] = "error";
        $response["message"] = "ID no proporcionado";
        print_r(json_encode($response));
        return;
    }

    // Obtener la reservación
    $reservacion = $database->get("TBL_CUSTOM_GOLFHUB_RESERVACIONES", [
        "ID",
        "CORREO_ENVIADO",
        "FECHA",
        "HORA_ENTRADA"
    ], [
        "ID" => $id
    ]);

    if (!$reservacion) {
        $response["response"] = "error";
        $response["message"] = "Reservación no encontrada";
        print_r(json_encode($response));
        return;
    }

    // Comprobar si el correo ya fue enviado
    if ($reservacion["CORREO_ENVIADO"] != 0) {
        $response["response"] = "ok";
        $response["puedeEnviar"] = false;
        print_r(json_encode($response));
        return;
    }

    // Comprobar si la fecha y hora de entrada son vigentes
    $fechaHoraReserva = strtotime($reservacion["FECHA"] . " " . $reservacion["HORA_ENTRADA"]);
    $ahora = time();

    $response["response"] = "ok";
    $response["puedeEnviar"] = $fechaHoraReserva > $ahora;
    print_r(json_encode($response));

}, $entidad . "get_by_id_correo_enviado");

// =============== PUT CORREO ENVIADO =============
$router->map('PUT', "$entidad/reservacion/correo_enviado/", function () {
    global $INSTANCIA, $database;
    $json = file_get_contents("php://input");
    $reservacion = json_decode($json);
    $response = array("response" => "success", "message" => "Reservacion actualizada");

    // Actualizar el campo CORREO_ENVIADO en la tabla de reservaciones
    $database->update(
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES",
        [
            "CORREO_ENVIADO" => 1,
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $reservacion->ID
        ]
    );

    $response = ["response" => "success", "message" => "Se ha actualizado el campo CORREO_ENVIADO"];
    print_r(json_encode($response));
}, $entidad . "_update_correo_enviado_reservacion");

// =============== PUT RESERVACIONES NO PROCESADAS =============
$router->map('PUT', "$entidad/reservacion/noProcesada/", function () {
    global $INSTANCIA, $database;
    $json = file_get_contents("php://input");
    $data = json_decode($json);
    $response = array("response" => "success", "message" => "Status actualizado");

    // Validar datos
    if (!isset($data->ID) || !isset($data->STATUS)) {
        $response = ["response" => "error", "message" => "Faltan parámetros"];
        print_r(json_encode($response));
        return;
    }

    // Actualizar el campo STATUS en la tabla de reservaciones
    $database->update(
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES",
        [
            "STATUS" => $data->STATUS,
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $data->ID,
			"STATUS" => "creada"
        ]
    );

    $response = ["response" => "success", "message" => "Se ha actualizado el STATUS de la reservación"];
    print_r(json_encode($response));
}, $entidad . "_update_golfhub_status_reservacion");

// =============== PUT RESERVACIONES NO PROCESADAS PARA CRONJOB =============
	$router->map('PUT', "$entidad/reservaciones/expiradas/", function () {
		global $database, $INSTANCIA;

		$response = [
			"response" => "success",
			"actualizadas" => 0,
			"detalles" => []
		];

		// Obtiene todas las reservaciones con status "creada"
		$reservas = $database->select(
			"TBL_CUSTOM_GOLFHUB_RESERVACIONES",
			["ID", "FECHA_CREACION"],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"STATUS" => "creada"
			]
		);

		$ahora = new DateTime("now", new DateTimeZone("America/Mexico_City"));

		foreach ($reservas as $reserva) {
			$fechaCreacion = DateTime::createFromFormat('Y-m-d H:i:s', $reserva["FECHA_CREACION"], new DateTimeZone("America/Mexico_City"));
			if (!$fechaCreacion) continue;

			$diff = $ahora->getTimestamp() - $fechaCreacion->getTimestamp();

			if ($diff >= 180) {
				$database->update(
					"TBL_CUSTOM_GOLFHUB_RESERVACIONES",
					["STATUS" => "no procesada"],
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID" => $reserva["ID"],
						"STATUS" => "creada"
					]
				);
				$response["actualizadas"]++;
				$response["detalles"][] = [
					"ID" => $reserva["ID"],
					"FECHA_CREACION" => $reserva["FECHA_CREACION"],
					"nuevo_status" => "no procesada"
				];
			}
		}

		print_r(json_encode($response));
	}, $entidad . "_put_reservaciones_expiradas");