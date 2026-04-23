<?php
    require_once  '../common/conn-facturacion.php';
    include '/kubotix-ventas.php';
    // KBF-000008 Validaciones generales
    // BDC-00070 Errores de base de datos

    // =============== RUTA DE SERVICIOS ==================

    $entidad = "private/kubotix/facturacion";

    $router->map( 'POST', "$entidad/poc/factura/plantilla/", function(){
        global $database, $INSTANCIA,  $global_repopath, $global_apiserver, $global_restricted_csd_path;
        $respuesta = true;

        $mensaje_error = "";
        $codigo_error = "";

        $certificado = file_get_contents($_FILES["CERTIFICADO"]["tmp_name"]); // Declarar $certificado fuera del bloque try
        $llave = file_get_contents($_FILES["LLAVE"]["tmp_name"]);

        $ruta_xml = $global_apiserver."/common/facturacion/plantilla_factura_basica.xml";
        $contenido_xml = file_get_contents($ruta_xml);

        /***********************INICIO: CONTENIDO XML*********************** */
        //   //Comprobante
        $comprobante =  [
                            "Version" => "4.0",
                            "Serie" => "NCAGS",
                            "Folio" => "8",
                            "Fecha" => "2024-07-01T12:00:00",
                            "FormaPago" => "01",
                            "CondicionesDePago" => "Contado",
                            "SubTotal" => "285.00",
                            "Descuento" => "0.00",
                            "Moneda" => "MXN",
                            "Total" => "285.00",
                            "TipoDeComprobante" => "E",
                            "Exportacion" => "01",
                            "MetodoPago" => "PUE",
                            "LugarExpedicion" => "55090",
        ];


        //Demo de cómo cambiar el valor de una variable de un XML
        $i = 0;
        $ok = true;
        foreach ($comprobante as $clave => $valor) {
            $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/@'.$clave, $valor);
            $i++;
            if($xml_written["response"] == "success")
            {
                $contenido_xml = $xml_written["XML"];
            }
            else
            {
                $ok = false;
                break;
            }
        }

        //Datos del emisor
        $emisor = [
                        "Rfc" => "COED9510215Q6",
                        "Nombre" => "DANIEL CORONA ESQUIVIAS",
                        "RegimenFiscal" => "612",
        ];

        foreach ($emisor as $clave => $valor) {
            $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Emisor/@'.$clave, $valor);
            $i++;
            if($xml_written["response"] == "success")
            {
                $contenido_xml = $xml_written["XML"];
            }
            else
            {
                $ok = false;
                break;
            }
        }

        //Datos del receptor
        $receptor = [
                        "Rfc" => "XAXX010101000",
                        "Nombre" => "COMPROBANTE GLOBAL DE OPERACIONES",
                        "DomicilioFiscalReceptor" => "55090",
                        "RegimenFiscalReceptor" => "616",
                        "UsoCFDI" => "S01",
        ];
        $i = 0;
        $ok = true;
        foreach ($receptor as $clave => $valor) {
            $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Receptor/@'.$clave, $valor);
            $i++;
            if($xml_written["response"] == "success")
            {
                $contenido_xml = $xml_written["XML"];
            }
            else
            {
                $ok = false;
                break;
            }
        }

        //Información global
        $productos = [
                        [
                            "ClaveProdServ" => "01010101",
                            "NoIdentificacion" => "0122450544030",
                            "Cantidad" => "2",
                            "ClaveUnidad" => "H87",
                            "Unidad" => "150 g",
                            "Descripcion" => "Soya Pac Tortaleta",
                            "ValorUnitario" => "32.00",
                            "Importe" => "64.00",
                            "Descuento" => "0.00",
                            "ObjetoImp" => "01",
                        ],
                        [
                            "ClaveProdServ" => "50151515",
                            "NoIdentificacion" => "0122450575410",
                            "Cantidad" => "1",
                            "ClaveUnidad" => "H87",
                            "Unidad" => "500g",
                            "Descripcion" => "Leche SoyaPac",
                            "ValorUnitario" => "221.00",
                            "Importe" => "221.00",
                            "Descuento" => "0.00",
                            "ObjetoImp" => "01",
                        ],
        ];

        $i = 0;
        $ok = true;
        foreach ($productos as $producto)
        {
            $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante/cfdi:Conceptos', 'cfdi:Concepto', $producto);
            if($xml_written["response"] == "success")
            {
                $contenido_xml = $xml_written["XML"];
            }
            else
            {
                $ok = false;
                break;
            }
        }
        $xml_string = $contenido_xml;
        $response = timbrar_cfdi_40($xml_string, $llave, $certificado, $_REQUEST["password"]);
        print_r(json_encode($response));

    }, $entidad."_prueba_de_concepto_facturacion_plantilla");

    // ******************************************************************************************
    // ************************************* GENERAR FACTURA MANUAL *****************************
    // ******************************************************************************************

    //GET ALL CATALOGO DE MONEDAS
    $router->map('GET', "$entidad/factura/catalogo/moneda/", function () {
        global  $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$monedas, $INSTANCIA, $USUARIO)
        {
            $monedas = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS",
                                            [
                                                "CLAVE",
                                                "DESCRIPCION",
                                                "NOMBRE" => Medoo\Medoo::raw("CONCAT(DESCRIPCION, ' - ', CLAVE)"),
                                                "DECIMALES",
                                                "PORCENTAJE_VARIACION"
                                            ]

            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000001 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $monedas;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/moneda/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener la moneda",
                                "message" => "No se pudo obtener la moneda debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener la moneda",
                                "message" => "No se pudo obtener la moneda debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_moneda");

    //GET ALL CATALOGO DE REGIMEN FISCAL
    $router->map('GET', "$entidad/factura/catalogo/regimen_fiscal/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$regimenes, $INSTANCIA, $USUARIO)
        {
            $regimenes = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL",
                                            [
                                                "CLAVE",
                                                "DESCRIPCION",
                                                "NOMBRE" => Medoo\Medoo::raw("CONCAT(CLAVE, ' - ', DESCRIPCION)"),
                                                "APLICA_PERSONA_FISICA",
                                                "APLICA_PERSONA_MORAL"
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000002 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $regimenes;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/regimen_fiscal/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener el régimen fiscal",
                                "message" => "No se pudo obtener el régimen fiscal debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener el régimen fiscal",
                                "message" => "No se pudo obtener el régimen fiscal debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_regimen_fiscal");

    // GET ALL CATALOGO DE TIPOS DE COMPROBANTE
    $router->map('GET', "$entidad/factura/catalogo/tipos_comprobante/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$tipos_comprobante, $INSTANCIA, $USUARIO)
        {
            $tipos_comprobante = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE",
                                                    [
                                                        "CLAVE",
                                                        "DESCRIPCION",
                                                        "NOMBRE" => Medoo\Medoo::raw("CONCAT(DESCRIPCION, ' - ', CLAVE)"),
                                                        "VALOR_MAXIMO"
                                                    ],
                                                    [
                                                        "DESCRIPCION" => "Ingreso"
                                                    ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000003 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $tipos_comprobante;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/tipos_comprobante/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener el tipo de comprobante",
                                "message" => "No se pudo obtener el tipo de comprobante debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener el tipo de comprobante",
                                "message" => "No se pudo obtener el tipo de comprobante debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_tipos_comprobante");

    // GET ALL CATALOGO DE FORMA DE PAGO
    $router->map('GET', "$entidad/factura/catalogo/forma_pago/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$formas_pago, $INSTANCIA, $USUARIO)
        {
            $formas_pago = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO",
                                                [
                                                    "CLAVE",
                                                    "DESCRIPCION",
                                                    "NOMBRE" => Medoo\Medoo::raw("CONCAT(DESCRIPCION, ' - ', CLAVE)"),
                                                    "BANCARIZADO",
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000004 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $formas_pago;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/forma_pago/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener la forma de pago",
                                "message" => "No se pudo obtener la forma de pago debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener la forma de pago",
                                "message" => "No se pudo obtener la forma de pago debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_forma_pago");

    // GET ALL CATALOGO USOS DE CFDI
    $router->map('GET', "$entidad/factura/catalogo/uso_cfdi/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $regimen_fiscal = isset($_GET['regimen_fiscal']) ? $_GET['regimen_fiscal'] : null;

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$usos_cfdi, $INSTANCIA, $USUARIO, $regimen_fiscal)
        {
            if($regimen_fiscal)
            {
                $usos_cfdi = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI",
                                                [
                                                    "CLAVE",
                                                    "DESCRIPCION",
                                                    "NOMBRE" => Medoo\Medoo::raw("CONCAT(CLAVE, ' - ', DESCRIPCION)"),
                                                    "APLICA_PERSONA_FISICA",
                                                    "APLICA_PERSONA_MORAL",
                                                    "REGIMEN_FISCAL_RECEPTOR"
                                                ],
                                                [
                                                    "REGIMEN_FISCAL_RECEPTOR[~]" => $regimen_fiscal
                                                ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-000005 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            else
            {
                $usos_cfdi = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI",
                                                [
                                                    "CLAVE",
                                                    "DESCRIPCION",
                                                    "APLICA_PERSONA_FISICA",
                                                    "APLICA_PERSONA_MORAL",
                                                    "REGIMEN_FISCAL_RECEPTOR"
                                                ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-000006 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $usos_cfdi;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/uso_cfdi/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener el uso de CFDI",
                                "message" => "No se pudo obtener el uso de CFDI debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener el uso de CFDI",
                                "message" => "No se pudo obtener el uso de CFDI debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_uso_cfdi");

    // GET ALL CATALOGO CLAVES DE PRODUCTOS Y SERVICIOS
    $router->map('GET', "$entidad/factura/catalogo/claves_producto_servicio/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$claves_producto_servicio, $INSTANCIA, $USUARIO)
        {
            $claves_producto_servicio = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO",
                                                            [
                                                                "CLAVE",
                                                                "DESCRIPCION",
                                                                "INCLUIR_IVA_TRASLADADO",
                                                                "INCLUIR_IEPS_TRASLADADO"
                                                            ],
                                                            [
                                                                "DESCRIPCION[~]" => $_REQUEST["busqueda"],
                                                                "LIMIT" => 50,
                                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000007 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $claves_producto_servicio;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/claves_producto_servicio/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener productos y servicios",
                                "message" => "No se pudo obtener productos y servicios debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener productos y servicios",
                                "message" => "No se pudo obtener productos y servicios debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_claves_producto_servicio");

    // GET ALL CATALOGO DE CLAVE UNIDAD DEL PRODUCTO
    $router->map('GET', "$entidad/factura/catalogo/clave_unidad_producto/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$claves_unidad_producto, $INSTANCIA, $USUARIO)
        {
            $claves_unidad_producto = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO",
                                                        [
                                                            "CLAVE",
                                                            "NOMBRE",
                                                            "DESCRIPCION",
                                                            "NOTA",
                                                            "SIMBOLO"
                                                        ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000008 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $claves_unidad_producto;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/clave_unidad_producto/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener unidades y productos",
                                "message" => "No se pudo obtener unidades y productos debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener unidades y productos",
                                "message" => "No se pudo obtener unidades y productos debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_clave_unidad_producto");

    // GET ALL CATALOGO OBJETO IMPUESTO
    $router->map('GET', "$entidad/factura/catalogo/objeto_impuesto/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$objetos_impuesto, $INSTANCIA, $USUARIO)
        {
            $objetos_impuesto = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO",
                                                    [
                                                        "CLAVE",
                                                        "DESCRIPCION"
                                                    ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000009 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $objetos_impuesto;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/objeto_impuesto/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener objetos y impuestos",
                                "message" => "No se pudo obtener objetos y impuestos debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener objetos y impuestos",
                                "message" => "No se pudo obtener objetos y impuestos debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_objeto_impuesto");

    // GET ALL CATALOGO TASA O CUOTA
    $router->map('GET', "$entidad/factura/catalogo/tasa_o_cuota/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$tasas_o_cuotas, $INSTANCIA, $USUARIO)
        {
            $tasas_o_cuotas = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA",
                                                [
                                                    "CLAVE",
                                                    "RANGO_FIJO",
                                                    "VALOR_MINIMO" => Medoo\Medoo::raw("FORMAT(TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MINIMO * 100, 2)"),
                                                    "VALOR_MAXIMO" => Medoo\Medoo::raw("FORMAT(TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA.VALOR_MAXIMO * 100, 2)"),
                                                    "IMPUESTO",
                                                    "FACTOR",
                                                    "TRASLADO",
                                                    "RETENCION"
                                                    
                                                ],
                                                [
                                                    "IMPUESTO" => "IVA",
                                                    "RANGO_FIJO" => "FIJO"
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000010 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }  

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $tasas_o_cuotas;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/tasa_o_cuota/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener la tasa o cuota",
                                "message" => "No se pudo obtener la tasa o cuota debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener la tasa o cuota",
                                "message" => "No se pudo obtener la tasa o cuota debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_tasa_o_cuota");

    // GET ALL CATALOGO METODO DE PAGO
    $router->map('GET', "$entidad/factura/catalogo/metodo_pago/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$metodos_pago, $INSTANCIA, $USUARIO)
        {
            $metodos_pago = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO",
                                                [
                                                    "CLAVE",
                                                    "DESCRIPCION",
                                                    "NOMBRE" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION, ' - ', TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.CLAVE)"),
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000011 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $metodos_pago;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/metodo_pago/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener el método de pago",
                                "message" => "No se pudo obtener el método de pago debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener el método de pago",
                                "message" => "No se pudo obtener el método de pago debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_metodo_pago");

    // GET ALL CATALOGO IMPUESTOS
    $router->map('GET', "$entidad/factura/catalogo/impuestos/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$impuestos, $INSTANCIA, $USUARIO)
        {
            $impuestos = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS",
                                                [
                                                    "CLAVE",
                                                    "DESCRIPCION",
                                                    "ARCHIVADO" => Medoo\Medoo::raw("'0'"),
                                                ],
                                                [
                                                    "DESCRIPCION" => "IVA",
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000012 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $impuestos;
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
                                        "RUTA_SERVICIO" => "GET::/factura/catalogo/impuestos/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener los impuestos",
                                "message" => "No se pudo obtener los impuestos debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener los impuestos",
                                "message" => "No se pudo obtener los impuestos debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_catalogo_impuestos");

    //GET ALL FACTURA CLIENTES
    $router->map('GET', "$entidad/factura/clientes/", function () {
        global  $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$clientes, $INSTANCIA, $USUARIO)
        {
            $clientes = $database->select("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                            [
                                                "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID (ID_CLIENTE)",
                                                "NOMBRE" => Medoo\Medoo::raw("CONCAT(IFNULL(TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE, 'SIN NOMBRE'), ' - ', IFNULL(TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC, 'SIN RFC'))"),
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL",
                                                "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL",
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",

                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0,
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC[!]" => NULL,
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL[!]" => NULL,
                                                "ORDER" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE" => "ASC"]
                                            ]

            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000013 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $clientes;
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
                                        "RUTA_SERVICIO" => "GET::/factura/clientes/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener los clientes",
                                "message" => "No se pudo obtener los clientes debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener los clientes",
                                "message" => "No se pudo obtener los clientes debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_clientes");

    //GET obtener datos del emisor para generar factura
    $router->map('GET', "$entidad/factura/emisor/generar_factura/", function () {
        global  $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$clientes, $INSTANCIA, $USUARIO)
        {
            $clientes = $database->get("TBL_KUBOTIX_FACTURACION_EMISOR",
                                            [
                                                "[><]TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                                                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.NOMBRE",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_PATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_MATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RFC",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RAZON_SOCIAL",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_CER",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_KEY",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_CER",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL",

                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            ]

            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000014 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $clientes;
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
                                        "RUTA_SERVICIO" => "GET::/factura/emisor/generar_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener la información del emisor",
                                "message" => "No se pudo obtener la información del emisor debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener la información del emisor",
                                "message" => "No se pudo obtener la información del emisor debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_generar_factura_emisor");

    //GUARDAR DATOS DE FACTURA
    $router->map('POST', "$entidad/factura/datos_factura/", function(){
        global $database, $INSTANCIA, $USUARIO;
        $datos_factura = file_get_contents('php://input');
        $datos_factura = json_decode($datos_factura, true);
        $id_factura_insertada = 0;
        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $respuesta = $database->action(function($database) use ($datos_factura, &$id_factura_insertada,&$id_factura, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$tipo_error)
        {
            $database->insert("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    //DATOS GENERALES
                    "ID_CLIENTE" => $datos_factura["INFORMACION_FISCAL"]["ID_CLIENTE"],
                    "CLAVE_METODO_PAGO" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_METODO_PAGO"],
                    "CLAVE_FORMA_PAGO" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_FORMA_PAGO"],
                    "CLAVE_MONEDA" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_MONEDA"],
                    "TIPO_CAMBIO" => $datos_factura["INFORMACION_FISCAL"]["TIPO_CAMBIO"],
                    "CLAVE_TIPO_DE_COMPROBANTE" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_TIPO_COMPROBANTE"],

                    //EMISOR
                    "RAZON_SOCIAL_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["NOMBRE_EMISOR"],
                    "RFC_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["RFC_EMISOR"],
                    "CODIGO_POSTAL_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["CODIGO_POSTAL_EMISOR"],
                    "CLAVE_REGIMEN_FISCAL_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_REGIMEN_FISCAL"],
                    "CLAVE_USO_CDFI_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_USO_CFDI"],

                    //RECEPTOR
                    "RAZON_SOCIAL_CLIENTE" => $datos_factura["INFORMACION_FISCAL"]["NOMBRE_RECEPTOR"],
                    "RFC_RECEPTOR" => $datos_factura["INFORMACION_FISCAL"]["RFC_RECEPTOR"],
                    "CODIGO_POSTAL_RECEPTOR" => $datos_factura["INFORMACION_FISCAL"]["CODIGO_POSTAL_RECEPTOR"],
                    "CLAVE_REGIMEN_FISCAL" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_REGIMEN_FISCAL_RECEPTOR"],
                    "CLAVE_USO_CFDI" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_USO_CFDI"],

                    //TOTALES
                    "SUBTOTAL" => $datos_factura["CONCEPTOS"]["SUBTOTAL"],
                    "TOTAL" => $datos_factura["CONCEPTOS"]["TOTAL"],

                    "FECHA_EXPEDICION_FACTURA" => $datos_factura["INFORMACION_FISCAL"]["FECHA_HORA_EMISION"] == date("Y-m-d") ? date("Y-m-d H:i:s") : $datos_factura["INFORMACION_FISCAL"]["FECHA_HORA_EMISION"],
                    "LUGAR_EXPEDICION_FACTURA" => $datos_factura["INFORMACION_FISCAL"]["CODIGO_POSTAL_EMISOR"],
                    "USUARIO_CREACION" => $USUARIO,
                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDC-000015 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_datos_factura = $database->id();

            $database->insert("TBL_KUBOTIX_FACTURACION_FACTURA",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_DATOS_FACTURA" => $database->id(),
                    "STATUS" => "Borrador",
                    "TIPO_FACTURA" => "I",
                    "USUARIO_CREACION" => $USUARIO
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000016 | " . $database->error()[1];
                $mensaje_error = "Error en la consulta ". $database->error()[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $id_factura = $database->id();

            foreach($datos_factura["CONCEPTOS"]["CONCEPTOS"] as $producto)
            {
                $database->insert("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_FACTURA" => $id_factura,
                        "CODIGO_OBJETO_IMPUESTOS" => $producto["CODIGO_OBJETO_IMPUESTO"],
                        "NUMERO_IDENTIFICACION" => $producto["NO_IDENTIFICACION"],
                        "DESCRIPCION" => $producto["DESCRIPCION"],
                        "ID_PRODUCTO_SERVICIO" => $producto["CLAVE_PRODUCTO"],
                        "ID_UNIDAD_MEDIDA" => $producto["CLAVE_UNIDAD"],
                        "CANTIDAD_SOLICITADA" => $producto["CANTIDAD"],
                        "PRECIO_REGISTRADO" => $producto["VALOR_UNITARIO"],
                        "DESCUENTO" => $producto["DESCUENTO"],
                        "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                        "USUARIO_CREACION" => $USUARIO,
                    ]
                );
                if($database->error()[2])
                {
                    $codigo_error = "BDC-000017 | " . $database->error()[1];
                    $mensaje_error = "Error en la consulta ". $database->error()[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $id_factura_detalle = $database->id();
                if($producto["CODIGO_OBJETO_IMPUESTO"] == "002")
                {
                    foreach($producto["IMPUESTOS"] as $impuesto)
                    {                
                        $database->insert("TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO",
                            [
                                "ID_FACTURA_DETALLE" => $id_factura_detalle,
                                "ID_IMPUESTOS" => $impuesto["CLAVE_IMPUESTO"],
                                "TIPO_IMPUESTO" => $impuesto["TIPO_IMPUESTO"],
                                "TASA_EXENTO" => $impuesto["FACTOR"],
                                "VALOR" => $impuesto["TASA_CUOTA"],
                                "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                "USUARIO_CREACION" => $USUARIO,
                            ]
                        );

                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000018 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                }
            }

            if(isset($datos_factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_RETENIDOS"]))
            {
                foreach($datos_factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_RETENIDOS"] as $impuesto)
                {
                    $database->insert("TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES",
                        [
                            "TIPO_IMPUESTO" => "RETENIDO",
                            "DETALLE" => $impuesto["IMPUESTO"],
                            "PORCENTAJE" => $impuesto["PORCENTAJE"],
                            "IMPORTE" => $impuesto["MONTO"],
                            "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                            "USUARIO_CREACION" => $USUARIO,
                        ]
                    );
        
                    if($database->error()[2])
                    {
                        $codigo_error = "BDC-000019 | " . $database->error()[1];
                        $mensaje_error = "Error en la consulta ". $database->error()[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
        
                    $id_impuestos_locales = $database->id();
        
                    $database->insert("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                        [
                            "ID_DATOS_FACTURA" => $id_datos_factura,
                            "ID_IMPUESTOS_LOCALES" => $id_impuestos_locales,
                        ]
                    );
        
                    if($database->error()[2])
                    {
                        $codigo_error = "BDC-000020 | " . $database->error()[1];
                        $mensaje_error = "Error en la consulta ". $database->error()[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }

            if(isset($datos_factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_TRASLADADOS"]))
            {
                foreach ($datos_factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_TRASLADADOS"] as $impuesto)
                {
                    $database->insert("TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES",
                        [
                            "TIPO_IMPUESTO" => "TRASLADADO",
                            "DETALLE" => $impuesto["IMPUESTO"],
                            "PORCENTAJE" => $impuesto["PORCENTAJE"],
                            "IMPORTE" => $impuesto["MONTO"],
                            "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                            "USUARIO_CREACION" => $USUARIO,
                        ]
                    );

                    if($database->error()[2])
                    {
                        $codigo_error = "BDC-000021 | " . $database->error()[1];
                        $mensaje_error = "Error en la consulta ". $database->error()[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $id_impuestos_locales = $database->id();

                    $database->insert("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                        [
                            "ID_DATOS_FACTURA" => $id_datos_factura,
                            "ID_IMPUESTOS_LOCALES" => $id_impuestos_locales,
                        ]
                    );

                    if($database->error()[2])
                    {
                        $codigo_error = "BDC-000022 | " . $database->error()[1];
                        $mensaje_error = "Error en la consulta ". $database->error()[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }

            return true;
        }, true);
        if (!$mensaje_error)
        {
            $response["response"] = "success";
            $response["title"] = "¡Factura generada correctamente!";
            $response["message"] = "La factura se generó correctamente con el id: " . $id_factura;
            $response["data"] = $id_factura;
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
                                        "RUTA_SERVICIO" => "POST::/factura/datos_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener al guardar la factura",
                                "message" => "No se pudo obtener al guardar la factura debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener al guardar la factura",
                                "message" => "No se pudo obtener al guardar la factura debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, 'kubotix_insert_factura');

    //OBTENER FACTURA
    $router->map( 'GET', "$entidad/factura/obtener_factura/", function(){
        global $database, $INSTANCIA,  $USUARIO;

        $id_factura = $_GET["id_factura"];


        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($id_factura, $USUARIO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$factura)
        {
            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                                [
                                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                                    "[><]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID_CLIENTE"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.STATUS",
                                                    //DATOS GENERALES
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                                    
                                                    //EMISOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                                    //RECEPTOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",

                                                    "FECHA_EXPEDICION_FACTURA" => Medoo\Medoo::raw("DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%d')"),
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id_factura,
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000023 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($detalle_factura["STATUS"] != "Borrador")
            {
                $codigo_error = "KBC-000001";
                $mensaje_error = "La factura ya ha sido timbrada y no se puede modificar";
                $tipo_error = "VALIDACION";
            }
            
            $productos_servicios = $database->select("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA",
                                                        [
                                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO" => ["ID_PRODUCTO_SERVICIO" => "CLAVE"],
                                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["CODIGO_OBJETO_IMPUESTOS" => "CLAVE"],
                                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_PRODUCTO_SERVICIO (CLAVE_PRODUCTO)",
                                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO.DESCRIPCION (NOMBRE_PRODUCTO_SERVICIO)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CODIGO_OBJETO_IMPUESTOS (CODIGO_OBJETO_IMPUESTO)",
                                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION (OBJETO_IMPUESTO)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.NUMERO_IDENTIFICACION (NO_IDENTIFICACION)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CANTIDAD_SOLICITADA (CANTIDAD)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.PRECIO_REGISTRADO (VALOR_UNITARIO)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_UNIDAD_MEDIDA (CLAVE_UNIDAD)",
                                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE (UNIDAD)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCUENTO (DESCUENTO)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCRIPCION",
                                                            "IMPORTE" => Medoo\Medoo::raw("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CANTIDAD_SOLICITADA * TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.PRECIO_REGISTRADO - TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCUENTO"),
                                                            "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("NULL"),
                                                            "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("NULL"),
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ARCHIVADO",
                                                            "OPERACION" => Medoo\Medoo::raw("NULL"),
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_FACTURA" => $id_factura,
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ARCHIVADO" => 0
                                                        ]
                                                        
            );

            foreach($productos_servicios as $key => $producto)
            {
                $impuestos = $database->select("TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO",
                                                [
                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS" => ["ID_IMPUESTOS" => "CLAVE"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID",
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_IMPUESTOS (CLAVE_IMPUESTO)",
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TASA_EXENTO (FACTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.DESCRIPCION (IMPUESTO)",

                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.VALOR (TASA_CUOTA)",
                                                    "IMPORTE" => Medoo\Medoo::raw("{$producto["IMPORTE"]} * (TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.VALOR / 100)"),
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TIPO_IMPUESTO (TIPO_IMPUESTO)",
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ARCHIVADO",
                                                    "OPERACION" => Medoo\Medoo::raw("NULL"),
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_FACTURA_DETALLE" => $producto["ID"],
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ARCHIVADO" => 0,
                                                ]
                );

                $productos_servicios[$key]["IMPUESTOS"] = $impuestos;
            }

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000024 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $impuestos_locales_retenidos = $database->select("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                                                                [
                                                                    "[><]TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES" => ["ID_IMPUESTOS_LOCALES" => "ID"],
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ID",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.DETALLE (IMPUESTO)",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.PORCENTAJE",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.IMPORTE (MONTO)",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO",
                                                                    "OPERACION" => Medoo\Medoo::raw("NULL"),
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_DATOS_FACTURA" => $detalle_factura["ID_DATOS_FACTURA"],
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO" => "RETENIDO",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO" => 0
                                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000025 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $impuestos_locales_trasladados = $database->select("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                                                                [
                                                                    "[><]TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES" => ["ID_IMPUESTOS_LOCALES" => "ID"],
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ID",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.DETALLE (IMPUESTO)",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.PORCENTAJE",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.IMPORTE (MONTO)",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO",
                                                                    "OPERACION" => Medoo\Medoo::raw("NULL"),
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_DATOS_FACTURA" => $detalle_factura["ID_DATOS_FACTURA"],
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO" => "TRASLADADO",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO" => 0
                                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000026 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $factura["DETALLE_FACTURA"] = $detalle_factura;
            $factura["PRODUCTOS_SERVICIOS"] = $productos_servicios;
            $factura["IMPUESTOS_LOCALES"]["RETENIDOS"] = $impuestos_locales_retenidos;
            $factura["IMPUESTOS_LOCALES"]["TRASLADADOS"] = $impuestos_locales_trasladados;

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["title"] = "¡Factura obtenida!";
            $response["message"] = "La factura se ha obtenido correctamente.";
            $response["data"] = $factura;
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
                                        "RUTA_SERVICIO" => "GET::/factura/obtener_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener la información de la factura",
                                "message" => "No se pudo obtener la información de la factura debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener la información de la factura",
                                "message" => "No se pudo obtener la información de la factura debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad."_get_factura");

    //ACTUALIZAR DATOS DE FACTURA
    $router->map( 'PUT', "$entidad/factura/datos_factura/", function(){
        global $database, $INSTANCIA,  $USUARIO;

        $id_factura = $_GET["id_factura"];

        $datos_factura = file_get_contents('php://input');
        $datos_factura = json_decode($datos_factura, true);

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($id_factura, $USUARIO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$datos_factura)
        {
            $id_datos_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                                [
                                                    "ID_DATOS_FACTURA",
                                                    "STATUS",
                                                ],
                                                [
                                                    "ID" => $id_factura,
                                                ]
            );
            
            $error_info = $database->error(); 
            if($error_info[2])
            {
                $codigo_error = "BDC-000027 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($id_datos_factura["STATUS"] != "Borrador")
            {
                $codigo_error = "KUC-000002";
                $mensaje_error = "La factura ya ha sido timbrada y no se puede modificar";
                $tipo_error = "VALIDACION";
                return false;
            }
            $database ->update("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA",
                [
                    //DATOS GENERALES
                    "ID_CLIENTE" => $datos_factura["INFORMACION_FISCAL"]["ID_CLIENTE"],
                    "CLAVE_METODO_PAGO" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_METODO_PAGO"],
                    "CLAVE_FORMA_PAGO" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_FORMA_PAGO"],
                    "CLAVE_MONEDA" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_MONEDA"],
                    "TIPO_CAMBIO" => $datos_factura["INFORMACION_FISCAL"]["TIPO_CAMBIO"],
                    "CLAVE_TIPO_DE_COMPROBANTE" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_TIPO_COMPROBANTE"],

                    //EMISOR
                    "RAZON_SOCIAL_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["NOMBRE_EMISOR"],
                    "RFC_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["RFC_EMISOR"],
                    "CODIGO_POSTAL_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["CODIGO_POSTAL_EMISOR"],
                    "CLAVE_REGIMEN_FISCAL_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_REGIMEN_FISCAL"],
                    "CLAVE_USO_CDFI_EMISOR" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_USO_CFDI"],

                    //RECEPTOR
                    "RAZON_SOCIAL_CLIENTE" => $datos_factura["INFORMACION_FISCAL"]["NOMBRE_RECEPTOR"],
                    "RFC_RECEPTOR" => $datos_factura["INFORMACION_FISCAL"]["RFC_RECEPTOR"],
                    "CODIGO_POSTAL_RECEPTOR" => $datos_factura["INFORMACION_FISCAL"]["CODIGO_POSTAL_RECEPTOR"],
                    "CLAVE_REGIMEN_FISCAL" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_REGIMEN_FISCAL_RECEPTOR"],
                    "CLAVE_USO_CFDI" => $datos_factura["INFORMACION_FISCAL"]["CLAVE_USO_CFDI"],
                    "SUBTOTAL" => $datos_factura["CONCEPTOS"]["SUBTOTAL"],
                    "TOTAL" => $datos_factura["CONCEPTOS"]["TOTAL"],
                    "FECHA_EXPEDICION_FACTURA" => $datos_factura["INFORMACION_FISCAL"]["FECHA_HORA_EMISION"] == date("Y-m-d") ? date("Y-m-d H:i:s") : $datos_factura["INFORMACION_FISCAL"]["FECHA_HORA_EMISION"],
                    "LUGAR_EXPEDICION_FACTURA" => $datos_factura["INFORMACION_FISCAL"]["CODIGO_POSTAL_EMISOR"],
                    "USUARIO_ACTUALIZACION" => $USUARIO,
                ],  
                [
                    "ID" => $id_datos_factura["ID_DATOS_FACTURA"],
                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000028 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(isset($datos_factura["CONCEPTOS"]["CONCEPTOS"]))
            {
                foreach($datos_factura["CONCEPTOS"]["CONCEPTOS"] as $producto)
                {
                    if($producto["ARCHIVADO"] == "0" && $producto["OPERACION"] =="INSERTAR")
                    {
                        
                        $database->insert("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_FACTURA" => $id_factura,
                                "CODIGO_OBJETO_IMPUESTOS" => $producto["CODIGO_OBJETO_IMPUESTO"],
                                "NUMERO_IDENTIFICACION" => $producto["NO_IDENTIFICACION"],
                                "DESCRIPCION" => $producto["DESCRIPCION"],
                                "ID_PRODUCTO_SERVICIO" => $producto["CLAVE_PRODUCTO"],
                                "ID_UNIDAD_MEDIDA" => $producto["CLAVE_UNIDAD"],
                                "CANTIDAD_SOLICITADA" => $producto["CANTIDAD"],
                                "PRECIO_REGISTRADO" => $producto["VALOR_UNITARIO"],
                                "DESCUENTO" => $producto["DESCUENTO"],
                                "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                "USUARIO_CREACION" => $USUARIO,
                            ]
                        );
                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000029 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
        
                        $id_factura_detalle = $database->id();
                        if($producto["CODIGO_OBJETO_IMPUESTO"] == "002")
                        {
                            foreach($producto["IMPUESTOS"] as $impuesto)
                            {                
                                $database->insert("TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO",
                                    [
                                        "ID_FACTURA_DETALLE" => $id_factura_detalle,
                                        "ID_IMPUESTOS" => $impuesto["CLAVE_IMPUESTO"],
                                        "TIPO_IMPUESTO" => $impuesto["TIPO_IMPUESTO"],
                                        "TASA_EXENTO" => $impuesto["FACTOR"],
                                        "VALOR" => $impuesto["TASA_CUOTA"],
                                        "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
                                );
            
                                if($database->error()[2])
                                {
                                    $codigo_error = "BDC-000030 | " . $database->error()[1];
                                    $mensaje_error = "Error en la consulta ". $database->error()[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                        }
                    }
                    else if($producto["ARCHIVADO"] == "0" && $producto["OPERACION"] =="ACTUALIZAR" && $producto["ID"] != "")
                    {
                        $database-> update("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA",
                            [
                                "CODIGO_OBJETO_IMPUESTOS" => $producto["CODIGO_OBJETO_IMPUESTO"],
                                "NUMERO_IDENTIFICACION" => $producto["NO_IDENTIFICACION"],
                                "DESCRIPCION" => $producto["DESCRIPCION"],
                                "ID_PRODUCTO_SERVICIO" => $producto["CLAVE_PRODUCTO"],
                                "ID_UNIDAD_MEDIDA" => $producto["CLAVE_UNIDAD"],
                                "CANTIDAD_SOLICITADA" => $producto["CANTIDAD"],
                                "PRECIO_REGISTRADO" => $producto["VALOR_UNITARIO"],
                                "DESCUENTO" => $producto["DESCUENTO"],
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                            ],
                            [
                                "ID" => $producto["ID"],
                            ]
                        );
        
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDC-000031 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
        
                        foreach($producto["IMPUESTOS"] as $impuesto)
                        {
                            if($impuesto["ARCHIVADO"] == "1" && $impuesto["OPERACION"] =="ELIMINAR" && $impuesto["ID"] != "")
                            {
                                $database-> update("TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO",
                                    [
                                        "ARCHIVADO" => 1,
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                    ],
                                    [
                                        "ID" => $impuesto["ID"],
                                    ]
                                );
                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = "BDC-000032 | " . $error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                            else if($impuesto["ARCHIVADO"] == "0" && $impuesto["OPERACION"] =="ACTUALIZAR" && $impuesto["ID"] != "")
                            {
                                $database-> update("TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO",
                                    [
                                        "ID_IMPUESTOS" => $impuesto["CLAVE_IMPUESTO"],
                                        "TIPO_IMPUESTO" => $impuesto["TIPO_IMPUESTO"],
                                        "TASA_EXENTO" => $impuesto["FACTOR"],
                                        "VALOR" => $impuesto["TASA_CUOTA"],
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                    ],
                                    [
                                        "ID" => $impuesto["ID"],
                                    ]
                                );
        
                                if($database->error()[2])
                                {
                                    $codigo_error = "BDC-000033 | " . $database->error()[1];
                                    $mensaje_error = "Error en la consulta ". $database->error()[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                            else if($impuesto["ARCHIVADO"] == "0" && $impuesto["OPERACION"] =="INSERTAR")
                            {
                                $database->insert("TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO",
                                    [
                                        "ID_FACTURA_DETALLE" => $producto["ID"],
                                        "ID_IMPUESTOS" => $impuesto["CLAVE_IMPUESTO"],
                                        "TIPO_IMPUESTO" => $impuesto["TIPO_IMPUESTO"],
                                        "TASA_EXENTO" => $impuesto["FACTOR"],
                                        "VALOR" => $impuesto["TASA_CUOTA"],
                                        "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                        "USUARIO_CREACION" => $USUARIO,
                                    ]
                                );
                                
                                if($database->error()[2])
                                {
                                    $codigo_error = "BDC-000034 | " . $database->error()[1];
                                    $mensaje_error = "Error en la consulta ". $database->error()[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                        }
                    }
                    else if($producto["ARCHIVADO"] == "1" && $producto["OPERACION"] =="ELIMINAR" && $producto["ID"] != "")
                    {
                        $database-> update("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA",
                                            [
                                                "ARCHIVADO" => 1,
                                                "USUARIO_ACTUALIZACION" => $USUARIO,
                                            ],
                                            [
                                                "ID" => $producto["ID"],
                                            ]
                        );
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDC-000035 | " . $database->error()[1];
                            $mensaje_error = $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }               
                }
            }


            if(isset($datos_factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_RETENIDOS"]))
            {
                foreach($datos_factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_RETENIDOS"] as $impuesto)
                {
                    if($impuesto["ARCHIVADO"] == "0" && $impuesto["OPERACION"] =="INSERTAR")
                    {
                        $database->insert("TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES",
                            [
                                "TIPO_IMPUESTO" => "RETENIDO",
                                "DETALLE" => $impuesto["IMPUESTO"],
                                "PORCENTAJE" => $impuesto["PORCENTAJE"],
                                "IMPORTE" => $impuesto["MONTO"],
                                "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                "USUARIO_CREACION" => $USUARIO,
                            ]
                        );
            
                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000036 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
            
                        $id_impuestos_locales = $database->id();
            
                        $database->insert("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                            [
                                "ID_DATOS_FACTURA" => $id_datos_factura["ID_DATOS_FACTURA"],
                                "ID_IMPUESTOS_LOCALES" => $id_impuestos_locales,
                            ]
                        );
            
                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000037 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                    else if($impuesto["ARCHIVADO"] == "0" && $impuesto["OPERACION"] =="ACTUALIZAR" && $impuesto["ID"] != "")
                    {
                        $database-> update("TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES",
                            [
                                "DETALLE" => $impuesto["IMPUESTO"],
                                "PORCENTAJE" => $impuesto["PORCENTAJE"],
                                "IMPORTE" => $impuesto["MONTO"],
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                            ],
                            [
                                "ID" => $impuesto["ID"],
                            ]
                        );

                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000038 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                    else if($impuesto["ARCHIVADO"] == "1" && $impuesto["OPERACION"] =="ELIMINAR" && $impuesto["ID"] != "")
                    {
                        $database-> update("TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES",
                            [
                                "ARCHIVADO" => 1,
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                            ],
                            [
                                "ID" => $impuesto["ID"],
                            ]
                        );

                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000039 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                }
            }

            if(isset($datos_factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_TRASLADADOS"]))
            {
                foreach ($datos_factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_TRASLADADOS"] as $impuesto)
                {
                    if($impuesto["ARCHIVADO"] == "0" && $impuesto["OPERACION"] =="INSERTAR")
                    {
                        $database->insert("TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES",
                            [
                                "TIPO_IMPUESTO" => "TRASLADADO",
                                "DETALLE" => $impuesto["IMPUESTO"],
                                "PORCENTAJE" => $impuesto["PORCENTAJE"],
                                "IMPORTE" => $impuesto["MONTO"],
                                "FECHA_CREACION" => Medoo\Medoo::raw("NOW()"),
                                "USUARIO_CREACION" => $USUARIO,
                            ]
                        );

                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000040 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        $id_impuestos_locales = $database->id();

                        $database->insert("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                            [
                                "ID_DATOS_FACTURA" => $id_datos_factura["ID_DATOS_FACTURA"],
                                "ID_IMPUESTOS_LOCALES" => $id_impuestos_locales,
                            ]
                        );

                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000041 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                    else if($impuesto["ARCHIVADO"] == "0" && $impuesto["OPERACION"] =="ACTUALIZAR" && $impuesto["ID"] != "")
                    {
                        $database-> update("TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES",
                            [
                                "DETALLE" => $impuesto["IMPUESTO"],
                                "PORCENTAJE" => $impuesto["PORCENTAJE"],
                                "IMPORTE" => $impuesto["MONTO"],
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                            ],
                            [
                                "ID" => $impuesto["ID"],
                            ]
                        );

                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000042 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                    else if($impuesto["ARCHIVADO"] == "1" && $impuesto["OPERACION"] =="ELIMINAR" && $impuesto["ID"] != "")
                    {
                        $database-> update("TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES",
                            [
                                "ARCHIVADO" => 1,
                                "USUARIO_ACTUALIZACION" => $USUARIO,
                            ],
                            [
                                "ID" => $impuesto["ID"],
                            ]
                        );

                        if($database->error()[2])
                        {
                            $codigo_error = "BDC-000043 | " . $database->error()[1];
                            $mensaje_error = "Error en la consulta ". $database->error()[2];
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
            $response["response"] = "success";
            $response["title"] = "¡Factura actualizada!";
            $response["message"] = "La factura se ha actualizado correctamente.";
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
                                        "RUTA_SERVICIO" => "PUT::/factura/datos_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener al actualizar la factura",
                                "message" => "No se pudo obtener al actualizar la factura debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener al actualizar la factura",
                                "message" => "No se pudo obtener al actualizar la factura debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad."_update_factura");

    // =============== GENERAR SELLADO DE FACTURA ==================
    $router->map( 'POST', "$entidad/factura/generar/", function(){
        global $database, $INSTANCIA,  $global_repopath, $global_apiserver, $global_restricted_csd_path, $USUARIO;
        
        $id_factura = $_REQUEST["id_factura"];

        $mensaje_error = "";
        $codigo_error = "";
        $tipo_error = "";

        $ruta_xml = $global_apiserver."/common/facturacion/plantilla_factura_basica.xml";
        $contenido_xml = file_get_contents($ruta_xml);

        $respuesta = $database->action(function($database) use ($INSTANCIA,$USUARIO, $id_factura, &$timbrado, &$codigo_error, &$mensaje_error, &$tipo_error, &$xml_string, &$contenido_xml)
        {
            $info_timbrados = $database->get("TBL_KUBOTIX_FACTURACION_TIMBRES", 
                                                    [
                                                        "ID",
                                                        "CANTIDAD_TIMBRADOS"
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000043 | " . $error_info[1];
                $mensaje_error = "Error en la consulta: " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //Verificar si hay timbres disponibles
            if($info_timbrados["CANTIDAD_TIMBRADOS"] <= 0)
            {
                $codigo_error = "KBF-000003";
                $mensaje_error = "No hay timbres disponibles para facturar.";
                $tipo_error = "PARAMETRO FALTANTE";
                return false;
            }
            
            $certificados = obtener_efirma();
            $certificado = $certificados['data']['certificado'];
            $llave = $certificados['data']['llave'];
            $password = $certificados['data']['password'];

            if($certificados['success'] === false)
            {
                $mensaje_error = $certificados['error']['mensaje'];
                $codigo_error = $certificados['error']['codigo'];
                $tipo_error = $certificados['error']['tipo'];
                return false;
            }

            $datos_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                                    [
                                                        "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                                        "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],

                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURACION_FACTURA.STATUS",
                                                        //Datos generales de la factura
                                                        "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                                        "FECHA_EXPEDICION_FACTURA" => Medoo\Medoo::raw("DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s')"),
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION (FORMA_PAGO)",

                                                        //Datos del emisor
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                                        //Datos del receptor
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                                        
                                                        
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id_factura
                                                    ]
            );
            
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000044 | " . $error_info[1];
                $mensaje_error = "Error en la consulta: " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($datos_factura["STATUS"] != "Borrador")
            {
                $codigo_error = "KBF-000003";
                $mensaje_error = "La factura ya ha sido timbrada.";
                $tipo_error = "PARAMETRO DE NEGOCIO";
                return false;
            }

            $detalle_factura = $database->select("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA",
                                                    [
                                                        "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID",
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CANTIDAD_SOLICITADA",
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CANTIDAD_FACTURADA",
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.PRECIO_REGISTRADO",
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCRIPCION",
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_PRODUCTO_SERVICIO",
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_UNIDAD_MEDIDA",
                                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE (UNIDAD_MEDIDA)",
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCUENTO",
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.NUMERO_IDENTIFICACION",
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CODIGO_OBJETO_IMPUESTOS",
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_FACTURA" => $id_factura,
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ARCHIVADO" => 0,
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000045 | " . $error_info[1];
                $mensaje_error = "Error en la consulta: " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $impuestos_locales_transladados = $database->select("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                                                    [
                                                        "[><]TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES" => ["TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_IMPUESTOS_LOCALES" => "ID"],
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO",
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.DETALLE",
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.PORCENTAJE",
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.IMPORTE",
                                                        
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_DATOS_FACTURA" => $datos_factura["ID_DATOS_FACTURA"],
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO" => ["TRASLADADO"],
                                                    ]
            );
            
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000046 | " . $error_info[1];
                $mensaje_error = "Error en la consulta: " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $impuestos_locales_retenidos = $database->select("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                                                    [
                                                        "[><]TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES" => ["TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_IMPUESTOS_LOCALES" => "ID"],
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO",
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.DETALLE",
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.PORCENTAJE",
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.IMPORTE",
                                                        
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_DATOS_FACTURA" => $datos_factura["ID_DATOS_FACTURA"],
                                                        "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO" => ["RETENIDO"],
                                                    ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000047 | " . $error_info[1];
                $mensaje_error = "Error en la consulta: " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            $total_impuestos_retenidos = 0;
            $total_impuestos_locales_trasladados = 0;
            $total_impuestos_locales_retenidos = 0;
            $descuentos = 0;
            $total = 0;

            $impuestos_generales=[];

            foreach ($detalle_factura as &$detalle)
            {
                $subtotal += (floatval($detalle["CANTIDAD_SOLICITADA"]) * floatval($detalle["PRECIO_REGISTRADO"]));
                $descuentos += floatval($detalle["DESCUENTO"]);

                if($detalle["CODIGO_OBJETO_IMPUESTOS"] == "02")
                {
                    $impuestos_factura_trasladado = $database->select("TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO",
                                                        [
                                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS" => ["TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_IMPUESTOS" => "CLAVE"],
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.CLAVE (CLAVE_IMPUESTO)",
                                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.DESCRIPCION (IMPUESTO)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TIPO_IMPUESTO",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TASA_EXENTO",
                                                            "VALOR" => Medoo\Medoo::raw("COALESCE(TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.VALOR / 100, 0)"),
                                                            "IMPORTE_BASE" => Medoo\Medoo::raw("{$detalle["CANTIDAD_SOLICITADA"]} * {$detalle["PRECIO_REGISTRADO"]} - {$detalle["DESCUENTO"]}"),
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_FACTURA_DETALLE" => $detalle["ID"],
                                                            "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TIPO_IMPUESTO" => "TRASLADADO",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ARCHIVADO" => 0,
                                                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDS-000048 | " . $error_info[1];
                        $mensaje_error = "Error en la consulta: " . $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $detalle["IMPUESTOS_TRASLADADOS"] = $impuestos_factura_trasladado;
                    $impuestos_generales = array_merge($impuestos_generales, $impuestos_factura_trasladado);
                }

                //Conceptos de la factura
                $producto_servicio= [
                    "ClaveProdServ" => $detalle["ID_PRODUCTO_SERVICIO"],
                    "Cantidad" => $detalle["CANTIDAD_SOLICITADA"],
                    "ClaveUnidad" => $detalle["ID_UNIDAD_MEDIDA"],
                    "Unidad" => $detalle["UNIDAD_MEDIDA"],
                    "Descripcion" => $detalle["DESCRIPCION"],
                    "ValorUnitario" => number_format(floatval($detalle["PRECIO_REGISTRADO"]) , 2, '.', ''),
                    "Importe" => number_format(floatval(($detalle["CANTIDAD_SOLICITADA"]) * floatval($detalle["PRECIO_REGISTRADO"])), 2, '.', ''),
                    "Descuento" => $detalle["DESCUENTO"],
                    "ObjetoImp" => $detalle["CODIGO_OBJETO_IMPUESTOS"],
                ];
                if($detalle["NUMERO_IDENTIFICACION"] != "")
                {
                    $producto_servicio["NoIdentificacion"] = $detalle["NUMERO_IDENTIFICACION"];
                }

                $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante/cfdi:Conceptos', 'cfdi:Concepto', $producto_servicio);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }

                //Impuestos de la factura
                if(isset($detalle["IMPUESTOS_TRASLADADOS"]) && count($detalle["IMPUESTOS_TRASLADADOS"]) > 0)
                {
                    $ruta_concepto = '/cfdi:Comprobante/cfdi:Conceptos/cfdi:Concepto[last()]';
                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto, 'cfdi:Impuestos', []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }

                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos', 'cfdi:Traslados', []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }

                    foreach($detalle["IMPUESTOS_TRASLADADOS"] as $impuesto)
                    {
                        $impuesto_trasladado = [];
                        if($impuesto["IMPUESTO"] == "IVA")
                        {
                                $impuesto_trasladado["Base"] = $impuesto["IMPORTE_BASE"];
                                $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                                $impuesto_trasladado["TipoFactor"] = $impuesto["TASA_EXENTO"];
                                $impuesto_trasladado["TasaOCuota"] = $impuesto["VALOR"];
                                $impuesto_trasladado["Importe"] = number_format(floatval($impuesto["IMPORTE_BASE"]) * floatval($impuesto["VALOR"]), 2, '.', '');
                                
                        }
                        if($impuesto_trasladado != [])
                        {
                            $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos/cfdi:Traslados', 'cfdi:Traslado', $impuesto_trasladado);
                            if ($xml_written["response"] == "success")
                            {
                                $contenido_xml = $xml_written["XML"];
                            }
                            else
                            {
                                $codigo_error = "XML_UPDATE_ERROR";
                                $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                                $tipo_error = "XMLUpdateError";
                                return false;
                            }
                        }
                    }

                }
            }
            $acumular_impuesto = [];
            foreach ($impuestos_generales as $trasladados)
            {
                $key = $trasladados['CLAVE_IMPUESTO'] . '_' . $trasladados['IMPUESTO'] . '_' . $trasladados['TASA_EXENTO'] . '_' . $trasladados['VALOR'];

                if (!isset($acumular_impuesto[$key])) 
                {
                    $acumular_impuesto[$key] = [
                        'CLAVE_IMPUESTO' => $trasladados['CLAVE_IMPUESTO'],
                        'BASE' => 0,
                        'IMPUESTO' => $trasladados['IMPUESTO'],
                        'TASA_EXENTO' => $trasladados['TASA_EXENTO'],
                        'VALOR' => $trasladados['VALOR'],
                        'IMPORTE' => 0
                    ];
                }
                
                $acumular_impuesto[$key]['BASE'] += floatval($trasladados['IMPORTE_BASE']);
                $acumular_impuesto[$key]['IMPORTE'] += floatval($trasladados['IMPORTE_BASE']) * floatval($trasladados['VALOR']);
            }
            $acumular_impuesto = array_values($acumular_impuesto);

            if(isset($acumular_impuesto) && count($acumular_impuesto) > 0)
            {
                $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', ['TotalImpuestosTrasladados' => $total_impuestos_trasladados], []);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
                $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Impuestos';
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2, 'cfdi:Traslados', []);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }

                foreach ($acumular_impuesto as $impuesto)
                {
                    $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Impuestos';
                    if($impuesto["IMPUESTO"] == "IVA" && $impuesto["TASA_EXENTO"] == "Tasa")
                    {
                        $impuesto_trasladado = [];
                        $impuesto_trasladado["Base"] = $impuesto["BASE"];
                        $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                        $impuesto_trasladado["TipoFactor"] = $impuesto["TASA_EXENTO"];
                        $impuesto_trasladado["TasaOCuota"] = $impuesto["VALOR"];
                        $impuesto_trasladado["Importe"] = Number_format($impuesto["IMPORTE"], 2, '.', '');
                        $total_impuestos_trasladados += $impuesto["IMPORTE"];
                        $xml_written = crear_nodo($contenido_xml, $ruta_concepto2 . '/cfdi:Traslados', 'cfdi:Traslado', $impuesto_trasladado);
                        if ($xml_written["response"] == "success")
                        {
                            $contenido_xml = $xml_written["XML"];
                        }
                        else
                        {
                            $codigo_error = "XML_UPDATE_ERROR";
                            $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                            $tipo_error = "XMLUpdateError";
                            return false;
                        }
                    }
                }
            }
            //actualizar el atributo total de la factura TotalImpuestosTrasladados
            if($total_impuestos_trasladados > 0)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Impuestos/@TotalImpuestosTrasladados', Number_format($total_impuestos_trasladados, 2, '.', ''));
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }
            //OPERACIONES TOTALES
            $total_impuestos_locales_trasladados = array_sum(array_column($impuestos_locales_transladados, 'IMPORTE'));
            $total_impuestos_locales_retenidos = array_sum(array_column($impuestos_locales_retenidos, 'IMPORTE'));
            $total = $subtotal - $descuentos + $total_impuestos_trasladados + $total_impuestos_locales_trasladados - $total_impuestos_locales_retenidos;

            //Comprobante
            $comprobante =  [
                                "Version" => "4.0",
                                "Serie" => "NCAGS",
                                "Folio" => "FA-".$id_factura,
                                "Fecha" => $datos_factura["FECHA_EXPEDICION_FACTURA"],
                                "FormaPago" => $datos_factura["CLAVE_FORMA_PAGO"],
                                "CondicionesDePago" => $datos_factura["FORMA_PAGO"],
                                "SubTotal" => number_format($subtotal, 2, '.', ''),
                                "Descuento" => number_format($descuentos, 2, '.', ''),
                                "Moneda" => $datos_factura["CLAVE_MONEDA"],
                                "Total" => number_format($total, 2, '.', ''),
                                "TipoDeComprobante" => $datos_factura["CLAVE_TIPO_DE_COMPROBANTE"],
                                "Exportacion" => "01",
                                "MetodoPago" => $datos_factura["CLAVE_METODO_PAGO"],
                                "LugarExpedicion" => $datos_factura["LUGAR_EXPEDICION_FACTURA"],
            ];
            
            foreach ($comprobante as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/@'.$clave, $valor);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            $tipo_cambio =null;
            if($datos_factura["CLAVE_MONEDA"] != "MXN")
            {
                //agregar tipo de cambio
                $tipo_cambio =  $datos_factura["TIPO_CAMBIO"];
            }

            if($tipo_cambio != [])
            {
                $xml_written = agregar_atributo_nodo($contenido_xml, '/cfdi:Comprobante', 'TipoCambio', $tipo_cambio);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            //Datos del emisor
            $emisor = [
                            "Rfc" => $datos_factura["RFC_EMISOR"],
                            "Nombre" => $datos_factura["RAZON_SOCIAL_EMISOR"],
                            "RegimenFiscal" => $datos_factura["CLAVE_REGIMEN_FISCAL_EMISOR"],
            ];

            foreach ($emisor as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Emisor/@'.$clave, $valor);

                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            //Datos del receptor
            $receptor = [
                            "Rfc" => $datos_factura["RFC_RECEPTOR"],
                            "Nombre" => $datos_factura["RAZON_SOCIAL_CLIENTE"],
                            "DomicilioFiscalReceptor" => $datos_factura["CODIGO_POSTAL_RECEPTOR"],
                            "RegimenFiscalReceptor" => $datos_factura["CLAVE_REGIMEN_FISCAL"],
                            "UsoCFDI" => $datos_factura["CLAVE_USO_CFDI"],
            ];
            
            foreach ($receptor as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Receptor/@'.$clave, $valor);

                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            //IMPUESTOS LOCALES
            if($impuestos_locales_transladados || $impuestos_locales_retenidos)
            {
                $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Complemento', []);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
                $atributos_impuestos_locales = [
                    "version" => "1.0",
                    "TotaldeRetenciones" => $total_impuestos_locales_retenidos ? number_format($total_impuestos_locales_retenidos, 2, ".", "") : "0.00",
                    "TotaldeTraslados" => $total_impuestos_locales_trasladados ? number_format($total_impuestos_locales_trasladados, 2, ".", "") : "0.00",
                ];
                $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Complemento';
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2, 'implocal:ImpuestosLocales', $atributos_impuestos_locales);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            foreach($impuestos_locales_transladados as $impuesto_local_trasladado)
            {
                $atributos_impuestos_locales = [
                    "ImpLocTrasladado" => $impuesto_local_trasladado["DETALLE"],
                    "TasadeTraslado" => $impuesto_local_trasladado["PORCENTAJE"],
                    "Importe" => number_format(floatval($impuesto_local_trasladado["IMPORTE"]), 2, ".", ""),
                ];
                $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Complemento/implocal:ImpuestosLocales';
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2, 'implocal:TrasladosLocales', $atributos_impuestos_locales);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }
            foreach($impuestos_locales_retenidos as $impuesto_local_retenido)
            {
                $atributos_impuestos_locales = [
                    "ImpLocRetenido" => $impuesto_local_retenido["DETALLE"],
                    "TasadeRetencion" => $impuesto_local_retenido["PORCENTAJE"],
                    "Importe" => number_format(floatval($impuesto_local_retenido["IMPORTE"]), 2, ".", ""),
                ];
                $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Complemento/implocal:ImpuestosLocales';
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2, 'implocal:RetencionesLocales', $atributos_impuestos_locales);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }
            

            $xml_string = $contenido_xml;
            
            $database->update("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA",
                                [
                                    "ARCHIVO_XML_NO_TIMBRADO" => $xml_string,
                                    "USUARIO_ACTUALIZACION" => $USUARIO,
                                    
                                ],
                                [
                                    "ID" => $datos_factura["ID_DATOS_FACTURA"],
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDS-000029 | " . $error_info[1];
                $mensaje_error = "Error en la consulta: " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $timbrado = timbrar_cfdi_40($xml_string, $llave, $certificado, $password);
            
            if(isset($timbrado["response"]) && $timbrado["response"] == "error")
            {
                $codigo_error = $timbrado["codigo_error"];
                $mensaje_error = $timbrado["mensaje_error"];
                $tipo_error = "TimbradoError";
                return false;
            }

            //convertir el xml del timbrado a xml
            $xml_timbrado = base64_decode($timbrado["data"]["xml"]);
            if($xml_timbrado == false)
            {
                $codigo_error = "XML_DECODE_ERROR";
                $mensaje_error = "Error al decodificar el XML del timbrado.";
                $tipo_error = "XMLDecodeError";
                return false;
            }

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($xml_timbrado);
            if ($xml === false)
            {
                $codigo_error = "XML_PARSE_ERROR";
                $mensaje_error = "Error al parsear el XML del timbrado.";
                $tipo_error = "XMLParseError";
                return false;
            }

            $namespaces = $xml->getNamespaces(true);
            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

            $fecha = (string) $xml->attributes()->Fecha;
            $sello = (string) $xml->attributes()->Sello;
            $version = (string) $xml->attributes()->Version;
            $certificado = (string) $xml->attributes()->Certificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
            $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];
            
            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];


            //guardar el xml timbrado en la base de datos
            if($timbrado["response"] == "success")
            {
                $database->update("TBL_KUBOTIX_FACTURACION_FACTURA",
                                    [
                                        "STATUS" => "Creado",
                                        "FOLIO_FACTURA" => "FA-".$id_factura,
                                        "TICKET_GENERAL_O_ABIERTO" => "ABIERTO",
                                    ],
                                    [
                                        "ID" => $datos_factura["ID"],
                                    ]
                                    
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-000049 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $database->update("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA", 
                                    [
                                        "ARCHIVO_XML_TIMBRADO" => $xml_timbrado,
                                        "UUID" => $uuid,
                                        "CERTIFICADO_SAT" => $no_cert_sat,
                                        "CERTIFICADO_CSD_EMISOR" => $no_certificado,
                                        "SELLO_DIGITAL_CFDI" => $sello_cfdi,
                                        "SELLO_DIGITAL_SAT" => $sello_sat,
                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                    ], 
                                    [
                                        "ID" => $datos_factura["ID_DATOS_FACTURA"]
                                    ]
                );
    
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDS-000050 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta: " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                //registrar el timbrado en la tabla de timbrados
                $database->update("TBL_KUBOTIX_FACTURACION_TIMBRES", 
                                    [
                                        "CANTIDAD_TIMBRADOS[-]" => 1,
                                    ], 
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                    ]
                );
                if ($error_info[2])
                {
                    $codigo_error = "BDS-000051 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta: " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
    
                $database -> insert("TBL_KUBOTIX_FACTURACION_TIMBRES_BITACORA", 
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_TIMBRADO" => $info_timbrados["ID"],
                                        "TIMBRES_ANTERIORES" => $info_timbrados["CANTIDAD_TIMBRADOS"],
                                        "TIMBRES_NUEVOS" => $info_timbrados["CANTIDAD_TIMBRADOS"] - 1,
                                        "TIMBRES_MOVIMIENTO" => 1,
                                        "TIPO_MOVIMIENTO" => "DESCUENTO POR FACTURA",
    
                                    ]
                );
    
                if ($error_info[2])
                {
                    $codigo_error = "BDS-000052 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta: " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }

            $timbrado["data"]["xml"] = $xml_timbrado;
            $timbrado["data"]["sello_digital_sat"] = $sello_sat;
            $timbrado["data"]["sello_digital_cfdi"] = $sello_cfdi;
            $timbrado["data"]["numero_certificado"] = $no_certificado;
            $timbrado["data"]["certificado_sat"] = $no_cert_sat;
            $timbrado["data"]["rfc_prov_certif"] = $rfc_prov_certif;
            $timbrado["data"]["fecha_timbrado"] = $fecha_timbrado;
            $timbrado["data"]["version_timbrado"] = $version;
            $timbrado["data"]["leyenda"] = $leyenda;
            $timbrado["data"]["lugarexpedicion"] = $lugar_expedicion_cfdi;
            $timbrado["data"]["total"] = $total_cfdi;
            $timbrado["data"]["rfc_emisor"] = $rfc_emisor;
            $timbrado["data"]["rfc_receptor"] = $rfc_receptor;
            $timbrado["data"]["sello"] = $sello;

            
            return true;
        }, true);

        if($respuesta)
        {
            $response = [ 
                            "response" => "success",
                            "title" => "¡Factura generada correctamente!",
                            "message" => "La factura se ha emitido correctamente, ahora podrá descargar sus archivos",
                            "data" => $timbrado
            ];
        }
        else
        {
            $response = ["response"=>"error", "title" => "¡No se pudo generar la factura! ",
                        "message"=>"Hubo un problema interno al intentar sellar la factura.<br> Código de error: <strong>".
                                    $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                    " <br><strong>Contacte a su administrador y pruebe recargar la página para intentar de nuevo.</strong>"];
        }
        print_r(json_encode($response));

    }, $entidad."_generar_factura");


    // ******************************************************************************************
    // ************************************* GESTION DE FACTURAS ********************************
    // ******************************************************************************************

    // ==================== GET OBTENER FACTURAS ===================== 
    $router->map('GET', "$entidad/all_facturas/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $busqueda = $_REQUEST["busqueda"];
        $pagina = $_REQUEST["pagina"];
        $registros_pagina = $_REQUEST["registros_pagina"];
        $cliente = $_REQUEST["cliente"]; 
        $tipo = $_REQUEST["tipo"]; 

        $where = [
                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                    "ORDER" => ["TBL_KUBOTIX_FACTURACION_FACTURA.ID" => "DESC"],
        ];

        if ($busqueda != 'null' && $busqueda != '') 
        {
            $where["OR"] =  [
                                // "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE[~]" => $busqueda,
                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR[~]" => $busqueda,
                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID[~]" => $busqueda,
                                "TBL_KUBOTIX_FACTURACION_FACTURA.FOLIO_FACTURA[~]" => $busqueda,
                            ];
        }
        
        if ($tipo != 'null' && $tipo != '') 
        {
            $where["AND"]["TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(TIPO_FACTURA)"] = $tipo;
        }

        if ($cliente != 'null' && $cliente != '') 
        {
            $where["AND"]["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE"] = $cliente;
        }

        if ($pagina != 'null' && $registros_pagina != '') 
        {
            $where["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
        }

        $respuesta = $database->action(function($database)use($INSTANCIA, $where, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
        {

            $data = $database->select("TBL_KUBOTIX_FACTURACION_FACTURA",
                                        [
                                            "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],
                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_FACTURA.TIPO_FACTURA" => "CLAVE"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_FACTURACION_FACTURA.ID(ID_FACTURA)",
                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(TIPO_FACTURA)",
                                            "TBL_KUBOTIX_FACTURACION_FACTURA.STATUS",
                                            "TBL_KUBOTIX_FACTURACION_FACTURA.FOLIO_FACTURA",
                                            "TBL_KUBOTIX_FACTURACION_FACTURA.TICKET_GENERAL_O_ABIERTO",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_NO_TIMBRADO(NO_TIMBRADO)",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO(TIMBRADO)",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",
                                            // "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                            // "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                            // "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC",
                                            // "TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL",
                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                        ],
                                        $where
            );

            $error_info = $database->error();

            if($error_info[2]) 
            {
                $codigo_error = "BDF-0000053 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            return true;
        },true);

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
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "/estadisticas_globales/uso_x_mes/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al procesar las facturas",
                                "message" => "No se pudieron procesar las facturas debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al procesar las facturas",
                                "message" => "No se pudieron procesar las facturas debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        }

        print_r(json_encode($response));

    }, $entidad . "_get_all_facturas");

    // =============== GET CLIENTES Y TIPO ==================
    $router->map( 'GET', "$entidad/facturacion/cliente_y_tipo/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
        {
            $clientes = $database->select("TBL_KUBOTIX_FACTURACION_FACTURA",
                                        [
                                            "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE)",
                                        ],
                                        [
                                            "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                            "GROUP" => "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                            "ORDER" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE" => "ASC"]
                                        ]
            );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDF-0000054 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $tipos = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE", "*");

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDF-0000055 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $data = [
                "clientes" => $clientes,
                "tipos" => $tipos
            ];

            return true;
        },true);

        if($respuesta)
        {
            $response = 
            [
                    "response" => "success",
                    "data" => $data,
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
                                        "RUTA_SERVICIO" => "/estadisticas_globales/uso_x_mes/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al procesar las facturas",
                                "message" => "No se pudieron procesar las facturas debido a un error interno <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al procesar las facturas",
                                "message" => "No se pudieron procesar las facturas debido a un error interno <br><b> CODIGO: " . $codigo_error . " </b><br><b> MENSAJE: " . $mensaje_error . " </b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                            ];
            }
        }

        print_r(json_encode($response));

    }, $entidad."_get_facturacion_cliente_tipo");

    // ==================== GET OBETENER FACTURA SIN TICKET =====================
    $router->map( 'GET', "$entidad/factura/obtener_factura/manual/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $id_factura = $_GET["id_factura"];


        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($id_factura, $USUARIO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$factura)
        {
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
                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTOS"
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000056 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($data)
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

            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                                [
                                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                                    "[><]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID_CLIENTE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],

                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",

                                                    //DATOS GENERALES
                                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",                                                
                                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),
                                                    
                                                    //EMISOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                                    //RECEPTOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                                    'REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)',
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id_factura,
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000057 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL)
            {
                $codigo_error = "KBF-000004";
                $mensaje_error = "No se puede generar la factura, no se ha timbrado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }
            
            $productos_servicios = $database->select("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA",
                                                        [
                                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO" => ["ID_PRODUCTO_SERVICIO" => "CLAVE"],
                                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["CODIGO_OBJETO_IMPUESTOS" => "CLAVE"],
                                                            "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_PRODUCTO_SERVICIO (CLAVE_PRODUCTO)",
                                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO.DESCRIPCION (NOMBRE_PRODUCTO_SERVICIO)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CODIGO_OBJETO_IMPUESTOS (CODIGO_OBJETO_IMPUESTO)",
                                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION (OBJETO_IMPUESTO)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.NUMERO_IDENTIFICACION (NO_IDENTIFICACION)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CANTIDAD_SOLICITADA (CANTIDAD)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.PRECIO_REGISTRADO (VALOR_UNITARIO)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_UNIDAD_MEDIDA (CLAVE_UNIDAD)",
                                                            "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE (UNIDAD)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCUENTO (DESCUENTO)",
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCRIPCION",
                                                            "IMPORTE" => Medoo\Medoo::raw("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CANTIDAD_SOLICITADA * TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.PRECIO_REGISTRADO - TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCUENTO"),
                                                            "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("NULL"),
                                                            "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("NULL"),
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ARCHIVADO",
                                                            "OPERACION" => Medoo\Medoo::raw("NULL"),
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_FACTURA" => $id_factura,
                                                            "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ARCHIVADO" => 0
                                                        ]
                                                        
            );
            $tota_limpuestos =0;
            foreach($productos_servicios as $key => $producto)
            {
                $impuestos = $database->select("TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO",
                                                [
                                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS" => ["ID_IMPUESTOS" => "CLAVE"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID",
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_IMPUESTOS (CLAVE_IMPUESTO)",
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TASA_EXENTO (FACTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.DESCRIPCION (IMPUESTO)",

                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.VALOR (TASA_CUOTA)",
                                                    "IMPORTE" => Medoo\Medoo::raw("{$producto["IMPORTE"]} * (TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.VALOR / 100)"),
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TIPO_IMPUESTO (TIPO_IMPUESTO)",
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ARCHIVADO",
                                                    "OPERACION" => Medoo\Medoo::raw("NULL"),
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_FACTURA_DETALLE" => $producto["ID"],
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TIPO_IMPUESTO" => "TRASLADADO",
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_IMPUESTOS " => "002 ",
                                                    "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ARCHIVADO" => 0,
                                                ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDF-0000058 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $productos_servicios[$key]["IMPUESTOS"] = $impuestos;
                $tota_limpuestos += array_sum(array_column($impuestos, "IMPORTE"));
            }


            $impuestos_locales_retenidos = $database->select("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                                                                [
                                                                    "[><]TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES" => ["ID_IMPUESTOS_LOCALES" => "ID"],
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ID",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.DETALLE (IMPUESTO)",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.PORCENTAJE",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.IMPORTE (MONTO)",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO",
                                                                    "OPERACION" => Medoo\Medoo::raw("NULL"),
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_DATOS_FACTURA" => $detalle_factura["ID_DATOS_FACTURA"],
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO" => "RETENIDO",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO" => 0
                                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000059 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $impuestos_locales_trasladados = $database->select("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                                                                [
                                                                    "[><]TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES" => ["ID_IMPUESTOS_LOCALES" => "ID"],
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ID",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.DETALLE (IMPUESTO)",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.PORCENTAJE",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.IMPORTE (MONTO)",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO",
                                                                    "OPERACION" => Medoo\Medoo::raw("NULL"),
                                                                ],
                                                                [
                                                                    "TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_DATOS_FACTURA" => $detalle_factura["ID_DATOS_FACTURA"],
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO" => "TRASLADADO",
                                                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO" => 0
                                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000060 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $factura["CONFIGURACION"] = [
                "LOGO" => $data["GRL_LOGO_DOCUMENTOS"]?? null,
                "NOMBRE_EMPRESA" => $data["GRL_NOMBRE_EMPRESA"]?? null,
            ];
            $factura["DETALLE_FACTURA"] = $detalle_factura;

            $factura["PRODUCTOS_SERVICIOS"] = [
                "CONCEPTOS" => $productos_servicios,
                "MONEDA" => $detalle_factura["MONEDA"],
                "METODO_PAGO" => "Pago en una sola exhibición",
                "FORMA_PAGO" => "Tarjeta de débito",
                "SUBTOTAL" => $detalle_factura["SUBTOTAL"],
                "TOTAL" => $detalle_factura["TOTAL"],
                "IMPUESTOS_TRASLADADOS" => $tota_limpuestos,
            ];
            $factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_RETENIDOS"] = $impuestos_locales_retenidos;
            $factura["IMPUESTOS_LOCALES"]["TOTAL_IMPUESTOS_LOCALES_RETENIDOS"] = array_sum(array_column($impuestos_locales_retenidos, "MONTO"));
            
            $factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_TRASLADADOS"] = $impuestos_locales_trasladados;
            $factura["IMPUESTOS_LOCALES"]["TOTAL_IMPUESTOS_LOCALES_TRASLADADOS"] = array_sum(array_column($impuestos_locales_trasladados, "MONTO"));

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
            if ($xml === false)
            {
                $codigo_error = "XML_PARSE_ERROR";
                $mensaje_error = "Error al parsear el XML del timbrado.";
                $tipo_error = "XMLParseError";
                return false;
            }
            $namespaces = $xml->getNamespaces(true);
            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

            $fecha = (string) $xml->attributes()->Fecha;
            $sello = (string) $xml->attributes()->Sello;
            $version = (string) $xml->attributes()->Version;
            $certificado = (string) $xml->attributes()->Certificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
            $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];
            
            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];

            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;
            $factura["DETALLE_FACTURA"]["CODIGO_POSTAL_FECHA_HORA_EMISION"] = $lugar_expedicion_cfdi . " " . $fecha_timbrado;

            $factura["SELLOS_CERTIFICACION"] =[
                "CADENA_ORIGINAL_SAT" =>  "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                "SELLO_CFDI" => $sello_cfdi,
                "SELLO_SAT" => $sello_sat,
                "RFC_PROVEEDOR" => $rfc_prov_certif,
                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
            ];

            $factura["QR_CODE"] = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" . $uuid . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"] . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"] . "&tt=" . $factura["PRODUCTOS_SERVICIOS"]["TOTAL"] . "&fe=" .  substr($sello, -8);

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["title"] = "¡Factura obtenida!";
            $response["message"] = "La factura se ha obtenido correctamente.";
            $response["data"] = $factura;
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
                                        "RUTA_SERVICIO" => "GET::/factura/obtener_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡Error en la obtención de la factura!",
                                "message" => "No se pudo obtener la información de la factura <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de la factura",
                                "message" => "No se pudo obtener la información de la factura. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad."_get_facturacion_factura_manual");

    // ==================== GET OBETENER FACTURA CON TICKET =====================
    $router->map( 'GET', "$entidad/factura/obtener_factura/ticket/", function(){
        global $database, $INSTANCIA,  $USUARIO;

        $id_factura = $_GET["id_factura"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($id_factura, $USUARIO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$factura)
        {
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
                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTOS"
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000064 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($data)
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

            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                                [
                                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                                    "[><]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID_CLIENTE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],

                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_TICKET",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",

                                                    //DATOS GENERALES
                                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",                                                
                                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),
                                                    
                                                    //EMISOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                                    //RECEPTOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                                    'REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)',
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id_factura,
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000065 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL)
            {
                $codigo_error = "KBF-000005 ";
                $mensaje_error = "No se puede generar la factura, no se ha timbrado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            $ticket = $database->get("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA" => $id_factura,
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0
                                        ]
            );

            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$ticket) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró el ticket de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            if(empty($ticket["ID_FACTURA"]))
            {
                $codigo_error = "KBF-000002";
                $mensaje_error = "El ticket de venta no tiene una factura asociada.";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                            [
                                                "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_VENTA_DETALLE)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",      
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO(VALOR_UNITARIO)",                
                                                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL(IMPORTE)",
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $ticket["ID"],
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                            ]
            );
        
            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            } 
            else if (count($detalles) <= 0) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontraron productos en el ticket de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            } 
            
            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            //agregar los impuestos a cada producto
            foreach($detalles as &$detalle)
            {
                // validar que cada producto tenga sus datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos del ticket de venta.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                                        
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),

                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($database->error()[2]) 
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0; 
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));
                        
                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle del ticket con clave " . $detalle["ID_VENTA_DETALLE"];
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

            $concepto_producto["CONCEPTOS"] = $detalles;
            $concepto_producto["MONEDA"] = $detalle_factura["CLAVE_MONEDA"];
            $concepto_producto["METODO_PAGO"] = $detalle_factura["METODO_PAGO"];
            $concepto_producto["FORMA_PAGO"] = $ticket["TIPO_PAGO"];
            $concepto_producto["SUBTOTAL"] = round($subtotal, 2);
            $concepto_producto["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
            $concepto_producto["TOTAL"] = $ticket["MONTO"];

            $factura["PRODUCTOS_SERVICIOS"] = $concepto_producto;
            
            $factura["CONFIGURACION"] = [
                "LOGO" => $data["GRL_LOGO_DOCUMENTOS"]?? null,
                "NOMBRE_EMPRESA" => $data["GRL_NOMBRE_EMPRESA"]?? null,
            ];
            $factura["DETALLE_FACTURA"] = $detalle_factura;

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
            if ($xml === false)
            {
                $codigo_error = "XML_PARSE_ERROR";
                $mensaje_error = "Error al parsear el XML del timbrado.";
                $tipo_error = "XMLParseError";
                return false;
            }
            $namespaces = $xml->getNamespaces(true);
            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

            $fecha = (string) $xml->attributes()->Fecha;
            $sello = (string) $xml->attributes()->Sello;
            $version = (string) $xml->attributes()->Version;
            $certificado = (string) $xml->attributes()->Certificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
            $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];
            
            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];

            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;
            $factura["DETALLE_FACTURA"]["CODIGO_POSTAL_FECHA_HORA_EMISION"] = $lugar_expedicion_cfdi . " " . $fecha_timbrado;

            $factura["SELLOS_CERTIFICACION"] =[
                "CADENA_ORIGINAL_SAT" =>  "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                "SELLO_CFDI" => $sello_cfdi,
                "SELLO_SAT" => $sello_sat,
                "RFC_PROVEEDOR" => $rfc_prov_certif,
                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
            ];

            $factura["QR_CODE"] = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" . $uuid . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"] . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"] . "&tt=" . $factura["PRODUCTOS_SERVICIOS"]["TOTAL"] . "&fe=" .  substr($sello, -8);

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["title"] = "¡Factura obtenida!";
            $response["message"] = "La factura se ha obtenido correctamente.";
            $response["data"] = $factura;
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
                                        "RUTA_SERVICIO" => "GET::/factura/obtener_factura/ticket/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡Error en la obtención de la factura!",
                                "message" => "No se pudo obtener la información de la factura <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de la factura",
                                "message" => "No se pudo obtener la información de la factura. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        
        print_r(json_encode($response));

    }, $entidad."_get_factura_ticket");

     // ==================== GET OBETENER FACTURA CON ORDEN =====================
    $router->map( 'GET', "$entidad/factura/obtener_factura/orden/", function(){
        global $database, $INSTANCIA,  $USUARIO;

        $id_factura = $_GET["id_factura"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($id_factura, $USUARIO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$factura)
        {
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
                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTOS"
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000064 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($data)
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

            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                                [
                                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                                    "[><]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID_CLIENTE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],

                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_ORDEN_VENTA",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",

                                                    //DATOS GENERALES
                                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",                                                
                                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),
                                                    
                                                    //EMISOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                                    //RECEPTOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                                    'REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)',
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id_factura,
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000065 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL)
            {
                $codigo_error = "KBF-000005 ";
                $mensaje_error = "No se puede generar la factura, no se ha timbrado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            $orden = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.TIPO_INTENCION_PAGO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $detalle_factura["ID_ORDEN_VENTA"], 
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => 0
                                        ]
        
            );

            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$orden) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró la orden de venta especificada.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }
            
            

            $detalles = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                            [
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID(ID_VENTA_DETALLE)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",      
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO(VALOR_UNITARIO)",
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL",
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                "CANTIDAD" => Medoo\Medoo::raw("IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0)"),
                                                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                "IMPORTE" => Medoo\Medoo::raw("
                                                    (IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO) - 
                                                    (COALESCE((TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO * IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0))))
                                                "),
                                            ],
                                            [
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $orden["ID"],
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA[>]" => 0,
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0,
                                            ]
            );
        
            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            } 
            else if (count($detalles) <= 0) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontraron productos en la orden de venta especificada.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            } 
            
            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            //agregar los impuestos a cada producto
            foreach($detalles as &$detalle)
            {
                // validar que cada producto tenga sus datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos del ticket de venta.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                                                    [
                                                       "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.FACTOR",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO))), 2)"),

                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID_ORDENES_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($database->error()[2]) 
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0; 
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));
                        
                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle de la orden con clave " . $detalle["ID_VENTA_DETALLE"];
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

            $concepto_producto["CONCEPTOS"] = $detalles;
            $concepto_producto["MONEDA"] = $detalle_factura["CLAVE_MONEDA"];
            $concepto_producto["METODO_PAGO"] = $detalle_factura["METODO_PAGO"];
            $concepto_producto["FORMA_PAGO"] = $detalle_factura["FORMA_PAGO"];
            $concepto_producto["SUBTOTAL"] = round($subtotal, 2);
            $concepto_producto["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
            $concepto_producto["TOTAL"] = round($subtotal + $total_impuestos_trasladados, 2);

            $factura["PRODUCTOS_SERVICIOS"] = $concepto_producto;
            
            $factura["CONFIGURACION"] = [
                "LOGO" => $data["GRL_LOGO_DOCUMENTOS"]?? null,
                "NOMBRE_EMPRESA" => $data["GRL_NOMBRE_EMPRESA"]?? null,
            ];
            $factura["DETALLE_FACTURA"] = $detalle_factura;

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
            if ($xml === false)
            {
                $codigo_error = "XML_PARSE_ERROR";
                $mensaje_error = "Error al parsear el XML del timbrado.";
                $tipo_error = "XMLParseError";
                return false;
            }
            $namespaces = $xml->getNamespaces(true);
            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

            $fecha = (string) $xml->attributes()->Fecha;
            $sello = (string) $xml->attributes()->Sello;
            $version = (string) $xml->attributes()->Version;
            $certificado = (string) $xml->attributes()->Certificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
            $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];
            
            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];

            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;
            $factura["DETALLE_FACTURA"]["CODIGO_POSTAL_FECHA_HORA_EMISION"] = $lugar_expedicion_cfdi . " " . $fecha_timbrado;

            $factura["SELLOS_CERTIFICACION"] =[
                "CADENA_ORIGINAL_SAT" =>  "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                "SELLO_CFDI" => $sello_cfdi,
                "SELLO_SAT" => $sello_sat,
                "RFC_PROVEEDOR" => $rfc_prov_certif,
                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
            ];

            $factura["QR_CODE"] = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" . $uuid . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"] . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"] . "&tt=" . $factura["PRODUCTOS_SERVICIOS"]["TOTAL"] . "&fe=" .  substr($sello, -8);

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["title"] = "¡Factura obtenida!";
            $response["message"] = "La factura se ha obtenido correctamente.";
            $response["data"] = $factura;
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
                                        "RUTA_SERVICIO" => "GET::/factura/obtener_factura/orden/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡Error en la obtención de la factura!",
                                "message" => "No se pudo obtener la información de la factura <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de la factura",
                                "message" => "No se pudo obtener la información de la factura. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        
        print_r(json_encode($response));

    }, $entidad."_get_factura_orden");

    // ===================== OBTENER FACTURA DE COBRO MASIVO
    $router->map('GET', "$entidad/factura/obtener_factura/cobro_masivo/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $id_factura = $_GET["id_factura"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database) use ($id_factura, $USUARIO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$factura)
        {
            $data = $database->select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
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
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTOS"
                                        ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000064 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($data)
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

            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                                [
                                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                                    "[><]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID_CLIENTE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],

                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_COBRO_MASIVO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",

                                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",
                                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),

                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                                    "REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI)",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id_factura,
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0,
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000065 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL)
            {
                $codigo_error = "KBF-000005 ";
                $mensaje_error = "No se puede generar la factura, no se ha timbrado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            $cobro_masivo = $database->get("TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL",
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID",
                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_CLIENTE",
                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.MONTO_TOTAL",
                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.FORMA_DE_PAGO"
                                        ],
                                        [
                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID" => $detalle_factura["ID_COBRO_MASIVO"],
                                            "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ARCHIVADO" => 0
                                        ]

            );

            $error_info = $database->error();
            if($database->error()[2])
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$cobro_masivo)
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró el cobro masivo especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $detalles = $database->select("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                            [
                                                "[><]TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => "ID"],
                                                "[><]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "ID_INGRESO"],
                                                "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA" => "ID"],
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID(ID_VENTA_DETALLE)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA(VALOR_UNITARIO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)",
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS(CANTIDAD)",
                                                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                "DESCUENTO_PORCENTUAL" => Medoo\Medoo::raw("'0'"),
                                                "DESCUENTO_EFECTIVO" => Medoo\Medoo::raw("'0'"),
                                                "IMPORTE" => Medoo\Medoo::raw("TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS * TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA"),
                                            ],
                                            [
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => 0,
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => $cobro_masivo["ID"],
                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ARCHIVADO" => 0,
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0
                                            ]
            );

            $error_info = $database->error();
            if($database->error()[2])
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            else if(count($detalles) <= 0)
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontraron productos en el cobro masivo especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $subtotal = 0;
            $total_impuestos_trasladados = 0;

            foreach($detalles as &$detalle)
            {
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos del cobro masivo.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.FACTOR",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO))), 2)"),

                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID_ORDENES_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if($database->error()[2])
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0;
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));

                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        {
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle de producto con clave " . $detalle["ID_VENTA_DETALLE"];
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

            $concepto_producto["CONCEPTOS"] = $detalles;
            $concepto_producto["MONEDA"] = $detalle_factura["CLAVE_MONEDA"];
            $concepto_producto["METODO_PAGO"] = $detalle_factura["METODO_PAGO"];
            $concepto_producto["FORMA_PAGO"] = $detalle_factura["FORMA_PAGO"];
            $concepto_producto["SUBTOTAL"] = round($subtotal, 2);
            $concepto_producto["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
            $concepto_producto["TOTAL"] = round($subtotal + $total_impuestos_trasladados, 2);

            $factura["PRODUCTOS_SERVICIOS"] = $concepto_producto;

            $factura["CONFIGURACION"] = [
                "LOGO" => $data["GRL_LOGO_DOCUMENTOS"] ?? null,
                "NOMBRE_EMPRESA" => $data["GRL_NOMBRE_EMPRESA"] ?? null,
            ];
            $factura["DETALLE_FACTURA"] = $detalle_factura;

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
            if($xml === false)
            {
                $codigo_error = "XML_PARSE_ERROR";
                $mensaje_error = "Error al parsear el XML del timbrado.";
                $tipo_error = "XMLParseError";
                return false;
            }
            $namespaces = $xml->getNamespaces(true);
            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

            $fecha = (string) $xml->attributes()->Fecha;
            $sello = (string) $xml->attributes()->Sello;
            $version = (string) $xml->attributes()->Version;
            $certificado = (string) $xml->attributes()->Certificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
            $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];

            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];

            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;
            $factura["DETALLE_FACTURA"]["CODIGO_POSTAL_FECHA_HORA_EMISION"] = $lugar_expedicion_cfdi . " " . $fecha_timbrado;

            $factura["SELLOS_CERTIFICACION"] = [
                "CADENA_ORIGINAL_SAT" => "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                "SELLO_CFDI" => $sello_cfdi,
                "SELLO_SAT" => $sello_sat,
                "RFC_PROVEEDOR" => $rfc_prov_certif,
                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
            ];

            $factura["QR_CODE"] = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" . $uuid . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"] . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"] . "&tt=" . $factura["PRODUCTOS_SERVICIOS"]["TOTAL"] . "&fe=" . substr($sello, -8);

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["title"] = "¡Factura obtenida!";
            $response["message"] = "La factura se ha obtenido correctamente.";
            $response["data"] = $factura;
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
                                        "RUTA_SERVICIO" => "GET::/factura/obtener_factura/cobro_masivo/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡Error en la obtención de la factura!",
                                "message" => "No se pudo obtener la información de la factura <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de la factura",
                                "message" => "No se pudo obtener la información de la factura. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }

        print_r(json_encode($response));

    }, $entidad."_get_factura_cobro_masivo");

    // ===================== OBTENER FACTURA AL PUBLICO GENERAL
    $router->map( 'GET', "$entidad/factura/obtener_factura/general/", function(){
        global $database, $INSTANCIA,  $USUARIO;

        $id_factura = $_GET["id_factura"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($id_factura, $USUARIO, $INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$factura)
        {
            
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
                                                "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                                                "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTOS"
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000064 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($data)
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

            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                                [
                                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],

                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_TICKET",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",

                                                    //DATOS GENERALES
                                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",                                                
                                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),
                                                    
                                                    //EMISOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                                    //RECEPTOR
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                                    'REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)',
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id_factura,
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDF-0000065 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(empty($detalle_factura))
            {
                $codigo_error = "KBF-000005 ";
                $mensaje_error = "No se puede generar la factura, se ha encontrado la factura especificada.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL)
            {
                $codigo_error = "KBF-000005 ";
                $mensaje_error = "No se puede generar la factura, no se ha timbrado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            $tickets = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA" => $id_factura,
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0
                                        ]
            );

            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(empty($tickets))
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró la información del la factura especificada.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }
            
            $detalle_tickets = [];
            $total = 0;
            foreach($tickets as $ticket)
            {
                //obtener el detalle de los tickets y guardarlos en un arreglo
                $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                [
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_VENTA_DETALLE)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",      
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO(VALOR_UNITARIO)",                
                                                    "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                    "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                    "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL(IMPORTE)",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $ticket["ID"],
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                                ]
                );
                if ($database->error()[2]) 
                {
                    $error_info = $database->error();
                    $codigo_error = "BDS-000007 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                
                if(empty($detalles))
                {
                    $codigo_error = "KBF-000005";
                    $mensaje_error = "No se encontraron productos en el ticket de venta especificado.";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;   
                } 

                $detalle_tickets = array_merge($detalle_tickets, $detalles);
                $total += $ticket["MONTO"];
            }

            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            //agregar los impuestos a cada producto
            foreach($detalle_tickets as &$detalle)
            {
                // validar que cada producto tenga sus datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos del ticket de venta.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                                        
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),

                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($database->error()[2]) 
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0; 
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));
                        
                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle del ticket con clave " . $detalle["ID_VENTA_DETALLE"];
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

            $concepto_producto["CONCEPTOS"] = $detalle_tickets;
            $concepto_producto["MONEDA"] = $detalle_factura["CLAVE_MONEDA"];
            $concepto_producto["METODO_PAGO"] = $detalle_factura["METODO_PAGO"];
            $concepto_producto["FORMA_PAGO"] = $detalle_factura["FORMA_PAGO"];
            $concepto_producto["SUBTOTAL"] = round($subtotal, 2);
            $concepto_producto["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
            $concepto_producto["TOTAL"] = $total;

            $factura["PRODUCTOS_SERVICIOS"] = $concepto_producto;
            
            $factura["CONFIGURACION"] = [
                "LOGO" => $data["GRL_LOGO_DOCUMENTOS"]?? null,
                "NOMBRE_EMPRESA" => $data["GRL_NOMBRE_EMPRESA"]?? null,
            ];
            $factura["DETALLE_FACTURA"] = $detalle_factura;

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
            if ($xml === false)
            {
                $codigo_error = "XML_PARSE_ERROR";
                $mensaje_error = "Error al parsear el XML del timbrado.";
                $tipo_error = "XMLParseError";
                return false;
            }
            $namespaces = $xml->getNamespaces(true);
            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

            $fecha = (string) $xml->attributes()->Fecha;
            $sello = (string) $xml->attributes()->Sello;
            $version = (string) $xml->attributes()->Version;
            $certificado = (string) $xml->attributes()->Certificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
            $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];
            
            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];

            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;
            $factura["DETALLE_FACTURA"]["CODIGO_POSTAL_FECHA_HORA_EMISION"] = $lugar_expedicion_cfdi . " " . $fecha_timbrado;

            $factura["SELLOS_CERTIFICACION"] =[
                "CADENA_ORIGINAL_SAT" =>  "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                "SELLO_CFDI" => $sello_cfdi,
                "SELLO_SAT" => $sello_sat,
                "RFC_PROVEEDOR" => $rfc_prov_certif,
                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
            ];

            $factura["QR_CODE"] = "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx?id=" . $uuid . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"] . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"] . "&tt=" . $factura["PRODUCTOS_SERVICIOS"]["TOTAL"] . "&fe=" .  substr($sello, -8);

            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["title"] = "¡Factura obtenida!";
            $response["message"] = "La factura se ha obtenido correctamente.";
            $response["data"] = $factura;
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
                                        "RUTA_SERVICIO" => "GET::/factura/obtener_factura/general/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡Error en la obtención de la factura!",
                                "message" => "No se pudo obtener la información de la factura <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de la factura",
                                "message" => "No se pudo obtener la información de la factura. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        
        print_r(json_encode($response));

    }, $entidad."_get_factura_ticket_general");

    // ==================== GET OBTENER FACTURA POR ID ===================== 
    $router->map('GET', "$entidad/descargar_xml/facturas/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $factura = $_REQUEST["id"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, $factura)
        {
            if(!isset($factura) || empty(trim($factura))) 
            {
                $codigo_error = "KBF-000007";
                $mensaje_error = "No se ha proporcionado un ID de factura válida";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $data = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA", 
                                            [
                                                "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["TBL_KUBOTIX_FACTURACION_FACTURA.ID_DATOS_FACTURA" => "ID"],
                                            ], 
                                            [
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_NO_TIMBRADO(NO_TIMBRADO)",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO(TIMBRADO)",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",
                                            ], 
                                            [
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $factura,
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0,
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDF-0000070 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$data)
            {
                $codigo_error = "KBF-000008";
                $mensaje_error = "No se encontró la factura con el ID especificado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            return true;
        },true);

        if($respuesta)
        {
            $response = [
                            "response" => "success",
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
                                        "RUTA_SERVICIO" => "GET::/facturacion/factura_cliente/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡Error en la obtención de la factura!",
                                "message" => "No se pudo obtener la información de la factura <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de la factura",
                                "message" => "No se pudo obtener la información de la factura. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }

        print_r(json_encode($response));

    }, $entidad . "_get_facturacion_factura_cliente");

    // ********************************************************************************************
    // ************************************* DATOS PARA FACTURACIÓN *******************************
    // ********************************************************************************************

    // ==================== GET CATALOGO EXPORTACIÓN ===================== 
    $router->map('GET', "$entidad/get_catalogo_exportacion/", function () {
        global $database, $INSTANCIA, $USUARIO;
        
        $data = array();

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data)
        {
        
            $data = $database->select(
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_EXPORTACION",
                                        [
                                            "CLAVE",
                                            "DESCRIPCION",                                             
                                        ]                                       
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000001 | " . $error_info[1];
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
                "message"=>"Catálogo de exportación.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/get_catalogo_exportacion/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudo obtener la información de la exportación <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención del catálogo exportación",
                                "message" => "No se pudo obtener la información de la exportación. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad . "get_catalogo_exportacion");

    // ==================== GET CATALOGO MONEDAS ===================== 
    $router->map('GET', "$entidad/get_catalogo_monedas/", function () {
        global $database, $INSTANCIA, $USUARIO;
        
        $data = array();

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data)
        {
        
            $data = $database->select(
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS",
                                        [
                                            "CLAVE",
                                            "DESCRIPCION",                                             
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
            return true;
        }, true);

        if ($respuesta)
        {
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"Catálogo de monedas.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/get_catalogo_monedas/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudo obtener la información del catálogo monedas <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención del catálogo monedas",
                                "message" => "No se pudo obtener la información del catálogo monedas. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad . "get_catalogo_metodo_monedas");

    // ==================== GET CATALOGO METODO PAGO ===================== 
    $router->map('GET', "$entidad/get_catalogo_metodo_pago/", function () {
        global $database, $INSTANCIA, $USUARIO;
        
        $data = array();

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data)
        {
        
            $data = $database->select(
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO",
                                        [
                                            "CLAVE",
                                            "DESCRIPCION",                                             
                                        ],
                                        [
                                            "ARCHIVADO" => 0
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
            return true;
        }, true);

        if ($respuesta)
        {            
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"Catálogo métodos de pago.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/get_catalogo_metodo_pago/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudo obtener la información del catálogo método de pago <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención del catálogo método de pago",
                                "message" => "No se pudo obtener la información del catálogo método de pago. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad . "get_catalogo_metodo_pago");

    // ==================== GET CATALOGO EXPORTACIÓN ===================== 
    $router->map('GET', "$entidad/get_tipos_comprobante/", function () {
        global $database, $INSTANCIA, $USUARIO;
        
        $data = array();

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data)
        {
        
            $data = $database->select(
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE",
                                        [
                                            "CLAVE",
                                            "DESCRIPCION",                                             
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
            return true;
        }, true);

        if ($respuesta)
        {            
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"Tipos de comprobantes.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/get_tipos_comprobante/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudo obtener la información de los tipos de comprobante <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de los tipos de comprobante",
                                "message" => "No se pudo obtener la información de los tipos de comprobante. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad . "get_tipos_comprobante");

    // ==================== GET CATALOGO EXPORTACIÓN ===================== 
    $router->map('GET', "$entidad/get_tipo_pago/", function () {
        global $database, $INSTANCIA, $USUARIO;
        
        $data = array();
        $tipo_pago = $_REQUEST["tipo_pago"];
        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data, &$tipo_pago)
        {
            if(!$tipo_pago)
            {
                $mensaje_error = "No se recibió el tipo de pago";
                $codigo_error = "SOP0001";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            $data = $database->select(
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO",
                                        [
                                            "CLAVE",
                                            "DESCRIPCION",                                             
                                        ],
                                        [
                                            "DESCRIPCION[~]" => $tipo_pago . "%",
                                            "ARCHIVADO" => 0
                                        ]                                                                           
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-00005 | " . $error_info[1];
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
                "message"=>"Tipos de pago.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/get_tipo_pago/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudo obtener la información de los tipos de pago <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de los tipos de pago",
                                "message" => "No se pudo obtener la información de los tipos de pago. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad . "get_tipo_pago");

    // ================ GET PRODUCTOS TICKET VENTA PARA FACTURACIÓN==================
    $router->map( 'GET', "$entidad/productos_ticket_factura/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $impuestos = true;

        $id = $_REQUEST["id"];
        $data = [];

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $id, &$data, $INSTANCIA)
        {
            if (!$id) {
                $codigo_error = "SOP0002";
                $mensaje_error = "No se recibió la referencia del ticket";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            $ticket = $database->get("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.DESCRIPCION_TIPO_PAGO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID" => $id,
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0
                                        ]
            );

            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$ticket) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró el ticket de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            if(!empty($ticket["ID_FACTURA"]))
            {
                $codigo_error = "KBF-000002";
                $mensaje_error = "El ticket de venta ya ha sido facturado.";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $info_cliente = [];
            if(!empty($ticket["ID_CLIENTE"]))
            {
                //Obtener datos del cliente
                $info_cliente = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                                    [
                                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                                                        "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                        "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $ticket["ID_CLIENTE"], 
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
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
            else
            {
                $info_cliente = [
                    "ID_CLIENTE" => "",
                    "NOMBRE" => "",
                    "RFC_RECEPTOR" => "",
                    "NOMBRE_RECEPTOR" => "",
                    "CLAVE_REGIMEN_FISCAL" => "",
                    "REGIMEN_FISCAL_RECEPTOR " => "",
                    "CLAVE_USO_CFDI" => "",
                    "USO_CFDI_RECEPTOR" => "",
                    "CODIGO_POSTAL_RECEPTOR" => ""
                ];
            }

            $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                            [
                                                "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_VENTA_DETALLE)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",      
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO(VALOR_UNITARIO)",                
                                                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL(IMPORTE)",
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $id,
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                            ]
            );
        
            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            } 
            else if (count($detalles) <= 0) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontraron productos en el ticket de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            } 
            
            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            //agregar los impuestos a cada producto
            foreach($detalles as &$detalle)
            {
                // validar que cada producto tenga sus datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos del ticket de venta.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                                        
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),

                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($database->error()[2]) 
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0; 
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));
                        
                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle del ticket con clave " . $detalle["ID_VENTA_DETALLE"];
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
            // Lógica para determinar la forma de pago SAT
            $forma_pago = $ticket["TIPO_PAGO"]; // valor por defecto

            if (strtoupper($forma_pago) === "TARJETA") 
            {
                $descripcion = strtoupper($ticket["DESCRIPCION_TIPO_PAGO"]);

                if (strpos($descripcion, "CREDITO") !== false) 
                {
                    $forma_pago = "Tarjeta de crédito"; // Tarjeta de crédito
                } 
                elseif (strpos($descripcion, "DEBITO") !== false) 
                {
                    $forma_pago = "Tarjeta de débito"; // Tarjeta de débito
                }
            }

            $data["CLIENTE"] = $info_cliente;
            $data["PRODUCTOS"]["CONCEPTOS"] = $detalles;
            $data["PRODUCTOS"]["MONEDA"] = "";
            $data["PRODUCTOS"]["METODO_PAGO"] = "";
            $data["PRODUCTOS"]["FORMA_PAGO"] = $forma_pago;
            $data["PRODUCTOS"]["SUBTOTAL"] = round($subtotal, 2);
            $data["PRODUCTOS"]["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
            $data["PRODUCTOS"]["TOTAL"] = $ticket["MONTO"];

            return true;
        }, true);

        if($respuesta)
        {              
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"Productos del ticket de venta.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/productos_ticket_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡No podemos facturar los productos del ticket!",
                                "message" => "No se pudo obtener la información de los productos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "¡No podemos facturar los productos del ticket!",
                                "message" => "No se pudo obtener la información de los productos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_productos_de_ticket_factura");

    
    // ================ GET PRODUCTOS ORDENES DE VENTA PARA FACTURACIÓN==================
    $router->map( 'GET', "$entidad/productos_ordenes_factura/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $impuestos = true;

        $id_orden = $_REQUEST["id"];
        $tipo_pago_seleccionado = $_REQUEST["tipo_pago"] ?? null; 
        $data = [];

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $id_orden, &$data, $INSTANCIA)
        {
            if (!$id_orden) {
                $codigo_error = "SOP0002";
                $mensaje_error = "No se recibió la referencia de la orden";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            $ticket = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                        [
                                            "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.TIPO_INTENCION_PAGO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $id_orden,
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => 0,
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE" => "COMPLETADA"  // Completada
                                        ]
            );

            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$ticket) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró el orden de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            if(!empty($ticket["ID_FACTURA"]))
            {
                $codigo_error = "KBF-000002";
                $mensaje_error = "El orden de venta ya ha sido facturado.";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $info_cliente = [];
            if(!empty($ticket["ID_CLIENTE"]))
            {
                //Obtener datos del cliente
                $info_cliente = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                                    [
                                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                                                        "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                        "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $ticket["ID_CLIENTE"], 
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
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
            else
            {
                $info_cliente = [
                    "ID_CLIENTE" => "",
                    "NOMBRE" => "",
                    "RFC_RECEPTOR" => "",
                    "NOMBRE_RECEPTOR" => "",
                    "CLAVE_REGIMEN_FISCAL" => "",
                    "REGIMEN_FISCAL_RECEPTOR " => "",
                    "CLAVE_USO_CFDI" => "",
                    "USO_CFDI_RECEPTOR" => "",
                    "CODIGO_POSTAL_RECEPTOR" => ""
                ];
            }

            $detalles = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                            [
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID(ID_VENTA_DETALLE)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",      
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO(VALOR_UNITARIO)",
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL",
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                "CANTIDAD" => Medoo\Medoo::raw("IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0)"),
                                                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                "IMPORTE" => Medoo\Medoo::raw("
                                                    (IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO) - 
                                                    (COALESCE((TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO * IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0))))
                                                "),
                                            ],
                                            [
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $id_orden,
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA[>]" => 0,
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0,
                                            ]
            );
        
            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            } 
            else if (count($detalles) <= 0) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontraron productos en la orden de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            } 
            
            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            //agregar los impuestos a cada producto
            foreach($detalles as &$detalle)
            {
                // validar que cada producto tenga sus datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos de la orden de venta.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO",
                                                        
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.FACTOR",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO))), 2)"),

                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID_ORDENES_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($database->error()[2]) 
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0; 
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));
                        
                        $detalle["VALOR_UNITARIO"] = (floatval($detalle["VALOR_UNITARIO"]) - floatval($detalle["DESCUENTO_EFECTIVO"])) - floatval($SUM_IMPUESTO_UNITARIO);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle de la orden con clave " . $detalle["ID_VENTA_DETALLE"];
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
            
        $total_calculado = $subtotal + $total_impuestos_trasladados;

        
        $forma_pago_final = $tipo_pago_seleccionado ?? $orden["TIPO_INTENCION_PAGO"] ?? "Efectivo";

            $data["CLIENTE"] = $info_cliente;
            $data["PRODUCTOS"]["CONCEPTOS"] = $detalles;
            $data["PRODUCTOS"]["MONEDA"] = "";
            $data["PRODUCTOS"]["METODO_PAGO"] = "";
            $data["PRODUCTOS"]["FORMA_PAGO"] = $forma_pago_final;
            $data["PRODUCTOS"]["SUBTOTAL"] = round($subtotal, 2);
            $data["PRODUCTOS"]["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
            $data["PRODUCTOS"]["TOTAL"] = round($total_calculado, 2);

            return true;
        }, true);

        if($respuesta)
        {              
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"Productos de la orden de venta.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/productos_ordenes_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡No podemos facturar los productos de la orden!",
                                "message" => "No se pudo obtener la información de los productos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "¡No podemos facturar los productos de la orden!",
                                "message" => "No se pudo obtener la información de los productos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_productos_de_orden_factura");


 

    // ==================== GET EMISORES SEGUN INSTANCIA PARA FACTURACION ===================== 
    $router->map('GET', "$entidad/fiscal/emisor/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = ""; 

        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$datos_emisor)
        {
            $datos_emisor = $database->get("TBL_KUBOTIX_FACTURACION_EMISOR",
                                            [
                                                "[><]TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                                                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.NOMBRE",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_PATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_MATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RFC(RFC_EMISOR)",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RAZON_SOCIAL(NOMBRE_EMISOR)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL)",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL",

                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_CER[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_KEY[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_CER[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            ]

            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000014 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$datos_emisor)
            {
                $codigo_error = "KBF-000004";
                $mensaje_error = "No se encontró el emisor para la instancia especificada.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            if(empty($datos_emisor["RFC_EMISOR"]) || empty($datos_emisor["NOMBRE_EMISOR"]) || empty($datos_emisor["CLAVE_REGIMEN_FISCAL"]) || empty($datos_emisor["CLAVE_CODIGO_POSTAL"]))
            {
                $codigo_error = "KBF-000005";
                $mensaje_error = "Faltan datos fiscales del emisor.";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            return true;
        }, true);

        if ($respuesta)
        {           
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"Datos de emisor.",
                "data" => $datos_emisor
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
                                        "RUTA_SERVICIO" => "GET::/fiscal/emisor/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡Datos de emisor no encontrados!",
                                "message" => "No se pudo obtener la información del emisor <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de los datos del emisor",
                                "message" => "No se pudo obtener la información del emisor. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad . "get_emisor");

    // ==================== GET VERIFICAR DATOS FISCALES PARA HACER CLIENTE RECEPTOR ===================== 
    $router->map('GET', "$entidad/verificar_fiscales_cliente/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $cliente = $_REQUEST["id_cliente"];
        $data = array();

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$info_cliente)
        {
            if(!$cliente){
                $codigo_error = "SOP-000001";
                $mensaje_error = "No se recibió el id del cliente";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            $info_cliente = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                            [
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $cliente, 
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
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
            
            if(!$info_cliente)
            {
                $codigo_error = "1102";
                $mensaje_error = "El cliente no tiene datos fiscales registrados";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            if(empty($info_cliente["CLAVE_REGIMEN_FISCAL"]) || empty($info_cliente["CLAVE_USO_CFDI"]) || empty($info_cliente["CODIGO_POSTAL_RECEPTOR"]) || empty($info_cliente["RFC_RECEPTOR"]) || empty($info_cliente["NOMBRE_RECEPTOR"]))
            {
                $codigo_error = "1103";
                $mensaje_error = "Faltan datos fiscales por completar del cliente";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }
            return true;
        }, true);

        if ($respuesta)
        {            
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"El cliente tiene datos fiscales registrados y puede ser un receptor.",
                "data" => $info_cliente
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
                                        "RUTA_SERVICIO" => "GET::/verificar_fiscales_cliente/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡No podemos generar la factura!",
                                "message" => "No se pudo verificar los datos fiscales del cliente  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "¡No podemos generar la factura!",
                                "message" => "No se pudo verificar los datos fiscales del cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad . "get_verificar_fiscales_cliente");

    // ==================== GET NOMBRE DE CLIENTE CON ID TICKET DE VENTA ===================== 
    $router->map('GET', "$entidad/get_nombre_cliente/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $id_ticket = $_REQUEST["id_ticket"];
        $data = [];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";        
        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$id_ticket, &$data)
        {
            $id_cliente = $database->select(
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                            [                                                
                                                "[><]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE",                                                
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID" => $id_ticket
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
            if($id_cliente == NULL){
                $codigo_error = "1103";
                $mensaje_error = "Faltan datos fiscales por completar del cliente";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }
            else{
                $data = $id_cliente;
                return true;
            }
                        
        }, true);

        if ($respuesta)
        {
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"El cliente tiene datos fiscales registrados y puede ser un receptor.",
                "data" => $data[0]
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
                                        "RUTA_SERVICIO" => "GET::/get_nombre_cliente/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudo obtener el nombre del cliente <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de los datos del emisor",
                                "message" => "No se pudo obtener el nombre del cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad . "get_nombre_cliente");

    // =============== GET ALL CLIENTES ==================
    $router->map( 'GET', "$entidad/all_clientes/", function(){
        global $database, $INSTANCIA, $USUARIO;
        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $data = [];

        $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, $INSTANCIA, &$tipo_error, &$data)
        {
            $data = $database->select(   "TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                                [
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC",
                                                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL",
                                                    "RAZON_SOCIAL_RFC" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL, ' - ', TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC)"),
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => "0",
                                                    'ORDER' => ['RAZON_SOCIAL' => 'ASC'],
                                                    'RFC[!]' => null,
                                                    'RAZON_SOCIAL[!]' => null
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
            
            return true;
        }, true);


        if($respuesta)
        {            
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"Todos los clientes obtenidos.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/all_clientes/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudo obtener los clientes <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de los clientes",
                                "message" => "No se pudo obtener los clientes. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad."_gell_all_clientes");

    // ==================== GENERAR Y TIMBRAR XML DE FACTURA BY ID_TICKET DE VENTA =================
    $router->map('POST', "$entidad/crear_factura/", function() {
        global $database, $INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path;

        $json_data = file_get_contents('php://input');

        // Decodificar el JSON a un array asociativo
        $data_recibido = json_decode($json_data, true);

        $id_ticket = $data_recibido["ID_TICKET"];
        $id_cliente = $data_recibido["ID_CLIENTE"];
        $fiscales = $data_recibido["FISCALES"];

        $mensaje_error = "";
        $codigo_error = "";
        $tipo_error = "";
        
        $ruta_xml = $global_apiserver."/common/facturacion/plantilla_factura_basica.xml";
        $contenido_xml = file_get_contents($ruta_xml);
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path, $id_ticket, $id_cliente, $fiscales, &$mensaje_error, &$codigo_error, &$tipo_error, $contenido_xml, &$timbrado)
        {
            $certificados = obtener_efirma();
            $certificado = $certificados['data']['certificado'];
            $llave = $certificados['data']['llave'];
            $password = $certificados['data']['password'];

            if($certificados['success'] === false)
            {
                $mensaje_error = $certificados['error']['mensaje'];
                $codigo_error = $certificados['error']['codigo'];
                $tipo_error = $certificados['error']['tipo'];
                return false;
            }

            $permisos_factura = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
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
            if(count($permisos_factura) == 0)
            {
                $codigo_error = "INT-001";
                $mensaje_error = "Variables de configuración no encontradas";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }
            else
            {
                $permisos_factura = array_reduce($permisos_factura, function($variable, $variable_arreglo)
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

            if(!$permisos_factura["CNT_GRL_PERMISO_FACTURACION"])
            {
                $codigo_error = "INT-002";
                $mensaje_error = "No tienes permisos para facturar";
                return false;
            }

            //Datos del emisor
            $datos_emisor = $database->get("TBL_KUBOTIX_FACTURACION_EMISOR",
                                            [
                                                "[><]TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                                                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.NOMBRE",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_PATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_MATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RFC(RFC_EMISOR)",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RAZON_SOCIAL(NOMBRE_EMISOR)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL)",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL",

                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_CER[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_KEY[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_CER[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            ]

            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000014 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$datos_emisor)
            {
                $codigo_error = "KBF-000004";
                $mensaje_error = "No se encontró el emisor para la instancia especificada.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }
            if(empty($id_ticket))
            {
                $codigo_error = "KBF-000005";
                $mensaje_error = "No se recibió el id del ticket de venta.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $ticket = $database->get("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID" => $id_ticket,
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0
                                        ]
            );

            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$ticket) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró el ticket de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            if(!empty($ticket["ID_FACTURA"]))
            {
                $codigo_error = "KBF-000002";
                $mensaje_error = "El ticket de venta ya ha sido facturado.";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $cliente = null;
            if(!empty($ticket["ID_CLIENTE"]))
            {
                $cliente = $ticket["ID_CLIENTE"];
            }
            else
            {
                $cliente = $id_cliente;
            }
            
            //Obtener datos del cliente
            $info_cliente = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                            [
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $cliente,
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
                                            ]
            );
            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDS-000013 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                            [
                                                "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_VENTA_DETALLE)",
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PORCENTAJE_DESCUENTO",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",      
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO(VALOR_UNITARIO)",                
                                                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL(IMPORTE)",
                                            ],
                                            [
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $id_ticket,
                                                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                            ]
            );
        
            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            } 
            else if (count($detalles) <= 0) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontraron productos en el ticket de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            $subtotal = 0;
            $total_impuestos_trasladados = 0;

            $impuestos_generales = [];
            //agregar los impuestos a cada producto
            foreach($detalles as &$detalle)
            {
                // validar que cada producto tenga sus datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos del ticket de venta.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.CLAVE_IMPUESTO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($database->error()[2]) 
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $detalle["IMPUESTOS"] = $impuestos;

                    if(empty($impuestos))
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle del ticket con clave " . $detalle["ID_VENTA_DETALLE"];
                        $tipo_error = "REGLA DE NEGOCIO";
                        return false;
                    }
                    
                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0; 
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));
                        
                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle del ticket con clave " . $detalle["ID_VENTA_DETALLE"];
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

                $producto_servicio= [
                    "ClaveProdServ" => $detalle["CLAVE_PRODUCTO"],
                    "Cantidad" => $detalle["CANTIDAD"],
                    "ClaveUnidad" => $detalle["CLAVE_UNIDAD"],
                    "Unidad" => $detalle["UNIDAD"],
                    "Descripcion" => $detalle["DESCRIPCION"],
                    "ValorUnitario" => $detalle["VALOR_UNITARIO"],
                    "Importe" => number_format(floatval(($detalle["IMPORTE"])), 2, '.', ''),
                    "Descuento" => 0,
                    "ObjetoImp" => $detalle["CLAVE_IMPUESTO"],
                    "NoIdentificacion" => $detalle["NO_IDENTIFICACION"],
                ];

                $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante/cfdi:Conceptos', 'cfdi:Concepto', $producto_servicio);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }

                if(!empty($detalle["IMPUESTOS"]))
                {
                    $ruta_concepto = '/cfdi:Comprobante/cfdi:Conceptos/cfdi:Concepto[last()]';
                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto, 'cfdi:Impuestos', []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
    
                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos', 'cfdi:Traslados', []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }

                foreach($detalle["IMPUESTOS"] as $impuesto)
                {
                    $impuesto_trasladado = [];
                    if($impuesto["IMPUESTO"] == "IVA")
                    {
                        if($impuesto["FACTOR"] == "Exento")
                        {
                            $impuesto_trasladado["Base"] = number_format(floatval($detalle["IMPORTE"]), 2, '.', '');
                            $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                            $impuesto_trasladado["TipoFactor"] = $impuesto["FACTOR"];
                        }
                        else if($impuesto["FACTOR"] == "Tasa")
                        {
                            $impuesto_trasladado["Base"] = number_format(floatval($detalle["IMPORTE"]), 2, '.', '');
                            $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                            $impuesto_trasladado["TipoFactor"] = $impuesto["FACTOR"];
                            $impuesto_trasladado["TasaOCuota"] = $impuesto["TASA_CUOTA"];
                            $impuesto_trasladado["Importe"] = number_format(floatval($impuesto["IMPORTE"]), 2, '.', '');
                        }     
                    }

                    $impuestos_generales = array_merge($impuestos_generales, [$impuesto_trasladado]);

                    if($impuesto_trasladado != [])
                        {
                            $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos/cfdi:Traslados', 'cfdi:Traslado', $impuesto_trasladado);
                            if ($xml_written["response"] == "success")
                            {
                                $contenido_xml = $xml_written["XML"];
                            }
                            else
                            {
                                $codigo_error = "XML_UPDATE_ERROR";
                                $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                                $tipo_error = "XMLUpdateError";
                                return false;
                            }
                        }
                } 
            }

            $impuestos_traladados = [];
            $valid_impuesto_tasa = false;
            $total_impuestos_trasladados = 0;
            //Agrupar impuestos
            foreach($impuestos_generales as $impuesto_agrupado)
            {
                if ($impuesto_agrupado['TipoFactor'] === 'Exento') {
                    // Para el caso de "Exento", no incluimos la TasaOCuota ni Importe en la clave de agrupación
                    $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'];
                    
                    // Creamos la entrada sin TasaOCuota e Importe
                    if (!isset($impuestos_traladados[$key])) {
                        $impuestos_traladados[$key] = [
                            "Base" => 0,
                            "Impuesto" => $impuesto_agrupado['Impuesto'],
                            "TipoFactor" => $impuesto_agrupado['TipoFactor']
                        ];
                    }
            
                    // Sumamos solo la Base, ya que no hay Importe
                    $impuestos_traladados[$key]["Base"] += $impuesto_agrupado["Base"];
                    
                } 
                else if ($impuesto_agrupado['TipoFactor'] === 'Tasa')
                {
                    // Para otros casos, incluimos TasaOCuota e Importe
                    $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'] . '_' . $impuesto_agrupado['TasaOCuota'];
                    
                    if (!isset($impuestos_traladados[$key])) {
                        $impuestos_traladados[$key] = [
                            "Base" => 0,
                            "Impuesto" => $impuesto_agrupado['Impuesto'],
                            "TipoFactor" => $impuesto_agrupado['TipoFactor'],
                            "TasaOCuota" => $impuesto_agrupado['TasaOCuota'],
                            "Importe" => 0
                        ];
                    }
            
                    // Sumamos Base e Importe para los casos no exentos
                    $impuestos_traladados[$key]["Base"] += $impuesto_agrupado["Base"];
                    $impuestos_traladados[$key]["Importe"] += $impuesto_agrupado["Importe"];
                    
                    // Sumamos el importe solo si no es exento
                    $total_impuestos_trasladados += $impuesto_agrupado["Importe"];

                    $valid_impuesto_tasa = true;
                }
                
            }

            if($impuestos_traladados)
            {
                if($valid_impuesto_tasa)
                {
                    $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', ['TotalImpuestosTrasladados' => $total_impuestos_trasladados], []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }
                else
                {
                    $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', [], []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }

                $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Impuestos';
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2, 'cfdi:Traslados', []);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }

            }

            foreach($impuestos_traladados as $impuesto_traladado)
            {
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2 . '/cfdi:Traslados', 'cfdi:Traslado', $impuesto_traladado);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            $impuestos_traladados = array_values($impuestos_traladados);

            //Comprobante
            $comprobante =  [
                "Version" => "4.0",
                "Serie" => "NCAGS",
                "Folio" => "FT-".$id_ticket,
                "Fecha" => $fiscales["FECHA"],
                "FormaPago" => $fiscales["TIPO_PAGO"],
                "CondicionesDePago" => $fiscales["DESCRIPCION_METODO_PAGO"],
                "SubTotal" => number_format($subtotal, 2, '.', ''),
                "Descuento" => number_format(0, 2, '.', ''),
                "Moneda" => $fiscales["CLAVE_MONEDA"],
                "Total" => number_format($ticket["MONTO"], 2, '.', ''),
                "TipoDeComprobante" => $fiscales["EFECTO_COMPROBANTE"],
                "Exportacion" => $fiscales["EXPORTACION"],
                "MetodoPago" => $fiscales["METODO_PAGO"],
                "LugarExpedicion" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
            ];

            foreach ($comprobante as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/@'.$clave, $valor);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            //Datos del emisor
            $emisor = [
                "Rfc" => $datos_emisor["RFC_EMISOR"],
                "Nombre" => $datos_emisor["NOMBRE_EMISOR"],
                "RegimenFiscal" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],
            ];

            foreach ($emisor as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Emisor/@'.$clave, $valor);

                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            //Datos del receptor
            $receptor = [
                "Rfc" => $info_cliente["RFC_RECEPTOR"],
                "Nombre" => $info_cliente["NOMBRE_RECEPTOR"],
                "DomicilioFiscalReceptor" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
                "RegimenFiscalReceptor" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
                "UsoCFDI" => $info_cliente["CLAVE_USO_CFDI"],
            ];

            foreach ($receptor as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Receptor/@'.$clave, $valor);

                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            $xml_string = $contenido_xml;
            //Antes de timbrar, debemos asegurarnos existen timbres disponibles
            $cantidad_timbres = $database->get("TBL_KUBOTIX_FACTURACION_TIMBRES",
                                                    [
                                                        "CANTIDAD_TIMBRADOS",
                                                        "ID"
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000021 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($cantidad_timbres["CANTIDAD_TIMBRADOS"] <= 0)
            {
                $codigo_error = "1115";
                $mensaje_error = "No hay timbres disponibles para facturar";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $timbrado = timbrar_cfdi_40($xml_string, $llave, $certificado, $password);

            if(isset($timbrado["response"]) && $timbrado["response"] == "error")
            {
                $codigo_error = $timbrado["codigo_error"];
                $mensaje_error = $timbrado["mensaje_error"];
                $tipo_error = "TimbradoError";
                return false;
            }

            // Actualización de timbres disponibles
            $database->update("TBL_KUBOTIX_FACTURACION_TIMBRES",
                                [
                                    "CANTIDAD_TIMBRADOS[-]" => 1,                                                             
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000022 | " . $error_info[1];
                $mensaje_error = "Error en la actualización". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
                
            // Registro de bitácora
            $database->insert("TBL_KUBOTIX_FACTURACION_TIMBRES_BITACORA",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_TIMBRADO" => $cantidad_timbres["ID"],
                                    "TIMBRES_ANTERIORES" => $cantidad_timbres["CANTIDAD_TIMBRADOS"],
                                    "TIMBRES_NUEVOS" => $cantidad_timbres["CANTIDAD_TIMBRADOS"]-1,
                                    "TIMBRES_MOVIMIENTO" => 1,
                                    "TIPO_MOVIMIENTO" => "DESCUENTO POR FACTURA",
                                ]                                          
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000023 | " . $error_info[1];
                $mensaje_error = "Error en la inserción". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //convertir el xml del timbrado a xml
            $xml_timbrado = base64_decode($timbrado["data"]["xml"]);
            
            if($xml_timbrado == false)
            {
                $codigo_error = "XML_DECODE_ERROR";
                $mensaje_error = "Error al decodificar el XML del timbrado.";
                $tipo_error = "XMLDecodeError";
                return false;
            }

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($xml_timbrado);
            if ($xml === false)
            {
                $codigo_error = "XML_PARSE_ERROR";
                $mensaje_error = "Error al parsear el XML del timbrado.";
                $tipo_error = "XMLParseError";
                return false;
            }

            $namespaces = $xml->getNamespaces(true);
            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

            $fecha = (string) $xml->attributes()->Fecha;
            $sello = (string) $xml->attributes()->Sello;
            $version = (string) $xml->attributes()->Version;
            $certificado = (string) $xml->attributes()->Certificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
            $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];
            
            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];


            $database->insert("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA",
                                [
                                    // DATOS GENERALES
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $info_cliente["ID_CLIENTE"],
                                    "CLAVE_METODO_PAGO" => $fiscales["METODO_PAGO"],
                                    "CLAVE_FORMA_PAGO" => $fiscales["TIPO_PAGO"],
                                    "CLAVE_MONEDA" => $fiscales["CLAVE_MONEDA"],
                                    "CLAVE_TIPO_DE_COMPROBANTE" => $fiscales["EFECTO_COMPROBANTE"],
                                    
                                    // EMISOR
                                    "RAZON_SOCIAL_EMISOR" => $datos_emisor["NOMBRE_EMISOR"],
                                    "RFC_EMISOR" => $datos_emisor["RFC_EMISOR"],
                                    "CODIGO_POSTAL_EMISOR" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
                                    "CLAVE_REGIMEN_FISCAL_EMISOR" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],

                                    // RECEPTOR
                                    "RAZON_SOCIAL_CLIENTE" => $info_cliente["NOMBRE_RECEPTOR"],
                                    "RFC_RECEPTOR" => $info_cliente["RFC_RECEPTOR"],
                                    "CODIGO_POSTAL_RECEPTOR" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
                                    "CLAVE_REGIMEN_FISCAL" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
                                    "CLAVE_USO_CFDI" => $info_cliente["CLAVE_USO_CFDI"],

                                    // FACTURA
                                    "FECHA_EXPEDICION_FACTURA" => $fecha_timbrado,
                                    "LUGAR_EXPEDICION_FACTURA" => $lugar_expedicion_cfdi,

                                    // TIMBRADO
                                    "UUID" => $uuid,
                                    "CERTIFICADO_SAT" => $no_cert_sat, 
                                    "CERTIFICADO_CSD_EMISOR" => $certificado,
                                    "SELLO_DIGITAL_CFDI" => $sello_cfdi, 
                                    "SELLO_DIGITAL_SAT" => $sello_sat,
                                    
                                    // OPERACION
                                    "SUBTOTAL" => $subtotal_cfdi,
                                    "TOTAL" => $total_cfdi,

                                    //XML
                                    "ARCHIVO_XML_NO_TIMBRADO" => $xml_string,
                                    "ARCHIVO_XML_TIMBRADO" => $xml_timbrado,
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000026 | " . $error_info[1];
                $mensaje_error = "Error en la inserción de datos de factura ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_datos_factura = $database->id();
            $database->insert("TBL_KUBOTIX_FACTURACION_FACTURA",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    // "ID_TICKET" => $id_ticket,
                                    "FOLIO_FACTURA" => "FT-".$id_ticket,
                                    "ID_DATOS_FACTURA" => $id_datos_factura,
                                    "TIPO_FACTURA" => $fiscales["EFECTO_COMPROBANTE"],
                                    "TICKET_GENERAL_O_ABIERTO" => "TICKET",
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000027 | " . $error_info[1];
                $mensaje_error = "Error en la inserción de datos de factura ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_factura = $database->id();

            //Agregar el id de la factura al ticket
            $database->update("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                [
                                    "ID_FACTURA" => $id_factura,
                                ],
                                [
                                    "ID" => $id_ticket,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000028 | " . $error_info[1];
                $mensaje_error = "Error en la inserción de factura ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $timbrado["data"]["xml"] = $xml_timbrado;
            $timbrado["data"]["sello_digital_sat"] = $sello_sat;
            $timbrado["data"]["sello_digital_cfdi"] = $sello_cfdi;
            $timbrado["data"]["numero_certificado"] = $no_certificado;
            $timbrado["data"]["certificado_sat"] = $no_cert_sat;
            $timbrado["data"]["rfc_prov_certif"] = $rfc_prov_certif;
            $timbrado["data"]["fecha_timbrado"] = $fecha_timbrado;
            $timbrado["data"]["version_timbrado"] = $version;
            $timbrado["data"]["leyenda"] = $leyenda;
            $timbrado["data"]["lugarexpedicion"] = $lugar_expedicion_cfdi;
            $timbrado["data"]["total"] = $total_cfdi;
            $timbrado["data"]["rfc_emisor"] = $rfc_emisor;
            $timbrado["data"]["rfc_receptor"] = $rfc_receptor;
            $timbrado["data"]["sello"] = $sello;

            return true;
        }, true);            

        if ($respuesta)                
        {
            $response ["response"] = "success";
            $response ["title"] = "¡Factura creada!";
            $response ["message"] = $timbrado["data"]["mensaje"];
            $response ["data"] = $timbrado;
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
                                        "RUTA_SERVICIO" => "POST::/crear_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡No se puede generar la factura!",
                                "message" => $mensaje_error . "<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al generar la factura",
                                "message" => "No se cargaron todos los datos de la factura correctamente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }   
            
        }
        print_r(json_encode($response));

    }, $entidad . "_crear_factura_xml");

// ==================== GENERAR Y TIMBRAR XML DE FACTURA BY ID_ORDEN DE VENTA =================
    $router->map('POST', "$entidad/crear_factura_orden/", function() {
        global $database, $INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path;

        $json_data = file_get_contents('php://input');

        // Decodificar el JSON a un array asociativo
        $data_recibido = json_decode($json_data, true);

        $id_orden = $data_recibido["ID_ORDEN"];
        $id_cliente = $data_recibido["ID_CLIENTE"];
        $fiscales = $data_recibido["FISCALES"];

        $mensaje_error = "";
        $codigo_error = "";
        $tipo_error = "";
        
        $ruta_xml = $global_apiserver."/common/facturacion/plantilla_factura_basica.xml";
        $contenido_xml = file_get_contents($ruta_xml);
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path, $id_orden, $id_cliente, $fiscales, &$mensaje_error, &$codigo_error, &$tipo_error, $contenido_xml, &$timbrado)
        {
            $certificados = obtener_efirma();
            $certificado = $certificados['data']['certificado'];
            $llave = $certificados['data']['llave'];
            $password = $certificados['data']['password'];

            if($certificados['success'] === false)
            {
                $mensaje_error = $certificados['error']['mensaje'];
                $codigo_error = $certificados['error']['codigo'];
                $tipo_error = $certificados['error']['tipo'];
                return false;
            }

            $permisos_factura = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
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
            if(count($permisos_factura) == 0)
            {
                $codigo_error = "INT-001";
                $mensaje_error = "Variables de configuración no encontradas";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }
            else
            {
                $permisos_factura = array_reduce($permisos_factura, function($variable, $variable_arreglo)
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

            if(!$permisos_factura["CNT_GRL_PERMISO_FACTURACION"])
            {
                $codigo_error = "INT-002";
                $mensaje_error = "No tienes permisos para facturar";
                return false;
            }

            //Datos del emisor
            $datos_emisor = $database->get("TBL_KUBOTIX_FACTURACION_EMISOR",
                                            [
                                                "[><]TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                                                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.NOMBRE",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_PATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_MATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RFC(RFC_EMISOR)",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RAZON_SOCIAL(NOMBRE_EMISOR)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL)",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL",

                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_CER[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_KEY[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_CER[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            ]

            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000014 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$datos_emisor)
            {
                $codigo_error = "KBF-000004";
                $mensaje_error = "No se encontró el emisor para la instancia especificada.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }
            if(empty($id_orden))
            {
                $codigo_error = "KBF-000005";
                $mensaje_error = "No se recibió el id de la orden de venta.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $orden = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                        [
                                            "[><]TBL_KUBOTIX_ORDENES_CATALOGO_STATUS" => ["STATUS" => "ID"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.TIPO_INTENCION_PAGO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $id_orden,
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => 0,
                                            "TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE" => "COMPLETADA"  // Completada
                                        ]
            );

            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$orden) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró la orden de venta especificada.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            
            //  VALIDACIÓN DIRECTA DESDE LA TABLA DE FACTURAS
            $factura_existente = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                        [
                                            "ID",
                                            "FOLIO_FACTURA", 
                                            "STATUS"
                                        ],
                                        [
                                            "ID_ORDEN_VENTA" => $id_orden,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000013 | " . $error_info[1];
                $mensaje_error = "Error al verificar factura existente: " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            if($factura_existente)
            {
                $codigo_error = "KBF-000002";
                $mensaje_error = "La orden de venta ya ha sido facturada. Folio: " . $factura_existente["FOLIO_FACTURA"];
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }
            

            $cliente = null;
            if(!empty($orden["ID_CLIENTE"]))
            {
                $cliente = $orden["ID_CLIENTE"];
            }
            else
            {
                $cliente = $id_cliente;
            }
            
            //Obtener datos del cliente
            $info_cliente = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                            [
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                                                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $cliente,
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
                                            ]
            );
            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDS-000013 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $detalles = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                            [
                                                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID(ID_VENTA_DETALLE)",
                                                "PORCENTAJE_DESCUENTO" => Medoo\Medoo::raw("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL"),
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                "CANTIDAD" => Medoo\Medoo::raw("IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0)"),
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",      
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO(VALOR_UNITARIO)",
                                                "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                "IMPORTE_UNITARIO" => Medoo\Medoo::raw("(IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO, 0) * IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0)) - (IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO, 0) * IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0))"),
                                                "IMPORTE" => Medoo\Medoo::raw("(IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) * IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO, 0)) - (IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO, 0) * IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0))"),
                                            ],
                                            [
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $id_orden,
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA[>]" => 0,
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0,
                                            ]
            );
        
            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            } 
            else if (count($detalles) <= 0) 
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontraron productos en la orden de venta especificada.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            $subtotal = 0;
            $total_impuestos_trasladados = 0;

            $impuestos_generales = [];
            //agregar los impuestos a cada producto
            foreach($detalles as &$detalle)
            {
                // validar que cada producto tenga sus datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos de la orden de venta.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.CLAVE_IMPUESTO",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.FACTOR",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO))), 2)"),
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID_ORDENES_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($database->error()[2]) 
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $detalle["IMPUESTOS"] = $impuestos;

                    if(empty($impuestos))
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle de la orden con clave " . $detalle["ID_VENTA_DETALLE"];
                        $tipo_error = "REGLA DE NEGOCIO";
                        return false;
                    }
                    
                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0; 
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));
                        
                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle de la orden con clave " . $detalle["ID_VENTA_DETALLE"];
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

                $producto_servicio= [
                    "ClaveProdServ" => $detalle["CLAVE_PRODUCTO"],
                    "Cantidad" => $detalle["CANTIDAD"],
                    "ClaveUnidad" => $detalle["CLAVE_UNIDAD"],
                    "Unidad" => $detalle["UNIDAD"],
                    "Descripcion" => $detalle["DESCRIPCION"],
                    "ValorUnitario" => $detalle["VALOR_UNITARIO"],
                    "Importe" => number_format(floatval(($detalle["IMPORTE"])), 2, '.', ''),
                    "Descuento" => 0,
                    "ObjetoImp" => $detalle["CLAVE_IMPUESTO"],
                    "NoIdentificacion" => $detalle["NO_IDENTIFICACION"],
                ];

                $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante/cfdi:Conceptos', 'cfdi:Concepto', $producto_servicio);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }

                if(!empty($detalle["IMPUESTOS"]))
                {
                    $ruta_concepto = '/cfdi:Comprobante/cfdi:Conceptos/cfdi:Concepto[last()]';
                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto, 'cfdi:Impuestos', []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
    
                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos', 'cfdi:Traslados', []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }

                foreach($detalle["IMPUESTOS"] as $impuesto)
                {
                    $impuesto_trasladado = [];
                    if($impuesto["IMPUESTO"] == "IVA")
                    {
                        if($impuesto["FACTOR"] == "Exento")
                        {
                            $impuesto_trasladado["Base"] = number_format(floatval($detalle["IMPORTE"]), 2, '.', '');
                            $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                            $impuesto_trasladado["TipoFactor"] = $impuesto["FACTOR"];
                        }
                        else if($impuesto["FACTOR"] == "Tasa")
                        {
                            $impuesto_trasladado["Base"] = number_format(floatval($detalle["IMPORTE"]), 2, '.', '');
                            $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                            $impuesto_trasladado["TipoFactor"] = $impuesto["FACTOR"];
                            $impuesto_trasladado["TasaOCuota"] = $impuesto["TASA_CUOTA"];
                            $impuesto_trasladado["Importe"] = number_format(floatval($impuesto["IMPORTE"]), 2, '.', '');
                        }     
                    }

                    $impuestos_generales = array_merge($impuestos_generales, [$impuesto_trasladado]);

                    if($impuesto_trasladado != [])
                        {
                            $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos/cfdi:Traslados', 'cfdi:Traslado', $impuesto_trasladado);
                            if ($xml_written["response"] == "success")
                            {
                                $contenido_xml = $xml_written["XML"];
                            }
                            else
                            {
                                $codigo_error = "XML_UPDATE_ERROR";
                                $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                                $tipo_error = "XMLUpdateError";
                                return false;
                            }
                        }
                }
            }

            $impuestos_traladados = [];
            $valid_impuesto_tasa = false;
            $total_impuestos_trasladados = 0;
            //Agrupar impuestos
            foreach($impuestos_generales as $impuesto_agrupado)
            {
                if ($impuesto_agrupado['TipoFactor'] === 'Exento') {
                    // Para el caso de "Exento", no incluimos la TasaOCuota ni Importe en la clave de agrupación
                    $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'];
                    
                    // Creamos la entrada sin TasaOCuota e Importe
                    if (!isset($impuestos_traladados[$key])) {
                        $impuestos_traladados[$key] = [
                            "Base" => 0,
                            "Impuesto" => $impuesto_agrupado['Impuesto'],
                            "TipoFactor" => $impuesto_agrupado['TipoFactor']
                        ];
                    }
            
                    // Sumamos solo la Base, ya que no hay Importe
                    $impuestos_traladados[$key]["Base"] += $impuesto_agrupado["Base"];
                    
                } 
                else if ($impuesto_agrupado['TipoFactor'] === 'Tasa')
                {
                    // Para otros casos, incluimos TasaOCuota e Importe
                    $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'] . '_' . $impuesto_agrupado['TasaOCuota'];
                    
                    if (!isset($impuestos_traladados[$key])) {
                        $impuestos_traladados[$key] = [
                            "Base" => 0,
                            "Impuesto" => $impuesto_agrupado['Impuesto'],
                            "TipoFactor" => $impuesto_agrupado['TipoFactor'],
                            "TasaOCuota" => $impuesto_agrupado['TasaOCuota'],
                            "Importe" => 0
                        ];
                    }
            
                    // Sumamos Base e Importe para los casos no exentos
                    $impuestos_traladados[$key]["Base"] += $impuesto_agrupado["Base"];
                    $impuestos_traladados[$key]["Importe"] += $impuesto_agrupado["Importe"];
                    
                    // Sumamos el importe solo si no es exento
                    $total_impuestos_trasladados += $impuesto_agrupado["Importe"];

                    $valid_impuesto_tasa = true;
                }
                
            }

            if($impuestos_traladados)
            {
                if($valid_impuesto_tasa)
                {
                    $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', ['TotalImpuestosTrasladados' => $total_impuestos_trasladados], []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }
                else
                {
                    $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', [], []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }

                $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Impuestos';
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2, 'cfdi:Traslados', []);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }

            }

            foreach($impuestos_traladados as $impuesto_traladado)
            {
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2 . '/cfdi:Traslados', 'cfdi:Traslado', $impuesto_traladado);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            $impuestos_traladados = array_values($impuestos_traladados);
            $total_calculado = $subtotal + $total_impuestos_trasladados;

            //Comprobante
            $comprobante =  [
                "Version" => "4.0",
                "Serie" => "NCAGS",
                "Folio" => "FT-".$id_orden,
                "Fecha" => $fiscales["FECHA"],
                "FormaPago" => $fiscales["TIPO_PAGO"],
                "CondicionesDePago" => $fiscales["DESCRIPCION_METODO_PAGO"],
                "SubTotal" => number_format($subtotal, 2, '.', ''),
                "Descuento" => number_format(0, 2, '.', ''),
                "Moneda" => $fiscales["CLAVE_MONEDA"],
                "Total" => number_format($total_calculado, 2, '.', ''),
                "TipoDeComprobante" => $fiscales["EFECTO_COMPROBANTE"],
                "Exportacion" => $fiscales["EXPORTACION"],
                "MetodoPago" => $fiscales["METODO_PAGO"],
                "LugarExpedicion" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
            ];

            foreach ($comprobante as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/@'.$clave, $valor);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            //Datos del emisor
            $emisor = [
                "Rfc" => $datos_emisor["RFC_EMISOR"],
                "Nombre" => $datos_emisor["NOMBRE_EMISOR"],
                "RegimenFiscal" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],
            ];

            foreach ($emisor as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Emisor/@'.$clave, $valor);

                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            //Datos del receptor
            $receptor = [
                "Rfc" => $info_cliente["RFC_RECEPTOR"],
                "Nombre" => $info_cliente["NOMBRE_RECEPTOR"],
                "DomicilioFiscalReceptor" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
                "RegimenFiscalReceptor" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
                "UsoCFDI" => $info_cliente["CLAVE_USO_CFDI"],
            ];

            foreach ($receptor as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Receptor/@'.$clave, $valor);

                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            $xml_string = $contenido_xml;
            //Antes de timbrar, debemos asegurarnos existen timbres disponibles
            $cantidad_timbres = $database->get("TBL_KUBOTIX_FACTURACION_TIMBRES",
                                                    [
                                                        "CANTIDAD_TIMBRADOS",
                                                        "ID"
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000021 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($cantidad_timbres["CANTIDAD_TIMBRADOS"] <= 0)
            {
                $codigo_error = "1115";
                $mensaje_error = "No hay timbres disponibles para facturar";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $timbrado = timbrar_cfdi_40($xml_string, $llave, $certificado, $password);

            if(isset($timbrado["response"]) && $timbrado["response"] == "error")
            {
                $codigo_error = $timbrado["codigo_error"];
                $mensaje_error = $timbrado["mensaje_error"];
                $tipo_error = "TimbradoError";
                return false;
            }

            // Actualización de timbres disponibles
            $database->update("TBL_KUBOTIX_FACTURACION_TIMBRES",
                                [
                                    "CANTIDAD_TIMBRADOS[-]" => 1,                                                             
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000022 | " . $error_info[1];
                $mensaje_error = "Error en la actualización". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
                
            // Registro de bitácora
            $database->insert("TBL_KUBOTIX_FACTURACION_TIMBRES_BITACORA",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_TIMBRADO" => $cantidad_timbres["ID"],
                                    "TIMBRES_ANTERIORES" => $cantidad_timbres["CANTIDAD_TIMBRADOS"],
                                    "TIMBRES_NUEVOS" => $cantidad_timbres["CANTIDAD_TIMBRADOS"]-1,
                                    "TIMBRES_MOVIMIENTO" => 1,
                                    "TIPO_MOVIMIENTO" => "DESCUENTO POR FACTURA",
                                ]                                          
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000023 | " . $error_info[1];
                $mensaje_error = "Error en la inserción". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //convertir el xml del timbrado a xml
            $xml_timbrado = base64_decode($timbrado["data"]["xml"]);
            
            if($xml_timbrado == false)
            {
                $codigo_error = "XML_DECODE_ERROR";
                $mensaje_error = "Error al decodificar el XML del timbrado.";
                $tipo_error = "XMLDecodeError";
                return false;
            }

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($xml_timbrado);
            if ($xml === false)
            {
                $codigo_error = "XML_PARSE_ERROR";
                $mensaje_error = "Error al parsear el XML del timbrado.";
                $tipo_error = "XMLParseError";
                return false;
            }

            $namespaces = $xml->getNamespaces(true);
            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

            $fecha = (string) $xml->attributes()->Fecha;
            $sello = (string) $xml->attributes()->Sello;
            $version = (string) $xml->attributes()->Version;
            $certificado = (string) $xml->attributes()->Certificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
            $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];
            
            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];


            $database->insert("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA",
                                [
                                    // DATOS GENERALES
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $info_cliente["ID_CLIENTE"],
                                    "CLAVE_METODO_PAGO" => $fiscales["METODO_PAGO"],
                                    "CLAVE_FORMA_PAGO" => $fiscales["TIPO_PAGO"],
                                    "CLAVE_MONEDA" => $fiscales["CLAVE_MONEDA"],
                                    "CLAVE_TIPO_DE_COMPROBANTE" => $fiscales["EFECTO_COMPROBANTE"],
                                    
                                    // EMISOR
                                    "RAZON_SOCIAL_EMISOR" => $datos_emisor["NOMBRE_EMISOR"],
                                    "RFC_EMISOR" => $datos_emisor["RFC_EMISOR"],
                                    "CODIGO_POSTAL_EMISOR" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
                                    "CLAVE_REGIMEN_FISCAL_EMISOR" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],

                                    // RECEPTOR
                                    "RAZON_SOCIAL_CLIENTE" => $info_cliente["NOMBRE_RECEPTOR"],
                                    "RFC_RECEPTOR" => $info_cliente["RFC_RECEPTOR"],
                                    "CODIGO_POSTAL_RECEPTOR" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
                                    "CLAVE_REGIMEN_FISCAL" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
                                    "CLAVE_USO_CFDI" => $info_cliente["CLAVE_USO_CFDI"],

                                    // FACTURA
                                    "FECHA_EXPEDICION_FACTURA" => $fecha_timbrado,
                                    "LUGAR_EXPEDICION_FACTURA" => $lugar_expedicion_cfdi,

                                    // TIMBRADO
                                    "UUID" => $uuid,
                                    "CERTIFICADO_SAT" => $no_cert_sat, 
                                    "CERTIFICADO_CSD_EMISOR" => $certificado,
                                    "SELLO_DIGITAL_CFDI" => $sello_cfdi, 
                                    "SELLO_DIGITAL_SAT" => $sello_sat,
                                    
                                    // OPERACION
                                    "SUBTOTAL" => $subtotal_cfdi,
                                    "TOTAL" => $total_cfdi,

                                    //XML
                                    "ARCHIVO_XML_NO_TIMBRADO" => $xml_string,
                                    "ARCHIVO_XML_TIMBRADO" => $xml_timbrado,
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000026 | " . $error_info[1];
                $mensaje_error = "Error en la inserción de datos de factura ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_datos_factura = $database->id();
            $database->insert("TBL_KUBOTIX_FACTURACION_FACTURA",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ORDEN_VENTA" => $id_orden,
                                    "FOLIO_FACTURA" => "FT-".$id_orden,
                                    "ID_DATOS_FACTURA" => $id_datos_factura,
                                    "TIPO_FACTURA" => $fiscales["EFECTO_COMPROBANTE"],
                                    "TICKET_GENERAL_O_ABIERTO" => "ORDEN",
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000027 | " . $error_info[1];
                $mensaje_error = "Error en la inserción de datos de factura ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                [
                                    "FACTURADO" => 1
                                ],
                                [
                                    "ID" => $id_orden,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000028 | " . $error_info[1];
                $mensaje_error = "Error al actualizar el estado de facturado de la orden ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->update("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                [
                                    "FACTURADO" => 1
                                ],
                                [
                                    "ID_ORDEN_SALIDA" => $id_orden,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000029 | " . $error_info[1];
                $mensaje_error = "Error al actualizar el estado de facturado del detalle de la orden ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }


            $timbrado["data"]["xml"] = $xml_timbrado;
            $timbrado["data"]["sello_digital_sat"] = $sello_sat;
            $timbrado["data"]["sello_digital_cfdi"] = $sello_cfdi;
            $timbrado["data"]["numero_certificado"] = $no_certificado;
            $timbrado["data"]["certificado_sat"] = $no_cert_sat;
            $timbrado["data"]["rfc_prov_certif"] = $rfc_prov_certif;
            $timbrado["data"]["fecha_timbrado"] = $fecha_timbrado;
            $timbrado["data"]["version_timbrado"] = $version;
            $timbrado["data"]["leyenda"] = $leyenda;
            $timbrado["data"]["lugarexpedicion"] = $lugar_expedicion_cfdi;
            $timbrado["data"]["total"] = $total_cfdi;
            $timbrado["data"]["rfc_emisor"] = $rfc_emisor;
            $timbrado["data"]["rfc_receptor"] = $rfc_receptor;
            $timbrado["data"]["sello"] = $sello;

            return true;
        }, true);            

        if ($respuesta)                
        {
            $response ["response"] = "success";
            $response ["title"] = "¡Factura creada!";
            $response ["message"] = $timbrado["data"]["mensaje"];
            $response ["data"] = $timbrado;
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
                                        "RUTA_SERVICIO" => "POST::/crear_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡No se puede generar la factura!",
                                "message" => $mensaje_error . "<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al generar la factura",
                                "message" => "No se cargaron todos los datos de la factura correctamente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }   
            
        }
        print_r(json_encode($response));

    }, $entidad . "_crear_factura_orden_xml");

    
        
    // ==================== GET REGIMEN FISCAL PARA FACTURACION ===================== 
    $router->map( 'GET', "$entidad/all_regimen_fiscal/", function(){
        global $database, $INSTANCIA, $USUARIO;
        
        $data = array();

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
        {
        
            $data = $database->select(
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL",
                                        "*"                                      
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000031 | " . $error_info[1];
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
                "message"=>"Régimen fiscal.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/all_regimen_fiscal/",
                                        "UBICACION_ARCHIVO" => "kubotix-comercio.php",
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
                                "message" => "No se pudo obtener el régimen fiscal. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención del catálogo monedas",
                                "message" => "No se pudo obtener el régimen fiscal. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }    
        print_r(json_encode($response));

    }, $entidad."all_regimen_fiscal");

    // ==================== GET CFDI SEGÚN REGIMEN FISCAL PARA FACTURACION ===================== 
    $router->map( 'GET', "$entidad/get_cfdi_by_regimen/", function(){
        global $database, $INSTANCIA, $USUARIO;
        
        $data = array();
        $regimen_fiscal = $_REQUEST["regimen_fiscal"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$regimen_fiscal)
        {
            if(!$regimen_fiscal)
            {
                $mensaje_error = "No se recibió el regimen fiscal";
                $codigo_error = "SOP0007";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI",
                                            "*",
                                            Medoo\Medoo::raw("WHERE FIND_IN_SET('$regimen_fiscal', REPLACE(TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.REGIMEN_FISCAL_RECEPTOR, ' ', ''))")
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000032 | " . $error_info[1];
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
                "message"=>"CFDI.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/get_cfdi_by_regimen/",
                                        "UBICACION_ARCHIVO" => "kubotix-comercio.php",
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
                                "message" => "No se pudo obtener el CFDI. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención del catálogo monedas",
                                "message" => "No se pudo obtener el CFDI. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }        
        print_r(json_encode($response));
    },$entidad."get_cfdi_by_regimen");

    // ==================== GET CATALOGO METODO PAGO ===================== 
    $router->map('GET', "$entidad/get_datos_instancia/", function () {
        global $global_repopath,$database, $INSTANCIA, $USUARIO;
        
        $data = array();

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data)
        {
        
            $data = $database->select(
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
                                        [
                                            "VALOR"                                        
                                        ],
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "CLAVE" => [34, 36]                                        
                                        ]                           
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000034 | " . $error_info[1];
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
                "message" => "Datos de la instancia.",
                "data" => $data                 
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
                                        "RUTA_SERVICIO" => "GET::/get_datos_instancia/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudo obtener los datos de la instancia. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención del catálogo monedas",
                                "message" => "No se pudo obtener los datos de la instancia. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));

    }, $entidad . "datos_instancia");


        // ********************************************************************************************
    // *********************************** FACTURACION PUBLICO GENERAL ****************************
    // ********************************************************************************************

    // ==================== GET CATALOGO FORMAS PAGO ===================== 
    $router->map( 'GET', "$entidad/get_forma_pago/", function(){
        global $database, $INSTANCIA, $USUARIO;
        
        $data = array();

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$json_data)
        {
        
            $data = $database->select(
                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                        "TIPO_PAGO", 
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]                                    
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000035 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $data = array_unique($data);        
            $json_data = [];
            foreach ($data as $tipo_pago) {
                $json_data[] = [
                    "TIPO_PAGO" => $tipo_pago
                ];
            }    
            return true;
        }, true);
        if ($respuesta)
        {
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "data" => $json_data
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
                                        "RUTA_SERVICIO" => "GET::/get_forma_pago/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudo obtener el catálogo de formas de pago. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención del catálogo monedas",
                                "message" => "No se pudo obtener el catálogo de formas de pago. <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }    
        print_r(json_encode($response));

    }, $entidad."all_forma_pago");

    // =============== GET VENTAS SIN FACTURAR ==================          
    $router->map( 'GET', "$entidad/bitacora/ventas_sin_facturar/", function(){
        global $database, $INSTANCIA, $USUARIO;

        //Lectura de parámetros de filtrado
        $cliente = $_REQUEST["cliente"];
        $almacen = $_REQUEST["almacen"];
        $fecha_incial = $_REQUEST["fecha_inicial"];
        $fecha_final = $_REQUEST["fecha_final"];
        $forma_pago = $_REQUEST["forma_pago"];

        //Lectura de parámetros de límites de paginación (tablas)
        $pagina = $_REQUEST["pagina"];
        $registros_pagina = $_REQUEST["registros_pagina"];

        $mensaje_error = "";
        $codigo_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$ordenes_salida, $cliente, $forma_pago, $almacen, $fecha_incial, $fecha_final, $pagina, $registros_pagina, &$num_ordenes)
        {
            //Implementación dinámica de condiciones de la consulta
            $where = [
                "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => "0",
                "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA" => null,
                "ORDER" => [ "ID" => "DESC"]
            ];

            if ($cliente != 'null' && $cliente != '') {
                $where["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID"] = $cliente;
            }
            if ($forma_pago != 'null' && $forma_pago != '') {
                $where["TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO"] = $forma_pago;
            }
            if ($almacen != 'null' && $almacen != '') {
                $where["TBL_KUBOTIX_INVENTARIO_ALMACENES.ID"] = $almacen;
            }
            if ($fecha_incial != 'null' && $fecha_incial != "") {
                $where["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[>=]"] = $fecha_incial." 00:00:00";
            }
            if ($fecha_final != 'null' && $fecha_final != "" ) {
                $where["TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA_CREACION[<=]"] = $fecha_final." 23:59:59";
            }
            if ($pagina != 'null' && $registros_pagina != 'null' ) {
                $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
            }

            $ordenes_salida = $database->select(   "TBL_KUBOTIX_POS_VENTAS_TICKETS", 
                                                    [
                                                        "[><]TBL_KUBOTIX_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                        "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                        "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]                                          
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.FOLIO_VOUCHER",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.HORA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO_PROPINA",
                                                        "TBL_KUBOTIX_INVENTARIO_ALMACENES.NOMBRE_ALMACEN(ALMACEN)",
                                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE(CLIENTE)",  
                                                        "TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO)"                                                
                                                    ],
                                                    $where
            );
            if ($database->error()[2]) 
            {
                $error_info = $database->error();
                $codigo_error = "BDS-000038 | " . $error_info[1];
                $mensaje_error = "Error en la consulta de ordenes de tickets de venta sin facturar" . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        
            $num_ordenes = count($ordenes_salida); //Obtener total de registros (usado en paginaciones)

            return true;
        }, true);

        if($respuesta)
        {
            $response["response"] = "success";
            $response["data"] = $ordenes_salida;              
            $response["NUM_ORDENES"] = $num_ordenes;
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
                                        "RUTA_SERVICIO" => "GET::/bitacora/ventas_sin_facturar/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "message" => "No se pudieron obtener las ventas sin facturar. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "¡Datos no encontrados!",
                                "message" => "No se pudieron obtener las ventas sin facturar. <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }

        }
        
        print_r(json_encode($response));

    }, $entidad."_bitacora_ventas_sin_facturar");

    // ================ GET PRODUCTOS DE MULTIPLES TICKETS DE  VENTA PARA FACTURACIÓN==================
    $router->map( 'POST', "$entidad/productos_multiples_tickets/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $impuestos = true;

        $data_ticket = file_get_contents('php://input');
        $data_ticket = json_decode($data_ticket, true);
        $data = [];

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $data_ticket, &$data) 
        {

            $ids_tickets = $data_ticket["TICKETS"];
            $id_almacen = $data_ticket["ALMACEN"];
            $forma_pago = $data_ticket["FORMA_PAGO"];

            if (empty($ids_tickets) || empty($id_almacen) || empty($forma_pago)) 
            {
                $codigo_error = "SOP0002";
                $mensaje_error = "No se recibió las referencia del ticket";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            $info_cliente = [
                "NOMBRE" => "Público en general",
                "RFC_RECEPTOR" => "XAXX010101000",
                "NOMBRE_RECEPTOR" => "Público en general",
                "CLAVE_REGIMEN_FISCAL" => "616",
                "REGIMEN_FISCAL_RECEPTOR" => "Sin obligaciones fiscales",
                "CLAVE_USO_CFDI" => "S01",
                "USO_CFDI_RECEPTOR" => "Sin efectos fiscales",
                "CODIGO_POSTAL_RECEPTOR" => "",
            ];

            //Validar que los tickets no estén facturados y que existan
            $tickets = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKETS", 
                                            [
                                                "ID",
                                                "ID_ALMACEN",
                                                "ID_FACTURA",
                                                "TIPO_PAGO",
                                                "SUBTOTAL",
                                                "MONTO"
                                            ], 
                                            [
                                                "ID" => $ids_tickets,
                                                "ARCHIVADO" => 0,
                                                "ORDER" => ["ID" => "DESC"]
                                            ]
            );

            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(empty($tickets))
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró el tickets de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            $detalle_tickets = [];
            $total = 0;
            foreach($tickets as $ticket)
            {
                if(!empty($ticket["ID_FACTURA"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "Existen tickets de venta que ya han sido facturados.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }
                //Validar que los tickets pertenezcan al mismo almacen
                if($ticket["ID_ALMACEN"] != $id_almacen)
                {
                    $codigo_error = "KBF-000003";
                    $mensaje_error = "Los tickets de venta no pertenecen al mismo almacén.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                //Validar que los tickets pertenezcan al mismo tipo de pago
                if($ticket["TIPO_PAGO"] != $forma_pago)
                {
                    $codigo_error = "KBF-000004";
                    $mensaje_error = "Los tickets de venta no pertenecen al mismo tipo de pago.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                //obtener el detalle de los tickets y guardarlos en un arreglo
                $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                [
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_VENTA_DETALLE)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",      
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO(VALOR_UNITARIO)",                
                                                    "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                    "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                    "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL(IMPORTE)",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $ticket["ID"],
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                                ]
                );
                if ($database->error()[2]) 
                {
                    $error_info = $database->error();
                    $codigo_error = "BDS-000007 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                } 
                else if (empty($detalles))
                {
                    $codigo_error = "KBF-000005";
                    $mensaje_error = "No se encontraron productos en el ticket de venta especificado.";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;   
                } 

                $detalle_tickets = array_merge($detalle_tickets, $detalles);
                $total += $ticket["MONTO"];
            }

            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            //agregar los impuestos a cada producto
            foreach($detalle_tickets as &$detalle)
            {
                // validar que cada producto tenga sus datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos del ticket de venta.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                                        
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),

                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($database->error()[2]) 
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0; 
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));
                        
                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle del ticket con clave " . $detalle["ID_VENTA_DETALLE"];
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

            $data["CLIENTE"] = $info_cliente;
            $data["PRODUCTOS"]["CONCEPTOS"] = $detalle_tickets;
            $data["PRODUCTOS"]["MONEDA"] = "";
            $data["PRODUCTOS"]["METODO_PAGO"] = "";
            $data["PRODUCTOS"]["FORMA_PAGO"] = $ticket["TIPO_PAGO"];
            $data["PRODUCTOS"]["SUBTOTAL"] = round($subtotal, 2);
            $data["PRODUCTOS"]["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
            $data["PRODUCTOS"]["TOTAL"] = round($total, 2);
            return true;
        }, true);

        if($respuesta)
        {              
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"Productos del ticket de venta.",
                "data" => $data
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
                                        "RUTA_SERVICIO" => "GET::/productos_multiples_tickets/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡No podemos facturar los productos del ticket!",
                                "message" => "No se pudo obtener la información de los productos <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "¡No podemos facturar los productos del ticket!",
                                "message" => "No se pudo obtener la información de los productos. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_productos_de_multiples_tickets");

    // ============================= GENERAR Y TIMBRAR XML DE FACTURA AL PÚBLICO EN GENERAL ===================================================
    $router->map('POST', "$entidad/crear_factura_general/", function() {
        global $database, $INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path;
        $json_data = file_get_contents('php://input');

        // Decodificar el JSON a un array asociativo
        $data_recibido = json_decode($json_data, true);

        $id_tickets = $data_recibido["ID_TICKETS"];
        $fiscales = $data_recibido["FISCALES"];

        $mensaje_error = "";
        $codigo_error = "";
        $tipo_error = "";
        
        $ruta_xml = $global_apiserver."/common/facturacion/plantilla_factura_basica.xml";
        $contenido_xml = file_get_contents($ruta_xml);
        
        $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path, $id_tickets, $fiscales, &$mensaje_error, &$codigo_error, &$tipo_error, $contenido_xml, &$timbrado)
        {
            $certificados = obtener_efirma();
            $certificado = $certificados['data']['certificado'];
            $llave = $certificados['data']['llave'];
            $password = $certificados['data']['password'];

            if($certificados['success'] === false)
            {
                $mensaje_error = $certificados['error']['mensaje'];
                $codigo_error = $certificados['error']['codigo'];
                $tipo_error = $certificados['error']['tipo'];
                return false;
            }

            $permisos_factura = $database -> select("TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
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
            if(count($permisos_factura) == 0)
            {
                $codigo_error = "INT-001";
                $mensaje_error = "Variables de configuración no encontradas";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }
            else
            {
                $permisos_factura = array_reduce($permisos_factura, function($variable, $variable_arreglo)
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

            if(!$permisos_factura["CNT_GRL_PERMISO_FACTURACION"])
            {
                $codigo_error = "INT-002";
                $mensaje_error = "No tienes permisos para facturar";
                return false;
            }

            //Datos del emisor
            $datos_emisor = $database->get("TBL_KUBOTIX_FACTURACION_EMISOR",
                                            [
                                                "[><]TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                                                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.NOMBRE",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_PATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.APELLIDO_MATERNO",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RFC(RFC_EMISOR)",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.RAZON_SOCIAL(NOMBRE_EMISOR)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL)",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL",

                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_CER[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_KEY[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_CER[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO[!]" => "",
                                                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            ]

            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-000014 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$datos_emisor)
            {
                $codigo_error = "KBF-000004";
                $mensaje_error = "No se encontró el emisor para la instancia especificada.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }
            if(empty($id_tickets))
            {
                $codigo_error = "KBF-000005";
                $mensaje_error = "No se recibió el id del ticket de venta.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $tickets = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_ALMACEN",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO"
                                        ], 
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID" => $id_tickets,
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0
                                        ]
            );

            $error_info = $database->error();
            if ($database->error()[2]) 
            {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(empty($tickets))
            {
                $codigo_error = "KBF-000006";
                $mensaje_error = "No se encontró el ticket de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            $detalle_tickets = [];
            $total = 0;
            foreach($tickets as $ticket)
            {
                if(!empty($ticket["ID_FACTURA"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "Existen tickets de venta que ya han sido facturados.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }
                //Validar que los tickets pertenezcan al mismo almacen
                if($ticket["ID_ALMACEN"] != $fiscales["ALMACEN"])
                {
                    $codigo_error = "KBF-000003";
                    $mensaje_error = "Los tickets de venta no pertenecen al mismo almacén.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }
                //Validar que los tickets pertenezcan al mismo tipo de pago
                if($ticket["TIPO_PAGO"] != $fiscales["FORMA_PAGO"])
                {
                    $codigo_error = "KBF-000004";
                    $mensaje_error = "Los tickets de venta no pertenecen al mismo tipo de pago.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                //obtener el detalle de los tickets y guardarlos en un arreglo
                $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                                [
                                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_VENTA_DETALLE)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",      
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO(VALOR_UNITARIO)",                
                                                    "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                    "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                    "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL(IMPORTE)",
                                                ],
                                                [
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $ticket["ID"],
                                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                                ]
                );
                if ($database->error()[2]) 
                {
                    $error_info = $database->error();
                    $codigo_error = "BDS-000007 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                
                if(empty($detalles))
                {
                    $codigo_error = "KBF-000005";
                    $mensaje_error = "No se encontraron productos en el ticket de venta especificado.";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;   
                } 

                $detalle_tickets = array_merge($detalle_tickets, $detalles);
                $total += $ticket["MONTO"];
            }

            $subtotal = 0;
            $total_impuestos_trasladados = 0;

            $impuestos_generales = [];
            //agregar los impuestos a cada producto
            foreach($detalle_tickets as &$detalle)
            {
                // validar que cada producto tenga sus datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos del ticket de venta.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.CLAVE_IMPUESTO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),
                                                    ],
                                                    [
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                                                    ]
                    );

                    $error_info = $database->error();
                    if ($database->error()[2]) 
                    {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    $detalle["IMPUESTOS"] = $impuestos;

                    if(empty($impuestos))
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle del ticket con clave " . $detalle["ID_VENTA_DETALLE"];
                        $tipo_error = "REGLA DE NEGOCIO";
                        return false;
                    }
                    
                    if($impuestos)
                    {
                        $SUM_IMPUESTO = 0; 
                        $SUM_IMPUESTO_UNITARIO = 0;
                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));

                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                            return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                        }, $impuestos));
                        
                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                        $detalle["IMPUESTOS"] = $impuestos;

                        $subtotal += floatval($detalle["IMPORTE"]);
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto)
                        { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else
                    {
                        $codigo_error = "KBF-000003";
                        $mensaje_error = "No se encontraron impuestos para el detalle del ticket con clave " . $detalle["ID_VENTA_DETALLE"];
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

                $producto_servicio= [
                    "ClaveProdServ" => $detalle["CLAVE_PRODUCTO"],
                    "Cantidad" => $detalle["CANTIDAD"],
                    "ClaveUnidad" => $detalle["CLAVE_UNIDAD"],
                    "Unidad" => $detalle["UNIDAD"],
                    "Descripcion" => $detalle["DESCRIPCION"],
                    "ValorUnitario" => $detalle["VALOR_UNITARIO"],
                    "Importe" => number_format(floatval(($detalle["IMPORTE"])), 2, '.', ''),
                    "Descuento" => 0,
                    "ObjetoImp" => $detalle["CLAVE_IMPUESTO"],
                    "NoIdentificacion" => $detalle["NO_IDENTIFICACION"],
                ];

                $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante/cfdi:Conceptos', 'cfdi:Concepto', $producto_servicio);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }

                if(!empty($detalle["IMPUESTOS"]))
                {
                    $ruta_concepto = '/cfdi:Comprobante/cfdi:Conceptos/cfdi:Concepto[last()]';
                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto, 'cfdi:Impuestos', []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
    
                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos', 'cfdi:Traslados', []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }

                foreach($detalle["IMPUESTOS"] as $impuesto)
                {
                    $impuesto_trasladado = [];
                    if($impuesto["IMPUESTO"] == "IVA")
                    {
                        if($impuesto["FACTOR"] == "Exento")
                        {
                            $impuesto_trasladado["Base"] = number_format(floatval($detalle["IMPORTE"]), 2, '.', '');
                            $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                            $impuesto_trasladado["TipoFactor"] = $impuesto["FACTOR"];
                        }
                        else if($impuesto["FACTOR"] == "Tasa")
                        {
                            $impuesto_trasladado["Base"] = number_format(floatval($detalle["IMPORTE"]), 2, '.', '');
                            $impuesto_trasladado["Impuesto"] = $impuesto["CLAVE_IMPUESTO"];
                            $impuesto_trasladado["TipoFactor"] = $impuesto["FACTOR"];
                            $impuesto_trasladado["TasaOCuota"] = $impuesto["TASA_CUOTA"];
                            $impuesto_trasladado["Importe"] = number_format(floatval($impuesto["IMPORTE"]), 2, '.', '');
                        }     
                    }

                    $impuestos_generales = array_merge($impuestos_generales, [$impuesto_trasladado]);

                    if($impuesto_trasladado != [])
                        {
                            $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos/cfdi:Traslados', 'cfdi:Traslado', $impuesto_trasladado);
                            if ($xml_written["response"] == "success")
                            {
                                $contenido_xml = $xml_written["XML"];
                            }
                            else
                            {
                                $codigo_error = "XML_UPDATE_ERROR";
                                $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                                $tipo_error = "XMLUpdateError";
                                return false;
                            }
                        }
                } 
            }

            $impuestos_traladados = [];
            $valid_impuesto_tasa = false;
            $total_impuestos_trasladados = 0;
            //Agrupar impuestos
            foreach($impuestos_generales as $impuesto_agrupado)
            {
                if ($impuesto_agrupado['TipoFactor'] === 'Exento') {
                    // Para el caso de "Exento", no incluimos la TasaOCuota ni Importe en la clave de agrupación
                    $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'];
                    
                    // Creamos la entrada sin TasaOCuota e Importe
                    if (!isset($impuestos_traladados[$key])) {
                        $impuestos_traladados[$key] = [
                            "Base" => 0,
                            "Impuesto" => $impuesto_agrupado['Impuesto'],
                            "TipoFactor" => $impuesto_agrupado['TipoFactor']
                        ];
                    }
            
                    // Sumamos solo la Base, ya que no hay Importe
                    $impuestos_traladados[$key]["Base"] += $impuesto_agrupado["Base"];
                    
                } 
                else if ($impuesto_agrupado['TipoFactor'] === 'Tasa')
                {
                    // Para otros casos, incluimos TasaOCuota e Importe
                    $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'] . '_' . $impuesto_agrupado['TasaOCuota'];
                    
                    if (!isset($impuestos_traladados[$key])) {
                        $impuestos_traladados[$key] = [
                            "Base" => 0,
                            "Impuesto" => $impuesto_agrupado['Impuesto'],
                            "TipoFactor" => $impuesto_agrupado['TipoFactor'],
                            "TasaOCuota" => $impuesto_agrupado['TasaOCuota'],
                            "Importe" => 0
                        ];
                    }
            
                    // Sumamos Base e Importe para los casos no exentos
                    $impuestos_traladados[$key]["Base"] += $impuesto_agrupado["Base"];
                    $impuestos_traladados[$key]["Importe"] += $impuesto_agrupado["Importe"];
                    
                    // Sumamos el importe solo si no es exento
                    $total_impuestos_trasladados += $impuesto_agrupado["Importe"];

                    $valid_impuesto_tasa = true;
                }
            }

            if($impuestos_traladados)
            {
                if($valid_impuesto_tasa)
                {
                    $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', ['TotalImpuestosTrasladados' => $total_impuestos_trasladados], []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }
                else
                {
                    $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', [], []);
                    if ($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }

                $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Impuestos';
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2, 'cfdi:Traslados', []);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }

            }

            foreach($impuestos_traladados as $impuesto_traladado)
            {
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2 . '/cfdi:Traslados', 'cfdi:Traslado', $impuesto_traladado);
                if ($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            $impuestos_traladados = array_values($impuestos_traladados);
            //Generar folio consecutivo para la factura al público en general

             $folio_consecutivo = $database -> get(   "TBL_KUBOTIX_FACTURACION_FOLIOS_PUBLICO_GENERAL",
                                                [
                                                    "CONSECUTIVO" => Medoo\Medoo::raw("LPAD(CONSECUTIVO, 9, '0')")
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000007 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$folio_consecutivo)
            {
                $codigo_error = "BDC-000075 | " . $error_info[1];
                $mensaje_error = "Error al generar un folio consecutivo, no existe número de seguimiento";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $folio_factura = "FPG-".$folio_consecutivo["CONSECUTIVO"];

            $cantidad_actualizada = $database -> update( "TBL_KUBOTIX_FACTURACION_FOLIOS_PUBLICO_GENERAL",
                                                [
                                                    "CONSECUTIVO[+]" => 1
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000007 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            if ($cantidad_actualizada == 0)
            {
                $codigo_error = "BDC-0000076 | " . $error_info[1];
                $mensaje_error = "No se pudo realizar el guardado del consecutivo";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            //Comprobante
            $comprobante =  [
                "Version" => "4.0",
                "Serie" => "NCAGS",
                "Folio" => $folio_factura,
                "Fecha" => $fiscales["FECHA"],
                "FormaPago" => $fiscales["TIPO_PAGO"],
                "CondicionesDePago" => $fiscales["DESCRIPCION_METODO_PAGO"],
                "SubTotal" => number_format($subtotal, 2, '.', ''),
                "Descuento" => number_format(0, 2, '.', ''),
                "Moneda" => $fiscales["CLAVE_MONEDA"],
                "Total" => number_format($total, 2, '.', ''),
                "TipoDeComprobante" => $fiscales["EFECTO_COMPROBANTE"],
                "Exportacion" => $fiscales["EXPORTACION"],
                "MetodoPago" => $fiscales["METODO_PAGO"],
                "LugarExpedicion" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
            ];

            foreach ($comprobante as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/@'.$clave, $valor);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            //Datos del emisor
            $emisor = [
                "Rfc" => $datos_emisor["RFC_EMISOR"],
                "Nombre" => $datos_emisor["NOMBRE_EMISOR"],
                "RegimenFiscal" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],
            ];

            foreach ($emisor as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Emisor/@'.$clave, $valor);

                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            $info_cliente = [
                "NOMBRE" => "Público en general",
                "RFC_RECEPTOR" => "XAXX010101000",
                "NOMBRE_RECEPTOR" => "Público en general",
                "CLAVE_REGIMEN_FISCAL" => "616",
                "REGIMEN_FISCAL_RECEPTOR" => "Sin obligaciones fiscales",
                "CLAVE_USO_CFDI" => "S01",
                "USO_CFDI_RECEPTOR" => "Sin efectos fiscales",
                "CODIGO_POSTAL_RECEPTOR" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
            ];

            //Datos del receptor
            $receptor = [
                "Rfc" => $info_cliente["RFC_RECEPTOR"],
                "Nombre" => $info_cliente["NOMBRE"],
                "DomicilioFiscalReceptor" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
                "RegimenFiscalReceptor" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
                "UsoCFDI" => $info_cliente["CLAVE_USO_CFDI"],
            ];

            foreach ($receptor as $clave => $valor)
            {
                $xml_written = cambiar_variable_xml($contenido_xml, '/cfdi:Comprobante/cfdi:Receptor/@'.$clave, $valor);

                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el dato $clave.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            $xml_string = $contenido_xml;

            //Antes de timbrar, debemos asegurarnos existen timbres disponibles
            $cantidad_timbres = $database->get("TBL_KUBOTIX_FACTURACION_TIMBRES",
                                                    [
                                                        "CANTIDAD_TIMBRADOS",
                                                        "ID"
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000021 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($cantidad_timbres["CANTIDAD_TIMBRADOS"] <= 0)
            {
                $codigo_error = "1115";
                $mensaje_error = "No hay timbres disponibles para facturar";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $timbrado = timbrar_cfdi_40($xml_string, $llave, $certificado, $password);

            if(isset($timbrado["response"]) && $timbrado["response"] == "error")
            {
                $codigo_error = $timbrado["codigo_error"];
                $mensaje_error = $timbrado["mensaje_error"];
                $tipo_error = "TimbradoError";
                return false;
            }

            // Actualización de timbres disponibles
            $database->update("TBL_KUBOTIX_FACTURACION_TIMBRES",
                                [
                                    "CANTIDAD_TIMBRADOS[-]" => 1,                                                             
                                ],
                                [
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000022 | " . $error_info[1];
                $mensaje_error = "Error en la actualización". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
                
            // Registro de bitácora
            $database->insert("TBL_KUBOTIX_FACTURACION_TIMBRES_BITACORA",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_TIMBRADO" => $cantidad_timbres["ID"],
                                    "TIMBRES_ANTERIORES" => $cantidad_timbres["CANTIDAD_TIMBRADOS"],
                                    "TIMBRES_NUEVOS" => $cantidad_timbres["CANTIDAD_TIMBRADOS"]-1,
                                    "TIMBRES_MOVIMIENTO" => 1,
                                    "TIPO_MOVIMIENTO" => "DESCUENTO POR FACTURA",
                                ]                                          
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000023 | " . $error_info[1];
                $mensaje_error = "Error en la inserción". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //convertir el xml del timbrado a xml
            $xml_timbrado = base64_decode($timbrado["data"]["xml"]);
            
            if($xml_timbrado == false)
            {
                $codigo_error = "XML_DECODE_ERROR";
                $mensaje_error = "Error al decodificar el XML del timbrado.";
                $tipo_error = "XMLDecodeError";
                return false;
            }

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($xml_timbrado);
            if ($xml === false)
            {
                $codigo_error = "XML_PARSE_ERROR";
                $mensaje_error = "Error al parsear el XML del timbrado.";
                $tipo_error = "XMLParseError";
                return false;
            }

            $namespaces = $xml->getNamespaces(true);
            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

            $fecha = (string) $xml->attributes()->Fecha;
            $sello = (string) $xml->attributes()->Sello;
            $version = (string) $xml->attributes()->Version;
            $certificado = (string) $xml->attributes()->Certificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $rfc_emisor = (string) $xml->xpath('//cfdi:Emisor/@Rfc')[0];
            $rfc_receptor = (string) $xml->xpath('//cfdi:Receptor/@Rfc')[0];
            
            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];


            $database->insert("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA",
                                [
                                    // DATOS GENERALES
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $info_cliente["ID_CLIENTE"],
                                    "CLAVE_METODO_PAGO" => $fiscales["METODO_PAGO"],
                                    "CLAVE_FORMA_PAGO" => $fiscales["TIPO_PAGO"],
                                    "CLAVE_MONEDA" => $fiscales["CLAVE_MONEDA"],
                                    "CLAVE_TIPO_DE_COMPROBANTE" => $fiscales["EFECTO_COMPROBANTE"],
                                    
                                    // EMISOR
                                    "RAZON_SOCIAL_EMISOR" => $datos_emisor["NOMBRE_EMISOR"],
                                    "RFC_EMISOR" => $datos_emisor["RFC_EMISOR"],
                                    "CODIGO_POSTAL_EMISOR" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
                                    "CLAVE_REGIMEN_FISCAL_EMISOR" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],

                                    // RECEPTOR
                                    "RAZON_SOCIAL_CLIENTE" => $info_cliente["NOMBRE_RECEPTOR"],
                                    "RFC_RECEPTOR" => $info_cliente["RFC_RECEPTOR"],
                                    "CODIGO_POSTAL_RECEPTOR" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
                                    "CLAVE_REGIMEN_FISCAL" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
                                    "CLAVE_USO_CFDI" => $info_cliente["CLAVE_USO_CFDI"],

                                    // FACTURA
                                    "FECHA_EXPEDICION_FACTURA" => $fecha_timbrado,
                                    "LUGAR_EXPEDICION_FACTURA" => $lugar_expedicion_cfdi,

                                    // TIMBRADO
                                    "UUID" => $uuid,
                                    "CERTIFICADO_SAT" => $no_cert_sat, 
                                    "CERTIFICADO_CSD_EMISOR" => $certificado,
                                    "SELLO_DIGITAL_CFDI" => $sello_cfdi, 
                                    "SELLO_DIGITAL_SAT" => $sello_sat,
                                    
                                    // OPERACION
                                    "SUBTOTAL" => $subtotal_cfdi,
                                    "TOTAL" => $total_cfdi,

                                    //XML
                                    "ARCHIVO_XML_NO_TIMBRADO" => $xml_string,
                                    "ARCHIVO_XML_TIMBRADO" => $xml_timbrado,
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000026 | " . $error_info[1];
                $mensaje_error = "Error en la inserción de datos de factura ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_datos_factura = $database->id();
            $database->insert("TBL_KUBOTIX_FACTURACION_FACTURA",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    // "ID_TICKET" => $id_ticket,
                                    "FOLIO_FACTURA" => $folio_factura,
                                    "ID_DATOS_FACTURA" => $id_datos_factura,
                                    "TIPO_FACTURA" => $fiscales["EFECTO_COMPROBANTE"],
                                    "TICKET_GENERAL_O_ABIERTO" => "GENERAL",
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000027 | " . $error_info[1];
                $mensaje_error = "Error en la inserción de datos de factura ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_factura = $database->id();

            //Agregar el id de la factura al ticket
            $database->update("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                [
                                    "ID_FACTURA" => $id_factura,
                                ],
                                [
                                    "ID" => $id_tickets,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000028 | " . $error_info[1];
                $mensaje_error = "Error en la inserción de factura ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $timbrado["data"]["xml"] = $xml_timbrado;
            $timbrado["data"]["sello_digital_sat"] = $sello_sat;
            $timbrado["data"]["sello_digital_cfdi"] = $sello_cfdi;
            $timbrado["data"]["numero_certificado"] = $no_certificado;
            $timbrado["data"]["certificado_sat"] = $no_cert_sat;
            $timbrado["data"]["rfc_prov_certif"] = $rfc_prov_certif;
            $timbrado["data"]["fecha_timbrado"] = $fecha_timbrado;
            $timbrado["data"]["version_timbrado"] = $version;
            $timbrado["data"]["leyenda"] = $leyenda;
            $timbrado["data"]["lugarexpedicion"] = $lugar_expedicion_cfdi;
            $timbrado["data"]["total"] = $total_cfdi;
            $timbrado["data"]["rfc_emisor"] = $rfc_emisor;
            $timbrado["data"]["rfc_receptor"] = $rfc_receptor;
            $timbrado["data"]["sello"] = $sello;

            return true;
        }, true);   

        if ($respuesta)                
        {
            $response ["response"] = "success";
            $response ["title"] = "¡Factura creada!";
            $response ["message"] = $timbrado["data"]["mensaje"];
            $response ["data"] = $timbrado;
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
                                        "RUTA_SERVICIO" => "POST::/crear_factura_general/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡No se puede generar la factura!",
                                "message" => $mensaje_error . "<br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al generar la factura",
                                "message" => "No se cargaron todos los datos de la factura correctamente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }   
            
        }

        print_r(json_encode($response));
    }, $entidad . "_crear_factura_general_xml");


    // ********************************************************************************************
    // *********************************** CANCELAR FACTURA ***************************************
    // ********************************************************************************************

    // ==================== GET DATOS PARA CANCELAR UNA FACTURA ===================== 
    $router->map('GET', "$entidad/datos_cancelacion_factura/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $id = $_GET['id'];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$id_factura, $id, $INSTANCIA, $USUARIO)
        {
            $id_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                            [
                                                "[>]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"]
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ID_DATOS_FACTURA",
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.STATUS",
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.FOLIO_FACTURA",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO"
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id,
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000035 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(empty($id_factura) || !isset($id_factura['ID_DATOS_FACTURA']) || !isset($id_factura['STATUS']))
            {
                $codigo_error = "BDS-000036";
                $mensaje_error = "No se encontró el ID o el STATUS de la factura";
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($id_factura['STATUS'] != 'Creado')
            {
                $codigo_error = "BDS-000036";
                $mensaje_error = "La factura no se puede cancelar porque no tiene un estatus correcto";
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
                            "message" => "Datos de la factura obtenidos con éxito.",
                            "data" => $id_factura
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
                                        "RUTA_SERVICIO" => "GET::/datos_cancelacion_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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

            if($respuesta_log_errores)
            {
                $response = [
                                "response" => "error",
                                "title" => "¡Datos no encontrados!",
                                "message" => "No se pudo obtener los datos de la factura. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de los datos de la factura",
                                "message" => "No se pudo obtener los datos de la factura. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        header('Content-Type: application/json');
        print_r(json_encode($response));
    }, $entidad . "datos_cancelacion_factura");

    // ==================== POST CANCELAR LA FACTURA =====================
    $router->map('POST', "$entidad/cancelar_factura/", function() {
        global $database, $INSTANCIA, $USUARIO;

        $response = [];
        $cancelar_respuesta = null;

        $datos_factura = file_get_contents('php://input');
        $datos_factura = json_decode($datos_factura, true);

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $id_error = null;

        $respuesta = $database->action(function($database) use ($datos_factura, &$cancelar_respuesta, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_error, $USUARIO, $INSTANCIA)
        {
            if(!$datos_factura)
            {
                $codigo_error = "SOP-000008";
                $mensaje_error = "No se pudieron decodificar los datos JSON";
                $tipo_error = "DECODIFICACIÓN DE DATOS";
                return false;
            }

            $id = $datos_factura['ID_FACTURA'];
            $uuid = $datos_factura['UUID'];
            $rfcEmisor = $datos_factura['RFC_EMISOR'];
            $rfcReceptor = $datos_factura['RFC_RECEPTOR'];
            $total = $datos_factura['TOTAL'];
            $motivo = $datos_factura['MOTIVO'];
            $uuidRelacionado = $datos_factura['UUID_RELACIONADO'] ?? null;
            $status = $datos_factura['STATUS'];
            $timbrado = $datos_factura['ARCHIVO_XML_TIMBRADO'];

            if($status !== 'Creado')
            {
                $codigo_error = "SOP-000009";
                $mensaje_error = "La factura no se puede cancelar porque no está en estado 'Creado'";
                $tipo_error = "VALIDACIÓN DE ESTADO";
                return false;
            }

            if($timbrado == null || $timbrado == "" || empty($timbrado))
            {
                $codigo_error = "SOP-000010";
                $mensaje_error = "No se encontró el archivo XML timbrado de la factura";
                $tipo_error = "VALIDACIÓN DE DATOS";
                return false;
            }

            if(!$id || !$uuid || !$rfcEmisor || !$rfcReceptor || !$total || !$motivo)
            {
                $codigo_error = "SOP-000011";
                $mensaje_error = "Faltan parámetros que son obligatorios";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if($motivo === '01')
            {
                if(trim($uuidRelacionado) === '' || $uuidRelacionado === null)
                {
                    $codigo_error = "SOP-000012";
                    $mensaje_error = "El parámetro UUID_RELACIONADO es obligatorio cuando el motivo es 01";
                    $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                    return false;
                }
            }

            $id_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                            [
                                                "ID_DATOS_FACTURA",
                                                "STATUS"
                                            ],
                                            [
                                                "ID" => $id
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000038 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_datos_factura = $id_factura['ID_DATOS_FACTURA'];
            $status_factura = $id_factura['STATUS'];

            if(empty($id_factura) || !isset($id_factura['ID_DATOS_FACTURA']))
            {
                $codigo_error = "SOP-000013";
                $mensaje_error = "No se encontró el ID de los datos de la factura";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            if($status != $status_factura || $status_factura !== 'Creado')
            {
                $codigo_error = "SOP-000014";
                $mensaje_error = "La factura ya ha sido cancelada";
                $tipo_error = "VALIDACIÓN DE ESTADO";
                return false;
            }

            $status_actualizacion = $database->update("TBL_KUBOTIX_FACTURACION_FACTURA",
                                [
                                    "STATUS" => "Cancelado"
                                ],
                                [
                                    "ID" => $id
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000039 | " . $error_info[1];
                $mensaje_error = "Error en la consulta " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($status_actualizacion->rowCount() === 0)
            {
                $codigo_error = "SOP-000015";
                $mensaje_error = "No se actualizó ningún registro. Verifica que los datos proporcionados sean correctos.";
                $tipo_error = "ACTUALIZACIÓN DE DATOS";
                return false;
            }

            $cancelar_respuesta = cancelar_cfdi($uuid, $rfcEmisor, $rfcReceptor, $total, $motivo, $uuidRelacionado);

            if($cancelar_respuesta['response'] !== 'success')
            {
                $codigo_error = $cancelar_respuesta['codigo_error'] ?? "SOP-000013";
                $mensaje_error = $cancelar_respuesta['data']['mensaje'] ?? "Error en la cancelación del CFDI";
                $tipo_error = "CANCELACIÓN DE FACTURA";
                return false;
            }

            $acuse = $cancelar_respuesta['data']['acuse'];
            $rid = $cancelar_respuesta['data']['rid'];

            $respuesta_actualizacion = $database->update("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA",
                                [
                                    "ACUSE_CANCELACION" => base64_decode($acuse),
                                    "RID" => $rid
                                ],
                                [
                                    "ID" => $id_datos_factura,
                                    "UUID" => $uuid,
                                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000040 | " . $error_info[1];
                $mensaje_error = "Error en la consulta " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($respuesta_actualizacion->rowCount() === 0)
            {
                $codigo_error = "SOP-000016";
                $mensaje_error = "No se actualizó ningún registro. Verifica que los datos proporcionados sean correctos.";
                $tipo_error = "ACTUALIZACIÓN DE DATOS";
                return false;
            }

            return true;
        }, true);

        if($respuesta)
        {
            $response = [
                            "response" => "success",
                            "success" => true,
                            "title" => "Factura cancelada",
                            "data" => $cancelar_respuesta['data'],
                        ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database) use (&$id_error, $codigo_error, $mensaje_error, $tipo_error, $USUARIO, $INSTANCIA)
            {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "POST::/cancelar_factura/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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

            if($respuesta_log_errores)
            {
                $response = [
                                "response" => "error",
                                "success" => false,
                                "title" => "Error en la cancelación",
                                "mensaje_error" => $mensaje_error . "<br> Código de error: <strong>" . $codigo_error . "</strong>",
                                "codigo_error" => $codigo_error,
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la cancelación de la factura",
                                "message" => "No se pudo concretar la creación de un nuevo producto <br><br> <b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                            ];
            }
        }

        header('Content-Type: application/json');
        print_r(json_encode($response));
    }, $entidad . "_cancelar_factura");

    // ==================== GET OBTENER FACTURA CANCELADA POR ID =====================
    $router->map('GET', "$entidad/factura_cancelada/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $factura = $_REQUEST["id"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, $factura)
        {
            if(!isset($factura) || empty(trim($factura)))
            {
                $codigo_error = "SOP-000017";
                $mensaje_error = "No se ha proporcionado un ID de factura válida";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $id_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                            [
                                                "ID_DATOS_FACTURA",
                                                "STATUS"
                                            ],
                                            [
                                                "ID" => $factura
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000041 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_datos_factura = $id_factura['ID_DATOS_FACTURA'];
            $status_datos_factura = $id_factura['STATUS'];

            if($status_datos_factura !== 'Cancelado')
            {
                $codigo_error = "SOP-000018";
                $mensaje_error = "La factura no se encuentra cancelada";
                $tipo_error = "VALIDACIÓN DE ESTADO";
                return false;
            }

            $data = $database->get("TBL_KUBOTIX_FACTURACION_DATOS_FACTURA",
                                            [
                                                "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"],
                                            ],
                                            [
                                                "TBL_SUPERADMIN_INSTANCIAS.TITULO(NOMBRE_EMPRESA)",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ACUSE_CANCELACION",
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID" => $id_datos_factura,
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVADO" => 0,
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000042 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$data)
            {
                $codigo_error = "SOP-000019";
                $mensaje_error = "No se encontró la factura cancelada con el ID especificado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            if($data['ACUSE_CANCELACION'] == null || $data['ACUSE_CANCELACION'] == "")
            {
                $codigo_error = "SOP-000020";
                $mensaje_error = "No se encontró el acuse de cancelación de la factura";
                $tipo_error = "VALIDACIÓN DE DATOS";
                return false;
            }

            return true;
        },true);

        if($respuesta)
        {
            $response = [
                            "response" => "success",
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
                                        "RUTA_SERVICIO" => "GET::/facturacion/factura_cancelada/",
                                        "UBICACION_ARCHIVO" => "kubotix_contabilidad.php",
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
                                "title" => "¡Error en la obtención de la factura cancelada!",
                                "message" => "No se pudo obtener la información de la factura cancelada <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de la factura cancelada",
                                "message" => "No se pudo obtener la información de la factura cancelada. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>" . $id_error . "</span></b>"
                            ];
            }
        }

        print_r(json_encode($response));
    }, $entidad . "_get_facturacion_factura_cancelada");

    //GET TIMBRES RESTANTES POR INSTANCIA
    $router->map('GET', "$entidad/timbres/timbres_by_instancia/", function () {
        global  $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$timbres, $INSTANCIA, $USUARIO)
        {
            $timbres = $database->get("TBL_KUBOTIX_FACTURACION_TIMBRES", "CANTIDAD_TIMBRADOS",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                            ]

            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-001001 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response["response"] = "success";
            $response["tittle"] = "¡Datos obtenidos correctamente!";
            $response["data"] = $timbres;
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
                                        "RUTA_SERVICIO" => "GET::/timbres/timbres_by_instancia/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "Error al obtener la cantidad de timbres",
                                "message" => "No se pudo obtener la moneda debido a un error interno  <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al obtener la moneda",
                                "message" => "No se pudo obtener la cantidad de timbres debido a un error interno . <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_get_timbres_restantes_by_instancia");


    // ==================== DESCARGAR VARIAS FACTURAS POR ID =====================
    $router->map('POST', "$entidad/descargar_varias_facturas/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $json = json_decode(file_get_contents("php://input"), true) ?: [];
        $id_facturas = $json['id_facturas'] ?? [];

        $id_facturas = array_values(array_unique(array_filter($id_facturas, function ($id) {
            return is_scalar($id) && trim((string)$id) !== '';
        })));
        $id_facturas = array_map('intval', $id_facturas);

        if (!$id_facturas) {
            echo json_encode(["response"=>"error","title"=>"Parámetros","message"=>"No se proporcionaron IDs."]);
            return;
        }

        // Conserva orden de entrada
        $orderField = 'FIELD(TBL_KUBOTIX_FACTURACION_FACTURA.ID, ' . implode(',', $id_facturas) . ')';

        $facturasInfo = $database->select(
            "TBL_KUBOTIX_FACTURACION_FACTURA",
            [
                "ID",
                "TICKET_GENERAL_O_ABIERTO",
                "ID_DATOS_FACTURA",
                "ID_INSTANCIA",
                "ARCHIVADO"
            ],
            [
                "ID" => $id_facturas,
                "ORDER" => Medoo\Medoo::raw($orderField)
            ]
        );

        if ($database->error()[2]) {
            echo json_encode(["response"=>"error","title"=>"BD","message"=>$database->error()[2]]);
            return;
        }

        if (!$facturasInfo) {
            echo json_encode(["response"=>"error","title"=>"Sin resultados","message"=>"No se encontraron facturas."]);
            return;
        }

        $resultado = [];
        $errores = [];

        foreach ($facturasInfo as $row) {
            $id = (int)$row['ID'];

            if ((int)$row['ID_INSTANCIA'] !== (int)$INSTANCIA || (int)$row['ARCHIVADO'] !== 0) {
                $errores[] = ["id"=>$id, "error"=>"Factura fuera de instancia o archivada"];
                continue;
            }

            $tipo = strtoupper(trim($row['TICKET_GENERAL_O_ABIERTO'] ?? 'ABIERTO'));

            try {
                $factura = [];

                $ok = $database->action(function($database) use ($id, $tipo, $INSTANCIA, &$factura) {

                    // === CONFIGURACIÓN ===
                    $dataCfg = $database->select(
                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA",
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
                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTOS"
                        ]
                    );
                    $cfg = [];
                    foreach ($dataCfg as $var) {
                        $clave = $var["CLAVE"];
                        $valor = $var["VALOR"];
                        switch ($var["TIPO_DATO"]) {
                            case 'boolean': $cfg[$clave] = filter_var($valor, FILTER_VALIDATE_BOOLEAN); break;
                            case 'integer': $cfg[$clave] = intval($valor); break;
                            case 'decimal': $cfg[$clave] = floatval($valor); break;
                            case 'array':   $cfg[$clave] = json_decode($valor, true); break;
                            default:        $cfg[$clave] = $valor;
                        }
                    }

                    switch ($tipo) {
                        // ================= GENERAL =================
                        case 'GENERAL': {
                            $concepto_producto = [];

                            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                [
                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_TICKET",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",

                                    // GENERALES
                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",
                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),

                                    // EMISOR
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                    // RECEPTOR
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                    'REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)',
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id,
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0
                                ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) {
                                return false;
                            }
                            if(empty($detalle_factura)) {
                                return false;
                            }
                            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL) {
                                return false;
                            }

                            // Tickets relacionados a la factura
                            $tickets = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                [
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO"
                                ],
                                [
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA" => $id,
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0
                                ]
                            );

                            if ($database->error()[2]) {
                                return false;
                            }
                            if(empty($tickets)) {
                                return false;
                            }

                            $detalle_tickets = [];
                            $total = 0;

                            foreach($tickets as $ticket) {
                                $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                    [
                                        "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                        "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                    ],
                                    [
                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_VENTA_DETALLE)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",
                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO(VALOR_UNITARIO)",
                                        "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)",
                                        "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                        "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL(IMPORTE)",
                                    ],
                                    [
                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $ticket["ID"],
                                        "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                    ]
                                );

                                if ($database->error()[2]) {
                                    return false;
                                }
                                if(empty($detalles)) {
                                    return false;
                                }

                                $detalle_tickets = array_merge($detalle_tickets, $detalles);
                                $total += $ticket["MONTO"];
                            }

                            $subtotal = 0;
                            $total_impuestos_trasladados = 0;

                            foreach($detalle_tickets as &$detalle) {
                                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"])) {
                                    return false;
                                }

                                if($detalle["CLAVE_IMPUESTO"] == "02") {
                                    $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                            "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                            "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                                        ]
                                    );

                                    if ($database->error()[2]) {
                                        return false;
                                    }

                                    if($impuestos) {
                                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));
                                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($imp) use ($detalle) {
                                            return $imp["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                                        }, $impuestos));

                                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                                        $detalle["IMPUESTOS"] = $impuestos;

                                        $subtotal += floatval($detalle["IMPORTE"]);
                                        $total_impuestos_trasladados += array_sum(array_column(
                                            array_filter($impuestos, function($i){ return $i["TIPO_IMPUESTO"] == "TRASLADADO"; }),
                                            "IMPORTE"
                                        ));
                                    } else {
                                        return false;
                                    }
                                } else {
                                    $detalle["IMPUESTOS"] = [];
                                    $detalle["VALOR_UNITARIO"] = round(floatval($detalle["IMPORTE"]) / floatval($detalle["CANTIDAD"]), 2);
                                    $subtotal += floatval($detalle["IMPORTE"]);
                                }
                            }

                            $concepto_producto["CONCEPTOS"] = $detalle_tickets;
                            $concepto_producto["MONEDA"] = $detalle_factura["CLAVE_MONEDA"];
                            $concepto_producto["METODO_PAGO"] = $detalle_factura["METODO_PAGO"];
                            $concepto_producto["FORMA_PAGO"] = $detalle_factura["FORMA_PAGO"];
                            $concepto_producto["SUBTOTAL"] = round($subtotal, 2);
                            $concepto_producto["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
                            $concepto_producto["TOTAL"] = $total;

                            $factura["PRODUCTOS_SERVICIOS"] = $concepto_producto;

                            $factura["CONFIGURACION"] = [
                                "LOGO" => $cfg["GRL_LOGO_DOCUMENTOS"] ?? null,
                                "NOMBRE_EMPRESA" => $cfg["GRL_NOMBRE_EMPRESA"] ?? null,
                            ];
                            $factura["DETALLE_FACTURA"] = $detalle_factura;

                            libxml_use_internal_errors(true);
                            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
                            if ($xml === false) { return false; }
                            $namespaces = $xml->getNamespaces(true);
                            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
                            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

                            $sello = (string) $xml->attributes()->Sello;
                            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
                            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
                            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
                            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
                            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
                            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
                            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
                            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
                            $leyenda = (string) ($xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0] ?? '');

                            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
                            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;
                            $factura["DETALLE_FACTURA"]["CODIGO_POSTAL_FECHA_HORA_EMISION"] = $lugar_expedicion_cfdi . " " . $fecha_timbrado;

                            $factura["SELLOS_CERTIFICACION"] =[
                                "CADENA_ORIGINAL_SAT" =>  "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                                "SELLO_CFDI" => $sello_cfdi,
                                "SELLO_SAT" => $sello_sat,
                                "RFC_PROVEEDOR" => $rfc_prov_certif,
                                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
                            ];

                            $tt = number_format((float)$factura["PRODUCTOS_SERVICIOS"]["TOTAL"], 6, '.', '');
                            $tt = str_pad($tt, 17, '0', STR_PAD_LEFT);
                            $factura["QR_CODE"] =
                                "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx"
                                . "?id={$uuid}"
                                . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"]
                                . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"]
                                . "&tt={$tt}"
                                . "&fe=" . substr($sello, -8);

                            break;
                        }

                        // ================= TICKET =================
                        case 'TICKET': {
                            $concepto_producto = [];

                            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                [
                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                    "[><]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID_CLIENTE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_TICKET",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",

                                    // GENERALES
                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",
                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),

                                    // EMISOR
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                    // RECEPTOR
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                    'REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)',
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id,
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0
                                ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) { return false; }
                            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL) { return false; }

                            $ticket = $database->get("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                [
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL",
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO"
                                ],
                                [
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA" => $id,
                                    "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0
                                ]
                            );

                            if ($database->error()[2]) { return false; }
                            if(!$ticket || empty($ticket["ID_FACTURA"])) { return false; }

                            $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                                [
                                    "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                ],
                                [
                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_VENTA_DETALLE)",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",
                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_UNITARIO(VALOR_UNITARIO)",
                                    "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)",
                                    "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                    "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.PRECIO_TOTAL(IMPORTE)",
                                ],
                                [
                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $ticket["ID"],
                                    "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
                                ]
                            );

                            if ($database->error()[2]) { return false; }
                            if (count($detalles) <= 0) { return false; }

                            $subtotal = 0;
                            $total_impuestos_trasladados = 0;

                            foreach($detalles as &$detalle) {
                                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"])) {
                                    return false;
                                }

                                if($detalle["CLAVE_IMPUESTO"] == "02") {
                                    $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS",
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                            "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                            "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),
                                        ],
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                                        ]
                                    );

                                    if ($database->error()[2]) { return false; }

                                    if($impuestos) {
                                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));
                                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($imp) use ($detalle) {
                                            return $imp["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                                        }, $impuestos));

                                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                                        $detalle["IMPUESTOS"] = $impuestos;

                                        $subtotal += floatval($detalle["IMPORTE"]);
                                        $total_impuestos_trasladados += array_sum(array_column(
                                            array_filter($impuestos, function($i){ return $i["TIPO_IMPUESTO"] == "TRASLADADO"; }),
                                            "IMPORTE"
                                        ));
                                    } else {
                                        return false;
                                    }
                                } else {
                                    $detalle["IMPUESTOS"] = [];
                                    $detalle["VALOR_UNITARIO"] = round(floatval($detalle["IMPORTE"]) / floatval($detalle["CANTIDAD"]), 2);
                                    $subtotal += floatval($detalle["IMPORTE"]);
                                }
                            }

                            $concepto_producto["CONCEPTOS"] = $detalles;
                            $concepto_producto["MONEDA"] = $detalle_factura["CLAVE_MONEDA"];
                            $concepto_producto["METODO_PAGO"] = $detalle_factura["METODO_PAGO"];
                            $concepto_producto["FORMA_PAGO"] = $ticket["TIPO_PAGO"];
                            $concepto_producto["SUBTOTAL"] = round($subtotal, 2);
                            $concepto_producto["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
                            $concepto_producto["TOTAL"] = $ticket["MONTO"];

                            $factura["PRODUCTOS_SERVICIOS"] = $concepto_producto;

                            $factura["CONFIGURACION"] = [
                                "LOGO" => $cfg["GRL_LOGO_DOCUMENTOS"] ?? null,
                                "NOMBRE_EMPRESA" => $cfg["GRL_NOMBRE_EMPRESA"] ?? null,
                            ];
                            $factura["DETALLE_FACTURA"] = $detalle_factura;

                            // Parse XML y QR
                            libxml_use_internal_errors(true);
                            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
                            if ($xml === false) { return false; }
                            $namespaces = $xml->getNamespaces(true);
                            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
                            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

                            $sello = (string) $xml->attributes()->Sello;
                            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
                            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
                            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
                            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
                            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
                            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
                            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
                            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
                            $leyenda = (string) ($xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0] ?? '');

                            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
                            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;
                            $factura["DETALLE_FACTURA"]["CODIGO_POSTAL_FECHA_HORA_EMISION"] = $lugar_expedicion_cfdi . " " . $fecha_timbrado;

                            $factura["SELLOS_CERTIFICACION"] =[
                                "CADENA_ORIGINAL_SAT" =>  "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                                "SELLO_CFDI" => $sello_cfdi,
                                "SELLO_SAT" => $sello_sat,
                                "RFC_PROVEEDOR" => $rfc_prov_certif,
                                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
                            ];

                            $tt = number_format((float)$factura["PRODUCTOS_SERVICIOS"]["TOTAL"], 6, '.', '');
                            $tt = str_pad($tt, 17, '0', STR_PAD_LEFT);
                            $factura["QR_CODE"] =
                                "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx"
                                . "?id={$uuid}"
                                . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"]
                                . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"]
                                . "&tt={$tt}"
                                . "&fe=" . substr($sello, -8);

                            break;
                        }

                        // ================= ORDEN =================
                        case 'ORDEN': {
                            $concepto_producto = [];

                            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                [
                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                    "[><]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID_CLIENTE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_ORDEN_VENTA",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",
                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",
                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                    'REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)',
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id,
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0
                                ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) { return false; }
                            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL) { return false; }

                            $orden = $database->get("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA",
                                [
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.TIPO_INTENCION_PAGO",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS"
                                ],
                                [
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID" => $detalle_factura["ID_ORDEN_VENTA"],
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO" => 0
                                ]
                            );

                            if ($database->error()[2]) { return false; }
                            if(!$orden) { return false; }

                            $detalles = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE",
                                [
                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                ],
                                [
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID(ID_VENTA_DETALLE)",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO(VALOR_UNITARIO)",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_PORCENTUAL",
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)",
                                    "CANTIDAD" => Medoo\Medoo::raw("IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0)"),
                                    "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                    "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                    "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                    "IMPORTE" => Medoo\Medoo::raw("(IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0) * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.PRECIO_VENTA_PUBLICO) - (COALESCE((TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.DESCUENTO_EFECTIVO * IFNULL(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA, 0))))"),
                                ],
                                [
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA" => $orden["ID"],
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA[>]" => 0,
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0,
                                ]
                            );

                            if ($database->error()[2]) { return false; }
                            if (count($detalles) <= 0) { return false; }

                            $subtotal = 0;
                            $total_impuestos_trasladados = 0;

                            foreach($detalles as &$detalle) {
                                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"])) {
                                    return false;
                                }

                                if($detalle["CLAVE_IMPUESTO"] == "02") {
                                    $impuestos = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.FACTOR",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO",
                                            "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                            "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO))), 2)"),
                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID_ORDENES_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO" => "IVA",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO" => "TRASLADADO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ARCHIVADO" => 0
                                        ]
                                    );

                                    if ($database->error()[2]) { return false; }

                                    if($impuestos) {
                                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));
                                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($imp) use ($detalle) {
                                            return $imp["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                                        }, $impuestos));

                                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                                        $detalle["IMPUESTOS"] = $impuestos;

                                        $subtotal += floatval($detalle["IMPORTE"]);
                                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($i){ return $i["TIPO_IMPUESTO"] == "TRASLADADO"; }), "IMPORTE"));
                                    } else {
                                        return false;
                                    }
                                } else {
                                    $detalle["IMPUESTOS"] = [];
                                    $detalle["VALOR_UNITARIO"] = round(floatval($detalle["IMPORTE"]) / floatval($detalle["CANTIDAD"]), 2);
                                    $subtotal += floatval($detalle["IMPORTE"]);
                                }
                            }

                            $concepto_producto["CONCEPTOS"] = $detalles;
                            $concepto_producto["MONEDA"] = $detalle_factura["CLAVE_MONEDA"];
                            $concepto_producto["METODO_PAGO"] = $detalle_factura["METODO_PAGO"];
                            $concepto_producto["FORMA_PAGO"] = $detalle_factura["FORMA_PAGO"];
                            $concepto_producto["SUBTOTAL"] = round($subtotal, 2);
                            $concepto_producto["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
                            $concepto_producto["TOTAL"] = round($subtotal + $total_impuestos_trasladados, 2);

                            $factura["PRODUCTOS_SERVICIOS"] = $concepto_producto;
                            $factura["CONFIGURACION"] = [
                                "LOGO" => $cfg["GRL_LOGO_DOCUMENTOS"] ?? null,
                                "NOMBRE_EMPRESA" => $cfg["GRL_NOMBRE_EMPRESA"] ?? null,
                            ];
                            $factura["DETALLE_FACTURA"] = $detalle_factura;

                            libxml_use_internal_errors(true);
                            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
                            if ($xml === false) { return false; }
                            $namespaces = $xml->getNamespaces(true);
                            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
                            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

                            $sello = (string) $xml->attributes()->Sello;
                            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
                            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
                            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
                            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
                            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
                            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
                            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
                            $leyenda = (string) ($xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0] ?? '');

                            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
                            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;

                            $factura["SELLOS_CERTIFICACION"] =[
                                "CADENA_ORIGINAL_SAT" =>  "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                                "SELLO_CFDI" => $sello_cfdi,
                                "SELLO_SAT" => $sello_sat,
                                "RFC_PROVEEDOR" => $rfc_prov_certif,
                                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
                            ];

                            $tt = number_format((float)$factura["PRODUCTOS_SERVICIOS"]["TOTAL"], 6, '.', '');
                            $tt = str_pad($tt, 17, '0', STR_PAD_LEFT);
                            $factura["QR_CODE"] =
                                "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx"
                                . "?id={$uuid}"
                                . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"]
                                . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"]
                                . "&tt={$tt}"
                                . "&fe=" . substr($sello, -8);

                            $factura["IMPUESTOS_LOCALES"] = null;

                            break;
                        }

                        // ================= COBRO_MASIVO =================
                        case 'COBRO_MASIVO': {
                            $concepto_producto = [];

                            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                [
                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                    "[><]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID_CLIENTE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_COBRO_MASIVO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",
                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",
                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                    "REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI)",
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id,
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0
                                ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) { return false; }
                            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL) { return false; }

                            $cobro_masivo = $database->get("TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL",
                                [
                                    "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID",
                                    "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID_CLIENTE",
                                    "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.MONTO_TOTAL",
                                    "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.FORMA_DE_PAGO"
                                ],
                                [
                                    "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ID" => $detalle_factura["ID_COBRO_MASIVO"],
                                    "TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL.ARCHIVADO" => 0
                                ]
                            );

                            if($database->error()[2]) { return false; }
                            if(!$cobro_masivo) { return false; }

                            $detalles = $database->select("TBL_KUBOTIX_CONTABILIDAD_INGRESOS",
                                [
                                    "[><]TBL_KUBOTIX_CONTABILIDAD_CORTE_GLOBAL" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => "ID"],
                                    "[><]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID" => "ID_INGRESO"],
                                    "[><]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE" => ["TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA" => "ID"],
                                    "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO" => "ID"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                                ],
                                [
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID(ID_VENTA_DETALLE)",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE(UNIDAD)",
                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA(VALOR_UNITARIO)",
                                    "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)",
                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS(CANTIDAD)",
                                    "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                    "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                    "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                    "IMPORTE" => Medoo\Medoo::raw("TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS * TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA"),
                                ],
                                [
                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ARCHIVADO" => 0,
                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_INSTANCIA" => $INSTANCIA,
                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESOS.ID_CORTE_GLOBAL" => $cobro_masivo["ID"],
                                    "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ARCHIVADO" => 0,
                                    "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO" => 0
                                ]
                            );

                            if($database->error()[2]) { return false; }
                            if(count($detalles) <= 0) { return false; }

                            $subtotal = 0;
                            $total_impuestos_trasladados = 0;

                            foreach($detalles as &$detalle) {
                                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"])) {
                                    return false;
                                }

                                if($detalle["CLAVE_IMPUESTO"] == "02") {
                                    $impuestos = $database->select("TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES",
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.FACTOR",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO",
                                            "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                            "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.PORCENTAJE_IMPUESTO))), 2)"),
                                        ],
                                        [
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ID_ORDENES_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.IMPUESTO" => "IVA",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.TIPO_IMPUESTO" => "TRASLADADO",
                                            "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE_DATOS_FISCALES.ARCHIVADO" => 0
                                        ]
                                    );

                                    if($database->error()[2]) { return false; }

                                    if($impuestos) {
                                        $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));
                                        $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($imp) use ($detalle) {
                                            return $imp["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                                        }, $impuestos));

                                        $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                                        $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                                        $detalle["IMPUESTOS"] = $impuestos;

                                        $subtotal += floatval($detalle["IMPORTE"]);
                                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($i){ return $i["TIPO_IMPUESTO"] == "TRASLADADO"; }), "IMPORTE"));
                                    } else {
                                        return false;
                                    }
                                } else {
                                    $detalle["IMPUESTOS"] = [];
                                    $detalle["VALOR_UNITARIO"] = round(floatval($detalle["IMPORTE"]) / floatval($detalle["CANTIDAD"]), 2);
                                    $subtotal += floatval($detalle["IMPORTE"]);
                                }
                            }

                            $concepto_producto["CONCEPTOS"] = $detalles;
                            $concepto_producto["MONEDA"] = $detalle_factura["CLAVE_MONEDA"];
                            $concepto_producto["METODO_PAGO"] = $detalle_factura["METODO_PAGO"];
                            $concepto_producto["FORMA_PAGO"] = $detalle_factura["FORMA_PAGO"];
                            $concepto_producto["SUBTOTAL"] = round($subtotal, 2);
                            $concepto_producto["IMPUESTOS_TRASLADADOS"] = round($total_impuestos_trasladados, 2);
                            $concepto_producto["TOTAL"] = round($subtotal + $total_impuestos_trasladados, 2);

                            $factura["PRODUCTOS_SERVICIOS"] = $concepto_producto;
                            $factura["CONFIGURACION"] = [
                                "LOGO" => $cfg["GRL_LOGO_DOCUMENTOS"] ?? null,
                                "NOMBRE_EMPRESA" => $cfg["GRL_NOMBRE_EMPRESA"] ?? null,
                            ];
                            $factura["DETALLE_FACTURA"] = $detalle_factura;

                            libxml_use_internal_errors(true);
                            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
                            if ($xml === false) { return false; }
                            $namespaces = $xml->getNamespaces(true);
                            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
                            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

                            $sello = (string) $xml->attributes()->Sello;
                            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
                            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
                            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
                            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
                            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
                            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
                            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
                            $leyenda = (string) ($xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0] ?? '');

                            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
                            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;

                            $factura["SELLOS_CERTIFICACION"] =[
                                "CADENA_ORIGINAL_SAT" =>  "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                                "SELLO_CFDI" => $sello_cfdi,
                                "SELLO_SAT" => $sello_sat,
                                "RFC_PROVEEDOR" => $rfc_prov_certif,
                                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
                            ];

                            $tt = number_format((float)$factura["PRODUCTOS_SERVICIOS"]["TOTAL"], 6, '.', '');
                            $tt = str_pad($tt, 17, '0', STR_PAD_LEFT);
                            $factura["QR_CODE"] =
                                "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx"
                                . "?id={$uuid}"
                                . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"]
                                . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"]
                                . "&tt={$tt}"
                                . "&fe=" . substr($sello, -8);

                            $factura["IMPUESTOS_LOCALES"] = null;

                            break;
                        }

                        // ================= ABIERTO / MANUAL =================
                        case 'ABIERTO':
                        case 'MANUAL':
                        default: {
                            $concepto_producto = [];

                            $detalle_factura = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA",
                                [
                                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"],
                                    "[><]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID_CLIENTE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_EMISOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(REGIMEN_RECEPTOR)" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO" => "CLAVE"],
                                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO" => ["TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO" => "CLAVE"],
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID (ID_DATOS_FACTURA)",
                                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID (ID_CLIENTE_REGIMEN_FISCAL)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",

                                    // GENERALES
                                    "FOLIO_FISCAL" => Medoo\Medoo::raw("'-'"),
                                    "NO_SERIE_CSD" => Medoo\Medoo::raw("'-'"),
                                    "EXPORTACION" => Medoo\Medoo::raw("'No aplica'"),
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_METODO_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO.DESCRIPCION(METODO_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_FORMA_PAGO",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO.DESCRIPCION(FORMA_PAGO)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS.DESCRIPCION(MONEDA)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TIPO_CAMBIO",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(EFECTO_COMPROBANTE)",
                                    "CODIGO_POSTAL_FECHA_HORA_EMISION" => Medoo\Medoo::raw("CONCAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA, ' ', DATE_FORMAT(TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA, '%Y-%m-%dT%H:%i:%s'))"),

                                    // EMISOR
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR(NOMBRE_EMISOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL_EMISOR(REGIMEN_EMISOR)",
                                    'REGIMEN_EMISOR.DESCRIPCION(REGIMEN_FISCAL)',
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_EMISOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CDFI_EMISOR",

                                    // RECEPTOR
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ID_CLIENTE",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE(NOMBRE_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CODIGO_POSTAL_RECEPTOR",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_REGIMEN_FISCAL",
                                    'REGIMEN_RECEPTOR.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)',
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CLAVE_USO_CFDI",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA",
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id,
                                ]
                            );

                            $error_info = $database->error();
                            if($error_info[2]) { return false; }
                            if($detalle_factura["ARCHIVO_XML_TIMBRADO"] == NULL) { return false; }

                            $productos_servicios = $database->select("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA",
                                [
                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO" => ["ID_PRODUCTO_SERVICIO" => "CLAVE"],
                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["CODIGO_OBJETO_IMPUESTOS" => "CLAVE"],
                                    "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["ID_UNIDAD_MEDIDA" => "CLAVE"],
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID",
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_PRODUCTO_SERVICIO (CLAVE_PRODUCTO)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVES_PRODUCTO_SERVICIO.DESCRIPCION (NOMBRE_PRODUCTO_SERVICIO)",
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CODIGO_OBJETO_IMPUESTOS (CODIGO_OBJETO_IMPUESTO)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION (OBJETO_IMPUESTO)",
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.NUMERO_IDENTIFICACION (NO_IDENTIFICACION)",
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CANTIDAD_SOLICITADA (CANTIDAD)",
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.PRECIO_REGISTRADO (VALOR_UNITARIO)",
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_UNIDAD_MEDIDA (CLAVE_UNIDAD)",
                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.NOMBRE (UNIDAD)",
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCUENTO (DESCUENTO)",
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCRIPCION",
                                    "IMPORTE" => Medoo\Medoo::raw("TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.CANTIDAD_SOLICITADA * TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.PRECIO_REGISTRADO - TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.DESCUENTO"),
                                    "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("NULL"),
                                    "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("NULL"),
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ARCHIVADO",
                                    "OPERACION" => Medoo\Medoo::raw("NULL"),
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ID_FACTURA" => $id,
                                    "TBL_KUBOTIX_FACTURACION_DETALLES_FACTURA.ARCHIVADO" => 0
                                ]
                            );

                            $tota_limpuestos = 0;
                            foreach($productos_servicios as $key => $producto) {
                                $impuestos = $database->select("TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO",
                                    [
                                        "[><]TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS" => ["ID_IMPUESTOS" => "CLAVE"],
                                    ],
                                    [
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID",
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_IMPUESTOS (CLAVE_IMPUESTO)",
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TASA_EXENTO (FACTOR)",
                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS.DESCRIPCION (IMPUESTO)",
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.VALOR (TASA_CUOTA)",
                                        "IMPORTE" => Medoo\Medoo::raw("{$producto["IMPORTE"]} * (TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.VALOR / 100)"),
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TIPO_IMPUESTO (TIPO_IMPUESTO)",
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ARCHIVADO",
                                        "OPERACION" => Medoo\Medoo::raw("NULL"),
                                    ],
                                    [
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_FACTURA_DETALLE" => $producto["ID"],
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.TIPO_IMPUESTO" => "TRASLADADO",
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ID_IMPUESTOS " => "002 ",
                                        "TBL_KUBOTIX_FACTURACION_DETALLE_IMPUESTO.ARCHIVADO" => 0,
                                    ]
                                );

                                $error_info = $database->error();
                                if($error_info[2]) { return false; }

                                $productos_servicios[$key]["IMPUESTOS"] = $impuestos;
                                $tota_limpuestos += array_sum(array_column($impuestos, "IMPORTE"));
                            }

                            $impuestos_locales_retenidos = $database->select("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                                [
                                    "[><]TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES" => ["ID_IMPUESTOS_LOCALES" => "ID"],
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ID",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.DETALLE (IMPUESTO)",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.PORCENTAJE",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.IMPORTE (MONTO)",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO",
                                    "OPERACION" => Medoo\Medoo::raw("NULL"),
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_DATOS_FACTURA" => $detalle_factura["ID_DATOS_FACTURA"],
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO" => "RETENIDO",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO" => 0
                                ]
                            );

                            if($database->error()[2]) { return false; }

                            $impuestos_locales_trasladados = $database->select("TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES",
                                [
                                    "[><]TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES" => ["ID_IMPUESTOS_LOCALES" => "ID"],
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ID",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.DETALLE (IMPUESTO)",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.PORCENTAJE",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.IMPORTE (MONTO)",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO",
                                    "OPERACION" => Medoo\Medoo::raw("NULL"),
                                ],
                                [
                                    "TBL_KUBOTIX_FACTURA_DATOS_IMPUESTOS_LOCALES.ID_DATOS_FACTURA" => $detalle_factura["ID_DATOS_FACTURA"],
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.TIPO_IMPUESTO" => "TRASLADADO",
                                    "TBL_KUBOTIX_FACTURA_IMPUESTOS_LOCALES.ARCHIVADO" => 0
                                ]
                            );

                            if($database->error()[2]) { return false; }

                            $factura["CONFIGURACION"] = [
                                "LOGO" => $cfg["GRL_LOGO_DOCUMENTOS"] ?? null,
                                "NOMBRE_EMPRESA" => $cfg["GRL_NOMBRE_EMPRESA"] ?? null,
                            ];
                            $factura["DETALLE_FACTURA"] = $detalle_factura;

                            $factura["PRODUCTOS_SERVICIOS"] = [
                                "CONCEPTOS" => $productos_servicios,
                                "MONEDA" => $detalle_factura["MONEDA"],
                                "METODO_PAGO" => "Pago en una sola exhibición",
                                "FORMA_PAGO" => "Tarjeta de débito",
                                "SUBTOTAL" => $detalle_factura["SUBTOTAL"],
                                "TOTAL" => $detalle_factura["TOTAL"],
                                "IMPUESTOS_TRASLADADOS" => $tota_limpuestos,
                            ];
                            $factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_RETENIDOS"] = $impuestos_locales_retenidos;
                            $factura["IMPUESTOS_LOCALES"]["TOTAL_IMPUESTOS_LOCALES_RETENIDOS"] = array_sum(array_column($impuestos_locales_retenidos, "MONTO"));
                            $factura["IMPUESTOS_LOCALES"]["IMPUESTOS_LOCALES_TRASLADADOS"] = $impuestos_locales_trasladados;
                            $factura["IMPUESTOS_LOCALES"]["TOTAL_IMPUESTOS_LOCALES_TRASLADADOS"] = array_sum(array_column($impuestos_locales_trasladados, "MONTO"));

                            libxml_use_internal_errors(true);
                            $xml = simplexml_load_string($detalle_factura["ARCHIVO_XML_TIMBRADO"]);
                            if ($xml === false) { return false; }
                            $namespaces = $xml->getNamespaces(true);
                            $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
                            $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

                            $sello = (string) $xml->attributes()->Sello;
                            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
                            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
                            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
                            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
                            $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
                            $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
                            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
                            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
                            $leyenda = (string) ($xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0] ?? '');

                            $factura["DETALLE_FACTURA"]["NO_SERIE_CSD"] = $no_cert_sat;
                            $factura["DETALLE_FACTURA"]["FOLIO_FISCAL"] = $uuid;
                            $factura["DETALLE_FACTURA"]["CODIGO_POSTAL_FECHA_HORA_EMISION"] = $lugar_expedicion_cfdi . " " . $fecha_timbrado;

                            $factura["SELLOS_CERTIFICACION"] =[
                                "CADENA_ORIGINAL_SAT" =>  "||" . $version_timbrado . "|" . $uuid . "|" . $fecha_timbrado . "|" . $rfc_prov_certif . "|" . $leyenda . "|" . $sello_cfdi . "|" . $no_cert_sat . "||",
                                "SELLO_CFDI" => $sello_cfdi,
                                "SELLO_SAT" => $sello_sat,
                                "RFC_PROVEEDOR" => $rfc_prov_certif,
                                "NO_SERIE_CERTIFICADO_SAT" => $no_cert_sat,
                                "FECHA_HORA_CERTIFICACION" => $fecha_timbrado,
                            ];

                            $tt = number_format((float)$factura["PRODUCTOS_SERVICIOS"]["TOTAL"], 6, '.', '');
                            $tt = str_pad($tt, 17, '0', STR_PAD_LEFT);
                            $factura["QR_CODE"] =
                                "https://verificacfdi.facturaelectronica.sat.gob.mx/default.aspx"
                                . "?id={$uuid}"
                                . "&re=" . $factura["DETALLE_FACTURA"]["RFC_EMISOR"]
                                . "&rr=" . $factura["DETALLE_FACTURA"]["RFC_RECEPTOR"]
                                . "&tt={$tt}"
                                . "&fe=" . substr($sello, -8);

                            break;
                        }
                    }

                    $logo = $cfg["GRL_LOGO_DOCUMENTOS"] ?? null;
                    $factura["CONFIGURACION"]["LOGO"] = ($logo && $logo !== 'false' && trim($logo) !== '') ? $logo : null;
                    $factura["CONFIGURACION"]["NOMBRE_EMPRESA"] = $cfg["GRL_NOMBRE_EMPRESA"] ?? ($factura["CONFIGURACION"]["NOMBRE_EMPRESA"] ?? null);
                    $factura["TICKET_GENERAL_O_ABIERTO"] = $tipo;

                    return true;
                }, true);

                if (!$ok || empty($factura)) {
                    $errores[] = ["id"=>$id, "error"=>"No se pudo armar la factura (lógica $tipo)"];
                    continue;
                }

                $resultado[] = $factura;

            } catch (\Throwable $e) {
                $errores[] = ["id"=>$id, "error"=>$e->getMessage()];
            }
        }

        echo json_encode([
            "response" => "success",
            "data" => $resultado,
            "errors" => $errores
        ]);
    }, $entidad."descargar_varias_facturas");

    // ==================== GET OBTENER VARIAS FACTURAS POR ID (XML) =====================
    $router->map('POST', "$entidad/descargar_varios_xml/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $json = json_decode(file_get_contents("php://input"), true) ?: [];
        $id_facturas = $json['id_facturas'];

        $id_facturas = array_values(array_unique(array_filter($id_facturas, function ($id) {
            return is_scalar($id) && trim((string)$id) !== '';
        })));

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database)use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, $id_facturas)
        {
            
            if(!$id_facturas) 
            {
                $codigo_error = "KBF-000007";
                $mensaje_error = "No se ha proporcionado un ID de factura válida";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $data = $database->select("TBL_KUBOTIX_FACTURACION_FACTURA", 
                                            [
                                                "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["TBL_KUBOTIX_FACTURACION_FACTURA.ID_DATOS_FACTURA" => "ID"],
                                            ], 
                                            [
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_NO_TIMBRADO(NO_TIMBRADO)",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO(TIMBRADO)",
                                                "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",
                                            ], 
                                            [
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $id_facturas,
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0,
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDF-0000070 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$data)
            {
                $codigo_error = "KBF-000008";
                $mensaje_error = "No se encontró la factura con el ID especificado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            return true;
        },true);

        if($respuesta)
        {
            $response = [
                            "response" => "success",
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
                                        "RUTA_SERVICIO" => "GET::/facturacion/descargar_varios_xml/facturas/",
                                        "UBICACION_ARCHIVO" => "kubotix-facturacion.php",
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
                                "title" => "¡Error en la obtención de la factura!",
                                "message" => "No se pudo obtener la información de la factura <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error en la obtención de la factura",
                                "message" => "No se pudo obtener la información de la factura. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }

        print_r(json_encode($response));

    }, $entidad . "descargar_varios_xml");
?>