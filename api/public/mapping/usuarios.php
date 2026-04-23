<?php

$entidad = "public/usuarios";


// =============== GET BY TOKEN ==================

	$getbytoken = new GetDBOperation("TBL_SUPERADMIN_USUARIOS");
	$getbytoken->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL"];
	$getbytoken->where = ["TOKEN"=>$_REQUEST["token"]];
	$router->map( 'GET', "$entidad/getbytoken/", function(  ){
		global $getbytoken;
		
		$response = $getbytoken->execute();
		print_r(json_encode($response));
	}, $entidad."_get_by_token");


// =============== GET INSTANCIAS BY EMAIL  ==================

	$getbyid = new GetDBOperation("TBL_SUPERADMIN_USUARIOS");
	$getbyid->columns = ["HASH", "TITULO", "CSS"];
	$getbyid->join = [
					"[><]TBL_SUPERADMIN_INSTANCIA_USUARIO" => ["ID" => "ID_USUARIO"], 
					"[><]TBL_SUPERADMIN_INSTANCIAS" => ["TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA" => "ID"]
					];
	$getbyid->where = ["EMAIL"=>$_REQUEST["email"], "TBL_SUPERADMIN_INSTANCIAS.ACTIVO" => 1];
	$router->map( 'GET', "$entidad/instanciasbyemail/", function(  ){
		global $getbyid;
		
		$response = $getbyid->execute();
		print_r(json_encode($response));
	}, $entidad."_get_instanciasbyemail");


// =============== EMAIL RECUPERA CONTRASEÑA(MailJet) PANEL CLEVER CLOUD  ==================

		$router->map( 'GET', "$entidad/recuperapass/", function(){
		global $email, $mailjet, $mailjet_resources, $global_kubotixpath, $global_clevercloudpath, $database, $email_result;

		$e = $_REQUEST["email"];
		$tipo = $_REQUEST["tipo"]; //clever o kubotix

		date_default_timezone_set('America/Mexico_City');
		$hora_actual = date('Y-m-d H:i:s');
		$token_timeout =  date('Y-m-d H:i:s', strtotime($hora_actual . ' + 20 minutes'));

		$email_token = md5($e.microtime());
		$r_update = $database->update("TBL_SUPERADMIN_USUARIOS", 
			["TOKEN" => $email_token, "TOKEN_TIMEOUT" => $token_timeout],
			["EMAIL" => $e]
		);
		$nombre=$database->select("TBL_SUPERADMIN_USUARIOS", "NOMBRE", ["EMAIL"=>$e]);

		if (!$r_update->rowCount()) {
			$response["response"]	=	"error";
			$response["message"]	=	"Usuario no encontrado";
			print_r(json_encode($response));
			die();
		}

		

		if ($tipo == "clever"){
			$str_from_name = "Clever Cloud";
			$str_from_email = "no-responder@clevercloudapp.com";
			$str_asunto = "Clever Cloud - Recupera contraseña";
			$template_id = 4527512;
			$url_link = $global_clevercloudpath . "/login/nuevo-password.php?t=" . $email_token;
		}
		else if ($tipo == "kubotix"){
			$str_from_name = "Kubotix";
			$str_from_email = "no-responder@kubotix.com";
			$str_asunto = "Kubotix - Recupera contraseña";
			$template_id = 5118239;
			$url_link = $global_kubotixpath . "/login/nuevo-password.php?t=" . $email_token;
		}

		$additional_variables = [
			"name"=>$nombre[0],
			"link"=>$url_link,
		];

		$body = [
		    'Messages' => [
		      [
		        'From' => [
		          'Email' =>$str_from_email,
		          'Name' => $str_from_name,
		        ],
		        'To' => [
		          [
		            'Email' => $e,
		            'Name' => 'Usuario'
		          ]
		        ],
		        'TemplateID' => $template_id,
		        'TemplateLanguage'=> true,
		        'Subject' => $str_asunto,
		        'Variables' => $additional_variables
		        
		      ]
		    ]
		  ];

		  $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		

		$response["response"] = "success";
		$response["message"] = "Correo enviado";
		
		print_r(json_encode($response));

	}, $entidad."_recuperapass");

/* =============== EMAIL RECUPERA CONTRASEÑA  ==================

		$router->map( 'GET', "$entidad/recuperapass/", function(){
		global $email, $sendgrid, $global_clevercloudpath, $database;

		$e = $_REQUEST["email"];

		$email_token = md5($e.microtime());
		$r_update = $database->update("TBL_SUPERADMIN_USUARIOS", ["TOKEN" => $email_token], ["EMAIL" => $e]);

		if (!$r_update->rowCount()) {
			$response["response"]	=	"error";
			$response["message"]	=	"Usuario no encontrado";
			print_r(json_encode($response));
			die();
		}

		// $email = new \SendGrid\Mail\Mail(); 
		$email->setFrom("no-responder@clevercloudapp.com", "Clever Cloud");
		$email->setSubject("Clever Cloud - Recupera contraseña");
		$email->addTo($e, "Usuario", ["link"=>$global_clevercloudpath."/login/cambia-password?t=".$email_token]);
		// $email->addContent("text/plain", "and easy to do anywhere, even with PHP");
		// $email->addContent(
		//     "text/html", "<strong>and easy to do anywhere, even with PHP</strong>"
		// );
		$email->setTemplateId("d-8bc4af3eca8b45fdb504fa9601d37143");

		// $sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
		try {
		    $sendgrid->send($email);
		    // print $response->statusCode() . "\n";
		    // print_r($response->headers());
		    // print $response->body() . "\n";
		} catch (Exception $e) {
		    // echo 'Caught exception: '. $e->getMessage() ."\n";
		}

		$response["response"] = "success";
		$response["message"] = "Correo envíado";
		print_r(json_encode($response));

	}, $entidad."_recuperapass");*/


// =============== UPDATE PASSWORD  ==================

	$router->map( 'PUT', "$entidad/password/", function(){
		global $database, $TOKEN, $INSTANCIA;

		$response	=	array(); 
		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 

		$token = $objeto->TOKEN;
		$password = $objeto->PASSWORD;

		if (is_null($token) or $token == "") { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Token inválido";
			print(json_encode($response));
			die();
		}

		if (is_null($password) or $password == "") { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Password inválido";
			print(json_encode($response));
			die();
		}

		$validation = (preg_match('/[A-Z]+/', $password) && preg_match('/[\d]+/', $password) && strlen($password) >= 8);

		if (!$validation) {
			$response["response"]	=	"error";
			$response["message"]	=	"Password no cumple los parámetros de seguridad";
			print(json_encode($response));
			die();
		}

		// Validamos el TOKEN TIMEOUT, es decir, que el token tenga menos de 20 minutos
		
		$token_timeout = $database->get("TBL_SUPERADMIN_USUARIOS", "TOKEN_TIMEOUT", ["TOKEN"=>$token]);
		date_default_timezone_set('America/Mexico_City');
		$objetivo = strtotime($token_timeout);
		$ahora = time();

		// Comparar si el datetime objetivo ha vencido
		if ($objetivo < $ahora) {
			$response["response"]	=	"error";
			$response["message"]	=	"El TOKEN ha caducado, intentan recuperar tu contraseña de nuevo";
			print(json_encode($response));
			die();
		}

		$response = array(); 
		$password = password_hash($password, PASSWORD_DEFAULT);

		$data = $database->update(
			"TBL_SUPERADMIN_USUARIOS", 
			[
				"PASSWORD" => $password,
				"TOKEN" => NULL,
				"TOKEN_TIMEOUT" => NULL,
			], 
			["TOKEN"=>$token] 
		);

		if ($database->error()[2]) { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Error al actualizar password";
			print(json_encode($response));
			die();
		}

		if ($data->rowCount()) {
			$response["response"]	=	"success";
			$response["message"]	=	"Password actualizado";	
		}
		else {
			$response["response"]	=	"error";
			$response["message"]	=	"Usuario no encontrado";
		}
		print(json_encode($response));

	}, $entidad."_update_password");


// =============== LOGIN  ==================

	$router->map( 'GET', "$entidad/login/", function(){
		global $database, $TOKEN, $INSTANCIA;

		$email = $_REQUEST["email"];
		$pass = $_REQUEST["pass"];

		$response = array(); 
		$data = array();
		// print_r("$TOKEN - $INSTANCIA");
		$data = $database->get(
			"TBL_SUPERADMIN_INSTANCIA_USUARIO", // FROM 
			[
				"[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"],
				"[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]
				
			], //INNER JOIN
			[
				"TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_USUARIO",
				"TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
				"TBL_SUPERADMIN_USUARIOS.PASSWORD",
				"TBL_SUPERADMIN_USUARIOS.USUARIO",
				"TBL_SUPERADMIN_USUARIOS.EMAIL",
				"TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA",
				"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.HASH",
				"TBL_SUPERADMIN_INSTANCIAS.CSS",
				"TBL_SUPERADMIN_INSTANCIAS.TIPO",
				"TBL_SUPERADMIN_INSTANCIAS.ACTIVO(INSTANCIA_ACTIVO)",
				"TBL_SUPERADMIN_USUARIOS.ACTIVO(USUARIO_ACTIVO)"
				
			], // SELECT
			["EMAIL"=>$email,"TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA"=>$INSTANCIA] //WHERE
		);

		$existBranding = $database->has("TBL_SUPERADMIN_INSTANCIAS_IMAGENES",["ID_INSTANCIA"=>$data["ID_INSTANCIA"]]);
		//$response["last"]=$database->last();
		// print_r($database->last());
		$verify = password_verify($pass, $data["PASSWORD"]);

		if ( ! $data ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"No existe el usuario";
		}
		else if ( ! $verify ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"Login inválido, vuleva a escribir su contraseña";
		}
		else if ( ! $data["INSTANCIA_ACTIVO"] ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"La instancia " . $data['TITULO_INSTANCIA'] . " se encuentra inactiva";
		}
		else if ( ! $data["USUARIO_ACTIVO"] ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"El usuario " . $data['NOMBRE_USUARIO'] . " se encuentra inactivo";
		}
		else if ($database->error()[2]) { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Error al intentar obtener datos";
			$response["errors"]		=	$database->error()[2];
		}
		else if ( ! $existBranding ) { // Debe existir un COLOR y LOGOTIPOS de la INSTANCIA
			$response["response"]	=	"error";
			$response["message"]	=	"Es necesario configurar este negocio, ponte en contacto con tu administrador";
		}
		else{
			unset($data["PASSWORD"]);
		
			$hash = md5(date("YmdHis").$data["ID_USUARIO"]);
			$sesion = [
				"ID_USUARIO"=>$data["ID_USUARIO"],
				"ID_INSTANCIA"=>$INSTANCIA,
				"ACTIVA"=>1,
				"HASH"=>$hash
			];
			$database->insert("TBL_SUPERADMIN_SESIONES", $sesion);
			if ($database->error()[2]) { //error en db
				$response["response"]	=	"error";
				$response["message"]	=	"Detectamos una sesión, por seguridad, espere un minuto para volver a intentar iniciar sesión";
				$response["errors"]		=	$database->error()[2];
				print_r(json_encode($response));
				die();
			}
			$data["HASH"] = $hash;

			$response["response"]	=	"success";
			$response["message"]	=	"Login correcto";
			$response["data"]		=	$data;	
		}

		print_r(json_encode($response));
	}, $entidad."_login");

// =============== EMAIL RECUPERA CONTRASEÑA(MailJet) USUARIOS PUBLICOS ==================

		$router->map( 'GET', "$entidad/recuperapass/usuarios/publicos/", function(){
		global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
		$data_personalizable=$database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG",["KEY","VALUE"],["ID_INSTANCIA"=>$INSTANCIA, "KEY"=>"MailjetPersonalizado"]);		
		$e = $_REQUEST["email"];
		$link=$_REQUEST["link"];
		$einstancia=$_REQUEST["einstancia"];
		$template=(int)$_REQUEST["template"];
		$titulo_instancia=$_REQUEST["titulo"];
		$tipo=$_REQUEST["tipo"];
		if($data_personalizable != false)
		{
			$data_template['info'] = json_decode($data_personalizable['VALUE'], true);
			$asunto =$data_template['info']['asunto'];
		}else
		{
			if($tipo == "recupera")
			{
				$asunto=''.$titulo_instancia." - Recupera contraseña";
			}else{
				$asunto=''.$titulo_instancia." - Asignacion contraseña";
			}
			
		}

		$email_token= md5($e.microtime());
		$r_update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", ["TOKEN" => $email_token],["EMAIL" => $e,"ID_INSTANCIA" => $INSTANCIA]);
		$nombre=$database->select("TBL_WEBSITE_USUARIOS_PUBLICOS", "NOMBRE", ["EMAIL"=>$e, "ID_INSTANCIA" => $INSTANCIA]);

		if (!$r_update->rowCount()) {
			$response["response"]	=	"error";
			$response["message"]	=	"Usuario no encontrado";
			print_r(json_encode($response));
			die();
		}
		if($tipo == "recupera")
		{
			$email_token=$email_token;
		}else{
			$email_token=$email_token."&tipo=asigna";
		}
		$additional_variables = [
			"name"=>$nombre[0],
			"link"=>''.$link.'&t='.$email_token
		];

		$body = [
		    'Messages' => [
		      [
		        'From' => [
		          'Email' =>''.$einstancia,
		          'Name' => ''.$titulo_instancia
		        ],
		        'To' => [
		          [
		            'Email' => $e,
		            'Name' => 'Usuario'
		          ]
		        ],
		        'TemplateID' => $template,
		        'TemplateLanguage'=> true,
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

	}, $entidad."_recuperapass_usuarios_publicos");

// ==== EMAIL RECUPERA CONTRASEÑA(MailJet) USUARIOS PUBLICOS UN DATO(email) =======

		$router->map( 'GET', "$entidad/recuperapass/usuario/publicos/", function(){
		global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
		$instancias=$database->get("TBL_SUPERADMIN_INSTANCIAS",["TITULO","LINK_TOKEN","EMAIL_INSTANCIA","ID_TEMPLATE_MAILJET"],["ID"=>$INSTANCIA]);
		$data_personalizable=$database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG",["KEY","VALUE"],["ID_INSTANCIA"=>$INSTANCIA, "KEY"=>"MailjetPersonalizado"]);	
		$e = $_REQUEST["email"];
		$link=$instancias["LINK_TOKEN"];
		$einstancia=$instancias["EMAIL_INSTANCIA"];
		$template=(int)$instancias["ID_TEMPLATE_MAILJET"];
		$titulo_instancia=$instancias["TITULO"];
		if($data_personalizable != false)
		{
			$data_template['info'] = json_decode($data_personalizable['VALUE'], true);
			$asunto =$data_template['info']['asunto'];
		}else
		{
			$asunto=''.$titulo_instancia." - Recupera contraseña";
		}
		
		$email_token= md5($e.microtime());
		$r_update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", ["TOKEN" => $email_token],["EMAIL" => $e,"ID_INSTANCIA" => $INSTANCIA]);
		$nombre=$database->select("TBL_WEBSITE_USUARIOS_PUBLICOS", "NOMBRE", ["EMAIL"=>$e, "ID_INSTANCIA" => $INSTANCIA]);

		if (!$r_update->rowCount()) {
			$response["response"]	=	"error";
			$response["message"]	=	"Usuario no encontrado";
			print_r(json_encode($response));
			die();
		}

		$additional_variables = [
			"name"=>$nombre[0],
			"link"=>''.$link.'&t='.$email_token
		];

		$body = [
		    'Messages' => [
		      [
		        'From' => [
		          'Email' =>''.$einstancia,
		          'Name' => ''.$titulo_instancia
		        ],
		        'To' => [
		          [
		            'Email' => $e,
		            'Name' => 'Usuario'
		          ]
		        ],
		        'TemplateID' => $template,
		        'TemplateLanguage'=> true,
		        'Subject' => $asunto,
		        'Variables' => $additional_variables
		        
		      ]
		    ]
		  ];

		  $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

		$response["response"] = "success";
		$response["message"] = "Correo enviado";
		print_r(json_encode($response));

	}, $entidad."_recuperapass_usuario_publicos");

// =============== LOGIN USUARIOS PUBLICOS  ==================
	$router->map( 'GET', "$entidad/login/usuarios/publicos/", function(){
		global $database, $TOKEN, $INSTANCIA;

		$email = $_REQUEST["email"];
		$pass = $_REQUEST["pass"];

		$response = array(); 
		$data = array();
		$cliente = array();
		 //print_r("$TOKEN - $INSTANCIA");
		$data = $database->get(
			"TBL_WEBSITE_USUARIOS_PUBLICOS", // FROM 
			[
				"[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]
			], //INNER JOIN
			[
				"TBL_WEBSITE_USUARIOS_PUBLICOS.ID(ID_USUARIO)",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.APELLIDOS",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.PASSWORD",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.USUARIO",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
				"TBL_SUPERADMIN_INSTANCIAS.ID",
				"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.HASH",
				"TBL_SUPERADMIN_INSTANCIAS.CSS",
					
			], // SELECT
			["EMAIL"=>$email,"ID_INSTANCIA"=>$INSTANCIA] //WHERE
		);

		$variable_global = $database -> select("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[><]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        [
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                        ],
                                        [
                                            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "LOGIN_SITIO",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "VALIDAR_CLIENTE_USUARIO_PUBLICO"
                                        ]
        );

        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

		$cliente = false;
		
        if($variable_global)
        {
            $variable_global = array_reduce($variable_global, function($variable, $variable_arreglo)
            {
                if($variable_arreglo["TIPO_DATO"] == "boolean")
                {
                    $variable[$variable_arreglo["CLAVE"]] = filter_var($variable_arreglo["VALOR"], FILTER_VALIDATE_BOOLEAN);
                }
                elseif($variable_arreglo["TIPO_DATO"] == "integer")
                {
                    $variable[$variable_arreglo["CLAVE"]] = intval($variable_arreglo["VALOR"]);
                }
                elseif($variable_arreglo["TIPO_DATO"] == "decimal")
                {
                    $variable[$variable_arreglo["CLAVE"]] = floatval($variable_arreglo["VALOR"]);
                }
                elseif($variable_arreglo["TIPO_DATO"] == "array")
                {
                    $variable[$variable_arreglo["CLAVE"]] = json_decode($variable_arreglo["VALOR"], true);;
                }
                else
                {
                    $variable[$variable_arreglo["CLAVE"]] = $variable_arreglo["VALOR"];
                }
                return $variable;
            }, array());

			if($variable_global["VALIDAR_CLIENTE_USUARIO_PUBLICO"])
			{
				$cliente = $database->has(
					"TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS", //FROM
					[
						"[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"]
					], // LEFT JOIN
					[
						"TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_USUARIO_PUBLICO" => $data["ID_USUARIO"],
						"TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
						"TBL_NODUM_COMERCIAL_CLIENTES.ARCHIVADO" => 0,
						"TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ARCHIVADO" => 0,
					] // WHERE
				);
			}
        }


		// print_r($database->last());
		$verify = password_verify($pass, $data["PASSWORD"]);

		if ( ! $data ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"No existe el usuario";
		}
		else if ( ! $verify ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"Login inválido, vuelva a escribir su contraseña";
		}
		else if ( ! $cliente && $variable_global["VALIDAR_CLIENTE_USUARIO_PUBLICO"]) {
			$response["response"]	=	"warning";
			$response["message"]	=	"El usuario no existe";
		}
		else if ($database->error()[2]) { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Error al intentar obtener datos";
			$response["errors"]		=	$database->error()[2];
		}
		else{
			unset($data["PASSWORD"]);
		
			$hash = md5(date("YmdHmi").$data["ID_USUARIO"]);
			$sesion = [
				"ID_USUARIO"=>$data["ID_USUARIO"],
				"ACTIVA"=>1,
				"HASH"=>$hash
			];
			$database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", $sesion);
			valida_error_medoo_and_die();
			$data["HASH"] = $hash;

			$response["response"]	=	"success";
			$response["message"]	=	"Login correcto";
			$response["data"]		=	$data;	
		}

		print_r(json_encode($response));
	}, $entidad."_login_usuarios_publicos");


	// =============== LOGIN USUARIOS PUBLICOS  ==================
	$router->map( 'GET', "$entidad/login/usuarios/publicos/fundacion-en-cuentos/", function(){
		global $database, $TOKEN, $INSTANCIA;

		$email = $_REQUEST["email"];
		$pass = $_REQUEST["pass"];

		$response = array(); 
		$data = array();
		$cliente = array();
		 //print_r("$TOKEN - $INSTANCIA");
		$data = $database->get(
			"TBL_WEBSITE_USUARIOS_PUBLICOS", // FROM 
			[
				"[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]
			], //INNER JOIN
			[
				"TBL_WEBSITE_USUARIOS_PUBLICOS.ID(ID_USUARIO)",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.APELLIDOS",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.PASSWORD",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.USUARIO",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
				"TBL_SUPERADMIN_INSTANCIAS.ID",
				"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.HASH",
				"TBL_SUPERADMIN_INSTANCIAS.CSS",
					
			], // SELECT
			["EMAIL"=>$email,"ID_INSTANCIA"=>$INSTANCIA,"TBL_WEBSITE_USUARIOS_PUBLICOS.ACTIVO"=>1] //WHERE
		);

		$variable_global = $database -> select("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[><]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        [
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                        ],
                                        [
                                            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "LOGIN_SITIO",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "VALIDAR_CLIENTE_USUARIO_PUBLICO"
                                        ]
        );

        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

		$cliente = false;
		
        if($variable_global)
        {
            $variable_global = array_reduce($variable_global, function($variable, $variable_arreglo)
            {
                if($variable_arreglo["TIPO_DATO"] == "boolean")
                {
                    $variable[$variable_arreglo["CLAVE"]] = filter_var($variable_arreglo["VALOR"], FILTER_VALIDATE_BOOLEAN);
                }
                elseif($variable_arreglo["TIPO_DATO"] == "integer")
                {
                    $variable[$variable_arreglo["CLAVE"]] = intval($variable_arreglo["VALOR"]);
                }
                elseif($variable_arreglo["TIPO_DATO"] == "decimal")
                {
                    $variable[$variable_arreglo["CLAVE"]] = floatval($variable_arreglo["VALOR"]);
                }
                elseif($variable_arreglo["TIPO_DATO"] == "array")
                {
                    $variable[$variable_arreglo["CLAVE"]] = json_decode($variable_arreglo["VALOR"], true);;
                }
                else
                {
                    $variable[$variable_arreglo["CLAVE"]] = $variable_arreglo["VALOR"];
                }
                return $variable;
            }, array());

			if($variable_global["VALIDAR_CLIENTE_USUARIO_PUBLICO"])
			{
				$cliente = $database->has(
					"TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS", //FROM
					[
						"[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"]
					], // LEFT JOIN
					[
						"TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_USUARIO_PUBLICO" => $data["ID_USUARIO"],
						"TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
						"TBL_NODUM_COMERCIAL_CLIENTES.ARCHIVADO" => 0,
						"TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS.ARCHIVADO" => 0,
					] // WHERE
				);
			}
        }


		// print_r($database->last());
		$verify = password_verify($pass, $data["PASSWORD"]);

		if ( ! $data ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"No existe el usuario";
		}
		else if ( ! $verify ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"Login inválido, vuelva a escribir su contraseña";
		}
		else if ( ! $cliente && $variable_global["VALIDAR_CLIENTE_USUARIO_PUBLICO"]) {
			$response["response"]	=	"warning";
			$response["message"]	=	"El usuario no existe";
		}
		else if ($database->error()[2]) { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Error al intentar obtener datos";
			$response["errors"]		=	$database->error()[2];
		}
		else{
			unset($data["PASSWORD"]);
		
			$hash = md5(date("YmdHmi").$data["ID_USUARIO"]);
			$sesion = [
				"ID_USUARIO"=>$data["ID_USUARIO"],
				"ACTIVA"=>1,
				"HASH"=>$hash
			];
			$database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", $sesion);
			valida_error_medoo_and_die();
			$data["HASH"] = $hash;

			$response["response"]	=	"success";
			$response["message"]	=	"Login correcto";
			$response["data"]		=	$data;	
		}

		print_r(json_encode($response));
	}, $entidad."_login_usuarios_publicos_fundacion_en_cuentos");

// ==============USUARIO GOOGLE=====================
	$router->map('post',"$entidad/usuario/google",function(){
		global $database, $INSTANCIA;

		$token_url = "https://oauth2.googleapis.com/token";
		$user_info_url = "https://www.googleapis.com/oauth2/v1/userinfo?access_token=";
		$client_id = "174317571218-mpkgu7bbciieo7a0arood8mvihf9fm90.apps.googleusercontent.com";
		$client_secret = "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";

		$data = json_decode(file_get_contents("php://input"), true);
		if (!isset($data['code'])) {
			print_r(json_encode(["response" => 'warning', "message" => "No se recibió el codigo"]));
			exit;
		}

		$code = $data['code'];

		$params = [
			"code" => $code,
			"client_id" => $client_id,
			"client_secret" => $client_secret,
			"redirect_uri" => "postmessage", //Para no redireccionar
			"grant_type" => "authorization_code",
		]; 

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $token_url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$error = curl_error($ch);
		curl_close($ch);

		if ($response === false || $http_code !== 200) {
			print_r(json_encode(["response" => "error","message" => "Error en el servicio de Google", "status" => $http_code, "details" => $error,"data" => $response])) ;
			exit;
		}

		$result = json_decode($response, true);
		
		if(!isset($result['access_token'])){
			print_r(json_encode(["response" => "error","message" => "Token de acceso denegado"])) ;
			exit;
		}

		$access_token = $result['access_token'];

		$ch = curl_init();
		curl_setopt($ch,CURLOPT_URL,$user_info_url.$access_token);
		curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
		$response_user = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$error = curl_error($ch);
		curl_close($ch);

		if ($response === false || $http_code !== 200) {
			print_r(json_encode(["response" => "error","message" => "Error Con el usuario de Google", "status" => $http_code, "details" => $error,"data" => $response])) ;
			exit;
		}

		$payload = json_decode($response_user,true);
		
		//  Optener datos del usuario
		$data = $database->get(
			"TBL_WEBSITE_USUARIOS_PUBLICOS", // FROM 
			[
				"[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]
			], //INNER JOIN
			[
				"TBL_WEBSITE_USUARIOS_PUBLICOS.ID(ID_USUARIO)",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.APELLIDOS",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.USUARIO",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
				"TBL_SUPERADMIN_INSTANCIAS.ID",
				"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.HASH",
				"TBL_SUPERADMIN_INSTANCIAS.CSS",
					
			], // SELECT
			["EMAIL"=>$payload['email'],"ID_INSTANCIA"=>$INSTANCIA] //WHERE
		);

		if ( ! $data ) {
			print_r(json_encode(["response" => 'warning', "message" => "No existe el usuario"]));
			exit;
		}
		if ($database->error()[2]) { //error en db
			print_r(json_encode(["response" => 'error', "message" => "Error al intentar obtener datos","errors" => $database->error()[2]]));
			exit;
		}
		
		$hash = md5(date("YmdHmi").$data["ID_USUARIO"]);
		$sesion = [
			"ID_USUARIO"=>$data["ID_USUARIO"],
			"ACTIVA"=>1,
			"HASH"=>$hash
		];

		$database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", $sesion);
		valida_error_medoo_and_die();
		$data["HASH"] = $hash;
		

		print_r(json_encode(["response" => 'success', "message" => "Login correcto","data" => $data]));

	},$entidad . '_login_usuario_google');

// ==============USUARIO GOOGLE MOBILE=====================
	$router->map('post',"$entidad/usuario/google-mobile",function(){
		global $database, $INSTANCIA;

	$token_url = "https://oauth2.googleapis.com/token";
	$user_info_url = "https://www.googleapis.com/oauth2/v1/userinfo?access_token=";
	$client_id = "174317571218-mpkgu7bbciieo7a0arood8mvihf9fm90.apps.googleusercontent.com";
	$client_secret = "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";

	$data = json_decode(file_get_contents("php://input"), true);
	if (!isset($data['code'])) {
		print_r(json_encode(["response" => 'warning', "message" => "No se recibió el codigo"]));
		exit;
	}

	$code = $data['code'];
	
	// MOBILE-SPECIFIC: Siempre usar redirect_uri vacío para mobile apps
	// Los códigos de autorización de mobile apps (serverAuthCode) requieren redirect_uri vacío
	$redirect_uri = "";

	$params = [
		"code" => $code,
		"client_id" => $client_id,
		"client_secret" => $client_secret,
		"redirect_uri" => $redirect_uri,
		"grant_type" => "authorization_code",
	];

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $token_url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$error = curl_error($ch);
		curl_close($ch);

		if ($response === false || $http_code !== 200) {
			print_r(json_encode(["response" => "error","message" => "Error en el servicio de Google", "status" => $http_code, "details" => $error,"data" => $response])) ;
			exit;
		}

		$result = json_decode($response, true);
		
		if(!isset($result['access_token'])){
			print_r(json_encode(["response" => "error","message" => "Token de acceso denegado"])) ;
			exit;
		}

		$access_token = $result['access_token'];

		$ch = curl_init();
		curl_setopt($ch,CURLOPT_URL,$user_info_url.$access_token);
		curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
		$response_user = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$error = curl_error($ch);
		curl_close($ch);

		if ($response === false || $http_code !== 200) {
			print_r(json_encode(["response" => "error","message" => "Error Con el usuario de Google", "status" => $http_code, "details" => $error,"data" => $response])) ;
			exit;
		}

		$payload = json_decode($response_user,true);
		
		//  Optener datos del usuario
		$data = $database->get(
			"TBL_WEBSITE_USUARIOS_PUBLICOS", // FROM 
			[
				"[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]
			], //INNER JOIN
			[
				"TBL_WEBSITE_USUARIOS_PUBLICOS.ID(ID_USUARIO)",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.APELLIDOS",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.USUARIO",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
				"TBL_SUPERADMIN_INSTANCIAS.ID",
				"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.HASH",
				"TBL_SUPERADMIN_INSTANCIAS.CSS",
					
			], // SELECT
			["EMAIL"=>$payload['email'],"ID_INSTANCIA"=>$INSTANCIA] //WHERE
		);

		if ( ! $data ) {
			print_r(json_encode(["response" => 'warning', "message" => "No existe el usuario"]));
			exit;
		}
		if ($database->error()[2]) { //error en db
			print_r(json_encode(["response" => 'error', "message" => "Error al intentar obtener datos","errors" => $database->error()[2]]));
			exit;
		}
		
		$hash = md5(date("YmdHmi").$data["ID_USUARIO"]);
		$sesion = [
			"ID_USUARIO"=>$data["ID_USUARIO"],
			"ACTIVA"=>1,
			"HASH"=>$hash
		];

		$database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", $sesion);
		valida_error_medoo_and_die();
		$data["HASH"] = $hash;
		

		print_r(json_encode(["response" => 'success', "message" => "Login correcto","data" => $data]));

	},$entidad . '_login_usuario_google_mobile');

// =============== GET CONTRASEÑA USUARIO PUBLICO BY TOKEN ==================

	$getbytoken_usuario_publico = new GetDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS");
	$getbytoken_usuario_publico->columns = ["ID", "USUARIO", "EMAIL", "PASSWORD"];
	$getbytoken_usuario_publico->where = ["TOKEN"=>$_REQUEST["t"], "ID_INSTANCIA"=>$INSTANCIA];
	$router->map( 'GET', "$entidad/getbytoken/usuario/publico/", function(  ){
		global $getbytoken_usuario_publico, $INSTANCIA;
		
		$response = $getbytoken_usuario_publico->execute();
		print_r(json_encode($response));
	}, $entidad."_get_by_token_usuario_publico");

// =============== UPDATE PASSWORD USUARIOS PUBLICOS ==================

	$router->map( 'PUT', "$entidad/password/usuarios/publico/", function(){
		global $database, $TOKEN, $INSTANCIA;

		$response	=	array(); 
		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 

		$token = $objeto->TOKEN;
		$password = $objeto->PASSWORD;

		if (is_null($token) or $token == "") { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Token inválido";
			print(json_encode($response));
			die();
		}

		if (is_null($password) or $password == "") { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Password inválido";
			print(json_encode($response));
			die();
		}

		$validation = (preg_match('/[A-Z]+/', $password) && preg_match('/[\d]+/', $password) && strlen($password) >= 8);

		if (!$validation) {
			$response["response"]	=	"error";
			$response["message"]	=	"Password no cumple los parámetros de seguridad";
			print(json_encode($response));
			die();
		}

		$response = array(); 
		$password = password_hash($password, PASSWORD_DEFAULT);

		$data = $database->update(
			"TBL_WEBSITE_USUARIOS_PUBLICOS", 
			[
				"PASSWORD" => $password,
				"TOKEN" => NULL,
			], 
			["TOKEN"=>$token] 
		);

		if ($database->error()[2]) { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Error al actualizar password";
			print(json_encode($response));
			die();
		}

		if ($data->rowCount()) {
			$response["response"]	=	"success";
			$response["message"]	=	"Password actualizado";	
		}
		else {
			$response["response"]	=	"error";
			$response["message"]	=	"Usuario no encontrado";
		}
		print(json_encode($response));

	}, $entidad."_update_password_usuarios_publicos");

// ================  GET SINGLE USUARIO PUBLICO DETALLES =========
	$get_usuario_publico = new GetByDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS");
	$get_usuario_publico->columns = ["TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE", "TBL_WEBSITE_USUARIOS_PUBLICOS.APELLIDOS","TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL","USUARIO","LINK_TOKEN","EMAIL_INSTANCIA","ID_TEMPLATE_MAILJET","TITULO","TBL_WEBSITE_USUARIOS_PUBLICOS.ID", "TBL_WEBSITE_USUARIOS_PUBLICOS.TELEFONO"];
	$get_usuario_publico->join = [ "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"] ];
	$get_usuario_publico->where = ["TBL_WEBSITE_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL" => $_REQUEST['email']]; 
	$router->map( 'GET', "$entidad/get/usuario/", function(){
		global $get_usuario_publico;
		$response = $get_usuario_publico->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_usuario_publico");

// =============== LOGIN USUARIOS PUBLICOS  VINDGROUP==================

	$router->map( 'GET', "$entidad/login/usuarios/publicos/vindgroup/", function(){
		global $database, $TOKEN, $INSTANCIA;

		$email = $_REQUEST["email"];
		$pass = $_REQUEST["pass"];

		$response = array(); 
		$data = array();
		 //print_r("$TOKEN - $INSTANCIA");
		$comprobar_email = $database->get(
			"TBL_CUSTOM_VINDGROUP_CLIENTES_USUARIOS", // FROM 
			["EMAIL(ENCARGADO_CORREO)","ID(ID_CLIENTE)"], // SELECT
			["EMAIL"=>$email,"ID_INSTANCIA"=>$INSTANCIA] //WHERE
		);
		if($comprobar_email){
		$data = $database->get(
			"TBL_WEBSITE_USUARIOS_PUBLICOS", // FROM 
			[
				"[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
			], //INNER JOIN
			[
				"TBL_WEBSITE_USUARIOS_PUBLICOS.ID(ID_USUARIO)",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.PASSWORD",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.USUARIO",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.IMAGEN",
				"TBL_SUPERADMIN_INSTANCIAS.ID",
				"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.HASH",
				"TBL_SUPERADMIN_INSTANCIAS.CSS",
					
			], // SELECT
			["EMAIL"=>$email,"ID_INSTANCIA"=>$INSTANCIA] //WHERE
		);		
		}else{
		$comprobar_email = $database->get(
			"TBL_CUSTOM_VINDGROUP_PROYECTOS", // FROM 
			["ENCARGADO_CORREO","ID(ID_CLIENTE)"], // SELECT
			["ENCARGADO_CORREO"=>$email,"ID_INSTANCIA"=>$INSTANCIA] //WHERE
		);
		
		$data = $database->get(
			"TBL_WEBSITE_USUARIOS_PUBLICOS", // FROM 
			[
				"[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
			], //INNER JOIN
			[
				"TBL_WEBSITE_USUARIOS_PUBLICOS.ID(ID_USUARIO)",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.PASSWORD",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.USUARIO",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
				"TBL_WEBSITE_USUARIOS_PUBLICOS.IMAGEN",
				"TBL_SUPERADMIN_INSTANCIAS.ID",
				"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
				"TBL_SUPERADMIN_INSTANCIAS.HASH",
				"TBL_SUPERADMIN_INSTANCIAS.CSS",
					
			], // SELECT
			["EMAIL"=>$email,"ID_INSTANCIA"=>$INSTANCIA] //WHERE
		);
		
		}
		// print_r($database->last());
		$verify = password_verify($pass, $data["PASSWORD"]);

		if ( ! $data ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"No existe el usuario";
		}
		else if ( ! $verify ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"Login inválido, vuelva a escribir su contraseña";
		}
		else if ($database->error()[2]) { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Error al intentar obtener datos";
			$response["errors"]		=	$database->error()[2];
		}
		else{
			unset($data["PASSWORD"]);
		
			$hash = md5(date("YmdHmi").$data["ID_USUARIO"]);
			$sesion = [
				"ID_USUARIO"=>$data["ID_USUARIO"],
				"ACTIVA"=>1,
				"HASH"=>$hash
			];
			$database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", $sesion);
			valida_error_medoo_and_die();
			$data["HASH"] = $hash;

			$response["response"]	=	"success";
			$response["message"]	=	"Login correcto";
			if ($comprobar_email){
				$response["data"]		=	array_merge($data, $comprobar_email); 	
			}else{
				$response["data"]		=	array_merge($data); 	
			}
				
		}

		print_r(json_encode($response));
	}, $entidad."_login_usuarios_publicos_vindgroup");

// =============== EMAIL COTIZACION VINDGROUP ==================

		$router->map( 'GET', "$entidad/cotizacion/vindgroup/", function(){
		global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
		$data_personalizable=$database->get("TBL_CUSTOM_VINDGROUP_PROYECTOS_COTIZACION",["ENCARGADO_CORREO"],["ID"=>$_REQUEST["id"]]);
		$cotizaciones = $_REQUEST["cotizaciones"];	
		$fecha_limite = $_REQUEST["fecha_limite"];
		$mensaje=$_REQUEST["mensaje"];
		$template=(int)$_REQUEST["template"];
		if(!$data_personalizable)
		{
			$response["response"] = "error";
			$response["message"] = "Correo no enviado";
			print_r(json_encode($response));
			die();			
		}else
		{
		$additional_variables = [
			"fecha_limite"=>$fecha_limite,
			"mensaje"=>$mensaje,
			"cotizaciones"=>$cotizaciones
		];		
		$body = [
		    'Messages' => [
		      [
		        'From' => [
		          'Email' =>'no-responder@clevercloudapp.com',
		          'Name' => 'Vindgroup'
		        ],
		        'To' => [
		          [
		            'Email' => $data_personalizable['ENCARGADO_CORREO'],
		            'Name' => 'Usuario'
		          ]
		        ],
		        'TemplateID' => $template,
		        'TemplateLanguage'=> true,
		        'Subject' => 'Conceptos para la cotización',
		        'Variables' => $additional_variables,
		        'TextPart' => 'Buen día se envían las cotizaciones del proyecto',
				//'HTMLPart' => '<a>Fecha límite: $fecha_limite</a><br/><a>$mensaje</a>'	        
		      ]
		    ]
		  ];		
		
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		//print_r(json_encode($email_result->getData()));
		$response["response"] = "success";
		$response["message"] = "Correo enviado";
		}
		print_r(json_encode($response));

	}, $entidad."_cotizacion_vindgroup_");

// =============== EMAIL ACTUALIZACIÓN STATUS DE ORDEN DE COMPRA ==================

		$router->map( 'GET', "$entidad/email/actualizacion/orden/", function(){
		global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
		$email = $_REQUEST["email"];	
		$status = $_REQUEST["status"];
		$data_personalizable=$database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG",["KEY","VALUE"],["ID_INSTANCIA"=>$INSTANCIA, "KEY"=>$status]);
		$name_ecommerce = $database->get("TBL_SUPERADMIN_INSTANCIAS", "TITULO", ["ID" => $INSTANCIA]);
		$data_template['info'] = json_decode($data_personalizable['VALUE'], true);
		$mensaje = $data_template['info']['mensaje'];
		$template = $data_template['info']['template_id'];
		if($status=="enviada"){
		$paqueteria = $_REQUEST["paqueteria"]; 
		$rastreo = $_REQUEST["rastreo"]; 
		$mensaje = $mensaje.' '.$paqueteria.' con el número de rastreo '.$rastreo; 
		}
		$additional_variables = [
			"mensaje"=>$mensaje,
		];
		$body = [
		    'Messages' => [
		      [
		        'From' => [
		          'Email' =>'no-responder@clevercloudapp.com',
		          'Name' => $name_ecommerce
		        ],
		        'To' => [
		          [
		            'Email' => $email,
		            'Name' => 'Usuario'
		          ]
		        ],
			'Variables' => $additional_variables,
		        'TemplateID' => $template,
		        'TemplateLanguage'=> true,
	            'Subject' => "Status de tu órden de compra",
	            'TextPart' => $mensaje,
	            'HTMLPart' => $mensaje
		      ]
		    ]
		  ];		
		
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$resultado = json_encode($email_result->getData());
		
		$response["response"] = "success";
		$response["message"] = "Correo enviado";
		print_r(json_encode($response));

	}, $entidad."_email_actualizacion_orden_");

// ================ EMAIL NOTIFICACION PROYECTO APROBADO VINDGROUP ===================

	$router->map('GET', "$entidad/proyecto/aprobado/notificacion/vindgroup/", function(){
		global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
		$nombreProyecto = $_REQUEST["nombre"];
		$fechaInicio = $_REQUEST["fi"];
		$template=(int)$_REQUEST["template"];
		$correos = "manuelmayorga99@gmail.com,joseherma15@hotmail.com,manuelhermay99@gmail.com";
		$arrayEmails = explode(',',$correos);
		foreach($arrayEmails as $email){
			$additional_variables = [
				"mensaje"=>"Hola, te notificamos que el proyecto con nombre: ".$nombreProyecto." con fecha de inicio ".$fechaInicio." ha sido aprobado.",
			];	
			$body = [
				'Messages' => [
				[
					'From' => [
					'Email' =>'no-responder@clevercloudapp.com',
					'Name' => 'Vindgroup'
					],
					'To' => [
					[
						'Email' => $email,
						'Name' => 'Usuario'
					]
					],
					'TemplateID' => $template,
					'TemplateLanguage'=> true,
					'Subject' => 'Proyecto aprobado',
					'Variables' => $additional_variables,
					//'TextPart' => 'Buen día se envían las cotizaciones del proyecto',
					//'HTMLPart' => '<a>Fecha límite: $fecha_limite</a><br/><a>$mensaje</a>'	        
				]
				]
			];		
			
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		}
		//print_r(json_encode($email_result->getData()));
		$response["response"] = "success";
		$response["message"] = "Correo enviado";

		print_r(json_encode($response));
	}, $entidad."_proyecto_aprobado_notificacion_vindgroup_");

// ================= EMAIL NOTIFICACIÓN FASE CONTRATACION MOVIDA PEARO ==================
	$router->map('GET', "$entidad/notificacion/fase/movida/aplicante/pearo/", function(){
		global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
		//Solo si se mueven solicitudes en lote
		$ids = $_REQUEST["ids"];

		$id_empleado = $_REQUEST["id_empleado"];
		$vacante = $_REQUEST["vacante"];
		$id_fase = $_REQUEST["fase_mov"];
		$template = (int)$_REQUEST["template"];
		$lote = $_REQUEST["lote"];
		//Obtener fase a mover
		if(is_numeric($_REQUEST["fase_mov"])){
			$step = $database->get("TBL_CUSTOM_PEARO_FASES",["NOMBRE"],["ID" => $id_fase]);
			$fase = $step["NOMBRE"];
		}else{
			$fase = $id_fase;
		}
		if($lote == "true"){
			$solicitudes = explode(",",$ids);
			foreach($solicitudes as $solicitud){
				$id_aplicante = $database->get("TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES", ["[><]TBL_CUSTOM_PEARO_VACANTES" => ["ID_VACANTE" => "ID"]],["ID_EMPLEADO","TBL_CUSTOM_PEARO_VACANTES.TITULO"],["TBL_CUSTOM_PEARO_VACANTES_SOLICITUDES.ID" => $solicitud]);
				$correo = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["EMAIL"],["ID" => $id_aplicante["ID_EMPLEADO"]]);
				$additional_variables = [
					"mensaje" => "Hola, te notificamos que tu solicitud al puesto ".$id_aplicante["TITULO"]." ha sido movido a la fase ".$fase.", puedes ver el avance en el sitio de Pearo.",
				];
				$body = [
					'Messages' => [
						[
							'From' => [
								'Email' => 'no-responder@clevercloudapp.com',
								'Name' => 'Pearo'
							],
							'To' => [
								[
									'Email' => $correo["EMAIL"],
									'Name' => 'Aplicante'
								]
							],
							'TemplateID' => $template,
							'TemplateLanguage' => true,
							'Subject' => 'Estatus solicitud vacante',
							'Variables' => $additional_variables,
						]
					]
				];
	
				$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
			}
		}else{
			$correo = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["EMAIL"],["ID" => $id_empleado]);
			$additional_variables = [
				"mensaje" => "Hola, te notificamos que tu solicitud al puesto ".$vacante." ha sido movido a la fase ".$fase.", puedes ver el avance en el sitio de Pearo.",
			];
			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' => 'no-responder@clevercloudapp.com',
							'Name' => 'Pearo'
						],
						'To' => [
							[
								'Email' => $correo["EMAIL"],
								'Name' => 'Aplicante'
							]
						],
						'TemplateID' => $template,
						'TemplateLanguage' => true,
						'Subject' => 'Estatus solicitud vacante',
						'Variables' => $additional_variables,
					]
				]
			];

			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		}
		$response["response"] = "success";
		$response["message"] = "Correo enviado";

		print_r(json_encode($response));

	}, $entidad."_notificacion_fase_movida_aplicante_pearo");

// ============== EMAIL NOTIFICACIÓN USUARIO CUANDO SE DA DE ALTA A UNA VACANTE =============
	$router->map('GET', "$entidad/notificacion_alta/solicitud/empleado/", function(){
		global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
		$template = (int)$_REQUEST["template"];
		$vacante = $database->get("TBL_CUSTOM_PEARO_VACANTES", ["[><]TBL_CUSTOM_PEARO_EMPRESAS" => ["ID_EMPRESA" => "ID"]],["TBL_CUSTOM_PEARO_VACANTES.TITULO", "TBL_CUSTOM_PEARO_EMPRESAS.NOMBRE"],["TBL_CUSTOM_PEARO_VACANTES.ID" => $_REQUEST["vacante"]]);
		$link = $database->get("TBL_WEBSITE_SITIOS",["ID", "ID_INSTANCIA", "DOMINIO", "LINK_HOME"],["NOMBRE[~]" => "Pearo"]);
		if(is_null($_REQUEST["empleado"])){
			$additional_variables = [
				"mensaje" => "Estimado/a ".$_REQUEST["nombre_aplicante"]." te informamos que has sido dado de alta para la vacante de: ".$vacante["TITULO"].", lanzada por la empresa: ".$vacante["NOMBRE"].", te sugerimos entrar al enlace, el cual te redirijirá al sitio de Pearo para seguir el estado de tu solicitud en la vacante.",
				"link" => "".$link["LINK_HOME"]."",
			];
			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' => 'no-responder@clevercloudapp.com',
							'Name' => 'Pearo'
						],
						'To' => [
							[
								'Email' => $_REQUEST["correo_aplicante"],
								'Name' => 'Aplicante'
							]
						],
						'TemplateID' => $template,
						'TemplateLanguage' => true,
						'Subject' => 'Nueva solicitud a vacante',
						'Variables' => $additional_variables,
					]
				]
			];
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		}else{
			$empleado_info = $database->get("TBL_CUSTOM_PEARO_EMPLEADOS",["NOMBRE", "EMAIL"],["ID" => $_REQUEST["empleado"]]);
			$additional_variables = [
				"mensaje" => "Estimado/a ".$_REQUEST["nombre_aplicante"]." te informamos que has sido dado de alta para la vacante de: ".$vacante["TITULO"].", lanzada por la empresa: ".$vacante["NOMBRE"].", te sugerimos entrar al enlace, el cual te redirijirá al sitio de Pearo para seguir el estado de tu solicitud en la vacante.",
				"link" => "".$link["LINK_HOME"]."",
			];
			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' => 'no-responder@clevercloudapp.com',
							'Name' => 'Pearo'
						],
						'To' => [
							[
								'Email' => $empleado_info["EMAIL"],
								'Name' => 'Aplicante'
							]
						],
						'TemplateID' => $template,
						'TemplateLanguage' => true,
						'Subject' => 'Nueva solicitud a vacante',
						'Variables' => $additional_variables,
					]
				]
			];
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		}

		$response["response"] = "success";
		$response["message"] = "Correo enviado";
		print_r(json_encode($response));
	}, $entidad."_notificacion_alta_solicitud_empleado_");

// ============== EMAIL NOTIFICACION ORDEN DE COMPRA NUEVA SUPERSOYA PARA PROVEEDOR =============
$router->map('POST', "$entidad/odc/generada/notificacion/proveedor/supersoya/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
	$json = file_get_contents("php://input"); 
	$info = json_decode($json);
	$correo = $info->EMAIL;
	$base64 = $info->BASE;
	$tipo_archivo = $info->TIPO_ARCHIVO;
	$fecha_limite = $info->FECHA_LIMITE;
	//Iterar arreglo de correos
	$correos = explode(",", $correo);
	foreach($correos as $key => $correoSingle){
		$additional_variables = [
		"mensaje" => "Hola, le notificamos que se ha generado la siguiente orde de compra con fecha límite ".$fecha_limite.", quedamos a sus ordenes para cualquier aclaración.",
		];
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'no-responder@clevercloudapp.com',
						'Name' => 'Supersoya'
					],
					'To' => [
						[
							'Email' => $correo,
							'Name' => 'Proveedor'
						]
						],
						'Subject' => "Solicitud de orden de compra",
						'HTMLPart' => "<h3>Hola, le notificamos que se ha generado la siguiente orden de compra con fecha límite ".$fecha_limite.", quedamos a sus ordenes para cualquier aclaración.</h3>",
						'Attachments' => [
							[
								'ContentType' => $tipo_archivo,
								'Filename' => 'orden-de-compra-a-surtir-supersoya.xlsx',
								'ContentID' => 'id1',
								'Base64Content' => $base64
							]
						],
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$statusEmail = $email_result->getData();
		$response = ["response" => "success", "message" => "Correo enviado", "status" => $statusEmail];
	}

	print_r(json_encode($response));
}, $entidad."_odc_generada_notificacion_proveedor_supersoya_");

// ============== EMAIL NOTIFICACION ORDEN DE COMPRA EDITADA NUEVA SUPERSOYA PARA PROVEEDOR =============
$router->map('POST', "$entidad/odc/editada/notificacion/proveedor/supersoya/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
	$json = file_get_contents("php://input"); 
	$info = json_decode($json);
	$correo = $info->EMAIL;
	$base64 = $info->BASE;
	$tipo_archivo = $info->TIPO_ARCHIVO;
	$folio = $info->FOLIO;
	//Iterar arreglo de correos
	$correos = explode(",", $correo);
	foreach($correos as $key => $correoSingle){
		$additional_variables = [
		"mensaje" => "Hola, le notificamos que se ha realizado una edición a la orden de compra con número de folio ".$folio.", quedamos a sus ordenes para cualquier aclaración.",
		];
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'no-responder@clevercloudapp.com',
						'Name' => 'Supersoya'
					],
					'To' => [
						[
							'Email' => $correo,
							'Name' => 'Proveedor'
						]
						],
						'Subject' => "Edición de orden de compra",
						'HTMLPart' => "<h3>Hola, le notificamos que se ha realizado una edición a la orden de compra con número de folio ".$folio.", quedamos a sus ordenes para cualquier aclaración.</h3>",
						'Attachments' => [
							[
								'ContentType' => $tipo_archivo,
								'Filename' => 'orden-de-compra-a-surtir-supersoya.xlsx',
								'ContentID' => 'id1',
								'Base64Content' => $base64
							]
						],
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$statusEmail = $email_result->getData();
		$response = ["response" => "success", "message" => "Correo enviado", "status" => $statusEmail];
	}

	print_r(json_encode($response));
}, $entidad."_odc_editada_notificacion_proveedor_supersoya_");

// =============== ENVIO NOTIFICACION FACTURAS PAGADAS PROVEEDOR SUPERSOYA ==================
$router->map('POST', "$entidad/facturas_pagadas/notificacion/proveedor/supersoya/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
	$json = file_get_contents("php://input"); 
	$info = json_decode($json);
	$correo = $info->EMAIL;
	$base64 = $info->BASE;
	$tipoArchivo = $info->TIPO_ARCHIVO;
	//Iterar arreglo de correos
	$correos = explode(",", $correo);
	foreach($correos as $key => $correoSingle){
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'no-responder@clevercloudapp.com',
						'Name' => 'Supersoya'
					],
					'To' => [
						[
							'Email' => $correoSingle,
							'Name' => 'Proveedor'
						]
						],
						'Subject' => "Relación de facturas pagadas",
						'HTMLPart' => "<h3>Hola, le notificamos que las siguientes facturas han sido pagadas, agradecemos la confianza, estamos a sus ordenes para cualquier aclaración.</h3>",
						'Attachments' => [
							[
								'ContentType' => $tipoArchivo,
								'Filename' => 'relacion_facturas_pagadas_supersoya.pdf',
								'ContentID' => 'id1',
								'Base64Content' => $base64
							]
						],
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$statusEmail = $email_result->getData();
		$response = ["response" => "success", "message" => "Correo enviado", "status" => $statusEmail];
	}
	
	print_r(json_encode($response));
}, $entidad."_facturas_pagadas_notificacion_proveedor_supersoya_");

// ========== EMAIL NOTIFICACION SOLICITUD ALTA BACKGROUND CHECK EMPLEADO PEARO ============
$router->map('GET',"$entidad/notificacion_solicitud_alta_background_check/empleado/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
	$email = $_REQUEST["email"];
	$fecha_nac = $_REQUEST["fecha_nac"];
	$nombre = $_REQUEST["nombre"];
	$empresa = $_REQUEST["empresa"];
	$telefono = $_REQUEST["telefono"];
	$destinatario = $_REQUEST["destinatario"];
	$body = [
		'Messages' => [
			[
				'From' => [
					'Email' => 'no-responder@clevercloudapp.com',
					'Name' => 'Pearo' 
				],
				'To' => [
					[
						'Email' => $destinatario,
						'Name' => 'Equipo de Pearo'
					]
				],
				'Subject' => "Solicitud de background check",
				'HTMLPart' => "<h4>Buen día a todo el equipo de Pearo, de la manera más atenta solicito que se le realice el proceso de background check al empleado con la siguiente información:<br><ul><li>Nombre: ".$nombre."</li><li>Empresa: ".$empresa."</li><li>Correo electronico: ".$email."</li><li>Teléfono: ".$telefono."</li><li>Fecha de nacimiento: ".$fecha_nac."</li></ul><br>Sin más por el momento me despido deseandoles un excelente día.</h4>"
			]
		]
	];

	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
	$status_email = $email_result->getData();
	$response["response"] = "success";
	$response["message"] = "Correo enviado";
	$response["status"] = $status_email;
	print_r(json_encode($response));
}, $entidad."_notificacion_solicitud_alta_background_check_empleado_");


// =========== ENVIO NOTIFICACIÓN REQUISICIÓN CREADA TO JEFE COMPRAS SALVACON ==========
$router->map('POST', "$entidad/requisicion_creada/notificacion_jefe/compras_salvacon/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
	$json = file_get_contents("php://input"); 
	$info = json_decode($json);
	var_dump ($info);
	$emailJefe = $info->MAIL_JEFE;
	$nombreJefe = $info->NOMBRE_JEFE;
	$nombreSolicitante = $info->NOMBRE_SOLICITANTE;
	$folio = $info->FOLIO;
	$descripcion = $info->DESCRIPCION;
	$directornom = "Director: ".$nombreJefe;
	$additional_variables = [
    	"nombreJefe" => $nombreJefe,
		"nombreSolicitante" => $nombreSolicitante,
		"descripcion" => $descripcion,
		"folio" => $folio,
    ];
	$body = [
		'Messages' => [
			[
				'From' => [
					'Email' => 'no-responder@clevercloudapp.com',
					'Name' => 'Salvacon'
				],
				'To' => [
					[
						'Email' => $emailJefe,
						'Name' => $directornom
					]
					],
					'TemplateLanguage'=> true,
					'Subject' => "Nueva requisición generada con folio: ".$folio,
					'TemplateID' => 4665690,
					'Variables' => $additional_variables
			]
		]
	];
	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
	$statusEmail = $email_result->getData();
	$response = ["response" => "success", "message" => "Correo enviado", "status" => $statusEmail];
	print_r(json_encode($response));
}, $entidad."_requisicion_creada_notificacion_jefe_compras_salvacon_");

// =========== ENVIO NOTIFICACIÓN ASIGNACIÓN CREADA A COLABORADOR ZONA EPI ==========
$router->map('POST', "$entidad/asignacion_creada/notificacion_colaborador/zonaepi/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
	$json = file_get_contents("php://input"); 
	$info = json_decode($json);	
	$emailJefe = $info->MAIL_JEFE;
	$nombreColaborador = $info->NOMBRE_JEFE;	
	$proyecto = $info->PROYECTO;
	$fecha_inicio = $info->FECHA_INICIO;
	$fecha_fin = $info->FECHA_FIN;	
	$articulos = $info->ARTICULOS;
	if($fecha_inicio){
		$additional_variables = [
			"nombreColaborador" => $nombreColaborador,
			"fecha_inicio" => $fecha_inicio,
			"fecha_fin" => $fecha_fin,
			"articulos" => $articulos,
			"proyecto" => $proyecto
		];
	}	
	else{
		$additional_variables = [
			"nombreColaborador" => $nombreColaborador,
			"fecha_inicio" => "-- No Aplica --",
			"fecha_fin" => "-- No Aplica --",
			"articulos" => $articulos,
			"proyecto" => $proyecto
		];
	}
	$body = [
		'Messages' => [
			[
				'From' => [
					'Email' => 'no-responder@clevercloudapp.com',
					'Name' => 'Zona Epi'
				],
				'To' => [
					[
						'Email' => $emailJefe,
						'Name' => $nombreColaborador
					]
					],
					'TemplateLanguage'=> true,
					'Subject' => "Nueva asignación de equipo para el proyecto: ".$proyecto,
					'TemplateID' => 4699688,
					'Variables' => $additional_variables
			]
		]
	];
	if($emailJefe != ''){
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$statusEmail = $email_result->getData();
		$response = ["response" => "success", "message" => "Correo enviado", "status" => $statusEmail];
	}
	else{
		$response = ["response" => "error", "title" => "Correo electrónico faltante", "message" => "No se cuenta con el correo electrónico del técnico para notificarle sobre la asignación."];
	}	
	print_r(json_encode($response));
}, $entidad."_asignacion_creada_notificacion_colaborador_zonaepi_");

// ================== ENVIO NOTIFICACION REQUISICION ACTUALIZADA COMPRAS SALVACON ==================
$router->map('POST', "$entidad/notificacion_requisicion/actualizada_compras_salvacon/", function(){
	//RECHAZADA SE ENVIA AL SOLICITANTE, APROBADA SE ENVIA AL SOLICITANTE Y AL DIRECTOR COMERCIAL
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
	$json = file_get_contents("php://input"); 
	$info = json_decode($json);
	if($info->ESTADO == "aprobada"){
		//ENVIO DE CORREO A SOLICITANTE
		$bodyS = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'no-responder@clevercloudapp.com',
						'Name' => 'Salvacon'
					],
					'To' => [
						[
							'Email' => $info->CORREO_SOLICITANTE,
							'Name' => 'Solicitante de requisición'
						]
						],
						'Subject' => "Requisición aprobada con folio: ".$info->FOLIO,
						'HTMLPart' => "<h3>".$info->TEXTO_SOLICITANTE."</h3>",
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $bodyS]);
		//ENVIO DE CORREO A ESPECIALISTA DE COMPRAS
		$correoDirector = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES",["[><]TBL_CUSTOM_VINDGROUP_RH_PUESTOS" => ["ID_PUESTO" => "ID"]],["EMAIL_EMPRESARIAL"],["PUESTO" => "ESPECIALISTA DE COMPRAS", "EMPRESA" => $info->ID_EMPRESA]);
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'no-responder@clevercloudapp.com',
						'Name' => 'Salvacon'
					],
					'To' => [
						[
							'Email' => $correoDirector["EMAIL_EMPRESARIAL"],
							'Name' => 'Director Comercial'
						]
						],
						'Subject' => "Nueva requisición aprobada con folio: ".$info->FOLIO,
						'HTMLPart' => "<h3>".$info->TEXTO_DIRECTOR."</h3>",
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$statusEmail = $email_result->getData();
		$last = $database->last();
		$response = ["response" => "success", "message" => "Correo enviado", "status" => $statusEmail, "correoDiirector" => $correoDirector, "last" => $last];
	}else if($info->ESTADO == "rechazada"){
		//RECHAZADA
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'no-responder@clevercloudapp.com',
						'Name' => 'Salvacon'
					],
					'To' => [
						[
							'Email' => $info->CORREO_SOLICITANTE,
							'Name' => 'Solicitante de requisición'
						]
						],
						'Subject' => "Requisición rechazada con folio: ".$info->FOLIO,
						'HTMLPart' => "<h3>".$info->TEXTO_SOLICITANTE."</h3>",
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$statusEmail = $email_result->getData();
		$response = ["response" => "success", "message" => "Correo enviado", "status" => $statusEmail];
	}else if($info->ESTADO == "Pendiente"){
		//PENDIENTE CON COMENTARIOS
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'no-responder@clevercloudapp.com',
						'Name' => 'Salvacon'
					],
					'To' => [
						[
							'Email' => $info->CORREO_SOLICITANTE,
							'Name' => 'Solicitante de requisición'
						]
						],
						'Subject' => "Requisición con comentarios con el folio: ".$info->FOLIO,
						'HTMLPart' => "<h3>".$info->TEXTO_SOLICITANTE."</h3>",
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$statusEmail = $email_result->getData();
		$response = ["response" => "success", "message" => "Correo enviado", "status" => $statusEmail];
	}
	print_r(json_encode($response));
}, $entidad."_notificacion_requisicion_actualizada_compras_salvacon_");

// EMAIL NOTIFICACIÓN AL ACTUALIZAR REQUI RECHAZADA O ACEPTADA A PENDIENTE
$router->map('POST', "$entidad/notificacion_requisicion_actualizada_pendiente/", function(){
    global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
    $json = file_get_contents("php://input");
    $info = json_decode($json);
    var_dump($info);
	$autorizador = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES",["NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO", "EMAIL_EMPRESARIAL"],["ID" => $info->ID_AUTORIZADOR]);
	$solicitante = $database->get("TBL_CUSTOM_VINDGROUP_RH_COLABORADORES",["NOMBRE", "APELLIDO_PATERNO", "APELLIDO_MATERNO", "EMAIL_EMPRESARIAL"],["ID" => $info->ID_SOLICITANTE]);
    $nombreJefe = $autorizador["NOMBRE"]." ".$autorizador["APELLIDO_PATERNO"]." ".$autorizador["APELLIDO_MATERNO"];
    $directornom = "Director: ". $nombreJefe;
	$emailJefe = $autorizador["EMAIL_EMPRESARIAL"];
	$nombreSolicitante = $solicitante["NOMBRE"]." ".$solicitante["APELLIDO_PATERNO"]." ".$solicitante["APELLIDO_MATERNO"];
	$folio = $info->FOLIO;
	$additional_variables = [
    	"nombreJefe" => $nombreJefe,
		"nombreSolicitante" => $nombreSolicitante,
		"descripcion" => $info->DESCRIPCION,
		"folio" => $info->FOLIO,
    ];
	$body = [
		'Messages' => [
			[
				'From' => [
					'Email' => 'no-responder@clevercloudapp.com',
					'Name' => 'Salvacon'
				],
				'To' => [
					[
						'Email' => $emailJefe,
						'Name' => $directornom
					]
					],
					'TemplateLanguage'=> true,
					'Subject' => "Nueva requisición generada con folio: ".$folio,
					'TemplateID' => 4665690,
					'Variables' => $additional_variables
			]
		]
	];

	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
	$statusEmail = $email_result->getData();
	$response = ["response" => "success", "message" => "Correo enviado", "status" => $statusEmail];

    var_dump($statusEmail);
    print_r(json_encode($response));
}, $entidad."_notificacion_requisicion_actualizada_pendiente");
	
// ==== EMAIL RECUPERA CONTRASEÑA(MailJet) USUARIOS PUBLICOS UN DATO(email) Trece Inversiones =======

$router->map( 'GET', "$entidad/recuperapassinversiones/usuario/publicos/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
	$instancias=$database->get("TBL_SUPERADMIN_INSTANCIAS",["TITULO","LINK_TOKEN","EMAIL_INSTANCIA","ID_TEMPLATE_MAILJET"],["ID"=>$INSTANCIA]);
	$data_personalizable=$database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG",["KEY","VALUE"],["ID_INSTANCIA"=>$INSTANCIA, "KEY"=>"MailjetPersonalizado"]);	
	$e = $_REQUEST["email"];
	$link=$instancias["LINK_TOKEN"];
	$einstancia=$instancias["EMAIL_INSTANCIA"];
	$template=(int)$instancias["ID_TEMPLATE_MAILJET"];
	$titulo_instancia=$instancias["TITULO"];
	if($data_personalizable != false)
	{
		$data_template['info'] = json_decode($data_personalizable['VALUE'], true);
		$asunto =$data_template['info']['asunto'];
	}else
	{
		$asunto=''.$titulo_instancia." - Recupera contraseña";
	}
	
	$email_token= md5($e.microtime());
	$r_update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", ["TOKEN" => $email_token],["EMAIL" => $e]);
	$nombre=$database->select("TBL_WEBSITE_USUARIOS_PUBLICOS", "NOMBRE", ["EMAIL"=>$e]);

	if (!$r_update->rowCount()) {
		$response["response"]	=	"error";
		$response["message"]	=	"Usuario no encontrado";
		print_r(json_encode($response));
		die();
	}

	$additional_variables = [
		"name"=>$nombre[0],
		"link"=>''.$link.'&t='.$email_token
	];

	$body = [
		'Messages' => [
		  [
			'From' => [
			  'Email' =>''.$einstancia,
			  'Name' => ''.$titulo_instancia
			],
			'To' => [
			  [
				'Email' => $e,
				'Name' => 'Usuario'
			  ]
			],
			'TemplateID' => $template,
			'TemplateLanguage'=> true,
			'Subject' => $asunto,
			'Variables' => $additional_variables
			
		  ]
		]
	  ];

	  $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

	$response["response"] = "success";
	$response["message"] = "Correo enviado";
	print_r(json_encode($response));

}, $entidad."_recuperapassinversiones_usuario_publicos");

// =============== LOGIN USUARIOS PUBLICOS SIN SEGURIDAD SOLO USAR EN TRECE INVERSIONES   ==================

$router->map( 'GET', "$entidad/login/usuarios/publicos_trece_inversiones/", function(){
	global $database, $TOKEN, $INSTANCIA;

	$email = $_REQUEST["email"];
	// $pass = $_REQUEST["pass"];

	$response = array(); 
	$data = array();
	 //print_r("$TOKEN - $INSTANCIA");
	$data = $database->get(
		"TBL_WEBSITE_USUARIOS_PUBLICOS", // FROM 
		[
			"[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]
		], //INNER JOIN
		[
			"TBL_WEBSITE_USUARIOS_PUBLICOS.ID(ID_USUARIO)",
			"TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE",
			"TBL_WEBSITE_USUARIOS_PUBLICOS.PASSWORD",
			"TBL_WEBSITE_USUARIOS_PUBLICOS.USUARIO",
			"TBL_WEBSITE_USUARIOS_PUBLICOS.EMAIL",
			"TBL_SUPERADMIN_INSTANCIAS.ID",
			"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
			"TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
			"TBL_SUPERADMIN_INSTANCIAS.HASH",
			"TBL_SUPERADMIN_INSTANCIAS.CSS",
				
		], // SELECT
		["EMAIL"=>$email,"ID_INSTANCIA"=>$INSTANCIA] //WHERE
	);
	// print_r($database->last());
	// $verify = password_verify($pass, $data["PASSWORD"]);

	if ( ! $data ) {
		$response["response"]	=	"warning";
		$response["message"]	=	"No existe el usuario";
	}
	// else if ( ! $verify ) {
	// 	$response["response"]	=	"warning";
	// 	$response["message"]	=	"Login inválido, vuelva a escribir su contraseña";
	// }
	else if ($database->error()[2]) { //error en db
		$response["response"]	=	"error";
		$response["message"]	=	"Error al intentar obtener datos";
		$response["errors"]		=	$database->error()[2];
	}
	else{
		unset($data["PASSWORD"]);
	
		$hash = md5(date("YmdHmi").$data["ID_USUARIO"]);
		$sesion = [
			"ID_USUARIO"=>$data["ID_USUARIO"],
			"ACTIVA"=>1,
			"HASH"=>$hash
		];
		$database->insert("TBL_WEBSITE_SESIONES_PUBLICAS", $sesion);
		valida_error_medoo_and_die();
		$data["HASH"] = $hash;

		$response["response"]	=	"success";
		$response["message"]	=	"Login correcto";
		$response["data"]		=	$data;	
	}

	print_r(json_encode($response));
}, $entidad."_login_usuarios_publicos_trece_inversiones");

// ============ ENVIO DE NOTIFICACION RETORNO DE EQUIPO ZONA EPI =========================
	$router->map('POST', "$entidad/notificacion/retorno_matenimiento/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA;
		$bodyS = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'no-responder@clevercloudapp.com',
						'Name' => 'Salvacon'
					],
					'To' => [
						[
							'Email' => 'oalbertom_99@hotmail.com',
							'Name' => 'Solicitante de requisición'
						]
						],
						'Subject' => "Solicitud de Regreso de Equipo para Mantenimiento",
						'HTMLPart' => "<h3>El equipo: tiene un mantenimiento programado por lo que se le solicita lo regrese para poder proceder. Gracias</h3>",
				]
			]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $bodyS]);
		$statusEmail = $email_result->getData();
		if ($database->has("TBL_CUSTOM_ZONAEPI_EQUIPOS_PROTECCION",["ID" => 2, "ESTADO" => "asignado"])){
            $select = "TBL_CUSTOM_ZONAEPI_ASIGNACIONES";        
            $from = ["TBL_CUSTOM_ZONAEPI_ASIGNACIONES.ID_TECNICO"];
            $where = ["ID_EQUIPO_PROTECCION" => 2, "STATUS" => "activa"];
            $where["ORDER"] = ["ID" => "DESC"];
            $colaborador = $database->get($select,$from, $where);          
			$colaboradorInfo = $database->get("TBL_CUSTOM_ZONAEPI_TECNICO", ["NOMBRE", "EMAIL"],["ID" => $colaborador]);  
        }

	$response["colaborador"] = $colaborador;	
	$response["colaboradorInfo"] = $colaboradorInfo;	
	$response["response"] = "success";
	$response["message"] = "Correo enviado";
	$response["status"] = $statusEmail;	


	print_r(json_encode($response));
	}, $entidad."_notificacion_retorno_mantenimiento");

// =============== OBTIENE TODOS LOS DOMINIOS CONFIGURADOS PARA BRANDING DE LOGIN  ==================

$router->map( 'GET', "$entidad/login/dominios/", function(){
	global $database;

	$response = array(); 
	$data = array();

	$data = $database->select(
		"TBL_SUPERADMIN_LOGIN_DOMINIO", // FROM 
		"*" // SELECT
	);

	if ($database->error()[2]) { //error en db
		$response["response"]	=	"error";
		$response["message"]	=	"Error al intentar obtener datos";
		$response["errors"]		=	$database->error()[2];
	}

	$response["response"] = "success";
	$response["data"] = $data;

	print_r(json_encode($response));
}, $entidad."_login_usuarios_dominios");

// =============== ENVIAR EMAIL CON LINK DE PAGO ==================

$router->map( 'GET', "$entidad/email/actualizacion/orden/link_pago/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
	$email = $_REQUEST["email"];	
	$status = $_REQUEST["status"];
	$id_orden = $_REQUEST["id_orden"];
	$comentarios = $_REQUEST["mensaje"];
	$data_personalizable=$database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG",["KEY","VALUE"],["ID_INSTANCIA"=>$INSTANCIA, "KEY"=>$status]);
	$name_ecommerce = $database->get("TBL_SUPERADMIN_INSTANCIAS", "TITULO", ["ID" => $INSTANCIA]);
	$data_template['info'] = json_decode($data_personalizable['VALUE'], true);
	$mensaje = $data_template['info']['mensaje'];
	$template = $data_template['info']['template_id'];
	$template_vacio = $data_template['info']['template_vacio'];
	$url_key = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG",["KEY","VALUE"],["ID_INSTANCIA"=>$INSTANCIA, "KEY"=>"LinkPagoOrden"]);
	$value =  $url_key["VALUE"];
	$url_completa = $value.$id_orden;

		//armado del correo electrónico
		$datos_orden = $database->get("TBL_ECOMMERCE_ORDENES", "*", ["ID"=>$id_orden]);
	
		$fecha_info = date_parse($datos_orden["FECHA_CREACION"]);
		$fecha = mktime(0,0,0,$fecha_info["month"],$fecha_info["day"],$fecha_info["year"]);

		$envio_info = json_decode($datos_orden["COSTO_ENVIO"], true);
		$cupon_info = 0;
		$subtotal = 0;
		
		$datos_productos = json_decode($datos_orden["PRODUCTOS"], true);
		$datos_productos_status = json_decode($datos_orden["PRODUCTOS_STATUS"], true);
		if($datos_productos_status){
			$datos_productos = $datos_productos_status;
		}
		$resumen = "Tu pedido del ".date("d/m/Y",$fecha)."<br>";
		$resumen .= "Número de orden: ".$datos_orden["ID"]."<br>Productos:<br>";
		/*foreach($datos_productos as $prod) {
			$resumen .= "&#8226; $".$prod["PRECIO"]." ".$prod["NOMBRE"]." x ".$prod["CANTIDAD"]."<br>";
			$subtotal += $prod["CANTIDAD"] * (double)filter_var($prod["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
		}*/
		foreach ($datos_productos as $prod) {
			// Verificar el estado del producto
			if ($prod["PRODUCTO_STATUS"] === "agotado") {
				continue;
			} elseif ($prod["PRODUCTO_STATUS"] === "stocklimitado") {
				$resumen .= "&#8226; $" . $prod["PRECIO"] . " " . $prod["NOMBRE"] . " x " . $prod["stockConfirmado"] . "<br>";
				$subtotal += $prod["stockConfirmado"] * (double) filter_var($prod["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
			} else {
				$resumen .= "&#8226; $" . $prod["PRECIO"] . " " . $prod["NOMBRE"] . " x " . $prod["CANTIDAD"] . "<br>";
				$subtotal += $prod["CANTIDAD"] * (double) filter_var($prod["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
			}
		}
		
		if(!is_null($datos_orden["CUPON"])) {
			$cupon_info = json_decode($datos_orden["CUPON"], true);
			if($cupon_info["TIPO"] == "cantidad") {
				$cupon_info = $cupon_info["VALOR"];
			} else {
				$cupon_info = $subtotal * ($cupon_info["VALOR"] / 100);
			}
			if($cupon_info > $subtotal) $cupon_info = $subtotal;
		// $resumen .= "Descuento: $".number_format(floatval($cupon_info),2)."<br>";
			$resumen .= "Descuento: $".number_format($cupon_info)."<br>";
		}
		$resumen .= "Envío: ".$envio_info["TIPO_ENVIO"]." - $".$envio_info["COSTO_ENVIO"]."<br>";
		$resumen .= "Total: $". number_format(($subtotal - $cupon_info + floatval($envio_info["COSTO_ENVIO"])), 2);


	if($subtotal == 0 && $template_vacio){
		$additional_variables = [
			"comentarios"=>$comentarios
		];
		$body = [
			'Messages' => [
			  [
				'From' => [
				  'Email' =>'no-responder@clevercloudapp.com',
				  'Name' => $name_ecommerce
				],
				'To' => [
				  [
					'Email' => $email,
					'Name' => 'Usuario'
				  ]
				],
				'Variables' => $additional_variables,
				'TemplateID' => $template_vacio,
				'TemplateLanguage'=> true,
				'Subject' => "Problemas de inventario con su orden.",
			  ]
			]
		  ];	
	}
	else{
		$additional_variables = [
			"mensaje"=>$resumen,
			"urlpago"=>$url_completa,
			"comentarios"=>$comentarios
		];
		$body = [
			'Messages' => [
			  [
				'From' => [
				  'Email' =>'no-responder@clevercloudapp.com',
				  'Name' => $name_ecommerce
				],
				'To' => [
				  [
					'Email' => $email,
					'Name' => 'Usuario'
				  ]
				],
				'Variables' => $additional_variables,
				'TemplateID' => $template,
				'TemplateLanguage'=> true,
				'Subject' => "Ya puedes realizar el pago de tu orden",
			  ]
			]
		  ];	
	}
	
	
	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
	$resultado = json_encode($email_result->getData());
	
	$response["response"] = "success";
	$response["message"] = "Correo enviado";
	$response["respuesta_mailjet"] = $url_completa;
	print_r(json_encode($response));

}, $entidad."_email_actualizacion_orden_with_link");

//====CAMBIO CONTRASEÑA USUARIOS PUBLICOS=========
$router->map('PUT', "$entidad/cambiar/password/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_usuario = isset($_REQUEST["id_usuario"]) ? $_REQUEST["id_usuario"] : null;

    if(!$id_usuario)
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo actualizar la contraseña",
                        "message" => "Falta el parámetro id_usuario"
                    ];
        print_r(json_encode($response));
        return;
    }

    $json_objeto = file_get_contents("php://input");
    $data = json_decode($json_objeto, true);
    
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, $id_usuario)
    {
        if(!isset($data["password_actual"]) || empty($data["password_actual"]))
        {
            $codigo_error = "PWD-0000001";
            $mensaje_error = "Falta ingresar la contraseña actual";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        if(!isset($data["password_nueva"]) || empty($data["password_nueva"]))
        {
            $codigo_error = "PWD-0000002";
            $mensaje_error = "Falta ingresar la nueva contraseña";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        if(!isset($data["password_confirmar"]) || empty($data["password_confirmar"]))
        {
            $codigo_error = "PWD-0000003";
            $mensaje_error = "Falta confirmar la nueva contraseña";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        if($data["password_nueva"] === $data["password_actual"])
        {
            $codigo_error = "PWD-0000004";
            $mensaje_error = "La nueva contraseña no puede ser igual a la actual";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        if($data["password_nueva"] !== $data["password_confirmar"])
        {
            $codigo_error = "PWD-0000005";
            $mensaje_error = "Las contraseñas no coinciden";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                    [
                                        "PASSWORD"
                                    ],
                                    [
                                        "ID" => $id_usuario,
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
        );

        if(!$usuario)
        {
            $codigo_error = "PWD-0000006";
            $mensaje_error = "No se encontró el usuario";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        if(!password_verify($data["password_actual"], $usuario["PASSWORD"]))
        {
            $codigo_error = "PWD-0000007";
            $mensaje_error = "La contraseña actual no es correcta";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $password_nueva = password_hash($data["password_nueva"], PASSWORD_DEFAULT);
        $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
                            [
                                "PASSWORD" => $password_nueva
                            ],
                            [
                                "ID" => $id_usuario,
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "PWD-0000008";
            $mensaje_error = $error_info[2];
            $tipo_error = "ACTUALIZACION SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Contraseña actualizada!",
                        "message" => "La contraseña se actualizó correctamente"
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error ?: "ERROR GENERAL",
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PUT::/cambiar/password/",
                                    "UBICACION_ARCHIVO" => "usuarios.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" =>  "No se pudo actualizar la contraseña",
                            "message" => "No se pudo actualizar la contraseña. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar la contraseña",
                            "message" => "No se pudo actualizar la contraseña. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_cambiar_password_usuarios_publicos");

//=============PUT ACTUALIZAR DATOS DE USUARIO PUBLICO=============
$router->map('PUT', "$entidad/actualizar/usuario/", function(){
	global $database, $INSTANCIA, $USUARIO;
	$json_objeto = file_get_contents("php://input");
	$data = json_decode($json_objeto, true);

    $id_usuario = isset($_REQUEST["id_usuario"]) ? $_REQUEST["id_usuario"] : null;
    $nombre = isset($data["NOMBRE"]) ? $data["NOMBRE"] : null;
    $apellido = isset($data["APELLIDOS"]) ? $data["APELLIDOS"] : null;
    $telefono = isset($data["TELEFONO"]) ? $data["TELEFONO"] : null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, $id_usuario)
	{
			if(!$id_usuario)
			{
				$codigo_error = "USU-0000000";
				$mensaje_error = "Falta el parámetro id_usuario";
				$tipo_error = "VALIDACION DE PARAMETROS";
				return false;
			}
	
			$usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",
							[
								"NOMBRE",
								"APELLIDOS",
								"TELEFONO",
								"EMAIL",
								"USUARIO"
							],
							[
								"ID" => $id_usuario,
								"ID_INSTANCIA" => $INSTANCIA
							]
			);
	
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000001";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}
	
			if(!$usuario)
			{
				$codigo_error = "USU-0000005";
				$mensaje_error = "No se encontró el usuario";
				$tipo_error = "VALIDACION DE PARAMETROS";
				return false;
			}

			$nombre_final = isset($data["NOMBRE"]) ? trim($data["NOMBRE"]) : $usuario["NOMBRE"];
			$apellidos_final = isset($data["APELLIDOS"]) ? trim($data["APELLIDOS"]) : $usuario["APELLIDOS"];
			$actualizar_usuario = false;

			if(empty($usuario["USUARIO"]) || $usuario["USUARIO"] === null || trim($usuario["USUARIO"]) === "")
			{
				$actualizar_usuario = true;
			}
	
			if(isset($data["NOMBRE"]))
			{
				$nombre = trim($data["NOMBRE"]);
				if($nombre === "")
				{
					$codigo_error = "USU-0000001";
					$mensaje_error = "Falta colocar el nombre";
					$tipo_error = "VALIDACION DE PARAMETROS";
					return false;
				}
	
				if($nombre !== $usuario["NOMBRE"])
				{
					$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
										[
											"NOMBRE" => $nombre
										],
										[
											"ID" => $id_usuario,
											"ID_INSTANCIA" => $INSTANCIA
										]
					);
	
					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "BD-000002";
						$mensaje_error = $error_info[2];
						$tipo_error = "ACTUALIZACION SQL";
						return false;
					}
					$actualizar_usuario = true;
				}
			}
	
			if(isset($data["APELLIDOS"]))
			{
				$apellido = trim($data["APELLIDOS"]);
				if($apellido === "")
				{
					$codigo_error = "USU-0000002";
					$mensaje_error = "Falta colocar los apellidos";
					$tipo_error = "VALIDACION DE PARAMETROS";
					return false;
				}
	
				if($apellido !== $usuario["APELLIDOS"])
				{
					$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
										[
											"APELLIDOS" => $apellido
										],
										[
											"ID" => $id_usuario,
											"ID_INSTANCIA" => $INSTANCIA
										]
					);
	
					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "BD-000003";
						$mensaje_error = $error_info[2];
						$tipo_error = "ACTUALIZACION SQL";
						return false;
					}
					$actualizar_usuario = true;
				}
			}

			if($actualizar_usuario || empty($usuario["USUARIO"]) || $usuario["USUARIO"] === null || trim($usuario["USUARIO"]) === "")
			{
				$nombres_array = explode(" ", trim($nombre_final));
				$apellidos_array = explode(" ", trim($apellidos_final));
				$primer_nombre = $nombres_array[0];
				$primer_apellido = $apellidos_array[0];
				$usuario_nuevo = strtoupper(trim($primer_nombre . " " . $primer_apellido));
			
				$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
									[
										"USUARIO" => $usuario_nuevo
									],
									[
										"ID" => $id_usuario,
										"ID_INSTANCIA" => $INSTANCIA
									]
				);
			
				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "BD-000005";
					$mensaje_error = $error_info[2];
					$tipo_error = "ACTUALIZACION SQL";
					return false;
				}
			}
	
			if(isset($data["TELEFONO"]))
			{
				$telefono = trim($data["TELEFONO"]);
				if($telefono === "")
				{
					$codigo_error = "USU-0000003";
					$mensaje_error = "Falta colocar el teléfono";
					$tipo_error = "VALIDACION DE PARAMETROS";
					return false;
				}
	
				if($telefono !== $usuario["TELEFONO"])
				{
					$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
										[
											"TELEFONO" => $telefono
										],
										[
											"ID" => $id_usuario,
											"ID_INSTANCIA" => $INSTANCIA
										]
					);
	
					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "BD-000004";
						$mensaje_error = $error_info[2];
						$tipo_error = "ACTUALIZACION SQL";
						return false;
					}
				}
			}
	
			return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Datos actualizados!",
			"message" => "Los datos se actualizaron correctamente"
		];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
				[
					"API" => "PUBLICA",
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error ?: "ERROR GENERAL",
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "PUT::/actualizar/usuario/",
					"UBICACION_ARCHIVO" => "usuarios.php",
				]
			);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "INSERCION SQL";
				return false;
			}
		}, true);

		if($respuesta_log_errores)
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo actualizar los datos del usuario",
				"message" => "No se pudo actualizar los datos del usuario. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo actualizar los datos del usuario",
				"message" => "No se pudo actualizar los datos del usuario. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
	}

	print_r(json_encode($response));
}, $entidad."_actualizar_usuario_publico");

//=============POST RECUPERAR CONTRASEÑA=============
$router->map('POST', "$entidad/recuperar/password/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$json_objeto = file_get_contents("php://input");
	$data = json_decode($json_objeto, true);

	$email = isset($data["EMAIL"]) ? $data["EMAIL"] : null;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, $email)
	{
		if(!$email)
		{
			$codigo_error = "USU-0000000";
			$mensaje_error = "Falta el parámetro EMAIL";
			$tipo_error = "VALIDACION DE PARAMETROS";
			return false;
		}
		
	
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Contraseña recuperada!",
			"message" => "Se ha enviado un correo para recuperar la contraseña"
		];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
				[
					"API" => "PUBLICA",
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error ?: "ERROR GENERAL",
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "POST::/recuperar/password/",
					"UBICACION_ARCHIVO" => "usuarios.php",
				]
			);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "INSERCION SQL";
				return false;
			}
		}, true);

		if($respuesta_log_errores)
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo recuperar la contraseña",
				"message" => "No se pudo recuperar la contraseña. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo recuperar la contraseña",
				"message" => "No se pudo recuperar la contraseña. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
	}

	print_r(json_encode($response));
}, $entidad."_recuperar_password");


//=============GET RECUPERAR CONTRASEÑA=============
$router->map('GET', "$entidad/recuperar/password/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $email = $_REQUEST["email"];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $email, &$other_returns, $mailjet, $mailjet_resources)
    {
        if(!isset($email) || trim($email) === "")
        {
            $codigo_error = "ERR-000030";
            $mensaje_error = "Falta el campo email";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                    [
                                        "ID",
                                        "NOMBRE",
                                        "EMAIL"
                                    ],
                                    [
                                        "EMAIL" => $email,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ACTIVO" => 0
                                    ]
        );
		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000040";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			$other_returns["query"] = $database->last();
			return false;
		}

        if(!$usuario)
        {
            $codigo_error = "ERR-000031";
            $mensaje_error = "No existe un usuario con este email";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $instancias = $database->get("TBL_SUPERADMIN_INSTANCIAS",
                                    [
                                        "TITULO",
                                        "LINK_TOKEN",
                                        "EMAIL_INSTANCIA",
                                        "ID_TEMPLATE_MAILJET"
                                    ],
                                    [
                                        "ID" => $INSTANCIA
                                    ]
        );

        if(!$instancias || !$instancias["LINK_TOKEN"] || !$instancias["EMAIL_INSTANCIA"] || !$instancias["ID_TEMPLATE_MAILJET"])
        {
            $codigo_error = "ERR-000032";
            $mensaje_error = "La instancia no tiene configurado LINK_TOKEN, EMAIL_INSTANCIA o ID_TEMPLATE_MAILJET";
            $tipo_error = "CONFIGURACIÓN";
            return false;
        }

        $data_personalizable = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG",
                                            [
                                                "KEY",
                                                "VALUE"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "KEY" => "MailjetPersonalizado"
                                            ]
        );

        if($data_personalizable != false)
        {
            $data_template['info'] = json_decode($data_personalizable['VALUE'], true);
            $asunto = $data_template['info']['asunto'];
        }
        else
        {
            $asunto = $instancias["TITULO"] . " - Recupera contraseña";
        }

        date_default_timezone_set('America/Mexico_City');
        $email_token = md5($email . microtime());

        $data_update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                        [
                                            "TOKEN" => $email_token,
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "EMAIL" => $email,
                                            "ACTIVO" => 0
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000041";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if($data_update->rowCount() == 0)
        {
            $codigo_error = "ERR-000032";
            $mensaje_error = "No se pudo generar el token de recuperación";
            $tipo_error = "OPERACIÓN";
            return false;
        }

		$link = $instancias["LINK_TOKEN"] . '&t=' . $email_token;
		$nombre_usuario = htmlspecialchars($usuario["NOMBRE"], ENT_QUOTES, 'UTF-8');
		$link_escaped = htmlspecialchars($link, ENT_QUOTES, 'UTF-8');
		
		$descripcion_html = "<div style=\"padding: 45px 40px;\">\n" .
								"    <p style=\"margin: 0 0 25px; font-size: 16px; line-height: 1.7; color: #000000;\">Hola " . $nombre_usuario . ",</p>\n" .
								"    <p style=\"margin: 0 0 35px; font-size: 16px; line-height: 1.7; color: #000000;\">Recibimos una solicitud para recuperar tu contraseña. Si fuiste tú, haz clic en el botón de abajo para crear una nueva contraseña.</p>\n" .
								"    <table role=\"presentation\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" width=\"100%\" style=\"margin: 35px 0;\">\n" .
								"        <tr>\n" .
								"            <td align=\"center\" style=\"padding: 0;\">\n" .
								"                <a href=\"" . $link_escaped . "\" style=\"display: inline-block; padding: 16px 45px; font-size: 16px; font-weight: 400; color: #ffffff; background-color: #000000; border: 2px solid #000000; text-decoration: none; letter-spacing: 0.5px; text-align: center; box-sizing: border-box;\">Recuperar contraseña</a>\n" .
								"            </td>\n" .
								"        </tr>\n" .
								"    </table>\n" .
								"    <p style=\"margin: 0 0 25px; font-size: 14px; line-height: 1.6; color: #666666;\">Si no solicitaste recuperar tu contraseña, puedes ignorar este correo. Tu contraseña no será cambiada.</p>\n" .
								"    <p style=\"margin: 35px 0 0; padding-top: 20px; border-top: 1px solid #e0e0e0; font-size: 12px; line-height: 1.6; color: #999999;\">Este enlace expirará en 1 hora por seguridad.</p>\n" .
								"    <div style=\"margin: 35px 0 0; padding-top: 20px; border-top: 1px solid #e0e0e0;\">\n" .
								"        <p style=\"margin: 0 0 12px; font-size: 12px; color: #666666; text-align: center;\">© 2025 Maurten. Todos los derechos reservados.</p>\n" .
								"        <p style=\"margin: 0 0 12px; font-size: 11px; color: #999999; text-align: center;\">Este es un correo automático, por favor no respondas a este mensaje.</p>\n" .
								"    </div>\n" .
								"</div>";
		
		$additional_variables = [
			"descripcion" => $descripcion_html
		];

        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => $instancias["EMAIL_INSTANCIA"],
                        'Name' => $instancias["TITULO"]
                    ],
                    'To' => [
                        [
                            'Email' => $email,
                            'Name' => $usuario["NOMBRE"]
                        ]
                    ],
                    'TemplateID' => (int)$instancias["ID_TEMPLATE_MAILJET"],
                    'TemplateLanguage' => true,
                    'Subject' => $asunto,
                    'Variables' => $additional_variables
                ]
            ]
        ];

        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

        if(!$email_result->success())
        {
            $error_data = $email_result->getData();
            if(isset($error_data['Messages']) && isset($error_data['Messages'][0]['Errors']))
            {
                $codigo_error = "ERR-000033";
                $mensaje_error = "Error al enviar correo: " . $error_data['Messages'][0]['Errors'][0]['ErrorMessage'];
            }
            else
            {
                $codigo_error = "ERR-000034";
                $mensaje_error = "Error al enviar correo. Por favor intenta más tarde.";
            }
            $tipo_error = "ENVÍO DE CORREO";
            return false;
        }

        $other_returns["email_enviado"] = true;
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Correo enviado correctamente!",
            "message" => "Se ha enviado un correo electrónico con las instrucciones para recuperar tu contraseña",
            "data" => $other_returns
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
									"API" => "PUBLICA",
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/recuperar/password/usuario/",
									"UBICACION_ARCHIVO" => "usuarios.php"
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
				$tipo_error = "INSERCION SQL";
                return false;
            }

            return true;
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" =>  "No se pudo enviar el correo",
                "message" => "No se pudo enviar el correo. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo enviar el correo",
                "message" => "No se pudo enviar el correo. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_recuperar_password_user");

//====ACTUALIZAR CONTRASEÑA CON VALIDACION DE EXPIRACION DE TOKEN=============
$router->map('PUT', "$entidad/actualizar/password/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["TOKEN", "PASSWORD"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, &$columnas_permitidas, &$other_returns)
    {
        if(!isset($data["TOKEN"]) || trim($data["TOKEN"]) === "")
        {
            $codigo_error = "ERR-00001";
            $mensaje_error = "Se requiere el campo TOKEN";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($data["PASSWORD"]) || trim($data["PASSWORD"]) === "")
        {
            $codigo_error = "ERR-00002";
            $mensaje_error = "Se requiere el campo PASSWORD";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($data);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-00003";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                    [
                                        "ID",
                                        "FECHA_ACTUALIZACION"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ACTIVO" => 0,
                                        "TOKEN" => $data["TOKEN"]
                                    ]
        );
		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000050";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			$other_returns["query"] = $database->last();
			return false;
		}

        if(!$usuario)
        {
            $codigo_error = "ERR-00004";
            $mensaje_error = "No existe un usuario con este token o el token ya fue utilizado";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        date_default_timezone_set('America/Mexico_City');
        $fecha_token = strtotime($usuario["FECHA_ACTUALIZACION"]);
        $ahora = time();
        $diferencia_horas = ($ahora - $fecha_token) / 3600;

        if($diferencia_horas > 1)
        {
            $codigo_error = "ERR-00005";
            $mensaje_error = "El token ha caducado. Por favor solicita un nuevo enlace de recuperación";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $validation = (preg_match('/[A-Z]+/', $data["PASSWORD"]) && preg_match('/[\d]+/', $data["PASSWORD"]) && strlen($data["PASSWORD"]) >= 8);

        if(!$validation)
        {
            $codigo_error = "ERR-00006";
            $mensaje_error = "Password no cumple los parámetros de seguridad (mínimo 8 caracteres, 1 mayúscula, 1 número)";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $password_hash = password_hash($data["PASSWORD"], PASSWORD_DEFAULT);

        $data_update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
                                            [
                                                "PASSWORD" => $password_hash,
                                                "TOKEN" => NULL
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ACTIVO" => 0,
                                                "TOKEN" => $data["TOKEN"]
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000051";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Contraseña actualizada correctamente!",
            "message" => "Se ha actualizado la contraseña correctamente",
            "data" => $other_returns
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
									"API" => "PUBLICA",
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PUT::/actualizar/password/usuario/",
                                    "UBICACION_ARCHIVO" => "usuarios.php"
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
				$tipo_error = "INSERCION SQL";
                return false;
            }

            return true;
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" =>  "No se pudo actualizar la contraseña",
                "message" => "No se pudo actualizar la contraseña. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo actualizar la contraseña",
                "message" => "No se pudo actualizar la contraseña. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_actualizar_password_user");
?>