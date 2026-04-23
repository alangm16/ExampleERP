<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/kubotix/ventas";
// KXV-000016 Validaciones generales
// BDV-000029 Error de base de datos (Consulta)

// ******************************************************************************************
// **************************** ORDENES DE SALIDA DE MERCANCÍA *****************************
// ******************************************************************************************



// =============== GET SINGLE ORDEN SALIDA (USO ESPECIFICO AL CARGAR VISTA DE DETALLE DE ORDEN DE COMPRA)==================
$router->map( 'GET', "$entidad/orden/salida/", function(){
    global $database, $INSTANCIA;

    $orden = $database->get(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", 
                                    [
                                        "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                        "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN_SALIDA" => "ID"],
                                        "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID(ID)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO(CODIGO)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_PERSONALIZADO(CODIGO_PERSONALIZADO)",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION(CREADO)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_PROGRAMADA_ENVIO(SOLICITADO)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA(PROGRAMADO_RECIBIDO)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA(RECIBIDO)",
                                        "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID(ID_STATUS)",
                                        "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.COMENTARIOS"

                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $_REQUEST["id_orden"],
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => "0"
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
    elseif($orden["STATUS"] != "CREADA") //Manejo de restricciones según los estados que presenta una orden
    {
        if($orden["STATUS"] == "RECHAZADA" || $orden["STATUS"] == "CANCELADA")
        {
            $codigo_error = "INT_002";
            $mensaje_error ="¡No puedes cargarle detalle a una orden que ya fue rechazada o cancelada!";
        }
        elseif($orden["STATUS"] == "COMPLETADA" || $orden["STATUS"] == "TRANSPORTE" || $orden["STATUS"] == "CONFIRMADA" || $orden["STATUS"] == "ENVIADA")
        {
            $codigo_error = "INT_003";
            $mensaje_error = "Después de la confirmación ya no se puede modificar la carga del detalle de una salida";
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

}, $entidad."_get_single_orden_salida");


// =============== GET SINGLE ORDEN SALIDA (USO ESPECIFICO PARA VALIDAR ORDEN DE SALIDA ANTES DE EJECUTARLA)==================
$router->map( 'GET', "$entidad/orden/salida/validar_dar_salida/", function(){
    global $database, $INSTANCIA;

    $orden = $database->get(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", 
                                [
                                    "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN_SALIDA" => "ID"],
                                    "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"]
                                ],
                                [
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID(ID)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO(CODIGO)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_PERSONALIZADO(CODIGO_PERSONALIZADO)",
                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION(CREADO)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_PROGRAMADA_ENVIO(SOLICITADO)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA(PROGRAMADO_RECIBIDO)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA(RECIBIDO)",
                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID(ID_STATUS)",
                                    "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.COMENTARIOS"
                                ],
                                [
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $_REQUEST["id_orden"],
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => "0"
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
        $mensaje_error = "Esta órden no existe, probablemente hubo pérdida de datos";
    }
    elseif($orden["ARCHIVADO"] != 0)
    {
        $codigo_error = "INT_002";
        $mensaje_error = "Esta órden fue eliminada anteriormente";
    }
    else if($orden["STATUS"] != "CREADA" && $orden["STATUS"] != "CONFIRMADA" && $orden["STATUS"] != "ENVIADA" && $orden["STATUS"] != "TRANSPORTE" ) //Manejo de restricciones según los estados que presenta una orden
    {
        if($orden["STATUS"] == "RECHAZADA")
        {
            $codigo_error = "INT_003";
            $mensaje_error ="¡No puedes cargarle detalle a una orden que ya fue rechazada!";
        }
        else
        {
            $codigo_error = "INT_004";
            $mensaje_error = "Esta orden no tiene un estado para darle salida ";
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

}, $entidad."_get_single_orden_and_validar_dar_salida");


// =============== GET ALL ORDENES SALIDA ==================
$router->map( 'GET', "$entidad/ordenes/salida/", function(){
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $status = $_REQUEST["status"];
    $busqueda = $_REQUEST["busqueda"];
    
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0";
    $limit = "";

    if ($busqueda != 'null' && $busqueda != "") {
        $where .= " AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO LIKE '%".$busqueda."%'";
    }
    if ($status != 'null' && $status != ""){
        $where .= " AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID = ".$status;
    }
    if ($cliente != 'null' && $cliente != "") {
        $where .= " AND TBL_KUBOTIX_COMERCIAL_CLIENTES.ID = ".$cliente;
    }
    if ($almacen != 'null' && $almacen != '') {        
        $where .= " AND TBL_KUBOTIX_INVENTARIO_ALMACENES.ID = ".$almacen;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where .= " AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION >= '".$fecha_incial." 00:00:00'";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where .= " AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION <= '".$fecha_final." 23:59:59'";
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $limit = " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
    }
    
    $ordenes_salida = $database->query("SELECT 
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`ID` AS `ID`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`CODIGO_INTERNO` AS `CODIGO`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`CODIGO_PERSONALIZADO` AS `CODIGO_PERSONALIZADO`,
                                                `TBL_KUBOTIX_COMERCIAL_CLIENTES`.`ID` AS `ID_CLIENTE`,
                                                `TBL_KUBOTIX_COMERCIAL_CLIENTES`.`NOMBRE` AS `CLIENTE`,
                                                `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`ID` AS `ID_ALMACEN`,
                                                `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`NOMBRE_ALMACEN` AS `ALMACEN`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FECHA_ELABORACION` AS `CREADO`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FECHA_PROGRAMADA_ENVIO` AS `PROGRAMADO`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FECHA_ESTIMADA_LLEGADA` AS `ESTIMADO_LLEGADA`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FECHA_RECEPCION` AS `RECIBIDO`,
                                                `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`ID` AS `ID_STATUS`,
                                                `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`NOMBRE` AS `STATUS`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`DETALLE_CARGADO` AS `DETALLE_CARGADO`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`TIPO_INTENCION_PAGO`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`COMENTARIOS`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`PRECIOS_Y_UNIDADES`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FECHA_ELABORACION`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FACTURADO`,
                                                `TBL_KUBOTIX_FACTURACION_FACTURA`.`ID` AS `FACTURA`,
                                                2 AS COLOR,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE`.`CANTIDAD_PRODUCTOS` AS `CANTIDAD_PRODUCTOS`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE`.`PRODUCTOS_CON_DATOS_FISCALES` AS `PRODUCTOS_CON_DATOS_FISCALES`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE`.`PRODUCTOS_CON_IMPUESTOS` AS `PRODUCTOS_CON_IMPUESTOS`,
                                            CASE
                                                    WHEN (TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA - IFNULL(SUM(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA),0) - IFNULL(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS ,0 ) ) > 0 THEN true
                                                    ELSE false
                                                END AS `EXIS_POR_PAGAR`

                                            FROM 
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA` 

                                            INNER JOIN 
                                                `TBL_KUBOTIX_COMERCIAL_CLIENTES` 
                                                ON `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`ID_CLIENTE` = `TBL_KUBOTIX_COMERCIAL_CLIENTES`.`ID` 
                                            INNER JOIN 
                                                `TBL_KUBOTIX_INVENTARIO_ALMACENES` 
                                                ON `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`ID_ALMACEN_SALIDA` = `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`ID` 
                                            INNER JOIN 
                                                `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS` 
                                                ON `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`STATUS` = `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`ID`
                                            LEFT JOIN (
                                                SELECT 
                                                    ID_PRODUCTO, 
                                                    ID_ORDEN_SALIDA, 
                                                    COALESCE(SUM(CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA
                                                FROM 
                                                    TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                WHERE 
                                                    STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                GROUP BY 
                                                    ID_PRODUCTO, ID_ORDEN_SALIDA
                                            ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                            ON 
                                                TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID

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
                                                TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                            LEFT JOIN (
                                                SELECT 
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA,
                                                    COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) AS CANTIDAD_ENVIADA,
                                                    COALESCE(COUNT(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID), 0) AS CANTIDAD_PRODUCTOS,
                                                    SUM((CASE 
                                                            WHEN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO_SERVICIO IS NOT NULL AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_UNIDAD_MEDIDA IS NOT NULL AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_OBJETO_IMPUESTO IS NOT NULL THEN 1
                                                            ELSE 0
                                                        END)
                                                        ) AS PRODUCTOS_CON_DATOS_FISCALES,
                                                    COUNT(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID) AS PRODUCTOS_CON_IMPUESTOS
                                                FROM 
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID_ORDENES_DETALLE = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID
                                                GROUP BY 
                                                    ID_ORDEN_SALIDA
                                            ) TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                            ON 
                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                            LEFT JOIN 
                                                TBL_KUBOTIX_FACTURACION_FACTURA ON TBL_KUBOTIX_FACTURACION_FACTURA.ID_ORDEN_VENTA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID

                                            WHERE
                                                ".$where."
                                            GROUP BY 
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`ID`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`CODIGO_INTERNO`,
                                                `TBL_KUBOTIX_COMERCIAL_CLIENTES`.`ID`,
                                                `TBL_KUBOTIX_COMERCIAL_CLIENTES`.`NOMBRE`,
                                                `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`ID`,
                                                `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`NOMBRE_ALMACEN`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FECHA_ELABORACION`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FECHA_PROGRAMADA_ENVIO`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FECHA_ESTIMADA_LLEGADA`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`FECHA_RECEPCION`,
                                                `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`ID`,
                                                `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`NOMBRE`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`DETALLE_CARGADO`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`TIPO_INTENCION_PAGO`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`COMENTARIOS`,
                                                `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`PRECIOS_Y_UNIDADES`
                                            ORDER BY 
                                                `ID` DESC

                                            ".$limit.";"
    )->fetchAll( PDO::FETCH_ASSOC );
    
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

// =============== GET MOVIMIENTOS PUNTO DE VENTA ==================
$router->map( 'GET', "$entidad/bitacora/punto_venta/", function(){
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $proveedor = $_REQUEST["proveedor"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Bandera para solo contar sin cargar datos
    $solo_contar = isset($_REQUEST["solo_contar"]) && $_REQUEST["solo_contar"] == "true";

    //Implementación dinámica de condiciones de la consulta base
    $where_base = [
        "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => "0"
    ];

    if ($cliente != 'null' && $cliente != '') {
        $where_base["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"] = $cliente;
    }
    if ($almacen != 'null' && $almacen != '') {
        $where_base["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $almacen;
    }
    if ($proveedor != 'null' && $proveedor != '') {
        $where_base["TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID"] = $proveedor;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }

    $num_ordenes = 0;
    $ordenes_salida = [];

    if($solo_contar)
    {
        $where_conditions = [];
        $where_params = [];

        if(isset($where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA"]))
        {
            $where_conditions[] = "`TBL_KUBOTIX_POS_VENTAS_TICKETS`.`ID_INSTANCIA` = :instancia";
            $where_params[":instancia"] = $where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA"];
        }
        if(isset($where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO"]))
        {
            $where_conditions[] = "`TBL_KUBOTIX_POS_VENTAS_TICKETS`.`ARCHIVADO` = :archivado";
            $where_params[":archivado"] = $where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO"];
        }
        if(isset($where_base["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"]))
        {
            $where_conditions[] = "`TBL_KUBOTIX_COMERCIAL_CLIENTES`.`ID` = :cliente";
            $where_params[":cliente"] = $where_base["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"];
        }
        if(isset($where_base["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"]))
        {
            $where_conditions[] = "`TBL_KUBOTIX_INVENTARIO_ALMACENES`.`ID` = :almacen";
            $where_params[":almacen"] = $where_base["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"];
        }
        if(isset($where_base["TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID"]))
        {
            $where_conditions[] = "`TBL_KUBOTIX_COMPRAS_PROVEEDORES`.`ID` = :proveedor";
            $where_params[":proveedor"] = $where_base["TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID"];
        }
        if(isset($where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[>=]"]))
        {
            $where_conditions[] = "`TBL_KUBOTIX_POS_VENTAS_TICKETS`.`FECHA_CREACION` >= :fecha_inicial";
            $where_params[":fecha_inicial"] = $where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[>=]"];
        }
        if(isset($where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[<=]"]))
        {
            $where_conditions[] = "`TBL_KUBOTIX_POS_VENTAS_TICKETS`.`FECHA_CREACION` <= :fecha_final";
            $where_params[":fecha_final"] = $where_base["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[<=]"];
        }

        $where_sql = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

        $count_query = "SELECT COUNT(DISTINCT `TBL_KUBOTIX_POS_VENTAS_TICKETS`.`ID`) as total 
                        FROM `TBL_KUBOTIX_POS_VENTAS_TICKETS` 
                        LEFT JOIN `TBL_KUBOTIX_INVENTARIO_ALMACENES` ON `TBL_KUBOTIX_POS_VENTAS_TICKETS`.`ID_ALMACEN` = `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`ID`
                        LEFT JOIN `TBL_KUBOTIX_COMERCIAL_CLIENTES` ON `TBL_KUBOTIX_POS_VENTAS_TICKETS`.`ID_CLIENTE` = `TBL_KUBOTIX_COMERCIAL_CLIENTES`.`ID`
                        LEFT JOIN `TBL_KUBOTIX_POS_VENTAS_DETALLADAS` ON `TBL_KUBOTIX_POS_VENTAS_TICKETS`.`ID` = `TBL_KUBOTIX_POS_VENTAS_DETALLADAS`.`ID_TICKET`
                        LEFT JOIN `TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN` ON `TBL_KUBOTIX_POS_VENTAS_DETALLADAS`.`ID_PRODUCTO_ALMACEN` = `TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN`.`ID`
                        LEFT JOIN `TBL_KUBOTIX_INVENTARIO_PRODUCTOS` ON `TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN`.`ID_PRODUCTO` = `TBL_KUBOTIX_INVENTARIO_PRODUCTOS`.`ID`
                        LEFT JOIN `TBL_KUBOTIX_COMPRAS_PROVEEDORES` ON `TBL_KUBOTIX_INVENTARIO_PRODUCTOS`.`ID_PROVEEDOR` = `TBL_KUBOTIX_COMPRAS_PROVEEDORES`.`ID`
                        " . $where_sql;

        $count_result = $database->query($count_query, $where_params)->fetchAll(PDO::FETCH_ASSOC);
        $num_ordenes = isset($count_result[0]['total']) ? (int)$count_result[0]['total'] : 0;
    }
    else
    {
        $where = array_merge($where_base, [
            "ORDER" => [ "ID" => "DESC"]
        ]);

        if ($pagina != 'null' && $pagina != null && $registros_pagina != 'null' && $registros_pagina != null) {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $ordenes_salida = $database->select(   "TBL_KUBOTIX_POS_VENTAS_TICKETS", 
                                                    [
                                                        "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                        "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                        "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],  
                                                        "[>]TBL_KUBOTIX_POS_VENTAS_DETALLADAS" => ["ID" => "ID_TICKET"], 
                                                        "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN" => "ID"],
                                                        "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                        "[>]TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS" => ["TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID" => "ID_TICKET_DETALLE"],
                                                        "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"]                                              
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.FOLIO_VOUCHER",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.HORA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO_PROPINA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.UUID_SYNC",
                                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",  
                                                        "TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO)",
                                                        "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                                        "COLOR" => Medoo\Medoo::raw("2"),
                                                        "CANTIDAD_PRODUCTOS" => Medoo\Medoo::raw("COUNT(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID)"),
                                                        "PRODUCTOS_CON_DATOS_FISCALES" => Medoo\Medoo::raw("SUM((CASE 
                                                                                                                    WHEN TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_SERVICIO IS NOT NULL AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_UNIDAD_MEDIDA IS NOT NULL AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_OBJETO_IMPUESTO IS NOT NULL THEN 1
                                                                                                                    ELSE 0
                                                                                                                END)
                                                                                                                )
                                                                                                            "),
                                                        "PRODUCTOS_CON_IMPUESTOS" => Medoo\Medoo::raw("COUNT(TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID)"),
                                                   
                                                    ],
                                                    array_merge($where, [
                                                        "GROUP" => "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID"
                                                    ])
        );

        $num_ordenes = count($ordenes_salida);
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
        $response["data"] = $ordenes_salida;              
        $response["NUM_ORDENES"] = $num_ordenes;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."_bitacora_punto_venta");

// ================ GET DETALLE MOVIMIENTO PUNTO DE VENTA ==================
$router->map( 'GET', "$entidad/bitacora/detalles_punto_venta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura del ID del Ticket
    $id = $_REQUEST["id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($id, $INSTANCIA, &$detalles, &$codigo_error, &$mensaje_error, $tipo_error)
    {
        // Obtener la información
        $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                        [
                                            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA(COSTO_UNITARIO)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $id,
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => "0"
                                        ]);

                    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000030 | " . $error_info[1];
            $mensaje_error = "Error en la consulta de variables de instancia" . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //obtener el total de los impuestos
        foreach ($detalles as &$detalle) 
        {
            $total_impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                                [
                                                    "TOTAL_IMPUESTO" => Medoo\Medoo::raw("ROUND(SUM({$detalle["PRECIO_TOTAL"]} - ({$detalle["PRECIO_TOTAL"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)")
                                                ],
                                                [
                                                    "ID_TICKET_DETALLE" => $detalle["ID"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
            );

            if($database->error()[2])
            {
                $codigo_error = "BDV-000031 | " . $database->error()[1];
                $mensaje_error = "Error en la consulta de impuestos" . $database->error()[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($total_impuestos[0]["TOTAL_IMPUESTO"])
            {
                $detalle["TOTAL_IMPUESTO_APLICADO"] = $total_impuestos[0]["TOTAL_IMPUESTO"];
            }
            else
            {
                $detalle["TOTAL_IMPUESTO_APLICADO"] = 0.00;
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "Detalle de la venta obtenido correctamente";
        $response["data"] = $detalles;                      
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, &$response)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => "CONSULTA SQL",
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/bitacora/detalles_punto_venta/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
                            "message" => "No se pudo obtener la información del ticket <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de datos",
                            "message" => "No se pudo obtener la información del ticket <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }
    

    print_r(json_encode($response));
}, $entidad."_detalles_punto_venta");


// ================ CANCELAR UN TICKET ==================
$router->map( 'PUT', "$entidad/bitacora/cancelar_ticket/", function(){
    global $database, $INSTANCIA, $USUARIO;

    // Lectura del ID del Ticket
    $id = $_REQUEST["id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    
    $respuesta = $database->action(function($database) use ($id, $INSTANCIA, $USUARIO)
    {
        
        // Obtener la información
        $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                        [
                                            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA(COSTO_UNITARIO)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS(EXISTENCIA_ANTERIOR)"
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $id,
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => "0"
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BPV-000100 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$detalles)
        {
            $codigo_error = "BPV-000101";
            $mensaje_error = "No se encontraron detalles para el ticket";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        // Regresar existencias al inventario
        foreach ($detalles as $detalle) 
        {

            $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", 
                                [
                                    "EXISTENCIAS[+]" => $detalle["CANTIDAD"],
                                    "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID" => $detalle["ID_PRODUCTO_ALMACEN"]
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BPV-000102 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            // REGISTRAR EN BITACORA DE MOVIMIENTOS
            $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_PRODUCTO_ALMACEN" => $detalle["ID_PRODUCTO_ALMACEN"],
                                    "TIPO_MOVIMIENTO" => "ENTRADA",
                                    "EXISTENCIA_ANTERIOR" => $detalle["EXISTENCIA_ANTERIOR"],
                                    "EXISTENCIA_NUEVA" => $detalle["EXISTENCIA_ANTERIOR"] + $detalle["CANTIDAD"],
                                    "CANTIDAD" => $detalle["CANTIDAD"],
                                    "HACIA" => $detalle["ID_ALMACEN"],
                                    "FECHA_MOVIMIENTO" => Medoo\Medoo::raw("NOW()"),
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "RESUMEN" => "Devolución de existencias al inventario por cancelación de la venta con ID de ticket: $id en el producto: ".$detalle["ID_PRODUCTO"],
                                    "ARCHIVADO" => 0,
                                    "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                    "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BPV-000103 | " . $database->error()[1];
                $mensaje_error = $database->error()[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        // ARCHIVAR LOS REGISTROS DE VENTA EN LAS TABLAS DE DETALLES Y DE TICKETS
        $database->update("TBL_KUBOTIX_POS_VENTAS_DETALLADAS", 
                            [
                                "ARCHIVADO" => 1,
                                "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ], 
                            [
                                "ID_TICKET" => $id,
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BPV-000104 | " . $database->error()[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }



        $database->update("TBL_KUBOTIX_POS_VENTAS_TICKETS", 
                            [
                                "ARCHIVADO" => 1,
                                "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ], 
                            [
                                "ID" => $id,
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BPV-000105 | " . $database->error()[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "¡Venta cancelada correctamente!",
                        "message" => "La venta ha sido cancelada correctamente."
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
                                    "RUTA_SERVICIO" => "PUT::/bitacora/cancelar_ticket/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
                            "title" => "¡No logramos cancelar la venta!",
                            "message" => "Hubo un problema interno al intentar cancelar la venta.".$mensaje_error."<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos cancelar la venta!",
                            "message" => "Hubo un problema interno al intentar cancelar la venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_cancelar_ticket");


// =============== ENVÍO CORREO CON TICKET ==================
$router->map( 'POST', "$entidad/bitacora/envio_ticket/", function(){
    global $database,$mailjet,$mailjet_resources, $INSTANCIA, $USUARIO, $global_apiserver, $TOKEN, $SESION_HASH;

    $id_ticket = $_REQUEST['id'];
    $email_destinatario = $_REQUEST['email'];

    $codigo_error = "";
    $mensaje_error = "";

    //Transacción de manejo de inserción de la orden de salida
    $respuesta = $database->action(function($database) use (&$id_ticket,&$email_destinatario,&$codigo_error, &$mensaje_error, $INSTANCIA, $TOKEN, $SESION_HASH, $USUARIO,&$mailjet, &$mailjet_resources, $global_apiserver) 
    {
        //Traemos la configuración del ticket
        $endpoint = $global_apiserver . "/private/kubotix/configuracion/configuracion/all_variables/";
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $endpoint);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'token: ' . $TOKEN, 'sesion: ' . $SESION_HASH));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $ejecucion_curl = curl_exec($curl);
        curl_close($curl);
        if($ejecucion_curl == false)
        {
            $codigo_error = "SOP-000077";
            $mensaje_error = "No se han podido obtener las configuraciones globales";
            $tipo_error = "ERROR EN SERVICIO";
            return false;
        }
        
        $response = json_decode($ejecucion_curl,true);

        if($response['response'] != 'success')
        {
            $codigo_error = "SOP-000078";
            $mensaje_error = "No se pudo obtener la configuración del ticket: " . $response['message'];
            $tipo_error = "ERROR CONSULTA EN SERVICIO";
            return false;
        }

        $POS_TICKET_EMAIL_CONFIG = $response["data"]["POS_TICKET_EMAIL_CONFIG"];

        $id_variable = $database->get("TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES",
            "ID",
            [
                "CLAVE" => "VNT_POS_LEYENDA_PIE_TICKET"
            ]
        );

        $leyenda = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
            "VALOR",
            [
                "CLAVE" => $id_variable,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        );

        // Inicio de consulta con curl datos ticket
        $endpoint = $global_apiserver . "/private/kubotix/pos/descarga_ticket/?id=".$id_ticket;
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $endpoint);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'token: ' . $TOKEN, 'sesion: ' . $SESION_HASH));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $ejecucion_curl = curl_exec($curl);
        curl_close($curl);

        
        if($ejecucion_curl == false)
        {
            $codigo_error = "SOP-000079";
            $mensaje_error = "No se ha podido obtener los datos de ticket";
            $tipo_error = "DATOS TICKET";
            return false;
        }
        
        $response = json_decode($ejecucion_curl,true);

        if($response['response'] != 'success')
        {
            $codigo_error = "SOP-000080";
            $mensaje_error = "No se pudieron obtener los datos del ticket: " . $response['message'];
            $tipo_error = "ERROR CONSULTA EN SERVICIO";
            return false;
        }

        // Datos Ticket
        $datos_generales = $response["data"]["datos_generales"];
        $lista_productos = $response["data"]["lista_productos"];
        $impuestos = $response["data"]["IMPUESTOS"];

        $descripcion =  "
        <body style='margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;'>
            <table role='presentation' style='width: 100%; border-collapse: collapse;'>
                <tr>
                    <td style='padding: 0;'>
                        <table role='presentation' style='width: 100%; max-width: 400px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);'>
                            <!-- Encabezado -->
                            <tr>
                                <td style='text-align: center; padding: 20px;'>
                                    <h2 style='font-size: 22px; margin: 10px 0;'>".$POS_TICKET_EMAIL_CONFIG["NOMBRE_EMPRESA"]."</h2>
                                    <p style='font-size: 16px; margin: 2px 0;'>Sucursal ".$datos_generales["SUCURSAL"]."</p>
                                    <p style='font-size: 16px; margin: 2px 0;'>".$datos_generales["DIRECCION_SUCURSAL"]."</p>
                                    <p style='font-size: 15px; margin: 5px 0;'>
                                        <strong>No. Ticket:</strong>".$datos_generales["NO_RECIBO"]."<br>
                                        <strong>Fecha:</strong>".$datos_generales["FECHA"]."&nbsp; | &nbsp;
                                        <strong>Hora:</strong>".$datos_generales["HORA"]."
                                    </p>
                                </td>
                            </tr>

                            <!-- Detalle de compra -->
                            <tr>
                                <td style='padding: 20px;'>
                                    <table role='presentation' style='width: 100%; border-collapse: collapse; border-top: solid 1.5px #ABABAB; border-bottom: solid 1.5px #ABABAB; font-size: 14px;'>
                                        <tr style='text-align: center; vertical-align: top;'>
                                            <th>#</th>
                                            <th>Producto</th>
                                            <th>Cant.</th>
                                            <th>C/U</th>
                                            <th style='text-align: right;'>Importe</th>
                                        </tr>";

                                        $contador = 0;
                                        // Construcción de datos por productos
                                        foreach($lista_productos as $producto)
                                        {
                                            $contador++;
                                            $pu = number_format($producto["PRECIO_UNITARIO"] * $producto["CANTIDAD"],2); //PU = Precio Unitario
                                            $descripcion.="<tr style='vertical-align: top;'>
                                                <td style='text-align: left;'>".$contador."</td>
                                                <td style='text-align: center;'>".$producto["SKU"]."<br><span>".$producto["NOMBRE_PRODUCTO"]."</span></td>
                                                <td style='text-align: center;'>".$producto["CANTIDAD"]."</td>
                                                <td style='text-align: center;'>$".$producto["PRECIO_UNITARIO"]."</td>
                                                <td style='text-align: center;'>$".$pu."<br><span>";

                                                if($producto["MONTO_DESCUENTO"] > 0)
                                                {
                                                    $descripcion.="$-". $producto["MONTO_DESCUENTO"]."</span></td>";
                                                }
                                                else
                                                {
                                                    $descripcion.="</td>";
                                                }
                                        }

                                    // Construcción de datos totales
                                    $descripcion.="</tr></table>
                                    <div style='font-size: 15px; text-align: right; margin-top: 10px;'>
                                        <strong>Subtotal:</strong> $".$datos_generales["SUBTOTAL"]."<br>
                                        ". ($datos_generales["TOTAL_IMPUESTOS"] != "0.00" ? "<strong>IVA (16%):</strong> $".$datos_generales["TOTAL_IMPUESTOS"]."<br>" : "").
                                        "<strong>Descuento:</strong> $-".$datos_generales["MONTO_DESCUENTO"]."<br>
                                        <strong>Propina:</strong> $".$datos_generales["MONTO_PROPINA"]." <br>
                                        <hr>
                                        <strong>Total:</strong> <span style='font-size: 18px;'> $".(floatval($datos_generales["TOTAL"]) + floatval($datos_generales["MONTO_PROPINA"]))."</span>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Pago -->
                            <tr>
                                <td style='text-align: right; padding: 10px 20px; border-top: solid 1.5px #ABABAB;'>
                                    <strong>".$datos_generales["TIPO_PAGO"].":</strong> $".(floatval($datos_generales["TOTAL"]) + floatval($datos_generales["MONTO_PROPINA"]))."
                                </td>
                            </tr>
                            
                            <!-- Código de barras y mensaje de agradecimiento -->
                            <tr>
                                <td style='text-align: center; padding: 20px;'>
                                    <svg id='barcode'></svg>
                                    <p style='font-size: 15px;'>TSK: ".$id_ticket."</p>
                                    <p style='font-size: 13px; margin-top: 10px;'>".$leyenda."</p>
                                    <h3>¡GRACIAS POR SU COMPRA!</h3>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        ";

        //Para usar la función general de envío de correos, se usa un array
        $correos = [];
        $correos[0] = $email_destinatario;
        
       $status_envio = envio_correo_masivos($correos, $descripcion, $POS_TICKET_EMAIL_CONFIG["ID_TEMPLATE"], $POS_TICKET_EMAIL_CONFIG["NOMBRE_EMPRESA"], $POS_TICKET_EMAIL_CONFIG["EMAIL_REMITENTE"], $mailjet, $mailjet_resources);
        if (!$status_envio) 
		{
		    $codigo_error = "SOP-000007";
			$mensaje_error = "No se logró enviar un correo";
			$tipo_error = "ENVIO DE CORREO";
            return false;
		}
        return true;
    }, true);
    

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "¡Ticket enviado correctamente!",
                        "message" => "El ticket ha sido enviado correctamente."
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
                                    "RUTA_SERVICIO" => "POST::/bitacora/envio_ticket/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
                            "title" => "¡No logramos enviar el ticket!",
                            "message" => "Hubo un problema interno al intentar enviar el ticket.".$mensaje_error."<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos enviar el ticket!",
                            "message" => "Hubo un problema interno al intentar enviar el ticket. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_envio_ticket_email");


// =============== INSERT ORDEN SALIDA ==================
$router->map( 'POST', "$entidad/orden/salida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $oden_salida = file_get_contents('php://input');
    $oden_salida = json_decode($oden_salida, true);


    $id_orden_insertada = 0;
    $codigo_error = "";
    $mensaje_error = "";

    //Transacción de manejo de inserción de la orden de salida
    $respuesta = $database->action(function($database) use ($oden_salida, &$id_orden_insertada, &$codigo_error, &$mensaje_error, $INSTANCIA, &$codigo_autogenerado, $USUARIO) 

    {
        // A continuación se realiza la generación del código (folio) de la orden de venta
        // Se describe el algoritmo aquí: https://clevercloudmx.atlassian.net/browse/CCK-287
        $existe_folio = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS", "CONSECUTIVO",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_CLIENTE" => $oden_salida["ID_CLIENTE"],
                "ID_ALMACEN" => $oden_salida["ID_ALMACEN_SALIDA"]
            ]);
        //Verificar si existe la combinación ID_CLIENTE - ID_ALMACEN - ID_INSTANCIA en la tabla TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS
        if (!$existe_folio) {
            //Si no existe: insertar un nuevo registro con CONSECUTIVO = 1
            $database->insert("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS", 
                [ // INSERT
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_CLIENTE" => $oden_salida["ID_CLIENTE"],
                    "ID_ALMACEN" => $oden_salida["ID_ALMACEN_SALIDA"]
                ]);
        }
        // Obtener el CONSECUTIVO
        $folio = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS", "CONSECUTIVO",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_CLIENTE" => $oden_salida["ID_CLIENTE"],
                "ID_ALMACEN" => $oden_salida["ID_ALMACEN_SALIDA"]
            ]);
        // Obtener la CLAVE Proveedor
        $clave_cliente = $database->get("TBL_KUBOTIX_COMERCIAL_CLIENTES", "CLAVE",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $oden_salida["ID_CLIENTE"]
            ]);
        // Obtener la CLAVE Almacen
        $clave_almacen = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACENES", "CLAVE",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $oden_salida["ID_ALMACEN_SALIDA"]
            ]);

        // Rellenar de ceros a la izquierda el folio
        $folio = str_pad($folio, 6, "0", STR_PAD_LEFT);

        //Generar el código CLAVE Proveedor + CLAVE Almacen + CONSECTIVO a 6 CIFRAS
        $codigo_autogenerado = "$clave_cliente-$clave_almacen-$folio";

        $resultado = $database -> insert(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CLIENTE" => $oden_salida["ID_CLIENTE"],
                                                    "ID_ALMACEN_SALIDA" => $oden_salida["ID_ALMACEN_SALIDA"],
                                                    "CODIGO_INTERNO" =>  $codigo_autogenerado,
                                                    "CODIGO_PERSONALIZADO" => isset($oden_salida["CODIGO_PERSONALIZADO"]) ? $oden_salida["CODIGO_PERSONALIZADO"] : null,
                                                    "FECHA_PROGRAMADA_ENVIO" => $oden_salida["FECHA_PROGRAMADA_ENVIO"],
                                                    "FECHA_ESTIMADA_LLEGADA" => $oden_salida["FECHA_ESTIMADA_LLEGADA"],
                                                    "FECHA_RECEPCION" => $oden_salida["FECHA_RECEPCION"],
                                                    "STATUS" => $oden_salida["STATUS"],
                                                    "TIPO_INTENCION_PAGO" => $oden_salida["TIPO_INTENCION_PAGO"],
                                                    "COMENTARIOS" => $oden_salida["COMENTARIOS"],
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO,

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
        $database->update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS", 
        [
            "CONSECUTIVO[+]" => 1
        ],
        [ // WHERE
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_CLIENTE" => $oden_salida["ID_CLIENTE"],
            "ID_ALMACEN" => $oden_salida["ID_ALMACEN_SALIDA"]
        ]);
        if ($database->error()[2]) //Catch de errores al ejecutar consulta
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        
        return true;
    }, true, $oden_salida, $id_orden_insertada, $codigo_error, $mensaje_error, $INSTANCIA, $codigo_autogenerado);
    

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Orden creada correctamente!", "id"=>$id_orden_insertada, "codigo_interno" => $codigo_autogenerado,
                    "message"=>"Tu orden fue creada exitosamente con el folio <br><strong>".$codigo_autogenerado."</strong>"];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos crear la orden de salida!", 
                    "message"=>"Hubo un problema interno al intentar crear tu oroden de salida.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_insert_orden_salida");



// =============== UPDATE ORDEN SALIDA ==================
$router->map('PUT', "$entidad/orden/salida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $orden_salida = file_get_contents('php://input');
    $orden_salida = json_decode($orden_salida, true);

    $id_orden_insertada = 0;
    $codigo_error = "";
    $mensaje_error = "";


    $respuesta = $database->action(function($database) use ($orden_salida, &$id_orden_insertada, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        //
        $resultado = $database -> update(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                                [
                                                    "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                                                    "ID_ALMACEN_SALIDA" => $orden_salida["ID_ALMACEN_SALIDA"],
                                                    "CODIGO_PERSONALIZADO" => isset($orden_salida["CODIGO_PERSONALIZADO"]) ? $orden_salida["CODIGO_PERSONALIZADO"] : null,
                                                    "FECHA_PROGRAMADA_ENVIO" => $orden_salida["FECHA_PROGRAMADA_ENVIO"],
                                                    "FECHA_ESTIMADA_LLEGADA" => $orden_salida["FECHA_ESTIMADA_LLEGADA"],
                                                    "FECHA_RECEPCION" => $orden_salida["FECHA_RECEPCION"],
                                                    "COMENTARIOS" => $orden_salida["COMENTARIOS"],
                                                    "STATUS" => $orden_salida["STATUS"],
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ],
                                                [
                                                    'ID' => $orden_salida['ID']
                                                ]
        );
        $status = $database -> get ( "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS",["NOMBRE"],["ID_INSTANCIA" => $INSTANCIA,"ID" => $orden_salida["STATUS"], "TIPO" => "SALIDA", "ARCHIVADO" => 0]); // Se obtiene el nombre del nuevo estado asigando a la orden de venta.

        $detalles = $database -> select ("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE","*",["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_SALIDA" => $orden_salida["ID"], "ARCHIVADO" => 0]); // Se obtiene la información de los productos relacionados a la orden de venta.

        $cuentas = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR","*",["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_SALIDA" => $orden_salida["ID"], "ARCHIVADO" => 0]); // Se obtiene la información de la cuenta por cobrar

        $codigo_interno = $database -> get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA","*",["ID_INSTANCIA" => $INSTANCIA, "ID" => $orden_salida["ID"], "ARCHIVADO" => 0]);

        if($status["NOMBRE"] === "RECHAZADA"){
            if ($database->has("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_SALIDA" => $orden_salida["ID"]])){
                $database -> update( "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", ["STATUS" => "CANCELADO"],["ID_INSTANCIA" => $INSTANCIA, "ID_ORDEN_SALIDA" => $orden_salida["ID"]]);

                foreach($detalles as $key => $det){                
                    $infoProducto = $database -> get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN","*",["ID_INSTANCIA" => $INSTANCIA, "ID_PRODUCTO" => $det["ID_PRODUCTO"], "ID_ALMACEN" => $cuentas["ID_ALMACEN"]]); //Se obtiene la información actual del producto en almacen 
        
                    $nuevaExistencia = intval($infoProducto["EXISTENCIAS"]) + intval($det["CANTIDAD_ENVIADA"]); // La nueva cantidad de existencias sera en base a la cantidad actual de existencias más la cantidad enviada en la orden de salida            
        
                    $database -> update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["EXISTENCIAS" => $nuevaExistencia],["ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $cuentas["ID_ALMACEN"], "ID_PRODUCTO" => $det["ID_PRODUCTO"]]); //Se actualiza las existencias de cada producto
                        
                    $id = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", "*",["ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $cuentas["ID_ALMACEN"], "ID_PRODUCTO" => $det["ID_PRODUCTO"]]);
        
                    $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS", 
                                        [ 
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_PRODUCTO_ALMACEN" => $id["ID"],
                                            "TIPO_MOVIMIENTO" => "ENTRADA",
                                            "EXISTENCIA_ANTERIOR" => $infoProducto["EXISTENCIAS"],
                                            "EXISTENCIA_NUEVA" => $nuevaExistencia,
                                            "CANTIDAD" => $det["CANTIDAD_ENVIADA"],
                                            "RESUMEN" => "Entrada (devolución) por rechazo de la orden de venta: ".$codigo_interno["CODIGO_INTERNO"],
                                            "COMENTARIOS" => $orden_salida["COMENTARIOS_RECHAZADA"],
                                            "HACIA" => $cuentas["ID_ALMACEN"],
                                            "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                            "USUARIO_MOVIMIENTO" => $USUARIO
                                        ]
                    );
                }
            }
        }  // Si el nuevo estado de la orden es RECHAZADA entonces el estado de la cuenta por cobrar para a CANCELADO
        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        //agregarmos los impuesto fiscales a las ordenes de 
        if($status["NOMBRE"] === "CONFIRMADA")
        {
            foreach($detalles as $detalle)
            {
                //Obtenemos los datos fiscales del producto
                $producto_fiscal = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                    [
                                                        "ID(ID_PRODUCTO)",
                                                        "ID_PRODUCTO_SERVICIO",
                                                        "ID_UNIDAD_MEDIDA",
                                                        "ID_OBJETO_IMPUESTO"
                                                    ],
                                                    [
                                                        "ID" => $detalle["ID_PRODUCTO"],
                                                        "ID_PRODUCTO_SERVICIO[!]" => null,
                                                        "ID_UNIDAD_MEDIDA[!]" => null,
                                                        "ID_OBJETO_IMPUESTO[!]" => null,
                                                        "ID_INSTANCIA" => $INSTANCIA,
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

                if($producto_fiscal)
                {
                    $database->update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                        [
                                            "ID_PRODUCTO_SERVICIO" => $producto_fiscal["ID_PRODUCTO_SERVICIO"],
                                            "ID_UNIDAD_MEDIDA" => $producto_fiscal["ID_UNIDAD_MEDIDA"],
                                            "ID_OBJETO_IMPUESTO" => $producto_fiscal["ID_OBJETO_IMPUESTO"]
                                        ],
                                        [
                                            "ID" => $detalle["ID"],
                                            "ID_INSTANCIA" => $INSTANCIA,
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
                }

                $producto_impuestos_almacen = $database->get("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                                [
                                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA" => ["CLAVE_TASA_O_CUOTA" => "CLAVE"],
                                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPO_FACTOR" => ["TIPO_FACTOR" => "CLAVE"]
                                                                    
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID(ID_FAC_IMP_ALMACEN)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA (ID_IMPUESTO)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_IMPUESTO",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.TRASLADO (TIPO_IMPUESTO)", //si es que si es traslado
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPO_FACTOR.CLAVE (FACTOR)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.VALOR_ASIGNADO_IMPUESTO (PORCENTAJE_IMPUESTO)"
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN" => $codigo_interno["ID_ALMACEN_SALIDA"],
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO" => $detalle["ID_PRODUCTO"],
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO" => 0
                                                                ]
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000006 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if($producto_impuestos_almacen)
                {
                    $database->insert("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ORDENES_DETALLE" => $detalle["ID"],
                                            "ID_PRODUCTO_IMPUESTO" => $producto_impuestos_almacen["ID_FAC_IMP_ALMACEN"],
                                            "ID_IMPUESTO" => $producto_impuestos_almacen["ID_IMPUESTO"],
                                            "CLAVE_IMPUESTO" => $producto_impuestos_almacen["CLAVE_IMPUESTO"],
                                            "IMPUESTO" => $producto_impuestos_almacen["IMPUESTO"],
                                            "TIPO_IMPUESTO" => $producto_impuestos_almacen["TIPO_IMPUESTO"] == "SI" ? "TRASLADADO" : "RETENIDO",
                                            "FACTOR" => $producto_impuestos_almacen["FACTOR"],
                                            "PORCENTAJE_IMPUESTO" => $producto_impuestos_almacen["PORCENTAJE_IMPUESTO"],
                                            "USUARIO_CREACION" => $USUARIO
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
                }
            }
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
            $codigo_error = "BD-000000008 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $envio_parcial_config = filter_var($envio_parcial_config["VALOR"], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        // Lógica para crar una cuenta por cobrar desde la confirmación de la orden
        // Utiliza el nombre del status nuevo para la orden, si es 'CONFIRMADA' y la varaible global es true: Crear la cuenta por cobrar y añade el movimiento a la bitácora.        
        if ($status["NOMBRE"] === "CONFIRMADA" && isset($envio_parcial_config) && $envio_parcial_config === true)
        {
            // Calcular el monto total
            $monto_total = 0;
            foreach ($detalles as $index => $producto)
            {                
                $monto_total += intval($producto["CANTIDAD_SOLICITADA"]) * floatval($producto["PRECIO_VENTA_PUBLICO"]);
            }
            
            if ($monto_total > 0)
            {
                //Inserción del borrador de la cuenta por cobrar
                $resultado = $database->insert( "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ORDEN_SALIDA" => $orden_salida["ID"],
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
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $id_cuenta_insertada = $database->id();

                //Inserción en bitácora de la creación de la cuenta
                $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_CUENTA_POR_COBRAR" =>  $id_cuenta_insertada,
                                                            "MONTO_PAGABLE_ANTERIOR" => "0",
                                                            "MONTO_PAGABLE_NUEVO" => $monto_total,
                                                            "SALDO_ANTERIOR" => "0",
                                                            "MONTO_MOVIMIENTO" =>  $monto_total,
                                                            "SALDO_NUEVO" => $monto_total,
                                                            "STATUS_NUEVO" => "BORRADOR",
                                                            "USUARIO_MOVIMIENTO" => $USUARIO,
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                                        ]
                );
                $id_bitacora_cuenta = $database->id();                

                $error_info = $database->error();
                if ($error_info[2]) //Catch de errores al ejecutar consulta
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            } 
        }  
        
        if($status["NOMBRE"] === "COMPLETADA")
        {
            // agregar la fecha de recepción de la orden de salida
            $database -> update( "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", ["FECHA_RECEPCION" => date('Y-m-d H:i:s')],["ID_INSTANCIA" => $INSTANCIA, "ID" => $orden_salida["ID"]]);
            
            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }

    return true;
    }, true, $orden_salida, $id_orden_insertada, $codigo_error, $mensaje_error, $INSTANCIA);
    

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response = ["response"=>"success", "title" => "¡Orden actualizada correctamente!", 
                    "message"=>"Tu orden fue actualizada con éxito."];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos actualizar la orden de salida!", 
                    "message"=>"Hubo un problema interno al intentar actualizar tu orden de salida.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_update_orden_salida");



// =============== ELIMINAR LÓGICAMENTE ORDEN DE SALIDA ==================
$router->map('DELETE', "$entidad/orden/salida/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        //Se borra cambiando el campo archivado a 1, no físicamente
        $resultado = $database -> update( "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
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
        $response = ["response"=>"success", "title" => "¡Orden eliminada correctamente!", 
                    "message"=>"Tu orden fue actualizada con éxito.", "OE" => $_REQUEST['ID']];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No logramos eliminar la orden de salida!", 
                    "message"=>"Hubo un problema interno al intentar eliminar tu oroden de salida.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
        print_r(json_encode($response));
    }

}, $entidad."_delete_orden_salida");



// =============== INSERT DETALLE DE ORDEN SALIDA (CARGA INICIAL) ==================
$router->map( 'POST', "$entidad/orden/salida/detalle/", function(){
    global $database, $INSTANCIA;

    $id_orden_salida = $_REQUEST["id_orden_salida"];
    $productos_orden_salida = file_get_contents('php://input');
    $productos_orden_salida = json_decode($productos_orden_salida, true);

    $codigo_error = "";
    $mensaje_error = "";

    $resultado = $database -> get( "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                        [
                                            "DETALLE_CARGADO"
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID" => $id_orden_salida
                                        ]
    );

    if ($resultado["DETALLE_CARGADO"] != 0) //Manejo en caso de querer cargar una segunda vez el detalle de la orden
    {
        $codigo_error = "INT_0001";
        $mensaje_error = "El acceso a esta página está prohibido, <strong style='font-size: 1.4em;'> ya se cargó el detalle antes </strong>. <br> Si se trata de un error contacte al administrador y comente su caso.";
    }
    elseif (!$id_orden_salida || $id_orden_salida=="") //Manejo en caso de que se vulnere la salida o se mande nada
    {
        $codigo_error = "INT_0002";
        $mensaje_error = "No se ha recibido una órden válida, se vulneró el sistema. <br> Salga de esta página e inténtelo de nuevo";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($id_orden_salida, $productos_orden_salida, &$codigo_error, &$mensaje_error, $INSTANCIA)
        {
            //Se guarda en BD que el detalle ya está cargado
            $resultado = $database -> update( "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                                    [
                                                        "DETALLE_CARGADO" => "1",
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID" => $id_orden_salida
                                                    ]
            );

            if ($database->error()[2]) //Manejo de error por ejecución en BD
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            foreach ($productos_orden_salida as $producto) 
            {
                if ($producto["CANTIDAD"]<=0) //Manejo de error en caso de mandar cantidades negativas (podría permitirse solo si se vulnera de alguna forma en capa de presentación)
                {
                    $codigo_error = "INT_0003";
                    $mensaje_error = "Se ha producido un error por vulneración al sistema o error en captura de datos(negativos), recarga la página y contacta a tu administrador";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_ORDEN_SALIDA" => $id_orden_salida,
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "CANTIDAD_SOLICITADA" => $producto["CANTIDAD"],
                                                            "COMENTARIOS" => $producto["COMENTARIOS"],
                                                            "OBSERVACION" => $producto["OBSERVACION"]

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
        }, true, $productos_orden_salida, $codigo_error, $mensaje_error, $INSTANCIA);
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

}, $entidad."_insert_detalle_orden_salida");



// =============== GET CATALOGO DE STATUS DE UNA ORDEN DE SALIDA  ==================
$router->map( 'GET', "$entidad/lista/status_ordenes/", function(){
    global $database, $INSTANCIA;


    $proveedores = $database->select(   "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "*",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0",
                                                "TIPO" => "SALIDA",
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
        $response["data"] = $proveedores;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_lista_status_ordenes_salida");



// ******************************************************************************************
// **************************** CLIENTES *****************************
// ******************************************************************************************

// =============== GET ALL CLIENTES ==================
$router->map( 'GET', "$entidad/all_clientes/", function(){
    global $database, $INSTANCIA;


    $proveedores = $database->select(   "TBL_KUBOTIX_COMERCIAL_CLIENTES", "*",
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

}, $entidad."_gell_all_clientes");


// =============== OBTENER PRODUCTOS PARA CARGAR DETALLE DE SALIDA (USO ESPECIFICO) ==============
$router->map('GET', "$entidad/productos/almacen/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_almacen = $_REQUEST["id_almacen"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$productos, $id_almacen)
    {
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
        if ($error_info[2])
        {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $having = "";
        $es_compuesto = "";
        if($data["VALOR"] == "true")
        {
            $having = "HAVING EXISTENCIAS >= 0";
            $es_compuesto = "AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ES_COMPUESTO = 0";
        }
        else
        {
            $having = "HAVING EXISTENCIAS > 0";
            $es_compuesto = "";
        }
        

        $productos = $database->query("    SELECT
                                            TABLA_PRODUCTOS_INVENTARIO_ALMACEN.ID,
                                            TABLA_PRODUCTOS_INVENTARIO_ALMACEN.SKU,
                                            TABLA_PRODUCTOS_INVENTARIO_ALMACEN.NOMBRE_PRODUCTO,
                                            TABLA_PRODUCTOS_INVENTARIO_ALMACEN.TIPO,
                                            TABLA_PRODUCTOS_INVENTARIO_ALMACEN.USO,
                                            TABLA_PRODUCTOS_INVENTARIO_ALMACEN.ES_COMPUESTO,
                                            TABLA_PRODUCTOS_INVENTARIO_ALMACEN.COSTO,
                                            TABLA_PRODUCTOS_INVENTARIO_ALMACEN.ID_ALMACEN,
                                            NULL AS CANTIDAD_A_SOLICITAR,
                                            NULL AS INSUMOS_FALTANTES,
                                            TABLA_PRODUCTOS_INVENTARIO_ALMACEN.EXISTENCIAS_REALES,
                                            COALESCE(TABLA_PRODUCTOS_PENDIENTES_ORDEN_VENTA.EXISTENCIAS_APARTADAS, 0) AS EXISTENCIAS_APARTADAS,
                                            (TABLA_PRODUCTOS_INVENTARIO_ALMACEN.EXISTENCIAS_REALES - COALESCE(TABLA_PRODUCTOS_PENDIENTES_ORDEN_VENTA.EXISTENCIAS_APARTADAS, 0)) AS EXISTENCIAS,
                                            0 CANTIDAD
                                        FROM
                                            (
                                                SELECT
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID ID,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO NOMBRE_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO TIPO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USO USO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ES_COMPUESTO ES_COMPUESTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA COSTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN ID_ALMACEN,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS EXISTENCIAS_REALES

                                                FROM TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN
                                                INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                    ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID

                                                WHERE
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = $INSTANCIA
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = $INSTANCIA
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS >= 0
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($id_almacen) . "
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USO = 'COMERCIAL'
                                            ) AS TABLA_PRODUCTOS_INVENTARIO_ALMACEN
                                        LEFT JOIN
                                            (
                                                SELECT
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID ID,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO NOMBRE_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO TIPO,
                                                    COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA), 0) EXISTENCIAS_APARTADAS

                                                FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE

                                                INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA
                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS
                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                    ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID

                                                WHERE TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('CREADA', 'CONFIRMADA')
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA =  $INSTANCIA
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA = " . $database->quote($id_almacen) . "
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USO = 'COMERCIAL'
                                                    " . $es_compuesto . "

                                                GROUP BY
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO
                                            ) AS TABLA_PRODUCTOS_PENDIENTES_ORDEN_VENTA
                                        ON TABLA_PRODUCTOS_INVENTARIO_ALMACEN.ID = TABLA_PRODUCTOS_PENDIENTES_ORDEN_VENTA.ID

                                        " . $having . "

                                        ORDER BY ID ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000001 | ".$error_info[1];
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
                        "data" => $productos,
                        "NUM_PRODUCTOS" => count($productos)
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
                                    "RUTA_SERVICIO" => "POST::/productos/almacen/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
}, $entidad."_get_all_productos_x_almacen");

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
                                        "VENTA_TOTAL" => Medoo\Medoo::raw("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA * TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA"),
                                        
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA(COSTO_INDIVIDUAL)",

                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INCIDENCIA",
                                        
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




// SERVICIO DE SALIDA DE MERCANCÍA

$router->map( 'POST', "$entidad/orden/salida/salida_inventario/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST["id_orden"];
    $productos_salida = file_get_contents('php://input');
    $productos_salida = json_decode($productos_salida, true);
    $productos_salida = $productos_salida["PRODUCTOS"];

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
            $mensaje_error = "La orden a la que se intenta dar salida no existe";
        }
        else
        {
            if($orden_salida ["ARCHIVADO"] != "0")
            {
                $codigo_error = "INT-002";
                $mensaje_error = "La orden a la que se intenta dar salida fue eliminada";
            }
            else
            {
                $respuesta = $database->action(function($database) use ($id_orden, &$productos_salida, &$codigo_error, &$mensaje_error, $INSTANCIA, $orden_salida, $USUARIO) 
                {

                    $status_obj = $database->get('TBL_KUBOTIX_ORDENES_CATALOGO_STATUS', "*",
                                                            [
                                                                'NOMBRE' => "CREADA",
                                                                'TIPO' => "SALIDA",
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
                        $codigo_error = "INT-003";
                        $mensaje_error ="No tienes un catálogo de status de ordenes cargado previamente, configura uno o contacta a soporte para que precarguen un catálogo de status para ordenes de entrada y/o salida";
                        return false;
                    }

                    $resultado = $database->update( 'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA',    
                                                        [
                                                            'STATUS' => $status_obj["ID"],
                                                            'USUARIO_ACTUALIZACION' => $USUARIO,
                                                            'PRECIOS_Y_UNIDADES'=> 1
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

                    $monto_total = 0;
                    foreach ($productos_salida as $producto)
                    {

                        if($producto["COSTO_INDIVIDUAL"] < 0)
                        {
                            $codigo_error = "INT-008";
                            $mensaje_error = "Costo inválido en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> (debe ser mayor o igual a 0)";
                            return false;
                        }

                        if($producto["DESCUENTO_EFECTIVO"] < 0)
                        {
                            $codigo_error = "INT-009";
                            $mensaje_error = "Descuento efectivo inválido en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> (debe ser mayor o igual a 0)";
                            return false;
                        }

                        if($producto["DESCUENTO_PORCENTUAL"] < 0)
                        {
                            $codigo_error = "INT-010";
                            $mensaje_error = "Descuento porcentual inválido en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> (debe ser mayor o igual a 0)";
                            return false;
                        }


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
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }
                        
                        if (!$producto_bd) //
                        {
                            $codigo_error = "INT-004";
                            $mensaje_error = "Este producto: ".$producto["NOMBRE_PRODUCTO"]." NO forma parte de esta orden de venta";
                            return false;
                        }
                        $usuario_bd = $database->get( 'TBL_SUPERADMIN_USUARIOS', "*",
                                                                    [
                                                                        "ID" => $USUARIO
                                                                    ]
                                );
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
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        if(!$producto_almacen)
                        {
                            $codigo_error = "INT-005";
                            $mensaje_error = "La relación a la que se intenta dar salida no pudo procesarse o no existe";
                            return false;
                        }

                        //Actualización de detalle (relacion orden_producto)
                        $resultado = $database->update('TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE',    
                                                            [
                                                                "CANTIDAD_SOLICITADA" => $producto['CANTIDAD_SOLICITADA'],
                                                                'PRECIO_VENTA_PUBLICO' => floatval($producto_almacen['PRECIO_VENTA']),
                                                                'DESCUENTO_PORCENTUAL' => floatval($producto['DESCUENTO_PORCENTUAL']),
                                                                'DESCUENTO_EFECTIVO' => floatval($producto['DESCUENTO_EFECTIVO']),
                                                                'COSTO_INDIVIDUAL' => floatval($producto['COSTO_INDIVIDUAL'])
                                                            ],
                                                            [
                                                                'ID' => $producto['ID'],
                                                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2]) //Obtención de errores por ejecución de consulta
                        {
                            $codigo_error = $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        // if(intval($producto['CANTIDAD_ENVIADA'] > 0))
                        // {
                        //     $monto_total += intval($producto['CANTIDAD_ENVIADA']) * floatval($producto['COSTO_INDIVIDUAL']);
                        //     if($producto_almacen["EXISTENCIAS"] < $producto['CANTIDAD_ENVIADA'])
                        //     {
                        //         $codigo_error = "INT-006";
                        //         $mensaje_error = "Las existencias para dar salida son insuficientes en el producto: ".$producto["NOMBRE_PRODUCTO"].", si físicamente tienes la existencia, verifica con tu jefe.";
                        //         return false;
                        //     }

                        //     //Inserción en bitácora
                        //     $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                        //                                     [
                        //                                         "ID_INSTANCIA" => $INSTANCIA,
                        //                                         "ID_PRODUCTO_ALMACEN" => $producto_almacen["ID"],
                        //                                         "TIPO_MOVIMIENTO" => "SALIDA",
                        //                                         "EXISTENCIA_ANTERIOR" => $producto_almacen['EXISTENCIAS'],
                        //                                         "EXISTENCIA_NUEVA"=> (intval($producto_almacen['EXISTENCIAS']) - intval($producto['CANTIDAD_ENVIADA'])),
                        //                                         "CANTIDAD" => intval($producto['CANTIDAD_ENVIADA']),
                        //                                         "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                        //                                         "USUARIO_MOVIMIENTO" => $USUARIO
                        //                                     ]
                        //     );

                        //     $error_info = $database->error();
                        //     if ($error_info[2]) 
                        //     {
                        //         $codigo_error = $error_info[1];
                        //         $mensaje_error = $error_info[2];
                        //         return false;
                        //     }

                        //     $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                        //                                         [
                        //                                             'EXISTENCIAS[-]' => intval($producto['CANTIDAD_ENVIADA'])
                        //                                         ],
                        //                                         [
                        //                                             'ID_INSTANCIA' => $INSTANCIA,
                        //                                             'ID' => $producto_almacen["ID"],
                        //                                             'ARCHIVADO' => "0"
                        //                                         ]
                        //     );

                        //     $error_info = $database->error();
                        //     if ($error_info[2]) 
                        //     {
                        //         $codigo_error = $error_info[1];
                        //         $mensaje_error = $error_info[2];
                        //         return false;
                        //     }
                        // }

                    }
                    
                    //Inserción del borrador de la cuenta por cobrar
                    // $resultado = $database -> insert( "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR",
                    //                                         [
                    //                                             "ID_INSTANCIA" => $INSTANCIA,
                    //                                             "ID_ORDEN_SALIDA" => $id_orden,
                    //                                             "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                    //                                             "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"],
                    //                                             "ID_TIPO" => $orden_salida["TIPO_INTENCION_PAGO"],
                    //                                             "MONTO_TOTAL" => $monto_total,
                    //                                             "MONTO_PAGABLE" => $monto_total,
                    //                                             "SALDO" => $monto_total,
                    //                                             "STATUS" => "BORRADOR"
                    //                                         ]
                    // );

                    // $error_info = $database->error();
                    // if ($error_info[2])
                    // {
                    //     $codigo_error = $error_info[1];
                    //     $mensaje_error = $error_info[2];
                    //     return false;
                    // }

                    // $id_cuenta_insertada = $database -> id();

                    //Inserción en bitácora de la creación de la cuenta
                    // $resultado = $database -> insert(   "TBL_KUBOTIX_CONTABILIDAD_BITACORA_MOVIMIENTOS_CUENTAS",
                    //                                         [
                    //                                             "ID_INSTANCIA" => $INSTANCIA,
                    //                                             "ID_CUENTA_POR_COBRAR" =>  $id_cuenta_insertada,
                    //                                             "MONTO_PAGABLE_ANTERIOR" => "0",
                    //                                             "MONTO_PAGABLE_NUEVO" => $monto_total,
                    //                                             "SALDO_ANTERIOR" => "0",
                    //                                             "MONTO_MOVIMIENTO" =>  $monto_total,
                    //                                             "SALDO_NUEVO" => $monto_total,
                    //                                             "STATUS_NUEVO" => "BORRADOR",
                    //                                             "USUARIO_MOVIMIENTO" => $USUARIO,
                    //                                             "USUARIO_CREACION" => $USUARIO,
                    //                                             "USUARIO_ACTUALIZACION" => $USUARIO
                    //                                         ]
                    // );

                    // $error_info = $database->error();
                    // if ($error_info[2]) //Catch de errores al ejecutar consulta
                    // {
                    //     $codigo_error = $error_info[1];
                    //     $mensaje_error = $error_info[2];
                    //     return false;
                    // }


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

}, $entidad."_dar_salida_inventario_orden_venta");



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
                                                        "TIPO" => "SALIDA",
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
// ************************** VISTA INDIVIDUAL ORDEN DE VENTA *******************************
// ******************************************************************************************

// ==================== GET ORDEN BY ID ===================== 
$router->map('GET', "$entidad/orden_by_id/", function () {
    global $database, $INSTANCIA;

    if (!($database->has("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", ["ID" => $_REQUEST["id"]]))) {
        $codigo_error = "INT-001";
        $mensaje_error = "No se ha podido encontrar el registro con ID: " . $_REQUEST["id"] . ".";
    } 
    else {
        $database->action(function ($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$data) {

            $data = $database->get('TBL_KUBOTIX_VENTAS_ORDEN_SALIDA',
                [
                    '[>]TBL_KUBOTIX_COMERCIAL_CLIENTES' => ['ID_CLIENTE' => 'ID'],
                    '[>]TBL_KUBOTIX_INVENTARIO_ALMACENES' => ['ID_ALMACEN_SALIDA' => 'ID'],
                    '[>]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS' => ['STATUS' => 'ID'],
                    '[>]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS' => ['TIPO_INTENCION_PAGO' => 'ID']
                ],
                [
                    'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID',
                    'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO',
                    'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION',
                    'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_PROGRAMADA_ENVIO',
                    'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA',
                    'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_RECEPCION',
                    'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ACTUALIZACION',
                    'TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(ESTADO)',
                    'TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(NOMBRE_CLIENTE)',
                    'TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN',
                    'TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO_PAGO)',
                    'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.COMENTARIOS',
                    'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.DETALLE_CARGADO'
                ], 
                [
                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $_REQUEST["id"],
                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => 0
                ]);

        }, true);
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else {
        $response = ["response" => "error", 
                    "title" => "¡No se encontró la orden!",
                    "message" => "Hubo un problema interno al intentar obtener los detalles de la orden.<br> <strong> Código de error: </strong>" .
                                $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error .
                                "<br> <strong>Contacte a su administrador y asegurese de haber seleccionado una orden con un ID válido.</strong>"
                    ];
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
    $id_orden = $_REQUEST['id'];

    $where = [
        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $id_orden,
        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0
    ];

    if ($pagina != null) {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    if ($filtro != null && $filtro == '1') { // Enviados
        $where["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA[>]"] = 0;
        $where["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA[!]"] = null;
    } 
    else if ($filtro != null && $filtro == '2') { // No enviados

        $where["OR"] = [
            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA[=]" => 0,
            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA[IS]" => null,
        ];

    } 
    else if ($filtro != null && $filtro == '3') { // Con incidencias
        $where["TBL_KUBOTIX_ORDENES_INCIDENCIAS.COMENTARIOS[!]"] = null;
    }

    $respuesta = $database->action(function($database) use (&$data, &$codigo_error, &$mensaje_error, $where, &$filtro, $INSTANCIA, $id_orden,&$folios_dev)
    {
        $data = $database->select(
            'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE',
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
                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.FACTURADO',
                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COMENTARIOS(COMENTARIOS_EXTRA)',
                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.OBSERVACION',
                'TBL_KUBOTIX_ORDENES_INCIDENCIAS.COMENTARIOS'
            ], $where);

        $error_info = $database->error();
        if ($error_info[2]) //Obtención de errores por ejecución de consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if ($filtro != null && $filtro == '4') { // Devueltos
            $data = $database->select("TBL_KUBOTIX_VENTAS_DEVOLUCIONES",
                                    [
                                        '[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS' => ['ID_PRODUCTO' => 'ID'],
                                        '[><]TBL_KUBOTIX_ORDENES_INCIDENCIAS' => ['MOTIVO' => 'ID'],
                                        '[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS(TBL_INCIDENCIAS_RETORNO)' => ['INCIDENCIA' => 'ID'],
                                        '[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS' => ['TBL_KUBOTIX_ORDENES_INCIDENCIAS.ID_INCIDENCIA_CATALOGO' => 'ID'],
                                        '[>]TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS(TBL_CATALOGO_RETORNO)' => ['TBL_INCIDENCIAS_RETORNO.ID_INCIDENCIA_CATALOGO' => 'ID'],
                                    ],
                                    [                                    
                                        'TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID',
                                        'TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FOLIO_DEVOLUCION',
                                        'TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS',
                                        'TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_ENTRADA',
                                        'TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_CREACION',
                                        'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)',
                                        'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO',
                                        'TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU',
                                        'TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_POR_DEVOLVER',
                                        'TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA',
                                        'TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.NOMBRE(MOTIVO)',                                    
                                        'TBL_CATALOGO_RETORNO.NOMBRE(COMENTARIOS)',
                                        'TBL_INCIDENCIAS_RETORNO.COMENTARIOS(COMENTARIOS_DEVOLUCION)'
                                    ],
                                    [
                                        'TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA' => $id_orden,
                                        'TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ARCHIVADO' => 0                                  
                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Obtención de errores por ejecución de consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $folios_dev = $database->get("TBL_KUBOTIX_VENTAS_DEVOLUCIONES", ["FOLIO_DEVOLUCION" => Medoo\Medoo::raw('COUNT(DISTINCT (TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FOLIO_DEVOLUCION))')], ["ARCHIVADO" => 0, "ID_ORDEN_SALIDA" => $id_orden]);
            
            $error_info = $database->error();
            if ($error_info[2]) //Obtención de errores por ejecución de consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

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

        return true;
    }, true);
    

    if($respuesta)
    {
        $response = ["response" => "success", "data" => $data, "total" => count($data), "folios" => $folios_dev];
    }
    else
    {
        $response = ["response" => "error",
                    "title" => "¡No se encontraron detalles!",
                    "message" => "Hubo un problema interno al intentar obtener los detalles de la orden.<br> <strong> Código de error: </strong>" .
                                $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error .
                                "<br> <strong>Contacte a su administrador o soporte y envíe una captura del error.</strong>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad . "get_detalles_by_id");

// ==================== GET DETALLES ORDEN VENTA BY ID =====================
$router->map('GET', "$entidad/detalle_orden_venta/", function () {
    global $database, $INSTANCIA;

    $id_orden = $_REQUEST["id"];

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error,&$orden, &$cliente, &$producto, $id_orden)
    {
        $orden = $database -> select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", 
                                    [
                                        "[>]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"],
                                        "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN_SALIDA" => "ID"],
                                        "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
                                        "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_PROGRAMADA_ENVIO",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_RECEPCION",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.COMENTARIOS",
                                        "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE (STATUS)",
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.DIRECCION_ALMACEN",
                                        "TBL_SUPERADMIN_USUARIOS.NOMBRE (AUTORIZO)",
                                        "TBL_SUPERADMIN_USUARIOS.EMAIL (EMAIL_AUTORIZO)",
                                        "TBL_SUPERADMIN_INSTANCIAS.TITULO(NEGOCIO)",
                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $id_orden,
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Manejo de error por ejecución en BD
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(count($orden) == 0)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se ha podido encontrar el registro.";
            return false;
        }

        $cliente = $database->select("TBL_KUBOTIX_COMERCIAL_CLIENTES", "*", ["ID" => $orden[0]["ID_CLIENTE"]]);

        $error_info = $database->error();
        if ($error_info[2]) //Manejo de error por ejecución en BD
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if(count($cliente) == 0)
        {
            $codigo_error = "INT-002";
            $mensaje_error = "No se ha podido encontrar el cliente.";
            return false;
        }

        $producto = $database -> select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                        [
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                            "[>]TBL_KUBOTIX_ORDENES_INCIDENCIAS" => ["ID_INCIDENCIA" => "ID"],
                                            "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_SOLICITADA",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                            "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                                            "TBL_KUBOTIX_ORDENES_INCIDENCIAS.COMENTARIOS"

                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $id_orden,
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0,
                                            "ORDER" => [
                                                "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE" => "ASC",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO" => "ASC",
                                            ]
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Manejo de error por ejecución en BD
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if(count($producto) == 0)
        {
            $codigo_error = "INT-003";
            $mensaje_error = "No se ha podido encontrar el producto.";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = ["response" => "success", "orden" => $orden, "cliente" => $cliente, "producto" => $producto];
    }
    else
    {
        $response = [  "response" => "error", 
                        "title" => "¡No se encontró la orden!",
                        "message" => "Hubo un problema interno al intentar obtener los detalles de la orden.<br> <strong> Código de error: </strong>" .
                                    $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error .
                                    "<br> <strong>Contacte a su administrador o soporte y envíe una captura del error.</strong>"
                    ];
    }

    print_r(json_encode($response));
}, $entidad . "get_detalle_orden_venta_by_id");

// ==================== GET - LISTAR ARCHIVOS DE ORDEN ======================//
$router->map('GET', "$entidad/ordenes_de_venta/archivos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    // Lectura de parámetros de límites de paginación
    $id_orden = $_REQUEST["id_orden"];
    $codigo_error = "";
    $mensaje_error = "";
    $lista_archivos = null;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
     
    $respuesta = $database->action(function($database) use (&$lista_archivos, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_orden, $pagina, $registros_pagina) 
    {
        $where = [
                    "TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES.ID_ORDEN_SALIDA" => $id_orden,
                    "TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES.ARCHIVADO" => 0
                ];
         
        if ($pagina != 'null' && $registros_pagina != 'null' ) {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }
         
        $lista_archivos = $database->select("TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES",
                                        [
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_CREACION)" => ["USUARIO_CREACION"=> "ID"],
                                            "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_ACTUALIZACION)" => ["USUARIO_ACTUALIZACION"=> "ID"],
                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES.ID",
                                            "TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES.IDENTIFICADOR",
                                            "TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES.NOMBRE_REPOSITORIO",
                                            "TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES.FECHA_CREACION",
                                            "TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES.FECHA_ACTUALIZACION",
                                            "USUARIO_CREACION" => Medoo\Medoo::raw("COALESCE(USUARIO_CREACION.NOMBRE, 'SISTEMA')"),
                                            "USUARIO_ACTUALIZACION" => Medoo\Medoo::raw("COALESCE(USUARIO_ACTUALIZACION.NOMBRE, 'SISTEMA')")
                                        ],
                                        $where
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
        $response = [
                        "response"=>"success", 
                        "data" => $lista_archivos
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡Acceso denegado!",
                        "message"=>"No se pudo obtener la lista de archivos de la orden de venta.<br> Código de error: <strong>".
                        $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                        " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>"
                    ];
    }
     
    print_r(json_encode($response));
 
}, $entidad."_listar_archivos_ordenes_venta");

//UPLOAD ARCHIVOS AL REPOSITORIO DE APP VENTAS KUBOTIX
$router->map( 'POST', "$entidad/upload_archivos/", function(){
    global $global_repopath;
    $carpeta = ""; //Variable que contendrá la carpeta que deberá estar dentro de repo->kubotix-> ...

    //En base a un parámetro folder de la url de llamada al servicio, se define que carpeta se tomará para almacenar el archivo [NO DEBEN DUPLICARSE].
    switch($_REQUEST["folder"])
    {
        case 'v':
            $carpeta = "ventas-generales";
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
}, $entidad."_upload_archivos_ventas");


$router->map('POST', "$entidad/archivos_orden/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $id_orden_salida = $data['ID_ORDEN_SALIDA'] ?? null;
    $archivos = $data['ARCHIVOS'] ?? [];

    $codigo_error = "";
    $mensaje_error = "";

    if (!$id_orden_salida || !is_array($archivos) || count($archivos) === 0) {
        $codigo_error = "ARCH-001";
        $mensaje_error = "No se recibieron los datos necesarios para guardar los archivos.";
    } else {
        $respuesta = $database->action(function($database) use ($id_orden_salida, $archivos, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) {
            foreach ($archivos as $archivo) {
                $nombre = trim($archivo['NOMBRE_REPOSITORIO'] ?? '');
                $identificador = trim($archivo['IDENTIFICADOR'] ?? '');

                if ($nombre === '' || $identificador === '') {
                    $codigo_error = "ARCH-002";
                    $mensaje_error = "Faltan datos del archivo (identificador o nombre en repositorio).";
                    return false;
                }

                // Verifica existencia
                $existe = $database->has("TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES", [
                    "ID_ORDEN_SALIDA" => $id_orden_salida,
                    "IDENTIFICADOR" => $identificador,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]);

                if ($existe) {
                    $database->update("TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES", [
                        "NOMBRE_REPOSITORIO" => $nombre,
                        "USUARIO_ACTUALIZACION" => $USUARIO,
                        "FECHA_ACTUALIZACION" => Medoo\Medoo::raw('NOW()')
                    ], [
                        "ID_ORDEN_SALIDA" => $id_orden_salida,
                        "IDENTIFICADOR" => $identificador,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]);
                } else {
                    $database->insert("TBL_KUBOTIX_VENTAS_ARCHIVOS_ORDENES", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_ORDEN_SALIDA" => $id_orden_salida,
                        "IDENTIFICADOR" => $identificador,
                        "NOMBRE_REPOSITORIO" => $nombre,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => Medoo\Medoo::raw('NOW()'),
                        "ARCHIVADO" => 0
                    ]);
                }

                // Validación de error por operación SQL
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "ARCH-003";
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            return true;
        }, true);

        if (!$respuesta && !$mensaje_error) {
            $codigo_error = "ARCH-004";
            $mensaje_error = "No se pudieron guardar los archivos.";
        }
    }

    // Generar respuesta final
    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Archivos guardados correctamente!",
            "message" => "Los archivos han sido registrados correctamente en la orden."
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al guardar archivos",
            "message" => "No se pudieron guardar los archivos.<br>Código: <b>$codigo_error</b><br>Mensaje: $mensaje_error<br><strong>Contacte a su administrador.</strong>"
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}, $entidad . "_guardar_archivos_orden");


// **************************************************************************************************
// ******************************* DEVOLUCIONES *****************************************************
// **************************************************************************************************

// =============== GET SINGLE ORDEN SALIDA (USO ESPECIFICO AL CARGAR VISTA DE DEVOLUCIONES)==================
$router->map( 'GET', "$entidad/orden/salida/devolucion/", function(){
    global $database, $INSTANCIA;

    $orden = $database->get(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", 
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
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_PROGRAMADA_ENVIO(SOLICITADO)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA(PROGRAMADO_RECIBIDO)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ESTIMADA_LLEGADA(RECIBIDO)",
                                        "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID(ID_STATUS)",
                                        "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE(STATUS)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.COMENTARIOS"

                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $_REQUEST["id_orden"],
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => "0"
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
    elseif($orden["STATUS"] != "ENVIADA" && $orden["STATUS"] != "COMPLETADA") //Manejo de restricciones según los estados que presenta una orden
    {                
        $codigo_error = "INT_004";
        $mensaje_error ="¡No se pueden realizar devoluciones en ordenes de venta con status distinto a ENVIADA o COMPLETADA!";        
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

}, $entidad."_get_single_orden_salida_devolucion");

// =============== OBTENER PRODUCTOS PARA CARGAR DETALLE DE SALIDA (USO ESPECIFICO DE DEVOLUCIÓN) ==================
$router->map( 'GET', "$entidad/productos/almacen/devolucion/", function(){
    global $database, $INSTANCIA;
    $id_orden = $_REQUEST["id_orden"];
    $productos_orden_salida = $database-> query("SELECT 
                                                    ID,
                                                    SKU,
                                                    NOMBRE_PRODUCTO,
                                                    TIPO,
                                                    MAX(ID_DETALLE) AS ID_DETALLE,
                                                    SUM(CANTIDAD_ENVIADA) AS CANTIDAD_ENVIADA,
                                                    SUM(EXISTENCIAS) AS EXISTENCIAS,
                                                    SUM(COSTO) AS COSTO,
                                                    SUM(CANTIDAD_DEVUELTA) AS DEVOLUCIONES,
                                                    SUM(CANTIDAD_COBRADA) AS CANTIDAD_COBRADA,
                                                    COALESCE(SUM(CANTIDAD_ENVIADA) - SUM(CANTIDAD_DEVUELTA) - SUM(CANTIDAD_COBRADA), 0) AS POR_DEVOLVER,
                                                    0 AS CANTIDAD
                                                FROM (
                                                    -- Primera consulta
                                                    SELECT 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID AS ID,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU AS SKU,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS NOMBRE_PRODUCTO,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO AS TIPO,
                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID AS ID_DETALLE,
                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA AS CANTIDAD_ENVIADA,
                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA AS EXISTENCIAS,
                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL AS COSTO,
                                                        0 AS CANTIDAD_DEVUELTA,
                                                        0 AS CANTIDAD_COBRADA
                                                    FROM 
                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                                    INNER JOIN 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                    WHERE 
                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA =  " . $database->quote($id_orden) . "
                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = " . $INSTANCIA . "

                                                    UNION ALL

                                                    -- Segunda consulta
                                                    SELECT
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID AS ID,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU AS SKU,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS NOMBRE_PRODUCTO,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO AS TIPO,
                                                        NULL AS ID_DETALLE,
                                                        0 AS CANTIDAD_ENVIADA,
                                                        0 AS EXISTENCIAS,
                                                        0 AS COSTO,
                                                        COALESCE(SUM(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA), 0) AS CANTIDAD_DEVUELTA,
                                                        0 AS CANTIDAD_COBRADA
                                                    FROM
                                                        TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                    INNER JOIN 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO
                                                    WHERE
                                                        TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS != 'CANCELADA'
                                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS != 'CREADA'
                                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ARCHIVADO = 0
                                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA =  " . $database->quote($id_orden) . "
                                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_INSTANCIA = " . $INSTANCIA . "
                                                    GROUP BY
                                                        TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO,
                                                        TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO

                                                    UNION ALL

                                                    -- Tercera consulta
                                                    SELECT 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID AS ID,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU AS SKU,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS NOMBRE_PRODUCTO,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO AS TIPO,
                                                        NULL AS ID_DETALLE,
                                                        0 AS CANTIDAD_ENVIADA,
                                                        0 AS EXISTENCIAS,
                                                        0 AS COSTO,
                                                        0 AS CANTIDAD_DEVUELTA,
                                                        COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS), 0) AS CANTIDAD_COBRADA
                                                    FROM
                                                        TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE
                                                    INNER JOIN 
                                                        TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                                    INNER JOIN  
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                    WHERE
                                                        TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_ORDEN_SALIDA = " . $database->quote($id_orden) . "
                                                        AND TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_INSTANCIA = " . $INSTANCIA . "
                                                    GROUP BY
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.TIPO
                                                ) AS TABLAS
                                                GROUP BY 
                                                    ID,
                                                    SKU,
                                                    NOMBRE_PRODUCTO,
                                                    TIPO
                                                HAVING
                                                    POR_DEVOLVER > 0;
    ")->fetchAll( PDO::FETCH_ASSOC );

    if ($database->error()[2])
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $productos_orden_salida;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad."_get_all_productos_x_almacen_devolucion");

// =============== OBTENER INCIDENCIAS DE TIPO DEVOLUCION CLIENTE ASOCIADAS A LA INSTANCIA ==================
$router->map( 'GET', "$entidad/incidencias/devolucion/", function(){
    global $database, $INSTANCIA;

    $incidencias = $database->select(     "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS",
                                        "*",
                                        [
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.ID_INSTANCIA" => $INSTANCIA,                                            
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_INCIDENCIAS.TIPO" => "MOTIVO_DEVOLUCION_CLIENTE",
                                            "ARCHIVADO" => 0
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
        $response["data"] = $incidencias;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    

    print_r(json_encode($response));

}, $entidad."_get_all_incidencias_devolucion");

// =============== INSERT DETALLE DE DEVOLUCION ==================
$router->map( 'POST', "$entidad/orden/salida/detalle_devolucion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden_salida = $_REQUEST["id_orden_salida"];
    $productos_orden_devolucion = file_get_contents('php://input');
    $productos_orden_devolucion = json_decode($productos_orden_devolucion, true);

    $codigo_error = "";
    $mensaje_error = "";
    
    $usuario_bd = $database->get( 'TBL_SUPERADMIN_USUARIOS', "*",
                                        [
                                            "ID" => $USUARIO
                                        ]
    );

    $existe_folio = $database->get("TBL_KUBOTIX_VENTAS_DEVOLUCIONES_FOLIOS", "CONSECUTIVO",         
    [ // WHERE
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_ORDEN_VENTA" => $id_orden_salida
    ]);
    //Verificar si existe la combinación ID_CLIENTE - ID_ALMACEN - ID_INSTANCIA en la tabla TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS
    if (!$existe_folio) {
        //Si no existe: insertar un nuevo registro con CONSECUTIVO = 1
        $database->insert("TBL_KUBOTIX_VENTAS_DEVOLUCIONES_FOLIOS", 
            [ // INSERT
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $id_orden_salida
            ]);
    }
    // Obtener el CONSECUTIVO
    $folio = $database->get("TBL_KUBOTIX_VENTAS_DEVOLUCIONES_FOLIOS", "CONSECUTIVO",         
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ORDEN_VENTA" => $id_orden_salida
            ]);

    $codigo_orden = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA", "CODIGO_INTERNO",
            [
                "ID" => $id_orden_salida,
                "ID_INSTANCIA" => $INSTANCIA
            ]);
    
    $folio = str_pad($folio, 3, "0", STR_PAD_LEFT);

    $codigo_autogenerado = "DEV-$codigo_orden-$folio";


        $respuesta = $database->action(function($database) use ($id_orden_salida, $codigo_autogenerado, $usuario_bd, $productos_orden_devolucion, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
        {


            foreach ($productos_orden_devolucion as $producto) 
            {
                $producto_bd = $database -> query("     SELECT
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
                                                            GROUP BY ID_PRODUCTO, ID_ORDEN_SALIDA
                                                        ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES 
                                                            ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO 
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA
                                                            
                                                        WHERE
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = '" . $INSTANCIA . "'
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = '0'
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = " . $database->quote($producto["ID_DETALLE"]) . "
                ")->fetchAll(PDO::FETCH_ASSOC);
                $producto_bd = $producto_bd[0];

                $error_info = $database->error();
                if ($error_info[2]) //Manejo de error por ejecución en BD
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if (!$producto_bd)
                {
                    $codigo_error = "INT-010";
                    $mensaje_error = "Detalle de producto no encontrado";
                    return false;
                }

                if( ( intval($producto_bd["CANTIDAD_ENVIADA"]) - intval($producto_bd["CANTIDAD_COBRADA"]) - intval($producto_bd["CANTIDAD_DEVUELTA"]) ) < $producto["CANTIDAD"] ) //Manejo de error en caso de mandar cantidades mayores a las permitidas
                {
                    $codigo_error = "INT-009";
                    $mensaje_error = "Se están intentando cobrar más unidades de las permitidas (se permiten la cantidad enviada menos las devoluciones 
                                        y restando las piezas ya cobradas del producto con id: <b>" . $producto_bd["ID_PRODUCTO"] ."</b>).";
                    return false;
                }
                
                if ($producto["CANTIDAD"]<=0) //Manejo de error en caso de mandar cantidades negativas (podría permitirse solo si se vulnera de alguna forma en capa de presentación)
                {
                    $codigo_error = "INT_0003";
                    $mensaje_error = "Se ha producido un error por vulneración al sistema o error en captura de datos(negativos), recarga la página y contacta a tu administrador";
                    return false;
                }
                $incidencia = $database -> insert(   "TBL_KUBOTIX_ORDENES_INCIDENCIAS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_INCIDENCIA_CATALOGO" => $producto["ID_INCIDENCIA"],
                                    "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],
                                    "ID_USUARIO_RESPONSABLE" => $USUARIO,
                                    "TIPO" => "DEVOLUCION"
                                ]
                );

                $id_incidencia = $database->id();

                $producto_orden_bd = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE", "*",         
                                                        [
                                                            "ID_ORDEN_SALIDA" => $id_orden_salida,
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

                $total_devoluciones_previas = $database->get("TBL_KUBOTIX_VENTAS_DEVOLUCIONES", 
                                                                [
                                                                    "CANTIDAD_TOTAL" => Medoo\Medoo::raw("SUM(
                                                                                                                CASE
                                                                                                                    WHEN CANTIDAD_DEVUELTA IS NULL THEN CANTIDAD_POR_DEVOLVER
                                                                                                                    ELSE COALESCE(CANTIDAD_DEVUELTA, 0)
                                                                                                                END
                                                                                                                )
                                                                                                        ")
                                                                ],
                                                                [ // WHERE
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "STATUS[!]" => "CANCELADA",
                                                                    "ID_ORDEN_SALIDA" => $id_orden_salida,
                                                                    "ID_PRODUCTO" => $producto["ID"]
                                                                ]
                )["CANTIDAD_TOTAL"];
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if ($producto["CANTIDAD"] > ($producto_orden_bd["CANTIDAD_ENVIADA"] - $total_devoluciones_previas) )
                {
                    $codigo_error = "INT-004";
                    $mensaje_error = "La cantidad que intentas devolver del producto <b> " . $producto['NOMBRE_PRODUCTO'] . " (" . $producto['SKU'] . ") </b> ha excedido el total de devoluciones disponibles, si aun tienes devoluciones pendientes de esta órden, debes cancelarlas o completarlas.";
                    return false;
                }

                $resultado = $database -> insert(   "TBL_KUBOTIX_VENTAS_DEVOLUCIONES",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_ORDEN_SALIDA" => $id_orden_salida,
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "FOLIO_DEVOLUCION" => $codigo_autogenerado,
                                                            "CANTIDAD_POR_DEVOLVER" => $producto["CANTIDAD"],
                                                            "COSTO_UNIDAD" => $producto["COSTO"],
                                                            "STATUS" => "CREADA",                                                            
                                                            "USUARIO_CREACION" => $USUARIO,
                                                            "MOTIVO" => $id_incidencia,
                                                            "COMENTARIOS" => $producto["COMENTARIOS"]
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
        }, true, $productos_orden_devolucion, $codigo_error, $usuario_bd, $mensaje_error,$devoluciones,$solicitados, $INSTANCIA, $USUARIO);       
        
    $database->update("TBL_KUBOTIX_VENTAS_DEVOLUCIONES_FOLIOS", 
        [
            "CONSECUTIVO[+]" => 1
        ],
        [ // WHERE
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_ORDEN_VENTA" => $id_orden_salida
        ]);

    if ($database->error()[2]) //Manejo de error en alguna inserción de la carga
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
        return false;
    }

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


// **************************************************************************************************
// ******************************* COTIZACIONES *****************************************************
// **************************************************************************************************

// ================================== GET ALMACENES POR INSTANCIA ====================================
$router->map( 'GET', "$entidad/cotizacion/obtener_almacenes/", function(){

    global $INSTANCIA, $USUARIO, $database;

    $almacenes = $database->select("TBL_KUBOTIX_INVENTARIO_ALMACENES",
                                  [
                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID",
                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.DIRECCION_ALMACEN",
                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.TIPO_ALMACEN"
                                  ],
                                  [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                  ]
                                  );

    if ($database->error()[2]) //Manejo de error en alguna inserción de la carga
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
        return false;
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $almacenes;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));

}, $entidad."_cotizacion_obtener_almacen");


// =============================== GET PRODUCTOS PARA COTIZACIÓN =====================================
$router->map( 'GET', "$entidad/productos/cotizacion/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $categoria = $_REQUEST['c'];
    $almacen = $_REQUEST['a'];
    $busqueda = $_REQUEST["busqueda"];
    $sku = 0;

    $pagina_solicitada = intval($_REQUEST['p']);
    if($pagina_solicitada == 0){
        $pagina_solicitada = 1;
    }
    $registros_por_pagina = 50;

    $limit = [((($pagina_solicitada-1)*$registros_por_pagina)), ($registros_por_pagina)];

    $select = [            
            "EXISTENCIAS" => Medoo\Medoo::raw('COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS, 0)'),
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN", 
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA", 
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID (ID_PRODUCTO)",
            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID (ID_ALMACEN)",
            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
            "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_INTERNA_CATEGORIA"
        ];

    $from = "TBL_KUBOTIX_INVENTARIO_PRODUCTOS";
    
    $join = ["[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => 
                ["ID" => "ID_PRODUCTO"],
            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => 
                ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
            "[>]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => 
                ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"]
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

    if ($busqueda != null && $busqueda != '') {
        $where["OR"] = [
            "NOMBRE_PRODUCTO[~]" => $busqueda,
            "SKU[~]" => $busqueda,
        ];
    }

    $results = $database->select($from, $join, $select, $where);       
    unset($where["LIMIT"]); //quitamos el LIMIT para poder contar todos los resultados
    $total = $database->count($from, $join, "*" ,$where);

    $response["response"] = "ok";

    if ($busqueda) {
        $where["SKU"] = $busqueda;

        $sku = $database->count($from, $join, "*" ,$where);
    }

    $response["sku"] = $sku;
    $response["data"] = $results;
    $response["total"] = $total;                


    print_r(json_encode($response));

}, $entidad."get_productos_all");

// =============================== AGREGAR PRODUCTO A COTIZACION =====================================
$router->map( 'GET', "$entidad/agregar_a_cotizacion/", function(){
    global $database, $INSTANCIA;
    $response = array();
    $id_producto = $_REQUEST['id_producto'];
    $id_almacen = $_REQUEST['id_almacen'];
    $cantidad = $_REQUEST['cantidad'];
    $select = [
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN", 
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA", 
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID (ID_PRODUCTO)",
            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID (ID_ALMACEN)",
            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
            "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_INTERNA_CATEGORIA"
        ];
    $from = "TBL_KUBOTIX_INVENTARIO_PRODUCTOS";
    
    $join = ["[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => 
                ["ID" => "ID_PRODUCTO"],
            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => 
                ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
            "[>]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => 
                ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"]
            ];
    $where = [
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $id_producto, 
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $id_almacen, 
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, 
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0, 
            ];
    $results = $database->get($from, $join, $select, $where);
    
    $response["response"] = "success";            
    $response["message"] = "Se puede agregar al carrito la cantidad solicitada";
    $response["data"] = $results;
    print_r(json_encode($response));
    
    // $response["error"] = $database->error();
}, $entidad."get_existencias");


// ============================== GET CLIENTES COTIZACION ===========================================
$router->map( 'GET', "$entidad/cotizacion/clientes/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $clientes = $database->select("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                    [
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.DIRECCION",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_1",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL"
                                    ],
                                    [
                                       "ID_INSTANCIA" => $INSTANCIA,
                                       "ARCHIVADO" => 0 
                                    ]);

    if ($database->error()[2]) //Manejo de error en alguna inserción de la carga
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
        return false;
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $clientes;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }

    print_r(json_encode($response));
}, $entidad."get_clientes_cotizacion");

// =============================== INSERT DE USUARIOS =================================================        
$router->map('POST', "$entidad/registrar/usuario/", function(){
    global $INSTANCIA, $database;
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    $id_cliente=0;
    $codigo_error = "";
    $mensaje_error = "";
    //Buscar si ya existe el cliente
    $existencia_cliente = $database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", [
        "OR" => [
            "NOMBRE[~]" => $data["nombre"],
            "TELEFONO_1[~]" => $data["telefono1"],
            "EMAIL[~]" => $data["email"]
        ],
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0
    ]);
    if($existencia_cliente){
        $response = ["response"=>"error", "title" => "¡No se pudo registrar el cliente!", 
                    "message"=>"Código de error: <strong>INT-001</strong> <br>Mensaje: Cliente ya existe"];
        print_r(json_encode($response));
        return;
    }else{
    $respuesta = $database->action(function($database) use ($data, &$id_cliente, &$codigo_error, &$mensaje_error, $INSTANCIA) {
       $resultado = $database->insert('TBL_KUBOTIX_COMERCIAL_CLIENTES', [
            "ID_INSTANCIA" => $INSTANCIA,
            "NOMBRE" => $data["nombre"],
            "TELEFONO_1" => $data["telefono1"],
            "EMAIL" => $data["email"],
        ]);
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $id_cliente = $database->id();
        return true;
    }, true);

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Cliente registrado correctamente!", 
                    "message"=>"El cliente fue registrado correctamente.",
                    "data"=>
                        [
                            "ID" => $id_cliente,
                            "NOMBRE" => $data["nombre"],
                            "TELEFONO_1" => $data["telefono1"],
                            "EMAIL" => $data["email"]
                        ]
                    ];
        print_r(json_encode($response));
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No se pudo registrar el cliente!", 
                    "message"=>"Hubo un problema interno al intentar registrar el cliente.\n Código de error: ".
                        $codigo_error." \nMensaje: ".$mensaje_error.
                        " \nContacte a su administrador y pruebe recargar la página para intentar el registro nuevamente."];
        print_r(json_encode($response));
    }
 }
                            
}, $entidad . "_registrar_usuario");

// =============================== GENERACIÓN DE COTIZACIÓN =============================================
$router->map('POST', "$entidad/cotizacion/nueva_cotizacion/", function(){
    global $database, $USUARIO, $INSTANCIA;

    $productos = file_get_contents('php://input');
    $productos = json_decode($productos, true);

    $id_almacen = $_REQUEST["id_almacen"];
    $id_cliente = $_REQUEST["id_cliente"];
    $subtotal = $_REQUEST["subtotal"];
    $comentarios = $_REQUEST["comentarios"];
    $codigo_error = "";
    $mensaje_error = ""; 
    $codigo_autogenerado = "";
    $folio = "";  
    $id_cotizacion = "";

    // ===================================== Inserción de cotización y sus detalles ========================

        $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $productos, &$id_cotizacion, $comentarios, $subtotal, $folio, $id_almacen, $id_cliente, $codigo_autogenerado, $INSTANCIA, $USUARIO) 
        {
        // ================================ Generación de folio de cotización ==================================
            $existe_folio = $database->get("TBL_KUBOTIX_VENTAS_COTIZACIONES_FOLIOS", "CONSECUTIVO",         
                [
                    "ID_INSTANCIA" => $INSTANCIA,            
                    "ID_ALMACEN" => $id_almacen
                ]);

            if (!$existe_folio) {        
                $database->insert("TBL_KUBOTIX_VENTAS_COTIZACIONES_FOLIOS", 
                    [
                        "ID_INSTANCIA" => $INSTANCIA,                
                        "ID_ALMACEN" => $id_almacen
                    ]);
            }

            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $folio = $database->get("TBL_KUBOTIX_VENTAS_COTIZACIONES_FOLIOS", "CONSECUTIVO",         
                [
                    "ID_INSTANCIA" => $INSTANCIA,            
                    "ID_ALMACEN" => $id_almacen
                ]);    

            $clave_almacen = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACENES", "CLAVE",         
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID" => $id_almacen
                ]);
            
            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $folio = str_pad($folio, 6, "0", STR_PAD_LEFT);

            $codigo_autogenerado = "COTI-$clave_almacen-$folio";
        // =====================================================================================================
        
        // ============================ Inserción de los datos generales de la cotización ======================
            if ($id_cliente === "null"){
                $cotizacion = $database->insert("TBL_KUBOTIX_VENTAS_COTIZACIONES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,                                                    
                                                    "ID_ALMACEN" => $id_almacen,
                                                    "FOLIO_COTIZACION" => $codigo_autogenerado,
                                                    "SUBTOTAL" => $subtotal,
                                                    "STATUS" => "CREADA",
                                                    "COMENTARIOS" => $comentarios,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "FECHA_CREACION" => Medoo\Medoo::raw('NOW()')
                                                ]
                                                );
            }
            else{
                $cotizacion = $database->insert("TBL_KUBOTIX_VENTAS_COTIZACIONES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CLIENTE" => $id_cliente,
                                                    "ID_ALMACEN" => $id_almacen,
                                                    "FOLIO_COTIZACION" => $codigo_autogenerado,
                                                    "SUBTOTAL" => $subtotal,
                                                    "STATUS" => "CREADA",
                                                    "COMENTARIOS" => $comentarios,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "FECHA_CREACION" => Medoo\Medoo::raw('NOW()')
                                                ]
                                                );
            }            
            
            if ($database->error()[2]) //Manejo de error en alguna inserción de la carga
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_cotizacion = $database->id();
        // =====================================================================================================

        // ============================ Inserción de los detalles de la cotización =============================
            foreach($productos as $key => $producto){
                // ======================= Comprobación de información cargada de los productos ========================
                    $producto_bd = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", 
                                                    "*",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                        "ID_ALMACEN" => $id_almacen,
                                                        "ARCHIVADO" => 0
                                                    ]
                    );

                    $producto_bd_inventario = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                            "*",
                                                            [
                                                                "ID" => $producto["ID_PRODUCTO"],
                                                                "ID_INSTANCIA" => $INSTANCIA
                                                            ]
                    );

                    if ($database->error()[2]) //Manejo de error en alguna inserción de la carga
                    {
                        $error_info = $database->error();
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                    if (intval($producto["PRECIO_VENTA"]) > 0){
                        if (intval($producto["PRECIO_VENTA"]) != intval($producto_bd["PRECIO_VENTA"])){
                            $codigo_error = "INT_0003";
                            $mensaje_error = "Se ha producido un error por vulneración al sistema o error en captura de precios de los productos, recarga la página y contacta a tu administrador";
                            return false;
                        }
                        $precio_producto = $producto_bd["PRECIO_VENTA"];
                    }                             
                    else{
                        if (intval($producto["PRECIO_REFERENCIA"]) != intval($producto_bd_inventario["PRECIO_REFERENCIA"])){
                            $codigo_error = "INT_0003";
                            $mensaje_error = "Se ha producido un error por vulneración al sistema o error en captura de precios de los productos, recarga la página y contacta a tu administrador";
                            return false;
                        }
                        $precio_producto = $producto_bd_inventario["PRECIO_REFERENCIA"];
                    }
                // =====================================================================================================   

                // ===================== Inserción de cada producto como detalle de la cotización ======================   
                
                    $detalle = $database->insert("TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_COTIZACION" => $id_cotizacion,
                                                        "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                        "CANTIDAD" => $producto["CANTIDAD"],
                                                        "COSTO_INDIVIDUAL" => $precio_producto
                                                    ]
                    );

                    if ($database->error()[2]) //Manejo de error en alguna inserción de la carga
                    {
                        $error_info = $database->error();
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }

                // =====================================================================================================   
            }
        // =====================================================================================================

        // ================================== Actualización del consecutivo en tabla de folios =================

            $database->update("TBL_KUBOTIX_VENTAS_COTIZACIONES_FOLIOS", 
            [
                "CONSECUTIVO[+]" => 1
            ],
            [ // WHERE
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_ALMACEN" => $id_almacen
            ]);
    
            if ($database->error()[2]) //Catch de errores al ejecutar consulta
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
    
        // =====================================================================================================

            return true;
        }, true, $codigo_error, $mensaje_error, $productos, $subtotal, $folio, $id_almacen, $id_cliente, $id_cotizacion, $codigo_autogenerado, $productos, $INSTANCIA, $USUARIO);

    // =====================================================================================================

    // ====================== Response dependiendo del resultado de la transacción =========================

        if($respuesta) 
        {
            $response = ["response"=>"success", "title" => "¡Cotización creada correctamente!", 
                        "message"=>"Tu cotización fue creada con exito.", "id_cotizacion" => $id_cotizacion];
            print_r(json_encode($response));
        }
        else
        {
            $response = ["response"=>"error", "title" => "¡No logramos crear la cotización deseada!", 
                        "message"=>"Hubo un problema interno al intentar crear tu cotización.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
            print_r(json_encode($response));
        }

    // =====================================================================================================

}, $entidad . "_agregar_nueva_cotizacion");

// =============================== GET STATUS DE COTIZACION =============================================
$router->map( 'GET', "$entidad/status_cotizaciones/", function(){
    global $database, $INSTANCIA;
    $lista_status = ['CREADA', 'CONFIRMADA', 'RECHAZADA'];
    $response["response"] = "success";
    $response["data"] = $lista_status;
    print_r(json_encode($response));
}, $entidad."_get_status_cotizaciones");

// =============== GET ALL COTIZACIONES ==================
$router->map( 'GET', "$entidad/cotizaciones/", function(){
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $status = $_REQUEST["status"];
    $busqueda = $_REQUEST["busqueda"];
    
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_VENTAS_COTIZACIONES.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_VENTAS_COTIZACIONES.ARCHIVADO" => "0",
        "ORDER" => Medoo\Medoo::raw("FIELD(TBL_KUBOTIX_VENTAS_COTIZACIONES.STATUS, 'CREADA', 'CONFIRMADA', 'RECHAZADA'), TBL_KUBOTIX_VENTAS_COTIZACIONES.FECHA_CREACION DESC"),        
    ];

    if ($busqueda != 'null' && $busqueda != "") {
        $where["TBL_KUBOTIX_VENTAS_COTIZACIONES.FOLIO_COTIZACION[~]"] = $busqueda;
    }
    if ($status != 'null' && $status != ""){
        $where["TBL_KUBOTIX_VENTAS_COTIZACIONES.STATUS"] = $status;
    }
    if ($cliente != 'null' && $cliente != "") {
        $where["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"] = $cliente;
    }
    if ($almacen != 'null' && $almacen != '') {
        $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $almacen;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_VENTAS_COTIZACIONES.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_VENTAS_COTIZACIONES.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }
    
    $cotizaciones = $database->select(   "TBL_KUBOTIX_VENTAS_COTIZACIONES", 
                                                [
                                                    "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_VENTAS_COTIZACIONES.ID(ID)",
                                                    "TBL_KUBOTIX_VENTAS_COTIZACIONES.FOLIO_COTIZACION",
                                                    "TBL_KUBOTIX_VENTAS_COTIZACIONES.SUBTOTAL",
                                                    "TBL_KUBOTIX_VENTAS_COTIZACIONES.STATUS",
                                                    "TBL_KUBOTIX_VENTAS_COTIZACIONES.COMENTARIOS",
                                                    "TBL_KUBOTIX_VENTAS_COTIZACIONES.FECHA_CREACION",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)"                                                    
                                                ],
                                                $where
    );

    $num_cotizaciones = count($cotizaciones); //Obtener total de registros (usado en paginaciones)

    if ($database->error()[2]) //Manejo de errores por ejecución de la consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $cotizaciones;
        $response["NUM_COTIZACIONES"] = $num_cotizaciones;
    }
    else
    {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    
    print_r(json_encode($response));

}, $entidad."_get_all_cotizaciones");

// =============================== RECHAZAR COTIZACION ====================================================
$router->map('POST', "$entidad/cotizacion/rechazar/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $id_cotizacion = $_REQUEST["id_cotizacion"];

    $respuesta = $database->update("TBL_KUBOTIX_VENTAS_COTIZACIONES",
                                    [
                                        "STATUS" => "RECHAZADA"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID" => $id_cotizacion
                                    ]
    );

    if ($database->error()[2]) //Manejo de errores por ejecución de la consulta
    {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Cotización rechazada exitosamente!";
        $response["message"] = "Tu cotización fue rechazada de manera exitosa";
        $response["data"] = $respuesta;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = $codigo_error;
        $response["message"] = $mensaje_error;        
    }
    
    print_r(json_encode($response));
}, $entidad."_rechazar_cotizacion");

// ==================== GET DETALLES COTIZACION BY ID =====================
$router->map('GET', "$entidad/detalle_cotizacion/", function () {
    global $database, $INSTANCIA;

    $cotizacion = $database -> select("TBL_KUBOTIX_VENTAS_COTIZACIONES", 
                                    [                                        
                                        "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                        "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                        "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
                                        "[><]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],                                        
                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_COTIZACIONES.ID_CLIENTE",
                                        "TBL_KUBOTIX_VENTAS_COTIZACIONES.ID_ALMACEN",
                                        "TBL_KUBOTIX_VENTAS_COTIZACIONES.FOLIO_COTIZACION",
                                        "TBL_KUBOTIX_VENTAS_COTIZACIONES.SUBTOTAL",
                                        "TBL_KUBOTIX_VENTAS_COTIZACIONES.STATUS",
                                        "TBL_KUBOTIX_VENTAS_COTIZACIONES.COMENTARIOS",
                                        "TBL_KUBOTIX_VENTAS_COTIZACIONES.FECHA_CREACION",                                        
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.DIRECCION_ALMACEN",
                                        "TBL_SUPERADMIN_USUARIOS.NOMBRE (AUTORIZO)",
                                        "TBL_SUPERADMIN_USUARIOS.EMAIL (EMAIL_AUTORIZO)",
                                        "TBL_SUPERADMIN_INSTANCIAS.TITULO(NEGOCIO)",
                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_COTIZACIONES.ID" => $_REQUEST["id"]
                                    ]
    );
     // Error en la consulta
     if ($database->error()[1] != null)
     {
        $response = [   "response" => "error", 
                        "data"  =>  [ 
                                        "TITLE" => "Error interno",
                                        "CODIGO" => "INT-001", 
                                        "MENSAJE" => "Problemas al obtener los datos de la cotización. <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                                    ]
                    ];
        print_r(json_encode($response));
        return;
    }
    elseif(count($cotizacion) == 0)
    {
        $response = [   "response" => "error",                                
                        "data"  =>  [ 
                                        "TITLE" => "¡La cotización no existe!",
                                        "CODIGO" => "INT-002", 
                                        "MENSAJE" => "No se encontraron detalles de la cotización. <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                                    ]
                    ];
        print_r(json_encode($response));
        return;
    }

    $cliente = $database->select("TBL_KUBOTIX_COMERCIAL_CLIENTES", "*", ["ID" => $cotizacion[0]["ID_CLIENTE"]]);
    // Error en la consulta
    if ($database->error()[1] != null)
    {   
        $response = [   "response" => "error", 
                        "data"  =>  [
                                        "TITLE" => "Problema al intentar obtener información de los clientes",
                                        "CODIGO" => "INT-003",
                                        "MENSAJE" => "Problemas al obtener los datos del cliente. <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                                    ]
                    ];
        print_r(json_encode($response));
        return;
    }

    $producto = $database -> select("TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES",
                                        [
                                            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],                                            
                                            "[><]TBL_KUBOTIX_VENTAS_COTIZACIONES" => ["ID_COTIZACION" => "ID"],
                                            "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ID",
                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ID_PRODUCTO",
                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION",
                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.CANTIDAD",
                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.COSTO_INDIVIDUAL",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                            "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",

                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION" => $_REQUEST["id"],
                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ARCHIVADO" => 0
                                        ]
    );

    // Error en la consulta
    if ($database->error()[1] != null) {
       
        $response = [   "response" => "error", 
                        "data"  =>  [
                                        "TITLE" => "Problema al intentar obtener información de los productos",
                                        "CODIGO" => "INT-004", 
                                        "MENSAJE" => "Problemas al obtener los datos de los productos. <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                                    ]
                    ];
        print_r(json_encode($response));
        return;
    }
     
    $response = [
                    "response" => "success",
                    "orden" => $cotizacion,
                    "cliente" => $cliente,
                    "producto" => $producto       
                ];

    print_r(json_encode($response));

}, $entidad . "get_detalle_cotizacion_by_id");

// =============== INSERT ORDEN VENTA EN COTIZACIONES ==================
$router->map( 'POST', "$entidad/cotizacion/transformar_a_venta/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $orden_venta = file_get_contents('php://input');
    $orden_venta = json_decode($orden_venta, true);
    $id_orden_insertada = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $id_cotizacion = $orden_venta["ID_COTIZACION"];
    //Transacción de manejo de inserción de la orden de salida
    $respuesta = $database->action(function($database) use ($orden_venta, &$id_orden_insertada, &$codigo_error, &$mensaje_error, $INSTANCIA, &$codigo_autogenerado, $USUARIO, $id_cotizacion) 
    {
        // A continuación se realiza la generación del código (folio) de la orden de venta
        // Se describe el algoritmo aquí: https://clevercloudmx.atlassian.net/browse/CCK-287
        $existe_folio = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS", "CONSECUTIVO",         
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_CLIENTE" => $orden_venta["ID_CLIENTE"],
                                            "ID_ALMACEN" => $orden_venta["ID_ALMACEN_SALIDA"]
                                        ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        //Verificar si existe la combinación ID_CLIENTE - ID_ALMACEN - ID_INSTANCIA en la tabla TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS
        if (!$existe_folio) 
        {
            //Si no existe: insertar un nuevo registro con CONSECUTIVO = 1
            $database->insert("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $orden_venta["ID_CLIENTE"],
                                    "ID_ALMACEN" => $orden_venta["ID_ALMACEN_SALIDA"]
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
        // Obtener el CONSECUTIVO
        $folio = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS", "CONSECUTIVO",         
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CLIENTE" => $orden_venta["ID_CLIENTE"],
                                        "ID_ALMACEN" => $orden_venta["ID_ALMACEN_SALIDA"]
                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        // Obtener la CLAVE Proveedor
        $clave_cliente = $database->get("TBL_KUBOTIX_COMERCIAL_CLIENTES", "CLAVE",         
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $orden_venta["ID_CLIENTE"]
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        // Obtener la CLAVE Almacen
        $clave_almacen = $database->get("TBL_KUBOTIX_INVENTARIO_ALMACENES", "CLAVE",         
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $orden_venta["ID_ALMACEN_SALIDA"]
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        // Rellenar de ceros a la izquierda el folio
        $folio = str_pad($folio, 6, "0", STR_PAD_LEFT);
        //Generar el código CLAVE Proveedor + CLAVE Almacen + CONSECTIVO a 6 CIFRAS
        $codigo_autogenerado = "$clave_cliente-$clave_almacen-$folio";
        $resultado = $database -> insert(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CLIENTE" => $orden_venta["ID_CLIENTE"],
                                                    "ID_ALMACEN_SALIDA" => $orden_venta["ID_ALMACEN_SALIDA"],
                                                    "CODIGO_INTERNO" =>  $codigo_autogenerado,
                                                    "FECHA_PROGRAMADA_ENVIO" => $orden_venta["FECHA_PROGRAMADA_ENVIO"],
                                                    "FECHA_ESTIMADA_LLEGADA" => $orden_venta["FECHA_ESTIMADA_LLEGADA"],
                                                    "FECHA_RECEPCION" => $orden_venta["FECHA_RECEPCION"],
                                                    "STATUS" => $orden_venta["STATUS"],
                                                    "TIPO_INTENCION_PAGO" => $orden_venta["TIPO_INTENCION_PAGO"],
                                                    "COMENTARIOS" => $orden_venta["COMENTARIOS"],
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                                ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $id_orden_insertada = $database -> id();
        // Incrementar en 1 el folio utilizado
        $database->update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS", 
                            [
                                "CONSECUTIVO[+]" => 1
                            ],
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CLIENTE" => $orden_venta["ID_CLIENTE"],
                                "ID_ALMACEN" => $orden_venta["ID_ALMACEN_SALIDA"]
                            ]
        );
        if ($database->error()[2]) //Catch de errores al ejecutar consulta
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        
        $database->update("TBL_KUBOTIX_VENTAS_COTIZACIONES",
                        [
                            "ID_CLIENTE" => $orden_venta["ID_CLIENTE"],
                            "STATUS" => "APROBADA"
                        ],
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID" => $id_cotizacion
                        ]
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        // Obtener Productos Cotización
        $productos_orden_salida = $database -> select("TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES",
                                                        [
                                                            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],                                            
                                                            "[><]TBL_KUBOTIX_VENTAS_COTIZACIONES" => ["ID_COTIZACION" => "ID"],
                                                            "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"]
                                                        ],
                                                        [
                                                            
                                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ID_PRODUCTO",                                            
                                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.CANTIDAD",                                            
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION" => $id_cotizacion,
                                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ID_INSTANCIA" => $INSTANCIA,
                                                            "TBL_KUBOTIX_VENTAS_COTIZACIONES_DETALLES.ARCHIVADO" => 0
                                                        ]
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $resultado = $database -> get( "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                        [
                                            "DETALLE_CARGADO"
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID" => $id_orden_insertada
                                        ]
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if ($resultado["DETALLE_CARGADO"] != 0) //Manejo en caso de querer cargar una segunda vez el detalle de la orden
        {
            $codigo_error = "INT_0001";
            $mensaje_error = "Esta orden de venta ha tenido ya la generación de un detalle anteriormente";
            return false;
        }
        elseif (!$id_orden_insertada || $id_orden_insertada =="") //Manejo en caso de que se vulnere la salida o se mande nada
        {
            $codigo_error = "INT_0002";
            $mensaje_error = "No se ha recibido una órden válida, se vulneró el sistema. <br> Salga de esta página e inténtelo de nuevo";
            return false;
        }
        else
        {
            //Se guarda en BD que el detalle ya está cargado
            $resultado = $database -> update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                                [
                                                    "DETALLE_CARGADO" => "1",
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $id_orden_insertada
                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            foreach ($productos_orden_salida as $producto) 
            {
                if ($producto["CANTIDAD"] <= 0) //Manejo de error en caso de mandar cantidades negativas (podría permitirse solo si se vulnera de alguna forma en capa de presentación)
                {
                    $codigo_error = "INT_0003";
                    $mensaje_error = "Se ha producido un error por vulneración al sistema o error en captura de datos(negativos), recarga la página y contacta a tu administrador";
                    return false;
                }
                $resultado = $database -> insert(   "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_ORDEN_SALIDA" => $id_orden_insertada,
                                                        "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                        "CANTIDAD_SOLICITADA" => $producto["CANTIDAD"]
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
        }   
        return true;
    }, true);
    
    if($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "¡Orden creada correctamente!";
        $response["id"] = $id_orden_insertada;
        $response["message"] = "Tu orden fue creada exitosamente con el folio <br><strong>".$codigo_autogenerado."</strong>"; 
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡No logramos crear la orden de salida!";
        $response["message"] = "Hubo un problema interno al intentar crear tu oroden de salida.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_insert_orden_salida_cotizacion");


// **************************************************************************************************
// ******************************* USUARIOS *****************************************************
// **************************************************************************************************

// ==================== OBTENER USUARIOS CON SUCURSALES =====================
$router->map( "GET", "$entidad/all_usuarios/", function () {
    global $database, $INSTANCIA;

    $usuario = $_REQUEST["usuario"];
    $busqueda = $_REQUEST["busqueda"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $where = [
                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_INVENTARIO_ALMACENES.TIPO_ALMACEN" => "sucursal",
                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO" => "0",
                "TBL_SUPERADMIN_USUARIOS.ACTIVO" => "1",
                "GROUP" => [
                    "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_VENDEDOR",
                    "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                    "TBL_SUPERADMIN_USUARIOS.USUARIO",
                    "TBL_SUPERADMIN_USUARIOS.EMAIL",
                    "TBL_SUPERADMIN_USUARIOS.IMAGEN"
                ]
    ];
   
    if ($busqueda != 'null' && $busqueda != '') {
        $where["OR"] = [
                        "NOMBRE[~]" => $busqueda,
                        "USUARIO[~]" => $busqueda,
                        "EMAIL[~]" => $busqueda
        ];
    }

    if($usuario != 'null' && $usuario != ''){
        $where["TBL_SUPERADMIN_USUARIOS.NOMBRE"] = $usuario;
    }

    if ($pagina != 'null' && $registros_pagina != '') {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $all_usuarios = $database->select(
                                        "TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                        [
                                            "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_SUCURSAL" => "ID"],
                                            "[><]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_VENDEDOR" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_VENDEDOR",
                                            "TBL_KUBOTIX_POS_ALMACEN_USUARIO.DESCUENTO_MAXIMO",
                                            "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                            "TBL_SUPERADMIN_USUARIOS.USUARIO",
                                            "TBL_SUPERADMIN_USUARIOS.EMAIL",
                                            "TBL_SUPERADMIN_USUARIOS.IMAGEN",
                                            "ALMACENES" => Medoo\Medoo::raw(
                                                "CASE WHEN SUM(CASE WHEN TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO = '0' THEN 1 ELSE 0 END) = 0 THEN '' ELSE GROUP_CONCAT(CASE WHEN TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO = '0' THEN TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN ELSE NULL END) END"
                                            ),
                                            "TOTAL_SUCURSALES" => Medoo\Medoo::raw("SUM(CASE WHEN TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO = '0' THEN 1 ELSE 0 END)"),
                                            "IDS_ALMACENES" => Medoo\Medoo::raw("CASE WHEN SUM(CASE WHEN TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO = '0' THEN 1 ELSE 0 END) = 0 THEN '' ELSE GROUP_CONCAT(CASE WHEN TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO = '0' THEN TBL_KUBOTIX_INVENTARIO_ALMACENES.ID ELSE NULL END) END"),
                                            "DESCUENTOS" => Medoo\Medoo::raw("CASE WHEN SUM(CASE WHEN TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO = '0' THEN 1 ELSE 0 END) = 0 THEN '' ELSE GROUP_CONCAT(CASE WHEN TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO = '0' THEN TBL_KUBOTIX_POS_ALMACEN_USUARIO.DESCUENTO_MAXIMO ELSE NULL END) END"),
                                            // "ESTADO_USUARIO" => Medoo\Medoo::raw("CASE WHEN SUM(CASE WHEN TBL_SUPERADMIN_USUARIOS.ACTIVO = '0' THEN 0 ELSE 1 END) = 0 THEN 'INACTIVO' ELSE 'ACTIVO' END") // Medoo\Medoo::raw("CASE WHEN SUM(CASE WHEN TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO = '0' THEN 1 ELSE 0 END) = 0 THEN 'INACTIVO' ELSE 'ACTIVO' END"),
                                            "ESTADO_USUARIO" => Medoo\Medoo::raw("'ACTIVO'"),
                                        ],
                                        $where
    );
    
    $total = count($all_usuarios);

    if ($database->error()[2]) {

        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if (!$mensaje_error) {

        $response["response"] = "success";
        $response["data"] = $all_usuarios;
        $response["total"] = $total;
    } 
    else {
        
        $response["response"] = "Ocurrio un error";
        $response["title"] = "!Error al encontrar los usuarios¡";
        $response["message"] = ["No se pudieron encontrar los usuarios con su respectiva sucursal: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "_get_all_usuarios");

// ==================== OBTENER ALL USUARIOS SIN SUCURSAL =====================
$router->map("GET", "$entidad/all_usuarios_sin_sucursal/", function () {
    global $database, $INSTANCIA;

    $all_usuarios = $database->query("SELECT 
                                        TBL_SUPERADMIN_USUARIOS.ID,
                                        TBL_SUPERADMIN_USUARIOS.NOMBRE,
                                        TBL_SUPERADMIN_USUARIOS.EMAIL,
                                        TBL_SUPERADMIN_USUARIOS.IMAGEN
                                    FROM 
                                        TBL_SUPERADMIN_USUARIOS
                                    INNER JOIN 
                                        TBL_SUPERADMIN_INSTANCIA_USUARIO ON TBL_SUPERADMIN_USUARIOS.ID = TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_USUARIO
                                    WHERE 
                                        TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA = $INSTANCIA
                                        AND TBL_SUPERADMIN_USUARIOS.ID NOT IN (
                                                SELECT TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_VENDEDOR
                                                FROM TBL_KUBOTIX_POS_ALMACEN_USUARIO
                                                WHERE TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO = 0
                                                AND TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_INSTANCIA = $INSTANCIA
                                            )
                                        ORDER BY TBL_SUPERADMIN_USUARIOS.NOMBRE ASC;" 
    )->fetchAll(PDO::FETCH_ASSOC);
    if ($database->error()[2]) {    

        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if (!$mensaje_error)
    {

        $response["response"] = "success";
        $response["data"] = $all_usuarios;
    } 
    else
    {
        $response["response"] = "error";
        $response["title"] = "!Error al encontrar usuarios sin sucursal¡";
        $response["message"] = ["No se pudieron encontrar los usuarios sin sucursal: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"];
    }

    print_r(json_encode($response));

}, $entidad . "_get_all_usuarios_sin_sucursal");

// ==================== OBTENER ALL SUCURSALES =====================
$router->map("GET", "$entidad/all_sucursales/", function () {
    global $database, $INSTANCIA;

    $all_sucursales = $database->select(
                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES",
                                        [
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                            "SELECTED" => Medoo\Medoo::raw("''"), // Campo adicional para indicar si la sucursal está seleccionada
                                        ],
                                        [
                                            //Quitar el 90 cuando se terminen las pruebas, remplazar con $INSTANCIA
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO" => "0",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.TIPO_ALMACEN" => "sucursal"
                                        ],
                                        //hacer observación que cuando borro esto se rompe el panel
                                        [
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID "
                                        ]
    );

    if ($database->error()[2])
    {

        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if (!$mensaje_error)
    {

        $response["response"] = "success";
        $response["data"] = $all_sucursales;
    } 
    else
    {
        $response["response"] = "Ocurrio un error";
        $response["title"] = "!Error al encontrar sucursales¡";
        $response["message"] = ["No se pudieron encontrar sucursale para usuarios: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"];
    }
    print_r(json_encode($response));

}, $entidad . "_get_all_sucursales");

// ==================== BORRADO LOGICO USUARIO =====================
$router->map("DELETE", "$entidad/eliminar/usuario/", function () {
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA) {

        $resultado = $database->update( "TBL_SUPERADMIN_USUARIOS",
                                        [
                                            "ACTIVO" => "0"
                                        ],
                                        [
                                            'ID' => $_REQUEST['ID_VENDEDOR']
                                        ]
        );

        if ($database->error()[2]) {

            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $resultado = $database->update( "TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                        [
                                            "ARCHIVADO" => "1"
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            'ID_VENDEDOR' => $_REQUEST['ID_VENDEDOR']
                                        ]
        );

        if ($database->error()[2]) {

            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        $modulo_ventas = $database->get("TBL_SUPERADMIN_MODULOS", "*",
                                        [
                                            "KEY" => "kubotix-ventas"
                                        ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        
        if($database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" =>  $_REQUEST['ID_VENDEDOR'], "ID_MODULO" => $modulo_ventas["ID"]]))
        {
            // Ahora, crea la relación en la tabla TBL_SUPERADMIN_INSTANCIA_USUARIO
            $database->update( "TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
                                [
                                    "ACTIVO" => "0",
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA, 
                                    "ID_USUARIO" =>  $_REQUEST['ID_VENDEDOR'], 
                                    "ID_MODULO" => $modulo_ventas["ID"]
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

        $vista_pos = $database->get("TBL_SUPERADMIN_VISTAS", "*",
                                        [
                                            "SCRIPT" => "kubotix_pos-registrar-venta"
                                        ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        /*if($database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" =>  $_REQUEST['ID_VENDEDOR'], "ID_VISTA" => $vista_pos["ID"]]))
        {
            // Ahora, crea la relación en la tabla TBL_SUPERADMIN_INSTANCIA_USUARIO
            $database->update( "TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                [
                                    "ARCHIVADO" => "1"
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_USUARIO" =>  $_REQUEST['ID_VENDEDOR'],
                                    "ID_VISTA" => $vista_pos["ID"]
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }*/


        return true;
    }, true, $codigo_error, $mensaje_error, $INSTANCIA);

    if ($respuesta)
    {
        $response = [
            "response" => "success",
            "title" => "¡Usuario eliminado correctamente!",
            "message" => "El usuario fue eliminado con éxito.",
            "OE" => $_REQUEST['ID_VENDEDOR']
        ];
    } 
    else
    {
        $response ["response"] = "error";
        $response ["title"] = "¡No logramos eliminar al usuario!";
        $response ["message"] = "Hubo un problema interno al intentar eliminar el usuario.<br> CODIGO: <strong>".$codigo_error."</strong> <br>Mensaje:".$mensaje_error.
                                "<br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
       

}, $entidad . "_delete_usuario");


// ==================== INSERTAR USUARIO =====================
$router->map("POST", "$entidad/insertar/usuario/", function () {
    global $INSTANCIA, $database;

    $id_nuevo = "";
    $usuario = file_get_contents('php://input');
    $usuario = json_decode($usuario, true);

    if ($usuario)
    {
        $database->action(function ($database) use ($INSTANCIA, &$usuario, &$id_nuevo, &$codigo_error, &$mensaje_error)
        {
            $database->insert(  "TBL_SUPERADMIN_USUARIOS",
                                [
                                    "NOMBRE" => $usuario["NOMBRE"],
                                    "USUARIO" => $usuario["USUARIO"],
                                    "EMAIL" => $usuario["EMAIL"],
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]){
                
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            // Obtenemos el id del registro recién insertado
            $id_nuevo = $database->id();

            foreach ($usuario["SUCURSALES"] as $sucursal)
            {
                if (filter_var($sucursal["SELECTED"], FILTER_VALIDATE_BOOLEAN))
                {
                    $descuento = $sucursal["DESCUENTO"];
                    // Validar que el descuento no sea mayor a 100 y no sea un número negativo
                    if ($descuento > 100)
                    {
                        $codigo_error = "DESC-001";
                        $mensaje_error = "El descuento no puede ser mayor que 100.";
                        return false;
                    }
                    elseif ($descuento < 0) 
                    {
                        $codigo_error = "DESC-002";
                        $mensaje_error = "El descuento no puede ser un número negativo.";
                        return false;
                    }

                    // Si pasa ambas validaciones, permitir el descuento
                    $permitir_descuento = 1;

                    //antes de insertar verificar si ya existe la relacion sucursal vendedor, puede que este archivada
                    $sucursal_vendedor_relacion = $database->get("TBL_KUBOTIX_POS_ALMACEN_USUARIO", "*",
                                                                    [
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ID_VENDEDOR" => $id_nuevo,
                                                                        "ID_SUCURSAL" => $sucursal["ID"],
                                                                        "ARCHIVADO" => "1"
                                                                    ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }

                    if($sucursal_vendedor_relacion)
                    {
                        $database->update( "TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                            [
                                                "PERMITIR_DESCUENTOS" => $permitir_descuento,
                                                "DESCUENTO_MAXIMO" => $descuento,
                                                "ARCHIVADO" => "0"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $sucursal_vendedor_relacion["ID"],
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
                        //usuario creacion y fecha creacion en insertar o editar
                        $database->insert("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_VENDEDOR" => $id_nuevo,
                                                "ID_SUCURSAL" => $sucursal["ID"],
                                                "PERMITIR_DESCUENTOS" => $permitir_descuento,
                                                "DESCUENTO_MAXIMO" => $descuento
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

            if(!($database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO", ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_nuevo])))
            {
                // Ahora, crea la relación en la tabla TBL_SUPERADMIN_INSTANCIA_USUARIO
                $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_USUARIO" => $id_nuevo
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

            $modulo_ventas = $database->get("TBL_SUPERADMIN_MODULOS", "*",
                                            [
                                                "KEY" => "kubotix-ventas"
                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
            if(!($database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_nuevo, "ID_MODULO" => $modulo_ventas["ID"]])))
            {
                // Ahora, crea la relación en la tabla TBL_SUPERADMIN_INSTANCIA_USUARIO
                $database->insert( "TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA, 
                                        "ID_USUARIO" => $id_nuevo, 
                                        "ID_MODULO" => $modulo_ventas["ID"]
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
                $database->update( "TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
                                    [
                                        "ACTIVO" => "1"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA, 
                                        "ID_USUARIO" => $id_nuevo, 
                                        "ID_MODULO" => $modulo_ventas["ID"]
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

            $vista_pos = $database->get("TBL_SUPERADMIN_VISTAS", "*",
                                            [
                                                "SCRIPT" => "kubotix_pos-registrar-venta"
                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
            if(!($database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_nuevo, "ID_VISTA" => $vista_pos["ID"]])))
            {
                // Ahora, crea la relación en la tabla TBL_SUPERADMIN_INSTANCIA_USUARIO
                $database->insert( "TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_USUARIO" => $id_nuevo, 
                                        "ID_VISTA" => $vista_pos["ID"]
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
                $database->update( "TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                                    [
                                        "ARCHIVADO" => "1"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_USUARIO" => $id_nuevo,
                                        "ID_VISTA" => $vista_pos["ID"]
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
    else
    {

        $codigo_error = "INT-001";
        $mensaje_error = "Ha ocurrido un error, intente recargar la página o contactar a su administrador.";
    }

    if (!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Usuario insertado correctamente!";
        $response["message"] = "El usuario fue agregado correctamente a la base de datos";
    }
    else 
    {
        $response["response"] = "error";
        $response["title"] = "¡Ocurrió un error!";
        $response["message"] = "CODIGO: " . $codigo_error . " <br> MENSAJE: " . $mensaje_error . "<br> <strong> Contacte a su administrador o capture el error y comuníquese con soporte.</strong>";
        
    }
    $response["USUARIO"] = $usuario;
    print_r(json_encode($response));

}, $entidad . "_insert_usuario");

// =============== UPDATE USUARIO ==================
$router->map('PUT', "$entidad/editar_usuario/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $usuario = file_get_contents('php://input');
    $usuario = json_decode($usuario, true);

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function ($database) use ($usuario, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) {
        
        $resultado = $database->update(
                                        "TBL_SUPERADMIN_USUARIOS",
                                        [
                                            "NOMBRE" => $usuario["NOMBRE"],
                                            "USUARIO" => $usuario["USUARIO"],
                                            "EMAIL" => $usuario["EMAIL"],
                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                        ],
                                        [
                                            'ID' => $usuario['ID']
                                        ]
        );

        if ($database->error()[2]) {

            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        // Obtén las sucursales actualmente asignadas al usuario
        $sucursales_asignadas = $database->select("TBL_KUBOTIX_POS_ALMACEN_USUARIO", "ID_SUCURSAL", ["ID_VENDEDOR" => $usuario['ID']]);

        // Asigna las nuevas sucursales seleccionadas
        foreach ($usuario["SUCURSALES"] as $sucursal)
        {
            $id_sucursal = $sucursal["ID"];
            $selected = filter_var($sucursal["SELECTED"], FILTER_VALIDATE_BOOLEAN);
            
            $descuento = $sucursal["DESCUENTO"];

            // Validar que el descuento no sea mayor a 100 y no sea un número negativo
            if ($descuento > 100)
            {
                $codigo_error = "DESC-001";
                $mensaje_error = "El descuento no puede ser mayor que 100.";
                return false;
            }
            elseif ($descuento < 0)
            {
                $codigo_error = "DESC-002";
                $mensaje_error = "El descuento no puede ser un número negativo.";
                return false;
            }

            // Luego, puedes continuar con el código para permitir el descuento si pasa ambas validaciones.
            $permitir_descuento = $selected? 1 : 0;

            if (!in_array($id_sucursal, $sucursales_asignadas))
            {
                $database->insert(
                                    "TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_VENDEDOR" => $usuario['ID'],
                                        "ID_SUCURSAL" => $id_sucursal,
                                        "ARCHIVADO" => $selected ? 0 : 1,
                                        "PERMITIR_DESCUENTOS" => $permitir_descuento,
                                        "DESCUENTO_MAXIMO" => $selected ? $descuento : 0
                                    ]
                );
            } 
            else
            {
                $database->update("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                    [
                                        "ARCHIVADO" => $selected ? 0 : 1,
                                        "PERMITIR_DESCUENTOS" => $permitir_descuento,
                                        "DESCUENTO_MAXIMO" => $selected ? $descuento : 0
                                    ],
                                    [
                                        'ID_VENDEDOR' => $usuario['ID'],
                                        'ID_SUCURSAL' => $id_sucursal
                                    ]
                );
            }
            if ($database->error()[2]) {

                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        
        }
        return true;
    }, true);

    if ($respuesta) {

        $response ["response"] = "success";
        $response ["title"] = "¡Usuario actualizado correctamente!";
        $response ["message"] = "El usuario fue actualizado con éxito.";
        print_r(json_encode($response));
    } 
    else {
        $response ["response"] = "error";
        $response ["title"] = "¡No logramos actualizar el usuario!";
        $response ["message"] = ["Hubo un problema interno al intentar actualizar el usuario. <br> CODIGO: <strong>".$codigo_error. "</strong> <br> Mensaje:". $mensaje_error .
                                "<br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
        ];
        print_r(json_encode($response));
    }

}, $entidad . "_update_usuario");

// ==================== ASIGNAR SUCURSALES A UN USUARIO =====================
$router->map('POST', "$entidad/asignar_sucursales/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $datos_solicitud = file_get_contents('php://input');
    $datos_solicitud = json_decode($datos_solicitud, true);

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function ($database) use ($datos_solicitud, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        // Obtén las sucursales actualmente asignadas al usuario
        $sucursales_asignadas = $database->select("TBL_SUPERADMIN_INSTANCIA_USUARIO", "ID_SUCURSAL", ["ID_VENDEDOR" => $datos_solicitud['ID_USUARIO']]);

        // Asigna las nuevas sucursales seleccionadas
        foreach ($datos_solicitud["SUCURSALES"] as $sucursal) {

            if (filter_var($sucursal["SELECTED"], FILTER_VALIDATE_BOOLEAN)) {

                $id_sucursal = $sucursal["ID"];
                // Verifica si la sucursal ya está asignada al usuario
                if (!in_array($id_sucursal, $sucursales_asignadas)) {

                    $database->insert(
                        "TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_VENDEDOR" => $datos_solicitud['ID_USUARIO'],
                            "ID_SUCURSAL" => $id_sucursal
                        ]
                    );

                    if ($database->error()[2]) {
                        $error_info = $database->error();
                        $codigo_error = $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
                } //si se le llega a quitar la checkmark quitarle esa sucursal 
            }
        }
         return true;
     }, true);

    if($respuesta)
    {

        $response ["response"] = "success";
        $response ["message"] = "Sucursales asignadas correctamente.";
    } 
    else
    {
        
        $response ["response"] = "error";
        $response ["title"] = "Error al asignar sucursales";
        $response ["message"] = "Hubo un problema al intentar asignar sucursales al usuario.<br> Código de error: <strong>".$codigo_error."</strong> <br>Mensaje:".$mensaje_error .
                                "<br><strong>Contacte a su administrador.</strong>";
    }
    print_r(json_encode($response));

}, $entidad . "_asignar_sucursales");

/* ********************************************************************************** */
/******************************* VENTAS EXTERNAS ************************************ */
/* ********************************************************************************** */

// =============== INSERTAR VENTAS EXTERNAS MASIVAMENTE DE UN EXCEL ==================
$router->map('POST', "$entidad/ventas_externas/carga_masiva/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);
    $response = array();

    // Obtener los datos de las ventas externas desde la solicitud POST
    $ventas_registro = $data["VENTAS_REGISTRO"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // Iniciar el procesamiento de las ventas externas
    $respuesta = $database->action(function($database) use (&$INSTANCIA, $ventas_registro, &$codigo_error, &$mensaje_error,&$tipo_error, $USUARIO)
    {
        if ($ventas_registro) 
        {   
            $ventas_agrupadas = array();
            foreach ($ventas_registro as $venta)
            {
                if(!isset($venta["CODIGO_VENTA"]) && empty($venta["CODIGO_VENTA"]))
                {
                    $codigo_error = "KX-000001";
                    $mensaje_error = "El código de" . $venta["PRODUCTO"] . " no puede estar vacío.";
                    $tipo_error = "VALIDACION DE PARÁMETROS";
                    return false;
                }
                if(!isset($venta["PRODUCTO"]) || empty($venta["PRODUCTO"]))
                {
                    $codigo_error = "KX-000002";
                    $mensaje_error = "El producto no puede estar vacío.";
                    $tipo_error = "VALIDACION DE PARÁMETROS";
                    return false;
                }
                if(floatval($venta["CANTIDAD"]) <= 0 || !isset($venta["CANTIDAD"]) || empty($venta["CANTIDAD"]))
                {
                    
                    $codigo_error = "KX-000003";
                    $mensaje_error = "La cantidad de " . $venta["PRODUCTO"] . " no puede estar vacía o ser menor o igual a 0.";
                    $tipo_error = "VALIDACION DE PARÁMETROS";
                    return false;
                }
                if(floatval($venta["MONTO"]) <= 0 || !isset($venta["MONTO"]) || empty($venta["MONTO"]))
                {
                    $codigo_error = "KX-000004";
                    $mensaje_error = "El monto de " . $venta["PRODUCTO"] . " no puede estar vacío o ser menor o igual a 0.";
                    $tipo_error = "VALIDACION DE PARÁMETROS";
                    return false;
                }
                if(!$database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", ['ID' => $venta["ID_CLIENTE"]]))
                {
                    $codigo_error = "KX-000005";
                    $mensaje_error = "El cliente no puede estar vacío.";
                    $tipo_error = "VALIDACION DE PARÁMETROS";
                    return false;
                }
                if(!$database->has("TBL_KUBOTIX_VENTAS_EXTERNAS", ['CODIGO_VENTA' => trim($venta["CODIGO_VENTA"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
                {
                    //Arreglo para agrupar los productos que pertenecen a un mismo código de venta
                    if(array_key_exists($venta["CODIGO_VENTA"], $ventas_agrupadas)) 
                    {
                        $ventas_agrupadas[$venta["CODIGO_VENTA"]][] = $venta;
                    }
                    else 
                    {
                        $ventas_agrupadas[$venta["CODIGO_VENTA"]] = array($venta);
                    }
                }
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDV-000001 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }

            foreach ($ventas_agrupadas as $codigo_venta => $detalles_venta) 
            { 
                $descripcion = ''; //Variable para guardar las descripciones en ventas con más de 1 producto
                $monto_total_venta = 0;
                $id_cliente = $detalles_venta[0]["ID_CLIENTE"];
                
                foreach ($detalles_venta as $detalle) 
                {
                    $monto_producto = $detalle["MONTO"] * $detalle["CANTIDAD"];
                    $monto_total_venta += $monto_producto;
                }

                if (count($detalles_venta) > 1) 
                {
                    // Si hay varios detalles de venta, concatenar las descripciones con el símbolo |
                    foreach ($detalles_venta as $detalle) 
                    {
                        $descripcion .= $detalle["DESCRIPCION"] . '|';
                    }
                    // Eliminar el último | al final
                    $descripcion = rtrim($descripcion, '|');
                }
                else {
                    // Si solo hay un detalle de venta, usar la descripción directamente
                    $descripcion = $detalles_venta[0]["DESCRIPCION"];
                }
                
                $fecha_movimiento = date('Y-m-d', strtotime($detalles_venta[0]["FECHA_MOVIMIENTO"]));            

                $database->insert("TBL_KUBOTIX_VENTAS_EXTERNAS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_CLIENTE" => $id_cliente,
                                            "CODIGO_VENTA" => $codigo_venta,
                                            "MONTO" => $monto_total_venta,
                                            "DESCRIPCION" => $descripcion,
                                            "STATUS" => $detalles_venta[0]["STATUS"],
                                            "COMENTARIOS" => $detalles_venta[0]["COMENTARIOS"],
                                            "FECHA_MOVIMIENTO" => $fecha_movimiento,
                                            "USUARIO_MOVIMIENTO" => $detalles_venta[0]["USUARIO_MOVIMIENTO"],
                                            "USUARIO_CREACION" => $USUARIO,
                                        ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDV-000002 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $id_venta = $database->id();

                foreach ($detalles_venta as $detalle) 
                {
                    $monto_total_producto = $detalle["MONTO"] * $detalle["CANTIDAD"];

                    $precio_unitario = $detalle["MONTO"];

                    $database->insert("TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS",
                                            [       
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_VENTAS" => $id_venta,
                                                "PRODUCTO" => $detalle["PRODUCTO"],
                                                "CANTIDAD" => $detalle["CANTIDAD"],
                                                "PRECIO_UNITARIO" => $precio_unitario,
                                                "PRECIO_TOTAL" => $monto_total_producto,
                                                "USUARIO_CREACION" => $USUARIO
                                            ]       
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDV-000003 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $id_detalle_venta = $database->id();
                    if($detalle["EXTRAS"])
                    {
                        foreach ($detalle["EXTRAS"] as $extra)
                        {
                            $database->insert("TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_VENTA_EXTERNA" => $id_detalle_venta,
                                                    "ID_CARACTERISTICA" => $extra["ID"],
                                                    "DETALLE" => $extra["VALOR"]
                                                ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = "BDV-000004 | ".$error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }
                        }
                    }
                }    
            }    
        }
        
        return true; // Indica que la operación fue exitosa
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "Operación exitosa";
        $response["message"] = "Todas las ventas externas fueron procesadas y guardadas exitosamente.";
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
                                    "RUTA_SERVICIO" => "POST::/ventas_externas/carga_masiva/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
                            "title" => "Error al cargar las ventas externas",
                            "message" => "No se pudo cargar las ventas externas debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al cargar las ventas externas",
                            "message" => "No se pudo cargar las ventas externas debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    

    print_r(json_encode($response));
}, $entidad."_insert_ventas_externas_x_carga_masiva");

// =============== GET VENTA EXTERNA BY CODIGO_VENTA ==================
$router->map('GET', "$entidad/ventas_externas/get_venta_externa/", function(){
	global $database, $INSTANCIA;

	$codigo_venta_a_buscar = trim(strtolower($_REQUEST['codigo_venta']));

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database-> action(function($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$codigo_venta_a_buscar)
    {
        $ventas_externas = $database->select("TBL_KUBOTIX_VENTAS_EXTERNAS",
                                                "CODIGO_VENTA",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" =>	0,
                                                    "CODIGO_VENTA" => $codigo_venta_a_buscar
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDV-000007 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(empty($ventas_externas))
        {
            $codigo_error = "KXV-000007";
            $mensaje_error = "No se encontraron ventas externas con el código proporcionado: $codigo_venta_a_buscar";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        return true;
    }, true);

	if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["message"] = "Datos obtenidos correctamente";
        $response["data"] = $ventas_externas;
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
                                    "RUTA_SERVICIO" => "GET::/ventas_externas/get_venta_externa/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
                            "title" => "Error al buscar venta externa",
                            "message" => "No se pudo encontrar la venta externa debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al buscar venta externa",
                            "message" => "No se pudo encontrar la venta externa debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
    
}, $entidad."_get_single_venta_externa_codigo");	

// =============== GET CLIENTE BY NOMBRE ==================        
$router->map('GET', "$entidad/ventas_externas/cliente_by_nombre/", function(){
    global $database, $INSTANCIA, $USUARIO;
   
    $cliente_a_buscar = trim(urldecode($_REQUEST['nombre_cliente']));
    $telefono_cliente = trim(urldecode($_REQUEST['telefono_cliente']));
    $correo_cliente = trim(urldecode($_REQUEST['correo_cliente']));

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database-> action(function($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente_a_buscar, &$cliente, $telefono_cliente, $correo_cliente)
    {
        $cliente = $database->get("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                        [
                                            "ID",
                                            "NOMBRE"
                                        ], 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0,
                                            "AND" => [
                                                "NOMBRE" => $cliente_a_buscar,
                                                "OR" => [
                                                    "AND #0" => [
                                                        "EMAIL[!]" => null,
                                                        "EMAIL" => $correo_cliente,
                                                    ],
                                                    "AND #1" => [
                                                        "TELEFONO_1[!]" => null,
                                                        "TELEFONO_1" => $telefono_cliente
                                                    ],
                                                    "AND #2" => [
                                                        "TELEFONO_2[!]" => null,
                                                        "TELEFONO_2" => $telefono_cliente
                                                    ]
                                                ]
                                            ]
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDV-000006 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "Cliente encontrado";
        $response["data"] = $cliente;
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
                                    "RUTA_SERVICIO" => "GET::/ventas_externas/cliente_by_nombre/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
                            "title" => "Error al buscar cliente",
                            "message" => "No se pudo encontrar el cliente debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al buscar cliente",
                            "message" => "No se pudo encontrar el cliente debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_get_cliente_by_nombre_for_ventas_externas");

// =============== GET ALL STATUS VENTAS EXTERNAS ==================
$router->map('GET', "$entidad/ventas_externas/all_status/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;

    $respuesta = $database-> action(function($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$status_ventas_externas)
    {
        $status_ventas_externas = $database->select("TBL_KUBOTIX_VENTAS_EXTERNAS",
                                                        [
                                                            "STATUS" => Medoo\Medoo::raw("DISTINCT(STATUS)")
                                                        ],
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => "0",                                                            
                                                            "STATUS[!]" => "null"                                      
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
        $response["data"] = $status_ventas_externas;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al obtener los status de las ventas externas!";
        $response["message"] = "No se pudieron obtener los status de las ventas externas: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));
}, $entidad . "_get_all_status_ventas_externas");

// =============== GET ALL VENTAS EXTERNAS ==================
$router->map('GET', "$entidad/ventas_externas/", function(){
    global $database, $INSTANCIA;

    //lectura de parametros por filtrado
    $busqueda = $_REQUEST["busqueda"];
    $cliente = $_REQUEST["cliente"];
    $monto_min = $_REQUEST["monto_min"];
    $monto_max = $_REQUEST["monto_max"];
    $status = $_REQUEST["status"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    $codigo_error = null;
    $mensaje_error = null;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $where = [
        "TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO" => "0",
        "ORDER" => ["TBL_KUBOTIX_VENTAS_EXTERNAS.ID" => "DESC"]
    ];
    if ($busqueda != 'null' && $busqueda != "") {
        $where["OR"] = [
            "TBL_KUBOTIX_VENTAS_EXTERNAS.CODIGO_VENTA[~]" => $busqueda,
            "TBL_KUBOTIX_VENTAS_EXTERNAS.ID[~]" => $busqueda
        ];
    }
    if ($cliente != 'null' && $cliente != "") {
        $where["TBL_KUBOTIX_VENTAS_EXTERNAS.ID_CLIENTE"] = $cliente;
    }
    if ($monto_min != 'null' && $monto_min != "" && $monto_min > 0) {
        $where["TBL_KUBOTIX_VENTAS_EXTERNAS.MONTO[>=]"] = $monto_min;
    }
    if ($monto_max != 'null' && $monto_max != "" && $monto_max > 0) {
        $where["TBL_KUBOTIX_VENTAS_EXTERNAS.MONTO[<=]"] = $monto_max;
    }
    if ($status != 'null' && $status != "") {
        $where["TBL_KUBOTIX_VENTAS_EXTERNAS.STATUS"] = $status;
    }
    if ($fecha_inicial != 'null' && $fecha_inicial != "") {
        $where["TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO[>=]"] = $fecha_inicial;
    }
    if ($fecha_final != 'null' && $fecha_final != "") {
        $where["TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO[<=]"] = $fecha_final;
    }
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }
    
    $respuesta = $database-> action(function($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, $where, &$ventas_externas)
    {
        $ventas_externas = $database->select(   "TBL_KUBOTIX_VENTAS_EXTERNAS",
                                                [
                                                    "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_VENTAS_EXTERNAS.ID_CLIENTE" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_VENTAS_EXTERNAS.ID",
                                                    "TBL_KUBOTIX_VENTAS_EXTERNAS.CODIGO_VENTA",
                                                    "TBL_KUBOTIX_VENTAS_EXTERNAS.MONTO",
                                                    "TBL_KUBOTIX_VENTAS_EXTERNAS.DESCRIPCION",
                                                    "TBL_KUBOTIX_VENTAS_EXTERNAS.STATUS",
                                                    "TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO",
                                                    "TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_CREACION",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)"
                                                ],
                                                $where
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
        $response["data"] = [
                                "VENTAS_EXTERNAS" => $ventas_externas,
                                "NUM_VENTAS_EXTERNAS" => count($ventas_externas)
                            ];

    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al encontrar las ventas externas!";
        $response["message"] = "Hubo un problema interno al intentar encontrar las ventas externas. Código: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>";
    }

    print_r(json_encode($response));

}, $entidad."_get_all_ventas_externas");

// =============== GET SINGLE VENTA EXTERNA DETALLADA ==================
$router->map('GET', "$entidad/ventas_externas/detalle_venta/", function(){
    global $database, $INSTANCIA;
    // Obtener lod parámetros 
    $id_venta_externa = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;

    $respuesta = $database -> action(function ($database) use ($INSTANCIA, $id_venta_externa, &$venta_detallada, &$codigo_error, &$mensaje_error)
    {
        $venta_detallada = $database->select("TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS",
                                                    [
                                                        "[>]TBL_KUBOTIX_VENTAS_EXTERNAS" => ["ID_VENTAS" => "ID"]
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRECIO_UNITARIO",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRECIO_TOTAL",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PORCENTAJE_DESCUENTO",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.MONTO_DESCUENTO",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.FECHA_CREACION",
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.FECHA_ACTUALIZACION",
                                                        "CARACTERISTICAS_VISIBILE" => Medoo\Medoo::raw("'0'") //ESTO CONTROLARÁ QUE NO SE EXPANDAN LAS CARACTERISTICAS POR DEFAULT
                                                    ],
                                                    [
                                            
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS" => $id_venta_externa,
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO" => "0",
                                                        "ORDER" => ["TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS" => "DESC"]
                                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        foreach ($venta_detallada as $index => $venta)
        {
            $caracteristicas_producto = $database->select("TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS",
                                                        [
                                                            "[><]TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS" => ["ID_VENTA_EXTERNA" => "ID"],
                                                            "[><]TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS" => ["ID_CARACTERISTICA" => "ID"],
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID",
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_INSTANCIA",
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_VENTA_EXTERNA",
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_CARACTERISTICA",
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.DETALLE",
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.CARACTERISTICA",
                                                        ],
                                                        [
                                                
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS" => $id_venta_externa,
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_VENTA_EXTERNA" => $venta["ID"],
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_INSTANCIA" => $INSTANCIA,
                                                            "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ARCHIVADO" => "0",
                                                            "ORDER" => ["TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_VENTA_EXTERNA" => "DESC"]
                                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $venta_detallada[$index]["CARACTERISTICAS"] = $caracteristicas_producto;
        }

        return true;
    }, true);
    
    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $venta_detallada;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al encontrar las ventas detalladas!";
        $response["message"] = "Hubo un problema interno al intentar encontrar las ventas detalladas. Código: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la obtener los detalles de la venta nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_get_venta_detalladas");

// ==================== GET ESTADÍSTICA DE PRODUCTOS MAS VENDIDOS ===================== 
$router->map('GET', "$entidad/ventas_externas/estadisticas/productos_mas_vendidos/", function () {
    global $database, $INSTANCIA;
    //Lectura de parámetros de filtrado
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $productos_mas_vendidos = $database -> query(" SELECT 
                                                        TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO, SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD) AS TOTAL_VENTAS
                                                    FROM TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS
                                                    INNER JOIN TBL_KUBOTIX_VENTAS_EXTERNAS
                                                        ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS = TBL_KUBOTIX_VENTAS_EXTERNAS.ID
                                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                                                    WHERE 
                                                        TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " 
                                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO >= " . $database->quote($fecha_inicial." 00:00:00") . "
                                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO <= " . $database->quote($fecha_final." 23:59:59") . "
                                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO = 0
                                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO = 0 
                                                    GROUP BY PRODUCTO
                                                    ORDER BY TOTAL_VENTAS DESC
                                                    LIMIT 5;
    
    ")->fetchAll();
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if (!$mensaje_error) {
        $response["response"] = "success";
        $data["PRODUCTO"] = array_column($productos_mas_vendidos, "0");
        $data["TOTAL_VENTAS"] = array_column($productos_mas_vendidos, "1");
        $response["data"] = $data;
    } 
    else 
    {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la estadística";
        $response["message"] = "No se pudieron encontrar la instancia de productos mas vendidos: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>";
    }
    
    print_r(json_encode($response));
}, $entidad . "_ventas_externas_get_estadisticas_productos_mas_vendidos");

// ==================== GET ESTADÍSTICA DE PRODUCTOS MENOS VENDIDOS ===================== 
$router->map('GET', "$entidad/ventas_externas/estadisticas/productos_menos_vendidos/", function () {
    global $database, $INSTANCIA;
    //Lectura de parámetros de filtrado
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    
    $productos_menos_vendidos = $database -> query("    SELECT 
                                                            TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO, SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD) AS TOTAL_VENTAS
                                                        FROM TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS
                                                        INNER JOIN TBL_KUBOTIX_VENTAS_EXTERNAS
                                                            ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS = TBL_KUBOTIX_VENTAS_EXTERNAS.ID
                                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                                                        WHERE 
                                                            TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " 
                                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO >= " . $database->quote($fecha_inicial." 00:00:00") . "
                                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO <= " . $database->quote($fecha_final." 23:59:59") . "
                                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO = 0 
                                                        GROUP BY PRODUCTO
                                                        ORDER BY TOTAL_VENTAS ASC
                                                        LIMIT 5;
    
    ")->fetchAll();
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if (!$mensaje_error) {
        $response["response"] = "success";
        $data["PRODUCTO"] = array_column($productos_menos_vendidos, "0");
        $data["TOTAL_VENTAS"] = array_column($productos_menos_vendidos, "1");
        $response["data"] = $data;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la estadística";
        $response["message"] = "No se pudieron encontrar la instancia de productos menos vendidos: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>";
    }
    
    print_r(json_encode($response));
}, $entidad . "get_productos_menos_vendidos");

// ==================== GET ESTADÍSTICA DE RECAUDACION POR MES ===================== 
$router->map('GET', "$entidad/ventas_externas/estadisticas/recaudaccion_por_mes/", function () {
    global $database, $INSTANCIA;
    //Lectura de parámetros de filtrado
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $reacaudacion_mes = array_fill(0, 12, 0); 
    $totales = $database->query("   SELECT 
                                        MONTH(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO) AS MES, 
                                        SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRECIO_TOTAL) AS CANTIDAD
                                    FROM TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS
                                    INNER JOIN TBL_KUBOTIX_VENTAS_EXTERNAS
                                        ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS = TBL_KUBOTIX_VENTAS_EXTERNAS.ID
                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                                    WHERE
                                        TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO >= " . $database->quote($fecha_inicial . " 00:00:00") . "
                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO <= " . $database->quote($fecha_final . " 23:59:59") . "
                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO = 0
                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO = 0 
                                    GROUP BY MONTH(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO);
    ")->fetchAll();
    
    foreach ($totales as $total)
    {
        $mes = intval($total["MES"]) - 1; 
        $reacaudacion_mes[$mes] = intval($total["CANTIDAD"]);
    }
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = [ "RECAUDACION_MES" => $reacaudacion_mes];
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al buscar resumen de recaudacion por mes";
        $response["message"] = "No se pudo generar un resumen de recaudacion por mes debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));
}, $entidad . "ventas_externas_get_estadisticas_recaudaccion_por_mes");

// ==================== GET ESTADÍSTICA DE VENTAS POR SEMANA ===================== 
$router->map('GET', "$entidad/ventas_externas/estadisticas/ventas_semanal/", function () {
    global $database, $INSTANCIA;
    //Lectura de parámetros de filtrado
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $ventas_semanales = $database->query("  SELECT 
                                                COUNT(*) AS NUMERO_VENTAS
                                            FROM 
                                                TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS
                                            INNER JOIN TBL_KUBOTIX_VENTAS_EXTERNAS
                                                ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS = TBL_KUBOTIX_VENTAS_EXTERNAS.ID
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                                            WHERE 
                                                TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " 
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO >= " . $database->quote($fecha_inicial . " 00:00:00") . " 
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO <= " . $database->quote($fecha_final . " 23:59:59") . " 
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO = 0
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO = 0 
                                            GROUP BY 
                                                WEEKDAY(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO)
                                            ORDER BY 
                                                WEEKDAY(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO);
    ")->fetchAll();
    
    if(!$ventas_semanales)
        $ventas_semanales = array_fill(0, 7, 0);
    else
        $ventas_semanales = array_column($ventas_semanales, 'NUMERO_VENTAS');;
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = [ "VENTAS_SEMANAL" => $ventas_semanales];

    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al buscar resumen de ventas semanal";
        $response["message"] = "No se pudo generar un resumen de ventas semanal debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));
}, $entidad . "_ventas_externas_get_estadisticas_ventas_semanal");

// ==================== GET ESTADÍSTICA DE VENTAS POR EMPLEADO  ===================== 
$router->map( 'GET', "$entidad/ventas_externas/estadisticas/ventas_x_empleado/", function(){
    global $database, $INSTANCIA;    
    
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $where = [
        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO[>=]" => $fecha_inicial . " 00:00:00",
        "TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO[<=]" => $fecha_final . " 23:59:59",
        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO" => 0,
        "TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO" => 0,
        "GROUP" => ["TBL_SUPERADMIN_USUARIOS.ID"],
        "ORDER" => ["VENTAS" => "DESC"]
    ];
    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }
    
    $respuesta = $database->action(function($database)use($INSTANCIA, $where, $fecha_final, $fecha_inicial, &$codigo_error, &$mensaje_error, &$data)
    {
        $data = $database->select(  "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS",
                                            [
                                                "[><]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.USUARIO_CREACION" => "ID"],
                                                "[><]TBL_KUBOTIX_VENTAS_EXTERNAS" => ["TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS" => "ID"],
                                            ],
                                            [
                                                "TBL_SUPERADMIN_USUARIOS.ID",
                                                "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                                "TBL_SUPERADMIN_USUARIOS.EMAIL",
                                                "VENTAS" => Medoo\Medoo::raw("COUNT(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS)")
                                            ],
                                            $where
                                            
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
            "data" => $data,
            "NUM_EMPLEADOS" => count($data)
        ];
    }
    else 
    {
        $response = [
            "response" => "error",
            "title" => "Error al intentar obtener la lista de los empleados",
            "message" => "No se pudieron encontrar la lista de los empleados <br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }
    
    print_r(json_encode($response));
}, $entidad."_ventas_externas_get_estadisticas_ventas_x_empleados" );

// ==================== GET ESTADÍSTICA DE VENTAS POR CLIENTES  ===================== 
$router->map('GET', "$entidad/ventas_externas/estadisticas/ventas_x_clientes/", function () {
    global $database, $INSTANCIA;
    
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $where = [
        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO[>=]" => $fecha_inicial . " 00:00:00",
        "TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO[<=]" => $fecha_final . " 23:59:59",
        "GROUP" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"],
        "ORDER" => ["TOTAL" => "DESC"]
    ];
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $respuesta = $database->action(function($database)use($INSTANCIA, $where, $fecha_final, $fecha_inicial, &$codigo_error, &$mensaje_error, &$data)
    {
        $data = $database->select(  "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS",
                                            [
                                                "[><]TBL_KUBOTIX_VENTAS_EXTERNAS" => ["TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS" => "ID"],
                                                "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_VENTAS_EXTERNAS.ID_CLIENTE" => "ID"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID", 
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.DIRECCION",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_1",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL",
                                                "COMPRAS" => Medoo\Medoo::raw("COUNT(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS)"),
                                                "TOTAL" => Medoo\Medoo::raw("SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRECIO_TOTAL)")
                                            ],
                                            $where
                                            
        );
        $error_info=$database->error();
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
            "total" => count($data)
        ];
    }
    else 
    {
        $response = [
            "response" => "error",
            "title" => "Error al intentar obtener la lista de clientes",
            "message" => "No se pudieron encontrar la lista de clientes <br><b> CODIGO: " . $codigo_error . "</b><br><b> MENSAJE: " . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
        ];
    }
  
    print_r(json_encode($response));

}, $entidad . "_ventas_externas_get_estadisticas_ventas_x_clientes");

// ================ REGISTRO DE CLIENTE DESDE VENTAS EXTERNAS ==================
$router->map('POST', "$entidad/registrar/cliente/", function(){
    global $INSTANCIA, $database, $USUARIO;
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    $id_cliente=0;
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $insert = [];

    $respuesta = $database->action(function($database) use ($data, &$id_cliente, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $insert)
    {
        //validar que se hayan recibido los datos
        if (!isset($data["nombre"]))
        {
            $codigo_error = "KXV-000008";
            $mensaje_error = "No se recibieron los datos necesarios para registrar el cliente";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        else
        {
            $insert["ID_INSTANCIA"] = $INSTANCIA;
            $insert["NOMBRE"] = $data["nombre"];
        }

        if (isset($data["telefono1"]) && $data["telefono1"] != "" && $data["telefono1"] != null)
        {
            $insert["TELEFONO_1"] = $data["telefono1"];

        }


        if (isset($data["email"]) && $data["email"] != "" && $data["email"] != null)
        {
            $insert["EMAIL"] = $data["email"];
        }

        if (!$insert["TELEFONO_1"] && !$insert["EMAIL"])
        {
            $codigo_error = "KXV-000009";
            $mensaje_error = "Debe ingresar al menos un dato de contacto (teléfono o email)";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        //Verificar si ya existe el cliente
        $existencia_cliente = $database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", 
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "AND" => [
                                                        "NOMBRE" => $data["nombre"],
                                                        "OR" => [
                                                            "AND #0" => [
                                                                "EMAIL[!]" => null,
                                                                "EMAIL" => $data["email"]
                                                            ],
                                                            "AND #1" => [
                                                                "TELEFONO_1[!]" => null,
                                                                "TELEFONO_1" => $data["telefono1"]
                                                            ],
                                                            "AND #2" => [
                                                                "TELEFONO_2[!]" => null,
                                                                "TELEFONO_2" => $data["telefono1"]
                                                            ]
                                                        ]
                                                    ]
                                                ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {

            $codigo_error = "BDV-000010 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if($existencia_cliente)
        {
            $codigo_error = "KXV-000010";
            $mensaje_error = "Ya existe un cliente con el mismo nombre y datos de contacto";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        else
        {
            $database->insert('TBL_KUBOTIX_COMERCIAL_CLIENTES', $insert);

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDV-000011 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $id_cliente = $database->id();
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Cliente registrado correctamente!";
        $response["message"] = "El cliente fue registrado correctamente.";
        $response["data"] = [
            "ID" => $id_cliente,
            "NOMBRE" => $data["nombre"],
            "TELEFONO_1" => $data["telefono1"],
            "EMAIL" => $data["email"]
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
                                    "RUTA_SERVICIO" => "POST::/registrar/cliente/",
                                    "UBICACION_ARCHIVO" => "kubotix/ventas.php",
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
                            "title" => "Error al crear el cliente",
                            "message" => "No se pudo crear el cliente debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al crear el cliente",
                            "message" => "No se pudo crear el cliente debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));                    
}, $entidad . "_registrar_cliente");


/* ********************************************************************************** */
/*************************** REPORTES PUNTO DE VENTA ******************************** */
/* ********************************************************************************** */
// ==================== GET REPORTE DE VENTAS DETALLADAS DEL PUNTO DE VENTA  BY ID =====================
$router->map('GET', "$entidad/excel/punto_venta/", function () {
    global $database, $INSTANCIA;

    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $proveedor = $_REQUEST["proveedor"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    
    
    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
        
        "ORDER" => ["TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID" => "DESC"]
    ];

    if ($cliente != 'null' && $cliente != "") {
        $where["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"] = $cliente;
    }
    if ($almacen != 'null' && $almacen != '') {
        $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $almacen;
    }
    if ($proveedor != 'null' && $proveedor != '') {
        $where["TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID"] = $proveedor;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") {
        $where["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) {
        $where["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }
    

    $respuesta = $database -> action(function ($database) use (&$datos_punto, &$codigo_error, &$mensaje_error, $INSTANCIA, $where)
    {
        $datos_punto = $database->select(
            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
            [
                "[>]TBL_KUBOTIX_POS_VENTAS_TICKETS" => ["ID_TICKET" => "ID"],
                "[>]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_POS_VENTAS_TICKETS.USUARIO_CREACION" => "ID"],
                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
                "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE" => "ID"],
                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"]
            ],
            [
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET(TICKET)",
                "TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO)",
                "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(SUCURSAL)",
                "CLIENTE" =>  Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE, '-- No aplica --')"),
                "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA(FECHA_MOVIENTO)",
                "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL(TOTAL_VENTA)",
                "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                "FOLIO_VOUCHER" =>  Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_POS_VENTAS_TICKETS.FOLIO_VOUCHER, '-- No aplica --')"),
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(PRODUCTO)",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(SKU_PRODUCTO)",
                "TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE(PROVEEDOR)",
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA",
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO",
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                //obtener el porcentaje de descuento
                "PORCENTAJE_DESCUENTO" => Medoo\Medoo::raw("TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PORCENTAJE_DESCUENTO / 100"),
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.MONTO_DESCUENTO",
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL"
            ],
            $where
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        //validar que se hayan obtenido datos
        if(count($datos_punto) == 0)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se encontraron datos en el reporte de venta.";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = ["response"=>"success", "title" => "¡Datos obtenidos correctamente!",
                    "data" => $datos_punto];
    }
    elseif ($codigo_error =="INT-001")
    {
        $response = ["response"=>"warning", "title" => "¡No se encontraron datos!",
                    "message"=>"No se encontraron datos en el reporte de venta. <br><strong> Contacte a su administrador o soporte. </strong>"];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No se pudieron obtener los datos!", 
                    "message"=>"Hubo un problema interno al intentar obtener los datos.\n Código de error: ".
                        $codigo_error." \nMensaje: ".$mensaje_error.
                        " \n<br><strong> Contacte a su administrador o soporte y envíe una captura del error. </strong>"];
    }

    print_r(json_encode($response));

}, $entidad . "get_detalle_punto_venta");

// ============== GET REPORTE PRODUCTOS POR CATEGORIA (GENERAR EL REPORTE DE EXCEL) =============================
$router->map('GET', "$entidad/excel/reporte_categoria/", function() {
    global $database, $INSTANCIA;
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $proveedor = $_REQUEST["proveedor"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    
    $where = [
        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
        "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0,
        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
    ];
    
    if ($cliente != 'null' && $cliente != "") 
    {
        $where["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"] = $cliente;
    } 
    
    if ($almacen != 'null' && $almacen != '') 
    {
        $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $almacen;
    }
    if ($proveedor != 'null' && $proveedor != '') 
    {
        $where["TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID"] = $proveedor;
    }
    if ($fecha_incial != 'null' && $fecha_incial != "") 
    {
        $where["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
    }
    if ($fecha_final != 'null' && $fecha_final != "" ) 
    {
        $where["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }
    
    $respuesta = $database -> action(function ($database) use (&$tickets_ventas_detalles, &$codigo_error, &$mensaje_error, $INSTANCIA, $where, &$venta_por_ticket)
    {
        $tickets_ventas_detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                [
                                                    "[>]TBL_KUBOTIX_POS_VENTAS_TICKETS" => ["ID_TICKET" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN " => ["TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"],
                                                    "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_COMPRAS_PROVEEDORES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET(TICKET)",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(PRODUCTO),",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.NOMBRE_LARGO_CATEGORIA(CATEGORIA)",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.ID(ID_CATEGORIA)",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL(TOTAL)",
                                                ],
                                                $where
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if(count($tickets_ventas_detalles) == 0 )
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se encontraron datos en el reporte de venta.";
            return false;
        }

        $venta_por_ticket = [];
        foreach ($tickets_ventas_detalles as $ticket)
        {
            $global_id_ticket = $ticket["TICKET"];
            if (!isset($venta_por_ticket[$global_id_ticket])) 
            {
                $venta_por_ticket[$global_id_ticket] = [
                    "TICKET" => $ticket["TICKET"],
                    "FECHA" => $ticket["FECHA"],
                    "TIPO_PAGO" => $ticket["TIPO_PAGO"],
                    "PRODUCTOS" => [],
                    "CATEGORIAS" => [],
                    "TOTAL_CANTIDAD" => 0,
                    "TOTAL_PRECIO" => 0,
                    "TOTAL_POR_CATEGORIA" => [],
                ];
            };

            $producto = [
                "PRODUCTO" => $ticket["PRODUCTO"],
                "CATEGORIA" => $ticket["CATEGORIA"],
                "PRECIO_UNITARIO" => $ticket["PRECIO_UNITARIO"],
                "CANTIDAD" => $ticket["CANTIDAD"],
                "TOTAL" => $ticket["TOTAL"],
            ];

            $venta_por_ticket[$global_id_ticket]["PRODUCTOS"][] = $producto;
            
            if (!in_array($ticket["CATEGORIA"], $venta_por_ticket[$global_id_ticket]["CATEGORIAS"])) {
                $venta_por_ticket[$global_id_ticket]["CATEGORIAS"][] = $ticket["CATEGORIA"];
            }
            $venta_por_ticket[$global_id_ticket]["TOTAL_CANTIDAD"] += $ticket["CANTIDAD"];
            $venta_por_ticket[$global_id_ticket]["TOTAL_PRECIO"] += $ticket["TOTAL"];
            //total por categoría y agregar al nuevo array
            if (!isset($venta_por_ticket[$global_id_ticket]["TOTAL_POR_CATEGORIA"][$ticket["CATEGORIA"]])) 
            {
                $venta_por_ticket[$global_id_ticket]["TOTAL_POR_CATEGORIA"][$ticket["CATEGORIA"]] = 0;
            }
            $venta_por_ticket[$global_id_ticket]["TOTAL_POR_CATEGORIA"][$ticket["CATEGORIA"]] += $ticket["TOTAL"];
        };
        return true;
    }, true);
    if($respuesta)
    {
        $response["response"] = "success";
        $response["title"] = "¡Datos obtenidos correctamente!";
        $response["data"] = $venta_por_ticket;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡No se pudieron obtener los datos!";
        $response["message"] = "Hubo un problema interno al intentar obtener los datos. Código de error: ".
                                $codigo_error." Mensaje: ".$mensaje_error.
                                " Contacte a su administrador o soporte y envíe una captura del error.";
    }
    print_r(json_encode($response));
}, $entidad . "get_detalle_categorias_punto_venta");


// ================ GET ALL CARACTERISTICAS VENTAS EXTERNAS ==================
$router->map( 'GET', "$entidad/all_caracteristicas/vetnas_externas/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $respuesta = $database->action (function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$caracteristicas)
    {
        $caracteristicas = $database->select("TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS",
                                                "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0",
                                                ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDV-000008 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Características de las ventas externas obtenidas correctamente!";
        $response["data"] = $caracteristicas;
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
                                    "RUTA_SERVICIO" => "GET::/all_caracteristicas/vetnas_externas/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
                            "title" => "Error al obtener las características",
                            "message" => "No se pudo obtener las características debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener las características",
                            "message" => "No se pudo obtener las características debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."get_all_caracteristicas");

// ================ BUSQUEDA DE USUARIOS USO DE VENTAS EXTERNAS ==================
$router->map('GET', "$entidad/buscar/clientes/ventas_externas/", function() {
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();
    $busqueda = urldecode($_REQUEST["b"]);
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    
    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data, &$busqueda)
    {
        if(!$busqueda)
        {
            $mensaje_error = "No se recibió un valor para buscar";
            $codigo_error = "SOP0001";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $data = $database->select("TBL_KUBOTIX_COMERCIAL_CLIENTES",                                
                                    [
                                        'TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE',
                                        'TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_1',
                                        'TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA',
                                        'TBL_KUBOTIX_COMERCIAL_CLIENTES.ID',
                                        'TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL',                                                                        
                                    ],
                                    [                                    
                                        'OR' => [
                                            'TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_1[~]' => $busqueda,
                                            'TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL[~]' => $busqueda,                                        
                                        ],
                                        'TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA' => $INSTANCIA,
                                        'TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO' => 0,
                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00001 | " . $error_info[1];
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
            "message" => "Búsqueda exitosa",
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
                                    "RUTA_SERVICIO" => "GET::/buscar/clientes/ventas_externas/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
                            "message" => "No se pudo obtener la información de clientes. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención del cliente",
                            "message" => "No se pudo obtener la información de clientes. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }
    print_r(json_encode($response));        
}, $entidad . "_buscar_usuarios");

// ==================== GET TABLA VENTAS EXTERNAS =====================
$router->map('GET', "$entidad/ventas_externas/estadisticas/recaudacion_y_tarifas/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $pagina = isset($_REQUEST["pagina"]) ? (int)$_REQUEST["pagina"] : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? (int)$_REQUEST["registros_pagina"] : null;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, $fecha_inicial, $fecha_final, $pagina, $registros_pagina)
    {
        $where = [
                    "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO[>=]" => $fecha_inicial . " 00:00:00",
                    "TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO[<=]" => $fecha_final . " 23:59:59",
                    "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO" => 0,
                    "TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO" => 0,
                    "GROUP" => ["TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO"],
                    "ORDER" => ["TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO" => "ASC"]
                ];

        if($pagina && $registros_pagina && $pagina != 'null' && $registros_pagina != 'null')
        {
            $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $data = $database->select(  "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS",
                                    [
                                        "[><]TBL_KUBOTIX_VENTAS_EXTERNAS" => ["ID_VENTAS" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO",
                                        "NUMERO_VENTAS" => Medoo\Medoo::raw("SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD)"),
                                        "RECAUDACION_VENTAS" => Medoo\Medoo::raw("SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRECIO_TOTAL)"),
                                        "TARIFA_PROMEDIO" => Medoo\Medoo::raw("SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRECIO_TOTAL) / SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD)")
                                    ],
                                    $where
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000019 | " . $error_info[1];
            $mensaje_error = "Error en la consulta " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "Datos obtenidos",
                        "message"=>"¡Se ha obtenido correctamente la información de las recaudaciones y tarifas!",
                        "data" => [
                            "data" => $data,
                            "total" => count($data)
                        ]
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/ventas_externas/estadisticas/recaudacion_y_tarifas/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al obtener las recaudaciones y tarifas!",
                            "message" => "No se pudo obtener la información de ventas externas. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de ventas externas",
                            "message" => "No se pudo obtener la información de ventas externas. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_ventas_externas_get_estadisticas_recaudacion_y_tarifas");

// ==================== GET CARACTERÍSTICAS DE VENTAS EXTERNAS =====================
$router->map('GET', "$entidad/ventas_externas/estadisticas/caracteristicas/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $caracteristicas = [];
    $caracteristicas_completas = [];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$caracteristicas, &$caracteristicas_completas)
    {
        $caracteristicas = $database->query("SELECT
                                                GROUP_CONCAT(DISTINCT CONCAT('`', CARACTERISTICA, '`')) AS CARACTERISTICAS
                                            FROM TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS
                                            WHERE
                                                TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ARCHIVADO = 0
        ")->fetch(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000020 | " . $error_info[1];
            $mensaje_error = "Error en la consulta " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $caracteristicas_completas = $database->query(" SELECT
                                                            GROUP_CONCAT(DISTINCT CARACTERISTICA) AS CARACTERISTICAS
                                                        FROM TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS
                                                        WHERE
                                                            TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ARCHIVADO = 0
        ")->fetch(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000021 | " . $error_info[1];
            $mensaje_error = "Error en la consulta " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "Características obtenidas",
                        "message" => "¡Se han obtenido correctamente las características!",
                        "data" => [
                            "caracteristicas" => $caracteristicas['CARACTERISTICAS'],
                            "caracteristicas_completas" => $caracteristicas_completas['CARACTERISTICAS']
                        ]
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/ventas_externas/estadisticas/caracteristicas/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al obtener las características!",
                            "message" => "No se pudo obtener la información de características. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                        "response" => "error",
                        "title" => "Error en la obtención de características",
                        "message" => "No se pudo obtener la información de características. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                    ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_ventas_externas_get_caracteristicas");

// ==================== GET DETALLES DE LAS CARACTERISTICAS =====================
$router->map('GET', "$entidad/ventas_externas/estadisticas/detalles_caracteristicas/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $caracteristica = $_REQUEST["caracteristica"];
    $caracteristica_original = str_replace('`', '', $caracteristica);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $caracteristica_original, &$codigo_error, &$mensaje_error, &$tipo_error, &$detalles)
    {
        $detalles = $database->query("  SELECT DISTINCT
                                            TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.CARACTERISTICA,
                                            TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.DETALLE
                                        FROM TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS
                                        INNER JOIN TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS
                                        ON TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID = TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_CARACTERISTICA
                                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA
                                        WHERE
                                            TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ARCHIVADO = 0
                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.CARACTERISTICA = " . $database->quote($caracteristica_original) . "
                                        ORDER BY TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.CARACTERISTICA
        ")->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000022 | " . $error_info[1];
            $mensaje_error = "Error en la consulta " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "Detalles de características obtenidos",
                        "message" => "¡Se han obtenido correctamente los detalles de las características!",
                        "data" => [
                            "data" => $detalles,
                        ]
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/ventas_externas/estadisticas/detalles_caracteristicas/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al obtener los detalles de las características!",
                            "message" => "No se pudo obtener la información de detalles de características. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de detalles de características",
                            "message" => "No se pudo obtener la información de detalles de características. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_ventas_externas_get_detalles_caracteristicas");

// ==================== GET ALL VENTAS POR HALLAZGOS =====================
$router->map('GET', "$entidad/ventas_externas/estadisticas/hallazgos/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $pagina = isset($_REQUEST["pagina"]) ? (int)$_REQUEST["pagina"] : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? (int)$_REQUEST["registros_pagina"] : null;
    $caracteristica = $_REQUEST["caracteristica"];
    $detalle = $_REQUEST["detalle"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $ventas_hallazgos = [];
    $total_registros = 0;

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $fecha_inicial, $fecha_final, $pagina, $registros_pagina, $caracteristica, $detalle, &$codigo_error, &$mensaje_error, &$tipo_error, &$ventas_hallazgos, &$total_registros)
    {
        $consulta = "SELECT
                        GROUP_CONCAT(DISTINCT CONCAT('`', CARACTERISTICA, '`')) AS CARACTERISTICAS,
                        GROUP_CONCAT(DISTINCT CONCAT(
                            'MAX(CASE WHEN CARACTERISTICA = ''',
                            CARACTERISTICA,
                            ''' THEN DETALLE END) AS `', CARACTERISTICA, '`'
                        )) AS QUERY
                    FROM TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS
                    WHERE
                        ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                        AND ARCHIVADO = 0
        ";

        $resultado = $database->query($consulta)->fetch(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000023 | " . $error_info[1];
            $mensaje_error = "Error en la consulta " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$resultado)
        {
            $codigo_error = "KXV-000013";
            $mensaje_error = "No se pudieron obtener las características.";
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $caracteristicas_str = $resultado['CARACTERISTICAS'];
        $caracteristicas_dinamicas_str = $resultado['QUERY'];

        $where = "
                    TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                    AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO >= " . $database->quote($fecha_inicial . " 00:00:00") . "
                    AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO <= " . $database->quote($fecha_final . " 23:59:59") . "
                    AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO = 0
                    AND TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO = 0
                ";

        $limit = $registros_pagina ? "LIMIT " . (($pagina - 1) * $registros_pagina) . ", $registros_pagina" : "";
        $teniendo = "";

        if($caracteristica && $detalle !== 'null')
        {
            $teniendo = "HAVING $caracteristica = " . $database->quote($detalle);
        }
        elseif($caracteristica !== 'null' && $detalle === 'null')
        {
            $teniendo = "HAVING $caracteristica IS NOT NULL";
        }

        $ventas_hallazgos_query = " SELECT
                                        ID_DETALLE_VENTA,
                                        PRODUCTO,
                                        CANTIDAD AS NUMERO_VENTAS,
                                        PRECIO_TOTAL AS RECAUDACION_VENTAS,
                                        $caracteristicas_str
                                    FROM
                                    (
                                        SELECT
                                            TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID AS ID_DETALLE_VENTA,
                                            TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO,
                                            TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD,
                                            TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRECIO_TOTAL,
                                            $caracteristicas_dinamicas_str
                                        FROM TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS
                                        INNER JOIN TBL_KUBOTIX_VENTAS_EXTERNAS
                                            ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS = TBL_KUBOTIX_VENTAS_EXTERNAS.ID
                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                                        LEFT JOIN TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS
                                            ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID = TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_VENTA_EXTERNA
                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ARCHIVADO = 0
                                        LEFT JOIN TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS
                                            ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_CARACTERISTICA = TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID
                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA
                                            AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ARCHIVADO = 0
                                        WHERE
                                            $where
                                        GROUP BY ID_DETALLE_VENTA, PRODUCTO, CANTIDAD, PRECIO_TOTAL
                                            $teniendo
                                    ) AS TABLA_VENTAS_CARACTERISTICAS
                                    $limit
        ";

        $ventas_hallazgos = $database->query($ventas_hallazgos_query)->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000024 | " . $error_info[1];
            $mensaje_error = "Error en la consulta " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $total_registros_query = "SELECT COUNT(*) AS TOTAL
                                    FROM (
                                        SELECT
                                            ID_DETALLE_VENTA, PRODUCTO, CANTIDAD, PRECIO_TOTAL,
                                            $caracteristicas_dinamicas_str
                                        FROM (
                                            SELECT
                                                TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID AS ID_DETALLE_VENTA,
                                                TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO,
                                                TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD,
                                                TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRECIO_TOTAL,
                                                TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.CARACTERISTICA,
                                                TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.DETALLE
                                            FROM TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS
                                            INNER JOIN TBL_KUBOTIX_VENTAS_EXTERNAS
                                                ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS = TBL_KUBOTIX_VENTAS_EXTERNAS.ID
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                                            LEFT JOIN TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS
                                                ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID = TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_VENTA_EXTERNA
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ARCHIVADO = 0
                                            LEFT JOIN TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS
                                                ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_CARACTERISTICA = TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA
                                                AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ARCHIVADO = 0
                                            WHERE
                                                $where
                                        ) AS TABLA_GENERAL_VENTAS
                                        GROUP BY ID_DETALLE_VENTA, PRODUCTO, CANTIDAD, PRECIO_TOTAL
                                    ) AS TABLA_VENTAS_CARACTERISTICAS
        ";

        if($caracteristica && $detalle !== 'null')
        {
            $total_registros_query .= " WHERE $caracteristica = " . $database->quote($detalle);
        }
        elseif($caracteristica !== 'null' && $detalle === 'null')
        {
            $total_registros_query .= " WHERE $caracteristica IS NOT NULL";
        }

        $total_registros = $database->query($total_registros_query)->fetch(PDO::FETCH_ASSOC)['TOTAL'];

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000025 | " . $error_info[1];
            $mensaje_error = "Error en la consulta " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "data" => [
                            "data" => $ventas_hallazgos,
                            "total" => $total_registros
                        ]
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/ventas_externas/estadisticas/hallazgos/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al obtener los hallazgos de ventas!",
                            "message" => "No se pudo obtener la información de hallazgos de ventas. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de hallazgos de ventas",
                            "message" => "No se pudo obtener la información de hallazgos de ventas. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_ventas_externas_get_hallazgos");

// ==================== GET GRAFICA DE AREA =====================
$router->map('GET', "$entidad/ventas_externas/estadisticas/grafica_de_area/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $caracteristica = $_REQUEST["caracteristica"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $caracteristica_original = str_replace('`', '', $caracteristica);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $area = [];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$area, $fecha_inicial, $fecha_final, $caracteristica_original, $caracteristica)
    {
        $query = "  SELECT
                        TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.DETALLE AS " . $database->quote($caracteristica) . ",
                        TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO,
                        SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD) AS NUMERO_VENTAS
                    FROM TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS
                    INNER JOIN TBL_KUBOTIX_VENTAS_EXTERNAS
                        ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS = TBL_KUBOTIX_VENTAS_EXTERNAS.ID
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                    LEFT JOIN TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS
                        ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID = TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_VENTA_EXTERNA
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ARCHIVADO = 0
                    LEFT JOIN TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS
                        ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_CARACTERISTICA = TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ARCHIVADO = 0
                    WHERE
                        TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO >= " . $database->quote($fecha_inicial) . "
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO <= " . $database->quote($fecha_final) . "
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO = 0
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO = 0
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.CARACTERISTICA = " . $database->quote($caracteristica_original) . "
                    GROUP BY TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.DETALLE, TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO
                    ORDER BY TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.DETALLE, TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO;
        ";

        $area = $database->query($query)->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000026 | " . $error_info[1];
            $mensaje_error = "Error en la consulta " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$area)
        {
            $codigo_error = "KXV-000014";
            $mensaje_error = "No se encontraron los datos para la grafica de área.";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "Datos de la gráfica de área obtenidos",
                        "message" => "¡Se han obtenido correctamente los datos de la gráfica de área!",
                        "data" => [
                            "data" => $area
                        ]
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/ventas_externas/estadisticas/grafica_de_area/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al obtener los datos de la gráfica de área!",
                            "message" => "No se pudo obtener la información de la gráfica de área. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de los datos de la gráfica de área",
                            "message" => "No se pudo obtener la información de la gráfica de área. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_ventas_externas_get_grafica_de_area");

// ==================== GET GRAFICA DE PASTEL =====================
$router->map('GET', "$entidad/ventas_externas/estadisticas/grafica_de_pastel/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $caracteristica = $_REQUEST["caracteristica"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $caracteristica_original = str_replace('`', '', $caracteristica);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $pastel = [];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $caracteristica_original, $fecha_inicial, $fecha_final, &$codigo_error, &$mensaje_error, &$tipo_error, &$pastel, $caracteristica)
    {
        $query = "  SELECT
                        TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.DETALLE AS " . $database->quote($caracteristica) . ",
                        SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD) AS NUMERO_VENTAS
                    FROM TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS
                    INNER JOIN TBL_KUBOTIX_VENTAS_EXTERNAS
                        ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_VENTAS = TBL_KUBOTIX_VENTAS_EXTERNAS.ID
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                    LEFT JOIN TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS
                        ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID = TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_VENTA_EXTERNA
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ARCHIVADO = 0
                    LEFT JOIN TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS
                        ON TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.ID_CARACTERISTICA = TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ID_INSTANCIA
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.ARCHIVADO = 0
                    WHERE
                        TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO >= " . $database->quote($fecha_inicial) . "
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO <= " . $database->quote($fecha_final) . "
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.ARCHIVADO = 0
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO = 0
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS.CARACTERISTICA = " . $database->quote($caracteristica_original) . "
                    GROUP BY TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLES_CARACTERISTICAS.DETALLE
                    ORDER BY NUMERO_VENTAS DESC;
        ";

        $pastel = $database->query($query)->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000027| " . $error_info[1];
            $mensaje_error = "Error en la consulta " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$pastel)
        {
            $codigo_error = "KXV-000015";
            $mensaje_error = "No se encontraron datos para la gráfica de pastel.";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "Datos de la gráfica de pastel obtenidos",
                        "message" => "¡Se han obtenido correctamente los datos de la gráfica de pastel!",
                        "data" => [
                            "data" => $pastel
                        ]
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/ventas_externas/estadisticas/grafica_de_pastel/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al obtener los datos de la gráfica de pastel!",
                            "message" => "No se pudo obtener la información de la gráfica de pastel. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de los datos de la gráfica de pastel",
                            "message" => "No se pudo obtener la información de la gráfica de pastel. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_ventas_externas_get_grafica_de_pastel");

// ==================== GET DETALLES VARIABLES DE LA INSTANCIA =====================
$router->map('GET', "$entidad/ventas_externas/estadisticas/variables/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$caracteristicas, &$variables)
    {
        $caracteristicas = $database->query("   SELECT
                                                    ID,
                                                    CARACTERISTICA
                                                FROM
                                                    TBL_KUBOTIX_VENTAS_EXTERNAS_CARATERISTICAS
                                                WHERE
                                                    ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    AND ARCHIVADO = 0
        ")->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000028 | " . $error_info[1];
            $mensaje_error = "Error en la consulta de características " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $variables = $database->query("SELECT
                                            TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA,
                                            TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.CLAVE,
                                            TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR
                                        FROM
                                            TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA
                                        INNER JOIN TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES
                                            ON TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ID = TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.CLAVE
                                        WHERE
                                            TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                            AND TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE = 'VNT_GRAFICOS_CARACTERISTICAS'
        ")->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDV-000029 | " . $error_info[1];
            $mensaje_error = "Error en la consulta de variables de instancia" . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$caracteristicas || !$variables)
        {
            $codigo_error = "KXV-000016";
            $mensaje_error = "No se encontraron detalles para la característica o las variables especificadas.";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "Detalles de variables y características obtenidos",
                        "message" => "¡Se han obtenido correctamente los detalles de variables y características!",
                        "data" => [
                            "data" => $variables,
                            "caracteristicas" => $caracteristicas
                        ]
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/ventas_externas/estadisticas/variables/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al obtener los detalles de las características y variables!",
                            "message" => "No se pudo obtener la información de características y variables. <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de las características y variables",
                            "message" => "No se pudo obtener la información de características y variables. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_ventas_externas_get_variables");

// ==================== GET PERMISOS VENTAS PUNTO DE VENTA =====================
$router->map('GET', "$entidad/permisos_ventas/punto_venta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_usuario = $_REQUEST["ID_VENDEDOR"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$permisos, $id_usuario, &$usuario_info)
    {
        $permisos = $database->select("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                        [
                                            "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_SUCURSAL" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_SUCURSAL (ID_ALMACEN)",
                                            "PERMISO_DESCUENTO" => Medoo\Medoo::raw("IF(TBL_KUBOTIX_POS_ALMACEN_USUARIO.PERMITIR_DESCUENTOS = 1, '1', '')"),
                                            // "TBL_KUBOTIX_POS_ALMACEN_USUARIO.PERMITIR_DESCUENTOS (PERMISO_DESCUENTO)",
                                            "TBL_KUBOTIX_POS_ALMACEN_USUARIO.DESCUENTO_MAXIMO (DESCUENTO)",
                                            "PERMISO_CORTE_CAJA" => Medoo\Medoo::raw("IF(TBL_KUBOTIX_POS_ALMACEN_USUARIO.PERMISO_CAJA = 1, '1', '')"),
                                            // "TBL_KUBOTIX_POS_ALMACEN_USUARIO.PERMISO_CAJA (PERMISO_CORTE_CAJA)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (NOMBRE)",
                                            "OPERACION" => Medoo\Medoo::raw("''"),
                                            "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO"
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_VENDEDOR" => $id_usuario,
                                            "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO" => 0,
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO" => 0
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

        $usuario_info = $database->get("TBL_SUPERADMIN_USUARIOS",
                                                [
                                                    "TBL_SUPERADMIN_USUARIOS.ID",
                                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                                ],
                                                [
                                                    "TBL_SUPERADMIN_USUARIOS.ID" => $id_usuario,
                                                    "TBL_SUPERADMIN_USUARIOS.ACTIVO" => 1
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

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => [
                            "PERMISOS" => $permisos,
                            "USUARIO" => $usuario_info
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
                                    "RUTA_SERVICIO" => "GET::/obtener_objeto/",
                                    "UBICACION_ARCHIVO" => "nombre_archivo.php",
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
}, $entidad."get_permisos_ventas_punto_venta");

// ==================== INSERT/UPDATE PERMISOS VENTAS PUNTO DE VENTA =====================
$router->map('POST', "$entidad/insert_update/permiso_punto_venta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_vendedor = $_REQUEST["ID_VENDEDOR"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_vendedor, $insert_objeto)
    {
        foreach ($insert_objeto as $key => $value)
        {
            //validamos si el campo ya existe
            $permisos_existente = $database->select("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                                "*",
                                                [
                                                    "ID_VENDEDOR" => $id_vendedor,
                                                    "ID_SUCURSAL" => $value["ID_ALMACEN"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0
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

            if($permisos_existente)
            {
                //validamos si existe mas de un permiso para el mismo vendedor y almacen
                if(count($permisos_existente) > 1)
                {
                    //Archivamos los permisos restantes
                    $database->update("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                                    [
                                                        "ARCHIVADO" => 1
                                                    ],
                                                    [
                                                        "ID_VENDEDOR" => $id_vendedor,
                                                        "ID_SUCURSAL" => $value["ID_ALMACEN"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
                    );
    
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BD-000000002 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($value["OPERACION"] == "editar" || $value["OPERACION"] == "insertar")
                    {
                        //Insertamos el nuevo permiso
                        $database->insert("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                                            [
                                                                "ID_VENDEDOR" => $id_vendedor,
                                                                "ID_SUCURSAL" => $value["ID_ALMACEN"],
                                                                "PERMITIR_DESCUENTOS" => $value["PERMISO_DESCUENTO"],
                                                                "DESCUENTO_MAXIMO" => $value["DESCUENTO"],
                                                                "PERMISO_CAJA" => $value["PERMISO_CORTE_CAJA"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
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
                    }                    
                }
                else
                {
                    if($value["OPERACION"] == "editar")
                    {
                        $database->update("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                                            [
                                                                "PERMITIR_DESCUENTOS" => $value["PERMISO_DESCUENTO"],
                                                                "DESCUENTO_MAXIMO" => $value["DESCUENTO"],
                                                                "PERMISO_CAJA" => $value["PERMISO_CORTE_CAJA"]
                                                            ],
                                                            [
                                                                "ID_VENDEDOR" => $id_vendedor,
                                                                "ID_SUCURSAL" => $value["ID_ALMACEN"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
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
                    }
                    else if($value["OPERACION"] == "eliminar")
                    {
                        $database->update("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                                            [
                                                                "ARCHIVADO" => 1
                                                            ],
                                                            [
                                                                "ID_VENDEDOR" => $id_vendedor,
                                                                "ID_SUCURSAL" => $value["ID_ALMACEN"],
                                                                "ID_INSTANCIA" => $INSTANCIA,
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
                    }
                }
            }
            else if($value["OPERACION"] == "insertar")
            {
                //Insertamos el nuevo permiso
                $database->insert("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                                    [
                                                        "ID_VENDEDOR" => $id_vendedor,
                                                        "ID_SUCURSAL" => $value["ID_ALMACEN"],
                                                        "PERMITIR_DESCUENTOS" => $value["PERMISO_DESCUENTO"],
                                                        "DESCUENTO_MAXIMO" => $value["DESCUENTO"],
                                                        "PERMISO_CAJA" => $value["PERMISO_CORTE_CAJA"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000006 | ".$error_info[1];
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
                        "response" => "success",
                        "title" => "¡Datos actualizados correctamente!",
                        "message" => "Se han actualizado los datos correctamente",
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
                                    "RUTA_SERVICIO" => "POST::/insert_update/permiso_punto_venta/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
}, $entidad."put_insert_update_permiso_punto_venta");



// ==================== GET VALIDAR SI HAY INSUMOS FALTANTES =====================

$router->map('GET', "$entidad/orden_venta/validar_insumo/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_producto_compuesto = $_REQUEST["id_producto_compuesto"];
    $cantidad_solicitada = floatval($_REQUEST["cantidad_solicitada"]);
    $id_almacen = $_REQUEST["id_almacen"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_producto_compuesto, $cantidad_solicitada, $id_almacen, &$insumos_faltantes)
    {
        $insumos = $database->has("TBL_KUBOTIX_PRODUCTOS_COMPOSICION",
                                        [
                                            "ID_PRODUCTO_COMPUESTO" => $id_producto_compuesto,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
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
        $insumos_faltantes = $database->query("SELECT 
                                                CASE 
                                                    WHEN EXISTS (
                                                        SELECT 1
                                                        FROM TBL_KUBOTIX_PRODUCTOS_COMPOSICION
                                                        LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN 
                                                            ON TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_INSUMO = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($id_almacen) . "
                                                        WHERE 
                                                            TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_COMPUESTO = " . $database->quote($id_producto_compuesto) . "
                                                            AND TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_INSTANCIA = " . $INSTANCIA . "
                                                            AND TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ARCHIVADO = 0
                                                            AND (TBL_KUBOTIX_PRODUCTOS_COMPOSICION.CANTIDAD_NECESARIA * " . $database->quote($cantidad_solicitada) . ") > IFNULL(TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS, 0)
                                                    )
                                                    THEN 1
                                                    ELSE 0
                                                END AS INSUMO_FALTANTE;"
        )->fetch(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$insumos && $insumos_faltantes['INSUMO_FALTANTE'] == "0")
        {
            $insumos_faltantes['INSUMO_FALTANTE'] = "2";
        }
        

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $insumos_faltantes['INSUMO_FALTANTE']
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
                                    "RUTA_SERVICIO" => "GET::/orde_venta/producto_compuesto/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
}, $entidad."_GET_orde_venta_producto_compuesto");


$router->map('GET', "$entidad/orden_venta/detalle_insumos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_producto_compuesto = $_REQUEST["id_producto_compuesto"];
    $cantidad_solicitada = floatval($_REQUEST["cantidad_solicitada"]);
    $id_almacen = $_REQUEST["id_almacen"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$producto, $id_producto_compuesto, $cantidad_solicitada, $id_almacen)
    {
        $producto = $database->query("SELECT 
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID AS ID_PRODUCTO,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                        TBL_KUBOTIX_PRODUCTOS_COMPOSICION.UNIDAD_MEDIDA,
                                        TBL_KUBOTIX_PRODUCTOS_COMPOSICION.CANTIDAD_NECESARIA AS CANTIDAD_POR_UNIDAD,
                                        TBL_KUBOTIX_PRODUCTOS_COMPOSICION.CANTIDAD_NECESARIA * " . $database->quote($cantidad_solicitada) . " AS CANTIDAD_POR_SOLICITAR,
                                        CASE 
                                            WHEN (COALESCE(TBL_KUBOTIX_PRODUCTOS_COMPOSICION.CANTIDAD_NECESARIA,0) * " . $database->quote($cantidad_solicitada) . ") - COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS,0) < 0 
                                            THEN 0 
                                            ELSE (COALESCE(TBL_KUBOTIX_PRODUCTOS_COMPOSICION.CANTIDAD_NECESARIA,0) * " . $database->quote($cantidad_solicitada) . ") - COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS,0) 
                                        END AS FALTANTE,
                                        COALESCE(TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS, 0) AS EXISTENCIAS
                                    FROM 
                                        TBL_KUBOTIX_PRODUCTOS_COMPOSICION
                                    INNER JOIN 
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                        ON TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_INSUMO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                    LEFT JOIN 
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN 
                                        ON TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_INSUMO = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($id_almacen) . "
                                    WHERE 
                                        TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_COMPUESTO = " . $database->quote($id_producto_compuesto) . "
                                        AND TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_INSTANCIA = " . $INSTANCIA . "
                                        AND TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ARCHIVADO = 0;"
        )->fetchAll(PDO::FETCH_ASSOC);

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
                        "data" => $producto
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
                                    "RUTA_SERVICIO" => "GET::/orde_venta/producto_compuesto/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
}, $entidad."get_orden_venta_detalle_insumos");


// ==================== GET INSUMOS GENERALES =====================
$router->map('POST', "$entidad/orden_venta/insumos_generales/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_almacen = $_REQUEST["id_almacen"];
    $productos = file_get_contents('php://input');
    $productos = json_decode($productos, true);
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insumos, $productos, $id_almacen)
    {
        //construir la consulta union all dimamico
        $selects = [];
        foreach($productos as $producto)
        {
            if( intval($producto["CANTIDAD_A_SOLICITAR"]) > 0 && intval($producto["ES_COMPUESTO"]) == 1 && $producto["USO"] == "COMERCIAL")
            {
                $selects[] = "SELECT " . $database->quote($producto["ID"]) . " AS ID_PRODUCTO_COMPUESTO, " . $database->quote($producto["CANTIDAD_A_SOLICITAR"]) . " AS CANTIDAD_SOLICITADA";
            }
        }
        $query = implode("\nUNION ALL\n", $selects);

        $insumos = $database->query("SELECT 
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID AS ID_PRODUCTO,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                        TBL_KUBOTIX_PRODUCTOS_COMPOSICION.UNIDAD_MEDIDA,

                                        SUM(TBL_KUBOTIX_PRODUCTOS_COMPOSICION.CANTIDAD_NECESARIA * PRODUCTOS_SOLICITADOS.CANTIDAD_SOLICITADA) AS CANTIDAD_TOTAL_SOLICITADA,

                                        COALESCE(EXISTENCIAS_TOTALES.EN_TOTAL, 0) AS EXISTENCIAS_TOTALES,

                                        CASE 
                                            WHEN SUM(TBL_KUBOTIX_PRODUCTOS_COMPOSICION.CANTIDAD_NECESARIA * PRODUCTOS_SOLICITADOS.CANTIDAD_SOLICITADA) - COALESCE(EXISTENCIAS_TOTALES.EN_TOTAL, 0) < 0
                                            THEN 0
                                            ELSE SUM(TBL_KUBOTIX_PRODUCTOS_COMPOSICION.CANTIDAD_NECESARIA * PRODUCTOS_SOLICITADOS.CANTIDAD_SOLICITADA) - COALESCE(EXISTENCIAS_TOTALES.EN_TOTAL, 0)
                                        END AS CANTIDAD_FALTANTE_TOTAL

                                    FROM 
                                    (
                                        ".$query."
                                    ) AS PRODUCTOS_SOLICITADOS

                                    INNER JOIN TBL_KUBOTIX_PRODUCTOS_COMPOSICION 
                                        ON PRODUCTOS_SOLICITADOS.ID_PRODUCTO_COMPUESTO = TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_COMPUESTO

                                    INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS 
                                        ON TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_INSUMO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID

                                    LEFT JOIN (
                                        SELECT ID_PRODUCTO, SUM(EXISTENCIAS) AS EN_TOTAL
                                        FROM TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN
                                        WHERE ID_ALMACEN = " . $database->quote($id_almacen) . "
                                        AND ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                        AND ARCHIVADO = 0
                                        GROUP BY ID_PRODUCTO
                                    ) AS EXISTENCIAS_TOTALES 
                                        ON TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_PRODUCTO_INSUMO = EXISTENCIAS_TOTALES.ID_PRODUCTO

                                    WHERE 
                                        TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                        AND TBL_KUBOTIX_PRODUCTOS_COMPOSICION.ARCHIVADO = 0

                                    GROUP BY 
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID, 
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO, 
                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU, 
                                        TBL_KUBOTIX_PRODUCTOS_COMPOSICION.UNIDAD_MEDIDA, 
                                        EXISTENCIAS_TOTALES.EN_TOTAL;"
        )->fetchAll(PDO::FETCH_ASSOC);

        // echo $database->last();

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
                        "data" => $insumos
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
                                    "RUTA_SERVICIO" => "GET::/orden_venta/insumos_generales/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
}, $entidad."post_orden_venta_insumos_generales");


// ==================== GET INSUMOS POR ALMACEN =====================
$router->map('GET', "$entidad/orden_venta/insumos_por_almacen/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_producto = $_REQUEST["id_producto"];
    $id_almacen = $_REQUEST["id_almacen"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insumos_almacen, $id_producto, $id_almacen) 
    {
        $insumos_almacen = $database->select("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                [
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID (ID_PRODUCTO_ALMACEN)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                    "CANTIDAD_TRANSFERIR" => Medoo\Medoo::raw("'0'")
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $id_producto,
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN[!]" => $id_almacen,
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0,
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO" => 0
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
                        "data" => $insumos_almacen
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
                                    "RUTA_SERVICIO" => "GET::/obtener_objeto/",
                                    "UBICACION_ARCHIVO" => "nombre_archivo.php",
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
}, $entidad."_get_orden_venta_insumos_por_almacen");


// ==================== POST TRANSFERIR INSUMOS =====================
$router->map('POST', "$entidad/orden_venta/transferir_insumos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_almacen = $_REQUEST["id_almacen"];
    $cantidad_faltante = $_REQUEST["cantidad_faltante"];
    $productos = file_get_contents('php://input');
    $productos = json_decode($productos, true);
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, $productos, $id_almacen, $cantidad_faltante)
    {
        //validar que la cantidad a transferir no sea mayor a la existencia
        $sum_cantidad_transferir = 0;
        foreach($productos as $producto)
        {
            if(intval($producto["CANTIDAD_TRANSFERIR"]) > 0)
            {
                $existencias = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                "EXISTENCIAS",
                                                [
                                                    "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                    "ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0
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

                $producto_almacen_destino = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                [
                                                    "ID",
                                                    "EXISTENCIAS"
                                                ],
                                                [
                                                    "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                    "ID_ALMACEN" => $id_almacen,
                                                    "ID_INSTANCIA" => $INSTANCIA,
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

                if(!$producto_almacen_destino)
                {
                    //crear el producto en el almacen destino
                    $database->insert("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                            "ID_ALMACEN" => $id_almacen,
                                            "EXISTENCIAS" => 0,
                                            "ARCHIVADO" => 0
                                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BD-000000006 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $producto_almacen_destino = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                [
                                                    "ID",
                                                    "EXISTENCIAS"
                                                ],
                                                [
                                                    "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                    "ID_ALMACEN" => $id_almacen,
                                                    "ID_INSTANCIA" => $INSTANCIA,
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
                }
    
                if($existencias < $producto["CANTIDAD_TRANSFERIR"])
                {
                    $codigo_error = "KXV-000017";
                    $mensaje_error = "La cantidad a transferir no puede ser mayor a la existencia en el almacen";
                    $tipo_error = "VALIDACION DATA OBTENIDA";
                    return false;
                }
    
                $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                        [
                                            "EXISTENCIAS[-]" => $producto["CANTIDAD_TRANSFERIR"],
                                        ],
                                        [
                                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                            "ID_ALMACEN" => $producto["ID_ALMACEN"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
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
    
                $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                        [
                                            "EXISTENCIAS[+]" => $producto["CANTIDAD_TRANSFERIR"],
                                        ],
                                        [
                                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                            "ID_ALMACEN" => $id_almacen,
                                            "ID_INSTANCIA" => $INSTANCIA,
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
    
                $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO_ALMACEN" => $producto_almacen_destino["ID"],
                                        "TIPO_MOVIMIENTO" => "ENTRADA",
                                        "EXISTENCIA_ANTERIOR" => $producto_almacen_destino["EXISTENCIAS"],
                                        "EXISTENCIA_NUEVA" => $producto_almacen_destino["EXISTENCIAS"] + $producto["CANTIDAD_TRANSFERIR"],
                                        "CANTIDAD" => intval($producto["CANTIDAD_TRANSFERIR"]),
                                        "DESDE" => $producto["ID_ALMACEN"],
                                        "HACIA" => $id_almacen,
                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                        "RESUMEN" => "Transferencia de insumos",
                                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw("NOW()"),
                                        "USUARIO_CREACION" => $USUARIO,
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
    
                //registrar en la bitacora de movimientos
                $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO_ALMACEN" => $producto["ID_PRODUCTO_ALMACEN"],
                                        "TIPO_MOVIMIENTO" => "SALIDA",
                                        "EXISTENCIA_ANTERIOR" => $existencias,
                                        "EXISTENCIA_NUEVA" => $existencias - $producto["CANTIDAD_TRANSFERIR"],
                                        "CANTIDAD" => $producto["CANTIDAD_TRANSFERIR"],
                                        "DESDE" => $producto["ID_ALMACEN"],
                                        "HACIA" => $id_almacen,
                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                        "RESUMEN" => "Transferencia de insumos",
                                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw("NOW()"),
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
                );

    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000002 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                
    
                $sum_cantidad_transferir += intval($producto["CANTIDAD_TRANSFERIR"]);
            }
        }

        if(intval($sum_cantidad_transferir) > intval($cantidad_faltante))
        {
            $codigo_error = "KXV-000018";
            $mensaje_error = "La cantidad a transferir no puede ser mayor a la cantidad faltante";
            $tipo_error = "VALIDACION DATA OBTENIDA";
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
                                    "RUTA_SERVICIO" => "POST::/orden_venta/transferir_insumos/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
}, $entidad."post_orden_venta_transferir_insumos");


// ==================== POST TRANSFERIR INSUMOS =====================
$router->map('GET', "$entidad/pos/ticket/productos/datos_facturacion_faltantes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_ticket = $_REQUEST["id_ticket"];
    $data = [];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$id_ticket, &$data)
    {
        $productos_sin_datos_fiscales = [];
        $productos_sin_impuestos = [];
        $productos_ticket = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                [
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_DETALLE_TICKET)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(ID_PRODUCTO_SERVICIO_PRODUCTO)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(ID_UNIDAD_MEDIDA_PRODUCTO)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO(ID_OBJETO_IMPUESTO_PRODUCTO)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_SERVICIO(ID_PRODUCTO_SERVICIO_TICKET)",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_UNIDAD_MEDIDA(ID_UNIDAD_MEDIDA_TICKET)",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_OBJETO_IMPUESTO(ID_OBJETO_IMPUESTO_TICKET)",
                                                    "ID_PRODUCTO_SERVICIO" => Medoo\Medoo::raw("NULL"),
                                                    "ID_UNIDAD_MEDIDA" => Medoo\Medoo::raw("NULL"),
                                                    "ID_OBJETO_IMPUESTO" => Medoo\Medoo::raw("NULL"),
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $id_ticket,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000006001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($productos_ticket as $key => $producto)
        {
            $no_tiene_datos_fiscales = false;
            $temporal_producto = (array) $productos_ticket[$key];
            if(!$producto["ID_PRODUCTO_SERVICIO_TICKET"] || !$producto["ID_UNIDAD_MEDIDA_TICKET"] || !$producto["ID_OBJETO_IMPUESTO_TICKET"])
            {
                if(!$producto["ID_PRODUCTO_SERVICIO_PRODUCTO"] || !$producto["ID_UNIDAD_MEDIDA_PRODUCTO"] || !$producto["ID_OBJETO_IMPUESTO_PRODUCTO"])
                {
                    $temporal_producto["FISCALES"] = "EMPTY";
                    $no_tiene_datos_fiscales = true;
                }
                else
                {
                    $temporal_producto["ID_PRODUCTO_SERVICIO"] = $producto["ID_PRODUCTO_SERVICIO_PRODUCTO"];
                    $temporal_producto["ID_UNIDAD_MEDIDA"] = $producto["ID_UNIDAD_MEDIDA_PRODUCTO"];
                    $temporal_producto["ID_OBJETO_IMPUESTO"] = $producto["ID_OBJETO_IMPUESTO_PRODUCTO"];
                    $temporal_producto["FISCALES"] = "CATALOGO_MASTER";
                    $no_tiene_datos_fiscales = true;
                }
            }
            unset($temporal_producto["ID_PRODUCTO_SERVICIO_PRODUCTO"]);
            unset($temporal_producto["ID_UNIDAD_MEDIDA_PRODUCTO"]);
            unset($temporal_producto["ID_OBJETO_IMPUESTO_PRODUCTO"]);
            unset($temporal_producto["ID_PRODUCTO_SERVICIO_TICKET"]);
            unset($temporal_producto["ID_UNIDAD_MEDIDA_TICKET"]);
            unset($temporal_producto["ID_OBJETO_IMPUESTO_TICKET"]);
            if($no_tiene_datos_fiscales)
                $productos_sin_datos_fiscales[] = (object) $temporal_producto;


            $producto_impuestos_venta = $database->get("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS", "*",
                                                        [
                                                            "ID_TICKET_DETALLE" => $producto["ID_DETALLE_TICKET"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BD-000006002 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$producto_impuestos_venta)
            {
                $producto_impuestos_almacen = $database->get("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO", 
                                                                [
                                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS" => ["CLAVE_IMPUESTO" => "CLAVE"],
                                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA" => ["TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA" => "CLAVE"]
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.CLAVE (CLAVE_IMPUESTO)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA (CLAVE_TASA_CUOTA)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.TIPO_FACTOR",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.FACTOR",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MAXIMO",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MINIMO"
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO" => 0
                                                                ]
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000006003 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if($producto_impuestos_almacen)
                {
                    $temporal_producto["FISCALES"] = "CATALOGO_MASTER";
                    //si no tiene impuestos asignados, se asigna el impuesto del almacen
                    $temporal_producto["CLAVE_IMPUESTO"] = [
                        "IMPUESTO" => $producto_impuestos_almacen["IMPUESTO"],
                        "CLAVE_IMPUESTO" => $producto_impuestos_almacen["CLAVE_IMPUESTO"],
                        "CLAVE_TASA_CUOTA" => $producto_impuestos_almacen["CLAVE_TASA_CUOTA"]
                    ];
    
                    //si no tiene impuestos asignados, se asigna el tipo de factor del almacen
                    $temporal_producto["TIPO_FACTOR"] = $producto_impuestos_almacen["TIPO_FACTOR"];
    
                    //si no tiene impuestos asignados, se asigna el factor del almacen
                    $temporal_producto["VALOR_ASIGNADO_IMPUESTO"] = [
                        "CLAVE" => $producto_impuestos_almacen["CLAVE_TASA_CUOTA"],
                        "IMPUESTO" => $producto_impuestos_almacen["IMPUESTO"],
                        "FACTOR" => $producto_impuestos_almacen["FACTOR"],
                        "VALOR_MAXIMO" => $producto_impuestos_almacen["VALOR_MAXIMO"],
                        "VALOR_MINIMO" => $producto_impuestos_almacen["VALOR_MINIMO"]
                    ];
                }
                else
                {
                    $temporal_producto["FISCALES"] = "EMPTY";
                    $temporal_producto["CLAVE_IMPUESTO"] = null;
                    $temporal_producto["TIPO_FACTOR"] = null;
                    $temporal_producto["VALOR_ASIGNADO_IMPUESTO"] = null;
                }

                $productos_sin_impuestos[] = (object) $temporal_producto;
            }

        }

        $data["PRODUCTOS_SIN_DATOS_FISCALES"] = $productos_sin_datos_fiscales;
        $data["PRODUCTOS_SIN_IMPUESTOS"] = $productos_sin_impuestos;
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $data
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
                                    "RUTA_SERVICIO" => "GET::/pos/ticket/productos/datos_facturacion_faltantes/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
}, $entidad."get_productos_con_datos_faltantes_fiscales_ticket");

/*
    - GUARDAR EN TBL_KUBOTIX_INVENTARIO_PRODUCTOS LOS DATOS FISCALES SI NO LOS TIENE
    - ACTUALIZAR LOS DATOS FISCALES FALTANTES EN TBL_KUBOTIX_POS_VENTAS_DETALLADAS
    - GUARDAR DATOS SI ES QUE APLICA EN TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO (SI NO, TRABAJARLO CON EL ID ID_FAC_IMP_ALMACEN)
    - GUARDAR LOS DATOS EN TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS
*/

// ==================== GUARDAR PRODUCTOS FISCALES =====================
$router->map('POST', "$entidad/fiscal/guardar_productos_fiscales/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $productos = file_get_contents('php://input');
    $productos = json_decode($productos, true);

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $productos)
    {
        if(isset($productos["PRODUCTOS_SIN_FISCALES"]))
        {
            foreach($productos["PRODUCTOS_SIN_FISCALES"] as $producto)
            {
                //verificar si el producto ya tiene los datos fiscales
                $producto_fiscal = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                    [
                                                        "ID(ID_PRODUCTO)",
                                                        "ID_PRODUCTO_SERVICIO",
                                                        "ID_UNIDAD_MEDIDA",
                                                        "ID_OBJETO_IMPUESTO"
                                                    ],
                                                    [
                                                        "ID" => $producto["ID_PRODUCTO"],
                                                        "ID_PRODUCTO_SERVICIO[!]" => null,
                                                        "ID_UNIDAD_MEDIDA[!]" => null,
                                                        "ID_OBJETO_IMPUESTO[!]" => null,
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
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
    
                if(!$producto_fiscal)
                {
                    if(!$producto["ID_PRODUCTO_SERVICIO"] || !$producto["ID_UNIDAD_MEDIDA"] || !$producto["ID_OBJETO_IMPUESTO"])
                    {
                        $codigo_error = "KXV-0000001";
                        $mensaje_error = "El producto no contiene los datos fiscales necesarios para actualizar";
                        $tipo_error = "VALIDACION DATA OBTENIDA";
                        return false;
                    }
    
                    //guardar los datos fiscales en TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                    $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                        [
                                            "ID_PRODUCTO_SERVICIO" => $producto["ID_PRODUCTO_SERVICIO"],
                                            "ID_UNIDAD_MEDIDA" => $producto["ID_UNIDAD_MEDIDA"],
                                            "ID_OBJETO_IMPUESTO" => $producto["ID_OBJETO_IMPUESTO"]
                                        ],
                                        [
                                            "ID" => $producto["ID_PRODUCTO"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
                    );
    
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BD-000000002 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
    
                //Obtenemos los datos fiscales del producto
                $producto_fiscal = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                    [
                                                        "ID(ID_PRODUCTO)",
                                                        "ID_PRODUCTO_SERVICIO",
                                                        "ID_UNIDAD_MEDIDA",
                                                        "ID_OBJETO_IMPUESTO"
                                                    ],
                                                    [
                                                        "ID" => $producto["ID_PRODUCTO"],
                                                        "ID_PRODUCTO_SERVICIO[!]" => null,
                                                        "ID_UNIDAD_MEDIDA[!]" => null,
                                                        "ID_OBJETO_IMPUESTO[!]" => null,
                                                        "ID_INSTANCIA" => $INSTANCIA,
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
    
                if(!$producto_fiscal)
                {
                    $codigo_error = "KXV-0000002";
                    $mensaje_error = "El producto no contiene los datos fiscales necesarios";
                    $tipo_error = "VALIDACION DATA OBTENIDA";
                    return false;
                }
    
                $database->update("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                    [
                                        "ID_PRODUCTO_SERVICIO" => $producto_fiscal["ID_PRODUCTO_SERVICIO"],
                                        "ID_UNIDAD_MEDIDA" => $producto_fiscal["ID_UNIDAD_MEDIDA"],
                                        "ID_OBJETO_IMPUESTO" => $producto_fiscal["ID_OBJETO_IMPUESTO"]
                                    ],
                                    [
                                        "ID" => $producto["ID_DETALLE_TICKET"],
                                        "ID_INSTANCIA" => $INSTANCIA,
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
                
            }
        }

        if(isset($productos["PRODUCTOS_SIN_IMPUESTOS"]))
        {
            foreach($productos["PRODUCTOS_SIN_IMPUESTOS"] as $producto)
            {
                //alctualizar los datos fiscales en TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO
                $producto_impuestos_almacen = $database->get("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO", 
                                                                [
                                                                    "ID(ID_FAC_IMP_ALMACEN)",
                                                                    "CLAVE_IMPUESTO",
                                                                    "TIPO_FACTOR",
                                                                    "CLAVE_TASA_O_CUOTA",
                                                                    "VALOR_ASIGNADO_IMPUESTO"
                                                                ],
                                                                [
                                                                    "ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                                    "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                    "CLAVE_IMPUESTO[!]" => null,
                                                                    "TIPO_FACTOR[!]" => null,
                                                                    "CLAVE_TASA_O_CUOTA[!]" => null,
                                                                    "VALOR_ASIGNADO_IMPUESTO[!]" => null,
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ARCHIVADO" => 0
                                                                ]
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000006 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
    
                if(!$producto_impuestos_almacen)
                {
                    if(!$producto["CLAVE_IMPUESTO"] || !$producto["TIPO_FACTOR"] || !$producto["VALOR_ASIGNADO_IMPUESTO"])
                    {
                        $codigo_error = "KXV-0000003";
                        $mensaje_error = "El producto no contiene los datos impuestos necesarios para actualizar";
                        $tipo_error = "VALIDACION DATA OBTENIDA";
                        return false;
                    }
    
                    //insertar los datos fiscales en TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO
                    $database->insert("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ALMACEN" => $producto["ID_ALMACEN"],
                                            "CLAVE_IMPUESTO" => $producto["CLAVE_IMPUESTO"]["CLAVE_IMPUESTO"],
                                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                            "TIPO_FACTOR" => $producto["TIPO_FACTOR"],
                                            "CLAVE_TASA_O_CUOTA" => $producto["VALOR_ASIGNADO_IMPUESTO"]["CLAVE"],
                                            "DETALLE" => "Impuesto insertado en producto en reportes de ventas",
                                            "VALOR_ASIGNADO_IMPUESTO" => $producto["VALOR_ASIGNADO_IMPUESTO"]["VALOR_MAXIMO"],
                                            "USUARIO_CREACION" => $USUARIO
                                        ]
                    );
    
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDS-00000004 | " . $error_info[1];
                        $mensaje_error = "Error en la consulta ". $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
    
                $producto_impuestos_almacen = $database->get("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                                [
                                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA" => ["CLAVE_TASA_O_CUOTA" => "CLAVE"],
                                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPO_FACTOR" => ["TIPO_FACTOR" => "CLAVE"]
                                                                    
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID(ID_FAC_IMP_ALMACEN)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA (ID_IMPUESTO)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_IMPUESTO",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.TRASLADO (TIPO_IMPUESTO)", //si es que si es traslado
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPO_FACTOR.CLAVE (FACTOR)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.VALOR_ASIGNADO_IMPUESTO (PORCENTAJE_IMPUESTO)"
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO" => 0
                                                                ]
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000006 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
    
                if(!$producto_impuestos_almacen)
                {
                    $codigo_error = "KXV-0000003";
                    $mensaje_error = "El producto no contiene los impuestos necesarios";
                    $tipo_error = "VALIDACION DATA OBTENIDA";
                    return false;
                }
    
                $database->insert("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_TICKET_DETALLE" => $producto["ID_DETALLE_TICKET"],
                                    "ID_PRODUCTO_IMPUESTO" => $producto_impuestos_almacen["ID_FAC_IMP_ALMACEN"],
                                    "ID_IMPUESTO" => $producto_impuestos_almacen["ID_IMPUESTO"],
                                    "CLAVE_IMPUESTO" => $producto_impuestos_almacen["CLAVE_IMPUESTO"],
                                    "IMPUESTO" => $producto_impuestos_almacen["IMPUESTO"],
                                    "TIPO_IMPUESTO" => $producto_impuestos_almacen["TIPO_IMPUESTO"] == "SI" ? "TRASLADADO" : "RETENIDO",
                                    "FACTOR" => $producto_impuestos_almacen["FACTOR"],
                                    "PORCENTAJE_IMPUESTO" => $producto_impuestos_almacen["PORCENTAJE_IMPUESTO"],
                                    "USUARIO_CREACION" => $USUARIO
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
            }
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Se han agregados los datos fiscales correctamente!",
                        "message" => "Los datos fiscales se han agregado correctamente",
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
                                    "RUTA_SERVICIO" => "POST::/fiscal/guardar_productos_fiscales/",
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
}, $entidad."_fiscal_guardar_productos_fiscales");

// ==================== GUARDAR PRODUCTOS FISCALES ORDEN VENTA =====================
$router->map('POST', "$entidad/fiscal/guardar_productos_fiscales_orden/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $productos = file_get_contents('php://input');
    $productos = json_decode($productos, true);

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $productos)
    {
        if(isset($productos["PRODUCTOS_SIN_FISCALES"]))
        {
            foreach($productos["PRODUCTOS_SIN_FISCALES"] as $producto)
            {
                //verificar si el producto ya tiene los datos fiscales
                $producto_fiscal = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                    [
                                                        "ID(ID_PRODUCTO)",
                                                        "ID_PRODUCTO_SERVICIO",
                                                        "ID_UNIDAD_MEDIDA",
                                                        "ID_OBJETO_IMPUESTO"
                                                    ],
                                                    [
                                                        "ID" => $producto["ID_PRODUCTO"],
                                                        "ID_PRODUCTO_SERVICIO[!]" => null,
                                                        "ID_UNIDAD_MEDIDA[!]" => null,
                                                        "ID_OBJETO_IMPUESTO[!]" => null,
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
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
    
                if(!$producto_fiscal)
                {
                    if(!$producto["ID_PRODUCTO_SERVICIO"] || !$producto["ID_UNIDAD_MEDIDA"] || !$producto["ID_OBJETO_IMPUESTO"])
                    {
                        $codigo_error = "KXV-0000001";
                        $mensaje_error = "El producto no contiene los datos fiscales necesarios para actualizar";
                        $tipo_error = "VALIDACION DATA OBTENIDA";
                        return false;
                    }
    
                    //guardar los datos fiscales en TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                    $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                        [
                                            "ID_PRODUCTO_SERVICIO" => $producto["ID_PRODUCTO_SERVICIO"],
                                            "ID_UNIDAD_MEDIDA" => $producto["ID_UNIDAD_MEDIDA"],
                                            "ID_OBJETO_IMPUESTO" => $producto["ID_OBJETO_IMPUESTO"]
                                        ],
                                        [
                                            "ID" => $producto["ID_PRODUCTO"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
                    );
    
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BD-000000002 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
    
                //Obtenemos los datos fiscales del producto
                $producto_fiscal = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                                                    [
                                                        "ID(ID_PRODUCTO)",
                                                        "ID_PRODUCTO_SERVICIO",
                                                        "ID_UNIDAD_MEDIDA",
                                                        "ID_OBJETO_IMPUESTO"
                                                    ],
                                                    [
                                                        "ID" => $producto["ID_PRODUCTO"],
                                                        "ID_PRODUCTO_SERVICIO[!]" => null,
                                                        "ID_UNIDAD_MEDIDA[!]" => null,
                                                        "ID_OBJETO_IMPUESTO[!]" => null,
                                                        "ID_INSTANCIA" => $INSTANCIA,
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
    
                if(!$producto_fiscal)
                {
                    $codigo_error = "KXV-0000002";
                    $mensaje_error = "El producto no contiene los datos fiscales necesarios";
                    $tipo_error = "VALIDACION DATA OBTENIDA";
                    return false;
                }
    
                $database->update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                    [
                                        "ID_PRODUCTO_SERVICIO" => $producto_fiscal["ID_PRODUCTO_SERVICIO"],
                                        "ID_UNIDAD_MEDIDA" => $producto_fiscal["ID_UNIDAD_MEDIDA"],
                                        "ID_OBJETO_IMPUESTO" => $producto_fiscal["ID_OBJETO_IMPUESTO"]
                                    ],
                                    [
                                        "ID" => $producto["ID_DETALLE_ORDEN"],
                                        "ID_INSTANCIA" => $INSTANCIA,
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
                
            }
        }

        if(isset($productos["PRODUCTOS_SIN_IMPUESTOS"]))
        {
            foreach($productos["PRODUCTOS_SIN_IMPUESTOS"] as $producto)
            {
                //actualizar los datos fiscales en TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO
                $producto_impuestos_almacen = $database->get("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO", 
                                                                [
                                                                    "ID(ID_FAC_IMP_ALMACEN)",
                                                                    "CLAVE_IMPUESTO",
                                                                    "TIPO_FACTOR",
                                                                    "CLAVE_TASA_O_CUOTA",
                                                                    "VALOR_ASIGNADO_IMPUESTO"
                                                                ],
                                                                [
                                                                    "ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                                    "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                    "CLAVE_IMPUESTO[!]" => null,
                                                                    "TIPO_FACTOR[!]" => null,
                                                                    "CLAVE_TASA_O_CUOTA[!]" => null,
                                                                    "VALOR_ASIGNADO_IMPUESTO[!]" => null,
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ARCHIVADO" => 0
                                                                ]
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000006 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
    
                if(!$producto_impuestos_almacen)
                {
                    if(!$producto["CLAVE_IMPUESTO"] || !$producto["TIPO_FACTOR"] || !$producto["VALOR_ASIGNADO_IMPUESTO"])
                    {
                        $codigo_error = "KXV-0000003";
                        $mensaje_error = "El producto no contiene los datos impuestos necesarios para actualizar";
                        $tipo_error = "VALIDACION DATA OBTENIDA";
                        return false;
                    }
    
                    //insertar los datos fiscales en TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO
                    $database->insert("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ALMACEN" => $producto["ID_ALMACEN"],
                                            "CLAVE_IMPUESTO" => $producto["CLAVE_IMPUESTO"]["CLAVE_IMPUESTO"],
                                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                            "TIPO_FACTOR" => $producto["TIPO_FACTOR"],
                                            "CLAVE_TASA_O_CUOTA" => $producto["VALOR_ASIGNADO_IMPUESTO"]["CLAVE"],
                                            "DETALLE" => "Impuesto insertado en producto en reportes de ventas",
                                            "VALOR_ASIGNADO_IMPUESTO" => $producto["VALOR_ASIGNADO_IMPUESTO"]["VALOR_MAXIMO"],
                                            "USUARIO_CREACION" => $USUARIO
                                        ]
                    );
    
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDS-00000004 | " . $error_info[1];
                        $mensaje_error = "Error en la consulta ". $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
    
                $producto_impuestos_almacen = $database->get("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO",
                                                                [
                                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA" => ["CLAVE_TASA_O_CUOTA" => "CLAVE"],
                                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPO_FACTOR" => ["TIPO_FACTOR" => "CLAVE"]
                                                                    
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID(ID_FAC_IMP_ALMACEN)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA (ID_IMPUESTO)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_IMPUESTO",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO",
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.TRASLADO (TIPO_IMPUESTO)", //si es que si es traslado
                                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPO_FACTOR.CLAVE (FACTOR)",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.VALOR_ASIGNADO_IMPUESTO (PORCENTAJE_IMPUESTO)"
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO" => 0
                                                                ]
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BD-000000006 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
    
                if(!$producto_impuestos_almacen)
                {
                    $codigo_error = "KXV-0000003";
                    $mensaje_error = "El producto no contiene los impuestos necesarios";
                    $tipo_error = "VALIDACION DATA OBTENIDA";
                    return false;
                }

                //verificar si el producto ya tiene los datos fiscales
                $producto_fiscal = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                                                    [
                                                        "ID(ID_FAC_IMP_ORDEN)",
                                                        "ID_ORDENES_DETALLE",
                                                        "ID_PRODUCTO_IMPUESTO",
                                                        "ID_IMPUESTO",
                                                        "CLAVE_IMPUESTO",
                                                        "IMPUESTO",
                                                        "TIPO_IMPUESTO",
                                                        "FACTOR",
                                                        "PORCENTAJE_IMPUESTO"
                                                    ],
                                                    [
                                                        "ID_ORDENES_DETALLE" => $producto["ID_DETALLE_ORDEN"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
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

                if(!$producto_fiscal)
                {
                    //insertar los datos fiscales en TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES
                    $database->insert("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ORDENES_DETALLE" => $producto["ID_DETALLE_ORDEN"],
                                            "ID_PRODUCTO_IMPUESTO" => $producto_impuestos_almacen["ID_FAC_IMP_ALMACEN"],
                                            "ID_IMPUESTO" => $producto_impuestos_almacen["ID_IMPUESTO"],
                                            "CLAVE_IMPUESTO" => $producto_impuestos_almacen["CLAVE_IMPUESTO"],
                                            "IMPUESTO" => $producto_impuestos_almacen["IMPUESTO"],
                                            "TIPO_IMPUESTO" => $producto_impuestos_almacen["TIPO_IMPUESTO"] == "SI" ? "TRASLADADO" : "RETENIDO",
                                            "FACTOR" => $producto_impuestos_almacen["FACTOR"],
                                            "PORCENTAJE_IMPUESTO" => $producto_impuestos_almacen["PORCENTAJE_IMPUESTO"],
                                            "USUARIO_CREACION" => $USUARIO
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
                }
    
            }
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Se han agregados los datos fiscales correctamente!",
                        "message" => "Los datos fiscales se han agregado correctamente",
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
                                    "RUTA_SERVICIO" => "POST::/fiscal/guardar_productos_fiscales_orden/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
}, $entidad."_fiscal_guardar_productos_fiscales_orden");

// ==================== OBTENER PRODUCTOS SERVICIO UTILIZADOS ====================
$router->map('GET', "$entidad/fiscal/producto_servicio/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$producto_servicio)
    {
        $producto_servicio = $database->query("SELECT DISTINCT 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO,
                                                    TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO.DESCRIPCION
                                                FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                INNER JOIN TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO
                                                    ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO = TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO.CLAVE
                                                WHERE TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO IS NOT NULL
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA =" . $database->quote($INSTANCIA) . "
                                                AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0
                                                ORDER BY TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO;
        ")->fetchAll(PDO::FETCH_ASSOC);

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
                        "data" => $producto_servicio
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
                                    "RUTA_SERVICIO" => "GET::/fiscal/producto_servicio/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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
}, $entidad."_fiscal_producto_servicio");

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
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.CLAVE(CLAVE_IMPUESTO)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.CLAVE(CLAVE_TASA_CUOTA)",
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
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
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

// =============== GET TEXTOS DINAMICOS ==================
$router->map('GET', "$entidad/configuracion/obtener_textos", function(){
    global $database, $INSTANCIA, $USUARIO;

    $response = [];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $textos_dinamicos = [];

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$textos_dinamicos, $INSTANCIA){

        $configuracion_textos = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CMP_ETIQUETAS_TEXTOS_VENTAS"
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]){
            $codigo_error = "BDV-000200 | " . $error_info[1];
            $mensaje_error = "Error al obtener los textos dinámicos de la instancia: " . $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($configuracion_textos && isset($configuracion_textos["VALOR"]))
        {
            $json = $configuracion_textos["VALOR"];
            $data = json_decode($json, true);

            if(json_last_error() !== JSON_ERROR_NONE)
            {
                $codigo_error = "SOP-000005";
                $mensaje_error = "Error al decodificar el JSON de textos dinámicos";
                $tipo_error = "PARAMMETROS FALTANTES";
                return false;
            }

            if(isset($data["APPS_VUE"][0]["ETIQUETAS_TEXTOS"]))
            {
                $textos_dinamicos = $data["APPS_VUE"][0]["ETIQUETAS_TEXTOS"];
            }
            else
            {
                $codigo_error = "SOP-000006";
                $mensaje_error = "No se encontraron textos dinámicos";
                $tipo_error = "PARAMMETROS FALTANTES";
                return false;
            }

        }
        else
        {
            $codigo_error = "SOP-000007";
            $mensaje_error = "No se encontraron configuraciones de textos dinámicos";
            $tipo_error = "PARAMMETROS FALTANTES";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                    "response" => "success",
                    "title" => "Textos dinámicos obtenidos correctamente",
                    "data" => $textos_dinamicos
        ];
    }
    else
    {
        //Log de errores
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error,&$tipo_error, $INSTANCIA, $USUARIO){
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/configuracion/obtener_etiquetas/",
                                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]){
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();

            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" => "error en la obtención de los textos dinámicos",
                "message" => "No se pudo obtener los textos dinámicos de la instancia <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "Error en la obtención de los textos dinámicos",
                "message" => "No se pudo obtener los textos dinámicos de la instancia <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_obtener_etiquetas");

// ============ GET PRODUCTOS CON DATOS FISCALES FALTANTES EN ORDEN VENTA =================
$router->map('GET', "$entidad/orden_venta/productos/datos_facturacion_faltantes-orden-venta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_orden = $_REQUEST["id_orden"];
    $data = [];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$id_orden, &$data) {
        $productos_sin_datos_fiscales = [];
        $productos_sin_impuestos = [];
        
        // Obtener todos los productos de la orden
        $productos_orden = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
            [
                "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => "ID"],
                "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO" => "ID"],
            ],
            [
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID(ID_DETALLE_ORDEN)",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(ID_PRODUCTO_SERVICIO_PRODUCTO)",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(ID_UNIDAD_MEDIDA_PRODUCTO)",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO(ID_OBJETO_IMPUESTO_PRODUCTO)",
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA(ID_ALMACEN)",
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO_SERVICIO(ID_PRODUCTO_SERVICIO_ORDEN)",
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_UNIDAD_MEDIDA(ID_UNIDAD_MEDIDA_ORDEN)",
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_OBJETO_IMPUESTO(ID_OBJETO_IMPUESTO_ORDEN)",
                "ID_PRODUCTO_SERVICIO" => Medoo\Medoo::raw("NULL"),
                "ID_UNIDAD_MEDIDA" => Medoo\Medoo::raw("NULL"),
                "ID_OBJETO_IMPUESTO" => Medoo\Medoo::raw("NULL")
            ],
            [
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $id_orden,
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000006001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($productos_orden as $key => $producto) {
            $no_tiene_datos_fiscales = false;
            $temporal_producto = (array) $productos_orden[$key];
            
            // Verificar datos fiscales
            if(!$producto["ID_PRODUCTO_SERVICIO_ORDEN"] || !$producto["ID_UNIDAD_MEDIDA_ORDEN"] || !$producto["ID_OBJETO_IMPUESTO_ORDEN"]) {
                if(!$producto["ID_PRODUCTO_SERVICIO_PRODUCTO"] || !$producto["ID_UNIDAD_MEDIDA_PRODUCTO"] || !$producto["ID_OBJETO_IMPUESTO_PRODUCTO"]) {
                    $temporal_producto["FISCALES"] = "EMPTY";
                    $no_tiene_datos_fiscales = true;
                } else {
                    $temporal_producto["ID_PRODUCTO_SERVICIO"] = $producto["ID_PRODUCTO_SERVICIO_PRODUCTO"];
                    $temporal_producto["ID_UNIDAD_MEDIDA"] = $producto["ID_UNIDAD_MEDIDA_PRODUCTO"];
                    $temporal_producto["ID_OBJETO_IMPUESTO"] = $producto["ID_OBJETO_IMPUESTO_PRODUCTO"];
                    $temporal_producto["FISCALES"] = "CATALOGO_MASTER";
                    $no_tiene_datos_fiscales = true;
                }
            }
            
            unset($temporal_producto["ID_PRODUCTO_SERVICIO_PRODUCTO"]);
            unset($temporal_producto["ID_UNIDAD_MEDIDA_PRODUCTO"]);
            unset($temporal_producto["ID_OBJETO_IMPUESTO_PRODUCTO"]);
            unset($temporal_producto["ID_PRODUCTO_SERVICIO_ORDEN"]);
            unset($temporal_producto["ID_UNIDAD_MEDIDA_ORDEN"]);
            unset($temporal_producto["ID_OBJETO_IMPUESTO_ORDEN"]);
            
            if($no_tiene_datos_fiscales) {
                $productos_sin_datos_fiscales[] = (object) $temporal_producto;
            }

            // Verificar impuestos existentes de los productos en la tbl_datos_fiscales
            $impuestos_detalle = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES", "*",
                [
                    "ID_ORDENES_DETALLE" => $producto["ID_DETALLE_ORDEN"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-000006002 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$impuestos_detalle) {
                $producto_impuestos_almacen = $database->get("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO", 
                    [
                        "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS" => ["CLAVE_IMPUESTO" => "CLAVE"],
                        "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA" => ["TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA" => "CLAVE"]
                    ],
                    [
                        "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.CLAVE (CLAVE_IMPUESTO)",
                        "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA (CLAVE_TASA_CUOTA)",
                        "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.TIPO_FACTOR",
                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.FACTOR",
                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO",
                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MAXIMO",
                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MINIMO"
                    ],
                    [
                        "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN" => $producto["ID_ALMACEN"],
                        "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                        "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO" => 0
                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BD-000006003 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if($producto_impuestos_almacen) {
                    $temporal_producto["FISCALES"] = "CATALOGO_MASTER";
                    //si no tiene impuestos asignados, se asigna el impuesto del almacen
                    $temporal_producto["CLAVE_IMPUESTO"] = [
                        "IMPUESTO" => $producto_impuestos_almacen["IMPUESTO"],
                        "CLAVE_IMPUESTO" => $producto_impuestos_almacen["CLAVE_IMPUESTO"],
                        "CLAVE_TASA_CUOTA" => $producto_impuestos_almacen["CLAVE_TASA_CUOTA"]
                    ];
    
                    //si no tiene impuestos asignados, se asigna el tipo de factor del almacen
                    $temporal_producto["TIPO_FACTOR"] = $producto_impuestos_almacen["TIPO_FACTOR"];
    
                    //si no tiene impuestos asignados, se asigna el factor del almacen
                    $temporal_producto["VALOR_ASIGNADO_IMPUESTO"] = [
                        "CLAVE" => $producto_impuestos_almacen["CLAVE_TASA_CUOTA"],
                        "IMPUESTO" => $producto_impuestos_almacen["IMPUESTO"],
                        "FACTOR" => $producto_impuestos_almacen["FACTOR"],
                        "VALOR_MAXIMO" => $producto_impuestos_almacen["VALOR_MAXIMO"],
                        "VALOR_MINIMO" => $producto_impuestos_almacen["VALOR_MINIMO"]
                    ];
                } else {
                    $temporal_producto["FISCALES"] = "EMPTY";
                    $temporal_producto["CLAVE_IMPUESTO"] = null;
                    $temporal_producto["TIPO_FACTOR"] = null;
                    $temporal_producto["VALOR_ASIGNADO_IMPUESTO"] = null;
                }

                $productos_sin_impuestos[] = (object) $temporal_producto;
            }
        }

        $data["PRODUCTOS_SIN_DATOS_FISCALES"] = $productos_sin_datos_fiscales;
        $data["PRODUCTOS_SIN_IMPUESTOS"] = $productos_sin_impuestos;
        return true;
    }, true);

    if(!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los datos correctamente",
            "data" => $data
        ];
    } else {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/orden_venta/productos/datos_facturacion_faltantes-orden-venta/",
                    "UBICACION_ARCHIVO" => "kubotix-ventas.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $id_error = $database->id();
            return true;
        },true);

        if($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" =>  "No se pudo obtener la información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_productos_con_datos_faltantes_fiscales_orden_venta");

?>