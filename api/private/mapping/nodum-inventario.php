<?php
// =============== RUTA DE SERVICIOS ==================
$entidad = "private/nodum/inventario";
// NDP-000009 Validaciones generales
// BDP-000019 Errores de base de datos

// ******************************************************************************************
// ************************** CARACTERISTICAS PRODUCTOS *************************************
// ******************************************************************************************

// ================ GET SINGLE PRODUCTO ================= 
$router->map('GET', "$entidad/producto_by_id/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $id_producto = $_REQUEST["id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";


    $respuesta = $database->action(function($database) use ($INSTANCIA, $id_producto, &$codigo_error, &$mensaje_error, &$tipo_error, &$producto) 
    {
        if(!isset($id_producto) || empty(trim($id_producto))) 
        {
            $codigo_error = "NDP-000001";
            $mensaje_error = "No se ha proporcionado un ID de producto válido";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;            
        }

        $producto["producto_datos_generales"] = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "*",
                                                                    [
                                                                        "ID" => $id_producto,
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ARCHIVADO" => 0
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

        if(!$producto)
        {
            $codigo_error = "NDP-000002";
            $mensaje_error = "No se encontró el producto con el ID especificado.";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }


       
      $producto["producto_servicio"] = $database->get(
                        "TBL_NODUM_INVENTARIO_PRODUCTOS",
                            [
                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO" => [
                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO" => "CLAVE"
                                ]
                            ],
                            [
                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID(ID)",
                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO.DESCRIPCION(DESCRIPCION_PRODUCTO_SERVICIO)"
                            ],
                            [
                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID" => $id_producto,
                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO" => 0
                            ]
        );
    
        // Normaliza el resultado para que el frontend siempre reciba un objeto/array
        // if($producto["producto_servicio"] === null) {
        //     // No encontrado: devolver objeto vacío o mensaje según prefieras
        //     $producto["producto_servicio"] = (object)[];
        // }

        // // Opcional: si por alguna razón $producto_servicio viene como string (cuando pediste solo 1 columna),
        // // convertimos a array con la forma esperada
        // if (!is_array($producto["producto_servicio"]) && !is_object($producto["producto_servicio"])) {
        //     $producto["producto_servicio"] = [
        //         "ID" => $id_producto,
        //         "DESCRIPCION_PRODUCTO_SERVICIO" => $producto["producto_servicio"]
        //     ];
        // }


        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $producto["producto_categorias"] = $database->select("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA",
                                                                [
                                                                    "[><]TBL_NODUM_INVENTARIO_CATEGORIA" => ["ID_CATEGORIA" => "ID"]
                                                                ],
                                                                [
                                                                    "TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID",
                                                                    "TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_INSTANCIA",
                                                                    "TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_PRODUCTO",
                                                                    "TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_CATEGORIA",
                                                                    "TBL_NODUM_INVENTARIO_CATEGORIA.CLAVE_INTERNA_CATEGORIA",
                                                                    "OPERACION"=>Medoo\Medoo::raw("'ACTUALIZAR'"),

                                                                ],
                                                                [
                                                                    "TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_PRODUCTO" => $id_producto,
                                                                    "TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_INSTANCIA" => $INSTANCIA,
                                                                    "TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ARCHIVADO" => 0
                                                                ]
        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000002 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $producto["producto_caracteristicas"] = $database->query("SELECT
                                                                    TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.CLAVE ID,
                                                                    TBL_NODUM_INVENTARIO_CARACTERISTICAS.CLAVE ID_CARACTERISTICA,
                                                                    TBL_NODUM_INVENTARIO_CARACTERISTICAS.CARACTERISTICA,
                                                                    TBL_NODUM_INVENTARIO_CARACTERISTICAS.DESCRIPCION DESCRIPCION_CARACTERISTICA,
                                                                    TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.DETALLE VALOR_CARACTERISTICA,
                                                                    TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.ID_PRODUCTO

                                                                FROM TBL_NODUM_INVENTARIO_CARACTERISTICAS

                                                                LEFT JOIN TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS 
                                                                    ON TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.ID_CARACTERISTICA = TBL_NODUM_INVENTARIO_CARACTERISTICAS.CLAVE 
                                                                    AND TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.ARCHIVADO = 0
                                                                    AND TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                                    AND TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.ID_PRODUCTO = " . $database->quote($id_producto) . "

                                                                WHERE
                                                                    TBL_NODUM_INVENTARIO_CARACTERISTICAS.ARCHIVADO = 0
                                                                    AND TBL_NODUM_INVENTARIO_CARACTERISTICAS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
        ")->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000003 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $producto["producto_secciones"] = $database->select("TBL_NODUM_PRODUCTO_SECCIONES", "*",
                                                                    [
                                                                        "ID_PRODUCTO" => $id_producto,
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ARCHIVADO" => 0,
                                                                        "ORDER" => ["ORDEN" => "ASC"]
                                                                    ]
        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000004 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        $producto["almacenes"] = $database->select("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", "*",
                                                                    [
                                                                        "ID_PRODUCTO" => $id_producto,
                                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                                        "ARCHIVADO" => 0
                                                                    ]
        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000005 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    });

    if($respuesta)
    {
        $response = [
                        "response"=>"success", 
                        "title" => "Datos obtenidos", 
                        "message"=>"¡Se ha obtenido correctamente la información del producto!",
                        "data" => [
                            "producto_datos_generales" => $producto["producto_datos_generales"],
                            "producto_categorias" => $producto["producto_categorias"],
                            "producto_caracteristicas" => $producto["producto_caracteristicas"],
                            "producto_secciones" => $producto["producto_secciones"],
                            "almacenes" => $producto["almacenes"],
                            "producto_servicio" => $producto["producto_servicio"]
                        ]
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
                                    "RUTA_SERVICIO" => "GET::/producto_by_id/",
                                    "UBICACION_ARCHIVO" => "nodum_productos.php",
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
                            "title" => "Error en la obtención del producto",
                            "message" => "No se pudo obtener la información del producto. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_single_producto_by_id");


// ================ GET PRODUCTO BY SKU =================
$router->map('GET', "$entidad/producto_by_sku/", function() {
    global $database, $INSTANCIA;

    $response = array();
    $sku = trim($_REQUEST["sku"]);
    $producto = array();

    $id_lista_precios = trim($_REQUEST["id_lista_precios"]);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $sku, $id_lista_precios, &$response, &$producto) 
    {
        if(!isset($_REQUEST["sku"]) || empty(trim($_REQUEST["sku"]))) 
        {
            $codigo_error = "NDP-000003";
            $mensaje_error = "No se han recibido parámetros";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }

        $producto = $database->get( "TBL_NODUM_INVENTARIO_PRODUCTOS", "*",
                                        [
                                            "SKU" => $sku,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]

        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000004 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$producto) 
        {
            $codigo_error = "NDP-000004";
            $mensaje_error = "No se encontró un producto con el SKU especificado.";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }

        $producto["PRECIO_LISTA"] = $database->get( "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS", "PRECIO",
                                                        [
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ID_PRODUCTO" => $producto["ID"],
                                                            "ID_LISTA_PRECIOS" => $id_lista_precios,
                                                            "ARCHIVADO" => 0
                                                        ]

        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000204 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        
        //$producto["PRECIO_LISTA"] = $producto["PRECIO_LISTA"]?? 0.00;

        return true;
    }, true);
    
    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos exitosamente!",
                        "message" => "Se ha obtenido correctamente la información del producto mediante el SKU",
                        "data" => $producto
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, &$response)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => "CONSULTA SQL",
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/producto_by_sku/",
                                    "UBICACION_ARCHIVO" => "nodum_productos.php",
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
                            "message" => "No se pudo concretar la mudanza de datos de la instancia <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención de datos",
                            "message" => "No se pudo obtener la información del producto de la base de datos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_single_producto_sku");

// ================ UPLOAD IMAGEN PRODUCTO =================
$router->map('POST', "$entidad/upload_by_name/", function(){
    global $database, $TOKEN, $INSTANCIA, $global_repopath;

    $output_dir = $global_repopath . "/nodum/inventario-productos";

    if(isset($_FILES["myFile"])){
        $response = array();

        if(!is_array($_FILES["myFile"]["name"]))
        {
            set_time_limit(0);

            // DEFAULT NAME
            $file = $_FILES["myFile"]["name"];

            // CHANGE NAME
            if(isset($_REQUEST["name"]) && $_REQUEST["name"] != "") 
            {
                $file = $_REQUEST["name"];
            }

            // VALIDATE NAME
            if($file == "") 
            {
                $response = [ 
                                "response" => "error",
                                "title" => "Error al guardar el archivo",
                                "message" => "No se pudo guardar el archivo"
                            ];               
                echo json_encode($response);
                die();
            }

            // FORMAT NAME
            $fileName = str_replace(" ", "_", $file);
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            $fileName = str_replace(".webp", "", $fileName);
            $fileName = $fileName . md5(date("YmdHisu").uniqid()) . "." . $ext;

            // CHECK IF FILE EXISTS
            if(file_exists($output_dir . "/" . $fileName)) 
            {                
                $response = [ 
                                "response" => "error",
                                "title" => "Error al guardar el archivo",
                                "message" => "El archivo ya existe"
                            ];     
                echo json_encode($response);
                die();
            }

            $moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

            if($moved) 
            {                
                $response = [ 
                                "response" => "success",
                                "title" => "Error al guardar el archivo",
                                "message" => "El archivo se ha guardado correctamente",
                                "data" => $fileName
                            ];    
                echo json_encode($response);
            } 
            else 
            {
                $response = [ 
                                "response" => "error",
                                "title" => "Error al guardar el archivo",
                                "message" => "No se guardó el archivo: ".  $output_dir . "/" . $fileName
                            ];  
                echo json_encode($response);
            }
        } 
        else 
        {            
            $response = [ 
                "response" => "error",
                "title" => "Error al guardar el archivo",
                "message" => "No se aceptan multiples archivos"
            ];  
            echo json_encode($response);
            die();
        }
    }
}, $entidad."upload_by_name");

// ================ GET ALL PRODUCTOS ================= 
$router->map( 'GET', "$entidad/all_productos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];
    $proveedor = $_REQUEST["proveedor"];
    $almacen = $_REQUEST["almacen"];
    $estado = $_REQUEST["estado"];
    $sin_precio = $_REQUEST["sin_precio"] ?? false;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$busqueda, &$proveedor, &$almacen, &$estado, &$sin_precio, &$total_productos, &$lista_productos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $pagina, $registros_pagina)
    {
        //Implementación dinámica de condiciones de la consulta
        $where = "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO = 0 ";
        
        if($pagina && $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' && $pagina != '' && $registros_pagina != '') 
        {
            $limit = " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
        }
        else
        {
            $limit = "";
        }

        if($busqueda != 'null' && $busqueda != '') 
        {
            $where .= ( "AND (".
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_CATEGORIA.CLAVE_INTERNA_CATEGORIA LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_CATEGORIA.NOMBRE_CORTO_CATEGORIA LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_CATEGORIA.NOMBRE_LARGO_CATEGORIA LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        ") "
            );
        }
        
        if($proveedor != 'null' && $proveedor != '' && $proveedor != null) 
        {
            $where .= " AND TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = " . $database->quote($proveedor);
        }

        if($almacen != 'null' && $almacen != '' && $almacen != null) 
        {
            $where .= " AND TBL_NODUM_INVENTARIO_ALMACENES.ID = " . $database->quote($almacen);
        }

        if($estado != 'null' && $estado != '' && $estado != null) 
        {
            $where .= " AND TBL_NODUM_INVENTARIO_PRODUCTOS.PUBLICAR = " . $database->quote($estado);
        }

        if($sin_precio === true || $sin_precio === 'true' || $sin_precio === '1' || $sin_precio === 1) 
        {
            $where .= " AND (TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA = 0 OR TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA IS NULL)";
        }

        $lista_productos = $database->query("SELECT 
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.ID,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.SKU,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR AS PROVEEDOR,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.IMAGEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.COSTO_REFERENCIA AS ALMACEN_COSTO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_REFERENCIA AS ALMACEN_PRECIO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_ALMACENES.ID AS ID_ALMACEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID AS ID_PRODUCTO_ALMACEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS AS EXISTENCIAS,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.PUBLICAR,

                                                CONCAT('[', GROUP_CONCAT(CONCAT('{\"ID\":\"',  TBL_NODUM_INVENTARIO_CATEGORIA.ID, '\",\"CLAVE_CATEGORIA\":\"',TBL_NODUM_INVENTARIO_CATEGORIA.CLAVE_INTERNA_CATEGORIA, '\"', '}') SEPARATOR ','), ']') AS CATEGORIAS
                                                FROM TBL_NODUM_INVENTARIO_PRODUCTOS

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_PRODUCTO
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ARCHIVADO = 0

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_CATEGORIA ON TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_CATEGORIA = TBL_NODUM_INVENTARIO_CATEGORIA.ID
                                                    AND TBL_NODUM_INVENTARIO_CATEGORIA.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_CATEGORIA.ARCHIVADO = 0

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_ALMACENES ON TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = TBL_NODUM_INVENTARIO_ALMACENES.ID
                                                    AND TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO = 0

                                                WHERE
                                                    ".$where."
                                                    
                                                GROUP BY 
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.ID,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.SKU,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.IMAGEN,
                                                    TBL_NODUM_INVENTARIO_ALMACENES.ID
                                                ORDER BY TBL_NODUM_INVENTARIO_PRODUCTOS.ID DESC

                                                ".$limit.";

        ")->fetchAll(PDO::FETCH_ASSOC);
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $lista_productos = array_map(function($producto) {
           $producto['CATEGORIAS'] = json_decode($producto['CATEGORIAS'], true);
           return $producto;
        }, $lista_productos);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Productos obtenidos correctamente",
                        "message" => "Se obtuvieron todos los productos",
                        "data" => $lista_productos,
                        "TOTAL_REGISTROS" => count($lista_productos),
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
                                    "RUTA_SERVICIO" => "GET::/all_productos/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al obtener los productos",
                            "message" => "No se pudo obtener la lista de productos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener lps productos",
                            "message" => "No se pudo obtener la lista de productos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));


}, $entidad."get_all_productos");

// =============== INSERTAR NUEVO PRODUCTO ==================
$router->map('POST', "$entidad/producto/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_nuevo_producto = null;

    $result_transaction = $database->action(function($database) use ($INSTANCIA, &$data, &$codigo_error, &$mensaje_error, &$tipo_error,&$id_nuevo_producto, $USUARIO)
    {
        $producto_datos_generales = $data["PRODUCTO_DATOS_GENERALES"];
        $producto_categorias = $data["PRODUCTO_CATEGORIAS"];
        $producto_caracteristicas = $data["PRODUCTO_CARACTERISTICAS"];
        $producto_almacenes = $data["ALMACENES"];
        $agotado = isset($producto_datos_generales['PRODUCTO_AGOTADO'])
                ? (int) !!$producto_datos_generales['PRODUCTO_AGOTADO']
                : 0;

        if ($agotado !== 0 && $agotado !== 1) {
            $codigo_error = "NDP-000003";
            $mensaje_error = "El campo 'PRODUCTO_AGOTADO' debe ser 0 o 1.";
            $tipo_error = "VALOR INVÁLIDO";
            return false;
        }

        if( !isset($producto_datos_generales)) 
        {
            $codigo_error = "NDP-000004";
            $mensaje_error = "No se han recibido parámetros del producto";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }

        $camposNumericos = [
            "PRECIO_REFERENCIA" => "Precio de referencia",
            "COSTO_REFERENCIA" => "Costo de referencia",
            "PESO_KG" => "Peso (KG)",
            "ALTO_CM" => "Alto (CM)",
            "ANCHO_CM" => "Ancho (CM)",
            "LARGO_CM" => "Largo (CM)",
        ];

        foreach ($camposNumericos as $campo => $nombre) {
            if (isset($producto_datos_generales[$campo])) {
                $valor = floatval($producto_datos_generales[$campo]);
                if ($valor < 0) {
                    $codigo_error = "NDP-000005";
                    $mensaje_error = "El campo \"$nombre\" no puede ser negativo.";
                    $tipo_error = "VALOR INVÁLIDO";
                    return false;
                }
            }
        }

        $es_tarjeta_regalo = isset($producto_datos_generales['ES_TARJETA_REGALO'])
                ? (int) !!$producto_datos_generales['ES_TARJETA_REGALO']
                : 0;

        $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_PROVEEDOR" => $producto_datos_generales["ID_PROVEEDOR"] ?? null,
                                "ID_EXTERNO" => $producto_datos_generales["ID_EXTERNO"],
                                "SKU" => trim($producto_datos_generales["SKU"] ?? ''),
                                "NOMBRE_PRODUCTO" => $producto_datos_generales["NOMBRE_PRODUCTO"] ?? '',
                                "DESCRIPCION" => $producto_datos_generales["DESCRIPCION"] ?? '',
                                "IMAGEN" => $producto_datos_generales["IMAGEN"] ?? '',
                                "RESTRINGIDO" => $producto_datos_generales["ES_RESTRINGIDO"] ?? "NO",
                                "USUARIO_CREACION" => $USUARIO,
                                "PRECIO_REFERENCIA" => $producto_datos_generales["PRECIO_REFERENCIA"] ?? 0,
                                "COSTO_REFERENCIA" => $producto_datos_generales["COSTO_REFERENCIA"] ?? 0,
                                "PESO_KG" => isset($producto_datos_generales["PESO_KG"]) ? floatval($producto_datos_generales["PESO_KG"]) : null,
                                "ALTO_CM" => isset($producto_datos_generales["ALTO_CM"]) ? floatval($producto_datos_generales["ALTO_CM"]) : null,
                                "ANCHO_CM" => isset($producto_datos_generales["ANCHO_CM"]) ? floatval($producto_datos_generales["ANCHO_CM"]) : null,
                                "LARGO_CM" => isset($producto_datos_generales["LARGO_CM"]) ? floatval($producto_datos_generales["LARGO_CM"]) : null,
                                "PUBLICAR" => $producto_datos_generales["PUBLICAR"] ?? 0,
                                "PRODUCTO_AGOTADO" => $agotado,
                                "ES_TARJETA_REGALO" => $es_tarjeta_regalo,
                            ]
        );
        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000006 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_nuevo_producto = $database->id();

        foreach($producto_categorias as $categoria) 
        {
            if($categoria["OPERACION"] == "INSERTAR") 
            {
                if($categoria["ID_CATEGORIA"] == null || $categoria["ID_CATEGORIA"] == '') 
                {
                    $codigo_error = "NDP-000005";
                    $mensaje_error = "Hay un problema con el ID de la categoría, no se ha elegido una opción válida";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;
                }

                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA",
                                    [
                                        "ID_PRODUCTO" => $id_nuevo_producto,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CATEGORIA" => intval($categoria["ID_CATEGORIA"]),
                                        "USUARIO_CREACION" => $USUARIO
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000007 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        foreach($producto_caracteristicas as $caracteristica) 
        {
            if($caracteristica["VALOR_CARACTERISTICA"] !== "" && $caracteristica["VALOR_CARACTERISTICA"] !== null && $caracteristica["VALOR_CARACTERISTICA"] !== "null")
            {
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS",
                                    [
                                        "ID_PRODUCTO" => $id_nuevo_producto,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_EXTERNO" => null,
                                        "ID_CARACTERISTICA" => $caracteristica["ID_CARACTERISTICA"],
                                        "DETALLE" => $caracteristica["VALOR_CARACTERISTICA"] ?? '',
                                        "USUARIO_CREACION" => $USUARIO
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000008 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        foreach($producto_almacenes as $almacen) 
        {
            if(filter_var($almacen["AGREGADO"], FILTER_VALIDATE_BOOLEAN)){
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                [
                                    "ID_PRODUCTO" => $id_nuevo_producto,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ALMACEN" => $almacen["ID"],
                                    "PRECIO_REFERENCIA" => $producto_datos_generales["PRECIO_REFERENCIA"] ?? 0,
                                    "COSTO_REFERENCIA" => $producto_datos_generales["COSTO_REFERENCIA"] ?? 0,
                                    "USUARIO_CREACION" => $USUARIO
                                ]
                );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000009 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        return true;
    });

    if(!$mensaje_error) 
    {
        $response = [
                        "response" => "success",
                        "title" => "Producto agregado exitosamente",
                        "message" => "Se ha creado correctamente un nuevo producto",
                        "id_producto" => $id_nuevo_producto
                    ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA) 
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/producto/",
                                    "UBICACION_ARCHIVO" => "nodum_inventario.php",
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
                "title" => "Error en la creación de un nuevo producto",
                "message" => "No se pudo concretar la creación de un nuevo producto: <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        } 
        else 
        {
            $response = [
                "response" => "error",
                "title" => "Error en la creación de un nuevo producto",
                "message" => "No se pudo concretar la creación de un nuevo producto <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "insert_producto");

// =============== ACTUALIZAR PRODUCTO ==================
$router->map( 'PUT', "$entidad/producto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $database->action(function($database) use ($INSTANCIA, &$data, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO)
    {
        $producto_datos_generales = $data["PRODUCTO_DATOS_GENERALES"];
        $producto_categorias = $data["PRODUCTO_CATEGORIAS"];
        $producto_caracteristicas = $data["PRODUCTO_CARACTERISTICAS"];
        $producto_almacenes = $data["ALMACENES"];
        $producto_impuestos = $data["IMPUESTOS_APLICADOS"];

        $agotado = isset($producto_datos_generales['PRODUCTO_AGOTADO'])
                ? (int) !!$producto_datos_generales['PRODUCTO_AGOTADO']
                : 0;

        $es_tarjeta_regalo = isset($producto_datos_generales['ES_TARJETA_REGALO'])
                ? (int) !!$producto_datos_generales['ES_TARJETA_REGALO']
                : 0;

        if ($agotado !== 0 && $agotado !== 1) {
            $codigo_error = "NDP-000003";
            $mensaje_error = "El campo 'PRODUCTO_AGOTADO' debe ser 0 o 1.";
            $tipo_error = "VALOR INVÁLIDO";
            return false;
        }

        if( !isset($producto_datos_generales)) 
        {
            $codigo_error = "NDP-000006";
            $mensaje_error = "No se han recibido parámetros de los productos";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }

        $camposNumericos = [
            "PRECIO_REFERENCIA" => "Precio de referencia",
            "COSTO_REFERENCIA" => "Costo de referencia",
            "PESO_KG" => "Peso (KG)",
            "ALTO_CM" => "Alto (CM)",
            "ANCHO_CM" => "Ancho (CM)",
            "LARGO_CM" => "Largo (CM)",
        ];

        foreach ($camposNumericos as $campo => $nombre) {
            if (isset($producto_datos_generales[$campo])) {
                $valor = floatval($producto_datos_generales[$campo]);
                if ($valor < 0) {
                    $codigo_error = "NDP-000005";
                    $mensaje_error = "El campo \"$nombre\" no puede ser negativo.";
                    $tipo_error = "VALOR INVÁLIDO";
                    return false;
                }
            }
        }

        $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_PROVEEDOR" => $producto_datos_generales["ID_PROVEEDOR"] ?? null,
                                "ID_EXTERNO" => $producto_datos_generales["ID_EXTERNO"],
                                "SKU" => trim($producto_datos_generales["SKU"] ?? ''),
                                "NOMBRE_PRODUCTO" => $producto_datos_generales["NOMBRE_PRODUCTO"] ?? '',
                                "DESCRIPCION" => $producto_datos_generales["DESCRIPCION"] ?? '',
                                "IMAGEN" => $producto_datos_generales["IMAGEN"] ?? '',
                                "RESTRINGIDO" => $producto_datos_generales["ES_RESTRINGIDO"] ?? "NO",
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                "PRECIO_REFERENCIA" => $producto_datos_generales["PRECIO_REFERENCIA"] ?? 0,
                                "COSTO_REFERENCIA" => $producto_datos_generales["COSTO_REFERENCIA"] ?? 0,
                                "PESO_KG" => isset($producto_datos_generales["PESO_KG"]) ? floatval($producto_datos_generales["PESO_KG"]) : null,
                                "ALTO_CM" => isset($producto_datos_generales["ALTO_CM"]) ? floatval($producto_datos_generales["ALTO_CM"]) : null,
                                "ANCHO_CM" => isset($producto_datos_generales["ANCHO_CM"]) ? floatval($producto_datos_generales["ANCHO_CM"]) : null,
                                "LARGO_CM" => isset($producto_datos_generales["LARGO_CM"]) ? floatval($producto_datos_generales["LARGO_CM"]) : null,
                                "PUBLICAR" => $producto_datos_generales["PUBLICAR"] ?? 0,
                                "PRODUCTO_AGOTADO" => $agotado,
                                "ES_TARJETA_REGALO" => $es_tarjeta_regalo,
                                "ID_PRODUCTO_SERVICIO" => isset($producto_datos_generales["ID_PRODUCTO_SERVICIO"]) && $producto_datos_generales["ID_PRODUCTO_SERVICIO"] !== "" ? $producto_datos_generales["ID_PRODUCTO_SERVICIO"] : null,
                                "ID_UNIDAD_MEDIDA" => isset($producto_datos_generales["ID_UNIDAD_MEDIDA"]) && $producto_datos_generales["ID_UNIDAD_MEDIDA"] !== "" ? $producto_datos_generales["ID_UNIDAD_MEDIDA"] : null,
                                "ID_OBJETO_IMPUESTO" =>  isset($producto_datos_generales["ID_OBJETO_IMPUESTO"]) && $producto_datos_generales["ID_OBJETO_IMPUESTO"] !== "" ? $producto_datos_generales["ID_OBJETO_IMPUESTO"] : null,
                            ],
                            [
                                "ID" => $producto_datos_generales["ID"],
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
        );
        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000009 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($producto_categorias as $categoria) 
        {
            if($categoria["OPERACION"] == "INSERTAR") 
            {
                if($categoria["ID_CATEGORIA"] == null || $categoria["ID_CATEGORIA"] == '') 
                {
                    $codigo_error = "NDP-000007";
                    $mensaje_error = "Hay un problema con el ID de la categoría, no se ha elegido una opción válida";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;
                }

                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA",
                                    [
                                        "ID_PRODUCTO" => $producto_datos_generales["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CATEGORIA" => intval($categoria["ID_CATEGORIA"]),
                                        "USUARIO_CREACION" => $USUARIO
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000010 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            elseif($categoria["OPERACION"] == "ACTUALIZAR")
            {
                if($categoria["ID_CATEGORIA"] == null || $categoria["ID_CATEGORIA"] == '') 
                {
                    $codigo_error = "NDP-000008";
                    $mensaje_error = "Hay un problema con el ID de la categoría, no se ha elegido una opción válida";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;
                }
                if($categoria["ID"] == null || $categoria["ID"] == '') 
                {
                    $codigo_error = "NDP-000009";
                    $mensaje_error = "Hay un problema con el ID al que se desea actualizar la categoria";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;
                }

                $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA",
                                    [
                                        "ID_CATEGORIA" => intval($categoria["ID_CATEGORIA"]),
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    [
                                        "ID" => $categoria["ID"],
                                        "ID_PRODUCTO" => $producto_datos_generales["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000011 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            elseif($categoria["OPERACION"] == "ELIMINAR")
            {
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA",
                                    [
                                        "ARCHIVADO" => "1",
                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                    ],
                                    [
                                        "ID" => $categoria["ID"],
                                        "ID_PRODUCTO" => $producto_datos_generales["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000012 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            else
            {
                $codigo_error = "NDP-000010";
                $mensaje_error = "Intento de vulneración de data detectado, no existe una operación como la que se intenta: ". $categoria["OPERACION"];
                $tipo_error = "VALIDACION OPERATIVA";
                return false;
            }
        }

        foreach($producto_caracteristicas as $caracteristica) 
        {
            if($caracteristica["ID"] !== "" && $caracteristica["ID"] !== null && $caracteristica["ID"] !== "null")
            {
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS",
                                    [
                                        "DETALLE" => $caracteristica["VALOR_CARACTERISTICA"] ?? '',
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                    ],
                                    [
                                        "CLAVE" => $caracteristica["ID"],
                                        "ID_INSTANCIA" => $INSTANCIA
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000013 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            else
            {
                if($caracteristica["VALOR_CARACTERISTICA"] !== "" && $caracteristica["VALOR_CARACTERISTICA"] !== null && $caracteristica["VALOR_CARACTERISTICA"] !== "null")
                {
                    $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS",
                                        [
                                            "ID_PRODUCTO" => $producto_datos_generales["ID"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_EXTERNO" => null,
                                            "ID_CARACTERISTICA" => $caracteristica["ID_CARACTERISTICA"],
                                            "DETALLE" => $caracteristica["VALOR_CARACTERISTICA"] ?? '',
                                            "USUARIO_CREACION" => $USUARIO,
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2]) 
                    {
                        $codigo_error = "BDP-000014 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }
        }

        foreach($producto_almacenes as $almacen) 
        {
            if (!$database->has("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", ["ID_PRODUCTO" => $producto_datos_generales["ID"], "ID_ALMACEN" => $almacen["ID"]])) {
                    
                if(filter_var($almacen["AGREGADO"], FILTER_VALIDATE_BOOLEAN)){

                    $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                        [
                            "ID_PRODUCTO" => $producto_datos_generales["ID"],
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_ALMACEN" => $almacen["ID"],
                            "PRECIO_REFERENCIA" => $producto_datos_generales["PRECIO_REFERENCIA"] ?? 0,
                            "COSTO_REFERENCIA" => $producto_datos_generales["COSTO_REFERENCIA"] ?? 0,
                            "USUARIO_CREACION" => $USUARIO
                        ]
                    );

                    $error_info = $database->error();
                    if($error_info[2]) 
                    {
                        $codigo_error = "BDP-000011 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }

            } else {
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                [
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                    "ARCHIVADO" => !filter_var($almacen["AGREGADO"], FILTER_VALIDATE_BOOLEAN)
                ],
                ["ID_PRODUCTO" => $producto_datos_generales["ID"], "ID_ALMACEN" => $almacen["ID"]]
                
                );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000011 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            //Verificar si existe el registro
                //Actualizar
            //else 
                //Insertar

            // if(filter_var($almacen["AGREGADO"], FILTER_VALIDATE_BOOLEAN)){                
            // }
        }

        if($producto_datos_generales["ID_OBJETO_IMPUESTO"] == '02')
        {
            foreach( $producto_impuestos as $almacen)
            {
                //Cuando se selecciona todos los almacenes se aplican los impuestos a todos los almacenes
                if($almacen["ALMACEN"] == "TODOS" && $almacen["ID_ALMACEN"] == "TODOS" && $almacen["OPERACION"] == "INSERTAR" && $almacen["ARCHIVADO"] =="0")
                {
                    
                    foreach($almacen["IMPUESTOS"] as $impuestos)
                    {
                        
                        $almacenes = $database->select("TBL_NODUM_INVENTARIO_ALMACENES",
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
                        
                        $impuestos_almacenes = $database->select("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                                                    "*",
                                                                    [
                                                                        "ID_PRODUCTO" => $producto_datos_generales["ID"],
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
                            
                            $database->insert("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_ALMACEN" => $insertar["ID"],
                                                    "CLAVE_IMPUESTO" => $impuestos["CLAVE_IMPUESTO"],
                                                    "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                    "ID_PRODUCTO" => $producto_datos_generales["ID"],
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
                            $database->update("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "CLAVE_TASA_O_CUOTA" => $impuestos["ID"],
                                                    "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                    "VALOR_ASIGNADO_IMPUESTO" => $impuestos["TASA_CUOTA_SELECTED"],
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ],
                                                [
                                                    "ID" => $actualizar["ID"],
                                                    "ID_PRODUCTO" => $producto_datos_generales["ID"],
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
                            $database->insert("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_ALMACEN" => $almacen["ID_ALMACEN"],
                                                    "CLAVE_IMPUESTO" => $impuestos["CLAVE_IMPUESTO"],
                                                    "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                    "ID_PRODUCTO" => $producto_datos_generales["ID"],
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
                            $database->insert("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_ALMACEN" => $almacen["ID_ALMACEN"],
                                                    "CLAVE_IMPUESTO" => $impuestos["CLAVE_IMPUESTO"],
                                                    "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                    "ID_PRODUCTO" => $producto_datos_generales["ID"],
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
                            $database->update("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "CLAVE_TASA_O_CUOTA" => $impuestos["ID"],
                                                    "VALOR_ASIGNADO_IMPUESTO" => $impuestos["TASA_CUOTA_SELECTED"],
                                                    "TIPO_FACTOR" => $impuestos["TIPO_FACTOR"],
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ],
                                                [
                                                    "ID" => $impuestos["ID_IMPUESTO"],
                                                    "ID_PRODUCTO" => $producto_datos_generales["ID"],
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
                            $database->update("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "ARCHIVADO" => 1,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ],
                                                [
                                                    "ID" => $impuestos["ID_IMPUESTO"],
                                                    "ID_PRODUCTO" => $producto_datos_generales["ID"],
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
                            $database->update("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "ARCHIVADO" => 1,
                                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                                ],
                                                [
                                                    "ID" => $impuestos["ID_IMPUESTO"],
                                                    "ID_PRODUCTO" => $producto_datos_generales["ID"],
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
            $database->update("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                [
                                    "ARCHIVADO" => 1,
                                ],
                                [
                                    "ID_PRODUCTO" => $producto_datos_generales["ID"],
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
    });

    if(!$mensaje_error) 
    {
        $response = [
                        "response" => "success",
                        "title" => "Producto actualizado exitosamente",
                        "message" => "Se ha realizado la actualización del producto de forma correcta"
                    ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA) 
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/producto/",
                                    "UBICACION_ARCHIVO" => "nodum_inventario.php",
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
                            "title" => "Error en la actualización del producto",
                            "message" => "No se pudo concretar la creación de un nuevo producto <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                        ];
        } 
        else 
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la actualización del producto",
                            "message" => "No se pudo concretar la actualización del producto: <br> CODIGO: <b>" . $codigo_error . "</b> <br>Mensaje: <b>" . $mensaje_error . "</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."update_producto");

// =============== DESACTIVAR (ELIMINAR) PRODUCTO ==================
$router->map( 'DELETE', "$entidad/delete_producto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_producto = $_REQUEST["ID"];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$INSTANCIA, $id_producto, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error) 
    {
        if(!isset($id_producto) || empty(trim($id_producto))) 
        {
            $codigo_error = "NDP-000011";
            $mensaje_error = "No se ha proporcionado un ID de producto";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;            
        }

        $sku = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "SKU",
                            [
                                "ID" => $id_producto,
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000044 | " . $error_info[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                            [
                                "ARCHIVADO" => "1",
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                "SKU" => Medoo\Medoo::raw("CONCAT(:sku, ' || Eliminado el ', NOW())",
                                    [
                                        ":sku" => $sku
                                    ]
                                )
                            ],
                            [
                                "ID" => $id_producto
                            ]
        );

        $error_info = $database->error();        
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000015 | " . $error_info[1];
            $mensaje_error = $database->error()[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response"=>"success", 
                        "title" => "¡Desactivación completada!", 
                        "message"=>"¡Se ha desactivado correctamente el producto!"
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
                                    "RUTA_SERVICIO" => "DELETE::/delete_producto/",
                                    "UBICACION_ARCHIVO" => "nodum_productos.php",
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
                            "title" => "¡Error al desactivar el producto!",
                            "message" => "No se pudo desactivar el producto <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al desactivar el producto!",
                            "message" => "No se pudo desactivar el producto <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."delete_producto");

// ================ GET PRECIOS POR CLIENTE POR ID PRODUCTO ================= 
$router->map( 'GET', "$entidad/producto/precios_por_cliente/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_producto = $_REQUEST["id_producto"];
    
    
    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$precios_clientes, $id_producto) 
    {
        if(empty($id_producto))
        {
            $codigo_error = "NDP-000012";
            $mensaje_error = "No se ha recibido el id_producto parámetros";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $precios_clientes = $database -> select("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
            [
                "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"]
            ],
            [
                "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID",
                "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.PRECIO_PERSONALIZADO",
                "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_CLIENTE",
                "TBL_NODUM_COMERCIAL_CLIENTES.NOMBRE",
                "TBL_NODUM_COMERCIAL_CLIENTES.EMAIL",
                "TBL_NODUM_COMERCIAL_CLIENTES.TELEFONO_1" 
            ],
            [
                "AND" => [
                    "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ARCHIVADO" => 0,
                    "TBL_NODUM_COMERCIAL_CLIENTES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE.ID_PRODUCTO" => $id_producto
                    ]
            ]);

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000016 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
    }, true);
        
    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Precios por cliente",
                        "message" => "Precios por cliente del producto con el ID ". $id_producto,
                        "data" => $precios_clientes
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
                                    "RUTA_SERVICIO" => "/instancia/mudar_datos/proceso_0/",
                                    "UBICACION_ARCHIVO" => "kubotix_soporte.php",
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
                            "title" => "Error al obtener los precios por cliente",
                            "message" => "No se pudieron encontrar los precios que contienen este producto: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los precios por cliente",
                            "message" => "No se pudieron encontrar los precios que contienen este producto: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
                
    print_r(json_encode($response));

}, $entidad."get_all_precios_cliente");

// ******************************************************************************************
// ************************** CARACTERISTICAS PRODUCTOS *************************************
// ******************************************************************************************

// =============== INSERT CARACTERISTICA ==================
$router->map( 'POST', "$entidad/caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $caracteristica = file_get_contents('php://input');
    $caracteristica = json_decode($caracteristica, true);

    $id_caracteristica = 0;
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($caracteristica, &$id_caracteristica, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {
        if(!isset($caracteristica["CARACTERISTICA"]) || empty($caracteristica["CARACTERISTICA"]))
        {
            $codigo_error = "NDP-000013";
            $mensaje_error = "La característica no puede estar vacía.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        if(!isset($caracteristica["DESCRIPCION"]) || empty($caracteristica["DESCRIPCION"]))
        {
            $codigo_error = "NDP-000017";
            $mensaje_error = "La descripción de la característica no puede estar vacía.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        $resultado = $database -> insert(   "TBL_NODUM_INVENTARIO_CARACTERISTICAS",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "CARACTERISTICA" => $caracteristica["CARACTERISTICA"],
                                                    "DESCRIPCION" => $caracteristica["DESCRIPCION"],
                                                    "USUARIO_CREACION" => $USUARIO,
                                                    "FECHA_CREACION" => Medoo\Medoo::raw('CURRENT_TIMESTAMP'),
                                                ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $id_caracteristica = $database -> id();
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response"=> "success", 
                        "title" => "¡Característica creada correctamente!", 
                        "message"=> "Tu característica fue creada exitosamente con la CLAVE <br><strong>".$id_caracteristica."</strong>"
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
                                    "RUTA_SERVICIO" => "GET::/caracteristica/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al crear la característica",
                            "message" => "No se pudo concretar la creacion de la característica debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al crear la característica",
                            "message" => "No se pudo concretar la creacion de la característica debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_insert_caracteristica");

// =============== GET ALL CARACTERISTICAS ==================
$router->map( 'GET', "$entidad/all_caracteristicas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$busqueda, &$lista_caracteristicas, &$num_cuentas, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $pagina, $registros_pagina)
    {
        //Implementación dinámica de condiciones de la consulta
        $where = [
                    "TBL_NODUM_INVENTARIO_CARACTERISTICAS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_INVENTARIO_CARACTERISTICAS.ARCHIVADO" => "0",
                    "ORDER" => ["TBL_NODUM_INVENTARIO_CARACTERISTICAS.CLAVE" => "DESC"]
                ];
        
        if($pagina != 'null' && $registros_pagina != 'null' ) 
        {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }
        if($busqueda != 'null' && $busqueda != "" )
        {
            $where["OR"] = [
                "TBL_NODUM_INVENTARIO_CARACTERISTICAS.CLAVE[~]" => $busqueda,
                "TBL_NODUM_INVENTARIO_CARACTERISTICAS.CARACTERISTICA[~]" => $busqueda,
                "TBL_NODUM_INVENTARIO_CARACTERISTICAS.DESCRIPCION[~]" => $busqueda,
            ];
        }
        $lista_caracteristicas = $database->select(  "TBL_NODUM_INVENTARIO_CARACTERISTICAS","*",$where);
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000018 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $num_cuentas = count($lista_caracteristicas);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_caracteristicas;
        $response["NUM_CARACTERISTICAS"] = $num_cuentas;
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
                                    "RUTA_SERVICIO" => "GET::/all_caracteristicas/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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

}, $entidad."_get_all_caracteristicas");

// =============== UPDATE CARACTERISTICA BY CLAVE ==================
$router->map( 'PUT', "$entidad/caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $caracteristica = file_get_contents('php://input');
    $caracteristica = json_decode($caracteristica, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($caracteristica, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {
        $caracteristica_existente = $database->has("TBL_NODUM_INVENTARIO_CARACTERISTICAS", ["CLAVE" => $caracteristica["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000019 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$caracteristica_existente)
        {
            $codigo_error = "NDP-000014";
            $mensaje_error = "La característica con CLAVE: " . $caracteristica["ID"] . " no existe o ha sido eliminada anteriormente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        $database -> update(   "TBL_NODUM_INVENTARIO_CARACTERISTICAS",
                                [
                                    "CARACTERISTICA" => $caracteristica["CARACTERISTICA"],
                                    "DESCRIPCION" => $caracteristica["DESCRIPCION"],
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "CLAVE" => $caracteristica["ID"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000020 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = ["response"=>"success", "title" => "¡Característica actualizada correctamente!", 
                    "message"=>"La característica fue actualizada exitosamente."];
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
                                    "RUTA_SERVICIO" => "PUT::/caracteristica/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al actualizar la característica",
                            "message" => "No se pudo concretar la actualización de la característica debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar la característica",
                            "message" => "No se pudo concretar la actualización de la característica debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_update_caracteristica");

// =============== DELETE LÓGICO CARACTERISTICA BY CLAVE ==================
$router->map('DELETE', "$entidad/caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_caracteristica = $_REQUEST['ID'];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $id_caracteristica, $INSTANCIA, $USUARIO) 
    {
        $caracteristica_existente = $database->has("TBL_NODUM_INVENTARIO_CARACTERISTICAS", ["CLAVE" => $id_caracteristica, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000021 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$caracteristica_existente)
        {
            
            $codigo_error = "NDP-000015";
            $mensaje_error = "La característica con CLAVE: " . $id_caracteristica . " no existe o ha sido eliminada anteriormente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        $database -> update( "TBL_NODUM_INVENTARIO_CARACTERISTICAS",
                                            [
                                                "ARCHIVADO" => "1",
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                'CLAVE' => $id_caracteristica
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000022 | ".$error_info[1];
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
                        "title" => "¡Característica eliminada correctamente!", 
                        "message"=>"La característica fue eliminada con éxito.", 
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
                                    "RUTA_SERVICIO" => "DELETE::/caracteristica/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al eliminar la característica",
                            "message" => "No se pudo concretar la eliminación de la característica debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar la característica",
                            "message" => "No se pudo concretar la eliminación de la característica debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_delete_característica_by_clave");

// ================ GET PRODUCTO CARACTERISTICAS BY ID ================= 
$router->map('GET', "$entidad/producto/caracteristicas_by_id/", function () {
    global $database, $INSTANCIA, $USUARIO;

    // Inicialización de la respuesta y manejo de errores
    $response = [];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $id_producto = $_REQUEST["id_producto"];

    $respuesta = $database->action(function($database) use ($INSTANCIA, &$response, $id_producto, &$codigo_error, &$mensaje_error, &$tipo_error) {
        
        if(empty($id_producto)) 
        {
            $codigo_error = "NDP-000015";
            $mensaje_error = "No se ha proporcionado un ID de producto válido.";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }

            $totales = $database->query("SELECT
                                            COALESCE(TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.CLAVE, 'N/A') AS ID_CARACTERISTICA_ASIGNADA,
                                            TBL_NODUM_INVENTARIO_CARACTERISTICAS.CLAVE AS ID_CARACTERISTICA,
                                            TBL_NODUM_INVENTARIO_CARACTERISTICAS.CARACTERISTICA AS NOMBRE_CARACTERISTICA, 
                                            TBL_NODUM_INVENTARIO_CARACTERISTICAS.DESCRIPCION AS DESCRIPCION_CARACTERISTICA,
                                            COALESCE(TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.DETALLE, '') AS VALOR_CARACTERISTICA
                                        FROM TBL_NODUM_INVENTARIO_CARACTERISTICAS
                                        LEFT JOIN TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS 
                                            ON TBL_NODUM_INVENTARIO_CARACTERISTICAS.CLAVE = TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.ID_CARACTERISTICA
                                            AND TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.ARCHIVADO = 0
                                            AND TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS.ID_PRODUCTO = " . $database->quote($id_producto) . "
                                        WHERE TBL_NODUM_INVENTARIO_CARACTERISTICAS.ARCHIVADO = 0
                                            AND TBL_NODUM_INVENTARIO_CARACTERISTICAS.ID_INSTANCIA = " . $INSTANCIA)->fetchAll();

            if($database->error()[2]) 
            {
                $codigo_error = "BDP-000023 |".$database->error()[1];
                $mensaje_error = $database->error()[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(empty($totales)) 
            {
                $codigo_error = "NDP-000016";
                $mensaje_error = "No se encontraron características para el producto con el ID especificado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            return $totales;
        
    }, true);

    if(!$respuesta) 
    {
        $respuesta_log_errores = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, &$response, &$tipo_error) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", 
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "TIPO" => $tipo_error,
                                "CODIGO" => $codigo_error,
                                "DESCRIPCION" => $mensaje_error,
                                "RUTA_SERVICIO" => "/producto/caracteristicas_by_id/",
                                "UBICACION_ARCHIVO" => "nodum_productos.php",
                                "USUARIO_INCIDENCIA" => $USUARIO
                            ]);

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-000024 |".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_error = $database->id();
            $response = [
                            "response" => "error",
                            "title" => "¡Error al obtener características!",
                            "message" => "Hubo un problema interno al intentar obtener las características del producto.<br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador y facilite el número de seguimiento: </strong><span class='font-size-h4 text-dark'>" . $id_error . "</span>"
                        ];
            return true;
        }, true);

        if(!$respuesta_log_errores) 
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al obtener características!",
                            "message" => "No se pudo registrar el error en la base de datos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    } 
    else 
    {
        $response = [
                        "response" => "success",
                        "tilte" => "Características del producto obtenidas",
                        "message" => "Las caracteristicas fueron obtenidas con éxito",
                        "data" => $respuesta
                    ];
    }

    print_r(json_encode($response));
}, $entidad . "get_producto_caracteristicas");

// =============== CREAR Y ACTUALIZAR CARACTERISTICA A UN PRODUCTO ==================
$router->map('POST', "$entidad/producto/caracteristica/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $caracteristicas = file_get_contents('php://input');
    $caracteristicas = json_decode($caracteristicas, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $response = [];

    $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$caracteristicas, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_producto, &$response) 
    {
        if(empty($caracteristicas) || !is_array($caracteristicas)) {
            $codigo_error = "NDP-000017";
            $mensaje_error = "No se proporcionaron características válidas.";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }

        $ultimo_id = $database->query("SELECT MAX(ID) as max_id FROM TBL_NODUM_INVENTARIO_PRODUCTOS")->fetch();
        
        $id_producto = $ultimo_id['max_id'] + 1;

        foreach ($caracteristicas as $c) 
        {
                if(!isset($c["ID_CARACTERISTICA"], $c["VALOR_CARACTERISTICA"], $c["ID_CARACTERISTICA_ASIGNADA"])) {
                    $codigo_error = "NDP-000018";
                    $mensaje_error = "Formato de característica inválido.";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;
                }

                if($c["VALOR_CARACTERISTICA"] !== "") {
                    if($c["ID_CARACTERISTICA_ASIGNADA"] == "N/A") {
                        $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS", [
                            "ID_PRODUCTO" => $id_producto,
                            "ID_CARACTERISTICA" => $c["ID_CARACTERISTICA"],
                            "DETALLE" => $c["VALOR_CARACTERISTICA"],
                        ]);
                    } else {
                        $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS", [
                            "DETALLE" => $c["VALOR_CARACTERISTICA"],
                        ], ["ID" => $c["ID_CARACTERISTICA_ASIGNADA"]]);
                    }

                    if($database->error()[2]) 
                    {
                        $codigo_error = "BDP-000025 |".$database->error()[1];
                        $mensaje_error = $database->error()[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
        }
        
        return true;
    });

    if($respuesta) {
        $response = [
            "response" => "success",
            "message" => "Se ha modificado correctamente las caracteristicas del producto."
        ];
    } 
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, &$response, &$tipo_error) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "/producto/caracteristica/",
                                    "UBICACION_ARCHIVO" => "nodum_productos.php",
                                    "USUARIO_INCIDENCIA" => $USUARIO
                                ]);

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-000026 |".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_error = $database->id();
            $response = [
                "response" => "error",
                "title" => "¡Error al insertar las características!",
                "message" => "Hubo un problema interno al intentar insertar las características del producto.<br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador y facilite el número de seguimiento: </strong><span class='font-size-h4 text-dark'>" . $id_error . "</span>"
            ];
            return true;
        }, true);

        if(!$respuesta_log_errores) 
        {
            $response = [
                "response" => "error",
                "title" => "¡Error al insertar las características!",
                "message" => "No se pudo registrar el error en la base de datos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "insert_caracteristica_producto");

// ================ GET CATEGORIAS POR ID PRODUCTO ================= 
$router->map('GET', "$entidad/producto/categoria_by_id/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $response = array();
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_producto = $_REQUEST["id_producto"];        

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$response, $id_producto, &$codigo_error, &$mensaje_error, &$tipo_error, &$categorias) {
        
        if(empty($id_producto)) 
        {            
            $codigo_error = "NDP-000019";
            $mensaje_error = "No se ha proporcionado un id producto válido.";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }
        
        
        $categorias = $database->query("SELECT
                                                TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_CATEGORIA,
                                                TBL_NODUM_INVENTARIO_CATEGORIA.NOMBRE_CORTO_CATEGORIA                                            
                                            FROM 
                                                TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA                
                                            INNER JOIN 
                                                TBL_NODUM_INVENTARIO_CATEGORIA 
                                            ON 
                                                TBL_NODUM_INVENTARIO_CATEGORIA.ID = TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_CATEGORIA
                                                AND TBL_NODUM_INVENTARIO_CATEGORIA.ARCHIVADO = 0
                                            WHERE 
                                                TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ARCHIVADO = 0
                                            AND 
                                                TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_INSTANCIA = $INSTANCIA
                                            AND
                                                TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_PRODUCTO = " . $database->quote($id_producto)
        )->fetchAll();           

        return true;
    });

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "title" => "Categorias obtenidas",
            "message" => "Categorias del producto obtenidas exitosamente",
            "data" => $categorias
        ];
    } 
    else 
    {
        $respuesta_log_errores = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$response, &$tipo_error) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "/producto/categoria_by_id/",
                "UBICACION_ARCHIVO" => "nodum_productos.php",
                "USUARIO_INCIDENCIA" => $USUARIO
            ]);

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-000026 |".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_error = $database->id();
            $response = [
                "response" => "error",
                "title" => "¡Error al obtener categorías del producto!",
                "message" => "Hubo un problema interno al intentar obtener las categorías del producto.<br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador y facilite el número de seguimiento: </strong><span class='font-size-h4 text-dark'>" . $id_error . "</span>"
            ];
            return true;
        }, true);

        if(!$respuesta_log_errores) 
        {
            $response = [
                "response" => "error",
                "title" => "¡Error al obtener categorías del producto!",
                "message" => "No se pudo registrar el error en la base de datos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
            ];
        }
    }

    print_r(json_encode($response));

}, $entidad . "get_categoria_by_id");


// =============== ELIMINAR CATEGORIA DE PRODUCTO ==================
$router->map('DELETE', "$entidad/producto/delete_categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $id_categoria = $_REQUEST["id_categoria"];
    $id_producto = $_REQUEST["ID"];


    $respuesta = $database->action(function($database) use ($INSTANCIA, $id_categoria, $id_producto, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error) 
    {
        
        if(empty($id_categoria) || empty($id_producto)) 
        {
            $codigo_error = "NDP-000020";
            $mensaje_error = "No se ha proporcionado un id de producto o categoria válido.";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }
        
        $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA",
                            [
                                "ARCHIVADO" => "1",
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ],
                            [
                                "ID_PRODUCTO" => $id_producto,
                                "ID_CATEGORIA" => $id_categoria
                            ]
        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000027 |".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    });

    if($respuesta) 
    {
        $response = [
            "response" => "success", 
            "title" => "¡Desactivación completada!", 
            "message" => "¡Se ha desactivado correctamente la categoría del producto!"
        ];
    } 
    else
    {
        $respuesta_log_errores = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$response, &$tipo_error) 
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "/producto/delete_categoria/",
                "UBICACION_ARCHIVO" => "nodum_productos.php",
                "USUARIO_INCIDENCIA" => $USUARIO
            ]);

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-000028 |".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_error = $database->id();
            $response = [
                            "response" => "error",
                            "title" => "¡Error al desactivar la categoría del producto!",
                            "message" => "Hubo un problema interno al intentar desactivar la categoría del producto.<br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador y facilite el número de seguimiento: </strong><span class='font-size-h4 text-dark'>" . $id_error . "</span>"
                        ];
            return true;
        }, true);

        if(!$respuesta_log_errores) 
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Error al desactivar la categoría del producto!",
                            "message" => "No se pudo registrar el error en la base de datos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad . "delete_categoria_producto");


// **********************************************************************************
// ********************************* CATEGORIAS *************************************
// **********************************************************************************

// =============== GET ALL CATEGORIAS ==================
$router->map( 'GET', "$entidad/all_categorias/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$busqueda, &$lista_categorias, &$num_categorias, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $pagina, $registros_pagina)
    {
        //Implementación dinámica de condiciones de la consulta
        $where = [
                    "TBL_NODUM_INVENTARIO_CATEGORIA.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_INVENTARIO_CATEGORIA.ARCHIVADO" => "0",
                    "ORDER" => [
                                    "TBL_NODUM_INVENTARIO_CATEGORIA.CLAVE_INTERNA_CATEGORIA" => "DESC",
                                    "TBL_NODUM_INVENTARIO_CATEGORIA.FECHA_ACTUALIZACION" => "DESC"
                                ]
                ];
        
        if($pagina != 'null' && $registros_pagina != 'null' ) 
        {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        if($busqueda != 'null' && $busqueda != "" )
        {
            $where["OR"] = [
                "TBL_NODUM_INVENTARIO_CATEGORIA.ID[~]" => $busqueda,
                "TBL_NODUM_INVENTARIO_CATEGORIA.CLAVE_INTERNA_CATEGORIA[~]" => $busqueda,
                "TBL_NODUM_INVENTARIO_CATEGORIA.NOMBRE_CORTO_CATEGORIA[~]" => $busqueda,
                "TBL_NODUM_INVENTARIO_CATEGORIA.NOMBRE_LARGO_CATEGORIA[~]" => $busqueda,
            ];
        }

        $lista_categorias = $database->select(  "TBL_NODUM_INVENTARIO_CATEGORIA","*",$where);
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-00029 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $num_categorias = count($lista_categorias);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_categorias;
        $response["NUM"] = $num_categorias;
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
                                    "RUTA_SERVICIO" => "GET::/all_categorias/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al obtener las categorías",
                            "message" => "No se pudo obtener las categorías debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener las categorías",
                            "message" => "No se pudo obtener las categorías debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_get_all_categorias");

// =============== INSERT CATEGORIA ==================
$router->map( 'POST', "$entidad/categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $categoria = file_get_contents('php://input');
    $categoria = json_decode($categoria, true);

    $id_categoria = 0;
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$categoria, &$id_categoria, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {
        if(!isset($categoria["NOMBRE_CORTO_CATEGORIA"]) || empty($categoria["NOMBRE_CORTO_CATEGORIA"]))
        {
            $codigo_error = "NDP-000021";
            $mensaje_error = "El nombre corto de la categoría no puede estar vacío.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        if(!isset($categoria["NOMBRE_LARGO_CATEGORIA"]) || empty($categoria["NOMBRE_LARGO_CATEGORIA"]))
        {
            $codigo_error = "NDP-000022";
            $mensaje_error = "El nombre largo de la categoría no puede estar vacío.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        if(!isset($categoria["CLAVE_INTERNA_CATEGORIA"]) || empty($categoria["CLAVE_INTERNA_CATEGORIA"]))
        {
            $codigo_error = "NDP-000023";
            $mensaje_error = "La clave interna de la categoría no puede estar vacía.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        $database -> insert(   "TBL_NODUM_INVENTARIO_CATEGORIA",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "NOMBRE_CORTO_CATEGORIA" => $categoria["NOMBRE_CORTO_CATEGORIA"],
                                    "NOMBRE_LARGO_CATEGORIA" => $categoria["NOMBRE_LARGO_CATEGORIA"],
                                    "CLAVE_INTERNA_CATEGORIA" => $categoria["CLAVE_INTERNA_CATEGORIA"],
                                    "USUARIO_CREACION" => $USUARIO,
                                ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000030 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $id_categoria = $database -> id();
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response"=> "success", 
                        "title" => "¡Categoria creada correctamente!", 
                        "message"=> "Tu categoria fue creada exitosamente con la clave interna: <br><strong>".$id_categoria."</strong>"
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
                                    "RUTA_SERVICIO" => "GET::/categoria/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al crear la categoria",
                            "message" => "No se pudo concretar la creacion de la categoria debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al crear la categoria",
                            "message" => "No se pudo concretar la creacion de la categoria debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_insert_categoria");

// =============== UPDATE CATEGORIA BY ID ==================
$router->map( 'PUT', "$entidad/categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $categoria = file_get_contents('php://input');
    $categoria = json_decode($categoria, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($categoria, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {
        $categoria_existente = $database->has("TBL_NODUM_INVENTARIO_CATEGORIA", ["ID" => $categoria["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000031 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$categoria_existente)
        {
            $codigo_error = "NDP-000024";
            $mensaje_error = "La categoria con CLAVE: " . $categoria["ID"] . " no existe o ha sido eliminada anteriormente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        $database -> update(   "TBL_NODUM_INVENTARIO_CATEGORIA",
                                [
                                    "NOMBRE_CORTO_CATEGORIA" => $categoria["NOMBRE_CORTO_CATEGORIA"],
                                    "NOMBRE_LARGO_CATEGORIA" => $categoria["NOMBRE_LARGO_CATEGORIA"],
                                    "CLAVE_INTERNA_CATEGORIA" => $categoria["CLAVE_INTERNA_CATEGORIA"],
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID" => $categoria["ID"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000032 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = ["response"=>"success", "title" => "¡Categoria actualizada correctamente!", 
                    "message"=>"La categoria fue actualizada exitosamente."];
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
                                    "RUTA_SERVICIO" => "PUT::/caracteristica/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al actualizar la categoria",
                            "message" => "No se pudo concretar la actualización de la categoria debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar la categoria",
                            "message" => "No se pudo concretar la actualización de la categoria debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_update_categoria");

// =============== DELETE LÓGICO CATEGORIA BY ID ==================
$router->map('DELETE', "$entidad/categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_categoria = $_REQUEST['ID'];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $id_categoria, $INSTANCIA, $USUARIO) 
    {
        $caracteristica_existente = $database->has("TBL_NODUM_INVENTARIO_CATEGORIA", ["ID" => $id_categoria, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000033 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$caracteristica_existente)
        {
            
            $codigo_error = "NDP-000025";
            $mensaje_error = "La categoria con id: " . $id_categoria . " no existe o ha sido eliminada anteriormente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        $database -> update( "TBL_NODUM_INVENTARIO_CATEGORIA",
                                            [
                                                "ARCHIVADO" => "1",
                                                "FECHA_ARCHIVADO" => date("Y-m-d H:i:s"),
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                'ID' => $id_categoria
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000034 | ".$error_info[1];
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
                        "title" => "¡Categoria eliminada correctamente!", 
                        "message"=>"La categoria fue eliminada con éxito.", 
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
                                    "RUTA_SERVICIO" => "DELETE::/categoria/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al eliminar la categoría",
                            "message" => "No se pudo concretar la eliminación de la categoría debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar la categoría",
                            "message" => "No se pudo concretar la eliminación de la categoría debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_delete_categoria_by_id");

// *********************************************************************************
// ************************************ ALMACENES **********************************
// *********************************************************************************

// ==================== POST AGREGAR ALMACEN =====================
$router->map('POST', "$entidad/agregar_almacen/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id) 
    {    
        if(!$data) 
        {
            $codigo_error = "NDP-000026";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }    

        $database->insert("TBL_NODUM_INVENTARIO_ALMACENES", 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "CLAVE" => $data["CLAVE"],
                                    "NOMBRE_ALMACEN" => $data["NOMBRE_ALMACEN"],
                                    "DIRECCION_ALMACEN" => $data["DIRECCION_ALMACEN"],
                                    "TIPO_ALMACEN" => $data["TIPO_ALMACEN"],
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
            $codigo_error = "BDP-000035 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id = isset($data[0]["ID"]) ? $data[0]["ID"] : $database->id();
    
        return true;
    }, true);
    
    if (!$mensaje_error) 
    {
        $response = [
                        "response" => "success",
                        "title" => "El almacén se agregó correctamente",
                        "message" => "El almacén fue agregado exitosamente",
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
                                    "RUTA_SERVICIO" => "/agregar_almacen/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "Error crear el almacén",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error crear el almacén",
                            "message" => "No se logró crear el almacén: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad."post_agregar_almacen");

// ==================== GET ALMACEN BY ID =====================
$router->map( 'GET', "$entidad/almacen_by_id/", function() {
    global $database, $INSTANCIA, $USUARIO;
    
    $id_almacen = $_REQUEST['id'];
    
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, $id_almacen, &$almacen)
    {

        if(!$id_almacen) 
        {
            $codigo_error = "NDP-000027";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }    

        $almacen = $database -> select("TBL_NODUM_INVENTARIO_ALMACENES",                                                
                                                [
                                                    "TBL_NODUM_INVENTARIO_ALMACENES.ID",
                                                    "TBL_NODUM_INVENTARIO_ALMACENES.CLAVE",
                                                    "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                    "TBL_NODUM_INVENTARIO_ALMACENES.DIRECCION_ALMACEN",
                                                    "TBL_NODUM_INVENTARIO_ALMACENES.TIPO_ALMACEN"
                                                ],
                                                [
                                                    "OR" => 
                                                    [ // Permite buscar por ID o CLAVE_ALMACEN
                                                        "TBL_NODUM_INVENTARIO_ALMACENES.ID" => $id_almacen,
                                                        "TBL_NODUM_INVENTARIO_ALMACENES.CLAVE" => $id_almacen
                                                    ],
                                                    "TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO" => 0
                                                ]
                                        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDP-000036 | " . $error_info[1];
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
                        "title" => "Almacén obtenido correctamente",
                        "message" => "Todos los datos del almacén fueron obtenidas exitosamente",
                        "data" => $almacen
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
                                    "RUTA_SERVICIO" => "/almacen_by_id/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "Error al obtener los datos del almacén",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los datos del almacén",
                            "message" => "No se pudieron encontrar los datos del almacén: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad."get_almacen_by_id");

// ==================== EDITAR (ACTUALIZAR) ALMACEN =====================
$router->map('PUT', "$entidad/editar_almacen/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id) 
    {    
        if(!$data) 
        {
            $codigo_error = "NDP-000028";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }    

        $database->update("TBL_NODUM_INVENTARIO_ALMACENES", 
                                        [
                                            "CLAVE" => $data["CLAVE"],
                                            "NOMBRE_ALMACEN" => $data["NOMBRE_ALMACEN"],
                                            "DIRECCION_ALMACEN" => $data["DIRECCION_ALMACEN"],
                                            "TIPO_ALMACEN" => $data["TIPO_ALMACEN"],
                                            "FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()"),
                                            "USUARIO_ACTUALIZACION" => $USUARIO                                            
                                        ],
                                        [
                                            "ID" => $data["ID"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDP-000037 | " . $error_info[1];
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
            "title" => "Almacén actualizado",
            "message" => "Almacén actualizado exitosamente",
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
                                    "RUTA_SERVICIO" => "/editar_almacen/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "Error al editar el almacén",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al editar el almacén",
                            "message" => "No se logró actualizar el almacén: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));

}, $entidad."put_editar_almacen");

//  ==================== ELIMINADO LOGICO DE ALMACEN =====================
$router->map('PUT', "$entidad/eliminar_almacen/", function() {
    global $database, $INSTANCIA;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($data, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error) 
    {    
        
        if(!$data) 
        {
            $codigo_error = "NDP-000029";
            $mensaje_error = "No se han recibido datos";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
    
        $database->update("TBL_NODUM_INVENTARIO_ALMACENES", 
                                        [
                                            "ARCHIVADO" => 1
                                        ],
                                        [
                                            "ID" => $data["ID"],
                                            "ARCHIVADO" => 0,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
        );
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDP-000038 | " . $error_info[1];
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
            "title" => "Eliminación exitosa",
            "message" => "El almacén fue eliminado exitosamente",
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
                                    "RUTA_SERVICIO" => "/eliminar_almacen/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "Error al eliminar el almacén",
                            "message" => "No se pudo concretar la accion <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar el almacén",
                            "message" => "No se logró eliminar el almacén: <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."put_eliminar_almacen");

// ==================== GET ALL ALMACENES (INCLUYE CANTIDAD TOTAL DE REGISTROS) =====================
$router->map( 'GET', "$entidad/all_almacenes/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$total, &$data)
    {
        
        $data = $database->select(
                                    "TBL_NODUM_INVENTARIO_ALMACENES",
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
            $codigo_error = 'BDP-000039 | ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $total = count($data);

        return true;
    }, true);
    
    if ($respuesta)
    {                             
        $response = [
            "response" => "success", 
            "title" => "Datos obtenidos", 
            "message" => "Datos de catálogo.",
            "data" => [
                        "data" => $data, 
                        "total" => $total
                        ]                 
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
                                    "RUTA_SERVICIO" => "GET::/all_almacenes/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
}, $entidad."get_all_almacenes_inventario");

// =============== GET ALMACENES BY PRODUCTO==================
$router->map( 'GET', "$entidad/almacen/producto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $almacenes= [];

    $respuesta = $database->action(function($database) use (&$almacenes, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        if(isset($_REQUEST["precio"]) && $_REQUEST["precio"] === 'true') {
            $almacenes = $database->select("TBL_NODUM_INVENTARIO_ALMACENES", 
            [	"[>]TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN" => ["ID" => "ID_ALMACEN"]],
            [
                "TBL_NODUM_INVENTARIO_ALMACENES.ID",
                "TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA",
                "TBL_NODUM_INVENTARIO_ALMACENES.CLAVE",
                "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                "TBL_NODUM_INVENTARIO_ALMACENES.DIRECCION_ALMACEN",
                "TBL_NODUM_INVENTARIO_ALMACENES.TIPO_ALMACEN",
                "TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO",
                "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID (ID_ALMACEN_PRODUCTO)",
                "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO",
                "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_REFERENCIA",
                "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.COSTO_REFERENCIA",
                "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS"

            ], 
            [
                "TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA, 
                "TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO" => 0,
                "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO" => 0,
                "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $_REQUEST["id_producto"]

            ]);
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00040";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        } else {

            $almacenes = $database->select("TBL_NODUM_INVENTARIO_ALMACENES", "*", ["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00041";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
    
            foreach($almacenes as $key => $almacen){
                if($database->has("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",["ID_PRODUCTO" => $_REQUEST["id_producto"], "ID_ALMACEN" => $almacen["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" =>0])){
                    $almacenes[$key]["AGREGADO"] = true;
                }
                else{
                    $almacenes[$key]["AGREGADO"] = false;
                }
            }
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $almacenes;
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
                                    "RUTA_SERVICIO" => "GET::/nodum/inventario/almacen/producto/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                "message" => "No se pudo obtener los almacenes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "Error al obtener los almacenes",
                "message" => "No se pudo obtener los almacenes debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_get_all_almacenes_by_producto");

// =============== UPDATE PRECIO/COSTO ALMACEN ==================
$router->map( 'PUT', "$entidad/almacen/producto/asignar-precio/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $almacenes= [];

    $respuesta = $database->action(function($database) use ($data, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        if($database->has("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
            [
                "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                "ID_ALMACEN" => $data["ID_ALMACEN"],
                "ID_INSTANCIA" => $INSTANCIA, 
                "ARCHIVADO" => 0
            ]
        )){
            $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", [
                "PRECIO_REFERENCIA" =>  $data["PRECIO_REFERENCIA"],
                "COSTO_REFERENCIA" =>  $data["COSTO_REFERENCIA"]
            ],                 
            [
                "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                "ID_ALMACEN" => $data["ID_ALMACEN"],
                "ID_INSTANCIA" => $INSTANCIA, 
                "ARCHIVADO" => 0
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00042";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else {
            $codigo_error = "NDP-000030";
            $mensaje_error = "No se encontro el producto en el almacen para editar";
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "Producto en el almacén actualizado";
        $response["message"] = "Se asignaron los nuevos precios a los almacenes";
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
                                    "RUTA_SERVICIO" => "GET::/nodum/inventario/almacen/producto/asignar-precio",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                "title" => "Error al asignar el precio al almacén",
                "message" => "No se pudo actualizar el almacén debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "Error al asignar el precio al almacén",
                "message" => "No se pudo actualizar el almacén debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_update_precio_almacenes");

// =============== UPDATE EXISTENCIAS ALMACEN (SUMAR) ==================
$router->map( 'PUT', "$entidad/almacen/producto/sumar-existencias/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $almacenes= [];

    $respuesta = $database->action(function($database) use ($data, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO)
    {
        $almacen_producto = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
            "*",
            [
                "ID" => $data["ID_ALMACEN_PRODUCTO"],
                "ID_INSTANCIA" => $INSTANCIA, 
                "ARCHIVADO" => 0
            ]
        );

        if($almacen_producto){
            $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", [
                "EXISTENCIAS[+]" =>  $data["EXISTENCIAS"]
                // "COSTO_REFERENCIA" =>  $data["COSTO_REFERENCIA"]
            ],                 
            [
                "ID" => $data["ID_ALMACEN_PRODUCTO"],
                "ID_INSTANCIA" => $INSTANCIA, 
                "ARCHIVADO" => 0
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->insert("TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PRODUCTO_ALMACEN" =>  $data["ID_ALMACEN_PRODUCTO"],
                "TIPO_MOVIMIENTO" => "ENTRADA",
                "EXISTENCIA_ANTERIOR" => $almacen_producto["EXISTENCIAS"],
                "EXISTENCIA_NUEVA" => $almacen_producto["EXISTENCIAS"] + $data["EXISTENCIAS"],
                "CANTIDAD" => $data["EXISTENCIAS"],
                "USUARIO_MOVIMIENTO" => $USUARIO,
                "COMENTARIOS" => $data["COMENTARIO"] ? $data["COMENTARIO"] : null,
                "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()')
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00015";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else {
            $codigo_error = "NDP-00005";
            $mensaje_error = "No se encontro el producto en el almacen para añadir mercancía";
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "Mercancía añadida al almacén";
        $response["message"] = "Se asignó la nueva cantidad al almacén";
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
                                    "RUTA_SERVICIO" => "PUT::/nodum/inventario/almacen/producto/sumar-existencias",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                "title" => "Error al añadir mercancía al almacén",
                "message" => "No se pudo actualizar el almacén debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "Error al añadir mercancía al almacén",
                "message" => "No se pudo actualizar el almacén debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_update_sumar_existencias_producto");

// =============== UPDATE EXISTENCIAS ALMACEN (RESTAR)==================
$router->map( 'PUT', "$entidad/almacen/producto/restar-existencias/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $almacenes= [];

    $respuesta = $database->action(function($database) use ($data, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO)
    {
        $almacen_producto = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
            "*",
            [
                "ID" => $data["ID_ALMACEN_PRODUCTO"],
                "ID_INSTANCIA" => $INSTANCIA, 
                "ARCHIVADO" => 0
            ]
        );

        if(intval($almacen_producto["EXISTENCIAS"]) < intval($data["EXISTENCIAS"]))
        {
            $codigo_error = "NDP-00025";
            $mensaje_error = "No se puede dar salida a más de ".$almacen_producto["EXISTENCIAS"]." unidades, que son las existencias actuales del producto";
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if($almacen_producto){
            $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", [
                "EXISTENCIAS[-]" =>  $data["EXISTENCIAS"]
                // "COSTO_REFERENCIA" =>  $data["COSTO_REFERENCIA"]
            ],                 
            [
                "ID" => $data["ID_ALMACEN_PRODUCTO"],
                "ID_INSTANCIA" => $INSTANCIA, 
                "ARCHIVADO" => 0
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00014";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->insert("TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PRODUCTO_ALMACEN" =>  $data["ID_ALMACEN_PRODUCTO"],
                "TIPO_MOVIMIENTO" => "SALIDA",
                "EXISTENCIA_ANTERIOR" => $almacen_producto["EXISTENCIAS"],
                "EXISTENCIA_NUEVA" => intval($almacen_producto["EXISTENCIAS"]) - intval($data["EXISTENCIAS"]),
                "CANTIDAD" => $data["EXISTENCIAS"],
                "USUARIO_MOVIMIENTO" => $USUARIO,
                "COMENTARIOS" => $data["COMENTARIO"] ? $data["COMENTARIO"] : null,
                "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()')
            ]);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00015";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else {
            $codigo_error = "NDP-00005";
            $mensaje_error = "No se encontro el producto en el almacen para añadir mercancía";
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "Mercancía añadida al almacén";
        $response["message"] = "Se asignó la nueva cantidad al almacén";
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
                                    "RUTA_SERVICIO" => "PUT::/nodum/inventario/almacen/producto/restar-existencias",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                "title" => "Error al quitar mercancía al almacén",
                "message" => "No se pudo actualizar las existencias en almacén debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "Error al quitar mercancía al almacén",
                "message" => "No se pudo actualizar las existencias en almacén debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_update_restar_existencias_producto");

// **********************************************************************************
// ********************************* MOVIMIENTOS *************************************
// **********************************************************************************
// =============== GET ALL MOVIMIENTOS ==================
$router->map( 'GET', "$entidad/all_movimientos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$busqueda, &$total_movimientos, &$lista_movimientos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $pagina, $registros_pagina)
    {
                // Implementación de la condicion dinamica
        $where = [
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.ARCHIVADO" => 0,
            "ORDER" => ["TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO" => "DESC"]
        ];

        if (!empty($busqueda)){
            $where["OR"] = [
                // La notación [~] indica una búsqueda que no distingue ni mayúsculas y minúsculas
                // realice una coincidencia parcial
                "NOMBRE_PRODUCTO[~]" => $busqueda,
                "SKU[~]" => $busqueda
            ];
        }

        if (!empty($pagina) && !empty($registros_pagina)) {
            $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $lista_movimientos = $database->select( "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS", 
        [
	        "[>]TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
	        "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => "ID"],
	        "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
	        "[>]TBL_SUPERADMIN_USUARIOS" => ["TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.USUARIO_MOVIMIENTO" => "ID"]
        ], 
        [
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.TIPO_MOVIMIENTO",
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.EXISTENCIA_ANTERIOR",
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.EXISTENCIA_NUEVA",
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.CANTIDAD",
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.COMENTARIOS",
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO",
            "TBL_SUPERADMIN_USUARIOS.NOMBRE",
            "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
            "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
            "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
        ],
        $where);

        $total_movimientos = count($lista_movimientos);
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-0000016 | ".$error_info[1];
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
                        "title" => "Movimientos obtenidos correctamente",
                        "message" => "Se obtuvieron todos los movimientos",
                        "data" => $lista_movimientos,
                        "TOTAL_REGISTROS" => $total_movimientos,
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
                                    "RUTA_SERVICIO" => "GET::/all_movimientos/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "Error al obtener los movimientos",
                            "message" => "No se pudo obtener la lista de movimientos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener lps movimientos",
                            "message" => "No se pudo obtener la lista de movimientos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));


}, $entidad."get_all_movimientos");


// *********************************************************************************
// ************************** ORDENES SALIDA ***************************************
// *********************************************************************************

// =============== GET ALL ORDENES SALIDA ==================
$router->map('GET', "$entidad/ordenes/salida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    //Lectura de parámetros de filtrado
    $cliente = $_REQUEST["cliente"];
    $almacen = $_REQUEST["almacen"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$almacen, &$fecha_inicial, &$fecha_final, &$pagina, &$registros_pagina, &$num_ordenes, &$data)
    {
        //Implementación dinámica de condiciones de la consulta
        $where = [
            "TBL_NODUM_VENTAS_ORDENES_VENTA.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_VENTAS_ORDENES_VENTA.ARCHIVADO" => "0",
            "TBL_NODUM_VENTAS_ORDENES_VENTA.STATUS" => "CONFIRMADA",
            "ORDER" => [ "ID" => "DESC"]
        ];

        // Validación filtrado
        if($cliente != 'null' && $cliente != '')
        {
            $where["TBL_NODUM_COMERCIAL_CLIENTES.ID"] = $cliente;
        }
        if($almacen != 'null' && $almacen != '')
        {
            $where["TBL_NODUM_INVENTARIO_ALMACENES.ID"] = $almacen;
        }
        if($fecha_inicial != 'null' && $fecha_inicial != "")
        {
            $where["TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_CREACION[>=]"] = $fecha_inicial." 00:00:00";
        }
        if($fecha_final != 'null' && $fecha_final != "" )
        {
            $where["TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
        }
        if($pagina != 'null' && $registros_pagina != 'null' )
        {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $data = $database->select(
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA", 
                                    [
                                        "[><]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                        "[><]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN_SALIDA" => "ID"],
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID(ID)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.CODIGO_INTERNO(CODIGO)",
                                        "TBL_NODUM_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                        "TBL_NODUM_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",
                                        "TBL_NODUM_INVENTARIO_ALMACENES.ID(ID_ALMACEN)",
                                        "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_CREACION(CREADO)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_PROGRAMADA_ENVIO(PROGRAMADO)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_ESTIMADA_LLEGADA(ESTIMADO_LLEGADA)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.FECHA_RECEPCION(RECIBIDO)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.STATUS(STATUS)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.DETALLE_CARGADO(DETALLE_CARGADO)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.TIPO_INTENCION_PAGO",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.COMENTARIOS"
                                    ],
                                    $where
        );    

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDP-000043 || ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $num_ordenes = count($data); //Obtener total de registros (usado en paginaciones)

        return true;
    }, true);
    if ($respuesta)
    {                             
        $response = [
                        "response" => "success", 
                        "title" => "Todos los órdenes fueron obtenidas correctamente.", 
                        "message" => "La lista de órdenes de venta.",
                        "data" => $data,
                        "NUM_ORDENES" => $num_ordenes,            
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
                                    "RUTA_SERVICIO" => "GET::/ordenes/salida/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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

}, $entidad."_get_all_ordenes_salidas");

// GET DETALLE DE ORDEN DE VENTA PARA DARLE SALIDA A LA MERCANCÍA
$router->map( 'GET', "$entidad/orden/salida/detalle/productos_x_salir/", function(){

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
            $mensaje_error = "No se recibió la orden.";
            $codigo_error = "NDP-000031";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $data = $database->select(
                                    "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE", 
                                    [
                                        "[><]TBL_NODUM_VENTAS_ORDENES_VENTA" => ["ID_ORDEN_SALIDA" => "ID"],
                                        "[><]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                        "[>]TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN" => [ 
                                                                                        "TBL_NODUM_INVENTARIO_PRODUCTOS.ID" => "ID_PRODUCTO", 
                                                                                        "TBL_NODUM_VENTAS_ORDENES_VENTA.ID_ALMACEN_SALIDA" => "ID_ALMACEN"
                                                                                    ]
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_ORDEN_SALIDA",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_PRODUCTO",
                                        "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                        "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_SOLICITADA",
                                        "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_REFERENCIA",
                                        "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS",
                                        "VENTA_TOTAL" => Medoo\Medoo::raw("TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_SOLICITADA * TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_REFERENCIA"),
                                        
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_PORCENTUAL",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.DESCUENTO_EFECTIVO",
                                        "TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_REFERENCIA(COSTO_INDIVIDUAL)",

                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.CANTIDAD_SOLICITADA(CANTIDAD_ENVIADA)",
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_INCIDENCIA (ID_INCIDENCIA_CATALOGO)",
                                    ],
                                    [
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_ORDEN_SALIDA" => $id_orden,
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE.ARCHIVADO" => "0",
                                        "TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO" => "0",
                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDP-00044 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$data)
        {
            $mensaje_error = "¡La orden de venta no tiene ningún producto por recibir!";
            $codigo_error = "NDP-000032";
            $tipo_error = "VALIDACION DATA OBTENIDA";
            return false;
        }
        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Detalles de orden cargada correctamente.", 
                        "message" => "Detalles de orden cargada.",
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
                                    "RUTA_SERVICIO" => "GET::/orden/salida/detalle/productos_x_salir/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "¡No logramos obtener los detalles de la orden de venta!",
                            "message" => "Hubo un problema interno al intentar obtener los detalles de la orden de venta. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener los detalles de la orden de venta!",
                            "message" => "Hubo un problema interno al intentar obtener los detalles de la orden de venta. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_get_detalles_orden_productos_x_salir");

// POST SALIDA DE MERCANCÍA DE INVENTARIO
$router->map( 'POST', "$entidad/orden/salida/salida_inventario/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    

    $id_orden = $_REQUEST["id_orden"];
    $productos_salida = file_get_contents('php://input');
    $productos_salida = json_decode($productos_salida, true);
    
    $respuesta = $database->action(function ($database) use ($INSTANCIA,$USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$id_orden, &$productos_salida)
    {
        if(!$id_orden)
        {
            $codigo_error = "NDP-000033";
            $mensaje_error = "No se ingresó un id de orden.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        if(!$productos_salida)
        {
            $codigo_error = "NDP-000034";
            $mensaje_error = "No se ingresó los productos de salida.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $orden_salida = $database->get(
                                        "TBL_NODUM_VENTAS_ORDENES_VENTA",
                                        "*",
                                        [
                                            "ID" => $id_orden,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
        );
        
        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-00045 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$orden_salida)
        {
            $codigo_error = "NDP-000035";
            $mensaje_error = "No se encontró la orden de venta";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        
        if($orden_salida["ARCHIVADO"] != "0")
        {   
            $codigo_error = "NDP-000036";
            $mensaje_error = "La orden a la que se intenta dar salida fue eliminada.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        
        // Cambio de status en la orden de venta
        $database->update(
                            'TBL_NODUM_VENTAS_ORDENES_VENTA',    
                            [
                                'STATUS' => "ENVIADA",
                                'USUARIO_SALIDA' => $USUARIO,
                                'USUARIO_ACTUALIZACION' => $USUARIO
                            ],
                            [
                                'ID_INSTANCIA' => $INSTANCIA,
                                'ID' => $id_orden
                            ]
        );
        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-00047 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $monto_total = 0;        
        foreach ($productos_salida as $producto)
        {
            if($producto["CANTIDAD_ENVIADA"] < 0)
            {                
                $codigo_error = "NDP-000038";
                $mensaje_error = "No puedes ENVIAR cantidades negativas en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]." </strong>, se considera una vulneración e infracción al sistema, esto puede tener repercusiones legales.";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if($producto["COSTO_INDIVIDUAL"] < 0)
            {                
                $codigo_error = "NDP-000039";
                $mensaje_error = "Costo inválido en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> (debe ser mayor o igual a 0).";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if($producto["DESCUENTO_EFECTIVO"] < 0)
            {                
                $codigo_error = "NDP-000040";
                $mensaje_error = "Descuento efectivo inválido en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> (debe ser mayor o igual a 0).";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if($producto["DESCUENTO_PORCENTUAL"] < 0)
            {                
                $codigo_error = "NDP-000041";
                $mensaje_error = "Descuento porcentual inválido en el producto: <strong> ".$producto["NOMBRE_PRODUCTO"]."</strong> (debe ser mayor o igual a 0).";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }


            $producto_bd = $database->get('TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE', 
                                            "*",
                                            [
                                                'ID' => $producto['ID'],
                                                'ID_INSTANCIA' => $INSTANCIA,
                                                'ARCHIVADO' => "0"
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-00048 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            if (!$producto_bd)
            {                
                $codigo_error = "NDP-000042";
                $mensaje_error = "Este producto: ".$producto["NOMBRE_PRODUCTO"]." No forma parte de esta orden de venta.";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            
            $id_incidencia = null;

            $usuario_bd = $database->get(
                                            'TBL_SUPERADMIN_USUARIOS',
                                            "*",
                                            [
                                                "ID" => $USUARIO
                                            ]
            );
            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-00049 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            //verificar si se tiene que crear una incidencia para el producto y si ya existe actualizarla
            if($producto_bd["ID_INCIDENCIA"])
            {                
                $id_incidencia = $producto_bd["ID_INCIDENCIA"];
                $database->update('TBL_NODUM_ORDENES_INCIDENCIA',    
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_INCIDENCIA_CATALOGO" => $producto['ID_INCIDENCIA_CATALOGO'],
                                                    "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],                                                    
                                                    "TIPO"=> "SALIDA",
                                                    "COMENTARIOS" => ($producto['COMENTARIOS_INCIDENCIA'] && $producto["ID_INCIDENCIA_CATALOGO"] != null ? $producto['COMENTARIOS_INCIDENCIA'] : null)
                                                ],
                                                [
                                                    'ID' => $producto_bd["ID_INCIDENCIA"],
                                                ]
                );
                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-00050 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta ". $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            else
            {                
                if($producto["ID_INCIDENCIA_CATALOGO"])
                {
                    $database->insert('TBL_NODUM_ORDENES_INCIDENCIA',    
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_INCIDENCIA_CATALOGO" => $producto['ID_INCIDENCIA_CATALOGO'],
                                                    "NOMBRE_RESPONSABLE" => $usuario_bd["NOMBRE"],                                                    
                                                    "TIPO"=> "SALIDA",
                                                    "COMENTARIOS" => ($producto['COMENTARIOS_INCIDENCIA']? $producto['COMENTARIOS_INCIDENCIA'] : null)
                                                ]
                    );
                    $error_info = $database->error();
                    if($error_info[2]) 
                    {
                        $codigo_error = "BDP-00051 | " . $error_info[1];
                        $mensaje_error = "Error en la consulta ". $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $id_incidencia = $database->id();
                }
            }
                        
            $producto_almacen = $database->get('TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN', 
                                                "*",
                                                [
                                                    'ID_PRODUCTO' => $producto['ID_PRODUCTO'],
                                                    'ID_ALMACEN' => $orden_salida['ID_ALMACEN_SALIDA'],
                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                    'ARCHIVADO' => "0"
                                                ]
            );
            
            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-00052 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            if(!$producto_almacen)
            {                
                $codigo_error = "NDP-000043";
                $mensaje_error = "La relación a la que se intenta dar salida no pudo procesarse o no existe.";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            $producto['DESCUENTO_EFECTIVO'] = floatval($producto['DESCUENTO_PORCENTUAL'])/100 * floatval($producto_almacen['PRECIO_REFERENCIA']);            
            $producto['COSTO_INDIVIDUAL'] = floatval($producto_almacen['PRECIO_REFERENCIA']) -  floatval($producto['DESCUENTO_EFECTIVO']);
            
            
            if(intval($producto['CANTIDAD_ENVIADA']) > intval($producto_bd['CANTIDAD_SOLICITADA']))
            {                
                $codigo_error = "NDP-000044";
                $mensaje_error = "Intento de vulneración al sistema.";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            //Actualización de detalle (relacion orden_producto)
            $database->update(
                                'TBL_NODUM_VENTAS_ORDENES_VENTA_DETALLE',    
                                [
                                    'ID_INCIDENCIA' => $id_incidencia,
                                    'CANTIDAD_ENVIADA' => intval($producto['CANTIDAD_ENVIADA']),
                                ],
                                [
                                    'ID' => $producto['ID'],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => "0"
                                ]
            );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-00053 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(intval($producto['CANTIDAD_ENVIADA'] > 0))
            {                            
                $monto_total += intval($producto['CANTIDAD_ENVIADA']) * floatval($producto_bd['PRECIO_VENTA_PUBLICO']);
                
                if($producto_almacen["EXISTENCIAS"] < $producto['CANTIDAD_ENVIADA'])
                {                    
                    $codigo_error = "NDP-000045";
                    $mensaje_error = "Las existencias para dar salida son insuficientes en el producto: ".$producto["NOMBRE_PRODUCTO"].", si físicamente tienes la existencia, verifica con tu jefe.";
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }

                //Inserción en bitácora
                $database->insert(
                                    'TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS',    
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO_ALMACEN" => $producto_almacen["ID"],
                                        "TIPO_MOVIMIENTO" => "SALIDA",
                                        "EXISTENCIA_ANTERIOR" => $producto_almacen['EXISTENCIAS'],
                                        "EXISTENCIA_NUEVA"=> (intval($producto_almacen['EXISTENCIAS']) - intval($producto['CANTIDAD_ENVIADA'])),
                                        "CANTIDAD" => intval($producto['CANTIDAD_ENVIADA']),
                                        "FECHA_MOVIMIENTO" => Medoo\Medoo::raw('NOW()'),
                                        "USUARIO_MOVIMIENTO" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-00054 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta ". $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $database->update(
                                    'TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN',    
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
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-00055 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta ". $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }
        
        //Inserción del borrador de la cuenta por cobrar
        $database->insert(
                            "TBL_NODUM_VENTAS_CUENTAS_X_COBRAR",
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
                                "USUARIO_CREACION" => $USUARIO,
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                            ]
        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-00056 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // $id_cuenta_insertada = $database -> id();

        //Inserción en bitácora de la creación de la cuenta (LA TABLA NO HA SIDO CREADA, UTILIZAR CÓDIGO EN CASO DE CREARLA)
        // $database->insert(
        //                     "TBL_NODUM_VENTAS_BITACORA_MOVIMIENTOS_CUENTAS",
        //                     [
        //                         "ID_INSTANCIA" => $INSTANCIA,
        //                         "ID_CUENTA_POR_COBRAR" =>  $id_cuenta_insertada,
        //                         "MONTO_PAGABLE_ANTERIOR" => "0",
        //                         "MONTO_PAGABLE_NUEVO" => $monto_total,
        //                         "SALDO_ANTERIOR" => "0",
        //                         "MONTO_MOVIMIENTO" =>  $monto_total,
        //                         "SALDO_NUEVO" => $monto_total,
        //                         "STATUS_NUEVO" => "BORRADOR",
        //                         "USUARIO_MOVIMIENTO" => $USUARIO,
        //                         "USUARIO_CREACION" => $USUARIO,
        //                         "USUARIO_ACTUALIZACION" => $USUARIO
        //                     ]
        // );

        // $error_info = $database->error();
        // if($error_info[2]) 
        // {
        //     $codigo_error = "BDP-00056 | " . $error_info[1];
        //     $mensaje_error = "Error en la consulta ". $error_info[2];
        //     $tipo_error = "CONSULTA SQL";
        //     return false;
        // }

        return true;
    }, true);
    
    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "¡Salida generada correctamente!", 
                        "message" => "La orden salió correctamente",                        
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
                                    "RUTA_SERVICIO" => "POST::/orden/salida/salida_inventario/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "¡No logramos dar salida a la orden!",
                            "message" => "Hubo un problema interno al intentar dar salida a la orden.".$mensaje_error."<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos dar salida a la orden!",
                            "message" => "Hubo un problema interno al intentar dar salida a la orden. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_dar_salida_inventario_orden_venta");

// ================= GET ALL tipo movimiento =================== 
$router->map('GET', "$entidad/all_tipo_movimientos/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $data = $database->select(
                                    'TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS',
                                    [
                                        "TIPO_MOVIMIENTO" => Medoo\Medoo::raw(" DISTINCT (TIPO_MOVIMIENTO)")
                                    ],
                                    [
                                        "TIPO_MOVIMIENTO[!]" => null,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDP-00057 | " . $error_info[1];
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
                        "title" => "Tipos de movimientos cargados correctamente.", 
                        "message" => "Tipos de movimientos cargados..",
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
                                    "RUTA_SERVICIO" => "GET::/all_tipo_movimientos/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "¡No logramos obtener los tipos de movimientos.!",
                            "message" => "Hubo un problema interno al intentar obtener los tipos de movimientos. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener obtener los tipos de movimientos!",
                            "message" => "Hubo un problema interno al intentar obtener obtener los tipos de movimientos. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad. "_get_tipo_movimientos");

$router->map('GET', "$entidad/all_movimiento/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    //lectura de parametros por filtrado
    $busqueda = $_REQUEST["busqueda"];
    $tipo_movimiento = $_REQUEST["tipo_movimiento"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    // lectura de paginación por limites de tablas
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$busqueda, &$tipo_movimiento,&$fecha_inicial,&$fecha_final,&$pagina,&$registros_pagina, &$num_inventario)
    {
        // Implementación de la condicion dinamica
        $where = [
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.ARCHIVADO" => 0,
            "ORDER" => ["TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO" => "DESC"]
        ];

        if ($busqueda != 'null' && $busqueda != '')
        {
            $where["OR"] = [                                
                "NOMBRE_PRODUCTO[~]" => $busqueda,
                "RESUMEN[~]" => $busqueda
            ];
        }

        if($tipo_movimiento != 'null' && $tipo_movimiento != '')
        {
            $where["TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.TIPO_MOVIMIENTO"] = $tipo_movimiento;
        }
        if($fecha_inicial != 'null' && $fecha_inicial != '')
        {
            $where["TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO[>=]"] = $fecha_inicial." 00:00:00";
        }
        if($fecha_final != 'null' && $fecha_final != '')
        {
            $where["TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO[<=]"] = $fecha_final." 23:59:59";
        }

        if($pagina != 'null' && $registros_pagina != '')
        {
            $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $data = $database->select(
                                    'TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS',
                                    [
                                        '[><]TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN' => ['ID_PRODUCTO_ALMACEN' => 'ID'],
                                        '[>]TBL_NODUM_INVENTARIO_ALMACENES' => ['TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN' => 'ID'],
                                        '[>]TBL_NODUM_INVENTARIO_PRODUCTOS' => ['TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO' => 'ID'],
                                        '[>]TBL_SUPERADMIN_USUARIOS' => ['TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.USUARIO_MOVIMIENTO' => 'ID']
                                    ],
                                    [
                                        "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.TIPO_MOVIMIENTO",
                                        "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                        "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.EXISTENCIA_ANTERIOR",
                                        "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.CANTIDAD",
                                        "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.EXISTENCIA_NUEVA",
                                        "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.COMENTARIOS",
                                        "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.RESUMEN",
                                        "TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS.FECHA_MOVIMIENTO",                                                                                
                                        "TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_USUARIO_MOVIMIENTO)",                                                                            
                                        "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                        "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN"
                                    ],
                                    $where
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDP-00058 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $num_inventario = count($data);
        return true;
    }, true);

    if ($respuesta)
    {
        $response = [
                        "response" => "success", 
                        "title" => "Movimientos cargados correctamente.", 
                        "message" => "Movimientos cargados.",
                        "data" => $data,        
                        "NUM_INVENTARIO" => $num_inventario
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
                                    "RUTA_SERVICIO" => "GET::/all_movimiento/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "¡No logramos obtener los movimientos!",
                            "message" => "Hubo un problema interno al intentar obtener los movimientos. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No logramos obtener obtener los movimientos!",
                            "message" => "Hubo un problema interno al intentar obtener obtener los movimientos. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad."get_movimiento_all");


// =============== INSERTAR PRODUCTOS MASIVAMENTE DE UN EXCEL ==================

$router->map( 'POST', "$entidad/carga_masiva/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);
    $response = array();

    $productos_registro = $data["PRODUCTOS_REGISTRO"];
    $productos_registro_categoria = $data["PRODUCTOS_REGISTRO_CATEGORIA"];


    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";


    // if(!($database->has("TBL_KUBOTIX_COMPRAS_PROVEEDORES", ['ID' => $_REQUEST["id_proveedor"]])))
    // {
    //     $response = ["response"=>"error", "title" => "¡Error con el proveedor!", 
    //                 "message"=>"Al parecer el sistema tuvo un intento de vulneración con la data enviada, el proveedor no existe.<br> Código de error: <strong>
    //                 INT-001 </strong> <br>Mensaje: El proveedor no existe en la base de datos. <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"];
    //     print_r(json_encode($response));
    //     die();
    // }


    $respuesta = $database->action(function($database) use (&$INSTANCIA, $productos_registro, $productos_registro_categoria, &$codigo_error, &$mensaje_error, $USUARIO, &$tipo_error)
    {   // comprobar que existen datos en productos_registro
        if($productos_registro)
        {
            foreach ($productos_registro as $producto)
            {
                if($database->has("TBL_NODUM_INVENTARIO_CATEGORIA", ['CLAVE_INTERNA_CATEGORIA' => $producto["CLAVE_INTERNA_CATEGORIA"]]))
                {
                    $categoria_id = $database->get("TBL_NODUM_INVENTARIO_CATEGORIA", 
                                                [
                                                    "ID"
                                                ], 
                                                [
                                                    "CLAVE_INTERNA_CATEGORIA" => $producto["CLAVE_INTERNA_CATEGORIA"], 
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0"
                                                ]
                                    );

                    if(!$database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", ['SKU' => trim($producto["SKU"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"]))
                    {
                        $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_EXTERNO" => $producto["ID_EXTERNO"],
                                                "ID_PROVEEDOR" => $producto["ID_PROVEEDOR"],
                                                "SKU" => trim($producto["SKU"]),
                                                "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"],
                                                "UNIDAD_MEDIDA" => $producto["UNIDAD_MEDIDA"],
                                                "DESCRIPCION" => $producto["DESCRIPCION"],
                                                "PRECIO_REFERENCIA" => $producto["PRECIO_REFERENCIA"],
                                                "COSTO_REFERENCIA" => $producto["COSTO_REFERENCIA"],
                                                "PESO_KG" => $producto["PESO_KG"],
                                                "ALTO_CM" => $producto["ALTO_CM"],
                                                "ANCHO_CM" => $producto["ANCHO_CM"],
                                                "LARGO_CM" => $producto["LARGO_CM"],
                                                "TIPO" => $producto["TIPO"],
                                                "IMAGEN" => $producto["IMAGEN"] ? $producto["IMAGEN"] : null,
                                                "USUARIO_CREACION" => $USUARIO
                                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = "BDP-000013";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                        
                        $id_nuevo_producto = $database->id();
                        
                        $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA", 
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_PRODUCTO" => $id_nuevo_producto,
                                                "ID_CATEGORIA" => $categoria_id['ID'],
                                                "USUARIO_CREACION" => $USUARIO
                                            ]
                        );
                        
                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = "BDP-000014";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                        // Agregar las caracteristicas extras del producto
                        if($producto["extras"])
                        {
                            foreach ($producto["extras"] as $extra)
                            {
                                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS",
                                                    [
                                                        "ID_PRODUCTO" => $id_nuevo_producto,
                                                        "ID_CARACTERISTICA" => $extra["ID"],
                                                        "DETALLE" => $extra["VALOR"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                                );
                                $error_info = $database->error();
                                if ($error_info[2])
                                {
                                    $codigo_error = "BDP-000015";
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                        }
                    }
                    else{
                        $codigo_error = "NDP-000010";
                        $mensaje_error = "El SKU asignado a <strong>".$producto["NOMBRE_PRODUCTO"]."</strong> ya existe.";
                        $tipo_error = "VALIDACION DATA OBTENIDA";
                        return false;
                    }
                }
                else
                {
                    $codigo_error = "NDP-000011";
                    $mensaje_error = "La categoría asignada a <strong>".$producto["NOMBRE_PRODUCTO"]."</strong> no existe.";
                    $tipo_error = "VALIDACION DATA OBTENIDA";
                    return false;
                }
            }
        }

        // comprobar que existen datos en productos_registro_categoria
        if($productos_registro_categoria){
            foreach ($productos_registro_categoria as $producto)
            {
                if(!$database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", ['SKU' => trim($producto["SKU"]), 'ID_INSTANCIA'=>$INSTANCIA, 'ARCHIVADO' => "0"])){
                    $categoria = $database->get("TBL_NODUM_INVENTARIO_CATEGORIA", 
                                                    [
                                                        "ID",
                                                        "NOMBRE_CORTO_CATEGORIA"
                                                    ], 
                                                    [
                                                        "NOMBRE_CORTO_CATEGORIA" => $producto["NOMBRE_CORTO_CATEGORIA"], 
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0"
                                                    ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDP-000016";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($categoria)
                    {
                        if($categoria["NOMBRE_CORTO_CATEGORIA"] != $producto["NOMBRE_CORTO_CATEGORIA"])
                        {
                            $codigo_error = "NDP-000012";
                            $tipo_error = "VALIDACION DATA OBTENIDA";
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
                        $database->insert("TBL_NODUM_INVENTARIO_CATEGORIA",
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
                            $codigo_error = "BDP-000017";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                        $id_categoria_x_asignar = $database -> id();
                    }
                    $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_EXTERNO" => $producto["ID_EXTERNO"],
                                            "ID_PROVEEDOR" => $producto["ID_PROVEEDOR"],
                                            "SKU" => trim($producto["SKU"]),
                                            "NOMBRE_PRODUCTO" => $producto["NOMBRE_PRODUCTO"],
                                            "UNIDAD_MEDIDA" => $producto["UNIDAD_MEDIDA"],
                                            "DESCRIPCION" => $producto["DESCRIPCION"],
                                            "PRECIO_REFERENCIA" => $producto["PRECIO_REFERENCIA"],
                                            "COSTO_REFERENCIA" => $producto["COSTO_REFERENCIA"],
                                            "PESO_KG" => $producto["PESO_KG"],
                                            "ALTO_CM" => $producto["ALTO_CM"],
                                            "ANCHO_CM" => $producto["ANCHO_CM"],
                                            "LARGO_CM" => $producto["LARGO_CM"],
                                            "TIPO" => $producto["TIPO"],
                                            "IMAGEN" => $producto["IMAGEN"] ? $producto["IMAGEN"] : null,
                                            "USUARIO_CREACION" => $USUARIO,
                                            // "ID_CATEGORIA" => $id_categoria_x_asignar,
                                            ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDP-000018";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                    
                    $id_nuevo_producto = $database->id();

                    $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_PRODUCTO" => $id_nuevo_producto,
                                            "ID_CATEGORIA" => $id_categoria_x_asignar,
                                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDP-000019";
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                    // Agregar las caracteristicas extras del producto
                    if($producto["extras"])
                    {
                        foreach ($producto["extras"] as $extra)
                        {
                            $database->insert("TBL_NODUM_INVENTARIO_PRODUCTOS_CARACTERISTICAS", [
                                "ID_PRODUCTO" => $id_nuevo_producto,
                                "ID_CARACTERISTICA" => $extra["ID"],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "DETALLE" => $extra["VALOR"]
                            ]);
                            
                            $error_info = $database->error();
                            if ($error_info[2])
                            {
                                $codigo_error = "BDP-000020";
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }
                        }
                    }

                }
            }
        }
        return true;
    }, true);

    if($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Operación exitosa!",
                        "message" => "Todos tus productos fueron procesados y guardados exitosamente"
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, &$tipo_error)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "API" => "PRIVADA",
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/carga_masiva/",
                                    "UBICACION_ARCHIVO" => "nodum_inventario.php",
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

            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" => "¡No logramos crear la carga masiva de productos!",
                "message" => "Hubo un problema interno al intentar crear guardar los productos nuevos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "¡No logramos crear la carga masiva de productos!",
                "message" => "Hubo un problema interno al intentar crear guardar los productos nuevos.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
            ];

        }
    }

    print_r(json_encode($response));
}, $entidad."carga_masiva_productos");

// ================ GET SINGLE CATEGORIA BY CLAVE ================= 
$router->map('GET', "$entidad/categoria_by_cve/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $response = array();        
    $cve = trim($_REQUEST["cve"]);
    $producto = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $cve, &$response, &$producto) 
    {
        if(!isset($_REQUEST["cve"]) || empty(trim($_REQUEST["cve"]))) 
        {
            $codigo_error = "NDP-000003";
            $mensaje_error = "No se han recibido parámetros";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }

        $producto = $database->get( "TBL_NODUM_INVENTARIO_CATEGORIA", "*",
                                        [
                                            "CLAVE_INTERNA_CATEGORIA" => $cve,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]

        );

        $error_info = $database->error();
        if($error_info[2]) 
        {
            $codigo_error = "BDP-000004 | ".$error_info[1];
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
                        "title" => "¡Datos obtenidos exitosamente!",
                        "message" => "Se ha obtenido correctamente la información del producto mediante el SKU",
                        "data" => $producto
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, &$response)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => "CONSULTA SQL",
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/categoria_by_cve/",
                                    "UBICACION_ARCHIVO" => "nodum_inventario.php",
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

            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" => "¡Datos no encontrados!",
                "message" => "No se pudo concretar la mudanza de datos de la instancia. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "¡Datos no encontrados!",
                "message" => "No se pudo obtener la información del producto de la base de datos.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
            ];

        }
    }

    print_r(json_encode($response));
}, $entidad . "_get_single_categoria_by_cve");

$router->map('GET', "$entidad/producto_en_almacen/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $response = [];
    $sku = $_REQUEST["id_producto"];
    $id_almacen = $_REQUEST["id_almacen"];
    $producto_almacen = [];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // Transacción para realizar las validaciones
    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $sku, $id_almacen, &$producto_almacen) {
        if (!isset($sku) || empty($sku) || !isset($id_almacen) || empty($id_almacen)) {
            $codigo_error = "NDP-000005";
            $mensaje_error = "Faltan parámetros obligatorios: ID del Producto o ID del Almacén.";
            $tipo_error = "PARÁMETROS FALTANTES";
            return false;
        }

        // Verificar si el almacén existe
        $almacen = $database->get("TBL_NODUM_INVENTARIO_ALMACENES",
                                    "*", 
                                    [
                                        "OR" => [
                                            "ID" => $id_almacen,
                                            "CLAVE" => $id_almacen
                                        ],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
                                );

        if (!$almacen) {
            $codigo_error = "NDP-000006";
            $mensaje_error = "El almacén especificado no existe.";
            $tipo_error = "ALMACÉN NO ENCONTRADO";
            return false;
        }
        
                                            
        // Verificar si el producto ya está en el almacén
        $producto_almacen = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                                [
                                                    "EXISTENCIAS",
                                                ],
                                                [
                                                    "ID_PRODUCTO" => $sku,
                                                    "ID_ALMACEN" => $almacen["ID"],
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0
                                                ]
                                            ); 

        // Si hay error en la consulta
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDP-000007 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$producto_almacen)
        {
            $codigo_error = "NDP-0000015";
            $mensaje_error = "El producto no está registrado en el almacén indicado.";
            $tipo_error = "PRODUCTO NO ENCONTRADO";
            return false;
        }

        return true;
    }, true);

    // Si la transacción fue exitosa
    if ($respuesta)
    {
        $response = [
                        "response" => "success",
                        "title" => "Producto encontrado en el almacén",
                        "message" => "El producto ya está registrado en el almacén.",
                        "data" => $producto_almacen
                    ];
    } else {
        $respuesta_log_errores = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, &$tipo_error)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "API" => "PRIVADA",
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/producto_en_almacen/",
                                    "UBICACION_ARCHIVO" => "nodum_inventario.php",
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

            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" => "¡No se logro obtener el producto en almacen!",
                "message" => "Hubo un problema interno al intentar obtener el producto en almacen. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "¡No se logro obtener el producto en almacen!",
                "message" => "Hubo un problema interno al intentar obtener el producto en almacen.<br> Código de error: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
            ];

        }
    }

    print_r(json_encode($response));
}, $entidad . "_producto_en_almacen");

$router->map('POST', "$entidad/actualizar_existencias/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);

    $response = [];
    $productos = $data["PRODUCTOS"]; // Datos de los productos a actualizar

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // Transacción para actualizar existencias y registrar en la bitácora
    $resultado = $database->action(function ($database) use ($productos, $INSTANCIA, $USUARIO, &$codigo_error, &$existencia_actual, &$mensaje_error, &$tipo_error)
    {
        foreach($productos as $producto)
        {
            $almacen = $database->get("TBL_NODUM_INVENTARIO_ALMACENES",
                                    "*",
                                    [
                                        "OR" => [
                                            "ID" => $producto["ID_ALMACEN"],
                                            "CLAVE" => $producto["ID_ALMACEN"]
                                        ],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
                                );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-000058 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$almacen)
            {
                $codigo_error = "NDP-000050";
                $mensaje_error = "El almacén especificado no existe.";
                $tipo_error = "ALMACÉN NO ENCONTRADO";
                return false;
            }

            $producto_id = $database->get( "TBL_NODUM_INVENTARIO_PRODUCTOS", "*",
                                        [
                                            "SKU" => $producto["ID_PRODUCTO"],
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]

            );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-000054 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$producto_id)
            {
                $codigo_error = "NDP-000051";
                $mensaje_error = "El producto especificado no existe o esta archivado.";
                $tipo_error = "PRODUCTO NO ENCONTRADO";
                return false;
            }

            $id_producto_almacen = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                                    "ID",
                                                    [
                                                        "ID_PRODUCTO" => $producto_id["ID"],
                                                        "ID_ALMACEN" => $almacen["ID"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                    ]
                                                );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDP-000055 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            // Obtener las existencias actuales
            $existencia_modificada = $producto["EXISTENCIAS_MODIFICADAS"];

            // Obtener el cambio deseado
            $cambio_deseado = $producto["CAMBIO_DESEADO"];

            // Obtener la diferencia de extistencias
            $diferencia = $cambio_deseado - $existencia_modificada;

            // convertir a entero
            $cambio_deseado = intval($cambio_deseado);

            if($cambio_deseado < 0)
            {
                $codigo_error = "NDP-000052";
                $mensaje_error = "No se pueden tener existencias negativas.";
                $tipo_error = "VALIDACION";
                return false;
            }

            // 2. Si no existe, crear la relación
            if(!$id_producto_almacen || $id_producto_almacen == false)
            {
                $database->insert("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN", 
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO" => $producto_id["ID"],
                                        "ID_ALMACEN" => $almacen["ID"],
                                        "EXISTENCIAS" => $cambio_deseado,
                                        "USUARIO_CREACION" => $USUARIO,
                                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                                        "ARCHIVADO" => 0,
                                    ]
                                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDP-000053 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $id_producto_almacen = $database->id(); // Obtener el ID recién creado
                $existencia_actual = 0; // No hay existencias previas

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000056 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            else
            {
                // Obtener las existencias actuales
                $existencia_actual = $database->get("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                                        "EXISTENCIAS",
                                                        [
                                                            "ID" => $id_producto_almacen,
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0,
                                                        ]
                                                    );

                $error_info = $database->error();
                if($error_info[2]) 
                {
                    $codigo_error = "BDP-000057 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if($existencia_actual === null)
                {
                    $codigo_error = "NDP-000001";
                    $mensaje_error = "No se encontró las existenciass actuales en el almacén especificado.";
                    $tipo_error = "VALIDACION";
                    return false;
                }

                // Actualizar la existencia en TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN
                $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                    [
                                        "EXISTENCIAS" => $cambio_deseado,
                                        "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s"),
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                        "ARCHIVADO" => 0,
                                    ],
                                    [
                                        "ID" => $id_producto_almacen,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                    ]
                                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDP-000050";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "ACTUALIZACION SQL";
                    return false;
                }
            }

            // Insertar el movimiento en la bitácora
            $database->insert("TBL_NODUM_INVENTARIO_BITACORA_MOVIMIENTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_PRODUCTO_ALMACEN" => $id_producto_almacen,
                                        "TIPO_MOVIMIENTO" => ($diferencia >= 0) ? "ENTRADA" : "SALIDA",
                                        "EXISTENCIA_ANTERIOR" => $existencia_actual,
                                        "EXISTENCIA_NUEVA" => $cambio_deseado,
                                        "CANTIDAD" => abs($diferencia),
                                        "DESDE" => ($diferencia < 0) ? $almacen["ID"] : null,
                                        "HACIA" => ($diferencia >= 0) ? $almacen["ID"] : null,
                                        "FECHA_MOVIMIENTO" => date("Y-m-d H:i:s"),
                                        "USUARIO_MOVIMIENTO" => $USUARIO,
                                        "RESUMEN" => "Ajuste de existencias del producto ID: " . $producto_id["ID"],
                                        "COMENTARIOS" => "Ajuste realizado desde la funcionalidad de carga masiva de existencias.",
                                        "ARCHIVADO" => 0,
                                        "FECHA_CREACION" => date("Y-m-d H:i:s"),
                                        "USUARIO_CREACION" => $USUARIO
                                    ]
                            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-000051";
                $mensaje_error = $error_info[2];
                $tipo_error = "INSERCIÓN EN LA BITACORA";
                return false;
            }
        }
        return true;
    });

    if($resultado)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Actualización exitosa!",
                        "message" => "Las existencias de los productos fueron actualizadas correctamente y los movimientos registrados."
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $USUARIO, $INSTANCIA, &$tipo_error)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "API" => "PRIVADA",
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/actualizar_existencias/",
                                    "UBICACION_ARCHIVO" => "nodum_inventario.php",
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

            return true;
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No se logro actualizar/insertar las existencias!",
                            "message" => "Hubo un problema interno al intentar actualizar las existencias. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡No se logro actualizar/insertar las existencias!",
                            "message" => "Hubo un problema interno al intentar actualizar las existencias.<br> Código de error: <strong>". $codigo_error."</strong> <br>Mensaje: ".$mensaje_error. " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar la venta nuevamente.</strong>"
                        ];

        }
    }

    print_r(json_encode($response));
}, "$entidad.actualizar_existencias");

// =============== GET ALL ALMACENES POR INSTANCIA ==================
$router->map( 'GET', "$entidad/catalogo_almacenes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $almacenes = [];

    $respuesta = $database->action(function($database) use (&$almacenes, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        $almacenes = $database->select("TBL_NODUM_INVENTARIO_ALMACENES",
                                            [
                                                "ID",
                                                "ID_INSTANCIA",
                                                "CLAVE",
                                                "NOMBRE_ALMACEN",
                                                "DIRECCION_ALMACEN",
                                                "TIPO_ALMACEN",
                                                "ARCHIVADO",
                                                "FECHA_CREACION",
                                                "FECHA_ACTUALIZACION"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
                                        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-00050";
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
                        "data" => $almacenes
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/nodum/inventario/catalogo_almacenes/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudo obtener los almacenes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudo obtener los almacenes debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_all_almacenes");


// ==================== GET CLIENTE BY CLAVE =====================
$router->map('GET', "$entidad/cliente_by_clave/", function () {
    global $database, $INSTANCIA;
    $clave_cliente = $_REQUEST["clave"];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $respuesta = $database->action(function($database) use (&$cliente, $clave_cliente, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        $cliente = $database->get("TBL_NODUM_COMERCIAL_CLIENTES",
                                    "*",
                                    [
                                        "CLAVE" => $clave_cliente,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000105 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);
    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Datos obtenidos correctamente!";
        $response["message"] = "¡Datos obtenidos correctamente!";
        $response["data"] = $cliente;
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
                                    "RUTA_SERVICIO" => "GET::/cliente_by_clave/",
                                    "UBICACION_ARCHIVO" => "nodum-clientes.php",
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
                            "title" => "Error al obtener el cliente",
                            "message" => "No se pudo concretar la busqueda del cliente debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener el cliente",
                            "message" => "No se pudo concretar la busqueda del cliente debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "get_cliente_by_clave");

// ==================== GET PRECIO DE PRODUCTO POR CLIENTE =====================
$router->map('GET', "$entidad/producto/precio_por_cliente/", function () {
    global $database, $INSTANCIA;
    $id_producto = $_REQUEST["id_producto"];
    $id_cliente = $_REQUEST["id_cliente"];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $respuesta = $database->action(function($database) use (&$precio_por_cliente, $id_producto, $id_cliente, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        $precio_por_cliente = $database->get("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                                [
                                                    "ID",
                                                    "PRECIO_PERSONALIZADO"
                                                ],
                                                [
                                                    "ID_PRODUCTO" => $id_producto,
                                                    "ID_CLIENTE" => $id_cliente,
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0
                                                ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-000106 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$precio_por_cliente)
        {
            $precio_por_cliente = [
                "ID" => null,
                "PRECIO_PERSONALIZADO" => "No existe"
            ];
        }
        return true;
    }, true);
    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Datos obtenidos correctamente!";
        $response["message"] = "¡Datos obtenidos correctamente!";
        $response["data"] = $precio_por_cliente;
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
                                    "RUTA_SERVICIO" => "GET::/producto/precio_por_cliente//",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "Error al obtener el cliente",
                            "message" => "No se pudo concretar la busqueda del cliente debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener el cliente",
                            "message" => "No se pudo concretar la busqueda del cliente debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "get_precio_producto_por_cliente"); 

$router->map('POST', "$entidad/productos/carga_masiva/precios_por_cliente/", function () {
    global $database, $INSTANCIA, $USUARIO;;
    $data = file_get_contents('php://input');
    $data = json_decode($data, true);
    
    $respuesta = $database->action(function($database)use(&$data, $INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error)
    {
        foreach ($data as $index => $producto)
        {
            $info_producto = $database->get("TBL_NODUM_INVENTARIO_PRODUCTOS", "*",
                                                        [
                                                            "ID" => $producto["ID_PRODUCTO"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-000107 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            if(!$info_producto)
            {
                $codigo_error = "NDP-000135 | ".$error_info[1];
                $mensaje_error = "El producto con ID: ".$producto["ID_PRODUCTO"]." no existe";
                $tipo_error = "VALIDACION DE DATA OBTENIDA";
                return false;
            }
            if(!$producto["PRECIO_NUEVO"] || floatval($producto["PRECIO_NUEVO"]) <= 0)
            {
                $codigo_error = "NDP-000135 | ".$error_info[1];
                $mensaje_error = "El producto '".$info_producto["NOMBRE_PRODUCTO"]."' (SKU: ".$info_producto["SKU"].") tiene un precio inválido ->".$producto["PRECIO_NUEVO"];
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }
            $producto_precio_cliente = $database->get("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                                        [
                                                            "ID",
                                                            "PRECIO_PERSONALIZADO"
                                                        ],
                                                        [
                                                            "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                            "ID_CLIENTE" => $producto["ID_CLIENTE"],
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-000107 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            if($producto_precio_cliente)
            {
                $database->update("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                    [
                                        "PRECIO_PERSONALIZADO" => floatval($producto["PRECIO_NUEVO"]),
                                    ],
                                    [
                                        "ID" => $producto_precio_cliente["ID"],
                                        "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                        "ID_CLIENTE" => $producto["ID_CLIENTE"],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-000107 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            else
            {
                $database->insert("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CLIENTE" => $producto["ID_CLIENTE"],
                                        "ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                        "PRECIO_PERSONALIZADO" => floatval($producto["PRECIO_NUEVO"]),
                                    ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-000108 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }
        return true;
    },true);
    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["title"] = "¡Precios guardados!";
        $response["message"] = "La lista de precios para sus clientes ha sido guardada exitosamente";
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
                                    "RUTA_SERVICIO" => "POST::/productos/carga_masiva/precios_por_cliente/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "Error al obtener el cliente",
                            "message" => "No se pudo concretar la busqueda del cliente debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener el cliente",
                            "message" => "No se pudo concretar la busqueda del cliente debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "_cargar_precios_de_productos_por_clientes_masivamente");

// **********************************************************************************
// ********************************* CATEGORIAS *************************************
// **********************************************************************************

// =============== GET ALL CATEGORIAS ==================
$router->map( 'GET', "$entidad/all_listas_precios/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$busqueda, &$lista_precios, &$num_listas, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $pagina, $registros_pagina)
    {
        //Implementación dinámica de condiciones de la consulta
        $where = [
                    "TBL_NODUM_INVENTARIO_LISTA_PRECIOS.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_INVENTARIO_LISTA_PRECIOS.ARCHIVADO" => "0",
                    "ORDER" => [
                                    "TBL_NODUM_INVENTARIO_LISTA_PRECIOS.NOMBRE" => "DESC",
                                    "TBL_NODUM_INVENTARIO_LISTA_PRECIOS.DESCRIPCION" => "DESC"
                                ]
                ];
        
        if($pagina != 'null' && $registros_pagina != 'null' ) 
        {
            $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        if($busqueda != 'null' && $busqueda != "" )
        {
            $where["OR"] = [
                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS.ID[~]" => $busqueda,
                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS.NOMBRE[~]" => $busqueda,
                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS.DESCRIPCION[~]" => $busqueda,
            ];
        }

        $lista_precios = $database->select("TBL_NODUM_INVENTARIO_LISTA_PRECIOS", "*", $where);
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-00229 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $num_listas = count($lista_precios);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response["response"] = "success";
        $response["data"] = $lista_precios;
        $response["NUM"] = $num_listas;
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
                                    "RUTA_SERVICIO" => "GET::/all_listas_precios/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al obtener las listas de precios",
                            "message" => "No se pudieron obtener las listas de precios debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener las listas de precios",
                            "message" => "No se pudieron obtener las listas de precios debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_get_all_listas_precios");

// =============== INSERT LISTA DE PRECIOS ==================
$router->map( 'POST', "$entidad/lista_precios/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $lista_precios = file_get_contents('php://input');
    $lista_precios = json_decode($lista_precios, true);

    $id_lista = 0;
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$lista_precios, &$id_lista, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {
        if(!isset($lista_precios["NOMBRE"]) || empty($lista_precios["NOMBRE"]))
        {
            $codigo_error = "NDP-000021";
            $mensaje_error = "El nombre de la lista de precios no puede estar vacío";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        if(!isset($lista_precios["DESCRIPCION"]) || empty($lista_precios["DESCRIPCION"]))
        {
            $codigo_error = "NDP-000022";
            $mensaje_error = "La lista de la descripción no puede estar vacía.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        $database -> insert(   "TBL_NODUM_INVENTARIO_LISTA_PRECIOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "NOMBRE" => $lista_precios["NOMBRE"],
                                    "DESCRIPCION" => $lista_precios["DESCRIPCION"],
                                    "USUARIO_CREACION" => $USUARIO,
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
        $id_lista = $database -> id();
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response"=> "success", 
                        "title" => "¡Lista creada correctamente!", 
                        "message"=> "Tu lista de precios fue creada exitosamente con la clave interna: <br><strong>".$id_lista."</strong>. Ahora puedes cargar su contenido en las opciones"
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
                                    "RUTA_SERVICIO" => "POST::/lista_precios/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al crear la lista de precios",
                            "message" => "No se pudo concretar la creacion de la lista de precios debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al crear la lista de precios",
                            "message" => "No se pudo concretar la creacion de la lista de precios debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_insert_lista_precios");

// =============== UPDATE LISTA DE PRECIOS BY ID ==================
$router->map( 'PUT', "$entidad/lista_precios/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $lista_precios = file_get_contents('php://input');
    $lista_precios = json_decode($lista_precios, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($lista_precios, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {
        $lista_existente = $database->has("TBL_NODUM_INVENTARIO_LISTA_PRECIOS", ["ID" => $lista_precios["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000231 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$lista_existente)
        {
            $codigo_error = "NDP-000224";
            $mensaje_error = "La lista con CLAVE: " . $lista_precios["ID"] . " no existe o ha sido eliminada anteriormente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        $database -> update(   "TBL_NODUM_INVENTARIO_LISTA_PRECIOS",
                                [
                                    "NOMBRE" => $lista_precios["NOMBRE"],
                                    "DESCRIPCION" => $lista_precios["DESCRIPCION"],
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID" => $lista_precios["ID"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000032 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = ["response"=>"success", "title" => "Lista actualizada correctamente!", 
                    "message"=>"La lista fue actualizada exitosamente."];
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
                                    "RUTA_SERVICIO" => "PUT::/lista_precios/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al actualizar la lista de precios",
                            "message" => "No se pudo concretar la actualización debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar la lista de precios",
                            "message" => "No se pudo concretar la actualización debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_update_lista_precios");

// =============== DELETE LÓGICO LISTA DE PRECIOS BY ID ==================
$router->map('DELETE', "$entidad/lista_precios/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_lista = $_REQUEST['ID'];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $id_lista, $INSTANCIA, $USUARIO) 
    {
        $lista_existente = $database->has("TBL_NODUM_INVENTARIO_LISTA_PRECIOS", ["ID" => $id_lista, "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000233 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$lista_existente)
        {
            
            $codigo_error = "NDP-0000225";
            $mensaje_error = "La lista con id: " . $id_lista . " no existe o ha sido eliminada anteriormente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }
        $database -> update( "TBL_NODUM_INVENTARIO_LISTA_PRECIOS",
                                            [
                                                "ARCHIVADO" => "1",
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                'ID' => $id_lista,
                                                'ID_INSTANCIA' => $INSTANCIA

                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000234 | ".$error_info[1];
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
                        "title" => "¡Lista de precios eliminada correctamente!", 
                        "message"=>"La lista de precios fue eliminada con éxito, no olvides que los precios de los clientes no cambiarán hasta que asignes nueva lista", 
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
                                    "RUTA_SERVICIO" => "DELETE::/lista_precios/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al eliminar la lista de precios",
                            "message" => "No se pudo concretar la eliminación debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al eliminar la categoría",
                            "message" => "No se pudo concretar la eliminación debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_delete_lista_precios_by_id");

// =============== INSERT/UPDATE productos lista precios ==================
$router->map( 'POST', "$entidad/lista_precios/detalle_productos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $detalle = file_get_contents('php://input');
    $detalle = json_decode($detalle, true);
    $detalle = $detalle["PRODUCTOS"];

    $id_lista = $_REQUEST["id_lista"];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$detalle, &$id_lista, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {
        $database -> update(   "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                                [
                                    "ARCHIVADO" => 1,
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID_LISTA_PRECIOS" => $id_lista,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000332 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($detalle as $key => $producto)
        {
            $relacion_lista_producto = $database -> get("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS", "*",
                                                            [
                                                                "ID_INSTANCIA" => $INSTANCIA,
                                                                "ID_LISTA_PRECIOS" => $id_lista,
                                                                "ID_PRODUCTO" => $producto["ID"],
                                                            ]
            );

            if($relacion_lista_producto)
            {
                $database -> update(   "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                                        [
                                            "ARCHIVADO" => 0,
                                            "PRECIO" => $producto["PRECIO"],
                                            "USUARIO_CREACION" => $relacion_lista_producto["ARCHIVADO"] == 0? $relacion_lista_producto["USUARIO_CREACION"] : $USUARIO,
                                            "USUARIO_ACTUALIZACION" => $USUARIO,
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_LISTA_PRECIOS" => $id_lista,
                                            "ID_PRODUCTO" => $producto["ID"],
                                        ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDP-000333 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            else
            {
                $database -> insert(   "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID_LISTA_PRECIOS" => $id_lista,
                                            "ID_PRODUCTO" => $producto["ID"],
                                            "PRECIO" => $producto["PRECIO"],
                                            "USUARIO_CREACION" => $USUARIO,
                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDP-000334 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }

        $clientes_con_lista = $database -> select("TBL_NODUM_COMERCIAL_CLIENTES", "*",
                                                    [
                                                        "ID_LISTA_PRECIOS" => $id_lista,
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0",
                                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-100005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $productos_lista = $database -> select("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS", "*",
                                                    [
                                                        "ID_LISTA_PRECIOS" => $id_lista,
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0",
                                                    ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-100006 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($clientes_con_lista)
        {
            $database->update("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                [
                                    "ARCHIVADO" => "1",
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                ], 
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => array_column($clientes_con_lista, "ID")
                                ]       
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-100010 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach ($productos_lista as $producto_en_lista)
            {
                foreach ($clientes_con_lista as $cliente_lista)
                {
                    

                    $cliente_tiene_precio_producto = $database -> get("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE", "*",
                                                                        [
                                                                            "ID_CLIENTE" => $cliente_lista["ID"],
                                                                            "ID_PRODUCTO" => $producto_en_lista["ID_PRODUCTO"],
                                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDP-100006 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($cliente_tiene_precio_producto)
                    {
                        $database->update("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                            [
                                                "PRECIO_PERSONALIZADO" => $producto_en_lista['PRECIO'],
                                                "ARCHIVADO" => "0",
                                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                            ], 
                                            [   
                                                "ID_PRODUCTO" => $producto_en_lista['ID_PRODUCTO'],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_CLIENTE" => $cliente_lista["ID"],
                                            ]       
                        );
            
                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = "BDC-100007 | ".$error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                    else
                    {
                        $database->insert("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_CLIENTE" => $cliente_lista["ID"],
                                                "ID_PRODUCTO" => $producto_en_lista['ID_PRODUCTO'],
                                                "PRECIO_PERSONALIZADO" => $producto_en_lista['PRECIO'],
                                                "USUARIO_CREACION" => $USUARIO
                                            ]     
                        );
            
                        $error_info = $database->error();
                        if ($error_info[2])
                        {
                            $codigo_error = "BDC-100008 | ".$error_info[1];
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

    if(!$mensaje_error)
    {
        $response = [
                        "response"=> "success", 
                        "title" => "¡Lista creada correctamente!", 
                        "message"=> "Tu lista de precios fue creada exitosamente con la clave interna: <br><strong>".$id_lista."</strong>. Ahora puedes cargar su contenido en las opciones"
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
                                    "RUTA_SERVICIO" => "POST::/lista_precios/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al crear la lista de precios",
                            "message" => "No se pudo concretar la creacion de la lista de precios debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al crear la lista de precios",
                            "message" => "No se pudo concretar la creacion de la lista de precios debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_insert_detalle_lista_precios");

// =============== GET PRODUCTOS IN LISTA PRECIOS BY id_lista==================
$router->map( 'GET', "$entidad/lista_precios/detalle_productos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_lista = $_REQUEST["id_lista"];
    $busqueda = $_REQUEST["busqueda"] ?? "";
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 50;

    if($pagina < 1) $pagina = 1;
    if($registros_pagina < 1) $registros_pagina = 50;

    $offset = ($pagina - 1) * $registros_pagina;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$id_lista, &$busqueda, &$productos, &$num_productos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $offset, $registros_pagina)
    {
        $where_base = [
            "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ID_INSTANCIA" => $INSTANCIA,
            "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ID_LISTA_PRECIOS" => $id_lista,
            "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ARCHIVADO" => 0
        ];

        if($busqueda != 'null' && $busqueda != "" )
        {
            $where_base["AND"]["OR"] = [
                "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO[~]" => $busqueda,
                "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU[~]" => $busqueda,
            ];
        }

        $num_productos = $database->count(
            "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
            [
                "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                "[>]TBL_NODUM_INVENTARIO_LISTA_PRECIOS" => ["ID_LISTA_PRECIOS" => "ID"]
            ],
            "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ID",
            $where_base
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000335 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $where_base["LIMIT"] = [$offset, $registros_pagina];
        $where_base["ORDER"] = ["TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ID" => "DESC"];

        $productos = $database->select(
            "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
            [
                "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                "[>]TBL_NODUM_INVENTARIO_LISTA_PRECIOS" => ["ID_LISTA_PRECIOS" => "ID"]
            ],
            [
                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.ID",
                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.PRECIO",
                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS.FECHA_CREACION",
                "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(PRODUCTO)",
                "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                "TBL_NODUM_INVENTARIO_LISTA_PRECIOS.NOMBRE(LISTA_PRECIOS)"
            ],
            $where_base
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000335 | " . $error_info[1];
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
            "data" => $productos,
            "NUM" => $num_productos
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/lista_precios/detalle_productos/",
                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" => "Error al obtener los productos de la lista de precios",
                "message" => "No se pudieron obtener los productos de la lista de precios debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "Error al obtener los productos de la lista de precios",
                "message" => "No se pudieron obtener los productos de la lista de precios debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_get_detalle_lista_precios");

// =============== UPDATE PRECIO IN LISTA_PRECIOS_PRODUCTOS BY ID ==================
$router->map( 'PUT', "$entidad/lista_precios/detalle_productos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $precio = file_get_contents('php://input');
    $precio = json_decode($precio, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($precio, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) 
    {
        $precio_existente = $database->get("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS", "*", ["ID" => $precio["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000231 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        if(!$precio_existente)
        {
            $codigo_error = "NDP-000224";
            $mensaje_error = "El precio: $" . $precio["ID"] . " no existe o ha sido eliminada anteriormente.";
            $tipo_error = "VALIDACION DE PARÁMETROS";
            return false;
        }

        $database -> update(   "TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS",
                                [
                                    "PRECIO" => $precio["PRECIO"],
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID" => $precio["ID"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000032 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $precio_existente = $database->get("TBL_NODUM_INVENTARIO_LISTA_PRECIOS_PRODUCTOS", "*", ["ID" => $precio["ID"], "ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]);

        $clientes_con_lista = $database -> select("TBL_NODUM_COMERCIAL_CLIENTES", "*",
                                                    [
                                                        "ID_LISTA_PRECIOS" => $precio_existente["ID_LISTA_PRECIOS"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => "0",
                                                    ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000327 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        foreach ($clientes_con_lista as $cliente_lista)
        {
            $cliente_tiene_precio_producto = $database -> get("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE", "*",
                                                                [
                                                                    "ID_CLIENTE" => $cliente_lista["ID"],
                                                                    "ID_PRODUCTO" => $precio_existente["ID_PRODUCTO"],
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-100006 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($cliente_tiene_precio_producto)
            {
                $database->update("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                    [
                                        "PRECIO_PERSONALIZADO" => $precio_existente['PRECIO'],
                                        "ARCHIVADO" => "0",
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                    ], 
                                    [   
                                        "ID_PRODUCTO" => $precio_existente['ID_PRODUCTO'],
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CLIENTE" => $cliente_lista["ID"],
                                    ]       
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-100007 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            else
            {
                $database->insert("TBL_NODUM_PRODUCTOS_PRECIOS_POR_CLIENTE",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CLIENTE" => $cliente_lista["ID"],
                                        "ID_PRODUCTO" => $precio_existente['ID_PRODUCTO'],
                                        "PRECIO_PERSONALIZADO" => $precio_existente['PRECIO'],
                                        "USUARIO_CREACION" => $USUARIO
                                    ]     
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-100008 | ".$error_info[1];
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
        $response = ["response"=>"success", "title" => "Precio actualizado correctamente!", 
                    "message"=>"El precio fue actualizado exitosamente."];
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
                                    "RUTA_SERVICIO" => "PUT::/lista_precios/detalle_productos/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al actualizar el precio",
                            "message" => "No se pudo concretar la actualización debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al actualizar el precio",
                            "message" => "No se pudo concretar la actualización debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));

}, $entidad."_update_detalle_lista_precios");

// ==================== GET ALL PRODUCTOS visibles ====================
$router->map('GET', "$entidad/producto/inventario/visualizacion/", function () {
    global $database, $INSTANCIA;

    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];

    $respuesta = $database->action(function($database) use (&$INSTANCIA, &$codigo_error, &$mensaje_error, &$productos, $where, $limit, $pagina, $registros_pagina, $busqueda, &$tipo_error)
    {
        $proveedor = $_REQUEST["proveedor"];
        $categoria = $_REQUEST["categoria"];
        $visulizacion = $_REQUEST["visulizacion"];

        $id_almacen = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "[><]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => [ "CLAVE" => "ID"]
                                        ],
                                        [
                                            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"
                                        ],
                                        [
                                            "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "PEDIDO_ALMACEN_DEFAULT_SITIO"
                                        ]
        )["VALOR"];

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000002";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_almacen = ($id_almacen) ? $id_almacen : null;

        $where = "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO = 0 AND TBL_NODUM_INVENTARIO_ALMACENES.ID = ".$database->quote($id_almacen)." ";
        
        if($pagina && $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' && $pagina != '' && $registros_pagina != '') 
        {
            $limit = " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
        }
        else
        {
            $limit = "";
        }

        if($visulizacion != 'null' && $visulizacion != '')
        {
            $where .= " AND TBL_NODUM_INVENTARIO_PRODUCTOS.PUBLICAR =".$database->quote($visulizacion)." ";
        }

        if($categoria != 'null' && $categoria != '')
        {
            $where .= " AND TBL_NODUM_INVENTARIO_CATEGORIA.ID =".$database->quote($categoria)." ";
        }

        if($busqueda != 'null' && $busqueda != '') 
        {
            $where .= ( "AND (".
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        ") "
            );
        }

        $productos = $database->query("SELECT 
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.ID,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.SKU,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR AS PROVEEDOR,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.IMAGEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.COSTO_REFERENCIA AS ALMACEN_COSTO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_REFERENCIA AS ALMACEN_PRECIO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_ALMACENES.ID AS ID_ALMACEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID AS ID_PRODUCTO_ALMACEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS AS EXISTENCIAS,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.PUBLICAR,
                                                0 AS SELECTED,

                                                CONCAT('[', GROUP_CONCAT(CONCAT('{\"ID\":\"',  TBL_NODUM_INVENTARIO_CATEGORIA.ID, '\",\"CLAVE_CATEGORIA\":\"',TBL_NODUM_INVENTARIO_CATEGORIA.CLAVE_INTERNA_CATEGORIA, '\"', '}') SEPARATOR ','), ']') AS CATEGORIAS
                                                FROM TBL_NODUM_INVENTARIO_PRODUCTOS

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_PRODUCTO
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ARCHIVADO = 0

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_CATEGORIA ON TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_CATEGORIA = TBL_NODUM_INVENTARIO_CATEGORIA.ID
                                                    AND TBL_NODUM_INVENTARIO_CATEGORIA.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_CATEGORIA.ARCHIVADO = 0

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_ALMACENES ON TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = TBL_NODUM_INVENTARIO_ALMACENES.ID
                                                    AND TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO = 0

                                                WHERE
                                                    ".$where."
                                                    
                                                GROUP BY 
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.ID,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.SKU,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR,
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.IMAGEN,
                                                    TBL_NODUM_INVENTARIO_ALMACENES.ID
                                                ORDER BY TBL_NODUM_INVENTARIO_PRODUCTOS.ID DESC

                                                ".$limit.";

        ")->fetchAll(PDO::FETCH_ASSOC);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDS-000003";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $productos = array_map(function($producto) {
            $producto["CATEGORIAS"] = json_decode($producto["CATEGORIAS"], true);
            return $producto;
        }, $productos);
        return true;
    }, true);

    if($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $productos;
    }
    else
    {
        $response["response"] = "error";
        $response["title"] = "¡Error al intentar obtener la lista de productos!";
        $response["message"] = "No se pudo encontrar una lista de productos <br> <b> CÓDIGO: $codigo_error </b> <br> <b> MENSAJE: $mensaje_error </b> <br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>";
    }

    print_r(json_encode($response));        
}, $entidad . "_get_all_productos_inventario_visualizacion");

// =============== GET ALL CATEGORIAS POR INSTANCIA ==================
$router->map( 'GET', "$entidad/producto/all_categorias/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$categorias, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA)
    {
        $categorias = $database->select("TBL_NODUM_INVENTARIO_CATEGORIA",
                                            [
                                                "ID",
                                                "ID_INSTANCIA",
                                                "CLAVE_INTERNA_CATEGORIA",
                                                "NOMBRE_CORTO_CATEGORIA",
                                                "NOMBRE_LARGO_CATEGORIA",
                                                "ARCHIVADO",
                                                "FECHA_CREACION",
                                                "FECHA_ACTUALIZACION"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
                                        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-00050";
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
                        "data" => $categorias
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/nodum/inventario/catalogo_almacenes/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudo obtener los almacenes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudo obtener los almacenes debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_get_all_categorias_inventario");


// =============== GET ALL CATEGORIAS POR INSTANCIA ==================
$router->map( 'POST', "$entidad/producto/visualizacion/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $data = file_get_contents('php://input');
    $data = json_decode($data, true);   

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $data, $USUARIO)
    {

        if($data["APLICAR_A"] === "Campos seleccionados")
        {
            if($data["PRODUCTOS_SELECCIONADO"] == null || $data["PRODUCTOS_SELECCIONADO"] == "")
            {
                $codigo_error = "NDP-000001";
                $mensaje_error = "No se seleccionó ningún producto.";
                $tipo_error = "VALIDACION";
                return false;
            }

            $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                [
                                    "PUBLICAR" => $data["VISUALIZAR"],
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID" => $data["PRODUCTOS_SELECCIONADO"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
                            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00050";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }
        else if ($data["APLICAR_A"] === "Todos los productos")
        {
            $visulizacion = $data["FILT_VISUALIZACION"];
            $categoria = $data["FILT_CATEGORIA"];
            $busqueda = $data["FILT_BUSQUEDA"];
            $id_almacen = $database->get("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                            [
                                                "[><]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => [ "CLAVE" => "ID"]
                                            ],
                                            [
                                                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"
                                            ],
                                            [
                                                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "PEDIDO_ALMACEN_DEFAULT_SITIO"
                                            ]
            )["VALOR"];

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000002";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_almacen = ($id_almacen) ? $id_almacen : null;

            $where = "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO = 0 AND TBL_NODUM_INVENTARIO_ALMACENES.ID = ".$database->quote($id_almacen)." ";
            
            if($visulizacion != 'null' && $visulizacion != '')
            {
                $where .= " AND TBL_NODUM_INVENTARIO_PRODUCTOS.PUBLICAR =".$database->quote($visulizacion)." ";
            }

            if($categoria != 'null' && $categoria != '')
            {
                $where .= " AND TBL_NODUM_INVENTARIO_CATEGORIA.ID =".$database->quote($categoria)." ";
            }

            if($busqueda != 'null' && $busqueda != '') 
            {
                $where .= ( "AND (".
                            "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                            "OR TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                            "OR TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                            ") "
                );
            }

            $productos = $database->query("SELECT 
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.ID
                                                    FROM TBL_NODUM_INVENTARIO_PRODUCTOS

                                                    LEFT JOIN
                                                        TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_PRODUCTO
                                                        AND TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        AND TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ARCHIVADO = 0

                                                    LEFT JOIN
                                                        TBL_NODUM_INVENTARIO_CATEGORIA ON TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_CATEGORIA = TBL_NODUM_INVENTARIO_CATEGORIA.ID
                                                        AND TBL_NODUM_INVENTARIO_CATEGORIA.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        AND TBL_NODUM_INVENTARIO_CATEGORIA.ARCHIVADO = 0

                                                    LEFT JOIN
                                                        TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                        AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                        AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0

                                                    LEFT JOIN
                                                        TBL_NODUM_INVENTARIO_ALMACENES ON TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = TBL_NODUM_INVENTARIO_ALMACENES.ID
                                                        AND TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA
                                                        AND TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO = 0

                                                    WHERE
                                                        ".$where."
                                                        
                                                    GROUP BY 
                                                        TBL_NODUM_INVENTARIO_PRODUCTOS.ID
                                                    ORDER BY TBL_NODUM_INVENTARIO_PRODUCTOS.ID DESC;

            ")->fetchAll(PDO::FETCH_ASSOC);

            $ids = array_column($productos, 'ID');
            
            if(count($ids) != intval($data["TOTAL_PRODUCTOS"]))
            {
                $codigo_error = "NDP-000001";
                $mensaje_error = "Intento de vulnerabilidad en la cantidad de productos a actualizar.";
                $tipo_error = "VALIDACION";
                return false;
            }

            $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                [
                                    "PUBLICAR" => $data["VISUALIZAR"],
                                    "USUARIO_ACTUALIZACION" => $USUARIO
                                ],
                                [
                                    "ID" => $ids,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
                            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-00050";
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
                        "response" => "success",
                        "title" => "¡Se ha actualizado los productos!",
                        "message" => "Se ha actualizado la visualización de los productos correctamente."
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/nodum/inventario/catalogo_almacenes/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudo obtener los almacenes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se pudo obtener los almacenes debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_post_all_productos_inventario_visualizacion");

//===OBTENER GALERIA IMAGENES PRODUCTO===
$router->map('GET', "$entidad/galeria/obtener_imagenes/", function(){
    global $database, $INSTANCIA, $global_repopath, $global_reposerver, $USUARIO;

    $id_producto = $_GET["id_producto"] ?? null;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $imagenes = []; 

    $respuesta = $database->action(function($database) use (&$output_dir, &$id_producto, &$codigo_error, &$mensaje_error, &$tipo_error,&$INSTANCIA,&$global_repopath,&$global_reposerver,&$USUARIO,&$imagenes)
    {
        // Validar ID
        if (!$id_producto) 
        {
            $codigo_error = "NDP-00009";
            $mensaje_error = "ID de producto requerido";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

        // Verificar que el producto exista
        $existe = $database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", [
            "ID" => $id_producto,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$existe) 
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "El producto no existe";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

         // Obtener imágenes
        $imagenes = $database->select("TBL_NODUM_PRODUCTO_IMAGENES", [
            "ID",
            "NOMBRE_IMAGEN",
            "IMAGEN",
            "ORDEN"
        ], [ //Clausula where
            "AND" => [
                "ID_PRODUCTO" => $id_producto,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ],
            "ORDER" => ["ORDEN" => "ASC"]
        ]);

        if ($imagenes === false) {
            $error_info = $database->error();
            $codigo_error = "BDP-000020";
            $mensaje_error = $error_info[2] ?? "Error al obtener imágenes.";
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        return true;
    },true);

    // RESPUESTA EXITOSA
    if ($respuesta) 
    {
         // Base URL pública para acceder a las imágenes
        $url_base = $global_reposerver . "/nodum/inventario-productos";

        // Construir array limpio con solo los campos necesarios y URL correcta
        $campos_limpios = array_map(function($img) use ($url_base) {
            return [
                   "ID" => $img["ID"],
                   "NOMBRE_IMAGEN" => $img["NOMBRE_IMAGEN"],
                   "ORDEN" => $img["ORDEN"],
                   "url" => $url_base . "/" . $img["IMAGEN"]
            ];
        }, $imagenes);

        $response = [
                    "response" => "success",
                    "imagenes" => $campos_limpios
        ];
    } 
    else 
    {
        // REGISTRAR EN TBL_NODUM_SOPORTE_LOG_ERRORES
        $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$INSTANCIA, &$USUARIO) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/nodum/galeria/obtener_imagenes/",
                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
                    "USUARIO_INCIDENCIA" => $USUARIO,
            ]);

            return true;
        }, true);

        $response = [
                "response" => "error",
                "title" => "Error al obtener imágenes",
                "message" => "No se pudieron obtener las imágenes debido a un error interno. <br><b>CODIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><strong>Corrija el problema y si persiste contacte a soporte.</strong>"
        ];
    }

    print_r(json_encode($response));
},$entidad."_obtener_imagenes");

//====UPLOAD GALERIA IMAGENES PRODUCTO====
$router->map('POST', "$entidad/galeria/subir_imagenes/", function(){
    global $database, $INSTANCIA, $global_repopath, $USUARIO;
    
    $output_dir = $global_repopath . "/nodum/inventario-productos";
    $id_producto = $_REQUEST["id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$output_dir, &$id_producto, &$codigo_error, &$mensaje_error, &$tipo_error,&$INSTANCIA,&$global_repopath,&$USUARIO)
    {
        //Validar si el producto existe antes de todo
        $existe_producto = $database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", [
            "ID" => $id_producto,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$existe_producto) {
            $codigo_error = "NDP-000009";
            $mensaje_error = "El producto no existe";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

        if (!isset($_FILES["imagenes"])) {//Verificar envio de imagenes
            $codigo_error = "NDP-000009";
            $mensaje_error = "No se enviaron imágenes.";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $files = $_FILES["imagenes"];

        // Manejo de un solo archivo: convertir a array
        if (!is_array($files["name"])) {
            $files = [
                "name" => [$files["name"]],
                "tmp_name" => [$files["tmp_name"]],
                "type" => [$files["type"]],
                "error" => [$files["error"]],
                "size" => [$files["size"]]
            ];
        }

        $cantidad = count($files["name"]);

        for ($i = 0; $i < $cantidad; $i++) 
        {
            $nombre_original = $files["name"][$i];
            $tmp_name = $files["tmp_name"][$i];

            if (!$nombre_original || !$tmp_name) continue;

            //Nombre de archivo hash y normal
            $nombre_limpio = str_replace(" ", "-", $nombre_original);
            $ext = pathinfo($nombre_limpio, PATHINFO_EXTENSION);
            $base = str_replace(".".$ext, "", $nombre_limpio);
            $hash = md5(date("YmdHisu").uniqid());
            $nuevo_nombre = $hash . "." . $ext;

            //Extensiones permitidas
            $ext_permitidas = ['jpg', 'jpeg', 'png', "webp"];
            if (!in_array(strtolower($ext), $ext_permitidas)) 
            {
                $codigo_error = "NDP-000009";
                $mensaje_error = "Extensión no permitida: $ext, elige un archivo jpg, png o jpeg";
                $tipo_error = "VALIDACION DE TIPO DE ARCHIVO";
                return false;
            }

            //Validar archivo subido
            if (!is_uploaded_file($tmp_name)) 
            {
                $codigo_error = "NDP-000009";
                $mensaje_error = "Archivo no fue subido por HTTP POST: $nombre_original";
                $tipo_error = "VALIDACION DE ARCHIVO";
                return false;
            }

            //Ruta del archivo
            $ruta_final = $output_dir . "/" . $nuevo_nombre;

            //Mover el archivo
            if (!move_uploaded_file($tmp_name, $ruta_final)) 
            {
                $codigo_error = "NDP-000009";
                $mensaje_error = "No se pudo mover el archivo: $nombre_original";
                $tipo_error = "ERROR DE SUBIDA";
                return false;
            }

            // Obtener el siguiente orden
            $ultimo_orden = $database->max("TBL_NODUM_PRODUCTO_IMAGENES", "ORDEN", [
                "ID_PRODUCTO" => $id_producto
            ]);

            $nuevo_orden = is_null($ultimo_orden) ? 1 : $ultimo_orden + 1;

            // Insertar los datos para la imagen o las imagenes del producto
            $database->insert("TBL_NODUM_PRODUCTO_IMAGENES", [
                "ID_INSTANCIA"   => $INSTANCIA,
                "ID_PRODUCTO"    => $id_producto,
                "IMAGEN"         => $nuevo_nombre,
                "NOMBRE_IMAGEN"  => $nombre_limpio,
                "ORDEN"          => $nuevo_orden,
                "USUARIO_CREACION" => $USUARIO,
                "USUARIO_ACTUALIZACION" => $USUARIO,
                "ARCHIVADO" => 0,
            ]);
        }

        $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDP-000019";
                $mensaje_error = $error_info[2];
                $tipo_error = "INSERCION SQL";
                return false;
            }

        $id_error = $database->id();

    },true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Imagenes agregadas!",
                        "message" => "Se han añadido las imagenes correctamente."
                    ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/nodum/galeria/producto_imagenes/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
        }, true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al insertar imagenes",
                            "message" => "No se pudieron subir las imagenes debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Corrijalo y si el problema persiste Contacte a soporte y envíe una captura del error </strong>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al insertar imagenes",
                            "message" => "No se pudieron subir las imagenes debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        } 
    }
    print_r(json_encode($response));
},$entidad."_galeria_imagenes");

//====REORDENAR GALERIA IMAGENES====
$router->map('POST', "$entidad/galeria/producto_imagenes/reordenar/", function() {
    global $database,$INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);

    $id_producto = $data["id_producto"] ?? null;
    $orden_imagenes = $data["data"] ?? null;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$id_producto, &$orden_imagenes, &$INSTANCIA, &$USUARIO) {
        // Validar producto
        if (!$id_producto) 
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "No se indicó el id del producto.";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        //Verificar existencias del producto
        $existe_producto = $database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", [
            "ID" => $id_producto,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$existe_producto) 
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "El producto no existe o no pertenece a esta instancia.";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

        // Validar orden de imagenes
        if (!is_array($orden_imagenes) || count($orden_imagenes) == 0) 
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "El orden de imágenes está vacío o es inválido.";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        // Actualizar orden para cada imagen
        foreach ($orden_imagenes as $item) 
        {
            $id_imagen = $item["id_imagen"] ?? null;
            $orden = $item["orden"] ?? null;

             //Verificar existencia de la imagen
            $existe_imagen = $database->has("TBL_NODUM_PRODUCTO_IMAGENES", [
                "ID" => $id_imagen,
                "ID_PRODUCTO" => $id_producto,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            if (!$existe_imagen) 
            {
                $codigo_error = "NDP-000009";
                $mensaje_error = "La imagen con ID " . $id_imagen . " no pertenece al producto o no existe.";
                $tipo_error = "VALIDACION DE IMAGENES";
                return false;
            }

            if (!$id_imagen || !is_numeric($orden)) continue;

            $res = $database->update("TBL_NODUM_PRODUCTO_IMAGENES", [ //Actualiza el orden de las imagenes
                "ORDEN" => (int)$orden,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ], [
                "ID" => $id_imagen,
                "ID_PRODUCTO" => $id_producto,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            if ($res === false) 
            {
                $codigo_error = "BDP-000019";
                $mensaje_error = "Error al actualizar el orden de la imagen ID $id_imagen.";
                $tipo_error = "INSERCION SQL";
                return false;
            }
        }
        return true;
    }, true);

    if (!$respuesta) 
    {
        $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$INSTANCIA, &$USUARIO) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => $tipo_error,
                        "CODIGO" => $codigo_error,
                        "DESCRIPCION" => $mensaje_error,
                        "RUTA_SERVICIO" => "POST::/nodum/galeria/producto_imagenes/reordenar/",
                        "UBICACION_ARCHIVO" => "nodum-inventario.php",
                        "USUARIO_INCIDENCIA" => $USUARIO,
            ]);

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

        $response = [
                    "response" => "error",
                    "title" => "Error al reordenar imágenes",
                    "message" => "No se pudo actualizar el orden debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Corrijalo y si el problema persiste Contacte a soporte y envíe una captura del error </strong>"
        ];
    } 
    else 
    {
        $response = [
                    "response" => "success",
                    "title" => "¡Orden actualizado!",
                    "message" => "El orden de las imágenes se actualizó correctamente."
        ];
    }

    print_r(json_encode($response));
},$entidad."_reordenar_imagenes");

//====ELIMINAR IMAGENES GALERIA====
$router->map('POST', "$entidad/galeria/producto_imagenes/eliminar/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);

    $ids_imagen = $data["ids_imagen"] ?? null; //Arreglo de imagenes

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$ids_imagen, &$INSTANCIA, &$USUARIO) {

        //Si no hay imagenes seleccionadas para eliminar
        if (!$ids_imagen || !is_array($ids_imagen) || count($ids_imagen) === 0) 
        {
            $codigo_error = "NDP-000009 ";
            $mensaje_error = "No se proporcionaron imágenes para eliminar.";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        foreach ($ids_imagen as $id) 
        {
            // Verifica que la imagen exista
            $existe = $database->has("TBL_NODUM_PRODUCTO_IMAGENES", [
                "ID" => $id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            if (!$existe) {
                $codigo_error = "NDP-000009";
                $mensaje_error = "La imagen con ID $id no existe o ya fue eliminada.";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            // Borrado lógico
            $res = $database->update("TBL_NODUM_PRODUCTO_IMAGENES", [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ], [
                "ID" => $id,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            if ($res === false) 
            {
                $codigo_error = "BDP-000019";
                $mensaje_error = "Error al eliminar la imagen con ID $id.";
                $tipo_error = "ACTUALIZACION SQL";
                return false;
            }
        }

        return true;
    }, true);

    if ($respuesta) 
    {
        $response = [
                    "response" => "success",
                    "title" => "Imagen eliminada",
                    "message" => "La imagen fue eliminada correctamente"
        ];
    } 
    else 
    {
        $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$INSTANCIA, &$USUARIO) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => $tipo_error,
                        "CODIGO" => $codigo_error,
                        "DESCRIPCION" => $mensaje_error,
                        "RUTA_SERVICIO" => "POST::/nodum/galeria/producto_imagenes/eliminar/",
                        "UBICACION_ARCHIVO" => "nodum-inventario.php",
                        "USUARIO_INCIDENCIA" => $USUARIO,
            ]);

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

        $response = [
                    "response" => "error",
                    "title" => "Error al eliminar imágenes",
                    "message" => "No se pudo borrar la imagen debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Corrijalo y si el problema persiste Contacte a soporte y envíe una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_eliminar_imagen_galeria");

//====EDITAR IMAGENES GALERIA====
$router->map('POST', "$entidad/galeria/producto_imagenes/editar/", function() {
    global $database, $INSTANCIA, $global_repopath, $USUARIO;

    $output_dir = $global_repopath . "/nodum/inventario-productos";
    $id_imagen = $_REQUEST["id_imagen"] ?? null;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$id_imagen, &$output_dir, &$codigo_error, &$mensaje_error, &$tipo_error, &$INSTANCIA, &$USUARIO) {
        
        if (!$id_imagen) //Validacion de id de imagen
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "No se indicó el ID de la imagen.";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $imagen_existente = $database->get("TBL_NODUM_PRODUCTO_IMAGENES", "*", [
            "ID" => $id_imagen,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        if (!$imagen_existente)  //Validar que la imagen exista
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "La imagen no existe o ya fue eliminada.";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

        if (!isset($_FILES["imagen"])) //Validar envio de imagen
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "No se envió ninguna imagen en la petición.";
            $tipo_error = "VALIDACION DE ARCHIVO";
            return false;
        }

        $file = $_FILES["imagen"];
        $nombre_original = $file["name"];
        $tmp_name = $file["tmp_name"];

        if (!$nombre_original || !$tmp_name) //Verificacion de archivos validos
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "El archivo enviado es inválido o está vacío.";
            $tipo_error = "VALIDACION DE ARCHIVO";
            return false;
        }

        $ext = pathinfo($nombre_original, PATHINFO_EXTENSION);
        $nombre_limpio = str_replace(" ", "-", $nombre_original);
        $hash = md5(date("YmdHisu") . uniqid());
        $nuevo_nombre = $hash . "." . $ext;

        $ext_permitidas = ['jpg', 'jpeg', 'png']; //Validacion de extensiones de imagen
        if (!in_array(strtolower($ext), $ext_permitidas)) 
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "Extensión no permitida: $ext, elige un archivo jpg, png o jpeg";
            $tipo_error = "VALIDACION DE TIPO DE ARCHIVO";
            return false;
        }

        if (!is_uploaded_file($tmp_name)) //Validacion de subida
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "El archivo no fue subido correctamente.";
            $tipo_error = "ERROR DE SUBIDA";
            return false;
        }

        $ruta_final = $output_dir . "/" . $nuevo_nombre;

        if (!move_uploaded_file($tmp_name, $ruta_final)) 
        {
            $codigo_error = "NDP-000009";
            $mensaje_error = "No se pudo guardar la nueva imagen.";
            $tipo_error = "ERROR DE SISTEMA";
            return false;
        }

        $imagen_anterior = $output_dir . "/" . $imagen_existente["IMAGEN"];
        if (file_exists($imagen_anterior)) 
        {
            unlink($imagen_anterior);
        }

        $res = $database->update("TBL_NODUM_PRODUCTO_IMAGENES", [ //Actualizar la imagen
            "IMAGEN" => $nuevo_nombre,
            "NOMBRE_IMAGEN" => $nombre_limpio,
            "USUARIO_ACTUALIZACION" => $USUARIO
        ], [
            "ID" => $id_imagen,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if ($res === false)  //Validacion de actualizacion
        {
            $codigo_error = "BDP-000019";
            $mensaje_error = "No se pudo actualizar la imagen.";
            $tipo_error = "ACTUALIZACION SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) //Si la respuesta fue exitosa
    {
        $response = [
                    "response" => "success",
                    "title" => "Imagen actualizada",
                    "message" => "La imagen fue reemplazada exitosamente."
        ];
    } 
    else //En caso de fallo
    {
        $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$INSTANCIA, &$USUARIO) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => $tipo_error,
                        "CODIGO" => $codigo_error,
                        "DESCRIPCION" => $mensaje_error,
                        "RUTA_SERVICIO" => "POST::/nodum/galeria/producto_imagenes/editar/",
                        "UBICACION_ARCHIVO" => "nodum-inventario.php",
                        "USUARIO_INCIDENCIA" => $USUARIO,
            ]);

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

        $response = [
                    "response" => "error",
                    "title" => "Error al editar imagen",
                    "message" => "No se pudo actualizar la imagen debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Corrijalo y si el problema persiste Contacte a soporte y envíe una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_editar_imagen_galeria");


//====ACTUALIZAR VISUALIZACION DE SECCIONES====
$router->map('PUT', "$entidad/secciones/eliminar/", function() {
    global $database, $INSTANCIA, $USUARIO;
    $data = json_decode(file_get_contents("php://input"), true);
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $id_error = 0;

    $id_seccion = $data["id_seccion"] ?? null;

    $respuesta = $database->action(function($database) use (&$id_seccion, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) {
        if (!$id_seccion) {
            $codigo_error = "NDP-000001";
            $mensaje_error = "No se indicó el id de la sección.";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $existe_seccion = $database->has("TBL_NODUM_PRODUCTO_SECCIONES", [
            "ID" => $id_seccion,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        if (!$existe_seccion) {
            $codigo_error = "NDP-000002";
            $mensaje_error = "La sección no existe o ya fue eliminada.";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

        $res = $database->update("TBL_NODUM_PRODUCTO_SECCIONES", [
            "ARCHIVADO" => 1,
            "USUARIO_ACTUALIZACION" => $USUARIO
        ], [
            "ID" => $id_seccion,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if ($res === false) {
            $codigo_error = "BDP-00001";
            $mensaje_error = "Error al eliminar la sección.";
            $tipo_error = "ACTUALIZACION SQL";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Sección eliminada",
            "message" => "La sección fue eliminada correctamente."
        ];
    } else {
        $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "PUT::/nodum/secciones/eliminar/",
                "UBICACION_ARCHIVO" => "nodum-inventario.php",
                "USUARIO_INCIDENCIA" => $USUARIO,
            ]);
            $id_error = $database->id();
            return true;
        }, true);

        $response = [
            "response" => "error",
            "title" => "Error al eliminar sección",
            "message" => "No se pudo borrar la sección debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Corrija el problema y si persiste contacte a soporte y envíe una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_seccion_eliminar");

//====REORDENAR SECCIONES PRODUCTO====
$router->map('PUT', "$entidad/secciones/reordenar/", function() {
    global $database,$INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);

    $id_producto = $data["id_producto"] ?? null;
    $orden_secciones = $data["data"] ?? null;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$id_producto, &$orden_secciones, &$INSTANCIA, &$USUARIO) {
        // Validar producto
        if (!$id_producto) {
            $codigo_error = "NDP-000009";
            $mensaje_error = "No se indicó el id del producto.";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        //Verificar la existencia del producto
        $existe_producto = $database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", [
            "ID" => $id_producto,
            "ID_INSTANCIA" => $INSTANCIA
        ]);

        if (!$existe_producto) {
            $codigo_error = "NDP-000009";
            $mensaje_error = "El producto no existe o no pertenece a esta instancia.";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

        // Validar orden de las secciones
        if (!is_array($orden_secciones) || count($orden_secciones) == 0) {
            $codigo_error = "NDP-000009";
            $mensaje_error = "El orden de las secciones está vacío o es inválido.";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        // Actualizar orden para cada sección
        foreach ($orden_secciones as $item) {
            $id_seccion = $item["id_seccion"] ?? null;
            $orden = $item["orden"] ?? null;

             //Verificar existencia de la sección
            $existe_seccion = $database->has("TBL_NODUM_PRODUCTO_SECCIONES", [
                "ID" => $id_seccion,
                "ID_PRODUCTO" => $id_producto,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            if (!$existe_seccion) {
                $codigo_error = "NDP-000009";
                $mensaje_error = "La sección con ID " . $id_seccion . " no pertenece al producto o no existe.";
                $tipo_error = "VALIDACION DE SECCIONES";
                return false;
            }

            if (!$id_seccion || !$orden || !is_numeric($orden)) continue;

            $res = $database->update("TBL_NODUM_PRODUCTO_SECCIONES", [
                "ORDEN" => (int)$orden,
                "USUARIO_ACTUALIZACION" => $USUARIO
            ], [
                "ID" => $id_seccion,
                "ID_PRODUCTO" => $id_producto,
                "ID_INSTANCIA" => $INSTANCIA
            ]);

            if ($res === false) {
                $codigo_error = "BDP-000019";
                $mensaje_error = "Error al actualizar el orden de la sección ID $id_seccion.";
                $tipo_error = "INSERCION SQL";
                return false;
            }
        }
        return true;
    }, true);

    if (!$respuesta) {
        $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$INSTANCIA, &$USUARIO) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => $tipo_error,
                        "CODIGO" => $codigo_error,
                        "DESCRIPCION" => $mensaje_error,
                        "RUTA_SERVICIO" => "PUT::/nodum/secciones/reordenar/",
                        "UBICACION_ARCHIVO" => "nodum-inventario.php",
                        "USUARIO_INCIDENCIA" => $USUARIO,
            ]);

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

        $response = [
                    "response" => "error",
                    "title" => "Error al reordenar imágenes",
                    "message" => "No se pudo actualizar el orden debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Corrijalo y si el problema persiste Contacte a soporte y envíe una captura del error </strong>"
        ];
    } 
    else 
    {
        $response = [
                    "response" => "success",
                    "title" => "¡Orden actualizado!",
                    "message" => "El orden de las secciones se actualizó correctamente."
        ];
    }

    print_r(json_encode($response));
},$entidad."_reordenar_secciones");

//====OBTENER SECCION ====
$router->map('GET', "$entidad/secciones/obtener/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $id_seccion = $_REQUEST["id"] ?? null;
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $seccion = [];

    $respuesta = $database->action(function($database) use (&$id_seccion, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, &$seccion) {
        if (!$id_seccion) {
            $codigo_error = "NDP-000001";
            $mensaje_error = "No se indicó el id de la sección.";
            $tipo_error = "VALIDACION DE PARAMETROS";
            return false;
        }

        $seccion = $database->get("TBL_NODUM_PRODUCTO_SECCIONES", "*", [
            "ID" => $id_seccion,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);

        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDP-00001";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if (!$seccion) {
            $codigo_error = "NDP-000002";
            $mensaje_error = "La sección no existe o ya fue eliminada.";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Sección obtenida",
            "message" => "La información de la sección fue obtenida correctamente.",
            "data" => $seccion
        ];
    } else {
        $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "TIPO" => $tipo_error,
                "CODIGO" => $codigo_error,
                "DESCRIPCION" => $mensaje_error,
                "RUTA_SERVICIO" => "GET::/nodum/secciones/obtener/",
                "UBICACION_ARCHIVO" => "nodum-inventario.php",
                "USUARIO_INCIDENCIA" => $USUARIO,
            ]);
            $id_error = $database->id();
            return true;
        }, true);

        $response = [
            "response" => "error",
            "title" => "Error al obtener sección",
            "message" => "No se pudo obtener la sección debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Corrija el problema y si persiste contacte a soporte y envíe una captura del error </strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_seccion_obtener");

$router->map('POST', "$entidad/secciones/insertar/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    // Validaciones
    $titulo = $data["TITULO"] ?? null;
    $descripcion = $data["DESCRIPCION"] ?? null;
    $id_producto = $data["ID_PRODUCTO"] ?? null;
    $imagen = $data["IMAGEN"] ?? null;
    $nombre_imagen = $data["NOMBRE_IMAGEN"] ?? null;

    if (!$titulo || !$descripcion || !$id_producto) {
        $response = [
            "response" => "error",
            "title" => "Datos faltantes",
            "message" => "El título, la descripción y el ID del producto son obligatorios."
        ];
        print_r(json_encode($response));
        return;
    }

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO, $titulo, $descripcion, $id_producto, $imagen, $nombre_imagen, &$id_seccion) {
        // Validar existencia del producto
        $existe_producto = $database->has("TBL_NODUM_INVENTARIO_PRODUCTOS", [
            "ID" => $id_producto,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);
        if (!$existe_producto) {
            $codigo_error = "NDP-000003";
            $mensaje_error = "El producto no existe o está archivado.";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

        // Obtener el último orden
        $ultimo_orden = $database->max("TBL_NODUM_PRODUCTO_SECCIONES", "ORDEN", [
            "ID_PRODUCTO" => $id_producto,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);
        $nuevo_orden = is_null($ultimo_orden) ? 1 : $ultimo_orden + 1;

        // Insertar la sección
        $database->insert("TBL_NODUM_PRODUCTO_SECCIONES", [
            "ID_PRODUCTO" => $id_producto,
            "ID_INSTANCIA" => $INSTANCIA,
            "TITULO" => $titulo,
            "DESCRIPCION" => $descripcion,
            "IMAGEN" => $imagen,
            "NOMBRE_IMAGEN" => $nombre_imagen,
            "ORDEN" => $nuevo_orden,
            "USUARIO_CREACION" => $USUARIO,
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "ARCHIVADO" => 0
        ]);
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BDP-00001";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $id_seccion = $database->id();
        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Sección creada",
            "message" => "La sección fue creada correctamente.",
            "id_seccion" => $id_seccion
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al crear sección",
            "message" => "No se pudo crear la sección. <br><b>CODIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><strong>Corrija el problema y si persiste contacte a soporte.</strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_seccion_insertar");
    
$router->map('PUT', "$entidad/secciones/actualizar/", function() {
    global $database, $INSTANCIA, $USUARIO;

    $data = json_decode(file_get_contents("php://input"), true);

    $id_seccion = $data["ID"] ?? null;
    $titulo = $data["TITULO"] ?? null;
    $descripcion = $data["DESCRIPCION"] ?? null;
    $imagen = $data["IMAGEN"] ?? null;
    $nombre_imagen = $data["NOMBRE_IMAGEN"] ?? null;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    if (!$id_seccion || !$titulo || !$descripcion) {
        $response = [
            "response" => "error",
            "title" => "Datos faltantes",
            "message" => "El ID, título y descripción son obligatorios."
        ];
        print_r(json_encode($response));
        return;
    }

    $respuesta = $database->action(function($database) use (&$id_seccion, &$titulo, &$descripcion, &$imagen, &$nombre_imagen, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $USUARIO) {
        $existe_seccion = $database->has("TBL_NODUM_PRODUCTO_SECCIONES", [
            "ID" => $id_seccion,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]);
        if (!$existe_seccion) {
            $codigo_error = "NDP-000002";
            $mensaje_error = "La sección no existe o ya fue eliminada.";
            $tipo_error = "VALIDACION DE DATOS";
            return false;
        }

        $update_data = [
            "TITULO" => $titulo,
            "DESCRIPCION" => $descripcion,
            "USUARIO_ACTUALIZACION" => $USUARIO,
            "IMAGEN" => $imagen,
            "NOMBRE_IMAGEN" => $nombre_imagen
        ];

        $res = $database->update("TBL_NODUM_PRODUCTO_SECCIONES", $update_data, [
            "ID" => $id_seccion,
            "ID_INSTANCIA" => $INSTANCIA
        ]);
        if ($res === false) {
            $codigo_error = "BDP-00001";
            $mensaje_error = "Error al actualizar la sección.";
            $tipo_error = "ACTUALIZACION SQL";
            return false;
        }
        return true;
    }, true);

    if ($respuesta) {
        $response = [
            "response" => "success",
            "title" => "Sección actualizada",
            "message" => "La sección fue actualizada correctamente."
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Error al actualizar sección",
            "message" => "No se pudo actualizar la sección. <br><b>CODIGO: $codigo_error</b><br><b>MENSAJE: $mensaje_error</b><br><strong>Corrija el problema y si persiste contacte a soporte.</strong>"
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_seccion_actualizar");

// ================ GET ALL PRODUCTOS PICKUP ================= 
$router->map( 'GET', "$entidad/all_productos-inventario-pickup/", function(){
    global $database, $INSTANCIA, $USUARIO;

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];
    $busqueda = $_REQUEST["busqueda"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$busqueda, &$total_productos, &$lista_productos, &$codigo_error, &$mensaje_error, &$tipo_error, $INSTANCIA, $pagina, $registros_pagina)
    {
        //Implementación dinámica de condiciones de la consulta
        $where = "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA = ".$database->quote($INSTANCIA)." AND TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO = 0 ";
        
        if($pagina && $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' && $pagina != '' && $registros_pagina != '') 
        {
            $limit = " LIMIT ".(($pagina - 1) * $registros_pagina).", ".$registros_pagina;
        }
        else
        {
            $limit = "";
        }

        if($busqueda != 'null' && $busqueda != '') 
        {
            $where .= ( "AND (".
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_CATEGORIA.CLAVE_INTERNA_CATEGORIA LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_CATEGORIA.NOMBRE_CORTO_CATEGORIA LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        "OR TBL_NODUM_INVENTARIO_CATEGORIA.NOMBRE_LARGO_CATEGORIA LIKE " . $database->quote("%%".$busqueda."%%") . " ".
                        ") "
            );
        }

        $lista_productos = $database->query("SELECT 
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.ID,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.SKU,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.DESCRIPCION,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR AS PROVEEDOR,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.IMAGEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.PRECIO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.COSTO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.COSTO_REFERENCIA AS ALMACEN_COSTO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.PRECIO_REFERENCIA AS ALMACEN_PRECIO_REFERENCIA,
                                                TBL_NODUM_INVENTARIO_ALMACENES.ID AS ID_ALMACEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID AS ID_PRODUCTO_ALMACEN,
                                                TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.EXISTENCIAS AS EXISTENCIAS,
                                                TBL_NODUM_INVENTARIO_PRODUCTOS.PUBLICAR,

                                                CONCAT('[', GROUP_CONCAT(CONCAT('{\"ID\":\"',  TBL_NODUM_INVENTARIO_CATEGORIA.ID, '\",\"CLAVE_CATEGORIA\":\"',TBL_NODUM_INVENTARIO_CATEGORIA.CLAVE_INTERNA_CATEGORIA, '\"', '}') SEPARATOR ','), ']') AS CATEGORIAS
                                                FROM TBL_NODUM_INVENTARIO_PRODUCTOS

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_PRODUCTO
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ARCHIVADO = 0

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_CATEGORIA ON TBL_NODUM_INVENTARIO_PRODUCTO_CATEGORIA.ID_CATEGORIA = TBL_NODUM_INVENTARIO_CATEGORIA.ID
                                                    AND TBL_NODUM_INVENTARIO_CATEGORIA.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_CATEGORIA.ARCHIVADO = 0

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN ON TBL_NODUM_INVENTARIO_PRODUCTOS.ID = TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ARCHIVADO = 0

                                                LEFT JOIN
                                                    TBL_NODUM_INVENTARIO_ALMACENES ON TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN = TBL_NODUM_INVENTARIO_ALMACENES.ID
                                                    AND TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA = TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA
                                                    AND TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO = 0

                                                WHERE
                                                    ".$where."
                                                    
                                                GROUP BY 
                                                    TBL_NODUM_INVENTARIO_PRODUCTOS.ID
                                                ORDER BY TBL_NODUM_INVENTARIO_PRODUCTOS.ID DESC

                                                ".$limit.";

        ")->fetchAll(PDO::FETCH_ASSOC);
    
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDP-000005 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $lista_productos = array_map(function($producto) {
           $producto['CATEGORIAS'] = json_decode($producto['CATEGORIAS'], true);
           return $producto;
        }, $lista_productos);
        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Productos obtenidos correctamente",
                        "message" => "Se obtuvieron todos los productos",
                        "data" => $lista_productos,
                        "TOTAL_REGISTROS" => count($lista_productos),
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
                                    "RUTA_SERVICIO" => "GET::/all_productos-inventario-pickup/",
                                    "UBICACION_ARCHIVO" => "nodum-productos.php",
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
                            "title" => "Error al obtener los productos",
                            "message" => "No se pudo obtener la lista de productos debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener lps productos",
                            "message" => "No se pudo obtener la lista de productos debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }
    print_r(json_encode($response));


}, $entidad."get_all_productos-inventario-pickup");

// ================ GET ALL PROVEEDORES (PARA FILTROS) ================= 
$router->map( 'GET', "$entidad/all_proveedores/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$total, &$data)
    {
        // Obtener proveedores únicos de productos activos
        $data = $database->query("SELECT DISTINCT 
                                    TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR as id,
                                    TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR as nombre
                                FROM TBL_NODUM_INVENTARIO_PRODUCTOS 
                                WHERE TBL_NODUM_INVENTARIO_PRODUCTOS.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                    AND TBL_NODUM_INVENTARIO_PRODUCTOS.ARCHIVADO = 0 
                                    AND TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR IS NOT NULL 
                                    AND TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR != ''
                                ORDER BY TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PROVEEDOR ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = 'BDP-000042 | ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $total = count($data);
        return true;
    }, true);
    
    if ($respuesta)
    {                             
        $response = [
            "response" => "success", 
            "title" => "Proveedores obtenidos correctamente", 
            "message" => "Se obtuvieron todos los proveedores únicos",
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
                                    "RUTA_SERVICIO" => "GET::/all_proveedores/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "Error al obtener los proveedores",
                            "message" => "No se obtuvieron los proveedores <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los proveedores",
                            "message" => "No se obtuvieron los proveedores debido a un error interno. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."get_all_proveedores_inventario");


// ================ GET FILTROS ALMACENES ================= 
$router->map( 'GET', "$entidad/all_almacenes_filtros/", function(){
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$total, &$data)
    {
            $data = $database->select("TBL_NODUM_INVENTARIO_ALMACENES",
                                        [
                                            "ID",
                                            "NOMBRE_ALMACEN"
                                        ],
                                        [
                                            "TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA, 
                                            "TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO" => 0,
                                            "ORDER" => ["TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN" => "ASC"]
                                        ]
                                    );

            $data = array_map(function($almacen) {
                 return [
                            'id' => $almacen['ID'],
                            'nombre' => $almacen['NOMBRE_ALMACEN']
                        ];
                    }, $data);

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = 'BDP-000043 | ' . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

            $total = count($data);
            return true;
    }, true);
    
    if ($respuesta)
        {
                $response = [
                    "response" => "success",
                    "title" => "Almacenes obtenidos correctamente",
                    "message" => "Se obtuvieron todos los almacenes para filtros",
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
                                    "RUTA_SERVICIO" => "GET::/filtros/almacenes/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se obtuvieron los almacenes <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error al obtener los almacenes",
                            "message" => "No se obtuvieron los almacenes debido a un error interno. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."get_filtros_almacenes_inventario");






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
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/objeto_impuesto/",
                                    "UBICACION_ARCHIVO" => "Nodum-inventario.php",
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
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/unidad_producto/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/producto_servicio/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_impuestos/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_impuestos/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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

        $producto_impuestos = $database->select("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                                [
                                                    "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS" => ["CLAVE_IMPUESTO" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA" => ["CLAVE_TASA_O_CUOTA" => "CLAVE"]
                                                ],
                                                [
                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.ID (ID_IMPUESTO)",
                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN",
                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO",

                                                    "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                    "OPERACION" => Medoo\Medoo::raw("'ACTUALIZAR'"),
                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO",

                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_IMPUESTO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.DESCRIPCION(IMPUESTO)",

                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.CLAVE_TASA_O_CUOTA",
                                                    // "TBL_NODUM_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MAXIMO(TASA_CUOTA_SELECTED)",

                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.TIPO_FACTOR",


                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.VALOR_ASIGNADO_IMPUESTO(TASA_CUOTA_SELECTED)",
                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO",
                                                ],
                                                [
                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO" => $id_producto,
                                                    "TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO" => 0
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
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_impuestos_aplicados/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_tasa_cuota_by_impuesto/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "GET::/fiscal/get_nombre_impuesto/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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





$router->map( 'GET', "$entidad/fiscal/all_almacenes/", function(){
    global $database, $INSTANCIA;

    $response = array();

    $select = "*";

    $from = "TBL_NODUM_INVENTARIO_ALMACENES";

    $where = [
                "TBL_NODUM_INVENTARIO_ALMACENES.ID_INSTANCIA" => $INSTANCIA, 
                "TBL_NODUM_INVENTARIO_ALMACENES.ARCHIVADO" => 0
            ];
    $where["ORDER"] = ["TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN" => "ASC"];

    $results = $database->select($from, $select, $where);
    $total = $database->count($from, $select ,$where);

    $response["response"] = "ok";
    $response["data"] = $results;
    $response["total"] = $total;

    print_r(json_encode($response));

}, $entidad."get_almacenes_all");


$router->map('GET', "$entidad/facturacion/permisos_facturacion/", function () {
    global $database, $INSTANCIA;

    $data = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => 78,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_GENERALES"
                                    ]
    );
    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    if(count($data) == 0)
    {
        $codigo_error = "INT-001";
        $mensaje_error = "Variables de configuración no encontradas";
    }
    else
    {
        $data = array_reduce($data, function($variable, $variable_arreglo)
        {
            if($variable_arreglo["TIPO_DATO"] == "boolean")
            {
                $variable[$variable_arreglo["CLAVE"]] = filter_var($variable_arreglo["VALOR"], FILTER_VALIDATE_BOOLEAN);
            }
            elseif($variable_arreglo["TIPO_DATO"] == "integer")
            {
                $variable[$variable_arreglo["CLAVE"]] = intval($variable_arreglo["VALOR"]);
            }
            elseif($variable_arreglo["TIPO_DATO"] == "decimal")
            {
                $variable[$variable_arreglo["CLAVE"]] = floatval($variable_arreglo["VALOR"]);
            }
            elseif($variable_arreglo["TIPO_DATO"] == "array")
            {
                $variable[$variable_arreglo["CLAVE"]] = json_decode($variable_arreglo["VALOR"], true);;
            }
            else
            {
                $variable[$variable_arreglo["CLAVE"]] = $variable_arreglo["VALOR"];
            }
            return $variable;
        }, array());
    }
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else 
    {
        $response["response"] = "error";
        $response["title"] = "Configuración no disponible";
        $response["message"] = ["No se pudieron encontrar las configuraciones necesarias: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> 
                                <br> <b>Contacta a tu administrador o a soporte para revisar la configuración general de este apartado</b>"];
    }
    
    print_r(json_encode($response));
}, $entidad . "get_permisos_facturacion");

$router->map('PUT', "$entidad/producto/actualizar_precios_impuestos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, &$other_returns)
    {
        if(!isset($data["ID_PRODUCTO"]) || !isset($data["PRECIO_CON_IMPUESTOS"]))
        {
            $codigo_error = "ERR-000000000 | Faltan campos obligatorios";
            $mensaje_error = "Se requieren ID_PRODUCTO y PRECIO_CON_IMPUESTOS";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $data["ID_PRODUCTO"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Producto no encontrado";
            $mensaje_error = "No existe un producto con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                            [
                                "PRECIO_REFERENCIA" => $data["PRECIO_CON_IMPUESTOS"],
                                "USUARIO_ACTUALIZACION" => $USUARIO
                            ],
                            [
                                "ID" => $data["ID_PRODUCTO"],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0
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

        $data_update_almacen = $database->update("TBL_NODUM_INVENTARIO_PRODUCTO_ALMACEN",
                                                    [
                                                        "PRECIO_REFERENCIA" => $data["PRECIO_CON_IMPUESTOS"],
                                                        "USUARIO_ACTUALIZACION" => $USUARIO
                                                    ],
                                                    [
                                                        "ID_PRODUCTO" => $data["ID_PRODUCTO"],
                                                        "ID_INSTANCIA" => $INSTANCIA,
                                                        "ARCHIVADO" => 0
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

        $other_returns["count_productos"] = 1;
        $other_returns["count_almacenes"] = $data_update_almacen->rowCount();
        $other_returns["precio_actualizado"] = $data["PRECIO_CON_IMPUESTOS"];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Precios actualizados!",
                        "message" => "Se actualizaron los precios con impuestos en todas las tablas",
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
                                    "RUTA_SERVICIO" => "PUT::/producto/actualizar_precios_impuestos/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" =>  "No se pudieron actualizar los precios",
                            "message" => "No se pudieron actualizar los precios con impuestos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudieron actualizar los precios",
                            "message" => "No se pudieron actualizar los precios con impuestos. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_inventario_producto_actualizar_precios_impuestos");

$router->map('PUT', "$entidad/producto/update_precio/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, &$other_returns)
    {
        if(!isset($data["ID"]) || !isset($data["PRECIO_REFERENCIA"]))
        {
            $codigo_error = "ERR-000000000 | Faltan campos obligatorios";
            $mensaje_error = "Se requieren ID y PRECIO_REFERENCIA";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $data["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Producto no encontrado";
            $mensaje_error = "No existe un producto con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_NODUM_INVENTARIO_PRODUCTOS",
                                            [
                                                "PRECIO_REFERENCIA" => $data["PRECIO_REFERENCIA"],
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID" => $data["ID"],
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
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
        $other_returns["precio_actualizado"] = $data["PRECIO_REFERENCIA"];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Precio actualizado!",
                        "message" => "Se actualizó el precio del producto",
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
                                    "RUTA_SERVICIO" => "PUT::/producto/update_precio/",
                                    "UBICACION_ARCHIVO" => "nodum-inventario.php",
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
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                            "response" => "error",
                            "title" =>  "No se pudo actualizar el precio",
                            "message" => "No se pudo actualizar el precio del producto <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar el precio",
                            "message" => "No se pudo actualizar el precio del producto. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_inventario_producto_update_precio");

?>