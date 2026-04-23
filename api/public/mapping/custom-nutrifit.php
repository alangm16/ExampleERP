<?php
// =============== RUTA DE SERVICIOS ==================
$entidad = "public/nutrifit";

// =============== INSERT CLIENTE ==================
$router->map('POST', "$entidad/cliente/", function(){
	global $database, $INSTANCIA, $cliente, $response;
	$json = file_get_contents("php://input"); 
	$cliente = json_decode($json);
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
	
    // Validaciones
    if (!filter_var($cliente->EMAIL, FILTER_VALIDATE_EMAIL)) {
        $response = ["response" => "error", "message" => "El Email no es válido"];
		print_r(json_encode($response));
		die();
    }
	if($database->has("TBL_CUSTOM_NUTRIFIT_CLIENTES", ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $cliente->EMAIL])) {
		$response = ["response" => "error", "message" => "Ya existe un cliente registrado con ese email"];
		print_r(json_encode($response));
		die();
	}
	$validation = (preg_match('/[A-Z]+/', $cliente->PASSWORD) && preg_match('/[\d]+/', $cliente->PASSWORD) && strlen($cliente->PASSWORD) >= 8);
	if (!$validation) {
		$response = ["response" =>	"error", "message" => "Password no cumple los parámetros de seguridad"];
		print(json_encode($response));
		die();
	}

	$database->action(function($database) {
		global $INSTANCIA, $cliente, $response;
		
        $password = password_hash($cliente->PASSWORD, PASSWORD_DEFAULT);
		$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $cliente->NOMBRE,
				"USUARIO" => $cliente->NOMBRE,
				"EMAIL" => $cliente->EMAIL,
				"TELEFONO" => $cliente->TELEFONO,
				"PASSWORD" => $password,
				"ACTIVO" => 1
			]
		);
        $id_usuario_publico = $database->id();
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]];
			return false;
		}

		$database->insert("TBL_CUSTOM_NUTRIFIT_CLIENTES", 
			[
                "ID_USUARIO_PUBLICO" => $id_usuario_publico,
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE" => $cliente->NOMBRE,
                "EMAIL" => $cliente->EMAIL,
                "TELEFONO" => $cliente->TELEFONO,
                "GENERO" => $cliente->GENERO,
                "FECHA_DE_NACIMIENTO" => $cliente->FECHA_DE_NACIMIENTO,
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]];
			return false;
		}
	});
	print_r(json_encode($response));
},  $entidad."insert_cliente_nutrifit"); 

// =============== INSERT ENTRENADOR ==================
$router->map('POST', "$entidad/entrenador/", function(){
	global $database, $INSTANCIA, $entrenador, $response;
	$json = file_get_contents("php://input"); 
	$entrenador = json_decode($json);
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
	
    // Validaciones
    if (!filter_var($entrenador->EMAIL, FILTER_VALIDATE_EMAIL)) {
        $response = ["response" => "error", "message" => "El Email no es válido"];
		print_r(json_encode($response));
		die();
    }
	$validation = (preg_match('/[A-Z]+/', $entrenador->PASSWORD) && preg_match('/[\d]+/', $entrenador->PASSWORD) && strlen($entrenador->PASSWORD) >= 8);
	if (!$validation) {
		$response = ["response" =>	"error", "message" => "Password no cumple los parámetros de seguridad"];
		print(json_encode($response));
		die();
	}
	$database->action(function($database) {
		global $INSTANCIA, $entrenador, $response;
		
    $password = password_hash($entrenador->PASSWORD, PASSWORD_DEFAULT);
		$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $entrenador->NOMBRE,
				"USUARIO" => $entrenador->NOMBRE,
				"EMAIL" => $entrenador->EMAIL,
				"PASSWORD" => $password,
				"ACTIVO" => 1
			]
		);
        $id_usuario_publico = $database->id();
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]];
			return false;
		}

    $database->update('TBL_CUSTOM_NUTRIFIT_ENTRENADORES',
      [
		    "ID_USUARIO_PUBLICO" => $id_usuario_publico,
	    ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "EMAIL" => $entrenador->EMAIL
      ]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]];
			return false;
		}
	});
	print_r(json_encode($response));
},  $entidad."insert_instructor_nutrifit"); 

// =================== GET ALL ENTRENADORES =================== 
$get_nutrifit_entrenadores = new GetDBOperation("TBL_CUSTOM_NUTRIFIT_ENTRENADORES");
$get_nutrifit_entrenadores->columns = "*";
$get_nutrifit_entrenadores->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1];
$router->map('GET', "$entidad/all_entrenadores/", function () {
	global $get_nutrifit_entrenadores;
	$response = $get_nutrifit_entrenadores->execute();
	print_r(json_encode($response));
}, $entidad . "_get_nutrifit_entrenadores");

// =================== GET ENTRENADORES SIN REGISTRO EN NUTRIFIT =================== 
$get_nutrifit_entrenadores_sin_registro = new GetDBOperation("TBL_CUSTOM_NUTRIFIT_ENTRENADORES");
$get_nutrifit_entrenadores_sin_registro->columns = ["NOMBRE", "EMAIL"];
$get_nutrifit_entrenadores_sin_registro->where = ["ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1, "ID_USUARIO_PUBLICO" => null];
$router->map('GET', "$entidad/entrenadores_sin_registro/", function () {
	global $get_nutrifit_entrenadores_sin_registro;
	$response = $get_nutrifit_entrenadores_sin_registro->execute();
	print_r(json_encode($response));
}, $entidad . "_get_nutrifit_entrenadores_sin_registro");

// =================== GET ENTRENADOR BY ID USER PUBLIC =================== 
$get_nutrifit_entrenador_by_id_public = new GetDBOperation("TBL_CUSTOM_NUTRIFIT_ENTRENADORES");
$get_nutrifit_entrenador_by_id_public->columns = "*";
$get_nutrifit_entrenador_by_id_public->where = ["ID_USUARIO_PUBLICO" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
$router->map('GET', "$entidad/entrenador_by_id_public/", function () {
	global $get_nutrifit_entrenador_by_id_public;
	$response = $get_nutrifit_entrenador_by_id_public->execute();
	print_r(json_encode($response));
}, $entidad . "_get_nutrifit_entrenador_by_id_public");

// =================== GET CLIENTE BY EMAIL =================== 
$get_nutrifit_cliente_by_email = new GetDBOperation("TBL_CUSTOM_NUTRIFIT_CLIENTES");
$get_nutrifit_cliente_by_email->columns = "*";
$get_nutrifit_cliente_by_email->where = ["EMAIL" => $_REQUEST["email"], "ID_INSTANCIA" => $INSTANCIA];
$router->map('GET', "$entidad/cliente_by_email/", function () {
	global $get_nutrifit_cliente_by_email;
	$response = $get_nutrifit_cliente_by_email->execute();
	print_r(json_encode($response));
}, $entidad . "_get_nutrifit_cliente_by_email");

// =================== GET CLIENTE BY ID USER PUBLIC =================== 
$get_nutrifit_cliente_by_id_public = new GetDBOperation("TBL_CUSTOM_NUTRIFIT_CLIENTES");
$get_nutrifit_cliente_by_id_public->columns = "*";
$get_nutrifit_cliente_by_id_public->where = ["ID_USUARIO_PUBLICO" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
$router->map('GET', "$entidad/cliente_by_id_public/", function () {
	global $get_nutrifit_cliente_by_id_public, $cliente;
	$response = $get_nutrifit_cliente_by_id_public->execute();
	print_r(json_encode($response));
}, $entidad . "_get_nutrifit_cliente_by_id_public");

// =============== INSERT CONSULTAS ==================
$router->map('POST', "$entidad/consultas/", function(){
	global $database, $INSTANCIA, $consultas, $response;
	$json = file_get_contents("php://input"); 
	$consultas = json_decode($json);
  $ID_CLIENTE = $consultas->ID_CLIENTE;
  $EMAIL_CLIENTE = $consultas->EMAIL_CLIENTE;
  $TELEFONO_CLIENTE = $consultas->TELEFONO_CLIENTE;
  $PAQUETE = $consultas->PAQUETE;
  $IDS = array();
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)", "paquete" => $PAQUETE];
	foreach ($consultas->CONSULTAS as $consulta) {
  $ID_ENTRENADOR = $consulta->ID;
  $STATUS = "creada";
  $COSTO = $consulta->COSTO;
  $FECHA = $consulta->FECHA;
  $HORARIO = $consulta->HORARIO;
  $EMAIL_ENTRENADOR = $consulta->EMAIL_ENTRENADOR;
  $CUPON = NULL;
  if($PAQUETE){
    $COSTO = 0;
    $CUPON = base64_encode(random_bytes(32));
  }

  $database->insert("TBL_CUSTOM_NUTRIFIT_CONSULTAS", 
    [
      "ID_INSTANCIA" => $INSTANCIA,
      "ID_ENTRENADOR" => $ID_ENTRENADOR,
      "ID_CLIENTE" => $ID_CLIENTE,
      "FECHA" => $FECHA,
      "STATUS" => $STATUS,
      "COSTO" => $COSTO,
      "HORARIO" => $HORARIO,
      "EMAIL_CLIENTE" => $EMAIL_CLIENTE,
      "EMAIL_ENTRENADOR" => $EMAIL_ENTRENADOR,
      "TELEFONO_CLIENTE" => $TELEFONO_CLIENTE,
      "CUPON" => $CUPON,
    ]
  );
  if ($database->error()[1] > 0) {
    $response = ["response"=>"error", "error"=>$database->error()[2]];
    return false;
  }
  // $response["last"] = $database->last();
  array_push($IDS, $database->id());
}
  $response = ["response" => "success", "message" => "Dato(s) Insertado(s)","IDS" => $IDS];
	print_r(json_encode($response));
},  $entidad."_insert_nutrifit_consulta");

// =================== GET CONSULTAS BY ID =================== 
$router->map('GET', "$entidad/consultas_by_id/", function() {
    global $INSTANCIA, $database;
    $response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
    $data = $database->query("SELECT B.*, C.NOMBRE as NOMBRE_INSTRUCTOR, C.FOTO as FOTO_INSTRUCTOR, C.INFORMACION as INFORMACION_INSTRUCTOR, C.EMAIL as EMAIL_INSTRUCTOR, C.INFORMACION as INFORMACION_INSTRUCTOR
      FROM TBL_CUSTOM_NUTRIFIT_CONSULTAS B
      INNER JOIN TBL_CUSTOM_NUTRIFIT_ENTRENADORES C ON B.ID_ENTRENADOR = C.ID AND B.ID_INSTANCIA = C.ID_INSTANCIA
      WHERE B.ID_INSTANCIA = :instancia
      AND (B.CUPON IS NULL OR B.CUPON = '')
      AND B.ID_CLIENTE = :id",
    [
      ":instancia" => $INSTANCIA,
      ":id" => $_REQUEST["id"]
    ])->fetchAll(PDO::FETCH_ASSOC);
    $response["data"] = $data;
    print_r(json_encode($response));
}, $entidad."_get_nutrifit_consultas_by_id");

// =============== UPDATE ACCESS TOKEN ==================
$router->map('POST', "$entidad/update_access_token/", function(){
	global $database, $INSTANCIA, $data, $response;
	$json = file_get_contents("php://input"); 
	$data = json_decode($json);
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];

	$database->action(function($database) {
		global $INSTANCIA, $data, $response;
    $database->update('TBL_CUSTOM_NUTRIFIT_ENTRENADORES',
      [
		    "ACTIVE_ACCESS_TOKEN" => $data->ACTIVE_ACCESS_TOKEN,
		    "ACCESS_TOKEN" => $data->ACCESS_TOKEN,
		    "REFRESH_TOKEN" => $data->REFRESH_TOKEN,
	    ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_USUARIO_PUBLICO" => $data->ID_USUARIO
      ]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]];
			return false;
		}
	});
	print_r(json_encode($response));
},  $entidad."_update_nutrifit_access_token"); 

  // =================== CREATE AUTH URL =================== 
$router->map('GET', "$entidad/auth_url/", function () {
	global $client_nutrifit;
  $auth_url = $client_nutrifit->createAuthUrl();
  $response = ["response" => "success", "message" => "URL Generado", "auth_url" => $auth_url];
	print_r(json_encode($response));
}, $entidad . "_get_nutrifit_auth_url");

  // =================== FETCH ACCESS TOKEN WITH AUTH CODE =================== 
$router->map('GET', "$entidad/fetch_access_token_with_auth_code/", function () {
	global $client_nutrifit;
  $code = $_REQUEST["code"];
    $token = $client_nutrifit->fetchAccessTokenWithAuthCode($code);
    $client_nutrifit->setAccessToken($token);
    $response = ["response" => "success", "message" => "Token obtenido", "token" => $token];
	print_r(json_encode($response));
}, $entidad . "_get_nutrifit_fetch_access_token_with_auth_code");

// =============== UPDATE TOKEN ==================
	$router->map( 'GET', "$entidad/save_token/", function(){
		global $client_nutrifit, $database, $INSTANCIA, $response, $refresh_token, $access_token, $id;

		$refresh_token = $_REQUEST["refresh_token"];
		$access_token = $_REQUEST["access_token"];
		$id = $_REQUEST["id_user"];

		$response = ["response" => "success", "message" => "Dato(s) Insertado(s)", "at" => $access_token, "rt" => $refresh_token, "id" => $id];
		$data = array();
	$database->action(function($database) {
		global $INSTANCIA, $response, $refresh_token, $access_token, $id;
    $database->update('TBL_CUSTOM_NUTRIFIT_ENTRENADORES',
      [
		    "ACTIVE_ACCESS_TOKEN" => 1,
		    "ACCESS_TOKEN" => $access_token,
		    "REFRESH_TOKEN" => $refresh_token,
	    ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_USUARIO_PUBLICO" => $id
      ]);
      $response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]];
			return false;
		}
	});
		print_r(json_encode($response));
	}, $entidad."_nutrifit_save_token");

// =============== GENERATE ACCESS TOKEN ==================
	$router->map( 'GET', "$entidad/access_token_expired/", function(){
		global $client_nutrifit, $database, $INSTANCIA, $response, $access_token, $id;

		$access_token = $_REQUEST["access_token"];
		$id = $_REQUEST["id_entrenador"];

		$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
	$database->action(function($database) {
		global $client_nutrifit, $INSTANCIA, $response, $access_token, $id;
    $token = $database->get('TBL_CUSTOM_NUTRIFIT_ENTRENADORES',
      [
		    "REFRESH_TOKEN",
	    ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $id
      ]);
      if ($client_nutrifit->isAccessTokenExpired()) {
        $new_token = $client_nutrifit->fetchAccessTokenWithRefreshToken($token['REFRESH_TOKEN']);
      }else{
        $new_token['access_token'] = $access_token;
      }
      $database->update('TBL_CUSTOM_NUTRIFIT_ENTRENADORES',
      [
		    "ACCESS_TOKEN" => $new_token['access_token'],
	    ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $id
      ]);
      $response = ["response" => "success", "message" => "Dato(s) Insertado(s)", "new_token" => $new_token];
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]];
			return false;
		}
	});
		print_r(json_encode($response));
	}, $entidad."_nutrifit_access_token_expired2");
  
// =================== GET CONSULTAS BY ID || PAQUETE =================== 
$router->map('GET', "$entidad/paquete/consultas_by_id/", function() {
    global $INSTANCIA, $database;
    $response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
    $data = $database->query("SELECT *
      FROM TBL_CUSTOM_NUTRIFIT_CONSULTAS
      WHERE ID_INSTANCIA = :instancia
      AND CUPON IS NOT NULL
      AND ID_CLIENTE = :id",
    [
      ":instancia" => $INSTANCIA,
      ":id" => $_REQUEST["id"]
    ])->fetchAll(PDO::FETCH_ASSOC);
    $response["data"] = $data;
    print_r(json_encode($response));
}, $entidad."_get_nutrifit_paquete_consultas_by_id");

// =================== GET RESERVACION BY ID =================== 
$router->map('GET', "$entidad/reservacion/by_id/", function() {
    global $INSTANCIA, $database;
    $IDS = $_REQUEST["id"];
    $ARR_IDS = explode("_", $IDS);
    $response = ["response" => "success", "message" => 'Datos obtenidos', "data" => []];
    
    // Generar una cadena con marcadores de posición para los IDs en el arreglo
    $placeholders = implode(",", array_fill(0, count($ARR_IDS), "?"));
    
    // Preparar los valores para la consulta
    $values = array_merge([$INSTANCIA], $ARR_IDS);
    
    $data = $database->query("SELECT A.*, B.NOMBRE as NOMBRE_CLIENTE, C.NOMBRE as NOMBRE_ENTRENADOR, C.EMAIL as EMAIL_ENTRENADOR
      FROM TBL_CUSTOM_NUTRIFIT_CONSULTAS A
      LEFT JOIN TBL_CUSTOM_NUTRIFIT_CLIENTES B ON A.ID_CLIENTE = B.ID AND A.ID_INSTANCIA = B.ID_INSTANCIA
      LEFT JOIN TBL_CUSTOM_NUTRIFIT_ENTRENADORES C ON A.ID_ENTRENADOR = C.ID AND A.ID_INSTANCIA = C.ID_INSTANCIA
      WHERE A.ID_INSTANCIA = $INSTANCIA AND A.ID IN ($placeholders)",
      $values)->fetchAll(PDO::FETCH_ASSOC);
    
    $response["data"] = $data;
    print_r(json_encode($response));
}, $entidad."_get_nutrifit_reservacion_by_id");

// =================== UPDATE STATUS CONSULTA =================== 
$router->map('GET', "$entidad/update_status_consulta/", function(){
	global $database, $INSTANCIA, $data, $response;
  $STATUS = $_REQUEST["status"];
  $IDS = $_REQUEST["id"];
  $ARR_IDS = explode("_", $IDS);
  if($STATUS === "rechazado") $STATUS = "pago ".$STATUS;
  if($STATUS === "pendiente") $STATUS = "pago ".$STATUS;
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];

  foreach ($ARR_IDS as $ID) {
    $database->update('TBL_CUSTOM_NUTRIFIT_CONSULTAS',
      [
        "STATUS" => $STATUS,
      ],
      [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID" => $ID
      ]);
  }
  if ($database->error()[1] > 0) {
    $response = ["response"=>"error", "error"=>$database->error()[2]];
    return false;
  }
	print_r(json_encode($response));
},  $entidad."_update_nutrifit_status_consulta"); 

// =================== UPDATE STATUS CONSULTA WITH CUPON =================== 
$router->map('GET', "$entidad/cupon/update_status_consulta/", function(){
	global $database, $INSTANCIA, $data, $response;
  $STATUS = $_REQUEST["status"];
  $CUPON = $_REQUEST["cupon"];
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)", "a" => "cupn", "sd0" => $CUPON];

  $database->update('TBL_CUSTOM_NUTRIFIT_CONSULTAS',
    [
      "STATUS" => $STATUS,
    ],
    [
      "ID_INSTANCIA" => $INSTANCIA,
      "CUPON" => $CUPON
    ]);
  if ($database->error()[1] > 0) {
    $response = ["response"=>"error", "error"=>$database->error()[2]];
    return false;
  }
	print_r(json_encode($response));
},  $entidad."_update_nutrifit_cupon_status_consulta"); 

// =================== GET CANJEAR RESERVACION CON CUPON =================== 
$router->map('POST', "$entidad/paquete/canjear_with_cupon/", function(){
	global $database, $INSTANCIA, $data, $response;
	$json = file_get_contents("php://input"); 
	$data = json_decode($json);
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
  $CUPON_CANJEADO = "Canjeado";
  $database->update('TBL_CUSTOM_NUTRIFIT_CONSULTAS',
    [
      "ID_ENTRENADOR" => $data->ID_ENTRENADOR,
      "FECHA" => $data->FECHA,
      "COSTO" => $data->COSTO_CITA,
      "HORARIO" => $data->HORARIO,
      "EMAIL_ENTRENADOR" => $data->EMAIL_ENTRENADOR,
      "CUPON" => $CUPON_CANJEADO,
    ],
    [
      "ID_INSTANCIA" => $INSTANCIA,
      "CUPON" => $data->CUPON
    ]);
  if ($database->error()[1] > 0) {
    $response = ["response"=>"error", "error"=>$database->error()[2]];
    return false;
  }
	print_r(json_encode($response));
},  $entidad."_get_nutrifit_paquete_canjear_with_cupon");

?>