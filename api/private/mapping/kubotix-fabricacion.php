<?php

$entidad = "private/kubotix/fabricacion";


// ******************************************************************************************
// **************************** ORDENES DE FABRICACIÓN *****************************
// ******************************************************************************************

/** endpoint: GET private/kubotix/fabricacion/ordenes_fabricacion/
 * params:  busqueda, cliente, almacen, status, fecha_inicial, fecha_final, pagina, registros_pagina
 * output:  array JSON con listado de órdenes de fabricación paginado (solo activas)
 */
$router->map('GET', "$entidad/ordenes_fabricacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$ordenes)
    {
        // Parámetros de búsqueda
        $busqueda = $_REQUEST["busqueda"];
        $cliente = $_REQUEST["cliente"];
        $almacen = $_REQUEST["almacen"];
        $status = $_REQUEST["status"];
        $fecha_inicial = $_REQUEST["fecha_inicial"];
        $fecha_final = $_REQUEST["fecha_final"];
        $pagina = $_REQUEST["pagina"];
        $registros_pagina = $_REQUEST["registros_pagina"];

        // Construir WHERE para contar total
        $where_count = "TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ARCHIVADO = 0";

        // Filtros de búsqueda
        if ($busqueda != 'null' && $busqueda != '') {
            $where_count .= " AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.CODIGO LIKE '%".$busqueda."%'";
        }
        if ($cliente != 'null' && $cliente != '') {
            $where_count .= " AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_CLIENTE = ".$cliente;
        }
        if ($almacen != 'null' && $almacen != '') {
            $where_count .= " AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_ALMACEN = ".$almacen;
        }
        if ($status != 'null' && $status != '') {
            $where_count .= " AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_STATUS = ".$status;
        }
        if ($fecha_inicial != 'null' && $fecha_inicial != '') {
            $where_count .= " AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.FECHA_INICIO_PLANEADA >= '".$fecha_inicial."'";
        }
        if ($fecha_final != 'null' && $fecha_final != '') {
            $where_count .= " AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.FECHA_INICIO_PLANEADA <= '".$fecha_final."'";
        }

        // Contar total de registros
        $total_registros = $database->query("SELECT COUNT(*) as total FROM TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION WHERE ".$where_count)->fetch(PDO::FETCH_ASSOC)["total"];
        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Construir consulta principal con JOINs
        $sql = "SELECT 
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.CODIGO,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_CLIENTE,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_ALMACEN,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_ORDEN_VENTA,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_STATUS,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.FECHA_INICIO_PLANEADA,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.FECHA_INICIO_REAL,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.FECHA_FIN_PLANEADA,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.FECHA_FIN_REAL,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.COMENTARIOS,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.COMENTARIOS_RECHAZADA,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.DETALLE_CARGADO,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.FECHA_CREACION,
                    TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS CLIENTE,
                    TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN AS ALMACEN,
                    TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE AS STATUS
                FROM TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION
                LEFT JOIN TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                LEFT JOIN TBL_KUBOTIX_INVENTARIO_ALMACENES ON TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_ALMACEN = TBL_KUBOTIX_INVENTARIO_ALMACENES.ID
                LEFT JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                WHERE ".$where_count."
                ORDER BY TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.FECHA_CREACION DESC";

        // Agregar paginación
        if ($pagina != 'null' && $registros_pagina != 'null' && $pagina > 0 && $registros_pagina > 0) 
        {
            $sql .= " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
            
            $lista_ordenes = $database->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BD-000002 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        $ordenes = [
            "num_total" => $total_registros,
            "data" => $lista_ordenes
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $ordenes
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
                                    "RUTA_SERVICIO" => "GET::/ordenes_fabricacion/",
                                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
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
}, $entidad."_get_ordenes_fabricacion");

/** endpoint: GET private/kubotix/fabricacion/orden_fabricacion/
 * params:  id
 * output:  objeto JSON con datos de la orden de fabricación específica
 */
$router->map('GET', "$entidad/orden_fabricacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$orden)
    {
        $id_orden = $_REQUEST["id"];

        if (!$id_orden) 
        {
            $codigo_error = "INT-001";
            $mensaje_error = "El ID de la orden es obligatorio";
            $tipo_error = "VALIDACION";
            return false;
        }

        $orden = $database->query("SELECT 
                                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.*,
                                    TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS CLIENTE,
                                    TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN AS ALMACEN,
                                    TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE AS STATUS
                                FROM TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION
                                LEFT JOIN TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                LEFT JOIN TBL_KUBOTIX_INVENTARIO_ALMACENES ON TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_ALMACEN = TBL_KUBOTIX_INVENTARIO_ALMACENES.ID
                                LEFT JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                WHERE TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ID = ".$database->quote($id_orden)."
                                AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION.ARCHIVADO = 0")->fetch(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000003 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (!$orden)
        {
            $codigo_error = "INT-002";
            $mensaje_error = "La orden de fabricación no existe o fue eliminada";
            $tipo_error = "VALIDACION";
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
                        "data" => $orden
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
                                    "RUTA_SERVICIO" => "GET::/orden_fabricacion/",
                                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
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
}, $entidad."_get_orden_fabricacion");

/** endpoint: POST private/kubotix/fabricacion/orden_fabricacion/
 * params:  objeto JSON con datos de la orden de fabricación
 * output:  objeto JSON con resultado de la creación
 */
$router->map('POST', "$entidad/orden_fabricacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$codigo_autogenerado)
    {
        // Obtener datos del body
        $json_data = file_get_contents('php://input');
        $datos = json_decode($json_data, true);

        // Validaciones básicas
        if (!isset($datos["ID_CLIENTE"]) || empty($datos["ID_CLIENTE"])) 
        {
            $codigo_error = "INT-001";
            $mensaje_error = "El cliente es obligatorio";
            $tipo_error = "VALIDACION";
            return false;
        }

        if (!isset($datos["ID_ALMACEN"]) || empty($datos["ID_ALMACEN"])) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "El almacén es obligatorio";
            $tipo_error = "VALIDACION";
            return false;
        }

        // Generación del folio consecutivo para órdenes de fabricación
        // Verificar si existe la combinación ID_INSTANCIA - ID_ALMACEN en la tabla de folios
        $existe_folio = $database->get("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_FOLIOS", "CONSECUTIVO",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ALMACEN" => $datos["ID_ALMACEN"]
            ]);
        
        if (!$existe_folio) {
            // Si no existe: insertar un nuevo registro con CONSECUTIVO = 1
            $database->insert("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_FOLIOS", 
                [ // INSERT
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ALMACEN" => $datos["ID_ALMACEN"]
                ]);
        }
        
        // Obtener el CONSECUTIVO
        $folio = $database->get("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_FOLIOS", "CONSECUTIVO",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ALMACEN" => $datos["ID_ALMACEN"]
            ]);
        
        // Obtener la CLAVE del Almacén
        $clave_almacen = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACENES", "CLAVE",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $datos["ID_ALMACEN"]
            ]);

        // Rellenar de ceros a la izquierda el folio
        $folio = str_pad($folio, 6, "0", STR_PAD_LEFT);

        // Generar el código: OF (Orden Fabricación) + CLAVE Almacén + CONSECUTIVO a 6 CIFRAS
        $codigo_autogenerado = "OF-".$clave_almacen."-".$folio;

        // Insertar registro
        $data_insert = $database->insert("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION", 
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "CODIGO" => $codigo_autogenerado,
                                                "ID_CLIENTE" => $datos["ID_CLIENTE"],
                                                "ID_ALMACEN" => $datos["ID_ALMACEN"],
                                                "ID_STATUS" => $datos["ID_STATUS"],
                                                "FECHA_INICIO_PLANEADA" => $datos["FECHA_INICIO_PLANEADA"],
                                                "FECHA_FIN_PLANEADA" => $datos["FECHA_FIN_PLANEADA"],
                                                "COMENTARIOS" => $datos["COMENTARIOS"],
                                                "USUARIO_CREACION" => $USUARIO,
                                                "ARCHIVADO" => 0
                                            ]
        );

        // Validar error de inserción
        if ($database->error()[2]) 
        {
            $codigo_error = "BD-000004 | ".$database->error()[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Incrementar en 1 el folio utilizado
        $database->update("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_FOLIOS", 
            [
                "CONSECUTIVO[+]" => 1
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ALMACEN" => $datos["ID_ALMACEN"]
            ]
        );

        // Validar error de actualización del folio
        if ($database->error()[2]) 
        {
            $codigo_error = "BD-000005 | ".$database->error()[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden de fabricación creada exitosamente!",
                        "message" => "La orden de fabricación ha sido creada correctamente con el código: $codigo_autogenerado"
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
                                    "RUTA_SERVICIO" => "POST::/orden_fabricacion/",
                                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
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
                            "title" =>  "No se pudo crear la orden de fabricación",
                            "message" => "No se pudo crear la orden de fabricación <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo crear la orden de fabricación",
                            "message" => "No se pudo crear la orden de fabricación. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_create_orden_fabricacion");

/** endpoint: PUT private/kubotix/fabricacion/orden_fabricacion/
 * params:  objeto JSON con datos de la orden de fabricación (incluye ID)
 * output:  objeto JSON con resultado de la actualización
 */
$router->map('PUT', "$entidad/orden_fabricacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        // Obtener datos del body
        $json_data = file_get_contents('php://input');
        $datos = json_decode($json_data, true);

        // Validar que existe el ID
        if (!isset($datos["ID"])) 
        {
            $codigo_error = "INT-001";
            $mensaje_error = "El ID es obligatorio para actualizar";
            $tipo_error = "VALIDACION";
            return false;
        }

        // Validar que el registro existe y está activo
        $existe = $database->has("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID" => $datos["ID"],
                                    "ARCHIVADO" => 0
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

        if (!$existe)
        {
            $codigo_error = "INT-002";
            $mensaje_error = "La orden de fabricación no existe o fue eliminada";
            $tipo_error = "VALIDACION";
            return false;
        }

        // Actualizar registro
        $data_update = $database->update("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION", 
                                            [
                                                "ID_CLIENTE" => $datos["ID_CLIENTE"],
                                                "ID_ALMACEN" => $datos["ID_ALMACEN"],
                                                "ID_STATUS" => $datos["ID_STATUS"],
                                                "FECHA_INICIO_PLANEADA" => $datos["FECHA_INICIO_PLANEADA"],
                                                "FECHA_FIN_PLANEADA" => $datos["FECHA_FIN_PLANEADA"],
                                                "COMENTARIOS" => $datos["COMENTARIOS"],
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $datos["ID"]
                                            ]
        );

        // Validar error de actualización
        if ($database->error()[2]) 
        {
            $codigo_error = "BD-000005 | ".$database->error()[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden de fabricación actualizada exitosamente!",
                        "message" => "La orden de fabricación ha sido actualizada correctamente"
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
                                    "RUTA_SERVICIO" => "PUT::/orden_fabricacion/",
                                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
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
                            "title" =>  "No se pudo actualizar la orden de fabricación",
                            "message" => "No se pudo actualizar la orden de fabricación <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar la orden de fabricación",
                            "message" => "No se pudo actualizar la orden de fabricación. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_update_orden_fabricacion");

/** endpoint: DELETE private/kubotix/fabricacion/orden_fabricacion/
 * params:  id (ID de la orden a eliminar)
 * output:  objeto JSON con resultado del borrado lógico
 */
$router->map('DELETE', "$entidad/orden_fabricacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        $id_eliminar = $_REQUEST["id"];

        // Validar que el registro existe y está activo
        $existe = $database->has("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id_eliminar,
            "ARCHIVADO" => 0  // Solo registros activos
        ]);

        if (!$existe)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "La orden de fabricación no existe o ya fue eliminada";
            $tipo_error = "VALIDACION";
            return false;
        }

        // BORRADO LÓGICO - Cambiar ARCHIVADO = 1
        $data_update = $database->update("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION", 
            [
                "ARCHIVADO" => 1,  // Marcar como eliminado
                "USUARIO_ACTUALIZACION" => $USUARIO
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $id_eliminar
            ]
        );

        // Validar error de actualización
        if ($database->error()[2]) 
        {
            $codigo_error = "BD-000006 | ".$database->error()[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden de fabricación eliminada exitosamente!",
                        "message" => "La orden de fabricación ha sido eliminada correctamente"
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
                                    "RUTA_SERVICIO" => "DELETE::/orden_fabricacion/",
                                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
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
                            "title" =>  "No se pudo eliminar la orden de fabricación",
                            "message" => "No se pudo eliminar la orden de fabricación <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo eliminar la orden de fabricación",
                            "message" => "No se pudo eliminar la orden de fabricación. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_delete_orden_fabricacion");

// ******************************************************************************************
// **************************** ENDPOINTS AUXILIARES *****************************
// ******************************************************************************************

/** endpoint: GET private/kubotix/fabricacion/lista/status_ordenes/
 * params:  none
 * output:  array JSON con listado de status disponibles
 */
$router->map('GET', "$entidad/lista/status_ordenes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$status_ordenes)
    {
        $status_ordenes = $database->select(   "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0",
                                                "TIPO" => "FABRICACION",
                                                'ORDER' => ['ID' => 'ASC',]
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

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $status_ordenes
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
                                    "RUTA_SERVICIO" => "GET::/lista/status_ordenes/",
                                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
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
}, $entidad."_get_all_status_ordenes");

/** endpoint: GET private/kubotix/fabricacion/all_clientes/
 * params:  none
 * output:  array JSON con listado de clientes activos
 */
$router->map('GET', "$entidad/all_clientes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$clientes)
    {
        $clientes = $database->select("TBL_KUBOTIX_COMERCIAL_CLIENTES", "*", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ORDER" => ["NOMBRE" => "ASC"]
        ]);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000008 | ".$error_info[1];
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
                        "data" => $clientes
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
                                    "RUTA_SERVICIO" => "GET::/all_clientes/",
                                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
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
}, $entidad."_get_all_clientes");


// ================ GET WORKFLOWS ORDENES FABRICACION (AUTO-INSERT PREDETERMINADOS SI NO EXISTEN) ================
    $router->map('GET', "$entidad/all_workflows_ordenes_fabricacion/", function () {
        global $database, $INSTANCIA, $USUARIO;
        // VARIABLES DE RESPUESTA
        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $lista_workflows = [];

        // ACCIÓN PRINCIPAL
        $respuesta = $database->action(function ($database) use (&$lista_workflows, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) 
        {
            // BUSCAR SI EXISTEN WORKFLOWS PARA ESTA INSTANCIA
            $lista_workflows = $database->select("TBL_KUBOTIX_FABRICACION_WORKFLOW_STEPS", "*", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0",
                                                        'ORDER' => ['ORDEN' => 'ASC']
                                                    ]
            );
            // SI NO EXISTE NINGUNO, LOS CREAMOS
            if (empty($lista_workflows)) 
            {
                $pasos_default =    [
                                        "CREADO" => 1,
                                        "PROCESO" => 2,
                                        "FINALIZADO" => 3,
                                    ];
                // CONSULTA INSERT 
                foreach ($pasos_default as $nombre => $orden) 
                {
                    $insertado = $database->insert("TBL_KUBOTIX_FABRICACION_WORKFLOW_STEPS", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "NOMBRE" => $nombre,
                                                        "ORDEN" => $orden,
                                                        "ARCHIVADO" => 0,
                                                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                                                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),                                        
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
                    );

                    if (!$insertado) 
                    {
                        $error_info = $database->error();
                        $codigo_error = "BDS-000043 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "INSERCIÓN SQL";
                        return false;
                    }
                }
                // VOLVER A CONSULTAR DESPUÉS DE INSERTAR
                $lista_workflows = $database->select("TBL_KUBOTIX_FABRICACION_WORKFLOW_STEPS", "*", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0",
                                                        'ORDER' => ['ORDEN' => 'ASC']
                                                    ]
                );
            }
            // VERIFICAR ERROR EN LA CONSULTA FINAL
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000044 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        }, true);
        // RESPUESTA EXITOSA
        if (!$mensaje_error) {
            $response = [
                            "response" => "success",
                            "title" => "Workflows obtenidos correctamente",
                            "message" => "Se obtuvieron los pasos de workflow de órdenes de fabricación",
                            "data" => $lista_workflows,
                            "TOTAL_REGISTROS" => count($lista_workflows),
                        ];
        } 
        // LOG DE ERRORES
        else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "TIPO" => $tipo_error,
                                                        "CODIGO" => $codigo_error,
                                                        "DESCRIPCION" => $mensaje_error,
                                                        "RUTA_SERVICIO" => "GET::/all_workflows_ordenes_fabricacion/",
                                                        "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                                        "USUARIO_INCIDENCIA" => $USUARIO,
                                                    ]
                );
                if ($database->error()[2]) return false;
                $id_error = $database->id();
                return true;
            }, true);

            if (!$respuesta_log_errores) 
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener workflows",
                                "message" => "No se pudo obtener la lista de workflows debido a un error interno <br><br> 
                                            <b> Contacte a su administrador o soporte y facilite el 
                                            <u>número de seguimiento: </u> 
                                            <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            } 
            else 
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener workflows",
                                "message" => "No se pudo obtener la lista de workflows debido a un error interno <br>
                                            <b>CODIGO: " . $codigo_error . "</b><br>
                                            <b>MENSAJE: " . $mensaje_error . "</b><br>
                                            <strong>Contacte a su administrador o soporte con esta información.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_all_workflows_ordenes_fabricacion");


// ================ INSERT WORKFLOW ORDENES FABRICACION ================= 
    $router->map('POST', "$entidad/post_workflows_ordenes_fabricacion/", function ()
    {
        global $database, $INSTANCIA, $USUARIO;
        // VARIABLES
        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $id_error = null;
        $errors = [];
        // LEER Y DECODIFICAR PUT
        $json = file_get_contents("php://input");
        $objeto = json_decode($json);

        // ACTION 
        $respuesta = $database->action(function ($database) use ($objeto, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$errors) {
            // VALIDACIONES
            if (empty($objeto->NOMBRE) || trim($objeto->NOMBRE) === '') 
            {
                $errors[] = "El campo 'NOMBRE' es obligatorio.";
            } 
            elseif (strlen($objeto->NOMBRE) > 150) 
            {
                $errors[] = "El nombre no debe exceder 150 caracteres.";
            }
            // ERROR EN CASO DE NO CUMPLIR LAS VALIDACIONES
            if (count($errors) > 0) 
            {
                $codigo_error = "VALID-001";
                $mensaje_error = implode(" | ", $errors);
                $tipo_error = "VALIDACIÓN";
                return false;
            }
            // OBTENER EL MÁXIMO ORDEN ACTUAL PARA LA INSTANCIA
            $max_orden = $database->max("TBL_KUBOTIX_FABRICACION_WORKFLOW_STEPS", "ORDEN", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
            );
            // SI NO HAY REGISTROS, max_orden SERA NULL, SE PONE 0
            $nuevo_orden = is_null($max_orden) ? 1 : intval($max_orden) + 1;            
            // CONSULTA PRINCIPAL
            $insertado = $database->insert("TBL_KUBOTIX_FABRICACION_WORKFLOW_STEPS", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "NOMBRE" => trim($objeto->NOMBRE),
                                                        "ORDEN" => $nuevo_orden,
                                                        "ARCHIVADO" => 0,
                                                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                                                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
            );
            // VERIFICAR ERROR EN LA CONSULTA
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000043 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "INSERCIÓN SQL";
                return false;
            }
            return true;
        }, true);
        // RESPUESTA EXITOSA
        if ($respuesta) 
        {
            $response = [
                            "response" => "success",
                            "title" => "Inserción exitosa",
                            "message" => "El paso fue insertado correctamente al workflow."
                        ];
        } 
        else if ($tipo_error === "VALIDACIÓN") 
        {
            $response = [
                            "response" => "validacion",
                            "title" => "Errores de validación",
                            "message" => "Corrige los siguientes errores y vuelve a intentarlo:",
                            "errors" => explode(" | ", $mensaje_error)
                        ];
        }
        // LOG DE ERRORES
        else 
        {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) 
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "TIPO" => $tipo_error,
                                                        "CODIGO" => $codigo_error,
                                                        "DESCRIPCION" => $mensaje_error,
                                                        "RUTA_SERVICIO" => "POST::/post_workflows_ordenes_fabricacion/",
                                                        "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                                        "USUARIO_INCIDENCIA" => $USUARIO,
                                                    ]
                );
                if ($database->error()[2]) return false;
                $id_error = $database->id();
                return true;
            }, true);

            if (!$respuesta_log_errores) 
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al insertar el paso",
                                "message" => "No se pudo insertar el paso por un error interno <br><br>
                                    <b> Contacte a su administrador o soporte y facilite el 
                                    <u>número de seguimiento: </u> 
                                    <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            } 
            else 
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al insertar el paso",
                                "message" => "Ocurrió un error interno durante la inserción <br>
                                    <b>CODIGO: " . $codigo_error . "</b><br>
                                    <b>MENSAJE: " . $mensaje_error . "</b><br>
                                    <strong>Contacte a su administrador o soporte con esta información.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_post_workflows_ordenes_fabricacion");

// ================ PUT WORKFLOW ORDENES FABRICACION =================
    $router->map('PUT', "$entidad/put_workflows_ordenes_fabricacion/", function () {
        global $database, $INSTANCIA, $USUARIO;
        // VARIABLES
        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $id_error = null;
        $errors = [];
        // LEER Y DECODIFICAR PUT
        $json = file_get_contents("php://input");
        $objeto = json_decode($json);

        // ACTION
        $respuesta = $database->action(function ($database) use ($objeto, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$errors) 
        {
            // VALIDACIONES
            if (empty($objeto->NOMBRE) || trim($objeto->NOMBRE) === '') 
            {
                $errors[] = "El campo 'NOMBRE' es obligatorio.";
            } 
            elseif (strlen($objeto->NOMBRE) > 150) 
            {
                $errors[] = "El nombre no debe exceder 150 caracteres.";
            }
            if (count($errors) > 0) 
            {
                $codigo_error = "VALID-001";
                $mensaje_error = implode(" | ", $errors);
                $tipo_error = "VALIDACIÓN";
                return false;
            }
            // CONSULTA DE ACTUALIZACIÓN
            $actualizado = $database->update("TBL_KUBOTIX_FABRICACION_WORKFLOW_STEPS", 
                                                    [
                                                        "NOMBRE" => trim($objeto->NOMBRE),
                                                        "ORDEN" => intval($objeto->ORDEN),
                                                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ], 
                                                        [
                                                            "AND" => 
                                                            [
                                                                "ID" => $objeto->ID,
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000044 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "ACTUALIZACIÓN SQL";
                return false;
            }
            return true;
        }, true);
        // RESPUESTA EXITOSA
        if ($respuesta) 
        {
            $response = [
                            "response" => "success",
                            "title" => "Actualización exitosa",
                            "message" => "El paso fue actualizado correctamente."
                        ];
        } 
        elseif ($tipo_error === "VALIDACIÓN") 
        {
            $response = [
                            "response" => "validacion",
                            "title" => "Errores de validación",
                            "message" => "Corrige los siguientes errores:",
                            "errors" => explode(" | ", $mensaje_error)
                        ];
        }
        // LOG DE ERRORES
        else {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) 
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "TIPO" => $tipo_error,
                                                        "CODIGO" => $codigo_error,
                                                        "DESCRIPCION" => $mensaje_error,
                                                        "RUTA_SERVICIO" => "PUT::/put_workflows_ordenes_fabricacion/",
                                                        "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                                        "USUARIO_INCIDENCIA" => $USUARIO,
                                                    ]
                );
                if ($database->error()[2]) return false;
                $id_error = $database->id();
                return true;
            }, true);

            if (!$respuesta_log_errores) 
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al actualizar el paso",
                                "message" => "No se pudo actualizar por un error interno<br><br>
                                    <b> Contacte a su administrador y facilite el número de seguimiento: </b>
                                    <span class='font-size-h4 text-dark'>" . $id_error . "</span>"
                            ];
            } 
            else 
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al actualizar el paso",
                                "message" => "Ocurrió un error interno durante la actualización<br>
                                    <b>CODIGO: " . $codigo_error . "</b><br>
                                    <b>MENSAJE: " . $mensaje_error . "</b><br>
                                    <strong>Contacte a soporte con esta información.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_put_workflows_ordenes_fabricacion");

// ================ DELETE FABRICACION WORKFLOW STEP ================= 
    $router->map('DELETE', "$entidad/delete_workflows_ordenes_fabricacion/[i:id]", function($id) {
        global $database, $INSTANCIA, $USUARIO;
        // VARIABLES
        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $id_error = null;

        // ACTION 
        $respuesta = $database->action(function($database) use ($id, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error) 
        {
            // BORRADO LÓGICO
            $delete_step = $database->update("TBL_KUBOTIX_FABRICACION_WORKFLOW_STEPS", 
                                                    [
                                                        "ARCHIVADO" => 1,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                                                    ],
                                                        [
                                                            "ID" => $id,
                                                            "ID_INSTANCIA" => $INSTANCIA
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000027 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "BORRADO LÓGICO SQL";
                return false;
            }
            return true;
        }, true);
        // RESPUESTA EXITOSA
        if ($respuesta) 
        {
            $response = [
                            "response" => "success",
                            "title" => "Paso archivado correctamente",
                            "message" => "El paso del workflow fue archivado (borrado lógico) correctamente."
                        ];
        } 
        // LOG DE ERRORES
        else 
        {
            $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) 
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "TIPO" => $tipo_error,
                                                        "CODIGO" => $codigo_error,
                                                        "DESCRIPCION" => $mensaje_error,
                                                        "RUTA_SERVICIO" => "DELETE::/delete_workflows_ordenes_fabricacion/[i:id]",
                                                        "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                                        "USUARIO_INCIDENCIA" => $USUARIO,
                                                    ]
                );
                if ($database->error()[2]) return false;
                $id_error = $database->id();
                return true;
            }, true);

            if (!$respuesta_log_errores) 
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al archivar el paso",
                                "message" => "No se pudo archivar el paso por un error interno <br><br>
                                            <b> Contacte a su administrador o soporte y facilite el 
                                            <u>número de seguimiento: </u> 
                                            <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            } 
            else 
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al archivar el paso",
                                "message" => "Ocurrió un error interno durante el archivado <br>
                                            <b>CODIGO: $codigo_error</b><br>
                                            <b>MENSAJE: $mensaje_error</b><br>
                                            <strong>Contacte a su administrador o soporte con esta información.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_delete_workflows_ordenes_fabricacion");

// ******************************************************************************************
// **************************** DETALLE DE ORDENES DE FABRICACIÓN *****************************
// ******************************************************************************************

/** endpoint: GET private/kubotix/fabricacion/detalle_orden_fabricacion/
 * params:  id_orden
 * output:  array JSON con listado de productos del detalle de la orden
 */
$router->map('GET', "$entidad/detalle_orden_fabricacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $resultado_data = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$resultado_data)
    {
        $id_orden = $_REQUEST["id_orden"];

        if (!$id_orden) 
        {
            $codigo_error = "INT-001";
            $mensaje_error = "El ID de la orden es obligatorio";
            $tipo_error = "VALIDACION";
            return false;
        }

        // Verificar que la orden existe y pertenece a la instancia
        $existe_orden = $database->has("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id_orden,
            "ARCHIVADO" => 0
        ]);

        if (!$existe_orden)
        {
            $codigo_error = "INT-002";
            $mensaje_error = "La orden de fabricación no existe o fue eliminada";
            $tipo_error = "VALIDACION";
            return false;
        }

        // Consultar detalle de productos
        $sql = "SELECT 
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.ID,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.ID_ORDEN_FABRICACION,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.ID_PRODUCTO_INVENTARIO,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.CANTIDAD_SOLICITADA,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.CANTIDAD_FABRICADA,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.PROGRESO,
                    TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.COMENTARIOS,
                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU
                FROM TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE
                LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.ID_PRODUCTO_INVENTARIO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                WHERE TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.ID_ORDEN_FABRICACION = ".$database->quote($id_orden)."
                AND TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.ARCHIVADO = 0
                ORDER BY TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE.FECHA_CREACION ASC";

        $detalle_productos = $database->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        // Validación de errores de BD
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BD-000007 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resultado_data = $detalle_productos;

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "title" => "Detalle de la orden de fabricación obtenido correctamente",
            "message" => "Se ha obtenido el detalle de la orden de fabricación correctamente",
            "data" => $resultado_data
        ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) 
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", 
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TIPO" => $tipo_error,
                                                    "CODIGO" => $codigo_error,
                                                    "DESCRIPCION" => $mensaje_error,
                                                    "RUTA_SERVICIO" => "GET::/detalle_orden_fabricacion/",
                                                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
                                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                                ]
            );
            if ($database->error()[2]) return false;
            $id_error = $database->id();
            return true;
        }, true);

        if (!$respuesta_log_errores) 
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener el detalle de la orden de fabricación",
                            "message" => "No se pudo obtener el detalle de la orden de fabricación por un error interno <br><br>
                                        <b> Contacte a su administrador o soporte y facilite el 
                                        <u>número de seguimiento: </u> 
                                        <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        } 
        else 
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener el detalle de la orden de fabricación",
                            "message" => "Ocurrió un error interno durante la obtención del detalle de la orden de fabricación <br>
                                        <b>CODIGO: $codigo_error</b><br>
                                        <b>MENSAJE: $mensaje_error</b><br>
                                        <strong>Contacte a su administrador o soporte con esta información.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_detalle_orden_fabricacion");


/** endpoint: GET private/kubotix/fabricacion/status_ordenes/
 * params:  none
 * output:  array JSON con listado de status disponibles para órdenes
 */
$router->map('GET', "$entidad/status_ordenes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $resultado_data = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$resultado_data)
    {
        // Consultar status de órdenes
        $sql = "SELECT 
                    ID,
                    NOMBRE,
                    DESCRIPCION
                FROM TBL_KUBOTIX_ORDENES_CATALOGO_STATUS
                WHERE ARCHIVADO = 0
                ORDER BY NOMBRE ASC";

        $status_ordenes = $database->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        // Validación de errores de BD
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BD-000011 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resultado_data = $status_ordenes;

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "title" => "Status de órdenes obtenidos correctamente",
            "message" => "Se han obtenido los status de órdenes correctamente",
            "data" => $resultado_data
        ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) 
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", 
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "TIPO" => $tipo_error,
                                                    "CODIGO" => $codigo_error,
                                                    "DESCRIPCION" => $mensaje_error,
                                                    "RUTA_SERVICIO" => "GET::/status_ordenes/",
                                                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
                                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                                ]
            );
            if ($database->error()[2]) return false;
            $id_error = $database->id();
            return true;
        }, true);

        if (!$respuesta_log_errores) 
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los status de órdenes",
                            "message" => "No se pudo obtener los status de órdenes por un error interno <br><br>
                                        <b> Contacte a su administrador o soporte y facilite el 
                                        <u>número de seguimiento: </u> 
                                        <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        } 
        else 
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los status de órdenes",
                            "message" => "Ocurrió un error interno durante la obtención de los status de órdenes <br>
                                        <b>CODIGO: $codigo_error</b><br>
                                        <b>MENSAJE: $mensaje_error</b><br>
                                        <strong>Contacte a su administrador o soporte con esta información.</strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_get_status_ordenes");
    
/** endpoint: POST private/kubotix/fabricacion/crear_orden_desde_salida/
 * params:  id_orden_salida, productos_en_carga (array JSON)
 * output:  objeto JSON con resultado de la creación de la orden de fabricación
 */
$router->map('POST', "$entidad/crear_orden_desde_salida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $codigo_autogenerado = null;
    $id_orden_fabricacion = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$codigo_autogenerado, &$id_orden_fabricacion)
    {
        // Obtener datos del body
        $json_data = file_get_contents('php://input');
        $datos = json_decode($json_data, true);

        // Validaciones básicas
        if (!isset($datos["id_orden_salida"]) || empty($datos["id_orden_salida"])) 
        {
            $codigo_error = "INT-001";
            $mensaje_error = "El ID de la orden de salida es obligatorio";
            $tipo_error = "VALIDACION";
            return false;
        }

        if (!isset($datos["productos_en_carga"]) || empty($datos["productos_en_carga"])) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "Los productos en carga son obligatorios";
            $tipo_error = "VALIDACION";
            return false;
        }

        $id_orden_salida = $datos["id_orden_salida"];
        $productos_en_carga = $datos["productos_en_carga"];

        // Verificar que la orden de salida existe y pertenece a la instancia
        $orden_salida = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", 
                                        [
                                            "ID", 
                                            "ID_CLIENTE", 
                                            "ID_ALMACEN_SALIDA", 
                                            "CODIGO_INTERNO", 
                                            "DETALLE_CARGADO"
                                        ], 
                                        [
                                            "ID" => $id_orden_salida,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
        );

        if (!$orden_salida) 
        {
            $codigo_error = "INT-003";
            $mensaje_error = "La orden de salida no existe o fue eliminada";
            $tipo_error = "VALIDACION";
            return false;
        }

        if($orden_salida["DETALLE_CARGADO"] != 0)
        {
            $codigo_error = "INT-004";
            $mensaje_error = "El detalle de la orden de salida ya ha sido cargado";
            $tipo_error = "VALIDACION";
            return false;
        }

        $database -> update( "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                [
                                    "DETALLE_CARGADO" => "1",
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID" => $id_orden_salida
                                ]
        );

        if($database->error()[2])
        {
            $codigo_error = "BD-000001 | ".$database->error()[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Verificar que no se haya creado ya una orden de fabricación para esta orden de salida
        $existe_orden_fabricacion = $database->has("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION", 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $id_orden_salida,
                "ARCHIVADO" => 0
            ]
        );

        if ($existe_orden_fabricacion) 
        {
            $codigo_error = "INT-004";
            $mensaje_error = "Ya existe una orden de fabricación para esta orden de salida";
            $tipo_error = "VALIDACION";
            return false;
        }

        // Generación del folio consecutivo para órdenes de fabricación
        $existe_folio = $database->get("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_FOLIOS", "CONSECUTIVO",         
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"]
            ]);
        
        if (!$existe_folio) {
            // Si no existe: insertar un nuevo registro con CONSECUTIVO = 1
            $database->insert("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_FOLIOS", 
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"]
                ]);
        }
        
        // Obtener el CONSECUTIVO
        $folio = $database->get("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_FOLIOS", "CONSECUTIVO",         
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"]
            ]);
        
        // Obtener la CLAVE del Almacén
        $clave_almacen = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACENES", "CLAVE",         
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $orden_salida["ID_ALMACEN_SALIDA"]
            ]);

        // Rellenar de ceros a la izquierda el folio
        $folio = str_pad($folio, 6, "0", STR_PAD_LEFT);

        // Generar el código: OF (Orden Fabricación) + CLAVE Almacén + CONSECUTIVO a 6 CIFRAS
        $codigo_autogenerado = "OF-".$clave_almacen."-".$folio;

        // Obtener el status por defecto para órdenes de fabricación (asumiendo que es 1 = Pendiente)
        $status_default = 1;

        // Insertar la orden de fabricación
        $database->insert("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION", 
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "CODIGO" => $codigo_autogenerado,
                "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"],
                "ID_ORDEN_VENTA" => $id_orden_salida,
                "ID_STATUS" => $status_default,
                "FECHA_INICIO_PLANEADA" => date('Y-m-d H:i:s'),
                "FECHA_FIN_PLANEADA" => date('Y-m-d H:i:s', strtotime('+7 days')),
                "COMENTARIOS" => "Orden de fabricación creada automáticamente desde orden de salida: " . $orden_salida["CODIGO_INTERNO"],
                "USUARIO_CREACION" => $USUARIO,
                "ARCHIVADO" => 0
            ]
        );

        // Validar error de inserción
        if ($database->error()[2]) 
        {
            $codigo_error = "BD-000001 | ".$database->error()[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_orden_fabricacion = $database->id();

        // Incrementar en 1 el folio utilizado
        $database->update("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_FOLIOS", 
            [
                "CONSECUTIVO[+]" => 1
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"]
            ]
        );

        // Validar error de actualización del folio
        if ($database->error()[2]) 
        {
            $codigo_error = "BD-000002 | ".$database->error()[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Insertar el detalle de la orden de fabricación
        foreach ($productos_en_carga as $producto) 
        {
            if($producto["CANTIDAD"] <= 0)
            {
                $codigo_error = "INT-006";
                $mensaje_error = "No se puede crear una orden de fabricación con un producto que no tiene cantidad a solicitar";
                $tipo_error = "VALIDACION";
                return false;
            }

            $database -> insert("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ORDEN_SALIDA" => $id_orden_salida,
                                    "ID_PRODUCTO" => $producto["ID"],
                                    "CANTIDAD_SOLICITADA" => $producto["CANTIDAD"],
                                    "COMENTARIOS" => $producto["COMENTARIOS"],
                                    "OBSERVACION" => $producto["OBSERVACION"]
                                ]
            );

            if($database->error()[2])
            {
                $codigo_error = "BD-000001 | ".$database->error()[1];
                $mensaje_error = $database->error()[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_detalle_orden_salida = $database->id();            

            //se inserta el detalle de la orden de fabricación pero solo se inserta el producto que se va a fabricar
            if($producto["CANTIDAD_A_SOLICITAR"] > 0)
            {
                // Insertar detalle de la orden de fabricación
                $database->insert("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE", 
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_ORDEN_FABRICACION" => $id_orden_fabricacion,
                        "ID_PRODUCTO_INVENTARIO" => $producto["ID"],
                        "ID_ORDEN_SALIDA_DETALLADA" => $id_detalle_orden_salida,
                        "CANTIDAD_SOLICITADA" => $producto["CANTIDAD_A_SOLICITAR"],
                        "CANTIDAD_FABRICADA" => 0,
                        "PROGRESO" => 0.00,
                        "COMENTARIOS" => "Producto: " . $producto["NOMBRE_PRODUCTO"] . " - SKU: " . $producto["SKU"],
                        "ARCHIVADO" => 0
                    ]
                );

                // Validar error de inserción del detalle
                if ($database->error()[2]) 
                {
                    $codigo_error = "BD-000003 | ".$database->error()[1];
                    $mensaje_error = $database->error()[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $id_detalle_orden_fabricacion = $database->id();

                
                $insumos_producto = $database->select("TBL_KUBOTIX_PRODUCTOS_COMPOSICION",
                                                        [
                                                            "ID_PRODUCTO_INSUMO",
                                                            "CANTIDAD_NECESARIA", 
                                                            "UNIDAD_MEDIDA"
                                                        ],
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_PRODUCTO_COMPUESTO" => $producto["ID"],
                                                            "ARCHIVADO" => 0
                                                        ]
                );

                if ($database->error()[2]) 
                {
                    $codigo_error = "BD-000004 | ".$database->error()[1];
                    $mensaje_error = $database->error()[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if (is_array($insumos_producto) && !empty($insumos_producto))
                {
                    foreach ($insumos_producto as $insumo) 
                    {
                        // Validaciones para CANTIDAD_NECESARIA
                        if (!isset($insumo["CANTIDAD_NECESARIA"]) || $insumo["CANTIDAD_NECESARIA"] === null) 
                        {
                            $codigo_error = "VAL-000001";
                            $mensaje_error = "La cantidad necesaria del insumo no puede estar vacía o ser nula";
                            $tipo_error = "VALIDACION";
                            return false;
                        }
    
                        if (!is_numeric($insumo["CANTIDAD_NECESARIA"])) 
                        {
                            $codigo_error = "VAL-000002";
                            $mensaje_error = "La cantidad necesaria del insumo debe ser un número válido";
                            $tipo_error = "VALIDACION";
                            return false;
                        }
    
                        if ($insumo["CANTIDAD_NECESARIA"] <= 0) 
                        {
                            $codigo_error = "VAL-000003";
                            $mensaje_error = "La cantidad necesaria del insumo debe ser mayor a 0";
                            $tipo_error = "VALIDACION";
                            return false;
                        }
    
                        // Calcular la cantidad total necesaria del insumo
                        $cantidad_total_insumo = $insumo["CANTIDAD_NECESARIA"] * $producto["CANTIDAD_A_SOLICITAR"];
                        
                        // Validar que la cantidad total calculada sea válida
                        if ($cantidad_total_insumo <= 0) 
                        {
                            $codigo_error = "VAL-000005";
                            $mensaje_error = "La cantidad total calculada del insumo debe ser mayor a 0";
                            $tipo_error = "VALIDACION";
                            return false;
                        }
    
                        // Insertar en la tabla de insumos de la orden de fabricación
                        $database->insert("TBL_KUBOTIX_FABRICACION_ORDEN_FABRICACION_DETALLE_INSUMOS", 
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_ORDEN_FABRICACION_DETALLE" => $id_detalle_orden_fabricacion,
                                                "ID_PRODUCTO_INSUMO" => $insumo["ID_PRODUCTO_INSUMO"],
                                                "CANTIDAD_NECESARIA" => $cantidad_total_insumo,
                                                "UNIDAD_MEDIDA" => $insumo["UNIDAD_MEDIDA"],
                                                "USUARIO_CREACION" => $USUARIO,
                                                "ARCHIVADO" => 0
                                            ]
                        );
    
                        // Validar error de inserción del insumo
                        if ($database->error()[2]) 
                        {
                            $codigo_error = "BD-000005 | ".$database->error()[1];
                            $mensaje_error = $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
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
            "title" => "¡Orden de fabricación creada exitosamente!",
            "message" => "La orden de fabricación ha sido creada correctamente con el código: $codigo_autogenerado",
            "data" => [
                "codigo_orden" => $codigo_autogenerado,
                "id_orden_fabricacion" => $id_orden_fabricacion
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
                    "RUTA_SERVICIO" => "POST::/crear_orden_desde_salida/",
                    "UBICACION_ARCHIVO" => "kubotix-fabricacion.php",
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
                "title" =>  "No se pudo crear la orden de fabricación",
                "message" => "Ocurrió un error interno durante la creación de la orden de fabricación <br>
                            <b>CODIGO: $codigo_error</b><br>
                            <b>MENSAJE: $mensaje_error</b><br>
                            <strong>Contacte a su administrador o soporte con esta información.</strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" =>  "No se pudo crear la orden de fabricación",
                "message" => "No se pudo crear la orden de fabricación por un error interno <br><br>
                            <b> Contacte a su administrador o soporte y facilite el 
                            <u>número de seguimiento: </u> 
                            <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_crear_orden_desde_salida");

?>