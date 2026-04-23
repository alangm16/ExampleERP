<?php
$entidad = "webhook/mp_ecommerce";

//================== MERCADO PAGO PRUEBA ========================
$router->map('POST', "$entidad/notificaciones/", function(){

    $content = "Plain:\n";
    $data = file_get_contents("php://input");
    $content .= $data;
    $content .= "\nForm:\n".var_export($_POST, true);
    $prueba = fopen("/var/www/html/dev/kevin/clevercloud/pruebaWebhookGeneral-".date("YmdHmi").".txt", "wb");
    fwrite($prueba,$content);
    fclose($prueba);

    print_r(json_encode(["message" => $content]));
}, $entidad."_mp_ecommerce_mercadopago_notificacion_prueba");

//================== MERCADO PAGO NOTIFICACIONES ========================
    $router->map('POST', "$entidad/notificaciones/[a:notificacion]/", function($notificacion){
        global $database, $mailjet, $mailjet_resources;

        $data = file_get_contents("php://input");
        $obj_data = json_decode($data,true);

        //$prueba = fopen("/var/www/html/dev/kevin/clevercloud/pruebaWebhookMail-".date("YmdHmi").".txt", "wb");
        //$content ="Entra webhook\n";

        if($database->has("TBL_ECOMMERCE_ORDENES", ["NOTIFICACION" => $notificacion]) ) {
            //$content .= "registro con notificación existe\n";
            $INSTANCIA = $database->get("TBL_ECOMMERCE_ORDENES", "ID_INSTANCIA", ["NOTIFICACION" => $notificacion]);
            $mp_access_token = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", 
            ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "AccessToken"]);
            $PaymentToAMZ = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "PaymentToAMZ"]);
            $PaymentToCC = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "PaymentToCC"]);
            $PaymentToAMZmail = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "PaymentToAMZmail"]);
            $PaymentToCCmail = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "PaymentToCCmail"]);

            $titulo = $database->get("TBL_SUPERADMIN_INSTANCIAS", "TITULO", ["ID" => $INSTANCIA]);

            MercadoPago\SDK::setAccessToken($mp_access_token);

            switch($obj_data["type"]) {
                case "payment":
                    $payment = MercadoPago\Payment::find_by_id($obj_data["data"]["id"]);
                    //guarda el ID del pago
                    $database->update("TBL_ECOMMERCE_ORDENES", ["ID_PAGO" => $obj_data["data"]["id"]], ["NOTIFICACION" => $notificacion]);
                    $status = "";
                    $mailjet_key = "";
                    $adminCCmail = "";
                    $adminMZmail = $adminCarbonCopy;
                    //pago aprovado y acreditado
                    if($payment->status == "approved") {
                        $status = "pagada";
                        $mailjet_key = "PaymentSuccessMail";
                    }
                    //pago pendiente
                    else if($payment->status == "in_process" || $payment->status == "in_mediation"/*  || $payment = "authorized" */){
                        $status = "pago pendiente";
                        $mailjet_key = "PaymentPendingMail";
                    }
                    //pago no acreditado
                    else if($payment->status == "rejected" || $payment->status == "cancelled"
                    || $payment->status == "refunded" || $payment->status == "charged_back") {
                        $status = "pago rechazado";
                        $mailjet_key = "PaymentFailureMail";

                    }
                    if($status !== "") {
                        //$content .= "Actualizando status a: $status\n";
                        $database->update("TBL_ECOMMERCE_ORDENES", ["STATUS" => $status, "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')], ["NOTIFICACION" => $notificacion]);

                        //armado del correo electrónico
                        $datos_orden = $database->get("TBL_ECOMMERCE_ORDENES", "*", ["NOTIFICACION" => $notificacion]);
            
                        $fecha_info = date_parse($datos_orden["FECHA_CREACION"]);
                        $fecha = mktime(0,0,0,$fecha_info["month"],$fecha_info["day"],$fecha_info["year"]);

                        $envio_info = json_decode($datos_orden["COSTO_ENVIO"], true);
                        
                        $cupon_info = 0;
                        $subtotal = 0;
                        
                        $datos_productos = json_decode($datos_orden["PRODUCTOS"], true);
                        $resumen = "Tu pedido del ".date("d/m/Y",$fecha)."<br>";
                        $resumen .= "Número de orden: ".$datos_orden["ID"]."<br>Productos:<br>";
                        foreach($datos_productos as $prod) {
                            $resumen .= "$".$prod["PRECIO"]." ".$prod["NOMBRE"]." x ".$prod["CANTIDAD"]."<br>";
                            $subtotal += $prod["CANTIDAD"] * (double)filter_var($prod["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                        }
                        if(!is_null($datos_orden["CUPON"])) {
                            $cupon_info = json_decode($datos_orden["CUPON"], true);
                            if($cupon_info["TIPO"] == "cantidad") {
                                $cupon_info = $cupon_info["VALOR"];
                            } else {
                                $cupon_info = $subtotal * ($cupon_info["VALOR"] / 100);
                            }
                            if($cupon_info > $subtotal) $cupon_info = $subtotal;
                            $resumen .= "Descuento: $".number_format($cupon_info)."<br>";
                        }
                        $resumen .= "Envío: ".$envio_info["TIPO_ENVIO"]." - $".$envio_info["COSTO_ENVIO"]."<br>";
                        $resumen .= "Total: $". number_format((float)$payment->transaction_amount, 2);

                        $additional_variables = [
                            'mensaje' => $resumen
                        ]; 
                        $body = [
                            'Messages' => [
                                [
                                    'From' => [
                                        'Email' =>"no-responder@clevercloudapp.com",
                                        'Name' => $titulo
                                    ],
                                    'To' => [
                                        [
                                            'Email' => $datos_orden["EMAIL"],
                                            'Name' => $datos_orden["NOMBRE"]
                                        ]
                                    ],
                                    //'TemplateID' => 0,
                                    'TemplateLanguage'=> true,
                                    'Subject' => "$titulo - Actualización en el pago",
                                    'Variables' => $additional_variables
                                ]
                            ]
                        ];
                        $body_mail_adminCC = [
                            'Messages' => [
                                [
                                    'From' => [
                                        'Email' =>"no-responder@clevercloudapp.com",
                                        'Name' => $titulo
                                    ],
                                    'To' => [
                                        [
                                            'Email' => $PaymentToCCmail,
                                            'Name' => $datos_orden["NOMBRE"]
                                        ]
                                    ],
                                    //'TemplateID' => 0,
                                    'TemplateLanguage'=> true,
                                    'Subject' => "Compra realizada - Se ha realizado un pedido.",
                                    'Variables' => $additional_variables
                                ]
                            ]
                        ];

                        $body_mail_adminAMZ = [
                            'Messages' => [
                                [
                                    'From' => [
                                        'Email' =>"no-responder@clevercloudapp.com",
                                        'Name' => $titulo
                                    ],
                                    'To' => [
                                        [
                                            'Email' => $PaymentToAMZmail,
                                            'Name' => $datos_orden["NOMBRE"]
                                        ]
                                    ],
                                    //'TemplateID' => 0,
                                    'TemplateLanguage'=> true,
                                    'Subject' => "Compra realizada - Se ha realizado un pedido.",
                                    'Variables' => $additional_variables
                                ]
                            ]
                        ];

                        $template_id = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", 
                        ["ID_INSTANCIA" => $INSTANCIA, "KEY" => $mailjet_key]);

                        $body['Messages'][0]['TemplateID'] = intval( $template_id );
                        if(intval($template_id) != 0) {
                            $respmail = $mailjet->post($mailjet_resources::$Email, ['body' => $body]); 
                            //$content .= print_r($respmail,true);
                        }
                        if($PaymentToCCmail !== '' && $payment->status == "approved"){
                            $body_mail_adminCC['Messages'][0]['TemplateID'] = intval( $PaymentToCC );
                            if(intval($PaymentToCC) != 0) {
                                $respmail = $mailjet->post($mailjet_resources::$Email, ['body' => $body_mail_adminCC]); 
                                //$content .= print_r($respmail,true);
                            }
                        }
                        if($PaymentToAMZmail !== '' && $payment->status == "approved"){
                            $body_mail_adminAMZ['Messages'][0]['TemplateID'] = intval( $PaymentToAMZ );
                            if(intval($PaymentToAMZ) != 0) {
                                $respmail = $mailjet->post($mailjet_resources::$Email, ['body' => $body_mail_adminAMZ]); 
                                //$content .= print_r($respmail,true);
                            }
                        }
                    }
                    break;
                default:
                    break;
            }

        }

        /* $content .= "\nfin.";
        fwrite($prueba,$content);
        fclose($prueba); */

        
    }, $entidad."_mp_ecommerce_notificaciones");

    //================== MERCADO PAGO NOTIFICACIONES EL DESASTRE ========================
    $router->map('POST', "$entidad/notificaciones/desastre/[a:notificacion]/", function($notificacion){
        global $database, $mailjet, $mailjet_resources;

        $data = file_get_contents("php://input");
        $obj_data = json_decode($data,true);

        if($database->has("TBL_ECOMMERCE_ORDENES", ["NOTIFICACION" => $notificacion]) ) {
            //$content .= "registro con notificación existe\n";
            $INSTANCIA = $database->get("TBL_ECOMMERCE_ORDENES", "ID_INSTANCIA", ["NOTIFICACION" => $notificacion]);
            $mp_access_token = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", 
            ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "AccessToken"]);

            $titulo = $database->get("TBL_SUPERADMIN_INSTANCIAS", "TITULO", ["ID" => $INSTANCIA]);

            MercadoPago\SDK::setAccessToken($mp_access_token);

            switch($obj_data["type"]) {
                case "payment":
                    $payment = MercadoPago\Payment::find_by_id($obj_data["data"]["id"]);
                    //guarda el ID del pago
                    $database->update("TBL_ECOMMERCE_ORDENES", ["ID_PAGO" => $obj_data["data"]["id"]], ["NOTIFICACION" => $notificacion]);
                    $status = "";
                    $mailjet_key = "";
                    //pago aprovado y acreditado
                    if($payment->status == "approved") {
                        $status = "pagada";
                        $mailjet_key = "PaymentSuccessMail";
                        $datos_de_orden = $database->get("TBL_ECOMMERCE_ORDENES", "*", ["NOTIFICACION" => $notificacion]);
            
                        $productos = json_decode($datos_de_orden["PRODUCTOS"], true);
                        for ($i=0; $i < count($productos); $i++) {
                            $r_update = $database->update("TBL_ECOMMERCE_PRODUCTOS", ["EXISTENCIAS[-]"=>$productos[$i]["CANTIDAD"]], ["ID_INSTANCIA" => $INSTANCIA, "ID"=>$productos[$i]["ID"]]);
                            $id_producto= $productos[$i]["ID"];
                            $carrito= $productos[$i]["CANTIDAD"];
                            $restante = $productos[$i]["CANTIDAD"];
                            do {
                                $cantidad = $database->query("SELECT (CANTIDAD_RECIBIDA - TOTAL_VENDIDOS) AS CANTIDAD ,TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES.ID AS ID,TOTAL_VENDIDOS AS VENDIDOS FROM TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES , TBL_CUSTOM_ELDESASTRE_REMISIONES WHERE TBL_CUSTOM_ELDESASTRE_REMISIONES.ID = ID_REMISION AND ID_PRODUCTO = $id_producto AND CANTIDAD_RECIBIDA != TOTAL_VENDIDOS AND ACTIVO = 1 ORDER BY FECHA_CREACION LIMIT 1")->fetchAll()[0]; // 10           5
                                //var_dump($cantidad ["CANTIDAD"]);
                                if(count($cantidad) > 0){
                                    if($cantidad["CANTIDAD"] >= $carrito){
                                        //var_dump("entro");
                                        $cantidad["CANTIDAD"] =  $cantidad["CANTIDAD"] - $carrito;
                                        // actulizar vendidos en la remision
                                        $database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", [
                                            "TOTAL_VENDIDOS" => $cantidad["VENDIDOS"] + $carrito,
                                            "VENDIDOS_REMISION[+]" => $carrito,
                                        ], [
                                            "ID" => $cantidad["ID"]
                                        ]);
                                            $restante = 0;
                                            break;	//3            5
                                    }else{
                                    //		var_dump("entroooo");
                                        $carrito = $carrito - $cantidad["CANTIDAD"];
                                    //	var_dump($carrito);
                                        // actulizar vendidos en la remision
                                        $database->update("TBL_CUSTOM_ELDESASTRE_REMISIONES_DETALLES", [
                                            "TOTAL_VENDIDOS" => $cantidad["VENDIDOS"] + $cantidad["CANTIDAD"],
                                            "VENDIDOS_REMISION[+]" => $cantidad["CANTIDAD"],
                                        ], [
                                            "ID" => $cantidad["ID"]
                                        ]);
                                        
                                    }
                                }else{
                                    //var_dump("no entro");
                                    $restante = 0;
                                    break;
                                }
                            } while ($restante == 0);
                                
                        }
                    }
                    //pago pendiente
                    else if($payment->status == "in_process" || $payment->status == "in_mediation"/*  || $payment = "authorized" */){
                        $status = "pago pendiente";
                        $mailjet_key = "PaymentPendingMail";
                    }
                    //pago no acreditado
                    else if($payment->status == "rejected" || $payment->status == "cancelled"
                    || $payment->status == "refunded" || $payment->status == "charged_back") {
                        $status = "pago rechazado";
                        $mailjet_key = "PaymentFailureMail";

                    }
                    if($status !== "") {
                        //$content .= "Actualizando status a: $status\n";
                        $database->update("TBL_ECOMMERCE_ORDENES", ["STATUS" => $status, "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')], ["NOTIFICACION" => $notificacion]);

                        //armado del correo electrónico
                        $datos_orden = $database->get("TBL_ECOMMERCE_ORDENES", "*", ["NOTIFICACION" => $notificacion]);
            
                        $fecha_info = date_parse($datos_orden["FECHA_CREACION"]);
                        $fecha = mktime(0,0,0,$fecha_info["month"],$fecha_info["day"],$fecha_info["year"]);

                        //$envio_info = json_decode($datos_orden["COSTO_ENVIO"], true);
                        $cupon_info = 0;
                        $subtotal = 0;
                        
                        $datos_productos = json_decode($datos_orden["PRODUCTOS"], true);
                        $resumen = "Tu pedido del ".date("d/m/Y",$fecha)."<br>";
                        $resumen .= "Número de orden: ".$datos_orden["ID"]."<br>Productos:<br>";
                        foreach($datos_productos as $prod) {
                            $resumen .= "$".$prod["PRECIO"]." ".$prod["NOMBRE"]." x ".$prod["CANTIDAD"]."<br>";
                            $subtotal += $prod["CANTIDAD"] * (double)filter_var($prod["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                        }
                        if(!is_null($datos_orden["CUPON"])) {
                            $cupon_info = json_decode($datos_orden["CUPON"], true);
                            if($cupon_info["TIPO"] == "cantidad") {
                                $cupon_info = $cupon_info["VALOR"];
                            } else {
                                $cupon_info = $subtotal * ($cupon_info["VALOR"] / 100);
                            }
                            if($cupon_info > $subtotal) $cupon_info = $subtotal;
                            $resumen .= "Descuento: $".number_format($cupon_info)."<br>";
                        }
                        //$resumen .= "Envío: ".$envio_info["TIPO_ENVIO"]." - $".$envio_info["COSTO_ENVIO"]."<br>";
                        $resumen .= "Total: $". number_format((float)$payment->transaction_amount, 2);

                        $additional_variables = [
                            'mensaje' => $resumen
                        ]; 
                        $body = [
                            'Messages' => [
                                [
                                    'From' => [
                                        'Email' =>"no-responder@clevercloudapp.com",
                                        'Name' => $titulo
                                    ],
                                    'To' => [
                                        [
                                            'Email' => $datos_orden["EMAIL"],
                                            'Name' => $datos_orden["NOMBRE"]
                                        ]
                                    ],
                                    //'TemplateID' => 0,
                                    'TemplateLanguage'=> true,
                                    'Subject' => "$titulo - Actualización en el pago",
                                    'Variables' => $additional_variables
                                ]
                            ]
                        ];

                        $template_id = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", 
                        ["ID_INSTANCIA" => $INSTANCIA, "KEY" => $mailjet_key]);

                        $body['Messages'][0]['TemplateID'] = intval( $template_id );
                        if(intval($template_id) != 0) {
                            $respmail = $mailjet->post($mailjet_resources::$Email, ['body' => $body]); 
                            //$content .= print_r($respmail,true);
                        }
                    }
                    break;
                default:
                    break;
            }
        }
        /* $content .= "\nfin.";
        fwrite($prueba,$content);
        fclose($prueba); */
    }, $entidad."_mp_ecommerce_notificaciones_desastre");

    $router->map('POST', "$entidad/notificaciones/el_desastre/[a:notificacion]/", function ($notificacion) {
        global $database, $USUARIO, $mailjet, $mailjet_resources;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $notificacion, $USUARIO, $mailjet, $mailjet_resources)
        {
            $data = file_get_contents("php://input");
            $obj_data = json_decode($data, true);

            $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "ID_INSTANCIA",
                                            [
                                                "NOTIFICACION" => $notificacion
                                            ]
                                        );

            if(!$INSTANCIA || $INSTANCIA == 0 || $INSTANCIA == 1 || $INSTANCIA == null || $INSTANCIA == "")
            {
                $INSTANCIA = 100;
            }

            $payment_id = $obj_data["data"]["id"];
            $user_id = $obj_data["user_id"] ?? null;
            error_log("Procesando notificación para el pago ID: $payment_id y User ID: $user_id");

            if(!$database->has("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["NOTIFICACION" => $notificacion]))
            {
                $codigo_error = "PAY-000002";
                $mensaje_error = "Notificación no encontrada: $notificacion";
                $tipo_error = "NOTIFICACION INVALIDA";
                http_response_code(404);
                return false;
            }

            $INFO_PEDIDO = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["ID", "EMAIL"], ["NOTIFICACION" => $notificacion]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000001";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$INFO_PEDIDO)
            {
                $codigo_error = "PAY-000003";
                $mensaje_error = "Pedido no encontrado: $notificacion";
                $tipo_error = "PEDIDO INVALIDO";
                http_response_code(404);
                return false;
            }

            $ID_PEDIDO = $INFO_PEDIDO["ID"];
            $mp_access_token = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "AccessToken" ]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000002";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$mp_access_token)
            {
                $codigo_error = "PAY-000004";
                $mensaje_error = "Token de acceso no encontrado para la instancia: $INSTANCIA";
                $tipo_error = "TOKEN INVALIDO";
                http_response_code(404);
                return false;
            }

            MercadoPago\SDK::setAccessToken($mp_access_token);
            $payment = MercadoPago\Payment::find_by_id($payment_id);

            if($payment->external_reference !== "orden-" . $ID_PEDIDO)
            {
                $codigo_error = "PAY-000005";
                $mensaje_error = "Referencia externa no coincide. Posible intento de fraude.";
                $tipo_error = "REFERENCIA INVALIDA";
                http_response_code(403);
                return false;
            }

            //Mensaje de envío por correo
            $data_message = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                    [
                                                    "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                                    ],
                                                    "*",
                                                    [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "MENSAJES_NOTIFICACION_PEDIDOS_SITIO",
                                                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                                    ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000003";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $data_message['info'] = json_decode($data_message['VALOR'],true);

            $ASUNTO_CORREO = null;
            $MENSAJE_CORREO = null;

            switch ($obj_data["type"])
            {
                case "payment":
                    // Actualiza según el estado del pago
                    if($payment->status === "approved")
                    {
                        error_log("Pago aprobado: $payment_id.");
                        $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                [
                                                    "ESTATUS" => "PREPARANDO",
                                                    "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()")
                                                ],
                                                [
                                                    "NOTIFICACION" => $notificacion
                                                ]
                                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000004";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "update SQL";
                            return false;
                        }
                        
                        $ASUNTO_CORREO = $data_message['info']['PAGADO']['ASUNTO'];
                        $MENSAJE_CORREO = $data_message['info']['PAGADO']['MENSAJE'];
                    }
                    elseif(in_array($payment->status, ["in_process", "in_mediation"]))
                    {
                        error_log("Pago pendiente: $payment_id.");
                        $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                [
                                                    "ESTATUS" => "PENDIENTE",
                                                    "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                                ],
                                                [
                                                    "NOTIFICACION" => $notificacion
                                                ]
                                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000005";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "update SQL";
                            return false;
                        }

                        $ASUNTO_CORREO = $data_message['info']['PENDIENTE']['ASUNTO'];
                        $MENSAJE_CORREO = $data_message['info']['PENDIENTE']['MENSAJE'];
                    }
                    elseif(in_array($payment->status, ["rejected", "cancelled", "refunded", "charged_back"]))
                    {
                        error_log("Pago rechazado o cancelado: $payment_id.");
                        $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                [
                                                    "ESTATUS" => "CANCELADO",
                                                    "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()")
                                                ],
                                                [
                                                    "NOTIFICACION" => $notificacion
                                                ]
                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000006";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "update SQL";
                            return false;
                        }

                        $ASUNTO_CORREO = $data_message['info']['CANCELADO']['ASUNTO'];
                        $MENSAJE_CORREO = $data_message['info']['CANCELADO']['MENSAJE'];
                    }
                    else
                    {
                        $codigo_error = "PAY-000006";
                        $mensaje_error = "Estado no manejado: {$payment->status}";
                        $tipo_error = "ESTADO INVALIDO";
                        http_response_code(400);
                        return false;
                    }
                    break;
                default:
                    $codigo_error = "PAY-000007";
                    $mensaje_error = "Tipo de notificación no manejado: {$obj_data["type"]}";
                    $tipo_error = "TIPO INVALIDO";
                    http_response_code(400);
                    return false;
            }

            $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                                ],
                                                "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_COTIZACION",
                                                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                                ]
                                            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000007";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $data_template['info'] = json_decode($data_template['VALOR'], true);

            if($ASUNTO_CORREO && $MENSAJE_CORREO && $data_template['info']['template_id'])
            {
                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => $data_template['info']['name']
                            ],
                            'To' => [
                                [
                                    'Email' => $INFO_PEDIDO['EMAIL'],
                                ]

                            ],
                            'TemplateID' => $data_template['info']['template_id'],
                            'TemplateLanguage' => true,
                            'Subject' => $ASUNTO_CORREO,
                            'Variables' => [
                                "enlace" => "",
                                "descripcion" => $MENSAJE_CORREO. "Número de pedido: " . $ID_PEDIDO,
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];

                if($envio_response['Status'] !== 'success')
                {
                    $codigo_error = "BDS-000008";
                    $mensaje_error = "No se logró enviar un correo a " . $INFO_PEDIDO["EMAIL"];
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                }
            }
            return true;

        });

        if(!$respuesta)
        {
            $log_success = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $notificacion)
            {
                $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "ID_INSTANCIA",
                                                [
                                                    "NOTIFICACION" => $notificacion
                                                ]
                                            );

                if(!$INSTANCIA || $INSTANCIA == 0 || $INSTANCIA == 1 || $INSTANCIA == null || $INSTANCIA == "")
                {
                    $INSTANCIA = 100;
                }

                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "API" => "PRIVADA",
                                                "TIPO" => $tipo_error,
                                                "CODIGO" => $codigo_error,
                                                "DESCRIPCION" => $mensaje_error,
                                                "RUTA_SERVICIO" => "POST::/notificaciones/el_desastre/",
                                                "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                                "USUARIO_INCIDENCIA" => $USUARIO
                                            ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    error_log("Error al insertar en TBL_NODUM_SOPORTE_LOG_ERRORES: " . $error_info[2]);
                    return false;
                }

                $id_error = $database->id();
                return true;
            });

            if(!$log_success)
            {
                $response = [
                                "response" => "error",
                                "title" => "Error procesando la notificación",
                                "message" => "No se pudo procesar la notificación debido a un error interno."
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error procesando la notificación",
                                "message" => "No se pudo procesar la notificación debido a un error interno. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>{$id_error}</span></b>"
                            ];
            }
        }
        else
        {
            $response = [
                            "response" => "success",
                            "title" => "¡Notificación procesada!",
                            "message" => "La notificación ha sido procesada correctamente."
                        ];
        }

        header('Content-Type: application/json');
        echo json_encode($response);
    });
    $router->map('POST', "$entidad/notificaciones/comsoti/[a:notificacion]/", function ($notificacion) {
    global $database, $USUARIO, $mailjet, $mailjet_resources;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $notificacion, $USUARIO, $mailjet, $mailjet_resources)
    {
        $data = file_get_contents("php://input");
        $obj_data = json_decode($data, true);

        $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "ID_INSTANCIA",
                                        [
                                            "NOTIFICACION" => $notificacion
                                        ]
                                    );

        if(!$INSTANCIA || $INSTANCIA == 0 || $INSTANCIA == 1 || $INSTANCIA == null || $INSTANCIA == "")
        {
            $INSTANCIA = 246;
        }

        $payment_id = $obj_data["data"]["id"];
        $user_id = $obj_data["user_id"] ?? null;
        error_log("Procesando notificación 'Nadie Distribuye' para el pago ID: $payment_id y User ID: $user_id");

        if(!$database->has("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["NOTIFICACION" => $notificacion]))
        {
            $codigo_error = "PAY-000012";
            $mensaje_error = "Notificación no encontrada: $notificacion";
            $tipo_error = "NOTIFICACION INVALIDA";
            http_response_code(404);
            return false;
        }

        $INFO_PEDIDO = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["ID", "EMAIL"], ["NOTIFICACION" => $notificacion]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000011";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$INFO_PEDIDO)
        {
            $codigo_error = "PAY-000013";
            $mensaje_error = "Pedido no encontrado: $notificacion";
            $tipo_error = "PEDIDO INVALIDO";
            http_response_code(404);
            return false;
        }

        $ID_PEDIDO = $INFO_PEDIDO["ID"];
        $mp_access_token = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "AccessToken" ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000012";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$mp_access_token)
        {
            $codigo_error = "PAY-000014";
            $mensaje_error = "Token de acceso no encontrado para la instancia: $INSTANCIA";
            $tipo_error = "TOKEN INVALIDO";
            http_response_code(404);
            return false;
        }

        MercadoPago\SDK::setAccessToken($mp_access_token);
        $payment = MercadoPago\Payment::find_by_id($payment_id);

        if($payment->external_reference !== "orden-" . $ID_PEDIDO)
        {
            $codigo_error = "PAY-000015";
            $mensaje_error = "Referencia externa no coincide. Posible intento de fraude.";
            $tipo_error = "REFERENCIA INVALIDA";
            http_response_code(403);
            return false;
        }

        $data_message = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "MENSAJES_NOTIFICACION_PEDIDOS_SITIO",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                        ]
                                    );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_message['info'] = json_decode($data_message['VALOR'], true);

        $ASUNTO_CORREO = null;
        $MENSAJE_CORREO = null;

        switch ($obj_data["type"])
        {
            case "payment":
                if($payment->status === "approved")
                {
                    error_log("Pago aprobado: $payment_id.");
                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ESTATUS" => "PREPARANDO",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "NOTIFICACION" => $notificacion
                                        ]
                                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000014";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $ASUNTO_CORREO = $data_message['info']['PAGADO']['ASUNTO'];
                    $MENSAJE_CORREO = $data_message['info']['PAGADO']['MENSAJE'];
                }
                elseif(in_array($payment->status, ["in_process", "in_mediation", "pending"]))
                {
                    error_log("Pago pendiente: $payment_id.");
                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ESTATUS" => "PENDIENTE",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "NOTIFICACION" => $notificacion
                                        ]
                                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000015";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $ASUNTO_CORREO = $data_message['info']['PENDIENTE']['ASUNTO'];
                    $MENSAJE_CORREO = $data_message['info']['PENDIENTE']['MENSAJE'];
                }
                elseif(in_array($payment->status, ["rejected", "cancelled", "refunded", "charged_back"]))
                {
                    error_log("Pago rechazado o cancelado: $payment_id.");
                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ESTATUS" => "CANCELADO",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "NOTIFICACION" => $notificacion
                                        ]
                                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000016";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $ASUNTO_CORREO = $data_message['info']['CANCELADO']['ASUNTO'];
                    $MENSAJE_CORREO = $data_message['info']['CANCELADO']['MENSAJE'];
                }
                else
                {
                    $codigo_error = "PAY-000016";
                    $mensaje_error = "Estado no manejado: {$payment->status}";
                    $tipo_error = "ESTADO INVALIDO";
                    http_response_code(400);
                    return false;
                }
                break;
            default:
                $codigo_error = "PAY-000017";
                $mensaje_error = "Tipo de notificación no manejado: {$obj_data["type"]}";
                $tipo_error = "TIPO INVALIDO";
                http_response_code(400);
                return false;
        }

        $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_COTIZACION",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                        ]
                                    );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000017";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_template['info'] = json_decode($data_template['VALOR'], true);

        if($ASUNTO_CORREO && $MENSAJE_CORREO && $data_template['info']['template_id'])
        {
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => $data_template['info']['name']
                        ],
                        'To' => [
                            [
                                'Email' => $INFO_PEDIDO['EMAIL'],
                            ]
                        ],
                        'TemplateID' => $data_template['info']['template_id'],
                        'TemplateLanguage' => true,
                        'Subject' => $ASUNTO_CORREO,
                        'Variables' => [
                            "enlace" => $data_template['info']['enlace'],
                            "descripcion" => $MENSAJE_CORREO . " Número de pedido: " . $ID_PEDIDO,
                        ]
                    ]
                ]
            ];

            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];

            if($envio_response['Status'] !== 'success')
            {
                $codigo_error = "BDS-000018";
                $mensaje_error = "No se logró enviar un correo a " . $INFO_PEDIDO["EMAIL"];
                $tipo_error = "ENVIO DE CORREO";
                return false;
            }
        }

        return true;

    });

    if(!$respuesta)
    {
        $log_success = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $notificacion)
        {
            $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "ID_INSTANCIA",
                                            [
                                                "NOTIFICACION" => $notificacion
                                            ]
                                        );

            if(!$INSTANCIA || $INSTANCIA == 0 || $INSTANCIA == 1 || $INSTANCIA == null || $INSTANCIA == "")
            {
                $INSTANCIA = 192;
            }

            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "API" => "PRIVADA",
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/notificaciones/nadie_distribuye/",
                                    "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
                            );

            $error_info = $database->error();
            if($error_info[2])
            {
                error_log("Error al insertar en TBL_NODUM_SOPORTE_LOG_ERRORES: " . $error_info[2]);
                return false;
            }

            $id_error = $database->id();
            return true;
        });

        if(!$log_success)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error procesando la notificación",
                            "message" => "No se pudo procesar la notificación debido a un error interno."
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error procesando la notificación",
                            "message" => "No se pudo procesar la notificación debido a un error interno. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>{$id_error}</span></b>"
                        ];
        }
    }
    else
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Notificación procesada!",
                        "message" => "La notificación ha sido procesada correctamente."
                    ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
});

$router->map('POST', "$entidad/notificaciones/nadie_distribuye/[a:notificacion]/", function ($notificacion) {
    global $database, $USUARIO, $mailjet, $mailjet_resources;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $notificacion, $USUARIO, $mailjet, $mailjet_resources)
    {
        $data = file_get_contents("php://input");
        $obj_data = json_decode($data, true);

        $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "ID_INSTANCIA",
                                        [
                                            "NOTIFICACION" => $notificacion
                                        ]
                                    );

        if(!$INSTANCIA || $INSTANCIA == 0 || $INSTANCIA == 1 || $INSTANCIA == null || $INSTANCIA == "")
        {
            $INSTANCIA = 192;
        }

        $payment_id = $obj_data["data"]["id"];
        $user_id = $obj_data["user_id"] ?? null;
        error_log("Procesando notificación 'Nadie Distribuye' para el pago ID: $payment_id y User ID: $user_id");

        if(!$database->has("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["NOTIFICACION" => $notificacion]))
        {
            $codigo_error = "PAY-000012";
            $mensaje_error = "Notificación no encontrada: $notificacion";
            $tipo_error = "NOTIFICACION INVALIDA";
            http_response_code(404);
            return false;
        }

        $INFO_PEDIDO = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["ID", "EMAIL"], ["NOTIFICACION" => $notificacion]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000011";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$INFO_PEDIDO)
        {
            $codigo_error = "PAY-000013";
            $mensaje_error = "Pedido no encontrado: $notificacion";
            $tipo_error = "PEDIDO INVALIDO";
            http_response_code(404);
            return false;
        }

        $ID_PEDIDO = $INFO_PEDIDO["ID"];
        $mp_access_token = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "AccessToken" ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000012";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$mp_access_token)
        {
            $codigo_error = "PAY-000014";
            $mensaje_error = "Token de acceso no encontrado para la instancia: $INSTANCIA";
            $tipo_error = "TOKEN INVALIDO";
            http_response_code(404);
            return false;
        }

        MercadoPago\SDK::setAccessToken($mp_access_token);
        $payment = MercadoPago\Payment::find_by_id($payment_id);

        if($payment->external_reference !== "orden-" . $ID_PEDIDO)
        {
            $codigo_error = "PAY-000015";
            $mensaje_error = "Referencia externa no coincide. Posible intento de fraude.";
            $tipo_error = "REFERENCIA INVALIDA";
            http_response_code(403);
            return false;
        }

        $data_message = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "MENSAJES_NOTIFICACION_PEDIDOS_SITIO",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                        ]
                                    );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_message['info'] = json_decode($data_message['VALOR'], true);

        $ASUNTO_CORREO = null;
        $MENSAJE_CORREO = null;

        switch ($obj_data["type"])
        {
            case "payment":
                if($payment->status === "approved")
                {
                    error_log("Pago aprobado: $payment_id.");
                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ESTATUS" => "PREPARANDO",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "NOTIFICACION" => $notificacion
                                        ]
                                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000014";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $ASUNTO_CORREO = $data_message['info']['PAGADO']['ASUNTO'];
                    $MENSAJE_CORREO = $data_message['info']['PAGADO']['MENSAJE'];
                }
                elseif(in_array($payment->status, ["in_process", "in_mediation"]))
                {
                    error_log("Pago pendiente: $payment_id.");
                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ESTATUS" => "PENDIENTE",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "NOTIFICACION" => $notificacion
                                        ]
                                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000015";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $ASUNTO_CORREO = $data_message['info']['PENDIENTE']['ASUNTO'];
                    $MENSAJE_CORREO = $data_message['info']['PENDIENTE']['MENSAJE'];
                }
                elseif(in_array($payment->status, ["rejected", "cancelled", "refunded", "charged_back"]))
                {
                    error_log("Pago rechazado o cancelado: $payment_id.");
                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ESTATUS" => "CANCELADO",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "NOTIFICACION" => $notificacion
                                        ]
                                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000016";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $ASUNTO_CORREO = $data_message['info']['CANCELADO']['ASUNTO'];
                    $MENSAJE_CORREO = $data_message['info']['CANCELADO']['MENSAJE'];
                }
                else
                {
                    $codigo_error = "PAY-000016";
                    $mensaje_error = "Estado no manejado: {$payment->status}";
                    $tipo_error = "ESTADO INVALIDO";
                    http_response_code(400);
                    return false;
                }
                break;
            default:
                $codigo_error = "PAY-000017";
                $mensaje_error = "Tipo de notificación no manejado: {$obj_data["type"]}";
                $tipo_error = "TIPO INVALIDO";
                http_response_code(400);
                return false;
        }

        $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_COTIZACION",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                        ]
                                    );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000017";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_template['info'] = json_decode($data_template['VALOR'], true);

        if($ASUNTO_CORREO && $MENSAJE_CORREO && $data_template['info']['template_id'])
        {
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => $data_template['info']['name']
                        ],
                        'To' => [
                            [
                                'Email' => $INFO_PEDIDO['EMAIL'],
                            ]
                        ],
                        'TemplateID' => $data_template['info']['template_id'],
                        'TemplateLanguage' => true,
                        'Subject' => $ASUNTO_CORREO,
                        'Variables' => [
                            "enlace" => "",
                            "descripcion" => $MENSAJE_CORREO . " Número de pedido: " . $ID_PEDIDO,
                        ]
                    ]
                ]
            ];

            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];

            if($envio_response['Status'] !== 'success')
            {
                $codigo_error = "BDS-000018";
                $mensaje_error = "No se logró enviar un correo a " . $INFO_PEDIDO["EMAIL"];
                $tipo_error = "ENVIO DE CORREO";
                return false;
            }
        }

        return true;

    });

    if(!$respuesta)
    {
        $log_success = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $notificacion)
        {
            $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "ID_INSTANCIA",
                                            [
                                                "NOTIFICACION" => $notificacion
                                            ]
                                        );

            if(!$INSTANCIA || $INSTANCIA == 0 || $INSTANCIA == 1 || $INSTANCIA == null || $INSTANCIA == "")
            {
                $INSTANCIA = 192;
            }

            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "API" => "PRIVADA",
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/notificaciones/nadie_distribuye/",
                                    "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
                            );

            $error_info = $database->error();
            if($error_info[2])
            {
                error_log("Error al insertar en TBL_NODUM_SOPORTE_LOG_ERRORES: " . $error_info[2]);
                return false;
            }

            $id_error = $database->id();
            return true;
        });

        if(!$log_success)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error procesando la notificación",
                            "message" => "No se pudo procesar la notificación debido a un error interno."
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error procesando la notificación",
                            "message" => "No se pudo procesar la notificación debido a un error interno. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>{$id_error}</span></b>"
                        ];
        }
    }
    else
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Notificación procesada!",
                        "message" => "La notificación ha sido procesada correctamente."
                    ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
});

$router->map('POST', "$entidad/notificaciones/maurten/[a:notificacion]/", function ($notificacion) {
    global $database, $USUARIO, $mailjet, $mailjet_resources;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $nodum_api_info = "";
    $no_importante = false;

    function estilos_correo($mensaje, $tipo) {
        $estilos = [
            'PENDIENTE' => [
                'wrapper' => '<div style="margin: 22px; font-family: Arial, sans-serif; text-align: center;">',
                'titulo' => '<h3 style="margin: 0 0 15px 0; font-size: 20px; color: black; text-align: center;">¡El pago de tu pedido está siendo verificado!</h3>'
            ],
            'CANCELADO' => [
                'wrapper' => '<div style="margin: 22px; font-family: Arial, sans-serif; text-align: center;">',
                'titulo' => '<h3 style="margin: 0 0 15px 0; font-size: 20px; color: black; text-align: center;">¡No se ha podido procesar tu pago!</h3>'
            ]
        ];
        
        $estilo = $estilos[$tipo] ?? $estilos['PENDIENTE'];
        
        $html = $estilo['wrapper'];
        $html .= '<div style="display: inline-block; text-align: left;">';
        $html .= $estilo['titulo'];
        $html .= '<p style="margin: 0; font-size: 16px; line-height: 1.5; color: black; text-align: center;">' . $mensaje . '</p>';
        
        
    
        
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $notificacion, &$nodum_api_info, $USUARIO, $mailjet, $mailjet_resources, &$no_importante) 
    {
        $data = file_get_contents("php://input");
        $obj_data = json_decode($data, true);

        $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        "ID_INSTANCIA",
                                        [
                                            "NOTIFICACION" => $notificacion
                                        ]
        );

        if(!$INSTANCIA || $INSTANCIA == 0 || $INSTANCIA == 1 || $INSTANCIA == null || $INSTANCIA == "")
        {
            $INSTANCIA = 161;
        }

        $TOKEN = $database->get("TBL_SUPERADMIN_INSTANCIAS", "HASH",
                                    [
                                        "ID" => $INSTANCIA
                                    ]
        );

        if(!$TOKEN)
        {
            $TOKEN = "28d4041e633d904b28492257b3feb9c03e9";
        }

        $payment_id = $obj_data["data"]["id"];
        $user_id = $obj_data["user_id"] ?? null;

        error_log("Procesando notificación 'Nadie Distribuye' para el pago ID: $payment_id y User ID: $user_id");

        if(!$database->has("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["NOTIFICACION" => $notificacion]))
        {
            $codigo_error = "PAY-000012";
            $mensaje_error = "Notificación no encontrada: $notificacion";
            $tipo_error = "NOTIFICACION INVALIDA";
            http_response_code(404);
            return false;
        }

        $INFO_PEDIDO = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["ID", "ID_CARRITO", "EMAIL", "ESTATUS"], ["NOTIFICACION" => $notificacion]);

        if(in_array($INFO_PEDIDO["ESTATUS"], ["PREPARANDO", "ENVIADO", "ENTREGADO"]))
        {
            $codigo_error = "PAY-0000099";
            $mensaje_error = "Pedido ya procesado: $notificacion" . " -  Status: " . $INFO_PEDIDO["ESTATUS"] . " - Body: " . json_encode($obj_data);
            $no_importante = true;
            $tipo_error = "PEDIDO PAGADO";
            return false;
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000011";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$INFO_PEDIDO)
        {
            $codigo_error = "PAY-000013";
            $mensaje_error = "Pedido no encontrado: $notificacion";
            $tipo_error = "PEDIDO INVALIDO";
            return false;
        }

        $ID_CARRITO = $INFO_PEDIDO["ID_CARRITO"];
        $ID_PEDIDO = $INFO_PEDIDO["ID"];
        $mp_access_token = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "AccessToken"]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000012";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$mp_access_token)
        {
            $codigo_error = "PAY-000014";
            $mensaje_error = "Token de acceso no encontrado para la instancia: $INSTANCIA";
            $tipo_error = "TOKEN INVALIDO";
            http_response_code(404);
            return false;
        }

        $data_message = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "MENSAJES_NOTIFICACION_PEDIDOS_SITIO",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_message['info'] = json_decode($data_message['VALOR'], true);

        $ASUNTO_CORREO = null;
        $MENSAJE_CORREO = null;

        $es_notificacion_interna = empty($data);
        if($es_notificacion_interna)
        {
            error_log("Pago aprobado: $payment_id.");
            $es_aprobado = true;
            $USER_UUID_NOT_LOGGED_IN = $database->get(
                "TBL_NODUM_VENTAS_CARRITO", "UUID_USER_NOT_LOGGED_IN",
                [
                    "ID" => $ID_CARRITO
                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->update(
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                [
                    "ESTATUS" => "PREPARANDO",
                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                ],
                [
                    "NOTIFICACION" => $notificacion
                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000015";
                $mensaje_error = $error_info[2];
                $tipo_error = "update SQL";
                return false;
            }

            $pedido_info = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ID_CARRITO"
                                        ],
                                        [
                                            "ID" => $ID_PEDIDO
                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }


            $id_carrito = $pedido_info["ID_CARRITO"] ?? null;

            $carrito_info = $database->get("TBL_NODUM_VENTAS_CARRITO",
                                        [
                                            "ID_CUPON"
                                        ],
                                        [
                                            "ID" => $id_carrito,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                        ]
        );

        $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }



        $pedido_tipo= $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "TIPO", ["ID" => $ID_PEDIDO]);
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000022";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        if($pedido_tipo !== "PICKUP")
            {
                $dhl_result = generar_csv_dhl($database, $INSTANCIA, $ID_PEDIDO, 0, $USER_UUID_NOT_LOGGED_IN);

                if($dhl_result['response'] === 'success')
                {
                    $nodum_api_info = $dhl_result['message'] . ". Archivo: " . $dhl_result['filename'];
                    error_log("DHL CSV generado exitosamente: " . $dhl_result['filename']);
                }
                else
                {
                    $nodum_api_info = "Error en DHL: " . $dhl_result['message'];
                    error_log("Error en DHL: " . $dhl_result['message']);
                    $codigo_error = "API-000002";
                    $mensaje_error = $nodum_api_info;
                    $tipo_error = "API DHL";
                    return false;
                }
            }
            else
            {
                $nodum_api_info = "Pedido PICKUP - No requiere envío DHL";
                error_log("Pedido PICKUP detectado - ID: $ID_PEDIDO - No se envía a DHL");
            }

            // aqui empieza el correo personalisado 
            $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", 
                            [
                                "ID",
                                "ID_CARRITO",
                                "ID_DIRECCION",
                                "NOMBRE_CLIENTE",
                                "EMAIL",
                                "TELEFONO",
                                "COSTO_ENVIO",
                                "FECHA_CREACION",
                                "ID_ALMACEN",
                                "TIPO"
                            ], ["ID" => $ID_PEDIDO]);
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $dir = [];
            if (!empty($pedido["ID_DIRECCION"])) {
                $dir = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES", 
                                [
                                    "CALLE",
                                    "NUMERO_EXTERNO",
                                    "NUMERO_INTERNO",
                                    "COLONIA",
                                    "MUNICIPIO",
                                    "ESTADO",
                                    "CODIGO_POSTAL",
                                    "REFERENCIAS",
                                ],
                                [
                                    "ID" => $pedido["ID_DIRECCION"]
                                ]);

                $err = $database->error();
                if ($err[2]) {
                    $codigo_error = "BDS-EMAIL-002";
                    $mensaje_error = $err[2];
                    $tipo_error  = "CONSULTA SQL";
                    return false;
                }
            }

            $cupon_meta = $database->get("TBL_NODUM_VENTAS_CARRITO", 
                                    [
                                        "ID_CUPON"
                                    ], 
                                    [
                                        "ID"  => $ID_CARRITO,
                                        "ID_INSTANCIA"=> $INSTANCIA
                                    ]);

                $err = $database->error();
                if ($err[2]) {
                    $codigo_error = "BDS-EMAIL-003";
                    $mensaje_error = $err[2];
                    $tipo_error  = "CONSULTA SQL";
                    return false;
                }

                $descuento_carrito = 0.00;
                if (!empty($cupon_meta["ID_CUPON"])) 
                {
                    $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES", 
                                        [
                                            "TIPO","VALOR"
                                        ], 
                                        [
                                            "ID"  => $cupon_meta["ID_CUPON"],
                                            "ID_INSTANCIA"=> $INSTANCIA,
                                            "ACTIVO"  => 1,
                                            "ARCHIVADO" => 0
                                        ]);

                    $err = $database->error();
                    if ($err[2]) {
                        $codigo_error = "BDS-EMAIL-004";
                        $mensaje_error = $err[2];
                        $tipo_error  = "CONSULTA SQL";
                        return false;
                    }
                }

                $items = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO", 
                    [
                        "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                    ], 
                    [
                        "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD",
                        "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO",
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA",
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.ES_TARJETA_REGALO"
                    ], 
                    [
                        "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0,
                        "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_CARRITO" => $ID_CARRITO
                    ]);
                $err = $database->error();
                if ($err[2]) {
                    $codigo_error = "BDS-EMAIL-005";
                    $mensaje_error = $err[2];
                    $tipo_error  = "CONSULTA SQL";
                    return false;
                }

                $subtotal_carrito = 0.00;
                $lineas = [];
                $solo_tarjetas_regalo = true;
                if ($items) 
                {
                    foreach ($items as $it) 
                    {
                        $cant = (int)$it["CANTIDAD"];
                        $precio_unitario = !empty($it["PRECIO_UNITARIO"]) && floatval($it["PRECIO_UNITARIO"]) > 0 ? floatval($it["PRECIO_UNITARIO"]) : floatval($it["PRECIO_REFERENCIA"]);
                        $precio = $precio_unitario;
                        $totalL = round($cant * $precio, 2);
                        $subtotal_carrito += $totalL;
                        $lineas[] = [
                            "nombre" => $it["NOMBRE_PRODUCTO"],
                            "cantidad" => $cant,
                            "precio" => number_format($precio, 2, '.', ''),
                            "total"  => number_format($totalL, 2, '.', '')
                        ];
                        if(empty($it["ES_TARJETA_REGALO"]) || ($it["ES_TARJETA_REGALO"] != 1 && $it["ES_TARJETA_REGALO"] !== "1" && intval($it["ES_TARJETA_REGALO"]) !== 1))
                        {
                            $solo_tarjetas_regalo = false;
                        }
                    }
                }
                else
                {
                    $solo_tarjetas_regalo = false;
                }

                $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES",
                    [
                        "TIPO","VALOR","MAXIMO_DESCUENTO","CUPON"
                    ],
                    [
                        "ID" => $cupon_meta["ID_CUPON"],
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ACTIVO" => 1,
                        "ARCHIVADO" => 0
                    ]
                );

                if ($cupon["TIPO"] === "Porcentaje") 
                {
                    $descuento_carrito = $subtotal_carrito * ((float)$cupon["VALOR"] / 100);
                } else 
                {
                    $descuento_carrito = (float)$cupon["VALOR"];
                }
                if (!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0) 
                {
                    $descuento_carrito = min($descuento_carrito, (float)$cupon["MAXIMO_DESCUENTO"]);
                }

                $descuento_carrito = min($descuento_carrito, $subtotal_carrito);
                $descuento_carrito = round($descuento_carrito, 2);

                $isPickup = ($pedido['TIPO'] === 'PICKUP');
                $direccionBloque = '';
                $tituloDireccion = '';
            

                $costo_envio = (float)$pedido["COSTO_ENVIO"];
                $envio_texto = $costo_envio <= 0 ? "Envío gratuito" : "$" . number_format($costo_envio, 2, '.', '');
                $meses = [
                    'January' => 'enero',
                    'February' => 'febrero',
                    'March' => 'marzo',
                    'April' => 'abril',
                    'May' => 'mayo',
                    'June' => 'junio',
                    'July' => 'julio',
                    'August' => 'agosto',
                    'September' => 'septiembre',
                    'October' => 'octubre',
                    'November' => 'noviembre',
                    'December' => 'diciembre'
                ];

                $fechaPedido = $data['FECHA_PEDIDO'] ?? 'now';
                $timestamp = strtotime($fechaPedido);

                $mesIngles = date('F', $timestamp);
                $mesEspañol = $meses[$mesIngles];

                $orden_fecha = date('j', $timestamp) . ' de ' . $mesEspañol . ' de ' . date('Y', $timestamp);
                
                $total_calculado = $subtotal_carrito - $descuento_carrito + $costo_envio;
                $monto_pagado = 0.00;
                
                // Verificar si fue un pago con cupón del 100%
                $es_cupon_completo = false;
                $nota_cupon_completo = '';
                $total = round($total_calculado, 2);

                if ($isPickup)
                { 
                    $sucursal = $database->get("TBL_NODUM_INVENTARIO_ALMACENES",
                        [
                            "NOMBRE_ALMACEN",
                            "DIRECCION_ALMACEN",
                        ],
                        [
                            "ID" => $pedido['ID_ALMACEN']
                        ]
                    );
                    $err = $database->error();
                    if ($err[2]) {
                        $codigo_error = "BDS-EMAIL-006";
                        $mensaje_error = $err[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $direccionBloque =
                        htmlspecialchars($pedido['NOMBRE_CLIENTE']) . "<br>"
                        . nl2br(htmlspecialchars($sucursal['DIRECCION_ALMACEN'])) . "<br>"
                        . "Tel: "   . htmlspecialchars($pedido['TELEFONO']) . "<br>"
                        . "Email: " . htmlspecialchars($pedido['EMAIL']);

                    $tituloDireccion = 'Recoger en sucursal';
                    $envio_texto = 'Recoger en sucursal';
                    $costo_envio = 0.00;
                    
                    if ($es_cupon_completo) 
                    {
                        $total = 5.00; 
                    } else {
                        $total = round($subtotal_carrito - $descuento_carrito, 2);
                    }
                }
            else 
            { 
                $calle = $dir['CALLE']  ?? '';
                $numExt = $dir['NUMERO_EXTERNO']  ?? '';
                $numInt  = $dir['NUMERO_INTERNO']  ?? '';
                $linea = trim($numExt . ($numInt ? " Int $numInt" : ''));
                $colonia = $dir['COLONIA'] ?? '';
                $mun = $dir['MUNICIPIO']  ?? '';
                $estado = $dir['ESTADO']  ?? '';
                $cp = $dir['CODIGO_POSTAL'] ?? '';
                $refs = $dir['REFERENCIAS'] ?? '';

                $direccionBloque = htmlspecialchars($pedido['NOMBRE_CLIENTE']).'<br>'
                                . htmlspecialchars($calle).' '.$linea.'<br>'
                                . 'Col. '.htmlspecialchars($colonia).'<br>'
                                . htmlspecialchars($mun).', '.htmlspecialchars($estado).'<br>'
                                . 'C.P. '.htmlspecialchars($cp).'<br>'
                                . htmlspecialchars($refs).'<br>'
                                . 'Tel: '.htmlspecialchars($pedido['TELEFONO']).'<br>'
                                . 'Email: '.htmlspecialchars($pedido['EMAIL']);
                $tituloDireccion = 'Dirección de facturación / envío';
            }

            $tabla_lineas = '';
            foreach ($lineas as $l) {
                $tabla_lineas .= '<tr>'
                    . '<td style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . htmlspecialchars($l['nombre']) . '</td>'
                    . '<td align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $l['cantidad'] . '</td>'
                    . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333; min-width:100px; white-space:nowrap;">$' . $l['precio'] . '</td>'
                    . '</tr>';
            }

            $cupon_row = '';
            if (!empty($cupon_meta["ID_CUPON"]) && $cupon)
            {
                $cupon_nombre = !empty($cupon["CUPON"]) ? $cupon["CUPON"] : "Cupón";
                if($cupon["TIPO"] === "Porcentaje")
                {
                    $cupon_texto = "Cupón: " . $cupon_nombre . " (" . $cupon["VALOR"] . "%)";
                    if(!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0)
                    {
                        $cupon_texto .= " - Máx. $" . number_format($cupon["MAXIMO_DESCUENTO"], 2);
                    }
                }
                else
                {
                    $cupon_texto = "Cupón: " . $cupon_nombre . " ($" . number_format($cupon["VALOR"], 2) . ")";
                }
                $cupon_row = '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $cupon_texto . ':</td>'
                    . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">-$' . number_format($descuento_carrito, 2) . '</td></tr>';
            }

            $tabla_lineas .= '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Subtotal:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($subtotal_carrito, 2) . '</td></tr>'
                . $cupon_row
                . '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Envío:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">' . $envio_texto . '</td></tr>'
                . '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333;">Total:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($total, 2) . '</td></tr>';


            $id_pedido = (int)$pedido['ID'];

            $descripcion = <<<HTML
            <!DOCTYPE html>
            <html lang="es">
            <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                .section-padding {
                    padding-left: 40px;
                    padding-right: 40px;
                }
                @media only screen and (max-width: 620px) {
                    .container {
                        width: 100% !important;
                        padding: 20px !important;
                    }
                    .content, .product-table th, .product-table td {
                        font-size: 14px !important;
                    }
                    h1 {
                        font-size: 18px !important;
                    }
                    .product-table th, .product-table td {
                        padding: 8px !important;
                    }
                    .section-padding {
                        padding-left: 0;
                        padding-right: 0;
                    }
                }
            </style>
            </head>
            <body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif; background-color: #fff;">

            <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
            <tr><td align="center">
            <table class="container" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;width:600px;max-width:100%;padding:30px 40px;">

                <!-- Header -->
                <tr><td class="section-padding" style="text-align:center;padding-bottom:20px;">
                <h1 style="margin:0;font-size:22px;color:#333;">Hemos recibido la confirmación de tu pedido</h1>
                <p style="margin:10px 0 0;font-size:14px;color:#666;">En cuanto tu paquete esté listo para enviarse, recibirás más información.</p>
                <p style="font-size:13px;font-weight:bold;color:#333;margin-top:16px;">Orden #{$id_pedido} ({$orden_fecha})</p>
                </td></tr>

                <!-- Tabla de productos -->
                <tr><td class="section-padding">
                <table class="product-table" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-top:20px;border:1px solid #d9d9d9;">
                    <thead>
                    <tr style="background-color: #fff;">
                        <th align="left" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Producto</th>
                        <th align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Cantidad</th>
                        <th align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555; min-width:100px; white-space:nowrap;">Precio</th>
                    </tr>
                    </thead>
                    <tbody>
                    {$tabla_lineas}
                    </tbody>
                </table>
                </td></tr>
HTML;
                if(!$solo_tarjetas_regalo)
                {
                    $descripcion .= <<<HTML
                <!-- Dirección -->
                <tr><td class="section-padding" style="padding-top:30px;">
                <h3 style="margin:0 0 10px;font-size:15px;color:#333;font-weight:bold;">Dirección de facturación / envío</h3>
                <div style="border:1px solid #d9d9d9;padding:12px;font-size:14px;line-height:1.6;color:#333;">
                    {$direccionBloque}
                </div>
                </td></tr>
HTML;
                }
                $descripcion .= <<<HTML

                

            </table>
            </td></tr>
            </table>

            </body>
            </html>
HTML;


            $ASUNTO_CORREO = $data_message['info']['PAGADO']['ASUNTO'];
            $MENSAJE_CORREO = $descripcion;
        }
        else
        {

            MercadoPago\SDK::setAccessToken($mp_access_token);
            $payment = MercadoPago\Payment::find_by_id($payment_id);

            if($payment->external_reference !== "orden-" . $ID_PEDIDO)
            {
                $codigo_error = "PAY-000015";
                $mensaje_error = "Referencia externa no coincide. Posible intento de fraude. ID_PEDIDO: " . $ID_PEDIDO . " - payment_id: " . $payment_id . " - external_reference: " . $payment->external_reference;
                $tipo_error = "REFERENCIA INVALIDA";
                return false;
            }

            $es_aprobado=false;

            switch ($obj_data["type"]) {
                case "payment":
                    if($payment->status === "approved")
                    {
                        error_log("Pago aprobado: $payment_id.");
                        $USER_UUID_NOT_LOGGED_IN = $database->get(
                            "TBL_NODUM_VENTAS_CARRITO", "UUID_USER_NOT_LOGGED_IN",
                            [
                                "ID" => $ID_CARRITO
                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) {
                            $codigo_error = "BDS-000014";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        $es_aprobado = true;

                        $database->update(
                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                            [
                                "ESTATUS" => "PREPARANDO",
                                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                            ],
                            [
                                "NOTIFICACION" => $notificacion
                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = "BDS-000015";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "update SQL";
                            return false;
                        }

                        $pedido_info = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                    [
                                                        "ID_CARRITO"
                                                    ],
                                                    [
                                                        "ID" => $ID_PEDIDO
                                                    ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = "BDS-000014";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }


                        $id_carrito = $pedido_info["ID_CARRITO"] ?? null;

                        $carrito_info = $database->get("TBL_NODUM_VENTAS_CARRITO",
                                                    [
                                                        "ID_CUPON"
                                                    ],
                                                    [
                                                        "ID" => $id_carrito,
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                    ]
                    );

                    $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = "BDS-000014";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }



                    $pedido_tipo= $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "TIPO", ["ID" => $ID_PEDIDO]);
                        $error_info = $database->error();
                        if ($error_info[2]) {
                            $codigo_error = "BDS-000022";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                    if($pedido_tipo !== "PICKUP")
                        {
                            $dhl_result = generar_csv_dhl($database, $INSTANCIA, $ID_PEDIDO, 0, $USER_UUID_NOT_LOGGED_IN);

                            if($dhl_result['response'] === 'success')
                            {
                                $nodum_api_info = $dhl_result['message'] . ". Archivo: " . $dhl_result['filename'];
                                error_log("DHL CSV generado exitosamente: " . $dhl_result['filename']);
                            }
                            else
                            {
                                $nodum_api_info = "Error en DHL: " . $dhl_result['message'];
                                error_log("Error en DHL: " . $dhl_result['message']);
                                $codigo_error = "API-000002";
                                $mensaje_error = $nodum_api_info;
                                $tipo_error = "API DHL";
                                return false;
                            }
                        }
                        else
                        {
                            $nodum_api_info = "Pedido PICKUP - No requiere envío DHL";
                            error_log("Pedido PICKUP detectado - ID: $ID_PEDIDO - No se envía a DHL");
                        }


                        // aqui empieza el correo personalisado 
                        $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", 
                                        [
                                            "ID",
                                            "ID_CARRITO",
                                            "ID_DIRECCION",
                                            "NOMBRE_CLIENTE",
                                            "EMAIL",
                                            "TELEFONO",
                                            "COSTO_ENVIO",
                                            "FECHA_CREACION",
                                            "ID_ALMACEN",
                                            "TIPO"
                                        ], ["ID" => $ID_PEDIDO]);
                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = "BDS-000014";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        $dir = [];
                        if (!empty($pedido["ID_DIRECCION"])) {
                            $dir = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES", 
                                            [
                                                "CALLE",
                                                "NUMERO_EXTERNO",
                                                "NUMERO_INTERNO",
                                                "COLONIA",
                                                "MUNICIPIO",
                                                "ESTADO",
                                                "CODIGO_POSTAL",
                                                "REFERENCIAS",
                                            ],
                                            [
                                                "ID" => $pedido["ID_DIRECCION"]
                                            ]);

                            $err = $database->error();
                            if ($err[2]) {
                                $codigo_error = "BDS-EMAIL-002";
                                $mensaje_error = $err[2];
                                $tipo_error  = "CONSULTA SQL";
                                return false;
                            }
                        }

                        $cupon_meta = $database->get("TBL_NODUM_VENTAS_CARRITO", 
                                                [
                                                    "ID_CUPON"
                                                ], 
                                                [
                                                    "ID"  => $ID_CARRITO,
                                                    "ID_INSTANCIA"=> $INSTANCIA
                                                ]);

                            $err = $database->error();
                            if ($err[2]) {
                                $codigo_error = "BDS-EMAIL-003";
                                $mensaje_error = $err[2];
                                $tipo_error  = "CONSULTA SQL";
                                return false;
                            }

                            $descuento_carrito = 0.00;
                            if (!empty($cupon_meta["ID_CUPON"])) 
                            {
                                $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES", 
                                                    [
                                                        "TIPO","VALOR"
                                                    ], 
                                                    [
                                                        "ID"  => $cupon_meta["ID_CUPON"],
                                                        "ID_INSTANCIA"=> $INSTANCIA,
                                                        "ACTIVO"  => 1,
                                                        "ARCHIVADO" => 0
                                                    ]);

                                $err = $database->error();
                                if ($err[2]) {
                                    $codigo_error = "BDS-EMAIL-004";
                                    $mensaje_error = $err[2];
                                    $tipo_error  = "CONSULTA SQL";
                                    return false;
                                }
                            }

                            $items = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO", 
                                [
                                    "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                                ], 
                                [
                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD",
                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.ES_TARJETA_REGALO"
                                ], 
                                [
                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0,
                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_CARRITO" => $ID_CARRITO
                                ]);
                            $err = $database->error();
                            if ($err[2]) {
                                $codigo_error = "BDS-EMAIL-005";
                                $mensaje_error = $err[2];
                                $tipo_error  = "CONSULTA SQL";
                                return false;
                            }

                            $subtotal_carrito = 0.00;
                            $lineas = [];
                            $solo_tarjetas_regalo = true;
                            if ($items) 
                            {
                                foreach ($items as $it) 
                                {
                                    $cant = (int)$it["CANTIDAD"];
                                    $precio_unitario = !empty($it["PRECIO_UNITARIO"]) && floatval($it["PRECIO_UNITARIO"]) > 0 ? floatval($it["PRECIO_UNITARIO"]) : floatval($it["PRECIO_REFERENCIA"]);
                                    $precio = $precio_unitario;
                                    $totalL = round($cant * $precio, 2);
                                    $subtotal_carrito += $totalL;
                                    $lineas[] = [
                                        "nombre" => $it["NOMBRE_PRODUCTO"],
                                        "cantidad" => $cant,
                                        "precio" => number_format($precio, 2, '.', ''),
                                        "total"  => number_format($totalL, 2, '.', '')
                                    ];
                                    if(empty($it["ES_TARJETA_REGALO"]) || ($it["ES_TARJETA_REGALO"] != 1 && $it["ES_TARJETA_REGALO"] !== "1" && intval($it["ES_TARJETA_REGALO"]) !== 1))
                                    {
                                        $solo_tarjetas_regalo = false;
                                    }
                                }
                            }
                            else
                            {
                                $solo_tarjetas_regalo = false;
                            }

                            $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES",
                                [
                                    "TIPO","VALOR","MAXIMO_DESCUENTO","CUPON"
                                ],
                                [
                                    "ID" => $cupon_meta["ID_CUPON"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ACTIVO" => 1,
                                    "ARCHIVADO" => 0
                                ]
                            );

                            if ($cupon["TIPO"] === "Porcentaje") 
                            {
                                $descuento_carrito = $subtotal_carrito * ((float)$cupon["VALOR"] / 100);
                            } else 
                            {
                                $descuento_carrito = (float)$cupon["VALOR"];
                            }
                            if (!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0) 
                            {
                                $descuento_carrito = min($descuento_carrito, (float)$cupon["MAXIMO_DESCUENTO"]);
                            }

                            $descuento_carrito = min($descuento_carrito, $subtotal_carrito);
                            $descuento_carrito = round($descuento_carrito, 2);

                            $isPickup = ($pedido['TIPO'] === 'PICKUP');
                            $direccionBloque = '';
                            $tituloDireccion = '';
                        

                            $costo_envio = (float)$pedido["COSTO_ENVIO"];
                            $envio_texto = $costo_envio <= 0 ? "Envío gratuito" : "$" . number_format($costo_envio, 2, '.', '');
                            $meses = [
                                'January' => 'enero',
                                'February' => 'febrero',
                                'March' => 'marzo',
                                'April' => 'abril',
                                'May' => 'mayo',
                                'June' => 'junio',
                                'July' => 'julio',
                                'August' => 'agosto',
                                'September' => 'septiembre',
                                'October' => 'octubre',
                                'November' => 'noviembre',
                                'December' => 'diciembre'
                            ];

                            $fechaPedido = $data['FECHA_PEDIDO'] ?? 'now';
                            $timestamp = strtotime($fechaPedido);

                            $mesIngles = date('F', $timestamp);
                            $mesEspañol = $meses[$mesIngles];

                            $orden_fecha = date('j', $timestamp) . ' de ' . $mesEspañol . ' de ' . date('Y', $timestamp);
                            
                            $total_calculado = $subtotal_carrito - $descuento_carrito + $costo_envio;
                            $monto_pagado = (float)$payment->transaction_amount;
                            
                            // Verificar si fue un pago con cupón del 100%
                            $es_cupon_completo = false;
                            $nota_cupon_completo = '';
                            
                            if ($total_calculado <= 0) 
                            {
                                $es_cupon_completo = true;
                                if ($costo_envio > 0) 
                                {
                                    $total = $costo_envio;
                                    $nota_cupon_completo = '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;color:#666;font-style:italic;">* Tu cupón cubre el 100% de los productos. Solo pagas el envío.</td></tr>';
                                } else 
                                {
                                    $total = 5.00;
                                    $nota_cupon_completo = '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;color:#666;font-style:italic;">* Tu cupón cubre el 100% del pedido. Se cobra un monto mínimo de $5.00 para procesamiento.</td></tr>';
                                }
                            } else 
                            {
                                $total = round($total_calculado, 2);
                            }

                            if ($isPickup)
                            { 
                                $sucursal = $database->get("TBL_NODUM_INVENTARIO_ALMACENES",
                                    [
                                        "NOMBRE_ALMACEN",
                                        "DIRECCION_ALMACEN",
                                    ],
                                    [
                                        "ID" => $pedido['ID_ALMACEN']
                                    ]
                                );
                                $err = $database->error();
                                if ($err[2]) {
                                    $codigo_error = "BDS-EMAIL-006";
                                    $mensaje_error = $err[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }

                                $direccionBloque =
                                    htmlspecialchars($pedido['NOMBRE_CLIENTE']) . "<br>"
                                    . nl2br(htmlspecialchars($sucursal['DIRECCION_ALMACEN'])) . "<br>"
                                    . "Tel: "   . htmlspecialchars($pedido['TELEFONO']) . "<br>"
                                    . "Email: " . htmlspecialchars($pedido['EMAIL']);

                                $tituloDireccion = 'Recoger en sucursal';
                                $envio_texto = 'Recoger en sucursal';
                                $costo_envio = 0.00;
                                $total = round($subtotal_carrito - $descuento_carrito, 2);
                            }
                        else 
                        { 
                            $calle = $dir['CALLE']  ?? '';
                            $numExt = $dir['NUMERO_EXTERNO']  ?? '';
                            $numInt  = $dir['NUMERO_INTERNO']  ?? '';
                            $linea = trim($numExt . ($numInt ? " Int $numInt" : ''));
                            $colonia = $dir['COLONIA'] ?? '';
                            $mun = $dir['MUNICIPIO']  ?? '';
                            $estado = $dir['ESTADO']  ?? '';
                            $cp = $dir['CODIGO_POSTAL'] ?? '';
                            $refs = $dir['REFERENCIAS'] ?? '';

                            $direccionBloque = htmlspecialchars($pedido['NOMBRE_CLIENTE']).'<br>'
                                            . htmlspecialchars($calle).' '.$linea.'<br>'
                                            . 'Col. '.htmlspecialchars($colonia).'<br>'
                                            . htmlspecialchars($mun).', '.htmlspecialchars($estado).'<br>'
                                            . 'C.P. '.htmlspecialchars($cp).'<br>'
                                            . htmlspecialchars($refs).'<br>'
                                            . 'Tel: '.htmlspecialchars($pedido['TELEFONO']).'<br>'
                                            . 'Email: '.htmlspecialchars($pedido['EMAIL']);
                            $tituloDireccion = 'Dirección de facturación / envío';
                        }

                        $tabla_lineas = '';
                        foreach ($lineas as $l) {
                            $tabla_lineas .= '<tr>'
                                . '<td style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . htmlspecialchars($l['nombre']) . '</td>'
                                . '<td align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $l['cantidad'] . '</td>'
                                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333; min-width:100px; white-space:nowrap;">$' . $l['precio'] . '</td>'
                                . '</tr>';
                        }

                        $cupon_row = '';
                        if (!empty($cupon_meta["ID_CUPON"]) && $cupon)
                        {
                            $cupon_nombre = !empty($cupon["CUPON"]) ? $cupon["CUPON"] : "Cupón";
                            if($cupon["TIPO"] === "Porcentaje")
                            {
                                $cupon_texto = "Cupón: " . $cupon_nombre . " (" . $cupon["VALOR"] . "%)";
                                if(!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0)
                                {
                                    $cupon_texto .= " - Máx. $" . number_format($cupon["MAXIMO_DESCUENTO"], 2);
                                }
                            }
                            else
                            {
                                $cupon_texto = "Cupón: " . $cupon_nombre . " ($" . number_format($cupon["VALOR"], 2) . ")";
                            }
                            $cupon_row = '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $cupon_texto . ':</td>'
                                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">-$' . number_format($descuento_carrito, 2) . '</td></tr>';
                        }

                        $tabla_lineas .= '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Subtotal:</td>'
                            . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($subtotal_carrito, 2) . '</td></tr>'
                            . $cupon_row
                            . '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Envío:</td>'
                            . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">' . $envio_texto . '</td></tr>'
                            . '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333;">Total:</td>'
                            . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($total, 2) . '</td></tr>';

                        $id_pedido = (int)$pedido['ID'];

                        $descripcion = <<<HTML
                        <!DOCTYPE html>
                        <html lang="es">
                        <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <style>
                            .section-padding {
                                padding-left: 40px;
                                padding-right: 40px;
                            }
                            @media only screen and (max-width: 620px) {
                                .container {
                                    width: 100% !important;
                                    padding: 20px !important;
                                }
                                .content, .product-table th, .product-table td {
                                    font-size: 14px !important;
                                }
                                h1 {
                                    font-size: 18px !important;
                                }
                                .product-table th, .product-table td {
                                    padding: 8px !important;
                                }
                                .section-padding {
                                    padding-left: 0;
                                    padding-right: 0;
                                }
                            }
                        </style>
                        </head>
                        <body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif; background-color: #fff;">

                        <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
                        <tr><td align="center">
                        <table class="container" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;width:600px;max-width:100%;padding:30px 40px;">

                            <!-- Header -->
                            <tr><td class="section-padding" style="text-align:center;padding-bottom:20px;">
                            <h1 style="margin:0;font-size:22px;color:#333;">Hemos recibido la confirmación de tu pedido</h1>
                            <p style="margin:10px 0 0;font-size:14px;color:#666;">En cuanto tu paquete esté listo para enviarse, recibirás más información.</p>
                            <p style="font-size:13px;font-weight:bold;color:#333;margin-top:16px;">Orden #{$id_pedido} ({$orden_fecha})</p>
                            </td></tr>

                            <!-- Tabla de productos -->
                            <tr><td class="section-padding">
                            <table class="product-table" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-top:20px;border:1px solid #d9d9d9;">
                                <thead>
                                <tr style="background-color: #fff;">
                                    <th align="left" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Producto</th>
                                    <th align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Cantidad</th>
                                    <th align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555; min-width:100px; white-space:nowrap;">Precio</th>
                                </tr>
                                </thead>
                                <tbody>
                                {$tabla_lineas}
                                </tbody>
                            </table>
                            </td></tr>
HTML;
                            if(!$solo_tarjetas_regalo)
                            {
                                $descripcion .= <<<HTML
                            <!-- Dirección -->
                            <tr><td class="section-padding" style="padding-top:30px;">
                            <h3 style="margin:0 0 10px;font-size:15px;color:#333;font-weight:bold;">Dirección de facturación / envío</h3>
                            <div style="border:1px solid #d9d9d9;padding:12px;font-size:14px;line-height:1.6;color:#333;">
                                {$direccionBloque}
                            </div>
                            </td></tr>
HTML;
                            }
                            $descripcion .= <<<HTML

                            

                        </table>
                        </td></tr>
                        </table>

                        </body>
                        </html>
HTML;


                        $ASUNTO_CORREO = $data_message['info']['PAGADO']['ASUNTO'];
                        $MENSAJE_CORREO = $descripcion;
                    }
                    elseif(in_array($payment->status, ["in_process", "in_mediation", "pending"]))
                    {
                        error_log("Pago pendiente: $payment_id.");
                        $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                            [
                                                "ESTATUS" => "PENDIENTE",
                                                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                            ],
                                            [
                                                "NOTIFICACION" => $notificacion
                                            ]
                        );

                        $es_aprobado=true;

                        $error_info = $database->error();
                        if ($error_info[2]) {
                            $codigo_error = "BDS-000016";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "update SQL";
                            return false;
                        }
                        $ASUNTO_CORREO = $data_message['info']['PENDIENTE']['ASUNTO'];
                        $mensaje=$data_message['info']['PENDIENTE']['MENSAJE'];
                        $MENSAJE_CORREO = estilos_correo($mensaje, 'PENDIENTE');
                    }
                    elseif (in_array($payment->status, ["rejected", "cancelled", "refunded", "charged_back"]))
                    {
                        error_log("Pago rechazado o cancelado: $payment_id.");
                        $database->update(
                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                            [
                                "ESTATUS" => "CANCELADO",
                                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                            ],
                            [
                                "NOTIFICACION" => $notificacion
                            ]
                        );

                        $es_aprobado=false;

                        $error_info = $database->error();
                        if ($error_info[2]) {
                            $codigo_error = "BDS-000017";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "update SQL";
                            return false;
                        }

                        $ASUNTO_CORREO = $data_message['info']['CANCELADO']['ASUNTO'];
                        $mensaje = $data_message['info']['CANCELADO']['MENSAJE'];
                        $MENSAJE_CORREO = estilos_correo($mensaje, 'CANCELADO');
                    }
                    else
                    {
                        $codigo_error = "PAY-000016";
                        $mensaje_error = "Estado no manejado: {$payment->status}";
                        $tipo_error = "ESTADO INVALIDO";
                        http_response_code(400);
                        return false;
                    }
                    break;
                default:
                    $codigo_error = "PAY-000017";
                    $mensaje_error = "Tipo de notificación no manejado: {$obj_data["type"]}";
                    $tipo_error = "TIPO INVALIDO";
                    http_response_code(400);
                    return false;
            }
        }

        $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_COTIZACION",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000018";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_template['info'] = json_decode($data_template['VALOR'], true);

        $website_info = $database->get("TBL_WEBSITE_SITIOS", "EMAILS", ["ID_INSTANCIA" => $INSTANCIA]);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000020";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($ASUNTO_CORREO && $MENSAJE_CORREO && $data_template['info']['template_id'])
        {

            $template_a_usar= null;

            if($es_aprobado){
                $template_a_usar=$data_template['info']['template_id'];
            }
            else
            {
                $template_a_usar=7105559;
            }

            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => $data_template['info']['name']
                        ],
                        'To' => [
                            [
                                'Email' => $INFO_PEDIDO['EMAIL'],
                            ]
                        ],
                        'TemplateID' => $template_a_usar,
                        'TemplateLanguage' => true,
                        'Subject' => $ASUNTO_CORREO,
                        'Variables' => [
                            "enlace" => "https://maurten.mx/tienda",
                            "descripcion" => $MENSAJE_CORREO,
                        ]
                    ]
                ]
            ];

            if($es_aprobado)
            {
                $body['Messages'][0]['Bcc'] = [
                    [
                        'Email' => $website_info
                    ]
                ];
            }

            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];

            if ($envio_response['Status'] !== 'success') {
                $codigo_error = "BDS-000019";
                $mensaje_error = "No se logró enviar un correo a " . $INFO_PEDIDO["EMAIL"];
                $tipo_error = "ENVIO DE CORREO";
                return false;
            }
        }

        

        

        if ($pedido['TIPO'] === 'PICKUP' && $ASUNTO_CORREO && $MENSAJE_CORREO && $data_template['info']['template_id'])
        {
            $meses = [
                'January' => 'enero',
                'February' => 'febrero',
                'March' => 'marzo',
                'April' => 'abril',
                'May' => 'mayo',
                'June' => 'junio',
                'July' => 'julio',
                'August' => 'agosto',
                'September' => 'septiembre',
                'October' => 'octubre',
                'November' => 'noviembre',
                'December' => 'diciembre'
            ];

            $fechaPedido = $pedido['FECHA_CREACION'] ?? 'now';
            $timestamp = strtotime($fechaPedido);
            $mesIngles = date('F', $timestamp);
            $mesEspañol = $meses[$mesIngles];
            $orden_fecha = date('j', $timestamp) . ' de ' . $mesEspañol . ' de ' . date('Y', $timestamp);

            $sucursal = $database->get("TBL_NODUM_INVENTARIO_ALMACENES",
                [
                    "NOMBRE_ALMACEN",
                    "DIRECCION_ALMACEN",
                ],
                [
                    "ID" => $pedido['ID_ALMACEN']
                ]
            );

            $err = $database->error();
            if ($err[2]) {
                $codigo_error = "BDS-EMAIL-007";
                $mensaje_error = $err[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES",
                [
                    "TIPO","VALOR","MAXIMO_DESCUENTO","CUPON"
                ],
                [
                    "ID" => $cupon_meta["ID_CUPON"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ACTIVO" => 1,
                    "ARCHIVADO" => 0
                ]
            );

            $subtotal_carrito = 0.00;
            $lineas = [];
            if ($items) 
            {
                foreach ($items as $it) 
                {
                    $cant = (int)$it["CANTIDAD"];
                    $precio_unitario = !empty($it["PRECIO_UNITARIO"]) && floatval($it["PRECIO_UNITARIO"]) > 0 ? floatval($it["PRECIO_UNITARIO"]) : floatval($it["PRECIO_REFERENCIA"]);
                    $precio = $precio_unitario;
                    $totalL = round($cant * $precio, 2);
                    $subtotal_carrito += $totalL;
                    $lineas[] = [
                        "nombre" => $it["NOMBRE_PRODUCTO"],
                        "cantidad" => $cant,
                        "precio" => number_format($precio, 2, '.', ''),
                        "total"  => number_format($totalL, 2, '.', '')
                    ];
                }
            }

            $descuento_carrito = 0.00;
            if ($cupon["TIPO"] === "Porcentaje") 
            {
                $descuento_carrito = $subtotal_carrito * ((float)$cupon["VALOR"] / 100);
            } else 
            {
                $descuento_carrito = (float)$cupon["VALOR"];
            }
            if (!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0) 
            {
                $descuento_carrito = min($descuento_carrito, (float)$cupon["MAXIMO_DESCUENTO"]);
            }

            $descuento_carrito = min($descuento_carrito, $subtotal_carrito);
            $descuento_carrito = round($descuento_carrito, 2);

            $total = round($subtotal_carrito - $descuento_carrito, 2);

            $tabla_lineas = '';
            foreach ($lineas as $l) {
                $tabla_lineas .= '<tr>'
                    . '<td style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . htmlspecialchars($l['nombre']) . '</td>'
                    . '<td align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $l['cantidad'] . '</td>'
                    . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333; min-width:100px; white-space:nowrap;">$' . $l['precio'] . '</td>'
                    . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333; min-width:100px; white-space:nowrap;">$' . $l['total'] . '</td>'
                    . '</tr>';
            }

            $cupon_row = '';
            if (!empty($cupon_meta["ID_CUPON"]) && $cupon)
            {
                $cupon_nombre = !empty($cupon["CUPON"]) ? $cupon["CUPON"] : "Cupón";
                if($cupon["TIPO"] === "Porcentaje")
                {
                    $cupon_texto = "Cupón: " . $cupon_nombre . " (" . $cupon["VALOR"] . "%)";
                    if(!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0)
                    {
                        $cupon_texto .= " - Máx. $" . number_format($cupon["MAXIMO_DESCUENTO"], 2);
                    }
                }
                else
                {
                    $cupon_texto = "Cupón: " . $cupon_nombre . " ($" . number_format($cupon["VALOR"], 2) . ")";
                }
                $cupon_row = '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $cupon_texto . ':</td>'
                    . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">-$' . number_format($descuento_carrito, 2) . '</td></tr>';
            }

            $tabla_lineas .= '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Subtotal:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($subtotal_carrito, 2) . '</td></tr>'
                . $cupon_row
                . '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333;">Total:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($total, 2) . '</td></tr>';

            $id_pedido = (int)$pedido['ID'];

            $mensaje_pickup = <<<HTML
            <!DOCTYPE html>
            <html lang="es">
            <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                .section-padding {
                    padding-left: 40px;
                    padding-right: 40px;
                }
                @media only screen and (max-width: 620px) {
                    .container {
                        width: 100% !important;
                        padding: 20px !important;
                    }
                    .content, .product-table th, .product-table td {
                        font-size: 14px !important;
                    }
                    h1 {
                        font-size: 18px !important;
                    }
                    .product-table th, .product-table td {
                        padding: 8px !important;
                    }
                    .section-padding {
                        padding-left: 0;
                        padding-right: 0;
                    }
                }
            </style>
            </head>
            <body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif; background-color: #fff;">

            <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
            <tr><td align="center">
            <table class="container" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;width:600px;max-width:100%;padding:30px 40px;">

                <!-- Header -->
                <tr><td class="section-padding" style="text-align:center;padding-bottom:20px;">
                <h1 style="margin:0;font-size:22px;color:#333;">Confirmación de tu compra - Recolección en el Maratón CDMX 2025</h1>
                <p style="margin:10px 0 0;font-size:14px;color:#666;">Tu pedido ha sido confirmado y está listo para recolección.</p>
                <p style="font-size:13px;font-weight:bold;color:#333;margin-top:16px;">Orden #{$id_pedido} ({$orden_fecha})</p>
                </td></tr>

                <!-- Tabla de productos -->
                <tr><td class="section-padding">
                <table class="product-table" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-top:20px;border:1px solid #d9d9d9;">
                    <thead>
                    <tr style="background-color: #fff;">
                        <th align="left" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Producto</th>
                        <th align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Cantidad</th>
                        <th align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Precio Unit.</th>
                        <th align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
                    {$tabla_lineas}
                    </tbody>
                </table>
                </td></tr>

                <!-- Indicaciones de recolección -->
                <tr><td class="section-padding" style="padding-top:30px;">
                <h3 style="margin:0 0 10px;font-size:15px;color:#333;font-weight:bold;">Recolección de Race Pack en el Maratón CDMX 2025</h3>
                <div style="border:1px solid #d9d9d9;padding:12px;font-size:14px;line-height:1.6;color:#333;">
                    <p style="margin:0 0 10px;">La versión de este producto está disponible exclusivamente para su recolección en el stand de Maurten durante el Maratón de la Ciudad de México 2025.</p>
                    <p style="margin:0 0 10px;"><strong>La recolección de este pedido se realizará en el World Trade Center, en los Salones Mexica I y II:</strong></p>
                    <ul style="margin:10px 0;padding-left:20px;">
                        <li>Jueves 28 de agosto de 2025: 10:00 a 20:00 hrs.</li>
                        <li>Viernes 29 de agosto de 2025: 10:00 a 20:00 hrs.</li>
                        <li>Sábado 30 de agosto de 2025: 08:00 a 16:00 hrs.</li>
                    </ul>
                    <p style="margin:10px 0 0;font-weight:bold;color:#d32f2f;">Es indispensable presentar esta confirmación junto con tu número de orden para poder entregarte el producto.</p>
                </div>
                </td></tr>

                <!-- Datos del cliente -->
                <tr><td class="section-padding" style="padding-top:20px;">
                <h3 style="margin:0 0 10px;font-size:15px;color:#333;font-weight:bold;">Datos del cliente</h3>
                <div style="border:1px solid #d9d9d9;padding:12px;font-size:14px;line-height:1.6;color:#333;">
                    <strong>Nombre:</strong> {$pedido['NOMBRE_CLIENTE']}<br>
                    <strong>Teléfono:</strong> {$pedido['TELEFONO']}<br>
                    <strong>Email:</strong> {$pedido['EMAIL']}
                </div>
                </td></tr>

                <!-- Nota final -->
                <tr><td class="section-padding" style="padding-top:20px;">
                <div style="background-color:#f5f5f5;border-left:4px solid #000;padding:12px;font-size:14px;color:#333;">
                    <p style="margin:0;font-weight:bold;">Este correo es tu confirmación oficial para recoger tu Race Pack. Guarda este mensaje y preséntalo el día de la recolección.</p>
                </div>
                </td></tr>

               
            </table>
            </td></tr>
            </table>

            </body>
            </html>
HTML;

            $body_pickup = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => $data_template['info']['name']
                        ],
                        'To' => [
                            [
                                'Email' => $INFO_PEDIDO['EMAIL'],
                            ]
                        ],
                        'TemplateID' => $data_template['info']['template_id'],
                        'TemplateLanguage' => true,
                        'Subject' => "Confirmación de tu compra - Recolección en el Maratón CDMX 2025",
                        'Variables' => [
                            "enlace" => "https://maurten.mx/tienda",
                            "descripcion" => $mensaje_pickup,
                        ]
                    ]
                ]
            ];

            $email_result_pickup = $mailjet->post($mailjet_resources::$Email, ['body' => $body_pickup]);
            $envio_response_pickup = $email_result_pickup->getData()['Messages'][0];

            if($envio_response_pickup['Status'] !== 'success')
            {
                $codigo_error = "BDS-000022";
                $mensaje_error = "No se logró enviar el correo de recolección a " . $INFO_PEDIDO["EMAIL"];
                $tipo_error = "ENVIO DE CORREO RECOLECCION";
                return false;
            }
        }

        return true;
    });

    if(!$respuesta)
    {
        $log_success = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $notificacion, $mailjet, $mailjet_resources, &$no_importante)
        {
            $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO","ID_INSTANCIA",
                                            [
                                                "NOTIFICACION" => $notificacion
                                            ]
            );

            if(!$INSTANCIA || $INSTANCIA == 0 || $INSTANCIA == 1 || $INSTANCIA == null || $INSTANCIA == "")
            {
                $INSTANCIA = 161;
            }

            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "API" => "PRIVADA",
                                "TIPO" => $tipo_error,
                                "CODIGO" => $codigo_error,
                                "DESCRIPCION" => $mensaje_error,
                                "RUTA_SERVICIO" => "POST::/notificaciones/maurten/",
                                "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                "USUARIO_INCIDENCIA" => $USUARIO
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                error_log("Error al insertar en TBL_NODUM_SOPORTE_LOG_ERRORES: " . $error_info[2]);
                return false;
            }

            $id_error = $database->id();

            if($no_importante == false)
            {
                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name'=> 'Maurten - Error'
                            ],
                            'To' => [
                                [
                                    'Email' => "marcos.pool@clevercloud.mx",
                                ]
                            ],
                            'TemplateID' => 7105559,
                            'TemplateLanguage' => true,
                            'Subject' => "Error en notificación de Mercado Pago",
                            'Variables' => [
                                "enlace" => "",
                                "descripcion" => "Ha ocurrido un error en la notificación de Mercado Pago: " . $mensaje_error . " Número de pedido: " . $notificacion,
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];
            }

            return true;
        });

        if(!$log_success)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error procesando la notificación",
                            "message" => "No se pudo procesar la notificación debido a un error interno."
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error procesando la notificación",
                            "message" => "No se pudo procesar la notificación debido a un error interno. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>{$id_error}</span></b>"
                        ];
        }
    }
    else
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Notificación procesada!",
                        "message" => "La notificación ha sido procesada correctamente.",
                        "nodum" => $nodum_api_info
                    ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
});

//================== MERCADO PAGO PRUEBA ========================
$router->map('POST', "$entidad/notificaciones/openpay/maurten/", function(){

    global $database, $USUARIO, $mailjet, $mailjet_resources;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $no_importante = false;

    $data = file_get_contents("php://input");
    $obj_data = json_decode($data, true);

    $orden_id = intval(str_replace("orden-", "", $obj_data["transaction"]["order_id"]));

    function estilos_correo_maurten($mensaje, $tipo) {
        $estilos = [
            'PENDIENTE' => [
                'wrapper' => '<div style="margin: 22px; font-family: Arial, sans-serif; text-align: center;">',
                'titulo' => '<h3 style="margin: 0 0 15px 0; font-size: 20px; color: black; text-align: center;">¡El pago de tu pedido está siendo verificado!</h3>'
            ],
            'CANCELADO' => [
                'wrapper' => '<div style="margin: 22px; font-family: Arial, sans-serif; text-align: center;">',
                'titulo' => '<h3 style="margin: 0 0 15px 0; font-size: 20px; color: black; text-align: center;">¡No se ha podido procesar tu pago!</h3>'
            ]
        ];

        $estilo = $estilos[$tipo] ?? $estilos['PENDIENTE'];

        $html = $estilo['wrapper'];
        $html .= '<div style="display: inline-block; text-align: left;">';
        $html .= $estilo['titulo'];
        $html .= '<p style="margin: 0; font-size: 16px; line-height: 1.5; color: black; text-align: center;">' . $mensaje . '</p>';
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }

    function template_correo_tarjeta_regalo($nombre_destinatario, $nombre_comprador, $mensaje, $codigo_cupon, $monto) {
        $nombre_destinatario_esc = htmlspecialchars($nombre_destinatario);
        $nombre_comprador_esc = htmlspecialchars($nombre_comprador);
        $codigo_cupon_esc = htmlspecialchars($codigo_cupon);
        $monto_esc = htmlspecialchars($monto);

        $mensaje_html = '';
        if(!empty($mensaje))
        {
            $mensaje_html = '<tr><td class="section-padding" style="padding-top:20px; padding-bottom:20px;">';
            $mensaje_html .= '<div style="background-color: #f9f9f9; padding: 20px; border-left: 4px solid #333; border-radius: 4px;">';
            $mensaje_html .= '<p style="margin: 0; font-size: 15px; color: #555; font-style: italic; line-height: 1.6;">' . nl2br(htmlspecialchars($mensaje)) . '</p>';
            $mensaje_html .= '</div>';
            $mensaje_html .= '</td></tr>';
        }

        $html = '<!DOCTYPE html>';
        $html .= '<html lang="es">';
        $html .= '<head>';
        $html .= '<meta charset="UTF-8">';
        $html .= '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
        $html .= '<style>';
        $html .= '    .section-padding {';
        $html .= '        padding-left: 40px;';
        $html .= '        padding-right: 40px;';
        $html .= '    }';
        $html .= '    @media only screen and (max-width: 620px) {';
        $html .= '        .container {';
        $html .= '            width: 100% !important;';
        $html .= '            padding: 20px !important;';
        $html .= '        }';
        $html .= '        .content {';
        $html .= '            font-size: 14px !important;';
        $html .= '        }';
        $html .= '        h1 {';
        $html .= '            font-size: 18px !important;';
        $html .= '        }';
        $html .= '        .section-padding {';
        $html .= '            padding-left: 0;';
        $html .= '            padding-right: 0;';
        $html .= '        }';
        $html .= '    }';
        $html .= '</style>';
        $html .= '</head>';
        $html .= '<body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif; background-color: #fff;">';
        $html .= '<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">';
        $html .= '<tr><td align="center">';
        $html .= '<table class="container" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;width:600px;max-width:100%;padding:30px 40px;">';
        $html .= '<tr><td class="section-padding" style="text-align:center;padding-bottom:20px;">';
        $html .= '<h1 style="margin:0;font-size:22px;color:#333;">¡Tienes una tarjeta de regalo!</h1>';
        $html .= '</td></tr>';
        $html .= '<tr><td class="section-padding" style="padding-top:20px;">';
        $html .= '<p style="margin:0 0 15px 0;font-size:16px;color:#333;line-height:1.6;">Hola <strong>' . $nombre_destinatario_esc . '</strong>,</p>';
        $html .= '<p style="margin:0 0 20px 0;font-size:16px;color:#333;line-height:1.6;"><strong>' . $nombre_comprador_esc . '</strong> te ha regalado una tarjeta de regalo de Maurten por <strong>$' . $monto_esc . ' MXN</strong>.</p>';
        $html .= '</td></tr>';
        $html .= $mensaje_html;
        $html .= '<tr><td class="section-padding" style="padding-top:30px; padding-bottom:30px;">';
        $html .= '<div style="background-color: #333; color: #fff; padding: 30px; border-radius: 8px; text-align: center;">';
        $html .= '<p style="margin:0 0 15px 0;font-size:14px;color:#fff;text-transform:uppercase;letter-spacing:1px;">Código de tu tarjeta de regalo:</p>';
        $html .= '<p style="margin:0;font-size:32px;font-weight:bold;color:#fff;letter-spacing:3px;font-family:monospace;">' . $codigo_cupon_esc . '</p>';
        $html .= '</div>';
        $html .= '</td></tr>';
        $html .= '<tr><td class="section-padding" style="text-align:center;padding-top:20px;padding-bottom:30px;">';
        //$html .= '<a href="https://maurten.mx/tienda" style="display:inline-block;background-color:#333;color:#fff;padding:15px 40px;text-decoration:none;border-radius:5px;font-size:16px;font-weight:bold;">Canjear tarjeta de regalo</a>';
        $html .= '</td></tr>';
        $html .= '<tr><td class="section-padding" style="padding-top:20px;border-top:1px solid #e0e0e0;">';
        $html .= '<p style="margin:0;font-size:14px;color:#666;text-align:center;line-height:1.6;">Puedes usar este código en el checkout de tu próxima compra en <a href="https://maurten.mx" style="color:#333;text-decoration:none;">maurten.mx</a>.</p>';
        $html .= '</td></tr>';
        $html .= '</table>';
        $html .= '</td></tr>';
        $html .= '</table>';
        $html .= '</body>';
        $html .= '</html>';

        return $html;
    }


    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $mailjet, $mailjet_resources, &$orden_id, $obj_data, $data, &$no_importante)
    {

        $es_notificacion_interna = empty($data);

        $token = "28d4041e633d904b28492257b3feb9c03e9";
        $INSTANCIA = $database->get("TBL_SUPERADMIN_INSTANCIAS", "ID", ["HASH" => $token]);

        if(isset($obj_data["type"]) && $obj_data["type"] === "verification")
        {
            $codigo_error = "COD-000001";
            $mensaje_error = "Se insertó el codigo de verificacion exitosamente: " . json_encode($obj_data);
            $tipo_error = "CODIGO DE VERIFICACION";
            return false;
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000011";
            $mensaje_error = $error_info[2];
            $tipo_error = "CODIGO DE VERIFICACION";
            return false;
        }

        if(!isset($obj_data["transaction"]["order_id"] ) && !$es_notificacion_interna)
        {
            $codigo_error = "OPENPAY-000030";
            $mensaje_error = "No se encontró el order_id dentro de la notificación";
            $tipo_error = "NOTIFICACION INVALIDA";
            return false;
        }

        $orden_id = intval(str_replace("orden-", "", $obj_data["transaction"]["order_id"]));

        $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        "ID_INSTANCIA",
                                        [
                                            "ID" => $orden_id
                                        ]
        );

        if($es_notificacion_interna)
        {
            $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "ID_INSTANCIA",
                                        [
                                    "ID" => $_GET["orden"]
                                        ]
            );

            $orden_id = $_GET["orden"];
        }

        if(!$orden_id)
        {
            $codigo_error = "OPENPAY-000038";
            $mensaje_error = "Numero de orden no encontrado";
            $tipo_error = "NUMERO DE ORDEN NO ENCONTRADO";
            return false;
        }


        if(!$INSTANCIA || $INSTANCIA == 0 || $INSTANCIA == 1 || $INSTANCIA == null || $INSTANCIA == "")
        {
            $INSTANCIA = 161;
        }

        $TOKEN = $database->get("TBL_SUPERADMIN_INSTANCIAS", "HASH",
                                    [
                                        "ID" => $INSTANCIA
                                    ]
        );

        if(!$TOKEN)
        {
            $TOKEN = "28d4041e633d904b28492257b3feb9c03e9";
        }

        if(!$database->has("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["ID" => $orden_id]) && !$es_notificacion_interna)
        {
            $codigo_error = "OPENPAY-000031";
            $mensaje_error = "Notificación no encontrada: $orden_id";
            $tipo_error = "NOTIFICACION INVALIDA";
            return false;
        }

        $ID_PAGO = $obj_data["transaction"]["order_id"];
        $INFO_PEDIDO = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["ID"], ["ID" => $orden_id]);

        if("orden-" . $INFO_PEDIDO["ID"] !== $ID_PAGO && !$es_notificacion_interna)
        {
            $codigo_error = "OPENPAY-000032";
            $mensaje_error = "Pedido no coincide con el ID de pago: $orden_id" . " -  Status: " . $INFO_PEDIDO["ESTATUS"] . " - Posible intento de fraude" . " - ID de pago: " . $obj_data["transaction"]["order_id"];
            $tipo_error = "VALIDACION FRAUDE";
            return false;
        }


        $INFO_PEDIDO = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", ["ID", "ID_CARRITO", "EMAIL", "ESTATUS"], ["ID" => $orden_id]);

        if(in_array($INFO_PEDIDO["ESTATUS"], ["PREPARANDO", "ENVIADO", "ENTREGADO"]) && !$es_notificacion_interna)
        {
            $codigo_error = "OPENPAY-000032";
            $mensaje_error = "Pedido ya procesado: $orden_id" . " -  Status: " . $INFO_PEDIDO["ESTATUS"];
            $no_importante = true;
            $tipo_error = "PEDIDO PAGADO";
            return false;
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000011";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$INFO_PEDIDO && !$es_notificacion_interna)
        {
            $codigo_error = "OPENPAY-000033";
            $mensaje_error = "Pedido no encontrado: $orden_id";
            $tipo_error = "PEDIDO INVALIDO";
            return false;
        }

        $ID_CARRITO = $INFO_PEDIDO["ID_CARRITO"];
        $ID_PEDIDO = $INFO_PEDIDO["ID"];

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000012";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_message = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "MENSAJES_NOTIFICACION_PEDIDOS_SITIO",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000013";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_message['info'] = json_decode($data_message['VALOR'], true);

        $ASUNTO_CORREO = null;
        $MENSAJE_CORREO = null;

        $es_notificacion_interna = empty($data);
        if($es_notificacion_interna)
        {
            $orden = $_GET["orden"];
            $uuid = $_GET["uuid"];

            if(!$uuid || !$orden)
            {
                $codigo_error = "OPENPAY-000037";
                $mensaje_error = "UUID y Numero de orden no encontrados";
                $tipo_error = "UUID o Numero de orden no encontrados";
                return false;
            }

            $INSTANCIA = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "ID_INSTANCIA",
                                        [
                                            "ID" => $orden
                                        ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$INSTANCIA)
            {
                $codigo_error = "OPENPAY-000039";
                $mensaje_error = "Instancia no encontrada";
                $tipo_error = "INSTANCIA NO ENCONTRADA";
                return false;
            }

            $USER_UUID_NOT_LOGGED_IN = $database->get("TBL_NODUM_VENTAS_CARRITO", "UUID_USER_NOT_LOGGED_IN",
                                                        [
                                                            "UUID_USER_NOT_LOGGED_IN" => $uuid,
                                                            "ID_INSTANCIA" => $INSTANCIA
                                                        ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$USER_UUID_NOT_LOGGED_IN)
            {
                $codigo_error = "OPENPAY-000038";
                $mensaje_error = "UUID no encontrado";
                $tipo_error = "UUID NO ENCONTRADO";
                return false;
            }

            $orden_id = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "ID",
                                        [
                                            "ID" => $orden
                                        ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$orden_id)
            {
                $codigo_error = "OPENPAY-000038";
                $mensaje_error = "Numero de orden no encontrado";
                $tipo_error = "NUMERO DE ORDEN NO ENCONTRADO";
                return false;
            }

            $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                [
                                    "ESTATUS" => "PREPARANDO",
                                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                ],
                                [
                                    "ID" => $orden_id
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000015";
                $mensaje_error = $error_info[2];
                $tipo_error = "update SQL";
                return false;
            }

            $pedido_info = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ID_CARRITO"
                                        ],
                                        [
                                            "ID" => $orden_id
                                        ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$pedido_info)
            {
                $codigo_error = "OPENPAY-000034";
                $mensaje_error = "Pedido no encontrado: $orden_id";
                $tipo_error = "PEDIDO INVALIDO";
                return false;
            }

            $id_carrito = $pedido_info["ID_CARRITO"];

            $carrito_info = $database->get("TBL_NODUM_VENTAS_CARRITO",
                                        [
                                            "ID_CUPON"
                                        ],
                                        [
                                            "ID" => $id_carrito,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$carrito_info)
            {
                $codigo_error = "OPENPAY-000035";
                $mensaje_error = "Carrito no encontrado: $ID_CARRITO";
                $tipo_error = "CARRITO INVALIDO";
                return false;
            }


            $pedido_tipo= $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", "TIPO",
                                        [
                                            "ID" => $orden_id
                                        ]
            );

            if(!$pedido_tipo)
            {
                $codigo_error = "OPENPAY-000036";
                $mensaje_error = "Pedido tipo no encontrado: $orden_id";
                $tipo_error = "PEDIDO INVALIDO";
                return false;
            }

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000022";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $es_aprobado = true;

            if($pedido_tipo !== "PICKUP")
            {
                $dhl_result = generar_csv_dhl($database, $INSTANCIA, $ID_PEDIDO, 0, $USER_UUID_NOT_LOGGED_IN);

                if($dhl_result['response'] === 'success')
                {
                    $nodum_api_info = $dhl_result['message'] . ". Archivo: " . $dhl_result['filename'];
                    error_log("DHL CSV generado exitosamente: " . $dhl_result['filename']);
                }
                else
                {
                    $nodum_api_info = "Error en DHL: " . $dhl_result['message'];
                    error_log("Error en DHL: " . $dhl_result['message']);
                    $codigo_error = "API-000002";
                    $mensaje_error = $nodum_api_info;
                    $tipo_error = "API DHL";
                    return false;
                }
            }
            else
            {
                $nodum_api_info = "Pedido PICKUP - No requiere envío DHL - ID: $orden_id";
            }

            $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                    [
                                        "ID",
                                        "ID_CARRITO",
                                        "ID_DIRECCION",
                                        "NOMBRE_CLIENTE",
                                        "EMAIL",
                                        "TELEFONO",
                                        "COSTO_ENVIO",
                                        "FECHA_CREACION",
                                        "ID_ALMACEN",
                                        "TIPO"
                                    ],
                                    [
                                        "ID" => $orden_id
                                    ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $dir = [];
            if(!empty($pedido["ID_DIRECCION"]))
            {
                $dir = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES",
                                        [
                                            "CALLE",
                                            "NUMERO_EXTERNO",
                                            "NUMERO_INTERNO",
                                            "COLONIA",
                                            "MUNICIPIO",
                                            "ESTADO",
                                            "CODIGO_POSTAL",
                                            "REFERENCIAS",
                                        ],
                                        [
                                            "ID" => $pedido["ID_DIRECCION"]
                                        ]
                );

                if(!$dir)
                {
                    $codigo_error = "OPENPAY-000037";
                    $mensaje_error = "Dirección no encontrada - ID Pedido: $orden_id";
                    $tipo_error  = "CONSULTA SQL";
                    return false;
                }

                $err = $database->error();
                if($err[2])
                {
                    $codigo_error = "BDS-EMAIL-002";
                    $mensaje_error = $err[2];
                    $tipo_error  = "CONSULTA SQL";
                    return false;
                }
            }

            $cupon_meta = $database->get("TBL_NODUM_VENTAS_CARRITO",
                                        [
                                            "ID_CUPON"
                                        ],
                                        [
                                            "ID"  => $ID_CARRITO,
                                            "ID_INSTANCIA"=> $INSTANCIA
                                        ]
            );

            $err = $database->error();
            if($err[2])
            {
                $codigo_error = "OPENPAY-000038";
                $mensaje_error = $err[2];
                $tipo_error  = "CONSULTA SQL";
                return false;
            }

            $descuento_carrito = 0.00;

            if(!empty($cupon_meta["ID_CUPON"]))
            {
                $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES",
                                        [
                                            "TIPO","VALOR"
                                        ],
                                        [
                                            "ID"  => $cupon_meta["ID_CUPON"],
                                            "ID_INSTANCIA"=> $INSTANCIA,
                                            "ACTIVO"  => 1,
                                            "ARCHIVADO" => 0
                                        ]
                );

                $err = $database->error();
                if($err[2])
                {
                    $codigo_error = "OPENPAY-000039";
                    $mensaje_error = $err[2];
                    $tipo_error  = "CONSULTA SQL";
                    return false;
                }
            }

                $items = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO",
                                        [
                                            "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                                        ],
                                        [
                                            "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD",
                                            "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ES_TARJETA_REGALO"
                                        ],
                                        [
                                            "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0,
                                            "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_CARRITO" => $ID_CARRITO
                                        ]
                );

                $err = $database->error();
                if($err[2])
                {
                    $codigo_error = "OPENPAY-000040";
                    $mensaje_error = $err[2];
                    $tipo_error  = "CONSULTA SQL";
                    return false;
                }

                $subtotal_carrito = 0.00;
                $lineas = [];
                $solo_tarjetas_regalo = true;

                if($items)
                {
                    foreach ($items as $it)
                    {
                        $cant = (int)$it["CANTIDAD"];
                        $precio_unitario = !empty($it["PRECIO_UNITARIO"]) && floatval($it["PRECIO_UNITARIO"]) > 0 ? floatval($it["PRECIO_UNITARIO"]) : floatval($it["PRECIO_REFERENCIA"]);
                        $precio = $precio_unitario;
                        $totalL = round($cant * $precio, 2);
                        $subtotal_carrito += $totalL;
                        $lineas[] = [
                                        "nombre" => $it["NOMBRE_PRODUCTO"],
                                        "cantidad" => $cant,
                                        "precio" => number_format($precio, 2, '.', ''),
                                        "total"  => number_format($totalL, 2, '.', '')
                                    ];
                        if(empty($it["ES_TARJETA_REGALO"]) || ($it["ES_TARJETA_REGALO"] != 1 && $it["ES_TARJETA_REGALO"] !== "1" && intval($it["ES_TARJETA_REGALO"]) !== 1))
                        {
                            $solo_tarjetas_regalo = false;
                        }
                    }
                }
                else
                {
                    $solo_tarjetas_regalo = false;
                }

                $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES",
                                        [
                                            "TIPO","VALOR","MAXIMO_DESCUENTO","CUPON"
                                        ],
                                        [
                                            "ID" => $cupon_meta["ID_CUPON"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ACTIVO" => 1,
                                            "ARCHIVADO" => 0
                                        ]
                );

                if($cupon["TIPO"] === "Porcentaje")
                {
                    $descuento_carrito = $subtotal_carrito * ((float)$cupon["VALOR"] / 100);
                }
                else
                {
                    $descuento_carrito = (float)$cupon["VALOR"];
                }
                if(!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0)
                {
                    $descuento_carrito = min($descuento_carrito, (float)$cupon["MAXIMO_DESCUENTO"]);
                }

                $descuento_carrito = min($descuento_carrito, $subtotal_carrito);
                $descuento_carrito = round($descuento_carrito, 2);

                $isPickup = ($pedido['TIPO'] === 'PICKUP');
                $direccionBloque = '';
                $tituloDireccion = '';

                $costo_envio = (float)$pedido["COSTO_ENVIO"];
                $envio_texto = $costo_envio <= 0 ? "Envío gratuito" : "$" . number_format($costo_envio, 2, '.', '');
                $meses = [
                    'January' => 'enero',
                    'February' => 'febrero',
                    'March' => 'marzo',
                    'April' => 'abril',
                    'May' => 'mayo',
                    'June' => 'junio',
                    'July' => 'julio',
                    'August' => 'agosto',
                    'September' => 'septiembre',
                    'October' => 'octubre',
                    'November' => 'noviembre',
                    'December' => 'diciembre'
                ];

                $fechaPedido = $pedido['FECHA_CREACION'] ?? 'now';
                $timestamp = strtotime($fechaPedido);

                $mesIngles = date('F', $timestamp);
                $mesEspañol = $meses[$mesIngles];

                $orden_fecha = date('j', $timestamp) . ' de ' . $mesEspañol . ' de ' . date('Y', $timestamp);

                $total_calculado = $subtotal_carrito - $descuento_carrito + $costo_envio;
                $monto_pagado = 0.00;

                // Verificar si fue un pago con cupón del 100%
                $es_cupon_completo = false;
                $nota_cupon_completo = '';
                $total = round($total_calculado, 2);

                if($isPickup)
                {
                    $sucursal = $database->get("TBL_NODUM_INVENTARIO_ALMACENES",
                                                [
                                                    "NOMBRE_ALMACEN",
                                                    "DIRECCION_ALMACEN",
                                                ],
                                                [
                                                    "ID" => $pedido['ID_ALMACEN']
                                                ]
                    );

                    $err = $database->error();
                    if($err[2])
                    {
                        $codigo_error = "OPENPAY-000041";
                        $mensaje_error = $err[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $direccionBloque =
                        htmlspecialchars($pedido['NOMBRE_CLIENTE']) . "<br>"
                        . nl2br(htmlspecialchars($sucursal['DIRECCION_ALMACEN'])) . "<br>"
                        . "Tel: "   . htmlspecialchars($pedido['TELEFONO']) . "<br>"
                        . "Email: " . htmlspecialchars($pedido['EMAIL']);

                    $tituloDireccion = 'Recoger en sucursal';
                    $envio_texto = 'Recoger en sucursal';
                    $costo_envio = 0.00;

                    if($es_cupon_completo)
                    {
                        $total = 5.00;
                    }
                    else
                    {
                        $total = round($subtotal_carrito - $descuento_carrito, 2);
                    }
                }
            else
            {
                $calle = $dir['CALLE']  ?? '';
                $numExt = $dir['NUMERO_EXTERNO']  ?? '';
                $numInt  = $dir['NUMERO_INTERNO']  ?? '';
                $linea = trim($numExt . ($numInt ? " Int $numInt" : ''));
                $colonia = $dir['COLONIA'] ?? '';
                $mun = $dir['MUNICIPIO']  ?? '';
                $estado = $dir['ESTADO']  ?? '';
                $cp = $dir['CODIGO_POSTAL'] ?? '';
                $refs = $dir['REFERENCIAS'] ?? '';

                $direccionBloque = htmlspecialchars($pedido['NOMBRE_CLIENTE']).'<br>'
                                . htmlspecialchars($calle).' '.$linea.'<br>'
                                . 'Col. '.htmlspecialchars($colonia).'<br>'
                                . htmlspecialchars($mun).', '.htmlspecialchars($estado).'<br>'
                                . 'C.P. '.htmlspecialchars($cp).'<br>'
                                . htmlspecialchars($refs).'<br>'
                                . 'Tel: '.htmlspecialchars($pedido['TELEFONO']).'<br>'
                                . 'Email: '.htmlspecialchars($pedido['EMAIL']);
                $tituloDireccion = 'Dirección de facturación / envío';
            }

            $tabla_lineas = '';
            foreach ($lineas as $l)
            {
                $tabla_lineas  .= '<tr>'
                                . '<td style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . htmlspecialchars($l['nombre']) . '</td>'
                                . '<td align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $l['cantidad'] . '</td>'
                                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333; min-width:100px; white-space:nowrap;">$' . $l['precio'] . '</td>'
                                . '</tr>';
            }

            $cupon_row = '';
            if(!empty($cupon_meta["ID_CUPON"]) && $cupon)
            {
                $cupon_nombre = !empty($cupon["CUPON"]) ? $cupon["CUPON"] : "Cupón";
                if($cupon["TIPO"] === "Porcentaje")
                {
                    $cupon_texto = "Cupón: " . $cupon_nombre . " (" . $cupon["VALOR"] . "%)";
                    if(!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0)
                    {
                        $cupon_texto .= " - Máx. $" . number_format($cupon["MAXIMO_DESCUENTO"], 2);
                    }
                }
                else
                {
                    $cupon_texto = "Cupón: " . $cupon_nombre . " ($" . number_format($cupon["VALOR"], 2) . ")";
                }
                $cupon_row  = '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $cupon_texto . ':</td>'
                            . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">-$' . number_format($descuento_carrito, 2) . '</td></tr>';
            }

            $tabla_lineas .= '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Subtotal:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($subtotal_carrito, 2) . '</td></tr>'
                . $cupon_row
                . '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Envío:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">' . $envio_texto . '</td></tr>'
                . '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333;">Total:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($total, 2) . '</td></tr>';

            $id_pedido = (int)$pedido['ID'];

            $descripcion = <<<HTML
            <!DOCTYPE html>
            <html lang="es">
            <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                .section-padding {
                    padding-left: 40px;
                    padding-right: 40px;
                }
                @media only screen and (max-width: 620px) {
                    .container {
                        width: 100% !important;
                        padding: 20px !important;
                    }
                    .content, .product-table th, .product-table td {
                        font-size: 14px !important;
                    }
                    h1 {
                        font-size: 18px !important;
                    }
                    .product-table th, .product-table td {
                        padding: 8px !important;
                    }
                    .section-padding {
                        padding-left: 0;
                        padding-right: 0;
                    }
                }
            </style>
            </head>
            <body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif; background-color: #fff;">

            <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
            <tr><td align="center">
            <table class="container" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;width:600px;max-width:100%;padding:30px 40px;">

                <!-- Header -->
                <tr><td class="section-padding" style="text-align:center;padding-bottom:20px;">
                <h1 style="margin:0;font-size:22px;color:#333;">Hemos recibido la confirmación de tu pedido</h1>
                <p style="margin:10px 0 0;font-size:14px;color:#666;">En cuanto tu paquete esté listo para enviarse, recibirás más información.</p>
                <p style="font-size:13px;font-weight:bold;color:#333;margin-top:16px;">Orden #{$id_pedido} ({$orden_fecha})</p>
                </td></tr>

                <!-- Tabla de productos -->
                <tr><td class="section-padding">
                <table class="product-table" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-top:20px;border:1px solid #d9d9d9;">
                    <thead>
                    <tr style="background-color: #fff;">
                        <th align="left" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Producto</th>
                        <th align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Cantidad</th>
                        <th align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555; min-width:100px; white-space:nowrap;">Precio</th>
                    </tr>
                    </thead>
                    <tbody>
                    {$tabla_lineas}
                    </tbody>
                </table>
                </td></tr>
HTML;
                if(!$solo_tarjetas_regalo)
                {
                    $descripcion .= <<<HTML
                <!-- Dirección -->
                <tr><td class="section-padding" style="padding-top:30px;">
                <h3 style="margin:0 0 10px;font-size:15px;color:#333;font-weight:bold;">Dirección de facturación / envío</h3>
                <div style="border:1px solid #d9d9d9;padding:12px;font-size:14px;line-height:1.6;color:#333;">
                    {$direccionBloque}
                </div>
                </td></tr>
HTML;
                }
                $descripcion .= <<<HTML
            </table>
            </td></tr>
            </table>
            </body>
            </html>
HTML;

            $ASUNTO_CORREO = $data_message['info']['PAGADO']['ASUNTO'];
            $MENSAJE_CORREO = $descripcion;
        }
        else
        {

            $es_aprobado = false;

            switch($obj_data["type"])
            {
                case "charge.succeeded":
                    $carrito_data = $database->get("TBL_NODUM_VENTAS_CARRITO", 
                                                    [
                                                        "UUID_USER_NOT_LOGGED_IN",
                                                        "ID_USUARIO"
                                                    ],
                                                    [
                                                        "ID" => $ID_CARRITO
                                                    ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000042";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $USER_UUID_NOT_LOGGED_IN = $carrito_data["UUID_USER_NOT_LOGGED_IN"] ?? null;
                    $ID_USUARIO_CARRITO = $carrito_data["ID_USUARIO"] ?? null;

                    $es_aprobado = true;

                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ESTATUS" => "PREPARANDO",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "ID" => $ID_PEDIDO
                                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000043";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $pedido_info = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                [
                                                    "ID_CARRITO"
                                                ],
                                                [
                                                    "ID" => $ID_PEDIDO
                                                ]
                    );

                    if(!$pedido_info)
                    {
                        $codigo_error = "OPENPAY-000044";
                        $mensaje_error = "Pedido no encontrado: $ID_PEDIDO";
                        $tipo_error = "PEDIDO INVALIDO";
                        return false;
                    }

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000045";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $id_carrito = $pedido_info["ID_CARRITO"];

                    if(!$id_carrito)
                    {
                        $codigo_error = "OPENPAY-000046";
                        $mensaje_error = "ID de carrito no encontrado: $ID_PEDIDO";
                        $tipo_error = "ID DE CARRITO INVALIDO";
                        return false;
                    }

                    $carrito_info = $database->get("TBL_NODUM_VENTAS_CARRITO",
                                                [
                                                    "ID_CUPON"
                                                ],
                                                [
                                                    "ID" => $id_carrito,
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000047";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }


                    $pedido_tipo= $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO","TIPO",
                                                [
                                                    "ID" => $ID_PEDIDO
                                                ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000049";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($pedido_tipo !== "PICKUP")
                    {
                        $id_usuario_dhl = ($ID_USUARIO_CARRITO && $ID_USUARIO_CARRITO != 0) ? $ID_USUARIO_CARRITO : 0;
                        $dhl_result = generar_csv_dhl($database, $INSTANCIA, $ID_PEDIDO, $id_usuario_dhl, $USER_UUID_NOT_LOGGED_IN);

                        if($dhl_result['response'] === 'success')
                        {
                            $nodum_api_info = $dhl_result['message'] . ". Archivo: " . $dhl_result['filename'];
                            error_log("DHL CSV generado exitosamente: " . $dhl_result['filename']);
                        }
                        else
                        {
                            $nodum_api_info = "Error en DHL: " . $dhl_result['message'];
                            error_log("Error en DHL: " . $dhl_result['message']);
                            $codigo_error = "OPENPAY-000050";
                            $mensaje_error = $nodum_api_info;
                            $tipo_error = "API DHL";
                            return false;
                        }
                    }
                    else
                    {
                        $nodum_api_info = "Pedido PICKUP - No requiere envío DHL";
                    }

                    // Aqui empieza el correo personalisado
                    $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                            [
                                                "ID",
                                                "ID_CARRITO",
                                                "ID_DIRECCION",
                                                "NOMBRE_CLIENTE",
                                                "EMAIL",
                                                "TELEFONO",
                                                "COSTO_ENVIO",
                                                "FECHA_CREACION",
                                                "ID_ALMACEN",
                                                "TIPO"
                                            ],
                                            [
                                                "ID" => $ID_PEDIDO
                                            ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000053";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $dir = [];
                    if(!empty($pedido["ID_DIRECCION"]))
                    {
                        $dir = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES",
                                            [
                                                "CALLE",
                                                "NUMERO_EXTERNO",
                                                "NUMERO_INTERNO",
                                                "COLONIA",
                                                "MUNICIPIO",
                                                "ESTADO",
                                                "CODIGO_POSTAL",
                                                "REFERENCIAS",
                                            ],
                                            [
                                                "ID" => $pedido["ID_DIRECCION"]
                                            ]
                        );

                        $err = $database->error();
                        if($err[2])
                        {
                            $codigo_error = "BDS-EMAIL-002";
                            $mensaje_error = $err[2];
                            $tipo_error  = "CONSULTA SQL";
                            return false;
                        }
                    }

                    $cupon_meta = $database->get("TBL_NODUM_VENTAS_CARRITO",
                                                [
                                                    "ID_CUPON"
                                                ],
                                                [
                                                    "ID"  => $ID_CARRITO,
                                                    "ID_INSTANCIA"=> $INSTANCIA
                                                ]
                    );

                    $err = $database->error();
                    if ($err[2]) {
                        $codigo_error = "OPENPAY-000054";
                        $mensaje_error = $err[2];
                        $tipo_error  = "CONSULTA SQL";
                        return false;
                    }

                    $descuento_carrito = 0.00;
                    if(!empty($cupon_meta["ID_CUPON"]))
                    {
                        $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES",
                                            [
                                                "TIPO","VALOR"
                                            ],
                                            [
                                                "ID"  => $cupon_meta["ID_CUPON"],
                                                "ID_INSTANCIA"=> $INSTANCIA,
                                                "ACTIVO"  => 1,
                                                "ARCHIVADO" => 0
                                            ]);

                        $err = $database->error();
                        if ($err[2]) {
                            $codigo_error = "OPENPAY-000055";
                            $mensaje_error = $err[2];
                            $tipo_error  = "CONSULTA SQL";
                            return false;
                        }
                    }

                    $items = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO",
                                                [
                                                    "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                                                ],
                                                [
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD",
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO",
                                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA",
                                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.ES_TARJETA_REGALO"
                                                ],
                                                [
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0,
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_CARRITO" => $ID_CARRITO
                                                ]
                    );

                    $err = $database->error();
                    if($err[2])
                    {
                        $codigo_error = "OPENPAY-000056";
                        $mensaje_error = $err[2];
                        $tipo_error  = "CONSULTA SQL";
                        return false;
                    }

                    $subtotal_carrito = 0.00;
                    $lineas = [];
                    $solo_tarjetas_regalo = true;
                    if($items)
                    {
                        foreach ($items as $it)
                        {
                            $cant = (int)$it["CANTIDAD"];
                            $precio_unitario = !empty($it["PRECIO_UNITARIO"]) && floatval($it["PRECIO_UNITARIO"]) > 0 ? floatval($it["PRECIO_UNITARIO"]) : floatval($it["PRECIO_REFERENCIA"]);
                            $precio = $precio_unitario;
                            $totalL = round($cant * $precio, 2);
                            $subtotal_carrito += $totalL;
                            $lineas[] = [
                                            "nombre" => $it["NOMBRE_PRODUCTO"],
                                            "cantidad" => $cant,
                                            "precio" => number_format($precio, 2, '.', ''),
                                            "total"  => number_format($totalL, 2, '.', '')
                                        ];
                            if(empty($it["ES_TARJETA_REGALO"]) || ($it["ES_TARJETA_REGALO"] != 1 && $it["ES_TARJETA_REGALO"] !== "1" && intval($it["ES_TARJETA_REGALO"]) !== 1))
                            {
                                $solo_tarjetas_regalo = false;
                            }
                        }
                    }
                    else
                    {
                        $solo_tarjetas_regalo = false;
                    }

                    $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES",
                                            [
                                                "ID","TIPO","VALOR","MAXIMO_DESCUENTO","CUPON","ES_TARJETA_REGALO"
                                            ],
                                            [
                                                "ID" => $cupon_meta["ID_CUPON"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ACTIVO" => 1,
                                                "ARCHIVADO" => 0
                                            ]
                    );

                    $costo_envio_pedido = (float)$pedido["COSTO_ENVIO"] ?? 0;
                    
                    if($cupon["TIPO"] === "Porcentaje")
                    {
                        $descuento_carrito = $subtotal_carrito * ((float)$cupon["VALOR"] / 100);
                    }
                    else
                    {
                        $descuento_carrito = (float)$cupon["VALOR"];
                    }
                    if(!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0)
                    {
                        $descuento_carrito = min($descuento_carrito, (float)$cupon["MAXIMO_DESCUENTO"]);
                    }

                    if(!empty($cupon_meta["ID_CUPON"]) && !empty($cupon) && intval($cupon["ES_TARJETA_REGALO"]) === 1)
                    {
                        $valor_cupon_original = (float)$cupon["VALOR"];
                        $base_calculo_total = $subtotal_carrito + $costo_envio_pedido;
                        
                        $descuento_subtotal = min($valor_cupon_original, $subtotal_carrito);
                        $remanente_despues_subtotal = $valor_cupon_original - $descuento_subtotal;
                        $descuento_envio = min($remanente_despues_subtotal, $costo_envio_pedido);
                        $descuento_carrito = $descuento_subtotal + $descuento_envio;
                        $descuento_carrito = min($descuento_carrito, $base_calculo_total);
                        $descuento_carrito = round($descuento_carrito, 2);

                        $remanente = $valor_cupon_original - $descuento_carrito;
                        $remanente = round($remanente, 2);
                    }
                    else
                    {
                        $descuento_carrito = min($descuento_carrito, $subtotal_carrito);
                        $descuento_carrito = round($descuento_carrito, 2);
                    }

                    if($remanente > 0.01)
                    {
                            $tarjeta_regalo_original = $database->get("TBL_NODUM_VENTAS_TARJETA_REGALO",
                                [
                                    "NOMBRE_COMPRADOR",
                                    "NOMBRE_DESTINATARIO",
                                    "EMAIL_COMPRADOR",
                                    "EMAIL_DESTINATARIO",
                                    "MENSAJE"
                                ],
                                [
                                    "ID_CUPON" => $cupon["ID"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
                            );

                            $err = $database->error();
                            if(!$err[2] && $tarjeta_regalo_original)
                            {
                                $codigo_cupon_nuevo = "MAURTEN-" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8)) . "-" . date("Ymd");

                                $descripcion_completa = "Tarjeta de regalo de $" . number_format($remanente, 2) . " (remanente)";
                                $descripcion_completa .= " | Comprador: " . ($tarjeta_regalo_original["EMAIL_COMPRADOR"] ?? "");
                                $descripcion_completa .= " | Destinatario: " . ($tarjeta_regalo_original["NOMBRE_DESTINATARIO"] ?? "");
                                if(!empty($tarjeta_regalo_original["MENSAJE"]))
                                {
                                    $descripcion_completa .= " | Mensaje: " . substr($tarjeta_regalo_original["MENSAJE"], 0, 100) . (strlen($tarjeta_regalo_original["MENSAJE"]) > 100 ? "..." : "");
                                }

                                $id_cupon_nuevo = $database->insert("TBL_NODUM_VENTAS_CUPONES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "CUPON" => $codigo_cupon_nuevo,
                                        "DESCRIPCION" => $descripcion_completa,
                                        "TIPO" => "Cantidad",
                                        "VALOR" => $remanente,
                                        "MINIMO_COMPRA" => 0,
                                        "MAXIMO_DESCUENTO" => $remanente,
                                        "CONTADOR_USO" => 0,
                                        "LIMITE" => 1,
                                        "ES_TARJETA_REGALO" => 1,
                                        "ACTIVO" => 1,
                                        "ARCHIVADO" => 0,
                                        "VENTAS_PRODUCTOS" => "Ventas",
                                        "USUARIO_CREACION" => "sys"
                                    ]
                                );

                                $err = $database->error();
                                if($err[2])
                                {
                                }
                                else
                                {
                                    $database->insert("TBL_NODUM_VENTAS_TARJETA_REGALO",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_PEDIDO" => $ID_PEDIDO,
                                            "ID_CUPON" => $id_cupon_nuevo,
                                            "ID_CARRITO" => $ID_CARRITO,
                                            "NOMBRE_COMPRADOR" => $tarjeta_regalo_original["NOMBRE_COMPRADOR"],
                                            "NOMBRE_DESTINATARIO" => $tarjeta_regalo_original["NOMBRE_DESTINATARIO"],
                                            "EMAIL_COMPRADOR" => $tarjeta_regalo_original["EMAIL_COMPRADOR"],
                                            "EMAIL_DESTINATARIO" => $tarjeta_regalo_original["EMAIL_DESTINATARIO"],
                                            "MENSAJE" => $tarjeta_regalo_original["MENSAJE"],
                                            "ARCHIVADO" => 0,
                                            "USUARIO_CREACION" => "sys"
                                        ]
                                    );

                                    $err = $database->error();
                                    if($err[2])
                                    {
                                    }
                                    else
                                    {
                                        $template_tarjeta_remanente = template_correo_tarjeta_regalo(
                                            $tarjeta_regalo_original["NOMBRE_DESTINATARIO"],
                                            $tarjeta_regalo_original["NOMBRE_COMPRADOR"],
                                            "Tu tarjeta de regalo original tenía un valor de $" . number_format($valor_cupon_original, 2) . ". Se usaron $" . number_format($descuento_carrito, 2) . " y te queda un saldo de $" . number_format($remanente, 2) . " disponible en esta nueva tarjeta de regalo.",
                                            $codigo_cupon_nuevo,
                                            number_format($remanente, 2)
                                        );

                                        $template_id = $data_template['info']['template_id'] ?? null;
                                        $template_name = $data_template['info']['name'] ?? 'Maurten';

                                        $body_tarjeta_remanente = [
                                            'Messages' => [
                                                [
                                                    'From' => [
                                                        'Email' => 'noreplay@clevertechnology.com.mx',
                                                        'Name' => $template_name
                                                    ],
                                                    'To' => [
                                                        [
                                                            'Email' => $tarjeta_regalo_original["EMAIL_DESTINATARIO"],
                                                            'Name' => $tarjeta_regalo_original["NOMBRE_DESTINATARIO"]
                                                        ]
                                                    ],
                                                    'TemplateID' => $template_id,
                                                    'TemplateLanguage' => true,
                                                    'Subject' => 'Tienes un saldo disponible en tu tarjeta de regalo de Maurten',
                                                    'Variables' => [
                                                        "enlace" => "https://maurten.mx/tienda",
                                                        "descripcion" => $template_tarjeta_remanente,
                                                    ]
                                                ]
                                            ]
                                        ];

                                        if($template_id)
                                        {
                                            $email_result_remanente = $mailjet->post($mailjet_resources::$Email, ['body' => $body_tarjeta_remanente]);
                                            $envio_response_remanente = $email_result_remanente->getData()['Messages'][0];

                                            if($envio_response_remanente['Status'] !== 'success')
                                            {
                                                $error_msg = $envio_response_remanente['ErrorMessage'] ?? $envio_response_remanente['Status'] ?? 'Error desconocido';
                                            }
                                        }
                                    }
                                }
                            }

                            $database->update("TBL_NODUM_VENTAS_CUPONES",
                                [
                                    "ACTIVO" => 0,
                                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                ],
                                [
                                    "ID" => $cupon["ID"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
                        );

                        $err = $database->error();
                        if($err[2])
                        {
                        }
                    }
                    else
                    {
                        $database->update("TBL_NODUM_VENTAS_CUPONES",
                                [
                                    "ACTIVO" => 0,
                                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                ],
                                [
                                    "ID" => $cupon["ID"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
                        );

                        $err = $database->error();
                        if($err[2])
                        {
                        }
                    }

                    $isPickup = ($pedido['TIPO'] === 'PICKUP');
                    $direccionBloque = '';
                    $tituloDireccion = '';

                    $costo_envio = (float)$pedido["COSTO_ENVIO"];
                    $envio_texto = $costo_envio <= 0 ? "Envío gratuito" : "$" . number_format($costo_envio, 2, '.', '');
                    $meses = [
                                'January' => 'enero',
                                'February' => 'febrero',
                                'March' => 'marzo',
                                'April' => 'abril',
                                'May' => 'mayo',
                                'June' => 'junio',
                                'July' => 'julio',
                                'August' => 'agosto',
                                'September' => 'septiembre',
                                'October' => 'octubre',
                                'November' => 'noviembre',
                                'December' => 'diciembre'
                            ];

                    $fechaPedido = $data['FECHA_PEDIDO'] ?? 'now';
                    $timestamp = strtotime($fechaPedido);

                    $mesIngles = date('F', $timestamp);
                    $mesEspañol = $meses[$mesIngles];

                    $orden_fecha = date('j', $timestamp) . ' de ' . $mesEspañol . ' de ' . date('Y', $timestamp);

                    $total_calculado = $subtotal_carrito - $descuento_carrito + $costo_envio;
                    $monto_pagado = (float)$obj_data["transaction"]["amount"];

                    // Verificar si fue un pago con cupón del 100%
                    $es_cupon_completo = false;
                    $nota_cupon_completo = '';

                    if($total_calculado <= 0)
                    {
                        $es_cupon_completo = true;
                        if($costo_envio > 0)
                        {
                            $total = $costo_envio;
                            $nota_cupon_completo = '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;color:#666;font-style:italic;">* Tu cupón cubre el 100% de los productos. Solo pagas el envío.</td></tr>';
                        }
                        else
                        {
                            $total = 5.00;
                            $nota_cupon_completo = '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;color:#666;font-style:italic;">* Tu cupón cubre el 100% del pedido. Se cobra un monto mínimo de $5.00 para procesamiento.</td></tr>';
                        }
                    }
                    else
                    {
                        $total = round($total_calculado, 2);
                    }

                    if($isPickup)
                    {
                        $sucursal = $database->get("TBL_NODUM_INVENTARIO_ALMACENES",
                                                    [
                                                        "NOMBRE_ALMACEN",
                                                        "DIRECCION_ALMACEN",
                                                    ],
                                                    [
                                                        "ID" => $pedido['ID_ALMACEN']
                                                    ]
                        );

                        $err = $database->error();
                        if($err[2])
                        {
                            $codigo_error = "OPENPAY-000057";
                            $mensaje_error = $err[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        $direccionBloque =
                            htmlspecialchars($pedido['NOMBRE_CLIENTE']) . "<br>"
                            . nl2br(htmlspecialchars($sucursal['DIRECCION_ALMACEN'])) . "<br>"
                            . "Tel: "   . htmlspecialchars($pedido['TELEFONO']) . "<br>"
                            . "Email: " . htmlspecialchars($pedido['EMAIL']);

                        $tituloDireccion = 'Recoger en sucursal';
                        $envio_texto = 'Recoger en sucursal';
                        $costo_envio = 0.00;
                        $total = round($subtotal_carrito - $descuento_carrito, 2);
                    }
                    else
                    {
                        $calle = $dir['CALLE']  ?? '';
                        $numExt = $dir['NUMERO_EXTERNO']  ?? '';
                        $numInt  = $dir['NUMERO_INTERNO']  ?? '';
                        $linea = trim($numExt . ($numInt ? " Int $numInt" : ''));
                        $colonia = $dir['COLONIA'] ?? '';
                        $mun = $dir['MUNICIPIO']  ?? '';
                        $estado = $dir['ESTADO']  ?? '';
                        $cp = $dir['CODIGO_POSTAL'] ?? '';
                        $refs = $dir['REFERENCIAS'] ?? '';

                        $direccionBloque = htmlspecialchars($pedido['NOMBRE_CLIENTE']).'<br>'
                                        . htmlspecialchars($calle).' '.$linea.'<br>'
                                        . 'Col. '.htmlspecialchars($colonia).'<br>'
                                        . htmlspecialchars($mun).', '.htmlspecialchars($estado).'<br>'
                                        . 'C.P. '.htmlspecialchars($cp).'<br>'
                                        . htmlspecialchars($refs).'<br>'
                                        . 'Tel: '.htmlspecialchars($pedido['TELEFONO']).'<br>'
                                        . 'Email: '.htmlspecialchars($pedido['EMAIL']);
                        $tituloDireccion = 'Dirección de facturación / envío';
                    }

                    $tabla_lineas = '';
                    foreach ($lineas as $l)
                    {
                        $tabla_lineas .= '<tr>'
                            . '<td style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . htmlspecialchars($l['nombre']) . '</td>'
                            . '<td align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $l['cantidad'] . '</td>'
                            . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333; min-width:100px; white-space:nowrap;">$' . $l['precio'] . '</td>'
                            . '</tr>';
                    }

                    $cupon_row = '';
                    if(!empty($cupon_meta["ID_CUPON"]) && $cupon)
                    {
                        $cupon_nombre = !empty($cupon["CUPON"]) ? $cupon["CUPON"] : "Cupón";
                        if($cupon["TIPO"] === "Porcentaje")
                        {
                            $cupon_texto = "Cupón: " . $cupon_nombre . " (" . $cupon["VALOR"] . "%)";
                            if(!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0)
                            {
                                $cupon_texto .= " - Máx. $" . number_format($cupon["MAXIMO_DESCUENTO"], 2);
                            }
                        }
                        else
                        {
                            $cupon_texto = "Cupón: " . $cupon_nombre . " ($" . number_format($cupon["VALOR"], 2) . ")";
                        }
                        $cupon_row = '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $cupon_texto . ':</td>'
                            . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">-$' . number_format($descuento_carrito, 2) . '</td></tr>';
                    }

                    $tabla_lineas .= '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Subtotal:</td>'
                        . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($subtotal_carrito, 2) . '</td></tr>'
                        . $cupon_row
                        . '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Envío:</td>'
                        . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">' . $envio_texto . '</td></tr>'
                        . '<tr><td colspan="2" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333;">Total:</td>'
                        . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($total, 2) . '</td></tr>';

                    $id_pedido = (int)$pedido['ID'];

                    $descripcion = <<<HTML
                    <!DOCTYPE html>
                    <html lang="es">
                    <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <style>
                        .section-padding {
                            padding-left: 40px;
                            padding-right: 40px;
                        }
                        @media only screen and (max-width: 620px) {
                            .container {
                                width: 100% !important;
                                padding: 20px !important;
                            }
                            .content, .product-table th, .product-table td {
                                font-size: 14px !important;
                            }
                            h1 {
                                font-size: 18px !important;
                            }
                            .product-table th, .product-table td {
                                padding: 8px !important;
                            }
                            .section-padding {
                                padding-left: 0;
                                padding-right: 0;
                            }
                        }
                    </style>
                    </head>
                    <body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif; background-color: #fff;">

                    <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
                    <tr><td align="center">
                    <table class="container" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;width:600px;max-width:100%;padding:30px 40px;">

                        <!-- Header -->
                        <tr><td class="section-padding" style="text-align:center;padding-bottom:20px;">
                        <h1 style="margin:0;font-size:22px;color:#333;">Hemos recibido la confirmación de tu pedido</h1>
                        <p style="margin:10px 0 0;font-size:14px;color:#666;">En cuanto tu paquete esté listo para enviarse, recibirás más información.</p>
                        <p style="font-size:13px;font-weight:bold;color:#333;margin-top:16px;">Orden #{$id_pedido} ({$orden_fecha})</p>
                        </td></tr>

                        <!-- Tabla de productos -->
                        <tr><td class="section-padding">
                        <table class="product-table" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-top:20px;border:1px solid #d9d9d9;">
                            <thead>
                            <tr style="background-color: #fff;">
                                <th align="left" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Producto</th>
                                <th align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Cantidad</th>
                                <th align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555; min-width:100px; white-space:nowrap;">Precio</th>
                            </tr>
                            </thead>
                            <tbody>
                            {$tabla_lineas}
                            </tbody>
                        </table>
                        </td></tr>
HTML;
                        if(!$solo_tarjetas_regalo)
                        {
                            $descripcion .= <<<HTML
                        <!-- Dirección -->
                        <tr><td class="section-padding" style="padding-top:30px;">
                        <h3 style="margin:0 0 10px;font-size:15px;color:#333;font-weight:bold;">Dirección de facturación / envío</h3>
                        <div style="border:1px solid #d9d9d9;padding:12px;font-size:14px;line-height:1.6;color:#333;">
                            {$direccionBloque}
                        </div>
                        </td></tr>
HTML;
                        }
                        $descripcion .= <<<HTML
                    </table>
                    </td></tr>
                    </table>

                    </body>
                    </html>
HTML;

                    $ASUNTO_CORREO = $data_message['info']['PAGADO']['ASUNTO'];
                    $MENSAJE_CORREO = $descripcion;

                    $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                        [
                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                        ],
                        "*",
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_COTIZACION",
                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "TIPO" => "ERROR",
                                "CODIGO" => "DEBUG-EMAIL-TARJETA-000",
                                "DESCRIPCION" => "ERROR al obtener data_template. ID_PEDIDO: " . $ID_PEDIDO . " | Error: " . $error_info[2],
                                "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                "USUARIO_INCIDENCIA" => "sys"
                            ]
                        );
                    }
                    else if($data_template)
                    {
                        $data_template['info'] = json_decode($data_template['VALOR'], true);
                    }

                    $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "TIPO" => "INFORMACION",
                            "CODIGO" => "DEBUG-EMAIL-TARJETA-001",
                            "DESCRIPCION" => "Iniciando proceso de envío de correos de tarjeta de regalo. ID_PEDIDO: " . $ID_PEDIDO . " | data_template existe: " . ($data_template ? "SI" : "NO") . " | template_id: " . (isset($data_template['info']['template_id']) ? $data_template['info']['template_id'] : "NULL"),
                            "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                            "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                            "USUARIO_INCIDENCIA" => "sys"
                        ]
                    );

                    $tarjetas_regalo = $database->select("TBL_NODUM_VENTAS_TARJETA_REGALO",
                        [
                            "[>]TBL_NODUM_VENTAS_CUPONES" => ["ID_CUPON" => "ID"]
                        ],
                        [
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.ID",
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.ID_CUPON",
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.NOMBRE_COMPRADOR",
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.NOMBRE_DESTINATARIO",
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.EMAIL_COMPRADOR",
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.EMAIL_DESTINATARIO",
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.MENSAJE",
                            "TBL_NODUM_VENTAS_CUPONES.CUPON",
                            "TBL_NODUM_VENTAS_CUPONES.VALOR",
                            "TBL_NODUM_VENTAS_CUPONES.ACTIVO"
                        ],
                        [
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.ID_PEDIDO" => $ID_PEDIDO,
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.ID_INSTANCIA" => $INSTANCIA,
                            "TBL_NODUM_VENTAS_TARJETA_REGALO.ARCHIVADO" => 0
                        ]
                    );

                    $err = $database->error();
                    if($err[2])
                    {
                        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "TIPO" => "ERROR",
                                "CODIGO" => "DEBUG-EMAIL-TARJETA-002",
                                "DESCRIPCION" => "ERROR al obtener tarjetas de regalo. ID_PEDIDO: " . $ID_PEDIDO . " | Error: " . $err[2],
                                "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                "USUARIO_INCIDENCIA" => "sys"
                            ]
                        );
                        error_log("Error al obtener tarjetas de regalo: " . $err[2]);
                    }
                    else
                    {
                        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "TIPO" => "INFORMACION",
                                "CODIGO" => "DEBUG-EMAIL-TARJETA-003",
                                "DESCRIPCION" => "Tarjetas de regalo encontradas. ID_PEDIDO: " . $ID_PEDIDO . " | Total tarjetas: " . (is_array($tarjetas_regalo) ? count($tarjetas_regalo) : 0),
                                "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                "USUARIO_INCIDENCIA" => "sys"
                            ]
                        );

                        if($tarjetas_regalo && count($tarjetas_regalo) > 0)
                        {
                            foreach($tarjetas_regalo as $tarjeta)
                            {
                                if($tarjeta["ACTIVO"] == 1)
                                {
                                    continue;
                                }

                                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => "INFORMACION",
                                        "CODIGO" => "DEBUG-EMAIL-TARJETA-004",
                                        "DESCRIPCION" => "Procesando tarjeta de regalo. ID_TARJETA: " . $tarjeta["ID"] . " | ID_CUPON: " . $tarjeta["ID_CUPON"] . " | EMAIL_DESTINATARIO: " . $tarjeta["EMAIL_DESTINATARIO"] . " | NOMBRE_DESTINATARIO: " . $tarjeta["NOMBRE_DESTINATARIO"],
                                        "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                        "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                        "USUARIO_INCIDENCIA" => "sys"
                                    ]
                                );

                                $database->update("TBL_NODUM_VENTAS_CUPONES",
                                    [
                                        "ACTIVO" => 1,
                                        "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                    ],
                                    [
                                        "ID" => $tarjeta["ID_CUPON"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
                                );

                                $err = $database->error();
                                if($err[2])
                                {
                                    $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TIPO" => "ERROR",
                                            "CODIGO" => "DEBUG-EMAIL-TARJETA-005",
                                            "DESCRIPCION" => "ERROR al activar cupón. ID_CUPON: " . $tarjeta["ID_CUPON"] . " | Error: " . $err[2],
                                            "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                            "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                            "USUARIO_INCIDENCIA" => "sys"
                                        ]
                                    );
                                    error_log("Error al activar cupón de tarjeta de regalo: " . $err[2]);
                                }
                                else
                                {
                                    $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TIPO" => "INFORMACION",
                                            "CODIGO" => "DEBUG-EMAIL-TARJETA-006",
                                            "DESCRIPCION" => "Cupón activado exitosamente. ID_CUPON: " . $tarjeta["ID_CUPON"] . " | Generando template de correo...",
                                            "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                            "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                            "USUARIO_INCIDENCIA" => "sys"
                                        ]
                                    );

                                    $template_tarjeta = template_correo_tarjeta_regalo(
                                        $tarjeta["NOMBRE_DESTINATARIO"],
                                        $tarjeta["NOMBRE_COMPRADOR"],
                                        $tarjeta["MENSAJE"],
                                        $tarjeta["CUPON"],
                                        number_format($tarjeta["VALOR"], 2)
                                    );

                                    $template_id = $data_template['info']['template_id'] ?? null;
                                    $template_name = $data_template['info']['name'] ?? 'Maurten';

                                    $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TIPO" => "INFORMACION",
                                            "CODIGO" => "DEBUG-EMAIL-TARJETA-007",
                                            "DESCRIPCION" => "Template generado. template_id: " . ($template_id ?? "NULL") . " | template_name: " . $template_name . " | template_length: " . strlen($template_tarjeta) . " caracteres",
                                            "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                            "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                            "USUARIO_INCIDENCIA" => "sys"
                                        ]
                                    );

                                    $body_tarjeta = [
                                        'Messages' => [
                                            [
                                                'From' => [
                                                    'Email' => 'noreplay@clevertechnology.com.mx',
                                                    'Name' => $template_name
                                                ],
                                                'To' => [
                                                    [
                                                        'Email' => $tarjeta["EMAIL_DESTINATARIO"],
                                                        'Name' => $tarjeta["NOMBRE_DESTINATARIO"]
                                                    ]
                                                ],
                                                'TemplateID' => $template_id,
                                                'TemplateLanguage' => true,
                                                'Subject' => '¡Tienes una tarjeta de regalo de Maurten!',
                                                'Variables' => [
                                                    "enlace" => "https://maurten.mx/tienda",
                                                    "descripcion" => $template_tarjeta,
                                                ]
                                            ]
                                        ]
                                    ];

                                    if($template_id)
                                    {
                                        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TIPO" => "INFORMACION",
                                                "CODIGO" => "DEBUG-EMAIL-TARJETA-008",
                                                "DESCRIPCION" => "Enviando correo a: " . $tarjeta["EMAIL_DESTINATARIO"] . " | template_id: " . $template_id,
                                                "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                                "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                                "USUARIO_INCIDENCIA" => "sys"
                                            ]
                                        );

                                        $email_result_tarjeta = $mailjet->post($mailjet_resources::$Email, ['body' => $body_tarjeta]);
                                        $envio_response_tarjeta = $email_result_tarjeta->getData()['Messages'][0];

                                        if($envio_response_tarjeta['Status'] !== 'success')
                                        {
                                            $error_msg = $envio_response_tarjeta['ErrorMessage'] ?? $envio_response_tarjeta['Status'] ?? 'Error desconocido';
                                            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TIPO" => "ERROR",
                                                    "CODIGO" => "DEBUG-EMAIL-TARJETA-009",
                                                    "DESCRIPCION" => "ERROR al enviar correo. EMAIL_DESTINATARIO: " . $tarjeta["EMAIL_DESTINATARIO"] . " | Status: " . $envio_response_tarjeta['Status'] . " | Error: " . $error_msg,
                                                    "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                                    "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                                    "USUARIO_INCIDENCIA" => "sys"
                                                ]
                                            );
                                            error_log("Error al enviar correo de tarjeta de regalo a {$tarjeta['EMAIL_DESTINATARIO']}: " . $error_msg);
                                        }
                                        else
                                        {
                                            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TIPO" => "INFORMACION",
                                                    "CODIGO" => "DEBUG-EMAIL-TARJETA-010",
                                                    "DESCRIPCION" => "Correo enviado exitosamente. EMAIL_DESTINATARIO: " . $tarjeta["EMAIL_DESTINATARIO"] . " | Status: " . $envio_response_tarjeta['Status'],
                                                    "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                                    "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                                    "USUARIO_INCIDENCIA" => "sys"
                                                ]
                                            );
                                        }
                                    }
                                    else
                                    {
                                        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TIPO" => "ERROR",
                                                "CODIGO" => "DEBUG-EMAIL-TARJETA-011",
                                                "DESCRIPCION" => "NO se envió correo porque template_id es NULL. EMAIL_DESTINATARIO: " . $tarjeta["EMAIL_DESTINATARIO"] . " | data_template existe: " . (isset($data_template['info']) ? "SI" : "NO"),
                                                "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                                "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                                "USUARIO_INCIDENCIA" => "sys"
                                            ]
                                        );
                                    }
                                }
                            }
                        }
                        else
                        {
                            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => "INFORMACION",
                                    "CODIGO" => "DEBUG-EMAIL-TARJETA-012",
                                    "DESCRIPCION" => "No se encontraron tarjetas de regalo para este pedido. ID_PEDIDO: " . $ID_PEDIDO,
                                    "RUTA_SERVICIO" => "WEBHOOK::charge.succeeded",
                                    "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                    "USUARIO_INCIDENCIA" => "sys"
                                ]
                            );
                        }
                    }

                    break;

                case "charge.failed":

                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ESTATUS" => "CANCELADO",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "ID" => $ID_PEDIDO
                                        ]
                    );

                    $es_aprobado = false;

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000058";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $ASUNTO_CORREO = $data_message['info']['CANCELADO']['ASUNTO'];
                    $mensaje=$data_message['info']['CANCELADO']['MENSAJE'];
                    $MENSAJE_CORREO = estilos_correo_maurten($mensaje, 'CANCELADO');
                    break;

                case "charge.refunded":

                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                    [
                                        "ESTATUS" => "CANCELADO",
                                        "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                    ],
                                    [
                                        "ID" => $orden_id
                                    ]
                    );

                    $es_aprobado = false;

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000059";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $ASUNTO_CORREO = $data_message['info']['CANCELADO']['ASUNTO'];
                    $mensaje = $data_message['info']['CANCELADO']['MENSAJE'];
                    $MENSAJE_CORREO = estilos_correo_maurten($mensaje, 'CANCELADO');
                    break;
                case "payout.failed":

                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "ESTATUS" => "CANCELADO",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "ID" => $orden_id
                                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000060";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "update SQL";
                        return false;
                    }

                    $es_aprobado = false;
                    break;

                default:

                    $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "API" => "PRIVADA",
                                        "TIPO" => "INFORMACION",
                                        "CODIGO" => "OPENPAY-000100",
                                        "DESCRIPCION" => json_encode($obj_data),
                                        "RUTA_SERVICIO" => "POST::/notificaciones/openpay/maurten/",
                                        "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                                        "USUARIO_INCIDENCIA" => "WEBHOOK"
                                    ]
                                );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "OPENPAY-000101";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "INSERTAR EN LA TABLA DE LOG DE ERRORES";
                        return false;
                    }
                    break;
            }
        }

        $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                        ],
                                        "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_COTIZACION",
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "OPENPAY-000061";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_template['info'] = json_decode($data_template['VALOR'], true);

        $website_info = $database->get("TBL_WEBSITE_SITIOS", "EMAILS", ["ID_INSTANCIA" => $INSTANCIA]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "OPENPAY-000062";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($ASUNTO_CORREO && $MENSAJE_CORREO && $data_template['info']['template_id'])
        {

            $template_a_usar= null;

            if($es_aprobado)
            {
                $template_a_usar=$data_template['info']['template_id'];
            }
            else
            {
                $template_a_usar = 7105559;
            }

            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => $data_template['info']['name']
                        ],
                        'To' => [
                            [
                                'Email' => $INFO_PEDIDO['EMAIL'],
                            ]
                        ],
                        'TemplateID' => $template_a_usar,
                        'TemplateLanguage' => true,
                        'Subject' => $ASUNTO_CORREO,
                        'Variables' => [
                            "enlace" => "https://maurten.mx/tienda",
                            "descripcion" => $MENSAJE_CORREO,
                        ]
                    ]
                ]
            ];

            if($es_aprobado)
            {
                $body['Messages'][0]['Bcc'] = [
                    [
                        'Email' => $website_info
                    ]
                ];
            }

            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];

            if($envio_response['Status'] !== 'success')
            {
                $codigo_error = "OPENPAY-000063";
                $mensaje_error = "No se logró enviar un correo a " . $INFO_PEDIDO["EMAIL"] . " - " . $envio_response['Status'] . " - " . $envio_response['ErrorMessage'];
                $tipo_error = "ENVIO DE CORREO";
                return false;
            }
        }

        if($pedido['TIPO'] === 'PICKUP' && $ASUNTO_CORREO && $MENSAJE_CORREO && $data_template['info']['template_id'])
        {
            $meses = [
                        'January' => 'enero',
                        'February' => 'febrero',
                        'March' => 'marzo',
                        'April' => 'abril',
                        'May' => 'mayo',
                        'June' => 'junio',
                        'July' => 'julio',
                        'August' => 'agosto',
                        'September' => 'septiembre',
                        'October' => 'octubre',
                        'November' => 'noviembre',
                        'December' => 'diciembre'
                    ];

            $fechaPedido = $pedido['FECHA_CREACION'] ?? 'now';
            $timestamp = strtotime($fechaPedido);
            $mesIngles = date('F', $timestamp);
            $mesEspañol = $meses[$mesIngles];
            $orden_fecha = date('j', $timestamp) . ' de ' . $mesEspañol . ' de ' . date('Y', $timestamp);

            $sucursal = $database->get("TBL_NODUM_INVENTARIO_ALMACENES",
                                    [
                                        "NOMBRE_ALMACEN",
                                        "DIRECCION_ALMACEN",
                                    ],
                                    [
                                        "ID" => $pedido['ID_ALMACEN']
                                    ]
            );

            $err = $database->error();
            if($err[2])
            {
                $codigo_error = "OPENPAY-000064";
                $mensaje_error = $err[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $cupon = $database->get("TBL_NODUM_VENTAS_CUPONES",
                                [
                                    "TIPO","VALOR","MAXIMO_DESCUENTO","CUPON"
                                ],
                                [
                                    "ID" => $cupon_meta["ID_CUPON"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ACTIVO" => 1,
                                    "ARCHIVADO" => 0
                                ]
            );

            $subtotal_carrito = 0.00;
            $lineas = [];
            if($items)
            {
                foreach ($items as $it)
                {
                    $cant = (int)$it["CANTIDAD"];
                    $precio_unitario = !empty($it["PRECIO_UNITARIO"]) && floatval($it["PRECIO_UNITARIO"]) > 0 ? floatval($it["PRECIO_UNITARIO"]) : floatval($it["PRECIO_REFERENCIA"]);
                    $precio = $precio_unitario;
                    $totalL = round($cant * $precio, 2);
                    $subtotal_carrito += $totalL;
                    $lineas[] = [
                        "nombre" => $it["NOMBRE_PRODUCTO"],
                        "cantidad" => $cant,
                        "precio" => number_format($precio, 2, '.', ''),
                        "total"  => number_format($totalL, 2, '.', '')
                    ];
                }
            }

            $descuento_carrito = 0.00;
            if($cupon["TIPO"] === "Porcentaje")
            {
                $descuento_carrito = $subtotal_carrito * ((float)$cupon["VALOR"] / 100);
            }
            else
            {
                $descuento_carrito = (float)$cupon["VALOR"];
            }
            if(!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0)
            {
                $descuento_carrito = min($descuento_carrito, (float)$cupon["MAXIMO_DESCUENTO"]);
            }

            $descuento_carrito = min($descuento_carrito, $subtotal_carrito);
            $descuento_carrito = round($descuento_carrito, 2);

            $total = round($subtotal_carrito - $descuento_carrito, 2);

            $tabla_lineas = '';
            foreach ($lineas as $l) {
                $tabla_lineas .= '<tr>'
                    . '<td style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . htmlspecialchars($l['nombre']) . '</td>'
                    . '<td align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $l['cantidad'] . '</td>'
                    . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333; min-width:100px; white-space:nowrap;">$' . $l['precio'] . '</td>'
                    . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333; min-width:100px; white-space:nowrap;">$' . $l['total'] . '</td>'
                    . '</tr>';
            }

            $cupon_row = '';
            if(!empty($cupon_meta["ID_CUPON"]) && $cupon)
            {
                $cupon_nombre = !empty($cupon["CUPON"]) ? $cupon["CUPON"] : "Cupón";
                if($cupon["TIPO"] === "Porcentaje")
                {
                    $cupon_texto = "Cupón: " . $cupon_nombre . " (" . $cupon["VALOR"] . "%)";
                    if(!empty($cupon["MAXIMO_DESCUENTO"]) && $cupon["MAXIMO_DESCUENTO"] > 0)
                    {
                        $cupon_texto .= " - Máx. $" . number_format($cupon["MAXIMO_DESCUENTO"], 2);
                    }
                }
                else
                {
                    $cupon_texto = "Cupón: " . $cupon_nombre . " ($" . number_format($cupon["VALOR"], 2) . ")";
                }
                $cupon_row = '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">' . $cupon_texto . ':</td>'
                    . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">-$' . number_format($descuento_carrito, 2) . '</td></tr>';
            }

            $tabla_lineas .= '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:14px;color:#333;">Subtotal:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($subtotal_carrito, 2) . '</td></tr>'
                . $cupon_row
                . '<tr><td colspan="3" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333;">Total:</td>'
                . '<td align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:16px;font-weight:bold;color:#333; min-width:100px; white-space:nowrap;">$' . number_format($total, 2) . '</td></tr>';

            $id_pedido = (int)$pedido['ID'];

            $mensaje_pickup = <<<HTML
            <!DOCTYPE html>
            <html lang="es">
            <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                .section-padding {
                    padding-left: 40px;
                    padding-right: 40px;
                }
                @media only screen and (max-width: 620px) {
                    .container {
                        width: 100% !important;
                        padding: 20px !important;
                    }
                    .content, .product-table th, .product-table td {
                        font-size: 14px !important;
                    }
                    h1 {
                        font-size: 18px !important;
                    }
                    .product-table th, .product-table td {
                        padding: 8px !important;
                    }
                    .section-padding {
                        padding-left: 0;
                        padding-right: 0;
                    }
                }
            </style>
            </head>
            <body style="margin:0;padding:0;font-family:Arial,Helvetica,sans-serif; background-color: #fff;">

            <table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
            <tr><td align="center">
            <table class="container" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;width:600px;max-width:100%;padding:30px 40px;">

                <!-- Header -->
                <tr><td class="section-padding" style="text-align:center;padding-bottom:20px;">
                <h1 style="margin:0;font-size:22px;color:#333;">Confirmación de tu compra - Recolección en el Maratón CDMX 2025</h1>
                <p style="margin:10px 0 0;font-size:14px;color:#666;">Tu pedido ha sido confirmado y está listo para recolección.</p>
                <p style="font-size:13px;font-weight:bold;color:#333;margin-top:16px;">Orden #{$id_pedido} ({$orden_fecha})</p>
                </td></tr>

                <!-- Tabla de productos -->
                <tr><td class="section-padding">
                <table class="product-table" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-top:20px;border:1px solid #d9d9d9;">
                    <thead>
                    <tr style="background-color: #fff;">
                        <th align="left" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Producto</th>
                        <th align="center" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Cantidad</th>
                        <th align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Precio Unit.</th>
                        <th align="right" style="padding:10px;border:1px solid #d9d9d9;font-size:12px;font-weight:bold;color:#555;">Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
                    {$tabla_lineas}
                    </tbody>
                </table>
                </td></tr>

                <!-- Indicaciones de recolección -->
                <tr><td class="section-padding" style="padding-top:30px;">
                <h3 style="margin:0 0 10px;font-size:15px;color:#333;font-weight:bold;">Recolección de Race Pack en el Maratón CDMX 2025</h3>
                <div style="border:1px solid #d9d9d9;padding:12px;font-size:14px;line-height:1.6;color:#333;">
                    <p style="margin:0 0 10px;">La versión de este producto está disponible exclusivamente para su recolección en el stand de Maurten durante el Maratón de la Ciudad de México 2025.</p>
                    <p style="margin:0 0 10px;"><strong>La recolección de este pedido se realizará en el World Trade Center, en los Salones Mexica I y II:</strong></p>
                    <ul style="margin:10px 0;padding-left:20px;">
                        <li>Jueves 28 de agosto de 2025: 10:00 a 20:00 hrs.</li>
                        <li>Viernes 29 de agosto de 2025: 10:00 a 20:00 hrs.</li>
                        <li>Sábado 30 de agosto de 2025: 08:00 a 16:00 hrs.</li>
                    </ul>
                    <p style="margin:10px 0 0;font-weight:bold;color:#d32f2f;">Es indispensable presentar esta confirmación junto con tu número de orden para poder entregarte el producto.</p>
                </div>
                </td></tr>

                <!-- Datos del cliente -->
                <tr><td class="section-padding" style="padding-top:20px;">
                <h3 style="margin:0 0 10px;font-size:15px;color:#333;font-weight:bold;">Datos del cliente</h3>
                <div style="border:1px solid #d9d9d9;padding:12px;font-size:14px;line-height:1.6;color:#333;">
                    <strong>Nombre:</strong> {$pedido['NOMBRE_CLIENTE']}<br>
                    <strong>Teléfono:</strong> {$pedido['TELEFONO']}<br>
                    <strong>Email:</strong> {$pedido['EMAIL']}
                </div>
                </td></tr>

                <!-- Nota final -->
                <tr><td class="section-padding" style="padding-top:20px;">
                <div style="background-color:#f5f5f5;border-left:4px solid #000;padding:12px;font-size:14px;color:#333;">
                    <p style="margin:0;font-weight:bold;">Este correo es tu confirmación oficial para recoger tu Race Pack. Guarda este mensaje y preséntalo el día de la recolección.</p>
                </div>
                </td></tr>
            </table>
            </td></tr>
            </table>
            </body>
            </html>
HTML;

            $body_pickup = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => $data_template['info']['name']
                        ],
                        'To' => [
                            [
                                'Email' => $INFO_PEDIDO['EMAIL'],
                            ]
                        ],
                        'TemplateID' => $data_template['info']['template_id'],
                        'TemplateLanguage' => true,
                        'Subject' => "Confirmación de tu compra - Recolección en el Maratón CDMX 2025",
                        'Variables' => [
                            "enlace" => "https://maurten.mx/tienda",
                            "descripcion" => $mensaje_pickup,
                        ]
                    ]
                ]
            ];

            $email_result_pickup = $mailjet->post($mailjet_resources::$Email, ['body' => $body_pickup]);
            $envio_response_pickup = $email_result_pickup->getData()['Messages'][0];

            if($envio_response_pickup['Status'] !== 'success')
            {
                $codigo_error = "OPENPAY-000065";
                $mensaje_error = "No se logró enviar el correo de recolección a " . $INFO_PEDIDO["EMAIL"];
                $tipo_error = "ENVIO DE CORREO RECOLECCION";
                return false;
            }
        }

        return true;
    });


    if(!$respuesta)
    {
        $log_success = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $orden_id, $no_importante, $mailjet, $mailjet_resources)
        {

            $token = "28d4041e633d904b28492257b3feb9c03e9";
            $INSTANCIA = $database->get("TBL_SUPERADMIN_INSTANCIAS", "ID", ["HASH" => $token]);

            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "API" => "PRIVADA",
                                "TIPO" => $tipo_error,
                                "CODIGO" => $codigo_error,
                                "DESCRIPCION" => $mensaje_error,
                                "RUTA_SERVICIO" => "POST::/notificaciones/openpay/maurten/",
                                "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                error_log("Error al insertar en TBL_NODUM_SOPORTE_LOG_ERRORES: " . $error_info[2]);
                return false;
            }

            $id_error = $database->id();

            if($no_importante == false)
            {
                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name'=> 'Open Pay - Error'
                            ],
                            'To' => [
                                [
                                    'Email' => "marcos.pool@clevercloud.mx",
                                ]
                            ],
                            'TemplateID' => 7105559,
                            'TemplateLanguage' => true,
                            'Subject' => "Error en notificación de Open Pay",
                            'Variables' => [
                                "enlace" => "",
                                "descripcion" => "Ha ocurrido un error en la notificación de Open Pay: " . $mensaje_error . " Número de pedido: " . $orden_id . " Codigo de error: " . $codigo_error,
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];
            }

            return true;
        });

        if(!$log_success)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error procesando la notificación",
                            "message" => "No se pudo procesar la notificación debido a un error interno. Codigo de error: " . $codigo_error . " - Mensaje de error: " . $mensaje_error
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error procesando la notificación",
                            "message" => "Codigo de error: " . $codigo_error . " - Mensaje de error: " . $mensaje_error . " - ID de error: " . $id_error
                        ];
        }
    }
    else
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Notificación procesada!",
                        "message" => "La notificación ha sido procesada correctamente.",
                    ];
    }

    echo json_encode($response);
}, $entidad."_openpay_maurten_notificaciones");

/* Esta function hace todo lo que hacia el endpoint de dhl */
function generar_csv_dhl($database, $INSTANCIA, $id_orden, $id_usuario, $uuid) 
{
    $info_carrito = [];
    $carrito = [];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $csv_response = [];

    if(!$id_usuario || $id_usuario === 'null') 
    {
        if(!$uuid || $uuid === 'null') 
        {
            $uuid = uniqid('user_' . time(), true);
        }
    } 
    else 
    {
        $uuid = null;
    }

    if(!$id_orden) 
    {
        return [
                    'response' => 'error',
                    'message' => "SOP-00142 - No se encontró el ID de la orden",
                    'error_code' => "SOP-00142",
                    'error_type' => "PARAMETROS FALTANTES",
                    'order_id' => $id_orden
                ];
    }

    $carrito_id = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", 
                            "ID_CARRITO", 
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID" => $id_orden,
                                "ARCHIVADO" => 0
                            ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        return [
                    'response' => 'error',
                    'message' => "BDS-000080 - Error en la consulta: " . $error_info[2],
                    'error_code' => "BDS-000080",
                    'error_type' => "CONSULTA SQL",
                    'order_id' => $id_orden
                ];
    }

    if(!$carrito_id) 
    {
        return [
                    'response' => 'error',
                    'message' => "SOP-00143 - No se encontró el ID del carrito",
                    'error_code' => "SOP-00143",
                    'error_type' => "VALIDACION CARRITO",
                    'order_id' => $id_orden
                ];
    }

    $productos_carrito = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO",
        [
            "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
        ],
        [
            "TBL_NODUM_INVENTARIO_PRODUCTOS.ES_TARJETA_REGALO"
        ],
        [
            "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_CARRITO" => $carrito_id,
            "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0
        ]
    );

    $error_info = $database->error();
    if($error_info[2])
    {
        error_log("Error al verificar tarjetas de regalo en carrito: " . $error_info[2]);
    }

    if($productos_carrito && count($productos_carrito) > 0)
    {
        $solo_tarjetas_regalo = true;
        foreach($productos_carrito as $producto)
        {
            $es_tarjeta = isset($producto['ES_TARJETA_REGALO']) && 
                          ($producto['ES_TARJETA_REGALO'] == 1 || $producto['ES_TARJETA_REGALO'] === "1" || intval($producto['ES_TARJETA_REGALO']) === 1);
            if(!$es_tarjeta)
            {
                $solo_tarjetas_regalo = false;
                break;
            }
        }

        if($solo_tarjetas_regalo)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "API" => "WEBHOOK",
                    "TIPO" => "INFORMACION",
                    "CODIGO" => "DHL-SKIP-001",
                    "DESCRIPCION" => "Pedido solo contiene tarjetas de regalo - No se envía a DHL. ID_PEDIDO: " . $id_orden . " | ID_CARRITO: " . $carrito_id,
                    "RUTA_SERVICIO" => "generar_csv_dhl",
                    "UBICACION_ARCHIVO" => "mp-ecommerce.php",
                    "USUARIO_INCIDENCIA" => $id_usuario ?? "SISTEMA"
                ]
            );

            return [
                'response' => 'success',
                'message' => "Pedido solo contiene tarjetas de regalo - No requiere envío DHL",
                'filename' => null,
                'order_id' => $id_orden,
                'skip_reason' => 'SOLO_TARJETAS_REGALO'
            ];
        }
    }

    if(!$id_usuario || $id_usuario == 'null' || $id_usuario == "" || $id_usuario == null || $id_usuario == 0) 
    {
        $carrito_validado = $database->get("TBL_NODUM_VENTAS_CARRITO", 
                                    "ID", 
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID" => $carrito_id,
                                        "UUID_USER_NOT_LOGGED_IN" => $uuid
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            return [
                        'response' => 'error',
                        'message' => "BDS-000081 - Error en la consulta: " . $error_info[2],
                        'error_code' => "BDS-000081",
                        'error_type' => "CONSULTA SQL",
                        'carrito_id' => $carrito_id,
                        'uuid' => $uuid
                    ];
        }
    } 
    else 
    {
        $carrito_validado = $database->get("TBL_NODUM_VENTAS_CARRITO", 
                                    "ID", 
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID" => $carrito_id,
                                        "ID_USUARIO" => $id_usuario
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            return [
                        'response' => 'error',
                        'message' => "BDS-000082 - Error en la consulta: " . $error_info[2],
                        'error_code' => "BDS-000082",
                        'error_type' => "CONSULTA SQL",
                        'carrito_id' => $carrito_id,
                        'id_usuario' => $id_usuario
                    ];
        }
    }

    if(!$carrito_validado) 
    {
        return [
                    'response' => 'error',
                    'message' => "SOP-00144 - El carrito no pertenece a este usuario.",
                    'error_code' => "SOP-00144",
                    'error_type' => "VALIDACION CARRITO",
                    'order_id' => $id_orden
                ];
    }

    $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", 
                        [
                            "NOMBRE_CLIENTE",
                            "EMAIL",
                            "TELEFONO",
                            "ID_DIRECCION",
                            "ID_ALMACEN",
                            "FECHA_CREACION",
                            "NOTIFICACION",
                            "COSTO_ENVIO"
                        ], 
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_CARRITO" => $carrito_id,
                            "ARCHIVADO" => 0
                        ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        return [
                    'response' => 'error',
                    'message' => "BDS-000083 - Error en la consulta: " . $error_info[2],
                    'error_code' => "BDS-000083",
                    'error_type' => "CONSULTA SQL",
                    'carrito_id' => $carrito_id
                ];
    }

    $direccion = [
                    "ESTADO" => "",
                    "MUNICIPIO" => "",
                    "COLONIA" => "",
                    "CALLE" => "",
                    "NUMERO_INTERNO" => "",
                    "NUMERO_EXTERNO" => "",
                    "CODIGO_POSTAL" => "",
                    "REFERENCIAS" => "",
                    "CALLE_1" => "",
                    "CALLE_2" => "",
                    "INDICACIONES" => "",
                    "NOMBRE_ALMACEN" => "",
                    "DIRECCION_ALMACEN" => "",
                    "TIPO_ALMACEN" => ""
                ];

    if($pedido) 
    {
        if($pedido["ID_DIRECCION"])
        {
            $direccion_pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES", 
                                            [
                                                "ESTADO", "MUNICIPIO", "COLONIA", "CALLE", "NUMERO_INTERNO",
                                                "NUMERO_EXTERNO", "CODIGO_POSTAL", "REFERENCIAS", "CALLE_1",
                                                "CALLE_2", "INDICACIONES"
                                            ], 
                                            [
                                                "ID" => $pedido["ID_DIRECCION"],
                                                "ARCHIVADO" => 0
                                            ]
            );

            if ($error_info[2])
            {
                return [
                    'response' => 'error',
                    'message' => "BDS-000085 - Error en la consulta: " . $error_info[2],
                    'error_code' => "BDS-000085",
                    'error_type' => "CONSULTA SQL",
                    'id_direccion' => $pedido["ID_DIRECCION"]
                ];
            }

            if ($direccion_pedido) $direccion = array_merge($direccion, $direccion_pedido);
        }

        if ($pedido["ID_ALMACEN"]) 
        {
            $almacen = $database->get("TBL_NODUM_INVENTARIO_ALMACENES", 
                                [
                                    "NOMBRE_ALMACEN", "DIRECCION_ALMACEN", "TIPO_ALMACEN"
                                ], 
                                [
                                    "ID" => $pedido["ID_ALMACEN"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
            );
            if ($almacen) $direccion = array_merge($direccion, $almacen);
        }
    }

    $info_carrito = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO", 
                                [
                                    "[><]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                                ], 
                                [
                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_PRODUCTO",
                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.PESO_KG",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.ALTO_CM",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.ANCHO_CM",
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.LARGO_CM",
                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO(PRECIO_REFERENCIA)"
                                ], 
                                [
                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_CARRITO" => $carrito_id,
                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0
                                ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        return [
                    'response' => 'error',
                    'message' => "BDS-000084 - Error en la consulta: " . $error_info[2],
                    'error_code' => "BDS-000084",
                    'error_type' => "CONSULTA SQL",
                    'carrito_id' => $carrito_id
                ];
    }

    $carrito['info_carrito'] = $info_carrito;
    $carrito['info_comprador'] = [
        "NOMBRE" => $pedido["NOMBRE_CLIENTE"] ?? '',
        "EMAIL" => $pedido["EMAIL"] ?? '',
        "TELEFONO" => $pedido["TELEFONO"] ?? '',
        "FECHA" => $pedido["FECHA_CREACION"] ?? '',
        "NOTIFICACION" => $pedido["NOTIFICACION"] ?? ''
    ];
    $carrito['info_direccion'] = $direccion;

    // ============= GENERACIÓN DEL CSV DENTRO DE LA TRANSACCIÓN =============
    $info_carrito_data = $carrito['info_carrito'];
    $info_comprador = $carrito['info_comprador'];
    $info_direccion = $carrito['info_direccion'];

    $output_dir = "/home/maurten_dhl/uploads/IN/";

    if(!file_exists($output_dir))
    {
        if(!mkdir($output_dir, 0755, true))
        {
            return [
                        'response' => 'error',
                        'message' => "CSV-00001 - No se pudo crear el directorio: " . $output_dir,
                        'error_code' => "CSV-00001",
                        'error_type' => "ERROR DIRECTORIO",
                        'order_id' => $id_orden
                    ];
        }
    }

    if(!is_writable($output_dir))
    {
        return [
                    'response' => 'error',
                    'message' => "CSV-00002 - El directorio no tiene permisos de escritura: " . $output_dir,
                    'error_code' => "CSV-00002",
                    'error_type' => "ERROR PERMISOS",
                    'order_id' => $id_orden
                ];
    }

        $csv_headers = [
                            "Order Number", "Date", "To Name", "Destination Building", "Destination Street", "Destination Suburb",
                            "Destination City", "Destination Postcode", "Destination State", "Destination Country", "Destination Email",
                            "Destination Phone", "Item Name", "Item Price", "Instructions", "Weight", "Shipping Method", "Reference",
                            "SKU", "Qty", "Company", "Signature Required", "ATL", "Country Code", "Package Height", "Package Width",
                            "Package Length", "Carrier", "Carrier Product Code", "Carrier Product Unit Type", "Declared Value Currency",
                            "Code", "Color", "Size", "Contents", "Dangerous Goods", "Country of Manufacturer", "DDP", "ReceiverVAT",
                            "ReceiverEORI", "ShippingFreightValue", "Brand", "Usage", "Material", "Model", "MID Code",
                            "Receiver National ID", "Receiver Passport Number", "Receiver USCI", "Receiver CR", "Receiver Brazil CNP"
                        ];

        $datos_comunes = [
            'order_number' => $id_orden,
            'date' => isset($info_comprador['FECHA']) ? date('d/m/Y', strtotime($info_comprador['FECHA'])) : date('d/m/Y'),
            'to_name' => isset($info_comprador['NOMBRE']) ? $info_comprador['NOMBRE'] : '',
            'destination_building' => isset($info_direccion['NUMERO_EXTERNO']) && !empty($info_direccion['NUMERO_EXTERNO']) ? 'EXT:' . $info_direccion['NUMERO_EXTERNO'] : '' . ' ' . (isset($info_direccion['NUMERO_INTERNO']) && !empty($info_direccion['NUMERO_INTERNO']) ? 'INT:' . $info_direccion['NUMERO_INTERNO'] : ''),
            'destination_street' => (isset($info_direccion['CALLE']) ? $info_direccion['CALLE'] : '') . (isset($info_direccion['CALLE_1']) ? ', ' . $info_direccion['CALLE_1'] : '') . (isset($info_direccion['CALLE_2']) ? ' & ' . $info_direccion['CALLE_2'] : ''),
            'destination_suburb' => isset($info_direccion['COLONIA']) ? $info_direccion['COLONIA'] : '',
            'destination_city' => isset($info_direccion['MUNICIPIO']) ? $info_direccion['MUNICIPIO'] : '',
            'destination_postcode' => isset($info_direccion['CODIGO_POSTAL']) ? str_pad((string)trim($info_direccion['CODIGO_POSTAL']), 5, "0", STR_PAD_LEFT) : '',
            'destination_state' => isset($info_direccion['ESTADO']) ? $info_direccion['ESTADO'] : '',
            'destination_country' => 'MEXICO',
            'destination_email' => isset($info_comprador['EMAIL']) ? $info_comprador['EMAIL'] : '',
            'destination_phone' => isset($info_comprador['TELEFONO']) ? $info_comprador['TELEFONO'] : '',
            'instructions' => isset($info_direccion['INDICACIONES']) ? $info_direccion['INDICACIONES'] : '',
            'weight' => null,
            'shipping_method' => null,
            'reference' => isset($info_direccion['REFERENCIAS']) ? $info_direccion['REFERENCIAS'] : '',
            'company' => null,
            'signature_required' => null,
            'atl' => null,
            'country_code' => 'MX',
            'package_height' => null,
            'package_width' => null,
            'package_length' => null,
            'carrier' => null,
            'carrier_product_code' => null,
            'carrier_product_unit_type' => null,
            'declared_value_currency' => 'MXN',
            'dangerous_goods' => null,
            'country_of_manufacturer' => 'Mexico',
            'ddp' => null
        ];

        // Generar nombre del archivo
        $order_date = isset($info_comprador["FECHA"]) ? $info_comprador["FECHA"] : date("Y-m-d H:i:s");
        $clean_date = str_replace([' ', ':'], ['_', '-'], $order_date);
        $filename = "DHL_ORDER_" . $id_orden . "_" . $clean_date . ".csv";
        $file_path = $output_dir . $filename;

        $file_handle = fopen($file_path, 'w');
        fwrite($file_handle, "\xEF\xBB\xBF");
        
        if($file_handle === false) 
        {
            return [
                        'response' => 'error',
                        'message' => "CSV-00003 - No se pudo crear el archivo CSV",
                        'error_code' => "CSV-00003",
                        'error_type' => "ERROR ARCHIVO",
                        'order_id' => $id_orden
                    ];
        }

        fputcsv($file_handle, $csv_headers);

        // Generar filas de productos
        if(!empty($info_carrito_data))
        {
            foreach($info_carrito_data as $producto) 
            {
                $csv_row = [
                    $datos_comunes['order_number'], // Order Number
                    $datos_comunes['date'], // Date
                    $datos_comunes['to_name'], // To Name
                    $datos_comunes['destination_building'], // Destination Building
                    $datos_comunes['destination_street'], // Destination Street
                    $datos_comunes['destination_suburb'], // Destination Suburb
                    $datos_comunes['destination_city'], // Destination City
                    $datos_comunes['destination_postcode'], // Destination Postcode
                    $datos_comunes['destination_state'], // Destination State
                    $datos_comunes['destination_country'], // Destination Country
                    $datos_comunes['destination_email'], // Destination Email
                    $datos_comunes['destination_phone'], // Destination Phone
                    isset($producto['NOMBRE_PRODUCTO']) ? $producto['NOMBRE_PRODUCTO'] : '', // Item Name
                    isset($producto['PRECIO_REFERENCIA']) ? $producto['PRECIO_REFERENCIA'] : '', // Item Price
                    $datos_comunes['instructions'], // Instructions
                    isset($producto['PESO_KG']) ? floatval($producto['PESO_KG']) : 0.0, // Weight
                    $datos_comunes['shipping_method'], // Shipping Method
                    $datos_comunes['reference'], // Reference
                    isset($producto['SKU']) ? $producto['SKU'] : '', // SKU
                    isset($producto['CANTIDAD']) ? $producto['CANTIDAD'] : '', // Qty
                    $datos_comunes['company'], // Company
                    $datos_comunes['signature_required'], // Signature Required
                    $datos_comunes['atl'], // ATL
                    $datos_comunes['country_code'], // Country Code
                    '', // Package Height
                    '', // Package Width
                    '', // Package Length
                    $datos_comunes['carrier'], // Carrier
                    $datos_comunes['carrier_product_code'], // Carrier Product Code
                    $datos_comunes['carrier_product_unit_type'], // Carrier Product Unit Type
                    $datos_comunes['declared_value_currency'], // Declared Value Currency
                    '', // Code
                    '', // Color
                    '', // Size
                    '', // Contents
                    $datos_comunes['dangerous_goods'], // Dangerous Goods
                    $datos_comunes['country_of_manufacturer'], // Country of Manufacturer
                    $datos_comunes['ddp'], // DDP
                    '', // ReceiverVAT
                    '', // ReceiverEORI
                    '', // ShippingFreightValue
                    '', // Brand
                    '', // Usage
                    '', // Material
                    '', // Model
                    '', // MID Code
                    '', // Receiver National ID
                    '', // Receiver Passport Number
                    '', // Receiver USCI
                    '', // Receiver CR
                    ''  // Receiver Brazil CNP
                ];
                
                fputcsv($file_handle, $csv_row);
            }
        }
        else
        {
            $csv_row = array_fill(0, count($csv_headers), 'NO_DATA');
            $csv_row[0] = $id_orden;
            fputcsv($file_handle, $csv_row);
        }

        fclose($file_handle);

    if(!file_exists($file_path) || filesize($file_path) == 0)
    {
        return [
                    'response' => 'error',
                    'message' => "CSV-00004 - El archivo se creó pero está vacío o no existe",
                    'error_code' => "CSV-00004",
                    'error_type' => "ERROR ARCHIVO",
                    'order_id' => $id_orden
                ];
    }

    $csv_response = [
                        'filename' => $filename,
                        'file_path' => $file_path,
                        'file_size' => filesize($file_path),
                        'products_count' => count($info_carrito_data)
                    ];

    $response = [
                    'response' => 'success',
                    'message' => 'Archivo CSV generado correctamente',
                    'filename' => $csv_response['filename'],
                    'file_path' => $csv_response['file_path'],
                    'file_size' => $csv_response['file_size'],
                    'order_id' => $id_orden,
                    'products_count' => $csv_response['products_count']
                ];
    
    return $response;
}

?>