<?php
// =============== RUTA DE SERVICIOS ==================

$entidad = "public/edtech";

// =============== INSERT SUBSCRIPTOR BEYOND HYBRID ==================

	$router->map("POST","$entidad/bhsubscriptor/", function() {
		global $database, $mailjet, $mailjet_resources;
		$response = ["response"=>"success", "message"=>"Datos guardados y correo enviado"];

		$json = file_get_contents("php://input"); 
		$subscriptor = json_decode($json);
		$ID_MAILJET = null;

		if($database->has("TBL_CUSTOM_EDTECH_BH_SUBSCRIPTORES",["EMAIL"=>$subscriptor->EMAIL])){
			$response = ["response"=>"error", "message"=>"Existe un subscriptor con el mismo email"];
			print_r(json_encode($response));
			die();
		}

		// Enviar email
		$message = "EdTech Society Beyond Hybrid";
		//$additional_variables = ["name"=>"Polo", "user"=>"hruiz", "pass"=>"holamundo"];

		$body = [
		    'Messages' => [
		      [
		        'From' => [
		          'Email' => "noreplay@edtechsociety.com.mx",
		          'Name' => "EdTech Society Team"
		        ],
		        'To' => [
		          [
		            'Email' => $subscriptor->EMAIL,
		            'Name' => $subscriptor->NOMBRE.' '.$subscriptor->APELLIDO
		          ]
		        ],
		        'TemplateID' => 2935730, // Id de template de bienvenida
		        'TemplateLanguage' => true,
		        'Subject' => $message
		        //'Variables' => $additional_variables
		      ]
		    ]
		  ];

		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		// print_r(json_encode($email_result->getData()));
		
		if ($email_result->getData()["Messages"][0]["Status"] == "success" ) {
			$messageid = $email_result->getData()["Messages"][0]["To"][0]["MessageID"];
		 	
		 	// 	$mj = new \Mailjet\Client('5c3b149dc97efb0b0dc052384f3e3d67','c3a206e3f968d7be8dda84ff5c5d0b7a',true,['version' => 'v3']);
			// $email_sent_verify = $mj->get($mailjet_resources::$Message, ['id' => $messageid]);
			// $sended_email_status = $email_sent_verify->getData()[0]["Status"];//StatusId
			// var_dump($sended_email_status); 
			// if($sended_email_status == "deferred") {
			// 	$response = ["response"=>"error", "message"=>"El correo no pudo ser enviado."];
			// 	//var_dump($email_sent_verify->getData());
			// 	print_r(json_encode($response));
			// 	die();
			// }
			$ID_MAILJET = $messageid;

		}else {
			$response = ["response"=>"error", "message"=>"Algo salio mal."];
			print_r(json_encode($response));
			die();
		}

		// Insertar registro
		$database->insert("TBL_CUSTOM_EDTECH_BH_SUBSCRIPTORES",
			[
				"ID_MAILJET" => $ID_MAILJET,
				"NOMBRE" => $subscriptor->NOMBRE,
				"APELLIDO" => $subscriptor->APELLIDO,
				"EMAIL" => $subscriptor->EMAIL,
				"TELEFONO" => $subscriptor->TELEFONO,
				"INSTITUCION" => $subscriptor->INSTITUCION,
				"ROL" => $subscriptor->ROL,
				"CONTACTO" => $subscriptor->CONTACTO
			]
		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		print_r(json_encode($response));

	},"_insert_bh_subscriptor");

// =============== INSERT USER SUMMIT ==================
	$router->map("POST","$entidad/userSummit/",function(){
		
		global $database;
		$json = file_get_contents("php://input");
		print_r($usuario); 
		$usuario = json_decode($json);

		$database->insert("TBL_CUSTOM_EDTECH_REGISTROS_SUMMIT",
		[
			"ID_INSTANCIA" => 14,
			"NOMBRE" => $usuario->Name,
			"APELLIDO" => $usuario->LastName,
			"CORREO_INSTITUCIONAL" => $usuario->Mail,
			"ROL" => $usuario->Role,
			"INSTITUCION" => $usuario->Institution,
			"CODIGO_DESCUENTO" => $usuario->DiscountCode
		]);
	},$entidad."_insert_user_summit");
	




?>
