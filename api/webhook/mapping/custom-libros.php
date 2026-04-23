<?php
// =============== RUTA DE SERVICIOS ==================
$entidad = "webhook/libros";

// Incluir SDK de MercadoPago
require_once __DIR__ . '/../../common/mercadopagolib/vendor/autoload.php';

//================== MERCADO PAGO WEBHOOK ========================
$router->map('POST', "$entidad/webhook/", function(){
    global $database, $mailjet, $mailjet_resources;
    
    $data = file_get_contents("php://input");
    $obj_data = json_decode($data, true);
    
    $external_reference = null;
    
    // Para eventos de tipo "payment" y "preapproval", external_reference está en data
    if(isset($obj_data['data']['external_reference'])) {
        $external_reference = $obj_data['data']['external_reference'];
    }
    // Fallback: buscar en el nivel raíz (por si acaso)
    else if(isset($obj_data['external_reference'])) {
        $external_reference = $obj_data['external_reference'];
    }
    
    // Si no se encuentra, mostrar estructura completa
    if(!$external_reference) {   
        // TEMPORAL: Usar uno que existe para debugging
        $external_reference = "LIB_1759156441";
    }
    
    // Buscar por REFERENCIA_EXTERNA en lugar de ID
    if($database->has("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", ["REFERENCIA_EXTERNA" => $external_reference]))
    {
        // Obtener tanto ID_INSTANCIA como ID de la suscripción
        $suscripcion_data = $database->get("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", 
            ["ID_INSTANCIA"], 
            ["REFERENCIA_EXTERNA" => $external_reference]
        );
        
        $INSTANCIA = $suscripcion_data["ID_INSTANCIA"];
        // $subscription_id = $suscripcion_data["ID"];
        
        if($INSTANCIA) {
            $libros_access_token = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE",
            ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "AccessToken"]);

            if($libros_access_token) {
                MercadoPago\SDK::setAccessToken($libros_access_token);
            }
            
            switch($obj_data["type"])
            {
                case "payment":
                    
                    try {
                        $payment = MercadoPago\Payment::find_by_id($obj_data["data"]["id"]);

                        // extraer plan_id y subscription_id del payment (webhook real)
                        $mp_plan_id = $payment->point_of_interaction->transaction_data->plan_id ?? null;
                        $mp_subscription_id = $payment->point_of_interaction->transaction_data->subscription_id ?? null;

                        // preapproval id: primero intenta metadata; si no, usa subscription_id
                        $preapproval_id = $payment->metadata->preapproval_id ?? null;
                        if(!$preapproval_id && $mp_subscription_id) { $preapproval_id = $mp_subscription_id; }

                        $referencia_externa_mp = null;
                        if($mp_plan_id){
                            $referencia_externa_mp = $database->get(
                                "TBL_CUSTOM_LIBROS_SUSCRIPCIONES", 
                                ["REFERENCIA_EXTERNA","ID","ID_PLAN"],
                                ["MP_PLAN_ID" => $mp_plan_id]
                            );
                        }

                        $id_suscripcion = $referencia_externa_mp["ID"];
                        $referencia_externa = $referencia_externa_mp["REFERENCIA_EXTERNA"];
                        
                        $status = "";
                        
                        if($payment->status == "approved")
                        {
                            $status = "Activa";
                            
                            // Registrar el pago en la tabla de pagos
                            $insert_result = $database->insert("TBL_CUSTOM_LIBROS_PAGOS", [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_SUSCRIPCION" => $id_suscripcion,
                                "MP_PAYMENT_ID" => $obj_data["data"]["id"],
                                "MP_PLAN_ID" => $mp_plan_id,
                                "MP_PREAPPROVAL_ID" => $preapproval_id,
                                "REFERENCIA_EXTERNA" => $referencia_externa,
                                "MONTO" => $payment->transaction_amount,
                                "MONEDA" => $payment->currency_id,
                                "STATUS" => "Aprobado",
                                "FECHA_PAGO" => date("Y-m-d H:i:s"),
                                "FECHA_APROBACION" => date("Y-m-d H:i:s"),
                                "RAW_RESPONSE" => json_encode($obj_data, JSON_UNESCAPED_UNICODE),
                                "RESPONSE_PAYMENT" => json_encode($payment, JSON_UNESCAPED_UNICODE)
                            ]);
                            
                            if($insert_result) {
                                error_log("✅ Pago registrado exitosamente con ID: " . $database->id());
                                $plan_data = $database->get("TBL_CUSTOM_LIBROS_PLANES", 
                                    ["DURACION_MESES"], 
                                    ["ID" => $referencia_externa_mp["ID_PLAN"] ?? null, "ID_INSTANCIA" => $INSTANCIA]
                                );
                                
                                $duracion_meses = $plan_data["DURACION_MESES"] ?? 1; // Default 1 mes si no se encuentra
                                
                                // Calcular PROXIMO_COBRO = fecha actual + duración del plan
                                $proximo_cobro = date('Y-m-d', strtotime("+{$duracion_meses} months"));
                                
                                // Actualizar la suscripción con todos los campos requeridos
                                $update_suscripcion = $database->update("TBL_CUSTOM_LIBROS_SUSCRIPCIONES", [
                                    "STATUS" => "Activa",
                                    "MP_PREAPPROVAL_ID" => $preapproval_id,
                                    "MP_LAST_PAYMENT_ID" => $obj_data["data"]["id"],
                                    "PROXIMO_COBRO" => $proximo_cobro
                                ], [
                                    "ID" => $id_suscripcion
                                ]);
                                
                                if($update_suscripcion) {
                                    // === Enviar correo de confirmación (Mailjet) ===
                                    $suscripcion = $database->get(
                                        "TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
                                        [
                                            "[>]TBL_CUSTOM_LIBROS_USUARIOS" => ["ID_USUARIO" => "ID"],
                                            "[>]TBL_CUSTOM_LIBROS_PLANES" => ["ID_PLAN" => "ID"]
                                        ],
                                        [
                                            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID",
                                            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.INICIO_SUSCRIPCION",
                                            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.FINAL_SUSCRIPCION",
                                            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.PROXIMO_COBRO",
                                            "TBL_CUSTOM_LIBROS_SUSCRIPCIONES.STATUS",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.NOMBRE_USUARIO",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.EMAIL",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.CALLE",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.NUMERO_INTERIOR",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.NUMERO_EXTERIOR",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.COLONIA",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.MUNICIPIO",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.CIUDAD",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.ESTADO",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.CODIGO_POSTAL",
                                            "TBL_CUSTOM_LIBROS_USUARIOS.PAIS",
                                            "TBL_CUSTOM_LIBROS_PLANES.NOMBRE_PLAN",
                                            "TBL_CUSTOM_LIBROS_PLANES.DESCRIPCION_PLAN",
                                            "TBL_CUSTOM_LIBROS_PLANES.PRECIO_PLAN"
                                        ],
                                        ["TBL_CUSTOM_LIBROS_SUSCRIPCIONES.ID" => $id_suscripcion]
                                    );

                                    if($suscripcion){
                                        $proximo_cobro_raw = $suscripcion['PROXIMO_COBRO'] ?: $suscripcion['INICIO_SUSCRIPCION'];
                                        $proximo_cobro_fmt = date('d/m/Y', strtotime($proximo_cobro_raw));
                                        $body = [
                                            'Messages' => [[
                                                'From' => ['Email' => 'contacto@librosquetellegan.mx', 'Name' => 'Libros Que Te Llegan' ],
                                                'To' => [[ 'Email' => $suscripcion['EMAIL'] ]],
                                                'TemplateID' => 7320735,
                                                'TemplateLanguage' => true,
                                                'Subject' => 'Confirmación de suscripción - Libros Que Te Llegan',
                                                'Variables' => [
                                                    'leyenda_plan' => 'Suscripción creada',
                                                    'nombre_receptor' => $suscripcion['NOMBRE_USUARIO'],
                                                    'mensaje_suscripcion' => 'Tu suscripción ha sido creada, pero no se cobrará hasta el día '.$proximo_cobro_fmt,
                                                    'tipo_plan' => $suscripcion['NOMBRE_PLAN'],
                                                    'descripcion_plan' => '<div style="line-height: 1.6;">'.str_replace("\n", '<br>', $suscripcion['DESCRIPCION_PLAN']).'</div>',
                                                    'fecha_inicio' => date('d/m/Y', strtotime($suscripcion['INICIO_SUSCRIPCION'])),
                                                    'monto' => number_format((float)$suscripcion['PRECIO_PLAN'], 2, '.', ''),
                                                    'proximo_cobro' => $proximo_cobro_fmt,
                                                    'direccion' => $suscripcion['CALLE'].' '.$suscripcion['NUMERO_EXTERIOR'].($suscripcion['NUMERO_INTERIOR'] ? ' Int. '.$suscripcion['NUMERO_INTERIOR'] : '').', '.$suscripcion['COLONIA'].', '.$suscripcion['MUNICIPIO'].', '.$suscripcion['CIUDAD'].', '.$suscripcion['ESTADO'].', C.P. '.$suscripcion['CODIGO_POSTAL'].', '.$suscripcion['PAIS']
                                                ],
                                            ]]
                                        ];
                                        try {
                                            $resp = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                                            error_log("📧 Mailjet (payment.approved) status=".($resp->success() ? "OK" : "ERROR")." data=".json_encode($resp->getData()));
                                        } catch (Exception $e) {
                                            error_log("❌ Mailjet error (payment.approved): ".$e->getMessage());
                                        }
                                    }
                                } else {
                                    error_log("❌ Error al actualizar suscripción: " . json_encode($database->error()));
                                }
                            } else {
                                error_log("❌ Error al registrar pago: " . json_encode($database->error()));
                            }
                        }
                        else {
                            $status_detail = $payment->status_detail ?? null;
                            $risk = $payment->aditional_info->risk ?? null;

                            $database->insert("TBL_CUSTOM_LIBROS_PAGOS", [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_SUSCRIPCION" => $id_suscripcion,
                                "MP_PAYMENT_ID" => $obj_data["data"]["id"],
                                "MP_PLAN_ID" => $mp_plan_id,
                                "MP_PREAPPROVAL_ID" => $preapproval_id,
                                "REFERENCIA_EXTERNA" => $referencia_externa,
                                "MONTO" => $payment->transaction_amount,
                                "MONEDA" => $payment->currency_id,
                                "STATUS" => "Rechazado",
                                "FECHA_PAGO" => date("Y-m-d H:i:s"),
                                "FECHA_APROBACION" => date("Y-m-d H:i:s"),
                                "RAW_RESPONSE" => json_encode($obj_data, JSON_UNESCAPED_UNICODE),
                                "RESPONSE_PAYMENT" => json_encode($payment, JSON_UNESCAPED_UNICODE)
                            ]);
                        }
                        
                    } catch (Exception $e) {
                        error_log("❌ Error al procesar payment: " . $e->getMessage());
                    }
                    break;
                    
                case "preapproval":
                    
                    // Obtener preapproval_id del webhook
                    if(isset($obj_data["id"])) {
                        $preapproval_id = $obj_data["id"];
                        $payment_id = $obj_data["paymentId"] ?? null;
                        
                        try {
                            // Obtener el objeto preapproval para conocer el STATUS
                            $preapproval = MercadoPago\Preapproval::find_by_id($preapproval_id);
                            $preapproval_status = $preapproval->status;
                            $preapproval_external_reference = $preapproval->external_reference ?? null;
                            
                            // MANEJAR CADA STATUS
                            if($preapproval_status == "pending") {
                                // Suscripción pendiente - solo actualizar estado
                                $update_result = $database->update("TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
                                    [
                                        "STATUS" => "Pendiente",
                                        "MP_PREAPPROVAL_ID" => $preapproval_id,
                                        "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                    ],
                                    [
                                        "ID" => $subscription_id
                                    ]
                                );
                                
                                if($update_result) {
                                    error_log("✅ Suscripcion actualizada a Pendiente");
                                }
                            }
                            
                            if($preapproval_status == "authorized") {
                                // Suscripción autorizada - registrar pago y activar
                                
                                // 1. Registrar el pago en la tabla de pagos
                                $insert_result = $database->insert("TBL_CUSTOM_LIBROS_PAGOS", [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_SUSCRIPCION" => $subscription_id,
                                    "MP_PAYMENT_ID" => $payment_id,
                                    "MP_PREAPPROVAL_ID" => $preapproval_id,
                                    "MONTO" => $preapproval->auto_recurring->transaction_amount,
                                    "MONEDA" => $preapproval->auto_recurring->currency_id,
                                    "STATUS" => "Aprobado",
                                    "FECHA_PAGO" => date("Y-m-d H:i:s"),
                                    "FECHA_APROBACION" => date("Y-m-d H:i:s"),
                                    "RAW_RESPONSE" => json_encode($obj_data, JSON_UNESCAPED_UNICODE),
                                    "RESPONSE_PAYMENT" => json_encode($preapproval, JSON_UNESCAPED_UNICODE),
                                ]);
                                
                                if($insert_result) {
                                    // 2. Actualizar la suscripción a Activa
                                    $update_result = $database->update("TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
                                        [
                                            "STATUS" => "Activa",
                                            "MP_PREAPPROVAL_ID" => $preapproval_id,
                                            "MP_LAST_PAYMENT_ID" => $payment_id,
                                            "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                        ],
                                        [
                                            "ID" => $subscription_id
                                        ]
                                    );
                                    
                                    if($update_result) {
                                        error_log("✅ Suscripcion actualizada a Activa");
                                    }
                                }
                            }
                            
                            if($preapproval_status == "cancelled") {
                                $update_result = $database->update("TBL_CUSTOM_LIBROS_SUSCRIPCIONES",
                                    [
                                        "STATUS" => "Cancelada",
                                        "FECHA_CANCELACION" => date('Y-m-d H:i:s'),
                                        "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
                                    ],
                                    [
                                        "ID" => $subscription_id
                                    ]
                                );
                                
                                if($update_result) {
                                    error_log("✅ Suscripcion cancelada");
                                }
                            }
                            
                        } catch (Exception $e) {
                            error_log("❌ Error al obtener preapproval desde MP: " . $e->getMessage());
                            error_log("Datos del error: " . json_encode($obj_data));
                        }
                    }
                    break;
                    
                default:
                    error_log("❌ Tipo de evento no manejado: " . $obj_data["type"]);
                    break;
            }
        } else {
            error_log("❌ No se encontro instancia para la suscripcion: " . $external_reference);
        }
    } else {
        error_log("❌ Suscripcion no encontrada con REFERENCIA_EXTERNA: " . $external_reference);
    }
    
    // Responder OK a MercadoPago
    http_response_code(200);
    echo json_encode(["status" => "ok"]);
    
}, $entidad."_libros_mercadopago_webhook");