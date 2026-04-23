<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "public/ubari";

// =============== SEND EMAILS DE FECHAS DE PAGO PRÓXIMAS ==================

    $ubari_get_pagos_fecha_proxima = new GetDBOperation("TBL_CUSTOM_UBARI_EXPEDIENTES");
    $ubari_get_pagos_fecha_proxima->join = ["[><]TBL_CUSTOM_UBARI_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_UBARI_PAGOS" => ["ID" => "ID_EXPEDIENTE"]];
	$ubari_get_pagos_fecha_proxima->columns = ["NOMBRE","TELEFONO","EMAIL","TBL_CUSTOM_UBARI_EXPEDIENTES.ID(ID_EXPEDIENTE)","ID_CLIENTE", "TBL_CUSTOM_UBARI_PAGOS.ID(ID_PAGO)", "PAGO", "CANTIDAD","FECHA_LIMITE"];

    $router->map("GET", "$entidad/pagosproximos/sendmail/", function () {
    	global $ubari_get_pagos_fecha_proxima, $INSTANCIA, $mailjet, $mailjet_resources;

    	$dias = [15,7,2];
    	$current_date = date("Y-m-d");

    	function sendEmail($cliente, $mensaje) {
    		global $mailjet, $mailjet_resources;

    		$additional_variables = ["name"=>"Polo", "user"=>"hruiz", "pass"=>"holamundo"];
    		$body = [
    			'Messages' => [
    				[
    					'From' => [
    						'Email' => "noreplay@edtechsociety.com.mx",
		          			'Name' => "EdTech Society Team"
    					],
    					'To' => [
    						[
    							'Email' => $cliente["EMAIL"],
    							'Name' => $cliente["NOMBRE"],
    						]
    					],
		        	'TemplateID' => 2221584, // Id de template de bienvenida
		        	'TemplateLanguage' => true,
		        	'Subject' => $mensaje,
		        	'Variables' => $additional_variables
		    		]
				]
			];

			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
			// print_r(json_encode($email_result->getData()));

			$response = array("message"=>"Se envió mensaje"); 

			return $response;
	    }

	    // Realizara la búsqueda de los pagos donde la diferencia de su fecha limite y la de hoy sea de $dias
    	for ($i=0; $i < count($dias) ; $i++) { 
    		// Se establecen condicionales de busqueda, cambiando la diferencia de fechas
    		$ubari_get_pagos_fecha_proxima->where = Medoo\Medoo::raw("WHERE TBL_CUSTOM_UBARI_EXPEDIENTES.ID_INSTANCIA = ".$INSTANCIA." AND TBL_CUSTOM_UBARI_EXPEDIENTES.ACTIVO = 1 AND TBL_CUSTOM_UBARI_PAGOS.ESTATUS = 'adeudo' AND DATEDIFF(FECHA_LIMITE, '".$current_date."') = ".$dias[$i]." ORDER BY FECHA_LIMITE");
			$response_pagos_proximos = $ubari_get_pagos_fecha_proxima->execute();
			
			if($response_pagos_proximos["response"] == "success") { // se envían los correos
				$clientes = $response_pagos_proximos["data"];
				foreach ($clientes as $key => $cliente) {
					$fecha = date("d/m/Y", strtotime($cliente["FECHA_LIMITE"]));
					$cantidad = number_format($cliente["CANTIDAD"],2);
					$mensaje_texto_plano = "Tu fecha de pago se acerca: ".$fecha." CANTIDAD: $". $cantidad .". Dias para pagar: ". $dias[$i];
					$response_email = sendEmail($cliente, $mensaje_texto_plano);
					$response_pagos_proximos["data"][$key]["SENDED_MAIL_STATUS"] = $response_email;
				}
	    	}
	    	$response_pagos_proximos["dia"] = $dias[$i];
	    	print_r(json_encode($response_pagos_proximos));
	    }


    }, $entidad.'_ubari_get_pagos_fecha_proxima');

// =============== SEND EMAILS DE PAGOS CON FECHAS VENCIDAS ==================

    $ubari_get_pagos_fecha_vencida = new GetDBOperation("TBL_CUSTOM_UBARI_EXPEDIENTES");
    $ubari_get_pagos_fecha_vencida->join = ["[><]TBL_CUSTOM_UBARI_CLIENTES" => ["ID_CLIENTE" => "ID"], "[><]TBL_CUSTOM_UBARI_PAGOS" => ["ID" => "ID_EXPEDIENTE"]];
	$ubari_get_pagos_fecha_vencida->columns = ["NOMBRE","TELEFONO","EMAIL","TBL_CUSTOM_UBARI_EXPEDIENTES.ID(ID_EXPEDIENTE)","ID_CLIENTE", "TBL_CUSTOM_UBARI_PAGOS.ID(ID_PAGO)", "PAGO", "CANTIDAD","FECHA_LIMITE"];

    $router->map("GET", "$entidad/pagosvencidos/sendmail/", function () {
    	global $ubari_get_pagos_fecha_vencida, $INSTANCIA;

    	$dia = 3;
    	$current_date = date("Y-m-d");    	

    	function sendEmail($cliente, $mensaje) {
    		global $mailjet, $mailjet_resources;

    		$additional_variables = ["name"=>"Polo", "user"=>"hruiz", "pass"=>"holamundo"];
    		$body = [
    			'Messages' => [
    				[
    					'From' => [
    						'Email' => "noreplay@edtechsociety.com.mx",
		          			'Name' => "EdTech Society Team"
    					],
    					'To' => [
    						[
    							'Email' => $cliente["EMAIL"],
    							'Name' => $cliente["NOMBRE"],
    						]
    					],
		        	'TemplateID' => 2221584, // Id de template de bienvenida
		        	'TemplateLanguage' => true,
		        	'Subject' => $mensaje,
		        	'Variables' => $additional_variables
		    		]
				]
			];

			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
			// print_r(json_encode($email_result->getData()));
			
			$response = array("message"=>"Se envió mensaje"); 

			return $response;
	    }

    	$ubari_get_pagos_fecha_vencida->where = Medoo\Medoo::raw("WHERE TBL_CUSTOM_UBARI_EXPEDIENTES.ID_INSTANCIA = ".$INSTANCIA." AND TBL_CUSTOM_UBARI_EXPEDIENTES.ACTIVO = 1 AND TBL_CUSTOM_UBARI_PAGOS.ESTATUS = 'adeudo' AND FECHA_LIMITE <= '".$current_date."' AND DATEDIFF('".$current_date."', FECHA_LIMITE) % ".$dia." = 0 ORDER BY FECHA_LIMITE");
    	$response_pagos_vencidos = $ubari_get_pagos_fecha_vencida->execute();
		
		if($response_pagos_vencidos["response"] == "success") { // se envían los correos
			$clientes = $response_pagos_vencidos["data"];
			foreach ($clientes as $key => $cliente) {
				$fecha = date("d/m/Y", strtotime($cliente["FECHA_LIMITE"]));
				$cantidad = number_format($cliente["CANTIDAD"],2);
				if($current_date == $cliente["FECHA_LIMITE"]) {
					$mensaje_texto_plano = "Tu fecha de pago vence hoy: ".$fecha." CANTIDAD: $". $cantidad;
				}else {
					$mensaje_texto_plano = "Tu fecha de pago se ha pasado: ".$fecha." CANTIDAD: $". $cantidad;
				}
				$response_email = sendEmail($cliente, $mensaje_texto_plano);
				$response_pagos_vencidos["data"][$key]["SENDED_MAIL_STATUS"] = $response_email;
			}
		}
		
		print_r(json_encode($response_pagos_vencidos));

    }, $entidad.'_ubari_get_pagos_fecha_vencida');
?>