<?php
// =============== RUTA DE SERVICIOS ================
    $entidad = "private/kubotix/configuracion";

//=========== Servicio para obtener variables de app VENTAS clasificacion DOCUMENTO_ORDEN_VENTA ================
    $router->map('GET', "$entidad/ventas/documento_orden_venta/all_variables/", function () {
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
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "VENTAS",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTO_ORDEN_VENTA"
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

    }, $entidad . "get_variables_documento_orden_venta_app_ventas");

//=========== Servicio para obtener variables de app COMPRAS clasificacion DOCUMENTO_ORDEN_COMPRA ================
    $router->map('GET', "$entidad/compras/documento_orden_compra/all_variables/", function () {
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
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "COMPRAS",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "DOCUMENTO_ORDEN_COMPRA"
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

    }, $entidad . "get_variables_documento_orden_compra_app_compras");

//=========== Servicio para obtener todas las variables de app COMPRAS clasificacion REPORTES ================
    $router->map('GET', "$entidad/compras/reportes_proveedor_distribucion/all_variables/", function () {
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
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "COMPRAS",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "REPORTES_PROVEEDOR_DISTRIBUCION"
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
            $response["message"] = ["No se pudieron encontrar las configuraciones del documento necesarias [COMPRAS/REPORTES]: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> 
                                    <br> <b>Contacta a tu administrador o a soporte para revisar la configuración general de este apartado</b>"];
        }
        
        print_r(json_encode($response));
    }, $entidad . "get_variables_reportes_proveedor_distribucions_app_compras");



//=========== Servicio para obtener variables de app VENTAS clasificacion PUNTO_DE_VENTA ================
    $router->map('GET', "$entidad/ventas/punto_de_venta/all_variables/", function () {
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
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "VENTAS",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => ["PUNTO_DE_VENTA", "PUNTO_DE_VENTA_TICKET"]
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

    }, $entidad . "get_variables_punto_de_venta_app_ventas");

//=========== Servicio para obtener variables de app CONTABILIDAD permisos REVISAR ================
    $router->map('GET', "$entidad/contabilidad/cuentas/revisar/", function () {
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
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_REVISAR"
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

    }, $entidad . "get_variables_cuentas_app_contabilidad");

//=========== Servicio para obtener variables de app CONTABILIDAD permisos subir mas de un archivo ================
    $router->map('GET', "$entidad/contabilidad/cuentas/archivos/", function () {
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
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_ARCHIVOS_CUENTAS"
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

    }, $entidad . "get_variables_cuentas_archivos_app_contabilidad");

//=========== Servicio para obtener variables de app CONTABILIDAD permisos para permitir modificar movimientos históricos ingresos y egresos ================
    $router->map('GET', "$entidad/contabilidad/cuentas/modificar_movimientos_historicos/", function () {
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
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                            "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD"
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

    }, $entidad . "get_variables_cuentas_modificar_movimientos_historicos_app_contabilidad");

//=========== Servicio para obtener variables de permisos generales en app CONTABILIDAD ================
$router->map('GET', "$entidad/contabilidad/permisos_contabilidad/", function () {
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
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONTABILIDAD",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISOS_CONTABILIDAD"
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

}, $entidad . "get_variables_permisos_app_contabilidad");

$router->map('GET', "$entidad/contabilidad/privilegios_usuario/", function () {
    global $database, $INSTANCIA, $USUARIO;
    $privilegio_data = null;

    $privilegio_data = $database->get("TBL_KUBOTIX_CONTABILIDAD_USUARIOS_PRIVILEGIOS", [
            "ELIMINACION","ACTUALIZACION"
        ],
        [
            "ID_USUARIO" => $USUARIO,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
        );
    $err = $database->error();
    if ($err[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    
    if (!$mensaje_error) {
        $response["response"] = "success";
        $response["data"] = $privilegio_data;
    } 
    else 
    {
        $response["response"] = "error";
        $response["title"] = "Configuración no disponible";
        $response["message"] = ["No se pudieron encontrar las configuraciones necesarias: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> 
                                <br> <b>Contacta a tu administrador o a soporte para revisar la configuración general de este apartado</b>"];
    }
    
    print_r(json_encode($response));

}, $entidad . "privilegios_usuario");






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

//=========== Servicio para obtener variables de app VENTAS permisos ventas externas ================
$router->map('GET', "$entidad/ventas/permisos_ventas_externas/", function () {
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
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "VENTAS",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "PERMISO_VENTAS_EXTERNAS"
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

}, $entidad . "get_variables_permisos_ventas_externas_app_ventas");

//=========== Servicio para obtener variables de app VENTAS permisos ventas externas ================
$router->map('GET', "$entidad/ventas/etiquetas_ventas/", function () {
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
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "VENTAS",
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "ETIQUETAS_VENTAS"
                                    ]
    );

    
    $error_info = $database->error();
    if ($error_info[2])
    {
        $codigo_error = $error_info[1];
        $mensaje_error = $error_info[2];
    }

    if(count($data) != 0)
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

    if (!$mensaje_error){
        $response["response"] = "success";
        $response["data"] = $data;
    } 
    else 
    {
        $response["response"] = "error";
        $response["title"] = "Configuración no disponible";
        $response["message"] = "No se pudieron encontrar las configuraciones necesarias: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b> 
                                <br> <b>Contacta a tu administrador o a soporte para revisar la configuración general de este apartado</b>";
    }
    
    print_r(json_encode($response));

}, $entidad . "get_variables_etiquetas_y_textos_app_ventas");

//=========== Servicio para obtener variables de permisos generales en app FACTURACION ================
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

//=========== Servicio para obtener variables para todas las apps  ================
$router->map('GET', "$entidad/general/all_variables/", function () {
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
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => ["GENERAL", "INVENTARIO"],                                        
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

}, $entidad . "get_variables_generales");

//=========== Servicio para obtener variables que configuran funcionalidades (APP CONFIGURACION)  ================
$router->map('GET', "$entidad/configuracion/all_variables/", function () {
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
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.APLICACION" => "CONFIGURACION",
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

}, $entidad . "get_variables_configuracion");

//=========== Servicio para obtener variable de permiso de fabricacion (APP CONFIGURACION)  ================
$router->map('GET', "$entidad/permiso_fabricacion/", function () {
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
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => "CNT_GRL_PERMISO_FABRICACION",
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

}, $entidad . "get_variables_configuracion_fabricacion");

//=========== Servicio para saber los privilegios de edicion/eliminacion de cuentas y movimientos  ================
$router->map('GET', "$entidad/privilegios_modificar_movimiento/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $fecha_movimiento = $_REQUEST["fecha_movimiento"] ?? null;
    $operacion = $_REQUEST["operacion"] ?? null;

    if (!$fecha_movimiento || !$operacion) {
        print_r(json_encode(["response"=>"error","permiso"=>2,"message"=>"Parámetros faltantes"]));
        return;
    }

    // Lectura privilegios del usuario
    $privilegio_data = $database->get(
        "TBL_KUBOTIX_CONTABILIDAD_USUARIOS_PRIVILEGIOS",
        ["ID_USUARIO", $operacion],
        ["ID_USUARIO"=>$USUARIO,"ID_INSTANCIA"=>$INSTANCIA,"ARCHIVADO"=>0]
    );
    $err = $database->error();
    if ($err[2]) {
        print_r(json_encode(["response"=>"error","permiso"=>2,"message"=>$err[2]]));
        return;
    }
    if(!$privilegio_data || intval($privilegio_data[$operacion]) !== 1){
        print_r(json_encode(["response"=>"success","permiso"=>0]));
        return;
    }

    // Validaciones de ventana de tiempo (igual que tu método)
    try {
        $fechaMov = new DateTime($fecha_movimiento);
        $hoy = new DateTime();
        $mesMov = (int)$fechaMov->format('m');
        $anioMov = (int)$fechaMov->format('Y');
        $mesActual = (int)$hoy->format('m');
        $anioActual = (int)$hoy->format('Y');
        $diaActual = (int)$hoy->format('d');

        if ($anioMov < $anioActual) {
            if ($anioMov == $anioActual - 1 && $mesMov == 12 && $mesActual == 1 && $diaActual <= 15) {
                print_r(json_encode(["response"=>"success","permiso"=>1])); return;
            }
            print_r(json_encode(["response"=>"success","permiso"=>0])); return;
        }

        if ($mesMov === $mesActual) {
            print_r(json_encode(["response"=>"success","permiso"=>1])); return;
        }

        $mesAnterior = $mesActual - 1;
        if ($mesAnterior == 0) $mesAnterior = 12;

        if ($mesMov == $mesAnterior && $diaActual <= 15) {
            print_r(json_encode(["response"=>"success","permiso"=>1])); return;
        }

        print_r(json_encode(["response"=>"success","permiso"=>0]));
    } catch (Throwable $e) {
        print_r(json_encode(["response"=>"error","permiso"=>2,"message"=>$e->getMessage()]));
    }
}, $entidad."_get_privilegio_modificar");


//=========== Servicio para obtener permiso de feature NUBE ESTANCIA ================
$router->map('GET', "$entidad/permiso/permiso_instancia/", function () {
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
                                        "TBL_KUBOTIX_CONFIGURACION_CATALOGO_VARIABLES.CLAVE" => ["FEATURE_NUBEESTANCIA", "FEATURE_LIBROTFS"],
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
    if (!$data || count($data) == 0) {
        $codigo_error = "INT-001";
        $mensaje_error = "Variables de configuración no encontradas";
    }

    if (!$mensaje_error) {
        // Siempre regresa booleano puro
        $valores = [
            "FEATURE_NUBEESTANCIA" => false,
            "FEATURE_LIBROTFS" => false
        ];

        if (isset($data) && is_array($data)) {
            foreach ($data as $item) {
                if (isset($item["CLAVE"]) && isset($item["VALOR"])) {
                    $clave = $item["CLAVE"];
                    $valor = filter_var($item["VALOR"], FILTER_VALIDATE_BOOLEAN);
                    if (array_key_exists($clave, $valores)) {
                        $valores[$clave] = $valor;
                    }
                }
            }
        }

        $response = [
            "response" => "success",
            "data" => $valores,
            "result"=>$data
        ];
    } else {
        $response = [
            "response" => "error",
            "title" => "Configuración no disponible",
            "message" => ["No se pudieron encontrar las configuraciones necesarias: <br> CODIGO: <b>".$codigo_error."</b> <br> Mensaje: <b>".$mensaje_error."</b>
                                <br> <b>Contacta a tu administrador o a soporte para revisar la configuración general de este apartado</b>"]
        ];
    }
    
    print_r(json_encode($response));
}, $entidad . "get_permiso_instancia");

?>