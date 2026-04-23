<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/kubotix/pos";


// ================ GET ALL PRODUCTOS ================= 

    
    /**
     * Devuelve todos los productos asociados con una instancia
     *  (de 50 en 50 según la página que se pida en los parámetros)
     *
     * @param int|null  p  Número de página solicitada, por default es 1.
     * @param int|null  c  El ID de una categoría válida.
     * @param int|null  a  El ID de un almacén válido.
     * @param string  busqueda  Una cadena de texto con nombre de producto o SKU válido.
     *
     * @return json
     *      response:   string  ok | error 
     *      data:       array   50 registros disponibles según la página se solicitó
     *      total:      int     Total real de registros que cumplen con estos parámetros
    */
    $router->map( 'GET', "$entidad/productos/", function(){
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
        $registros_por_pagina = 18;
    
        $limit = [((($pagina_solicitada-1)*$registros_por_pagina)), ($registros_por_pagina)];

        $select = [
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN", 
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
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS[>]" => 0,
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA[>]" => 0,
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, 
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USO" => "COMERCIAL",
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
        //$response["last"] = $database->last();        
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

    $router->map( 'GET', "$entidad/productos_offline/", function(){
        global $database, $INSTANCIA;

        $response = array();

        $categoria = isset($_REQUEST['c']) ? $_REQUEST['c'] : null;
        $almacen = isset($_REQUEST['a']) ? $_REQUEST['a'] : null;
        $busqueda = isset($_REQUEST["busqueda"]) ? $_REQUEST["busqueda"] : null;
        $desde = isset($_REQUEST['desde']) ? intval($_REQUEST['desde']) : 0;
        $registros_por_pagina = isset($_REQUEST['registros_pagina']) ? intval($_REQUEST['registros_pagina']) : 500;

        if($registros_por_pagina <= 0)
            $registros_por_pagina = 500;
        if($registros_por_pagina > 1000)
            $registros_por_pagina = 1000;
        if($desde < 0)
            $desde = 0;
    
        $limit = [$desde, $registros_por_pagina];

        $select = [
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN", 
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID (ID_PRODUCTO)",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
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
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS[>]" => 0,
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA[>]" => 0,
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA, 
                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.USO" => "COMERCIAL",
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
        unset($where["LIMIT"]);
        $total = $database->count($from, $join, "*" ,$where);

        $response["response"] = "ok";
        $response["total"] = $total;
        $response["data"] = $results;

        print_r(json_encode($response));

    }, $entidad."get_productos_offline");


// ================ GET SUCURSALES PERMITIDAS ================= 

    /**
     * Devuelve un listado de las sucursales a las que tiene permiso el usuario que está invocando el endpoint
     * Solo recupera aquellos almacenes que están marcados cómo TIPO_ALMACEN = "sucursal"
     *
     * @return json
     *      response:   string    success | error 
     *      usuario:    object    nombre, email del usuario que invocó el endpoint
     *      sucursales: array     todas las sucursales a las que tiene permiso este usuario
    */
// ================ GET SUCURSALES PERMITIDAS ================= 
    /**
     * Devuelve un listado de las sucursales a las que tiene permiso el usuario que está invocando el endpoint
     * Solo recupera aquellos almacenes que están marcados cómo TIPO_ALMACEN = "sucursal"
     *
     * @return json
     *      response:   string    success | error 
     *      usuario:    object    nombre, email del usuario que invocó el endpoint
     *      sucursales: array     todas las sucursales a las que tiene permiso este usuario
    */
    $router->map( 'GET', "$entidad/sucursales-permitidas/", function(){
        global $database, $INSTANCIA, $USUARIO;
        $respuesta = $database -> action(function($database) use (&$INSTANCIA, &$USUARIO, &$results, &$usuario, &$codigo_error, &$mensaje_error)
        {
            $results = $database->select("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                            [
                                                "[>]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_VENDEDOR" => "ID"],
                                                "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_SUCURSAL" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID (ID_ALMACEN)",
                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.PERMITIR_DESCUENTOS",
                                                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.DESCUENTO_MAXIMO"
                                            ],
                                            [
                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_VENDEDOR" => $USUARIO,
                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.TIPO_ALMACEN" => "sucursal",
                                                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO" => 0
                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2]) //Manejo de error por ejecución en BD
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            if(count($results) == 0) //Manejo de error por no tener sucursales asignadas
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No tienes sucursales asignadas.";
                return false;
            }
            $usuario = $database->get("TBL_SUPERADMIN_USUARIOS", ["NOMBRE", "EMAIL"], ["ID"=>$USUARIO]);
            $error_info = $database->error();
            if ($error_info[2]) //Manejo de error por ejecución en BD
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
            $response["usuario"] = $usuario;
            $response["sucursales"] = $results;
        }
        else
        {
            $response["response"] = "error";
            $response["title"] = "¡No se encontraron sucursales!";
            $response["message"] = "Hubo un problema interno al intentar obtener las sucursales a las que tienes permiso.<br> <strong> Código de error: </strong>" .
                                    $codigo_error . " <br> <strong> Mensaje: </strong>" . $mensaje_error .
                                    "<br> <strong>Contacte a su administrador o soporte y envíe una captura del error.</strong>";
        }
        print_r(json_encode($response));
    }, $entidad."get_sucursales_permitidas");


// ================ GET DETALLES DE UN ALMACEN ================= 

    /**
     * Devuelve el detalle de un almacén
     *
     * @param int  a  ID de un almacén válido para esta instancia
     * 
     * @return json
     *      response:   string    success | error 
     *      almacen:    object    datos generales de un almacén
    */
    $router->map( 'GET', "$entidad/almacenbyid/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $response = array();
        $almacen = $_REQUEST["a"];

        $select = "*";

        $from = "TBL_KUBOTIX_INVENTARIO_ALMACENES";
        
        $where = [
                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID" => $almacen,
                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO" => 0
                ];

        $results = $database->get($from, $select, $where);


        $response["response"] = "success";
        $response["almacen"] = $results;

        print_r(json_encode($response));

    }, $entidad."almacenbyid");

// ================ VALIDA SI EL PRODUCTO PUEDE AGREGARSE AL CARRITO ================= 
$router->map( 'GET', "$entidad/agregar_a_carrito/", function(){
    global $database, $INSTANCIA;
    $response = array();
    $id_producto = $_REQUEST['id_producto'];
    $id_almacen = $_REQUEST['id_almacen'];
    $cantidad = $_REQUEST['cantidad'];
    $descuento = $_REQUEST['descuento'];
    $tipo_descuento= $_REQUEST['tipo_descuento'];
    $select = [
        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
        "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN", 
        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID (ID_PRODUCTO)",
        "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID (ID_ALMACEN)",
        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
        "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_INTERNA_CATEGORIA",
    ];

    if ($descuento != null && $descuento != '' && $descuento > 0) {

        if($tipo_descuento == "cantidad")
        {
            $select += ["PRECIO_VENTA" => Medoo\Medoo::raw("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA - $descuento")];
        }
        else if($tipo_descuento == "porcentaje")
        {
            $select += ["PRECIO_VENTA" => Medoo\Medoo::raw("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA - (TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA * $descuento / 100)")];
        }
    }
    else
    {
        $select += ["PRECIO_VENTA" => Medoo\Medoo::raw("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA")];
    }
    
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
    if($database->has("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
        [
            "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA" => ["ID_ORDEN_SALIDA" => "ID"],
            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA" => "ID"],
            "[>]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS" => "ID"],
            "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
        ],
        [
            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_ALMACEN_SALIDA" => $id_almacen,
            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO" => $id_producto,
            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE" =>["CREADA", "CONFIRMADA"],
            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => 0,              
        ]
    )
    ){
        $apartados = $database->query("SELECT ID_PRODUCTO, SUM(CANTIDAD_SOLICITADA) AS TOTAL_SOLICITADOS
                                        FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE
                                        INNER JOIN `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA` ON `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE`.`ID_ORDEN_SALIDA` = `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`ID` 
                                        LEFT JOIN `TBL_KUBOTIX_INVENTARIO_ALMACENES` ON `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`ID_ALMACEN_SALIDA` = `TBL_KUBOTIX_INVENTARIO_ALMACENES`.`ID` 
                                        LEFT JOIN `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS` ON `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`STATUS` = `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`ID` 
                                        INNER JOIN `TBL_KUBOTIX_INVENTARIO_PRODUCTOS` ON `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE`.`ID_PRODUCTO` = `TBL_KUBOTIX_INVENTARIO_PRODUCTOS`.`ID` 
                                        WHERE `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`ID_ALMACEN_SALIDA` = :id_almacen AND `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE`.`ID_PRODUCTO` = :id_producto 
                                        AND `TBL_KUBOTIX_ORDENES_CATALOGO_STATUS`.`NOMBRE` IN ('CREADA','CONFIRMADA') AND `TBL_KUBOTIX_VENTAS_ORDEN_SALIDA`.`ARCHIVADO` = 0                                         
                                        GROUP BY ID_PRODUCTO;", [
                                            ":id_almacen" => $id_almacen,
                                            ":id_producto" => $id_producto                                                
                                        ])->fetchAll();
    }
    $resta = intval($results["EXISTENCIAS"]) - intval($apartados[0]["TOTAL_SOLICITADOS"]);
    
    if (intval($cantidad) <= intval($resta)) { // Si las EXISTENCIAS cubren la cantidad solicitada
        $response["response"] = "success";            
        $response["message"] = "Se puede agregar al carrito la cantidad solicitada";
    }
    else
    {
        $response["response"] = "warning";
        $response["message"] = "No hay más existencias disponibles para agregar al carrito";
    }
    $response["data"] = $results;
    print_r(json_encode($response));
}, $entidad."get_existencias");


// ================ PROCESAMIENTO DE VENTA ================= 

$router->map('POST', "$entidad/procesamiento/venta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $tipo_descuento = "SOBRE VENTA GENERAL"; //NO MOVER SIN AUTORIZACIÓN DE LÍDER O POLO

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    //Lectura e instanciamiento de parámetros recibidos
    $productos = $data["PRODUCTOS"];
    $tipo_pago = $data["TIPO_PAGO"];
    $descripcion_tipo_pago = $data["DESCRIPCION_TIPO_PAGO"];
    $monto_recibido = $data["RECIBIDO"];
    $almacen = $data["ALMACEN"];
    $id_cliente = $data["ID"];
    $folio_voucher = $data["FOLIO_VOUCHER"];
    $descuento_general = $data["PORCENTAJE_DESCUENTO"]; // dato esperado en porcentaje ejem 10% = 10.00
    $subtotal = 0.0;
    $descuento_x_producto = 0.0;
    $hay_descuento_producto = false;
    $monto_descuento = 0.0;
    $monto_propina = $data["MONTO_PROPINA"];
    $uuid_sync = isset($data["UUID_SYNC"]) ? $data["UUID_SYNC"] : null;

    //Arreglos que contendrán los datos de cada inserción y actualización a ejecutar en la transacción
    $updates_existencias = array();
    $inserts_detalle = array();

    //Recorrido de validación de existencias, cálculo de subtotal y preparación de datos para procesar la transacción de venta
    foreach($productos as $producto)
    {
        $producto_bd = $database -> get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", 
                                                [
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                                    "[><]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"]
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS", 
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA", 
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_PRODUCTO_SERVICIO (CLAVE_PRODUCTO_SERVICIO_CATEGORIA)",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.UNIDAD_MEDIDA (UNIDAD_MEDIDA_CATEGORIA)",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.OBJETO_IMPUESTO (OBJETO_IMPUESTO_CATEGORIA)",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_TASA_CUOTA (CLAVE_TASA_CUOTA_CATEGORIA)",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_IMPUESTO (CLAVE_IMPUESTO_CATEGORIA)",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.TIPO_FACTOR_IMPUESTO (TIPO_FACTOR_IMPUESTO_CATEGORIA)",
                                                    "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.VALOR_ASIGNADO_IMPUESTO (VALOR_ASIGNADO_IMPUESTO_CATEGORIA)"
                                                ],
                                                [
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA
                                                ]
        );

        $existencias_producto = $producto_bd["EXISTENCIAS"];
        if(intval($producto["CANTIDAD"]) > intval($existencias_producto))
        {
            $response = ["response"=>"warning", "title" => "¡Advertencia!", 
                            "message"=>"Existencias insuficientes del producto: ".$producto["NOMBRE_PRODUCTO"]];
            print_r(json_encode($response));
            die();
        }

        if(intval($producto["CANTIDAD"]) <= 0 )
        {
            $response = ["response"=>"error", "title" => "¡Problema detectado!", 
                            "message"=>"No se puede hacer una orden de compra con cantidades negativas o cero del producto: ".$producto["NOMBRE_PRODUCTO"]];
            print_r(json_encode($response));
            die();
        }

        $id_producto_servicio_fiscal = $producto_bd["ID_PRODUCTO_SERVICIO"] ? $producto_bd["ID_PRODUCTO_SERVICIO"] : ($producto_bd["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"] ? $producto_bd["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"] : null);
        $id_unidad_medida_fiscal = $producto_bd["ID_UNIDAD_MEDIDA"] ? $producto_bd["ID_UNIDAD_MEDIDA"] : ($producto_bd["UNIDAD_MEDIDA_CATEGORIA"] ? $producto_bd["UNIDAD_MEDIDA_CATEGORIA"] : null);
        $id_objeto_impuesto_fiscal = $producto_bd["ID_OBJETO_IMPUESTO"] ? $producto_bd["ID_OBJETO_IMPUESTO"] : ($producto_bd["OBJETO_IMPUESTO_CATEGORIA"] ? $producto_bd["OBJETO_IMPUESTO_CATEGORIA"] : null);

        $subtotal += floatval($producto_bd["PRECIO_VENTA"]) * floatval($producto["CANTIDAD"]) ;
        $descuentos=0.00;

        if(intval($descuento_general) > 0 || $descuento_general != null || $descuento_general != "")
        {
            $monto_descuento += (floatval($producto_bd["PRECIO_VENTA"]) * floatval($producto["CANTIDAD"])) * floatval($descuento_general) / 100;
            $descuento_x_producto = (floatval($producto_bd["PRECIO_VENTA"]) * floatval($producto["CANTIDAD"])) * floatval($descuento_general) / 100;
            $descuentos = floatval($descuento_general);
        }
        else if($producto["DESCUENTO"] === "descuento_aplicado")
        {
            //verificar el tipo de descuento
            if($producto["TIPO_DESCUENTO"] =="cantidad")
                $descuento_x_producto = floatval($producto["CANTIDAD_DESCUENTO"]) * floatval($producto["CANTIDAD"]);

            else if($producto["TIPO_DESCUENTO"] =="porcentaje")
                $descuento_x_producto = (floatval($producto_bd["PRECIO_VENTA"]) * floatval($producto["CANTIDAD"])) * floatval($producto["PORCENTAJE_DESCUENTO"]) / 100;

            $monto_descuento += $descuento_x_producto;
            $descuentos = floatval($producto["PORCENTAJE_DESCUENTO"]);
            $hay_descuento_producto = true;
        }
        else
        {
            $monto_descuento += 0.00;
            $descuento_x_producto = 0.00;
            $descuento_general = 0.00;
            $descuentos = 0.00;
        }

        // $descuento_x_producto = (floatval($producto_bd["PRECIO_VENTA"]) * floatval($producto["CANTIDAD"])) * floatval($descuento_general) / 100;
        $updates_existencias[] = ["ID_PRODUCTO_ALMACEN" => $producto_bd["ID"], "ID_PRODUCTO" => $producto["ID_PRODUCTO"], 
                                    "ID_ALMACEN" => $producto["ID_ALMACEN"], "CANTIDAD" => $producto["CANTIDAD"], 
                                    "EXISTENCIAS" => $producto_bd["EXISTENCIAS"]];
        $inserts_detalle[] = ["ID_PRODUCTO_ALMACEN" => $producto_bd["ID"], 
                                "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                "ID_CATEGORIA" => $producto_bd["ID_CATEGORIA"],
                                "ID_ALMACEN" => $producto["ID_ALMACEN"],
                                "PRECIO_UNITARIO" => $producto_bd["PRECIO_VENTA"],
                                "CANTIDAD"=>$producto["CANTIDAD"], 
                                "PRECIO_TOTAL"=>(floatval($producto_bd["PRECIO_VENTA"]) * floatval($producto["CANTIDAD"])) -  $descuento_x_producto,
                                "PORCENTAJE_DESCUENTO" => $descuentos,
                                "MONTO_DESCUENTO" => $descuento_x_producto,
                                "COSTO_COMPRA" => $producto_bd["COSTO_COMPRA"],
                                "ID_PRODUCTO_SERVICIO" => $id_producto_servicio_fiscal,
                                "ID_UNIDAD_MEDIDA" => $id_unidad_medida_fiscal,
                                "ID_OBJETO_IMPUESTO" => $id_objeto_impuesto_fiscal,
                                "CLAVE_IMPUESTO_CATEGORIA" => $producto_bd["CLAVE_IMPUESTO_CATEGORIA"],
                                "CLAVE_TASA_CUOTA_CATEGORIA" => $producto_bd["CLAVE_TASA_CUOTA_CATEGORIA"],
                                "TIPO_FACTOR_IMPUESTO_CATEGORIA" => $producto_bd["TIPO_FACTOR_IMPUESTO_CATEGORIA"],
                                "VALOR_ASIGNADO_IMPUESTO_CATEGORIA" => $producto_bd["VALOR_ASIGNADO_IMPUESTO_CATEGORIA"]
                            ];
    }

    $monto_total = floatval($subtotal) - floatval($monto_descuento);
    // $monto_total = floor($monto_total * 100) / 100;

    if(floatval($monto_recibido) <  floatval($monto_total) - 0.01) //Validación de seguridad del total y monto recibido (en caso de violación al sistema en el front)
    {
        $response = ["response"=>"error", "title" => "¡Problema detectado!", "message"=>"El monto no alcanza, probable intento de vulneración al sistema, verifique los datos de la venta y/ recargue la página "];
        print_r(json_encode($response));
        die();
    }
    //Variables de manejo de resultados en la transacción
    $id_ticket = 0;
    $codigo_error = "";
    $mensaje_error = "";
    $resultados = array();

        //Inicia transacción de guardado de venta
        $respuesta = $database->action(function($database) use ($updates_existencias, $inserts_detalle, $tipo_descuento, $descuento_general, $monto_descuento, $monto_total, $hay_descuento_producto, &$id_ticket, &$codigo_error, &$mensaje_error, &$tipo_error, &$resultados, &$almacen, &$tipo_pago, &$descripcion_tipo_pago, &$subtotal, &$id_cliente, &$folio_voucher, $data, $INSTANCIA, $USUARIO, $monto_propina, $uuid_sync) 
        {   
            $caja_abierta = $database->get("TBL_KUBOTIX_POS_CAJAS_ABIERTAS", "*", 
                                            [
                                                "ID_VENDEDOR_APERTURA" => $USUARIO,
                                                "CAJA_ABIERTA" => 1, // Debe estar abierta en este momento
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
            );
            
            // Si no existe una caja abierta en este momento, bloquear la venta
            if (!$caja_abierta) {
                $tipo_error = "REGLA DE NEGOCIO";
                $codigo_error = "INT-002";
                $mensaje_error = "No tienes una caja abierta. Debes abrir una caja antes de realizar una venta.";
                return false;
            }
                        
            $caja_cerrada_sin_corte = $database->get("TBL_KUBOTIX_POS_CAJAS_ABIERTAS", "*", 
                                                    [
                                                        "ID_VENDEDOR_APERTURA" => $USUARIO, 
                                                        "ID_CORTE_CAJA" => NULL,
                                                        "CAJA_ABIERTA" => 0, 
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $tipo_error = "CONSULTA SQL";
                $codigo_error = "BDS-000001 | " . $error_info[1];
                $mensaje_error = "Error en la consulta de cajas abiertas: " . $error_info[2];
                return false;
            }

            if ($caja_cerrada_sin_corte)
            {
                $tipo_error = "REGLA DE NEGOCIO";
                $codigo_error = "INT-001";
                $mensaje_error = "Debes realizar el proceso de corte de caja pendiente primero";
                return false;
            }

            $max_descuentos=0.00;
            $resumen_descuentos = "";
            //validad si tenemos descuento general mayor a 0 o diferente de null o vacio
            if($descuento_general > 0 || $descuento_general != null || $descuento_general != "" || $hay_descuento_producto) 
            {
                //Validar si la instancia tiene permiso de descuentos
                $permiso_descuento = $database->get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                    [
                                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"                                                    
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "VNT_POS_PERMITIR_DESCUENTOS"
                                                    ]
                );
    
                $error_info = $database->error();
                if ($error_info[2]) //Manejo de error por ejecución en BD
                {
                    $tipo_error = "CONSULTA SQL";
                    $codigo_error = "BDS-000002 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
    
                if($permiso_descuento["VALOR"] == "true")
                {
                    //Validar si el usuario tiene permiso de descuentos en la sucursal
                    $permiso_sucursal = $database-> get ("TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                                            [
                                                                "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_VENDEDOR" => "ID"]
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.PERMITIR_DESCUENTOS",
                                                                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.DESCUENTO_MAXIMO"
                                                            ],
                                                            [
                                                                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_VENDEDOR" => $USUARIO,
                                                                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ID_SUCURSAL" => $almacen,
                                                                "TBL_KUBOTIX_POS_ALMACEN_USUARIO.ARCHIVADO" => 0
                                                            ]
                    );
    
                    $error_info = $database->error();
                    if ($error_info[2]) 
                    {
                        $tipo_error = "CONSULTA SQL";
                        $codigo_error = "BDS-000003 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
    
                    if($permiso_sucursal["PERMITIR_DESCUENTOS"] == 1)
                    {
                        if($descuento_general > 0 || $descuento_general != null || $descuento_general != "")
                        {
                            $resumen_descuentos = "Venta realizada exitosamente" . ($monto_descuento > 0 ? " con $descuento_general % de descuento por tipo '$tipo_descuento' " : " sin descuentos");
                            if($descuento_general > $permiso_sucursal["DESCUENTO_MAXIMO"])
                            {
                                $codigo_error = "INT-003";
                                $mensaje_error = "El descuento no puede ser mayor al permitido por la sucursal.";
                                return false;
                            }
                        }
                        else if($hay_descuento_producto)
                        {
                            $max_descuentos = floatval($permiso_sucursal["DESCUENTO_MAXIMO"]);
                            $tipo_descuento = "SOBRE PRODUCTO";
                            $resumen_descuentos = "Venta realizada exitosamente" . ($monto_descuento > 0 ? " con un maximo del $max_descuentos % de descuento por tipo '$tipo_descuento' " : " sin descuentos");
                        }
                    }
                    else
                    {
                        $tipo_error = "REGLA DE NEGOCIO";
                        $codigo_error = "INT-004";
                        $mensaje_error = "El usuario no tiene permiso para hacer descuentos en esta sucursal.";
                        return false;
                    }
                    
                }
                else
                {
                    $tipo_error = "REGLA DE NEGOCIO";
                    $codigo_error = "INT-002";
                    $mensaje_error = "La instancia no tiene permiso para hacer descuentos.";
                    return false;
                }
                

            }
            //Generación del ticket general 
            $resultado = $database -> insert( "TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_ALMACEN" => $almacen,
                                                    "TIPO_PAGO" => $tipo_pago,
                                                    "DESCRIPCION_TIPO_PAGO" => $descripcion_tipo_pago,                                            
                                                    "MONTO" => ($subtotal - $monto_descuento),
                                                    "PORCENTAJE_DESCUENTO" => $descuento_general > 0 ? $descuento_general : 0.00,
                                                    "MONTO_DESCUENTO" => $monto_descuento,
                                                    "MONTO_PROPINA" => floatval($monto_propina),
                                                    "SUBTOTAL" => $subtotal,
                                                    "TIPO_DESCUENTO" => $monto_descuento > 0 ? $tipo_descuento : "",
                                                    "UUID_SYNC" => $uuid_sync,
                                                    "ID_CLIENTE" => $id_cliente,
                                                    "RESUMEN" => $resumen_descuentos,
                                                    "FOLIO_VOUCHER" => $folio_voucher,
                                                    "FECHA"=> Medoo\Medoo::raw('NOW()'),
                                                    "HORA" => Medoo\Medoo::raw('NOW()'),
                                                    "USUARIO_CREACION" => $USUARIO
                                                ]
            );  
            if ($database->error()[2])
            {
                $error_info = $database->error();
                $tipo_error = "CONSULTA SQL";
                $codigo_error = "BDS-000004 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            $id_ticket = $database -> id();

            if($tipo_pago == "TRANSFERENCIA")
            {
                //Generación del ticket general 
                $resultado = $database -> insert( "TBL_KUBOTIX_POS_VENTAS_TRANSFERENCIA_EXTENDS_TICKETS",
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_TICKET" => $id_ticket,
                                                        "ID_CUENTA_DESTINO" => $data["TRANSFERENCIA"]["ID_CUENTA_DESTINO"],
                                                        "NOMBRE_EMISOR" => $data["TRANSFERENCIA"]["NOMBRE_EMISOR"],
                                                        "CLABE_INTERBANCARIA" => $data["TRANSFERENCIA"]["CLABE_EMISOR"],
                                                        "CLAVE_RASTREO" => $data["TRANSFERENCIA"]["CLAVE_RASTREO"],
                                                        "CONCEPTO"=> $data["TRANSFERENCIA"]["CONCEPTO"],
                                                        "REFERENCIA_NUMERICA" => $data["TRANSFERENCIA"]["REFERENCIA_NUMERICA"],
                                                        "USUARIO_CREACION" => $USUARIO,
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ]
                );  
                if ($database->error()[2])
                {
                    $error_info = $database->error();
                    $tipo_error = "CONSULTA SQL";
                    $codigo_error = "BDS-000005 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            //Actualización de existencias de cada producto y guardado en bitácora de movimiento de inventario de cada uno
            foreach ($updates_existencias as $update)
            {
                //Actualización de existencias
                $resultado = $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                                                    [
                                                        'EXISTENCIAS[+]' => (-1 * intval($update['CANTIDAD']))
                                                    ],
                                                    [
                                                        'ID' => $update['ID_PRODUCTO_ALMACEN'],
                                                        'ID_PRODUCTO' => $update['ID_PRODUCTO'],
                                                        'ID_ALMACEN' => $update['ID_ALMACEN']
                                                    ]
                );

                if ($database->error()[2])
                {
                    $error_info = $database->error();
                    $tipo_error = "CONSULTA SQL";
                    $codigo_error = "BDS-000006 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

            // Inserción en bitácora
            $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_PRODUCTO_ALMACEN" => $update['ID_PRODUCTO_ALMACEN'],
                                                "TIPO_MOVIMIENTO" => "SALIDA",
                                                "EXISTENCIA_ANTERIOR" => $update['EXISTENCIAS'],
                                                "EXISTENCIA_NUEVA"=> (intval($update['EXISTENCIAS']) - intval($update['CANTIDAD'])),
                                                "CANTIDAD" => $update['CANTIDAD'],
                                                "DESDE" => $almacen,
                                                "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                                "USUARIO_MOVIMIENTO" => $USUARIO
                                            ]
            );

                if ($database->error()[2])
                {
                    $error_info = $database->error();
                    $tipo_error = "CONSULTA SQL";
                    $codigo_error = "BDS-000007 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            //Guardado del detalle de cada producto asociado al ticket de venta general
            foreach ($inserts_detalle as $insert)
            {
                if($hay_descuento_producto)
                {
                    //verificar si el descuento del producto no es mayor al permitido
                    if($insert["PORCENTAJE_DESCUENTO"] > $max_descuentos)
                    {
                        $codigo_error = "INT-005";
                        $mensaje_error = "El descuento no puede ser mayor al permitido por la sucursal";
                        $tipo_error = "REGLA DE NEGOCIO";
                        return false;
                    }
                }

                $resultado = $database->insert('TBL_KUBOTIX_POS_VENTAS_DETALLADAS',    
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_TICKET" => $id_ticket,
                                                "ID_PRODUCTO_ALMACEN" => $insert["ID_PRODUCTO_ALMACEN"],
                                                "ID_PRODUCTO_SERVICIO" => $insert["ID_PRODUCTO_SERVICIO"],
                                                "ID_UNIDAD_MEDIDA" => $insert["ID_UNIDAD_MEDIDA"],
                                                "ID_OBJETO_IMPUESTO" => $insert["ID_OBJETO_IMPUESTO"],
                                                "PRECIO_UNITARIO" => $insert["PRECIO_UNITARIO"],
                                                "COSTO_COMPRA" => $insert["COSTO_COMPRA"],
                                                "CANTIDAD"=> $insert["CANTIDAD"],
                                                "PRECIO_TOTAL" => $insert["PRECIO_TOTAL"],
                                                "PORCENTAJE_DESCUENTO" => $insert["PORCENTAJE_DESCUENTO"],
                                                "MONTO_DESCUENTO" => $insert["MONTO_DESCUENTO"],
                                            ]
                );

                if ($database->error()[2])
                {
                    $error_info = $database->error();
                    $tipo_error = "CONSULTA SQL";
                    $codigo_error = "BDS-000008 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $venta_detallada = $database -> id();

                if($insert["ID_OBJETO_IMPUESTO"] == '02')
                {
                    $id_producto_almacen = $database->get('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN','*',
                                                            [
                                                                'ID' => $insert["ID_PRODUCTO_ALMACEN"],
                                                                'ID_INSTANCIA' => $INSTANCIA,
                                                                'ARCHIVADO' => 0
                                                            ]
                    );
    
                    if ($database->error()[2])
                    {
                        $error_info = $database->error();
                        $tipo_error = "CONSULTA SQL";
                        $codigo_error = "BDS-000009 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }
    
                    $productos_impuestos = $database->select('TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO',
                                                                
                                                                [
                                                                    '[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA' => ['CLAVE_TASA_O_CUOTA' => 'CLAVE']
                                                                ],
                                                                [
                                                                    'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID',
                                                                    'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA',
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_IMPUESTO",
                                                                    "TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.TIPO_FACTOR",
                                                                    'TIPO_IMPUESTO' => Medoo\Medoo::raw("IF (TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.TRASLADO = 'SI', 'TRASLADADO', 'RETENIDO')"),
                                                                    'TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.FACTOR',
                                                                    'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.VALOR_ASIGNADO_IMPUESTO',
                                                                    'TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.IMPUESTO',
                                                                ],
                                                                [
                                                                    'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_INSTANCIA' => $INSTANCIA,
                                                                    'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO' => $id_producto_almacen['ID_PRODUCTO'],
                                                                    'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO' => 0,
                                                                    'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN' => $id_producto_almacen['ID_ALMACEN']
                                                                ]
                    );
    
                    if ($database->error()[2])
                    {
                        $error_info = $database->error();
                        $tipo_error = "CONSULTA SQL";
                        $codigo_error = "BDS-000011 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        return false;
                    }

                    if (!$productos_impuestos 
                        && $insert["ID_CATEGORIA"] 
                        && isset($insert["CLAVE_TASA_CUOTA_CATEGORIA"]) 
                        && $insert["CLAVE_TASA_CUOTA_CATEGORIA"] 
                        && isset($insert["CLAVE_IMPUESTO_CATEGORIA"]) 
                        && $insert["CLAVE_IMPUESTO_CATEGORIA"])
                    {
                        $tasa_cuota = $database->get('TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA',
                                                        [
                                                            'CLAVE',
                                                            'TRASLADO',
                                                            'FACTOR',
                                                            'IMPUESTO'
                                                        ],
                                                        [
                                                            'CLAVE' => $insert["CLAVE_TASA_CUOTA_CATEGORIA"]
                                                        ]
                        );

                        if ($database->error()[2])
                        {
                            $error_info = $database->error();
                            $tipo_error = "CONSULTA SQL";
                            $codigo_error = "BDS-000011B | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            return false;
                        }

                        if ($tasa_cuota && $tasa_cuota['CLAVE'])
                        {
                            $productos_impuestos = [
                                [
                                    'ID' => null,
                                    'CLAVE_TASA_O_CUOTA' => $tasa_cuota['CLAVE'],
                                    'CLAVE_IMPUESTO' => $insert["CLAVE_IMPUESTO_CATEGORIA"],
                                    'TIPO_FACTOR' => $insert["TIPO_FACTOR_IMPUESTO_CATEGORIA"],
                                    'TIPO_IMPUESTO' => ($tasa_cuota['TRASLADO'] == 'SI' ? 'TRASLADADO' : 'RETENIDO'),
                                    'FACTOR' => $tasa_cuota['FACTOR'],
                                    'VALOR_ASIGNADO_IMPUESTO' => $insert["VALOR_ASIGNADO_IMPUESTO_CATEGORIA"],
                                    'IMPUESTO' => $tasa_cuota['IMPUESTO']
                                ]
                            ];
                        }
                    }
    
                    if ($productos_impuestos)
                    {
                        foreach ($productos_impuestos as $producto_impuesto)
                        {
                            if(!$producto_impuesto['VALOR_ASIGNADO_IMPUESTO'])
                            {
                                $producto_impuesto['VALOR_ASIGNADO_IMPUESTO'] = 0.0;
                            }

                            $data_impuesto = [
                                'ID_INSTANCIA' => $INSTANCIA,
                                'ID_TICKET_DETALLE' => $venta_detallada,
                                'ID_IMPUESTO' => $producto_impuesto['CLAVE_TASA_O_CUOTA'],
                                "CLAVE_IMPUESTO" => $producto_impuesto['CLAVE_IMPUESTO'],
                                'TIPO_IMPUESTO' => $producto_impuesto['TIPO_IMPUESTO'],
                                'FACTOR' => $producto_impuesto['TIPO_FACTOR'],
                                'IMPUESTO' => $producto_impuesto['IMPUESTO'],
                                'PORCENTAJE_IMPUESTO' => $producto_impuesto['VALOR_ASIGNADO_IMPUESTO'],
                                'USUARIO_CREACION' => $USUARIO,
                            ];

                            if($producto_impuesto['ID'] !== null)
                            {
                                $data_impuesto['ID_PRODUCTO_IMPUESTO'] = $producto_impuesto['ID'];
                            }
                            else
                            {
                                $insert_producto_impuesto = $database->insert("TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO", [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ALMACEN" => $insert["ID_ALMACEN"],
                                    "CLAVE_IMPUESTO" => $producto_impuesto['CLAVE_IMPUESTO'],
                                    "ID_PRODUCTO" => $insert["ID_PRODUCTO"],
                                    "TIPO_FACTOR" => $producto_impuesto['TIPO_FACTOR'],
                                    "CLAVE_TASA_O_CUOTA" => $producto_impuesto['CLAVE_TASA_O_CUOTA'],
                                    "DETALLE" => "Impuesto insertado desde la categoría del producto",
                                    "VALOR_ASIGNADO_IMPUESTO" => $producto_impuesto['VALOR_ASIGNADO_IMPUESTO'],
                                    "USUARIO_CREACION" => $USUARIO
                                ]);

                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = "BD-000000000 | ".$error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }

                                $id_producto_impuesto_nuevo = $database->id();
                                $data_impuesto['ID_PRODUCTO_IMPUESTO'] = $id_producto_impuesto_nuevo;

                                $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS", [
                                    "ID_PRODUCTO_SERVICIO" => $insert["ID_PRODUCTO_SERVICIO"],
                                    "ID_UNIDAD_MEDIDA" => $insert["ID_UNIDAD_MEDIDA"],
                                    "ID_OBJETO_IMPUESTO" => $insert["ID_OBJETO_IMPUESTO"],
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ], [
                                    "ID" => $insert["ID_PRODUCTO"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]);

                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = "BD-000000000 | ".$error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
    
                            $resultado_impuestos = $database->insert('TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS', $data_impuesto);
                    
                            if ($database->error()[2])
                            {
                                $error_info = $database->error();
                                $tipo_error = "CONSULTA SQL";
                                $codigo_error = "BDS-000012 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                return false;
                            }
                        }
                    }
                }

            }

            //Validación adicional de seguridad si es que la inserción principal del ticket no fue realizada correcta,emte y no se generó un código de error 
            if ($id_ticket == 0)
            {
                $codigo_error = "-001";
                $mensaje_error = "Algo falló al intentar la transacción";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

        return true;
    }, true, $updates_existencias, $inserts_detalle, $id_ticket, $codigo_error, $mensaje_error, $resultados, $almacen, $tipo_pago, $subtotal, $INSTANCIA, $USUARIO);

        if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
        {
            if($tipo_pago == "EFECTIVO"){
                $response = [   
                                "response"=>"success", 
                                "title" => "¡Venta cerrada correctamente!", 
                                "message"=>"La venta fue procesada correctamente <br>TOTAL: <strong>$ ".
                                round(floatval($monto_total),2)."</strong><br>CAMBIO: <strong>$ ". abs(round( (floatval($monto_recibido) - floatval($monto_total)), 2)).
                                                "</strong> <br> TICKET: <strong>".$id_ticket."</strong>"
                            ];
            }
            else if ($tipo_pago == "TARJETA" || $tipo_pago == "TRANSFERENCIA")
            {
                $response = [
                                "response"=>"success", 
                                "title" => "¡Venta cerrada correctamente!", 
                                "message"=>"La venta fue procesada correctamente <br>TOTAL: <strong>$ ".
                                floatval($monto_total)."</strong><br> TICKET: <strong>".$id_ticket."</strong>"
                            ];
            }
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
                                        "RUTA_SERVICIO" => "POST::/procesamiento/venta/",
                                        "UBICACION_ARCHIVO" => "kubotix-puntodeventa.php",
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
                                "title" => "¡No se pudo concretar la venta! ",
                                "message" => "Hubo un problema interno al intentar realizar la venta.\n" . $mensaje_error . "<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "¡No se pudo concretar la venta!",
                                "message" => "Hubo un problema interno al intentar realizar la venta. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
            
        }

        $response["id_ticket"] = $id_ticket;
        print_r(json_encode($response));

}, $entidad."procesar_venta");


// ================ BUSQUEDA DE USUARIOS =================
$router->map('GET', "$entidad/buscar/usuarios/", function() {
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();
    $busqueda = $_REQUEST["b"];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    
    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data, &$busqueda)
    {
        if(!$busqueda)
        {
            $mensaje_error = "No se recibió un valor para buscar";
            $codigo_error = "SOP0001";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $data = $database->select(
                                "TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                [
                                    "[>]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["ID" => "ID_CLIENTE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["ID_DOMICILIO_FISCAL_CLIENTE" => "ID"]
                                ],
                                [
                                    'TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE',
                                    'TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_1',
                                    'TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA',
                                    'TBL_KUBOTIX_COMERCIAL_CLIENTES.ID',
                                    'TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL',
                                    'TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL',
                                    'TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC',
                                    'TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL',
                                    'TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL',
                                    'TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI',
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
            "message"=>"Búsqueda exitosa",
            "data" => $data[0],
            "count" => count($data)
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
                                    "RUTA_SERVICIO" => "GET::/buscar/usuarios/",
                                    "UBICACION_ARCHIVO" => "kubotix-puntodeventa.php",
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
                            "message" => "No se pudo obtener la información del cliente. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención del cliente",
                            "message" => "No se pudo obtener la información del cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }
    print_r(json_encode($response));        
}, $entidad . "_buscar_usuarios");

// ================ INSERT DE USUARIOS =================        
$router->map('POST', "$entidad/registrar/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $data_usuario = file_get_contents('php://input');
    $usuario = json_decode($data_usuario, true);
    $id_cliente_insert = 0;
    $data = array();        

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$usuario, &$id_cliente_insert)
    {
        if(!$usuario)
        {
            $mensaje_error = "No se recibió los datos del usuario.";
            $codigo_error = "SOP0002";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        //Validar que al menos uno de los campos de contacto esté presente
        if(empty($usuario["nombre"]) && empty($usuario["telefono1"]) && empty($usuario["email"]))
        {
            $codigo_error = "ERR-000000000 | Datos de contacto incompletos";
            $mensaje_error = "Es importante agregar al menos el nombre, teléfono o email del cliente";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        //Buscar si ya existe el cliente
        $condiciones_busqueda = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];

        $condiciones_or = [];
        
        if(!empty($usuario["nombre"]))
        {
            $condiciones_or["NOMBRE[~]"] = $usuario["nombre"];
        }
        
        if(!empty($usuario["telefono1"]))
        {
            $condiciones_or["TELEFONO_1[~]"] = $usuario["telefono1"];
        }
        
        if(!empty($usuario["email"]))
        {
            $condiciones_or["EMAIL[~]"] = $usuario["email"];
        }

        if(!empty($condiciones_or))
        {
            $condiciones_busqueda["OR"] = $condiciones_or;
        }

        $existencia_cliente = $database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", $condiciones_busqueda);

        if($existencia_cliente)
        {
            $mensaje_error = "El cliente ya ha sido registrado.";
            $codigo_error = "SOP0003";
            $tipo_error = "REGLA DE NEGOCIO";
            return false;
        }
        if($usuario["factura"])
        {
            if(!($database->has("TBL_KUBOTIX_FACTURACION_CATALOGO_CODIGO_POSTAL", ["CLAVE" => $usuario["codigo_postal"]])))
            {
                $mensaje_error = "El código postal no existe.";
                $codigo_error = "SOP0004";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;            
            }
        
            $datos_codigo_postal = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_CODIGO_POSTAL",
                                                        [
                                                            "ESTADO",
                                                            "MUNICIPIO",
                                                        ],
                                                        [
                                                            "CLAVE" => $usuario["codigo_postal"],
                                                            "LIMIT" => 1
                                                        ]            
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000002 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->insert("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "CLAVE_CODIGO_POSTAL" => $usuario["codigo_postal"],
                                            "CLAVE_MUNICIPIO" => $datos_codigo_postal[0]['MUNICIPIO'],                                            
                                            "CLAVE_ESTADO" => $datos_codigo_postal[0]['ESTADO'],
                                            "CLAVE_PAIS" => 'MEX',                                                                                                             
                                        ]
            );            
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000003 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $id_domicilio_insert = $database -> id();
        }
        
        $database->insert('TBL_KUBOTIX_COMERCIAL_CLIENTES',
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "NOMBRE" => $usuario["nombre"],
                                    "TELEFONO_1" => $usuario["telefono1"],
                                    "EMAIL" => $usuario["email"],
                                    "RFC" => $usuario["RFC"],
                                    "RAZON_SOCIAL" => $usuario["razon_social"],
                                    "ID_DOMICILIO_FISCAL_CLIENTE" => $id_domicilio_insert                
                                ]
        );
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000004 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $id_cliente_insert = $database -> id();

        if($usuario["factura"])
        {
            $database->insert("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $id_cliente_insert,
                                    "CLAVE_REGIMEN_FISCAL" => $usuario['regimen_fiscal'],
                                    "CLAVE_USO_CFDI" => $usuario['uso_cfdi'],                                                                                                                
                                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000005 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        
        $data = $database->get("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                [
                                    "ID",
                                    "NOMBRE",
                                    "TELEFONO_1",
                                    "EMAIL",
                                    "RFC",
                                    "RAZON_SOCIAL",
                                    "ID_DOMICILIO_FISCAL_CLIENTE"
                                ],
                                [
                                    "ID" => $id_cliente_insert,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
        );
        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
            "response" =>"success", 
            "title" => "¡Cliente registrado correctamente!", 
            "message" =>"El cliente fue registrado correctamente.",            
            "data" => $data,
            "ID" => $id_cliente_insert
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
                                    "RUTA_SERVICIO" => "POST::/registrar/usuario/",
                                    "UBICACION_ARCHIVO" => "kubotix-puntodeventa.php",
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
                            "title" => "¡Falló al registrar el cliente!",
                            "message" => $mensaje_error . " <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Falló al registrar!",
                            "message" => "No se pudo registrar la información del cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));                                
}, $entidad . "_registrar_usuario");


// ================ CREAR SESION USUARIO ================= 

    $router->map( 'POST', "$entidad/session/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $almacen = file_get_contents('php://input');
        $almacen = json_decode($almacen, true);
        $fecha = Medoo\Medoo::raw('NOW()');
        $hash = md5(date("YmdHmi"). $USUARIO);

        $database->action(function($database) use (&$almacen,$USUARIO,$INSTANCIA,&$fecha, &$hash) {

            $database->insert("TBL_KUBOTIX_POS_SESIONES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_USUARIO" => $USUARIO,
                "STATUS" => 'activo',
                "ID_ALMACEN" => $almacen["ID_ALMACEN"],
                "HASH" => $hash,
                "FECHA_CREACION" => $fecha,
            ]);
            
        });

    }, $entidad."crear_sesion");

// ================ BUSCAR SESIONES ACTIVAS ================= 

    $router->map( 'GET', "$entidad/session/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $response = array();
        $fecha = date('Y-m-d');

        $select = [
            "TBL_KUBOTIX_POS_SESIONES.ID_INSTANCIA",
            "TBL_KUBOTIX_POS_SESIONES.ID_ALMACEN",
            "TBL_KUBOTIX_POS_SESIONES.ID_USUARIO",
            "TBL_KUBOTIX_POS_SESIONES.STATUS",
            "TBL_KUBOTIX_POS_SESIONES.HASH",
            "TBL_KUBOTIX_POS_SESIONES.FECHA_CREACION",
            "TBL_KUBOTIX_POS_SESIONES.FECHA_ACTUALIZACION",
            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
        ];

        $from = "TBL_KUBOTIX_POS_SESIONES";
        
        $join = [
                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_POS_SESIONES.ID_ALMACEN" => "ID"],
                ];

        $where = [
                    "TBL_KUBOTIX_POS_SESIONES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_POS_SESIONES.ID_USUARIO" => $USUARIO,
                    "TBL_KUBOTIX_POS_SESIONES.STATUS" => 'activo',
                    "TBL_KUBOTIX_POS_SESIONES.FECHA_CREACION" => $fecha,
                ];

        
        $results = $database->get($from, $join, $select, $where);  

        if($results)
        {
            $permisos_vendedor = $database->get("TBL_KUBOTIX_POS_ALMACEN_USUARIO", 
                                                [
                                                    "PERMITIR_DESCUENTOS",
                                                    "DESCUENTO_MAXIMO",
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_VENDEDOR" => $USUARIO,
                                                    "ID_SUCURSAL" => $results["ID_ALMACEN"],
                                                    "ARCHIVADO" => 0
                                                ]
            );

            $results["PERMISOS_VENDEDOR"] = $permisos_vendedor;
        }
         
       
        $response["response"] = "success";
        $response["sesion"] = $results;

        print_r(json_encode($response));

    }, $entidad."get_sesiones");
    
// ================ CERRAR SESION USUARIO ================= 

    $router->map( 'PUT', "$entidad/session/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $hash = file_get_contents('php://input');
        $hash = json_decode($hash, true);
        $fecha = Medoo\Medoo::raw('NOW()');

        $database->action(function ($database) use ($USUARIO,$INSTANCIA,&$fecha,&$hash) {

            $data = $database->update("TBL_KUBOTIX_POS_SESIONES",[
                "STATUS" => "cerrado",
                "FECHA_ACTUALIZACION" => $fecha
            ],["HASH" => $hash["HASH"]]);

        });
        $response = array();
            
        $response["response"] = "success";
        $response["message"] = "Se cerró la sesión correctamente.";

        /* print_r(json_encode($response)); */

    }, $entidad."cerrar_sesion");
    
    // ================= GET ALL CATEGORIAS ===================

    /**
     * Devuelve todas las categorías existentes en el sistema
     *
     * @return json
     *      response:   string  success
     *      data:       array   Todas las categorías con su id, nombre corto y nombre largo
    */
    $router->map("GET", "$entidad/categorias/", function () {
        global $INSTANCIA, $database;

        $data = $database->select("TBL_KUBOTIX_INVENTARIO_CATEGORIAS",
            [
                "ID",
                "NOMBRE_CORTO_CATEGORIA",
                "NOMBRE_LARGO_CATEGORIA"
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        );

        $response = ["response" => "success", "data" => $data];

        print_r(json_encode($response));

    }, $entidad . "_get_categorias_all");

// ================= INSERT CARRITO  ====================
$router->map("POST", "$entidad/guardar_carrito_abierto/", function () {
    global $INSTANCIA, $database, $USUARIO;
    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $articulos = $data["ITEMS"];

    $fecha = date('Y-m-d');
    $fecha_vencimiento = date("Y-m-d", strtotime("+1 week"));

    if ($database->has("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS",["NOMBRE" => $data["NOMBRE"], "ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $data["ID_ALMACEN"], "ARCHIVADO" => 0, "ESTADO" => "EN PROCESO"])){
        $response = ["response" => "error", "message" => "Ya se cuenta con un carrito guardado con el mismo nombre."];
        print_r(json_encode($response));
        return false;
    }

    //Se guarda el carrito y su información general
    $carrito = $database->insert("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_ALMACEN" => $data["ID_ALMACEN"],
                                        "NOMBRE" => $data["NOMBRE"],
                                        "SUBTOTAL" => $data["SUBTOTAL"],
                                        "FECHA_MOVIMIENTO" => $fecha,
                                        "FECHA_VENCIMIENTO" => $fecha_vencimiento,                                            
                                        "USUARIO_CREACION" => $USUARIO
                                    ]
    );

    $id = $database->id();

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    //Se guarda cada artículo dentro del carrito con su información
    foreach($articulos as $key => $art){
        //Obtenemos la información de los artículos
        $info = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => 
        ["ID_PRODUCTO" => "ID"]],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID","ID_PRODUCTO", "ID_ALMACEN", "EXISTENCIAS", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $art["ID_ALMACEN"], "ID_PRODUCTO" => $art["ID_PRODUCTO"]]);

        $database->insert("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",
                            [
                                "ID_CANASTA" => $id,
                                "ID_PRODUCTO" => $art["ID_PRODUCTO"],
                                "CANTIDAD" => $art["CANTIDAD"],
                                "USUARIO_CREACION" => $USUARIO
                            ]
        );
        

        //Se realiza una retención de la cantidad del artículo en el inventario
        $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                    [
                        'EXISTENCIAS[+]' => (-1 * intval($art['CANTIDAD']))
                    ],
                    [
                        'ID_INSTANCIA' => $INSTANCIA,
                        'ID_PRODUCTO' => $art['ID_PRODUCTO'],
                        'ID_ALMACEN' => $art['ID_ALMACEN']
                    ]
        );

        //Se inserta el movimiento en la bitácora
        $bitacora = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_PRODUCTO_ALMACEN" => $info['ID'],
                                            "TIPO_MOVIMIENTO" => "SALIDA",
                                            "EXISTENCIA_ANTERIOR" => $info['EXISTENCIAS'],
                                            "EXISTENCIA_NUEVA"=> (intval($info['EXISTENCIAS']) - intval($art['CANTIDAD'])),
                                            "CANTIDAD" => $art['CANTIDAD'],
                                            "DESDE" => $data["ID_ALMACEN"],
                                            "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                            "USUARIO_MOVIMIENTO" => $USUARIO,
                                            "RESUMEN" => "Salida de ".$art['CANTIDAD']." unidades del producto ".$info["NOMBRE_PRODUCTO"]." (SKU:".$info["SKU"].") por creación de carrito de compra ".$id." en punto de venta."
                                        ]
        );
    }

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response = ["response" => "success", "data" => $carrito, "last" => $database->last()];
    print_r(json_encode($response));
}, $entidad."_guardar_carrito_abierto");

// ================= UPDATE CARRITO  ====================
$router->map("PUT", "$entidad/update_carrito_abierto/", function () {
    global $INSTANCIA, $database, $USUARIO;
    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $articulos = $data["ITEMS"];

    $fecha = date('Y-m-d');
    $fecha_vencimiento = date("Y-m-d", strtotime("+1 week"));

    //Se actualiza la información general del carrito
    $carrito = $database->update("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS",
                                    [                                        
                                        "NOMBRE" => $data["NOMBRE"],       
                                        "SUBTOTAL" => $data["SUBTOTAL"],                                 
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                                              
                                    ],
                                    [
                                        "ID" => $data["ID_CARRITO"],
                                        "ARCHIVADO" => 0,
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
    );

    $id = $database->id();

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }
    
    //Obtenemos los artículos del carrito para comprobar si alguno fue elimininado para archivarlo
    $artCarrtio = $database->select("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",
                                    "*",
                                    [
                                        "ID_CANASTA" => $data["ID_CARRITO"]
                                    ]
    );        

    $artId = [];

    foreach($articulos as $key => $art){
        array_push($artId, $art["ID_PRODUCTO"]);
        //Si ya existe el artículo se actualiza la información de este
        if($database->has("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",["ID_CANASTA" => $data["ID_CARRITO"], "ID_PRODUCTO" => $art["ID_PRODUCTO"], "ARCHIVADO" => 0])){

            $info = $database->get("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES","*",["ID_CANASTA" => $data["ID_CARRITO"],"ID_PRODUCTO" => $art["ID_PRODUCTO"]]);
            
            $infoart = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => 
            ["ID_PRODUCTO" => "ID"]],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID","ID_PRODUCTO", "ID_ALMACEN", "EXISTENCIAS", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $art["ID_ALMACEN"], "ID_PRODUCTO" => $art["ID_PRODUCTO"]]);

            $resta_inventario = intval($art['CANTIDAD']) - intval($info['CANTIDAD']);

            $database->update("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",
                        [
                            "CANTIDAD" => $art["CANTIDAD"]                                            
                        ],
                        [
                            "ID_CANASTA" => $data["ID_CARRITO"],
                            "ID_PRODUCTO" => $art["ID_PRODUCTO"]
                        ]
            );   
            //Se actualiza la retención de la cantidad del artículo del inventario          
            $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                        [
                            'EXISTENCIAS[+]' => (-1 * intval($resta_inventario))
                        ],
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'ID_PRODUCTO' => $art['ID_PRODUCTO'],
                            'ID_ALMACEN' => $art['ID_ALMACEN']
                        ]
            );
            //Se inserta el movimiento en la bitácora
            if ($resta_inventario > 0){
                $bitacora = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_PRODUCTO_ALMACEN" => $infoart['ID'],
                                "TIPO_MOVIMIENTO" => "SALIDA",
                                "EXISTENCIA_ANTERIOR" => $infoart['EXISTENCIAS'],
                                "EXISTENCIA_NUEVA"=> (intval($infoart['EXISTENCIAS']) - intval($resta_inventario)),
                                "CANTIDAD" => $resta_inventario,
                                "DESDE" => $art["ID_ALMACEN"],
                                "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                "USUARIO_MOVIMIENTO" => $USUARIO,
                                "RESUMEN" => "Salida de ".$resta_inventario." unidades del producto ".$infoart["NOMBRE_PRODUCTO"]." (SKU:".$infoart["SKU"].") al ser agregados al carrito de compra ".$data["ID_CARRITO"]." en punto de venta."
                            ]
                    );
            }
            else if ($resta_inventario < 0){
                $bitacora = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_PRODUCTO_ALMACEN" => $infoart['ID'],
                            "TIPO_MOVIMIENTO" => "ENTRADA",
                            "EXISTENCIA_ANTERIOR" => $infoart['EXISTENCIAS'],
                            "EXISTENCIA_NUEVA"=> (intval($infoart['EXISTENCIAS']) + (-1 * intval($resta_inventario))),
                            "CANTIDAD" => -1 * $resta_inventario,
                            "DESDE" => $art["ID_ALMACEN"],
                            "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                            "USUARIO_MOVIMIENTO" => $USUARIO,
                            "RESUMEN" => "Entrada de ".(-1 * $resta_inventario)." unidades del producto ".$infoart["NOMBRE_PRODUCTO"]." (SKU:".$infoart["SKU"].") al ser retirados del carrito de compra ".$data["ID_CARRITO"]." en punto de venta."
                        ]
                );
            }
        }
        //Si no existe se inserta dentro de los detalles del carrito
        else{            
            $infoart = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => 
            ["ID_PRODUCTO" => "ID"]],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID","ID_PRODUCTO", "ID_ALMACEN", "EXISTENCIAS", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $art["ID_ALMACEN"], "ID_PRODUCTO" => $art["ID_PRODUCTO"]]);

            $database->insert("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",
                        [
                            "ID_CANASTA" => $data["ID_CARRITO"],
                            "ID_PRODUCTO" => $art["ID_PRODUCTO"],
                            "CANTIDAD" => $art["CANTIDAD"],
                            "USUARIO_CREACION" => $USUARIO
                        ]
            );
            //Se realiza la retención del artículo en la cantidad solicitada
            $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                        [
                            'EXISTENCIAS[+]' => (-1 * intval($art['CANTIDAD']))
                        ],
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'ID_PRODUCTO' => $art['ID_PRODUCTO'],
                            'ID_ALMACEN' => $art['ID_ALMACEN']
                        ]
            );

            //Se inserta el movimiento en la bitácora
            $bitacora = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO_ALMACEN" => $infoart['ID'],
                        "TIPO_MOVIMIENTO" => "SALIDA",
                        "EXISTENCIA_ANTERIOR" => $infoart['EXISTENCIAS'],
                        "EXISTENCIA_NUEVA"=> (intval($infoart['EXISTENCIAS']) - intval($art['CANTIDAD'])),
                        "CANTIDAD" => $art['CANTIDAD'],
                        "DESDE" => $art["ID_ALMACEN"],
                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                        "USUARIO_MOVIMIENTO" => $USUARIO,
                        "RESUMEN" => "Salida de ".$art['CANTIDAD']." unidades del producto ".$infoart["NOMBRE_PRODUCTO"]." (SKU:".$infoart["SKU"].") al ser agregados al carrito de compra ".$data["ID_CARRITO"]." en punto de venta."
                    ]
            );
        }
    }

    //Si se elimino el artículo del carrito se realiza la devolución de inventario
    foreach($artCarrtio as $key2 => $artc){
        if(!in_array($artc["ID_PRODUCTO"], $artId)){
             
            $infoart = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => 
            ["ID_PRODUCTO" => "ID"]],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID","ID_PRODUCTO", "ID_ALMACEN", "EXISTENCIAS", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $data["ID_ALMACEN"], "ID_PRODUCTO" => $artc["ID_PRODUCTO"]]);          

            $database->update("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",["ARCHIVADO" => 1],["ID_PRODUCTO" => $artc["ID_PRODUCTO"], "ID_CANASTA" => $data["ID_CARRITO"]]);

            $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                        [
                            'EXISTENCIAS[+]' => (intval($artc['CANTIDAD']))
                        ],
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'ID_PRODUCTO' => $artc['ID_PRODUCTO'],
                            'ID_ALMACEN' => $data['ID_ALMACEN']
                        ]
            );

            $bitacora = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO_ALMACEN" => $infoart['ID'],
                        "TIPO_MOVIMIENTO" => "ENTRADA",
                        "EXISTENCIA_ANTERIOR" => $infoart['EXISTENCIAS'],
                        "EXISTENCIA_NUEVA"=> (intval($infoart['EXISTENCIAS']) + intval($artc['CANTIDAD'])),
                        "CANTIDAD" => $artc['CANTIDAD'],
                        "DESDE" => $data["ID_ALMACEN"],
                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                        "USUARIO_MOVIMIENTO" => $USUARIO,
                        "RESUMEN" => "Entrada de ".$artc['CANTIDAD']." unidades del producto ".$infoart["NOMBRE_PRODUCTO"]." (SKU:".$infoart["SKU"].") al ser retirados del carrito de compra ".$data["ID_CARRITO"]." en punto de venta."
                    ]
            );

        }
    }

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response = ["response" => "success", "data" => $carrito, "last" => $database->last()];
    print_r(json_encode($response));
}, $entidad."_update_carrito_abierto");

// ================= GET CARRITOS DISPONIBLES ==================
$router->map("GET", "$entidad/obtener_carritos_disponibles/", function (){
    global $INSTANCIA, $database, $USUARIO;

    $almacen = $_REQUEST["id_almacen"];

    $data = $database->count("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ALMACEN" => $almacen,
                                    "ARCHIVADO" => 0,
                                    "ESTADO" => "EN PROCESO",
                                    "FECHA_VENCIMIENTO[>=]" => date('Y-m-d')
                                ]
    );
    $carrito = $database->select("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS",
                                "*",
                                [                                    
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ALMACEN" => $almacen,
                                    "ARCHIVADO" => 0,
                                    "FECHA_VENCIMIENTO[>=]" => date('Y-m-d'),
                                    "ESTADO" => "EN PROCESO",
                                    "ORDER" => ['TBL_KUBOTIX_POS_CANASTAS_ABIERTAS.ID' => 'DESC']
                                ]
    );
    
    $numero_unidades = 0;

    foreach($carrito as $key => $car){
        $numero_articulos = 0;
        $carrito[$key]["ARTICULOS"] = $database->select("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",
                                                        "*",
                                                        [
                                                            "ARCHIVADO" => 0,
                                                            "ID_CANASTA" => $car["ID"]
                                                        ]
                                                        );        
        $carrito[$key]["NOMBRE_USUARIO"] = $database->get("TBL_SUPERADMIN_USUARIOS",
                                                        "*",
                                                        [                                                            
                                                            "ID" => $car["USUARIO_CREACION"]
                                                        ]
                                                        );                                                                                          
        $numero_articulos = $numero_articulos + count($carrito[$key]["ARTICULOS"]);                
        $carrito[$key]["NUMERO_ARTICULOS"] = $numero_articulos;
    }   
    
    $response = ["response" => "success", "data" => $data, "carritos" => $carrito];
    print_r(json_encode($response));
},$entindad."_get_carritos_disponibles");

// ================ OBTENER INFORMACIÓN PARA RETOMAR CARRITO ================= 
$router->map( 'GET', "$entidad/agregar_a_carrito_retomado/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $id_producto = $_REQUEST['id_producto'];
    $id_almacen = $_REQUEST['id_almacen'];
    $id_carrito = $_REQUEST['id_carrito'];    
    $cantidad = $_REQUEST['cantidad'];

    $select = [
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_VENTA",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.COSTO_COMPRA",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN", 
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

    if($id_carrito){

        if($database->has("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",["ID_CANASTA" => $id_carrito, "ID_PRODUCTO" => $id_producto])){
            $infoProducto = $database->get("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES","*",["ID_CANASTA" => $id_carrito, "ID_PRODUCTO" => $id_producto]);

            if(intval($cantidad - $infoProducto["CANTIDAD"]) <= intval($results["EXISTENCIAS"])){            
                $response["response"] = "success";
                $response["message"] = "Se puede agregar al carrito la cantidad solicitada";
            }
            else{
                $response["comprobacion"] = intval($cantidad - $infoProducto["CANTIDAD"]);
                $response["response"] = "warning";
                $response["message"] = "No hay más existencias disponibles para agregar al carrito";
            }

        }        

    }

  
    $response["data"] = $results;
    print_r(json_encode($response));

}, $entidad."get_carrito");

// ================ PROCESAMIENTO DE VENTA CARRITO RETOMADO ================= 

$router->map('POST', "$entidad/procesamiento/venta/carrito_retomado/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    //Lectura e instanciamiento de parámetros recibidos
    $productos = $data["PRODUCTOS"];
    $tipo_pago = $data["TIPO_PAGO"];
    $monto_recibido = $data["RECIBIDO"];
    $almacen = $data["ALMACEN"];
    $id_cliente = $data["ID"];
    $folio_voucher = $data["FOLIO_VOUCHER"];
    $id_carrito = $data["ID_CARRITO"];
    $subtotal = 0.0;
    $uuid_sync = isset($data["UUID_SYNC"]) ? $data["UUID_SYNC"] : null;

    //Arreglos que contendrán los datos de cada inserción y actualización a ejecutar en la transacción
    $updates_existencias = array();
    $inserts_detalle = array();

    //Obtenemos los artículos que tenía el carrito la última vez que fue guardado para usar como referencia
    $artCarrtio = $database->select("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",
                                        "*",
                                        [
                                            "ID_CANASTA" => $data["ID_CARRITO"],
                                            "ARCHIVADO" => 0
                                        ]
    );                                                                         
    
    $artId = [];
    $artCarrId = [];

    //Recorrido de validación de existencias, cálculo de subtotal y preparación de datos para procesar la transacción de venta
    foreach($productos as $producto)
    {
        array_push($artId, $producto["ID_PRODUCTO"]);

        $producto_bd = $database -> get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN", 
                                                ["ID", "EXISTENCIAS", "PRECIO_VENTA"],
                                                [
                                                    "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                    "ID_ALMACEN" => $producto["ID_ALMACEN"],
                                                    "ID_INSTANCIA" => $INSTANCIA
                                                ]
        );

        $existencias_producto = $producto_bd["EXISTENCIAS"];

        if(intval($producto["CANTIDAD"]) <= 0 ) //Validación de seguridad para no entrada de cantidades de producto en ceros o negativas
        {
            $response = ["response"=>"error", "title" => "¡Problema detectado!", 
                            "message"=>"No se puede hacer una orden de compra con cantidades negativas o cero del producto: ".$producto["NOMBRE_PRODUCTO"]];
            print_r(json_encode($response));
            die();
        }

        $subtotal += floatval($producto_bd["PRECIO_VENTA"]) * floatval($producto["CANTIDAD"]) ;
        $updates_existencias[] = ["ID_PRODUCTO_ALMACEN" => $producto_bd["ID"], "ID_PRODUCTO" => $producto["ID_PRODUCTO"], 
                                    "ID_ALMACEN" => $producto["ID_ALMACEN"], "CANTIDAD" => $producto["CANTIDAD"], 
                                    "EXISTENCIAS" => $producto_bd["EXISTENCIAS"]];
        $inserts_detalle[] = ["ID_PRODUCTO_ALMACEN" => $producto_bd["ID"], "PRECIO_UNITARIO" => $producto_bd["PRECIO_VENTA"], "CANTIDAD"=>$producto["CANTIDAD"], "PRECIO_TOTAL"=>(floatval($producto_bd["PRECIO_VENTA"]) * floatval($producto["CANTIDAD"]))];
    }

    //Comprobación de artículos eliminados del carrito que se tenía guardado
    foreach($artCarrtio as $key3 => $artc){

        array_push($artCarrId, $artc["ID_PRODUCTO"]);

        if(!in_array($artc["ID_PRODUCTO"], $artId)){            
            $infoart = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => 
            ["ID_PRODUCTO" => "ID"]],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID","ID_PRODUCTO", "ID_ALMACEN", "EXISTENCIAS", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $almacen, "ID_PRODUCTO" => $artc["ID_PRODUCTO"]]);          

            $database->update("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",["ARCHIVADO" => 1],["ID_PRODUCTO" => $artc["ID_PRODUCTO"], "ID_CANASTA" => $data["ID_CARRITO"]]);

            $bitacora = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO_ALMACEN" => $infoart['ID'],
                        "TIPO_MOVIMIENTO" => "ENTRADA",
                        "EXISTENCIA_ANTERIOR" => $infoart['EXISTENCIAS'],
                        "EXISTENCIA_NUEVA"=> (intval($infoart['EXISTENCIAS']) + intval($artc['CANTIDAD'])),
                        "CANTIDAD" => $artc['CANTIDAD'],
                        "DESDE" => $data["ALMACEN"],
                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                        "USUARIO_MOVIMIENTO" => $USUARIO,
                        "RESUMEN" => "Entrada de ".$artc['CANTIDAD']." unidades del producto ".$infoart["NOMBRE_PRODUCTO"]." (SKU:".$infoart["SKU"].") al ser retirados del carrito de compra ".$data["ID_CARRITO"]." en punto de venta al finalizar el proceso de compra."
                    ]
            );

            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                        [
                            'EXISTENCIAS[+]' => (intval($artc['CANTIDAD']))
                        ],
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'ID_PRODUCTO' => $artc['ID_PRODUCTO'],
                            'ID_ALMACEN' => $data['ALMACEN']
                        ]
            );

            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

        }
    }
    

    //Comprobación de artículos nuevos agregados al carrito
    foreach($artId as $key4 => $artc){     

        $articulo = null;
        //Obtenemos la información del artículo en el carrito actual
        foreach($productos as $producto){
            if ($producto["ID_PRODUCTO"] === $artc){
                $articulo = $producto;
                break;
            }
        }        
        //Comprobación de nuevos artículos distintos al carrito que se tenía guardado   
        if(!in_array($artc, $artCarrId)){
            
            $infoart = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => 
            ["ID_PRODUCTO" => "ID"]],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID","ID_PRODUCTO", "ID_ALMACEN", "EXISTENCIAS", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $almacen, "ID_PRODUCTO" => $artc]); 

            //Agregamos el nuevo artículo al carrito que esta completando su proceso.
            $database->insert("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",
                        [
                            "ID_CANASTA" => $id_carrito,
                            "ID_PRODUCTO" => $articulo["ID_PRODUCTO"],
                            "CANTIDAD" => $articulo["CANTIDAD"],
                            "USUARIO_CREACION" => $USUARIO
                        ]
            );

            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }            

            //Actualización de existencias
            $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                        [
                            'EXISTENCIAS[+]' => (-1 * intval($articulo['CANTIDAD']))
                        ],
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'ID_PRODUCTO' => $articulo['ID_PRODUCTO'],
                            'ID_ALMACEN' => $data['ALMACEN']
                        ]
            );

            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            //Inserción en bitácora
            $bitacora = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO_ALMACEN" => $infoart['ID'],
                        "TIPO_MOVIMIENTO" => "SALIDA",
                        "EXISTENCIA_ANTERIOR" => $infoart['EXISTENCIAS'],
                        "EXISTENCIA_NUEVA"=> (intval($infoart['EXISTENCIAS']) - intval($articulo['CANTIDAD'])),
                        "CANTIDAD" => $articulo['CANTIDAD'],
                        "DESDE" => $data["ALMACEN"],
                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                        "USUARIO_MOVIMIENTO" => $USUARIO,
                        "RESUMEN" => "Salida de ".$articulo['CANTIDAD']." unidades del producto ".$infoart["NOMBRE_PRODUCTO"]." (SKU:".$infoart["SKU"].") al ser agregados al carrito de compra ".$data["ID_CARRITO"]." en punto de venta para la finalización del proceso y cobro del Total."
                    ]
            );

            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        //Comprobación de aumento en cantidad de los artículos ya existentes
        else{
            $diferencia = 0;
            //Comparamos la cantidad en el carrito actual y el guardado
            foreach($artCarrtio as $cart){
                if ($cart["ID_PRODUCTO"] === $artc){
                    if($cart["CANTIDAD"] !== $producto["CANTIDAD"]){
                        $diferencia = $cart["CANTIDAD"] - $producto["CANTIDAD"];
                    }
                    break;
                }
            }
            //En caso de que se haya disminuido la cantidad del artículo seleccionado
            if ($diferencia > 0){                
                $infoart = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => 
                ["ID_PRODUCTO" => "ID"]],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID","ID_PRODUCTO", "ID_ALMACEN", "EXISTENCIAS", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $almacen, "ID_PRODUCTO" => $artc]); 
                    
                //Inserción en bitácora
                $bitacora = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_PRODUCTO_ALMACEN" => $infoart['ID'],
                            "TIPO_MOVIMIENTO" => "ENTRADA",
                            "EXISTENCIA_ANTERIOR" => $infoart['EXISTENCIAS'],
                            "EXISTENCIA_NUEVA"=> (intval($infoart['EXISTENCIAS']) + intval($diferencia)),
                            "CANTIDAD" => $diferencia,
                            "DESDE" => $data["ALMACEN"],
                            "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                            "USUARIO_MOVIMIENTO" => $USUARIO,
                            "RESUMEN" => "Entrada de ".$diferencia." unidades del producto ".$infoart["NOMBRE_PRODUCTO"]." (SKU:".$infoart["SKU"].") al ser retirados del carrito de compra ".$data["ID_CARRITO"]." en punto de venta al finalizar el proceso de compra."
                        ]
                );

                if ($database->error()[2])
                {
                    $error_info = $database->error();
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
            //En caso de que se haya aumentado la cantidad del artículo seleccionado
            else if ($diferencia < 0){                
                $infoart = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => 
                ["ID_PRODUCTO" => "ID"]],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID","ID_PRODUCTO", "ID_ALMACEN", "EXISTENCIAS", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $almacen, "ID_PRODUCTO" => $artc]);                 

                //Inserción en bitácora
                $bitacora = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_PRODUCTO_ALMACEN" => $infoart['ID'],
                            "TIPO_MOVIMIENTO" => "SALIDA",
                            "EXISTENCIA_ANTERIOR" => $infoart['EXISTENCIAS'],
                            "EXISTENCIA_NUEVA"=> (intval($infoart['EXISTENCIAS']) - intval(-1 * $diferencia)),
                            "CANTIDAD" => -1 * $diferencia,
                            "DESDE" => $data["ALMACEN"],
                            "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                            "USUARIO_MOVIMIENTO" => $USUARIO,
                            "RESUMEN" => "Salida de ".(-1 * $diferencia)." unidades del producto ".$infoart["NOMBRE_PRODUCTO"]." (SKU:".$infoart["SKU"].") al ser agregados al carrito de compra ".$data["ID_CARRITO"]." en punto de venta al finalizar el proceso de compra."
                        ]
                );

                if ($database->error()[2])
                {
                    $error_info = $database->error();
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }

            //Editamos la información del artículo en el carrito
            $database->update("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES",
                        [
                            "CANTIDAD" => $articulo["CANTIDAD"]                                            
                        ],
                        [
                            "ID_CANASTA" => $id_carrito,
                            "ID_PRODUCTO" => $articulo["ID_PRODUCTO"]
                        ]
            );

            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }            

            //Actualización de existencias
            $database->update('TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN',    
                        [
                            'EXISTENCIAS[+]' => (intval($diferencia))
                        ],
                        [
                            'ID_INSTANCIA' => $INSTANCIA,
                            'ID_PRODUCTO' => $articulo['ID_PRODUCTO'],
                            'ID_ALMACEN' => $data['ALMACEN']
                        ]
            );

            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
    }
    
    if(floatval($monto_recibido) < floatval($subtotal)) //Validación de seguridad del total y monto recibido (en caso de violación al sistema en el front)
    {
        $response = ["response"=>"error", "title" => "¡Problema detectado!", "message"=>"El monto no alcanza, probable intento de vulneración al sistema, verifique los datos de la venta y/ recargue la página"];
        print_r(json_encode($response));
        die();
    }


    //Variables de manejo de resultados en la transacción
    $id_ticket = 0;
    $codigo_error = "";
    $mensaje_error = "";
    $resultados = array();


    //Inicia transacción de guardado de venta
    $respuesta = $database->action(function($database) use ($updates_existencias, $inserts_detalle, &$id_ticket, &$codigo_error, &$mensaje_error, &$resultados, &$almacen, &$tipo_pago, &$subtotal, &$id_cliente, &$folio_voucher, $id_carrito, &$uuid_sync, $INSTANCIA, $USUARIO) 
    {
        //Generación del ticket general 
        $resultado = $database -> insert( "TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_ALMACEN" => $almacen,
                                                "TIPO_PAGO" => $tipo_pago,
                                                "MONTO" => $subtotal,
                                                "ID_CLIENTE" => $id_cliente,
                                                "FOLIO_VOUCHER" => $folio_voucher,
                                                "FECHA"=> Medoo\Medoo::raw('NOW()'),
                                                "HORA" => Medoo\Medoo::raw('NOW()'),
                                                "USUARIO_CREACION" => $USUARIO,
                                                "UUID_SYNC" => $uuid_sync
                                            ]
        );  
        if ($database->error()[2])
        {
            $error_info = $database->error();
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $id_ticket = $database -> id();


        //Guardado del detalle de cada producto asociado al ticket de venta general
        foreach ($inserts_detalle as $insert)
        {
            $resultado = $database->insert('TBL_KUBOTIX_POS_VENTAS_DETALLADAS',    
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_TICKET" => $id_ticket,
                                                "ID_PRODUCTO_ALMACEN" => $insert["ID_PRODUCTO_ALMACEN"],
                                                "PRECIO_UNITARIO" => $insert["PRECIO_UNITARIO"],
                                                "CANTIDAD"=> $insert["CANTIDAD"],
                                                "PRECIO_TOTAL" => $insert["PRECIO_TOTAL"]
                                            ]
            );

            if ($database->error()[2])
            {
                $error_info = $database->error();
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
            
        }

        //Validación adicional de seguridad si es que la inserción principal del ticket no fue realizada correcta,emte y no se generó un código de error 
        if ($id_ticket == 0)
        {
            $codigo_error = "-001";
            $mensaje_error = "Algo falló al intentar la transacción";
            //$database->rollback();
            return false;
        }

        //Archivar el carrito actual
        $archivado = $database->update("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS",["ESTADO" => "COMPLETADO", "SUBTOTAL" => $subtotal, "ID_TICKET" => $id_ticket],["ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $almacen, "ID" => $id_carrito]);

        return true;
    }, true, $updates_existencias, $inserts_detalle, $id_ticket, $id_carrito, $codigo_error, $mensaje_error, $resultados, $almacen, $tipo_pago, $subtotal, $INSTANCIA, $USUARIO);
        

    if($respuesta) //Dependiendo el resultado de la transacción se manda el mensaje adecuado
    {
        $response = ["response"=>"success", "title" => "¡Venta cerrada correctamente!", 
                    "message"=>"La venta fue procesada correctamente <br>TOTAL: <strong>$ ".
                        $subtotal."</strong><br>CAMBIO: <strong>$ ".(floatval($monto_recibido) - floatval($subtotal)).
                        "</strong> <br> TICKET: <strong>".$id_ticket."</strong>"];                    
        print_r(json_encode($response));        
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡No se pudo concretar la venta!", 
                    "message"=>"Hubo un problema interno al intentar realizar la venta.\n Código de error: ".
                        $codigo_error." \nMensaje: ".$mensaje_error.
                        " \nContacte a su administrador y pruebe recargar la página para intentar la venta nuevamente."];
        print_r(json_encode($response));
    }
   

}, $entidad."procesar_venta_carrito_retomado");

// ===================== ELIMINAR CARRITO ====================================

$router->map("PUT", "$entidad/eliminar_carrito/", function (){
    global $database, $USUARIO, $INSTANCIA;
    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $almacen = $data["ID_ALMACEN"];
    $id_carrito = $data["ID_CARRITO"];

    //Archivado de Carrito
    $carrito = $database->update("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS",["ARCHIVADO" => 1, "ESTADO" => "ARCHVIADO"],["ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $almacen, "ID" => $id_carrito]);
    

    //Optenemos los artículos que le pertenecen al carrito
    $articulos_carrito = $database->select("TBL_KUBOTIX_POS_CANASTAS_ABIERTAS_DETALLES","*",["ID_CANASTA" => $id_carrito, "ARCHIVADO" => 0]);
    
    foreach($articulos_carrito as $key => $arti){
        //Obtenemos la información de los artículos        
        $infoart = $database->get("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",["[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => 
        ["ID_PRODUCTO" => "ID"]],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID","ID_PRODUCTO", "ID_ALMACEN", "EXISTENCIAS", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU", "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO"],["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA, "ID_ALMACEN" => $almacen, "ID_PRODUCTO" => $arti["ID_PRODUCTO"]]);

        //Devolvemos cada uno al inventario
        $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                            [
                                "EXISTENCIAS[+]" => (intval($arti["CANTIDAD"]))
                            ],
                            [
                                "ID_ALMACEN" => $almacen,
                                "ID_PRODUCTO" => $arti["ID_PRODUCTO"],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0
                            ]                    
                            );
        
        
        //Insertamos el movimiento en la bitacora
        $resultado = $database->insert('TBL_KUBOTIX_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_PRODUCTO_ALMACEN" => $infoart['ID'],
                                            "TIPO_MOVIMIENTO" => "ENTRADA",
                                            "EXISTENCIA_ANTERIOR" => $infoart['EXISTENCIAS'],
                                            "EXISTENCIA_NUEVA"=> (intval($infoart['EXISTENCIAS']) + intval($arti['CANTIDAD'])),
                                            "CANTIDAD" => $arti['CANTIDAD'],
                                            "DESDE" => $almacen,
                                            "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                            "USUARIO_MOVIMIENTO" => $USUARIO,
                                            "RESUMEN" => "Entrada de ".$arti['CANTIDAD']." unidades del producto ".$infoart["NOMBRE_PRODUCTO"]."(SKU:".$infoart["SKU"].") tras la eliminación del carrito de compra ".$data["ID_CARRITO"]." en punto de venta."
                                        ]
        );
    }

    if ( $database->error()[1] > 0) {
        $response = ["response"=>"error", "message"=>$database->error()[2]];
    }

    $response = ["response" => "success", "data" => $carrito, "last" => $database->last()];
    print_r(json_encode($response));

},$entidad."eliminar_carrito");

// ================ IMPLEMENTACIÓN DESCARGA DE TICKETS ================= 
$router->map('GET', "$entidad/descarga_ticket/", function(){
    global $database, $INSTANCIA;

    $id_ticket = $_REQUEST["id"];

    $mensaje_error = "";
    $codigo_error = "";
    $tipo_error = "";

    $respuesta = $database->action (function($database) use ($id_ticket, &$datos_generales, &$lista_productos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, &$impuestos_agrupados)
    {
        $datos_generales = $database->get("TBL_KUBOTIX_POS_VENTAS_TICKETS", 
                                                [
                                                    "[>]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"]
                                                ], 
                                                [
                                                    "TBL_SUPERADMIN_INSTANCIAS.TITULO",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (SUCURSAL)",
                                                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.DIRECCION_ALMACEN (DIRECCION_SUCURSAL)",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID(NO_RECIBO)",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.HORA",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO_DESCUENTO",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO_PROPINA",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO(TOTAL)",
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.UUID_SYNC"
                                                ], 
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0,
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID" => $id_ticket
                                                ]
        );
    
        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (!$datos_generales) {
            $codigo_error = "INT-001";
            $mensaje_error = "¡No existe el ticket!";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        $lista_productos = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS", 
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                ], 
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PORCENTAJE_DESCUENTO",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.MONTO_DESCUENTO",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL",
                                                ], 
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $id_ticket,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0
                                                    
                                                ]
        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (!$lista_productos) {
            $codigo_error = "INT-002";
            $mensaje_error = "¡No existen productos en el ticket!";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }
        $total_impuestos = 0;
        $impuestos_agrupados = [];
        foreach($lista_productos as &$producto)
        {
            $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS", 
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID",
                                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO",
                                                "IMPORTE_IMPUESTO" => Medoo\Medoo::raw("ROUND({$producto['PRECIO_TOTAL']} - ({$producto['PRECIO_TOTAL']} / (1+ TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)) , 2)")
                                            ], 
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $producto["ID"],
                                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                                            ]
            );
            if($error_info[2]) 
            {
                $codigo_error = "BDP-000001 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $sum_impuestos = array_sum(array_column($impuestos, "IMPORTE_IMPUESTO"));
            $total_impuestos += $sum_impuestos;
            $producto["IMPUESTOS"] = $impuestos;

            //Agrupar impuestos por impuesto y tipo de impuesto
            if($impuestos)
            {
                foreach($impuestos as $impuesto)
                {
                    $impuesto_key = $impuesto["IMPUESTO"] . "_" . $impuesto["TIPO_IMPUESTO"]."_".$impuesto["PORCENTAJE_IMPUESTO"];
                    if(!isset($impuestos_agrupados[$impuesto_key]))
                    {
                        $impuestos_agrupados[$impuesto_key] = [
                            "IMPUESTO" => $impuesto["IMPUESTO"],
                            "NOMBRE" => $impuesto["IMPUESTO"]."(".$impuesto["PORCENTAJE_IMPUESTO"]*100 . "%".")",
                            "TIPO_IMPUESTO" => $impuesto["TIPO_IMPUESTO"],
                            "PORCENTAJE_IMPUESTO" => $impuesto["PORCENTAJE_IMPUESTO"],
                            "IMPORTE_IMPUESTO" => 0
                        ];
                    }
                    $impuestos_agrupados[$impuesto_key]["IMPORTE_IMPUESTO"] += floatval($impuesto["IMPORTE_IMPUESTO"]);
                }
            }
        }
        $impuestos_agrupados = array_values($impuestos_agrupados);
        $datos_generales["TOTAL_IMPUESTOS"] = number_format($total_impuestos, 2);
        return true;
    });

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Ticket de venta obtenido!";
        $response["data"] = ["datos_generales" => $datos_generales, "lista_productos" => $lista_productos, "IMPUESTOS" => $impuestos_agrupados];
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar obtener el ticket de venta!";
        $response["data"] = ["Hubo un error al intentar obtener los datos para generar ticket de venta: <br> CODIGO: <b> $codigo_error </b> <br> MENSAJE: <b> $mensaje_error </b>"];
    }
    print_r(json_encode($response));
}, $entidad."_descarga_ticket");

/* =======================================================================  
PROCESAMIENTO PARA CREAR Y CONTROLAR LA APERTURA, CIERRE Y CORTE DE CAJAS 
======================================================================*/

//================ GET ALL CORTES CAJA ====================== 
$router->map( 'GET', "$entidad/all_cortes_caja/", function(){
	global $database, $INSTANCIA, $USUARIO;

	//Lectura de parámetros de filtrado
    $busqueda = $_REQUEST["busqueda"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_POS_CORTE_CAJA.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_POS_CORTE_CAJA.ARCHIVADO" => "0",
        "ORDER" => ["TBL_KUBOTIX_POS_CORTE_CAJA.ID" => "DESC", "TBL_KUBOTIX_POS_CORTE_CAJA.FECHA_CORTE" => "DESC"]
    ];

    if ($fecha_inicial != 'null' && $fecha_inicial != "") {
        $where["TBL_KUBOTIX_POS_CORTE_CAJA.FECHA_CREACION[>=]"] = $fecha_inicial." 00:00:00";
    }
   	if ($fecha_final != 'null' && $fecha_final != "") {
        $where["TBL_KUBOTIX_POS_CORTE_CAJA.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
    }
    if ($busqueda != null && $busqueda != '') {
        $where["OR"] = [
            "TBL_KUBOTIX_POS_CORTE_CAJA.ID[~]" => $busqueda,
            "TBL_SUPERADMIN_USUARIOS.NOMBRE[~]" => $busqueda,
        ];
    }
    if ($pagina != 'null' && $registros_pagina != 'null') {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_corte_caja = $database->select( "TBL_KUBOTIX_POS_CORTE_CAJA",
    										[
    											"[>]TBL_SUPERADMIN_USUARIOS" => ["TBL_KUBOTIX_POS_CORTE_CAJA.ID_VENDEDOR" => "ID"]
    										],
    										[
    											"TBL_KUBOTIX_POS_CORTE_CAJA.ID",
                                                "TBL_KUBOTIX_POS_CORTE_CAJA.FECHA_CORTE",
    											"TBL_KUBOTIX_POS_CORTE_CAJA.FONDO_FINAL_USUARIO",
    											"TBL_KUBOTIX_POS_CORTE_CAJA.MONTO_TOTAL_VENTAS",
    											"TBL_KUBOTIX_POS_CORTE_CAJA.TIPO_DISCREPANCIA",
    											"TBL_SUPERADMIN_USUARIOS.NOMBRE(VENDEDOR)"
    										],
    										$where
    );

    $total_resultados = count($lista_corte_caja);

    if ($database->error()[2]) {
        $error_info = $database->error();
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
        
    if(!$mensaje_error)
    {
       	$response["response"] = "success";
        $response["data"] = $lista_corte_caja;
        $response["total_cortes"] = $total_resultados;
    }
    else
    {
       	$response["response"] = "error";
        $response["title"] = "¡Error al encontrar los cortes de caja!";
        $response["message"] = "No se pudieron encontrar los cortes de caja o aún no han sido creados: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));

}, $entidad."_get_all_cortes_caja");

//================ GET CORTE CAJA BY ID ====================== 
$router->map( 'GET', "$entidad/corte_caja/", function(){
	global $database, $INSTANCIA;

    $id_corte = $_REQUEST['id'];

    $detalles_corte = [];
    $tickets = [];

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$data, &$detalles_corte, &$tickets, $INSTANCIA, $id_corte)
    {
    
        $detalles_corte = $database->select(    "TBL_KUBOTIX_POS_CORTE_CAJA",
                                                    [
                                                        "[><]TBL_SUPERADMIN_USUARIOS(USU_VENDEDOR)" => ["TBL_KUBOTIX_POS_CORTE_CAJA.ID_VENDEDOR" => "ID"],
                                                        "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_POS_CORTE_CAJA.ID_SUCURSAL" => "ID"],
                                                        "[><]TBL_SUPERADMIN_USUARIOS(USU_CREACION)" => ["TBL_KUBOTIX_POS_CORTE_CAJA.USUARIO_CREACION" => "ID"]
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.ID",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.ID_SUCURSAL",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.ID_VENDEDOR",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.TIPO_DISCREPANCIA",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.MONTO_VENTAS_EFECTIVO",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.MONTO_VENTAS_TARJETA",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.MONTO_VENTAS_TRANSFERENCIA",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.MONTO_TOTAL_VENTAS",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.MONTO_INICIAL",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.FONDO_FINAL_SISTEMA",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_GASTOS_CAPTURADOS",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_RETIROS_CAPTURADOS",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_EFECTIVO_CAPTURADO",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_TARJETA_CAPTURADO",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_TRANSFERENCIAS_CAPTURADO",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.FONDO_FINAL_USUARIO",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.FECHA_CORTE",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.COMENTARIOS",
                                                        //"TBL_KUBOTIX_POS_CORTE_CAJA.PROPINA",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_PROPINA_EFECTIVO",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_PROPINA_TARJETA",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_PROPINA_TRANSFERENCIA",
                                                        "PROPINA" => Medoo\Medoo::raw("SUM(TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_PROPINA_EFECTIVO) + SUM(TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_PROPINA_TARJETA) + SUM(TBL_KUBOTIX_POS_CORTE_CAJA.TOTAL_PROPINA_TRANSFERENCIA)"),
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.DISCREPANCIA",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.FECHA_CREACION",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.FECHA_ACTUALIZACION",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.USUARIO_CREACION",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.USUARIO_ACTUALIZACION",
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.ARCHIVADO",
                                                        "USU_VENDEDOR.NOMBRE(NOMBRE_VENDEDOR)",
                                                        "USU_CREACION.NOMBRE(NOMBRE_USUARIO_CREACION)",
                                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.ID" => $id_corte,
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_POS_CORTE_CAJA.ARCHIVADO" => "0",
                                                    ]
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        
        if(!$detalles_corte)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se pudo encontrar el corte de caja solicitado";
            return false;
        }

        
        $tickets = $database->select(   "TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.FOLIO_VOUCHER",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.PORCENTAJE_DESCUENTO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO_DESCUENTO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL"
                                        ],
                                        Medoo\Medoo::raw(   "WHERE
                                                                TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = ". $INSTANCIA ." 
                                                                AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0 
                                                                AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CORTE_CAJA = ". $id_corte ."
                                                            
                                                            ORDER BY
                                                                TBL_KUBOTIX_POS_VENTAS_TICKETS.ID DESC
                                        ")
        );
        

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        foreach ($tickets as $indice => $ticket)
        {
           $tickets[$indice]["PRODUCTOS"] = $database->select(   "TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                                    [
                                                                        "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                                                        "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"]
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.IMAGEN",
                                                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO",
                                                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PORCENTAJE_DESCUENTO",
                                                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.MONTO_DESCUENTO",
                                                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL",
                                                                    ],
                                                                    [
                                                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $ticket["ID"],
                                                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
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
        
    if($respuesta)
    {  
        $response = [   "response" => "success",
                        "data" => ["DETALLES_CORTE" => $detalles_corte, "TICKETS" => $tickets],
                        "total" => count($tickets),
                        "message" => "¡Detalles de corte y tickets encontrados!"
                    ];
    }
    else
    {
        $response = [   "response" => "error",
                        "title" => "¡No se encontraron detalles!",
                        "message" => "No se pudo encontrar el corte de caja <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>"
                    ];
    }

    print_r(json_encode($response));

}, $entidad."_get_corte_caja_id");

// =============== GET OBTENER CAJA ABIERTA ====================
$router->map('GET', "$entidad/caja_abierta/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $respuesta = $database->action(function($database) use (&$caja_abierta, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        $caja_abierta = $database->get("TBL_KUBOTIX_POS_CAJAS_ABIERTAS", "*", 
                                        [
                                            "ID_VENDEDOR_APERTURA" => $USUARIO, 
                                            "CAJA_ABIERTA" => 1, 
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_SUCURSAL" => $_REQUEST["id_sucursal"]
                                        ]
        );

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if (!$caja_abierta)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se encontró ninguna caja abierta. Debes abrir una caja para poder realizar ventas.";
            return false;
        }
        return true;
    }, true);

    if($mensaje_error == "")
    {
        $response["response"] = "success";
        $response["data"] = $caja_abierta;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al encontrar la caja abierta!";
        $response["message"] = "No se pudieron encontrar las cajas abiertas: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));

}, $entidad . "_get_caja_abierta");

//=============== GET APROBACION DE NO CORTES DE CAJA PENDIENTES POR HACER DE USUARIO=========
$router->map('GET', "$entidad/sin_cortes_pendientes/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $respuesta = $database->action(function($database) use (&$caja_abierta, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
    {
        $caja_cerrada_sin_corte = $database->get("TBL_KUBOTIX_POS_CAJAS_ABIERTAS", "*", 
                                                    [
                                                        "ID_VENDEDOR_APERTURA" => $USUARIO, 
                                                        "ID_CORTE_CAJA" => NULL,
                                                        "CAJA_ABIERTA" => 0, 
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

        if ($caja_cerrada_sin_corte)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "Debes realizar el proceso de corte de caja pendiente primero";
            return false;
        }
        return true;
    }, true);

    if($mensaje_error == "")
    {
        $response["response"] = "success";
        $response["title"] = "¡Puedes abrir la caja!";
        $response["message"] = "No hay ninguna caja con corte pendiente por hacer";
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al verificar cortes pendientes!";
        $response["message"] = "Error durante la validación de no tener cortes pendientes: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));

}, $entidad . "_get_sin_cortes_pendientes");

//================ INSERT APERTURA DE CAJA ====================== 
$router->map( 'POST', "$entidad/aperturar_caja/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$caja = file_get_contents('php://input');
	$caja = json_decode($caja, true);

	$id_caja_insertada = 0;
	$codigo_error = "";
	$mensaje_error = "";

	$respuesta = $database->action(function($database) use ($caja, &$id_caja_insertada, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{
		$fecha = date('Y-m-d');
        $fecha_apertura = date('Y-m-d H:i:s');
        $caja_abierta = $database->get("TBL_KUBOTIX_POS_CAJAS_ABIERTAS", "*", 
                                        [
                                            "ID_VENDEDOR_APERTURA" => $USUARIO, 
                                            "CAJA_ABIERTA" => 1, 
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

        if ($caja_abierta)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No puedes abrir una caja sin haber cerrado cajas en otras sucursales";
            return false;
        }

        $caja_cerrada_sin_corte = $database->get("TBL_KUBOTIX_POS_CAJAS_ABIERTAS", "*", 
                                                    [
                                                        "ID_VENDEDOR_APERTURA" => $USUARIO, 
                                                        "ID_CORTE_CAJA" => NULL,
                                                        "CAJA_ABIERTA" => 0, 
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

        if ($caja_cerrada_sin_corte)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "Debes realizar el proceso de corte de caja pendiente primero";
            return false;
        }
        
        $usuario_sesion_activa = $database->get(    "TBL_KUBOTIX_POS_SESIONES", "*", 
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_USUARIO" => $USUARIO,
                                                            "STATUS" => 'activo',
                                                            "FECHA_CREACION" => $fecha
                                                        ]
        );
        
        $error_info = $database->error();
        if (!$usuario_sesion_activa) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "La sesión no está activa. Inicie sesión en el punto de ventas antes de realizar la apertura de caja";
            return false;
        }
    
        $permisos_vendedor = $database->get(    "TBL_KUBOTIX_POS_ALMACEN_USUARIO", "*", 
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ID_VENDEDOR" => $USUARIO,
                                                        "ID_SUCURSAL" => $usuario_sesion_activa["ID_ALMACEN"],
                                                        "ARCHIVADO" => "0"
                                                    ]
        );

        $error_info = $database->error();
        if (!$permisos_vendedor) 
        {
            $codigo_error = "INT-003";
            $mensaje_error = "No tienes permisos para esta sucursal";
            return false;
        }
    
        $resultado = $database->insert( "TBL_KUBOTIX_POS_CAJAS_ABIERTAS", 
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_VENDEDOR_APERTURA" => $USUARIO,
                                                "ID_SUCURSAL" => $usuario_sesion_activa["ID_ALMACEN"],
                                                "CAJA_ABIERTA" => 1,
                                                "MONTO_APERTURA" => $caja["MONTO_APERTURA"],
                                                "COMENTARIOS" => $caja["COMENTARIOS"],
                                                "FECHA_HORA_APERTURA" => Medoo\Medoo::raw('NOW()'),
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

        $id_caja_insertada = $database->id();
        return true;
	}, true);

	if($respuesta)
    {
        $response = [
                        "response" => "success", "title" => "¡Apertura de caja creada correctamente!", 
                        "message" => "La caja fue abierta exitosamente con el ID <br><strong>".$id_caja_insertada."</strong> y un con un monto inicial de: <br><strong>".
                                        $caja["MONTO_APERTURA"]."</strong>"
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error", "title" => "¡No logramos crear la apertura de caja", 
                        "message"=>"Hubo un problema interno al intentar crear la apertura.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar el cierre de caja nuevamente.</strong>"
                    ];
    }
    print_r(json_encode($response));
}, $entidad."_insert_aperturar_caja");

//================ GET ALL VENTAS TOTALES POR TIPO DE PAGO ====================== 
$router->map( 'GET', "$entidad/corte_caja/totales_caja_abierta/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $mensaje_error = null;
    $codigo_error = null;

    $totales_ventas_actuales = null;
    $datos_caja_abierta = null;

    $respuesta = $database->action(function($database) use ($caja, &$datos_caja_abierta, &$totales_ventas_actuales, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{ 
        $datos_caja_abierta = $database->get("TBL_KUBOTIX_POS_CAJAS_ABIERTAS",
                                                [
                                                    "[>]TBL_SUPERADMIN_USUARIOS" => ["ID_VENDEDOR_APERTURA" => "ID"]
                                                ],
                                                [
                                                    "FECHA_HORA_APERTURA",
                                                    "FECHA_HORA_CIERRE",
                                                    "FECHA_APERTURA" => Medoo\Medoo::raw("DATE_FORMAT(TBL_KUBOTIX_POS_CAJAS_ABIERTAS.FECHA_HORA_APERTURA, '%Y-%m-%d')"),
                                                    "FECHA_CIERRE" => Medoo\Medoo::raw("DATE_FORMAT(TBL_KUBOTIX_POS_CAJAS_ABIERTAS.FECHA_HORA_CIERRE, '%Y-%m-%d')"),
                                                    "HORA_APERTURA" => Medoo\Medoo::raw("DATE_FORMAT(TBL_KUBOTIX_POS_CAJAS_ABIERTAS.FECHA_HORA_APERTURA, '%H:%i:%s')"),
                                                    "HORA_CIERRE" => Medoo\Medoo::raw("DATE_FORMAT(TBL_KUBOTIX_POS_CAJAS_ABIERTAS.FECHA_HORA_CIERRE, '%H:%i:%s')"),
                                                    "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.CAJA_ABIERTA",
                                                    "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.MONTO_APERTURA",
                                                    "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_VENDEDOR_APERTURA",
                                                    "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_SUCURSAL",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID" => $_REQUEST["id_caja_abierta"],
                                                    "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_CORTE_CAJA" => NULL,
                                                ]
        );
    
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if(!$datos_caja_abierta)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No existe registro de alguna apertura de caja";
            return false;
        }

        $totales_ventas_actuales = $database->query(    "SELECT
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'EFECTIVO' THEN MONTO ELSE 0 END), 0) AS TOTAL_VENTAS_EFECTIVO,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TARJETA' THEN MONTO ELSE 0 END), 0) AS TOTAL_VENTAS_TARJETA,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TRANSFERENCIA' THEN MONTO ELSE 0 END), 0) AS TOTAL_VENTAS_TRANSFERENCIA,
                                                            COALESCE(SUM(MONTO), 0) AS TOTAL_VENTAS_GENERAL,
                                                            COALESCE(SUM(MONTO_PROPINA),0) AS MONTO_TOTAL_PROPINA,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'EFECTIVO' THEN MONTO_PROPINA ELSE 0 END), 0) AS PROPINA_EN_EFECTIVO,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TARJETA' THEN MONTO_PROPINA ELSE 0 END), 0) AS PROPINA_EN_TARJETA,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TRANSFERENCIA' THEN MONTO_PROPINA ELSE 0 END), 0) AS PROPINA_EN_TRANSFERENCIA
                                                        FROM
                                                                TBL_KUBOTIX_POS_VENTAS_TICKETS
                                                        WHERE
                                                                ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                AND ARCHIVADO = 0
                                                                AND ID_ALMACEN <= " . $database->quote($datos_caja_abierta['ID_SUCURSAL']) . "
                                                                AND CONCAT(FECHA, ' ', HORA) >= " . $database->quote($datos_caja_abierta['FECHA_HORA_APERTURA']) ."
                                                                AND CONCAT(FECHA, ' ', HORA) <= " . $database->quote($datos_caja_abierta['FECHA_HORA_CIERRE']) . "
                                                                AND USUARIO_CREACION = " . $database->quote($datos_caja_abierta['ID_VENDEDOR_APERTURA']) . "
        ")->fetch(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        if (!$totales_ventas_actuales) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "Error interno intentando calcular los totales de ventas";
            return false;
        }

        return true;
	}, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = [
                                "TOTALES_VENTAS" => $totales_ventas_actuales,
                                "CAJA_ABIERTA" => $datos_caja_abierta,
                                "CONSULTA" => $database->last()
                            ];
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error durante el proceso de cálculo de totales de ventas!";
        $response["message"] = "No se pudo concretar el proceso de cálculo de totales de ventas por método de pago: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>";
    }
    
    print_r(json_encode($response));

}, $entidad."_get_totales_ventas_x_tipo_pago");

//================ GET DATA DE UNA CAJA SIN CORTE DE USUARO  ======================
$router->map( 'GET', "$entidad/caja_sin_corte/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $mensaje_error = null;
    $codigo_error = null;

    $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$caja_abierta)
    {

        $caja_abierta = $database->get( "TBL_KUBOTIX_POS_CAJAS_ABIERTAS", 
                                            [
                                                "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_VENDEDOR_APERTURA" => "ID"],
                                                "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_SUCURSAL" => "ID"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_CORTE_CAJA",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_VENDEDOR_APERTURA",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_SUCURSAL",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.CAJA_ABIERTA",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.MONTO_APERTURA",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.COMENTARIOS",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_USUARIO_CIERRE",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.FECHA_HORA_APERTURA",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.FECHA_HORA_CIERRE",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.FECHA_HORA_CORTE_CAJA",
                                                "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_VENDEDOR_APERTURA)",
                                                "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(NOMBRE_SUCURSAL)",
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_VENDEDOR_APERTURA" => $USUARIO,
                                                "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_CORTE_CAJA" => NULL,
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
        $response["data"] = $caja_abierta;
    }
    else
    {
        $response["response"] = "Ocurrio un error";
        $response["title"] = "¡Error al encontrar la apertura de caja!";
        $response["message"] = "No se pudieron encontrar las aperturas de caja: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));

}, $entidad."_get_caja_sin_corte");

// =============== GET ALL CAJAS SIN CORTE ====================
$router->map( 'GET', "$entidad/cajas_sin_corte/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $respuesta = $database->action(function($database) use (&$cajas, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$permiso_usuario)
    {
        //verificar permisos
        $permiso_usuario = $database->get(  "TBL_KUBOTIX_POS_ALMACEN_USUARIO",
                                                [
                                                    "ID_SUCURSAL" => Medoo\Medoo::raw("GROUP_CONCAT(ID_SUCURSAL)"),
                                                ],
                                                [
                                                    "ID_VENDEDOR" => $USUARIO,
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "PERMISO_CAJA" => "1"
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if(!$permiso_usuario)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No tienes permisos para realizar los cortes de otros usuarios";
            return false;
        }

        if($permiso_usuario["ID_SUCURSAL"])
        {
            $cajas = $database->select("TBL_KUBOTIX_POS_CAJAS_ABIERTAS", 
                                        [
                                            "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_VENDEDOR_APERTURA" => "ID"],
                                            "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_SUCURSAL" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID",
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_CORTE_CAJA",
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_SUCURSAL",
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_VENDEDOR_APERTURA",
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.MONTO_APERTURA",
                                            "TBL_SUPERADMIN_USUARIOS.NOMBRE(VENDEDOR)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(SUCURSAL)",
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.FECHA_HORA_APERTURA	",
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.CAJA_ABIERTA",
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.FECHA_HORA_CIERRE",
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ARCHIVADO"
                                        
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_SUCURSAL" => explode(",", $permiso_usuario["ID_SUCURSAL"]),
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_VENDEDOR_APERTURA[!]" => $USUARIO,
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ID_CORTE_CAJA" => NULL,
                                            "TBL_KUBOTIX_POS_CAJAS_ABIERTAS.ARCHIVADO" => 0,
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

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $cajas;
        $response["PERMISO_CERRAR_CAJAS"] = empty($permiso_usuario["ID_SUCURSAL"]) ? false : true;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al obtener lista de cajas abiertas!";
        $response["message"] = "No se pudieron encontrar las cajas abiertas: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));

}, $entidad."_get_cajas_sin_corte");

//================  CERRAR VENTAS ====================== 
$router->map( 'PUT', "$entidad/cerrar_ventas/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$data = file_get_contents('php://input');
	$data = json_decode($data, true);

	$codigo_error = "";
	$mensaje_error = "";

	$respuesta = $database->action(function($database) use ($data, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO)
	{
        $caja_abierta = $database -> get(    "TBL_KUBOTIX_POS_CAJAS_ABIERTAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0",
                                                    "ID" => $data["ID_CAJA_ABIERTA"]
                                                ]
        );
        
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if (!$caja_abierta) 
        {
            $codigo_error = "INT-001";
            $mensaje_error = "Para cerrar ventas debe haber una caja abierta. Verifique que previamente se hizo una apertura de caja.";
            return false;
        }

        if ($caja_abierta["CAJA_ABIERTA"] != 1 || $caja_abierta["ID_CORTE_CAJA"] != NULL) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "Las ventas ya fueron cerradas o se hizo un corte ya, aseguráte de haber realizado otra apertura de caja para continuar con el proceso";
            return false;
        }
    
        $resultado = $database->update( "TBL_KUBOTIX_POS_CAJAS_ABIERTAS", 
                                            [
                                                "CAJA_ABIERTA" => 0,
                                                "ID_USUARIO_CIERRE" => $USUARIO,
                                                "FECHA_HORA_CIERRE" => Medoo\Medoo::raw("NOW()")
                                            ],
                                            [
                                                "ID" => $data["ID_CAJA_ABIERTA"]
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
        $response = [
                        "response"=>"success",
                        "title" => "¡Ventas cerradas correctamente!", 
                        "message"=>"Ya no se incluirán las próximas ventas dentro del corte de caja",
                    ];
    }
    else
    {
        $response = [
                        "response"=>"error",
                        "title" => "¡No logramos cerrar las ventas", 
                        "message"=>"Hubo un problema interno al intentar cerrar las ventas.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar el cierre de caja nuevamente.</strong>",
                    ];
    }
    print_r(json_encode($response));
}, $entidad."_insert_cierre_ventas");

//================ INSERT CORTE CAJA ====================== 
$router->map( 'POST', "$entidad/corte_caja/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$corte = file_get_contents('php://input');
	$corte = json_decode($corte, true);

    $id_caja_abierta = $_REQUEST["ID_CAJA_ABIERTA"];

	$id_corte_insertado = 0;
	$codigo_error = "";
	$mensaje_error = "";

	$respuesta = $database->action(function($database) use ($corte, &$id_corte_insertado, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_caja_abierta, $id_caja)
	{
		$fecha = date('Y-m-d');
        $caja_abierta_bd = $database -> get(   "TBL_KUBOTIX_POS_CAJAS_ABIERTAS",
                                                    [
                                                        "ID",
                                                        "ID_INSTANCIA",
                                                        "ID_CORTE_CAJA",
                                                        "ID_VENDEDOR_APERTURA",
                                                        "ID_SUCURSAL",
                                                        "CAJA_ABIERTA",
                                                        "MONTO_APERTURA",
                                                        "COMENTARIOS",
                                                        "ID_USUARIO_CIERRE",
                                                        "FECHA_HORA_APERTURA",
                                                        "FECHA_HORA_CIERRE",
                                                        "FECHA_HORA_CORTE_CAJA",
                                                        "USUARIO_CREACION",
                                                        "FECHA_APERTURA" => Medoo\Medoo::raw("DATE_FORMAT(FECHA_HORA_APERTURA, '%Y-%m-%d')"),
                                                        "FECHA_CIERRE" => Medoo\Medoo::raw("DATE_FORMAT(FECHA_HORA_CIERRE, '%Y-%m-%d')"),
                                                        "HORA_APERTURA" => Medoo\Medoo::raw("DATE_FORMAT(FECHA_HORA_APERTURA, '%H:%i:%s')"),
                                                        "HORA_CIERRE" => Medoo\Medoo::raw("DATE_FORMAT(FECHA_HORA_CIERRE, '%H:%i:%s')"),
                                                        "FECHA_CREACION",
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0",
                                                        "ID" => $id_caja_abierta
                                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }

        if (!$caja_abierta_bd) {
            $codigo_error = "INT-001";
            $mensaje_error = "El corte de caja no pudo ser completado. Verifique que previamente se hizo una apertura de caja.";
            return false;
        }

        if (empty($caja_abierta_bd["FECHA_HORA_CIERRE"])) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "Asegúrate de haber cerrado las ventas para que en este corte no se procesen las ventas que se sigan realizando.";
            return false;
        }

        if (!empty($caja_abierta_bd["ID_CORTE_CAJA"])) 
        {
            $codigo_error = "INT-003";
            $mensaje_error = "Tu corte no puede ser creado porque la caja ya fue cerrada o no existe.";
            return false;
        }

        //validación de los datos enviados con los tickets
        $total_ventas_actuales = $database->query(      "SELECT
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'EFECTIVO' THEN MONTO ELSE 0 END), 0) AS VENTAS_EFECTIVO,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TARJETA' THEN MONTO ELSE 0 END), 0) AS VENTAS_TARJETA,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TRANSFERENCIA' THEN MONTO ELSE 0 END), 0) AS VENTAS_TRANSFERENCIA,
                                                            COALESCE(SUM(MONTO), 0) AS SUMA_TOTAL_VENTAS,
                                                            COALESCE(SUM(MONTO_PROPINA),0) AS MONTO_TOTAL_PROPINA,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'EFECTIVO' THEN MONTO_PROPINA ELSE 0 END), 0) AS PROPINA_EN_EFECTIVO,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TARJETA' THEN MONTO_PROPINA ELSE 0 END), 0) AS PROPINA_EN_TARJETA,
                                                            COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TRANSFERENCIA' THEN MONTO_PROPINA ELSE 0 END), 0) AS PROPINA_EN_TRANSFERENCIA
                                                        FROM
                                                                TBL_KUBOTIX_POS_VENTAS_TICKETS
                                                        WHERE
                                                                ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                AND ARCHIVADO = 0
                                                                AND CONCAT(FECHA, ' ', HORA) >= " . $database->quote($caja_abierta_bd['FECHA_HORA_APERTURA']) ."
                                                                AND CONCAT(FECHA, ' ', HORA) <= " . $database->quote($caja_abierta_bd['FECHA_HORA_CIERRE']) . "
                                                                AND USUARIO_CREACION = " . $database->quote($caja_abierta_bd['ID_VENDEDOR_APERTURA']) . "
        ")->fetch(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2]) //Catch de errores al ejecutar consulta
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        $total_ventas_recibidas = $corte["MONTO_TOTAL_VENTAS"];
        $total_ventas = $total_ventas_actuales["SUMA_TOTAL_VENTAS"];
        // Calcula la diferencia entre los totales de ventas
        $diferencia_ventas = floatval($total_ventas_recibidas) - floatval($total_ventas);

        // Define el (umbral)
        $umbral = 0.05;

        // Si la diferencia entre los totales de ventas es mayor al lumbral, se considera que hay una discrepancia
        if (abs($diferencia_ventas) > $umbral)
        {
            $codigo_error = "INT-004";
            $mensaje_error = "El total de ventas recibidas no coincide con el total de ventas registradas. Verifique que los montos sean correctos";
            return false;
        }
        
        //Cálculos revalidados en el lado del servidor

        $fondo_final_sistema = floatval($total_ventas_actuales["MONTO_TOTAL_PROPINA"]) + floatval($total_ventas_actuales["SUMA_TOTAL_VENTAS"]) + floatval($caja_abierta_bd["MONTO_APERTURA"]) - floatval($corte["MONTO_GASTOS"]) - floatval($corte["MONTO_RETIROS"]);

        $fondo_final_usuario = floatval($corte["MONTO_VENTAS_EFECTIVO"]) + floatval($corte["MONTO_VENTAS_TARJETA"]) + floatval($corte["MONTO_VENTAS_TRANSFERENCIA"]);

        $tipo_discrepancia = "NINGUNO";
        $discrepancia = floatval($fondo_final_usuario) - floatval($fondo_final_sistema);
        if($discrepancia > 0)
        {
            $tipo_discrepancia = "SOBRANTE";
        }
        elseif($discrepancia < 0)
        {
            $tipo_discrepancia = "FALTANTE";
        }
        
        if($corte["TIPO_DISCREPANCIA"] != $tipo_discrepancia)
        {
            $codigo_error = "INT-005";
            $mensaje_error = "La discrepancia proveniente de la captura no coincide con los cálculos del sistema: ";
            return false;
        }

        $database -> insert(	"TBL_KUBOTIX_POS_CORTE_CAJA",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_SUCURSAL" => $caja_abierta_bd["ID_SUCURSAL"],
                                                "ID_VENDEDOR" => $caja_abierta_bd["ID_VENDEDOR_APERTURA"],
                                                "TIPO_DISCREPANCIA" => $tipo_discrepancia,
                                                "MONTO_VENTAS_EFECTIVO" => $total_ventas_actuales["VENTAS_EFECTIVO"],
                                                "MONTO_VENTAS_TARJETA" => $total_ventas_actuales["VENTAS_TARJETA"],
                                                "MONTO_VENTAS_TRANSFERENCIA" => $total_ventas_actuales["VENTAS_TRANSFERENCIA"],
                                                "MONTO_TOTAL_VENTAS" => $total_ventas_actuales["SUMA_TOTAL_VENTAS"],
                                                "MONTO_INICIAL" => $caja_abierta_bd["MONTO_APERTURA"],
                                                "FONDO_FINAL_SISTEMA" =>  $fondo_final_sistema,
                                                "TOTAL_GASTOS_CAPTURADOS" => $corte["MONTO_GASTOS"],
                                                "TOTAL_RETIROS_CAPTURADOS" => $corte["MONTO_RETIROS"],
                                                "TOTAL_EFECTIVO_CAPTURADO" => $corte["MONTO_VENTAS_EFECTIVO"],
                                                "TOTAL_TARJETA_CAPTURADO" => $corte["MONTO_VENTAS_TARJETA"],
                                                "TOTAL_TRANSFERENCIAS_CAPTURADO" => $corte["MONTO_VENTAS_TRANSFERENCIA"],
                                                "FONDO_FINAL_USUARIO" =>  $fondo_final_usuario,
                                                "FECHA_CORTE" => $corte["FECHA_CORTE"],
                                                "COMENTARIOS" => $corte["COMENTARIOS"],
                                                //"PROPINA" => $discrepancia,
                                                "TOTAL_PROPINA_EFECTIVO" => $total_ventas_actuales["PROPINA_EN_EFECTIVO"],
                                                "TOTAL_PROPINA_TRANSFERENCIA" => $total_ventas_actuales["PROPINA_EN_TRANSFERENCIA"],
                                                "TOTAL_PROPINA_TARJETA" => $total_ventas_actuales["PROPINA_EN_TARJETA"],
                                                "DISCREPANCIA" => $tipo_discrepancia == "FALTANTE"? (-1 * $discrepancia) : $discrepancia,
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

        $id_corte_insertado = $database -> id();

        $database->update( "TBL_KUBOTIX_POS_CAJAS_ABIERTAS",
                                [
                                    "ID_CORTE_CAJA" => $id_corte_insertado,
                                    "CAJA_ABIERTA" => 0,
                                    "FECHA_HORA_CORTE_CAJA" => $corte["FECHA_CORTE"]
                                ],
                                [
                                    "ID" => $caja_abierta_bd["ID"],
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

        // se agregar el corte de caja a los tickets de venta
        $database->update( "TBL_KUBOTIX_POS_VENTAS_TICKETS",
                            [
                                "ID_CORTE_CAJA" => $id_corte_insertado
                            ],
                            Medoo\Medoo::raw(   "WHERE
                                                    ID_INSTANCIA = ". $INSTANCIA ." 
                                                    AND ARCHIVADO = 0
                                                    AND CONCAT(FECHA, ' ', HORA) >= " . $database->quote($caja_abierta_bd['FECHA_HORA_APERTURA']) ."
                                                    AND CONCAT(FECHA, ' ', HORA) <= " . $database->quote($caja_abierta_bd['FECHA_HORA_CIERRE']) . "
                                                    AND USUARIO_CREACION = " . $database->quote($caja_abierta_bd['ID_VENDEDOR_APERTURA']) . "

                            ")
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        //SE EVALUAN LOS TOTALES DE LOS TICKETS PARA VERIFICAR QUE SIGAN COINCIDIENDO, PERO ESTA VEZ SE FILTRAN POR LOS TICKETS QUE YA PERTENECEN AL CORTE
        $totales_despues_corte = $database->query(      "SELECT
                                                                COALESCE(SUM(CASE WHEN TIPO_PAGO = 'EFECTIVO' THEN MONTO ELSE 0 END), 0) AS VENTAS_EFECTIVO,
                                                                COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TARJETA' THEN MONTO ELSE 0 END), 0) AS VENTAS_TARJETA,
                                                                COALESCE(SUM(CASE WHEN TIPO_PAGO = 'TRANSFERENCIA' THEN MONTO ELSE 0 END), 0) AS VENTAS_TRANSFERENCIA,
                                                                COALESCE(SUM(MONTO), 0) AS SUMA_TOTAL_VENTAS
                                                        FROM
                                                                TBL_KUBOTIX_POS_VENTAS_TICKETS
                                                        WHERE
                                                                TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0
                                                                AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CORTE_CAJA = " . $database->quote($id_corte_insertado) ."
        ")->fetch(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }

        if($total_ventas_actuales["SUMA_TOTAL_VENTAS"] != $totales_despues_corte["SUMA_TOTAL_VENTAS"])
        {
            $codigo_error = "INT-006";
            $mensaje_error = "Se agregaron ventas adicionales dentro del rango de fechas de apertura y cierre que no eran parte del proceso de corte original";
            return false;
        }

        return true;
	}, true);

	if($respuesta)
    {
        $response = [   "response"=>"success",
                        "title" => "¡Corte de caja creado correctamente!", 
                        "message"=>"Tu corte de caja fue creado exitosamente con el ID <br><strong>".$id_corte_insertado."</strong>"
                    ];
    }
    else
    {
        $response = [   "response"=>"error",
                        "title" => "¡No logramos crear el corte de caja!", 
                        "message"=>"Hubo un problema interno al intentar crear el corte.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar el cierre de caja nuevamente.</strong>"
                    ];
    }
    print_r(json_encode($response));
}, $entidad."_insert_corte_caja");

// ================ GET ALL FECHAS PARA FILTRAR POR MES QUE CONTENGAN MOVIMIENTOS ================= 
$router->map('GET', "$entidad/ventas/filtro_mensual/", function() {
    global $database, $INSTANCIA;
    $fechas = [];
    $info_proyecto = [];
    $codigo_error = "";
    $mensaje_error = "";
    
    $respuesta = $database->action(function($database) use (&$fechas,&$info_proyecto,&$codigo_error, &$mensaje_error, $INSTANCIA) 
    {
        $fechas = $database->query("SELECT 
                                            DISTINCT YEAR(FECHA_CREACION) AS anio, MONTH(FECHA_CREACION) AS mes
                                        FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                        WHERE ARCHIVADO = 0 AND ID_INSTANCIA = $INSTANCIA
                                    UNION
                                        SELECT 
                                            DISTINCT YEAR(FECHA_ACTUALIZACION) AS anio, MONTH(FECHA_ACTUALIZACION) AS mes 
                                        FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA 
                                        INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID 
                                        WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0 AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = $INSTANCIA 
                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE = 'COMPLETADA' 
                                        ORDER BY anio ASC , mes ASC"
        )->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $nombre_empresa = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                                [
                                                    "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                                ],
                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"
                                                ,
                                                [
                                                    "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                    "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "GRL_NOMBRE_EMPRESA"
                                                ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $correo_contacto = $database -> get("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                            [
                                                "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                            ],
                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"
                                            ,
                                            [
                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CORREO_CONTACTO"
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        $correo_contacto = $correo_contacto ?  $correo_contacto : $nombre_empresa;
        $info_proyecto["TITULO"] = $nombre_empresa;
        $info_proyecto["CORREO_CONTACTO"] = $correo_contacto;

        // Obtener iniciales del TITULO
        $titulo = $info_proyecto["TITULO"];
        $iniciales = implode('.', array_map(function($palabra) { return strtoupper($palabra[0]); }, explode(' ', $titulo)));
        $info_proyecto["INICIALES"] = $iniciales;
        
        return true;
    }, true);
    
    if ($respuesta) {
        $response["response"] = "success";
        $response["data"] = $fechas;
        $response["info_proyecto"] = $info_proyecto;
    } 
    else 
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al obtener fechas!";
        $response["message"] = "Hubo un problema interno al intentar obtener las fechas: <br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad . "_get_all_ingresos_mensuales");

//GET ESTADISTICAS POR VENTAS DIRECTAS MENSUALES
$router->map( 'GET', "$entidad/ventas/estadisticas/mensuales/", function(){
    global $database, $INSTANCIA;
    //Lectura de parámetros de filtrado
    $month_year = $_REQUEST["month_year"];
    $almacen = $_REQUEST["almacen"];

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use (&$ventas_directas, $almacen, &$ventas_mes_pasado, &$ventas_promedio, &$num_ventas, &$num_devoluciones, &$pago_efectivo, &$pago_tarjeta, &$pago_transferencia, &$mas_vendidos, &$costos_totales, &$codigo_error, &$mensaje_error, $INSTANCIA, $month_year)
    {
        if(!$month_year)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se recibió la fecha";
            return false;
        }

        $month_year = trim($month_year);
        $fecha = explode("-", $month_year);
        $mes = $fecha[0];
        $año = $fecha[1];
        $mes_anterior = $mes - 1;

       
        $dia_actual = date('d');
        $mes_actual = intval(date('m'));
        $año_actual = intval(date('Y'));

        $año_anterior = $año;
        if ($mes_anterior == 0) {
            $mes_anterior = 12;
            $año_anterior = intval($año) - 1;
        }

        $ventas_directas = [];
        $ventas_promedio = [];
        $num_ventas = [];
        $num_devoluciones = [];
        $costos_totales = [];
        $pago_efectivo = 0;
        $pago_tarjeta = 0;
        $pago_transferencia = 0;
        $mas_vendidos = [];

        if( ($mes == $mes_actual && $año == $año_actual ) )
        { 

            if($almacen == "null" || $almacen == "" )
            {
                $where =" WHERE 
                                MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes) . " 
                                AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año) . "
                                AND DAY(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) <= " . $database->quote($dia_actual) . "
                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA ";


                $where_mes_pasado = "WHERE 
                                                        MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes_anterior) . " 
                                                        AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año) . "
                                                        AND DAY(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) <= " . $database->quote($dia_actual) . "
                                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA ";


                $ventas_directas = $database->sum("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                    "PRECIO_TOTAL",
                                                    Medoo\Medoo::raw($where)
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $ventas_mes_pasado = $database->sum("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                    "PRECIO_TOTAL",
                                                    Medoo\Medoo::raw($where_mes_pasado)
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $num_ventas = $database->query("SELECT COUNT(DISTINCT ID_TICKET) as num_ventas
                                                FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                " . $where
                )->fetchColumn();

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $num_ventas = intval($num_ventas);

                
                $ventas_promedio = $database->avg("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                    "PRECIO_TOTAL * CANTIDAD",
                                                    Medoo\Medoo::raw($where)
                );     

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                } 

                $costos_totales = $database->query("SELECT 
                                                        SUM(COSTO_COMPRA * CANTIDAD) AS COSTOS_TOTALES
                                                    FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                    $where"
                )->fetch(PDO::FETCH_ASSOC);
                
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $costos_totales = $costos_totales['COSTOS_TOTALES'];   
            
                $where_pagos = "WHERE 
                                    MONTH(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($mes) . "
                                    AND YEAR(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($año) . "
                                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " ";

                               
                $pago_efectivo = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                        "MONTO",
                                                        Medoo\Medoo::raw(
                                                                            $where_pagos . "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'EFECTIVO'"
                                                                        )
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if ($pago_efectivo === null) 
                {
                    $pago_efectivo = 0;
                } 
                
                $pago_tarjeta = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                        "MONTO",
                                                        Medoo\Medoo::raw(
                                                            $where_pagos . "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'TARJETA'"
                                                        )
                );
                
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if ($pago_tarjeta === null)
                {
                    $pago_tarjeta = 0;
                } 

                $pago_transferencia = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                        "MONTO",
                                                        Medoo\Medoo::raw(
                                                                 $where_pagos . "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'TRANSFERENCIA'"
                                                        )
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if ($pago_transferencia === null) {
                    $pago_transferencia = 0;
                }      

                $mas_vendidos = $database->query("SELECT 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS NOMBRE_PRODUCTO,
                                                    SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD) AS CANTIDAD_TOTAL
                                                FROM 
                                                    TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_POS_VENTAS_TICKETS ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                WHERE 
                                                    MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) =  $mes
                                                    AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = $año
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA
                                                GROUP BY 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO
                                                ORDER BY 
                                                    CANTIDAD_TOTAL DESC
                                                LIMIT 5
                ")->fetchAll(); 
                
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

                $where = "
                        LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                        WHERE MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes) . "
                        AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año) . "
                        AND DAY(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) <= " . $database->quote($dia_actual) . "
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($almacen);


                $where_mes_pasado ="LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                    WHERE 
                                        MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes_anterior) . " 
                                        AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año_anterior) . "
                                        AND DAY(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) <= " . $database->quote($dia_actual) . "
                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($almacen);
                        

                $ventas_directas = $database->sum("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                        "PRECIO_TOTAL",
                                                        Medoo\Medoo::raw( $where )
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }                  

                $ventas_mes_pasado = $database->sum("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                        "PRECIO_TOTAL",
                                                        Medoo\Medoo::raw( $where_mes_pasado )
                ); 

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }                  
                
                $num_ventas = $database->query("SELECT COUNT(DISTINCT ID_TICKET) as num_ventas
                                                FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                " . $where
                )->fetchColumn();

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $num_ventas = intval($num_ventas);

                $ventas_promedio = $database->avg("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                    "PRECIO_TOTAL * CANTIDAD",
                                                    Medoo\Medoo::raw( $where )
                );
                
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }  

                $costos_totales = $database->query("SELECT  SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD) AS COSTOS_TOTALES
                                                    FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                    $where"
                )->fetch(PDO::FETCH_ASSOC);

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                
                $costos_totales = $costos_totales['COSTOS_TOTALES'];


                $where_pagos = "WHERE 
                                    MONTH(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($mes) . "
                                    AND YEAR(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($año) . "
                                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_ALMACEN = " . $database->quote($almacen);
                

                $pago_efectivo = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                    "MONTO",
                                                    Medoo\Medoo::raw(
                                                                        $where_pagos . "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'EFECTIVO'"
                                                    )
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if ($pago_efectivo === null) 
                {
                    $pago_efectivo = 0;
                }

                $pago_tarjeta = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                    "MONTO",
                                                    Medoo\Medoo::raw(
                                                                $where_pagos . "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'TARJETA'"
                                                    )
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
                }

                if ($pago_tarjeta === null) 
                {
                    $pago_tarjeta = 0;
                }

                $pago_transferencia = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                        "MONTO",
                                                        Medoo\Medoo::raw(
                                                                    $where_pagos . "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'TRANSFERENCIA'"
                                                        )
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if ($pago_transferencia === null)
                {
                    $pago_transferencia = 0;
                } 
                
                $mas_vendidos = $database->query("SELECT 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS NOMBRE_PRODUCTO,
                                                        SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD) AS CANTIDAD_TOTAL
                                                    FROM 
                                                        TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                    LEFT JOIN 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                                    LEFT JOIN 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                    LEFT JOIN 
                                                        TBL_KUBOTIX_POS_VENTAS_TICKETS ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID
                                                    LEFT JOIN 
                                                        TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                    WHERE 
                                                        MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes) . "
                                                        AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año) . "
                                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($almacen) . "
                                                    GROUP BY 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO
                                                    ORDER BY 
                                                        CANTIDAD_TOTAL DESC
                                                    LIMIT 5
                ")->fetchAll(PDO::FETCH_ASSOC);
                
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }
        }
        else
        {
            if($almacen == "null" || $almacen == "" )
            {

                $where = "WHERE 
                                MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes) . " 
                                AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año) . "                                                                        
                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA";

                $where_mes_pasado = " WHERE 
                                        MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes_anterior) . " 
                                        AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año_anterior) . "
                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA";

                $ventas_directas = $database->sum("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                    "PRECIO_TOTAL",
                                                    Medoo\Medoo::raw($where)
                );  
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $ventas_mes_pasado = $database->sum("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                    "PRECIO_TOTAL",
                                                    Medoo\Medoo::raw($where_mes_pasado)
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                $num_ventas = $database->query("SELECT COUNT(DISTINCT ID_TICKET) as num_ventas
                                                FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                " . $where
                )->fetchColumn();

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }   

                $ventas_promedio = $database->avg("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                    "PRECIO_TOTAL * CANTIDAD",
                                                    Medoo\Medoo::raw($where) 
                );  
                
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                } 
                
                $costos_totales = $database->query("SELECT 
                                                        SUM(COSTO_COMPRA * CANTIDAD) AS COSTOS_TOTALES
                                                    FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                    $where"
                )->fetch(PDO::FETCH_ASSOC);

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                $costos_totales = $costos_totales['COSTOS_TOTALES'];  
                
                $where_pagos = "WHERE 
                                    MONTH(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($mes) . "
                                    AND YEAR(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($año) . "
                                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " ";
                
                
                $pago_efectivo = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                    "MONTO",
                                                    Medoo\Medoo::raw(
                                                                        $where_pagos .  "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'EFECTIVO'"
                                                                    )
                                                    
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if ($pago_efectivo === null) {
                    $pago_efectivo = 0;
                }

                $pago_tarjeta = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                        "MONTO",
                                                        Medoo\Medoo::raw(
                                                                            $where_pagos .   "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'TARJETA'"
                                                                        )
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                
                if ($pago_tarjeta === null) 
                {
                    $pago_tarjeta = 0;
                }                

                $pago_transferencia = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                        "MONTO",
                                                        Medoo\Medoo::raw(
                                                                            $where_pagos . "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'TRANSFERENCIA'"  
                                                                        )
                );
                
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                if ($pago_transferencia === null) {
                    $pago_transferencia = 0;
                }  

                $mas_vendidos = $database->query("SELECT 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS NOMBRE_PRODUCTO,
                                                    SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD) AS CANTIDAD_TOTAL
                                                FROM 
                                                    TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_POS_VENTAS_TICKETS ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID
                                                LEFT JOIN 
                                                    TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                WHERE 
                                                    MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) =  $mes
                                                    AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = $año
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA
                                                GROUP BY 
                                                    TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO
                                                ORDER BY 
                                                    CANTIDAD_TOTAL DESC
                                                LIMIT 5
                ")->fetchAll(); 
                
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

                $where = "LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                        WHERE 
                            MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes) . "
                            AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año) . "
                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0
                            AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($almacen);


                $where_mes_pasado = "LEFT JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                    WHERE 
                                        MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes_anterior) . " 
                                        AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año_anterior) . "
                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($almacen) ;
                        


                $ventas_directas = $database->sum("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                        "PRECIO_TOTAL",
                                                        Medoo\Medoo::raw($where)
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }  

                $ventas_mes_pasado = $database->sum("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                        "PRECIO_TOTAL",
                                                        Medoo\Medoo::raw($where_mes_pasado)
                );  
                
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }     

                $num_ventas = $database->query("SELECT COUNT(DISTINCT ID_TICKET) as num_ventas
                                                FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                " . $where
                )->fetchColumn();

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                } 

                $ventas_promedio = $database->avg("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                    "PRECIO_TOTAL * CANTIDAD",
                                                    Medoo\Medoo::raw($where)
                );
                
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                } 
                
                $costos_totales = $database->query("SELECT SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD) AS COSTOS_TOTALES
                                                                FROM TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                                $where"
                )->fetch(PDO::FETCH_ASSOC);

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
                
                $costos_totales = $costos_totales['COSTOS_TOTALES'];
                
                if ($costos_totales === null)
                {
                    $costos_totales = 0;
                }           

                $where_pagos = "WHERE 
                    MONTH(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($mes) . " 
                    AND YEAR(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($año) . " 
                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . " 
                    AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_ALMACEN = " . $database->quote($almacen);
        
                $pago_efectivo = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                    "MONTO",
                                                    Medoo\Medoo::raw(
                                                        $where_pagos."AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'EFECTIVO'"
                                                    )
                );
                
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if ($pago_efectivo === null) 
                {
                    $pago_efectivo = 0;
                }                

                $pago_tarjeta = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                "MONTO",
                                Medoo\Medoo::raw(
                                                   $where_pagos . "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'TARJETA'"
                                                )
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if ($pago_tarjeta === null)
                {
                    $pago_tarjeta = 0;
                }  
                
                $pago_transferencia = $database->sum("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                                        "MONTO",
                                                        Medoo\Medoo::raw(                                                                             
                                                                            $where_pagos  .  "AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = 'TRANSFERENCIA'"
                                                                        )
                );

                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

                if ($pago_transferencia === null)
                {
                    $pago_transferencia = 0;
                } 

                $mas_vendidos = $database->query("SELECT 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO AS NOMBRE_PRODUCTO,
                                                        SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD) AS CANTIDAD_TOTAL
                                                    FROM 
                                                        TBL_KUBOTIX_POS_VENTAS_DETALLADAS
                                                    LEFT JOIN 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN = TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID
                                                    LEFT JOIN 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                    LEFT JOIN 
                                                        TBL_KUBOTIX_POS_VENTAS_TICKETS ON TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET = TBL_KUBOTIX_POS_VENTAS_TICKETS.ID
                                                    LEFT JOIN 
                                                        TBL_KUBOTIX_COMERCIAL_CLIENTES ON TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE = TBL_KUBOTIX_COMERCIAL_CLIENTES.ID
                                                    WHERE 
                                                        MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($mes) . "
                                                        AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = " . $database->quote($año) . "
                                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($almacen) . "
                                                    GROUP BY 
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO
                                                    ORDER BY 
                                                        CANTIDAD_TOTAL DESC
                                                    LIMIT 5
                ")->fetchAll(PDO::FETCH_ASSOC);
                
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }

            }            
        }
    
        //El código comentado a continuación, se retomará hasta liberar la funcionalidad de devoluciones
        $num_devoluciones = 0; /*$database->count("TBL_KUBOTIX_VENTAS_DEVOLUCIONES",
                                                "CANTIDAD_DEVUELTA",
                                                Medoo\Medoo::raw("WHERE 
                                                                        MONTH(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_CREACION) = " . $database->quote($mes) . "
                                                                        AND YEAR(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FECHA_CREACION) = " . $database->quote($año) . "
                                                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.STATUS = 'DEVUELTA'
                                                                        AND TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_INSTANCIA = $INSTANCIA
                                                                ")
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }*/

        return true;
    
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = [
                                "VENTAS_DIRECTAS" => $ventas_directas,
                                "VENTAS_MES_PASADO" => $ventas_mes_pasado,
                                "VENTAS_PROMEDIO" => $ventas_promedio,
                                "NUMERO_VENTAS" => $num_ventas,
                                "NUMERO_DEVOLUCIONES" => $num_devoluciones,
                                "COSTOS_TOTALES" => $costos_totales,
                                "PAGO_EFECTIVO" => $pago_efectivo,
                                "PAGO_TARJETA" => $pago_tarjeta,
                                "PAGO_TRANSFERENCIA" => $pago_transferencia,
                                "MAS_VENDIDOS" => $mas_vendidos
                            ];
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al obtener estadísticas!";
        $response["message"] = "Hubo un problema interno al intentar obtener las estadísticas: <br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_get_all_ventas_x_mes");

// GET VENTAS DIRECTAS MENSUALES (POR TIPO DE PAGO)
$router->map( 'GET', "$entidad/ventas/mensuales/tipo_pago/", function(){
    global $database, $INSTANCIA, $USUARIO;
    //Lectura de parámetros de filtrado
    $month_year = $_REQUEST["month_year"];
    $almacen = $_REQUEST["almacen"];
    $tipo_pago = strval($_REQUEST["tipo_pago"]);
    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = intval($_REQUEST["pagina"]);
    $registros_pagina = intval($_REQUEST["registros_pagina"]);

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database-> action(function ($database) use ($month_year, $almacen,$tipo_pago, $pagina, $registros_pagina, &$ventas, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        if(!$month_year)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se recibió la fecha";
            return false;
        }
        $fecha = explode("-", $month_year);
        $mes = $fecha[0];
        $año = $fecha[1];

        $limit = "";
        if ($pagina !== null && $registros_pagina !== null && $pagina > 0 && $registros_pagina > 0) 
        {
            $limit = " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
        }

        if($almacen == "" || $almacen == "null")
        {
            $ventas = $database->select('TBL_KUBOTIX_POS_VENTAS_TICKETS',
                                        [
                                            "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ['ID_CLIENTE' => 'ID'],
                                            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['ID_ALMACEN' => 'ID']
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID (TICKET)",
                                            "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE (CLIENTE)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO (PAGO)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION"
                                        ],
                                        Medoo\Medoo::raw("WHERE 
                                                            MONTH(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($mes) . "
                                                            AND YEAR(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($año) . "
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0 
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = '$tipo_pago' 
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = $INSTANCIA 
                                                            $limit
                                                        ")
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }            
        }
        else
        {
            $ventas = $database->select('TBL_KUBOTIX_POS_VENTAS_TICKETS',
                                        [
                                            "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ['ID_CLIENTE' => 'ID'],
                                            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['ID_ALMACEN' => 'ID']
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID (TICKET)",
                                            "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE (CLIENTE)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO (PAGO)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION"
                                        ],
                                        Medoo\Medoo::raw("WHERE 
                                                            MONTH(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($mes) . "
                                                            AND YEAR(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($año) . "
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0 
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO = '$tipo_pago' 
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_ALMACEN = $almacen 
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = $INSTANCIA 
                                                            $limit
                                                        ")
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }                
        }


        if (!$ventas) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "No se encontraron ventas para el mes y tipo de pago especificados.";
            return false;
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $ventas;
        $response["NUM_VENTAS"] = count($ventas);
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al obtener ventas!";
        $response["message"] = "Hubo un problema interno al intentar obtener las ventas: <br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad."_get_all_ventas_generales_mensuales");
// ==================== ANÁLISIS VENTAS UNIDAD POR MES ===================== 
$router->map('GET', "$entidad/ventas_x_mes/", function () {
    global $database, $INSTANCIA;
    $month_year = $_REQUEST["month_year"];
    $almacen = $_REQUEST["almacen"];

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($month_year, $almacen, $INSTANCIA, &$dias_ventas, &$cantidad_ventas, &$total_vendido, &$codigo_error, &$mensaje_error)
    {
        if(!$month_year)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se recibió la fecha";
            return false;
        }
        $fecha = explode("-", $month_year);
        $mes = $fecha[0];
        $año = $fecha[1];

        if($almacen == "" || $almacen == "null")
        {
            $totales = $database->select('TBL_KUBOTIX_POS_VENTAS_DETALLADAS',
                                            [
                                                "DIA" => Medoo\Medoo::raw("DAY(FECHA_CREACION)"),
                                                "CANTIDAD" => Medoo\Medoo::raw("SUM(CANTIDAD)"),
                                                "TOTAL_VENDIDO" => Medoo\Medoo::raw("SUM(PRECIO_TOTAL)")
                                            ],
                                            Medoo\Medoo::raw("  WHERE 
                                                                    MONTH(FECHA_CREACION) =  $mes
                                                                    AND YEAR(FECHA_CREACION) = $año
                                                                    AND ARCHIVADO = 0 
                                                                    AND ID_INSTANCIA = $INSTANCIA
                                                                GROUP BY 
                                                                    DAY(FECHA_CREACION)
                                                                ORDER BY
                                                                    DIA"
                                                            )
            );

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        else
        {
            $totales = $database->select('TBL_KUBOTIX_POS_VENTAS_DETALLADAS',
                                            [
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ['ID_PRODUCTO_ALMACEN' => 'ID']
                                            ],
                                            [
                                                "DIA" => Medoo\Medoo::raw("DAY(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION)"),
                                                "CANTIDAD" => Medoo\Medoo::raw("SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD)"),
                                                "TOTAL_VENDIDO" => Medoo\Medoo::raw("SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL)")
                                            ],
                                            Medoo\Medoo::raw("  WHERE 
                                                                    MONTH(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) =  $mes
                                                                    AND YEAR(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION) = $año
                                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                                                                    AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA
                                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = " . $database->quote($almacen) . " 
                                                                GROUP BY 
                                                                    DAY(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION)
                                                                ORDER BY
                                                                    DIA"
                                                            )
            );    

            $error_info = $database->error();
            if ($error_info[2]) //Catch de errores al ejecutar consulta
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }        
        }

        $dias_ventas = [];
        $cantidad_ventas = [];
        $total_vendido = [];
        foreach ($totales as $venta) {
            $dias_ventas[] = $venta["DIA"];
            $cantidad_ventas[] = $venta["CANTIDAD"];
            $total_vendido[] = $venta["TOTAL_VENDIDO"];
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"]["DIA"] = $dias_ventas;
        $response["data"]["CANTIDAD_PRODUCTOS"] = $cantidad_ventas;
        $response["data"]["TOTAL_VENDIDO"] = $total_vendido;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al obtener ventas!";
        $response["message"] = "Hubo un problema interno al intentar obtener las ventas: <br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad . "get_ventas_unidad_x_mes_by_id_proveedor");
// ==================== GET REPORTE POR VENTAS MENSUALES ===================== 
$router->map('GET', "$entidad/ventas/reporte/mensual/", function () {
    global $database, $INSTANCIA, $USUARIO;
    
    $month_year = $_REQUEST["month_year"];
    $almacen = $_REQUEST["almacen"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($month_year, $almacen, $pagina, $INSTANCIA, &$ventas, &$codigo_error, &$mensaje_error)
    {
        if(!$month_year)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se recibió la fecha";
            return false;
        }
        $fecha = explode("-", $month_year);
        $mes = $fecha[0];
        $año = $fecha[1];
        $limit = "";

        if ($pagina !== null && $registros_pagina !== null && $pagina != "" && $registros_pagina != "") {
            $limit = " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
        }

        if($almacen == "" || $almacen == "null")
        {
            $ventas = $database->select('TBL_KUBOTIX_POS_VENTAS_TICKETS',
                                        [
                                            "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ['ID_CLIENTE' => 'ID'],
                                            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['ID_ALMACEN' => 'ID']
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID (TICKET)",
                                            "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE (CLIENTE)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO (PAGO)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION"
                                        ],
                                        Medoo\Medoo::raw("WHERE 
                                                            MONTH(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($mes) . "
                                                            AND YEAR(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($año) . "
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0 
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = $INSTANCIA 
                                                            $limit
                                                        ")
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
            $ventas = $database->select('TBL_KUBOTIX_POS_VENTAS_TICKETS',
                                        [
                                            "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ['ID_CLIENTE' => 'ID'],
                                            "[>]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['ID_ALMACEN' => 'ID']
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID (TICKET)",
                                            "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE (CLIENTE)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO (PAGO)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION"
                                        ],
                                        Medoo\Medoo::raw("WHERE 
                                                            MONTH(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($mes) . "
                                                            AND YEAR(TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION) = " . $database->quote($año) . "
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO = 0 
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_ALMACEN = $almacen
                                                            AND TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA = $INSTANCIA 
                                                            $limit
                                                        ")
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

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $ventas;
        $response["NUM_VENTAS"] = count($ventas);
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al obtener ventas!";
        $response["message"] = "Hubo un problema interno al intentar obtener las ventas: <br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad . "_get_all_ventas_mensuales");
// ==================== GET VENTAS MENSUALES POR RANGO DE FECHAS ===================== 
$router->map('GET', "$entidad/ventas/reporte/filtro_x_fechas/", function () {
    global $database, $INSTANCIA, $USUARIO;
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];  
    $almacen = $_REQUEST["almacen"];
    
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function ($database) use ($fecha_inicial, $fecha_final, $almacen, $INSTANCIA, $pagina, $registros_pagina, &$ventas, &$codigo_error, &$mensaje_error, &$num_ventas)
    {
        if(!$fecha_inicial || !$fecha_final)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "Faltan parámetros (fecha_inicial y/o fecha_final)";
            return false;
        }

        if($almacen === "" || $almacen === "null")
        {
            $num_ventas = $database->count("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                [
                                                    "CANTIDAD"
                                                ], 
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION[<>]" => [
                                                        $fecha_inicial . " 00:00:00",
                                                        $fecha_final . " 23:59:59"
                                                    ],
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD[>]" => 0
                                                ]
            );
            
    
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
    
            $where = "WHERE 
                        TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION BETWEEN " . $database->quote($fecha_inicial . " 00:00:00") . " AND " . $database->quote($fecha_final . " 23:59:59") . "
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD > 0
                    ";
    
            if($pagina !== null && $registros_pagina !== null && $pagina != "" && $registros_pagina != "")
            {
                $where .= " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
            }
    
            $ventas = $database->select('TBL_KUBOTIX_POS_VENTAS_DETALLADAS',
                                        [
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ['ID_PRODUCTO_ALMACEN' => 'ID'],
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO' => 'ID'],
                                            "[<]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN' => 'ID'],
                                            "[>]TBL_KUBOTIX_POS_VENTAS_TICKETS" => ['TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET' => 'ID']
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET (TICKET)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD (CANTIDAD_VENDIDA)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO (PRODUCTO)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION (FECHA_VENTA)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO (PAGO)",
                                            "COSTO" => Medoo\Medoo::raw("TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD"),
                                            "GANANCIA" => Medoo\Medoo::raw("TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL - (TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD)"),
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL (PRECIO)"
                                        ],
                                        Medoo\Medoo::raw($where)
            );
            
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        elseif(!empty($almacen))
        {
            $almacen = intval($almacen);

            $num_ventas = $database->count("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ['ID_PRODUCTO_ALMACEN' => 'ID'],
                                                    "[<]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN' => 'ID'],
                                                ],
                                                [
                                                    "CANTIDAD"
                                                ], 
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $almacen,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION[<>]" => [
                                                        $fecha_inicial . " 00:00:00",
                                                        $fecha_final . " 23:59:59"
                                                    ],
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD[>]" => 0
                                                ]
            );
            

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $where = "WHERE 
                        TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA
                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = $almacen
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION BETWEEN " . $database->quote($fecha_inicial . " 00:00:00") . " AND " . $database->quote($fecha_final . " 23:59:59") . "
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD > 0
                    ";

            if($pagina !== null && $registros_pagina !== null && $pagina != "" && $registros_pagina != "")
            {
                $where .= " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
            }

            $ventas = $database->select('TBL_KUBOTIX_POS_VENTAS_DETALLADAS',
                                        [
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ['ID_PRODUCTO_ALMACEN' => 'ID'],
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO' => 'ID'],
                                            "[<]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN' => 'ID'],
                                            "[>]TBL_KUBOTIX_POS_VENTAS_TICKETS" => ['TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET' => 'ID']
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET (TICKET)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD (CANTIDAD_VENDIDA)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO (PRODUCTO)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION (FECHA_VENTA)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO (PAGO)",
                                            "COSTO" => Medoo\Medoo::raw("TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD"),
                                            "GANANCIA" => Medoo\Medoo::raw("TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL - (TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD)"),
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL (PRECIO)"
                                        ],
                                        Medoo\Medoo::raw($where)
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

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $ventas;
        $response["NUM_VENTAS"] = $num_ventas;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al obtener ventas!";
        $response["message"] = "Hubo un problema interno al intentar obtener las ventas: <br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad . "_get_all_ventas_mensuales_reporte");

//GET VENTAS X TICKET FILTRO POR FECHA (Uso especifico para poder generar el excel)
$router->map('GET', "$entidad/ventas/reporte/ventas_ticket_excel/", function () {
    global $database, $INSTANCIA;

    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];
    $almacen = $_REQUEST["almacen"];

    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $mensaje_error = '';
    $codigo_error = '';

    $respuesta = $database->action(function ($database) use ($fecha_inicial, $fecha_final, $almacen, $INSTANCIA, $pagina, $registros_pagina, &$ventas_ticket, &$codigo_error, &$mensaje_error, &$num_ventas)
    {
        if(!$fecha_inicial || !$fecha_final)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "Faltan parámetros (fecha_inicial y/o fecha_final)";
            return false;
        }

        if($almacen === "" || $almacen === "null")
        {
            $num_ventas = $database->count("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                [
                                                    "CANTIDAD"
                                                ], 
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION[<>]" => [
                                                        $fecha_inicial . " 00:00:00",
                                                        $fecha_final . " 23:59:59"
                                                    ],
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD[>]" => 0
                                                ]
            );
            
    
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
    
            $where = "WHERE 
                        TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION BETWEEN " . $database->quote($fecha_inicial . " 00:00:00") . " AND " . $database->quote($fecha_final . " 23:59:59") . "
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD > 0
                    ";
    
            if($pagina !== null && $registros_pagina !== null && $pagina != "" && $registros_pagina != "")
            {
                $where .= " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
            }
    
            $ventas_ticket = $database->select('TBL_KUBOTIX_POS_VENTAS_DETALLADAS',
                                        [
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ['ID_PRODUCTO_ALMACEN' => 'ID'],
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO' => 'ID'],
                                            "[<]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN' => 'ID'],
                                            "[>]TBL_KUBOTIX_POS_VENTAS_TICKETS" => ['TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET' => 'ID']
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET (TICKET)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD (CANTIDAD_VENDIDA)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO (PRODUCTO)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION (FECHA_VENTA)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO (PAGO)",
                                            "COSTO" => Medoo\Medoo::raw("TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD"),
                                            "GANANCIA" => Medoo\Medoo::raw("TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL - (TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD)"),
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL (PRECIO)"
                                        ],
                                        Medoo\Medoo::raw($where)
            );
            
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }
        elseif(!empty($almacen))
        {
            $almacen = intval($almacen);

            $num_ventas = $database->count("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                [
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ['ID_PRODUCTO_ALMACEN' => 'ID'],
                                                    "[<]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN' => 'ID'],
                                                ],
                                                [
                                                    "CANTIDAD"
                                                ], 
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $almacen,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION[<>]" => [
                                                        $fecha_inicial . " 00:00:00",
                                                        $fecha_final . " 23:59:59"
                                                    ],
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD[>]" => 0
                                                ]
            );
            

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }

            $where = "WHERE 
                        TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_INSTANCIA = $INSTANCIA
                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = $almacen
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION BETWEEN " . $database->quote($fecha_inicial . " 00:00:00") . " AND " . $database->quote($fecha_final . " 23:59:59") . "
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO = 0 
                        AND TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD > 0
                    ";

            if($pagina !== null && $registros_pagina !== null && $pagina != "" && $registros_pagina != "")
            {
                $where .= " LIMIT " . (($pagina - 1) * $registros_pagina) . ", " . $registros_pagina;
            }

            $ventas_ticket = $database->select('TBL_KUBOTIX_POS_VENTAS_DETALLADAS',
                                        [
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ['ID_PRODUCTO_ALMACEN' => 'ID'],
                                            "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO' => 'ID'],
                                            "[<]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ['TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN' => 'ID'],
                                            "[>]TBL_KUBOTIX_POS_VENTAS_TICKETS" => ['TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET' => 'ID']
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET (TICKET)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD (CANTIDAD_VENDIDA)",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO (PRODUCTO)",
                                            "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN (ALMACEN)",
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION (FECHA_VENTA)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO (PAGO)",
                                            "COSTO" => Medoo\Medoo::raw("TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD"),
                                            "GANANCIA" => Medoo\Medoo::raw("TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL - (TBL_KUBOTIX_POS_VENTAS_DETALLADAS.COSTO_COMPRA * TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD)"),
                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL (PRECIO)"
                                        ],
                                        Medoo\Medoo::raw($where)
            );
            
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        }  

        if(!$ventas_ticket) 
        {
            $codigo_error = "INT-002";
            $mensaje_error = "No se encontraron registros, asegúrate de limpiar los filtros";
            return false;
        }
        
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $ventas_ticket;
        $response["NUM_VENTAS"] = $num_ventas;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al obtener ventas!";
        $response["message"] = "Hubo un problema interno al intentar obtener las ventas: <br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar nuevamente.</strong>";
    }
    print_r(json_encode($response));
}, $entidad . "_get_ventas_ticket_excel");

// ACTUALIZAR DATOS DE CLIENTE CON SUS DATOS DE FACTURACION
$router->map( 'PUT', "$entidad/actualizar/usuario/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();    
    $data_usuario = file_get_contents('php://input');
    $usuario = json_decode($data_usuario, true);        

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$usuario)
    {
        if(!$usuario)
        {
            $mensaje_error = "No se recibió los datos del cliente";
            $codigo_error = "SOP0005";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        if(!($database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", ["ID" => $usuario["ID"]])))
        {            
            $mensaje_error = "El registro no se ha podido actualizar, no existe el cliente.";
            $codigo_error = "SOP0006";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $datos_codigo_postal = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_CODIGO_POSTAL",
                                                        [
                                                            "ESTADO",
                                                            "MUNICIPIO",
                                                        ],
                                                        [
                                                            "CLAVE" => $usuario["CLAVE_CODIGO_POSTAL"],
                                                            "LIMIT" => 1
                                                        ]            
        );
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000006 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_domicilio_fiscal_cliente = $database->select("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                                                [
                                                                    "ID_DOMICILIO_FISCAL_CLIENTE",                                                        
                                                                ],
                                                                [
                                                                    "ID" => $usuario["ID"],
                                                                    "LIMIT" => 1
                                                                ]            
        );
        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDS-000007 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if($id_domicilio_fiscal_cliente[0]["ID_DOMICILIO_FISCAL_CLIENTE"] == NULL)
        {                
            $database->insert("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "CLAVE_CODIGO_POSTAL" => $usuario["CLAVE_CODIGO_POSTAL"],
                                                "CLAVE_MUNICIPIO" => $datos_codigo_postal[0]['MUNICIPIO'],                                            
                                                "CLAVE_ESTADO" => $datos_codigo_postal[0]['ESTADO'],
                                                "CLAVE_PAIS" => 'MEX',                                                                                                             
                                            ]
            );           
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000008 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $id_domicilio_insert = $database -> id();

            $data = $database->update("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                        [
                                            "ID_DOMICILIO_FISCAL_CLIENTE" => $id_domicilio_insert,                                                
                                        ],
                                        [
                                            "ID" => $usuario["ID"]
                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000008 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else
        {
            $id_domicilio_insert = $id_domicilio_fiscal_cliente[0]["ID_DOMICILIO_FISCAL_CLIENTE"];

            
            $database->update("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                            [                                                
                                                "CLAVE_CODIGO_POSTAL" => $usuario["CLAVE_CODIGO_POSTAL"],
                                                "CLAVE_MUNICIPIO" => $datos_codigo_postal[0]['MUNICIPIO'],                                            
                                                "CLAVE_ESTADO" => $datos_codigo_postal[0]['ESTADO'],
                                                "CLAVE_PAIS" => 'MEX',                                                                                                             
                                            ],
                                            [
                                                "ID" => $id_domicilio_insert
                                            ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-0000010 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        if(!($database->has("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL", ["ID_CLIENTE" => $usuario["ID"]])))
        {            
            $database->insert("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_CLIENTE" => $usuario["ID"],
                                                "CLAVE_REGIMEN_FISCAL" => $usuario['CLAVE_REGIMEN_FISCAL'],                                            
                                                "CLAVE_USO_CFDI" => $usuario['CLAVE_USO_CFDI'],
                                                
                                            ]
            );           
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000011 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else
        {
            $database->update("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                            [                                                
                                                "CLAVE_REGIMEN_FISCAL" => $usuario['CLAVE_REGIMEN_FISCAL'],                                            
                                                "CLAVE_USO_CFDI" => $usuario['CLAVE_USO_CFDI'],                                                                                                             
                                            ],
                                            [
                                                "ID_CLIENTE" => $usuario["ID"]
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
        }

        $database->update("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                        [
                                            "RFC" => $usuario['RFC'],                                                             
                                            "RAZON_SOCIAL" => $usuario['RAZON_SOCIAL'],  
                                            
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID" => $usuario['ID']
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

        return true;
    }, true);
    if ($respuesta)
    {
        $response = [
            "response"=>"success", 
            "title" => "¡Datos fiscales del cliente completados!", 
            "message"=>"Datos fiscales completos.",            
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
                                    "RUTA_SERVICIO" => "PUT::/actualizar/usuario/",
                                    "UBICACION_ARCHIVO" => "kubotix-puntodeventa.php",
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
                            "title" => "¡Falló al actualizar!",
                            "message" => "No se pudo actualizar los datos del cliente. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Falló al actualizar!",
                            "message" => "No se pudo actualizar los datos del cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }        
    print_r(json_encode($response));
},$entidad."actualizar_usuario");

 // ================ GET ALL ALMACENES =================
$router->map( 'GET', "$entidad/all_almacenes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$lista_almacenes, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        
        $where = [
                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA, 
                    "TBL_KUBOTIX_INVENTARIO_ALMACENES.ARCHIVADO" => 0
                ];
        
        $lista_almacenes = $database->select( "TBL_KUBOTIX_INVENTARIO_ALMACENES", "*", $where);
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000018 | ".$error_info[1];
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
                        "data" => $lista_almacenes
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
                                    "RUTA_SERVICIO" => "GET::/all_almacenes/",
                                    "UBICACION_ARCHIVO" => "kubotix-puntodeventa.php",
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
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudo obtener los almacenes debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudieron obtener los almacenes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_get_all_almacenes");

?> 
