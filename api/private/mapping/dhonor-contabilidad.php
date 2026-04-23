<?php

$entidad = "private/dhonor/contabilidad";

/*
 * endpoint: GET /cuentas_por_cobrar/
 * output:  lista de cuentas por cobrar con información de órdenes y clientes
*/

$router->map('GET', "$entidad/cuentas_por_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 10;
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$cuentas_por_cobrar, &$total_registros, &$total_paginas, $cantidad, $pagina, $busqueda)
    {
        $where_conditions = 
        [
            "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA" => $INSTANCIA,
            "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO" => 0
        ];

        if($busqueda !== "")
        {
            $where_conditions["OR"] = 
            [
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CUENTA_COBRAR[~]" => $busqueda,
                "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN[~]" => $busqueda,
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CLIENTE[~]" => $busqueda
            ];
        }

        $total_registros = $database->count(
            "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR",
            [
                "[>]TBL_DHONOR_VENTAS_ORDENES" => ["ID_ORDEN_VENTA" => "ID_ORDEN_VENTA"],
                "[>]TBL_DHONOR_VENTAS_CLIENTES" => ["TBL_DHONOR_VENTAS_ORDENES.ID_CLIENTE" => "ID_CLIENTE"]
            ],
            "*",
            $where_conditions
        );

        $total_paginas = ceil($total_registros / $cantidad);

        $where_conditions["ORDER"] = ["TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_CREACION" => "DESC"];
        $where_conditions["LIMIT"] = [($pagina - 1) * $cantidad, $cantidad];

        $cuentas_por_cobrar = $database->select(
            "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR",
            [
                "[>]TBL_DHONOR_VENTAS_ORDENES" => ["ID_ORDEN_VENTA" => "ID_ORDEN_VENTA"],
                "[>]TBL_DHONOR_VENTAS_CLIENTES" => ["TBL_DHONOR_VENTAS_ORDENES.ID_CLIENTE" => "ID_CLIENTE"],
                "[>]TBL_DHONOR_CATALOGOS_ESTADOS" => ["TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ESTADO_PAGO" => "ID_ESTADO"]
            ],
            [
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CUENTA_COBRAR",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_VENTA",
                "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN",
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CLIENTE",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.TOTAL_ORDEN",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.TOTAL_PAGADO",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.SALDO_PENDIENTE",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ESTADO_PAGO",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_ULTIMO_PAGO",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_PRIMER_PAGO",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE",
                "TBL_DHONOR_CATALOGOS_ESTADOS.NOMBRE_ESTADO(ESTADO_PAGO)"
            ],
            $where_conditions
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido las cuentas por cobrar correctamente",
                        "data" => $cuentas_por_cobrar,
                        "total_registros" => $total_registros,
                        "total_paginas" => $total_paginas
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
                                    "RUTA_SERVICIO" => "GET::/cuentas_por_cobrar/",
                                    "UBICACION_ARCHIVO" => "dhonor-contabilidad.php",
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
}, $entidad."_cuentas_por_cobrar_obtener");

/*
 * endpoint: POST /registrar_abono/
 * input:   objeto JSON con información del abono a registrar
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/registrar_abono/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_CUENTA_COBRAR", "MONTO_ABONO", "METODO_PAGO", "REFERENCIA", "DESCRIPCION", "ID_DETALLE_ORDEN"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_abono = file_get_contents("php://input");
    $abono_data = json_decode($json_abono, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$abono_data, &$columnas_permitidas, &$other_returns)
    {
        $keys = array_keys($abono_data);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        if(!isset($abono_data["ID_CUENTA_COBRAR"]) || !isset($abono_data["MONTO_ABONO"]))
        {
            $codigo_error = "ERR-000000000 | Campos obligatorios faltantes";
            $mensaje_error = "El endpoint requiere los campos ID_CUENTA_COBRAR y MONTO_ABONO";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if($abono_data["MONTO_ABONO"] <= 0)
        {
            $codigo_error = "ERR-000000000 | Monto inválido";
            $mensaje_error = "El monto del abono debe ser mayor a cero";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar que la cuenta por cobrar existe
        $cuenta_existe = $database->has("TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR",
            [
                "ID_CUENTA_COBRAR" => $abono_data["ID_CUENTA_COBRAR"],
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        if(!$cuenta_existe)
        {
            $codigo_error = "ERR-000000000 | Cuenta no encontrada";
            $mensaje_error = "No existe una cuenta por cobrar con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener información de la cuenta actual
        $cuenta_actual = $database->get("TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR", "*",
            [
                "ID_CUENTA_COBRAR" => $abono_data["ID_CUENTA_COBRAR"],
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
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

        $id_detalle_orden = isset($abono_data["ID_DETALLE_ORDEN"]) ? $abono_data["ID_DETALLE_ORDEN"] : null;
        $id_detalle_cuenta = null;
        $monto_restante = 0;
        $personas = null;
        $total_saldo_pendiente = 0;

        if($id_detalle_orden)
        {
            $detalle_cuenta = $database->get("TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE", "*",
                [
                    "ID_CUENTA_COBRAR" => $abono_data["ID_CUENTA_COBRAR"],
                    "ID_DETALLE_ORDEN" => $id_detalle_orden,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            );

            if(!$detalle_cuenta)
            {
                $codigo_error = "ERR-000000000 | Detalle no encontrado";
                $mensaje_error = "No existe un detalle de cuenta para esta persona";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            // Verificar que el abono no exceda el saldo pendiente del detalle
            if($abono_data["MONTO_ABONO"] > $detalle_cuenta["SALDO_PENDIENTE"])
            {
                $codigo_error = "ERR-000000000 | Monto excede saldo de persona";
                $mensaje_error = "El monto del abono ($".$abono_data["MONTO_ABONO"].") no puede ser mayor al saldo pendiente de esta persona ($".$detalle_cuenta["SALDO_PENDIENTE"].")";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            // Actualizar el detalle de la cuenta
            $nuevo_monto_pagado_detalle = $detalle_cuenta["SUBTOTAL_PAGADO"] + $abono_data["MONTO_ABONO"];
            $nuevo_saldo_pendiente_detalle = $detalle_cuenta["SUBTOTAL_ORDEN"] - $nuevo_monto_pagado_detalle;

            $update_detalle_data = [
                "SUBTOTAL_PAGADO" => $nuevo_monto_pagado_detalle,
                "SALDO_PENDIENTE" => $nuevo_saldo_pendiente_detalle,
                "FECHA_ULTIMO_PAGO" => date('Y-m-d'),
                "USUARIO_ACTUALIZACION" => $USUARIO
            ];

            // Si es el primer pago, establecer fecha del primer pago
            if($detalle_cuenta["SUBTOTAL_PAGADO"] == 0)
            {
                $update_detalle_data["FECHA_PRIMER_PAGO"] = date('Y-m-d');
            }

            $database->update("TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE",
                $update_detalle_data,
                [
                    "ID" => $detalle_cuenta["ID"],
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            );

            $id_detalle_cuenta = $detalle_cuenta["ID"];

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else
        {
            // Verificar que el abono no exceda el saldo pendiente general
            if($abono_data["MONTO_ABONO"] > $cuenta_actual["SALDO_PENDIENTE"])
            {
                $codigo_error = "ERR-000000000 | Monto excede saldo";
                $mensaje_error = "El monto del abono ($".$abono_data["MONTO_ABONO"].") no puede ser mayor al saldo pendiente ($".$cuenta_actual["SALDO_PENDIENTE"].")";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $monto_restante = floatval($abono_data["MONTO_ABONO"]);

            $personas = $database->select("TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE", [
                "ID",
                "ID_DETALLE_ORDEN",
                "SALDO_PENDIENTE"
            ], [
                "ID_CUENTA_COBRAR" => $cuenta_actual["ID_CUENTA_COBRAR"],
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "SALDO_PENDIENTE[>]" => 0
            ]);

            $total_saldo_pendiente = array_sum(array_column($personas, "SALDO_PENDIENTE"));

            foreach ($personas as $persona) {
                if ($monto_restante <= 0) break;
                $proporcion = $total_saldo_pendiente > 0
                    ? ($persona["SALDO_PENDIENTE"] / $total_saldo_pendiente)
                    : 0;

                $monto_asignado = $monto_restante * $proporcion;
                $monto_a_pagar = min($monto_asignado, $persona["SALDO_PENDIENTE"]);
                $nuevo_saldo = $persona["SALDO_PENDIENTE"] - $monto_a_pagar;

                if ($nuevo_saldo <= 0) {
                    $id_estado_pago = $estado_pago_pagado["ID_ESTADO"];
                } elseif ($monto_a_pagar > 0) {
                    $id_estado_pago = $estado_pago_parcial["ID_ESTADO"];
                } else {
                    $id_estado_pago = $estado_pago_pendiente["ID_ESTADO"];
                }

                $database->update("TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE", [
                    "SUBTOTAL_PAGADO[+]" => $monto_a_pagar,
                    "SALDO_PENDIENTE" => $nuevo_saldo,
                    "ID_ESTADO_PAGO" => $id_estado_pago,
                    "FECHA_ULTIMO_PAGO" => date('Y-m-d')
                ], [
                    "ID" => $persona["ID"]
                ]);
            }
        }

        // Calcular nuevos valores
        $nuevo_total_pagado = $cuenta_actual["TOTAL_PAGADO"] + $abono_data["MONTO_ABONO"];
        $nuevo_saldo_pendiente = $cuenta_actual["TOTAL_ORDEN"] - $nuevo_total_pagado;

        // Determinar el nuevo estado según el saldo
        if($nuevo_saldo_pendiente <= 0)
        {
            $id_estado_buscar = 7;
        }
        else
        {
            $id_estado_buscar = 6;
        }

        // Obtener el ID del estado desde el catálogo
        $estado_catalogo = $database->get(
            "TBL_DHONOR_CATALOGOS_ESTADOS",
            ["ID_ESTADO"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO_PROCESO" => "PAGO",
                "ID_ESTADO" => $id_estado_buscar,
                "ARCHIVADO" => 0
            ]
        );

        $nuevo_id_estado = $estado_catalogo["ID_ESTADO"] ?? null;

        // Actualizar la cuenta por cobrar
        $update_data = [
            "TOTAL_PAGADO" => $nuevo_total_pagado,
            "SALDO_PENDIENTE" => $nuevo_saldo_pendiente,
            "FECHA_ULTIMO_PAGO" => date('Y-m-d'),
            "USUARIO_ACTUALIZACION" => $USUARIO
        ];
        
        if($nuevo_id_estado)
        {
            $update_data["ID_ESTADO_PAGO"] = $nuevo_id_estado;
        }

        // Si es el primer pago, establecer fecha del primer pago
        if($cuenta_actual["TOTAL_PAGADO"] == 0)
        {
            $update_data["FECHA_PRIMER_PAGO"] = date('Y-m-d');
        }

        $data_update_cuenta = $database->update("TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR",
            $update_data,
            [
                "ID_CUENTA_COBRAR" => $abono_data["ID_CUENTA_COBRAR"],
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $ingresos_generados = [];

        if ($id_detalle_orden) {
            $folio_ingreso = "ING-" . date('YmdHis') . "-" . $abono_data["ID_CUENTA_COBRAR"];

            $detalle_orden = $database->get("TBL_DHONOR_VENTAS_DETALLE_ORDENES", "NOMBRE_COMPLETO", [
                "ID_DETALLE_ORDEN" => $id_detalle_orden,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $nombre_persona = $detalle_orden ? trim($detalle_orden) : "(persona desconocida)";
            $observaciones = "Abono registrado desde cuentas por cobrar para " . $nombre_persona;

            $data_insert_ingreso = [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_CUENTA_COBRAR" => $abono_data["ID_CUENTA_COBRAR"],
                "ID_CUENTA_DETALLE" => $id_detalle_cuenta,
                "FOLIO_INGRESO" => $folio_ingreso,
                "FECHA_INGRESO" => date('Y-m-d'),
                "MONTO_INGRESO" => $abono_data["MONTO_ABONO"],
                "METODO_PAGO" => $abono_data["METODO_PAGO"] ?? 'EFECTIVO',
                "REFERENCIA" => $abono_data["REFERENCIA"] ?? null,
                "DESCRIPCION" => $abono_data["DESCRIPCION"] ?? null,
                "OBSERVACIONES" => $observaciones,
                "USUARIO_CREACION" => $USUARIO
            ];

            $data_insert_result = $database->insert("TBL_DHONOR_CONTABILIDAD_INGRESOS", $data_insert_ingreso);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $ingresos_generados[] = [
                "id" => $data_insert_result,
                "folio" => $folio_ingreso,
                "monto" => $abono_data["MONTO_ABONO"],
                "nombre_persona" => $nombre_persona
            ];
        }
        else {
            $contador = 1;
            $timestamp_base = date('YmdHis');

            foreach ($personas as $persona) {
                if ($monto_restante <= 0) break;
                
                $proporcion = $total_saldo_pendiente > 0
                    ? ($persona["SALDO_PENDIENTE"] / $total_saldo_pendiente)
                    : 0;

                $monto_asignado = $abono_data["MONTO_ABONO"] * $proporcion;
                $monto_a_pagar = min($monto_asignado, $persona["SALDO_PENDIENTE"]);

                // Solo generar ingreso si el monto es mayor a 0
                if ($monto_a_pagar > 0) {
                    $folio_ingreso = "ING-" . $timestamp_base . "-" . $contador;

                    // Obtener nombre de la persona
                    $detalle_orden = $database->get("TBL_DHONOR_VENTAS_DETALLE_ORDENES", "NOMBRE_COMPLETO", [
                        "ID_DETALLE_ORDEN" => $persona["ID_DETALLE_ORDEN"],
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]);

                    $nombre_persona = $detalle_orden ? trim($detalle_orden) : "(persona desconocida)";
                    $observaciones = "Abono general distribuido proporcionalmente para " . $nombre_persona;

                    $data_insert_ingreso = [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_CUENTA_COBRAR" => $abono_data["ID_CUENTA_COBRAR"],
                        "ID_CUENTA_DETALLE" => $persona["ID"],
                        "FOLIO_INGRESO" => $folio_ingreso,
                        "FECHA_INGRESO" => date('Y-m-d'),
                        "MONTO_INGRESO" => round($monto_a_pagar, 2),
                        "METODO_PAGO" => $abono_data["METODO_PAGO"] ?? 'EFECTIVO',
                        "REFERENCIA" => $abono_data["REFERENCIA"] ?? null,
                        "DESCRIPCION" => $abono_data["DESCRIPCION"] ?? null,
                        "OBSERVACIONES" => $observaciones,
                        "USUARIO_CREACION" => $USUARIO
                    ];

                    $data_insert_result = $database->insert("TBL_DHONOR_CONTABILIDAD_INGRESOS", $data_insert_ingreso);

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BD-000000000 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $ingresos_generados[] = [
                        "id" => $data_insert_result,
                        "folio" => $folio_ingreso,
                        "monto" => round($monto_a_pagar, 2),
                        "nombre_persona" => $nombre_persona
                    ];

                    $contador = $contador + 1;
                }
            }
        }

        $id_ingreso_insertado = $database->id();

        $folio_ingreso = "ING-" . date('Y') . "-" . str_pad($id_ingreso_insertado, 6, "0", STR_PAD_LEFT);

        $database->update("TBL_DHONOR_CONTABILIDAD_INGRESOS",
            ["FOLIO_INGRESO" => $folio_ingreso],
            ["ID_INGRESO" => $id_ingreso_insertado]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $data_insert_ingreso["FOLIO_INGRESO"] = $folio_ingreso;

        $data_insert_movimiento = [
            "ID_INSTANCIA" => $INSTANCIA,
            "FOLIO_MOVIMIENTO" => "TEMP",
            "ID_CUENTA_COBRAR" => $abono_data["ID_CUENTA_COBRAR"],
            "ID_INGRESO" => $id_ingreso_insertado,
            "TIPO_MOVIMIENTO" => "PAGO",
            "SALDO_ANTERIOR" => $cuenta_actual["SALDO_PENDIENTE"],
            "MONTO_MOVIMIENTO" => $abono_data["MONTO_ABONO"],
            "SALDO_POSTERIOR" => $nuevo_saldo_pendiente,
            "TOTAL_PAGADO_ANTERIOR" => $cuenta_actual["TOTAL_PAGADO"],
            "TOTAL_PAGADO_POSTERIOR" => $nuevo_total_pagado,
            "METODO_PAGO" => $abono_data["METODO_PAGO"] ?? 'EFECTIVO',
            "REFERENCIA_PAGO" => $abono_data["REFERENCIA"] ?? null,
            "OBSERVACIONES" => $abono_data["DESCRIPCION"] ?? null,
            "USUARIO_MOVIMIENTO" => $USUARIO,
            "FECHA_HORA_MOVIMIENTO" => date('Y-m-d H:i:s'),
            "USUARIO_CREACION" => $USUARIO
        ];

        $data_insert_movimiento_result = $database->insert("TBL_DHONOR_CONTABILIDAD_MOVIMIENTOS_INGRESOS", $data_insert_movimiento);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $id_movimiento_insertado = $database->id();

        $folio_movimiento = "MOV-" . date('Y') . "-" . str_pad($id_movimiento_insertado, 6, "0", STR_PAD_LEFT);

        $database->update("TBL_DHONOR_CONTABILIDAD_MOVIMIENTOS_INGRESOS",
            ["FOLIO_MOVIMIENTO" => $folio_movimiento],
            ["ID_MOVIMIENTO_INGRESO" => $id_movimiento_insertado]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $data_insert_movimiento["FOLIO_MOVIMIENTO"] = $folio_movimiento;

        $cuenta_actualizada = $database->get(
            "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR",
            [
                "[>]TBL_DHONOR_CATALOGOS_ESTADOS" => ["ID_ESTADO_PAGO" => "ID_ESTADO"]
            ],
            [
                "TBL_DHONOR_CATALOGOS_ESTADOS.NOMBRE_ESTADO(ESTADO_PAGO)"
            ],
            [
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CUENTA_COBRAR" => $abono_data["ID_CUENTA_COBRAR"],
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA" => $INSTANCIA
            ]
        );

        $detalle_persona = null;
        if($id_detalle_cuenta)
        {
            $detalle_persona = $database->get(
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE",
                [
                    "[>]TBL_DHONOR_VENTAS_DETALLE_ORDENES" => ["ID_DETALLE_ORDEN" => "ID_DETALLE_ORDEN"]
                ],
                [
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID",
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.SUBTOTAL_ORDEN",
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.SUBTOTAL_PAGADO",
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.SALDO_PENDIENTE",
                    "TBL_DHONOR_VENTAS_DETALLE_ORDENES.NOMBRE_COMPLETO",
                    "TBL_DHONOR_VENTAS_DETALLE_ORDENES.RELACION_CLIENTE"
                ],
                [
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID" => $id_detalle_cuenta,
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000000 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        $other_returns["count"] = $data_update_cuenta->rowCount();
        $other_returns["updated"] = $update_data;
        $other_returns["nuevo_saldo"] = $nuevo_saldo_pendiente;
        $other_returns["nuevo_total_pagado"] = $nuevo_total_pagado;
        $other_returns["ingreso_id"] = $id_ingreso_insertado;
        $other_returns["folio_ingreso"] = $folio_ingreso;
        $other_returns["ingreso"] = $data_insert_ingreso;
        $other_returns["movimiento_id"] = $id_movimiento_insertado;
        $other_returns["folio_movimiento"] = $folio_movimiento;
        $other_returns["movimiento"] = $data_insert_movimiento;
        $other_returns["estado_pago"] = $cuenta_actualizada["ESTADO_PAGO"] ?? "PARCIAL";
        $other_returns["detalle_persona"] = $detalle_persona;

        if (!empty($ingresos_generados)) {
            $other_returns["ingreso_id"] = $ingresos_generados[0]["id"];
            $other_returns["folio_ingreso"] = $ingresos_generados[0]["folio"];
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $tipo_abono = $id_detalle_orden ? "individual" : "general";
        $mensaje_exito = "Se ha registrado el abono " . $tipo_abono . " de $" . number_format($abono_data["MONTO_ABONO"], 2) . " correctamente. Nuevo saldo pendiente: $" . number_format($other_returns["nuevo_saldo"], 2);

        $response = [
                        "response" => "success",
                        "title" => "¡Abono registrado correctamente!",
                        "message" => $mensaje_exito,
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
                                    "RUTA_SERVICIO" => "POST::/registrar_abono/",
                                    "UBICACION_ARCHIVO" => "dhonor-contabilidad.php",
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
                            "title" =>  "No se pudo registrar el abono",
                            "message" => "No se pudo registrar el abono <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo registrar el abono",
                            "message" => "No se pudo registrar el abono. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_registrar_abono");

/*
 * endpoint: GET /detalle_cuenta_cobrar/
 * output:  objeto JSON con el detalle completo de la cuenta y sus ingresos
*/

$router->map('GET', "$entidad/detalle_cuenta_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_cuenta_cobrar = isset($_REQUEST["id_cuenta_cobrar"]) ? $_REQUEST["id_cuenta_cobrar"] : null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$cuenta, &$ingresos, $id_cuenta_cobrar)
    {
        if(!$id_cuenta_cobrar)
        {
            $codigo_error = "ERR-000000000 | Falta parámetro";
            $mensaje_error = "El endpoint requiere el parámetro id_cuenta_cobrar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $cuenta = $database->get(
            "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR",
            [
                "[>]TBL_DHONOR_VENTAS_ORDENES" => ["ID_ORDEN_VENTA" => "ID_ORDEN_VENTA"],
                "[>]TBL_DHONOR_VENTAS_CLIENTES" => ["TBL_DHONOR_VENTAS_ORDENES.ID_CLIENTE" => "ID_CLIENTE"],
                "[>]TBL_DHONOR_CATALOGOS_ESTADOS" => ["TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ESTADO_PAGO" => "ID_ESTADO"]
            ],
            [
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CUENTA_COBRAR",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_VENTA",
                "TBL_DHONOR_VENTAS_ORDENES.FOLIO_ORDEN",
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CLIENTE",
                "TBL_DHONOR_VENTAS_CLIENTES.FOLIO_CLIENTA",
                "TBL_DHONOR_VENTAS_CLIENTES.NOMBRE_CONTACTO",
                "TBL_DHONOR_VENTAS_CLIENTES.TELEFONO_PRINCIPAL",
                "TBL_DHONOR_VENTAS_CLIENTES.EMAIL",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.TOTAL_ORDEN",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.TOTAL_PAGADO",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.SALDO_PENDIENTE",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ESTADO_PAGO",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_PRIMER_PAGO",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_ULTIMO_PAGO",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_ORDEN",
                "TBL_DHONOR_VENTAS_ORDENES.FECHA_EVENTO",
                "TBL_DHONOR_CATALOGOS_ESTADOS.NOMBRE_ESTADO(ESTADO_PAGO)"
            ],
            [
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO" => 0
            ]
        );

        if(!$cuenta)
        {
            $codigo_error = "ERR-000000000 | Cuenta no encontrada";
            $mensaje_error = "No existe una cuenta por cobrar con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $ingresos = $database->select(
            "TBL_DHONOR_CONTABILIDAD_INGRESOS",
            [
                "ID_INGRESO",
                "ID_CUENTA_COBRAR",
                "ID_CUENTA_DETALLE",
                "FOLIO_INGRESO",
                "FECHA_INGRESO",
                "MONTO_INGRESO",
                "METODO_PAGO",
                "REFERENCIA",
                "DESCRIPCION",
                "OBSERVACIONES",
                "FECHA_CREACION"
            ],
            [
                "ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ORDER" => ["FECHA_CREACION" => "DESC"]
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

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se ha obtenido el detalle de la cuenta correctamente",
                        "data" => [
                            "cuenta" => $cuenta,
                            "ingresos" => $ingresos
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
                                    "RUTA_SERVICIO" => "GET::/detalle_cuenta_cobrar/",
                                    "UBICACION_ARCHIVO" => "dhonor-contabilidad.php",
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
}, $entidad."_detalle_cuenta_cobrar");

/*
 * endpoint: GET /obtener_personas_detalle/
 * output:  objeto JSON con el detalle completo de la cuenta y sus personas involucradas
*/

$router->map('GET', "$entidad/obtener_personas_detalle/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_cuenta_cobrar = isset($_REQUEST["id_cuenta_cobrar"]) ? $_REQUEST["id_cuenta_cobrar"] : null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$personas_detalle, $id_cuenta_cobrar)
    {
        if(!$id_cuenta_cobrar)
        {
            $codigo_error = "ERR-000000000 | Falta parámetro";
            $mensaje_error = "El endpoint requiere el parámetro id_cuenta_cobrar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener las personas relacionadas con la cuenta
        $personas_detalle = $database->select(
            "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE",
            [
                "[>]TBL_DHONOR_VENTAS_DETALLE_ORDENES" => ["ID_DETALLE_ORDEN" => "ID_DETALLE_ORDEN"]
            ],
            [
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID_CUENTA_COBRAR",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID_ORDEN_VENTA",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID_DETALLE_ORDEN",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.NOMBRE_COMPLETO",
                "TBL_DHONOR_VENTAS_DETALLE_ORDENES.RELACION_CLIENTE",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.SUBTOTAL_ORDEN",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.SUBTOTAL_PAGADO",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.SALDO_PENDIENTE",
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID_ESTADO_PAGO"
            ],
            [
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID_CUENTA_COBRAR" => $id_cuenta_cobrar,
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ARCHIVADO" => 0,
                "ORDER" => ["TBL_DHONOR_VENTAS_DETALLE_ORDENES.NOMBRE_COMPLETO" => "ASC"]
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

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido las personas relacionadas correctamente",
            "data" => $personas_detalle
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
                    "RUTA_SERVICIO" => "GET::/obtener_personas_detalle/",
                    "UBICACION_ARCHIVO" => "dhonor-contabilidad.php",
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
}, $entidad."_obtener_personas_detalle");

/*
 * endpoint: GET /obtener_movimiento_ingreso/
 * output:  objeto JSON con el movimiento asociado a un ingreso
*/

$router->map('GET', "$entidad/obtener_movimiento_ingreso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_ingreso = isset($_REQUEST["id_ingreso"]) ? $_REQUEST["id_ingreso"] : null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$movimiento, $id_ingreso)
    {
        if(!$id_ingreso)
        {
            $codigo_error = "ERR-000000000 | Falta parámetro";
            $mensaje_error = "El endpoint requiere el parámetro id_ingreso";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $movimiento = $database->get("TBL_DHONOR_CONTABILIDAD_MOVIMIENTOS_INGRESOS", "*",
            [
                "ID_INGRESO" => $id_ingreso,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        if(!$movimiento)
        {
            $codigo_error = "ERR-000000000 | Movimiento no encontrado";
            $mensaje_error = "No existe un movimiento asociado a este ingreso";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        $detalle_persona = null;
        $ingreso = $database->get("TBL_DHONOR_CONTABILIDAD_INGRESOS", "*",
            [
                "ID_INGRESO" => $id_ingreso,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        if($ingreso && $ingreso["ID_CUENTA_DETALLE"])
        {
            $detalle_persona = $database->get(
                "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE",
                [
                    "[>]TBL_DHONOR_VENTAS_DETALLE_ORDENES" => ["ID_DETALLE_ORDEN" => "ID_DETALLE_ORDEN"]
                ],
                [
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID",
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.SUBTOTAL_ORDEN",
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.SUBTOTAL_PAGADO",
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.SALDO_PENDIENTE",
                    "TBL_DHONOR_VENTAS_DETALLE_ORDENES.NOMBRE_COMPLETO",
                    "TBL_DHONOR_VENTAS_DETALLE_ORDENES.RELACION_CLIENTE"
                ],
                [
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID" => $ingreso["ID_CUENTA_DETALLE"],
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_DHONOR_CONTABILIDAD_CUENTAS_X_COBRAR_DETALLE.ARCHIVADO" => 0
                ]
            );
        }

        $movimiento["detalle_persona"] = $detalle_persona;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se ha obtenido el movimiento correctamente",
                        "data" => $movimiento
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
                                    "RUTA_SERVICIO" => "GET::/obtener_movimiento_ingreso/",
                                    "UBICACION_ARCHIVO" => "dhonor-contabilidad.php",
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
}, $entidad."_obtener_movimiento_ingreso");

?>
