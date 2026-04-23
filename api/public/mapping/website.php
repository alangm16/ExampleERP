<?php

// =============== SERVICIOS STANDARD ==================

	$entidad = "public/website";



// ================ GET SINGLE SITIO ================= 

	$get_single_sitio = new GetByDBOperation("TBL_WEBSITE_SITIOS");
	$get_single_sitio->columns = ["ID", "NOMBRE", "DOMINIO", "TEMPLATE", "LOGOTIPO_IMAGEN", 
											"LOGOTIPO_TEXTO", "LOGOTIPO_COLOR", "NAVBAR_COLOR", "PRIMARY_COLOR", "SECUNDARY_COLOR", 
											"TIENE_BLOG", "TIENE_ECOMMERCE", "TIENE_WEBINARS", "TIENE_CURSOS", "TIENE_BOLSA_TRABAJO", "LINK_HOME", "LINK_ARTICULO", "LINK_PRODUCTO", "LINK_CURSO"];
	$get_single_sitio->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/sitio/", function(){
		global $get_single_sitio;
		$response = $get_single_sitio->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_sitio");

	

// ================ UPDATE SECCIONES ================= 
	// $update = new UpdateDBOperation("TBL_WEBSITE_SECCIONES", ["VALOR"], "KEY");
	// $update->not_empty_constraint = ["VALOR"];
	// $router->map( 'PUT', "$entidad/", function(){
	// 	global $update;
	// 	print_r(json_encode($update->execute()));
	// }, $entidad."_update");


// ================ GET SECCIONES GROUP BY PAGINA ================= 
	$idiomaSel=$_REQUEST["idioma"];
	$idioma_usar= '';
	$idiomaSel == '' ? $idioma_usar = 'ESP' : $idioma_usar=$_REQUEST["idioma"];
	$getall = new GetGroupByDBOperation("TBL_WEBSITE_SECCIONES", "PAGINA");
	$getall->columns = ["TBL_WEBSITE_SECCIONES.ID", "PAGINA", "NOMBRE", "KEY", "VALOR", "TIPO", "AGRUPACION","IDIOMA"];
	$getall->join = ["[><]TBL_WEBSITE_TIPOS" => ["ID_TIPO" => "ID"]];
	$getall->where = ["AND"=>["ID_INSTANCIA"=>$INSTANCIA,"IDIOMA"=> $idioma_usar ], "ORDER"=>["AGRUPACION", "ORDEN", "ID"]];
	$router->map( 'GET', "$entidad/", function(){
		global $getall;
		$response = $getall->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all");


// ================ GET SECCIONES GROUP BY PAGINA CON FILTROS ================= 

$router->map('GET', "$entidad/secciones_nuevo/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $idiomaSel = isset($_REQUEST["idioma"]) ? $_REQUEST["idioma"] : '';
    $idioma_usar = $idiomaSel == '' ? 'ESP' : $idiomaSel;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $idioma_usar, &$secciones)
    {
        $secciones = $database->select("TBL_WEBSITE_SECCIONES",
                                        [
                                            "[><]TBL_WEBSITE_TIPOS" => ["ID_TIPO" => "ID"]
                                        ],
                                        [
                                            "TBL_WEBSITE_SECCIONES.ID",
                                            "PAGINA",
                                            "NOMBRE",
                                            "KEY",
                                            "VALOR",
                                            "TAMANO",
                                            "COLOR",
                                            "ACTIVO",
                                            "ARCHIVADO",
                                            "TIPO",
                                            "AGRUPACION",
                                            "IDIOMA"
                                        ],
                                        [
                                            "AND" => [
                                                "TBL_WEBSITE_SECCIONES.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_WEBSITE_SECCIONES.IDIOMA" => $idioma_usar,
                                                "TBL_WEBSITE_SECCIONES.ARCHIVADO" => 0,
                                                "TBL_WEBSITE_SECCIONES.ACTIVO" => 1
                                            ],
                                            "ORDER" => [
                                                "AGRUPACION" => "ASC",
                                                "ORDEN" => "ASC",
                                                "TBL_WEBSITE_SECCIONES.ID" => "ASC"
                                            ]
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

        $secciones_agrupadas = [];
        foreach($secciones as $seccion)
        {
            $pagina = $seccion["PAGINA"];
            if(!isset($secciones_agrupadas[$pagina]))
            {
                $secciones_agrupadas[$pagina] = [];
            }
            $secciones_agrupadas[$pagina][] = $seccion;
        }

        $secciones = $secciones_agrupadas;
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $secciones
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
                                    "RUTA_SERVICIO" => "GET::/secciones/",
                                    "UBICACION_ARCHIVO" => "website.php",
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
}, $entidad."_get_secciones_nuevo");


// ================ GET POPUP ================= 
	$getpopup = new GetByDBOperation("TBL_WEBSITE_POPUP");
	$getpopup->columns = ["TITULO", "SUBTITULO", "TEXTO", "BOTON_LINK", "BOTON_TEXTO", "IMAGEN", "ACTIVO", "ID"];
	$getpopup->where = ["ID_INSTANCIA"=>$INSTANCIA];
	$router->map( 'GET', "$entidad/popup/", function(  ){
		global $getpopup;
		
		$response = $getpopup->execute();
		print_r(json_encode($response));
	}, $entidad."_get_popup");


// ================ INSERT ESTADISTICA ================= 
	$insert_visita = new InsertDBOperation("TBL_WEBSITE_VISITAS", ["URL", "MOVIL_PC", "IP"]);
	$insert_visita->not_empty_constraint = ["URL", "MOVIL_PC", "IP"];
	$insert_visita->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/visita/", function(){
		global $insert_visita;
		// $response = $insert_visita->execute();
		$response = ["response"=>"success", "message"=>"Las estadísticas ahora se guardan vía OWA y Matomo"];
		print_r(json_encode($response));
	}, $entidad."_insert_visita");




// =============== SEND MAIL  ==================

$router->map('GET', "$entidad/sendmail/", function () {
    global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA, $USUARIO;

    $get_sitio_mail = new GetByDBOperation("TBL_WEBSITE_SITIOS");
    $get_sitio_mail->columns = ["ID", "NOMBRE", "DOMINIO", "EMAILS"];
    $get_sitio_mail->where = ["ID_INSTANCIA" => $INSTANCIA];
    $response = $get_sitio_mail->execute();
    $get_plantilla_correo = new GetByDBOperation("TBL_SUPERADMIN_INSTANCIA_CONFIG");
    $get_plantilla_correo->columns = ["VALUE"];
    $get_plantilla_correo->where = ["ID_INSTANCIA" => $INSTANCIA];
    $response2 = $get_plantilla_correo->execute();
    $plantilla = intval($response2["data"]["VALUE"]);
    $nombre = $_REQUEST["nombre"];
    $apellidos = $_REQUEST["apellidos"];
    $correo = $_REQUEST["correo"];
    $celular = $_REQUEST["celular"];
    $recaptcha = $_REQUEST["recaptcha"];
    $mensaje = $_REQUEST["mensaje"];
    $notas = $_REQUEST["notas"];
    $empresa = $_REQUEST["empresa"];
    $origen = $_REQUEST["origen"];

    if ($plantilla != 0) {
        $TemplateID = $plantilla;
    } else {
        $TemplateID = 4520761;
    }

    if ($response["data"]["EMAILS"] == "" || $response["data"]["EMAILS"] == "null" || is_null($response["data"]["EMAILS"])) {
        $response["response"] = "error";
        $response["message"] = "Tu correo no está configurado";
        print_r(json_encode($response));
    }

    if ($empresa != "") {
        $apellidos = $empresa;
    }

    $additional_variables = [
        "sitio" => $response["data"]["NOMBRE"],
        "name" => $nombre,
        "apellidos" => $apellidos,
        "mail" => $correo,
        "tel" => $celular,
        "mensaje" => $mensaje,
    ];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => "noreplay@clevercloud.mx",
                    'Name' => "Clever Cloud®️"
                ],
                'To' => [
                    [
                        'Email' => $response["data"]["EMAILS"],
                        'Name' => $response["data"]["NOMBRE"],
                    ]
                ],
                'Bcc' => [
                    [
                        'Email' => "polo.ruiz.theone@gmail.com",
                        'Name' => "Polo",
                    ]
                ],
                'TemplateID' => $TemplateID,
                'TemplateLanguage' => true,
                'Subject' => "Clever Cloud®️ - Tienes un mensaje desde el sitio web",
                'Variables' => $additional_variables
            ]
        ]
    ];

	$responseRecaptcha = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=6LeHq18aAAAAAC1-VJI7-05g6W5AMK06-fd0OLbO&response={$recaptcha}");
	$responseRecaptcha = json_decode($responseRecaptcha);
	
	if ((isset($recaptcha) && $responseRecaptcha->success == true && $responseRecaptcha->score > 0.5) || !isset($recaptcha)) {
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		$response["response"] = "ok";
		$response["message"] = "Correo enviado";
	
		if ($response["response"] == "ok") {
			if ($notas == "") {
				$notas = "Nos escribió a través del formulario de contacto del sitio";
			}
			$database->insert("TBL_WEBSITE_MENSAJES_CONTACTO", [
				"NOMBRE" => $nombre . " " . $apellidos,
				"EMAIL" => $correo,
				"TELEFONO" => $celular,
				"MENSAJE" => $mensaje,
				"ORIGEN" => $origen,
				"ID_INSTANCIA" => $INSTANCIA
			]);
		} else {
			$response["response"] = "error";
			$response["message"] = "No pudimos enviar tu mensaje";
			print_r(json_encode($response));
		}
	} else {
		$response["response"] = "error";
		$response["message"] = "Ocurrió un error al intentar validar el reCAPTCHA";
		print_r(json_encode($response));
		die();
	}
	
	print_r(json_encode($response));
}, $entidad . '_sendmail');


// ================ GET ALL INSTAGRAM ================= 

	$get_single_instagram = new GetDBOperation("TBL_WEBSITE_INSTAGRAM");
	$get_single_instagram->columns = ["ID", "INSTAGRAM_LINK"];
	$get_single_instagram->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/instagram/", function(){
		global $get_single_instagram;
		$response = $get_single_instagram->execute();
		// var_dump($response);
		for ($i=0; $i < count($response["data"]) ; $i++) { 
			// print($response["data"][$i]["INSTAGRAM_LINK"] . "\n");
			$instagram_response = file_get_contents("https://graph.facebook.com/v8.0/instagram_oembed?url=". $response["data"][$i]["INSTAGRAM_LINK"] . "&access_token=754242365389568|40464b620ac949a7bf111ad710873ad1", False);
			// var_dump($instagram_response);
			$instagram_img = json_decode($instagram_response)->thumbnail_url;
			$response["data"][$i]["INSTAGRAM_IMG"] = $instagram_img;
		}
		print_r(json_encode($response));
	}, $entidad."_get_single_instagram");


// ================ GET ALL YOUTUBE ================= 

	$get_all_youtube = new GetDBOperation("TBL_WEBSITE_YOUTUBE");
	$get_all_youtube->columns = ["ID", "LINK_VIDEO", "TITULO"];
	$get_all_youtube->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/youtube/", function(){
		global $get_all_youtube;
		$response = $get_all_youtube->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_youtube");

// ================ INSERT SUBSCRIPTORES ================= 
	$insert_subscriptor = new InsertDBOperation("TBL_WEBSITE_SUBSCRIPTORES", 
		["ID", "NOMBRE", "EMAIL", "NOTAS"]);
	$insert_subscriptor->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_subscriptor->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/subscriptor/", function(){
		global $insert_subscriptor;
		$response = $insert_subscriptor->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_subscriptor");

// ================ EMAIL TO USERS ================= 
	$router->map( 'GET', "$entidad/email_users/", function(){
        global $database, $mailjet, $mailjet_resources, $INSTANCIA;

	$get_sitio_mail = new GetByDBOperation("TBL_WEBSITE_SITIOS");
	$get_sitio_mail->columns = ["ID", "NOMBRE", "DOMINIO", "EMAILS"];
	$get_sitio_mail->where = ["ID_INSTANCIA" => $INSTANCIA];
	$response = $get_sitio_mail->execute();
    $nombre = $_REQUEST["nombre"];
	$correo = $_REQUEST["correo"];
	$celular = $_REQUEST["celular"];
	$mensaje = $_REQUEST["mensaje"];

	$additional_variables = [
		"sitio"=>$response["data"]["NOMBRE"],
		"name"=>$nombre,
		"mail"=>$correo,
		"tel"=>$celular,
		"mensaje"=>$mensaje
	];
        $body = [
            'Messages' => [
              [
                'From' => [
                  'Email' => "noreplay@clevertechnology.com.mx",
                  'Name' => "Clever Cloud"
                ],
                'To' => [
                  [
                    'Email' => $correo,
                    'Name' => $nombre
                  ]
                ],
                'TemplateID' => 2327272, // Id de template de bienvenida
                'TemplateLanguage' => true,
                'Subject' => "Bienvenido a Clever Cloud",
                'Variables' => $additional_variables
              ]
            ]
          ];

        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        // print_r(json_encode($email_result->getData()));
        

        if ($email_result->getData()["Messages"][0]["Status"] == "success" ) {
            $messageid = $email_result->getData()["Messages"][0]["To"][0]["MessageID"];
            $database->update("TBL_SUPERADMIN_USUARIOS", ["FLAG_MAIL_BIENVENIDA"=>1, "ID_MAILJET"=>$messageid], ["ID"=>$users[$i]["ID"]]);

        }

        $response = array("message"=>"Se envió mensaje", "response" =>"success"); 
        
         print_r(json_encode($response));

    }, $entidad."_email_users");

// ================ EMAIL BIENVENIDA =================
	$get_superadmin_configuracion_email = new GetDBOperation('TBL_SUPERADMIN_INSTANCIA_CONFIG');
	$get_superadmin_configuracion_email->columns = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY',
	'TBL_SUPERADMIN_INSTANCIA_CONFIG.VALUE', 'TBL_WEBSITE_SITIOS.NOMBRE', 'TBL_WEBSITE_SITIOS.EMAILS'];
	$get_superadmin_configuracion_email->join = ['[><]TBL_WEBSITE_SITIOS' => ['ID_INSTANCIA' => 'ID_INSTANCIA']];

	$router->map( 'POST', "$entidad/email_usuario_publico/", function(){
		global $database, $mailjet, $mailjet_resources, $INSTANCIA, $get_superadmin_configuracion_email;
		$response = ['response' => 'success'];
		
		$get_superadmin_configuracion_email->where = ['TBL_SUPERADMIN_INSTANCIA_CONFIG.ID_INSTANCIA' => $INSTANCIA,
		'TBL_SUPERADMIN_INSTANCIA_CONFIG.KEY' => 'MailjetTemplateId'];

		$data_template = $get_superadmin_configuracion_email->execute()['data'][0];
		$data_template['info'] = json_decode($data_template['VALUE'], true)[$_REQUEST['template']];
		
		if(is_null($data_template['info'])) {
			$response['response'] = 'error';
			$response['message'] = 'No se encontró el template en las configuraciones';
			print_r(json_encode($response));
			die();
		}
		// envio de email
		$json =	file_get_contents("php://input"); 
		$additional_variables = json_decode($json);

		$correo = $_REQUEST['correo'];

		$body = [
			'Messages' => [
				[
					'From' => [
						'Email' => 'noreplay@clevertechnology.com.mx',
						'Name' => $data_template['NOMBRE']
					],
					'To' => [
						[
							'Email' => $correo,
						]
					],
					'TemplateID' => $data_template['info']['template_id'],
					'TemplateLanguage' => true,
					'Subject' => $data_template['info']['asunto'],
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

	}, $entidad."_email_bienvenida");

// ================ ENVIO EMAILS NOTIFICACIONES FFL ===========
$router->map( 'POST', "$entidad/email_notificacion/ffl/", function(){
global $database, $mailjet, $mailjet_resources, $INSTANCIA;

$webinar = $_REQUEST["webinar"];
$notificacion = $_REQUEST["notificacion"];
$correos = $_REQUEST["correos"];
$asuntoEmail = $_REQUEST["asuntoEmail"];
//Se convierten email a array
$arrayEmails = explode(',',$correos);
$to = [];
foreach($arrayEmails as $email){
	//$to = [
	//	'Email' => $email
	//];
	//var_dump($email);

$additional_variables = [
	"NOMBRE_CURSO" => $webinar,
	"TEXTO_NOTIFICACION" => $notificacion
];
	$body = [
			'Messages' => [
			  [
							'From' => [
								  'Email' => "noreplay@clevertechnology.com.mx",
								  'Name' => "Sitio Food For Life"
							],
							'To' => [
									[
											 'Email' => $email,
											 'Name' => "Suscriptor Food for Life"
									]
							],
							'TemplateID' => 4527491,
							'TemplateLanguage' => true,
							'Subject' => $asuntoEmail,
							'Variables' => $additional_variables
						  ]
						]
	 ];

	$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

}	
	//print_r(json_encode($email_result->getData()));

	$response = array("message"=>"Se envió mensaje", "response" =>"success", "emails"=>$arrayEmails[0]); 
	
	print_r(json_encode($response));

}, $entidad."_email_notificacion_ffl");

// ================ GET ALL PRODUCTOS EN MENU ================= 
	$router->map( 'GET', "$entidad/menu/", function(){
		global $database, $INSTANCIA;
		$response = ['response' => 'success'];
		$response['data'] = $database->select(
			"TBL_WEBSITE_MENU",
			"*",
			[
				"ID_INSTANCIA"=>$INSTANCIA,
				"STATUS"=>1,
				"ORDER" => "ORDEN"
			]
		);
		$response['categorias'] = $database->select(
			"TBL_WEBSITE_MENU_CATEGORIAS",
			"*",
			["ID_INSTANCIA"=>$INSTANCIA]
		);
		echo json_encode($response);
	}, $entidad."getall_menu");
	// ================ GET CATEGORIAS MENU ================
		$router->map( 'GET', "$entidad/menu/categorias/", function(){
			global $INSTANCIA, $database;
			$response = $database->select("TBL_WEBSITE_CATEGORIAS_FOTOS", ["ID", "CATEGORIA"], ["ID_INSTANCIA"=>$INSTANCIA]);
			echo json_encode($response);
		}, $entidad."_get_menu_categorias");
	
	
// ================= GET FOTOS FILTRO ===================
	$router->map('GET', "$entidad/buscar_fotos/", function (){
		global $INSTANCIA, $database;
		$busqueda = $_REQUEST["busqueda"];
		if($busqueda == 0){
			$response = $database->query(
				"SELECT 
				*
				FROM
				TBL_WEBSITE_GALERIA_FOTOS
				WHERE ID_INSTANCIA  = :instancia",
				[":instancia" => $INSTANCIA])->fetchAll(PDO::FETCH_ASSOC);
		}else{
			$response = $database->query(
				"SELECT 
				*
				FROM
				TBL_WEBSITE_GALERIA_FOTOS
				WHERE ID_INSTANCIA  = :instancia AND ID_CATEGORIA = :busqueda",
				[":instancia" => $INSTANCIA,
				":busqueda" => $busqueda])->fetchAll(PDO::FETCH_ASSOC);
			}
			echo json_encode($response);
		/*global $database, $TOKEN, $INSTANCIA, $global_repopath;
		
		$busqueda = $_REQUEST["busqueda"];
		$busqueda = 'null';
		
		$response["data"] = $database->select("TBL_WEBSITE_GALERIA_FOTOS","*",Medoo::raw( "WHERE 
			TBL_WEBSITE_GALERIA_FOTOS.ID_INSTANCIA = $INSTANCIA 
			AND TBL_WEBSITE_GALERIA_FOTOS.ID_CATEGORIA = $busqueda
			ORDER BY TBL_WEBSITE_GALERIA_FOTOS.ORDEN" ));

			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
			}
			
		$response["last"] = $database->last();
		print_r(json_encode($response));*/
	}, $entidad."_buscar_fotos");

// ================= GET ALL FOTOS GALERIA BY INSTANCIA ========
$router->map( 'GET', "$entidad/galeria_sitio/", function(){
	global $database, $INSTANCIA;

	$response = [];
	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";

	$galeria = [];

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$galeria)
	{

		$galeria = $database->select("TBL_WEBSITE_GALERIA_FOTOS",
			"*",
			[
				"TBL_WEBSITE_GALERIA_FOTOS.ID_INSTANCIA" => $INSTANCIA,
				"ORDER" => ["ORDEN" => "ASC"],			
			]
		);

		$error_info = $database->error();
		if ($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		return true;
	}, true);

	// Verificar el valor de retorno de la función de acción
	if ($respuesta === true)
	{
		$response["response"] = "success";
		$response["message"] = "Se obtuvieron las imagenes de la galería de fotos.";		
		$response["data"] = $galeria;		
	}
	else
	{
		$response["response"] = "error";
		$response["title"] = "Error al obtener la galeria.";
		$response["message"] = ["Hubo un problema al intentar obtener la galeria de fotos: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];	
	}

	print_r(json_encode($response));
}, $entidad."_get_galeria_sitio");

// ================ INSERT SUBSCRIPTORES ================= 
	$insert_subscriptor_mail = new InsertDBOperation("TBL_WEBSITE_SUBSCRIPTORES", 
		["ID", "NOMBRE", "EMAIL", "NOTAS"]);
	$insert_subscriptor_mail->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_subscriptor_mail->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/subscriptor_mail/", function(){
		global $insert_subscriptor_mail,  $database, $mailjet, $mailjet_resources,$database, $INSTANCIA;
		$json =	file_get_contents("php://input");
		$data = json_decode($json, true);
	$get_sitio_mail = new GetByDBOperation("TBL_WEBSITE_SITIOS");
	$get_sitio_mail->columns = ["ID", "NOMBRE", "DOMINIO", "EMAILS"];
	$get_sitio_mail->where = ["ID_INSTANCIA" => $INSTANCIA];
	$response = $get_sitio_mail->execute();
	//$response["last"]=$database->last();
	//var_dump($response);
	$additional_variables = [
		"sitio"=>$response["data"]["NOMBRE"],
		"name"=>$data["NOMBRE"],
		"mail"=>$data["EMAIL"],
		"mensaje"=>"Se suscribió con las siguientes áreas de interes: ". $data["NOTAS"]
	];
        $body = [
            'Messages' => [
              [
                'From' => [
                  'Email' => "noreplay@clevertechnology.com.mx",
                  'Name' => "Clever Cloud"
                ],
                'To' => [
                  [
                    'Email' => $data["EMAIL"],
                    'Name' => $data["NOMBRE"]
                  ]
                ],
				'Bcc' => [
					[
						'Email' => $response["data"]["EMAILS"],
						'Name' => $response["data"]["NOMBRE"],
					]
				],
                'TemplateID' => 2327272, // Id de template de bienvenida
                'TemplateLanguage' => true,
                'Subject' => "Nuevo Suscriptor al Sitio",
                'Variables' => $additional_variables
              ]
            ]
          ];

        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        // print_r(json_encode($email_result->getData()));
        $response = array("message"=>"Se envió mensaje", "response" =>"success"); 
		$response = $insert_subscriptor_mail->execute();
		//$response["last"] = $database -> last();
		print_r(json_encode($response));
	}, $entidad."_insert_subscriptor_mail");


// ================ GET EDITORIALES "EL DESASTRE" FILTRADO ================= 

	$router->map( 'GET', "$entidad/productos/editoriales/filtrado/", function(){
		global $database, $INSTANCIA;
		$proveedor=$_REQUEST['proveedor'];
		$categoria='Librería';
		$status =$_REQUEST["status"];
		if($status =="activos"):
			$where="AND ACTIVO = 1";
		endif;
		if($status =="archivados"):
			$where="AND ACTIVO = 0";
		endif;
		if($status =="borradores"):
		    $where="AND BORRADOR = 1";
		endif;
		if($proveedor !="" ):
			$where=" AND JSON_EXTRACT(CARACTERISTICAS, '$.PROVEEDOR')= '$proveedor'";
		elseif($_REQUEST['cat'] == "Cafetería"):
			$categoria=$_REQUEST['cat'];
		endif;
		$response = ["response"=>"success", "message"=>"Datos obtenidos"];
		$response["data"] = $database->query("SELECT DISTINCT JSON_UNQUOTE(JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL')) AS 'NOMBRE' FROM TBL_INVENTARIO_PRODUCTOS WHERE ID_INSTANCIA = $INSTANCIA AND CARACTERISTICAS IS NOT NULL AND JSON_VALID(CARACTERISTICAS) AND JSON_EXTRACT(CARACTERISTICAS, '$.EDITORIAL') IS NOT NULL AND CATEGORIA = '$categoria' $where")->fetchAll();
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."get_inventario_productos_editoriales_filtrado");

	// ================ INSERT SUBSCRIPTORES IZAMAIZ ================= 
	$insert_subscriptor_izamaiz = new InsertDBOperation("TBL_WEBSITE_SUBSCRIPTORES", 
		["ID", "NOMBRE", "EMAIL", "NOTAS"]);
	$insert_subscriptor_izamaiz->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_subscriptor_izamaiz->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/subscriptor_izamaiz/", function(){
		global $insert_subscriptor_izamaiz,  $database, $mailjet, $mailjet_resources,$database, $INSTANCIA;
		$json =	file_get_contents("php://input");
		$data = json_decode($json, true);
	
	$get_izamaiz_mail = new GetByDBOperation("TBL_WEBSITE_SITIOS");
	$get_izamaiz_mail->columns = ["ID", "NOMBRE", "DOMINIO", "EMAILS"];
	$get_izamaiz_mail->where = ["ID_INSTANCIA" => $INSTANCIA];
	$response = $get_izamaiz_mail->execute();
	$additional_variables = [
		"sitio"=>$response["data"]["NOMBRE"],
		"name"=>$data["NOMBRE"],
		"mensaje"=>"¡Hola agradecemos tus suscripción al boletin informativo para recibir nuestras ultimas noticias¡(:"
	];
        $body = [
            'Messages' => [
              [
                'From' => [
                  'Email' => "noreplay@clevertechnology.com.mx",
                  'Name' => "Izamaiz"
                ],
                'To' => [
                  [
                    'Email' => $data["EMAIL"],
                    'Name' => $data["NOMBRE"]
                  ]
                ],
                'TemplateID' => 4019464, 
                'TemplateLanguage' => true,
                'Subject' => "Izamaiz - Noticias",
                'Variables' => $additional_variables
              ]
            ]
          ];

        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        $response = array("message"=>"Se envió mensaje", "response" =>"success"); 
		$response = $insert_subscriptor_izamaiz->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_subscriptor_izamaiz");


// ================Captcha Google Ardenes Cotizacion ================= 
$router->map( 'GET', "$entidad/captcha/verificar/", function(){
	global $get_cotizacion;
	define('CLAVE','6LdlAEohAAAAADFQyViUFpkrx_dSiSzNafG8iDvY');
	$token =  $_REQUEST["token"];
	$action = $_REQUEST['action'];
	$cu = curl_init();
	curl_setopt($cu, CURLOPT_URL,"https://www.google.com/recaptcha/api/siteverify");
	curl_setopt($cu, CURLOPT_POST,1);
	curl_setopt($cu, CURLOPT_POSTFIELDS, http_build_query(array('secret' => CLAVE,'response' => $token )));
	curl_setopt($cu, CURLOPT_RETURNTRANSFER,true);
	$response = curl_exec($cu);
	curl_close($cu);
	$datos = json_decode($response,true);
	if ($datos['success']==1 && $datos['score'] >=0.5) {
		if ($datos['action']== 'submit') {
			$datos[message] = "CAPTCHA VALIDO";
		}

	}else{
		$datos[message] = "ERES UN ROBOT";
	}
	print_r(json_encode($datos));
}, $entidad."_get_captcha");


// ==================== GET RECURSOS  ================
	$getall_recursos = new GetDBOperation("TBL_WEBSITE_RECURSOS");
	$getall_recursos -> columns = ["ID", "NOMBRE_DOCUMENTO"];
	$getall_recursos -> where = ["AND"=>["ID_INSTANCIA"=>$INSTANCIA, "ARCHIVADO"=>"0"]];
	$router->map( 'GET', "$entidad/recursos/", function(){
		global $getall_recursos;
		$response = $getall_recursos->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_recursos");

	// ================ GET SINGLE RECURSO ================= 
	$get_single_recurso = new GetByDBOperation("TBL_WEBSITE_RECURSOS");
	$get_single_recurso->columns = ["ARCHIVO","NOMBRE_DOCUMENTO"];
	$get_single_recurso->where = ["ID" => $_REQUEST["ID"]];
	$router->map( 'GET', "$entidad/recurso/", function(){
		global $get_single_recurso;
		$response = $get_single_recurso->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_recurso");

	// =================== GET ALL IDIOMAS WEBSITE ====================
	$get_website_idiomas = new GetDBOperation("TBL_WEBSITE_SECCIONES");
	$get_website_idiomas->columns = ["IDIOMA"];
	$get_website_idiomas->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map('GET',"$entidad/idiomas/", function(){
		global $get_website_idiomas, $database, $INSTANCIA;
		$response = $get_website_idiomas -> execute();
		$get_idiomas = $database->query("SELECT DISTINCT IDIOMA FROM TBL_WEBSITE_SECCIONES WHERE ID_INSTANCIA = $INSTANCIA")->fetchAll();
		$response[idiomas] = $get_idiomas;
		print_r(json_encode($response));
	}, $entidad."_get_website_idiomas");

// =============== SEND MAIL  ==================

$router->map('GET', "$entidad/sendmail_webinars/", function () {
    global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result, $INSTANCIA, $USUARIO;

    $get_sitio_mail = new GetByDBOperation("TBL_WEBSITE_SITIOS");
    $get_sitio_mail->columns = ["ID", "NOMBRE", "DOMINIO", "EMAILS"];
    $get_sitio_mail->where = ["ID_INSTANCIA" => $INSTANCIA];
    $response = $get_sitio_mail->execute();
    $get_plantilla_correo = new GetByDBOperation("TBL_SUPERADMIN_INSTANCIA_CONFIG");
    $get_plantilla_correo->columns = ["VALUE"];
    $get_plantilla_correo->where = ["ID_INSTANCIA" => $INSTANCIA];
    $response2 = $get_plantilla_correo->execute();
    $plantilla = intval($response2["data"]["VALUE"]);
    $nombre = $_REQUEST["nombre"];
    $apellidos = $_REQUEST["apellidos"];
    $correo = $_REQUEST["correo"];
    $celular = $_REQUEST["celular"];
    $recaptcha = $_REQUEST["recaptcha"];
    $mensaje = $_REQUEST["mensaje"];
    $notas = $_REQUEST["notas"];
    $empresa = $_REQUEST["empresa"];

    if ($plantilla != 0) {
        $TemplateID = $plantilla;
    } else {
        $TemplateID = 4520761;
    }

    if ($response["data"]["EMAILS"] == "" || $response["data"]["EMAILS"] == "null" || is_null($response["data"]["EMAILS"])) {
        $response["response"] = "error";
        $response["message"] = "Tu correo no está configurado";
        print_r(json_encode($response));
    }

    if ($empresa != "") {
        $apellidos = $empresa;
    }

    $additional_variables = [
        "sitio" => $response["data"]["NOMBRE"],
        "name" => $nombre,
        "apellidos" => $apellidos,
        "mail" => $correo,
        "tel" => $celular,
        "mensaje" => $mensaje,
    ];

    $body = [
        'Messages' => [
            [
                'From' => [
                    'Email' => "noreplay@clevercloud.mx",
                    'Name' => "Clever Cloud®️"
                ],
                'To' => [
                    [
                        'Email' => $response["data"]["EMAILS"],
                        'Name' => $response["data"]["NOMBRE"],
                    ]
                ],
                'Bcc' => [
                    [
                        'Email' => "polo.ruiz.theone@gmail.com",
                        'Name' => "Polo",
                    ]
                ],
                'TemplateID' => $TemplateID,
                'TemplateLanguage' => true,
                'Subject' => "Clever Cloud®️ - Registro a Webinar",
                'Variables' => $additional_variables
            ]
        ]
    ];

	$additional_variables_1 = [        
        "nombre_completo" => $nombre,
    ];

    $body1 = [
        'Messages' => [
            [
                'From' => [
                    'Email' => "noreplay@clevercloud.mx",
                    'Name' => "Clever Cloud®️"
                ],
                'To' => [
                    [
                        'Email' => $correo,
                        'Name' => $nombre,
                    ]
                ],
                'TemplateID' => 6449440,
                'TemplateLanguage' => true,
                'Subject' => "Clever Cloud®️ - Gracias por Inscribirte al Webinar",
                'Variables' => $additional_variables_1
            ]
        ]
    ];

	

	$responseRecaptcha = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=6LeHq18aAAAAAC1-VJI7-05g6W5AMK06-fd0OLbO&response={$recaptcha}");
	$responseRecaptcha = json_decode($responseRecaptcha);
	
	if ((isset($recaptcha) && $responseRecaptcha->success == true && $responseRecaptcha->score > 0.5) || !isset($recaptcha)) {
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

		$email_result1 = $mailjet->post($mailjet_resources::$Email, ['body' => $body1]);
		
		$response["response"] = "ok";
		$response["message"] = "Correo enviado";
	
		if ($response["response"] == "ok") {
			if ($notas == "") {
				$notas = "Nos escribió a través del formulario de contacto del sitio";
			}
			$database->insert("TBL_KUBOTIX_CRM_LEADS", [
				"NOMBRE" => $nombre . " " . $apellidos,
				"EMAIL" => $correo,
				"TELEFONO" => $celular,				
				"ID_INSTANCIA" => $INSTANCIA
			]);
		} else {
			$response["response"] = "error";
			$response["message"] = "No pudimos enviar tu mensaje";
			print_r(json_encode($response));
		}
	} else {
		$response["response"] = "error";
		$response["message"] = "Ocurrió un error al intentar validar el reCAPTCHA";
		print_r(json_encode($response));
		die();
	}
	
	print_r(json_encode($response));
}, $entidad . '_sendmail_webinars');

// ==================== GET CFDI SEGÚN REGIMEN FISCAL PARA FACTURACION ===================== 
$router->map( 'GET', "$entidad/get_limit_webinar/", function(){
    global $database, $INSTANCIA, $USUARIO;
        
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

	$data = [];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
		
		$data = $database->query("SELECT COUNT(*) FROM TBL_KUBOTIX_CRM_LEADS WHERE ID_INSTANCIA = $INSTANCIA")->fetchAll();

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }            
        return true;

    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["message"] = "Se obtuvieron los datos solicitados.";
        $response["data"] = $data;
    }

    else {
        $response["response"] = "error";
        $response["title"] = "Error al obtener la información del webinar solicitado.";
        $response["message"] = ["Hubo un problema al intentar obtener los detalles del webinar solicitado: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
          
    print_r(json_encode($response));
},$entidad."get_limit_webinar");

// PROYECTOS - GENERAL
// Obtener idioma actual
$current_language = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['language']) ? $_SESSION['language'] : 'es');

// ================ GET ALL PROYECTOS CON PERMALINK Y ORDEN ================= 
$router->map('GET', "$entidad/proyectos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $proyectos = null;
    $other_returns = [];

    $lang = isset($_REQUEST["lang"]) ? $_REQUEST["lang"] : 'es';
    $buscar_permalink = isset($_REQUEST["buscar_permalink"]) ? $_REQUEST["buscar_permalink"] : null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $lang, $buscar_permalink, &$proyectos, &$other_returns)
    {
        if (!in_array($lang, ['es', 'en'])) {
            $codigo_error = "NDC-000001 | Idioma no válido";
            $mensaje_error = "El idioma especificado no es válido. Solo se permiten 'es' y 'en'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Si se está buscando un permalink específico, usar lógica especial
        if ($buscar_permalink) {
            // Primero buscar el proyecto por permalink en cualquier idioma
            $proyecto_base = $database->get(
                "TBL_WEBSITE_PROYECTOS_TRAD",
                [
                    "[<]TBL_WEBSITE_PROYECTOS" => ["ID_PROYECTO" => "ID"]
                ],
                [
                    "TBL_WEBSITE_PROYECTOS.ID",
                    "TBL_WEBSITE_PROYECTOS_TRAD.ID_PROYECTO"
                ],
                [
                    "AND" => [
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                        "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK" => $buscar_permalink
                    ]
                ]
            );

            if ($proyecto_base) {
                $id_proyecto = $proyecto_base['ID'];
                
                // Buscar la traducción en el idioma solicitado
                $proyectos = $database->select(
                    "TBL_WEBSITE_PROYECTOS",
                    [
                        "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
                    ],
                    [
                        "TBL_WEBSITE_PROYECTOS.ID",
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA",
                        "TBL_WEBSITE_PROYECTOS.ID_COLECCION",
                        "TBL_WEBSITE_PROYECTOS.ID_PADRE",
                        "TBL_WEBSITE_PROYECTOS.IMAGEN",
                        "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN",
                        "TBL_WEBSITE_PROYECTOS.ENLACE",
                        "TBL_WEBSITE_PROYECTOS.ETIQUETAS",
                        "TBL_WEBSITE_PROYECTOS.STATUS",
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO",
                        "TBL_WEBSITE_PROYECTOS.ACTIVO",
                        "TBL_WEBSITE_PROYECTOS.ORDEN",
                        "TBL_WEBSITE_PROYECTOS.FECHA_CREACION",
                        "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                        "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                        "TBL_WEBSITE_PROYECTOS_TRAD.RESUMEN",
                        "TBL_WEBSITE_PROYECTOS_TRAD.DESCRIPCION",
                        "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                        "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA"
                    ],
                    [
                        "AND" => [
                            "TBL_WEBSITE_PROYECTOS.ID" => $id_proyecto,
                            "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang
                        ]
                    ]
                );

                // Si no tiene traducción en el idioma solicitado, usar la que se encuentra
                if (empty($proyectos)) {
                    $lang_alternativo = ($lang === 'es') ? 'en' : 'es';
                    
                    $proyectos = $database->select(
                        "TBL_WEBSITE_PROYECTOS",
                        [
                            "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
                        ],
                        [
                            "TBL_WEBSITE_PROYECTOS.ID",
                            "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA",
                            "TBL_WEBSITE_PROYECTOS.ID_COLECCION",
                            "TBL_WEBSITE_PROYECTOS.ID_PADRE",
                            "TBL_WEBSITE_PROYECTOS.IMAGEN",
                            "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN",
                            "TBL_WEBSITE_PROYECTOS.ENLACE",
                            "TBL_WEBSITE_PROYECTOS.ETIQUETAS",
                            "TBL_WEBSITE_PROYECTOS.STATUS",
                            "TBL_WEBSITE_PROYECTOS.ARCHIVADO",
                            "TBL_WEBSITE_PROYECTOS.ACTIVO",
                            "TBL_WEBSITE_PROYECTOS.ORDEN",
                            "TBL_WEBSITE_PROYECTOS.FECHA_CREACION",
                            "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                            "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                            "TBL_WEBSITE_PROYECTOS_TRAD.RESUMEN",
                            "TBL_WEBSITE_PROYECTOS_TRAD.DESCRIPCION",
                            "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                            "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA"
                        ],
                        [
                            "AND" => [
                                "TBL_WEBSITE_PROYECTOS.ID" => $id_proyecto,
                                "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang_alternativo
                            ]
                        ]
                    );
                    
                    if (!empty($proyectos)) {
                        $other_returns["fallback_language"] = $lang_alternativo;
                    }
                }
            }
        } else {
            // Lógica normal para obtener todos los proyectos
            // Primero intentar con el idioma solicitado
            $proyectos = $database->select(
                "TBL_WEBSITE_PROYECTOS",
                [
                    "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
                ],
                [
                    "TBL_WEBSITE_PROYECTOS.ID",
                    "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA",
                    "TBL_WEBSITE_PROYECTOS.ID_COLECCION",
                    "TBL_WEBSITE_PROYECTOS.ID_PADRE",
                    "TBL_WEBSITE_PROYECTOS.IMAGEN",
                    "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN",
                    "TBL_WEBSITE_PROYECTOS.ENLACE",
                    "TBL_WEBSITE_PROYECTOS.ETIQUETAS",
                    "TBL_WEBSITE_PROYECTOS.STATUS",
                    "TBL_WEBSITE_PROYECTOS.ARCHIVADO",
                    "TBL_WEBSITE_PROYECTOS.ACTIVO",
                    "TBL_WEBSITE_PROYECTOS.ORDEN",
                    "TBL_WEBSITE_PROYECTOS.FECHA_CREACION",
                    "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                    "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                    "TBL_WEBSITE_PROYECTOS_TRAD.RESUMEN",
                    "TBL_WEBSITE_PROYECTOS_TRAD.DESCRIPCION",
                    "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                    "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA"
                ],
                [
                    "AND" => [
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                        "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang,
                        "TBL_WEBSITE_PROYECTOS_TRAD.TITULO[!]" => null
                    ],
                    "ORDER" => ["TBL_WEBSITE_PROYECTOS.ORDEN" => "ASC"]
                ]
            );

            // Si no hay resultados, intentar con el idioma alternativo
            if (empty($proyectos)) {
                $lang_alternativo = ($lang === 'es') ? 'en' : 'es';
                
                $proyectos = $database->select(
                    "TBL_WEBSITE_PROYECTOS",
                    [
                        "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
                    ],
                    [
                        "TBL_WEBSITE_PROYECTOS.ID",
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA",
                        "TBL_WEBSITE_PROYECTOS.ID_COLECCION",
                        "TBL_WEBSITE_PROYECTOS.ID_PADRE",
                        "TBL_WEBSITE_PROYECTOS.IMAGEN",
                        "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN",
                        "TBL_WEBSITE_PROYECTOS.ENLACE",
                        "TBL_WEBSITE_PROYECTOS.ETIQUETAS",
                        "TBL_WEBSITE_PROYECTOS.STATUS",
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO",
                        "TBL_WEBSITE_PROYECTOS.ACTIVO",
                        "TBL_WEBSITE_PROYECTOS.ORDEN",
                        "TBL_WEBSITE_PROYECTOS.FECHA_CREACION",
                        "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                        "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                        "TBL_WEBSITE_PROYECTOS_TRAD.RESUMEN",
                        "TBL_WEBSITE_PROYECTOS_TRAD.DESCRIPCION",
                        "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                        "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA"
                    ],
                    [
                        "AND" => [
                            "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                            "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                            "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                            "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang_alternativo,
                            "TBL_WEBSITE_PROYECTOS_TRAD.TITULO[!]" => null
                        ],
                        "ORDER" => ["TBL_WEBSITE_PROYECTOS.ORDEN" => "ASC"]
                    ]
                );
                
                if (!empty($proyectos)) {
                    $other_returns["fallback_language"] = $lang_alternativo;
                }
            }
        }

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = count($proyectos);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos Obtenidos Correctamente!",
            "message" => "Se han obtenido los proyectos correctamente",
            "data" => $proyectos
        ];
        
        // Agregar información del idioma usado si fue fallback
        if (isset($other_returns["fallback_language"])) {
            $response["fallback_info"] = [
                "requested_language" => $lang,
                "used_language" => $other_returns["fallback_language"],
                "message" => "No se encontraron proyectos en '{$lang}', se muestran proyectos en '{$other_returns["fallback_language"]}'"
            ];
        }
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/proyectos/",
                    "UBICACION_ARCHIVO" => "website.php",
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
                "title" =>  "No Se Pudo Obtener La Información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No Se Pudo Obtener La Información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_proyectos");

// ================ GET ALL PROYECTOS CON PERMALINK Y ORDEN CICATRIZ ================= 
$router->map('GET', "$entidad/proyectos/cicatriz/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $proyectos = null;
    $other_returns = [];

    $lang = isset($_REQUEST["lang"]) ? $_REQUEST["lang"] : 'es';
    $buscar_permalink = isset($_REQUEST["buscar_permalink"]) ? $_REQUEST["buscar_permalink"] : null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $lang, $buscar_permalink, &$proyectos, &$other_returns)
    {
        if (!in_array($lang, ['es', 'en'])) {
            $codigo_error = "NDC-000001 | Idioma no válido";
            $mensaje_error = "El idioma especificado no es válido. Solo se permiten 'es' y 'en'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Si se está buscando un permalink específico, usar lógica especial
        if ($buscar_permalink) {
            // Primero buscar el proyecto por permalink en cualquier idioma
            $proyecto_base = $database->get(
                "TBL_WEBSITE_PROYECTOS_TRAD",
                [
                    "[<]TBL_WEBSITE_PROYECTOS" => ["ID_PROYECTO" => "ID"]
                ],
                [
                    "TBL_WEBSITE_PROYECTOS.ID",
                    "TBL_WEBSITE_PROYECTOS_TRAD.ID_PROYECTO"
                ],
                [
                    "AND" => [
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                        "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK" => $buscar_permalink
                    ]
                ]
            );

            if ($proyecto_base) {
                $id_proyecto = $proyecto_base['ID'];
                
                // Buscar la traducción en el idioma solicitado
                $proyectos = $database->select(
                    "TBL_WEBSITE_PROYECTOS",
                    [
                        "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
                    ],
                    [
                        "TBL_WEBSITE_PROYECTOS.ID",
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA",
                        "TBL_WEBSITE_PROYECTOS.ID_COLECCION",
                        "TBL_WEBSITE_PROYECTOS.ID_PADRE",
                        "TBL_WEBSITE_PROYECTOS.IMAGEN",
                        "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN",
                        "TBL_WEBSITE_PROYECTOS.ETIQUETAS",
                        "TBL_WEBSITE_PROYECTOS.STATUS",
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO",
                        "TBL_WEBSITE_PROYECTOS.ACTIVO",
                        "TBL_WEBSITE_PROYECTOS.ORDEN",
                        "TBL_WEBSITE_PROYECTOS.FECHA_CREACION",
                        "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                        "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                        "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                        "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA"
                    ],
                    [
                        "AND" => [
                            "TBL_WEBSITE_PROYECTOS.ID" => $id_proyecto,
                            "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang
                        ]
                    ]
                );

                // Si no tiene traducción en el idioma solicitado, usar la que se encuentra
                if (empty($proyectos)) {
                    $lang_alternativo = ($lang === 'es') ? 'en' : 'es';
                    
                    $proyectos = $database->select(
                        "TBL_WEBSITE_PROYECTOS",
                        [
                            "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
                        ],
                        [
                            "TBL_WEBSITE_PROYECTOS.ID",
                            "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA",
                            "TBL_WEBSITE_PROYECTOS.ID_COLECCION",
                            "TBL_WEBSITE_PROYECTOS.ID_PADRE",
                            "TBL_WEBSITE_PROYECTOS.IMAGEN",
                            "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN",
                            "TBL_WEBSITE_PROYECTOS.ETIQUETAS",
                            "TBL_WEBSITE_PROYECTOS.STATUS",
                            "TBL_WEBSITE_PROYECTOS.ARCHIVADO",
                            "TBL_WEBSITE_PROYECTOS.ACTIVO",
                            "TBL_WEBSITE_PROYECTOS.ORDEN",
                            "TBL_WEBSITE_PROYECTOS.FECHA_CREACION",
                            "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                            "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                            "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                            "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA"
                        ],
                        [
                            "AND" => [
                                "TBL_WEBSITE_PROYECTOS.ID" => $id_proyecto,
                                "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang_alternativo
                            ]
                        ]
                    );
                    
                    if (!empty($proyectos)) {
                        $other_returns["fallback_language"] = $lang_alternativo;
                    }
                }
            }
        } else {
            $todos_proyectos_base = $database->select(
                "TBL_WEBSITE_PROYECTOS",
                "*",
                [
                    "AND" => [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ACTIVO" => 1,
                        "ARCHIVADO" => 0
                    ],
                    "ORDER" => ["ORDEN" => "ASC"]
                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-000001 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $proyectos = [];
            $tiene_fallback = false;

            foreach ($todos_proyectos_base as $proyecto_base) {
                $traduccion = $database->get(
                    "TBL_WEBSITE_PROYECTOS_TRAD",
                    ["TITULO", "PERMALINK", "ID_IDIOMA"],
                    [
                        "AND" => [
                            "ID_PROYECTO" => $proyecto_base["ID"],
                            "ID_IDIOMA" => $lang,
                            "TITULO[!]" => null
                        ]
                    ]
                );

                if (!$traduccion) {
                    $traduccion = $database->get(
                        "TBL_WEBSITE_PROYECTOS_TRAD",
                        ["TITULO", "PERMALINK", "ID_IDIOMA"],
                        [
                            "AND" => [
                                "ID_PROYECTO" => $proyecto_base["ID"],
                                "ID_IDIOMA" => 'es',
                                "TITULO[!]" => null
                            ]
                        ]
                    );

                    if ($traduccion) {
                        $tiene_fallback = true;
                    }
                }

                if ($traduccion) {
                    $proyectos[] = array_merge($proyecto_base, [
                        "TITULO" => $traduccion["TITULO"],
                        "PERMALINK" => $traduccion["PERMALINK"],
                        "ID_IDIOMA" => $traduccion["ID_IDIOMA"]
                    ]);
                }
            }

            if ($tiene_fallback && $lang !== 'es') {
                $other_returns["fallback_language"] = 'es';
            }
        }

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = count($proyectos);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos Obtenidos Correctamente!",
            "message" => "Se han obtenido los proyectos correctamente",
            "data" => $proyectos
        ];
        
        // Agregar información del idioma usado si fue fallback
        if (isset($other_returns["fallback_language"])) {
            $response["fallback_info"] = [
                "requested_language" => $lang,
                "used_language" => $other_returns["fallback_language"],
                "message" => "No se encontraron proyectos en '{$lang}', se muestran proyectos en '{$other_returns["fallback_language"]}'"
            ];
        }
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/proyectos/",
                    "UBICACION_ARCHIVO" => "website.php",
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
                "title" =>  "No Se Pudo Obtener La Información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No Se Pudo Obtener La Información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_proyectos_cicatriz");


// ================ GET PROYECTO POR PERMALINK ================= 
$router->map('GET', "$entidad/permalink/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $proyecto = null;
    $other_returns = [];

    $permalink = $_REQUEST["permalink"] ?? null;
    $lang = $_REQUEST["lang"] ?? 'es';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $permalink, $lang, &$proyecto, &$other_returns)
    {
        if (!$permalink) {
            $codigo_error = "NDC-000002 | Falta parámetro";
            $mensaje_error = "No se ha proporcionado el permalink del proyecto";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!in_array($lang, ['es', 'en'])) {
            $codigo_error = "NDC-000001 | Idioma no válido";
            $mensaje_error = "El idioma especificado no es válido. Solo se permiten 'es' y 'en'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Primero intentar con el idioma solicitado
        $proyectos_result = $database->select(
            "TBL_WEBSITE_PROYECTOS",
            [
                "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
            ],
            [
                "TBL_WEBSITE_PROYECTOS.ID", 
                "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA", 
                "TBL_WEBSITE_PROYECTOS.ID_COLECCION", 
                "TBL_WEBSITE_PROYECTOS.ID_PADRE", 
                "TBL_WEBSITE_PROYECTOS.IMAGEN", 
                "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN", 
                "TBL_WEBSITE_PROYECTOS.ETIQUETAS", 
                "TBL_WEBSITE_PROYECTOS.STATUS", 
                "TBL_WEBSITE_PROYECTOS.ARCHIVADO", 
                "TBL_WEBSITE_PROYECTOS.ACTIVO", 
                "TBL_WEBSITE_PROYECTOS.ORDEN",
                "TBL_WEBSITE_PROYECTOS.FECHA_CREACION", 
                "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK"
            ],
            [
                "AND" => [
                    "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK" => $permalink,
                    "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                    "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                    "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang
                ]
            ]
        );

        // Si no encuentra, buscar el proyecto por permalink en cualquier idioma
        if (empty($proyectos_result)) {
            // Primero encontrar el ID del proyecto
            $proyecto_base = $database->get(
                "TBL_WEBSITE_PROYECTOS_TRAD",
                [
                    "[<]TBL_WEBSITE_PROYECTOS" => ["ID_PROYECTO" => "ID"]
                ],
                [
                    "TBL_WEBSITE_PROYECTOS.ID"
                ],
                [
                    "AND" => [
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                        "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK" => $permalink
                    ]
                ]
            );

            if ($proyecto_base) {
                $lang_alternativo = ($lang === 'es') ? 'en' : 'es';
                
                $proyectos_result = $database->select(
                    "TBL_WEBSITE_PROYECTOS",
                    [
                        "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
                    ],
                    [
                        "TBL_WEBSITE_PROYECTOS.ID", 
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA", 
                        "TBL_WEBSITE_PROYECTOS.ID_COLECCION", 
                        "TBL_WEBSITE_PROYECTOS.ID_PADRE", 
                        "TBL_WEBSITE_PROYECTOS.IMAGEN", 
                        "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN", 
                        "TBL_WEBSITE_PROYECTOS.ETIQUETAS", 
                        "TBL_WEBSITE_PROYECTOS.STATUS", 
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO", 
                        "TBL_WEBSITE_PROYECTOS.ACTIVO", 
                        "TBL_WEBSITE_PROYECTOS.ORDEN",
                        "TBL_WEBSITE_PROYECTOS.FECHA_CREACION", 
                        "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                        "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                        "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK"
                    ],
                    [
                        "AND" => [
                            "TBL_WEBSITE_PROYECTOS.ID" => $proyecto_base['ID'],
                            "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang_alternativo
                        ]
                    ]
                );
                
                if (!empty($proyectos_result)) {
                    $other_returns["fallback_language"] = $lang_alternativo;
                }
            }
        }

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000002 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if (empty($proyectos_result)) {
            $codigo_error = "NDC-000003 | Proyecto no encontrado";
            $mensaje_error = "No se encontró el proyecto con el permalink especificado";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $proyecto = $proyectos_result[0];
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos Obtenidos Correctamente!",
            "message" => "Se ha obtenido el proyecto correctamente",
            "data" => $proyecto
        ];
        
        // Agregar información del idioma usado si fue fallback
        if (isset($other_returns["fallback_language"])) {
            $response["fallback_info"] = [
                "requested_language" => $lang,
                "used_language" => $other_returns["fallback_language"],
                "message" => "No se encontraron datos en '{$lang}', se muestran datos en '{$other_returns["fallback_language"]}'"
            ];
        }
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/permalink/",
                    "UBICACION_ARCHIVO" => "website.php",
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
                "title" =>  "No Se Pudo Obtener La Información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No Se Pudo Obtener La Información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador or soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_proyecto_by_permalink");

// ================ ACTUALIZAR ORDEN DE PROYECTOS ================= 
$router->map('PUT', "$entidad/actualizar-orden/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $other_returns = [];

    $json_objeto = file_get_contents("php://input");
    $update_orden = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_orden, &$other_returns)
    {
        if (!$update_orden || !isset($update_orden['proyectos'])) {
            $codigo_error = "NDC-000004 | Datos de orden no válidos";
            $mensaje_error = "No se han proporcionado los datos de orden de los proyectos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!is_array($update_orden['proyectos']) || empty($update_orden['proyectos'])) {
            $codigo_error = "NDC-000005 | Array de proyectos vacío";
            $mensaje_error = "El array de proyectos está vacío o no es válido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $database->pdo->beginTransaction();
        $proyectos_actualizados = 0;

        foreach ($update_orden['proyectos'] as $proyecto) {
            if (!isset($proyecto['id']) || !isset($proyecto['orden'])) {
                $codigo_error = "NDC-000006 | Estructura de proyecto inválida";
                $mensaje_error = "Cada proyecto debe tener 'id' y 'orden'";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                $database->pdo->rollback();
                return false;
            }

            $existe = $database->has("TBL_WEBSITE_PROYECTOS",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "ACTIVO" => 1,
                    "ID" => $proyecto['id']
                ]
            );

            if (!$existe) {
                $codigo_error = "NDC-000003 | Proyecto no encontrado";
                $mensaje_error = "No existe un proyecto con ID: " . $proyecto['id'];
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                $database->pdo->rollback();
                return false;
            }

            $updated = $database->update(
                "TBL_WEBSITE_PROYECTOS",
                ["ORDEN" => $proyecto['orden']],
                [
                    "AND" => [
                        "ID" => $proyecto['id'],
                        "ID_INSTANCIA" => $INSTANCIA
                    ]
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDC-000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                $database->pdo->rollback();
                return false;
            }

            $proyectos_actualizados++;
        }

        $database->pdo->commit();
        $other_returns["count"] = $proyectos_actualizados;
        $other_returns["updated"] = $update_orden['proyectos'];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Orden Actualizado Correctamente!",
            "message" => "Se ha(n) actualizado " . $other_returns["count"] . " proyecto(s)",
            "data" => $other_returns
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "PUT::/actualizar-orden/",
                    "UBICACION_ARCHIVO" => "website.php",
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
                "title" =>  "No Se Pudo Actualizar El Orden",
                "message" => "No se pudo actualizar el orden <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No Se Pudo Actualizar El Orden",
                "message" => "No se pudo actualizar el orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_actualizar_orden_proyectos");
// ================ GET SINGLE PROYECTO CON PERMALINK ================= 

$router->map('GET', "$entidad/proyecto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $proyecto = null;
    $other_returns = [];

    $id_proyecto = $_REQUEST["id"] ?? null;
    $lang = $_REQUEST["lang"] ?? 'es';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_proyecto, $lang, &$proyecto, &$other_returns)
    {
        if (!$id_proyecto) {
            $codigo_error = "NDC-000002 | Falta parámetro";
            $mensaje_error = "No se ha proporcionado el ID del proyecto";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!in_array($lang, ['es', 'en'])) {
            $codigo_error = "NDC-000001 | Idioma no válido";
            $mensaje_error = "El idioma especificado no es válido. Solo se permiten 'es' y 'en'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Primero intentar con el idioma solicitado
        $proyectos_result = $database->select(
            "TBL_WEBSITE_PROYECTOS",
            [
                "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
            ],
            [
                "TBL_WEBSITE_PROYECTOS.ID",
                "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA",
                "TBL_WEBSITE_PROYECTOS.ID_COLECCION",
                "TBL_WEBSITE_PROYECTOS.ID_PADRE",
                "TBL_WEBSITE_PROYECTOS.IMAGEN",
                "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN",
                "TBL_WEBSITE_PROYECTOS.ETIQUETAS",
                "TBL_WEBSITE_PROYECTOS.STATUS",
                "TBL_WEBSITE_PROYECTOS.ARCHIVADO",
                "TBL_WEBSITE_PROYECTOS.ACTIVO",
                "TBL_WEBSITE_PROYECTOS.ORDEN",
                "TBL_WEBSITE_PROYECTOS.FECHA_CREACION",
                "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                "TBL_WEBSITE_PROYECTOS_TRAD.RESUMEN",
                "TBL_WEBSITE_PROYECTOS_TRAD.DESCRIPCION",
                "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA"
            ],
            [
                "AND" => [
                    "TBL_WEBSITE_PROYECTOS.ID" => $id_proyecto,
                    "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                    "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                    "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang
                ]
            ]
        );

        // Si no encuentra, buscar en idioma alternativo
        if (empty($proyectos_result)) {
            $lang_alternativo = ($lang === 'es') ? 'en' : 'es';
            
            $proyectos_result = $database->select(
                "TBL_WEBSITE_PROYECTOS",
                [
                    "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
                ],
                [
                    "TBL_WEBSITE_PROYECTOS.ID", 
                    "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA", 
                    "TBL_WEBSITE_PROYECTOS.ID_COLECCION", 
                    "TBL_WEBSITE_PROYECTOS.ID_PADRE", 
                    "TBL_WEBSITE_PROYECTOS.IMAGEN", 
                    "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN", 
                    "TBL_WEBSITE_PROYECTOS.ETIQUETAS", 
                    "TBL_WEBSITE_PROYECTOS.STATUS", 
                    "TBL_WEBSITE_PROYECTOS.ARCHIVADO", 
                    "TBL_WEBSITE_PROYECTOS.ACTIVO", 
                    "TBL_WEBSITE_PROYECTOS.ORDEN",
                    "TBL_WEBSITE_PROYECTOS.FECHA_CREACION", 
                    "TBL_WEBSITE_PROYECTOS.FECHA_ACTUALIZACION",
                    "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                    "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                    "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA"
                ],
                [
                    "AND" => [
                        "TBL_WEBSITE_PROYECTOS.ID" => $id_proyecto,
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                        "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang_alternativo
                    ]
                ]
            );
            
            if (!empty($proyectos_result)) {
                $other_returns["fallback_language"] = $lang_alternativo;
            }
        }

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000004 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if (empty($proyectos_result)) {
            $codigo_error = "NDC-000003 | Proyecto no encontrado";
            $mensaje_error = "No se encontró el proyecto especificado";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $proyecto = $proyectos_result[0];
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos Obtenidos Correctamente!",
            "message" => "Se ha obtenido el proyecto correctamente",
            "data" => $proyecto
        ];
        
        // Agregar información del idioma usado si fue fallback
        if (isset($other_returns["fallback_language"])) {
            $response["fallback_info"] = [
                "requested_language" => $lang,
                "used_language" => $other_returns["fallback_language"],
                "message" => "No se encontraron datos en '{$lang}', se muestran datos en '{$other_returns["fallback_language"]}'"
            ];
        }
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/proyecto/",
                    "UBICACION_ARCHIVO" => "website.php",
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
                "title" =>  "No Se Pudo Obtener La Información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No Se Pudo Obtener La Información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_proyecto");


// ================ GET SECCIONES DE PROYECTO CON TRADUCCIÓN ================
$router->map('GET', "$entidad/secciones/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $secciones = null;
    $other_returns = [];

    $proyecto_id = $_REQUEST["proyecto_id"] ?? null;
    $lang = $_REQUEST["lang"] ?? 'es';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $proyecto_id, $lang, &$secciones, &$other_returns)
    {
        if (!$proyecto_id) {
            $codigo_error = "NDC-000002 | Falta parámetro";
            $mensaje_error = "No se ha proporcionado el ID del proyecto";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if (!in_array($lang, ['es', 'en'])) {
            $codigo_error = "NDC-000001 | Idioma no válido";
            $mensaje_error = "El idioma especificado no es válido. Solo se permiten 'es' y 'en'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $proyecto_existe = $database->has("TBL_WEBSITE_PROYECTOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ACTIVO" => 1,
                "ID" => $proyecto_id
            ]
        );

        if (!$proyecto_existe) {
            $codigo_error = "NDC-000003 | Proyecto no encontrado";
            $mensaje_error = "No existe un proyecto con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener TODAS las secciones del proyecto (solo en español)
        $todas_las_secciones = $database->select(
            "TBL_WEBSITE_PROYECTOS_SECCIONES",
            [
                "[>]TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD" => ["ID" => "ID_SECCION"]
            ],
            [
                "TBL_WEBSITE_PROYECTOS_SECCIONES.ID",
                "TBL_WEBSITE_PROYECTOS_SECCIONES.ID_PROYECTO",
                "TBL_WEBSITE_PROYECTOS_SECCIONES.TIPO",
                "TBL_WEBSITE_PROYECTOS_SECCIONES.ACTIVO",
                "TBL_WEBSITE_PROYECTOS_SECCIONES.ORDEN",
                "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VALUE",
                "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VALUE_MOBILE",
                "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.TITULO",
                "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.PREVIEW",
                "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VIDEO_MOBILE",
                "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ID_IDIOMA",
                "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ENLACE"
            ],
            [
                "AND" => [
                    "TBL_WEBSITE_PROYECTOS_SECCIONES.ID_PROYECTO" => $proyecto_id,
                    "TBL_WEBSITE_PROYECTOS_SECCIONES.ACTIVO" => 1,
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ID_IDIOMA" => 'es'
                ],
                "ORDER" => ["TBL_WEBSITE_PROYECTOS_SECCIONES.ORDEN" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDC-000005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if (empty($todas_las_secciones)) {
            $codigo_error = "NDC-000004 | Sin resultados";
            $mensaje_error = "No hay secciones disponibles para este proyecto.";
            $tipo_error = "DATOS NO DISPONIBLES";
            return false;
        }

        $secciones_result = [];
        $tiene_fallback = false;

        foreach ($todas_las_secciones as $seccion_es) {
            $traduccion = $database->get(
                "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD",
                ["TITULO", "VALUE", "VALUE_MOBILE", "PREVIEW", "VIDEO_MOBILE", "ENLACE", "ID_IDIOMA"],
                [
                    "AND" => [
                        "ID_SECCION" => $seccion_es["ID"],
                        "ID_IDIOMA" => $lang
                    ]
                ]
            );

            if (!$traduccion) {
                $traduccion = $database->get(
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD",
                    ["TITULO", "VALUE", "VALUE_MOBILE", "PREVIEW", "VIDEO_MOBILE", "ENLACE", "ID_IDIOMA"],
                    [
                        "AND" => [
                            "ID_SECCION" => $seccion_es["ID"],
                            "ID_IDIOMA" => 'es'
                        ]
                    ]
                );

                if ($traduccion && $lang !== 'es') {
                    $tiene_fallback = true;
                }
            }

            if ($traduccion) {
                $secciones_result[] = array_merge([
                    "ID" => $seccion_es["ID"],
                    "ID_PROYECTO" => $seccion_es["ID_PROYECTO"],
                    "TIPO" => $seccion_es["TIPO"],
                    "ACTIVO" => $seccion_es["ACTIVO"],
                    "ORDEN" => $seccion_es["ORDEN"]
                ], [
                    "TITULO" => $traduccion["TITULO"],
                    "VALUE" => $traduccion["VALUE"],
                    "VALUE_MOBILE" => $traduccion["VALUE_MOBILE"],
                    "PREVIEW" => $traduccion["PREVIEW"],
                    "VIDEO_MOBILE" => $traduccion["VIDEO_MOBILE"],
                    "ENLACE" => $traduccion["ENLACE"],
                    "ID_IDIOMA" => $traduccion["ID_IDIOMA"]
                ]);
            }
        }

        if ($tiene_fallback) {
            $other_returns["fallback_language"] = 'es';
        }

        // Agrupar en bloques de 3
        $bloques = [];
        $bloque_actual = [];
        
        foreach ($secciones_result as $seccion) {
            $bloque_actual[] = $seccion;
            
            if (count($bloque_actual) == 3) {
                $bloques[] = $bloque_actual;
                $bloque_actual = [];
            }
        }
        
        if (!empty($bloque_actual)) {
            $bloques[] = $bloque_actual;
        }

        $secciones = $bloques;
        $other_returns["count"] = count($secciones_result);
        $other_returns["bloques_count"] = count($bloques);

        return true;
    }, true);

    if(!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos Obtenidos Correctamente!",
            "message" => "Se han obtenido las secciones correctamente",
            "data" => $secciones
        ];

        if (isset($other_returns["fallback_language"])) {
            $response["fallback_info"] = [
                "requested_language" => $lang,
                "used_language" => $other_returns["fallback_language"],
                "message" => "Algunas secciones no tienen traducción en '{$lang}', se muestran en '{$other_returns["fallback_language"]}'"
            ];
        }
    }
    else {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/secciones/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        },true);

        if($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "Sin Resultados",
                "message" => $mensaje_error
            ];
        }
        else {
            $response = [
                "response" => "error",
                "title" => "No Se Pudo Obtener Las Secciones",
                "message" => "No se pudo obtener las secciones. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_secciones_proyecto");


// ================ GET CARRUSEL BANNERS POR ID_CARRUSEL ================= 

	$router->map('GET', "$entidad/get_carrusel_banners_by_carrusel_id/[i:id_carrusel]", function($id_carrusel) {
		global $database, $INSTANCIA, $USUARIO;
		//VARIABLES
		$codigo_error = "";
		$mensaje_error = "";
		$tipo_error = "";
		$lista_banners = [];
		
		// ACTION
		$respuesta = $database->action(function($database) use (&$lista_banners, $id_carrusel, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) {
			// CONSULTA PRINCIPAL
			$lista_banners = $database->query("SELECT
												TBL_WEBSITE_CARRUSEL_BANNERS.*
											FROM
												TBL_WEBSITE_CARRUSEL_BANNERS
											INNER JOIN
												TBL_WEBSITE_CARRUSELES
												ON TBL_WEBSITE_CARRUSEL_BANNERS.ID_CARRUSEL = TBL_WEBSITE_CARRUSELES.ID
											WHERE
												TBL_WEBSITE_CARRUSEL_BANNERS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " AND
												TBL_WEBSITE_CARRUSEL_BANNERS.ID_CARRUSEL = " . $database->quote($id_carrusel) . " AND
												TBL_WEBSITE_CARRUSEL_BANNERS.ESTATUS = 0 AND
												TBL_WEBSITE_CARRUSEL_BANNERS.ARCHIVADO = 0 AND
												TBL_WEBSITE_CARRUSELES.ESTATUS = 0 AND
												TBL_WEBSITE_CARRUSELES.ARCHIVADO = 0
											ORDER BY
												TBL_WEBSITE_CARRUSEL_BANNERS.ORDEN ASC
			")->fetchAll(PDO::FETCH_ASSOC);

			$error_info = $database->error();
			if ($error_info[2]) {
				$codigo_error = "BDS-000015 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			return true;
		}, true);

		if (!$mensaje_error) {
			$response = [
				"response" => "success",
				"title" => "Banners del carrusel",
				"message" => "Banners obtenidos correctamente",
				"data" => $lista_banners,
				"TOTAL_REGISTROS" => count($lista_banners),
			];
		} 
		else {
			// LOG DE ERRORES
			$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
				$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
					"ID_INSTANCIA" => $INSTANCIA,
					"TIPO" => $tipo_error,
					"CODIGO" => $codigo_error,
					"DESCRIPCION" => $mensaje_error,
					"RUTA_SERVICIO" => "GET::/get_carrusel_banners_by_carrusel_id/$id_carrusel",
					"UBICACION_ARCHIVO" => "website.php",
					"USUARIO_INCIDENCIA" => $USUARIO,
				]);
				if ($database->error()[2]) return false;
				$id_error = $database->id();
				return true;
			}, true);

			if (!$respuesta_log_errores) {
				$response = [
					"response" => "error",
					"title" => "Error al obtener los banners",
					"message" => "No se pudo obtener la lista de banners debido a un error interno<br><br>
								<b> Contacte a su administrador y facilite el número de seguimiento: 
								<span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
				];
			} 
			else {
				$response = [
					"response" => "error",
					"title" => "Error al obtener los banners",
					"message" => "Error interno<br><b>CODIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b>"
				];
			}
		}
		print_r(json_encode($response));
	}, $entidad . "_get_carrusel_banners_by_carrusel_id");

// ================ GET PROYECTOS CON "directors" EN etiqueta ================= 
$router->map('GET', "$entidad/proyectos/directors", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $proyectos = null;
    $other_returns = [];

    $lang = isset($_REQUEST["lang"]) ? $_REQUEST["lang"] : 'es';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $lang, &$proyectos, &$other_returns)
    {
        if (!in_array($lang, ['es', 'en'])) {
            $codigo_error = "NDC-000001 | Idioma no válido";
            $mensaje_error = "El idioma especificado no es válido. Solo se permiten 'es' y 'en'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $todos_proyectos_base = $database->select(
            "TBL_WEBSITE_PROYECTOS",
            "*",
            [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ACTIVO" => 1,
                    "ARCHIVADO" => 0,
                    "ETIQUETAS[~]" => "%directors%"
                ],
                "ORDER" => ["ORDEN" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (empty($todos_proyectos_base)) {
            $codigo_error = "NDC-000005 | Sin resultados";
            $mensaje_error = "No hay directores disponibles.";
            $tipo_error = "VALIDACIÓN DE DATOS";
            return false;
        }

        $proyectos = [];
        $tiene_fallback = false;

        foreach ($todos_proyectos_base as $proyecto_base) {
            $traduccion = $database->get(
                "TBL_WEBSITE_PROYECTOS_TRAD",
                ["TITULO", "PERMALINK", "RESUMEN", "DESCRIPCION", "AUTOR", "ID_IDIOMA"],
                [
                    "AND" => [
                        "ID_PROYECTO" => $proyecto_base["ID"],
                        "ID_IDIOMA" => $lang,
                        "TITULO[!]" => null
                    ]
                ]
            );

            if (!$traduccion) {
                $traduccion = $database->get(
                    "TBL_WEBSITE_PROYECTOS_TRAD",
                    ["TITULO", "PERMALINK", "RESUMEN", "DESCRIPCION", "AUTOR", "ID_IDIOMA"],
                    [
                        "AND" => [
                            "ID_PROYECTO" => $proyecto_base["ID"],
                            "ID_IDIOMA" => 'es',
                            "TITULO[!]" => null
                        ]
                    ]
                );

                if ($traduccion) {
                    $tiene_fallback = true;
                }
            }

            if ($traduccion) {
                $proyectos[] = array_merge($proyecto_base, [
                    "TITULO" => $traduccion["TITULO"],
                    "PERMALINK" => $traduccion["PERMALINK"],
                    "RESUMEN" => $traduccion["RESUMEN"],
                    "DESCRIPCION" => $traduccion["DESCRIPCION"],
                    "AUTOR" => $traduccion["AUTOR"],
                    "ID_IDIOMA" => $traduccion["ID_IDIOMA"]
                ]);
            }
        }

        if ($tiene_fallback && $lang !== 'es') {
            $other_returns["fallback_language"] = 'es';
        }

        $other_returns["count"] = count($proyectos);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos Obtenidos Correctamente!",
            "message" => "Se han obtenido todos los directores",
            "data" => $proyectos
        ];

        if (isset($other_returns["fallback_language"])) {
            $response["fallback_info"] = [
                "requested_language" => $lang,
                "used_language" => $other_returns["fallback_language"],
                "message" => "Algunos directores no tienen traducción en '{$lang}', se muestran en '{$other_returns["fallback_language"]}'"
            ];
        }
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/proyectos/directors/",
                    "UBICACION_ARCHIVO" => "website.php",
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
                "title" =>  "No Se Encontraron Directores",
                "message" => $mensaje_error . "<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No Se Encontraron Directores",
                "message" => $mensaje_error . "<br> CODIGO: <b>".$codigo_error."</b>"
            ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_get_proyectos_directors");

// ================ GET PROYECTOS CON "UMBRAL" EN etiqueta ================= 
$router->map('GET', "$entidad/proyectos/umbral", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $proyectos = null;
    $other_returns = [];

    $lang = isset($_REQUEST["lang"]) ? $_REQUEST["lang"] : 'es';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $lang, &$proyectos, &$other_returns)
    {
        if (!in_array($lang, ['es', 'en'])) {
            $codigo_error = "NDC-000001 | Idioma no válido";
            $mensaje_error = "El idioma especificado no es válido. Solo se permiten 'es' y 'en'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $todos_proyectos_base = $database->select(
            "TBL_WEBSITE_PROYECTOS",
            "*",
            [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ACTIVO" => 1,
                    "ARCHIVADO" => 0,
                    "ETIQUETAS[~]" => "%umbral%"
                ],
                "ORDER" => ["ORDEN" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (empty($todos_proyectos_base)) {
            $codigo_error = "NDC-000005 | Sin resultados";
            $mensaje_error = "No hay elementos disponibles.";
            $tipo_error = "VALIDACIÓN DE DATOS";
            return false;
        }

        $proyectos = [];
        $tiene_fallback = false;

        foreach ($todos_proyectos_base as $proyecto_base) {
            $traduccion = $database->get(
                "TBL_WEBSITE_PROYECTOS_TRAD",
                ["TITULO", "PERMALINK", "RESUMEN", "DESCRIPCION", "AUTOR", "ID_IDIOMA"],
                [
                    "AND" => [
                        "ID_PROYECTO" => $proyecto_base["ID"],
                        "ID_IDIOMA" => $lang,
                        "TITULO[!]" => null
                    ]
                ]
            );

            if (!$traduccion) {
                $traduccion = $database->get(
                    "TBL_WEBSITE_PROYECTOS_TRAD",
                    ["TITULO", "PERMALINK", "RESUMEN", "DESCRIPCION", "AUTOR", "ID_IDIOMA"],
                    [
                        "AND" => [
                            "ID_PROYECTO" => $proyecto_base["ID"],
                            "ID_IDIOMA" => 'es',
                            "TITULO[!]" => null
                        ]
                    ]
                );

                if ($traduccion) {
                    $tiene_fallback = true;
                }
            }

            if ($traduccion) {
                $proyectos[] = array_merge($proyecto_base, [
                    "TITULO" => $traduccion["TITULO"],
                    "PERMALINK" => $traduccion["PERMALINK"],
                    "RESUMEN" => $traduccion["RESUMEN"],
                    "DESCRIPCION" => $traduccion["DESCRIPCION"],
                    "AUTOR" => $traduccion["AUTOR"],
                    "ID_IDIOMA" => $traduccion["ID_IDIOMA"]
                ]);
            }
        }

        if ($tiene_fallback && $lang !== 'es') {
            $other_returns["fallback_language"] = 'es';
        }

        $other_returns["count"] = count($proyectos);
        return true;
    }, true);

    if(!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos Obtenidos Correctamente!",
            "message" => "Se han obtenido los proyectos con 'umbral' en las etiquetas",
            "data" => $proyectos
        ];

        if (isset($other_returns["fallback_language"])) {
            $response["fallback_info"] = [
                "requested_language" => $lang,
                "used_language" => $other_returns["fallback_language"],
                "message" => "Algunos proyectos no tienen traducción en '{$lang}', se muestran en '{$other_returns["fallback_language"]}'"
            ];
        }
    }
    else {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/proyectos/umbral/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        },true);

        if($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "Sin Resultados",
                "message" => $mensaje_error
            ];
        }
        else {
            $response = [
                "response" => "error",
                "title" => "No Se Pudo Obtener La Información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_proyectos_umbral");

// ================ GET SEO POR VISTA =================
$router->map('GET', "$entidad/cicatriz/seo_vista/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $seo_data = null;

    $pagina = $_REQUEST["pagina"] ?? null;
    $permalink = $_REQUEST["permalink"] ?? null;
    $director = $_REQUEST["director"] ?? null;
    $lang = $_REQUEST["lang"] ?? 'es';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $pagina, $permalink, $director, $lang, &$seo_data)
    {
        if(!$pagina) 
        {
            $codigo_error = "NDC-000007";
            $mensaje_error = "Debe especificar el parámetro 'pagina'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $vista = null;

        if($director && $pagina === 'directors-new') 
        {
            // limpiar permalink
            $director_base = preg_replace('/-(es|en)$/', '', $director);
            
            $vista = $database->get("TBL_WEBSITE_SITIOS_VISTAS",
                                [
                                    "ID", 
                                    "PAGINA", 
                                    "NOMBRE", 
                                    "PERMALINK"
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "PAGINA" => $pagina,
                                    "PERMALINK" => $pagina . '&director=' . $director,
                                    "ARCHIVADO" => 0
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000006 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            if(!$vista) 
            {
                $vista = $database->get("TBL_WEBSITE_SITIOS_VISTAS",
                                    [
                                        "ID", 
                                        "PAGINA", 
                                        "NOMBRE", 
                                        "PERMALINK"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "PAGINA" => $pagina,
                                        "PERMALINK[~]" => $pagina . '&director=' . $director_base,
                                        "ARCHIVADO" => 0
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-000007 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        } 
        else 
        {
            $vista = $database->get("TBL_WEBSITE_SITIOS_VISTAS",
                                [
                                    "ID", 
                                    "PAGINA", 
                                    "NOMBRE", 
                                    "PERMALINK"
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "PAGINA" => $pagina,
                                    "PERMALINK" => $pagina,
                                    "ARCHIVADO" => 0
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000008 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            if(!$vista) 
            {
                $vista = $database->get("TBL_WEBSITE_SITIOS_VISTAS",
                                    [
                                        "ID", 
                                        "PAGINA", 
                                        "NOMBRE", 
                                        "PERMALINK"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "PAGINA" => $pagina,
                                        "PERMALINK[~]" => $pagina . '&lang=',
                                        "ARCHIVADO" => 0
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-000009 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        if(!$vista) 
        {
            $codigo_error = "NDC-000008";
            $mensaje_error = "No se encontró la vista especificada para la página '{$pagina}' con las variaciones de permalink probadas";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $seo_data = $database->get("TBL_WEBSITE_SEO",
                                "*",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_VISTA" => $vista["ID"],
                                    "IDIOMA" => $lang,
                                    "ARCHIVADO" => 0
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000010 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$seo_data) 
        {
            $codigo_error = "NDC-000009";
            $mensaje_error = "No se encontraron datos SEO para '{$pagina}' en el idioma '{$lang}'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos SEO obtenidos correctamente!",
                        "message" => "Se han obtenido los datos SEO correctamente",
                        "data" => $seo_data
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "TIPO" => $tipo_error,
                                "CODIGO" => $codigo_error,
                                "DESCRIPCION" => $mensaje_error,
                                "RUTA_SERVICIO" => "GET::cicatriz/seo_vista/",
                                "UBICACION_ARCHIVO" => "website.php",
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
                "title" =>  "No se pudo obtener la información SEO",
                "message" => "No se pudo obtener la información SEO <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información SEO",
                "message" => "No se pudo obtener la información SEO. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_cicatriz_get_seo_vista");

// ==================== GET OBTENER METADATOS SEO POR NOMBRE DE VISTA =====================
$router->map('GET', "$entidad/metadatos/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $data = null;

    $pagina = isset($_REQUEST["pagina"]) ? $_REQUEST["pagina"] : null;
    $permalink = isset($_REQUEST["permalink"]) ? $_REQUEST["permalink"] : null;

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$data, $INSTANCIA, $pagina, $permalink) {
        if(!$pagina) {
            $codigo_error = "NDC-000001 | Parámetro faltante";
            $mensaje_error = "El nombre de la vista (pagina) es obligatorio.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "PAGINA" => $pagina,
            "ARCHIVADO" => 0
        ];

        // Si hay permalink, agregarlo al filtro
        if($permalink && $permalink !== '') {
            $where_conditions["PERMALINK"] = $permalink;
        }

        // 1) Buscar el ID_VISTA según la página y permalink
        $id_vista = $database->get("TBL_WEBSITE_SITIOS_VISTAS", "ID", $where_conditions);

        if(!$id_vista) {
            $codigo_error = "NDC-000002 | Sin resultados";
            $mensaje_error = "No se encontró la vista con el nombre especificado.";
            $tipo_error = "DATOS NO DISPONIBLES";
            return false;
        }

        $data = $database->get(
            "TBL_WEBSITE_SEO",
            [
                "META_TITULO",
                "META_DESCRIPCION",
                "META_ROBOTS",
                "URL_CANONICA",
                "OG_TITULO",
                "OG_DESCRIPCION",
                "OG_IMAGEN_URL",
                "META_KEYWORDS"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_VISTA" => $id_vista,
                "ARCHIVADO" => 0
            ]
        );

        if(empty($data)) {
            $codigo_error = "NDC-000003 | Sin resultados";
            $mensaje_error = "No se encontraron metadatos para la vista especificada.";
            $tipo_error = "DATOS NO DISPONIBLES";
            return false;
        }

        $data["ID_VISTA"] = $id_vista;

        return true;
    }, true);

    if(!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Metadatos encontrados",
            "message" => "Metadatos cargados correctamente.",
            "data" => $data
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al obtener metadatos",
            "message" => $mensaje_error
        ];
    }

    print_r(json_encode($response));
}, $entidad."_get_metadatos_por_nombre");

// ================================================================
// ========== GET ACTIVE POPUP BY VIEW PAGE NAME (PÚBLICO) =========
// ================================================================
$router->map('GET', "$entidad/popup-pagina/", function()
{
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = [];
    $identificador = $_REQUEST["identificador"] ?? null;
    $id_curso = $_REQUEST["ID_CURSO"] ?? null;
    $articulo = $_REQUEST["ARTICULO"] ?? null;

    if (empty($identificador))
    {
        $response =
                [
                    "response" => "error",
                    "title" => "Error de validación",
                    "message" => "El parámetro 'identificador' es obligatorio. <br><b>CODIGO: NDC-WBP-011</b>"
                ];
        print_r(json_encode($response));
        return;
    }

    $database->action(function($database) use (&$INSTANCIA, &$identificador, &$id_curso, &$articulo, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $id_vista = null;
        $identificador_especifico = null;

        if (!empty($id_curso) && !empty($articulo))
        {
            $identificador_especifico = $identificador . "-ID_CURSO-" . $id_curso . "-ARTICULO-" . $articulo;

            $vista_data_especifica = $database->get("TBL_WEBSITE_SITIOS_VISTAS", ["ID"],
                                                    [
                                                        "AND" =>
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0,
                                                            "OR" =>
                                                            [
                                                                "PAGINA" => $identificador_especifico,
                                                                "PERMALINK" => $identificador_especifico
                                                            ]
                                                        ]
                                                    ]
            );

            $error_info_get_vista_especifica = $database->error();
            if ($error_info_get_vista_especifica[2])
            {
                $codigo_error = "BDC-WBP-009 | " . $error_info_get_vista_especifica[1];
                $mensaje_error = $error_info_get_vista_especifica[2];
                $tipo_error = "CONSULTA SQL - BUSCAR VISTA ESPECÍFICA";
                return false;
            }

            if ($vista_data_especifica && !empty($vista_data_especifica['ID']))
            {
                $id_vista = $vista_data_especifica['ID'];
            }
        }

        if (!$id_vista)
        {
        $vista_data = $database->get("TBL_WEBSITE_SITIOS_VISTAS", ["ID"],
                                                [
                                                    "AND" =>
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0,
                                                        "OR" =>
                                                        [
                                                            "PAGINA" => $identificador,
                                                            "PERMALINK" => $identificador
                                                        ]
                                                    ]
                                                ]
        );

        $error_info_get_vista = $database->error();
        if ($error_info_get_vista[2])
        {
            $codigo_error = "BDC-WBP-009 | " . $error_info_get_vista[1];
            $mensaje_error = $error_info_get_vista[2];
            $tipo_error = "CONSULTA SQL - BUSCAR VISTA";
            return false;
        }

        if (!$vista_data || empty($vista_data['ID']))
        {
            $mensaje_error = "No se encontró una vista para la página solicitada.";
            $codigo_error = "NDC-WBP-012";
            $tipo_error = "DATOS NO ENCONTRADOS";
            return false;
        }

        $id_vista = $vista_data['ID'];
        }

        $data = $database->get("TBL_WEBSITE_POPUP", "*",
                                    [
                                        "AND" =>
                                        [
                                            "ID_VISTA" => $id_vista,
                                            "ACTIVO" => 1,
                                            "ARCHIVADO" => 0,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ],
                                        "ORDER" => ["ID" => "DESC"]
                                    ]
        );

        $error_info_get_popup = $database->error();
        if ($error_info_get_popup[2])
        {
            $codigo_error = "BDC-WBP-010 | " . $error_info_get_popup[1];
            $mensaje_error = $error_info_get_popup[2];
            $tipo_error = "CONSULTA SQL - BUSCAR POPUP";
            return false;
        }

        if (!$data)
        {
            $mensaje_error = "No se encontró un popup activo para esta página.";
            $codigo_error = "NDC-WBP-013";
            $tipo_error = "SIN RESULTADOS";
            return false;
        }

        return true;
    });

    if (!$mensaje_error)
    {
        $response =
                [
                    "response" => "success",
                    "title" => "Popup encontrado",
                    "data" => $data
                ];
    }
    else
    {
        $response =
                [
                    "response" => "error",
                    "title" => "Error al obtener el popup",
                    "message" => "No se pudo obtener el popup. <br><b>CODIGO: $codigo_error</b> <br><b>MENSAJE: $mensaje_error</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                ];
    }

    print_r(json_encode($response));
}, $entidad . "_get_active_popup_by_path");

$router->map('GET', "$entidad/popup-by-vista/", function()
{
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = "";
	$mensaje_error = "";
	$tipo_error = "";
	$data = [];
	$id_vista = $_REQUEST["ID_VISTA"] ?? null;

	if (empty($id_vista))
	{
		$response =
				[
					"response" => "error",
					"title" => "Error de validación",
					"message" => "El parámetro 'ID_VISTA' es obligatorio."
				];
		print_r(json_encode($response));
		return;
	}

	$respuesta = $database->action(function($database) use (&$INSTANCIA, &$id_vista, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
	{
		$data = $database->get("TBL_WEBSITE_POPUP", "*",
									[
										"AND" =>
										[
											"ID_VISTA" => $id_vista,
											"ACTIVO" => 1,
											"ARCHIVADO" => 0,
											"ID_INSTANCIA" => $INSTANCIA
										],
										"ORDER" => ["ID" => "DESC"]
									]
		);

		$error_info_get_popup = $database->error();
		if ($error_info_get_popup[2])
		{
			$codigo_error = "BDC-WBP-010 | " . $error_info_get_popup[1];
			$mensaje_error = $error_info_get_popup[2];
			$tipo_error = "CONSULTA SQL - BUSCAR POPUP";
			return false;
		}

		if (!$data)
		{
			$mensaje_error = "No se encontró un popup activo para esta vista.";
			$codigo_error = "NDC-WBP-013";
			$tipo_error = "SIN RESULTADOS";
			return false;
		}

		return true;
	}, true);

	if (!$mensaje_error)
	{
		$response =
				[
					"response" => "success",
					"title" => "Popup encontrado",
					"data" => $data
				];
	}
	else
	{
		$response =
				[
					"response" => "error",
					"title" => "Error al obtener el popup",
					"message" => "No se pudo obtener el popup. <br><b>CODIGO: $codigo_error</b> <br><b>MENSAJE: $mensaje_error</b>"
				];
	}

	print_r(json_encode($response));
}, $entidad."_get_popup_by_vista");

// ================ GET SECCIONES POR PAGINA E IDIOMA ================= 
$router->map('GET', "$entidad/secciones_pagina/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $secciones = null;
    $other_returns = [];

    $pagina = $_REQUEST["pagina"] ?? null;
    $idioma = $_REQUEST["idioma"] ?? 'ESP';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $pagina, $idioma, &$secciones, &$other_returns)
    {
        if(!$pagina)
        {
            $codigo_error = "NDC-000012 | Falta parámetro página";
            $mensaje_error = "El parámetro página es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $secciones_raw = $database->select(
            "TBL_WEBSITE_SECCIONES",
            [
                "[>]TBL_WEBSITE_TIPOS" => ["ID_TIPO" => "ID"]
            ],
            [
                "TBL_WEBSITE_SECCIONES.ID",
                "TBL_WEBSITE_TIPOS.TIPO",
                "TBL_WEBSITE_SECCIONES.NOMBRE",
                "TBL_WEBSITE_SECCIONES.KEY",
                "TBL_WEBSITE_SECCIONES.VALOR",
                "TBL_WEBSITE_SECCIONES.TAMANO",
                "TBL_WEBSITE_SECCIONES.COLOR",
                "TBL_WEBSITE_SECCIONES.AGRUPACION",
                "TBL_WEBSITE_SECCIONES.TITULO_AGRUPACION",
                "TBL_WEBSITE_SECCIONES.ORDEN",
                "TBL_WEBSITE_SECCIONES.IDIOMA"
            ],
            [
                "AND" => [
                    "TBL_WEBSITE_SECCIONES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_WEBSITE_SECCIONES.ARCHIVADO" => 0,
                    "TBL_WEBSITE_SECCIONES.ACTIVO" => 1,
                    "TBL_WEBSITE_SECCIONES.PAGINA" => $pagina,
                    "TBL_WEBSITE_SECCIONES.IDIOMA" => $idioma
                ],
                "ORDER" => ["TBL_WEBSITE_SECCIONES.AGRUPACION" => "ASC", "TBL_WEBSITE_SECCIONES.ORDEN" => "ASC", "TBL_WEBSITE_SECCIONES.ID" => "ASC"]
            ]
        );

        // Agrupar por AGRUPACION
        $secciones = [];
        foreach ($secciones_raw as $seccion) {
            $agrupacion = (string)$seccion['AGRUPACION'];
            
            if (!isset($secciones[$agrupacion])) {
                $secciones[$agrupacion] = [
                    'AGRUPACION' => $seccion['AGRUPACION'],
                    'TITULO_AGRUPACION' => $seccion['TITULO_AGRUPACION'],
                    'SECCIONES' => []
                ];
            }
            
            $secciones[$agrupacion]['SECCIONES'][] = $seccion;
        }

        // Convertir a array indexado y ordenar
        $secciones = array_values($secciones);
        ksort($secciones);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000012 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = count($secciones_raw);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido las secciones correctamente",
            "data" => $secciones
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/secciones_pagina/",
                    "UBICACION_ARCHIVO" => "website.php",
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
}, $entidad."_get_secciones_pagina");

//Journal
// ================ GET JOURNAL - PROYECTOS CON "diario" Y SUS SECCIONES ================= 
$router->map('GET', "$entidad/blog/journal", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $journal_data = null;
    $other_returns = [];

    $lang = isset($_REQUEST["lang"]) ? $_REQUEST["lang"] : 'es';

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $lang, &$journal_data, &$other_returns)
    {
        if(!in_array($lang, ['es', 'en']))
        {
            $codigo_error = "NDC-000001 | Idioma no válido";
            $mensaje_error = "El idioma especificado no es válido. Solo se permiten 'es' y 'en'";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $proyectos = $database->select(
            "TBL_WEBSITE_PROYECTOS",
            [
                "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
            ],
            [
                "TBL_WEBSITE_PROYECTOS.ID",
                "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA",
                "TBL_WEBSITE_PROYECTOS.IMAGEN",
                "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN",
                "TBL_WEBSITE_PROYECTOS.ETIQUETAS",
                "TBL_WEBSITE_PROYECTOS.ORDEN",
                "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                "TBL_WEBSITE_PROYECTOS_TRAD.RESUMEN",
                "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA",
            ],
            [
                "AND" => [
                    "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                    "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                    "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang,
                    "TBL_WEBSITE_PROYECTOS_TRAD.TITULO[!]" => null,
                    "OR #etiquetas" => [
                        "TBL_WEBSITE_PROYECTOS.ETIQUETAS[~]" => ["diario", "journal"]
                    ]
                ],
                "ORDER" => ["TBL_WEBSITE_PROYECTOS.ORDEN" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if(empty($proyectos))
        {
            $lang_alternativo = ($lang === 'es') ? 'en' : 'es';
            
            $proyectos = $database->select(
                "TBL_WEBSITE_PROYECTOS",
                [
                    "[>]TBL_WEBSITE_PROYECTOS_TRAD" => ["ID" => "ID_PROYECTO"]
                ],
                [
                    "TBL_WEBSITE_PROYECTOS.ID",
                    "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA",
                    "TBL_WEBSITE_PROYECTOS.IMAGEN",
                    "TBL_WEBSITE_PROYECTOS.NOMBRE_IMAGEN",
                    "TBL_WEBSITE_PROYECTOS.ETIQUETAS",
                    "TBL_WEBSITE_PROYECTOS.ORDEN",
                    "TBL_WEBSITE_PROYECTOS_TRAD.TITULO",
                    "TBL_WEBSITE_PROYECTOS_TRAD.PERMALINK",
                    "TBL_WEBSITE_PROYECTOS_TRAD.RESUMEN",
                    "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VALUE",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VALUE_MOBILE",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.PREVIEW",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VIDEO_MOBILE",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ENLACE",
                ],
                [
                    "AND" => [
                        "TBL_WEBSITE_PROYECTOS.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_WEBSITE_PROYECTOS.ACTIVO" => 1,
                        "TBL_WEBSITE_PROYECTOS.ARCHIVADO" => 0,
                        "TBL_WEBSITE_PROYECTOS_TRAD.ID_IDIOMA" => $lang,
                        "TBL_WEBSITE_PROYECTOS_TRAD.TITULO[!]" => null,
                        "OR #etiquetas" => [
                            "TBL_WEBSITE_PROYECTOS.ETIQUETAS[~]" => ["diario", "journal"]
                        ]
                    ],
                    "ORDER" => ["TBL_WEBSITE_PROYECTOS.ORDEN" => "ASC"]
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000001 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }
        }

        $journal_completo = [];
        
        foreach($proyectos as $proyecto)
        {
            $secciones = $database->select(
                "TBL_WEBSITE_PROYECTOS_SECCIONES",
                [
                    "[>]TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD" => ["ID" => "ID_SECCION"]
                ],
                [
                    "TBL_WEBSITE_PROYECTOS_SECCIONES.ID",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES.ID_PROYECTO",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES.TIPO",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES.ACTIVO",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES.ORDEN",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VALUE",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VALUE_MOBILE",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.TITULO",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.PREVIEW",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VIDEO_MOBILE",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ENLACE",
                    "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ID_IDIOMA"
                ],
                [
                    "AND" => [
                        "TBL_WEBSITE_PROYECTOS_SECCIONES.ID_PROYECTO" => $proyecto['ID'],
                        "TBL_WEBSITE_PROYECTOS_SECCIONES.ACTIVO" => 1,
                        "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ID_IDIOMA" => $lang
                    ],
                    "ORDER" => ["TBL_WEBSITE_PROYECTOS_SECCIONES.ORDEN" => "ASC"]
                ]
            );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDC-000002 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            if(empty($secciones))
            {
                $lang_alternativo_seccion = ($lang === 'es') ? 'en' : 'es';
                
                $secciones = $database->select(
                    "TBL_WEBSITE_PROYECTOS_SECCIONES",
                    [
                        "[>]TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD" => ["ID" => "ID_SECCION"]
                    ],
                    [
                        "TBL_WEBSITE_PROYECTOS_SECCIONES.ID",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES.ID_PROYECTO",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES.TIPO",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES.ACTIVO",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES.ORDEN",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VALUE",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VALUE_MOBILE",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.TITULO",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.PREVIEW",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.VIDEO_MOBILE",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ENLACE",
                        "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ID_IDIOMA"
                    ],
                    [
                        "AND" => [
                            "TBL_WEBSITE_PROYECTOS_SECCIONES.ID_PROYECTO" => $proyecto['ID'],
                            "TBL_WEBSITE_PROYECTOS_SECCIONES.ACTIVO" => 1,
                            "TBL_WEBSITE_PROYECTOS_SECCIONES_TRAD.ID_IDIOMA" => $lang_alternativo_seccion
                        ],
                        "ORDER" => ["TBL_WEBSITE_PROYECTOS_SECCIONES.ORDEN" => "ASC"]
                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-000003 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }
            }

            $journal_completo[] = [
                'proyecto' => $proyecto,
                'secciones' => $secciones
            ];
        }

        $journal_data = $journal_completo;
        $other_returns["count"] = count($proyectos);
        $other_returns["total_secciones"] = array_sum(array_map(function($item) {
            return count($item['secciones']);
        }, $journal_completo));

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido las entradas de journal correctamente",
            "data" => $journal_data,
            "stats" => [
                "proyectos_count" => $other_returns["count"],
                "total_secciones" => isset($other_returns["total_secciones"]) ? $other_returns["total_secciones"] : 0
            ]
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/blog/journal/",
                    "UBICACION_ARCHIVO" => "website.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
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
}, $entidad."_get_blog_journal");

// ================ CONSTRUCTOR DE PÁGINAS: GET BLOQUES POR PERMALINK (PÚBLICO) =================
$router->map('GET', "$entidad/constructor/bloques_por_permalink/", function(){
    global $database, $INSTANCIA;
   
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
   
    $permalink = isset($_REQUEST["permalink"]) ? trim($_REQUEST["permalink"]) : '';
   
    if($permalink === '')
    {
     $response = [
      "response" => "error",
      "title" => "Parámetro faltante",
      "message" => "El parámetro 'permalink' es requerido"
     ];
     print_r(json_encode($response));
     return;
    }
   
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $permalink, &$bloques)
    {
     $pagina = $database->get("TBL_WEBSITE_CONSTRUCTOR_PAGINAS", "*",
     [
      "ID_INSTANCIA" => $INSTANCIA,
      "PERMALINK" => $permalink,
      "ARCHIVADO" => 0
     ]);
   
     $error_info = $database->error();
     if($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
     }
   
     if(!$pagina)
     {
      $codigo_error = "ERR-000000000 | Página no encontrada";
      $mensaje_error = "No existe una página con este permalink";
      $tipo_error = "VALIDACIÓN DE PARÁMETROS";
      return false;
     }
   
     $id_pagina = $pagina["ID"];
   
     $bloques_raw = $database->select("TBL_WEBSITE_CONSTRUCTOR_BLOQUES",
     [
      "[><]TBL_WEBSITE_CONSTRUCTOR_BLOQUES_TIPOS" => ["ID_TIPO_BLOQUE" => "ID"]
     ],
     [
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID_PAGINA",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID_TIPO_BLOQUE",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ORDEN",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ACTIVO",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ARCHIVADO",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES_TIPOS.NOMBRE(PLANTILLA_NOMBRE)",
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES_TIPOS.KEY_TIPO"
     ],
     [
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID_INSTANCIA" => $INSTANCIA,
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID_PAGINA" => $id_pagina,
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ARCHIVADO" => 0,
      "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ACTIVO" => 1,
      "ORDER" => ["TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ORDEN" => "ASC", "TBL_WEBSITE_CONSTRUCTOR_BLOQUES.ID" => "ASC"]
     ]);
   
     $error_info = $database->error();
     if($error_info[2])
     {
      $codigo_error = "BD-000000000 | ".$error_info[1];
      $mensaje_error = $error_info[2];
      $tipo_error = "CONSULTA SQL";
      return false;
     }
   
     $bloques = [];
     foreach($bloques_raw as $bloque)
     {
      $config_raw = $database->select("TBL_WEBSITE_CONSTRUCTOR_BLOQUES_CONFIG", "*",
      [
       "ID_INSTANCIA" => $INSTANCIA,
       "ID_BLOQUE" => $bloque["ID"],
       "ARCHIVADO" => 0,
       "ORDER" => ["ORDEN" => "ASC", "ID" => "ASC"]
      ]);
   
      $error_info = $database->error();
      if($error_info[2])
      {
       $codigo_error = "BD-000000000 | ".$error_info[1];
       $mensaje_error = $error_info[2];
       $tipo_error = "CONSULTA SQL";
       return false;
      }
   
      $configuracion = [];
      foreach($config_raw as $config)
      {
       $clave = $config["CLAVE"];
       if($config["TIPO_DATO"] === "number")
       {
        $configuracion[$clave] = (float)$config["VALOR"];
       }
       else if($config["TIPO_DATO"] === "boolean")
       {
        $configuracion[$clave] = $config["VALOR"] === "1" || $config["VALOR"] === "true";
       }
       else
       {
        $configuracion[$clave] = $config["VALOR"];
       }
      }
   
      $bloque["CONFIGURACION"] = $configuracion;
      $bloques[] = $bloque;
     }
   
     return true;
    }, true);
   
    if(!$mensaje_error)
    {
     $response = [
      "response" => "success",
      "title" => "¡Datos obtenidos correctamente!",
      "message" => "Se han obtenido los bloques correctamente",
      "data" => $bloques
     ];
    }
    else
    {
     $response = [
      "response" => "error",
      "title" => "No se pudo obtener la información",
      "message" => $mensaje_error
     ];
    }
   
    print_r(json_encode($response));
}, $entidad."_constructor_bloques_por_permalink");

?>