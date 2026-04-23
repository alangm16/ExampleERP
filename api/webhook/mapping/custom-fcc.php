<?php
// =============== RUTA DE SERVICIOS ==================

$entidad = "webhook/fundacioncuentos";

//================== MERCADO PAGO NOTIFICACIONES ========================

    $router->map('POST', "$entidad/notificaciones/[a:notificacion]/", function($notificacion){
        global $database, $USUARIO, $mailjet, $mailjet_resources;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $notificacion, $USUARIO, $mailjet, $mailjet_resources)
        {
            $data = file_get_contents("php://input");
            $obj_data = json_decode($data, true);

            $TOKEN = "c1e9832c62e1704cf7ea7c408e633efd367";

            $ID_INSTANCIA = $database->get("TBL_SUPERADMIN_INSTANCIAS", "ID", ["HASH" => $TOKEN]);

            if(!$ID_INSTANCIA || $ID_INSTANCIA == 0 || $ID_INSTANCIA == null || $ID_INSTANCIA == "")
            {
                $ID_INSTANCIA = 150;
            }

            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $ID_INSTANCIA,
                                "API" => "PUBLICA",
                                "TIPO" => "INFORMACION",
                                "CODIGO" => "PAY-000008",
                                "DESCRIPCION" => json_encode($obj_data),
                                "RUTA_SERVICIO" => "POST::/notificaciones/",
                                "UBICACION_ARCHIVO" => "custom-fcc.php",
                                "USUARIO_INCIDENCIA" => $USUARIO
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000007";
                $mensaje_error = $error_info[2] . " - " . $database->last_query();
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            $payment_id = $obj_data["data"]["id"];

            if(!$database->has("TBL_WEBINARS_PAGO", ["NOTIFICACION" => $notificacion]))
            {
                $codigo_error = "PAY-000021";
                $mensaje_error = "Notificación no encontrada: $notificacion";
                $tipo_error = "NOTIFICACION INVALIDA";
                return false;
            }

            $INSTANCIA = $database->get("TBL_WEBINARS_PAGO", "ID_INSTANCIA", ["NOTIFICACION" => $notificacion]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000001";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$INSTANCIA)
            {
                $codigo_error = "PAY-000022";
                $mensaje_error = "No se pudo obtener la instancia para la notificación: $notificacion";
                $tipo_error = "INSTANCIA NO ENCONTRADA";
                return false;
            }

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

            switch ($obj_data["type"])
            {
                case "payment":
                    if($payment->status == "approved")
                    {
                        $database->update("TBL_WEBINARS_PAGO",
                                                [
                                                    "STATUS" => "pagada",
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
		                $info_curso = $database->get("TBL_WEBINARS_PAGO",
		                				[
                                            "ID_USUARIO",
                                            "ID_CURSO"
                                        ],
		                				[
		                					"NOTIFICACION" => $notificacion
		                				]);
                                    
		                $database->update("TBL_WEBINARS_PAGO", 
		                				[
		                					"ARCHIVADO"=> 1,
		                				],
		                				[
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_USUARIO" => $info_curso["ID_USUARIO"],
                                            "ID_CURSO" => $info_curso["ID_CURSO"],
                                            "STATUS" => "pagada",
                                            "ID[!]" => $database->get("TBL_WEBINARS_PAGO", "ID", ["NOTIFICACION" => $notificacion]),
                                        ]);
                    }
                    elseif(in_array($payment->status, ["in_process", "in_mediation", "pending"]))
                    {
                        $database->update("TBL_WEBINARS_PAGO",
                                                [
                                                    "STATUS" => "pendiente",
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
                    }
                    elseif(in_array($payment->status, ["rejected", "cancelled", "refunded", "charged_back"]))
                    {
                        $database->update("TBL_WEBINARS_PAGO",
                                                [
                                                    "STATUS" => "cancelada",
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
                    }
                    else
                    {
                        $codigo_error = "PAY-000006";
                        $mensaje_error = "Estado no manejado: {$payment->status}";
                        $tipo_error = "ESTADO INVALIDO";
                        return false;
                    }
                    break;
                default:
                    $codigo_error = "PAY-000007";
                    $mensaje_error = "Tipo de notificación no manejado: {$obj_data["type"]}";
                    $tipo_error = "TIPO INVALIDO";
                    return false;
            }

            return true;

        });

        if(!$respuesta)
        {
            $log_success = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $notificacion, &$INSTANCIA)
            {
                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "API" => "PUBLIC",
                                                "TIPO" => $tipo_error,
                                                "CODIGO" => $codigo_error,
                                                "DESCRIPCION" => $mensaje_error,
                                                "RUTA_SERVICIO" => "POST::/notificaciones/fundacion_en_cuentos/",
                                                "UBICACION_ARCHIVO" => "custom-fcc.php",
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
    }, $entidad."_fcc_mercadopago_notificaciones");


?>