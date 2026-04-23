<?php


	$entidad = "public/website/ardenes";

 
// ================ GET DISTINCT_ESTADO_ORIGEN ================= 
	$get_distinct_estado_origen = new GetDBOperation("TBL_CUSTOM_ARDENES_COTIZADOR");
	$get_distinct_estado_origen->columns = "ESTADO_ORIGEN";
	$get_distinct_estado_origen->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/estado_origen/", function(){
		global $get_distinct_estado_origen;
		$response = $get_distinct_estado_origen->execute();
		$ciudades[0] = $response[data][0];
		foreach ($response[data] as $i => $value) {
			if(in_array($value, $ciudades,FALSE)){
				//var_dump("repetido");
			}else{
				array_push($ciudades, $value);
			}
		}
		$response[data] = $ciudades;
		print_r(json_encode($response));
	}, $entidad."_get_distinct_estado_origen");

// ================ GET DISTINCT_CIUDADES_ORIGEN ================= 
$get_distinct_ciudad_origen = new GetDBOperation("TBL_CUSTOM_ARDENES_COTIZADOR");
$get_distinct_ciudad_origen->columns = "CIUDAD_ORIGEN";
$get_distinct_ciudad_origen->where = ["ID_INSTANCIA" => $INSTANCIA, "ESTADO_ORIGEN" => $_GET['estado']];
$router->map( 'GET', "$entidad/ciudad_origen/", function(){
	global $get_distinct_ciudad_origen;
	$response = $get_distinct_ciudad_origen->execute();
	$ciudades[0] = $response[data][0];
	foreach ($response[data] as $i => $value) {
		if(in_array($value, $ciudades,FALSE)){
			//var_dump("repetido");
		}else{
			array_push($ciudades, $value);
		}
	}
	$response[data] = $ciudades;
	print_r(json_encode($response));
}, $entidad."_get_distinct_ciudad_origen");

// ================ GET ESTADOS_DESTINO ================= 
$get_edo_destino_from_origen = new GetDBOperation("TBL_CUSTOM_ARDENES_COTIZADOR");
$get_edo_destino_from_origen->columns = "ESTADO_DESTINO";
$get_edo_destino_from_origen->where = ["ID_INSTANCIA" => $INSTANCIA, "ESTADO_ORIGEN" => $_GET['estado'], "CIUDAD_ORIGEN" => $_GET['ciudad']];
$router->map( 'GET', "$entidad/estado_destino/", function(){
	global $get_edo_destino_from_origen;
	$response = $get_edo_destino_from_origen->execute();
	
	$ciudades[0] = $response[data][0];
	foreach ($response[data] as $i => $value) {
		if(in_array($value, $ciudades,FALSE)){
			//var_dump("repetido");
		}else{
		array_push($ciudades, $value);
		}
	}
	$response[data] = $ciudades;
	
	print_r(json_encode($response));
}, $entidad."_get_edo_destino_from_origen");

// ================ GET CIUDADES_DESTINO ================= 
$get_destino_ciudad_from_origen = new GetDBOperation("TBL_CUSTOM_ARDENES_COTIZADOR");
$get_destino_ciudad_from_origen->columns = "CIUDAD_DESTINO";
$get_destino_ciudad_from_origen->where = ["ID_INSTANCIA" => $INSTANCIA, "ESTADO_ORIGEN" => $_GET['estado'], "CIUDAD_ORIGEN" => $_GET['ciudad'], "ESTADO_DESTINO" => $_GET['destino_estados']];
$router->map( 'GET', "$entidad/ciudad_destino/", function(){
	global $get_destino_ciudad_from_origen;
	$response = $get_destino_ciudad_from_origen->execute();
		
	$ciudades[0] = $response[data][0];
	foreach ($response[data] as $i => $value) {
		if(in_array($value, $ciudades,FALSE)){
			//var_dump("repetido");
		}else{
		array_push($ciudades, $value);
		}
	}
	$response[data] = $ciudades;

		print_r(json_encode($response));
	}, $entidad."_get_destino_ciudad_from_origen");

// ================ GET COTIZACION ================= 
$get_cotizacion = new GetDBOperation("TBL_CUSTOM_ARDENES_COTIZADOR");
$get_cotizacion->columns = "COSTO_POR_TONELADA";
$get_cotizacion->where = ["ID_INSTANCIA" => $INSTANCIA, "ESTADO_ORIGEN" => $_GET['estado'], "CIUDAD_ORIGEN" => $_GET['ciudad'], "ESTADO_DESTINO" => $_GET['destino_estados'], "CIUDAD_DESTINO" => $_GET['destino_ciudad']];
$router->map( 'GET', "$entidad/cotizacion/", function(){
	global $get_cotizacion;
	$response = $get_cotizacion->execute();
	
	if($_REQUEST["toneladas"] <= 30){
		$response[response] = "error";
		$response[data] = number_format($response[data][0] * 30,2);
	}
	else{
		$response[data] = number_format($response[data][0] * $_REQUEST["toneladas"],2);  
		$unon = curl_init(); 
	}
	print_r(json_encode($response));
}, $entidad."_get_cotizacion");
/*$get_cotizacion = new GetDBOperation("TBL_CUSTOM_ARDENES_COTIZADOR");
	$get_cotizacion->columns = "COSTO_POR_TONELADA";
	$get_cotizacion->where = ["ID_INSTANCIA"=>$INSTANCIA, "CIUDAD_ORIGEN"=>$_REQUEST["origen"], "ESTADO_DESTINO"=>$_REQUEST["edo_destino"], "CIUDAD_DESTINO"=>$_REQUEST["cd_destino"]];
	$router->map( 'GET', "$entidad/cotizacion/", function(){
		global $get_cotizacion;
		$response = $get_cotizacion->execute();
		if($_REQUEST["toneladas"] <= 0){
			$response[response] = "error";
			$response[message] = "número de toneladas no válido";
			$response[data] = 0; 
		}
		else if($_REQUEST["toneladas"] <= 30){
			$response[data] = floatval($response[data][0]) * 30;
		}
		else{
			$response[data] = floatval($response[data][0]) * $_REQUEST["toneladas"];  
		}
		print_r(json_encode($response));
	}, $entidad."_get_cotizacion");*/
// =============== SEND MAIL  ==================

	$get_sitio_mail_ardenes = new GetByDBOperation("TBL_WEBSITE_SITIOS");
	$get_sitio_mail_ardenes->columns = ["ID", "NOMBRE", "DOMINIO", "EMAILS"];
	$get_sitio_mail_ardenes->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/sendcotizacion/", function(){
		global $email, $sendgrid, $get_sitio_mail_ardenes, $database, $INSTANCIA, $USUARIO;
		$response = $get_sitio_mail_ardenes->execute();
		// var_dump($response["data"]);

		$correo = $_REQUEST["correo"];
		$nombre = $_REQUEST["nombre"];
		$cd_origen = $_REQUEST["cd_origen"];
		$origen = $_REQUEST["origen"]." - ".$cd_origen;
		$edo_destino = $_REQUEST["edo_destino"];
		$cd_destino = $_REQUEST["cd_destino"];
		$costo = $_REQUEST["costo"];
		$destino=$cd_destino . ' - ' .$edo_destino ;


		$email->setFrom("no-replay@ardenes.mx", "Ardenés. Soluciones en logística");
		$email->addTo($correo, $nombre, 
			[
				"nombre"=>$nombre, 
				"origen"=>$origen,
				"destino"=>$destino,
				"costo"=>$costo
			]
		);
		
		$email->addBcc("polo.ruiz.theone@gmail.com", "Hipólito Ruiz");	
		$email->addBcc($response["data"]["EMAILS"], $response["data"]["NOMBRE"]);
		$email->addBcc("marioruizgal@gmail.com", "Mario A. Ruiz");

		// $email->addBcc("danielcoronaesquivias@gmail.com", "Daniel Corona");
		
		// $email->setTemplateId($sendgrid_template_formulario_contacto);
		$email->setTemplateId("d-43b55467c9df4d73ae9be0fd2451d1c1");
		
		

		try {
			$r = $sendgrid->send($email);
			if ($r->statusCode() == 202) {
				print_r(json_encode($response));
			}
			else{
				$response["response"]	=	"error";
				$response["message"]	=	"No pudimos enviar tu mensaje";
				$response["headers"]	=	$r->headers();
				$response["body"]	=	$r->body();
				print_r(json_encode($response));
			}
		} catch (Exception $e) {
		    $response["response"]	=	"error";
			$response["message"]	=	"Ocurrió un error al intentar enviar el correo";
			print_r(json_encode($response));
			die();
		}
	}, $entidad."_ardenes_sendcotizacion");



?>