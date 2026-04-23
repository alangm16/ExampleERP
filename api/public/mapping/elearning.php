<?php

$entidad = "public/elearning";

// ============= POST CREAR NUEVO USUARIO ==========================
$router->map('POST', "$entidad/nuevo_usuario/", function (){
	global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

	$usuario = file_get_contents('php://input');
	$usuario = json_decode($usuario, true);

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$usuario, $mailjet, $mailjet_resources)
	{ 
		// ----------- Validación de correo nuevo ----------------

			if(!$usuario["CORREO"]){
				$codigo_error = "ELN-000001";
				$mensaje_error = "Email inválido";
				$tipo_error = "VALIDACIÓN EMAIL";
				return false;
			}

			if($database->has("TBL_WEBSITE_USUARIOS_PUBLICOS", ["EMAIL" => $usuario["CORREO"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 1])){
				$codigo_error = "ELN-000001";
				$mensaje_error = "Usuario existente con correo proporcionado";
				$tipo_error = "VALIDACIÓN EMAIL";
				return false;
			}

		// -------------------------------------------------------

		// ------------ Validación de contraseña -----------------

			$password = $usuario["CONTRASENA"];

			if (is_null($password) or $password == "") { 
				$codigo_error = "ELN-000001";
				$mensaje_error = "Password inválido";
				$tipo_error = "VALIDACIÓN CONTRASEÑA";
				return false;
			}
	
			$validation = (preg_match('/[A-Z]+/', $password) && preg_match('/[\d]+/', $password) && strlen($password) >= 8);
	
			if (!$validation) {
				$codigo_error = "ELN-000001";
				$mensaje_error = "Password no cumple los parámetros de seguridad";
				$tipo_error = "VALIDACIÓN CONTRASEÑA";
				return false;
			}

			$password = password_hash($password, PASSWORD_DEFAULT);

		// -------------------------------------------------------			

			$usuario_inactivo = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", "ID", ["EMAIL" => $usuario["CORREO"], "ID_INSTANCIA" => $INSTANCIA, "ACTIVO" => 0]);
			$id = null;
			if($usuario_inactivo)
			{
				$id = is_array($usuario_inactivo) ? $usuario_inactivo["ID"] : $usuario_inactivo;
				$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
					[
						"ACTIVO" => 1,
						"NOMBRE" => $usuario["NOMBRE"],
						"USUARIO" => $usuario["NOMBRE"],
						"TELEFONO" => $usuario["CELULAR"],
						"PASSWORD" => $password
					],
					["ID" => $id, "ID_INSTANCIA" => $INSTANCIA]
				);
				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000051";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}
				$database->update("TBL_ELEARNING_USUARIOS_PUBLICOS",
					[
						"NOMBRE" => $usuario["NOMBRE"],
						"EMAIL" => $usuario["CORREO"],
						"TELEFONO" => $usuario["CELULAR"],
						"GRADO_ESTUDIOS" => $usuario["GRADO_ESTUDIOS"],
						"INSTITUTO" => $usuario["COLEGIO"],
						"ESTADO" => $usuario["ESTADO"],
						"FECHA_NACIMIENTO" => $usuario["FECHA_NACIMIENTO"],
						"SEXO" => $usuario["SEXO"],
						"NUM_ALUMNOS" => $usuario["NUM_ALUMNOS"],
						"ARCHIVADO" => 0
					],
					["ID_USUARIO_PUBLICO" => $id, "ID_INSTANCIA" => $INSTANCIA]
				);
				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000052";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}
				$database->update("TBL_WEBINARS_USUARIOS",
					[
						"NOMBRE" => $usuario["NOMBRE"],
						"EMAIL" => $usuario["CORREO"],
						"TELEFONO" => $usuario["CELULAR"],
						"FECHA_NACIMIENTO" => $usuario["FECHA_NACIMIENTO"]
					],
					["ID_USUARIO_PUBLICO" => $id, "ID_INSTANCIA" => $INSTANCIA]
				);
				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000052";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}
			}
			else
			{
		// ------------ Insert Usuario Público  ------------------

			$usuario_publico = $database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
											[   
												"ID_INSTANCIA" => $INSTANCIA,
												"NOMBRE" => $usuario["NOMBRE"],
												"APELLIDOS" => '',
												"USUARIO" => $usuario["NOMBRE"],
												"ACTIVO" => 1,
												"EMAIL" => $usuario["CORREO"],
												"TELEFONO" => $usuario["CELULAR"],
												"PASSWORD" => $password												
											] 
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000051";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$id = $database->id();

			$usuario_publico = $database->insert("TBL_ELEARNING_USUARIOS_PUBLICOS", 
								[   
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_USUARIO_PUBLICO" => $id,
									"NOMBRE" => $usuario["NOMBRE"],									
									"EMAIL" => $usuario["CORREO"],
									"TELEFONO" => $usuario["CELULAR"],
									"GRADO_ESTUDIOS" => $usuario["GRADO_ESTUDIOS"],
									"INSTITUTO" => $usuario["COLEGIO"],
									"ESTADO" => $usuario["ESTADO"],
									"FECHA_NACIMIENTO" => $usuario["FECHA_NACIMIENTO"],
									"SEXO" => $usuario["SEXO"],
									"NUM_ALUMNOS" => $usuario["NUM_ALUMNOS"]																
								] 
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}
		
			$usuario_webinar = $database->insert("TBL_WEBINARS_USUARIOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_USUARIO_PUBLICO" => $id,
                                    "NOMBRE" => $usuario["NOMBRE"],
                                    "APELLIDO" => '',
                                    "EMAIL" => $usuario["CORREO"],
                                    "TELEFONO" => $usuario["CELULAR"],
                                    "FECHA_NACIMIENTO" => $usuario["FECHA_NACIMIENTO"]
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "ELN-0000052";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
			}
		// -------------------------------------------------------
		
		// --------------- Correo de Bienvenida ------------------

			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' => 'noreplay@clevertechnology.com.mx',
							'Name' => 'Fundación en Cuentos te Encuentro'
						],
						'To' => [
							[
								'Email' => $usuario["CORREO"],
							]
						],
						'TemplateID' => 6259805,
						'TemplateLanguage' => true,
						'Subject' =>  'Registro Exitoso',
						'Variables' => [
							"usuario" => $usuario["NOMBRE"]
						]
					]
				]
			];
		
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

			$envio_response = $email_result->getData()['Messages'][0];
			if($envio_response['Status'] !== 'success') {
				$codigo_error = "SOP-000007";
				$mensaje_error = "No se logró enviar un correo a " . $usuario["CORREO"];
				$tipo_error = "VALIDACION DATA OBTENIDA	";
				return false;
			} 

		// -------------------------------------------------------

		// --------------- Correo Aviso Nueva inscripción ------------------

			$mail = $database->select("TBL_WEBSITE_SITIOS",
									"*",
									[
										"ID_INSTANCIA" => $INSTANCIA,
									]
			);

			if(empty($mail) || empty($mail[0]["EMAILS"])) {
				$codigo_error = "ELN-0000055";
				$mensaje_error = "No se encontró email de contacto para esta instancia";
				$tipo_error = "VALIDACIÓN EMAIL CONTACTO";
				return false;
			}

			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' => 'noreplay@clevertechnology.com.mx',
							'Name' => 'Fundación en Cuentos te Encuentro'
						],
						'To' => [
							[
								'Email' => $mail[0]["EMAILS"],
							]
						],
						'TemplateID' => 6426845,
						'TemplateLanguage' => true,
						'Subject' =>  'Nueva inscripción al curso.',
						'Variables' => [
							"usuario" => $usuario["NOMBRE"],
							"colegio" => $usuario["COLEGIO"],
							"estado" => $usuario["ESTADO"]
						]
					]
				]
			];

			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

			$envio_response = $email_result->getData()['Messages'][0];
			if($envio_response['Status'] !== 'success') {
				$codigo_error = "SOP-000007";
				$mensaje_error = "No se logró enviar el correo al administrador";
				$tipo_error = "VALIDACION DATA OBTENIDA	";
				return false;
			}

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Usuario creado!",
						"message" => "Se ha creado con éxito el nuevo usuario.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al crear el usuario",
						"message" => "No se pudo crear el usuario debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_post_nuevo_usuario");

// ============= GET OBTENER INFO CURSO ==========================
$router->map('GET', "$entidad/info_curso/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$id_curso = $_REQUEST["ID_CURSO"];
	$id_alumno = $_REQUEST["ID_ALUMNO"];

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$info_curso = [];
	
	// Se adapto para validar contenido bloqueado en el curso de fundacion en cuentos
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_curso, &$id_alumno, &$info_curso)
	{ 
		// ----- Obtenemos información general del curso ---------

			$info_curso = $database->get("TBL_CUSTOM_CURSOS",
										"*",
										[
											"ID" => $id_curso,
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos información del pago ---------
			$true_id = $database->get("TBL_WEBINARS_USUARIOS",
										"ID",
										[
											"ID_USUARIO_PUBLICO" => (int)$id_alumno,
										]
			);
			$true_id_2 = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
										"ID",
										[
											"ID_USUARIO_PUBLICO" => (int)$id_alumno,
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000056";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if ($true_id) {
				$info_pago = $database->get("TBL_WEBINARS_PAGO",
											"*",
											[
												"ID_USUARIO" => $true_id,
												"ID_INSTANCIA" => $INSTANCIA,
												"ARCHIVADO" => 0,
												"STATUS" => 'pagada'
											]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000057";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$email = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
										"EMAIL",
										[
											"ID_USUARIO_PUBLICO" => (int)$id_alumno,
										]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000058";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				if($info_pago) {
					$info_pago["email"] = $email;
				}
			}

		// -------------------------------------------------------

		// ----- Validación: Usuario debe tener pago registrado -----
		if (!$info_pago) {
			$codigo_error = "ELN-0000059";
			$mensaje_error = "Usuario no tiene pago registrado para este curso";
			$tipo_error = "VALIDACIÓN PAGO";
			return false;
		}

		// -------------------------------------------------------

		// -------- Obtenemos los módulos del curso --------------

			$modulos_curso = $database->select("TBL_CUSTOM_CURSOS_MODULOS",
				"*",
				[
					"ID_CURSO" => $id_curso,
					"ID_INSTANCIA" => $INSTANCIA,
					"ARCHIVADO" => 0,
					"ORDER" => ["ORDEN" => "ASC"]
				]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
			$codigo_error = "ELN-0000052";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
			}

		// -------------------------------------------------------

		// -------- Obtenemos las clases de cada módulo -----------
			foreach($modulos_curso as $key => $modulo){

				$clases = $database->select("TBL_CUSTOM_CURSOS_CLASES",
				"*",
				[
					"ID_MODULO" => $modulo["ID"],
					"ID_INSTANCIA" => $INSTANCIA,
					"ARCHIVADO" => 0,
					"ORDER" => ["ORDEN" => "ASC"]
					]
				);
				if($info_pago && isset($info_pago['TIPO_CURSO']) && $info_pago['TIPO_CURSO'] == 'teorico')
				{
					foreach($clases as $key1 => $clase){
						// Asignar TIPO_ICONO para todas las clases
						if($clase['ID_QUIZZ'] != null)
						{
							$clases[$key1]['TIPO_ICONO'] = 'quiz';
						}
						elseif ($clase['LINK'] != null)
						{
							$clases[$key1]['TIPO_ICONO'] = 'video_encuentos';
						}
						elseif($clase['YOUTUBE'] != null)
						{
							$clases[$key1]['TIPO_ICONO'] = 'video_youtube';
						}
						elseif($clase['DOCUMENTO'] != null && $clase['LINK'] == null)
						{
							$clases[$key1]['TIPO_ICONO'] = 'documento';
						}
						elseif($clase['ID_BLOG'] != null && $clase['TAREA'] != null)
						{
							$clases[$key1]['TIPO_ICONO'] = 'tarea';
						}
						else
						{
							$clases[$key1]['TIPO_ICONO'] = 'lectura';
						}

						if(isset($clase['TIPO_CURSO']) && $clase['TIPO_CURSO'] == 'completo')
						{
							$clases[$key1]['CATEGORIA'] = 1; 
							$clases[$key1]['ID_BLOG'] = '0-0';
							$clases[$key1]['TAREA'] = null;
							$clases[$key1]['ID_QUIZZ'] = null;
							$clases[$key1]['PREGUNTAS'] = null;
							$clases[$key1]['LINK'] = null;
							$clases[$key1]['NOMBRE_YOUTUBE'] = null;
							$clases[$key1]['YOUTUBE'] = null;
							$clases[$key1]['NOMBRE_DOCUMENTO'] = null;
							$clases[$key1]['DOCUMENTO'] = null;
							$clases[$key1]['INSTRUCCIONES'] = null;
						}
					}	
				}
				$modulos_curso[$key]["CLASES"] = $clases;
				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000052";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}
				$info_curso['info_pago'] = $info_pago;
				
				$puntos_usuario = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
					"PUNTOS",
					[
						"ID" => $true_id_2,
						"ID_INSTANCIA" => $INSTANCIA,
						"ARCHIVADO" => 0
					]);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000052";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$info_curso['PUNTOS'] = $puntos_usuario ? $puntos_usuario : 0;

				$insignias_modulo = $database->select("TBL_ELEARNING_INSIGNIAS",
					"*",
					[
						"ID_MODULO" => $modulo["ID"],
						"ID_INSTANCIA" => $INSTANCIA,
						"ARCHIVADO" => 0
					]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000052";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$modulos_curso[$key]["INSIGNIAS"] = $insignias_modulo;
			}

		// -------------------------------------------------------

		// -------- Verificamos clase vista por alumno -----------

			$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS","*",["ID_USUARIO_PUBLICO" => $id_alumno, "ID_INSTANCIA" => $INSTANCIA, "ACTUALIZADO" => 0]);
 
			foreach($modulos_curso as $key => $modulo){

				foreach($modulo["CLASES"] as $key1 => $clase){

					$modulos_curso[$key]["CLASES"][$key1]["CHECK"] = $database->has(						
						"TBL_CUSTOM_CLASES_USUARIO",
						[
							"ID_USUARIO" => $id_webinar_usuario["ID"],
							"ID_CLASE" => $clase["ID"],
							"ID_INSTANCIA" => $INSTANCIA,
							"VISTO" => 1
						]
					);

					$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = "ELN-0000052";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					if($database->has("TBL_CUSTOM_CURSOS_EVIDENCIAS",["ID_INSTANCIA" => $INSTANCIA, "ID_CLASE" => $clase["ID"], "ID_USUARIO" => $id_webinar_usuario["ID"], "STATUS" => "RECHAZADA", "ARCHIVADO" => 0])){
						$modulos_curso[$key]["CLASES"][$key1]["RECHAZADA"] = true;
					}
					else{
						$modulos_curso[$key]["CLASES"][$key1]["EVIDENCIA"] = false;
					}

				}

			}

		// -------------------------------------------------------

		$info_curso["MODULOS"] = $modulos_curso;
		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $info_curso,
						"message" => "Se ha obtenido la información correspondiente al curso.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida del curso.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_info_curso");

// ============= GET ALL CURSOS ==========================
$router->map('GET', "$entidad/cursos/", function (){
	global $database, $INSTANCIA, $USUARIO;
	
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$cursos = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$cursos)
	{ 
		// ---- Obtenemos información de todos los cursos --------

			$cursos = $database->select("TBL_CUSTOM_CURSOS",
										"*",
										[										
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $cursos,
						"message" => "Se ha obtenido la información de todos los cursos.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida de cursos.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_all_cursos");

// ============= GET ALL CURSOS BY ALUMNO ==========================
$router->map('GET', "$entidad/cursos_by_alumno/", function (){
	global $database, $INSTANCIA, $USUARIO;
	
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$cursos = [];
	$id_alumno = $_REQUEST["ID_ALUMNO"];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$cursos, &$id_alumno)
	{ 
		// ---- Obtenemos información de todos los cursos --------

			$cursos = $database->select("TBL_CUSTOM_CURSOS",
										"*",
										[										
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ---------- Obtenemos id de webinar usuario ------------

			$webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
										"*",
										[										
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_USUARIO_PUBLICO" => $id_alumno
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// --- Revisamos si el alumno esta inscrito al cruso -----

			if($webinar_usuario && isset($webinar_usuario["ID"]))
			{
				foreach($cursos as $key => $curso){

					if($database->has("TBL_WEBINARS_PAGO",["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $curso["ID"], "ID_USUARIO" => $webinar_usuario["ID"], "ARCHIVADO" => 0, "STATUS" => "pagada"])){
						$cursos[$key]["INSCRIPCION"] = 'pagada';
					}
					else if($database->has("TBL_WEBINARS_PAGO",["ID_INSTANCIA" => $INSTANCIA, "ID_CURSO" => $curso["ID"], "ID_USUARIO" => $webinar_usuario["ID"], "ARCHIVADO" => 0, "STATUS" => "pendiente"])){
						$cursos[$key]["INSCRIPCION"] = 'pendiente';
					}
					else{
						$cursos[$key]["INSCRIPCION"] = null;
					}

				}
			}
			else
			{
				foreach($cursos as $key => $curso){
					$cursos[$key]["INSCRIPCION"] = null;
				}
			}

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $cursos,
						"message" => "Se ha obtenido la información de todos los cursos por alumno.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida de cursos por alumno.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_all_cursos_by_alumno");

// ============= UPDATE CLASE VISTA BY USUARIO =========================
$router->map('POST', "$entidad/clase_vista/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$usuario = file_get_contents('php://input');
	$usuario = json_decode($usuario, true);

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$USUARIO,  &$codigo_error, &$mensaje_error, &$tipo_error, &$usuario)
	{ 
		// ------ Obtenemos ID_WEBINAR_USUARIO --------

			$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
											"*",
											[											
												"ID_USUARIO_PUBLICO" => $usuario["ID_USUARIO"],
												"ID_INSTANCIA" =>$INSTANCIA,
												
											]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ------ Validación registro previo de clase vista ------

			$registro_clase = $database->get("TBL_CUSTOM_CLASES_USUARIO",
											"*",
											[
												"ID_CLASE" => $usuario["ID_CLASE"],
												"ID_USUARIO" => $id_webinar_usuario["ID"],
												"ID_INSTANCIA" =>$INSTANCIA,
												"VISTO" => 1
											]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000053";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Registro en caso de no existir registro previo ---


			$condicion = $database->get("TBL_CUSTOM_CURSOS_CLASES","*",["ID_INSTANCIA" => $INSTANCIA, "ID" => $usuario["ID_CLASE"]]);
			
			if(!$registro_clase && $condicion["ID_QUIZZ"] == null){				

				$registro_clase = $database->insert("TBL_CUSTOM_CLASES_USUARIO",
													[
														"ID_CLASE" => $usuario["ID_CLASE"],
														"ID_USUARIO" => $id_webinar_usuario["ID"],
														"ID_INSTANCIA" =>$INSTANCIA,
														"VISTO" => 1
													]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000054";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

			}

		// -------------------------------------------------------			

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Clase registrada!",
						"message" => "Se ha registrado la visualización de la clase por parte del alumno.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al registrar la clase",
						"message" => "No se pudo registrar la clase debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_post_clase_vista");

// ============= GET PROGRESO CURSO BY ALUMNO ==========================
$router->map('GET', "$entidad/progreso_curso_by_alumno/", function (){
	global $database, $INSTANCIA, $USUARIO;
	
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$id_alumno = $_REQUEST["ID_ALUMNO"];
	$id_curso = $_REQUEST["ID_CURSO"];

	$progreso = 0;
	$total_clases = 0;
	$total_clases_vistas = 0;
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_alumno, &$id_curso, &$progreso, &$total_clases, &$total_clases_vistas)
	{ 
		// -------- Obtenemos total de clases de curso -----------

			$clases = $database->select("TBL_CUSTOM_CURSOS_CLASES",
				[
					'[><]TBL_CUSTOM_CURSOS_MODULOS' => ['ID_MODULO' => 'ID']
				],
				[
					"TBL_CUSTOM_CURSOS_CLASES.ID"	
				],
				[
					"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
					"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
					"TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$total_clases = count($clases);

		// -------------------------------------------------------

		// ------ Obtenemos ID_WEBINAR_USUARIO --------

			$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
											"*",
											[											
												"ID_USUARIO_PUBLICO" => $id_alumno,
												"ID_INSTANCIA" =>$INSTANCIA,
												"ACTUALIZADO" => 0
											]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000051";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos total de clases vistas por usuario ----

			$clases_vistas = $database->select("TBL_CUSTOM_CLASES_USUARIO",
												[
													'[><]TBL_CUSTOM_CURSOS_CLASES' => ['ID_CLASE' => 'ID'],
													'[>]TBL_CUSTOM_CURSOS_MODULOS' => ['TBL_CUSTOM_CURSOS_CLASES.ID_MODULO' => 'ID']
												],
												[
													'TBL_CUSTOM_CLASES_USUARIO.ID'
												],
												[
													"TBL_CUSTOM_CURSOS_MODULOS.ID_CURSO" => $id_curso,
													"TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $id_webinar_usuario["ID"],
													"TBL_CUSTOM_CLASES_USUARIO.ID_INSTANCIA" => $INSTANCIA
												]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$total_clases_vistas = count($clases_vistas);

		// -------------------------------------------------------

		// -------- Obtenemos el progreso del alumno -------------

			$progreso = (intval($total_clases_vistas)/intval($total_clases))*100;

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $progreso,
						"total_clases" => $total_clases,
						"total_clases_vistas" => $total_clases_vistas,
						"message" => "Se ha obtenido el progreso del curso.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida de cursos.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_progreso_curso_by_alumno");

// ============= INSERT EVIDENCIA CLASE  =========================
$router->map('PUT', "$entidad/clase_evidencia/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$entrega = file_get_contents('php://input');
	$entrega = json_decode($entrega, true);	

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$USUARIO,  &$codigo_error, &$mensaje_error, &$tipo_error, $entrega)
	{ 
		// ------ Obtenemos ID_WEBINAR_USUARIO --------

			$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
												"*",
												[											
													"ID_USUARIO_PUBLICO" => $entrega["ID_USUARIO"],
													"ID_INSTANCIA" =>$INSTANCIA
													
												]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000051";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			//Comprobamos que curso este activo

			

			
				$true_id = $database->get("TBL_WEBINARS_USUARIOS",
											"ID",
											[
												"ID_USUARIO_PUBLICO" => $entrega["ID_USUARIO"],
											]
				);

				if ($true_id) {

					$info_pago = $database->get("TBL_WEBINARS_PAGO",
												"ARCHIVADO",
												[
													"ID_USUARIO" => $true_id,
													"ID_INSTANCIA" => $INSTANCIA,
													"STATUS" => 'pagada',
													"ID_CURSO" => $entrega["ID_CURSO"]

												]
					);

					$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = "ELN-0000057";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					if($info_pago["ARCHIVADO"] == 1){
						$codigo_error = "ELN-0000058";
						$mensaje_error = "El usuario ya no tiene acceso a este curso";
						$tipo_error = "PERMISOS DE USUARIO";
						return false;
					}
					else if($info_pago["ARCHIVADO"] == 0)
					{
						// ------ Insertamos la entrega de documentos  -----------

						foreach($entrega["DOCUMENTOS"] as $archivo){

								$entrega_documento = $database->insert("TBL_CUSTOM_CURSOS_EVIDENCIAS",											
																		[
																			"ID_CLASE" => $entrega["ID_CLASE"],
																			"ID_USUARIO" => $id_webinar_usuario["ID"],
																			"ID_INSTANCIA" =>$INSTANCIA,
																			"ARCHIVO" => $archivo["ARCHIVO"]
																		]
								);

								$error_info = $database->error();
								if ($error_info[2])
								{
									$codigo_error = "ELN-0000051";
									$mensaje_error = $error_info[2];
									$tipo_error = "CONSULTA SQL";
									return false;
								} 

						}

					// -------------------------------------------------------		

					// ------ Insertamos la entrega de documentos  -----------

						foreach($entrega["RESPUESTAS"] as $clave => $respuesta)
						{

							$entrega_documento = $database->insert("TBL_CUSTOM_CURSOS_EVIDENCIAS",											
																	[
																		"ID_CLASE" => $entrega["ID_CLASE"],
																		"ID_USUARIO" => $id_webinar_usuario["ID"],
																		"ID_INSTANCIA" =>$INSTANCIA,
																		"PREGUNTA" => $clave,
																		"RESPUESTA" => $respuesta
																	]
							);

							$error_info = $database->error();
							if ($error_info[2])
							{
								$codigo_error = "ELN-0000051";
								$mensaje_error = $error_info[2];
								$tipo_error = "CONSULTA SQL";
								return false;
							}

						}

					}


					
				}
			
			

	
		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Evidencia registrada!",						
						"message" => "Se ha registrado la evidencia de la clase por parte del alumno.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al registrar la evidencia de clase",
						"message" => "No se pudo registrar la evidencia de clase debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_put_clase_evidencia");

//==================RESCATAMOS TIPO DE CURSO PARA URL
$router->map('GET', "$entidad/validar_tipo_curso/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$id_alumno = $_REQUEST["ID_ALUMNO"];
	$id_curso = $_REQUEST["ID_CURSO"];

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, $id_alumno,$id_curso)
	{
		$true_id = $database->get("TBL_WEBINARS_USUARIOS",
												"ID",
												[
													"ID_USUARIO_PUBLICO" => (int)$id_alumno,
												]
		);

		$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000056";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
		}

		if($true_id){
			$TIPO_CURSO = $database->get("TBL_WEBINARS_PAGO",
										"TIPO_CURSO",
										[
											"ID_USUARIO" => $true_id,
											"ID_INSTANCIA" => $INSTANCIA,
											"STATUS" => 'pagada',
											"ID_CURSO" => $id_curso
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
			}

			
		}
		else{
			$codigo_error = "ELN-0000055";
			$mensaje_error = "El usuario no existe o no esta registrado en la plataforma";
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		

		if($TIPO_CURSO === 'teorico')
		{
			$objeto=false;
		}
		else if($TIPO_CURSO === 'completo')
		{
			$objeto=true;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se han obtenido los datos correctamente",
						"data" => $objeto
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/obtener_objeto/",
									"UBICACION_ARCHIVO" => "nombre_archivo.php",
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
							"title" =>  "No se pudo obtener la información",
							"message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo obtener la información",
							"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."validar_tipo_curso");


//============= RESCATAMOS SI USUARIO ACTIVO EN CURSO 

$router->map('GET', "$entidad/validar_usuario_activo/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$id_alumno = $_REQUEST["ID_ALUMNO"];

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, $id_alumno)
	{
		$true_id = $database->get("TBL_WEBINARS_USUARIOS",
												"ID",
												[
													"ID_USUARIO_PUBLICO" => (int)$id_alumno,
												]
		);

		$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000056";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
		}

		if($true_id){
			$esta_activo = $database->get("TBL_WEBINARS_PAGO",
										"ARCHIVADO",
										[
											"ID_USUARIO" => $true_id,
											"ID_INSTANCIA" => $INSTANCIA,
											"STATUS" => 'pagada'
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
			}

			
		}
		else{
			$codigo_error = "ELN-0000055";
			$mensaje_error = "El usuario no existe o no esta registrado en la plataforma";
			$tipo_error = "CONSULTA SQL";
			return false;
		}


		if($esta_activo["ARCHIVADO"] == 0)
		{
			$objeto=true;
		}
		else if($esta_activo["ARCHIVADO"] == 1)
		{
			$objeto=false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se han obtenido los datos correctamente",
						"data" => $objeto
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/obtener_objeto/",
									"UBICACION_ARCHIVO" => "nombre_archivo.php",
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
							"title" =>  "No se pudo obtener la información",
							"message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo obtener la información",
							"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."validar_usuario_activo");


// ============= EDITAR EVIDENCIA CLASE  =========================
$router->map('POST', "$entidad/clase_evidencia/", function (){
	global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

	$entrega = file_get_contents('php://input');
	$entrega = json_decode($entrega, true);	

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$USUARIO,  &$codigo_error, &$mensaje_error, &$tipo_error, $entrega, $mailjet, $mailjet_resources)
	{ 
		// ------ Obtenemos ID_WEBINAR_USUARIO --------

			$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
												"*",
												[											
													"ID_USUARIO_PUBLICO" => $entrega["ID_USUARIO"],
													"ID_INSTANCIA" =>$INSTANCIA,
													"ACTUALIZADO" => 0
												]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000051";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// ------ Insertamos la entrega de documentos  -----------

			$archivar_documentos = $database->update("TBL_CUSTOM_CURSOS_EVIDENCIAS",
													[
														"ARCHIVADO" => 1
													],
													[
														"ID_CLASE" => $entrega["ID_CLASE"],
														"ID_USUARIO" => $id_webinar_usuario["ID"],
														"ID_INSTANCIA" => $INSTANCIA,
														"PREGUNTA" => null,
														"RESPUESTA" => null
													]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000051";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------	

		// ------ Insertamos la entrega de documentos  -----------

			foreach($entrega["DOCUMENTOS"] as $archivo){

				$entrega_documento = $database->insert("TBL_CUSTOM_CURSOS_EVIDENCIAS",											
														[
															"ID_CLASE" => $entrega["ID_CLASE"],
															"ID_USUARIO" => $id_webinar_usuario["ID"],
															"ID_INSTANCIA" =>$INSTANCIA,
															"ARCHIVO" => $archivo["ARCHIVO"]
														]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000051";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

			}

		// -------------------------------------------------------		

		// ------ Actualizamos las respuestas del alumno  -----------

			foreach($entrega["RESPUESTAS"] as $clave => $respuesta){

				$entrega_documento = $database->update("TBL_CUSTOM_CURSOS_EVIDENCIAS",	
														[
															"RESPUESTA" => $respuesta,
															"STATUS" => "PENDIENTE",
															"FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
														],										
														[
															"ID_CLASE" => $entrega["ID_CLASE"],
															"ID_USUARIO" => $id_webinar_usuario["ID"],
															"ID_INSTANCIA" =>$INSTANCIA,
															"PREGUNTA" => $clave					
														]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000051";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

			}

		// -------------------------------------------------------		

		// ----- Obtenemos información de la clase---------

			$info_clase = $database->get("TBL_CUSTOM_CURSOS_CLASES",	
					[
						"[><]TBL_CUSTOM_CURSOS_MODULOS" => ["ID_MODULO" => "ID"]
					],
					[
						"TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE)",
						"TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO)"
					],							
					[											
						"TBL_CUSTOM_CURSOS_CLASES.ID" => $entrega["ID_CLASE"],
						"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA
					]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos información del alumno ---------

			$info_alumno = $database->get("TBL_WEBINARS_USUARIOS",	
					"*",								
					[											
						"ID" => $id_webinar_usuario["ID"],
						"ID_INSTANCIA" => $INSTANCIA
					]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// --------------- Correo de aviso a alumno------------------

			$mail = $database->select("TBL_WEBSITE_SITIOS",
										"*",
										[
											"ID_INSTANCIA" => $INSTANCIA,
										]
			);

			if(empty($mail) || empty($mail[0]["EMAILS"])) {
			$codigo_error = "ELN-0000060";
			$mensaje_error = "No se encontró email de contacto para esta instancia";
			$tipo_error = "VALIDACIÓN EMAIL CONTACTO";
			return false;
			}

			$body = [
				'Messages' => [
					[
						'From' => [
							'Email' => 'noreplay@clevertechnology.com.mx',
							'Name' => 'Fundación en Cuentos te Encuentro'
						],
						'To' => [
							[
								'Email' => $mail[0]["EMAILS"],
							]
						],
						'TemplateID' => 6617253,
						'TemplateLanguage' => true,
						'Subject' =>  'Corrección de evidencia de clase',
						'Variables' => [
							"alumno" => $info_alumno["NOMBRE"],
							"clase" => $info_clase["CLASE"],
							"modulo" => $info_clase["MODULO"]
						]
					]
				]
			];
		
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

			$envio_response = $email_result->getData()['Messages'][0];
			if($envio_response['Status'] !== 'success') {
				$codigo_error = "SOP-000007";
				$mensaje_error = "No se logró enviar el correo al contacto configurado";
				$tipo_error = "VALIDACION DATA OBTENIDA";
				return false;
			}

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Evidencia actualizada!",						
						"message" => "Se ha actualizado la evidencia de la clase por parte del alumno.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al actualizar la evidencia de clase",
						"message" => "No se pudo actualizar la evidencia de clase debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_post_editar_clase_evidencia");

// ============= GET ENTREGA CLASE BY ALUMNO ==========================
$router->map('GET', "$entidad/entrega_clase_by_alumno/", function (){
	global $database, $INSTANCIA, $USUARIO;
	
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$id_alumno = $_REQUEST["ID_ALUMNO"];
	$id_clase = $_REQUEST["ID_CLASE"];

	$evidencias = [];
	$clase_info = [];
	$aprobada = '';
	$entrega_doc = false;
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_alumno, &$id_clase, &$evidencias, &$clase_info, &$aprobada, &$entrega_doc)
	{ 

		// ------ Obtenemos ID_WEBINAR_USUARIO --------

			$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
											"*",
											[											
												"ID_USUARIO_PUBLICO" => $id_alumno,
												"ID_INSTANCIA" =>$INSTANCIA,
												"ACTUALIZADO" => 0
											]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000051";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos evidencia en caso de existir -------

			$evidencias = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS",
												"*",
												[
													"ID_CLASE" => $id_clase,
													"ID_USUARIO" => $id_webinar_usuario["ID"],
													"ID_INSTANCIA" => $INSTANCIA,
													"ARCHIVADO" => 0,
													"ORDER" => ["FECHA_ACTUALIZACION" => "DESC"]
												]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}			

		// -------------------------------------------------------

		// ----- Obtenemos información general de la clase -------

			$clase_info = $database->get("TBL_CUSTOM_CURSOS_CLASES",
					"*",
					[
						"ID" => $id_clase,						
						"ID_INSTANCIA" => $INSTANCIA
					]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}			

		// -------------------------------------------------------

		// ----- Revisamos si requiere entrega de documentos -------

			$entrega_doc = $database->has("TBL_CUSTOM_CURSOS_QUIZZES_PREGUNTAS",					
					[
						"ID_QUIZZ" => $id_clase,						
						"ID_INSTANCIA" => $INSTANCIA,
						"TIPO" => 'doc'
					]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}			

		// -------------------------------------------------------

		// ----- Revisamos evidencia aprovada -------

			$aprobada = $database->has("TBL_CUSTOM_CLASES_USUARIO",					
					[
						"ID_CLASE" => $id_clase,						
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO" => $id_webinar_usuario["ID"],
						"VISTO" => 1
					]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}			

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"data" => [							
							'EVIDENCIAS' => $evidencias,
							'INFO_CLASE' => $clase_info,
							'APROBADA' => $aprobada,
							'ENTREGA_DOC' => $entrega_doc
						],						
						"title" => "¡Información obtenida!",
						"message" => "Se ha obtenido la información relacionada a la entrega de evidencias.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida de la clase indicada.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_entrega_clase_by_alumno");

// ================ GET COMENTARIOS PREVIOS EVIDENCIA =================
$router->map( 'GET', "$entidad/comentarios_previos_evidencia/", function(){
	global $database, $INSTANCIA, $USUARIO;
	
	$id_alumno = $_REQUEST["id_alumno"];
	$id_clase = $_REQUEST["id_clase"];

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$comentarios = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_clase, &$id_alumno, &$comentarios)
	{ 

		// ------ Obtenemos ID_WEBINAR_USUARIO --------

			$id_webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
							"*",
							[											
								"ID_USUARIO_PUBLICO" => $id_alumno,
								"ID_INSTANCIA" =>$INSTANCIA,
								"ACTUALIZADO" => 0
							]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000051";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos preguntas del quizz ---------

			$comentarios = $database->get("TBL_CUSTOM_CURSOS_EVIDENCIAS_COMENTARIOS",
										"*",
										[											
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_CLASE" => $id_clase,
											"ID_USUARIO" => $id_webinar_usuario["ID"],
											"ARCHIVADO" => 0,
											"ORDER" => ["ID" => "DESC"]
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $comentarios,											
						"message" => "Se han obtenido los comentarios previos de la evidencia.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida.",
						"message" => "No se pudo obtener los comentarios previos a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_comentarios_previos_evidencia");

//========= GET DATOS DEL ALUMNO VISTA PERFIL ENCUENTOS ============
$router->map('GET', "$entidad/datos_alumno/", function () {
    global $database, $INSTANCIA, $global_repopath;

    // Inicializar variables de error
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // Obtener parámetro asegurando que sea número
    $id_usuario_publico = intval($_REQUEST["ID_USUARIO_PUBLICO"] ?? 0);

    // Validar el ID
    if ($id_usuario_publico <= 0) {
        $response = [
            "response" => "error",
            "title" => "ID inválido",
            "message" => "El ID_USUARIO_PUBLICO debe ser un número positivo",
            "data" => null
        ];
        print_r(json_encode($response));
        exit;
    }

    // Inicializar variable para almacenar la información del usuario
    $info_usuario = [];

    // Realizar la acción de base de datos
    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_usuario_publico, &$info_usuario, $global_repopath) {
        // ----- Obtenemos información del usuario ---------
        $usuario = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS", "*", [
            "ID_USUARIO_PUBLICO" => $id_usuario_publico,
            "ARCHIVADO" => 0
        ]);

        // Procesar imagen (verificar existencia física)
        $imagen_url = null;
        if (!empty($usuario['IMAGEN'])) {
            $ruta_imagen = $global_repopath . "/public/" . $usuario['IMAGEN'];
            if (file_exists($ruta_imagen)) {
                $imagen_url = GLOBAL_REPOSERVER . "/public/" . $usuario['IMAGEN'];
            }
        }
        
        // Si no hay imagen, usar la imagen por defecto
        if (empty($imagen_url)) {
            $imagen_url = GLOBAL_REPOSERVER . "assets/images/fundacion/defaultPerfil.png"; // Ajusta esta ruta según donde tengas tu imagen por defecto
        }

        // Agregar la URL de la imagen al objeto usuario
        $usuario['IMAGEN_URL'] = $imagen_url;

        // Manejo de errores en la consulta
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "ELN-0000053";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Almacenar la información del usuario
        $info_usuario["ELEARNING"] = $usuario;

        return true;
    }, true);

    // Preparar la respuesta
    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Información obtenida!",
            "data" => [
                "ELEARNING" => $info_usuario["ELEARNING"],
                "imagen_url" => $info_usuario["ELEARNING"]['IMAGEN_URL'] // Usamos la URL ya procesada
            ],
            "message" => "Se ha obtenido la información correspondiente al usuario.",
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener la información requerida del usuario.",
            "message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad."_get_datos_alumno");

// ============ POST ACTUALIZAR IMAGEN PERFIL =======
$router->map('POST', "$entidad/actualizar_imagen_perfil/", function () {
    global $database, $INSTANCIA, $global_repopath;

    $id_usuario_publico = $_REQUEST["ID_USUARIO_PUBLICO"];
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$global_repopath, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_usuario_publico)
    { 
        // 1. Validar ID de usuario
        $id_usuario_publico = intval($id_usuario_publico);
        if ($id_usuario_publico <= 0) {
            $codigo_error = "IMG-0000001";
            $mensaje_error = "ID de usuario inválido";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // 2. Validar archivo subido
        if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            $codigo_error = "IMG-0000002";
            $mensaje_error = "No se ha subido ninguna imagen válida";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // 3. Validar que sea imagen
        $file_info = getimagesize($_FILES['imagen']['tmp_name']);
		if (!$file_info || !in_array($file_info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG])) {
            $codigo_error = "IMG-0000003";
            $mensaje_error = "Solo se permiten imágenes JPG, PNG o GIF";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // 4. Validar tamaño (10MB)
        if ($_FILES['imagen']['size'] > 10485760) {
            $codigo_error = "IMG-0000004";
            $mensaje_error = "El tamaño máximo permitido es 10MB";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // 5. Configurar directorio
        $output_dir = $global_repopath . "/public/";
        if (!file_exists($output_dir)) {
            if (!mkdir($output_dir, 0755, true)) {
                $codigo_error = "IMG-0000005";
                $mensaje_error = "No se pudo crear el directorio para imágenes";
                $tipo_error = "SISTEMA";
                return false;
            }
        }

        // 6. Generar nombre único con hash
        $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $nombre_imagen = md5(uniqid(rand(), true)) . '.' . $extension;
        $ruta_completa = $output_dir . $nombre_imagen;

        // 7. Mover archivo subido
        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_completa)) {
            $codigo_error = "IMG-0000006";
            $mensaje_error = "Error al guardar la imagen en el servidor";
            $tipo_error = "SISTEMA";
            return false;
        }

        // 8. Actualizar en base de datos
        $database->update("TBL_ELEARNING_USUARIOS_PUBLICOS", [
            "IMAGEN" => $nombre_imagen
        ], [
            "ID_USUARIO_PUBLICO" => $id_usuario_publico
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "IMG-0000007";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return [
            "imagen_nombre" => $nombre_imagen,
            "imagen_url" => GLOBAL_REPOSERVER . "/public/" . $nombre_imagen
        ];
    }, true);

    if(!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Imagen actualizada!",
            "data" => $respuesta,
            "message" => "Imagen actualizada correctamente"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al actualizar la imagen",
            "message" => "No se pudo actualizar la imagen debido a un error interno <br><b> CÓDIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
        ];
    }

    echo json_encode($response);
}, $entidad."_post_actualizar_imagen_perfil");

// ========= VERIFICAR CONTRASEÑA ACTUAL ENCUENTOS ============
$router->map('POST', "$entidad/verificar_password/", function () {
    global $database, $INSTANCIA;

    // Variables para manejo de errores (nuevo)
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // Obtener datos del POST (existente)
    $data = json_decode(file_get_contents('php://input'), true);
    $currentPassword = $data['currentPassword'] ?? '';
	// $newPassword = $data['newPassword'] ?? '';
	// $confirmPassword = $data['confirmPassword'] ?? '';
    $id_usuario = intval($data['ID'] ?? 0);

    // Validaciones (existente con mejor manejo de errores)
    if ($id_usuario <= 0) {
        $codigo_error = "PWD-VER-0001";
        $mensaje_error = "El ID debe ser un número positivo";
        $tipo_error = "VALIDACIÓN";
        $debug_info = ["received_id" => $id_usuario];
        goto responder_error;
    }

    if (empty($currentPassword)) {
        $codigo_error = "PWD-VER-0002";
        $mensaje_error = "Debe proporcionar la contraseña actual";
        $tipo_error = "VALIDACIÓN";
        goto responder_error;
    }

    // Obtener la contraseña almacenada (existente)
    $usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", 
        ["password"], 
        ["ID" => $id_usuario]
    );

    if (!$usuario) {
        $codigo_error = "PWD-VER-0003";
        $mensaje_error = "No se encontró el usuario con ID: $id_usuario";
        $tipo_error = "BASE DE DATOS";
        $debug_info = [
            "query_conditions" => ["ID" => $id_usuario],
            "db_error" => $database->error()
        ];
        goto responder_error;
    }

    // Verificar la contraseña (existente)
    if (!password_verify($currentPassword, $usuario['password'])) {
        $codigo_error = "PWD-VER-0004";
        $mensaje_error = "La contraseña actual no es correcta";
        $tipo_error = "VALIDACIÓN";
        goto responder_error;
    }

	// // validar que no sea la misma contraseña (nuevo)
	// if (password_verify($currentPassword, $usuario['password'])) {
	// 	$codigo_error = "PWD-VER-0005";
	// 	$mensaje_error = "La nueva contraseña no puede ser igual a la actual";
	// 	$tipo_error = "VALIDACIÓN";
	// 	goto responder_error;
	// }

	// if ($newPassword !== $confirmPassword) {
	// 	$codigo_error = "PWD-VER-0006";
	// 	$mensaje_error = "Las contraseñas no coinciden";
	// 	$tipo_error = "VALIDACIÓN";
	// 	goto responder_error;
	// }

	// if (strlen($newPassword) < 8) {
	// 	$codigo_error = "PWD-VER-0007";
	// 	$mensaje_error = "La nueva contraseña debe tener al menos 8 caracteres";
	// 	$tipo_error = "VALIDACIÓN";
	// 	goto responder_error;
	// }

	// if (!preg_match('/[A-Z]/', $newPassword)) {
	// 	$codigo_error = "PWD-VER-0008";
	// 	$mensaje_error = "La nueva contraseña debe contener al menos una letra mayúscula";
	// 	$tipo_error = "VALIDACIÓN";
	// 	goto responder_error;
	// }

	// if (!preg_match('/[a-z]/', $newPassword)) {
	// 	$codigo_error = "PWD-VER-0009";
	// 	$mensaje_error = "La nueva contraseña debe contener al menos una letra minúscula";
	// 	$tipo_error = "VALIDACIÓN";
	// 	goto responder_error;
	// }

	// if (!preg_match('/[0-9]/', $newPassword)) {
	// 	$codigo_error = "PWD-VER-0010";
	// 	$mensaje_error = "La nueva contraseña debe contener al menos un número";
	// 	$tipo_error = "VALIDACIÓN";
	// 	goto responder_error;
	// }

	// // hashear la nueva contraseña (nuevo)
	// $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

	// // Actualizar la contraseña en la base de datos (existente)
	// $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
	// 	[
	// 		"PASSWORD" => $hashedPassword
	// 	],
	// 	[
	// 		"ID" => $id_usuario,
	// 		"ID_INSTANCIA" => $INSTANCIA,
	// 		"ACTIVO" => 1,
	// 	]
	// );

    // Respuesta exitosa (existente con estructura mejorada)
    $response = [
        "response" => "success",
        "title" => "¡Contraseña válida!",
        "message" => "La contraseña actual es correcta",
        "timestamp" => date('Y-m-d H:i:s') // Nuevo
    ];
    echo json_encode($response);
    exit;

responder_error:
    // Estructura de error estandarizada (nuevo)
    $response = [
        "response" => "error",
        "title" => "Error en verificación",
        "message" => $mensaje_error,
        "error_details" => [
            "code" => $codigo_error,
            "type" => $tipo_error,
            "timestamp" => date('Y-m-d H:i:s')
        ],
        "debug" => $debug_info ?? null
    ];
    echo json_encode($response);
    exit;

}, $entidad."_verificar_password");

// ========= ACTUALIZAR CONTRASEÑA ENCUENTOS ============
$router->map('POST', "$entidad/actualizar_password/", function () {
    global $database, $INSTANCIA;

    $data = json_decode(file_get_contents('php://input'), true);
    $newPassword = $data['newPassword'] ?? '';
	$confirmPassword = $data['confirmPassword'] ?? '';
    $id_usuario = intval($data['ID'] ?? 0);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$newPassword, &$confirmPassword, &$id_usuario)
    { 
		if (empty($newPassword)) {
			$codigo_error = "PWD-0000001";
			$mensaje_error = "La nueva contraseña no puede estar vacía";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		// validar que ambas contraseñas sean iguales
		if ($newPassword !== $confirmPassword) {
			$codigo_error = "PWD-0000002";
			$mensaje_error = "Las contraseñas no coinciden";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

        // Validaciones
        if ($id_usuario <= 0) {
            $codigo_error = "PWD-0000001";
            $mensaje_error = "El ID debe ser un número positivo";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // Validación avanzada de contraseña
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $newPassword)) {
            $codigo_error = "PWD-0000002";
            $mensaje_error = "La contraseña debe tener:<br>- Mínimo 8 caracteres<br>- Al menos 1 mayúscula<br>- Al menos 1 minúscula<br>- Al menos 1 número";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

		// validar que no sea la misma contraseña (nuevo)
		$usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS",
			["PASSWORD"],

			[
				"ID" => $id_usuario,
				"ID_INSTANCIA" => $INSTANCIA,
			]
		);

		if (!$usuario) {
			$codigo_error = "PWD-0000003";
			$mensaje_error = "No se encontró el usuario con ID: $id_usuario";
			$tipo_error = "BASE DE DATOS";
			return false;
		}

		if (password_verify($newPassword, $usuario['PASSWORD'])) {
			$codigo_error = "PWD-0000004";
			$mensaje_error = "La nueva contraseña no puede ser igual a la actual";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

        // Hash de la nueva contraseña
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        // Actualizar en la base de datos
        $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", 
							[
								"PASSWORD" => $hashedPassword
							],
							[
								"ID" => $id_usuario,
								"ID_INSTANCIA" => $INSTANCIA,
							]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "PWD-0000003";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Contraseña actualizada!",
            "message" => "La contraseña se ha actualizado correctamente"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al actualizar contraseña",
            "message" => "No se pudo actualizar la contraseña debido a un error interno <br><b> CÓDIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>",
            "error_code" => $codigo_error
        ];
    }

    echo json_encode($response);
}, $entidad."_actualizar_password");

// ============= GET OBTENER INFO USUARIO ==========================
$router->map('GET', "$entidad/info_usuario/", function (){
	global $database, $INSTANCIA, $USUARIO;
	
	$id_alumno = $_REQUEST["ID_ALUMNO"];

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$info_usuario = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_alumno, &$info_usuario)
	{ 
		// ----- Obtenemos información detallada del usuario ---------

			$elearning_usuario = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
										"*",
										[
											"ID_USUARIO_PUBLICO" => $id_alumno,
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos información detallada del usuario ---------

			$webinar_usuario = $database->get("TBL_WEBINARS_USUARIOS",
							"*",
							[
								"ID_USUARIO_PUBLICO" => $id_alumno,
								"ID_INSTANCIA" => $INSTANCIA,
								"ACTUALIZADO" => 0
							]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
			$codigo_error = "ELN-0000052";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
			}

		// -------------------------------------------------------

		$info_usuario["ELEARNING"] = $elearning_usuario;
		$info_usuario["WEBINAR"] = $webinar_usuario;


		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $info_usuario,
						"message" => "Se ha obtenido la información correspondiente al usuario.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida del usuario.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_info_usuario");

// ============= GET FIRST CLASS CURSO ==========================
$router->map('GET', "$entidad/first_class_curso/", function (){
	global $database, $INSTANCIA, $USUARIO;		

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$info_clase = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$info_clase)
	{ 
		// ----- Obtenemos el primer módulo del curso ---------

			$first_modulo = $database->get("TBL_CUSTOM_CURSOS_MODULOS",
										"*",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0,
											"ORDER" => ["ORDEN" => "ASC"] 											
										]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// -------------------------------------------------------

		// ----- Obtenemos la primera clase del módulo ---------

			$info_clase = $database->get("TBL_CUSTOM_CURSOS_CLASES",
							"*",
							[								
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_MODULO" => $first_modulo["ID"],
								"ARCHIVADO" => 0,
								"ORDER" => ["ORDEN" => "ASC"] 		
							]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
			$codigo_error = "ELN-0000052";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
			}

		// -------------------------------------------------------


		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $info_clase,
						"message" => "Se ha obtenido la información correspondiente a la primera clase del curso.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_get_first_class_curso");

// ============= CHECK STATUS EVIDENCIA  =========================
$router->map('PUT', "$entidad/check_status_evidencia/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$querie = "";
	$entregas = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$USUARIO,  &$codigo_error, &$mensaje_error, &$tipo_error, &$querie, &$entregas)
	{ 
		// ------ Obtenemos las entregas a verificar --------

			$entregas = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS",
												"*",
												[																								
													"ID_INSTANCIA" =>$INSTANCIA,
													"ARCHIVADO" => 0
												]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000051";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

		// ------ Verificamos cada entrega  -----------

			foreach($entregas as $key => $entrega){
 
				if($database->has("TBL_CUSTOM_CLASES_USUARIO", ["ID_INSTANCIA" => $INSTANCIA, "ID_CLASE" => $entrega["ID_CLASE"], "ID_USUARIO" => $entrega["ID_USUARIO"], "VISTO" => 1]))
				{
					$database->update("TBL_CUSTOM_CURSOS_EVIDENCIAS",
										[
											"STATUS" => "APROBADA"
										],
										[
											"ID" => $entrega["ID"]
										]
					);

					$error_info = $database->error();
					if ($error_info[2])
					{
						$codigo_error = "ELN-0000051";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					$querie .= $database->last() . "; ";
				}				

			}

		// -------------------------------------------------------		
	

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",						
						"message" => "Status actualizados.",
						"data" => [
							"QUERIE" => $querie,
							"TOTAL" => count($entregas)							
						]
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al actualizar los status de las evidencias",
						"message" => "No se pudo actualizar los status de las evidencias debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
	
	print_r(json_encode($response));
}, $entidad."_check_status_evidencia");

// ============= GET ALL RECOMPENSAS TIENDA ==========================
$router->map('GET', "$entidad/recompensas_tienda/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$recompensas = [];

	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$recompensas)
	{
		$recompensas = $database->select("TBL_ELEARNING_RECOMPENSAS",
			["ID", "NOMBRE", "DESCRIPCION", "IMAGEN", "DOCUMENTO"],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0,
				"ACTIVO" => 1
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000052";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		foreach($recompensas as &$recompensa)
		{
			$opciones = $database->select("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
				["ID", "COSTO", "CATEGORIA"],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_RECOMPENSA" => $recompensa['ID'],
					"ARCHIVADO" => 0,
					"ACTIVO" => 1
				]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = "ELN-0000052";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$num_opciones = count($opciones);
			$costos = [];
			$categorias = [];

			foreach($opciones as $opcion)
			{
				if(isset($opcion['COSTO']))
				{
					$costos[] = $opcion['COSTO'];
				}
				if(isset($opcion['CATEGORIA']) && $opcion['CATEGORIA'] && trim($opcion['CATEGORIA']) !== '')
				{
					$categorias[] = $opcion['CATEGORIA'];
				}
			}

			$tiene_disponibles = 0;
			if($num_opciones > 0)
			{
				$ids_opciones = array_column($opciones, 'ID');
				$cupones_disponibles = $database->count("TBL_ELEARNING_RECOMPENSAS_CUPONES",
					[
						"ID_OPCION" => $ids_opciones,
						"ESTADO" => "DISPONIBLE",
						"ARCHIVADO" => 0
					]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = "ELN-0000052";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				$tiene_disponibles = $cupones_disponibles > 0 ? 1 : 0;
			}

			$recompensa['DISPONIBLE'] = $tiene_disponibles;
			$recompensa['NUM_OPCIONES'] = $num_opciones;
			$recompensa['CATEGORIAS'] = array_values(array_unique($categorias));

			if(count($costos) > 0)
			{
				$min_costo = min($costos);
				$max_costo = max($costos);
				if($min_costo == $max_costo)
				{
					$recompensa['RANGO_PRECIO'] = $min_costo;
				}
				else
				{
					$recompensa['RANGO_PRECIO'] = $min_costo . '-' . $max_costo;
				}
			}
			else
			{
				$recompensa['RANGO_PRECIO'] = 0;
			}
		}
		unset($recompensa);

		usort($recompensas, function($a, $b) {
			$disponible_a = $a["DISPONIBLE"] ?? 0;
			$disponible_b = $b["DISPONIBLE"] ?? 0;
			if ($disponible_a == $disponible_b) {
				return strcmp($a["NOMBRE"], $b["NOMBRE"]);
			}
			return $disponible_b - $disponible_a;
		});

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Información obtenida!",
						"data" => $recompensas,
						"message" => "Se ha obtenido la información de todas las recompensas.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener la información requerida de recompensas.",
						"message" => "No se pudo obtener la información debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}

	print_r(json_encode($response));
}, $entidad."_get_recompensas_tienda");

// ============= POST REGISTRAR VISTA RECOMPENSA ==========================
$router->map('POST', "$entidad/registrar_vista_recompensa/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_vista = file_get_contents("php://input");
    $vista_data = json_decode($json_vista, true);

    $id_recompensa = $vista_data["ID_RECOMPENSA"] ?? null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_recompensa)
    {
        if(!$id_recompensa)
        {
            $codigo_error = "ELN-0000071";
            $mensaje_error = "Se requiere ID_RECOMPENSA";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $recompensa_existe = $database->has("TBL_ELEARNING_RECOMPENSAS",
            [
                "ID" => $id_recompensa,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ACTIVO" => 1
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "ELN-0000069 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$recompensa_existe)
        {
            $codigo_error = "ELN-0000070";
            $mensaje_error = "Recompensa no encontrada o no disponible";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        $database->update("TBL_ELEARNING_RECOMPENSAS",
            [
                "VISTAS_TOTAL" => Medoo\Medoo::raw("VISTAS_TOTAL + 1")
            ],
            [
                "ID" => $id_recompensa,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "ELN-0000073 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Vista registrada!",
            "message" => "Se registró la vista correctamente"
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/registrar_vista_recompensa/",
                    "UBICACION_ARCHIVO" => "elearning.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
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
                "title" =>  "No se pudo registrar la vista",
                "message" => "No se pudo registrar la vista <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo registrar la vista",
                "message" => "No se pudo registrar la vista. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

	print_r(json_encode($response));
}, $entidad."_post_registrar_vista_recompensa");

// ============= GET RECOMPENSA DETALLE CON OPCIONES ==========================
$router->map('GET', "$entidad/recompensa_detalle/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$recompensa_detalle = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$recompensa_detalle)
	{
		if(!isset($_GET['ID_RECOMPENSA']))
		{
			$codigo_error = "ERR-000000000 | Falta parámetro ID_RECOMPENSA";
			$mensaje_error = "El endpoint requiere el parámetro ID_RECOMPENSA";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$recompensa = $database->get("TBL_ELEARNING_RECOMPENSAS", "*",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0,
				"ACTIVO" => 1,
				"ID" => $_GET['ID_RECOMPENSA']
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!$recompensa)
		{
			$codigo_error = "ERR-000000000 | Recompensa no encontrada";
			$mensaje_error = "No existe una recompensa con este ID o no está vinculada con la instancia";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$opciones = $database->select("TBL_ELEARNING_RECOMPENSAS_OPCIONES", "*",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_RECOMPENSA" => $recompensa['ID'],
				"ARCHIVADO" => 0,
				"ACTIVO" => 1
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		foreach($opciones as &$opcion)
		{
			$cupones_disponibles = $database->count("TBL_ELEARNING_RECOMPENSAS_CUPONES",
				[
					"ID_OPCION" => $opcion['ID'],
					"ESTADO" => "DISPONIBLE",
					"ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$fecha_expiracion = $database->get("TBL_ELEARNING_RECOMPENSAS_CUPONES",
				[
					"FECHA_EXPIRACION"
				],
				[
					"ID_OPCION" => $opcion['ID'],
					"ESTADO" => "DISPONIBLE",
					"ARCHIVADO" => 0,
					"FECHA_EXPIRACION[!]" => null,
					"ORDER" => [
						"FECHA_EXPIRACION" => "ASC"
					],
					"LIMIT" => 1
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$opcion['EXISTENCIAS_DISPONIBLES'] = $cupones_disponibles;
			$opcion['FECHA_EXPIRACION'] = $fecha_expiracion ? $fecha_expiracion['FECHA_EXPIRACION'] : null;
		}
		unset($opcion);

		$recompensa_detalle = $recompensa;
		$recompensa_detalle['OPCIONES'] = $opciones;

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Datos obtenidos correctamente!",
			"message" => "Se han obtenido los datos correctamente",
			"data" => $recompensa_detalle
		];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/recompensa_detalle/",
					"UBICACION_ARCHIVO" => "elearning.php",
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
				"title" =>  "No se pudo obtener la información",
				"message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo obtener la información",
				"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
	}

	print_r(json_encode($response));
}, $entidad."_get_recompensa_detalle");

// ============= GET PUNTOS USUARIO ==========================
$router->map('GET', "$entidad/puntos_usuario/", function (){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $id_usuario_publico = $_REQUEST["ID_USUARIO_PUBLICO"];
        $puntos_usuario = 0;
        $puntos_historico_usuario = 0;
        $insignias_usuario = [];
        $total_insignias_usuario = 0;

        $respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$puntos_usuario, &$id_usuario_publico, &$insignias_usuario, &$puntos_historico_usuario, &$total_insignias_usuario)
        {

                // ---- Obtenemos el ID de elearning usuario usando GLOBAL_ID --------

                        $puntos_usuario = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS", "*",
                                                                                [
                                                                                        "ID_USUARIO_PUBLICO" => $id_usuario_publico,
                                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                                        "ARCHIVADO" => 0
                                                                                ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                                $codigo_error = "ELN-0000054";
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                        }

                        $puntos_historico_usuario = $database->sum("TBL_ELEARNING_USUARIOS_PUNTOS",
                                [
                                	"PUNTOS"
								],
                                [
                                        "ID_ELEARNING_USUARIO" => $puntos_usuario["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                                $codigo_error = "ELN-0000054";
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                        }

                        $insignias_usuario = $database->select("TBL_ELEARNING_USUARIOS_INSIGNIAS",
                                                                                        [
                                                                                                '[>]TBL_ELEARNING_INSIGNIAS' => ['ID_INSIGNIA' => 'ID']
                                                                                        ],
                                                                                        [
                                                                                                'TBL_ELEARNING_INSIGNIAS.ID',
                                                                                                'TBL_ELEARNING_INSIGNIAS.ID_MODULO',
                                                                                                'TBL_ELEARNING_INSIGNIAS.TIPO_CURSO',
                                                                                                'TBL_ELEARNING_INSIGNIAS.NOMBRE',
                                                                                                'TBL_ELEARNING_INSIGNIAS.DESCRIPCION',
                                                                                                'TBL_ELEARNING_INSIGNIAS.IMAGEN',
                                                                                                'TBL_ELEARNING_USUARIOS_INSIGNIAS.FECHA_CREACION'
                                                                                        ],
                                                                                        [
                                                                                                "TBL_ELEARNING_USUARIOS_INSIGNIAS.ID_ELEARNING_USUARIO" => $puntos_usuario["ID"],
                                                                                                "TBL_ELEARNING_USUARIOS_INSIGNIAS.ARCHIVADO" => 0,
                                                                                                "TBL_ELEARNING_INSIGNIAS.ID_INSTANCIA" => $INSTANCIA,
                                                                                                "TBL_ELEARNING_INSIGNIAS.ARCHIVADO" => 0,
                                                                                                "ORDER" => ["TBL_ELEARNING_USUARIOS_INSIGNIAS.FECHA_CREACION" => "DESC"]
                                                                                        ]
                                );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                                $codigo_error = "ELN-0000054";
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                        }

                        $total_insignias_usuario = $database->count("TBL_ELEARNING_USUARIOS_INSIGNIAS",
                                [
                                        "ID_ELEARNING_USUARIO" => $puntos_usuario["ID"],
                                ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                                $codigo_error = "ELN-0000054";
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                        }
                return true;
        }, true);

        if(!$mensaje_error)
        {
                $response = [
                                                "response" => "success",
                                                "title" => "¡Puntos obtenidos!",
                                                "puntos" => $puntos_usuario["PUNTOS"],
                                                "puntos_historico" => $puntos_historico_usuario,
                                                "insignias" => $insignias_usuario,
                                                "total_insignias" => $total_insignias_usuario,
                                                "message" => "Se han obtenido los puntos del usuario correctamente.",
                                        ];
        }
        else
        {
                $response = [
                                                "response" => "error",
                                                "title" => "Error al obtener los puntos del usuario.",
                                                "message" => "No se pudieron obtener los puntos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                                        ];
        }

        print_r(json_encode($response));
}, $entidad."_get_puntos_usuario");

// ============= GET HISTORIAL PUNTOS USUARIO ==========================
$router->map('GET', "$entidad/historial_puntos/", function (){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $id_usuario_publico = $_REQUEST["ID_USUARIO_PUBLICO"];
        $historial_puntos = [];

        $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$historial_puntos, &$id_usuario_publico)
        {
                if(!$id_usuario_publico)
                {
                        $codigo_error = "ERR-000000000 | Falta parámetro ID_USUARIO_PUBLICO";
                        $mensaje_error = "El endpoint requiere el parámetro ID_USUARIO_PUBLICO";
                        $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                        return false;
                }

                $usuario_elearning = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS", "*",
                                                                                [
                                                                                        "ID_USUARIO_PUBLICO" => $id_usuario_publico,
                                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                                        "ARCHIVADO" => 0
                                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                        $codigo_error = "BD-000000000 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                }

                if(!$usuario_elearning)
                {
                        $codigo_error = "ERR-000000000 | Usuario no encontrado";
                        $mensaje_error = "No se encontró el usuario de elearning";
                        $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                        return false;
                }

                $puntos_ganados = $database->select("TBL_ELEARNING_USUARIOS_PUNTOS",
                                                                                [
                                                                                        '[>]TBL_CUSTOM_CURSOS_CLASES' => ['ID_CLASE' => 'ID'],
                                                                                        '[>]TBL_CUSTOM_CURSOS_MODULOS' => ['ID_MODULO' => 'ID']
                                                                                ],
                                                                                [
                                                                                        'TBL_ELEARNING_USUARIOS_PUNTOS.ID',
                                                                                        'TBL_ELEARNING_USUARIOS_PUNTOS.PUNTOS',
                                                                                        'TBL_ELEARNING_USUARIOS_PUNTOS.DESCRIPCION',
                                                                                        'TBL_ELEARNING_USUARIOS_PUNTOS.FECHA_CREACION',
                                                                                        'TBL_CUSTOM_CURSOS_CLASES.NOMBRE(NOMBRE_CLASE)',
                                                                                        'TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(NOMBRE_MODULO)'
                                                                                ],
                                                                                [
                                                                                        "TBL_ELEARNING_USUARIOS_PUNTOS.ID_ELEARNING_USUARIO" => $usuario_elearning["ID"],
                                                                                        "TBL_ELEARNING_USUARIOS_PUNTOS.ID_INSTANCIA" => $INSTANCIA,
                                                                                        "TBL_ELEARNING_USUARIOS_PUNTOS.ARCHIVADO" => 0
                                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                        $codigo_error = "BD-000000000 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                }

                $puntos_gastados = $database->select("TBL_ELEARNING_RECOMPENSAS_USUARIOS",
                                                                                [
                                                                                        '[>]TBL_ELEARNING_RECOMPENSAS_CUPONES' => ['ID_CUPON' => 'ID'],
                                                                                        '[>]TBL_ELEARNING_RECOMPENSAS_OPCIONES' => ['TBL_ELEARNING_RECOMPENSAS_CUPONES.ID_OPCION' => 'ID'],
                                                                                        '[>]TBL_ELEARNING_RECOMPENSAS' => ['TBL_ELEARNING_RECOMPENSAS_OPCIONES.ID_RECOMPENSA' => 'ID']
                                                                                ],
                                                                                [
                                                                                        'TBL_ELEARNING_RECOMPENSAS_USUARIOS.ID',
                                                                                        'TBL_ELEARNING_RECOMPENSAS_USUARIOS.PUNTOS_GASTADOS',
                                                                                        'TBL_ELEARNING_RECOMPENSAS_USUARIOS.FECHA_CREACION',
                                                                                        'TBL_ELEARNING_RECOMPENSAS.NOMBRE(NOMBRE_RECOMPENSA)',
                                                                                        'TBL_ELEARNING_RECOMPENSAS_OPCIONES.COSTO',
                                                                                        'TBL_ELEARNING_RECOMPENSAS_OPCIONES.ID_RECOMPENSA(ID_RECOMPENSA_CUPON)'
                                                                                ],
                                                                                [
                                                                                        "TBL_ELEARNING_RECOMPENSAS_USUARIOS.ID_ELEARNING_USUARIO" => $usuario_elearning["ID"],
                                                                                        "TBL_ELEARNING_RECOMPENSAS_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
                                                                                        "TBL_ELEARNING_RECOMPENSAS_USUARIOS.ARCHIVADO" => 0
                                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                        $codigo_error = "BD-000000000 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                }

                $historial_puntos = [];

                foreach($puntos_ganados as $punto)
                {
                        $historial_puntos[] = [
                                "ID" => $punto["ID"],
                                "PUNTOS" => $punto["PUNTOS"],
                                "DESCRIPCION" => $punto["DESCRIPCION"],
                                "FECHA_CREACION" => $punto["FECHA_CREACION"],
                                "NOMBRE_CLASE" => $punto["NOMBRE_CLASE"],
                                "NOMBRE_MODULO" => $punto["NOMBRE_MODULO"],
                                "TIPO" => "ganado",
                                "NOMBRE_RECOMPENSA" => null
                        ];
                }

                foreach($puntos_gastados as $gasto)
                {
                        $puntos_gastados_valor = $gasto["PUNTOS_GASTADOS"] ? $gasto["PUNTOS_GASTADOS"] : $gasto["COSTO"];
                        $historial_puntos[] = [
                                "ID" => "gasto_".$gasto["ID"],
                                "PUNTOS" => -$puntos_gastados_valor,
                                "DESCRIPCION" => "Canje de recompensa: ".$gasto["NOMBRE_RECOMPENSA"],
                                "FECHA_CREACION" => $gasto["FECHA_CREACION"],
                                "NOMBRE_CLASE" => null,
                                "NOMBRE_MODULO" => null,
                                "TIPO" => "gastado",
                                "NOMBRE_RECOMPENSA" => $gasto["NOMBRE_RECOMPENSA"]
                        ];
                }

                usort($historial_puntos, function($a, $b)
                {
                        return strtotime($b["FECHA_CREACION"]) - strtotime($a["FECHA_CREACION"]);
                });

                return true;
        }, true);

        if(!$mensaje_error)
        {
                $response = [
                                                "response" => "success",
                                                "title" => "¡Historial obtenido!",
                                                "data" => $historial_puntos,
                                                "message" => "Se ha obtenido el historial de puntos correctamente.",
                                        ];
        }
        else
        {
                $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
                {
                        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                                                [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "TIPO" => $tipo_error,
                                                                        "CODIGO" => $codigo_error,
                                                                        "DESCRIPCION" => $mensaje_error,
                                                                        "RUTA_SERVICIO" => "GET::/historial_puntos/",
                                                                        "UBICACION_ARCHIVO" => "elearning.php",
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
                                                "title" =>  "No se pudo obtener el historial",
                                                "message" => "No se pudo obtener el historial <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                                        ];
                }
                else
                {
                        $response = [
                                                "response" => "error",
                                                "title" => "No se pudo obtener el historial",
                                                "message" => "No se pudo obtener el historial. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                                        ];
                }
        }

        print_r(json_encode($response));
}, $entidad."_get_historial_puntos");

// ============= POST CANJEAR RECOMPENSA ==========================
$router->map('POST', "$entidad/canjear_recompensa/", function (){
	global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$recompensa_data = file_get_contents('php://input');
	$recompensa_data = json_decode($recompensa_data, true);

	$id_usuario_publico = $recompensa_data["ID_USUARIO_PUBLICO"];
	$id_opcion = $recompensa_data["ID_OPCION"] ?? null;
	$id_recompensa = $recompensa_data["ID_RECOMPENSA"] ?? null;
	$cupon = null;
	$nuevos_puntos = 0;
	$email_usuario = null;
	$recompensa_nombre = null;
	$nombre_usuario = null;
	$id_recompensa_usuario = null;
	$opcion_nombre = null;
	$opcion_costo = null;

	$respuesta = $database->action(function($database) use (&$INSTANCIA,  &$codigo_error, &$mensaje_error, &$tipo_error, &$id_usuario_publico, &$id_opcion, &$id_recompensa, &$cupon, &$nuevos_puntos, &$email_usuario, &$recompensa_nombre, &$nombre_usuario, &$mailjet, &$mailjet_resources, &$id_recompensa_usuario, &$opcion_nombre, &$opcion_costo)
	{
		// ---- Obtenemos el ID de elearning usuario y su email --------
		$usuario_elearning = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
			["ID", "EMAIL", "NOMBRE"],
			[
				"ID_USUARIO_PUBLICO" => $id_usuario_publico,
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000054";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!$usuario_elearning)
		{
			$codigo_error = "ELN-0000056";
			$mensaje_error = "Usuario no encontrado";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		$id_elearning_usuario = $usuario_elearning["ID"];
		$email_usuario = $usuario_elearning["EMAIL"];
		$nombre_usuario = $usuario_elearning["NOMBRE"];

		if(!$id_opcion)
		{
			$codigo_error = "ELN-0000058";
			$mensaje_error = "Se requiere ID_OPCION para canjear la recompensa";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		$opcion = $database->get("TBL_ELEARNING_RECOMPENSAS_OPCIONES", "*",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $id_opcion,
				"ARCHIVADO" => 0,
				"ACTIVO" => 1
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000057";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!$opcion)
		{
			$codigo_error = "ELN-0000058";
			$mensaje_error = "Opción no encontrada o no disponible";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		$opcion_nombre = $opcion["NOMBRE"];
		$opcion_costo = $opcion["COSTO"];
		$id_recompensa = $opcion["ID_RECOMPENSA"];

		$recompensa = $database->get("TBL_ELEARNING_RECOMPENSAS", "*",
			[
				"ID" => $id_recompensa,
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0,
				"ACTIVO" => 1
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000057";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!$recompensa)
		{
			$codigo_error = "ELN-0000058";
			$mensaje_error = "Recompensa no encontrada o no disponible";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		$recompensa_nombre = $recompensa["NOMBRE"];

		$puntos_usuario = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
			"PUNTOS",
			[
				"ID_USUARIO_PUBLICO" => $id_usuario_publico,
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000059";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$puntos_usuario = $puntos_usuario ? $puntos_usuario : 0;

		if($puntos_usuario < $opcion_costo)
		{
			$codigo_error = "ELN-0000060";
			$mensaje_error = "No tienes suficientes puntos para canjear esta opción";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		$existencias = $database->count("TBL_ELEARNING_RECOMPENSAS_CUPONES",
			[
				"ID_OPCION" => $id_opcion,
				"ESTADO" => "DISPONIBLE",
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000061";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if($existencias <= 0)
		{
			$codigo_error = "ELN-0000062";
			$mensaje_error = "No hay existencias disponibles de esta opción";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		$cupones_disponibles = $database->select("TBL_ELEARNING_RECOMPENSAS_CUPONES",
			"*",
			[
				"ID_OPCION" => $id_opcion,
				"ESTADO" => "DISPONIBLE",
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000063";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(empty($cupones_disponibles))
		{
			$codigo_error = "ELN-0000064";
			$mensaje_error = "No se encontró un cupón disponible";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		$cupon = $cupones_disponibles[array_rand($cupones_disponibles)];

		$nuevos_puntos = $puntos_usuario - $opcion_costo;

		$database->update("TBL_ELEARNING_USUARIOS_PUBLICOS",
			[
				"PUNTOS" => $nuevos_puntos
			],
			[
				"ID_USUARIO_PUBLICO" => $id_usuario_publico,
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000065";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$database->update("TBL_ELEARNING_RECOMPENSAS_OPCIONES",
			[
				"EXISTENCIAS" => $opcion["EXISTENCIAS"] - 1,
				"ADQUIRIDOS" => $opcion["ADQUIRIDOS"] + 1
			],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID" => $id_opcion
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000066";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$total_adquiridos_opciones = $database->sum("TBL_ELEARNING_RECOMPENSAS_OPCIONES", "ADQUIRIDOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_RECOMPENSA" => $id_recompensa,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000066";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$database->update("TBL_ELEARNING_RECOMPENSAS",
			[
				"ADQUIRIDOS" => $total_adquiridos_opciones
			],
			[
				"ID" => $id_recompensa,
				"ID_INSTANCIA" => $INSTANCIA
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000066";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		// ---- PASO 2: Cambiamos el estado del cupón a CANJEADO --------
		$database->update("TBL_ELEARNING_RECOMPENSAS_CUPONES",
			[
				"ESTADO" => "CANJEADO",
				"FECHA_CANJE" => date('Y-m-d H:i:s')
			],
			[
				"ID" => $cupon["ID"]
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000067";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$database->insert("TBL_ELEARNING_RECOMPENSAS_USUARIOS",
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_ELEARNING_USUARIO" => $id_elearning_usuario,
				"ID_CUPON" => $cupon["ID"],
				"PUNTOS_GASTADOS" => $opcion_costo
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000068";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		// Obtener el ID de recompensa usuario recién insertado
		$id_recompensa_usuario = $database->id();

		// ---- Enviamos correo de confirmación --------
		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'noreplay@clevertechnology.com.mx',
						'Name' => 'Fundación en Cuentos te Encuentro'
					],
					'To' => [
						[
							'Email' => $email_usuario,
						]
					],
					'TemplateID' => 7350111,
					'TemplateLanguage' => true,
					'Subject' =>  '¡Recompensa canjeada exitosamente!',
					'Variables' => [
						"alumno" => $usuario_elearning["NOMBRE"],
						"recompensa" => $cupon["CODIGO"],
						"puntos" => $opcion_costo . " puntos"
					]
				]
			]
		];

		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

		$envio_response = $email_result->getData()['Messages'][0];
		if($envio_response['Status'] !== 'success') {
			$codigo_error = "SOP-000007";
			$mensaje_error = "No se logró enviar el correo al administrador";
			$tipo_error = "VALIDACION DATA OBTENIDA";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Recompensa canjeada!",
			"message" => "Has canjeado exitosamente tu recompensa. Tu cupón es: " . $cupon["CODIGO"],
			"cupon" => $cupon["CODIGO"],
			"puntos_restantes" => $nuevos_puntos,
			"nombre_usuario" => $nombre_usuario,
			"recompensa_nombre" => $recompensa_nombre,
			"opcion_nombre" => $opcion_nombre,
			"id_recompensa_usuario" => $id_recompensa_usuario,
			"fecha_expiracion" => isset($cupon["FECHA_EXPIRACION"]) ? $cupon["FECHA_EXPIRACION"] : null,
			"id_cupon" => $cupon["ID"]
		];
	}
	else
	{
		$response = [
			"response" => "error",
			"title" => "Error al canjear la recompensa",
			"message" => "No se pudo canjear la recompensa debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
		];
	}

	print_r(json_encode($response));
}, $entidad."_post_canjear_recompensa");

// ============= GET OBTENER IMAGEN CERTIFICADO ==========================
$router->map('GET', "$entidad/obtener_imagen_certificado/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$imagen_data = [];

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_imagen, &$imagen_data)
	{

		// ---- Obtenemos la imagen de la base de datos --------
		$imagen = $database->get("TBL_ELEARNING_REPORTE_IMAGENES",
			[
				"ARCHIVO",
				"CONTENT_TYPE",
				"NOMBRE",
				"PESO"
			],
			[
				"NOMBRE" => "certificado_regalo",
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "IMG-0000002";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if (!$imagen) {
			$codigo_error = "IMG-0000003";
			$mensaje_error = "Imagen no encontrada con el nombre: " . $imagen['NOMBRE'];
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		// -------------------------------------------------------

		// ---- Procesamos la imagen para formato base64 --------
		$archivo_base64 = $imagen['ARCHIVO'];
		$content_type = $imagen['CONTENT_TYPE'];
		$nombre = $imagen['NOMBRE'];
		$peso = $imagen['PESO'];

		// Verificar si la imagen ya tiene el prefijo data:image
		if (strpos($archivo_base64, 'data:image') !== 0) {
			// Si no tiene el prefijo, agregarlo basado en el content_type
			if (empty($content_type)) {
				$content_type = 'image/jpeg';
			}
			$archivo_base64 = 'data:' . $content_type . ';base64,' . $archivo_base64;
		}

		// -------------------------------------------------------

		$imagen_data = [
			'imagen' => $archivo_base64,
			'content_type' => $content_type,
			'nombre' => $nombre,
			'peso' => $peso
		];

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Imagen obtenida!",
			"imagen" => $imagen_data['imagen'],
			"content_type" => $imagen_data['content_type'],
			"nombre" => $imagen_data['nombre'],
			"peso" => $imagen_data['peso'],
			"message" => "Se ha obtenido la imagen del certificado correctamente.",
		];
	}
	else
	{
		$response = [
			"response" => "error",
			"title" => "Error al obtener la imagen del certificado.",
			"message" => "No se pudo obtener la imagen debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
		];
	}

	print_r(json_encode($response));
}, $entidad."_get_obtener_imagen_certificado");

// ============= GET OBTENER PLANTILLA CERTIFICADO ==========================
$router->map('GET', "$entidad/obtener_plantilla_certificado/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";
	$nombre_plantilla = $_REQUEST["nombre"] ?? null;

	$imagen_data = [];

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$nombre_plantilla, &$imagen_data)
	{

		$imagen_data = $database->get("TBL_ELEARNING_REPORTE_IMAGENES", "*",
			[
				"NOMBRE" => $nombre_plantilla,
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "IMG-0000002";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!$nombre_plantilla)
		{
			$codigo_error = "IMG-0000003";
			$mensaje_error = "Imagen no encontrada con el nombre: " . $nombre_plantilla;
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Imagen obtenida!",
			"message" => "Se ha obtenido la imagen de la plantilla del certificado correctamente.",
			"data" => $imagen_data
		];
	}
	else
	{
		$response = [
			"response" => "error",
			"title" => "Error al obtener la imagen del certificado.",
			"message" => "No se pudo obtener la imagen debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
		];
	}

	print_r(json_encode($response));
}, $entidad."_get_obtener_plantilla_certificado");

// ============= GET OBTENER TODAS LAS IMAGENES CERTIFICADO MODULO 8 ==========================
$router->map('GET', "$entidad/obtener_imagenes_certificado_modulo_8/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$imagenes_data = [];

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$imagenes_data)
	{
		$imagenes_data = $database->select("TBL_ELEARNING_REPORTE_IMAGENES", "*",
			[
				"NOMBRE[~]" => "certificado_modulo_8_%",
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "IMG-0000005";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Imágenes obtenidas!",
			"message" => "Se han obtenido las imágenes del certificado correctamente.",
			"data" => $imagenes_data
		];
	}
	else
	{
		$response = [
			"response" => "error",
			"title" => "Error al obtener las imágenes del certificado.",
			"message" => "No se pudieron obtener las imágenes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
		];
	}

	print_r(json_encode($response));
}, $entidad."_get_obtener_imagenes_certificado_modulo_8");

// ============= GET RANKING USUARIOS ==========================
$router->map('GET', "$entidad/ranking/", function ()
{
	global $database, $INSTANCIA, $USUARIO;

	$estado = $_REQUEST["ESTADO"] ?? null;
	$id_cupon = $_REQUEST["ID_RECOMPENSA"] ?? null;
	$id_usuario_actual = $_REQUEST["ID_USUARIO_PUBLICO"] ?? null;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$ranking = [];

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$ranking, $estado, $id_cupon, $id_usuario_actual)
	{
		$cupon_nombre = null;
		if($id_cupon)
		{
			$cupon_info = $database->get("TBL_WEBINARS_CUPONES",
				"CUPON",
				[
					"ID" => $id_cupon,
					"ID_INSTANCIA" => $INSTANCIA
				]
			);
			if(!$cupon_info)
			{
				return true;
			}
			$cupon_nombre = $cupon_info;
		}

		$where_usuarios = [
			"TBL_ELEARNING_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA,
			"TBL_ELEARNING_USUARIOS_PUBLICOS.ARCHIVADO" => 0
		];

		if($estado && $estado !== 'General')
		{
			$where_usuarios["TBL_ELEARNING_USUARIOS_PUBLICOS.ESTADO"] = $estado;
		}

	$puntos_por_usuario = $database->select("TBL_ELEARNING_USUARIOS_PUNTOS",
		[
			"ID_ELEARNING_USUARIO",
			"PUNTOS_TOTALES" => Medoo\Medoo::raw("SUM(PUNTOS)"),
			"FECHA_PUNTOS_RECIENTE" => Medoo\Medoo::raw("MAX(FECHA_CREACION)")
		],
		[
			"ID_INSTANCIA" => $INSTANCIA,
			"ARCHIVADO" => 0,
			"GROUP" => "ID_ELEARNING_USUARIO",
			"HAVING" => Medoo\Medoo::raw("SUM(PUNTOS) > 0")
		]
	);

		$error_info_puntos = $database->error();
		if($error_info_puntos[2])
		{
			$codigo_error = "BD-RNK0001 | " . $error_info_puntos[1];
			$mensaje_error = $error_info_puntos[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$puntos_map = [];
		foreach($puntos_por_usuario as $puntos_data)
		{
			$puntos_map[$puntos_data['ID_ELEARNING_USUARIO']] = [
				"PUNTOS" => (int)($puntos_data['PUNTOS_TOTALES'] ?? 0),
				"FECHA_PUNTOS_RECIENTE" => $puntos_data['FECHA_PUNTOS_RECIENTE'] ?? null
			];
		}

		if($cupon_nombre)
		{
			$ranking = $database->select("TBL_ELEARNING_USUARIOS_PUBLICOS",
				[
					'[><]TBL_WEBINARS_USUARIOS' => ['ID_USUARIO_PUBLICO' => 'ID_USUARIO_PUBLICO'],
					'[><]TBL_WEBINARS_PAGO' => ['TBL_WEBINARS_USUARIOS.ID' => 'ID_USUARIO']
				],
				[
					"TBL_ELEARNING_USUARIOS_PUBLICOS.ID",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.ID_USUARIO_PUBLICO",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.NOMBRE",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.INSTITUTO",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.ESTADO",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.IMAGEN",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.FECHA_CREACION",
					"TBL_WEBINARS_PAGO.FECHA_CREACION(FECHA_INSCRIPCION)",
					"TBL_WEBINARS_PAGO.ARCHIVADO",
					"TBL_WEBINARS_PAGO.CUPON"
				],
				array_merge($where_usuarios, [
					"TBL_WEBINARS_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
					"OR" => [
						"TBL_WEBINARS_PAGO.CUPON" => $cupon_nombre,
						"TBL_WEBINARS_PAGO.CUPON[~]" => '%"CUPON":"' . addslashes($cupon_nombre) . '"%'
					],
					"ORDER" => [
						"TBL_WEBINARS_PAGO.ARCHIVADO" => "ASC",
						"TBL_WEBINARS_PAGO.FECHA_CREACION" => "DESC"
					]
				])
			);
		}
		else
		{
			$ranking = $database->select("TBL_ELEARNING_USUARIOS_PUBLICOS",
				[
					'[>]TBL_WEBINARS_USUARIOS' => ['ID_USUARIO_PUBLICO' => 'ID_USUARIO_PUBLICO'],
					'[>]TBL_WEBINARS_PAGO' => ['TBL_WEBINARS_USUARIOS.ID' => 'ID_USUARIO']
				],
				[
					"TBL_ELEARNING_USUARIOS_PUBLICOS.ID",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.ID_USUARIO_PUBLICO",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.NOMBRE",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.INSTITUTO",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.ESTADO",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.IMAGEN",
					"TBL_ELEARNING_USUARIOS_PUBLICOS.FECHA_CREACION",
					"TBL_WEBINARS_PAGO.FECHA_CREACION(FECHA_INSCRIPCION)",
					"TBL_WEBINARS_PAGO.ARCHIVADO"
				],
				array_merge($where_usuarios, [
					"TBL_WEBINARS_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
					"TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
					"ORDER" => [
						"TBL_WEBINARS_PAGO.ARCHIVADO" => "ASC",
						"TBL_WEBINARS_PAGO.FECHA_CREACION" => "DESC"
					]
				])
			);
		}

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-RNK0001 | " . $error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$ranking_agrupado = [];
		foreach($ranking as $usuario)
		{
			$id_usuario = $usuario['ID_USUARIO_PUBLICO'];
			$id_elearning_usuario = $usuario['ID'];
			$archivado = (int)($usuario['ARCHIVADO'] ?? 1);
			$fecha_inscripcion = $usuario['FECHA_INSCRIPCION'] ?? null;

			if(!isset($ranking_agrupado[$id_usuario]))
			{
				$puntos_data = $puntos_map[$id_elearning_usuario] ?? ["PUNTOS" => 0, "FECHA_PUNTOS_RECIENTE" => null];
				$ranking_agrupado[$id_usuario] = [
					"ID" => $id_elearning_usuario,
					"ID_USUARIO_PUBLICO" => $id_usuario,
					"NOMBRE" => $usuario['NOMBRE'],
					"INSTITUTO" => $usuario['INSTITUTO'] ?? null,
					"ESTADO" => $usuario['ESTADO'] ?? null,
					"IMAGEN" => $usuario['IMAGEN'] ?? null,
					"PUNTOS" => $puntos_data["PUNTOS"],
					"FECHA_CREACION" => $usuario['FECHA_CREACION'] ?? null,
					"FECHA_INSCRIPCION" => null,
					"ARCHIVADO" => 1,
					"FECHA_PUNTOS_RECIENTE" => $puntos_data["FECHA_PUNTOS_RECIENTE"],
					"NUM_INSIGNIAS" => 0,
					"IS_CURRENT_USER" => ($id_usuario == $id_usuario_actual)
				];
			}

			if($archivado == 0)
			{
				$ranking_agrupado[$id_usuario]['ARCHIVADO'] = 0;
			}

			if($fecha_inscripcion)
			{
				if($ranking_agrupado[$id_usuario]['FECHA_INSCRIPCION'] === null || $fecha_inscripcion > $ranking_agrupado[$id_usuario]['FECHA_INSCRIPCION'])
				{
					$ranking_agrupado[$id_usuario]['FECHA_INSCRIPCION'] = $fecha_inscripcion;
				}
			}
		}

		if(!$cupon_nombre)
		{
			$usuarios_sin_inscripcion = $database->select("TBL_ELEARNING_USUARIOS_PUBLICOS",
				[
					"ID",
					"ID_USUARIO_PUBLICO",
					"NOMBRE",
					"INSTITUTO",
					"ESTADO",
					"IMAGEN",
					"FECHA_CREACION"
				],
				$where_usuarios
			);

			$error_info_usuarios = $database->error();
			if($error_info_usuarios[2])
			{
				$codigo_error = "BD-RNK0003 | " . $error_info_usuarios[1];
				$mensaje_error = $error_info_usuarios[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			foreach($usuarios_sin_inscripcion as $usuario)
			{
				$id_usuario = $usuario['ID_USUARIO_PUBLICO'];
				if(!isset($ranking_agrupado[$id_usuario]))
				{
					$id_elearning_usuario = $usuario['ID'];
					$puntos_data = $puntos_map[$id_elearning_usuario] ?? ["PUNTOS" => 0, "FECHA_PUNTOS_RECIENTE" => null];
					$ranking_agrupado[$id_usuario] = [
						"ID" => $id_elearning_usuario,
						"ID_USUARIO_PUBLICO" => $id_usuario,
						"NOMBRE" => $usuario['NOMBRE'],
						"INSTITUTO" => $usuario['INSTITUTO'] ?? null,
						"ESTADO" => $usuario['ESTADO'] ?? null,
						"IMAGEN" => $usuario['IMAGEN'] ?? null,
						"PUNTOS" => $puntos_data["PUNTOS"],
						"FECHA_CREACION" => $usuario['FECHA_CREACION'] ?? null,
						"FECHA_INSCRIPCION" => null,
						"ARCHIVADO" => 1,
						"FECHA_PUNTOS_RECIENTE" => $puntos_data["FECHA_PUNTOS_RECIENTE"],
						"NUM_INSIGNIAS" => 0,
						"IS_CURRENT_USER" => ($id_usuario == $id_usuario_actual)
					];
				}
			}
		}

		$ids_usuarios_elearning = [];
		foreach($ranking_agrupado as $usuario_data)
		{
			$ids_usuarios_elearning[] = $usuario_data['ID'];
		}

		if(!empty($ids_usuarios_elearning))
		{
			$insignias_count = $database->select("TBL_ELEARNING_USUARIOS_INSIGNIAS",
				[
					"ID_ELEARNING_USUARIO",
					"NUM_INSIGNIAS" => Medoo\Medoo::raw("COUNT(*)")
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ARCHIVADO" => 0,
					"ID_ELEARNING_USUARIO" => $ids_usuarios_elearning,
					"GROUP" => "ID_ELEARNING_USUARIO"
				]
			);

			$error_info_insignias = $database->error();
			if($error_info_insignias[2])
			{
				$codigo_error = "BD-RNK0002 | " . $error_info_insignias[1];
				$mensaje_error = $error_info_insignias[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$insignias_por_usuario = [];
			foreach($insignias_count as $insignia_data)
			{
				$id_elearning_usuario = $insignia_data['ID_ELEARNING_USUARIO'];
				$num_insignias = (int)($insignia_data['NUM_INSIGNIAS'] ?? 0);
				$insignias_por_usuario[$id_elearning_usuario] = $num_insignias;
			}

			foreach($ranking_agrupado as $id_usuario_pub => &$usuario_data)
			{
				$id_elearning_usuario = $usuario_data['ID'];
				$usuario_data['NUM_INSIGNIAS'] = $insignias_por_usuario[$id_elearning_usuario] ?? 0;
			}
			unset($usuario_data);
		}

		$ranking_agrupado_filtrado = [];
		foreach($ranking_agrupado as $id_usuario_pub => $usuario_data)
		{
			$puntos_usuario = (int)($usuario_data['PUNTOS'] ?? 0);
			if($puntos_usuario > 0)
			{
				$ranking_agrupado_filtrado[$id_usuario_pub] = $usuario_data;
			}
		}

		usort($ranking_agrupado_filtrado, function($a, $b) {
			$archivado_a = (int)($a['ARCHIVADO'] ?? 1);
			$archivado_b = (int)($b['ARCHIVADO'] ?? 1);
			$comparacion_archivado = $archivado_a - $archivado_b;
			if($comparacion_archivado !== 0)
			{
				return $comparacion_archivado;
			}

			$puntos_a = (int)($a['PUNTOS'] ?? 0);
			$puntos_b = (int)($b['PUNTOS'] ?? 0);
			$comparacion_puntos = $puntos_b - $puntos_a;
			if($comparacion_puntos !== 0)
			{
				return $comparacion_puntos;
			}

			$fecha_inscripcion_a = $a['FECHA_INSCRIPCION'] ?? null;
			$fecha_inscripcion_b = $b['FECHA_INSCRIPCION'] ?? null;

			if($fecha_inscripcion_a === null && $fecha_inscripcion_b === null)
			{
				$comparacion_fecha_inscripcion = 0;
			}
			else if($fecha_inscripcion_a === null)
			{
				$comparacion_fecha_inscripcion = 1;
			}
			else if($fecha_inscripcion_b === null)
			{
				$comparacion_fecha_inscripcion = -1;
			}
			else
			{
				$comparacion_fecha_inscripcion = strtotime($fecha_inscripcion_b) - strtotime($fecha_inscripcion_a);
			}

			if($comparacion_fecha_inscripcion !== 0)
			{
				return $comparacion_fecha_inscripcion;
			}

			$fecha_puntos_a = $a['FECHA_PUNTOS_RECIENTE'] ?? '1970-01-01 00:00:00';
			$fecha_puntos_b = $b['FECHA_PUNTOS_RECIENTE'] ?? '1970-01-01 00:00:00';

			return strtotime($fecha_puntos_b) - strtotime($fecha_puntos_a);
		});

	$ranking = [];
	foreach($ranking_agrupado_filtrado as $key => $usuario)
	{
		$usuario['POSICION'] = $key + 1;
		$ranking[] = $usuario;
	}

		return true;
	}, true);
	
	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Ranking obtenido!",
			"data" => $ranking,
			"message" => "Se ha obtenido el ranking correctamente."
		];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/ranking/",
					"UBICACION_ARCHIVO" => "elearning.php",
					"USUARIO_INCIDENCIA" => $USUARIO
				]
			);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$id_error = $database->id();
			return true;
		}, true);

		if($respuesta_log_errores)
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo obtener el ranking",
				"message" => "No se pudo obtener el ranking <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo obtener el ranking",
				"message" => "No se pudo obtener el ranking. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
	}
	
	print_r(json_encode($response));
}, $entidad."_get_ranking");

// ============= GET CUPONES CANJEADOS ==========================
$router->map('GET', "$entidad/cupones_canjeados/", function ()
{
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$cupones = [];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cupones)
	{
		$usuarios_con_puntos = $database->select("TBL_ELEARNING_USUARIOS_PUNTOS",
			[
				'[>]TBL_ELEARNING_USUARIOS_PUBLICOS' => ['ID_ELEARNING_USUARIO' => 'ID']
			],
			"TBL_ELEARNING_USUARIOS_PUBLICOS.ID_USUARIO_PUBLICO",
			[
				"TBL_ELEARNING_USUARIOS_PUNTOS.ARCHIVADO" => 0,
				"TBL_ELEARNING_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA,
				"TBL_ELEARNING_USUARIOS_PUBLICOS.ARCHIVADO" => 0
			]
		);

		if(empty($usuarios_con_puntos))
		{
			return true;
		}

		$ids_webinars = $database->select("TBL_WEBINARS_USUARIOS",
			"ID",
			[
				"ID_USUARIO_PUBLICO" => $usuarios_con_puntos,
				"ID_INSTANCIA" => $INSTANCIA
			]
		);

		if(empty($ids_webinars))
		{
			return true;
		}

		$cupones_usados = $database->select("TBL_WEBINARS_PAGO",
			"CUPON",
			[
				"ID_USUARIO" => $ids_webinars,
				"ID_INSTANCIA" => $INSTANCIA,
				"CUPON[!]" => null,
				"CUPON[!]" => "",
				"GROUP" => "CUPON"
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-CUP0001 | " . $error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(empty($cupones_usados))
		{
			return true;
		}

		$cupones_temp = [];
		$ids_ya_agregados = [];
		
		foreach($cupones_usados as $cupon_nombre)
		{
			if($cupon_nombre && trim($cupon_nombre) != "")
			{
				$cupon_limpio = $cupon_nombre;
				if(substr($cupon_nombre, 0, 1) === '{')
				{
					$json_decoded = json_decode($cupon_nombre, true);
					if(isset($json_decoded['CUPON']))
					{
						$cupon_limpio = $json_decoded['CUPON'];
					}
				}

				$cupon_info = $database->get("TBL_WEBINARS_CUPONES",
					["ID", "CUPON"],
					[
						"CUPON" => $cupon_limpio,
						"ID_INSTANCIA" => $INSTANCIA
					]
				);

				if($cupon_info && !in_array($cupon_info['ID'], $ids_ya_agregados))
				{
					$ids_ya_agregados[] = $cupon_info['ID'];
					
					$cupon_nombre_original = $cupon_info['CUPON'];
					$prefijo_letras = '';
					$numero_generacion = '';
					
					for($i = 0; $i < strlen($cupon_nombre_original); $i++)
					{
						$caracter = $cupon_nombre_original[$i];
						if(ctype_alpha($caracter))
						{
							$prefijo_letras .= $caracter;
						}
						else if(ctype_digit($caracter))
						{
							$numero_generacion .= $caracter;
						}
						else
						{
							break;
						}
					}
					
					if(empty($prefijo_letras))
					{
						$prefijo_letras = 'GEN';
					}
					
					if(empty($numero_generacion))
					{
						$numero_generacion = '0';
					}
					
					$numero = (int)$numero_generacion;
					$prefijo = strtoupper($prefijo_letras);
					
					$cupones_temp[] = [
						"ID" => $cupon_info['ID'],
						"CUPON" => "Generación " . $numero . ": " . $prefijo,
						"PREFIJO" => $prefijo,
						"NUMERO" => $numero
					];
				}
			}
		}

		usort($cupones_temp, function($a, $b) {
			$comparacion_prefijo = strcmp($a['PREFIJO'], $b['PREFIJO']);
			if($comparacion_prefijo !== 0)
			{
				return $comparacion_prefijo;
			}
			return $a['NUMERO'] - $b['NUMERO'];
		});

		$cupones = [];
		foreach($cupones_temp as $cupon_temp)
		{
			$cupones[] = [
				"ID" => $cupon_temp['ID'],
				"CUPON" => $cupon_temp['CUPON']
			];
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Cupones obtenidos!",
			"data" => $cupones,
			"message" => "Se han obtenido los cupones correctamente."
		];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/cupones_canjeados/",
					"UBICACION_ARCHIVO" => "elearning.php",
					"USUARIO_INCIDENCIA" => $USUARIO
				]
			);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$id_error = $database->id();
			return true;
		}, true);

		if($respuesta_log_errores)
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo obtener los cupones",
				"message" => "No se pudo obtener los cupones <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo obtener los cupones",
				"message" => "No se pudo obtener los cupones. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
	}
	
	print_r(json_encode($response));
}, $entidad."_get_cupones_canjeados");

// ============= GET RECOMPENSAS USUARIO ==========================
$router->map('GET', "$entidad/recompensas_usuario/", function ()
{
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$recompensas_usuario = [];
	
	$id_usuario_publico = $_REQUEST["ID_USUARIO_PUBLICO"];
	
	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$recompensas_usuario, $id_usuario_publico)
	{
		$usuario_elearning = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS",
			["ID", "NOMBRE"],
			[
				"ID_USUARIO_PUBLICO" => $id_usuario_publico,
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-RCP0001 | " . $error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!$usuario_elearning)
		{
			$codigo_error = "RCP-0000001";
			$mensaje_error = "Usuario no encontrado";
			$tipo_error = "VALIDACIÓN";
			return false;
		}

		$id_elearning_usuario = $usuario_elearning["ID"];

		$recompensas_usuario = $database->select("TBL_ELEARNING_RECOMPENSAS_USUARIOS",
			[
				'[>]TBL_ELEARNING_RECOMPENSAS_CUPONES' => ['ID_CUPON' => 'ID'],
				'[>]TBL_ELEARNING_RECOMPENSAS_OPCIONES' => ['TBL_ELEARNING_RECOMPENSAS_CUPONES.ID_OPCION' => 'ID'],
				'[>]TBL_ELEARNING_RECOMPENSAS' => ['TBL_ELEARNING_RECOMPENSAS_OPCIONES.ID_RECOMPENSA' => 'ID']
			],
			[
				'TBL_ELEARNING_RECOMPENSAS_USUARIOS.ID',
				'TBL_ELEARNING_RECOMPENSAS_USUARIOS.FECHA_CREACION',
				'TBL_ELEARNING_RECOMPENSAS_USUARIOS.PUNTOS_GASTADOS(COSTO)',
				'TBL_ELEARNING_RECOMPENSAS_CUPONES.CODIGO',
				'TBL_ELEARNING_RECOMPENSAS_CUPONES.FECHA_EXPIRACION',
				'TBL_ELEARNING_RECOMPENSAS_CUPONES.FECHA_CANJE',
				'TBL_ELEARNING_RECOMPENSAS_CUPONES.ID(ID_CUPON)',
				'TBL_ELEARNING_RECOMPENSAS.NOMBRE',
				'TBL_ELEARNING_RECOMPENSAS.DESCRIPCION',
				'TBL_ELEARNING_RECOMPENSAS.IMAGEN',
				'TBL_ELEARNING_RECOMPENSAS_OPCIONES.NOMBRE(NOMBRE_OPCION)'
			],
			[
				"TBL_ELEARNING_RECOMPENSAS_USUARIOS.ID_ELEARNING_USUARIO" => $id_elearning_usuario,
				"TBL_ELEARNING_RECOMPENSAS_USUARIOS.ID_INSTANCIA" => $INSTANCIA,
				"TBL_ELEARNING_RECOMPENSAS_USUARIOS.ARCHIVADO" => 0,
				"TBL_ELEARNING_RECOMPENSAS_CUPONES.ARCHIVADO" => 0,
				"TBL_ELEARNING_RECOMPENSAS_OPCIONES.ARCHIVADO" => 0,
				"TBL_ELEARNING_RECOMPENSAS.ARCHIVADO" => 0,
				"ORDER" => ["TBL_ELEARNING_RECOMPENSAS_USUARIOS.FECHA_CREACION" => "DESC"]
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-RCP0002 | " . $error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		foreach($recompensas_usuario as $key => $recompensa)
		{
			$recompensas_usuario[$key]['NOMBRE_USUARIO'] = $usuario_elearning["NOMBRE"];
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Recompensas obtenidas!",
			"data" => $recompensas_usuario,
			"message" => "Se han obtenido las recompensas correctamente."
		];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/recompensas_usuario/",
					"UBICACION_ARCHIVO" => "elearning.php",
					"USUARIO_INCIDENCIA" => $USUARIO
				]
			);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$id_error = $database->id();
			return true;
		}, true);

		if($respuesta_log_errores)
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo obtener las recompensas",
				"message" => "No se pudo obtener las recompensas <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo obtener las recompensas",
				"message" => "No se pudo obtener las recompensas. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
	}
	
	print_r(json_encode($response));
}, $entidad."_get_recompensas_usuario");

// ================ UPDATE OTORGAR PUNTOS/INSIGNIAS ================= 
$router->map('POST', "$entidad/puntos/puntos_insignias/", function () {
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error  = null;
	$mensaje_error = null;
	$tipo_error    = null;
	$id_error      = null;
	$other_returns = [];

	$json_objeto   = file_get_contents("php://input");
	$insert_object = json_decode($json_objeto, true) ?: [];

	$respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$other_returns, $USUARIO, $INSTANCIA, &$insert_object)
	{
		$ID_USUARIO = $insert_object["ID_USUARIO"];
		$ID_CLASE = $insert_object["ID_CLASE"];
		$ID_MODULO = $insert_object["ID_MODULO"];
		$TIPO_CURSO_RECIBIDO = isset($insert_object["TIPO_CURSO"]) ? $insert_object["TIPO_CURSO"] : null;
		$DATE = date("Y-m-d H:i:s");

		if(!$ID_USUARIO || !$ID_CLASE || !$ID_MODULO)
		{
			$codigo_error = "ELN-0000055";
			$mensaje_error = "Faltan datos obligatorios";
			$tipo_error = "VALIDACION";
			return false;
		}

		$ID_ELEARNING_USUARIO = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS", "ID",
											[
												"ID_USUARIO_PUBLICO" => $ID_USUARIO,
												"ID_INSTANCIA" => $INSTANCIA,
												"ARCHIVADO" => 0
											]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "ELN-0000056";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!$ID_ELEARNING_USUARIO)
		{
			$codigo_error = "ELN-0000057";
			$mensaje_error = "No se encontró el usuario de elearning";
			$tipo_error = "VALIDACION";
			return false;
		}

		$ID_WEBINARS_USUARIO = $database->get("TBL_WEBINARS_USUARIOS", "ID",
												[
													"ID_USUARIO_PUBLICO" => $ID_USUARIO,
													"ID_INSTANCIA" => $INSTANCIA,
												]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "ELN-0000058";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		// PUNTOS Y TIPO_CURSO

		$info_clase = $database->get("TBL_CUSTOM_CURSOS_CLASES", 
								["PUNTOS", "TIPO_CURSO"],
								[
									"ID" => $ID_CLASE,
									"ID_INSTANCIA" => $INSTANCIA,
									"ARCHIVADO" => 0
								]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "ELN-0000059";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!$info_clase || !isset($info_clase["PUNTOS"]))
		{
			$codigo_error = "ELN-0000060";
			$mensaje_error = "No se encontró la información de la clase";
			$tipo_error = "VALIDACION";
			return false;
		}

		$CLASE = $database->get("TBL_CUSTOM_CURSOS_CLASES", "*",
								[
									"ID" => $ID_CLASE,
									"ID_INSTANCIA" => $INSTANCIA,
									"ARCHIVADO" => 0
								]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "ELN-0000061A";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if($CLASE && $CLASE["ID_QUIZZ"] == null)
		{
			$registro_clase = $database->get("TBL_CUSTOM_CLASES_USUARIO",
				"*",
				[
					"ID_CLASE" => $ID_CLASE,
					"ID_USUARIO" => $ID_WEBINARS_USUARIO,
					"ID_INSTANCIA" => $INSTANCIA,
					"VISTO" => 1
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000061C";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if(!$registro_clase)
			{
				$database->insert("TBL_CUSTOM_CLASES_USUARIO",
					[
						"ID_CLASE" => $ID_CLASE,
						"ID_USUARIO" => $ID_WEBINARS_USUARIO,
						"ID_INSTANCIA" => $INSTANCIA,
						"VISTO" => 1
					]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000061D";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}
			}
		}

		$PUNTOS = $info_clase["PUNTOS"];
		$TIPO_CURSO = isset($info_clase["TIPO_CURSO"]) && $info_clase["TIPO_CURSO"] ? $info_clase["TIPO_CURSO"] : $TIPO_CURSO_RECIBIDO;

		if(!$TIPO_CURSO)
		{
			$codigo_error = "ELN-0000060B";
			$mensaje_error = "No se pudo determinar el tipo de curso de la clase";
			$tipo_error = "VALIDACION";
			return false;
		}

		$tipos_validos = ['teorico','completo'];
		if(!in_array(strtolower($TIPO_CURSO), $tipos_validos, true))
		{
			$codigo_error = "ERR-1004";
			$mensaje_error = "TIPO_CURSO inválido";
			$tipo_error = "VALIDACION";
			return false;
		}

		$PUNTOS_BONIFICACION = 0;
		$now_datetime = date('Y-m-d H:i:s');
		$now_date = date('Y-m-d');
		$now_time = date('H:i:s');

		$bonificacion = $database->get("TBL_ELEARNING_CURSOS_BONOS",
										[
											"ID",
											"NOMBRE",
											"DESCRIPCION",
											"PUNTOS",
											"FECHA_INICIO",
											"HORA_INICIO",
											"FECHA_FIN",
											"HORA_FIN"
										],
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_CLASE" => $ID_CLASE,
											"ARCHIVADO" => 0,
											"ACTIVO" => 1
										]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "ELN-0000060A";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if($bonificacion)
		{
			$fecha_inicio_valida = true;
			$fecha_fin_valida = true;

			if($bonificacion["FECHA_INICIO"])
			{
				$fecha_inicio_completa = $bonificacion["FECHA_INICIO"];
				if($bonificacion["HORA_INICIO"])
				{
					$fecha_inicio_completa = date('Y-m-d', strtotime($bonificacion["FECHA_INICIO"])) . ' ' . $bonificacion["HORA_INICIO"];
				}
				else
				{
					$fecha_inicio_completa = date('Y-m-d', strtotime($bonificacion["FECHA_INICIO"])) . ' 00:00:00';
				}
				$fecha_inicio_valida = (strtotime($fecha_inicio_completa) <= strtotime($now_datetime));
			}

			if($bonificacion["FECHA_FIN"])
			{
				$fecha_fin_completa = $bonificacion["FECHA_FIN"];
				if($bonificacion["HORA_FIN"])
				{
					$fecha_fin_completa = date('Y-m-d', strtotime($bonificacion["FECHA_FIN"])) . ' ' . $bonificacion["HORA_FIN"];
				}
				else
				{
					$fecha_fin_completa = date('Y-m-d', strtotime($bonificacion["FECHA_FIN"])) . ' 23:59:59';
				}
				$fecha_fin_valida = (strtotime($fecha_fin_completa) >= strtotime($now_datetime));
			}

			$tiene_cupon_valido = false;
			$aplicar_a_todos = false;

			if($fecha_inicio_valida && $fecha_fin_valida)
			{
				$ID_BONO = $bonificacion["ID"];

				$tiene_cupones_bonificacion = $database->has("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
					[
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_BONO" => $ID_BONO,
						"ARCHIVADO" => 0
					]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000060E";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				if(!$tiene_cupones_bonificacion)
				{
					$aplicar_a_todos = true;
				}

				$cupones_usuario = $database->select("TBL_WEBINARS_PAGO",
					"CUPON",
					[
						"ID_USUARIO" => $ID_WEBINARS_USUARIO,
						"ID_INSTANCIA" => $INSTANCIA,
						"CUPON[!]" => null,
						"ARCHIVADO" => 0
					]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000060E";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}

				if(!empty($cupones_usuario))
				{
					$ids_cupones_usuario = [];

					foreach($cupones_usuario as $cupon_raw)
					{
						if($cupon_raw !== null && $cupon_raw !== "" && trim($cupon_raw) != "")
						{
							$cupon_limpio = $cupon_raw;
							if(substr($cupon_raw, 0, 1) === '{')
							{
								$json_decoded = json_decode($cupon_raw, true);
								if(isset($json_decoded['CUPON']))
								{
									$cupon_limpio = $json_decoded['CUPON'];
								}
							}

							$cupon_info = $database->get("TBL_WEBINARS_CUPONES",
								["ID"],
								[
									"CUPON" => $cupon_limpio,
									"ID_INSTANCIA" => $INSTANCIA,
									"ACTIVO" => 1
								]
							);

							$error_info = $database->error();
							if($error_info[2])
							{
								$codigo_error = "ELN-0000060F";
								$mensaje_error = $error_info[2];
								$tipo_error = "CONSULTA SQL";
								return false;
							}

							if($cupon_info && !in_array($cupon_info['ID'], $ids_cupones_usuario))
							{
								$ids_cupones_usuario[] = $cupon_info['ID'];
							}
						}
					}

					if(!empty($ids_cupones_usuario))
					{
						$relacion_bono_cupon = $database->has("TBL_ELEARNING_CURSOS_BONOS_CUPONES",
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_BONO" => $ID_BONO,
								"ID_CUPON" => $ids_cupones_usuario,
								"ARCHIVADO" => 0
							]
						);

						$error_info = $database->error();
						if($error_info[2])
						{
							$codigo_error = "ELN-0000060G";
							$mensaje_error = $error_info[2];
							$tipo_error = "CONSULTA SQL";
							return false;
						}

						if($relacion_bono_cupon)
						{
							$tiene_cupon_valido = true;
						}
					}
				}

				if($aplicar_a_todos || $tiene_cupon_valido)
				{
					$PUNTOS_BONIFICACION = $bonificacion["PUNTOS"] ? intval($bonificacion["PUNTOS"]) : 0;
				}
			}
		}

		$PUNTOS_TOTALES = $PUNTOS + $PUNTOS_BONIFICACION;

		$existe_puntos = $database->has("TBL_ELEARNING_USUARIOS_PUNTOS",
						[
							"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
							"ID_CLASE" => $ID_CLASE,
							"ID_INSTANCIA" => $INSTANCIA,
							"ARCHIVADO" => 0
						]
		);

		if($existe_puntos)
		{
			$other_returns["puntos_sumados"] = 0;
			$other_returns["ya_tiene_puntos"] = true;
			$usuario_actualizado = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS", "PUNTOS",
							[
								"ID" => $ID_ELEARNING_USUARIO,
								"ID_INSTANCIA" => $INSTANCIA
							]
			);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000062A";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}
			$other_returns["total_puntos_actual"] = intval($usuario_actualizado ? $usuario_actualizado : 0);
			$other_returns["bonus_aplicado"] = 0;
			$other_returns["bonificacion_aplicada"] = null;
		}
		else
		{
			$database->insert("TBL_ELEARNING_USUARIOS_PUNTOS",
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
								"ID_CLASE" => $ID_CLASE,
								"ID_MODULO" => $ID_MODULO,
								"PUNTOS" => $PUNTOS_TOTALES,
								"VISTO" => 1,
								"DESCRIPCION" => "Puntos otorgados por la clase: " . ($CLASE["NOMBRE"] ?? "N/A")
							]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000061";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$database->update("TBL_ELEARNING_USUARIOS_PUBLICOS",
							[
								"PUNTOS[+]" => $PUNTOS_TOTALES
							],
							[
								"ID" => $ID_ELEARNING_USUARIO,
								"ID_INSTANCIA" => $INSTANCIA
							]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000062";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if($PUNTOS_BONIFICACION > 0)
			{
				$database->insert("TBL_ELEARNING_USUARIOS_PUNTOS",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
									"ID_CLASE" => $ID_CLASE,
									"ID_MODULO" => $ID_MODULO,
									"PUNTOS" => $PUNTOS_BONIFICACION,
									"VISTO" => 1,
									"DESCRIPCION" => "Bono de la clase: " . ($CLASE["NOMBRE"] ?? "N/A")
								]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "ELN-0000062B";
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					return false;
				}
			}

			$usuario_actualizado = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS", "PUNTOS",
							[
								"ID" => $ID_ELEARNING_USUARIO,
								"ID_INSTANCIA" => $INSTANCIA
							]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000062A";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$other_returns["puntos_sumados"] = $PUNTOS_TOTALES;
			$other_returns["total_puntos_actual"] = intval($usuario_actualizado);
			$other_returns["bonus_aplicado"] = $PUNTOS_BONIFICACION;
			if($bonificacion && $PUNTOS_BONIFICACION > 0)
			{
				$other_returns["bonificacion_aplicada"] = [
					"ID" => $bonificacion["ID"],
					"NOMBRE" => $bonificacion["NOMBRE"] ?? null,
					"DESCRIPCION" => $bonificacion["DESCRIPCION"] ?? null,
					"PUNTOS" => $PUNTOS_BONIFICACION
				];
			}
			else
			{
				$other_returns["bonificacion_aplicada"] = null;
			}
		}

		// INSIGNIAS

		$INSIGNIA = $database->get("TBL_ELEARNING_INSIGNIAS", "ID",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0,
											"ID_MODULO" => $ID_MODULO,
											"TIPO_CURSO" => $TIPO_CURSO
										]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "ELN-0000063";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$other_returns["insignia_otorgada"] = false;
		$other_returns["insignia_info"] = null;

		if($INSIGNIA)
		{
			$CLASES_INSIGNIA = $database->select("TBL_CUSTOM_CURSOS_CLASES", "*",
													[
														"ID_MODULO" => $ID_MODULO,
														"TIPO_CURSO" => $TIPO_CURSO,
														"ID_INSTANCIA" => $INSTANCIA,
														"ARCHIVADO" => 0
													]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000065";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$CLASES_USUARIO = $database->select("TBL_CUSTOM_CLASES_USUARIO",
											[
												'[><]TBL_CUSTOM_CURSOS_CLASES' => ['ID_CLASE' => 'ID'],
												'[>]TBL_CUSTOM_CURSOS_MODULOS' => ['TBL_CUSTOM_CURSOS_CLASES.ID_MODULO' => 'ID']
											],
											[
												"TBL_CUSTOM_CURSOS_CLASES.ID",
												"TBL_CUSTOM_CURSOS_CLASES.NOMBRE",
												"TBL_CUSTOM_CURSOS_CLASES.ID_MODULO",
												"TBL_CUSTOM_CURSOS_CLASES.TIPO_CURSO",
											],
											[
												"TBL_CUSTOM_CLASES_USUARIO.ID_USUARIO" => $ID_WEBINARS_USUARIO,
												"TBL_CUSTOM_CLASES_USUARIO.ID_INSTANCIA" => $INSTANCIA,
												"TBL_CUSTOM_CURSOS_MODULOS.ID" => $ID_MODULO,
												"TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO" => 0,
												"TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0,
												"TBL_CUSTOM_CURSOS_CLASES.TIPO_CURSO" => $TIPO_CURSO,
												"TBL_CUSTOM_CLASES_USUARIO.VISTO" => 1,
											]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000066";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			$INSIGNIA_EXISTE = $database->has("TBL_ELEARNING_USUARIOS_INSIGNIAS",
							[
								"ID_INSTANCIA" => $INSTANCIA,
								"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
								"ID_INSIGNIA" => $INSIGNIA,
								"ARCHIVADO" => 0
							]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000067";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if(!$INSIGNIA_EXISTE)
			{
				$ids_clases_insignia = array_column($CLASES_INSIGNIA, "ID");
				$ids_clases_usuario = array_column($CLASES_USUARIO, "ID");

				$todas_las_clases_presentes = true;
				foreach($ids_clases_insignia as $id_clase_insignia)
				{
					if(!in_array($id_clase_insignia, $ids_clases_usuario))
					{
						$todas_las_clases_presentes = false;
						break;
					}
				}

				if($todas_las_clases_presentes)
				{
					$database->insert("TBL_ELEARNING_USUARIOS_INSIGNIAS",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_ELEARNING_USUARIO" => $ID_ELEARNING_USUARIO,
										"ID_INSIGNIA" => $INSIGNIA,
										"VISTO" => 1,
										"ARCHIVADO" => 0
									]
					);

					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "ELN-0000069";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					$insignia_completa = $database->get("TBL_ELEARNING_INSIGNIAS", "*",
										[
											"ID" => $INSIGNIA,
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0
										]
					);

					$error_info = $database->error();
					if($error_info[2])
					{
						$codigo_error = "ELN-0000069A";
						$mensaje_error = $error_info[2];
						$tipo_error = "CONSULTA SQL";
						return false;
					}

					if($insignia_completa)
					{
						$other_returns["insignia_otorgada"] = true;
						$other_returns["insignia_info"] = [
							"ID" => $insignia_completa["ID"],
							"ID_MODULO" => $insignia_completa["ID_MODULO"],
							"TIPO_CURSO" => $insignia_completa["TIPO_CURSO"],
							"NOMBRE" => $insignia_completa["NOMBRE"] ?? null,
							"DESCRIPCION" => $insignia_completa["DESCRIPCION"] ?? null,
							"IMAGEN" => $insignia_completa["IMAGEN"] ?? null
						];
					}
				}
			}
		}

		return true;
	}, true);

	if($respuesta && !$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title"    => "¡Datos actualizados correctamente!",
						"message"  => "Evento procesado.",
						"data"     => $other_returns
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "POST::/puntos/puntos_insignias/",
					"UBICACION_ARCHIVO" => "elearning.php",
					"USUARIO_INCIDENCIA" => $USUARIO
				]
			);
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}
			$id_error = $database->id();
			return true;
		}, true);

		if($respuesta_log_errores)
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo actualizar la información",
				"message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "No se pudo actualizar la información",
				"message" => "No se pudo actualizar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
	}

	print_r(json_encode($response));
}, $entidad."_post_puntos_insignias");

// ============= GET MODULOS USUARIO ==========================
$router->map('GET', "$entidad/modulos_usuario/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$modulos = [];

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, $mensaje_error, &$tipo_error, &$modulos)
	{
		$id_curso = $database->get("TBL_CUSTOM_CURSOS","ID",
		                            [
		                                "ID_INSTANCIA" => $INSTANCIA,
		                                "ARCHIVADO" => 0,
		                                "ACTIVO" => 1
		                            ]
		);

		if(!$id_curso)
		{
			$codigo_error = "ELN-0000054";
			$mensaje_error = "No se encontró el curso de elearning";
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$modulos = $database->select("TBL_CUSTOM_CURSOS_MODULOS","*",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_CURSO" => $id_curso,
											"ARCHIVADO" => 0
										]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000054";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Puntos obtenidos!",
						"modulos" => $modulos,
						"message" => "Se han obtenido los puntos del usuario correctamente.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener los puntos del usuario.",
						"message" => "No se pudieron obtener los puntos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
		print_r(json_encode($response));
}, $entidad."_get_modulos_usuario");

// ============= GET TOTAL INSIGNIAS USUARIO ==========================
$router->map('GET', "$entidad/insignias/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$insignias = [];

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, $mensaje_error, &$tipo_error, &$insignias)
	{
		$insignias = $database->select("TBL_ELEARNING_INSIGNIAS","*",
										[
											"ID_INSTANCIA" => $INSTANCIA,
											"ARCHIVADO" => 0
										]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = "ELN-0000054";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Puntos obtenidos!",
						"insignias" => $insignias,
						"message" => "Se han obtenido los puntos del usuario correctamente.",
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title" => "Error al obtener los puntos del usuario.",
						"message" => "No se pudieron obtener los puntos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
					];
	}
		print_r(json_encode($response));
}, $entidad."_get_total_insignias_usuario");

// ============= GET PUNTOS E INSIGNIAS NO VISTAS Y MARCAR COMO VISTAS ==========================
$router->map('GET', "$entidad/insignias/no_vistas/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$id_error = null;

	$ID_USUARIO_PUBLICO = $_REQUEST["ID_USUARIO_PUBLICO"];

	$insignias_no_vistas = [];
	$puntos_no_vistos = [];
	$usuario_elearning = null;

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$insignias_no_vistas, &$puntos_no_vistos, &$ID_USUARIO_PUBLICO, &$usuario_elearning)
	{
		if(!$ID_USUARIO_PUBLICO)
		{
			$codigo_error = "ELN-0000070";
			$mensaje_error = "Falta el parámetro ID_USUARIO_PUBLICO";
			$tipo_error = "VALIDACION";
			return false;
		}

		$usuario_elearning = $database->get("TBL_ELEARNING_USUARIOS_PUBLICOS", "*",
			[
				"ID_USUARIO_PUBLICO" => $ID_USUARIO_PUBLICO,
				"ID_INSTANCIA" => $INSTANCIA,
				"ARCHIVADO" => 0
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "ELN-0000071";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!$usuario_elearning)
		{
			$codigo_error = "ELN-0000072";
			$mensaje_error = "No se encontró el usuario de elearning";
			$tipo_error = "VALIDACION";
			return false;
		}

		$insignias_no_vistas = $database->select("TBL_ELEARNING_USUARIOS_INSIGNIAS",
			[
				'[>]TBL_ELEARNING_INSIGNIAS' => ['ID_INSIGNIA' => 'ID']
			],
			[
				'TBL_ELEARNING_USUARIOS_INSIGNIAS.ID(ID_USUARIO_INSIGNIA)',
				'TBL_ELEARNING_INSIGNIAS.ID',
				'TBL_ELEARNING_INSIGNIAS.ID_MODULO',
				'TBL_ELEARNING_INSIGNIAS.TIPO_CURSO',
				'TBL_ELEARNING_INSIGNIAS.NOMBRE',
				'TBL_ELEARNING_INSIGNIAS.DESCRIPCION',
				'TBL_ELEARNING_INSIGNIAS.IMAGEN',
				'TBL_ELEARNING_USUARIOS_INSIGNIAS.FECHA_CREACION'
			],
			[
				"TBL_ELEARNING_USUARIOS_INSIGNIAS.ID_ELEARNING_USUARIO" => $usuario_elearning["ID"],
				"TBL_ELEARNING_USUARIOS_INSIGNIAS.VISTO" => 0,
				"TBL_ELEARNING_USUARIOS_INSIGNIAS.ARCHIVADO" => 0,
				"TBL_ELEARNING_INSIGNIAS.ID_INSTANCIA" => $INSTANCIA,
				"TBL_ELEARNING_INSIGNIAS.ARCHIVADO" => 0,
				"ORDER" => ["TBL_ELEARNING_USUARIOS_INSIGNIAS.FECHA_CREACION" => "DESC"]
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "ELN-0000073";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		$puntos_no_vistos = $database->select("TBL_ELEARNING_USUARIOS_PUNTOS",
			[
				'[>]TBL_CUSTOM_CURSOS_CLASES' => ['ID_CLASE' => 'ID'],
				'[>]TBL_CUSTOM_CURSOS_MODULOS' => ['ID_MODULO' => 'ID']
			],
			[
				'TBL_ELEARNING_USUARIOS_PUNTOS.ID',
				'TBL_ELEARNING_USUARIOS_PUNTOS.ID_CLASE',
				'TBL_ELEARNING_USUARIOS_PUNTOS.ID_MODULO',
				'TBL_ELEARNING_USUARIOS_PUNTOS.PUNTOS',
				'TBL_ELEARNING_USUARIOS_PUNTOS.DESCRIPCION',
				'TBL_ELEARNING_USUARIOS_PUNTOS.FECHA_CREACION',
				'TBL_CUSTOM_CURSOS_CLASES.NOMBRE(NOMBRE_CLASE)',
				'TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(NOMBRE_MODULO)'
			],
			[
				"TBL_ELEARNING_USUARIOS_PUNTOS.ID_ELEARNING_USUARIO" => $usuario_elearning["ID"],
				"TBL_ELEARNING_USUARIOS_PUNTOS.VISTO" => 0,
				"TBL_ELEARNING_USUARIOS_PUNTOS.ID_INSTANCIA" => $INSTANCIA,
				"TBL_ELEARNING_USUARIOS_PUNTOS.ARCHIVADO" => 0,
				"TBL_CUSTOM_CURSOS_CLASES.ID_INSTANCIA" => $INSTANCIA,
				"TBL_CUSTOM_CURSOS_CLASES.ARCHIVADO" => 0,
				"TBL_CUSTOM_CURSOS_MODULOS.ID_INSTANCIA" => $INSTANCIA,
				"TBL_CUSTOM_CURSOS_MODULOS.ARCHIVADO" => 0,
				"ORDER" => ["TBL_ELEARNING_USUARIOS_PUNTOS.FECHA_CREACION" => "DESC"]
			]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "ELN-0000075";
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		if(!empty($insignias_no_vistas))
		{
			$ids_insignias_usuario = array_column($insignias_no_vistas, 'ID_USUARIO_INSIGNIA');

			$database->update("TBL_ELEARNING_USUARIOS_INSIGNIAS",
				[
					"VISTO" => 1
				],
				[
					"ID" => $ids_insignias_usuario,
					"ID_INSTANCIA" => $INSTANCIA,
					"ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000074";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}
		}

		if(!empty($puntos_no_vistos))
		{
			$ids_puntos_usuario = array_column($puntos_no_vistos, 'ID');

			$database->update("TBL_ELEARNING_USUARIOS_PUNTOS",
				[
					"VISTO" => 1
				],
				[
					"ID" => $ids_puntos_usuario,
					"ID_INSTANCIA" => $INSTANCIA,
					"ARCHIVADO" => 0
				]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "ELN-0000076";
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
			"response" => "success",
			"title" => "¡Puntos e insignias obtenidos!",
			"insignias" => $insignias_no_vistas,
			"puntos" => $puntos_no_vistos,
			"message" => "Se han obtenido los puntos e insignias no vistos correctamente.",
		];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/insignias/no_vistas/",
					"UBICACION_ARCHIVO" => "elearning.php",
					"USUARIO_INCIDENCIA" => $USUARIO
				]
			);
			$error_info = $database->error();
			if($error_info[2])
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
				"title" => "No se pudieron obtener los puntos e insignias",
				"message" => "No se pudieron obtener los puntos e insignias <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
			];
		}
		else
		{
			$response = [
				"response" => "error",
				"title" => "No se pudieron obtener los puntos e insignias",
				"message" => "No se pudieron obtener los puntos e insignias. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
			];
		}
	}

	print_r(json_encode($response));
}, $entidad."_get_insignias_no_vistas");

$router->map('GET', "$entidad/bonificaciones_activas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$bonificaciones)
    {
        $bonificaciones = [];
        $now_datetime = date('Y-m-d H:i:s');
        $now_date = date('Y-m-d');

        $bonificaciones_todas = $database->select("TBL_ELEARNING_CURSOS_BONOS",
                                            [
                                                "[>]TBL_CUSTOM_CURSOS_CLASES" => ["ID_CLASE" => "ID"],
                                                "[>]TBL_CUSTOM_CURSOS_MODULOS" => ["TBL_CUSTOM_CURSOS_CLASES.ID_MODULO" => "ID"]
                                            ],
                                            [
                                                "TBL_ELEARNING_CURSOS_BONOS.ID",
                                                "TBL_ELEARNING_CURSOS_BONOS.NOMBRE",
                                                "TBL_ELEARNING_CURSOS_BONOS.DESCRIPCION",
                                                "TBL_ELEARNING_CURSOS_BONOS.FECHA_INICIO",
                                                "TBL_ELEARNING_CURSOS_BONOS.HORA_INICIO",
                                                "TBL_ELEARNING_CURSOS_BONOS.FECHA_FIN",
                                                "TBL_ELEARNING_CURSOS_BONOS.HORA_FIN",
                                                "TBL_ELEARNING_CURSOS_BONOS.PUNTOS",
                                                "TBL_ELEARNING_CURSOS_BONOS.ACTIVO",
                                                "TBL_CUSTOM_CURSOS_CLASES.NOMBRE(CLASE_NOMBRE)",
                                                "TBL_CUSTOM_CURSOS_CLASES.ID(CLASE_ID)",
                                                "TBL_CUSTOM_CURSOS_MODULOS.NOMBRE(MODULO_NOMBRE)"
                                            ],
                                            [
                                                "TBL_ELEARNING_CURSOS_BONOS.ARCHIVADO" => 0,
                                                "TBL_ELEARNING_CURSOS_BONOS.ACTIVO" => 1,
                                                "TBL_ELEARNING_CURSOS_BONOS.ID_INSTANCIA" => $INSTANCIA
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        foreach($bonificaciones_todas as $bono)
        {
            $fecha_inicio_valida = true;
            $fecha_fin_valida = true;

            if($bono["FECHA_INICIO"])
            {
                $fecha_inicio_completa = $bono["FECHA_INICIO"];
                if($bono["HORA_INICIO"])
                {
                    $fecha_inicio_completa = date('Y-m-d', strtotime($bono["FECHA_INICIO"])) . ' ' . $bono["HORA_INICIO"];
                }
                else
                {
                    $fecha_inicio_completa = date('Y-m-d', strtotime($bono["FECHA_INICIO"])) . ' 00:00:00';
                }
                $fecha_inicio_valida = (strtotime($fecha_inicio_completa) <= strtotime($now_datetime));
            }

            if($bono["FECHA_FIN"])
            {
                $fecha_fin_completa = $bono["FECHA_FIN"];
                if($bono["HORA_FIN"])
                {
                    $fecha_fin_completa = date('Y-m-d', strtotime($bono["FECHA_FIN"])) . ' ' . $bono["HORA_FIN"];
                }
                else
                {
                    $fecha_fin_completa = date('Y-m-d', strtotime($bono["FECHA_FIN"])) . ' 23:59:59';
                }
                $fecha_fin_valida = (strtotime($fecha_fin_completa) >= strtotime($now_datetime));
            }

            if($fecha_inicio_valida && $fecha_fin_valida)
            {
                $bonificaciones[] = $bono;
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "bonificaciones" => $bonificaciones,
						"hay_bonificaciones_activas" => (count($bonificaciones) > 0)
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/bonificaciones_activas/",
                                    "UBICACION_ARCHIVO" => "elearning.php",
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
                            "title" =>  "No se pudo obtener la información",
                            "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo obtener la información",
                            "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_bonificaciones_activas");

// ============= GET POTENCIADORES INFO ==========================
$router->map('GET', "$entidad/potenciadores_info/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $potenciadores_activos = false;
    $potenciadores_clases = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$potenciadores_activos, &$potenciadores_clases)
    {
        $config_activar = $database->get(
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
            [
                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
            ],
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
            [
                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "ACTIVAR_POTENCIADORES",
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($config_activar && $config_activar == "1")
        {
            $potenciadores_activos = true;

            $config_clases = $database->get(
                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                [
                    "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                ],
                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                [
                    "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "POTENCIADORES_CLASES",
                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($config_clases)
            {
                $json_clases = json_decode($config_clases, true);
                if($json_clases && isset($json_clases["clases"]) && is_array($json_clases["clases"]))
                {
                    foreach($json_clases["clases"] as $clase)
                    {
                        if(isset($clase["activo"]) && $clase["activo"] === true)
                        {
                            $potenciadores_clases[] = [
                                "ID" => isset($clase["id"]) ? $clase["id"] : null,
                                "CLASE" => isset($clase["clase"]) ? $clase["clase"] : "",
                                "PUNTOS" => isset($clase["puntos"]) ? intval($clase["puntos"]) : 0,
                                "EVIDENCIAS_REQUERIDAS" => isset($clase["evidencias_requeridas"]) ? intval($clase["evidencias_requeridas"]) : 0,
                                "DESCRIPCION" => isset($clase["descripcion"]) ? $clase["descripcion"] : ""
                            ];
                        }
                    }
                }
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los datos correctamente",
            "potenciadores_activos" => $potenciadores_activos,
            "potenciadores_clases" => $potenciadores_clases
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/potenciadores_info/",
                    "UBICACION_ARCHIVO" => "elearning.php",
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
                "title" =>  "No se pudo obtener la información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_potenciadores_info");


// ================ BATCH ASIGNAR INSIGNIAS (ADMIN) - VERSIÓN LIMPIA =================
$router->map('POST', "$entidad/recalcular_insignias/", function () {
    global $database, $INSTANCIA;
    // Variables de control general
    $codigo_error  = null;
    $mensaje_error = null;
    $tipo_error    = null;
    $other_returns = [
        "total_usuarios_procesados" => 0,
        "total_insignias_definidas" => 0,
        "total_insignias_asignadas" => 0,
        "usuarios_sin_puntos" => 0,
        "modulos_sin_clases" => 0,
        "insignias_ya_asignadas" => 0,
        "nuevas_asignaciones_log" => [],
        "errores_detallados" => [],
    ];
    // Acción principal en una transacción segura
    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$other_returns, $INSTANCIA) {
        try {
            // --- 1. Obtener usuarios activos de la instancia ---
            $usuarios = $database->select("TBL_ELEARNING_USUARIOS_PUBLICOS", 
                ["ID", "ID_USUARIO_PUBLICO"], 
                ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]
            );
            if ($database->error()[2]) { 
                $codigo_error = "SQL-USERS-001";
                $mensaje_error = "Error al obtener usuarios: " . $database->error()[2];
                $tipo_error = "SQL";
                return false; 
            }
            if (empty($usuarios)) {
                $other_returns["mensaje_proceso"] = "No se encontraron usuarios activos en la instancia.";
                return true;
            }
            // Crear mapeos de usuarios internos y públicos
            $ids_usuarios = array_column($usuarios, 'ID');
            $mapa_usuarios = [];
            $mapa_publico_to_interno = [];
            foreach ($usuarios as $usuario) {
                $mapa_usuarios[$usuario['ID']] = $usuario['ID_USUARIO_PUBLICO'];
                $mapa_publico_to_interno[$usuario['ID_USUARIO_PUBLICO']] = $usuario['ID'];
            }
            $other_returns["total_usuarios_procesados"] = count($ids_usuarios);
            // --- 2. Obtener insignias configuradas ---
            $insignias = $database->select("TBL_ELEARNING_INSIGNIAS", 
                ["ID", "ID_MODULO", "TIPO_CURSO", "NOMBRE"], 
                ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID_MODULO[!]" => null]
            );
            if ($database->error()[2]) { 
                $codigo_error = "SQL-INSIGNIAS-002";
                $mensaje_error = "Error al obtener insignias: " . $database->error()[2];
                $tipo_error = "SQL";
                return false; 
            }
            if (empty($insignias)) {
                $other_returns["mensaje_proceso"] = "No se encontraron insignias configuradas para esta instancia.";
                return true;
            }
            $other_returns["total_insignias_definidas"] = count($insignias);
            $ids_modulos_necesarios = array_unique(array_column($insignias, 'ID_MODULO'));
            // --- 3. Mapa de insignias ya asignadas a usuarios ---
            $mapa_insignias_usuario = [];
            $insignias_otorgadas_raw = $database->select("TBL_ELEARNING_USUARIOS_INSIGNIAS", 
                ["ID_ELEARNING_USUARIO", "ID_INSIGNIA"], 
                ["ID_ELEARNING_USUARIO" => $ids_usuarios, "ARCHIVADO" => 0]
            );
            if ($database->error()[2]) { 
                $codigo_error = "SQL-INSIGNIAS-USUARIO-003";
                $mensaje_error = "Error al obtener insignias de usuarios: " . $database->error()[2];
                $tipo_error = "SQL";
                return false; 
            }
            foreach ($insignias_otorgadas_raw as $rel) {
                $mapa_insignias_usuario[$rel['ID_ELEARNING_USUARIO']][$rel['ID_INSIGNIA']] = true;
            }
            // --- 4. Mapa de clases por módulo ---
            $mapa_clases_por_modulo = [];
            $clases_raw = $database->select("TBL_CUSTOM_CURSOS_CLASES", 
                ["ID", "NOMBRE", "ID_MODULO", "TIPO_CURSO"], 
                ["ID_MODULO" => $ids_modulos_necesarios, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]
            );
            if ($database->error()[2]) { 
                $codigo_error = "SQL-CLASES-004";
                $mensaje_error = "Error al obtener clases: " . $database->error()[2];
                $tipo_error = "SQL";
                return false; 
            }
            foreach ($clases_raw as $clase) {
                $mapa_clases_por_modulo[$clase['ID_MODULO']][] = $clase;
            }
            // --- 5. Mapa de puntos por usuario y clase ---
            $mapa_puntos_usuario = [];
            $puntos_raw = $database->select("TBL_ELEARNING_USUARIOS_PUNTOS", 
                ["ID_ELEARNING_USUARIO", "ID_CLASE", "ID_MODULO", "PUNTOS"], 
                ["ID_ELEARNING_USUARIO" => $ids_usuarios, "ID_MODULO" => $ids_modulos_necesarios, "ARCHIVADO" => 0]
            );
            if ($database->error()[2]) { 
                $codigo_error = "SQL-PUNTOS-005";
                $mensaje_error = "Error al obtener puntos: " . $database->error()[2];
                $tipo_error = "SQL";
                return false; 
            }
            foreach ($puntos_raw as $punto) {
                $mapa_puntos_usuario[$punto['ID_ELEARNING_USUARIO']][$punto['ID_CLASE']] = [
                    'puntos' => $punto['PUNTOS'],
                    'id_modulo' => $punto['ID_MODULO']
                ];
            }
            // --- 6. Obtener evidencias aprobadas (mapeadas correctamente) ---
            $mapa_evidencias_aprobadas = [];
            $evidencias_raw = $database->select("TBL_CUSTOM_CURSOS_EVIDENCIAS", 
                ["ID_USUARIO", "ID_CLASE", "STATUS"], 
                ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "STATUS" => "APROBADA"]
            );
            if ($database->error()[2]) { 
                $codigo_error = "SQL-EVIDENCIAS-006";
                $mensaje_error = "Error al obtener evidencias: " . $database->error()[2];
                $tipo_error = "SQL";
                return false; 
            }
            // Relacionar evidencias con usuarios internos mediante ID_USUARIO_PUBLICO
            foreach ($evidencias_raw as $evidencia) {
                $id_usuario_publico_evidencia = $evidencia['ID_USUARIO'];
                $id_clase = $evidencia['ID_CLASE'];
                if (isset($mapa_publico_to_interno[$id_usuario_publico_evidencia])) {
                    $id_usuario_interno = $mapa_publico_to_interno[$id_usuario_publico_evidencia];
                    $mapa_evidencias_aprobadas[$id_usuario_interno][$id_clase] = true;
                }
                // Verificación opcional con webinars (si existe la tabla)
                $tabla_webinars_existe = $database->query("SHOW TABLES LIKE 'TBL_WEBINARS_USUARIOS'")->fetchAll();
                if (!empty($tabla_webinars_existe)) {
                    try {
                        $relacion_usuario = $database->get("TBL_WEBINARS_USUARIOS", 
                            ["ID_USUARIO_PUBLICO"], ["ID" => $id_usuario_publico_evidencia]
                        );
                        if ($relacion_usuario && isset($mapa_publico_to_interno[$relacion_usuario['ID_USUARIO_PUBLICO']])) {
                            $id_usuario_interno = $mapa_publico_to_interno[$relacion_usuario['ID_USUARIO_PUBLICO']];
                            $mapa_evidencias_aprobadas[$id_usuario_interno][$id_clase] = true;
                        }
                    } catch (Exception $e) {
                        // Ignorar error si la tabla no está disponible
                    }
                }
            }
            // --- 7. Procesar usuarios e insignias ---
            $nuevas_insignias_inserts = [];
            $fecha_actual = date("Y-m-d H:i:s");
            foreach ($ids_usuarios as $id_usuario) {
                $id_usuario_publico = $mapa_usuarios[$id_usuario] ?? 'N/A';
                foreach ($insignias as $insignia) {
                    $id_insignia = $insignia["ID"];
                    $id_modulo = $insignia["ID_MODULO"];
                    $tipo_curso = $insignia["TIPO_CURSO"];
                    $nombre_insignia = $insignia["NOMBRE"];
                    // Omitir si ya tiene la insignia
                    if (isset($mapa_insignias_usuario[$id_usuario][$id_insignia])) {
                        $other_returns["insignias_ya_asignadas"]++;
                        continue;
                    }
                    // Verificar que el módulo tenga clases
                    $clases_del_modulo = $mapa_clases_por_modulo[$id_modulo] ?? [];
                    if (empty($clases_del_modulo)) {
                        $other_returns["modulos_sin_clases"]++;
                        continue;
                    }
                    // Determinar clases requeridas según tipo de curso
                    $clase_ids_requeridas = [];
                    foreach ($clases_del_modulo as $cl) {
                        $clase_id = (int)$cl["ID"];
                        $tipo_curso_clase = isset($cl["TIPO_CURSO"]) ? $cl["TIPO_CURSO"] : null;
                        
                        if($tipo_curso === "teorico")
                        {
                            if($tipo_curso_clase === "teorico" || $tipo_curso_clase === null)
                            {
                                $clase_ids_requeridas[] = $clase_id;
                            }
                        }
                        else if($tipo_curso === "completo")
                        {
                            $clase_ids_requeridas[] = $clase_id;
                        }
                    }
                    $total_requeridas = count($clase_ids_requeridas);
                    if ($total_requeridas === 0) {
                        $other_returns["modulos_sin_clases"]++;
                        continue;
                    }
                    // Verificar clases completadas (puntos o evidencias)
                    $clases_completadas = 0;
                    foreach ($clase_ids_requeridas as $id_clase_req) {
                        $completada = false;
                        if (isset($mapa_puntos_usuario[$id_usuario][$id_clase_req])) {
                            $puntos = $mapa_puntos_usuario[$id_usuario][$id_clase_req]['puntos'];
                            if ($puntos > 0) $completada = true;
                        }
                        if (!$completada && isset($mapa_evidencias_aprobadas[$id_usuario][$id_clase_req])) {
                            $completada = true;
                        }
                        if ($completada) $clases_completadas++;
                    }
                    $modulo_completado = ($clases_completadas >= $total_requeridas);
                    // Si completó el módulo, asignar la insignia
                    if ($modulo_completado) {
                        $nuevas_insignias_inserts[] = [
                            "ID_INSTANCIA"          => $INSTANCIA,
                            "ID_ELEARNING_USUARIO"  => $id_usuario,
                            "ID_INSIGNIA"           => $id_insignia,
                            "ARCHIVADO"             => 0,
                            "FECHA_CREACION"        => $fecha_actual,
                            "FECHA_ACTUALIZACION"   => $fecha_actual
                        ];
                        $mapa_insignias_usuario[$id_usuario][$id_insignia] = true;
                        $other_returns["total_insignias_asignadas"]++;
                        $other_returns["nuevas_asignaciones_log"][] = [
                            "usuario" => $id_usuario_publico,
                            "insignia" => $nombre_insignia,
                            "modulo" => $id_modulo,
                            "tipo_curso" => $tipo_curso,
                            "clases_completadas" => "$clases_completadas/$total_requeridas"
                        ];
                    }
                }
            }
            // --- 8. Inserción masiva de insignias nuevas ---
            if (!empty($nuevas_insignias_inserts)) {
                $database->insert("TBL_ELEARNING_USUARIOS_INSIGNIAS", $nuevas_insignias_inserts);
                if ($database->error()[2]) {
                    $codigo_error = "SQL-INSERT-INSIGNIAS-007";
                    $mensaje_error = "Error al insertar insignias: " . $database->error()[2];
                    $tipo_error = "SQL";
                    return false;
                }
            }
            return true;
        } catch (Exception $e) {
            $codigo_error = "EXCEPTION-008";
            $mensaje_error = "Excepción: " . $e->getMessage();
            $tipo_error = "EXCEPTION";
            return false;
        }
    }, true);
    // --- 9. Respuesta final ---
    if ($respuesta && !$mensaje_error) {
        $response = [
            "response" => "success",
            "title"    => "¡Recálculo de Insignias Completado!",
            "message"  => "Procesados: {$other_returns['total_usuarios_procesados']} usuarios. " .
                         "Nuevas insignias: {$other_returns['total_insignias_asignadas']}. " .
                         "Ya asignadas: {$other_returns['insignias_ya_asignadas']}.",
            "data"     => $other_returns
        ];
    } else {
        $response = [
            "response" => "error",
            "title"    => "Error en el recálculo",
            "message"  => "Código: $codigo_error - Mensaje: $mensaje_error - Tipo: $tipo_error",
            "data"     => $other_returns
        ];
    }
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}, $entidad."_post_recalcular_insignias");
?>