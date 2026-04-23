<?php 

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/kubotix/inventario";

// **********************************************************************************
// ************************************ MOVIMIENTOS **********************************
// **********************************************************************************

    // ================ GET ALL movimientos ================= 

    // ================ GET ALL movimientos ================= 
    $router->map( 'GET', "$entidad/all_movimientos/", function(){
        global $database, $INSTANCIA;

        $response = array();

        $select = "*";
                  
        $from = "VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS";

        $where = [
                    "VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID_INSTANCIA" => $INSTANCIA, 
                    "VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ARCHIVADO" => 0
                ];
        $where["ORDER"] = ["VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO" => "DESC"];

        $results = $database->select($from,$select,$where);
        $total = $database->count($from, $select,$where);

        $response["response"] = "ok";
        $response["data"] = $results;
        $response["total"] = $total;

        print_r(json_encode($response));

    }, $entidad."get_movimientos_all");
    
   
    // ================ GET ALL movimientos filtrado =================
    $router->map('GET', "$entidad/all_movimiento/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $resultado_data = null;

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$resultado_data)
        {
            $busqueda = $_REQUEST["busqueda"];
            $tipo_movimiento = $_REQUEST["tipo_movimiento"];
            $fecha_inicial = $_REQUEST["fecha_inicial"];
            $fecha_final = $_REQUEST["fecha_final"];
            $pagina = $_REQUEST["pagina"];
            $registros_pagina = $_REQUEST["registros_pagina"];

            $where_count = [
                "VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID_INSTANCIA" => $INSTANCIA,
                "VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ARCHIVADO" => 0
            ];

            if ($busqueda != 'null' && $busqueda != ''){
                $where_count["OR"] = [
                    "NOMBRE_PRODUCTO[~]" => $busqueda,
                    "RESUMEN[~]" => $busqueda
                ];
            }

            if($tipo_movimiento != 'null' && $tipo_movimiento != ''){
                $where_count["VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.TIPO_MOVIMIENTO"] = $tipo_movimiento;
            }

            if($fecha_inicial != 'null' && $fecha_inicial != ''){
                $where_count["VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO[>=]"] = $fecha_inicial." 00:00:00";
            }

            if($fecha_final != 'null' && $fecha_final != ''){
                $where_count["VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO[<=]"] = $fecha_final." 23:59:59";
            }

            $total_registros = $database->count("VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS", $where_count);

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BD-000001 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $where_data = $where_count;
            $where_data["ORDER"] = ["VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO" => "DESC"];
            //si no hay pagina o registros_pagina, se obtiene solo el total de registros
            if ($pagina != 'null' && $registros_pagina != '') 
            {
                $where_data["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
                $lista_inventario = $database->select("VI_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS", "*", $where_data);

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BD-000002 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }

            $resultado_data = [
                "NUM_INVENTARIO" => $total_registros,
                "data" => $lista_inventario
            ];

            return true;
        }, true);
        
        if(!$mensaje_error)
        {
            $response = [
                "response" => "success",
                "title" => "¡Consulta exitosa!",
                "message" => "Se obtuvieron los movimientos correctamente",
                "data" => $resultado_data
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
                        "RUTA_SERVICIO" => "GET::/private/kubotix/inventario/all_movimiento/",
                        "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
                    "title" => "No se pudo completar la consulta",
                    "message" => "No se pudo obtener los movimientos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo completar la consulta",
                    "message" => "No se pudo obtener los movimientos. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
        
    }, $entidad."_get_movimiento_all");
        
    // ================ GET ALL EVIDENCIA MOVIMIENTO BITÁCORA ================= 

        $router->map( 'GET', "$entidad/bitacora/evidencias_movimiento/", function(){
            global $database, $INSTANCIA;

            $response = array();

            $select = "*";

            $from = "TBL_KUBOTIX_INVENTARIO_BITACORA_EVIDENCIA";

            $where = [
                        "TBL_KUBOTIX_INVENTARIO_BITACORA_EVIDENCIA.ID_INSTANCIA" => $INSTANCIA, 
                        "TBL_KUBOTIX_INVENTARIO_BITACORA_EVIDENCIA.ARCHIVADO" => 0,
                        "TBL_KUBOTIX_INVENTARIO_BITACORA_EVIDENCIA.ID_MOVIMIENTO" => $_REQUEST["id_movimiento"],
                    ];
            $where["ORDER"] = ["TBL_KUBOTIX_INVENTARIO_BITACORA_EVIDENCIA.IDENTIFICADOR" => "ASC"];

            $results = $database->select($from, $select, $where);
            $total = $database->count($from, $select ,$where);

            $response["response"] = "success";
            $response["data"] = $results;
            $response["total"] = $total;

            print_r(json_encode($response));

        }, $entidad."get_all_evidencias");
    
    // ================= GET ALL tipo movimiento =================== 
        $router->map('GET', "$entidad/all_tipo_movimientos/", function(){
            global $database, $INSTANCIA ;

            //seleciona unicamente los valores que no se repitan
            $select = ["TIPO_MOVIMIENTO" => Medoo\Medoo::raw(" DISTINCT (TIPO_MOVIMIENTO)")];
            // seleciona unicamente los valores que no esten archivados y que pertenezcan a la instancia
            // y que sean distintos de null
            $where = [
                "TIPO_MOVIMIENTO[!]" => null,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ];

            $data = $database->select("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS", $select, $where);

            $error_info = $database->error(); 
            if($error_info[2]){

                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }
            if(!$codigo_error){

                $response["response"] = "success";
                $response["data"] = $data;
            
            }

            else{
                $response["response"] = "error";
                $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
            }

            print_r(json_encode($response));
        }, $entidad. "_get_tipo_movimientos");

    // ================ GET ALL CLIENTES ================= 

        $router->map( 'GET', "$entidad/all_clientes/", function(){
            global $database, $INSTANCIA;

            $response = array();

            $select = "*";

            $from = "TBL_KUBOTIX_COMERCIAL_CLIENTES";

            $where = [
                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA" => $INSTANCIA, 
                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO" => 0
                    ];
            $where["ORDER"] = ["TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE" => "ASC"];

            $results = $database->select($from, $select, $where);
            $total = $database->count($from, $select ,$where);

            $response["response"] = "success";
            $response["data"] = $results;
            $response["total"] = $total;

            print_r(json_encode($response));

        }, $entidad."get_clientes_all");

    // ================ GET UMBRAL MAXIMO POR STOCK =================
    $router->map('GET', "$entidad/productos/stock_max/", function() {
        global $database, $INSTANCIA;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $results = [];
        $total = 0;

        $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$results, &$total) {
            $pagina = isset($_REQUEST['pagina']) ? intval($_REQUEST['pagina']) : 1;
            $registros_pagina = isset($_REQUEST['registros_pagina']) ? intval($_REQUEST['registros_pagina']) : 25;
            $offset = ($pagina - 1) * $registros_pagina;

            $where =
            [
                "AND" => 
                [
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MAX[!]" => 0,
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS[>=]" => Medoo\Medoo::raw("TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MAX")
                ],
                "LIMIT" => [$offset, $registros_pagina],
                "ORDER" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO" => "ASC"]
            ];

            $results = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                    [
                                        "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_PRODUCTO"],
                                        "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"]
                                    ], 
                                    [
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(producto_id)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(producto_nombre)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN(almacen_id)",
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(nombre_almacen)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS(existencias_actuales)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MAX(umbral_stock_max)"
                                    ], $where);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = 'BDS-000010';
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $total = $database->count("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                    [
                                        "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_PRODUCTO"]
                                    ], 
                                    [
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID"
                                    ], $where);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = 'BDS-000011';
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        }, true);

        if ($respuesta) {
            $response = 
            [
                "response" => "success",
                "title" => "Consulta exitosa",
                "message" => "Datos de stock máximo obtenidos correctamente",
                "data" => $results,
                "total" => $total,
                "pagina" => isset($_REQUEST['pagina']) ? intval($_REQUEST['pagina']) : 1,
                "registros_pagina" => isset($_REQUEST['registros_pagina']) ? intval($_REQUEST['registros_pagina']) : 25
            ];
        } else {
            $respuesta_log_errores = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/productos/stock_max/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php"
                                ]);
                $error_info = $database->error();
                return !$error_info[2];
            }, true);

            if ($respuesta_log_errores) {
                $response = 
                [
                    "response" => "error",
                    "title" => "Error en la consulta",
                    "message" => "Ocurrió un error al obtener el stock máximo: <br> CODIGO: <b>$codigo_error</b> <br> Mensaje: <b>$mensaje_error</b>"
                ];
            } else {
                $response = 
                [
                    "response" => "error",
                    "title" => "Error en la consulta",
                    "message" => "Ocurrió un error al obtener el stock máximo: <br> CODIGO: <b>$codigo_error</b> <br> Mensaje: <b>$mensaje_error</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_productos_stock_max");

     // ================ GET UMBRAL POR STOCK =================

    $router->map('GET', "$entidad/productos/stock_alerta/", function() {
        global $database, $INSTANCIA;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $results = [];
        $total = 0;


        $pagina = isset($_REQUEST['pagina']) ? intval($_REQUEST['pagina']) : 1;
        $registros_pagina = isset($_REQUEST['registros_pagina']) ? intval($_REQUEST['registros_pagina']) : 25;
        $offset = ($pagina - 1) * $registros_pagina;

        $respuesta = $database->action(function($database) use ($INSTANCIA, $offset, $registros_pagina, &$codigo_error, &$mensaje_error, &$tipo_error, &$results, &$total) {
            $results = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                        [
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_PRODUCTO"],
                                            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"]
                                        ], 
                                        [
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(producto_id)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(producto_nombre)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN(almacen_id)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(nombre_almacen)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS(existencias_actuales)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MIN(umbral_stock_min)"
                                        ], 
                                        [
                                            "AND" => [
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MIN[!]" => 0,
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS[<=]" => Medoo\Medoo::raw("TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MIN")
                                            ],
                                            "LIMIT" => [$offset, $registros_pagina],
                                            "ORDER" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO" => "ASC"]
                                        ]
                                    );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = 'BDS-000010';
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $total = $database->count("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                    [
                                        "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_PRODUCTO"]
                                    ], [
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID"
                                    ], [
                                        "AND" => [
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS[<=]" => Medoo\Medoo::raw("TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MIN")
                                        ]
                                    ]
                                );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = 'BDS-000011';
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        }, true);


        if ($respuesta) {
            $response = 
            [
                "response" => "success",
                "title" => "Consulta exitosass",
                "message" => "Datos de stock de alerta obtenidos correctamente",
                "data" => $results,
                "total" => $total,
                "pagina" => $pagina,
                "registros_pagina" => $registros_pagina
            ];
        } else {
            $respuesta_log_errores = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/productos/stock_alerta/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php"
                                ]
                            );
                $error_info = $database->error();
                return !$error_info[2];
            }, true);

            if ($respuesta_log_errores) {
                $response = 
                [
                    "response" => "error",
                    "title" => "Error en la consulta",
                    "message" => "Ocurrió un error al consultar el stock de alerta: <br> CODIGO: <b>$codigo_error</b> <br> Mensaje: <b>$mensaje_error</b>"
                ];
            } else {
                $response = 
                [
                    "response" => "error",
                    "title" => "Error en la consulta",
                    "message" => "Ocurrió un error al consultar el stock de alerta: <br> CODIGO: <b>$codigo_error</b> <br> Mensaje: <b>$mensaje_error</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_productos_stock_alerta");
    
    // ================ CORREO ALERTA_STOCK ======================
    $router->map('POST', "$entidad/enviar_correo_stock_alerta/", function() {
        global $database, $mailjet, $mailjet_resources;
    
        // Obtener productos en stock de alerta
        $data = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", [
            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "ID_PRODUCTO"],
            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"]
        ], [
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(producto_id)",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(producto_nombre)",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN(almacen_id)",
            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(nombre_almacen)",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS(existencias_actuales)",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MIN(umbral_stock_min)"
        ], [
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => 78,
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS[<=]" => Medoo\Medoo::raw("TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MIN")
        ]);
    
        if (empty($data)) {
            echo json_encode(["response" => "success", "message" => "No hay productos en alerta."]);
            return;
        }
    
        $total_productos = count($data);
        $adjuntar_excel = ($total_productos > 20);
        $datos_correo = $adjuntar_excel ? array_slice($data, 0, 20) : $data;
    
        // Construir tabla HTML
        $fecha_actual = date("d/m/Y");
        $tableRows = "";
        foreach ($datos_correo as $producto) {
            $tableRows .= "<tr>
                <td>{$producto['producto_nombre']}</td>
                <td>{$producto['nombre_almacen']}</td>
                <td>{$producto['existencias_actuales']}</td>
                <td>{$producto['umbral_stock_min']}</td>
            </tr>";
        }
    
        $mensaje_adicional = $adjuntar_excel 
            ? "<p style='text-align: center; font-weight: bold; color: #d9534f;'>Se muestran solo 20 de $total_productos productos. Se adjunta Excel con la información completa.</p>" 
            : "";
    
        $htmlContent = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background-color: #f8f8f8;'>
                <h2 style='color: #d9534f; text-align: center;'>🚨 Alerta de Stock Crítico – {$fecha_actual}</h2>
                <p style='text-align: center;'>Estos productos están por debajo del umbral de stock. Se recomienda revisar y reponer existencias.</p>
                
                $mensaje_adicional
                
                <table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>
                    <thead>
                        <tr style='background-color: #d9534f; color: white;'>
                            <th style='padding: 8px; border: 1px solid #ddd;'>Producto</th>
                            <th style='padding: 8px; border: 1px solid #ddd;'>Almacén</th>
                            <th style='padding: 8px; border: 1px solid #ddd;'>Existencias</th>
                            <th style='padding: 8px; border: 1px solid #ddd;'>Umbral</th>
                        </tr>
                    </thead>
                    <tbody>
                        $tableRows
                    </tbody>
                </table>
    
                <p style='text-align: center; font-size: 12px; color: #666;'>Para más detalles, accede a tu panel de administración.</p>
    
                <div style='text-align: center; margin-top: 15px;'>
                    <a href='https://tusistema.com/panel' style='background-color: #d9534f; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px; font-weight: bold;'>Ir al panel</a>
                </div>
            </div>
        ";
    
        // Preparar adjunto CSV si es necesario
        $attachment = null;
        if ($adjuntar_excel) {
            $csv_content = "Producto,Almacén,Existencias,Umbral\n";
            foreach ($data as $producto) {
                $nombre_producto = str_replace('"', '""', $producto['producto_nombre']);
                $nombre_almacen = str_replace('"', '""', $producto['nombre_almacen']);
                $csv_content .= "\"$nombre_producto\",\"$nombre_almacen\",{$producto['existencias_actuales']},{$producto['umbral_stock_min']}\n";
            }
            
            $temp_file = tempnam(sys_get_temp_dir(), 'stock_');
            file_put_contents($temp_file, $csv_content);
            
            $attachment = [
                'ContentType' => 'text/csv',
                'Filename' => "alerta_stock_" . date("Ymd_His") . ".csv",
                'Base64Content' => base64_encode(file_get_contents($temp_file))
            ];
            
            unlink($temp_file);
        }
    
        // Configurar y enviar correo
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreply@clevertechnology.com.mx',
                        'Name' => 'Sistema de Inventario'
                    ],
                    'To' => [
                        [
                            'Email' => "ramiro30565@gmail.com",
                            'Name' => "Prueba"
                        ]
                    ],
                    'Subject' => "⚠️ Alerta de Stock Bajo - {$fecha_actual}",
                    'HTMLPart' => $htmlContent
                ]
            ]
        ];
        
        if ($attachment) {
            $body['Messages'][0]['Attachments'] = [$attachment];
        }
    
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        $mail_response = $email_result->getData();
    
        $response = $email_result->success()
            ? [
                "response" => "success",
                "message" => "Correo enviado correctamente.",
                "total_productos" => $total_productos,
                "excel_adjunto" => $adjuntar_excel,
                "mailjet" => $mail_response
            ]
            : [
                "response" => "error",
                "message" => "Error al enviar el correo.",
                "mailjet" => $mail_response
            ];
    
        print_r(json_encode($response));
    }, $entidad . "_enviar_correo_stock_alerta");

    // ================ CORREO ALERTA_STOCK_ALTA ======================
    $router->map('POST', "$entidad/enviar_correo_stock_alto/", function() {
        global $database, $mailjet, $mailjet_resources;
    
        // Consulta para obtener productos con stock alto
        $data = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", [
            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "ID_PRODUCTO"],
            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"]
        ], [
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(producto_id)",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(producto_nombre)",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN(almacen_id)",
            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(nombre_almacen)",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS(existencias_actuales)",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MAX(umbral_stock_max)"
        ], [

            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => 78,
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MAX[!]" => 0,
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS[>=]" => Medoo\Medoo::raw("TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MAX - 2")
        ]);
    
        if (empty($data)) {
            echo json_encode(["response" => "success", "message" => "No hay productos con existencias altas."]);
            return;
        }
    
        $total_productos = count($data);
        $adjuntar_excel = ($total_productos > 20);
        $datos_correo = $adjuntar_excel ? array_slice($data, 0, 20) : $data;
    
        // Construir contenido HTML del correo
        $fecha_actual = date("d/m/Y");
        $tableRows = "";
        foreach ($datos_correo as $producto) {
            $tableRows .= "<tr>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$producto['producto_nombre']}</td>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$producto['nombre_almacen']}</td>
                <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$producto['existencias_actuales']}</td>
                <td style='padding: 8px; border: 1px solid #ddd; text-align: center;'>{$producto['umbral_stock_max']}</td>
            </tr>";
        }
    
        $mensaje_adicional = $adjuntar_excel 
            ? "<p style='text-align: center; font-weight: bold; color: #d9534f;'>Se muestran solo 20 de $total_productos productos. Se adjunta Excel con la información completa.</p>" 
            : "";
    
        $htmlContent = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background-color: #f8f8f8;'>
                <h2 style='color: #d9534f; text-align: center;'>📦 Alerta de Existencias Altas – {$fecha_actual}</h2>
                <p style='text-align: center;'>Los siguientes productos han superado el umbral máximo de stock establecido:</p>
                
                $mensaje_adicional
                
                <table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>
                    <thead>
                        <tr style='background-color: #d9534f; color: white;'>
                            <th style='padding: 8px; border: 1px solid #ddd;'>Producto</th>
                            <th style='padding: 8px; border: 1px solid #ddd;'>Almacén</th>
                            <th style='padding: 8px; border: 1px solid #ddd;'>Existencias</th>
                            <th style='padding: 8px; border: 1px solid #ddd;'>Umbral Máx.</th>
                        </tr>
                    </thead>
                    <tbody>
                        $tableRows
                    </tbody>
                </table>
    
                <p style='text-align: center; margin-top: 20px; font-style: italic;'>Por favor, revisa estos productos para evitar sobrestock.</p>
    
                <p style='text-align: center; font-size: 12px; color: #666; margin-top: 20px;'>Para más detalles, accede a tu panel de administración.</p>
    
                <div style='text-align: center; margin-top: 15px;'>
                    <a href='https://tusistema.com/panel' style='background-color: #d9534f; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px; font-weight: bold; display: inline-block;'>Ir al panel de inventario</a>
                </div>
            </div>
        ";
    
        // Preparar adjunto CSV si es necesario
        $attachment = null;
        if ($adjuntar_excel) {
            $csv_content = "Producto,Almacén,Existencias,Umbral Máximo\n";
            foreach ($data as $producto) {
                $nombre_producto = str_replace('"', '""', $producto['producto_nombre']);
                $nombre_almacen = str_replace('"', '""', $producto['nombre_almacen']);
                $csv_content .= "\"$nombre_producto\",\"$nombre_almacen\",{$producto['existencias_actuales']},{$producto['umbral_stock_max']}\n";
            }
            
            $temp_file = tempnam(sys_get_temp_dir(), 'stock_alto_');
            file_put_contents($temp_file, $csv_content);
            
            $attachment = [
                'ContentType' => 'text/csv',
                'Filename' => "alerta_stock_alto_" . date("Ymd_His") . ".csv",
                'Base64Content' => base64_encode(file_get_contents($temp_file))
            ];
            
            unlink($temp_file);
        }
    
        // Configurar y enviar correo
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreply@clevertechnology.com.mx',
                        'Name' => 'Sistema de Inventario'
                    ],
                    'To' => [
                        [
                            'Email' => "jonathanisrrael3609@gmail.com",
                            'Name' => "Prueba"
                        ]
                    ],
                    'Subject' => "⚠️ Alerta: Existencias por encima del umbral - {$fecha_actual}",
                    'HTMLPart' => $htmlContent
                ]
            ]
        ];
        
        if ($attachment) {
            $body['Messages'][0]['Attachments'] = [$attachment];
        }
    
        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        $mail_response = $email_result->getData();
    
        $response = $email_result->success()
            ? [
                "response" => "success",
                "message" => "Correo de alerta por existencias altas enviado correctamente.",
                "total_productos" => $total_productos,
                "excel_adjunto" => $adjuntar_excel,
                "mailjet" => $mail_response
            ]
            : [
                "response" => "error",
                "message" => "Error al enviar el correo de alerta por existencias altas.",
                "mailjet" => $mail_response
            ];
    
        print_r(json_encode($response));
    }, $entidad . "_enviar_correo_stock_alto");
    
// **********************************************************************************
// ************************************ ALMACENES **********************************
// **********************************************************************************

    // ================ GET ALL ALMACENES ================= 

        $router->map( 'GET', "$entidad/all_almacenes/", function(){
            global $database, $INSTANCIA;

            $response = array();

            $select = "*";

            $from = "TBL_KUBOTIX_INVENTARIO_ALMACENES";

            $where = [
                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA, 
                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO" => 0
                    ];
            $where["ORDER"] = ["TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN" => "ASC"];

            $results = $database->select($from, $select, $where);
            $total = $database->count($from, $select ,$where);

            $response["response"] = "ok";
            $response["data"] = $results;
            $response["total"] = $total;

            print_r(json_encode($response));

        }, $entidad."get_almacenes_all");
        

    // ================ INSERT ALMACEN ==================
        
        $insert_almacen = new InsertDBOperation("TBL_KUBOTIX_INVENTARIO_ALMACENES",[]);
        $insert_almacen->add_external_value("USUARIO_CREACION", $USUARIO);
        $insert_almacen->add_external_value("ID_INSTANCIA", $INSTANCIA);
        $router->map("POST","$entidad/almacen/",function() { 
            global $insert_almacen, $database;
            $response = $insert_almacen->execute();
            print_r(json_encode($response));
        }, $entidad."_insert_almacen");

    // ================ UPDATE ALMACEN ================= 

        $update_almacen = new UpdateDBOperation("TBL_KUBOTIX_INVENTARIO_ALMACENES", [], "ID");
        $update_almacen->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
        $router->map( 'PUT', "$entidad/almacen/", function(){
            global $update_almacen, $database;
            $response = $update_almacen->execute();
            print_r(json_encode($response));
        }, $entidad."_update_almacen");

    // ================ GET SINGLE ALMACEN ================= 

        $get_single_almacen = new GetByDBOperation("TBL_KUBOTIX_INVENTARIO_ALMACENES");
        $get_single_almacen->columns ="*";
        $get_single_almacen->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
        $router->map( 'GET', "$entidad/almacen_by_id/", function(){
            global $get_single_almacen;
            $response = $get_single_almacen->execute();
            print_r(json_encode($response));
        }, $entidad."_get_single_almacen");


    // ================ DELETE ALMACEN ==================
        
        $eliminar_almacen = new UpdateDBOperation("TBL_KUBOTIX_INVENTARIO_ALMACENES", [], "ID");
        $eliminar_almacen->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
        $eliminar_almacen->add_external_value("ARCHIVADO", 1);
        $router->map("PUT","$entidad/eliminar/almacen/",function() { 
            global $eliminar_almacen, $database;
            $response = $eliminar_almacen->execute();
            print_r(json_encode($response));
        }, $entidad."eliminar_almacen");


    // ================ GET ALMACENES X USUARIO ==================
        $router->map( 'GET', "$entidad/almacenes_x_usuario/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $mensaje_error = "";
            $codigo_error = "";


            $data = $database->select( "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO",
                                        [
                                            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                        ],
                                        [
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.CLAVE",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.TIPO_ALMACEN",
                                        ],
                                        [
                                            "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.ID_EMPLEADO" => $USUARIO,
                                            "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.ARCHIVADO" => 0,
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA
                                        ]

            );

            if(! (count($data) > 0) )
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No se encontró ningún almacén disponible";
            }

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            

            if($mensaje_error == "")
            {
                $response = [   "response"=>"success",
                                "data" => $data
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡No has sido asignado a ningún almacén!", 
                                "message"=>"Hubo un error al intentar obtener los datos porque no tienes el permiso de realizar alguna acción sin estar asignado a un almacén.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>",
                                "data" =>  []
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."get_all_almacenes_x_usuario");

    // ==================== GET  ALMACENES QUE CONTIENE UN PRODUCTO BY ID =====================

        $router->map('GET', "$entidad/producto/almacen/", function () {
            global $database, $INSTANCIA;
        
            //Lectura de parámetros de filtrado
            $id_producto = $_REQUEST["id_producto"];
            $id_almacen = $_REQUEST["id_almacen"];
            $registros_pagina = $_REQUEST["registros_pagina"];
            $pagina = $_REQUEST["pagina"];
            $where = "";
            if($id_almacen && $id_almacen != 'null' && $id_almacen != 'null' ) {
                $where .= " AND TBL_KUBOTIX_INVENTARIO_ALMACENES.ID = " . $database->quote($id_almacen);
            }
            
            $limit = "";
            if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
                $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
            }
            $almacenes_producto = $database -> query("SELECT 
                                                    TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN,
                                                    EXISTENCIAS,
                                                    PRECIO_VENTA,
                                                    COSTO_COMPRA
                                                    FROM TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN
                                                    INNER JOIN TBL_KUBOTIX_INVENTARIO_ALMACENES ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = TBL_KUBOTIX_INVENTARIO_ALMACENES.ID
                                                    AND TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO = 0
                                                    AND TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA
                                                    WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = " . $id_producto . " 
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    " . $where . "
                                                    " . $limit . "
            ")->fetchAll();
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }
            if (!$mensaje_error) 
            {
                $response["response"] = ["success"];
                $response["data"] = $almacenes_producto;
                $response["num_registros"] = count($almacenes_producto);
            }
            else {
                $response["response"] = "error";
                $response["title"] = "Error al procesar la estadística";
                $response["message"] = ["No se pudieron encontrar los almacenes que contienen este producto: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
            }
            print_r(json_encode($response));
            
        }, $entidad . "get_prodcuto_almacen");

    // ==================== GET INFORMACIÓN DE PRODUCTO EN BITACORA BY ID =====================

        $router->map('GET', "$entidad/producto/bitacora/", function () {
            global $database, $INSTANCIA;
        
            //Lectura de parámetros de filtrado
            $id_producto = $_REQUEST["id_producto"];            
            $registros_pagina = $_REQUEST["registros_pagina"];
            $pagina = $_REQUEST["pagina"];
            
            $limit = "";
            if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
                $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
            }

            $bitacora_producto = $database -> query("SELECT 
                                                    TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID_PRODUCTO_ALMACEN,
                                                    TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN,
                                                    TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.TIPO_MOVIMIENTO,
                                                    TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.EXISTENCIA_ANTERIOR,                                                    
                                                    TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.EXISTENCIA_NUEVA,
                                                    TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.CANTIDAD,
                                                    TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO,
                                                    COALESCE(TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.COMENTARIOS, '--') AS COMENTARIOS,
                                                    TBL_SUPERADMIN_USUARIOS.NOMBRE AS USUARIO,
                                                    COALESCE(TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.RESUMEN, '--') AS RESUMEN                                                                                                     
                                                    FROM TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS
                                                    INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                                    LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                    LEFT JOIN TBL_KUBOTIX_INVENTARIO_ALMACENES ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = TBL_KUBOTIX_INVENTARIO_ALMACENES.ID
                                                    INNER JOIN TBL_SUPERADMIN_USUARIOS ON TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.USUARIO_MOVIMIENTO = TBL_SUPERADMIN_USUARIOS.ID
                                                    WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = " . $id_producto . "
                                                    AND TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " 
                                                    ORDER BY TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID DESC                                                    
                                                    " . $limit . "
            ")->fetchAll();

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }
            if (!$mensaje_error) 
            {
                $response["response"] = ["success"];
                $response["data"] = $bitacora_producto;
                $response["num_registros"] = count($bitacora_producto);                
            }
            else {
                $response["response"] = "error";
                $response["title"] = "Error al obtener la información del producto";
                $response["message"] = ["No se pudieron encontrar los movimientos en bitacora este producto: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
            }

            print_r(json_encode($response));
            
        }, $entidad . "get_producto_bitacora");

// **********************************************************************************
// ************************************ CATEGORIAS **********************************
// **********************************************************************************

    // ================ GET ALL CATEGORIAS ================= 

        $router->map( 'GET', "$entidad/all_categorias/", function(){
            global $database, $INSTANCIA;

            $response = array();

            $select = "*";

            $from = "TBL_KUBOTIX_INVENTARIO_CATEGORIAS";

            $where = [
                        "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.ID_INSTANCIA" => $INSTANCIA, 
                        "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.ARCHIVADO" => 0
                    ];
            $where["ORDER"] = ["TBL_KUBOTIX_INVENTARIO_CATEGORIAS.NOMBRE_CORTO_CATEGORIA" => "ASC"];

            $results = $database->select($from, $select, $where);
            $total = $database->count($from, $select ,$where);

            $response["response"] = "ok";
            $response["data"] = $results;
            $response["total"] = $total;

            print_r(json_encode($response));

        }, $entidad."get_categorias_all");

    // =============== INSERT CATEGORIA ==================
        $router->map("POST","$entidad/categoria/",function() { 
            global $database, $INSTANCIA, $USUARIO;

            $codigo_error = null;
            $mensaje_error = null;
            $tipo_error = null;

            $json_categoria = file_get_contents("php://input");
            $insert_categoria = json_decode($json_categoria, true);

            $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_categoria, &$other_returns)
            {
                // Preparar campos a insertar manualmente
                $campos_insertar = [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "USUARIO_CREACION" => $USUARIO
                ];
                
                if(isset($insert_categoria["CLAVE_INTERNA_CATEGORIA"])) {
                    $campos_insertar["CLAVE_INTERNA_CATEGORIA"] = $insert_categoria["CLAVE_INTERNA_CATEGORIA"];
                }
                if(isset($insert_categoria["NOMBRE_CORTO_CATEGORIA"])) {
                    $campos_insertar["NOMBRE_CORTO_CATEGORIA"] = $insert_categoria["NOMBRE_CORTO_CATEGORIA"];
                }
                if(isset($insert_categoria["NOMBRE_LARGO_CATEGORIA"])) {
                    $campos_insertar["NOMBRE_LARGO_CATEGORIA"] = $insert_categoria["NOMBRE_LARGO_CATEGORIA"];
                }
                if(isset($insert_categoria["DESCRIPCION_PRODUCTO_SERVICIO"])) {
                    $campos_insertar["DESCRIPCION_PRODUCTO_SERVICIO"] = $insert_categoria["DESCRIPCION_PRODUCTO_SERVICIO"];
                }
                if(isset($insert_categoria["CLAVE_PRODUCTO_SERVICIO"])) {
                    $campos_insertar["CLAVE_PRODUCTO_SERVICIO"] = $insert_categoria["CLAVE_PRODUCTO_SERVICIO"];
                }
                if(isset($insert_categoria["UNIDAD_MEDIDA"])) {
                    $campos_insertar["UNIDAD_MEDIDA"] = $insert_categoria["UNIDAD_MEDIDA"];
                }
                if(isset($insert_categoria["OBJETO_IMPUESTO"])) {
                    $campos_insertar["OBJETO_IMPUESTO"] = $insert_categoria["OBJETO_IMPUESTO"];
                }
                
                // Siempre incluir campos de impuestos (pueden ser null)
                if(array_key_exists("CLAVE_IMPUESTO", $insert_categoria)) {
                    $campos_insertar["CLAVE_IMPUESTO"] = $insert_categoria["CLAVE_IMPUESTO"];
                }
                if(array_key_exists("CLAVE_TASA_CUOTA", $insert_categoria)) {
                    $campos_insertar["CLAVE_TASA_CUOTA"] = $insert_categoria["CLAVE_TASA_CUOTA"];
                }
                if(array_key_exists("TIPO_FACTOR_IMPUESTO", $insert_categoria)) {
                    $campos_insertar["TIPO_FACTOR_IMPUESTO"] = $insert_categoria["TIPO_FACTOR_IMPUESTO"];
                }
                if(array_key_exists("VALOR_ASIGNADO_IMPUESTO", $insert_categoria)) {
                    $campos_insertar["VALOR_ASIGNADO_IMPUESTO"] = $insert_categoria["VALOR_ASIGNADO_IMPUESTO"];
                }

                $data_insert = $database->insert("TBL_KUBOTIX_INVENTARIO_CATEGORIAS", $campos_insertar);

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }

                $other_returns["count"] = $data_insert->rowCount();
                $other_returns["inserted"] = $campos_insertar;

                return true;
            }, true);

            if(!$mensaje_error)
            {
                $response = [
                                "response" => "success",
                                "title" => "¡Datos guardados correctamente!",
                                "message" => "Se ha(n) insertado ".$other_returns["count"]." registro(s)",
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
                                            "RUTA_SERVICIO" => "POST::/categoria/",
                                            "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
                                    "title" =>  "No se pudo guardar la información",
                                    "message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                                ];
                }
                else
                {
                    $response = [
                                    "response" => "error",
                                    "title" => "No se pudo guardar la información",
                                    "message" => "No se pudo guardar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                                ];
                }
            }

            print_r(json_encode($response));
        }, $entidad."_insert_categoria");

    // ================ UPDATE CATEGORIA ================= 
        $router->map("PUT","$entidad/categoria/",function() { 
            global $database, $INSTANCIA, $USUARIO;

            $codigo_error = null;
            $mensaje_error = null;
            $tipo_error = null;

            $json_categoria = file_get_contents("php://input");
            $update_categoria = json_decode($json_categoria, true);

            $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_categoria, &$other_returns)
            {
                if(!isset($update_categoria["ID"]))
                {
                    $codigo_error = "ERR-000000000 | Falta campo ID";
                    $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }

                // Preparar campos a actualizar manualmente
                $campos_actualizar = [];
                
                if(isset($update_categoria["CLAVE_INTERNA_CATEGORIA"])) {
                    $campos_actualizar["CLAVE_INTERNA_CATEGORIA"] = $update_categoria["CLAVE_INTERNA_CATEGORIA"];
                }
                if(isset($update_categoria["NOMBRE_CORTO_CATEGORIA"])) {
                    $campos_actualizar["NOMBRE_CORTO_CATEGORIA"] = $update_categoria["NOMBRE_CORTO_CATEGORIA"];
                }
                if(isset($update_categoria["NOMBRE_LARGO_CATEGORIA"])) {
                    $campos_actualizar["NOMBRE_LARGO_CATEGORIA"] = $update_categoria["NOMBRE_LARGO_CATEGORIA"];
                }
                if(isset($update_categoria["DESCRIPCION_PRODUCTO_SERVICIO"])) {
                    $campos_actualizar["DESCRIPCION_PRODUCTO_SERVICIO"] = $update_categoria["DESCRIPCION_PRODUCTO_SERVICIO"];
                }
                if(isset($update_categoria["CLAVE_PRODUCTO_SERVICIO"])) {
                    $campos_actualizar["CLAVE_PRODUCTO_SERVICIO"] = $update_categoria["CLAVE_PRODUCTO_SERVICIO"];
                }
                if(isset($update_categoria["UNIDAD_MEDIDA"])) {
                    $campos_actualizar["UNIDAD_MEDIDA"] = $update_categoria["UNIDAD_MEDIDA"];
                }
                if(isset($update_categoria["OBJETO_IMPUESTO"])) {
                    $campos_actualizar["OBJETO_IMPUESTO"] = $update_categoria["OBJETO_IMPUESTO"];
                }
                
                // Siempre incluir campos de impuestos (pueden ser null)
                if(array_key_exists("CLAVE_IMPUESTO", $update_categoria)) {
                    $campos_actualizar["CLAVE_IMPUESTO"] = $update_categoria["CLAVE_IMPUESTO"];
                }
                if(array_key_exists("CLAVE_TASA_CUOTA", $update_categoria)) {
                    $campos_actualizar["CLAVE_TASA_CUOTA"] = $update_categoria["CLAVE_TASA_CUOTA"];
                }
                if(array_key_exists("TIPO_FACTOR_IMPUESTO", $update_categoria)) {
                    $campos_actualizar["TIPO_FACTOR_IMPUESTO"] = $update_categoria["TIPO_FACTOR_IMPUESTO"];
                }
                if(array_key_exists("VALOR_ASIGNADO_IMPUESTO", $update_categoria)) {
                    $campos_actualizar["VALOR_ASIGNADO_IMPUESTO"] = $update_categoria["VALOR_ASIGNADO_IMPUESTO"];
                }
                
                $campos_actualizar["USUARIO_ACTUALIZACION"] = $USUARIO;

                $existe = $database->has("TBL_KUBOTIX_INVENTARIO_CATEGORIAS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_categoria["ID"]
                                    ]
                );

                if(!$existe)
                {
                    $codigo_error = "ERR-000000000 | Registro no encontrado";
                    $mensaje_error = "No existe una categoría con este ID o no está vinculada con la instancia";
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }

                $data_update = $database->update("TBL_KUBOTIX_INVENTARIO_CATEGORIAS",
                                                    $campos_actualizar,
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0,
                                                        "ID" => $update_categoria["ID"]
                                                    ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | ". $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    $other_returns["query"] = $database->last();
                    return false;
                }

                $other_returns["count"] = $data_update->rowCount();
                $other_returns["updated"] = $campos_actualizar;

                return true;
            }, true);

            if(!$mensaje_error)
            {
                $response = [
                                "response" => "success",
                                "title" => "¡Datos actualizados correctamente!",
                                "message" => "Se ha(n) actualizado ".$other_returns["count"]." registro(s)",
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
                                            "RUTA_SERVICIO" => "PUT::/categoria/",
                                            "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
                                    "title" =>  "No se pudo actualizar la información",
                                    "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                                ];
                }
                else
                {
                    $response = [
                                    "response" => "error",
                                    "title" => "No se pudo actualizar la información",
                                    "message" => "No se pudo actualizar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                                ];
                }
            }

            print_r(json_encode($response));
        }, $entidad."_update_categoria");

    // ================ GET SINGLE CATEGORIA ================= 

        $get_single_categoria = new GetByDBOperation("TBL_KUBOTIX_INVENTARIO_CATEGORIAS");
        $get_single_categoria->columns ="*";
        $get_single_categoria->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
        $router->map( 'GET', "$entidad/categoria_by_id/", function(){
            global $get_single_categoria;
            $response = $get_single_categoria->execute();
            print_r(json_encode($response));
        }, $entidad."_get_single_categoria");

        // ================ GET SINGLE CATEGORIA ================= 

        $get_single_categoria_cve = new GetByDBOperation("TBL_KUBOTIX_INVENTARIO_CATEGORIAS");
        $get_single_categoria_cve->columns ="*";
        $get_single_categoria_cve->where = ["CLAVE_INTERNA_CATEGORIA" => $_REQUEST["cve"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
        $router->map( 'GET', "$entidad/categoria_by_cve/", function(){
            global $get_single_categoria_cve;
            $response = $get_single_categoria_cve->execute();
            print_r(json_encode($response));
        }, $entidad."_get_single_categoria_by_cve");


    // =============== DELETE CATEGORIA ==================
        
        $eliminar_categoria = new UpdateDBOperation("TBL_KUBOTIX_INVENTARIO_CATEGORIAS", [], "ID");
        $eliminar_categoria->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
        $eliminar_categoria->add_external_value("ARCHIVADO", 1);
        $router->map("PUT","$entidad/eliminar/categoria/",function() { 
            global $eliminar_categoria, $database;
            $response = $eliminar_categoria->execute();
            print_r(json_encode($response));
        }, $entidad."_eliminar_categoria");



// **********************************************************************************
// ************************************ PRODUCTOS **********************************
// **********************************************************************************

    // ================ GET EXISTENCIAS ================= 

        $router->map( 'GET', "$entidad/existencias/", function(){
            global $database, $INSTANCIA;

            $response = array();

            $id_producto = $_REQUEST['id_producto'];
            $id_almacen = $_REQUEST['id_almacen'];


            $select = ["EXISTENCIAS", "PRECIO_VENTA", "COSTO_COMPRA"];

            $from = "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN";
            
            $where = [
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, 
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0, 
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $id_producto, 
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $id_almacen, 
                    ];
            

            $results = $database->get($from, $select, $where);

            $response["response"] = "ok";
            $response["data"] = $results;


            print_r(json_encode($response));

        }, $entidad."get_exitencias");


    // ================ GET ALL PRODUCTOS ================= 

        $router->map( 'GET', "$entidad/productos/", function(){
            global $database, $INSTANCIA;

            $response = array();

            $categoria = $_REQUEST['c'];
            $almacen = $_REQUEST['a'];
            $proveedor = $_REQUEST['pr'];
            $uso = $_REQUEST['uso'];
            $convertible = $_REQUEST['conv'];
            $sin_limite = $_REQUEST['sl'];

            $pagina_solicitada = intval($_REQUEST['p']);
            $registros_por_pagina = 50;
        
            $limit = [((($pagina_solicitada-1)*$registros_por_pagina)), ($registros_por_pagina)];

            $select = [
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USO",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN", 
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID",
                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_INTERNA_CATEGORIA",
                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.NOMBRE_CORTO_CATEGORIA",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.CONVERTIBLE",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UNIDAD_MEDIDA",
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.AGOTADO"
                ];

            $from = "TBL_KUBOTIX_INVENTARIO_PRODUCTOS";
            
            $join = ["[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => 
                        ["ID" => "ID_PRODUCTO"],
                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => 
                        ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
                    "[>]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => 
                        ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"],
                    "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => 
                        ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"]
                    ];
            $where = [
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, 
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                        "LIMIT" => $limit
                    ];
            $where["ORDER"] = ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "DESC"];

            if ($categoria) {
                $where["ID_CATEGORIA"]=$categoria;
            }

            if ($almacen) {
                $where["ID_ALMACEN"]=$almacen;
            }

            if ($proveedor) {
                $where["ID_PROVEEDOR"]=$proveedor;
            }

            if ($uso && $uso != "" && $uso != "null" && $uso != null)
            {
                $where["USO"]=$uso;
            }

            if ($convertible != "" && $convertible != "null" && $convertible == 0)
            {
                $where["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.CONVERTIBLE"]=0;
            }
            else
            {
                if($convertible != "" && $convertible != "null" && $convertible == 1)
                {
                    $where["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.CONVERTIBLE"]=1;
                }
            }
            if($sin_limite != "" && $sin_limite != "null" && $sin_limite == 1){
                unset($where["LIMIT"]);
            }

            $results = $database->select($from, $join, $select, $where);
            unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados
            $total = $database->count($from, $join, "*" ,$where);

                // Obtener características para cada producto
            foreach ($results as &$producto) {
                $producto["CARACTERISTICAS"] = $database->select(
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS",
                    [
                        "[>]TBL_KUBOTIX_INVENTARIO_CARATERISTICAS" => ["ID_CARACTERISTICA" => "ID"]
                    ],
                    [
                        "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.CARACTERISTICA",
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.DETALLE"
                    ],
                    ["ID_PRODUCTO" => $producto["ID"]]
                );
                if (!$producto["CARACTERISTICAS"]) {
                    $producto["CARACTERISTICAS"] = []; 
                }
            }

            $response["response"] = "ok";
            $response["data"] = $results;
            $response["total"] = $total;


            print_r(json_encode($response));

        }, $entidad."get_productos_all");

    // ================ GET ALL PRODUCTOS INSUMOS =================    
    $router->map('GET', "$entidad/inventario/lista_producto_insumos/", function(){
        global $database, $INSTANCIA, $USUARIO;
    
        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
    
        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insumos_producto)
        {
            $insumos_producto = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                    [
                                                        "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_PRODUCTO"],
                                                        "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
                                                        "[>]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"],
                                                        "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"],
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                        "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID",
                                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                        "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_INTERNA_CATEGORIA",
                                                    ],                        
                                                    [
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USO" => "INSUMO",
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                                                        "ORDER" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "DESC"]
                                                    ]
            );
    
            $error_info = $database->error();
            if ($error_info[2])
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
                            "message" => "Se han obtenido los datos correctamente",
                            "data" => $insumos_producto,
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
                                        "RUTA_SERVICIO" => "GET::/inventario/lista_producto_insumos/",
                                        "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
    }, $entidad."get_inventario_lista_producto_insumos");
    


    // =============== BUSCAR PRODUCTO ==================

    $router->map('GET', "$entidad/buscar/productos/", function () {
        global $database, $TOKEN, $INSTANCIA, $global_repopath;

        $respuesta = $database->action(function($database) use (&$INSTANCIA, &$USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$results, &$total)
        {
            $busqueda = $_REQUEST["b"];
            $categoria = $_REQUEST["c"];
            $almacen = $_REQUEST["a"];
            $proveedor = $_REQUEST["pr"];
            $uso = $_REQUEST["uso"];

            $pagina = $_REQUEST["p"];
            $registros_pagina = $_REQUEST["rp"];

            $where = [
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                "ORDER" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "DESC"],
                "GROUP" => [
                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID",
                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN",
                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU"
                        ]
            ];

            if ($busqueda) 
            {
                $where["OR"] = [
                    "NOMBRE_PRODUCTO[~]" => $busqueda,
                    "DESCRIPCION[~]" => $busqueda,
                    "SKU[~]" => $busqueda
                ];
            }

            if ($categoria) 
            {
                $where["ID_CATEGORIA"] = $categoria;
            }

            if ($almacen) 
            {
                $where["ID_ALMACEN"] = $almacen;
            }

            if ($proveedor) 
            {
                $where["ID_PROVEEDOR"] = $proveedor;
            }
            
            if ($uso && $uso != "" && $uso != "null" && $uso != null) 
            {
                $where["USO"] = $uso;
            }

            if ($pagina && $registros_pagina) 
            {
                $where["LIMIT"] = [($pagina - 1) * $registros_pagina, $registros_pagina];
            }

            $results = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_PRODUCTO"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"],
                                                    "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "ID_PRODUCTO"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID (ID_PRODUCTO_ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USO",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_INTERNA_CATEGORIA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.CONVERTIBLE",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UNIDAD_MEDIDA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.AGOTADO"
                                                ],
                                                $where
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = 'BDS-000010';
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            

            foreach ($results as &$producto) {
                $producto["CARACTERISTICAS"] = $database->select(
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS",
                    [
                        "[>]TBL_KUBOTIX_INVENTARIO_CARATERISTICAS" => ["ID_CARACTERISTICA" => "ID"]
                    ],
                    [
                        "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.CARACTERISTICA",
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.DETALLE"
                    ],
                    ["ID_PRODUCTO" => $producto["ID"]]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = 'BDS-000010';
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                if (!$producto["CARACTERISTICAS"]) {
                    $producto["CARACTERISTICAS"] = []; 
                }
            }

            //contar total de registros

            $total = count($results);
            

            return true;
        }, true);

        if($respuesta)
        {

            $response = [
                            "response" => "success",
                            "title" => "Busqueda de productos",
                            "message" => "Resultado de la busqueda de productos",
                            "data" => $results,
                            "total" => $total
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "/buscar/productos/",
                                        "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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

            if($respuesta_log_errores)
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la busqueda",
                                "message" => "No se pudieron encontrar los productos de la busqueda: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la busqueda",
                                "message" => "No se pudieron encontrar los productos de la busqueda: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        }
    
        print_r(json_encode($response));
    }, $entidad . "_search_productos");
    
    // =============== PRODUCTO INSUMO POR PRODUCTO ==================
    
    $router->map('GET', "$entidad/inventario/producto_insumo/", function(){
        global $database, $INSTANCIA, $USUARIO;
    
        $id_producto = $_GET['id_producto'] ?? null;
        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
    
        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_producto, &$insumos) 
        {
            if(!$id_producto) {
                $codigo_error = "BD-000000001 | Error en la consulta";
                $mensaje_error = "Se requiere el parámetro id_producto";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            // Consulta para obtener los insumos del producto compuesto
            $insumos = $database->select("TBL_KUBOTIX_PRODUCTOS_COMPOSICION",
                                            [
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_INSUMO" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID",
                                                "TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_INSUMO",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                "TBL_KUBOTIX_PRODUCTOS_COMPOSICION.CANTIDAD_NECESARIA",
                                                "TBL_KUBOTIX_PRODUCTOS_COMPOSICION.UNIDAD_MEDIDA",
                                                "TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ARCHIVADO",
                                                "OPERACION" => Medoo\Medoo::raw("''")
                                            ],
                                            [
                                                "TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_COMPUESTO" => $id_producto,
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                                                "TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ARCHIVADO" => 0,
                                                "ORDER" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO" => "ASC"]
                                            ]
            );
    
            $error_info = $database->error();
            if ($error_info[2])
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
                            "message" => "Se han obtenido los datos correctamente",
                            "data" => $insumos,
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
                                        "RUTA_SERVICIO" => "GET::/inventario/producto_insumo/",
                                        "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
    }, $entidad."get_inventario_producto_insumo");
    

    // =============== INSERTAR PRODUCTO ==================

        $router->map( 'POST', "$entidad/producto/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $producto = file_get_contents('php://input');
            $producto = json_decode($producto, true);

            $codigo_error = "";
            $mensaje_error = "";
            $tipo_error = "";

            $respuesta = $database->action(function($database) use (&$INSTANCIA, &$producto, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error , &$id_producto)
            {                
                
                $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CATEGORIA" => $producto["ID_CATEGORIA"],
                                        "ID_PROVEEDOR" => $producto["ID_PROVEEDOR"],
                                        "SKU" => trim($producto["SKU"]),
                                        "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"],
                                        "DESCRIPCION" => $producto["DESCRIPCION"],
                                        "IMAGEN" => $producto["IMAGEN"],
                                        "USO" => $producto["USO"]??Medoo\Medoo::raw("DEFAULT"),
                                        "UMBRAL_STOCK_MIN" => $producto["UMBRAL"] ?? 0,
                                        "UMBRAL_STOCK_MAX" => $producto["UMBRAL_MAX"] ?? 0, 
                                        "UNIDAD_MEDIDA" => $producto["UNIDAD_MEDIDA"],
                                        "CONVERTIBLE" => $producto["CONVERTIBLE"],
                                        "ES_COMPUESTO" => $producto["ES_COMPUESTO"],


                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
                );

                $id_producto = $database->id();

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDI-000001 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            
                if($producto["CONVERTIBLE"])
                {
                    $database->insert("TBL_CONVERSION_UNIDADES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO_PADRE" => $id_producto,
                                        "ID_PRODUCTO_HIJO" => $producto["ID_PRODUCTO_HIJO"],
                                        "FACTOR_CONVERSION" => $producto["FACTOR_CONVERSION"],
                                        "USUARIO_CREACION" => $USUARIO
                                    ]
                    );
                    
                    $error_info = $database->error();
                    if($error_info[2]) 
                    {
                        $codigo_error = "BDI-000002 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }

                $data = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_FABRICACION",
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDI-000301 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if ($data && $data["VALOR"] == "true")
                {
                    if ($producto["ES_COMPUESTO"] && !empty($producto["INSUMOS"])) 
                    {
                        foreach ($producto["INSUMOS"] as $insumo) 
                        {
                            if($insumo["OPERACION"] == "INSERTAR" && $insumo["ARCHIVADO"] == "0")
                            {
                                
                                $database->insert("TBL_KUBOTIX_PRODUCTOS_COMPOSICION", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_PRODUCTO_COMPUESTO" => $id_producto, // Usar el ID recién creado
                                                        "ID_PRODUCTO_INSUMO" => $insumo["ID_PRODUCTO_INSUMO"],
                                                        "CANTIDAD_NECESARIA" => $insumo["CANTIDAD_NECESARIA"],
                                                        "UNIDAD_MEDIDA" => $insumo["UNIDAD_MEDIDA"],
                                                        "USUARIO_CREACION" => $USUARIO
                                                    ]
                                );
        
                                // Verificar si hubo un error al insertar el insumo
                                $error_info = $database->error();
                                if ($error_info[2]) 
                                {
                                    $codigo_error = "BDI-000301 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
    
                            else if($insumo["OPERACION"] == "ELIMINAR" && $insumo["ARCHIVADO"] == "1" && $insumo["ID"] != null)
                            {
                                $database->update("TBL_KUBOTIX_PRODUCTOS_COMPOSICION",
                                                    [
                                                        "ARCHIVADO" => 1,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $insumo["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
                                );
        
                                // Verificar si hubo un error al insertar el insumo
                                $error_info = $database->error();
                                if ($error_info[2]) 
                                {
                                    $codigo_error = "BDI-000301 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                        }
                    }
                }

                return true;
            }, true);
            
            if($respuesta)
            {
                $response["response"] = "success";
                $response["title"] = "Producto creado correctamente";
                $response["message"] = "El producto se ha creado correctamente.";
                $response["id_producto"] = $id_producto;
            }
            else
            {
                $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
                {
                    $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TIPO" => $tipo_error,
                                            "CODIGO" => $codigo_error,
                                            "DESCRIPCION" => $mensaje_error,
                                            "RUTA_SERVICIO" => "POST /producto/",
                                            "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                            "USUARIO_INCIDENCIA" => $USUARIO
                                        ]
                    );

                    if($database->error()[2])
                        return false;

                    $id_error = $database->id();
                    return true;
                }, true);
                if(!$respuesta_log_errores)
                {
                    $response = [
                                    "response" => "error",
                                    "title" => "¡Error al crear el producto!",
                                    "message" => "No se pudo guardar el producto <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                                ];
                }
                else
                {
                    $response = [
                                    "response" => "error",
                                    "title" => "Error en la creación del producto",
                                    "message" => "No se pudo guardar el producto. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                                ];
                }
            }

            print_r(json_encode($response));
        }, $entidad."insert_producto");

        // =============== INSERTAR PRODUCTOS MASIVAMENTE DE UN EXCEL ==================

        $router->map( 'POST', "$entidad/productos/carga_masiva/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $codigo_error = null;
            $mensaje_error = null;
            $tipo_error = null;

            $data = file_get_contents('php://input');
            $data = json_decode($data, true);
            $response = array();

            $productos_registro = $data["PRODUCTOS_REGISTRO"] ?? [];
            $productos_registro_categoria = $data["PRODUCTOS_REGISTRO_CATEGORIA"] ?? [];

            $respuesta = $database->action(function($database) use (&$INSTANCIA, $productos_registro, $productos_registro_categoria, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO)
            {
                if($productos_registro)
                {
                    foreach ($productos_registro as $producto)
                    {
                        if(!isset($producto["SKU"]) || trim($producto["SKU"]) == "")
                        {
                            $codigo_error = "ERR-000000000 | Campo SKU requerido";
                            $mensaje_error = "El campo SKU es obligatorio para todos los productos";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!isset($producto["NOMBRE_PRODUCTO"]) || trim($producto["NOMBRE_PRODUCTO"]) == "")
                        {
                            $codigo_error = "ERR-000000000 | Campo NOMBRE_PRODUCTO requerido";
                            $mensaje_error = "El campo NOMBRE_PRODUCTO es obligatorio para todos los productos";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!isset($producto["ID_CATEGORIA"]) || $producto["ID_CATEGORIA"] == "")
                        {
                            $codigo_error = "ERR-000000000 | Campo ID_CATEGORIA requerido";
                            $mensaje_error = "El campo ID_CATEGORIA es obligatorio para todos los productos";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!isset($producto["ID_PROVEEDOR"]) || $producto["ID_PROVEEDOR"] == "")
                        {
                            $codigo_error = "ERR-000000000 | Campo ID_PROVEEDOR requerido";
                            $mensaje_error = "El campo ID_PROVEEDOR es obligatorio para todos los productos";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!$database->has("TBL_KUBOTIX_COMPRAS_PROVEEDORES", ['ID' => $producto["ID_PROVEEDOR"], 'ID_INSTANCIA' => $INSTANCIA, 'ARCHIVADO' => 0]))
                        {
                            $codigo_error = "ERR-000000000 | Proveedor no encontrado";
                            $mensaje_error = "El proveedor con ID ".$producto["ID_PROVEEDOR"]." no existe o no está disponible";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!$database->has("TBL_KUBOTIX_INVENTARIO_CATEGORIAS", ['ID' => $producto["ID_CATEGORIA"], 'ID_INSTANCIA' => $INSTANCIA, 'ARCHIVADO' => 0]))
                        {
                            $codigo_error = "ERR-000000000 | Categoría no encontrada";
                            $mensaje_error = "La categoría asignada al producto <strong>".$producto["NOMBRE_PRODUCTO"]."</strong> no existe";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }
                        
                        if(!$database->has("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", ['SKU' => trim($producto["SKU"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
                        {
                            $insert_data = [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CATEGORIA" => $producto["ID_CATEGORIA"],
                                "ID_PROVEEDOR" => $producto["ID_PROVEEDOR"],
                                "SKU" => trim($producto["SKU"]),
                                "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"],
                                "USUARIO_CREACION" => $USUARIO,
                            ];

                            if(isset($producto["DESCRIPCION"]) && $producto["DESCRIPCION"] != "")
                            {
                                $insert_data["DESCRIPCION"] = $producto["DESCRIPCION"];
                            }

                            if(isset($producto["PRECIO_REFERENCIA"]) && $producto["PRECIO_REFERENCIA"] != "")
                            {
                                $insert_data["PRECIO_REFERENCIA"] = $producto["PRECIO_REFERENCIA"];
                            }

                            if(isset($producto["COSTO_REFERENCIA"]) && $producto["COSTO_REFERENCIA"] != "")
                            {
                                $insert_data["COSTO_REFERENCIA"] = $producto["COSTO_REFERENCIA"];
                            }

                            $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", $insert_data);

                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = "BD-000000000 | ".$error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            $id_nuevo_producto = $database->id();

                            if(isset($producto["extras"]) && is_array($producto["extras"]) && count($producto["extras"]) > 0)
                            {
                                foreach ($producto["extras"] as $extra)
                                {
                                    if(isset($extra["ID"]) && isset($extra["VALOR"]))
                                    {
                                        $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS",
                                                            [
                                                                "ID_PRODUCTO" => $id_nuevo_producto,
                                                                "ID_CARACTERISTICA" => $extra["ID"],
                                                                "DETALLE" => $extra["VALOR"]
                                                            ]
                                        );
                                        $error_info = $database->error();
                                        if ($error_info[2])
                                        {
                                            $codigo_error = "BD-000000000 | ".$error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                if($productos_registro_categoria)
                {
                    foreach ($productos_registro_categoria as $producto)
                    {
                        if(!isset($producto["SKU"]) || trim($producto["SKU"]) == "")
                        {
                            $codigo_error = "ERR-000000000 | Campo SKU requerido";
                            $mensaje_error = "El campo SKU es obligatorio para todos los productos";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!isset($producto["NOMBRE_PRODUCTO"]) || trim($producto["NOMBRE_PRODUCTO"]) == "")
                        {
                            $codigo_error = "ERR-000000000 | Campo NOMBRE_PRODUCTO requerido";
                            $mensaje_error = "El campo NOMBRE_PRODUCTO es obligatorio para todos los productos";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!isset($producto["ID_PROVEEDOR"]) || $producto["ID_PROVEEDOR"] == "")
                        {
                            $codigo_error = "ERR-000000000 | Campo ID_PROVEEDOR requerido";
                            $mensaje_error = "El campo ID_PROVEEDOR es obligatorio para todos los productos";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!isset($producto["CLAVE_INTERNA_CATEGORIA"]) || trim($producto["CLAVE_INTERNA_CATEGORIA"]) == "")
                        {
                            $codigo_error = "ERR-000000000 | Campo CLAVE_INTERNA_CATEGORIA requerido";
                            $mensaje_error = "El campo CLAVE_INTERNA_CATEGORIA es obligatorio cuando se crea una categoría nueva";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!isset($producto["NOMBRE_CORTO_CATEGORIA"]) || trim($producto["NOMBRE_CORTO_CATEGORIA"]) == "")
                        {
                            $codigo_error = "ERR-000000000 | Campo NOMBRE_CORTO_CATEGORIA requerido";
                            $mensaje_error = "El campo NOMBRE_CORTO_CATEGORIA es obligatorio cuando se crea una categoría nueva";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!$database->has("TBL_KUBOTIX_COMPRAS_PROVEEDORES", ['ID' => $producto["ID_PROVEEDOR"], 'ID_INSTANCIA' => $INSTANCIA, 'ARCHIVADO' => 0]))
                        {
                            $codigo_error = "ERR-000000000 | Proveedor no encontrado";
                            $mensaje_error = "El proveedor con ID ".$producto["ID_PROVEEDOR"]." no existe o no está disponible";
                            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                            return false;
                        }

                        if(!$database->has("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", ['SKU' => trim($producto["SKU"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
                        {
                            $categoria = $database->get("TBL_KUBOTIX_INVENTARIO_CATEGORIAS", 
                                                                [
                                                                    "ID","NOMBRE_CORTO_CATEGORIA"
                                                                ], 
                                                                [
                                                                    "CLAVE_INTERNA_CATEGORIA" => $producto["CLAVE_INTERNA_CATEGORIA"], 
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ARCHIVADO" => "0"
                                                                ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = "BD-000000000 | ".$error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            if($categoria)
                            {
                                if($categoria["NOMBRE_CORTO_CATEGORIA"] != $producto["NOMBRE_CORTO_CATEGORIA"])
                                {
                                    $codigo_error = "ERR-000000000 | Conflicto de categoría";
                                    $mensaje_error = "La clave de la categoría <strong>".$producto["NOMBRE_CORTO_CATEGORIA"]."</strong> existe, favor de asignar una clave diferente a esta categoria";
                                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                                    return false;
                                }
                                else
                                {
                                    $id_categoria_x_asignar = $categoria["ID"];
                                }
                            }
                            else
                            {
                                $insert_categoria = [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "NOMBRE_CORTO_CATEGORIA" => $producto["NOMBRE_CORTO_CATEGORIA"],
                                    "CLAVE_INTERNA_CATEGORIA" => $producto["CLAVE_INTERNA_CATEGORIA"],
                                    "USUARIO_CREACION" => $USUARIO,
                                ];

                                if(isset($producto["NOMBRE_LARGO_CATEGORIA"]) && $producto["NOMBRE_LARGO_CATEGORIA"] != "")
                                {
                                    $insert_categoria["NOMBRE_LARGO_CATEGORIA"] = $producto["NOMBRE_LARGO_CATEGORIA"];
                                }

                                $database->insert("TBL_KUBOTIX_INVENTARIO_CATEGORIAS", $insert_categoria);
    
                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = "BD-000000000 | ".$error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }

                                $id_categoria_x_asignar = $database->id();
                            }

                            $insert_data = [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CATEGORIA" => $id_categoria_x_asignar,
                                "ID_PROVEEDOR" => $producto["ID_PROVEEDOR"],
                                "SKU" => trim($producto["SKU"]),
                                "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"],
                                "USUARIO_CREACION" => $USUARIO,
                            ];

                            if(isset($producto["DESCRIPCION"]) && $producto["DESCRIPCION"] != "")
                            {
                                $insert_data["DESCRIPCION"] = $producto["DESCRIPCION"];
                            }

                            if(isset($producto["PRECIO_REFERENCIA"]) && $producto["PRECIO_REFERENCIA"] != "")
                            {
                                $insert_data["PRECIO_REFERENCIA"] = $producto["PRECIO_REFERENCIA"];
                            }

                            if(isset($producto["COSTO_REFERENCIA"]) && $producto["COSTO_REFERENCIA"] != "")
                            {
                                $insert_data["COSTO_REFERENCIA"] = $producto["COSTO_REFERENCIA"];
                            }

                            $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", $insert_data);

                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = "BD-000000000 | ".$error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }
                            
                            $id_nuevo_producto = $database->id();

                            if(isset($producto["extras"]) && is_array($producto["extras"]) && count($producto["extras"]) > 0)
                            {
                                foreach ($producto["extras"] as $extra)
                                {
                                    if(isset($extra["ID"]) && isset($extra["VALOR"]))
                                    {
                                        $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS", [
                                            "ID_PRODUCTO" => $id_nuevo_producto,
                                            "ID_CARACTERISTICA" => $extra["ID"],
                                            "DETALLE" => $extra["VALOR"]
                                        ]);
                                        $error_info = $database->error();
                                        if ($error_info[2])
                                        {
                                            $codigo_error = "BD-000000000 | ".$error_info[1];
                                            $mensaje_error = $error_info[2];
                                            $tipo_error = "CONSULTA SQL";
                                            return false;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                return true;
            }, true);

            if(!$mensaje_error)
            {
                $response = [
                                "response" => "success",
                                "title" => "¡Datos actualizados correctamente!",
                                "message" => "Todos tus productos fueron procesados y guardados exitosamente",
                                "data" => []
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
                                            "RUTA_SERVICIO" => "POST::/productos/carga_masiva/",
                                            "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
                                    "title" =>  "No se pudo guardar la información",
                                    "message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                                ];
                }
                else
                {
                    $response = [
                                    "response" => "error",
                                    "title" => "No se pudo guardar la información",
                                    "message" => "No se pudo guardar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                                ];
                }
            }

            print_r(json_encode($response));
        }, $entidad."insert_producto_x_carga_masiva");

    // =============== ACTUALIZAR PRODUCTO ==================

        $router->map( 'PUT', "$entidad/producto/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $producto = file_get_contents('php://input');
            $producto = json_decode($producto, true);

            $codigo_error = "";
            $mensaje_error = "";

            $respuesta = $database->action(function($database) use (&$INSTANCIA, &$producto, $USUARIO, &$codigo_error, &$mensaje_error) {

                $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID_CATEGORIA" => $producto["ID_CATEGORIA"],
                                        "ID_PROVEEDOR" => $producto["ID_PROVEEDOR"],
                                        "SKU" => trim($producto["SKU"]),
                                        "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"],
                                        "DESCRIPCION" => $producto["DESCRIPCION"],
                                        "IMAGEN" => $producto["IMAGEN"],
                                        "USO" => $producto["USO"]??Medoo\Medoo::raw("DEFAULT"),
                                        "UMBRAL_STOCK_MIN" => $producto["UMBRAL"] ?? 0,
                                        "UMBRAL_STOCK_MAX" => $producto["UMBRAL_MAX"] ?? 0,
                                        "UNIDAD_MEDIDA" => $producto["UNIDAD_MEDIDA"],
                                        "CONVERTIBLE" => $producto["CONVERTIBLE"],
                                        "ES_COMPUESTO" => $producto["ES_COMPUESTO"],
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ], 
                                    [
                                        "ID" => $producto["ID"]
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                // Verifica si el producto convertible existe en la tabla de conversiones
                $producto_convertible = $database->has("TBL_CONVERSION_UNIDADES",
                                                        [
                                                            "ID_PRODUCTO_PADRE" => $producto["ID"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if($producto["CONVERTIBLE"] && $producto_convertible)
                {
                    $database->update("TBL_CONVERSION_UNIDADES",
                                    [
                                        "ID_PRODUCTO_HIJO" => $producto["ID_PRODUCTO_HIJO"],
                                        "FACTOR_CONVERSION" => $producto["FACTOR_CONVERSION"],
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                    ],
                                    [
                                        "ID_PRODUCTO_PADRE" => $producto["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]

                    );

                    $error_info = $database->error();
                    if ($error_info[2]) //Catch de errores al ejecutar consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                }
                else if ($producto["CONVERTIBLE"] && !$producto_convertible)
                {
                    $database->insert("TBL_CONVERSION_UNIDADES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO_PADRE" => $producto["ID"],
                                        "ID_PRODUCTO_HIJO" => $producto["ID_PRODUCTO_HIJO"],
                                        "FACTOR_CONVERSION" => $producto["FACTOR_CONVERSION"],
                                        "USUARIO_CREACION" => $USUARIO
                                    ]
                    );
                    
                    $error_info = $database->error();
                    if ($error_info[2]) //Catch de errores al ejecutar consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                }

                $data = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_FABRICACION",
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDI-000301 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                
                
                if ($data && $data["VALOR"] == "true")
                {
                    if ($producto["ES_COMPUESTO"] && !empty($producto["INSUMOS"])) 
                    {
                        foreach ($producto["INSUMOS"] as $insumo) 
                        {
                            // Validar que el insumo tiene los datos necesarios
                            if (!isset($insumo["ID_PRODUCTO_INSUMO"], $insumo["CANTIDAD_NECESARIA"], $insumo["UNIDAD_MEDIDA"])) 
                            {
                                $codigo_error = 'INSUMO_DATA_ERR';
                                $mensaje_error = 'Datos incompletos para un insumo.';
                                return false; // Detiene la transacción
                            }
                            
                            $es_insumo = $database->has("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                            [
                                                                "ID" => $insumo["ID_PRODUCTO_INSUMO"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "USO" => "INSUMO",
                                                                "ARCHIVADO" => 0
                                                            ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            if(!$es_insumo) 
                            {
                                $codigo_error = 'INSUMO_NOT_FOUND';
                                $mensaje_error = 'El insumo no existe o no es un insumo.'. $insumo["NOMBRE_PRODUCTO"];
                                return false; // Detiene la transacción
                            }

                            if($insumo["OPERACION"] == "INSERTAR" && $insumo["ARCHIVADO"] == "0")
                            {
                                // Insertar el insumo en la tabla de productos compuestos
                                $database->insert("TBL_KUBOTIX_PRODUCTOS_COMPOSICION", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_PRODUCTO_COMPUESTO" => $producto["ID"], // ID del producto que estamos editando
                                                        "ID_PRODUCTO_INSUMO" => $insumo["ID_PRODUCTO_INSUMO"],
                                                        "CANTIDAD_NECESARIA" => $insumo["CANTIDAD_NECESARIA"],
                                                        "UNIDAD_MEDIDA" => $insumo["UNIDAD_MEDIDA"],
                                                        "USUARIO_CREACION" => $USUARIO
                                                    ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2]) 
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
                            }

                            else if($insumo["OPERACION"] == "ELIMINAR" && $insumo["ARCHIVADO"] == "1" && $insumo["ID"] != null)
                            {
                                // Actualizar el insumo en la tabla de productos compuestos
                                $database->update("TBL_KUBOTIX_PRODUCTOS_COMPOSICION",
                                                    [
                                                        "ARCHIVADO" => 1,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $insumo["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
                            }
                        }
                    }
                    else
                    {
                        // Si el producto no es compuesto, eliminar todos los insumos asociados
                        $database->update("TBL_KUBOTIX_PRODUCTOS_COMPOSICION",
                                            [
                                                "ARCHIVADO" => 1,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_PRODUCTO_COMPUESTO" => $producto["ID"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                }

                return true;
            }, true);

            if($respuesta)
            {
                $response = [
                                "response"=>"success", 
                                "title" => "¡Actualización completada!", 
                                "message"=>"¡Se ha actualizado correctamente la información del producto!"
                            ];
            }
            else
            {
                $response = [
                                "response"=>"error", 
                                "title" => "¡No logramos actualizar los datos!", 
                                "message"=>"Hubo un problema interno al intentar actualizar el producto.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                            ];
            }

            print_r(json_encode($response));
        }, $entidad."update_producto");

        // =============== ACTUALIZAR PRODUCTO CON PRECIO Y COSTO DE REFERENCIA ==================
        $router->map( 'PUT', "$entidad/producto/actualizar/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $codigo_error = "";
            $mensaje_error = "";
            $fiscal = "";
            $producto = file_get_contents('php://input');
            $producto = json_decode($producto, true);

            $respuesta = $database->action(function($database) use (&$fiscal, &$INSTANCIA, &$producto, $USUARIO, &$codigo_error, &$mensaje_error, &$valor) {

                if($producto["PRECIO_REFERENCIA"] == "") {
                    $producto["PRECIO_REFERENCIA"] = null;
                }
                if($producto["COSTO_REFERENCIA"] == "") {
                    $producto["COSTO_REFERENCIA"] = null;
                }

                $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID_CATEGORIA" => $producto["ID_CATEGORIA"],
                                        "ID_PROVEEDOR" => $producto["ID_PROVEEDOR"],
                                        "SKU" => trim($producto["SKU"]),
                                        "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"],
                                        "DESCRIPCION" => $producto["DESCRIPCION"],
                                        "IMAGEN" => $producto["IMAGEN"],
                                        "PRECIO_REFERENCIA" => $producto["PRECIO_REFERENCIA"],
                                        "COSTO_REFERENCIA" => $producto["COSTO_REFERENCIA"],
                                        "ID_PRODUCTO_SERVICIO" => $producto["ID_PRODUCTO_SERVICIO"],
                                        "ID_UNIDAD_MEDIDA" => $producto["ID_UNIDAD_MEDIDA"],
                                        "ID_OBJETO_IMPUESTO" => $producto["ID_OBJETO_IMPUESTO"],
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    [
                                        "ID" => $producto["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDS-000012 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta ". $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if($producto["ID_OBJETO_IMPUESTO"] == '02')
                {
                    foreach( $producto["IMPUESTOS_SELECCIONADOS"] as $almacen)
                    {
                        //Cuando se selecciona todos los almacenes se aplican los impuestos a todos los almacenes
                        if($almacen["ALMACEN"] == "TODOS" && $almacen["ID_ALMACEN"] == "TODOS" && $almacen["OPERACION"] == "INSERTAR" && $almacen["ARCHIVADO"] =="0")
                        {
                            
                            foreach($almacen["IMPUESTOS"] as $impuestos)
                            {
                                
                                $almacenes = $database->select("TBL_KUBOTIX_INVENTARIO_ALMACENES",
                                                                "*",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ARCHIVADO" => 0,
                                                                    "ORDER" => [
                                                                        "NOMBRE_ALMACEN" => "ASC"
                                                                    ]
                                                                ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = "BDS-000012 | " . $error_info[1];
                                    $mensaje_error = "Error en la consulta ". $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                                
                                $impuestos_almacenes = $database->select("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                                            "*",
                                                                            [
                                                                                "ID_PRODUCTO" => $producto["ID"],
                                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                                "ARCHIVADO" => 0
                                                                            ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = "BDS-000012 | " . $error_info[1];
                                    $mensaje_error = "Error en la consulta ". $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                                
                                $impuestos_existentes = [];
                                $impuestos_no_existentes = [];
    
                                foreach ($almacenes as $almacen) 
                                {
                                    $existe = false;
                                    foreach ($impuestos_almacenes as $impuesto) 
                                    {
                                        if($impuesto["ID_ALMACEN"] == $almacen["ID"]) 
                                        {
                                            $existe = true;
                                            break;
                                        }
                                    }
                                    if($existe) 
                                    {
                                        $impuestos_existentes[] = $impuesto;
                                    } 
                                    else 
                                    {
                                        $impuestos_no_existentes[] = $almacen;
                                    }
                                }
    
                                foreach($impuestos_no_existentes as $insertar)
                                {
                                    
                                    $database->insert("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_ALMACEN" => $insertar["ID"],
                                                            "CLAVE_IMPUESTO" => $impuestos["CLAVE_IMPUESTO"],
                                                            "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "CLAVE_TASA_O_CUOTA" => $impuestos["ID"],
                                                            "DETALLE" => "Impuesto insertado en producto",
                                                            "VALOR_ASIGNADO_IMPUESTO" => $impuestos["TASA_CUOTA_SELECTED"],
                                                            "USUARIO_CREACION" => $USUARIO
                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2])
                                    {
                                        $codigo_error = "BDS-000013 | " . $error_info[1];
                                        $mensaje_error = "Error en la consulta ". $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }
                                foreach($impuestos_existentes as $actualizar)
                                {
                                    $database->update("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                        [
                                                            "CLAVE_TASA_O_CUOTA" => $impuestos["ID"],
                                                            "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                            "VALOR_ASIGNADO_IMPUESTO" => $impuestos["TASA_CUOTA_SELECTED"],
                                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                                        ],
                                                        [
                                                            "ID" => $actualizar["ID"],
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "ID_ALMACEN" => $actualizar["ID_ALMACEN"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2])
                                    {
                                        $codigo_error = "BDS-000014 | " . $error_info[1];
                                        $mensaje_error = "Error en la consulta ". $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }
                            }
                            
                        }
                        else if($almacen["OPERACION"] == "INSERTAR" && $almacen["ARCHIVADO"] =="0")
                        {
                            foreach($almacen["IMPUESTOS"] as $impuestos)
                            {
                                if($impuestos["OPERACION"] == "INSERTAR" && $almacen["ARCHIVADO"] =="0")
                                {
                                    $database->insert("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_ALMACEN" => $almacen["ID_ALMACEN"],
                                                            "CLAVE_IMPUESTO" => $impuestos["CLAVE_IMPUESTO"],
                                                            "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "CLAVE_TASA_O_CUOTA" => $impuestos["ID"],
                                                            "DETALLE" => "Impuesto insertado en producto",
                                                            "VALOR_ASIGNADO_IMPUESTO" => $impuestos["TASA_CUOTA_SELECTED"],
                                                            "USUARIO_CREACION" => $USUARIO
                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2])
                                    {
                                        $codigo_error = "BDS-000013 | " . $error_info[1];
                                        $mensaje_error = "Error en la consulta ". $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }
                            }
                        }
                        else if($almacen["OPERACION"] == "ACTUALIZAR" && $almacen["ARCHIVADO"] =="0")
                        {
                            foreach($almacen["IMPUESTOS"] as $impuestos)
                            {
                                if($impuestos["OPERACION"] == "INSERTAR" && $impuestos["ARCHIVADO"] == "0")
                                {
                                    $database->insert("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_ALMACEN" => $almacen["ID_ALMACEN"],
                                                            "CLAVE_IMPUESTO" => $impuestos["CLAVE_IMPUESTO"],
                                                            "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "CLAVE_TASA_O_CUOTA" => $impuestos["ID"],
                                                            "DETALLE" => "Impuesto insertado en producto",
                                                            "VALOR_ASIGNADO_IMPUESTO" => $impuestos["TASA_CUOTA_SELECTED"],
                                                            "USUARIO_CREACION" => $USUARIO
                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2])
                                    {
                                        $codigo_error = "BDS-000013 | " . $error_info[1];
                                        $mensaje_error = "Error en la consulta ". $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }
                                else if($impuestos["OPERACION"] == "ACTUALIZAR" && $impuestos["ARCHIVADO"] == "0" && $impuestos["ID_IMPUESTO"])
                                {
                                    $database->update("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                        [
                                                            "CLAVE_TASA_O_CUOTA" => $impuestos["ID"],
                                                            "VALOR_ASIGNADO_IMPUESTO" => $impuestos["TASA_CUOTA_SELECTED"],
                                                            "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                                        ],
                                                        [
                                                            "ID" => $impuestos["ID_IMPUESTO"],
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "ID_ALMACEN" => $almacen["ID_ALMACEN"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2])
                                    {
                                        $codigo_error = "BDS-000014 | " . $error_info[1];
                                        $mensaje_error = "Error en la consulta ". $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }
                                else if ($impuestos["OPERACION"] == "ELIMINAR" && $impuestos["ARCHIVADO"] == "1" && $impuestos["ID_IMPUESTO"])
                                {
                                    $database->update("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                        [
                                                            "ARCHIVADO" => 1,
                                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                                        ],
                                                        [
                                                            "ID" => $impuestos["ID_IMPUESTO"],
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "ID_ALMACEN" => $almacen["ID_ALMACEN"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2])
                                    {
                                        $codigo_error = "BDS-000015 | " . $error_info[1];
                                        $mensaje_error = "Error en la consulta ". $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }
                            }
                        }
                        else if($almacen["OPERACION"] == "ELIMINAR" && $almacen["ARCHIVADO"] =="1")
                        {
                            foreach($almacen["IMPUESTOS"] as $impuestos)
                            {
                                if($impuestos["OPERACION"] == "ELIMINAR" && $impuestos["ARCHIVADO"] == "1" && $impuestos["ID_IMPUESTO"])
                                {
                                    $database->update("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                        [
                                                            "ARCHIVADO" => 1,
                                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                                        ],
                                                        [
                                                            "ID" => $impuestos["ID_IMPUESTO"],
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "ID_ALMACEN" => $almacen["ID_ALMACEN"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2])
                                    {
                                        $codigo_error = "BDS-000016 | " . $error_info[1];
                                        $mensaje_error = "Error en la consulta ". $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }
                                }
                            }
                        }
                    }
                }
                else
                {
                    //ARCHIVAR TODOS LOS IMPUESTOS_ALMACEN
                    $database->update("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                        [
                                            "ARCHIVADO" => 1,
                                        ],
                                        [
                                            "ID_PRODUCTO" => $producto["ID"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDS-000013 | " . $error_info[1];
                        $mensaje_error = "Error en la consulta ". $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
                return true;
            }, true);

            if ($respuesta)
            {
                $response = [
                                "response"=>"success",
                                "title" => "¡Actualización completada!",
                                "message"=>"¡Se ha actualizado correctamente la información del producto!",
                            ];
            }
            else
            {
                $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
                {
                    $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TIPO" => $tipo_error,
                                            "CODIGO" => $codigo_error,
                                            "DESCRIPCION" => $mensaje_error,
                                            "RUTA_SERVICIO" => "GET::/producto/actualizar/",
                                            "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                            "USUARIO_INCIDENCIA" => $USUARIO
                                        ]
                    );

                    if($database->error()[2])
                        return false;

                    $id_error = $database->id();
                    return true;
                }, true);

                if($respuesta_log_errores)
                {
                    $response = [
                                    "response" => "error",
                                    "title" => "¡No se pudieron actualizar los datos!",
                                    "message" => "Falló al actualizar los datos. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                                ];
                }
                else
                {
                    $response = [
                                    "response" => "error",
                                    "title" => "¡No se pudieron actualizar los datos!",
                                    "message" => "Falló al actualizar los datos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                                ];
                }
            }

            print_r(json_encode($response));

        }, $entidad."update_producto_con_precio_costo_referencia");

        // =============== ELIMINAR PRODUCTO ==================

        $router->map( 'DELETE', "$entidad/producto/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $codigo_error = "";
            $mensaje_error = "";

            $respuesta = $database->action(function($database) use (&$INSTANCIA, &$producto, $USUARIO, &$codigo_error, &$mensaje_error) {

                // Obtener el SKU actual del producto
                $producto_actual = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                    ["SKU"], 
                    [
                        "ID" => $_REQUEST["ID"],
                        "ID_INSTANCIA" => $INSTANCIA
                    ]
                );

                if (!$producto_actual) {
                    $codigo_error = "PRODUCTO_NO_ENCONTRADO";
                    $mensaje_error = "No se encontró el producto a eliminar";
                    return false;
                }

                // Generar fecha y hora actual en formato yyyy-MM-dd HH:mm:ss
                $fecha_hora_eliminacion = date("Y-m-d H:i:s");
                
                // Concatenar al SKU la fecha de eliminación
                $nuevo_sku = $producto_actual["SKU"] . " || Eliminado el " . $fecha_hora_eliminacion;

                $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                    [
                                        "ARCHIVADO" => "1",
                                        "SKU" => $nuevo_sku,
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    [
                                        "ID" => $_REQUEST["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                return true;
            }, true);

            if($respuesta)
            {
                $response = [
                                "response"=>"success", 
                                "title" => "¡Eliminación completada!", 
                                "message"=>"¡Se ha eliminado correctamente la información del producto!"
                            ];
            }
            else
            {
                $response = [
                                "response"=>"error", 
                                "title" => "¡No logramos eliminar los datos del producto!", 
                                "message"=>"Hubo un problema interno al intentar eliminar el producto seleccionado.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                            ];
            }

            print_r(json_encode($response));
        }, $entidad."delete_producto");

        // =============== MARCAR PRODUCTO COMO AGOTADO ==================

        $router->map('GET', "$entidad/configuracion_feature_librotfs/", function(){
            global $database, $INSTANCIA;

            $codigo_error = null;
            $mensaje_error = null;
            $tipo_error = null;

            $data = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ID" => 55,
                                    ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDI-000301 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
            }

            if($data)
            {
                if($data["TIPO_DATO"] == "boolean")
                {
                    $data["VALOR"] = filter_var($data["VALOR"], FILTER_VALIDATE_BOOLEAN);
                }
                $response = [
                    "response" => "success",
                    "data" => $data
                ];
            }
            else
            {
                $response = [
                    "response" => "success",
                    "data" => null
                ];
            }

            print_r(json_encode($response));
        }, $entidad."get_configuracion_feature_librotfs");

        $router->map('GET', "$entidad/configuracion_sku/", function(){
            global $database, $INSTANCIA;

            $codigo_error = null;
            $mensaje_error = null;
            $tipo_error = null;

            $permiso_feature = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ID" => 55,
                                    ]
            );

            $error_info=$database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
            }

            $tiene_permiso = false;
            if($permiso_feature && (strtolower(trim($permiso_feature["VALOR"])) == "true" || trim($permiso_feature["VALOR"]) == "1"))
            {
                $tiene_permiso = true;
            }

            $configuracion_variables = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => ["PREFIJO_SKU", "CONTADOR_SKU"],
                                    ]
            );

            $error_info=$database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info [1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
            }

            if(!$codigo_error)
            {
                $response = [
                    "response" => "success",
                    "data" => $configuracion_variables,
                    "tiene_permiso" => $tiene_permiso
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener configuración",
                    "message" => "No se pudieron obtener las configuraciones de SKU<br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b>",
                    "tiene_permiso" => false
                ];
            }

            print_r(json_encode($response));
        }, $entidad."get_configuracion_sku");

        $router->map('PUT', "$entidad/configuracion_sku/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $codigo_error = null;
            $mensaje_error = null;
            $tipo_error = null;

            $json_data = file_get_contents("php://input");
            $data = json_decode($json_data, true);

            if(!isset($data["CLAVE"]) || !isset($data["VALOR"]))
            {
                $codigo_error = "ERR-000000000 | Faltan parámetros";
                $mensaje_error = "El endpoint requiere los campos CLAVE y VALOR";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            }

            $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, &$data)
            {
                if($codigo_error)
                {
                    return false;
                }

                $catalogo_variable = $database->get("TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES", "*",
                                    [
                                        "CLAVE" => $data["CLAVE"],
                                        "ARCHIVADO" => "0"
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

                if(!$catalogo_variable)
                {
                    $tipo_dato = "TEXT";
                    if($data["CLAVE"] === "CONTADOR_SKU")
                    {
                        $tipo_dato = "INT";
                    }

                    $database->insert("TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES",
                                        [
                                            "CLAVE" => $data["CLAVE"],
                                            "TIPO_DATO" => $tipo_dato,
                                            "DESCRIPCION" => "Variable de configuración para SKU de inventario",
                                            "ARCHIVADO" => 0,
                                            "USUARIO_CREACION" => $USUARIO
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

                    $catalogo_variable = $database->get("TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES", "*",
                                        [
                                            "CLAVE" => $data["CLAVE"],
                                            "ARCHIVADO" => "0"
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

                    if(!$catalogo_variable)
                    {
                        $codigo_error = "ERR-000000000 | Variable no encontrada después de crear";
                        $mensaje_error = "No se pudo obtener la variable de configuración después de crearla";
                        $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                        return false;
                    }
                }

                $variable_instancia = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA", "*",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "CLAVE" => $catalogo_variable["ID"]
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

                if($variable_instancia)
                {
                    $database->update("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "VALOR" => $data["VALOR"]
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "CLAVE" => $catalogo_variable["ID"]
                                        ]
                    );
                }
                else
                {
                    $database->insert("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "CLAVE" => $catalogo_variable["ID"],
                                            "VALOR" => $data["VALOR"]
                                        ]
                    );
                }

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                return true;
            }, true);

            if(!$mensaje_error && $respuesta)
            {
                $response = [
                    "response" => "success",
                    "title" => "¡Configuración actualizada!",
                    "message" => "La configuración se ha actualizado correctamente"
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
                                            "RUTA_SERVICIO" => "PUT::/configuracion_sku/",
                                            "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
                        "title" =>  "No se pudo actualizar la configuración",
                        "message" => "No se pudo actualizar la configuración <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                    ];
                }
                else
                {
                    $response = [
                        "response" => "error",
                        "title" => "No se pudo actualizar la configuración",
                        "message" => "No se pudo actualizar la configuración. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                    ];
                }
            }

            print_r(json_encode($response));
        }, $entidad."put_configuracion_sku");

        $router->map('PUT', "$entidad/producto/marcar_agotado/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $codigo_error = null;
            $mensaje_error = null;
            $tipo_error = null;

            $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO)
            {
                $producto_bd = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "*",
                                            [
                                                "ID" => $_REQUEST["ID"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                if(!$producto_bd)
                {
                    $codigo_error = "INT-004";
                    $mensaje_error = "No se pudo encontrar el producto que desea marcar como agotado";
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }

                $data = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "FEATURE_LIBROTFS",
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDI-000301 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if ($data && filter_var($data["VALOR"], FILTER_VALIDATE_BOOLEAN))
                {
                    $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                    [
                                        "AGOTADO" => 1
                                    ],
                                    [
                                        "ID" => $_REQUEST["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_GESTION_PRODUCTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO" => $producto_bd["ID"],
                                        "TIPO_MOVIMIENTO" => "MARCADO COMO AGOTADO",
                                        "SKU_ANTERIOR" => $producto_bd["SKU"],
                                        "SKU_NUEVO" => $producto_bd["SKU"],
                                        "RESUMEN" => "El producto ".$producto_bd["NOMBRE_PRODUCTO"]." fue marcado como agotado",
                                        "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                }
                else
                {
                    $codigo_error = "INT-005";
                    $mensaje_error = "No tiene permisos para marcar productos como agotados";
                    $tipo_error = "VALIDACIÓN DE PERMISOS";
                    return false;
                }

                return true;
            }, true);

            if(!$mensaje_error)
            {
                $response = [
                                "response" => "success",
                                "title" => "¡Producto marcado como agotado exitosamente!",
                                "message" => "El producto ha sido marcado como agotado correctamente"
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
                                            "RUTA_SERVICIO" => "PUT::/producto/marcar_agotado/",
                                            "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
                                    "title" =>  "No se pudo marcar el producto como agotado",
                                    "message" => "No se pudo marcar el producto como agotado <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                                ];
                }
                else
                {
                    $response = [
                                    "response" => "error",
                                    "title" => "No se pudo marcar el producto como agotado",
                                    "message" => "No se pudo marcar el producto como agotado. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                                ];
                }
            }

            print_r(json_encode($response));
        }, $entidad."put_producto_marcar_agotado");
        
    // =============== ENTRADA DE MERCANCIA ==================

        $router->map( 'POST', "$entidad/entrada_mercancia/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $producto = file_get_contents('php://input');
            $producto = json_decode($producto, true);

            $database->action(function($database) use (&$INSTANCIA, &$producto, &$USUARIO) {

                $response = array();
                
                $response["response"] = "success";
                $response["message"] = "Las existencias se sumaron correctamente";

                $select = "*";

                $from = "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN";

                $where = [
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, 
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0, 
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $producto["ID_PRODUCTO"], 
                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $producto["ID_ALMACEN"], 
                    ];

                $existe_producto_almacen = $database->count($from, $where);
                $existencia_anterior = $database->get($from, "EXISTENCIAS", $where);

                if ($existe_producto_almacen) {
                    $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", 
                        [ // UPDATE
                            "EXISTENCIAS[+]" => intval($producto["CANTIDAD_SUMA_EXISTENCIAS"]),
                            "PRECIO_VENTA" => $producto["PRECIO_VENTA"],
                            "COSTO_COMPRA" => $producto["COSTO_COMPRA"]
                        ],
                        [ // WHERE
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                            "ID_ALMACEN" => $producto["ID_ALMACEN"]
                        ]
                    );


                    // Si falla la sentencia SQL cancelamos toda la operación y regresamos un error
                    if ($database->error()[2]) {
                        $response["response"] = "error";
                        $response["message"] = "Ocurrió un error al actualizar las existencias";
                        $response["error"] = $database->error()[2];
                        print_r(json_encode($response));
                        return false;
                    }
                }
                else{
                    $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", 
                        [
                            "EXISTENCIAS" => intval($producto["CANTIDAD_SUMA_EXISTENCIAS"]),
                            "PRECIO_VENTA" => $producto["PRECIO_VENTA"],
                            "COSTO_COMPRA" => $producto["COSTO_COMPRA"],
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                            "ID_ALMACEN" => $producto["ID_ALMACEN"]
                        ]
                    );

                    // Si falla la sentencia SQL cancelamos toda la operación y regresamos un error
                    if ($database->error()[2]) {
                        $response["response"] = "error";
                        $response["message"] = "Ocurrió un error al insertar las existencias";
                        $response["error"] = $database->error()[2];
                        print_r(json_encode($response));
                        return false;
                    }

                }
             
                $registro_producto_almacen = $database->get($from, $select, $where);

                $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS", 
                    [ 
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO_ALMACEN" => $registro_producto_almacen["ID"],
                        "TIPO_MOVIMIENTO" => "ENTRADA",
                        "EXISTENCIA_ANTERIOR" => $existencia_anterior,
                        "EXISTENCIA_NUEVA" => $registro_producto_almacen["EXISTENCIAS"],
                        "CANTIDAD" => $producto["CANTIDAD_SUMA_EXISTENCIAS"],
                        "HACIA" => $registro_producto_almacen["ID_ALMACEN"],
                        "FECHA_MOVIMIENTO" => date('Y-m-d H:i:s'),
                        "USUARIO_MOVIMIENTO" => $USUARIO
                    ]
                );

                if ($database->error()[2]) {
                    $response["response"] = "error";
                    $response["message"] = "Ocurrió un error al insertar en la bitácora";
                    $response["error"] = $database->error()[2];
                    print_r(json_encode($response));
                    return false;
                }

                $response["existencias"] = $registro_producto_almacen["EXISTENCIAS"];
                
                print_r(json_encode($response)); 

            });

        }, $entidad."entrada_mercacia");

    // =============== SALIDA DE MERCANCIA ==================

        $router->map( 'PUT', "$entidad/salida_mercancia/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $producto = file_get_contents('php://input');
            $producto = json_decode($producto, true);

            $codigo_error = "";
            $mensaje_error = "";
            $tipo_error = "";

            $respuesta = $database->action(function($database)use($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$producto)
            {
                $producto_almacen_bd = $database -> get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", "*",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => 0,
                                                                "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                "ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                            ]

                );
                if($error_info[2]) 
                {
                    $codigo_error = "BDI-000003 | " . $error_info[1];
                    $tipo_error = "CONSULTA SQL";
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$producto_almacen_bd)
                {
                    $codigo_error = "INV-000001";
                    $tipo_error = "REGLA DE NEGOCIO";
                    $mensaje_error = "No existe el producto en el almacen seleccionado o el producto ha sido eliminado.";
                    return false;
                }

                if(!isset($producto["CANTIDAD_SALIDA"]) || !ctype_digit(strval($producto["CANTIDAD_SALIDA"])) || intval($producto["CANTIDAD_SALIDA"]) <= 0)
                {
                    $codigo_error = "INV-000002";
                    $tipo_error = "REGLA DE NEGOCIO";
                    $mensaje_error = "La cantidad a descontar debe ser un número, entero, mayor a cero y menor o igual a las existencias actuales";
                    return false;
                }

                if (intval($producto["CANTIDAD_SALIDA"]) > intval($producto_almacen_bd["EXISTENCIAS"]))
                {
                    $codigo_error = "INV-000003";
                    $tipo_error = "REGLA DE NEGOCIO";
                    $mensaje_error = "La cantidad a descontar es mayor a la cantidad disponible";
                    return false;
                }
                
                $nueva_existencia = intval($producto_almacen_bd["EXISTENCIAS"]) - intval($producto["CANTIDAD_SALIDA"]);
                if($nueva_existencia < 0)
                {
                    $codigo_error = "INV-000004";
                    $tipo_error = "REGLA DE NEGOCIO";
                    $mensaje_error = "Hubo un problema al intentar descontar las existencias de salida indicadas.";
                    return false;
                }
                $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                    [
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS" => $nueva_existencia,
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDI-000004 | " . $error_info[1];
                    $tipo_error = "CONSULTA SQL";
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $bitacora = $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_PRODUCTO_ALMACEN" => $producto_almacen_bd["ID"],
                                                    "TIPO_MOVIMIENTO" => "SALIDA",
                                                    "EXISTENCIA_ANTERIOR" => $producto_almacen_bd["EXISTENCIAS"],
                                                    "EXISTENCIA_NUEVA" => $nueva_existencia,
                                                    "CANTIDAD" => $producto["CANTIDAD_SALIDA"],
                                                    "DESDE" => $producto["ID_ALMACEN"],
                                                    "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                                    "RESUMEN" => "Salida directa de mercancía mediante opciones de productos en vista principal del inventario.",
                                                    "COMENTARIOS" => $producto["COMENTARIOS"]??null,
                                                    "USUARIO_CREACION" => $USUARIO
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDI-000005 | " . $error_info[1];
                    $tipo_error = "CONSULTA SQL";
                    $mensaje_error = $error_info[2];
                    return false;
                }

                return true;
            }, true);

            if($respuesta)
            {
                $response = [
                    "response"=>"success",
                    "title" => "Salida de mercancía completada!",
                    "message"=>"¡La mercancía se descontó correctamente!",
                ];
            }
            else
            {
                $response["response"] = "error";
                $response["código de error"] = $codigo_error;
                $response["tipo de error"] = $tipo_error;
                $response["title"] = "Ocurrió un error al descontar la mercancía";
                $response["message"] = $mensaje_error;
            }

            print_r(json_encode($response));

        }, $entidad."put_salida_mercancia");

    // ================ GET OBTENER BY PRODUCTO =================

        $router->map('GET', "$entidad/producto_by_id/", function () {
            global $database, $INSTANCIA;

            $ID_PRODUCTO = $_REQUEST["id"];

            $respuesta = $database->action(function($database)use($INSTANCIA, $ID_PRODUCTO, &$codigo_error, &$mensaje_error, &$data, &$data_convertible, &$configuracion_variables)
            {
                $data = $database -> select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                            [
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" =>  ["ID" => "ID_PRODUCTO"]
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
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USO",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MIN",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UMBRAL_STOCK_MAX",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ES_COMPUESTO",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.FECHA_CREACION",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.FECHA_ACTUALIZACION",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USUARIO_CREACION",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USUARIO_ACTUALIZACION",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO.CLAVE(CLAVE_PRODUCTO_SERVICIO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO.DESCRIPCION(DESCRIPCION_PRODUCTO_SERVICIO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.CLAVE(CLAVE_UNIDAD_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(NOMBRE_UNIDAD_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_OBJETO_IMPUESTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(DESCRIPCION_OBJETO_IMPUESTO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.CONVERTIBLE",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.UNIDAD_MEDIDA",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS"
                                            ],
                                            [
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => $ID_PRODUCTO,
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                                            ]
                );

                $error_info=$database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $padre_registrado = $database->has( "TBL_CONVERSION_UNIDADES",
                                                    [
                                                        "TBL_CONVERSION_UNIDADES.ID_PRODUCTO_PADRE" => $ID_PRODUCTO,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]);

                if($data[0]["CONVERTIBLE"] == 1 || $padre_registrado){
                    $data_convertible = $database -> get("TBL_CONVERSION_UNIDADES",
                                            [
                                                "TBL_CONVERSION_UNIDADES.ID_PRODUCTO_HIJO",
                                                "TBL_CONVERSION_UNIDADES.FACTOR_CONVERSION"
                                            ],
                                            [
                                                "TBL_CONVERSION_UNIDADES.ID_PRODUCTO_PADRE" => $ID_PRODUCTO,
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
                    );
                    $error_info=$database->error();
                    if($error_info[2])
                    {
                        $codigo_error = $error_info [1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                }

                $configuracion_variables = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => ["PREFIJO_SKU", "CONTADOR_SKU"],
                                    ]
                );

                $error_info=$database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info [1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                return true;
            },true);

            if($respuesta)
            {
                $response = [
                    "response" => "success",
                    "data" => $data[0],
                    "data_convertible" => $data_convertible,
                    "configuracion_variables" => $configuracion_variables
                ];
            }else
            {
                $response = [
                    "response" => "error",
                    "title" => "Error al intentar obtener la lista de producto por ID",
                    "message" => "No se pudieron encontrar la lista de producto por ID<br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                ];
            }

            print_r(json_encode($response));

        }, $entidad . "_get_single_producto");

    // ================ GET SINGLE PRODUCTO BY SKU ================= 

        $get_single_producto_sku = new GetByDBOperation("TBL_KUBOTIX_INVENTARIO_PRODUCTOS");
        $get_single_producto_sku->columns ="*";
        $get_single_producto_sku->where = ["SKU" => trim($_REQUEST["sku"]), "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
        $router->map( 'GET', "$entidad/producto_by_sku/", function(){
            global $get_single_producto_sku;
            $response = $get_single_producto_sku->execute();
            print_r(json_encode($response));
        }, $entidad."_get_single_producto_sku");


    // ================ UPLOAD IMAGEN PRODUCTO =================
        $router->map('POST', "$entidad/upload_by_name/", function(){
            global $database, $TOKEN, $INSTANCIA, $global_repopath;

            $output_dir = $global_repopath . "/kubotix/inventario-productos";

            if(isset($_FILES["myFile"])){
                $response = array();

                if(!is_array($_FILES["myFile"]["name"])){
                    set_time_limit(0);

                    // DEFAULT NAME
                    $file = $_FILES["myFile"]["name"];

                    // CHANGE NAME
                    if (isset($_REQUEST["name"]) && $_REQUEST["name"] != "") {
                        $file = $_REQUEST["name"];
                    }

                    // VALIDATE NAME
                    if ($file == "") {
                        $response["response"] = "error";
                        $response["message"] = "No se pudo guardar el archivo";
                        echo json_encode($response);
                        die();
                    }

                    // FORMAT NAME
                    $fileName = str_replace(" ", "_", $file);
                    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
                    $fileName = str_replace(".webp", "", $fileName);
                    $fileName = $fileName . md5(date("YmdHisu").uniqid()) . "." . $ext;

                    // CHECK IF FILE EXISTS
                    if (file_exists($output_dir . "/" . $fileName)) {
                        $response["response"] = "error";
                        $response["message"] = "El archivo ya existe";
                        echo json_encode($response);
                        die();
                    }

                    $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

                    if ($moved) {
                        $response["response"] = "ok";
                        $response["message"] = "El archivo se ha guardado correctamente";
                        $response["filename"] = $fileName;
                        echo json_encode($response);
                    } else {
                        $response["response"] = "error";
                        $response["message"] = "No se guardó el archivo";
                        echo json_encode($response);
                    }
                } else {
                    $response["response"] = "error";
                    $response["message"] = "No se aceptan multiples archivos";
                    echo json_encode($response);
                    die();
                }
            }
        }, $entidad."upload_by_name");



        // =============== GET INVENTARIO DE ALMACENES DE UN NEGOCIO ==================
        $router->map( 'GET', "$entidad/inventario/almacenes/", function(){
            global $database, $INSTANCIA;

            //Implementación dinámica de condiciones de la consulta
            $where = [
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, 
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                "ORDER" => ["ID_ALMACEN" => "ASC", "ID_PRODUCTO" => "ASC"]
            ];

            if ($_REQUEST["id_almacen"] != 'null' && $_REQUEST["id_almacen"] != '') {
                $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $_REQUEST["id_almacen"];
            }

            if ($_REQUEST["id_categoria"] != 'null' && $_REQUEST["id_categoria"] != '') {
                $where["TBL_KUBOTIX_INVENTARIO_CATEGORIAS.ID"] = $_REQUEST["id_categoria"];
            }

            if ($_REQUEST["id_proveedor"] != 'null' && $_REQUEST["id_proveedor"] != '') {
                $where["TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID"] = $_REQUEST["id_proveedor"];
            }

            $inventario = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_PRODUCTO"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"],
                                                    "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)", 
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)", 
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)", 
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.NOMBRE_LARGO_CATEGORIA(CATEGORIA)", 
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(SKU)", 
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(NOMBRE_PRODUCTO)", 
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA(PRECIO_VENTA)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS(EXISTENCIAS) "
                                                ],
                                                $where
            );

            if ($database->error()[2])//Catch de errores en consulta
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            if(!$mensaje_error)
            {
                if (empty($inventario)){
                    $response["response"] = "error";
                    $response["data"] = ["CODIGO" => "INT-001", "MENSAJE" => "No se ha encontrado ningún registro"];;
                }
                else
                {
                    $response["response"] = "success";
                    $response["data"] = $inventario;
                }
            }
            else
            {
                $response["response"] = "error";
                $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
            }

            print_r(json_encode($response));

        }, $entidad."_get_inventario_almacenes_x_negocio");

        // =============== GET INVENTARIO DE ALMACENES DE UN NEGOCIO ==================
        $router->map( 'GET', "$entidad/inventario/almacenes/hotel/", function(){
            global $database, $INSTANCIA;

            //Implementación dinámica de condiciones de la consulta
            $where = [
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, 
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                "ORDER" => ["ID_ALMACEN" => "ASC", "ID_PRODUCTO" => "ASC"]
            ];

            if ($_REQUEST["id_almacen"] != 'null' && $_REQUEST["id_almacen"] != '') {
                $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $_REQUEST["id_almacen"];
            }

            if ($_REQUEST["id_categoria"] != 'null' && $_REQUEST["id_categoria"] != '') {
                $where["TBL_KUBOTIX_INVENTARIO_CATEGORIAS.ID"] = $_REQUEST["id_categoria"];
            }

            $inventario = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_PRODUCTO"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"],
                                                    "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)", 
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)", 
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)", 
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.NOMBRE_LARGO_CATEGORIA(CATEGORIA)", 
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(SKU)", 
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(NOMBRE_PRODUCTO)", 
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA(COSTO_COMPRA)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS(EXISTENCIAS) "
                                                ],
                                                $where
            );

            if ($database->error()[2])//Catch de errores en consulta
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            if(!$mensaje_error)
            {
                if (empty($inventario)){
                    $response["response"] = "error";
                    $response["data"] = ["CODIGO" => "INT-001", "MENSAJE" => "No se ha encontrado ningún registro"];;
                }
                else
                {
                    $response["response"] = "success";
                    $response["data"] = $inventario;
                }
            }
            else
            {
                $response["response"] = "error";
                $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
            }

            print_r(json_encode($response));

        }, $entidad."_get_inventario_almacenes_hotel");

        // ================ GET PRODUCTO CARACTERISTICAS BY ID ================= 
        $router->map('GET', "$entidad/producto/caracteristicas_by_id/", function () {
            global $database, $INSTANCIA;
            //Lectura de parámetros de filtrado
            $id_producto = $_REQUEST["id_producto"];
            
            $totales = $database -> query("SELECT
                                            COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID, 'N/A') ID_CARACTERISTICA_ASIGNADA,
                                            TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID ID_CARACTERISTICA,
                                            TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.CARACTERISTICA NOMBRE_CARACTERISTICA, 
                                            TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.DESCRIPCION DESCRIPCION_CARACTERISTICA,
                                            COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.DETALLE, '') VALOR_CARACTERISTICA
            
                                            FROM TBL_KUBOTIX_INVENTARIO_CARATERISTICAS
            
                                            LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS 
                                                ON TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_CARACTERISTICA
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ARCHIVADO = 0
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_PRODUCTO = " . $database->quote($id_producto) . "
            
                                            WHERE TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ARCHIVADO = 0
                                                AND TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID_INSTANCIA = " . $INSTANCIA
            )->fetchAll();
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }
            if (!$mensaje_error) 
            {
                $response["response"] = "success";
                $response["data"] = $totales;
            }
            else {
                $response["response"] = "error";
                $response["title"] = "Error al obtener las caracteristicas";
                $response["message"] = ["No se pudieron encontrar las caracteristicas que contienen este producto: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
            }
                
            print_r(json_encode($response));
        }, $entidad . "get_producto_caracteristicas_by_id_producto");

        // =============== CREAR Y ACTUALIZAR CARACTERISTICA A UN PRODUCTO ==================
        $router->map( 'POST', "$entidad/producto/caracteristica/", function(){
            global $database, $INSTANCIA;
            $caracteristicas = file_get_contents('php://input');
            $caracteristicas = json_decode($caracteristicas, true);
            $id_producto = $_REQUEST["id_producto"];
            
            $database->action(function($database) use (&$INSTANCIA, &$caracteristicas, &$id_producto) {
                $response = array();
                foreach ($caracteristicas as $c) {
                    if ($c["VALOR_CARACTERISTICA"] !== "") 
                    {
                        if($c["ID_CARACTERISTICA_ASIGNADA"] == "N/A")
                        {
                            $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS", [
                                "ID_PRODUCTO" => $id_producto,
                                "ID_CARACTERISTICA" => $c["ID_CARACTERISTICA"],
                                "DETALLE" => $c["VALOR_CARACTERISTICA"],
                            ]);
                        } 
                        else 
                        {
                            $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS", [
                                "DETALLE" => $c["VALOR_CARACTERISTICA"],
                            ], ["ID" => $c["ID_CARACTERISTICA_ASIGNADA"]]);
                        }
                    }
                }
                
                
                $response["response"] = "success";
                $response["message"] = "Se creado correctamente un nuevo producto";
                // Si falla la sentencia SQL cancelamos toda la operación y regresamos un error
                if ($database->error()[2]) {
                    $response["response"] = "error";
                    $response["message"] = "Ocurrió un error al insertar el producto";
                    $response["error"] = $database->error()[2];
                    print_r(json_encode($response));
                    return false;
                }
            
                print_r(json_encode($response)); 
            });
        }, $entidad."insert_caracteristica_producto");

// **********************************************************************************
// ************************************ CATALOGOS ***********************************
// **********************************************************************************

    // =============== GET CATALOGO STATUS ORDEN DE TRASLADO ==================
        $router->map( 'GET', "$entidad/orden_traslado/get_catalogo_status/", function(){
            global $database, $INSTANCIA;

            $mensaje_error = "";
            $codigo_error = "";
            if($database -> has("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", [ "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "TIPO" => "TRASLADO" ]))
            {
                $data =  $database -> select(   "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0",
                                                    "TIPO" => "TRASLADO"
                                                ]

                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                }
            }
            else
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No existe un catálogo de status para ordenes de traslado cargado previamente";
            }

            if($mensaje_error == "")
            {
                $response = [   "response"=>"success", 
                                "data" => $data
                            ];
            }
            else
            {
                $response = ["response"=>"error", "title" => "¡Error al obtener el catálogo de status!", 
                            "message"=>"Hubo un problema interno al intentar obtener el catálogo de status.<br> Código de error: <strong>".
                                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                        " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>"];
            }

            print_r(json_encode($response));

        }, $entidad."get_catalogo_status_orden_traslado");

    // =============== GET CATALOGO INCIDENCIAS DE TRASLADO (ENVIAR) ==================
        $router->map( 'GET', "$entidad/orden_traslado/get_catalogo_incidencias/traslado_enviar/", function(){
            global $database, $INSTANCIA;

            $mensaje_error = "";
            $codigo_error = "";
            if($database -> has("TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS", [ "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "TIPO" => "TRASLADO_ENVIO" ]))
            {
                $data =  $database -> select(   "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0",
                                                    "TIPO" => "TRASLADO_ENVIO"
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                }
            }
            else
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No existe un catálogo de incidencias para ordenes de traslado al enviar";
            }

            if($mensaje_error == "")
            {
                $response = [   
                                "response"=>"success", 
                                "data" => $data
                            ];
            }
            else
            {
                $response = ["response"=>"error", "title" => "¡Error al obtener el catálogo de incidencias!", 
                            "message"=>"Hubo un problema interno al intentar obtener el catálogo de incidencias de envío de la orden de traslado.<br> Código de error: <strong>".
                                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                        " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>"];
            }

            print_r(json_encode($response));

        }, $entidad."get_catalogo_incidencias_traslado_enviar");

    // =============== GET CATALOGO INCIDENCIAS DE TRASLADO (RECIBIR) ==================
        $router->map( 'GET', "$entidad/orden_traslado/get_catalogo_incidencias/traslado_recibir/", function(){
            global $database, $INSTANCIA;

            $mensaje_error = "";
            $codigo_error = "";
            if($database -> has("TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS", [ "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "TIPO" => "TRASLADO_RECEPCION" ]))
            {
                $data =  $database -> select(   "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0",
                                                    "TIPO" => "TRASLADO_RECEPCION"
                                                ]

                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                }
            }
            else
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No existe un catálogo de incidencias para ordenes de traslado al recibir";
            }

            if($mensaje_error == "")
            {
                $response = [
                                "response"=>"success", 
                                "data" => $data
                            ];
            }
            else
            {
                $response = ["response"=>"error", "title" => "¡Error al obtener el catálogo de incidencias!", 
                            "message"=>"Hubo un problema interno al intentar obtener el catálogo de incidencias de recepción de la orden de traslado.<br> Código de error: <strong>".
                                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                        " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>"];
            }

            print_r(json_encode($response));

        }, $entidad."get_catalogo_incidencias_traslado_recibir");

// ***********************************************************************************
// ********************** GESTION DE PERMISOS DE TRANSLADOS **************************
// ***********************************************************************************
    // =============== GET ALL ALMACENES ==================
    $router->map( 'GET', "$entidad/all_almacenes/", function(){
        global $database, $INSTANCIA;

        $almacenes = $database->select("TBL_KUBOTIX_INVENTARIO_ALMACENES",
                                        [
                                            "ID",
                                            "NOMBRE_ALMACEN",
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0,
                                            "ORDER" => ["NOMBRE_ALMACEN" => "ASC"]
                                        ]
        );

        if ($database->error()[2])//Catch de errores en consulta
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        if(!$mensaje_error)
        {
            if (empty($almacenes)){
                $response["response"] = "error";
                $response["data"] = ["CODIGO" => "INT-001", "MENSAJE" => "No se ha encontrado ningún registro"];;
            }
            else
            {
                $response["response"] = "success";
                $response["data"] = $almacenes;
            }
        }
        else
        {
            $response["response"] = "error";
            $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
        }

        print_r(json_encode($response));

    },$entidad."_get_almacenes");

    // =============== GET ALL EMPLEADOS ==================
    $router->map( 'GET', "$entidad/all_empleados/", function(){
        global $database, $INSTANCIA;

        $empleados = $database->select("TBL_SUPERADMIN_INSTANCIA_USUARIO",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"],
                                        ],
                                        [
                                            "TBL_SUPERADMIN_USUARIOS.ID",
                                            "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                        ],
                                        [
                                            "TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_SUPERADMIN_USUARIOS.ACTIVO" => 1,
                                            "ORDER" => ["TBL_SUPERADMIN_USUARIOS.NOMBRE" => "ASC"],
                                        ]
        );

        if ($database->error()[2])//Catch de errores en consulta
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        if(!$mensaje_error)
        {
            if (empty($empleados)){
                $response["response"] = "error";
                $response["data"] = ["CODIGO" => "INT-001", "MENSAJE" => "No se ha encontrado ningún registro"];;
            }
            else
            {
                $response["response"] = "success";
                $response["data"] = $empleados;
            }
        }
        else
        {
            $response["response"] = "error";
            $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
        }

        print_r(json_encode($response));

    },$entidad."_get_empleados");

    // =============== GET PERMISOS ==================
    $router->map( 'GET', "$entidad/permisos_traslado/", function(){
        global $database, $INSTANCIA, $USUARIO;

        //Lectura de parámetros de límites de paginación (tablas)
        $pagina = $_REQUEST["pagina"];
        $registros_pagina = $_REQUEST["registros_pagina"];
        $busqueda = $_REQUEST["busqueda"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database) use (&$busqueda, &$lista_permisos, &$num_permisos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $pagina, $registros_pagina)
        {
            //Implementación dinámica de condiciones de la consulta
            $where = [
                        "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.ID_INSTANCIA" => $INSTANCIA,
                        //"TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.ARCHIVADO" => "0",
                    ];
            
            //Condiciones de paginación
            if($pagina != 'null' && $registros_pagina != 'null' ) 
            {
                $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
            }

            //Condiciones de búsqueda
            if($busqueda != 'null' && $busqueda != "" )
            {
                $where["OR"] = [
                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN[~]" => $busqueda,
                    "TBL_SUPERADMIN_USUARIOS.NOMBRE[~]" => $busqueda,
                ];
            }

            $lista_permisos = $database->select( "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO",
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["ID_EMPLEADO" => "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                    "TBL_SUPERADMIN_USUARIOS.ID(ID_EMPLEADO)",
                                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                                    "PERMISO_TRASLADO" => Medoo\Medoo::raw("CASE WHEN TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.ARCHIVADO = 1 THEN 0 ELSE 1 END"),
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.FECHA_ACTUALIZACION",
                                                ],
                                                $where
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00229 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $num_permisos = count($lista_permisos);
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["data"] = $lista_permisos;
            $response["NUM"] = $num_permisos;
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
                                        "RUTA_SERVICIO" => "GET::/permisos_traslado/",
                                        "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO,
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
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
                                "title" => "Error al obtener los permisos",
                                "message" => "No se pudieron obtener las listas de permisos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener los permisos",
                                "message" => "No se pudieron obtener las listas de permisos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad."_get_permisos_traslado");

    // =============== POST PERMISO ==================
    $router->map( 'POST', "$entidad/permisos_traslado/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $permisos = file_get_contents('php://input');
        $permisos = json_decode($permisos, true);

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database) use (&$permisos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
        {
            if(!isset($permisos["ID_ALMACEN"]) || empty($permisos["ID_ALMACEN"]))
            {
                $codigo_error = "NDP-000021";
                $mensaje_error = "El campo almacen no puede estar vacío";
                $tipo_error = "VALIDACION DE PARÁMETROS";
                return false;
            }
            if(!isset($permisos["ID_EMPLEADO"]) || empty($permisos["ID_EMPLEADO"]))
            {
                $codigo_error = "NDP-000022";
                $mensaje_error = "El campo empleado no puede estar vacío.";
                $tipo_error = "VALIDACION DE PARÁMETROS";
                return false;
            }

            // Buscar si ya existe el registro
            $registro_existente = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", "*",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_ALMACEN" => $permisos["ID_ALMACEN"],
                                                        "ID_EMPLEADO" => $permisos["ID_EMPLEADO"]
                                                    ]
            );
            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDP-000230 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($registro_existente)
            {
                // Si está archivado, se reactiva y actualiza
                $update_data = [
                    "ARCHIVADO" => $permisos["PERMISO_TRASLADO"] == "1"?'0':'1',
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                ];

                if ($registro_existente["ARCHIVADO"] == 1)
                {
                    $update_data["ARCHIVADO"] = 0;
                }

                $database->update("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", $update_data, 
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_ALMACEN" => $permisos["ID_ALMACEN"],
                                        "ID_EMPLEADO" => $permisos["ID_EMPLEADO"]
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2]) {
                    $codigo_error = "BDP-000230 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

            }
            else
            {
                // Si no existe, se inserta nuevo
                $database->insert("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_ALMACEN" => $permisos["ID_ALMACEN"],
                                        "ID_EMPLEADO" => $permisos["ID_EMPLEADO"],
                                        "ARCHIVADO" => $permisos["PERMISO_TRASLADO"] == "1"?'0':'1',
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2]) {
                    $codigo_error = "BDP-000230 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "response"=> "success", 
                            "title" => "¡Permisos creados correctamente!", 
                            "message"=> "Los permisos han sido creados correctamente",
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
                                        "RUTA_SERVICIO" => "POST::/permisos_traslado/",
                                        "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO,
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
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
                                "title" => "Error al crear los permisos",
                                "message" => "No se pudo concretar la creacion de los permisos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al crear los permisos",
                                "message" => "No se pudo concretar la creacion de los permisos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad."_post_permisos_traslado");

    // =============== PUT PERMISO ==================
    $router->map( 'PUT', "$entidad/permisos_traslado/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $permisos = file_get_contents('php://input');
        $permisos = json_decode($permisos, true);

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database) use (&$permisos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
        {
            if(!isset($permisos["ID_ALMACEN"]) || empty($permisos["ID_ALMACEN"]))
            {
                $codigo_error = "NDP-000021";
                $mensaje_error = "El campo almacen no puede estar vacío";
                $tipo_error = "VALIDACION DE PARÁMETROS";
                return false;
            }
            if(!isset($permisos["ID_EMPLEADO"]) || empty($permisos["ID_EMPLEADO"]))
            {
                $codigo_error = "NDP-000022";
                $mensaje_error = "El campo empleado no puede estar vacío.";
                $tipo_error = "VALIDACION DE PARÁMETROS";
                return false;
            }

            // Buscar si ya existe el registro
            $registro_existente = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", "*",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_ALMACEN" => $permisos["ID_ALMACEN"],
                                                        "ID_EMPLEADO" => $permisos["ID_EMPLEADO"]
                                                    ]
            );
            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDP-000230 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($registro_existente)
            {
                // Si está archivado, se reactiva y actualiza
                $update_data = [
                    "ARCHIVADO" => $permisos["PERMISO_TRASLADO"] == "1"?'0':'1',
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                ];

                $database->update("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", $update_data,
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_ALMACEN" => $permisos["ID_ALMACEN"],
                                        "ID_EMPLEADO" => $permisos["ID_EMPLEADO"]
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDP-000230 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "response"=> "success", 
                            "title" => "¡Permisos actualizados correctamente!", 
                            "message"=> "Los permisos han sido actualizados correctamente",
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
                                        "RUTA_SERVICIO" => "PUT::/permisos_traslado/",
                                        "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO,
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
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
                                "title" => "Error al actualizar los permisos",
                                "message" => "No se pudo concretar la actualización de los permisos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al actualizar los permisos",
                                "message" => "No se pudo concretar la actualización de los permisos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad."_put_permisos_traslado");

    // =============== DELETE PERMISO ==================
    $router->map( 'PUT', "$entidad/delete_permisos_traslado/", function(){
        global $database, $INSTANCIA, $USUARIO;

        // Lectura de parámetros
        $id_almacen = $_REQUEST["ID_ALMACEN"];
        $id_empleado = $_REQUEST["ID_EMPLEADO"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $registro_existente = null;

        $respuesta = $database->action(function($database) use (&$id_almacen, &$id_empleado, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, $registro_existente) 
        {
            // Buscar si ya existe el registro
            $registro_existente = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", "*",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_ALMACEN" => $id_almacen,
                                                        "ID_EMPLEADO" => $id_empleado
                                                    ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-000230 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if ($registro_existente)
            {
                // Si está archivado, se reactiva y actualiza
                if ($registro_existente["ARCHIVADO"] == 0)
                {
                    // Se archiva el registro
                    $database->update("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO",
                                        [
                                            "ARCHIVADO" => 1,
                                            "USUARIO_ACTUALIZACION" => $USUARIO,
                                            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ALMACEN" => $id_almacen,
                                            "ID_EMPLEADO" => $id_empleado
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2]) {
                        $codigo_error = "BDP-000230 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                            "response"=> "success", 
                            "title" => "¡Permisos eliminados correctamente!", 
                            "message"=> "Los permisos han sido eliminados correctamente",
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
                                        "RUTA_SERVICIO" => "DELETE::/permisos_traslado/",
                                        "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO,
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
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
                                "title" => "Error al eliminar los permisos",
                                "message" => "No se pudo concretar la eliminación de los permisos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al eliminar los permisos",
                                "message" => "No se pudo concretar la eliminación de los permisos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad."_delete_permisos_traslado");

// ***********************************************************************************
// ******************** ORDENES DE TRASLADO DE MERCANCÍA ENTRE ALMACENES**************
// ***********************************************************************************
    
    // =============== GET ORDEN DE TRASLADO ===================
        $router->map( 'GET', "$entidad/orden_traslado/detallada/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $operacion = $_REQUEST["operacion"];

            $mensaje_error = "";
            $codigo_error = "";
            $id_orden = $_REQUEST["ID_ORDEN"];

            //Todos los datos generales de la orden de traslado
            $orden_traslado = $database->get( "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO",
                                                [
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES(ALMACEN_ORIGEN)" => ["ID_ALMACEN_ORIGEN" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES(ALMACEN_DESTINO)" => ["ID_ALMACEN_DESTINO" => "ID"],
                                                    "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_ENVIO)" => ["USUARIO_ENVIO" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_RECEPCION)" => ["USUARIO_RECEPCION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_CREACION)" => ["USUARIO_CREACION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_ACTUALIZACION)" => ["USUARIO_ACTUALIZACION" => "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.CODIGO_INTERNO",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID_ALMACEN_ORIGEN",
                                                    "ALMACEN_ORIGEN.CLAVE(CLAVE_ALMACEN_ORIGEN)",
                                                    "ALMACEN_ORIGEN.NOMBRE_ALMACEN(NOMBRE_ALMACEN_ORIGEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID_ALMACEN_DESTINO",
                                                    "ALMACEN_DESTINO.CLAVE(CLAVE_ALMACEN_DESTINO)",
                                                    "ALMACEN_DESTINO.NOMBRE_ALMACEN(NOMBRE_ALMACEN_DESTINO)",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_ENVIADO",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_RECIBIDO",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_PROGRAMADA_ENVIO",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_ESTIMADA_RECEPCION",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.STATUS(ID_STATUS)",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.DETALLE_CARGADO",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(NOMBRE_STATUS)",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.DESCRIPCION(DESCRIPCION_STATUS)",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.COMENTARIOS",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.USUARIO_ENVIO(ID_USUARIO_ENVIO)",
                                                    "TBL_USUARIO_ENVIO.NOMBRE(NOMBRE_USUARIO_ENVIO)",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.USUARIO_RECEPCION(ID_USUARIO_RECEPCION)",
                                                    "TBL_USUARIO_RECEPCION.NOMBRE(NOMBRE_USUARIO_RECEPCION)",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_CREACION",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_ACTUALIZACION",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.USUARIO_CREACION(ID_USUARIO_CREACION)",
                                                    "TBL_USUARIO_CREACION.NOMBRE(NOMBRE_USUARIO_CREACION)",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.USUARIO_ACTUALIZACION(ID_USUARIO_ACTUALIZACION)",
                                                    "TBL_USUARIO_ACTUALIZACION.NOMBRE(NOMBRE_USUARIO_ACTUALIZACION)",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID" => $id_orden,
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ARCHIVADO" => 0
                                                ]

            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            if($mensaje_error == "")
            {
                if(!$orden_traslado)
                {
                    $codigo_error = "INT-001";
                    $mensaje_error = "La orden no existe o se ha eliminado previamente";
                }
                else
                {
                    //Detalle de productos cargados a la orden de traslado
                    $orden_traslado["PRODUCTOS"] = $database->select( "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                                                        "[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS(TBL_INCIDENCIAS_ENVIO)" => ["ID_INCIDENCIA_ENVIO" => "ID"],
                                                                        "[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS(TBL_INCIDENCIAS_RECEPCION)" => ["ID_INCIDENCIA_RECEPCION" => "ID"],
                                                                        "[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS(TBL_CATALOGO_INCIDENCIA_ENVIO)" => ["TBL_INCIDENCIAS_ENVIO.ID_INCIDENCIA_CATALOGO" => "ID"],
                                                                        "[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS(TBL_CATALOGO_INCIDENCIA_RECEPCION)" => ["TBL_INCIDENCIAS_RECEPCION.ID_INCIDENCIA_CATALOGO" => "ID"],
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID",

                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_PRODUCTO",
                                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",

                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.CANTIDAD_PLANIFICADA",
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.CANTIDAD_ENVIADA",
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.CANTIDAD_RECIBIDA",

                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_INCIDENCIA_ENVIO(ID_INCIDENCIA_ENVIO_ORDEN)",
                                                                        "TBL_INCIDENCIAS_ENVIO.ID(ID_INCIDENCIA_ENVIO)",
                                                                        "TBL_CATALOGO_INCIDENCIA_ENVIO.NOMBRE(NOMBRE_INCIDENCIA_ENVIO)",
                                                                        "TBL_INCIDENCIAS_ENVIO.COMENTARIOS(COMENTARIOS_INCIDENCIA_ENVIO)",

                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_INCIDENCIA_RECEPCION(ID_INCIDENCIA_RECEPCION_ORDEN)",
                                                                        "TBL_INCIDENCIAS_RECEPCION.ID(ID_INCIDENCIA_RECEPCION)",
                                                                        "TBL_CATALOGO_INCIDENCIA_RECEPCION.NOMBRE(NOMBRE_INCIDENCIA_RECEPCION)",
                                                                        "TBL_INCIDENCIAS_RECEPCION.COMENTARIOS(COMENTARIOS_INCIDENCIA_RECEPCION)",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_ORDEN_TRASLADO" => $id_orden,
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ARCHIVADO" => 0
                                                                    ]

                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                    }

                    //Para evitar declaración implícita en uso en la vista individual de la orden 
                    $orden_traslado["PRODUCTOS_FILTRADOS"] = $orden_traslado["PRODUCTOS"];
                }
            }
            if($mensaje_error == "")
            {
                if($operacion == "cargar_detalle") 
                {
                    if($orden_traslado["NOMBRE_STATUS"] != "CREADA")
                    {
                        $codigo_error = "INT-002";
                        $mensaje_error = "En el status actual, no puedes cargar el detalle de productos, tuvo que hacerse en un paso anterior que no pudiste omitir. <br> Estaremos monitoreando tu actividad.";
                    }
                }
                elseif($operacion == "vista_orden_general") //Datos extras si se accede al servicio desde la vista individual de la orden
                {
                    $instancia_data = $database -> get( "TBL_SUPERADMIN_INSTANCIAS", "*",
                                                        [
                                                            "ID" => $INSTANCIA
                                                        ]                      
                    );

                    $orden_traslado["EMPRESA"] =  $instancia_data["TITULO"];
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                    }
                }
            }
            if($mensaje_error == "")
            {
                $response = [   "response"=>"success",
                                "data" => $orden_traslado
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡No se pudieron obtener los datos!", 
                                "message"=>"Hubo un error al intentar obtener los datos.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>",
                                "data" => []
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."get_single_orden_traslado_detallada");

    // =============== INSERT ORDEN DE TRASLADO ==================
        $router->map( 'POST', "$entidad/orden_traslado/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $orden = file_get_contents('php://input');
            $orden = json_decode($orden, true);

            $mensaje_error = "";
            $codigo_error = "";
            $id_orden = "";
            $codigo_interno = "";

            if($orden["ID_ALMACEN_ORIGEN"] == $orden["ID_ALMACEN_DESTINO"] )
            {
                $mensaje_error = "No se puede generar la orden de traslado con el almacen de origen y destino iguales";
                $codigo_error = "INT-001";
            }
            else
            {
                $respuesta = $database->action(function($database) use ($orden, &$codigo_error, &$mensaje_error, &$id_orden, &$codigo_interno, $INSTANCIA, $USUARIO) 
                {
                    //Obtención del ID del status "CREADA" en catálogo 
                    if($database -> has("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", [ "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "TIPO" => "TRASLADO" ]))
                    {
                        $id_status_creada =  $database -> get(   "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "ID",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ARCHIVADO" => "0",
                                                                        "TIPO" => "TRASLADO",
                                                                        "NOMBRE" => "CREADA"
                                                                    ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                    else
                    {
                        $codigo_error = "INT-002";
                        $mensaje_error = "No existe un catálogo de status para ordenes de traslado cargado previamente";
                        return false;
                    }

                    //Validación agregada como medida de seguridad para evitar la creación de una orden en un almacén que no pertenece a la instancia
                    if (!$database -> has("TBL_KUBOTIX_INVENTARIO_ALMACENES", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "ID" => $orden["ID_ALMACEN_ORIGEN"]]))
                    {
                        $codigo_error = "INT-005";
                        $mensaje_error = "Se ha detectado un intento sospechoso al crear la orden de traslado, el almacén de origen especificado no existe en la instancia dada";
                    } else
                    {
                        //Validación del permiso de usuario al ALMACEN DE ORIGEN
                        if($database -> has("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", [ "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "ID_EMPLEADO" => $USUARIO, "ID_ALMACEN" => $orden["ID_ALMACEN_ORIGEN"]]))
                        {   
                            $almacen_origen_bd =  $database -> get(   "TBL_KUBOTIX_INVENTARIO_ALMACENES", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ARCHIVADO" => "0",
                                                                        "ID" => $orden["ID_ALMACEN_ORIGEN"]
                                                                    ]

                            );
                            
                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                                
                            $almacen_destino_bd =  $database -> get(   "TBL_KUBOTIX_INVENTARIO_ALMACENES", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ARCHIVADO" => "0",
                                                                        "ID" => $orden["ID_ALMACEN_DESTINO"]
                                                                    ]

                            );

                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                        }
                        else
                        {
                            $codigo_error = "INT-003";
                            $mensaje_error = "No se pudo encontrar el almacén de origen. <br> Debes tener el permiso de acceso al almacén de origen.";
                            return false;
                        }

                        /**************** GENERACIÓN DEL CONSECUTIVO DEL FOLIO *****************/
                        if($database -> has("TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_FOLIOS", [ "ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"], "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"] ]))
                        {
                            $resultado = $database -> update(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_FOLIOS", 
                                                                [
                                                                    "CONSECUTIVO[+]" => 1
                                                                ],
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"],
                                                                    "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"]
                                                                ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            if ($resultado == 0)
                            {
                                $codigo_error = "INT-004";
                                $mensaje_error = "No se pudo obtener la numeración del folio";
                                return false;
                            }
                        }
                        else //Si no existe la relación para los consecutivos, se crea.
                        {
                            $resultado = $database -> insert(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_FOLIOS", 
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"],
                                                                "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"]
                                                            ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                        }

                        //Obtención el consecutivo formateado
                        $folio_consecutivo = $database -> get(   "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_FOLIOS", ["CONSECUTIVO" => Medoo\Medoo::raw("LPAD(CONSECUTIVO, 6, '0')")],
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"],
                                                                        "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"]
                                                                    ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }   

                        //Se genera el código interno del formato CVE ALMACEN ORIGEN + ID ALMACEN ORIGEN + CVE ALMACEN DESTINO + ID ALMACEN DESTINO + FOLIO CONSECUTIVO
                        $codigo_interno = $almacen_origen_bd["CLAVE"]."-".$almacen_origen_bd["ID"]."-".$almacen_destino_bd["CLAVE"]."-".$almacen_destino_bd["ID"]."-".$folio_consecutivo["CONSECUTIVO"];


                        $resultado = $database -> insert(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", 
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "CODIGO_INTERNO" => $codigo_interno,
                                                                "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"],
                                                                "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"],
                                                                "FECHA_PROGRAMADA_ENVIO" => $orden["FECHA_PROGRAMADA_ENVIO"],
                                                                "FECHA_ESTIMADA_RECEPCION" => $orden["FECHA_ESTIMADA_RECEPCION"],
                                                                "STATUS" => $id_status_creada,
                                                                "COMENTARIOS" => $orden["COMENTARIOS"],
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }    
                    $id_orden = $database->id();
                    return true;
                }, true);
            }
                    
            if($mensaje_error == "")
            {
                $response = [   "response"=>"success", "title" => "¡Se ha creado exitosamente la orden de traslado!",
                                "message" => "La orden ha quedado registrada con el código <b>".$codigo_interno."</b>, ahora debes cargar los productos que deseas trasladar. <br> En breve serás <b>redirigido</b> a una vista para hacerlo.", 
                                "data" => ["ID_ORDEN" => $id_orden]
                            ];
            }
            else
            {
                $response = ["response"=>"error", "title" => "¡Error al actualizar la orden de traslado!", 
                            "message"=>"Hubo un problema interno al intentar actualizar la orden de traslado.<br> Código de error: <strong>".
                                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                        " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>"];
            }

            print_r(json_encode($response));

        }, $entidad."insert_orden_traslado");

    // =============== UPDATE ORDEN DE TRASLADO ==================
        $router->map( 'PUT', "$entidad/orden_traslado/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $orden = file_get_contents('php://input');
            $orden = json_decode($orden, true);

            $mensaje_error = "";
            $codigo_error = "";
            $id_orden = "";
            $codigo_interno = "";

            $orden_bd = $database -> get(   "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0",
                                                "ID" => $orden["ID"]
                                            ]
            );

            if($orden["ID_ALMACEN_ORIGEN"] == $orden["ID_ALMACEN_DESTINO"] )
            {
                $mensaje_error = "No se puede generar ni actualizar la orden de traslado para ser el almacen de origen y destino el mismo";
                $codigo_error = "INT-001";
            }

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            $status_actual_orden = $database -> get(    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0",
                                                            "ID" => $orden_bd["STATUS"]
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            /*Se agrega esta variable para poder obtener el almacén de origen anterior y de ese modo prevenir que se
            actualice (edite) si proviene de un almacén que no este asociado a la instancia*/
            $almacen_origen_previo = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACENES", "*", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => "0",
                "ID" => $orden_bd["ID_ALMACEN_ORIGEN"]
            ]);

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            if($mensaje_error == "")
            {
                if(!$orden_bd)
                {
                    $mensaje_error = "La cuenta que intentas actualizar no existe o ha sido eliminada anteriormente";
                    $codigo_error = "INT-002";
                }
                elseif(!$status_actual_orden)
                {
                    $mensaje_error = "Imposible encontrar el status actual de la orden";
                    $codigo_error = "INT-003";
                }
                elseif( ($orden_bd["ID_ALMACEN_ORIGEN"] != $orden["ID_ALMACEN_ORIGEN"] || $orden_bd["ID_ALMACEN_DESTINO"] != $orden["ID_ALMACEN_DESTINO"]) && $status_actual_orden["NOMBRE"] != "CONFIRMADA" && $status_actual_orden["NOMBRE"] != "CREADA")
                {
                    $mensaje_error = "El estado actual de la orden no permite la actualización del almacén de origen ni de destino, si deseas cambiar solamente las fechas, no modifique los almacenes";
                    $codigo_error = "INT-004";
                }
                elseif($orden_bd["ID_ALMACEN_ORIGEN"] != $orden["ID_ALMACEN_ORIGEN"] && $orden_bd["DETALLE_CARGADO"] == "1")
                {
                    $mensaje_error = "El almacén de origen no puede cambiarse porque ya se ha cargado el detalle de productos";
                    $codigo_error = "INT-005";
                }
                elseif($status_actual_orden["NOMBRE"] == "CANCELADA")
                {
                    $mensaje_error = "La orden fue cancelada, no se puede realizar ningún cambio";
                    $codigo_error = "INT-006";
                }
                elseif($status_actual_orden["NOMBRE"] == "COMPLETADA")
                {
                    $mensaje_error = "La orden ha culminado su lapso de vida, no se puede realizar ningún cambio";
                    $codigo_error = "INT-007";
                }
                //Validación agregada como medida de seguridad para evitar editar una orden en un almacén que no pertenece a la instancia
                elseif(!$database -> has("TBL_KUBOTIX_INVENTARIO_ALMACENES", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "ID" => $orden["ID_ALMACEN_ORIGEN"]]))
                {
                    $codigo_error = "INT-010";
                    $mensaje_error = "Se ha detectado un intento sospechoso al editar la orden de traslado, el almacén de origen especificado no existe en la instancia dada";
                }
                //Validación agregada como medida de seguridad para evitar guardar una orden en caso de que provenga de un almacen que no pertenece a la instancia
                elseif(!$almacen_origen_previo || $almacen_origen_previo["ID_INSTANCIA"] != $INSTANCIA)
                {
                    $codigo_error = "INT-011";
                    $mensaje_error = "Se ha detectado un intento sospechoso, el almacén de origen previo no pertenece a la instancia actual del usuario";
                }
                else
                {
                    $respuesta = $database->action(function($database) use ($orden, $orden_bd, &$codigo_error, &$mensaje_error, &$codigo_interno, $INSTANCIA, $USUARIO) 
                    {
                        //Si algún almacén cambia, el código interno de la orden debe cambiar
                        if( $orden_bd["ID_ALMACEN_ORIGEN"] != $orden["ID_ALMACEN_ORIGEN"] || $orden_bd["ID_ALMACEN_DESTINO"] != $orden["ID_ALMACEN_DESTINO"] )
                        {
                            //Validación de permiso del usuario al ALMACEN DE ORIGEN
                            if($database -> has("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", [ "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "ID_EMPLEADO" => $USUARIO, "ID_ALMACEN" => $orden["ID_ALMACEN_ORIGEN"]]))
                            {
                                $almacen_origen_bd =  $database -> get(   "TBL_KUBOTIX_INVENTARIO_ALMACENES", "*",
                                                                            [
                                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                                "ARCHIVADO" => "0",
                                                                                "ID" => $orden["ID_ALMACEN_ORIGEN"]
                                                                            ]
                
                                );
                
                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
                
                                $almacen_destino_bd =  $database -> get(   "TBL_KUBOTIX_INVENTARIO_ALMACENES", "*",
                                                                            [
                                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                                "ARCHIVADO" => "0",
                                                                                "ID" => $orden["ID_ALMACEN_DESTINO"]
                                                                            ]
                
                                );
                
                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
                            }
                            else
                            {
                                $codigo_error = "INT-008";
                                $mensaje_error = "No se pudo encontrar el almacén de origen. <br> Debes tener el permiso de acceso al almacén de origen.";
                                return false;
                            }

                            /**************** GENERACION DEL CONSECUTIVO DEL FOLIO *****************/
                            if($database -> has("TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_FOLIOS", [ "ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"], "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"] ]))
                            {
                                $resultado = $database -> update(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_FOLIOS", 
                                                                    [
                                                                        "CONSECUTIVO[+]" => 1
                                                                    ],
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"],
                                                                        "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"]
                                                                    ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }

                                if ($resultado == 0)
                                {
                                    $codigo_error = "INT-009";
                                    $mensaje_error = "No se pudo obtener la numeración del folio";
                                    return false;
                                }
                            }
                            else
                            {
                                $resultado = $database -> insert(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_FOLIOS", 
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"],
                                                                        "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"]
                                                                    ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
                            }

                            //Obtención y formateo del consecutivo
                            $folio_consecutivo = $database -> get(   "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_FOLIOS", ["CONSECUTIVO" => Medoo\Medoo::raw("LPAD(CONSECUTIVO, 6, '0')")],
                                                                        [
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"],
                                                                            "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"]
                                                                        ]
                            );

                            //Generación  del código interno
                            $codigo_interno = $almacen_origen_bd["CLAVE"]."-".$almacen_origen_bd["ID"]."-".$almacen_destino_bd["CLAVE"]."-".$almacen_destino_bd["ID"]."-".$folio_consecutivo["CONSECUTIVO"];
                        }
                        else
                        {
                            $codigo_interno = $orden_bd["CODIGO_INTERNO"];
                        }
                                    
                        $resultado = $database -> update(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", 
                                                            [
                                                                "CODIGO_INTERNO" => $codigo_interno,
                                                                "ID_ALMACEN_ORIGEN" => $orden["ID_ALMACEN_ORIGEN"],
                                                                "ID_ALMACEN_DESTINO" => $orden["ID_ALMACEN_DESTINO"],
                                                                "FECHA_PROGRAMADA_ENVIO" => $orden["FECHA_PROGRAMADA_ENVIO"],
                                                                "FECHA_ESTIMADA_RECEPCION" => $orden["FECHA_ESTIMADA_RECEPCION"],
                                                                "COMENTARIOS" => $orden["COMENTARIOS"],
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $orden["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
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
        
                }
            }
            

            if($mensaje_error == "")
            {
                $response = [   "response"=>"success", "title" => "¡Se ha actualizado exitosamente la orden de traslado <b>".$orden["CODIGO_INTERNO"]."</b>!",
                                "message" => "La orden ha quedado actualizada.<br>".
                                                ($orden_bd["CODIGO_INTERNO"] == $codigo_interno? '' : 
                                                'Como cambiaste el almacén de origen y/o destino, el código interno <b>'.
                                                $orden_bd["CODIGO_INTERNO"].'</b> se ha sustituído por <b>'.$codigo_interno.
                                                '</b> y ya no podrá asignarse a ninguna otra orden de traslado.' ), 
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡Error al actualizar la orden de traslado!", 
                                "message"=>"Hubo un problema interno al intentar actualizar la orden de traslado.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>",
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."update_orden_traslado");
    
    // =============== CONFIRMAR ORDEN DE TRASLADO ==================
        $router->map( 'PUT', "$entidad/orden_traslado/confirmar/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $mensaje_error = "";
            $codigo_error = "";
            $id_orden = $_REQUEST["ID_ORDEN"];

            $orden_bd = $database -> get(   "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0",
                                                "ID" => $id_orden
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            $status_actual_orden = $database -> get(    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0",
                                                            "ID" => $orden_bd["STATUS"]
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            if($mensaje_error == "")
            {
                if(!$orden_bd)
                {
                    $mensaje_error = "La cuenta que intentas actualizar no existe o ha sido eliminada anteriormente";
                    $codigo_error = "INT-001";
                }
                elseif(!$status_actual_orden)
                {
                    $mensaje_error = "Imposible encontrar el status actual de la orden";
                    $codigo_error = "INT-002";
                }
                elseif($orden_bd["DETALLE_CARGADO"] != "1")
                {
                    $mensaje_error = "Necesitas cargar el detalle de productos en la orden para poder confirmarla.";
                    $codigo_error = "INT-003";
                }
                elseif($status_actual_orden["NOMBRE"] == "CANCELADA")
                {
                    $mensaje_error = "La orden fue cancelada, no se puede realizar ningún cambio";
                    $codigo_error = "INT-004";
                }
                elseif($status_actual_orden["NOMBRE"] == "COMPLETADA")
                {
                    $mensaje_error = "La orden ha culminado su lapso de vida, no se puede realizar ningún cambio";
                    $codigo_error = "INT-005";
                }
                elseif($status_actual_orden["NOMBRE"] != "CREADA")
                {
                    $mensaje_error = "En este status la orden ya debió ser confirmada anteriormente";
                    $codigo_error = "INT-006";
                }
                else
                {
                    $respuesta = $database->action(function($database) use ($orden_bd, &$codigo_error, &$mensaje_error, &$codigo_interno, $INSTANCIA, $USUARIO) 
                    {
                        $id_status_confirmada = $database -> get( "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "ID",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "TIPO" => "TRASLADO",
                                                                        "ARCHIVADO" => "0",
                                                                        "NOMBRE" => "CONFIRMADA"
                                                                    ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        if(!$id_status_confirmada)
                        {
                            $codigo_error = "INT-007";
                            $mensaje_error = "No logramos obtener el catálogo de status de las órdenes, contacta a tu administrador para que solicite un catálogo de status de ordenes de traslado";
                            return false;
                        }
                        else
                        {
                            $resultado = $database -> update(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", 
                                                            [
                                                                "STATUS" => $id_status_confirmada,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $orden_bd["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                            );
                
                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                        }

                        return true;
                    }, true);
        
                }
            }
            

            if($mensaje_error == "")
            {
                $response = [   "response"=>"success", "title" => "¡Se ha confirmado exitosamente la orden de traslado \n".$orden_bd["CODIGO_INTERNO"]."!",
                                "message" => "La orden ha quedado actualizada. Se confirmó correctamente y se han desbloqueado las acciones posibles en la orden"
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡Error al intentar confirmar la orden de traslado!", 
                                "message"=>"Hubo un problema interno al intentar confirmar la orden de traslado.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>",
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."update_orden_traslado_confirmar");

    // =============== DELETE ORDEN DE TRASLADO ==================
        $router->map( 'DELETE', "$entidad/orden_traslado/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $mensaje_error = "";
            $codigo_error = "";
            $id_orden = $_REQUEST["ID_ORDEN"];

            $orden_bd = $database -> get(   "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0",
                                                "ID" => $_REQUEST["ID_ORDEN"]
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            $status_actual_orden = $database -> get(    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0",
                                                            "ID" => $orden_bd["STATUS"]
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            if($mensaje_error == "")
            {
                if(!$orden_bd)
                {
                    $mensaje_error = "La cuenta que intentas eliminar no existe o ha sido eliminada anteriormente";
                    $codigo_error = "INT-001";
                }
                elseif(!$status_actual_orden)
                {
                    $mensaje_error = "Imposible encontrar el status actual de la orden";
                    $codigo_error = "INT-002";
                }
                elseif(!in_array($status_actual_orden["NOMBRE"], ["CREADA", "CONFIRMADA", "CANCELADA"]))
                {
                    $mensaje_error = "En el status actual, la orden no puede ser eliminada ya";
                    $codigo_error = "INT-003";
                }
                else
                {
                    $respuesta = $database->action(function($database) use ($orden_bd, &$codigo_error, &$mensaje_error, &$codigo_interno, $INSTANCIA, $USUARIO) 
                    {
                        $resultado = $database -> update(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", 
                                                            [
                                                                "ARCHIVADO" => "1",
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ],
                                                            [
                                                                "ID" => $orden_bd["ID"],
                                                                "ID_INSTANCIA" => $INSTANCIA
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
                }
            }

            if($mensaje_error == "")
            {
                $response = [   "response"=>"success", "title" => "¡Eliminación exitosa!",
                                "message" => "Se ha eliminado la orden de traslado <b>".$orden_bd["CODIGO_INTERNO"]."</b>"
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡Error al actualizar la orden de traslado!", 
                                "message"=>"Hubo un problema interno al intentar actualizar la orden de traslado.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>"
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."delete_orden_traslado");

    // =============== SERVICIO DE CONTROL DE ACCESO A VISTA GENERAL DE ORDENES DE TRASLADO ==================
        $router->map( 'GET', "$entidad/ordenes_traslado/permiso_acceso/vista_general/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $mensaje_error = "";
            $codigo_error = "";

            if($database -> has("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", [ "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "ID_EMPLEADO" => $USUARIO]))
            {
                $response = [   "response" => "success",
                                "message" => "Acceso concedido"
                            ];
            }
            else
            {
                $response = [   "response" => "error",  "title" => "Acceso denegado",
                                "message" => "No puedes acceder a esta vista, pues no tienes permiso en ningún almacén <br> <b> Contacta a tu administrador para solicitar el permiso o a soporte si consideras que se trata de un error</b>"
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."get_permiso_acceso_vista_general_ordenes_traslado");
    

    // =============== SERVICIO DE CONTROL DE ACCESO A VISTA CARGA DE PRODUCTOS A ORDEN DE TRASLADO ==================
        $router->map( 'GET', "$entidad/ordenes_traslado/permiso_acceso/carga_productos/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $mensaje_error = "";
            $codigo_error = "";
            $id_orden = $_REQUEST["ID_ORDEN"];

            $orden_bd = $database -> get(   "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0",
                                                "ID" => $id_orden
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            $status_actual_orden = $database -> get(    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0",
                                                            "ID" => $orden_bd["STATUS"]
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }
            if($mensaje_error == "")
            {
                if(!$orden_bd)
                {
                    $mensaje_error = "La orden a la que deseas acceder no existe o ha sido eliminada anteriormente";
                    $codigo_error = "INT-001";
                }
                elseif(!$status_actual_orden)
                {
                    $mensaje_error = "No pudimos acceder al status de la orden";
                    $codigo_error = "INT-002";
                }
                elseif(! ($database -> has("TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO", [ "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0", "ID_EMPLEADO" => $USUARIO, "ID_ALMACEN" => $orden_bd["ID_ALMACEN_ORIGEN"] ])) )
                {
                    $mensaje_error = "No tienes permiso de acceder a esta función, ya que no tienes acceso al almacén de la orden. <br> Si deberías tener permiso de acceso, contacta a tu administrador.";
                    $codigo_error = "INT-003";
                }
                elseif($orden_bd["DETALLE_CARGADO"] != 0)
                {
                    $mensaje_error = "El detalle de esta orden ya ha sido cargado previamente, dirígete a otro apartado si cometiste un error y deseas modificar algo.";
                    $codigo_error = "INT-004";
                }
                elseif($status_actual_orden["NOMBRE"] != "CREADA")
                {
                    $mensaje_error = "En el status actual, ya no puedes realizar la carga de productos en la orden";
                    $codigo_error = "INT-005";
                }
            }
            
            if($mensaje_error == "")
            {
                $response = [   "response"=>"success",
                                "message" => "Acceso concedido"
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡Acceso denegado!", 
                                "message"=>"No tienes permiso para estar en esta página.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>"
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."get_permiso_acceso_carga_productos_orden_traslado");

    // =============== GET ALL ORDENES DE TRASLADO ==================
        $router->map( 'GET', "$entidad/ordenes_traslado/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $mensaje_error = "";
            $codigo_error = "";

            //Lectura de parámetros de filtrado
            $busqueda = $_REQUEST["busqueda"];
            $tipo_ordenes = $_REQUEST["tipo_ordenes"];
            $almacen_origen = $_REQUEST["almacen_origen"];
            $almacen_destino = $_REQUEST["almacen_destino"];
            $fecha_incial = $_REQUEST["fecha_inicial"];
            $fecha_final = $_REQUEST["fecha_final"];

            //Lectura de parámetros de límites de paginación (tablas)
            $pagina = $_REQUEST["pagina"];
            $registros_pagina = $_REQUEST["registros_pagina"];

            //Implementación dinámica de condiciones de la consulta
            $where = [
                "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ARCHIVADO" => 0,
                "ORDER" => ["TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID" => "DESC"]
            ];

            if ($almacen_origen != 'null' && $almacen_origen != "")
            {
                $where["ALMACEN_ORIGEN.ID"] = $almacen_origen;
            }
            if ($almacen_destino != 'null' && $almacen_destino != "") {
                $where["ALMACEN_DESTINO.ID"] = $almacen_destino;
            }
            if ($fecha_incial != 'null' && $fecha_incial != "") {
                $where["TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
            }
            if ($fecha_final != 'null' && $fecha_final != "" ) {
                $where["TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
            }
            if ($busqueda != 'null' && $busqueda != "" ) {
                $where["TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.CODIGO_INTERNO[~]"] = $busqueda;
            }

            //Almacenes permitidos para el usuario que accede
            $almacenes = $database->select( "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO",
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.ID_EMPLEADO" => $USUARIO,
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACEN_USUARIO.ARCHIVADO" => 0
                                                ]
            );

            
            if(! (count($almacenes) > 0) )
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No se encontró ningún almacén disponible";
            }

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            $almacenes = array_column($almacenes, 'ID');

            if($tipo_ordenes == "2")
            {
                $where["ALMACEN_ORIGEN.ID"] = $almacenes;
                $where["TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE"] = "CONFIRMADA";
            }
            elseif($tipo_ordenes == "1")
            {
                $where["ALMACEN_DESTINO.ID"] = $almacenes;
                $where["TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE"] = "ENVIADA";
            }
            else
            {
                $where["OR"] = [
                    "ALMACEN_ORIGEN.ID" => $almacenes,
                    "ALMACEN_DESTINO.ID" => $almacenes
                ];
            }


            if ($pagina != 'null' && $registros_pagina != 'null' ) {
                $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
            }

            $data = $database->select( "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO",
                                        [
                                            "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES(ALMACEN_ORIGEN)" => ["ID_ALMACEN_ORIGEN" => "ID"],
                                            "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES(ALMACEN_DESTINO)" => ["ID_ALMACEN_DESTINO" => "ID"],
                                            "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_ENVIO)" => ["USUARIO_ENVIO" => "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_RECEPCION)" => ["USUARIO_RECEPCION" => "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_CREACION)" => ["USUARIO_CREACION" => "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_ACTUALIZACION)" => ["USUARIO_ACTUALIZACION" => "ID"],
                                        ],
                                        [
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.CODIGO_INTERNO",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID_ALMACEN_ORIGEN",
                                            "ALMACEN_ORIGEN.CLAVE(CLAVE_ALMACEN_ORIGEN)",
                                            "ALMACEN_ORIGEN.NOMBRE_ALMACEN(NOMBRE_ALMACEN_ORIGEN)",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID_ALMACEN_DESTINO",
                                            "ALMACEN_DESTINO.CLAVE(CLAVE_ALMACEN_DESTINO)",
                                            "ALMACEN_DESTINO.NOMBRE_ALMACEN(NOMBRE_ALMACEN_DESTINO)",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_ENVIADO",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_RECIBIDO",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_PROGRAMADA_ENVIO",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_ESTIMADA_RECEPCION",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.DETALLE_CARGADO",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.STATUS(ID_STATUS)",
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(NOMBRE_STATUS)",
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.DESCRIPCION(DESCRIPCION_STATUS)",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.COMENTARIOS",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.USUARIO_ENVIO(ID_USUARIO_ENVIO)",
                                            "TBL_USUARIO_ENVIO.NOMBRE(NOMBRE_USUARIO_ENVIO)",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.USUARIO_RECEPCION(ID_USUARIO_RECEPCION)",
                                            "TBL_USUARIO_RECEPCION.NOMBRE(NOMBRE_USUARIO_RECEPCION)",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_CREACION",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_ACTUALIZACION",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.USUARIO_CREACION(ID_USUARIO_CREACION)",
                                            "TBL_USUARIO_CREACION.NOMBRE(NOMBRE_USUARIO_CREACION)",
                                            "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.USUARIO_ACTUALIZACION(ID_USUARIO_ACTUALIZACION)",
                                            "TBL_USUARIO_ACTUALIZACION.NOMBRE(NOMBRE_USUARIO_ACTUALIZACION)",
                                            'TIPO' => Medoo\Medoo::raw('CASE 
                                                                            WHEN ALMACEN_ORIGEN.ID IN (\'' . implode('\',\'', $almacenes) . '\') AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = \'CONFIRMADA\' THEN \'ENVIAR\'
                                                                            WHEN ALMACEN_DESTINO.ID IN (\'' . implode('\',\'', $almacenes) . '\') AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = \'ENVIADA\' THEN \'RECIBIR\'
                                                                            ELSE NULL 
                                                                        END'
                                                                    )
                                        ],
                                        $where

            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            $num_ordenes = count($data);

            if($mensaje_error == "")
            {
                $response = [   "response"=>"success",
                                "data" => $data,
                                "NUM_ORDENES" => $num_ordenes,
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡No se pudieron obtener los datos!", 
                                "message"=>"Hubo un error al intentar obtener los datos.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>",
                                "data" => []
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."get_all_ordenes_traslado");


    // =============== INSERT DETALLE PRODUCTOS ORDEN TRASLADO ==================
        $router->map( 'POST', "$entidad/orden_traslado/cargar_detalle/", function(){
            global $database, $INSTANCIA, $USUARIO;
        
            $id_orden_traslado = $_REQUEST["id_orden_traslado"];
            $productos_orden_traslado = file_get_contents('php://input');
            $productos_orden_traslado = json_decode($productos_orden_traslado, true);
        
            $codigo_error = "";
            $mensaje_error = "";
        
            $orden_bd = $database -> get( "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO",
                                                "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $id_orden_traslado,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            $status_actual_orden = $database -> get("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "NOMBRE",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0",
                                                            "ID" => $orden_bd["STATUS"]
                                                        ]
            );

            /*Se agrega esta variable para poder obtener el almacén de origen anterior y de ese modo prevenir que se
            guarde si proviene de un almacén que no este asociado a la instancia*/
            $almacen_origen_previo = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACENES", "*", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => "0",
                "ID" => $orden_bd["ID_ALMACEN_ORIGEN"]
            ]);

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            if (!$id_orden_traslado || $id_orden_traslado=="") //Manejo en caso de que se vulnere la salida o se mande nada
            {
                $codigo_error = "INT_001";
                $mensaje_error = "No se ha recibido una órden válida, intentas acceder por medios diferentes a los establecidos o se vulneró el sistema. <br> Salga de esta página e inténtelo de nuevo";
            }
            elseif(!$orden_bd)
            {
                $codigo_error = "INT_002";
                $mensaje_error = "La orden no existe o ha sido eliminada. <br> Salga de esta página e inténtelo de nuevo";
            }
            elseif ($orden_bd["DETALLE_CARGADO"] != 0) //Manejo en caso de querer cargar una segunda vez el detalle de la orden
            {
                $codigo_error = "INT_003";
                $mensaje_error = "El acceso a esta página está prohibido, <strong > ya se cargó el detalle antes </strong>. <br> Si se trata de un error contacte al administrador y comente su caso.";
            }
            elseif ($status_actual_orden != "CREADA") //Manejo en caso de querer cargar una segunda vez el detalle de la orden
            {
                $codigo_error = "INT_004";
                $mensaje_error = "El acceso a esta página está prohibido, <strong> el status de la orden no es CREADA </strong>. <br> Si se trata de un error contacte al administrador y comente su caso.";
            }
            //Validación agregada como medida de seguridad para evitar guardar una orden en caso de que provenga de un almacen que no pertenece a la instancia
            elseif(!$orden_bd["ID_ALMACEN_ORIGEN"] || $almacen_origen_previo["ID_INSTANCIA"] != $INSTANCIA)
            {
                $codigo_error = "INT-005";
                $mensaje_error = "Se ha detectado un intento sospechoso, el almacén de origen previo no pertenece a la instancia actual del usuario";
            }
            else
            {
                $respuesta = $database->action(function($database) use ($id_orden_traslado, $productos_orden_traslado, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
                {
                    //Se guarda en BD que el detalle ya está cargado
                    $resultado = $database -> update( "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO",
                                                            [
                                                                "DETALLE_CARGADO" => "1",
                                                            ],
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID" => $id_orden_traslado
                                                            ]
                    );
        
                    if ($database->error()[2]) //Manejo de error por ejecución en BD
                    {
                        $error_info = $database->error();
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
        
                    foreach ($productos_orden_traslado as $producto) 
                    {
                        if ($producto["CANTIDAD"]<=0) //Manejo de error en caso de mandar cantidades negativas (podría permitirse solo si se vulnera de alguna forma en capa de presentación)
                        {
                            $codigo_error = "INT_005";
                            $mensaje_error = "Se ha producido un error por vulneración al sistema o error en captura de datos(negativos), recarga la página y contacta a tu administrador";
                            return false;
                        }
        
                        $resultado = $database -> insert(   "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_ORDEN_TRASLADO" => $id_orden_traslado,
                                                                    "ID_PRODUCTO" => $producto["ID"],
                                                                    "CANTIDAD_PLANIFICADA" => $producto["CANTIDAD"],
                                                                    "USUARIO_CREACION" => $USUARIO,
                                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                                ]
                        );
        
                        if ($database->error()[2]) //Manejo de error en alguna inserción de la carga
                        {
                            $error_info = $database->error();
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }
                    
                    return true;
                }, true);
            }
        
            if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
            {
                $response = ["response"=>"success", "title" => "¡Carga de productos en la órden correctamente!", 
                            "message"=>"Tu orden tuvo una carga de productos totalmente correcta! Puedes revisar tu órden en la opción <strong> Revisar </strong> en la vista del menú principal de ordenes."];
                print_r(json_encode($response));
            }
            else
            {
                $response = ["response"=>"error", "title" => "¡No se pudo cargar el detalle a la orden!", 
                            "message"=>"Hubo un problema interno al intentar cargar el detalle de productos a tu orden de salida.<br> Código de error: <strong>".
                                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                        " <br><strong>Contacte a su administrador y pruebe entrar a esta página desde el menú de ordenes, incluso refrescar su sesión.</strong>"];
                print_r(json_encode($response));
            }
        
        }, $entidad."_insert_detalle_orden_traslado");

    // =============== SERVICIO ESPECIFICO PARA OBTENER PRODUCTOS A TRASLADAR POR ID DE ORDEN (PROCESO DE ENVIO Y RECEPCION) ==================
        $router->map( 'GET', "$entidad/orden_traslado/productos_x_trasladar/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $operacion = $_REQUEST["operacion"];

            $mensaje_error = "";
            $codigo_error = "";
            $id_orden = $_REQUEST["ID_ORDEN"];

            $orden_traslado = $database->get( "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO",
                                                [
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES(ALMACEN_ORIGEN)" => ["ID_ALMACEN_ORIGEN" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES(ALMACEN_DESTINO)" => ["ID_ALMACEN_DESTINO" => "ID"],
                                                    "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_ENVIO)" => ["USUARIO_ENVIO" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_RECEPCION)" => ["USUARIO_RECEPCION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_CREACION)" => ["USUARIO_CREACION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(TBL_USUARIO_ACTUALIZACION)" => ["USUARIO_ACTUALIZACION" => "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.CODIGO_INTERNO",
                                                    "ALMACEN_ORIGEN.CLAVE(CLAVE_ALMACEN_ORIGEN)",
                                                    "ALMACEN_ORIGEN.NOMBRE_ALMACEN(NOMBRE_ALMACEN_ORIGEN)",
                                                    "ALMACEN_DESTINO.CLAVE(CLAVE_ALMACEN_DESTINO)",
                                                    "ALMACEN_DESTINO.NOMBRE_ALMACEN(NOMBRE_ALMACEN_DESTINO)",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_PROGRAMADA_ENVIO",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_ESTIMADA_RECEPCION",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.DETALLE_CARGADO",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(NOMBRE_STATUS)",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.FECHA_CREACION",
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.USUARIO_CREACION(ID_USUARIO_CREACION)",
                                                    "TBL_USUARIO_CREACION.NOMBRE(NOMBRE_USUARIO_CREACION)",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID" => $id_orden,
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO.ARCHIVADO" => 0
                                                ]

            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            if($mensaje_error == "")
            {
                if(!$orden_traslado)
                {
                    $codigo_error = "INT-001";
                    $mensaje_error = "La orden no existe o se ha eliminado previamente";
                }
                else
                {
                    $orden_traslado["PRODUCTOS"] = $database->select( "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                                                        "[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS(TBL_INCIDENCIAS_ENVIO)" => ["ID_INCIDENCIA_ENVIO" => "ID"],
                                                                        "[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS(TBL_INCIDENCIAS_RECEPCION)" => ["ID_INCIDENCIA_RECEPCION" => "ID"],
                                                                        "[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS(TBL_CATALOGO_INCIDENCIA_ENVIO)" => ["TBL_INCIDENCIAS_ENVIO.ID_INCIDENCIA_CATALOGO" => "ID"],
                                                                        "[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS(TBL_CATALOGO_INCIDENCIA_RECEPCION)" => ["TBL_INCIDENCIAS_RECEPCION.ID_INCIDENCIA_CATALOGO" => "ID"],
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID(ID_DETALLE)",

                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_PRODUCTO",
                                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",

                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.CANTIDAD_PLANIFICADA",
                                                                        "CANTIDAD_ENVIADA" => Medoo\Medoo::raw('COALESCE(TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.'.($operacion == 'enviar'? 'CANTIDAD_PLANIFICADA': 'CANTIDAD_ENVIADA').', 0)'),
                                                                        "CANTIDAD_RECIBIDA" => Medoo\Medoo::raw('COALESCE(TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.CANTIDAD_ENVIADA, 0)'),

                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_INCIDENCIA_ENVIO(ID_INCIDENCIA_ENVIO_ORDEN)",
                                                                        "TBL_INCIDENCIAS_ENVIO.ID(ID_INCIDENCIA_ENVIO)",
                                                                        "TBL_CATALOGO_INCIDENCIA_ENVIO.NOMBRE(NOMBRE_INCIDENCIA_ENVIO)",
                                                                        "TBL_INCIDENCIAS_ENVIO.COMENTARIOS(COMENTARIOS_INCIDENCIA_ENVIO)",

                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_INCIDENCIA_RECEPCION(ID_INCIDENCIA_RECEPCION_ORDEN)",
                                                                        "TBL_INCIDENCIAS_RECEPCION.ID(ID_INCIDENCIA_RECEPCION)",
                                                                        "TBL_CATALOGO_INCIDENCIA_RECEPCION.NOMBRE(NOMBRE_INCIDENCIA_RECEPCION)",
                                                                        "TBL_INCIDENCIAS_RECEPCION.COMENTARIOS(COMENTARIOS_INCIDENCIA_RECEPCION)",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_ORDEN_TRASLADO" => $id_orden,
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE.ARCHIVADO" => 0
                                                                    ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                    }
                }
            }
            if($mensaje_error == "")
            {
                //Restricciones según la operación de acceso al servicio
                if($operacion == "recibir")
                {
                    if($orden_traslado["NOMBRE_STATUS"] != "ENVIADA")
                    {
                        $codigo_error = "INT-002";
                        $mensaje_error = "En el status actual, no puedes realizar la entrada de mercancía al almacén de destino, tuvo que hacerse en un paso anterior que no pudiste omitir. <br> Estaremos monitoreando tu actividad.";
                    }
                }
                elseif($operacion == "enviar")
                {
                    if($orden_traslado["NOMBRE_STATUS"] != "CONFIRMADA")
                    {
                        $codigo_error = "INT-003";
                        $mensaje_error = "En el status actual, no puedes realizar el envío (salida de mercancía del almacén de origen), tuvo que hacerse en un paso anterior que no pudiste omitir. <br> Estaremos monitoreando tu actividad.";
                    }
                }
                else
                {
                    if($orden_traslado["NOMBRE_STATUS"] == "CANCELADA")
                    {
                        $codigo_error = "INT-004";
                        $mensaje_error = "Esta orden está cancelada, no debes poder acceder a esta funcionalidad. <br> Estaremos monitoreando tu actividad y la registraremos.";
                    }
                    else
                    {
                        $codigo_error = "INT-005";
                        $mensaje_error = "Operación desconocida <br> Estaremos monitoreando tu actividad.";
                    }
                }
            }
            if($mensaje_error == "")
            {
                $response = [   "response"=>"success",
                                "data" => $orden_traslado
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡No se pudieron obtener los datos!", 
                                "message"=>"Hubo un error al intentar obtener los datos.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>",
                                "data" => []
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."get_orden_traslado_productos_x_salir");

    // =============== SERVICIO ESPECIFICO PARA EJECUTAR ENVÍO DE LA ORDEN DE TRASLADO ==================
        $router->map( 'POST', "$entidad/orden_traslado/ejecutar_envio/", function(){
            global $database, $INSTANCIA, $USUARIO;
        
            $id_orden = $_REQUEST["ID_ORDEN"];
            $productos = file_get_contents('php://input');
            $productos = json_decode($productos, true);
            $productos = $productos["PRODUCTOS"];
        
            $orden_traslado = $database->get(    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", "*",
                                                    [
                                                        "ID" => $id_orden,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
        
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }
            else
            {
                $status_actual_orden = $database -> get(   "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => "0",
                                                                "ID" => $orden_traslado["STATUS"]
                                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                }
                elseif(!$orden_traslado) //Inicia validación de restricciones
                {
                    $codigo_error = "INT-001";
                    $mensaje_error = "La orden de traslado que se intenta enviar no existe";
                }
                else
                {
                    if($orden_traslado["ARCHIVADO"] != "0")
                    {
                        $codigo_error = "INT-002";
                        $mensaje_error = "La orden de traslado fue eliminada";
                    }
                    elseif($orden_traslado["DETALLE_CARGADO"] != "1")
                    {
                        $codigo_error = "INT-003";
                        $mensaje_error = "No has cargado un detalle para tu orden";
                    }
                    elseif($status_actual_orden["NOMBRE"] != "CONFIRMADA")
                    {
                        $codigo_error = "INT-004";
                        $mensaje_error = "El status de esta orden no permite realizar el envío de la mercancía";
                    }
                    else
                    {
                        $respuesta = $database->action(function($database) use ($id_orden, &$productos, &$codigo_error, &$mensaje_error, $INSTANCIA, $orden_traslado, $status_actual_orden, $USUARIO) 
                        {
        
                            $status_obj = $database->get('TBL_KUBOTIX_ORDENES_CATALOGO_STATUS', "*",
                                                                    [
                                                                        'NOMBRE' => "ENVIADA",
                                                                        'TIPO' => "TRASLADO",
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => "0"
                                                                    ]
                            );
        
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
        
                            if (!$status_obj) 
                            {
                                $codigo_error = "INT-005";
                                $mensaje_error ="No tienes un catálogo de status de ordenes cargado previamente, configura uno o contacta a soporte para que precarguen un catálogo de status para ordenes de entrada y/o salida";
                                return false;
                            }

                            //Actualización general de la orden
                            $resultado = $database->update( 'TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO',    
                                                                [
                                                                    'STATUS' => $status_obj["ID"],
                                                                    'FECHA_ENVIADO' => Medoo\Medoo::raw('CURRENT_TIMESTAMP'),
                                                                    'USUARIO_ENVIO' => $USUARIO,
                                                                    'USUARIO_ACTUALIZACION' => $USUARIO
                                                                ],
                                                                [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'ID' => $id_orden
                                                                ]
                            );
        
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
        
                            foreach ($productos as $producto)
                            {
                                if($producto["CANTIDAD_ENVIADA"] < 0)
                                {
                                    $codigo_error = "INT-006";
                                    $mensaje_error = "No puedes ENVIAR cantidades negativas en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]." </strong>, se considera una vulneración e infracción al sistema, esto puede tener repercusiones legales.";
                                    return false;
                                }
        
        
                                $producto_bd = $database->get('TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE', "*",
                                                                    [
                                                                        'ID' => $producto['ID_DETALLE'],
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => "0"
                                                                    ]
                                );
        
                                $error_info = $database->error();
                                if ($error_info[2]) 
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
                                
                                if (!$producto_bd) //Validar existencia del producto en la orden
                                {
                                    $codigo_error = "INT-007";
                                    $mensaje_error = "Este producto: ".$producto["NOMBRE_PRODUCTO"]." NO forma parte de esta orden de venta";
                                    return false;
                                }
        
                                $id_incidencia = null;
                                if($producto["ID_INCIDENCIA_ENVIO"]) //Si se le asignó una incidencia al producto 
                                {
                                    $usuario_bd = $database->get( 'TBL_SUPERADMIN_USUARIOS', "*",
                                                                        [
                                                                            "ID" => $USUARIO
                                                                        ]
                                    );
        
                                    $resultado = $database->insert('TBL_KUBOTIX_ORDENES_INCIDENCIAS',    
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_INCIDENCIA_CATALOGO" => $producto['ID_INCIDENCIA_ENVIO'],
                                                                    "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],
                                                                    "ID_USUARIO_RESPONSABLE" => $USUARIO,
                                                                    "TIPO"=> "TRASLADO_ENVIO",
                                                                    "COMENTARIOS" => ($producto['COMENTARIOS_INCIDENCIA_ENVIO']? $producto['COMENTARIOS_INCIDENCIA_ENVIO'] : null)
                                                                ]
                                    );
        
                                    $error_info = $database->error();
                                    if ($error_info[2]) 
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }
        
                                    $id_incidencia = $database->id();
                                }
        
                                $producto_almacen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN', "*",
                                                                    [
                                                                        'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                                        'ID_ALMACEN' => $orden_traslado['ID_ALMACEN_ORIGEN'],
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => "0"
                                                                    ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2]) 
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
        
                                if(!$producto_almacen) //Valida que la relación del producto con el almacén exista
                                {
                                    $codigo_error = "INT-008";
                                    $mensaje_error = "La relación a la que se intenta dar salida no pudo procesarse o no existe";
                                    return false;
                                }
                                //Actualización de detalle (relacion orden_producto)
                                $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE',    
                                                                    [
                                                                        'ID_INCIDENCIA_ENVIO' => $id_incidencia,
                                                                        'CANTIDAD_ENVIADA' => intval($producto['CANTIDAD_ENVIADA'])
                                                                    ],
                                                                    [
                                                                        'ID' => $producto['ID_DETALLE'],
                                                                        'ID_INSTANCIA' => $INSTANCIA
                                                                    ]
                                );
        
                                $error_info = $database->error();
                                if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
        
        
                                if(intval($producto['CANTIDAD_ENVIADA'] > 0)) //Proceso consecuente de registro de movimientos en la bitácora
                                {
                                    if($producto_almacen["EXISTENCIAS"] < $producto['CANTIDAD_ENVIADA'])
                                    {
                                        $codigo_error = "INT-009";
                                        $mensaje_error = "Las existencias para dar salida son insuficientes en el producto: ".$producto["NOMBRE_PRODUCTO"]."(".$producto["SKU"]."), si físicamente tienes la existencia, verifica con tu jefe.<br>En sistema tienes registradas: ".$producto_almacen["EXISTENCIAS"]." unidades" ;
                                        return false;
                                    }
    
                                    $resumen = "Se han trasladado ".intval($producto['CANTIDAD_ENVIADA'])." unidades del producto ".
                                                $producto["NOMBRE_PRODUCTO"]."(ID: ".$producto["ID_PRODUCTO"]."| SKU: ".$producto["SKU"].
                                                ") a razón de la orden de traslado ".$orden_traslado["CODIGO_INTERNO"].
                                                " identificada únicamente con el ID: ".$orden_traslado["ID"].
                                                " como efecto del proceso de envío (salida) de la orden.";
                                    //Inserción en bitácora
                                    $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_PRODUCTO_ALMACEN" => $producto_almacen["ID"],
                                                                        "TIPO_MOVIMIENTO" => "TRASLADO ENVIO",
                                                                        "EXISTENCIA_ANTERIOR" => $producto_almacen['EXISTENCIAS'],
                                                                        "EXISTENCIA_NUEVA"=> (intval($producto_almacen['EXISTENCIAS']) - intval($producto['CANTIDAD_ENVIADA'])),
                                                                        "CANTIDAD" => intval($producto['CANTIDAD_ENVIADA']),
                                                                        "DESDE" => $orden_traslado["ID_ALMACEN_ORIGEN"],
                                                                        "HACIA" => $orden_traslado["ID_ALMACEN_DESTINO"],
                                                                        "RESUMEN" => $resumen,
                                                                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                                                        "USUARIO_MOVIMIENTO" => $USUARIO
                                                                    ]
                                    );
        
                                    $error_info = $database->error();
                                    if ($error_info[2]) 
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }
        
                                    //Actualización de existencias del producto en el almacén
                                    $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                                        [
                                                                            'EXISTENCIAS[-]' => intval($producto['CANTIDAD_ENVIADA'])
                                                                        ],
                                                                        [
                                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                                            'ID' => $producto_almacen["ID"],
                                                                            'ARCHIVADO' => "0"
                                                                        ]
                                    );
        
                                    $error_info = $database->error();
                                    if ($error_info[2]) 
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }
                                }
        
                            }

                            return true;
                        }, true);
                    }
                }
            }
        
            if(!$mensaje_error)
            {
                $response = [   "response"=>"success", "title" => "¡Operación exitosa!", 
                                "message"=>"Se registró exitosamente el envío de la mercancía perteneciente a la orden de traslado <b>".$orden_traslado["CODIGO_INTERNO"]." </b> el almacén de destino ya puede recibir la mercancía"
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡No se pudieron obtener los datos!", 
                                "message"=>"Hubo un error al intentar registrar el envío de la orden de traslado.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>",
                            ];
            }

            print_r(json_encode($response));
        
        }, $entidad."_ejecutar_envio_orden_traslado");
    // =============== SERVICIO ESPECIFICO PARA EJECUTAR RECEPCIÓN DE LA ORDEN DE TRASLADO ==================
        $router->map( 'POST', "$entidad/orden_traslado/ejecutar_recepcion/", function(){
            global $database, $INSTANCIA, $USUARIO;
        
            $id_orden = $_REQUEST["ID_ORDEN"];
            $productos = file_get_contents('php://input');
            $productos = json_decode($productos, true);
            $productos = $productos["PRODUCTOS"];
        
            $orden_traslado = $database->get(    "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", "*",
                                                    [
                                                        "ID" => $id_orden,
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
        
            $error_info = $database->error();
            if ($error_info[2]) //Obtención de errores por ejecución de consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }
            else
            {
                if(!$orden_traslado) //Inician validaciones por restricciones 
                {
                    $codigo_error = "INT-001";
                    $mensaje_error = "La orden a la que se intenta dar entrada no existe";
                }
                else
                {
                    $status_actual_orden = $database -> get(   "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => "0",
                                                                "ID" => $orden_traslado["STATUS"]
                                                            ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                    }
                    elseif($orden_traslado["ARCHIVADO"] != "0")
                    {
                        $codigo_error = "INT-002";
                        $mensaje_error = "La orden a la que se intenta dar entrada fue eliminada";
                    }
                    elseif($orden_traslado["DETALLE_CARGADO"] != "1")
                    {
                        $codigo_error = "INT-003";
                        $mensaje_error = "No has cargado un detalle para tu orden";
                    }
                    elseif($status_actual_orden["NOMBRE"] != "ENVIADA")
                    {
                        $codigo_error = "INT-004";
                        $mensaje_error = "El status de esta orden no permite realizar el envío de la mercancía";
                    }
                    else
                    {
                        $respuesta = $database->action(function($database) use ($id_orden, &$productos, &$codigo_error, &$mensaje_error, $INSTANCIA, $orden_traslado, $status_actual_orden, $USUARIO) 
                        {
                            $status_obj = $database->get('TBL_KUBOTIX_ORDENES_CATALOGO_STATUS', "*",
                                                                    [
                                                                        'NOMBRE' => "COMPLETADA",
                                                                        'TIPO' => "TRASLADO",
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => "0"
                                                                    ]
                            );
        
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
        
                            if (!$status_obj) 
                            {
                                $codigo_error = "INT-005";
                                $mensaje_error ="No tienes un catálogo de status de ordenes cargado previamente, configura uno o contacta a soporte para que precarguen un catálogo de status para ordenes de entrada y/o salida";
                                return false;
                            }
        
                            //Actualización general de la orden de traslado
                            $resultado = $database->update( 'TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO',    
                                                                [
                                                                    'STATUS' => $status_obj["ID"],
                                                                    'FECHA_RECIBIDO' => Medoo\Medoo::raw('CURRENT_TIMESTAMP'),
                                                                    'USUARIO_RECEPCION' => $USUARIO,
                                                                    'USUARIO_ACTUALIZACION' => $USUARIO
                                                                ],
                                                                [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'ID' => $id_orden
                                                                ]
                            );
        
                            $error_info = $database->error();
                            if ($error_info[2]) //Obtención de errores por ejecución de consulta
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            foreach ($productos as $producto)
                            {
                                if($producto["CANTIDAD_RECIBIDA"] < 0)
                                {
                                    $codigo_error = "INT-006";
                                    $mensaje_error = "No puedes recibir cantidades negativas en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]." </strong>";
                                    return false;
                                }

                                $producto_bd = $database->get('TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE', "*",
                                                                    [
                                                                        'ID' => $producto['ID_DETALLE'],
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => "0"
                                                                    ]
                                );
        
                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
                                
                                if (!$producto_bd) //Validación de existencia del producto en la orden
                                {
                                    $codigo_error = "INT-007";
                                    $mensaje_error = "Este producto: ".$producto["NOMBRE_PRODUCTO"]." NO forma parte de esta orden de compra";
                                    return false;
                                }

                                if(intval($producto["CANTIDAD_RECIBIDA"]) > intval($producto_bd["CANTIDAD_ENVIADA"]))
                                {
                                    $codigo_error = "INT-008";
                                    $mensaje_error = "No puedes recibir cantidades mayores a las enviadas desde el almacén de origen en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]." </strong>";
                                    return false;
                                }
                                
                                
        
                                $id_incidencia = null;
                                if($producto["ID_INCIDENCIA_RECEPCION"])
                                {
                                    $usuario_bd = $database->get( 'TBL_SUPERADMIN_USUARIOS', "*",
                                                                        [
                                                                            "ID" => $USUARIO
                                                                        ]
                                    );
                                    
                                    $resultado = $database->insert( 'TBL_KUBOTIX_ORDENES_INCIDENCIAS',    
                                                                        [
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "ID_INCIDENCIA_CATALOGO" => $producto['ID_INCIDENCIA_RECEPCION'],
                                                                            "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],
                                                                            "ID_USUARIO_RESPONSABLE" => $USUARIO,
                                                                            "TIPO"=> "TRASLADO_RECEPCION",
                                                                            "COMENTARIOS" => ($producto['COMENTARIOS_INCIDENCIA_RECEPCION']? $producto['COMENTARIOS_INCIDENCIA_RECEPCION'] : null)
                                                                        ]
                                    );
        
                                    $error_info = $database->error();
                                    if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }
        
                                    $id_incidencia = $database->id();
                                }
        
                                
                                //Actualización de existencias
                                $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE',    
                                                                    [
                                                                        'ID_INCIDENCIA_RECEPCION' => $id_incidencia,
                                                                        'CANTIDAD_RECIBIDA' => intval($producto['CANTIDAD_RECIBIDA'])
                                                                    ],
                                                                    [
                                                                        'ID' => $producto['ID_DETALLE'],
                                                                        'ID_INSTANCIA' => $INSTANCIA
                                                                    ]
                                );
        
                                $error_info = $database->error();
                                if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
        
                                $producto_almacen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN', "*",
                                                                    [
                                                                        'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                                        'ID_ALMACEN' => $orden_traslado['ID_ALMACEN_DESTINO'],
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => "0"
                                                                    ]
                                );
        
                                $error_info = $database->error();
                                if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
        
                                if(intval($producto['CANTIDAD_RECIBIDA'] > 0))
                                {
                                    $producto_almacen_origen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN', "*",
                                                                    [
                                                                        'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                                        'ID_ALMACEN' => $orden_traslado['ID_ALMACEN_ORIGEN'],
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => "0"
                                                                    ]
                                    );
            
                                    $error_info = $database->error();
                                    if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }
        
                                    if(!$producto_almacen_origen)
                                    {
                                        $codigo_error = "INT-009";
                                        $mensaje_error = "No se pudo rastrear el producto desde el almacén de origen para extraer costo y precio";
                                        return false;
                                    }

                                    if(!$producto_almacen)
                                    {
                                        $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                        "ID_ALMACEN" => $orden_traslado['ID_ALMACEN_DESTINO'],
                                                                        "EXISTENCIAS" => "0",
                                                                        "PRECIO_VENTA"=> floatval($producto_almacen_origen['PRECIO_VENTA']),
                                                                        "COSTO_COMPRA" => floatval($producto_almacen_origen['COSTO_COMPRA']),
                                                                        "USUARIO_CREACION" => $USUARIO,
                                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                                    ]
                                        );
        
                                        $error_info = $database->error();
                                        if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                        {
                                            $codigo_error = $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            return false;
                                        }
        
                                        $producto_almacen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN', "*",
                                                                            [
                                                                                'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                                                'ID_ALMACEN' => $orden_traslado['ID_ALMACEN_DESTINO'],
                                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                                'ARCHIVADO' => "0"
                                                                            ]
                                        );
        
                                        $error_info = $database->error();
                                        if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                        {
                                            $codigo_error = $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            return false;
                                        }
        
                                        if(!$producto_almacen)
                                        {
                                            $codigo_error = "INT-010";
                                            $mensaje_error = "La relación del producto con el almacén a la que se intenta dar entrada no pudo procesarse";
                                            return false;
                                        }
                                    }
        
                                    $resumen = "Se han trasladado ".intval($producto['CANTIDAD_RECIBIDA'])." unidades del producto ".
                                                $producto["NOMBRE_PRODUCTO"]."(ID: ".$producto["ID_PRODUCTO"]."| SKU: ".$producto["SKU"].
                                                ") a razón de la orden de traslado ".$orden_traslado["CODIGO_INTERNO"].
                                                " identificada únicamente con el ID: ".$orden_traslado["ID"].
                                                " como efecto del proceso de recepción (entrada) de la orden al almacén de destino.";

                                    //Inserción en bitácora
                                    $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_PRODUCTO_ALMACEN" => $producto_almacen["ID"],
                                                                        "TIPO_MOVIMIENTO" => "TRASLADO RECEPCION",
                                                                        "EXISTENCIA_ANTERIOR" => $producto_almacen['EXISTENCIAS'],
                                                                        "EXISTENCIA_NUEVA"=> (intval($producto_almacen['EXISTENCIAS']) + intval($producto['CANTIDAD_RECIBIDA'])),
                                                                        "CANTIDAD" => intval($producto['CANTIDAD_RECIBIDA']),
                                                                        "DESDE" => $orden_traslado["ID_ALMACEN_ORIGEN"],
                                                                        "HACIA" => $orden_traslado["ID_ALMACEN_DESTINO"],
                                                                        "RESUMEN" => $resumen,
                                                                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                                                        "USUARIO_MOVIMIENTO" => $USUARIO
                                                                    ]
                                    );
        
                                    $error_info = $database->error();
                                    if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }
        
                                    $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                                        [
                                                                            'EXISTENCIAS[+]' => intval($producto['CANTIDAD_RECIBIDA']),
                                                                        ],
                                                                        [
                                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                                            'ID' => $producto_almacen["ID"],
                                                                            'ARCHIVADO' => "0"
                                                                        ]
                                    );
        
                                    $error_info = $database->error();
                                    if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }
                                }
        
                            }
        
                            return true;
                        }, true);
                    }
                }
            }
        
            if(!$mensaje_error)
            {
                $response = [   "response"=>"success", "title" => "¡Operación exitosa!", 
                                "message"=>"Se registró exitosamente la recepción de la mercancía perteneciente a la orden de traslado <b>".$orden_traslado["CODIGO_INTERNO"].
                                            " </b> <br> El ciclo de vida de la orden de traslado ha terminado"
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡Error en la operación!", 
                                "message"=>"Hubo un error al intentar registrar la recepción de la orden de traslado.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>",
                            ];
            }
        
            print_r(json_encode($response));
        
        }, $entidad."_ejecutar_rececpion_orden_traslado");
    
    // =============== CANCELAR ORDEN DE TRASLADO ==================
        $router->map( 'PUT', "$entidad/orden_traslado/cancelar/", function(){
            global $database, $INSTANCIA, $USUARIO;

            $mensaje_error = "";
            $codigo_error = "";
            $id_orden = $_REQUEST["ID_ORDEN"];

            $orden_bd = $database -> get(   "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0",
                                                "ID" => $id_orden
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            $status_actual_orden = $database -> get(    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => "0",
                                                                "ID" => $orden_bd["STATUS"]
                                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
            }

            if($mensaje_error == "") //Validación de restricciones para cancelar la orden
            {
                if(!$orden_bd)
                {
                    $mensaje_error = "La cuenta que intentas actualizar no existe o ha sido eliminada anteriormente";
                    $codigo_error = "INT-001";
                }
                elseif(!$status_actual_orden)
                {
                    $mensaje_error = "Imposible encontrar el status actual de la orden";
                    $codigo_error = "INT-002";
                }
                elseif($status_actual_orden["NOMBRE"] == "COMPLETADA")
                {
                    $mensaje_error = "La orden ha culminado su lapso de vida, no se puede realizar ningún cambio";
                    $codigo_error = "INT-003";
                }
                elseif($status_actual_orden["NOMBRE"] == "CANCELADA")
                {
                    $mensaje_error = "Esta orden ya se canceló anteriormente";
                    $codigo_error = "INT-004";
                }
                else
                {
                    $respuesta = $database->action(function($database) use ($orden_bd, &$codigo_error, &$mensaje_error, $status_actual_orden, $INSTANCIA, $USUARIO) 
                    {
                        $id_status_cancelada = $database -> get( "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "ID",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "TIPO" => "TRASLADO",
                                                                        "ARCHIVADO" => "0",
                                                                        "NOMBRE" => "CANCELADA"
                                                                    ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        if(!$id_status_cancelada)
                        {
                            $codigo_error = "INT-005";
                            $mensaje_error = "No logramos obtener el catálogo de status de las órdenes, contacta a tu administrador para que solicite un catálogo de status de ordenes de traslado";
                            return false;
                        }
                        else
                        {
                            $resultado = $database -> update(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO", 
                                                                [
                                                                    "STATUS" => $id_status_cancelada,
                                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                                ],
                                                                [
                                                                    "ID" => $orden_bd["ID"],
                                                                    "ID_INSTANCIA" => $INSTANCIA
                                                                ]
                            );
                
                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            if($status_actual_orden["NOMBRE"] == "ENVIADA")
                            {
                                $productos = $database -> select(  "TBL_KUBOTIX_INVENTARIO_ORDEN_TRASLADO_DETALLE", "*",
                                                                    [
                                                                        "ID_ORDEN_TRASLADO" => $orden_bd["ID"],
                                                                        "ID_INSTANCIA" => $INSTANCIA
                                                                    ]
                                );
                    
                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }

                                foreach($productos as $producto)
                                {
                                    $producto_bd = $database->get( "TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "*",
                                                                        [
                                                                            "ID" => $producto["ID_PRODUCTO"],
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "ARCHIVADO" => "0"
                                                                        ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2])
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }

                                    if(!$producto_bd)
                                    {
                                        $codigo_error = "INT-006";
                                        $mensaje_error = "Uno de los productos fue eliminado, el proceso de cancelación no se podrá realizar y deberá realizarse la devolución de productos de forma manual. <br> Contacta a tu adminsitrador o jefe ";
                                        return false;
                                    }

                                    $producto_almacen = $database->get( "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", "*",
                                                                            [
                                                                                "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                                "ID_ALMACEN" => $orden_bd['ID_ALMACEN_ORIGEN'],
                                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                                "ARCHIVADO" => "0"
                                                                            ]
                                    );

                                    $error_info = $database->error();
                                    if ($error_info[2])
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }

                                    $mensaje_adicional = "";
                                    if(!$producto_almacen)
                                    {
                                        $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                        "ID_ALMACEN" => $orden_bd['ID_ALMACEN_ORIGEN'],
                                                                        "EXISTENCIAS" => "0",
                                                                        "PRECIO_VENTA"=> "0",
                                                                        "COSTO_COMPRA" => "0",
                                                                        "USUARIO_CREACION" => $USUARIO,
                                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                                    ]
                                        );
        
                                        $error_info = $database->error();
                                        if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                        {
                                            $codigo_error = $error_info[1];
                                            $mensaje_error = $error_info[2];
                                            return false;
                                        }
        
                                        $producto_almacen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN', "*",
                                                                            [
                                                                                "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                                "ID_ALMACEN" => $orden_bd['ID_ALMACEN_ORIGEN'],
                                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                                "ARCHIVADO" => "0"
                                                                            ]
                                        );

                                        $mensaje_adicional = "La relación de producto y almacén debía existir y tuvo que crearse porque al retorno de la mercancía, ya no existía";
                                    }

                                    $resumen = "Se han trasladado (por concepto de devolución) ".intval($producto['CANTIDAD_ENVIADA'])." unidades del producto ".
                                                $producto_bd["NOMBRE_PRODUCTO"]."(ID: ".$producto_bd["ID"]."| SKU: ".$producto_bd["SKU"].
                                                ") a razón de la CANCELACIÓN de la orden de traslado ".$orden_bd["CODIGO_INTERNO"].
                                                " identificada únicamente con el ID: ".$orden_bd["ID"].
                                                " como efecto del proceso de cancelación de la orden.";

                                    //Inserción en bitácora
                                    $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_PRODUCTO_ALMACEN" => $producto_almacen["ID"],
                                                                        "TIPO_MOVIMIENTO" => "TRASLADO DEVOLUCION",
                                                                        "EXISTENCIA_ANTERIOR" => $producto_almacen['EXISTENCIAS'],
                                                                        "EXISTENCIA_NUEVA"=> (intval($producto_almacen['EXISTENCIAS']) + intval($producto['CANTIDAD_ENVIADA'])),
                                                                        "CANTIDAD" => intval($producto['CANTIDAD_ENVIADA']),
                                                                        "HACIA" => $orden_bd["ID_ALMACEN_ORIGEN"],
                                                                        "RESUMEN" => $resumen,
                                                                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                                                        "USUARIO_MOVIMIENTO" => $USUARIO
                                                                    ]
                                    );
        
                                    $error_info = $database->error();
                                    if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }

                                    $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                                        [
                                                                            'EXISTENCIAS[+]' => intval($producto['CANTIDAD_ENVIADA']),
                                                                        ],
                                                                        [
                                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                                            'ID' => $producto_almacen["ID"],
                                                                            'ARCHIVADO' => "0"
                                                                        ]
                                    );
        
                                    $error_info = $database->error();
                                    if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                    {
                                        $codigo_error = $error_info[1];
                                        $mensaje_error = $error_info[2];
                                        return false;
                                    }


                                }
                            }
                        }

                        return true;
                    }, true);
        
                }
            }
            
            if($mensaje_error == "")
            {
                $response = [   "response"=>"success", "title" => "¡Se ha confirmado exitosamente la orden de traslado \n".$orden_bd["CODIGO_INTERNO"]."!",
                                "message" => "La orden ha quedado actualizada. Se confirmó correctamente y se han desbloqueado las acciones posibles en la orden"
                            ];
            }
            else
            {
                $response = [   "response"=>"error", "title" => "¡Error al intentar confirmar la orden de traslado!", 
                                "message"=>"Hubo un problema interno al intentar confirmar la orden de traslado.<br> Código de error: <strong>".
                                            $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                            " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar refrescar los datos nuevos.</strong>",
                            ];
            }

            print_r(json_encode($response));

        }, $entidad."update_orden_traslado_cancelar");
// =============== GET ALL ORDENES ENTRADA (Confirmadas) ==================
$router->map( 'GET', "$entidad/ordenes/entrada/", function(){
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $proveedor = $_REQUEST["proveedor"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => "0",
        "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE" => "CONFIRMADA",
        "ORDER" => ["ID" => "DESC"]
    ];

    if ($proveedor != 'null' && $proveedor != '') {
        $where["TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID"] = $proveedor;
    }
    if ($almacen != 'null' && $almacen != '') {
        $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $almacen;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION[<=]"] = $fecha_final." 23:59:59";
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $ordenes_entrada = $database->select(   "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA", 
                                                [
                                                    "[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["ID_PROVEEDOR" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN_ENTRADA" => "ID"],
                                                    "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID(ID)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO(CODIGO)",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID(ID_PROVEEDOR)",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION(CREADO)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_SOLICITUD(SOLICITADO)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_PROGRAMADA_RECEPCION(PROGRAMADO_RECIBIDO)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_RECIBIDO(RECIBIDO)",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID(ID_STATUS)",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.TIPO_INTENCION_PAGO",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.COMENTARIOS"
                                                ],
                                                $where
    );

    $num_ordenes = count($ordenes_entrada); //Obtener total de registros (usado en paginaciones)

    if ($database->error()[2]) //Manejo de errores por ejecución de la consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $ordenes_entrada;
        $response["NUM_ORDENES"] = $num_ordenes;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."_get_all_ordenes_entradas");

// =============== GET ALL ORDENES SALIDA ==================
$router->map( 'GET', "$entidad/ordenes/salida/", function(){
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => "0",
        "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE" => "CONFIRMADA",
        "ORDER" => [ "ID" => "DESC"]
    ];

    if ($cliente != 'null' && $cliente != '') {
        $where["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"] = $cliente;
    }
    if ($almacen != 'null' && $almacen != '') {
        $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $almacen;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION[<=]"] = $fecha_final." 23:59:59";
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $ordenes_salida = $database->select(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", 
                                                [
                                                    "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN_SALIDA" => "ID"],
                                                    "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID(ID)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO(CODIGO)",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION(CREADO)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_PROGRAMADA_ENVIO(PROGRAMADO)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA(ESTIMADO_LLEGADA)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_RECEPCION(RECIBIDO)",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID(ID_STATUS)",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.TIPO_INTENCION_PAGO",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.COMENTARIOS"
                                                ],
                                                $where
    );
    // Añade un nuevo campo a cada orden para identificar si existen salidas de mercancía (envío parcial de mercancía)
    foreach ($ordenes_salida as &$orden_salida)
    {
        $orden_salida["ENVIO_PARCIAL"] = $database->has(
            "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
            [
                "ID_ORDEN_SALIDA" => $orden_salida["ID"],
                "TIPO_MOVIMIENTO" => "SALIDA",
                "CANTIDAD[>]" => 0,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => "0"
            ]
        );
    }

    $num_ordenes = count($ordenes_salida); //Obtener total de registros (usado en paginaciones)

    if ($database->error()[2]) //Manejo de errores por ejecución de la consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $ordenes_salida;
        $response["NUM_ORDENES"] = $num_ordenes;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."_get_all_ordenes_salidas");

// ==================== GET ORDENES DE SALIDA BY PRODUCTO  =====================

    $router->map('GET', "$entidad/producto/ordenes_salida/", function () {
        global $database, $INSTANCIA;
    
        //Lectura de parámetros de filtrado
        $id_producto = $_REQUEST["id_producto"];     
        $id_cliente = $_REQUEST["id_cliente"];       
        $registros_pagina = $_REQUEST["registros_pagina"];
        $pagina = $_REQUEST["pagina"];
        
        $limit = "";
        if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
            $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
        }

        if($id_cliente && $id_cliente != 'null' && $id_cliente != 'null' ) {
            $where .= " AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = " . $database->quote($id_cliente);
        }

        $bitacora_producto = $database -> query("
                                                SELECT
                                                    ID,
                                                    ID_ORDEN_SALIDA,
                                                    ID_PRODUCTO,
                                                    CANTIDAD_SOLICITADA,
                                                    (CANTIDAD_ENVIADA - DEVUELTOS) AS CANTIDAD_ENVIADA,
                                                    CODIGO_INTERNO,
                                                    FECHA_ELABORACION,
                                                    CLIENTE,
                                                    SUCURSAL,
                                                    COBRADOS
                                                FROM
                                                    (SELECT        
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA,
                                                    COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) AS CANTIDAD_ENVIADA,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION,
                                                    TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS CLIENTE,
                                                    TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN AS SUCURSAL,
                                                    COALESCE((SELECT SUM(PIEZAS_COBRADAS)
                                                            FROM TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                                            WHERE ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA
                                                                AND ID_PRODUCTO_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID), 0) AS COBRADOS,
                                                    COALESCE((SELECT SUM(CANTIDAD_DEVUELTA)
                                                            FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                            WHERE ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                            AND ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA
                                                            AND ID_PRODUCTO = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO), 0) AS DEVUELTOS
                                                FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                                INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA =  TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                LEFT JOIN TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                LEFT JOIN TBL_KUBOTIX_INVENTARIO_ALMACENES ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA = TBL_KUBOTIX_INVENTARIO_ALMACENES.ID
                                                INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = " . $database->quote($id_producto) . "
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " 
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                                    " . $where . "     
                                                    ORDER BY TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID DESC                                                                                               
                                                    " . $limit . ") AS TABLA_1
        ")->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
        if (!$mensaje_error) 
        {
            $response["response"] = "success";
            $response["data"] = $bitacora_producto;
            $response["num_registros"] = count($bitacora_producto);
        }
        else {
            $response["response"] = "error";
            $response["title"] = "Error al obtener la información del producto";
            $response["message"] = ["No se pudieron encontrar los movimientos en bitacora este producto: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
        }

        print_r(json_encode($response));
        
    }, $entidad . "get_producto_ordenes_salida");

//GET ALL CARACTERISTICAS 
$router->map( 'GET', "$entidad/caracteristicas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ARCHIVADO" => "0",
        "ORDER" => ["TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID" => "DESC"]
    ];

    
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_caracteristicas = $database->select(  "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS","*",$where);

    $num_cuentas = count($lista_caracteristicas);
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_caracteristicas;
        $response["NUM_CARACTERISTICAS"] = $num_cuentas;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_caracteristicas");

//INSERT CARACTERISTICAS
$router->map( 'POST', "$entidad/caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $caracteristica = file_get_contents('php://input');
    $caracteristica = json_decode($caracteristica, true);

    $id_caracteristica = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($caracteristica, &$id_caracteristica, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $resultado = $database -> insert(   "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "CARACTERISTICA" => $caracteristica["CARACTERISTICA"],
                                                    "DESCRIPCION" => $caracteristica["DESCRIPCION"],
                                                    "USUARIO_CREACION" => $USUARIO,
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $id_caracteristica = $database -> id();
        
        return true;
    }, true);
    

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Característica creada correctamente!", 
                    "message"=>"Tu característica fue creada exitosamente con el ID <br><strong>".$id_caracteristica."</strong>"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos crear el característica!", 
                    "message"=>"Hubo un problema interno al intentar crear característica.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_caracteristica");

//UPDATE CARACTERISTICA BY ID
$router->map( 'PUT', "$entidad/caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $caracteristica = file_get_contents('php://input');
    $caracteristica = json_decode($caracteristica, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_INVENTARIO_CARATERISTICAS", ["ID" => $caracteristica["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "La característica con ID: " . $caracteristica["ID"] . " no existe o ha sido eliminada anteriormente.";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($caracteristica, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
        {
            $resultado = $database -> update(   "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS",
                                                    [
                                                        "CARACTERISTICA" => $caracteristica["CARACTERISTICA"],
                                                        "DESCRIPCION" => $caracteristica["DESCRIPCION"],
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID" => $caracteristica["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            return true;
        }, true);
    }
   
    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "Característica actualizada correctamente!", 
                    "message"=>"La característica fue actualizada exitosamente."];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la característica!", 
                    "message"=>"Hubo un problema interno al intentar actualizar la característica.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }

    print_r(json_encode($response));

}, $entidad."_update_caracteristica");

//DELETE LÓGICO CARACTERISTICA 
$router->map('DELETE', "$entidad/caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        //Se borra cambiando el campo archivado a 1, no físicamente
        $resultado = $database -> update( "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS",
                                            [
                                                "ARCHIVADO" => "1",
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                'ID' => $_REQUEST['ID']
                                            ]
        );

        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);
    

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response = ["response"=>"success", "title" => "Característica eliminado correctamente!", 
                    "message"=>"La característica fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos eliminar la característica!", 
                    "message"=>"Hubo un problema interno al intentar eliminar la característica.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_delete_característica_by_id");

// ================ GET ALL CATEGORIAS ================= 
$router->map( 'GET', "$entidad/all_caracteristicas/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $select = "*";

    $from = "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS";

    $where = [
                "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID_INSTANCIA" => $INSTANCIA, 
                "TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ARCHIVADO" => 0
            ];
    $where["ORDER"] = ["TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID" => "DESC"];

    $results = $database->select($from, $select, $where);
    $total = $database->count($from, $select ,$where);

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."get_all_caracteristicas");

// =============== GET DEVOLUCIONES BY ORDEN DE SALIDA ==================
$router->map( 'GET', "$entidad/ordenes/salida/devoluciones/", function(){
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_INSTANCIA" => $INSTANCIA,
        "ORDER" => Medoo\Medoo::raw("FIELD(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS, 'CREADA', 'INGRESADA', 'DEVUELTA', 'CANCELADA'), TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_CREACION DESC"),
    ];


    if ($cliente != 'null') {
        $where["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"] = $cliente;
    }
    if ($almacen != 'null') {
        $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $almacen;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION[<=]"] = $fecha_final." 23:59:59";
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $ordenes_salida = $database->select(   "TBL_KUBOTIX_VENTAS_DEVOLUCIONES", 
                                                [
                                                    "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["ID_ORDEN_SALIDA" => "ID"],
                                                    "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA" => "ID"],
                                                    "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS" => "ID"]
                                                ],
                                                [
                                                    "FOLIO_DEVOLUCION" => Medoo\Medoo::raw('DISTINCT (TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FOLIO_DEVOLUCION)'),
                                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS(STATUS_DEVOLUCION)",
                                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_ENTRADA(ENTRADA)",
                                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO(CODIGO)",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION(CREADO)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_PROGRAMADA_ENVIO(PROGRAMADO)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA(ESTIMADO_LLEGADA)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_RECEPCION(RECIBIDO)",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID(ID_STATUS)",
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.TIPO_INTENCION_PAGO",
                                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.COMENTARIOS"
                                                ],
                                                $where 
    );
    $response["last"] = $database->last();
    

    foreach($ordenes_salida as $key => $orden){
        $ordenes_salida[$key]["POR_DEVOLVER"] = $database->query("SELECT FOLIO_DEVOLUCION, SUM(CANTIDAD_POR_DEVOLVER) AS TOTAL_CANTIDAD_POR_DEVOLVER
                                                                        FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                                        WHERE ID_INSTANCIA = :instancia AND FOLIO_DEVOLUCION = :folio AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS = 'CREADA'
                                                                        GROUP BY FOLIO_DEVOLUCION;", [
                                                                            ":instancia" => $INSTANCIA,
                                                                            ":folio" => $orden["FOLIO_DEVOLUCION"],                                                                            
                                                                ])->fetchAll();
    }

    $num_ordenes = count($ordenes_salida); //Obtener total de registros (usado en paginaciones)

    if ($database->error()[2]) //Manejo de errores por ejecución de la consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $ordenes_salida;        
        $response["NUM_ORDENES"] = $num_ordenes;                
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];        
    }
    
    print_r(json_encode($response));

}, $entidad."_get_all_ordenes_salidas_devoluciones");

// =============== GET FOLIOS DE DEVOLUCIÓN BY ORDEN DE SALIDA ==================
$router->map( 'GET', "$entidad/ordenes/salida/devoluciones/folios/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $id_orden_salida = $_REQUEST["id"];
    

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA" => $id_orden_salida, 
        "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS" => "CREADA"       
    ];


    $folios_devolucion = $database->select(   "TBL_KUBOTIX_VENTAS_DEVOLUCIONES", 
                                                [
                                                    "[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
                                                ],
                                                [
                                                    "FOLIO_DEVOLUCION" => Medoo\Medoo::raw('DISTINCT (TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FOLIO_DEVOLUCION)'), 
                                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_CREACION",
                                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE"                                         
                                                ],
                                                $where
    );
    foreach($folios_devolucion as $key => $folio){
        $folios_devolucion[$key]["POR_DEVOLVER"] = $database->query("SELECT FOLIO_DEVOLUCION, SUM(CANTIDAD_POR_DEVOLVER) AS TOTAL_CANTIDAD_POR_DEVOLVER
                                                                        FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                                        WHERE ID_INSTANCIA = :instancia AND FOLIO_DEVOLUCION = :id_folio AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS = 'CREADA'
                                                                        GROUP BY FOLIO_DEVOLUCION;", [
                                                                            ":instancia" => $INSTANCIA,
                                                                            ":id_folio" => $folio["FOLIO_DEVOLUCION"],                                                                            
                                                                ])->fetchAll();
    }

    $num_ordenes = count($folios_devolucion); //Obtener total de registros (usado en paginaciones)

    if ($database->error()[2]) //Manejo de errores por ejecución de la consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $folios_devolucion;
        $response["NUM_ORDENES"] = $num_ordenes;      
        $response["last"] = $database->last();  
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."_get_all_ordenes_salidas_devoluciones_folios");

// =============== GET SINGLE FOLIO DEVOLUCION (USO ESPECIFICO PARA VALIDAR DEVOLUCION)==================
$router->map( 'GET', "$entidad/devolucion/entrada/validar_dar_entrada/", function(){
    global $database, $INSTANCIA;

    $orden = $database->get(   "TBL_KUBOTIX_VENTAS_DEVOLUCIONES", 
                                [
                                    "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["ID_ORDEN_SALIDA" => "ID"],
                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA" => "ID"],
                                    "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE" => "ID"],
                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                    "[><]TBL_KUBOTIX_ORDENES_INCIDENCIAS" => ["MOTIVO" => "ID"],
                                    "[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS" => ["TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID_INCIDENCIA_CATALOGO" => "ID"],
                                ],
                                [
                                    "FOLIO_DEVOLUCION" => Medoo\Medoo::raw('DISTINCT (TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FOLIO_DEVOLUCION)'),
                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA",
                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS(STATUS_DEVOLUCION)",
                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_CREACION(FECHA_DEVOLUCION)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO(FOLIO_ORDEN)",                                    
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA",                                    
                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",

                                ],
                                [
                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA" => $_REQUEST["id_orden"],
                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FOLIO_DEVOLUCION" => $_REQUEST["folio"],
                                    "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_INSTANCIA" => $INSTANCIA
                                ]
    );

    $error_info = $database->error();
    if ($error_info[2]) //Obtención de errores por ejecución de consulta
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$orden) //Manejo de error si el intento es con una orden eliminada
    {
        $codigo_error = "INT_001";
        $mensaje_error = "Este folio de devolución no existe, probablemente hubo pérdida de datos";
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $orden;        
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."_get_single_devolucion_and_validar_dar_entrada");

// ================== GET DETALLE DE DEVOLUCIÓN PARA DARLE SALIDA A LA MERCANCÍA ========
$router->map( 'GET', "$entidad/orden/devolucion/detalle/productos_x_entrar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST["id_orden"];
    $folio = $_REQUEST["folio"];

    $respuesta = $database->action(function($database) use ($id_orden, $folio,&$orden, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $validar = $database->query("SELECT 
                                            CASE
                                                WHEN (SUM(CANTIDAD_ENVIADA) - IFNULL(CANTIDAD_DEVUELTA,0) - IFNULL(PIEZAS_COBRADAS ,0 ) ) > 0 THEN true
                                                ELSE false
                                            END AS `EXIS_POR_PAGAR`
                                    FROM 
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                    LEFT JOIN (
                                                SELECT 
                                                    ID_ORDEN_SALIDA, 
                                                    COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                FROM 
                                                    TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                WHERE 
                                                    STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                GROUP BY 
                                                    ID_ORDEN_SALIDA
                                            ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                            ON 
                                                TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA 
                                    LEFT JOIN (
                                                SELECT 
                                                    ID_ORDEN_SALIDA,
                                                    COALESCE(SUM(PIEZAS_COBRADAS), 0) AS PIEZAS_COBRADAS
                                                FROM 
                                                    TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                                GROUP BY 
                                                    ID_ORDEN_SALIDA
                                            ) TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                            ON 
                                                TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA 
                                    WHERE 
                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA =" . $database->quote($id_orden) . "
                                    "
        )->fetchAll( PDO::FETCH_ASSOC );

        $error_info = $database->error();
        if ($error_info[2]) //Obtención de errores por ejecución de consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $validar = $validar[0]["EXIS_POR_PAGAR"];
        if($validar == "0")
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La orden de venta ya no tiene productos por devolver te recomendamos cancelarla.";
            return false;
        }

        $orden = $database->select(   "TBL_KUBOTIX_VENTAS_DEVOLUCIONES", 
                                        [
                                            "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["ID_ORDEN_SALIDA" => "ID"],
                                            "[><]TBL_KUBOTIX_ORDENES_INCIDENCIAS" => ["MOTIVO" => "ID"],                                    
                                            "[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS" => ["TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID_INCIDENCIA_CATALOGO" => "ID"],
                                            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => [  "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "ID_PRODUCTO", 
                                                                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA" => "ID_ALMACEN"
                                                                                            ]
                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID",
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA",
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO",  
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.NOMBRE(MOTIVO_DEVOLUCION)",                                        
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.COMENTARIOS",
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_POR_DEVOLVER",                     
                                            "CANTIDAD_DEVUELTA" => Medoo\Medoo::raw('COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_POR_DEVOLVER, 0)'),                                                                                 
                                            
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA(COSTO_INDIVIDUAL)",
                                            
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.MOTIVO",

                                            "ID_INCIDENCIA" => Medoo\Medoo::raw('COALESCE(NULL)')
                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA" => $id_orden,
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FOLIO_DEVOLUCION" => $folio,
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS" => "CREADA"                                        
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Obtención de errores por ejecución de consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $orden;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡No logramos obtener el detalle de la devolución!";
        $response["message"] = "Hubo un problema interno al intentar obtener el detalle de la devolución.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador o soporte y envíe una captura del error.</strong>";
    }

    print_r(json_encode($response));

}, $entidad."_get_detalles_devolucion_productos_x_entrar");

// =============== GET ALL CATALOGO INCIDENCIAS ==================
$router->map( 'GET', "$entidad/catalogo_incidencias_devoluciones/", function(){
    global $database, $INSTANCIA;

    $catalogo_incidencias = $database->select(   "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS", "*",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0",
                                                        "TIPO" => "DEVOLUCION_CLIENTE",
                                                        'ORDER' => ['ID' => 'ASC',]
                                                    ]
    );        

    if ($database->error()[2])
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $catalogo_incidencias;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_catalogo_incidencias_devoluciones");

// ======================= SERVICIO DE SALIDA DE MERCANCÍA ======================
$router->map( 'POST', "$entidad/orden/devolucion/entrada_inventario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST["id_orden"];
    $folio = $_REQUEST["folio"];
    $almacen = $_REQUEST["id_almacen"];
    $productos_entrada = file_get_contents('php://input');
    $productos_entrada = json_decode($productos_entrada, true);    
    $productos_entrada = $productos_entrada["PRODUCTOS"];

    $orden_salida = $database->get(    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", "*",
                                            [
                                                "ID" => $id_orden,
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
    );    

    $error_info = $database->error();

    if ($error_info[2]) 
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    else
    {
        if(!$orden_salida )
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La orden a la que se intenta realizar una devolución no existe";
        }
        else
        {
            if($orden_salida ["ARCHIVADO"] != "0")
            {
                $codigo_error = "INT-002";
                $mensaje_error = "La orden a la que se intenta realizar una devolución fue eliminada";
            }
            else
            {
                $respuesta = $database->action(function($database) use ($id_orden, $folio, $almacen, $productos_entrada, &$codigo_error, &$mensaje_error, $INSTANCIA, $orden_salida, $USUARIO) 
                {
                    foreach($productos_entrada as $producto){      
                        $producto_bd = $database -> query("    SELECT                                                           
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO,
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INCIDENCIA,
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA,
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA,
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO,
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL,
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO,
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL,
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO,
                                                                COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COBRADOS, 0) CANTIDAD_COBRADA,
                                                                COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.DEVUELTOS, 0) CANTIDAD_DEVUELTA

                                                                FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE

                                                                LEFT JOIN (
                                                                    SELECT ID_PRODUCTO_SALIDA, ID_ORDEN_SALIDA, COALESCE(SUM(PIEZAS_COBRADAS), 0) as COBRADOS
                                                                    FROM TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                                                    WHERE ARCHIVADO = 0
                                                                    GROUP BY ID_PRODUCTO_SALIDA, ID_ORDEN_SALIDA
                                                                ) TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE 
                                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA 
                                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_ORDEN_SALIDA                                                  
                                                                
                                                                LEFT JOIN (
                                                                        SELECT ID_PRODUCTO, ID_ORDEN_SALIDA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as DEVUELTOS
                                                                        FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                                        WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                                        GROUP BY 
                                                                        ID_PRODUCTO, ID_ORDEN_SALIDA
                                                                )TBL_KUBOTIX_VENTAS_DEVOLUCIONES 
                                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO 
                                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA
                                                                
                                                                WHERE
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = '0'
                                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = ".$database->quote($id_orden)."
                                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = ".$database->quote($producto["ID_PRODUCTO"]).";
                        ")->fetchAll(PDO::FETCH_ASSOC);

                        $producto_bd = $producto_bd[0];

                        if (!$producto_bd)
                        {
                            $codigo_error = "INT-010";
                            $mensaje_error = "Detalle de producto no encontrado";
                            return false;
                        }
                        if( ( intval($producto_bd["CANTIDAD_ENVIADA"]) - intval($producto_bd["CANTIDAD_COBRADA"]) - intval($producto_bd["CANTIDAD_DEVUELTA"]) ) < intval($producto["CANTIDAD_DEVUELTA"]))
                        {
                            $codigo_error = "INT-009";
                            $mensaje_error = "Se están intentando cobrar más unidades de las permitidas (se permiten la cantidad enviada menos las devoluciones 
                                                y restando las piezas ya cobradas del producto con nombre: <b>" . $producto["NOMBRE_PRODUCTO"] ."</b>).";
                            
                            return false;
                        }                                                                          
                        
                        $devolucion = $database->get('TBL_KUBOTIX_VENTAS_DEVOLUCIONES', "*",
                                                [
                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                    'ID_ORDEN_SALIDA' => $id_orden,
                                                    'FOLIO_DEVOLUCION' => $folio,
                                                    'ID_PRODUCTO' => $producto["ID_PRODUCTO"]
                                                ]
                        );

                        $error_info = $database->error();

                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        $usuario_bd = $database->get( 'TBL_SUPERADMIN_USUARIOS', "*",
                                            [
                                                "ID" => $USUARIO
                                            ]
                        );

                        $incidencia = $database -> insert(   "TBL_KUBOTIX_ORDENES_INCIDENCIAS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_INCIDENCIA_CATALOGO" => $producto["ID_INCIDENCIA"],
                                            "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],
                                            "ID_USUARIO_RESPONSABLE" => $USUARIO,
                                            "COMENTARIOS" => $producto["COMENTARIOS_ENTRADA"],
                                            "TIPO" => "DEVOLUCION"
                                        ]
                        );

                        $id_incidencia = $database->id();

                        $table = "TBL_KUBOTIX_VENTAS_DEVOLUCIONES";
                        $where = ["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_SALIDA" => $id_orden, "FOLIO_DEVOLUCION" => $folio, "ID_PRODUCTO" => $producto["ID_PRODUCTO"]];
                        $columns = ["CANTIDAD_DEVUELTA" => $producto["CANTIDAD_DEVUELTA"], "INCIDENCIA" => $id_incidencia, "STATUS" => "INGRESADA"];                        

                        $database->update($table, $columns, $where);

                        $error_info = $database->error();

                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        if(intval($producto["CANTIDAD_DEVUELTA"]) > 0){
                        //Inserción en inventario
                            $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                    [
                                                        'EXISTENCIAS[+]' => intval($producto["CANTIDAD_DEVUELTA"]),
                                                    ],
                                                    [
                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                        'ID_PRODUCTO' => $producto["ID_PRODUCTO"],
                                                        'ID_ALMACEN' => $almacen,
                                                        'ARCHIVADO' => "0"
                                                    ]
                            );

                        $error_info = $database->error();

                        if ($error_info[2]) //Obtención de errores por ejecución de consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        //Obtenemos la información del producto almacen
                        $producto_almacen = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN","*",["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $producto["ID_PRODUCTO"], "ID_ALMACEN" =>$almacen, "ARCHIVADO" => 0]);
                        
                        //Inserción en bitácora
                            $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_PRODUCTO_ALMACEN" => $producto_almacen[0]['ID'],
                                                                    "TIPO_MOVIMIENTO" => "ENTRADA DEVOLUCION",
                                                                    "EXISTENCIA_ANTERIOR" => $producto_almacen[0]['EXISTENCIAS'],
                                                                    "EXISTENCIA_NUEVA"=> (intval($producto_almacen[0]['EXISTENCIAS']) + intval($producto['CANTIDAD_DEVUELTA'])),
                                                                    "CANTIDAD" => intval($producto['CANTIDAD_DEVUELTA']),
                                                                    "RESUMEN" => "Entrada de mercancía por concepto de devolución de la orden de venta ".$id_orden." del producto ".$producto["NOMBRE_PRODUCTO"]." con el código de devolución ".$folio,
                                                                    "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                                                    "USUARIO_MOVIMIENTO" => $USUARIO
                                                                ]
                                    );
                        }

                        $error_info = $database->error();

                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        //Actualización de Usuario Entrada y Fecha de Entrada en los registros de las devoluciones
                        $database->update("TBL_KUBOTIX_VENTAS_DEVOLUCIONES",
                                            [
                                                "USUARIO_ENTRADA" => $USUARIO,
                                                "FECHA_ENTRADA" => Medoo\Medoo::raw('NOW()')
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA, 
                                                "ID_ORDEN_SALIDA" => $id_orden, 
                                                "FOLIO_DEVOLUCION" => $folio
                        ]);

                        $error_info = $database->error();

                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                    }            

                    return true;
                }, true);
            }
        }
    }
    $comprobacion_devolucion = [];
    $orden_salida_detalle = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE","*",["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_SALIDA" => $id_orden, "ARCHIVADO" => 0]);

    foreach($orden_salida_detalle as $key => $detalle){

        $solicitados = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",["CANTIDAD_ENVIADA"],["ID_ORDEN_SALIDA" => $id_orden, "ID_PRODUCTO" => $detalle["ID_PRODUCTO"], "ID_INSTANCIA" => $INSTANCIA]);    
        
        $devoluciones = $database->sum("TBL_KUBOTIX_VENTAS_DEVOLUCIONES",  "CANTIDAD_POR_DEVOLVER",
                                                                        [
                                                                            "ID_PRODUCTO" => $detalle['ID_PRODUCTO'],
                                                                            "STATUS[!]" => ["CANCELADA", "RECHAZADA"],
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "ID_ORDEN_ENTRADA" =>  $id_orden
                                                                        ]
        );

        if($devoluciones == Intval($solicitados["CANTIDAD_ENVIADA"])){
            array_push($comprobacion_devolucion, true);                          
        }
        else{                    
            array_push($comprobacion_devolucion, false);                    
        }  
    }

    $todosTrue = array_reduce($comprobacion_devolucion, function($carry, $item) {
        return $carry && $item;
    }, true);

    if ($todosTrue){

        //Obtenemos la informaciónd e la cuenta por cobrar para verificar si han habido movimientos
        $cuenta_por_cobrar = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA","*",["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_SALIDA" => $id_orden]);

        //Si estos dos campos dos son iguales quiere decir que no han habido movimientos y se pueden cancelar la cuenta y la orden
        if ($cuenta_por_cobrar["MONTO_PAGABLE"] == $cuenta_por_cobrar["SALDO"]){

            //En caso de que se hayan devuelto todos los productos la orden de venta cambia su status a RECHAZADA
            $id_rechazada = $database->get("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS","*",["ID_INSTANCIA" => $INSTANCIA, "TIPO" => "SALIDA", "NOMBRE" => "RECHAZADA"]);
            $database->update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",["STATUS" => $id_rechazada["ID"]],["ID_INSTANCIA" => $INSTANCIA, "ID" => $id_orden]);

            //De igua forma la cuenta por cobrar generada cambia su status a CANCELADO
            $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",["STATUS" => "CANCELADO"],["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_SALIDA" => $id_orden]);

            //Se actualiza el estado de las devoluciones a DEVUELTA
            $database->update("TBL_KUBOTIX_VENTAS_DEVOLUCIONES",["STATUS" => "DEVUELTA"],["ID_ORDEN_SALIDA" => $id_orden, "FOLIO_DEVOLUCION" => $folio]);

        }

    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Devolución realizada con exito!";
        $response["message"] = "Se ha realizado correctamente la devolución";

        
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Problema al realizar el procesos!";
        $response["message"] = "Hubo un problema interno al intentar realizar el proceso.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador o soporte y envíe una captura del error.</strong>";
        
    }

    print_r(json_encode($response));

}, $entidad."_dar_entrada_inventario_devolucion");

//====================== OBTENER FORMA FINANCIERA DE DEVOLUCION ===================
$router->map( 'GET', "$entidad/forma_financiera/", function(){
    global $database, $INSTANCIA;
    $lista_formas = ['Nota de Crédito'];
    $response["response"] = "success";
    $response["data"] = $lista_formas;
    print_r(json_encode($response));
}, $entidad."_get_forma_financiera");

// =============== CANCELAR DEVOLUCION ==================
$router->map( 'PUT', "$entidad/cancelar/devolucion/", function(){
    global $database, $INSTANCIA;

    $id_orden = $_REQUEST["id_orden"];
    $folio_devolucion = $_REQUEST["folio_devolucion"];

    $database->action(function($database) use (&$INSTANCIA, &$producto, $id_orden, $folio_devolucion) {

        $response = array();    

        $database->update("TBL_KUBOTIX_VENTAS_DEVOLUCIONES", [
            "STATUS" => "CANCELADA"            
        ], ["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_SALIDA" => $id_orden, "FOLIO_DEVOLUCION" => $folio_devolucion]);

        // Si falla la sentencia SQL cancelamos toda la operación y regresamos un error
        if ($database->error()[2]) {
            $response["response"] = "error";
            $response["message"] = "Ocurrió un error al cancelar la devolución.";
            $response["error"] = $database->error()[2];
            print_r(json_encode($response));
            return false;
        }

        $response["response"] = "success";
        $response["title"] = "¡Devolución cancelada con exito!";
        $response["message"] = "Se ha cancelado correctamente la devolución";
        $response["last"] = $database->last();
        
        print_r(json_encode($response)); 

    });

}, $entidad."cancelar_devolucion");

// SERVICIO DE SALIDA DE MERCANCÍA
$router->map('POST', "$entidad/orden/salida/salida_inventario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$resultado_salida)
    {
        // Obtener parámetros
        $id_orden = $_REQUEST["id_orden"];
        $productos_salida = file_get_contents('php://input');
        $productos_salida = json_decode($productos_salida, true);
        $productos_salida = $productos_salida["PRODUCTOS"];
        $status_envio = $_REQUEST["status_envio"];

        if (!$status_envio || empty($status_envio)) 
        {
            $status_envio = "ENVIADA";
        }
        else if($status_envio != "CONFIRMADA")
        {
            $codigo_error = "INT-014";
            $mensaje_error = "El status de envío no es válido";
            $tipo_error = "VALIDACION";
            return false;
        }

        $envio_parcial_config = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                    [
                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "INV_ENVIO_PARCIAL_ORDEN_VENTA"
                                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $envio_parcial_config = filter_var($envio_parcial_config["VALOR"], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        // Validar que la orden existe
        $orden_salida = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", "*",
                                        [
                                            "ID" => $id_orden,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BD-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$orden_salida)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La orden a la que se intenta dar salida no existe";
            $tipo_error = "VALIDACION";
            return false;
        }

        if($orden_salida["ARCHIVADO"] != "0")
        {
            $codigo_error = "INT-002";
            $mensaje_error = "La orden a la que se intenta dar salida fue eliminada";
            $tipo_error = "VALIDACION";
            return false;
        }

        $status_obj = $database->get('TBL_KUBOTIX_ORDENES_CATALOGO_STATUS', "*",
            [
                'NOMBRE' => $status_envio,
                'TIPO' => "SALIDA",
                'ID_INSTANCIA' => $INSTANCIA,
                'ARCHIVADO' => "0"
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BD-000002 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (!$status_obj) 
        {
            $codigo_error = "INT-003";
            $mensaje_error = "No tienes un catálogo de status de ordenes cargado previamente, configura uno o contacta a soporte para que precarguen un catálogo de status para ordenes de entrada y/o salida";
            $tipo_error = "CONFIGURACION";
            return false;
        }
        
        if($status_obj["NOMBRE"] === "ENVIADA")
        {   
            $database->update('TBL_KUBOTIX_VENTAS_ORDEN_SALIDA',    
                [
                    'STATUS' => $status_obj["ID"],
                    'USUARIO_SALIDA' => $USUARIO,
                    'USUARIO_ACTUALIZACION' => $USUARIO
                ],
                [
                    'ID_INSTANCIA' => $INSTANCIA,
                    'ID' => $id_orden
                ]
            );    
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BD-000003 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        if(!is_array($productos_salida) || empty($productos_salida))
        {
            $codigo_error = "INT-011";
            $mensaje_error = "No hay productos para dar salida";
            $tipo_error = "VALIDACION";
            return false;
        }
        
        $monto_total = 0;
        foreach ($productos_salida as $producto)
        {
            if(!isset($producto["ID_PRODUCTO"]))
            {
                $codigo_error = "INT-012";
                $mensaje_error = "El producto no tiene un ID_PRODUCTO";
                $tipo_error = "VALIDACION";
                return false;
            }
            
            if(!isset($producto["CANTIDAD_ENVIADA"]))
            {
                $codigo_error = "INT-013";
                $mensaje_error = "El producto no tiene una CANTIDAD_ENVIADA";
                $tipo_error = "VALIDACION";
                return false;
            }

            if(intval($producto['CANTIDAD_ENVIADA']) > 0)
            {
                if($producto["CANTIDAD_ENVIADA"] < 0)
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "No puedes ENVIAR cantidades negativas en el producto: ".$producto["NOMBRE_PRODUCTO"].", se considera una vulneración e infracción al sistema, esto puede tener repercusiones legales.";
                    $tipo_error = "VALIDACION";
                    return false;
                }

                if($producto["COSTO_INDIVIDUAL"] < 0)
                {
                    $codigo_error = "INT-008";
                    $mensaje_error = "Costo inválido en el producto: ".$producto["NOMBRE_PRODUCTO"]." (debe ser mayor o igual a 0)";
                    $tipo_error = "VALIDACION";
                    return false;
                }

                if($producto["DESCUENTO_EFECTIVO"] < 0)
                {
                    $codigo_error = "INT-009";
                    $mensaje_error = "Descuento efectivo inválido en el producto: ".$producto["NOMBRE_PRODUCTO"]." (debe ser mayor o igual a 0)";
                    $tipo_error = "VALIDACION";
                    return false;
                }

                if($producto["DESCUENTO_PORCENTUAL"] < 0)
                {
                    $codigo_error = "INT-010";
                    $mensaje_error = "Descuento porcentual inválido en el producto: ".$producto["NOMBRE_PRODUCTO"]." (debe ser mayor o igual a 0)";
                    $tipo_error = "VALIDACION";
                    return false;
                }

                // Verificar producto en orden
                $producto_bd = $database->get('TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE', "*",
                                                [
                                                    'ID' => $producto['ID'],
                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                    'ARCHIVADO' => "0"
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BD-000004 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                
                if (!$producto_bd) 
                {
                    $codigo_error = "INT-004";
                    $mensaje_error = "Este producto: ".$producto["NOMBRE_PRODUCTO"]." NO forma parte de esta orden de venta";
                    $tipo_error = "VALIDACION";
                    return false;
                }

                // Procesar incidencias
                $id_incidencia = null;
                $usuario_bd = $database->get('TBL_SUPERADMIN_USUARIOS', "*",
                                                [
                                                    "ID" => $USUARIO
                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BD-000005 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                if($producto_bd["ID_INCIDENCIA"])
                {
                    $id_incidencia = $producto_bd["ID_INCIDENCIA"];
                    $database->update('TBL_KUBOTIX_ORDENES_INCIDENCIAS',    
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_INCIDENCIA_CATALOGO" => $producto['ID_INCIDENCIA_CATALOGO'],
                                            "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],
                                            "ID_USUARIO_RESPONSABLE" => $USUARIO,
                                            "TIPO" => "SALIDA",
                                            "COMENTARIOS" => ($producto['COMENTARIOS_INCIDENCIA'] && $producto["ID_INCIDENCIA_CATALOGO"] != null ? $producto['COMENTARIOS_INCIDENCIA'] : null)
                                        ],
                                        [
                                            'ID' => $producto_bd["ID_INCIDENCIA"]
                                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2]) 
                    {
                        $codigo_error = "BD-000005 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
                else
                {
                    if($producto["ID_INCIDENCIA_CATALOGO"])
                    {
                        $database->insert('TBL_KUBOTIX_ORDENES_INCIDENCIAS',    
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_INCIDENCIA_CATALOGO" => $producto['ID_INCIDENCIA_CATALOGO'],
                                "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],
                                "ID_USUARIO_RESPONSABLE" => $USUARIO,
                                "TIPO" => "SALIDA",
                                "COMENTARIOS" => ($producto['COMENTARIOS_INCIDENCIA']? $producto['COMENTARIOS_INCIDENCIA'] : null)
                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = "BD-000005 | ".$error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        $id_incidencia = $database->id();
                    }
                }

                // Verificar producto en almacén
                $producto_almacen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN', "*",
                                                    [
                                                        'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                        'ID_ALMACEN' => $orden_salida['ID_ALMACEN_SALIDA'],
                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                        'ARCHIVADO' => "0"
                                                    ]
                );
                
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BD-000006 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if(!$producto_almacen)
                {
                    $codigo_error = "INT-005";
                    $mensaje_error = "La relación a la que se intenta dar salida no pudo procesarse o no existe";
                    $tipo_error = "VALIDACION";
                    return false;
                }

                $producto['DESCUENTO_EFECTIVO'] = floatval($producto['DESCUENTO_PORCENTUAL'])/100 * floatval($producto_almacen['PRECIO_VENTA']);
                $producto['COSTO_INDIVIDUAL'] = floatval($producto_almacen['PRECIO_VENTA']) - floatval($producto['DESCUENTO_EFECTIVO']);

                if(intval($producto['CANTIDAD_ENVIADA']) > intval($producto_bd['CANTIDAD_SOLICITADA']))
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "Intento de vulneración al sistema";
                    $tipo_error = "SEGURIDAD";
                    return false;
                }

                //Cuando la configuración de envío parcial esté activada (true)
                //Actualiza la relación orden_producto con la cantidad total enviada por producto
                if (isset($envio_parcial_config) && $envio_parcial_config === true)
                {

                    //Obtener el total de productos enviados en envíos anteriores
                    $total_enviado_producto = $database->get( "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
                                                                [
                                                                    "TOTAL_ENVIADO" => Medoo\Medoo::raw("COALESCE(SUM(CANTIDAD), 0) ")
                                                                ],
                                                                [
                                                                    "ID_PRODUCTO_ALMACEN" => $producto["ID_PRODUCTO_ALMACEN"],
                                                                    "ID_ORDEN_SALIDA" => $id_orden,
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ARCHIVADO" => "0",
                                                                    "TIPO_MOVIMIENTO" => "SALIDA"
                                                                ]
                    );
                    
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BD-000007 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    //Calcular la cantidad total enviada por producto
                    $cantidad_enviada = $total_enviado_producto["TOTAL_ENVIADO"] + $producto["CANTIDAD_ENVIADA"];

                    //validar que la cantidad enviada no sea mayor a la cantidad solicitada
                    if($cantidad_enviada > $producto_bd["CANTIDAD_SOLICITADA"])
                    {
                        $codigo_error = "INT-006";
                        $mensaje_error = "La cantidad a enviar junto con los envíos previos superan la cantidad solicitada";
                        $tipo_error = "SEGURIDAD";
                        return false;
                    }

                    //Actualizar el valor total de producto enviado
                    $database->update('TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE',    
                                                    [
                                                        'ID_INCIDENCIA' => $id_incidencia,
                                                        'CANTIDAD_ENVIADA' => intval($cantidad_enviada),
                                                    ],
                                                    [
                                                        'ID' => $producto['ID'],
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BD-000008 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                    
                }
                else
                {
                    //validar que la cantidad enviada no sea mayor a la cantidad solicitada
                    if($producto['CANTIDAD_ENVIADA'] > $producto_bd["CANTIDAD_SOLICITADA"])
                    {
                        $codigo_error = "INT-006";
                        $mensaje_error = "Intento de vulneración al sistema";
                        $tipo_error = "SEGURIDAD";
                        return false;
                    }
                    
                    //Actualización de detalle (relacion orden_producto)
                    $database->update('TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE',    
                                                        [
                                                            'ID_INCIDENCIA' => $id_incidencia,
                                                            'CANTIDAD_ENVIADA' => intval($producto['CANTIDAD_ENVIADA']),
                                                        ],
                                                        [
                                                            'ID' => $producto['ID'],
                                                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2]) //Obtención de errores por ejecución de consulta
                    {
                        $codigo_error = "BD-000009 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }


                $monto_total += intval($producto['CANTIDAD_ENVIADA']) * floatval($producto['COSTO_INDIVIDUAL']);
                
                if($producto_almacen["EXISTENCIAS"] < $producto['CANTIDAD_ENVIADA'])
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "Las existencias para dar salida son insuficientes en el producto: ".$producto["NOMBRE_PRODUCTO"].", si físicamente tienes la existencia, verifica con tu jefe.";
                    $tipo_error = "VALIDACION";
                    return false;
                }

                // Inserción en bitácora
                $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO_ALMACEN" => $producto_almacen["ID"],
                                        "TIPO_MOVIMIENTO" => "SALIDA",
                                        "EXISTENCIA_ANTERIOR" => $producto_almacen['EXISTENCIAS'],
                                        "EXISTENCIA_NUEVA" => (intval($producto_almacen['EXISTENCIAS']) - intval($producto['CANTIDAD_ENVIADA'])),
                                        "CANTIDAD" => intval($producto['CANTIDAD_ENVIADA']),
                                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                        "COMENTARIOS" => "Salida por orden de venta #".$id_orden,
                                        "ID_ORDEN_SALIDA" => $id_orden
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BD-000010 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                // Actualizar existencias en almacén
                $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                    [
                                        'EXISTENCIAS[-]' => intval($producto['CANTIDAD_ENVIADA']),
                                        'USUARIO_ACTUALIZACION' => $USUARIO
                                    ],
                                    [
                                        'ID' => $producto_almacen["ID"],
                                        'ID_INSTANCIA' => $INSTANCIA,
                                        'ARCHIVADO' => "0"
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BD-000011 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        // VALIDACIÓN: Verificar si todos los productos han sido enviados completamente
        // Solo se ejecuta cuando el envío parcial está activado
        if (isset($envio_parcial_config) && $envio_parcial_config === true)
        {            
            $hay_productos_incompletos = $database->query("
                                                            SELECT EXISTS (
                                                                SELECT 1
                                                                FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                                                WHERE ID_ORDEN_SALIDA = $id_orden
                                                                AND ID_INSTANCIA = $INSTANCIA
                                                                AND ARCHIVADO = 0
                                                                AND COALESCE(CANTIDAD_ENVIADA, 0) < COALESCE(CANTIDAD_SOLICITADA, 0)
                                                            ) AS existe"
            )->fetch();

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BD-000015 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $hay_productos_incompletos = filter_var($hay_productos_incompletos[0]["existe"], FILTER_VALIDATE_BOOLEAN);

            // Si no hay productos incompletos, cambiar status a ENVIADA
            if (!$hay_productos_incompletos)
            {
                // Obtener status ENVIADA
                $status_enviada_obj = $database->get('TBL_KUBOTIX_ORDENES_CATALOGO_STATUS', "*",
                    [
                        'NOMBRE' => "ENVIADA",
                        'TIPO' => "SALIDA",
                        'ID_INSTANCIA' => $INSTANCIA,
                        'ARCHIVADO' => "0"
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000016 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if ($status_enviada_obj)
                {
                    // Actualizar status de la orden a ENVIADA
                    $database->update('TBL_KUBOTIX_VENTAS_ORDEN_SALIDA',    
                        [
                            'STATUS' => $status_enviada_obj["ID"],
                            'USUARIO_ACTUALIZACION' => $USUARIO
                        ],
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'ID' => $id_orden,
                            'ARCHIVADO' => "0"
                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BD-000017 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }
        }

        // Cuando la configuración de envío parcial está desactivada (false)
        // Se ejecuta el proceso: crear cuenta por cobrar y registrar en la bitácora de movimientos.
        if (isset($envio_parcial_config) && $envio_parcial_config === false)
        {
            // Crear borrador de cuenta por cobrar
            if($monto_total > 0)
            {
                $database->insert("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_ORDEN_SALIDA" => $id_orden,
                                        "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                                        "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"],
                                        "ID_TIPO" => $orden_salida["TIPO_INTENCION_PAGO"],
                                        "MONTO_TOTAL" => $monto_total,
                                        "MONTO_PAGABLE" => $monto_total,
                                        "SALDO" => $monto_total,
                                        "STATUS" => "BORRADOR",
                                        "USUARIO_CREACION" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000012 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $id_cuenta_insertada = $database->id();

                // Inserción en bitácora de la creación de la cuenta
                $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CUENTA_POR_COBRAR" => $id_cuenta_insertada,
                                        "MONTO_PAGABLE_ANTERIOR" => "0",
                                        "MONTO_PAGABLE_NUEVO" => $monto_total,
                                        "SALDO_ANTERIOR" => "0",
                                        "MONTO_MOVIMIENTO" => $monto_total,
                                        "SALDO_NUEVO" => $monto_total,
                                        "STATUS_NUEVO" => "BORRADOR",
                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                        "USUARIO_CREACION" => $USUARIO,
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000013 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "title" => "¡Salida procesada correctamente!",
            "message" => "Se ha procesado la salida de inventario correctamente"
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
                    "RUTA_SERVICIO" => "POST::/orden/salida/salida_inventario/",
                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
                "title" => "No se pudo procesar la salida",
                "message" => "No se pudo procesar la salida de inventario <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo procesar la salida",
                "message" => "No se pudo procesar la salida de inventario. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_dar_salida_inventario_orden_venta");


// GET DETALLE DE ORDEN DE VENTA PARA DARLE SALIDA A LA MERCANCÍA
$router->map( 'GET', "$entidad/orden/salida/detalle/productos_x_salir/", function(){
    global $database, $INSTANCIA;

    $orden = $database->select(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE", 
                                    [
                                        "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["ID_ORDEN_SALIDA" => "ID"],
                                        "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                        "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => [  "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "ID_PRODUCTO", 
                                                                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA" => "ID_ALMACEN"
                                                                                        ]
                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID(ID_PRODUCTO_ALMACEN)", // Necesario para la subconsulta
                                        "VENTA_TOTAL" => Medoo\Medoo::raw("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA * TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA"),                                        
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA(COSTO_INDIVIDUAL)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA(CANTIDAD_ENVIADA)",                                        
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INCIDENCIA",
                                        "ID_INCIDENCIA_CATALOGO" => Medoo\Medoo::raw(null)
                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $_REQUEST["id_orden"],
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => "0",                                              
                                    ]
    );

    $error_info = $database->error();
    if ($error_info[2]) //Obtención de errores por ejecución de consulta
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

                      
     // Si la consulta principal fue exitosa, obtener los movimientos de bitácora
    if(!$mensaje_error && !empty($orden))
    {
        
        // Recorrer cada producto y obtener sus movimientos
        foreach($orden as $index => $producto)
        {
            
            $total_enviado = $database->get(
                "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
                [
                    "TOTAL_ENVIADO" => Medoo\Medoo::raw("COALESCE(SUM(CANTIDAD), 0) ")
                ],
                [
                    "ID_PRODUCTO_ALMACEN" => $producto["ID_PRODUCTO_ALMACEN"],
                    "ID_ORDEN_SALIDA" => $_REQUEST["id_orden"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => "0",
                    "TIPO_MOVIMIENTO" => "SALIDA"
                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) //Obtención de errores por ejecución de consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                break;
            }
            // Calcular valores basados en los movimientos
            $envio_total = $total_enviado["TOTAL_ENVIADO"] ?? 0;
            $cantidad_pendiente = $producto["CANTIDAD_SOLICITADA"] - $envio_total;
            
            // Agregar campos calculados
            $orden[$index]["ENVIO_TOTAL_MERCANCIA"] = $envio_total;
            $orden[$index]["CANTIDAD_PENDIENTE_ENVIO"] = $cantidad_pendiente;
            $orden[$index]["CANTIDAD_ENVIADA"] = $cantidad_pendiente;

            // Subconsulta para obtener movimientos de bitácora por producto
            $movimientos = $database->select("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
                                                [
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_MOVIMIENTO" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID",
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.TIPO_MOVIMIENTO",
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.EXISTENCIA_ANTERIOR",
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.EXISTENCIA_NUEVA",
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.CANTIDAD (MERCANCIA_ENVIADA)",
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO",
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.USUARIO_MOVIMIENTO",
                                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE",                    
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID_PRODUCTO_ALMACEN" => $producto["ID_PRODUCTO_ALMACEN"],
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID_ORDEN_SALIDA" => $_REQUEST["id_orden"],
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.ARCHIVADO" => "0",                    
                                                    //filtrar solo movimientos de salida
                                                    "TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.TIPO_MOVIMIENTO" => "SALIDA",
                                                    "ORDER" => ["TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO" => "DESC"]
                                                ]
            );
            
            // Agregar los movimientos como un nuevo campo en el producto
            $orden[$index]["MOVIMIENTOS_BITACORA"] = $movimientos ?: [];
        }
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $orden;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_detalles_orden_productos_x_salir");

// SERVICIO DE ENTRADA DE MERCANCÍA
$router->map( 'POST', "$entidad/orden/entrada/entrada_inventario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST["id_orden"];
    $productos_entrada = file_get_contents('php://input');
    $productos_entrada = json_decode($productos_entrada, true);
    $productos_entrada = $productos_entrada["PRODUCTOS"];

    $orden_entrada = $database->get(    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                            [
                                                "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID",
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_PROVEEDOR",
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA",
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.TIPO_INTENCION_PAGO",
                                                "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO"
                                                
                                            ],
                                            [
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $id_orden,
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => "0"
                                            ]
    );

    $error_info = $database->error();
    if ($error_info[2]) //Obtención de errores por ejecución de consulta
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    else
    {
        if(!$orden_entrada)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La orden a la que se intenta dar entrada no existe";
        }
        else
        {
            if($orden_entrada["ARCHIVADO"] != "0")
            {
                $codigo_error = "INT-002";
                $mensaje_error = "La orden a la que se intenta dar entrada fue eliminada";
            }
            else
            {
                $respuesta = $database->action(function($database) use ($id_orden, &$productos_entrada, &$codigo_error, &$mensaje_error, $INSTANCIA, $orden_entrada, $USUARIO) 
                {
                    $status_obj = $database->get('TBL_KUBOTIX_ORDENES_CATALOGO_STATUS', "*",
                                                            [
                                                                'NOMBRE' => "RECIBIDA",
                                                                'TIPO' => "ENTRADA",
                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                'ARCHIVADO' => "0"
                                                            ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2]) //Obtención de errores por ejecución de consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }

                    if (!$status_obj) //Obtención de errores por ejecución de consulta
                    {
                        $codigo_error = "INT-003";
                        $mensaje_error ="No tienes un catálogo de status de ordenes cargado previamente, configura uno o contacta a soporte para que precarguen un catálogo de status para ordenes de entrada y/o salida";
                        return false;
                    }

                    if($orden_entrada["STATUS"] == "RECIBIDA" || $orden_entrada["STATUS"] == "CANCELADA" || $orden_entrada["STATUS"] == "CREADA" || $orden_entrada["STATUS"] == "COMPLETADA")
                    {
                        $codigo_error = "INT-012";
                        $mensaje_error = "Esta orden no tiene un estado para darle entrada";
                        return false;
                    }

                    $resultado = $database->update( 'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA',    
                                                        [
                                                            'STATUS' => $status_obj["ID"],
                                                            'USUARIO_ENTRADA' => $USUARIO
                                                        ],
                                                        [
                                                            'ID_INSTANCIA' => $INSTANCIA,
                                                            'ID' => $id_orden
                                                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2]) //Obtención de errores por ejecución de consulta
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }

                    $total_estimado = 0;

                    //comprobar varible de configuracion del flujo de ordenes de compra
                    $flujo_orden_compra = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                            [
                                                                "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"                                                    
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CMP_PERSMISOS_ORDEN_COMPRA"


                                                            ]
                    );
                    
                    //verificar si el flujo de ordenes de compra existe
                    if (!$flujo_orden_compra) {
                        $codigo_error = "INT_004";
                        $mensaje_error = "No se ha configurado el flujo de ordenes de compra";
                        return false;
                    }

                    if ($database->error()[2]) //Obtención de errores por ejecución de consulta
                    {
                        $error_info = $database->error();
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }


                    foreach ($productos_entrada as $producto)
                    {
                        $producto_bd = $database -> query("    SELECT                                                           
                                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO,
                                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INCIDENCIA,
                                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_SOLICITADA,
                                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA,
                                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO,
                                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL,
                                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO,
                                                                    COALESCE(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.COBRADOS, 0) PIEZAS_PAGADAS,
                                                                    COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.DEVUELTOS, 0) CANTIDAD_DEVUELTA

                                                                FROM TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE

                                                                LEFT JOIN (
                                                                    SELECT ID_PRODUCTO_ENTRADA, ID_ORDEN_ENTRADA, COALESCE(SUM(PIEZAS_PAGADAS), 0) as COBRADOS
                                                                    FROM TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE
                                                                    WHERE ARCHIVADO = 0
                                                                    GROUP BY ID_PRODUCTO_ENTRADA, ID_ORDEN_ENTRADA
                                                                ) TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE 
                                                                    ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_PRODUCTO_ENTRADA
                                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_ORDEN_ENTRADA                                                  
                                                                
                                                                LEFT JOIN (
                                                                        SELECT ID_PRODUCTO, ID_ORDEN_ENTRADA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as DEVUELTOS
                                                                        FROM TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                                        WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                                        GROUP BY 
                                                                        ID_PRODUCTO, ID_ORDEN_ENTRADA
                                                                )TBL_KUBOTIX_COMPRAS_DEVOLUCIONES 
                                                                    ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO 
                                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA
                                                                
                                                                WHERE
                                                                TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                                                AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = '0'
                                                                AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = ".$database->quote($id_orden)."
                                                                AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO = ".$database->quote($producto["ID_PRODUCTO"]).";
                        ")->fetchAll(PDO::FETCH_ASSOC);

                        $producto_bd = $producto_bd[0];

                        if (!$producto_bd)
                        {
                            $codigo_error = "INT-010";
                            $mensaje_error = "Detalle de producto no encontrado";
                            return false;
                        }
                        if( ( intval($producto_bd["CANTIDAD_RECIBIDA"]) - intval($producto_bd["PIEZAS_PAGADAS"]) - intval($producto_bd["CANTIDAD_DEVUELTA"]) ) < intval($producto["CANTIDAD_DEVUELTA"]))
                        {
                            $codigo_error = "INT-009";
                            $mensaje_error = "Se están intentando pagar más unidades de las permitidas (se permiten la cantidad solicitada menos las devoluciones 
                                                y restando las piezas ya pagadas del producto con nombre: <b>" . $producto["NOMBRE_PRODUCTO"] ."</b>).";
                            
                            return false;
                        }   
                        
                        if($producto["CANTIDAD_RECIBIDA"] < 0)
                        {
                            $codigo_error = "INT-005";
                            $mensaje_error = "No puedes recibir cantidades negativas en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]." </strong>";
                            return false;
                        }

                        if($producto["CANTIDAD_RECIBIDA"] > $producto["CANTIDAD_SOLICITADA"])
                        {
                            $codigo_error = "INT-006";
                            $mensaje_error = "Intento de vulneración al sistema";
                            return false;
                        }

                        $producto_bd = $database->get('TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE', "*",
                                                            [
                                                                'ID' => $producto['ID'],
                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                'ARCHIVADO' => "0"
                                                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2]) //Obtención de errores por ejecución de consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        $total_estimado += ( intval($producto['CANTIDAD_RECIBIDA']) * floatval($producto['COSTO_LLEGADO']) );
                        if (!$producto_bd) //
                        {
                            $codigo_error = "INT-008";
                            $mensaje_error = "Este producto: ".$producto["NOMBRE_PRODUCTO"]." NO forma parte de esta orden de compra";
                            return false;
                        }

                        $id_incidencia = null;
                        if($producto["ID_INCIDENCIA"])
                        {
                            $usuario_bd = $database->get( 'TBL_SUPERADMIN_USUARIOS', "*",
                                                                [
                                                                    "ID" => $USUARIO
                                                                ]
                            );
                            $resultado = $database->insert( 'TBL_KUBOTIX_ORDENES_INCIDENCIAS',    
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_INCIDENCIA_CATALOGO" => $producto['ID_INCIDENCIA'],
                                                                    "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],
                                                                    "ID_USUARIO_RESPONSABLE" => $USUARIO,
                                                                    "TIPO"=> "ENTRADA",
                                                                    "COMENTARIOS" => ($producto['COMENTARIOS']? $producto['COMENTARIOS'] : null)
                                                                ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2]) //Obtención de errores por ejecución de consulta
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            $id_incidencia = $database->id();
                        }

                        $producto_almacen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN', "*",
                                                            [
                                                                'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                                'ID_ALMACEN' => $orden_entrada['ID_ALMACEN_ENTRADA'],
                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                'ARCHIVADO' => "0"
                                                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2]) //Obtención de errores por ejecución de consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        $data ="";
                        if($flujo_orden_compra["VALOR"] == "true")
                        { 
                            //Actualización de existencias
                            $resultado = $database->update('TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE',    
                                                                [
                                                                    'ID_INCIDENCIA' => $id_incidencia,
                                                                    'CANTIDAD_RECIBIDA' => intval($producto['CANTIDAD_RECIBIDA']),
                                                                ],
                                                                [
                                                                    'ID' => $producto['ID']
                                                                ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2]) //Obtención de errores por ejecución de consulta
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            //data para actualizar el producto almacen si el flujo de ordenes de compra es verdadero
                            $data= [
                                'EXISTENCIAS[+]' => intval($producto['CANTIDAD_RECIBIDA']),
                            ];
                        }
                        else if($flujo_orden_compra["VALOR"] == "false")
                        {
                            if($producto["COSTO_LLEGADO"] <= 0)
                            {
                                $codigo_error = "INT-007";
                                $mensaje_error = "Costo inválido en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> (debe ser mayor a 0)";
                                return false;
                            }

                            if($producto["PRECIO_VENTA_PUBLICO"] <= 0)
                            {
                                $codigo_error = "INT-008";
                                $mensaje_error = "Precio de venta inválido en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> (debe ser mayor a 0)";
                                return false;
                            }
                            
                            if($producto["PRECIO_VENTA_PUBLICO"] < $producto["COSTO_LLEGADO"])
                            {
                                $codigo_error = "INT-009";
                                $mensaje_error = "El precio de venta de  <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> no puede ser menor al costo de entrada";
                                return false;
                            }
                            //Actualización de existencias
                            $resultado = $database->update('TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE',    
                                                                [
                                                                    'ID_INCIDENCIA' => $id_incidencia,
                                                                    'CANTIDAD_RECIBIDA' => intval($producto['CANTIDAD_RECIBIDA']),
                                                                    'COSTO_INDIVIDUAL' => floatval($producto['COSTO_LLEGADO']),
                                                                    "PRECIO_VENTA_PUBLICO"=> floatval($producto['PRECIO_VENTA_PUBLICO']),
                                                                ],
                                                                [
                                                                    'ID' => $producto['ID']
                                                                ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2]) //Obtención de errores por ejecución de consulta
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            //Actualizar precios de referencia en la tabla de productos por los que se da entrada
                            $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTOS',    
                                                                [
                                                                    'COSTO_REFERENCIA' => floatval($producto['COSTO_LLEGADO']),
                                                                    "PRECIO_REFERENCIA"=> floatval($producto['PRECIO_VENTA_PUBLICO']),
                                                                ],
                                                                [
                                                                    'ID' => $producto['ID_PRODUCTO']
                                                                ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2]) //Obtención de errores por ejecución de consulta
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            //la data para actualizar el producto almacen si el flujo de ordenes de compra es falso
                            $data= [
                                'EXISTENCIAS[+]' => intval($producto['CANTIDAD_RECIBIDA']),
                             ];
                        }


                        if(intval($producto['CANTIDAD_RECIBIDA'] > 0))
                        {

                            if(!$producto_almacen)
                            {
                                $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                "ID_ALMACEN" => $orden_entrada['ID_ALMACEN_ENTRADA'],
                                                                "EXISTENCIAS" => "0",
                                                                "PRECIO_VENTA"=> floatval($producto['PRECIO_VENTA_PUBLICO']),
                                                                "COSTO_COMPRA" => floatval($producto['COSTO_LLEGADO']),
                                                                "USUARIO_CREACION" => $USUARIO,
                                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                                            ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }

                                $producto_almacen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN', "*",
                                                                    [
                                                                        'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                                        'ID_ALMACEN' => $orden_entrada['ID_ALMACEN_ENTRADA'],
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ARCHIVADO' => "0"
                                                                    ]
                                );

                                $error_info = $database->error();
                                if ($error_info[2]) //Obtención de errores por ejecución de consulta
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }

                                if(!$producto_almacen)
                                {
                                    $codigo_error = "INT-004";
                                    $mensaje_error = "La relación a la que se intenta dar entrada no pudo procesarse";
                                    return false;
                                }
                            }

                            //Inserción en bitácora
                            $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_PRODUCTO_ALMACEN" => $producto_almacen["ID"],
                                                                "TIPO_MOVIMIENTO" => "ENTRADA",
                                                                "EXISTENCIA_ANTERIOR" => $producto_almacen['EXISTENCIAS'],
                                                                "EXISTENCIA_NUEVA"=> (intval($producto_almacen['EXISTENCIAS']) + intval($producto['CANTIDAD_RECIBIDA'])),
                                                                "CANTIDAD" => intval($producto['CANTIDAD_RECIBIDA']),
                                                                "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                                                "USUARIO_MOVIMIENTO" => $USUARIO
                                                            ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2]) //Obtención de errores por ejecución de consulta
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            if($flujo_orden_compra["VALOR"] == "false")
                            {
                                //verificar si el producto ya tiene un precio de venta y costo de compra si no para agregarla al data
                                /*if($producto_almacen["PRECIO_VENTA"] == null || $producto_almacen["PRECIO_VENTA"] == 0)
                                {
                                    $data["PRECIO_VENTA"] = floatval($producto['PRECIO_VENTA_PUBLICO']);
                                }
                                if($producto_almacen["COSTO_COMPRA"] == null || $producto_almacen["COSTO_COMPRA"] == 0)
                                {
                                    $data["COSTO_COMPRA"] = floatval($producto['COSTO_LLEGADO']);
                                }*/
                                //En esta parte se actualizan los precios y costos de venta
                                $data["PRECIO_VENTA"] = floatval($producto['PRECIO_VENTA_PUBLICO']);
                                $data["COSTO_COMPRA"] = floatval($producto['COSTO_LLEGADO']);
                            }

                            $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                                $data,
                                                                [
                                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                                    'ID' => $producto_almacen["ID"],
                                                                    'ARCHIVADO' => "0"
                                                                ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2]) //Obtención de errores por ejecución de consulta
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                        }

                    }

                    if($flujo_orden_compra["VALOR"] == "false")
                    {
                        //Creación del borrador de la cuenta por pagar
                        $resultado = $database -> insert( "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_ORDEN_ENTRADA" => $id_orden,
                                                                    "ID_PROVEEDOR" => $orden_entrada["ID_PROVEEDOR"],
                                                                    "ID_ALMACEN" => $orden_entrada["ID_ALMACEN_ENTRADA"],
                                                                    "ID_TIPO" => $orden_entrada["TIPO_INTENCION_PAGO"],
                                                                    "MONTO_ESTIMADO" => $total_estimado,
                                                                    "MONTO_TOTAL" => $total_estimado,
                                                                    "MONTO_PAGABLE" => $total_estimado,
                                                                    "SALDO" => $total_estimado
                                                                ]
                        );
    
                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
    
                        $id_cuenta_insertada = $database -> id();
    
                        //Inserción en bitácora de la creación de la cuenta por pagar
                        $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_CUENTA_POR_PAGAR" =>  $id_cuenta_insertada,
                                                                    "MONTO_PAGABLE_ANTERIOR" => "0",
                                                                    "MONTO_PAGABLE_NUEVO" => $total_estimado,
                                                                    "SALDO_ANTERIOR" => "0",
                                                                    "MONTO_MOVIMIENTO" =>  $total_estimado,
                                                                    "SALDO_NUEVO" => $total_estimado,
                                                                    "STATUS_NUEVO" => "BORRADOR",
                                                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                                                    "USUARIO_CREACION" => $USUARIO,
                                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                                ]
                        );
    
                        $error_info = $database->error();
                        if ($error_info[2]) //Catch de errores al ejecutar consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                    }

                    return true;
                }, true);
            }
        }
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Entrada realizada!";
        $response["message"] = "La entrada de la orden de compra se ha realizado correctamente.";
        $response["data"] = $orden;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Problema al realizar el proceso!";
        $response["message"] = "Hubo un problema interno al intentar dar entrada a la orden de compra. <br> Código de error: <strong>".$codigo_error."</strong> <br>Mensaje: ".$mensaje_error." <br><strong>Contacte a su administrador o soporte y envíe una captura del error.</strong>";
    }

    print_r(json_encode($response));

}, $entidad."_dar_entrada_inventario_orden_compra");

// **********************************************************************************
// ******************** DEVOLUCIONES DE COMPRAS (ÓRDENES ENTRADA) *******************
// **********************************************************************************

// =============== GET ALL DEVOLUCIONES DE COMPRAS ==================
$router->map( 'GET', "$entidad/devoluciones/orden/entrada/", function(){
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $proveedor = $_REQUEST["proveedor"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
                "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_INSTANCIA" => $INSTANCIA,
                "GROUP" =>  [
                                "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FOLIO_DEVOLUCION",
                                "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.STATUS",
                                "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FECHA_SALIDA",
                                "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA",
                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO",
                                "TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID",
                                "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE",
                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID",
                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN"
                ],
                "ORDER" =>  Medoo\Medoo::raw("
                                                FIELD(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.STATUS, 'CREADA', 'INGRESADA', 'DEVUELTA', 'CANCELADA'),
                                                FECHA_CREACION DESC
                                            "),
    ];
    if ($proveedor && $proveedor != 'null'  && $proveedor != "") {
        $where["TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID"] = $proveedor;
    }
    if ($almacen && $almacen != 'null' && $almacen != "") {
        $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $almacen;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_devoluciones = $database->select(    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES", 
                                                [
                                                    "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["ID_ORDEN_ENTRADA" => "ID"],
                                                    "[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_PROVEEDOR" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA" => "ID"],
                                                    "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.STATUS" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FOLIO_DEVOLUCION",
                                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.STATUS(STATUS_DEVOLUCION)",
                                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FECHA_SALIDA(SALIDA)",
                                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA",
                                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO(CODIGO)",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID(ID_PROVEEDOR)",
                                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "POR_DEVOLVER" => Medoo\Medoo::raw('SUM(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_POR_DEVOLVER)'),
                                                    "FECHA_CREACION" => Medoo\Medoo::raw('MIN(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FECHA_CREACION)'),
                                                ],
                                                $where 
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_devoluciones;        
        $response["NUM_ORDENES"] = count($lista_devoluciones);                
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar obtener la lista de devoluciones!";
        $response["data"] = "No se pudo obtener una lista de devoluciones. <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br> <b> Contacta a tu administrador o a soporte con una captura del error.</b>";      
    }
    
    print_r(json_encode($response));
}, $entidad."_get_all_devoluciones_ordenes_entrada");

// =============== GET SINGLE DEVOLUCION (USO ESPECIFICO PARA VALIDAR DEVOLUCION Y OBTENER DATOS GENERALES PARA DAR SALIDA)==================
$router->map( 'GET', "$entidad/devolucion/orden/entrada/", function(){
    global $database, $INSTANCIA;

    $devolucion = $database->get(   "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",
                                [
                                    "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["ID_ORDEN_ENTRADA" => "ID"],
                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA" => "ID"],
                                    "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_PROVEEDOR" => "ID"],
                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                    "[><]TBL_KUBOTIX_ORDENES_INCIDENCIAS" => ["MOTIVO" => "ID"],
                                    "[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS" => ["TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID_INCIDENCIA_CATALOGO" => "ID"],
                                ],
                                [
                                    "FOLIO_DEVOLUCION" => Medoo\Medoo::raw('DISTINCT (TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FOLIO_DEVOLUCION)'),
                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA",
                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.STATUS(STATUS_DEVOLUCION)",
                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FECHA_CREACION(FECHA_DEVOLUCION)",
                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO(FOLIO_ORDEN)",                                    
                                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA",                                    
                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                    "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",

                                ],
                                [
                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA" => $_REQUEST["id_orden"],
                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FOLIO_DEVOLUCION" => $_REQUEST["folio"],
                                    "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_INSTANCIA" => $INSTANCIA
                                ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$devolucion)
    {
        $codigo_error = "INT_001";
        $mensaje_error = "Este folio de devolución no existe, probablemente intenta acceder de forma no autorizada a los datos. <b> Sus movimientos en el sistema serán monitoreados a partir de ahora </b>";
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $devolucion;        
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar obtener los datos de devolución!";
        $response["message"] = "No se pudo realizar la obtención de datos para gestionar la devolución, recargue la página o intente más tarde. <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>";
    }
    
    print_r(json_encode($response));

}, $entidad."_get_single_devolucion_and_validar_dar_salida");

// ================== GET DETALLE DE DEVOLUCIÓN (LISTA PRODUCTOS) PARA DARLE SALIDA A LA MERCANCÍA ========
$router->map( 'GET', "$entidad/devolucion/productos_x_salir/", function(){
    global $database, $INSTANCIA;

    $id_almacen = $_REQUEST["id_almacen"];
    $id_orden = $_REQUEST["id_orden"];
    $folio = $_REQUEST["folio"];

    $respuesta = $database->action(function($database) use ($id_orden, $folio, $id_almacen ,&$validar,&$orden, $INSTANCIA, &$codigo_error, &$mensaje_error)
    {
        $validar = $database->query("SELECT                                           
                                        CASE
                                            WHEN (SUM(CANTIDAD_RECIBIDA) - IFNULL(CANTIDAD_DEVUELTA,0) - IFNULL(PIEZAS_PAGADAS ,0 ) ) > 0 THEN true
                                            ELSE false
                                            END AS `EXIS_POR_COBRAR`
                                    FROM 
                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE
                                    LEFT JOIN (
                                                SELECT 
                                                    ID_ORDEN_ENTRADA, 
                                                    COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                FROM 
                                                    TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                WHERE 
                                                    STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                GROUP BY 
                                                    ID_ORDEN_ENTRADA
                                            ) TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                            ON 
                                                TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA 
                                    LEFT JOIN (
                                                SELECT 
                                                    ID_ORDEN_ENTRADA,
                                                    COALESCE(SUM(PIEZAS_PAGADAS), 0) AS PIEZAS_PAGADAS
                                                FROM 
                                                    TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE
                                                GROUP BY 
                                                    ID_ORDEN_ENTRADA
                                            ) TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE
                                            ON 
                                                TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA 
                                    WHERE 
                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA =". $database->quote($id_orden)."
                                        AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA =". $database->quote($INSTANCIA)."
                                        AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = 0
                                    GROUP BY
                                    PIEZAS_PAGADAS
        ")->fetchAll( PDO::FETCH_ASSOC );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $validar = $validar[0]["EXIS_POR_COBRAR"];
        if($validar == "0")
        {
            $codigo_error = "INT-002";
            $mensaje_error = "La orden de compra ya no tiene productos por devolver te recomendamos cancelar la devolución";
            return false;
        }

        $orden = $database->select(   "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES", 
                                        [
                                            "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["ID_ORDEN_ENTRADA" => "ID"],
                                            "[><]TBL_KUBOTIX_ORDENES_INCIDENCIAS" => ["MOTIVO" => "ID"],                                    
                                            "[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS" => ["TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID_INCIDENCIA_CATALOGO" => "ID"],
                                            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "ID_PRODUCTO"],

                                        ],
                                        [
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID",
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA",
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO",  
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.NOMBRE(MOTIVO_DEVOLUCION)",                                        
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.COMENTARIOS",
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_POR_DEVOLVER",                     
                                            "CANTIDAD_DEVUELTA" => Medoo\Medoo::raw('COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_POR_DEVOLVER, 0)'),                                                                                 
                                            "ID_INCIDENCIA" => Medoo\Medoo::raw('NULL'),
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.COSTO_UNIDAD(COSTO_INDIVIDUAL)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                                            
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.MOTIVO"
                                        ],
                                        [
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA" => $_REQUEST["id_orden"],
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FOLIO_DEVOLUCION" => $_REQUEST["folio"],
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $id_almacen,
                                            "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.STATUS" => "CREADA"                                        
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

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $orden;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar obtener una lista de productos a devolver!";
        $response["message"] = "Hubo un problema interno al intentar obtener el detalle de la devolución.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador o soporte y envíe una captura del error.</strong>";
        

    }

    print_r(json_encode($response));

}, $entidad."_get_productos_x_salir");

// =============== GET ALL CATALOGO INCIDENCIAS ==================
$router->map( 'GET', "$entidad/devolucion/orden/entrada/catalogo_incidencias_salida/", function(){
    global $database, $INSTANCIA;

    $catalogo_incidencias = $database->select(   "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS", "*",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0",
                                                        "TIPO" => "DEVOLUCION_PROVEEDOR",
                                                        'ORDER' => ['ID' => 'ASC',]
                                                    ]
    );        

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $catalogo_incidencias;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar obtener la lista de incidencias!";
        $response["message"] = "No se pudo encontrar una lista de incidencias para devoluciones al proveedor <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>";
    }

    print_r(json_encode($response));

}, $entidad."_get_catalogo_incidencias_devolucionesx");

//====================== OBTENER FORMA FINANCIERA DE DEVOLUCION ===================
$router->map( 'GET', "$entidad/devolucion/formas_financiamiento/", function(){
    global $database, $INSTANCIA;
    $lista_formas = ['NOTA DE CREDITO'];

    $response["response"] = "success";
    $response["data"] = $lista_formas;
    print_r(json_encode($response));
}, $entidad."_get_formas_financiamiento_devolucion_compra");

// =============== CANCELAR DEVOLUCION ==================
$router->map( 'PUT', "$entidad/devolucion/orden/entrada/cancelar/", function(){
    global $database, $INSTANCIA;

    $id_orden = $_REQUEST["id_orden"];
    $folio_devolucion = $_REQUEST["folio_devolucion"];

    $lista_productos_devolucion = null;

    $mensaje_error = "";
    $codigo_error = "";

    $respuesta = $database->action(function($database) use (&$INSTANCIA, $id_orden, $folio_devolucion, &$lista_productos_devolucion, &$mensaje_error, &$codigo_error)
    {
        $lista_productos_devolucion = $database->select(   "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES", "*",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ARCHIVADO" => "0",
                                                                "ID_ORDEN_ENTRADA" => $id_orden,
                                                                "FOLIO_DEVOLUCION" => $folio_devolucion
                                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $status_todos_productos = array_column($lista_productos_devolucion, 'STATUS');

        $todos_status_creada = array_reduce($status_todos_productos, function ($resultado, $status){
            return $resultado && ($status == 'CREADA');
        }, true);

        if(!$todos_status_creada)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "Existen productos de la devolución que ya fueron procesados como devueltos o se han cancelado previamente, consulta a soporte para atender tu caso.";
            return false;
        }

        $database->update("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",
                            [
                                "STATUS" => "CANCELADA"            
                            ],
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_ORDEN_ENTRADA" => $id_orden,
                                "FOLIO_DEVOLUCION" => $folio_devolucion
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

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["message"] = "La devolución de todos los productos fue cancelada exitosamente.";
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar cancelar la devolución!";
        $response["message"] = "No se pudo realizar la cancelación debido a un error <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>";
    }

    print_r(json_encode($response));

}, $entidad."_cancelar_devolucion_orden_entrada");

// ======================= SERVICIO DE SALIDA DE MERCANCÍA POR DEVOLUCIÓN DE COMPRA (ORDEN ENTRADA)======================
$router->map( 'POST', "$entidad/devolucion/orden/entrada/dar_salida_mercancia/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST["id_orden"];
    $folio = $_REQUEST["folio"];
    
    $productos_devolucion = file_get_contents('php://input');
    $productos_devolucion = json_decode($productos_devolucion, true);    
    $productos_devolucion = $productos_devolucion["PRODUCTOS"];

    $orden_entrada = $database->get( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA", "*",
                                        [
                                            "ID" => $id_orden,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
    );    

    $error_info = $database->error();

    if ($error_info[2]) 
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    else
    {
        if(!$orden_entrada )
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La orden a la que se intenta realizar una devolución no existe";
        }
        else
        {
            if($orden_entrada ["ARCHIVADO"] != "0")
            {
                $codigo_error = "INT-002";
                $mensaje_error = "La orden a la que se intenta realizar una devolución fue eliminada";
            }
            else
            {
                $respuesta = $database->action(function($database) use ($id_orden, $folio, $productos_devolucion, &$codigo_error, &$mensaje_error, $INSTANCIA, $orden_entrada, $USUARIO) 
                {
                    foreach($productos_devolucion as $producto)
                    {                                                                                
                        
                        $producto_devolucion_bd = $database->get('TBL_KUBOTIX_COMPRAS_DEVOLUCIONES', "*",
                                                                    [
                                                                        'ID_INSTANCIA' => $INSTANCIA,
                                                                        'ID_ORDEN_ENTRADA' => $id_orden,
                                                                        'FOLIO_DEVOLUCION' => $folio,
                                                                        'ID_PRODUCTO' => $producto["ID_PRODUCTO"]
                                                                    ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                        elseif(!$producto_devolucion_bd)
                        {
                            $codigo_error = "INT-003";
                            $mensaje_error = "No se pudo encontrar el producto que desea devolver: " . $producto["NOMBRE_PRODUCTO"] . " ( " . $producto["SKU"] . ") ".$producto_devolucion_bd;
                            return false;
                        }

                        $usuario_bd = $database->get( 'TBL_SUPERADMIN_USUARIOS', "*",
                                                        [
                                                            "ID" => $USUARIO
                                                        ]
                        );

                        $id_incidencia = null;      
                        if($producto["ID_INCIDENCIA"])
                        {
                            $incidencia = $database -> insert(  "TBL_KUBOTIX_ORDENES_INCIDENCIAS",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_INCIDENCIA_CATALOGO" => $producto["ID_INCIDENCIA"],
                                                                "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],
                                                                "ID_USUARIO_RESPONSABLE" => $USUARIO,
                                                                "COMENTARIOS" => $producto["COMENTARIOS_ENTRADA"],
                                                                "TIPO" => "DEVOLUCION_PROVEEDOR"
                                                            ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                            $id_incidencia = $database->id();   
                        }      

                        $database->update( "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",
                                            [
                                                "CANTIDAD_DEVUELTA" => $producto["CANTIDAD_DEVUELTA"],
                                                "INCIDENCIA" => $id_incidencia,
                                                "USUARIO_SALIDA" => $USUARIO,
                                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                                "FECHA_SALIDA" => Medoo\Medoo::raw('CURRENT_TIMESTAMP'),
                                                "STATUS" => "ENVIADA"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_ORDEN_ENTRADA" => $id_orden,
                                                "FOLIO_DEVOLUCION" => $folio,
                                                "ID_PRODUCTO" => $producto["ID_PRODUCTO"]
                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        if(intval($producto["CANTIDAD_DEVUELTA"]) > 0)
                        {
                            //Obtenemos la información del producto almacen
                            $producto_almacen = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                        "ID_ALMACEN" => $orden_entrada["ID_ALMACEN_ENTRADA"],
                                                                        "ARCHIVADO" => 0
                                                                    ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) //Obtención de errores por ejecución de consulta
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                            
                            //Verificamos que la cantidad a devolver no sea mayor a la existencia
                            if(intval($producto["CANTIDAD_DEVUELTA"]) > intval($producto_almacen["EXISTENCIAS"]))
                            {
                                $codigo_error = "INT-004";
                                $mensaje_error = "La cantidad a devolver del producto " . $producto["NOMBRE_PRODUCTO"] . " ( " . $producto["SKU"] . ") es mayor a la existencia en el almacén, por favor verifique la cantidad a devolver.";
                                return false;
                            }

                            $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                            [
                                                                'EXISTENCIAS[-]' => intval($producto["CANTIDAD_DEVUELTA"]),
                                                            ],
                                                            [
                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                'ID_PRODUCTO' => $producto["ID_PRODUCTO"],
                                                                'ID_ALMACEN' => $orden_entrada["ID_ALMACEN_ENTRADA"],
                                                                'ARCHIVADO' => "0"
                                                            ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) //Obtención de errores por ejecución de consulta
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                        
                            $resultado = $database->insert(    'TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_PRODUCTO_ALMACEN" => $producto_almacen['ID'],
                                                                    "TIPO_MOVIMIENTO" => "SALIDA DEVOLUCION",
                                                                    "EXISTENCIA_ANTERIOR" => $producto_almacen['EXISTENCIAS'],
                                                                    "EXISTENCIA_NUEVA"=> (intval($producto_almacen['EXISTENCIAS']) - intval($producto['CANTIDAD_DEVUELTA'])),
                                                                    "CANTIDAD" => intval($producto['CANTIDAD_DEVUELTA']),
                                                                    "RESUMEN" => "Salida de mercancía por concepto de devolución del folio " . $folio . " de la orden de compra con código interno a la fecha " . $orden_entrada["CODIGO_INTERNO"] . " [ID: " . $id_orden . "] del producto ".$producto["NOMBRE_PRODUCTO"],
                                                                    "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                                                    "USUARIO_MOVIMIENTO" => $USUARIO
                                                                ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                        }
                    }

                    $comprobacion_devolucion = [];
                    $orden_entrada_detalle = $database -> select( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_ORDEN_ENTRADA" => $id_orden,
                                                                        "ARCHIVADO" => 0
                                                                    ]
                    );

                    foreach($orden_entrada_detalle as $key => $detalle)
                    {
                        $solicitados = $database->get(  "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE",
                                                        [
                                                            "CANTIDAD_RECIBIDA"
                                                        ],
                                                        [
                                                            "ID_ORDEN_ENTRADA" => $id_orden,
                                                            "ID_PRODUCTO" => $detalle["ID_PRODUCTO"],
                                                            "ID_INSTANCIA" => $INSTANCIA
                                                        ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        $total_devoluciones_producto = $database->sum("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",  "CANTIDAD_POR_DEVOLVER",
                                                                        [
                                                                            "ID_PRODUCTO" => $detalle['ID_PRODUCTO'],
                                                                            "STATUS[!]" => ["CANCELADA", "RECHAZADA"],
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "ID_ORDEN_ENTRADA" =>  $id_orden
                                                                        ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        if(Intval($total_devoluciones_producto) == Intval($solicitados["CANTIDAD_RECIBIDA"]))
                        {                    
                            array_push($comprobacion_devolucion, true);                          
                        }
                        else
                        {                    
                            array_push($comprobacion_devolucion, false);                    
                        }  
                    }

                    $todos_productos_devueltos = array_reduce($comprobacion_devolucion, function($carry, $item) {
                        return $carry && $item;
                    }, true);

                    if($todos_productos_devueltos)
                    {
                        //Obtenemos la informaciónd e la cuenta por cobrar para verificar si han habido movimientos
                        $cuenta_por_pagar = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*", 
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_ENTRADA" => $id_orden
                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                        //Si estos dos campos dos son iguales quiere decir que no han habido movimientos y se pueden cancelar la cuenta y la orden
                        if($cuenta_por_pagar && $cuenta_por_pagar["MONTO_PAGABLE"]  > 0 && $cuenta_por_pagar["MONTO_PAGABLE"] == $cuenta_por_pagar["SALDO"])
                        {
                            //En caso de que se hayan devuelto todos los productos la orden de venta cambia su status a RECHAZADA
                            $id_rechazada = $database->get("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS","*",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA, 
                                                                "TIPO" => "ENTRADA", 
                                                                "NOMBRE" => "RECHAZADA"
                                                            ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            $database->update("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                                [
                                                    "STATUS" => $id_rechazada["ID"],
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $id_orden
                                                ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            //De igua forma la cuenta por cobrar generada cambia su status a CANCELADO
                            $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                                [
                                                    "STATUS" => "CANCELADO"
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $cuenta_por_pagar["ID"]
                                                ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }

                            //Se actualiza el estado de las devoluciones a DEVUELTA
                            $database->update("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",
                                                [
                                                    "STATUS" => "DEVUELTA"
                                                ],
                                                [
                                                    "ID_ORDEN_ENTRADA" => $id_orden, 
                                                    "FOLIO_DEVOLUCION" => $folio
                                                ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                        }

                    }
                    return true;
                }, true);
            }
        }
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $orden;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar dar salida del inventario a la devolución!";
        $response["message"] = "No se pudo realizar la salida de productos de inventario debido a un error. <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>";
    }

    print_r(json_encode($response));

}, $entidad."_dar_salida_devolucion_orden_entrada");


// **********************************************************************************
// ************************************ PROVEEDORES **********************************
// **********************************************************************************
    // ================ GET PROVEEDOR BY ID ================= 
    $get_single_proveedor = new GetByDBOperation("TBL_KUBOTIX_COMPRAS_PROVEEDORES");
    $get_single_proveedor->columns ="*";
    $get_single_proveedor->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
    $router->map( 'GET', "$entidad/proveedor_by_id/", function(){
        global $get_single_proveedor;
        $response = $get_single_proveedor->execute();
        print_r(json_encode($response));
    }, $entidad."_get_single_proveedor");

    // ================ GET ALL PROVEEDORES =================
    $router->map( 'GET', "$entidad/all_proveedores/", function(){
        global $database, $INSTANCIA;
    
    
        $proveedores = $database->select(   "TBL_KUBOTIX_COMPRAS_PROVEEDORES", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0",
                                                    'ORDER' => ['NOMBRE' => 'ASC',]
                                                ]
        );        
    
        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
    
        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["data"] = $proveedores;
        }
        else
        {
            $response["response"] = "error";
            $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
        }
        
    
        print_r(json_encode($response));
    
    }, $entidad."get_all_proveedores");
    
    
// ******************************************************************************************
// **************************** ESTADISTICAS PERFIL PRODUCTO *********************************
// ******************************************************************************************

// ==================== ANÁLISIS VENTAS PRODUCTO POR MES ===================== 
    $router->map('GET', "$entidad/producto/ventas_x_mes/", function () {
        global $database, $INSTANCIA;
        // Lectura de parámetros de filtrado
        $id_producto = $_REQUEST["id_producto"];
        $actual_year = date('Y');
        $cantidad_productos_mes = array();
        $total_productos_mes = array();
        for ($month = 1; $month <= 12; $month ++)
        {
            $fecha_incial = "2023-" . $month . "-" . "01 00:00:00";
            $ultimo_dia_mes = date('t', strtotime("$actual_year-$month-01"));
            $fecha_final = "2023-" . $month . "-" . $ultimo_dia_mes . " 23:59:59";
            $totales = $database -> query("SELECT 
                                                COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) CANTIDAD,
                                                COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL), 0) TOTAL
                                            FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS 
                                            INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = " . $id_producto. "
                                            WHERE TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) .  "
                                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0
                                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION >= " . $database->quote($fecha_incial) . "
                                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION <= " . $database->quote($fecha_final) . "               
            ")->fetchAll();
            $cantidad_productos_mes[$month - 1] = $totales[0]["CANTIDAD"];
            $total_productos_mes[$month - 1] = $totales[0]["TOTAL"];
        }
        if (!$mensaje_error)
        {
            $response["response"] = "success";
            $response["data"] = [ "CANTIDAD_VENDIDA_PRODUCTO_MES" => $cantidad_productos_mes, "TOTAL_RECAUDACION_PRODUCTO_MES" => $total_productos_mes];
        } 
        else
        {
            $response["response"] = "error";
            $response["title"] = "Error al buscar resumen de compras de producto por mes";
            $response["message"] = ["No se pudo generar un resumen de compras de producto por mes debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
        }
        print_r(json_encode($response));
    }, $entidad . "get_producto_ventas_x_mes_by_id_producto");

// ==================== CLIENTES QUE MAS COMPRAN EL PRODUCTO ===================== 
    $router->map('GET', "$entidad/producto/clientes_mas_compran/", function () {
        global $database, $INSTANCIA;
    
        //Lectura de parámetros de filtrado
        $id_producto = $_REQUEST["id_producto"];
        $clientes_que_mas_compran = $database -> query("SELECT 
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE CLIENTE,
                                                            COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) CANTIDAD_PRODUCTOS,
                                                            COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL), 0) TOTAL
                                                        FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                        
                                                        INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = " . $id_producto. " 
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                                        INNER JOIN TBL_KUBOTIX_POS_VENTAS_TICKETS ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA
                                                    
                                                        LEFT JOIN TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_COMERCIAL_CLIENTES.ID = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA
                                                        
                                                        WHERE TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) .  "
                                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0
                                                        GROUP BY TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE
                                                        ORDER BY CANTIDAD_PRODUCTOS DESC, CLIENTE ASC
                                                    
                                                        LIMIT 5
        ")->fetchAll();
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
        if (!$mensaje_error) {
            $response["response"] = "success";
            $data["CLIENTES"] = array_column($clientes_que_mas_compran, "0");
            foreach ($data["CLIENTES"] as &$valor) {
                if ($valor === null) {
                    $valor = "Público General";
                }
            }
            $data["CANTIDAD_PRODUCTOS"] = array_column($clientes_que_mas_compran, "1");
            $data["RECAUDACION"] = array_column($clientes_que_mas_compran, "2");
            $response["data"] = $data;
        } 
        else {
            $response["response"] = "error";
            $response["title"] = "Error al procesar la estadística";
            $response["message"] = ["No se pudieron encontrar los clientes de más compras al proveedor: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
        }
        
        print_r(json_encode($response));
        
    
    }, $entidad . "get_clientes_mas_compran");

// ==================== ALMACENES QUE MAS VENDEN UN PRODUCTOS BY ID ===================== 
    $router->map('GET', "$entidad/producto/almacenes_mas_venden/", function () {
        global $database, $INSTANCIA;
    
        //Lectura de parámetros de filtrado
        $id_producto = $_REQUEST["id_producto"];
        $almacenes_que_mas_venden = $database -> query("SELECT
                                                            COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) CANTIDAD,
                                                            TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN ALMACEN
                                                        FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                        INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = ".$id_producto."
                                                        INNER JOIN TBL_KUBOTIX_INVENTARIO_ALMACENES ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = TBL_KUBOTIX_INVENTARIO_ALMACENES.ID
                                                            AND TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA
                                                        WHERE TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0
                                                        GROUP BY TBL_KUBOTIX_INVENTARIO_ALMACENES.ID,
                                                                TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN
                                                        ORDER BY CANTIDAD DESC
                                                        LIMIT 5
        ")->fetchAll();
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
        if(!$mensaje_error) {
            $response["response"] = "success";
            $data["CANTIDAD"] = array_column($almacenes_que_mas_venden, "0");
            $data["ALMACEN"] = array_column($almacenes_que_mas_venden, "1");
            $response["data"] = $data;
        } 
        else
        {
            $response["response"] = "error";
            $response["title"] = "Error al procesar la estadística";
            $response["message"] = ["No se pudieron encontrar los almacenes de más venden este producto: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
        }
        print_r(json_encode($response));        
    }, $entidad . "get_almacenes_mas_venden");

// ==================== PRODUCTOS CARACTERISTICAS =====================
$router->map('GET', "$entidad/producto/caracteristicas/", function () {
    global $database, $INSTANCIA;

    $busqueda = $_REQUEST["busqueda"];
    $proveedor = $_REQUEST["proveedor"];
    $categoria = $_REQUEST["categoria"];

    $limit = "";
    
    if ($busqueda != 'null' && $busqueda != '') 
    {
        $where = " AND( TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote('%' . $busqueda . '%') . "
                    OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote('%' . $busqueda . '%') . "
                    OR EXISTS (
                        SELECT 1
                        FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS
                        INNER JOIN TBL_KUBOTIX_INVENTARIO_CARATERISTICAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_CARACTERISTICA = TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID
                        WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID 
                            AND TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                            AND TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ARCHIVADO = 0
                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.DETALLE LIKE " . $database->quote('%' . $busqueda . '%') . "
                    )
                    
        )";
    }
    if ($proveedor != 'null' && $proveedor != '') {
        $where .= " AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $proveedor;
    }
    if ($categoria != 'null' && $categoria != '') {
        $where .= " AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA = " . $categoria;
    }
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    if ($pagina != 'null' && $pagina != '' && $registros_pagina != 'null' && $registros_pagina != '') {
        $limit = " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
    }



    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$productos, $where, $limit)
    {
        $productos = $database->query(" SELECT 
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN,
                                            TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE AS PROVEEDOR,
                                            TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_INTERNA_CATEGORIA AS CATEGORIA,
                                            0 AS SELECTED,
                                            (
                                                SELECT JSON_ARRAYAGG(
                                                    JSON_OBJECT(
                                                        'NOMBRE', TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.CARACTERISTICA,
                                                        'VALOR', TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.DETALLE
                                                    )
                                                ) 
                                                FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS
                                                INNER JOIN TBL_KUBOTIX_INVENTARIO_CARATERISTICAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_CARACTERISTICA = TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID
                                                WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID 
                                                    AND TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    AND TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ARCHIVADO = 0
                                            ) AS CARACTERISTICAS
                                        FROM 
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                        INNER JOIN 
                                            TBL_KUBOTIX_COMPRAS_PROVEEDORES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID
                                        INNER JOIN 
                                            TBL_KUBOTIX_INVENTARIO_CATEGORIAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA = TBL_KUBOTIX_INVENTARIO_CATEGORIAS.ID
                                        WHERE 
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0
                                            AND (TBL_KUBOTIX_INVENTARIO_PRODUCTOS.AGOTADO = 0 OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.AGOTADO IS NULL)
                                            " . $where . "
                                        ORDER BY 
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO ASC
                                        " . $limit
        )->fetchAll(PDO::FETCH_ASSOC );
        

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        foreach ($productos as &$producto) {
            // Decodificas el JSON de características a un array PHP
            $caracteristicas = json_decode($producto['CARACTERISTICAS'], true);
            
            // Reemplazas la cadena JSON con el array decodificado
            $producto['CARACTERISTICAS'] = $caracteristicas;
        }
        //agregar sus caracteristicas a cada producto
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $productos;
        $response["num_rows"] = count($productos);
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar obtener la lista de productos!";
        $response["message"] = "No se pudo encontrar una lista de productos <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>";
    }

    print_r(json_encode($response));        
}, $entidad . "get_productos_caracteristicas");

// ==================== PRODUCTOS A DESACTIVAR MASIVAMENTE =====================
$router->map('POST', "$entidad/producto/desactivar/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $prod_a_desactivar = file_get_contents('php://input');
    $prod_a_desactivar = json_decode($prod_a_desactivar, true);   

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, $prod_a_desactivar, &$productos_no_desactivados, $USUARIO)
    {
        foreach($prod_a_desactivar as $producto)
        {
            //desactivar los productos que tenga el SELECTED en true
            if(filter_var($producto["SELECTED"] == 1, FILTER_VALIDATE_BOOLEAN))
            {
                $producto_bd = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "*", 
                                            [
                                                "ID" => $producto["ID"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if(!$producto_bd)
                {
                    $codigo_error = "INT-002";
                    $mensaje_error = "No se pudo encontrar el producto que desea desactivar: " . $producto["NOMBRE_PRODUCTO"] . " ( " . $producto["SKU"] . ")";
                    return false;
                }
    
                $existencias = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", "EXISTENCIAS", 
                                                [
                                                    "AND" => [
                                                        "ID_PRODUCTO" => $producto["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0,
                                                        "EXISTENCIAS[>]" => 0
                                                    ]
                                                ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
    
                if($existencias)
                {
                    $productos_no_desactivados[] = $producto;
                }
                else 
                {
                    //desactivar producto y cambiar el sku agregando el prefijo |Eliminado:12/03/2024|
                    $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                        [
                                            "ARCHIVADO" => 1,
                                            "SKU" => Medoo\Medoo::raw("CONCAT('".$producto_bd["SKU"]."', '|Eliminado:', DATE_FORMAT(NOW(), '%d/%m/%Y'), '|')")
                                        ],
                                        [
                                            "ID" => $producto["ID"],
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                    //agregar a bitacora
                    $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_GESTION_PRODUCTOS", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_PRODUCTO" => $producto_bd["ID"],
                                            "TIPO_MOVIMIENTO" => "DESACTIVACIÓN DE PRODUCTO",
                                            "SKU_ANTERIOR" => $producto["SKU"],
                                            "SKU_NUEVO" => Medoo\Medoo::raw("CONCAT('".$producto_bd["SKU"]."', '|Eliminado:', DATE_FORMAT(NOW(), '%d/%m/%Y'), '|')"),
                                            "RESUMEN" => "El producto ".$producto["NOMBRE_PRODUCTO"]." fue desactivado",
                                            "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                            "USUARIO_CREACION" => $USUARIO,
                                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                }
            }

        }

        
        return true;
    }, true);

    if($respuesta && count($productos_no_desactivados) == 0)
    {
        $response["response"] = "success";
        $response["title"] = "¡Productos desactivados exitosamente!";
        $response["message"] = "Los productos seleccionados han sido desactivados exitosamente";
    }
    elseif($respuesta && count($productos_no_desactivados) > 0)
    {
        $response["response"] = "warning";
        $response["title"] = "¡Algunos productos no pudieron ser desactivados!";
        $response["message"] = "Los siguientes productos no pudieron ser desactivados debido a que aún tienen existencias en almacén: <br>";
        foreach($productos_no_desactivados as $producto)
        {
            $response["message"] .= "<b>SKU: </b>" . $producto["SKU"] . " <b>Nombre: </b>" . $producto["NOMBRE_PRODUCTO"] . "<br>";
        }
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar obtener la lista de productos!";
        $response["message"] = "No se pudo encontrar una lista de productos <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>";
    }

    print_r(json_encode($response));        
}, $entidad . "POST_productos_desactivar");

// ==================== PRODUCTOS A MARCAR COMO AGOTADOS MASIVAMENTE =====================
$router->map('POST', "$entidad/producto/marcar_agotado/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $prod_a_marcar_agotado = file_get_contents('php://input');
    $prod_a_marcar_agotado = json_decode($prod_a_marcar_agotado, true);

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $productos_marcados = 0;

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, $prod_a_marcar_agotado, &$productos_marcados, $USUARIO)
    {
        foreach($prod_a_marcar_agotado as $producto)
        {
            if(filter_var($producto["SELECTED"] == 1, FILTER_VALIDATE_BOOLEAN))
            {
                $producto_bd = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "*",
                                            [
                                                "ID" => $producto["ID"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                if(!$producto_bd)
                {
                    $codigo_error = "INT-003";
                    $mensaje_error = "No se pudo encontrar el producto que desea marcar como agotado: " . $producto["NOMBRE_PRODUCTO"] . " ( " . $producto["SKU"] . ")";
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }

                $data = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "FEATURE_LIBROTFS",
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDI-000301 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if ($data && $data["VALOR"] == "true")
                {
                    $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                    [
                                        "AGOTADO" => 1
                                    ],
                                    [
                                        "ID" => $producto_bd["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_GESTION_PRODUCTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO" => $producto_bd["ID"],
                                        "TIPO_MOVIMIENTO" => "MARCADO COMO AGOTADO",
                                        "SKU_ANTERIOR" => $producto["SKU"],
                                        "SKU_NUEVO" => $producto["SKU"],
                                        "RESUMEN" => "El producto ".$producto["NOMBRE_PRODUCTO"]." fue marcado como agotado",
                                        "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000000 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $productos_marcados++;
                }
                else
                {
                    $codigo_error = "INT-005";
                    $mensaje_error = "No tiene permisos para marcar productos como agotados";
                    $tipo_error = "VALIDACIÓN DE PERMISOS";
                    return false;
                }
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Productos marcados como agotados exitosamente!",
                        "message" => "Se ha(n) marcado ".$productos_marcados." producto(s) como agotado(s)"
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
                                    "RUTA_SERVICIO" => "POST::/producto/marcar_agotado/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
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
                            "title" =>  "No se pudo marcar los productos como agotados",
                            "message" => "No se pudo marcar los productos como agotados <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo marcar los productos como agotados",
                            "message" => "No se pudo marcar los productos como agotados. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "POST_productos_marcar_agotado");

// ==================== GET ALL PRODUCTOS CARACTERISTICAS DESACTIVADOS =====================
$router->map('GET', "$entidad/producto/caracteristicas/desactivadoa/", function () {
    global $database, $INSTANCIA;

    $busqueda = $_REQUEST["busqueda"];
    $proveedor = $_REQUEST["proveedor"];
    $categoria = $_REQUEST["categoria"];

    $limit = "";
    
    if ($busqueda != 'null' && $busqueda != '') 
    {
        $where = " AND( TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote('%' . $busqueda . '%') . "
                    OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote('%' . $busqueda . '%') . "
                    OR EXISTS (
                        SELECT 1
                        FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS
                        INNER JOIN TBL_KUBOTIX_INVENTARIO_CARATERISTICAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_CARACTERISTICA = TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID
                        WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID 
                            AND TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                            AND TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ARCHIVADO = 0
                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.DETALLE LIKE " . $database->quote('%' . $busqueda . '%') . "
                    )
                    
        )";
    }
    if ($proveedor != 'null' && $proveedor != '') {
        $where .= " AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $proveedor;
    }
    if ($categoria != 'null' && $categoria != '') {
        $where .= " AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA = " . $categoria;
    }
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    if ($pagina != 'null' && $pagina != '' && $registros_pagina != 'null' && $registros_pagina != '') {
        $limit = " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
    }



    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$productos, $where, $limit)
    {
        $productos = $database->query(" SELECT 
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN,
                                            TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE AS PROVEEDOR,
                                            TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_INTERNA_CATEGORIA AS CATEGORIA,
                                            (
                                                SELECT JSON_ARRAYAGG(
                                                    JSON_OBJECT(
                                                        'NOMBRE', TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.CARACTERISTICA,
                                                        'VALOR', TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.DETALLE
                                                    )
                                                ) 
                                                FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS
                                                INNER JOIN TBL_KUBOTIX_INVENTARIO_CARATERISTICAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_CARACTERISTICA = TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID
                                                WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID 
                                                    AND TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    AND TBL_KUBOTIX_INVENTARIO_CARATERISTICAS.ARCHIVADO = 0
                                            ) AS CARACTERISTICAS
                                        FROM 
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                        INNER JOIN 
                                            TBL_KUBOTIX_COMPRAS_PROVEEDORES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID
                                        INNER JOIN 
                                            TBL_KUBOTIX_INVENTARIO_CATEGORIAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA = TBL_KUBOTIX_INVENTARIO_CATEGORIAS.ID
                                        WHERE 
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 1
                                            " . $where . "
                                        ORDER BY 
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO ASC
                                        " . $limit
        )->fetchAll(PDO::FETCH_ASSOC );
        

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        foreach ($productos as &$producto) {
            // Decodificas el JSON de características a un array PHP
            $caracteristicas = json_decode($producto['CARACTERISTICAS'], true);
            
            // Reemplazas la cadena JSON con el array decodificado
            $producto['CARACTERISTICAS'] = $caracteristicas;
        }
        //agregar sus caracteristicas a cada producto
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $productos;
        $response["num_rows"] = count($productos);
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar obtener la lista de productos!";
        $response["message"] = "No se pudo encontrar una lista de productos <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>";
    }

    print_r(json_encode($response));        
}, $entidad . "get_productos_caracteristicas_desactivados");

// ==================== PUT PRODUCTOS A DESACTIVAR MASIVAMENTE =====================
$router->map('PUT', "$entidad/producto/activar/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $id_productos = $_REQUEST["ID_PRODUCTOS"];

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error,$USUARIO, $id_productos)
    {
        
        //validamos que el producto exista y no este activo
        $producto = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "*", 
                                    [
                                        "ID" => $id_productos,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 1
                                    ]
        );
        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$producto)
        {
            $codigo_error = "INT-002";
            $mensaje_error = "No se pudo encontrar el producto que desea activar";
            return false;
        }

        //validamos si existe algun producto con el mismo sku activo
        $producto_activo = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "*", 
                                    [
                                        "SKU" => Medoo\Medoo::raw("SUBSTRING_INDEX(".$database->quote($producto["SKU"]).", '|Eliminado:', 1)"),
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if($producto_activo)
        {
            $codigo_error = "INT-003";
            $mensaje_error = "Ya existe un producto activo con el mismo SKU";
            return false;
        }

        //activar producto y cambiar el sku quitando el prefijo que almacenen || ejemplo |Eliminado:12/03/2024|
        $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                            [
                                "ARCHIVADO" => 0,
                                "SKU" => Medoo\Medoo::raw("SUBSTRING_INDEX(".$database->quote($producto["SKU"]).", '|Eliminado:', 1)")
                            ],
                            [
                                "ID" => $id_productos,
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        //agregar a bitacora
        $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_GESTION_PRODUCTOS", 
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_PRODUCTO" => $id_productos,
                                "TIPO_MOVIMIENTO" => "ACTIVACIÓN DE PRODUCTO",
                                "SKU_ANTERIOR" => $producto["SKU"],
                                "SKU_NUEVO" => Medoo\Medoo::raw("SUBSTRING_INDEX(".$database->quote($producto["SKU"]).", '|Eliminado:', 1)"),
                                "RESUMEN" => "El producto ".$producto["NOMBRE_PRODUCTO"]." fue activado",
                                "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                "USUARIO_CREACION" => $USUARIO,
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

    if($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "¡Productos desactivados exitosamente!";
        $response["message"] = "Los productos seleccionados han sido desactivados exitosamente";
        $response["data"] = $id_productos;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar activar el producto!";
        $response["message"] = "No se pudo activar el producto<br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>";
    }

    print_r(json_encode($response));        
}, $entidad . "PUT_productos_activar");

// **********************************************************************************
// ****************************** PRODUCTOS IMPUESTOS *******************************
// **********************************************************************************

// ==================== GET OBTENER OBJETO IMPUESTO FACTURACION =====================
$router->map('GET', "$entidad/fiscal/objeto_impuesto/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $where = array();

    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$where, &$busqueda)
    {
        $where =
        [
            "ORDER" =>  [
                "DESCRIPCION" => "ASC"
            ]
        ];
        if ($busqueda != 'null' && $busqueda != '')
        {
            $where["OR"] =
                    [
                        "DESCRIPCION[~]" => $busqueda,
                        "CLAVE[~]" => $busqueda,
                    ];
        }

        $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO",
                                            "*",
                                            $where
        );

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

    if ($respuesta)
    {
        $response = [
            "response"=>"success",
            "title" => "Datos obtenidos",
            "message"=>"Datos objeto impuesto.",
            "data" => $data,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/objeto_impuesto/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los objeto impuesto. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los objeto impuesto. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "_get_fiscal_objeto_impuesto");

// ==================== GET OBTENER UNIDAD PRODUCTO FACTURACION =====================
$router->map('GET', "$entidad/fiscal/unidad_producto/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $where = array();

    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$where, &$busqueda)
    {
        $where =
        [
            "ORDER" =>  [
                "NOMBRE" => "ASC"
            ]
        ];

        if ($busqueda != 'null' && $busqueda != '')
        {
            $where["OR"] =
                    [
                        "NOMBRE[~]" => $busqueda,
                        "CLAVE[~]" => $busqueda,
                    ];
        }

        $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO",
                                            "*",
                                            $where
        );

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

    if ($respuesta)
    {
        $response = [
            "response"=>"success",
            "title" => "Datos obtenidos",
            "message"=>"Datos unidad de medida.",
            "data" => $data,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/unidad_producto/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron la unidad de medida. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron la unidad de medida. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "_get_fiscal_unidad_producto");

// ==================== GET OBTENER PRODUCTO SERVICIO FACTURACION =====================
$router->map('GET', "$entidad/fiscal/producto_servicio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $where = array();

    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$where, &$busqueda)
    {
        $where =
        [
            "ORDER" =>  [
                "DESCRIPCION" => "ASC"
            ]
        ];

        if ($busqueda != 'null' && $busqueda != '')
        {
            $where["OR"] =
                    [
                        "DESCRIPCION[~]" => $busqueda,
                        "CLAVE[~]" => $busqueda,
                    ];
        }

        $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO",
                                            "*",
                                            $where
        );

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

    if ($respuesta)
    {
        $response = [
            "response"=>"success",
            "title" => "Datos obtenidos",
            "message"=>"Datos de producto o servicio.",
            "data" => $data,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/producto_servicio/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los datos de producto o servicio. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los datos de producto o servicio. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "_get_fiscal_producto_servicio");


// ==================== OBTENER LAS TASAS O CUOTAS SEGUN FACTURACIÓN  =====================
$router->map('GET', "$entidad/fiscal/get_impuestos/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $data = $database->select(
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA",
                                    [
                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS" => ["IMPUESTO" => "DESCRIPCION"]
                                    ],
                                    [
                                        "ID" => Medoo\Medoo::raw(false),
                                        "ID_IMPUESTO" => Medoo\Medoo::raw(false),
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.CLAVE(CLAVE_IMPUESTO)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.CLAVE(CLAVE_TASA_CUOTA)",
                                        "SELECTED" => Medoo\Medoo::raw(false),
                                        "TASA_CUOTA_SELECTED" => Medoo\Medoo::raw(false),
                                        "ARCHIVADO" => Medoo\Medoo::raw(false),
                                        "OPERACION" => Medoo\Medoo::raw(false),
                                        "TIPO_FACTOR" => Medoo\Medoo::raw(false),
                                    ],
                                    [
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.TRASLADO" => "SI",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.RANGO_FIJO" => "FIJO",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.FACTOR" => "TASA",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO" => "IVA",
                                        "GROUP" => ["TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO"]
                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        //Obtener las tasas o cuotas de los impuestos
        foreach ($data as $key => $value)
        {
            $tasas_cuotas = $database->select(
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA",
                                                [
                                                    "CLAVE",
                                                    "VALOR_MAXIMO",
                                                    "VALOR_MINIMO",
                                                    "FACTOR",
                                                ],
                                                [
                                                    "IMPUESTO" => $value["IMPUESTO"],
                                                    "RANGO_FIJO" => "FIJO",
                                                    "FACTOR" => "TASA",
                                                    "TRASLADO" => "SI"
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000012 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $data[$key]["TASAS_CUOTAS"] = $tasas_cuotas;
        }

        return true;
    },true);

    if ($respuesta)
    {
        $response = [
            "response"=>"success",
            "title" => "Datos obtenidos",
            "message"=>"Datos de impuestos.",
            "data" => $data,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_impuestos/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los impuestos. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los impuestos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "get_impuestos");

// ==================== OBTENER EL TIPO DE FACTOR DE UN IMPUESTO =====================
$router->map('GET', "$entidad/fiscal/get_tipo_factor/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_TIPO_FACTOR","*",
                                    [
                                        "CLAVE" => ["TASA", "EXENTO"]
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    },true);

    if ($respuesta)
    {
        $response = [
            "response"=>"success",
            "title" => "Datos obtenidos",
            "message"=>"Datos de tipo factor.",
            "data" => $data,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_impuestos/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los impuestos. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los impuestos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "get_tipo_factor");

// ==================== OBTENER LOS IMPUESTOS APLICADOS  =====================
$router->map('GET', "$entidad/fiscal/get_impuestos_aplicados/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $id_producto = $_REQUEST["id_producto"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$id_producto, &$producto_impuestos_aplicados)
    {

        $producto_impuestos = $database->select("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS" => ["CLAVE_IMPUESTO" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA" => ["CLAVE_TASA_O_CUOTA" => "CLAVE"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID (ID_IMPUESTO)",
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN",
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO",

                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "OPERACION" => Medoo\Medoo::raw("'ACTUALIZAR'"),
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO",

                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_IMPUESTO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.DESCRIPCION(IMPUESTO)",

                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA",
                                                    // "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MAXIMO(TASA_CUOTA_SELECTED)",

                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.TIPO_FACTOR",


                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.VALOR_ASIGNADO_IMPUESTO(TASA_CUOTA_SELECTED)",
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO" => $id_producto,
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //Agrupar por producto y agregar los impuestos aplicados
        $producto_impuestos_aplicados = [];
        foreach($producto_impuestos as $key => $impuesto)
        {
            $producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["ID_IMPUESTO"] = $impuesto["ID_IMPUESTO"];
            $producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["ID_ALMACEN"] = $impuesto["ID_ALMACEN"];
            $producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["ALMACEN"] = $impuesto["ALMACEN"];
            $producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["OPERACION"] = $impuesto["OPERACION"];
            $producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["ARCHIVADO"] = $impuesto["ARCHIVADO"];


            $producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["ID_PRODUCTO"] = $impuesto["ID_PRODUCTO"];
            
            $producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["IMPUESTOS"][] = $impuesto;

            foreach($producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["IMPUESTOS"] as $key => $impuesto)
            {
                //Agregar formato al array de impuestos

                $formato = [
                    "ID" => $impuesto["CLAVE_TASA_O_CUOTA"],
                    "ID_IMPUESTO" => $impuesto["ID_IMPUESTO"],
                    "IMPUESTO" => $impuesto["IMPUESTO"],
                    "CLAVE_IMPUESTO" => $impuesto["CLAVE_IMPUESTO"],
                    "CLAVE_TASA_CUOTA" => $impuesto["CLAVE_TASA_O_CUOTA"],
                    "TASA_CUOTA_SELECTED" => $impuesto["TASA_CUOTA_SELECTED"],
                    "TIPO_FACTOR" => $impuesto["TIPO_FACTOR"],
                    "ARCHIVADO" => $impuesto["ARCHIVADO"],
                    "SELECTED" => true,
                    "OPERACION" => null
                ];
                
                $producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["IMPUESTOS"][$key] = $formato;

                //Obtener las tasas o cuotas de los impuestos
                $tasas_cuotas = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA",
                                                    [
                                                        "CLAVE",
                                                        "VALOR_MAXIMO",
                                                        "VALOR_MINIMO",
                                                        "FACTOR",
                                                    ],
                                                    [
                                                        "IMPUESTO" => $impuesto["IMPUESTO"],
                                                        "RANGO_FIJO" => "FIJO",
                                                        "FACTOR" => "TASA",
                                                        "TRASLADO" => "SI"
                                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDS-000012 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta ". $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $producto_impuestos_aplicados[$impuesto["ID_ALMACEN"]]["IMPUESTOS"][$key]["TASAS_CUOTAS"] = $tasas_cuotas;
            }

        }
        $producto_impuestos_aplicados = array_values($producto_impuestos_aplicados);
        
        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response"=>"success",
                        "title" => "Datos obtenidos",
                        "message"=>"Datos de impuestos.",
                        "data" => $producto_impuestos_aplicados
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_impuestos_aplicados/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los impuestos. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los impuestos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "get_impuestos_aplicados");

// ==================== OBTENER LAS TASAS O CUOTAS SEGUN FACTURACIÓN  ===================== //revisar
$router->map('GET', "$entidad/fiscal/get_tasa_cuota_by_impuesto/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $objeto_impuesto = $_REQUEST["objeto_impuesto"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$objeto_impuesto)
    {
        if(!$objeto_impuesto)
        {
            $mensaje_error = "No se el objeto impuesto";
            $codigo_error = "SOP0001";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $data = $database -> select("TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA",
                                                    [
                                                        "CLAVE",
                                                        "VALOR_MAXIMO"
                                                    ],
                                                    [
                                                        "IMPUESTO" => $objeto_impuesto
                                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($data[0]['VALOR_MAXIMO'] == null || $objeto_impuesto == null)
        {
            $mensaje_error = "No se encontró un valor asociado a tasa o cuota.";
            $codigo_error = "SOP0001";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        return true;
    },true);

    if ($respuesta)
    {
        $response = [
            "response"=>"success",
            "title" => "Datos obtenidos",
            "message"=>"Datos de tasa o cuota obtenidos según el impuesto.",
            "data" => $data,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_tasa_cuota_by_impuesto/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontró la tasa o cuota del impuesto. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontró la tasa o cuota del impuesto. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "get_tasa_cuota_by_impuesto");
// ==================== OBTENER LAS TASAS O CUOTAS SEGUN FACTURACIÓN  =====================
$router->map('GET', "$entidad/fiscal/get_nombre_impuesto/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $clave = $_REQUEST["clave"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$clave, &$data)
    {
        if(!$clave)
        {
            $mensaje_error = "No se recibió la clave";
            $codigo_error = "SOP0001";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $data = $database->select(
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA",
                                    [
                                        "IMPUESTO",

                                    ],
                                    [
                                        "CLAVE" => $clave,
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    },true);

    if ($respuesta)
    {
        $response = [
            "response"=>"success",
            "title" => "Datos obtenidos",
            "message"=>"Datos de catálogo tasa o cuota.",
            "data" => $data,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_nombre_impuesto/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontró el nombre del impuesto. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontró el nombre del impuesto. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "get_nombre_impuesto");

// **********************************************************************************
// **************************** CARGA MASIVA DE IMPUESTOS  **************************
// **********************************************************************************
// ==================== VERIFICAR LAS TASAS O CUOTAS POR IMPUESTO Y VALOR  =====================
$router->map('GET', "$entidad/fiscal/verificar_impuesto/", function () {
    global $database, $INSTANCIA;
    $impuesto = $_GET["impuesto"];
    $valor = $_GET["valor"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $datos_tasa_cuota = "";

    $respuesta = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$impuesto, &$valor, &$datos_tasa_cuota)
    {
        if(!is_numeric($valor))
        {
            $valor_convertido = floatval($valor);
            if($valor_convertido == 0 && $valor !== "0" && $valor !== "0.0")
            {
                $codigo_error = "1103";
                $mensaje_error = "El valor proporcionado no es un número válido.";
                $tipo_error = "VALIDACIÓN DE DATOS";
                return false;
            }
            $valor = $valor_convertido;
        }

        $existe = $database->has(
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA",
                                    [
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO" => $impuesto,
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MAXIMO" => $valor
                                    ]
        );

        $error_info=$database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000004 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($existe){
            $datos_tasa_cuota = $database->get("TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA",
                "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.CLAVE",
                [
                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO" => $impuesto,
                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MAXIMO" => $valor
                ]
            );
            $error_info=$database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000005 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }
        else
        {
            $codigo_error = "1102";
            $mensaje_error = "No se encontró la tasa o cuota";
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "datum" => $datos_tasa_cuota
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "Error al verificar datos de tasa o cuota.",
                        "código de error" => $codigo_error,
                        "tipo de error" => $tipo_error,
                        "message" => "Hubo un error al consultar los datos. ".$mensaje_error
                    ];
    }
    print_r(json_encode($response));
}, $entidad . "get_verificar_impuesto");

// ==================== CARGA MASIVA DE IMPUESTOS DE PRODUCTOS  =====================
$router->map( 'POST', "$entidad/productos/carga_masiva/impuestos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $response = array();
    $impuestos_productos_registro = $data["DATA"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, $impuestos_productos_registro, $USUARIO)
    {
        if(!$impuestos_productos_registro)
        {
            $codigo_error = "SOP0002";
            $tipo_error = "PARÁMETROS FALTANTES";
            $mensaje_error = "No se recibieron datos para cargar. ";
            return false;
        }

        //ITERAR productos, luego amacenes y luegos los impuestos.
        foreach ($impuestos_productos_registro as $producto)
        {
            $id_producto = $producto["id_producto"];
            $impuestos_almacenes = $producto["IMPUESTOS_ALMACENES"];
            $todos_almacenes = [];
            $claves_almacen = [];
            $algunos_almacenes = false;
            $arreglo_impuestos = [];
            $producto_servicio = $producto["producto_servicio"];
            $unidad_medida = $producto["unidad_medida"];
            $objeto_impuesto = $producto["objeto_impuesto"];

            $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                [
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                    "ID_PRODUCTO_SERVICIO" => $producto_servicio,
                                    "ID_UNIDAD_MEDIDA" => $unidad_medida,
                                    "ID_OBJETO_IMPUESTO" => $objeto_impuesto
                                ],
                                [
                                    "ID" => $id_producto,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000008 | " . $error_info[1];
                $mensaje_error = $error_info[2] . " id producto: ";
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($impuestos_almacenes[0]["ID_ALMACEN"] == "TODOS_ALMACENES")
            {
                $arreglo_impuestos = $impuestos_almacenes[0]["IMPUESTOS"];
                $todos_almacenes = $database->select(
                                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES",
                                                        [
                                                            "ID"
                                                        ],
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDS-000001 | " . $error_info[1];
                    $mensaje_error = "Error al consultar almacenes: " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                foreach ($todos_almacenes as $elemento) {
                    $claves_almacen[] = ["ID_ALMACEN" => $elemento["ID"]];
                }
            }
            else
            {
                $todos_almacenes = $impuestos_almacenes;
                foreach ($todos_almacenes as $elemento) {
                    $claves_almacen[] = [
                                            "ID_ALMACEN" => $elemento["ID_ALMACEN"],
                                            "IMPUESTOS_SELECCIONADOS" => $elemento["IMPUESTOS"]
                    ];
                }
                $algunos_almacenes = true;
            }
            if($algunos_almacenes)
            {
                $claves_almacen = $impuestos_almacenes;
            }

            foreach ($claves_almacen as $almacen)
            {
                if($algunos_almacenes)
                {
                    $impuestos = $almacen["IMPUESTOS"];
                    $clave_almacen = $almacen["ID_ALMACEN"];
                }
                else
                {
                    $impuestos = $arreglo_impuestos;
                    $clave_almacen = $almacen["ID_ALMACEN"];
                }

                foreach ($impuestos as $impuesto_registro)
                {
                    $clave_impuesto = $impuesto_registro["CLAVE"];
                    $clave_t_c = $impuesto_registro["CLAVE_TC"];

                    $existe = $database->get("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID"
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO" => $id_producto,
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_IMPUESTO" => $clave_impuesto,
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN" => $clave_almacen,
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO" => 0
                                                ]
                    );
                    
                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BDS-000002 | " . $error_info[1];
                        $mensaje_error = "Error al consultar producto_impuesto: ".$id_producto.".".$error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $valor = $impuesto_registro["VALOR"];
                    $detalle = "Impuesto cargado desde excel";

                    if(!$clave_almacen)
                    {
                        $mensaje_error = "No se encontró la clave de almacén " . $error_info[1];
                        $codigo_error = "BDS-000002 | " . $error_info[1];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if (!$existe)
                    {
                        $resultado = $database->insert("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "CLAVE_IMPUESTO" => $clave_impuesto,
                                                            "TIPO_FACTOR" => $impuesto_registro["TIPO_FACTOR"],
                                                            "ID_PRODUCTO" => $id_producto,
                                                            "CLAVE_TASA_O_CUOTA" => $clave_t_c,
                                                            "DETALLE" => $detalle,
                                                            "VALOR_ASIGNADO_IMPUESTO" => $impuesto_registro["TIPO_FACTOR"] == "Tasa" ? $valor : 0,
                                                            "ID_ALMACEN" => $clave_almacen,
                                                            "USUARIO_CREACION" => $USUARIO,
                                                        ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2]) {
                            $codigo_error = "BDS-000003 | " . $error_info[1];
                            $mensaje_error = "Error al insertar producto_impuesto: ".$id_producto.".".$error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                    else
                    {
                        $detalle = "Impuesto actualizado desde excel";
                        $resultado = $database->update("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "CLAVE_IMPUESTO" => $clave_impuesto,
                                                            "TIPO_FACTOR" => $impuesto_registro["TIPO_FACTOR"],
                                                            "ID_PRODUCTO" => $id_producto,
                                                            "CLAVE_TASA_O_CUOTA" => $clave_t_c,
                                                            "DETALLE" => $detalle,
                                                            "VALOR_ASIGNADO_IMPUESTO" => $impuesto_registro["TIPO_FACTOR"] == "Tasa" ? $valor : 0,
                                                            "ID_ALMACEN" => $clave_almacen,
                                                            "ARCHIVADO" => 0,
                                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                                        ],
                                                        [
                                                            "ID" => $existe["ID"],
                                                            "ID_PRODUCTO" => $id_producto,
                                                            "CLAVE_IMPUESTO" => $clave_impuesto,
                                                            "ID_ALMACEN" => $clave_almacen
                                                        ]
                        );
                    }

                    $error_info = $database->error();
                    if ($error_info[2]) 
                    {
                        $codigo_error = "BDS-000003 | " . $error_info[1];
                        $mensaje_error = "Error al insertar producto_impuesto: ".$id_producto.".".$error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Operación exitosa!",
                    "message"=>"Todos los impuestos de tus productos fueron registrados correctamente."];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/productos/carga_masiva/impuestos/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error en la carga de impuestos!",
                            "message" => $mensaje_error . "<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error en la carga de impuestos!",
                            "message" => "<br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."insert_productos_impuestos_x_carga_masiva");

 // ==================== VERIFICAR EXISTENCIA DE IMPUESTO EN PRODUCTO  =====================
$router->map('GET', "$entidad/fiscal/verificar_impuesto_producto/", function () {
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";    

    $producto = $_GET["ID_PRODUCTO"];
    $id_almacen = $_GET["ID_ALMACEN"];

    $respuesta = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, $id_almacen, $producto){

        $existe = $database->has(
                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                    [
                                        "ID_ALMACEN" => $id_almacen,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO" => $producto,
                                        "ARCHIVADO" => 0
                                    ]
        );
        $error_info=$database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000007 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$existe){
            $codigo_error = "1104";
            $mensaje_error = "El impuesto en producto no ha sido registrado";
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "data" => "El impuesto si existe"
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "El impuesto no existe",
            "código de error" => $codigo_error,
            "tipo de error" => $tipo_error,
            "message" => "Hubo un error al consultar los datos. ".$mensaje_error
        ];
    }
    print_r(json_encode($response));
}, $entidad . "get_verificar_impuesto_producto");

// ==================== OBTENER PRODUCTO O SERVICIO FILTRADO  =====================
$router->map('GET', "$entidad/fiscal/producto_servicio_filtrado/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$where, &$busqueda)
    {
        $busqueda = trim($busqueda);

        $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO",
                                    "*",
                                    [
                                        "CLAVE" => $busqueda
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(empty($data))
        {
            $codigo_error = "BDS-000013 | " . $error_info[1];
            $mensaje_error = "No se encontraron datos de producto o servicio.";
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
            "response"=>"success",
            "title" => "Datos obtenidos",
            "message"=>"Datos de producto o servicio.",
            "data" => $data,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/producto_servicio_filtrado/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los datos de producto o servicio. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los datos de producto o servicio. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "_get_fiscal_producto_servicio_filtrado");

// ==================== OBTENER UNIDAD DE PRODUCTO FILTRADO  =====================
$router->map('GET', "$entidad/fiscal/unidad_producto_filtrado/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $where = array();

    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$where, &$busqueda)
    {
        $busqueda = trim($busqueda);

        $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO", 
                                    "*",
                                    [
                                        "CLAVE" => $busqueda
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(empty($data))
        {
            $codigo_error = "BDS-000013 | " . $error_info[1];
            $mensaje_error = "No se encontraron datos de unidad de medida.";
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response"=>"success",
                        "title" => "Datos obtenidos",
                        "message"=>"Datos unidad de medida.",
                        "data" => $data,
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/unidad_producto_filtrado/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron la unidad de medida. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron la unidad de medida. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_fiscal_unidad_producto_filtrado");

// ==================== OBTENER OBJETO IMPUESTO FILTRADO  =====================
$router->map('GET', "$entidad/fiscal/objeto_impuesto_filtrado/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $where = array();

    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$where, &$busqueda)
    {
        $busqueda = trim($busqueda);

        $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO",
                                    "*",
                                    [
                                        "CLAVE" => $busqueda
                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000012 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(empty($data))
        {
            $codigo_error = "BDS-000013 | " . $error_info[1];
            $mensaje_error = "No se encontraron datos de objeto impuesto.";
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response"=>"success",
                        "title" => "Datos obtenidos",
                        "message"=>"Datos objeto impuesto.",
                        "data" => $data,
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/objeto_impuesto_filtrado/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los objeto impuesto. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los objeto impuesto. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_fiscal_objeto_impuesto_filtrado");


// ================ GET ALMACEN X NOMBRE =================
$router->map( 'GET', "$entidad/almacen_by_nombre/", function()
{
    global $database, $INSTANCIA;
    $nombre_buscar = $_REQUEST["nombre"];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$nombre_buscar, &$almacen)
    {
        $almacen = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACENES","*",
                                    [
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN" => $nombre_buscar,
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO" => 0,
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA
                                    ]
        );
        

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000006 | " . $error_info[1];
            $tipo_error = "CONSULTA SQL";
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$almacen)
        {
            $codigo_error = "1103";
            $tipo_error = "REGLA DE NEGOCIO";
            $mensaje_error = "No se encontró ningún almacén con el nombre proporcionado.";
            return false;
        }

        return true;
    }, true);

    if($respuesta){
        $response["response"] = "success";
        $response["data"] = $almacen;
    }
    else{
        $response["response"] = "error";
        $response["código de error"] = $codigo_error;
        $response["tipo de error"] = $tipo_error;
        $response["message"] = "Error al consultar el almacen, el almacen no existe.".$mensaje_error;
    }

        print_r(json_encode($response));

}, $entidad."get_almacenes_all_by_nombre");


$router->map( 'GET', "$entidad/all_usos_productos/", function()
{
    global $database, $INSTANCIA;
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$usos)
    {
        $usos = ["COMERCIAL", "INSUMO"];

        return true;
    }, true);

    if($respuesta){
        $response["response"] = "success";
        $response["data"] = $usos;
    }
    else{
        $response["response"] = "error";
        $response["código de error"] = $codigo_error;
        $response["tipo de error"] = $tipo_error;
        $response["message"] = "Error al consultar la lista de usos".$mensaje_error;
    }

    print_r(json_encode($response));

}, $entidad."get_all_usos_productos");

// ================ CONVERTIR PRODUCTO =================
$router->map('PUT', "$entidad/convertir_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $registro_producto_hijo_almacen = array();

    $respuesta = $database->action(function($database)use($INSTANCIA, $USUARIO, &$data, &$codigo_error, &$mensaje_error, &$tipo_error, &$registro_producto_hijo_almacen)
    {
        // Obtiene el registro correspondiente al ID del producto padre
        $conversion = $database->get( "TBL_CONVERSION_UNIDADES", 
                                        "*",
                                        [
                                            "ID_PRODUCTO_PADRE" => $data["ID_PRODUCTO_PADRE"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDP-000201 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Se obtiene el producto hijo y la cantidad total a convertir
        $producto_hijo = $conversion["ID_PRODUCTO_HIJO"];
        $total = $data["CANTIDAD"] * $conversion["FACTOR_CONVERSION"];
        
        $from = "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN";
        $select = "*";
        $where = [
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, 
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0, 
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $data["ID_PRODUCTO_PADRE"], 
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $data["ID_ALMACEN"]
        ];

        // Proceso para salida de mercancia de producto padre
        $existencia_anterior_padre = $database->get($from, "EXISTENCIAS", $where);
        $database->update($from, ["EXISTENCIAS[-]" => intval($data["CANTIDAD"])], $where);  // UPDATE

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDP-000202 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Proceso de registro en bitácora para producto padre
        $registro_producto_padre_almacen = $database->get($from, $select, $where);
        $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS", 
                            [ 
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_PRODUCTO_ALMACEN" => $registro_producto_padre_almacen["ID"],
                                "TIPO_MOVIMIENTO" => "SALIDA",
                                "EXISTENCIA_ANTERIOR" => $existencia_anterior_padre,
                                "EXISTENCIA_NUEVA" => $registro_producto_padre_almacen["EXISTENCIAS"],
                                "CANTIDAD" => $data["CANTIDAD"],
                                "HACIA" => $registro_producto_padre_almacen["ID_ALMACEN"],
                                "FECHA_MOVIMIENTO" => date('Y-m-d H:i:s'),
                                "USUARIO_MOVIMIENTO" => $USUARIO
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDP-000203 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Proceso para entrada de mercancia de producto hijo
        $where["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO"] = $producto_hijo;
        $existe_producto_almacen = $database->count($from, $where);
        $existencia_anterior_hijo = $database->get($from, "EXISTENCIAS", $where);

        if ($existe_producto_almacen) 
        {
            $database->update($from, ["EXISTENCIAS[+]" => intval($total)], $where); // UPDATE

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDP-000204 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else
        {
            $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", 
                                [
                                    "EXISTENCIAS" => intval($total),
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_PRODUCTO" => $producto_hijo,
                                    "ID_ALMACEN" => $data["ID_ALMACEN"]
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDP-000205 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        
        // Proceso de registro en bitácora para producto hijo
        $registro_producto_hijo_almacen = $database->get($from, $select, $where);
        $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS", 
                            [ 
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_PRODUCTO_ALMACEN" => $registro_producto_hijo_almacen["ID"],
                                "TIPO_MOVIMIENTO" => "ENTRADA",
                                "EXISTENCIA_ANTERIOR" => $existencia_anterior_hijo,
                                "EXISTENCIA_NUEVA" => $registro_producto_hijo_almacen["EXISTENCIAS"],
                                "CANTIDAD" => $total,
                                "HACIA" => $registro_producto_hijo_almacen["ID_ALMACEN"],
                                "FECHA_MOVIMIENTO" => date('Y-m-d H:i:s'),
                                "USUARIO_MOVIMIENTO" => $USUARIO
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDP-000206 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response"=>"success", 
                        "title" => "Conversión exitosa", 
                        "message"=> "Ahora tienes " . $registro_producto_hijo_almacen["EXISTENCIAS"] . " existencias en el inventario"
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PUT::/convertir_producto/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);
        if(!$respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se pudo obtener la información del producto <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la conversión del producto",
                            "message" => "No se pudo realizar la conversión del producto. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."convertir_producto");


$router->map('GET', "$entidad/fiscal/get_catalogo_tasa_cuota/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = array();
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $filtro_impuesto = $_REQUEST["filtro_impuesto"];
    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, $filtro_impuesto)
    {

            $where = [
                "RANGO_FIJO" => "FIJO",
                "FACTOR" => "TASA",
                "TRASLADO" => "SI"
            ];
        
            if($filtro_impuesto && $filtro_impuesto != "" && $filtro_impuesto != null && $filtro_impuesto!="null")
                $where["IMPUESTO"] = $filtro_impuesto;

            $data = $database->select(
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA",
                                                [
                                                    "CLAVE",
                                                    "VALOR_MAXIMO",
                                                    "VALOR_MINIMO",
                                                    "FACTOR",
                                                    "IMPUESTO"
                                                ],
                                                $where
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000012 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        return true;
    },true);

    if ($respuesta)
    {
        $response = [
            "response"=>"success",
            "title" => "Datos obtenidos",
            "message"=>"Datos de impuestos.",
            "data" => $data,
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_impuestos/",
                                    "UBICACION_ARCHIVO" => "kubotix-inventario.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los impuestos. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontraron los impuestos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "get_catalogo_tasa_cuota");

// ==================== POST MERMA =======================
$router->map('POST', "$entidad/productos/salida_mercancia_merma/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database) use ($data, &$id_insertado, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $required_fields = ['ID_PRODUCTO', 'ID_ALMACEN', 'CANTIDAD', 'COMENTARIOS'];
        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || $data[$field] === '')
            {
                $codigo_error = "RN-0001";
                $mensaje_error = "El campo ".$field." es obligatorio";
                return false;
            }
        }
        $producto_bd = $database -> get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "*",
                                            [
                                                "ID" => $data["ID_PRODUCTO"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0"
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$producto_bd)
        {
            $codigo_error = "RN-0001";
            $mensaje_error = "El producto no existe";
            return false;
        }

        $producto_almacen = $database -> get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", "*",
                                            [
                                                "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                                                "ID_ALMACEN" => $data["ID_ALMACEN"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0"
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$producto_almacen)
        {
            $codigo_error = "RN-0002";
            $mensaje_error = "No existe el producto en el almacén indicado";
            return false;
        }

        if(intval($producto_almacen["EXISTENCIAS"]) < intval($data["CANTIDAD"]))
        {
            $codigo_error = "RN-0003";
            $mensaje_error = "No puedes quitar más existencias de las registradas: ".$producto_almacen["EXISTENCIAS"];
            return false;
        }

        $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                    [
                                                        "EXISTENCIAS" => intval($producto_almacen["EXISTENCIAS"]) - intval($data["CANTIDAD"]),
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
        );
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $registro_bitacora = $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_PRODUCTO_ALMACEN" => $producto_almacen["ID"],
                                                        "TIPO_MOVIMIENTO" => "MERMA",
                                                        "EXISTENCIA_ANTERIOR" => $producto_almacen["EXISTENCIAS"],
                                                        "EXISTENCIA_NUEVA" => intval($producto_almacen["EXISTENCIAS"]) - intval($data["CANTIDAD"]),
                                                        "CANTIDAD" => $data["CANTIDAD"],
                                                        "DESDE" => null,
                                                        "HACIA" => $producto_almacen["ID_ALMACEN"],
                                                        "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s"),
                                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                                        "RESUMEN" => "Baja de merancía por registro de merma",
                                                        "COMENTARIOS" => $data["COMENTARIOS"],
                                                        "ARCHIVADO" => 0,
                                                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                                                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => "sys"
                                                    ]
        );
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $id_registro_bitacora = $database -> id();

        foreach ($data["ARCHIVOS"] as $archivo)
        {
            $resultado = $database -> insert(   "TBL_KUBOTIX_INVENTARIO_BITACORA_EVIDENCIA",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_MOVIMIENTO" => $id_registro_bitacora,
                                                        "IDENTIFICADOR" => $archivo["IDENTIFICADOR"],
                                                        "NOMBRE_REPOSITORIO" => $archivo["NOMBRE_REPOSITORIO"],
                                                        "USUARIO_CREACION" => $USUARIO,
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response"=>"success",
                        "title" => "¡Registro de merma exitoso!", 
                        "message"=>"La merma ha sido registrada con éxito"
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No logramos crear cuenta por pagar!", 
                        "message"=>"Hubo un problema interno al intentar el registro de la merma.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                        ];
    }
    print_r(json_encode($response));
}, "registrar_merma");

//UPLOAD ARCHIVOS AL REPOSITORIO DE APP CONTABILIDAD KUBOTIX
$router->map( 'POST', "$entidad/upload_archivos/", function(){
    global $global_repopath;
    $carpeta = ""; //Variable que contendrá la carpeta que deberá estar dentro de repo->kubotix-> ...

    //En base a un parámetro folder de la url de llamada al servicio, se define que carpeta se tomará para almacenar el archivo [NO DEBEN DUPLICARSE].
    switch($_REQUEST["folder"])
    {
        case 'g':
            $carpeta = "inventario-generales";
            break;
        default:
            $response["response"] = "error";
            $response["message"] = "Carpeta no disponible";
            echo json_encode($response);
            die();
    }
    $output_dir = $global_repopath."/kubotix/".$carpeta;
    
    if(isset($_FILES["myFile"]))
    {
        $response = array();

        if(!is_array($_FILES["myFile"]["name"]))
        {
            set_time_limit(0);

            // DEFAULT NAME
            $file = $_FILES["myFile"]["name"];

            // CHANGE NAME
            if (isset($_REQUEST["name"]) && $_REQUEST["name"] != "") {
                $file = $_REQUEST["name"];
            }

            // VALIDATE NAME
            if ($file == "") {
                $response["response"] = "error";
                $response["message"] = "No se pudo guardar el archivo";
                echo json_encode($response);
                die();
            }

            // FORMAT NAME
            $fileName = str_replace(" ", "_", $file);
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $fileName = str_replace(".webp", "", $fileName);
            $fileName = $fileName . md5(date("YmdHisu").uniqid()) . "." . $ext;

            // CHECK IF FILE EXISTS
            if (file_exists($output_dir . "/" . $fileName)) {
                $response["response"] = "error";
                $response["message"] = "El archivo ya existe";
                echo json_encode($response);
                die();
            }

            $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

            if ($moved) {
                $response["response"] = "ok";
                $response["message"] = "El archivo se ha guardado correctamente";
                $response["filename"] = $fileName;
                echo json_encode($response);
            } else {
                $response["response"] = "error";
                $response["message"] = "No se guardó el archivo";
                echo json_encode($response);
            }
        }
        else
        {
            $response["response"] = "error";
            $response["message"] = "No se aceptan multiples archivos";
            echo json_encode($response);
            die();
        }
    }
}, $entidad."_upload_archivos_inventario");

//============== INSERTAR PRODUCTOS COMPUESTOS MASIVAMENTE DE UN EXCEL =================

$router->map('POST', "$entidad/productos/carga_masiva_productos_compuestos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);
    $response = array();

    $productos_registro = $data["PRODUCTOS_REGISTRO"];
    $productos_registro_categoria = $data["PRODUCTOS_REGISTRO_CATEGORIA"];

    $codigo_error = "";
    $mensaje_error = "";

    // Arrays para almacenar IDs y relaciones
    $productos_insertados = [];
    $insumos_procesados = [];

    $respuesta = $database->action(function($database) use (&$INSTANCIA, $productos_registro, $productos_registro_categoria, &$codigo_error, &$mensaje_error, $USUARIO, &$productos_insertados, &$insumos_procesados)
    {   
        
        // FASE 1: Insertar productos principales 
        if($productos_registro)
        {
            foreach ($productos_registro as $producto)
            {
                if($database->has("TBL_KUBOTIX_INVENTARIO_CATEGORIAS", ['ID' => $producto["ID_CATEGORIA"]]))
                {
                    if(!$database->has("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", ['SKU' => trim($producto["SKU"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
                    {
                        // Determinar si es producto compuesto
                        $es_compuesto = (isset($producto["INSUMOS"]) && !empty($producto["INSUMOS"])) ? 1 : 0;
                        
                        $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CATEGORIA" => $producto["ID_CATEGORIA"],
                                "ID_PROVEEDOR" => $producto["ID_PROVEEDOR"],
                                "SKU" => trim($producto["SKU"]),
                                "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"],
                                "DESCRIPCION" => $producto["DESCRIPCION"],
                                "PRECIO_REFERENCIA" => $producto["PRECIO_REFERENCIA"] ?? null,
                                "COSTO_REFERENCIA" => $producto["COSTO_REFERENCIA"] ?? null,
                                "USO" => "COMERCIAL",
                                "ES_COMPUESTO" => $es_compuesto,
                                "USUARIO_CREACION" => $USUARIO,
                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                        
                        $id_nuevo_producto = $database->id();
                        $productos_insertados[trim($producto["SKU"])] = $id_nuevo_producto;
                        
                        // Agregar características extras del producto
                        if(isset($producto["extras"]) && $producto["extras"])
                        {
                            foreach ($producto["extras"] as $extra)
                            {
                                $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS",
                                    [
                                        "ID_PRODUCTO" => $id_nuevo_producto,
                                        "ID_CARACTERISTICA" => $extra["ID"],
                                        "DETALLE" => $extra["VALOR"]
                                    ]
                                );
                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    return false;
                                }
                            }
                        }
                        
                        // Almacenar insumos para procesamiento posterior
                        if($es_compuesto && isset($producto["INSUMOS"]))
                        {
                            $insumos_procesados[$id_nuevo_producto] = $producto["INSUMOS"];
                        }
                    }
                    else
                    {
                        // Si el producto ya existe, obtener su ID para procesar insumos
                        $producto_existente = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                                                [
                                                                    "ID"
                                                                ], 
                                                                [
                                                                    'SKU' => trim($producto["SKU"]), 
                                                                    'ID_INSTANCIA'=>$INSTANCIA, 
                                                                    'ARCHIVADO' => "0"
                                                                ]
                        );
                        
                        if($producto_existente && isset($producto["INSUMOS"]) && !empty($producto["INSUMOS"]))
                        {
                            // Actualizar ES_COMPUESTO si tiene insumos
                            $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                [
                                                    "ES_COMPUESTO" => 1
                                                ],
                                                [
                                                    "ID" => $producto_existente["ID"]
                                                ]
                            );
                            
                            $insumos_procesados[$producto_existente["ID"]] = $producto["INSUMOS"];
                        }
                    }
                }
                else
                {
                    $codigo_error = "INT-002";
                    $mensaje_error = "La categoría asignada a <strong>".$producto["NOMBRE_PRODUCTO"]."</strong> no existe.";
                    return false;
                }
                // Después de determinar si es compuesto
                if(!$database->has("TBL_KUBOTIX_COMPRAS_PROVEEDORES", ['ID' => $producto["ID_PROVEEDOR"]]))
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "El proveedor con ID <strong>".$producto["ID_PROVEEDOR"]."</strong> no existe para el producto <strong>".$producto["NOMBRE_PRODUCTO"]."</strong>";
                    return false;
                }
            }
        }

        // Procesar productos con categorías
        if($productos_registro_categoria)
        {
            foreach ($productos_registro_categoria as $producto)
            {
                if(!$database->has("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", ['SKU' => trim($producto["SKU"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
                {
                    $categoria = $database->get("TBL_KUBOTIX_INVENTARIO_CATEGORIAS", 
                                                    [
                                                        "ID","NOMBRE_CORTO_CATEGORIA"
                                                    ], 
                                                    [
                                                        "CLAVE_INTERNA_CATEGORIA" => $producto["CLAVE_INTERNA_CATEGORIA"], 
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0"
                                                    ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }

                    if($categoria)
                    {
                        if($categoria["NOMBRE_CORTO_CATEGORIA"] != $producto["NOMBRE_CORTO_CATEGORIA"])
                        {
                            $codigo_error = "INT-003";
                            $mensaje_error = "La clave de la categoría <strong>".$producto["NOMBRE_CORTO_CATEGORIA"]."</strong> existe, favor de asignar una clave diferente a esta categoria.";
                            return false;
                        }
                        else
                        {
                            $id_categoria_x_asignar = $categoria["ID"];

                        }
                    }
                    else
                    {
                        $database->insert("TBL_KUBOTIX_INVENTARIO_CATEGORIAS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "NOMBRE_CORTO_CATEGORIA" => $producto["NOMBRE_CORTO_CATEGORIA"],
                                                "NOMBRE_LARGO_CATEGORIA" => $producto["NOMBRE_LARGO_CATEGORIA"],
                                                "CLAVE_INTERNA_CATEGORIA" => $producto["CLAVE_INTERNA_CATEGORIA"],
                                                "USUARIO_CREACION" => $USUARIO,
                                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                        $id_categoria_x_asignar = $database -> id();
                    }
                    $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_CATEGORIA" => $id_categoria_x_asignar,
                                            "ID_PROVEEDOR" => $producto["ID_PROVEEDOR"],
                                            "SKU" => trim($producto["SKU"]),
                                            "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"],
                                            "DESCRIPCION" => $producto["DESCRIPCION"],
                                            "USUARIO_CREACION" => $USUARIO,
                                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                    
                    $id_nuevo_producto = $database->id();
                    // Agregar las caracteristicas extras del producto
                    if($producto["extras"])
                    {
                        foreach ($producto["extras"] as $extra)
                        {
                            $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS", 
                                                [
                                                    "ID_PRODUCTO" => $id_nuevo_producto,
                                                    "ID_CARACTERISTICA" => $extra["ID"],
                                                    "DETALLE" => $extra["VALOR"]
                                                ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                        }
                    }
                }
            }
        }

        // FASE 2: Procesar insumos y crear relaciones 
        foreach($insumos_procesados as $id_producto_compuesto => $insumos)
        {
            foreach($insumos as $insumo)
            {
                $id_insumo = null;
                
                // Buscar si el insumo ya existe por SKU
                $insumo_existente = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                                    [
                                                        "ID", "USO"
                                                    ],
                                                    [
                                                        "SKU" => $insumo["SKU_INSUMO"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0"
                                                    ]
                );

                // Si no existe por SKU, buscar por nombre
                if(!$insumo_existente) 
                {
                    $insumo_existente = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                                        [
                                                            "ID", "USO"
                                                        ],
                                                        [
                                                            "NOMBRE_PRODUCTO" => $insumo["NOMBRE_INSUMO"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0"
                                                        ]
                    );
                }
                
                if($insumo_existente)
                {
                    // Verificar que sea de tipo INSUMO
                    if($insumo_existente["USO"] !== "INSUMO")
                    {
                        $codigo_error = "INT-004";
                        $mensaje_error = "El producto <strong>".$insumo["NOMBRE_INSUMO"]."</strong> existe pero no es de tipo INSUMO.";
                        return false;
                    }
                    $id_insumo = $insumo_existente["ID"];
                }
                else
                {
                    
                    // Obtener categoría por defecto para insumos o usar la del producto compuesto
                    $categoria_insumo = $database->get("TBL_KUBOTIX_INVENTARIO_CATEGORIAS", 
                                                        [
                                                            "ID"
                                                        ], 
                                                        [
                                                            "NOMBRE_CORTO_CATEGORIA" => "INSUMOS",
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0"
                                                        ]
                    );
                    
                    // Obtener información del producto principal (categoría y proveedor)
                    $producto_info = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                                    [
                                                        "ID_CATEGORIA", "ID_PROVEEDOR"
                                                    ], 
                                                    [
                                                        "ID" => $id_producto_compuesto, "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                    );

                    // Si no existe categoría de insumos, usar la del producto principal
                    if(!$categoria_insumo)
                    {
                        $categoria_insumo = ["ID" => $producto_info["ID_CATEGORIA"]];
                    }
                    
                    $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_CATEGORIA" => $categoria_insumo["ID"],
                                            "SKU" => $insumo["SKU_INSUMO"],
                                            "NOMBRE_PRODUCTO" => $insumo["NOMBRE_INSUMO"],
                                            "ID_PROVEEDOR" => $producto_info["ID_PROVEEDOR"],
                                            "USO" => "INSUMO",
                                            "ES_COMPUESTO" => 0,
                                            "USUARIO_CREACION" => $USUARIO,
                                            "UNIDAD_MEDIDA" => $insumo["UNIDAD_MEDIDA"] ?? null
                                        ]
                    );
                    
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = "Error al crear el insumo: " . $error_info[2];
                        return false;
                    }
                    
                    $id_insumo = $database->id();
                }
                
                // FASE 3: Crear relación en TBL_KUBOTIX_PRODUCTOS_COMPOSICION 
                
                // Validar que no sea auto-referencia
                if($id_producto_compuesto == $id_insumo)
                {
                    $codigo_error = "INT-005";
                    $mensaje_error = "Un producto no puede ser insumo de sí mismo.";
                    return false;
                }
                
                // Validar cantidad
                $cantidad = floatval(str_replace(',', '.', $insumo["CANTIDAD_NECESARIA"]));
                if(!isset($insumo["CANTIDAD_NECESARIA"]) || $cantidad <= 0)
                {
                    $codigo_error = "INT-006";
                    $mensaje_error = "La cantidad necesaria para el insumo <strong>".$insumo["NOMBRE_INSUMO"]."</strong> debe ser mayor a 0.";
                    return false;
                }
                
                // Verificar si ya existe la relación
                $relacion_existente = $database->has("TBL_KUBOTIX_PRODUCTOS_COMPOSICION", 
                                                        [
                                                            "ID_PRODUCTO_COMPUESTO" => $id_producto_compuesto,
                                                            "ID_PRODUCTO_INSUMO" => $id_insumo
                                                        ],
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "USUARIO_CREACION" => $USUARIO
                                                        ]
                );
                
                if($relacion_existente)
                {
                    // Actualizar cantidad si ya existe
                    $database->update("TBL_KUBOTIX_PRODUCTOS_COMPOSICION",
                                        [
                                            "CANTIDAD_NECESARIA" => floatval(str_replace(',', '.', $insumo["CANTIDAD_NECESARIA"])),
                                            "UNIDAD_MEDIDA" => $insumo["UNIDAD_MEDIDA"]
                                        ],
                                        [
                                            "ID_PRODUCTO_COMPUESTO" => $id_producto_compuesto,
                                            "ID_PRODUCTO_INSUMO" => $id_insumo,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "USUARIO_CREACION" => $USUARIO
                                        ]
                    );
                }
                else
                {
                    // Insertar nueva relación
                    $database->insert("TBL_KUBOTIX_PRODUCTOS_COMPOSICION",
                                        [
                                            "ID_PRODUCTO_COMPUESTO" => $id_producto_compuesto,
                                            "ID_PRODUCTO_INSUMO" => $id_insumo,
                                            "CANTIDAD_NECESARIA" => floatval(str_replace(',', '.', $insumo["CANTIDAD_NECESARIA"])),
                                            "UNIDAD_MEDIDA" => $insumo["UNIDAD_MEDIDA"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "USUARIO_CREACION" => $USUARIO
                                        ]
                    );
                }
                
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = "Error al crear la relación del insumo: " . $error_info[2];
                    return false;
                }
            }
        }
        
        return true;
        
    }, true); 

    // Generar respuesta
    if($respuesta)
    {
        // Contar productos e insumos procesados
        $total_productos = count($productos_insertados);
        $total_insumos = 0;
        foreach($insumos_procesados as $insumos) 
        {
            $total_insumos += count($insumos);
        }
        
        $mensaje_exito = "Se procesaron exitosamente:<br>";
        $mensaje_exito .= "• <strong>$total_productos</strong> productos nuevos<br>";
        $mensaje_exito .= "• <strong>$total_insumos</strong> relaciones de insumos";
        
        $response = ["response"=>"success", 
                    "title" => "¡Operación exitosa!", 
                    "message"=> $mensaje_exito];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", 
                    "title" => "¡No logramos crear la carga masiva de productos compuestos!", 
                    "message"=>"Hubo un problema interno al intentar guardar los productos y sus insumos.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"];
        print_r(json_encode($response));
    }
    
}, $entidad."insert_producto_compuesto_x_carga_masiva");

// **********************************************************************************
// ************************************ EDITORIALES **********************************
// **********************************************************************************

    // ================ GET ALL EDITORIALES ================= 

        $router->map( 'GET', "$entidad/all_editoriales/", function(){
            global $database, $INSTANCIA;

            $response = array();

            $select = "*";

            $from = "TBL_KUBOTIX_INVENTARIO_EDITORIALES";

            $where = [
                        "TBL_KUBOTIX_INVENTARIO_EDITORIALES.ID_INSTANCIA" => $INSTANCIA, 
                        "TBL_KUBOTIX_INVENTARIO_EDITORIALES.ARCHIVADO" => 0
                    ];

            if(isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
                $busqueda = $_GET['busqueda'];
                $where["OR"] = [
                    "TBL_KUBOTIX_INVENTARIO_EDITORIALES.NOMBRE[~]" => $busqueda,
                    "TBL_KUBOTIX_INVENTARIO_EDITORIALES.DESCRIPCION[~]" => $busqueda,
                    "TBL_KUBOTIX_INVENTARIO_EDITORIALES.LOGO[~]" => $busqueda
                ];
            }
            
            $where["ORDER"] = ["TBL_KUBOTIX_INVENTARIO_EDITORIALES.NOMBRE" => "ASC"];

            $results = $database->select($from, $select, $where);
            $total = $database->count($from, $select ,$where);

            $response["response"] = "ok";
            $response["data"] = $results;
            $response["total"] = $total;

            print_r(json_encode($response));

        }, $entidad."get_all_editoriales");
        

    // ================ INSERT EDITORIAL ==================
        
        $insert_editorial = new InsertDBOperation("TBL_KUBOTIX_INVENTARIO_EDITORIALES",[]);
        $insert_editorial->add_external_value("USUARIO_CREACION", $USUARIO);
        $insert_editorial->add_external_value("ID_INSTANCIA", $INSTANCIA);
        $router->map("POST","$entidad/editorial/",function() { 
            global $insert_editorial, $database;
            $response = $insert_editorial->execute();
            print_r(json_encode($response));
        }, $entidad."_insert_editorial");

    // ================ UPDATE EDITORIAL ================= 

        $update_editorial = new UpdateDBOperation("TBL_KUBOTIX_INVENTARIO_EDITORIALES", [], "ID");
        $update_editorial->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
        $router->map( 'PUT', "$entidad/editorial/", function(){
            global $update_editorial, $database;
            $response = $update_editorial->execute();
            print_r(json_encode($response));
        }, $entidad."_update_editorial");

    // ================ GET SINGLE EDITORIAL ================= 

        $get_single_editorial = new GetByDBOperation("TBL_KUBOTIX_INVENTARIO_EDITORIALES");
        $get_single_editorial->columns ="*";
        $get_single_editorial->where = ["ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0];
        $router->map( 'GET', "$entidad/editorial_by_id/", function(){
            global $get_single_editorial;
            $response = $get_single_editorial->execute();
            print_r(json_encode($response));
        }, $entidad."_get_single_editorial");


    // ================ DELETE EDITORIAL ==================
        
        $eliminar_editorial = new UpdateDBOperation("TBL_KUBOTIX_INVENTARIO_EDITORIALES", [], "ID");
        $eliminar_editorial->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
        $eliminar_editorial->add_external_value("ARCHIVADO", 1);
        $router->map("PUT","$entidad/delete_editorial/",function() { 
            global $eliminar_editorial, $database;
            $response = $eliminar_editorial->execute();
            print_r(json_encode($response));
        }, $entidad."delete_editorial");

?>
