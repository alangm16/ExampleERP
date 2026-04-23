<?php
$entidad = "private/labsin";

/*
 * endpoint: GET /labsin/productos/obtener_productos/
 * output:  objeto JSON con lista de productos paginada y filtrada
*/

$router->map('GET', "$entidad/productos/obtener_productos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $busqueda = isset($_REQUEST["busqueda"]) ? $_REQUEST["busqueda"] : "";
    $categoria = isset($_REQUEST["categoria"]) ? $_REQUEST["categoria"] : "";
    $proveedor = isset($_REQUEST["proveedor"]) ? $_REQUEST["proveedor"] : "";
    $almacen = isset($_REQUEST["almacen"]) ? $_REQUEST["almacen"] : "";
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 50;
    $offset = ($pagina - 1) * $registros_pagina;
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$productos, &$total_registros, $busqueda, $categoria, $proveedor, $almacen, $offset, $registros_pagina)
    {
        $where_conditions = [
            "TBL_LABSIN_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_LABSIN_PRODUCTOS.ARCHIVADO" => 0
        ];
        if(!empty($busqueda))
        {
            $where_conditions["OR"] = [
                "TBL_LABSIN_PRODUCTOS.NOMBRE[~]" => $busqueda,
                "TBL_LABSIN_PRODUCTOS.SKU[~]" => $busqueda,
                "TBL_LABSIN_PRODUCTOS.CODIGO_CATALOGO[~]" => $busqueda
            ];
        }
        if(!empty($categoria))
        {
            $where_conditions["TBL_LABSIN_PRODUCTOS.ID_CATEGORIA"] = $categoria;
        }
        $productos_filtrados = [];
        if(!empty($proveedor))
        {
            $productos_por_proveedor = $database->select(
                "TBL_LABSIN_PROVEEDORES_INSUMOS",
                "ID_PRODUCTO",
                [
                    "AND" => [
                        "ID_PROVEEDOR" => $proveedor,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]
                ]
            );
            if(!empty($almacen))
            {
                $productos_por_almacen = $database->select(
                    "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
                    "ID_PRODUCTO",
                    [
                        "AND" => [
                            "ID_ALMACEN" => $almacen,
                            "EXISTENCIAS[>]" => 0,
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ARCHIVADO" => 0
                        ]
                    ]
                );
                $productos_filtrados = array_intersect($productos_por_proveedor, $productos_por_almacen);
            }
            else
            {
                $productos_filtrados = $productos_por_proveedor;
            }
        }
        elseif(!empty($almacen))
        {
            $productos_filtrados = $database->select(
                "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
                "ID_PRODUCTO",
                [
                    "AND" => [
                        "ID_ALMACEN" => $almacen,
                        "EXISTENCIAS[>]" => 0,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]
                ]
            );
        }
        if(!empty($productos_filtrados))
        {
            $where_conditions["TBL_LABSIN_PRODUCTOS.ID_PRODUCTO[IN]"] = $productos_filtrados;
        }
        $joins = [
            "[>]TBL_LABSIN_PRODUCTOS_CATEGORIAS" => ["ID_CATEGORIA" => "ID"],
            "[>]TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA" => ["ID_UNIDAD_MEDIDA" => "ID_UNIDAD_MEDIDA"]
        ];
        $productos = $database->select(
            "TBL_LABSIN_PRODUCTOS",
            $joins,
            [
                "TBL_LABSIN_PRODUCTOS.ID_PRODUCTO",
                "TBL_LABSIN_PRODUCTOS.SKU",
                "TBL_LABSIN_PRODUCTOS.CODIGO_CATALOGO",
                "TBL_LABSIN_PRODUCTOS.NOMBRE",
                "TBL_LABSIN_PRODUCTOS.ID_CATEGORIA",
                "TBL_LABSIN_PRODUCTOS_CATEGORIAS.NOMBRE(CATEGORIA_NOMBRE)",
                "TBL_LABSIN_PRODUCTOS.ID_UNIDAD_MEDIDA",
                "TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA.NOMBRE(UNIDAD_MEDIDA)",
                "TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA.ABREVIATURA(UNIDAD_MEDIDA_ABREVIATURA)",
                "TBL_LABSIN_PRODUCTOS.PERMITE_DECIMALES",
                "TBL_LABSIN_PRODUCTOS.REQUIERE_LOTE",
                "TBL_LABSIN_PRODUCTOS.CONTROL_TEMPERATURA",
                "TBL_LABSIN_PRODUCTOS.VIDA_UTIL_MINIMA_DIAS",
                "TBL_LABSIN_PRODUCTOS.CANTIDAD",
                "TBL_LABSIN_PRODUCTOS.TIEMPO_RESPUESTA_DIAS"
            ],
            [
                "AND" => $where_conditions,
                "ORDER" => ["TBL_LABSIN_PRODUCTOS.NOMBRE" => "ASC"],
                "LIMIT" => [$offset, $registros_pagina]
            ]
        );
        // Para cada producto, obtener almacenes y existencias
        foreach ($productos as &$producto) {
            $almacenes = $database->select(
                "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
                [
                    "[>]TBL_LABSIN_ALMACENES" => ["ID_ALMACEN" => "ID"]
                ],
                [
                    "TBL_LABSIN_ALMACENES.ID",
                    "TBL_LABSIN_ALMACENES.NOMBRE",
                    "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.EXISTENCIAS"
                ],
                [
                    "AND" => [
                        "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                        "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ARCHIVADO" => 0
                    ]
                ]
            );
            $producto["ALMACENES"] = $almacenes;
            $producto["EXISTENCIAS_TOTALES"] = array_sum(array_column($almacenes, "EXISTENCIAS"));
            $proveedores_vinculados = $database->select(
                "TBL_LABSIN_PROVEEDORES_INSUMOS",
                [
                    "[>]TBL_LABSIN_PROVEEDORES" => ["ID_PROVEEDOR" => "ID_PROVEEDOR"]
                ],
                [
                    "TBL_LABSIN_PROVEEDORES.ID_PROVEEDOR",
                    "TBL_LABSIN_PROVEEDORES.NOMBRE",
                    "TBL_LABSIN_PROVEEDORES_INSUMOS.COSTO_UNITARIO"
                ],
                [
                    "AND" => [
                        "TBL_LABSIN_PROVEEDORES_INSUMOS.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                        "TBL_LABSIN_PROVEEDORES_INSUMOS.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_LABSIN_PROVEEDORES_INSUMOS.ARCHIVADO" => 0
                    ]
                ]
            );
            $producto["PROVEEDORES"] = $proveedores_vinculados;
        }
        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }
        $count_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];
        if(!empty($busqueda))
        {
            $count_conditions["OR"] = [
                "NOMBRE[~]" => $busqueda,
                "SKU[~]" => $busqueda,
                "CODIGO_CATALOGO[~]" => $busqueda
            ];
        }
        if(!empty($categoria))
        {
            $count_conditions["ID_CATEGORIA"] = $categoria;
        }
        $productos_filtrados_count = [];
        if(!empty($proveedor))
        {
            $productos_por_proveedor_count = $database->select(
                "TBL_LABSIN_PROVEEDORES_INSUMOS",
                "ID_PRODUCTO",
                [
                    "AND" => [
                        "ID_PROVEEDOR" => $proveedor,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]
                ]
            );
            if(!empty($almacen))
            {
                $productos_por_almacen_count = $database->select(
                    "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
                    "ID_PRODUCTO",
                    [
                        "AND" => [
                            "ID_ALMACEN" => $almacen,
                            "EXISTENCIAS[>]" => 0,
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ARCHIVADO" => 0
                        ]
                    ]
                );
                $productos_filtrados_count = array_intersect($productos_por_proveedor_count, $productos_por_almacen_count);
            }
            else
            {
                $productos_filtrados_count = $productos_por_proveedor_count;
            }
        }
        elseif(!empty($almacen))
        {
            $productos_filtrados_count = $database->select(
                "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
                "ID_PRODUCTO",
                [
                    "AND" => [
                        "ID_ALMACEN" => $almacen,
                        "EXISTENCIAS[>]" => 0,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]
                ]
            );
        }
        if(!empty($productos_filtrados_count))
        {
            $count_conditions["ID_PRODUCTO[IN]"] = $productos_filtrados_count;
        }
        $total_registros = $database->count(
            "TBL_LABSIN_PRODUCTOS",
            [
                "AND" => $count_conditions
            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL COUNT";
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
                        "total_registros" => $total_registros,
                        "pagina_actual" => $pagina,
                        "registros_pagina" => $registros_pagina,
                        "total_paginas" => ceil($total_registros / $registros_pagina)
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
                                    "RUTA_SERVICIO" => "GET::/labsin/productos/obtener_productos/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_productos_obtener_productos");


/*
 * endpoint: GET /labsin/categorias/obtener_categorias/
 * output:  objeto JSON con lista de categorías
*/

$router->map('GET', "$entidad/categorias/obtener_categorias/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$categorias)
    {
        $categorias = $database->select("TBL_LABSIN_CATEGORIAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ORDER" => ["NOMBRE" => "ASC"]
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
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $categorias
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
                                    "RUTA_SERVICIO" => "GET::/labsin/categorias/obtener_categorias/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_categorias_obtener_categorias");

/*
 * endpoint: POST /labsin/productos/insert_producto/
 * input:   objeto JSON que describe un producto con los campos a insertar
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/productos/insert_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $columnas_permitidas = ["SKU", "CODIGO_CATALOGO", "NOMBRE", "ID_CATEGORIA", "ID_UNIDAD_MEDIDA", "PERMITE_DECIMALES", "REQUIERE_LOTE", "CONTROL_TEMPERATURA", "VIDA_UTIL_MINIMA_DIAS", "CANTIDAD", "TIEMPO_RESPUESTA_DIAS"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $json_producto = file_get_contents("php://input");
    $insert_producto = json_decode($json_producto, true);
    $caracteristicas = isset($insert_producto["caracteristicas"]) ? $insert_producto["caracteristicas"] : [];
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_producto, &$columnas_permitidas, &$other_returns, $caracteristicas)
    {
        if(isset($insert_producto["ID_UNIDAD_MEDIDA"]))
        {
            $existe_unidad = $database->has("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "ID_UNIDAD_MEDIDA" => $insert_producto["ID_UNIDAD_MEDIDA"]
                ]
            );
            if(!$existe_unidad)
            {
                $codigo_error = "ERR-000000000 | Unidad de medida no encontrada";
                $mensaje_error = "No existe una unidad de medida con este ID o no está vinculada con la instancia";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }
        $insert_producto_filtrado = array_intersect_key($insert_producto, array_flip($columnas_permitidas));
        $insert_producto_filtrado["ID_INSTANCIA"] = $INSTANCIA;
        $insert_producto_filtrado["USUARIO_CREACION"] = $USUARIO;
        $data_insert = $database->insert("TBL_LABSIN_PRODUCTOS", $insert_producto_filtrado);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }
        $id_producto = $database->id();
        $other_returns["count"] = $data_insert->rowCount();
        $other_returns["inserted"] = $insert_producto_filtrado;
        // Guardar características si existen
        if($id_producto && is_array($caracteristicas)) {
            foreach($caracteristicas as $car) {
                if(empty($car["ID_CARACTERISTICA"]) || empty($car["DETALLE"])) continue;
                // Validar que la característica exista y esté activa
                $existe = $database->has("TBL_LABSIN_PRODUCTOS_CARACTERISTICAS", ["ID" => $car["ID_CARACTERISTICA"], "ARCHIVADO" => 0]);
                if(!$existe) continue;
                $database->insert("TBL_LABSIN_PRODUCTO_CARACTERISTICA", [
                    "ID_PRODUCTO" => $id_producto,
                    "ID_CARACTERISTICA" => $car["ID_CARACTERISTICA"],
                    "DETALLE" => $car["DETALLE"],
                    "ARCHIVADO" => 0
                ]);
            }
        }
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
                                    "RUTA_SERVICIO" => "POST::/labsin/productos/insert_producto/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_productos_insert_producto");



/*
 * endpoint: POST /labsin/productos/insert_items/
 * input:   objeto JSON que describe una requisición con los campos a insertar
 * output:  objeto JSON con el resultado de la operación
*/


$router->map('POST', "$entidad/requisiciones/insert_items/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_REQUISICION", "ID_PRODUCTO", "CANTIDAD_SOLICITADA"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $other_returns = [];

    // Leer el JSON
    $json_objeto = file_get_contents("php://input");
    $payload = json_decode($json_objeto, true);

    $items = $payload["items"] ?? [];
    $id_requisicion = $payload["ID_REQUISICION"] ?? null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$items, &$id_requisicion, &$columnas_permitidas, &$other_returns) {

        if (!$id_requisicion || empty($items)) {
            $codigo_error = "ERR-REQ-001";
            $mensaje_error = "Faltan datos obligatorios (ID_REQUISICION o items vacíos)";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $count = 0;
        foreach ($items as $item) {
            $keys = array_keys($item);
            if (array_diff($keys, $columnas_permitidas)) {
                $codigo_error = "ERR-REQ-002";
                $mensaje_error = "Campos no permitidos en el payload";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
                return false;
            }

           $insert_objeto = [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_REQUISICION" => $id_requisicion,
                "ID_PRODUCTO" => $item["ID_PRODUCTO"],
                "CANTIDAD_SOLICITADA" => $item["CANTIDAD_SOLICITADA"],
                "CANTIDAD_RECIBIDA" => 0,
                "FECHA_CREACION" => date("Y-m-d H:i:s"),
                "ARCHIVADO" => 0
            ];

            
            $insert_objeto["USUARIO_CREACION"] = $USUARIO;


            $database->insert("TBL_LABSIN_REQUISICION_ITEMS", $insert_objeto);

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BD-REQ-003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                $other_returns["query"] = $database->last();
                return false;
            }

            $count++;
        }

        $other_returns["count"] = $count;
        $other_returns["inserted"] = $items;

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Productos guardados!",
            "message" => "Se han insertado ".$other_returns["count"]." item(s)",
            "data" => $other_returns
        ];
    } else {
        // Log de errores
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "POST::/labsin/requisiciones/insert_items/",
                "UBICACION_ARCHIVO" => "labsin_requisiciones.php",
                "USUARIO_INCIDENCIA" => $USUARIO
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
                "title" => "Error al guardar los productos",
                "message" => "No se pudo guardar la información. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "Error al guardar los productos",
                "message" => "No se pudo guardar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_labsin_requisiciones_insert_items");



/*
 * endpoint: GET /labsin/requisiciones/obtener_items/
 * output:   objeto JSON con los ítems de una requisición
*/

$router->map('GET', "$entidad/requisiciones/obtener_items/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id_error = null;
    $items = [];

    $id_requisicion = isset($_GET["id_requisicion"]) ? intval($_GET["id_requisicion"]) : 0;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_requisicion, &$items) {

        // Validación de parámetros
        if (!$id_requisicion) {
            $codigo_error = "ERR-REQ-001";
            $mensaje_error = "Falta el parámetro id_requisicion";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Obtener el ID_PROVEEDOR de la requisición
        $requisicion = $database->get("TBL_LABSIN_REQUISICIONES", [
            "ID_PROVEEDOR"
        ], [
            "ID_REQUISICION" => $id_requisicion,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        $id_proveedor_requisicion = $requisicion ? $requisicion["ID_PROVEEDOR"] : null;

        // Consulta de items con join a productos
        $items = $database->select("TBL_LABSIN_REQUISICION_ITEMS(i)", [
            "[>]TBL_LABSIN_PRODUCTOS(p)" => ["i.ID_PRODUCTO" => "ID_PRODUCTO"],
            "[>]TBL_LABSIN_PRODUCTOS_CATEGORIAS(c)" => ["p.ID_CATEGORIA" => "ID"],
            "[>]TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA(u)" => ["p.ID_UNIDAD_MEDIDA" => "ID_UNIDAD_MEDIDA"]
        ], [
            "i.ID_ITEM",
            "i.ID_PRODUCTO",
            "p.NOMBRE",
            "p.ID_CATEGORIA",
            "c.NOMBRE(CATEGORIA_NOMBRE)",
            "p.SKU",
            "p.CODIGO_CATALOGO",
            "p.ID_UNIDAD_MEDIDA",     
            "u.ABREVIATURA(ABREVIATURA_UNIDAD)", 
            "p.UNIDAD_MEDIDA",
            "i.CANTIDAD_SOLICITADA",
            "i.CANTIDAD_RECIBIDA",
            "i.COSTO",
            "i.PEDIDO_COMPLETO",
            "i.EMPAQUE_ESTADO",
            "i.FECHA_ADECUADA",
            "i.TEMPERATURA_ADECUADA",
            "i.PRECIO_PACTADO"
        ], [
            "i.ID_INSTANCIA" => $INSTANCIA,
            "i.ID_REQUISICION" => $id_requisicion,
            "i.ARCHIVADO" => 0
        ]);

        // Para cada item, obtener el costo del proveedor si no tiene costo en la requisición
        foreach ($items as &$item) {
            if (empty($item["COSTO"]) && $id_proveedor_requisicion) {
                $costo_proveedor = $database->get("TBL_LABSIN_PROVEEDORES_INSUMOS", [
                    "COSTO_UNITARIO"
                ], [
                    "AND" => [
                        "ID_PRODUCTO" => $item["ID_PRODUCTO"],
                        "ID_PROVEEDOR" => $id_proveedor_requisicion,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]
                ]);
                
                if ($costo_proveedor) {
                    $item["COSTO"] = $costo_proveedor["COSTO_UNITARIO"];
                }
            }

           
            $almacenes = $database->select(
                "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
                [
                    "[>]TBL_LABSIN_ALMACENES" => ["ID_ALMACEN" => "ID"]
                ],
                [
                    "TBL_LABSIN_ALMACENES.ID",
                    "TBL_LABSIN_ALMACENES.NOMBRE",
                    "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.EXISTENCIAS"
                ],
                [
                    "AND" => [
                        "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ID_PRODUCTO" => $item["ID_PRODUCTO"],
                        "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ARCHIVADO" => 0
                    ]
                ]
            );

            
            $item["ALMACENES"] = $almacenes;
            $item["EXISTENCIAS_TOTALES"] = array_sum(array_column($almacenes, "EXISTENCIAS"));
        }

     
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-REQ-002 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if (!$mensaje_error) {
      
        $response = [
            "response" => "success",
            "title" => "Productos encontrados",
            "message" => "Se han recuperado " . count($items) . " item(s)",
            "data" => $items
        ];
    } else {
      
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "GET::/requisiciones/obtener_items/",
                "UBICACION_ARCHIVO" => "labsin_requisiciones.php",
                "USUARIO_INCIDENCIA" => $USUARIO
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
                "title" => "Error al obtener productos",
                "message" => "No se pudo obtener la información <br><br> 
                              <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> 
                              <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        } else {
         
            $response = [
                "response" => "error",
                "title" => "Error al obtener productos",
                "message" => "No se pudo obtener la información. 
                              <br> CODIGO: <b>".$codigo_error."</b> 
                              <br>Mensaje: <b>".$mensaje_error."</b>
                              <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_labsin_requisiciones_obtener_items");




/*
 * endpoint: PUT /labsin/requisiciones/update_item/
 * input:    objeto JSON con ID_ITEM y CANTIDAD_SOLICITADA
 * output:   objeto JSON con el resultado de la actualización
*/

$router->map('PUT', "$entidad/requisiciones/update_item/", function() {
    global $database, $INSTANCIA, $USUARIO;

   
    $columnas_permitidas = ["CANTIDAD_SOLICITADA"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id_error = null;
    $other_returns = [];

    // Obtener el payload
    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $update_objeto, &$columnas_permitidas, &$other_returns) {
        
        // Validar existencia de ID_ITEM
        if (!isset($update_objeto["ID_ITEM"])) {
            $codigo_error = "ERR-UPD-001";
            $mensaje_error = "Falta el campo obligatorio ID_ITEM";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Validar existencia de CANTIDAD_SOLICITADA
        if (!isset($update_objeto["CANTIDAD_SOLICITADA"])) {
            $codigo_error = "ERR-UPD-002";
            $mensaje_error = "Falta el campo obligatorio CANTIDAD_SOLICITADA";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Validar columnas permitidas (ignorando ID_ITEM porque es clave primaria)
        $keys = array_keys($update_objeto);
        $keys_sin_id = array_diff($keys, ["ID_ITEM"]);
        if (array_diff($keys_sin_id, $columnas_permitidas)) {
            $codigo_error = "ERR-UPD-003";
            $mensaje_error = "Se encontraron campos no permitidos en el payload";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys_sin_id, $columnas_permitidas);
            return false;
        }

        // Verificar que exista el registro
        $existe = $database->has("TBL_LABSIN_REQUISICION_ITEMS", [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID_ITEM" => $update_objeto["ID_ITEM"]
        ]);

        if (!$existe) {
            $codigo_error = "ERR-UPD-004";
            $mensaje_error = "No existe un item con este ID o no pertenece a la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Ejecutar actualización
        $data_update = $database->update("TBL_LABSIN_REQUISICION_ITEMS",
            ["CANTIDAD_SOLICITADA" => floatval($update_objeto["CANTIDAD_SOLICITADA"])],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_ITEM" => $update_objeto["ID_ITEM"]
            ]
        );

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-UPD-005 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();
        $other_returns["updated"] = $update_objeto;

        return true;
    }, true);

    if (!$mensaje_error) {
        // Éxito
        $response = [
            "response" => "success",
            "title" => "Cantidad actualizada",
            "message" => "Se ha(n) actualizado " . $other_returns["count"] . " registro(s)",
            "data" => $other_returns
        ];
    } else {
        // Error → registrar en log
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "PUT::/requisiciones/update_item/",
                "UBICACION_ARCHIVO" => "labsin_requisiciones.php",
                "USUARIO_INCIDENCIA" => $USUARIO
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
                "title" => "No se pudo actualizar la información",
                "message" => "No se pudo actualizar la información <br><br> 
                              <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> 
                              <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo actualizar la información",
                "message" => "No se pudo actualizar la información. 
                              <br> CODIGO: <b>".$codigo_error."</b> 
                              <br>Mensaje: <b>".$mensaje_error."</b>
                              <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_labsin_requisiciones_update_item");





/*
 * endpoint: DELETE /labsin/requisiciones/delete_item/
 * input:    objeto JSON con ID_ITEM
 * output:   objeto JSON con el resultado de la eliminación
*/

$router->map('DELETE', "$entidad/requisiciones/delete_item/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $input = json_decode(file_get_contents("php://input"), true);

    $id_item = isset($input["ID_ITEM"]) ? intval($input["ID_ITEM"]) : 0;

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $id_item) {
        if (!$id_item) {
            $codigo_error = "ERR-DEL-001";
            $mensaje_error = "Falta el parámetro ID_ITEM";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $delete = $database->delete("TBL_LABSIN_REQUISICION_ITEMS", [
            "ID_ITEM" => $id_item,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if ($delete->rowCount() === 0) {
            $codigo_error = "ERR-DEL-002";
            $mensaje_error = "No se encontró el item para eliminar";
            $tipo_error = "ELIMINACIÓN";
            return false;
        }

        return true;
    });

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Item eliminado",
            "message" => "El producto se eliminó correctamente de la requisición"
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al eliminar",
            "message" => $mensaje_error,
            "error_code" => $codigo_error,
            "tipo" => $tipo_error
        ];
    }

    print_r(json_encode($response));
}, $entidad."_labsin_requisiciones_delete_item");




$router->map('POST', "$entidad/inventario/registrar_entrada/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $other_returns = [];

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $items = $insert_objeto["items"] ?? [];
    $id_requisicion = $insert_objeto["ID_REQUISICION"] ?? null;
    $temperatura = isset($insert_objeto["TEMPERATURA"]) ? floatval($insert_objeto["TEMPERATURA"]) : null;

    if (empty($items)) {
        $codigo_error = "ERR-REQ-001";
        $mensaje_error = "No se enviaron productos en el payload.";
        $tipo_error = "VALIDACIÓN DE PARÁMETROS";
    }

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$other_returns, $INSTANCIA, $USUARIO, $items, $id_requisicion, $temperatura) {

        foreach ($items as $it) {
            $id_item = isset($it["ID_ITEM"]) ? intval($it["ID_ITEM"]) : 0;
            $id_producto = isset($it["ID_PRODUCTO"]) ? intval($it["ID_PRODUCTO"]) : 0;

            $entradas = [];
            if (isset($it["ENTRADAS"]) && is_array($it["ENTRADAS"]) && count($it["ENTRADAS"]) > 0) {
                $entradas = $it["ENTRADAS"];
            } else {
                $entradas[] = $it;
            }

            foreach ($entradas as $entrada) {
                $id_lote = isset($entrada["ID_LOTE"]) ? intval($entrada["ID_LOTE"]) : 0;
                $id_almacen = isset($entrada["ID_ALMACEN"]) ? intval($entrada["ID_ALMACEN"]) : 0;
                $cantidad = isset($entrada["CANTIDAD_RECIBIDA"]) ? floatval($entrada["CANTIDAD_RECIBIDA"]) : 0;
                $costo = isset($entrada["COSTO"]) ? floatval($entrada["COSTO"]) : 0;
                $incidencia = isset($entrada["INCIDENCIA"]) ? trim($entrada["INCIDENCIA"]) : "";
                $observaciones = isset($entrada["OBSERVACIONES"]) ? trim($entrada["OBSERVACIONES"]) : "";
                $fecha_caducidad = isset($entrada["FECHA_CADUCIDAD"]) ? $entrada["FECHA_CADUCIDAD"] : null;

                if ($cantidad <= 0) {
                    continue;
                }

                $texto_obs = $observaciones;
                if ($incidencia !== "") {
                    $texto_obs .= ($texto_obs ? " | " : "") . "Incidencia: " . $incidencia;
                }

                $registro_existente = $database->get("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO", [
                    "ID",
                    "EXISTENCIAS"
                ], [
                    "AND" => [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO" => $id_producto,
                        "ID_LOTE" => $id_lote,
                        "ID_ALMACEN" => $id_almacen,
                        "ARCHIVADO" => 0
                    ]
                ]);

                $existencias_antes = $registro_existente ? floatval($registro_existente["EXISTENCIAS"]) : 0;
                $existencias_despues = $existencias_antes + $cantidad;

                $database->insert("TBL_LABSIN_INVENTARIO_BITACORA", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO_MOVIMIENTO" => "entrada",
                    "ID_PRODUCTO" => $id_producto,
                    "ID_ALMACEN" => $id_almacen,
                    "ID_LOTE" => $id_lote,
                    "CANTIDAD" => $cantidad,
                    "EXISTENCIAS_ANTES" => $existencias_antes,
                    "EXISTENCIAS_DESPUES" => $existencias_despues,
                    "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s"),
                    "OBSERVACIONES" => $texto_obs,
                    "USUARIO_MOVIMIENTO" => $USUARIO,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date("Y-m-d H:i:s"),
                    "ARCHIVADO" => 0
                ]);

                if ($registro_existente) {
                    $database->update("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO", [
                        "EXISTENCIAS" => $existencias_despues,
                        "COSTO" => $costo,
                        "FECHA_CADUCIDAD" => $fecha_caducidad,
                        "USUARIO_ACTUALIZACION" => $USUARIO,
                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                    ], [
                        "ID" => $registro_existente["ID"]
                    ]);
                } else {
                    $database->insert("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO" => $id_producto,
                        "ID_LOTE" => $id_lote,
                        "ID_ALMACEN" => $id_almacen,
                        "EXISTENCIAS" => $cantidad,
                        "COSTO" => $costo,
                        "FECHA_CADUCIDAD" => $fecha_caducidad,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                        "ARCHIVADO" => 0
                    ]);
                }
            }

            if ($id_item) {
                $cantidad_item = isset($it["CANTIDAD_RECIBIDA"]) ? floatval($it["CANTIDAD_RECIBIDA"]) : 0;

                $update_data = [
                    "CANTIDAD_RECIBIDA" => $cantidad_item,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                ];

                if (isset($it["PEDIDO_COMPLETO"]) && $it["PEDIDO_COMPLETO"] !== "") {
                    $update_data["PEDIDO_COMPLETO"] = $it["PEDIDO_COMPLETO"];
                }
                if (isset($it["EMPAQUE_ESTADO"]) && $it["EMPAQUE_ESTADO"] !== "") {
                    $update_data["EMPAQUE_ESTADO"] = $it["EMPAQUE_ESTADO"];
                }
                if (isset($it["FECHA_ADECUADA"]) && $it["FECHA_ADECUADA"] !== "") {
                    $update_data["FECHA_ADECUADA"] = $it["FECHA_ADECUADA"];
                }
                if (isset($it["TEMPERATURA_ADECUADA"]) && $it["TEMPERATURA_ADECUADA"] !== "") {
                    $update_data["TEMPERATURA_ADECUADA"] = $it["TEMPERATURA_ADECUADA"];
                }
                if (isset($it["PRECIO_PACTADO"]) && $it["PRECIO_PACTADO"] !== "") {
                    $update_data["PRECIO_PACTADO"] = $it["PRECIO_PACTADO"];
                }

                $database->update("TBL_LABSIN_REQUISICION_ITEMS", $update_data, [
                    "ID_ITEM" => $id_item,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
            }
        }

        if ($id_requisicion) {

            $estado_actual = $database->get("TBL_LABSIN_REQUISICIONES", "ESTADO", [
                "ID_REQUISICION" => $id_requisicion,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $nuevo_estado = ($estado_actual === "revisada") 
                ? "recibida" 
                : "entrega_parcial";

            $update_data = [
                "ESTADO" => $nuevo_estado,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ];

            if ($temperatura !== null) {
                $update_data["TEMPERATURA"] = $temperatura;
            }

            $database->update("TBL_LABSIN_REQUISICIONES", $update_data, [
                "ID_REQUISICION" => $id_requisicion,
                "ID_INSTANCIA" => $INSTANCIA
            ]);
        }

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["inserted"] = count($items);
        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Entradas registradas!",
            "message" => "Se procesaron ".$other_returns["inserted"]." producto(s), las cantidades recibidas fueron actualizadas y la requisición pasó a 'recibida'.",
            "data" => $other_returns
        ];
    } else {
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "TIPO" => $tipo_error,
            "CODIGO" => $codigo_error,
            "DESCRIPCION" => $mensaje_error,
            "RUTA_SERVICIO" => "POST::/inventario/registrar_entrada/",
            "UBICACION_ARCHIVO" => "inventario.php",
            "USUARIO_INCIDENCIA" => $USUARIO
        ]);

        $id_error = $database->id();

        $response = [
            "response" => "error",
            "title" => "No se pudo guardar la información",
            "message" => "Contacte a su administrador con el número de seguimiento: <b>".$id_error."</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad."_inventario_registrar_entrada");




//REVISION ENTRADAS LABSIN 

$router->map('POST', "$entidad/requisiciones/revision_entrada/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $entrada = json_decode($json, true);

    $id_requisicion = $entrada["ID_REQUISICION"] ?? null;
    $items = $entrada["items"] ?? [];

    // Lista de verificación global
    $INSUMO_CORRECTO = $entrada["INSUMO_CORRECTO"] ?? null;
    $CANTIDAD_CORRECTA = $entrada["CANTIDAD_CORRECTA"] ?? null;
    $PRESENTACION_ADECUADA = $entrada["PRESENTACION_ADECUADA"] ?? null;
    $FECHA_CADUCIDAD_SOLICITADA = $entrada["FECHA_CADUCIDAD_SOLICITADA"] ?? null;
    $TRANSPORTE_TEMPERATURA = $entrada["TRANSPORTE_TEMPERATURA"] ?? null;
    $CONDICIONES_FISICAS = $entrada["CONDICIONES_FISICAS"] ?? null;
    $PEDIDO_COMPLETO_GLOBAL = $entrada["PEDIDO_COMPLETO"] ?? null;
    $FACTURA_CORRESPONDIENTE = $entrada["FACTURA_CORRESPONDIENTE"] ?? null;
    $OBSERVACIONES_GENERALES_SEGUIMIENTO = trim($entrada["OBSERVACIONES_GENERALES_SEGUIMIENTO"] ?? "");
    $TEMPERATURA_LLEGADA = isset($entrada["TEMPERATURA_LLEGADA"]) 
        ? floatval($entrada["TEMPERATURA_LLEGADA"]) 
        : null;

    $insertados = 0;
    $actualizados = 0;

    if (!$id_requisicion) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Falta el parámetro ID_REQUISICION"
        ]));
        return;
    }

    $respuesta = $database->action(function($database) use (
        &$insertados, &$actualizados,
        $INSTANCIA, $USUARIO, $id_requisicion, $items,
        $INSUMO_CORRECTO, $CANTIDAD_CORRECTA, $PRESENTACION_ADECUADA,
        $FECHA_CADUCIDAD_SOLICITADA, $TRANSPORTE_TEMPERATURA,
        $CONDICIONES_FISICAS, $PEDIDO_COMPLETO_GLOBAL, $FACTURA_CORRESPONDIENTE,
        $OBSERVACIONES_GENERALES_SEGUIMIENTO, $TEMPERATURA_LLEGADA
    ) {

        // Procesar items si existen
        if (!empty($items)) {
            foreach ($items as $it) {
                $id_producto = $it["ID_PRODUCTO"] ?? null;
                $observacion = trim($it["OBSERVACIONES_EMPAQUE"] ?? "");

                $cantidad_recibida = isset($it["CANTIDAD_RECIBIDA"]) ? floatval($it["CANTIDAD_RECIBIDA"]) : null;
                $pedido_completo = $it["PEDIDO_COMPLETO"] ?? null;
                $empaque_estado = $it["EMPAQUE_ESTADO"] ?? null;
                $fecha_adecuada = $it["FECHA_ADECUADA"] ?? null;
                $temperatura_adecuada = $it["TEMPERATURA_ADECUADA"] ?? null;

                if (!$id_producto || !$id_requisicion) continue;

                $existe = $database->has("TBL_LABSIN_REQUISICIONES_ENTRADAS", [
                    "AND" => [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_REQUISICION" => $id_requisicion,
                        "ID_PRODUCTO" => $id_producto,
                        "ARCHIVADO" => 0
                    ]
                ]);

                $data = [
                    "INSUMO_CORRECTO" => $INSUMO_CORRECTO,
                    "CANTIDAD_CORRECTA" => $CANTIDAD_CORRECTA,
                    "PRESENTACION_ADECUADA" => $PRESENTACION_ADECUADA,
                    "FECHA_CADUCIDAD_SOLICITADA" => $FECHA_CADUCIDAD_SOLICITADA,
                    "TRANSPORTE_TEMPERATURA" => $TRANSPORTE_TEMPERATURA,
                    "CONDICIONES_FISICAS" => $CONDICIONES_FISICAS,
                    "PEDIDO_COMPLETO" => $pedido_completo,
                    "FACTURA_CORRESPONDIENTE" => $FACTURA_CORRESPONDIENTE,
                    "OBSERVACIONES" => $observacion,
                    "OBSERVACIONES_GENERALES_SEGUIMIENTO" => $OBSERVACIONES_GENERALES_SEGUIMIENTO,
                    "ENTREGA_PARCIAL" => intval($it["ENTREGA_PARCIAL"] ?? 0),
                    "USUARIO_REVISION" => $USUARIO,
                    "FECHA_REVISION" => date("Y-m-d H:i:s")
                ];

                if ($existe) {
                    $data["USUARIO_ACTUALIZACION"] = $USUARIO;
                    $data["FECHA_ACTUALIZACION"] = date("Y-m-d H:i:s");
                    $database->update("TBL_LABSIN_REQUISICIONES_ENTRADAS", $data, [
                        "AND" => [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_REQUISICION" => $id_requisicion,
                            "ID_PRODUCTO" => $id_producto
                        ]
                    ]);
                    $actualizados++;
                } else {
                    $data = array_merge($data, [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_REQUISICION" => $id_requisicion,
                        "ID_PRODUCTO" => $id_producto,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                        "ARCHIVADO" => 0
                    ]);
                    $database->insert("TBL_LABSIN_REQUISICIONES_ENTRADAS", $data);
                    $insertados++;
                }

                //  Actualizar ítems relacionados
                $update_items = [
                    "CANTIDAD_RECIBIDA" => $cantidad_recibida,
                    "PEDIDO_COMPLETO" => $pedido_completo,
                    "EMPAQUE_ESTADO" => $empaque_estado,
                    "FECHA_ADECUADA" => $fecha_adecuada,
                    "TEMPERATURA_ADECUADA" => $temperatura_adecuada,
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                ];

                $database->update("TBL_LABSIN_REQUISICION_ITEMS", $update_items, [
                    "AND" => [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_REQUISICION" => $id_requisicion,
                        "ID_PRODUCTO" => $id_producto
                    ]
                ]);
            }
        }

        
        $update_requisicion = [
            "ESTADO" => "revisada",
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ];

        if (!is_null($TEMPERATURA_LLEGADA)) {
            $update_requisicion["TEMPERATURA"] = $TEMPERATURA_LLEGADA;
        }

        $database->update("TBL_LABSIN_REQUISICIONES", $update_requisicion, [
            "AND" => [
                "ID_REQUISICION" => $id_requisicion,
                "ID_INSTANCIA" => $INSTANCIA
            ]
        ]);

        return true;
    }, true);

    if ($respuesta) {
        print_r(json_encode([
            "response" => "success",
            "message" => "Revisión completada, temperatura registrada y estado actualizado a 'revisada' ($insertados nuevos, $actualizados actualizados)"
        ]));
    } else {
        print_r(json_encode([
            "response" => "error",
            "message" => "Error al registrar la revisión",
            "mysql_error" => $database->error()[2] ?? null
        ]));
    }
}, $entidad."_requisiciones_revision_entrada");



$router->map('GET', "$entidad/requisiciones/obtener_revision_entrada/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $id_requisicion = isset($_GET["id_requisicion"]) ? intval($_GET["id_requisicion"]) : 0;

    if (!$id_requisicion) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Falta el parámetro ID_REQUISICION"
        ]));
        return;
    }

    //  Obtener entradas de productos
    $entradas = $database->select("TBL_LABSIN_REQUISICIONES_ENTRADAS", [
        "ID_PRODUCTO",
        "INSUMO_CORRECTO",
        "CANTIDAD_CORRECTA",
        "PRESENTACION_ADECUADA",
        "FECHA_CADUCIDAD_SOLICITADA",
        "TRANSPORTE_TEMPERATURA",
        "CONDICIONES_FISICAS",
        "PEDIDO_COMPLETO",
        "FACTURA_CORRESPONDIENTE",
        "OBSERVACIONES",
        "OBSERVACIONES_GENERALES_SEGUIMIENTO",
        "FECHA_REVISION",
        "USUARIO_REVISION"
    ], [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_REQUISICION" => $id_requisicion,
            "ARCHIVADO" => 0,
            "ID_ENTREGA_PARCIAL_GRUPO" => null
        ],
        "ORDER" => ["ID_PRODUCTO" => "ASC"]
    ]);

    
    $requisicion = $database->get("TBL_LABSIN_REQUISICIONES", [
        "TEMPERATURA"
    ], [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_REQUISICION" => $id_requisicion
        ]
    ]);

   
    if ($requisicion && isset($requisicion["TEMPERATURA"])) {
        $temperatura = floatval($requisicion["TEMPERATURA"]);
       
        if (!empty($entradas)) {
            $entradas[0]["TEMPERATURA"] = $temperatura;
        } else {
            $entradas = [["TEMPERATURA" => $temperatura]];
        }
    }

    print_r(json_encode([
        "response" => "success",
        "data" => $entradas
    ]));
}, $entidad."_requisiciones_obtener_revision_entrada");


//registrar parcialidades switches 
$router->map('POST', "$entidad/requisiciones/registrar_parciales/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    $id_requisicion = $data["ID_REQUISICION"] ?? null;
    $items = $data["items"] ?? [];
    $forzar = intval($data["FORZAR_CIERRE_SIN_PARCIALIDAD"] ?? 0);

    if (!$id_requisicion) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Falta el parámetro ID_REQUISICION"
        ]));
        return;
    }

    $insertados = 0;

    $resultado = $database->action(function($database) use (
        &$insertados, $INSTANCIA, $USUARIO, $id_requisicion, $items, $forzar
    ) {

        $database->update("TBL_LABSIN_REQUISICIONES", [
            "FORZAR_CIERRE_SIN_PARCIALIDAD" => $forzar
        ], [
            "ID_REQUISICION" => $id_requisicion,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if ($forzar == 1) {

            foreach ($items as $it) {
                $database->update("TBL_LABSIN_REQUISICIONES_ENTRADAS", [
                    "ENTREGA_PARCIAL" => 0
                ], [
                    "ID_REQUISICION" => $id_requisicion,
                    "ID_PRODUCTO" => intval($it["ID_PRODUCTO"] ?? 0),
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
            }

            $database->update("TBL_LABSIN_REQUISICIONES", [
                "ESTADO" => "revisada",
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ], [
                "ID_REQUISICION" => $id_requisicion,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            return ["error" => false];
        }

        $rondas_previas = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES", [
            "ESTADO"
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_REQUISICION" => $id_requisicion
        ]);

        $max_ronda = 0;

        foreach ($rondas_previas as $r) {
            if (preg_match('/entrega_parcial-(\d+)/', $r["ESTADO"], $m)) {
                $num = intval($m[1]);
                if ($num > $max_ronda) {
                    $max_ronda = $num;
                }
            }
        }

        $nueva_ronda = ($max_ronda == 0) ? 2 : ($max_ronda + 1);


        if ($nueva_ronda > 2) {
            $ronda_anterior = "entrega_parcial-" . ($nueva_ronda - 1);

            $existe_anterior = $database->has("TBL_LABSIN_ENTRADAS_PARCIALES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_REQUISICION" => $id_requisicion,
                "ESTADO" => $ronda_anterior
            ]);

            if (!$existe_anterior) {
                return [
                    "error" => true,
                    "mensaje" => "No es posible registrar la entrega parcial. Falta la ronda anterior."
                ];
            }
        }

        $estado_ronda = "entrega_parcial-" . $nueva_ronda;
        $hay_parciales = false;

        $grupo_generado = null;

        foreach ($items as $it) {

            $parcial = intval($it["ENTREGA_PARCIAL"] ?? 0);
            $solicitada = floatval($it["CANTIDAD_SOLICITADA"] ?? 0);
            $recibida = floatval($it["CANTIDAD_RECIBIDA"] ?? 0);
            $id_producto = intval($it["ID_PRODUCTO"] ?? 0);

            if ($parcial != 1) continue;
            if ($recibida >= $solicitada) continue;

            $faltante = $solicitada - $recibida;
            $hay_parciales = true;

            if ($grupo_generado === null) {
                $database->insert("TBL_LABSIN_ENTRADAS_PARCIALES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_REQUISICION" => $id_requisicion,
                    "ID_PRODUCTO" => $id_producto,
                    "CANTIDAD_FALTANTE" => $faltante,
                    "CANTIDAD_RECIBIDA" => 0,
                    "ESTADO" => $estado_ronda,
                    "ID_ENTREGA_PARCIAL_GRUPO" => null,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date("Y-m-d H:i:s"),
                    "ARCHIVADO" => 0
                ]);

                $grupo_generado = $database->id();

                $database->update("TBL_LABSIN_ENTRADAS_PARCIALES", [
                    "ID_ENTREGA_PARCIAL_GRUPO" => $grupo_generado
                ], [
                    "ID_ENTRADA_PARCIAL" => $grupo_generado
                ]);

            } else {

                $database->insert("TBL_LABSIN_ENTRADAS_PARCIALES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_REQUISICION" => $id_requisicion,
                    "ID_PRODUCTO" => $id_producto,
                    "CANTIDAD_FALTANTE" => $faltante,
                    "CANTIDAD_RECIBIDA" => 0,
                    "ESTADO" => $estado_ronda,
                    "ID_ENTREGA_PARCIAL_GRUPO" => $grupo_generado,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date("Y-m-d H:i:s"),
                    "ARCHIVADO" => 0
                ]);
            }

            $database->update("TBL_LABSIN_REQUISICIONES_ENTRADAS", [
                "ENTREGA_PARCIAL" => 1
            ], [
                "ID_REQUISICION" => $id_requisicion,
                "ID_PRODUCTO" => $id_producto,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            $insertados++;
        }

        $nuevo_estado = $hay_parciales ? "entrega_parcial" : "revisada";

        $database->update("TBL_LABSIN_REQUISICIONES", [
            "ESTADO" => $nuevo_estado,
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "ID_REQUISICION" => $id_requisicion,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        return ["error" => false];
    });

    if (is_array($resultado) && $resultado["error"] === true) {
        print_r(json_encode([
            "response" => "error",
            "message" => $resultado["mensaje"]
        ]));
        return;
    }

    print_r(json_encode([
        "response" => "success",
        "message" => "Parciales registrados correctamente ($insertados productos faltantes)"
    ]));
}, $entidad."_requisiciones_registrar_parciales");



//aqui empieza el flujo de revisar una requiscion con productos en parcialidades

$router->map('GET', "$entidad/requisiciones/obtener_requisiciones_entradas_faltantes/", function(){
    global $database, $INSTANCIA;

    $busqueda = $_GET['busqueda'] ?? '';
    $fecha_desde = $_GET['fecha_desde'] ?? '';
    $fecha_hasta = $_GET['fecha_hasta'] ?? '';
    $proveedor = $_GET['proveedor'] ?? '';

    $where = [
        "TBL_LABSIN_REQUISICIONES.ID_INSTANCIA" => $INSTANCIA,
        "TBL_LABSIN_REQUISICIONES.ARCHIVADO" => 0,
        "TBL_LABSIN_REQUISICIONES.ESTADO" => "entrega_parcial"
    ];

    if($fecha_desde) $where[">=TBL_LABSIN_REQUISICIONES.FECHA_REQUERIDA"] = $fecha_desde;
    if($fecha_hasta) $where["<=TBL_LABSIN_REQUISICIONES.FECHA_REQUERIDA"] = $fecha_hasta;
    if($proveedor) $where["TBL_LABSIN_REQUISICIONES.ID_PROVEEDOR"] = $proveedor;

    if($busqueda) {
        $where["OR"] = [
            "TBL_LABSIN_REQUISICIONES.FOLIO_UNICO[~]" => $busqueda,
            "TBL_LABSIN_REQUISICIONES.FECHA_REQUERIDA[~]" => $busqueda,
            "TBL_LABSIN_REQUISICIONES.DEPARTAMENTO[~]" => $busqueda,
            "TBL_LABSIN_REQUISICIONES.PRIORIDAD[~]" => $busqueda,
            "TBL_LABSIN_REQUISICIONES.ESTADO[~]" => $busqueda,
            "TBL_SUPERADMIN_USUARIOS.NOMBRE[~]" => $busqueda,
            "TBL_LABSIN_PROVEEDORES.NOMBRE[~]" => $busqueda
        ];
    }

    $requisiciones = $database->select(
        "TBL_LABSIN_REQUISICIONES",
        [
            "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
            "[>]TBL_LABSIN_PROVEEDORES" => ["ID_PROVEEDOR" => "ID_PROVEEDOR"]
        ],
        [
            "TBL_LABSIN_REQUISICIONES.ID_REQUISICION",
            "TBL_LABSIN_REQUISICIONES.FOLIO_UNICO(FOLIO)",
            "TBL_LABSIN_REQUISICIONES.FECHA_REQUERIDA(Fecha)",
            "TBL_LABSIN_REQUISICIONES.FECHA_CREACION(FechaCreacion)",
            "TBL_LABSIN_REQUISICIONES.FECHA_COMPROMETIDA_PROVEEDOR(FechaComprometidaProveedor)",
            "TBL_SUPERADMIN_USUARIOS.NOMBRE(SOLICITANTE)",
            "TBL_LABSIN_PROVEEDORES.NOMBRE(PROVEEDOR)",
            "TBL_LABSIN_REQUISICIONES.ID_PROVEEDOR(ID_PROVEEDOR)",
            "TBL_LABSIN_REQUISICIONES.DEPARTAMENTO",
            "TBL_LABSIN_REQUISICIONES.PRIORIDAD",
            "TBL_LABSIN_REQUISICIONES.ESTADO",
            "TBL_LABSIN_REQUISICIONES.OBSERVACIONES",
            "TBL_LABSIN_REQUISICIONES.TEMPERATURA"
        ],
        array_merge($where, ["ORDER" => ["TBL_LABSIN_REQUISICIONES.ID_REQUISICION" => "DESC"]])
    );

    foreach ($requisiciones as &$req) {

        $rondas = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES", [
            "ESTADO"
        ], [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_REQUISICION" => $req["ID_REQUISICION"]
            ]
        ]);

        $max_ronda = null;

        foreach ($rondas as $r) {
            if (preg_match('/entrega_parcial-(\d+)/', $r["ESTADO"], $m)) {
                $num = intval($m[1]);
                if ($max_ronda === null || $num > $max_ronda) {
                    $max_ronda = $num;
                }
            }
        }

        if ($max_ronda !== null) {
            $req["RONDA_ACTIVA"] = "entrega_parcial-" . $max_ronda;
        } else {
            $req["RONDA_ACTIVA"] = null;
        }
    }

    print_r(json_encode([
        "response" => "success",
        "data" => $requisiciones
    ]));

}, $entidad."_requisiciones_obtener_requisiciones_entradas_faltantes");


$router->map('GET', "$entidad/requisiciones/obtener_ronda_parcial_activa/", function() {
    global $database, $INSTANCIA;

    $id_requisicion = isset($_GET["id_requisicion"]) ? intval($_GET["id_requisicion"]) : 0;

    if (!$id_requisicion) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Falta el parámetro ID_REQUISICION"
        ]));
        return;
    }

    // Buscar todas las rondas
    $rondas = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES", [
        "ESTADO"
    ], [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_REQUISICION" => $id_requisicion
        ]
    ]);

    $max_ronda = null;

    foreach ($rondas as $r) {
        if (preg_match('/entrega_parcial-(\d+)/', $r["ESTADO"], $m)) {
            $num = intval($m[1]);
            if ($max_ronda === null || $num > $max_ronda) {
                $max_ronda = $num;
            }
        }
    }

    if ($max_ronda === null) {
        print_r(json_encode([
            "response" => "success",
            "data" => null
        ]));
        return;
    }

    print_r(json_encode([
        "response" => "success",
        "data" => "entrega_parcial-" . $max_ronda
    ]));
});

$router->map('GET', "$entidad/requisiciones/obtener_items_parciales/", function() {
    global $database, $INSTANCIA;

    $id_requisicion = isset($_GET["id_requisicion"]) ? intval($_GET["id_requisicion"]) : 0;
    $ronda = $_GET["ronda"] ?? null;

    if (!$id_requisicion || !$ronda) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Faltan parámetros: ID_REQUISICION o ronda"
        ]));
        return;
    }

    // Obtener entradas parciales por ronda
        $items = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES", [
            "ID_ENTRADA_PARCIAL",
            "ID_PRODUCTO",
            "CANTIDAD_FALTANTE",
            "CANTIDAD_RECIBIDA",
            "PEDIDO_COMPLETO",
            "EMPAQUE_ESTADO",
            "FECHA_ADECUADA",
            "TEMPERATURA_ADECUADA",
            "ESTADO"
        ], [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_REQUISICION" => $id_requisicion,
                "ESTADO" => $ronda
            ]
        ]);


    if (!$items) {
        print_r(json_encode([
            "response" => "success",
            "data" => []
        ]));
        return;
    }

    // Obtener información del producto
    foreach ($items as &$it) {

        $producto = $database->get("TBL_LABSIN_PRODUCTOS", [
            "SKU",
            "NOMBRE"
        ], [
            "ID_PRODUCTO" => $it["ID_PRODUCTO"]
        ]);

        $it["SKU"] = $producto["SKU"] ?? "";
        $it["NOMBRE"] = $producto["NOMBRE"] ?? "";

        // Conversiones para el modal
       $it["CANTIDAD_SOLICITADA"] = floatval($it["CANTIDAD_FALTANTE"]);
       $it["CANTIDAD_RECIBIDA"] = floatval($it["CANTIDAD_RECIBIDA"]);
       $it["PEDIDO_COMPLETO"] = $it["PEDIDO_COMPLETO"] ?? "N";
       $it["EMPAQUE_ESTADO"] = $it["EMPAQUE_ESTADO"] ?? "";
       $it["FECHA_ADECUADA"] = $it["FECHA_ADECUADA"] ?? "";
       $it["TEMPERATURA_ADECUADA"] = $it["TEMPERATURA_ADECUADA"] ?? "";
       $it["OBSERVACIONES_EMPAQUE"] = $it["OBSERVACIONES_EMPAQUE"] ?? "";
       $it["ENTREGA_PARCIAL"] = 1;

    }

    print_r(json_encode([
        "response" => "success",
        "data" => $items
    ]));
});

//segundo tiempo
$router->map('POST', "$entidad/requisiciones/revision_entrada_parcial/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $entrada = json_decode($json, true);

    $id_requisicion = $entrada["ID_REQUISICION"] ?? null;
    $items = $entrada["items"] ?? [];

    $INSUMO_CORRECTO = $entrada["INSUMO_CORRECTO"] ?? null;
    $CANTIDAD_CORRECTA = $entrada["CANTIDAD_CORRECTA"] ?? null;
    $PRESENTACION_ADECUADA = $entrada["PRESENTACION_ADECUADA"] ?? null;
    $FECHA_CADUCIDAD_SOLICITADA = $entrada["FECHA_CADUCIDAD_SOLICITADA"] ?? null;
    $TRANSPORTE_TEMPERATURA = $entrada["TRANSPORTE_TEMPERATURA"] ?? null;
    $CONDICIONES_FISICAS = $entrada["CONDICIONES_FISICAS"] ?? null;
    $FACTURA_CORRESPONDIENTE = $entrada["FACTURA_CORRESPONDIENTE"] ?? null;
    $OBSERVACIONES_GENERALES_SEGUIMIENTO = trim($entrada["OBSERVACIONES_GENERALES_SEGUIMIENTO"] ?? "");
    $TEMPERATURA_LLEGADA = isset($entrada["TEMPERATURA_LLEGADA"])
        ? floatval($entrada["TEMPERATURA_LLEGADA"])
        : null;

    if (!$id_requisicion) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Falta el parámetro ID_REQUISICION"
        ]));
        return;
    }

    $revisiones_insertadas = 0;
    $parciales_insertados = 0;

    $respuesta = $database->action(function($database) use (
        $INSTANCIA,
        $USUARIO,
        $id_requisicion,
        $items,
        $INSUMO_CORRECTO,
        $CANTIDAD_CORRECTA,
        $PRESENTACION_ADECUADA,
        $FECHA_CADUCIDAD_SOLICITADA,
        $TRANSPORTE_TEMPERATURA,
        $CONDICIONES_FISICAS,
        $FACTURA_CORRESPONDIENTE,
        $OBSERVACIONES_GENERALES_SEGUIMIENTO,
        $TEMPERATURA_LLEGADA,
        &$revisiones_insertadas,
        &$parciales_insertados
    ) {

        // Grupos por nueva ronda (estado_siguiente)
        $grupos_nueva_ronda = [];

        foreach ($items as $it) {
            $id_producto = $it["ID_PRODUCTO"] ?? null;
            $id_entrada_parcial_base = isset($it["ID_ENTRADA_PARCIAL"]) ? intval($it["ID_ENTRADA_PARCIAL"]) : 0;

            if (!$id_producto || !$id_requisicion || !$id_entrada_parcial_base) {
                continue;
            }

            $cantidad_recibida = isset($it["CANTIDAD_RECIBIDA"]) ? floatval($it["CANTIDAD_RECIBIDA"]) : 0;
            $pedido_completo = $it["PEDIDO_COMPLETO"] ?? null;
            $empaque_estado = $it["EMPAQUE_ESTADO"] ?? null;
            $fecha_adecuada = $it["FECHA_ADECUADA"] ?? null;
            $temperatura_adecuada = $it["TEMPERATURA_ADECUADA"] ?? null;
            $observacion_empaque = trim($it["OBSERVACIONES_EMPAQUE"] ?? "");
            $entrega_parcial_flag = intval($it["ENTREGA_PARCIAL"] ?? 0);

            $entrada_parcial_base = $database->get("TBL_LABSIN_ENTRADAS_PARCIALES", [
                "CANTIDAD_FALTANTE",
                "ESTADO",
                "ID_ENTREGA_PARCIAL_GRUPO"
            ], [
                "AND" => [
                    "ID_ENTRADA_PARCIAL" => $id_entrada_parcial_base,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            ]);

            if (!$entrada_parcial_base) {
                continue;
            }

            $cantidad_faltante_actual = floatval($entrada_parcial_base["CANTIDAD_FALTANTE"]);
            $estado_actual = $entrada_parcial_base["ESTADO"];
            $grupo_parcial_actual = $entrada_parcial_base["ID_ENTREGA_PARCIAL_GRUPO"];

            // Actualizar la entrada parcial actual (ronda actual)
            $database->update("TBL_LABSIN_ENTRADAS_PARCIALES", [
                "CANTIDAD_RECIBIDA" => $cantidad_recibida,
                "PEDIDO_COMPLETO" => $pedido_completo,
                "EMPAQUE_ESTADO" => $empaque_estado,
                "FECHA_ADECUADA" => $fecha_adecuada,
                "TEMPERATURA_ADECUADA" => $temperatura_adecuada,
                "TEMPERATURA" => $TEMPERATURA_LLEGADA,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ], [
                "AND" => [
                    "ID_ENTRADA_PARCIAL" => $id_entrada_parcial_base,
                    "ID_INSTANCIA" => $INSTANCIA
                ]
            ]);

            $nuevo_faltante = $cantidad_faltante_actual - $cantidad_recibida;

            // Si sigue habiendo faltante, se crea una nueva ronda con un nuevo grupo
            if ($nuevo_faltante > 0) {
                if (preg_match('/^(.+?)-(\d+)$/', $estado_actual, $m)) {
                    $base = $m[1];
                    $num = intval($m[2]) + 1;
                    $estado_siguiente = $base . "-" . $num;
                } else {
                    $estado_siguiente = $estado_actual;
                }

                if (!isset($grupos_nueva_ronda[$estado_siguiente])) {
                    // Primer producto de la nueva ronda: crear el grupo
                    $database->insert("TBL_LABSIN_ENTRADAS_PARCIALES", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_REQUISICION" => $id_requisicion,
                        "ID_PRODUCTO" => $id_producto,
                        "CANTIDAD_FALTANTE" => $nuevo_faltante,
                        "CANTIDAD_RECIBIDA" => 0,
                        "PEDIDO_COMPLETO" => null,
                        "EMPAQUE_ESTADO" => null,
                        "FECHA_ADECUADA" => null,
                        "TEMPERATURA_ADECUADA" => null,
                        "ESTADO" => $estado_siguiente,
                        "ID_ENTREGA_PARCIAL_GRUPO" => null,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                        "ARCHIVADO" => 0
                    ]);

                    $nuevo_grupo = $database->id();

                    // Actualizar el propio registro con su grupo
                    $database->update("TBL_LABSIN_ENTRADAS_PARCIALES", [
                        "ID_ENTREGA_PARCIAL_GRUPO" => $nuevo_grupo
                    ], [
                        "ID_ENTRADA_PARCIAL" => $nuevo_grupo
                    ]);

                    $grupos_nueva_ronda[$estado_siguiente] = $nuevo_grupo;
                } else {
                    // Siguientes productos de la misma ronda usan el mismo grupo
                    $nuevo_grupo = $grupos_nueva_ronda[$estado_siguiente];

                    $database->insert("TBL_LABSIN_ENTRADAS_PARCIALES", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_REQUISICION" => $id_requisicion,
                        "ID_PRODUCTO" => $id_producto,
                        "CANTIDAD_FALTANTE" => $nuevo_faltante,
                        "CANTIDAD_RECIBIDA" => 0,
                        "PEDIDO_COMPLETO" => null,
                        "EMPAQUE_ESTADO" => null,
                        "FECHA_ADECUADA" => null,
                        "TEMPERATURA_ADECUADA" => null,
                        "ESTADO" => $estado_siguiente,
                        "ID_ENTREGA_PARCIAL_GRUPO" => $nuevo_grupo,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                        "ARCHIVADO" => 0
                    ]);
                }

                $parciales_insertados++;
            }

            // Registro de revisión para la ronda actual
            $data_revision = [
                "ID_ENTRADA_PARCIAL" => $id_entrada_parcial_base,
                "ID_ENTREGA_PARCIAL_GRUPO" => $grupo_parcial_actual,
                "INSUMO_CORRECTO" => $INSUMO_CORRECTO,
                "CANTIDAD_CORRECTA" => $CANTIDAD_CORRECTA,
                "PRESENTACION_ADECUADA" => $PRESENTACION_ADECUADA,
                "FECHA_CADUCIDAD_SOLICITADA" => $FECHA_CADUCIDAD_SOLICITADA,
                "TRANSPORTE_TEMPERATURA" => $TRANSPORTE_TEMPERATURA,
                "CONDICIONES_FISICAS" => $CONDICIONES_FISICAS,
                "PEDIDO_COMPLETO" => $pedido_completo,
                "FACTURA_CORRESPONDIENTE" => $FACTURA_CORRESPONDIENTE,
                "OBSERVACIONES" => $observacion_empaque,
                "OBSERVACIONES_GENERALES_SEGUIMIENTO" => $OBSERVACIONES_GENERALES_SEGUIMIENTO,
                "ENTREGA_PARCIAL" => $entrega_parcial_flag,
                "USUARIO_REVISION" => $USUARIO,
                "FECHA_REVISION" => date("Y-m-d H:i:s"),
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_REQUISICION" => $id_requisicion,
                "ID_PRODUCTO" => $id_producto,
                "USUARIO_CREACION" => $USUARIO,
                "FECHA_CREACION" => date("Y-m-d H:i:s"),
                "ARCHIVADO" => 0
            ];

            $database->insert("TBL_LABSIN_REQUISICIONES_ENTRADAS", $data_revision);
            $revisiones_insertadas++;
        }

        $update_requisicion = [
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ];


        return true;
    }, true);

    if ($respuesta) {
        print_r(json_encode([
            "response" => "success",
            "message" => "Revisión parcial registrada correctamente",
            "detalles" => [
                "revisiones_insertadas" => $revisiones_insertadas,
                "parciales_insertados" => $parciales_insertados
            ]
        ]));
    } else {
        print_r(json_encode([
            "response" => "error",
            "message" => "Error al registrar la revisión parcial",
            "mysql_error" => $database->error()[2] ?? null
        ]));
    }
}, $entidad . "_requisiciones_revision_entrada_parcial");

//aqui empieza para obtener la informacion por parcialidad 
// obtener revisiones parciales
$router->map('GET', "$entidad/requisiciones/obtener_revisiones_parciales/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_requisicion = $_GET["id_requisicion"] ?? null;

    $rondas = [];
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_requisicion, &$rondas)
    {
        if (!$id_requisicion) {
            $codigo_error = "PARAMETRO_FALTANTE";
            $mensaje_error = "Falta el parámetro id_requisicion";
            $tipo_error = "PARAMETRO";
            return false;
        }

        // obtener los grupos de rondas parciales
        $grupos = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES", [
            "ID_ENTREGA_PARCIAL_GRUPO"
        ], [
            "ID_REQUISICION" => $id_requisicion,
            "ARCHIVADO" => 0,
            "GROUP" => "ID_ENTREGA_PARCIAL_GRUPO",
            "ORDER" => ["ID_ENTREGA_PARCIAL_GRUPO" => "ASC"]
        ]);

        $error_info = $database->error();
        if($error_info[2]) {
            $codigo_error = "BD-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach ($grupos as $index => $g) {

            $grupo = $g["ID_ENTREGA_PARCIAL_GRUPO"];

            // obtener productos de la ronda
            $productos = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES", [
                "ID_ENTRADA_PARCIAL",
                "ID_PRODUCTO",
                "CANTIDAD_FALTANTE",
                "CANTIDAD_RECIBIDA",
                "PEDIDO_COMPLETO",
                "EMPAQUE_ESTADO",
                "FECHA_ADECUADA",
                "TEMPERATURA_ADECUADA",
                "TEMPERATURA",
                "ESTADO"
            ], [
                "ID_REQUISICION" => $id_requisicion,
                "ID_ENTREGA_PARCIAL_GRUPO" => $grupo,
                "ARCHIVADO" => 0
            ]);

            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BD-000002 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            // enriquecer datos
            foreach ($productos as $key => $p) {

                // obtener nombre y sku
                $prod_det = $database->get("TBL_LABSIN_PRODUCTOS", [
                    "NOMBRE",
                    "SKU"
                ], [
                    "ID_PRODUCTO" => $p["ID_PRODUCTO"]
                ]);

                $productos[$key]["NOMBRE"] = $prod_det["NOMBRE"] ?? "";
                $productos[$key]["SKU"] = $prod_det["SKU"] ?? "";

                // observaciones
                $obs = $database->get("TBL_LABSIN_REQUISICIONES_ENTRADAS", [
                    "OBSERVACIONES"
                ], [
                    "ID_ENTRADA_PARCIAL" => $p["ID_ENTRADA_PARCIAL"],
                    "ID_PRODUCTO" => $p["ID_PRODUCTO"],
                    "ID_REQUISICION" => $id_requisicion
                ]);

                $productos[$key]["OBSERVACIONES"] = $obs["OBSERVACIONES"] ?? "";
            }

            $rondas[] = [
                "ronda" => $index + 1,
                "grupo" => $grupo,
                "productos" => $productos
            ];
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido las revisiones parciales correctamente",
            "data" => $rondas
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "GET::/requisiciones/obtener_revisiones_parciales/",
                "UBICACION_ARCHIVO" => "nombre_archivo.php",
                "USUARIO_INCIDENCIA" => $USUARIO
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

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador y facilite el número de seguimiento: </u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_requisiciones_obtener_revisiones_parciales");

// obtener seguimientos parciales
$router->map('GET', "$entidad/requisiciones/obtener_seguimientos_parciales/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_requisicion = $_GET["id_requisicion"] ?? null;
    $respuesta_data = [];

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, $id_requisicion, &$respuesta_data)
    {
        if (!$id_requisicion) {
            $codigo_error = "PARAMETRO_FALTANTE";
            $mensaje_error = "Falta el parámetro id_requisicion";
            $tipo_error = "PARAMETRO";
            return false;
        }

        // obtener los grupos de rondas parciales
        $grupos = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES", [
            "ID_ENTREGA_PARCIAL_GRUPO"
        ], [
            "ID_REQUISICION" => $id_requisicion,
            "ARCHIVADO" => 0,
            "GROUP" => "ID_ENTREGA_PARCIAL_GRUPO",
            "ORDER" => ["ID_ENTREGA_PARCIAL_GRUPO" => "ASC"]
        ]);

        $error = $database->error();
        if ($error[2]) {
            $codigo_error = "BD-001 | ".$error[1];
            $mensaje_error = $error[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach ($grupos as $index => $g) {

            $grupo = $g["ID_ENTREGA_PARCIAL_GRUPO"];

            // obtener seguimiento general de esa ronda
            $seguimiento = $database->get("TBL_LABSIN_REQUISICIONES_ENTRADAS", [
                "INSUMO_CORRECTO",
                "CANTIDAD_CORRECTA",
                "PRESENTACION_ADECUADA",
                "TRANSPORTE_TEMPERATURA",
                "CONDICIONES_FISICAS",
                "PEDIDO_COMPLETO",
                "OBSERVACIONES_GENERALES_SEGUIMIENTO",
                "FECHA_REVISION",
                "USUARIO_REVISION"
            ], [
                "ID_REQUISICION" => $id_requisicion,
                "ID_ENTREGA_PARCIAL_GRUPO" => $grupo
            ]);

            // obtener temperatura desde la tabla parcial
            $temp = $database->get("TBL_LABSIN_ENTRADAS_PARCIALES", [
                "TEMPERATURA"
            ], [
                "ID_REQUISICION" => $id_requisicion,
                "ID_ENTREGA_PARCIAL_GRUPO" => $grupo,
                "ORDER" => ["ID_ENTRADA_PARCIAL" => "ASC"]
            ]);

            $respuesta_data[] = [
                "ronda" => $index + 1,
                "grupo" => $grupo,
                "seguimiento" => [
                    "TEMPERATURA" => $temp["TEMPERATURA"] ?? null,
                    "INSUMO_CORRECTO" => $seguimiento["INSUMO_CORRECTO"] ?? "",
                    "CANTIDAD_CORRECTA" => $seguimiento["CANTIDAD_CORRECTA"] ?? "",
                    "PRESENTACION_ADECUADA" => $seguimiento["PRESENTACION_ADECUADA"] ?? "",
                    "TRANSPORTE_TEMPERATURA" => $seguimiento["TRANSPORTE_TEMPERATURA"] ?? "",
                    "CONDICIONES_FISICAS" => $seguimiento["CONDICIONES_FISICAS"] ?? "",
                    "PEDIDO_COMPLETO" => $seguimiento["PEDIDO_COMPLETO"] ?? "",
                    "OBSERVACIONES_GENERALES_SEGUIMIENTO" => $seguimiento["OBSERVACIONES_GENERALES_SEGUIMIENTO"] ?? "",
                    "FECHA_REVISION" => $seguimiento["FECHA_REVISION"] ?? "",
                    "USUARIO_REVISION" => $seguimiento["USUARIO_REVISION"] ?? ""
                ]
            ];
        }

        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Datos obtenidos",
            "message" => "Seguimientos parciales obtenidos correctamente",
            "data" => $respuesta_data
        ];
    } else {

        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "TIPO" => $tipo_error,
            "CODIGO" => $codigo_error,
            "DESCRIPCION" => $mensaje_error,
            "RUTA_SERVICIO" => "GET::/requisiciones/obtener_seguimientos_parciales/",
            "UBICACION_ARCHIVO" => "nombre_archivo.php",
            "USUARIO_INCIDENCIA" => $USUARIO
        ]);

        $id_error = $database->id();

        $response = [
            "response" => "error",
            "title" => "Error al obtener datos",
            "message" => "Ocurrió un error. Número de seguimiento: <b>".$id_error."</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad."_requisiciones_obtener_seguimientos_parciales");

//flujo de entradas lote validacion principales 
$router->map('POST', "$entidad/lotes/verificar_o_crear/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $codigo_lote = isset($insert_objeto["CODIGO_LOTE"]) ? trim($insert_objeto["CODIGO_LOTE"]) : "";
    $id_requisicion = isset($insert_objeto["ID_REQUISICION"]) ? intval($insert_objeto["ID_REQUISICION"]) : null;

    if ($codigo_lote === "") {
        $response = [
            "response" => "error",
            "message" => "El código de lote es obligatorio."
        ];
        print_r(json_encode($response));
        return;
    }

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, $codigo_lote, $id_requisicion) {

        $lote_existente = $database->get("TBL_LABSIN_LOTES", [
            "ID"
        ], [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "CODIGO_LOTE" => $codigo_lote,
                "ARCHIVADO" => 0
            ]
        ]);

        if ($lote_existente && isset($lote_existente["ID"])) {
            $id_lote = intval($lote_existente["ID"]);
            return [
                "tipo" => "existente",
                "ID_LOTE" => $id_lote
            ];
        }

        $database->insert("TBL_LABSIN_LOTES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "CODIGO_LOTE" => $codigo_lote,
            "FECHA_CADUCIDAD" => null,
            "TEMPERATURA_RECEPCION" => null,
            "FECHA_INGRESO" => date("Y-m-d H:i:s"),
            "REQUISICION_ID" => $id_requisicion ?: null,
            "USUARIO_CREACION" => $USUARIO,
            "FECHA_CREACION" => date("Y-m-d H:i:s"),
            "ARCHIVADO" => 0
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-LOTE-INS | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_lote = $database->id();

        return [
            "tipo" => "nuevo",
            "ID_LOTE" => $id_lote
        ];
    }, true);

    if ($respuesta && !$mensaje_error && is_array($respuesta)) {
        $response = [
            "response" => "success",
            "ID_LOTE" => $respuesta["ID_LOTE"],
            "tipo" => $respuesta["tipo"]
        ];
    } else {
        if ($mensaje_error) {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "POST::/lotes/verificar_o_crear/",
                "UBICACION_ARCHIVO" => "inventario.php",
                "USUARIO_INCIDENCIA" => $USUARIO
            ]);

            $id_error = $database->id();

            $response = [
                "response" => "error",
                "message" => "No se pudo verificar o crear el lote. Número de seguimiento: " . $id_error
            ];
        } else {
            $response = [
                "response" => "error",
                "message" => "No se pudo verificar o crear el lote."
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_lotes_verificar_o_crear");

//empieza entradas a parciales 

/*
 * endpoint: GET /labsin/entradas_parciales/obtener_estados_parciales/
 * output:  lista de parcialidades activas agrupadas por grupo
*/

$router->map('GET', "$entidad/entradas_parciales/obtener_estados_parciales/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $parciales = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, &$parciales, $INSTANCIA)
    {
        $parciales = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES", [
                                            "ID_ENTREGA_PARCIAL_GRUPO",
                                            "ID_REQUISICION",
                                            "ESTADO"
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0,
                                            "estado_2" => null,
                                            "GROUP" => [
                                                "ID_ENTREGA_PARCIAL_GRUPO",
                                                "ID_REQUISICION",
                                                "ESTADO"
                                            ]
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
                        "message" => "Parcialidades obtenidas",
                        "data" => $parciales
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/entradas_parciales/obtener_estados_parciales/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
                            "title" => "No se pudo obtener la información",
                            "message" => "No se pudo obtener la información<br><br><b>Facilite el número de seguimiento: <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo obtener la información",
                            "message" => "CODIGO: <b>".$codigo_error."</b><br>Mensaje: <b>".$mensaje_error."</b>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_entradas_parciales_obtener_estados_parciales");

$router->map('POST', "$entidad/inventario/registrar_entrada_parcial/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $other_returns = [];

    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);

    $items = $insert_objeto["items"] ?? [];
    $id_requisicion = $insert_objeto["ID_REQUISICION"] ?? null;
    $id_parcial_grupo = $insert_objeto["ID_ENTREGA_PARCIAL_GRUPO"] ?? null;
    $temperatura = isset($insert_objeto["TEMPERATURA"]) ? floatval($insert_objeto["TEMPERATURA"]) : null;

    if (empty($items) || !$id_parcial_grupo) {
        $codigo_error = "ERR-PARCIAL-001";
        $mensaje_error = "No se enviaron productos o falta ID_ENTREGA_PARCIAL_GRUPO.";
        $tipo_error = "VALIDACIÓN DE PARÁMETROS";
    }

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$other_returns, $INSTANCIA, $USUARIO, $items, $id_requisicion, $id_parcial_grupo, $temperatura) {

        foreach ($items as $it) {

            $id_producto = intval($it["ID_PRODUCTO"]);

            $entradas = [];
            if (isset($it["ENTRADAS"]) && is_array($it["ENTRADAS"]) && count($it["ENTRADAS"]) > 0) {
                $entradas = $it["ENTRADAS"];
            } else {
                $entradas[] = $it;
            }

            $cantidad_total_item = 0;

            foreach ($entradas as $entrada) {
                $id_lote = isset($entrada["ID_LOTE"]) ? intval($entrada["ID_LOTE"]) : 0;
                $id_almacen = isset($entrada["ID_ALMACEN"]) ? intval($entrada["ID_ALMACEN"]) : 0;
                $cantidad = isset($entrada["CANTIDAD_RECIBIDA"]) ? floatval($entrada["CANTIDAD_RECIBIDA"]) : 0;
                $fecha_caducidad = isset($entrada["FECHA_CADUCIDAD"]) ? $entrada["FECHA_CADUCIDAD"] : null;

                if ($cantidad <= 0) {
                    continue;
                }

                $cantidad_total_item += $cantidad;

                $registro_existente = $database->get("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO", [
                    "ID",
                    "EXISTENCIAS"
                ], [
                    "AND" => [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO" => $id_producto,
                        "ID_LOTE" => $id_lote,
                        "ID_ALMACEN" => $id_almacen,
                        "ARCHIVADO" => 0
                    ]
                ]);

                $existencias_antes = $registro_existente ? floatval($registro_existente["EXISTENCIAS"]) : 0;
                $existencias_despues = $existencias_antes + $cantidad;

                $database->insert("TBL_LABSIN_INVENTARIO_BITACORA", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO_MOVIMIENTO" => "entrada_parcial",
                    "ID_PRODUCTO" => $id_producto,
                    "ID_ALMACEN" => $id_almacen,
                    "ID_LOTE" => $id_lote,
                    "CANTIDAD" => $cantidad,
                    "EXISTENCIAS_ANTES" => $existencias_antes,
                    "EXISTENCIAS_DESPUES" => $existencias_despues,
                    "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s"),
                    "OBSERVACIONES" => "",
                    "USUARIO_MOVIMIENTO" => $USUARIO,
                    "USUARIO_CREACION" => $USUARIO,
                    "FECHA_CREACION" => date("Y-m-d H:i:s"),
                    "ARCHIVADO" => 0
                ]);

                if ($registro_existente) {
                    $database->update("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO", [
                        "EXISTENCIAS" => $existencias_despues,
                        "FECHA_CADUCIDAD" => $fecha_caducidad,
                        "USUARIO_ACTUALIZACION" => $USUARIO,
                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                    ], [
                        "ID" => $registro_existente["ID"]
                    ]);
                } else {
                    $database->insert("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_PRODUCTO" => $id_producto,
                        "ID_LOTE" => $id_lote,
                        "ID_ALMACEN" => $id_almacen,
                        "EXISTENCIAS" => $cantidad,
                        "FECHA_CADUCIDAD" => $fecha_caducidad,
                        "USUARIO_CREACION" => $USUARIO,
                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                        "ARCHIVADO" => 0
                    ]);
                }
            }

            if ($cantidad_total_item > 0) {
                $database->update("TBL_LABSIN_ENTRADAS_PARCIALES", [
                    "CANTIDAD_RECIBIDA" => $cantidad_total_item,
                    "estado_2" => "recibido",
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                ], [
                    "ID_ENTREGA_PARCIAL_GRUPO" => $id_parcial_grupo,
                    "ID_PRODUCTO" => $id_producto,
                    "ID_INSTANCIA" => $INSTANCIA
                ]);
            }
        }

        if ($temperatura !== null) {
            $database->update("TBL_LABSIN_REQUISICIONES", [
                "TEMPERATURA" => $temperatura,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ], [
                "ID_REQUISICION" => $id_requisicion,
                "ID_INSTANCIA" => $INSTANCIA
            ]);
        }

        $other_returns["inserted"] = count($items);
        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Parcial registrada",
            "message" => "Los productos de la parcial fueron registrados y el parcial pasó a estado 'recibido'.",
            "data" => $other_returns
        ];
    } else {
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
            "ID_INSTANCIA" => $INSTANCIA,
            "TIPO" => $tipo_error,
            "CODIGO" => $codigo_error,
            "DESCRIPCION" => $mensaje_error,
            "RUTA_SERVICIO" => "POST::/inventario/registrar_entrada_parcial/",
            "UBICACION_ARCHIVO" => "inventario.php",
            "USUARIO_INCIDENCIA" => $USUARIO
        ]);

        $id_error = $database->id();

        $response = [
            "response" => "error",
            "title" => "No se pudo guardar la información",
            "message" => "Contacte a su administrador con el número de seguimiento: <b>".$id_error."</b>"
        ];
    }

    print_r(json_encode($response));
}, $entidad."_inventario_registrar_entrada_parcial");

//Obtener las fechas de caducidad por lote
$router->map('GET', "$entidad/lotes/obtener_fecha_caducidad/", function() {
    global $database, $INSTANCIA;

    $id_producto = isset($_GET["ID_PRODUCTO"]) ? intval($_GET["ID_PRODUCTO"]) : 0;
    $codigo_lote = isset($_GET["CODIGO_LOTE"]) ? trim($_GET["CODIGO_LOTE"]) : "";

    if ($id_producto <= 0 || $codigo_lote === "") {
        print_r(json_encode([
            "response" => "error",
            "message" => "Parámetros insuficientes."
        ]));
        return;
    }

    $lote = $database->get("TBL_LABSIN_LOTES", [
        "ID"
    ], [
        "AND" => [
            "CODIGO_LOTE" => $codigo_lote,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    ]);

    if (!$lote || !isset($lote["ID"])) {
        print_r(json_encode([
            "response" => "not_found",
            "message" => "El lote no existe."
        ]));
        return;
    }

    $id_lote = intval($lote["ID"]);

    $rel = $database->get("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO", [
        "ID_ALMACEN",
        "EXISTENCIAS",
        "FECHA_CADUCIDAD"
    ], [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_PRODUCTO" => $id_producto,
            "ID_LOTE" => $id_lote,
            "ARCHIVADO" => 0
        ]
    ]);

    if (!$rel) {
        print_r(json_encode([
            "response" => "not_found",
            "message" => "No existe relación lote-producto-almacén.",
            "ID_LOTE" => $id_lote
        ]));
        return;
    }

    print_r(json_encode([
        "response" => "success",
        "ID_LOTE" => $id_lote,
        "ID_ALMACEN" => $rel["ID_ALMACEN"],
        "EXISTENCIAS" => $rel["EXISTENCIAS"],
        "FECHA_CADUCIDAD" => $rel["FECHA_CADUCIDAD"]
    ]));
}, $entidad . "_lotes_obtener_fecha_caducidad");



/*
 * endpoint: GET /requisiciones/obtener_items_parcial/
 * output: productos pertenecientes a una entrega_parcial-n
*/

$router->map('GET', "$entidad/requisiciones/obtener_items_parcial/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_grupo = $_GET["id_grupo"] ?? null;

    if (!$id_grupo) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Falta el parámetro id_grupo"
        ]));
        return;
    }

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $id_grupo, &$items) {

        $items = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES(EP)", [
            "[>]TBL_LABSIN_PRODUCTOS(P)" => [
                "EP.ID_PRODUCTO" => "ID_PRODUCTO"
            ]
        ], [
            "EP.ID_ENTRADA_PARCIAL",
            "EP.ID_PRODUCTO",
            "EP.ID_REQUISICION",
            "EP.CANTIDAD_FALTANTE",
            "EP.CANTIDAD_RECIBIDA",
            "P.SKU",
            "P.NOMBRE"
        ], [
            "AND" => [
                "EP.ID_INSTANCIA" => $INSTANCIA,
                "EP.ID_ENTREGA_PARCIAL_GRUPO" => $id_grupo,
                "EP.ARCHIVADO" => 0,
                "P.ARCHIVADO" => 0
            ],
            "ORDER" => [
                "EP.ID_ENTRADA_PARCIAL" => "ASC"
            ]
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-600 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;

    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "Productos obtenidos correctamente",
            "message" => "Se obtuvieron los productos de la parcialidad",
            "data" => $items
        ];
    } else {
        $response = [
            "response" => "error",
            "message" => "Error al obtener los productos",
            "detalle" => $mensaje_error
        ];
    }

    print_r(json_encode($response));
}, $entidad."_requisiciones_obtener_items_parcial");


//empieza tab pendiente de entradas 
/*
 * endpoint: GET /labsin/requisiciones/obtener_entradas_parciales/
 * output:  objeto JSON con las entradas parciales de una requisición
*/

$router->map('GET', "$entidad/requisiciones/obtener_entradas_parciales/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $id_requisicion = $_GET["id_requisicion"] ?? null;

    if(!$id_requisicion){
        print_r(json_encode([
            "response"=>"error",
            "title"=>"Parámetros incompletos",
            "message"=>"Falta el parámetro id_requisicion"
        ]));
        return;
    }

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $objeto = null;

    $respuesta = $database->action(function($database) 
        use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, $id_requisicion)
    {
        $objeto = $database->select("TBL_LABSIN_ENTRADAS_PARCIALES", [
                "[>]TBL_LABSIN_PRODUCTOS" => ["ID_PRODUCTO"=>"ID_PRODUCTO"]
            ],
            [
                "TBL_LABSIN_ENTRADAS_PARCIALES.ID_PRODUCTO",
                "TBL_LABSIN_ENTRADAS_PARCIALES.CANTIDAD_RECIBIDA",
                "TBL_LABSIN_ENTRADAS_PARCIALES.ID_ENTREGA_PARCIAL_GRUPO",
                "TBL_LABSIN_ENTRADAS_PARCIALES.ESTADO",
                "TBL_LABSIN_PRODUCTOS.NOMBRE",
                "TBL_LABSIN_PRODUCTOS.SKU"
            ],
            [
                "TBL_LABSIN_ENTRADAS_PARCIALES.ID_REQUISICION" => $id_requisicion,
                "ORDER" => [
                    "ID_ENTREGA_PARCIAL_GRUPO" => "ASC"
                ]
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
            "title" => "Datos obtenidos correctamente",
            "message" => "Entradas parciales recuperadas correctamente",
            "data" => $objeto
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)
            use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA"       => $INSTANCIA,
                "TIPO"               => $tipo_error,
                "CODIGO"             => $codigo_error,
                "DESCRIPCION"        => $mensaje_error,
                "RUTA_SERVICIO"      => "GET::/labsin/requisiciones/obtener_entradas_parciales/",
                "UBICACION_ARCHIVO"  => "labsin.php",
                "USUARIO_INCIDENCIA" => $USUARIO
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
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudieron obtener las entradas parciales. <br><br>
                             Contacte a soporte con el número de seguimiento:
                             <span class='font-size-h4 text-dark'>". $id_error . "</span>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "Hubo un error interno. Código: <b>".$codigo_error."</b><br>
                             Mensaje: <b>".$mensaje_error."</b><br>
                             Contacte a soporte y envíe una captura del error."
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_requisiciones_obtener_entradas_parciales");










/*
 * endpoint: PUT /labsin/productos/update_producto/
 * Actualiza un producto por su ID.
 * params:  objeto JSON que describe un producto con los campos que se requieran actualizar
 * output:  objeto JSON con el resultado del intento de actualización
*/

$router->map('PUT', "$entidad/productos/update_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $columnas_permitidas = ["ID_PRODUCTO", "SKU", "CODIGO_CATALOGO", "NOMBRE", "ID_CATEGORIA", "ID_UNIDAD_MEDIDA", "PERMITE_DECIMALES", "REQUIERE_LOTE", "CONTROL_TEMPERATURA", "VIDA_UTIL_MINIMA_DIAS", "CANTIDAD", "TIEMPO_RESPUESTA_DIAS"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $json_producto = file_get_contents("php://input");
    $update_producto = json_decode($json_producto, true);
    $caracteristicas = isset($update_producto["caracteristicas"]) ? $update_producto["caracteristicas"] : [];
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_producto, &$columnas_permitidas ,&$other_returns, $caracteristicas)
    {
        if(!isset($update_producto["ID_PRODUCTO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_PRODUCTO";
            $mensaje_error = "El endpoint requiere el campo ID_PRODUCTO para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        if(isset($update_producto["ID_UNIDAD_MEDIDA"]))
        {
            $existe_unidad = $database->has("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0,
                    "ID_UNIDAD_MEDIDA" => $update_producto["ID_UNIDAD_MEDIDA"]
                ]
            );
            if(!$existe_unidad)
            {
                $codigo_error = "ERR-000000000 | Unidad de medida no encontrada";
                $mensaje_error = "No existe una unidad de medida con este ID o no está vinculada con la instancia";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }
        $update_producto_filtrado = array_intersect_key($update_producto, array_flip($columnas_permitidas));
        $existe = $database->has("TBL_LABSIN_PRODUCTOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_PRODUCTO" => $update_producto["ID_PRODUCTO"]
            ]
        );
        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un producto con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $update_producto_filtrado["USUARIO_ACTUALIZACION"] = $USUARIO;
        $data_update = $database->update("TBL_LABSIN_PRODUCTOS",
            $update_producto_filtrado,
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_PRODUCTO" => $update_producto["ID_PRODUCTO"]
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
        $other_returns["updated"] = $update_producto_filtrado;
        // Borrado lógico de características actuales
        $database->update("TBL_LABSIN_PRODUCTO_CARACTERISTICA", ["ARCHIVADO" => 1], ["ID_PRODUCTO" => $update_producto["ID_PRODUCTO"]]);
        // Insertar nuevas características
        if(is_array($caracteristicas)) {
            foreach($caracteristicas as $car) {
                if(empty($car["ID_CARACTERISTICA"]) || empty($car["DETALLE"])) continue;
                $existe = $database->has("TBL_LABSIN_PRODUCTOS_CARACTERISTICAS", ["ID" => $car["ID_CARACTERISTICA"], "ARCHIVADO" => 0]);
                if(!$existe) continue;
                $database->insert("TBL_LABSIN_PRODUCTO_CARACTERISTICA", [
                    "ID_PRODUCTO" => $update_producto["ID_PRODUCTO"],
                    "ID_CARACTERISTICA" => $car["ID_CARACTERISTICA"],
                    "DETALLE" => $car["DETALLE"],
                    "ARCHIVADO" => 0
                ]);
            }
        }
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
                                    "RUTA_SERVICIO" => "PUT::/labsin/productos/update_producto/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_productos_update_producto");

/*
 * endpoint: DELETE /labsin/productos/delete_producto/
 * Archiva un producto.
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/productos/delete_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id = $_REQUEST["id"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_LABSIN_PRODUCTOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_PRODUCTO" => $id
            ]
        );
        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un producto con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        // Actualizar el SKU antes de archivar
        $fecha = date('Y-m-d H:i:s');
        $producto = $database->get("TBL_LABSIN_PRODUCTOS", ["SKU"], ["ID_PRODUCTO" => $id]);
        if($producto && isset($producto["SKU"])) {
            $nuevo_sku = $producto["SKU"] . "|| Eliminado el: " . $fecha;
            $database->update("TBL_LABSIN_PRODUCTOS", ["SKU" => $nuevo_sku], ["ID_PRODUCTO" => $id]);
        }
        $data_update = $database->update("TBL_LABSIN_PRODUCTOS",
            [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PRODUCTO" => $id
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
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/labsin/productos/delete_producto/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_productos_delete_producto");

/*
 * endpoint: GET /labsin/almacenes/obtener_almacenes/
 * output:  objeto JSON con lista de almacenes paginada y filtrada
*/

$router->map('GET', "$entidad/almacenes/obtener_almacenes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $busqueda = isset($_REQUEST["busqueda"]) ? $_REQUEST["busqueda"] : "";
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 50;
    $offset = ($pagina - 1) * $registros_pagina;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$almacenes, &$total_registros, $busqueda, $offset, $registros_pagina)
    {
        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];

        if(!empty($busqueda))
        {
            $where_conditions["OR"] = [
                "NOMBRE[~]" => $busqueda,
                "CLAVE_CORTA[~]" => $busqueda,
                "UBICACION[~]" => $busqueda,
                "RESPONSABLE[~]" => $busqueda
            ];
        }

        $almacenes = $database->select("TBL_LABSIN_ALMACENES", "*",
            [
                "AND" => $where_conditions,
                "ORDER" => ["NOMBRE" => "ASC"],
                "LIMIT" => [$offset, $registros_pagina]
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

        $total_registros = $database->count("TBL_LABSIN_ALMACENES",
            [
                "AND" => $where_conditions
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL COUNT";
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
                        "data" => $almacenes,
                        "total_registros" => $total_registros,
                        "pagina_actual" => $pagina,
                        "registros_pagina" => $registros_pagina,
                        "total_paginas" => ceil($total_registros / $registros_pagina)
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
                                    "RUTA_SERVICIO" => "GET::/labsin/almacenes/obtener_almacenes/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_almacenes_obtener_almacenes");

/*
 * endpoint: POST /labsin/almacenes/insert_almacen/
 * input:   objeto JSON que describe un almacén con los campos a insertar
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/almacenes/insert_almacen/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["CLAVE_CORTA", "NOMBRE", "UBICACION", "RESPONSABLE", "DESCRIPCION", "ACTIVO"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_almacen = file_get_contents("php://input");
    $insert_almacen = json_decode($json_almacen, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_almacen, &$columnas_permitidas, &$other_returns)
    {
        $insert_almacen_filtrado = array_intersect_key($insert_almacen, array_flip($columnas_permitidas));
        
        // Convertir ACTIVO a ARCHIVADO (ACTIVO = true -> ARCHIVADO = 0, ACTIVO = false -> ARCHIVADO = 1)
        if(isset($insert_almacen_filtrado["ACTIVO"]))
        {
            $insert_almacen_filtrado["ARCHIVADO"] = $insert_almacen_filtrado["ACTIVO"] ? 0 : 1;
            unset($insert_almacen_filtrado["ACTIVO"]);
        }
        
        $insert_almacen_filtrado["ID_INSTANCIA"] = $INSTANCIA;
        $insert_almacen_filtrado["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_LABSIN_ALMACENES", $insert_almacen_filtrado);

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
        $other_returns["inserted"] = $insert_almacen_filtrado;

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
                                    "RUTA_SERVICIO" => "POST::/labsin/almacenes/insert_almacen/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_almacenes_insert_almacen");

/*
 * endpoint: PUT /labsin/almacenes/update_almacen/
 * Actualiza un almacén por su ID.
 * params:  objeto JSON que describe un almacén con los campos que se requieran actualizar
 * output:  objeto JSON con el resultado del intento de actualización
*/

$router->map('PUT', "$entidad/almacenes/update_almacen/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID", "CLAVE_CORTA", "NOMBRE", "UBICACION", "RESPONSABLE", "DESCRIPCION", "ACTIVO"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_almacen = file_get_contents("php://input");
    $update_almacen = json_decode($json_almacen, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_almacen, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_almacen["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_almacen_filtrado = array_intersect_key($update_almacen, array_flip($columnas_permitidas));

        // Convertir ACTIVO a ARCHIVADO (ACTIVO = true -> ARCHIVADO = 0, ACTIVO = false -> ARCHIVADO = 1)
        if(isset($update_almacen_filtrado["ACTIVO"]))
        {
            $update_almacen_filtrado["ARCHIVADO"] = $update_almacen_filtrado["ACTIVO"] ? 0 : 1;
            unset($update_almacen_filtrado["ACTIVO"]);
        }

        $existe = $database->has("TBL_LABSIN_ALMACENES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_almacen["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un almacén con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_almacen_filtrado["USUARIO_ACTUALIZACION"] = $USUARIO;

        $data_update = $database->update("TBL_LABSIN_ALMACENES",
                                            $update_almacen_filtrado,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_almacen["ID"]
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
        $other_returns["updated"] = $update_almacen_filtrado;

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
                                    "RUTA_SERVICIO" => "PUT::/labsin/almacenes/update_almacen/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_almacenes_update_almacen");

/*
 * endpoint: DELETE /labsin/almacenes/delete_almacen/
 * Archiva un almacén.
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/almacenes/delete_almacen/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"]; // @param

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_LABSIN_ALMACENES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un almacén con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_LABSIN_ALMACENES",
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
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/labsin/almacenes/delete_almacen/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_almacenes_delete_almacen");

/*
 * endpoint: GET /labsin/proveedores/obtener_proveedores/
 * output:  objeto JSON con lista de proveedores paginada y filtrada
*/

$router->map('GET', "$entidad/proveedores/obtener_proveedores/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $busqueda = isset($_REQUEST["busqueda"]) ? $_REQUEST["busqueda"] : "";
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 50;
    $offset = ($pagina - 1) * $registros_pagina;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$proveedores, &$total_registros, $busqueda, $offset, $registros_pagina)
    {
        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];

        if(!empty($busqueda))
        {
            $where_conditions["OR"] = [
                "NOMBRE[~]" => $busqueda,
                "CORREO[~]" => $busqueda,
                "CONTACTO[~]" => $busqueda
            ];
        }

        $proveedores = $database->select("TBL_LABSIN_PROVEEDORES", "*",
            [
                "AND" => $where_conditions,
                "ORDER" => ["NOMBRE" => "ASC"],
                "LIMIT" => [$offset, $registros_pagina]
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

        $total_registros = $database->count("TBL_LABSIN_PROVEEDORES",
            [
                "AND" => $where_conditions
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL COUNT";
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
                        "data" => $proveedores,
                        "total_registros" => $total_registros,
                        "pagina_actual" => $pagina,
                        "registros_pagina" => $registros_pagina,
                        "total_paginas" => ceil($total_registros / $registros_pagina)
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
                                    "RUTA_SERVICIO" => "GET::/labsin/proveedores/obtener_proveedores/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_proveedores_obtener_proveedores");

/*
 * endpoint: GET /labsin/proveedores/validar_clave/
 * output:  objeto JSON indicando si la clave está disponible
*/

$router->map('GET', "$entidad/proveedores/validar_clave/", function(){
    global $database, $INSTANCIA;

    $clave = isset($_REQUEST["clave"]) ? $_REQUEST["clave"] : "";

    if(empty($clave))
    {
        $response = [
            "response" => "error",
            "message" => "La clave es requerida",
            "disponible" => false
        ];
        print_r(json_encode($response));
        return;
    }

    $existe = $database->has("TBL_LABSIN_PROVEEDORES", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "CLAVE" => $clave
    ]);

    $response = [
        "response" => "success",
        "disponible" => !$existe,
        "clave" => $clave
    ];

    print_r(json_encode($response));
}, $entidad."_proveedores_validar_clave");

/*
 * endpoint: POST /labsin/proveedores/insert_proveedor/
 * input:   objeto JSON que describe un proveedor con los campos a insertar
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/proveedores/insert_proveedor/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["CLAVE", "NOMBRE", "CONTACTO", "TELEFONO", "CORREO", "RAZON_SOCIAL", "RFC", "ACTIVO"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_proveedor = file_get_contents("php://input");
    $insert_proveedor = json_decode($json_proveedor, true);

    $clave_modificada = false;
    $clave_original = "";
    
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_proveedor, &$columnas_permitidas, &$other_returns, &$clave_modificada, &$clave_original)
    {
        $insert_proveedor_filtrado = array_intersect_key($insert_proveedor, array_flip($columnas_permitidas));
        
        // Convertir ACTIVO a ARCHIVADO (ACTIVO = true -> ARCHIVADO = 0, ACTIVO = false -> ARCHIVADO = 1)
        if(isset($insert_proveedor_filtrado["ACTIVO"]))
        {
            $insert_proveedor_filtrado["ARCHIVADO"] = $insert_proveedor_filtrado["ACTIVO"] ? 0 : 1;
            unset($insert_proveedor_filtrado["ACTIVO"]);
        }
        
        $insert_proveedor_filtrado["ID_INSTANCIA"] = $INSTANCIA;
        $insert_proveedor_filtrado["USUARIO_CREACION"] = $USUARIO;

        if(isset($insert_proveedor_filtrado["CLAVE"]))
        {
            $clave_base = $insert_proveedor_filtrado["CLAVE"];
            $clave_original = $clave_base;
            $clave_existente = $database->has("TBL_LABSIN_PROVEEDORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "CLAVE" => $clave_base
            ]);
            if($clave_existente)
            {
                $clave_generada = $clave_base;
                $sufijo = 1;
                $encontrada = false;
                if(strlen($clave_base) == 4)
                {
                    $clave_generada = substr($clave_base, 0, 3);
                }
                while($sufijo <= 99 && !$encontrada)
                {
                    $nueva_clave = $clave_generada . $sufijo;
                    if(strlen($nueva_clave) > 4)
                    {
                        $nueva_clave = substr($nueva_clave, 0, 4);
                    }
                    $existe_nueva = $database->has("TBL_LABSIN_PROVEEDORES", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0,
                        "CLAVE" => $nueva_clave
                    ]);
                    if(!$existe_nueva)
                    {
                        $insert_proveedor_filtrado["CLAVE"] = $nueva_clave;
                        $clave_modificada = true;
                        $encontrada = true;
                        break;
                    }
                    $sufijo++;
                }
                if(!$encontrada)
                {
                    $codigo_error = "ERR-000000001 | No se pudo generar una clave única";
                    $mensaje_error = "No se pudo generar una clave única después de 99 intentos";
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }
            }
        }

        $data_insert = $database->insert("TBL_LABSIN_PROVEEDORES", $insert_proveedor_filtrado);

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
        $other_returns["inserted"] = $insert_proveedor_filtrado;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $mensaje_guardado = "Se ha(n) insertado ".$other_returns["count"]." registro(s)";
        if($clave_modificada)
        {
            $mensaje_guardado .= "<br><strong>Nota:</strong> La clave '".$clave_original."' ya existía, se asignó automáticamente: '".$other_returns["inserted"]["CLAVE"]."'";
        }
        $response = [
                        "response" => "success",
                        "title" => "¡Datos guardados correctamente!",
                        "message" => $mensaje_guardado,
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
                                    "RUTA_SERVICIO" => "POST::/labsin/proveedores/insert_proveedor/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_proveedores_insert_proveedor");

/*
 * endpoint: PUT /labsin/proveedores/update_proveedor/
 * Actualiza un proveedor por su ID.
 * params:  objeto JSON que describe un proveedor con los campos que se requieran actualizar
 * output:  objeto JSON con el resultado del intento de actualización
*/

$router->map('PUT', "$entidad/proveedores/update_proveedor/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_PROVEEDOR", "CLAVE", "NOMBRE", "CONTACTO", "TELEFONO", "CORREO", "RAZON_SOCIAL", "RFC", "ACTIVO"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_proveedor = file_get_contents("php://input");
    $update_proveedor = json_decode($json_proveedor, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_proveedor, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_proveedor["ID_PROVEEDOR"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_PROVEEDOR";
            $mensaje_error = "El endpoint requiere el campo ID_PROVEEDOR para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_proveedor_filtrado = array_intersect_key($update_proveedor, array_flip($columnas_permitidas));

        // Convertir ACTIVO a ARCHIVADO (ACTIVO = true -> ARCHIVADO = 0, ACTIVO = false -> ARCHIVADO = 1)
        if(isset($update_proveedor_filtrado["ACTIVO"]))
        {
            $update_proveedor_filtrado["ARCHIVADO"] = $update_proveedor_filtrado["ACTIVO"] ? 0 : 1;
            unset($update_proveedor_filtrado["ACTIVO"]);
        }

        $existe = $database->has("TBL_LABSIN_PROVEEDORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID_PROVEEDOR" => $update_proveedor["ID_PROVEEDOR"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un proveedor con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_proveedor_filtrado["USUARIO_ACTUALIZACION"] = $USUARIO;

        if(isset($update_proveedor_filtrado["CLAVE"]))
        {
            $clave_base = $update_proveedor_filtrado["CLAVE"];
            $clave_existente = $database->has("TBL_LABSIN_PROVEEDORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "CLAVE" => $clave_base,
                "ID_PROVEEDOR[!]" => $update_proveedor["ID_PROVEEDOR"]
            ]);
            if($clave_existente)
            {
                $clave_generada = $clave_base;
                $sufijo = 1;
                $encontrada = false;
                if(strlen($clave_base) == 4)
                {
                    $clave_generada = substr($clave_base, 0, 3);
                }
                while($sufijo <= 99 && !$encontrada)
                {
                    $nueva_clave = $clave_generada . $sufijo;
                    if(strlen($nueva_clave) > 4)
                    {
                        $nueva_clave = substr($nueva_clave, 0, 4);
                    }
                    $existe_nueva = $database->has("TBL_LABSIN_PROVEEDORES", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0,
                        "CLAVE" => $nueva_clave,
                        "ID_PROVEEDOR[!]" => $update_proveedor["ID_PROVEEDOR"]
                    ]);
                    if(!$existe_nueva)
                    {
                        $update_proveedor_filtrado["CLAVE"] = $nueva_clave;
                        $encontrada = true;
                        break;
                    }
                    $sufijo++;
                }
                if(!$encontrada)
                {
                    $codigo_error = "ERR-000000001 | No se pudo generar una clave única";
                    $mensaje_error = "No se pudo generar una clave única después de 99 intentos";
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }
            }
        }

        $data_update = $database->update("TBL_LABSIN_PROVEEDORES",
                                            $update_proveedor_filtrado,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID_PROVEEDOR" => $update_proveedor["ID_PROVEEDOR"]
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
        $other_returns["updated"] = $update_proveedor_filtrado;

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
                                    "RUTA_SERVICIO" => "PUT::/labsin/proveedores/update_proveedor/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_proveedores_update_proveedor");

/*
 * endpoint: DELETE /labsin/proveedores/delete_proveedor/
 * Archiva un proveedor.
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/proveedores/delete_proveedor/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"]; // @param

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_LABSIN_PROVEEDORES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID_PROVEEDOR" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un proveedor con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_LABSIN_PROVEEDORES",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_PROVEEDOR" => $id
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
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/labsin/proveedores/delete_proveedor/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_proveedores_delete_proveedor");

// ENDPOINT: GET /labsin/categorias_productos/obtener_categorias_productos/
$router->map('GET', "$entidad/categorias_productos/obtener_categorias_productos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $busqueda = isset($_REQUEST["busqueda"]) ? $_REQUEST["busqueda"] : "";
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 50;
    $offset = ($pagina - 1) * $registros_pagina;
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$categorias, &$total_registros, $busqueda, $offset, $registros_pagina)
    {
        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];
        if(!empty($busqueda))
        {
            $where_conditions["OR"] = [
                "NOMBRE[~]" => $busqueda,
                "CLAVE_INTERNA[~]" => $busqueda
            ];
        }
        $categorias = $database->select("TBL_LABSIN_PRODUCTOS_CATEGORIAS", "*",
            [
                "AND" => $where_conditions,
                "ORDER" => ["NOMBRE" => "ASC"],
                "LIMIT" => [$offset, $registros_pagina]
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
        $total_registros = $database->count("TBL_LABSIN_PRODUCTOS_CATEGORIAS",
            [
                "AND" => $where_conditions
            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL COUNT";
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
                        "data" => $categorias,
                        "total_registros" => $total_registros,
                        "pagina_actual" => $pagina,
                        "registros_pagina" => $registros_pagina,
                        "total_paginas" => ceil($total_registros / $registros_pagina)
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
                                    "RUTA_SERVICIO" => "GET::/labsin/categorias_productos/obtener_categorias_productos/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_categorias_productos_obtener_categorias_productos");
// ENDPOINT: POST /labsin/categorias_productos/insert_categoria_producto/
$router->map('POST', "$entidad/categorias_productos/insert_categoria_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $columnas_permitidas = ["NOMBRE", "CLAVE_INTERNA"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $json_categoria = file_get_contents("php://input");
    $insert_categoria = json_decode($json_categoria, true);
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_categoria, &$columnas_permitidas, &$other_returns)
    {
        $insert_categoria_filtrado = array_intersect_key($insert_categoria, array_flip($columnas_permitidas));
        $insert_categoria_filtrado["ID_INSTANCIA"] = $INSTANCIA;
        $insert_categoria_filtrado["USUARIO_CREACION"] = $USUARIO;
        // Validar unicidad de CLAVE_INTERNA
        if(isset($insert_categoria_filtrado["CLAVE_INTERNA"]))
        {
            $clave_existente = $database->has("TBL_LABSIN_PRODUCTOS_CATEGORIAS", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "CLAVE_INTERNA" => $insert_categoria_filtrado["CLAVE_INTERNA"]
            ]);
            if($clave_existente)
            {
                $codigo_error = "ERR-000000001 | CLAVE_INTERNA duplicada";
                $mensaje_error = "La clave interna ya existe para otra categoría";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }
        $data_insert = $database->insert("TBL_LABSIN_PRODUCTOS_CATEGORIAS", $insert_categoria_filtrado);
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
        $other_returns["inserted"] = $insert_categoria_filtrado;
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
                                    "RUTA_SERVICIO" => "POST::/labsin/categorias_productos/insert_categoria_producto/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_categorias_productos_insert_categoria_producto");
// ENDPOINT: PUT /labsin/categorias_productos/update_categoria_producto/
$router->map('PUT', "$entidad/categorias_productos/update_categoria_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $columnas_permitidas = ["ID", "NOMBRE", "CLAVE_INTERNA"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $json_categoria = file_get_contents("php://input");
    $update_categoria = json_decode($json_categoria, true);
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_categoria, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_categoria["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $update_categoria_filtrado = array_intersect_key($update_categoria, array_flip($columnas_permitidas));
        $existe = $database->has("TBL_LABSIN_PRODUCTOS_CATEGORIAS",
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
        // Validar unicidad de CLAVE_INTERNA
        if(isset($update_categoria_filtrado["CLAVE_INTERNA"]))
        {
            $clave_existente = $database->has("TBL_LABSIN_PRODUCTOS_CATEGORIAS", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "CLAVE_INTERNA" => $update_categoria_filtrado["CLAVE_INTERNA"],
                "ID[!]" => $update_categoria["ID"]
            ]);
            if($clave_existente)
            {
                $codigo_error = "ERR-000000001 | CLAVE_INTERNA duplicada";
                $mensaje_error = "La clave interna ya existe para otra categoría";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }
        $update_categoria_filtrado["USUARIO_ACTUALIZACION"] = $USUARIO;
        $data_update = $database->update("TBL_LABSIN_PRODUCTOS_CATEGORIAS",
            $update_categoria_filtrado,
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
        $other_returns["updated"] = $update_categoria_filtrado;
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
                                    "RUTA_SERVICIO" => "PUT::/labsin/categorias_productos/update_categoria_producto/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_categorias_productos_update_categoria_producto");
// ENDPOINT: DELETE /labsin/categorias_productos/delete_categoria_producto/
$router->map('DELETE', "$entidad/categorias_productos/delete_categoria_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id = $_REQUEST["id"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_LABSIN_PRODUCTOS_CATEGORIAS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $id
            ]
        );
        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una categoría con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $data_update = $database->update("TBL_LABSIN_PRODUCTOS_CATEGORIAS",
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
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/labsin/categorias_productos/delete_categoria_producto/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_categorias_productos_delete_categoria_producto");
// ENDPOINT: GET /labsin/caracteristicas_productos/obtener_caracteristicas_productos/
$router->map('GET', "$entidad/caracteristicas_productos/obtener_caracteristicas_productos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $busqueda = isset($_REQUEST["busqueda"]) ? $_REQUEST["busqueda"] : "";
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 50;
    $offset = ($pagina - 1) * $registros_pagina;
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$caracteristicas, &$total_registros, $busqueda, $offset, $registros_pagina)
    {
        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];
        if(!empty($busqueda))
        {
            $where_conditions["OR"] = [
                "CARACTERISTICA[~]" => $busqueda,
                "DESCRIPCION[~]" => $busqueda
            ];
        }
        $caracteristicas = $database->select("TBL_LABSIN_PRODUCTOS_CARACTERISTICAS", "*",
            [
                "AND" => $where_conditions,
                "ORDER" => ["CARACTERISTICA" => "ASC"],
                "LIMIT" => [$offset, $registros_pagina]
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
        $total_registros = $database->count("TBL_LABSIN_PRODUCTOS_CARACTERISTICAS",
            [
                "AND" => $where_conditions
            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000000 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL COUNT";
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
                        "data" => $caracteristicas,
                        "total_registros" => $total_registros,
                        "pagina_actual" => $pagina,
                        "registros_pagina" => $registros_pagina,
                        "total_paginas" => ceil($total_registros / $registros_pagina)
                    ];
    }
    else
    {
        // Manejo de errores igual que en categorías
    }
    print_r(json_encode($response));
}, $entidad."_caracteristicas_productos_obtener_caracteristicas_productos");
// ENDPOINT: POST /labsin/caracteristicas_productos/insert_caracteristica_producto/
$router->map('POST', "$entidad/caracteristicas_productos/insert_caracteristica_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $columnas_permitidas = ["CARACTERISTICA", "DESCRIPCION"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $json_caracteristica = file_get_contents("php://input");
    $insert_caracteristica = json_decode($json_caracteristica, true);
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_caracteristica, &$columnas_permitidas, &$other_returns)
    {
        $insert_caracteristica_filtrado = array_intersect_key($insert_caracteristica, array_flip($columnas_permitidas));
        $insert_caracteristica_filtrado["ID_INSTANCIA"] = $INSTANCIA;
        $insert_caracteristica_filtrado["USUARIO_CREACION"] = $USUARIO;
        if(empty($insert_caracteristica_filtrado["CARACTERISTICA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo CARACTERISTICA";
            $mensaje_error = "El campo CARACTERISTICA es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $data_insert = $database->insert("TBL_LABSIN_PRODUCTOS_CARACTERISTICAS", $insert_caracteristica_filtrado);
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
        $other_returns["inserted"] = $insert_caracteristica_filtrado;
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
        // Manejo de errores igual que en categorías
    }
    print_r(json_encode($response));
}, $entidad."_caracteristicas_productos_insert_caracteristica_producto");
// ENDPOINT: PUT /labsin/caracteristicas_productos/update_caracteristica_producto/
$router->map('PUT', "$entidad/caracteristicas_productos/update_caracteristica_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $columnas_permitidas = ["ID", "CARACTERISTICA", "DESCRIPCION"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $json_caracteristica = file_get_contents("php://input");
    $update_caracteristica = json_decode($json_caracteristica, true);
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_caracteristica, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_caracteristica["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $update_caracteristica_filtrado = array_intersect_key($update_caracteristica, array_flip($columnas_permitidas));
        $existe = $database->has("TBL_LABSIN_PRODUCTOS_CARACTERISTICAS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $update_caracteristica["ID"]
            ]
        );
        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una característica con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        if(empty($update_caracteristica_filtrado["CARACTERISTICA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo CARACTERISTICA";
            $mensaje_error = "El campo CARACTERISTICA es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $update_caracteristica_filtrado["USUARIO_ACTUALIZACION"] = $USUARIO;
        $data_update = $database->update("TBL_LABSIN_PRODUCTOS_CARACTERISTICAS",
            $update_caracteristica_filtrado,
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $update_caracteristica["ID"]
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
        $other_returns["updated"] = $update_caracteristica_filtrado;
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
        // Manejo de errores igual que en categorías
    }
    print_r(json_encode($response));
}, $entidad."_caracteristicas_productos_update_caracteristica_producto");
// ENDPOINT: DELETE /labsin/caracteristicas_productos/delete_caracteristica_producto/
$router->map('DELETE', "$entidad/caracteristicas_productos/delete_caracteristica_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id = $_REQUEST["id"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_LABSIN_PRODUCTOS_CARACTERISTICAS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $id
            ]
        );
        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una característica con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $data_update = $database->update("TBL_LABSIN_PRODUCTOS_CARACTERISTICAS",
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
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
                        "data" => $other_returns
                    ];
    }
    else
    {
        // Manejo de errores igual que en categorías
    }
    print_r(json_encode($response));
}, $entidad."_caracteristicas_productos_delete_caracteristica_producto");
// ENDPOINT: GET /labsin/productos/obtener_producto_completo/?id_producto=
$router->map('GET', "$entidad/productos/obtener_producto_completo/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id_producto = isset($_REQUEST["id_producto"]) ? $_REQUEST["id_producto"] : null;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $producto = null;
    $caracteristicas = [];
    if(!$id_producto) {
        $codigo_error = "ERR-000000000 | Falta id_producto";
        $mensaje_error = "Falta el parámetro id_producto";
    }
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_producto, &$producto, &$caracteristicas)
    {
        $producto = $database->get(
            "TBL_LABSIN_PRODUCTOS",
            [
                "[>]TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA" => ["ID_UNIDAD_MEDIDA" => "ID_UNIDAD_MEDIDA"]
            ],
            [
                "TBL_LABSIN_PRODUCTOS.ID_PRODUCTO",
                "TBL_LABSIN_PRODUCTOS.SKU",
                "TBL_LABSIN_PRODUCTOS.CODIGO_CATALOGO",
                "TBL_LABSIN_PRODUCTOS.NOMBRE",
                "TBL_LABSIN_PRODUCTOS.ID_CATEGORIA",
                "TBL_LABSIN_PRODUCTOS.ID_UNIDAD_MEDIDA",
                "TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA.NOMBRE(UNIDAD_MEDIDA_NOMBRE)",
                "TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA.ABREVIATURA(UNIDAD_MEDIDA_ABREVIATURA)",
                "TBL_LABSIN_PRODUCTOS.PERMITE_DECIMALES",
                "TBL_LABSIN_PRODUCTOS.REQUIERE_LOTE",
                "TBL_LABSIN_PRODUCTOS.CONTROL_TEMPERATURA",
                "TBL_LABSIN_PRODUCTOS.VIDA_UTIL_MINIMA_DIAS",
                "TBL_LABSIN_PRODUCTOS.CANTIDAD",
                "TBL_LABSIN_PRODUCTOS.TIEMPO_RESPUESTA_DIAS"
            ],
            [
                "TBL_LABSIN_PRODUCTOS.ID_PRODUCTO" => $id_producto,
                "TBL_LABSIN_PRODUCTOS.ARCHIVADO" => 0
            ]
        );
        $error_info = $database->error();
        if($error_info[2]) {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if($producto && isset($producto["ID_CATEGORIA"])) {
            $cat = $database->get("TBL_LABSIN_PRODUCTOS_CATEGORIAS", ["NOMBRE"], ["ID" => $producto["ID_CATEGORIA"]]);
            $producto["CATEGORIA_NOMBRE"] = $cat ? $cat["NOMBRE"] : null;
        }
        $caracteristicas = $database->select("TBL_LABSIN_PRODUCTO_CARACTERISTICA", ["ID_CARACTERISTICA", "DETALLE"], [
            "ID_PRODUCTO" => $id_producto,
            "ARCHIVADO" => 0
        ]);
        $error_info = $database->error();
        if($error_info[2]) {
            $codigo_error = "BD-000000000 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);
    if(!$mensaje_error) {
        $response = ["response" => "success", "data" => ["producto" => $producto, "caracteristicas" => $caracteristicas]];
    } else {
        $response = ["response" => "error", "message" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad."_productos_obtener_producto_completo");
// ENDPOINT: GET /labsin/productos/existe_sku/?sku=
$router->map('GET', "$entidad/productos/existe_sku/", function(){
    global $database, $INSTANCIA;
    $sku = isset($_REQUEST["sku"]) ? $_REQUEST["sku"] : null;
    $existe = false;
    if($sku) {
        $existe = $database->has("TBL_LABSIN_PRODUCTOS", [
            "ID_INSTANCIA" => $INSTANCIA,
            "SKU" => $sku,
            "ARCHIVADO" => 0
        ]);
    }
    print_r(json_encode(["existe" => $existe]));
}, $entidad."_productos_existe_sku");

/*
 * endpoint: GET /labsin/requisiciones/obtener_requisiciones/
 * output:  objeto JSON con lista de requisiciones
*/

$router->map('GET', "$entidad/requisiciones/obtener_requisiciones/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
    $estado = isset($_GET['estado']) ? $_GET['estado'] : '';
    $fecha_desde = isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : '';
    $fecha_hasta = isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : '';
    $where = [
        "TBL_LABSIN_REQUISICIONES.ID_INSTANCIA" => $INSTANCIA,
        "TBL_LABSIN_REQUISICIONES.ARCHIVADO" => 0
    ];
   if ($estado) {
        $estados = array_map('trim', explode(',', $estado));
        if (count($estados) > 1) {
            $where["TBL_LABSIN_REQUISICIONES.ESTADO"] = $estados; // Medoo interpretará como IN (...)
        } else {
            $where["TBL_LABSIN_REQUISICIONES.ESTADO"] = $estado;
        }
    }
    if($fecha_desde) $where[">=TBL_LABSIN_REQUISICIONES.FECHA_REQUERIDA"] = $fecha_desde;
    if($fecha_hasta) $where["<=TBL_LABSIN_REQUISICIONES.FECHA_REQUERIDA"] = $fecha_hasta;
    // Búsqueda general en todos los campos visibles
    if($busqueda) {
        $where["OR"] = [
            "TBL_LABSIN_REQUISICIONES.FOLIO_UNICO[~]" => $busqueda,
            "TBL_LABSIN_REQUISICIONES.FECHA_REQUERIDA[~]" => $busqueda,
            "TBL_LABSIN_REQUISICIONES.DEPARTAMENTO[~]" => $busqueda,
            "TBL_LABSIN_REQUISICIONES.PRIORIDAD[~]" => $busqueda,
            "TBL_LABSIN_REQUISICIONES.ESTADO[~]" => $busqueda,
            "TBL_SUPERADMIN_USUARIOS.NOMBRE[~]" => $busqueda,
            "TBL_LABSIN_PROVEEDORES.NOMBRE[~]" => $busqueda
        ];
    }
    $proveedor = isset($_GET['proveedor']) ? $_GET['proveedor'] : '';
    if($proveedor) $where["TBL_LABSIN_REQUISICIONES.ID_PROVEEDOR"] = $proveedor;
    $requisiciones = $database->select(
        "TBL_LABSIN_REQUISICIONES",
        [
            "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"],
            "[>]TBL_LABSIN_PROVEEDORES" => ["ID_PROVEEDOR" => "ID_PROVEEDOR"]
        ],
        [
            "TBL_LABSIN_REQUISICIONES.ID_REQUISICION",
            "TBL_LABSIN_REQUISICIONES.FOLIO_UNICO(FOLIO)",
            "TBL_LABSIN_REQUISICIONES.FECHA_REQUERIDA(Fecha)",
            "TBL_LABSIN_REQUISICIONES.FECHA_CREACION(FechaCreacion)",
            "TBL_LABSIN_REQUISICIONES.FECHA_COMPROMETIDA_PROVEEDOR(FechaComprometidaProveedor)",
            "TBL_SUPERADMIN_USUARIOS.NOMBRE(SOLICITANTE)",
            "TBL_LABSIN_PROVEEDORES.NOMBRE(PROVEEDOR)",
            //Se agrega ID_PROVEEDOR para facilitar ediciones futuras 
            "TBL_LABSIN_REQUISICIONES.ID_PROVEEDOR(ID_PROVEEDOR)",
            "TBL_LABSIN_REQUISICIONES.DEPARTAMENTO",
            "TBL_LABSIN_REQUISICIONES.PRIORIDAD",
            "TBL_LABSIN_REQUISICIONES.ESTADO",
            "TBL_LABSIN_REQUISICIONES.OBSERVACIONES",
            "TBL_LABSIN_REQUISICIONES.TEMPERATURA"
        ],
        array_merge($where, ["ORDER" => ["TBL_LABSIN_REQUISICIONES.ID_REQUISICION" => "DESC"]])
    );
    $response = [
        "response" => "success",
        "data" => $requisiciones
    ];
    print_r(json_encode($response));
}, $entidad."_requisiciones_obtener_requisiciones");


/*
 * endpoint: POST /labsin/requisiciones/insert_requisicion/
 * input:   objeto JSON con los campos a insertar
 * output:  objeto JSON con el resultado de la operación
*/
$router->map('POST', "$entidad/requisiciones/insert_requisicion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["FOLIO_UNICO", "DEPARTAMENTO", "PRIORIDAD", "JUSTIFICACION", "OBSERVACIONES", "FECHA_REQUERIDA", "ESTADO", "ID_PROVEEDOR"];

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

        $insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
        $insert_objeto["USUARIO_CREACION"] = $USUARIO;
        $insert_objeto["ARCHIVADO"] = 0;
        if(!isset($insert_objeto["ESTADO"]))
        {
            $insert_objeto["ESTADO"] = "pendiente";
        }

        // Autogeneración de FOLIO_UNICO si no viene en el payload o viene vacío
        if(!isset($insert_objeto["FOLIO_UNICO"]) || trim($insert_objeto["FOLIO_UNICO"]) === "")
        {
            // Abreviación proveedor (3 letras) a partir del nombre
            $abreviar = function($texto)
            {
                $t = strtoupper(trim($texto));
                $t = preg_replace('/[^A-Z0-9 ]/','', $t);
                $palabras = preg_split('/\s+/', $t, -1, PREG_SPLIT_NO_EMPTY);
                if(count($palabras) == 0){ return "XXX"; }
                $acron = "";
                foreach($palabras as $p){
                    $acron .= substr($p, 0, 1);
                    if(strlen($acron) >= 3){ break; }
                }
                if(strlen($acron) < 3){ $acron = str_pad($acron, 3, 'X'); }
                return $acron;
            };

            // Obtener nombre del proveedor
            $nombre_proveedor = $database->get("TBL_LABSIN_PROVEEDORES", "NOMBRE",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_PROVEEDOR" => $insert_objeto["ID_PROVEEDOR"],
                                                    "ARCHIVADO" => 0
                                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$nombre_proveedor)
            {
                $codigo_error = "ERR-000000021 | Proveedor no encontrado";
                $mensaje_error = "No se encontró el proveedor especificado para generar el folio";
                $tipo_error = "VALIDACIÓN DE DATOS";
                return false;
            }

            $abrev_proveedor = $abreviar($nombre_proveedor);
            $abrev_departamento = $abreviar(isset($insert_objeto["DEPARTAMENTO"]) ? $insert_objeto["DEPARTAMENTO"] : "GEN");

            // Año actual dinámico
            $anio_actual = date("Y");
            
            // Consecutivo de 6 dígitos por combinación proveedor-departamento dentro de la instancia
            $consecutivo = 1;
            do {
                $folio_candidato = $abrev_proveedor.'-'.$abrev_departamento.'-'.$anio_actual.'-'.str_pad((string)$consecutivo, 6, '0', STR_PAD_LEFT);
                $existe = $database->has("TBL_LABSIN_REQUISICIONES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "FOLIO_UNICO" => $folio_candidato,
                                                "ARCHIVADO" => 0
                                            ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                if($existe) { $consecutivo++; }
            } while($existe && $consecutivo <= 999999);

            if($consecutivo > 999999)
            {
                $codigo_error = "ERR-000000022 | Límite de folios alcanzado";
                $mensaje_error = "Se alcanzó el límite de folios para la combinación proveedor-departamento";
                $tipo_error = "VALIDACIÓN DE DATOS";
                return false;
            }

            $insert_objeto["FOLIO_UNICO"] = $folio_candidato;
            $other_returns["folio_generado"] = $folio_candidato;
            $other_returns["abrev_proveedor"] = $abrev_proveedor;
            $other_returns["abrev_departamento"] = $abrev_departamento;
            $other_returns["anio"] = $anio_actual;
        }

        $data_insert = $database->insert("TBL_LABSIN_REQUISICIONES", $insert_objeto);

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
        $other_returns["inserted"] = $insert_objeto;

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
                                    "RUTA_SERVICIO" => "POST::/requisiciones/insert_requisicion/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_requisiciones_insert_requisicion");

/*
 * endpoint: PUT /labsin/requisiciones/update_requisicion/
 * Actualiza una requisición por su ID.
 * params:  objeto JSON con los campos a actualizar
 * output:  objeto JSON con el resultado del intento de actualización
*/
$router->map('PUT', "$entidad/requisiciones/update_requisicion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_REQUISICION", "FOLIO_UNICO", "DEPARTAMENTO", "PRIORIDAD", "JUSTIFICACION", "OBSERVACIONES", "FECHA_REQUERIDA", "FECHA_COMPROMETIDA_PROVEEDOR", "ESTADO", "ID_PROVEEDOR"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_objeto["ID_REQUISICION"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_REQUISICION";
            $mensaje_error = "El endpoint requiere el campo ID_REQUISICION para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($update_objeto);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe = $database->has("TBL_LABSIN_REQUISICIONES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_REQUISICION" => $update_objeto["ID_REQUISICION"]
            ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una requisición con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_objeto["USUARIO_ACTUALIZACION"] = $USUARIO;

        $data_update = $database->update("TBL_LABSIN_REQUISICIONES",
            $update_objeto,
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_REQUISICION" => $update_objeto["ID_REQUISICION"]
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
        $other_returns["updated"] = $update_objeto;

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
                    "RUTA_SERVICIO" => "PUT::/requisiciones/update_requisicion/",
                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_requisiciones_update_requisicion");



/*
 * endpoint: PUT /labsin/requisiciones/aprobar_requisicion/
 * Aprueba una requisición por su ID.
 * params:  ID_REQUISICION
 * output:  objeto JSON con el resultado de la aprobación
*/
$router->map('PUT', "$entidad/requisiciones/aprobar_requisicion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $payload = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$payload ,&$other_returns)
    {
        if(!isset($payload["ID_REQUISICION"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_REQUISICION";
            $mensaje_error = "El endpoint requiere el campo ID_REQUISICION para aprobar la requisición";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_LABSIN_REQUISICIONES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_REQUISICION" => $payload["ID_REQUISICION"]
            ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una requisición con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_LABSIN_REQUISICIONES",
            [
                "ESTADO" => "aprobada",
                "FECHA_AUTORIZACION" => Medoo\Medoo::raw("NOW()"),
                "USUARIO_ACTUALIZACION" => $USUARIO
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_REQUISICION" => $payload["ID_REQUISICION"]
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
        $other_returns["updated"] = $payload;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Requisición aprobada!",
                        "message" => "La requisición fue aprobada correctamente",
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
                                    "RUTA_SERVICIO" => "PUT::/requisiciones/aprobar_requisicion/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
                            "title" =>  "No se pudo aprobar la requisición",
                            "message" => "No se pudo aprobar la requisición <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo aprobar la requisición",
                            "message" => "No se pudo aprobar la requisición. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_requisiciones_aprobar_requisicion");

/*
 * endpoint: DELETE /labsin/requisiciones/delete_requisicion/
 * Archiva una requisición.
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/
$router->map('DELETE', "$entidad/requisiciones/delete_requisicion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_LABSIN_REQUISICIONES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID_REQUISICION" => $id
            ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una requisición con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_LABSIN_REQUISICIONES",
            [
                "ARCHIVADO" => 1
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_REQUISICION" => $id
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
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/requisiciones/delete_requisicion/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_requisiciones_delete_requisicion");

/*
 * endpoint: GET /labsin/lotes/obtener_lotes/
 * output:  objeto JSON con lista de lotes (paginado, filtros)
*/
$router->map('GET', "$entidad/lotes/obtener_lotes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
    $pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
    $registros_pagina = isset($_GET['registros_pagina']) ? intval($_GET['registros_pagina']) : 25;

    $where = [
        "TBL_LABSIN_LOTES.ID_INSTANCIA" => $INSTANCIA,
        "TBL_LABSIN_LOTES.ARCHIVADO" => 0
    ];
    if($busqueda) {
        $where["OR"] = [
            "CODIGO_LOTE[~]" => $busqueda,
            "FECHA_CADUCIDAD[~]" => $busqueda
        ];
    }
    $total_de_resultados = $database->count("TBL_LABSIN_LOTES", $where);
    $total_de_paginas = $registros_pagina ? ceil($total_de_resultados / $registros_pagina) : 1;
    $offset = ($pagina - 1) * $registros_pagina;
    $lotes = $database->select(
        "TBL_LABSIN_LOTES",
        [
            "[>]TBL_LABSIN_REQUISICIONES" => ["REQUISICION_ID" => "ID_REQUISICION"]
        ],
        [
            "TBL_LABSIN_LOTES.ID",
            "TBL_LABSIN_LOTES.CODIGO_LOTE",
            "TBL_LABSIN_LOTES.FECHA_CADUCIDAD",
            "TBL_LABSIN_LOTES.TEMPERATURA_RECEPCION",
            "TBL_LABSIN_LOTES.FECHA_INGRESO",
            "TBL_LABSIN_LOTES.REQUISICION_ID",
            "TBL_LABSIN_REQUISICIONES.FOLIO_UNICO(FOLIO_REQUISICION)"
        ],
        array_merge($where, ["LIMIT" => [$offset, $registros_pagina]])
    );
    $response = [
        "response" => "success",
        "data" => $lotes,
        "total_de_resultados" => $total_de_resultados,
        "total_de_paginas" => $total_de_paginas
    ];
    print_r(json_encode($response));
}, $entidad."_lotes_obtener_lotes");

/*
 * endpoint: GET /labsin/lotes/lote_by_id/
 * output:  objeto JSON con información de un lote por ID
*/
$router->map('GET', "$entidad/lotes/lote_by_id/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $id = $_REQUEST["id"];

    if(!isset($id))
    {
        $codigo_error = "ERR-000000000 | Falta campo ID";
        $mensaje_error = "El endpoint requiere el campo ID para obtener el lote";
        $tipo_error = "VALIDACIÓN DE PARÁMETROS";
        return false;
    }

    $lote = $database->get(
        "TBL_LABSIN_LOTES",
        [
            "[>]TBL_LABSIN_REQUISICIONES" => ["REQUISICION_ID" => "ID_REQUISICION"]
        ],
        [
            "TBL_LABSIN_LOTES.ID",
            "TBL_LABSIN_LOTES.CODIGO_LOTE",
            "TBL_LABSIN_LOTES.FECHA_CADUCIDAD",
            "TBL_LABSIN_LOTES.TEMPERATURA_RECEPCION",
            "TBL_LABSIN_LOTES.FECHA_INGRESO",
            "TBL_LABSIN_LOTES.REQUISICION_ID",
            "TBL_LABSIN_LOTES.FECHA_CREACION",
            "TBL_LABSIN_LOTES.FECHA_ACTUALIZACION",
            "TBL_LABSIN_REQUISICIONES.FOLIO_UNICO(FOLIO_REQUISICION)"
        ],
        [
            "TBL_LABSIN_LOTES.ID" => $id,
            "TBL_LABSIN_LOTES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_LABSIN_LOTES.ARCHIVADO" => 0,
        ]
    );
    $response = [
        "response" => "success",
        "title" => "¡Datos obtenidos correctamente!",
        "message" => "Se han obtenido los datos correctamente",
        "data" => $lote,
    ];
    print_r(json_encode($response));
}, $entidad."_get_lote_by_id");

/*
 * endpoint: POST /labsin/lotes/insert_lote/
 * input:   objeto JSON con los campos del lote
 * output:  resultado de la operación
*/
$router->map('POST', "$entidad/lotes/insert_lote/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $columnas_permitidas = ["CODIGO_LOTE", "FECHA_CADUCIDAD", "TEMPERATURA_RECEPCION", "FECHA_INGRESO", "REQUISICION_ID"];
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
        $insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
        $insert_objeto["USUARIO_CREACION"] = $USUARIO;
        $data_insert = $database->insert("TBL_LABSIN_LOTES", $insert_objeto);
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
        $other_returns["inserted"] = $insert_objeto;
        return true;
    }, true);
    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos guardados correctamente!",
            "message" => "Se ha insertado el lote correctamente",
            "data" => $other_returns
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "No se pudo guardar la información",
            "message" => $mensaje_error
        ];
    }
    print_r(json_encode($response));
}, $entidad."_lotes_insert_lote");

/*
 * endpoint: PUT /labsin/lotes/update_lote/
 * input:   objeto JSON con los campos a actualizar (incluye ID)
 * output:  resultado de la operación
*/
$router->map('PUT', "$entidad/lotes/update_lote/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $columnas_permitidas = ["ID", "CODIGO_LOTE", "FECHA_CADUCIDAD", "TEMPERATURA_RECEPCION", "FECHA_INGRESO", "REQUISICION_ID"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$columnas_permitidas, &$other_returns)
    {
        if(!isset($update_objeto["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $keys = array_keys($update_objeto);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }
        $existe = $database->has("TBL_LABSIN_LOTES", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID" => $update_objeto["ID"]]);
        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un lote con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $data_update = $database->update("TBL_LABSIN_LOTES", $update_objeto, ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID" => $update_objeto["ID"]]);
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
        $other_returns["updated"] = $update_objeto;
        return true;
    }, true);
    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "¡Datos actualizados correctamente!",
            "message" => "Se ha actualizado el lote correctamente",
            "data" => $other_returns
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "No se pudo actualizar la información",
            "message" => $mensaje_error
        ];
    }
    print_r(json_encode($response));
}, $entidad."_lotes_update_lote");

/*
 * endpoint: DELETE /labsin/lotes/delete_lote/
 * params:  id
 * output:  resultado del borrado lógico
*/
$router->map('DELETE', "$entidad/lotes/delete_lote/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id = $_REQUEST["id"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_LABSIN_LOTES", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0, "ID" => $id]);
        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un lote con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }
        $data_update = $database->update("TBL_LABSIN_LOTES", ["ARCHIVADO" => 1], ["ID_INSTANCIA" => $INSTANCIA, "ID" => $id]);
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
            "title" => "¡Lote eliminado correctamente!",
            "message" => "Se ha eliminado el lote correctamente",
            "data" => $other_returns
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "No se pudo eliminar la información",
            "message" => $mensaje_error
        ];
    }
    print_r(json_encode($response));
}, $entidad."_lotes_delete_lote");

/*
 * endpoint: POST /labsin/lotes/registrar_entradas/
 * input:   array de objetos {ID_LOTE, ID_ALMACEN, ID_PRODUCTO, EXISTENCIAS, COSTO}
 * output:  objeto JSON con el resultado de la operación
*/
$router->map('POST', "$entidad/lotes/registrar_entradas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null; $mensaje_error = null; $tipo_error = null;
    $json_entradas = file_get_contents("php://input");
    $entradas = json_decode($json_entradas, true);
    $other_returns = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$entradas, &$other_returns)
    {
        if (!is_array($entradas) || count($entradas) == 0) {
            $codigo_error = "ERR-PAYLOAD-VACIO";
            $mensaje_error = "No se recibieron datos para registrar entradas";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        $count = 0;
        foreach ($entradas as $entrada)
        {
            // Validación de campos permitidos
            $permitidos = ["ID_LOTE","ID_ALMACEN","ID_PRODUCTO","EXISTENCIAS","COSTO","FECHA_MOVIMIENTO","OBSERVACIONES"];
            $keys = array_keys($entrada);
            if (array_diff($keys, $permitidos)) {
                $codigo_error = "ERR-CAMPOS-NO-PERMITIDOS";
                $mensaje_error = "Se encontraron campos no permitidos en el payload";
                $tipo_error = "VALIDACIÓN";
                $other_returns["diff"] = array_diff($keys, $permitidos);
                return false;
            }

            // Normalización
            $idLote     = (int)$entrada["ID_LOTE"];
            $idAlmacen  = (int)$entrada["ID_ALMACEN"];
            $idProducto = (int)$entrada["ID_PRODUCTO"];
            $cantidad   = (float)$entrada["EXISTENCIAS"];
            $costo      = isset($entrada["COSTO"]) ? (float)$entrada["COSTO"] : 0.0;
            $fMovimiento= !empty($entrada["FECHA_MOVIMIENTO"]) ? $entrada["FECHA_MOVIMIENTO"] : date("Y-m-d H:i:s");
            $obs        = isset($entrada["OBSERVACIONES"]) ? $entrada["OBSERVACIONES"] : null;

            // 1) EXISTENCIAS ANTES
            $actual = $database->get("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
                ["ID","EXISTENCIAS"],
                ["AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_LOTE"      => $idLote,
                    "ID_ALMACEN"   => $idAlmacen,
                    "ID_PRODUCTO"  => $idProducto,
                    "ARCHIVADO"    => 0
                ]]
            );
            $antes = $actual ? (float)$actual["EXISTENCIAS"] : 0.0;
            $despues = $antes + $cantidad;

            // 2) UPSERT existencias
            if ($actual) {
                $database->update("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
                    [
                        "EXISTENCIAS"          => $despues,
                        "COSTO"                => $costo,
                        "USUARIO_ACTUALIZACION"=> $USUARIO,
                        "FECHA_ACTUALIZACION"  => date("Y-m-d H:i:s")
                    ],
                    ["ID" => $actual["ID"]]
                );
            } else {
                $database->insert("TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
                    [
                        "ID_INSTANCIA"   => $INSTANCIA,
                        "ID_LOTE"        => $idLote,
                        "ID_ALMACEN"     => $idAlmacen,
                        "ID_PRODUCTO"    => $idProducto,
                        "EXISTENCIAS"    => $despues,
                        "COSTO"          => $costo,
                        "USUARIO_CREACION"=> $USUARIO,
                        "ARCHIVADO"      => 0,
                        "FECHA_CREACION" => date("Y-m-d H:i:s")
                    ]
                );
            }
            $err = $database->error();
            if ($err[2]) {
                $codigo_error = "BD-UPsert-".$err[1];
                $mensaje_error = $err[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            // 3) BITÁCORA
            $database->insert("TBL_LABSIN_INVENTARIO_BITACORA",
                [
                    "ID_INSTANCIA"        => $INSTANCIA,
                    "TIPO_MOVIMIENTO"     => "entrada",
                    "ID_PRODUCTO"         => $idProducto,
                    "ID_ALMACEN"          => $idAlmacen,
                    "ID_LOTE"             => $idLote,
                    "CANTIDAD"            => $cantidad,
                    "EXISTENCIAS_ANTES"   => $antes,
                    "EXISTENCIAS_DESPUES" => $despues,
                    "FECHA_MOVIMIENTO"    => $fMovimiento,
                    "OBSERVACIONES"       => $obs,
                    "USUARIO_MOVIMIENTO"  => $USUARIO,
                    "USUARIO_CREACION"    => $USUARIO,
                    "ARCHIVADO"           => 0
                ]
            );
            $err = $database->error();
            if ($err[2]) {
                $codigo_error = "BD-BITACORA-".$err[1];
                $mensaje_error = $err[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $count++;
        }

        $other_returns["count"] = $count;
        return true;
    }, true);

    if (!$mensaje_error) {
        $response = [
            "response" => "success",
            "title"    => "¡Entradas registradas correctamente!",
            "message"  => "Se han registrado las entradas y la bitácora",
            "data"     => $other_returns
        ];
    } else {
        // tu mismo patrón de logging de errores
        $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
            "ID_INSTANCIA"     => $INSTANCIA,
            "TIPO"             => $tipo_error,
            "CODIGO"           => $codigo_error,
            "DESCRIPCION"      => $mensaje_error,
            "RUTA_SERVICIO"    => "POST::/labsin/lotes/registrar_entradas/",
            "UBICACION_ARCHIVO"=> "labsin.php",
            "USUARIO_INCIDENCIA"=> $USUARIO
        ]);
        $response = ["response"=>"error","title"=>"No se pudo completar","message"=>$mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad."_lotes_registrar_entradas");

/*
 * endpoint: GET /labsin/lotes/productos_lote/?id_lote=
 * output:  lista de productos asociados a un lote (con nombre producto, SKU, almacén, existencias, costo)
*/
$router->map('GET', "$entidad/lotes/productos_lote/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id_lote = isset($_REQUEST["id_lote"]) ? $_REQUEST["id_lote"] : null;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $productos = [];
    if(!$id_lote) {
        $codigo_error = "ERR-000000000 | Falta id_lote";
        $mensaje_error = "Falta el parámetro id_lote";
    }
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_lote, &$productos)
    {
        $productos = $database->select(
            "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO",
            [
                "[>]TBL_LABSIN_PRODUCTOS" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
                "[>]TBL_LABSIN_ALMACENES" => ["ID_ALMACEN" => "ID"]
            ],
            [
                "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ID",
                "TBL_LABSIN_PRODUCTOS.NOMBRE(NOMBRE_PRODUCTO)",
                "TBL_LABSIN_PRODUCTOS.SKU",
                "TBL_LABSIN_ALMACENES.NOMBRE(NOMBRE_ALMACEN)",
                "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.EXISTENCIAS",
                "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.COSTO"
            ],
            [
                "AND" => [
                    "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ARCHIVADO" => 0,
                    "TBL_LABSIN_LOTE_ALMACEN_PRODUCTO.ID_LOTE" => $id_lote
                ]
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
            "data" => $productos
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "message" => $mensaje_error
        ];
    }
    print_r(json_encode($response));
}, $entidad."_lotes_productos_lote");

/*
 * GET /labsin/inventario/bitacora_listar/
 * params:
 *   pagina, registros_pagina,
 *   id_instancia (opcional → si no viene, no se filtra por instancia),
 *   tipo (entrada|salida|ajuste), id_producto, id_almacen, id_lote,
 *   fecha_desde (YYYY-MM-DD), fecha_hasta (YYYY-MM-DD),
 *   q (buscar en OBSERVACIONES), debug=1 (opcional)
 */
$router->map('GET', "$entidad/inventario/bitacora_listar/", function () {
    global $database, $INSTANCIA;

    // -------- Params
    $pagina    = isset($_GET['pagina']) ? max(1, (int)$_GET['pagina']) : 1;
    $reg_x_pag = isset($_GET['registros_pagina']) ? (int)$_GET['registros_pagina'] : 50;
    if ($reg_x_pag <= 0) { $reg_x_pag = 50; }
    $offset = ($pagina - 1) * $reg_x_pag;

    $tipo        = isset($_GET['tipo'])        ? trim($_GET['tipo']) : null;
    $id_producto = isset($_GET['id_producto']) ? (int)$_GET['id_producto'] : null;
    $id_almacen  = isset($_GET['id_almacen'])  ? (int)$_GET['id_almacen']  : null;
    $id_lote     = isset($_GET['id_lote'])     ? (int)$_GET['id_lote']     : null;
    $f1          = isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : null;
    $f2          = isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : null;
    $q           = isset($_GET['q'])           ? trim($_GET['q'])     : '';

    // -------- WHERE (prefija SIEMPRE con alias b.)
    $and = ['b.ARCHIVADO' => 0];
    if ($inst_param !== null) { $and['b.ID_INSTANCIA']    = $INSTANCIA; }
    if ($tipo)                { $and['b.TIPO_MOVIMIENTO'] = $tipo; }
    if ($id_producto)         { $and['b.ID_PRODUCTO']     = $id_producto; }
    if ($id_almacen)          { $and['b.ID_ALMACEN']      = $id_almacen; }
    if ($id_lote)             { $and['b.ID_LOTE']         = $id_lote; }

    if ($f1 && $f2)      { $and['b.FECHA_MOVIMIENTO[<>]'] = [$f1.' 00:00:00', $f2.' 23:59:59']; }
    elseif ($f1)         { $and['b.FECHA_MOVIMIENTO[>=]'] = $f1.' 00:00:00'; }
    elseif ($f2)         { $and['b.FECHA_MOVIMIENTO[<=]'] = $f2.' 23:59:59'; }

    $where = ['AND' => $and];
    if ($q !== '') { $where['AND']['b.OBSERVACIONES[~]'] = $q; }

    // -------- Conteo (sin JOIN para que sea rápido)
    $total = $database->count('TBL_LABSIN_INVENTARIO_BITACORA(b)', $where);

    // -------- JOINs (ajusta nombres si tu esquema difiere)
    $join = [
        '[>]TBL_LABSIN_PRODUCTOS(p)'       => ['b.ID_PRODUCTO'          => 'ID_PRODUCTO'], // o 'ID'
        '[>]TBL_LABSIN_ALMACENES(a)'       => ['b.ID_ALMACEN'           => 'ID'],
        '[>]TBL_LABSIN_LOTES(l)'           => ['b.ID_LOTE'              => 'ID'],

        // Usuarios del superadmin (3 joins con alias distintos)
        '[>]TBL_SUPERADMIN_USUARIOS(um)'   => ['b.USUARIO_MOVIMIENTO'   => 'ID'], // PK real
        '[>]TBL_SUPERADMIN_USUARIOS(uc)'   => ['b.USUARIO_CREACION'     => 'ID'],
        '[>]TBL_SUPERADMIN_USUARIOS(ua)'   => ['b.USUARIO_ACTUALIZACION'=> 'ID'],
    ];

    // -------- Select (campos nativos + nombres "bonitos" y usuarios)
    $rows = $database->select('TBL_LABSIN_INVENTARIO_BITACORA(b)', $join, [
        // Bitácora
        'b.ID',
        'b.ID_INSTANCIA',
        'b.TIPO_MOVIMIENTO',
        'b.ID_PRODUCTO',
        'b.ID_ALMACEN',
        'b.ID_LOTE',
        'b.CANTIDAD',
        'b.EXISTENCIAS_ANTES',
        'b.EXISTENCIAS_DESPUES',
        'b.FECHA_MOVIMIENTO',
        'b.OBSERVACIONES',
        'b.USUARIO_MOVIMIENTO',
        'b.USUARIO_CREACION',
        'b.FECHA_CREACION',
        'b.USUARIO_ACTUALIZACION',
        'b.FECHA_ACTUALIZACION',
        'b.ARCHIVADO',

        // Alias legibles de producto/almacén/lote
        'p.SKU(SKU)',
        'p.NOMBRE(PRODUCTO)',
        'a.NOMBRE(NOMBRE_ALMACEN)',
        'l.CODIGO_LOTE(CODIGO_LOTE)',

        // Usuarios (cambia NOMBRE por tu columna real; p.ej. NOMBRE_COMPLETO)
        'um.NOMBRE(NOMBRE_USUARIO_MOVIMIENTO)',
        'uc.NOMBRE(NOMBRE_USUARIO_CREACION)',
        'ua.NOMBRE(NOMBRE_USUARIO_ACTUALIZACION)',
    ], $where + [
        'ORDER' => ['b.ID' => 'ASC', 'b.FECHA_MOVIMIENTO' => 'ASC'],
        'LIMIT' => [$offset, $reg_x_pag],
    ]);

    // -------- Respuesta
    $response = [
        'response'            => 'success',
        'data'                => $rows ?: [],
        'total_de_resultados' => (int)$total,
        'total_de_paginas'    => $reg_x_pag ? max(1, (int)ceil($total / $reg_x_pag)) : 1,
    ];

    if (isset($_GET['debug'])) {
        $response['debug'] = [
            'where'      => $where,
            'err'        => $database->error(),
            'last_query' => method_exists($database, 'last') ? $database->last() : null,
        ];
    }

    print_r(json_encode($response));
}, $entidad.'_inventario_bitacora_listar');

/*
 * endpoint: GET /labsin/proveedores_insumos/obtener_proveedores_producto/
 * output:  objeto JSON con lista de proveedores vinculados a un producto
*/

$router->map('GET', "$entidad/proveedores_insumos/obtener_proveedores_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_producto = isset($_REQUEST["id_producto"]) ? $_REQUEST["id_producto"] : null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$proveedores, $id_producto)
    {
        if(!$id_producto)
        {
            $codigo_error = "ERR-000000000 | Falta parámetro id_producto";
            $mensaje_error = "El endpoint requiere el parámetro id_producto";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $proveedores = $database->select("TBL_LABSIN_PROVEEDORES_INSUMOS",
            [
                "[>]TBL_LABSIN_PROVEEDORES" => ["ID_PROVEEDOR" => "ID_PROVEEDOR"]
            ],
            [
                "TBL_LABSIN_PROVEEDORES_INSUMOS.ID",
                "TBL_LABSIN_PROVEEDORES_INSUMOS.ID_PROVEEDOR",
                "TBL_LABSIN_PROVEEDORES.NOMBRE(NOMBRE_PROVEEDOR)",
                "TBL_LABSIN_PROVEEDORES_INSUMOS.COSTO_UNITARIO",
                "TBL_LABSIN_PROVEEDORES_INSUMOS.PRIORIDAD_COMPRA"
            ],
            [
                "TBL_LABSIN_PROVEEDORES_INSUMOS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_LABSIN_PROVEEDORES_INSUMOS.ARCHIVADO" => 0,
                "TBL_LABSIN_PROVEEDORES_INSUMOS.ID_PRODUCTO" => $id_producto,
                "ORDER" => ["TBL_LABSIN_PROVEEDORES_INSUMOS.PRIORIDAD_COMPRA" => "ASC"]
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
                        "message" => "Se han obtenido los proveedores correctamente",
                        "data" => $proveedores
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
                                    "RUTA_SERVICIO" => "GET::/proveedores_insumos/obtener_proveedores_producto/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_proveedores_insumos_obtener_proveedores_producto");

/*
 * endpoint: POST /labsin/proveedores_insumos/vincular_proveedor/
 * input:   objeto JSON con ID_PRODUCTO, ID_PROVEEDOR y COSTO_UNITARIO
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/proveedores_insumos/vincular_proveedor/", function(){
    global $database, $INSTANCIA, $USUARIO;


    $json_objeto = file_get_contents("php://input");
    $insert_objeto = json_decode($json_objeto, true);


    if (isset($insert_objeto["proveedores"]) && is_array($insert_objeto["proveedores"])) {
        foreach ($insert_objeto["proveedores"] as $prov) {
            $database->update("TBL_LABSIN_PROVEEDORES_INSUMOS", [
                "PRIORIDAD_COMPRA" => $prov["PRIORIDAD_COMPRA"],
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ], [
                "ID" => $prov["ID"],
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            // Verificar errores
            $error_info = $database->error();
            if ($error_info[2]) {
                echo json_encode([
                    "response" => "error",
                    "message" => "Error SQL al actualizar prioridades: " . $error_info[2]
                ]);
                return;
            }
        }

        echo json_encode([
            "response" => "success",
            "message" => "Prioridades actualizadas correctamente desde vincular_proveedor"
        ]);
        return;
    }



    $columnas_permitidas = ["ID_PRODUCTO", "ID_PROVEEDOR", "COSTO_UNITARIO", "PRIORIDAD_COMPRA"];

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

        if(!isset($insert_objeto["ID_PRODUCTO"]) || !isset($insert_objeto["ID_PROVEEDOR"]))
        {
            $codigo_error = "ERR-000000001 | Faltan campos obligatorios";
            $mensaje_error = "Se requieren los campos ID_PRODUCTO e ID_PROVEEDOR";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar si existe un vínculo activo
        $existe_vinculo_activo = $database->has("TBL_LABSIN_PROVEEDORES_INSUMOS",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PRODUCTO" => $insert_objeto["ID_PRODUCTO"],
                "ID_PROVEEDOR" => $insert_objeto["ID_PROVEEDOR"],
                "ARCHIVADO" => 0
            ]
        );

        if($existe_vinculo_activo)
        {
            $codigo_error = "ERR-000000002 | Vínculo ya existe";
            $mensaje_error = "Este proveedor ya está vinculado con el producto";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Verificar si existe un vínculo archivado
        $vinculo_archivado = $database->get("TBL_LABSIN_PROVEEDORES_INSUMOS",
            ["ID"],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PRODUCTO" => $insert_objeto["ID_PRODUCTO"],
                "ID_PROVEEDOR" => $insert_objeto["ID_PROVEEDOR"],
                "ARCHIVADO" => 1
            ]
        );

        if($vinculo_archivado)
        {
            // Reactivar el vínculo archivado
            $data_update = $database->update("TBL_LABSIN_PROVEEDORES_INSUMOS",
                [
                    "ARCHIVADO" => 0,
                    "COSTO_UNITARIO" => $insert_objeto["COSTO_UNITARIO"],
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                ],
                [
                    "ID" => $vinculo_archivado["ID"],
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

            $other_returns["count"] = $data_update->rowCount();
            $other_returns["action"] = "reactivated";
            $other_returns["updated"] = $insert_objeto;
            $other_returns["updated"]["ID"] = $vinculo_archivado["ID"];
        }
        else
        {
            // Crear nuevo vínculo
            $insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
            $insert_objeto["USUARIO_CREACION"] = $USUARIO;

            $data_insert = $database->insert("TBL_LABSIN_PROVEEDORES_INSUMOS", $insert_objeto);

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
            $other_returns["inserted"]["ID"] = $database->id();
        }
        $proveedores = $database->select("TBL_LABSIN_PROVEEDORES_INSUMOS", ["ID"], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_PRODUCTO" => $insert_objeto["ID_PRODUCTO"],
            "ARCHIVADO" => 0,
            "ORDER" => ["PRIORIDAD_COMPRA" => "ASC"]
        ]);

        foreach ($proveedores as $index => $prov) {
            $database->update("TBL_LABSIN_PROVEEDORES_INSUMOS", [
                "PRIORIDAD_COMPRA" => $index + 1,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
            ], [
                "ID" => $prov["ID"],
                "ID_INSTANCIA" => $INSTANCIA
            ]);
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $titulo = $other_returns["action"] == "reactivated" ? "¡Proveedor reactivado correctamente!" : "¡Proveedor vinculado correctamente!";
        $mensaje = $other_returns["action"] == "reactivated" ? "Se ha reactivado el vínculo del proveedor con el producto" : "Se ha vinculado el proveedor al producto";
        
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
                                    "RUTA_SERVICIO" => "POST::/proveedores_insumos/vincular_proveedor/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_proveedores_insumos_vincular_proveedor");

/*
 * endpoint: DELETE /labsin/proveedores_insumos/desvincular_proveedor/
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/proveedores_insumos/desvincular_proveedor/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_LABSIN_PROVEEDORES_INSUMOS",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un vínculo con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_LABSIN_PROVEEDORES_INSUMOS",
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
                        "title" => "¡Proveedor desvinculado correctamente!",
                        "message" => "Se ha desvinculado el proveedor del producto",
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
                                    "RUTA_SERVICIO" => "DELETE::/proveedores_insumos/desvincular_proveedor/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_proveedores_insumos_desvincular_proveedor");

/* endpoint: GET /labsin/productos/get_unidades_medida/
 * output:  objeto JSON con lista de unidades de medida disponibles 
*/
$router->map('GET', "$entidad/productos/get_unidades_medida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 10;
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$unidades_medida, &$total_registros, &$total_paginas, $cantidad, $pagina, $busqueda)
    {
        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];

        if($busqueda !== "") {
            $where_conditions["OR"] = [
                "NOMBRE[~]" => $busqueda,
                "ABREVIATURA[~]" => $busqueda
            ];
        }

        $total_registros = $database->count("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA", $where_conditions);
        $total_paginas = ceil($total_registros / $cantidad);

        $where_conditions["ORDER"] = ["NOMBRE" => "ASC"];
        $where_conditions["LIMIT"] = [($pagina - 1) * $cantidad, $cantidad];

        $unidades_medida = $database->select("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA", "*", $where_conditions);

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
                        "message" => "Se han obtenido las unidades de medida correctamente",
                        "data" => $unidades_medida,
                        "total_registros" => $total_registros,
                        "total_paginas" => $total_paginas,
                        "pagina_actual" => $pagina,
                        "cantidad_por_pagina" => $cantidad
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
                                    "RUTA_SERVICIO" => "GET::/unidades_medida/",
                                    "UBICACION_ARCHIVO" => "dhonor-catalogo.php",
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
}, $entidad."_unidades_medida");


/*
 * endpoint: GET /labsin/productos/get_unidad_medida/
 * params:  id
 * output:  objeto JSON con la información de una unidad de medida específica
*/
$router->map('GET', "$entidad/productos/get_unidad_medida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_unidad_medida = isset($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$unidad_medida, $id_unidad_medida)
    {
        if($id_unidad_medida <= 0)
        {
            $codigo_error = "ERR-000000000 | ID de unidad de medida inválido";
            $mensaje_error = "El ID de unidad de medida debe ser un número válido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $unidad_medida = $database->get("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA", "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0,
                                            "ID_UNIDAD_MEDIDA" => $id_unidad_medida
                                        ]
        );

        if(!$unidad_medida)
        {
            $codigo_error = "ERR-000000000 | Unidad de medida no encontrada";
            $mensaje_error = "No existe una unidad de medida con este ID o no está vinculada con la instancia";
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

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se ha obtenido la unidad de medida correctamente",
                        "data" => $unidad_medida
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
                                    "RUTA_SERVICIO" => "GET::/labsin/unidades_medida/get_unidad_medida/",
                                    "UBICACION_ARCHIVO" => "dhonor-catalogo.php",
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
}, $entidad."_productos_get_unidad_medida");

/*
 * endpoint: POST /labsin/productos/insert_unidad_medida/
 * input:   objeto JSON con NOMBRE y ABREVIATURA
 * output:  objeto JSON con el resultado de la operación
*/
$router->map('POST', "$entidad/productos/insert_unidad_medida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_unidad_medida = file_get_contents("php://input");
    $insert_unidad_medida = json_decode($json_unidad_medida, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_unidad_medida, &$other_returns)
    {
        $insert_unidad_medida["ID_INSTANCIA"] = $INSTANCIA;
        $insert_unidad_medida["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA", $insert_unidad_medida);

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
        $other_returns["inserted"] = $insert_unidad_medida;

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
                                    "RUTA_SERVICIO" => "POST::/productos/insert_unidad_medida/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_productos_insert_unidad_medida");

/*
 * endpoint: PUT /labsin/productos/update_unidad_medida/
 * input:   objeto JSON con ID_UNIDAD_MEDIDA, NOMBRE y ABREVIATURA
 * output:  objeto JSON con el resultado de la operación
*/
$router->map('PUT', "$entidad/productos/update_unidad_medida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_unidad_medida = file_get_contents("php://input");
    $update_unidad_medida = json_decode($json_unidad_medida, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_unidad_medida, &$other_returns)
    {
        if(!isset($update_unidad_medida["ID_UNIDAD_MEDIDA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_UNIDAD_MEDIDA";
            $mensaje_error = "El endpoint requiere el campo ID_UNIDAD_MEDIDA para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID_UNIDAD_MEDIDA" => $update_unidad_medida["ID_UNIDAD_MEDIDA"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una unidad de medida con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA",
                                            $update_unidad_medida,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID_UNIDAD_MEDIDA" => $update_unidad_medida["ID_UNIDAD_MEDIDA"]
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
        $other_returns["updated"] = $update_unidad_medida;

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
                                    "RUTA_SERVICIO" => "PUT::/labsin/productos/update_unidad_medida/",
                                    "UBICACION_ARCHIVO" => "labsin.php",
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
}, $entidad."_productos_update_unidad_medida");

/*
 * endpoint: DELETE /labsin/productos/delete_unidad_medida/
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/productos/delete_unidad_medida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID_UNIDAD_MEDIDA" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una unidad de medida con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_LABSIN_PRODUCTOS_UNIDAD_MEDIDA",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_UNIDAD_MEDIDA" => $id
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
                        "message" => "Se ha(n) eliminado ".$other_returns["count"]." registro(s)",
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
                                    "RUTA_SERVICIO" => "DELETE::/labsin/productos/delete_unidad_medida/",
                                    "UBICACION_ARCHIVO" => "dhonor-catalogo.php",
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
}, $entidad."_productos_delete_unidad_medida");



?>
