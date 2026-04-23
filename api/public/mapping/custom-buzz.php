
<?php
// =============== RUTA DE SERVICIOS ==================

$entidad = "public/buzzmexico";

// =============== GET SINGLE USUARIO ==================
$get_usuario_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_USUARIOS");
$get_usuario_buzz->columns =  ["ID", "ID_INSTANCIA", "EMPRESA_ID", "NOMBRE", "PERMALINK", "PERMALINK_PROFILE", "EMAIL", "EMAIL_2", "EMPRESA","PUESTO", "FOTO", "FOTO_PROFILE", "LOGO_EMPRESA", "TELEFONO", "TELEFONO_2","FECHA_NACIMIENTO", "PAGINA_WEB","FECHA_CREACION", "FECHA_ACTUALIZACION", "USUARIO_CREACION", "USUARIO_ACTUALIZACION", "COLOR", "FONDO", "FONDO_PROFILE", "CONTACTAME", "VERIFICADO", "AVISO_PRIVACIDAD", "TIPO","CUSTOMER_STRIPE_ID", "BOTON_CUSTOM", "VIEWS", "PERMALINK_REFIERE", "MESES_GRATIS", "PRIMER_PAGO","URL_REDIRECCION", "TAMANO_LOGO", "PASSWORD_PERFIL", "PRIMER_UPDATE_FOTO", "BOTON_CONTACTAME", "FOTO_PRESENTACION_ACTIVA", "PORTADA_PRESENTACION_ACTIVA", "REDES_ACTIVAS", "FOTO_PUBLICO_ACTIVA", "PORTADA_PUBLICO_ACTIVA", "HABILITAR_PERFIL_PUBLICO", "CUSTOM_SAVE_CONTACT", "HASHTAGS_USUARIO", "ACTIVO"];
// CONDICIONAL APLICACBLE AL TRAER INFO DE BUZZ CARD O PROFILE
$where_op = $_REQUEST["from_cp"] ? ["ACTIVO" => 1] : [];
if(is_numeric($_REQUEST ["usuario"])) {
	$get_usuario_buzz->where = array_merge(["ID" => $_REQUEST["usuario"],"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1], $where_op);
}
else {
	if($_REQUEST["vista"] == "profile") {
		$get_usuario_buzz->where = array_merge(["PERMALINK_PROFILE" => $_REQUEST["usuario"],"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1], $where_op);
	}else {
		$get_usuario_buzz->where = array_merge(["PERMALINK" => $_REQUEST["usuario"],"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1], $where_op);

	}
}

$router->map('GET', "$entidad/usuario/", function(){
	global $get_usuario_buzz;
	$response = $get_usuario_buzz -> execute();
	print_r(json_encode($response));
},  $entidad."_get_usuario_buzz");

// =============== GET EMPRESA ==================
//Se obetienen los datos de la empresa en caso de que el usuario pertenezca a alguna
$user_response = $get_usuario_buzz->execute(); 
$empresa_id = null;
if(isset($user_response['data']['EMPRESA_ID'])) {
    $empresa_id = $user_response['data']['EMPRESA_ID'];
}
$get_empresa_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_EMPRESAS");
$get_empresa_buzz->columns = [
    "ID",
    "ID_INSTANCIA", 
    "NOMBRE", 
    "PERMALINK", 
    "HASHTAG",
    "LOGO_FORMULARIO", 
    "COLOR", 
    "COLORES_DEGRADADO",
	"TAMANO_LOGO",
	"TAMANO_LOGO_EMPRESA"
];
if($empresa_id !== null) {
    $get_empresa_buzz->where = ["ID" => $empresa_id]; 
    $router->map('GET', "$entidad/empresa/", function() use ($get_empresa_buzz){
        $response = $get_empresa_buzz->execute();
        print_r(json_encode($response));
    }, "_get_empresa_buzz");
}

// =============== INSERT USUARIO ==================
$router->map('POST', "$entidad/usuario/", function(){
	global $database, $INSTANCIA, $usuario, $response;
	$json = file_get_contents("php://input"); 
	$usuario = json_decode($json);
	$response = ["response" => "success", "message" => "Dato(s) Insertado(s)"];
		// Validaciones
	$where = ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $usuario->EMAIL, "ARCHIVADO[!]" => 1];
	if($database->has("TBL_CUSTOM_BUZZ_USUARIOS",$where)) {
		$response = ["response" => "error", "message" => "Ya existe un usuario registrado con ese email"];
		print_r(json_encode($response));
		die();
	}
	$validation = (preg_match('/[A-Z]+/', $usuario->PASSWORD) && preg_match('/[\d]+/', $usuario->PASSWORD) && strlen($usuario->PASSWORD) >= 8);
	if (!$validation) {
		$response = ["response" =>	"error", "message" => "Password no cumple los parámetros de seguridad"];
		print(json_encode($response));
		die();
	}
	$database->action(function($database) {
		global $INSTANCIA, $usuario, $response;
		$permalink = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", ["ID", "PERMALINK"], ["ID_INSTANCIA" => $INSTANCIA, "PERMALINK" => $usuario->PERMALINK]);
		if($permalink["ID"]) {
			$usuario->PERMALINK = $usuario->PERMALINK . "-" . (intval($permalink["ID"]) + 1);
		}
		$permalink_profile = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", ["ID", "PERMALINK_PROFILE"], ["ID_INSTANCIA" => $INSTANCIA, "PERMALINK_PROFILE" => $usuario->PERMALINK_PROFILE]);
		if($permalink_profile["ID"]) {
			$usuario->PERMALINK_PROFILE = $usuario->PERMALINK_PROFILE . "-" . (intval($permalink_profile["ID"]) + 1);
		}
		$database->insert("TBL_CUSTOM_BUZZ_USUARIOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $usuario->NOMBRE,
				"PERMALINK" => $usuario->PERMALINK,
				"PERMALINK_PROFILE" => $usuario->PERMALINK_PROFILE,
				"EMAIL" => $usuario->EMAIL,
				"PERMALINK_REFIERE" => $usuario->PERMALINK_REFIERE,
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]];
			return false;
		}
		$password = password_hash($usuario->PASSWORD, PASSWORD_DEFAULT);
		$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $usuario->NOMBRE,
				"USUARIO" => $usuario->NOMBRE,
				"EMAIL" => $usuario->EMAIL,
				"PASSWORD" => $password,
				"ACTIVO" => 1
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]];
			return false;
		}

	});
	print_r(json_encode($response));
},  $entidad."_insert_usuario_buzz"); 


// =============== CUSTOM ==================
$get_custom_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_CONFIGURACION");
$get_custom_buzz->columns =  [ "ID_INSTANCIA", "GIF"];
$get_custom_buzz->where = ["ID_INSTANCIA" => $INSTANCIA];


$router->map('GET', "$entidad/custom/", function(){
	global $get_custom_buzz;
	$response = $get_custom_buzz -> execute();
	print_r(json_encode($response));
},  $entidad."_get_custom_buzz"); 

// =============== GET REDES SOCIALES FROM USER ==================
$get_redes_sociales_from_usuario = new GetDBOperation("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES");
$get_redes_sociales_from_usuario->join = ["[><]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO"=>"ID"], "[><]TBL_CUSTOM_BUZZ_REDES_SOCIALES" => ["ID_RED_SOCIAL" => "ID"]];
$get_redes_sociales_from_usuario->columns =  ["TBL_CUSTOM_BUZZ_REDES_SOCIALES.NOMBRE(NOMBRE_RED_SOCIAL)","ICONO","LINK","ORDEN", "PERMISO_EDICION",'TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES.ID_RED_SOCIAL', 'TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES.ID'];
if(is_numeric($_REQUEST ["usuario"])) {
	$get_redes_sociales_from_usuario->where = ["TBL_CUSTOM_BUZZ_USUARIOS.ID" => $_REQUEST["usuario"],"LIMIT" => 4,"TBL_CUSTOM_BUZZ_USUARIOS.ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "ORDER" => "ORDEN"];
}
else {
	$get_redes_sociales_from_usuario->where = ["TBL_CUSTOM_BUZZ_USUARIOS.PERMALINK" => $_REQUEST["usuario"],"LIMIT" => 4,"TBL_CUSTOM_BUZZ_USUARIOS.ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "ORDER" => "ORDEN"];
}
$router->map('GET', "$entidad/redessociales/from/usuario/", function(){
	global $get_redes_sociales_from_usuario;
	$response = $get_redes_sociales_from_usuario -> execute();
	print_r(json_encode($response));
},  $entidad."_get_redes_sociales_from_usuario");


// ================  GET ALL REDES SOCIALES ================= 

$router->map( 'GET', "$entidad/redessocialeslinks/", function(){
	global $database, $INSTANCIA;
	$response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];

	$where = ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO"=> $_REQUEST["id"]];
	
	$datos = $database->select("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", ["ID_RED_SOCIAL", "LINK","ORDEN", "ID"], $where);
	
//	var_dump($datos);

	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$redes=count($datos);

	if ($redes == 0){
	  	$response["validacion"]=false;
	}else{
		$response["data"]=$datos;
		$response["validacion"]=true;
	}
				
	print_r(json_encode($response));

}, $entidad."get_redessocialeslinks");


// ================  GET ALL REDES SOCIALES BY EMPRESA ================= 
$router->map( 'GET', "$entidad/redessocialeslinks_empresa/", function(){
	global $database, $INSTANCIA;

	$response = [
		"response"=>"success",
		"message"=>"Datos obtenidos",
		"data" => []
	];
	
	$datos = $database->select(
		"TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", 
		[
			"ID_RED_SOCIAL",
			"LINK",
			"ORDEN",
			"ID"
		],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"EMPRESA_ID"=> $_REQUEST["id"]
		]
	);

	if ( $database->error()[1] > 0) {
		$response = [
			"response"=>"error",
			"message"=>$database->error()[2]
		];

		print_r(json_encode($response));
		die();
	}

	$redes = count( $datos );

	if ($redes == 0){
		$response["validacion"] = false;
	}else{
		$response["data"] = $datos;
		$response["validacion"] = true;
	}
				
	print_r(json_encode($response));

}, $entidad."get_redessocialeslinks_empresa");

// ================ GET ALL MOSAICOS================
$get_mosaico_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_MOSAICOS");
$get_mosaico_buzz->columns = ["ID","ID_USUARIO","TIPO","LINK","TITULO","MENSAJE","IMAGEN","TELEFONO","CARRUSEL_IMAGENES","OCULTO","TEXTO","REDES_SOCIALES", "FECHA_INICIO", "FECHA_FIN", "MOSTRAR","CLICS_MOSAICO"];
$get_mosaico_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $_REQUEST['id'],"ORDER"=>"ORDEN"]; 
$router->map( 'GET', "$entidad/mosaicos/", function(){
	global $get_mosaico_buzz;
	$response = $get_mosaico_buzz->execute();
	print_r(json_encode($response)); 
}, $entidad."get_mosaico_buzz");



// =============== GET PERMALINK USER BY EMAIL ==================
$get_usuario_buzz_by_email = new GetByDBOperation("TBL_CUSTOM_BUZZ_USUARIOS");
$get_usuario_buzz_by_email->columns =  ["ID", "ID_INSTANCIA", "PERMALINK", "EMAIL"];
$get_usuario_buzz_by_email->where = ["EMAIL" => $_REQUEST["email"],"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1];

$router->map('GET', "$entidad/usuario/byemail/", function() {
	global $get_usuario_buzz_by_email;
	$response = $get_usuario_buzz_by_email -> execute();
	print_r(json_encode($response));


},$entidad."get_usuario_by_email");

// ================  GET ALL REDES SOCIALES ================= 
$get_redes_sociales_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_REDES_SOCIALES");
$get_redes_sociales_buzz->columns = ["ID","NOMBRE","ICONO","DOMINIO"];
$get_redes_sociales_buzz->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map( 'GET', "$entidad/redessociales/", function(){
	global $get_redes_sociales_buzz, $INSTANCIA, $database;
	$tipo = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", "TIPO", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["usuario"]]);
	if($tipo && $tipo != "premium") {
		$get_redes_sociales_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "PREMIUM" => 0];
	}
	$response = $get_redes_sociales_buzz->execute();
	print_r(json_encode($response)); 
}, $entidad."get_redes_sociales_buzz");

// ================ INSERT RED USUARIO=================	
$router->map('POST', "$entidad/redes_usuario/", function() {
    global $INSTANCIA, $database;

    $json = file_get_contents("php://input"); 
    $red_social = json_decode($json);

    // Verificación de que no se exceda el número máximo de redes sociales (4)
    $numberOfRegisteredNetworks = $database->count("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", ["ID_USUARIO" => $_REQUEST['usuario_id']]);

    if ($numberOfRegisteredNetworks >= 4) {
        echo json_encode(["response" => "error", "message" => "No se pueden agregar más redes sociales"]);
        return;
    }

    // Validación de duplicados: Verificar si ya existe una red con el mismo ID_RED_SOCIAL y LINK
    $red_existente = $database->get("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", 
        "ID",
        [
            "ID_USUARIO" => $_REQUEST['usuario_id'],
            "ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
            "LINK" => $red_social->LINK,
            "ID_INSTANCIA" => $INSTANCIA
        ]
    );

    if ($red_existente) {
        $response = [
            "response" => "warning", 
            "message" => "Esta red social ya está registrada",
            "data" => ["ID" => $red_existente]
        ];
        print_r(json_encode($response));
        return;
    }

    // Inserción de una nueva red social
    $data = $database->insert('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES', [
        "ID_INSTANCIA" => $INSTANCIA,
        "EMPRESA_ID" => isset($red_social->ID_EMPRESA) ? $red_social->ID_EMPRESA : null,
		"ID_USUARIO" => $_REQUEST['usuario_id'],  
        "ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
        "LINK" => $red_social->LINK,
        "ORDEN" => $red_social->ORDEN,
    ]);

    // Manejo de errores en la inserción de redes sociales
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    $id_insertado = $database->id();
    $response = [
        "response" => "success", 
        "message" => "Se ha agregado la nueva red social",
        "data" => ["ID" => $id_insertado]
    ];
    print_r(json_encode($response));

}, $entidad."insert_redes_usuario");


// ================ UPDATE RED USUARIO=================	
$router->map('PUT', "$entidad/redes_usuario/", function() {
    global $INSTANCIA, $database;

    $json = file_get_contents("php://input"); 
    $red_social = json_decode($json);

    // Validación de que se haya proporcionado un ID de red social válido
    if (!isset($_REQUEST['red_id']) || empty($_REQUEST['red_id'])) {
        echo json_encode(["response" => "error", "message" => "No se ha proporcionado un ID de red válido"]);
        return;
    }

    // Actualización de la red social
    $data = $database->update('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES', [
        "ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
        "LINK" => $red_social->LINK,
        "ORDEN" => $red_social->ORDEN
    ], [
        "ID" => $_REQUEST['red_id']
    ]);

    // Manejo de errores en la actualización de redes sociales
    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "message" => $database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    $response = ["response" => "success", "message" => "Se ha actualizado la red de empresa"];
    $response["data"] = $data->rowCount();
    print_r(json_encode($response));

}, $entidad."update_redes_usuario");


// ================ DELETE RED USUARIO=================
$router->map('DELETE', "$entidad/redes_usuario/", function() {
	global  $INSTANCIA, $database;

	$response = ["response" => "success", "message" => "Se ha eliminado la red de usuario"];

	$red_id = isset($_GET['red_id']) ? $_GET['red_id'] : null;

	if (!$red_id) {
		http_response_code(400);
		$response = ["response" => "error", "message" => "Falta el parámetro red_id"];
		print_r(json_encode($response));
		die();
	}

	$data= $database->delete(
		'TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES',
		[
			"ID" => $red_id, 
			"ID_INSTANCIA" => $INSTANCIA
		]
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	if($data->rowCount() === 0){
		http_response_code(404);
		$response = [
            "response" => "error",
            "message" => "Red social no encontrada",
            // "count_after_deletion" => $count,
            // "log" => $log_message,
            "data_sent" => [
                "ID" => $_REQUEST['red_id'],
                "ID_INSTANCIA" => $INSTANCIA
            ]
        ];
	}else{
		// Si hubo celdas afectadas manda mensaje de exitoso,
        $response = [
            "response" => "success",
            "message" => "Social Red deleted successfully.",
            "data_sent" => [
                "ID" => $_REQUEST['red_id'],
                "ID_INSTANCIA" => $INSTANCIA,
                "CELDAS_AFECTADAS" =>$data->rowCount(),
            ]
        ];
	}
    print_r(json_encode($response));
    die();

}, $entidad."delete_redes_usuario");

// ================ UPDATE USUARIO =================
$router->map( 'PUT', "$entidad/usuario/", function() {
	global  $INSTANCIA, $database, $response, $to_update, $to_update_public, $usuario, $email;
	$response = ["response"=>"success", "message"=>"Se ha Actualizado el Usuario", "id"=> 0];

	$json = file_get_contents("php://input"); 
	$usuario = json_decode($json);

		// Corroborar que no exista usuario con mismo PERMALINK_PROFILE
	if($usuario->PERMALINK_PROFILE && $database->has("TBL_CUSTOM_BUZZ_USUARIOS",[
		"PERMALINK_PROFILE" => $usuario->PERMALINK_PROFILE, 
		"ID_INSTANCIA" => $INSTANCIA,
		"ID[!]" => $usuario->ID,
		"ARCHIVADO" => 1,
	])) {
		$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Usuario", "id"=>0];
		print_r(json_encode($response));
		die();
	}
	
	$us = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", ["TIPO", "EMAIL"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $usuario->ID]);
	$tipo = $us["TIPO"];
	$email = $us["EMAIL"];
	$to_update = [];
	$to_update_public = [];
	switch ($usuario->SECCION) {
		case 'configuracion-perfil':
		$to_update = [
			"NOMBRE" => $usuario->NOMBRE,
			"PUESTO" => $usuario->PUESTO,
			"COLOR" => $usuario->COLOR,
			"HABILITAR_PERFIL_PUBLICO" => $usuario->HABILITAR_PERFIL_PUBLICO
		];
		$to_update_public = [
			"NOMBRE" => $usuario->NOMBRE,
		];
		break;
		case 'buzz-redes':
		$to_update = [
			"CONTACTAME" => $usuario->CONTACTAME
		];
		break;
		case 'buzz-redireccion':
		$to_update = [
			"URL_REDIRECCION" => $usuario->URL_REDIRECCION
		];
		break;
		case 'buzz-card':
		if($usuario->PRIMER_UPDATE_FOTO == "0"){
			if($tipo == "premium") {
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"FONDO" => $usuario->FONDO,
					"CONTACTAME" => $usuario->CONTACTAME,
					"URL_REDIRECCION" => $usuario->URL_REDIRECCION,
					"FOTO_PROFILE" => $usuario->FOTO_PROFILE,
					"PRIMER_UPDATE_FOTO" => 0
				];
			}
			else {
				$contactame = json_decode($usuario->CONTACTAME);
				$contactame->tipo == "whatsapp";
				$contactame->saludo_contacto = "Hola, te contacto a través de tu BUZZ card.";
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"CONTACTAME" => json_encode($contactame),
					"URL_REDIRECCION" => $usuario->URL_REDIRECCION,
					"FOTO_PROFILE" => $usuario->FOTO_PROFILE,
					"PRIMER_UPDATE_FOTO" => 0
				];
			}
		}else if($usuario->PRIMER_UPDATE_FOTO == "ya cambiado"){
			if($tipo == "premium") {
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"FONDO" => $usuario->FONDO,
					"CONTACTAME" => $usuario->CONTACTAME,
					"URL_REDIRECCION" => $usuario->URL_REDIRECCION,
					"PRIMER_UPDATE_FOTO" => 0
				];
			}
			else {
				$contactame = json_decode($usuario->CONTACTAME);
				$contactame->tipo == "whatsapp";
				$contactame->saludo_contacto = "Hola, te contacto a través de tu BUZZ card.";
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"CONTACTAME" => json_encode($contactame),
					"URL_REDIRECCION" => $usuario->URL_REDIRECCION,
					"PRIMER_UPDATE_FOTO" => 0
				];
			}
		}else{
			if($tipo == "premium") {
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"FONDO" => $usuario->FONDO,
					"CONTACTAME" => $usuario->CONTACTAME,
					"URL_REDIRECCION" => $usuario->URL_REDIRECCION,
				];
			}
			else {
				$contactame = json_decode($usuario->CONTACTAME);
				$contactame->tipo == "whatsapp";
				$contactame->saludo_contacto = "Hola, te contacto a través de tu BUZZ card.";
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"CONTACTAME" => json_encode($contactame),
					"URL_REDIRECCION" => $usuario->URL_REDIRECCION,
				];
			}
		}
		break;
		
		case 'buzz-private':
		if($usuario->PRIMER_UPDATE_FOTO == "0"){
			if($tipo == "premium") {
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"FONDO" => $usuario->FONDO,
					"COLOR" => $usuario->COLOR,
					"NOMBRE" => $usuario->NOMBRE,
					"PUESTO" => $usuario->PUESTO,
					"HABILITAR_PERFIL_PUBLICO" => $usuario->HABILITAR_PERFIL_PUBLICO,
					"FOTO_PROFILE" => $usuario->FOTO_PROFILE,
					"PRIMER_UPDATE_FOTO" => 0
				];
			}
			else {
				$contactame = json_decode($usuario->CONTACTAME);
				$contactame->tipo == "whatsapp";
				$contactame->saludo_contacto = "Hola, te contacto a través de tu BUZZ card.";
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"COLOR" => $usuario->COLOR,
					"NOMBRE" => $usuario->NOMBRE,
					"PUESTO" => $usuario->PUESTO,
					"FOTO_PROFILE" => $usuario->FOTO_PROFILE,
					"PRIMER_UPDATE_FOTO" => 0
				];
			}
		}else if($usuario->PRIMER_UPDATE_FOTO == "ya cambiado"){
			if($tipo == "premium") {
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"FONDO" => $usuario->FONDO,
					"COLOR" => $usuario->COLOR,
					"NOMBRE" => $usuario->NOMBRE,
					"PUESTO" => $usuario->PUESTO,
					"HABILITAR_PERFIL_PUBLICO" => $usuario->HABILITAR_PERFIL_PUBLICO,
					"PRIMER_UPDATE_FOTO" => 0
				];
			}
			else {
				$contactame = json_decode($usuario->CONTACTAME);
				$contactame->tipo == "whatsapp";
				$contactame->saludo_contacto = "Hola, te contacto a través de tu BUZZ card.";
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"COLOR" => $usuario->COLOR,
					"NOMBRE" => $usuario->NOMBRE,
					"PUESTO" => $usuario->PUESTO,
					"HABILITAR_PERFIL_PUBLICO" => $usuario->HABILITAR_PERFIL_PUBLICO,
					"PRIMER_UPDATE_FOTO" => 0
				];
			}
		}else{
			if($tipo == "premium") {
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"FONDO" => $usuario->FONDO,
					"COLOR" => $usuario->COLOR,
					"NOMBRE" => $usuario->NOMBRE,
					"PUESTO" => $usuario->PUESTO,
					"HABILITAR_PERFIL_PUBLICO" => $usuario->HABILITAR_PERFIL_PUBLICO
				];
			}
			else {
				$contactame = json_decode($usuario->CONTACTAME);
				$contactame->tipo == "whatsapp";
				$contactame->saludo_contacto = "Hola, te contacto a través de tu BUZZ card.";
				$to_update = [
					"FOTO" => $usuario->FOTO,
					"COLOR" => $usuario->COLOR,
					"NOMBRE" => $usuario->NOMBRE,
					"PUESTO" => $usuario->PUESTO,
					"HABILITAR_PERFIL_PUBLICO" => $usuario->HABILITAR_PERFIL_PUBLICO
				];
			}
		}
		break;
		case 'tarjeta-contacto':
		$to_update = [
			"TELEFONO" => $usuario->TELEFONO,
			"EMAIL_2" => $usuario->EMAIL_2,
			"EMPRESA" => $usuario->EMPRESA,
			"TELEFONO_2" => $usuario->TELEFONO_2,
			"FECHA_NACIMIENTO" => $usuario->FECHA_NACIMIENTO,
			"PAGINA_WEB" => $usuario->PAGINA_WEB,
			"CUSTOM_SAVE_CONTACT" => $usuario->CUSTOM_SAVE_CONTACT	
		];

		$to_update_public = [
			"TELEFONO" => $usuario->TELEFONO,
		];
		break;
		case 'buzz-profile':
		$to_update = [
			"PERMALINK_PROFILE" => $usuario->PERMALINK_PROFILE,
			"FOTO_PROFILE" => $usuario->FOTO_PROFILE,
			"FONDO_PROFILE" => $usuario->FONDO_PROFILE,
			"PASSWORD_PERFIL" => $usuario->PASSWORD_PERFIL,
			"BOTON_CONTACTAME" => $usuario->BOTON_CONTACTAME,
		];
		$to_update_public = [
			"USUARIO" => $usuario->PERMALINK_PROFILE,
		];
		break;
		default:
		$response = ["response"=>"error", "message"=>"No se encontro una opción"];
		print_r(json_encode($response));
		die();
		break;
	}			
	$database->action(function($database) {
		global  $INSTANCIA, $response, $to_update, $to_update_public, $usuario, $email;
		$database->update("TBL_CUSTOM_BUZZ_USUARIOS", $to_update, ["ID_INSTANCIA"=>$INSTANCIA, "ID"=>$usuario->ID, "ARCHIVADO"=>1]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
			return false;
		}
		if(count($to_update_public) > 0) {
			$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", $to_update_public, ["ID_INSTANCIA" => $INSTANCIA, "EMAIL" => $email]);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message" => "No se actualizaron registro(s)", "error"=>$database->error()[2]];
				return false;
			}
		}
	});
	print_r(json_encode($response));
}, $entidad."_update_usuario");

// ================ UDATE USUARIO WITHOUT OPTION ================
$router->map( 'PUT', "$entidad/usuario/sin_opcion/", function() {
	global  $INSTANCIA, $database, $response, $usuario, $stripe_buzz;
	$response = ["response"=>"success", "message"=>"Se ha actualizado el Usuario", "id"=> 0];

	$json = file_get_contents("php://input"); 
	$usuario = json_decode($json);
	
	// Validaciones
	if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["PERMALINK" => $usuario->PERMALINK, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $usuario->ID, "ARCHIVADO" => 1])) {
		$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Permalink", "id"=>0];
		print_r(json_encode($response));
		die();
	}
	if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["PERMALINK_PROFILE" => $usuario->PERMALINK_PROFILE, "ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $usuario->ID, "ARCHIVADO" => 1])) {
		$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Usuario", "id"=>0];
		print_r(json_encode($response));
		die();
	}
	if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["EMAIL" => $usuario->EMAIL,"ID_INSTANCIA" => $INSTANCIA, "ID[!]" => $usuario->ID, "ARCHIVADO" => 1])) {
		$response = ["response"=>"warning", "message"=>"Ya existe un registro con ese Email", "id"=>0];
		print_r(json_encode($response));
		die();
	}

	$usuario_tipo_anterior = $database->get(
		"TBL_CUSTOM_BUZZ_USUARIOS",
		"TIPO",
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ID" => $usuario->ID
		]
	);

	if ( $usuario_tipo_anterior != $usuario->TIPO && $usuario->TIPO == "freemium" ) {
		$id_suscripcion_stripe = $database->get(
			"TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES",
			"ID_SUSCRIPCION_STRIPE",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO" => $usuario->ID,
				"STATUS" => "activa"
			]
		);

		if($id_suscripcion_stripe) {
			$database->update(
				"TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES",
				[
					"STATUS" => "congelada"
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $usuario->ID,
					"STATUS" => "activa"
				]
			);
			$stripe_buzz->subscriptions->cancel($id_suscripcion_stripe, []);
		}
	}

	$database->action(function($database) {
		global  $INSTANCIA, $USUARIO, $response, $usuario;
		$old_email = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", "EMAIL", ["ID_INSTANCIA"=>$INSTANCIA, "ID"=>$usuario->ID]);
		$database->update("TBL_CUSTOM_BUZZ_USUARIOS",
			[
				"NOMBRE" => $usuario->NOMBRE,
				"PERMALINK" => $usuario->PERMALINK,
				"PERMALINK_PROFILE" => $usuario->PERMALINK_PROFILE,
				"EMAIL" => $usuario->EMAIL,
				"EMAIL_2" => $usuario->EMAIL_2,
				"EMPRESA" => $usuario->EMPRESA,
				"PUESTO" => $usuario->PUESTO,
				"HASHTAGS_USUARIO" => $usuario->HASHTAGS_USUARIO,
				"FOTO" => $usuario->FOTO,
				"FOTO_PROFILE" => $usuario->FOTO_PROFILE,
				"LOGO_EMPRESA" => $usuario->LOGO_EMPRESA,
				"TELEFONO" => $usuario->TELEFONO,
				"TELEFONO_2" => $usuario->TELEFONO_2,
				"FECHA_NACIMIENTO" => $usuario->FECHA_NACIMIENTO,
				"PAGINA_WEB" => $usuario->PAGINA_WEB,
				"ACTIVO" => $usuario->ACTIVO,
				"VERIFICADO" => $usuario->VERIFICADO,
				"COLOR" => $usuario->COLOR,
				"FONDO" => $usuario->FONDO,
				"FONDO_PROFILE" => $usuario->FONDO_PROFILE,
				"CONTACTAME" => $usuario->CONTACTAME,
				"TIPO" => $usuario->TIPO,
				"BOTON_CUSTOM" => $usuario->BOTON_CUSTOM,
				"PRIMER_PAGO" => $usuario->PRIMER_PAGO,
				"USUARIO_ACTUALIZACION" => $USUARIO,
				"URL_REDIRECCION" => $usuario->URL_REDIRECCION,
				"TAMANO_LOGO" => $usuario->TAMANO_LOGO,
				"PASSWORD_PERFIL" => $usuario->PASSWORD_PERFIL,
				"HABILITAR_PERFIL_PUBLICO" => $usuario->HABILITAR_PERFIL_PUBLICO,
				"CUSTOM_SAVE_CONTACT" => $usuario->CUSTOM_SAVE_CONTACT
			],
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"ID"=>$usuario->ID
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			return false;
		}
		$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
			[
				"NOMBRE" => $usuario->NOMBRE,
				"USUARIO" => $usuario->PERMALINK_PROFILE,
				"EMAIL" => $usuario->EMAIL,
				"TELEFONO" => $usuario->TELEFONO,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"EMAIL" => $old_email
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			return false;
		}
	});
	print_r(json_encode($response));

}, $entidad."_update_usuario_sin_opcion");

// ================ UPDATE USUARIO AVISO_PRIVACIDAD =================
$router->map( 'PATCH', "$entidad/usuario/aviso_privacidad/", function() {
	global $database, $INSTANCIA;
	$database->update("TBL_CUSTOM_BUZZ_USUARIOS", ["AVISO_PRIVACIDAD" => 1], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST["usuario"]]);
	$response = ["response"=>"success", "message"=>"Se ha Actualizado el Usuario"];
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad."_update_usuario_aviso_privacidad");
// ================ INSERT MOSAICOS================
$router->map( 'POST', "$entidad/mosaicos/", function(){
	global  $INSTANCIA, $USUARIO, $database;
	$json 	= 	file_get_contents("php://input"); 
	$mosaico 	= 	json_decode($json);
	$redes = json_encode($mosaico->REDES_SOCIALES, 1);
	$carrusel = json_encode($mosaico->CARRUSEL, 1);

	$response = ["response"=>"success", "message"=>"Se ha creado la orden de compra"];


	$database->insert("TBL_CUSTOM_BUZZ_MOSAICOS", 
		[
			"EMPRESA_ID"=> $_REQUEST['empresa_id'],
			"ID_INSTANCIA" => $INSTANCIA,
			"TIPO" => $mosaico->TIPO,
			"ID_USUARIO" =>  $_REQUEST['usuario_id'],
			"LINK" => $mosaico->LINK,
			"REDES_SOCIALES"=>$redes,
			"ORDEN" => $mosaico->ORDEN,
			"IMAGEN" => $mosaico-> IMAGEN,
			"TELEFONO" => $mosaico-> TELEFONO,
			"CARRUSEL_IMAGENES" => $carrusel,
			"TITULO" => $mosaico->TITULO,
			"MENSAJE" => $mosaico->MENSAJE,
			"TEXTO" => $mosaico->TEXTO,
			"FECHA_INICIO" => $mosaico->FECHA_INICIO,
			"FECHA_FIN" => $mosaico->FECHA_FIN,
			"USUARIO_CREACION" => $USUARIO,
			"MOSTRAR" => $mosaico->MOSTRAR,
		]
	);
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}


	print_r(json_encode($response));

}, $entidad."_insert_mosaico");

// ================INSERT MOSAICOS EMPRESA ================
$router->map( 'POST', "$entidad/mosaicos_empresa/", function(){
	global $INSTANCIA, $USUARIO, $database;

	// Obtener los datos enviados en el cuerpo de la solicitud
	$json = file_get_contents("php://input"); 
	$mosaico = json_decode($json);
	$redes = json_encode($mosaico->REDES_SOCIALES, 1);
	$carrusel = json_encode($mosaico->CARRUSEL, 1);

	$response = ["response" => "success", "message" => "Se han creado los mosaicos para los usuarios de la empresa."];

	// Variables de entrada
	$empresa_id = $_REQUEST['empresa_id'];

	// ===================== OBTENER LOS USUARIOS DE LA EMPRESA =====================
	$usuariosEmpresa = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", "ID", [
		"EMPRESA_ID" => $empresa_id
	]);

	if (empty($usuariosEmpresa)) {
		// Si no hay usuarios asociados a la empresa, retornamos un error
		$response = ["response" => "error", "message" => "No se encontraron usuarios asociados a la empresa especificada."];
		print_r(json_encode($response));
		die();
	}

	// Iterar sobre cada usuario y crear un mosaico
	foreach ($usuariosEmpresa as $usuario_id) {
		$database->insert("TBL_CUSTOM_BUZZ_MOSAICOS", 
			[
				"EMPRESA_ID" => $empresa_id,
				"ID_INSTANCIA" => $INSTANCIA,
				"TIPO" => $mosaico->TIPO,
				"ID_USUARIO" => $usuario_id, // Se inserta el mosaico para cada usuario de la empresa
				"LINK" => $mosaico->LINK,
				"REDES_SOCIALES" => $redes,
				"ORDEN" => $mosaico->ORDEN,
				"IMAGEN" => $mosaico->IMAGEN,
				"TELEFONO" => $mosaico->TELEFONO,
				"CARRUSEL_IMAGENES" => $carrusel,
				"TITULO" => $mosaico->TITULO,
				"MENSAJE" => $mosaico->MENSAJE,
				"TEXTO" => $mosaico->TEXTO,
				"FECHA_INICIO" => $mosaico->FECHA_INICIO,
				"FECHA_FIN" => $mosaico->FECHA_FIN,
				"USUARIO_CREACION" => $USUARIO,
				"MOSTRAR" => $mosaico->MOSTRAR,
			]
		);

		// Comprobamos si hubo algún error durante la inserción
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}
	}

	// Si todo va bien, retornamos éxito
	print_r(json_encode($response));

}, $entidad."_insert_mosaico_empresa");

// ================ DELETE MOSAICO USUARIO=================
$router->map('DELETE', "$entidad/mosaico/", function() {
	global  $INSTANCIA, $database;

	$response = ["response" => "success", "message" => "Se ha eliminado el mosaico"];

	$data= $database->delete('TBL_CUSTOM_BUZZ_MOSAICOS',
		["ID" => $_REQUEST['mosaico_id'], "ID_INSTANCIA" => $INSTANCIA]);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	$response["data"] =$data->errorInfo();

	print_r(json_encode($response));

}, $entidad."delete_mosaico_usuario");

// ================ DELETE MOSAICO EMPRESA=================
$router->map('DELETE', "$entidad/mosaico_empresa/", function() {
	global  $INSTANCIA, $database;

	$response = ["response" => "success", "message" => "Se han eliminado los mosaicos"];

	// Recoge los datos enviados en la solicitud DELETE
	$id_instancia = $_REQUEST['ID_INSTANCIA'];
	$empresa_id = $_REQUEST['EMPRESA_ID'];
	$tipo = $_REQUEST['TIPO'];
	$link = $_REQUEST['LINK'];
	$titulo = $_REQUEST['TITULO'];
	$texto = $_REQUEST['TEXTO'];
	$redes_sociales = $_REQUEST['REDES_SOCIALES'];
	$imagen = $_REQUEST['IMAGEN'];
	$telefono = $_REQUEST['TELEFONO'];
	$mensaje = $_REQUEST['MENSAJE'];
	$carrusel_imagenes = $_REQUEST['CARRUSEL_IMAGENES'];

	// Crear la condición de eliminación dinámicamente
	$conditions = [];

	if (!empty($id_instancia)) {
		$conditions['ID_INSTANCIA'] = $id_instancia;
	}
	if (!empty($empresa_id)) {
		$conditions['EMPRESA_ID'] = $empresa_id;
	}
	if (!empty($tipo)) {
		$conditions['TIPO'] = $tipo;
	}
	if (!empty($link)) {
		$conditions['LINK'] = $link;
	}
	if (!empty($titulo)) {
		$conditions['TITULO'] = $titulo;
	}
	if (!empty($texto)) {
		$conditions['TEXTO'] = $texto;
	}
	if (!empty($redes_sociales)) {
		$conditions['REDES_SOCIALES'] = $redes_sociales;
	}
	if (!empty($imagen)) {
		$conditions['IMAGEN'] = $imagen;
	}
	if (!empty($telefono)) {
		$conditions['TELEFONO'] = $telefono;
	}
	if (!empty($mensaje)) {
		$conditions['MENSAJE'] = $mensaje;
	}
	if (!empty($carrusel_imagenes)) {
		$conditions['CARRUSEL_IMAGENES'] = $carrusel_imagenes;
	}

	// Solo intentar eliminar si hay alguna condición
	if (!empty($conditions)) {
		$data = $database->delete('TBL_CUSTOM_BUZZ_MOSAICOS', $conditions);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$response["data"] = $data->errorInfo();
	} else {
		$response = ["response" => "error", "message" => "No se proporcionaron datos suficientes para eliminar mosaicos"];
	}

	print_r(json_encode($response));
}, $entidad."delete_mosaico_empresa");



// ================ UPDATE MOSAICO USUARIO=================	
$router->map('PUT', "$entidad/mosaico/", function() {
	global  $INSTANCIA, $database,$USUARIO;

	$json = file_get_contents("php://input"); 
	$mosaico = json_decode($json);
	$redes = json_encode($mosaico->REDES_SOCIALES, 1);
	$carrusel = json_encode($mosaico->CARRUSEL, 1);

	$response = ["response" => "success", "message" => "Se ha actualizado el mosaico"];


	$data = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS',
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"TIPO" => $mosaico->TIPO,
			"LINK" => $mosaico->LINK,
			"REDES_SOCIALES"=>$redes,
			"ORDEN" => $mosaico->ORDEN,
			"OCULTO" => $mosaico->OCULTO,
			"IMAGEN" => $mosaico-> IMAGEN,
			"TELEFONO" => $mosaico->TELEFONO,
			"CARRUSEL_IMAGENES" => $carrusel,
			"TITULO" => $mosaico->TITULO,
			"MENSAJE" => $mosaico->MENSAJE,
			"TEXTO" => $mosaico->TEXTO,
			"FECHA_INICIO" => $mosaico->FECHA_INICIO,
			"FECHA_FIN" => $mosaico->FECHA_FIN,
			"USUARIO_ACTUALIZACION" => $USUARIO,
			"MOSTRAR" => $mosaico->MOSTRAR
		],
		["ID" => $_REQUEST['mosaico_id'], "ID_INSTANCIA" => $INSTANCIA]
	);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "message" => $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$response["data"] = $data->rowCount();

	print_r(json_encode($response));

}, $entidad."update_mosaico_usuario");




// ========== UPDATE CLICS MOSAICO =============
$router->map('PUT', "$entidad/update_clics_mosaico/", function() {
    global $database;
    $response = ["response" => "success", "message" => "Se ha actualizado el campo CLICS_MOSAICO"];

    $id = $_REQUEST['id'];
    $nuevoValor = $_REQUEST['nuevo_valor'];

    $currentData = $database->get('TBL_CUSTOM_BUZZ_MOSAICOS', 'CLICS_MOSAICO', ['ID' => $id]);
    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    $nuevoTotal = $currentData + $nuevoValor;

    $database->update('TBL_CUSTOM_BUZZ_MOSAICOS',
        [
            "CLICS_MOSAICO" => $nuevoTotal,
        ],
        ["ID" => $id]
    );

    if ($database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
        print_r(json_encode($response));
        die();
    }

    print_r(json_encode($response));
}, "update_clics_mosaico");







// ================= GET BUZZ STRIPE PK =====================

$get_buzz_stripe_pk = new GetByDBOperation("TBL_SUPERADMIN_INSTANCIA_CONFIG");
$get_buzz_stripe_pk->columns =  ["VALUE"];
$get_buzz_stripe_pk->where = ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "BuzzSubscriptionPK"];

$router->map('GET', "$entidad/stripe/pk/", function() {
	global $get_buzz_stripe_pk, $stripe_buzz;
	$response = $get_buzz_stripe_pk -> execute();

	print_r(json_encode($response));


},$entidad."_stripe_get_pk");


// ================ GET CLIENTE ================= 
$router->map( 'GET', "$entidad/stripe/cliente/", function(){
	global  $INSTANCIA,$database,$stripe_buzz;
	$permalink= $_REQUEST["usuario"];
	$response = ["response" => "error", "message" => "No se encuentran datos con estos parámetros", "errors" => "No hay datos para esta combinación de parámetros"];
	$usuario = $database->get("TBL_CUSTOM_BUZZ_USUARIOS",["CUSTOMER_STRIPE_ID(id)","NOMBRE","EMAIL"],["PERMALINK"=>$permalink]); 
	$EMAIL = $usuario['EMAIL'];
	if(is_null($usuario["id"])){
		$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];	
		$cliente=$stripe_buzz->customers->create([
			'name' =>  $usuario['NOMBRE'],
			"email" => $EMAIL,
			"metadata" => ["instancia_id" => $INSTANCIA],
			'description' => 'Cliente de BUZZ',
			"preferred_locales" => [
				"es-419"],
			]); 
		$id_cliente = $cliente->id;
		$database -> update("TBL_CUSTOM_BUZZ_USUARIOS", ["CUSTOMER_STRIPE_ID"=>  $id_cliente],["PERMALINK" => $permalink]);

		$response["data"]= $id_cliente;
	}
	else{
		$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];	
		$response["data"]=$usuario["id"];
	} 
	print_r(json_encode($response));
}, $entidad."_stripe_get_cliente");

// ================ GET SUSCRIPCION ================= 
/* 	$router->map( 'GET', "$entidad/stripe/suscripciones/", function(){
		global $stripe_buzz, $INSTANCIA,$database;
		$response = ["response" => "error", "message" => "No se encuentran datos con estos parámetros", "errors" => "No hay datos para esta combinación de parámetros"];
		$permalink=$_REQUEST["usuario"];
		$id_cliente=$_REQUEST["customer"];
		$suscripcion = $database->get("TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES",["[><]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO" => "ID"]],["CUSTOMER_STRIPE_ID,TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES.ID","TBL_CUSTOM_BUZZ_USUARIOS.ID","ID_SUSCRIPCION_STRIPE"], ["TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES.ID_INSTANCIA"=>$INSTANCIA,"STATUS[!]" => ['cancelada','expiro'],"PERMALINK"=>$permalink]); 
		// $precios = $stripe_buzz->prices->all(['product' => 'prod_KMITjG5GAVaxxC', 'limit' => 1, 'active' => true]); // CAMBIAR PRODUCTO EN EL AMBIENTE DE PRODUCCION 
		// $id_precio=$precios['data'][0]['id'];

		$precio = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "BuzzPriceId"]);

		if($suscripcion["ID"] != NULL){
			$suscripcion=$stripe_buzz->subscriptions->retrieve($suscripcion["ID_SUSCRIPCION_STRIPE"],[]);
			$pago=$stripe_buzz->invoices->retrieve($suscripcion["latest_invoice"],[]);
			$intencion=$stripe_buzz->paymentIntents->retrieve($pago["payment_intent"],[]);
			$response =["response" => "success", "message" => "Datos obtenidos"];
			$response["data"] = ['clientSecret' => $intencion["client_secret"],];	 	
		}else{
			
			$usuario = $database->get("TBL_CUSTOM_BUZZ_USUARIOS",["ID"], ["ID_INSTANCIA"=>$INSTANCIA ,"PERMALINK"=>$permalink]); 
			$id=$usuario["ID"];
			$subscription = $stripe_buzz->subscriptions->create([
				'customer' => $id_cliente,
				'items' => [[
					'price' => $precio,
				]],
				'metadata' => ['usuario_id'=>$id],
				'payment_behavior' => 'default_incomplete',
				'expand' => ['latest_invoice.payment_intent'],
			]);
			
			$data = $database->insert('TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES',
				[
					"ID_USUARIO" => $id,
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_SUSCRIPCION_STRIPE" => $subscription->id,
				]);

			$response =["response" => "success", "message" => "Datos obtenidos"];
			$response["data"] = [
				'subscriptionId' => $subscription->id,
				'clientSecret' => $subscription->latest_invoice->payment_intent->client_secret
			]; 
		}   
		
		print_r(json_encode($response));    
	}, $entidad."_stripe_get_suscripciones"); */
	$router->map( 'GET', "$entidad/stripe/suscripciones/", function(){
		global $stripe_buzz, $INSTANCIA, $database;
		$permalink = $_REQUEST["usuario"];
		$id_cliente = $_REQUEST["customer"];

		$response = [
			"response" => "error", "message" => "No se encuentran datos con estos parámetros",
			"errors" => "No hay datos para esta combinación de parámetros"
		];
		
		$suscripcion = $database->select(
			"TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES",
			[
				"[><]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO" => "ID"]
			],
			[
				"TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES.ID(ID_SUSCRIPCION)",
				"TBL_CUSTOM_BUZZ_USUARIOS.ID(ID_USUARIO)",
				"ID_SUSCRIPCION_STRIPE"
			], 
			[
				"TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES.ID_INSTANCIA" => $INSTANCIA,
				"STATUS[!]" => ['cancelada','expiro'],
				"PERMALINK" => $permalink
			]
		);

		$precio = $database->get(
			"TBL_SUPERADMIN_INSTANCIA_CONFIG",
			"VALUE",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"KEY" => "BuzzPriceId"
			]
		);

		$customer = $stripe_buzz->customers->retrieve(
			$id_cliente,
			[]
		);

		if ( $customer->invoice_settings->default_payment_method != null ) {
			$stripe_buzz->paymentMethods->detach(
				$customer->invoice_settings->default_payment_method,
				[]
			);
		}

		if ( $suscripcion[0]["ID_SUSCRIPCION"] == NULL ) {
			$usuario = $database->get(
				"TBL_CUSTOM_BUZZ_USUARIOS",
				[
					"ID"
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"PERMALINK" => $permalink
				]
			);

			$subscription = $stripe_buzz->subscriptions->create([
				'customer' => $id_cliente,
				'items' => [[
					'price' => $precio,
				]],
				'metadata' => ['usuario_id' => $usuario["ID"]],
				'payment_behavior' => 'default_incomplete',
				'expand' => ['latest_invoice.payment_intent'],
			]);
			
			$data = $database->insert(
				'TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES',
				[
					"ID_USUARIO" => $usuario["ID"],
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_SUSCRIPCION_STRIPE" => $subscription->id,
				]
			);

			$response = [
				"response" => "success",
				"message" => "Datos obtenidos"
			];

			$response["data"] = [
				'clientSecret' => $subscription->latest_invoice->payment_intent->client_secret
			];
		} else {
			$subscription = $stripe_buzz->subscriptions->retrieve($suscripcion[0]["ID_SUSCRIPCION_STRIPE"],[]);

			if ( $subscription["status"] === "incomplete_expired" || $subscription["status"] === "past_due" || $subscription["status"] === "canceled" || $subscription["status"] === "unpaid" ) {
				$subscriptionNew = $stripe_buzz->subscriptions->create([
					'customer' => $id_cliente,
					'items' => [[
						'price' => $precio,
					]],
					'metadata' => ['usuario_id' => $suscripcion[0]["ID_USUARIO"]],
					'payment_behavior' => 'default_incomplete',
					'expand' => ['latest_invoice.payment_intent'],
				]);
				
				$data = $database->update(
					'TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES',
					[
						"ID_SUSCRIPCION_STRIPE" => $subscriptionNew->id,
						"STATUS" => "incompleta",
						"FECHA_INICIO" => null,
						"FECHA_TERMINO" => null
					],
					[
						"ID" => $suscripcion[0]["ID_SUSCRIPCION"]
					]
				);

				$response = [
					"response" => "success", 
					"message" => "Datos obtenidos"
				];

				$response["data"] = [
					'clientSecret' => $subscriptionNew->latest_invoice->payment_intent->client_secret
				];
			} else if ( $subscription["status"] === "incomplete" ) {
				$pago = $stripe_buzz->invoices->retrieve($subscription["latest_invoice"],[]);
				$intencion = $stripe_buzz->paymentIntents->retrieve($pago["payment_intent"],[]);

				$response = [
					"response" => "success",
					"message" => "Datos obtenidos"
				];

				$response["data"] = [
					'clientSecret' => $intencion["client_secret"]
				];
			}
		}
		
		print_r(json_encode($response));
	}, $entidad."_stripe_get_suscripciones");


// ================ APLICAR MES GRATIS EN PRIMER PAGO ==========
/* $router->map('PUT', "$entidad/usuario/primer_mes_gratis/",function(){
	global $INSTANCIA, $database, $stripe_buzz;
	$response = ["response" => "success", "message" => "Se ha concedido un mes gratis"];
	$usuario = $_REQUEST['usuario'];
	//Recupera la subscripción
	$suscripcion = $database->get("TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES",["[><]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO" => "ID"]],["ID_SUSCRIPCION_STRIPE","PRIMER_PAGO"], ["TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES.ID_INSTANCIA"=>$INSTANCIA,"STATUS[!]" => ['cancelada','expiro'],"TBL_CUSTOM_BUZZ_USUARIOS.ID"=>$usuario]); 
	
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	if($suscripcion["PRIMER_PAGO"] == "1") {
		$response = ["response"=>"error", "message"=>"el primer pago ya ha sido realizado antes"];
		print_r(json_encode($response));
		die();
	}

	$fechaToday = date('Y/m/d');
	$timeFin = strtotime($fechaToday."+1 month");
	//dos meses: el gratis, mas el pagado
	$fechaFin = date('Y/m/d',strtotime($fechaToday."+2 months"));

	//Actualiza la subscripción
	$database->update('TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES',[
		"STATUS" => "activa",
		"FECHA_INICIO" => $fechaToday,
		"FECHA_TERMINO" => $fechaFin,
	],
	[
		"ID_INSTANCIA" => $INSTANCIA,
		"ID_USUARIO" => $usuario,
		"ID_SUSCRIPCION_STRIPE" => $suscripcion["ID_SUSCRIPCION_STRIPE"]
	]);

	//Actualiza el usuario a premium
	$database->update('TBL_CUSTOM_BUZZ_USUARIOS',[
		"TIPO" => "premium",
		//Establece el primer pago
		"PRIMER_PAGO" => "1"
	],
	[
		"ID_INSTANCIA" => $INSTANCIA,
		"ID" => $usuario
	]);

	//Actualiza la subscripción de Stripe para que se se aplique un mes gratis
	$res_buzz = $stripe_buzz->subscriptions->update(
		$suscripcion["ID_SUSCRIPCION_STRIPE"],
		['trial_end' => $timeFin]
	); 

	$response =["response" => "success", "message" => "primer pago realizado, mes gratis aplicado"];
	print_r(json_encode($response));
}, $entidad."update_usuario_primer_mes_gratis"); */

// ========== UPDATE MES GRATIS =============
$router->map('PUT', "$entidad/usuario/mes_gratis/",function(){
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Se ha actualizado el mes gratis"];
	$permalinkRefiere = $_REQUEST['permalinkRefiere'];
	$database->update('TBL_CUSTOM_BUZZ_USUARIOS',
		[
			"MESES_GRATIS[+]" => 1,
		],
		["PERMALINK_PROFILE" => $permalinkRefiere, "ID_INSTANCIA" => $INSTANCIA]
	);
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}
	print_r(json_encode($response));
}, $entidad."update_usuario_mes_gratis");

// ================ CANJEAR MESES GRATIS DE LINKS REFERIDOS ==========
$router->map('POST', "$entidad/cupon/canjear_meses_gratis/", function(){
	global $INSTANCIA, $database;
	$response = ["response" => "success", "message" => "Se han aplicado los meses gratis"];
	$idUsuario = $_REQUEST['id'];
	$mesesGratis = $_REQUEST['meses'];
	$fechaToday = date('Y/m/d');
	$fechaFin = date('Y/m/d', strtotime($fechaToday."+ $mesesGratis month"));
	$database->insert('TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES',[
		"ID_USUARIO" => $idUsuario,
		"ID_INSTANCIA" => $INSTANCIA,
			"ID_SUSCRIPCION_STRIPE" => "sub_1JkqoBGi2UFX5SKhL0P8slXa",//Valor para pruebas
			"STATUS" => "activa",
			"FECHA_INICIO" => $fechaToday,
			"FECHA_TERMINO" => $fechaFin,
		]);
	$database->update('TBL_CUSTOM_BUZZ_USUARIOS',[
		"MESES_GRATIS" => 0,
		"TIPO" => "premium"
	],
	[
		"ID_INSTANCIA" => $INSTANCIA,
		"ID" => $idUsuario
	]);
	if ( $database->error()[1] > 0) {
		$response = ["response"=>"error", "message"=>$database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	print_r(json_encode($response));
}, $entidad."_cupon_canjear_meses_gratis");

// ================ CANCELAR SUBSCRIPCION DE USUARIO =================
	/* $router->map( 'DELETE', "$entidad/stripe/suscripcion/", function() {
		global $INSTANCIA, $database, $response, $usuario, $stripe_buzz;
		$response = ["response"=>"success", "message"=>"Se ha cancelado la subscripción del Usuario", "id"=> 0];	
		$usuario = $_REQUEST["usuario"];
			// Validaciones
		if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $usuario, "TIPO[!]" => "premium"])) {
			$response = ["response"=>"warning", "message"=>"No se puede actualizar la subscripcion de un usuario que no es premium", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		$database->action(function($database) {
			global $INSTANCIA, $response, $usuario, $stripe_buzz;

			$where_suscripciones = ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $usuario, "STATUS" => "activa"];
			$id_suscripcion_stripe = $database->get("TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES", "ID_SUSCRIPCION_STRIPE", $where_suscripciones);

			$database->update("TBL_CUSTOM_BUZZ_USUARIOS", ["TIPO" => "freemium"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $usuario]);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message" => "No se actualizaron los registros", "error"=>$database->error()[2]];
				return false;
			}
			$database->update("TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES", ["STATUS" => "cancelada"], $where_suscripciones);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message" => "No se actualizaron los registros", "error"=>$database->error()[2]];
				return false;
			}
			if($id_suscripcion_stripe) {
				try {
					$stripe_buzz->subscriptions->cancel($id_suscripcion_stripe, []);
				} catch(Exception $e) {
					$response = ["response"=>"error", "message" => "No se actualizaron los registros stripe", "error" => $e];
					return false;
				}
			}
		});
		print_r(json_encode($response));
	}, $entidad."_stripe_delete_suscripciones"); */
	$router->map( 'DELETE', "$entidad/stripe/suscripcion/", function() {
		global $INSTANCIA, $database, $response, $usuario, $stripe_buzz;
		$response = ["response"=>"success", "message"=>"Se ha cancelado la subscripción del Usuario", "id"=> 0];	
		$usuario = $_REQUEST["usuario"];
			// Validaciones
		if($database->has("TBL_CUSTOM_BUZZ_USUARIOS", ["ID_INSTANCIA" => $INSTANCIA, "ID" => $usuario, "TIPO[!]" => "premium"])) {
			$response = ["response"=>"warning", "message"=>"No se puede actualizar la subscripcion de un usuario que no es premium", "id"=>0];
			print_r(json_encode($response));
			die();
		}
		$database->action(function($database) {
			global $INSTANCIA, $response, $usuario, $stripe_buzz;
	
			$where_suscripciones = ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $usuario, "STATUS" => "activa"];
			$id_suscripcion_stripe = $database->get("TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES", "ID_SUSCRIPCION_STRIPE", $where_suscripciones);
	
			$database->update("TBL_CUSTOM_BUZZ_USUARIOS", ["TIPO" => "freemium"], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $usuario]);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message" => "No se actualizaron los registros", "error"=>$database->error()[2]];
				return false;
			}
			$database->update("TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES", ["STATUS" => "congelada"], $where_suscripciones);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "message" => "No se actualizaron los registros", "error"=>$database->error()[2]];
				return false;
			}
			if($id_suscripcion_stripe) {
				try {
					$stripe_buzz->subscriptions->cancel($id_suscripcion_stripe, []);
				} catch(Exception $e) {
					$response = ["response"=>"error", "message" => "No se actualizaron los registros stripe", "error" => $e];
					return false;
				}
			}
		});
		print_r(json_encode($response));
	}, $entidad."_stripe_delete_suscripciones");


// ================ GET VALUE IMAGEN IN BASE64 =================

$router->map('GET', "$entidad/imagen/base64/", function() {
	global  $global_repopath;
	$path = $global_repopath . '/public/'. $_REQUEST["imagen"];
	$type = pathinfo($path, PATHINFO_EXTENSION);
	$data = file_get_contents($path);
	$base64 = base64_encode($data);
	if($base64) {
		$response = ["response" => "success", "data" => $base64];
	}else {
		$response = ["error" => "success", "data" => ""];
	}

	print_r(json_encode($response));
}, $entidad."get_imagen_base64");

// ================ VISTAS DE USUARIO (IP)==========

header('Access-Control-Allow-Origin: *');
$router->map( 'POST', "$entidad/views/", function(){
	global $INSTANCIA, $database;
	$json = file_get_contents("php://input");
	$data = json_decode($json, true);

	$ip = $data['ip'];
	$perm = $data['permprof'];

	$userID = $database->get("TBL_CUSTOM_BUZZ_USUARIOS", "ID", ["PERMALINK_PROFILE" => $perm]);

	$existingIP = $database->get("TBL_CUSTOM_BUZZ_VISITS_IPS", "ID", ["IP_ADDRESS" => $ip, "USER_ID" => $userID]);

	if(!$existingIP){
		$database->insert("TBL_CUSTOM_BUZZ_VISITS_IPS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"IP_ADDRESS" => $ip,
				"USER_ID" => $userID
			]
		);

		$database->update("TBL_CUSTOM_BUZZ_USUARIOS",["VIEWS[+]"=>1],["PERMALINK_PROFILE" => $perm]);

		$response = ["response"=>"success", "message"=>"Se han Actualizado las vistas"];
		print_r(json_encode($response));
	} else {
		$response = ["response"=>"warning", "message"=>"Ya se ha registrado esta IP"];
		print_r(json_encode($response));
	}
}, $entidad."_update_visitas");

//VISITAS DE USUARIO

$router->map('GET', "$entidad/views/", function(){
	global $database;
	$database-> update("TBL_CUSTOM_BUZZ_USUARIOS",["VISITS[+]"=>1],["PERMALINK_PROFILE" => $_GET['ID']]);
	$response = ["response"=>"success", "message"=>"Se han Actualizado las vistas"];
	print_r(json_encode($response));
},$entidad."_update_vistas");



// ANTIGUA FORMA DE CONTAR LAS VISITAS, SE CUENTAN POR RECARGA DE PÁGINA

// $router->map('GET', "$entidad/views/", function(){
// 	global $database;
// 	$database-> update("TBL_CUSTOM_BUZZ_USUARIOS",["VIEWS[+]"=>1],["PERMALINK_PROFILE" => $_GET['ID']]);
// 	$response = ["response"=>"success", "message"=>"Se han Actualizado las vistas"];
// 	print_r(json_encode($response));
// },
// $entidad."_update_vistas");

// ============== GET REDIRECCIÓN hola.buzz/r ==============
$router->map('GET', "$entidad/redireccion/", function(){
	global $database;
	$user = $database->select(
		"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
		[
			"[<]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO" => "ID"],
		],
		'*',
		["CLAVE" => $_GET['ID']]
	);
	$response = null;
	if($user)
		$response = ["response"=>"success", "data"=>$user];
	else
		$response = ["response"=>"error", "message"=>"No se encontró el usuario"];
	echo json_encode($response);
}, $entidad."_redireccion");

// ============== GET REDIRECCIÓN hola.buzz/r POR permalink ==============
$router->map('GET', "$entidad/redireccion/by_permalink/", function() {
	global $database;
	$user = $database->select(
		"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
		[
			"[>]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO" => "ID"],
		],
		'*',
		["PERMALINK_PROFILE" => $_GET['ID']]
	);
	$response = null;
	if($user)
		$response = ["response"=>"success", "data"=>$user];
	else
		$response = ["response"=>"error", "message"=>"No se encontró el usuario"];
	echo json_encode($response);
}, $entidad."_redireccion_permalink");

// ============== PUT REDIRECCIÓN hola.buzz/r ==============
$router->map('PUT', "$entidad/redireccion/", function() {
	global $database;
	$data = json_decode(file_get_contents('php://input'), true);

	$usuario_existe = $database->has(
		"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
		["ID_USUARIO" => $data['ID_USUARIO']]
	);

	/* if ($usuario_existe) {
		$response = ["response"=>"error", "message"=>"Ya existe una redirección para este usuario"];
		echo json_encode($response);
		die();
	}	
 */
	$clave_existe = $database->has(
		"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
		[
			"CLAVE" => $data['CLAVE'],
			"ID_USUARIO" => NULL
		]
	);

	if (!$clave_existe) {
		$response = ["response"=>"error", "message"=>"La clave es incorrecta. Por favor, verifica e intenta de nuevo"];
		echo json_encode($response);
		die();
	}

	$database->update(
		"TBL_CUSTOM_BUZZ_URLS_REDIRECCION",
		[ID_USUARIO => $data['ID_USUARIO'],
		IMPRESA => 1,
		ENTREGADA => 1],
		["CLAVE" => $data['CLAVE']]
	);

	$response = ["response"=>"success", "message"=>"Tu tarjeta se registró correctamente"];
	echo json_encode($response);
}, $entidad."_redireccion_put");

	// ================ EMAIL BIENVENIDA BUZZ =================


	$get_superadmin_configuracion_email = new GetDBOperation('TBL_SUPERADMIN_INSTANCIA_CONFIG');
	$get_superadmin_configuracion_email->columns = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY',
	'TBL_SUPERADMIN_INSTANCIA_CONFIG.VALUE', 'TBL_WEBSITE_SITIOS.NOMBRE', 'TBL_WEBSITE_SITIOS.EMAILS'];
	$get_superadmin_configuracion_email->join = ['[><]TBL_WEBSITE_SITIOS' => ['ID_INSTANCIA' => 'ID_INSTANCIA']];

	$router->map( 'POST', "$entidad/email_usuario_publico_buzz/", function(){
		global $database, $mailjet, $mailjet_resources, $INSTANCIA, $get_superadmin_configuracion_email;
		$response = ['response' => 'success'];
		
		$get_superadmin_configuracion_email->where = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.ID_INSTANCIA' => $INSTANCIA,
		'TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY' => 'MailjetTemplateId'];

		$data_template = $get_superadmin_configuracion_email->execute()['data'][0];
		
		$data_template['info'] = json_decode($data_template['VALUE'], true);
		
		if(is_null($data_template['info'])) {
			$response['response'] = 'error';
			$response['message'] = 'No se encontró el template en las configuraciones';
			print_r(json_encode($response));
			die();
		}
		// envio de email
		$json =	file_get_contents("php://input"); 
		$additional_variables = ["name"=>$_REQUEST["nombre"]];

		$correo = $_REQUEST['correo'];

		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'noreplay@clevertechnology.com.mx',
						'Name' => "hola.buzz",
					],
					'To' => [
						[
							'Email' => $correo,
						]
					],
					'TemplateID' => $data_template['info']['template_id'],
					'TemplateLanguage' => true,
					'Subject' => '¡Bienvenido a hola.buzz!',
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

	}, $entidad."_email_bienvenida_buzz");


// ============== MANDA CORREO A DUEÑO DEL PERFIL ==============
$router->map( 'POST', "$entidad/sendmail/", function(){
	global $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
	$perm = $_REQUEST["permprof"];
	$resp1 = $database->get("TBL_CUSTOM_BUZZ_USUARIOS",["EMAIL","NOMBRE"],["PERMALINK_PROFILE" => $perm, "ID_INSTANCIA" => $INSTANCIA]);
	/* $get_ffl_id = new GetDBOperation("TBL_CUSTOM_BUZZ_USUARIOS");
	$get_ffl_id->columns = ["EMAIL","NOMBRE"];
	$get_ffl_id->where = ["PERMALINK_PROFILE" => $perm, "ID_INSTANCIA" => $INSTANCIA];
	$resp1 = $get_ffl_id->execute(); */
	// print_r(json_encode($resp1["data"][0])); 
	$correoMandar = $resp1["EMAIL"];
	$nombreMandar = $resp1["NOMBRE"];
	$nombre = $_REQUEST["nombre"];
	$correo = $_REQUEST["mail"];
	$tel = $_REQUEST["tel"];
	$msg = $_REQUEST["msg"];
	/* var_dump($database->last()); */

	$additional_variables = [
		"Name" => $nombreMandar,
		"NOMBRE"=>$nombre,
		"CORREO" =>$correo,
		"TELEFONO"=>$tel,
		"MENSAJE"=>$msg
	];
	// print_r($additional_variables);
			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' =>"noreplay@clevertechnology.com.mx",
							'Name' => "hola.buzz",
						],
						'To' => [
							[
								'Email' => $correoMandar,
								'Name' => $nombreMandar,
							]
						],
						'TemplateID' => 4521634,
						'TemplateLanguage'=> true,
						'Subject' => "Te han mandado un mensaje a través de tu formulario de contacto.",
						'Variables' => $additional_variables
					]
				]
			];
			if($correo && $nombre){
				$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
				/* print_r(json_encode($email_result->getData())); */
		   
				// if ($email_result->getData()["Messages"][0]["Status"] == "success" ) {
				// 	$messageid = $email_result->getData()["Messages"][0]["To"][0]["MessageID"];
				//  $database->update("TBL_SUPERADMIN_USUARIOS", ["FLAG_MAIL_BIENVENIDA"=>1, "ID_MAILJET"=>$messageid], ["ID"=>$users[$i]["ID"]]);
				// }
				$response = array("message"=>"Se envió mensaje", "response" =>"success"); 
				print_r(json_encode($response));
				/* return(json_encode($response)); */
			}
	
}, $entidad."_sendmail");

// ================  GET SINGLE EMPRESA =================
	$get_empresa_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_EMPRESAS");
	$get_empresa_buzz->columns = "*";
	$get_empresa_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "PERMALINK" => $_REQUEST['permalink'], "ARCHIVADO" => 1]; 
	$router->map( 'GET', "$entidad/empresa/", function(){
		global $get_empresa_buzz;
		
		$response = $get_empresa_buzz->execute();
		
		switch ( $response["data"]["COLOR"] ) {
			case 'Rojo':
				$response["data"]["COLOR"] = '#CC4757';
				break;
			case 'Amarillo':
				$response["data"]["COLOR"] = '#EDB44C';
				break;
			case 'Azul':
				$response["data"]["COLOR"] = '#75AAFF';
				break;
			case 'Morado':
				$response["data"]["COLOR"] = '#A65BEE';
				break;
			case 'Verde':
				$response["data"]["COLOR"] = '#57B770';
				break;
			case 'Rosa':
				$response["data"]["COLOR"] = '#EEA3C8';
				break;
			case 'Negro':
				$response["data"]["COLOR"] = '#000';
				break;
			default:
		}
		print_r(json_encode($response)); 
	}, $entidad."get_empresa_buzz");

// ================  INSERT USUARIO DE EMPRESA =================
	$router->map( 'POST', "$entidad/empresa/registrar_usuario/", function(){
		global $INSTANCIA, $database, $response;
		$json = file_get_contents("php://input"); 
		$datos_usuario = json_decode($json);
		
		$response = ["response" => "success", "message" => "Dato(s) Insertado(s)", "data" => $datos_usuario];
		
		//Inserción de usuario público
		$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"NOMBRE" => $datos_usuario->NOMBRE,
				"USUARIO" => $datos_usuario->NOMBRE,
				"EMAIL" => $datos_usuario->EMAIL,
				"PASSWORD" => password_hash($datos_usuario->PASSWORD, PASSWORD_DEFAULT),
				"ACTIVO" => 1
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=> 
										($database->error()[1] == 1062? "Este correo ya ha sido registrado previamente, recupere su cuenta o inténtelo con otro correo electrónico." 
											:
										$database->error()[2]." - Problema al intentar registrar el usuario, contactar a su administrador.")];
			print_r(json_encode($response));
			die();
		}

		//Inserción de usuario de Buzz
		$database->insert("TBL_CUSTOM_BUZZ_USUARIOS", 
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"EMPRESA_ID" => $datos_usuario->EMPRESA_ID,
				"NOMBRE" => $datos_usuario->NOMBRE,
				"TIPO" => $datos_usuario->TIPO,
				"PERMALINK" => $datos_usuario->PERMALINK,
				"PERMALINK_PROFILE" => $datos_usuario->PERMALINK_PROFILE,
				"EMAIL" => $datos_usuario->EMAIL,
				"EMPRESA" => $datos_usuario->NOMBRE_EMPRESA,
				"HASHTAGS_USUARIO" => $datos_usuario->HASHTAG_EMPRESA,
				"FOTO" => $datos_usuario->FOTO_PRESENTACION,
				"FOTO_PROFILE" => $datos_usuario->FOTO_PRESENTACION,
				"LOGO_EMPRESA" => $datos_usuario->LOGO_EMPRESA_PERFIL,
				"TAMANO_LOGO" => $datos_usuario->TAMANO_LOGO,
				"COLOR" => $datos_usuario->COLOR_EMPRESA,
				"FONDO" => $datos_usuario->PORTADA_PRESENTACION,
				"FONDO_PROFILE" => $datos_usuario->PORTADA_PRESENTACION,
				"BOTON_CUSTOM" => $datos_usuario->BOTON_CUSTOM_EMPRESA,
				"FOTO_PRESENTACION_ACTIVA" => $datos_usuario->FOTO_PRESENTACION_ACTIVA,
				"PORTADA_PRESENTACION_ACTIVA" => $datos_usuario->PORTADA_PRESENTACION_ACTIVA,
				"REDES_ACTIVAS" => $datos_usuario->REDES_ACTIVAS,
				"FOTO_PUBLICO_ACTIVA" => $datos_usuario->FOTO_PRESENTACION_ACTIVA,
				"PORTADA_PUBLICO_ACTIVA" => $datos_usuario->PORTADA_PRESENTACION_ACTIVA,
				"VERIFICADO" => $datos_usuario->VERIFICADO,
				"HABILITAR_PERFIL_PUBLICO" => $datos_usuario->HABILITAR_PERFIL_PUBLICO
			]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "error"=>$database->error()[2]." - Problema al intentar registrar el usuario, contactar a su administrador."];
			print_r(json_encode($response));
			die();
		}
		$id_usuario_insertado = $database->id();

		//Procesamiento de duplicado de mosaicos de la empresa
		$mosaicos = $database->select("TBL_CUSTOM_BUZZ_MOSAICOS", "*", ["ID_INSTANCIA" => $INSTANCIA, "EMPRESA_ID" => $datos_usuario->EMPRESA_ID]);
		foreach($mosaicos as $key => $mosaico )
		{
			$mosaicos[$key]["ID"] = NULL;
			$mosaicos[$key]["ID_USUARIO"] = $id_usuario_insertado;
			$database->insert("TBL_CUSTOM_BUZZ_MOSAICOS", $mosaicos[$key]);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "error"=>$database->error()[2]." - Problema al implantar los mosaicos, contactar a su administrador."];
				print_r(json_encode($response));
				die();
			}
		}
		
		//Procesamiento de duplicado de redes de la empresa
		$redes = $database->select("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", "*", ["ID_INSTANCIA" => $INSTANCIA, "EMPRESA_ID" => $datos_usuario->EMPRESA_ID]);
		$redesUnicas = [];
		$links = [];
		foreach ($redes as $row) {
			if (!in_array($row['LINK'], $links)) {
				$links[] = $row['LINK'];
				$redesUnicas[] = $row;
			}
		}
		foreach($redesUnicas as $key => $red )
		{
			$redesUnicas[$key]["ID"] = NULL;
			$redesUnicas[$key]["ID_USUARIO"] = $id_usuario_insertado;
			$redesUnicas[$key]["PERMISO_EDICION"] = $datos_usuario->REDES_ACTIVAS;
			$database->insert("TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES", $redesUnicas[$key]);
			if ($database->error()[1] > 0) {
				$response = ["response"=>"error", "error"=>$database->error()[2]." - Problema al implantar redes sociales, contactar a su administrador."];
				print_r(json_encode($response));
				die();
			}
		}

		//$response["redesUnicas"] = $redesUnicas;
		//$response["mosaicos"] = $mosaicos;
		//$response["redes"] = $redes;
		print_r(json_encode($response)); 

	}, $entidad."insert_usuario_empresa_buzz");

	
	// ================ UPDATE EMPRESA =================
	$router->map('PUT', "$entidad/empresa/", function() {
		global $INSTANCIA, $database;
	
		$json = file_get_contents("php://input");
		$empresa = json_decode($json);
	
		// Actualización de los datos de la empresa
		$update_empresa = $database->update('TBL_CUSTOM_BUZZ_EMPRESAS', [
			"NOMBRE" => $empresa->NOMBRE,
			"LOGO_FORMULARIO" => $empresa->LOGO_FORMULARIO,
			"LOGO_EMPRESA_PERFIL" => $empresa->LOGO_EMPRESA_PERFIL,
			"FOTO_PRESENTACION" => $empresa->FOTO_PRESENTACION,
			"PORTADA_PRESENTACION" => $empresa->PORTADA_PRESENTACION,
			"TAMANO_LOGO" => $empresa->TAMANO_LOGO,
			"COLOR" => $empresa->COLOR,
			"COLOR_SECUNDARIO" => $empresa->COLOR_SECUNDARIO,
			"COLORES_DEGRADADO" => $empresa->COLORES_DEGRADADO,
			"FOTO_PRESENTACION_ACTIVA" => $empresa->FOTO_PRESENTACION_ACTIVA,
			"PORTADA_PRESENTACION_ACTIVA" => $empresa->PORTADA_PRESENTACION_ACTIVA,
			"REDES_ACTIVAS" => $empresa->REDES_ACTIVAS,
			"BUTTON_CUSTOM_TEXT" => $empresa->BUTTON_CUSTOM_TEXT,
			"URL_CUSTOM_BUTTON" => $empresa->URL_CUSTOM_BUTTON,
			"HABILITAR_PERFIL_PUBLICO"=> $empresa-> HABILITAR_PERFIL_PUBLICO,
			"HABILITAR_SECCION_SITIO_WEB"=> $empresa->HABILITAR_SECCION_SITIO_WEB,
			"PERFILES_VERIFICADOS" => $empresa-> PERFILES_VERIFICADOS,
		], [
			"ID" => $empresa->ID,
			"ID_INSTANCIA" => $INSTANCIA
		]);
	
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		 // Obtener los usuarios de la empresa
		 $usuariosBuzz = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", "*", [
			"ID_INSTANCIA" => $INSTANCIA,
			"EMPRESA_ID" => $empresa->ID 
		]);
		// Actualizar los campos FOTO y FONDO de los usuarios asociados
		foreach ($usuariosBuzz as $usuarioBuzz) {
			$database->update('TBL_CUSTOM_BUZZ_USUARIOS', [
				"FOTO" => $empresa->FOTO_PRESENTACION, // Actualizar campo FOTO con el valor de FOTO_PRESENTACION
				"FONDO" => $empresa->PORTADA_PRESENTACION, // Actualizar campo FONDO con el valor de PORTADA_PRESENTACION
				"HABILITAR_PERFIL_PUBLICO" => $empresa-> HABILITAR_PERFIL_PUBLICO //Enviar dato de conectar sitio web desde el PAE a todos los usuarios
			], [
				"ID" => $usuarioBuzz["ID"]
			]);
	
			if ($database->error()[1] > 0) {
				$response = ["response" => "error", "message" => $database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}
		// Manejo de las redes sociales asociadas a la empresa
		if (isset($empresa->REDES_SOCIALES) && is_array($empresa->REDES_SOCIALES)) {
			foreach ($empresa->REDES_SOCIALES as $red_social) {
				$existingRedSocial = $database->get('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES', '*', [
					"EMPRESA_ID" => $empresa->ID,
					"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL
				]);
	
				// Si existe, actualizamos; si no, insertamos una nueva red social
				if ($existingRedSocial) {
					$database->update('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES', [
						"LINK" => $red_social->URL,
						"ORDEN" => $red_social->ORDEN,
						"PERMISO_EDICION" => 1,
						"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
						"USUARIO_ACTUALIZACION" => 'sys',
						"EMPRESA_ID" => $empresa->ID // Asignar EMPRESA_ID correctamente
					], [
						"ID" => $existingRedSocial['ID']
					]);
				} else {
					$database->insert('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES', [
						"EMPRESA_ID" => $empresa->ID, // Asignar EMPRESA_ID correctamente
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
						"LINK" => $red_social->URL,
						"ORDEN" => $red_social->ORDEN,
						"ID_USUARIO" => $red_social->ID_USUARIO,
						"PERMISO_EDICION" => 1,
						"FECHA_CREACION" => date("Y-m-d H:i:s"),
						"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
						"USUARIO_CREACION" => 'sys',
						"USUARIO_ACTUALIZACION" => 'sys'
					]);
				}
	
				if ($database->error()[1] > 0) {
					$response = ["response" => "error", "message" => $database->error()[2]];
					print_r(json_encode($response));
					die();
				}
	
				// Obtener los usuarios de la empresa
				$usuariosBuzz = $database->select("TBL_CUSTOM_BUZZ_USUARIOS", "*", [
					"ID_INSTANCIA" => $INSTANCIA,
					"EMPRESA_ID" => $empresa->ID // Asegurarse de pasar EMPRESA_ID
				]);
	
				// Asignar la red social a cada usuario de la empresa
				foreach ($usuariosBuzz as $usuarioBuzz) {
					$existingUsuarioRedSocial = $database->get('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES', '*', [
						"ID_USUARIO" => $usuarioBuzz["ID"],
						"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL
					]);
	
					if ($existingUsuarioRedSocial) {
						// Actualizar la red social del usuario si ya existe
						$database->update('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES', [
							"LINK" => $red_social->URL,
							"ORDEN" => $red_social->ORDEN,
							"PERMISO_EDICION" => 1,
							"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
							"USUARIO_ACTUALIZACION" => 'sys',
							"EMPRESA_ID" => $empresa->ID // Asegurar que EMPRESA_ID se asigne correctamente
						], [
							"ID" => $existingUsuarioRedSocial['ID']
						]);
					} else {
						// Insertar la red social para el usuario si no existe
						$database->insert('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES', [
							"ID_INSTANCIA" => $INSTANCIA,
							"ID_USUARIO" => $usuarioBuzz["ID"],
							"ID_RED_SOCIAL" => $red_social->ID_RED_SOCIAL,
							"LINK" => $red_social->URL,
							"ORDEN" => $red_social->ORDEN,
							"PERMISO_EDICION" => 1,
							"FECHA_CREACION" => date("Y-m-d H:i:s"),
							"FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
							"USUARIO_CREACION" => 'sys',
							"USUARIO_ACTUALIZACION" => 'sys',
							"EMPRESA_ID" => $empresa->ID // Asegurar que EMPRESA_ID se asigne correctamente
						]);
					}
	
					if ($database->error()[1] > 0) {
						$response = ["response" => "error", "message" => $database->error()[2]];
						print_r(json_encode($response));
						die();
					}
				}
			}
		}
	
		$response = ["response" => "success", "message" => "Se ha actualizado la empresa y las redes sociales correctamente, asignadas también a los usuarios"];
		print_r(json_encode($response));
	
	}, $entidad."update_empresa");
	
	


// ================ OBTENER SI LAS REDES PARA UN USUARIO ESTAN DISPONIBLES ===============
	$router->map( 'GET', "$entidad/redes/disponibles/", function(){
		global $INSTANCIA, $database;
		$idUsuario = $_REQUEST["usuario"];

		$redesDisponibles = $database->select(
			"TBL_CUSTOM_BUZZ_USUARIOS",
			[
				"[><]TBL_CUSTOM_BUZZ_EMPRESAS" => ["EMPRESA_ID" => "ID"]
			],
			[
				"TBL_CUSTOM_BUZZ_EMPRESAS.REDES_ACTIVAS"
			], 
			[
				"TBL_CUSTOM_BUZZ_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
				"TBL_CUSTOM_BUZZ_USUARIOS.ID" => $idUsuario
			]
		);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "error" => $database->error()[2]];
			//return false;
		} else {
			$response = ["response" => "success", "redes_disponibles" => $redesDisponibles];
		}

		print_r(json_encode($response));
	}, $entidad."get_redes_disponibles");


	// ================ OBTENER EL PERMALINK PARA ASOCIAR LAS TRENDY CARD EMPRESARIALES ===============
	$router->map('GET', "$entidad/permalink_empresarial/", function () {
		global $INSTANCIA, $database, $CLAVE;
	
		$permalink_empresarial = $database->get(
			"TBL_CUSTOM_BUZZ_EMPRESAS",
			[
				"[><]TBL_CUSTOM_BUZZ_URLS_REDIRECCION" => ["ID" => "ID_EMPRESA"]
			],
			"TBL_CUSTOM_BUZZ_EMPRESAS.PERMALINK",
			[
				"AND" => [
					"TBL_CUSTOM_BUZZ_URLS_REDIRECCION.CLAVE" => $_REQUEST['clave'],
					"TBL_CUSTOM_BUZZ_EMPRESAS.ID_INSTANCIA" => $INSTANCIA
				]
			]
		);
	
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "error" => $database->error()[2]];
		} else {
			if ($permalink_empresarial !== null && $permalink_empresarial !== '') {
				$response = ["response" => "success", "permalink" => $permalink_empresarial];
			} else {
				$response = ["response" => "error", "error" => "Permalink not found"];
			}
		}
	
		print_r(json_encode($response));
	}, $entidad . "get_permalink_empresarial");

// ================ INSERTAR VISITAS PERFIL PÚBLICO (SITIO WEB) O PERFIL PRIVADO (TARJETA PRESENTACIÓN) ===============
	$router->map('GET', "$entidad/viewsIndividuales/", function(){
		global $database;
		
		$id = $database-> get("TBL_CUSTOM_BUZZ_USUARIOS","ID",["PERMALINK_PROFILE" => $_GET['ID']]);
		
		date_default_timezone_set('America/Mexico_City');
		$today = date('Y-m-d H:i:s');
		
		if($id=="0"){
			$id = $database-> get("TBL_CUSTOM_BUZZ_USUARIOS","ID",["PERMALINK" => $_GET['ID']]);
			$privado = 1;
			$publico = 0;
		}
		else{
			$privado = 0;
			$publico = 1;
		}
		$database->insert("TBL_CUSTOM_BUZZ_VISITAS_PERFIL_USUARIO", 
			[
				"ID_USUARIO" => $id,
				"FECHA_VISITA" => $today,
				"TARJETA_PRESENTACION" => $privado,
				"SITIO_WEB" => $publico
			]
		);
		$response = ["response"=>"success", "message"=>"Se han Actualizado las vistas"];
		print_r(json_encode($response));
	},$entidad."_update_viewsIndividuales");

// ================ GET URLS REDIRECCION ================= 
	$router->map( 'GET', "$entidad/misTarjetas/", function(){
		global $database, $INSTANCIA;

		$permalink = $_REQUEST["permalink"];
		$data = $database->select("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", 
            ["[>]TBL_CUSTOM_BUZZ_USUARIOS" => ["ID_USUARIO" => "ID"]],
            [
                "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID", 
                "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_USUARIO", 
                "TBL_CUSTOM_BUZZ_USUARIOS.NOMBRE(USUARIO)",
                "CLAVE"
            ], 
            [
                "TBL_CUSTOM_BUZZ_URLS_REDIRECCION.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_BUZZ_USUARIOS.PERMALINK" => $permalink,
                "ORDER" => ["ID" => "DESC"]
            ]
        );
		
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "error" => $database->error()[2]];
		} else {
			$response = ["response" => "success", "message"=>"datos recuperados", "data" => $data];
		}
		
		print_r(json_encode($response));
	}, $entidad."_get_misTarjetas");

// ============== PUT DESCONECTAR USUARIO ==============
	$router->map('PUT', "$entidad/desconectar_tarjeta_usuario/", function() {
		global $database, $INSTANCIA;
		$json = file_get_contents("php://input");
		$data = json_decode($json,true);
		
		$clave = $_REQUEST['clave'];

		if (empty($clave)) {
			echo json_encode(["message" => "Verifica la clave"]);
			return;
		}

		$database->update("TBL_CUSTOM_BUZZ_URLS_REDIRECCION", 
			[
				"ID_USUARIO" => NULL
			],
			["CLAVE" => $clave]
		);
		$response = ["response"=>"success", "message"=>"Tu tarjeta se desconectó correctamente"];

		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			echo json_encode($response);
			return false;
		}

		echo json_encode($response);
			
	}, $entidad."desconectar_tarjeta_usuario");

	// ================  GET SINGLE EMPRESA BY ID=================
	$get_empresa_byid_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_EMPRESAS");
	$get_empresa_byid_buzz->columns = "*";
	$get_empresa_byid_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "ID" => $_REQUEST['idEmpresa'], "ARCHIVADO" => 1]; 
	$router->map( 'GET', "$entidad/empresa/byid/", function(){
		global $get_empresa_byid_buzz;
		
		$response = $get_empresa_byid_buzz->execute();
		
		switch ( $response["data"]["COLOR"] ) {
			case 'Rojo':
				$response["data"]["COLOR"] = '#CC4757';
				break;
			case 'Amarillo':
				$response["data"]["COLOR"] = '#EDB44C';
				break;
			case 'Azul':
				$response["data"]["COLOR"] = '#75AAFF';
				break;
			case 'Morado':
				$response["data"]["COLOR"] = '#A65BEE';
				break;
			case 'Verde':
				$response["data"]["COLOR"] = '#57B770';
				break;
			case 'Rosa':
				$response["data"]["COLOR"] = '#EEA3C8';
				break;
			case 'Negro':
				$response["data"]["COLOR"] = '#000';
				break;
			default:
		}
		print_r(json_encode($response)); 
	}, $entidad."get_empresa_byid_buzz");

	// ================  GET  USUARIOS POR EMPRESA BY EMPRESA ID =================
	$router->map( 'GET', "$entidad/usuarios/por_empresa/", function(){
		global $database;
		$idEmpresa = $_REQUEST["idEmpresa"];

		// Seleccionando tabla de base de datos de los usuarios
		$from_usuarios = "TBL_CUSTOM_BUZZ_USUARIOS";

		// Condicionales para la validación de cada query
		$where_total_usuarios = [
			"TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID" => $idEmpresa
		];
		
		$response["TOTAL_USUARIOS"] = $database->count($from_usuarios, $where_total_usuarios);
	
		print_r(json_encode($response)); 
	}, $entidad."get_usuarios_por_empresa");

// ================  GET USUARIOS BY EMPRESA ID =================
	$router->map( 'GET', "$entidad/empresa/obtener_usuarios/", function() {
		global $database, $INSTANCIA;

		$idEmpresa = $_REQUEST["idEmpresa"];

		$response = array();

		$select = "*";

		$from = "TBL_CUSTOM_BUZZ_USUARIOS";

		$where = [
			// "TBL_CUSTOM_BUZZ_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
			"TBL_CUSTOM_BUZZ_USUARIOS.EMPRESA_ID" => $idEmpresa,
			"TBL_CUSTOM_BUZZ_USUARIOS.ARCHIVADO" => 1
		];

		$results = $database -> select($from, $select, $where);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "error" => $database->error()[2]];
			//return false;
		} else {
			$response = ["response" => "success", "data" => $results];
		}

		print_r(json_encode($response));
	}, $entidad."get_usuarios_by_empresa");

	// ================ GET ALL MOSAICOS EMPRESA ================
	$get_mosaicos_empresa_buzz = new GetDBOperation("TBL_CUSTOM_BUZZ_MOSAICOS");
	$get_mosaicos_empresa_buzz->columns = ["ID", "EMPRESA_ID", "TIPO", "LINK", "TITULO", "IMAGEN", "TELEFONO","CARRUSEL_IMAGENES", "MENSAJE", "TEXTO", "REDES_SOCIALES", "FECHA_INICIO", "FECHA_FIN", "MOSTRAR", "OCULTO", "FECHA_CREACION"];
	$get_mosaicos_empresa_buzz->where = ["ID_INSTANCIA" => $INSTANCIA, "EMPRESA_ID" => $_REQUEST['id'], "ORDER" => "ORDEN"]; 
	$router->map( 'GET', "$entidad/mosaicos_empresa/", function(){
		global $get_mosaicos_empresa_buzz;
		$response = $get_mosaicos_empresa_buzz->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_mosaicos_empresa_buzz");

	$router->map('GET', "$entidad/empresa/habilitar_seccion_sitio_web/", function() {
		global $database;
	
		$empresa_id = isset($_GET['empresa_id']) ? $_GET['empresa_id'] : null;
	
		$data = $database->get("TBL_CUSTOM_BUZZ_EMPRESAS", "HABILITAR_SECCION_SITIO_WEB", [
			"ID" => $empresa_id
		]);
	
	
		$response = ["response" => "success", "habilitar_seccion_sitio_web" => $data];
		echo json_encode($response);
	}, $entidad.'get_habilitar_seccion_sitio_web');	
 
// ===================== Login usuario empresarial ===========================================================	
	$get_empresa_by_permalink_buzz = new GetByDBOperation("TBL_CUSTOM_BUZZ_EMPRESAS");
	$get_empresa_by_permalink_buzz->columns = [
		"ID",
		"ID_INSTANCIA", 
		"NOMBRE", 
		"PERMALINK", 
		"HASHTAG",
		"LOGO_FORMULARIO", 
		"COLOR", 
		"COLORES_DEGRADADO",
		"TAMANO_LOGO",
		"TAMANO_LOGO_EMPRESA"
	];
	$get_empresa_by_permalink_buzz->where = ["PERMALINK" => $_REQUEST['empresa_permalink'], "ID_INSTANCIA" => $INSTANCIA]; 
	$router->map('GET', "$entidad/login/empresa/permalink/", function() {
		global $get_empresa_by_permalink_buzz, $INSTANCIA;
		$response_empresa = $get_empresa_by_permalink_buzz->execute();
		$id_empresa = $response_empresa['data']['ID'];
		$get_usuario_buzz_by_email_permalink_empresa = new GetByDBOperation("TBL_CUSTOM_BUZZ_USUARIOS");
		$get_usuario_buzz_by_email_permalink_empresa->columns =  ["ID", "ID_INSTANCIA", "PERMALINK", "EMAIL"];
		$get_usuario_buzz_by_email_permalink_empresa->where = ["EMAIL" => $_REQUEST["email"],"ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 1, "EMPRESA_ID" => $id_empresa];
		$response = $get_usuario_buzz_by_email_permalink_empresa->execute();
		print_r(json_encode($response));
	}, $entidad . "/login/empresarial_");
	
	// ================ DELETE RED EMPRESA=================
	$router->map('DELETE', "$entidad/redes_empresa/", function() {
		global $INSTANCIA, $database;
	
		$response = ["response" => "success", "message" => "Se ha eliminado la red social de la empresa"];
	
		$link = isset($_GET['link']) ? $_GET['link'] : null;
		$empresa_id = isset($_GET['EMPRESA_ID']) ? $_GET['EMPRESA_ID'] : null;
	
		// Verificar que el link y empresa_id estén presentes
		if (!$link || !$empresa_id) {
			http_response_code(400);
			$response = ["response" => "error", "message" => "Falta el parámetro link o empresa_id"];
			print_r(json_encode($response));
			die();
		}
	
		// Elimina todas las instancias de la red social asociadas a los usuarios dentro de la empresa
		$data = $database->delete('TBL_CUSTOM_BUZZ_USUARIO_REDES_SOCIALES', [
			"LINK" => $link,  // Eliminar por LINK de la red social
			"ID_INSTANCIA" => $INSTANCIA,
			"EMPRESA_ID" => $empresa_id  // Filtrar también por EMPRESA_ID
		]);
	
		// Manejo de errores de la base de datos
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			die();
		}
	
		// Verifica si hubo filas afectadas
		if ($data->rowCount() === 0) {
			http_response_code(404);
			$response = [
				"response" => "error",
				"message" => "Red social no encontrada para los usuarios en esta empresa",
				"data_sent" => [
					"LINK" => $link,
					"ID_INSTANCIA" => $INSTANCIA,
					"EMPRESA_ID" => $empresa_id
				]
			];
		} else {
			$response = [
				"response" => "success",
				"message" => "Se ha eliminado correctamente la red social de todos los usuarios de la empresa.",
				"data_sent" => [
					"LINK" => $link,
					"ID_INSTANCIA" => $INSTANCIA,
					"EMPRESA_ID" => $empresa_id,
					"CELDAS_AFECTADAS" => $data->rowCount(),
				]
			];
		}
	
		print_r(json_encode($response));
		die();
	}, $entidad."delete_redes_empresa");

// ===================UPDATE MOSAICOS EMPRESA=========================
$router->map('PUT', "$entidad/mosaico_empresa/", function() {
    global $INSTANCIA, $database, $USUARIO;

    $json = file_get_contents("php://input"); 
    $mosaico = json_decode($json);

    // Validación de datos
    if (!$mosaico || !isset($mosaico->TIPO) || !isset($mosaico->IDS) || !is_array($mosaico->IDS)) {
        echo json_encode(["response" => "error", "message" => "Datos inválidos"]);
        return;
    }

    $empresa_id = $_REQUEST['empresa_id'];
	$mosaico_ids = $mosaico->IDS;

    // Obtener las propiedades del mosaico que se está editando
    $tipo = $mosaico->TIPO;
    $redes = (isset($mosaico->REDES_SOCIALES) && $mosaico->REDES_SOCIALES === "null") ? null : json_encode($mosaico->REDES_SOCIALES, 1);
    $carrusel = (isset($mosaico->CARRUSEL) && $mosaico->CARRUSEL === "null") ? null : json_encode($mosaico->CARRUSEL, 1);
    $imagen = (isset($mosaico->IMAGEN) && $mosaico->IMAGEN === "null") ? null : $mosaico->IMAGEN;
    $link = (isset($mosaico->LINK) && $mosaico->LINK === "null") ? null : $mosaico->LINK;
    $titulo = (isset($mosaico->TITULO) && $mosaico->TITULO === "null") ? null : $mosaico->TITULO;
    $texto = (isset($mosaico->TEXTO) && $mosaico->TEXTO === "null") ? null : $mosaico->TEXTO;
    $telefono = (isset($mosaico->TELEFONO) && $mosaico->TELEFONO === "null") ? null : $mosaico->TELEFONO;
    $mensaje = (isset($mosaico->MENSAJE) && $mosaico->MENSAJE === "null") ? null : $mosaico->MENSAJE;

    // Construir los datos de actualización
    $updateData = [
        "ID_INSTANCIA" => $INSTANCIA,
        "TIPO" => $tipo,
        "LINK" => $link,
        "REDES_SOCIALES" => $redes,
        "IMAGEN" => $imagen,
        "TELEFONO" => $telefono,
        "CARRUSEL_IMAGENES" => $carrusel,
        "TITULO" => $titulo,
        "MENSAJE" => $mensaje,
        "TEXTO" => $texto,
    ];

	foreach ($mosaico_ids as $mosaico_id) {
    	// Verificar cada campo y agregar condiciones adecuadas
		if (isset($link)) {
			$updatedCount = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS', $updateData,[
				"EMPRESA_ID" => $empresa_id,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $mosaico_id, 
				"LINK" => $link
			]);
		} 

		if (isset($redes)) {
			$updatedCount = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS', $updateData,[
				"EMPRESA_ID" => $empresa_id,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $mosaico_id, 
				"REDES_SOCIALES" => $redes
			]);
		} 

		if (isset($imagen)) {
			$updatedCount = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS', $updateData,[
				"EMPRESA_ID" => $empresa_id,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $mosaico_id, 
				"IMAGEN" => $imagen
			]);
		} 

		if (isset($telefono)) {
			$updatedCount = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS', $updateData,[
				"EMPRESA_ID" => $empresa_id,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $mosaico_id, 
				"TELEFONO" => $telefono
			]);
		} 

		if (isset($carrusel)) {
			$updatedCount = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS', $updateData,[
				"EMPRESA_ID" => $empresa_id,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $mosaico_id, 
				"CARRUSEL_IMAGENES" => $carrusel
			]);
		} 

		if (isset($titulo)) {
			$updatedCount = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS', $updateData,[
				"EMPRESA_ID" => $empresa_id,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $mosaico_id, 
				"TITULO" => $titulo
			]);
		} 

		if (isset($mensaje)) {
			$updatedCount = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS', $updateData,[
				"EMPRESA_ID" => $empresa_id,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $mosaico_id, 
				"MENSAJE" => $mensaje
			]);
		} 

		if (isset($texto)) {
			$updatedCount = $database->update('TBL_CUSTOM_BUZZ_MOSAICOS', $updateData,[
				"EMPRESA_ID" => $empresa_id,
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $mosaico_id, 
				"TEXTO" => $texto
			]);
		} 


		// Manejo de errores
		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "message" => $database->error()[2]];
			echo json_encode($response);
			return;
		}
		$updateCount++;
	}
    // Respuesta exitosa
    $response = [
        "response" => "success",
        "message" => "Se ha actualizado el mosaico",
        "updateData" => $updateData,  // Incluir los datos actualizados
        "data" => $updatedCount->rowCount()
    ];

    echo json_encode($response);
}, $entidad."update_mosaico_empresa");


?>