<?php

$entidad = "private/nodum-facturacion";

//===================
// Vista para listar pedidos facturados
//===================

//================= LISTAR FACTURAS =================
$router->map('GET', "$entidad/list_facturacion/", function(){
    global $database, $INSTANCIA, $USUARIO, $entidad;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $objeto = [];
    $total_registros = 0;
    $total_de_paginas = 0;

    $busqueda = isset($_REQUEST["busqueda"]) ? $_REQUEST["busqueda"] : "";
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 25;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, &$total_registros, &$total_de_paginas, $busqueda, $pagina, $registros_pagina)
    {
        // Validación de página
        if($pagina < 1)
        {
            $codigo_error = "ERR-0001";
            $mensaje_error = "El número de página debe ser mayor a 0";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Validación de registros por página
        if($registros_pagina < 1 || $registros_pagina > 100)
        {
            $codigo_error = "ERR-0002";
            $mensaje_error = "El número de registros por página debe estar entre 1 y 100";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Validación de búsqueda
        if(isset($_REQUEST["busqueda"]) && strlen($busqueda) > 100)
        {
            $codigo_error = "ERR-0003";
            $mensaje_error = "El término de búsqueda no puede exceder 100 caracteres";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $where_conditions = [
                                "ps.ID_INSTANCIA" => $INSTANCIA,
                                "ps.ARCHIVADO" => 0,
                                "ps.ESTATUS" => ['PREPARANDO','ENTREGADO','ENVIADO'],
                                "ps.ID_FACTURA[!]" => null,
                            ];

        if(!empty($busqueda))
        {
            $where_conditions["OR"] = [
                                            "ps.NOMBRE_CLIENTE[~]" => $busqueda,
                                            "ps.ID[~]" => $busqueda,
                                            "ps.ID_CARRITO[~]" => $busqueda
                                    ];
        }

        // Obtencion del total de registros
        $total_registros = $database->count("TBL_NODUM_VENTAS_PEDIDOS_SITIO(ps)",
                                            [
                                                "[>]TBL_NODUM_INVENTARIO_ALMACENES(a)" => ["ps.ID_ALMACEN" => "ID"]
                                            ],
                                            "ps.ID",
                                            $where_conditions
        );

        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BD-0001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // Validación después del conteo
        if($total_registros == 0)
        {
            $total_de_paginas = 1;
            $objeto = [];
            return true;
        }

        // Calculo del total de páginas
        $total_de_paginas = $registros_pagina > 0 ? ceil($total_registros / $registros_pagina) : 1;

        // Validación de página solicitada
        if($pagina > $total_de_paginas)
        {
            $codigo_error = "ERR-0004";
            $mensaje_error = "La página solicitada ($pagina) excede el total de páginas disponibles ($total_de_paginas)";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Calculo del LIMIT y OFFSET
        $offset = ($pagina - 1) * $registros_pagina;

        // Agregar LIMIT y OFFSET
        $where_conditions_with_limit = array_merge($where_conditions, [
                                                                            "ORDER" => ["ps.FECHA_CREACION" => "DESC"],
                                                                            "LIMIT" => [$offset, $registros_pagina]
                                                                      ]);

        $objeto = $database->select("TBL_NODUM_VENTAS_PEDIDOS_SITIO(ps)",
                                        [
                                            "[>]TBL_NODUM_INVENTARIO_ALMACENES(a)" => ["ps.ID_ALMACEN" => "ID"],
                                            "[>]TBL_NODUM_FACTURACION_FACTURA(f)" => ["ps.ID_FACTURA" => "ID"]
                                        ],
                                        [
                                            "ps.ID(ID)",
                                            "ps.NOMBRE_CLIENTE(NOMBRE_CLIENTE)",
                                            "ps.ID_FACTURA",
                                            "ps.TIPO_PAGO",
                                            "f.STATUS(STATUS_FACTURA)",
                                            "a.NOMBRE_ALMACEN(ALMACEN)",                 
                                            "ps.FECHA_CREACION(FECHA_CREACION)",
                                            "ps.NOTAS(NOTAS)",
                                            "ps.COSTO_ENVIO"
                                        ],
                                        $where_conditions_with_limit
        );
        
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = "BD-0001 | ".$error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        foreach($objeto as &$pedido)
        {
            $pedido["PRECIO_TOTAL"] = number_format(
                floatval($pedido["NOTAS"]) + floatval($pedido["COSTO_ENVIO"]), 
                2, '.', ''
            );
        }
        unset($pedido);

        // Validación final de datos obtenidos
        if(!is_array($objeto))
        {
            $codigo_error = "ERR-0005";
            $mensaje_error = "Los datos obtenidos de la base de datos no tienen el formato esperado";
            $tipo_error = "PROCESAMIENTO DE DATOS";
            return false;
        }

        return true;
    }, true);

    if(!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Datos obtenidos correctamente!",
            "message" => "Se han obtenido los datos correctamente",
            "data" => $objeto,
            "total_registros" => $total_registros,
            "total_de_paginas" => $total_de_paginas,
            "pagina_actual" => $pagina,
            "registros_por_pagina" => $registros_pagina
        ];
    } else {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO,$entidad)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/$entidad/list_facturacion/",
                    "UBICACION_ARCHIVO"=> "nodum-facturacion.php",
                    "USUARIO_INCIDENCIA"=> $USUARIO
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "INSERCION SQL";
                return false;
            }

            $id_error = $database->id();
            return true;
        },true);

        if($respuesta_log_errores) {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_list_facturacion");

$router->map('PUT', "$entidad/cancelar_factura/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $json_factura = file_get_contents("php://input");
    $data_factura = json_decode($json_factura, true);

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $data_factura, &$other_returns)
    {
        if(!isset($data_factura["ID_FACTURA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_FACTURA";
            $mensaje_error = "El endpoint requiere el campo ID_FACTURA para cancelar la factura";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_NODUM_FACTURACION_FACTURA",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $data_factura["ID_FACTURA"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una factura con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_NODUM_FACTURACION_FACTURA",
                                            [
                                                "STATUS" => "Cancelada",
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $data_factura["ID_FACTURA"]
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
        $other_returns["updated"] = $data_factura;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Factura cancelada correctamente!",
                        "message" => "Se ha cancelado la factura correctamente",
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
                                    "RUTA_SERVICIO" => "PUT::/cancelar_factura/",
                                    "UBICACION_ARCHIVO" => "nodum-facturacion.php",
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
                            "title" =>  "No se pudo cancelar la factura",
                            "message" => "No se pudo cancelar la factura <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo cancelar la factura",
                            "message" => "No se pudo cancelar la factura. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_cancelar_factura");

//================
// Vista de firma electrónica
//================

//========UPLOAD ARCHIVOS FIRMA ELECTRONICA
$router->map('POST', "$entidad/upload_archivos_nodum_cer_key/", function(){
    global $global_repopath, $INSTANCIA, $database, $USUARIO;

    $carpeta = "archivos_f";
    $output_dir = $global_repopath . "/kubotix/" . $carpeta;
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use ($INSTANCIA, &$columna_archivo, &$archivo_nombre_nuevo, &$output_dir, &$mensaje_error, &$codigo_error)
    {
        if(isset($_FILES["myFile"]))
        {
            $temp_name = $_FILES["myFile"]['tmp_name'];
            $archivo_nombre_original = $_FILES["myFile"]['name'];
            $tipo_archivo = isset($_REQUEST['tipo']) ? $_REQUEST['tipo'] : 'desconocido';
            if($tipo_archivo != "cer" && $tipo_archivo != "key")
            {
                $codigo_error = "KCC-000000001";
                $mensaje_error = 'Los archivos no tienen la extensión requerida';
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            $archivo_nombre_nuevo = $INSTANCIA . '_' . $tipo_archivo;
            $extension = pathinfo($archivo_nombre_original, PATHINFO_EXTENSION);
            $archivo_nombre_nuevo = $archivo_nombre_nuevo . md5(date("YmdHisu").uniqid()) . "." . $extension;
            $archivo_destino = $output_dir . '/' . $archivo_nombre_nuevo;
            
            // Intentar mover el archivo al directorio de destino
            if(move_uploaded_file($temp_name, $archivo_destino)) 
            {
                $codigo_error = "KCC-000000002";
                $mensaje_error = 'Archivo subido correctamente.';
                $tipo_error = "SUBIDA DE ARCHIVO";
                return true;
            } 
            else 
            {
                $codigo_error = "KCC-000000002";
                $mensaje_error = 'Error al mover el archivo al directorio de destino.';
                return false;
            }
        } 
        else 
        {
            $codigo_error = "KCC-000000003";
            $mensaje_error = 'Error al mover el archivo al directorio de destino.';
            $tipo_error = "SUBIDA DE ARCHIVO";
            // Manejo de errores específicos para la subida de archivos
            switch ($_FILES["myFile"]['error'])
            {
                case UPLOAD_ERR_INI_SIZE:
                    $response['message'] = 'El archivo excede el tamaño máximo permitido especificado.';
                    return false;
                case UPLOAD_ERR_FORM_SIZE:
                    $response['message'] = 'El tamaño del archivo supera el límite permitido por el servidor.';
                    return false;
                case UPLOAD_ERR_PARTIAL:
                    $response['message'] = 'El archivo se subió parcialmente.';
                    return false;
                case UPLOAD_ERR_NO_FILE:
                    $response['message'] = 'No se subió ningún archivo.';
                    return false;
                case UPLOAD_ERR_NO_TMP_DIR:
                    $response['message'] = 'Falta la carpeta temporal para subir archivos.';
                    return false;
                case UPLOAD_ERR_CANT_WRITE:
                    $response['message'] = 'No se pudo escribir el archivo en el disco.';
                    return false;
                case UPLOAD_ERR_EXTENSION:
                    $response['message'] = 'La subida del archivo fue detenida por una extensión PHP.';
                    return false;
                default:
                    $response['message'] = 'Error al subir el archivo.';
                    return false;
            }

            $response['message'] = 'Error general, contacte a su asesor';
            return false;
        }
    }, true);

    if ($respuesta)
    {
        $response = [
            "response" => "success",
            "title" => "¡Subida exitosa!",
            "message" => $mensaje_error,
            "nombre_archivo" => $archivo_nombre_nuevo
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO,$entidad)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                [
                    "API" => "PRIVADA",
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "POST::/$entidad/upload_archivos_nodum_cer_key/",
                    "UBICACION_ARCHIVO"=> "nodum-facturacion.php",
                    "USUARIO_INCIDENCIA"=> $USUARIO
                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "INSERCION SQL";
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
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_upload_archivos_nodum_cer_key");

//=====UPDATE CONTRASEÑA EFIRMA=====
$router->map('POST', "$entidad/actualizar_datos_nodum_csd/", function() {
    global $database, $INSTANCIA, $USUARIO;
    $data = json_decode(file_get_contents('php://input'), true);

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use ($INSTANCIA, &$contrasenia_cifrada, $USUARIO, &$codigo_error, &$mensaje_error, $data)
    {
        if(!isset($data['CONTRASENIA']) || !isset($data['ARCHIVO_CER']) || !isset($data['ARCHIVO_KEY'])) 
        {
            $codigo_error = "KCC-000000004";
            $mensaje_error = "Faltan parámetros en su solicitud";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $clave = random_bytes(32);
        $clave_hex = bin2hex($clave);
        $contrasenia_cifrada = openssl_encrypt($data['CONTRASENIA'], 'aes-256-cbc', $clave, 0);

        $data_emisor_bd = $database -> get("TBL_NODUM_FACTURACION_EMISOR", "*",
                                                [
                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                    'ARCHIVADO' => 0,
                                                ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            return false;
        }
        if(!$data_emisor_bd)
        {
            $codigo_error = "KCC-000000004";
            $mensaje_error = "Contacta a un asesor para que registre tus datos de emisión";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        
        $database->update("TBL_NODUM_FACTURACION_EMISOR",
                            [
                                'ARCHIVO_CER' => $data['ARCHIVO_CER'],
                                'ARCHIVO_KEY' => $data['ARCHIVO_KEY'],
                                'PASSWORD_CER' => $contrasenia_cifrada,
                                'USUARIO_ACTUALIZACION' => $USUARIO
                            ],
                            [
                                'ID_INSTANCIA' => $INSTANCIA,
                                'ARCHIVADO' => 0,
                            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "ACTUALIZACION SQL";
            return false;
        }

        $llave_csd_cifrado = $database -> get("TBL_NODUM_FACTURACION_LLAVES_CIFRADO_CSD", "*",
                                                [
                                                    'ID_INSTANCIA' => $INSTANCIA,
                                                    'ARCHIVADO' => 0,
                                                ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($llave_csd_cifrado)
        {
            // Intentar realizar la actualización
            $resultado = $database->update("TBL_NODUM_FACTURACION_LLAVES_CIFRADO_CSD",
                                            [
                                                'CLAVE' => $clave_hex,
                                                'USUARIO_ACTUALIZACION' => $USUARIO,
                                            ],
                                            [
                                                'ID_INSTANCIA' => $INSTANCIA,
                                                'ARCHIVADO' => 0,
                                            ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "ACTUALIZACION SQL";
                return false;
            }
        }
        else
        {
             $database->insert("TBL_NODUM_FACTURACION_LLAVES_CIFRADO_CSD",
                                [
                                    'ID_INSTANCIA' => $INSTANCIA,
                                    'CLAVE' => $clave_hex,
                                    'USUARIO_CREACION' => $USUARIO,
                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "INSERCION SQL";
                return false;
            }
        }
        
        return true;
    });

    if ($respuesta)
    {
        $response = [
            "response" => "success",
            "title" => "¡Carga de datos CSD exitosa!",
            "message" => "Sus archivos CSD han sido subidos y son los que ahora podrán utilizar para facturar en el sistema"
        ];
    }
    else
    {
        $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
        {
            $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                [
                                    "API" => "PRIVADA",
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "TIPO" => $tipo_error,
                                    "CODIGO" => $codigo_error,
                                    "DESCRIPCION" => $mensaje_error,
                                    "RUTA_SERVICIO" => "POST::/private/nodum-facturacion/actualizar_datos_csd/",
                                    "UBICACION_ARCHIVO"=> "nodum-facturacion.php",
                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                return false;
            }
        },true);

        if($respuesta_log_errores)
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo obtener la información",
                "message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envíe una captura del error </strong>"
            ];
        }
    }
    print_r(json_encode($response));
}, $entidad."_actualizar_datos_nodum_csd");

    // ==================== OBTENER FACTURA DE NODUM ===================== 
    $router->map('GET', "$entidad/obtener_factura_pedido/", function()
    {
        global $database, $INSTANCIA, $USUARIO;

        $id_pedido = $_REQUEST["id_pedido"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database) use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, $id_pedido)
        {
            if(!isset($id_pedido) || empty(trim($id_pedido)))
            {
                $codigo_error = "KBF-000009";
                $mensaje_error = "No se ha proporcionado un ID de pedido válido";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $data = $database->get("TBL_NODUM_FACTURACION_FACTURA",
                                    [
                                        "[><]TBL_NODUM_FACTURACION_DATOS_FACTURA" => ["TBL_NODUM_FACTURACION_FACTURA.ID_DATOS_FACTURA" => "ID"],
                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],
                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"]
                                    ],
                                    [
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.UUID(uuid)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA(fecha_expedicion)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.ID_CLIENTE(id_cliente)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.TOTAL(total)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.SUBTOTAL(subtotal)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.SELLO_DIGITAL_CFDI(sello_digital_cfdi)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.SELLO_DIGITAL_SAT(sello_digital_sat)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO(xml)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.RFC_EMISOR(rfc_emisor)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR(rfc_receptor)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.CERTIFICADO_SAT(certificado_sat)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA(lugarexpedicion)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.CERTIFICADO_CSD_EMISOR(certificado_csd_emisor)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(razon_social_emisor)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(razon_social_cliente)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR(codigo_postal_receptor)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL(clave_regimen_fiscal_receptor)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(regimen_fiscal_receptor)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI(clave_uso_cfdi)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(uso_cfdi_receptor)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO(clave_metodo_pago)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(metodo_pago)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO(clave_forma_pago)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(forma_pago)",
                                        "TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA(clave_moneda)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(moneda)",
                                    ],
                                    [
                                        "TBL_NODUM_FACTURACION_FACTURA.ID_PEDIDO" => $id_pedido,
                                        "TBL_NODUM_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_NODUM_FACTURACION_FACTURA.ARCHIVADO" => 0
                                    ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000025 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$data)
            {
                $codigo_error = "KBF-000010";
                $mensaje_error = "No se encontró una factura para el pedido especificado.";
                $tipo_error = "DATOS NO ENCONTRADOS";
                return false;
            }

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                "response" => "success",
                "title" => "Factura encontrada",
                "message" => "Se encontró la factura del pedido",
                "data" => $data
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "Error al obtener factura",
                "message" => $mensaje_error,
                "codigo" => $codigo_error
            ];
        }

    print_r(json_encode($response));
}, $entidad . "_obtener_factura_pedido");

//==================== OBTENER DATOS DE LA EMPRESA (logo y nombre) =====================
$router->map('GET', "$entidad/obtener_datos_empresa_facturacion/", function()
{
    global $database, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
    {
        $logo_empresa = $database->get("TBL_ELEARNING_REPORTE_IMAGENES",
            [
                "ARCHIVO",
            ],
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "NOMBRE" => "PDF: Logo factura"
            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000025 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($logo_empresa)
        {
            $data["GRL_LOGO_DOCUMENTOS"] = $logo_empresa["ARCHIVO"];
        }
        else
        {
            $data["GRL_LOGO_DOCUMENTOS"] = null;
        }
        
        $nombre_empresa = $database->select("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
            [
                "[><]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
            ],
            [
                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR"
            ],
            [
                "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => 0,
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTOS"
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDS-000026 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if($nombre_empresa)
        {
            $data["GRL_NOMBRE_EMPRESA"] = $nombre_empresa[0]["VALOR"];
        }
        else
        {
            $data["GRL_NOMBRE_EMPRESA"] = null;
        }

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "Datos de la empresa encontrados",
            "message" => "Se encontraron los datos de la empresa",
            "data" => $data
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "Error al obtener datos de la empresa",
            "message" => $mensaje_error,
            "codigo" => $codigo_error
        ];
    }
    print_r(json_encode($response));
}, $entidad . "_obtener_datos_empresa_facturacion");

//==================== OBTENER PRODUCTOS PARA PREVIEW DE FACTURACION =====================
$router->map('GET',"$entidad/datos_previsualizacion/facturacion/", function ()
{
    GLOBAL $database, $USUARIO, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_pedido = $_REQUEST["id_pedido"] ?? null;
    $data = [];

    $respuesta = $database->action(function($database)use($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_pedido, &$datos_pedido, &$data)
    {
        $datos_pedido = $database->select("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                            [
                                                "[>]TBL_NODUM_VENTAS_CARRITO" => ["ID_CARRITO" => "ID"],
                                                "[>]TBL_NODUM_VENTAS_CARRITO_PRODUCTO" => ["ID_CARRITO" => "ID_CARRITO"],
                                                "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_PRODUCTO" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_NODUM_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO" => ["TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_NODUM_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                                "[<]TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS" => ["TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID" => "ID_CARRITO_PRODUCTO"]
                                            ],
                                            [
                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID(ID_CARRITO_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",
                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO(VALOR_UNITARIO)",
                                                "IMPORTE" => Medoo\Medoo::raw("COALESCE(TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_TOTAL, TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD * TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO, 0)"),
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)",
                                                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                            ],
                                            [
                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $id_pedido,
                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0
                                            ]         
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$datos_pedido)
        {
            $codigo_error = "INT-001";
            $mensaje_error = "No se encontraron datos del pedido";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }

        $subtotal = 0;
        $total_impuestos_trasladados = 0;

        foreach($datos_pedido as $index => &$detalle)
        {
            if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"])) 
            {
                $codigo_error = "KBF-000002";
                $mensaje_error = "No se encontraron datos fiscales para los productos del ticket de venta.";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            if($detalle["CLAVE_IMPUESTO"] == "02")
            {
                $impuestos = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS",
                                                [
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.IMPUESTO",
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.TIPO_IMPUESTO",
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.FACTOR",
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                    "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                    "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),
                                                ],
                                                [
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.ID_CARRITO_PRODUCTO" => $detalle["ID_CARRITO_PRODUCTO"],
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.IMPUESTO" => "IVA",
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS.ARCHIVADO" => 0
                                                ]
                ); 
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if($impuestos)
                {
                    $suma_impuesto = 0;
                    $suma_impuesto_unitario = 0;
                    $suma_impuesto = array_sum(array_column($impuestos, "IMPORTE"));

                    $suma_impuesto_unitario = array_sum(array_map(function($impuesto) use ($detalle) 
                    {
                        return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                    }, $impuestos));

                    $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $suma_impuesto_unitario) / floatval($detalle["CANTIDAD"]), 2);
                    $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($suma_impuesto);
                    $detalle["IMPUESTOS"] = $impuestos;

                    $subtotal += floatval($detalle["IMPORTE"]);
                    
                    $impuestos_trasladados_filtrados = array_filter($impuestos, function($impuesto)
                    {
                        return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                    });

                    $suma_impuestos_trasladados_por_producto = array_sum(array_column($impuestos_trasladados_filtrados, "IMPORTE"));

                    $total_impuestos_trasladados += $suma_impuestos_trasladados_por_producto;
                }
                else
                {
                    $codigo_error = "KBF-000003";
                    $mensaje_error = "No se encontraron impuestos para el producto del carrito con clave " . $detalle["ID_VENTA_DETALLE"];
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }   
            }
            else
            {
                $detalle["IMPUESTOS"] = [];
                $detalle["VALOR_UNITARIO"] = round(floatval($detalle["IMPORTE"]) / floatval($detalle["CANTIDAD"]), 2);
                $subtotal += floatval($detalle["IMPORTE"]);
            }
        }

        unset($detalle);
        
        $data["PRODUCTOS"] = $datos_pedido;
        
        $data["TOTALES_CALCULADOS"] = [
            "subtotal" => round($subtotal, 2),
            "impuestos_trasladados" => round($total_impuestos_trasladados, 2),
            "total" => round($subtotal + $total_impuestos_trasladados, 2),
            "cantidad_productos" => count(array_unique(array_column($datos_pedido, "ID_CARRITO_PRODUCTO")))
        ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title" => "Datos de vista de facturacion obtenidos correctamente",
            "message" => "Los datos de vista de facturacion se han obtenido correctamente",
            "data" => $data
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title" => "No se pudo obtener los datos del pedido",
            "message" => "No se pudo obtener los datos del pedido <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
        ];
    }

    print_r(json_encode($response));

}, $entidad."_get_datos_previsualizacion_facturacion_pedido");

?>