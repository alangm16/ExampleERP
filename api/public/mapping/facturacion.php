<?php

    require_once  '../common/conn-facturacion.php';
    $entidad = "public/facturacion";

    // ==================== GET OBTENER FACTURA TIMBRADA DE UN TICKET BY ID_FACTURA =====================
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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

    // ==================== GET BUSCAR TICKET POR ID Y FECHA =====================
    $router->map('GET', "$entidad/datos_ticket/", function() {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $id_error = "";

        $id = $_REQUEST["id"] ?? '';
        $fecha = $_REQUEST["fecha"] ?? '';  // ✅ NUEVA LÍNEA: Recibir la fecha
        $data = [];

        $respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $id, $fecha, &$data, $INSTANCIA, $USUARIO) {
            
            // ✅ VALIDACIONES ACTUALIZADAS: ID y fecha
            if (!$id) {
                $codigo_error = "SOP0002";
                $mensaje_error = "No se recibió la referencia del ticket";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            if (!$fecha) {
                $codigo_error = "SOP0003";
                $mensaje_error = "No se recibió la fecha del ticket";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            // ✅ CONSULTA ACTUALIZADA: Buscar por ID y FECHA
            $ticket = $database->get("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_CLIENTE",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID_FACTURA",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.TIPO_PAGO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.DESCRIPCION_TIPO_PAGO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.SUBTOTAL",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.MONTO",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA",
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.HORA",

                                        ], 
                                        [
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ID" => $id,
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.FECHA" => $fecha,  // ✅ NUEVA CONDICIÓN: Filtrar por fecha
                                            "TBL_KUBOTIX_POS_VENTAS_TICKETS.ARCHIVADO" => 0
                                        ]
            );
            

            // Manejo de error igual que en el ejemplo
            $error_info = $database->error();
            if ($database->error()[2]) {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            // ✅ VALIDACIÓN ACTUALIZADA: Mensaje más específico
            if(!$ticket) {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró el ticket de venta con el ID {$id} y fecha {$fecha} especificados.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            // Si el ticket ya fue facturado, obtener información de la factura
            if(!empty($ticket["ID_FACTURA"])) {
                $factura_data = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA", 
                    [
                        "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["TBL_KUBOTIX_FACTURACION_FACTURA.ID_DATOS_FACTURA" => "ID"],
                    ], 
                    [
                        "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SELLO_DIGITAL_CFDI",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SELLO_DIGITAL_SAT",
                        "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CERTIFICADO_SAT"
                    ], 
                    [
                        "TBL_KUBOTIX_FACTURACION_FACTURA.ID" => $ticket["ID_FACTURA"],
                        "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                        "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0,
                    ]
                );

                if($factura_data) {
                    // Agregar bandera de facturado y datos de la factura
                    $data["TICKET_FACTURADO"] = true;
                    $data["FACTURA"] = $factura_data;
                    $data["MENSAJE"] = "El ticket ya ha sido facturado. Puede descargar los archivos de la factura.";
                } 
                else 
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "El ticket de venta ya ha sido facturado pero no se encontró la información de la factura.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }
            }

            // OBTENER DATOS DEL CLIENTE - EXACTAMENTE IGUAL QUE EN EL EJEMPLO
            $info_cliente = [];
            if(!empty($ticket["ID_CLIENTE"])) {
                //Obtener datos del cliente
                $info_cliente = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL", [
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                    "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                    "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                ], [
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                    "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                    "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                    "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL(CORREO)",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_1(TELEFONO)"
                ], [
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $ticket["ID_CLIENTE"], 
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
                ]);
                
                $error_info = $database->error();
                if ($error_info[2]) {
                    $codigo_error = "BDS-000013 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta ". $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            } else {
                $info_cliente = [
                    "ID_CLIENTE" => "",
                    "NOMBRE" => "",
                    "RFC_RECEPTOR" => "",
                    "NOMBRE_RECEPTOR" => "",
                    "CLAVE_REGIMEN_FISCAL" => "",
                    "REGIMEN_FISCAL_RECEPTOR" => "",
                    "CLAVE_USO_CFDI" => "",
                    "USO_CFDI_RECEPTOR" => "",
                    "CODIGO_POSTAL_RECEPTOR" => "",
                    "CORREO" => "",
                    "TELEFONO" => ""
                ];
            }

            // Consulta de productos con datos de categoría
            $detalles = $database->select("TBL_KUBOTIX_POS_VENTAS_DETALLADAS", [
                "[><]TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN" => ["ID_PRODUCTO_ALMACEN" => "ID"],
                "[>]TBL_KUBOTIX_INVENTARIO_PRODUCTOS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO" => "ID"],
                "[>]TBL_KUBOTIX_INVENTARIO_CATEGORIAS" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA" => "ID"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
            ], [
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID(ID_VENTA_DETALLE)",
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_ALMACEN",
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_PRODUCTO_SERVICIO(ID_PRODUCTO_SERVICIO_DETALLE)",
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_UNIDAD_MEDIDA(ID_UNIDAD_MEDIDA_DETALLE)",
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_OBJETO_IMPUESTO(ID_OBJETO_IMPUESTO_DETALLE)",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_PRODUCTO",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTO_ALMACEN.ID_ALMACEN",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO",
                "TBL_KUBOTIX_INVENTARIO_PRODUCTOS.ID_CATEGORIA",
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
                "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_PRODUCTO_SERVICIO (CLAVE_PRODUCTO_SERVICIO_CATEGORIA)",
                "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.UNIDAD_MEDIDA (UNIDAD_MEDIDA_CATEGORIA)",
                "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.OBJETO_IMPUESTO (OBJETO_IMPUESTO_CATEGORIA)",
                "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_TASA_CUOTA (CLAVE_TASA_CUOTA_CATEGORIA)",
                "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.CLAVE_IMPUESTO (CLAVE_IMPUESTO_CATEGORIA)",
                "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.TIPO_FACTOR_IMPUESTO (TIPO_FACTOR_IMPUESTO_CATEGORIA)",
                "TBL_KUBOTIX_INVENTARIO_CATEGORIAS.VALOR_ASIGNADO_IMPUESTO (VALOR_ASIGNADO_IMPUESTO_CATEGORIA)"
            ], [
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ID_TICKET" => $ticket["ID"],
                "TBL_KUBOTIX_POS_VENTAS_DETALLADAS.ARCHIVADO" => 0,
            ]);
        
            // Manejo de error igual que en el ejemplo
            $error_info = $database->error();
            if ($database->error()[2]) {
                $codigo_error = "BDS-000006 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            } 
            else if (count($detalles) <= 0) {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontraron productos en el ticket de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            } 
            
            // Lógica de impuestos con validación y actualización de datos fiscales
            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            
            foreach($detalles as &$detalle) {
                // Verificar primero si el producto tiene datos fiscales (sin considerar la categoría)
                $producto_tiene_servicio = isset($detalle["ID_PRODUCTO_SERVICIO"]) && $detalle["ID_PRODUCTO_SERVICIO"] !== null && trim($detalle["ID_PRODUCTO_SERVICIO"]) !== "";
                $producto_tiene_unidad = isset($detalle["ID_UNIDAD_MEDIDA"]) && $detalle["ID_UNIDAD_MEDIDA"] !== null && trim($detalle["ID_UNIDAD_MEDIDA"]) !== "";
                $producto_tiene_impuesto = isset($detalle["ID_OBJETO_IMPUESTO"]) && $detalle["ID_OBJETO_IMPUESTO"] !== null && trim($detalle["ID_OBJETO_IMPUESTO"]) !== "";

                // Si faltan datos fiscales en el producto, intentar obtenerlos de la categoría y actualizar el producto
                if(!$producto_tiene_servicio || !$producto_tiene_unidad || !$producto_tiene_impuesto)
                {
                    if($detalle["ID_CATEGORIA"] 
                        && isset($detalle["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"]) 
                        && $detalle["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"] !== null 
                        && trim($detalle["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"]) !== ""
                        && isset($detalle["UNIDAD_MEDIDA_CATEGORIA"]) 
                        && $detalle["UNIDAD_MEDIDA_CATEGORIA"] !== null
                        && trim($detalle["UNIDAD_MEDIDA_CATEGORIA"]) !== ""
                        && isset($detalle["OBJETO_IMPUESTO_CATEGORIA"]) 
                        && $detalle["OBJETO_IMPUESTO_CATEGORIA"] !== null
                        && trim($detalle["OBJETO_IMPUESTO_CATEGORIA"]) !== "")
                    {
                        // Actualizar el producto con los datos de la categoría
                        $update_producto = $database->update("TBL_KUBOTIX_INVENTARIO_PRODUCTOS",
                            [
                                "ID_PRODUCTO_SERVICIO" => $detalle["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"],
                                "ID_UNIDAD_MEDIDA" => $detalle["UNIDAD_MEDIDA_CATEGORIA"],
                                "ID_OBJETO_IMPUESTO" => $detalle["OBJETO_IMPUESTO_CATEGORIA"]
                            ],
                            [
                                "ID" => $detalle["ID_PRODUCTO"],
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000014 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        // Actualizar también el detalle de venta con los datos fiscales
                        $update_detalle_venta = $database->update("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                            [
                                "ID_PRODUCTO_SERVICIO" => $detalle["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"],
                                "ID_UNIDAD_MEDIDA" => $detalle["UNIDAD_MEDIDA_CATEGORIA"],
                                "ID_OBJETO_IMPUESTO" => $detalle["OBJETO_IMPUESTO_CATEGORIA"]
                            ],
                            [
                                "ID" => $detalle["ID_VENTA_DETALLE"],
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000020 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        // Asignar los valores finales para continuar
                        $id_producto_servicio_fiscal = $detalle["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"];
                        $id_unidad_medida_fiscal = $detalle["UNIDAD_MEDIDA_CATEGORIA"];
                        $id_objeto_impuesto_fiscal = $detalle["OBJETO_IMPUESTO_CATEGORIA"];

                        // Actualizar los valores en el detalle para continuar
                        $detalle["ID_PRODUCTO_SERVICIO"] = $detalle["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"];
                        $detalle["ID_UNIDAD_MEDIDA"] = $detalle["UNIDAD_MEDIDA_CATEGORIA"];
                        $detalle["ID_OBJETO_IMPUESTO"] = $detalle["OBJETO_IMPUESTO_CATEGORIA"];
                        $detalle["CLAVE_PRODUCTO"] = $detalle["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"];
                        $detalle["CLAVE_UNIDAD"] = $detalle["UNIDAD_MEDIDA_CATEGORIA"];
                        $detalle["CLAVE_IMPUESTO"] = $detalle["OBJETO_IMPUESTO_CATEGORIA"];
                    }
                    else
                    {
                        $codigo_error = "KBF-000002";
                        $mensaje_error = "No se encontraron datos fiscales para el producto: " . ($detalle["DESCRIPCION"] ?? "N/A") . ". El producto y su categoría no tienen los datos fiscales necesarios.";
                        $tipo_error = "REGLA DE NEGOCIO";
                        return false;
                    }
                }
                else
                {
                    // El producto tiene todos los datos fiscales, asignarlos
                    $id_producto_servicio_fiscal = $detalle["ID_PRODUCTO_SERVICIO"];
                    $id_unidad_medida_fiscal = $detalle["ID_UNIDAD_MEDIDA"];
                    $id_objeto_impuesto_fiscal = $detalle["ID_OBJETO_IMPUESTO"];

                    // Verificar si el detalle de venta necesita actualización (comparar con los valores del detalle actual)
                    $detalle_necesita_actualizacion = false;
                    $detalle_servicio = isset($detalle["ID_PRODUCTO_SERVICIO_DETALLE"]) ? $detalle["ID_PRODUCTO_SERVICIO_DETALLE"] : null;
                    $detalle_unidad = isset($detalle["ID_UNIDAD_MEDIDA_DETALLE"]) ? $detalle["ID_UNIDAD_MEDIDA_DETALLE"] : null;
                    $detalle_impuesto = isset($detalle["ID_OBJETO_IMPUESTO_DETALLE"]) ? $detalle["ID_OBJETO_IMPUESTO_DETALLE"] : null;

                    if(empty($detalle_servicio) || ($detalle_servicio !== null && trim($detalle_servicio) === "") || $detalle_servicio !== $id_producto_servicio_fiscal)
                    {
                        $detalle_necesita_actualizacion = true;
                    }
                    if(empty($detalle_unidad) || ($detalle_unidad !== null && trim($detalle_unidad) === "") || $detalle_unidad !== $id_unidad_medida_fiscal)
                    {
                        $detalle_necesita_actualizacion = true;
                    }
                    if(empty($detalle_impuesto) || ($detalle_impuesto !== null && trim($detalle_impuesto) === "") || $detalle_impuesto !== $id_objeto_impuesto_fiscal)
                    {
                        $detalle_necesita_actualizacion = true;
                    }

                    if($detalle_necesita_actualizacion)
                    {
                        // Actualizar el detalle de venta con los datos del producto
                        $update_detalle_venta = $database->update("TBL_KUBOTIX_POS_VENTAS_DETALLADAS",
                            [
                                "ID_PRODUCTO_SERVICIO" => $id_producto_servicio_fiscal,
                                "ID_UNIDAD_MEDIDA" => $id_unidad_medida_fiscal,
                                "ID_OBJETO_IMPUESTO" => $id_objeto_impuesto_fiscal
                            ],
                            [
                                "ID" => $detalle["ID_VENTA_DETALLE"],
                                "ID_INSTANCIA" => $INSTANCIA
                            ]
                        );

                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000021 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }

                    // Actualizar los valores en el detalle con los datos del producto
                    $detalle["CLAVE_PRODUCTO"] = $id_producto_servicio_fiscal;
                    $detalle["CLAVE_UNIDAD"] = $id_unidad_medida_fiscal;
                    $detalle["CLAVE_IMPUESTO"] = $id_objeto_impuesto_fiscal;
                }

                // Validación final de datos fiscales
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"])) {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para el producto: " . ($detalle["DESCRIPCION"] ?? "N/A");
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02") {
                    // Consulta de impuestos EXACTAMENTE igual que en el ejemplo
                    $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS", [
                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                        "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                        "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),
                    ], [
                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                        "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                    ]);

                    $error_info = $database->error();
                    if ($database->error()[2]) {
                        $codigo_error = "BDS-000007 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }

                    if($impuestos) {
                        // Cálculos EXACTAMENTE iguales que en el ejemplo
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
                        $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto) { 
                            return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                        }), "IMPORTE"));
                    }
                    else {
                        // Si no hay impuestos en el ticket, revisar si el producto tiene impuestos configurados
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
                                'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_PRODUCTO' => $detalle["ID_PRODUCTO"],
                                'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ARCHIVADO' => 0,
                                'TBL_KUBOTIX_FACTURACION_PRODUCTO_IMPUESTO.ID_ALMACEN' => $detalle["ID_ALMACEN"]
                            ]
                        );

                        $error_info = $database->error();
                        if ($error_info[2]) {
                            $codigo_error = "BDS-000015 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        // Si el producto no tiene impuestos, revisar la categoría
                        if (!$productos_impuestos 
                            && $detalle["ID_CATEGORIA"] 
                            && isset($detalle["CLAVE_TASA_CUOTA_CATEGORIA"]) 
                            && $detalle["CLAVE_TASA_CUOTA_CATEGORIA"] 
                            && isset($detalle["CLAVE_IMPUESTO_CATEGORIA"]) 
                            && $detalle["CLAVE_IMPUESTO_CATEGORIA"])
                        {
                            $tasa_cuota = $database->get('TBL_KUBOTIX_FACTURACION_CATALOGO_TASA_O_CUOTA',
                                [
                                    'CLAVE',
                                    'TRASLADO',
                                    'FACTOR',
                                    'IMPUESTO'
                                ],
                                [
                                    'CLAVE' => $detalle["CLAVE_TASA_CUOTA_CATEGORIA"]
                                ]
                            );

                            $error_info = $database->error();
                            if ($error_info[2]) {
                                $codigo_error = "BDS-000016 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            if ($tasa_cuota && $tasa_cuota['CLAVE']) {
                                $productos_impuestos = [
                                    [
                                        'ID' => null,
                                        'CLAVE_TASA_O_CUOTA' => $tasa_cuota['CLAVE'],
                                        'CLAVE_IMPUESTO' => $detalle["CLAVE_IMPUESTO_CATEGORIA"],
                                        'TIPO_FACTOR' => $detalle["TIPO_FACTOR_IMPUESTO_CATEGORIA"],
                                        'TIPO_IMPUESTO' => ($tasa_cuota['TRASLADO'] == 'SI' ? 'TRASLADADO' : 'RETENIDO'),
                                        'FACTOR' => $tasa_cuota['FACTOR'],
                                        'VALOR_ASIGNADO_IMPUESTO' => $detalle["VALOR_ASIGNADO_IMPUESTO_CATEGORIA"],
                                        'IMPUESTO' => $tasa_cuota['IMPUESTO']
                                    ]
                                ];
                            }
                        }

                        if ($productos_impuestos) {
                            // Crear los impuestos en el ticket para cada impuesto del producto
                            foreach ($productos_impuestos as $producto_impuesto) {
                                if(!$producto_impuesto['VALOR_ASIGNADO_IMPUESTO'])
                                {
                                    $producto_impuesto['VALOR_ASIGNADO_IMPUESTO'] = 0.0;
                                }

                                $porcentaje_impuesto = floatval($producto_impuesto['VALOR_ASIGNADO_IMPUESTO']);
                                $importe_impuesto = round((floatval($detalle["IMPORTE"]) * $porcentaje_impuesto) / (1 + $porcentaje_impuesto), 2);
                                $importe_unitario_impuesto = round($importe_impuesto / floatval($detalle["CANTIDAD"]), 2);

                                $data_impuesto = [
                                    'ID_INSTANCIA' => $INSTANCIA,
                                    'ID_TICKET_DETALLE' => $detalle["ID_VENTA_DETALLE"],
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
                                        "ID_ALMACEN" => $detalle["ID_ALMACEN"],
                                        "CLAVE_IMPUESTO" => $producto_impuesto['CLAVE_IMPUESTO'],
                                        "ID_PRODUCTO" => $detalle["ID_PRODUCTO"],
                                        "TIPO_FACTOR" => $producto_impuesto['TIPO_FACTOR'],
                                        "CLAVE_TASA_O_CUOTA" => $producto_impuesto['CLAVE_TASA_O_CUOTA'],
                                        "DETALLE" => "Impuesto insertado desde la categoría del producto",
                                        "VALOR_ASIGNADO_IMPUESTO" => $producto_impuesto['VALOR_ASIGNADO_IMPUESTO'],
                                        "USUARIO_CREACION" => $USUARIO
                                    ]);

                                    $error_info = $database->error();
                                    if($error_info[2])
                                    {
                                        $codigo_error = "BDS-000019 | ".$error_info[1];
                                        $mensaje_error = $error_info[2];
                                        $tipo_error = "CONSULTA SQL";
                                        return false;
                                    }

                                    $id_producto_impuesto_nuevo = $database->id();
                                    $data_impuesto['ID_PRODUCTO_IMPUESTO'] = $id_producto_impuesto_nuevo;
                                }

                                $insert_impuesto = $database->insert("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS", $data_impuesto);

                                $error_info = $database->error();
                                if($error_info[2])
                                {
                                    $codigo_error = "BDS-000017 | ".$error_info[1];
                                    $mensaje_error = $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }

                            // Volver a consultar los impuestos del ticket
                            $impuestos = $database->select("TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS", [
                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO",
                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.FACTOR",
                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO(TASA_CUOTA)",
                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO",
                                "IMPORTE_UNITARIO" => Medoo\Medoo::raw("ROUND(({$detalle["IMPORTE"]} - ({$detalle["IMPORTE"]} / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO)))/ {$detalle["CANTIDAD"]}, 2)"),
                                "IMPORTE" => Medoo\Medoo::raw("ROUND((({$detalle["IMPORTE"]}) - (({$detalle["IMPORTE"]}) / (1 + TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.PORCENTAJE_IMPUESTO))), 2)"),
                            ], [
                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ID_TICKET_DETALLE" => $detalle["ID_VENTA_DETALLE"],
                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.IMPUESTO" => "IVA",
                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.TIPO_IMPUESTO" => "TRASLADADO",
                                "TBL_KUBOTIX_POS_VENTAS_TICKET_DETALLE_IMPUESTOS.ARCHIVADO" => 0
                            ]);

                            $error_info = $database->error();
                            if ($error_info[2]) {
                                $codigo_error = "BDS-000018 | " . $error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            if($impuestos) {
                                $SUM_IMPUESTO = array_sum(array_column($impuestos, "IMPORTE"));
                                $SUM_IMPUESTO_UNITARIO = array_sum(array_map(function($impuesto) use ($detalle) {
                                    return $impuesto["IMPORTE_UNITARIO"] * $detalle["CANTIDAD"];
                                }, $impuestos));
                                
                                $detalle["VALOR_UNITARIO"] = round((floatval($detalle["IMPORTE"]) - $SUM_IMPUESTO_UNITARIO) / floatval($detalle["CANTIDAD"]), 2);
                                $detalle["IMPORTE"] = (floatval($detalle["IMPORTE"])) - floatval($SUM_IMPUESTO);
                                $detalle["IMPUESTOS"] = $impuestos;

                                $subtotal += floatval($detalle["IMPORTE"]);
                                $total_impuestos_trasladados += array_sum(array_column(array_filter($impuestos, function($impuesto) { 
                                    return $impuesto["TIPO_IMPUESTO"] == "TRASLADADO";
                                }), "IMPORTE"));
                            }
                            else {
                                $codigo_error = "KBF-000003";
                                $mensaje_error = "No se pudieron crear los impuestos para el detalle del ticket con clave " . $detalle["ID_VENTA_DETALLE"];
                                $tipo_error = "REGLA DE NEGOCIO";
                                return false;
                            }
                        }
                        else {
                            $codigo_error = "KBF-000003";
                            $mensaje_error = "No se encontraron impuestos para el producto: " . ($detalle["DESCRIPCION"] ?? "N/A") . ". El producto y su categoría no tienen impuestos configurados.";
                            $tipo_error = "REGLA DE NEGOCIO";
                            return false;
                        }
                    }
                }
                else {
                    $detalle["IMPUESTOS"] = [];
                    $detalle["VALOR_UNITARIO"] = round(floatval($detalle["IMPORTE"]) / floatval($detalle["CANTIDAD"]), 2);
                    $subtotal += floatval($detalle["IMPORTE"]);
                }

                // Eliminar campos de categoría antes de devolver la respuesta
                unset($detalle["CLAVE_PRODUCTO_SERVICIO_CATEGORIA"]);
                unset($detalle["UNIDAD_MEDIDA_CATEGORIA"]);
                unset($detalle["OBJETO_IMPUESTO_CATEGORIA"]);
                unset($detalle["CLAVE_TASA_CUOTA_CATEGORIA"]);
                unset($detalle["CLAVE_IMPUESTO_CATEGORIA"]);
                unset($detalle["TIPO_FACTOR_IMPUESTO_CATEGORIA"]);
                unset($detalle["VALOR_ASIGNADO_IMPUESTO_CATEGORIA"]);
            }

            // Obtener datos del emisor
            $emisor = $database->get("TBL_KUBOTIX_FACTURACION_EMISOR", [
                "[><]TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR" => ["TBL_KUBOTIX_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
            ], [
                "TBL_KUBOTIX_FACTURACION_EMISOR.RAZON_SOCIAL(NOMBRE_EMISOR)",
                "TBL_KUBOTIX_FACTURACION_EMISOR.RFC(RFC_EMISOR)",
                "TBL_KUBOTIX_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(DESCRIPCION_REGIMEN_FISCAL)",
                "TBL_KUBOTIX_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL",
            ], [
                "TBL_KUBOTIX_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_FACTURACION_EMISOR.ARCHIVADO" => 0,
            ]);
            
            $error_info = $database->error();
            if ($error_info[2]) {
                $codigo_error = "BDS-000013 | " . $error_info[1];
                $mensaje_error = "Error en la consulta " . $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            
            if (!$emisor) {
                $codigo_error = "KBF-000004";
                $mensaje_error = "No se encontró configuración del emisor para esta instancia.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            // Estructura de datos de respuesta
            $data["TICKET"] = [
                "id" => $ticket["ID"],
                "fecha" => $ticket["FECHA"],
                "hora" => $ticket["HORA"],
                "tipo_pago" => $ticket["TIPO_PAGO"],
                "subtotal_original" => floatval($ticket["NOTAS"]),
                "total_original" => floatval($ticket["NOTAS"] + $ticket["COSTO_ENVIO"]),
                "porcentaje_descuento" => floatval($ticket["PORCENTAJE_DESCUENTO"]),
                "id_cliente" => $ticket["ID_CLIENTE"]
            ];

            $data["CLIENTE"] = $info_cliente;

            $data["EMISOR"] = [
                "nombre" => $emisor["NOMBRE_EMISOR"],
                "rfc" => $emisor["RFC_EMISOR"],
                "regimen_fiscal" => $emisor["CLAVE_REGIMEN_FISCAL"],
                "descripcion_regimen" => $emisor["DESCRIPCION_REGIMEN_FISCAL"],
                "codigo_postal" => $emisor["CLAVE_CODIGO_POSTAL"]
            ];

            $data["PRODUCTOS"] = $detalles;
            
            $data["TOTALES_CALCULADOS"] = [
                "subtotal" => round($subtotal, 2),
                "impuestos_trasladados" => round($total_impuestos_trasladados, 2),
                "total" => $ticket["MONTO"],
                "cantidad_productos" => count($detalles)
            ];

            return true;

        }, true);

        // Manejo de respuesta igual que en el ejemplo
        if($respuesta) {              
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
                "message"=>"Datos del ticket obtenidos correctamente.",
                "data" => $data
            ];                  
        }
        else {            
            $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => $tipo_error,
                    "CODIGO" => $codigo_error,
                    "DESCRIPCION" => $mensaje_error,
                    "RUTA_SERVICIO" => "GET::/datos_ticket/",
                    "UBICACION_ARCHIVO" => "facturacion.php",
                    "USUARIO_INCIDENCIA" => $USUARIO
                ]);

                if($database->error()[2])
                    return false;

                $id_error = $database->id();
                return true;
            }, true);
            
            if($respuesta_log_errores) {
                $response = [
                    "response" => "error",
                    "title" => "¡No podemos obtener los datos del ticket!",
                    "message" => "No se pudo obtener la información del ticket <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                ];
            }
            else {
                $response = [
                    "response" => "error",
                    "title" => "¡No podemos obtener los datos del ticket!",
                    "message" => "No se pudo obtener la información del ticket. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                ];
            }
        }

        print_r(json_encode($response));
        
    }, $entidad . "_datos_ticket");

    // ******************************************************************************************
    // ************************************* CATALOGOS FACTURACION *****************************
    // ******************************************************************************************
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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

    // ==================== GET ALL CATALOGO DE CFDI =====================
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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

    // ==================== GET CATALOGO FORMAS PAGO ===================== 
    $router->map( 'GET', "$entidad/get_forma_pago/", function(){
        global $database, $INSTANCIA, $USUARIO;
        
        $data = array();

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data)
        {
        
            $data = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO",
                                        [
                                            "CLAVE",
                                            "DESCRIPCION",
                                            "BANCARIZADO"
                                        ], 
                                        [
                                            "ARCHIVADO" => 0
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
            return true;
        }, true);
        if ($respuesta)
        {
            $response = [
                "response"=>"success", 
                "title" => "Datos obtenidos", 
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
                                        "RUTA_SERVICIO" => "GET::/get_forma_pago/",
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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

    // ==================== GET ALL CATALOGO DE REGIMEN FISCAL =====================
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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

    // ==================== GET PRODUCTOS TICKET FACTURA =====================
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

            $data["CLIENTE"] = $info_cliente;
            $data["PRODUCTOS"]["CONCEPTOS"] = $detalles;
            $data["PRODUCTOS"]["MONEDA"] = "";
            $data["PRODUCTOS"]["METODO_PAGO"] = "";
            $data["PRODUCTOS"]["FORMA_PAGO"] = $ticket["TIPO_PAGO"];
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
                                        "UBICACION_ARCHIVO" => "facturacion.php",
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

    // ==================== GENERAR Y TIMBRAR XML DE FACTURA BY ID_TICKET DE VENTA =================
    $router->map('POST', "$entidad/crear_factura/", function() {
        global $database, $INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path;

        $json_data = file_get_contents('php://input');

        // Decodificar el JSON a un array asociativo
        $data_recibido = json_decode($json_data, true);

        $id_ticket = $data_recibido["ID_TICKET"];
        $id_cliente = $data_recibido["ID_CLIENTE"];
        $fiscales = $data_recibido["FISCALES"];

        date_default_timezone_set('America/Mexico_City');
        $fecha_servidor = date('Y-m-d\TH:i:s');
        $fiscales["FECHA"] = $fecha_servidor;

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
                                    "ID_TICKET" => $id_ticket,
                                    "FOLIO_FACTURA" => "FT-".$id_ticket,
                                    "ID_DATOS_FACTURA" => $id_datos_factura,
                                    "TIPO_FACTURA" => $fiscales["EFECTO_COMPROBANTE"],
                                    "TICKET_GENERAL_O_ABIERTO" => "TICKET"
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

            // 🆕 PREPARAR DATOS PARA ACTUALIZACIÓN DEL TICKET
            $datos_actualizacion_ticket = [
                "ID_FACTURA" => $id_factura,
            ];

            // 🆕 SI EL TICKET NO TENÍA CLIENTE Y SE VALIDÓ/CREÓ UNO, ACTUALIZARLO TAMBIÉN
            if (empty($ticket["ID_CLIENTE"]) && !empty($cliente)) {
                $datos_actualizacion_ticket["ID_CLIENTE"] = $cliente;
            }

            // 🆕 ACTUALIZAR TICKET CON FACTURA Y CLIENTE (SI APLICA)
            $database->update("TBL_KUBOTIX_POS_VENTAS_TICKETS",
                                $datos_actualizacion_ticket,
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
                $mensaje_error = "Error en la actualización del ticket con factura y cliente: " . $error_info[2];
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

    // ==================== POST VALIDAR O CREAR CLIENTE FACTURACION =====================
    $router->map('POST', "$entidad/validar_o_crear_cliente_facturacion/", function() {
        global $database, $INSTANCIA, $USUARIO;

        $json_data = file_get_contents('php://input');
        $data_recibido = json_decode($json_data, true);

        $id_ticket = $data_recibido["ID_TICKET"] ?? null;
        $id_cliente = $data_recibido["ID_CLIENTE"] ?? null;
        $datos_cliente = $data_recibido["DATOS_CLIENTE"] ?? null;

        if (empty($id_ticket)) {
            $response = [
                "response" => "error",
                "title" => "Error de parámetros",
                "message" => "No se recibió el ID del ticket."
            ];
            print_r(json_encode($response));
            return;
        }

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function ($database) use ($INSTANCIA, $id_ticket, $id_cliente, $datos_cliente, &$codigo_error, &$mensaje_error, &$tipo_error, &$cliente_validado) {
            
            // 🔍 OBTENER DATOS DEL TICKET
            $ticket = $database->get("TBL_KUBOTIX_POS_VENTAS_TICKETS", [
                "ID_CLIENTE",
                "ID_FACTURA",
                "MONTO"
            ], [
                "ID" => $id_ticket,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]);

            if (!$ticket) {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró el ticket de venta especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            if (!empty($ticket["ID_FACTURA"])) {
                $codigo_error = "KBF-000002";
                $mensaje_error = "El ticket de venta ya ha sido facturado.";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            // 🔍 DETERMINAR CLIENTE FINAL
            $cliente_final = null;

            // ✅ OPCIÓN 1: Cliente del ticket
            if (!empty($ticket["ID_CLIENTE"])) {
                $cliente_final = $ticket["ID_CLIENTE"];
            }
            // ✅ OPCIÓN 2: ID cliente específico enviado
            elseif (!empty($id_cliente)) {
                $cliente_final = $id_cliente;
            }

            // 🆕 OPCIÓN 3: Buscar por RFC + NOMBRE SIMILAR en datos_cliente O CREAR NUEVO
            elseif (!empty($datos_cliente) && is_array($datos_cliente)) {
                
                // 🔍 VALIDAR DATOS MÍNIMOS PARA CREAR CLIENTE
                if (empty($datos_cliente['rfc'])) {
                    $codigo_error = "KBF-000010";
                    $mensaje_error = "El RFC del cliente es requerido para facturar.";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;
                }
                
                if (empty($datos_cliente['nombre'])) {
                    $codigo_error = "KBF-000017";
                    $mensaje_error = "El nombre del cliente es requerido para evitar ambigüedades.";
                    $tipo_error = "PARÁMETROS FALTANTES";
                    return false;
                }

                $rfc_cliente = strtoupper(trim($datos_cliente['rfc']));
                $nombre_cliente = trim($datos_cliente['nombre']);
                
                // 🔍 PASO 1: BUSCAR CLIENTE EXISTENTE POR RFC + NOMBRE EXACTO
                $cliente_existente = $database->get("TBL_KUBOTIX_COMERCIAL_CLIENTES", [
                    "ID",
                    "NOMBRE"
                ], [
                    "RFC" => $rfc_cliente,
                    "NOMBRE" => $nombre_cliente,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]);

                if ($cliente_existente) {
                    // ✅ CLIENTE EXISTE CON RFC + NOMBRE EXACTO
                    $cliente_final = $cliente_existente["ID"];
                } else {
                    // 🔍 PASO 2: BUSCAR CLIENTES CON EL MISMO RFC (PARA BÚSQUEDA SIMILAR)
                    $clientes_mismo_rfc = $database->select("TBL_KUBOTIX_COMERCIAL_CLIENTES", [
                        "ID",
                        "NOMBRE",
                        "RAZON_SOCIAL"
                    ], [
                        "RFC" => $rfc_cliente,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
                    ]);
                    
                    if ($clientes_mismo_rfc && count($clientes_mismo_rfc) > 0) {
                        // 🔍 PASO 3: BUSCAR SIMILITUD EN LOS NOMBRES
                        $cliente_similar = null;
                        $mayor_similitud = 0;
                        
                        foreach ($clientes_mismo_rfc as $cliente) {
                            // 🎯 CONVERTIR AMBOS NOMBRES A MAYÚSCULAS Y QUITAR ESPACIOS EXTRA
                            $nombre_bd = strtoupper(trim($cliente['NOMBRE']));
                            $nombre_buscado = strtoupper(trim($nombre_cliente));
                            
                            // 🎯 CALCULAR SIMILITUD (0-100%)
                            $similitud = 0;
                            similar_text($nombre_bd, $nombre_buscado, $similitud);
                            
                            // 🎯 TAMBIÉN VERIFICAR SI UNO CONTIENE AL OTRO
                            $contiene = (strpos($nombre_bd, $nombre_buscado) !== false) || 
                                    (strpos($nombre_buscado, $nombre_bd) !== false);
                            
                            // 🎯 SI LA SIMILITUD ES ALTA (>70%) O UNO CONTIENE AL OTRO, ES UNA COINCIDENCIA
                            if ($similitud > 70 || $contiene) {
                                if ($similitud > $mayor_similitud) {
                                    $mayor_similitud = $similitud;
                                    $cliente_similar = $cliente;
                                }
                            }
                        }
                        
                        if ($cliente_similar) {
                            // ✅ ENCONTRÓ CLIENTE SIMILAR - USAR ID EXISTENTE
                            $cliente_final = $cliente_similar["ID"];
                            
                            // 📝 LOG PARA DEBUG (opcional)
                            error_log("🔍 Cliente similar encontrado: '{$cliente_similar['NOMBRE']}' para búsqueda '{$nombre_cliente}' (Similitud: {$mayor_similitud}%)");
                            
                        } else {
                            // 🚨 CLIENTES CON MISMO RFC PERO NOMBRES MUY DIFERENTES
                            $nombres_existentes = array_map(function($cliente) {
                                return $cliente['NOMBRE'];
                            }, $clientes_mismo_rfc);
                            
                            $codigo_error = "KBF-000016";
                            $mensaje_error = "Ya existe(n) cliente(s) con el RFC '{$rfc_cliente}' pero con nombre(s) muy diferente(s): '" . implode("', '", $nombres_existentes) . "'. ¿Es '{$nombre_cliente}' el nombre correcto?";
                            $tipo_error = "RFC_DUPLICADO_NOMBRE_DIFERENTE";
                            return false;
                        }
                    } else {
                        // 🆕 NO HAY CLIENTES CON ESTE RFC - CREAR NUEVO CLIENTE
                        
                        // 🔍 VALIDAR DATOS REQUERIDOS PARA CREAR CLIENTE
                        $campos_requeridos = [
                            'regimen_fiscal' => 'Régimen fiscal',
                            'uso_cfdi' => 'Uso de CFDI',
                            'codigo_postal' => 'Código postal'
                        ];

                        foreach ($campos_requeridos as $campo => $descripcion) {
                            if (empty($datos_cliente[$campo])) {
                                $codigo_error = "KBF-000015";
                                $mensaje_error = "Faltan datos requeridos para crear el cliente: {$descripcion}";
                                $tipo_error = "PARÁMETROS FALTANTES";
                                return false;
                            }
                        }

                        // 🆕 CREAR DOMICILIO FISCAL PRIMERO
                        $database->insert("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE", [
                                "ID_INSTANCIA" => $INSTANCIA, 
                                "CLAVE_CODIGO_POSTAL" => $datos_cliente['codigo_postal'],
                                "ARCHIVADO" => 0 
                        ]);

                        if ($database->error()[2]) {
                            $codigo_error = "BDS-000031";
                            $mensaje_error = "Error al crear domicilio fiscal: " . $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        $id_domicilio = $database->id();

                        // 🆕 CREAR CLIENTE NUEVO
                        $database->insert("TBL_KUBOTIX_COMERCIAL_CLIENTES", [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "RFC" => $rfc_cliente,
                            "NOMBRE" => $nombre_cliente,
                            "RAZON_SOCIAL" => $datos_cliente['razon_social'] ?? $nombre_cliente,
                            "EMAIL" => $datos_cliente['email'] ?? '',
                            "TELEFONO_1" => $datos_cliente['telefono'] ?? '',
                            "ID_DOMICILIO_FISCAL_CLIENTE" => $id_domicilio,
                            "ARCHIVADO" => 0
                        ]);

                        if ($database->error()[2]) {
                            $codigo_error = "BDS-000030";
                            $mensaje_error = "Error al crear el cliente: " . $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }

                        $cliente_final = $database->id();

                        // 🆕 CREAR DATOS FISCALES DEL CLIENTE
                        $database->insert("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL", [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_CLIENTE" => $cliente_final,
                            "CLAVE_REGIMEN_FISCAL" => $datos_cliente['regimen_fiscal'],
                            "CLAVE_USO_CFDI" => $datos_cliente['uso_cfdi'],
                            "ARCHIVADO" => 0
                        ]);

                        if ($database->error()[2]) {
                            $codigo_error = "BDS-000032";
                            $mensaje_error = "Error al crear datos fiscales: " . $database->error()[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }
                }
            }

            else {
                $codigo_error = "KBF-000013";
                $mensaje_error = "Debe proporcionar un cliente válido para facturar.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            // 📝 ACTUALIZAR DATOS DEL CLIENTE SI SE PROPORCIONARON DATOS MODIFICADOS
            if (!empty($cliente_final) && !empty($datos_cliente) && is_array($datos_cliente)) {
                
                // 🔍 OBTENER DATOS ACTUALES DEL CLIENTE PARA COMPARAR
                $cliente_actual = $database->get("TBL_KUBOTIX_COMERCIAL_CLIENTES", [
                    "NOMBRE",
                    "RAZON_SOCIAL",
                    "EMAIL",
                    "TELEFONO_1",
                    "ID_DOMICILIO_FISCAL_CLIENTE"
                ], [
                    "ID" => $cliente_final,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]);

                if ($cliente_actual) {
                    // 📝 PREPARAR DATOS PARA ACTUALIZAR EN TBL_KUBOTIX_COMERCIAL_CLIENTES
                    $datos_actualizar_cliente = [];
                    
                    if (!empty($datos_cliente['nombre']) && trim($datos_cliente['nombre']) !== trim($cliente_actual['NOMBRE'])) {
                        $datos_actualizar_cliente['NOMBRE'] = trim($datos_cliente['nombre']);
                    }
                    
                    $razon_social_nueva = !empty($datos_cliente['razon_social']) ? trim($datos_cliente['razon_social']) : trim($datos_cliente['nombre']);
                    if (!empty($razon_social_nueva) && $razon_social_nueva !== trim($cliente_actual['RAZON_SOCIAL'])) {
                        $datos_actualizar_cliente['RAZON_SOCIAL'] = $razon_social_nueva;
                    }
                    
                    if (!empty($datos_cliente['email']) && trim($datos_cliente['email']) !== trim($cliente_actual['EMAIL'])) {
                        $datos_actualizar_cliente['EMAIL'] = trim($datos_cliente['email']);
                    }
                    
                    if (!empty($datos_cliente['telefono']) && trim($datos_cliente['telefono']) !== trim($cliente_actual['TELEFONO_1'])) {
                        $datos_actualizar_cliente['TELEFONO_1'] = trim($datos_cliente['telefono']);
                    }

                    // 📝 ACTUALIZAR TBL_KUBOTIX_COMERCIAL_CLIENTES SI HAY CAMBIOS
                    if (!empty($datos_actualizar_cliente)) {
                        $database->update("TBL_KUBOTIX_COMERCIAL_CLIENTES", $datos_actualizar_cliente, [
                            "ID" => $cliente_final,
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ARCHIVADO" => 0
                        ]);

                        $error_info = $database->error();
                        if ($error_info[2]) {
                            $codigo_error = "BDS-000033 | " . $error_info[1];
                            $mensaje_error = "Error al actualizar datos del cliente: " . $error_info[2];
                            $tipo_error = "CONSULTA SQL";
                            return false;
                        }
                    }

                    // 📝 ACTUALIZAR DOMICILIO FISCAL SI HAY CAMBIOS
                    if (!empty($datos_cliente['codigo_postal'])) {
                        $domicilio_actual = null;
                        if (!empty($cliente_actual['ID_DOMICILIO_FISCAL_CLIENTE'])) {
                            $domicilio_actual = $database->get("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE", [
                                "CLAVE_CODIGO_POSTAL"
                            ], [
                                "ID" => $cliente_actual['ID_DOMICILIO_FISCAL_CLIENTE'],
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0
                            ]);
                        }

                        if ($domicilio_actual) {
                            if (trim($datos_cliente['codigo_postal']) !== trim($domicilio_actual['CLAVE_CODIGO_POSTAL'])) {
                                $database->update("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE", [
                                    "CLAVE_CODIGO_POSTAL" => trim($datos_cliente['codigo_postal'])
                                ], [
                                    "ID" => $cliente_actual['ID_DOMICILIO_FISCAL_CLIENTE'],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]);

                                $error_info = $database->error();
                                if ($error_info[2]) {
                                    $codigo_error = "BDS-000034 | " . $error_info[1];
                                    $mensaje_error = "Error al actualizar domicilio fiscal: " . $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                        } else {
                            // 🆕 CREAR NUEVO DOMICILIO FISCAL SI NO EXISTE
                            $database->insert("TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE", [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "CLAVE_CODIGO_POSTAL" => trim($datos_cliente['codigo_postal']),
                                "ARCHIVADO" => 0
                            ]);

                            $error_info = $database->error();
                            if ($error_info[2]) {
                                $codigo_error = "BDS-000035 | " . $error_info[1];
                                $mensaje_error = "Error al crear domicilio fiscal: " . $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            $id_domicilio_nuevo = $database->id();
                            
                            // 🔗 VINCULAR DOMICILIO AL CLIENTE
                            $database->update("TBL_KUBOTIX_COMERCIAL_CLIENTES", [
                                "ID_DOMICILIO_FISCAL_CLIENTE" => $id_domicilio_nuevo
                            ], [
                                "ID" => $cliente_final,
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0
                            ]);
                        }
                    }

                    // 📝 ACTUALIZAR RÉGIMEN FISCAL Y USO CFDI SI HAY CAMBIOS
                    if (!empty($datos_cliente['regimen_fiscal']) || !empty($datos_cliente['uso_cfdi'])) {
                        $regimen_actual = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL", [
                            "ID",
                            "CLAVE_REGIMEN_FISCAL",
                            "CLAVE_USO_CFDI"
                        ], [
                            "ID_CLIENTE" => $cliente_final,
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ARCHIVADO" => 0,
                            "ORDER" => ["ID" => "DESC"]
                        ]);

                        if ($regimen_actual) {
                            $datos_actualizar_regimen = [];
                            
                            if (!empty($datos_cliente['regimen_fiscal']) && trim($datos_cliente['regimen_fiscal']) !== trim($regimen_actual['CLAVE_REGIMEN_FISCAL'])) {
                                $datos_actualizar_regimen['CLAVE_REGIMEN_FISCAL'] = trim($datos_cliente['regimen_fiscal']);
                            }
                            
                            if (!empty($datos_cliente['uso_cfdi']) && trim($datos_cliente['uso_cfdi']) !== trim($regimen_actual['CLAVE_USO_CFDI'])) {
                                $datos_actualizar_regimen['CLAVE_USO_CFDI'] = trim($datos_cliente['uso_cfdi']);
                            }

                            if (!empty($datos_actualizar_regimen) && !empty($regimen_actual['ID'])) {
                                $database->update("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL", $datos_actualizar_regimen, [
                                    "ID" => $regimen_actual['ID'],
                                    "ID_CLIENTE" => $cliente_final,
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ARCHIVADO" => 0
                                ]);

                                $error_info = $database->error();
                                if ($error_info[2]) {
                                    $codigo_error = "BDS-000036 | " . $error_info[1];
                                    $mensaje_error = "Error al actualizar régimen fiscal: " . $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                        } else {
                            // 🆕 CREAR NUEVO REGISTRO DE RÉGIMEN FISCAL SI NO EXISTE
                            if (!empty($datos_cliente['regimen_fiscal']) && !empty($datos_cliente['uso_cfdi'])) {
                                $database->insert("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL", [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $cliente_final,
                                    "CLAVE_REGIMEN_FISCAL" => trim($datos_cliente['regimen_fiscal']),
                                    "CLAVE_USO_CFDI" => trim($datos_cliente['uso_cfdi']),
                                    "ARCHIVADO" => 0
                                ]);

                                $error_info = $database->error();
                                if ($error_info[2]) {
                                    $codigo_error = "BDS-000037 | " . $error_info[1];
                                    $mensaje_error = "Error al crear régimen fiscal: " . $error_info[2];
                                    $tipo_error = "CONSULTA SQL";
                                    return false;
                                }
                            }
                        }
                    }
                }
            }

            //  OBTENER DATOS FISCALES COMPLETOS DEL CLIENTE (EXISTENTE O RECIÉN CREADO)
            $info_cliente = $database->get("TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL", [
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                "[>]TBL_KUBOTIX_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
            ], [
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
            ], [
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $cliente_final,
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
            ]);

            if (!$info_cliente) {
                $codigo_error = "KBF-000014";
                $mensaje_error = "Error al obtener los datos fiscales del cliente.";
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $cliente_validado = [
                "ID_CLIENTE" => $cliente_final,
                "DATOS_FISCALES" => $info_cliente,
                "TICKET" => [
                    "ID" => $id_ticket,
                    "TOTAL" => $ticket["MONTO"]
                ],
                "ACCION_REALIZADA" => !empty($ticket["ID_CLIENTE"]) ? "CLIENTE_DEL_TICKET" : 
                                    (!empty($id_cliente) ? "CLIENTE_ENVIADO" : 
                                    (isset($cliente_existente) ? "CLIENTE_ENCONTRADO" : "CLIENTE_CREADO"))
            ];

            return true;
        }, true);

        if ($respuesta) {
            $response = [
                "response" => "success",
                "title" => "Cliente validado",
                "message" => $cliente_validado["ACCION_REALIZADA"] === "CLIENTE_CREADO" ? 
                            "Cliente creado exitosamente y listo para facturar." : 
                            "Cliente validado y listo para facturar.",
                "data" => $cliente_validado
            ];
        } else {
            $response = [
                "response" => "error",
                "title" => "Error de validación",
                "message" => $mensaje_error,
                "codigo" => $codigo_error
            ];
        }

            print_r(json_encode($response));
    }, $entidad . "_validar_o_crear_cliente_facturacion");

    // ==================== GET BUSCAR CLIENTE POR RFC =====================
    $router->map('GET', "$entidad/buscar_cliente_por_rfc/", function() {
        global $database, $INSTANCIA, $USUARIO;

        $rfc = $_REQUEST["rfc"] ?? null;

        if (empty($rfc)) {
            $response = [
                "response" => "error",
                "title" => "Error de parámetros",
                "message" => "No se recibió el RFC."
            ];
            print_r(json_encode($response));
            return;
        }

        $rfc = strtoupper(trim($rfc));

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $rfc, &$clientes)
        {
            $clientes = $database->select("TBL_KUBOTIX_COMERCIAL_CLIENTES",
                [
                    "[<]TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["ID" => "ID_CLIENTE"],
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI" => "CLAVE"],
                    "[>]TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                ],
                [
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.NOMBRE",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.EMAIL(CORREO)",
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.TELEFONO_1(TELEFONO)",
                    "TBL_KUBOTIX_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                ],
                [
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.RFC" => $rfc,
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_COMERCIAL_CLIENTES.ARCHIVADO" => 0,
                    "TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0,
                    "ORDER" => ["TBL_KUBOTIX_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID" => "DESC"]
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
            if($clientes && count($clientes) > 0)
            {
                if(count($clientes) === 1)
                {
                    $response = [
                        "response" => "success",
                        "title" => "Cliente encontrado",
                        "message" => "Cliente encontrado correctamente",
                        "data" => $clientes[0],
                        "multiple" => false
                    ];
                }
                else
                {
                    $response = [
                        "response" => "success",
                        "title" => "Múltiples clientes encontrados",
                        "message" => "Se encontraron " . count($clientes) . " clientes con el mismo RFC. Seleccione el cliente correcto.",
                        "data" => $clientes,
                        "multiple" => true
                    ];
                }
            }
            else
            {
                $response = [
                    "response" => "success",
                    "title" => "Cliente no encontrado",
                    "message" => "No se encontró un cliente con el RFC proporcionado",
                    "data" => null,
                    "multiple" => false
                ];
            }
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
                        "RUTA_SERVICIO" => "GET::/buscar_cliente_por_rfc/",
                        "UBICACION_ARCHIVO" => "facturacion.php",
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
                    "title" =>  "No se pudo buscar el cliente",
                    "message" => "No se pudo buscar el cliente <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo buscar el cliente",
                    "message" => "No se pudo buscar el cliente. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_buscar_cliente_por_rfc22");

    // ==================== GET OBTENER FACTURA TIMBRADA DE UN TICKET BY ID_TICKET =====================
    $router->map('GET', "$entidad/obtener_factura_ticket/", function () {
        global $database, $INSTANCIA, $USUARIO;

        $id_ticket = $_REQUEST["id_ticket"];

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";

        $respuesta = $database->action(function($database) use($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, $id_ticket) 
        {
            if(!isset($id_ticket) || empty(trim($id_ticket))) {
                $codigo_error = "KBF-000009";
                $mensaje_error = "No se ha proporcionado un ID de ticket válido";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $data = $database->get("TBL_KUBOTIX_FACTURACION_FACTURA", 
                [
                    "[><]TBL_KUBOTIX_FACTURACION_DATOS_FACTURA" => ["TBL_KUBOTIX_FACTURACION_FACTURA.ID_DATOS_FACTURA" => "ID"],
                ], 
                [
                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID",
                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_TICKET",
                    "TBL_KUBOTIX_FACTURACION_FACTURA.FOLIO_FACTURA",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.ARCHIVO_XML_TIMBRADO(xml)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.UUID(uuid)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SELLO_DIGITAL_CFDI(sello_digital_cfdi)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SELLO_DIGITAL_SAT(sello_digital_sat)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CERTIFICADO_SAT(certificado_sat)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_EMISOR(rfc_emisor)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.RFC_RECEPTOR(rfc_receptor)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.TOTAL(total)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.SUBTOTAL(subtotal)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.FECHA_EXPEDICION_FACTURA(fecha_expedicion)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.LUGAR_EXPEDICION_FACTURA(lugar_expedicion)",
                    "TBL_KUBOTIX_FACTURACION_DATOS_FACTURA.CERTIFICADO_CSD_EMISOR(certificado_emisor)"
                ], 
                [
                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_TICKET" => $id_ticket,
                    "TBL_KUBOTIX_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_KUBOTIX_FACTURACION_FACTURA.ARCHIVADO" => 0,
                ]
            );

            $error_info = $database->error();
            if($error_info[2]) {
                $codigo_error = "BDF-0000071 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$data) {
                $codigo_error = "KBF-000010";
                $mensaje_error = "No se encontró factura para el ticket especificado.";
                $tipo_error = "VALIDACION DATA OBTENIDA";
                return false;
            }

            // ✅ AGREGAR: Extraer datos adicionales del XML si es necesario
            if(!empty($data['xml'])) {
                libxml_use_internal_errors(true);
                $xml = simplexml_load_string($data['xml']);
                
                if ($xml !== false) {
                    $namespaces = $xml->getNamespaces(true);
                    $xml->registerXPathNamespace('cfdi', $namespaces['cfdi']);
                    $xml->registerXPathNamespace('tfd', $namespaces['tfd']);

                    // Extraer datos adicionales del XML
                    $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
                    $version_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Version')[0];
                    $rfc_prov_certif = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@RfcProvCertif')[0];
                    $leyenda = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@Leyenda')[0];
                    $sello = (string) $xml->attributes()->Sello;

                    // Agregar a la respuesta
                    $data['fecha_timbrado'] = $fecha_timbrado;
                    $data['version_timbrado'] = $version_timbrado;
                    $data['rfc_prov_certif'] = $rfc_prov_certif;
                    $data['leyenda'] = $leyenda;
                    $data['sello'] = $sello;
                }
            }

            return true;
        }, true);

        if($respuesta) {
            $response = [
                "response" => "success",
                "data" => $data,
            ];
        } else {
            $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA) {
                $database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => $tipo_error,
                        "CODIGO" => $codigo_error,
                        "DESCRIPCION" => $mensaje_error,
                        "RUTA_SERVICIO" => "GET::/obtener_factura_ticket/",
                        "UBICACION_ARCHIVO" => "facturacion.php",
                        "USUARIO_INCIDENCIA" => $USUARIO
                    ]
                );

                if($database->error()[2])
                    return false;

                $id_error = $database->id();
                return true;
            }, true);
            
            if($respuesta_log_errores) {
                $response = [
                    "response" => "error",
                    "title" => "¡Error al obtener la factura!",
                    "message" => "No se pudo obtener la información de la factura <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                ];
            } else {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener factura",
                    "message" => "No se encontró factura para este ticket. <br> Código de error: <strong>" . $codigo_error . "</strong> <br>Mensaje: " . $mensaje_error . " <br><strong>Contacte a su administrador.</strong>"
                ];
            }
        }

        print_r(json_encode($response));

    }, $entidad . "_obtener_factura_ticket");

    //====Validar pedido para facturacion====
    $router->map('GET', "$entidad/validar_pedido/facturacion/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $pedido_encontrado = [];

        $numero_pedido = isset($_REQUEST["numero_pedido"]) ? $_REQUEST["numero_pedido"] : "";
        $fecha_pedido = isset($_REQUEST["fecha_pedido"]) ? $_REQUEST["fecha_pedido"] : "";
        $correo = isset($_REQUEST["correo"]) ? $_REQUEST["correo"] : "";

        $respuesta = $database->action(function($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$pedido_encontrado, &$numero_pedido, &$fecha_pedido, &$correo, &$data_cliente_asociado)
        {
            //Validacion de envio de numero de pedido
            if(empty($numero_pedido) || !isset($numero_pedido))
            {
                $codigo_error = "BDS-000051";
                $mensaje_error = "Se requiere el número de pedido";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
            
            //Validacion de envio de fecha de pedido
            if(empty($fecha_pedido) || !isset($fecha_pedido))
            {
                $codigo_error = "BDS-000052";
                $mensaje_error = "Se requiere la fecha de pedido";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            //Validacion de envio de correo
            if(empty($correo) || !isset($correo))
            {
                $codigo_error = "BDS-000053";
                $mensaje_error = "Se requiere el correo";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }

            $pedido_nombre_almacen = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO", 
                                                    [
                                                        "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],           
                                                    ],
                                                    [
                                                        "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                    ],
                                                    [
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $numero_pedido,
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0
                                                    ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000054 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //Validacion de existencia de almacen
            if(!$pedido_nombre_almacen || empty($pedido_nombre_almacen)) 
            {
                $codigo_error = "BDS-000054";
                $mensaje_error = "No existe un almacen con el nombre:".$pedido_nombre_almacen["NOMBRE_ALMACEN"];
                $tipo_error = "VALIDACION DE ALMACEN";
                return false;
            }

            if($pedido_nombre_almacen["NOMBRE_ALMACEN"] == "PICKUP")
            {
                $pedido_encontrado = $database->select("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                        [
                                                            "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                        
                                                        ],
                                                        [
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TELEFONO",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.FECHA_CREACION",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO_PAGO",
                                                            "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                        ],
                                                        [
                                                            "AND" => [
                                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $numero_pedido,
                                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0
                                                            ]
                                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000055 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            else if($pedido_nombre_almacen["NOMBRE_ALMACEN"] == "GENERAL")
            {
                $pedido_encontrado = $database->select("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                        [
                                                            "[>]TBL_NODUM_INVENTARIO_ALMACENES" => ["ID_ALMACEN" => "ID"],
                                                            "[>]TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES" => ["ID_DIRECCION" => "ID"],
                                                        
                                                        ],
                                                        [
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TELEFONO",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ESTATUS",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.FECHA_CREACION",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO_PAGO",
                                                            "TBL_NODUM_INVENTARIO_ALMACENES.NOMBRE_ALMACEN",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.CALLE",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.NUMERO_EXTERNO",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.NUMERO_INTERNO",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.COLONIA",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.MUNICIPIO",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.ESTADO",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.INDICACIONES",
                                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.CODIGO_POSTAL",
                                                        ],
                                                        [
                                                            "AND" => [
                                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $numero_pedido,
                                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0
                                                            ]
                                                        ]    
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000055 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }

            //Validacion de existencia de pedido
            if(count($pedido_encontrado) == 0)
            {
                $codigo_error = "BDS-000055";
                $mensaje_error = "No existe un pedido con el número: $numero_pedido";
                $tipo_error = "VALIDACION DE PEDIDO";
                return false;
            }

            //Validacion de fecha de pedido
            $fecha_bd = date('Y-m-d', strtotime($pedido_encontrado[0]["FECHA_CREACION"]));
            if($fecha_bd != $fecha_pedido)
            {
                $codigo_error = "BDS-000056";
                $mensaje_error = "La fecha no coincide con la fecha del pedido";
                $tipo_error = "VALIDACION DE PEDIDO";
                return false;
            }

            //Validacion de estatus de pedido
            if($pedido_encontrado[0]["ESTATUS"] != "ENTREGADO" && $pedido_encontrado[0]["ESTATUS"] != "ENVIADO")
            {
                $codigo_error = "BDS-000057";
                $mensaje_error = "El pedido no esta disponible para facturacion";
                $tipo_error = "VALIDACION DE PEDIDO";
                return false;
            }

            //Validacion de correo de pedido
            if($pedido_encontrado[0]["EMAIL"] != $correo)
            {
                $codigo_error = "BDS-000058";
                $mensaje_error = "El correo electrónico no coincide con el correo del pedido";
                $tipo_error = "VALIDACION DE PEDIDO";
                return false;
            }

            $pedido_factura = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                [
                                                    "ID_FACTURA",
                                                    "ID_CARRITO",
                                                    "ID_ALMACEN",
                                                    "NOTAS",
                                                    "COSTO_ENVIO"
                                                ],
                                                [
                                                    "ID" => $numero_pedido,
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000059 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!empty($pedido_factura["ID_FACTURA"]))
            {
                $factura = $database->get("TBL_NODUM_FACTURACION_FACTURA",
                                            ["[><]TBL_NODUM_FACTURACION_DATOS_FACTURA" => ["ID_DATOS_FACTURA" => "ID"]],
                                            [
                                                "TBL_NODUM_FACTURACION_FACTURA.ID",
                                                "TBL_NODUM_FACTURACION_DATOS_FACTURA.UUID",
                                                "TBL_NODUM_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_EMISOR",
                                                "TBL_NODUM_FACTURACION_DATOS_FACTURA.RAZON_SOCIAL_CLIENTE",
                                                "TBL_NODUM_FACTURACION_DATOS_FACTURA.TOTAL"
                                            ],
                                            [
                                                "TBL_NODUM_FACTURACION_FACTURA.ID" => $pedido_factura["ID_FACTURA"],
                                                "TBL_NODUM_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_FACTURACION_FACTURA.ARCHIVADO" => 0
                                            ]
                );

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000060 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if($factura)
                {
                    $pedido_encontrado[0]["PEDIDO_FACTURADO"] = true;
                    $pedido_encontrado[0]["ID_FACTURA"] = $factura["ID"];
                    $pedido_encontrado[0]["UUID"] = $factura["UUID"];
                    $pedido_encontrado[0]["RAZON_SOCIAL_EMISOR"] = $factura["RAZON_SOCIAL_EMISOR"];
                    $pedido_encontrado[0]["RAZON_SOCIAL_CLIENTE"] = $factura["RAZON_SOCIAL_CLIENTE"];
                    $pedido_encontrado[0]["TOTAL"] = $factura["TOTAL"];
                }
            }
            else
            {
                $pedido_encontrado[0]["PEDIDO_FACTURADO"] = false;

                if(empty($pedido_factura["ID_CARRITO"]))
                {
                    $codigo_error = "BDS-000059";
                    $mensaje_error = "El pedido no tiene carrito asociado";
                    $tipo_error = "VALIDACION DE PEDIDO";
                    return false;
                }
                
                $productos_sin_datos = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO",
                    [
                        "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                    ],
                    [
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO",
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA",
                        "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO"
                    ],
                    [
                        "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_CARRITO" => $pedido_factura["ID_CARRITO"],
                        "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0,
                        "OR" => [
                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO" => null,
                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => null,
                            "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => null
                        ]
                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000060 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if(count($productos_sin_datos) > 0)
                {
                    $productos_faltantes = array_map(function($p) {
                        return $p["NOMBRE_PRODUCTO"] . " (SKU: " . $p["SKU"] . ")";
                    }, $productos_sin_datos);

                    $codigo_error = "BDS-000061";
                    $mensaje_error = "Los siguientes productos no tienen datos fiscales configurados y no pueden facturarse: " . implode(", ", $productos_faltantes);
                    $tipo_error = "VALIDACION DE PRODUCTOS";
                    return false;
                }

                $productos_con_impuesto = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO",
                                                            [
                                                                "[>]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"]
                                                            ],
                                                            [
                                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID",
                                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_PRODUCTO",
                                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU",
                                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO",
                                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO"
                                                            ],
                                                            [
                                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_CARRITO" => $pedido_factura["ID_CARRITO"],
                                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0,
                                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "02"
                                                            ]
                );

                foreach($productos_con_impuesto as $prod)
                {
                    $tiene_impuestos = $database->has("TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS",
                        [
                            "ID_CARRITO_PRODUCTO" => $prod["ID"],
                            "ARCHIVADO" => 0
                        ]
                    );
                    
                    if(!$tiene_impuestos)
                    {
                        $impuestos_producto = [];

                        if($pedido_factura["ID_ALMACEN"] != null)
                        {
                            $impuestos_almacen = $database->select("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                [
                                    "ID",
                                    "CLAVE_IMPUESTO",
                                    "TIPO_FACTOR",
                                    "CLAVE_TASA_O_CUOTA",
                                    "VALOR_ASIGNADO_IMPUESTO"
                                ],
                                [
                                    "ID_PRODUCTO" => $prod["ID_PRODUCTO"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ALMACEN" => $pedido_factura["ID_ALMACEN"],
                                    "ARCHIVADO" => 0
                                ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = "BD-000070 | ".$error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            if(count($impuestos_almacen) > 0)
                            {
                                $impuestos_producto = $impuestos_almacen;
                            }
                        }

                        if(count($impuestos_producto) == 0)
                        {
                            $impuestos_generales = $database->select("TBL_NODUM_FACTURACION_PRODUCTO_IMPUESTO",
                                [
                                    "ID",
                                    "CLAVE_IMPUESTO",
                                    "TIPO_FACTOR",
                                    "CLAVE_TASA_O_CUOTA",
                                    "VALOR_ASIGNADO_IMPUESTO"
                                ],
                                [
                                    "ID_PRODUCTO" => $prod["ID_PRODUCTO"],
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_ALMACEN" => null,
                                    "ARCHIVADO" => 0
                                ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = "BD-000070 | ".$error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            $impuestos_producto = $impuestos_generales;
                        }

                        if(count($impuestos_producto) == 0)
                        {
                            $codigo_error = "BDS-000062";
                            $mensaje_error = "El producto '" . $prod["NOMBRE_PRODUCTO"] . "' (SKU: " . $prod["SKU"] . ") tiene objeto de impuesto configurado pero no tiene impuestos asignados en la configuración del producto";
                            $tipo_error = "VALIDACION DE IMPUESTOS";
                            return false;
                        }

                        foreach($impuestos_producto as $impuesto_prod)
                        {
                            $descripcion_impuesto = $database->get("TBL_KUBOTIX_FACTURACION_CATALOGO_IMPUESTOS",
                                [
                                    "DESCRIPCION"
                                ],
                                [
                                    "CLAVE" => $impuesto_prod["CLAVE_IMPUESTO"]
                                ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = "BD-000071 | ".$error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "CONSULTA SQL";
                                return false;
                            }

                            $insertar_impuesto = $database->insert("TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CARRITO_PRODUCTO" => $prod["ID"],
                                    "ID_PRODUCTO_IMPUESTO" => $impuesto_prod["ID"],
                                    "ID_IMPUESTO" => $impuesto_prod["CLAVE_TASA_O_CUOTA"],
                                    "CLAVE_IMPUESTO" => $impuesto_prod["CLAVE_IMPUESTO"],
                                    "IMPUESTO" => $descripcion_impuesto["DESCRIPCION"],
                                    "TIPO_IMPUESTO" => "TRASLADADO",
                                    "FACTOR" => $impuesto_prod["TIPO_FACTOR"],
                                    "PORCENTAJE_IMPUESTO" => $impuesto_prod["VALOR_ASIGNADO_IMPUESTO"],
                                    "USUARIO_CREACION" => $USUARIO
                                ]
                            );
                            $error_info = $database->error();
                            if($error_info[2])
                            {
                                $codigo_error = "BD-000072 | ".$error_info[1];
                                $mensaje_error = $error_info[2];
                                $tipo_error = "INSERCION SQL";
                                return false;
                            }
                        }
                    }
                }
            }

            //Caso de pedido asociado a un cliente previamente registrado
            $cliente_asociado = $database->select("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                    [
                                                        "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                        "[>]TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_NODUM_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                                                        "[>]TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_NODUM_COMERCIAL_CLIENTES.ID" => "ID_CLIENTE"],
                                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_COLONIAS" => ["TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_COLONIA" => "CLAVE"],
                                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MUNICIPIOS" => ["TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_MUNICIPIO" => "CLAVE"],
                                                        "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS" => ["TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_ESTADO" => "CLAVE"],
                                                    ],
                                                    [
                                                        "TBL_NODUM_COMERCIAL_CLIENTES.RAZON_SOCIAL",
                                                        "TBL_NODUM_COMERCIAL_CLIENTES.RFC",
                                                        "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                        "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                                                        "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.VIALIDAD(CALLE)",
                                                        "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.NO_EXTERIOR(NUMERO_EXTERNO)",
                                                        "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.NO_INTERIOR(NUMERO_INTERNO)",
                                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_COLONIAS.NOMBRE_ASENTAMIENTO(COLONIA)",
                                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_MUNICIPIOS.DESCRIPCION(MUNICIPIO)",
                                                        "TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS.NOMBRE_ESTADO(ESTADO)",
                                                        "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL",
                                                        "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_ESTADO",
                                                        "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_MUNICIPIO",
                                                        "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_COLONIA",
                                                        "TBL_NODUM_COMERCIAL_CLIENTES.TELEFONO_1",
                                                        "TBL_NODUM_COMERCIAL_CLIENTES.EMAIL",
                                                    ],
                                                    [
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_NODUM_COMERCIAL_CLIENTES.ARCHIVADO" => 0,
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL" => $correo,
                                                    ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BD-000063 | ".$error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(count($cliente_asociado) > 0)
            {
                $pedido_encontrado[0]["CLIENTE_ASOCIADO"] = true;
                $data_cliente_asociado = [
                    "RAZON_SOCIAL" => $cliente_asociado[0]["RAZON_SOCIAL"],
                    "RFC" => $cliente_asociado[0]["RFC"],
                    "CLAVE_REGIMEN_FISCAL" => $cliente_asociado[0]["CLAVE_REGIMEN_FISCAL"],
                    "CLAVE_USO_CFDI" => $cliente_asociado[0]["CLAVE_USO_CFDI"],
                    "CALLE" => $cliente_asociado[0]["CALLE"] ?? "",
                    "NUMERO_EXTERNO" => $cliente_asociado[0]["NUMERO_EXTERNO"] ?? "",
                    "NUMERO_INTERNO" => $cliente_asociado[0]["NUMERO_INTERNO"] ?? "",
                    "COLONIA" => $cliente_asociado[0]["COLONIA"] ?? "",
                    "MUNICIPIO" => $cliente_asociado[0]["MUNICIPIO"] ?? "",
                    "ESTADO" => $cliente_asociado[0]["ESTADO"] ?? "",
                    "TELEFONO_1" => $cliente_asociado[0]["TELEFONO_1"],
                    "EMAIL" => $cliente_asociado[0]["EMAIL"],
                    "CODIGO_POSTAL" => $cliente_asociado[0]["CLAVE_CODIGO_POSTAL"],
                    "CLAVE_ESTADO" => $cliente_asociado[0]["CLAVE_ESTADO"] ?? "",
                    "CLAVE_MUNICIPIO" => $cliente_asociado[0]["CLAVE_MUNICIPIO"] ?? "",
                    "CLAVE_COLONIA" => $cliente_asociado[0]["CLAVE_COLONIA"] ?? ""
                ];

                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BD-000064 | ".$error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                
                $id_cliente_encontrado = $database->get("TBL_NODUM_COMERCIAL_CLIENTES",
                    "ID",
                    [
                        "EMAIL" => $correo,
                        "ARCHIVADO" => 0,
                        "ID_INSTANCIA" => $INSTANCIA
                    ]
                );
                
                if($id_cliente_encontrado)
                {
                    $actualizar_cliente = $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                        [
                            "ID_CLIENTE" => $id_cliente_encontrado
                        ],
                        [
                            "ID" => $numero_pedido,
                            "ID_INSTANCIA" => $INSTANCIA
                        ]
                    );
                    
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BD-000065 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACIÓN ID_CLIENTE";
                        return false;
                    }
                }
                
                if($pedido_nombre_almacen["NOMBRE_ALMACEN"] == "GENERAL")
                {
                    $id_direccion_pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                        "ID_DIRECCION",
                        [
                            "ID" => $numero_pedido,
                            "ID_INSTANCIA" => $INSTANCIA
                        ]
                    );
                    
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BD-000069 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA ID_DIRECCION";
                        return false;
                    }
                }
                else if($pedido_nombre_almacen["NOMBRE_ALMACEN"] == "PICKUP")
                    {
                    $insertar_direccion = $database->insert("TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES",
                            [
                                "CALLE" => $cliente_asociado[0]["CALLE"],
                                "NUMERO_EXTERNO" => $cliente_asociado[0]["NUMERO_EXTERNO"],
                                "NUMERO_INTERNO" => $cliente_asociado[0]["NUMERO_INTERNO"],
                                "COLONIA" => $cliente_asociado[0]["COLONIA"],
                                "MUNICIPIO" => $cliente_asociado[0]["MUNICIPIO"],
                                "ESTADO" => $cliente_asociado[0]["ESTADO"],
                            "CODIGO_POSTAL" => $cliente_asociado[0]["CLAVE_CODIGO_POSTAL"],
                            "USUARIO_CREACION" => $USUARIO
                        ]
                    );
                    
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BD-000067 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "INSERCIÓN DIRECCIÓN";
                        return false;
                    }
                    
                    $id_direccion_nueva = $database->id();
                    
                    $actualizar_pedido_direccion = $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                            [
                            "ID_DIRECCION" => $id_direccion_nueva
                        ],
                        [
                            "ID" => $numero_pedido,
                            "ID_INSTANCIA" => $INSTANCIA
                            ]
                        );
                        
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                        $codigo_error = "BD-000068 | ".$error_info[1];
                            $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACIÓN ID_DIRECCION EN PEDIDO";
                            return false;
                        }
                    }
                }
            else
            {
                $id_cliente_encontrado = $database->get("TBL_NODUM_COMERCIAL_CLIENTES",
                    "ID",
                    [
                        "EMAIL" => $correo,
                        "ARCHIVADO" => 0,
                        "ID_INSTANCIA" => $INSTANCIA
                        ]
                    );
                    
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                    $codigo_error = "BD-000074 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA CLIENTE POR EMAIL";
                        return false;
                    }
                    
                if($id_cliente_encontrado)
                {
                    $cliente_por_email = $database->select("TBL_NODUM_COMERCIAL_CLIENTES",
                        [
                            "[>]TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                            "[>]TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["ID" => "ID_CLIENTE"],
                            "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_COLONIAS" => ["TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_COLONIA" => "CLAVE"],
                            "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MUNICIPIOS" => ["TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_MUNICIPIO" => "CLAVE"],
                            "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS" => ["TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_ESTADO" => "CLAVE"],
                        ],
                        [
                            "TBL_NODUM_COMERCIAL_CLIENTES.RAZON_SOCIAL",
                            "TBL_NODUM_COMERCIAL_CLIENTES.RFC",
                            "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                            "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                            "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.VIALIDAD",
                            "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.NO_EXTERIOR",
                            "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.NO_INTERIOR",
                            "TBL_KUBOTIX_FACTURACION_CATALOGO_COLONIAS.NOMBRE_ASENTAMIENTO(COLONIA)",
                            "TBL_KUBOTIX_FACTURACION_CATALOGO_MUNICIPIOS.DESCRIPCION(MUNICIPIO)",
                            "TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS.NOMBRE_ESTADO(ESTADO)",
                            "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.ENTRE_CALLES(REFERENCIAS)",
                            "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL",
                            "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_ESTADO",
                            "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_MUNICIPIO",
                            "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_COLONIA",
                            "TBL_NODUM_COMERCIAL_CLIENTES.TELEFONO_1",
                            "TBL_NODUM_COMERCIAL_CLIENTES.EMAIL",
                        ],
                        [
                            "TBL_NODUM_COMERCIAL_CLIENTES.ID" => $id_cliente_encontrado,
                            "TBL_NODUM_COMERCIAL_CLIENTES.ID_INSTANCIA" => $INSTANCIA,
                            "TBL_NODUM_COMERCIAL_CLIENTES.ARCHIVADO" => 0
                        ]
                    );
                    
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BD-000075 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA DATOS CLIENTE POR EMAIL";
                        return false;
                    }
                    
                    if(count($cliente_por_email) > 0)
                    {
                        $pedido_encontrado[0]["CLIENTE_ASOCIADO"] = true;
                        $data_cliente_asociado = [
                            "RAZON_SOCIAL" => $cliente_por_email[0]["RAZON_SOCIAL"],
                            "RFC" => $cliente_por_email[0]["RFC"],
                            "CLAVE_REGIMEN_FISCAL" => $cliente_por_email[0]["CLAVE_REGIMEN_FISCAL"],
                            "CLAVE_USO_CFDI" => $cliente_por_email[0]["CLAVE_USO_CFDI"],
                            "CALLE" => $cliente_por_email[0]["VIALIDAD"] ?? "",
                            "NUMERO_EXTERNO" => $cliente_por_email[0]["NO_EXTERIOR"] ?? "",
                            "NUMERO_INTERIOR" => $cliente_por_email[0]["NO_INTERIOR"] ?? "",
                            "COLONIA" => $cliente_por_email[0]["COLONIA"] ?? "",
                            "MUNICIPIO" => $cliente_por_email[0]["MUNICIPIO"] ?? "",
                            "ESTADO" => $cliente_por_email[0]["ESTADO"] ?? "",
                            "TELEFONO_1" => $cliente_por_email[0]["TELEFONO_1"],
                            "EMAIL" => $cliente_por_email[0]["EMAIL"],
                            "CODIGO_POSTAL" => $cliente_por_email[0]["CLAVE_CODIGO_POSTAL"],
                            "CLAVE_ESTADO" => $cliente_por_email[0]["CLAVE_ESTADO"] ?? "",
                            "CLAVE_MUNICIPIO" => $cliente_por_email[0]["CLAVE_MUNICIPIO"] ?? "",
                            "CLAVE_COLONIA" => $cliente_por_email[0]["CLAVE_COLONIA"] ?? ""
                        ];
                        
                        $actualizar_cliente = $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                        [
                                "ID_CLIENTE" => $id_cliente_encontrado
                        ],
                        [
                            "ID" => $numero_pedido,
                            "ID_INSTANCIA" => $INSTANCIA
                        ]
                    );
                    
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                            $codigo_error = "BD-000076 | ".$error_info[1];
                        $mensaje_error = $error_info[2];
                            $tipo_error = "ACTUALIZACIÓN ID_CLIENTE";
                        return false;
                        }
                    }
                }
            }

            return true;
        }, true);

        if(!$mensaje_error)
        {
            // Verificar si el pedido está facturado
            $esta_facturado = isset($pedido_encontrado[0]["PEDIDO_FACTURADO"]) && $pedido_encontrado[0]["PEDIDO_FACTURADO"] === true;
            //Verificar si el pedido esta asociado a un cliente previamente registrado
            $esta_asociado_a_cliente = isset($pedido_encontrado[0]["CLIENTE_ASOCIADO"]) && $pedido_encontrado[0]["CLIENTE_ASOCIADO"] === true;
                
            if($esta_facturado)
            {
                // Pedido YA facturado
                $response = [
                    "response" => "success",
                    "title" => "Pedido ya facturado",
                    "message" => "El pedido ya fue facturado. Puede descargar los archivos de la factura.",
                    "data" => $pedido_encontrado[0],
                    "pedido_valido" => true
                ];
            }
            else if($esta_asociado_a_cliente)
            {
                $response = [
                    "response" => "success",
                    "title" => "Pedido asociado a un cliente previamente registrado",
                    "message" => "El pedido ha sido validado correctamente, puede ser facturado con los datos del cliente asociado",
                    "data" => $pedido_encontrado[0],
                    "data_cliente_asociado" => $data_cliente_asociado,
                    "pedido_valido" => true
                ];
            }
            else
            {
                // Pedido no facturado y no asociado a un cliente previamente registrado
            $response = [
                "response" => "success",
                "title" => "¡Pedido encontrado!",
                    "message" => "El pedido ha sido validado correctamente y puede ser facturado",
                "data" => $pedido_encontrado[0],
                "pedido_valido" => true
            ];
            }
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$numero_pedido, &$fecha_pedido, &$correo)
            {
                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "API" => "PUBLICA",
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "GET::/validar_pedido/facturacion/",
                                        "UBICACION_ARCHIVO" => "nodum.php",
                                        "USUARIO_INCIDENCIA" => $USUARIO
                                    ]
                );

                $error_info = $database->error();
                if ($error_info[2]) 
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "INSERCION SQL";
                    return false;
                }
            }, true);

            if($respuesta_log_errores)
            {
                $response = [
                    "response" => "error",
                    "title" => "No se encontró el pedido",
                    "message" => "No se encontró el pedido con los datos proporcionados.<br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                    "pedido_valido" => false
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "Error al enviar la informacion",
                    "message" => "Error al enviar la informacion. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                    "pedido_valido" => false
                ];
            }
        }
        print_r(json_encode($response));
    }, $entidad."_validar_pedido_facturacion");


    //=============VALIDAR CLIENTE PARA FACTURACIÓN=============
    $router->map('POST', "$entidad/validar_cliente/facturacion/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $mensaje_actualizacion = "";

        $json_data = file_get_contents("php://input");
        $data = json_decode($json_data, true);

        if($data) {
            $_REQUEST = array_merge($_REQUEST, $data);
        }

        // Verificar si es modo preview
        $preview = isset($_REQUEST["preview"]) ? $_REQUEST["preview"] : false;

        $respuesta = $database->action(function($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$mensaje_actualizacion, $preview)
        {
            //Obtencion de datos de la solicitud
            $pedido = isset($_REQUEST["pedido"]) ? $_REQUEST["pedido"] : "";
            $razon_social = isset($_REQUEST["razon_social"]) ? $_REQUEST["razon_social"] : "";
            $nombre_almacen = isset($_REQUEST["nombre_almacen"]) ? $_REQUEST["nombre_almacen"] : "";
            $rfc = isset($_REQUEST["rfc"]) ? $_REQUEST["rfc"] : "";
            $codigo_postal = isset($_REQUEST["codigo_postal"]) ? $_REQUEST["codigo_postal"] : "";
            $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : "";
            $correo = isset($_REQUEST["correo"]) ? $_REQUEST["correo"] : "";
            $regimen_fiscal = isset($_REQUEST["regimen_fiscal_elegido"]) ? $_REQUEST["regimen_fiscal_elegido"] : "";
            $uso_cfdi = isset($_REQUEST["uso_cfdi_elegido"]) ? $_REQUEST["uso_cfdi_elegido"] : "";
            $clave_estado = isset($_REQUEST["clave_estado"]) ? $_REQUEST["clave_estado"] : "";
            $clave_municipio = isset($_REQUEST["clave_municipio"]) ? $_REQUEST["clave_municipio"] : "";
            $clave_colonia = isset($_REQUEST["clave_colonia"]) ? $_REQUEST["clave_colonia"] : "";

            //Envio de pedido vacio
            if(!isset($pedido) || empty($pedido))
            {
                $codigo_error = "BDS-000060";
                $mensaje_error = "Se requiere el pedido";
                $tipo_error = "VALIDACION DE CLIENTE";
                return false;
            }

            //Envio de razon social vacio
            if(!isset($razon_social) || empty($razon_social))
            {
                $codigo_error = "BDS-000061";
                $mensaje_error = "Se requiere la razón social";
                $tipo_error = "VALIDACION DE CLIENTE";
                return false;
            }

            //Envio de RFC vacio
            if(!isset($rfc) || empty($rfc))
            {
                $codigo_error = "BDS-000062";
                $mensaje_error = "Se requiere el RFC";
                $tipo_error = "VALIDACION DE CLIENTE";
                return false;
            }

            //Envio de codigo postal vacio
            if(!isset($codigo_postal) || empty($codigo_postal))
            {
                $codigo_error = "BDS-000063";
                $mensaje_error = "Se requiere el código postal";
                $tipo_error = "VALIDACION DE CLIENTE";
                return false;
            }

            //Envio de correo vacio
            if(!isset($correo) || empty($correo))
            {
                $codigo_error = "BDS-000065";
                $mensaje_error = "Se requiere el correo";
                $tipo_error = "VALIDACION DE CLIENTE";
                return false;
            }

            //Envio de regimen fiscal vacio
            if(!isset($regimen_fiscal) || empty($regimen_fiscal))
            {
                $codigo_error = "BDS-000066";
                $mensaje_error = "Se requiere el regimen fiscal";
                $tipo_error = "VALIDACION DE CLIENTE";
                return false;
            }

            //Envio de uso cfdi vacio
            if(!isset($uso_cfdi) || empty($uso_cfdi))
            {
                $codigo_error = "BDS-000067";
                $mensaje_error = "Se requiere el uso cfdi";
                $tipo_error = "VALIDACION DE CLIENTE";
                return false;
            }

            if(!isset($nombre_almacen) || empty($nombre_almacen))
            {
                $codigo_error = "BDS-000068";
                $mensaje_error = "Se requiere el nombre del almacen";
                $tipo_error = "VALIDACION DE CLIENTE";
                return false;
            }

            //===DIRECCION FISCAL===
            //Si es sucursal pickup
            if($nombre_almacen === "PICKUP")
            {
                $calle = isset($_REQUEST["direccion_calle"]) ? $_REQUEST["direccion_calle"] : "";
                $numero_exterior = isset($_REQUEST["direccion_numero_exterior"]) ? $_REQUEST["direccion_numero_exterior"] : "";
                $numero_interior = isset($_REQUEST["direccion_numero_interior"]) ? $_REQUEST["direccion_numero_interior"] : "";
                $numero_interior = trim($numero_interior) === "" ? null : $numero_interior;
                $colonia = isset($_REQUEST["direccion_colonia"]) ? $_REQUEST["direccion_colonia"] : "";
                $municipio = isset($_REQUEST["direccion_municipio"]) ? $_REQUEST["direccion_municipio"] : "";
                $estado = isset($_REQUEST["direccion_estado"]) ? $_REQUEST["direccion_estado"] : "";
                $codigo_postal = isset($_REQUEST["codigo_postal"]) ? $_REQUEST["codigo_postal"] : "";

                //Validacion de calle vacio
                if(!isset($calle) || empty($calle))
                {
                    $codigo_error = "BDS-000069";
                    $mensaje_error = "Se requiere la calle";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de numero exterior vacio
                if(!isset($numero_exterior) || empty($numero_exterior))
                {
                    $codigo_error = "BDS-000070";
                    $mensaje_error = "Se requiere el numero exterior";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de colonia vacio
                if(!isset($colonia) || empty($colonia))
                {
                    $codigo_error = "BDS-000071";
                    $mensaje_error = "Se requiere la colonia";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de municipio vacio
                if(!isset($municipio) || empty($municipio))
                {
                    $codigo_error = "BDS-000072";
                    $mensaje_error = "Se requiere el municipio";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de estado vacio
                if(!isset($estado) || empty($estado))
                {
                    $codigo_error = "BDS-000073";
                    $mensaje_error = "Se requiere el estado";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de codigo postal vacio
                if(!isset($codigo_postal) || empty($codigo_postal))
                {
                    $codigo_error = "BDS-000074";
                    $mensaje_error = "Se requiere el codigo postal";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Comparacion de datos de contacto
                $datos_contacto_actual = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                        [
                                                            "TELEFONO",
                                                            "EMAIL"
                                                        ],
                                                        [
                                                            "ID" => $pedido,
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000077";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $datos_contacto_nuevos = [
                    "TELEFONO" => $telefono,
                    "EMAIL" => $correo
                ];

                // Comparar teléfono
                if($datos_contacto_nuevos["TELEFONO"] !== $datos_contacto_actual["TELEFONO"])
                {
                    $mensaje_actualizacion .= "<b>Telefono:</b> " . $datos_contacto_actual["TELEFONO"] . " <b>-></b> " . $datos_contacto_nuevos["TELEFONO"] . "<br>";
                }

                // Comparar email
                if($datos_contacto_nuevos["EMAIL"] !== $datos_contacto_actual["EMAIL"])
                {
                    $mensaje_actualizacion .= "<b>Email:</b> " . $datos_contacto_actual["EMAIL"] . " <b>-></b> " . $datos_contacto_nuevos["EMAIL"] . "<br>";
                }

                // Si NO es preview, hacer las inserciones y actualizaciones
                if($preview != "true")
                {
                    $campos_contacto_a_actualizar = [];

                    // Comparar teléfono
                    if($datos_contacto_nuevos["TELEFONO"] !== $datos_contacto_actual["TELEFONO"])
                    {
                        $campos_contacto_a_actualizar["TELEFONO"] = $datos_contacto_nuevos["TELEFONO"];
                    }

                    // Comparar email
                    if($datos_contacto_nuevos["EMAIL"] !== $datos_contacto_actual["EMAIL"])
                    {
                        $campos_contacto_a_actualizar["EMAIL"] = $datos_contacto_nuevos["EMAIL"];
                    }

                    if(!empty($campos_contacto_a_actualizar))
                    {
                        $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                            $campos_contacto_a_actualizar,
                                            [
                                                "ID" => $pedido,
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
                        );
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000078";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "ACTUALIZACION SQL";
                            return false;
                        }
                    }
                }
            }
            else if($nombre_almacen === "GENERAL")
            {
                $calle = isset($_REQUEST["direccion_calle"]) ? $_REQUEST["direccion_calle"] : "";
                $numero_exterior = isset($_REQUEST["direccion_numero_exterior"]) ? $_REQUEST["direccion_numero_exterior"] : "";
                $numero_interior = isset($_REQUEST["direccion_numero_interior"]) ? $_REQUEST["direccion_numero_interior"] : "";
                $colonia = isset($_REQUEST["direccion_colonia"]) ? $_REQUEST["direccion_colonia"] : "";
                $municipio = isset($_REQUEST["direccion_municipio"]) ? $_REQUEST["direccion_municipio"] : "";
                $estado = isset($_REQUEST["direccion_estado"]) ? $_REQUEST["direccion_estado"] : "";
                $codigo_postal = isset($_REQUEST["codigo_postal"]) ? $_REQUEST["codigo_postal"] : "";

                //Validacion de calle vacio
                if(!isset($calle) || empty($calle))
                {
                    $codigo_error = "BDS-000077";
                    $mensaje_error = "Se requiere la calle";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de numero exterior vacio
                if(!isset($numero_exterior) || empty($numero_exterior))
                {
                    $codigo_error = "BDS-000078";
                    $mensaje_error = "Se requiere el numero exterior";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de colonia vacio
                if(!isset($colonia) || empty($colonia))
                {
                    $codigo_error = "BDS-000079";
                    $mensaje_error = "Se requiere la colonia";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de municipio vacio
                if(!isset($municipio) || empty($municipio))
                {
                    $codigo_error = "BDS-000080";
                    $mensaje_error = "Se requiere el municipio";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de estado vacio
                if(!isset($estado) || empty($estado))
                {
                    $codigo_error = "BDS-000081";
                    $mensaje_error = "Se requiere el estado";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Validacion de codigo postal vacio
                if(!isset($codigo_postal) || empty($codigo_postal))
                {
                    $codigo_error = "BDS-000082";
                    $mensaje_error = "Se requiere el codigo postal";
                    $tipo_error = "VALIDACION DE CLIENTE";
                    return false;
                }

                //Comparacion de valores de direccion para actualizacion
                $direccion_actual = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                    [
                                                        "[>]TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES" => ["ID_DIRECCION" => "ID"]
                                                    ],
                                                    [
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.ID",
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.CALLE",
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.COLONIA",
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.MUNICIPIO",
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.ESTADO",
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.NUMERO_EXTERNO",
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.NUMERO_INTERNO",
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO_DIRECCIONES.CODIGO_POSTAL",
                                                    ],
                                                    [
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $pedido,
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                                        "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0
                                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000083";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                $numero_interior_actual = isset($direccion_actual["NUMERO_INTERNO"]) && $direccion_actual["NUMERO_INTERNO"] !== "" ? $direccion_actual["NUMERO_INTERNO"] : null;

                $datos_actuales = [
                    "CALLE" => $calle,
                    "NUMERO_EXTERNO" => $numero_exterior,
                    "NUMERO_INTERNO" => $numero_interior,
                    "COLONIA" => $colonia,
                    "MUNICIPIO" => $municipio,
                    "ESTADO" => $estado,
                    "CODIGO_POSTAL" => $codigo_postal
                ];

                if($datos_actuales["CALLE"] !== $direccion_actual["CALLE"])
                {
                    $mensaje_actualizacion .= "<b>Calle:</b> " . $direccion_actual["CALLE"] . " <b>-></b> " . $datos_actuales["CALLE"] . "<br>";            
                }

                if($datos_actuales["NUMERO_EXTERNO"] !== $direccion_actual["NUMERO_EXTERNO"])
                {
                    $mensaje_actualizacion .= "<b>Numero exterior:</b> " . $direccion_actual["NUMERO_EXTERNO"] . " <b>-></b> " . $datos_actuales["NUMERO_EXTERNO"] . "<br>";
                }

                if($numero_interior !== $numero_interior_actual)
                    {
                    $mensaje_actualizacion .= "<b>Numero interior:</b> " . ($numero_interior_actual ? $numero_interior_actual : "") . " <b>-></b> " . ($numero_interior ? $numero_interior : "") . "<br>";
                }

                if($datos_actuales["COLONIA"] !== $direccion_actual["COLONIA"])
                {
                    $mensaje_actualizacion .= "<b>Colonia:</b> " . $direccion_actual["COLONIA"] . " <b>-></b> " . $datos_actuales["COLONIA"] . "<br>";
                }

                if($datos_actuales["MUNICIPIO"] !== $direccion_actual["MUNICIPIO"])
                {
                    $mensaje_actualizacion .= "<b>Municipio:</b> " . $direccion_actual["MUNICIPIO"] . " <b>-></b> " . $datos_actuales["MUNICIPIO"] . "<br>";
                }

                if($datos_actuales["ESTADO"] !== $direccion_actual["ESTADO"])
                {
                    $mensaje_actualizacion .= "<b>Estado:</b> " . $direccion_actual["ESTADO"] . " <b>-></b> " . $datos_actuales["ESTADO"] . "<br>";
                }

                if($datos_actuales["CODIGO_POSTAL"] !== $direccion_actual["CODIGO_POSTAL"])
                {
                    $mensaje_actualizacion .= "<b>Codigo postal:</b> " . $direccion_actual["CODIGO_POSTAL"] . " <b>-></b> " . $datos_actuales["CODIGO_POSTAL"] . "<br>";
                }

                //Comparacion de datos de contacto
                $datos_contacto_actual = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                        [
                                                            "TELEFONO",
                                                            "EMAIL"
                                                        ],
                                                        [
                                                            "ID" => $pedido,
                                                            "ID_INSTANCIA" => $INSTANCIA,
                                                            "ARCHIVADO" => 0
                                                        ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000084";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                // Crear array con los datos nuevos del request
                $datos_contacto_nuevos = [
                    "TELEFONO" => $telefono,
                    "EMAIL" => $correo
                ];

                // Comparar teléfono
                if($datos_contacto_nuevos["TELEFONO"] !== $datos_contacto_actual["TELEFONO"])
                {
                    $mensaje_actualizacion .= "<b>Telefono:</b> " . $datos_contacto_actual["TELEFONO"] . " <b>-></b> " . $datos_contacto_nuevos["TELEFONO"] . "<br>";
                }

                // Comparar email
                if($datos_contacto_nuevos["EMAIL"] !== $datos_contacto_actual["EMAIL"])
                {
                    $mensaje_actualizacion .= "<b>Email:</b> " . $datos_contacto_actual["EMAIL"] . " <b>-></b> " . $datos_contacto_nuevos["EMAIL"] . "<br>";
                }

                // Si NO es preview, hacer las actualizaciones
                if($preview != "true")
                {
                    $campos_contacto_a_actualizar = [];

                    // Comparar teléfono
                    if($datos_contacto_nuevos["TELEFONO"] !== $datos_contacto_actual["TELEFONO"])
                    {
                        $campos_contacto_a_actualizar["TELEFONO"] = $datos_contacto_nuevos["TELEFONO"];
                    }

                    // Comparar email
                    if($datos_contacto_nuevos["EMAIL"] !== $datos_contacto_actual["EMAIL"])
                    {
                        $campos_contacto_a_actualizar["EMAIL"] = $datos_contacto_nuevos["EMAIL"];
                    }

                    if(!empty($campos_contacto_a_actualizar))
                    {
                        $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                            $campos_contacto_a_actualizar,
                            [
                                "ID" => $pedido,
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ARCHIVADO" => 0
                            ]
                        );
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000085";
                            $mensaje_error = $error_info[2];
                            $tipo_error = "ACTUALIZACION SQL";
                            return false;
                        }
                    }
                }
            }

            // Si es preview, solo devolver las actualizaciones sin hacer más operaciones
            if($preview == "true")
            {
                return true;
            }

            //Obtener direccion completa desde las variables del request
            $direccion = $calle . ' #' . $numero_exterior;

            // Agregar número interior si existe
            if(!empty($numero_interior))
            {
                $direccion .= ' No.Int. ' . $numero_interior;
            }

            $direccion .= ', ' . $colonia;
            $direccion .= ', C.P. ' . $codigo_postal;
            $direccion .= ', ' . $municipio;
            $direccion .= ', ' . $estado;

            $nombre_cliente_data = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                            [
                                                "NOMBRE_CLIENTE"
                                            ],
                                            [
                                                "ID" => $pedido
                                            ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000088";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $nombre_cliente = $nombre_cliente_data["NOMBRE_CLIENTE"];
            
            //Insercion de datos de nuevo cliente
            $database->insert("TBL_NODUM_COMERCIAL_CLIENTES",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "NOMBRE" => $nombre_cliente,
                                    "RFC" => $rfc,
                                    "DIRECCION" => $direccion,
                                    "TELEFONO_1" => $telefono,
                                    "EMAIL" => $correo,
                                    "RAZON_SOCIAL" => $razon_social,
                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000089";
                $mensaje_error = $error_info[2];
                $tipo_error = "INSERCION SQL";
                return false;
            }

            $id_cliente_generado = $database->id();

            //Insercion de datos de domicilio fiscal del cliente
            $database->insert("TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "CLAVE_CODIGO_POSTAL" => $codigo_postal,
                                    "CLAVE_ESTADO" => $clave_estado,
                                    "CLAVE_MUNICIPIO" => $clave_municipio,
                                    "CLAVE_COLONIA" => $clave_colonia,
                                    "VIALIDAD" => $calle,
                                    "NO_EXTERIOR" => $numero_exterior,
                                    "NO_INTERIOR" => $numero_interior,
                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000090";
                $mensaje_error = $error_info[2];
                $tipo_error = "INSERCION SQL";
                return false;
            }

            $id_domicilio_fiscal_cliente = $database->id();

            //Insercion de datos de situacion fiscal del cliente
            $database->insert("TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                [
                                    "ID_INSTANCIA" => $INSTANCIA,
                                    "ID_CLIENTE" => $id_cliente_generado,
                                    "CLAVE_REGIMEN_FISCAL" => $regimen_fiscal,
                                    "CLAVE_USO_CFDI" => $uso_cfdi
                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000076";
                $mensaje_error = $error_info[2];
                $tipo_error = "INSERCION SQL";
                return false;
            }

            //Actualizar ids
            if($pedido)
            {
                $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                    [
                                        "ID_CLIENTE" => $id_cliente_generado,
                                    ],
                                    [
                                        "AND" => [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ID" => $pedido,
                                            "ARCHIVADO" => 0
                                        ]
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000077";
                    $mensaje_error = $error_info[2];
                    $tipo_error = "ACTUALIZACION SQL";
                    return false;
                }

                $database->update("TBL_NODUM_COMERCIAL_CLIENTES",
                                    [
                                        "ID_DOMICILIO_FISCAL_CLIENTE" => $id_domicilio_fiscal_cliente
                                    ],
                                    [
                                        "ID" => $id_cliente_generado,
                                    ]
                );
            }

            return true;
        }, true);

        if(!$mensaje_error)
        {
            if($preview == "true")
            {
                $response = [
                    "response" => "success",
                    "title" => "Preview de actualizaciones",
                    "message" => "Se mostrarán las siguientes actualizaciones:",
                    "mensaje_actualizacion" => $mensaje_actualizacion
                ];
            }
            else
            {
                $response = [
                    "response" => "success",
                    "title" => "¡Cliente validado!",
                    "message" => "El cliente ha sido validado correctamente",
                    "mensaje_actualizacion" => $mensaje_actualizacion
                ];
            }
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error)
            {
                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "API" => "PUBLICA",
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "POST::/validar_cliente_facturacion/",
                                        "UBICACION_ARCHIVO" => "nodum.php",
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
            }, true);

            if($respuesta_log_errores)
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo validar el cliente",
                    "message" => "No se pudo validar el cliente. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo validar el cliente",
                    "message" => "No se pudo validar el cliente. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                ];
            }
        }

        print_r(json_encode($response));

    }, $entidad."_validar_cliente_facturacion");

    //====Actualizar cliente facturacion====
    $router->map( 'PUT', "$entidad/actualizar_cliente/facturacion/", function() {
        global $database, $INSTANCIA, $USUARIO;

        $codigo_error = "";
        $mensaje_error = "";
        $tipo_error = "";
        $mensaje_actualizacion = "";

        $json_data = file_get_contents("php://input");
        $data = json_decode($json_data, true);

        if($data) {
            $_REQUEST = array_merge($_REQUEST, $data);
        }

        $preview = isset($_REQUEST["preview"]) ? $_REQUEST["preview"] : false;

        $respuesta = $database->action(function($database) use ($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$mensaje_actualizacion, $preview)
        {
            //Datos fiscales del cliente
            $pedido = isset($_REQUEST["pedido"]) ? $_REQUEST["pedido"] : "";
            $razon_social = isset($_REQUEST["razon_social"]) ? $_REQUEST["razon_social"] : "";
            $rfc = isset($_REQUEST["rfc"]) ? $_REQUEST["rfc"] : "";
            $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : "";
            $correo = isset($_REQUEST["correo"]) ? $_REQUEST["correo"] : "";
            $regimen_fiscal = isset($_REQUEST["regimen_fiscal_elegido"]) ? $_REQUEST["regimen_fiscal_elegido"] : "";
            $uso_cfdi = isset($_REQUEST["uso_cfdi_elegido"]) ? $_REQUEST["uso_cfdi_elegido"] : "";

            //Datos de la direccion fiscal del cliente
            $calle = isset($_REQUEST["direccion_calle"]) ? $_REQUEST["direccion_calle"] : "";
            $numero_exterior = isset($_REQUEST["direccion_numero_exterior"]) ? $_REQUEST["direccion_numero_exterior"] : "";
            $numero_interior = isset($_REQUEST["direccion_numero_interior"]) ? $_REQUEST["direccion_numero_interior"] : "";
            $numero_interior = trim($numero_interior) === "" ? null : $numero_interior;
            $colonia = isset($_REQUEST["direccion_colonia"]) ? $_REQUEST["direccion_colonia"] : "";
            $municipio = isset($_REQUEST["direccion_municipio"]) ? $_REQUEST["direccion_municipio"] : "";
            $estado = isset($_REQUEST["direccion_estado"]) ? $_REQUEST["direccion_estado"] : "";
            $codigo_postal = isset($_REQUEST["codigo_postal"]) ? $_REQUEST["codigo_postal"] : "";
            $clave_estado = isset($_REQUEST["clave_estado"]) ? $_REQUEST["clave_estado"] : "";
            $clave_municipio = isset($_REQUEST["clave_municipio"]) ? $_REQUEST["clave_municipio"] : "";
            $clave_colonia = isset($_REQUEST["clave_colonia"]) ? $_REQUEST["clave_colonia"] : "";

            $datos_cliente = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                            [
                                                "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                "[>]TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_NODUM_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                                                "[>]TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL" => ["TBL_NODUM_COMERCIAL_CLIENTES.ID" => "ID_CLIENTE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_COLONIAS" => ["TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_COLONIA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MUNICIPIOS" => ["TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_MUNICIPIO" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS" => ["TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_ESTADO" => "CLAVE"]
                                            ],
                                            [
                                                "TBL_NODUM_COMERCIAL_CLIENTES.ID(ID_CLIENTE)",
                                                "TBL_NODUM_COMERCIAL_CLIENTES.RAZON_SOCIAL",
                                                "TBL_NODUM_COMERCIAL_CLIENTES.RFC",
                                                "TBL_NODUM_COMERCIAL_CLIENTES.EMAIL",
                                                "TBL_NODUM_COMERCIAL_CLIENTES.TELEFONO_1",
                                                "TBL_NODUM_COMERCIAL_CLIENTES.DIRECCION(direccion_completa)",

                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID(ID_CLIENTE_REGIMEN_FISCAL)",
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",

                                                "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.ID(ID_DOMICILIO_FISCAL_CLIENTE)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_ESTADO",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_MUNICIPIO",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_COLONIA",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.VIALIDAD(CALLE)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.NO_EXTERIOR(NUMERO_EXTERNO)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.NO_INTERIOR(NUMERO_INTERNO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_COLONIAS.NOMBRE_ASENTAMIENTO(COLONIA)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_MUNICIPIOS.DESCRIPCION(MUNICIPIO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_ESTADOS.NOMBRE_ESTADO(ESTADO)",
                                                
                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TELEFONO",
                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.EMAIL(EMAIL_PEDIDO)"
                                            ],
                                            [
                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $pedido,
                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0
                                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000091 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            //Validacion de datos
            if(!$datos_cliente)
            {
                $codigo_error = "BDS-000091";
                $mensaje_error = "No se encontró el pedido o el cliente asociado";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de razon social
            if(!isset($razon_social) || empty($razon_social))
            {
                $codigo_error = "BDS-000092";
                $mensaje_error = "El campo razon social es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de rfc
            if(!isset($rfc) || empty($rfc))
            {
                $codigo_error = "BDS-000093";
                $mensaje_error = "El campo rfc es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de regimen fiscal
            if(!isset($regimen_fiscal) || empty($regimen_fiscal))
            {
                $codigo_error = "BDS-000094";
                $mensaje_error = "El campo regimen fiscal es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de uso cfdi
            if(!isset($uso_cfdi) || empty($uso_cfdi))
            {
                $codigo_error = "BDS-000095";
                $mensaje_error = "El campo uso cfdi es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de calle
            if(!isset($calle) || empty($calle))
            {
                $codigo_error = "BDS-000096";
                $mensaje_error = "El campo calle es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de numero exterior
            if(!isset($numero_exterior) || empty($numero_exterior))
            {
                $codigo_error = "BDS-000097";
                $mensaje_error = "El campo numero exterior es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de colonia
            if(!isset($colonia) || empty($colonia))
            {
                $codigo_error = "BDS-000098";
                $mensaje_error = "El campo colonia es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de municipio
            if(!isset($municipio) || empty($municipio))
            {
                $codigo_error = "BDS-000099";
                $mensaje_error = "El campo municipio es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de estado
            if(!isset($estado) || empty($estado))
            {
                $codigo_error = "BDS-000100";
                $mensaje_error = "El campo estado es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de codigo postal
            if(!isset($codigo_postal) || empty($codigo_postal))
            {
                $codigo_error = "BDS-000101";
                $mensaje_error = "El campo codigo postal es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de correo
            if(!isset($correo) || empty($correo))
            {
                $codigo_error = "BDS-000102";
                $mensaje_error = "El campo correo es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //Validacion de telefono
            if(!isset($telefono) || empty($telefono))
            {
                $codigo_error = "BDS-000103";
                $mensaje_error = "El campo telefono es obligatorio";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            //===Actualizacion de datos===
            if($datos_cliente["RAZON_SOCIAL"] != $razon_social)
            {
                $mensaje_actualizacion .= "<b>Razon social:</b> " . $datos_cliente["RAZON_SOCIAL"] . " <b>-></b> " . $razon_social . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_COMERCIAL_CLIENTES",
                                        [
                                            "RAZON_SOCIAL" => $razon_social
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000092 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            if($datos_cliente["RFC"] != $rfc)
            {
                $mensaje_actualizacion .= "<b>RFC:</b> " . $datos_cliente["RFC"] . " <b>-></b> " . $rfc . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_COMERCIAL_CLIENTES",
                                        [
                                            "RFC" => $rfc
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000093 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            $clave_regimen_fiscal_actual = isset($datos_cliente["CLAVE_REGIMEN_FISCAL"]) ? $datos_cliente["CLAVE_REGIMEN_FISCAL"] : null;
            $clave_uso_cfdi_actual = isset($datos_cliente["CLAVE_USO_CFDI"]) ? $datos_cliente["CLAVE_USO_CFDI"] : null;
            $id_cliente_regimen_fiscal_actual = isset($datos_cliente["ID_CLIENTE_REGIMEN_FISCAL"]) ? $datos_cliente["ID_CLIENTE_REGIMEN_FISCAL"] : null;

            if($clave_regimen_fiscal_actual != $regimen_fiscal || $clave_uso_cfdi_actual != $uso_cfdi)
            {
                if($clave_regimen_fiscal_actual != $regimen_fiscal)
                {
                    $mensaje_actualizacion .= "<b>Regimen fiscal:</b> " . ($clave_regimen_fiscal_actual ? $clave_regimen_fiscal_actual : "(vacio)") . " <b>-></b> " . $regimen_fiscal . "<br>";
                }
                if($clave_uso_cfdi_actual != $uso_cfdi)
                {
                    $mensaje_actualizacion .= "<b>Uso CFDI:</b> " . ($clave_uso_cfdi_actual ? $clave_uso_cfdi_actual : "(vacio)") . " <b>-></b> " . $uso_cfdi . "<br>";
                }
                
                if($preview != "true")
                {
                    if($id_cliente_regimen_fiscal_actual)
                    {
                        $database->update("TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                            [
                                                "CLAVE_REGIMEN_FISCAL" => $regimen_fiscal,
                                                "CLAVE_USO_CFDI" => $uso_cfdi,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID" => $id_cliente_regimen_fiscal_actual,
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0
                                            ]
                        );
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000094 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "ACTUALIZACION SQL";
                            return false;
                        }
                    }
                    else
                    {
                        $database->insert("TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_CLIENTE" => $datos_cliente["ID_CLIENTE"],
                                                "CLAVE_REGIMEN_FISCAL" => $regimen_fiscal,
                                                "CLAVE_USO_CFDI" => $uso_cfdi,
                                                "ARCHIVADO" => 0,
                                                "USUARIO_CREACION" => $USUARIO
                                            ]
                        );
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000094 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "INSERCION SQL";
                            return false;
                        }
                    }
                }
            }

            if($datos_cliente["CALLE"] != $calle)
            {
                $mensaje_actualizacion .= "<b>Calle:</b> " . $datos_cliente["CALLE"] . " <b>-></b> " . $calle . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                        [
                                            "VIALIDAD" => $calle
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_DOMICILIO_FISCAL_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000096 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            if($datos_cliente["NUMERO_EXTERNO"] != $numero_exterior)
            {
                $mensaje_actualizacion .= "<b>Numero exterior:</b> " . $datos_cliente["NUMERO_EXTERNO"] . " <b>-></b> " . $numero_exterior . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                        [
                                            "NO_EXTERIOR" => $numero_exterior
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_DOMICILIO_FISCAL_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000097 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            $numero_interior_actual = isset($datos_cliente["NUMERO_INTERNO"]) && $datos_cliente["NUMERO_INTERNO"] !== "" ? $datos_cliente["NUMERO_INTERNO"] : null;

            if($numero_interior !== $numero_interior_actual)
            {
                $mensaje_actualizacion .= "<b>Numero interior:</b> " . ($numero_interior_actual ? $numero_interior_actual : "(vacio)") . " <b>-></b> " . ($numero_interior ? $numero_interior : "") . "<br>";
                    if($preview != "true")
                    {
                        $database->update("TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                            [
                                                "NO_INTERIOR" => $numero_interior
                                            ],
                                            [
                                                "ID" => $datos_cliente["ID_DOMICILIO_FISCAL_CLIENTE"]
                                            ]
                        );
                        $error_info = $database->error();
                        if($error_info[2])
                        {
                            $codigo_error = "BDS-000098 | " . $error_info[1];
                            $mensaje_error = $error_info[2];
                            $tipo_error = "ACTUALIZACION SQL";
                            return false;
                    }
                }
            }

            if($datos_cliente["CLAVE_COLONIA"] != $clave_colonia)
            {
                $mensaje_actualizacion .= "<b>Colonia:</b> " . $datos_cliente["COLONIA"] . " <b>-></b> " . $colonia . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                        [
                                            "CLAVE_COLONIA" => $clave_colonia
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_DOMICILIO_FISCAL_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000099 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            if($datos_cliente["CLAVE_MUNICIPIO"] != $clave_municipio)
            {
                $mensaje_actualizacion .= "<b>Municipio:</b> " . $datos_cliente["MUNICIPIO"] . " <b>-></b> " . $municipio . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                        [
                                            "CLAVE_MUNICIPIO" => $clave_municipio
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_DOMICILIO_FISCAL_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000100 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            if($datos_cliente["CLAVE_ESTADO"] != $clave_estado)
            {
                $mensaje_actualizacion .= "<b>Estado:</b> " . $datos_cliente["ESTADO"] . " <b>-></b> " . $estado . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                        [
                                            "CLAVE_ESTADO" => $clave_estado
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_DOMICILIO_FISCAL_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000101 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            if($datos_cliente["CODIGO_POSTAL"] != $codigo_postal)
            {
                $mensaje_actualizacion .= "<b>Codigo postal:</b> " . $datos_cliente["CODIGO_POSTAL"] . " <b>-></b> " . $codigo_postal . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE",
                                        [
                                            "CLAVE_CODIGO_POSTAL" => $codigo_postal
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_DOMICILIO_FISCAL_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000103 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            //Obtener direccion completa desde las variables del request
            $direccion = $calle . ' #' . $numero_exterior;

            if(!empty($numero_interior))
            {
                $direccion .= ' No.Int. ' . $numero_interior;
            }

            $direccion .= ', ' . $colonia;
            $direccion .= ', C.P. ' . $codigo_postal;
            $direccion .= ', ' . $municipio;
            $direccion .= ', ' . $estado;

            if($datos_cliente["direccion_completa"] != $direccion)
            {
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_COMERCIAL_CLIENTES",
                                        [
                                            "DIRECCION" => $direccion
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000105 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }
            

            if($datos_cliente["EMAIL_PEDIDO"] != $correo)
            {
                $mensaje_actualizacion .= "<b>Correo:</b> " . $datos_cliente["EMAIL_PEDIDO"] . " <b>-></b> " . $correo . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_COMERCIAL_CLIENTES",
                                        [
                                            "EMAIL" => $correo
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000106 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
            
                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "EMAIL" => $correo
                                        ],
                                        [
                                            "ID" => $pedido,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000107 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            if($datos_cliente["TELEFONO_1"] != $telefono)
            {
                $mensaje_actualizacion .= "<b>Telefono:</b> " . $datos_cliente["TELEFONO_1"] . " <b>-></b> " . $telefono . "<br>";
                if($preview != "true")
                {
                    $database->update("TBL_NODUM_COMERCIAL_CLIENTES",
                                        [
                                            "TELEFONO_1" => $telefono
                                        ],
                                        [
                                            "ID" => $datos_cliente["ID_CLIENTE"]
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000108 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }

                    $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                                            "TELEFONO" => $telefono
                                        ],
                                        [
                                            "ID" => $pedido,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
                    );
                    $error_info = $database->error();
                    if($error_info[2])
                    {
                        $codigo_error = "BDS-000109 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "ACTUALIZACION SQL";
                        return false;
                    }
                }
            }

            //Validacion de mismos campos a actualizar
            if(!isset($mensaje_actualizacion) || empty($mensaje_actualizacion))
            {
                $codigo_error = "BDS-000110";
                $mensaje_error = "No hay cambios que realizar. Haga al menos un cambio para continuar.";
                $tipo_error = "VALIDACION DE DATOS";
                return false;
            }

            return true;
        }, true);

        if(!$mensaje_error)
        {
            if($preview == "true")
            {
                $response = [
                    "response" => "success",
                    "title" => "Actualizaciones por realizar",
                    "message" => $mensaje_actualizacion ? "Se realizarán las siguientes actualizaciones: <br><br>" . $mensaje_actualizacion . "<br>¿Está seguro de que desea continuar?" : "No hay cambios que realizar",
                ];
            }
            else
            {
                $response = [
                    "response" => "success",
                    "title" => "¡Cliente actualizado correctamente!",
                    "message" => $mensaje_actualizacion ? "El cliente se ha actualizado correctamente.<br><br><b>Cambios realizados:</b><br>" . $mensaje_actualizacion : "El cliente se ha actualizado correctamente",
                ];
            }
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "API" => "PUBLICA",
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "PUT::/actualizar_cliente/facturacion/",
                                        "UBICACION_ARCHIVO" => "nodum.php",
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
                    "title" => "No se pudo actualizar el cliente",
                    "message" => "No se pudo actualizar el cliente. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo actualizar el cliente",
                    "message" => "No se pudo actualizar el cliente. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>",
                ];
            }
        }

        print_r(json_encode($response));

    }, $entidad."_actualizar_cliente_facturacion");

    //=======OBTENER DATOS CONFIGURACION FACTURACION=======
    $router->map('GET',"$entidad/datos_configuracion/facturacion/", function () {
        GLOBAL $database, $USUARIO, $INSTANCIA;
        
        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $pedido = isset($_REQUEST["pedido"]) ? $_REQUEST["pedido"] : "";
        $exportacion = isset($_REQUEST["exportacion"]) ? $_REQUEST["exportacion"] : "";
        $efecto_comprobante = isset($_REQUEST["efecto_comprobante"]) ? $_REQUEST["efecto_comprobante"] : "";
        $moneda = isset($_REQUEST["moneda"]) ? $_REQUEST["moneda"] : "";
        $metodo_pago = isset($_REQUEST["metodo_pago"]) ? $_REQUEST["metodo_pago"] : "";
        $forma_pago = isset($_REQUEST["forma_pago"]) ? $_REQUEST["forma_pago"] : "";
        
        $respuesta = $database->action(function($database)use($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$pedido, &$exportacion, &$efecto_comprobante, &$moneda, &$metodo_pago, &$forma_pago, &$datos_configuracion_facturacion)
        {
            if(!isset($pedido) || empty($pedido))
            {
                $codigo_error = "CONF-001";
                $mensaje_error = "El pedido es requerido";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            if(!isset($exportacion) || empty($exportacion))
            {
                $codigo_error = "CONF-002";
                $mensaje_error = "La exportacion es requerida";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            
            if(!isset($efecto_comprobante) || empty($efecto_comprobante))
            {
                $codigo_error = "CONF-003";
                $mensaje_error = "El efecto del comprobante es requerido";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            if(!isset($moneda) || empty($moneda))
            {
                $codigo_error = "CONF-004";
                $mensaje_error = "La moneda es requerida";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            if(!isset($metodo_pago) || empty($metodo_pago))
            {
                $codigo_error = "CONF-005";
                $mensaje_error = "El metodo de pago es requerido";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            if(!isset($forma_pago) || empty($forma_pago))
            {
                $codigo_error = "CONF-006";
                $mensaje_error = "La forma de pago es requerida";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }

            $dato_exportacion = $database->get("TBL_KUBOTIX_FACTURACION_CATALOGO_EXPORTACION",
                                                [
                                                    "DESCRIPCION",
                                                ],
                                                [
                                                    "CLAVE" => $exportacion,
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

            $dato_efecto_comprobante = $database->get("TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE",
                                                    [
                                                        "DESCRIPCION",
                                                    ],
                                                    [
                                                        "CLAVE" => $efecto_comprobante,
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

            $dato_moneda = $database->get("TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS",
                                            [
                                                "DESCRIPCION",
                                            ],
                                            [
                                                "CLAVE" => $moneda,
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

            $dato_metodo_pago = $database->get("TBL_KUBOTIX_FACTURACION_CATALOGO_METODO_PAGO",
                                            [
                                                "DESCRIPCION",
                                            ],
                                            [
                                                "CLAVE" => $metodo_pago,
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

            $dato_forma_pago = $database->get("TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO",
                                            [
                                                "DESCRIPCION",
                                            ],
                                            [
                                                "CLAVE" => $forma_pago,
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

            $datos_compra = $database->select("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                                [
                                                    "[>]TBL_NODUM_VENTAS_CARRITO" => ["ID_CARRITO" => "ID"],
                                                    "[>]TBL_NODUM_VENTAS_CARRITO_PRODUCTO" => ["ID_CARRITO" => "ID_CARRITO"],
                                                ],
                                                [
                                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NOTAS",
                                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.COSTO_ENVIO",
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD",
                                                ],
                                                [
                                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $pedido,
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

            $cantidad_total_articulos = 0;
            $total_compra = 0;

            if(!empty($datos_compra))
            {
            foreach($datos_compra as $producto)
            {
                    if(isset($producto["CANTIDAD"]))
                    {
                        $cantidad_total_articulos += intval($producto["CANTIDAD"]);
            }
                }

                if(isset($datos_compra[0]))
                {
                    $valor_notas = isset($datos_compra[0]["NOTAS"]) ? round(floatval($datos_compra[0]["NOTAS"]), 2) : 0;
                    $costo_envio = isset($datos_compra[0]["COSTO_ENVIO"]) ? round(floatval($datos_compra[0]["COSTO_ENVIO"]), 2) : 0;
                    $total_compra = $valor_notas + $costo_envio;
                }
            }

            $email_contacto = $database->get("TBL_WEBSITE_SITIOS",
                                            [
                                                "EMAILS",
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA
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

            $datos_configuracion_facturacion = [
                "exportacion" => $exportacion,
                "efecto_comprobante" => $efecto_comprobante,
                "moneda" => $moneda,
                "metodo_pago" => $metodo_pago,
                "forma_pago" => $forma_pago,
                "descripcion_exportacion" => trim($dato_exportacion["DESCRIPCION"]),
                "descripcion_efecto_comprobante" => trim($dato_efecto_comprobante["DESCRIPCION"]),
                "descripcion_moneda" => trim($dato_moneda["DESCRIPCION"]),
                "descripcion_metodo_pago" => trim($dato_metodo_pago["DESCRIPCION"]),
                "descripcion_forma_pago" => trim($dato_forma_pago["DESCRIPCION"]),
                "total_compra" => $total_compra,
                "total_productos" => $cantidad_total_articulos,
                "email_contacto" => isset($email_contacto["EMAILS"]) ? $email_contacto["EMAILS"] : ""
            ];

        },true);

        if(!$mensaje_error)
        {
            $response = [
                "response" => "success",
                "title" => "Datos de configuracion de facturacion obtenidos correctamente",
                "message" => "Datos de configuracion de facturacion obtenidos correctamente",
                "data" => $datos_configuracion_facturacion
            ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "API" => "PUBLICA",
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "GET::/datos_configuracion/facturacion/",
                                        "UBICACION_ARCHIVO" => "nodum.php"
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    return false;
                }
            }, true);

            if($respuesta_log_errores)
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo obtener los datos de configuracion de facturacion",
                    "message" => "No se pudo obtener datos de configuracion de facturacion <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo obtener los datos de configuracion de facturacion",
                    "message" => "No se pudo obtener datos de configuracion de facturacion <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_get_datos_configuracion_facturacion");

    //=======OBTENER DATOS DEL EMISOR=======
    $router->map('GET',"$entidad/emisor_nodum/", function () {
        GLOBAL $database, $USUARIO, $INSTANCIA;

        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $respuesta = $database->action(function($database)use($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$datos_emisor)
        {
            $datos_emisor = $database->get("TBL_NODUM_FACTURACION_EMISOR",
                                            [
                                                "[>]TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_NODUM_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                                                "[>]TBL_NODUM_FACTURACION_DOMICILIO_EMISOR" => ["TBL_NODUM_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"]
                                            ],
                                            [
                                                "TBL_NODUM_FACTURACION_EMISOR.NOMBRE",
                                                "TBL_NODUM_FACTURACION_EMISOR.APELLIDO_PATERNO",
                                                "TBL_NODUM_FACTURACION_EMISOR.APELLIDO_MATERNO",
                                                "TBL_NODUM_FACTURACION_EMISOR.RFC(RFC_EMISOR)",
                                                "TBL_NODUM_FACTURACION_EMISOR.RAZON_SOCIAL(RAZON_SOCIAL_EMISOR)",
                                                "TBL_NODUM_FACTURACION_EMISOR.RAZON_SOCIAL(NOMBRE_EMISOR)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_EMISOR)",
                                                "TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL(CLAVE_REGIMEN_FISCAL_EMISOR)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_EMISOR)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL(CLAVE_CODIGO_POSTAL)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.VIALIDAD(VIALIDAD_EMISOR)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.TIPO_VIALIDAD(TIPO_VIALIDAD_EMISOR)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.NO_EXTERIOR(NO_EXTERIOR_EMISOR)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.NO_INTERIOR(NO_INTERIOR_EMISOR)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.ENTRE_CALLES(ENTRE_CALLES_EMISOR)"
                                            ],
                                            [
                                                "TBL_NODUM_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_FACTURACION_EMISOR.ARCHIVO_CER[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.ARCHIVO_KEY[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.PASSWORD_CER[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.ARCHIVADO" => 0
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

            if(!$datos_emisor)
            {
                $codigo_error = "INT-001";
                $mensaje_error = "No se encontraron datos del emisor";
                $tipo_error = "PARAMETROS FALTANTES";
                return false;
            }
            
            return true;
        }, true);

        if(!$mensaje_error)
        {
            $response = [
                "response" => "success",
                "title" => "Datos del emisor obtenidos correctamente",
                "message" => "Datos del emisor obtenidos correctamente",
                "data" => $datos_emisor
            ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "API" => "PUBLICA",
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "GET::/facturacion/emisor/",
                                        "UBICACION_ARCHIVO" => "nodum.php"
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "INSERCION SQL";
                }

            }, true);
            
            if($respuesta_log_errores)
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo obtener los datos del emisor",
                    "message" => "No se pudo obtener los datos del emisor <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo obtener los datos del emisor",
                    "message" => "No se pudo obtener los datos del emisor <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                ];
            }
        }

        print_r(json_encode($response));

    }, $entidad."_get_facturacion_emisor");

    //=======OBTENER METODOS PAGO=======
    $router->map('GET',"$entidad/obtener/formas/pago/", function () {
        GLOBAL $database, $USUARIO, $INSTANCIA;
        $codigo_error = null;
        $mensaje_error = null;
        $tipo_error = null;

        $respuesta = $database->action(function($database)use($INSTANCIA, $USUARIO, &$codigo_error, &$mensaje_error, &$tipo_error, &$metodos_pago)
        {
            $metodos_pago = $database->select("TBL_KUBOTIX_FACTURACION_CATALOGO_FORMA_PAGO",
                                                [
                                                    "CLAVE",
                                                    "DESCRIPCION",
                                                ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-0000200";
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
                "title" => "Metodos de pago obtenidos correctamente",
                "message" => "Metodos de pago obtenidos correctamente",
                "data" => $metodos_pago
            ];
        }
        else
        {
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "API" => "PUBLICA",
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "GET::/obtener/metodos/pago",
                                        "UBICACION_ARCHIVO" => "facturacion.php"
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
                return true;
            }, true);

            if($respuesta_log_errores)
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudieron obtener los metodos de pago",
                    "message" => "No se pudieron obtener los metodos de pago <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                ];
            }
            else
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudieron obtener los metodos de pago",
                    "message" => "No se pudieron obtener los metodos de pago <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
                ];
            }
        }

        print_r(json_encode($response));
    }, $entidad."_obtener_metodos_pago");

    //=======OBTENER DATOS DEL PEDIDO FACTURA=======
    $router->map('GET',"$entidad/datos_previsualizacion/facturacion/", function () {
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
                                                    "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO(VALOR_UNITARIO)", //checar porque debe ser el original
                                                    "IMPORTE" => Medoo\Medoo::raw("COALESCE(TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_TOTAL, TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD * TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO, 0)"),
                                                    "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)",
                                                    "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                    "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                    "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                    "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                                                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.COSTO_ENVIO(COSTO_ENVIO)",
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

            $costo_envio = 0;
            //Poner costo envio
            if(!empty($datos_pedido))
            {
                $costo_envio = floatval($datos_pedido[0]["COSTO_ENVIO"] ?? 0);
            }

            //logica de impuestos
            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            $plantilla_impuestos_envio = [];

            foreach($datos_pedido as $index => &$detalle)
            {
                if(isset($detalle["COSTO_ENVIO"]))
                {
                    unset($detalle["COSTO_ENVIO"]);
                }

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

                        foreach($impuestos_trasladados_filtrados as $impuesto_envio)
                        {
                            $key_envio = $impuesto_envio["IMPUESTO"] . "_" . $impuesto_envio["TIPO_IMPUESTO"] . "_" . $impuesto_envio["FACTOR"] . "_" . $impuesto_envio["TASA_CUOTA"];
                            if(!isset($plantilla_impuestos_envio[$key_envio]))
                            {
                                $plantilla_impuestos_envio[$key_envio] = $impuesto_envio;
                            }
                        }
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

                $detalle["VALOR_UNITARIO"] = number_format(floatval($detalle["VALOR_UNITARIO"]), 2, '.', '');
                $detalle["IMPORTE"] = number_format(floatval($detalle["IMPORTE"]), 2, '.', '');

                if(isset($detalle["IMPUESTOS"]) && is_array($detalle["IMPUESTOS"]))
                {
                    foreach($detalle["IMPUESTOS"] as &$detalle_impuesto)
                    {
                        if(isset($detalle_impuesto["IMPORTE_UNITARIO"]))
                        {
                            $detalle_impuesto["IMPORTE_UNITARIO"] = number_format(floatval($detalle_impuesto["IMPORTE_UNITARIO"]), 2, '.', '');
                        }

                        if(isset($detalle_impuesto["IMPORTE"]))
                        {
                            $detalle_impuesto["IMPORTE"] = number_format(floatval($detalle_impuesto["IMPORTE"]), 2, '.', '');
                        }
                    }
                    unset($detalle_impuesto);
                }
            }

            unset($detalle);

            if($costo_envio > 0)
            {
                $tasa_envio = 0.16;
                $base_envio = round($costo_envio / (1 + $tasa_envio), 2);
                $importe_impuesto_envio = round($costo_envio - $base_envio, 2);

                $subtotal += $base_envio;
                $total_impuestos_trasladados += $importe_impuesto_envio;

                $detalle_envio = [
                    "CLAVE_PRODUCTO" => "78101800",
                    "NO_IDENTIFICACION" => "ENVIO",
                    "CANTIDAD" => "1",
                    "CLAVE_UNIDAD" => "E48",
                    "UNIDAD" => "Servicio",
                    "VALOR_UNITARIO" => number_format($base_envio, 2, '.', ''),
                    "IMPORTE" => number_format($base_envio, 2, '.', ''),
                    "DESCRIPCION" => "Entrega de correo",
                    "DESCUENTO" => number_format(0, 2, '.', ''),
                    "CLAVE_IMPUESTO" => "02",
                    "OBJETO_IMPUESTO" => $datos_pedido[0]["OBJETO_IMPUESTO"] ?? "Servicio de envío",
                    "IMPUESTOS" => [
                        [
                            "CLAVE_IMPUESTO" => "IVA",
                            "IMPUESTO" => "IVA",
                            "TIPO_IMPUESTO" => "TRASLADADO",
                            "FACTOR" => "TASA",
                            "TASA_CUOTA" => number_format($tasa_envio, 6, '.', ''),
                            "IMPORTE_UNITARIO" => number_format($importe_impuesto_envio, 2, '.', ''),
                            "IMPORTE" => number_format($importe_impuesto_envio, 2, '.', '')
                        ]
                    ]
                ];

                $datos_pedido[] = $detalle_envio;
            }

            $data["PRODUCTOS"] = $datos_pedido;

            $ids_productos = array_filter(array_column($datos_pedido, "ID_CARRITO_PRODUCTO"));
            $cantidad_productos = count(array_unique($ids_productos));

            if($costo_envio > 0)
            {
                $cantidad_productos += 1;
            }

            $data["TOTALES_CALCULADOS"] = [
                "subtotal" => number_format($subtotal, 2, '.', ''),
                "impuestos_trasladados" => number_format($total_impuestos_trasladados, 2, '.', ''),
                "total" => number_format($subtotal + $total_impuestos_trasladados, 2, '.', ''),
                "cantidad_productos" => $cantidad_productos
            ];

            $data["TOTALES_NUMERICOS"] = [
                "subtotal" => $subtotal,
                "impuestos_trasladados" => $total_impuestos_trasladados,
                "total" => $subtotal + $total_impuestos_trasladados
            ];

            // Obtener datos del emisor (igual que obtener_factura_pedido)
            $datos_emisor = $database->get("TBL_NODUM_FACTURACION_EMISOR",
                [
                    "[><]TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_NODUM_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                    "[>]TBL_NODUM_FACTURACION_DOMICILIO_EMISOR" => ["TBL_NODUM_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"],
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"]
                ],
                [
                    "TBL_NODUM_FACTURACION_EMISOR.RFC(RFC_EMISOR)",
                    "TBL_NODUM_FACTURACION_EMISOR.RAZON_SOCIAL(RAZON_SOCIAL_EMISOR)",
                    "TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL(CLAVE_REGIMEN_FISCAL_EMISOR)",
                    "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_MUNICIPIO(CLAVE_MUNICIPIO_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_COLONIA(CLAVE_COLONIA_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_ESTADO(CLAVE_ESTADO_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_PAIS(CLAVE_PAIS_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.VIALIDAD(VIALIDAD_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.TIPO_VIALIDAD(TIPO_VIALIDAD_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.NO_EXTERIOR(NO_EXTERIOR_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.NO_INTERIOR(NO_INTERIOR_EMISOR)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.ENTRE_CALLES(ENTRE_CALLES_EMISOR)"
                ],
                [
                    "TBL_NODUM_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_FACTURACION_EMISOR.ARCHIVADO" => 0,
                    "TBL_NODUM_FACTURACION_EMISOR.ARCHIVO_CER[!]" => "",
                    "TBL_NODUM_FACTURACION_EMISOR.ARCHIVO_KEY[!]" => "",
                    "TBL_NODUM_FACTURACION_EMISOR.PASSWORD_CER[!]" => "",
                    "TBL_NODUM_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO[!]" => "",
                    "TBL_NODUM_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO[!]" => ""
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

            if($datos_emisor)
            {
                $data["EMISOR"] = $datos_emisor;
            }

            // Obtener datos del pedido para verificar si tiene cliente asociado
            $pedido_info = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                [
                    "ID_CLIENTE"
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
                $codigo_error = $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            // Si el pedido tiene cliente asociado, obtener sus datos
            if($pedido_info && !empty($pedido_info["ID_CLIENTE"]))
            {
                $datos_cliente = $database->get("TBL_NODUM_COMERCIAL_CLIENTES",
                    [
                        "ID",
                        "RFC(RFC_RECEPTOR)",
                        "RAZON_SOCIAL(RAZON_SOCIAL_CLIENTE)",
                        "DIRECCION(DIRECCION_RECEPTOR)"
                    ],
                    [
                        "ID" => $pedido_info["ID_CLIENTE"],
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ARCHIVADO" => 0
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

                if($datos_cliente)
                {
                    $data["CLIENTE"] = $datos_cliente;
                }
            }

            // Obtener el siguiente folio que se usará al timbrar
            $folio_factura_actual = $database->max("TBL_NODUM_FACTURACION_FACTURA", 
                                                    [
                                                        "ID"
                                                    ],
                                                    [
                                                        "ID_INSTANCIA" => $INSTANCIA
                                                    ]
            );
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-FOLIO-PREV | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $siguiente_folio_factura = ($folio_factura_actual) ? $folio_factura_actual + 1 : 1;
            $formato_folio_factura = "MA-" . str_pad($siguiente_folio_factura, 5, '0', STR_PAD_LEFT);

            $data["FOLIO_FACTURA"] = $formato_folio_factura;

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
            $respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
            {
                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                                    [
                                        "API" => "PUBLICA",
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "TIPO" => $tipo_error,
                                        "CODIGO" => $codigo_error,
                                        "DESCRIPCION" => $mensaje_error,
                                        "RUTA_SERVICIO" => "GET::/datos_previsualizacion/facturacion/",
                                        "UBICACION_ARCHIVO" => "nodum.php"
                                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "INSERCION SQL";
                }

            }, true);
            
            if($respuesta_log_errores)
            {
                $response = [
                    "response" => "error",
                    "title" => "No se pudo obtener los datos del pedido",
                    "message" => "No se pudo obtener los datos del pedido <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b>",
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
        }

        print_r(json_encode($response));

    }, $entidad."_get_datos_previsualizacion_facturacion_pedido");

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
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_MONEDAS" => ["TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_MONEDA" => "CLAVE"],
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE" => ["TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE" => "CLAVE"],
                    "[>]TBL_NODUM_FACTURACION_DOMICILIO_EMISOR" => ["TBL_NODUM_FACTURACION_DATOS_FACTURA.ID_DOMICILIO_EMISOR" => "ID"],
                    "[>]TBL_NODUM_FACTURACION_EMISOR" => ["TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.ID" => "ID_DOMICILIO_EMISOR"],
                    "[>]TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_NODUM_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                    "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL(regimen_fiscal_emisor_catalogo)" => ["TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                    "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["TBL_NODUM_FACTURACION_DATOS_FACTURA.ID_CLIENTE" => "ID"]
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
                    "TBL_NODUM_FACTURACION_DATOS_FACTURA.CLAVE_TIPO_DE_COMPROBANTE(clave_tipo_comprobante)",
                    "TBL_KUBOTIX_FACTURACION_CATALOGO_TIPOS_COMPROBANTE.DESCRIPCION(tipo_comprobante)",
                    "TBL_NODUM_FACTURACION_FACTURA.ID_PEDIDO(id_pedido)",
                    "TBL_NODUM_FACTURACION_FACTURA.FOLIO_FACTURA(folio_factura)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL(codigo_postal_emisor)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_MUNICIPIO(clave_municipio_emisor)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_COLONIA(clave_colonia_emisor)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_ESTADO(clave_estado_emisor)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_PAIS(clave_pais_emisor)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.VIALIDAD(vialidad_emisor)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.TIPO_VIALIDAD(tipo_vialidad_emisor)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.NO_EXTERIOR(no_exterior_emisor)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.NO_INTERIOR(no_interior_emisor)",
                    "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.ENTRE_CALLES(entre_calles_emisor)",
                    "TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL(clave_regimen_fiscal_emisor)",
                    "regimen_fiscal_emisor_catalogo.DESCRIPCION(regimen_fiscal_emisor)",
                    "TBL_NODUM_COMERCIAL_CLIENTES.RFC(rfc_receptor_cliente)",
                    "TBL_NODUM_COMERCIAL_CLIENTES.DIRECCION(direccion_receptor)",
                ],
                [
                    "TBL_NODUM_FACTURACION_FACTURA.ID_PEDIDO" => $id_pedido,
                    "TBL_NODUM_FACTURACION_FACTURA.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_FACTURACION_FACTURA.ARCHIVADO" => 0,
                    "TBL_NODUM_FACTURACION_EMISOR.ARCHIVADO" => 0,
                    "TBL_NODUM_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.ARCHIVADO" => 0,
                    "TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA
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

    // ==================== OBTENER DATOS DE LA EMPRESA (logo y nombre) =====================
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
            $respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, &$tipo_error, $USUARIO, $INSTANCIA)
            {
                $database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => $tipo_error,
                        "CODIGO" => $codigo_error,
                        "DESCRIPCION" => $mensaje_error,
                        "RUTA_SERVICIO" => "GET::/obtener_datos_empresa_facturacion/",
                        "UBICACION_ARCHIVO" => "facturacion.php"
                    ]
                );
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDS-000027 | " . $error_info[1];
                    $mensaje_error = "Error en la consulta ". $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                return true;
            }, true);
            if($respuesta_log_errores)
            {
                $response = [
                    "response" => "error",
                    "title" => "Error al obtener datos de la empresa",
                    "message" => $mensaje_error,
                    "codigo" => $codigo_error
                ];
            }
            else
            {
                $response = [
                    "response" => "success",
                    "title" => "Datos de la empresa encontrados",
                    "message" => "Se encontraron los datos de la empresa",
                    "data" => $data
                ];
            }
        }
        print_r(json_encode($response));
    }, $entidad . "_obtener_datos_empresa_facturacion");

    
    // ==================== CREAR O TIMBRAR FACTURA DE PEDIDO =====================
    $router->map('POST', "$entidad/crear_factura/pedido/", function()
    {
        global $database, $INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path;

        $json_data = file_get_contents('php://input');
        $data_recibido = json_decode($json_data, true);

        $id_pedido = $data_recibido["ID_PEDIDO"];
        $fiscales = $data_recibido["FISCALES"];

        date_default_timezone_set('America/Mexico_City');
        $fecha_servidor = date('Y-m-d\TH:i:s');
        $fiscales["FECHA"] = $fecha_servidor;

        $mensaje_error = "";
        $codigo_error = "";
        $tipo_error = "";
        
        $ruta_xml = $global_apiserver."/common/facturacion/plantilla_factura_basica.xml";
        $contenido_xml = file_get_contents($ruta_xml);
        
        $respuesta = $database->action(function($database) use($INSTANCIA, $USUARIO, $global_repopath, $global_apiserver, $global_restricted_csd_path, $id_pedido, $fiscales, &$mensaje_error, &$codigo_error, &$tipo_error, $contenido_xml, &$timbrado, &$datos_factura_completa)
        {
            $certificados = obtener_nodum_efirma();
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

            $permisos_factura = $database->select("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
                                    [
                                        "[><]TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES" => ["CLAVE" => "ID"]
                                    ],
                                    [
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLAVE",
                                        "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.VALOR",
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.TIPO_DATO",
                                    ],
                                    [
                                        "TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                                        "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_GENERALES"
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
                        $variable[$variable_arreglo["CLAVE"]] = json_decode($variable_arreglo["VALOR"], true);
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
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $datos_emisor = $database->get("TBL_NODUM_FACTURACION_EMISOR",
                                            [
                                                "[><]TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL" => ["TBL_NODUM_FACTURACION_EMISOR.ID" => "ID_EMISOR"],
                                                "[>]TBL_NODUM_FACTURACION_DOMICILIO_EMISOR" => ["TBL_NODUM_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                            ],
                                            [
                                                "TBL_NODUM_FACTURACION_EMISOR.NOMBRE",
                                                "TBL_NODUM_FACTURACION_EMISOR.APELLIDO_PATERNO",
                                                "TBL_NODUM_FACTURACION_EMISOR.APELLIDO_MATERNO",
                                                "TBL_NODUM_FACTURACION_EMISOR.RFC(RFC_EMISOR)",
                                                "TBL_NODUM_FACTURACION_EMISOR.RAZON_SOCIAL(NOMBRE_EMISOR)",
                    "TBL_NODUM_FACTURACION_EMISOR.ID_DOMICILIO_EMISOR", 
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL)",
                                                "TBL_NODUM_FACTURACION_EMISOR_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_EMISOR.CLAVE_CODIGO_POSTAL",
                                            ],
                                            [
                                                "TBL_NODUM_FACTURACION_EMISOR.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_FACTURACION_EMISOR.ARCHIVO_CER[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.ARCHIVO_KEY[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.PASSWORD_CER[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.USUARIO_EXTERNO_TIMBRADO[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.PASSWORD_EXTERNA_TIMBRADO[!]" => "",
                                                "TBL_NODUM_FACTURACION_EMISOR.ARCHIVADO" => 0,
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
    
            if(empty($id_pedido))
            {
                $codigo_error = "KBF-000005";
                $mensaje_error = "No se recibió el id del pedido.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;
            }

            $pedido = $database->get("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                                        [
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID",
                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_CLIENTE",
                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_FACTURA",
                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.TIPO_PAGO",
                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.NOTAS",
                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.COSTO_ENVIO",
                    "MONTO" => Medoo\Medoo::raw("(TBL_NODUM_VENTAS_PEDIDOS_SITIO.NOTAS + TBL_NODUM_VENTAS_PEDIDOS_SITIO.COSTO_ENVIO)"),
                                        ], 
                                        [
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $id_pedido,
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ARCHIVADO" => 0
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

            if(!$pedido)
            {
                $codigo_error = "KBF-000001";
                $mensaje_error = "No se encontró el pedido especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            if(!empty($pedido["ID_FACTURA"]))
            {
                $codigo_error = "KBF-000002";
                $mensaje_error = "El pedido ya ha sido facturado.";
                $tipo_error = "REGLA DE NEGOCIO";
                return false;
            }

            $info_cliente = $database->get("TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL",
                                            [
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL" => ["CLAVE_REGIMEN_FISCAL" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI" => ["CLAVE_USO_CFDI" => "CLAVE"],
                                                "[>]TBL_NODUM_COMERCIAL_CLIENTES" => ["ID_CLIENTE" => "ID"],
                                                "[>]TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE" => ["TBL_NODUM_COMERCIAL_CLIENTES.ID_DOMICILIO_FISCAL_CLIENTE" => "ID"],
                                            ],
                                            [
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE",
                                                "TBL_NODUM_COMERCIAL_CLIENTES.NOMBRE",
                                                "TBL_NODUM_COMERCIAL_CLIENTES.RFC(RFC_RECEPTOR)",
                                                "TBL_NODUM_COMERCIAL_CLIENTES.RAZON_SOCIAL(NOMBRE_RECEPTOR)",
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_REGIMEN_FISCAL.DESCRIPCION(REGIMEN_FISCAL_RECEPTOR)",
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_USO_CFDI.DESCRIPCION(USO_CFDI_RECEPTOR)",
                                                "TBL_NODUM_FACTURACION_DOMICILIO_FISCAL_CLIENTE.CLAVE_CODIGO_POSTAL(CODIGO_POSTAL_RECEPTOR)",
                                            ],
                                            [
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_CLIENTE" => $pedido["ID_CLIENTE"],
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_REGIMEN_FISCAL" => $fiscales["REGIMEN_FISCAL_RECEPTOR"],
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.CLAVE_USO_CFDI" => $fiscales["USO_CFDI_RECEPTOR"],
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.ID_INSTANCIA" => $INSTANCIA,
                                                "TBL_NODUM_FACTURACION_CLIENTE_REGIMEN_FISCAL.ARCHIVADO" => 0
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
    
            if(!$info_cliente)
            {
                $codigo_error = "KBF-000011";
                $mensaje_error = "No se encontró el cliente con los datos fiscales especificados.<br><br>
                                  <b>Debug:</b><br>
                                  - ID_CLIENTE: " . ($pedido["ID_CLIENTE"] ?? "NULL") . "<br>
                                  - REGIMEN_FISCAL buscado: " . ($fiscales["REGIMEN_FISCAL_RECEPTOR"] ?? "NULL") . "<br>
                                  - USO_CFDI buscado: " . ($fiscales["USO_CFDI_RECEPTOR"] ?? "NULL") . "<br>
                                  - ID_INSTANCIA: " . $INSTANCIA;
                $tipo_error = "DATOS NO ENCONTRADOS";
                return false;
            }

            $detalles = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO",
                                            [
                    "[><]TBL_NODUM_INVENTARIO_PRODUCTOS" => ["ID_PRODUCTO" => "ID"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO" => ["TBL_NODUM_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA" => "CLAVE"],
                                                "[>]TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO" => ["TBL_NODUM_INVENTARIO_PRODUCTOS.ID_OBJETO_IMPUESTO" => "CLAVE"],
                    "[>]TBL_NODUM_VENTAS_CARRITO" => ["TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID_CARRITO" => "ID"],
                    "[>]TBL_NODUM_VENTAS_PEDIDOS_SITIO" => ["TBL_NODUM_VENTAS_CARRITO.ID" => "ID_CARRITO"]
                                            ],
                                            [
                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ID(ID_VENTA_DETALLE)",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_PRODUCTO_SERVICIO(CLAVE_PRODUCTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.CLAVE(CLAVE_IMPUESTO)",
                                                "TBL_KUBOTIX_FACTURACION_CATALOGO_OBJETO_IMPUESTO.DESCRIPCION(OBJETO_IMPUESTO)",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.SKU(NO_IDENTIFICACION)",
                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD",
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.ID_UNIDAD_MEDIDA(CLAVE_UNIDAD)",  
                    "TBL_KUBOTIX_FACTURACION_CATALOGO_CLAVE_UNIDAD_PRODUCTO.CLAVE(UNIDAD)",
                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO(VALOR_UNITARIO)",                
                    "DESCUENTO" => Medoo\Medoo::raw("'0'"),
                                                "TBL_NODUM_INVENTARIO_PRODUCTOS.NOMBRE_PRODUCTO(DESCRIPCION)", 
                                                "NUMERO_PEDIMENTO" => Medoo\Medoo::raw("''"),
                                                "NUMERO_CUENTA_PREDIAL" => Medoo\Medoo::raw("''"),
                    "IMPORTE" => Medoo\Medoo::raw("(TBL_NODUM_VENTAS_CARRITO_PRODUCTO.CANTIDAD * TBL_NODUM_VENTAS_CARRITO_PRODUCTO.PRECIO_UNITARIO)"),
                                            ],
                                            [
                    "TBL_NODUM_VENTAS_PEDIDOS_SITIO.ID" => $id_pedido,
                                                "TBL_NODUM_VENTAS_CARRITO_PRODUCTO.ARCHIVADO" => 0,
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
                $mensaje_error = "No se encontraron productos en el pedido especificado.";
                $tipo_error = "PARÁMETROS FALTANTES";
                return false;   
            }

            $subtotal = 0;
            $total_impuestos_trasladados = 0;
            $impuestos_generales = [];
            $plantilla_impuestos_envio = [];
    
            foreach($detalles as &$detalle)
            {
                if(empty($detalle["CLAVE_PRODUCTO"]) || empty($detalle["CLAVE_IMPUESTO"]) || empty($detalle["CLAVE_UNIDAD"]))
                {
                    $codigo_error = "KBF-000002";
                    $mensaje_error = "No se encontraron datos fiscales para los productos del pedido.";
                    $tipo_error = "REGLA DE NEGOCIO";
                    return false;
                }

                if($detalle["CLAVE_IMPUESTO"] == "02")
                {
                    $impuestos_producto = $database->select("TBL_NODUM_VENTAS_CARRITO_PRODUCTO_IMPUESTOS",
                                                    [
                            "CLAVE_IMPUESTO",
                            "IMPUESTO",
                            "TIPO_IMPUESTO",
                            "FACTOR",
                            "PORCENTAJE_IMPUESTO(TASA_CUOTA)"
                                                    ],
                                                    [
                            "ID_CARRITO_PRODUCTO" => $detalle["ID_VENTA_DETALLE"],
                            "ARCHIVADO" => 0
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

                    $detalle["IMPUESTOS"] = [];
    
                    $suma_tasas = 0;
                    foreach($impuestos_producto as $impuesto)
                    {
                        if($impuesto["FACTOR"] == "Tasa")
                        {
                            $suma_tasas += floatval($impuesto["TASA_CUOTA"]);
                        }
                    }
    
                    $importe_sin_impuestos = floatval($detalle["IMPORTE"]) / (1 + $suma_tasas);
                    $importe_base_redondeado = round($importe_sin_impuestos, 2);
                    $detalle["IMPORTE"] = $importe_base_redondeado;
                    $detalle["VALOR_UNITARIO"] = floatval($detalle["CANTIDAD"]) > 0 ? round($importe_base_redondeado / floatval($detalle["CANTIDAD"]), 6) : 0;
    
                    foreach($impuestos_producto as $impuesto)
                    {
                        if($impuesto["FACTOR"] == "Tasa")
                        {
                            $importe_impuesto = round($importe_base_redondeado * floatval($impuesto["TASA_CUOTA"]), 2);
                        }
                        else
                        {
                            $importe_impuesto = 0;
                        }
    
                        $total_impuestos_trasladados += $importe_impuesto;
                        $impuesto["IMPORTE"] = $importe_impuesto;
                        $detalle["IMPUESTOS"][] = $impuesto;

                        $key_impuesto = $impuesto["CLAVE_IMPUESTO"] . "_" . $impuesto["FACTOR"] . "_" . $impuesto["TASA_CUOTA"];
    
                        if(!isset($impuestos_generales[$key_impuesto]))
                        {
                            $impuestos_generales[$key_impuesto] = [
                                "Impuesto" => $impuesto["CLAVE_IMPUESTO"],
                                "TipoFactor" => $impuesto["FACTOR"],
                                "TasaOCuota" => number_format($impuesto["TASA_CUOTA"], 6, '.', ''),
                                "Base" => 0,        // ⭐ CLAVE: Inicializa Base
                                "Importe" => 0
                            ];
                        }
    
                        // ⭐ CLAVE: Suma Base e Importe acumulados
                        $impuestos_generales[$key_impuesto]["Base"] += $importe_base_redondeado;
                        $impuestos_generales[$key_impuesto]["Importe"] += $importe_impuesto;

                        if($impuesto["TIPO_IMPUESTO"] == "TRASLADADO")
                    {
                            $key_envio = $impuesto["CLAVE_IMPUESTO"] . "_" . $impuesto["TIPO_IMPUESTO"] . "_" . $impuesto["FACTOR"] . "_" . $impuesto["TASA_CUOTA"];
                            if(!isset($plantilla_impuestos_envio[$key_envio]))
                            {
                                $plantilla_impuestos_envio[$key_envio] = $impuesto;
                            }
                        }
                    }
                }
                else 
                {
                    $detalle["IMPUESTOS"] = [];
                }
                $detalle["IMPORTE"] = round(floatval($detalle["IMPORTE"]), 2);
                $detalle["VALOR_UNITARIO"] = floatval($detalle["CANTIDAD"]) > 0 ? round(floatval($detalle["IMPORTE"]) / floatval($detalle["CANTIDAD"]), 6) : 0;
                $subtotal += $detalle["IMPORTE"];
            }

            $costo_envio = floatval($pedido["COSTO_ENVIO"]);

            if($costo_envio > 0)
            {
                $tasa_envio = 0.16;
                $base_envio = round($costo_envio / (1 + $tasa_envio), 2);
                $importe_impuesto_envio = round($costo_envio - $base_envio, 2);

                $subtotal += $base_envio;
                $total_impuestos_trasladados += $importe_impuesto_envio;

                $detalle_envio = [
                    "CLAVE_PRODUCTO" => "78101800",
                    "CLAVE_IMPUESTO" => "02",
                    "OBJETO_IMPUESTO" => $detalles[0]["OBJETO_IMPUESTO"] ?? "Servicio de envío",
                    "NO_IDENTIFICACION" => "ENVIO",
                    "CANTIDAD" => "1",
                    "CLAVE_UNIDAD" => "E48",
                    "UNIDAD" => "Servicio",
                    "VALOR_UNITARIO" => number_format($base_envio, 2, '.', ''),
                    "IMPORTE" => number_format($base_envio, 2, '.', ''),
                    "DESCUENTO" => '0',
                    "DESCRIPCION" => "Entrega de correo",
                    "IMPUESTOS" => [
                        [
                            "CLAVE_IMPUESTO" => "002",
                            "IMPUESTO" => "IVA",
                            "TIPO_IMPUESTO" => "TRASLADADO",
                            "FACTOR" => "Tasa",
                            "TASA_CUOTA" => number_format($tasa_envio, 6, '.', ''),
                            "IMPORTE" => number_format($importe_impuesto_envio, 2, '.', ''),
                            "IMPORTE_UNITARIO" => number_format($importe_impuesto_envio, 2, '.', '')
                        ]
                    ]
                ];

                $key_impuesto_envio = "002_Tasa_" . number_format($tasa_envio, 6, '.', '');
                if(!isset($impuestos_generales[$key_impuesto_envio]))
                {
                    $impuestos_generales[$key_impuesto_envio] = [
                        "Impuesto" => "002",
                        "TipoFactor" => "Tasa",
                        "TasaOCuota" => number_format($tasa_envio, 6, '.', ''),
                        "Base" => 0,
                        "Importe" => 0
                    ];
                }

                $impuestos_generales[$key_impuesto_envio]["Base"] += $base_envio;
                $impuestos_generales[$key_impuesto_envio]["Importe"] += $importe_impuesto_envio;

                $detalles[] = $detalle_envio;
            }

            foreach($detalles as &$detalle)
            {
                $producto_servicio = [
                    "ClaveProdServ" => $detalle["CLAVE_PRODUCTO"],
                    "Cantidad" => $detalle["CANTIDAD"],
                    "ClaveUnidad" => $detalle["CLAVE_UNIDAD"],
                    "Unidad" => $detalle["UNIDAD"],
                    "Descripcion" => $detalle["DESCRIPCION"],
                    "ValorUnitario" => number_format($detalle["VALOR_UNITARIO"], 2, '.', ''),
                    "Importe" => number_format($detalle["IMPORTE"], 2, '.', ''),
                    "Descuento" => number_format(0, 2, '.', ''),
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
                    $mensaje_error = "Error al actualizar el XML con el concepto.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }

                if(!empty($detalle["IMPUESTOS"]))
                {
                    $ruta_concepto = '/cfdi:Comprobante/cfdi:Conceptos/cfdi:Concepto[last()]';
                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto, 'cfdi:Impuestos', []);
                    if($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al crear nodo cfdi:Impuestos.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
    
                    $xml_written = crear_nodo($contenido_xml, $ruta_concepto . '/cfdi:Impuestos', 'cfdi:Traslados', []);
                    if($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al crear nodo cfdi:Traslados.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }

                foreach($detalle["IMPUESTOS"] as $impuesto)
                {
                    $impuesto_trasladado = [];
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
                        $impuesto_trasladado["TasaOCuota"] = number_format($impuesto["TASA_CUOTA"], 6, '.', '');
                            $impuesto_trasladado["Importe"] = number_format(floatval($impuesto["IMPORTE"]), 2, '.', '');
                    }

                    if($impuesto_trasladado != [])
                        {
                        $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante/cfdi:Conceptos/cfdi:Concepto[last()]/cfdi:Impuestos/cfdi:Traslados', 'cfdi:Traslado', $impuesto_trasladado);
                        if($xml_written["response"] == "success")
                            {
                                $contenido_xml = $xml_written["XML"];
                            }
                            else
                            {
                                $codigo_error = "XML_UPDATE_ERROR";
                            $mensaje_error = "Error al actualizar el XML con el impuesto trasladado.";
                                $tipo_error = "XMLUpdateError";
                                return false;
                            }
                        }
                } 
            }

            $impuestos_traladados = [];
            $valid_impuesto_tasa = false;
            $total_impuestos_trasladados_agrupado = 0;
    
            foreach($impuestos_generales as $impuesto_agrupado)
            {
                if($impuesto_agrupado['TipoFactor'] === 'Exento')
                {
                    $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'];
                    
                    if(!isset($impuestos_traladados[$key]))
                    {
                        $impuestos_traladados[$key] = [
                            "Base" => 0,
                            "Impuesto" => $impuesto_agrupado['Impuesto'],
                            "TipoFactor" => $impuesto_agrupado['TipoFactor']
                        ];
                    }
            
                    // ⭐ SUMA la Base acumulada
                    $impuestos_traladados[$key]["Base"] += floatval($impuesto_agrupado["Base"]);
                } 
                else if($impuesto_agrupado['TipoFactor'] === 'Tasa')
                {
                    $key = $impuesto_agrupado['Impuesto'] . '_' . $impuesto_agrupado['TipoFactor'] . '_' . $impuesto_agrupado['TasaOCuota'];
                    
                    if(!isset($impuestos_traladados[$key]))
                    {
                        $impuestos_traladados[$key] = [
                            "Base" => 0,
                            "Impuesto" => $impuesto_agrupado['Impuesto'],
                            "TipoFactor" => $impuesto_agrupado['TipoFactor'],
                            "TasaOCuota" => $impuesto_agrupado['TasaOCuota'],
                            "Importe" => 0
                        ];
                    }
            
                    // ⭐ SUMA Base e Importe (usa += no =)
                    $impuestos_traladados[$key]["Base"] += floatval($impuesto_agrupado["Base"]);
                    $impuestos_traladados[$key]["Importe"] += floatval($impuesto_agrupado["Importe"]);
                    
                    $total_impuestos_trasladados_agrupado += floatval($impuesto_agrupado["Importe"]);
                    $valid_impuesto_tasa = true;
                }
            }
    
            $impuestos_traladados = array_values($impuestos_traladados);

            if($impuestos_traladados)
            {
                if($valid_impuesto_tasa)
                {
                    $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', ['TotalImpuestosTrasladados' => number_format($total_impuestos_trasladados_agrupado, 2, '.', '')], []);
                    if($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al crear nodo cfdi:Impuestos del comprobante.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }
                else
                {
                    $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante', 'cfdi:Impuestos', [], []);
                    if($xml_written["response"] == "success")
                    {
                        $contenido_xml = $xml_written["XML"];
                    }
                    else
                    {
                        $codigo_error = "XML_UPDATE_ERROR";
                        $mensaje_error = "Error al crear nodo cfdi:Impuestos del comprobante.";
                        $tipo_error = "XMLUpdateError";
                        return false;
                    }
                }

                $ruta_concepto2 = '/cfdi:Comprobante/cfdi:Impuestos';
                $xml_written = crear_nodo($contenido_xml, $ruta_concepto2, 'cfdi:Traslados', []);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al crear nodo cfdi:Traslados del comprobante.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            //REDONDEA antes de agregar al XML
            foreach($impuestos_traladados as &$impuesto_traladado)
            {
                if(isset($impuesto_traladado["Base"]))
                {
                    $impuesto_traladado["Base"] = number_format($impuesto_traladado["Base"], 2, '.', '');
                }
                if(isset($impuesto_traladado["Importe"]))
                {
                    $impuesto_traladado["Importe"] = number_format($impuesto_traladado["Importe"], 2, '.', '');
                }
                
                $xml_written = crear_nodo($contenido_xml, '/cfdi:Comprobante/cfdi:Impuestos/cfdi:Traslados', 'cfdi:Traslado', $impuesto_traladado);
                if($xml_written["response"] == "success")
                {
                    $contenido_xml = $xml_written["XML"];
                }
                else
                {
                    $codigo_error = "XML_UPDATE_ERROR";
                    $mensaje_error = "Error al actualizar el XML con el impuesto general.";
                    $tipo_error = "XMLUpdateError";
                    return false;
                }
            }

            $subtotal = round($subtotal, 2);
            $total_impuestos_trasladados = round($total_impuestos_trasladados, 2);
            $total_general = round($subtotal + $total_impuestos_trasladados, 2);

            $ultimo_id_factura = $database->max("TBL_NODUM_FACTURACION_FACTURA", ["ID"], ["ID_INSTANCIA" => $INSTANCIA]);
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000008";
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $siguiente_folio_factura = ($ultimo_id_factura) ? $ultimo_id_factura + 1 : 1;
            $formato_folio_factura = "MA-" . str_pad($siguiente_folio_factura, 5, '0', STR_PAD_LEFT);

            $comprobante = [
                "Version" => "4.0",
                "Serie" => "NDPD",
                "Folio" => $formato_folio_factura,
                "Fecha" => $fiscales["FECHA"],
                "FormaPago" => $fiscales["TIPO_PAGO"],
                "CondicionesDePago" => $fiscales["DESCRIPCION_METODO_PAGO"] ?? "Pago en una sola exhibición",
                "SubTotal" => number_format($subtotal, 2, '.', ''),
                "Descuento" => number_format(0, 2, '.', ''),
                "Moneda" => $fiscales["CLAVE_MONEDA"],
                "Total" => number_format($total_general, 2, '.', ''),
                "TipoDeComprobante" => $fiscales["EFECTO_COMPROBANTE"],
                "Exportacion" => $fiscales["EXPORTACION"],
                "MetodoPago" => $fiscales["METODO_PAGO"],
                "LugarExpedicion" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
            ];

            foreach($comprobante as $clave => $valor)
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

            $emisor = [
                "Rfc" => strtoupper(trim($datos_emisor["RFC_EMISOR"])),
                "Nombre" => $datos_emisor["NOMBRE_EMISOR"],
                "RegimenFiscal" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],
            ];

            foreach($emisor as $clave => $valor)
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

            $receptor = [
                "Rfc" => strtoupper(trim($info_cliente["RFC_RECEPTOR"])),
                "Nombre" => $info_cliente["NOMBRE_RECEPTOR"],
                "DomicilioFiscalReceptor" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
                "RegimenFiscalReceptor" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
                "UsoCFDI" => $info_cliente["CLAVE_USO_CFDI"],
            ];

            foreach($receptor as $clave => $valor)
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
    
            $cantidad_timbres = $database->get("TBL_NODUM_FACTURACION_TIMBRES",
                                                [
                                                    "CANTIDAD_TIMBRADOS",
                                                    "ID"
                                                ],
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA
                                                ]
            );
    
            $error_info = $database->error();
            if($error_info[2])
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

            $timbrado = timbrar_cfdi_40_nodum($xml_string, $llave, $certificado, $password);

            if(isset($timbrado["response"]) && $timbrado["response"] == "error")
            {
                $codigo_error = $timbrado["codigo_error"];
                $mensaje_error = $timbrado["mensaje_error"];
                $tipo_error = "TimbradoError";
                return false;
            }

            $database->update("TBL_NODUM_FACTURACION_TIMBRES",
                                [
                                    "CANTIDAD_TIMBRADOS[-]" => 1,                                                             
                                ],
                                [
                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000022 | " . $error_info[1];
                $mensaje_error = "Error en la actualización". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
                
            $database->insert("TBL_NODUM_FACTURACION_TIMBRES_BITACORA",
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
            if($error_info[2])
            {
                $codigo_error = "BDS-000023 | " . $error_info[1];
                $mensaje_error = "Error en la inserción". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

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

            $fecha_timbrado = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@FechaTimbrado')[0];
            $uuid = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@UUID')[0];
            $sello_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloSAT')[0];
            $sello_cfdi = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@SelloCFD')[0];
            $no_cert_sat = (string) $xml->xpath('//tfd:TimbreFiscalDigital/@NoCertificadoSAT')[0];
            $lugar_expedicion_cfdi = (string) $xml->attributes()->LugarExpedicion;
            $no_certificado = (string) $xml->attributes()->NoCertificado;
            $subtotal_cfdi = (string) $xml->attributes()->SubTotal;
            $total_cfdi = (string) $xml->attributes()->Total;
    
            $clave_impuesto_principal = null;
            if(!empty($impuestos_generales))
            {
                foreach($impuestos_generales as $impuesto)
                {
                    if($impuesto["Impuesto"] == "002")
                    {
                        $clave_impuesto_principal = "002";
                        break;
                    }
                }
            }
    
            $datos_factura = [
                                    "ID_INSTANCIA" => $INSTANCIA,
                "ID_DOMICILIO_EMISOR" => $datos_emisor["ID_DOMICILIO_EMISOR"],
                                    "ID_CLIENTE" => $info_cliente["ID_CLIENTE"],
                                    "CLAVE_METODO_PAGO" => $fiscales["METODO_PAGO"],
                                    "CLAVE_FORMA_PAGO" => $fiscales["TIPO_PAGO"],
                                    "CLAVE_MONEDA" => $fiscales["CLAVE_MONEDA"],
                "TIPO_CAMBIO" => ($fiscales["CLAVE_MONEDA"] == "MXN") ? null : 1,
                                    "CLAVE_TIPO_DE_COMPROBANTE" => $fiscales["EFECTO_COMPROBANTE"],
                "CLAVE_IMPUESTO" => $clave_impuesto_principal,
                                    "RAZON_SOCIAL_EMISOR" => $datos_emisor["NOMBRE_EMISOR"],
                "RFC_EMISOR" => strtoupper(trim($datos_emisor["RFC_EMISOR"])),
                                    "CODIGO_POSTAL_EMISOR" => $datos_emisor["CLAVE_CODIGO_POSTAL"],
                                    "CLAVE_REGIMEN_FISCAL_EMISOR" => $datos_emisor["CLAVE_REGIMEN_FISCAL"],
                                    "RAZON_SOCIAL_CLIENTE" => $info_cliente["NOMBRE_RECEPTOR"],
                "RFC_RECEPTOR" => strtoupper(trim($info_cliente["RFC_RECEPTOR"])),
                                    "CODIGO_POSTAL_RECEPTOR" => $info_cliente["CODIGO_POSTAL_RECEPTOR"],
                                    "CLAVE_REGIMEN_FISCAL" => $info_cliente["CLAVE_REGIMEN_FISCAL"],
                                    "CLAVE_USO_CFDI" => $info_cliente["CLAVE_USO_CFDI"],
                                    "FECHA_EXPEDICION_FACTURA" => $fecha_timbrado,
                                    "LUGAR_EXPEDICION_FACTURA" => $lugar_expedicion_cfdi,
                                    "UUID" => $uuid,
                                    "CERTIFICADO_SAT" => $no_cert_sat, 
                "CERTIFICADO_CSD_EMISOR" => $no_certificado,
                                    "SELLO_DIGITAL_CFDI" => $sello_cfdi, 
                                    "SELLO_DIGITAL_SAT" => $sello_sat,
                                    "SUBTOTAL" => $subtotal_cfdi,
                                    "TOTAL" => $total_cfdi,
                                    "ARCHIVO_XML_TIMBRADO" => $xml_timbrado,
                "USUARIO_CREACION" => $USUARIO
            ];
    
            $database->insert("TBL_NODUM_FACTURACION_DATOS_FACTURA", $datos_factura);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000024 | " . $error_info[1];
                $mensaje_error = "Error al guardar los datos de la factura: ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_datos_factura = $database->id();
    
            $datos_factura_completa = $database->get("TBL_NODUM_FACTURACION_DATOS_FACTURA",
                                        [
                                            "ID",
                                            "ID_INSTANCIA",
                                            "ID_DOMICILIO_EMISOR",
                                            "ID_CLIENTE",
                                            "CLAVE_METODO_PAGO",
                                            "CLAVE_FORMA_PAGO",
                                            "CLAVE_MONEDA",
                                            "TIPO_CAMBIO",
                                            "CLAVE_PERIODICIDAD",
                                            "CLAVE_TIPO_DE_COMPROBANTE",
                                            "CLAVE_IMPUESTO",
                                            "RAZON_SOCIAL_EMISOR",
                                            "RFC_EMISOR",
                                            "CODIGO_POSTAL_EMISOR",
                                            "CLAVE_REGIMEN_FISCAL_EMISOR",
                                            "CLAVE_USO_CDFI_EMISOR",
                                            "RAZON_SOCIAL_CLIENTE",
                                            "RFC_RECEPTOR",
                                            "CODIGO_POSTAL_RECEPTOR",
                                            "CLAVE_REGIMEN_FISCAL",
                                            "CLAVE_USO_CFDI",
                                            "FECHA_EXPEDICION_FACTURA",
                                            "LUGAR_EXPEDICION_FACTURA",
                                            "UUID",
                                            "CERTIFICADO_SAT",
                                            "CERTIFICADO_CSD_EMISOR",
                                            "SELLO_DIGITAL_CFDI",
                                            "SELLO_DIGITAL_SAT",
                                            "SUBTOTAL",
                                            "TOTAL"
                                        ],
                                        [
                                            "ID" => $id_datos_factura,
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0
                                        ]
            );
    
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000027 | " . $error_info[1];
                $mensaje_error = "Error al obtener los datos de la factura: ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
    
            $factura = [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_PEDIDO" => $id_pedido,
                "ID_DATOS_FACTURA" => $id_datos_factura,
                "FOLIO_FACTURA" => $formato_folio_factura,
                "TIPO_FACTURA" => "PEDIDO",
                "TICKET_GENERAL_O_ABIERTO" => "GENERAL",
                "STATUS" => "Creado",
                "USUARIO_CREACION" => $USUARIO
            ];
    
            $database->insert("TBL_NODUM_FACTURACION_FACTURA", $factura);

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000025 | " . $error_info[1];
                $mensaje_error = "Error al guardar la factura: ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $id_factura = $database->id();

            $database->update("TBL_NODUM_VENTAS_PEDIDOS_SITIO",
                [
                    "ID_FACTURA" => $id_factura
                ],
                                [
                    "ID" => $id_pedido,
                    "ID_INSTANCIA" => $INSTANCIA
                                ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDS-000026 | " . $error_info[1];
                $mensaje_error = "Error al actualizar el pedido con la factura: ". $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $timbrado["data"]["uuid"] = $uuid;
            $timbrado["data"]["fecha_timbrado"] = $fecha_timbrado;
            $timbrado["data"]["total"] = $total_cfdi;
            $timbrado["data"]["xml"] = base64_encode($xml_timbrado);
            $timbrado["data"]["sello_digital_cfdi"] = $sello_cfdi;
            $timbrado["data"]["sello_digital_sat"] = $sello_sat;
            $timbrado["data"]["rfc_emisor"] = strtoupper(trim($datos_emisor["RFC_EMISOR"]));
            $timbrado["data"]["rfc_receptor"] = strtoupper(trim($info_cliente["RFC_RECEPTOR"]));
            $timbrado["data"]["certificado_sat"] = $no_cert_sat;
            $timbrado["data"]["certificado_csd_emisor"] = $no_certificado;
            $timbrado["data"]["lugarexpedicion"] = $lugar_expedicion_cfdi;
            $timbrado["data"]["fecha_expedicion"] = $fecha_timbrado;
            $timbrado["data"]["datos_factura"] = $datos_factura_completa;
            $timbrado["data"]["folio_factura"] = $formato_folio_factura;

            return true;
        }, true);            

        if(!$mensaje_error)
        {
            $response = [
                "response" => "success",
                "title" => "Factura generada",
                "message" => "La factura ha sido generada y timbrada correctamente",
                "data" => [
                    "data" => $timbrado["data"]
                ]
                            ];
            }
            else
            {
                $response = [
                                "response" => "error",
                "title" => "Error al generar factura",
                "message" => $mensaje_error,
                "codigo" => $codigo_error
                            ];
            }   
            
        print_r(json_encode($response));
    }, $entidad . "_crear_factura_pedido");


    //=========== Servicio para obtener variables para todas las apps clasificacion DOCUMENTOS  ================
$router->map('GET', "$entidad/general/documentos/all_variables/", function () {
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
                                        "TBL_KUBOTIX_CONFIGURACION_VARIABLES_INSTANCIA.ID_INSTANCIA" => $INSTANCIA,
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.ARCHIVADO" => "0",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "GENERAL",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTOS"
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
        $response["message"] = ["No se pudieron encontrar las configuraciones del documento necesarias: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> 
                                <br> <b>Contacta a tu administrador o a soporte para revisar la configuración general de este apartado</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "get_variables_generales_tipo_documentos");
?>