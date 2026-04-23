<?php
// =============== RUTA DE SERVICIOS ================
$entidad = "public/sync/kubotix_to_nodum";

/***********************************************************************************************
 ***********************************************************************************************
 ******************************* SYNC KUBOTIX - NODUM ******************************************
 ***********************************************************************************************
 **********************************************************************************************/

// ==================== SINCRONIZADOR DE CATALOGOS ===================== 
$router->map('POST', "$entidad/catalogos/", function () {
    global $database;

    $instancia_nodum = 78;//$_REQUEST["id_instancia_nodum"];
    $instancia_kubotix = 78; //$_REQUEST["id_instancia_kubotix"];

    $respuesta = $database->action(function($database)use($id_instancia, $instancia_nodum, $instancia_kubotix, &$codigo_error, &$mensaje_error, &$data)
    {
         $catalogos_cuentas = $database->select("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS",
                                                    [
                                                        "ID_INSTANCIA" => Medoo\Medoo::raw($instancia_nodum),
                                                        "NOMBRE",
                                                        "DESCRIPCION",
                                                        "ARCHIVADO",
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $instancia_kubotix,
                                                    ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $database -> insert("TBL_NODUM_CATALOGO_TIPOS_CUENTAS", $catalogos_cuentas);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }
        
        $catalogos_incidencias = $database->select("TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS",
                                                        [
                                                            "ID_INSTANCIA" => Medoo\Medoo::raw($instancia_nodum),
                                                            "NOMBRE",
                                                            "DESCRIPCION",
                                                            "TIPO",
                                                            "ID_EXTERNO" => Medoo\Medoo::raw("ID"),
                                                            "ARCHIVADO",
                                                        ],
                                                        [
                                                            "ID_INSTANCIA" => $instancia_kubotix,
                                                        ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $database -> insert("TBL_NODUM_ORDENES_CATALOGO_INCIDENCIAS", $catalogos_incidencias);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    $respuesta_log_errores = $database->action(function($database)use(&$id_error, $respuesta, &$codigo_error, &$mensaje_error, $instancia_nodum, $tipo_error, $INSTANCIA, $USUARIO)
    {
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $instancia_nodum,
                                "TIPO" => 'SYNC',
                                "CODIGO" => $respuesta? 'SYNC-OK' : $codigo_error,
                                "DESCRIPCION" => $respuesta? 'success' : $mensaje_error,
                                "RUTA_SERVICIO" => "public/sync/kubotix_to_nodum/catalogos/",
                                "UBICACION_ARCHIVO" => "sync-kubotix-nodum.php",
                                "USUARIO_INCIDENCIA" => "sync-auto",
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
    }, true);

    $response = [
        "response" => "ok",
        "title" => "Sync catálogos terminado",
        "message" => "El proceso de sincronización de catalogos ha terminado: ". date("Y-m-d H-i-s")."-".$database->error()[2]
    ];

    print_r(json_encode($response));

}, $entidad . "make_sync_catalogos");

// ==================== SINCRONIZADOR DE ALMACENES ===================== 
$router->map('POST', "$entidad/almacenes/", function () {
    global $database;

    $instancia_nodum = 282;//$_REQUEST["id_instancia_nodum"];
    $instancia_kubotix = 78; //$_REQUEST["id_instancia_kubotix"];

    $respuesta = $database->action(function($database)use($id_instancia, $instancia_nodum, $instancia_kubotix, &$codigo_error, &$mensaje_error, &$data)
    {
        $almacenes = $database->query("SELECT
                                            TBL_KUBOTIX_INVENTARIO_ALMACENES.CLAVE,
                                            TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN,
                                            TBL_KUBOTIX_INVENTARIO_ALMACENES.DIRECCION_ALMACEN,
                                            TBL_KUBOTIX_INVENTARIO_ALMACENES.TIPO_ALMACEN,
                                            TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO,
                                            ". $database->quote($instancia_nodum) ." AS ID_INSTANCIA
                                        FROM
                                            TBL_KUBOTIX_INVENTARIO_ALMACENES
                                        LEFT JOIN TBL_NODUM_INVENTARIO_ALMACENES
                                            ON TBL_KUBOTIX_INVENTARIO_ALMACENES.CLAVE = TBL_NODUM_INVENTARIO_ALMACENES.CLAVE
                                            AND TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA =". $database->quote($instancia_nodum) ."
                                        WHERE TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA = ". $database->quote($instancia_kubotix) ."
                                            AND  TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO = 0
                                                    
        ")->fetchAll(PDO::FETCH_ASSOC);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $database -> insert("TBL_NODUM_INVENTARIO_ALMACENES", $almacenes);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "data" => $data,
                    ];
    }
    else 
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al procesar la sincronizacion de catálogos",
                        "message" => "No se pudo sincronizar la lista de almaceens <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "make_sync_almacenes");

// ==================== SINCRONIZADOR DE ORDENES DE VENTA ===================== 
$router->map('POST', "$entidad/ordenes_venta/", function () {
    global $database;

    $instancia_nodum = 78;//$_REQUEST["id_instancia_nodum"];
    $instancia_kubotix = 78; //$_REQUEST["id_instancia_kubotix"];

    $respuesta = $database->action(function($database)use($id_instancia, $instancia_nodum, $instancia_kubotix, &$codigo_error, &$mensaje_error, &$data)
    {
        $clientes_nodum = $database->select("TBL_NODUM_COMERCIAL_CLIENTES", "*",
                                            [
                                                "ID_INSTANCIA" => $instancia_nodum,
                                                "ARCHIVADO" => 0
                                            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2]."<a>";
            return false;
        }

        $data["CLIENTES NODUM"] = $clientes_nodum;

        foreach ($clientes_nodum as $index_cliente => $cliente) 
        {
            $ordenes_venta_kubotix = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                                        [
                                                            "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                            "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN_SALIDA" => "ID"],
                                                            "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"],
                                                            "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS" => ["TIPO_INTENCION_PAGO" => "ID"],
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID",
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO",
                                                            "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                                            "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.CLAVE(CLAVE_ALMACEN)",
                                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION",
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_PROGRAMADA_ENVIO",
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA",
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_RECEPCION",
                                                            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID(ID_STATUS)",
                                                            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.PRECIOS_Y_UNIDADES",
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.COMENTARIOS",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ID(ID_TIPO_INTENCION_PAGO)",
                                                            "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(NOMBRE_INTENCION_PAGO)",
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO",
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA" => $instancia_kubotix,
                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE" => $cliente["ID_EXTERNO"],
                                                        ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<b>";
                return false;
            }

            $data["CLIENTES NODUM"][$index_cliente]["VENTAS_KUBOTIX"] = $ordenes_venta_kubotix;
            $data["CLIENTES NODUM"][$index_cliente]["NO_VENTAS_KUBOTIX"] = count($ordenes_venta_kubotix);


            foreach ($ordenes_venta_kubotix as $index_ventas => $orden_venta) 
            {
                $orden_nodum = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA", "*",
                                                [
                                                    "ID_INSTANCIA" => $instancia_nodum,
                                                    "ID_EXTERNO" => $orden_venta["ID"],
                                                    "ARCHIVADO" => 0
                                                ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<c>";
                    return false;
                }


                //Generalidades independientes de si existe o no todavía en nodum
                $intencion_pago_nodum = $database->get("TBL_NODUM_CATALOGO_TIPOS_CUENTAS", "*",
                                                        [
                                                            "ID_INSTANCIA" => $instancia_nodum,
                                                            "NOMBRE" => $orden_venta["NOMBRE_INTENCION_PAGO"],
                                                            "ARCHIVADO" => 0
                                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<d>";
                    return false;
                }

                $almacen_nodum = $database->get("TBL_NODUM_INVENTARIO_ALMACENES", "*",
                                                        [
                                                            "ID_INSTANCIA" => $instancia_nodum,
                                                            "CLAVE" => $orden_venta["CLAVE_ALMACEN"],
                                                            //"NOMBRE_ALMACEN" => $orden_venta["ALMACEN"],
                                                            "ARCHIVADO" => 0
                                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<e>";
                    return false;
                }

                $detalles_venta_kubotix = $database->select('TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE',
                                                            [
                                                                '[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS' => ['ID_PRODUCTO' => 'ID'],
                                                                '[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS' => ['ID_INCIDENCIA' => 'ID'],
                                                                '[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS' => ['TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID_INCIDENCIA_CATALOGO' => 'ID']
                                                            ],
                                                            [
                                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID',
                                                                'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)',
                                                                'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO',
                                                                'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU',
                                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA',
                                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA',
                                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL',
                                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO',
                                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL',
                                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL',
                                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO',
                                                                'TBL_KUBOTIX_ORDENES_INCIDENCIAS.COMENTARIOS',
                                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO'

                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $orden_venta["ID"],
                                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $instancia_kubotix,
                                                            ]
                );
        
                $error_info = $database->error();
                if ($error_info[2]) //Obtención de errores por ejecución de consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<f>";
                    return false;
                }

                $data["CLIENTES NODUM"][$index_cliente]["VENTAS_KUBOTIX"][$index_ventas]["DETALLE"] = $detalles_venta_kubotix;
                $data["CLIENTES NODUM"][$index_cliente]["VENTAS_KUBOTIX"][$index_ventas]["NO_DETALLES"] = count($detalles_venta_kubotix);


                if($orden_nodum)
                {
                    $database->update("TBL_NODUM_VENTAS_ORDENES_VENTA",
                                        [
                                            "ID_ALMACEN_SALIDA" => $almacen_nodum["ID"],
                                            "CODIGO_INTERNO" => $orden_venta["CODIGO_INTERNO"],
                                            "FECHA_PROGRAMADA_ENVIO" => $orden_venta["FECHA_PROGRAMADA_ENVIO"],
                                            "FECHA_ESTIMADA_LLEGADA" => $orden_venta["FECHA_ESTIMADA_LLEGADA"],
                                            "FECHA_RECEPCION" => $orden_venta["FECHA_RECEPCION"],
                                            "STATUS" => $orden_venta["STATUS"],
                                            "DETALLE_CARGADO" => $orden_venta["DETALLE_CARGADO"],
                                            "PRECIOS_Y_UNIDADES" => $orden_venta["PRECIOS_Y_UNIDADES"],
                                            "TIPO_INTENCION_PAGO" => $intencion_pago_nodum["ID"],
                                            "COMENTARIOS" => $orden_venta["COMENTARIOS"],
                                            "USUARIO_SALIDA" => $orden_venta["ID"],
                                            "ARCHIVADO" => $orden_venta["ARCHIVADO"],
                                        ],
                                        [
                                            "ID_INSTANCIA" => $instancia_nodum,
                                            "ID" => $orden_nodum["ID"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = $error_info [1];
                        $mensaje_error = $error_info[2]."<g>";
                        return false;
                    }

                    if($orden_venta["DETALLE_CARGADO"] == "1")
                    {
                        foreach ($detalles_venta_kubotix as $index_detalle_venta => $producto_venta_kubotix) 
                        {
                            $producto_venta_nodum = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                                        "ID_EXTERNO" => $producto_venta_kubotix["ID"],
                                                                    ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = $error_info [1];
                                $mensaje_error = $error_info[2]."<h>";
                                return false;
                            }
                            $producto_inventario_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "*",
                                                                            [
                                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                                                "ID_EXTERNO" => $producto_venta_kubotix["ID_PRODUCTO"],
                                                                                "ARCHIVADO" => 0
                                                                            ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = $error_info [1];
                                $mensaje_error = $error_info[2]."<i>";
                                return false;
                            }

                            $incidencia_kubotix = $database->get("TBL_KUBOTIX_ORDENES_INCIDENCIAS",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS" => ["ID_INCIDENCIA_CATALOGO" => "ID"],
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.NOMBRE_RESPONSABLE",
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.TIPO",
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.COMENTARIOS",
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.ARCHIVADO",
                                                                        "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.NOMBRE(NOMBRE_INCIDENCIA)",
                                                                        "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.NOMBRE(ID_INCIDENCIA_CATALOGO)",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID_INSTANCIA" => $instancia_kubotix,
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID" => $producto_venta_kubotix["ID_INCIDENCIA"],
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.ARCHIVADO" => 0
                                                                    ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = $error_info [1];
                                $mensaje_error = $error_info[2]."<j>";
                                return false;
                            }

                            if($producto_venta_nodum)
                            {
                                $incidencia_nodum = $database->get("TBL_NODUM_ORDENES_INCIDENCIA", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                                        "ID" => $producto_venta_nodum["ID_INCIDENCIA"],
                                                                        "ARCHIVADO" => 0
                                                                    ]
                                );
                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = $error_info [1];
                                    $mensaje_error = $error_info[2]."<k>";
                                    return false;
                                }
                                if($incidencia_kubotix)
                                {
                                    $incidencia_catalogo_nodum = $database->get("TBL_NODUM_ORDENES_CATALOGO_INCIDENCIAS", "*",
                                                                                    [
                                                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                                                        "ID_EXTERNO" => $incidencia_kubotix["ID_INCIDENCIA_CATALOGO"]
                                                                                    ]
                                    );
                                    $error_info = $database->error();
                                    if($error_info[2])
                                    {
                                        $codigo_error = $error_info [1];
                                        $mensaje_error = $error_info[2]."<l>";
                                        return false;
                                    }

                                    if($incidencia_nodum)
                                    {
                                        $database->update("TBL_NODUM_ORDENES_INCIDENCIA", 
                                                            [
                                                                "NOMBRE_RESPONSABLE" => $incidencia_kubotix["NOMBRE_RESPONSABLE"],
                                                                "TIPO" => $incidencia_kubotix["TIPO"],
                                                                "COMENTARIOS" => $incidencia_kubotix["COMENTARIOS"],
                                                                "ARCHIVADO" => $incidencia_kubotix["ARCHIVADO"],
                                                                "ID_INCIDENCIA_CATALOGO" => $incidencia_catalogo_nodum["ID"],
                                                            ],
                                                            [
                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                                "ID" => $incidencia_nodum["ID"],
                                                            ]
                                        );
                                        $error_info = $database->error();
                                        if($error_info[2])
                                        {
                                            $codigo_error = $error_info [1];
                                            $mensaje_error = $error_info[2]."<m>";
                                            return false;
                                        }
                                    }
                                    else
                                    {
                                        $database->insert("TBL_NODUM_ORDENES_INCIDENCIA", 
                                                            [
                                                                "ID_EXTERNO" => $incidencia_kubotix["ID"],
                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                                "NOMBRE_RESPONSABLE" => $incidencia_kubotix["NOMBRE_RESPONSABLE"],
                                                                "TIPO" => $incidencia_kubotix["TIPO"],
                                                                "COMENTARIOS" => $incidencia_kubotix["COMENTARIOS"],
                                                                "ARCHIVADO" => $incidencia_kubotix["ARCHIVADO"],
                                                                "ID_INCIDENCIA_CATALOGO" => $incidencia_catalogo_nodum["ID"],
                                                            ]
                                        );
                                        $error_info = $database->error();
                                        if($error_info[2])
                                        {
                                            $codigo_error = $error_info [1];
                                            $mensaje_error = $error_info[2]."<n>";
                                            return false;
                                        }
                                        $incidencia_nodum["ID"] = $database -> id();
                                    }
                                }

                                $database->update("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE",
                                                    [
                                                        "ID_PRODUCTO" => $producto_inventario_nodum["ID"],
                                                        "ID_INCIDENCIA" => $incidencia_nodum["ID"],
                                                        "CANTIDAD_SOLICITADA" => $producto_venta_kubotix["CANTIDAD_SOLICITADA"],
                                                        "CANTIDAD_ENVIADA" => $producto_venta_kubotix["CANTIDAD_ENVIADA"],
                                                        "PRECIO_VENTA_PUBLICO" => $producto_venta_kubotix["PRECIO_VENTA_PUBLICO"],
                                                        "DESCUENTO_PORCENTUAL" => $producto_venta_kubotix["DESCUENTO_PORCENTUAL"],
                                                        "DESCUENTO_EFECTIVO" => $producto_venta_kubotix["DESCUENTO_EFECTIVO"],
                                                        "COSTO_INDIVIDUAL" => $producto_venta_kubotix["COSTO_INDIVIDUAL"],
                                                        "ARCHIVADO" => $producto_venta_kubotix["ARCHIVADO"],
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                        "ID" => $producto_venta_nodum["ID"]
                                                    ]
                                );
                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = $error_info [1];
                                    $mensaje_error = $error_info[2]."<o>";
                                    return false;
                                }
                            }
                            else
                            {
                                if($incidencia_kubotix)
                                {
                                    
                                    $incidencia_catalogo_nodum = $database->get("TBL_NODUM_ORDENES_CATALOGO_INCIDENCIAS", "*",
                                                                                    [
                                                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                                                        "ID_EXTERNO" => $incidencia_kubotix["ID_INCIDENCIA_CATALOGO"]
                                                                                    ]
                                    );
                                    $error_info = $database->error();
                                    if($error_info[2])
                                    {
                                        $codigo_error = $error_info [1];
                                        $mensaje_error = $error_info[2]."<p>";
                                        return false;
                                    }
                                    
                                    $database->insert("TBL_NODUM_ORDENES_INCIDENCIA", 
                                                        [
                                                            "ID_EXTERNO" => $incidencia_kubotix["ID"],
                                                            "ID_INSTANCIA" => $instancia_nodum,
                                                            "NOMBRE_RESPONSABLE" => $incidencia_kubotix["NOMBRE_RESPONSABLE"],
                                                            "TIPO" => $incidencia_kubotix["TIPO"],
                                                            "COMENTARIOS" => $incidencia_kubotix["COMENTARIOS"],
                                                            "ARCHIVADO" => $incidencia_kubotix["ARCHIVADO"],
                                                            "ID_INCIDENCIA_CATALOGO" => $incidencia_catalogo_nodum["ID"],
                                                        ]
                                    );
                                    $error_info = $database->error();
                                    if($error_info[2])
                                    {
                                        $codigo_error = $error_info [1];
                                        $mensaje_error = $error_info[2]."<q>";
                                        return false;
                                    }
                                    $incidencia_nodum["ID"] = $database -> id();
                                }

                                $database->insert("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE",
                                                    [
                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                        "ID_EXTERNO" => $producto_venta_kubotix["ID"],
                                                        "ID_ORDEN_SALIDA" => $orden_nodum["ID"],
                                                        "ID_PRODUCTO" => $producto_inventario_nodum["ID"],
                                                        "ID_INCIDENCIA" => $incidencia_nodum["ID"],
                                                        "CANTIDAD_SOLICITADA" => $producto_venta_kubotix["CANTIDAD_SOLICITADA"],
                                                        "CANTIDAD_ENVIADA" => $producto_venta_kubotix["CANTIDAD_ENVIADA"],
                                                        "PRECIO_VENTA_PUBLICO" => $producto_venta_kubotix["PRECIO_VENTA_PUBLICO"],
                                                        "DESCUENTO_PORCENTUAL" => $producto_venta_kubotix["DESCUENTO_PORCENTUAL"],
                                                        "DESCUENTO_EFECTIVO" => $producto_venta_kubotix["DESCUENTO_EFECTIVO"],
                                                        "COSTO_INDIVIDUAL" => $producto_venta_kubotix["COSTO_INDIVIDUAL"],
                                                        "ARCHIVADO" => $producto_venta_kubotix["ARCHIVADO"],
                                                    ]
                                );
                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = $error_info [1];
                                    $mensaje_error = $error_info[2]."<r>";
                                    return false;
                                }
                            }

                        }
                    }
                }
                else
                {
                    $database->insert("TBL_NODUM_VENTAS_ORDENES_VENTA",
                                        [
                                            "ID_INSTANCIA" => $instancia_nodum,
                                            "ID_CLIENTE" => $cliente["ID"],
                                            "ID_EXTERNO" => $orden_venta["ID"],
                                            "ID_AGENTE" => $cliente["ID_VENDEDOR_ASIGNADO"],
                                            "ID_ALMACEN_SALIDA" => $almacen_nodum["ID"],
                                            "CODIGO_INTERNO" => $orden_venta["CODIGO_INTERNO"],
                                            "FECHA_PROGRAMADA_ENVIO" => $orden_venta["FECHA_PROGRAMADA_ENVIO"],
                                            "FECHA_ESTIMADA_LLEGADA" => $orden_venta["FECHA_ESTIMADA_LLEGADA"],
                                            "FECHA_RECEPCION" => $orden_venta["FECHA_RECEPCION"],
                                            "STATUS" => $orden_venta["STATUS"],
                                            "DETALLE_CARGADO" => $orden_venta["DETALLE_CARGADO"],
                                            "PRECIOS_Y_UNIDADES" => $orden_venta["PRECIOS_Y_UNIDADES"],
                                            "TIPO_INTENCION_PAGO" => $intencion_pago_nodum["ID"],
                                            "COMENTARIOS" => $orden_venta["COMENTARIOS"],
                                            "USUARIO_SALIDA" => $orden_venta["ID"],
                                            "ARCHIVADO" => $orden_venta["ARCHIVADO"],
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = $error_info [1];
                        $mensaje_error = $error_info[2]."<s>";
                        return false;
                    }

                    $id_orden_nodum_insertada = $database -> id();
                    if($orden_venta["DETALLE_CARGADO"] == "1")
                    {
                        foreach ($detalles_venta_kubotix as $index_detalle_venta => $producto_venta_kubotix) 
                        {

                            $producto_inventario_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "*",
                                                                            [
                                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                                                "ID_EXTERNO" => $producto_venta_kubotix["ID_PRODUCTO"],
                                                                                "ARCHIVADO" => 0
                                                                            ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = $error_info [1];
                                $mensaje_error = $error_info[2]."<t>";
                                return false;
                            }
                            //echo $producto_venta_kubotix["ID_PRODUCTO"]."\n";

                            $incidencia_kubotix = $database->get("TBL_KUBOTIX_ORDENES_INCIDENCIAS",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS" => ["ID_INCIDENCIA_CATALOGO" => "ID"],
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.NOMBRE_RESPONSABLE",
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.TIPO",
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.COMENTARIOS",
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.ARCHIVADO",
                                                                        "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.NOMBRE(NOMBRE_INCIDENCIA)",
                                                                        "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.NOMBRE(ID_INCIDENCIA_CATALOGO)",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID_INSTANCIA" => $instancia_kubotix,
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID" => $producto_venta_kubotix["ID_INCIDENCIA"],
                                                                        "TBL_KUBOTIX_ORDENES_INCIDENCIAS.ARCHIVADO" => 0
                                                                    ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = $error_info [1];
                                $mensaje_error = $error_info[2]."<u>";
                                return false;
                            }

                            
                            if($incidencia_kubotix)
                            {
                                $incidencia_catalogo_nodum = $database->get("TBL_NODUM_ORDENES_CATALOGO_INCIDENCIAS", "*",
                                                                                [
                                                                                    "ID_INSTANCIA" => $instancia_nodum,
                                                                                    "ID_EXTERNO" => $incidencia_kubotix["ID_INCIDENCIA_CATALOGO"]
                                                                                ]
                                );
                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = $error_info [1];
                                    $mensaje_error = $error_info[2]."<v>";
                                    return false;
                                }
                                $database->insert("TBL_NODUM_ORDENES_INCIDENCIA", 
                                                    [
                                                        "ID_EXTERNO" => $incidencia_kubotix["ID"],
                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                        "NOMBRE_RESPONSABLE" => $incidencia_kubotix["NOMBRE_RESPONSABLE"],
                                                        "TIPO" => $incidencia_kubotix["TIPO"],
                                                        "COMENTARIOS" => $incidencia_kubotix["COMENTARIOS"],
                                                        "ARCHIVADO" => $incidencia_kubotix["ARCHIVADO"],
                                                        "ID_INCIDENCIA_CATALOGO" => $incidencia_catalogo_nodum["ID"],
                                                    ]
                                );
                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = $error_info [1];
                                    $mensaje_error = $error_info[2]."<w>";
                                    return false;
                                }

                                $incidencia_nodum["ID"] = $database -> id();
                            }

                            $database->insert("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE",
                                                [
                                                    "ID_ORDEN_SALIDA" => $id_orden_nodum_insertada,
                                                    "ID_INSTANCIA" => $instancia_nodum,
                                                    "ID_EXTERNO" => $producto_venta_kubotix["ID"],
                                                    "ID_PRODUCTO" => $producto_inventario_nodum["ID"],
                                                    "ID_INCIDENCIA" => $incidencia_nodum["ID"],
                                                    "CANTIDAD_SOLICITADA" => $producto_venta_kubotix["CANTIDAD_SOLICITADA"],
                                                    "CANTIDAD_ENVIADA" => $producto_venta_kubotix["CANTIDAD_ENVIADA"],
                                                    "PRECIO_VENTA_PUBLICO" => $producto_venta_kubotix["PRECIO_VENTA_PUBLICO"]??'0.00',
                                                    "DESCUENTO_PORCENTUAL" => $producto_venta_kubotix["DESCUENTO_PORCENTUAL"],
                                                    "DESCUENTO_EFECTIVO" => $producto_venta_kubotix["DESCUENTO_EFECTIVO"],
                                                    "COSTO_INDIVIDUAL" => $producto_venta_kubotix["COSTO_INDIVIDUAL"],
                                                    "ARCHIVADO" => $producto_venta_kubotix["ARCHIVADO"],
                                                ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = $error_info [1];
                                $mensaje_error = $error_info[2]."<x>";
                                return false;
                            }
                        }
                    }
                }

                $orden_nodum = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA", "*",
                                                [
                                                    "ID_INSTANCIA" => $instancia_nodum,
                                                    "ID_EXTERNO" => $orden_venta["ID"],
                                                ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<y>";
                    return false;
                }

                $orden_nodum_detalles = $database->select("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", "*",
                                                            [
                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                                "ID_ORDEN_SALIDA" => $orden_nodum["ID"],
                                                            ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<z>";
                    return false;
                }

                $data["CLIENTES NODUM"][$index_cliente]["VENTAS_NODUM"][$index_ventas] = $orden_nodum;
                $data["CLIENTES NODUM"][$index_cliente]["VENTAS_NODUM"][$index_ventas]["DETALLE"] = $orden_nodum_detalles;
                $data["CLIENTES NODUM"][$index_cliente]["VENTAS_NODUM"][$index_ventas]["NO_DETALLES"] = count($orden_nodum_detalles);
                $data["CLIENTES NODUM"][$index_cliente]["NO_VENTAS_NODUM"]++;
                



            }
        }        
    
        return true;
    },true);
    
    $respuesta_log_errores = $database->action(function($database)use(&$id_error, $respuesta, &$codigo_error, &$mensaje_error, $instancia_nodum, $tipo_error, $INSTANCIA, $USUARIO)
    {
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $instancia_nodum,
                                "TIPO" => 'SYNC',
                                "CODIGO" => $respuesta? 'SYNC-OK' : $codigo_error,
                                "DESCRIPCION" => $respuesta? 'success' : $mensaje_error,
                                "RUTA_SERVICIO" => "public/sync/kubotix_to_nodum/ordenes_venta/",
                                "UBICACION_ARCHIVO" => "sync-kubotix-nodum.php",
                                "USUARIO_INCIDENCIA" => "sync-auto",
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
    }, true);

    $response = [
        "response" => "ok",
        "title" => "Sync ordenes de venta terminado",
        "message" => "El proceso de sincronización de ordenes de venta ha terminado: ". date("Y-m-d H-i-s")."-".$database->error()[2]
    ];
    
    print_r(json_encode($response));

}, $entidad . "make_sync_ordenes_venta");

// ==================== SINCRONIZADOR DE CUENTAS_X_COBRAR ===================== 
$router->map('POST', "$entidad/cuentas_x_cobrar/", function () {
    global $database;

    $instancia_nodum = 78;//$_REQUEST["id_instancia_nodum"];
    $instancia_kubotix = 78; //$_REQUEST["id_instancia_kubotix"];

    $respuesta = $database->action(function($database)use($id_instancia, $instancia_nodum, $instancia_kubotix, &$codigo_error, &$mensaje_error, &$data)
    {
        $clientes_nodum = $database->select("TBL_NODUM_COMERCIAL_CLIENTES", "*",
                                            [
                                                "ID_INSTANCIA" => $instancia_nodum,
                                                "ARCHIVADO" => 0
                                            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2]."<a>";
            return false;
        }

        $data["CLIENTES NODUM"] = $clientes_nodum;

        foreach ($clientes_nodum as $index_cliente => $cliente) 
        {
            $cuentas_cobrar_kubotix = $database->select("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                                            [
                                                                "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["ID_ORDEN_SALIDA" => "ID"],
                                                                "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                                "[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS" => ["ID_TIPO" => "ID"],
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_CREACION",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.MONTO_TOTAL",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.MONTO_PAGABLE",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.SALDO",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_ACTUALIZACION",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.DETALLABLE",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO",
                                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID(ID_ORDEN_VENTA)",
                                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO",
                                                                //"TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                                                //"TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.CLAVE(CLAVE_ALMACEN)",
                                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.ID(ID_TIPO_INTENCION_PAGO)",
                                                                "TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(NOMBRE_INTENCION_PAGO)",
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA" => $instancia_kubotix,
                                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE" => $cliente["ID_EXTERNO"],
                                                            ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<b>";
                return false;
            }

            $data["CLIENTES NODUM"][$index_cliente]["CUENTAS_KUBOTIX"] = $cuentas_cobrar_kubotix;
            $data["CLIENTES NODUM"][$index_cliente]["NO_CUENTAS_KUBOTIX"] = count($cuentas_cobrar_kubotix);


            foreach ($cuentas_cobrar_kubotix as $index_cuentas => $cuenta_kubotix) 
            {
                $orden_venta_nodum = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA", "*",
                                                        [
                                                            "ID_INSTANCIA" => $instancia_nodum,
                                                            "OR"=>[
                                                                "ID_EXTERNO" => $cuenta_kubotix["ID_ORDEN_VENTA"],
                                                                "CODIGO_INTERNO" => $cuenta_kubotix["CODIGO_INTERNO"],
                                                            ],
                                                            "ID_CLIENTE" => $cliente["ID"],
                                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<c>";
                    return false;
                }

                $cuenta_nodum = $database->get("TBL_NODUM_VENTAS_CUENTAS_X_COBRAR", "*",
                                                [
                                                    "ID_INSTANCIA" => $instancia_nodum,
                                                    "ID_EXTERNO" => $cuenta_kubotix["ID"],
                                                    "ID_ORDEN_SALIDA" => $cuenta_kubotix["ID_ORDEN_VENTA"],
                                                    "ID_CLIENTE" => $cliente["ID"],
                                                    "ARCHIVADO" => 0
                                                ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<d>";
                    return false;
                }


                //Generalidades independientes de si existe o no todavía en nodum
                $intencion_pago_nodum = $database->get("TBL_NODUM_CATALOGO_TIPOS_CUENTAS", "*",
                                                        [
                                                            "ID_INSTANCIA" => $instancia_nodum,
                                                            "NOMBRE" => $cuenta_kubotix["NOMBRE_INTENCION_PAGO"],
                                                            "ARCHIVADO" => 0
                                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<e>";
                    return false;
                }

                $almacen_nodum = $database->get("TBL_NODUM_INVENTARIO_ALMACENES", "*",
                                                        [
                                                            "ID_INSTANCIA" => $instancia_nodum,
                                                            "CLAVE" => $cuenta_kubotix["CLAVE_ALMACEN"],
                                                            "NOMBRE_ALMACEN" => $cuenta_kubotix["ALMACEN"],
                                                            "ARCHIVADO" => 0
                                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<f>";
                    return false;
                }

                $ingresos_cuenta_kubotix = $database->select('TBL_KUBOTIX_CONTABILIDAD_INGRESOS',
                                                                [
                                                                    'ID',
                                                                    'ID_CUENTA_POR_COBRAR',
                                                                    'FECHA_CREACION',
                                                                    'MONTO',
                                                                    'DESCRIPCION',
                                                                    'FORMA',
                                                                    'REFERENCIA',
                                                                    'ID_CORTE_GLOBAL',
                                                                    'DETALLADO',
                                                                    'ARCHIVADO',
                                                                    'FECHA_MOVIMIENTO',
                                                                ],
                                                                [
                                                                    "ID_CUENTA_POR_COBRAR" => $cuenta_kubotix["ID"],
                                                                    "ID_INSTANCIA" => $instancia_kubotix,
                                                                ]
                );
        
                $error_info = $database->error();
                if ($error_info[2]) //Obtención de errores por ejecución de consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<g>";
                    return false;
                }

                $data["CLIENTES NODUM"][$index_cliente]["CUENTAS_KUBOTIX"][$index_cuentas]["INGRESOS"] = $ingresos_cuenta_kubotix;
                $data["CLIENTES NODUM"][$index_cliente]["CUENTAS_KUBOTIX"][$index_cuentas]["NO_INGRESOS"] = count($ingresos_cuenta_kubotix);


                if($cuenta_nodum)
                {
                    $database->update("TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                        [
                                            "ID_EXTERNO" => $cuenta_kubotix["ID"],
                                            "ID_ORDEN_SALIDA" => $orden_venta_nodum["ID"],
                                            "ID_ALMACEN" => $almacen_nodum["ID"],
                                            "ID_TIPO" => $intencion_pago_nodum["ID"],
                                            "FECHA_CREACION" => $cuenta_kubotix["FECHA_RECEPCION"],
                                            "MONTO_TOTAL" => $cuenta_kubotix["MONTO_TOTAL"],
                                            "MONTO_PAGABLE" => $cuenta_kubotix["MONTO_PAGABLE"],
                                            "SALDO" => $cuenta_kubotix["SALDO"],
                                            "STATUS" => $cuenta_kubotix["STATUS"],
                                            "DETALLABLE" => $cuenta_kubotix["DETALLABLE"],
                                            "ARCHIVADO" => $cuenta_kubotix["ARCHIVADO"],
                                        ],
                                        [
                                            "ID_INSTANCIA" => $instancia_nodum,
                                            "ID" => $cuenta_nodum["ID"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = $error_info [1];
                        $mensaje_error = $error_info[2]."<h>";
                        return false;
                    }
                    
                    
                }
                else
                {
                    $database->insert("TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                        [
                                            "ID_INSTANCIA" =>  $instancia_nodum,
                                            "ID_EXTERNO" => $cuenta_kubotix["ID"],
                                            "ID_ORDEN_SALIDA" => $orden_venta_nodum["ID"],
                                            "ID_CLIENTE" => $cliente["ID"],
                                            "ID_ALMACEN" => $almacen_nodum["ID"],
                                            "ID_TIPO" => $intencion_pago_nodum["ID"],
                                            "FECHA_CREACION" => $cuenta_kubotix["FECHA_RECEPCION"],
                                            "MONTO_TOTAL" => $cuenta_kubotix["MONTO_TOTAL"],
                                            "MONTO_PAGABLE" => $cuenta_kubotix["MONTO_PAGABLE"],
                                            "SALDO" => $cuenta_kubotix["SALDO"],
                                            "STATUS" => $cuenta_kubotix["STATUS"],
                                            "DETALLABLE" => $cuenta_kubotix["DETALLABLE"],
                                            "ARCHIVADO" => $cuenta_kubotix["ARCHIVADO"],
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = $error_info [1];
                        $mensaje_error = $error_info[2]."<i>";;
                        return false;
                    }

                    $id_cuenta_nodum_insertada = $database -> id();
                    

                }

                $cuenta_nodum = $database->get("TBL_NODUM_VENTAS_CUENTAS_X_COBRAR", "*",
                                                [
                                                    "ID_INSTANCIA" => $instancia_nodum,
                                                    "ID_EXTERNO" => $cuenta_kubotix["ID"],
                                                ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<j>";
                    return false;
                }



                foreach ($ingresos_cuenta_kubotix as $index_ingreso_kubotix => $ingreso_kubotix) 
                {
                    $ingreso_nodum = $database->get("TBL_NODUM_VENTAS_INGRESOS", "*",
                                                            [
                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                                "ID_EXTERNO" => $ingreso_kubotix["ID"],
                                                            ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = $error_info [1];
                        $mensaje_error = $error_info[2]."<k>";
                        return false;
                    }

                    if($ingreso_nodum)
                    {

                        $database->update("TBL_NODUM_VENTAS_INGRESOS",
                                            [
                                                "ID_EXTERNO" => $ingreso_kubotix["ID"],
                                                "ID_CUENTA_POR_COBRAR" => $cuenta_nodum["ID"],
                                                "MONTO" => $ingreso_kubotix["MONTO"],
                                                "DESCRIPCION" => $ingreso_kubotix["DESCRIPCION"],
                                                "FORMA" => $ingreso_kubotix["FORMA"],
                                                "REFERENCIA" => $ingreso_kubotix["REFERENCIA"],
                                                "DETALLADO" => $ingreso_kubotix["DETALLADO"],
                                                "ARCHIVADO" => $ingreso_kubotix["ARCHIVADO"],

                                            ],
                                            [
                                                "ID_INSTANCIA" => $instancia_nodum,
                                                "ID" => $ingreso_nodum["ID"]
                                            ]
                        );
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = $error_info [1];
                            $mensaje_error = $error_info[2]."<l>";
                            return false;
                        }
                    }
                    else
                    {
                        $database->insert("TBL_NODUM_VENTAS_INGRESOS",
                                            [
                                                "ID_INSTANCIA" => $instancia_nodum,
                                                "ID_EXTERNO" => $ingreso_kubotix["ID"],
                                                "ID_CUENTA_POR_COBRAR" => $cuenta_nodum["ID"],
                                                "MONTO" => $ingreso_kubotix["MONTO"],
                                                "DESCRIPCION" => $ingreso_kubotix["DESCRIPCION"],
                                                "FORMA" => $ingreso_kubotix["FORMA"],
                                                "REFERENCIA" => $ingreso_kubotix["REFERENCIA"],
                                                "DETALLADO" => $ingreso_kubotix["DETALLADO"],
                                                "ARCHIVADO" => $ingreso_kubotix["ARCHIVADO"],
                                            ]
                        );
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = $error_info [1];
                            $mensaje_error = $error_info[2]."<m>";
                            return false;
                        }
                    }

                }

                $ingresos_nodum = $database->select("TBL_NODUM_VENTAS_INGRESOS", "*",
                                                            [
                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                                "ID_CUENTA_POR_COBRAR" => $cuenta_nodum["ID"],
                                                            ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<n>";
                    return false;
                }

                $data["CLIENTES NODUM"][$index_cliente]["CUENTAS_NODUM"][$index_cuentas] = $cuenta_nodum;
                $data["CLIENTES NODUM"][$index_cliente]["CUENTAS_NODUM"][$index_cuentas]["INGRESOS"] = $ingresos_nodum;
                $data["CLIENTES NODUM"][$index_cliente]["CUENTAS_NODUM"][$index_cuentas]["NO_INGRESOS"] = count($ingresos_nodum);
                $data["CLIENTES NODUM"][$index_cliente]["NO_CUENTAS_NODUM"]++;
            }
        }        
    
        return true;
    },true);
    
    $respuesta_log_errores = $database->action(function($database)use(&$id_error, $respuesta, &$codigo_error, &$mensaje_error, $instancia_nodum, $tipo_error, $INSTANCIA, $USUARIO)
    {
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $instancia_nodum,
                                "TIPO" => 'SYNC',
                                "CODIGO" => $respuesta? 'SYNC-OK' : $codigo_error,
                                "DESCRIPCION" => $respuesta? 'success' : $mensaje_error,
                                "RUTA_SERVICIO" => "public/sync/kubotix_to_nodum/cuentas_x_cobrar/",
                                "UBICACION_ARCHIVO" => "sync-kubotix-nodum.php",
                                "USUARIO_INCIDENCIA" => "sync-auto",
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
    }, true);

    $response = [
        "response" => "ok",
        "title" => "Sync cuentas por cobrar terminado",
        "message" => "El proceso de sincronización de cuentas por cobrar ha terminado: ". date("Y-m-d H-i-s")."-".$database->error()[2]
    ];
    
    print_r(json_encode($response));

}, $entidad . "make_sync_cuentas_cobrar");

// ==================== SINCRONIZADOR DE PRODUCTOS ===================== 
$router->map('POST', "$entidad/productos/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $instancia_nodum = $_REQUEST["ins_nd"]; //Instancia Nodum
    $instancia_kubotix = $_REQUEST["ins_kb"]; // Instancia Kubotix

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database)use($instancia_nodum, $instancia_kubotix, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {


        ///Sincronización características
        $caracteristicas_kubotix = $database->select("TBL_KUBOTIX_INVENTARIO_CARATERISTICAS", "*",
                                                        [
                                                            "ID_INSTANCIA" => $instancia_kubotix,
                                                        ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2]."<a>";
            return false;
        }
        
        //$data["CARACTERISTICAS_KUBOTIX"] = $caracteristicas_kubotix;

        foreach ($caracteristicas_kubotix as $index_caracteristica=> $caracteristica_kubotix) 
        {
            $caracteristica_nodum = $database->get("TBL_NODUM_INVENTARIO_CARACTERISTICAS", "*", 
                                                    [
                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                        "ID_EXTERNO" => $caracteristica_kubotix["ID"],
                                                    ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<b>";
                return false;
            }

            if($caracteristica_nodum)
            {
                $database->update("TBL_NODUM_INVENTARIO_CARACTERISTICAS",
                                    [
                                        "CARACTERISTICA" => $caracteristica_kubotix["CARACTERISTICA"],
                                        "DESCRIPCION" => $caracteristica_kubotix["DESCRIPCION"],
                                        "ARCHIVADO" => $caracteristica_kubotix["ARCHIVADO"],
                                    ],
                                    [
                                        "ID_INSTANCIA" => $instancia_nodum,
                                        "ID_EXTERNO" => $caracteristica_kubotix["ID"],
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]){
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<c>";
                    return false;
                }
            }
            else
            {
                $database->insert("TBL_NODUM_INVENTARIO_CARACTERISTICAS",
                                    [
                                        "ID_INSTANCIA" => $instancia_nodum,
                                        "ID_EXTERNO" => $caracteristica_kubotix["ID"],
                                        "CARACTERISTICA" => $caracteristica_kubotix["CARACTERISTICA"],
                                        "DESCRIPCION" => $caracteristica_kubotix["DESCRIPCION"],
                                        "ARCHIVADO" => $caracteristica_kubotix["ARCHIVADO"],
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]){
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<d>";
                    return false;
                }
            }
        }

        /**** LINEAS PARA DEPURAR Y VER LOS DATOS DE SERVICIO *****/

            $caracteristicas_nodum = $database->select("TBL_NODUM_INVENTARIO_CARACTERISTICAS", "*",
                                                            [
                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                            ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<e>";
                return false;
            }
            
            //$data["CARACTERISTICAS_NODUM"] = $caracteristicas_nodum;

            //print_r($caracteristicas_nodum);
        /**********************************************************/

        //Sincronización de productos
        $productos_kubotix = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                               [
                                                    "[><]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => ["ID_CATEGORIA" => "ID"],
                                                    "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"],
                                                    
                                               ],
                                               [
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.DESCRIPCION",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.ID(ID_CATEGORIA)",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.NOMBRE_CORTO_CATEGORIA",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.NOMBRE_LARGO_CATEGORIA",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_INTERNA_CATEGORIA",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.CLAVE(CLAVE_PROVEEDOR)",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(NOMBRE_PROVEDOR)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO",
                                                ],
                                               [
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $instancia_kubotix,
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0
                                               ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2]."<f>";
            return false;
        }

        //$data["PRODUCTOS_KUBOTIX"] = $productos_kubotix;

        //$data["PRODUCTOS_NODUM"] = [];

        foreach ($productos_kubotix as $index_producto => $producto_kubotix) 
        {
            /**** LINEAS PARA DEPURAR Y VER LOS DATOS DE SERVICIO *****/
                $data["PRODUCTOS_KUBOTIX"][$index_producto]["CATEGORIA"] = ["CLAVE" => $producto_kubotix["CLAVE_INTERNA_CATEGORIA"],"NOMBRE" => $producto_kubotix["NOMBRE_CORTO_CATEGORIA"]];
            /**********************************************************/

            $categoria_nodum = $database->get("TBL_NODUM_INVENTARIO_CATEGORIA", "*", 
                                                            [
                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                                "NOMBRE_CORTO_CATEGORIA" => $producto_kubotix["NOMBRE_CORTO_CATEGORIA"],
                                                                "CLAVE_INTERNA_CATEGORIA" => $producto_kubotix["CLAVE_INTERNA_CATEGORIA"],
                                                                "ARCHIVADO" => 0
                                                            ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<g>";
                return false;
            }

            if($categoria_nodum)
            {
                $database->update("TBL_NODUM_INVENTARIO_CATEGORIA",
                                    [
                                        "NOMBRE_CORTO_CATEGORIA" => $producto_kubotix["NOMBRE_CORTO_CATEGORIA"],
                                        "NOMBRE_LARGO_CATEGORIA" => $producto_kubotix["NOMBRE_LARGO_CATEGORIA"],
                                        "CLAVE_INTERNA_CATEGORIA" => $producto_kubotix["CLAVE_INTERNA_CATEGORIA"],
                                    ],
                                    [
                                        "ID_INSTANCIA" => $instancia_nodum,
                                        "ID" => $categoria_nodum["ID"],
                                        "ARCHIVADO" => 0
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]){
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<h>";
                    return false;
                }
            }
            else
            {
                $database->insert("TBL_NODUM_INVENTARIO_CATEGORIA",
                                    [
                                        "ID_INSTANCIA" => $instancia_nodum,
                                        "NOMBRE_CORTO_CATEGORIA" => $producto_kubotix["NOMBRE_CORTO_CATEGORIA"],
                                        "NOMBRE_LARGO_CATEGORIA" => $producto_kubotix["NOMBRE_LARGO_CATEGORIA"],
                                        "CLAVE_INTERNA_CATEGORIA" => $producto_kubotix["CLAVE_INTERNA_CATEGORIA"],
                                        "ARCHIVADO" => 0
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]){
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."<i>";
                    return false;
                }

                $categoria_nodum["ID"] = $database->id();
            }


            /**** LINEAS PARA DEPURAR Y VER LOS DATOS DE SERVICIO *****/
                $categoria_nodum = $database->get("TBL_NODUM_INVENTARIO_CATEGORIA", "*", 
                                                                [
                                                                    "ID_INSTANCIA" => $instancia_nodum,
                                                                    "NOMBRE_CORTO_CATEGORIA" => $producto_kubotix["NOMBRE_CORTO_CATEGORIA"],
                                                                    "CLAVE_INTERNA_CATEGORIA" => $producto_kubotix["CLAVE_INTERNA_CATEGORIA"],
                                                                    "ARCHIVADO" => 0
                                                                ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<j>";
                    return false;
                }
                //$data["PRODUCTOS_NODUM"][$index_producto]["CATEGORIA"] = $categoria_nodum;
            /**********************************************************/

            $producto_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "*", 
                                                [
                                                    "ID_INSTANCIA" => $instancia_nodum,
                                                    "ID_EXTERNO" => $producto_kubotix["ID"],
                                                    "ARCHIVADO" => 0
                                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<k>";
                return false;
            }

            if($producto_nodum)
            {
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID_PROVEEDOR" => $producto_kubotix["NOMBRE_PROVEDOR"],
                                        "SKU" => $producto_kubotix["SKU"],
                                        "NOMBRE_PRODUCTO" => $producto_kubotix["NOMBRE_PRODUCTO"],
                                        "IMAGEN" => $producto_kubotix["IMAGEN"],
                                        "PRECIO_REFERENCIA" => $producto_kubotix["PRECIO_REFERENCIA"],
                                        "COSTO_REFERENCIA" => $producto_kubotix["COSTO_REFERENCIA"],
                                        "TIPO" => $producto_kubotix["TIPO"],
                                        "DESCRIPCION" => $producto_kubotix["DESCRIPCION"],
                                        "ARCHIVADO" => $producto_kubotix["ARCHIVADO"],
                                    ],
                                    [
                                        "ID_INSTANCIA" => $instancia_nodum,
                                        "ID" => $categoria_producto_kubotix["ID"],
                                        "ARCHIVADO" => 0
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]){
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."a";
                    return false;
                }
            }
            else
            {
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID_INSTANCIA" => $instancia_nodum,
                                        "ID_EXTERNO" => $producto_kubotix["ID"],
                                        "ID_PROVEEDOR" => $producto_kubotix["NOMBRE_PROVEDOR"],
                                        "SKU" => $producto_kubotix["SKU"],
                                        "NOMBRE_PRODUCTO" => $producto_kubotix["NOMBRE_PRODUCTO"],
                                        "IMAGEN" => $producto_kubotix["IMAGEN"],
                                        "PRECIO_REFERENCIA" => $producto_kubotix["PRECIO_REFERENCIA"],
                                        "COSTO_REFERENCIA" => $producto_kubotix["COSTO_REFERENCIA"],
                                        "TIPO" => $producto_kubotix["TIPO"],
                                        "DESCRIPCION" => $producto_kubotix["DESCRIPCION"],
                                        "ARCHIVADO" => $producto_kubotix["ARCHIVADO"],
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]){
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."b";
                    return false;
                }

                $producto_nodum["ID"] = $database->id();
            }

            /**** LINEAS PARA DEPURAR Y VER LOS DATOS DE SERVICIO *****/
                $producto_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "*", 
                                                    [
                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                        "ID_EXTERNO" => $producto_kubotix["ID"],
                                                        "ARCHIVADO" => 0
                                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<l>";
                    return false;
                }
                //$data["PRODUCTOS_NODUM"][$index_producto]["PRODUCTO"] = $producto_nodum;

                //print_r($producto_nodum);
            /**********************************************************/
            // Relación de categoría con producto
            $categoria_producto_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA", "*", 
                                                        [
                                                            "ID_INSTANCIA" => $instancia_nodum,
                                                            "ID_PRODUCTO" => $producto_nodum["ID"],
                                                            "ID_CATEGORIA" => $categoria_nodum["ID"],
                                                        ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<m>";
                return false;
            }

            if(!$categoria_producto_nodum)
            {
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA",
                                    [
                                        "ID_INSTANCIA" => $instancia_nodum,
                                        "ID_PRODUCTO" => $producto_nodum["ID"],
                                        "ID_CATEGORIA" => $categoria_nodum["ID"],
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]){
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2]."ccc";
                    return false;
                }

            }


            //print_r($producto_kubotix["ID"]);
            // Relación de características con productos
            $caracteristicas_producto_kubotix = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS", "*",
                                                                    [
                                                                        //"ID_INSTANCIA" => $instancia_kubotix,
                                                                        "ID_PRODUCTO" => $producto_kubotix["ID"],
                                                                    ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<n>";
                return false;
            }
            //print_r($caracteristicas_producto_kubotix);

            foreach ($caracteristicas_producto_kubotix as $index_caracteristica => $caracteristica_producto_kubotix) 
            {
                $caracteristica_nodum = $database->get("TBL_NODUM_INVENTARIO_CARACTERISTICAS", "*", 
                                                            [
                                                                "ID_INSTANCIA" => $instancia_nodum,
                                                                "ID_EXTERNO" => $caracteristica_producto_kubotix["ID_CARACTERISTICA"],
                                                            ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<o>";
                    return false;
                }

                //print_r($caracteristica_nodum);
                $caracteristica_producto_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS", "*", 
                                                                    [
                                                                        "ID_INSTANCIA" => $instancia_nodum,
                                                                        "ID_PRODUCTO" => $producto_nodum["ID"],
                                                                        "ID_CARACTERISTICA" => $caracteristica_nodum["CLAVE"],
                                                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<p>";
                    return false;
                }

                if($caracteristica_producto_nodum)
                {
                    $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS",
                                        [
                                            "DETALLE" => $caracteristica_producto_kubotix["DETALLE"],
                                            "ARCHIVADO" => $caracteristica_producto_kubotix["ARCHIVADO"],
                                        ],
                                        [
                                            "ID_INSTANCIA" => $instancia_nodum,
                                            "CLAVE" => $caracteristica_producto_nodum["CLAVE"],
                                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2]){
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2]."<q>";
                        return false;
                    }
                }
                else
                {
                    $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS",
                                        [
                                            "ID_INSTANCIA" => $instancia_nodum,
                                            "ID_PRODUCTO" => $producto_nodum["ID"],
                                            "ID_CARACTERISTICA" => $caracteristica_nodum["CLAVE"],
                                            "DETALLE" => $caracteristica_producto_kubotix["DETALLE"],
                                            "ARCHIVADO" => 0
                                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2]){
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2]."<r>";
                        return false;
                    }
                }
                
            }

            /**** LINEAS PARA DEPURAR Y VER LOS DATOS DE SERVICIO *****/
                $caracteristicas_producto_nodum = $database->select("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS", "*",
                                                                        [
                                                                            "ID_INSTANCIA" => $instancia_nodum,
                                                                            "ID_PRODUCTO" => $producto_nodum["ID"],
                                                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<s>";
                    return false;
                }
                //$data["PRODUCTOS_NODUM"][$index_producto]["CARACTERISTICAS"] = $caracteristicas_producto_nodum;

                //print_r($data["PRODUCTOS_NODUM"]);
            /**********************************************************/
        }


        return true;
    }, true);
    
    $respuesta_log_errores = $database->action(function($database)use(&$id_error, $respuesta, &$codigo_error, &$mensaje_error, $instancia_nodum, $tipo_error, $INSTANCIA, $USUARIO)
    {
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $instancia_nodum,
                                "TIPO" => 'SYNC',
                                "CODIGO" => $respuesta? 'SYNC-OK' : $codigo_error,
                                "DESCRIPCION" => $respuesta? 'success' : $mensaje_error,
                                "RUTA_SERVICIO" => "public/sync/kubotix_to_nodum/productos/",
                                "UBICACION_ARCHIVO" => "sync-kubotix-nodum.php",
                                "USUARIO_INCIDENCIA" => "sync-auto",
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
    }, true);
    
    $response = [
        "response" => "ok",
        "title" => "Sync productos terminado",
        "message" => "El proceso de sincronización de productos ha terminado: ". date("Y-m-d H-i-s")."-".$database->error()[2]
    ];

    print_r(json_encode($response));

}, $entidad . "make_sync_productos");

// ==================== SINCRONIZADOR DE RELACION PRODUCTO_ALMACEN ===================== 
$router->map('POST', "$entidad/productos_almacenes/", function (){
    global $database, $USUARIO;

    $instancia_nodum = $_REQUEST["ins_nd"]; //Instancia Nodum
    $instancia_kubotix = $_REQUEST["ins_kb"]; // Instancia Kubotix

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database)use($instancia_nodum, $instancia_kubotix, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $almacen_kubotix = $_REQUEST["alm_k"]; // Almacén Kubotix
        $almacen_nodum = $_REQUEST["alm_n"]; // Almacén Nodum

        $productos_en_almacen_kubotix = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                            [
                                                                "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
                                                                "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO",
                                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
                                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA",
                                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
                                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO",
                                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.CLAVE(CLAVE_ALMACEN)",
                                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $instancia_kubotix,
                                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
                                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID" => $almacen_kubotix,
                                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                                                            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info [1];
            $mensaje_error = $error_info[2]."<a>";
            return false;
        }

        $data["PRODUCTOS_ALMACEN_KUBOTIX"] = $productos_en_almacen_kubotix;

        //print_r($productos_en_almacen_kubotix);
        //print_r("===============");
        foreach ($productos_en_almacen_kubotix as $index_prod_almacen => $producto_almacen_kubotix)
        {
            $producto_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "*",
                                                [
                                                    "ID_INSTANCIA" => $instancia_nodum,
                                                    "ID_EXTERNO" => $producto_almacen_kubotix["ID_PRODUCTO"],
                                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<b>";
                return false;
            }
            //print_r("PN:");

            //print_r($producto_nodum);
            $producto_almacen_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", "*",
                                                        [
                                                            "ID_PRODUCTO" => $producto_nodum["ID"],
                                                            "ID_ALMACEN" => $almacen_nodum,
                                                            "ID_INSTANCIA" => $instancia_nodum,
                                                        ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2]."<c>";
                return false;
            }
            //print_r("PNA:");
            //print_r($producto_almacen_nodum);

            if($producto_almacen_nodum)
            {
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                    [
                                        "PRECIO_REFERENCIA" => $producto_almacen_kubotix["PRECIO_VENTA"],
                                        "COSTO_REFERENCIA" => $producto_almacen_kubotix["COSTO_COMPRA"],
                                        "EXISTENCIAS" => $producto_almacen_kubotix["EXISTENCIAS"],
                                        "ARCHIVADO" => $producto_almacen_kubotix["ARCHIVADO"],
                                        "USUARIO_ACTUALIZACION" => "sys-sync",
                                    ],
                                    [
                                        "ID_PRODUCTO" => $producto_nodum["ID"],
                                        "ID_ALMACEN" => $almacen_nodum,
                                        "ID_INSTANCIA" => $instancia_nodum,
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<d>";
                    return false;
                }
            }
            else
            {
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                    [
                                        "ID_INSTANCIA" => $instancia_nodum,
                                        "ID_PRODUCTO" => $producto_nodum["ID"],
                                        "ID_ALMACEN" => $almacen_nodum,
                                        "PRECIO_REFERENCIA" => $producto_almacen_kubotix["PRECIO_VENTA"],
                                        "COSTO_REFERENCIA" => $producto_almacen_kubotix["COSTO_COMPRA"],
                                        "EXISTENCIAS" => $producto_almacen_kubotix["EXISTENCIAS"],
                                        "USUARIO_CREACION" => "sys-sync",
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2]."<e>";
                    return false;
                }
            }
        }

        return true;
    }, true);

    $respuesta_log_errores = $database->action(function($database)use(&$id_error, $respuesta, &$codigo_error, &$mensaje_error, $instancia_nodum, $tipo_error, $INSTANCIA, $USUARIO)
    {
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                            [
                                "ID_INSTANCIA" => $instancia_nodum,
                                "TIPO" => "SYNC",
                                "CODIGO" => $respuesta? 'SYNC-OK' : $codigo_error,
                                "DESCRIPCION" => $respuesta? 'success' : $mensaje_error,
                                "RUTA_SERVICIO" => "public/sync/kubotix_to_nodum/productos_almacenes/",
                                "UBICACION_ARCHIVO" => "sync-kubotix-nodum.php",
                                "USUARIO_INCIDENCIA" => "sync-auto",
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
    }, true);

    $response = [
        "response" => "ok",
        "title" => "Sync productos_almacen terminado",
        "message" => "El proceso de sincronización de productos_almacenes ha terminado: ". date("Y-m-d H-i-s")."-".$database->error()[2]
    ];

    print_r(json_encode($response));

}, $entidad . "make_sync_productos_almacenes");

?>