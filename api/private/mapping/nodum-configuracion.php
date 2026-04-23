<?php
// =============== RUTA DE SERVICIOS ================
    $entidad = "private/nodum/configuracion";

//============= Servicio para obtener todas las VARIABLES GENERALES ================
    $router->map('GET', "$entidad/general/all_variables/", function () {
        global $database, $INSTANCIA;

        $data = $database -> select("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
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
                                            "TBL_NODUM_CONFIGURACION_CATALOGO_VARIABLES.CLASIFICACION" => "GENERAL"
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

    }, $entidad . "get_general_all_variables");

//============= Servicio para obtener todas las VARIABLES DEL SISTEMA ================
    $router->map('GET', "$entidad/all_variables/", function () {
        global $database, $INSTANCIA;

        $data = $database -> select("TBL_NODUM_CONFIGURACION_VARIABLES_INSTANCIA",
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

    }, $entidad . "get_all_variables");
