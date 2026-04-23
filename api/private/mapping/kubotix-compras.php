<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/kubotix/compras";
// SOP-000009 | - Para validaciones generales
// BDS-000005 | - Para problemas en la BD, nos ayudará a detectar el punto exacto donde está el problema

// ******************************************************************************************
// **************************** ORDENES DE ENTRADA DE MERCANCÍA *****************************
// ******************************************************************************************

// =============== GET SINGLE ORDEN ENTRADA (USO ESPECIFICO AL CARGAR VISTA DE DETALLE DE ORDEN DE COMPRA)==================
$router->map( 'GET', "$entidad/orden/entrada/", function(){
    global $database, $INSTANCIA;

    $orden = $database->get(   "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA", 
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
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.COMENTARIOS"
                                    ],
                                    [
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $_REQUEST["id_orden"],
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => "0"
                                    ]
    );

    if ($database->error()[2]) //Obtención de errores por ejecución de consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$orden) //Manejo de error si el intento es con una orden eliminada
    {
        $codigo_error = "INT_001";
        $mensaje_error = "Esta órden fue eliminada o no existe";
    }
    elseif($orden["STATUS"] != "CREADA" && $orden["STATUS"] != "APROBADA"  && $orden["STATUS"] != "SOLICITADA"  && $orden["STATUS"] != "ATENDIDA" ) //Manejo de restricciones según los estados que presenta una orden
    {
        if($orden["STATUS"] == "RECHAZADA")
        {
            $codigo_error = "INT_002";
            $mensaje_error ="¡No puedes cargarle detalle a una orden que ya fue rechazada!";
        }
        elseif($orden["STATUS"] == "COMPLETADA" || $orden["STATUS"] == "PROCESANDO" || $orden["STATUS"] == "TRANSPORTE")
        {
            $codigo_error = "INT_003";
            $mensaje_error = "Después de la confirmación ya no se puede modificar la carga del detalle de una entrada";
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

}, $entidad."_get_single_orden_entrada");

// =============== GET SINGLE ORDEN ENTRADA (USO ESPECIFICO AL CARGAR VISTA DE DETALLE DE ORDEN DE COMPRA)==================
$router->map( 'GET', "$entidad/orden/entrada/validar_dar_entrada/", function(){
    global $database, $INSTANCIA;

    $orden = $database->get(   "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA", 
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
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.COMENTARIOS"
                                    ],
                                    [
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $_REQUEST["id_orden"],
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => "0"
                                    ]
    );

    if ($database->error()[2]) //Obtención de errores por ejecución de consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$orden) //Manejo de error si el intento es con una orden eliminada
    {
        $codigo_error = "INT_001";
        $mensaje_error = "Esta órden no existe, probablemente hubo pérdida de datos";
    }
    elseif($orden["ARCHIVADO"] != 0)
    {
        $codigo_error = "INT_002";
        $mensaje_error = "Esta órden fue eliminada anteriormente";
    }
    elseif($orden["STATUS"] == "RECIBIDA" || $orden["STATUS"] == "COMPLETADA")
    {
        $codigo_error = "INT_005";
        $mensaje_error = "Esta orden no tiene un estado para darle entrada";
    }
    elseif($orden["STATUS"] != "CREADA" && $orden["STATUS"] != "RECIBIDA" && $orden["STATUS"] != "CONFIRMADA" && $orden["STATUS"] != "ENVIADA" && $orden["STATUS"] != "TRANSPORTE" ) //Manejo de restricciones según los estados que presenta una orden
    {
        if($orden["STATUS"] == "RECHAZADA")
        {
            $codigo_error = "INT_003";
            $mensaje_error ="¡No puedes darle entrada a una orden que ya fue rechazada!";
        }
        else
        {
            $codigo_error = "INT_004";
            $mensaje_error = "Esta orden no tiene un estado para darle entrada ";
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

}, $entidad."_get_single_orden_and_validar_dar_entrada");


// =============== GET ALL ORDENES ENTRADA ==================
$router->map( 'GET', "$entidad/ordenes/entrada/", function(){
    global $database, $INSTANCIA;
    $ordenes_entrada = [];
    $where =[];
    $flujo_orden_compra = [];

    //Lectura de parámetros de filtrado
    $proveedor = $_REQUEST["proveedor"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $condigo_error = "";
    $mensaje_error = "";


    $respuesta = $database->action(function($database) use(&$ordenes_entrada, &$flujo_orden_compra, &$proveedor, &$almacen, &$fecha_incial, &$fecha_final, &$pagina, &$registros_pagina, &$codigo_error, &$mensaje_error, &$INSTANCIA)
    {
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
            $codigo_error = "INT_001";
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



        //Implementación dinámica de condiciones de la consulta
        $where = "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO = 0 ";
        $limit = "";
    
        if ($proveedor != 'null' && $proveedor != "") {
            $where .= " AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_PROVEEDOR = " . $database->quote($proveedor);
        }
        if ($almacen != 'null' && $almacen != '') {
            $where .= " AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA = " . $database->quote($almacen);
        }
        if ($fecha_incial != 'null' && $fecha_incial != "") {
            $where .= " AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION >= " . $database->quote($fecha_incial." 00:00:00");
        }
        if ($fecha_final != 'null' && $fecha_final != "" ) {
            $where .= " AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION <= " . $database->quote($fecha_final." 23:59:59");
        }
        if ($pagina != 'null' && $registros_pagina != 'null' ) {
            $limit = " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
        }
    
        $ordenes_entrada = $database->query("SELECT 
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`ID` AS `ID`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`CODIGO_INTERNO` AS `CODIGO`,
                                                    `TBL_KUBOTIX_COMPRAS_PROVEEDORES`.`ID` AS `ID_PROVEEDOR`,
                                                    `TBL_KUBOTIX_COMPRAS_PROVEEDORES`.`NOMBRE` AS `PROVEEDOR`,
                                                    `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`ID` AS `ID_ALMACEN`,
                                                    `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`NOMBRE_ALMACEN` AS `ALMACEN`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`FECHA_ELABORACION` AS `CREADO`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`FECHA_SOLICITUD` AS `SOLICITADO`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`FECHA_PROGRAMADA_RECEPCION` AS `PROGRAMADO_RECIBIDO`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`FECHA_RECIBIDO` AS `RECIBIDO`,
                                                    `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`ID` AS `ID_STATUS`,
                                                    `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`NOMBRE` AS `STATUS`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`DETALLE_CARGADO` AS `DETALLE_CARGADO`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`TIPO_INTENCION_PAGO`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`COMENTARIOS`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`PRECIO_UNIDAD_CARGADO`,
                                                CASE
                                                        WHEN (TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA - IFNULL(SUM(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA),0) - IFNULL(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS ,0 ) ) > 0 THEN true
                                                        ELSE false
                                                    END AS `EXIS_POR_COBRAR`
                                                
                                                
                                                FROM 
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA` 
                                                
                                                INNER JOIN 
                                                    `TBL_KUBOTIX_COMPRAS_PROVEEDORES` 
                                                    ON `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`ID_PROVEEDOR` = `TBL_KUBOTIX_COMPRAS_PROVEEDORES`.`ID` 
                                                INNER JOIN 
                                                    `TBL_KUBOTIX_INVENTARIO_ALMACENES` 
                                                    ON `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`ID_ALMACEN_ENTRADA` = `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`ID` 
                                                INNER JOIN 
                                                    `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS` 
                                                    ON `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`STATUS` = `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`ID`
                                                LEFT JOIN (
                                                    SELECT 
                                                        ID_PRODUCTO, 
                                                        ID_ORDEN_ENTRADA, 
                                                        COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                    FROM 
                                                        TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                    WHERE 
                                                        STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                    GROUP BY 
                                                        ID_PRODUCTO, ID_ORDEN_ENTRADA
                                                ) TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                ON 
                                                    TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID
                                                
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
                                                    TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID
                                                LEFT JOIN (
                                                    SELECT 
                                                        ID_ORDEN_ENTRADA,
                                                        COALESCE(SUM(CANTIDAD_RECIBIDA), 0) AS CANTIDAD_RECIBIDA
                                                    FROM 
                                                        TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE
                                                    GROUP BY 
                                                        ID_ORDEN_ENTRADA
                                                ) TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE
                                                ON 
                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID
                                                
                                                WHERE
                                                    ".$where."
                                                GROUP BY 
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`ID`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`CODIGO_INTERNO`,
                                                    `TBL_KUBOTIX_COMPRAS_PROVEEDORES`.`ID`,
                                                    `TBL_KUBOTIX_COMPRAS_PROVEEDORES`.`NOMBRE`,
                                                    `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`ID`,
                                                    `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`NOMBRE_ALMACEN`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`FECHA_ELABORACION`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`FECHA_SOLICITUD`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`FECHA_PROGRAMADA_RECEPCION`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`FECHA_RECIBIDO`,
                                                    `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`ID`,
                                                    `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`NOMBRE`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`DETALLE_CARGADO`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`TIPO_INTENCION_PAGO`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`COMENTARIOS`,
                                                    `TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA`.`PRECIO_UNIDAD_CARGADO`
                                                ORDER BY 
                                                    `ID` DESC

                                                ".$limit.";"

        )->fetchAll( PDO::FETCH_ASSOC );

        if ($database->error()[2]) //Obtención de errores por ejecución de consulta
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        return true;
    }, true ,$ordenes_entrada, $proveedor, $almacen, $fecha_incial, $fecha_final, $pagina, $registros_pagina, $codigo_error, $mensaje_error, $INSTANCIA);

    
    
    if($respuesta)
    {
        $num_ordenes = count($ordenes_entrada); //Obtener total de registros (usado en paginaciones)

        $response["response"] = "success";
        $response["data"] = $ordenes_entrada;
        $response["NUM_ORDENES"] = $num_ordenes;
        $response["FLUJO_ORDEN_COMPRA"] = $flujo_orden_compra;
        
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["title" => "¡No logramos obtener las órdenes de entrada!", 
                    "message"=>"Hubo un problema interno al intentar obtener las órdenes de entrada.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la consulta nuevamente.</strong>"];
        
    }

    print_r(json_encode($response));
    
    

}, $entidad."_get_all_ordenes_entradas");



// =============== INSERT ORDEN ENTRADA ==================
$router->map( 'POST', "$entidad/orden/entrada/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $orden_entrada = file_get_contents('php://input');
    $orden_entrada = json_decode($orden_entrada, true);


    $id_orden_insertada = 0;
    $codigo_error = "";
    $mensaje_error = "";

    //Transacción de manejo de inserción de la orden de entrada
    $respuesta = $database->action(function($database) use ($orden_entrada, &$id_orden_insertada, &$codigo_error, &$mensaje_error, $INSTANCIA, &$codigo_autogenerado, $USUARIO) 

    {

        // A continuación se realiza la generación del código (folio) de la orden de compra
        // Se describe el algoritmo aquí: https://clevercloudmx.atlassian.net/browse/CCK-201
        $existe_folio = $database->get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_FOLIOS", "CONSECUTIVO",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PROVEEDOR" => $orden_entrada["ID_PROVEEDOR"],
                "ID_ALMACEN" => $orden_entrada["ID_ALMACEN_ENTRADA"]
            ]);
        //Verificar si existe la combinación ID_PROVEEDOR - ID_ALMACEN - ID_INSTANCIA en la tabla TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_FOLIOS
        if (!$existe_folio) {
            //Si no existe: insertar un nuevo registro con CONSECUTIVO = 1
            $database->insert("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_FOLIOS", 
                [ // INSERT
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PROVEEDOR" => $orden_entrada["ID_PROVEEDOR"],
                    "ID_ALMACEN" => $orden_entrada["ID_ALMACEN_ENTRADA"]
                ]);
        }
        // Obtener el CONSECUTIVO
        $folio = $database->get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_FOLIOS", "CONSECUTIVO",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PROVEEDOR" => $orden_entrada["ID_PROVEEDOR"],
                "ID_ALMACEN" => $orden_entrada["ID_ALMACEN_ENTRADA"]
            ]);
        // Obtener la CLAVE Proveedor
        $clave_proveedor = $database->get("TBL_KUBOTIX_COMPRAS_PROVEEDORES", "CLAVE",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $orden_entrada["ID_PROVEEDOR"]
            ]);
        // Obtener la CLAVE Almacen
        $clave_almacen = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACENES", "CLAVE",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $orden_entrada["ID_ALMACEN_ENTRADA"]
            ]);

        // Rellenar de ceros a la izquierda el folio
        $folio = str_pad($folio, 6, "0", STR_PAD_LEFT);

        //Generar el código CLAVE Proveedor + CLAVE Almacen + CONSECTIVO a 6 CIFRAS
        $codigo_autogenerado = "$clave_proveedor-$clave_almacen-$folio";

        // Insertar la orden
        $resultado = $database -> insert(   "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_PROVEEDOR" => $orden_entrada["ID_PROVEEDOR"],
                                                    "ID_ALMACEN_ENTRADA" => $orden_entrada["ID_ALMACEN_ENTRADA"],
                                                    "CODIGO_INTERNO" => $codigo_autogenerado,
                                                    "FECHA_SOLICITUD" => $orden_entrada["FECHA_SOLICITUD"],
                                                    "FECHA_PROGRAMADA_RECEPCION" => $orden_entrada["FECHA_PROGRAMADA_RECEPCION"],
                                                    "FECHA_RECIBIDO" => $orden_entrada["FECHA_RECIBIDO"],
                                                    "STATUS" => $orden_entrada["STATUS"],
                                                    "TIPO_INTENCION_PAGO" => $orden_entrada["TIPO_INTENCION_PAGO"],
                                                    "COMENTARIOS" => $orden_entrada["COMENTARIOS"],
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ]
        );

        if ($database->error()[2]) //Catch de errores al ejecutar consulta
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $id_orden_insertada = $database -> id();

        // Incrementar en 1 el folio utilizado
        $database->update("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_FOLIOS", 
            [
                "CONSECUTIVO[+]" => 1
            ],
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PROVEEDOR" => $orden_entrada["ID_PROVEEDOR"],
                "ID_ALMACEN" => $orden_entrada["ID_ALMACEN_ENTRADA"]
            ]);
        if ($database->error()[2]) //Catch de errores al ejecutar consulta
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        
        return true;
    }, true, $orden_entrada, $id_orden_insertada, $codigo_error, $mensaje_error, $INSTANCIA, $codigo_autogenerado);
    


    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Orden creada correctamente!",  "id" =>  $id_orden_insertada,
                    "message"=>"Tu orden fue creada exitosamente con el folio <br><strong>".$codigo_autogenerado."</strong>"];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos crear la orden de entrada!",
                    "message"=>"Hubo un problema interno al intentar crear tu oroden de entrada.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_insert_orden_entrada");



// =============== UPDATE ORDEN ENTRADA ==================
$router->map('PUT', "$entidad/orden/entrada/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $orden_entrada = file_get_contents('php://input');
    $orden_entrada = json_decode($orden_entrada, true);


    $id_orden_insertada = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($orden_entrada, &$id_orden_insertada, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $data_orden_actual = $database -> get ( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA","*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $orden_entrada["ID"],
                                                    "ARCHIVADO" => 0
                                                ]
        ); 
        if ($database->error()[2]) //Catch de errores al ejecutar consulta
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        // VALIDACION: Si alguna orden está completada o rechazada, unicamente debe aceptar cambios en el campo de comentarios
        $status = $database->get("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS",
                                    [
                                        "NOMBRE"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA, 
                                        "ID" => $data_orden_actual["STATUS"], 
                                        "TIPO" => "ENTRADA", 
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

        if($status["NOMBRE"] == "COMPLETADA" || $status["NOMBRE"] == "RECHAZADA")
        {
            $database -> update(   "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                    [
                                        "COMENTARIOS" => $orden_entrada["COMENTARIOS"],
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    [
                                        'ID' => $orden_entrada['ID']
                                    ]
            );

            if ($database->error()[2]) //Catch de errores al ejecutar consulta
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        else
        {
            $database -> update(   "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                    [
                                        "ID_PROVEEDOR" => $orden_entrada["ID_PROVEEDOR"],
                                        "ID_ALMACEN_ENTRADA" => $orden_entrada["ID_ALMACEN_ENTRADA"],
                                        "FECHA_SOLICITUD" => $orden_entrada["FECHA_SOLICITUD"],
                                        "FECHA_PROGRAMADA_RECEPCION" => $orden_entrada["FECHA_PROGRAMADA_RECEPCION"],
                                        "FECHA_RECIBIDO" => $orden_entrada["FECHA_RECIBIDO"],
                                        "STATUS" => $orden_entrada["STATUS"],
                                        "COMENTARIOS" => $orden_entrada["COMENTARIOS"],
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    [
                                        'ID' => $orden_entrada['ID']
                                    ]
            );

            if ($database->error()[2]) //Catch de errores al ejecutar consulta
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }

    return true;
    }, true);

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response = ["response"=>"success", "title" => "¡Orden actualizada correctamente!", 
                    "message"=>"Tu orden fue actualizada con éxito."];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la orden de entrada!", 
                    "message"=>"Hubo un problema interno al intentar actualizar tu orden de entrada.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_update_orden_entrada");


// =============== ELIMINAR LÓGICAMENTE ORDEN ENTRADA ==================
$router->map('DELETE', "$entidad/orden/entrada/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        //Se borra cambiando el campo archivado a 1, no físicamente
        $resultado = $database -> update( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                            [
                                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                                "ARCHIVADO" => "1"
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
        $response = ["response"=>"success", "title" => "¡Orden eliminada correctamente!", 
                    "message"=>"Tu orden fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos eliminar la orden de entrada!", 
                    "message"=>"Hubo un problema interno al intentar eliminar tu oroden de entrada.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_delete_orden_entrada");

// =============== RECHAZAR ORDEN DE ENTRADA ==================
$router->map('PUT', "$entidad/orden_entrada/rechazar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST['id_orden'];
    $comentarios_rechazo = $_REQUEST['COMENTARIOS_RECHAZADA'];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_orden, $comentarios_rechazo, &$codigo_interno) 
    {
        $codigo_interno = $database->get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                        [
                                            "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.STATUS" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.USUARIO_ENTRADA",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA",
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE (NOMBRE_STATUS)"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $id_orden,
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => 0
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

        if($codigo_interno["NOMBRE_STATUS"] == "RECHAZADA")
        {
            $codigo_error = "INT_001";
            $mensaje_error = "La orden de entrada ya se encuentra rechazada y no puede ser rechazada nuevamente.";
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }

        $estatus_rechazada = $database->get("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "ID",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "NOMBRE" => "RECHAZADA",
                                            "TIPO" => "ENTRADA",
                                            "ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000003 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //Actualizar el status de la orden de entrada a RECHAZADA
        $database->update("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                            [
                                "STATUS" => $estatus_rechazada,
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ],
                            [
                                "ID_INSTANCIA" => $INSTANCIA, 
                                "ID" => $id_orden, 
                                "ARCHIVADO" => 0
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000004 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //Validar si la orden de entrada ya se le dio entrada
        if($codigo_interno["USUARIO_ENTRADA"] != "")
        {
            $detalles = $database->select("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE","*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_ORDEN_ENTRADA" => $id_orden, 
                                                "ARCHIVADO" => 0
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BD-000000005 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach($detalles as $key => $dey)
            {
                $info_producto = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN","*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_PRODUCTO" => $dey["ID_PRODUCTO"],
                                                    "ID_ALMACEN" => $codigo_interno["ID_ALMACEN_ENTRADA"],
                                                    "ARCHIVADO" => 0
                                                ]
                ); // Se obtiene el nombre del nuevo estado asigando a la orden de venta.

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000006 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $nuevaExistencia = intval($info_producto["EXISTENCIAS"]) - intval($dey["CANTIDAD_RECIBIDA"]);

                if($nuevaExistencia < 0)
                {
                    $codigo_error = "INT_002";
                    $mensaje_error = "Hay algunos productos que no tienen existencia suficiente para realizar el rechazo de la orden de compra.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                    [
                                        "EXISTENCIAS" => $nuevaExistencia
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA, 
                                        "ID_ALMACEN" => $codigo_interno["ID_ALMACEN_ENTRADA"],
                                        "ID_PRODUCTO" => $dey["ID_PRODUCTO"],
                                        "ARCHIVADO" => 0
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000007 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $id = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", "ID",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA, 
                                            "ID_ALMACEN" => $codigo_interno["ID_ALMACEN_ENTRADA"], 
                                            "ID_PRODUCTO" => $dey["ID_PRODUCTO"], 
                                            "ARCHIVADO" => 0
                                        ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000008 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO_ALMACEN" => $id,
                                        "TIPO_MOVIMIENTO" => "SALIDA",
                                        "EXISTENCIA_ANTERIOR" => $info_producto["EXISTENCIAS"],
                                        "EXISTENCIA_NUEVA" => $nuevaExistencia,
                                        "CANTIDAD" => $dey["CANTIDAD_RECIBIDA"],
                                        "RESUMEN" => "Salida (devolución) por rechazo de orden de compra: ".$codigo_interno["CODIGO_INTERNO"],
                                        "COMENTARIOS" => $comentarios_rechazo,
                                        "HACIA" => $codigo_interno["ID_ALMACEN_ENTRADA"],
                                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                        "USUARIO_MOVIMIENTO" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000009 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        //validar si la orden de entrada tiene cuentas por pagar asociadas
        $cuentas = $database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                    [
                                        "ID_ORDEN_ENTRADA" => $id_orden,
                                        "ARCHIVADO" => 0, 
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
        ); 

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000010 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($cuentas) 
        {
            
            $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                [
                                    "STATUS" => "CANCELADA"
                                ],
                                [
                                    "ID_ORDEN_ENTRADA" => $id_orden,
                                    "ARCHIVADO" => 0, 
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BD-000000011 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        return true;
    }, true);
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden de entrada rechazada correctamente!",
                        "message" => "Tu orden de entrada fue rechazada con éxito. <br> <strong>Folio: </strong> <span class='font-size-h4 text-dark'>". $codigo_interno["CODIGO_INTERNO"] . "</span>",                      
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
                                    "RUTA_SERVICIO" => "PUT::/orden_entrada/rechazar/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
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
                            "title" =>  "No se pudo actualizar la orden de entrada",
                            "message" => "No se pudo actualizar la orden de entrada <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar la orden de entrada",
                            "message" => "No se pudo actualizar la orden de entrada. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."PUT_orden_entrada_rechazar");

// =============== COMPLETAR ORDEN DE ENTRADA ==================
$router->map('PUT', "$entidad/orden_entrada/completar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST['id_orden'];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_orden, &$codigo_interno) 
    {
        $codigo_interno = $database->get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                        [
                                            "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.STATUS" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.USUARIO_ENTRADA",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA",
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE (NOMBRE_STATUS)"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $id_orden,
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => 0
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

        if($codigo_interno["NOMBRE_STATUS"] == "COMPLETADA")
        {
            $codigo_error = "INT_001";
            $mensaje_error = "La orden de entrada ya se encuentra completada y no puede ser completada nuevamente.";
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }

        $estatus_completada = $database->get("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "ID",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "NOMBRE" => "COMPLETADA",
                                            "TIPO" => "ENTRADA",
                                            "ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000003 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //Actualizar el status de la orden de entrada a COMPLETADA
        $database->update("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                            [
                                "STATUS" => $estatus_completada,
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ],
                            [
                                "ID_INSTANCIA" => $INSTANCIA, 
                                "ID" => $id_orden, 
                                "ARCHIVADO" => 0
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000004 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden de entrada completada correctamente!",
                        "message" => "Tu orden de entrada fue completada con éxito. <br> <strong>Folio: </strong> <span class='font-size-h4 text-dark'>". $codigo_interno["CODIGO_INTERNO"] . "</span>",                      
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
                                    "RUTA_SERVICIO" => "PUT::/orden_entrada/completar/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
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
                            "title" =>  "No se pudo completar la orden de entrada",
                            "message" => "No se pudo completar la orden de entrada <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo completar la orden de entrada",
                            "message" => "No se pudo completar la orden de entrada. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."PUT_orden_entrada_completar");

// =============== CONFIRMAR ORDEN DE ENTRADA ==================
$router->map('PUT', "$entidad/orden_entrada/confirmar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST['id_orden'];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_orden, &$codigo_interno) 
    {
        $codigo_interno = $database->get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                        [
                                            "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.STATUS" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO",
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE (NOMBRE_STATUS)"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $id_orden,
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => 0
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

        if($codigo_interno["NOMBRE_STATUS"] == "CONFIRMADA")
        {
            $codigo_error = "INT_001";
            $mensaje_error = "La orden de entrada ya se encuentra confirmada y no puede ser confirmada nuevamente.";
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }

        $estatus_confirmada = $database->get("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "ID",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "NOMBRE" => "CONFIRMADA",
                                            "TIPO" => "ENTRADA",
                                            "ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000003 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //Actualizar el status de la orden de entrada a CONFIRMADA
        $database->update("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                            [
                                "STATUS" => $estatus_confirmada,
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ],
                            [
                                "ID_INSTANCIA" => $INSTANCIA, 
                                "ID" => $id_orden, 
                                "ARCHIVADO" => 0
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000004 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Orden de entrada confirmada correctamente!",
                        "message" => "Tu orden de entrada fue confirmada con éxito. <br> <strong>Folio: </strong> <span class='font-size-h4 text-dark'>". $codigo_interno["CODIGO_INTERNO"] . "</span>",                      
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
                                    "RUTA_SERVICIO" => "PUT::/orden_entrada/confirmar/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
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
                            "title" =>  "No se pudo confirmar la orden de entrada",
                            "message" => "No se pudo confirmar la orden de entrada <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo confirmar la orden de entrada",
                            "message" => "No se pudo confirmar la orden de entrada. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."PUT_orden_entrada_confirmar");

// =============== GET CATALOGO DE STATUS DE UNA ORDEN DE ENTRADA  ==================
$router->map( 'GET', "$entidad/lista/status_ordenes/", function(){
    global $database, $INSTANCIA;
    //lectura de parámetros de filtrado
    $status_nombre = $_REQUEST["status"]; //Se recibe el status de la orden de entrada que se quiere consultar
    
    $where = [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => "0",
        "TIPO" => "ENTRADA",
        'ORDER' => ['ID' => 'ASC',]
    ];
    
    if ($status_nombre != 'null' && $status_nombre != "") {
        $where["NOMBRE"] = $status_nombre;
    }

    $status = $database->select("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*", $where);

    //Agregar mensaje de error si no se encuentra el status
    if($status == null)
    {
        $codigo_error = "INT_001";
        $mensaje_error = "Hubo un error al intentar obtener el status de la orden de entrada solicitada";
    }

    if ($database->error()[2])
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $status;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["title" => "¡No logramos obtener el status de la orden de entrada!", 
                    "message"=>"Hubo un problema interno al intentar obtener el status de la orden de entrada.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>" ];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_lista_status_ordenes");



// =============== INSERT DETALLE DE ORDEN ENTRADA (CARGA INICIAL) ==================
$router->map( 'POST', "$entidad/orden/entrada/detalle/", function(){
    global $database, $INSTANCIA;

    $id_orden_entrada = $_REQUEST["id_orden_entrada"];
    $productos_orden_entrada = file_get_contents('php://input');
    $productos_orden_entrada = json_decode($productos_orden_entrada, true);

    $codigo_error = "";
    $mensaje_error = "";

    $resultado = $database -> get( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                    [
                                        "DETALLE_CARGADO"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID" => $id_orden_entrada
                                    ]
    );

    if ($resultado["DETALLE_CARGADO"] != 0) //Manejo en caso de querer cargar una segunda vez el detalle de la orden
    {
        $codigo_error = "INT_0001";
        $mensaje_error = "El acceso a esta página está prohibido, <strong style='font-size: 1.4em;'> ya se cargó el detalle antes </strong>. <br> Si se trata de un error contacte al administrador y comente su caso.";
    }
    elseif (!$id_orden_entrada || $id_orden_entrada=="") //Manejo en caso de que se vulnere la entrada o se mande nada
    {
        $codigo_error = "INT_0002";
        $mensaje_error = "No se ha recibido una órden válida, se vulneró el sistema. <br> Salga de esta página e inténtelo de nuevo";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($id_orden_entrada, $productos_orden_entrada, &$codigo_error, &$mensaje_error, $INSTANCIA)
        {
            //Se guarda en BD que el detalle ya está cargado
            $resultado = $database -> update( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                                [
                                                    "DETALLE_CARGADO" => "1",
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $id_orden_entrada
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Manejo de error por ejecución en BD
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            foreach ($productos_orden_entrada as $producto) 
            {
                if ($producto["CANTIDAD"]<=0) //Manejo de error en caso de mandar cantidades negativas (podría permitirse solo si se vulnera de alguna forma en capa de presentación)
                {
                    $codigo_error = "INT_0003";
                    $mensaje_error = "Se ha producido un error por vulneración al sistema o error en captura de datos(negativos), recarga la página y contacta a tu administrador";
                    return false;
                }

                $resultado = $database -> insert( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_ORDEN_ENTRADA" => $id_orden_entrada,
                                                        "ID_PRODUCTO" => $producto["ID"],
                                                        "CANTIDAD_SOLICITADA" => $producto["CANTIDAD"]
                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) //Manejo de error por ejecución en BD
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

            }

            return true;
        }, true, $productos_orden_entrada, $codigo_error, $mensaje_error, $INSTANCIA);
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
                    "message"=>"Hubo un problema interno al intentar cargar el detalle de productos a tu orden de entrada.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe entrar a esta página desde el menú de ordenes, incluso refrescar su sesión.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_insert_detalle_orden_entrada");


// =============== INSERT ORDEN ENTRADA DESDE EXCEL =========
$router->map('POST', "$entidad/orden/entrada/detalle-excel/", function(){
    global $database, $INSTANCIA;

    $id_orden_entrada = $_REQUEST["ID_ORDEN_ENTRADA"];
    $id_proveedor = $_REQUEST["ID_PROVEEDOR"];
    $productos_orden = file_get_contents('php://input');
    $productos_orden = json_decode($productos_orden, true);

    $codigo_error = "";
    $mensaje_error = "";
    
    $respuesta = $database->action(function($database) use ($id_orden_entrada, $productos_orden, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_proveedor)
    {
        //Comprueba que no se haya cargado detalles en la orden de compra
        $orden_entrada = $database->has( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                            [
                                                "DETALLE_CARGADO[!]" => "0",
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id_orden_entrada
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Manejo de error por ejecución en BD
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if ($orden_entrada) //Manejo en caso de querer cargar una segunda vez el detalle de la orden
        {
            $codigo_error = "INT_0001";
            $mensaje_error = "El acceso a esta página está prohibido, <strong style='font-size: 1.2em;'> ya se cargó el detalle antes </strong>. <br> Si se trata de un error contacte al administrador y comente su caso.";
            return false;
        }
        if (!$id_orden_entrada || $id_orden_entrada=="") //Manejo en caso de que se vulnere la entrada o se mande nada
        {
            $codigo_error = "INT_0002";
            $mensaje_error = "No se ha recibido una órden válida, se vulneró el sistema. <br> Salga de esta página e inténtelo de nuevo";
            return false;
        }
        if (!$id_proveedor || $id_proveedor=="") //Manejo en caso de que se vulnere la entrada o se mande nada
        {
            $codigo_error = "INT_0003";
            $mensaje_error = "No se ha recibido un proveedor válido, se vulneró el sistema. <br> Salga de esta página e inténtelo de nuevo";
            return false;
        }

        //Se guarda en BD que el detalle ya está cargado
        $resultado = $database->update( "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                            [
                                                "DETALLE_CARGADO" => "1",
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id_orden_entrada
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Manejo de error por ejecución en BD
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        

        foreach ($productos_orden as $producto_procesar) 
        {
            $producto = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "*", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA, 
                                            "SKU" => $producto_procesar["SKU"],
                                            "ID_PROVEEDOR" => $id_proveedor,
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
            if (!$producto)
            {
                $codigo_error = "INT_0002";
                $mensaje_error = "El producto con SKU: ".$producto["SKU"]." no se encuentra registrado en la base de datos";
                return false;
            }

            if (intval($producto_procesar["CANTIDAD"])<=0)
            {
                $codigo_error = "INT_0003";
                $mensaje_error = "La cantidad del producto: ".$producto["NOMBRE_PRODUCTO"]." no puede ser menor o igual a 0";
                return false;
            }
            if (floatval($producto_procesar["COSTO"]) <=0)
            {
                $codigo_error = "INT_0004";
                $mensaje_error = "El costo del producto: ".$producto["NOMBRE_PRODUCTO"]." no puede ser menor o igual a 0";
                return false;
            }
            if (floatval($producto_procesar["PRECIO"]) <=0)
            {
                $codigo_error = "INT_0005";
                $mensaje_error = "El precio del producto: ".$producto["NOMBRE_PRODUCTO"]." no puede ser menor o igual a 0";
                return false;
            }
            if(floatval($producto_procesar["COSTO"]) > floatval($producto_procesar["PRECIO"]))
            {
                $codigo_error = "INT_0006";
                $mensaje_error = "El costo del producto: ".$producto["NOMBRE_PRODUCTO"]." no puede ser mayor al precio de venta";
                return false;
            }

            $resultado = $database->insert("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE", 
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_ORDEN_ENTRADA" => $id_orden_entrada,
                                                "ID_PRODUCTO" => $producto["ID"],
                                                "CANTIDAD_SOLICITADA" => strval($producto_procesar["CANTIDAD"]),
                                                "COSTO_INDIVIDUAL" => strval($producto_procesar["COSTO"]),
                                                "PRECIO_VENTA_PUBLICO" => strval($producto_procesar["PRECIO"])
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

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response["response"] = "success";
        $response["title"] = "¡Carga de productos en la órden correctamente!";
        $response["message"] = "Tu orden tuvo una carga de productos totalmente correcta! Puedes revisar tu órden en la opción <strong> Revisar </strong> en la vista del menú principal de ordenes.";
        
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡No se pudo cargar el detalle a la orden!";
        $response["message"] = "Hubo un problema interno al intentar cargar el detalle de productos a tu orden de entrada.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe entrar a esta página desde el menú de ordenes, incluso refrescar su sesión.</strong>";
    }
    print_r(json_encode($response));

}, $entidad."_insert_detalle-excel_orden_entrada");

// GET DETALLE DE ORDEN DE COMPRA PARA DARLE ENTRADA A LA MERCANCÍA
$router->map( 'GET', "$entidad/orden/entrada/detalle/productos_x_entrar/", function(){
    global $database, $INSTANCIA;

    $orden = [];
    $id_orden = $_REQUEST["id_orden"];
    $permiso_ordene_compra = "";

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$id_orden, &$orden, &$permiso_ordene_compra, &$codigo_error, &$mensaje_error, $INSTANCIA)
    {
        //comprobar varible de configuracion del flujo de ordenes de compra
        $permiso_ordene_compra = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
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
        
        if ($database->error()[2]) //Obtención de errores por ejecución de consulta
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        //verificar si el flujo de ordenes de compra existe
        if (!$permiso_ordene_compra) {
            $codigo_error = "INT_001";
            $mensaje_error = "No se ha configurado el flujo de ordenes de compra";
            return false;
        }

        //Se obtiene el detalle de la orden de entrada
        $orden = $database->select(   "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE", 
                                        [
                                            "[><]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA" => ["ID_ORDEN_ENTRADA" => "ID"],
                                            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID_PROVEEDOR"],
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => [  "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID" => "ID_PRODUCTO", 
                                                                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA" => "ID_ALMACEN"
                                                                                            ]
                                        ],
                                        [
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_SOLICITADA",
                                            "COSTO_COMPRA_GUARDADO" =>Medoo\Medoo::raw("CASE 
                                            WHEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL IS NOT NULL AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL != 0.00 THEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL
                                            WHEN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA = 0.00 OR TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA IS NULL THEN IFNULL(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA, 0.00)
                                            ELSE TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA
                                        END"),
                                            "COSTO_ESPERADO" => Medoo\Medoo::raw("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_SOLICITADA * CASE 
                                            WHEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL IS NOT NULL AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL != 0.00 THEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL
                                            WHEN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA = 0.00 OR TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA IS NULL THEN IFNULL(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA, 0.00)
                                            ELSE TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA
                                        END"),
                                            "COSTO_TOTAL" => Medoo\Medoo::raw("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_SOLICITADA * CASE 
                                            WHEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL IS NOT NULL AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL != 0.00 THEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL
                                            WHEN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA = 0.00 OR TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA IS NULL THEN IFNULL(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA, 0.00)
                                            ELSE TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA
                                        END"),
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_SOLICITADA(CANTIDAD_RECIBIDA)",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA(CANTIDAD_PENDIENTE)",
    
                                            "PRECIO_VENTA_PUBLICO" => Medoo\Medoo::raw("CASE
                                            WHEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO IS NOT NULL AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO != 0.00 THEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO
                                            WHEN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA = 0.00 OR TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA IS NULL THEN IFNULL(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA, 0.00)
                                            ELSE TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA
                                        END"),
    
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INCIDENCIA",
                                            "COSTO_LLEGADO"=>Medoo\Medoo::raw("CASE 
                                            WHEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL IS NOT NULL AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL != 0.00 THEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL
                                            WHEN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA = 0.00 OR TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA IS NULL THEN IFNULL(TBL_KUBOTIX_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA, 0.00)
                                            ELSE TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA
                                        END"),
                                        ],
                                        [
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA" => $id_orden,
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO" => "0",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => "0",
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Obtención de errores por ejecución de consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        //verificar si la orden existe
        if (!$orden) {
            $codigo_error = "INT_002";
            $mensaje_error = "La orden de entrada no tiene productos";
            return false;
        }

        return true;
    }, true);


    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response["response"] = "success";
        $response["data"] = $orden;
        $response["permiso_ordene_compra"] = $permiso_ordene_compra;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["title" => "¡No logramos obtener el detalle de la orden de entrada!", 
                    "message"=>"Hubo un problema interno al intentar obtener el detalle de la orden de entrada.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar obtener el detalle de la orden de entrada nuevamente.</strong>"];
    }

    print_r(json_encode($response));

}, $entidad."_get_detalles_orde_productos_x_entrar");


// SERVICIO DE ENTRADA DE MERCANCÍA
$router->map( 'POST', "$entidad/orden/entrada/entrada_inventario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST["id_orden"];
    $productos_entrada = file_get_contents('php://input');
    $productos_entrada = json_decode($productos_entrada, true);
    $productos_entrada = $productos_entrada["PRODUCTOS"];

    $orden_entrada = $database->get(    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA",
                                            [
                                                "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"],
                                            ],
                                             "*",
                                            [
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $id_orden,
                                                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA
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
                    
                    

                    $data_status = "";
                    if($orden_entrada["NOMBRE"] == "CREADA")
                    {
                        $status_obj = $database->get('TBL_KUBOTIX_ORDENES_CATALOGO_STATUS', "*",
                                                            [
                                                                'NOMBRE' => "CREADA",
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
                            $codigo_error = "INT-006";
                            $mensaje_error ="No tienes un catálogo de status de ordenes cargado previamente, configura uno o contacta a soporte para que precarguen un catálogo de status para ordenes de entrada y/o salida";
                            return false;
                        }
                        $data_status = [
                            'STATUS' => $status_obj["ID"],
                            'PRECIO_UNIDAD_CARGADO' => 1,
                        ];
                    }
                    elseif ($orden_entrada["NOMBRE"] == "RECIBIDA")
                    {
                        $status_obj = $database->get('TBL_KUBOTIX_ORDENES_CATALOGO_STATUS', "*",
                                                            [
                                                                'NOMBRE' => "COMPLETADA",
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
                            $codigo_error = "INT-006";
                            $mensaje_error ="No tienes un catálogo de status de ordenes cargado previamente, configura uno o contacta a soporte para que precarguen un catálogo de status para ordenes de entrada y/o salida";
                            return false;
                        }

                        $data_status = [
                            'STATUS' => $status_obj["ID"],
                            'PRECIO_UNIDAD_CARGADO' => 1,
                            'FECHA_RECIBIDO' => Medoo\Medoo::raw('NOW()'),
                        ];
                    }
                        

                    $resultado = $database->update( 'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA',    
                                                        $data_status,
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

                    foreach ($productos_entrada as $producto)
                    {
                        if($orden_entrada["NOMBRE"] == "CREADA")
                        {
                            if($producto["CANTIDAD_RECIBIDA"] < 0)
                            {
                                $codigo_error = "INT-005";
                                $mensaje_error = "No puedes recibir cantidades negativas en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]." </strong>";
                                return false;
                            }
    
                            if($producto["COSTO_LLEGADO"] < 0)
                            {
                                $codigo_error = "INT-007";
                                $mensaje_error = "Costo inválido en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> (debe ser igual o mayor a 0)";
                                return false;
                            }
    
                            if($producto["PRECIO_VENTA_PUBLICO"] < 0)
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

                            if (!$producto_bd) //
                            {
                                $codigo_error = "INT-003";
                                $mensaje_error = "Este producto: ".$producto["NOMBRE_PRODUCTO"]." NO forma parte de esta orden de compra";
                                return false;
                            }

                             //Actualización de existencias
                            $resultado = $database->update('TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE',    
                                                                [
                                                                    'CANTIDAD_SOLICITADA'=> floatval($producto['CANTIDAD_RECIBIDA']),
                                                                    'COSTO_INDIVIDUAL' => floatval($producto['COSTO_LLEGADO']),
                                                                    'PRECIO_VENTA_PUBLICO' => floatval($producto['PRECIO_VENTA_PUBLICO'])
                                                                ],
                                                                [
                                                                    'ID' => $producto['ID'],
                                                                    'ID_INSTANCIA'=> $INSTANCIA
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
                        else if ($orden_entrada["NOMBRE"] == "RECIBIDA")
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
                            
                            if($producto["PRECIO_VENTA_PUBLICO"] <= $producto["COSTO_LLEGADO"])
                            {
                                $codigo_error = "INT-009";
                                $mensaje_error = "El precio de venta de  <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> no puede ser menor al costo de entrada";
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

                            if (!$producto_bd) //
                            {
                                $codigo_error = "INT-003";
                                $mensaje_error = "Este producto: ".$producto["NOMBRE_PRODUCTO"]." NO forma parte de esta orden de compra";
                                return false;
                            }

                             //Actualización de existencias
                            $resultado = $database->update('TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE',    
                                                                [
                                                                    'COSTO_INDIVIDUAL' => floatval($producto['COSTO_LLEGADO']),
                                                                    'PRECIO_VENTA_PUBLICO' => floatval($producto['PRECIO_VENTA_PUBLICO'])
                                                                ],
                                                                [
                                                                    'ID' => $producto['ID'],
                                                                    'ID_INSTANCIA'=> $INSTANCIA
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
                                                                    'PRECIO_REFERENCIA' => floatval($producto['PRECIO_VENTA_PUBLICO'])
                                                                ],
                                                                [
                                                                    'ID' => $producto['ID_PRODUCTO'],
                                                                    'ID_INSTANCIA'=> $INSTANCIA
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
                             $producto_almacen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN', "*",
                                                                [
                                                                    'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                                    'ID_ALMACEN' => $orden_entrada["ID_ALMACEN_ENTRADA"],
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

                            if (!$producto_almacen) //
                            {
                                $codigo_error = "INT-004";
                                $mensaje_error = "Este producto: ".$producto["NOMBRE_PRODUCTO"]." NO forma parte de este almacen";
                                return false;
                            }
                            $data = [];
                            //verificar si el producto ya tiene un precio de venta y costo de compra si no para agregarla al data
                            if($producto_almacen["PRECIO_VENTA"] == null || $producto_almacen["PRECIO_VENTA"] == 0)
                            {
                                $data["PRECIO_VENTA"] = floatval($producto['PRECIO_VENTA_PUBLICO']);
                            }
                            if($producto_almacen["COSTO_COMPRA"] == null || $producto_almacen["COSTO_COMPRA"] == 0)
                            {
                                $data["COSTO_COMPRA"] = floatval($producto['COSTO_LLEGADO']);
                            }

                            //comprobar si el data tiene datos para actualizar
                            if(count($data) > 0)
                            {
                                $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                                    $data,
                                                                    [
                                                                        'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                                        'ID_ALMACEN' => $orden_entrada["ID_ALMACEN_ENTRADA"],
                                                                        'ID_INSTANCIA'=> $INSTANCIA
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
                            
                            $total_estimado += ( intval($producto['CANTIDAD_PENDIENTE']) * floatval($producto['COSTO_LLEGADO']) );
                        }

                    }
                    
                    // crear cuenta por pagar y bitacora cuando el status sea recibida
                    if($orden_entrada["NOMBRE"] == "RECIBIDA")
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
        $response["data"] = $orden;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error."<br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"];
    }

    print_r(json_encode($response));

}, $entidad."_dar_entrada_inventario_orden_compra");


// ******************************************************************************************
// **************************** PROVEEDORES *****************************
// ******************************************************************************************

// ================ GET ALL PROVEEDORES =============== 
$router->map('GET', "$entidad/all_proveedores/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $banco = $_REQUEST["banco"];
    $busqueda = $_REQUEST["busqueda"];
    $estado = $_REQUEST["estado"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $where = [
        "P.ID_INSTANCIA" => $INSTANCIA,
        "P.ARCHIVADO" => 0,
        'ORDER' => ['P.NOMBRE' => 'ASC',]
    ];

    if ($banco != 'null' && $banco != '') {
        $where["P.BANCO"] = $banco;
    }

    if ($estado != 'null' && $estado != '') {
        $where["P.ENTIDAD_FEDERATIVA"] = $estado;
    }

    if ($busqueda != 'null' && $busqueda != '') {
        $where["OR"] = [
            "P.NOMBRE[~]" => $busqueda,
            "P.RAZON_SOCIAL[~]" => $busqueda,
            "P.TITULAR[~]" => $busqueda,
            "P.CLAVE[~]" => $busqueda,
        ];
    }

    if ($pagina != 'null' && $registros_pagina != 'null') {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $data = $database->select(
        "TBL_KUBOTIX_COMPRAS_PROVEEDORES(P)",
        [
            "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS(E)" => [
                "P.ENTIDAD_FEDERATIVA" => "CLAVE"
            ]
        ],
        [
            "P.ID",
            "P.CLAVE",
            "P.ENTIDAD_FEDERATIVA",
            "P.DESCUENTO_BASE",
            "P.DIAS_CONSIGNACION",
            "P.NOMBRE",
            "P.RFC",
            "P.DIRECCION",
            "P.TELEFONO_1",
            "P.TELEFONO_2",
            "P.EMAIL",
            "P.RAZON_SOCIAL",
            "P.BANCO",
            "P.NO_CUENTA",
            "P.CLABE_INTERBANCARIA",
            "P.TITULAR",
            "E.NOMBRE_ESTADO"
        ],
        $where
    );
    $total = count($data);

    $response = ["response" => "success", "total" => $total, "data" => $data];

    print_r(json_encode($response));

}, $entidad . "get_all_proveedores");

// ==================== GET BY ID ===================== 
$router->map('GET', "$entidad/proveedor_by_id/", function () {
    global $database, $INSTANCIA;

    $proveedor = file_get_contents('php://input');
    $proveedor = json_decode($proveedor, true);

    $where = [
        "ID" => $_REQUEST["id"],
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ];

    $data = $database->get(
        "TBL_KUBOTIX_COMPRAS_PROVEEDORES(P)",
        [
            "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS(E)" => [
                "P.ENTIDAD_FEDERATIVA" => "CLAVE"
            ]
        ],
        [
            "P.ID",
            "P.CLAVE",
            "P.ENTIDAD_FEDERATIVA",
            "P.DESCUENTO_BASE",
            "P.DIAS_CONSIGNACION",
            "P.NOMBRE",
            "P.RFC",
            "P.DIRECCION",
            "P.TELEFONO_1",
            "P.TELEFONO_2",
            "P.EMAIL",
            "P.RAZON_SOCIAL",
            "P.BANCO",
            "P.NO_CUENTA",
            "P.CLABE_INTERBANCARIA",
            "P.TITULAR",
            "E.NOMBRE_ESTADO"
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
        $response["data"] = $data;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));

}, $entidad . "get_proveedor_by_id");

// ================= GET ALL BANCOS =================== 
$router->map("GET", "$entidad/all_bancos/", function () {
    global $INSTANCIA, $database;

    // Selecciona unicamente valores que no se repitan
    $select = ["BANCO" => Medoo\Medoo::raw(" DISTINCT (BANCO)")];
    // seleciona unicamente los valores que no esten archivados y que pertenezcan a la instancia
    // y que sean distintos de null
    $where = [
        "BANCO[!]" => null,
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,

    ];

    $data = $database->select("TBL_KUBOTIX_COMPRAS_PROVEEDORES", $select, $where);

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $data;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));

}, $entidad . "_get_bancos_all");

// ================= GET ALL ESTADOS DE MÉXICO =================== 
$router->map("GET", "$entidad/all_estados_mexico/", function () {
    global $INSTANCIA, $database;

    $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS", "*", [
        "CLAVE_PAIS" => "MEX",
        "ORDER" => ["NOMBRE_ESTADO" => "ASC"],
    ]);

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $data;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));

}, $entidad . "_get_estados_mexico");

// ================ INSERT PROVEEDOR ================== 
$router->map("POST", "$entidad/proveedor/", function () {
    global $INSTANCIA, $database;

    $proveedor = file_get_contents('php://input');
    $proveedor = json_decode($proveedor, true);

    if ($proveedor) {
        $database->action(function ($database) use (&$INSTANCIA, &$proveedor, &$id_nuevo, &$codigo_error, &$mensaje_error) {

            $data_insert = [
                "ID_INSTANCIA" => $INSTANCIA,
                "NOMBRE" => $proveedor["NOMBRE"],
                "CLAVE" => $proveedor["CLAVE"],
                "RFC" => $proveedor["RFC"],
                "DIRECCION" => $proveedor["DIRECCION"],
                "TELEFONO_1" => $proveedor["TELEFONO_1"],
                "TELEFONO_2" => $proveedor["TELEFONO_2"],
                "EMAIL" => $proveedor["EMAIL"],
                "RAZON_SOCIAL" => $proveedor["RAZON_SOCIAL"],
                "BANCO" => $proveedor["BANCO"],
                "NO_CUENTA" => $proveedor["NO_CUENTA"],
                "CLABE_INTERBANCARIA" => $proveedor["CLABE_INTERBANCARIA"],
                "TITULAR" => $proveedor["TITULAR"]
            ];

            if(isset($proveedor["ESTADO"]) && $proveedor["ESTADO"] !== null && $proveedor["ESTADO"] !== "")
            {
                $data_insert["ENTIDAD_FEDERATIVA"] = $proveedor["ESTADO"];
            }

            if(isset($proveedor["DESCUENTO_BASE"]))
            {
                $data_insert["DESCUENTO_BASE"] = $proveedor["DESCUENTO_BASE"];
            }

            if(isset($proveedor["DIAS_CONSIGNACION"]))
            {
                $data_insert["DIAS_CONSIGNACION"] = $proveedor["DIAS_CONSIGNACION"];
            }

            $database->insert(
                "TBL_KUBOTIX_COMPRAS_PROVEEDORES",
                $data_insert
            );

            // Obtenemos el id del registro recién insertado
            $id_nuevo = $database->id();

            // Si falla la sentencia SQL cancelamos toda la operación y regresamos un error
            $error_info = $database->error();

            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            return true;
        }, true);
    } 
    else {
        $codigo_error = "INT-001";
        $mensaje_error = "No se ha enviado un formato JSON valido.";
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["id_proveedor"] = $id_nuevo;
    } 
    else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad . "_insert_proveedor");

// ================ UPDATE PROVEEDOR ================== 
$router->map("PUT", "$entidad/proveedor/", function () {
    global $INSTANCIA, $database;
    $proveedor = file_get_contents('php://input');
    $proveedor = json_decode($proveedor, true);

    if ($proveedor) {

        // Comprueba que exista un ID para poder editar
        if (!($database->has("TBL_KUBOTIX_COMPRAS_PROVEEDORES", ["ID" => $proveedor["ID"]]))) {
            $codigo_error = "INT-002";
            $mensaje_error = "El registro con ID: " . $proveedor["ID"] . " no se ha podido actualizar o no existe.";
        } 
        else {
            $database->action(function ($database) use (&$INSTANCIA, &$proveedor, &$id_nuevo, &$codigo_error, &$mensaje_error) {

                $data_update = [
                    "NOMBRE" => $proveedor["NOMBRE"],
                    "CLAVE" => $proveedor["CLAVE"],
                    "RFC" => $proveedor["RFC"],
                    "DIRECCION" => $proveedor["DIRECCION"],
                    "TELEFONO_1" => $proveedor["TELEFONO_1"],
                    "TELEFONO_2" => $proveedor["TELEFONO_2"],
                    "EMAIL" => $proveedor["EMAIL"],
                    "RAZON_SOCIAL" => $proveedor["RAZON_SOCIAL"],
                    "BANCO" => $proveedor["BANCO"],
                    "NO_CUENTA" => $proveedor["NO_CUENTA"],
                    "CLABE_INTERBANCARIA" => $proveedor["CLABE_INTERBANCARIA"],
                    "TITULAR" => $proveedor["TITULAR"]
                ];

                if(isset($proveedor["ESTADO"]) && $proveedor["ESTADO"] !== null && $proveedor["ESTADO"] !== "")
                {
                    $data_update["ENTIDAD_FEDERATIVA"] = $proveedor["ESTADO"];
                }

                if(isset($proveedor["DESCUENTO_BASE"]))
                {
                    $data_update["DESCUENTO_BASE"] = $proveedor["DESCUENTO_BASE"];
                }

                if(isset($proveedor["DIAS_CONSIGNACION"]))
                {
                    $data_update["DIAS_CONSIGNACION"] = $proveedor["DIAS_CONSIGNACION"];
                }

                $database->update("TBL_KUBOTIX_COMPRAS_PROVEEDORES",
                                    $data_update,
                                    [
                                        "ID" => $proveedor["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                    ]
                );

                // Obtenemos el id del registro actualizado
                $id_nuevo = $database->id();

                // Si falla la sentencia SQL cancelamos toda la operación y regresamos un error
                $error_info = $database->error();

                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                return true;

            }, true);
        }

    } 
    else {
        $codigo_error = "INT-001";
        $mensaje_error = "No se ha enviado un formato JSON valido.";
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["id_proveedor"] = $id_nuevo;
    } 
    else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad . "_update_proveedor");

// ================ DELETE PROVEEDOR ================== 
$router->map("PUT", "$entidad/eliminar/", function () {
    global $INSTANCIA, $database;

    $proveedor = file_get_contents('php://input');
    $proveedor = json_decode($proveedor, true);

    if ($proveedor) {

        // Comprueba que exista un ID para poder eliminar
        if (!($database->has("TBL_KUBOTIX_COMPRAS_PROVEEDORES", ["ID" => $proveedor["ID"]]))) {
            $codigo_error = "INT-002";
            $mensaje_error = "El registro con ID: " . $proveedor["ID"] . " no se ha podido eliminar o no existe.";
        } 
        else {
            $database->action(function ($database) use (&$INSTANCIA, &$data, &$proveedor, &$codigo_error, &$mensaje_error) {

                $data = $database->update("TBL_KUBOTIX_COMPRAS_PROVEEDORES", 
                                            [
                                                "ARCHIVADO" => 1
                                            ], 
                                            [
                                                "ID" => $proveedor["ID"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                            ]);
    
                // Si falla la sentencia SQL cancelamos toda la operación y regresamos un error
                $error_info = $database->error();
    
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
    
            }, true);
        }
    }
    else {
        $codigo_error = "INT-001";
        $mensaje_error = "No se ha enviado un formato JSON valido.";
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad . "_delete_proveedor");

// ******************************************************************************************
// **************************** EDITORIALES PROVEEDOR *****************************
// ******************************************************************************************

/*
 * endpoint: GET /kubotix/compras/editoriales_proveedor/obtener_editoriales/
 * output:  objeto JSON con lista de editoriales vinculadas a un proveedor
*/

$router->map('GET', "$entidad/editoriales_proveedor/obtener_editoriales/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_proveedor = isset($_REQUEST["id_proveedor"]) ? $_REQUEST["id_proveedor"] : null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$editoriales, $id_proveedor)
    {
        if(!$id_proveedor)
        {
            $codigo_error = "ERR-000000000 | Falta parámetro id_proveedor";
            $mensaje_error = "El endpoint requiere el parámetro id_proveedor";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $editoriales = $database->select("TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES",
            [
                "[>]TBL_KUBOTIX_INVENTARIO_EDITORIALES" => ["ID_EDITORIAL" => "ID"]
            ],
            [
                "TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES.ID_EDITORIAL",
                "TBL_KUBOTIX_INVENTARIO_EDITORIALES.NOMBRE",
                "TBL_KUBOTIX_INVENTARIO_EDITORIALES.DESCRIPCION"
            ],
            [
                "TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES.ARCHIVADO" => 0,
                "TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES.ID_PROVEEDOR" => $id_proveedor,
                "ORDER" => ["TBL_KUBOTIX_INVENTARIO_EDITORIALES.NOMBRE" => "ASC"]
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
                        "message" => "Se han obtenido las editoriales correctamente",
                        "data" => $editoriales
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
                                    "RUTA_SERVICIO" => "GET::/editoriales_proveedor/obtener_editoriales/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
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
}, $entidad."_editoriales_proveedor_obtener_editoriales");

/*
 * endpoint: POST /kubotix/compras/editoriales_proveedor/vincular_editorial/
 * input:   objeto JSON con ID_PROVEEDOR, ID_EDITORIAL y COSTO_UNITARIO
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/editoriales_proveedor/vincular_editorial/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_PROVEEDOR", "ID_EDITORIAL"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_objeto, &$columnas_permitidas, &$other_returns)
    {
        $keys = array_keys($insert_objeto);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        if(!isset($insert_objeto["ID_PROVEEDOR"]) || !isset($insert_objeto["ID_EDITORIAL"]))
        {
            $codigo_error = "ERR-000000001 | Faltan campos obligatorios";
            $mensaje_error = "Se requieren los campos ID_PROVEEDOR e ID_EDITORIAL";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe_vinculo_activo = $database->has("TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PROVEEDOR" => $insert_objeto["ID_PROVEEDOR"],
                "ID_EDITORIAL" => $insert_objeto["ID_EDITORIAL"],
                "ARCHIVADO" => 0
            ]
        );

        if($existe_vinculo_activo)
        {
            $codigo_error = "ERR-000000002 | Vínculo ya existe";
            $mensaje_error = "Esta editorial ya está vinculada con el proveedor";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $vinculo_archivado = $database->has("TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PROVEEDOR" => $insert_objeto["ID_PROVEEDOR"],
                "ID_EDITORIAL" => $insert_objeto["ID_EDITORIAL"],
                "ARCHIVADO" => 1
            ]
        );

        if($vinculo_archivado)
        {
            $data_update = $database->update("TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES",
                [
                    "ARCHIVADO" => 0,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                ],
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_PROVEEDOR" => $insert_objeto["ID_PROVEEDOR"],
                    "ID_EDITORIAL" => $insert_objeto["ID_EDITORIAL"]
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

            $other_returns["count"] = $data_update->rowCount();
            $other_returns["action"] = "reactivated";
            $other_returns["updated"] = $insert_objeto;
        }
        else
        {
            $insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
            $insert_objeto["USUARIO_CREACION"] = $USUARIO;

            $data_insert = $database->insert("TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES", $insert_objeto);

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
            $other_returns["action"] = "created";
            $other_returns["inserted"] = $insert_objeto;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $titulo = $other_returns["action"] == "reactivated" ? "¡Editorial reactivada correctamente!" : "¡Editorial vinculada correctamente!";
        $mensaje = $other_returns["action"] == "reactivated" ? "Se ha reactivado el vínculo de la editorial con el proveedor" : "Se ha vinculado la editorial al proveedor";
        
        $response = [
                        "response" => "success",
                        "title" => $titulo,
                        "message" => $mensaje,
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
                                    "RUTA_SERVICIO" => "POST::/editoriales_proveedor/vincular_editorial/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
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
}, $entidad."_editoriales_proveedor_vincular_editorial");

/*
 * endpoint: DELETE /kubotix/compras/editoriales_proveedor/desvincular_editorial/
 * params:  id_proveedor, id_editorial
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/editoriales_proveedor/desvincular_editorial/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_proveedor = isset($_REQUEST["id_proveedor"]) ? $_REQUEST["id_proveedor"] : null;
    $id_editorial = isset($_REQUEST["id_editorial"]) ? $_REQUEST["id_editorial"] : null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_proveedor, $id_editorial, &$other_returns)
    {
        if(!$id_proveedor || !$id_editorial)
        {
            $codigo_error = "ERR-000000000 | Faltan parámetros";
            $mensaje_error = "El endpoint requiere los parámetros id_proveedor e id_editorial";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID_PROVEEDOR" => $id_proveedor,
                                           "ID_EDITORIAL" => $id_editorial
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000001 | Registro no encontrado";
            $mensaje_error = "No existe un vínculo con estos parámetros o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_KUBOTIX_INVENTARIO_EDITORIAL_PROVEEDORES",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_PROVEEDOR" => $id_proveedor,
                                                "ID_EDITORIAL" => $id_editorial
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Editorial desvinculada correctamente!",
                        "message" => "Se ha desvinculado la editorial del proveedor",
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
                                    "RUTA_SERVICIO" => "DELETE::/editoriales_proveedor/desvincular_editorial/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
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
                            "title" =>  "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo eliminar la información",
                            "message" => "No se pudo eliminar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_editoriales_proveedor_desvincular_editorial");


// =============== OBTENER PRODUCTOS PARA CARGAR DETALLE DE ENTRADA (USO ESPECIFICO) ==================
$router->map( 'GET', "$entidad/productos/proveedor_almacen/", function(){
    global $database, $INSTANCIA;

    $productos = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID",
                                        "SKU",
                                        "NOMBRE_PRODUCTO",
                                        "TIPO",
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PROVEEDOR" => $_REQUEST["proveedor"]
                                    ]
    );

    foreach ($productos as &$producto) //Se consultan existencias en caso de que el producto exista en el almacen
    {
        $complemento_producto = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                [
                                                    "EXISTENCIAS",
                                                    "COSTO_COMPRA"
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_PRODUCTO" => $producto["ID"],
                                                    "ID_ALMACEN" => $_REQUEST["almacen"],
                                                ]
        );
        $producto['EXISTENCIAS'] = $complemento_producto["EXISTENCIAS"] == null? 'No existe' : $complemento_producto["EXISTENCIAS"];
        $producto['COSTO'] = $complemento_producto["COSTO_COMPRA"] == null? 'No existe' : $complemento_producto["COSTO_COMPRA"];
        $producto['CANTIDAD'] = 0; //Aprovechamos el ciclo para definir una cantidad inicial para los inputs del datatable
    }

    if ($database->error()[2])
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $productos;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_all_productos_x_proveedor_x_almacen");



// ******************************************************************************************
// **************************** CATALOGOS ORDENES *****************************
// ******************************************************************************************

// =============== GET ALL CATALOGO INCIDENCIAS ==================
$router->map( 'GET', "$entidad/catalogo_incidencias/", function(){
    global $database, $INSTANCIA;


    $catalogo_incidencias = $database->select(   "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS", "*",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0",
                                                        "TIPO" => "ENTRADA",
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

}, $entidad."_get_catalogo_incidencias");

// ******************************************************************************************
// **************************** DETALLES DE ORDEN *****************************
// ******************************************************************************************

// ==================== GET ORDEN BY ID ===================== 
$router->map('GET', "$entidad/orden_by_id/", function () {
    global $database, $INSTANCIA;

    if (!($database->has("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA", ["ID" => $_REQUEST["id"]]))) {
        $codigo_error = "INT-001";
        $mensaje_error = "No se ha podido encontrar el registro con ID: " . $_REQUEST["id"] . ". <br> Asegurese de haber enviado un ID valido o contacte con su administrador para revisar su caso.";
    } 
    else {
        $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$data) {

            $data = $database->get('TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA',
                [
                    '[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES' => ['ID_PROVEEDOR' => 'ID'],
                    '[>]TBL_KUBOTIX_INVENTARIO_ALMACENES' => ['ID_ALMACEN_ENTRADA' => 'ID'],
                    '[>]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS' => ['STATUS' => 'ID']
                ],
                [
                    'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID',
                    'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO',
                    'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION',
                    'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_SOLICITUD',
                    'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_PROGRAMADA_RECEPCION',
                    'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_RECIBIDO',
                    'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ACTUALIZACION',
                    'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.COMENTARIOS',
                    'TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(ESTADO)',
                    'TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(NOMBRE_PROVEEDOR)',
                    'TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN',
                    'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.DETALLE_CARGADO'
                ], 
                [
                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $_REQUEST["id"],
                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => 0
                ]);

        }, true);
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad . "get_orden_by_id");

// ==================== GET DETALLES BY ID ===================== 
$router->map('GET', "$entidad/detalles_by_id/", function () {
    global $database, $INSTANCIA;

    // Lectura de página actual
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $filtro = $_REQUEST["filtro"];

    $where = [
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA" => $_REQUEST['id'],
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO" => 0
    ];

    if ($pagina != null) {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    if ($filtro != null && $filtro == '1') { // Recibidos
        $where["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA[>]"] = 0;
        $where["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA[!]"] = null;
    } 
    else if ($filtro != null && $filtro == '2') { // No recibidos

        $where["OR"] = [
            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA[=]" => 0,
            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA[IS]" => null,
        ];

    } 
    else if ($filtro != null && $filtro == '3') { // Con incidencias
        $where["TBL_KUBOTIX_ORDENES_INCIDENCIAS.COMENTARIOS[!]"] = null;
    }

    $data = $database->select(
        'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE',
        [
            '[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS' => ['ID_PRODUCTO' => 'ID'],
            '[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS' => ['ID_INCIDENCIA' => 'ID']
        ],
        [
            'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID',
            'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO',
            'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO',
            'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_SOLICITADA',
            'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA',
            'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL',
            'TBL_KUBOTIX_ORDENES_INCIDENCIAS.COMENTARIOS',
        ],
        $where
    );
    foreach ($data as &$item) {
        $caracteristicas_texto = $database->query(
            "SELECT GROUP_CONCAT(CONCAT(c.CARACTERISTICA, ': ', pc.DETALLE) SEPARATOR '; ')
             FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS_CARATERISTICAS pc
             INNER JOIN TBL_KUBOTIX_INVENTARIO_CARATERISTICAS c
             ON pc.ID_CARACTERISTICA = c.ID
             WHERE pc.ID_PRODUCTO = :id_producto
             AND pc.ARCHIVADO = 0",
             array(
                'id_producto' => $item['ID_PRODUCTO']
            )
        )->fetchColumn();
    
        $item['CARACTERISTICAS_PRODUCTO'] = $caracteristicas_texto ?: 'Sin características';
    }

    if ($filtro != null && $filtro == '4') { // Devueltos
        $data = $database->select("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",
                                [
                                    '[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS' => ['ID_PRODUCTO' => 'ID'],
                                    '[><]TBL_KUBOTIX_ORDENES_INCIDENCIAS' => ['MOTIVO' => 'ID'],
                                    '[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS(TBL_INCIDENCIAS_RETORNO)' => ['INCIDENCIA' => 'ID'],
                                    '[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS' => ['TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID_INCIDENCIA_CATALOGO' => 'ID'],
                                    '[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS(TBL_CATALOGO_RETORNO)' => ['TBL_INCIDENCIAS_RETORNO.ID_INCIDENCIA_CATALOGO' => 'ID'],
                                ],
                                [                                    
                                    'TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID',
                                    'TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FOLIO_DEVOLUCION',
                                    'TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.STATUS',
                                    'TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.COMENTARIOS(COMENTARIOS_DEVOLUCION)',
                                    'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)',
                                    'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO',
                                    'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU',
                                    'TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_POR_DEVOLVER',
                                    'TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA',
                                    'TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.NOMBRE(MOTIVO)',                                    
                                    'TBL_CATALOGO_RETORNO.NOMBRE(COMENTARIOS)',
                                    'TBL_INCIDENCIAS_RETORNO.COMENTARIOS(COMENTARIOS_DEVOLUCION_INCIDENCIA)'
                                ],
                                [
                                    'TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA' => $_REQUEST['id'],
                                    'TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ARCHIVADO' => 0                                  
                                ]
    );
        $folios_dev = $database->get("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES", ["FOLIO_DEVOLUCION" => Medoo\Medoo::raw('COUNT(DISTINCT (TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.FOLIO_DEVOLUCION))')], ["ARCHIVADO" => 0, "ID_ORDEN_ENTRADA" => $_REQUEST["id"]]);

        $elementosAgrupados = [];
    
        foreach ($data as $d) {
            $folio = $d["FOLIO_DEVOLUCION"];
            
            // Si el folio ya existe en el arreglo auxiliar, agrega el elemento como un objeto
            if (isset($elementosAgrupados[$folio])) {
                $elementosAgrupados[$folio][] = $d;
            } else {
                // Si el folio no existe en el arreglo auxiliar, crea un nuevo arreglo con el elemento
                $elementosAgrupados[$folio] = [$d];
            }
        }
        $data = $elementosAgrupados;
    }

    $response = ["response" => "success", "data" => $data, "total" => count($data)];

    print_r(json_encode($response));

}, $entidad . "get_orden_detalles_by_id");

// ==================== GET DETALLES ORDEN COMPRA BY ID =====================
$router->map('GET', "$entidad/detalle_orden_compra/", function () {
    global $database, $INSTANCIA, $USUARIO;
    $orden = $database->select("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA", 
    [
        "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
        "[>]TBL_SUPERADMIN_USUARIOS (usuario2)" => ["USUARIO_ENTRADA" => "ID"],
        "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
    ],
    [
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID",
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_PROVEEDOR",
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO",
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_SOLICITUD",
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_RECIBIDO",
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.USUARIO_CREACION",
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.COMENTARIOS",
        "TBL_SUPERADMIN_USUARIOS.NOMBRE (AUTORIZO)",
        "TBL_SUPERADMIN_USUARIOS.EMAIL (EMAIL_AUTORIZO)",
        "usuario2.NOMBRE (RECIBIO)",
        "usuario2.EMAIL (EMAIL_RECIBIO)",
        "TBL_SUPERADMIN_INSTANCIAS.TITULO(NEGOCIO)",
    ],
    ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
    // Error en la consulta
    if ($database->error()[1] != null) {
       
        $response = ["response" => "error", "data" => [ "CODIGO" => "INT-001", "MENSAJE" => $database->error()[2]]];
        print_r(json_encode($response));
        return;
    }else if(count($orden) == 0){
        $response = ["response" => "error", "data" => [ "CODIGO" => "INT-002", "MENSAJE" => "No se encontraron detalles de la orden. <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"]];
        print_r(json_encode($response));
        return;
    }
    $proveedor = $database->select("TBL_KUBOTIX_COMPRAS_PROVEEDORES", "*", ["ID" => $orden[0]["ID_PROVEEDOR"]]);
    // Error en la consulta
    if ($database->error()[1] != null) {
       
        $response = ["response" => "error", "data" => [ "CODIGO" => "INT-003", "MENSAJE" => "Problemas al obtener los datos del proveedor. <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"]];
        print_r(json_encode($response));
        return;
    }
    $producto = $database->select("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE", 
    [
        "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
        "[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS" => ["ID_INCIDENCIA" => "ID"]
    ], 
    [
        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID"
        , "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO"
        , "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_SOLICITADA"
        , "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA"
        , "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL"
        , "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO"
        , "TBL_KUBOTIX_ORDENES_INCIDENCIAS.COMENTARIOS"
        , "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"
        , "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.DESCRIPCION"
        , "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU"
    ]
    , ["ID_ORDEN_ENTRADA" => $_REQUEST["id"]]);
    // Error en la consulta
    if ($database->error()[1] != null) {
       
        $response = ["response" => "error", "data" => [ "CODIGO" => "INT-004", "MENSAJE" => "Problemas al obtener los datos de los productos. <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"]];
        print_r(json_encode($response));
        return;
    }
    $response["response"] = "success";
    $response["orden"] = $orden;
    $response["proveedor"] = $proveedor;
    $response["producto"] = $producto;
    print_r(json_encode($response));
    }, $entidad . "get_detalle_orden_compra");
    
//GET ALL CONTACTOS BY ID_PROVEEDOR
$router->map( 'GET', "$entidad/contactos/", function(){
    global $database, $INSTANCIA, $USUARIO;    
    //Lectura de parámetros de filtrado
    $id_proveedor = $_REQUEST["id_proveedor"];
    $busqueda = $_REQUEST["busqueda"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_COMPRAS_PROVEEDOR_CONTACTOS.ID_PROVEEDOR" => $id_proveedor,
        "TBL_KUBOTIX_COMPRAS_PROVEEDOR_CONTACTOS.ARCHIVADO" => "0",
        "ORDER" => ["TBL_KUBOTIX_COMPRAS_PROVEEDOR_CONTACTOS.ID" => "DESC"]
    ];

    if ($busqueda != 'null' && $busqueda != '') {
        $where["OR"] = [
            "NOMBRE[~]" => $busqueda,
            "PUESTO[~]" => $busqueda,
            "EMAIL[~]" => $busqueda,
        ];
    }

    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_contactos = $database->select(  "TBL_KUBOTIX_COMPRAS_PROVEEDOR_CONTACTOS","*",$where);

    $num_contactos = count($lista_contactos);
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_contactos;
        $response["NUM_CONTACTOS"] = $num_contactos;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_get_all_contactos" );

//INSERT CONTACTOS BY ID_PROVEEDOR
$router->map( 'POST', "$entidad/contacto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $contacto = file_get_contents('php://input');
    $contacto = json_decode($contacto, true);

    $id_contacto = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($contacto, &$id_contacto, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $resultado = $database -> insert(   "TBL_KUBOTIX_COMPRAS_PROVEEDOR_CONTACTOS",
                                                [
                                                    "ID_PROVEEDOR" => $contacto["ID_PROVEEDOR"],
                                                    "NOMBRE" => $contacto["NOMBRE"],
                                                    "EMAIL" => $contacto["EMAIL"],
                                                    "PUESTO" => $contacto["PUESTO"],
                                                    "TELEFONO" => $contacto["TELEFONO"],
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
        return true;
    }, true);
    

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Contacto creada correctamente!", 
                    "message"=>"Tu contacto <strong>".$contacto["NOMBRE"]."</strong> ha sido creada correctamente." ];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos crear el contacto!", 
                    "message"=>"Hubo un problema interno al intentar crear contacto.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }
    print_r(json_encode($response));

}, $entidad."_insert_contacto" );


//UPDATE CONTACTOS BY ID_PROVEEDOR
$router->map( 'PUT', "$entidad/contacto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $contacto = file_get_contents('php://input');
    $contacto = json_decode($contacto, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_COMPRAS_PROVEEDOR_CONTACTOS", ["ID" => $contacto["ID"], "ID_PROVEEDOR" => $contacto["ID_PROVEEDOR"], "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "El contacto con ID: " . $contacto["ID"] . " no existe o ha sido eliminada anteriormente.";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($contacto, &$codigo_error, &$mensaje_error, $USUARIO) 
        {
            $resultado = $database -> update(   "TBL_KUBOTIX_COMPRAS_PROVEEDOR_CONTACTOS",
                                                    [
                                                        "NOMBRE" => $contacto["NOMBRE"],
                                                        "EMAIL" => $contacto["EMAIL"],
                                                        "PUESTO" => $contacto["PUESTO"],
                                                        "TELEFONO" => $contacto["TELEFONO"],
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                    ],
                                                    [
                                                        "ID" => $contacto["ID"],
                                                        "ID_PROVEEDOR" => $contacto["ID_PROVEEDOR"],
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
        $response = ["response"=>"success", "title" => "¡Contacto actualizada correctamente!", 
                    "message"=>"El contacto se actualizo correctamente"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar el contacto!", 
                    "message"=>"Hubo un problema interno al intentar actualizar el contacto.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    }

    print_r(json_encode($response));

}, $entidad."_update_contacto" );

//DELETE LÓGICO DEL CONTACTO BY ID 
$router->map('DELETE', "$entidad/contacto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        //Se borra cambiando el campo archivado a 1, no físicamente
        $resultado = $database -> update( "TBL_KUBOTIX_COMPRAS_PROVEEDOR_CONTACTOS",
                                            [
                                                "ARCHIVADO" => "1"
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
        $response = ["response"=>"success", "title" => "Contacto eliminado correctamente!", 
                    "message"=>"Tu contacto fue actualizado con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos eliminar el contacto!", 
                    "message"=>"Hubo un problema interno al intentar eliminar el contacto.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_delete_contacto_by_id");



// ******************************************************************************************
// **************************** ESTADISTICAS PERFIL PROVEEDOR *******************************
// ******************************************************************************************

// =============== GET PRODUCTOS DE UN PROVEEDOR DADO SU ID ==================
$router->map( 'GET', "$entidad/proveedor/get_productos/", function(){
    global $database, $INSTANCIA;

    $id_proveedor = $_REQUEST["id_proveedor"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];


    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => $id_proveedor,
        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => "0",
    ];

    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $productos = $database->select(   "TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                    [
                                       "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_PRODUCTO"],
                                       "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(SKU)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(NOMBRE_PRODUCTO)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN(IMAGEN_PRODUCTO)",

                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS(EXISTENCIAS)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA(PRECIO_VENTA)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA(COSTO_COMPRA)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID(ID_PRODUCTO_ALMACEN)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN(ID_ALMACEN)",

                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(NOMBRE_ALMACEN)",
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.TIPO_ALMACEN(TIPO_ALMACEN)",
                                    ],
                                    $where
    );
    

    if ($database->error()[2]) //Obtención de errores por ejecución de consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$productos) //No hay productos para ese proveedor
    {
        $codigo_error = "INT_001";
        $mensaje_error = "No se encontraron productos para este proveedor";
    }
    

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $productos;
        $response["NUM_PRODUCTOS"] = count($productos);
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."get_all_productos_by_id_proveedor");

// =============== GET PRODUCTOS DE UN PROVEEDOR DADO SU ID CON SUS MOVIMIENTOS ==================
$router->map( 'GET', "$entidad/proveedor/get_movimientos_productos/", function(){
    global $database, $INSTANCIA;

    $id_proveedor = $_REQUEST["id_proveedor"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];    

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $productos = $database->query("SELECT
                                        ID_PRODUCTO, SKU, NOMBRE_PRODUCTO, IMAGEN, SUM(COMPRAS) COMPRAS, SUM(DEVOLUCIONES_COMPRAS) DEVOLUCIONES_COMPRAS,
                                        SUM(VENTAS) VENTAS, SUM(DEVOLUCIONES_VENTAS) DEVOLUCIONES_VENTAS,
                                        ( SUM(COMPRAS) - SUM(DEVOLUCIONES_COMPRAS) ) COMPRAS_NETAS,
                                        ( SUM(VENTAS)  - SUM(DEVOLUCIONES_VENTAS) ) VENTAS_NETAS
                                    FROM
                                        (
                                            SELECT
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID ID_PRODUCTO,
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU SKU,
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO NOMBRE_PRODUCTO,
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN IMAGEN,
                                                TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA COMPRAS,
                                                0 DEVOLUCIONES_COMPRAS,
                                                0 VENTAS,
                                                0 DEVOLUCIONES_VENTAS

                                                FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                                INNER JOIN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = 0

                                                INNER JOIN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID 
                                                    AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO = 0

                                                INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('RECIBIDA', 'COMPLETADA')

                                                WHERE
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = :id_proveedor
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = :id_instancia

                                            UNION ALL
                                                SELECT
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID ID_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO NOMBRE_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN IMAGEN,
                                                    0 COMPRAS,
                                                    0 DEVOLUCIONES_COMPRAS,
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA VENTAS,
                                                    0 DEVOLUCIONES_VENTAS

                                                    FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                                    INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0

                                                    INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID 
                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0

                                                    INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                        AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('ENVIADA', 'COMPLETADA')

                                                    WHERE
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = :id_proveedor
                                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = :id_instancia

                                            UNION ALL
                                                SELECT
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID ID_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO NOMBRE_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN IMAGEN,
                                                    0 COMPRAS,
                                                    0 DEVOLUCIONES_COMPRAS,
                                                    TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD VENTAS,
                                                    0 DEVOLUCIONES_VENTAS

                                                    FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                                    INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO

                                                    INNER JOIN TBL_KUBOTIX_POS_VENTAS_DETALLADAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN
                                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0

                                                    INNER JOIN TBL_KUBOTIX_POS_VENTAS_TICKETS ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET= TBL_KUBOTIX_POS_VENTAS_TICKETS.ID 
                                                        AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0

                                                    WHERE
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = :id_proveedor
                                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = :id_instancia

                                            UNION ALL
                                                SELECT
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID ID_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO NOMBRE_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN IMAGEN,
                                                    0 COMPRAS,
                                                    TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA DEVOLUCIONES_COMPRAS,
                                                    0 VENTAS,
                                                    0 DEVOLUCIONES_VENTAS

                                                    FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                                    INNER JOIN TBL_KUBOTIX_COMPRAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO
                                                        AND TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ARCHIVADO = 0 AND TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.STATUS IN ('ENVIADA', 'DEVUELTA')

                                                    WHERE
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = :id_proveedor
                                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = :id_instancia

                                            UNION ALL
                                                SELECT
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID ID_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO NOMBRE_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN IMAGEN,
                                                    0 COMPRAS,
                                                    0 DEVOLUCIONES_COMPRAS,
                                                    0 VENTAS,
                                                    TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA DEVOLUCIONES_VENTAS

                                                    FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                                    INNER JOIN TBL_KUBOTIX_VENTAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO
                                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ARCHIVADO = 0 AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS IN ('INGRESADA', 'DEVUELTA')

                                                    WHERE
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = :id_proveedor
                                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = :id_instancia

                                        ) AS TABLA_ENTRADAS_SALIDAS_PRODUCTOS_PROVEEDOR

                                    GROUP BY 
                                    ID_PRODUCTO, SKU, NOMBRE_PRODUCTO, IMAGEN            
                                    ".$limit."                     
                                    ;", [                                                
                                                ":id_proveedor" => $id_proveedor,
                                                ":id_instancia" => $INSTANCIA 
                                        ]
    )->fetchAll(PDO::FETCH_ASSOC);

    if ($database->error()[2]) //Obtención de errores por ejecución de consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
      
    $total_compras_devueltas = $database-> get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                    [
                                                        "[><]TBL_KUBOTIX_COMPRAS_DEVOLUCIONES" => ["ID" => "ID_PRODUCTO"],
                                                    ],
                                                    [
                                                        "COMPRAS_DEVUELTAS"=> Medoo\Medoo::raw("IFNULL(SUM(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA), 0)")
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => $id_proveedor,
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ARCHIVADO" => "0",
                                                        "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.STATUS" => ["ENVIADA", "DEVUELTA"]
                                                    ]
    );

    if ($database->error()[2]) //Obtención de errores por ejecución de consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    $total_ventas_devueltas = $database-> get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                    [
                                                        "[><]TBL_KUBOTIX_VENTAS_DEVOLUCIONES" => ["ID" => "ID_PRODUCTO"],
                                                    ],
                                                    [
                                                        "VENTAS_DEVUELTAS"=> Medoo\Medoo::raw("IFNULL(SUM(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA), 0)")
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => $id_proveedor,
                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ARCHIVADO" => "0",
                                                        "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS" => ["INGRESADA", "DEVUELTA"]
                                                    ]
    );

    if ($database->error()[2]) //Obtención de errores por ejecución de consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    
    elseif(!$productos) //No hay productos para ese proveedor
    {
        $codigo_error = "INT_001";
        $mensaje_error = "No se encontraron productos para este proveedor";
    }
    

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $productos;
        $response["NUM_PRODUCTOS"] = count($productos);        
        $response["TOTALES_DEVOLUCIONES"] = ["COMPRAS_DEVUELTAS" => $total_compras_devueltas["COMPRAS_DEVUELTAS"], "VENTAS_DEVUELTAS" => $total_ventas_devueltas["VENTAS_DEVUELTAS"]];        
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."get_all_productos_movimientos_by_id_proveedor");

// ==================== GET CUENTAS POR PAGAR DE 1 PROVEEDOR===================== 
$router->map('GET', "$entidad/proveedor/cuentas_x_pagar/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_proveedor = $_REQUEST["id_proveedor"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID" => $id_proveedor,
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ARCHIVADO" => "0",
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.STATUS" => ["CONFIRMADO",  "BORRADOR", "PROCESO"],

        "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.FECHA_CREACION" => "DESC"]
    ];

    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_cuentas = $database->select( 'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR',
                                            [
                                                '[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES' => ['ID_PROVEEDOR' => 'ID'],
                                                '[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS' => ['TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_TIPO' => 'ID'],
                                                '[>]TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA' => ['TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID_ORDEN_ENTRADA' => 'ID'],
                                                
                                            ],
                                            [
                                                'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.ID',
                                                'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.MONTO_PAGABLE',
                                                'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.SALDO',
                                                'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.STATUS',

                                                "PAGADO" => Medoo\Medoo::raw('TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.MONTO_PAGABLE - TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR.SALDO'),

                                                'TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE',
                                                'TBL_KUBOTIX_COMPRAS_PROVEEDORES.RAZON_SOCIAL',
                                                'TBL_KUBOTIX_COMPRAS_PROVEEDORES.RFC',
                                                'TBL_KUBOTIX_COMPRAS_PROVEEDORES.CLAVE',

                                                'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO',
                                                'TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO_CUENTA)',
                                            ],
                                            $where
    );

   

    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    $num_cuentas = count($lista_cuentas);

    $saldo_pagable_confirmado = 0;
    $pagado_confirmado = 0;
    $por_pagar_confirmado = 0;

    $saldo_pagable_general = 0;
    $pagado_general = 0; 
    $por_pagar_general = 0;
    

    foreach ($lista_cuentas as $cuenta)
    {
        if($cuenta["STATUS"] == "PROCESO")
        {
            $saldo_pagable_confirmado += floatval($cuenta["MONTO_PAGABLE"]);
            $por_pagar_confirmado += floatval($cuenta["SALDO"]);
            
        }

        $saldo_pagable_general += floatval($cuenta["MONTO_PAGABLE"]);
        $por_pagar_general +=  floatval($cuenta["SALDO"]);
    }

    $pagado_confirmado =  $saldo_pagable_confirmado - $por_pagar_confirmado;
    $pagado_general = $saldo_pagable_general - $por_pagar_general;

    $data = [
                "MONTO_PAGABLE_GENERAL" => $saldo_pagable_general,
                "MONTO_POR_PAGAR_GENERAL" => $por_pagar_general,
                "MONTO_PAGADO_GENERAL" => $pagado_general,
                "MONTO_PAGABLE_CONFIRMADO" => $saldo_pagable_confirmado,
                "MONTO_POR_PAGAR_CONFIRMADO" =>  $por_pagar_confirmado,
                "MONTO_PAGADO_CONFIRMADO" => $pagado_confirmado,

                "LISTA_CUENTAS" => $lista_cuentas,
            ];


    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
        $response["NUM_CUENTAS"] = $num_cuentas;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al buscar cuentas por pagar";
        $response["message"] = ["No se pudieron encontrar cuentas por pagar debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_all_cuentas_x_pagar_by_id_proveedor");

// ==================== GET VENTAS DE 1 PROVEEDOR===================== 
$router->map('GET', "$entidad/proveedor/ventas/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_proveedor = $_REQUEST["id_proveedor"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $busqueda = $_REQUEST["busqueda"];
    
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = "WHERE TRUE ";
    if($busqueda && $busqueda != 'null' && $busqueda != 'null' ) {
        $where .= ("AND NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . " ");
    }

    if($fecha_inicial && $fecha_inicial != 'null' && $fecha_inicial != 'null' )
    {
        $where .= ( "AND FECHA_REFERENCIA >= " . $database->quote(($fecha_inicial." 00:00:00")) . " ");
    }

    if($fecha_final && $fecha_final != 'null' && $fecha_final != 'null' ) {
        $where .= ( "AND FECHA_REFERENCIA <= " . $database->quote(($fecha_final." 00:00:00")) . " ");
    }

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $data = $database->query("  SELECT 
                                    ID,
                                    SKU,
                                    NOMBRE_PRODUCTO,
                                    SUM(COALESCE(CANTIDAD, 0)) CANTIDAD,
                                    SUM(SUBTOTAL) SUBTOTAL
                                FROM
                                (
                                        SELECT
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA CANTIDAD,
                                            (COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) * COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL, 0)) SUBTOTAL,
                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ACTUALIZACION FECHA_REFERENCIA

                                        FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                        LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO 
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA 
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0

                                        LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA 
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0 

                                        INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON  TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA 

                                        WHERE 
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = ".$database->quote($id_proveedor)."
                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('COMPLETADA', 'ENVIADA')
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0

                                    UNION ALL

                                        SELECT
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                            COALESCE(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD, 0) CANTIDAD,
                                            COALESCE(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL, 0) SUBTOTAL,
                                            TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION FECHA_REFERENCIA

                                        FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                        INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO 
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA

                                        INNER JOIN TBL_KUBOTIX_POS_VENTAS_DETALLADAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN
                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA 
                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0

                                        WHERE
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = ".$database->quote($id_proveedor)."
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0

                                    UNION ALL

                                        SELECT
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                            (-1 * COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)) CANTIDAD,
                                            (-1 * COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) * COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.COSTO_UNIDAD, 0)) SUBTOTAL,
                                            TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_ENTRADA FECHA_REFERENCIA

                                        FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                        INNER JOIN TBL_KUBOTIX_VENTAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO 
                                            AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA 
                                            AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ARCHIVADO = 0

                                        WHERE
                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = ".$database->quote($id_proveedor)."
                                            AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS IN ('INGRESADA', 'DEVUELTA')

                                ) AS VENTAS_X_PRODUCTO_X_PROVEEDOR

                                " . $where . "

                                GROUP BY ID, SKU, NOMBRE_PRODUCTO
                                ORDER BY NOMBRE_PRODUCTO, SKU, ID
                                " . $limit . "
    ")->fetchAll();

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    $NUM_VENTAS = count($data);

    $totales = $database->query("   SELECT 
                                        SUM(COALESCE(CANTIDAD, 0)) CANTIDAD,
                                        SUM(SUBTOTAL) TOTAL
                                    FROM
                                    (
                                            SELECT
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA CANTIDAD,
                                                (COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) * COALESCE(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL, 0)) SUBTOTAL,
                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ACTUALIZACION FECHA_REFERENCIA

                                            FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                            LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO 
                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA 
                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0

                                            LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA 
                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0 

                                            INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON  TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA 

                                            WHERE 
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = ".$database->quote($id_proveedor)."
                                                AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('COMPLETADA', 'ENVIADA')
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0

                                        UNION ALL

                                            SELECT
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                COALESCE(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD, 0) CANTIDAD,
                                                COALESCE(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL, 0) SUBTOTAL,
                                                TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION FECHA_REFERENCIA

                                            FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                            INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO 
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA

                                            INNER JOIN TBL_KUBOTIX_POS_VENTAS_DETALLADAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN
                                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA 
                                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0

                                            WHERE
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = ".$database->quote($id_proveedor)."
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0

                                        UNION ALL

                                            SELECT
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                (-1 * COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)) CANTIDAD,
                                                (-1 * COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) * COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.COSTO_UNIDAD, 0)) SUBTOTAL,
                                                TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_ENTRADA FECHA_REFERENCIA

                                            FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                            INNER JOIN TBL_KUBOTIX_VENTAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO 
                                                AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA 
                                                AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ARCHIVADO = 0

                                            WHERE
                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = ".$database->quote($id_proveedor)."
                                                AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS IN ('INGRESADA', 'DEVUELTA')

                                    ) AS VENTAS_X_PRODUCTO_X_PROVEEDOR
                                    " . $where . "

    ")->fetchAll();

    $UNIDADES = $totales[0]["CANTIDAD"];
    $TOTAL = $totales[0]["TOTAL"];

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
        $response["NUM_VENTAS"] = $NUM_VENTAS;
        $response["UNIDADES"] = $UNIDADES;
        $response["TOTAL"] = $TOTAL;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al buscar ventas del proveedor";
        $response["message"] = ["No se pudieron encontrar ventas debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
        $response["NUM_VENTAS"] = 0;
        $response["UNIDADES"] = 0;
        $response["TOTAL"] = 0;
    }
    
    print_r(json_encode($response));

}, $entidad . "get_all_ventas_by_id_proveedor");

// UPDATE STATUS CUENTA POR PAGAR (uso específico para actualizar el estado de una cuenta)
$router->map('PUT', "$entidad/status_cuenta/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $cuenta = file_get_contents('php://input');
    $cuenta = json_decode($cuenta, true);

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($cuenta, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        // Verificar que la cuenta exista
        if(!$database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", [ "ID" => $cuenta["ID_CUENTA_POR_PAGAR"], "ARCHIVADO" => "0", "ID_INSTANCIA" => $INSTANCIA ] ))
        {
            $codigo_error = "SOP-000008";
            $mensaje_error = "La cuenta con ID: " . $cuenta["ID_CUENTA_POR_PAGAR"] . " no existe o ha sido eliminada.";
            return false;
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        // Obtener información de la cuenta
        $info_cuenta = $database->get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                        [
                                            "ID" => $cuenta["ID_CUENTA_POR_PAGAR"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => "0"
                                        ]
        );

        if($info_cuenta["STATUS"] === "CONFIRMADO")
        {
            $codigo_error = "SOP-000013";
            $mensaje_error = "La cuenta ya está en estado CONFIRMADO y no se puede modificar.";
            return false;
        }

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$info_cuenta)
        {
            $codigo_error = "SOP-000010";
            $mensaje_error = "No se pudo obtener la información de la cuenta.";
            return false;
        }

        // Obtener el movimiento más reciente en la bitácora
        $ultimo_movimiento = $database->get("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS", "*",
                                        [
                                            "ID_CUENTA_POR_PAGAR" => $cuenta["ID_CUENTA_POR_PAGAR"],
                                            "ORDER" => ["FECHA_MOVIMIENTO" => "DESC"]
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$ultimo_movimiento)
        {
            $codigo_error = "SOP-000011";
            $mensaje_error = "No se pudo obtener el último movimiento de la bitácora.";
            return false;
        }

        // Actualizar el estado de la cuenta
        $resultado_cuenta = $database->update("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR",
                                        [
                                            "STATUS" => $cuenta["STATUS"]
                                        ],
                                        [
                                            "ID" => $cuenta["ID_CUENTA_POR_PAGAR"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => "0"
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$resultado_cuenta)
        {
            $codigo_error = "SOP-000009";
            $mensaje_error = "No se pudo actualizar el estado de la cuenta por pagar.";
            return false;
        }

        // Insertar un nuevo movimiento en la bitácora
        $resultado_bitacora = $database->insert("TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_CUENTA_POR_COBRAR" => null,
                                            "ID_CUENTA_POR_PAGAR" => $cuenta["ID_CUENTA_POR_PAGAR"],
                                            "MONTO_PAGABLE_ANTERIOR" => $ultimo_movimiento["MONTO_PAGABLE_ANTERIOR"],
                                            "MONTO_PAGABLE_NUEVO" => $ultimo_movimiento["MONTO_PAGABLE_NUEVO"],
                                            "SALDO_ANTERIOR" => $ultimo_movimiento["SALDO_ANTERIOR"],
                                            "MONTO_MOVIMIENTO" => 0,
                                            "SALDO_NUEVO" => $ultimo_movimiento["SALDO_NUEVO"],
                                            "STATUS_ANTERIOR" => $info_cuenta["STATUS"],
                                            "STATUS_NUEVO" => $cuenta["STATUS"],
                                            "USUARIO_MOVIMIENTO" => $USUARIO,
                                            "COMENTARIOS" => "Actualización de estado de la cuenta por pagar.",
                                            "RESUMEN" => "Actualización de estado de la cuenta por pagar.",
                                            "ARCHIVADO" => 0,
                                            "USUARIO_CREACION" => $USUARIO,
                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        if(!$resultado_bitacora)
        {
            $codigo_error = "SOP-000012";
            $mensaje_error = "No se pudo insertar el movimiento en la bitácora.";
            return false;
        }

        return true;
    }, true);

    // Responder según el resultado de la transacción
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Cuenta actualizada correctamente!",
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => "ACTUALIZACION",
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PUT::/private/kubotix/compras/status_cuenta/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            if($database->error()[2])
            {
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if(!$respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se pudo actualizar la cuenta. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar la cuenta",
                            "message" => "No se pudo actualizar la cuenta. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
});

// ==================== ANÁLISIS VENTAS UNIDAD POR MES ===================== 
$router->map('GET', "$entidad/proveedor/ventas_unidad_x_mes/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_proveedor = $_REQUEST["id_proveedor"];
    $anio = $_REQUEST["anio"]?:2023;
    $actual_year = date('Y');
    $cantidad_productos_mes = array();
    $total_productos_mes = array();
    for ($month = 1; $month <= 12; $month ++)
    {
        $fecha_incial = $anio."-" . $month . "-" . "01 00:00:00";
        $ultimo_dia_mes = date('t', strtotime("$actual_year-$month-01"));
        $fecha_final = $anio."-" . $month . "-" . $ultimo_dia_mes . " 23:59:59";

        $totales = $database -> query(" SELECT 
                                            SUM(CANTIDAD) CANTIDAD,  SUM(TOTAL) TOTAL
                                            FROM
                                            (
                                                SELECT 
                                                    COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) CANTIDAD,  
                                                    COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL), 0) TOTAL  
                                                
                                                FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                                
                                                LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO  
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA  
                                                
                                                LEFT JOIN TBL_KUBOTIX_POS_VENTAS_DETALLADAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN  
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA 
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0  
                                                
                                                
                                                WHERE  TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION IS NOT NULL 
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION >= " . $database->quote($fecha_incial) . "
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION IS NOT NULL 
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION <= " . $database->quote($fecha_final) . "
                                            
                                            UNION ALL
                                            
                                                SELECT 
                                                    COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) CANTIDAD,  
                                                    COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) TOTAL  
                                                
                                                FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                                
                                                LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO  
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0  
                                                
                                                LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID 
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0 
                                                WHERE  TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ACTUALIZACION IS NOT NULL 
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ACTUALIZACION >= " . $database->quote($fecha_incial) . "
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ACTUALIZACION IS NOT NULL 
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ACTUALIZACION <= " . $database->quote($fecha_final) . "
                                                                    
                                        ) AS VENTAS_UNIDAD_X_MES
        ")->fetchAll();

        $cantidad_productos_mes[$month - 1] = $totales[0]["CANTIDAD"];
        $total_productos_mes[$month - 1] = $totales[0]["TOTAL"];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = [ "CANTIDAD_PRODUCTOS_MES" => $cantidad_productos_mes, "TOTAL_PRODUCTOS_MES" => $total_productos_mes];
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al buscar cuentas por pagar";
        $response["message"] = ["No se pudieron encontrar cuentas por pagar debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    //$response["CONSULTAS"] = $qr;
    print_r(json_encode($response));

}, $entidad . "get_ventas_unidad_x_mes_by_id_proveedor");

// ==================== ANÁLISIS CLIENTES QUE HAN COMPRADO MÁS PRODUCTOS DEL VENDEDOR ===================== 
$router->map('GET', "$entidad/proveedor/clientes_mas_compras/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_proveedor = $_REQUEST["id_proveedor"];

    $clientes_mas_compras = $database -> query("SELECT 
                                                    SUM(CANTIDAD) CANTIDAD,  COALESCE(ID_CLIENTE, '-') ID_CLIENTE, COALESCE(NOMBRE_CLIENTE, 'PUBLICO GENERAL') NOMBRE_CLIENTE
                                                    FROM
                                                    (
                                                        SELECT
                                                                COALESCE( SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD)
                                                                , 0) CANTIDAD,
                                                                
                                                                TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE,
                                                                TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE NOMBRE_CLIENTE
                                                            
                                                            FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                            INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON  TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            INNER JOIN TBL_KUBOTIX_POS_VENTAS_DETALLADAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN 
                                                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                                AND  TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            INNER JOIN TBL_KUBOTIX_POS_VENTAS_TICKETS ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID 
                                                                AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0 
                                                                AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            LEFT JOIN TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                                AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO = 0 
                                                                AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                            
                                                            GROUP BY 
                                                                TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE,
                                                                TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE
                                                        
                                                        UNION ALL
                                                        
                                                        SELECT
                                                                COALESCE( SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA)
                                                                , 0) CANTIDAD,
                                                                
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE,
                                                                
                                                                TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE NOMBRE_CLIENTE
                                                            
                                                            FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                            INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0 
                                                                AND  TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0 
                                                                AND  TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                                AND  TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            
                                                            LEFT JOIN TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                                AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO = 0 
                                                                AND  TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                                AND (TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'ENVIADA' OR TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'COMPLETADA')
                                                            
                                                            GROUP BY 
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE,
                                                                TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE
                                                    
                                                    ) AS PRODUCTOS_PROVEEDOR_CLIENTE
                                                    
                                                    GROUP BY
                                                    
                                                    ID_CLIENTE, NOMBRE_CLIENTE
                                                    
                                                    HAVING CANTIDAD >  0
                                                    
                                                    ORDER BY 
                                                    CANTIDAD DESC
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

        $data["TOTALES_PRODUCTOS"] = array_column($clientes_mas_compras, "0");
        $data["ID_CLIENTES"] = array_column($clientes_mas_compras, "1");
        $data["NOMBRES_CLIENTES"] = array_column($clientes_mas_compras, "2");
        $response["data"] = $data;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la estadística";
        $response["message"] = ["No se pudieron encontrar los clientes de más compras al proveedor: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_clientes_mas_compras_x_proveedor");

// ==================== ANÁLISIS PRODUCTOS MÁS COMPRADOS DEL PROVEEDOR ===================== 
$router->map('GET', "$entidad/proveedor/productos_mas_vendidos/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_proveedor = $_REQUEST["id_proveedor"];

    $productos_mas_comprados = $database -> query("SELECT SKU, NOMBRE_PRODUCTO, SUM(CANTIDAD) CANTIDAD
                                                    FROM
                                                    (
                                                        SELECT
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            
                                                            COALESCE( SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) CANTIDAD
                                                            
                                                            FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                            INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON  TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            INNER JOIN TBL_KUBOTIX_POS_VENTAS_DETALLADAS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN 
                                                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                                AND  TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            INNER JOIN TBL_KUBOTIX_POS_VENTAS_TICKETS ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID 
                                                                AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0 
                                                                AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                            
                                                            GROUP BY 
                                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO
                                                    
                                                        UNION ALL
                                                    
                                                        SELECT
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,

                                                            COALESCE( SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) CANTIDAD
                                                    
                                                            FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                            INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0 
                                                                AND  TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                                AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0 
                                                                AND  TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                                AND  TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                            WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                                AND (TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'ENVIADA' OR TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'COMPLETADA')
                                                            
                                                            GROUP BY 
                                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                                TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO
                                                    
                                                    ) AS PRODUCTOS_PROVEEDOR
                                                    
                                                    GROUP BY SKU, NOMBRE_PRODUCTO
                                                    
                                                    HAVING CANTIDAD >  0
                                                    
                                                    ORDER BY CANTIDAD DESC, NOMBRE_PRODUCTO ASC
                                                    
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

        $data["SKU_PRODUCTOS"] = array_column($productos_mas_comprados, "0");
        $data["NOMBRES_PRODUCTOS"] = array_column($productos_mas_comprados, "1");
        $data["CANTIDAD_PRODUCTOS"] = array_column($productos_mas_comprados, "2");
        $response["data"] = $data;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la estadística";
        $response["message"] = ["No se pudieron encontrar los clientes de más compras al proveedor: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_productos_mas_vendidos_x_proveedor");

// ==================== ANÁLISIS PRODUCTOS COMPRADOS POR CLIENTE DEL PROVEEDOR ===================== 
$router->map('GET', "$entidad/proveedor/productos_x_cliente/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_proveedor = $_REQUEST["id_proveedor"];

    $busqueda = $_REQUEST["busqueda"];
    $id_cliente = $_REQUEST["id_cliente"];
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $having = "";
    if($busqueda && $busqueda != 'null' && $busqueda != 'null' ) {
        $having .= "AND (SKU LIKE " . $database->quote("%%".$busqueda."%%") . " OR NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . ")";
    }

    if($id_cliente && $id_cliente != 'null' && $id_cliente != 'null' ) {
        $having .= "AND ID_CLIENTE = " . $database->quote($id_cliente);
    }

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $productos_cliente_proveedor = $database -> query("SELECT
                                                            ID,
                                                            SKU,
                                                            NOMBRE_PRODUCTO,
                                                            COALESCE(SUM(CANTIDAD_DISTRIBUIDA) - SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DISTRIBUIDA,
                                                            SUM(CANTIDAD_COBRADA) AS CANTIDAD_COBRADA,
                                                            COALESCE(ID_CLIENTE, '-') AS ID_CLIENTE,
                                                            COALESCE(NOMBRE_CLIENTE, 'PUBLICO GENERAL') AS NOMBRE_CLIENTE
                                                        FROM (
                                                            SELECT
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                                    COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) AS CANTIDAD_DISTRIBUIDA,
                                                                    COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) AS CANTIDAD_COBRADA,
                                                                    COALESCE(0) AS CANTIDAD_DEVUELTA,
                                                                    TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE,
                                                                    TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS NOMBRE_CLIENTE
                                                                FROM
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                                INNER JOIN
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN
                                                                    ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0
                                                                INNER JOIN
                                                                    TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                                    ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN
                                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0
                                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                INNER JOIN
                                                                    TBL_KUBOTIX_POS_VENTAS_TICKETS
                                                                    ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID
                                                                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0
                                                                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                LEFT JOIN
                                                                    TBL_KUBOTIX_COMERCIAL_CLIENTES
                                                                    ON TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                                    AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO = 0
                                                                    AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                WHERE
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0
                                                                GROUP BY
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                                    TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE,
                                                                    TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE
                                                            UNION ALL
                                                            SELECT
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                                    COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) AS CANTIDAD_DISTRIBUIDA,
                                                                    COALESCE(SUM(
                                                                                (SELECT SUM(PIEZAS_COBRADAS)
                                                                                FROM TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                                                                WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                                                                    AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ARCHIVADO = 0
                                                                                    AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                                )),0) AS CANTIDAD_COBRADA,
                                                                    COALESCE(SUM(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA,
                                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE,
                                                                    TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS NOMBRE_CLIENTE
                                                                FROM
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                                INNER JOIN
                                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                                                    ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                INNER JOIN
                                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA
                                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                INNER JOIN
                                                                    TBL_KUBOTIX_ORDENES_CATALOGO_STATUS
                                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                INNER JOIN
                                                                    TBL_KUBOTIX_COMERCIAL_CLIENTES
                                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                                    AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO = 0
                                                                    AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                LEFT JOIN (
                                                                    SELECT
                                                                        ID_PRODUCTO,
                                                                        ID_ORDEN_SALIDA,
                                                                        COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                                    FROM
                                                                        TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                                    WHERE
                                                                        STATUS != 'CANCELADA'
                                                                        AND STATUS != 'CREADA'
                                                                        AND ARCHIVADO = 0
                                                                    GROUP BY
                                                                        ID_PRODUCTO,
                                                                        ID_ORDEN_SALIDA
                                                                ) AS TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                                ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO
                                                                AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                                WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                                    AND (
                                                                        TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'ENVIADA'
                                                                        OR TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'COMPLETADA'
                                                                    )
                                                                GROUP BY
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE,
                                                                    TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE
                                                        ) AS PRODUCTOS_PROVEEDOR_CLIENTE
                                                        GROUP BY
                                                            ID,
                                                            SKU,
                                                            NOMBRE_PRODUCTO,
                                                            ID_CLIENTE,
                                                            NOMBRE_CLIENTE
                                                        HAVING CANTIDAD_DISTRIBUIDA >  0
                                                        " . $having . "
                                                        ORDER BY NOMBRE_PRODUCTO ASC, CANTIDAD_DISTRIBUIDA DESC, CANTIDAD_COBRADA DESC
                                                        " . $limit . "
    ")->fetchAll( PDO::FETCH_ASSOC );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $productos_cliente_proveedor;
        $response["NUM_RESULTADOS"] = count($productos_cliente_proveedor);
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la estadística";
        $response["message"] = ["No se pudieron encontrar los clientes de más compras al proveedor: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_productos_productos_x_cliente_x_proveedor");

//=========== Servicio, reporte distribuidos vs cobrados por cliente ================
$router->map('GET', "$entidad/proveedor/productos_x_cliente/reporte/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_proveedor = $_REQUEST["id_proveedor"];


    //data de productos por cliente

    $productos_x_cliente = $database -> query("SELECT
                                                    ID,
                                                    SKU,
                                                    NOMBRE_PRODUCTO,
                                                    COALESCE(SUM(CANTIDAD_DISTRIBUIDA) - SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DISTRIBUIDA,
                                                    SUM(CANTIDAD_COBRADA) AS CANTIDAD_COBRADA,
                                                    COALESCE(ID_CLIENTE, '-') AS ID_CLIENTE,
                                                    COALESCE(NOMBRE_CLIENTE, 'PUBLICO GENERAL') AS NOMBRE_CLIENTE
                                                FROM (
                                                    SELECT
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) AS CANTIDAD_DISTRIBUIDA,
                                                            COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) AS CANTIDAD_COBRADA,
                                                            COALESCE(0) AS CANTIDAD_DEVUELTA,
                                                            TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE,
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS NOMBRE_CLIENTE
                                                        FROM
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                        INNER JOIN
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN
                                                            ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0
                                                        INNER JOIN
                                                            TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                            ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN
                                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        INNER JOIN
                                                            TBL_KUBOTIX_POS_VENTAS_TICKETS
                                                            ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        LEFT JOIN
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES
                                                            ON TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        WHERE
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0
                                                        GROUP BY
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE,
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE
                                                    UNION ALL
                                                    SELECT
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) AS CANTIDAD_DISTRIBUIDA,
                                                            COALESCE(SUM(
                                                                        (SELECT SUM(PIEZAS_COBRADAS)
                                                                        FROM TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                                                        WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ARCHIVADO = 0
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                        )),0) AS CANTIDAD_COBRADA,
                                                            COALESCE(SUM(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE,
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS NOMBRE_CLIENTE
                                                        FROM
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                        INNER JOIN
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                                            ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        INNER JOIN
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA
                                                            ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        INNER JOIN
                                                            TBL_KUBOTIX_ORDENES_CATALOGO_STATUS
                                                            ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        INNER JOIN
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES
                                                            ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        LEFT JOIN (
                                                            SELECT
                                                                ID_PRODUCTO,
                                                                ID_ORDEN_SALIDA,
                                                                COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                            FROM
                                                                TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                            WHERE
                                                                STATUS != 'CANCELADA'
                                                                AND STATUS != 'CREADA'
                                                                AND ARCHIVADO = 0
                                                            GROUP BY
                                                                ID_PRODUCTO,
                                                                ID_ORDEN_SALIDA
                                                        ) AS TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                        ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO
                                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                        WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                            AND (
                                                                TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'ENVIADA'
                                                                OR TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'COMPLETADA'
                                                            )
                                                        GROUP BY
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE,
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE
                                                ) AS PRODUCTOS_PROVEEDOR_CLIENTE
                                                GROUP BY
                                                    ID,
                                                    SKU,
                                                    NOMBRE_PRODUCTO,
                                                    ID_CLIENTE,
                                                    NOMBRE_CLIENTE
                                                HAVING
                                                    CANTIDAD_DISTRIBUIDA > 0
                                                ORDER BY
                                                    NOMBRE_CLIENTE ASC,
                                                    NOMBRE_PRODUCTO ASC,
                                                    CANTIDAD_DISTRIBUIDA DESC,
                                                    CANTIDAD_COBRADA DESC;
    ")->fetchAll( PDO::FETCH_ASSOC );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }


    //Transformando datos para agrupar productos por cliente
    $productos_agrupados_x_cliente = array_reduce($productos_x_cliente, function($acumulador_arreglo, $elemento_actual_arreglo) {
        $id_cliente = $elemento_actual_arreglo['ID_CLIENTE'];
        $nombre_cliente = $elemento_actual_arreglo['NOMBRE_CLIENTE'];
    
        if (!array_key_exists($id_cliente, $acumulador_arreglo))
        {
            $acumulador_arreglo[$id_cliente] =  [
                                                    'ID_CLIENTE' => $id_cliente,
                                                    'NOMBRE_CLIENTE' => $nombre_cliente,
                                                    'PRODUCTOS' => [],
                                                    'TOTALES' =>    [
                                                                        "NUMERO_PRODUCTOS" => 0,
                                                                        "TOTAL_DISTRIBUIDOS" => 0,
                                                                        "TOTAL_COBRADOS" => 0,
                                                                    ]
                                                ];
        }
    
        $acumulador_arreglo[$id_cliente]['PRODUCTOS'][] =   [
                                                                'ID' => $elemento_actual_arreglo['ID'],
                                                                'SKU' => $elemento_actual_arreglo['SKU'],
                                                                'NOMBRE_PRODUCTO' => $elemento_actual_arreglo['NOMBRE_PRODUCTO'],
                                                                'CANTIDAD_DISTRIBUIDA' => $elemento_actual_arreglo['CANTIDAD_DISTRIBUIDA'],
                                                                'CANTIDAD_COBRADA' => $elemento_actual_arreglo['CANTIDAD_COBRADA']
                                                            ];

        $acumulador_arreglo[$id_cliente]['TOTALES']["NUMERO_PRODUCTOS"] ++;
        $acumulador_arreglo[$id_cliente]['TOTALES']["TOTAL_DISTRIBUIDOS"] += $elemento_actual_arreglo['CANTIDAD_DISTRIBUIDA'];
        $acumulador_arreglo[$id_cliente]['TOTALES']["TOTAL_COBRADOS"] += $elemento_actual_arreglo['CANTIDAD_COBRADA'];

        return $acumulador_arreglo;
    }, []);
    $info_instancia = $database -> get("TBL_SUPERADMIN_INSTANCIAS", 
                                            [
                                                "TITULO"
                                            ], 
                                            [
                                                "ID" => $INSTANCIA
                                            ]
    );
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    $productos_agrupados_x_cliente = array_values($productos_agrupados_x_cliente);

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $productos_agrupados_x_cliente;
        $response["NUM_RESULTADOS"] = count($productos_agrupados_x_cliente);
        $response["INFO_INSTANCIA"] = $info_instancia["TITULO"];
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar datos";
        $response["message"] = ["Hubo un error al intentar extraer la distribución y cobros por productos de cada cliente para este proveedor: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_productos_productos_x_cliente_x_proveedor_reporte");

// ================ GET Generar reporte en Excel =================
$router->map('GET', "$entidad/proveedor/productos_x_cliente/excel/", function () {
    global $database, $INSTANCIA;

    // Lectura de parámetros de filtrado
    $id_proveedor = $_REQUEST["id_proveedor"];

    $productos_cliente = $database -> query("SELECT
                                                    ID,
                                                    SKU,
                                                    NOMBRE_PRODUCTO,
                                                    COALESCE(SUM(CANTIDAD_DISTRIBUIDA) - SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DISTRIBUIDA,
                                                    SUM(CANTIDAD_COBRADA) AS CANTIDAD_COBRADA,
                                                    COALESCE(ID_CLIENTE, '-') AS ID_CLIENTE,
                                                    COALESCE(NOMBRE_CLIENTE, 'PUBLICO GENERAL') AS NOMBRE_CLIENTE
                                                FROM (
                                                    SELECT
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) AS CANTIDAD_DISTRIBUIDA,
                                                            COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0) AS CANTIDAD_COBRADA,
                                                            COALESCE(0) AS CANTIDAD_DEVUELTA,
                                                            TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE,
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS NOMBRE_CLIENTE
                                                        FROM
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                        INNER JOIN
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN
                                                            ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0
                                                        INNER JOIN
                                                            TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                            ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID = TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN
                                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        INNER JOIN
                                                            TBL_KUBOTIX_POS_VENTAS_TICKETS
                                                            ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        LEFT JOIN
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES
                                                            ON TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        WHERE
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0
                                                        GROUP BY
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE,
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE
                                                    UNION ALL
                                                    SELECT
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) AS CANTIDAD_DISTRIBUIDA,
                                                            COALESCE(SUM(
                                                                        (SELECT SUM(PIEZAS_COBRADAS)
                                                                        FROM TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                                                        WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ARCHIVADO = 0
                                                                            AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                                        )),0) AS CANTIDAD_COBRADA,
                                                            COALESCE(SUM(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE,
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE AS NOMBRE_CLIENTE
                                                        FROM
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                        INNER JOIN
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                                            ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        INNER JOIN
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA
                                                            ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        INNER JOIN
                                                            TBL_KUBOTIX_ORDENES_CATALOGO_STATUS
                                                            ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        INNER JOIN
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES
                                                            ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        LEFT JOIN (
                                                            SELECT
                                                                ID_PRODUCTO,
                                                                ID_ORDEN_SALIDA,
                                                                COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                            FROM
                                                                TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                            WHERE
                                                                STATUS != 'CANCELADA'
                                                                AND STATUS != 'CREADA'
                                                                AND ARCHIVADO = 0
                                                            GROUP BY
                                                                ID_PRODUCTO,
                                                                ID_ORDEN_SALIDA
                                                        ) AS TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                        ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO
                                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                        WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($id_proveedor) . "
                                                            AND (
                                                                TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'ENVIADA'
                                                                OR TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'COMPLETADA'
                                                            )
                                                        GROUP BY
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE,
                                                            TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE
                                                ) AS PRODUCTOS_PROVEEDOR_CLIENTE
                                                GROUP BY
                                                    ID,
                                                    SKU,
                                                    NOMBRE_PRODUCTO,
                                                    ID_CLIENTE,
                                                    NOMBRE_CLIENTE
                                                HAVING
                                                    CANTIDAD_DISTRIBUIDA > 0
                                                ORDER BY
                                                    NOMBRE_CLIENTE ASC,
                                                    NOMBRE_PRODUCTO ASC,
                                                    CANTIDAD_DISTRIBUIDA DESC,
                                                    CANTIDAD_COBRADA DESC;

    ")->fetchAll( PDO::FETCH_ASSOC );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $productos_cliente;
        $response["NUM_RESULTADOS"] = count($productos_cliente);
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar el reporte";
        $response["message"] = ["No se pudieron encontrar los clientes de más compras al proveedor: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_producto_colocado_excel");

// **************************************************************************************************
// ******************************* DEVOLUCIONES *****************************************************
// **************************************************************************************************

// =============== GET SINGLE ORDEN SALIDA (USO ESPECIFICO AL CARGAR VISTA DE DEVOLUCIONES)==================
$router->map( 'GET', "$entidad/devolucion/orden/entrada/", function(){
    global $database, $INSTANCIA;

    $orden = $database->get(   "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA", 
                                    [
                                        "[><]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["ID_PROVEEDOR" => "ID"],
                                        "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN_ENTRADA" => "ID"],
                                        "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID(ID)",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO(CODIGO)",
                                        "TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID(ID_CLIENTE)",
                                        "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(CLIENTE)",
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_ELABORACION(CREADO)",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_SOLICITUD(SOLICITADO)",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_PROGRAMADA_RECEPCION(PROGRAMADO_RECIBIDO)",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_RECIBIDO(RECIBIDO)",
                                        "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID(ID_STATUS)",
                                        "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.COMENTARIOS"

                                    ],
                                    [
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID" => $_REQUEST["id_orden"],
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => "0"
                                    ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$orden) //Manejo de error si el intento es con una orden eliminada
    {
        $codigo_error = "INT_001";
        $mensaje_error = "Esta órden fue eliminada o no existe";
    }
    elseif($orden["STATUS"] != "RECIBIDA" && $orden["STATUS"] != "COMPLETADA") //Manejo de restricciones según los estados que presenta una orden
    {                
        $codigo_error = "INT_002";
        $mensaje_error ="¡No se pueden realizar devoluciones en ordenes de venta con status distinto a RECIBIDA o COMPLETADA!";        
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $orden;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Acceso denegado!";
        $response["message"] = "El acceso a esta página está restringido, <strong style='font-size: 1em;'> estaremos monitoreando tu actividad </strong>. <br> <b> CÓDIGO: </b> $codigo_error <br> <b> MENSAJE: </b> $mensaje_error <br> <b> Si se trata de un error propio, solo salga y si es un fallo del sistema, contacte al administrador y comente su caso. </b>";
    }
    

    print_r(json_encode($response));

}, $entidad."_get_detalle_orden_entrada_devolucion");

// =============== OBTENER MOTIVOS DE DEVOLUCION AL PROVEEDOR ASOCIADOS A LA INSTANCIA ==================
$router->map( 'GET', "$entidad/devolucion/lista_motivos/", function(){
    global $database, $INSTANCIA;

    $motivos_devolucion = $database->select(   "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS", "*",
                                                [
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.ID_INSTANCIA" => $INSTANCIA,                                            
                                                    "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.TIPO" => "MOTIVO_DEVOLUCION_PROVEEDOR",
                                                    "ARCHIVADO" => 0
                                                ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$motivos_devolucion)
    {
        $codigo_error = "INT-001";
        $mensaje_error = "No se encontró un catálogo de motivos de devolución al proveedor";
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $motivos_devolucion;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al cargar un catálogo de motivos de devolución!";
        $response["message"] = "No se pudo obtener una lista de motivos para devolver. <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br> <b> Contacta a tu administrador o a soporte con una captura del error </b>";
    }
    
    print_r(json_encode($response));

}, $entidad."_get_lista_motivos_devolucion");

// =============== OBTENER PRODUCTOS PARA CARGAR DETALLE DE DEVOLUCIÓN DE ENTRADA (COMPRA) (USO ESPECIFICO DE DEVOLUCIÓN) ==================
$router->map( 'GET', "$entidad/devolucion/orden/entrada/productos/", function(){
    global $database, $INSTANCIA;

    $id_orden = $_REQUEST["id_orden"];
    $id_almacen = $_REQUEST["id_almacen"];

    $productos_orden_salida = $database->query( "   SELECT
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID AS ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU AS SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO AS TIPO,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID AS ID_DETALLE,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA AS CANTIDAD_RECIBIDA,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL AS COSTO,
                                                            COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) AS DEVOLUCIONES,
                                                            COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS), 0) AS CANTIDAD_PAGADAS,
                                                            COALESCE(
                                                                    TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA -
                                                                    IFNULL(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) -
                                                                    IFNULL(SUM(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE .PIEZAS_PAGADAS),0),0
                                                                ) AS LIMITE_DEVOLUCION,
                                                            0 AS CANTIDAD,
                                                        IFNULL(TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS, 0) AS EXISTENCIAS

                                                        FROM
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE
                                                        INNER JOIN
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID

                                                        LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE ON
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_PRODUCTO_ENTRADA
                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ARCHIVADO = 0 
                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA

                                                        LEFT JOIN (
                                                                    SELECT ID_PRODUCTO, ID_ORDEN_ENTRADA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                                    FROM TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                                    WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                                    GROUP BY ID_PRODUCTO, ID_ORDEN_ENTRADA
                                                                ) TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                                    ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO 
                                                                    AND TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA

                                                        LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($id_almacen) . "
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "

                                                        WHERE
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = " . $database->quote($id_orden) . "
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                        GROUP BY
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID
                                                        HAVING
                                                            LIMITE_DEVOLUCION > 0
                                            
    ")->fetchAll( PDO::FETCH_ASSOC );
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        foreach ($productos_orden_salida as &$producto)
        {
            if ($producto['EXISTENCIAS'] < $producto['LIMITE_DEVOLUCION'])
            {
                $producto['LIMITE_DEVOLUCION'] = $producto['EXISTENCIAS'];
            }
        }

        $response["response"] = "success";
        $response["data"] = $productos_orden_salida;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad."_get_all_productos_x_orden_entrada_devolucion");

// =============== INSERT DEVOLUCIÓN DE ORDEN DE ENTRADA ==================
$router->map( 'POST', "$entidad/devolucion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden_entrada = $_REQUEST["id_orden_entrada"];
    $productos_orden_devolucion = file_get_contents('php://input');
    $productos_orden_devolucion = json_decode($productos_orden_devolucion, true);

    $codigo_error = "";
    $mensaje_error = "";


        $respuesta = $database->action(function($database) use ($id_orden_entrada, $productos_orden_devolucion, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
        {
            //Validaciones de lógica de negocio
            $orden_bd = $database->get( 'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA', "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id_orden_entrada,
                                                "ARCHIVADO" => "0",
                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            elseif(!$orden_bd)
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No se pudo localizar la órden de compra realizada ($id_orden_entrada), tal vez fue eliminada anteriormente";
                return false;
            }

            $status_orden_bd = $database->get( 'TBL_KUBOTIX_ORDENES_CATALOGO_STATUS', "NOMBRE",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $orden_bd["STATUS"]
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
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $relacion_folio_devolucion = $database->get( "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES_FOLIOS", "CONSECUTIVO",         
                                                [ 
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_ORDEN_COMPRA" => $id_orden_entrada
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            if (!$relacion_folio_devolucion)
            {
                $database->insert(  "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES_FOLIOS", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ORDEN_COMPRA" => $id_orden_entrada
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
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $consecutivo_folio = $database->get("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES_FOLIOS", ["CONSECUTIVO" => Medoo\Medoo::raw("LPAD(CONSECUTIVO, 3, '0')")],         
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_ORDEN_COMPRA" => $id_orden_entrada
                                                    ]
            )["CONSECUTIVO"];
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $codigo_generado_devolucion = "DEV-" .  $orden_bd["CODIGO_INTERNO"] . "-$consecutivo_folio";
            $id_almacen = $orden_bd["ID_ALMACEN_ENTRADA"];

            if(!$id_almacen)
            {
                $codigo_error = "SOP-000005";
                $mensaje_error = "No se encontró el almacén asociado a la orden de entrada.";
                return false;
            }
            
            foreach ($productos_orden_devolucion as $producto) 
            {
                $producto_bd = $database -> query("     SELECT
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INCIDENCIA,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_SOLICITADA,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL,
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO,
                                                            COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS), 0) AS CANTIDAD_PAGADA,
                                                            COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) AS CANTIDAD_DEVUELTA
                                                        FROM TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE

                                                        LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                                            ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID

                                                        LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE 
                                                            ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_PRODUCTO_ENTRADA 
                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ARCHIVADO = 0

                                                        LEFT JOIN (
                                                            SELECT ID_PRODUCTO, ID_ORDEN_ENTRADA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                            FROM TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                            WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                            GROUP BY ID_PRODUCTO, ID_ORDEN_ENTRADA
                                                        ) TBL_KUBOTIX_COMPRAS_DEVOLUCIONES 
                                                            ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO 
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA

                                                        WHERE
                                                            TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA = '".$INSTANCIA."'
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = '0'
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID = ". $database->quote($producto["ID_DETALLE"]) ."                                                        

                ")->fetchAll(PDO::FETCH_ASSOC);
                $producto_bd = $producto_bd[0];
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if(!$producto_bd)
                {
                    $codigo_error = "INT-001";
                    $mensaje_error = "No se pudo encontrar el producto <b>" . $producto['NOMBRE_PRODUCTO'] . " (" . $producto['SKU'] . ")</b> relacionado para la devolucion";
                    return false;
                }

                if((intval($producto_bd["CANTIDAD_RECIBIDA"]) - intval($producto_bd["CANTIDAD_DEVUELTA"]) - intval($producto_bd["CANTIDAD_PAGADA"])) < intval($producto["CANTIDAD"]))
                {
                    $codigo_error = "INT-007";
                    $mensaje_error = "La cantidad que intentas devolver del producto <b>" . $producto['NOMBRE_PRODUCTO'] . " (" . $producto['SKU'] . ")</b> excede las existencias disponibles en la orden de entrada.";
                    return false;
                }

                $existencias = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", "EXISTENCIAS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_PRODUCTO" => $producto["ID"],
                                                    "ID_ALMACEN" => $id_almacen
                                                ]
                                            );

                $error_info = $database->error();

                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if($existencias === null)
                {
                    $codigo_error = "SOP-000006";
                    $mensaje_error = "No se pudieron obtener las existencias del producto <b>" . $producto['NOMBRE_PRODUCTO'] . " (" . $producto['SKU'] . ")</b> en el almacén.";
                    return false;
                }

                if(intval($producto["CANTIDAD"]) > intval($existencias))
                {
                    $codigo_error = "SOP-000007";
                    $mensaje_error = "La cantidad que intentas devolver del producto <b>" . $producto['NOMBRE_PRODUCTO'] . " (" . $producto['SKU'] . ")</b> excede las existencias disponibles en el almacén.";
                    return false;
                }
                
                if($producto["CANTIDAD"] <= 0)
                {
                    $codigo_error = "INT-002";
                    $mensaje_error = "Se ha producido un error por vulneración al sistema o error en captura de datos(negativos), recarga la página si consideras que se trata de un error.";
                    return false;
                }

                //Inserción del motivo de devolución
                $motivo = $database -> insert(  "TBL_KUBOTIX_ORDENES_INCIDENCIAS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_INCIDENCIA_CATALOGO" => $producto["ID_INCIDENCIA_MOTIVO"],
                                                            "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],
                                                            "ID_USUARIO_RESPONSABLE" => $USUARIO,
                                                            "TIPO" => "MOTIVO_DEVOLUCION_COMPRA"
                                                        ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_motivo = $database->id();

                $producto_orden_bd = $database->get("TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE", "*",         
                                                        [
                                                            "ID_ORDEN_ENTRADA" => $id_orden_entrada,
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_PRODUCTO" => $producto["ID"],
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
                elseif(!$producto_orden_bd)
                {
                    $codigo_error = "INT-003";
                    $mensaje_error = "No se pudo encontrar el producto <b>" . $producto['NOMBRE_PRODUCTO'] . " (" . $producto['SKU'] . ")</b> relacionado para la devolucion";
                    return false;
                }

                $total_devoluciones_previas = $database->get(   "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",
                                                                [
                                                                    "PRECIO_TOTAL" =>   Medoo\Medoo::raw("  SUM(
                                                                                                                    CASE
                                                                                                                        WHEN CANTIDAD_DEVUELTA IS NULL THEN CANTIDAD_POR_DEVOLVER
                                                                                                                        ELSE COALESCE(CANTIDAD_DEVUELTA, 0)
                                                                                                                    END
                                                                                                                )
                                                                                                        ")
                                                                ],
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_ORDEN_ENTRADA" => $id_orden_entrada,
                                                                    "STATUS[!]" => 'CANCELADA',
                                                                    "ID_PRODUCTO" => $producto["ID"],
                                                                    "ARCHIVADO" => 0
                                                                ]
                                                
                )["PRECIO_TOTAL"];
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if ($producto["CANTIDAD"] > ($producto_orden_bd["CANTIDAD_RECIBIDA"] - $total_devoluciones_previas) )
                {
                    $codigo_error = "INT-004";
                    $mensaje_error = "La cantidad que intentas devolver del producto <b> " . $producto['NOMBRE_PRODUCTO'] . " (" . $producto['SKU'] . ") </b> ha excedido el total de devoluciones disponibles, si aun tienes devoluciones pendientes de esta órden, debes cancelarlas o completarlas.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_COMPRAS_DEVOLUCIONES",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_ORDEN_ENTRADA" => $id_orden_entrada,
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "FOLIO_DEVOLUCION" => $codigo_generado_devolucion,
                                                            "CANTIDAD_POR_DEVOLVER" => $producto["CANTIDAD"],
                                                            "COSTO_UNIDAD" => $producto_orden_bd["COSTO_INDIVIDUAL"],
                                                            "STATUS" => "CREADA",                                                            
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            "MOTIVO" => $id_motivo,
                                                            "COMENTARIOS" => $producto["COMENTARIOS"]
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
            
            $database->update("TBL_KUBOTIX_COMPRAS_DEVOLUCIONES_FOLIOS", 
                                [
                                    "CONSECUTIVO[+]" => 1
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ORDEN_COMPRA" => $id_orden_entrada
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

    if($respuesta) //Dependiendo el resultado de la devolución se manda el mensaje adecuado
    {
        $response = ["response"=>"success", "title" => "¡Devolución de productos en la órden correctamente!", 
                    "message"=>"Tu orden tuvo una devolución de productos totalmente correcta! Puedes revisar tu órden en la opción <strong> Revisar </strong> en la vista del menú principal de ordenes."];        
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No se pudo cargar la devolución a la orden!", 
                    "message"=>"Hubo un problema interno al intentar cargar la devolución de productos a tu orden de salida.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe entrar a esta página desde el menú de ordenes, incluso refrescar su sesión.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_insert_detalle_devolucion_orden_salida");

// =============== VALIDAR PRODUCTOS PARA UNA ORDEN DE COMPRA USO ESPECIFICO DE CARGA MASIVA EN EXCEL ==================
$router->map( 'GET', "$entidad/validar/productos/orden/entrada/excel/", function(){
    global $database, $INSTANCIA;

    $id_proveedor = $_REQUEST["ID_PROVEEDOR"];
    $sku = $_REQUEST["SKU"];
    $nombre_producto = $_REQUEST["NOMBRE_PRODUCTO"];

    $codigo_error = null;
    $mensaje_error = null;

    $procesado = [];

    $respuesta = $database ->action(function ($database)use ($id_proveedor, $sku, &$codigo_error, &$mensaje_error, $INSTANCIA, &$procesado, $nombre_producto)
    {
        if(!$sku)
        {
            $procesado["mensaje"] = "No se recibió el SKU";
            return false;
        }

        if(!$nombre_producto)
        {
            $procesado["mensaje"] = "No se recibió el nombre del producto";
            return false;
        }

        if(!$id_proveedor)
        {
            $procesado["mensaje"] = "No se recibió el proveedor";
            return false;
        }

        $producto = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", "*",
                                                [
                                                    "SKU" => $sku,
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

        if(!$producto)
        {
            $procesado["MENSAJE"] = "Producto no encontrado";
            $procesado["CODIGO"] = "A-001";
            return false;
        }

        if($producto["ID_PROVEEDOR"] != $id_proveedor)
        {
            $procesado["MENSAJE"] = "Producto no asociado con el proveedor";
            $procesado["CODIGO"] = "A-002";
            return false;
        }

        if($producto["NOMBRE_PRODUCTO"] != $nombre_producto)
        {
            $procesado["MENSAJE"] = "Producto no coincide con el SKU";
            $procesado["CODIGO"] = "A-003";
            $procesado["NOMBRE_PRODUCTO_CORRECTO"] = $producto["NOMBRE_PRODUCTO"];
            return false;
        }

        $procesado["MENSAJE"] = "Producto encontrado";
        $procesado["CODIGO"] = "A-000";

        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["message"] = "El producto se proceso correctamente";
        $response["data"] = $procesado;

    }
    else
    {
        if($procesado)
        {
            $response["response"] = "warning";
            $response["message"] = $procesado["MENSJAE"];
            $response["data"] = $procesado;
        }
        else
        {
            $response["response"] = "error";
            $response["title"] = "¡Error al procesar el producto!";
            $response["message"] = "No se pudo procesar el producto, <br> <b> CÓDIGO:". $codigo_error." </b> <br> <b> MENSAJE:". $mensaje_error." </b> <br> <b> Contacta a tu administrador o a soporte con una captura del error </b>";
        }
    }
    print_r(json_encode($response));
}, $entidad."_validar_producto_orden_entrada_excel");

// ******************************************************************************************
// ************************** ORDENES DE COMPRAS CARGAR DETALLE *****************************
// ******************************************************************************************
// ================ GET ALL CATEGORIAS ================= 

$router->map( 'GET', "$entidad/all_categorias/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $respuesta = $database ->action(function ($database)use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, &$categorias)
    {
        $categorias = $database->select("TBL_KUBOTIX_INVENTARIO_CATEGORIAS", 
                                        [
                                            "ID", 
                                            "NOMBRE_CORTO_CATEGORIA",
                                            "CLAVE_INTERNA_CATEGORIA"
                                        ], 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000004 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return $categorias;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $categorias;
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
                                    "RUTA_SERVICIO" => "GET::/all_categorias/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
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
                            "message" => "No se pudo obtener las categorias <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de categorias",
                            "message" => "No se pudo obtener las categorias. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));

}, $entidad."get_categorias_all");
// =============== BÚSQUEDA DE PRODUCTOS RELACIONADOS CON UN SKU ==================
$router->map( 'GET', "$entidad/busqueda/productos/sku/", function(){
    global $database, $INSTANCIA;
    // Obtener el SKU de la solicitud GET
    $sku = $_GET['SKU'];
    $id_proveedor = $_GET['ID_PROVEEDOR'];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $productos_coincidencia = [];
    $respuesta = $database ->action(function ($database)use ($id_proveedor, $sku, &$codigo_error, &$mensaje_error, &$tipo_error, &$productos_coincidencia, $INSTANCIA)
    {
        $productos = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                        ["NOMBRE_PRODUCTO"], 
                                        [
                                            "SKU" => $sku,
                                            "ID_PROVEEDOR" => $id_proveedor,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000003 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if ($productos)
        {            
            $productos_coincidencia = array_map(function($producto) 
            {
                return $producto["NOMBRE_PRODUCTO"];
            }, $productos);
        }
        return true;
    }, true);

    if (!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "Productos encontrados";
        $response["data"] = $productos_coincidencia;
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
                                    "RUTA_SERVICIO" => "GET::/busqueda/productos/sku/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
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
                            "title" => "Error al realizar la busqueda del producto",
                            "message" => "No se pudo concretar la busqueda del producto debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al realizar la busqueda del producto",
                            "message" => "No se pudo concretar la busqueda del producto debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_busqueda_productos_sku");
// =============== REGISTRO DE UN SKU DE UN PRODUCTO PROCESADO DE EXCEL SIN SKU ==================
$router->map( 'POST', "$entidad/registrar/producto/sku/", function(){
    global $database, $INSTANCIA, $USUARIO;
    // Obtener los datos del cuerpo de la solicitud POST
    $data = json_decode(file_get_contents('php://input'), true);
    $sku = $data['SKU'];
    $id_proveedor = $data['ID_PROVEEDOR'];
    $nombre_producto = $data['NOMBRE_PRODUCTO'];
    $id_categoria = $data['ID_CATEGORIA'];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $respuesta = $database ->action(function ($database) use ($id_proveedor, $nombre_producto, $sku, $id_categoria, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        if(!$id_proveedor)
        {
            $codigo_error = "SOP-000001";
            $mensaje_error = "No se recibió el proveedor";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if(!$nombre_producto)
        {
            $codigo_error = "SOP-000002";
            $mensaje_error = "No se recepcionó el nombre del producto ";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if(!$sku)
        {
            $codigo_error = "SOP-000003";
            $mensaje_error = "No se recepcionó el sku del producto ";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if(!$id_categoria)
        {
            $codigo_error = "SOP-000004";
            $mensaje_error = "No se recepcionó la categoria del producto ";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $producto = $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_PROVEEDOR" => $id_proveedor,
                                            "SKU" => $sku,
                                            "NOMBRE_PRODUCTO" => $nombre_producto,
                                            "ID_CATEGORIA" => $id_categoria,
                                        ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = "BDS-000001".$error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);
    $response = [];
    if ($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "Éxito al insertar el producto";
        $response["message"] = "Insertado exitosamente";
    }
    else
    {
        // Inserción de errores.
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/registrar/producto/sku/",
                                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = "BDS-000002".$error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $id_error = $database->id();
            return true;
        },true);
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al insertar el producto",
                            "message" => "No se pudo insertar el producto debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al insertar el producto",
                            "message" => "No se pudo insertar el producto debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_registrar_producto_sku");


// **********************************************************************************
// ************************************ ALMACENES **********************************
// **********************************************************************************

    // ================ GET ALL ALMACENES =================

    $router->map('GET', "$entidad/all_almacenes/", function() {
        global $database, $INSTANCIA, $USUARIO;

        $response = [];
        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $almacenes = [];

        // Conexión a la base de datos y transacción
        $respuesta = $database->action(function($database) use (&$almacenes, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA) {

            $query = "
                SELECT *
                FROM TBL_KUBOTIX_INVENTARIO_ALMACENES
                WHERE ID_INSTANCIA = :instancia
                AND ARCHIVADO = 0
            ";

            // Parámetro de la instancia
            $params = [":instancia" => $INSTANCIA];
            // Ejecutar la consulta
            $almacenes = $database->query($query, $params)->fetchAll(PDO::FETCH_ASSOC);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000004 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        }, true);

        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "Listado de almacenes",
                "data" => $almacenes
            ];
        } else {
            $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/all_almacenes/",
                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
                    "USUARIO_INCIDENCIA" => $USUARIO,
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_error = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores) {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener el listado de almacenes",
                    "message" => "No se obtuvieron los datos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener el listado de almacenes",
                    "message" => "No se obtuvieron los datos debido a un error interno. <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_almacenes_all");


    // ================ GET ALL ESTATUS =================

    $router->map('GET', "$entidad/all_status/", function() {
        global $database, $INSTANCIA, $USUARIO;

        $response = [];
        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $results = [];

        $respuesta = $database->action(function($database) use (&$results, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA) {

            $select = "*";
            $from = "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS";
            $where = [
                "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.TIPO" => "ENTRADA",
                "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ARCHIVADO" => 0,
                "ORDER" => ["TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE" => "ASC"]
            ];

            $results = $database->select($from, $select, $where);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000005 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "Estados disponibles",
                "data" => $results,
            ];
        } else {
            $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/all_status/",
                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
                    "USUARIO_INCIDENCIA" => $USUARIO,
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_error = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores) {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener los estados",
                    "message" => "No se obtuvieron los datos. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener los estados",
                    "message" => "No se obtuvieron los datos debido a un error interno. <br><b>CÓDIGO: " . $codigo_error . "</b><br><b>MENSAJE: " . $mensaje_error . "</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "get_status_all");


    // ================ GET ALL REMISIONES =================

    $router->map('GET', "$entidad/all_remisiones/", function() {
        global $database, $INSTANCIA, $USUARIO;

        $response = [];
        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $results = [];

        $respuesta = $database->action(function($database) use (&$results, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA) {

            $select = "*";
            $from = "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA";
            $where = [
                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO" => 0,
                "ORDER" => ["TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO" => "ASC"]
            ];

            // Ejecutar la consulta de selección
            $results = $database->select($from, $select, $where);

            // Manejo de errores SQL
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "Lista de remisiones",
                "data" => $results,
            ];
        } else {
            $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/all_remisiones/",
                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
                    "USUARIO_INCIDENCIA" => $USUARIO,
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_error = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores) {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener las remisiones",
                    "message" => "No se obtuvieron los datos <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener las remisiones",
                    "message" => "No se obtuvieron los datos debido a un error interno. <br><b>CÓDIGO: " . $codigo_error . "</b><br><b>MENSAJE: " . $mensaje_error . "</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "get_remisiones_all");



    $router->map('GET', "$entidad/reporte/compras", function() {
        global $database, $INSTANCIA, $USUARIO;

        $response = [];
        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $reporte_compras = [];
        

        // Parámetros opcionales con validación
        $busqueda = isset($_REQUEST['b']) ? $_REQUEST['b'] : '';
        $id_almacen = isset($_REQUEST['a']) ? intval($_REQUEST['a']) : null;
        $id_remision = isset($_REQUEST['r']) ? intval($_REQUEST['r']) : null;
        $id_estatus = isset($_REQUEST['e']) ? intval($_REQUEST['e']) : null;
        $id_proveedor = isset($_REQUEST['pr']) ? intval($_REQUEST['pr']) : null;
       
        $pagina = $_REQUEST["p"];
        $registros_pagina = $_REQUEST["rp"];

        
        $total = 0;

        // Validación de instancia y conexión a la base de datos
        $respuesta = $database->action(function($database) use (&$id_proveedor, &$id_almacen, &$id_remision,&$busqueda, &$total, &$id_estatus, &$codigo_error, &$mensaje_error, &$tipo_error, &$reporte_compras, $INSTANCIA, $pagina, $registros_pagina) {

            // Si no hay columnas, usar las columnas por defecto
            $columns = [
                'col_remision' => 'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO',
                'col_isbn' => 'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU',
                'col_libro' => 'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO',
                'col_existencias' => 'TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS',
                'col_unidades_recibidas' => 'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA',
                'col_unidades_pagadas' => 'COALESCE(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS, 0)',
                'col_pago_unidad' => 'COALESCE(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.COSTO_PIEZA, 0)',
                'col_pago_total' => 'COALESCE(TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.COSTO_PIEZA * TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.PIEZAS_PAGADAS, 0)',
                'col_unidades_devueltas' => 'COALESCE(TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)',
                'col_precio_por_unidad' => 'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO',
                'col_descuento_por_unidad' => 'CASE 
                    WHEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO > 0 
                    THEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO - TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL
                    ELSE 0 
                END',
                'col_costo_por_unidad' => 'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL',
                'col_costo_en_porcentaje' => 'CASE 
                    WHEN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO > 0 
                    THEN ROUND((TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL / TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.PRECIO_VENTA_PUBLICO) * 100, 2)
                    ELSE NULL 
                END',
                'col_comentarios' => 'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.COMENTARIOS',
                'col_fecha_recibida' => 'TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.FECHA_RECIBIDO',
            ];
            
            //Columnas a seleccionar
            $select_columns = implode(", ", array_map(function($alias, $column) {
                return "$column AS '$alias'";
            }, array_keys($columns), $columns));
            
            //WHERE
            $where = "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA);

            if ($id_proveedor)
            {
                $where .= " AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_PROVEEDOR =" . $database->quote($id_proveedor);
            }
            if ($id_almacen)
            {
                $where .= " AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA =" . $database->quote($id_almacen);
            }
            if ($id_remision)
            {
                $where .= " AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID =" . $database->quote($id_remision);
            }
            if ($id_estatus)
            {
                $where .= " AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.STATUS =" . $database->quote($id_estatus);
            }
            if ($busqueda)
            {
                $where .= " AND (TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . 
                          " OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") .")";

            }

            $where .= " ORDER BY TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.CODIGO_INTERNO ASC, TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO ASC";

            //LIMIT
            $limit = "";

            if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) 
            {
                $limit .= (" LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
            }

            //Consulta Base
            $reporte_compras = $database->query("   SELECT $select_columns
                                                        FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                        INNER JOIN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE
                                                            ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ARCHIVADO = 0
                                                        INNER JOIN TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA
                                                            ON TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ARCHIVADO = 0
                                                        LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN
                                                            ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID_ALMACEN_ENTRADA
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0
                                                        LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE
                                                            ON TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_PRODUCTO_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID
                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE.ARCHIVADO = 0
                                                        LEFT JOIN (
                                                            SELECT ID_PRODUCTO, ID_ORDEN_ENTRADA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as CANTIDAD_DEVUELTA
                                                            FROM TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                            WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                            GROUP BY ID_PRODUCTO, ID_ORDEN_ENTRADA
                                                        ) TBL_KUBOTIX_COMPRAS_DEVOLUCIONES
                                                        ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_PRODUCTO
                                                        AND TBL_KUBOTIX_COMPRAS_DEVOLUCIONES.ID_ORDEN_ENTRADA = TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA.ID
                                                        WHERE " . $where . $limit)->fetchAll(PDO::FETCH_ASSOC);

            // Contar el total de registros
            $total = count($reporte_compras);

            //var_dump($database->last());

            // Manejo de errores en la base de datos
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000007 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        }, true);

        // Generar la respuesta
        if (!$mensaje_error)
        {
            $response = [
                "response" => "success",
                "title" => "Reporte de compras",
                "data" => $reporte_compras,
                "total" =>  $total,
            ];
        }
        else
        {
            // Log de errores en caso de fallo
            $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/reporte/compras",
                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
                    "USUARIO_INCIDENCIA" => $USUARIO,
                ]);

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

            if ($respuesta_log_errores)
            {
                $response = [
                    "response" => "error",
                    "title" => "Error al generar el reporte de compras",
                    "message" => "No se obtuvieron los datos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "Error al generar el reporte de compras",
                    "message" => "No se obtuvieron los datos debido a un error interno. <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_reporte_compras");

    // ================ GET OBTENER COLUMNAS =================
    $router->map('GET', "$entidad/configuracion/obtener_columnas", function() {
        global $database, $INSTANCIA, $USUARIO;

        $response = [];
        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;
        $columnas = [];

        // Validación de instancia y conexión a la base de datos
        $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$columnas, $INSTANCIA) {

            $configuracion_columnas = $database->get(
                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                [
                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                ],
                [
                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"
                ],
                [
                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CMP_TEXTOS_REPORTE_COMPRAS"
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000008 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if ($configuracion_columnas && isset($configuracion_columnas['VALOR'])) {
                $jsonString = $configuracion_columnas['VALOR'];
                $data = json_decode($jsonString, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $codigo_error = "SOP-000005";
                    $mensaje_error = "Error al decodificar el JSON de configuración";
                    $tipo_error = "PARAMETROS FALTANTES";
                    return false;
                }

                if (isset($data["APPS_VUE"][0]["COL_TITULOS"])) {
                    $columnas = $data["APPS_VUE"][0]["COL_TITULOS"];
                } else {
                    $codigo_error = "SOP-000006";
                    $mensaje_error = "No se encontraron columnas configuradas";
                    $tipo_error = "PARAMETROS FALTANTES";
                    return false;
                }
            } else {
                $codigo_error = "SOP-000007";
                $mensaje_error = "No se encontró configuración para las columnas";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            return true;
        }, true);
        if (!$mensaje_error) {
            $response = [
                "response" => "success",
                "title" => "Obtención de columnas",
                "columns" => $columnas
            ];
        } else {
            // Log de errores en caso de fallo
            $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/configuracion/obtener_columnas",
                    "UBICACION_ARCHIVO" => "kubotix-compras.php",
                    "USUARIO_INCIDENCIA" => $USUARIO,
                ]);

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $id_error = $database->id();
                return true;
            }, true);

            if ($respuesta_log_errores) {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener la configuración de columnas",
                    "message" => "No se obtuvieron los datos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener la configuración de columnas",
                    "message" => "No se obtuvieron los datos debido a un error interno. <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_get_configuracion_columnas");


// SOP-000007 |-- Ultimo error para validaciones generales
// BDS-000008 | -- Ultimo Error BD
?>
