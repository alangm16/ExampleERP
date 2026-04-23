<?php
// =============== RUTA DE SERVICIOS ==================

$entidad = "webhook/foodforlife";

//================== MERCADO PAGO NOTIFICACIONES ========================
    $router->map('POST', "$entidad/notificaciones/[a:notificacion]/", function($notificacion){
        global $database;

        $data = file_get_contents("php://input");
        $obj_data = json_decode($data,true);

        if($database->has("TBL_WEBINARS_PAGO", ["NOTIFICACION" => $notificacion]))
        {
            $INSTANCIA = $database->get("TBL_WEBINARS_PAGO", "ID_INSTANCIA", ["NOTIFICACION" => $notificacion]);
            $ffl_access_token = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE",
            ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "AccessToken"]);

            MercadoPago\SDK::setAccessToken($ffl_access_token);
            switch($obj_data["type"])
            {
                case "payment":
                    $payment = MercadoPago\Payment::find_by_id($obj_data["data"]["id"]);
                    $database->update("TBL_WEBINARS_PAGO", ["ID_PAGO" => $obj_data["data"]["id"]], ["NOTIFICACION" => $notificacion]);
                    $status = "";
                    if($payment->status == "approved")
                    {
                        $status = "pagada";
                        $insert_pago_cursos = [];
                        $cursos_datos = $database->select("TBL_WEBINARS_PAGO",
                        [
                            "[>]TBL_WEBINARS_CURSOS_DETALLES" => ["TBL_WEBINARS_PAGO.ID_WEBINAR" => "ID"],
                            "[>]TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID_WEBINAR"],
                            "[>]TBL_CUSTOM_CURSOS" => ["TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO" => "ID"]
                        ],
                        [
                            "TBL_WEBINARS_PAGO.ID_USUARIO",
                            "TBL_WEBINARS_PAGO.TIPO_DE_PAGO",
                            "TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO",
                            "TBL_CUSTOM_CURSOS.NOMBRE"
                        ],
                        ["TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ARCHIVADO" => 0, "TBL_WEBINARS_PAGO.ID_PAGO" => $obj_data["data"]["id"]]);

                        foreach($cursos_datos as $curso)
                        {
                            if(!$database->get("TBL_WEBINARS_PAGO", "ID", 
                            [
                                "AND" => [
                                    "ID_CURSO" => $curso["ID_CUSTOM_CURSO"],
                                    "ID_INSTANCIA"=>$INSTANCIA,
                                    "ID_USUARIO"=>$curso["ID_USUARIO"],
                                    "STATUS" => ["pagada" /*,"creada"*/],
                                    "ARCHIVADO" => 0
                                ]
                            ]
                            )) {
                                $new_pago_curso = [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CURSO"=>$curso["ID_CUSTOM_CURSO"],
                                    "ID_USUARIO" => $curso["ID_USUARIO"],
                                    "TIPO_DE_PAGO"=>$curso["TIPO_DE_PAGO"],
                                    "TOTAL"=> 0,
                                    "STATUS"=> $status,
                                    "LUGAR_INSCRIPCION" => "sitio",
                                ];
                                array_push($insert_pago_cursos, $new_pago_curso);
                            }
                        }
                        if(count($insert_pago_cursos) > 0)
                        {
                            $data = $database->insert("TBL_WEBINARS_PAGO", $insert_pago_cursos);
                        }
                    }
                    else if($payment->status == "rejected" || $payment->status == "cancelled" || $payment->status == "refunded" || $payment->status == "charged_back")
                    {
                        $status = "pago rechazado";
                    }

                    if($status !== "")
                    {
                        $database->update("TBL_WEBINARS_PAGO",
                            [
                                    "STATUS" => $status,
                                    "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                                    "TIPO_DE_PAGO" => "mercadopago"
                                ],
                        [
                                    "NOTIFICACION" => $notificacion
                                ]
                        );
                    }
                    break;
                default:
                    break;
            }
        }
    }, $entidad."_ffl_mercadopago_notificaciones");

// ===================== PAYPAL NOTIFICACIONES =====================
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Orders\OrdersGetRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;


$router->map('POST', "$entidad/notificaciones_paypal/", function ()
{
    global $database, $USUARIO, $mailjet, $mailjet_resources;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $data = file_get_contents("php://input");
    $obj_data = json_decode($data, true);

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $mailjet, $mailjet_resources, $obj_data)
    {
        $TOKEN = "8878cbce19174eec416685e1fbb147cb";

        $ID_INSTANCIA = $database->get("TBL_SUPERADMIN_INSTANCIAS", "ID", ["HASH" => $TOKEN]);

        if(!$ID_INSTANCIA || $ID_INSTANCIA == 0 || $ID_INSTANCIA == null || $ID_INSTANCIA == "")
        {
            $ID_INSTANCIA = 21;
        }

        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                        [
                            "ID_INSTANCIA" => $ID_INSTANCIA,
                            "API" => "PUBLICA",
                            "TIPO" => "INFORMACION",
                            "CODIGO" => "PAY-0000001",
                            "DESCRIPCION" => json_encode($obj_data),
                            "RUTA_SERVICIO" => "POST::/notificaciones_paypal/",
                            "UBICACION_ARCHIVO" => "custom-ffl.php",
                            "USUARIO_INCIDENCIA" => $USUARIO
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000040";
            $mensaje_error = $error_info[2] . " - " . $database->last_query();
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(isset($obj_data["resource"]["purchase_units"]) && is_array($obj_data["resource"]["purchase_units"]) && count($obj_data["resource"]["purchase_units"]) > 0 && isset($obj_data["resource"]["purchase_units"][0]["reference_id"]))
        {
            $reference_id = $obj_data["resource"]["purchase_units"][0]["reference_id"];
            $paypal_order_id = $obj_data["resource"]["id"];
        }
        else if(isset($obj_data["resource"]["custom_id"]))
        {
            $reference_id = $obj_data["resource"]["custom_id"];
        }

        if(!isset($obj_data["event_type"]))
        {
            $codigo_error = "PAY-0000020";
            $mensaje_error = "Evento no manejado: ".$obj_data["event_type"];
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $event_type = $obj_data["event_type"];

        if (!isset($obj_data["resource"]["id"]))
        {
            $codigo_error = "PAY-0000021";
            $mensaje_error = "No se obtuvo ID de orden de PayPal";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        if(!$database->has("TBL_WEBINARS_PAGO", ["ID" => $reference_id]))
        {
            $codigo_error = "PAY-0000026";
            $mensaje_error = "Referencia no encontrada en BD: $reference_id";
            $tipo_error = "VALIDACION BD";
            return false;
        }

        $INSTANCIA = $database->get("TBL_WEBINARS_PAGO", "ID_INSTANCIA", ["ID" => $reference_id]);
        if(!$INSTANCIA)
        {
            $codigo_error = "PAY-0000027";
            $mensaje_error = "No se obtuvo la instancia para la referencia: $reference_id";
            $tipo_error = "VALIDACION BD";
            return false;
        }

        $client_id = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "KEY" => "PaypalClientID"
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000040";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $client_secret = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "KEY" => "PaypalClientSecret"
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000040";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // if($database->get("TBL_WEBINARS_PAGO", "STATUS", ["ID" => $reference_id]) === "pagada")
        // {
        //     $codigo_error = "PAY-0000028";
        //     $mensaje_error = "Ya se ha procesado la notificación para la referencia: $reference_id";
        //     $tipo_error = "VALIDACION BD";
        //     return false;
        // }

        $orden_info = $database->get(
            "TBL_WEBINARS_PAGO",
            [
                "[>]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"],
                "[>]TBL_CUSTOM_CURSOS" => ["ID_CURSO" => "ID"]
            ],
            [
                "TBL_WEBINARS_USUARIOS.EMAIL(EMAIL)",
                "TBL_WEBINARS_USUARIOS.NOMBRE(USUARIO)",
                "TBL_WEBINARS_USUARIOS.APELLIDO",
                "TBL_CUSTOM_CURSOS.NOMBRE(NOMBRE_CURSO)"
            ],
            [
                "TBL_WEBINARS_PAGO.ID" => $reference_id
            ]
        );

        $correo_usuario = $orden_info ? $orden_info["EMAIL"] : $obj_data["resource"]["payee"]["email_address"];
        $nombre_usuario = $orden_info ? $orden_info["USUARIO"] : $obj_data["resource"]["payee"]["name"]["given_name"];

        switch($event_type)
        {
            case "CHECKOUT.ORDER.APPROVED":

                // Intentar capturar automáticamente la orden aprobada con SDK
                $order_id = isset($obj_data["resource"]["id"]) ? $obj_data["resource"]["id"] : null;
                $env_class = '\\PayPalCheckoutSdk\\Core\\ProductionEnvironment';
                if(isset($obj_data["resource"]["links"]) && is_array($obj_data["resource"]["links"]))
                {
                    foreach($obj_data["resource"]["links"] as $lnk)
                    {
                        if(isset($lnk["href"]) && strpos($lnk["href"], 'sandbox.paypal') !== false)
                        {
                            $env_class = '\\PayPalCheckoutSdk\\Core\\SandboxEnvironment';
                            break;
                        }
                    }
                }

                if($order_id)
                {
                    try
                    {
                        $environment = new $env_class($client_id, $client_secret);
                        $client_class = '\\PayPalCheckoutSdk\\Core\\PayPalHttpClient';
                        $client = new $client_class($environment);
                        $request_class = '\\PayPalCheckoutSdk\\Orders\\OrdersCaptureRequest';
                        $capture_request = new $request_class($order_id);
                        $capture_request->prefer('return=representation');
                        $capture_response = $client->execute($capture_request);

                        if(isset($capture_response->result->status) && $capture_response->result->status === 'COMPLETED')
                        {
                            $database->update("TBL_WEBINARS_PAGO",
                                        [
                                            "STATUS" => "pagada",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                                            "TIPO_DE_PAGO" => "paypal"
                                        ],
                                        [
                                            "ID" => $reference_id
                                        ]
                            );

                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = "BDS-000041";
                                $mensaje_error = $error_info[2];
                                $tipo_error = "ACTUALIZACION SQL";
                                return false;
                            }

                            // Inscripción automática de cursos relacionados (mismo flujo de COMPLETED)
                            $cursos_datos = $database->select("TBL_WEBINARS_PAGO",
                                                [
                                                    "[>]TBL_WEBINARS_CURSOS_DETALLES" => ["TBL_WEBINARS_PAGO.ID_WEBINAR" => "ID"],
                                                    "[>]TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID_WEBINAR"],
                                                    "[>]TBL_CUSTOM_CURSOS" => ["TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO" => "ID"]
                                                ],
                                                [
                                                    "TBL_WEBINARS_PAGO.ID_USUARIO",
                                                    "TBL_WEBINARS_PAGO.TIPO_DE_PAGO",
                                                    "TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO",
                                                    "TBL_CUSTOM_CURSOS.NOMBRE"
                                                ],
                                                [
                                                    "TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ARCHIVADO" => 0,
                                                    "TBL_WEBINARS_PAGO.ID" => $reference_id
                                                ]
                            );

                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = "BDS-000043";
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            $insert_pago_cursos = [];
                            foreach($cursos_datos as $curso)
                            {
                                $ya_registrado = $database->get("TBL_WEBINARS_PAGO", "ID",
                                    [
                                        "ID_CURSO" => $curso["ID_CUSTOM_CURSO"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_USUARIO" => $curso["ID_USUARIO"],
                                        "STATUS" => "pagada",
                                        "ARCHIVADO" => 0
                                    ]
                                );

                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = "BDS-000022";
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }

                                if(!$ya_registrado)
                                {
                                    $insert_pago_cursos[] = [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_CURSO" => $curso["ID_CUSTOM_CURSO"],
                                                                "ID_USUARIO" => $curso["ID_USUARIO"],
                                                                "TIPO_DE_PAGO" => "paypal",
                                                                "TOTAL" => 0,
                                                                "STATUS" => "pagada",
                                                                "LUGAR_INSCRIPCION" => "sitio"
                                                            ];
                                }
                            }

                            if(count($insert_pago_cursos) > 0)
                            {
                                $database->insert("TBL_WEBINARS_PAGO", $insert_pago_cursos);
                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = "BDS-000044";
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "INSERCION SQL";
                                    return false;
                                }
                            }

                            $body = [
                                'Messages' => [
                                    [
                                        'From' => [
                                            'Email' => 'noreplay@clevertechnology.com.mx',
                                            'Name' => 'Food for Life Institute'
                                        ],
                                        'To' => [
                                            [
                                                'Email' => $correo_usuario,
                                            ]
                                        ],
                                        'TemplateID' => 4527492,
                                        'TemplateLanguage' => true,
                                        'Subject' => 'Pago exitoso en Food for Life Institute',
                                        'Variables' => [
                                            "NOMBRE_CURSO" => "El pago se ha realizado correctamente, puedes acceder a tu curso en el siguiente enlace.",
                                        ]
                                    ]
                                ]
                            ];

                            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                            $envio_response = $email_result->getData()['Messages'][0];

                            if($envio_response['Status'] !== 'success')
                            {
                                $codigo_error = "BDS-000018";
                                $mensaje_error = "No se logró enviar un correo a " . $correo_usuario;
                                $tipo_error = "ENVIO DE CORREO";
                                return false;
                            }

                            // Enviar correo de bienvenida al congreso si aplica
                            $pago_congreso_data = $database->get("TBL_WEBINARS_PAGO",
                                [
                                    "[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]
                                ],
                                [
                                    "TBL_WEBINARS_PAGO.ID",
                                    "TBL_WEBINARS_PAGO.ID_WEBINAR",
                                    "TBL_WEBINARS_PAGO.ID_USUARIO",
                                    "TBL_WEBINARS_USUARIOS.NOMBRE",
                                    "TBL_WEBINARS_USUARIOS.APELLIDO",
                                    "TBL_WEBINARS_USUARIOS.EMAIL"
                                ],
                                [
                                    "TBL_WEBINARS_PAGO.ID" => $reference_id,
                                    "TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_WEBINARS_PAGO.STATUS" => "pagada",
                                    "TBL_WEBINARS_PAGO.ID_WEBINAR[!]" => null
                                ]
                            );

                            if($pago_congreso_data)
                            {
                                $config_correos_congreso = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "KEY" => "MailjetTemplateId"
                                    ]
                                );

                                if($config_correos_congreso)
                                {
                                    $templates_config = json_decode($config_correos_congreso, true);
                                    if($templates_config && isset($templates_config["bienvenida-cuarto-congreso"]))
                                    {
                                        $template_data_congreso = $templates_config["bienvenida-cuarto-congreso"];
                                        if(isset($template_data_congreso["id_congreso"]) && $template_data_congreso["id_congreso"] == $pago_congreso_data["ID_WEBINAR"])
                                        {
                                            $nombre_completo = trim($pago_congreso_data["NOMBRE"] . " " . $pago_congreso_data["APELLIDO"]);

                                            $body_congreso = [
                                                'Messages' => [
                                                    [
                                                        'From' => [
                                                            'Email' => 'noreplay@clevertechnology.com.mx',
                                                            'Name' => 'Food for Life Institute'
                                                        ],
                                                        'To' => [
                                                            [
                                                                'Email' => $pago_congreso_data["EMAIL"],
                                                                'Name' => $nombre_completo
                                                            ]
                                                        ],
                                                        'TemplateID' => $template_data_congreso['template_id'],
                                                        'TemplateLanguage' => true,
                                                        'Subject' => $template_data_congreso['asunto'],
                                                        'Variables' => [
                                                            "nombre" => $nombre_completo,
                                                            "id_congreso" => $pago_congreso_data["ID_WEBINAR"]
                                                        ]
                                                    ]
                                                ]
                                            ];

                                            $email_result_congreso = $mailjet->post($mailjet_resources::$Email, ['body' => $body_congreso]);
                                        }
                                    }
                                }
                            }
                        }
                        else
                        {
                            $database->update("TBL_WEBINARS_PAGO",
                                        [
                                            "STATUS" => "pendiente",
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                                            "TIPO_DE_PAGO" => "paypal"
                                        ],
                                        [
                                            "ID" => $reference_id
                                        ]
                            );

                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = "BDS-000041";
                                $mensaje_error = $error_info[2];
                                $tipo_error = "ACTUALIZACION SQL";
                                return false;
                            }
                        }
                    }
                    catch(Exception $e)
                    {
                        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" =>$INSTANCIA,
                                        "API" => "PUBLICA",
                                        "TIPO" => "ERROR",
                                        "CODIGO" => "CHECKOUT.ORDER.APPROVED - EXCEPTION e",
                                        "DESCRIPCION" => $e->getMessage(),
                                        "RUTA_SERVICIO" => "POST::/notificaciones/paypal/",
                                        "UBICACION_ARCHIVO" => "custom-ffl.php",
                                        "USUARIO_INCIDENCIA" => $nombre_usuario
                                    ]
                        );
                    }
                }

            break;

            case "PAYMENT.CAPTURE.COMPLETED":
                $database->update("TBL_WEBINARS_PAGO",
                            [
                                "STATUS" => "pagada",
                                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                                "TIPO_DE_PAGO" => "paypal"
                            ],
                            [
                                "ID" => $reference_id
                            ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000041";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "ACTUALIZACION SQL";
                    return false;
                }

                if($obj_data["resource"]["status"] === 'COMPLETED')
                {
                        $capture_id = null;

                        if(isset($obj_data["resource"]["purchase_units"][0]->payments->captures[0]->id))
                        {
                            $capture_id = $obj_data["resource"]["purchase_units"][0]->payments->captures[0]->id;
                        }

                    $database->update("TBL_WEBINARS_PAGO",
                                    [
                                        "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                                        "TIPO_DE_PAGO" => "paypal",
                                    ],
                                    [
                                        "ID" => $reference_id
                                    ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000042";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }

                $cursos_datos = $database->select("TBL_WEBINARS_PAGO",
                                    [
                                        "[>]TBL_WEBINARS_CURSOS_DETALLES" => ["TBL_WEBINARS_PAGO.ID_WEBINAR" => "ID"],
                                        "[>]TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA" => ["TBL_WEBINARS_CURSOS_DETALLES.ID_WEBINAR" => "ID_WEBINAR"],
                                        "[>]TBL_CUSTOM_CURSOS" => ["TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO" => "ID"]
                                    ],
                                    [
                                        "TBL_WEBINARS_PAGO.ID_USUARIO",
                                        "TBL_WEBINARS_PAGO.TIPO_DE_PAGO",
                                        "TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ID_CUSTOM_CURSO",
                                        "TBL_CUSTOM_CURSOS.NOMBRE"
                                    ],
                                    [
                                        "TBL_WEBINARS_CURSOS_INSCRIPCION_AUTOMATICA.ARCHIVADO" => 0,
                                        "TBL_WEBINARS_PAGO.ID" => $reference_id
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000043";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $insert_pago_cursos = [];

                foreach ($cursos_datos as $curso)
                {
                    $ya_registrado = $database->get("TBL_WEBINARS_PAGO", "ID",
                        [
                            "ID_CURSO" => $curso["ID_CUSTOM_CURSO"],
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_USUARIO" => $curso["ID_USUARIO"],
                            "STATUS" => "pagada",
                            "ARCHIVADO" => 0
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000022";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if(!$ya_registrado)
                    {
                        $insert_pago_cursos[] = [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CURSO" => $curso["ID_CUSTOM_CURSO"],
                                                    "ID_USUARIO" => $curso["ID_USUARIO"],
                                                    "TIPO_DE_PAGO" => "paypal",
                                                    "TOTAL" => 0,
                                                    "STATUS" => "pagada",
                                                    "LUGAR_INSCRIPCION" => "sitio"
                                                ];
                    }
                }

                if(count($insert_pago_cursos) > 0)
                {
                    $database->insert("TBL_WEBINARS_PAGO", $insert_pago_cursos);
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000044";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "INSERCION SQL";
                        return false;
                    }
                }

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => 'Food for Life Institute'
                            ],
                            'To' => [
                                [
                                    'Email' => $correo_usuario,
                                ]
                            ],
                            'TemplateID' => 4527492,
                            'TemplateLanguage' => true,
                            'Subject' => 'PayPal - Pago exitoso en Food for Life Institute',
                            'Variables' => [
                                "NOMBRE_CURSO" => "El pago se ha aprobado correctamente, puedes acceder a tu curso en el sitio web de Food for Life Institute e iniciar sesión con tu correo electrónico y contraseña.",
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];

                if($envio_response['Status'] !== 'success')
                {
                    $codigo_error = "BDS-000019";
                    $mensaje_error = "No se logró enviar un correo a " . $correo_usuario;
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                }

                // Enviar correo de bienvenida al congreso si aplica
                $pago_congreso_data = $database->get("TBL_WEBINARS_PAGO",
                    [
                        "[><]TBL_WEBINARS_USUARIOS" => ["ID_USUARIO" => "ID"]
                    ],
                    [
                        "TBL_WEBINARS_PAGO.ID",
                        "TBL_WEBINARS_PAGO.ID_WEBINAR",
                        "TBL_WEBINARS_PAGO.ID_USUARIO",
                        "TBL_WEBINARS_USUARIOS.NOMBRE",
                        "TBL_WEBINARS_USUARIOS.APELLIDO",
                        "TBL_WEBINARS_USUARIOS.EMAIL"
                    ],
                    [
                        "TBL_WEBINARS_PAGO.ID" => $reference_id,
                        "TBL_WEBINARS_PAGO.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_WEBINARS_PAGO.STATUS" => "pagada",
                        "TBL_WEBINARS_PAGO.ID_WEBINAR[!]" => null
                    ]
                );

                if($pago_congreso_data)
                {
                    $config_correos_congreso = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE",
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "KEY" => "MailjetTemplateId"
                        ]
                    );

                    if($config_correos_congreso)
                    {
                        $templates_config = json_decode($config_correos_congreso, true);
                        if($templates_config && isset($templates_config["bienvenida-cuarto-congreso"]))
                        {
                            $template_data_congreso = $templates_config["bienvenida-cuarto-congreso"];
                            if(isset($template_data_congreso["id_congreso"]) && $template_data_congreso["id_congreso"] == $pago_congreso_data["ID_WEBINAR"])
                            {
                                $nombre_completo = trim($pago_congreso_data["NOMBRE"] . " " . $pago_congreso_data["APELLIDO"]);

                                $body_congreso = [
                                    'Messages' => [
                                        [
                                            'From' => [
                                                'Email' => 'noreplay@clevertechnology.com.mx',
                                                'Name' => 'Food for Life Institute'
                                            ],
                                            'To' => [
                                                [
                                                    'Email' => $pago_congreso_data["EMAIL"],
                                                    'Name' => $nombre_completo
                                                ]
                                            ],
                                            'TemplateID' => $template_data_congreso['template_id'],
                                            'TemplateLanguage' => true,
                                            'Subject' => $template_data_congreso['asunto'],
                                            'Variables' => [
                                                "nombre" => $nombre_completo,
                                                "id_congreso" => $pago_congreso_data["ID_WEBINAR"]
                                            ]
                                        ]
                                    ]
                                ];

                                $email_result_congreso = $mailjet->post($mailjet_resources::$Email, ['body' => $body_congreso]);
                            }
                        }
                    }
                }

            break;

            case "PAYMENT.CAPTURE.DENIED":
                $database->update("TBL_WEBINARS_PAGO",
                    [
                        "STATUS" => "rechazado",
                        "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                        "TIPO_DE_PAGO" => "paypal"
                    ],
                    [
                        "ID" => $reference_id
                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000045";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "ACTUALIZACION SQL";
                    return false;
                }

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => 'Food for Life Institute'
                            ],
                            'To' => [
                                [
                                    'Email' => $correo_usuario,
                                ]
                            ],
                            'TemplateID' => 4527492,
                            'TemplateLanguage' => true,
                            'Subject' => 'PayPal - Pago rechazado en Food for Life Institute',
                            'Variables' => [
                                "NOMBRE_CURSO" => "El pago se ha rechazado, por favor intenta nuevamente.",
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];

                if($envio_response['Status'] !== 'success')
                {
                    $codigo_error = "BDS-000020";
                    $mensaje_error = "No se logró enviar un correo a " . $correo_usuario;
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                }
            break;

            case "PAYMENT.CAPTURE.CANCELLED":
                $database->update("TBL_WEBINARS_PAGO",
                            [
                                "STATUS" => "rechazado",
                                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                                "TIPO_DE_PAGO" => "paypal"
                            ],
                            [
                                "ID" => $reference_id
                            ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000049";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "ACTUALIZACION SQL";
                    return false;
                }

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => 'Food for Life Institute'
                            ],
                            'To' => [
                                [
                                    'Email' => $correo_usuario,
                                ]
                            ],
                            'TemplateID' => 4527492,
                            'TemplateLanguage' => true,
                            'Subject' => 'PayPal - Pago cancelado en Food for Life Institute',
                            'Variables' => [
                                "NOMBRE_CURSO" => "El pago se ha cancelado, por favor intenta nuevamente.",
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];

                if($envio_response['Status'] !== 'success')
                {
                    $codigo_error = "BDS-000021";
                    $mensaje_error = "No se logró enviar un correo a " . $correo_usuario;
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                }
            break;

            case "CHECKOUT.ORDER.DECLINED":
                $database->update("TBL_WEBINARS_PAGO",
                            [
                                "STATUS" => "rechazado",
                                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                                "TIPO_DE_PAGO" => "paypal"
                            ],
                            [
                                "ID" => $reference_id
                            ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000050";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "ACTUALIZACION SQL";
                    return false;
                }

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => 'Food for Life Institute'
                            ],
                            'To' => [
                                [
                                    'Email' => $correo_usuario,
                                ]
                            ],
                            'TemplateID' => 4527492,
                            'TemplateLanguage' => true,
                            'Subject' => 'PayPal - Pago rechazado en Food for Life Institute',
                            'Variables' => [
                                "NOMBRE_CURSO" => "El pago se ha rechazado, por favor intenta nuevamente.",
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];

                if($envio_response['Status'] !== 'success')
                {
                    $codigo_error = "BDS-000022";
                    $mensaje_error = "No se logró enviar un correo a " . $correo_usuario;
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                }
            break;

            case "CHECKOUT.ORDER.VOIDED":
                $database->update("TBL_WEBINARS_PAGO",
                            [
                                "STATUS" => "rechazado",
                                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                                "TIPO_DE_PAGO" => "paypal"
                            ],
                            [
                                "ID" => $reference_id
                            ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000051";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "ACTUALIZACION SQL";
                    return false;
                }

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => 'Food for Life Institute'
                            ],
                            'To' => [
                                [
                                    'Email' => $correo_usuario,
                                ]
                            ],
                            'TemplateID' => 4527492,
                            'TemplateLanguage' => true,
                            'Subject' => 'PayPal - Pago anulado en Food for Life Institute',
                            'Variables' => [
                                "NOMBRE_CURSO" => "El pago se ha anulado, por favor intenta nuevamente.",
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];

                if($envio_response['Status'] !== 'success')

                if($envio_response['Status'] !== 'success')
                {
                    $codigo_error = "BDS-000023";
                    $mensaje_error = "No se logró enviar un correo a " . $correo_usuario;
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                }
            break;

            case "PAYMENT.ORDER.FAILED":
                $database->update("TBL_WEBINARS_PAGO",
                            [
                                "STATUS" => "rechazado",
                                "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s'),
                                "TIPO_DE_PAGO" => "paypal"
                            ],
                            [
                                "ID" => $reference_id
                            ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000052";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "ACTUALIZACION SQL";
                    return false;
                }

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => 'Food for Life Institute'
                            ],
                            'To' => [
                                [
                                    'Email' => $correo_usuario,
                                ]
                            ],
                            'TemplateID' => 4527492,
                            'TemplateLanguage' => true,
                            'Subject' => 'PayPal - Pago fallido en Food for Life Institute',
                            'Variables' => [
                                "NOMBRE_CURSO" => "El pago se ha fallado, por favor intenta nuevamente.",
                            ]
                        ]
                    ]
                ];

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];

                if($envio_response['Status'] !== 'success')
                {
                    $codigo_error = "BDS-000024";
                    $mensaje_error = "No se logró enviar un correo a " . $correo_usuario;
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                }
                break;

            default:
                $codigo_error = "PAY-0000025";
                $mensaje_error = "Evento no manejado: ".$obj_data['event_type'];
                $tipo_error = "VALIDACION DE PARAMETROS";
                return false;
        }

        return true;
    });

    if(!$respuesta)
    {
        $log_success = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO)
        {

            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => 21,
                                    "API" => "PUBLICA",
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/notificaciones/paypal/",
                                    "UBICACION_ARCHIVO" => "custom-ffl.php",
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
                            "message" => "No se pudo procesar la notificación debido a un error interno. Codigo de error: {$codigo_error} y Mensaje de error: {$mensaje_error}"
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

        print_r(json_encode($response));
    }, $entidad . "_notificaciones_paypal");
?>