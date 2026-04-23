<?php

// =============== RUTA DE SERVICIOS ==================
$entidad = "private/nodum/ventas";

// AQUÍ DEBEN DEJARSE LOS ÚLTIMOS CÓDIGOS DE ERROR USADOS. SERÁ UN NÚMERO ÚNICO POR ARCHIVO DE API 
// SOP-000012 -- Para validaciones generales
// BDS-000015 -- Para problemas en la BD, nos ayudará a detectar el punto exacto donde está el problema

// **************************************************************************************************
// ******************************* COTIZACIONES *****************************************************
// **************************************************************************************************

// =============== GET ALL COTIZACIONES ==================
$router->map( 'GET', "$entidad/cotizaciones/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $cotizaciones = null;

    //Lectura de parámetros de filtrado
    $busqueda = $_REQUEST["busqueda"] ?? '';
    
    // Obtener parámetros de paginación
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $page_size = isset($_GET['page_size']) ? (int)$_GET['page_size'] : 20;

    if ($page < 1) {
        $page = 1;
    }

    if ($page_size < 1) {
        $page_size = 10;
    }

    $offset = ($page - 1) * $page_size;

    $paginacion = [];

    $transaccion_exitosa = $database->action(function($database) use (&$cotizaciones, $busqueda, &$paginacion, $page, $page_size, $offset, &$codigo_error, &$mensaje_error, $INSTANCIA) {
        //Implementación dinámica de condiciones de la consulta
        $where = [
            "TBL_NODUM_VENTAS_COTIZACIONES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_VENTAS_COTIZACIONES.ARCHIVADO" => "0",
            "ORDER" => Medoo\Medoo::raw(" TBL_NODUM_VENTAS_COTIZACIONES.FECHA_CREACION DESC, FIELD(TBL_NODUM_VENTAS_COTIZACIONES.STATUS, 'CREADA', 'CONFIRMADA', 'RECHAZADA')"),        
        ];

        $where["TBL_NODUM_VENTAS_COTIZACIONES.FOLIO_COTIZACION[~]"] = $busqueda;
        $where["LIMIT"] = [$offset, $page_size];

        $cotizaciones = $database->select(   "TBL_NODUM_VENTAS_COTIZACIONES", 
                                                    [
                                                        "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                        "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"]
                                                    ],
                                                    [
                                                        "TBL_NODUM_VENTAS_COTIZACIONES.ID(ID)",
                                                        "TBL_NODUM_VENTAS_COTIZACIONES.FOLIO_COTIZACION",
                                                        "TBL_NODUM_VENTAS_COTIZACIONES.SUBTOTAL",
                                                        "TBL_NODUM_VENTAS_COTIZACIONES.STATUS",
                                                        "TBL_NODUM_VENTAS_COTIZACIONES.COMENTARIOS",
                                                        "TBL_NODUM_VENTAS_COTIZACIONES.FECHA_CREACION",
                                                        "TBL_NODUM_VENTAS_COTIZACIONES.ID_CLIENTE",
                                                        "TBL_NODUM_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                                        "TBL_NODUM_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                                        "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)"                                                    
                                                    ],
                                                    $where
        );
        $error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

        // Obtener el total de registros sin paginación para calcular el total de páginas
        $total_cotizaciones = $database->count('TBL_NODUM_VENTAS_COTIZACIONES', [
            "TBL_NODUM_VENTAS_COTIZACIONES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_VENTAS_COTIZACIONES.ARCHIVADO" => 0
        ]);
        $error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = $error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

        $paginacion = [
            'total_registros' => $total_cotizaciones,
            'pagina' => $page,
            'tamano_pagina' => $page_size,
            'total_paginas' => ceil($total_cotizaciones / $page_size)
        ];

		return true;
    }, true);

    $response = [];
	if($transaccion_exitosa)
	{
		$response["response"] = "success";
		$response["data"] = $cotizaciones;
        $response["paginacion"] = $paginacion;
	}
	else {
		$response["response"] = "error";
		$response["title"] = "Error al procesar la solicitud";
		$response["message"] = "No se pudo procesar la solicitud debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> <br>";
	}
	print_r(json_encode($response));
}, $entidad."_get_all_cotizaciones");

// ==================== GET DETALLES COTIZACION BY ID =====================
$router->map('GET', "$entidad/cotizaciones/[i:id_cotizacion]/", function ($id_cotizacion) {
    global $database, $INSTANCIA;
    
    $cotizacion = $database -> select("TBL_NODUM_VENTAS_COTIZACIONES", 
                                    [                                        
                                        "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                        "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                        "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
                                        "[>]TBL_WEBINARS_USUARIOS" => ["USUARIO_CREACION" => "ID"],                                        
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_COTIZACIONES.ID",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.ID_CLIENTE",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.ID_ALMACEN",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.ID_AGENTE",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.ID_TIPO_PAGO",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.FOLIO_COTIZACION",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.SUBTOTAL",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.STATUS",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.COMENTARIOS",
                                        "TBL_NODUM_VENTAS_COTIZACIONES.FECHA_CREACION",                                   
                                        "TBL_NODUM_VENTAS_COTIZACIONES.USUARIO_CREACION",                                   
                                        "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                        "TBL_NODUM_INVENTARIO_ALMACENES.DIRECCION_ALMACEN",
                                        "TBL_WEBINARS_USUARIOS.NOMBRE (AUTORIZO)",
                                        "TBL_WEBINARS_USUARIOS.EMAIL (EMAIL_AUTORIZO)",
                                        "TBL_SUPERADMIN_INSTANCIAS.TITULO(NEGOCIO)",
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_COTIZACIONES.ID" => $id_cotizacion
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
                                        "MENSAJE" => $database->last()
                                        //"No se encontraron detalles de la cotización. <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                                    ]
                    ];
        print_r(json_encode($response));
        return;
    }

    $cliente = $database->select("TBL_NODUM_COMERCIAL_CLIENTES", "*", ["ID" => $cotizacion[0]["ID_CLIENTE"]]);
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

    $producto = $database -> select("TBL_NODUM_VENTAS_COTIZACIONES_DETALLES",
                                        [
                                            "[><]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],                                            
                                            "[><]TBL_NODUM_VENTAS_COTIZACIONES" => ["ID_COTIZACION" => "ID"],
                                        ],
                                        [
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_PRODUCTO",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.CANTIDAD",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.PRECIO_VENTA",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.DESCUENTO_EFECTIVO",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.DESCUENTO_PORCENTUAL",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR(PROVEEDOR)",

                                        ],
                                        [
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION" => $id_cotizacion,
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ARCHIVADO" => 0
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

// ==================== GET PRODUCTOS DE COTIZACION BY ID =====================
$router->map( 'GET', "$entidad/cotizaciones/productos/", function() {
    global $database, $INSTANCIA, $USUARIO;
    
    $id_cotizacion = $_REQUEST['id_cotizacion'];

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$productos, $id_cotizacion)
    {
        if (empty($id_cotizacion))
        {
            $codigo_error = "SOP-000001";
            $mensaje_error = "Es necesario el Id de la cotización";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        
        $productos = $database->select("TBL_NODUM_VENTAS_COTIZACIONES_DETALLES", [
                                            "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                            "[>]TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN" => ["TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_PRODUCTO" => "ID_PRODUCTO"]
                                        ], [
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_PRODUCTO",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.CANTIDAD",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.PRECIO_VENTA",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.DESCUENTO_PORCENTUAL",
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.DESCUENTO_EFECTIVO",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_EXTERNO",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.IMAGEN",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.UNIDAD_MEDIDA",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.TIPO",
                                            "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS" 
                                        ], [
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ARCHIVADO" => 0,
                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION" => $id_cotizacion,
                                            "GROUP" => "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID"
                                        ]);
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000001 || " . $error_info[1];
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
                        "title" => "Productos por cotización",
                        "message" => "Todos los produtos de la cotización obtenidas",
                        "data" => $productos
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/cotizaciones/productos/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "Error al obtener los productos",
                            "message" => "No se pudieron encontrar los productos para está instancia: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los productos",
                            "message" => "No se pudieron encontrar los productos para está instancia: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
     print_r(json_encode($response));
}, $entidad."get_productos_cotizacion_by_id_cotizacion");

// ==================== GET PRODUCTOS DE ALMACEN BY ID =====================
$router->map( 'GET', "$entidad/almacen/productos/", function() {
    global $database, $INSTANCIA, $USUARIO;
    
    $id_almacen = $_REQUEST['id_almacen'];
    $id_cliente = $_REQUEST['id_cliente'];

    //parametros de busqueda
    $busqueda = $_REQUEST["busqueda"];

    $respuesta = $database->action(function($database) use ($busqueda, &$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$productos, $id_almacen, $id_cliente)
    {
        $id_cliente = $id_cliente ? $id_cliente : null;
        $id_almacen = $id_almacen ? $id_almacen : null;

        $where = [];
        $where[] = "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . intval($INSTANCIA);
        $where[] = "TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO = 0";
        $where[] = "TBL_NODUM_INVENTARIO_PRODUCTOS.PUBLICAR = 1";

        if ($id_almacen) {
            $where[] = "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . intval($id_almacen);
        }

        if ($busqueda != 'null' && $busqueda != '') {
            $where[] = "(TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE '%" . $busqueda . "%'
                        OR TBL_NODUM_INVENTARIO_PRODUCTOS.SKU LIKE '%" . $busqueda . "%'
                        OR TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION LIKE '%" . $busqueda . "%')";
        }

        $where_sql = implode(' AND ', $where);


        $condicion_cliente = $id_cliente ? "AND TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_CLIENTE = " .$database->quote($id_cliente) : " AND TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_CLIENTE IS NULL";
        $condicion_almacen = $id_almacen ? "AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($id_almacen) : " AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN IS NULL";
        $productos = $database->query("SELECT DISTINCT 
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.ID,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.ID_EXTERNO,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.SKU,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO, 
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.IMAGEN, 
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.UNIDAD_MEDIDA,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION,
                                        COALESCE(
                                            TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.PRECIO_PERSONALIZADO, 
                                            TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_REFERENCIA, 
                                            TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA
                                        ) AS PRECIO_REFERENCIA,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.TIPO,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.RESTRINGIDO,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.PUBLICAR,
                                        '1' AS cantidad_solicitada
                                    FROM 
                                        TBL_NODUM_INVENTARIO_PRODUCTOS
                                    LEFT JOIN 
                                        TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE 
                                        ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_PRODUCTO 
                                        AND TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ARCHIVADO = 0 "
                                        . $condicion_cliente . "
                                    LEFT JOIN 
                                        TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN
                                        ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                        AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0 "
                                        . $condicion_almacen . "
                                    LEFT JOIN
                                        TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA
                                        ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_PRODUCTO
                                    LEFT JOIN
                                        TBL_NODUM_INVENTARIO_CATEGORIA
                                        ON TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_CATEGORIA = TBL_NODUM_INVENTARIO_CATEGORIA.ID
                                    LEFT JOIN 
                                        TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS
                                        ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.ID_PRODUCTO
                                    WHERE 
                                        " . $where_sql . "
                                    ORDER BY
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO ASC
                                    LIMIT 5
                                    "
        )->fetchAll(PDO::FETCH_ASSOC); 
        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000001 || " . $error_info[1];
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
                        "title" => "Productos por almacen",
                        "message" => "Todos los produtos del almacen obtenidas",
                        "data" => $productos
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/almacen/productos/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los productos",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los productos",
                            "message" => "No se pudieron encontrar los productos del almacen: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
     print_r(json_encode($response));
}, $entidad."get_productos_by_id_almacen");


// ==================== POST AGREGAR PRODUCTOS A COTIZACION =====================
$router->map('POST', "$entidad/cotizaciones/agregar_productos/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id) 
    {    
        // Validación de parámetros
            if(!$data) 
            {
                $codigo_error = "SOP-000002";
                $mensaje_error = "No se han recibido datos";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
    
            if(!($database->has("TBL_NODUM_VENTAS_COTIZACIONES", ["ID" => $data["ID_COTIZACION"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"]))) 
            {
                $codigo_error = "SOP-000003";
                $mensaje_error = "La cotización con ID: ".$data["ID_COTIZACION"]." no existe";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }
    
            if(!($database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", ["ID" => $data["ID_PRODUCTO"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]))) 
            {
                $codigo_error = "SOP-000004";
                $mensaje_error = "El producto con ID: " . $data["ID_PRODUCTO"] ." no existe en la instancia actual";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

        // Verificar si el producto ya existe en la cotización
            if($database->has("TBL_NODUM_VENTAS_COTIZACIONES_DETALLES", ["ID_COTIZACION" => $data["ID_COTIZACION"], "ID_PRODUCTO" => $data["ID_PRODUCTO"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0])) 
            {
                return "warning";
            }

            // Insertar producto a cotizacion si no existe
                $database->insert("TBL_NODUM_VENTAS_COTIZACIONES_DETALLES", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_COTIZACION" => $data["ID_COTIZACION"],
                                            "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                                            "CANTIDAD" => $data["CANTIDAD"],
                                            "PRECIO_VENTA" => $data["PRECIO_VENTA"],
                                            "MONTO_TOTAL" => $data["MONTO_TOTAL"],
                                            "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                            "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                            "USUARIO_CREACION" => $USUARIO,
                                            "USUARIO_ACTUALIZACION" => $USUARIO,
                                            "ARCHIVADO" => 0
                                        ]
                );
        
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000004 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id = isset($data[0]["ID"]) ? $data[0]["ID"] : $database->id();
    
        return true;
    }, true);
    
    if ($respuesta === "warning") 
    {
        $response = 
        [
            "response" => "warning",
            "title" => "El producto ya fue ingresado",
            "message" => "El producto ya existe dentro de la cotización"
        ];
    } 
    else if (!$mensaje_error) 
    {
        $response = 
        [
            "response" => "success",
            "title" => "El producto fue agrego correctamente",
            "message" => "El producto fue agregado exitosamente a la cotización",
            "data" => $id
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "cotizaciones/agregar_productos/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error crear/editar el producto",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error crear/editar el producto",
                            "message" => "No se logró crear/editar el producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
   
    print_r(json_encode($response));
}, $entidad."post_agregar_cotizacion_producto");

//  ==================== PUT RECHAZAR COTIZACION =====================
$router->map('PUT', "$entidad/cotizaciones/rechazar_cotizacion/", function() {
    global $database, $INSTANCIA;


    $respuesta = $database->action(function($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) 
    {    
        // Validación de parámetros
            if(!$_REQUEST["id"]) 
            {
                $codigo_error = "SOP-000005";
                $mensaje_error = "No se han recibido datos";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
    
        // Eliminar producto de la cotizacion
            $database->update("TBL_NODUM_VENTAS_COTIZACIONES", 
                                [
                                    "STATUS" => "RECHAZADA"
                                ],
                                [
                                    "ID" => $_REQUEST["id"],
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );
        
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000005 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        return true;
    }, true);
    
    if (!$mensaje_error) 
    {
        $response = [
            "response" => "success",
            "title" => "Rechazo exitoso",
            "message" => "La cotización fue rechazada exitosamente",
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "cotizaciones/rechazar_cotizacion/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "Error al rechazar cotizacion",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al rechazar cotizacion",
                            "message" => "No se logró eliminar el producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
   
    print_r(json_encode($response));
}, $entidad."put_rechazar_cotizacion");

//  ==================== PUT RECHAZAR COTIZACION =====================
$router->map('PUT', "$entidad/cotizaciones/terminar_cotizacion/", function() {
    global $database, $INSTANCIA;


    $respuesta = $database->action(function($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) 
    {    
        // Validación de parámetros
            if(!$_REQUEST["id"]) 
            {
                $codigo_error = "SOP-000005";
                $mensaje_error = "No se han recibido datos";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
    
            $database->update("TBL_NODUM_VENTAS_COTIZACIONES", 
                                [
                                    "STATUS" => "COTIZADA"
                                ],
                                [
                                    "ID" => $_REQUEST["id"],
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );
        
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000005 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        return true;
    }, true);
    
    if (!$mensaje_error) 
    {
        $response = [
            "response" => "success",
            "title" => "Terminación exitosa",
            "message" => "La cotización fue terminada exitosamente.",
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "cotizaciones/terminar_cotizacion/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "Error al terminar la cotizacion",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al terminar cotizacion",
                            "message" => "No se logró eliminar el producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
   
    print_r(json_encode($response));
}, $entidad."put_terminar_cotizacion");

//  ==================== PUT ELIMINADO LOGICO DE PRODUCTOS A COTIZACION =====================
$router->map('PUT', "$entidad/cotizaciones/eliminar_producto/", function() {
    global $database, $INSTANCIA;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) 
    {    
        // Validación de parámetros
            if(!$data) 
            {
                $codigo_error = "SOP-000005";
                $mensaje_error = "No se han recibido datos";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
    
        // Eliminar producto de la cotizacion
            $database->update("TBL_NODUM_VENTAS_COTIZACIONES_DETALLES", 
                                        [
                                            "ARCHIVADO" => 1
                                        ],
                                        [
                                            "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                                            "ID_COTIZACION" => $data["ID_COTIZACION"],
                                            "ID" => $data["ID"],
                                            "ARCHIVADO" => 0,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
            );
        
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000005 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

        return true;
    }, true);
    
    if (!$mensaje_error) 
    {
        $response = [
            "response" => "success",
            "title" => "Eliminacion exitosa",
            "message" => "El producto fue eliminado exitosamente de la cotización",
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "cotizaciones/eliminar_producto/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar el producto",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar el producto",
                            "message" => "No se logró eliminar el producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
   
    print_r(json_encode($response));
}, $entidad."put_eliminado_cotizacion_producto");

// ==================== POST ACTUALIZAR COTIZACION =====================
$router->map('POST', "$entidad/cotizaciones/actualizar_cotizacion/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id, &$accion) 
    {    
        // Validación de parámetros
        $claves_requeridas = ["PRODUCTOS", "SUBTOTAL"];
    
        if(!$data) 
        {
            $codigo_error = "SOP-000006";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
    
        foreach ($data["PRODUCTOS"] as $producto) 
        {
            if(!($database->has("TBL_NODUM_VENTAS_COTIZACIONES", ["ID" => $producto["ID_COTIZACION"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"]))) 
            {
                $codigo_error = "SOP-000007";
                $mensaje_error = "La cotización con ID: ".$producto["ID_COTIZACION"]." no existe";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }
    
            if(!($database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", ["ID" => $producto["ID_PRODUCTO"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]))) 
            {
                $codigo_error = "SOP-000008";
                $mensaje_error = "El producto con ID: " . $producto["ID_PRODUCTO"] ." no existe en la instancia actual";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            $database->update("TBL_NODUM_VENTAS_COTIZACIONES_DETALLES", 
                        [
                            "CANTIDAD" => $producto["CANTIDAD"],
                            "PRECIO_VENTA" => $producto["PRECIO_VENTA"],
                            "DESCUENTO_PORCENTUAL" =>  isset($producto["DESCUENTO_PORCENTUAL"]) ? $producto["DESCUENTO_PORCENTUAL"] : NULL,
                            "DESCUENTO_EFECTIVO" =>  isset($producto["DESCUENTO_EFECTIVO"]) ? $producto["DESCUENTO_EFECTIVO"] : NULL,
                            "MONTO_TOTAL" =>  $producto["MONTO_TOTAL"],
                            "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                            "USUARIO_ACTUALIZACION" => $USUARIO,
                        ],
                        [ 
                            "ID" => $producto["ID"],
                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"]
                        ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = 'BDS-000006 || ' . $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }

        $database->update("TBL_NODUM_VENTAS_COTIZACIONES", 
                                [
                                    "SUBTOTAL" => $data["SUBTOTAL"],
                                    "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                ],
                                [ 
                                    "ID" => $data["PRODUCTOS"][0]["ID_COTIZACION"]
                                ]
        );
    
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000007 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

    
        $id = isset($data[0]["ID"]) ? $data[0]["ID"] : $database->id();
        return true;
    }, true);
    
    if(!$mensaje_error) 
    {
        $response = 
        [
            "response" => "success",
            "title" => "Detalles de producto ",
            "message" => "Se guardaron los cambios hechos en los productos",
            "data" => $id
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "cotizaciones/actualizar_cotizacion/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error crear/editar el producto",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error crear/editar el producto",
                            "message" => "No se logró crear/editar el producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));

}, $entidad."post_actualiza_cotizacion_producto");

// ==================== POST ACTUALIZAR COTIZACION =====================
$router->map('POST', "$entidad/cotizaciones/actualizar_cotizacion_general/", function() {
    global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id, &$accion, $mailjet, $mailjet_resources) 
    {    
        // Validación de parámetros
        $claves_requeridas = ["PRODUCTOS", "SUBTOTAL"];
    
        if(!$data) 
        {
            $codigo_error = "SOP-000006";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $cotizacion_previa = $database->get("TBL_NODUM_VENTAS_COTIZACIONES", 
                                                "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ID" => $data["ID_COTIZACION"]
                                                ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000007 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        $database->update("TBL_NODUM_VENTAS_COTIZACIONES", 
                                [
                                    "ID_ALMACEN" => $data["ALMACEN"],
                                    "ID_AGENTE" => $data["AGENTE"],
                                    "COMENTARIOS" => $data["COMENTARIOS"],
                                    "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                ],
                                [ 
                                    "ID" => $data["ID_COTIZACION"]
                                ]
        );
    
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000007 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($data["AGENTE"] && $data["AGENTE"] != $cotizacion_previa["ID_AGENTE"]){

            $info_agente = $database->get("TBL_NODUM_USUARIOS_ROL",            
                                            [
                                                "[><]TBL_NODUM_ROLES" => ["ID_ROL" => "ID"],
                                                "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
                                            ],
                                            [
                                                "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                                "TBL_SUPERADMIN_USUARIOS.USUARIO",
                                                "TBL_SUPERADMIN_USUARIOS.EMAIL",
                                                "TBL_NODUM_USUARIOS_ROL.ID",
                                                "TBL_NODUM_USUARIOS_ROL.ID_ROL",
                                                "TBL_NODUM_ROLES.NOMBRE_ROL",
                                                "TBL_NODUM_ROLES.AGENTE_VENTAS"
                                            ],
                                            [
                                                "TBL_NODUM_USUARIOS_ROL.ID" => $data["AGENTE"],
                                                "TBL_NODUM_ROLES.ID_INSTANCIA" => $INSTANCIA, 
                                                "TBL_NODUM_ROLES.ARCHIVADO" => 0,
                                                "TBL_NODUM_ROLES.AGENTE_VENTAS" => 1                                      
                                            ]
                                        );

            $error_info = $database->error();

            if($error_info[2])
            {
            $codigo_error = "BDS-000006";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
            }

            $info_cotizacion = $database->get("TBL_NODUM_VENTAS_COTIZACIONES",            
                                            "*",
                                            [
                                                "ID" => $data["ID_COTIZACION"],
                                                "ID_INSTANCIA" => $INSTANCIA, 
                                                "ARCHIVADO" => 0                              
                                            ]
                                        );

            $error_info = $database->error();

            if($error_info[2])
            {
            $codigo_error = "BDS-000006";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
            }

            $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                        [
                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                        ],
                        "*", 
                        [
                            "ID_INSTANCIA" => $INSTANCIA, 
                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREO_ASIGNACION_COTIZACION", 
                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                        ]
            );

            $error_info = $database->error();

            if($error_info[2])
            {
            $codigo_error = "BDS-000006";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
            }

            $data_template['info'] = json_decode($data_template['VALOR'], true);

            if(!is_null($data_template['info'])) {

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => $data_template['info']['name']
                            ],
                            'To' => [
                                [
                                    'Email' => $info_agente["EMAIL"],
                                ]

                            ],
                            'TemplateID' => $data_template['info']['template_id'],
                            'TemplateLanguage' => true,
                            'Subject' => $data_template['info']['asunto'],
                            'Variables' => [
                                "enlace" => $data_template['info']['enlace'],
                                "descripcion" => "Se le ha asignado la cotización con folio: ".$info_cotizacion["FOLIO_COTIZACION"]." para visualizar el contenido de esta ingresa al sitio e inicia sesión.",
                            ]
                        ]
                    ]
                ];        

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];                

                if($envio_response['Status'] !== 'success') {
                    $codigo_error = "SOP-000007";
                    $mensaje_error = "No se logró enviar un correo a " . $info_agente["EMAIL"];
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                } 

            }
        }
            
        return true;
    }, true);
    
    if(!$mensaje_error) 
    {
        $response = 
        [
            "response" => "success",
            "title" => "Cotización actualizada",
            "message" => "Datos generales de la cotización actualizados correctamente"
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "cotizaciones/actualizar_cotizacion_generales/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al editar la cotización",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al editar la cotización",
                            "message" => "No se logró crear/editar el producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));

}, $entidad."post_actualiza_cotizacion_general");

// ==================== GET ALL AGENTES DE VENTAS =====================
$router->map( 'GET', "$entidad/all_agentes_ventas/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $id_error = "";

    $respuesta = $database->action(function($database) use ($INSTANCIA, &$results, &$codigo_error, &$mensaje_error, &$tipo_error) 
    { 

        $results = $database->select(   "TBL_NODUM_USUARIOS_ROL",
                                        [
                                            "[><]TBL_NODUM_ROLES" => ["ID_ROL" => "ID"],
                                            "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
                                        ],
                                        [
                                            "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                            "TBL_SUPERADMIN_USUARIOS.USUARIO",
                                            "TBL_SUPERADMIN_USUARIOS.EMAIL",
                                            "TBL_NODUM_USUARIOS_ROL.ID_USUARIO",
                                            "TBL_NODUM_USUARIOS_ROL.ID_ROL",
                                            "TBL_NODUM_ROLES.NOMBRE_ROL",
                                            "TBL_NODUM_ROLES.AGENTE_VENTAS"
                                        ],
                                        [
                                            "TBL_NODUM_ROLES.ID_INSTANCIA" => $INSTANCIA, 
                                            "TBL_NODUM_ROLES.ARCHIVADO" => 0,
                                            "TBL_NODUM_ROLES.AGENTE_VENTAS" => 1,
                                            "ORDER" => ["TBL_SUPERADMIN_USUARIOS.NOMBRE" => "ASC"]
                                        ]
                                    );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000008 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error) 
    {
        $response = 
        [
            "response" => "success",
            "title" => "Agentes disponibles",
            "message" => "Todos los agentes de ventas disponibles fueron obtenidos correctamente",
            "data" => $results
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/all_agentes_ventas/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los datos de los agentes de ventas",
                            "message" => "No se obtuvieron los datos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los datos de los agentes de ventas",
                            "message" => "No se obtuvieron los datos debido a un error interno. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."get_all_agentes_ventas");


// **********************************************************************************
// ************************************ ALMACENES **********************************
// **********************************************************************************

// ==================== GET ALL ALMACENES =====================
$router->map( 'GET', "$entidad/all_almacenes/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $id_error = "";

    $respuesta = $database->action(function($database) use ($INSTANCIA, &$results, &$codigo_error, &$mensaje_error, &$tipo_error) 
    { 

        $results = $database->select(   "TBL_NODUM_INVENTARIO_ALMACENES",
                                        "*",
                                        [
                                            "TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA, 
                                            "TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO" => 0,
                                            "ORDER" => ["TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN" => "ASC"]
                                        ]
                                    );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000008 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error) 
    {
        $response = 
        [
            "response" => "success",
            "title" => "Almacenes disponibles",
            "message" => "Todos los almacenes disponibles fueron obtenidos correctamente",
            "data" => $results
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/all_almacenes/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los datos de los almacenes",
                            "message" => "No se obtuvieron los datos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los datos de los almacenes",
                            "message" => "No se obtuvieron los datos debido a un error interno. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."get_all_almacenes");

// **********************************************************************************
// ********************************* ORDENES DE VENTA *******************************
// **********************************************************************************

// ==================== GET ALL CATALOGO TIPOS DE CUENTAS =====================
$router->map('GET', "$entidad/catalogo_tipos_cuentas/", function(){
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $id_error = "";

    $respuesta = $database->action(function($database) use ($INSTANCIA, &$catalogo_cuentas, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error) 
    { 

        $catalogo_cuentas = $database->select(  "TBL_NODUM_CATALOGO_TIPOS_CUENTAS", "*",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0"
                                                    ]
        );        

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000009 || ' . $error_info[1];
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
                        "title" => "Tipos de cuentas disponibles",
                        "message" => "Todos los tipos de cuentas disponibles fueron obtenidos correctamente",
                        "data" => $catalogo_cuentas
                    ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/catalogo_tipos_cuentas/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los tipos de cuentas",
                            "message" => "No se obtuvieron los datos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los tipos de cuentas",
                            "message" => "No se obtuvieron los datos debido a un error interno. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad."_get_catalogo_tipos_cuentas");

// =============== INSERT ORDEN SALIDA EN COTIZACIONES ==================
$router->map('POST', "$entidad/orden/salida_cotizacion/", function(){
    global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources, $TOKEN, $SESION_HASH, $global_apiserver;

    $orden_salida = file_get_contents('php://input');
    $orden_salida = json_decode($orden_salida, true);


    $id_orden_insertada = 0;
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($orden_salida, &$id_orden_insertada, &$codigo_error, &$tipo_error, &$mensaje_error, $INSTANCIA, &$codigo_autogenerado, $USUARIO,$id_cotizacion, $mailjet, $mailjet_resources, $TOKEN, $SESION_HASH, $global_apiserver) 
    {

        $id_orden_insertada = null;
        if(!$orden_salida) 
        {
            $codigo_error = "SOP-000009";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $id_cotizacion = $orden_salida["ID_COTIZACION"];


        // A continuación se realiza la generación del código (folio) de la orden de venta
        // Se describe el algoritmo aquí­: https://clevercloudmx.atlassian.net/browse/CCK-287
        $existe_folio = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA_FOLIOS", "CONSECUTIVO",         
            [ 
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"]
            ]);
        //Verificar si existe la combinación ID_CLIENTE - ID_ALMACEN - ID_INSTANCIA en la tabla TBL_NODUM_VENTAS_ORDENES_VENTA_FOLIOS
        if (!$existe_folio) {
            //Si no existe: insertar un nuevo registro con CONSECUTIVO = 1
            $database->insert("TBL_NODUM_VENTAS_ORDENES_VENTA_FOLIOS", 
                [ 
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                    "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"]
                ]);
        }
        // Obtener el CONSECUTIVO
        $folio = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA_FOLIOS", "CONSECUTIVO",         
            [ 
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"]
            ]);
        // Obtener la CLAVE Proveedor
        $clave_cliente = $database->get("TBL_NODUM_COMERCIAL_CLIENTES", "CLAVE",         
            [ 
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $orden_salida["ID_CLIENTE"]
            ]);
        // Obtener la CLAVE Almacen
        $clave_almacen = $database->get("TBL_NODUM_INVENTARIO_ALMACENES", "CLAVE",         
            [ 
                "ID_INSTANCIA" => $INSTANCIA,
                "ID" => $orden_salida["ID_ALMACEN_SALIDA"]
            ]);

        // Rellenar de ceros a la izquierda el folio
        $folio = str_pad($folio, 6, "0", STR_PAD_LEFT);

        //Generar el código CLAVE Proveedor + CLAVE Almacen + CONSECTIVO a 6 CIFRAS
        $codigo_autogenerado = "$clave_cliente-$clave_almacen-$folio";

        $resultado = $database -> insert(   "TBL_NODUM_VENTAS_ORDENES_VENTA",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_COTIZACION" =>  $orden_salida["ID_COTIZACION"],
                                                    "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                                                    "ID_ALMACEN_SALIDA" => $orden_salida["ID_ALMACEN_SALIDA"],
                                                    "ID_AGENTE" => $orden_salida["ID_AGENTE"],
                                                    "CODIGO_INTERNO" =>  $codigo_autogenerado,
                                                    "FECHA_PROGRAMADA_ENVIO" => $orden_salida["FECHA_PROGRAMADA_ENVIO"],
                                                    "FECHA_ESTIMADA_LLEGADA" => $orden_salida["FECHA_ESTIMADA_LLEGADA"],
                                                    "FECHA_RECEPCION" => $orden_salida["FECHA_RECEPCION"],
                                                    "STATUS" => $orden_salida["STATUS"],
                                                    "TIPO_INTENCION_PAGO" => $orden_salida["TIPO_INTENCION_PAGO"],
                                                    "COMENTARIOS" => $orden_salida["COMENTARIOS"],
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                                    "FECHA_CREACION" => Medoo\Medoo::raw('NOW()'),
                                                    "FECHA_ACTUALIZACION" => Medoo\Medoo::raw('NOW()')
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000010 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
                
        $id_orden_insertada = $database -> id();
        $id_orden_nodum = $id_orden_insertada;
        $info_orden = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA",            
                "*",
                [
                    "ID" => $id_orden_insertada,
                    "ID_INSTANCIA" => $INSTANCIA, 
                    "ARCHIVADO" => 0                              
                ]
            );

        $error_info = $database->error();

        if($error_info[2])
        {
        $codigo_error = "BDS-000006";
        $mensaje_error = $error_info[2];
        $tipo_error = "CONSULTA SQL";
        return false;
        }

        $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                [
                    "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                ],
                "*", 
                [
                    "ID_INSTANCIA" => $INSTANCIA, 
                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_COTIZACION_APROBADA", 
                    "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                ]
        );

        $error_info = $database->error();

        if($error_info[2])
        {
        $codigo_error = "BDS-000006";
        $mensaje_error = $error_info[2];
        $tipo_error = "CONSULTA SQL";
        return false;
        }

        $data_template['info'] = json_decode($data_template['VALOR'], true);

        if($orden_salida["ID_AGENTE"] != null && $orden_salida["ID_AGENTE"] != '' && $orden_salida["ID_AGENTE"] != '0'){

            $info_agente = $database->get("TBL_NODUM_USUARIOS_ROL",            
                [
                    "[><]TBL_NODUM_ROLES" => ["ID_ROL" => "ID"],
                    "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
                ],
                [
                    "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                    "TBL_SUPERADMIN_USUARIOS.USUARIO",
                    "TBL_SUPERADMIN_USUARIOS.EMAIL",
                    "TBL_NODUM_USUARIOS_ROL.ID",
                    "TBL_NODUM_USUARIOS_ROL.ID_ROL",
                    "TBL_NODUM_ROLES.NOMBRE_ROL",
                    "TBL_NODUM_ROLES.AGENTE_VENTAS"
                ],
                [
                    "TBL_NODUM_USUARIOS_ROL.ID" => $orden_salida["ID_AGENTE"],
                    "TBL_NODUM_ROLES.ID_INSTANCIA" => $INSTANCIA, 
                    "TBL_NODUM_ROLES.ARCHIVADO" => 0,
                    "TBL_NODUM_ROLES.AGENTE_VENTAS" => 1                                      
                ]
            );

            $error_info = $database->error();

            if($error_info[2])
            {
                $codigo_error = "BDS-000006";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!is_null($data_template['info'])) {

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => $data_template['info']['name']
                            ],
                            'To' => [
                                [
                                    'Email' => $info_agente["EMAIL"],
                                ]

                            ],
                            'TemplateID' => $data_template['info']['template_id'],
                            'TemplateLanguage' => true,
                            'Subject' => $data_template['info']['asunto'],
                            'Variables' => [
                                "enlace" => $data_template['info']['enlace'],
                                "descripcion" => "Se le ha asignado la orden de venta: ".$info_orden["CODIGO_INTERNO"]." para visualizar el contenido de esta ingresa al sitio e inicia sesión.",
                            ]
                        ]
                    ]
                ];        

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];                

                if($envio_response['Status'] !== 'success') {
                    $codigo_error = "SOP-000007";
                    $mensaje_error = "No se logró enviar un correo a " . $info_agente["EMAIL"];
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                } 

            }
        }    
    

        // Incrementar en 1 el folio utilizado
        $database->update("TBL_NODUM_VENTAS_ORDENES_VENTA_FOLIOS", 
                            [
                                "CONSECUTIVO[+]" => 1
                            ],
                            [ 
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                                "ID_ALMACEN" => $orden_salida["ID_ALMACEN_SALIDA"]
                            ]
                        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000011 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        $database->update("TBL_NODUM_VENTAS_COTIZACIONES",
                        [
                            "ID_CLIENTE" => $orden_salida["ID_CLIENTE"],
                            "STATUS" => "APROBADA"
                        ],
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID" => $id_cotizacion
                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000012 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $productos_orden_salida = $database -> select("TBL_NODUM_VENTAS_COTIZACIONES_DETALLES",
                                                        [
                                                            "[><]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],                                            
                                                            "[><]TBL_NODUM_VENTAS_COTIZACIONES" => ["ID_COTIZACION" => "ID"],
                                                        ],
                                                        [                                            
                                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_PRODUCTO",
                                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.CANTIDAD",
                                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.PRECIO_VENTA",
                                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.DESCUENTO_PORCENTUAL",
                                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.DESCUENTO_EFECTIVO",

                                                        ],
                                                        [
                                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_COTIZACION" => $id_cotizacion,
                                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ID_INSTANCIA" => $INSTANCIA,
                                                            "TBL_NODUM_VENTAS_COTIZACIONES_DETALLES.ARCHIVADO" => 0
                                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000013 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resultado = $database -> get( "TBL_NODUM_VENTAS_ORDENES_VENTA",
                                        [
                                            "DETALLE_CARGADO"
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID" => $id_orden_insertada
                                        ]
        );

        if ($resultado["DETALLE_CARGADO"] != 0 || $resultado["DETALLE_CARGADO"] != '' || $resultado["DETALLE_CARGADO"] != NULL) //Manejo en caso de querer cargar una segunda vez el detalle de la orden
        {
            $codigo_error = "SOP-000010";
            $mensaje_error = "El acceso a esta página está prohibido, <strong style='font-size: 1.4em;'> ya se cargó el detalle antes </strong>. <br> Si se trata de un error contacte al administrador y comente su caso.";
            $tipo_error = "ACCESO NO PERMITIDO";
            return false;
        }
        elseif (!$id_orden_insertada || $id_orden_insertada=="") //Manejo en caso de que se vulnere la salida o se mande nada
        {
            $codigo_error = "SOP-000011";
            $mensaje_error = "No se ha recibido una orden válida, se vulneró el sistema. <br> Salga de esta página e inténtelo de nuevo";
            $tipo_error = "ACCESO NO PERMITIDO";
            return false;
        }
        else
        {
            $resultado = $database -> update( "TBL_NODUM_VENTAS_ORDENES_VENTA",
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
                $codigo_error = 'BDS-000014 || ' . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach ($productos_orden_salida as $producto) 
            {
                if ($producto["CANTIDAD"]<=0) 
                {
                    $codigo_error = "SOP-000012";
                    $mensaje_error = "No se ha recibido una orden válida, se vulneró el sistema. <br> Salga de esta página e inténtelo de nuevo";
                    $tipo_error = "FORMATO NO PERMITIDO";
                    return false;
                }

                $resultado = $database -> insert(  "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_ORDEN_SALIDA" => $id_orden_insertada,
                                                        "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                        "CANTIDAD_SOLICITADA" => $producto["CANTIDAD"],
                                                        "PRECIO_VENTA_PUBLICO" => $producto["PRECIO_VENTA"],
                                                        "DESCUENTO_PORCENTUAL" => $producto["DESCUENTO_PORCENTUAL"],
                                                        "DESCUENTO_EFECTIVO" => $producto["DESCUENTO_EFECTIVO"],
                                                        "FECHA_CREACION" => Medoo\Medoo::raw('NOW()'),
                                                        "FECHA_ACTUALIZACION" => Medoo\Medoo::raw('NOW()')
                                                    ]
                );
                
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = 'BDS-000015 || ' . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        //Proceso adicional para sincronizar con Distribuidora
        if($INSTANCIA == 78)
        {
            //Obtener datos generales de la orden en nodum
                $datos_generales_orden_nodum = $database ->get("TBL_NODUM_VENTAS_ORDENES_VENTA",
                                                                    [
                                                                        "[><]TBL_NODUM_CATALOGO_TIPOS_CUENTAS" => ["TIPO_INTENCION_PAGO" => "ID"],
                                                                        
                                                                    ],
                                                                    [
                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID_CLIENTE",
                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_PROGRAMADA_ENVIO",
                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_ESTIMADA_LLEGADA",
                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_RECEPCION",
                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.STATUS",
                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.COMENTARIOS",
                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.DETALLE_CARGADO",
                                                                        "TBL_NODUM_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO_INTENCION_PAGO)",
                                                                    ],
                                                                    [
                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID" => $id_orden_nodum
                                                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = 'BDS-000200 || ' . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $id_cliente_kubotix = $database ->get("TBL_NODUM_COMERCIAL_CLIENTES", "ID_EXTERNO",
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID" => $datos_generales_orden_nodum["ID_CLIENTE"],
                                                                    "ARCHIVADO" => 0
                                                                ]
                );
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = 'BDS-000201 || ' . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                if($id_cliente_kubotix)
                {
                        $id_intencion_pago_kubotix = $database ->get("TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS", "ID",
                                                                        [
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "NOMBRE" => $datos_generales_orden_nodum["TIPO_INTENCION_PAGO"],
                                                                            "ARCHIVADO" => 0
                                                                        ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = 'BDS-000202 || ' . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        $id_status_kubotix = $database ->get("TBL_KUBOTIX_ORDENES_CATALOGO_STATUS", "ID",
                                                                        [
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                            "NOMBRE" => $datos_generales_orden_nodum["STATUS"],
                                                                            "TIPO" => "ENTRADA",
                                                                            "ARCHIVADO" => 0
                                                                        ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = 'BDS-000203 || ' . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                        }

                    //Procesar la orden de venta en Kubotix
                        $data_kubotix = [
                            "ID_CLIENTE" => $id_cliente_kubotix,
                            "ID_ALMACEN_SALIDA" => 1,
                            "FECHA_PROGRAMADA_ENVIO" => $datos_generales_orden_nodum["FECHA_PROGRAMADA_ENVIO"],
                            "FECHA_ESTIMADA_LLEGADA" => $datos_generales_orden_nodum["FECHA_ESTIMADA_LLEGADA"],
                            "FECHA_RECEPCION" => $datos_generales_orden_nodum["FECHA_RECEPCION"],
                            "STATUS" => $id_status_kubotix,
                            "TIPO_INTENCION_PAGO" => $id_intencion_pago_kubotix,
                            "COMENTARIOS" => $datos_generales_orden_nodum["COMENTARIOS"],
                        ];

                        $endpoint = $global_apiserver . "/private/kubotix/ventas/orden/salida/";

                        $curl = curl_init();
                        curl_setopt($curl, CURLOPT_URL, $endpoint);
                        curl_setopt($curl, CURLOPT_HTTPHEADER, [ 'Content-Type: application/json', 'token: ' . $TOKEN, 'sesion: ' . $SESION_HASH ]);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($curl, CURLOPT_POST, true); 
                        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data_kubotix));

                        $ejecucion_curl = curl_exec($curl);
                        curl_close($curl);

                        if ($ejecucion_curl === false) {
                            $codigo_error = "BDS-000204";
                            $mensaje_error = "No se ha insertado orden en CleverBooks";
                            $tipo_error = "ERROR EN SERVICIO";
                            return false;
                        }

                        $response = json_decode($ejecucion_curl, true);
                        if($response['response'] != 'success')
                        {
                            $codigo_error = "BDS-0000205||$id_cliente_kubotix";
                            $mensaje_error = "No se insertar en clever boooks" . $response['message'];
                            $tipo_error = "ERROR CONSULTA EN SERVICIO";
                            return false;
                        }

                        $codigo_interno_kubotix = $response['codigo_interno'];
                        $id_orden_kubotix = $response['id'];

                        $folio_consecutivo_cliente_kubotix = $database ->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_FOLIOS", "CONSECUTIVO",
                                                                            [
                                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                                "ID_ALMACEN" => 1,
                                                                                "ID_CLIENTE" => $id_cliente_kubotix,
                                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = 'BDS-000206 || ' . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                        }
                        $database -> update( "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                                            [
                                                                "DETALLE_CARGADO" => $datos_generales_orden_nodum["DETALLE_CARGADO"],
                                                            ],
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID" =>  $id_orden_kubotix
                                                            ]
                        );
                        if ($error_info[2]) 
                        {
                            $codigo_error = 'BDS-000207 || ' . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                        }
                        
                    //Actualizar ID Externo, código y consecutivo en nodum
                        $database -> update( "TBL_NODUM_VENTAS_ORDENES_VENTA",
                                                            [
                                                                "CODIGO_INTERNO" => $codigo_interno_kubotix,
                                                                "ID_EXTERNO" => $id_orden_kubotix,
                                                            ],
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID" => $id_orden_nodum
                                                            ]
                        );
                        if ($error_info[2]) 
                        {
                            $codigo_error = 'BDS-000207 || ' . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                        }

                        $database -> update( "TBL_NODUM_VENTAS_ORDENES_VENTA_FOLIOS",
                                                [
                                                    "CONSECUTIVO" => $folio_consecutivo_cliente_kubotix,
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_ALMACEN" => 4,
                                                    "ID_CLIENTE" => $datos_generales_orden_nodum["ID_CLIENTE"],
                                                ]
                        );
                        if ($error_info[2]) 
                        {
                            $codigo_error = 'BDS-000208 || ' . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                        }

                    //Obtener detalles de la orden en nodum
                        $productos_orden_nodum = $database ->select("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", "*",
                                                                            [
                                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                                "ID_ORDEN_SALIDA" => $id_orden_nodum,
                                                                                "ARCHIVADO" => 0
                                                                            ]
                        );
                        $error_info = $database->error();
                        if ($error_info[2]) 
                        {
                            $codigo_error = 'BDS-000208 || ' . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                        foreach($productos_orden_nodum as $index_producto_orden => $producto_orden_nodum) 
                        {
                            $producto_inventario_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "*",
                                                                            [
                                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                                "ID" => $producto_orden_nodum["ID_PRODUCTO"],
                                                                                "ARCHIVADO" => 0
                                                                            ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = 'BDS-000209 || ' . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            $database->insert("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_ORDEN_SALIDA" => $id_orden_kubotix,
                                                    "ID_PRODUCTO" => $producto_inventario_nodum["ID_EXTERNO"],
                                                    "CANTIDAD_SOLICITADA" => $producto_orden_nodum["CANTIDAD_SOLICITADA"],
                                                    "PRECIO_VENTA_PUBLICO" => $producto_orden_nodum["PRECIO_VENTA_PUBLICO"],
                                                    "DESCUENTO_PORCENTUAL" => $producto_orden_nodum["DESCUENTO_PORCENTUAL"],
                                                    "DESCUENTO_EFECTIVO" => (floatval($producto_orden_nodum["PRECIO_VENTA_PUBLICO"]) * floatval($producto_orden_nodum["DESCUENTO_PORCENTUAL"]) /100 ),
                                                    "COSTO_INDIVIDUAL" => floatval($producto_orden_nodum["PRECIO_VENTA_PUBLICO"]) * ( 1 - floatval($producto_orden_nodum["DESCUENTO_PORCENTUAL"])/100 ),
                                                ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = 'BDS-000210 || ' . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            $id_producto_orden_kubotix = $database -> id();

                            $database->update("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE",
                                                [
                                                    "ID_EXTERNO" =>  $id_producto_orden_kubotix,
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $producto_orden_nodum["ID"],
                                                ]
                            );
                            $error_info = $database->error();
                            if ($error_info[2]) 
                            {
                                $codigo_error = 'BDS-000211 || ' . $error_info[1];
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
                        "title" => "¡Orden creada correctamente!",
                        "message" => "Tu orden fue creada exitosamente con el folio <br><strong>".$codigo_autogenerado."</strong>",
                        "data" => $id_orden_insertada
                    ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/orden/salida_cotizacion/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos crear la orden de venta!",
                            "message" => "Hubo un problema interno al intentar crear tu orden de venta, revisa los precios y datos de la cotización primero <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos crear la orden de venta!",
                            "message" => "Hubo un problema interno al intentar crear tu orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));        
}, $entidad."_insert_orden_salida_cotizacion");

// =============== GET ALL ORDENES DE VENTA ================== 
$router->map( 'GET', "$entidad/ordenes_venta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de filtrado
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $busqueda = $_REQUEST["busqueda"];
    
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $mensaje_error = "";
    $tipo_error = "";
    $codigo_error = "";

    $respuesta = $database->action(function($database) use (&$ordenes_venta, &$num_ordenes, &$respuesta, &$where, &$limit, $cliente, $almacen, $fecha_incial, $fecha_final, $busqueda, $pagina, $registros_pagina, &$mensaje_error, &$tipo_error, &$error_info, &$codigo_error, $INSTANCIA, $USUARIO) 
    {

        $where = "TBL_NODUM_VENTAS_ORDENES_VENTA.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_NODUM_VENTAS_ORDENES_VENTA.ARCHIVADO = 0";
        $limit = "";

        
        if ($busqueda != 'null' && $busqueda != "") 
        {
            $where .= " AND TBL_NODUM_VENTAS_ORDENES_VENTA.CODIGO_INTERNO LIKE '%".$busqueda."%'";
        }
        if ($cliente != 'null' && $cliente != "") 
        {
            $where .= " AND TBL_NODUM_COMERCIAL_CLIENTES.ID = ".$cliente;
        }

        // Obtener flag LIMITAR_VISUALIZACION_CLIENTES desde configuración de variable
        $setting = $database->get(
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
            [
                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
            ],
            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
            [
                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "LIMITAR_VISUALIZACION_CLIENTES",
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDC-000020 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Por default limitar visualización para los agentes
        $limitar_visualizacion = true;
        if (!is_null($setting)) {
            // Aceptar "true","false","1","0" y booleanos
            $parsed = filter_var($setting, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (is_null($parsed)) {
                // Para valores númericos o inesperados
                $limitar_visualizacion = ($setting === '1' || strtolower((string)$setting) === 'true');
            } else {
                $limitar_visualizacion = $parsed;
            }
        }

        //----- SI LIMITAR VISUALIZACION ES TRUE -----
        if($limitar_visualizacion && isset($limitar_visualizacion)){
            // ========== FILTRO POR AGENTE 
        // Obtener el ID del agente desde TBL_NODUM_USUARIOS_ROL usando el USUARIO actual
        $id_agente_usuario = $database->get("TBL_NODUM_USUARIOS_ROL", 
                                            "ID",
                                            [
                                                "ID_USUARIO" => $USUARIO,
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000099 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        if ($id_agente_usuario) 
        {
            // Verificar si este usuario es un agente de ventas
            $es_agente = $database->get("TBL_NODUM_USUARIOS_ROL",
                                    [
                                        "[>]TBL_NODUM_ROLES" => ["ID_ROL" => "ID"]
                                    ],[
                                    "TBL_NODUM_ROLES.AGENTE_VENTAS",
                                    "TBL_NODUM_ROLES.PERMISO_VISUALIZACION"
                                    ],
                                    [
                                        "TBL_NODUM_USUARIOS_ROL.ID_USUARIO" => $USUARIO,
                                        "TBL_NODUM_ROLES.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_NODUM_USUARIOS_ROL.ARCHIVADO" => 0,
                                        "TBL_NODUM_ROLES.ARCHIVADO" => 0
                                    ]
            );
            
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = 'BDS-000100 || ' . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            // Si es agente de ventas, filtrar solo sus órdenes
            if (intval($es_agente["AGENTE_VENTAS"]) == 1 && intval($es_agente["PERMISO_VISUALIZACION"]) !== 1) 
            {
                $where .= " AND TBL_NODUM_VENTAS_ORDENES_VENTA.ID_AGENTE = ".$database->quote($USUARIO);
            }
        }
        // ===============================================
        }
        
        
        
        if ($almacen != 'null' && $almacen != '') 
        {        
            $where .= " AND TBL_NODUM_INVENTARIO_ALMACENES.ID = ".$almacen;
        }
        if ($fecha_incial != 'null' && $fecha_incial != "") 
        {
            $where .= " AND TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_CREACION >= '".$fecha_incial." 00:00:00'";
        }
        if ($fecha_final != 'null' && $fecha_final != "" ) 
        {
            $where .= " AND TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_CREACION <= '".$fecha_final." 23:59:59'";
        }
        if ($pagina != 'null' && $registros_pagina != 'null' ) 
        {
            $limit = " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
        }

        $ordenes_venta = $database->query("SELECT 
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`ID` AS `ID`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`CODIGO_INTERNO` AS `CODIGO`,
                                                    `TBL_NODUM_COMERCIAL_CLIENTES`.`ID` AS `ID_CLIENTE`,
                                                    `TBL_NODUM_COMERCIAL_CLIENTES`.`NOMBRE` AS `CLIENTE`,
                                                    `TBL_SUPERADMIN_USUARIOS`.`ID` AS `ID_AGENTE`,
                                                    `TBL_SUPERADMIN_USUARIOS`.`NOMBRE` AS `AGENTE`,
                                                    `TBL_NODUM_INVENTARIO_ALMACENES`.`ID` AS `ID_ALMACEN`,
                                                    `TBL_NODUM_INVENTARIO_ALMACENES`.`NOMBRE_ALMACEN` AS `ALMACEN`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`FECHA_CREACION` AS `CREADO`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`FECHA_PROGRAMADA_ENVIO` AS `PROGRAMADO`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`FECHA_ESTIMADA_LLEGADA` AS `ESTIMADO_LLEGADA`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`FECHA_RECEPCION` AS `RECIBIDO`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`STATUS` AS `STATUS`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`DETALLE_CARGADO` AS `DETALLE_CARGADO`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`TIPO_INTENCION_PAGO`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`COMENTARIOS`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`PRECIOS_Y_UNIDADES`                                         
                                                FROM 
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA` 
                                                INNER JOIN 
                                                    `TBL_NODUM_COMERCIAL_CLIENTES` 
                                                    ON `TBL_NODUM_VENTAS_ORDENES_VENTA`.`ID_CLIENTE` = `TBL_NODUM_COMERCIAL_CLIENTES`.`ID` 
                                                LEFT JOIN
                                                    `TBL_SUPERADMIN_USUARIOS` 
                                                    ON `TBL_NODUM_VENTAS_ORDENES_VENTA`.`ID_AGENTE` = `TBL_SUPERADMIN_USUARIOS`.`ID`
                                                INNER JOIN
                                                    `TBL_NODUM_INVENTARIO_ALMACENES` 
                                                    ON `TBL_NODUM_VENTAS_ORDENES_VENTA`.`ID_ALMACEN_SALIDA` = `TBL_NODUM_INVENTARIO_ALMACENES`.`ID`                                                                                         
                                                WHERE
                                                    ".$where."
                                                GROUP BY 
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`ID`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`CODIGO_INTERNO`,
                                                    `TBL_NODUM_COMERCIAL_CLIENTES`.`ID`,
                                                    `TBL_NODUM_COMERCIAL_CLIENTES`.`NOMBRE`,
                                                    `TBL_NODUM_INVENTARIO_ALMACENES`.`ID`,
                                                    `TBL_NODUM_INVENTARIO_ALMACENES`.`NOMBRE_ALMACEN`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`FECHA_CREACION`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`FECHA_PROGRAMADA_ENVIO`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`FECHA_ESTIMADA_LLEGADA`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`FECHA_RECEPCION`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`DETALLE_CARGADO`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`TIPO_INTENCION_PAGO`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`COMENTARIOS`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`PRECIOS_Y_UNIDADES`,
                                                    `TBL_NODUM_VENTAS_ORDENES_VENTA`.`ID_AGENTE`
                                                ORDER BY 
                                                    `ID` DESC
                                                ".$limit.";"
        )->fetchAll( PDO::FETCH_ASSOC );
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000016 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $num_ordenes = count($ordenes_venta);         

        return true;
    }, true); 

    if(!$mensaje_error) 
    {
        $response = [
                        "response" => "success",
                        "title" => "Órdenes de venta obtenidos correctamente",
                        "message" => "Las órdenes de venta fueron obtenidos exitosamente",
                        "data" =>   [
                                        data => $ordenes_venta,
                                        NUM_ORDENES => $num_ordenes
                                    ]
                    ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/ordenes_venta/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener las órdenes de venta!",
                            "message" => "Hubo un problema interno al intentar obtener las órdenes de venta. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener las órdenes de venta!",
                            "message" => "Hubo un problema interno al intentar obtener las órdenes de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));

}, $entidad."_get_all_ordenes_venta");

// **************************************************************************************************
// ******************************* CLIENTES *********************************************************
// **************************************************************************************************

// =============== GET ALL CLIENTES ================== 
$router->map( 'GET', "$entidad/all_clientes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
                
        $data = $database->select(
                                    "TBL_NODUM_COMERCIAL_CLIENTES",
                                    "*",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => "0",
                                        'ORDER' => ['NOMBRE' => 'ASC',]
                                    ]
        );       

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000017 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true); 

    if ($respuesta)
    {                             
        $response = [
                        "response" => "success", 
                        "title" => "Todos los clientes fueron obtenidos correctamente.", 
                        "message" => "La lista de clientes fue obtenida exitosamente.",
                        "data" => $data                 
                    ];  
    }     
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/all_clientes/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener la lista de clientes!",
                            "message" => "Hubo un problema interno al intentar obtener la lista de clientes. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener la lista de clientes!",
                            "message" => "Hubo un problema interno al intentar obtener la lista de clientes. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_get_all_clientes");

// =============== ACTUALIZAR DATOS GENERALES DE ORDEN DE VENTA ================== 
$router->map('PUT', "$entidad/actualizar/orden_venta/", function(){
    global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

    $orden_venta = file_get_contents('php://input');
    $orden_venta = json_decode($orden_venta, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($orden_venta, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources)
    {

        if(!$orden_venta) 
        {
            $codigo_error = "SOP-000013";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $orden_actual = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA", ["STATUS", "ID_ALMACEN_SALIDA", "ID_AGENTE"], ["ID" => $orden_venta['ID']]);
        $estado_actual = $orden_actual['STATUS'];
        $almacen_actual = $orden_actual['ID_ALMACEN_SALIDA'];

        if($estado_actual !== 'CREADA' && $orden_venta["ID_ALMACEN_SALIDA"] !== $almacen_actual)
        {
            $codigo_error = "SOP-000014";
            $mensaje_error = "No se puede modificar el almacén si la orden no está en estado 'CREADA'.";
            $tipo_error = "VALIDACION DE ESTADO";
            return false;
        }

        if($orden_venta["STATUS"] !== $estado_actual)
        {
            $codigo_error = "SOP-000015";
            $mensaje_error = "No se puede modificar el estado de la orden.";
            $tipo_error = "VALIDACION DE ESTADO";
            return false;
        }

        $resultado = $database -> update(   "TBL_NODUM_VENTAS_ORDENES_VENTA",
                                                [
                                                    "ID_CLIENTE" => $orden_venta["ID_CLIENTE"],
                                                    "ID_ALMACEN_SALIDA" => $orden_venta["ID_ALMACEN_SALIDA"],
                                                    "ID_AGENTE" => $orden_venta["ID_AGENTE"],
                                                    "FECHA_PROGRAMADA_ENVIO" => $orden_venta["FECHA_PROGRAMADA_ENVIO"],
                                                    "FECHA_ESTIMADA_LLEGADA" => $orden_venta["FECHA_ESTIMADA_LLEGADA"],
                                                    "FECHA_RECEPCION" => $orden_venta["FECHA_RECEPCION"],
                                                    "COMENTARIOS" => $orden_venta["COMENTARIOS"],
                                                    "STATUS" => $orden_venta["STATUS"],
                                                    "TIPO_INTENCION_PAGO" => $orden_venta["TIPO_INTENCION_PAGO"],
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ],
                                                [
                                                    'ID' => $orden_venta['ID']
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000018 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($orden_venta["STATUS"] == "CONFIRMADA")
        {            
            $data_productos = $database->select(
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", 
                                        [
                                            "[><]TBL_NODUM_VENTAS_ORDENES_VENTA" => ["ID_ORDEN_SALIDA" => "ID"],
                                            "[><]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                            
                                        ],
                                        [                    
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ID",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA",
                                            
                                        ],
                                        [
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_ORDEN_SALIDA" => $orden_venta['ID'],
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ARCHIVADO" => "0",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO" => "0",
                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = 'BDS-000032 || ' . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach($data_productos as $producto)
            {
                $buscar_producto = $database->has(
                                                    "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                                    [
                                                        "ID_PRODUCTO" => $producto["ID"],
                                                        "ID_ALMACEN" => $orden_venta["ID_ALMACEN_SALIDA"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
                                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = 'BDS-000033 || ' . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                
                if($buscar_producto)
                {
                    $database->update(
                                        "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                        [                                            
                                            "PRECIO_REFERENCIA" => $producto["PRECIO_REFERENCIA"],
                                            "COSTO_REFERENCIA" => $producto["COSTO_REFERENCIA"],                                            
                                        ],
                                        [
                                        
                                            "ID_PRODUCTO" => $producto["ID"],
                                            "ID_ALMACEN" => $orden_venta["ID_ALMACEN_SALIDA"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                            
                                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) 
                    {
                        $codigo_error = 'BDS-000034 || ' . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
                else
                {
                    $database->insert(
                                        "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ALMACEN" => $orden_venta["ID_ALMACEN_SALIDA"],
                                            "EXISTENCIAS" => 0,
                                            "ID_PRODUCTO" => $producto["ID"],
                                            "PRECIO_REFERENCIA" => $producto["PRECIO_REFERENCIA"],
                                            "COSTO_REFERENCIA" => $producto["COSTO_REFERENCIA"]
                                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) 
                    {
                        $codigo_error = 'BDS-000035 || ' . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }                
            }            
        }   
        
        if($orden_actual["ID_AGENTE"] != $orden_venta["ID_AGENTE"]){

            $info_agente = $database->get("TBL_NODUM_USUARIOS_ROL",            
                        [
                            "[><]TBL_NODUM_ROLES" => ["ID_ROL" => "ID"],
                            "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
                        ],
                        [
                            "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                            "TBL_SUPERADMIN_USUARIOS.USUARIO",
                            "TBL_SUPERADMIN_USUARIOS.EMAIL",
                            "TBL_NODUM_USUARIOS_ROL.ID",
                            "TBL_NODUM_USUARIOS_ROL.ID_ROL",
                            "TBL_NODUM_ROLES.NOMBRE_ROL",
                            "TBL_NODUM_ROLES.AGENTE_VENTAS"
                        ],
                        [
                            "TBL_NODUM_USUARIOS_ROL.ID_USUARIO" => $orden_venta["ID_AGENTE"],
                            "TBL_NODUM_ROLES.ID_INSTANCIA" => $INSTANCIA, 
                            "TBL_NODUM_ROLES.ARCHIVADO" => 0,
                            "TBL_NODUM_ROLES.AGENTE_VENTAS" => 1                                      
                        ]
            );

            $error_info = $database->error();

            if($error_info[2])
            {
                $codigo_error = "BDS-000006";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $info_cotizacion = $database->get("TBL_NODUM_VENTAS_COTIZACIONES",            
                                            "*",
                                            [
                                                "ID" => $data["ID_COTIZACION"],
                                                "ID_INSTANCIA" => $INSTANCIA, 
                                                "ARCHIVADO" => 0                              
                                            ]
            );

            $error_info = $database->error();

            if($error_info[2])
            {
                $codigo_error = "BDS-000006";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                            [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                            ],
                                            "*", 
                                            [
                                            "ID_INSTANCIA" => $INSTANCIA, 
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_COTIZACION_APROBADA", 
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                            ]
            );

            $error_info = $database->error();

            if($error_info[2])
            {
                $codigo_error = "BDS-000006";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $data_template['info'] = json_decode($data_template['VALOR'], true);

            if(!is_null($data_template['info'])) {

                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'noreplay@clevertechnology.com.mx',
                                'Name' => $data_template['info']['name']
                            ],
                            'To' => [
                                [
                                    'Email' => $info_agente["EMAIL"],
                                ]
                            ],
                            'TemplateID' => $data_template['info']['template_id'],
                            'TemplateLanguage' => true,
                            'Subject' => $data_template['info']['asunto'],
                            'Variables' => [
                                "enlace" => $data_template['info']['enlace'],
                                "descripcion" => "Se le ha asignado la orden de venta: ".$info_orden["CODIGO_INTERNO"]." para visualizar el contenido de esta ingresa al sitio e inicia sesión.",
                            ]
                        ]
                    ]
                ];        

                $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
                $envio_response = $email_result->getData()['Messages'][0];                

                if($envio_response['Status'] !== 'success') {
                    $codigo_error = "SOP-000007";
                    $mensaje_error = "No se logró enviar un correo a " . $info_agente["EMAIL"];
                    $tipo_error = "ENVIO DE CORREO";
                    return false;
                } 

            }
        }

        return true;
    }, true);
    
    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Orden de venta actualizada correctamente.", 
                        "message" => "Orden de venta actualizada.",                        
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PUT::/actualizar/orden_venta/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos actualizar la orden de venta!",
                            "message" => "Hubo un problema interno al intentar actualizar la orden. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos actualizar la orden de venta!",
                            "message" => "Hubo un problema interno al intentar actualizar la orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_actualizar_orden_venta");

// ******************************************************************************************
// ************************** VISTA INDIVIDUAL ORDEN DE VENTA *******************************
// ******************************************************************************************

// ==================== GET ORDEN BY ID ===================== 
$router->map('GET', "$entidad/orden_by_id/", function () {
    global $database, $INSTANCIA;

    $id_orden = $_REQUEST["id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($id_orden, &$data, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA) 
    {

        if(!$id_orden) 
        {
            $codigo_error = "SOP-000014";
            $mensaje_error = "No se recibió el ID de la orden";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if (!($database->has("TBL_NODUM_VENTAS_ORDENES_VENTA", ["ID" => $id_orden]))) 
        {
            $codigo_error = "SOP-000015";
            $mensaje_error = "No se ha podido encontrar el registro con ID: " . $id_orden . ".";
            $tipo_error = "DATA NO VALIDA";
            return false;
        } 
            
        $data = $database->get('TBL_NODUM_VENTAS_ORDENES_VENTA',
                                    [
                                        '[>]TBL_NODUM_COMERCIAL_CLIENTES' => ['ID_CLIENTE' => 'ID'],
                                        '[>]TBL_NODUM_INVENTARIO_ALMACENES' => ['ID_ALMACEN_SALIDA' => 'ID'],
                                        '[>]TBL_NODUM_CATALOGO_TIPOS_CUENTAS' => ['TIPO_INTENCION_PAGO' => 'ID'],
                                        "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
                                        "[>]TBL_SUPERADMIN_USUARIOS(AGENTE)" => ["TBL_NODUM_VENTAS_ORDENES_VENTA.ID_AGENTE" => "ID"],
                                    ],
                                    [
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.ID',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.CODIGO_INTERNO',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_CREACION',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_PROGRAMADA_ENVIO',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_ESTIMADA_LLEGADA',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_RECEPCION',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_ACTUALIZACION',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.STATUS(ESTADO)',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.ID_AGENTE',
                                        'AGENTE.NOMBRE(AGENTE)',
                                        'TBL_NODUM_COMERCIAL_CLIENTES.NOMBRE(NOMBRE_CLIENTE)',
                                        'TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN',
                                        'TBL_NODUM_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO_PAGO)',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.COMENTARIOS',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA.DETALLE_CARGADO',
                                        'TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_CREACION)',
                                    ], 
                                    [
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID" => $id_orden,
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ARCHIVADO" => 0
                                    ]
                                );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000019 || ' . $error_info[1];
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
                        "title" => "¡Orden obtenida correctamente!", 
                        "message" => "La orden de venta fue obtenida con éxito." ,
                        "data" => $data
                    ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/orden_by_id/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No se encontró la orden!",
                            "message" => "Hubo un problema interno al obtener los detalles de la orden de venta. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No se encontró la orden!",
                            "message" => "Hubo un problema interno al obtener los detalles de la orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "get_orden_by_id");

// ==================== GET DETALLES PRODUCTOS BY ID DE ORDEN DE VENTA ===================== 
$router->map('GET', "$entidad/detalles_by_id/", function () {
    global $database, $INSTANCIA;

    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $id_orden = $_REQUEST['id'];

    $where = [
        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_ORDEN_SALIDA" => $id_orden,
        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ARCHIVADO" => 0
    ];

    if ($pagina != null) {
        $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $respuesta = $database->action(function($database) use (&$data, &$total_descuento, &$total_obtenido, &$codigo_error, &$mensaje_error, $where, $INSTANCIA, $id_orden)
    {
        $data = $database->select('TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE',
                                    [
                                        '[>]TBL_NODUM_INVENTARIO_PRODUCTOS' => ['ID_PRODUCTO' => 'ID'],
                                        '[>]TBL_NODUM_ORDENES_INCIDENCIA' => ['ID_INCIDENCIA' => 'ID']
                                    ],
                                    [
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID',
                                        'TBL_NODUM_INVENTARIO_PRODUCTOS.ID(ID_PRODUCTO)',
                                        'TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO',
                                        'TBL_NODUM_INVENTARIO_PRODUCTOS.SKU',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_SOLICITADA',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_ENVIADA',
                                        'SUBTOTAL_ENVIADA' => Medoo\Medoo::raw('(CANTIDAD_ENVIADA * PRECIO_VENTA_PUBLICO) - DESCUENTO_EFECTIVO'),
                                        'SUBTOTAL_SOLICITADA' => Medoo\Medoo::raw('(CANTIDAD_SOLICITADA * PRECIO_VENTA_PUBLICO) - DESCUENTO_EFECTIVO'),
                                        'SUBTOTAL' => Medoo\Medoo::raw('COALESCE(CANTIDAD_ENVIADA, CANTIDAD_SOLICITADA, 0) * (PRECIO_VENTA_PUBLICO - DESCUENTO_EFECTIVO)'),
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.PRECIO_VENTA_PUBLICO',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_EFECTIVO',
                                        'TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_PORCENTUAL',
                                    ], 
                                    $where
        );
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000020 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $totales = $database->query("SELECT
                                        SUM(CASE WHEN ARCHIVADO = 0 THEN DESCUENTO_EFECTIVO ELSE 0 END) AS total_descuento,
                                        CASE
                                            WHEN CANTIDAD_ENVIADA > 0 THEN SUM( (CANTIDAD_ENVIADA * PRECIO_VENTA_PUBLICO) ) - SUM(DESCUENTO_EFECTIVO)
                                            ELSE SUM(CANTIDAD_SOLICITADA * PRECIO_VENTA_PUBLICO) - SUM(DESCUENTO_EFECTIVO)
                                            END AS total_obtenido

                                        FROM TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE
                                        WHERE ID_ORDEN_SALIDA = ".$database->quote($id_orden)."
                                        AND ID_INSTANCIA = ".$database->quote($INSTANCIA)."
                                        AND ARCHIVADO = 0;"
        )->fetch( PDO::FETCH_ASSOC );
            
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000020 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        } 
        
        $total_descuento = (int)$totales['total_descuento'];
        $total_obtenido = (int)$totales['total_obtenido'];

        return true;
    }, true);
    
    if(!$mensaje_error) 
    {
            $response = [
                        "response" => "success",
                        "title" => "¡Los detalles de la orden fueron obtenidos correctamente!", 
                        "message" => "Detalles de la orden de venta fueron obtenidos con éxito." ,
                        "data" =>   [
                                        "data" => $data,
                                        "total" => count($data),
                                        "total_descuento" => $total_descuento,
                                        "total_obtenido" => $total_obtenido                                       
                                    ]
                    ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/detalles_by_id/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No se encontró la orden!",
                            "message" => "Hubo un problema interno al obtener los detalles de la orden de venta. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No se encontró la orden!",
                            "message" => "Hubo un problema interno al obtener los detalles de la orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "get_detalles_productos_by_id_orden");

// ==================== GET DETALLES ORDEN VENTA BY ID ===================== 
$router->map('GET', "$entidad/detalle_orden_venta/", function () {
    global $database, $INSTANCIA;

    $id_orden = $_REQUEST["id"];

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error,&$orden, &$cliente, &$producto, $id_orden)
    {
        if(!$id_orden) 
        {
            $codigo_error = "SOP-000016";
            $mensaje_error = "No se recibió el ID de la orden";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $orden = $database -> select("TBL_NODUM_VENTAS_ORDENES_VENTA", 
                                    [
                                        "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN_SALIDA" => "ID"],
                                        "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
                                        "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID_CLIENTE",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID_ALMACEN_SALIDA",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.CODIGO_INTERNO",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_PROGRAMADA_ENVIO",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_ESTIMADA_LLEGADA",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_RECEPCION",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_CREACION",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.COMENTARIOS",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.STATUS",
                                        "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                        "TBL_NODUM_INVENTARIO_ALMACENES.DIRECCION_ALMACEN",
                                        "TBL_SUPERADMIN_USUARIOS.NOMBRE (AUTORIZO)",
                                        "TBL_SUPERADMIN_USUARIOS.EMAIL (EMAIL_AUTORIZO)",
                                        "TBL_SUPERADMIN_INSTANCIAS.TITULO(NEGOCIO)",
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID" => $id_orden,
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000021 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(count($orden) == 0)
        {
            $codigo_error = "SOP-000017";
            $mensaje_error = "No se ha podido encontrar el registro.";
            $tipo_error = "DATA NO ENCONTRADA";
            return false;
        }

        $cliente = $database->select("TBL_NODUM_COMERCIAL_CLIENTES", "*", ["ID" => $orden[0]["ID_CLIENTE"]]);

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000022 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(count($cliente) == 0)
        {
            $codigo_error = "SOP-000018";
            $mensaje_error = "No se ha podido encontrar el registro.";
            $tipo_error = "DATA NO ENCONTRADA";
            return false;
        }

        $producto = $database -> select("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE",
                                        [
                                            "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                                        ],
                                        [
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID",
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_PRODUCTO",
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_SOLICITADA",
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_ENVIADA",
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.COSTO_INDIVIDUAL",
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.PRECIO_VENTA_PUBLICO",
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_EFECTIVO",
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_PORCENTUAL",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR (PROVEEDOR)"
                                        ],
                                        [
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_ORDEN_SALIDA" => $id_orden,
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000023 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(count($producto) == 0)
        {
            $codigo_error = "SOP-000019";
            $mensaje_error = "No se ha podido encontrar el producto.";
            $tipo_error = "DATA NO ENCONTRADA";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error) 
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Los detalles de la orden fueron obtenidos correctamente!", 
                        "message" => "Detalles de la orden de venta fueron obtenidos con éxito." ,
                        "data" =>   [
                                        "orden" =>  $orden,
                                        "cliente" => $cliente,
                                        "producto" => $producto
                                    ]
                    ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/detalles_orden_venta/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No se encontró la orden!",
                            "message" => "Hubo un problema interno al obtener los detalles de la orden de venta. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No se encontró la orden!",
                            "message" => "Hubo un problema interno al obtener los detalles de la orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "get_detalle_orden_venta_by_id");

// ==================== GET PRODUCTOS DE ORDEN DE VENTA BY ID ===================== 
$router->map( 'GET', "$entidad/orden_venta/productos/", function() {
    global $database, $INSTANCIA, $USUARIO;
    
    $id_orden = $_REQUEST["id_orden"];

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$productos, $id_orden)
    {
        if (empty($id_orden))
        {
            $codigo_error = "SOP-000019";
            $mensaje_error = "Falta el ID de la orden de venta";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        
        $productos = $database -> select("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE",
                                            [
                                                "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                                "[>]TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN" => ["TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_PRODUCTO" => "ID_PRODUCTO"]
                                            ],
                                            [
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID",
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_PRODUCTO",
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_ORDEN_SALIDA",
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_SOLICITADA(CANTIDAD)",
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.PRECIO_VENTA_PUBLICO(PRECIO_VENTA)",
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_PORCENTUAL",
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_EFECTIVO",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.IMAGEN",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.UNIDAD_MEDIDA",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.TIPO",
                                                "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS" // Existencias desde la tabla de inventario
                                            ],
                                            [
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_INSTANCIA"=>$INSTANCIA,
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ARCHIVADO" => 0,
                                                "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_ORDEN_SALIDA" => $id_orden
                                            ]);
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000024 || " . $error_info[1];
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
                        "title" => "Productos por orden de venta",
                        "message" => "Todos los produtos de la orden de venta fueron obtenidas",
                        "data" => $productos
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/orden_venta/productos/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "Error al obtener los productos",
                            "message" => "Hubo un problema interno al obtener los productos de la orden de venta. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los productos",
                            "message" => "No se pudieron encontrar los productos para está instancia: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));

}, $entidad."get_productos_orden_venta_by_id");

// ==================== POST AGREGAR PRODUCTOS A ORDEN DE VENTA ===================== 
$router->map('POST', "$entidad/orden_venta/agregar_productos/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id) 
    {    

        if(!$data) 
        {
            $codigo_error = "SOP-000020";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
    
            if(!($database->has("TBL_NODUM_VENTAS_ORDENES_VENTA", ["ID" => $data["ID_ORDEN_SALIDA"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"]))) 
            {
                $codigo_error = "SOP-000021";
                $mensaje_error = "La cotización con ID: ".$data["ID_ORDEN_SALIDA"]." no existe";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }
    
            if(!($database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", ["ID" => $data["ID_PRODUCTO"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]))) 
            {
                $codigo_error = "SOP-000022";
                $mensaje_error = "El producto con ID: " . $data["ID_PRODUCTO"] ." no existe en la instancia actual";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            if($database->has("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", ["ID_ORDEN_SALIDA" => $data["ID_ORDEN_SALIDA"], "ID_PRODUCTO" => $data["ID_PRODUCTO"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0])) 
            {
                return "warning";
            }

            $database->insert("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ORDEN_SALIDA" => $data["ID_ORDEN_SALIDA"],
                                            "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                                            "CANTIDAD_SOLICITADA" => $data["CANTIDAD"],
                                            "PRECIO_VENTA_PUBLICO" => $data["PRECIO_VENTA"],
                                            "COSTO_INDIVIDUAL" => $data["PRECIO_VENTA"],
                                            "DESCUENTO_PORCENTUAL" =>  isset($data["DESCUENTO_PORCENTUAL"]) ? $data["DESCUENTO_PORCENTUAL"] : NULL,
                                            "DESCUENTO_EFECTIVO" =>  isset($data["DESCUENTO_EFECTIVO"]) ? $data["DESCUENTO_EFECTIVO"] : NULL,
                                            "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                            "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                            "USUARIO_CREACION" => $USUARIO,
                                            "USUARIO_ACTUALIZACION" => $USUARIO,
                                            "ARCHIVADO" => 0
                                        ]
            );
        
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000025 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id = isset($data[0]["ID"]) ? $data[0]["ID"] : $database->id();
    
        return true;
    }, true);
    
    if ($respuesta === "warning") 
    {
        $response = 
        [
            "response" => "warning",
            "title" => "El producto ya fue ingresado",
            "message" => "El producto ya existe dentro de la orden de venta"
        ];
    } 
    else if (!$mensaje_error) 
    {
        $response = 
        [
            "response" => "success",
            "title" => "El producto se agregó correctamente",
            "message" => "El producto fue agregado exitosamente a la orden de venta",
            "data" => $id
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "orden_venta/agregar_productos/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error crear/editar el producto",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error crear/editar el producto",
                            "message" => "No se logró crear/editar el producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."post_orden_venta_agregar_producto");

//  ==================== PUT ELIMINADO LOGICO DE PRODUCTOS EN ORDEN DE VENTA ===================== 
$router->map('PUT', "$entidad/orden_venta/eliminar_producto/", function() {
    global $database, $INSTANCIA;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) 
    {    
        
        if(!$data) 
        {
            $codigo_error = "SOP-000023";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
    
        $database->update("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", 
                                        [
                                            "ARCHIVADO" => 1
                                        ],
                                        [
                                            "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                                            "ID_ORDEN_SALIDA" => $data["ID_ORDEN"],
                                            "ID" => $data["ID"],
                                            "ARCHIVADO" => 0,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000026 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);
    
    if (!$mensaje_error) 
    {
        $response = [
            "response" => "success",
            "title" => "Eliminacion exitosa",
            "message" => "El producto fue eliminado exitosamente de la orden de venta",
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "orden_venta/eliminar_producto/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar el producto",
                            "message" => "No se pudo concretar la acción. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar el producto",
                            "message" => "No se logró eliminar el producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."put_eliminado_orden_venta_producto");

// ==================== POST ACTUALIZAR ORDEN DE VENTA ===================== 
$router->map('POST', "$entidad/actualizar_orden_venta/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id, &$accion) 
    {    
        
        $claves_requeridas = ["PRODUCTOS"];
    
        if(!$data) 
        {
            $codigo_error = "SOP-000024";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
    
        foreach ($data["PRODUCTOS"] as $producto) 
        {
            if(!($database->has("TBL_NODUM_VENTAS_ORDENES_VENTA", ["ID" => $producto["ID_ORDEN_SALIDA"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"]))) 
            {
                $codigo_error = "SOP-000025";
                $mensaje_error = "La orden de venta con ID: ".$producto["ID_ORDEN_SALIDA"]." no existe";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }
    
            if(!($database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", ["ID" => $producto["ID_PRODUCTO"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]))) 
            {
                $codigo_error = "SOP-000026";
                $mensaje_error = "El producto con ID: " . $producto["ID_PRODUCTO"] ." no existe en la instancia actual";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            $database->update("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", 
                        [
                            "CANTIDAD_SOLICITADA" => $producto["CANTIDAD"],
                            "PRECIO_VENTA_PUBLICO" => $producto["PRECIO_VENTA"],
                            "DESCUENTO_PORCENTUAL" =>  isset($producto["DESCUENTO_PORCENTUAL"]) ? $producto["DESCUENTO_PORCENTUAL"] : NULL,
                            "DESCUENTO_EFECTIVO" =>  isset($producto["DESCUENTO_EFECTIVO"]) ? $producto["DESCUENTO_EFECTIVO"] : NULL,
                            "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                            "USUARIO_ACTUALIZACION" => $USUARIO,
                        ],
                        [ 
                            "ID_ORDEN_SALIDA" => $producto["ID_ORDEN_SALIDA"],
                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"]
                        ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = 'BDS-000027 || ' . $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }

        $database->update("TBL_NODUM_VENTAS_ORDENES_VENTA", 
                                [
                                    "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                ],
                                [ 
                                    "ID" => $data["PRODUCTOS"][0]["ID_ORDEN_SALIDA"]
                                ]
        );
    
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000028 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

    
        $id = isset($data[0]["ID"]) ? $data[0]["ID"] : $database->id();
        return true;
    }, true);
    
    if(!$mensaje_error) 
    {
        $response = 
        [
            "response" => "success",
            "title" => "Orden de venta actualizada con exito ",
            "message" => "Orden de venta actualizada",
            "data" => $id
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/actualizar_orden_venta/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar la orden de venta",
                            "message" => "No se pudo concretar la acción. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar la orden de venta",
                            "message" => "No se logró guardar la actualizacón de la orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));

}, $entidad."post_actualizar_orden_venta_producto");

// =============== GET SINGLE ORDEN SALIDA (USO ESPECIFICO PARA VALIDAR ORDEN DE SALIDA ANTES DE EJECUTARLA)==================
$router->map( 'GET', "$entidad/orden/salida/validar_dar_salida/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_orden = $_REQUEST["id_orden"];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_orden, &$data)
    {
        if(!$id_orden)
        {
            $mensaje_error = "No se recibió la orden";
            $codigo_error = "SOP-00027";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $data = $database->get(
                                "TBL_NODUM_VENTAS_ORDENES_VENTA", 
                                [
                                    "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                    "[><]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN_SALIDA" => "ID"],
                                ],
                                [
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.ID(ID)",
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.CODIGO_INTERNO(CODIGO)",
                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                    "TBL_NODUM_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                    "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_CREACION(CREADO)",
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_PROGRAMADA_ENVIO(SOLICITADO)",
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_ESTIMADA_LLEGADA(PROGRAMADO_RECIBIDO)",
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_ESTIMADA_LLEGADA(RECIBIDO)",
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.STATUS",
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.COMENTARIOS"
                                ],
                                [
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.ID" => $id_orden,
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA.ARCHIVADO" => "0"
                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00029 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        if(!$data) //Manejo de error si el intento es con una orden eliminada
        {            
            $mensaje_error = "Esta órden no existe, probablemente hubo pérdida de datos.";
            $codigo_error = "SOP-00028";
            $tipo_error = "PARAMETROS FALTANTES";
        }
        elseif($data["ARCHIVADO"] != 0)
        {            
            $mensaje_error = "Esta órden fue eliminada anteriormente.";
            $codigo_error = "SOP-00029";
            $tipo_error = "PARAMETROS FALTANTES";
        }
        else if($data["STATUS"] != "CREADA" && $data["STATUS"] != "CONFIRMADA" && $data["STATUS"] != "ENVIADA" && $data["STATUS"] != "TRANSPORTE" ) //Manejo de restricciones según los estados que presenta una orden
        {
            if($data["STATUS"] == "RECHAZADA")
            {                
                $mensaje_error = "¡No puedes cargarle detalle a una orden que ya fue rechazada!.";
                $codigo_error = "SOP-00030";
                $tipo_error = "PARAMETROS FALTANTES";
            }
            else
            {                
                $mensaje_error = "Esta orden no tiene un estado para darle salida.";
                $codigo_error = "SOP-00031";
                $tipo_error = "PARAMETROS FALTANTES";
            }
        }

        return true;
    }, true);
    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Orden cargada correctamente.", 
                        "message" => "Orden cargada.",
                        "data" => $data,        
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/orden/salida/validar_dar_salida/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener la orden de venta!",
                            "message" => "Hubo un problema interno al intentar obtener la orden de venta. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener la orden de venta!",
                            "message" => "Hubo un problema interno al intentar obtener la orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_get_single_orden_and_validar_dar_salida");

// =============== GET ALL CATALOGO INCIDENCIAS ==================
$router->map( 'GET', "$entidad/catalogo_incidencias/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $data = $database->select(
                                    "TBL_NODUM_ORDENES_CATALOGO_INCIDENCIAS",
                                    "*",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => "0",
                                        "TIPO" => "SALIDA",
                                        'ORDER' => ['ID' => 'ASC',]
                                    ]
        ); 
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00030 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }   
        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Catálogo incidencias cargado correctamente.", 
                        "message" => "Catálogo incidencias cargado.",
                        "data" => $data,        
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/catalogo_incidencias/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener el catálogo incidencias!",
                            "message" => "Hubo un problema interno al intentar obtener el catálogo incidencias. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener el catálogo incidencias!",
                            "message" => "Hubo un problema interno al intentar obtener el catálogo incidencias. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_get_catalogo_incidencias");

// =============== GET CATALOGO DE STATUS DE UNA ORDEN DE SALIDA  ==================
$router->map( 'GET', "$entidad/lista/status_ordenes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $data = $database->select(
                                    "TBL_NODUM_ORDENES_CATALOGO_STATUS",
                                    "*",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => "0",
                                        "TIPO" => "SALIDA",
                                        'ORDER' => ['ID' => 'ASC',]
                                    ]
        );   

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00031 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Status de órdenes cargado correctamente.", 
                        "message" => "Status de órdenes cargado.",
                        "data" => $data,        
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/lista/status_ordenes/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener los status de órdenes!",
                            "message" => "Hubo un problema interno al intentar obtener status de órdenes. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener los status de órdenes!",
                            "message" => "Hubo un problema interno al intentar obtener status de órdenes. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad."_get_lista_status_ordenes_salida");


$router->map('GET', "$entidad/get_tipo_cuentas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    
    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $data = [
                                ['ID' => 1, 'NOMBRE' => 'EFECTIVO'],
                                ['ID' => 2, 'NOMBRE' => 'DEPOSITO'],
                                ['ID' => 3, 'NOMBRE' => 'TRANSFERENCIA']
        ];

        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Tipos de cuentas.", 
                        "message" => "Tipos de cuentas cargadas.",
                        "data" => $data,        
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/get_tipo_cuentas/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener los tipos de cobro!",
                            "message" => "Hubo un problema interno al intentar obtener los tipos de cobro. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener los tipos de cobro!",
                            "message" => "Hubo un problema interno al intentar obtener los tipos de cobro. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad."_get_tipo_pagos");

// =============== GET CATALOGO DE STATUS DE CUENTAS  ==================
$router->map( 'GET', "$entidad/status_cuentas/", function(){
    global $database, $INSTANCIA;

    $lista_status = ['BORRADOR', 'CONFIRMADO', 'CANCELADO', 'PROCESO', 'PAGADO'];
    $response["response"] = "success";
    $response["data"] = $lista_status;

    print_r(json_encode($response));

}, $entidad."_get_status_cuentas");

// =============== GET CUENTAS POR COBRAR  ==================
$router->map( 'GET', "$entidad/cuentas_por_cobrar/", function(){

    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    //Lectura de parámetros de filtrado
    $status = $_REQUEST["status"];
    $busqueda = $_REQUEST["busqueda"];
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $fecha_incial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    // $id_orden_venta = $_REQUEST["id_orden_venta"];
    $tipo_cuenta = $_REQUEST["tipo_cuenta"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$status,  &$busqueda, &$cliente, &$almacen, &$fecha_incial, &$fecha_final, &$tipo_cuenta, &$pagina, &$registros_pagina, &$num_cuentas)
    {
        $where = 
        [
            "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ARCHIVADO" => "0",
            "ORDER" => ["TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID" => "DESC"]
        ];

        if($tipo_cuenta && $tipo_cuenta != 'null' && $tipo_cuenta != "")
        {
            $where["TBL_NODUM_CATALOGO_TIPOS_CUENTAS.ID"] = $tipo_cuenta;
        }
        if ($status != 'null' && $status != '')
        {
            $where["TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.STATUS"] = $status;
        }
        if($busqueda && $busqueda != 'null' && $busqueda != 'null' ) 
        {
            $busqueda = trim($busqueda);
            $busqueda = strtolower($busqueda);
            $busqueda = str_replace(
                ['á', 'é', 'í', 'ó', 'ú', 'à', 'è', 'ì', 'ò', 'ù', 'ä', 'ë', 'ï', 'ö', 'ü', 'â', 'ê', 'î', 'ô', 'û'],
                ['a', 'e', 'i', 'o', 'u', 'a', 'e', 'i', 'o', 'u', 'a', 'e', 'i', 'o', 'u', 'a', 'e', 'i', 'o', 'u'],
                $busqueda
            );
            $where = [
                "AND" => [
                    "OR" => [
                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID[~]" => $busqueda,
                        "TBL_NODUM_VENTAS_ORDENES_VENTA.CODIGO_INTERNO[~]" => $busqueda,
                        "TBL_NODUM_VENTAS_ORDENES_VENTA.CODIGO_INTERNO" => ($busqueda === 'sin orden de compra') ? null : $busqueda
                    ]
                ]
            ];
        }
        if ($cliente != 'null' && $cliente != '')
        {
            $where["TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID_CLIENTE"] = $cliente;
        }
        if ($almacen != 'null' && $almacen != '')
        {
            $where["TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID_ALMACEN"] = $almacen;
        }
        if ($fecha_incial != 'null' && $fecha_incial != "")
        {
            $where["TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
        }
        if ($fecha_final != 'null' && $fecha_final != "" )
        {
            $where["TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
        }
        if ($pagina != 'null' && $registros_pagina != 'null' )
        {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }
        
        $data = $database->select(  
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                    [
                                        "[><]TBL_NODUM_CATALOGO_TIPOS_CUENTAS" => ["ID_TIPO" => "ID"],
                                        "[><]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                        "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                        "[>]TBL_NODUM_VENTAS_ORDENES_VENTA" => ["ID_ORDEN_SALIDA" => "ID"]
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID",
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID_CLIENTE",
                                        "TBL_NODUM_COMERCIAL_CLIENTES.RAZON_SOCIAL(CLIENTE)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.CODIGO_INTERNO(ORDEN)",
                                        "TBL_NODUM_CATALOGO_TIPOS_CUENTAS.ID(ID_TIPO_CUENTA)",
                                        "TBL_NODUM_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO)",
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID_ALMACEN",
                                        "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.MONTO_TOTAL",
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.MONTO_PAGABLE",
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.SALDO",
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.STATUS",
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.FECHA_CREACION",
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.FECHA_ACTUALIZACION",
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.DETALLABLE"
                                    ],
                                    $where
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00033 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $num_cuentas = count($data);

        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Cuentas por cobrar.", 
                        "message" => "Cuentas por cobrar cargadas.",
                        "data" => $data,        
                        "NUM_CUENTAS" => $num_cuentas,        
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/cuentas_por_cobrar/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener las cuentas por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener las cuentas por cobrar. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener las cuentas por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener las cuentas por cobrar. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_all_cuentas_x_cobrar");

// =============== INSERTAR CUENTA POR COBRAR SIN ORDEN DE VENTA LIGADA  ==================
$router->map( 'POST', "$entidad/cuenta_por_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO;
        
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $cuenta_por_cobrar = file_get_contents('php://input');
    $cuenta_por_cobrar = json_decode($cuenta_por_cobrar, true);

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$cuenta_por_cobrar)
    {
        
        $database->insert(
                            "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CLIENTE" => $cuenta_por_cobrar["ID_CLIENTE"],
                                "ID_ALMACEN" => $cuenta_por_cobrar["ID_ALMACEN"],
                                "ID_TIPO" => $cuenta_por_cobrar["ID_TIPO"],
                                "MONTO_TOTAL" => $cuenta_por_cobrar["MONTO_TOTAL"],
                                "MONTO_PAGABLE" => $cuenta_por_cobrar["MONTO_TOTAL"],
                                "SALDO" => $cuenta_por_cobrar["MONTO_TOTAL"],
                                "STATUS" => $cuenta_por_cobrar["STATUS"],
                                "DETALLABLE" => "0",
                                "USUARIO_CREACION" => $USUARIO,
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00034 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_cuenta_insertada = $database -> id();

        $cuenta_bd = $database -> get(
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                        "*",
                                        [
                                            "ID" => $id_cuenta_insertada,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => "0"
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00035 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $database -> insert(
                                "TBL_NODUM_VENTAS_BITACORA_MOVIMIENTOS_CUENTAS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CUENTA_POR_COBRAR" =>  $id_cuenta_insertada,
                                    "MONTO_PAGABLE_ANTERIOR" => "0",
                                    "MONTO_PAGABLE_NUEVO" => $cuenta_bd["MONTO_PAGABLE"],
                                    "SALDO_ANTERIOR" => "0",
                                    "MONTO_MOVIMIENTO" =>  $cuenta_bd["SALDO"],
                                    "SALDO_NUEVO" => $cuenta_bd["SALDO"],
                                    "STATUS_NUEVO" => $cuenta_por_cobrar["STATUS"],
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ]
        );
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00036 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "¡Cuenta creada correctamente!", 
                        "message" => "Registro exitoso de la cuenta.",                                                
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/cuenta_por_cobrar/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos registrar la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar registrar la cuenta por cobrar. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos registrar la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar registrar la cuenta por cobrar. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_insert_cuenta_por_cobrar");


// =============== ACTUALIZAR CUENTA POR COBRAR  ==================
$router->map( 'PUT', "$entidad/cuenta_por_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO;
        
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $cuenta_por_cobrar = file_get_contents('php://input');
    $cuenta_por_cobrar = json_decode($cuenta_por_cobrar, true);

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$cuenta_por_cobrar)
    {           
        $cuenta = $database->has("TBL_NODUM_VENTAS_CUENTAS_X_COBRAR", ["ID" => $cuenta_por_cobrar["ID"], "ARCHIVADO" => "0"]);
        
        if(!$cuenta)
        {
            $mensaje_error = "La cuenta con ID: " . $cuenta_por_cobrar["ID"] . " no existe o ha sido eliminada anteriormente.";
            $codigo_error = "SOP-00032";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $cuenta_bd = $database->get( 
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                    "*",
                                    [
                                        "ID" => $cuenta_por_cobrar["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => "0"
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00037 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $saldo_anterior = $cuenta_bd["SALDO"];        
        $pagable_anterior = $cuenta_bd["MONTO_PAGABLE"];        
        $status_anterior = $cuenta_bd["STATUS"];

        $monto_abonado_actual = floatval($cuenta_bd["MONTO_PAGABLE"]) - floatval($cuenta_bd["SALDO"]);

        if($monto_abonado_actual > floatval($cuenta_por_cobrar["MONTO_PAGABLE"]))
        {            
            $mensaje_error = "El monto pagable no puede ser menor que lo ya abonado a la cuenta, contacte a su departamento financiero.";
            $codigo_error = "SOP-00033";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $status_cuenta = $cuenta_por_cobrar["STATUS"];
        
        if($monto_abonado_actual == floatval($cuenta_por_cobrar["MONTO_PAGABLE"]))
        {
            $status_cuenta = "PAGADO";
        }

        $saldo = $cuenta_por_cobrar["MONTO_PAGABLE"] - $monto_abonado_actual;

        $database->update(
                            "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                            [
                                "MONTO_PAGABLE" => $cuenta_por_cobrar["MONTO_PAGABLE"],
                                "SALDO" => $saldo,
                                "STATUS" => $status_cuenta,
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ],
                            [
                                "ID" => $cuenta_por_cobrar["ID"],
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00038 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $cuenta_bd = $database->get(
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                        "*",
                                        [
                                            "ID" => $cuenta_por_cobrar["ID"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => "0"
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00039 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        

        $saldo_nuevo = $cuenta_bd["SALDO"];
        $pagable_nuevo = $cuenta_bd["MONTO_PAGABLE"];
        $movimiento = floatval($pagable_anterior) - floatval($pagable_nuevo);
        $movimiento = $movimiento < 0? (-1 * $movimiento) : $movimiento;
        $status_nuevo = $cuenta_bd["STATUS"];

        $database->insert(
                            "TBL_NODUM_VENTAS_BITACORA_MOVIMIENTOS_CUENTAS",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CUENTA_POR_COBRAR" => $cuenta_por_cobrar["ID"],
                                "MONTO_PAGABLE_ANTERIOR" => $pagable_anterior,
                                "MONTO_PAGABLE_NUEVO" => $pagable_nuevo,
                                "SALDO_ANTERIOR" => $saldo_anterior,
                                "MONTO_MOVIMIENTO" =>  $movimiento,
                                "SALDO_NUEVO" => $saldo_nuevo,
                                "STATUS_ANTERIOR" => $status_anterior,
                                "STATUS_NUEVO" => $status_nuevo,
                                "USUARIO_MOVIMIENTO" => $USUARIO,
                                "USUARIO_CREACION" => $USUARIO,
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00040 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "¡Cuenta actualizada correctamente!", 
                        "message" => "Actualización exitosa de la orden.",                                                
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PUT::/cuenta_por_cobrar/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos actualizar la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar actualizar la cuenta por cobrar. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos actualizar la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar actualizar la cuenta por cobrar. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_update_cuenta_por_cobrar");

// ==================== GET CUENTA POR COBRAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_cobrar/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_cuenta = $_REQUEST["id_cuenta"];
    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_cuenta, &$data)
    { 

        if(!$id_cuenta)
        {
            $mensaje_error = "No se ingresó un id de orden de venta.";
            $codigo_error = "SOP-00034";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $data = $database->get(
                                "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                [
                                    "[><]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                    "[>]TBL_NODUM_VENTAS_ORDENES_VENTA" => ["ID_ORDEN_SALIDA"=> "ID"],
                                    "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN"=> "ID"],
                                    "[><]TBL_NODUM_CATALOGO_TIPOS_CUENTAS" => ["ID_TIPO"=> "ID"],
                                    "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_CREACION)" => ["USUARIO_CREACION"=> "ID"],
                                    "[>]TBL_SUPERADMIN_USUARIOS(USUARIO_ACTUALIZACION)" => ["USUARIO_ACTUALIZACION"=> "ID"],
                                ],
                                [
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID",
                                    "CODIGO_INTERNO" => Medoo\Medoo::raw("COALESCE(TBL_NODUM_VENTAS_ORDENES_VENTA.CODIGO_INTERNO, 'GENERAL')"),
                                    "TBL_NODUM_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                    "ALMACEN" => Medoo\Medoo::raw("COALESCE(TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN, 'GENERAL')"),
                                    "TBL_NODUM_CATALOGO_TIPOS_CUENTAS.NOMBRE(TIPO_CUENTA)",
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.MONTO_TOTAL",
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.MONTO_PAGABLE",
                                    "MONTO_COBRADO" => Medoo\Medoo::raw("TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.MONTO_PAGABLE - TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.SALDO"),
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.SALDO",
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.STATUS",
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.FECHA_CREACION",
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.FECHA_ACTUALIZACION",
                                    "USUARIO_CREACION" => Medoo\Medoo::raw("COALESCE(USUARIO_CREACION.NOMBRE, 'SISTEMA')"),
                                    "USUARIO_ACTUALIZACION" => Medoo\Medoo::raw("COALESCE(USUARIO_ACTUALIZACION.NOMBRE, 'SISTEMA')")
                                ],
                                [
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID" => $id_cuenta,
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR.ARCHIVADO" => 0
                                ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00041 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$data)
        {            
            $codigo_error = "SOP-000035";
            $mensaje_error = "La cuenta no se puede leer, fue eliminada o intenta acceder por un medio no autorizado";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Detalle de orden de venta cargado.", 
                        "message" => "Detalle de orden de venta exitoso.",                                                
                        "data" => $data,                                                
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/cuenta_por_cobrar/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener la cuenta por cobrar. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener la cuenta por cobrar. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
        print_r(json_encode($response));
}, $entidad."_get_cuenta_por_cobrar_by_id");

// ==================== GET ALL INGRESOS DE CUENTA POR COBRAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_cobrar/ingresos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_cuenta = $_REQUEST["id_cuenta"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_cuenta, &$pagina, &$registros_pagina, &$data, &$monto_total)
    {
        if(!$id_cuenta)
        {
            $mensaje_error = "No se ingresó un id de orden de venta.";
            $codigo_error = "SOP-00036";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $data = $database->select(
                                    "TBL_NODUM_VENTAS_INGRESOS",
                                    [
                                        "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION"=> "ID"],
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_INGRESOS.ID",
                                        "TBL_NODUM_VENTAS_INGRESOS.DESCRIPCION",
                                        "TBL_NODUM_VENTAS_INGRESOS.REFERENCIA",
                                        "TBL_NODUM_VENTAS_INGRESOS.MONTO",
                                        "TBL_NODUM_VENTAS_INGRESOS.FORMA",
                                        "TBL_NODUM_VENTAS_INGRESOS.FECHA_CREACION",
                                        "TBL_NODUM_VENTAS_INGRESOS.FECHA_MOVIMIENTO",
                                        "TBL_NODUM_VENTAS_INGRESOS.USUARIO_CREACION",
                                        "USUARIO_CREACION" => Medoo\Medoo::raw("COALESCE(TBL_SUPERADMIN_USUARIOS.NOMBRE, 'SISTEMA')"),
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_INGRESOS.ID_CUENTA_POR_COBRAR" => $id_cuenta,
                                        "TBL_NODUM_VENTAS_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_NODUM_VENTAS_INGRESOS.ARCHIVADO" => 0,                                   
                                        "ORDER" => ["TBL_NODUM_VENTAS_INGRESOS.FECHA_CREACION" => "DESC"]
                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00042 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $monto_total = $database->sum(
                                        "TBL_NODUM_VENTAS_INGRESOS",
                                        "MONTO",
                                        [
                                            "TBL_NODUM_VENTAS_INGRESOS.ID_CUENTA_POR_COBRAR" => $id_cuenta,
                                            "TBL_NODUM_VENTAS_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_VENTAS_INGRESOS.ARCHIVADO" => 0
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00043 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);    

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Ingresos de orden de venta cargado.", 
                        "message" => "Ingresos de orden de venta exitoso.",                                                
                        "data" => $data,                          
                        "monto_total" => $monto_total ? $monto_total : 0                                              
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/cuenta_por_cobrar/ingresos/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener los ingresos de la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener los ingresos de la cuenta por cobrar. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener los ingresos de la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener los ingresos de la cuenta por cobrar. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_get_ingresos_from_cuenta_por_cobrar_by_id");

// ==================== GET ALL MOVIMIENTOS DE CUENTA POR PAGAR BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_cobrar/movimientos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $id_cuenta = $_REQUEST["id_cuenta"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_cuenta, &$pagina, &$registros_pagina, &$data, &$monto_total)
    {
        if(!$id_cuenta)
        {
            $mensaje_error = "No se ingresó un id de orden de venta.";
            $codigo_error = "SOP-00037";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $where = [
            "T_BITACORA.ID_CUENTA_POR_COBRAR" => $id_cuenta,
            "T_BITACORA.ID_INSTANCIA" => $INSTANCIA,
            "T_BITACORA.ARCHIVADO" => 0,
            "ORDER" => ["T_BITACORA.FECHA_CREACION" => "ASC"]
        ];

        if ($pagina != 'null' && $registros_pagina != 'null' )
        {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $data = $database->select(
                                    "TBL_NODUM_VENTAS_BITACORA_MOVIMIENTOS_CUENTAS(T_BITACORA)",
                                    [
                                        "[>]TBL_SUPERADMIN_USUARIOS(T_USU_CREACION)" => ["T_BITACORA.USUARIO_CREACION" => "ID"],
                                        "[>]TBL_SUPERADMIN_USUARIOS(T_USU_ACTUALIZACION)" => ["T_BITACORA.USUARIO_ACTUALIZACION" => "ID"],
                                    ],
                                    [
                                        'T_BITACORA.MONTO_PAGABLE_ANTERIOR',
                                        'T_BITACORA.MONTO_PAGABLE_ANTERIOR',
                                        'T_BITACORA.MONTO_PAGABLE_NUEVO',
                                        'T_BITACORA.SALDO_ANTERIOR',
                                        'T_BITACORA.SALDO_NUEVO',
                                        'T_BITACORA.STATUS_ANTERIOR',
                                        'T_BITACORA.STATUS_NUEVO',
                                        'T_BITACORA.MONTO_MOVIMIENTO',

                                        "MOVIMIENTO" => Medoo\Medoo::raw("
                                                                            CASE
                                                                                WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR = 0 AND T_BITACORA.MONTO_PAGABLE_NUEVO > 0 
                                                                                    AND T_BITACORA.STATUS_ANTERIOR IS NULL 
                                                                                    THEN 'Creación de la cuenta'
                                                                                WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR != T_BITACORA.MONTO_PAGABLE_NUEVO 
                                                                                    AND T_BITACORA.SALDO_ANTERIOR != T_BITACORA.SALDO_NUEVO 
                                                                                    THEN 'Actualización de la cuenta y ajuste de saldos'
                                                                                WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR != T_BITACORA.MONTO_PAGABLE_NUEVO 
                                                                                    THEN 'Actualización de la cuenta'
                                                                                WHEN T_BITACORA.STATUS_ANTERIOR = 'BORRADOR' AND T_BITACORA.STATUS_NUEVO = 'CONFIRMADO' 
                                                                                    THEN 'Confirmación de la cuenta'
                                                                                WHEN T_BITACORA.SALDO_ANTERIOR > T_BITACORA.SALDO_NUEVO && T_BITACORA.RESUMEN LIKE '%devolucion%' 
                                                                                    THEN 'Abono/ajuste al saldo de la cuenta por devolución'
                                                                                WHEN T_BITACORA.SALDO_ANTERIOR > T_BITACORA.SALDO_NUEVO THEN 'Abono a la cuenta'
                                                                                WHEN T_BITACORA.STATUS_NUEVO = 'CANCELADO' AND T_BITACORA.STATUS_ANTERIOR != 'CANCELADO' 
                                                                                    THEN 'Cancelación de la cuenta'
                                                                                WHEN T_BITACORA.STATUS_NUEVO = 'PAGADO' AND T_BITACORA.STATUS_ANTERIOR != 'PAGADO' 
                                                                                    THEN 'Saldado total de la cuenta'
                                                                                WHEN T_BITACORA.MONTO_PAGABLE_ANTERIOR = T_BITACORA.MONTO_PAGABLE_NUEVO 
                                                                                    AND T_BITACORA.SALDO_NUEVO = T_BITACORA.SALDO_ANTERIOR 
                                                                                    AND T_BITACORA.STATUS_ANTERIOR = T_BITACORA.STATUS_NUEVO AND T_BITACORA.MONTO_MOVIMIENTO = 0 
                                                                                    THEN 'Subida de archivos'
                                                                                WHEN T_BITACORA.STATUS_NUEVO != T_BITACORA.STATUS_ANTERIOR 
                                                                                    THEN 'Actualización manual de status'
                                                                                ELSE 'Otros movimientos'
                                                                            END
                                                                        "),

                                        'T_BITACORA.RESUMEN',
                                        'T_BITACORA.COMENTARIOS',
                                        'T_BITACORA.FECHA_MOVIMIENTO',
                                        'T_BITACORA.FECHA_CREACION',
                                        'T_BITACORA.FECHA_ACTUALIZACION',
                                        'T_USU_CREACION.NOMBRE(USUARIO_CREACION)',
                                        'T_USU_ACTUALIZACION.NOMBRE(USUARIO_ACTUALIZACION)'
                                    ],
                                    $where
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-00044 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);  
    
    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Movimientos de orden de venta cargado.", 
                        "message" => "Movimientos de orden de venta exitoso.",                                                
                        "data" => $data,                                                  
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/cuenta_por_cobrar/movimientos/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener los movimientos de la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener los movimientos de la cuenta por cobrar. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener los movimientos de la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener los movimientos de la cuenta por cobrar. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_get_all_movimientos_from_cuenta_por_cobrar_by_id");

// Agregar un cobro a orden de venta
$router->map( 'POST', "$entidad/agregar_cobro_a_cuenta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $ingreso = file_get_contents('php://input');
    $ingreso = json_decode($ingreso, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($ingreso, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {

        if(!$ingreso) 
        {
            $codigo_error = "SOP-000038";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if(!($database->has("TBL_NODUM_VENTAS_CUENTAS_X_COBRAR", ["ID" => $ingreso["ID_CUENTA_POR_COBRAR"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"])))
        {
            $codigo_error = "SOP-000039";
            $mensaje_error = "No se puede agregar un pago a la cuenta con ID: " . $ingreso["ID_CUENTA_POR_COBRAR"] . ", pues no existe o ha sido eliminada anteriormente.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if($ingreso["MONTO"] <= 0)
        {
            $codigo_error = "SOP-000040";
            $mensaje_error = "El monto es inválido, debes agregar un valor numérico positivo.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $saldo_anterior = 0;
        $saldo_nuevo = 0;
        $status_anterior = null;
        $status_nuevo = "NA";


        $cuenta_bd = $database -> get(  
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR", "*",
                                        [
                                            "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => "0"
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000045 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($cuenta_bd["DETALLABLE"] === null)
        {
            $database -> update(   
                                    "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                    [
                                        "DETALLABLE" => "0",
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    [
                                        "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000046 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $cuenta_bd["DETALLABLE"] = "0";
        }

        $saldo_anterior = $cuenta_bd["SALDO"];
        $status_anterior = $cuenta_bd["STATUS"];

        if($cuenta_bd["STATUS"] == "BORRADOR")
        {            
            $codigo_error = "SOP-000041";
            $mensaje_error = "Confirma la cuenta antes de agregar algún movimiento (ingreso) a la cuenta.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if($cuenta_bd["STATUS"] == "CANCELADO")
        {            
            $codigo_error = "SOP-000042";
            $mensaje_error = "Esta cuenta ha sido cancelada, no debes agregar ningún tipo de pago, contacta a tu departamento financiero.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }


        $restante = floatval($cuenta_bd["SALDO"]) - floatval($ingreso["MONTO"]);
        if($restante < 0)
        {            
            $codigo_error = "SOP-000043";
            $mensaje_error = "El monto no puede ser mayor al saldo de la cuenta (restan $".$cuenta_bd["SALDO"].").";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $status_nuevo = "PROCESO";
        if($restante == 0)
        {
            $status_nuevo = "PAGADO";
        }

        $database -> insert(   
                                "TBL_NODUM_VENTAS_INGRESOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CUENTA_POR_COBRAR" =>  $ingreso["ID_CUENTA_POR_COBRAR"],
                                    "MONTO" => $ingreso["MONTO"],
                                    "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                    "FORMA" => $ingreso["FORMA"],
                                    "REFERENCIA" => $ingreso["REFERENCIA"],
                                    "USUARIO_CREACION" => $USUARIO,
                                    "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s"),
                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000047 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_ingreso = $database -> id();
            
        
        
        //Inserción en la bitácora de movimientos en ingresos ligados a una cuenta
        $resumen = "Este es un ingreso proveniente de un cobro (ligado a una cuenta por cobrar), con un saldo de: $" . $ingreso["MONTO"];

        $database -> insert(  
                            "TBL_NODUM_VENTAS_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_INGRESO" => $id_ingreso,
                                "ID_CLIENTE" => $cuenta_bd["ID_CLIENTE"],
                                "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                "MONTO" => $ingreso["MONTO"],
                                "MONTO_ANTERIOR" => "0",
                                "MONTO_NUEVO" => $ingreso["MONTO"],
                                "TIPO_PAGO" => $ingreso["FORMA"],
                                "REFERENCIAS" => $ingreso["REFERENCIA"],
                                "RESUMEN" => $resumen,
                                "USUARIO_MOVIMIENTO" => $USUARIO,
                                "USUARIO_CREACION" => $USUARIO,
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s")
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000048 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        $database -> update(   
                                "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                [
                                    "SALDO[-]" => $ingreso["MONTO"],
                                    "STATUS" => $status_nuevo,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000049 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $cuenta_bd = $database -> get(  
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR", "*",
                                        [
                                            "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => "0"
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = "BDS-000050 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $saldo_nuevo = $cuenta_bd["SALDO"];
        $status_nuevo = $cuenta_bd["STATUS"];

        //Inserción en bitácora de movimientos en cuenta
        $database -> insert(   
                            "TBL_NODUM_VENTAS_BITACORA_MOVIMIENTOS_CUENTAS",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_CUENTA_POR_COBRAR" =>  $ingreso["ID_CUENTA_POR_COBRAR"],
                                "MONTO_PAGABLE_ANTERIOR" =>$cuenta_bd["MONTO_PAGABLE"],
                                "MONTO_PAGABLE_NUEVO" => $cuenta_bd["MONTO_PAGABLE"],
                                "SALDO_ANTERIOR" => $saldo_anterior,
                                "MONTO_MOVIMIENTO" => $ingreso["MONTO"],
                                "SALDO_NUEVO" => $saldo_nuevo,
                                "STATUS_ANTERIOR" => $status_anterior,
                                "STATUS_NUEVO" => $status_nuevo,
                                "USUARIO_MOVIMIENTO" => $USUARIO,
                                "USUARIO_CREACION" => $USUARIO,
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000051 || " . $error_info[1];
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
                        "title" => "¡Cuenta actualizada e ingreso registrado correctamente!", 
                        "message"=>"El saldo de tu cuenta se actualizó correctamente y el registro del ingreso fue guardado exitosamente."
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/cuenta_por_cobrar/movimientos/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "Error actualizar el ingreso",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response"=>"error", 
                            "title" => "¡No logramos actualizar la cuenta ni registrar el ingreso!", 
                            "message"=>"Hubo un problema interno al intentar actualizar tu cuenta y registrar el ingreso.<br> Código de error: <strong>".$codigo_error."</strong> <br>Mensaje: ".$mensaje_error." <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_insert_ingreso_agregar_cobro_a_cuenta");

// ==================== GET INFO GENERAL, DETALLADA Y ARCHIVOS DE INGRESO BY ID  ======================
$router->map('GET', "$entidad/cuenta_por_cobrar/ingreso_by_id/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_ingreso = $_REQUEST["id_ingreso"];
    

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_ingreso, &$data, &$detalles_ingreso)
    {
        $data = $database->get(
                                "TBL_NODUM_VENTAS_INGRESOS",
                                [
                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
                                ],
                                [
                                    'TBL_NODUM_VENTAS_INGRESOS.DESCRIPCION',
                                    'TBL_NODUM_VENTAS_INGRESOS.MONTO',
                                    'TBL_NODUM_VENTAS_INGRESOS.FORMA',
                                    'TBL_NODUM_VENTAS_INGRESOS.REFERENCIA',
                                    'TBL_NODUM_VENTAS_INGRESOS.FECHA_CREACION',
                                    'TBL_NODUM_VENTAS_INGRESOS.FECHA_MOVIMIENTO',
                                    'TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_CREACION)'
                                ],
                                [
                                    "TBL_NODUM_VENTAS_INGRESOS.ID" => $id_ingreso,
                                    "TBL_NODUM_VENTAS_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_NODUM_VENTAS_INGRESOS.ARCHIVADO" => 0
                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-00052 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            
            return false;
        }

        if (!$data)
        {            
            $codigo_error = "SOP-000044";
            $mensaje_error = "El ingreso buscado no pudo ser identificado, pudo haber sido eliminado o está intentando acceder sin permiso.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $detalles_ingreso = $database->select(
                                                "TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE(T_INGRESO_DETALLE)", // Alias para la tabla principal
                                                [               
                                                    "[><]TBL_NODUM_VENTAS_ORDENES_VENTA(T_ORDEN)" => ["T_INGRESO_DETALLE.ID_ORDEN_VENTA" => "ID"],
                                                    "[><]TBL_NODUM_COMERCIAL_CLIENTES(T_CLIENTE)" => ["T_ORDEN.ID_CLIENTE" => "ID"],
                                                    "[><]TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE(T_DETALLE_ORDEN)" => ["T_INGRESO_DETALLE.ID_PRODUCTO_SALIDA" => "ID"],
                                                    "[><]TBL_NODUM_INVENTARIO_PRODUCTOS(T_PRODUCTO)" => ["T_DETALLE_ORDEN.ID_PRODUCTO" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_CREACION)" => ["T_INGRESO_DETALLE.USUARIO_CREACION" => "ID"],
                                                    "[>]TBL_SUPERADMIN_USUARIOS(T_USU_ACTUALIZACION)" => ["T_INGRESO_DETALLE.USUARIO_ACTUALIZACION" => "ID"],
                                                ],
                                                [
                                                    'T_ORDEN.CODIGO_INTERNO(CODIGO_ORDEN)',
                                                    'T_CLIENTE.NOMBRE(CLIENTE)',
                                                    'T_PRODUCTO.SKU',
                                                    'T_PRODUCTO.NOMBRE_PRODUCTO',
                                                    'T_INGRESO_DETALLE.PIEZAS_COBRADAS',
                                                    'T_INGRESO_DETALLE.COSTO_PIEZA',
                                                    "SUBTOTAL" => Medoo\Medoo::raw("T_INGRESO_DETALLE.PIEZAS_COBRADAS * T_INGRESO_DETALLE.COSTO_PIEZA"),
                                                    'T_INGRESO_DETALLE.FECHA_CREACION',
                                                    'T_INGRESO_DETALLE.FECHA_ACTUALIZACION',
                                                    'T_USU_CREACION.NOMBRE(USUARIO_CREACION)',
                                                    'T_USU_ACTUALIZACION.NOMBRE(USUARIO_ACTUALIZACION)'
                                                ],
                                                [
                                                    "T_INGRESO_DETALLE.ID_INGRESO" => $id_ingreso,
                                                    "T_INGRESO_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                    "T_INGRESO_DETALLE.ARCHIVADO" => 0
                                                ]
        );
        
        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-00053 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response"=>"success", 
                        "title" => "¡Datos de detalle ingreso correctos!", 
                        "message"=>"Los datos del ingreso obtenidos correctamente.",
                        "data" => [
                                    "data" => $data,
                                    "detalles" => $detalles_ingreso
                        ]                        
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/cuenta_por_cobrar/ingreso_by_id/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos obtener el ingreso de la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener el ingreso de la cuenta por cobrar. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener el ingreso de la cuenta por cobrar!",
                            "message" => "Hubo un problema interno al intentar obtener el ingreso de la cuenta por cobrar. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_get_ingreso_by_id");

// =============== ACTUALIZAR STATUS DE ORDEN DE VENTA ================== 
$router->map('PUT', "$entidad/status/orden_venta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $orden_venta = file_get_contents('php://input');
    $orden_venta = json_decode($orden_venta, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($orden_venta, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO)
    {

        if(!$orden_venta) 
        {
            $codigo_error = "SOP-000045";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $estado_actual = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA", ["STATUS"], ["ID" => $orden_venta['ID']]);

        if($estado_actual["STATUS"] !== 'CREADA')
        {
            $codigo_error = "SOP-000046";
            $mensaje_error = "No se puede actualizar el estado si la orden no está en estado 'CREADA'.";
            $tipo_error = "VALIDACION DE ESTADO";
            return false;
        }

        $resultado = $database -> update(   "TBL_NODUM_VENTAS_ORDENES_VENTA",
                                                [
                                                    "STATUS" => $orden_venta["STATUS"],
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ],
                                                [
                                                    'ID' => $orden_venta['ID'],
                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                    'ARCHIVADO' => 0
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000053 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);
    
    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Actualizacion del status de orden de venta confirmada.", 
                        "message" => "Orden de venta actualizada.",                        
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PUT::/status/orden_venta/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        }, true);
        
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos actualizar el status de la orden de venta!",
                            "message" => "Hubo un problema interno al intentar actualizar la orden. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos actualizar  el status de la orden de venta!",
                            "message" => "Hubo un problema interno al intentar actualizar la orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_actualizar_status_orden_venta");


// =============== CONFIRMAR ORDEN DE VENTA ======================== 
$router->map('PUT', "$entidad/confirmar/orden_venta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_od = $_REQUEST["_id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($id_od, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO)
    {

        $orden_venta_existe= $database->has("TBL_NODUM_VENTAS_ORDENES_VENTA",
                                            [
                                                "ID" => $id_od,
                                                "ARCHIVADO" => 0,
                                                "DETALLE_CARGADO" => 1,
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "STATUS" => "CREADA"
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000053 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($orden_venta_existe)
        {
            $database -> update(   "TBL_NODUM_VENTAS_ORDENES_VENTA",
                                        [
                                            "STATUS" => "CONFIRMADA",
                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                        ],
                                        [
                                            'ID' => $id_od,
                                            'ID_INSTANCIA' => $INSTANCIA,
                                            'ARCHIVADO' => 0
                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = 'BDS-000053 || ' . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else
        {
            $estado_actual = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA",
                                                [
                                                    "ARCHIVADO",
                                                    "DETALLE_CARGADO",                                                
                                                    "STATUS"
                                                ],
                                                [
                                                    "ID" => $id_od,
                                                    "ID_INSTANCIA" => $INSTANCIA
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = 'BDS-000053 || ' . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            if($estado_actual["ARCHIVADO"] != 0)
            {
                $codigo_error = "SOP-000046";
                $mensaje_error = "No se puede actualizar el estado si la orden no existe.";
                $tipo_error = "VALIDACION DE ESTADO";
                return false;
            }
            elseif($estado_actual["STATUS"] !== 'CREADA')
            {
                $codigo_error = "SOP-000046";
                $mensaje_error = "No se puede actualizar el estado si la orden no está en estado 'CREADA'.";
                $tipo_error = "VALIDACION DE ESTADO";
                return false;
            }
            elseif($estado_actual["DETALLE_CARGADO"] !== 1)
            {
                $codigo_error = "SOP-000046";
                $mensaje_error = "No se puede actualizar el estado si la orden no tiene productos.";
                $tipo_error = "VALIDACION DE ESTADO";
                return false;
            }
        }

        return true;
    }, true);
    
    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Actualizacion del status de orden de venta confirmada.", 
                        "message" => "Orden de venta actualizada.",                    
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PUT::/confirmar/orden_venta/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        }, true);
        
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos actualizar el status de la orden de venta!",
                            "message" => "Hubo un problema interno al intentar actualizar la orden. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>",
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos actualizar  el status de la orden de venta!",
                            "message" => "Hubo un problema interno al intentar actualizar la orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",                            
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_confirmar_orden_venta");

// =============== CANCELAR ORDEN DE VENTA ========================

$router->map('PUT', "$entidad/cancelar/orden_venta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_od = $_REQUEST["_id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($id_od, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO)
    {

        $orden_venta_existe= $database->has("TBL_NODUM_VENTAS_ORDENES_VENTA",
                                            [
                                                "ID" => $id_od,
                                                "ARCHIVADO" => 0,
                                                "DETALLE_CARGADO" => 1,
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "STATUS" => "CREADA"
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDS-000053 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($orden_venta_existe)
        {
            $database -> update(   "TBL_NODUM_VENTAS_ORDENES_VENTA",
                                        [
                                            "STATUS" => "CANCELADA",
                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                        ],
                                        [
                                            'ID' => $id_od,
                                            'ID_INSTANCIA' => $INSTANCIA,
                                            'ARCHIVADO' => 0
                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = 'BDS-000053 || ' . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else
        {
            $estado_actual = $database->get("TBL_NODUM_VENTAS_ORDENES_VENTA",
                                                [
                                                    "ARCHIVADO",
                                                    "DETALLE_CARGADO",                                                
                                                    "STATUS"
                                                ],
                                                [
                                                    "ID" => $id_od,
                                                    "ID_INSTANCIA" => $INSTANCIA
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = 'BDS-000053 || ' . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            if($estado_actual["ARCHIVADO"] != 0)
            {
                $codigo_error = "SOP-000046";
                $mensaje_error = "No se puede actualizar el estado si la orden no existe.";
                $tipo_error = "VALIDACION DE ESTADO";
                return false;
            }
            elseif($estado_actual["STATUS"] !== 'CREADA')
            {
                $codigo_error = "SOP-000046";
                $mensaje_error = "No se puede actualizar el estado si la orden no está en estado 'CREADA'.";
                $tipo_error = "VALIDACION DE ESTADO";
                return false;
            }
        }

        return true;
    }, true);
    
    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Actualizacion del status de orden de venta a cancelada.", 
                        "message" => "Orden de venta actualizada.",                    
                    ];
    }
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "PUT::/cancelar/orden_venta/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
        }, true);
        
        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos actualizar el status de la orden de venta!",
                            "message" => "Hubo un problema interno al intentar actualizar la orden. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>",
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos actualizar  el status de la orden de venta!",
                            "message" => "Hubo un problema interno al intentar actualizar la orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",                            
                        ];
        }
    }

    print_r(json_encode($response));

}, $entidad."_cancelar_orden_venta");

//VALIDAR PERMISO PARA AGREGAR INGRESO DETALLADO
$router->map( 'GET', "$entidad/permiso_agregar_cobro_ingreso_a_cuenta_detallado/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_cuenta = $_REQUEST["id_cuenta"];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_cuenta, &$data)
    {
        $data = $database->get(
                                "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                "*",
                                [
                                    "ID" => $id_cuenta
                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-00054 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            
            return false;
        }

        if (!$data)
        {            
            $codigo_error = "SOP-000045";
            $mensaje_error = "Esta cuenta no existe o estás intentando acceder por un medio no oficial, estaremos monitoreando tu actividad.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        elseif($data["DETALLABLE"] != 1 && $data["DETALLABLE"] != null)
        {            
            $codigo_error = "SOP-000046";
            $mensaje_error = "Esta cuenta no puede tener ingresos detallados.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        elseif($data["STATUS"] != "CONFIRMADO" && $data["STATUS"] != "PROCESO")
        {
            if($data["STATUS"] == "BORRADOR")
            {                
                $codigo_error = "SOP-000047";
                $mensaje_error = "Confirma la cuenta primero para poder agregar un ingreso.";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            elseif($data["STATUS"] == "CANCELADO")
            {                
                $codigo_error = "SOP-000048";
                $mensaje_error = "Una cuenta que fue cancelada no puede tener ningún movimiento de dinero.";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            elseif($data["STATUS"] == "PAGADO")
            {                
                $codigo_error = "SOP-000049";
                $mensaje_error = "La cuenta ha sido saldada en su totalidad, si deseas detallar más ingresos, debes hacerlo desde otro apartado.";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            else
            {                
                $codigo_error = "SOP-000050";
                $mensaje_error = "Status de la cuenta desconocido.";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            
        }

        $data["CODIGO_ORDEN"] = $database->get(
                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA",
                                                        "CODIGO_INTERNO",
                                                        [
                                                            "ID" => $data["ID_ORDEN_SALIDA"]
                                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-00055 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            
            return false;
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Datos de cobro cargado correctamente.", 
                        "message" => "Datos de cobro cargados.",
                        "data" => $data
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/permiso_agregar_cobro_ingreso_a_cuenta_detallado/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No obtener los detalles de la orden!",
                            "message" => "Hubo un problema interno al intentar obtener los detalles de la orden. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];                        
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener los detalles de la orden!",
                            "message" => "Hubo un problema interno al intentar obtener los detalles de la orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_get_permiso_agregar_cobro_a_cuenta_detallado");

//GET DETALLE DE PRODUCTOS POR COBRAR EN INGRESO
$router->map( 'GET', "$entidad/detalle_productos_para_ingreso/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_cuenta = $_REQUEST["id_cuenta"];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_cuenta, &$data)
    {
        $cuenta_db = $database -> get(
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                        "*",
                                        [
                                            "ID" => $id_cuenta,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-00056 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            
            return false;
        }
        
        if(!$cuenta_db)
        {            
            $codigo_error = "SOP-000051";
            $mensaje_error = "Esta cuenta no existe o estás intentando acceder por un medio no oficial, estaremos monitoreando tu actividad.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        
        $data = $database->query("  SELECT TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID AS ID_DETALLE_SALIDA,
                                        TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_PRODUCTO,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.SKU,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                        TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.PRECIO_VENTA_PUBLICO AS COSTO_INDIVIDUAL,
                                        TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_SOLICITADA,                                        
                                        (TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_ENVIADA - COALESCE(SUM(TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS),0)) AS PIEZAS_COBRABLES,
                                        (0) AS COBRADOS,
                                        (0) AS SUBTOTAL
                                    
                                    FROM TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE
                                    
                                    INNER JOIN TBL_NODUM_INVENTARIO_PRODUCTOS 
                                        ON TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_PRODUCTO = TBL_NODUM_INVENTARIO_PRODUCTOS.ID
                                    
                                    LEFT JOIN TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE 
                                        ON TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID = TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA 
                                        AND TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE.ARCHIVADO = 0
                                    
                                    WHERE TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_ORDEN_SALIDA = '" . $cuenta_db['ID_ORDEN_SALIDA'] . "'
                                        AND TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_INSTANCIA = '" . $INSTANCIA . "'
                                        AND TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ARCHIVADO = 0
                                    
                                    GROUP BY
                                        TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID,
                                        TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_PRODUCTO,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.SKU,
                                        TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                        TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.PRECIO_VENTA_PUBLICO,
                                        TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_SOLICITADA,
                                        TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_ENVIADA
                                    
                                    HAVING PIEZAS_COBRABLES > 0
                                    
        ")->fetchAll(PDO::FETCH_ASSOC);
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-00057 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            
            return false;
        }        
        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Detalles de orden de venta exitosos.", 
                        "message" => "Datos de productos detallados correctamente.",
                        "data" => $data
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/detalle_productos_para_ingreso/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No obtener los detalles del producto!",
                            "message" => "Hubo un problema interno al intentar obtener los detalles del producto. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];                        
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener los detalles del producto!",
                            "message" => "Hubo un problema interno al intentar obtener los detalles del producto. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_get_detalle_productos_para_ingreso");

// POST COBRO DETALLADO DE UNA ODV
$router->map( 'POST', "$entidad/agregar/cobro_a_cuenta_detallado/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $ingreso = file_get_contents('php://input');
    $ingreso = json_decode($ingreso, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";


    $respuesta = $database->action(function($database) use ($ingreso, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {

        if(!$ingreso) 
        {
            $codigo_error = "SOP-000052";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if (!($database->has("TBL_NODUM_VENTAS_CUENTAS_X_COBRAR", ["ID" => $ingreso["ID_CUENTA_POR_COBRAR"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => "0"])))
        {
            $codigo_error = "SOP-000053";
            $mensaje_error = "No se puede agregar un pago a la cuenta con ID: " . $ingreso["ID_CUENTA_POR_COBRAR"] . ", pues no existe o ha sido eliminada anteriormente.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        if($ingreso["MONTO"] <=0)
        {
            $codigo_error = "SOP-000054";
            $mensaje_error = "El monto es inválido, debes agregar un valor numérico positivo.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $saldo_anterior = 0;
        $saldo_nuevo = 0;
        $status_anterior = null;
        $status_nuevo = "NA";
        
        $cuenta_bd = $database -> get(  
                                        "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR", "*",
                                        [
                                            "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => "0"
                                        ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = "BDS-000058 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($cuenta_bd["DETALLABLE"] === null)
        {
            $database -> update(
                                "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                [
                                    "DETALLABLE" => "1",
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000059 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $cuenta_bd["DETALLABLE"] = "1";
        }

        $saldo_anterior = $cuenta_bd["SALDO"];
        $status_anterior = $cuenta_bd["STATUS"];

        if($cuenta_bd["STATUS"] == "BORRADOR")
        {
            $codigo_error = "SOP-000055";
            $mensaje_error = "Confirma la cuenta antes de agregar algún movimiento (ingreso) a la cuenta";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if($cuenta_bd["STATUS"] == "CANCELADO")
        {
            $codigo_error = "SOP-000056";
            $mensaje_error = "Esta cuenta ha sido cancelada, no debes agregar ningún tipo de pago, contacta a tu departamento financiero";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }


        $restante = floatval($cuenta_bd["SALDO"]) - floatval($ingreso["MONTO"]);
        if($restante < 0)
        {
            $codigo_error = "SOP-000057";
            $mensaje_error = "El monto no puede ser mayor al saldo de la cuenta (restan $".$cuenta_bd["SALDO"].")";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $status_nuevo = "PROCESO";
        if($restante == 0){
            $status_nuevo = "PAGADO";
        }

        $resultado = $database -> insert(   
                                            "TBL_NODUM_VENTAS_INGRESOS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_CUENTA_POR_COBRAR" =>  $ingreso["ID_CUENTA_POR_COBRAR"],
                                                "MONTO" => $ingreso["MONTO"],
                                                "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                                "FORMA" => $ingreso["FORMA"],
                                                "REFERENCIA" => $ingreso["REFERENCIA"],
                                                "DETALLADO" => "1",
                                                "USUARIO_CREACION" => $USUARIO,
                                                "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s")
                                            ]
            );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = "BDS-000060 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_ingreso = $database -> id();

        $subtotal_detalle_productos = 0;        
        foreach ($ingreso["DETALLE_PRODUCTOS"] as $producto)
        {                     
            if( !( $database -> has("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", ["ID_INSTANCIA" => $INSTANCIA, "ID" =>  $producto["ID_DETALLE_SALIDA"], "ARCHIVADO" => "0"]) ) )
            {
                $codigo_error = "SOP-000058";
                $mensaje_error = "El ID de relación con el producto:".
                                    $database -> get("TBL_NODUM_INVENTARIO_PRODUCTOS", "NOMBRE_PRODUCTO", ["ID_INSTANCIA" => $INSTANCIA, "ID" =>  $producto["ID_PRODUCTO"]])
                                    ."del detalle de la orden de venta no pudo encontrarse, esto puede deberse a un intento de vulnerar el sistema";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            // Consulta se deja asi por que no se pudo generar el coalesce con medoo
            $producto_bd = $database->query("
                                            SELECT 
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_PRODUCTO,
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_INCIDENCIA,
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_SOLICITADA,
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_ENVIADA,
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.PRECIO_VENTA_PUBLICO,
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_PORCENTUAL,
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_EFECTIVO,
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.PRECIO_VENTA_PUBLICO,
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ARCHIVADO,
                                                COALESCE(TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0) AS CANTIDAD_COBRADA
                                            FROM 
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE
                                            LEFT JOIN 
                                                TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE 
                                            ON 
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID = TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA 
                                                AND TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_ORDEN_SALIDA = TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE.ID_ORDEN_VENTA
                                            WHERE 
                                                TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_INSTANCIA = ".$INSTANCIA." 
                                                AND TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ARCHIVADO = 0 
                                                AND TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID = ".$producto["ID_DETALLE_SALIDA"].""
            )->fetchAll(PDO::FETCH_ASSOC);

            $producto_bd = $producto_bd[0];            
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000061 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if (!$producto_bd)
            {
                $codigo_error = "SOP-000059";
                $mensaje_error = "Detalle de producto no encontrado";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }            
            if( ( intval($producto_bd["CANTIDAD_ENVIADA"]) - intval($producto_bd["CANTIDAD_COBRADA"])) < intval($producto["COBRADOS"]) )
            {
                $codigo_error = "SOP-000060";
                $mensaje_error = "Se están intentando cobrar más unidades de las permitidas (se permiten la cantidad enviada menos las devoluciones 
                                y restando las piezas ya cobradas del producto con id: <b>" . $producto_bd["ID_PRODUCTO"] ."</b>).";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            if(intval($producto["COBRADOS"]) < 0)
            {
                $codigo_error = "SOP-000061";
                $mensaje_error = "Estás intentando cobrar menos de 0 piezas en algún producto, revisa tu captura nuevamente";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            if(intval($producto["COBRADOS"]) > 0)
            {
                $database -> insert(   
                                        "TBL_NODUM_VENTAS_INGRESO_SALIDA_DETALLE",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_ORDEN_VENTA" =>  $cuenta_bd['ID_ORDEN_SALIDA'],
                                            "ID_INGRESO" => $id_ingreso,
                                            "ID_PRODUCTO_SALIDA" => $producto["ID_DETALLE_SALIDA"],
                                            "PIEZAS_COBRADAS" => $producto["COBRADOS"],
                                            "COSTO_PIEZA" => $producto_bd["PRECIO_VENTA_PUBLICO"],
                                            "USUARIO_CREACION" => $USUARIO,
                                            "USUARIO_ACTUALIZACION" => $USUARIO
                                        ]
                );
            }

            $subtotal_detalle_productos += intval($producto["COBRADOS"]) * floatval($producto_bd["PRECIO_VENTA_PUBLICO"]);
        }

        $dif_ingreso_subtotal = abs(floatval($ingreso["MONTO"]) - floatval($subtotal_detalle_productos));
        if($dif_ingreso_subtotal > 0.1) //0.5 es el umbral permitido de diferencia entre el cálculo del subtotal a detallar y el ingreso indicado es superado
        {
            $codigo_error = "SOP-000062";
            $mensaje_error = "El monto ingresado difiere del monto calculado por el detalle indicado por $ ".number_format($dif_ingreso_subtotal, 2).". Ajusta tu monto o el detalle (Se permite un máximo de 50 centavos de diferencia).";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        //Inserción del ingreso detallado ligado a una cuenta en la bitáctora 
        $resumen = "Este es un ingreso proveniente de un cobro detallado (ligado a una cuenta por cobrar) \n de una orden de venta, con un saldo de: $" . $ingreso["MONTO"];
            
        $database -> insert(  
                                "TBL_NODUM_VENTAS_BITACORA_MOVIMIENTOS_INGRESOS_EGRESOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_INGRESO" => $id_ingreso,
                                    "ID_CLIENTE" => $cuenta_bd["ID_CLIENTE"],
                                    "DESCRIPCION" => $ingreso["DESCRIPCION"],
                                    "MONTO" => $ingreso["MONTO"],
                                    "MONTO_ANTERIOR" => "0",
                                    "MONTO_NUEVO" => $ingreso["MONTO"],
                                    "TIPO_PAGO" => $ingreso["FORMA"],
                                    "REFERENCIAS" => $ingreso["REFERENCIA"],
                                    "RESUMEN" => $resumen,
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                    "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s")
                                ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000062 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resultado = $database -> update(   
                                            "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
                                            [
                                                "SALDO[-]" => $ingreso["MONTO"],
                                                "STATUS" => $status_nuevo,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000063 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $cuenta_bd = $database -> get(  
                                            "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR", "*",
                                            [
                                                "ID" => $ingreso["ID_CUENTA_POR_COBRAR"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => "0"
                                            ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000064 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $saldo_nuevo = $cuenta_bd["SALDO"];
            $status_nuevo = $cuenta_bd["STATUS"];

            //Inserción en bitácora de movimientos en cuenta
            $resultado = $database -> insert(   
                                                "TBL_NODUM_VENTAS_BITACORA_MOVIMIENTOS_CUENTAS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_CUENTA_POR_COBRAR" =>  $ingreso["ID_CUENTA_POR_COBRAR"],
                                                    "MONTO_PAGABLE_ANTERIOR" =>$cuenta_bd["MONTO_PAGABLE"],
                                                    "MONTO_PAGABLE_NUEVO" => $cuenta_bd["MONTO_PAGABLE"],
                                                    "SALDO_ANTERIOR" => $saldo_anterior,
                                                    "MONTO_MOVIMIENTO" => $ingreso["MONTO"],
                                                    "SALDO_NUEVO" => $saldo_nuevo,
                                                    "STATUS_ANTERIOR" => $status_anterior,
                                                    "STATUS_NUEVO" => $status_nuevo,
                                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = "BDS-000065 || " . $error_info[1];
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
                        "title" => "¡Cuenta actualizada correctamente, el ingreso quedó registrado!", 
                        "message"=>"El saldo de tu cuenta se ha actualizado y el ingreso junto con todo su detalle se registró exitosamente"
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
        {
            $database->insert(
                                "TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/agregar/cobro_a_cuenta_detallado/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" => "¡No logramos agregar el cobro!",
                            "message" => "Hubo un problema al intentar agregar el cobro detallado. ".$mensaje_error."<br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response"=>"error", 
                            "title" => "¡No logramos actualizar la cuenta ni registrar el ingreso!", 
                            "message"=>"Hubo un problema interno al intentar esta operación.<br> Código de error: <strong>".$codigo_error."</strong> <br>Mensaje: ".$mensaje_error." <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_insert_ingreso_agregar_cobro_a_cuenta_detallado");


// ================ GET PEDIDOS DE VENTAS SITIO ================
$router->map('GET', "$entidad/pedidos/ventas/sitio/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];
    $estatus = $_REQUEST["estatus"] ?? null;
    $almacen = $_REQUEST["almacen"] ?? null;
    $tipo = $_REQUEST["tipo"] ?? null;
    $export = $_REQUEST["export"] ?? null;  // Nuevo parámetro para exportación



    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$busqueda, &$estatus, &$almacen, &$tipo, &$export, &$lista_pedidos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $pagina, $registros_pagina)
    {
        $where =[
            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0,
            "ORDER" => ["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => "DESC"]
        ];

        if($estatus && $estatus != "" && $estatus != "null")
        {
            if(!isset($where["AND"])) {
                $where["AND"] = [];
            }
            $where["AND"]["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS"] = $estatus;
        }

        if($almacen && $almacen != "" && $almacen != "undefined" && $almacen != "null")
        {
            if(!isset($where["AND"])) {
                $where["AND"] = [];
            }
            $where["AND"]["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_ALMACEN"] = $almacen;
        }

        if($tipo && $tipo != "" && $tipo != "undefined" && $tipo != "null")
        {
            if(!isset($where["AND"])) {
                $where["AND"] = [];
            }
            $where["AND"]["TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO"] = $tipo;
        }

        if($busqueda && $busqueda != "" && $busqueda != "undefined" && $busqueda != "null")
        {
            $search_conditions = [
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID[~]" => $busqueda,
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_CARRITO[~]" => $busqueda,
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NOMBRE_CLIENTE[~]" => $busqueda,
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL[~]" => $busqueda,
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TELEFONO[~]" => $busqueda,
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO[~]" => $busqueda,
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS[~]" => $busqueda,
            ];
            
            // Agregar la búsqueda a las condiciones existentes
            if(!isset($where["AND"])) {
                $where["AND"] = [];
            }
            $where["AND"]["OR"] = $search_conditions;
        }

        if($pagina && $registros_pagina && !$export)  // No aplicar paginación si es exportación
        {
            $where["LIMIT"] = [($pagina - 1) * $registros_pagina, $registros_pagina];
        }

        // Para exportación, usar esta consulta 
        if($export) {
            $where_export = [
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0,
                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS" => ["PREPARANDO", "ENVIADO", "ENTREGADO"],
                "ORDER" => ["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => "DESC"]
            ];

            $lista_pedidos = $database->select("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                [
                    "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_ALMACEN" => "ID"],
                    "[>]TBL_NODUM_FACTURACION_FACTURA" => ["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => "ID_PEDIDO"]
                ],
                [
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_CARRITO", 
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NOMBRE_CLIENTE",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TELEFONO",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NUMERO_RASTREO",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.FECHA_CREACION",
                    "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                    "TBL_NODUM_FACTURACION_FACTURA.FOLIO_FACTURA(FOLIO_INTERNO_FACTURA)",
                    "TBL_NODUM_FACTURACION_FACTURA.ARCHIVADO(FACTURA_ARCHIVADO)"
                ],
                $where_export
            );
            
            // Limpiar y formatear datos
            foreach($lista_pedidos as &$pedido) {
                $pedido['TIPO_PEDIDO'] = $pedido['TIPO'] ?? '';
                $pedido['NOMBRE_ALMACEN'] = $pedido['NOMBRE_ALMACEN'] ?? 'N/A';
                $pedido['EMAIL'] = $pedido['EMAIL'] ?? '';
                $pedido['TELEFONO'] = $pedido['TELEFONO'] ?? '';
                $pedido['NUMERO_RASTREO'] = $pedido['NUMERO_RASTREO'] ?? '';
                $pedido['NOMBRE_CLIENTE'] = $pedido['NOMBRE_CLIENTE'] ?? '';
                $pedido['ESTATUS'] = $pedido['ESTATUS'] ?? '';
                $pedido['FECHA_CREACION'] = $pedido['FECHA_CREACION'] ?? '';
                if(isset($pedido['FACTURA_ARCHIVADO']) && $pedido['FACTURA_ARCHIVADO'] != 0)
                {
                    $pedido['FOLIO_INTERNO_FACTURA'] = '';
                }
                else
                {
                    $pedido['FOLIO_INTERNO_FACTURA'] = $pedido['FOLIO_INTERNO_FACTURA'] ?? '';
                }
            }
        } else {
            // Para consulta normal con JOINs y filtros completos
            $lista_pedidos = $database->select("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
            [
                "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_ALMACEN" => "ID"],
                "[>]TBL_NODUM_VENTAS_CARRITO" => ["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_CARRITO" => "ID"],
                "[>]TBL_NODUM_VENTAS_CUPONES" => ["TBL_NODUM_VENTAS_CARRITO.ID_CUPON" => "ID"],
                "[>]TBL_NODUM_FACTURACION_FACTURA" => ["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => "ID_PEDIDO"]
                ],
                [
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_CARRITO",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_ALMACEN",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NOTAS",
                    "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NOMBRE_CLIENTE",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TELEFONO", 
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NUMERO_RASTREO",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO(TIPO_PEDIDO)",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.FECHA_CREACION",
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.FECHA_ACTUALIZACION",
                    "TBL_NODUM_VENTAS_CUPONES.CUPON",
                    "TBL_NODUM_VENTAS_CUPONES.TIPO(TIPO_CUPON)",
                    "TBL_NODUM_VENTAS_CUPONES.VALOR(VALOR_CUPON)",
                    "TBL_NODUM_FACTURACION_FACTURA.FOLIO_FACTURA(FOLIO_INTERNO_FACTURA)",
                    "TBL_NODUM_FACTURACION_FACTURA.ARCHIVADO(FACTURA_ARCHIVADO)"
                ],
                $where
            );
            
            foreach($lista_pedidos as &$pedido)
            {
                if(isset($pedido['FACTURA_ARCHIVADO']) && $pedido['FACTURA_ARCHIVADO'] != 0)
                {
                    $pedido['FOLIO_INTERNO_FACTURA'] = '';
                }
            }
            unset($pedido);
        }
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000005 | ".$error_info[1];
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
                        "title" => "Pedidos obtenidos correctamente",
                        "message" => "Se obtuvieron todos los pedidos correctamente",
                        "data" => $lista_pedidos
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
                                    "RUTA_SERVICIO" => "GET::/pedidos/ventas/sitio/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                ]
            );
            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        },true);

        if(!$respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error los pedidos",
                            "message" => "No se pudo obtener la lista de los pedidos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error los pedidos",
                            "message" => "No se pudo obtener la lista de los pedidos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));


}, $entidad."get_all_pedidos_ventas_sitio");

// ================ GET DETALLES DE PEDIDOS DE VENTAS SITIO ================
$router->map('GET', "$entidad/pedidos/detalles/id/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_pedido = $_REQUEST["id_pedido"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$detalles_pedido, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $id_pedido, &$pedido, &$cupon_info)
    {
        if(!$id_pedido)
        {
            $codigo_error = "BDP-000004";
            $mensaje_error = "No se ha recibido el ID del pedido";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                [
                                    "[>]TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES" => ["ID_DIRECCION" => "ID"],
                                    "[><]TBL_NODUM_INVENTARIO_ALMACENES" => ["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_ALMACEN" => "ID"],
                                    "[>]TBL_NODUM_VENTAS_CARRITO" => ["TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_CARRITO" => "ID"]
                                ],
                                [
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_CARRITO",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_ALMACEN",
                                    "TBL_NODUM_VENTAS_CARRITO.ID_CUPON",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.ESTADO",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.MUNICIPIO",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.COLONIA",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.CALLE",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.NUMERO_INTERNO",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.NUMERO_EXTERNO",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.CODIGO_POSTAL",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.REFERENCIAS",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.CALLE_1",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.CALLE_2",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.INDICACIONES",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NOMBRE_CLIENTE",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TELEFONO",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NOTAS",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.COSTO_ENVIO",
                                    "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.FECHA_CREACION",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.FECHA_ACTUALIZACION",
                                ],
                                [
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $id_pedido,
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$pedido)
        {
            $codigo_error = "BDP-000006";
            $mensaje_error = "No se encontró el pedido solicitado";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if($pedido['ID_CUPON']) {
            $cupon_info = $database->get("TBL_NODUM_VENTAS_CUPONES",
                                        [
                                            "CUPON",
                                            "TIPO",
                                            "VALOR",
                                            "MINIMO_COMPRA",
                                            "MAXIMO_DESCUENTO"
                                        ],
                                        [
                                            "ID" => $pedido['ID_CUPON'],
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]);
            
            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDP-000007 | ".$error_info[1];
                $mensaje_error = "Error al obtener información del cupón: ".$error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        } else {
            $cupon_info = null;
        }

        $detalles_pedido = $database->select('TBL_NODUM_VENTAS_PEDIDOS_SITIO',
                                                [
                                                    '[>]TBL_NODUM_VENTAS_CARRITO_PRODUCTO' => ['ID_CARRITO' => 'ID_CARRITO'],
                                                    '[>]TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN' => [
                                                        'TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_ALMACEN' => 'ID_ALMACEN',
                                                        'TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_PRODUCTO' => 'ID_PRODUCTO'
                                                    ],
                                                    '[>]TBL_NODUM_INVENTARIO_PRODUCTOS' => ['TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_PRODUCTO' => 'ID']
                                                ],
                                                [
                                                    'TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID(ID_PEDIDO)',
                                                    'TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID(ID_CARRITO_DETALLE)',
                                                    'TBL_NODUM_INVENTARIO_PRODUCTOS.SKU',
                                                    'TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID(ID_PRODUCTO_ALMACEN)',
                                                    'TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO',
                                                    'TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD(CANTIDAD_SOLICITADA)',
                                                    'CANTIDAD_A_ENVIAR' => Medoo\Medoo::raw(
                                                        'CASE 
                                                            WHEN TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS >= TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD 
                                                            THEN TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD 
                                                            ELSE TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS 
                                                        END'
                                                    ),
                                                    'ESTADO' => Medoo\Medoo::raw(
                                                        "CASE 
                                                            WHEN TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_ALMACEN
                                                            THEN null
                                                            ELSE 'No existe en este almacén'
                                                        END"
                                                    ),
                                                    'CANTIDAD' => Medoo\Medoo::raw("'0'"),
                                                    'TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS',
                                                    'TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO(PRECIO)',
                                                    'SUBTOTAL' => Medoo\Medoo::raw("'0'")
                                                ],
                                                [
                                                    'TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID' => $id_pedido,
                                                    'TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA' => $INSTANCIA,
                                                    'TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO' => 0,
                                                    'TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO' => 0
                                                ]
        );
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000005 | ".$error_info[1];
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
                        "title" => "Pedidos obtenidos correctamente",
                        "message" => "Se obtuvieron todos los pedidos correctamente",
                        "data" => [
                                "info_pedido" => $pedido, 
                                "detalles_productos" => $detalles_pedido,
                                "cupon" => $cupon_info
                            ]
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
                                    "RUTA_SERVICIO" => "GET::/pedidos/ventas/sitio/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                ]
            );
            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        },true);

        if(!$respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error los pedidos",
                            "message" => "No se pudo obtener la lista de los pedidos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error los pedidos",
                            "message" => "No se pudo obtener la lista de los pedidos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."get_all_pedidos_detalles_id");

// ================ POST CAMBIAR ESTATUS PEDIDO A ENTREGADO ================
$router->map('POST', "$entidad/pedidos/ventas/entregado/", function(){
    global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

    $id_pedido = $_REQUEST["id_pedido"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $id_pedido, $USUARIO, $mailjet, $mailjet_resources)
    {

        $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                [
                                    "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                ],
                                [
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO",
                                    "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NUMERO_RASTREO",
                                ],
                                [
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $id_pedido,
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0
                                ]
        );
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($pedido["ESTATUS"] != "ENVIADO")
        {
            $codigo_error = "SOP-000063";
            $mensaje_error = "El pedido no puede ser marcado como entregado, pues no tiene estatus de ENVIADO";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if($pedido["ESTATUS"] == "ENTREGADO")
        {
            $codigo_error = "SOP-000064";
            $mensaje_error = "El pedido ya fue marcado como entregado anteriormente";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $resultado = $database -> update(   
                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                            [
                                                "ESTATUS" => "ENTREGADO",
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID" => $id_pedido,
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000066 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                                ],
                                                "*",
                                                [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_COTIZACION",
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000009";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //Mensaje de envío por correo
        $data_message = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                                ],
                                                "*",
                                                [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "MENSAJES_NOTIFICACION_PEDIDOS",
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000009";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $data_template['info'] = json_decode($data_template['VALOR'], true);
        $data_message['info'] = json_decode($data_message['VALOR'],true);
        if(!is_null($data_template['info']))
        {
            $descripcion = "";
            if($pedido["TIPO"] == "ENVÍO")
            {
                $descripcion = $data_message['info']['ENTREGADO']. " Número de pedido: " . $id_pedido . " con Clave de Rastreo: " . $pedido["NUMERO_RASTREO"];
            }
            else if($pedido["TIPO"] == "PICKUP")
            {
                $descripcion = $data_message['info']['ENTREGADO']. " Número de pedido: " . $id_pedido . " en la sucursal " . $pedido["NOMBRE_ALMACEN"];
            }
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => $data_template['info']['name']
                        ],
                        'To' => [
                            [
                                'Email' => $pedido['EMAIL'],
                            ]
                        ],
                        'TemplateID' => $data_template['info']['template_id'],
                        'TemplateLanguage' => true,
                        'Subject' => "Confirmación de entrega de pedido",
                        'Variables' => [
                            "enlace" => "",
                            "descripcion" => $descripcion
                        ]
                    ]
                ]
            ];
            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];
            if($envio_response['Status'] !== 'success') {
                $codigo_error = "SOP-000007";
                $mensaje_error = "No se logró enviar un correo a " . $pedido["EMAIL"];
                $tipo_error = "ENVIO DE CORREO";
                return false;
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Pedido actualizado correctamente",
                        "message" => "El pedido fue marcado como entregado correctamente"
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
                                    "RUTA_SERVICIO" => "POST::/pedidos/ventas/entregado/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                ]
            );
            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        },true);

        if(!$respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el pedido",
                            "message" => "No se pudo actualizar el pedido, debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el pedido",
                            "message" => "No se pudo actualizar el pedido, debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));


}, $entidad."post_cambiar_estatus_entregado");

// ================ POST ACTUALIZAR DETALLE DE PEDIDO A CANCELADO ================
$router->map('POST', "$entidad/pedidos/ventas/cancelar/", function(){
    global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;

    $id_pedido = $_REQUEST["id_pedido"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $id_pedido, $USUARIO, $mailjet, $mailjet_resources)
    {

        $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                [
                                    "ESTATUS",
                                    "EMAIL",
                                    "NUMERO_RASTREO"
                                ],
                                [
                                    "ID" => $id_pedido,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
        );
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($pedido["ESTATUS"] != "PREPARANDO")
        {
            $codigo_error = "SOP-000063";
            $mensaje_error = "El pedido no puede ser cancelado, pues no tiene estatus de PREPARANDO";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $resultado = $database -> update(   
                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                            [
                                                "ESTATUS" => "CANCELADO",
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID" => $id_pedido,
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000066 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                                ],
                                                "*",
                                                [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_COTIZACION",
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000009";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //Mensaje de envío por correo
        $data_message = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                                ],
                                                "*",
                                                [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "MENSAJES_NOTIFICACION_PEDIDOS",
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000009";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $data_template['info'] = json_decode($data_template['VALOR'], true);
        $data_message['info'] = json_decode($data_message['VALOR'],true);
        if(!is_null($data_template['info']))
        {
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => $data_template['info']['name']
                        ],
                        'To' => [
                            [
                                'Email' => $pedido['EMAIL'],
                            ]
                        ],
                        'TemplateID' => $data_template['info']['template_id'],
                        'TemplateLanguage' => true,
                        'Subject' => "Confirmación de cancelación de pedido",
                        'Variables' => [
                            "enlace" => "",
                            "descripcion" => $data_message['info']['CANCELADO']. " Con el número de pedido: " . $id_pedido,
                        ]
                    ]
                ]
            ];
            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];
            if($envio_response['Status'] !== 'success') {
                $codigo_error = "SOP-000007";
                $mensaje_error = "No se logró enviar un correo a " . $pedido["EMAIL"];
                $tipo_error = "ENVIO DE CORREO";
                return false;
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Pedido actualizado correctamente",
                        "message" => "El pedido fue marcado como cancelado correctamente"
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
                                    "RUTA_SERVICIO" => "POST::/pedidos/ventas/cancelar/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                ]
            );
            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        },true);

        if(!$respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el pedido",
                            "message" => "No se pudo actualizar el pedido, debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el pedido",
                            "message" => "No se pudo actualizar el pedido, debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));


}, $entidad."put_cambiar_estatus_entregado");

// ================ POST PREPARAR ENVIO DE PEDIDO ================
$router->map('POST', "$entidad/pedidos/ventas/preparar_envio/", function(){
    global $database, $INSTANCIA, $USUARIO, $mailjet, $mailjet_resources;
    
    
    $data = file_get_contents('php://input');
    $data = json_decode($data, true);
    $id_pedido = $data["id_pedido"];
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";


   function estilos_correo($mensaje, $tipo, $pedido_info = []) {
        $estilos = [
            'ENVIADO' => [
                'wrapper' => '<div style="margin: 22px; font-family: Arial, sans-serif; text-align: center;">',
                'titulo' => '<h3 style="margin: 0 0 15px 0; font-size: 20px; color: black; text-align: center;">¡Tu pedido ha sido enviado!</h3>'
            ],
            'PICKUP' => [
                'wrapper' => '<div style="margin: 22px; font-family: Arial, sans-serif; text-align: center;">',
                'titulo' => '<h3 style="margin: 0 0 15px 0; font-size: 20px; color: black; text-align: center;">¡Tu pedido está listo para recoger!</h3>'
            ]
        ];
        
        $estilo = $estilos[$tipo] ?? $estilos['ENVIADO'];
        
        $html = $estilo['wrapper'];
        $html .= '<div style="display: inline-block; text-align: left;">';
        $html .= $estilo['titulo'];
        $html .= '<p style="margin: 0; font-size: 16px; line-height: 1.5; color: black; text-align: center;">' . $mensaje . '</p>';
        
        // Información adicional en dos columnas
        if ($tipo == 'ENVIADO' && (isset($pedido_info['numero_rastreo']) || isset($pedido_info['id_pedido']))) {
            $html .= '<div style="text-align: center; margin-top: 15px;">';
            $html .= '<div style="display: inline-flex; gap: 10px; text-align: center;">';
            
            //  Número de rastreo
            if (isset($pedido_info['numero_rastreo'])) {
                $html .= '<div style="padding: 8px; text-align: center; min-width: 150px;">';
                $html .= '<strong style="font-size: 18px; font-family: Arial, sans-serif; padding: 0 0 5px 0;">Número de rastreo:</strong><br>';
                $html .= '<span style="font-family: Arial, sans-serif; font-size: 16px; color: black;">' . $pedido_info['numero_rastreo'] . '</span>';
                $html .= '</div>';
            }
            
            // CNúmero de pedido
            if (isset($pedido_info['id_pedido'])) {
                $html .= '<div style="padding: 8px; text-align: center; min-width: 150px;">';
                $html .= '<strong style="font-size: 18px; font-family: Arial, sans-serif; padding: 0 0 5px 0">Número de pedido:</strong><br>';
                $html .= '<span style="font-family: Arial, sans-serif; font-size: 16px; color: black;">#' . $pedido_info['id_pedido'] . '</span>';
                $html .= '</div>';
            }
            
            $html .= '</div></div>';
        }
        if ($tipo == 'PICKUP' && (isset($pedido_info['id_pedido']) || isset($pedido_info['sucursal']))) {
            $html .= '<div style="text-align: center; margin-top: 15px;">';
            $html .= '<div style="display: inline-flex; gap: 10px; text-align: center;">';
            
           
            if (isset($pedido_info['id_pedido'])) {
                $html .= '<div style="padding: 8px; text-align: center; min-width: 150px;">';
                $html .= '<strong style="font-size: 18px; font-family: Arial, sans-serif; padding: 0 0 5px 0;">Número pedido:</strong><br>';
                $html .= '<span style="font-family: Arial, sans-serif; font-size: 16px; color: black;">#' . $pedido_info['id_pedido'] . '</span>';
                $html .= '</div>';
            }
            
          
            if (isset($pedido_info['sucursal'])) {
                $html .= '<div style="padding: 8px; text-align: center; min-width: 150px;">';
                $html .= '<strong style="font-size: 18px; font-family: Arial, sans-serif; padding: 0 0 5px 0">Sucursal:</strong><br>';
                $html .= '<span style="font-family: Arial, sans-serif; font-size: 16px; color: black;">' . $pedido_info['sucursal'] . '</span>';
                $html .= '</div>';
            }
            
            $html .= '</div></div>';
        }
    
        
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }


    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $id_pedido, $USUARIO, $data, $mailjet, $mailjet_resources)
    {

        $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                [
                                    "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                ],
                                [
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS",
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO",
                                    "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN"
                                ],
                                [
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $id_pedido,
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0
                                ]
        );
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($pedido["ESTATUS"] != "PREPARANDO")
        {
            $codigo_error = "SOP-000063";
            $mensaje_error = "El pedido no puede ser enviado, pues no tiene estatus de PREPARANDO";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
         //Actualizar la cantidad enviada de los productos en el pedido
        foreach($data["detalles_pedido"] as $detalle)
        {
            $existencias_db = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                                [
                                                    "EXISTENCIAS"
                                                ],
                                                [
                                                    "ID" => $detalle["ID_PRODUCTO_ALMACEN"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-000005 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$existencias_db)
            {
                $codigo_error = "SOP-000064";
                $mensaje_error = "No se encontró el producto en el almacén";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            if($existencias_db["EXISTENCIAS"] < $detalle["CANTIDAD"] && $detalle["CANTIDAD"] < 0)
            {
                $codigo_error = "SOP-000065";
                $mensaje_error = "No se puede enviar más cantidad de la solicitada en el pedido";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            $detalle_pedido_db = $database->get("TBL_NODUM_VENTAS_CARRITO_PRODUCTO",
                                                [
                                                    "CANTIDAD"
                                                ],
                                                [
                                                    "ID" => $detalle["ID_CARRITO"],
                                                    "ARCHIVADO" => 0
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-000005 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //validar si la cantidad enviada es mayor a la solicitada y no se puede enviar más de lo solicitado
            if($detalle_pedido_db["CANTIDAD"] < $detalle["CANTIDAD"] && $detalle["CANTIDAD"] > $detalle["CANTIDAD_A_ENVIAR"])
            {
                $codigo_error = "SOP-000065";
                $mensaje_error = "No se puede enviar más cantidad de la solicitada en el pedido";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            
            $database->update("TBL_NODUM_VENTAS_CARRITO_PRODUCTO",
                                [
                                    "CANTIDAD_ENVIADA" => $detalle["CANTIDAD"]
                                ],
                                [
                                    "ID" => $detalle["ID_CARRITO_DETALLE"],
                                    "ARCHIVADO" => 0
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000069 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //Actualizar existencias en el almacén
            $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                [
                                    "EXISTENCIAS[-]" => $detalle["CANTIDAD"]
                                ],
                                [
                                    "ID" => $detalle["ID_PRODUCTO_ALMACEN"]
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000067 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //Agregar registro en la bitácora de movimientos de almacén
            $database->insert("TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_PRODUCTO_ALMACEN" => $detalle["ID_PRODUCTO_ALMACEN"],
                                    "EXISTENCIA_ANTERIOR" => $existencias_db["EXISTENCIAS"],
                                    "EXISTENCIA_NUEVA" => $existencias_db["EXISTENCIAS"] - $detalle["CANTIDAD"],
                                    "CANTIDAD" => $detalle["CANTIDAD"],
                                    "TIPO_MOVIMIENTO" => "SALIDA",
                                    "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                    "RESUMEN" => "Venta de mercancía por pedido: #" . $id_pedido,
                                    "COMENTARIOS" => "Baja de existencias por envío de pedido desde tienda en línea",
                                    "USUARIO_MOVIMIENTO" => $USUARIO,
                                    "USUARIO_CREACION" => $USUARIO,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000067 || " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //Código para sincronizar con kubotix EXCLUSIVO DEL USO DEL DESASTRE
            if($INSTANCIA == 100)
            {
                $producto_almacen_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", "ID_PRODUCTO",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID" => $detalle["ID_PRODUCTO_ALMACEN"],
                                                                "ARCHIVADO" => 0
                                                            ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDK-000000 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $producto_nodum = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "ID_EXTERNO",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID" => $producto_almacen_nodum,
                                                    "ARCHIVADO" => 0
                                                ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDK-000001 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if($producto_nodum)
                {
                    $producto_almacen_kubotix = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                                [
                                                                    "ID",
                                                                    "EXISTENCIAS"
                                                                ],
                                                                [
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ID_PRODUCTO" => $producto_nodum,
                                                                    "ID_ALMACEN" => 97,
                                                                    "ARCHIVADO" => 0
                                                                ]
                    );

                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDK-001702 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($producto_almacen_kubotix)
                    {
                        $existencia_anterior_kubotix = intval($producto_almacen_kubotix["EXISTENCIAS"]);
                        $existencia_nueva_kubotix = $existencia_anterior_kubotix - intval($detalle["CANTIDAD"]);

                        $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                            [
                                                "EXISTENCIAS" => $existencia_nueva_kubotix
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_PRODUCTO" => $producto_nodum,
                                                "ID_ALMACEN" => 97
                                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDK-000003 | ".$error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        $database->insert("TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_PRODUCTO_ALMACEN" => $producto_almacen_kubotix["ID"],
                                                "EXISTENCIA_ANTERIOR" => $existencia_anterior_kubotix,
                                                "EXISTENCIA_NUEVA" => $existencia_nueva_kubotix,
                                                "CANTIDAD" => $detalle["CANTIDAD"],
                                                "DESDE" => 97,
                                                "TIPO_MOVIMIENTO" => "SALIDA",
                                                "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                                "USUARIO_MOVIMIENTO" => $USUARIO,
                                                "RESUMEN" => "Sincronización automática desde sitio por venta en línea - Pedido: " . $id_pedido,
                                                "COMENTARIOS" => "Baja de existencias por envío de pedido desde tienda en línea",
                                                "USUARIO_CREACION" => $USUARIO,
                                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDK-000004 | ".$error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                }
            }
        }        

        //Actualizar estatus del pedido a ENVIADO
        $database -> update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                            [
                                "ESTATUS" => "ENVIADO",
                                "NUMERO_RASTREO" => $data["numero_rastreo"],
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ],
                            [
                                "ID" => $id_pedido,
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0
                            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000068 || " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $data_template = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                                ],
                                                "*",
                                                [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREOS_CONTACTO_COTIZACION",
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000009";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        //Mensaje de envío por correo
        $data_message = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" =>  ["CLAVE" => "ID"]
                                                ],
                                                "*",
                                                [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "MENSAJES_NOTIFICACION_PEDIDOS",
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0
                                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000009";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $data_template['info'] = json_decode($data_template['VALOR'], true);
        $data_message['info'] = json_decode($data_message['VALOR'],true);
        
        if(!is_null($data_template['info']))
        {
            $descripcion = "";
            if($pedido["TIPO"] == "ENVÍO")
            {
                $mensaje = $data_message['info']['ENVIADO'];
                $info_adicional = [
                    'numero_rastreo' => $data['numero_rastreo'],
                    'id_pedido' => $id_pedido
                ];
                $descripcion = estilos_correo($mensaje, 'ENVIADO', $info_adicional);
            }
            else if($pedido["TIPO"] == "PICKUP")
            {
                $mensaje = $data_message['info']['SUCURSAL'];
                $info_adicional = [
                    'id_pedido' => $id_pedido,
                    'sucursal' => $pedido["NOMBRE_ALMACEN"]
                ];
                $descripcion = estilos_correo($mensaje, 'PICKUP', $info_adicional);
            }

            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noreplay@clevertechnology.com.mx',
                            'Name' => $data_template['info']['name']
                        ],
                        'To' => [
                            [
                                'Email' => $pedido['EMAIL'],
                            ]
                        ],
                        'TemplateID' => $data_template['info']['template_id'],
                        'TemplateLanguage' => true,
                        'Subject' => "Confirmación de envío de pedido",
                        'Variables' => [
                            "enlace" => "",
                            "descripcion" => $descripcion,
                        ]
                    ]
                ]
            ];
            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];
            if($envio_response['Status'] !== 'success') {
                $codigo_error = "SOP-000007";
                $mensaje_error = "No se logró enviar un correo a " . $pedido["EMAIL"];
                $tipo_error = "ENVIO DE CORREO";
                return false;
            }
        }


        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Pedido actualizado correctamente",
                        "message" => "El pedido fue marcado como enviado correctamente"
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
                                    "RUTA_SERVICIO" => "POST::/pedidos/ventas/cancelar/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO,
                                ]
            );
            if($database->error()[2])
                return false;

            $id_error = $database->id();
            return true;
        },true);

        if(!$respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el pedido",
                            "message" => "No se pudo actualizar el pedido, debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el pedido",
                            "message" => "No se pudo actualizar el pedido, debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));


}, $entidad."post_preparar_envio_pedido");


// =============== RUTA DE SERVICIOS PARA LOS CUPONES==================
/*
 * endpoint: GET /private/nodum_ventas_cupones/obtener_cupones/
 * params:  busqueda (opcional), pagina (opcional), cantidad (opcional)
 * output:  array JSON con los cupones
 */
$router->map('GET', "$entidad/obtener_cupones/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $busqueda = isset($_REQUEST["busqueda"]) ? $_REQUEST["busqueda"] : "";
    $pagina   = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 50;
    $offset = ($pagina - 1) * $cantidad;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$cupones, $busqueda, $offset, $cantidad)
    {
        $cupones = $database->select("TBL_NODUM_VENTAS_CUPONES", "*",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "OR" => [
                                            "CUPON[~]" => $busqueda,
                                            "DESCRIPCION[~]" => $busqueda
                                        ],
                                        "LIMIT" => [$offset, $cantidad],
                                        "ORDER" => ["ID" => "DESC"]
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
                        "message" => "Se han obtenido los cupones correctamente",
                        "total" => count($cupones),
                        "data" => $cupones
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
                                    "RUTA_SERVICIO" => "GET::/obtener_cupones/",
                                    "UBICACION_ARCHIVO" => "nodum_ventas_cupones.php",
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
}, $entidad."_obtener_cupones");

/*
 * endpoint: POST /private/nodum_ventas_cupones/insert_cupon/
 * input:   objeto JSON que describe un cupón con los campos a insertar
 * output:  objeto JSON con el resultado de la operación
 */
$router->map('POST', "$entidad/insert_cupon/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["CUPON", "DESCRIPCION", "TIPO", "VALOR", "MINIMO_COMPRA", "MAXIMO_DESCUENTO", "LIMITE", "VIGENCIA_INICIO", "VIGENCIA_FINAL", "VENTAS_PRODUCTOS", "ACTIVO"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $insert_cupon = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_cupon, &$columnas_permitidas, &$other_returns)
    {
        $keys = array_keys($insert_cupon);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }
        // Validar que las claves del objeto sean permitidas
        // 1) CUPON requerido
        if(empty(trim($insert_cupon['CUPON'] ?? '')))
        {
            $codigo_error  = 'VAL-001';
            $mensaje_error = 'El nombre del cupón es obligatorio';
            $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        // 2) Patrón de caracteres
        if(!preg_match('/^[A-Za-z0-9_-]+$/', $insert_cupon['CUPON']))
        {
            $codigo_error  = 'VAL-002';
            $mensaje_error = 'El nombre solo admite letras, números, guiones y guiones bajos';
            $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        // 3) Longitud 3-20
        $len = strlen($insert_cupon['CUPON']);
        if($len < 3 || $len > 20)
        {
            $codigo_error  = 'VAL-003';
            $mensaje_error = 'El nombre debe tener entre 3 y 20 caracteres';
            $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        // 4) Valor > 0
        $valor = floatval($insert_cupon['VALOR'] ?? 0);
        if($valor <= 0)
        {
            $codigo_error  = 'VAL-004';
            $mensaje_error = 'El valor del descuento debe ser mayor a 0';
            $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        // 5) TIPO = Porcentaje  ⇒  VALOR ≤ 100
        if(($insert_cupon['TIPO'] ?? '') === 'Porcentaje' && $valor > 100)
        {
            $codigo_error  = 'VAL-005';
            $mensaje_error = 'El porcentaje no puede ser mayor a 100 %';
            $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        // 6) TIPO = Cantidad  ⇒  VALOR ≤ MINIMO_COMPRA (si éste existe)
        if(($insert_cupon['TIPO'] ?? '') === 'Cantidad')
        {
            $min = floatval($insert_cupon['MINIMO_COMPRA'] ?? 0);
            if($min > 0 && $valor > $min)
            {
                $codigo_error  = 'VAL-006';
                $mensaje_error = 'El descuento no puede ser mayor al mínimo de compra';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
        }

        // // 7) Porcentaje con MAXIMO_DESCUENTO incoherente
        // if(($insert_cupon['TIPO'] ?? '') === 'Porcentaje')
        // {
        //     $min = floatval($insert_cupon['MINIMO_COMPRA'] ?? 0);
        //     $max = floatval($insert_cupon['MAXIMO_DESCUENTO'] ?? 0);
        //     $tope = ($min * $valor)/100;
        //     if($max > 0 && $min > 0 && $max > $tope)
        //     {
        //         $codigo_error  = 'VAL-007';
        //         $mensaje_error = 'MAXIMO_DESCUENTO supera el porcentaje aplicable';
        //         $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
        //         return false;
        //     }
        // }

        // 8) LÍMITE entero ≥ 0  y ≥ veces_uso (solo en UPDATE)
        if(array_key_exists('LIMITE',$insert_cupon) && $insert_cupon['LIMITE'] !== null)
        {
            if(!preg_match('/^\d+$/', strval($insert_cupon['LIMITE'])))
            {
                $codigo_error  = 'VAL-008';
                $mensaje_error = 'LIMITE debe ser un entero positivo';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
        }

        // 9) Fechas
        $hoy = (new DateTime('today'))->format('Y-m-d');
        $ini = $insert_cupon['VIGENCIA_INICIO'] ?? null; 
        $fin = $insert_cupon['VIGENCIA_FINAL'] ?? null;

        if($ini && $ini < $hoy)
        {
            $codigo_error  = 'VAL-009';
            $mensaje_error = 'VIGENCIA_INICIO no puede ser anterior a hoy';
            $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }
        if($ini && $fin && $fin < $ini)
        {
            $codigo_error  = 'VAL-010';
            $mensaje_error = 'VIGENCIA_FINAL debe ser posterior o igual a la inicial';
            $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }
        if($fin){
            $dosAnios = (new DateTime())->modify('+2 years')->format('Y-m-d');
            if($fin > $dosAnios){
                $codigo_error  = 'VAL-011';
                $mensaje_error = 'La vigencia no puede exceder 2 años';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
        }

        // 10) MAXIMO_DESCUENTO no aplica para tipo Cantidad
        if (($insert_cupon['TIPO'] ?? '') === 'Cantidad') {
            $insert_cupon['MAXIMO_DESCUENTO'] = 0;
        }

        // Verificar duplicado
        $duplicado = $database->has("TBL_NODUM_VENTAS_CUPONES",
                                   [
                                       "ID_INSTANCIA" => $INSTANCIA,
                                       "CUPON" => $insert_cupon["CUPON"],
                                       "ARCHIVADO" => 0
                                   ]
        );

        if ($duplicado) 
        {
            $codigo_error = "ERR-000000000 | Cupón duplicado";
            $mensaje_error = "Ya existe un cupón con ese nombre";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $insert_cupon["ID_INSTANCIA"] = $INSTANCIA;
        $insert_cupon["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_NODUM_VENTAS_CUPONES", $insert_cupon);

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
        $insert_cupon["ID"] = $database->id();
        $other_returns["inserted"] = $insert_cupon;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos insertados correctamente!",
                        "message" => "Se ha insertado ".$other_returns["count"]." cupón correctamente",
                        "data" => $other_returns,
                        "inserted" => $insert_cupon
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
                                    "RUTA_SERVICIO" => "POST::/insert_cupon/",
                                    "UBICACION_ARCHIVO" => "nodum_ventas_cupones.php",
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
                            "title"    => $tipo_error,  
                            "message"  => $mensaje_error,  
                            "tracking" => $id_error   
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title"    => $tipo_error,  
                            "message"  => $mensaje_error,  
                            "tracking" => $id_error   
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_insert_cupon");

/*
 * endpoint: PUT /private/nodum_ventas_cupones/update_cupon/
 * Actualiza un cupón por su ID.
 * params:  objeto JSON que describe un cupón con los campos que se requieran actualizar
 * output:  objeto JSON con el resultado del intento de actualización
 */
$router->map('PUT', "$entidad/update_cupon/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = [
        "ID", "CUPON", "DESCRIPCION", "TIPO", "VALOR",
        "MINIMO_COMPRA", "MAXIMO_DESCUENTO", "LIMITE",
        "VIGENCIA_INICIO", "VIGENCIA_FINAL",
        "VENTAS_PRODUCTOS", "ACTIVO"
    ];

    $codigo_error   = null;
    $mensaje_error  = null;
    $tipo_error     = null;

    // Leer JSON
    $json_objeto    = file_get_contents("php://input");
    $update_cupon   = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (
        &$tipo_error, &$codigo_error, &$mensaje_error,
        $INSTANCIA, $USUARIO, &$update_cupon,
        &$columnas_permitidas, &$other_returns
    ) {
        // 0) ID obligatorio
        if (!isset($update_cupon['ID'])) 
        {
            $codigo_error  = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error    = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // 0.1) No permitir payload vacío salvo ID
        if (count($update_cupon) === 1) 
        {
            $codigo_error  = "ERR-000000001";
            $mensaje_error = "No hay campos a actualizar";
            $tipo_error    = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // 1) Solo columnas permitidas
        $keys = array_keys($update_cupon);
        if (array_diff($keys, $columnas_permitidas)) 
        {
            $diff = array_diff($keys, $columnas_permitidas);
            $codigo_error   = "ERR-000000002 | Campos no permitidos";
            $mensaje_error  = "Se enviaron campos no permitidos: " . implode(", ", $diff);
            $tipo_error     = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = $diff;
            return false;
        }

        // 2) Validaciones por campo (solo si viene en el payload)

        // 2.a) CUPON
        if (array_key_exists('CUPON', $update_cupon)) 
        {
            $c = trim($update_cupon['CUPON']);
            if ($c === '') 
            {
                $codigo_error  = 'VAL-001';
                $mensaje_error = 'El nombre del cupón es obligatorio';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
            if (!preg_match('/^[A-Za-z0-9_-]+$/', $c)) 
            {
                $codigo_error  = 'VAL-002';
                $mensaje_error = 'El nombre solo admite letras, números, guiones y guiones bajos';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
            $len = strlen($c);
            if ($len < 3 || $len > 20) 
            {
                $codigo_error  = 'VAL-003';
                $mensaje_error = 'El nombre debe tener entre 3 y 20 caracteres';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
            $update_cupon['CUPON'] = strtoupper($c);
        }

        // 2.b) VALOR
        if (array_key_exists('VALOR', $update_cupon)) 
        {
            $valor = floatval($update_cupon['VALOR']);
            if ($valor <= 0) 
            {
                $codigo_error  = 'VAL-004';
                $mensaje_error = 'El valor del descuento debe ser mayor a 0';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
            // luego veremos límite por TIPO…
        }

        // 2.c) TIPO + sus reglas
        if (array_key_exists('TIPO', $update_cupon)) {
            $tipo = $update_cupon['TIPO'];
            if ($tipo === 'Porcentaje' && isset($valor) && $valor > 100) 
            {
                $codigo_error  = 'VAL-005';
                $mensaje_error = 'El porcentaje no puede ser mayor a 100 %';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
            if ($tipo === 'Cantidad' && isset($valor) && array_key_exists('MINIMO_COMPRA', $update_cupon)) 
            {
                $min = floatval($update_cupon['MINIMO_COMPRA']);
                if ($min > 0 && $valor > $min) 
                {
                    $codigo_error  = 'VAL-006';
                    $mensaje_error = 'El descuento no puede ser mayor al mínimo de compra';
                    $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                    return false;
                }
            }
        }

        // 2.g) Si llega LIMITE, no puede ser menor que CONTADOR_USO real
        if (array_key_exists('LIMITE', $update_cupon) && $update_cupon['LIMITE'] !== null) 
        {
            $usados = $database->get('TBL_NODUM_VENTAS_CUPONES',
                                    'CONTADOR_USO',
                                    ['ID' => $update_cupon['ID']]);
            if ($update_cupon['LIMITE'] < $usados) 
            {
                $codigo_error  = 'VAL-013';
                $mensaje_error = "El cupón ya se usó $usados vez/veces; "
                            . "el límite no puede ser menor";
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
        }


        // 2.d) MAXIMO_DESCUENTO para porcentaje
        // if (array_key_exists('MAXIMO_DESCUENTO', $update_cupon) && 
        //     array_key_exists('TIPO', $update_cupon) && 
        //     $update_cupon['TIPO'] === 'Porcentaje'
        // ) {
        //     $min = floatval($update_cupon['MINIMO_COMPRA'] ?? 0);
        //     $max = floatval($update_cupon['MAXIMO_DESCUENTO']);
        //     if ($min > 0 && $max > 0) 
        //     {
        //         $tope = ($min * floatval($update_cupon['VALOR'] ?? 0)) / 100;
        //         if ($max > $tope) 
        //         {
        //             $codigo_error  = 'VAL-007';
        //             $mensaje_error = 'MAXIMO_DESCUENTO supera el porcentaje aplicable';
        //             $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
        //             return false;
        //         }
        //     }
        // }

        // 2.e) LIMITE entero positivo
        if (array_key_exists('LIMITE', $update_cupon) && $update_cupon['LIMITE'] !== null) 
        {
            if (!preg_match('/^\d+$/', strval($update_cupon['LIMITE']))) 
            {
                $codigo_error  = 'VAL-008';
                $mensaje_error = 'LIMITE debe ser un entero positivo';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
        }


        // 3) VALIDACIÓN DE FECHAS (si vienen)
        $hoy  = (new DateTime('today'))->format('Y-m-d');
        $ini  = $update_cupon['VIGENCIA_INICIO']  ?? null;
        $fin  = $update_cupon['VIGENCIA_FINAL']   ?? null;

        if ($ini) 
        {
            if ($ini < $hoy) {
                $codigo_error  = 'VAL-009';
                $mensaje_error = 'VIGENCIA_INICIO no puede ser anterior a hoy';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
        }
        if ($ini && $fin) 
        {
            if ($fin < $ini) {
                $codigo_error  = 'VAL-010';
                $mensaje_error = 'VIGENCIA_FINAL debe ser posterior o igual a la inicial';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
        }
        if ($fin) 
        {
            $dosAnios = (new DateTime())->modify('+2 years')->format('Y-m-d');
            if ($fin > $dosAnios) {
                $codigo_error  = 'VAL-011';
                $mensaje_error = 'La vigencia no puede exceder 2 años';
                $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
                return false;
            }
        }

        // 4) MAXIMO_DESCUENTO no aplica para tipo Cantidad
        if (($update_cupon['TIPO'] ?? '') === 'Cantidad') {
            $update_cupon['MAXIMO_DESCUENTO'] = 0;
        }

        // 5) El registro debe existir y pertenecer a la instancia
        $existe = $database->has("TBL_NODUM_VENTAS_CUPONES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO"    => 0,
            "ID"           => $update_cupon['ID']
        ]);
        if (!$existe) 
        {
            $codigo_error  = "ERR-000000003";
            $mensaje_error = "No existe un cupón con este ID en la instancia";
            $tipo_error    = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // 6) Si cambian nombre, verificar duplicados
        if (array_key_exists('CUPON', $update_cupon)) 
        {
            $dup = $database->has("TBL_NODUM_VENTAS_CUPONES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO"    => 0,
                "CUPON"        => $update_cupon['CUPON'],
                "ID[!]"        => $update_cupon['ID']
            ]);
            if($dup) 
            {
                $codigo_error  = "ERR-000000004";
                $mensaje_error = "Ya existe otro cupón con ese nombre";
                $tipo_error    = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        if (array_key_exists('LIMITE', $update_cupon) &&
            intval($update_cupon['LIMITE']) === 0) {
            $update_cupon['LIMITE'] = null;
        }

        $update_cupon["USUARIO_ACTUALIZACION"] = $USUARIO;


        // 7) Ejecutar UPDATE
        $upd = $database->update(
            "TBL_NODUM_VENTAS_CUPONES",
            $update_cupon,
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO"    => 0,
                "ID"           => $update_cupon['ID']
            ]
        );
        $err = $database->error();
        if ($err[2]) 
        {
            $codigo_error   = "BD-000000000 | " . $err[1];
            $mensaje_error  = $err[2];
            $tipo_error     = "CONSULTA SQL";
            $other_returns['query'] = $database->last();
            return false;
        }

        // 8) Éxito
        $other_returns['count']   = $upd->rowCount();
        $other_returns['updated'] = $update_cupon;
        return true;
    }, true);

    // Montar respuesta final
    if (!$mensaje_error) 
    {
        $response = [
            "response" => "success",
            "title"    => "¡Datos actualizados correctamente!",
            "message"  => "Se ha actualizado {$other_returns['count']} cupón(es) correctamente",
            "data"     => $other_returns
        ];
    } else {
        // Log de errores
        $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
            "ID_INSTANCIA"     => $INSTANCIA,
            "TIPO"             => $tipo_error,
            "CODIGO"           => $codigo_error,
            "DESCRIPCION"      => $mensaje_error,
            "RUTA_SERVICIO"    => "PUT::/update_cupon/",
            "UBICACION_ARCHIVO"=> "nodum_ventas_cupones.php",
            "USUARIO_INCIDENCIA"=> $USUARIO
        ]);
        $id_error = $database->id();

        $response = [
            "response" => "error",
            "title"    => $tipo_error,
            "message"  => $mensaje_error,
            "tracking" => $id_error
        ];
    }

    print_r(json_encode($response));
}, $entidad."_update_cupon");

/*
 * endpoint: DELETE /private/nodum_ventas_cupones/delete_cupon/
 * Archiva un cupón.
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
 */
$router->map('DELETE', "$entidad/delete_cupon/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"]; // @param

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_NODUM_VENTAS_CUPONES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un cupón con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_NODUM_VENTAS_CUPONES",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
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
                        "title" => "¡Datos eliminados correctamente!",
                        "message" => "Se ha eliminado ".$other_returns["count"]." cupón correctamente",
                        "data" => $other_returns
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
                                    "RUTA_SERVICIO" => "DELETE::/delete_cupon/",
                                    "UBICACION_ARCHIVO" => "nodum_ventas_cupones.php",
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
}, $entidad."_delete_cupon");

/*
 * endpoint: POST /private/nodum_ventas_cupones/insert_productos_cupon/
 * input:   objeto JSON con ID_CUPON y PRODUCTOS (array de IDs)
 * output:  objeto JSON con el resultado de la operación
 */
/**
 * POST /insert_productos_cupon/
 * Vincula o des-vincula productos de un cupón.
 */
$router->map('POST', "$entidad/insert_productos_cupon/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error   = null;

    $json_objeto = file_get_contents('php://input');
    $payload     = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$payload, &$other_returns) {
        // 1) Validar estructura básica
        $id_cupon  = isset($payload['ID_CUPON']) ? intval($payload['ID_CUPON']) : 0;
        $productos = $payload['PRODUCTOS'] ?? null;

        if ($id_cupon <= 0 || !is_array($productos))
        {
            $codigo_error  = 'VAL-001';
            $mensaje_error = 'Se requiere ID_CUPON válido y PRODUCTOS como array de IDs';
            $tipo_error    = 'VALIDACIÓN DE PARÁMETROS';
            return false;
        }

        // 2) Confirmar existencia del cupón activo
        $existe_cupon = $database->has('TBL_NODUM_VENTAS_CUPONES', 
        [
            'ID'         => $id_cupon,
            'ID_INSTANCIA'=> $INSTANCIA,
            'ARCHIVADO'  => 0
        ]);
        if (!$existe_cupon) 
        {
            $codigo_error  = 'VAL-002';
            $mensaje_error = 'Cupón no encontrado o archivado';
            $tipo_error    = 'VALIDACIÓN DE DATOS';
            return false;
        }

        // 3) Validar cada ID de producto
        if(!empty($productos)) 
        {
            foreach ($productos as $idx => $p) 
            {
                if(!is_numeric($p) || $p <= 0) {
                    $codigo_error  = 'VAL-003';
                    $mensaje_error = "ID_PRODUCTOS[{$idx}] debe ser un entero positivo";
                    $tipo_error    = 'VALIDACIÓN DE DATOS';
                    return false;
                }
            }
            // Verificar existencia de esos productos en inventario
            $validos = $database->select('TBL_NODUM_INVENTARIO_PRODUCTOS', 'ID', [
                'ID'          => $productos,
                'ID_INSTANCIA'=> $INSTANCIA,
                'ARCHIVADO'   => 0
            ]);
            if (count($validos) !== count(array_unique($productos))) 
            {
                $codigo_error  = 'VAL-004';
                $mensaje_error = 'Uno o más productos no existen o están archivados';
                $tipo_error    = 'VALIDACIÓN DE DATOS';
                return false;
            }
        }

        // 4) Archivar vínculos no incluidos
        $cond = [
            'ID_CUPON'  => $id_cupon,
            'ARCHIVADO' => 0
        ];
        if (!empty($productos)) 
        {
            $cond['ID_PRODUCTO[!]'] = $productos;
        }
        $database->update(
            'TBL_NODUM_VENTAS_CUPONES_PRODUCTOS',
            ['ARCHIVADO' => 1, 'USUARIO_ACTUALIZACION' => $USUARIO],
            $cond
        );
        $err = $database->error();
        if ($err[2]) 
        {
            $codigo_error  = 'BD-001';
            $mensaje_error = $err[2];
            $tipo_error    = 'CONSULTA SQL';
            $other_returns['query'] = $database->last();
            return false;
        }

        // 5) Insertar o reactivar cada vínculo
        foreach ($productos as $pid) 
        {
            $row = $database->get('TBL_NODUM_VENTAS_CUPONES_PRODUCTOS', ['ID','ARCHIVADO'], [
                'ID_CUPON'    => $id_cupon,
                'ID_PRODUCTO' => $pid
            ]);

            if ($row) 
            {
                if ($row['ARCHIVADO']) 
                {
                    $database->update(
                        'TBL_NODUM_VENTAS_CUPONES_PRODUCTOS',
                        ['ARCHIVADO' => 0, 'USUARIO_ACTUALIZACION' => $USUARIO],
                        ['ID' => $row['ID']]
                    );
                }
            } else 
            {
                $database->insert('TBL_NODUM_VENTAS_CUPONES_PRODUCTOS', [
                    'ID_CUPON'           => $id_cupon,
                    'ID_PRODUCTO'        => $pid,
                    'ARCHIVADO'          => 0,
                    'USUARIO_CREACION'   => $USUARIO,
                    'USUARIO_ACTUALIZACION' => $USUARIO
                ]);
            }
            $err = $database->error();
            if ($err[2]) 
            {
                $codigo_error  = 'BD-002';
                $mensaje_error = $err[2];
                $tipo_error    = 'CONSULTA SQL';
                $other_returns['query'] = $database->last();
                return false;
            }
        }

        $other_returns['processed_products'] = count($productos);
        $other_returns['id_cupon'] = $id_cupon;
        return true;
    }, true);

    if (!$mensaje_error) 
    {
        $response = [
            'response' => 'success',
            'title'    => '¡Vínculos sincronizados correctamente!',
            'message'  => "Se han procesado {$other_returns['processed_products']} productos",
            'data'     => $other_returns
        ];
    } else 
    {
        // log y respuesta de error
        $database->insert('TBL_NODUM_SOPORTE_LOG_ERRORES', [
            'ID_INSTANCIA'       => $INSTANCIA,
            'TIPO'               => $tipo_error,
            'CODIGO'             => $codigo_error,
            'DESCRIPCION'        => $mensaje_error,
            'RUTA_SERVICIO'      => 'POST::/insert_productos_cupon/',
            'UBICACION_ARCHIVO'  => 'nodum_ventas_cupones.php',
            'USUARIO_INCIDENCIA' => $USUARIO
        ]);
        $id_err = $database->id();
        $response = [
            'response' => 'error',
            'title'    => 'No se pudo sincronizar los vínculos',
            'message'  => "Código: {$codigo_error}<br> {$mensaje_error}<br>Seguimiento: {$id_err}"
        ];
    }

    print json_encode($response);
});

/*
 * endpoint: GET /private/nodum_ventas_cupones/get_productos_cupon/
 * params:  id_cupon
 * output:  array JSON con los IDs de los productos asociados al cupón
 */
$router->map('GET', "$entidad/get_productos_cupon/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_cupon = $_REQUEST["id_cupon"] ?? null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$productos_data, $id_cupon)
    {
        if (!$id_cupon) 
        {
            $codigo_error = "ERR-000000000 | Falta parámetro ID_CUPON";
            $mensaje_error = "Se requiere el parámetro id_cupon";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $productos = $database->select("TBL_NODUM_VENTAS_CUPONES_PRODUCTOS",
                                     ["ID_PRODUCTO"],
                                     [
                                         "ID_CUPON" => $id_cupon,
                                         "ARCHIVADO" => 0,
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
        $productos_data = array_column($productos, "ID_PRODUCTO");
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los productos asociados al cupón correctamente",
                        "data" => $productos_data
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
                                    "RUTA_SERVICIO" => "GET::/get_productos_cupon/",
                                    "UBICACION_ARCHIVO" => "nodum_ventas_cupones.php",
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
}, $entidad."_get_productos_cupon");

// =============== RUTA DE SERVICIOS PARA PICKUP==================

/*
 * endpoint: POST /private/nodum_ventas_pickup/configuraciones_envio/
 * input:   objeto JSON con los campos PICKUP_ACTIVO, PICKUP_TODOS, PRODUCTOS_ESPECIFICOS (opcional) y MINIMO_ENVIO (opcional)
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/configuraciones_envio/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$insert_objeto, &$other_returns)
    {

        $clave_pickup = $database->get("TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES", "ID",
                                        [
                                            'CLAVE' => 'ACTIVAR_RECOGER_EN_SUCURSAL'
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $clave_envio = $database->get("TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES", "ID",
                                    [
                                        'CLAVE' => 'MONTO_MINIMO_ENVIO_GRATIS'
                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000002 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!isset($insert_objeto['PICKUP_ACTIVO']))
        {
            $codigo_error = "SOP000001 | Faltan campos requeridos";
            $mensaje_error = "El objeto JSON debe contener los campos PICKUP_ACTIVO";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($insert_objeto['PICKUP_TODOS']))
        {
            $codigo_error = "SOP000002 | Faltan campos requeridos";
            $mensaje_error = "El objeto JSON debe contener los campos PICKUP_TODOS";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($insert_objeto['MINIMO_ENVIO']) || $insert_objeto['MINIMO_ENVIO'] === '' || $insert_objeto['MINIMO_ENVIO'] === null)
        {
            $insert_objeto['MINIMO_ENVIO'] = "NO";
        }

        if(isset($insert_objeto['MINIMO_ENVIO']) && $insert_objeto['MINIMO_ENVIO'] < 0)
        {
            $codigo_error = "SOP000003 | Monto mínimo de envío gratis no puede ser menor a 0";
            $mensaje_error = "El monto mínimo de envío gratis no puede ser menor a 0";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $valor_envio = [
            'VALOR' => $insert_objeto['PICKUP_ACTIVO']
        ];

        $pickup_todos = $insert_objeto['PICKUP_TODOS'];
        $productos_pickup = $insert_objeto['PRODUCTOS_ESPECIFICOS'] ?? [];
        $pickup_activo = isset($insert_objeto['PICKUP_ACTIVO']) && $insert_objeto['PICKUP_ACTIVO'] == 1 ? true : false;
        $minimo_envio = isset($insert_objeto['MINIMO_ENVIO']) && $insert_objeto['MINIMO_ENVIO'] !== '' ? $insert_objeto['MINIMO_ENVIO'] : null;

        $database->update("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA", $valor_envio,
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'CLAVE' => $clave_pickup
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $minimo_envio = isset($insert_objeto['MINIMO_ENVIO']) && $insert_objeto['MINIMO_ENVIO'] !== '' ? $insert_objeto['MINIMO_ENVIO'] : "NO";

        $database->update("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                            [
                                'VALOR' => $minimo_envio
                            ],
                            [
                                'ID_INSTANCIA' => $INSTANCIA,
                                'CLAVE' => $clave_envio
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000004 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($pickup_activo && $pickup_todos)
        {
            $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                [
                                    "PERMITE_PICKUP" => 1
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000000005 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else if($pickup_activo && !$pickup_todos && !empty($productos_pickup))
        {
            $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                [
                                    "PERMITE_PICKUP" => 0
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA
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

            if(!empty($productos_pickup))
            {
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                    [
                                        "PERMITE_PICKUP" => 1
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID[IN]" => $productos_pickup
                                    ]
                );
            }

        }
        else
        {
            $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                [
                                    "PERMITE_PICKUP" => 0
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos actualizados correctamente!",
                        "message" => "Se ha actualizado la configuraciones correctamente",
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/configuraciones_envio/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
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
                            "title" =>  "No se pudo guardar la información",
                            "message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo guardar la información",
                            "message" => "No se pudo guardar la información. <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_configuraciones_envio");

// =============== OBTENER CONFIGURACIONES ACTUALES ==================
$router->map('GET', "$entidad/configuraciones_envio/obtener/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id_error = null;

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$data, $INSTANCIA)
    {

        $clave_pickup = $database->get("TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES", "ID",
                                    [
                                        "CLAVE" => "ACTIVAR_RECOGER_EN_SUCURSAL"
                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-GET-0001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $clave_envio = $database->get("TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES", "ID",
                                    [
                                        "CLAVE" => "MONTO_MINIMO_ENVIO_GRATIS"
                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-GET-0002 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $pickup_activo = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA", "VALOR",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "CLAVE" => $clave_pickup
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-GET-0003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $minimo_envio = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA", "VALOR",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "CLAVE" => $clave_envio
                                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-GET-0004 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $productos_pickup = $database->select("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "PERMITE_PICKUP" => 1
                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-GET-0005 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $hay_productos_no_pickup = $database->has("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "PERMITE_PICKUP" => 0
                                    ]
        );

        $pickup_todos = !$hay_productos_no_pickup;

        $data = [
                    "PICKUP_ACTIVO" => intval($pickup_activo),
                    "MINIMO_ENVIO" => is_numeric($minimo_envio) ? floatval($minimo_envio) : null,
                    "PICKUP_TODOS" => $pickup_todos,
                    "PRODUCTOS_ESPECIFICOS" => array_column($productos_pickup, "ID")
                ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "data" => $data,
                        "title" => "¡Configuración obtenida!",
                        "message" => "La configuración de envío se obtuvo correctamente."
                    ];
    }
    else
    {
        $log_error = $database->action(function ($database) use (&$id_error, $INSTANCIA, $USUARIO, $codigo_error, $mensaje_error, $tipo_error)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/configuraciones_envio/obtener/",
                                    "UBICACION_ARCHIVO" => "nodum-ventas.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                return false;
            }

            $id_error = $database->id();
            return true;
        }, true);

        if($log_error)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener la información",
                            "message" => "No se pudo obtener la información. <br><br> Contacte a soporte con el <u>número de seguimiento: </u><span class='font-size-h4 text-dark'>{$id_error}</span>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error crítico",
                            "message" => "No se pudo obtener la información. <br><b>Código:</b> {$codigo_error}<br><b>Mensaje:</b> {$mensaje_error}<br><strong>Contacte a soporte con esta información.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_configuraciones_envio_obtener");

// =============== ACTIVAR PICKUP EN SUCURSAL ===============
$router->map('GET', "$entidad/configuracion/activar_pickup", function() {
    global $database, $INSTANCIA;

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $tiene_activar_recoger = false;
    $tiene_monto_envio_gratis = false;

    $respuesta = $database->action(function($database) use( &$mensaje_error,&$codigo_error,&$tipo_error,$INSTANCIA,&$tiene_activar_recoger,&$tiene_monto_envio_gratis)
    {

        $configuracion =  $database->select("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[>]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE"=>"ID"]
                                        ],
                                        [
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => ["ACTIVAR_RECOGER_EN_SUCURSAL","MONTO_MINIMO_ENVIO_GRATIS"],
                                        ]);
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BD-000000063 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($configuracion as $r)
        {
            if ($r["CLAVE"] === "ACTIVAR_RECOGER_EN_SUCURSAL")
            {
                $tiene_activar_recoger = true;
            }
            if ($r["CLAVE"] === "MONTO_MINIMO_ENVIO_GRATIS")
            {
                $tiene_monto_envio_gratis = true;
            }
        }

        return true;
    }, true);

    if ($respuesta) 
    {
        $response = [
            "response" => "success",
            "configuraciones" => ($tiene_activar_recoger && $tiene_monto_envio_gratis)
        ];
    } 
    else 
    {
        $response = [
            "response" => "error",
            "title" => "Error al validar configuraciones",
            "message" => "No se pudieron validar las configuraciones de pickup. <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
        ];
    }
    print_r(json_encode($response));
},  $entidad . "activar_pickup");


