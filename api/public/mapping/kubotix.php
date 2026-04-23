<?php
    // =============== RUTA DE SERVICIOS ==================
    $entidad = "public/kubotix";

    // ===========BUSCADOR DE REMISIONES/ORDENES (COLOCACIÓN) POR PRODUCTOS (NODUM ECOMM DISTRIBUIDORA)================
        $router->map('GET', "$entidad/cliente/colocacion_x_producto/", function () {
            global $database, $INSTANCIA;
        
            $busqueda = $_REQUEST["busqueda"];
            $fecha_min = $_REQUEST["fecha_min"];
            $fecha_max = $_REQUEST["fecha_max"];
            $pagina = $_REQUEST["pagina"];
            $registros_pagina = $_REQUEST["registros_pagina"];

            $respuesta = $database->action(function($database) use (&$INSTANCIA, &$productos_cliente_orden, &$codigo_error, &$mensaje_error, &$tipo_error, $pagina, $registros_pagina, $busqueda, $fecha_min, $fecha_max)
            {
                //Obtención de datos de cliente en nodum
                $usuario_publico_instancia = $database -> get ("TBL_WEBSITE_USUARIOS_PUBLICOS","*",
                                                [
                                                    "EMAIL" => $_REQUEST["email"],
                                                    "ID_INSTANCIA" => $INSTANCIA
                                                ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDK-000001 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $cliente_usuario_nodum = $database -> get( "TBL_NODUM_COMERCIAL_CLIENTES_USUARIOS", "*",
                                                            [
                                                                "ID_USUARIO_PUBLICO" => $usuario_publico_instancia["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]

                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDK-000002 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                //Obtención del cliente equivalente en Kubotix
                $id_cliente_kubotix = $database -> get( "TBL_NODUM_COMERCIAL_CLIENTES", "ID_EXTERNO",
                                                            [
                                                                "ID" => $cliente_usuario_nodum["ID_CLIENTE"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]

                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDK-000003 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                //Implementación dinámica de condiciones de la consulta
                /*$where = "";
                if($busqueda && $busqueda != 'null' && $busqueda != 'null' ) {
                    $where .= " AND (TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") . " OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . ")";
                }*/
                $condiciones = "";

                if (!empty($busqueda) && $busqueda !== 'null' && $busqueda !== '')
                {
                    $condiciones .= "AND (TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%{$busqueda}%") . " OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%{$busqueda}%") . "OR TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO LIKE" . $database->quote("%{$busqueda}%") .") ";
                }

                if (!empty($fecha_min) && $fecha_min !== 'null' && $fecha_min !== '')
                {
                    $condiciones .= "AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION >= " . $database->quote($fecha_min." 00:00:00")." ";
                }

                if (!empty($fecha_max) && $fecha_max !== 'null' && $fecha_max !== '')
                {
                    $condiciones .= "AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION <= " . $database->quote($fecha_max." 23:59:59")." ";
                }

            
                $limit = "";
                if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
                    $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
                }
            
                $productos_cliente_orden = $database -> query("     SELECT
                                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID ID_ORDEN_VENTA,
                                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO CODIGO_ORDEN_VENTA,
                                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                                        (TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA) CANTIDAD_ENVIADA_ABSOLUTA,
                                                                        COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) CANTIDAD_DEVUELTA_ABSOLUTA,
            
                                                                        SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0)) COBRADOS,
                                                                        
                                                                        (
                                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA  - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)
                                                                            - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0))
                                                                        ) COBRABLES,
                                                                        
                                                                        DATE_FORMAT(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION, '%d-%m-%Y a las %h:%i %p') FECHA_CREADA
                                                                        
                                                                    FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS
            
                                                                    LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
            
                                                                    INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
            
                                                                    INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                                        AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                        AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('ENVIADA', 'COMPLETADA')
            
                                                                    LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
            
                                                                    LEFT JOIN (
                                                                        SELECT ID_PRODUCTO, ID_ORDEN_SALIDA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as CANTIDAD_DEVUELTA
                                                                        FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                                        WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                                        GROUP BY ID_PRODUCTO, ID_ORDEN_SALIDA
                                                                    ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA
            
                                                                    WHERE 
                                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = " . $database->quote($id_cliente_kubotix) . "
                                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                        " . $condiciones . "
            
                                                                    GROUP BY
                                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID,
                                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO,
                                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA
                                                                    
                                                                    HAVING COBRABLES >= 0 AND CANTIDAD_ENVIADA_ABSOLUTA > 0
                                                                    
                                                                    ORDER BY 
                                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION ASC,
                                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU ASC
            
                                                                    " . $limit . "
                ")->fetchAll();
            
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDK-000004 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
        
            }, true);

            if(!$mensaje_error)
            {
                $response["response"] = "success";
                $response["data"] = $productos_cliente_orden;
                $response["NUM_VENTAS"] = count($productos_cliente_orden);
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener las consignaciones activas",
                                "message" => "No se pudieron obtener las ventas debido a un error interno <br> Código: ".$codigo_error." -> ".$mensaje_error."<br> <b> Contacte a su administrador o soporte y facilite el una captura de este error</b>"
                ];
            }
            print_r(json_encode($response));
        
        }, $entidad . "get_ordenes_x_producto_colocado");
?>
