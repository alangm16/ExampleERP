<?php
// =============== RUTA DE SERVICIOS ==================

$entidad = "public/intermodal";

// =================== GET ALL IDIOMAS ====================
$get_intermodal_idiomas = new GetDBOperation("TBL_WEBSITE_SECCIONES");
$get_intermodal_idiomas->columns = ["IDIOMA"];
$get_intermodal_idiomas->where = ["ID_INSTANCIA" => $INSTANCIA];
$router->map('GET',"$entidad/idiomas/", function(){
    global $get_intermodal_idiomas, $database, $INSTANCIA;
    $response = $get_intermodal_idiomas -> execute();
    $get_idiomas = $database->query("SELECT DISTINCT IDIOMA FROM TBL_WEBSITE_SECCIONES WHERE ID_INSTANCIA = $INSTANCIA")->fetchAll();
    $response[idiomas] = $get_idiomas;
    print_r(json_encode($response));
}, $entidad."_get_intermodal_idiomas");

// =============== SEND MAIL  ==================

$router->map('POST', "$entidad/send-cotizacion/", function() {
    global $INSTANCIA, $mailjet, $mailjet_resources;

    $response = ["response"=>"success", "message" => "Se ha enviado correctamente el email"];
    $json = file_get_contents("php://input"); 
    $data = json_decode($json);


    $correo = $_REQUEST["correo"];
    $nombre = $_REQUEST["nombre"];
    $cd_origen = $_REQUEST["cd_origen"];
    $estado = $_REQUEST["edo_origen"];
    $compania= $_REQUEST["compania"];

    $additional_variables = [
        "name"=>$nombre,
        "origin"=>$cd_origen,
        "destiny"=>$estado,
        "cost"=>$compania,
    ];
    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' =>"noreplay@clevertechnology.com.mx",
                    'Name' => "JPC Intermodal"   
                ],
                'To' => [
                    [
                        'Email' => $correo,
                        'Name' => $nombre,
                    ]
                ],
                'TemplateID' => 4529884,
                'TemplateLanguage'=> true,
                'Subject' => "JPC Intermodal",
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
}, $entidad."_ardenes_sendcotizacion");

?>