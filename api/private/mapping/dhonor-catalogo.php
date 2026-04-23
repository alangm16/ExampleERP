<?php
$entidad = "private/dhonor/catalogos";

//CATÁLOGOS CATEGORIAS
$router->map('GET', "$entidad/categorias/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 10;
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$categorias, &$total_registros, &$total_paginas, $cantidad, $pagina, $busqueda)
    {
        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];

        if($busqueda !== "") {
            $where_conditions["OR"] = [
                "NOMBRE_CATEGORIA[~]" => $busqueda,
                "DESCRIPCION_CATEGORIA[~]" => $busqueda
            ];
        }

        $total_registros = $database->count("TBL_DHONOR_CATALOGOS_CATEGORIAS", $where_conditions);
        $total_paginas = ceil($total_registros / $cantidad);

        $where_conditions["ORDER"] = ["NOMBRE_CATEGORIA" => "ASC"];
        $where_conditions["LIMIT"] = [($pagina - 1) * $cantidad, $cantidad];

        $categorias = $database->select("TBL_DHONOR_CATALOGOS_CATEGORIAS", "*", $where_conditions);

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
                        "message" => "Se han obtenido las categorías correctamente",
                        "data" => $categorias,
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
                                    "RUTA_SERVICIO" => "GET::/catalogos/categorias/",
                                    "UBICACION_ARCHIVO" => "catalogos-categorias.php",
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
}, $entidad."_categorias");

$router->map('GET', "$entidad/categorias/get_categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_categoria = isset($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$categoria, $id_categoria)
    {
        if($id_categoria <= 0)
        {
            $codigo_error = "ERR-000000000 | ID de categoría inválido";
            $mensaje_error = "El ID de categoría debe ser un número válido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $categoria = $database->get("TBL_DHONOR_CATALOGOS_CATEGORIAS", "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0,
                                            "ID_CATEGORIA" => $id_categoria
                                        ]
        );

        if(!$categoria)
        {
            $codigo_error = "ERR-000000000 | Categoría no encontrada";
            $mensaje_error = "No existe una categoría con este ID o no está vinculada con la instancia";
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
                        "message" => "Se ha obtenido la categoría correctamente",
                        "data" => $categoria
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
                                    "RUTA_SERVICIO" => "GET::/categorias/get_categoria/",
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
}, $entidad."_categorias_get_categoria");

$router->map('POST', "$entidad/categorias/insert_categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_categoria = file_get_contents("php://input");
    $insert_categoria = json_decode($json_categoria, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_categoria, &$other_returns)
    {

        $insert_categoria["ID_INSTANCIA"] = $INSTANCIA;
        $insert_categoria["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_DHONOR_CATALOGOS_CATEGORIAS", $insert_categoria);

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
        $other_returns["inserted"] = $insert_categoria;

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
                                    "RUTA_SERVICIO" => "POST::/catalogos/categorias/insert_categoria/",
                                    "UBICACION_ARCHIVO" => "catalogos-categorias.php",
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
}, $entidad."_categorias_insert_categoria");

$router->map('PUT', "$entidad/categorias/update_categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_categoria = file_get_contents("php://input");
    $update_categoria = json_decode($json_categoria, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_categoria, &$other_returns)
    {
        if(!isset($update_categoria["ID_CATEGORIA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_CATEGORIA";
            $mensaje_error = "El endpoint requiere el campo ID_CATEGORIA para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_DHONOR_CATALOGOS_CATEGORIAS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID_CATEGORIA" => $update_categoria["ID_CATEGORIA"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una categoría con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_DHONOR_CATALOGOS_CATEGORIAS",
                                            $update_categoria,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID_CATEGORIA" => $update_categoria["ID_CATEGORIA"]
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
        $other_returns["updated"] = $update_categoria;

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
                                    "RUTA_SERVICIO" => "PUT::/catalogos/categorias/update_categoria/",
                                    "UBICACION_ARCHIVO" => "catalogos-categorias.php",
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
}, $entidad."_categorias_update_categoria");

$router->map('DELETE', "$entidad/categorias/delete_categoria/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_DHONOR_CATALOGOS_CATEGORIAS",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID_CATEGORIA" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una categoría con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_DHONOR_CATALOGOS_CATEGORIAS",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_CATEGORIA" => $id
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
                                    "RUTA_SERVICIO" => "DELETE::/catalogos/categorias/delete_categoria/",
                                    "UBICACION_ARCHIVO" => "catalogos-categorias.php",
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
}, $entidad."_categorias_delete_categoria");

//CATÁLOGOS UNIDADES DE MEDIDA
$router->map('GET', "$entidad/unidades_medida/", function(){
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

        $total_registros = $database->count("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA", $where_conditions);
        $total_paginas = ceil($total_registros / $cantidad);

        $where_conditions["ORDER"] = ["NOMBRE" => "ASC"];
        $where_conditions["LIMIT"] = [($pagina - 1) * $cantidad, $cantidad];

        $unidades_medida = $database->select("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA", "*", $where_conditions);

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

$router->map('GET', "$entidad/unidades_medida/get_unidad_medida/", function(){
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

        $unidad_medida = $database->get("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA", "*",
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
                                    "RUTA_SERVICIO" => "GET::/unidades_medida/get_unidad_medida/",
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
}, $entidad."_unidades_medida_get_unidad_medida");

$router->map('POST', "$entidad/unidades_medida/insert_unidad_medida/", function(){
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

        $data_insert = $database->insert("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA", $insert_unidad_medida);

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
                                    "RUTA_SERVICIO" => "POST::/unidades_medida/insert_unidad_medida/",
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
}, $entidad."_unidades_medida_insert_unidad_medida");

$router->map('PUT', "$entidad/unidades_medida/update_unidad_medida/", function(){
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

        $existe = $database->has("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA",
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

        $data_update = $database->update("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA",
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
                                    "RUTA_SERVICIO" => "PUT::/unidades_medida/update_unidad_medida/",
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
}, $entidad."_unidades_medida_update_unidad_medida");

$router->map('DELETE', "$entidad/unidades_medida/delete_unidad_medida/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA",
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

        $data_update = $database->update("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA",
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
                                    "RUTA_SERVICIO" => "DELETE::/unidades_medida/delete_unidad_medida/",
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
}, $entidad."_unidades_medida_delete_unidad_medida");

//CATÁLOGOS TALLAS
$router->map('GET', "$entidad/tallas/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $cantidad = isset($_REQUEST["cantidad"]) ? intval($_REQUEST["cantidad"]) : 10;
    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $busqueda = isset($_REQUEST["busqueda"]) ? trim($_REQUEST["busqueda"]) : "";

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$tallas, &$total_registros, &$total_paginas, $cantidad, $pagina, $busqueda)
    {
        $where_conditions = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ];

        if($busqueda !== "") {
            $where_conditions["OR"] = [
                "NOMBRE_TALLA[~]" => $busqueda,
                "DESCRIPCION[~]" => $busqueda,
                "TIPO_TALLA[~]" => $busqueda
            ];
        }

        $total_registros = $database->count("TBL_DHONOR_CATALOGOS_TALLAS", $where_conditions);
        $total_paginas = ceil($total_registros / $cantidad);

        $where_conditions["ORDER"] = ["ORDEN_MOSTRAR" => "ASC", "NOMBRE_TALLA" => "ASC"];
        $where_conditions["LIMIT"] = [($pagina - 1) * $cantidad, $cantidad];

        $tallas = $database->select("TBL_DHONOR_CATALOGOS_TALLAS", "*", $where_conditions);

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
                        "message" => "Se han obtenido las tallas correctamente",
                        "data" => $tallas,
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
                                    "RUTA_SERVICIO" => "GET::/tallas/",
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
}, $entidad."_tallas");

$router->map('GET', "$entidad/tallas/get_talla/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_talla = isset($_REQUEST["id"]) ? intval($_REQUEST["id"]) : 0;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$talla, $id_talla)
    {
        if($id_talla <= 0)
        {
            $codigo_error = "ERR-000000000 | ID de talla inválido";
            $mensaje_error = "El ID de talla debe ser un número válido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $talla = $database->get("TBL_DHONOR_CATALOGOS_TALLAS", "*",
                                        [
                                            "ID_INSTANCIA" => $INSTANCIA,
                                            "ARCHIVADO" => 0,
                                            "ID_TALLA" => $id_talla
                                        ]
        );

        if(!$talla)
        {
            $codigo_error = "ERR-000000000 | Talla no encontrada";
            $mensaje_error = "No existe una talla con este ID o no está vinculada con la instancia";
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
                        "message" => "Se ha obtenido la talla correctamente",
                        "data" => $talla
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
                                    "RUTA_SERVICIO" => "GET::/tallas/get_talla/",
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
}, $entidad."_tallas_get_talla");

$router->map('POST', "$entidad/tallas/insert_talla/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_talla = file_get_contents("php://input");
    $insert_talla = json_decode($json_talla, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_talla, &$other_returns)
    {
        $insert_talla["ID_INSTANCIA"] = $INSTANCIA;
        $insert_talla["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_DHONOR_CATALOGOS_TALLAS", $insert_talla);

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
        $other_returns["inserted"] = $insert_talla;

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
                                    "RUTA_SERVICIO" => "POST::/tallas/insert_talla/",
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
}, $entidad."_tallas_insert_talla");

$router->map('PUT', "$entidad/tallas/update_talla/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_talla = file_get_contents("php://input");
    $update_talla = json_decode($json_talla, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_talla, &$other_returns)
    {
        if(!isset($update_talla["ID_TALLA"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_TALLA";
            $mensaje_error = "El endpoint requiere el campo ID_TALLA para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_DHONOR_CATALOGOS_TALLAS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID_TALLA" => $update_talla["ID_TALLA"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una talla con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_DHONOR_CATALOGOS_TALLAS",
                                            $update_talla,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID_TALLA" => $update_talla["ID_TALLA"]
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
        $other_returns["updated"] = $update_talla;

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
                                    "RUTA_SERVICIO" => "PUT::/tallas/update_talla/",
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
}, $entidad."_tallas_update_talla");

$router->map('DELETE', "$entidad/tallas/delete_talla/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_DHONOR_CATALOGOS_TALLAS",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID_TALLA" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una talla con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_DHONOR_CATALOGOS_TALLAS",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_TALLA" => $id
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
                                    "RUTA_SERVICIO" => "DELETE::/tallas/delete_talla/",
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
}, $entidad."_tallas_delete_talla");

$router->map('GET', "$entidad/categorias/all/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$categorias)
    {
        $categorias = $database->select("TBL_DHONOR_CATALOGOS_CATEGORIAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ORDER" => ["NOMBRE_CATEGORIA" => "ASC"]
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
                        "message" => "Se han obtenido todas las categorías correctamente",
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
                                    "RUTA_SERVICIO" => "GET::/categorias/all/",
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
}, $entidad."_categorias_all");

$router->map('GET', "$entidad/tallas/all/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$tallas)
    {
        $tallas = $database->select("TBL_DHONOR_CATALOGOS_TALLAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ORDER" => ["ORDEN_MOSTRAR" => "ASC", "NOMBRE_TALLA" => "ASC"]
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
                        "message" => "Se han obtenido todas las tallas correctamente",
                        "data" => $tallas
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
                                    "RUTA_SERVICIO" => "GET::/tallas/all/",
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
}, $entidad."_tallas_all");

$router->map('GET', "$entidad/unidades_medida/all/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$unidades_medida)
    {
        $unidades_medida = $database->select("TBL_DHONOR_CATALOGOS_UNIDADES_MEDIDA", "*",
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
                        "message" => "Se han obtenido todas las unidades de medida correctamente",
                        "data" => $unidades_medida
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
                                    "RUTA_SERVICIO" => "GET::/unidades_medida/all/",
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
}, $entidad."_unidades_medida_all");
?>
