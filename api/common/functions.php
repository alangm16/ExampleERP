<?php 


	function valida_config(){
		global $global_apiserver, $global_repopath, $global_clevercloudpath, $sendgrid_template_bienvenida, $sendgrid_template_recupera_password;

		if ($global_apiserver == "" or is_null($global_apiserver)) {
			print_r(json_encode(array('response' => 'error', 'message' => "global_apiserver not found")));
			die();
		}
		if ($global_repopath == "" or is_null($global_repopath)) {
			print_r(json_encode(array('response' => 'error', 'message' => "global_repopath not found")));
			die();
		}
		if ($global_clevercloudpath == "" or is_null($global_clevercloudpath)) {
			print_r(json_encode(array('response' => 'error', 'message' => "global_clevercloudpath not found")));
			die();
		}
		if ($sendgrid_template_bienvenida == "" or is_null($sendgrid_template_bienvenida)) {
			print_r(json_encode(array('response' => 'error', 'message' => "sendgrid_template_bienvenida not found")));
			die();
		}
		if ($sendgrid_template_recupera_password == "" or is_null($sendgrid_template_recupera_password)) {
			print_r(json_encode(array('response' => 'error', 'message' => "sendgrid_template_recupera_password not found")));
			die();
		}
	}

	function mensaje_invalido_and_die($mensaje){
		$respuesta["response"] = "invalido"; 
		$respuesta["message"] = $mensaje; 
		print_r(json_encode($respuesta)); 
		die(); 
	}

	function valida_parametro_and_die($parametro, $mensaje_error){ 
		$parametro = "" . $parametro; 
		if ($parametro == "") { 
			$respuesta["response"] = "error"; 
			$respuesta["message"] = $mensaje_error; 
			print_r(json_encode($respuesta)); 
			die(); 
		} 
	} 

	function valida_error_medoo_and_die(){ 
		global $database, $mailerror; 
		if ($database->error()[2]) {
			$respuesta["response"]="error"; 
			$respuesta["message"]="Error al ejecutar script:" . $database->error()[2]; 
			print_r(json_encode($respuesta)); 
			die(); 
		} 
	}

	function registrar_error_soporte($_tipo_error, $_codigo_error, $_mensaje_error, $_ruta_servicio, $_ubicacion_archivo)
	{
		global $database, $INSTANCIA, $USUARIO;

		$respuesta_log_errores = $database->action(function($database) use (&$id_error, $_tipo_error, &$_codigo_error, &$_mensaje_error,  $_ruta_servicio, $_ubicacion_archivo, $USUARIO, $INSTANCIA)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $_tipo_error,
									"CODIGO" => $_codigo_error,
									"DESCRIPCION" => $_mensaje_error,
									"RUTA_SERVICIO" => $_ruta_servicio,
									"UBICACION_ARCHIVO" => $_ubicacion_archivo,
									"USUARIO_INCIDENCIA" => $USUARIO
								]
			);

			if($database->error()[2])
				return false;

			$id_error = $database->id();
			return true;
		}, true);
		if($respuesta_log_errores)
		{
			$response =	"<b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>";
			
		}
		else
		{
			$response = "Código de error: <strong>" . $_codigo_error . "</strong> <br>Mensaje: " . $_mensaje_error . " <br><strong>Contacte a su administrador.</strong>";
		} 

    	return $response;
	}

	function envio_correo_masivos($correos, $descripcion, $template, $name, $email, $mailjet, $mailjet_resources)
	{
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		if (empty($correos) || empty($descripcion) || empty($template) || empty($name) || empty($email)) {
			$codigo_error = "SOP-000007";
			$mensaje_error = "No se logró enviar un correo: Parámetros incompletos";
			$tipo_error = "ENVIO DE CORREO";
			$error_message = registrar_error_soporte($tipo_error, $codigo_error, $mensaje_error, "function_envio_correo_masivos", __FILE__);
			return [
				'success' => false,
				'error' => $error_message
			];
		}
		$body = [
			'Messages' => [[
				'From' => [
					'Email' => $email,
					'Name' => $name
				],
				'To' => array_map(function($email) {
					return ['Email' => $email];
				}, $correos),
				'TemplateID' => intval($template),
				'TemplateLanguage' => true,
				'Subject' => "",
				'Variables' => [
					"descripcion" => $descripcion
				]
			]]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$envio_response = $email_result->getData()['Messages'][0];
		if ($envio_response['Status'] !== 'success') {
			$codigo_error = "SOP-000007";
			$mensaje_error = "No se logró enviar un correo";
			$tipo_error = "ENVIO DE CORREO";
			$error_message = registrar_error_soporte($tipo_error, $codigo_error, $mensaje_error, "function_envio_correo_masivos", __FILE__);
			return [
				'success' => false,
				'error' => $error_message
			];
		}
		return [
			'success' => true,
			'mensaje' => "Correo enviado exitosamente"
		];
	}

	function envio_correo($subject,$descripcion, $template, $nombre_remitente, $email_remitente,$email_destinatario, $mailjet, $mailjet_resources)
	{
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";

		if (empty($descripcion) || empty($template) || empty($nombre_remitente) || empty($email_remitente) || empty($email_destinatario)) 
		{
			$codigo_error = "SOP-000007";
			$mensaje_error = "No se logró enviar un correo: Parámetros incompletos";
			$tipo_error = "ENVIO DE CORREO";
			$error_message = registrar_error_soporte($tipo_error, $codigo_error, $mensaje_error, "function_envio_correo", __FILE__);
			return [
				'success' => false,
				'error' => $error_message
			];
		}
		$body = [
			'Messages' => [[
				'From' => [
					'Email' => $email_remitente,
					'Name' => $nombre_remitente
				],
				'To' => [
					'Email' => $email_destinatario
				],
				'TemplateID' => intval($template),
				'TemplateLanguage' => true,
				'Subject' => $subject,
				'Variables' => [
					"descripcion" => $descripcion
				]
			]]
		];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$envio_response = $email_result->getData()['Messages'][0];
		
		if ($envio_response['Status'] !== 'success') 
		{
			$codigo_error = "SOP-000007";
			$mensaje_error = "No se logró enviar un correo";
			$tipo_error = "ENVIO DE CORREO";
			$error_message = registrar_error_soporte($tipo_error, $codigo_error, $mensaje_error, "function_envio_correo", __FILE__);
			return [
				'success' => false,
				'error' => $error_message
			];
		}
		return [
			'success' => true,
			'mensaje' => "Correo enviado exitosamente"
		];
	}
?>
