<?php
// =============== RUTA DE SERVICIOS ================

$entidad = "private/kubotix/comercio";

// =============== OBTENER CLIENTES ====================

$router->map('GET', "$entidad/all_clientes/", function () {
    global $database, $INSTANCIA;

    //LECTURA DE PARAMETROS POR FILTRADO

    $busqueda = $_REQUEST["busqueda"] ?? null;

    $pagina = isset($_REQUEST["pagina"]) ? $_REQUEST["pagina"] : null;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? $_REQUEST["registros_pagina"] : null;


    $select = "*";

    $from = "TBL_KUBOTIX_COMERCIAL_CLIENTES";

    $where = 
        [
            "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO" => 0
        ];

    if ($busqueda !== "" && $busqueda !== "null" && $busqueda !== null)
    {
        $where["OR"] = 
                [
                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE[~]" => $busqueda,
                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL[~]" => $busqueda,
                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.TITULAR[~]" => $busqueda,
                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_1[~]" => $busqueda,
                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL[~]" => $busqueda,
                ];
    }

    $limite="NO";
    if ($pagina !== null && $registros_pagina !== null && $pagina !== '' && $registros_pagina !== '' && $pagina !== 'null' && $registros_pagina !== 'null') {
        $where["LIMIT"] = [(($pagina - 1) * (int)$registros_pagina), (int)$registros_pagina];
        $limite="YES";
    }

    $data = $database->select($from, $select, $where);
    foreach ($data as &$c) {
        $c["STATUS_NOMBRE"] = $database->get(
            "TBL_KUBOTIX_COMERCIAL_CATALOGO_STATUS",
            "NOMBRE_STATUS",
            ["ID" => $c["ID_STATUS_CLIENTE"]]
        );
        $c["ETIQUETAS"] = $database->select(
            "TBL_KUBOTIX_ETIQUETAS_CLIENTES",
            ["[>]TBL_KUBOTIX_CATALOGO_ETIQUETAS" => ["ID_ETIQUETA" => "ID"]],
            [
                "TBL_KUBOTIX_CATALOGO_ETIQUETAS.NOMBRE_ETIQUETA",
            ],
            [
                "TBL_KUBOTIX_ETIQUETAS_CLIENTES.ID_CLIENTE" => $c["ID"],
                "TBL_KUBOTIX_ETIQUETAS_CLIENTES.ARCHIVADO" => 0,
                "TBL_KUBOTIX_CATALOGO_ETIQUETAS.ARCHIVADO" => 0
            ]
        );
    }
    unset($where["LIMIT"]);
    $total = $database->count(
        "TBL_KUBOTIX_COMERCIAL_CLIENTES",
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    );


    $response = [
                    "response" => "success",
                    "data" => $data,
                    "total" => $total,
                    "limite" => $limite
                ];
    print_r(json_encode($response));
}, $entidad . "_get_all_clientes");

// =============== OBTENER BY ID ====================

$router->map('GET', "$entidad/cliente_by_id/", function() {    
    global $database, $INSTANCIA, $USUARIO;
    
    $data = array();
    $cliente = $_REQUEST["id"];

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data)
    {
        if(!$cliente)
        {
            $mensaje_error = "No se recibió el cliente";
            $codigo_error = "SOP0001";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $data = $database->get("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                    [
                                        "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                                        "[>]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["ID" => "ID_CLIENTE"],
                                        "[>]TBL_KUBOTIX_COMERCIAL_CATALOGO_STATUS" => ["ID_STATUS_CLIENTE" => "ID"]
                                        
                                    ], 
                                    [
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.CLAVE",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.DIRECCION",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_1",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_2",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.BANCO",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.NO_CUENTA",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.CLABE_INTERBANCARIA",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.TITULAR",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO",
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE",

                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_STATUS_CLIENTE",
                                        "TBL_KUBOTIX_COMERCIAL_CATALOGO_STATUS.NOMBRE_STATUS(STATUS_NOMBRE)",
                                        
                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.VIALIDAD",
                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL",
                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_COLONIA",
                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL",
                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.TIPO_VIALIDAD",
                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.NO_EXTERIOR",
                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.NO_INTERIOR",
                                        "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.ENTRE_CALLES",

                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                        "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                                    ],
                                    [
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID" => $cliente,
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO" => 0,                                            
                                    ]
        );
        $data["ETIQUETAS"] = $database->select(
            "TBL_KUBOTIX_ETIQUETAS_CLIENTES",
            ["[>]TBL_KUBOTIX_CATALOGO_ETIQUETAS" => ["ID_ETIQUETA" => "ID"]],
            [
                "TBL_KUBOTIX_CATALOGO_ETIQUETAS.ID"
            ],
            [
                "TBL_KUBOTIX_ETIQUETAS_CLIENTES.ID_CLIENTE" => $cliente,
                "TBL_KUBOTIX_ETIQUETAS_CLIENTES.ARCHIVADO" => 0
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
        // =============== TRAER CARACTERÍSTICAS DEL CLIENTE ====================
        $caracteristicas_cliente = $database->select(
            "TBL_KUBOTIX_COMERCIO_CLIENTE_CARACTERISTICAS_VALORES (V)",
            [
                "[>]TBL_KUBOTIX_CATALOGO_CARACTERISTICAS (C)" => [
                    "V.ID_CARACTERISTICA" => "ID"
                ]
            ],
            [
                "V.ID_CARACTERISTICA",
                "C.NOMBRE",
                "C.DESCRIPCION",
                "V.VALOR"
            ],
            [
                "V.ID_CLIENTE" => $cliente,
                "V.ARCHIVADO" => 0,
                "C.ARCHIVADO" => 0,
            ]
        );

        $data['caracteristicas'] = $caracteristicas_cliente;

        $response = [
            "response"=>"success", 
            "title" => "Datos obtenidos", 
            "message"=>"Cliente por ID",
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
                                    "RUTA_SERVICIO" => "GET::/cliente_by_id/",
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
                            "message" => "No se pudo obtener la información del cliente. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "Error en la obtención del catálogo monedas",
                            "message" => "No se pudo obtener la información del cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }            
    print_r(json_encode($response));
}, $entidad . "_get_by_cliente");

// =============== INSERTAR CLIENTE ======================

$router->map('POST', "$entidad/cliente/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents("php://input");
    $cliente = json_decode($json, true);

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $data = null;

    if ($cliente) {

        $respuesta = $database->action(function ($database) use (&$INSTANCIA, &$USUARIO, &$cliente, &$codigo_error, &$mensaje_error, &$tipo_error, &$data) {

            // Normalizar opcionales
            $cliente["TELEFONO_2"] = isset($cliente["TELEFONO_2"]) ? $cliente["TELEFONO_2"] : null;

            //Revisa si vine el status del cliente, si no viene asigna null
            if (empty($cliente["ID_STATUS_CLIENTE"])) {
                $cliente["ID_STATUS_CLIENTE"] = null;
            }

            // Insertar cliente base
            $data_insert = $database->insert("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NOMBRE" => $cliente["NOMBRE"],
                    "CLAVE" => $cliente["CLAVE"],
                    "RFC" => $cliente["RFC"],
                    "DIRECCION" => $cliente["DIRECCION"],
                    "TELEFONO_1" => $cliente["TELEFONO_1"],
                    "TELEFONO_2" => $cliente["TELEFONO_2"],
                    "EMAIL" => $cliente["EMAIL"],
                    "RAZON_SOCIAL" => $cliente["RAZON_SOCIAL"],
                    "BANCO" => $cliente["BANCO"],
                    "NO_CUENTA" => $cliente["NO_CUENTA"],
                    "CLABE_INTERBANCARIA" => $cliente["CLABE_INTERBANCARIA"],
                    "TITULAR" => $cliente["TITULAR"],
                    "ID_STATUS_CLIENTE" => $cliente["ID_STATUS_CLIENTE"],
                    "ARCHIVADO" => 0
                ]
            );

            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000001 | " . $error_info[1];
                $mensaje_error = "Error al insertar cliente: " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_cliente = $database->id();
            if (!$id_cliente) {
                $codigo_error = "INT-003";
                $mensaje_error = "No se pudo obtener el ID del cliente insertado.";
                $tipo_error = "INTERNAL";
                return false;
            }

            // Insertar domicilio fiscal si viene CODIGO_POSTAL
            if (!empty($cliente["CODIGO_POSTAL"])) {

                // Validar CP
                $existe_cp = $database->has("TBL_KUBOTIX_FACTURACION_CATALOGO_CODIGO_POSTAL", ["CLAVE" => $cliente["CODIGO_POSTAL"]]);
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDS-000002 | " . $error_info[1];
                    $mensaje_error = "Error al validar código postal: " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                if (!$existe_cp) {
                    $codigo_error = "SOP0006";
                    $mensaje_error = "El código postal no existe.";
                    $tipo_error = "PARAMETROS FALTANTES";
                    return false;
                }

                // Obtener estado y municipio del CP
                $datos_codigo_postal = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_CODIGO_POSTAL",
                    ["ESTADO", "MUNICIPIO"],
                    ["CLAVE" => $cliente["CODIGO_POSTAL"], "LIMIT" => 1]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDS-000003 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                // Colonias por CP
                $colonias_cp = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_COLONIAS",
                    ["CLAVE"],
                    ["CODIGO_POSTAL" => $cliente["CODIGO_POSTAL"]]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDS-000004 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                // Resolver CLAVE_COLONIA (si no se envía y hay varias, se usa la primera como en PUT)
                if (is_numeric($cliente["CLAVE_COLONIA"])) {
                    $clave_colonia = $cliente["CLAVE_COLONIA"];
                } else {
                    $clave_colonia = $colonias_cp[0]["CLAVE"] ?? null;
                }

                // Insertar domicilio fiscal
                $database->insert("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "CLAVE_CODIGO_POSTAL" => $cliente["CODIGO_POSTAL"],
                        "CLAVE_MUNICIPIO" => $datos_codigo_postal[0]['MUNICIPIO'],
                        "CLAVE_COLONIA" => $clave_colonia,
                        "CLAVE_ESTADO" => $datos_codigo_postal[0]['ESTADO'],
                        "CLAVE_PAIS" => 'MEX',
                        "VIALIDAD" => $cliente["VIALIDAD"],
                        "TIPO_VIALIDAD" => $cliente["TIPO_VIALIDAD"],
                        "NO_EXTERIOR" => $cliente["NO_EXTERIOR"],
                        "NO_INTERIOR" => $cliente["NO_INTERIOR"],
                        "ENTRE_CALLES" => $cliente["ENTRE_CALLES"],
                    ]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDS-000005 | " . $error_info[1];
                    $mensaje_error = "Error al insertar domicilio fiscal: " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $id_domicilio_insert = $database->id();

                // Vincular domicilio fiscal al cliente
                $database->update("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                    ["ID_DOMICILIO_FISCAL_CLIENTE" => $id_domicilio_insert],
                    ["ID" => $id_cliente]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDS-000006 | " . $error_info[1];
                    $mensaje_error = "Error al vincular domicilio fiscal: " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }

            // Insertar régimen fiscal / uso CFDI si se envían
            if (!empty($cliente['REGIMEN_FISCAL']) || !empty($cliente['CFDI'])) {
                $database->insert("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_CLIENTE" => $id_cliente,
                        "CLAVE_REGIMEN_FISCAL" => $cliente['REGIMEN_FISCAL'],
                        "CLAVE_USO_CFDI" => $cliente['CFDI'],
                    ]
                );
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDS-000007 | " . $error_info[1];
                    $mensaje_error = "Error al insertar régimen fiscal: " . $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        
            // ================== INSERTAR CARACTERISTICAS DEL CLIENTE ==================
            if (!empty($cliente["CARACTERISTICAS"]) && is_array($cliente["CARACTERISTICAS"])) {

                foreach ($cliente["CARACTERISTICAS"] as $caracteristica) {

                    if (
                        !isset($caracteristica["valor"]) ||
                        trim($caracteristica["valor"]) === ""
                    ) {
                        continue; // No guardar valores vacíos
                    }

                    $database->insert(
                        "TBL_KUBOTIX_COMERCIO_CLIENTE_CARACTERISTICAS_VALORES",
                        [
                            "ID_CLIENTE" => $id_cliente,
                            "ID_CARACTERISTICA" => $caracteristica["id"],
                            "VALOR" => $caracteristica["valor"],
                            "USUARIO_CREACION" => $USUARIO
                        ]
                    );

                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BDS-000008 | " . $error_info[1];
                        $mensaje_error = "Error al insertar características del cliente: " . $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }

            //Insertar etiquetas si se envían
            //INSERTAR ETIQUETAS INIT
        if (isset($cliente['ETIQUETAS']) && is_array($cliente['ETIQUETAS']) && count($cliente['ETIQUETAS']) > 0) {
            $ids_nuevos = $cliente['ETIQUETAS'];

            // Insertar
            foreach ($ids_nuevos as $id_etiqueta) {
                $data_send = [
                    "ID_CLIENTE" => $id_cliente,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ETIQUETA" => $id_etiqueta
                ];
                $existe = $database->has(
                    "TBL_KUBOTIX_ETIQUETAS_CLIENTES",
                    $data_send
                );
                if (!$existe) {
                    $database->insert(
                        "TBL_KUBOTIX_ETIQUETAS_CLIENTES",
                        $data_send
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BDS-000009 | " . $error_info[1];
                        $mensaje_error = "Error en la consulta ". $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }
        }
        //INSERTAR ETIQUETAS END

            $data = ["ID_CLIENTE" => $id_cliente];
            return true;
        }, true);

        if(!$respuesta) {
            // Error
            $response["response"] = "error";
            $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
        } else {
            // OK
            $response["response"] = "success";
            $response["data"] = $data;
        }

    } else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => "INT-001", "MENSAJE" => "Cliente inválido."];
    }

    print_r(json_encode($response));
}, $entidad . "_post_cliente");

// =============== ACTUALIZAR CLIENTE ==================

$router->map('PUT', "$entidad/cliente/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $json = file_get_contents('php://input');
    $cliente = json_decode($json, true);
    $data = array();

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente, &$data)
    {
        if(!$cliente)
        {
            $mensaje_error = "No se recibió los datos del cliente";
            $codigo_error = "SOP0002";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        if(!($database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", ["ID" => $cliente["ID"]])))
        {            
            $mensaje_error = "El registro no se ha podido actualizar, no existe el cliente.";
            $codigo_error = "SOP0003";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        if($cliente["CODIGO_POSTAL"])
        {
            if(!($database->has("TBL_KUBOTIX_FACTURACION_CATALOGO_CODIGO_POSTAL", ["CLAVE" => $cliente["CODIGO_POSTAL"]])))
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
                                                            "CLAVE" => $cliente["CODIGO_POSTAL"],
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
            
            $colonia_codigo_postal = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_COLONIAS",
                                                        [
                                                            "CLAVE"                                                        
                                                        ],
                                                        [
                                                            "CODIGO_POSTAL" => $cliente["CODIGO_POSTAL"]
                                                        ]        
            );
            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDS-000003 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //Verificar si la colonia es unica o existen varias colonias en un mismo codigo postal
            if(is_numeric($cliente["CLAVE_COLONIA"]))
            {
                $clave_colonia = $cliente["CLAVE_COLONIA"];
            }
            else
            {
                $clave_colonia = $colonia_codigo_postal[0]["CLAVE"];
            }

            $id_domicilio_fiscal_cliente = $database->select("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                                                [
                                                                    "ID_DOMICILIO_FISCAL_CLIENTE",                                                        
                                                                ],
                                                                [
                                                                    "ID" => $cliente["ID"],
                                                                    "LIMIT" => 1
                                                                ]            
            );
            $error_info = $database->error();
            if($error_info[2]) 
            {
                $codigo_error = "BDS-000004 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if($id_domicilio_fiscal_cliente[0]["ID_DOMICILIO_FISCAL_CLIENTE"] == NULL)
            {                
                $database->insert("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "CLAVE_CODIGO_POSTAL" => $cliente["CODIGO_POSTAL"],
                                            "CLAVE_MUNICIPIO" => $datos_codigo_postal[0]['MUNICIPIO'],
                                            "CLAVE_COLONIA" => $clave_colonia,
                                            "CLAVE_ESTADO" => $datos_codigo_postal[0]['ESTADO'],
                                            "CLAVE_PAIS" => 'MEX',
                                            "VIALIDAD" => $cliente["VIALIDAD"], 
                                            "TIPO_VIALIDAD" => $cliente["TIPO_VIALIDAD"], 
                                            "NO_EXTERIOR" => $cliente["NO_EXTERIOR"], 
                                            "NO_INTERIOR" => $cliente["NUMERO_INTERIOR"], 
                                            "ENTRE_CALLES" => $cliente["ENTRE_CALLES"],                                                                 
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
                $id_domicilio_insert = $database -> id();

                $data = $database->update("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                            [
                                                "ID_DOMICILIO_FISCAL_CLIENTE" => $id_domicilio_insert,                                                
                                            ],
                                            [
                                                "ID" => $cliente["ID"]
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
            }
            else
            {
                $id_domicilio_insert = $id_domicilio_fiscal_cliente[0]["ID_DOMICILIO_FISCAL_CLIENTE"];

                $data = $database->update("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "CLAVE_CODIGO_POSTAL" => $cliente["CODIGO_POSTAL"],
                                                    "CLAVE_MUNICIPIO" => $datos_codigo_postal[0]['MUNICIPIO'],
                                                    "CLAVE_COLONIA" => $clave_colonia,
                                                    "CLAVE_ESTADO" => $datos_codigo_postal[0]['ESTADO'],
                                                    "CLAVE_PAIS" => 'MEX',
                                                    "VIALIDAD" => $cliente["VIALIDAD"], 
                                                    "TIPO_VIALIDAD" => $cliente["TIPO_VIALIDAD"], 
                                                    "NO_EXTERIOR" => $cliente["NO_EXTERIOR"], 
                                                    "NO_INTERIOR" => $cliente["NO_INTERIOR"], 
                                                    "ENTRE_CALLES" => $cliente["ENTRE_CALLES"],  
                                                ],
                                                [
                                                    "ID" => $id_domicilio_insert
                                                ]
                );
                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = "BDS-000007 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta ". $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
        }
        if(!($database->has("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL", ["ID_CLIENTE" => $cliente["ID"]])))
        {
            $database->insert("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CLIENTE" => $cliente["ID"],
                                        "CLAVE_REGIMEN_FISCAL" => $cliente['REGIMEN_FISCAL'],
                                        "CLAVE_USO_CFDI" => $cliente['CFDI'],                                                                                                                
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
            $database->update("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID_CLIENTE" => $cliente["ID"],
                                        "CLAVE_REGIMEN_FISCAL" => $cliente['REGIMEN_FISCAL'],
                                        "CLAVE_USO_CFDI" => $cliente['CFDI'],                                                                                                                
                                    ],
                                    ["ID_CLIENTE" => $cliente["ID"]]
            );
            $error_info = $database->error();
            if ($error_info[2]) 
            {
                $codigo_error = "BDS-000009 | " . $error_info[1];
                $mensaje_error = "Error en la consulta ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        //INSERTAR ETIQUETAS INIT
        if (isset($cliente['ETIQUETAS']) && is_array($cliente['ETIQUETAS']) && count($cliente['ETIQUETAS']) > 0) {
            $ids_nuevos = $cliente['ETIQUETAS'];

            // 1. Archivar etiquetas que ya no están en la lista recibida
            $database->update(
                "TBL_KUBOTIX_ETIQUETAS_CLIENTES",
                ["ARCHIVADO" => 1],
                [
                    "ID_CLIENTE" => $cliente["ID"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ETIQUETA[!]" => $ids_nuevos
                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000009 | " . $error_info[1];
                        $mensaje_error = "Error en la consulta ". $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
            }

            // 2. Desarchivar las que están en la lista recibida y ya existen pero estaban archivadas
            $database->update(
                "TBL_KUBOTIX_ETIQUETAS_CLIENTES",
                ["ARCHIVADO" => 0],
                [
                    "ID_CLIENTE" => $cliente["ID"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ETIQUETA" => $ids_nuevos
                ]
            );
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000009 | " . $error_info[1];
                        $mensaje_error = "Error en la consulta ". $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
            }

            // 3. Insertar las que no existen aún para este cliente
            foreach ($ids_nuevos as $id_etiqueta) {
                $data_send = [
                    "ID_CLIENTE" => $cliente["ID"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_ETIQUETA" => $id_etiqueta
                ];
                $existe = $database->has(
                    "TBL_KUBOTIX_ETIQUETAS_CLIENTES",
                    $data_send
                );
                if (!$existe) {
                    $database->insert(
                        "TBL_KUBOTIX_ETIQUETAS_CLIENTES",
                        $data_send
                    );
                    $error_info = $database->error();
                    if ($error_info[2]) {
                        $codigo_error = "BDS-000009 | " . $error_info[1];
                        $mensaje_error = "Error en la consulta ". $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                }
            }
        }
        //INSERTAR ETIQUETAS END
        
        $cliente["TELEFONO_2"] = isset($cliente["TELEFONO_2"]) ? $cliente["TELEFONO_2"] : null;
        // Si no viene status, forzar NULL real
        if (empty($cliente["ID_STATUS_CLIENTE"])) {
            $cliente["ID_STATUS_CLIENTE"] = null;
        }


        $data = $database->update("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "NOMBRE" => $cliente["NOMBRE"],
                                                "CLAVE" => $cliente["CLAVE"],
                                                "RFC" => $cliente["RFC"],
                                                "DIRECCION" => $cliente["DIRECCION"],
                                                "TELEFONO_1" => $cliente["TELEFONO_1"],
                                                "TELEFONO_2" => $cliente["TELEFONO_2"],
                                                "EMAIL" => $cliente["EMAIL"],
                                                "RAZON_SOCIAL" => $cliente["RAZON_SOCIAL"],
                                                "BANCO" => $cliente["BANCO"],
                                                "NO_CUENTA" => $cliente["NO_CUENTA"],
                                                "CLABE_INTERBANCARIA" => $cliente["CLABE_INTERBANCARIA"],
                                                "TITULAR" => $cliente["TITULAR"],
                                                "ID_STATUS_CLIENTE" => $cliente["ID_STATUS_CLIENTE"]
                                            ],
                                            [
                                                "ID" => $cliente["ID"]
                                            ]
        );
        $error_info = $database->error();
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000010 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        // ================= CARACTERISTICAS CRM =================
        global $USUARIO;
        // Eliminar características actuales del cliente si se encuentran vacios 
        foreach ($cliente["CARACTERISTICAS"] as $caracteristica) {
            if (!isset($caracteristica["valor"]) || trim($caracteristica["valor"]) === "") {
                continue;
            }

            // Verificar si ya existe la característica
            $existe = $database->get(
                "TBL_KUBOTIX_COMERCIO_CLIENTE_CARACTERISTICAS_VALORES",
                ["VALOR"],
                [
                    "ID_CLIENTE" => $cliente["ID"],
                    "ID_CARACTERISTICA" => $caracteristica["id"],
                    "ARCHIVADO" => 0
                ]
            );

            if ($existe) {
                // Si el valor cambió, actualizamos
                if ($existe["VALOR"] !== $caracteristica["valor"]) {
                    $database->update(
                        "TBL_KUBOTIX_COMERCIO_CLIENTE_CARACTERISTICAS_VALORES",
                        [
                            "VALOR" => $caracteristica["valor"],
                            "USUARIO_ACTUALIZACION" => $USUARIO,
                            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
                        ],
                        [
                            "ID_CLIENTE" => $cliente["ID"],
                            "ID_CARACTERISTICA" => $caracteristica["id"]
                        ]
                    );
                }
            } else {
                // Si no existe, insertamos
                $database->insert(
                    "TBL_KUBOTIX_COMERCIO_CLIENTE_CARACTERISTICAS_VALORES",
                    [
                        "ID_CLIENTE" => $cliente["ID"],
                        "ID_CARACTERISTICA" => $caracteristica["id"],
                        "VALOR" => $caracteristica["valor"],
                        "USUARIO_CREACION" => $USUARIO
                    ]
                );
            }
        }            
        return true;
    }, true);    
    if ($respuesta)
    {
        $response = [
            "response"=>"success", 
            "title" => "¡Datos actualizados!", 
            "message"=>"Los datos del cliente fueron actualizados correctamente.",            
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
                                    "RUTA_SERVICIO" => "GET::/cliente_by_id/",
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
                            "title" => "¡Falló al actualizar!",
                            "message" => "No se pudo actualizar la información del cliente. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Falló al actualizar!",
                            "message" => "No se pudo actualizar la información del cliente. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }
    print_r(json_encode($response));
}, $entidad . "_update_cliente");


// =============== ELIMINAR BY ID ====================

$router->map('PUT', "$entidad/eliminar/cliente/", function () {
    global $database, $INSTANCIA;

    $json = file_get_contents('php://input');
    $cliente = json_decode($json, true);

    if ($cliente) {

        if (!($database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES",
            ["ID" => $cliente["ID"]]
        ))) {
            $codigo_error = "INT-002";
            $mensaje_error = "El registro no se ha podido eliminar";
        } else {

            $database->action(function ($database) use (&$INSTANCIA, &$cliente, &$codigo_error, &$mensaje_error, &$data) {

                $cliente["TELEFONO_2"] = isset($cliente["TELEFONO_2"]) ? $cliente["TELEFONO_2"] : null;

                $data = $database->update(
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES",
                    ["ARCHIVADO" => 1],
                    ["ID" => $cliente["ID"]]
                );

                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }, true);
        }
    } else {
        $codigo_error = "INT-001";
        $mensaje_error = "Cliente inválido.";
    }


    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }


    print_r(json_encode($response));
}, $entidad . "_delete_cliente");

//GET ALL CONTACTOS BY ID
$router->map( 'GET', "$entidad/contactos/", function(){
    global $database, $INSTANCIA, $USUARIO;    
    //Lectura de parámetros de filtrado
    $id_cliente = $_REQUEST["id_cliente"];
    $busqueda = $_REQUEST["busqueda"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_COMERCIAL_CLIENTE_CONTACTOS.ID_CLIENTE" => $id_cliente,
        "TBL_KUBOTIX_COMERCIAL_CLIENTE_CONTACTOS.ARCHIVADO" => "0",
        "ORDER" => ["TBL_KUBOTIX_COMERCIAL_CLIENTE_CONTACTOS.ID" => "DESC"]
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

    $lista_contactos = $database->select(  "TBL_KUBOTIX_COMERCIAL_CLIENTE_CONTACTOS","*",$where);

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

//INSERT CONTACTO
$router->map( 'POST', "$entidad/contacto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $contacto = file_get_contents('php://input');
    $contacto = json_decode($contacto, true);

    $id_contacto = 0;
    $codigo_error = "";
    $mensaje_error = "";

    $respuesta = $database->action(function($database) use ($contacto, &$id_contacto, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO) 
    {
        $resultado = $database -> insert(   "TBL_KUBOTIX_COMERCIAL_CLIENTE_CONTACTOS",
                                                [
                                                    "ID_CLIENTE" => $contacto["ID_CLIENTE"],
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

//UPDATE CONTACTO BY_ID
$router->map( 'PUT', "$entidad/contacto/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $contacto = file_get_contents('php://input');
    $contacto = json_decode($contacto, true);

    $codigo_error = "";
    $mensaje_error = "";

    if (!($database->has("TBL_KUBOTIX_COMERCIAL_CLIENTE_CONTACTOS", ["ID" => $contacto["ID"], "ID_CLIENTE" => $contacto["ID_CLIENTE"], "ARCHIVADO" => "0"])))
    {
        $codigo_error = "INT-001";
        $mensaje_error = "El contacto con ID: " . $contacto["ID"] . " no existe o ha sido eliminada anteriormente.";
    }
    else
    {
        $respuesta = $database->action(function($database) use ($contacto, &$codigo_error, &$mensaje_error, $USUARIO) 
        {
            $resultado = $database -> update(   "TBL_KUBOTIX_COMERCIAL_CLIENTE_CONTACTOS",
                                                    [
                                                        "NOMBRE" => $contacto["NOMBRE"],
                                                        "EMAIL" => $contacto["EMAIL"],
                                                        "PUESTO" => $contacto["PUESTO"],
                                                        "TELEFONO" => $contacto["TELEFONO"],
                                                        "USUARIO_ACTUALIZACION" => $USUARIO,
                                                    ],
                                                    [
                                                        "ID" => $contacto["ID"],
                                                        "ID_CLIENTE" => $contacto["ID_CLIENTE"],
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
        $resultado = $database -> update( "TBL_KUBOTIX_COMERCIAL_CLIENTE_CONTACTOS",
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

//GET DETALLE DE PRODUCTOS POR COBRAR EN INGRESO
$router->map( 'GET', "$entidad/detalle_productos_para_egreso/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $id_cuenta = $_REQUEST["id_cuenta"];
    $codigo_error = "";
    $mensaje_error = "";
    $cuenta_db = $database -> get("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_PAGAR", "*",
                                    [
                                        "ID" => $id_cuenta,
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => "0"
                                    ]
                                );
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    elseif(!$cuenta_db)
    {
        $codigo_error = "INT-001";
        $mensaje_error = "Esta cuenta no existe o estás intentando acceder por un medio no oficial, estaremos monitoreando tu actividad";
    }
    else
    {
        $data = $database->select(  "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE",
                                    [
                                        "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                        "[>]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE" => ["ID_PRODUCTO" => "ID_PRODUCTO"],
                                        "[>]TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE"  => [ "TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID" => "ID_PRODUCTO_SALIDA",
                                                                                                    "AND" => [  
                                                                                                                "TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.FECHA_CREACION[>=]" =>  $cuenta_db["FECHA_CREACION"]    
                                                                                                            ]
                                                                                                      
                                                                                                ]
                                    ],
                                    [
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID(ID_DETALLE_ENTRADA)",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                        "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL",
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA",
                                        "PIEZAS_PAGABLES" => Medoo\Medoo::raw("COALESCE(SUM(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS), 0 ) "),
                                    ],
                                    [
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_ORDEN_ENTRADA" => $cuenta_db["ID_ORDEN_ENTRADA"],
                                        "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_INSTANCIA" => $INSTANCIA,
                                        "GROUP" => [
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.ID_PRODUCTO",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU",
                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.CANTIDAD_RECIBIDA",
                                            "TBL_KUBOTIX_COMPRAS_ORDEN_ENTRADA_DETALLE.COSTO_INDIVIDUAL"
                                        ]
                                    ]
        );
        //$QRDETALLE = $database -> last();
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
        else
        {
            $consultas = array();
            foreach ($data as $key => $producto)
            {
                $piezas_vendidas_pv = 0; $piezas_pagadas = 0;
                $piezas_vendidas_pv = $database-> get(  "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN",
                                                        [
                                                            "[><]TBL_KUBOTIX_POS_VENTAS_DETALLADAS" => ["ID" => "ID_PRODUCTO_ALMACEN"]
                                                        ],
                                                        [
                                                            "PIEZAS_VENDIDAS" => Medoo\Medoo::raw("COALESCE(SUM(TBL_KUBOTIX_POS_VENTAS_DETALLADAS.CANTIDAD), 0)"),
                                                        ],
                                                        [
                                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => $producto["ID_PRODUCTO"],
                                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN" => $cuenta_db["ID_ALMACEN"],
                                                            "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.FECHA_CREACION[>=]" => $cuenta_db["FECHA_CREACION"],
                                                            "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_INSTANCIA" => $INSTANCIA
                                                        ]
                )["PIEZAS_VENDIDAS"];
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    break;
                }
                //$consultas[$key]["C1"] = $database-> last();
                //$consultas[$key]["PVPV"] = $piezas_vendidas_pv;
                $piezas_pagadas = $database->get(  "TBL_KUBOTIX_CONTABILIDAD_EGRESO_ENTRADA_DETALLE",
                                                    [
                                                        "PIEZAS_PAGADAS" => Medoo\Medoo::raw("COALESCE(SUM(PIEZAS_PAGADAS), 0)"),
                                                    ],
                                                    [
                                                        "ID_ORDEN_ENTRADA" => $cuenta_db["ID_ORDEN_ENTRADA"],
                                                        "ID_PRODUCTO_ENTRADA" => $producto["ID_DETALLE_ENTRADA"],
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
                )["PIEZAS_PAGADAS"];
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    break;
                }
                //$consultas[$key]["C2"] = $database-> last();
                //$consultas[$key]["PP"] = $piezas_pagadas;
                $data[$key]["PAGADOS"] = intval( $piezas_pagadas);
                $data[$key]["POR_PAGAR"] = intval($producto["CANTIDAD_RECIBIDA"]) - intval( $piezas_pagadas);
                $data[$key]["PIEZAS_PAGABLES"] += (intval($piezas_vendidas_pv) - intval( $piezas_pagadas));
                if($data[$key]["POR_PAGAR"] < 0 )
                    $data[$key]["POR_PAGAR"] = 0;
                if($data[$key]["PIEZAS_PAGABLES"] < 0)
                    $data[$key]["PIEZAS_PAGABLES"] = 0;
                if($data[$key]["PIEZAS_PAGABLES"] > $data[$key]["POR_PAGAR"])
                {
                    $data[$key]["PIEZAS_PAGABLES"] = $data[$key]["POR_PAGAR"];
                }
                $data[$key]["SUGERENCIA_PIEZAS_PAGAR"] = $data[$key]["PIEZAS_PAGABLES"];
                $data[$key]["SUBTOTAL"] = $data[$key]["PIEZAS_PAGABLES"] * $data[$key]["COSTO_INDIVIDUAL"];
            }
        }
    }
    if($mensaje_error == "")
    {
        $response = ["response"=>"success", "title" => "¡Permiso concedido!",
                    "data"=>$data];
    }
    else
    {
        $response = ["response"=>"error", "title" => "¡Error durante la carga de productos para detallar egreso!",
                    "message"=>"Te redirigiremos a la vista principal de las cuentas para que intentes nuevamente registrar un egreso: <strong>".
                                $codigo_error."</strong> <br>Mensaje: ".$mensaje_error.
                                ".<br><br><strong>Contacte a su administrador y pruebe entrar nuevamente desde el menú de cuentas por cobrar</strong>"];
    }
    
    print_r(json_encode($response));
}, $entidad."_get_detalle_productos_para_egreso");


// ******************************************************************************************
// **************************** ESTADISTICAS PERFIL CLIENTE *********************************
// ******************************************************************************************

// ==================== ANÁLISIS VENTAS UNIDAD POR MES ===================== 
$router->map('GET', "$entidad/cliente/compras_unidad_x_mes/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_cliente = $_REQUEST["id_cliente"];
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
                                            COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) CANTIDAD,
                                            COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA) , 0) TOTAL
                                            
                                        FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA
                                        INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('COMPLETADA', 'ENVIADA') 
                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                            
                                        INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA 
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0 
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                            
                                        INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0 
                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                            
                                        WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = " . $database->quote($id_cliente) . "
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION >= " . $database->quote($fecha_incial) . "
                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION <= " . $database->quote($fecha_final) . "
        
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
        $response["title"] = "Error al buscar resumen de compras unidad por mes";
        $response["message"] = ["No se pudo generar un resumen de compras unidad por mes debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    //$response["CONSULTAS"] = $qr;
    print_r(json_encode($response));

}, $entidad . "get_compras_unidad_x_mes_by_id_cliente");

// ==================== ANÁLISIS PROVEEDORES DE LOS QUE MÁS SE LE HAN VENDIDO PRODUCTOS===================== 
$router->map('GET', "$entidad/cliente/proveedores_mas_ventas/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_cliente = $_REQUEST["id_cliente"];

    $proveedores_mas_ventas = $database -> query("SELECT
                                                    TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE PROVEEDOR,
                                                    COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) CANTIDAD_PRODUCTOS,
                                                    COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA) , 0) SUBTOTAL
                                                    
                                                FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA
                                                
                                                INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('COMPLETADA', 'ENVIADA') 
                                                    AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                    
                                                INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA 
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0 
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                    
                                                INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0 
                                                    AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                    
                                                INNER JOIN TBL_KUBOTIX_COMPRAS_PROVEEDORES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID
                                                    AND TBL_KUBOTIX_COMPRAS_PROVEEDORES.ARCHIVADO = 0
                                                    AND TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                    
                                                WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = " . $database->quote($id_cliente) . "
                                                    AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                                    
                                                GROUP BY TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE
                                                    
                                                ORDER BY CANTIDAD_PRODUCTOS DESC, PROVEEDOR ASC
                                                    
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

        $data["PROVEEDORES"] = array_column($proveedores_mas_ventas, "0");
        $data["TOTALES_PRODUCTOS"] = array_column($proveedores_mas_ventas, "1");
        $data["TOTALES_MONEDA"] = array_column($proveedores_mas_ventas, "2");
        $response["data"] = $data;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la estadística";
        $response["message"] = ["No se pudieron encontrar los clientes de más compras al proveedor: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_proveedores_mas_ventas_x_cliente");

// ==================== ANÁLISIS PRODUCTOS MÁS COMPRADOS POR EL CLIENTE ===================== 
$router->map('GET', "$entidad/cliente/productos_mas_comprados/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_cliente = $_REQUEST["id_cliente"];

    $productos_mas_comprados = $database -> query(" SELECT
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                        COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) CANTIDAD_PRODUCTOS
                                                        
                                                    FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA
                                                    
                                                    INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                        AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('COMPLETADA', 'ENVIADA') 
                                                        AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                    
                                                    INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA 
                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0 
                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                    
                                                    INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0 
                                                        AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                    
                                                    WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = " . $database->quote($id_cliente) . "
                                                        AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                                    
                                                    GROUP BY
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                        TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO
                                                    
                                                    ORDER BY CANTIDAD_PRODUCTOS DESC, NOMBRE_PRODUCTO ASC
                                                    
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

}, $entidad . "get_productos_mas_comprados_x_cliente");

// ==================== GET PRODUCTOS COMPRADOS CON PROVEEDORES  ===================== 
$router->map('GET', "$entidad/cliente/productos_x_cliente/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_cliente = $_REQUEST["id_cliente"];

    $busqueda = $_REQUEST["busqueda"];
    $id_proveedor = $_REQUEST["id_proveedor"];
    $fecha_inicial = $_REQUEST["fecha_inicial"];
    $fecha_final = $_REQUEST["fecha_final"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = "";
    if($busqueda && $busqueda != 'null' && $busqueda != 'null' ) {
        $where .= " AND (TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") . " OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . ")";
    }

    if($id_proveedor && $id_proveedor != 'null' && $id_proveedor != 'null' ) {
        $where .= " AND TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID = " . $database->quote($id_proveedor);
    }

    if($fecha_inicial && $fecha_incial != 'null' && $fecha_inicial != '' ) {
        $where .= " AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION >= " . $database->quote($fecha_inicial);
    }

    if($fecha_final && $fecha_final != 'null' && $fecha_final != '' ) {
        $where .= " AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION <= " . $database->quote($fecha_final);
    }

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $productos_cliente_proveedor = $database -> query("SELECT
                                                            TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE PROVEEDOR,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) - COALESCE(SUM(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA), 0) as CANTIDAD_PRODUCTOS,
                                                            COALESCE(SUM(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA), 0) - COALESCE(SUM(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.COSTO_UNIDADES_DEVUELTAS), 0) as SUBTOTAL
                                                        FROM TBL_KUBOTIX_VENTAS_ORDEN_SALIDA
                                                        INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('COMPLETADA', 'ENVIADA')
                                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                        INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                        INNER JOIN TBL_KUBOTIX_INVENTARIO_PRODUCTOS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                        INNER JOIN TBL_KUBOTIX_COMPRAS_PROVEEDORES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID
                                                            AND TBL_KUBOTIX_COMPRAS_PROVEEDORES.ARCHIVADO = 0
                                                            AND TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID_INSTANCIA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA
                                                        LEFT JOIN (
                                                            SELECT ID_PRODUCTO, ID_ORDEN_SALIDA, SUM(CANTIDAD_DEVUELTA) as CANTIDAD_DEVUELTA, SUM(COSTO_UNIDAD * CANTIDAD_DEVUELTA) as COSTO_UNIDADES_DEVUELTAS
                                                            FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                            GROUP BY ID_PRODUCTO, ID_ORDEN_SALIDA
                                                        ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA
                                                        WHERE TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = " . $database->quote($id_cliente) . "
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                                            " . $where . "
                                                        GROUP BY
                                                            TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO
                                                        ORDER BY NOMBRE_PRODUCTO ASC, CANTIDAD_PRODUCTOS DESC
                                                        " . $limit . "
    ")->fetchAll();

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

}, $entidad . "get_productos_x_cliente_x_proveedor");

// ==================== GET CUENTAS POR COBRAR DE 1 CLIENTE===================== 
$router->map('GET', "$entidad/cliente/cuentas_x_cobrar/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_cliente = $_REQUEST["id_cliente"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = [
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA" => $INSTANCIA,
        "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID" => $id_cliente,
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ARCHIVADO" => "0",
        "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS" => ["CONFIRMADO",  "BORRADOR", "PROCESO"],

        "ORDER" => ["TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.FECHA_CREACION" => "DESC"]
    ];

    if ($pagina != 'null' && $registros_pagina != 'null' ) {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $lista_cuentas = $database->select( 'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR',
                                            [
                                                '[><]TBL_KUBOTIX_COMERCIAL_CLIENTES' => ['ID_CLIENTE' => 'ID'],
                                                '[><]TBL_KUBOTIX_CONTABILIDAD_CATALOGO_TIPOS_CUENTAS' => ['TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_TIPO' => 'ID'],
                                                '[>]TBL_KUBOTIX_VENTAS_ORDEN_SALIDA' => ['TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA' => 'ID'],
                                                
                                            ],
                                            [
                                                'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID',
                                                'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.MONTO_PAGABLE',
                                                'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.SALDO',
                                                'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.STATUS',

                                                "PAGADO" => Medoo\Medoo::raw('TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.MONTO_PAGABLE - TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.SALDO'),

                                                'TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE',
                                                'TBL_KUBOTIX_COMERCIAL_CLIENTES.CLAVE',

                                                'TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO',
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

    $monto_nota_credito = $database->select( 'TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR',
                                            [
                                                '[><]TBL_KUBOTIX_VENTAS_DEVOLUCIONES' => ['TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_ORDEN_SALIDA' => 'ID_ORDEN_SALIDA']
                                            ],
                                            [
                                                "MONTO" => Medoo\Medoo::raw('SUM(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.MONTO)') 
                                            ],
                                            [
                                                "TBL_KUBOTIX_VENTAS_DEVOLUCIONES.FORMA" => "NOTA DE CREDITO",
                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_CLIENTE" => $id_cliente,
                                                "TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR.ID_INSTANCIA" => $INSTANCIA,
                                            ]
    );
    //obtener los saldos de las cuentas por cobrar del cliente cuando estan en proceso obtener el saldo pagable y el saldo por pagar confirmado
    $saldos_en_proceso = $database->select("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", 
                                            [
                                                "saldo_pagable" => Medoo\Medoo::raw("SUM(MONTO_PAGABLE)"),
                                                "saldo_por_pagar" => Medoo\Medoo::raw("SUM(SALDO)"),
                                                "pagado_confirmado" => Medoo\Medoo::raw("SUM(MONTO_PAGABLE - SALDO)"),
                                            ],
                                            [
                                                "ID_CLIENTE" => $id_cliente,
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "STATUS" => "PROCESO"
                                            ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    //obtener el saldo pagable general y el saldo por pagar general
    $saldos_generales = $database->select("TBL_KUBOTIX_CONTABILIDAD_CUENTAS_POR_COBRAR", 
                                            [
                                                "saldo_pagable" => Medoo\Medoo::raw("SUM(MONTO_PAGABLE)"),
                                                "saldo_por_pagar" => Medoo\Medoo::raw("SUM(SALDO)"),
                                                "pagado_general" => Medoo\Medoo::raw("SUM(MONTO_PAGABLE - SALDO)"),
                                            ],
                                            [
                                                "ID_CLIENTE" => $id_cliente,
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "STATUS"=> ["CONFIRMADO",  "BORRADOR", "PROCESO"]
                                            ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }
    $nota_credito = floatval($monto_nota_credito[0]["MONTO"]);

    $data = [
                "TOTAL_GENERAL" => floatval($saldos_generales[0]["saldo_pagable"]) - floatval($nota_credito),
                "POR_COBRAR_GENERAL" => floatval($saldos_generales[0]["saldo_por_pagar"]) - floatval($nota_credito),
                "COBRADO_GENERAL" => floatval($saldos_generales[0]["pagado_general"]) - floatval($nota_credito),

                "TOTAL_CONFIRMADO" => floatval($saldos_en_proceso[0]["saldo_pagable"]) - floatval($nota_credito),
                "POR_COBRAR_CONFIRMADO" => floatval($saldos_en_proceso[0]["saldo_por_pagar"]) - floatval($nota_credito),
                "COBRADO_CONFIRMADO" => floatval($saldos_en_proceso[0]["pagado_confirmado"]) - floatval($nota_credito),

                "MONTO_NOTA_CREDITO" => floatval($nota_credito),

                "LISTA_CUENTAS" => $lista_cuentas,
            ];


    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
        $response["NUM_CUENTAS"] = $num_cuentas;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al buscar cuentas por cobrar";
        $response["message"] = ["No se pudieron encontrar cuentas por cobrar debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_all_cuentas_x_cobrar_by_id_cliente");

// ===========BUSCADOR DE REMISIONES/ORDENES (COLOCACIÓN) POR PRODUCTOS ================
$router->map('GET', "$entidad/cliente/colocacion_x_producto/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_cliente = $_REQUEST["id_cliente"];

    $busqueda = $_REQUEST["busqueda"];

    //Lectura de parámetros de límites de paginación (tablas)
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    //Implementación dinámica de condiciones de la consulta
    $where = "";
    if($busqueda && $busqueda != 'null' && $busqueda != 'null' ) {
        $where .= " AND (TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU LIKE " . $database->quote("%%".$busqueda."%%") . " OR TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO LIKE " . $database->quote("%%".$busqueda."%%") . ")";
    }

    $limit = "";
    if($pagina &&  $registros_pagina && $pagina != 'null' && $registros_pagina != 'null' ) {
        $limit .= ("LIMIT " . (($pagina - 1) * $registros_pagina) . " , " . $registros_pagina);
    }

    $productos_cliente_orden = $database -> query("     SELECT
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID ID_ORDEN_VENTA,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO CODIGO_ORDEN_VENTA,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            (TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA) CANTIDAD_ENVIADA_ABSOLUTA,
                                                            COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) CANTIDAD_DEVUELTA_ABSOLUTA,

                                                            SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0)) COBRADOS,
                                                            
                                                            (
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA  - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)
                                                                - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0))
                                                            ) COBRABLES,
                                                            
                                                            DATE_FORMAT(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION, '%d-%m-%Y a las %h:%i %p') FECHA_CREADA
                                                            
                                                        FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS

                                                        LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0

                                                        INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0

                                                        INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('ENVIADA', 'COMPLETADA')

                                                        LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0

                                                        LEFT JOIN (
                                                            SELECT ID_PRODUCTO, ID_ORDEN_SALIDA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as CANTIDAD_DEVUELTA
                                                            FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                            WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                            GROUP BY ID_PRODUCTO, ID_ORDEN_SALIDA
                                                        ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA

                                                        WHERE 
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = " . $database->quote($id_cliente) . "
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "
                                                            " . $where . "

                                                        GROUP BY
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA
                                                        
                                                        HAVING COBRABLES >= 0 AND CANTIDAD_ENVIADA_ABSOLUTA > 0
                                                        
                                                        ORDER BY 
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION ASC

                                                        " . $limit . "
    ")->fetchAll();

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $productos_cliente_orden;
        $response["NUM_RESULTADOS"] = count($productos_cliente_orden);
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la estadística";
        $response["message"] = ["No se pudieron encontrar los clientes de más compras al proveedor: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_ordenes_x_producto_colocado");

$router->map('GET', "$entidad/cliente/colocacion_x_producto/excel/", function () {
    global $database, $INSTANCIA;

    //Lectura de parámetros de filtrado
    $id_cliente = $_REQUEST["id_cliente"];

    $productos_cliente_orden = $database -> query(" SELECT
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID ID_ORDEN_VENTA,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO CODIGO_ORDEN_VENTA,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_COMPRAS_PROVEEDORES.NOMBRE NOMBRE_PROVEEDOR,
                                                            (TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA) CANTIDAD_ENVIADA_ABSOLUTA,
                                                            COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0) CANTIDAD_DEVUELTA_ABSOLUTA,

                                                            SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0)) COBRADOS,
                                                            
                                                            SUM(
                                                                COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0) 
                                                                * COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.COSTO_PIEZA, 0)
                                                            ) SUBTOTAL_COBRADO,

                                                            (
                                                                TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)
                                                                - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0))
                                                            ) COBRABLES,
                                                            
                                                            (
                                                                (
                                                                    TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA - COALESCE(TBL_KUBOTIX_VENTAS_DEVOLUCIONES.CANTIDAD_DEVUELTA, 0)
                                                                    - SUM(COALESCE(TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.PIEZAS_COBRADAS, 0))
                                                                ) 
                                                                * TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.COSTO_INDIVIDUAL
                                                            ) SUBTOTAL_POR_COBRAR,
                                                            
                                                            DATE_FORMAT(TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION, '%d-%m-%Y a las %h:%i %p') FECHA_CREADA
                                                            
                                                        FROM TBL_KUBOTIX_INVENTARIO_PRODUCTOS
                                                        
                                                        INNER JOIN TBL_KUBOTIX_COMPRAS_PROVEEDORES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PROVEEDOR = TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID
                                                            AND TBL_KUBOTIX_COMPRAS_PROVEEDORES.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            
                                                        LEFT JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_PRODUCTO
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0
                                                        
                                                        INNER JOIN TBL_KUBOTIX_VENTAS_ORDEN_SALIDA ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_ORDEN_SALIDA = TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ARCHIVADO = 0
                                                        
                                                        INNER JOIN TBL_KUBOTIX_ORDENES_CATALOGO_STATUS ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.STATUS = TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID
                                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_ORDENES_CATALOGO_STATUS.NOMBRE IN ('ENVIADA', 'COMPLETADA')
                                                        
                                                        LEFT JOIN TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE ON TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID = TBL_KUBOTIX_CONTABILIDAD_INGRESO_SALIDA_DETALLE.ID_PRODUCTO_SALIDA
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ID_INSTANCIA = TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_INSTANCIA
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.ARCHIVADO = 0

                                                        LEFT JOIN (
                                                            SELECT ID_PRODUCTO, ID_ORDEN_SALIDA, COALESCE(SUM(CANTIDAD_DEVUELTA), 0) as CANTIDAD_DEVUELTA
                                                            FROM TBL_KUBOTIX_VENTAS_DEVOLUCIONES
                                                            WHERE STATUS != 'CANCELADA' AND STATUS != 'CREADA' AND ARCHIVADO = 0
                                                            GROUP BY ID_PRODUCTO, ID_ORDEN_SALIDA
                                                        ) TBL_KUBOTIX_VENTAS_DEVOLUCIONES ON TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_PRODUCTO AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID = TBL_KUBOTIX_VENTAS_DEVOLUCIONES.ID_ORDEN_SALIDA
                                                        
                                                        WHERE 
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_CLIENTE = " . $database->quote($id_cliente) . "
                                                            AND TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID_INSTANCIA = " . $database->quote($INSTANCIA) . "

                                                        GROUP BY
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.ID,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.CODIGO_INTERNO,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.SKU,
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA_DETALLE.CANTIDAD_ENVIADA
                                                        
                                                        HAVING COBRABLES >= 0 AND CANTIDAD_ENVIADA_ABSOLUTA > 0
                                                        
                                                        ORDER BY 
                                                            TBL_KUBOTIX_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO,
                                                            TBL_KUBOTIX_VENTAS_ORDEN_SALIDA.FECHA_ELABORACION ASC

                                                        " . $limit . "
    ")->fetchAll();

    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $productos_cliente_orden;
        $response["NUM_RESULTADOS"] = count($productos_cliente_orden);
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la estadística";
        $response["message"] = ["No se pudieron encontrar los clientes de más compras al proveedor: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_ordenes_x_producto_colocado_excel");

// =========== GET Ventas externas - Productos más Vendidos ================
$router->map('GET', "$entidad/cliente/ventas_externas/productos_mas_vendidos/", function() {
    global $database, $INSTANCIA;

    // Variables de query params
    $id_cliente = $_REQUEST["id_cliente"];
    $filtro_productos = $_REQUEST["filtro_productos"];

    $codigo_error = null;
    $mensaje_error = null;

    $respuesta = $database->action(function ($database) use ($id_cliente, $filtro_productos, $INSTANCIA, &$codigo_error, &$mensaje_error, &$ventas_mas_vendidos)
    {
        $where = [
            'TBL_KUBOTIX_VENTAS_EXTERNAS.ID_CLIENTE' => $id_cliente,
            'TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA' => $INSTANCIA,
            "GROUP" => "TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO",
            "ORDER" => ["TOTAL_VENTAS" => "DESC"],
            "LIMIT" => 5
        ];
        if (!empty($filtro_productos)) {
            $where["TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO"] = $filtro_productos;
        }

        $ventas_mas_vendidos = $database->select('TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS', 
                                                    [
                                                        '[><]TBL_KUBOTIX_VENTAS_EXTERNAS' => ['ID_VENTAS' => 'ID']
                                                    ], 
                                                    [
                                                        'TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.PRODUCTO',
                                                        'TOTAL_VENTAS' => Medoo\Medoo::raw('SUM(TBL_KUBOTIX_VENTAS_EXTERNAS_DETALLADAS.CANTIDAD)')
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

    if ($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $ventas_mas_vendidos;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la solicitud";
        $response["message"] = "No se pudieron encontrar los productos más vendidos debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));    
}, $entidad . "_get_ventas_externas_productos_mas_vendidos");

// =========== GET Ventas externas - Recaudación mensual ================
$router->map('GET', "$entidad/cliente/ventas_externas/recaudacion_mensual/", function() {
    global $database, $INSTANCIA;
    $id_cliente = $_REQUEST["id_cliente"];
    $filtro_meses = $_REQUEST["filtro_meses"];

    $codigo_error = null;
    $mensaje_error = null;

    $respuesta = $database->action(function ($database) use ($id_cliente, $filtro_meses, $INSTANCIA, &$ventas_x_mes, &$codigo_error, &$mensaje_error)
    {
        $where = "  WHERE
                        TBL_KUBOTIX_VENTAS_EXTERNAS.ID_CLIENTE = " . $database->quote($id_cliente)."
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.ID_INSTANCIA = " .$INSTANCIA."
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.ARCHIVADO = 0
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO IS NOT NULL
                        AND TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO != '0000-00-00 00:00:00'";

        if (!empty($filtro_meses))
            $where .= " AND MONTHNAME(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO) IN ('" . implode("','", $filtro_meses) . "')";

        $where .= "GROUP BY 
                        YEAR(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO), MONTH(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO)
                    ORDER BY 
                        YEAR(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO), MONTH(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO);";

        $ventas_x_mes = $database->select('TBL_KUBOTIX_VENTAS_EXTERNAS',
                                            [
                                                'ANIO' => Medoo\Medoo::raw('YEAR(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO)'),
                                                'MES' => Medoo\Medoo::raw('UPPER(MONTHNAME(TBL_KUBOTIX_VENTAS_EXTERNAS.FECHA_MOVIMIENTO))'),
                                                'TOTAL_VENDIDO' => Medoo\Medoo::raw('SUM(TBL_KUBOTIX_VENTAS_EXTERNAS.MONTO)')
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
        

        return true;
    }, true);

    if ($respuesta)
    {
        $response["response"] = "success";
        $response["data"] = $ventas_x_mes;
    } 
    else {
        $response["response"] = "error";
        $response["title"] = "Error al procesar la solicitud";
        $response["message"] = "No se pudieron encontrar los productos más vendidos debido a un error interno: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>";
    }

    print_r(json_encode($response));
}, $entidad . "_get_ventas_externas_recaudacion_mensual");


// ******************************************************************************************
// **************************** GESTION DE IMPUESTOS DEL CLIENTE ****************************
// ******************************************************************************************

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
            $codigo_error = "BDS-000011 | " . $error_info[1];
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
            $codigo_error = "SOP0005";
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
                            "title" => "Error en la obtención del catálogo del CFDI",
                            "message" => "No se pudo obtener el CFDI. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }        
    print_r(json_encode($response));
},$entidad."get_cfdi_by_regimen");

// ==================== GET CFDI SEGÚN REGIMEN FISCAL PARA FACTURACION ===================== 
$router->map('GET', "$entidad/domicilio_by_codigo_postal/", function () {
    global $database, $INSTANCIA, $USUARIO;
    $data_colonia = array();
    $data_direccion = array();
    $codigo_postal = $_REQUEST["codigo_postal"];
    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";
    $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data_colonia, &$data_direccion, &$codigo_postal)
    {
        if(!$codigo_postal)
        {
            $mensaje_error = "No se recibió el código postal";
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
                                                        "CLAVE" => $codigo_postal,
                                                        "LIMIT" => 1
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
        if($datos_codigo_postal[0]["MUNICIPIO"] == NULL)
        {
            $codigo_error = "SOP0007";
            $mensaje_error ="No se encontró el municipio.";
            $tipo_error = "PARAMETROS FALTANTES";
            return false;
        }
        $data_colonia = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_COLONIAS",
                                            [
                                                "CLAVE",
                                                "NOMBRE_ASENTAMIENTO",                                                        
                                            ],
                                            [
                                                "CODIGO_POSTAL" => $codigo_postal
                                            ]                                            
        );
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000014 | " . $error_info[1];
            $mensaje_error = "Error en la consulta ". $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $data_direccion = $database -> select("TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS", 
                                            [
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MUNICIPIOS" => ["CLAVE" => "CLAVE_ESTADO"]
                                            ], 
                                            [
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS.NOMBRE_ESTADO",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS.CLAVE_PAIS",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_MUNICIPIOS.DESCRIPCION",                                                        
                                                
                                            ],
                                            [
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS.CLAVE" => $datos_codigo_postal[0]["ESTADO"],
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_MUNICIPIOS.CLAVE" => $datos_codigo_postal[0]["MUNICIPIO"],
                                                "LIMIT" => 1
                                            ]                                            
        );
        if ($error_info[2]) 
        {
            $codigo_error = "BDS-000015 | " . $error_info[1];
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
            "message"=>"Código postal.",
            "colonia" => $data_colonia,
            "direccion" => $data_direccion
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
                                    "RUTA_SERVICIO" => "GET::/domicilio_by_codigo_postal/",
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
                            "message" => "No se encontró un domicilio con el código postal proporcionado. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "¡Datos no encontrados!",
                            "message" => "No se encontró un domicilio con el código postal proporcionado. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                        ];
        }
    }
    
    print_r(json_encode($response));
}, $entidad . "domicilio_by_codigo_postal");


// ******************************************************************************************
// **************************** CATALOGO DE CARACTERISTICAS ****************************
// ******************************************************************************************

// =============== OBTENER CATALOGO CARACTERISTICAS ====================

$router->map('GET', "$entidad/catalogo_caracteristicas/obtener_caracteristicas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $busqueda = isset($_REQUEST["busqueda"]) ? $_REQUEST["busqueda"] : "";
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 50;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$caracteristicas, &$total_registros, $busqueda, $pagina, $registros_pagina)
    {

        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];

        if($busqueda != 'null' && $busqueda != '' && $busqueda != null)
        {
            $where_conditions["OR"] = [
                "NOMBRE[~]" => $busqueda,
                "TIPO_MODULO[~]" => $busqueda,
                "DESCRIPCION[~]" => $busqueda
            ];
        }

        $total_registros = $database->count("TBL_KUBOTIX_CATALOGO_CARACTERISTICAS", $where_conditions);

        $where_conditions["LIMIT"] = [(($pagina - 1) * $registros_pagina), $registros_pagina];
        $where_conditions["ORDER"] = ["ID" => "DESC"];

        $caracteristicas = $database->select("TBL_KUBOTIX_CATALOGO_CARACTERISTICAS", "*", $where_conditions);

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
        $total_paginas = $registros_pagina > 0 ? ceil($total_registros / $registros_pagina) : 1;
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los datos correctamente",
                        "data" => $caracteristicas,
                        "total_registros" => $total_registros,
                        "total_paginas" => $total_paginas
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
                                    "RUTA_SERVICIO" => "GET::/catalogo_caracteristicas/obtener_caracteristicas/",
                                    "UBICACION_ARCHIVO" => "kubotix-comercio.php",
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
}, $entidad."_catalogo_caracteristicas_obtener_caracteristicas");

// =============== INSERTAR CATALOGO CARACTERISTICAS ====================

$router->map('POST', "$entidad/catalogo_caracteristicas/insert_caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["TIPO_MODULO", "NOMBRE", "DESCRIPCION"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_caracteristica = file_get_contents("php://input");
    $insert_caracteristica = json_decode($json_caracteristica, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_caracteristica, &$columnas_permitidas, &$other_returns)
    {
        $keys = array_keys($insert_caracteristica);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $insert_caracteristica["ID_INSTANCIA"] = $INSTANCIA;
        $insert_caracteristica["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_KUBOTIX_CATALOGO_CARACTERISTICAS", $insert_caracteristica);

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
        $other_returns["inserted"] = $insert_caracteristica;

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
                                    "RUTA_SERVICIO" => "POST::/catalogo_caracteristicas/insert_caracteristica/",
                                    "UBICACION_ARCHIVO" => "kubotix-comercio.php",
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
}, $entidad."_catalogo_caracteristicas_insert_caracteristica");

// =============== ACTUALIZAR CATALOGO CARACTERISTICAS ====================

$router->map('PUT', "$entidad/catalogo_caracteristicas/update_caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID", "TIPO_MODULO", "NOMBRE", "DESCRIPCION"];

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

        $keys = array_keys($update_caracteristica);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000000 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe = $database->has("TBL_KUBOTIX_CATALOGO_CARACTERISTICAS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_caracteristica["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una característica con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_KUBOTIX_CATALOGO_CARACTERISTICAS",
                                            [
                                                "TIPO_MODULO" => $update_caracteristica["TIPO_MODULO"],
                                                "NOMBRE" => $update_caracteristica["NOMBRE"],
                                                "DESCRIPCION" => $update_caracteristica["DESCRIPCION"]
                                            ],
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
        $other_returns["updated"] = $update_caracteristica;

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
                                    "RUTA_SERVICIO" => "PUT::/catalogo_caracteristicas/update_caracteristica/",
                                    "UBICACION_ARCHIVO" => "kubotix-comercio.php",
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
}, $entidad."_catalogo_caracteristicas_update_caracteristica");

// =============== ELIMINAR CATALOGO CARACTERISTICAS ====================

$router->map('DELETE', "$entidad/catalogo_caracteristicas/delete_caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_KUBOTIX_CATALOGO_CARACTERISTICAS",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una característica con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_KUBOTIX_CATALOGO_CARACTERISTICAS",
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
                                    "RUTA_SERVICIO" => "DELETE::/catalogo_caracteristicas/delete_caracteristica/",
                                    "UBICACION_ARCHIVO" => "kubotix-comercio.php",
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
}, $entidad."_catalogo_caracteristicas_delete_caracteristica");

// =============== OBTENER CARACTERISTICA BY ID ====================

$router->map('GET', "$entidad/catalogo_caracteristicas/get_caracteristica/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id = $_REQUEST["id"];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$caracteristica)
    {
        if(!$id)
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para obtener el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $caracteristica = $database->get("TBL_KUBOTIX_CATALOGO_CARACTERISTICAS", "*",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $id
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

        if(!$caracteristica)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una característica con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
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
                        "data" => $caracteristica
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
                                    "RUTA_SERVICIO" => "GET::/catalogo_caracteristicas/get_caracteristica/",
                                    "UBICACION_ARCHIVO" => "kubotix-comercio.php",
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
}, $entidad."_catalogo_caracteristicas_get_caracteristica");

// ==================== NOTAS DE CLIENTE ===================== 
//Obtener notas cliente
$router->map('GET', "$entidad/consultar_notas/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = "";
    $tipo_error = null;
    $notas = "";

    //Recibir id de cliente
    $id_cliente = $_REQUEST["id"];

    //Comprobar que el cliente existe
    if(!($database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", ["ID"=>$id_cliente, "ARCHIVADO"=>0]))){
        $mensaje_error = "No se recibió el cliente";
        $codigo_error = "SOP0001";
        $tipo_error = "Cliente no existe";
    }else{
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_cliente, &$notas)
        {
            // COnsultar notas
            $notas = $database->get("TBL_KUBOTIX_COMERCIAL_CLIENTES", [
                "NOTAS_CLIENTE"
            ], 
            [
                "ID" => $id_cliente,
                "ARCHIVADO" => 0,
                "ID_INSTANCIA"=>$INSTANCIA
            ]);

            // Validar error SQL
            if($database->error()[2]) {
                $codigo_error = "SQLERROR";
                $tipo_error = "Error SQL";
                $mensaje_error = $database->error()[2];
                return false;
            }

            return true;
        }, true);
        if ($respuesta)
        {
            $response = [
                "response"=>"success", 
                "title" => "Notas consultadas correctamente", 
                "data"=>$notas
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
                                        "RUTA_SERVICIO" => "POSR::/_nota/",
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
                                "message" => "No fue posible consultar las notas. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al consultar las notas",
                                "message" => "No se pudo cargar la información. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }            
        print_r(json_encode($response));
        }
}, $entidad . "consultar_notas");

//Agregar una nota
$router->map('POST', "$entidad/agregar_nota/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = "";
    $tipo_error = null;

    //Recibir id de cliente
    $id_cliente = $_REQUEST["id"];

    //Recibir nota
    $data_nota = file_get_contents('php://input');
    $data_nota = json_decode($data_nota, true);

    $nueva_nota = $data_nota["nota"]?? '';

    //Comprobar que el cliente existe
    if(!($database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", ["ID"=>$id_cliente, "ARCHIVADO"=>0]))){
        $mensaje_error = "No se recibió el cliente";
        $codigo_error = "SOP0001";
        $tipo_error = "Cliente no existe";
    }else{
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_cliente, &$nueva_nota)
        {
            // Actualizar la nota completa
            $database->update("TBL_KUBOTIX_COMERCIAL_CLIENTES", [
                "NOTAS_CLIENTE" => $nueva_nota
            ], [
                "ID" => $id_cliente,
                "ARCHIVADO" => 0,
                "ID_INSTANCIA"=> $INSTANCIA
            ]);

            // Validar error SQL
            if($database->error()[2]) {
                $codigo_error = "BDS-000001";
                $tipo_error = "Error SQL";
                $mensaje_error = $database->error()[2];
                return false;
            }

            return true;
        }, true);
        if ($respuesta)
        {
            $response = [
                "response"=>"success", 
                "title" => "Nota agregada correctamente", 
                "message"=>"Se agregó correctamente la nota"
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
                                        "RUTA_SERVICIO" => "POST::/agregar_nota/",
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
                                "message" => "No se pudo agregar la nota. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al agregar la nota",
                                "message" => "No se pudo cargar la información. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }            
        print_r(json_encode($response));
        }
}, $entidad . "insertar_nota");

// ==================== COMENTARIOS DE CLIENTE ===================== 
//Obtener comentarios por cliente
$router->map('GET', "$entidad/all_comentarios/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = "";
    $tipo_error = null;
    $comentarios = "";

    //Recibir id de cliente
    $id_cliente = $_REQUEST["id"];

    //Comprobar que el cliente existe
    if(!($database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", ["ID"=>$id_cliente, "ARCHIVADO"=>0]))){
        $mensaje_error = "No se recibió el cliente";
        $codigo_error = "SOP0001";
        $tipo_error = "Cliente no existe";
    }else{
        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_cliente, &$comentarios)
        {
            // Consultar comentarios
           $comentarios = $database->select(
                "TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS",
                [
                    "[>]TBL_SUPERADMIN_USUARIOS" => ["USUARIO_CREACION" => "ID"]
                ],
                [
                    "TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS.ID",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS.ID_CLIENTE",
                    "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS.COMENTARIO",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS.USUARIO_CREACION",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS.FECHA_CREACION"
                ],
                [
                    "TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS.ID_CLIENTE" => $id_cliente,
                    "TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS.ARCHIVADO" => 0,
                    "TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS.ID_INSTANCIA" => $INSTANCIA,
                    "ORDER" => ["TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS.FECHA_CREACION" => "DESC"]
                ]
            );

            // Validar error SQL
            if($database->error()[2]) {
                $codigo_error = "BDS-000001";
                $tipo_error = "Error SQL";
                $mensaje_error = $database->error()[2];
                return false;
            }

            return true;
        }, true);
        if ($respuesta)
        {
            // Agregar campo DELETE por cada comentario
            foreach ($comentarios as &$c) {
                $c["DELETE"] = ($c["USUARIO_CREACION"] == $USUARIO) ? 1 : 0;
            }
            $response = [
                "response"=>"success", 
                "title" => "Comentarios consultados correctamente", 
                "data"=>$comentarios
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
                                        "RUTA_SERVICIO" => "GET::/all_comentarios/",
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
                                "message" => "No fue posible consultar los comentarios. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al consultar los comentarios",
                                "message" => "No se pudo cargar la información. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }            
        print_r(json_encode($response));
        }
}, $entidad . "all_comentarios");

//Agregar un comentario
$router->map('POST', "$entidad/agregar_comentario/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = "";
    $tipo_error = null;

    //Recibir id de cliente
    $id_cliente = $_REQUEST["id"];

    //Recibir nota
    $data_comentario = file_get_contents('php://input');
    $data_comentario = json_decode($data_comentario, true);

    $nuevo_comentario = $data_comentario["comentario"]?? '';

    //Comprobar que el cliente existe
    if(!($database->has("TBL_KUBOTIX_COMERCIAL_CLIENTES", ["ID"=>$id_cliente, "ARCHIVADO"=>0]))){
        $mensaje_error = "No se recibió el cliente";
        $codigo_error = "SOP0001";
        $tipo_error = "Cliente no existe";
    }else{
        $respuesta = $database->action(function ($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_cliente, &$nuevo_comentario)
        {
            // Actualizar la nota completa
            $database->insert("TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS", [
                "ID_CLIENTE" => $id_cliente,
                "ID_INSTANCIA" => $INSTANCIA,
                "COMENTARIO" => $nuevo_comentario,
                "USUARIO_CREACION" => $USUARIO,
                "USUARIO_ACTUALIZACION"=> $USUARIO
            ]);

            // Validar error SQL
            if($database->error()[2]) {
                $codigo_error = "BDS-000001";
                $tipo_error = "Error SQL";
                $mensaje_error = $database->error()[2];
                return false;
            }

            return true;
        }, true);
        if ($respuesta)
        {
            $response = [
                "response"=>"success", 
                "title" => "Comentario agregado correctamente", 
                "message"=>"Se agregó correctamente el comentario"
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
                                        "RUTA_SERVICIO" => "POST::/agregar_comentario/",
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
                                "message" => "No se pudo agregar el comentario. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>",
                                "usuario"=> $USUARIO
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al agregar el comentario",
                                "message" => "No se pudo cargar la información. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }            
        print_r(json_encode($response));
        }
}, $entidad . "agregar_comentario");

// Eliminar comentario
$router->map('DELETE', "$entidad/eliminar_comentario/", function(){
    global $database, $INSTANCIA, $USUARIO;
    $codigo_error = null;
    $mensaje_error = "";
    $tipo_error = null;

    //Recibir id de comentario
    $id_comentario = $_REQUEST["id"];

        $respuesta = $database->action(function ($database) use ($INSTANCIA,$USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$id_comentario)
        {
            // Archivar comentario
            $database->update("TBL_KUBOTIX_COMERCIAL_CLIENTE_COMENTARIOS", [
                "ARCHIVADO" => 1,
                "USUARIO_ACTUALIZACION"=>$USUARIO
            ], [
                "ID" => $id_comentario,
                "ID_INSTANCIA"=> $INSTANCIA
            ]);

            // Validar error SQL
            if($database->error()[2]) {
                $codigo_error = "BDS-000001";
                $tipo_error = "Error SQL";
                $mensaje_error = $database->error()[2];
                return false;
            }

            return true;
        }, true);
        if ($respuesta)
        {
            $response = [
                "response"=>"success", 
                "title" => "Comentario eliminado correctamente", 
                "message"=>"Se eliminó correctamente la nota"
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
                                        "RUTA_SERVICIO" => "DELETE::/eliminar_comentario/",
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
                                "message" => "No se pudo eliminar la nota. <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                                "title" => "Error al eliminar la nota",
                                "message" => "No se pudo eliminar la información. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                            ];
            }
        }            
        print_r(json_encode($response));
}, $entidad . "eliminar_comentario");

// =============== CATÁLOGO DE STATUS DE CLIENTE ====================

$router->map('GET', "$entidad/catalogo_status_cliente/", function () {
    global $database, $INSTANCIA;

    $data = $database->select(
        "TBL_KUBOTIX_COMERCIAL_CATALOGO_STATUS",
        [
            "ID",
            "NOMBRE_STATUS",
            "DESCRIPCION"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) {
        $response = [
            "response" => "error",
            "title" => "¡Error al obtener catálogo!",
            "message" => "No se pudo obtener la lista de estados. Error: " . $error_info[2]
        ];
    } else {
        $response = [
            "response" => "success",
            "data" => $data
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_catalogo_status_cliente");



//////////////  ETIQUETAS   //////////////
$router->map('GET', "$entidad/etiquetas/", function () {
    global $database, $INSTANCIA;

    $busqueda = $_REQUEST["busqueda"];
    $pagina = $_REQUEST["pagina"];
    $registros_pagina = $_REQUEST["registros_pagina"];

    $where = [
        "ID_INSTANCIA" => $INSTANCIA,
        "ARCHIVADO" => 0,
        "ORDER" => ["FECHA_CREACION" => "DESC"]
    ];

    if ($busqueda && $busqueda != 'null' && $busqueda != '') {
        $where["OR"] = [
            "NOMBRE_ETIQUETA[~]" => $busqueda,
            "DESCRIPCION[~]" => $busqueda
        ];
    }

    if ($pagina != 'null' && $registros_pagina != 'null' && $pagina != '' && $registros_pagina != '') {
        $where["LIMIT"] = [ (($pagina - 1) * $registros_pagina), $registros_pagina];
    }

    $data = $database->select("TBL_KUBOTIX_CATALOGO_ETIQUETAS", "*", $where);

    $response = [
        "response" => "success",
        "data" => $data,
        "total" => count($data),
    ];
    print_r(json_encode($response));
}, $entidad . "_get_all_etiquetas");

// POST: Crear etiqueta
$router->map('POST', "$entidad/etiquetas", function () {
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $etiqueta = json_decode($json, true);

    $codigo_error = "";
    $mensaje_error = "";
    $data = null;

    if ($etiqueta && $etiqueta["NOMBRE_ETIQUETA"]) {
        $data = $database->insert("TBL_KUBOTIX_CATALOGO_ETIQUETAS", [
            "NOMBRE_ETIQUETA" => $etiqueta["NOMBRE_ETIQUETA"],
            "DESCRIPCION" => $etiqueta["DESCRIPCION"],
            "ID_INSTANCIA" => $INSTANCIA
        ]);
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
    } else {
        $codigo_error = "INT-001";
        $mensaje_error = "Datos de etiqueta inválidos.";
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad . "_post_etiqueta");

// PUT: Editar etiqueta
$router->map('PUT', "$entidad/etiquetas", function () {
    global $database, $INSTANCIA;

    $json = file_get_contents("php://input");
    $etiqueta = json_decode($json, true);

    $codigo_error = "";
    $mensaje_error = "";
    $data = null;

    if ($etiqueta && $etiqueta["ID"]) {
        $data = $database->update("TBL_KUBOTIX_CATALOGO_ETIQUETAS", [
            "NOMBRE_ETIQUETA" => $etiqueta["NOMBRE_ETIQUETA"],
            "DESCRIPCION" => $etiqueta["DESCRIPCION"]
        ], [
            "ID" => $etiqueta["ID"],
            "ID_INSTANCIA" => $INSTANCIA
        ]);
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
    } else {
        $codigo_error = "INT-002";
        $mensaje_error = "Datos de etiqueta inválidos.";
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad . "_put_etiqueta");

// DELETE: Archivar etiqueta
$router->map('DELETE', "$entidad/etiquetas/", function () {
    global $database, $INSTANCIA;

    $id = $_REQUEST["id"];
    $codigo_error = "";
    $mensaje_error = "";
    $data = null;

    if ($id) {
        $data = $database->update("TBL_KUBOTIX_CATALOGO_ETIQUETAS", [
            "ARCHIVADO" => 1
        ], [
            "ID" => $id,
            "ID_INSTANCIA" => $INSTANCIA
        ]);
        $error_info = $database->error();
        if ($error_info[2]) {
            $codigo_error = $error_info[1];
            $mensaje_error = $error_info[2];
        }
    } else {
        $codigo_error = "INT-003";
        $mensaje_error = "ID de etiqueta inválido.";
    }

    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $data;
    } else {
        $response["response"] = "error";
        $response["data"] = ["CODIGO" => $codigo_error, "MENSAJE" => $mensaje_error];
    }
    print_r(json_encode($response));
}, $entidad . "_delete_etiqueta");

?>