<?php

require  'certificado.php';
require  'cadenaoriginal.php';
include  '../conn-facturacion.php';
require  'sellado.php';


function timbrar_cfdi_40($xml, $llave_binaria, $certificado_binario, $passsword_clave_privada)
{
    global $INSTANCIA, $database, $API_URL;
    $url = $API_URL . 'timbrarCFDI40';
    
    if(!$API_URL)
        return  $response = [
                                "response" => "error",
                                "title" => "Error con los archivos de configuración",
                                "mensaje_error" => "No se pudo encontrar información de configuración".$url,
                                "codigo_error" => "FAC-INT-100",
                            ];

    if(!$xml)
        return  $response = [
                                "response" => "error",
                                "title" => "Error con el XML",
                                "mensaje_error" => "No se pudo leer el XML generado",
                                "codigo_error" => "FAC-INT-001",
                            ];
    if(!$llave_binaria)
        return  $response = [
                                "response" => "error",
                                "title" => "Error con la llave",
                                "mensaje_error" => "No se pudo leer la llave privada",
                                "codigo_error" => "CER-INT-001",
                            ];

    if (!$certificado_binario) 
    {
        return  [
                    "response" => "error",
                    "title" => "Error con el archivo de certificado",
                    "mensaje_error" => "No se pudo leer el certificado digital",
                    "codigo_error" => "CER-INT-003"
                ];
    }

    $certificado = get_certificado_factura($certificado_binario);
    if ($certificado["response"] == "error") 
    {
        return  $certificado;
    }

    $response_xml_cambiado = cambiar_variable_xml($xml, '/cfdi:Comprobante/@NoCertificado', $certificado["data"]["NUMERO_CERTIFICADO"]);
    
    if(!$response_xml_cambiado["response"] == 'success')
        return $response_xml_cambiado;
    else
        $xml = $response_xml_cambiado["XML"];

    $response_xml_cambiado = cambiar_variable_xml($xml, '/cfdi:Comprobante/@Certificado', $certificado["data"]["CERTIFICADO_BASE64"]);

    if(!$response_xml_cambiado["response"] == 'success')
        return $response_xml_cambiado;
    else
        $xml = $response_xml_cambiado["XML"];

    $cadena_original = get_cadena_original($xml);
    if ($cadena_original["response"] == "error") 
    {
        return  $cadena_original;
    }

    $firma = get_firmado_sellado($cadena_original["CADENA_ORIGINAL"], $llave_binaria, $passsword_clave_privada);
    if ($firma["response"] == "error") 
    {
        return  $firma;
    }

    $response_xml_cambiado = cambiar_variable_xml($xml, '/cfdi:Comprobante/@Sello', $firma["data"]["FIRMA"]);
    
    if(!$response_xml_cambiado["response"] == 'success')
        return $response_xml_cambiado;
    else
        $xml = $response_xml_cambiado["XML"];

    $credenciales = $database->get("TBL_KUBOTIX_FACTURACION_LLAVES_CIFRADO_CSD",
                                        [
                                            "[>]TBL_KUBOTIX_FACTURACION_EMISOR" => ["ID_INSTANCIA" => "ID_INSTANCIA"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO",
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO",
                                            "TBL_KUBOTIX_FACTURACION_LLAVES_CIFRADO_CSD.LLAVE_PASSWORD_EXTERNO",
                                        ],
                                        [
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA
                                        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) 
    {
        return  $response = [
            "response" => "error",
            "title" => "Error al obtener credenciales",
            "mensaje_error" => "No se pudieron obtener las credenciales necesarias para el proceso de facturado",
            "codigo_error" => "FAC-INT-077",
        ];
    }
    $USER_FAC = $credenciales["USUARIO_EXTERNO_TIMBRADO"];
    $PASSWORD_FAC = openssl_decrypt($credenciales["PASSWORD_EXTERNA_TIMBRADO"], 'aes-256-cbc', hex2bin($credenciales["LLAVE_PASSWORD_EXTERNO"]), 0);

    if(!$USER_FAC || !$PASSWORD_FAC)
    {
        return  $response = [
            "response" => "error",
            "title" => "Credenciales incompletas",
            "mensaje_error" => "No se pudo obtener el usuario o contraseña del sistema de facturación, contacte a su administrador",
            "codigo_error" => "FAC-INT-078",
        ];
    }

    $data = array(
        'user' => $USER_FAC,
        'password' => $PASSWORD_FAC,
        'xml' => base64_encode($xml)
    );

    return enviar_solicitud($url, "POST", $data);
    return [
        "response" => "success",
        "title" => "ok",
        "mensaje_error" => "ok",
        "codigo_error" => "ok",
        "data" => [
                    "firma" => $firma,
                    "certificado" => $certificado,
                    //"cadena" => $cadena_original
                    //"xml" => $xml
        ]
    ];

    // 
}

function cancelar_cfdi($uuid, $rfcEmisor, $rfcReceptor, $total, $motivo, $uuidRelacionado)
{
    global $INSTANCIA, $database, $API_URL_CANCELACION;


    $efirma_resultado = obtener_efirma();
    if(!$efirma_resultado['success'])
    {
        return [
                    "response" => "error",
                    "title" => "Error al obtener eFirma",
                    "mensaje_error" => $efirma_resultado['error']['mensaje'],
                    "codigo_error" => $efirma_resultado['error']['codigo']
                ];
    }
    $certificado_binario = $efirma_resultado['data']['certificado'];
    $llave_binaria = $efirma_resultado['data']['llave'];
    $password_llave = $efirma_resultado['data']['password'];
    $url = $API_URL_CANCELACION . 'cancelarCFDI';
    if(!$uuid || !$rfcEmisor || !$rfcReceptor || !$total || !$motivo)
    {
        return [
                    "response" => "error",
                    "title" => "Error en los parámetros",
                    "mensaje_error" => "Todos los parámetros son obligatorios",
                    "codigo_error" => "CAN-INT-001",
                ];
    }
    if($motivo === '01')
    {
        if(trim($uuidRelacionado) === '' || $uuidRelacionado === null)
        {
            return [
                        "response" => "error",
                        "title" => "Error en los parámetros",
                        "mensaje_error" => "Si el motivo de la cancelación es 01 debe agregar un uuidRelacionado válido",
                        "codigo_error" => "CAN-INT-002",
                    ];
        }
    }

    $credenciales = $database->get("TBL_KUBOTIX_FACTURACION_LLAVES_CIFRADO_CSD",
                                        [
                                            "[>]TBL_KUBOTIX_FACTURACION_EMISOR" => ["ID_INSTANCIA" => "ID_INSTANCIA"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO",
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO",
                                            "TBL_KUBOTIX_FACTURACION_LLAVES_CIFRADO_CSD.LLAVE_PASSWORD_EXTERNO",
                                        ],
                                        [
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA
                                        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) 
    {
        return  $response = [
            "response" => "error",
            "title" => "Error al obtener credenciales",
            "mensaje_error" => "No se pudieron obtener las credenciales necesarias para el proceso de facturado",
            "codigo_error" => "FAC-INT-077",
        ];
    }
    $USER_FAC = $credenciales["USUARIO_EXTERNO_TIMBRADO"];
    $PASSWORD_FAC = openssl_decrypt($credenciales["PASSWORD_EXTERNA_TIMBRADO"], 'aes-256-cbc', hex2bin($credenciales["LLAVE_PASSWORD_EXTERNO"]), 0);

    if(!$USER_FAC || !$PASSWORD_FAC)
    {
        return  $response = [
            "response" => "error",
            "title" => "Credenciales incompletas",
            "mensaje_error" => "No se pudo obtener el usuario o contraseña del sistema de facturación, contacte a su administrador",
            "codigo_error" => "FAC-INT-078",
        ];
    }

    $data = array(
        'user' => $USER_FAC,
        'password' => $PASSWORD_FAC,
        'rfcEmisor' => $rfcEmisor,
        'rfcReceptor' => $rfcReceptor,
        'total' => $total,
        'uuid' => $uuid,
        'certificado' => base64_encode($certificado_binario),
        'llave' => base64_encode($llave_binaria),
        'password_llave' => $password_llave,
        'motivo' => $motivo,
        'uuidRelacionado' => $uuidRelacionado
    );
    return enviar_solicitud($url, "POST", $data, 'CANCELAR');
}

function cambiar_variable_xml($contenido_xml, $ruta_variable, $valor_variable)
{
    $archivo_xml = new DOMDocument("1.0","UTF-8");
    $archivo_xml->loadXML($contenido_xml);

    $xpath = new DOMXPath($archivo_xml);
    $variable = $xpath->query($ruta_variable)->item(0);
    if ($variable)
    {
        $variable->nodeValue = $valor_variable;
        $xml = $archivo_xml->saveXML();
        return  [
                    "response" => "success",
                    "title" => "ok",
                    "message_error" => "ok",
                    "codigo_error" => "ok",
                    "XML" => $xml
                ];
    }
    else
    {
        return  [
                    "response" => "error",
                    "title" => "Fallo en proceso de escritura",
                    "message_error" => "No se pudo escribir una variable en el XML ('$ruta_variable')",
                    "codigo_error" => "FAC-011"
                ];
    }
}

function agregar_atributo_nodo($contenido_xml, $ruta_nodo, $nombre_atributo, $valor_atributo)
{
    $archivo_xml = new DOMDocument("1.0","UTF-8");
    $archivo_xml->loadXML($contenido_xml);

    $xpath = new DOMXPath($archivo_xml);
    $nodo = $xpath->query($ruta_nodo)->item(0);
    if ($nodo)
    {
        $nodo->setAttribute($nombre_atributo, $valor_atributo);
        $xml = $archivo_xml->saveXML();
        return  [
                    "response" => "success",
                    "title" => "ok",
                    "message_error" => "ok",
                    "codigo_error" => "ok",
                    "XML" => $xml
                ];
    }
    else
    {
        return  [
                    "response" => "error",
                    "title" => "Fallo en proceso de escritura",
                    "message_error" => "No se pudo encontrar nodo ('$ruta_nodo')",
                    "codigo_error" => "FAC-012"
                ];
    }
}

function crear_nodo($contenido_xml, $ruta_nodo_padre, $nombre_nodo_hijo, $atributos)
{
    $archivo_xml = new DOMDocument("1.0","UTF-8");
    $archivo_xml->loadXML($contenido_xml);

    $xpath = new DOMXPath($archivo_xml);
    $nodo_padre = $xpath->query($ruta_nodo_padre)->item(0);
    if ($nodo_padre)
    {
        $nuevo_nodo = $archivo_xml->createElement($nombre_nodo_hijo, '');

        foreach ($atributos as $clave => $valor)
        {
            $nuevo_nodo->setAttribute($clave, $valor);
        }

        $nodo_padre->appendChild($nuevo_nodo);

        $xml = $archivo_xml->saveXML();
        return  [
                    "response" => "success",
                    "title" => "ok",
                    "message_error" => "ok",
                    "codigo_error" => "ok",
                    "XML" => $xml
                ];
    }
    else
    {
        return  [
                    "response" => "error",
                    "title" => "Fallo en proceso de escritura",
                    "message_error" => "No se pudo encontrar nodo padre ('$ruta_nodo_padre')",
                    "codigo_error" => "FAC-012"
                ];
    }
}

function enviar_solicitud($url, $metodo, $data = null, $tipo_solicitud = 'TIMBRAR') 
{
    $response = array();

    $configuracion = array(
                    'http' => array(
                                        'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                                        'method' => $metodo,
                                        'content' => http_build_query($data)
                                    )
    );

    $response_ejecucion = ejecutar_solicitud($configuracion, $url);

    if($tipo_solicitud == 'CANCELAR')
    {
        if($response_ejecucion["data"]["codigo"] == "201")
        {
            $response = [
                "response" => "success",
                "title" => "Operación ejecutada con éxito",
                "data" => $response_ejecucion["data"]
            ];
        }
        elseif($response_ejecucion["response"] == "success")
        {
            $response = [
                            "response" => "success",
                            "title" => "Operación ejecutada con éxito",
                            "data" => $response_ejecucion["data"]
            ];
        }
        else
        {
            $response = [
                        "response" => "error",
                        "title" => "¡Operación denegada!",
                        "mensaje_error" => $response_ejecucion["mensaje"],
                        "codigo_error" => $response_ejecucion["codigo"],
                        "data" => $response_ejecucion["data"]
            ];
        }
    }

    else
    {
        if($response_ejecucion["response"] == "success")
        {
            $response = [
                            "response" => "success",
                            "title" => "Operación ejecutada con éxito",
                            "data" => $response_ejecucion["data"]
            ];
        }
        else
        {
            $response = [
                        "response" => "error",
                        "title" => "¡Operación denegada!",
                        "mensaje_error" => $response_ejecucion["mensaje"],
                        "codigo_error" => $response_ejecucion["codigo"],
                        "data" => $response_ejecucion["data"]
            ];
        }
    }

    //$response["credenciales"] = $data;
    return $response;
}

function ejecutar_solicitud($configuracion, $url)
{
    $contexto_flujo = stream_context_create($configuracion);
    $respuesta = file_get_contents($url, false, $contexto_flujo);

    if (!$respuesta)
    {
        return  [
                    "response" => "error",
                    "mensaje" => "No se pudo realizar la ejecución de su solicitud por fallas externas",
                    "codigo" => "EXT-001"
                ];
    }

    $respuesta_decodificada = json_decode($respuesta, true);

    if(!$respuesta_decodificada)
    {
        return  [
            "response" => "error",
            "mensaje" =>  "No se pudo decodificar la respuesta del proveedor de timbrado",
            "codigo" => "EXT-002",
            "data" => $respuesta_decodificada
        ];
    }

    if($respuesta_decodificada["validate"] == false)
    {
        return  [
            "response" => "error",
            "mensaje" => $respuesta_decodificada['mensaje'],
            "codigo" => $respuesta_decodificada['codigo'],
            "data" => $respuesta_decodificada
        ];
    }

    return  [
        "response" => "success",
        "mensaje" => "ok",
        "codigo" => "ok",
        "data" => $respuesta_decodificada
    ];
}

function obtener_efirma() {
    global $global_repopath, $INSTANCIA, $database;

    $certificados = $database->select("TBL_KUBOTIX_FACTURACION_LLAVES_CIFRADO_CSD",
                                        [
                                            "[>]TBL_KUBOTIX_FACTURACION_EMISOR" => ["ID_INSTANCIA" => "ID_INSTANCIA"]
                                        ],
                                        [
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_CER",
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVO_KEY",
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.PASSWORD_CER",
                                            "TBL_KUBOTIX_FACTURACION_LLAVES_CIFRADO_CSD.CLAVE",
                                        ],
                                        [
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA
                                        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) 
    {
        return [
            'success' => false,
            'error' => [
                'codigo' => "BDCNF-000001",
                'mensaje' => "Error en la consulta " . $error_info[2],
                'tipo' => "CONSULTA SQL"
            ]
        ];
    }

    // Búsqueda de archivos en repositorio
    $carpeta = "archivos_f";
    $output_dir = $global_repopath . "/kubotix/" . $carpeta;
    $data = [];
    $archivo_cer = $output_dir . '/' . $certificados[0]['ARCHIVO_CER'];
    if(file_exists($archivo_cer)) 
    {
        $certificado = file_get_contents($archivo_cer);
        if ($certificado === false) 
        {
            return [
                'success' => false,
                'error' => [
                    'codigo' => "CNF-000001",
                    'mensaje' => "No se pudo leer el archivo .cer",
                    'tipo' => "ERROR DE LECTURA DE ARCHIVO"
                ]
            ];
        }
        $data['certificado'] = ($certificado);
    } 
    else 
    {
        return [
            'success' => false,
            'error' => [
                'codigo' => "CNF-000001",
                'mensaje' => "No se encontró el archivo .cer",
                'tipo' => "ARCHIVO NO ENCONTRADO"
            ]
        ];
    }

    // Obtener la llave
    $archivo_key = $output_dir . '/' . $certificados[0]['ARCHIVO_KEY'];
    if (file_exists($archivo_key)) 
    {
        $llave = file_get_contents($archivo_key);
        if ($llave === false) 
        {
            return [
                'success' => false,
                'error' => [
                    'codigo' => "CNF-000002",
                    'mensaje' => "No se pudo leer el archivo .key",
                    'tipo' => "ERROR DE LECTURA DE ARCHIVO"
                ]
            ];
        }
        $data['llave'] = ($llave);
    }
    else 
    {
        return [
            'success' => false,
            'error' => [
                'codigo' => "CNF-000003",
                'mensaje' => "No se encontró el archivo .key",
                'tipo' => "ARCHIVO NO ENCONTRADO"
            ]
        ];
    }

    // Desencriptar el password
    $password_cer = openssl_decrypt($certificados[0]['PASSWORD_CER'], 'aes-256-cbc', hex2bin($certificados[0]['CLAVE']), 0);
    if ($password_cer) 
    {
        $data['password'] = $password_cer;
    } 
    else 
    {
        return [
            'success' => false,
            'error' => [
                'codigo' => "CNF-000004",
                'mensaje' => "No se descifró el password correctamente.",
                'tipo' => "PARAMETROS FALTANTES"
            ]
        ];
    }

    // Retornar todos los datos importantes en un array
    return [
        'success' => true,
        'data' => $data
    ];
}


//===============================================
//       NODUM FACTURACION
//===============================================
function timbrar_cfdi_40_nodum($xml, $llave_binaria, $certificado_binario, $passsword_clave_privada)
{
    global $INSTANCIA, $database, $API_URL;
    $url = $API_URL . 'timbrarCFDI40';
    
    if(!$API_URL)
        return  $response = [
                                "response" => "error",
                                "title" => "Error con los archivos de configuración",
                                "mensaje_error" => "No se pudo encontrar información de configuración".$url,
                                "codigo_error" => "FAC-INT-200",
                            ];

    if(!$xml)
        return  $response = [
                                "response" => "error",
                                "title" => "Error con el XML",
                                "mensaje_error" => "No se pudo leer el XML generado",
                                "codigo_error" => "FAC-INT-201",
                            ];
    if(!$llave_binaria)
        return  $response = [
                                "response" => "error",
                                "title" => "Error con la llave",
                                "mensaje_error" => "No se pudo leer la llave privada",
                                "codigo_error" => "CER-INT-201",
                            ];

    if (!$certificado_binario) 
    {
        return  [
                    "response" => "error",
                    "title" => "Error con el archivo de certificado",
                    "mensaje_error" => "No se pudo leer el certificado digital",
                    "codigo_error" => "CER-INT-203"
                ];
    }

    $certificado = get_certificado_factura($certificado_binario);
    if ($certificado["response"] == "error") 
    {
        return  $certificado;
    }

    $response_xml_cambiado = cambiar_variable_xml($xml, '/cfdi:Comprobante/@NoCertificado', $certificado["data"]["NUMERO_CERTIFICADO"]);
    
    if(!$response_xml_cambiado["response"] == 'success')
        return $response_xml_cambiado;
    else
        $xml = $response_xml_cambiado["XML"];

    $response_xml_cambiado = cambiar_variable_xml($xml, '/cfdi:Comprobante/@Certificado', $certificado["data"]["CERTIFICADO_BASE64"]);

    if(!$response_xml_cambiado["response"] == 'success')
        return $response_xml_cambiado;
    else
        $xml = $response_xml_cambiado["XML"];

    $cadena_original = get_cadena_original($xml);
    if ($cadena_original["response"] == "error") 
    {
        return  $cadena_original;
    }

    $firma = get_firmado_sellado($cadena_original["CADENA_ORIGINAL"], $llave_binaria, $passsword_clave_privada);
    if ($firma["response"] == "error") 
    {
        return  $firma;
    }

    $response_xml_cambiado = cambiar_variable_xml($xml, '/cfdi:Comprobante/@Sello', $firma["data"]["FIRMA"]);
    
    if(!$response_xml_cambiado["response"] == 'success')
        return $response_xml_cambiado;
    else
        $xml = $response_xml_cambiado["XML"];

    $credenciales = $database->get("TBL_NODUM_FACTURACION_LLAVES_CIFRADO_CSD",
                                        [
                                            "[>]TBL_NODUM_FACTURACION_EMISOR" => ["ID_INSTANCIA" => "ID_INSTANCIA"]
                                        ],
                                        [
                                            "TBL_NODUM_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO",
                                            "TBL_NODUM_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO",
                                            "TBL_NODUM_FACTURACION_LLAVES_CIFRADO_CSD.LLAVE_PASSWORD_EXTERNO",
                                        ],
                                        [
                                            "TBL_NODUM_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            "TBL_NODUM_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA
                                        ]
    );

    $error_info = $database->error();
    if ($error_info[2]) 
    {
        return  $response = [
            "response" => "error",
            "title" => "Error al obtener credenciales",
            "mensaje_error" => "No se pudieron obtener las credenciales necesarias para el proceso de facturado",
            "codigo_error" => "FAC-INT-277",
        ];
    }
    $USER_FAC = $credenciales["USUARIO_EXTERNO_TIMBRADO"];
    $PASSWORD_FAC = openssl_decrypt($credenciales["PASSWORD_EXTERNA_TIMBRADO"], 'aes-256-cbc', hex2bin($credenciales["LLAVE_PASSWORD_EXTERNO"]), 0);

    if(!$USER_FAC || !$PASSWORD_FAC)
    {
        return  $response = [
            "response" => "error",
            "title" => "Credenciales incompletas",
            "mensaje_error" => "No se pudo obtener el usuario o contraseña del sistema de facturación, contacte a su administrador",
            "codigo_error" => "FAC-INT-278",
        ];
    }

    $data = array(
        'user' => $USER_FAC,
        'password' => $PASSWORD_FAC,
        'xml' => base64_encode($xml)
    );

    return enviar_solicitud($url, "POST", $data);
    return [
        "response" => "success",
        "title" => "ok",
        "mensaje_error" => "ok",
        "codigo_error" => "ok",
        "data" => [
                    "firma" => $firma,
                    "certificado" => $certificado,
                    //"cadena" => $cadena_original
                    //"xml" => $xml
        ]
    ];

    // 
}

function obtener_nodum_efirma() {
    global $global_repopath, $INSTANCIA, $database;

    $certificados = $database->select("TBL_NODUM_FACTURACION_LLAVES_CIFRADO_CSD",
                                        [
                                            "[>]TBL_NODUM_FACTURACION_EMISOR" => ["ID_INSTANCIA" => "ID_INSTANCIA"]
                                        ],
                                        [
                                            "TBL_NODUM_FACTURACION_EMISOR.ARCHIVO_CER",
                                            "TBL_NODUM_FACTURACION_EMISOR.ARCHIVO_KEY",
                                            "TBL_NODUM_FACTURACION_EMISOR.PASSWORD_CER",
                                            "TBL_NODUM_FACTURACION_LLAVES_CIFRADO_CSD.CLAVE",
                                        ],
                                        [
                                            "TBL_NODUM_FACTURACION_EMISOR.ARCHIVADO" => 0,
                                            "TBL_NODUM_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA
                                        ]
    );

    $error_info = $database->error();
    if ($error_info[2])
    {
        return [
            'success' => false,
            'error' => [
                'codigo' => "BDS-000001",
                'mensaje' => "Error en la consulta " . $error_info[2],
                'tipo' => "CONSULTA SQL"
            ]
        ];
    }

    $carpeta = "archivos_f";
    $output_dir = $global_repopath . "/kubotix/" . $carpeta;

    $data = [];
    $archivo_cer = $output_dir . '/' . $certificados[0]['ARCHIVO_CER'];
    if(file_exists($archivo_cer)) 
    {
        $certificado = file_get_contents($archivo_cer);
        if ($certificado === false) 
        {
            return [
                'success' => false,
                'error' => [
                    'codigo' => "CNF-000001",
                    'mensaje' => "No se pudo leer el archivo .cer",
                    'tipo' => "ERROR DE LECTURA DE ARCHIVO"
                ]
            ];
        }
        $data['certificado'] = ($certificado);
    }
    else
    {
        return [
            'success' => false,
            'error' => [
                'codigo' => "CNF-000002",
                'mensaje' => "No se encontró el archivo .cer",
                'tipo' => "ARCHIVO NO ENCONTRADO"
            ]
        ];
    }

    $archivo_key = $output_dir . '/' . $certificados[0]['ARCHIVO_KEY'];
    if (file_exists($archivo_key)) 
    {
        $llave = file_get_contents($archivo_key);
        if ($llave === false) 
        {
            return [
                'success' => false,
                'error' => [
                    'codigo' => "CNF-000002",
                    'mensaje' => "No se pudo leer el archivo .key",
                    'tipo' => "ERROR DE LECTURA DE ARCHIVO"
                ]
            ];
        }
        $data['llave'] = ($llave);
    }
    else 
    {
        return [
            'success' => false,
            'error' => [
                'codigo' => "CNF-000003",
                'mensaje' => "No se encontró el archivo .key",
                'tipo' => "ARCHIVO NO ENCONTRADO"
            ]
        ];
    }

    $password_cer = openssl_decrypt($certificados[0]['PASSWORD_CER'], 'aes-256-cbc', hex2bin($certificados[0]['CLAVE']), 0);
    if ($password_cer) 
    {
        $data['password'] = $password_cer;
    }
    else
    {
        return [
            'success' => false,
            'error' => [
                'codigo' => "CNF-000004",
                'mensaje' => "No se descifró el password correctamente.",
                'tipo' => "PARAMETROS FALTANTES"
            ]
        ];
    }
    return [
        'success' => true,
        'data' => $data
    ];
}
?>