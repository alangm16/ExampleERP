<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/golfhub";

// ================ GET ALL BAHIAS  PUBLICAS ======================
$get_gestor_bahias = new GetDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS");
$get_gestor_bahias->columns = ["ID", "IMAGEN", "NOMBRE", "NOTAS", "ID_PISO", "PRECIO", "TIPO", "PISO"];
$get_gestor_bahias->where = ["ID_INSTANCIA" => $INSTANCIA,"PUBLICA" => 1];
$router->map( 'GET', "$entidad/bahias/", function(){
	global $get_gestor_bahias;
	$response = $get_gestor_bahias->execute();
	print_r(json_encode($response));
}, $entidad."get_gestor_bahias");

// ================ GET ALL BAHIAS ======================
$get_gestor_bahias_all = new GetDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS");
$get_gestor_bahias_all->columns = ["ID", "IMAGEN", "NOMBRE", "NOTAS", "ID_PISO", "PRECIO", "TIPO", "PISO"];
$get_gestor_bahias_all->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/bahias_all/", function(){
	global $get_gestor_bahias_all;
	$response = $get_gestor_bahias_all->execute();
	print_r(json_encode($response));
}, $entidad."get_gestor_bahias_all");

// ================ GET SINGLE BAHIAS  ================= 
$get_gestor_bahia = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS");
$get_gestor_bahia->columns = ["ID", "IMAGEN", "NOMBRE", "NOTAS", "ID_PISO", "PRECIO", "PUBLICA"];
$get_gestor_bahia->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/bahia/", function(){
	global $get_gestor_bahia;
	$response = $get_gestor_bahia->execute();
	print_r(json_encode($response));
}, $entidad."_get_gestor_bahia");

// ================ INSERT BAHIAS  ================= 
$insert_gestor_bahia = new InsertDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS", ["IMAGEN", "NOMBRE", "NOTAS","PRECIO", "ID_PISO" ]);
$insert_gestor_bahia->add_external_value("ID_INSTANCIA", $INSTANCIA);
$router->map( 'POST', "$entidad/bahia/", function(){
	global $insert_gestor_bahia, $database, $INSTANCIA;
	$response = $insert_gestor_bahia->execute();
	print_r(json_encode($response));
}, $entidad."_insert_gestor_bahia");

// ================ UPDATE BAHIAS  ================= 
	$update_gestor_bahia = new UpdateDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS",  ["IMAGEN", "NOMBRE", "NOTAS","PRECIO","ID_PISO"  ], "ID");
	$router->map( 'PUT', "$entidad/bahia/", function(){
		global $update_gestor_bahia, $database;
		$response = $update_gestor_bahia->execute();
		print_r(json_encode($response));
	}, $entidad."_update_gestor_bahia");

// ================ GET BAHIAS (CON HORA) DISPONIBLES A RESERVAR EN UNA FECHA ================= 
	$router->map( 'GET', "$entidad/bahias/disponibles/", function(){
		global $INSTANCIA,$database;
		$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
		$day = $_REQUEST["day"];
		// Se obtienen datos de disponibilidad de bahias
		$get_disponibilidad = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_DISPONIBILIDAD");
		$get_disponibilidad->columns = ["HORA_INICIAL","HORA_FINAL","HORAS"=>Medoo\Medoo::raw('HOUR(TIMEDIFF(HORA_FINAL, HORA_INICIAL))')];
		$get_disponibilidad->where = ["ID_INSTANCIA" => $INSTANCIA];
		$disponibilidad = $get_disponibilidad->execute();
		
		$disp_horas = $disponibilidad["data"]["HORAS"];
		$disp_hora_i = date("H:i:s", strtotime($disponibilidad["data"]["HORA_INICIAL"]));
		$disp_hora_f = date('H:i:s', strtotime($disponibilidad["data"]["HORA_FINAL"]));

		$cada = 15; //minutos
		$tiempo = 90; //minutos
		$no_iteraciones = $disp_horas * 4;

		// se calculan las horas a reservar dentro del horario establecido, cada 15
		$horas_por_dia = [];

		for ($i=0; $i < $no_iteraciones ; $i++) { 
			$hora = $disp_hora_i;
			$hora_disp = strtotime ( '+'.$cada*$i.' minute' , strtotime ( $hora )) ;
			$horadisp = date ( 'H:i:s' , $hora_disp );
			$suma_tiempo_fijo = date('H:i:s', strtotime ( '+'.$tiempo.' minute' , strtotime ( $horadisp )) );

			if($suma_tiempo_fijo <= $disp_hora_f) {
				array_push($horas_por_dia, $horadisp);
			}
		}
		// Se obtienen todas las bahias
		$get_gestor_bahias = new GetDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS");
		$get_gestor_bahias->columns = ["ID", "IMAGEN", "NOMBRE"];
		$get_gestor_bahias->where = ["ID_INSTANCIA" => $INSTANCIA];
		$bahias = $get_gestor_bahias->execute()["data"];

		foreach ($bahias as $key => $bahia) {

			$get_reservaciones = new GetDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
			$get_reservaciones->columns = ["ID","HORA_ENTRADA"];
			$get_reservaciones->where=["ID_INSTANCIA" => $INSTANCIA, "ID_BAHIA" => $bahia["ID"], "DIA" => $day, "ORDER" => "HORA_ENTRADA"];
			$reservaciones = $get_reservaciones->execute();
			//print_r(json_encode($reservaciones));

			$reservaciones_por_dia = $horas_por_dia;
			$horas_disponibles = [];

			//print_r(json_encode($reservaciones_por_dia));
			// se valida si ya existen horarios reservados, si los hay se eliminan
			if($reservaciones["response"] == "success") {
				foreach ($reservaciones["data"] as $key => $reservacion) {
					$hora_entrada = $reservacion["HORA_ENTRADA"];
					if(in_array($hora_entrada, $reservaciones_por_dia)){
						$index = array_search($hora_entrada, $reservaciones_por_dia);
						array_splice($reservaciones_por_dia, $index, 6);
					}
				}
			}
			$horas_disponibles = $reservaciones_por_dia;
			//print_r(json_encode($reservaciones_por_dia));
			// se valida el cruce de horarios y obtiene los horarios en que aún se puede reservar
			if($reservaciones["response"] == "success") {
				for ($i=0; $i < count($reservaciones_por_dia) ; $i++) { 
					$validate_hora = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
					$validate_hora->columns = ["ID","RES"=>Medoo\Medoo::raw("TIME_TO_SEC(TIMEDIFF(HORA_ENTRADA,'".$reservaciones_por_dia[$i]."'))/60")];
					$validate_hora->where=["ID_INSTANCIA" => $INSTANCIA, "ID_BAHIA"=>$bahia["ID"], "HORA_ENTRADA[>=]" => $reservaciones_por_dia[$i], "DIA" => $day, "ORDER" => "HORA_ENTRADA"];
					$res = $validate_hora->execute();
					if($res["response"] == "success"){
						$diferencia = intval($res["data"]["RES"]);
						if($diferencia < $tiempo){
							$index = array_search($reservaciones_por_dia[$i], $horas_disponibles);
							array_splice($horas_disponibles, $index, 1);
						}
					}
				} 
			}
			//print_r(json_encode($horas_disponibles));
			
			for ($i=0; $i < count($horas_disponibles) ; $i++) { 
				$bahia["HORA_DISP"] = $horas_disponibles[$i];
				$bahia["DIA"] = $day;
				array_push($response["data"], $bahia );	
			}
			
		}
		print_r(json_encode($response));
	}, $entidad."get_bahias_disponibles");


// ================ INSERT CLIENTE  ================= 
	$insert_golfhub_cliente = new InsertDBOperation("TBL_CUSTOM_GOLFHUB_CLIENTES", ["NOMBRE", "APELLIDOS", "EMAIL", "TELEFONO" ]);
	$insert_golfhub_cliente->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_golfhub_cliente->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/cliente/", function(){
		global $insert_golfhub_cliente, $database;
		$response = $insert_golfhub_cliente->execute();
		if($response["response"] == "success") {
			$response["id"] = $database->id();
		}
		print_r(json_encode($response));
	}, $entidad."_insert_golfhub_cliente");

// ============== INSERT NUEVO CLIENTE ==============

	$router->map("POST","$entidad/clientes/", function() {
		global $database, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Datos guardados correctamente"];

		$json = file_get_contents("php://input"); 
		$cliente = json_decode($json);

		// Corroborar que no exista usuario ese email
		if($database->has("TBL_CUSTOM_GOLFHUB_USUARIOS",["EMAIL" => $cliente->email, "ID_INSTANCIA" => $INSTANCIA])){
			$response = ["response"=>"error", "message"=>"Este usuario ya está registrado", "id"=>0];
			print_r(json_encode($response));
			die();
		}

			if( is_null($cliente->name) || $cliente->name == ""
			|| is_null($cliente->email) || $cliente->email == ""
			|| is_null($cliente->whatsapp) || $cliente->whatsapp == ""
			|| is_null($cliente->fechaNacimiento) || $cliente->fechaNacimiento == ""
			|| is_null($cliente->pais) || $cliente->pais == "") {
				$response = ["response"=>"error", "message"=>"Por favor, completa todos los campos del formulario."];
				print_r(json_encode($response));
				die();
			}
		
		$database->insert("TBL_CUSTOM_GOLFHUB_USUARIOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $cliente->name,
				"EMAIL" => $cliente->email,
				"WHATSAPP" => $cliente->whatsapp,
				"FECHA_NACIMIENTO" => $cliente->fechaNacimiento,
				"PAIS" => $cliente->pais,
				"CODIGO_POSTAL" => "",
				"COMO_NOS_CONOCISTE" => "Directo en sucursal"
			]);
		$response["id"] = $database->id();
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>"Por favor, ponte en contacto con el dueño de la página. ".$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_insert_golfhub_clientes");

// ================ GET USUARIO BY EMAIL ================= 

	$get_golfhub_usuario_by_email = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_USUARIOS");
	$get_golfhub_usuario_by_email->columns = ["ID", "NOMBRE", "EMAIL", "WHATSAPP","FECHA_NACIMIENTO","SEXO"];
	$get_golfhub_usuario_by_email->where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $_REQUEST["email"]];
	$router->map( 'GET', "$entidad/usuario/", function() {
		global $get_golfhub_usuario_by_email, $INSTANCIA;
		$response = $get_golfhub_usuario_by_email->execute();
		print_r(json_encode($response));
	}, $entidad."_get_golfhub_usuario_by_email");


// ================  GET USUARIO BY HASH TARJETA =================
	$router->map('GET', "$entidad/hashtarjeta/", function() use ($database) {
		$hashusuario = $_REQUEST['hashusuario'];
		$hashbd = $database->has('TBL_CUSTOM_GOLFHUB_HASH_TARJETAS', ['HASH' => $hashusuario]);
		if ($hashbd) {
			$id_cliente_golfhub = $database->get('TBL_CUSTOM_GOLFHUB_HASH_TARJETAS', 'ID_CLIENTE_GOLFHUB', ['HASH' => $hashusuario]);
			$id_cliente = $database->has('TBL_CUSTOM_GOLFHUB_PREPAGOS', ['ID_CLIENTE' => $id_cliente_golfhub]);
			if ($id_cliente) {
				$email_cliente = $database->get('TBL_CUSTOM_GOLFHUB_PREPAGOS', 'EMAIL', ['ID_CLIENTE' => $id_cliente_golfhub]);
				$usuario_info = $database->get('TBL_CUSTOM_GOLFHUB_USUARIOS', ['ID', 'NOMBRE', 'WHATSAPP'], ['ID' => $id_cliente_golfhub]);
				if ($usuario_info) {
					echo json_encode(["mensaje" => "El ID_CLIENTE_GOLFHUB existe en la tabla TBL_CUSTOM_GOLFHUB_PREPAGOS", "email" => $email_cliente, "id" => $usuario_info['ID'], "nombre" => $usuario_info['NOMBRE'], "whatsapp" => $usuario_info['WHATSAPP']]);
				} else {
					echo json_encode(["mensaje" => "El ID_CLIENTE_GOLFHUB existe en la tabla TBL_CUSTOM_GOLFHUB_PREPAGOS pero no en la tabla TBL_CUSTOM_GOLFHUB_USUARIOS"]);
				}
			} else {
				echo json_encode(["mensaje" => "El ID_CLIENTE_GOLFHUB no existe en la tabla TBL_CUSTOM_GOLFHUB_PREPAGOS"]);
			}
		} else {
			echo json_encode(["mensaje" => "El código no existe en la tabla TBL_CUSTOM_GOLFHUB_HASH_TARJETAS"]);
		}
	},$entidad."hashtarjeta");

// ================  POST CONETAR TARJETAS =================
$router->map('POST', "$entidad/validarhash/", function() use ($database) {
    $requestData = json_decode(file_get_contents('php://input'), true);
    $hash = $requestData['hash'] ?? null;
    $idUsuario = $requestData['id_usuario'] ?? null;
    if (empty($hash) || !is_string($hash) || empty($idUsuario) || !is_numeric($idUsuario)) {
        echo json_encode(["mensaje" => "Verifica datos"]);
        return;
    }
    $registro = $database->get('TBL_CUSTOM_GOLFHUB_HASH_TARJETAS', ['ID', 'ID_CLIENTE_GOLFHUB'], ['HASH' => $hash]);
    if ($registro) {
        if (!empty($registro['ID_CLIENTE_GOLFHUB'])) {
            echo json_encode(["mensaje" => "QR NO disponible"]);
        } else {
            $database->update('TBL_CUSTOM_GOLFHUB_HASH_TARJETAS', ['ID_CLIENTE_GOLFHUB' => $idUsuario], ['HASH' => $hash]);
            echo json_encode(["mensaje" => "QR asignado correctamente"]);
        }
    } else {
        echo json_encode(["mensaje" => "QR no válido"]);
    }
},$entidad."validarhash");

// ================ GET TARJETAS BY USUSARIO =================
$router->map('GET', "$entidad/usuariotarjetas/", function() {
	global $database;
	$response = ["response" => "success"];
	$response['data'] = $database->select('TBL_CUSTOM_GOLFHUB_HASH_TARJETAS', ["ID", "ID_CLIENTE_GOLFHUB", "HASH"],
	["ID_CLIENTE_GOLFHUB" => $_REQUEST["id_usuario"]]);
	print_r(json_encode($response));
}, $entidad.'get_tarjetas_usuario_by_idUser');

// ================ POST DESVINCULAR TARJETA USUARIO =================
$router->map('POST', "$entidad/desvincular/", function() use ($database) {
    $idhash = $_REQUEST['id'];
    
    if (empty($idhash) || !is_numeric($idhash)) {
        echo json_encode(["mensaje" => "Verifica id"]);
        return;
    }
    $database->update('TBL_CUSTOM_GOLFHUB_HASH_TARJETAS', ['ID_CLIENTE_GOLFHUB' => NULL], ['ID' => $idhash]);
    if ($database->error()[0] == '00000') {
        echo json_encode(['mensaje' => 'Hash desvinculado correctamente']);
    } else {
        echo json_encode(['mensaje' => 'Error al actualizar id de cliente', 'error' => $database->error()]);
    }
},$entidad."desvincular");

// ================ INSERT RESERVACION  ================= 
	$router->map( 'POST', "$entidad/reservacion/", function(){
		global $INSTANCIA, $USUARIO, $database;
		
		$response = ["response"=>"success", "message"=>"Datos insertados"];
		
		$json = file_get_contents("php://input"); 
		$reservacion = json_decode($json);

		$HORA_SALIDA = date("H:i:s", strtotime('+90 minute' ,strtotime($reservacion->HORA_ENTRADA)));

		$get_disponibilidad = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_DISPONIBILIDAD");
		$get_disponibilidad->columns = ["HORA_INICIAL","HORA_FINAL"];
		$get_disponibilidad->where = ["ID_INSTANCIA" => $INSTANCIA];
		$disponibilidad = $get_disponibilidad->execute();
		
		$disp_hora_i = date("H:i:s", strtotime($disponibilidad["data"]["HORA_INICIAL"]));
		$disp_hora_f = date('H:i:s', strtotime($disponibilidad["data"]["HORA_FINAL"]));

		if($reservacion->HORA_ENTRADA < $disp_hora_i || $HORA_SALIDA > $disp_hora_f) {
			$response = ["response"=>"error", "message"=>"La hora de reservacion esta fuera del rango de disponibilidad"];
			print_r(json_encode($response));
			die();
		}

		$validate_hora = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
		$validate_hora->columns = ["ID","RES"=>Medoo\Medoo::raw("TIME_TO_SEC(TIMEDIFF(HORA_ENTRADA,'".$reservacion->HORA_ENTRADA."'))/60")];
		$validate_hora->where=["ID_INSTANCIA" => $INSTANCIA, "ID_BAHIA"=>$reservacion->ID_BAHIA, "HORA_ENTRADA[>=]" => $reservacion->HORA_ENTRADA, "DIA" => $reservacion->DIA, "ORDER" => "HORA_ENTRADA"];
		$res = $validate_hora->execute();
		
		if($res["response"] == "success") {
			if($res["RES"] < 90) {
				$response = ["response"=>"error", "message"=>"No se pudo reservar ya que hay un cruce de horarios"];
				print_r(json_encode($response));
				die();
			}
		}
		
			$database->insert("TBL_CUSTOM_GOLFHUB_RESERVACIONES",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_BAHIA" => $reservacion->ID_BAHIA,
				"ID_CLIENTE" => $reservacion->ID_CLIENTE,
				"ESTATUS" => "reservada",
				"JUGADORES" => $reservacion->JUGADORES,
				"DIA" => $reservacion->DIA,
				"HORA_ENTRADA" => $reservacion->HORA_ENTRADA,
				"HORA_SALIDA" => $HORA_SALIDA,
				"USUARIO_CREACION" => $USUARIO
			]); 
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}						
		
	print_r(json_encode($response));

	}, $entidad."_insert_golfhub_reservacion");

// ================ GET RESERVACIONES BY DATE ================= 
$get_reservaciones_by_date = new GetDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
// Ajuste de la consulta principal usando los IDs obtenidos en la subconsulta
$get_reservaciones_by_date->join = [
    "[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]
];
$get_reservaciones_by_date->columns = [
    "TBL_CUSTOM_GOLFHUB_USUARIOS.NOMBRE", 
    "TBL_CUSTOM_GOLFHUB_USUARIOS.EMAIL", 
    "TBL_CUSTOM_GOLFHUB_USUARIOS.WHATSAPP", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.TOTAL", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_ENTRADA", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_SALIDA", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.BAHIAS",
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS"
];
$get_reservaciones_by_date->where = [
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA, 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA" => $_REQUEST['fecha'], 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS" => ["pagada", "checkin", "reservada"]
];
$get_reservaciones_by_date->where["ORDER"] = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_ENTRADA" => "ASC"];

$router->map('GET', "$entidad/reservaciones/bydate/", function() {
    global $get_reservaciones_by_date, $database;
    $response = $get_reservaciones_by_date->execute();
    print_r(json_encode($response));
}, $entidad."get_reservaciones_by_date");

// ================ GET RESERVACIONES BY RANGE ================= 
$get_reservaciones_by_range = new GetDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");

// Ajuste de la consulta principal usando los IDs obtenidos en la subconsulta
$get_reservaciones_by_range->join = [
    "[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]
];

$get_reservaciones_by_range->columns = [
    "TBL_CUSTOM_GOLFHUB_USUARIOS.NOMBRE", 
    "TBL_CUSTOM_GOLFHUB_USUARIOS.EMAIL", 
    "TBL_CUSTOM_GOLFHUB_USUARIOS.WHATSAPP", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.TOTAL", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_ENTRADA", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_SALIDA", 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.BAHIAS",
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS"
];

// Filtro por rango de fechas
$fecha_inicio = $_REQUEST['fecha_inicio']; // Fecha inicial
$fecha_fin = $_REQUEST['fecha_fin']; // Fecha final

$get_reservaciones_by_range->where = [
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA, 
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA[<>]" => [$fecha_inicio, $fecha_fin], // Rango de fechas
    "TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS" => ["pagada", "checkin", "reservada"]
];

// Filtro por ZONA (solo si tiene un valor)
$zona_elegida = $_REQUEST['zona_elegida']; // Zona elegida
if (!empty($zona_elegida)) {
    $get_reservaciones_by_range->where["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA"] = $zona_elegida;
}

// Ordenar por HORA_ENTRADA
$get_reservaciones_by_range->where["ORDER"] = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_ENTRADA" => "ASC"];

$router->map('GET', "$entidad/reservaciones/byrange/", function() {
    global $get_reservaciones_by_range, $database;
    $response = $get_reservaciones_by_range->execute();
    print_r(json_encode($response));
}, $entidad."get_reservaciones_by_range");

// ================ GET RESERVACIONES BY DATE (CON CHECKINk)================= 
$get_reservaciones_by_date_checkin = new GetDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
$get_reservaciones_by_date_checkin->join = ["[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
$get_reservaciones_by_date_checkin->columns = ["NOMBRE", "EMAIL", "WHATSAPP", "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS","STATUS"];
$get_reservaciones_by_date_checkin->where = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA, "FECHA"=>$_REQUEST['fecha'], "STATUS" => "checkin"];
$router->map( 'GET', "$entidad/reservaciones/bydate/checkin/", function(){
	global $get_reservaciones_by_date_checkin, $database;
	$response = $get_reservaciones_by_date_checkin->execute();
	//$response["last"]= $database->last();
	print_r(json_encode($response));
}, $entidad."get_reservaciones_by_date_checkin");

// ================ GET Check-ins BY DATE ================= 
	$get_checkins_by_date = new GetDBOperation("TBL_CUSTOM_GOLFHUB_CHECKIN");
	$get_checkins_by_date->join = ["[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_checkins_by_date->columns = ["NOMBRE", "EMAIL", "TBL_CUSTOM_GOLFHUB_CHECKIN.ID", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS"];
	$get_checkins_by_date->where = ["TBL_CUSTOM_GOLFHUB_CHECKIN.ID_INSTANCIA" => $INSTANCIA, "FECHA"=>$_REQUEST['fecha']];
	$router->map( 'GET', "$entidad/checkins/bydate/", function(){
		global $get_checkins_by_date;
		$response = $get_checkins_by_date->execute();
		print_r(json_encode($response));
	}, $entidad."get_checkins_by_date");

// ================ GET SERVICIOS ADICIONALES POR BAHIA =================
    $router->map('GET', "$entidad/servicios-adicionales/[i:id_bahia]", function ($id_bahia) {
        global $database, $INSTANCIA;
        $servicios = $database->select(
            "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS",
            ["[>]TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES" => ["ID_SERVICIO_ADICIONAL" => "ID"]],
            [
                "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.ID",
                "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.NOMBRE",
                "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.DESCRIPCION",
                "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.PRECIO_ADICIONAL"
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS.ID_BAHIA" => $id_bahia,
                    "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS.ARCHIVADO" => 0
                ]
            ]
        );
        $response["data"] = $servicios;
        echo json_encode($response);
    }, $entidad . "_get_servicios_adicionales_por_bahia");

// ================ GET ALL PISOS =================
	$router->map('GET', "$entidad/pisos/", function() {
		global $INSTANCIA, $database;
		$response = ["response"=> "success"];

		$response['data'] = $database->select('TBL_CUSTOM_GOLFHUB_PISOS', ['ID', 'NOMBRE', 'COSTO_EXTRA' ], ['ID_INSTANCIA'=>$INSTANCIA]);
		$response['last']=$database->last();
		print_r(json_encode($response));

	},$entidad.'get_all_pisos');

// ================ GET SINGLE RESERVA CON DATOS DEL CLIENTE =================
	$get_reservacion = new GetDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
	$get_reservacion->join = ["[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_reservacion->columns = ["NOMBRE", "EMAIL", "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS", "WHATSAPP", "ID_CLIENTE"];
	$get_reservacion->where = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID"=>$_REQUEST['id']];
	$router->map( 'GET', "$entidad/reservacion/by_id/", function(){
		global $get_reservacion;
		$response = $get_reservacion->execute();
		print_r(json_encode($response));
	}, $entidad."get_reservacion");

// ================ GET SINGLE CHECKIN CON DATOS DEL CLIENTE =================
	$get_checkin = new GetDBOperation("TBL_CUSTOM_GOLFHUB_CHECKIN");
	$get_checkin->join = ["[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
	$get_checkin->columns = ["NOMBRE", "EMAIL", "TBL_CUSTOM_GOLFHUB_CHECKIN.ID", "TIPO_PAGO", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS", "WHATSAPP", "ID_CLIENTE", "TIPO_TARJETA", "BAUCHER", "MONTO", "CAMBIO","OTRO"];
	$get_checkin->where = ["TBL_CUSTOM_GOLFHUB_CHECKIN.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_GOLFHUB_CHECKIN.ID"=>$_REQUEST['id']];
	$router->map( 'GET', "$entidad/checkin/by_id/", function(){
		global $get_checkin;
		$response = $get_checkin->execute();
		print_r(json_encode($response));
	}, $entidad."get_checkin");


// ================ GET CLIENTE BY TERM =================
	$router->map('GET', "$entidad/cliente/by_term/", function() {
		global $INSTANCIA, $database;
		$response = ["response" => "success"];

		$response['data'] = $database->select('TBL_CUSTOM_GOLFHUB_USUARIOS', ['ID','NOMBRE', 'EMAIL', 'WHATSAPP'],
		['ID_INSTANCIA' => $INSTANCIA, 'ARCHIVADO' => 0,
		"OR" => [ 'EMAIL[~]' => $_REQUEST['term'], 'NOMBRE[~]' => $_REQUEST['term'],
		'WHATSAPP[~]' => $_REQUEST['term'], 'ID[~]' => $_REQUEST['term']],
		"LIMIT" => 5 
		]);
		print_r(json_encode($response));

	}, $entidad.'get_cliente_by_email');

// ================ UPDATE RESERVACION BAHIA =================
	$router->map( 'PUT', "$entidad/reservacion/bahias/", function(){
		global $INSTANCIA, $database;

		$response = ["response" => "success"];

		$json = file_get_contents("php://input"); 
		$reservacion = json_decode($json);
	
		$database->update("TBL_CUSTOM_GOLFHUB_RESERVACIONES",
			[
				"BAHIAS" => $reservacion->BAHIAS,	
				"STATUS" => "checkin"
			],
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$_REQUEST['id']
			]

			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		
		print_r(json_encode($response));

	}, $entidad."update_reservacion_bahia");

// ================ UPDATE CHECKIN BAHIA =================
	$router->map( 'PUT', "$entidad/checkin/bahias/", function(){
		global $INSTANCIA, $database;

		$response = ["response" => "success"];

		$json = file_get_contents("php://input"); 
		$reservacion = json_decode($json);
	
		$database->update("TBL_CUSTOM_GOLFHUB_CHECKIN",
			[
				"BAHIAS" => $reservacion->BAHIAS,	
			],
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$_REQUEST['id']
			]

			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		
		print_r(json_encode($response));

	}, $entidad."update_checkin_bahia");


// ================ POST CHECKIN =================
	$insert_gestor_bahia = new InsertDBOperation("TBL_CUSTOM_GOLFHUB_CHECKIN", ["ID_CLIENTE", "TIPO_PAGO", "TIPO_TARJETA", "BAUCHER","MONTO","CAMBIO", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS","OTRO", "CONCEPTO"]);
	$insert_gestor_bahia->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map('POST', "$entidad/checkin/", function () {
		global $insert_gestor_bahia, $database, $INSTANCIA;
		$json = file_get_contents("php://input");
		$reservacion = json_decode($json);
		$bahias = $reservacion->BAHIAS;

	// === Validacion cruce de horario ===
	//Validar hora de entrada no cruza
	$revisar_hora_entrada = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
	FROM `TBL_CUSTOM_GOLFHUB_RESERVACIONES`
	WHERE FECHA = '" . $reservacion->FECHA . "' AND HORA_ENTRADA BETWEEN '" . $reservacion->HORA_ENTRADA . "' AND '" . $reservacion->HORA_SALIDA . " 'AND STATUS = pagada'")->fetchAll();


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
	}

	//Validar hora de salida no cruza
	$revisar_hora_salida = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
	FROM `TBL_CUSTOM_GOLFHUB_RESERVACIONES`
	WHERE FECHA = '" . $reservacion->FECHA . "' AND HORA_SALIDA BETWEEN '" . $reservacion->HORA_ENTRADA . "' AND '" . $reservacion->HORA_SALIDA . "'AND STATUS = pagada'")->fetchAll();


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
	}
	// === Termina validacion cruce de horario ===

		$response = $insert_gestor_bahia->execute();		
		print_r(json_encode($response));		
	}, $entidad . "insert_new_checkin");

// ================ GET ALL PISOS ================= 

	$get_golfhub_pisos = new GetDBOperation("TBL_CUSTOM_GOLFHUB_PISOS");
	$get_golfhub_pisos->columns = ["ID", "NOMBRE", "COSTO_EXTRA", "PISO","ID_PISO"];
	$get_golfhub_pisos->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/pisos/", function() {
		global $get_golfhub_pisos, $INSTANCIA;
		$response = $get_golfhub_pisos->execute();
		print_r(json_encode($response));
	}, $entidad."_get_golfhub_pisos");

// ================ GET BAHIAS DISPONIBLES BY PISO  ================= 

	$get_golfhub_bahias_disponibles_by_piso = new GetDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS");
	$get_golfhub_bahias_disponibles_by_piso->columns = ["ID", "NOMBRE", "PRECIO","PISO", "ID_PISO"];
	$router->map( 'GET', "$entidad/bahias_disponibles_by_piso/", function() {
		global $get_golfhub_bahias_disponibles_by_piso, $database, $INSTANCIA;
		$where = ["ID_INSTANCIA" => $INSTANCIA, "ID_PISO" => $_REQUEST["piso"]];
		if(count($_REQUEST["bahias_reservadas"]) > 0) {
			$where_not_id = ["ID[!]" => $_REQUEST["bahias_reservadas"]];
			$where = array_merge($where, $where_not_id);
		}
		$get_golfhub_bahias_disponibles_by_piso->where = $where;
		$response = $get_golfhub_bahias_disponibles_by_piso->execute();
		if($response["response"] === "error") {
			print_r(json_encode($response));
			die();
		}
		$bahias = $response["data"];
		$bahias_disponibles = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
		$fecha = date("d/m/Y", strtotime($_REQUEST["fecha"]));
		foreach ($bahias as $key => $bahia) {
			$json_search = "JSON_CONTAINS(BAHIAS->'$[*].ID', JSON_ARRAY('".$bahia["ID"]."'))";
			$where_validate = "WHERE (`ID_INSTANCIA` = '".$INSTANCIA."' AND `FECHA` = '".$_REQUEST["fecha"]."' AND ".$json_search." AND (DATE_ADD(CAST(CONCAT(STR_TO_DATE('".$fecha."','%d/%m/%Y'),' ','".$_REQUEST["hora_entrada"]."') AS DATETIME),INTERVAL 1 MINUTE) <= CAST(CONCAT(FECHA,' ',HORA_SALIDA) AS DATETIME) AND DATE_SUB(CAST(CONCAT(STR_TO_DATE('".$fecha."','%d/%m/%Y'),' ','".$_REQUEST["hora_salida"]."') AS DATETIME),INTERVAL 1 MINUTE) >= CAST(CONCAT(FECHA,' ',HORA_ENTRADA) AS DATETIME)))";
			if(!$database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES",Medoo\Medoo::raw($where_validate)) && !$database->has("TBL_CUSTOM_GOLFHUB_CHECKIN",Medoo\Medoo::raw($where_validate))){				
				array_push($bahias_disponibles["data"], $bahia);
			}
			//echo ($database->last());
		}
		print_r(json_encode($bahias_disponibles));
	}, $entidad."_get_bahias_disponibles_by_piso");

// ================ PUT CHECKOUT =================
	$router->map( 'PUT', "$entidad/checkin/put_checkout/", function(){
		global $INSTANCIA, $database, $USUARIO;
		$response = ['response' => 'success', 'message' => 'Se ha finalizado el checkin'];

		$json = file_get_contents("php://input"); 
		$dataTermino = json_decode($json);

		// $finalizarCheckin = $database->update('TBL_CUSTOM_GOLFHUB_CHECKIN',
		// [
		// 	'HORA_SALIDA' => $dataTermino->HORA_SALIDA,
		// 	'STATUS' => 'finalizado',
		// ],
		// [
		// 	'ID_INSTANCIA' => $INSTANCIA,
		// 	'ID' => $dataTermino->ID_CHECKIN
		// ]
		// );

		$finalizarCheckinBahia = $database->insert('TBL_CUSTOM_GOLFHUB_CHECKOUT_CHECKIN',
		[
			'ID_INSTANCIA' => $INSTANCIA,
			'ID_CHECKIN' => $dataTermino->ID_CHECKIN,
			'ID_BAHIA' => $dataTermino->ID_BAHIA,
			'USUARIO_CREACION' => $USUARIO,
		]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

	}, $entidad."checkout_checkin");

// ================ PUT FINALIZAR RESERVACION =================
		$router->map( 'PUT', "$entidad/reservacion/put_finalizar/", function(){
			global $INSTANCIA, $database, $USUARIO;
			$response = ['response' => 'success', 'message' => 'Se ha finalizado la reservación'];
	
			$json = file_get_contents("php://input"); 
			$dataTermino = json_decode($json);
	
			// $finalizarCheckin = $database->update('TBL_CUSTOM_GOLFHUB_RESERVACIONES',
			// [
			// 	'HORA_SALIDA' => $dataTermino->HORA_SALIDA,
			// 	// 'STATUS' => 'finalizado',
			// ],
			// [
			// 	'ID_INSTANCIA' => $INSTANCIA,
			// 	'ID' => $dataTermino->ID_RESERVACION
			// ]
			//);
			$finalizarCheckinBahia = $database->insert('TBL_CUSTOM_GOLFHUB_CHECKOUT_RESERVACION',
			[
				'ID_INSTANCIA' => $INSTANCIA,
				'ID_RESERVACION' => $dataTermino->ID_RESERVACION,
				'ID_BAHIA' => $dataTermino->ID_BAHIA,
				'USUARIO_CREACION' => $USUARIO,
			]);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
	
			print_r(json_encode($response));
	
		}, $entidad."finalizar_reservacion");

// ================ ENVIAR CORREO CHECKOUT ========================
	$router->map( 'POST', "$entidad/checkout/envio_correo/", function(){
		global $INSTANCIA, $mailjet, $mailjet_resources;
		$response = ["response"=>"success", "message" => "Se ha enviado correctamente el email"];
		$json = file_get_contents("php://input"); 
		$dataCorreo = json_decode($json);
		$additional_variables = $dataCorreo;
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'pagos@vistaalbosque.com',
						'Name' => 'Vista al Bosque'
					],
					'To' => [
						[
							'Email' => $dataCorreo->mail,
							'Name' => $dataCorreo->name
						]
					],
					'TemplateID' => 4527517,
					'TemplateLanguage' => true,
					'Subject' => 'Detalles de tu checkout',
					'Variables' => $additional_variables
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

		$envio_response = $email_result->getData()['Messages'][0];
			if($envio_response['Status'] === 'success'){
				$response['message'] = 'Se ha enviado el mensaje';
			} else {
				$response['success'] = 'warning';
				$response['message'] = 'No se ha enviado el mensaje';
			}

			$response['data'] = ['email_info' =>$envio_response];
		//var_dump($email_result);
		print_r(json_encode($response));
		
	}, $entidad."envio_correo_checkout");

// ================ UPDATE CHECKIN  ================= 
	$router->map( 'PUT', "$entidad/checkin/", function(){
		global $INSTANCIA, $database;
		$response = ["response" => "success", "message" => "Se ha actualizado el checkin"];

		$json = file_get_contents("php://input"); 
		$dataCheckin = json_decode($json);

		$updateCheckin = $database->update('TBL_CUSTOM_GOLFHUB_CHECKIN',
		[ 'ID_CLIENTE' => $dataCheckin->ID_CLIENTE, 'TIPO_PAGO' => $dataCheckin->TIPO_PAGO,
		  'ZONA' => $dataCheckin->ZONA, 'TOTAL' => $dataCheckin->TOTAL,
		  'FECHA' => $dataCheckin->FECHA, 'HORA_ENTRADA' => $dataCheckin->HORA_ENTRADA,
		  'HORA_SALIDA' => $dataCheckin->HORA_SALIDA, 'BAHIAS' => $dataCheckin->BAHIAS
		],
		[
			'ID_INSTANCIA' =>$INSTANCIA,
			'ID' => $_REQUEST['id']
		]
		);
		print_r(json_encode($response));
	}, $entidad."_update_checkin");

// ================ UPDATE RESERVACION  ================= 
	$router->map( 'PUT', "$entidad/reservacion/", function(){
		global $INSTANCIA, $database;
		$response = ["response" => "success", "message" => "Se ha actualizado el checkin"];

		$json = file_get_contents("php://input"); 
		$dataCheckin = json_decode($json);

		$updateCheckin = $database->update('TBL_CUSTOM_GOLFHUB_RESERVACIONES',
		[ 'ID_CLIENTE' => $dataCheckin->ID_CLIENTE,
		'ZONA' => $dataCheckin->ZONA, 'TOTAL' => $dataCheckin->TOTAL,
		'FECHA' => $dataCheckin->FECHA, 'HORA_ENTRADA' => $dataCheckin->HORA_ENTRADA,
		'HORA_SALIDA' => $dataCheckin->HORA_SALIDA, 'BAHIAS' => $dataCheckin->BAHIAS,
		'STATUS' => "checkin"
		],
		[
			'ID_INSTANCIA' =>$INSTANCIA,
			'ID' => $_REQUEST['id']
		]
		);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_update_reservacion");

// ================ INSERT RESERVACION ================= 

	/*$insert_golfhub_reservacion = new InsertDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES", ["ID_CLIENTE","ZONA","TOTAL","FECHA","HORA_ENTRADA","HORA_SALIDA", "BAHIAS"]);
	$insert_golfhub_reservacion->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map('POST',"$entidad/reservacion/", function() {
		global $insert_golfhub_reservacion, $database, $INSTANCIA;
		$json = file_get_contents("php://input");
		$reservacion = json_decode($json);
		$bahias = $reservacion->BAHIAS;
		$fecha = date("d/m/Y", strtotime($reservacion->FECHA));
		foreach ($bahias as $key => $bahia) {
			$json_search = "JSON_CONTAINS(BAHIAS->'$[*].ID', JSON_ARRAY('".$bahia["ID"]."'))";
			$where_validate = "WHERE (`ID_INSTANCIA` = '".$INSTANCIA."' AND `FECHA` = '".$reservacion->FECHA."' AND ".$json_search." AND (DATE_ADD(CAST(CONCAT(STR_TO_DATE('".$fecha."','%d/%m/%Y'),' ','".$reservacion->HORA_ENTRADA."') AS DATETIME),INTERVAL 1 MINUTE) <= CAST(CONCAT(FECHA,' ',HORA_SALIDA) AS DATETIME) AND DATE_SUB(CAST(CONCAT(STR_TO_DATE('".$fecha."','%d/%m/%Y'),' ','".$reservacion->HORA_SALIDA."') AS DATETIME),INTERVAL 1 MINUTE) >= CAST(CONCAT(FECHA,' ',HORA_ENTRADA) AS DATETIME)))";
			if($database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES",Medoo\Medoo::raw($where_validate)) || $database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES",Medoo\Medoo::raw($where_validate))){				
				$response = ["response" => "error", "message" => "No se pudo reservar, bahias ocupadas"];
				print_r(json_encode($response));
				die();
			}
		}
		$response = $insert_golfhub_reservacion->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_golfhub_reservacion");*/


// ================ GET ALL RESEVACIONES AND UPDATE TO NO SHOWS ================= 
	$router->map( 'GET', "$entidad/reservas/", function(){
		global  $database,$INSTANCIA;
		$response = ["response" => "success", "message" => "Dato(s) Actualizado(s)"];
		$no_pagado=$database->select('TBL_CUSTOM_GOLFHUB_RESERVACIONES',//TABLE
		 ['ID', 'STATUS', 'ID_CLIENTE',"FECHA","TOTAL","ZONA"],//COLUMS
		  ['ID_INSTANCIA'=>$INSTANCIA,"STATUS" =>'pagada']);//WHERE
		//var_dump($database->last());
		foreach ($no_pagado as $key => $value) {
			$database->update("TBL_CUSTOM_GOLFHUB_RESERVACIONES",
			[
				"STATUS" => "no-show",	
			],
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$value["ID"]
			]
			);
		}
		print_r(json_encode($response));
	}, $entidad."get_reservas");

	$router->map( 'PUT', "$entidad/bahia/update_publica/", function(){
		global $INSTANCIA, $database;
		$response = ["response" => "success", "message" => "Se ha modificado la bahía"];

		$json = file_get_contents("php://input"); 
		$dataPublish = json_decode($json);

		$database->update('TBL_CUSTOM_GOLFHUB_BAHIAS',[
			'PUBLICA' => $dataPublish->PUBLICA
		],
		[
			'ID_INSTANCIA' => $INSTANCIA,
			'ID' => $_REQUEST['id'],
		]);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));

	}, $entidad."update_publish_bahia");


// ================ Send mail de reservación ================= 
	$router->map('POST', "$entidad/checkin/email/", function() {
		global $INSTANCIA, $mailjet, $mailjet_resources;

		$response = ["response"=>"success", "message" => "Se ha enviado correctamente el email"];
		$json = file_get_contents("php://input"); 
		$data = json_decode($json, true);

		$correo = $_REQUEST['correo'];
		$additional_variables = $data;

		$subject = isset($additional_variables['subject']) ? $additional_variables['subject'] : 'Detalles de tu checkin';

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
					'Subject' => $subject,
					'Variables' => $additional_variables
				]
			]
		];

		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

		// end envio de email
		$envio_response = $email_result->getData()['Messages'][0];
		if($envio_response['Status'] === 'success'){
			$response['message'] = 'Se ha enviado el mensaje';
		} else {
			$response['success'] = 'warning';
			$response['message'] = 'No se ha enviado el mensaje';
		}

		$response['data'] = ['email_info' =>$envio_response];
		print_r(json_encode($response));

	}, $entidad."send_mail_qr_checkin");


// ================ GET ALL NO SHOWS ================= 
	$get_reservaciones_show = new GetDBOperation("TBL_CUSTOM_GOLFHUB_USUARIOS");
	$get_reservaciones_show->columns = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID","TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_CLIENTE","TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS","TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA","TBL_CUSTOM_GOLFHUB_RESERVACIONES.TOTAL","TBL_CUSTOM_GOLFHUB_USUARIOS.NOMBRE","TBL_CUSTOM_GOLFHUB_USUARIOS.EMAIL","TBL_CUSTOM_GOLFHUB_USUARIOS.WHATSAPP","TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA"];
	$get_reservaciones_show->join = ["[><]TBL_CUSTOM_GOLFHUB_RESERVACIONES" => ["ID" => "ID_CLIENTE"]];
	$get_reservaciones_show->where = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA, "TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS" => "no-show","TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA[<>]" => [$_REQUEST['fecha_inicial'],$_REQUEST['fecha_final']]]; 
	$router->map( 'GET', "$entidad/show/", function(){
		global $get_reservaciones_show, $database;
		$response = $get_reservaciones_show->execute();
		//$response["last"]= $database->last();
		print_r(json_encode($response));
	}, $entidad."get_reservaciones_show");
	
// ================ GET ALL CONFIGURACIONES ================= 
	$router->map( 'GET', "$entidad/configuraciones/", function() {
		global $INSTANCIA;

		$get_golfhub_configuraciones = new GetDBOperation("TBL_CUSTOM_GOLFHUB_CONFIGURACIONES");
		$get_golfhub_configuraciones->columns = ["ID", "KEY", "ZONA", "TIEMPO","JUGADORES", "CATEGORIA", "PRECIO", "EXTRA"];
		$get_golfhub_configuraciones->where = ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
		$response = $get_golfhub_configuraciones->execute();
		print_r(json_encode($response));
	}, $entidad."_get_golfhub_configuraciones");

// ================ INSERT CONFIGURACIONES  ================= 
	$router->map( 'POST', "$entidad/configuraciones/", function(){
		global $database, $INSTANCIA;

		$insert_configuracion = new InsertDBOperation("TBL_CUSTOM_GOLFHUB_CONFIGURACIONES", ["KEY", "ZONA", "TIEMPO","JUGADORES", "CATEGORIA", "PRECIO", "EXTRA" ]);
		$insert_configuracion->add_external_value("ID_INSTANCIA", $INSTANCIA);
		$response = $insert_configuracion->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_golfhub_configuracion");

// ================ UPDATE CHECKIN BAHIA =================
	$router->map( 'PUT', "$entidad/configuraciones/", function(){
		global $INSTANCIA, $database;

		$response = ["response" => "success"];

		$json = file_get_contents("php://input"); 
		$CONFIGURACION = json_decode($json);

		$database->update("TBL_CUSTOM_GOLFHUB_CONFIGURACIONES",
			[
				"KEY" => $CONFIGURACION->KEY,
				"ZONA" => $CONFIGURACION->ZONA,
				"TIEMPO" => $CONFIGURACION->TIEMPO,
				"JUGADORES" => $CONFIGURACION->JUGADORES,
				"CATEGORIA" => $CONFIGURACION->CATEGORIA,
				"PRECIO" => $CONFIGURACION->PRECIO,
				"EXTRA" => $CONFIGURACION->EXTRA,
			],
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$_REQUEST['id']
			]

			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		
		print_r(json_encode($response));

	}, $entidad."update_configuracion");

// ================ DELETE RED USUARIO=================
	$router->map('DELETE', "$entidad/configuraciones/", function() {
		global  $INSTANCIA, $database;

		$response = ["response" => "success", "message" => "Se ha eliminado la configuracion"];

		$data = $database->update("TBL_CUSTOM_GOLFHUB_CONFIGURACIONES",
		[
			"ARCHIVADO" => 1,
		],
		[
			"ID_INSTANCIA"=>$INSTANCIA,
			"ID"=>$_REQUEST['id']
		]

		);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$response["data"] =$data->errorInfo();
		
		print_r(json_encode($response));

	}, $entidad."delete_configuracion");

// ================ UPDATE PISO =================
	$router->map( 'PUT', "$entidad/pisos/", function(){
		global $INSTANCIA, $database;

		$response = ["response" => "success"];

		$json = file_get_contents("php://input"); 
		$PISO = json_decode($json);

		$database->update("TBL_CUSTOM_GOLFHUB_PISOS",
			[
				"COSTO_EXTRA" => $PISO->COSTO_EXTRA,
			],
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$_REQUEST['id']
			]

			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		
		print_r(json_encode($response));

	}, $entidad."update_costo_extra_piso");

// ================ IS CHECKOUT BAHIA BY RESERVACION  ================= 
	$router->map( 'GET', "$entidad/reservacion/hascheckout/byBahia/", function() {
		global $INSTANCIA, $database;
		$response = ["response"=>"success", "message" => "Ya se hizo checkout"];
		$json = file_get_contents("php://input"); 
		$data = json_decode($json);
		if($database->has("TBL_CUSTOM_GOLFHUB_CHECKOUT_RESERVACION", ["ID_INSTANCIA" => $INSTANCIA, "ID_RESERVACION"=> $_REQUEST['RESERVACION'], "ID_BAHIA"=> $_REQUEST['BAHIA']])) {
			print_r(json_encode($response));
			die();	
		} else {
			$response = ["response"=>"error", "message" => "Ya se ha hecho checkout"];
		}
		print_r(json_encode($response));
	}, $entidad."is_checkout_bahia_by_reservacion");
	
// ================ IS CHECKOUT BAHIA BY CHECKIN  ================= 
	$router->map( 'GET', "$entidad/checkin/hascheckout/byBahia/", function() {
		global $INSTANCIA, $database;
		$response = ["response"=>"success", "message" => "Ya se hizo checkout"];
		$json = file_get_contents("php://input"); 
		$data = json_decode($json);
		if($database->has("TBL_CUSTOM_GOLFHUB_CHECKOUT_CHECKIN", ["ID_INSTANCIA" => $INSTANCIA, "ID_CHECKIN"=> $_REQUEST['CHECKIN'], "ID_BAHIA"=> $_REQUEST['BAHIA']])) {
			print_r(json_encode($response));
			die();	
		} else {
			$response = ["response"=>"error", "message" => "Ya se ha hecho checkout"];
		}
		print_r(json_encode($response));
	}, $entidad."is_checkout_bahia_by_checkin");	

// ================ GET ALL USUARIOS ======================
$get_usuarios_all = new GetDBOperation("TBL_CUSTOM_GOLFHUB_USUARIOS");
$get_usuarios_all->columns = ["ID", "NOMBRE", "EMAIL", "WHATSAPP", "FECHA_NACIMIENTO", "SEXO", "PAIS", "CIUDAD", "CODIGO_POSTAL", "COMO_NOS_CONOCISTE"];
$get_usuarios_all->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/usuarios_all/", function(){
	global $get_usuarios_all;
	$response = $get_usuarios_all->execute();
	print_r(json_encode($response));
}, $entidad."get_usuarios_all");

// ================ GET USUARIO BY ID ======================
$get_usuarios_id = new GetDBOperation("TBL_CUSTOM_GOLFHUB_USUARIOS");
$get_usuarios_id->columns =  ["ID", "NOMBRE", "EMAIL", "FECHA_CREACION", "SEXO", "PAIS"];
$get_usuarios_id->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/usuarios_id/", function(){
	global $get_usuarios_id;
	$response = $get_usuarios_id->execute();
	print_r(json_encode($response));
}, $entidad."_get_usuarios_id");

// ================ GET USUARIO BY EMAIL en PREPAGOS ================= 

$get_golfhub_usuario_by_email_prepago = new GetByDBOperation("TBL_CUSTOM_GOLFHUB_PREPAGOS");
$get_golfhub_usuario_by_email_prepago->columns = ["ID", "ID_PAQUETE_PREPAGO", "ID_CLIENTE", "NOMBRE", "VISITAS", "CATEGORIA"];
$get_golfhub_usuario_by_email_prepago->where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $_REQUEST["email"]];
$router->map( 'GET', "$entidad/usuarioprepago/", function() {
	global $get_golfhub_usuario_by_email_prepago, $INSTANCIA;
	$response = $get_golfhub_usuario_by_email_prepago->execute();
	print_r(json_encode($response));
}, $entidad."_get_golfhub_usuario_by_email_prepago");



// ================ RESTAR VALOR VISITAS =================
$router->map('PUT', "$entidad/reducir_visitas/", function() {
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


// ================ GET ALL PREPAGOS BY FETCH ALL======================
$sql = "
    SELECT 
        TBL_CUSTOM_GOLFHUB_PREPAGOS.ID, 
        TBL_CUSTOM_GOLFHUB_PREPAGOS.ID_CLIENTE, 
        TBL_CUSTOM_GOLFHUB_PREPAGOS.ID_PAQUETE_PREPAGO, 
        TBL_CUSTOM_GOLFHUB_PREPAGOS.NOMBRE, 
        TBL_CUSTOM_GOLFHUB_PREPAGOS.EMAIL,
        TBL_CUSTOM_GOLFHUB_PREPAGOS.FECHA_CREACION,
        TBL_CUSTOM_GOLFHUB_PAQUETE_PREPAGO.VISITAS as VISITAS_TOTALES,  
        TBL_CUSTOM_GOLFHUB_PREPAGOS.VISITAS as VISITAS_RESTANTES, 
        ((TBL_CUSTOM_GOLFHUB_PAQUETE_PREPAGO.VISITAS + TBL_CUSTOM_GOLFHUB_PAQUETE_PREPAGO.DIAS_REGALO) - TBL_CUSTOM_GOLFHUB_PREPAGOS.VISITAS) AS VISITAS_USADAS,
        TBL_CUSTOM_GOLFHUB_PREPAGOS.VIGENCIA, 
        DATE_ADD(TBL_CUSTOM_GOLFHUB_PREPAGOS.FECHA_CREACION, INTERVAL TBL_CUSTOM_GOLFHUB_PREPAGOS.VIGENCIA DAY) AS FECHA_VENCIMIENTO,
        DATEDIFF(DATE_ADD(TBL_CUSTOM_GOLFHUB_PREPAGOS.FECHA_CREACION, INTERVAL TBL_CUSTOM_GOLFHUB_PREPAGOS.VIGENCIA DAY), CURRENT_DATE()) AS DIAS_RESTANTES
    FROM 
        TBL_CUSTOM_GOLFHUB_PREPAGOS
    INNER JOIN 
        TBL_CUSTOM_GOLFHUB_PAQUETE_PREPAGO ON TBL_CUSTOM_GOLFHUB_PREPAGOS.ID_PAQUETE_PREPAGO = TBL_CUSTOM_GOLFHUB_PAQUETE_PREPAGO.ID
    WHERE 
        TBL_CUSTOM_GOLFHUB_PREPAGOS.ID_INSTANCIA = :instancia
";
$params = [":instancia" => $INSTANCIA];
$router->map( 'GET', "$entidad/paquetesprepago/", function(){
    global $database, $sql, $params;
    $response = $database->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    $response = [
        "response" => "success",
        "message" => "Datos obtenidos",
        "data" => $response
    ];
    print_r(json_encode($response));
}, $entidad."get_paquetesprepago");



// =================== UPDATE USUARIO  =================== 
$update_usuarios_id = new UpdateDBOperation("TBL_CUSTOM_GOLFHUB_USUARIOS",["NOMBRE", "EMAIL", "WHATSAPP", "FECHA_NACIMIENTO", "SEXO", "PAIS"], "ID");
$router->map( 'PUT', "$entidad/update_usuarios/", function(){
	global $update_usuarios_id, $database;
	$response = $update_usuarios_id->execute();
	print_r(json_encode($response));
}, $entidad."_update_update_usuarios");

// ================ GET ALL BAHIAS RESERVACION PANEL ======================
	$router->map( 'GET', "$entidad/bahias/reservacion/", function() {
		global $INSTANCIA, $database;
		$get_bahias_reservacion = new GetDBOperation("TBL_CUSTOM_GOLFHUB_BAHIAS");
		$get_bahias_reservacion->columns = ["ID", "IMAGEN", "NOMBRE", "NOTAS", "ID_PISO", "PRECIO", "TIPO", "PISO", "PUBLICA"];
		$get_bahias_reservacion->where = ["ID_INSTANCIA" => $INSTANCIA];
		$response = $get_bahias_reservacion->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_bahias_reservacion");

// ================ GET RESERVACIONES BY DATE ALT ================= 
	$router->map( 'GET', "$entidad/reservaciones/bydate/alt/", function(){
		global $INSTANCIA;
		$get_reservaciones_by_date_alt = new GetDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
		$get_reservaciones_by_date_alt->join = ["[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
		$get_reservaciones_by_date_alt->columns = ["NOMBRE", "EMAIL", "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS"];
		$get_reservaciones_by_date_alt->where = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA, "FECHA"=>$_REQUEST['fecha'], "STATUS" => ["pagada", "reservada"]];

		$response = $get_reservaciones_by_date_alt->execute();
		print_r(json_encode($response));
	}, $entidad."get_reservaciones_by_date_alt");

// ================ INSERT RESERVACION ALT ================= 
	$insert_golfhub_reservacion_alt = new InsertDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES", ["ID_CLIENTE","ZONA","TOTAL","FECHA","HORA_ENTRADA","HORA_SALIDA", "BAHIAS", "ID_SERVICIO_ADICIONAL", "NOMBRE_SERVICIO", "COSTO_SERVICIO"]);	$insert_golfhub_reservacion_alt->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map('POST',"$entidad/reservacion/alt/", function() {
		global $insert_golfhub_reservacion_alt, $database, $INSTANCIA;
		$json = file_get_contents("php://input");
		$reservacion = json_decode($json);
		$bahias = $reservacion->BAHIAS;
		$diaSemana = date('w',strtotime($reservacion->FECHA));
		$fecha = date("d/m/Y", strtotime($reservacion->FECHA));
		$servicio_adicional = null;
		// if($diaSemana == 1) {
		// 	$response = new stdClass();
		// 	$response->response = "error";
		// 	$response->message = "La fecha elegida es día lunes, no se pueden hacer reservaciones los lunes";
		// 	print_r(json_encode($response));
		// 	die();
		// } else {
			foreach ($bahias as $key => $bahia) {
				$json_search = "JSON_CONTAINS(BAHIAS->'$[*].ID', JSON_ARRAY('".$bahia["ID"]."'))";
				$where_validate = "WHERE (`ID_INSTANCIA` = '".$INSTANCIA."' AND `FECHA` = '".$reservacion->FECHA."' AND ".$json_search." AND (DATE_ADD(CAST(CONCAT(STR_TO_DATE('".$fecha."','%d/%m/%Y'),' ','".$reservacion->HORA_ENTRADA."') AS DATETIME),INTERVAL 1 MINUTE) <= CAST(CONCAT(FECHA,' ',HORA_SALIDA) AS DATETIME) AND DATE_SUB(CAST(CONCAT(STR_TO_DATE('".$fecha."','%d/%m/%Y'),' ','".$reservacion->HORA_SALIDA."') AS DATETIME),INTERVAL 1 MINUTE) >= CAST(CONCAT(FECHA,' ',HORA_ENTRADA) AS DATETIME)))";
				if($database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES",Medoo\Medoo::raw($where_validate)) || $database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES",Medoo\Medoo::raw($where_validate))){				
					$response = ["response" => "error", "message" => "No se pudo reservar, bahías ocupadas"];
					print_r(json_encode($response));
					die();
				}
			}
		// }
		
		$insert_golfhub_reservacion_alt->add_external_value("NOTIFICACION", md5( date("YmdHmi") . $reservacion->ID_CLIENTE . "-" . $INSTANCIA ));
		$insert_golfhub_reservacion_alt->add_external_value("STATUS", "reservada");

	// === Validacion cruce de horario ===
	// Validar cruce en tabla TBL_CUSTOM_GOLFHUB_RESERVACIONES
	$revisar_cruce_reservaciones = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
	FROM `TBL_CUSTOM_GOLFHUB_RESERVACIONES`
	WHERE (STATUS = 'pagada' || STATUS = 'reservada') AND FECHA = '" . $reservacion->FECHA . "' AND ((HORA_ENTRADA <= '" . $reservacion->HORA_ENTRADA . "' && HORA_SALIDA >= '" . $reservacion->HORA_SALIDA . "') || ('" . $reservacion->HORA_ENTRADA . "' < HORA_ENTRADA && '" . $reservacion->HORA_SALIDA . "' > HORA_ENTRADA && '" . $reservacion->HORA_SALIDA . "' < HORA_SALIDA) || ('" . $reservacion->HORA_ENTRADA . "' < HORA_SALIDA && '" . $reservacion->HORA_SALIDA . "' > HORA_SALIDA && '" . $reservacion->HORA_ENTRADA . "' > HORA_ENTRADA) || ('" . $reservacion->HORA_ENTRADA . "' <= HORA_ENTRADA && '" . $reservacion->HORA_SALIDA . "' >= HORA_SALIDA))")->fetchAll();
	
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
	// === Termina validacion cruce de horario ===
	

	$response = $insert_golfhub_reservacion_alt->execute();
	$responde["ID"] = $database->id(); 
	print_r("\nBahias reservadas");
	print_r(json_encode($response));				
	}, $entidad."_insert_golfhub_reservacion_alt");

// ================ GET RESERVACIONES CREADAS ================= 
$get_reservaciones_creadas = new GetDBOperation("TBL_CUSTOM_GOLFHUB_RESERVACIONES");
$get_reservaciones_creadas->join = ["[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]];
$get_reservaciones_creadas->columns = ["NOMBRE", "EMAIL", "WHATSAPP", "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID", "ZONA", "TOTAL", "FECHA", "HORA_ENTRADA", "HORA_SALIDA", "BAHIAS", "STATUS"];
$get_reservaciones_creadas->where = ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA, "STATUS" => "reservada"];
$router->map( 'GET', "$entidad/reservaciones/creadas/", function(){
	global $get_reservaciones_creadas, $database;
	$response = $get_reservaciones_creadas->execute();
	print_r(json_encode($response));
}, $entidad."get_reservaciones_creadas");

// ================ UPDATE RESERVACION PAGO DESDE PANEL ================= 
	$router->map( 'PUT', "$entidad/reservacion/pagar/", function(){
		global $INSTANCIA, $database;
		$response = ["response" => "success", "message" => "Se ha actualizado la reservación"];

		$json = file_get_contents("php://input");
		$dataReservacionPagar = json_decode($json);

		$reservaciones = $database->select(
			'TBL_CUSTOM_GOLFHUB_RESERVACIONES',
			[
				'FECHA',
				'HORA_ENTRADA',
				'HORA_SALIDA',
				'BAHIAS',
			],
			[
				'ID_INSTANCIA' => $INSTANCIA,
				'ID' => $dataReservacionPagar->ID 
			]
		);

		// === Validacion cruce de horario ===
		// Validar cruce en tabla TBL_CUSTOM_GOLFHUB_RESERVACIONES
		$revisar_cruce_reservaciones = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
		FROM `TBL_CUSTOM_GOLFHUB_RESERVACIONES`
		WHERE STATUS = 'pagada' AND FECHA = '" . $reservaciones[0]["FECHA"] . "' AND ((HORA_ENTRADA <= '" . $reservaciones[0]["HORA_ENTRADA"] . "' && HORA_SALIDA >= '" . $reservaciones[0]["HORA_SALIDA"] . "') || ('" . $reservaciones[0]["HORA_ENTRADA"] . "' < HORA_ENTRADA && '" . $reservaciones[0]["HORA_SALIDA"] . "' > HORA_ENTRADA && '" . $reservaciones[0]["HORA_SALIDA"] . "' < HORA_SALIDA) || ('" . $reservaciones[0]["HORA_ENTRADA"] . "' < HORA_SALIDA && '" . $reservaciones[0]["HORA_SALIDA"] . "' > HORA_SALIDA && '" . $reservaciones[0]["HORA_ENTRADA"] . "' > HORA_ENTRADA) || ('" . $reservaciones[0]["HORA_ENTRADA"] . "' <= HORA_ENTRADA && '" . $reservaciones[0]["HORA_SALIDA"] . "' >= HORA_SALIDA))")->fetchAll();
		
		foreach ($revisar_cruce_reservaciones as $key) {
			foreach (json_decode($reservaciones[0]["BAHIAS"]) as $value) {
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

		// Validar cruce en tabla TBL_CUSTOM_GOLFHUB_CHECKIN
		$revisar_cruce_checkin = $database->query(" SELECT `BAHIAS` -> '$[*].ID' AS ID
		FROM `TBL_CUSTOM_GOLFHUB_CHECKIN`
		WHERE FECHA = '" . $reservaciones[0]["FECHA"] . "' AND ((HORA_ENTRADA <= '" . $reservaciones[0]["HORA_ENTRADA"] . "' && HORA_SALIDA >= '" . $reservaciones[0]["HORA_SALIDA"] . "') || ('" . $reservaciones[0]["HORA_ENTRADA"] . "' < HORA_ENTRADA && '" . $reservaciones[0]["HORA_SALIDA"] . "' > HORA_ENTRADA && '" . $reservaciones[0]["HORA_SALIDA"] . "' < HORA_SALIDA) || ('" . $reservaciones[0]["HORA_ENTRADA"] . "' < HORA_SALIDA && '" . $reservaciones[0]["HORA_SALIDA"] . "' > HORA_SALIDA && '" . $reservaciones[0]["HORA_ENTRADA"] . "' > HORA_ENTRADA) || ('" . $reservaciones[0]["HORA_ENTRADA"] . "' <= HORA_ENTRADA && '" . $reservaciones[0]["HORA_SALIDA"] . "' >= HORA_SALIDA))")->fetchAll();

		foreach ($revisar_cruce_checkin as $key) {
			foreach (json_decode($reservaciones[0]["BAHIAS"]) as $value) {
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
		// === Termina validacion cruce de horario ===

		$updateReservacionPagar = $database->update('TBL_CUSTOM_GOLFHUB_RESERVACIONES',
		[ 'TIPO_PAGO' => $dataReservacionPagar->TIPO_PAGO,
		'OTRO' => $dataReservacionPagar->OTRO, 'TIPO_TARJETA' => $dataReservacionPagar->TIPO_TARJETA,
		'BAUCHER' => $dataReservacionPagar->BAUCHER, 'MONTO' => $dataReservacionPagar->MONTO,
		'CAMBIO' => $dataReservacionPagar->CAMBIO, 'STATUS' => $dataReservacionPagar->STATUS
		],
		[
			'ID_INSTANCIA' =>$INSTANCIA,
			'ID' => $dataReservacionPagar->ID
		]
		);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_update_reservacion_pagar");

// ================ GET LISTA DE VISITAS DE LOS PAQUETES REPAGO  =================
	$router->map( 'GET', "$entidad/numVisitas/", function(){
		global $database, $INSTANCIA;

		$visitas = $database->select('TBL_CUSTOM_GOLFHUB_PAQUETE_PREPAGO', 
											['ID','VISITAS']
										);

		$response["data"] = $visitas;

		print_r(json_encode($response));

	}, $entidad."_get_numVisitas");

// ================ GET DATOS DE PAQUETE PREPAGO ================= 
	$router->map( 'GET', "$entidad/datosPaquete/", function() {
		global $database, $INSTANCIA;

		// OBTENER LOS DATOS DEL PAQUETE
		$visitas = $_REQUEST["visitas"];

		$dato_paquete = $database->select('TBL_CUSTOM_GOLFHUB_PAQUETE_PREPAGO', 
											['ID', 'VISITAS', 'PRECIO', 'DIAS_VIGENCIA', 'DIAS_REGALO'],
											[ 'VISITAS' => $visitas]
										);
		$response["data"] = $dato_paquete;
		print_r(json_encode($response));
		
	}, $entidad."get_datosPaquete");

// ================ GET PREPAGOS  ================= 
	$router->map( 'GET', "$entidad/prepagos/", function(){
		global $INSTANCIA, $USUARIO, $database;
		
		$dato_paquete = $database->select('TBL_CUSTOM_GOLFHUB_PREPAGOS', 
											['ID_CLIENTE','EMAIL','VISITAS']
										);
		$response["data"] = $dato_paquete;
		print_r(json_encode($response));

	}, $entidad."_get_prepagos");

// ================ INSERT PREPAGO  ================= 
	$router->map( 'POST', "$entidad/prepago/", function(){
		global $INSTANCIA, $USUARIO, $database;
		
		$response = ["response"=>"success", "message"=>"Datos insertados"];
		
		$json = file_get_contents("php://input"); 
		$cliente = json_decode($json);
		$paquete = json_decode($json);
		$prepago = json_decode($json);
		
		// Corroborar que no exista usuario ese email
		if($database->has("TBL_CUSTOM_GOLFHUB_PREPAGOS",["EMAIL" => $cliente->email, "ID_INSTANCIA" => $INSTANCIA])){
			$response = ["response"=>"error", "message"=>"Este usuario ya tiene un prepago", "id"=>0];
			print_r(json_encode($response));
			die();
		}

		$database->insert("TBL_CUSTOM_GOLFHUB_PREPAGOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_PAQUETE_PREPAGO" => $paquete->ID_PAQUETE_PREPAGO,
				"ID_CLIENTE" => $cliente->ID_CLIENTE,
				"NOMBRE" => $cliente->NOMBRE,
				"EMAIL" => $cliente->EMAIL,
				"VISITAS" => $paquete->VISITAS,
				"CATEGORIA" => "General",
				"TIPO_PAGO" => $prepago->TIPO_PAGO,
				"STATUS" => "pagada",
				"VIGENCIA" => $paquete->VIGENCIA,
				"TOTAL" => $paquete->TOTAL
			]); 
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}						
		
		print_r(json_encode($response));

	}, $entidad."_insert_prepago");

// ================ UPDATE PREPAGO  ================= 
	$router->map( 'PUT', "$entidad/prepago/", function(){
		global $INSTANCIA, $USUARIO, $database;
		
		$response = ["response"=>"success", "message"=>"Datos insertados"];
		
		$json = file_get_contents("php://input"); 
		$cliente = json_decode($json);
		$paquete = json_decode($json);
		$prepago = json_decode($json);
		
		$ID = $_REQUEST["ID"];

		$updatePrepago = $database->update('TBL_CUSTOM_GOLFHUB_PREPAGOS',
			[ 
				"ID_PAQUETE_PREPAGO" => $paquete->ID_PAQUETE_PREPAGO,
				"VISITAS" => $paquete->VISITAS,
				"TIPO_PAGO" => $prepago->TIPO_PAGO,
				"STATUS" => $prepago->TIPO_PAGO,
				"VIGENCIA" => $paquete->VIGENCIA,
				"TOTAL" => $paquete->TOTAL
			],
			[
				'ID_CLIENTE' => $ID
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}						
		
		print_r(json_encode($response));
	
	}, $entidad."_update_prepago");
	// ================ GET ENVIAR CORREO DE PREPAGOS A 15 DÍAS DE EXPIRAR  ================= 
	$router->map( 'GET', "$entidad/enviarEmail/prepagos/caducan/", function(){
		global $database, $INSTANCIA, $mailjet, $mailjet_resources;

		$mailjet_key = "MailjetTemplateId";
		$template = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", 
									"VALUE", 
									["ID_INSTANCIA" => $INSTANCIA, "KEY" => $mailjet_key]);

		$dato_prepago = $database->select('TBL_CUSTOM_GOLFHUB_PREPAGOS', 
											['ID_PAQUETE_PREPAGO','ID_CLIENTE','NOMBRE','EMAIL','VISITAS', 'VIGENCIA', 'FECHA_CREACION', 'TOTAL']
										);

		$today = date('Y-m-d');
		foreach ($dato_prepago as $prepago) {
			$nombre = $prepago['NOMBRE'];
			$vigencia = $prepago['VIGENCIA'];
			$fechaInicio = $prepago['FECHA_CREACION'];
			$fechaInicioformateada = date("d-m-Y", strtotime($fechaInicio));
			$total = $prepago['TOTAL'];
			
			// Obtener los datos del paquete 
			$idPaquete = $prepago['ID_PAQUETE_PREPAGO'];
			$paquete = $database->get("TBL_CUSTOM_GOLFHUB_PAQUETE_PREPAGO", 
										["VISITAS","DIAS_REGALO"], 
										["ID" => $idPaquete]);
			$visitasCompradas = $paquete['VISITAS'];
			$visitasRegalo = $paquete['DIAS_REGALO'];
			
			// Calcular la fecha de vencimiento sumando la vigencia a la fecha de actualización
			$fechaVencimiento = date('Y-m-d', strtotime($fechaInicio . " + $vigencia days"));
			$fechaVencimientoformateada = date("d-m-Y", strtotime($fechaVencimiento));
	
			// Calcular los días restantes hasta la fecha de vencimiento
			$diasFaltantes = (strtotime($fechaVencimiento) - strtotime($today)) / (60 * 60 * 24);
			//int_val
			print_r(" ".$diasFaltantes." ".$nombre." - ");
			
			// Si faltan 15 días para que el paquete expire, enviar un correo electrónico al usuario
			if ($diasFaltantes == 15) {
				// Armado del correo electrónico
				// Datos del correo electrónico
				$email = $prepago['EMAIL'];
				$subject = "Su paquete está próximo a vencer";
				$visitasDisponibles = $prepago['VISITAS'];
				$info = "Visitas compradas: ".$visitasCompradas.", visitas de regalo: ".$visitasRegalo.", adquirido: ".$fechaInicioformateada.", vigencia: ".$vigencia." días, costo: $".$total;

				// Cuerpo del correo electrónico
				$body = [
					'Messages' => [
						[
							'From' => [
								'Email' => "no-responder@clevercloudapp.com", 
								'Name' => "GolfHub"
							],
							'To' => [
								[
									'Email' => $email, 
									'Name' => $nombre
								]
							],
							'Subject' => $subject,
							'TemplateLanguage' => true, // Indica que se está utilizando lenguaje de plantilla
							'Variables' => [ // Variables de plantilla
								'name' => $nombre,
								'visitas' => $visitasDisponibles,
								'informacion' => $info,
								'fecha_vencimiento' => $fechaVencimientoformateada                 
							],
							'TemplateID' => 5949857 // ID del template de correo electrónico en Mailjet
								]
							]
				];
				$respmail = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);  
				if ($respmail->getStatus() == 200) {
					print_r("Correo electrónico enviado exitosamente.");
				} else {
					print_r("Error al enviar el correo electrónico: " . $response->getStatus());
				}
			}
		}
	}, $entidad."_get_enviarEmail_prepagos_caducan");

	// ================ PUT ACTUALIZAR HORA DE SLIDA AL HACER CHECKOUT  ================= 
	$update_hora_salida = new UpdateDBOperation('TBL_CUSTOM_GOLFHUB_CHECKIN', ['HORA_SALIDA'], 'ID');
	$router->map('PUT', "$entidad/actualizar-hora-salida/", function(){
		global $update_hora_salida, $database;
		$response = $update_hora_salida->execute();
		print_r(json_encode($response));
	}, $entidad."_update_hora_salida");

	// ================ GET ALL HORARIOS GENERALES =================================================================
	$get_horarios_generales = new GetDBOperation("TBL_CUSTOM_GOLFHUB_HORARIO_GENERAL");
	$get_horarios_generales->columns = ["ID","HORA_INICIAL", "HORA_FINAL", "DIA_SEMANA", "DIA_HABIL", "ULTIMA_HORA"];
	$get_horarios_generales->where = ["ID_INSTANCIA" => $INSTANCIA];  // Puedes agregar condiciones adicionales aquí si es necesario

	$router->map('GET', "$entidad/horarios_generales/", function() {
		global $get_horarios_generales;
		$response = $get_horarios_generales->execute();
		print_r(json_encode($response));
	}, $entidad . "get_horarios_generales");

// ================ UPDATE HORARIOS GENERALES =======================================================

	$router->map('PUT', "$entidad/horario_general/", function() {
		global $database, $INSTANCIA, $response;
		$request = file_get_contents("php://input");
		$json_request = json_decode($request);
		
		$update_horario = $database->update(
			'TBL_CUSTOM_GOLFHUB_HORARIO_GENERAL',
			[ 'HORA_INICIAL' => $json_request->HORA_INICIAL,
			'HORA_FINAL' => $json_request-> HORA_FINAL,
			'FECHA_ACTUALIZACION' => date('Y-m-d H:i:s'),
			'DIA_HABIL' => $json_request-> DIA_HABIL,
			'ULTIMA_HORA' => $json_request-> ULTIMA_HORA
			],
			[
			'ID_INSTANCIA' =>$INSTANCIA,
			'ID' => $json_request->ID
			]
		);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		};
		if($update_horario->rowCount() == 0){
			$response = ["response" => "success", "data" => 'No se modifico ningun registro'];
		}else{
			$response = ["response" => "success", "data" => 'Horario modificado exitosamente!'];
		}
		print_r(json_encode($response));
	}, $entidad . "_update_horario_general");

	// ================ INSERT HORARIOS ESPECIALES  =================
    $router->map('POST', "$entidad/horarios-especiales/", function () {
        global $database, $INSTANCIA;

		$insert_horario = new InsertDBOperation(
			"TBL_CUSTOM_GOLFHUB_HORARIOS_ESPECIALES",
			["DIA_HABIL", "HORA_INICIAL", "HORA_FINAL", "FECHA_INICIO", "FECHA_FIN", "ULTIMA_HORA", "DESCRIPCION", "MENSAJE"]
		);

		$insert_horario->add_external_value("ID_INSTANCIA", $INSTANCIA);

		$response = $insert_horario->execute();

		print_r(json_encode($response));
	}, $entidad . "_insert_golfhub_horarios_especiales");

	// ================ GET HORARIOS ESPECIALES  =================
	$router->map( 'GET', "$entidad/horarios-especiales/obtener/", function(){
		global $database, $INSTANCIA;

		$obtener_horarios_especiales = $database->select("TBL_CUSTOM_GOLFHUB_HORARIOS_ESPECIALES",
			["DIA_HABIL", "HORA_INICIAL", "HORA_FINAL", "ULTIMA_HORA", "FECHA_INICIO", "FECHA_FIN", "ARCHIVADO", "DESCRIPCION", "MENSAJE"],
			["ARCHIVADO[!]" => '1']
		);

		$response["data"] = $obtener_horarios_especiales;

		print_r(json_encode($response));

    }, $entidad."_get_horarios_especiales_obtener");

	// ================ GET HORARIOS GENERALES =================
	$get_golfhub_horariosGenerales = new GetDBOperation("TBL_CUSTOM_GOLFHUB_HORARIO_GENERAL");
	$get_golfhub_horariosGenerales->columns = ["DIA_HABIL", "HORA_INICIAL", "HORA_FINAL", "ULTIMA_HORA", "DIA_SEMANA"];
	$get_golfhub_horariosGenerales->where = ["ID_INSTANCIA" => $INSTANCIA];

	$router->map('GET', "$entidad/horarios-generales/obtener/", function () {
		global $get_golfhub_horariosGenerales;
		$response = $get_golfhub_horariosGenerales->execute();

		print_r(json_encode($response));
	}, $entidad . "get_golfhub_horarios_generales");

	// ================ GET HORARIOS ESPECIALES  ================= 
	$router->map('GET', "$entidad/horarios/especiales/", function () {
		global $database;

		

		$conditions = ["ARCHIVADO" => 0,];

		if(isset($_REQUEST['fecha_inicial']) && $_REQUEST['fecha_inicial'] !== "null" && !empty($_REQUEST['fecha_inicial'])) {

			$conditions["FECHA_INICIO[>]"] = $_REQUEST['fecha_inicial'];

		}

		if(isset($_REQUEST['fecha_final']) && $_REQUEST['fecha_final'] !== "null" && !empty($_REQUEST['fecha_final'])) {

			$conditions["FECHA_FIN[<]"] = $_REQUEST['fecha_final'];
			
		}

		if(empty($conditions)){

			$horarios_especiales = $database->select("TBL_CUSTOM_GOLFHUB_HORARIOS_ESPECIALES", ["ID", "ID_INSTANCIA", "FECHA_INICIO", "FECHA_FIN", "HORA_INICIAL", "HORA_FINAL", "DIA_HABIL", "DESCRIPCION", "MENSAJE"]);

		} else {
			$horarios_especiales = $database->select("TBL_CUSTOM_GOLFHUB_HORARIOS_ESPECIALES", ["ID", "ID_INSTANCIA", "FECHA_INICIO", "FECHA_FIN", "HORA_INICIAL", "HORA_FINAL", "DIA_HABIL", "DESCRIPCION", "MENSAJE"], $conditions);
		}

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$response = ["response" => "success"];
		$response = $horarios_especiales;

		print_r(json_encode($response));

	}, $entidad."_get_horarios_especiales");
	
	// ================ DELETE HORARIO ESPECIAL  ================= 
	$router->map('DELETE', "$entidad/horarios/especiales/", function () {
		global $database, $INSTANCIA;

		$id_horario = $_REQUEST["id"];

		$existe = $database->has(
            "TBL_CUSTOM_GOLFHUB_HORARIOS_ESPECIALES", // FROM
            [     // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $id_horario
            ]
        );

		if (!$existe){
            $response = [
                "response" => "error", 
                "message" => "No existe un horario con este ID o no está vinculado con la instancia",
            ];
            print_r(json_encode($response)); 
            die();
        }
        // Ejecutamos Borrado Lógico
        $data_update = $database->update(
            "TBL_CUSTOM_GOLFHUB_HORARIOS_ESPECIALES", 
            [
                "ARCHIVADO" => 1
            ],  
            [     
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id_horario
            ]
        );
		
		if ($database->error()[2]) {
            $response = [
                "response" => "error", 
                "message" => "MySQL Error: " . $database->error()[2],
                "query" => $database->last(),
            ];
            print_r(json_encode($response)); // @output
            die();
        }

        $response = [
            "response" => "success", 
            "message" => "Se ha eliminado el horario",
        ];
        print_r(json_encode($response)); // @output

	}, $entidad."_delete_horarios_especiales");
	
	// ================ UPDATE HORARIO ESPECIAL  ================= 
	$router->map('PUT', "$entidad/horarios/especiales/", function () {
		global $database;

		$response = ["response" => "success"];

		$json = file_get_contents("php://input"); 
		$horario_nuevo = json_decode($json);


		$database->update('TBL_CUSTOM_GOLFHUB_HORARIOS_ESPECIALES',
			[ 
				"HORA_INICIAL" => $horario_nuevo->HORA_INICIAL,
				"HORA_FINAL" => $horario_nuevo->HORA_FINAL,
				"FECHA_INICIO" => $horario_nuevo->FECHA_INICIO,
				"FECHA_FIN" => $horario_nuevo->FECHA_FIN,
				"DIA_HABIL" => $horario_nuevo->DIA_HABIL,
				"ULTIMA_HORA" => $horario_nuevo->ULTIMA_HORA,
				"DESCRIPCION" => $horario_nuevo->DESCRIPCION,
				"MENSAJE" => $horario_nuevo->MENSAJE
			],
			[
				'ID' => $_REQUEST['id']
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}						
		
		print_r(json_encode($response));
		
	}, $entidad."_update_horarios_especiales");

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
				"TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS"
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
			$response["data"] = $lista_reservaciones_p;
		} else {
			$response["response"] = "error";
			$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
		}

		print_r(json_encode($response));
	}, $entidad . "get_reservaciones_pagadas");

// ================ GET SERVICIOS ADCIONALES =================
	$router->map('GET', "$entidad/serviciosAdicionales/", function () {
		global $database, $INSTANCIA;

		$where = [
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.ID_INSTANCIA" => $INSTANCIA,
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.ARCHIVADO" => 0
		];
		$lista_servicios_adicionales = $database->select(
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES",
			[
				"[>]TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS" => ["ID" => "ID_SERVICIO_ADICIONAL"],
				"[>]TBL_CUSTOM_GOLFHUB_BAHIAS" => ["TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS.ID_BAHIA" => "ID"]
			],
			[
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.ID",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.NOMBRE",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.DESCRIPCION",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.PRECIO_ADICIONAL",
				"TBL_CUSTOM_GOLFHUB_BAHIAS.ID(ID_BAHIA)",
            	"TBL_CUSTOM_GOLFHUB_BAHIAS.NOMBRE(NOMBRE_BAHIA)"
			],
			$where
		);
		$error_info = $database->error();
		if ($error_info[2]) {
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
		}
		if (!$mensaje_error) {
			$serviciosAgrupados = [];
			foreach ($lista_servicios_adicionales as $servicio) {
				$idServicio = $servicio["ID"];
				if (!isset($serviciosAgrupados[$idServicio])) {
					$serviciosAgrupados[$idServicio] = [
						"ID" => $servicio["ID"],
						"NOMBRE" => $servicio["NOMBRE"],
						"DESCRIPCION" => $servicio["DESCRIPCION"],
						"PRECIO_ADICIONAL" => $servicio["PRECIO_ADICIONAL"],
						"BAHIAS" => []
					];
				}
				if ($servicio["ID_BAHIA"]) {
					$serviciosAgrupados[$idServicio]["BAHIAS"][] = [
						"ID_BAHIA" => $servicio["ID_BAHIA"],
						"NOMBRE_BAHIA" => $servicio["NOMBRE_BAHIA"]
					];
				}
			}
			$response["response"] = "ok";
        	$response["data"] = array_values($serviciosAgrupados);
		} else {
			$response["response"] = "error";
			$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
		}
		print_r(json_encode($response));
	}, $entidad . "get_serviciosAdicionales");

// ================ GET ALL BAHIAS =================
	$router->map('GET', "$entidad/bahias/all/", function () {
		global $database, $INSTANCIA;
		$zona = $_REQUEST['zona'];
		$where = [
			"ID_INSTANCIA" => $INSTANCIA,
			"TIPO" => $zona
		];
		$lista_bahias = $database->select(
			"TBL_CUSTOM_GOLFHUB_BAHIAS",
			[
				"ID",
				"NOMBRE",
				"ID_PISO"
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
        	$response["data"] = $lista_bahias;
		} else {
			$response["response"] = "error";
			$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
		}
		print_r(json_encode($response));
	}, $entidad . "get_bahias_all");
// ================ INSERT SERVICIO ADICIONAL  =================
	$router->map( 'POST', "$entidad/servicioAdicional/", function(){
		global $INSTANCIA, $USUARIO, $database;

		$response = ["response"=>"success", "message"=>"Datos insertados"];

		$json = file_get_contents("php://input");
		$nuevoServicio = json_decode($json);

		$database->insert("TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $nuevoServicio->NOMBRE,
				"DESCRIPCION" => $nuevoServicio->DESCRIPCION,
				"PRECIO_ADICIONAL" => $nuevoServicio->PRECIO_ADICIONAL,
			]
		);

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		// Consulta para obtener el último servicio insertado
		$lastInsertQuery = "SELECT ID FROM TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES ORDER BY ID DESC LIMIT 1";
		$lastInsertResult = $database->query($lastInsertQuery);
		if ($lastInsertResult && $row = $lastInsertResult->fetch()) {
			$response = ["response" => "success", "ID" => $row['ID'], "message" => "Datos insertados"];
		} else {
			$response = ["response" => "error", "message" => "No se pudo obtener el ID del nuevo servicio"];
		}
		print_r(json_encode($response));
	}, $entidad."_insert_servicioAdicional");

// ================ INSERT RELACIÓN SERVICIO ADICIONAL - BAHÍAS =================
	$router->map('POST', "$entidad/guardarServicioBahias/", function() {
		global $INSTANCIA, $USUARIO, $database;

		$response = ["response" => "success", "message" => "Bahías asociadas al servicio"];

		$json = file_get_contents("php://input");
		$data = json_decode($json);

		// Asegúrate de que los datos sean correctos
		if (isset($data->servicioID) && isset($data->bahiasArray)) {
			$servicioID = $data->servicioID;
			$bahias = $data->bahiasArray;
		} else {
			$response = ["response" => "error", "message" => "Datos incompletos"];
			print_r(json_encode($response));
			die();
		}

		// Insertar la relación entre servicio y bahías
		foreach ($bahias as $bahiaID) {
			$database->insert("TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS", [
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_SERVICIO_ADICIONAL" => $servicioID,
				"ID_BAHIA" => $bahiaID
			]);

			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}

		print_r(json_encode($response));
	}, $entidad . "_insert_guardarServicioBahias");

// ================ GET SERVICIO ADICIONAL - BAHIAS =================
	$router->map('GET', "$entidad/obtener_servicioAdicional/", function(){
		global $database, $INSTANCIA, $USUARIO;
		$id = $_REQUEST["id"];
		$where = [
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.ID_INSTANCIA" => $INSTANCIA,
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.ARCHIVADO" => 0,
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.ID" => $id
		];
		$datos = $database->select(
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES",
			[
				"[>]TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS" => ["ID" => "ID_SERVICIO_ADICIONAL"],
				"[>]TBL_CUSTOM_GOLFHUB_BAHIAS" => ["TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS.ID_BAHIA" => "ID"]
			],
			[
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.ID",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.NOMBRE",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.DESCRIPCION",
				"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES.PRECIO_ADICIONAL",
				"TBL_CUSTOM_GOLFHUB_BAHIAS.ID(ID_BAHIA)",
				"TBL_CUSTOM_GOLFHUB_BAHIAS.NOMBRE(NOMBRE_BAHIA)",
				"TBL_CUSTOM_GOLFHUB_BAHIAS.TIPO"
			],
			$where
		);
		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = $error_info [1];
			$mensaje_error = $error_info[2];
			$mensaje_usuario = registrar_error_soporte("CONSULTA SQL", $codigo_error , $mensaje_error , "GET::/obtener_servicioAdicional/");
		}
		if (!$mensaje_error) {
			// Estructurar los datos para devolver un array de bahías dentro del servicio
			$servicio = [];
			if (!empty($datos)) {
				$tipo_bahia = isset($datos[0]["TIPO"]) ? $datos[0]["TIPO"] : null;
				$descripcion_tipo = "";
				switch ($tipo_bahia) {
					case "driving":
						$descripcion_tipo = "Driving zone";
						break;
					case "simulador":
						$descripcion_tipo = "Simulador";
						break;
					case "mini golf":
						$descripcion_tipo = "Mini golf";
						break;
					default:
						$descripcion_tipo = "Desconocido";
				}
				$servicio = [
					"ID" => $datos[0]["ID"],
					"NOMBRE" => $datos[0]["NOMBRE"],
					"DESCRIPCION" => $datos[0]["DESCRIPCION"],
					"PRECIO_ADICIONAL" => $datos[0]["PRECIO_ADICIONAL"],
					"TIPO_BAHIA" => $descripcion_tipo,
					"BAHIAS" => []
				];
				foreach ($datos as $row) {
					if (!empty($row["ID_BAHIA"])) {
						$servicio["BAHIAS"][] = [
							"ID_BAHIA" => $row["ID_BAHIA"],
							"NOMBRE_BAHIA" => $row["NOMBRE_BAHIA"]
						];
					}
				}
			}

			$response["response"] = "ok";
			$response["data"] = $servicio;
		} else {
			$response["response"] = "error";
			$response["data"] = ["Error interno." => $codigo_error, "MENSAJE" => $mensaje_error];
		}
		print_r(json_encode($response));
	}, $entidad."_get_obtener_servicioAdicional");

// ================ PUT SERVICIO ADICIONAL =================
	$router->map('PUT', "$entidad/update_servicio/", function(){
        global $database, $INSTANCIA, $USUARIO;
        $columnas_permitidas = ["ID", "NOMBRE", "DESCRIPCION", "PRECIO_ADICIONAL"];
        $json_producto = file_get_contents("php://input"); // @params input
        $update_producto = json_decode($json_producto, true);
        // Validamos que el objeto producto tenga el parametro ID
        if (!isset($update_producto[ID])) {
            $response = [
                "response" => "error",
                "message" => "El endpoint requiere el campo ID para actualizar el registro"
            ];
            print_r(json_encode($response)); // @output
            die();
        }
        // Validamos que los campos que recibimos estén dentro de las columnas permitidas
        $keys = array_keys($update_producto);

		unset($update_producto['zona'], $update_producto['subzona']);
        // Validamos que existe el ID en base de datos y que está asociado con la instancia que hace la petición.
        $existe = $database->has(
            "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES", // FROM
            [     // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $update_producto[ID]
            ]
        );
        if (!$existe){
            $response = [
                "response" => "error",
                "message" => "No existe un producto con este ID o no está vinculado con la instancia",
            ];
            print_r(json_encode($response)); // @output
            die();
        }
        // Ejecutamos UPDATE
        $data_update = $database->update(
            "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES", // TABLE
            $update_producto,  // DATA
            [     // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $update_producto[ID]
            ]
        );
        // Validamos que se ejecutó el UPDATE
        if ($database->error()[2]) {
            $response = [
                "response" => "error",
                "message" => "MySQL Error: " . $database->error()[2],
                "query" => $database->last(),
            ];
            print_r(json_encode($response)); // @output
            die();
        }
        // Si todas las validaciones salieron bien, regresamos success.
        $response = [
            "response" => "success",
            "message" => "Se ha(n) actualizado ".$data_update->rowCount()." registro(s)",
            "count" => $data_update->rowCount(),
            "updated" => $update_producto,
        ];
        print_r(json_encode($response)); // @output
    }, $entidad."_update_producto");

// ================ DELETE SERVICIO ADICIONAL =================
	$router->map('DELETE', "$entidad/delete_servicio/", function(){
        global $database, $INSTANCIA, $USUARIO;
        $id_archivado = $_REQUEST["id"]; // @param
        // Validamos que existe el ID en base de datos y que está asociado con la instancia que hace la petición.
        $existe = $database->has(
            "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES", // FROM
            [     // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $id_archivado
            ]
        );
        if (!$existe){
            $response = [
                "response" => "error",
                "message" => "No existe un producto con este ID o no está vinculado con la instancia",
            ];
            print_r(json_encode($response)); // @output
            die();
        }
        // Ejecutamos Borrado Lógico
        $data_update = $database->update(
            "TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES", // TABLE
            [
                "ARCHIVADO" => 1
            ],  // DATA
            [     // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id_archivado
            ]
        );
        // Validamos que se ejecutó el UPDATE
        if ($database->error()[2]) {
            $response = [
                "response" => "error",
                "message" => "MySQL Error: " . $database->error()[2],
                "query" => $database->last(),
            ];
            print_r(json_encode($response)); // @output
            die();
        }
		$data_update_bahias = $database->update(
			"TBL_CUSTOM_GOLFHUB_SERVICIOS_ADICIONALES_BAHIAS", // TABLE
			[ "ARCHIVADO" => 1 ], // DATA
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_SERVICIO_ADICIONAL" => $id_archivado
			] // WHERE
		);
		if ($database->error()[2]) {
			$response = [
				"response" => "error",
				"message" => "MySQL Error en tabla secundaria: " . $database->error()[2],
				"query" => $database->last(),
			];
			print_r(json_encode($response)); // @output
			die();
		}
        // Si todas las validaciones salieron bien, regresamos success.
		$response = [
			"response" => "success",
			"message" => "Se ha(n) eliminado ".$data_update->rowCount()." registro(s) en SERVICIOS_ADICIONALES y ".$data_update_bahias->rowCount()." en SERVICIOS_ADICIONALES_BAHIAS",
		];
        print_r(json_encode($response)); // @output
    }, $entidad."_delete_servicio");

// ================ BUSQUEDA RECEPCION RESERVACIONES =================
$router->map('GET', "$entidad/buscar_recepcion/", function() {
    global $INSTANCIA, $database;
    $termino = isset($_REQUEST['termino']) ? trim($_REQUEST['termino']) : '';
    $tipo_filtro = isset($_REQUEST['tipo_filtro']) ? $_REQUEST['tipo_filtro'] : 'todas';
    $hoy = date('Y-m-d');

    if ($termino === '') {
        $response = [
            "response" => "error",
            "message" => "Debes buscar por folio (ID) o por nombre del cliente."
        ];
        print_r(json_encode($response));
        return;
    }
    if (mb_strlen($termino) < 2) {
        $response = [
            "response" => "error",
            "message" => "Por favor ingresa al menos 2 caracteres para buscar."
        ];
        print_r(json_encode($response));
        return;
    }

    $where = [
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID_INSTANCIA" => $INSTANCIA,
        "ORDER" => ["TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA" => "DESC", "TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_ENTRADA" => "DESC"]
    ];

    // Filtro por término
    if (is_numeric($termino)) {
        // Buscar por folio (ID)
        $where["TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID"] = $termino;
    } else {
        // Buscar por nombre, email o whatsapp (LIKE)
        $where["OR"] = [
            "TBL_CUSTOM_GOLFHUB_USUARIOS.NOMBRE[~]" => $termino,
            "TBL_CUSTOM_GOLFHUB_USUARIOS.EMAIL[~]" => $termino,
            "TBL_CUSTOM_GOLFHUB_USUARIOS.WHATSAPP[~]" => $termino
        ];
    }

    // Filtro por tipo
    if ($tipo_filtro === 'futuras') {
        $where["TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA[>=]"] = $hoy;
    } elseif ($tipo_filtro === 'pasadas') {
        $where["TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA[<]"] = $hoy;
    }

    // Join con usuarios
    $join = [
        "[><]TBL_CUSTOM_GOLFHUB_USUARIOS" => ["ID_CLIENTE" => "ID", "ID_INSTANCIA" => "ID_INSTANCIA"]
    ];

    // Columnas a devolver
    $columns = [
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ID",
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES.FECHA",
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_ENTRADA",
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES.HORA_SALIDA",
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES.ZONA",
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES.STATUS",
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES.TOTAL",
        "TBL_CUSTOM_GOLFHUB_USUARIOS.NOMBRE",
        "TBL_CUSTOM_GOLFHUB_USUARIOS.EMAIL",
        "TBL_CUSTOM_GOLFHUB_USUARIOS.WHATSAPP",
		"TBL_CUSTOM_GOLFHUB_RESERVACIONES.BAHIAS"
    ];

    $reservas = $database->select(
        "TBL_CUSTOM_GOLFHUB_RESERVACIONES",
        $join,
        $columns,
        $where
    );

    $response = [
        "response" => "success",
        "data" => $reservas,
        "total" => count($reservas)
    ];
    print_r(json_encode($response));
}, $entidad."buscar_recepcion");
?>