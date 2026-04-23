<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/custom-blogui";

// ================  GET ALL USUARIOS ================= 
/*
	$get_usuarios_registrados = new GetDBOperation("TBL_CUSTOM_BLOGUI_USUARIOS");
	$get_usuarios_registrados->columns = "*";
	$get_usuarios_registrados->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/allusuarios/", function(){
		global $get_usuarios_registrados;
		$response = $get_usuarios_registrados->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_usuarios_registrados");

*/

// Define la ruta para obtener el reporte de usuarios y número de artículos
$router->map('GET', "$entidad/allusuarios/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto)
    {
        $objeto = $database->query(
            "SELECT 
                U.ID,
                U.NOMBRE,
                U.USUARIO,
                U.EMAIL,
                U.ACTIVO,
                U.FECHA_CREACION,
                U.FECHA_ACTUALIZACION,
                COALESCE(COUNT(A.ID), 0) AS NUM_ARTICULOS
            FROM TBL_CUSTOM_BLOGUI_USUARIOS U
            LEFT JOIN TBL_CUSTOM_BLOGUI_ARTICULO A ON U.ID = A.AUTHOR AND A.ARCHIVADO = 0
            WHERE U.ID_INSTANCIA = {$INSTANCIA} AND U.ARCHIVADO = 0
            GROUP BY U.ID, U.NOMBRE, U.USUARIO, U.EMAIL, U.ACTIVO, U.FECHA_CREACION, U.FECHA_ACTUALIZACION"
        )->fetchAll();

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
                        "data" => $objeto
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
                                    "RUTA_SERVICIO" => "GET::/allusuarios/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."get_usuarios_registrados");

$router->map('GET', "$entidad/allbloguis/", function() {
    global $database;

    // Ejecuta la consulta SQL optimizada
    $data = $database->query(
        "SELECT A.ID
                ,A.AUTHOR	
                ,U.NOMBRE
                ,A.TITULO
                ,A.STATUS
                ,CASE
                     WHEN A.STATUS = 1 THEN 'PUBLICADO'
                     WHEN A.STATUS = 0 THEN 'BORRADOR'
                     ELSE 'PROGRAMADO'
                END AS ESTATUS
                ,A.FECHA_PUBLICACION
                ,A.FECHA_MODIFICACION /**fecha modificacion cambio */
                ,A.FECHA_CREACION
                ,A.VISTAS	
                ,A.LIKES	
                ,A.COMENTARIOS
         FROM TBL_CUSTOM_BLOGUI_ARTICULO A
         INNER JOIN TBL_CUSTOM_BLOGUI_USUARIOS U ON A.AUTHOR = U.ID
         WHERE A.ARCHIVADO = 0"
    )->fetchAll();

    // Prepara la respuesta
    $response = array(
        "success" => true,
        "data" => $data
    );

    // Envía la respuesta como JSON
    echo json_encode($response);
}, $entidad."get_bloguis");

$router->map('GET', "$entidad/insignias/pendientes/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 10;

    if($pagina < 1)
    {
        $pagina = 1;
    }

    if($registros_pagina < 1)
    {
        $registros_pagina = 10;
    }

    $offset = ($pagina - 1) * $registros_pagina;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, $registros_pagina, $offset, $pagina, &$pagination)
    {
        $total_registros = $database->count("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ESTATUS" => "pendiente"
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

        $objeto = $database->select("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
                                        [
                                            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_USUARIO" => "ID"]
                                        ],
                                        [
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.ID",
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.EMAIL",
                                            "TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES.FECHA_CREACION (FECHA_SOLICITUD)"
                                        ],
                                        [
                                            "TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES.ESTATUS" => "pendiente",
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0,
                                            "ORDER" => ["TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES.FECHA_CREACION" => "DESC"],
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

        $pagination = [
                        "total_de_registros" => $total_registros,
                        "total_de_paginas" => $registros_pagina ? ceil($total_registros / $registros_pagina) : 0,
                        "pagina_actual" => $pagina,
                        "registros_por_pagina" => $registros_pagina
                    ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        http_response_code(200);
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido las solicitudes de insignia",
                        "data" => [
                                    "items" => $objeto,
                                    "pagination" => $pagination
                                  ]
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
                                    "RUTA_SERVICIO" => "GET::/insignias/pendientes/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."get_insignias_pendientes");

$router->map('GET', "$entidad/insignias/verificados/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $pagina = isset($_REQUEST["pagina"]) ? intval($_REQUEST["pagina"]) : 1;
    $registros_pagina = isset($_REQUEST["registros_pagina"]) ? intval($_REQUEST["registros_pagina"]) : 10;

    if($pagina < 1)
    {
        $pagina = 1;
    }

    if($registros_pagina < 1)
    {
        $registros_pagina = 10;
    }

    $offset = ($pagina - 1) * $registros_pagina;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$objeto, $registros_pagina, $offset, $pagina, &$pagination)
    {
        $total_registros = $database->count("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ESTATUS" => "aprobada"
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

        $objeto = $database->select("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
                                        [
                                            "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_USUARIO" => "ID"]
                                        ],
                                        [
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.ID",
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.EMAIL",
                                            "TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES.FECHA_CREACION (FECHA_VERIFICACION)"
                                        ],
                                        [
                                            "TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES.ID_INSTANCIA" => $INSTANCIA,
                                            "TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES.ESTATUS" => "aprobada",
                                            "TBL_CUSTOM_BLOGUI_USUARIOS.ARCHIVADO" => 0,
                                            "ORDER" => ["TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES.FECHA_CREACION" => "DESC"],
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

        $pagination = [
                        "total_de_registros" => $total_registros,
                        "total_de_paginas" => $registros_pagina ? ceil($total_registros / $registros_pagina) : 0,
                        "pagina_actual" => $pagina,
                        "registros_por_pagina" => $registros_pagina
                    ];

        return true;
    }, true);

    if(!$mensaje_error)
    {
        http_response_code(200);
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los usuarios verificados",
                        "data" => [
                                    "items" => $objeto,
                                    "pagination" => $pagination
                                  ]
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
                                    "RUTA_SERVICIO" => "GET::/insignias/verificados/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."get_insignias_verificadas");

$router->map('PUT', "$entidad/insignias/aceptar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);
    if(!$update_objeto)
    {
        $update_objeto = [];
    }
    if(isset($_REQUEST["ID_USUARIO"]) && !isset($update_objeto["ID_USUARIO"]))
    {
        $update_objeto["ID_USUARIO"] = $_REQUEST["ID_USUARIO"];
    }

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto ,&$other_returns)
    {
        if(!isset($update_objeto["ID_USUARIO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_USUARIO";
            $mensaje_error = "El endpoint requiere el campo ID_USUARIO para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_usuario = intval($update_objeto["ID_USUARIO"]);

        $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS",
                                    [
                                        "ID",
                                        "ACTIVO"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $id_usuario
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

        if(!$usuario)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un usuario con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(intval($usuario["ACTIVO"]) !== 1)
        {
            $codigo_error = "ERR-000000000 | Usuario no válido";
            $mensaje_error = "El usuario no está activo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $solicitud_pendiente = $database->get("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
        [
            "ID"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario,
            "ESTATUS" => "pendiente"
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if(!$solicitud_pendiente)
        {
            $codigo_error = "ERR-000000000 | Solicitud no encontrada";
            $mensaje_error = "No se encontró una solicitud pendiente para este usuario";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_solicitud = $database->update("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
        [
            "ESTATUS" => "aprobada"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario,
            "ESTATUS" => "pendiente"
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $update_solicitud->rowCount();

        if(!$other_returns["count"])
        {
            $codigo_error = "ERR-000000000 | No se pudo actualizar";
            $mensaje_error = "No se pudo aceptar la solicitud de insignia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_usuario = $database->update("TBL_CUSTOM_BLOGUI_USUARIOS",
        [
            "OFICIAL" => 1
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID" => $id_usuario
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["id_usuario"] = $id_usuario;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $id_usuario_notificacion = $other_returns["id_usuario"];

        $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                            [
                                "ID_USUARIO" => $id_usuario_notificacion,
                                "FROM_USER" => NULL,
                                "ID_INSTANCIA" => $INSTANCIA,
                                "TIPO" => "insignia",
                                "NUEVA" => 1,
                                "VISTO" => 0,
                                "ARCHIVADO" => 0,
                                "FECHA_CREACION" => date('Y-m-d H:i:s')
                            ]
        );

        http_response_code(200);
        $response = [
                        "response" => "success",
                        "title" => "¡Datos actualizados correctamente!",
                        "message" => "Se ha actualizado la insignia del usuario",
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
                                    "RUTA_SERVICIO" => "PUT::/insignias/aceptar/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
            http_response_code(404);
            $response = [
                            "response" => "error",
                            "title" =>  "No se pudo actualizar la información",
                            "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>",
                            "debug" => $mensaje_error
                        ];
        }
        else
        {
            http_response_code(500);
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar la información",
                            "message" => "No se pudo actualizar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
                            "debug" => $mensaje_error
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."update_insignia_aceptar");

$router->map('PUT', "$entidad/insignias/rechazar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);
    if(!$update_objeto)
    {
        $update_objeto = [];
    }
    if(isset($_REQUEST["ID_USUARIO"]) && !isset($update_objeto["ID_USUARIO"]))
    {
        $update_objeto["ID_USUARIO"] = $_REQUEST["ID_USUARIO"];
    }

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto ,&$other_returns)
    {
        if(!isset($update_objeto["ID_USUARIO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_USUARIO";
            $mensaje_error = "El endpoint requiere el campo ID_USUARIO para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_usuario = intval($update_objeto["ID_USUARIO"]);

        $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS",
                                    [
                                        "ID",
                                        "ACTIVO"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $id_usuario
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

        if(!$usuario)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un usuario con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(intval($usuario["ACTIVO"]) !== 1)
        {
            $codigo_error = "ERR-000000000 | Usuario no válido";
            $mensaje_error = "El usuario no está activo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $solicitud_pendiente = $database->get("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
        [
            "ID"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario,
            "ESTATUS" => "pendiente"
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if(!$solicitud_pendiente)
        {
            $codigo_error = "ERR-000000000 | Solicitud no encontrada";
            $mensaje_error = "No se encontró una solicitud pendiente para este usuario";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_solicitud = $database->update("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
        [
            "ESTATUS" => "rechazada"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario,
            "ESTATUS" => "pendiente"
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $update_solicitud->rowCount();

        if(!$other_returns["count"])
        {
            $codigo_error = "ERR-000000000 | No se pudo actualizar";
            $mensaje_error = "No se pudo rechazar la solicitud de insignia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_usuario = $database->update("TBL_CUSTOM_BLOGUI_USUARIOS",
        [
            "OFICIAL" => 0
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID" => $id_usuario
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["id_usuario"] = $id_usuario;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        http_response_code(200);
        $response = [
                        "response" => "success",
                        "title" => "¡Datos actualizados correctamente!",
                        "message" => "Se ha actualizado la insignia del usuario",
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
                                    "RUTA_SERVICIO" => "PUT::/insignias/rechazar/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
            http_response_code(404);
            $response = [
                            "response" => "error",
                            "title" =>  "No se pudo actualizar la información",
                            "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>",
                            "debug" => $mensaje_error
                        ];
        }
        else
        {
            http_response_code(500);
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar la información",
                            "message" => "No se pudo actualizar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
                            "debug" => $mensaje_error
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."update_insignia_rechazar");

$router->map('PUT', "$entidad/insignias/quitar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);
    if(!$update_objeto)
    {
        $update_objeto = [];
    }
    if(isset($_REQUEST["ID_USUARIO"]) && !isset($update_objeto["ID_USUARIO"]))
    {
        $update_objeto["ID_USUARIO"] = $_REQUEST["ID_USUARIO"];
    }

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto ,&$other_returns)
    {
        if(!isset($update_objeto["ID_USUARIO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID_USUARIO";
            $mensaje_error = "El endpoint requiere el campo ID_USUARIO para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $id_usuario = intval($update_objeto["ID_USUARIO"]);

        $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS",
                                    [
                                        "ID",
                                        "ACTIVO"
                                    ],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $id_usuario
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

        if(!$usuario)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un usuario con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(intval($usuario["ACTIVO"]) !== 1)
        {
            $codigo_error = "ERR-000000000 | Usuario no válido";
            $mensaje_error = "El usuario no está activo";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $solicitud_aprobada = $database->get("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
        [
            "ID"
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario,
            "ESTATUS" => "aprobada"
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        if(!$solicitud_aprobada)
        {
            $codigo_error = "ERR-000000000 | Solicitud no encontrada";
            $mensaje_error = "No se encontró una solicitud aprobada para este usuario";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_INSIGNIAS_SOLICITUDES",
                                            [
                                                "ESTATUS" => "rechazada"
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID_USUARIO" => $id_usuario,
                                                "ESTATUS" => "aprobada"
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

        if(!$other_returns["count"])
        {
            $codigo_error = "ERR-000000000 | No se pudo actualizar";
            $mensaje_error = "No se pudo quitar la insignia de verificación";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_usuario = $database->update("TBL_CUSTOM_BLOGUI_USUARIOS",
        [
            "OFICIAL" => 0
        ],
        [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID" => $id_usuario
        ]);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000000 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["id_usuario"] = $id_usuario;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        http_response_code(200);
        $response = [
                        "response" => "success",
                        "title" => "¡Datos actualizados correctamente!",
                        "message" => "Se ha retirado la insignia del usuario",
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
                                    "RUTA_SERVICIO" => "PUT::/insignias/quitar/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
            http_response_code(404);
            $response = [
                            "response" => "error",
                            "title" =>  "No se pudo actualizar la información",
                            "message" => "No se pudo actualizar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>",
                            "debug" => $mensaje_error
                        ];
        }
        else
        {
            http_response_code(500);
            $response = [
                            "response" => "error",
                            "title" => "No se pudo actualizar la información",
                            "message" => "No se pudo actualizar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>",
                            "debug" => $mensaje_error
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."update_insignia_quitar");
// ================ UPDATE BLOQUEAR USUARIO================= 
$router->map( 'PUT', "$entidad/bloquear_usuarios/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto ,&$other_returns)
    {
        if(!isset($update_objeto["ID"]) || !isset($update_objeto["BLOQUEADO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo(s) requerido(s)";
            $mensaje_error = "El endpoint requiere ID y BLOQUEADO";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_BLOGUI_USUARIOS",
                                   [
                                       "ID_INSTANCIA" => $INSTANCIA,
                                       "ARCHIVADO" => 0,
                                       "ID" => $update_objeto["ID"]
                                   ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un usuario con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_USUARIOS",
                                            [
                                                "BLOQUEADO" => (int)$update_objeto["BLOQUEADO"],
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_objeto["ID"]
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
                                    "RUTA_SERVICIO" => "PUT::/bloquear_usuarios/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."update_bloquear_usuarios");

// ================ UPDATE BLOQUEAR ARTICULOS================= 
$router->map( 'PUT', "$entidad/bloquear_articulos/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto ,&$other_returns)
    {
        if(!isset($update_objeto["ID"]) || !isset($update_objeto["BLOQUEADO"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo(s) requerido(s)";
            $mensaje_error = "El endpoint requiere ID y BLOQUEADO";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_BLOGUI_ARTICULO",
                                   [
                                       "ID_INSTANCIA" => $INSTANCIA,
                                       "ARCHIVADO" => 0,
                                       "ID" => $update_objeto["ID"]
                                   ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un artículo con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_ARTICULO",
                                            [
                                                "BLOQUEADO" => (int)$update_objeto["BLOQUEADO"],
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_objeto["ID"]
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
                                    "RUTA_SERVICIO" => "PUT::/bloquear_articulos/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."update_bloquear_articulos");

/*
 * endpoint: DELETE /private/custom-blogui/bloguis/delete/
 * Archiva un blogui.
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/bloguis/delete/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_CUSTOM_BLOGUI_ARTICULO",
                                       [
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un blogui con este ID o ya está archivado";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_ARTICULO",
                                            [
                                                "ARCHIVADO" => 1
                                            ],
                                            [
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
                                    "RUTA_SERVICIO" => "DELETE::/bloguis/delete/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_bloguis_delete");

// ================  GET USUARIOS ESTADISTICAS ================= 

// ================  GET USUARIOS ESTADISTICAS ================= 

$router->map('GET', "$entidad/usuarios/estadisticas/", function() {
    global $database, $INSTANCIA;

    $topUsuarios = isset($_GET['topUsuarios']) ? (int)$_GET['topUsuarios'] : 5;
    $topBloguis = isset($_GET['topBloguis']) ? (int)$_GET['topBloguis'] : 5;

    if ($topUsuarios <= 0) $topUsuarios = 5;
    if ($topBloguis <= 0) $topBloguis = 5;

    $ultimaSemana = time() - (7 * 24 * 60 * 60);
    $ultimoMes = time() - (30 * 24 * 60 * 60);
    $response = [];

    $response["TOTAL_USUARIOS"] = $database->count("TBL_CUSTOM_BLOGUI_USUARIOS", ["ACTIVO" => 1]);

    $response["USUARIOS_NUEVOS"] = $database->count("TBL_CUSTOM_BLOGUI_USUARIOS", [
        "ACTIVO" => 1,
        "FECHA_CREACION[>=]" => date('Y-m-d H:i:s', $ultimoMes)
    ]);

    $response["USUARIOS_ACTIVOS"] = count(array_unique(
        $database->select(
            "TBL_WEBSITE_SESIONES_PUBLICAS",
            ["[><]TBL_WEBSITE_USUARIOS_PUBLICOS" => ["ID_USUARIO" => "ID"]],
            "ID_USUARIO",
            ["HEARTBEAT[>=]" => date('Y-m-d H:i:s', $ultimaSemana)]
        )
    ));

    // ===========================
    // TOP BLOGUIS MÁS LEÍDOS
    // ===========================
    $response["BLOGUIS_MAS_LECTURAS"] = $database->query("
        SELECT TITULO, VISTAS
        FROM TBL_CUSTOM_BLOGUI_ARTICULO
        WHERE STATUS = 1
        AND ARCHIVADO = 0
        ORDER BY VISTAS DESC
        LIMIT $topBloguis
    ")->fetchAll();

    // ===========================
    // TOP USUARIOS CON MÁS BLOGUIS
    // ===========================
    $response["USUARIO_MAS_BLOGUIS"] = $database->query("
        SELECT COUNT(*) AS BLOGUIS, U.NOMBRE, U.USUARIO
        FROM TBL_CUSTOM_BLOGUI_ARTICULO A
        JOIN TBL_CUSTOM_BLOGUI_USUARIOS U ON U.ID = A.AUTHOR
        WHERE A.STATUS = 1
        AND A.ARCHIVADO = 0
        GROUP BY A.AUTHOR
        ORDER BY BLOGUIS DESC
        LIMIT $topUsuarios
    ")->fetchAll();

    // ===========================
    // TOP USUARIOS CON MÁS LECTURAS
    // ===========================
    $response["USUARIO_MAS_LECTURAS"] = $database->query("
        SELECT SUM(A.VISTAS) AS VISTAS_TOTALES, A.AUTHOR, U.NOMBRE
        FROM TBL_CUSTOM_BLOGUI_ARTICULO A
        JOIN TBL_CUSTOM_BLOGUI_USUARIOS U ON A.AUTHOR = U.ID
        WHERE A.STATUS = 1
        AND A.ARCHIVADO = 0
        GROUP BY A.AUTHOR
        ORDER BY VISTAS_TOTALES DESC
        LIMIT $topUsuarios
    ")->fetchAll();

    echo json_encode($response);
}, $entidad . "get_usuarios_blogui_estadisticas");





// INICIO: RUTA DE ESTADÍSTICAS Y RECOMENDACIONES DE USUARIO
$router->map('GET', "$entidad/usuario/[i:id]/estadisticas/", function($id){
    global $database;

    $sql_stats = "
        SELECT
            c.ID as id_categoria, 
            c.NOMBRE AS nombre_categoria,
            COUNT(c.ID) AS total_interacciones,
            ROUND((COUNT(c.ID) * 100.0 / (SELECT COUNT(*) FROM (
                SELECT a.ID_CATEGORIA FROM TBL_CUSTOM_BLOGUI_LIKE l 
                    JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON l.ID_ARTICULO = a.ID 
                    WHERE l.ID_USUARIO = :id_usuario
                UNION ALL
                SELECT a.ID_CATEGORIA FROM TBL_CUSTOM_BLOGUI_COMENTARIO com 
                    JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON com.ID_ARTICULO = a.ID 
                    WHERE com.AUTHOR = :id_usuario
                UNION ALL
                SELECT a.ID_CATEGORIA FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA r 
                    JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON r.ID_ARTICULO = a.ID 
                    WHERE r.ID_USUARIO = :id_usuario AND r.PROGRESO_LECTURA > 0
                UNION ALL
                SELECT ID_CATEGORIA FROM TBL_CUSTOM_BLOGUI_ARTICULO 
                    WHERE AUTHOR = :id_usuario
            ) AS total_counts)), 2) AS porcentaje
        FROM (
            SELECT a.ID_CATEGORIA FROM TBL_CUSTOM_BLOGUI_LIKE l 
                JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON l.ID_ARTICULO = a.ID 
                WHERE l.ID_USUARIO = :id_usuario
            UNION ALL
            SELECT a.ID_CATEGORIA FROM TBL_CUSTOM_BLOGUI_COMENTARIO com 
                JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON com.ID_ARTICULO = a.ID 
                WHERE com.AUTHOR = :id_usuario
            UNION ALL
            SELECT a.ID_CATEGORIA FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA r 
                JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON r.ID_ARTICULO = a.ID 
                WHERE r.ID_USUARIO = :id_usuario AND r.PROGRESO_LECTURA > 0
            UNION ALL
            SELECT ID_CATEGORIA FROM TBL_CUSTOM_BLOGUI_ARTICULO 
                WHERE AUTHOR = :id_usuario
        ) AS interacciones_usuario
        JOIN TBL_CUSTOM_BLOGUI_CATEGORIA c ON interacciones_usuario.ID_CATEGORIA = c.ID
        GROUP BY c.ID, c.NOMBRE
        ORDER BY total_interacciones DESC;
    ";

    $estadisticas = $database->query($sql_stats, [":id_usuario" => $id])->fetchAll(PDO::FETCH_ASSOC);

    $recomendaciones = [];
    $fecha_limite_7d = date('Y-m-d H:i:s', strtotime('-7 days'));
    $max_recos = 3;

    if (!empty($estadisticas)) {
        // Tomamos hasta dos categorías favoritas (top1 y top2)
        $categorias_objetivo = array_slice(array_column($estadisticas, 'id_categoria'), 0, 2);

        foreach ($categorias_objetivo as $idcat) {
            $faltan = $max_recos - count($recomendaciones);
            if ($faltan <= 0) break;

            $ids_existentes = array_column($recomendaciones, 'ID');

            $cond_cat = [
                "ID_CATEGORIA"       => $idcat,
                "STATUS"             => 1,
                "FECHA_CREACION[>=]" => $fecha_limite_7d,
                "ORDER"              => ["FECHA_CREACION" => "DESC"], // Cambia a aleatorio si quieres RAND()
                "LIMIT"              => $faltan
            ];
            if (!empty($ids_existentes)) {
                $cond_cat["ID[!]"] = $ids_existentes;
            }

            $chunk = $database->select(
                "TBL_CUSTOM_BLOGUI_ARTICULO",
                ["ID", "TITULO", "FECHA_CREACION", "ID_CATEGORIA"],
                $cond_cat
            );

            if (!empty($chunk)) {
                $recomendaciones = array_merge($recomendaciones, $chunk);
            }
        }
    }

    // Fallback 1: rellenar con recientes globales (excluyendo ya elegidos)
    if (count($recomendaciones) < $max_recos) {
        $faltan = $max_recos - count($recomendaciones);
        $ids_existentes = array_column($recomendaciones, 'ID');

        $cond_global = [
            "STATUS"             => 1,
            "FECHA_CREACION[>=]" => $fecha_limite_7d,
            "ORDER"              => ["FECHA_CREACION" => "DESC"], // Para “al azar”, usa un query raw con ORDER BY RAND()
            "LIMIT"              => $faltan
        ];
        if (!empty($ids_existentes)) {
            $cond_global["ID[!]"] = $ids_existentes;
        }

        $global = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            ["ID", "TITULO", "FECHA_CREACION", "ID_CATEGORIA"],
            $cond_global
        );
        if (!empty($global)) {
            $recomendaciones = array_merge($recomendaciones, $global);
        }
    }

    // Fallback 2 (opcional): sin límite de fecha si aún faltan
    if (count($recomendaciones) < $max_recos) {
        $faltan = $max_recos - count($recomendaciones);
        $ids_existentes = array_column($recomendaciones, 'ID');

        $cond_sin_fecha = [
            "STATUS" => 1,
            "ORDER"  => ["FECHA_CREACION" => "DESC"],
            "LIMIT"  => $faltan
        ];
        if (!empty($ids_existentes)) {
            $cond_sin_fecha["ID[!]"] = $ids_existentes;
        }

        $global_sin_fecha = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            ["ID", "TITULO", "FECHA_CREACION", "ID_CATEGORIA"],
            $cond_sin_fecha
        );
        if (!empty($global_sin_fecha)) {
            $recomendaciones = array_merge($recomendaciones, $global_sin_fecha);
        }
    }

    $response = [
        'estadisticas'    => $estadisticas,
        'recomendaciones' => $recomendaciones
    ];

    print_r(json_encode($response));
}, $entidad."get_usuario_by_id_estadisticas_y_recos");


// INICIO: RUTA PARA EXPORTAR ESTADÍSTICAS Y RECOMENDACIONES DE TODOS LOS USUARIOS 
$router->map('GET', "$entidad/usuarios/estadisticas/exportar/", function () {
    global $database;
    $todos_los_usuarios = $database->select(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        ["ID", "NOMBRE", "EMAIL"],
        ["ACTIVO" => 1]
    );
    $usuarios_data = [];
    foreach ($todos_los_usuarios as $usuario) {
        $usuarios_data[(int)$usuario['ID']] = [
            'nombre'           => $usuario['NOMBRE'],
            'email'            => $usuario['EMAIL'],
            'total_general'    => 0,
            'categorias'       => [],
            'recomendaciones'  => []
        ];
    }
    $all_categories_raw = $database->select("TBL_CUSTOM_BLOGUI_CATEGORIA", ["ID", "NOMBRE"]);
    $category_map = [];
    foreach ($all_categories_raw as $cat) {
        $category_map[(int)$cat['ID']] = $cat['NOMBRE'];
    }

    $sql_interactions = "
        SELECT 
            l.ID_USUARIO        AS ID_USUARIO, 
            a.ID_CATEGORIA      AS ID_CATEGORIA
        FROM TBL_CUSTOM_BLOGUI_LIKE l
        JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON l.ID_ARTICULO = a.ID
        WHERE a.ID_CATEGORIA IS NOT NULL

        UNION ALL

        SELECT 
            com.AUTHOR          AS ID_USUARIO, 
            a.ID_CATEGORIA      AS ID_CATEGORIA
        FROM TBL_CUSTOM_BLOGUI_COMENTARIO com
        JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON com.ID_ARTICULO = a.ID
        WHERE a.ID_CATEGORIA IS NOT NULL

        UNION ALL

        SELECT 
            r.ID_USUARIO        AS ID_USUARIO, 
            a.ID_CATEGORIA      AS ID_CATEGORIA
        FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA r
        JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON r.ID_ARTICULO = a.ID
        WHERE r.PROGRESO_LECTURA > 0
          AND a.ID_CATEGORIA IS NOT NULL

        UNION ALL

        SELECT 
            a.AUTHOR            AS ID_USUARIO, 
            a.ID_CATEGORIA      AS ID_CATEGORIA
        FROM TBL_CUSTOM_BLOGUI_ARTICULO a
        WHERE a.ID_CATEGORIA IS NOT NULL
    ";
    $raw_interactions = $database->query($sql_interactions)->fetchAll(PDO::FETCH_ASSOC);
    $stats_counts = [];
    foreach ($raw_interactions as $interaction) {
        $userId = isset($interaction['ID_USUARIO'])   ? (int)trim((string)$interaction['ID_USUARIO'])   : 0;
        $catId  = isset($interaction['ID_CATEGORIA']) ? (int)trim((string)$interaction['ID_CATEGORIA']) : 0;

        if ($userId <= 0 || $catId <= 0) continue;

        if (!isset($stats_counts[$userId]))            $stats_counts[$userId] = [];
        if (!isset($stats_counts[$userId][$catId]))    $stats_counts[$userId][$catId] = 0;
        $stats_counts[$userId][$catId]++;
    }
    foreach ($stats_counts as $userId => $categories) {
        $userId = (int)$userId;
        if (!isset($usuarios_data[$userId])) continue;

        $user_cats = [];
        foreach ($categories as $catId => $count) {
            $catId = (int)$catId;
            if (!isset($category_map[$catId])) continue;

            $user_cats[] = [
                'id'            => $catId,
                'nombre'        => $category_map[$catId],
                'interacciones' => (int)$count
            ];
            $usuarios_data[$userId]['total_general'] += (int)$count;
        }

        usort($user_cats, function ($a, $b) {
            return $b['interacciones'] <=> $a['interacciones'];
        });

        $usuarios_data[$userId]['categorias'] = $user_cats;
    }
    $fecha_limite = date('Y-m-d H:i:s', strtotime('-30 days'));
    $articulos_recientes = $database->select(
        "TBL_CUSTOM_BLOGUI_ARTICULO",
        ["ID", "TITULO", "ID_CATEGORIA", "FECHA_CREACION"],
        [
            "STATUS" => 1,
            "FECHA_CREACION[>=]" => $fecha_limite,
            "ORDER" => ["FECHA_CREACION" => "DESC"]
        ]
    );

    $articulos_por_categoria = [];
    foreach ($articulos_recientes as $articulo) {
        $catId = (int)$articulo['ID_CATEGORIA'];
        if (!isset($articulos_por_categoria[$catId])) $articulos_por_categoria[$catId] = [];
        $articulos_por_categoria[$catId][] = $articulo['TITULO'];
    }
    $recomendaciones_generales = array_slice(array_column($articulos_recientes, 'TITULO'), 0, 3);

    foreach ($usuarios_data as $uid => &$data) {
        if (!empty($data['categorias'])) {
            $id_categoria_favorita = (int)$data['categorias'][0]['id'];
            if (!empty($articulos_por_categoria[$id_categoria_favorita])) {
                $data['recomendaciones'] = array_slice($articulos_por_categoria[$id_categoria_favorita], 0, 3);
            }
        }
        if (empty($data['recomendaciones'])) {
            $data['recomendaciones'] = $recomendaciones_generales;
        }
    }
    unset($data); 
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="estadisticas_usuarios_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, [
        'ID Usuario', 'Nombre', 'Email',
        'Categoria Favorita', '%',
        'Segunda Categoria', '%',
        'Tercera Categoria', '%',
        'Recomendacion 1', 'Recomendacion 2', 'Recomendacion 3'
    ]);

    foreach ($usuarios_data as $id => $data) {
        $fila_csv = [$id, $data['nombre'], $data['email']];
        for ($i = 0; $i < 3; $i++) {
            if (isset($data['categorias'][$i])) {
                $inter = (int)$data['categorias'][$i]['interacciones'];
                $total = (int)$data['total_general'];
                $porcentaje = $total > 0 ? round(($inter * 100) / $total, 2) : 0;

                $fila_csv[] = $data['categorias'][$i]['nombre'];
                $fila_csv[] = $porcentaje;
            } else {
                $fila_csv[] = '';
                $fila_csv[] = '';
            }
        }
        for ($i = 0; $i < 3; $i++) {
            $fila_csv[] = isset($data['recomendaciones'][$i]) ? $data['recomendaciones'][$i] : '';
        }

        fputcsv($output, $fila_csv);
    }

    fclose($output);
    exit;
}, $entidad . "exportar_estadisticas_usuarios_full");

// =================================================================
// INICIO: RUTA PARA EXPORTAR SOLO USUARIOS VERIFICADOS 
// =================================================================
$router->map( 'GET', "$entidad/usuarios/verificados/exportar/", function(){
    global $database;
    $usuarios_a_exportar = $database->select(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        ["ID", "NOMBRE", "USUARIO", "EMAIL"],
        ["VERIFICADO" => 1, "ACTIVO" => 1]
    );

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="usuarios_verificados_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Nombre', 'Nombre de Usuario', 'Correo Electronico']);


    foreach ($usuarios_a_exportar as $usuario) {
        fputcsv($output, [$usuario['ID'], $usuario['NOMBRE'], $usuario['USUARIO'], $usuario['EMAIL']]);
    }

    fclose($output);
    exit;

}, $entidad."exportar_usuarios_verificados");

// ==========================================================================
// ENDPOINT PARA TOP BLBOGUIS MAS VISTOS 
// ==========================================================================
$router->map( 'GET', "$entidad/bloguis/mas-vistos/exportar/", function(){
    global $database;

    $fecha_hace_dos_semanas = date('Y-m-d H:i:s', strtotime('-14 days'));
    $articulos_mas_vistos = $database->select(
        "TBL_CUSTOM_BLOGUI_ARTICULO(articulo)",
        [
            "[><]TBL_CUSTOM_BLOGUI_USUARIOS(autor)" => ["articulo.AUTHOR" => "ID"],
            "[>]TBL_CUSTOM_BLOGUI_CATEGORIA(categoria)" => ["articulo.ID_CATEGORIA" => "ID"]
        ],
        [
            "articulo.ID", "articulo.TITULO", "articulo.DESCRIPCION", "articulo.CONTENIDO",
            "articulo.FECHA_PUBLICACION", "articulo.VISTAS", "articulo.LIKES",
            "articulo.COMENTARIOS", "articulo.TIEMPO_LECTURA",
            "autor.NOMBRE(AUTOR_NOMBRE)", "autor.USUARIO(AUTOR_USUARIO)",
            "autor.BIOGRAFIA(AUTOR_BIOGRAFIA)", "autor.FOTO_PERFIL(AUTOR_FOTO_PERFIL)",
            "categoria.NOMBRE(CATEGORIA_NOMBRE)"
        ],
        [
            "articulo.FECHA_PUBLICACION[>=]" => $fecha_hace_dos_semanas,
            "articulo.STATUS" => 1,
            "ORDER" => ["articulo.VISTAS" => "DESC"],
            "LIMIT" => 5
        ]
    );

    $host = $_SERVER['HTTP_HOST'];
    $base_url_articulo = '';
    $base_url_perfil = '';

    if ($host === 'blogui.com') {
        $base_url_articulo = 'https://blogui.com/articulo';
        $base_url_perfil = 'https://blogui.com/demo/clevercloud/repo/public';
    } else {
        $script_path = $_SERVER['SCRIPT_NAME'];
        $clevercloud_pos = strpos($script_path, '/clevercloud/');
        
        if ($clevercloud_pos !== false) {
            $dynamic_path = substr($script_path, 0, $clevercloud_pos);
            $base_url_articulo = "https://dev.clevertechnology.com.mx{$dynamic_path}/clevercloud/sitio/publish/blogui.com.mx/articulo";
        } else {
            $base_url_articulo = 'https://dev.clevertechnology.com.mx/dev/default/clevercloud/sitio/publish/blogui.com.mx/articulo';
        }

        $base_url_perfil = 'https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public';
    }

    foreach ($articulos_mas_vistos as &$articulo) {
        $articulo['LINK_ARTICULO'] = "{$base_url_articulo}?id=" . $articulo['ID'] . "&edit=false";

        $contenido_html = $articulo['CONTENIDO'];
        $primer_parrafo = 'N/A'; 
        if (preg_match('/<p[^>]*>(.*?)<\/p>/is', $contenido_html, $matches)) {

            $primer_parrafo = trim(strip_tags($matches[1]));
        } else {

            $texto_plano = trim(strip_tags($contenido_html));
            if (!empty($texto_plano)) {
                $primer_parrafo = mb_substr($texto_plano, 0, 200) . '...';
            }
        }
        $articulo['PRIMER_PARRAFO'] = $primer_parrafo;
        $nombre_foto = $articulo['AUTOR_FOTO_PERFIL'];
        if (!empty($nombre_foto)) {
            $articulo['LINK_FOTO_PERFIL'] = "{$base_url_perfil}/" . $nombre_foto;
        } else {
            $articulo['LINK_FOTO_PERFIL'] = "{$base_url_perfil}/default-user.png";
        }
    }
    unset($articulo);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="bloguis_mas_vistos_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');

    fputcsv($output, [
        'Titulo', 'Link al Articulo', 'Descripcion', 'Primer Parrafo', 'Categoria',
        'Fecha de Publicacion', 'Vistas (Lecturas)', 'Likes', 'Comentarios', 'Tiempo de Lectura (min)',
        'Nombre del Autor', 'Usuario del Autor', 'Biografia del Autor', 'Link Foto de Perfil'
    ]);

    foreach ($articulos_mas_vistos as $articulo) {
        fputcsv($output, [
            $articulo['TITULO'], $articulo['LINK_ARTICULO'], $articulo['DESCRIPCION'],
            $articulo['PRIMER_PARRAFO'], $articulo['CATEGORIA_NOMBRE'] ?? 'Sin Categoria',
            $articulo['FECHA_PUBLICACION'], $articulo['VISTAS'], $articulo['LIKES'],
            $articulo['COMENTARIOS'], $articulo['TIEMPO_LECTURA'], $articulo['AUTOR_NOMBRE'],
            $articulo['AUTOR_USUARIO'], $articulo['AUTOR_BIOGRAFIA'], $articulo['LINK_FOTO_PERFIL']
        ]);
    }

    fclose($output);
    exit;

}, $entidad."exportar_bloguis_mas_vistos");

//=========== CREAR NUEVA ACTUALIZACIÓN  =============
$router->map('POST', "$entidad/actualizaciones/crear", function() {
    global $database;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    $titulo = $data["TITULO"] ?? null;
    $descripcion = $data["DESCRIPCION"] ?? null;
    $videoUrl = $data["VIDEO_URL"] ?? null;
    $fechaLiberacion = $data["FECHA_LIBERACION"] ?? null;
    $version = $data["VERSION"] ?? null; 
    $tipos = $data["TIPOS"] ?? null;
    $tipoContenido = $data["TIPO_CONTENIDO"] ?? "epica";
    $mostrarModal = $data["MOSTRAR_MODAL"] ?? 0;

    if (!$titulo || !$descripcion || !$fechaLiberacion || !$version) {
        $response = ["response" => "error", "message" => "Los campos 'titulo', 'descripcion', 'fechaLiberacion', 'version' y 'mostrarModal' son obligatorios."];
        http_response_code(400);
        print_r(json_encode($response));
        die();
    }

    // Validación de formato de versión
    $versionRegex = '/^v\d+\.\d+\.\d+\.\d+$/';
    if (!preg_match($versionRegex, $version)) {
        $response = ["response" => "error", "message" => "El formato de la versión debe ser v0.0.0.0 (ej: v1.2.3.4)"];
        http_response_code(400);
        print_r(json_encode($response));
        die();
    }

    $database->insert("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES", [
        "TITULO" => $titulo,
        "DESCRIPCION" => $descripcion,
        "VIDEO_URL" => $videoUrl,
        "FECHA_LIBERACION" => $fechaLiberacion,
        "VERSION" => $version,
        "TIPOS" => $tipos,
        "TIPO_CONTENIDO" => $tipoContenido,
        "MOSTRAR_MODAL" => $mostrarModal,
        "ARCHIVADO" => 0
    ]);

    if ($database->id()) {
        $tipoMensaje = $tipoContenido === "anuncio" ? "Anuncio" : "Épica";
        $response = ["response" => "success", "message" => "{$tipoMensaje} creado exitosamente.", "data" => ["id_generado" => $database->id()]];
        http_response_code(201);
    } else {
        $response = ["response" => "error", "message" => "Ocurrió un error al guardar la {$tipoContenido}."];
        http_response_code(500);
    }

    print_r(json_encode($response));
    die();
}, $entidad."_actualizaciones_crear_POST");

//=========== OBTENER TODAS LAS ACTUALIZACIONES =============
$router->map('GET', "$entidad/actualizaciones/todas", function() {
    global $database;

    $epicas = $database->select("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES",
        [
            "ID",
            "TITULO",
            "VERSION", 
            "DESCRIPCION",
            "VIDEO_URL",
            "FECHA_LIBERACION",
            "ARCHIVADO",
            "TIPO_CONTENIDO",
            "TIPOS",
            "MOSTRAR_MODAL"
        ],
        [
            "ORDER" => ["ID" => "DESC"]
        ]
    );

    if ($epicas !== false) {
        $response = [
            "response" => "success",
            "message" => "Épicas obtenidas correctamente.",
            "data" => $epicas
        ];
        http_response_code(200);
    } else {
        $response = [
            "response" => "error",
            "message" => "Ocurrió un error al consultar la base de datos."
        ];
        http_response_code(500);
    }

    print_r(json_encode($response));
    die();
}, $entidad."_actualizaciones_todas_GET");

//=========== ACTUALIZAR UNA ACTUALIZACIÓN (ÉPICA O ANUNCIO) POR ID =============
$router->map('PUT', "$entidad/actualizaciones/actualizar", function() {
    global $database;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    $id = $data["ID"] ?? null;
    $titulo = $data["TITULO"] ?? null;
    $descripcion = $data["DESCRIPCION"] ?? null;
    $fechaLiberacion = $data["FECHA_LIBERACION"] ?? null;
    $videoUrl = $data["VIDEO_URL"] ?? null;
    $version = $data["VERSION"] ?? null;
    $tipos = $data["TIPOS"] ?? null;
    $tipoContenido = $data["TIPO_CONTENIDO"] ?? "epica";
    $mostrarModal = $data["MOSTRAR_MODAL"] ?? 1;

    if (!$id || !$titulo || !$descripcion || !$fechaLiberacion || !$version) {
        $response = ["response" => "error", "message" => "El ID y todos los campos principales (incluida la versión) son obligatorios."];
        http_response_code(400);
        print_r(json_encode($response));
        die();
    }

    // Validación de formato de versión
    $versionRegex = '/^v\d+\.\d+\.\d+\.\d+$/';
    if (!preg_match($versionRegex, $version)) {
        $response = ["response" => "error", "message" => "El formato de la versión debe ser v0.0.0.0 (ej: v1.2.3.4)"];
        http_response_code(400);
        print_r(json_encode($response));
        die();
    }

    $updateData = [
        "TITULO" => $titulo,
        "DESCRIPCION" => $descripcion,
        "FECHA_LIBERACION" => $fechaLiberacion,
        "VIDEO_URL" => $videoUrl,
        "VERSION" => $version,
        "TIPO_CONTENIDO" => $tipoContenido,
        "MOSTRAR_MODAL" => $mostrarModal
    ];

    if ($tipos !== null) {
        $updateData["TIPOS"] = $tipos;
    }

    $resultado = $database->update("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES", $updateData, ["ID" => $id]);

    if ($resultado->rowCount() > 0) {
        $tipoMensaje = $tipoContenido === "anuncio" ? "Anuncio" : "Épica";
        $response = ["response" => "success", "message" => "{$tipoMensaje} actualizado correctamente."];
        http_response_code(200);
    } else {
        $response = ["response" => "error", "message" => "No se pudo actualizar o no hubo cambios que guardar."];
        http_response_code(404);
    }

    print_r(json_encode($response));
    die();
}, $entidad."_actualizaciones_actualizar_PUT");

//=========== ARCHIVAR/RESTAURAR UNA ACTUALIZACIÓN (ÉPICA) =============

$router->map('PUT', "$entidad/actualizaciones/archivar", function() {
    global $database;

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    $id = $data["ID"] ?? null;
    $archivado = $data["ARCHIVADO"];

    if (!$id || is_null($archivado)) {
        $response = ["response" => "error", "message" => "Se requiere el ID y el estado de 'ARCHIVADO'."];
        http_response_code(400);
        print_r(json_encode($response));
        die();
    }

    $resultado = $database->update("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES", ["ARCHIVADO" => $archivado], ["ID" => $id]);

    if ($resultado->rowCount() > 0) {
        $response = ["response" => "success", "message" => "El estado de la épica ha sido actualizado."];
        http_response_code(200);
    } else {
        $response = ["response" => "error", "message" => "No se pudo actualizar el estado de la épica."];
        http_response_code(404);
    }

    print_r(json_encode($response));
    die();
}, $entidad."_actualizaciones_archivar_PUT");

//=========== OBTENER ÚLTIMA VERSIÓN (PARA SUGERENCIA EN EL MODAL) =============

$router->map('GET', "$entidad/actualizaciones/ultima-version", function() {
    global $database;

     $data = $database->select("TBL_CUSTOM_BLOGUI_ACTUALIZACIONES", "VERSION", [
       "ORDER" => ["ID" => "DESC"],
       "LIMIT" => 1
     ]);

    $ultimaVersion = $data ? $data[0] : null;
    $siguienteVersion = "v0.0.0.1";

    if ($ultimaVersion) {
       $numeros = substr($ultimaVersion, 1);        
       $partes = explode('.', $numeros);     
    if (count($partes) === 4) {
        $partes[3]++;                            
        $siguienteVersion = "v" . implode('.', $partes);
    }
    }

    $response = [
        "response" => "success",
        "data" => [
            "siguiente_version" => $siguienteVersion
        ]
    ];

    print_r(json_encode($response));
    die();
}, $entidad."_ultima_version");

// ================REPORTES GENERALES (COMENTARIOS, ARTICULOS, USUARIOS)=================
$router->map('GET', "$entidad/reportes-abiertos", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    try {
        // Parámetros de paginación y filtros
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;
        if ($limit <= 0) { $limit = 100; }
        if ($limit > 1000) { $limit = 1000; }

        // Captura de filtros desde la URL
        $filtro_tipo_reporte = isset($_GET['filtro_tipo_reporte']) ? $_GET['filtro_tipo_reporte'] : null;
        $filtro_fecha_desde = isset($_GET['filtro_fecha_desde']) ? $_GET['filtro_fecha_desde'] : null;
        $filtro_fecha_hasta = isset($_GET['filtro_fecha_hasta']) ? $_GET['filtro_fecha_hasta'] : null;
        
        // Debug: mostrar qué parámetros se están recibiendo
        error_log("DEBUG REPORTES - Parámetros recibidos:");
        error_log("filtro_tipo_reporte: " . ($filtro_tipo_reporte ?: 'vacío'));
        error_log("filtro_fecha_desde: " . ($filtro_fecha_desde ?: 'vacío'));
        error_log("filtro_fecha_hasta: " . ($filtro_fecha_hasta ?: 'vacío'));
        error_log("INSTANCIA: " . ($INSTANCIA ?: 'no definida'));
        
        $bindings = [];
        $data = [];

        // Mapeo de motivos de reporte
        $motivosMap = [
            'spam' => 'Spam',
            'inappropriate' => 'Contenido inapropiado',
            'harassment' => 'Acoso',
            'hate' => 'Discurso de odio',
            'violence' => 'Contenido violento o repugnante',
            'self-harm' => 'Suicidio, autolesiones o trastornos alimentarios',
            'sexual' => 'Contenido sexual',
            'dangerous' => 'Contenido peligroso',
            'misinformation' => 'Desinformación',
            'impersonation' => 'Suplantación de identidad',
            'other' => 'Otro'
        ];

        // Usar UNION ALL como en la consulta que funciona
        $bindings = [];
        $sql = "
            SELECT
                'Comentario' AS tipo_consulta,
                MIN(r.ID) AS id_reporte,
                r.ID_COMENTARIO AS id_reportado,
                GROUP_CONCAT(DISTINCT r.MOTIVO) AS motivos_reporte,
                MAX(r.FECHA_CREACION) AS fecha_reporte,
                r.TIPO_REPORTE AS tipo_reporte,
                COALESCE(c.CONTENIDO, 'Comentario no encontrado') AS contenido_reportado,
                COALESCE(CONCAT('@', u_reportado.USUARIO), 'Usuario no encontrado') AS usuario_reportado,
                COALESCE(CONCAT('@', u_reportante.USUARIO), 'Usuario no encontrado') AS usuario_reportante,
                COALESCE(a.TITULO, 'Artículo no encontrado') AS titulo_articulo,
                c.ID_ARTICULO AS id_articulo_rel,
                COUNT(*) AS cantidad_reportes
            FROM TBL_CUSTOM_BLOGUI_REPORTES r
            LEFT JOIN TBL_CUSTOM_BLOGUI_COMENTARIO c ON c.ID = r.ID_COMENTARIO
            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u_reportado ON u_reportado.ID = r.ID_USUARIO_REPORTADO
            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u_reportante ON u_reportante.ID = r.ID_USUARIO_REPORTA
            LEFT JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON a.ID = c.ID_ARTICULO
            WHERE r.STATUS = 'open'
                AND r.ARCHIVADO = 0
                AND r.TIPO_REPORTE = 'comentario'
                AND r.ID_COMENTARIO IS NOT NULL
        ";

        if (isset($INSTANCIA)) {
            $sql .= " AND r.ID_INSTANCIA = :instancia";
            $bindings[':instancia'] = (int)$INSTANCIA;
        } else {
            // Si no hay instancia definida, usar 135 como fallback
            $sql .= " AND r.ID_INSTANCIA = 135";
        }

        if ($filtro_tipo_reporte && $filtro_tipo_reporte !== 'comentario') {
            $sql .= " AND 1=0"; // No mostrar comentarios si no es el tipo seleccionado
        }

        if ($filtro_fecha_desde) {
            $sql .= " AND r.FECHA_CREACION >= :fecha_desde";
            $bindings[':fecha_desde'] = $filtro_fecha_desde;
        }
        if ($filtro_fecha_hasta) {
            $sql .= " AND r.FECHA_CREACION <= :fecha_hasta";
            $bindings[':fecha_hasta'] = $filtro_fecha_hasta . ' 23:59:59';
        }

        $sql .= "
            GROUP BY r.ID_COMENTARIO, r.TIPO_REPORTE, c.CONTENIDO, u_reportado.USUARIO, u_reportante.USUARIO, a.TITULO, c.ID_ARTICULO
            UNION ALL

            SELECT
                'Articulo' AS tipo_consulta,
                MIN(r.ID) AS id_reporte,
                r.ID_ARTICULO AS id_reportado,
                GROUP_CONCAT(DISTINCT r.MOTIVO) AS motivos_reporte,
                MAX(r.FECHA_CREACION) AS fecha_reporte,
                r.TIPO_REPORTE AS tipo_reporte,
                COALESCE(a.TITULO, 'Artículo no encontrado') AS contenido_reportado,
                COALESCE(CONCAT('@', u_reportado.USUARIO), 'Usuario no encontrado') AS usuario_reportado,
                COALESCE(CONCAT('@', u_reportante.USUARIO), 'Usuario no encontrado') AS usuario_reportante,
                COALESCE(a.TITULO, 'Artículo no encontrado') AS titulo_articulo,
                r.ID_ARTICULO AS id_articulo_rel,
                COUNT(*) AS cantidad_reportes
            FROM TBL_CUSTOM_BLOGUI_REPORTES r
            LEFT JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON a.ID = r.ID_ARTICULO
            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u_reportado ON u_reportado.ID = a.AUTHOR
            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u_reportante ON u_reportante.ID = r.ID_USUARIO_REPORTA
            WHERE r.STATUS = 'open'
                AND r.ARCHIVADO = 0
                AND r.TIPO_REPORTE = 'articulo'
                AND r.ID_ARTICULO IS NOT NULL
        ";

        if (isset($INSTANCIA)) {
            $sql .= " AND r.ID_INSTANCIA = :instancia2";
            $bindings[':instancia2'] = (int)$INSTANCIA;
        } else {
            $sql .= " AND r.ID_INSTANCIA = 135";
        }

        if ($filtro_tipo_reporte && $filtro_tipo_reporte !== 'articulo') {
            $sql .= " AND 1=0";
        }

        if ($filtro_fecha_desde) {
            $sql .= " AND r.FECHA_CREACION >= :fecha_desde2";
            $bindings[':fecha_desde2'] = $filtro_fecha_desde;
        }
        if ($filtro_fecha_hasta) {
            $sql .= " AND r.FECHA_CREACION <= :fecha_hasta2";
            $bindings[':fecha_hasta2'] = $filtro_fecha_hasta . ' 23:59:59';
        }

        $sql .= "
            GROUP BY r.ID_ARTICULO, r.TIPO_REPORTE, a.TITULO, u_reportado.USUARIO, u_reportante.USUARIO
            UNION ALL

            SELECT
                'Usuario' AS tipo_consulta,
                MIN(r.ID) AS id_reporte,
                r.ID_USUARIO_REPORTADO AS id_reportado,
                GROUP_CONCAT(DISTINCT r.MOTIVO) AS motivos_reporte,
                MAX(r.FECHA_CREACION) AS fecha_reporte,
                r.TIPO_REPORTE AS tipo_reporte,
                COALESCE(CONCAT('@', u_reportado.USUARIO), 'Usuario no encontrado') AS contenido_reportado,
                COALESCE(CONCAT('@', u_reportado.USUARIO), 'Usuario no encontrado') AS usuario_reportado,
                COALESCE(CONCAT('@', u_reportante.USUARIO), 'Usuario no encontrado') AS usuario_reportante,
                '' AS titulo_articulo,
                NULL AS id_articulo_rel,
                COUNT(*) AS cantidad_reportes
            FROM TBL_CUSTOM_BLOGUI_REPORTES r
            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u_reportado ON u_reportado.ID = r.ID_USUARIO_REPORTADO
            LEFT JOIN TBL_CUSTOM_BLOGUI_USUARIOS u_reportante ON u_reportante.ID = r.ID_USUARIO_REPORTA
            WHERE r.STATUS = 'open'
                AND r.ARCHIVADO = 0
                AND r.TIPO_REPORTE = 'usuario'
                AND r.ID_USUARIO_REPORTADO IS NOT NULL
        ";

        if (isset($INSTANCIA)) {
            $sql .= " AND r.ID_INSTANCIA = :instancia3";
            $bindings[':instancia3'] = (int)$INSTANCIA;
        } else {
            $sql .= " AND r.ID_INSTANCIA = 135";
        }

        if ($filtro_tipo_reporte && $filtro_tipo_reporte !== 'usuario') {
            $sql .= " AND 1=0";
        }

        if ($filtro_fecha_desde) {
            $sql .= " AND r.FECHA_CREACION >= :fecha_desde3";
            $bindings[':fecha_desde3'] = $filtro_fecha_desde;
        }
        if ($filtro_fecha_hasta) {
            $sql .= " AND r.FECHA_CREACION <= :fecha_hasta3";
            $bindings[':fecha_hasta3'] = $filtro_fecha_hasta . ' 23:59:59';
        }

        $sql .= " GROUP BY r.ID_USUARIO_REPORTADO, r.TIPO_REPORTE, u_reportado.USUARIO, u_reportante.USUARIO ORDER BY fecha_reporte DESC LIMIT :lim";
        $bindings[':lim'] = (int)$limit;
        
        // Debug: mostrar la consulta SQL completa
        error_log("DEBUG REPORTES - SQL: " . $sql);
        error_log("DEBUG REPORTES - Bindings: " . json_encode($bindings));

        $stmt = $database->pdo->prepare($sql);
        foreach ($bindings as $key => &$val) {
            $stmt->bindParam($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        
        // Debug: mostrar resultados de la consulta
        error_log("DEBUG REPORTES - Filas encontradas: " . count($rows));
        error_log("DEBUG REPORTES - Primera fila: " . json_encode($rows[0] ?? 'ninguna'));

        // Obtener URL base del sitio
        $sitio_url = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "SitioBlogui"]);
        if (!$sitio_url) { $sitio_url = "https://blogui.com"; }

        foreach ($rows as $r) {
            $motivoEtiquetas = '';
            if (!empty($r['motivos_reporte'])) {
                $motivos = array_filter(array_map('trim', explode(',', $r['motivos_reporte'])));
                $motivosMapeados = array_map(function($m) use ($motivosMap) { return $motivosMap[$m] ?? $m; }, $motivos);
                $motivoEtiquetas = implode(', ', array_unique($motivosMapeados));
            }

            $path = '';
            if ($r['tipo_consulta'] === 'Comentario') {
                $path = '/articulo?id='.(int)($r['id_articulo_rel'] ?? 0).'#comentario-'.(int)($r['id_reportado'] ?? 0);
            } elseif ($r['tipo_consulta'] === 'Articulo') {
                $path = '/articulo?id='.(int)($r['id_reportado'] ?? 0);
            } else {
                $path = '/perfil?id='.(int)($r['id_reportado'] ?? 0);
            }

            $data[] = [
                "id_reporte" => (int)($r['id_reporte'] ?? 0),
                "id_reportado" => (int)($r['id_reportado'] ?? 0),
                "tipo_reporte" => $r['tipo_consulta'],
                "motivo_reporte" => $motivoEtiquetas,
                "fecha_reporte" => $r['fecha_reporte'] ?? '',
                "contenido_reportado" => $r['contenido_reportado'] ?? '',
                "usuario_reportado" => $r['usuario_reportado'] ?? '',
                "usuario_reportante" => $r['usuario_reportante'] ?? '',
                "titulo_articulo" => $r['titulo_articulo'] ?? '',
                "cantidad_reportes" => (int)($r['cantidad_reportes'] ?? 1),
                "url_contenido" => $sitio_url . $path
            ];
        }

        // Ordenar todos los datos por fecha
        usort($data, function($a, $b) {
            return strtotime($b['fecha_reporte']) - strtotime($a['fecha_reporte']);
        });

        echo json_encode([
            "response" => "success",
            "message"  => count($data) ? "OK" : "No se encontraron reportes con los filtros aplicados.",
            "data"     => $data
        ], JSON_UNESCAPED_UNICODE);
        return;

    } catch (Throwable $e) {
        // Error controlado
        echo json_encode([
            "response" => "error",
            "message"  => "Error al consultar reportes de comentarios: " . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
        return;
    }
}, $entidad . "_comentario_reportes_abiertos");

// ================== RESOLVER REPORTE GENERAL (COMENTARIOS, ARTICULOS, USUARIOS) ===========================
$router->map('POST', "$entidad/resolver-reporte", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    // Leer JSON
    $raw  = file_get_contents("php://input");
    $body = json_decode($raw, true) ?: [];

    $idReportado = isset($body['id_reportado']) ? (int)$body['id_reportado'] : 0;
    $tipoReporte = isset($body['tipo_reporte']) ? trim((string)$body['tipo_reporte']) : '';
    $accion      = isset($body['accion']) ? trim((string)$body['accion']) : '';
    $confirmacion = $body['confirmacion'] ?? null;

    // Validaciones
    if ($idReportado <= 0) {
        echo json_encode(["response"=>"error","message"=>"Parámetro inválido: id_reportado debe ser un entero > 0"]);
        return;
    }
    if (!in_array($tipoReporte, ['comentario', 'articulo', 'usuario'])) {
        echo json_encode(["response"=>"error","message"=>"Parámetro inválido: tipo_reporte debe ser 'comentario', 'articulo' o 'usuario'"]);
        return;
    }
    if ($accion !== 'mantener' && $accion !== 'eliminar') {
        echo json_encode(["response"=>"error","message"=>"Parámetro inválido: accion debe ser 'mantener' o 'eliminar'"]);
        return;
    }
    if ($accion === 'eliminar' && $confirmacion !== true) {
        echo json_encode(["response"=>"error","message"=>"Se requiere confirmación explícita (confirmacion=true) para eliminar el contenido."]);
        return;
    }

    // Transacción
    $result = $database->action(function(\Medoo\Medoo $db) use ($idReportado, $tipoReporte, $accion, $INSTANCIA) {
        global $mailjet, $mailjet_resources;

        $sendDeletionEmail = function(int $toUserId, string $tipo, ?int $reportId = null, string $contenidoEliminado = '', string $motivoTexto = '') use ($db, $INSTANCIA, $mailjet, $mailjet_resources) {
            if ($toUserId <= 0) { return; }

            $user = $db->get('TBL_CUSTOM_BLOGUI_USUARIOS', ['NOMBRE','USUARIO','EMAIL','FOTO_PERFIL'], ['ID' => $toUserId]);
            if (!$user || empty($user['EMAIL'])) { return; }

            $sitio_url = $db->get('TBL_SUPERADMIN_INSTANCIA_CONFIG', 'VALUE', ['ID_INSTANCIA' => $INSTANCIA, 'KEY' => 'SitioBlogui']);
            if (!$sitio_url) { $sitio_url = 'https://blogui.com'; }
            $link = $sitio_url . '/apelar?';
            if ($reportId) { $link .= '&id_reporte='.(int)$reportId; }

            // Subject y variables por tipo
            $tipoEliminado = 'Contenido';
            if ($tipo === 'usuario') { $tipoEliminado = 'Usuario '; }
            else if ($tipo === 'comentario') { $tipoEliminado = 'Comentario '; }
            else if ($tipo === 'articulo') { $tipoEliminado = 'Blogui '; }

            if ($tipo === 'usuario') {
                $subject = 'Tu cuenta ha sido suspendida';
                $mensaje = 'Tu cuenta ha sido suspendida';
            } else if ($tipo === 'comentario') {
                $subject = 'Tu comentario fue eliminado';
                $mensaje = 'Tu comentario fue eliminado';
            } else {
                $subject = 'Tu artículo fue eliminado';
                $mensaje = 'Tu artículo fue eliminado';
            }

            // Construir URL absoluta usando reposerver (del JS) y normalizar rutas locales
            $img = $user['FOTO_PERFIL'] ?? '';
            if ($img && !(strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0))
            {
                global $global_repopath;
                $baseRepo = $global_repopath ?? null;
                if (!$baseRepo || !(strpos($baseRepo, 'http://') === 0 || strpos($baseRepo, 'https://') === 0))
                {
                    // Detectar entorno a partir del SitioBlogui y fijar repos por entorno
                    $host = strtolower($sitio_url);
                    if (strpos($host, 'dev.clevertechnology.com.mx') !== false || strpos($host, '/dev/') !== false)
                    {
                        $baseRepo = 'https://dev.clevertechnology.com.mx/demo/clevercloud/repo';
                    }
                    else
                    {
                        // prod/demo por defecto
                        $baseRepo = 'https://demo.clevercloudapp.com/repo';
                    }
                }
                if (!$baseRepo)
                {
                    $baseRepo = $sitio_url; // fallback
                }
                $baseRepo = rtrim($baseRepo, '/');
                // Normalizar separadores y extraer la parte a partir de /public/ si viene ruta del filesystem
                $raw = str_replace('\\', '/', $img);
                $publicPos = strpos($raw, '/public/');
                if ($publicPos !== false)
                {
                    $path = substr($raw, $publicPos + 8); // después de '/public/'
                }
                else
                {
                    // Si no contiene /public/, usar solo el nombre de archivo
                    $path = basename($raw);
                }
                $img = $baseRepo.'/public/'.$path;
            }

            $body = [
                'Messages' => [[
                    'From' => [ 'Email' => 'noresponder@blogui.com', 'Name' => 'Blogui' ],
                    'To' => [[ 'Email' => $user['EMAIL'] ]],
                    'TemplateID' => 7293693,
                    'TemplateLanguage' => true,
                    'Subject' => $subject,
                    'Variables' => [
                        'imagen_circular' => $img,
                        'usuario_receptor' => isset($user['USUARIO']) && $user['USUARIO'] !== '' ? '@'.$user['USUARIO'] : '',
                        'mensaje' => $mensaje,
                        'tipo_eliminado' => $tipoEliminado,
                        'contenido_eliminado' => $contenidoEliminado,
                        'motivo_eliminacion' => $motivoTexto,
                        'link' => $link
                    ]
                ]]
            ];

            try { $mailjet->post($mailjet_resources::$Email, ['body' => $body]); } catch (\Throwable $e) { /* ignore */ }
        };

        // Construir condiciones base para reportes
        $repWhereBase = [];
        if (isset($INSTANCIA)) $repWhereBase['ID_INSTANCIA'] = $INSTANCIA;

        if ($tipoReporte === 'comentario') {
            $repWhereBase['ID_COMENTARIO'] = $idReportado;
            $repWhereBase['TIPO_REPORTE'] = 'comentario';
        } elseif ($tipoReporte === 'articulo') {
            $repWhereBase['ID_ARTICULO'] = $idReportado;
            $repWhereBase['TIPO_REPORTE'] = 'articulo';
        } elseif ($tipoReporte === 'usuario') {
            $repWhereBase['ID_USUARIO_REPORTADO'] = $idReportado;
            $repWhereBase['TIPO_REPORTE'] = 'usuario';
        }

        if ($accion === 'mantener') {
            $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [
                'STATUS'            => 'close',
                'ARCHIVADO'         => 1
            ], $repWhereBase);
            return ['ok'=>true, 'msg'=>"¡Reporte resuelto correctamente! El {$tipoReporte} se mantiene."];
        }

        // ---- ELIMINAR (soft-delete) ----
        $motivosMap = [
            'spam' => 'Spam',
            'inappropriate' => 'Contenido inapropiado',
            'harassment' => 'Acoso',
            'hate' => 'Discurso de odio',
            'violence' => 'Contenido violento o repugnante',
            'self-harm' => 'Suicidio, autolesiones o trastornos alimentarios',
            'sexual' => 'Contenido sexual',
            'dangerous' => 'Contenido peligroso',
            'misinformation' => 'Desinformación',
            'impersonation' => 'Suplantación de identidad',
            'other' => 'Otro'
        ];
        $motivoTexto = '';
        if ($tipoReporte === 'comentario') {
            $rowsMot = $db->select('TBL_CUSTOM_BLOGUI_REPORTES', ['MOTIVO'], ['ID_COMENTARIO' => $idReportado]);
            $motivos = array_unique(array_map(function($r){ return $r['MOTIVO']; }, $rowsMot ?: []));
            $motivoTexto = implode(', ', array_map(function($m) use ($motivosMap){ return $motivosMap[$m] ?? $m; }, $motivos));
            $comentario = $db->get('TBL_CUSTOM_BLOGUI_COMENTARIO',
                ['ID','AUTHOR','ID_ARTICULO','THREAD','ARCHIVADO','CONTENIDO'],
                ['ID' => $idReportado, 'ARCHIVADO' => 0]
            );
            if (!$comentario) {
                return ['ok'=>false, 'msg'=>'Comentario no encontrado o ya archivado.'];
            }
            $idReporte = $db->get('TBL_CUSTOM_BLOGUI_REPORTES', 'ID', [ 'ID_COMENTARIO' => $idReportado, 'STATUS' => 'open', 'ORDER' => ['FECHA_CREACION' => 'DESC'] ]);

            $db->update('TBL_CUSTOM_BLOGUI_COMENTARIO', ['ARCHIVADO' => 1], ['ID' => $idReportado]);
            if ($db->error()[1] > 0) {
                return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al archivar el comentario.'];
            }

            // Actualizar contador de respuestas del comentario padre
            if (!is_null($comentario['THREAD'])) {
                $padre = $db->get('TBL_CUSTOM_BLOGUI_COMENTARIO',
                    ['TOTAL_RESPUESTAS'],
                    ['ID' => (int)$comentario['THREAD'], 'ARCHIVADO' => 0]
                );
                if ($padre && (int)$padre['TOTAL_RESPUESTAS'] > 0) {
                    $nuevoTotal = max(0, ((int)$padre['TOTAL_RESPUESTAS']) - 1);
                    $db->update('TBL_CUSTOM_BLOGUI_COMENTARIO',
                        ['TOTAL_RESPUESTAS' => $nuevoTotal],
                        ['ID' => (int)$comentario['THREAD']]
                    );
                }
            }

            // Archivar respuestas del comentario
            $db->update('TBL_CUSTOM_BLOGUI_COMENTARIO',
                ['ARCHIVADO' => 1],
                ['THREAD' => $idReportado, 'ARCHIVADO' => 0]
            );

            // Actualizar contador de comentarios del artículo
            $count = $db->count('TBL_CUSTOM_BLOGUI_COMENTARIO', '*',
                ['ID_ARTICULO' => (int)$comentario['ID_ARTICULO'], 'ARCHIVADO' => 0]
            );
            $db->update('TBL_CUSTOM_BLOGUI_ARTICULO',
                ['COMENTARIOS' => (int)$count],
                ['ID' => (int)$comentario['ID_ARTICULO']]
            );

            $sendDeletionEmail((int)$comentario['AUTHOR'], 'comentario', (int)$idReporte, (string)($comentario['CONTENIDO'] ?? ''), $motivoTexto);

        } elseif ($tipoReporte === 'articulo') {
            $rowsMot = $db->select('TBL_CUSTOM_BLOGUI_REPORTES', ['MOTIVO'], ['ID_ARTICULO' => $idReportado]);
            $motivos = array_unique(array_map(function($r){ return $r['MOTIVO']; }, $rowsMot ?: []));
            $motivoTexto = implode(', ', array_map(function($m) use ($motivosMap){ return $motivosMap[$m] ?? $m; }, $motivos));
            $articulo = $db->get('TBL_CUSTOM_BLOGUI_ARTICULO',
                ['ID','AUTHOR','ARCHIVADO','TITULO'],
                ['ID' => $idReportado, 'ARCHIVADO' => 0]
            );
            if (!$articulo) {
                return ['ok'=>false, 'msg'=>'Artículo no encontrado o ya archivado.'];
            }
            $idReporte = $db->get('TBL_CUSTOM_BLOGUI_REPORTES', 'ID', [ 'ID_ARTICULO' => $idReportado, 'STATUS' => 'open', 'ORDER' => ['FECHA_CREACION' => 'DESC'] ]);

            $db->update('TBL_CUSTOM_BLOGUI_ARTICULO', ['ARCHIVADO' => 1], ['ID' => $idReportado]);
            if ($db->error()[1] > 0) {
                return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al archivar el artículo.'];
            }

            $sendDeletionEmail((int)$articulo['AUTHOR'], 'articulo', (int)$idReporte, (string)($articulo['TITULO'] ?? ''), $motivoTexto);

        } elseif ($tipoReporte === 'usuario') {
            $rowsMot = $db->select('TBL_CUSTOM_BLOGUI_REPORTES', ['MOTIVO'], ['ID_USUARIO_REPORTADO' => $idReportado]);
            $motivos = array_unique(array_map(function($r){ return $r['MOTIVO']; }, $rowsMot ?: []));
            $motivoTexto = implode(', ', array_map(function($m) use ($motivosMap){ return $motivosMap[$m] ?? $m; }, $motivos));
            $usuario = $db->get('TBL_CUSTOM_BLOGUI_USUARIOS',
                ['ID','ACTIVO','ARCHIVADO','USUARIO'],
                ['ID' => $idReportado, 'ARCHIVADO' => 0]
            );
            if (!$usuario) {
                return ['ok'=>false, 'msg'=>'Usuario no encontrado o ya archivado.'];
            }
            $idReporte = $db->get('TBL_CUSTOM_BLOGUI_REPORTES', 'ID', [ 'ID_USUARIO_REPORTADO' => $idReportado, 'STATUS' => 'open', 'ORDER' => ['FECHA_CREACION' => 'DESC'] ]);

            $db->update('TBL_CUSTOM_BLOGUI_USUARIOS', ['ACTIVO' => 0, 'ARCHIVADO' => 1], ['ID' => $idReportado]);
            if ($db->error()[1] > 0) {
                return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al desactivar el usuario.'];
            }

            $sendDeletionEmail((int)$usuario['ID'], 'usuario', (int)$idReporte, '@'.(string)($usuario['USUARIO'] ?? 'usuario'), $motivoTexto);
        }

        // Cerrar todos los reportes relacionados
        $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [
            'STATUS'            => 'close',
            'ARCHIVADO'         => 1
        ], $repWhereBase);

        return ['ok'=>true, 'msg'=>"¡{$tipoReporte} eliminado y reportes cerrados correctamente!"];
    }, true);

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $message = is_array($result) ? ($result['msg'] ?? 'Error al resolver el/los reporte(s).') : 'Error al resolver el/los reporte(s).';
        echo json_encode(["response"=>"error","message"=>$message], JSON_UNESCAPED_UNICODE);
        return;
    }

    echo json_encode(["response"=>"success","message"=>$result['msg']], JSON_UNESCAPED_UNICODE);
}, $entidad . "_resolver_reporte_general");

// ================== ENDPOINT PARA APELACIONES ===========================
$router->map('GET', "$entidad/comentario/apelaciones", function () {
    global $database, $INSTANCIA;
    header('Content-Type: application/json; charset=utf-8');

    try {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;
        if ($limit <= 0) { $limit = 100; }
        if ($limit > 1000) { $limit = 1000; }
        
        $bindings = [];
        $filtro_tipo_reporte = isset($_GET['filtro_tipo_reporte']) ? $_GET['filtro_tipo_reporte'] : null;
        $filtro_fecha_desde = isset($_GET['filtro_fecha_desde']) ? $_GET['filtro_fecha_desde'] : null;
        $filtro_fecha_hasta = isset($_GET['filtro_fecha_hasta']) ? $_GET['filtro_fecha_hasta'] : null;

        $sql = "
            SELECT
                ap.ID                   AS id_apelacion,
                ap.TEXTO_APELACION      AS texto_apelacion,
                ap.FECHA_CREACION       AS fecha_apelacion,
                r.TIPO_REPORTE          AS tipo_reporte,
                -- Identificadores por tipo
                r.ID_COMENTARIO         AS id_comentario,
                r.ID_ARTICULO           AS id_articulo,
                r.ID_USUARIO_REPORTADO  AS id_usuario,
                -- Contenido / Usuario / Artículo
                CASE 
                    WHEN r.TIPO_REPORTE = 'comentario' THEN COALESCE(c.CONTENIDO, 'Comentario no encontrado')
                    WHEN r.TIPO_REPORTE = 'articulo'   THEN COALESCE(art.TITULO, 'Artículo no encontrado')
                    WHEN r.TIPO_REPORTE = 'usuario'    THEN COALESCE(CONCAT('@', u_reportado.USUARIO), 'Usuario no encontrado')
                    ELSE ''
                END AS contenido,
                -- Usuario mostrado (autor o usuario reportado)
                CASE 
                    WHEN r.TIPO_REPORTE = 'comentario' THEN COALESCE(CONCAT('@', u_autor.USUARIO), 'Usuario no encontrado')
                    WHEN r.TIPO_REPORTE = 'articulo'   THEN COALESCE(CONCAT('@', u_autor_art.USUARIO), 'Usuario no encontrado')
                    WHEN r.TIPO_REPORTE = 'usuario'    THEN COALESCE(CONCAT('@', u_reportado.USUARIO), 'Usuario no encontrado')
                    ELSE ''
                END AS usuario,
                COALESCE(art.TITULO, '') AS titulo_articulo,
                -- Número de reportes asociados al mismo contenido
                CASE 
                    WHEN r.TIPO_REPORTE = 'comentario' THEN (
                        SELECT COUNT(*) 
                        FROM TBL_CUSTOM_BLOGUI_REPORTES rc 
                        WHERE rc.ID_COMENTARIO = r.ID_COMENTARIO 
                          AND rc.ID_INSTANCIA = ap.ID_INSTANCIA
                    )
                    WHEN r.TIPO_REPORTE = 'articulo' THEN (
                        SELECT COUNT(*) 
                        FROM TBL_CUSTOM_BLOGUI_REPORTES rc 
                        WHERE rc.ID_ARTICULO = r.ID_ARTICULO 
                          AND rc.ID_INSTANCIA = ap.ID_INSTANCIA
                    )
                    WHEN r.TIPO_REPORTE = 'usuario' THEN (
                        SELECT COUNT(*) 
                        FROM TBL_CUSTOM_BLOGUI_REPORTES rc 
                        WHERE rc.ID_USUARIO_REPORTADO = r.ID_USUARIO_REPORTADO 
                          AND rc.ID_INSTANCIA = ap.ID_INSTANCIA
                    )
                    ELSE 0
                END AS cantidad_reportes
            FROM
                TBL_CUSTOM_BLOGUI_APELACIONES ap
            JOIN
                TBL_CUSTOM_BLOGUI_REPORTES r ON ap.ID_REPORTE = r.ID
            LEFT JOIN
                TBL_CUSTOM_BLOGUI_COMENTARIO c ON r.ID_COMENTARIO = c.ID
            LEFT JOIN
                TBL_CUSTOM_BLOGUI_USUARIOS u_autor ON c.AUTHOR = u_autor.ID
            LEFT JOIN
                TBL_CUSTOM_BLOGUI_ARTICULO art ON (CASE WHEN r.TIPO_REPORTE='comentario' THEN c.ID_ARTICULO ELSE r.ID_ARTICULO END) = art.ID
            LEFT JOIN
                TBL_CUSTOM_BLOGUI_USUARIOS u_autor_art ON art.AUTHOR = u_autor_art.ID
            LEFT JOIN
                TBL_CUSTOM_BLOGUI_USUARIOS u_reportado ON u_reportado.ID = r.ID_USUARIO_REPORTADO
            WHERE
                ap.STATUS = 'pendiente'
        ";

        if (isset($INSTANCIA)) {
            $sql .= " AND ap.ID_INSTANCIA = :instancia";
            $bindings[':instancia'] = (int)$INSTANCIA;
        }

        if ($filtro_tipo_reporte) {
            $sql .= " AND r.TIPO_REPORTE = :ftipo";
            $bindings[':ftipo'] = $filtro_tipo_reporte;
        }

        if ($filtro_fecha_desde) {
            $sql .= " AND ap.FECHA_CREACION >= :fdesde";
            $bindings[':fdesde'] = $filtro_fecha_desde;
        }
        if ($filtro_fecha_hasta) {
            $sql .= " AND ap.FECHA_CREACION <= :fhasta";
            $bindings[':fhasta'] = $filtro_fecha_hasta . ' 23:59:59';
        }

        $sql .= " ORDER BY ap.FECHA_CREACION DESC LIMIT :lim";
        $bindings[':lim'] = (int)$limit;

        $stmt = $database->pdo->prepare($sql);
        foreach ($bindings as $key => &$val) {
            $stmt->bindParam($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        $data = array_map(function ($r) {
            return [
                'id_apelacion'      => (int)($r['id_apelacion'] ?? 0),
                'texto_apelacion'   => $r['texto_apelacion'] ?? '',
                'fecha_apelacion'   => $r['fecha_apelacion'] ?? '',
                'tipo_reporte'      => $r['tipo_reporte'] ?? '',
                'id_comentario'     => (int)($r['id_comentario'] ?? 0),
                'id_articulo'       => (int)($r['id_articulo'] ?? 0),
                'id_usuario'        => (int)($r['id_usuario'] ?? 0),
                'contenido'         => $r['contenido'] ?? '',
                'usuario'           => $r['usuario'] ?? '',
                'titulo_articulo'   => $r['titulo_articulo'] ?? '',
                'cantidad_reportes' => (int)($r['cantidad_reportes'] ?? 0),
            ];
        }, $rows);
        
        echo json_encode(["response" => "success", "message"  => count($data) ? "OK" : "No hay apelaciones pendientes.", "data" => $data], JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {
        echo json_encode(["response" => "error", "message"  => "Error al consultar apelaciones: " . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    }
}, $entidad . "_comentario_apelaciones_pendientes");

// ================== RESOLVER APELACIÓN (USA SOLO COLUMNAS EXISTENTES) ===========================
$router->map('POST', "$entidad/comentario/resolver-apelacion", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json; charset=utf-8');

    $raw  = file_get_contents("php://input");
    $body = json_decode($raw, true) ?: [];

    // Intentar obtener datos del JSON primero, luego de POST
    $idApelacion = isset($body['id_apelacion']) ? (int)$body['id_apelacion'] : (isset($_POST['id_apelacion']) ? (int)$_POST['id_apelacion'] : 0);
    $decision    = isset($body['decision']) ? strtolower(trim((string)$body['decision'])) : (isset($_POST['decision']) ? strtolower(trim((string)$_POST['decision'])) : '');

    if ($idApelacion <= 0) {
        echo json_encode(["response"=>"error","message"=>"Parámetro inválido: id_apelacion debe ser un entero > 0"]);
        return;
    }
    if (!in_array($decision, ['restaurar','mantener'], true)) {
        echo json_encode(["response"=>"error","message"=>"Parámetro inválido: decision debe ser 'restaurar' o 'mantener'"]);
        return;
    }

    $result = $database->action(function(\Medoo\Medoo $db) use ($idApelacion, $decision, $INSTANCIA) {
        global $mailjet, $mailjet_resources;

        $sendAppealResultEmail = function(int $toUserId, string $estado, string $tipo, string $contenido) use ($db, $INSTANCIA, $mailjet, $mailjet_resources) {
            if ($toUserId <= 0) { 
                return; 
            }

            $user = $db->get('TBL_CUSTOM_BLOGUI_USUARIOS', ['NOMBRE','USUARIO','EMAIL','FOTO_PERFIL'], ['ID' => $toUserId]);
            
            if (!$user || empty($user['EMAIL'])) { 
                return; 
            }

            $sitio_url = $db->get('TBL_SUPERADMIN_INSTANCIA_CONFIG', 'VALUE', ['ID_INSTANCIA' => $INSTANCIA, 'KEY' => 'SitioBlogui']);
            if (!$sitio_url) { $sitio_url = 'https://blogui.com'; }
            $link = $sitio_url . '/inicio';

            $estadoApelacion = ($estado === 'aceptada') ? 'Aprobado' : 'Rechazado';
            
            if ($estado === 'aceptada') {
                $mensajeContenido = 'El contenido se restaurará';
            } else {
                $mensajeContenido = 'El contenido se mantendrá eliminado';
            }

            // Construir URL absoluta para imagen
            $img = $user['FOTO_PERFIL'] ?? '';
            if ($img && !(strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0))
            {
                global $global_repopath;
                $baseRepo = $global_repopath ?? null;
                if (!$baseRepo || !(strpos($baseRepo, 'http://') === 0 || strpos($baseRepo, 'https://') === 0))
                {
                    $host = strtolower($sitio_url);
                    if (strpos($host, 'dev.clevertechnology.com.mx') !== false || strpos($host, '/dev/') !== false)
                    {
                        $baseRepo = 'https://dev.clevertechnology.com.mx/demo/clevercloud/repo';
                    }
                    else
                    {
                        $baseRepo = 'https://demo.clevercloudapp.com/repo';
                    }
                }
                if (!$baseRepo)
                {
                    $baseRepo = $sitio_url;
                }
                $baseRepo = rtrim($baseRepo, '/');
                $raw = str_replace('\\', '/', $img);
                $publicPos = strpos($raw, '/public/');
                if ($publicPos !== false)
                {
                    $path = substr($raw, $publicPos + 8);
                }
                else
                {
                    $path = basename($raw);
                }
                $img = $baseRepo.'/public/'.$path;
            }

            $subject = ($estado === 'aceptada') ? 'Tu apelación ha sido aprobada' : 'Tu apelación ha sido rechazada';

            $body = [
                'Messages' => [[
                    'From' => [ 'Email' => 'noresponder@blogui.com', 'Name' => 'Blogui' ],
                    'To' => [[ 'Email' => $user['EMAIL'] ]],
                    'TemplateID' => 7341152,
                    'TemplateLanguage' => true,
                    'Subject' => $subject,
                    'Variables' => [
                        'imagen_circular' => $img,
                        'usuario_receptor' => isset($user['USUARIO']) && $user['USUARIO'] !== '' ? '@'.$user['USUARIO'] : '',
                        'estado_apelacion' => $estadoApelacion,
                        'mensaje_contenido' => $mensajeContenido,
                        'contenido' => $contenido
                    ]
                ]]
            ];

            try { 
                $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            } catch (\Throwable $e) { 
                // Ignorar errores de email
            }
        };

        $whereAp = ['ID' => $idApelacion];
        if (isset($INSTANCIA)) $whereAp['ID_INSTANCIA'] = $INSTANCIA;

        $ap = $db->get('TBL_CUSTOM_BLOGUI_APELACIONES', ['ID','ID_REPORTE','STATUS','USUARIO_CREACION'], $whereAp);
        
        if (!$ap) {
            return ['ok'=>false, 'msg'=>'La apelación no existe o no pertenece a la instancia.'];
        }
        if ($ap['STATUS'] !== 'pendiente') {
            return ['ok'=>false, 'msg'=>'La apelación ya fue resuelta anteriormente.'];
        }

        $rep = $db->get('TBL_CUSTOM_BLOGUI_REPORTES', [
            'ID','TIPO_REPORTE','ID_COMENTARIO','ID_ARTICULO','ID_USUARIO_REPORTADO','STATUS','ARCHIVADO'
        ], ['ID' => (int)$ap['ID_REPORTE']]);

        if (!$rep) return ['ok'=>false, 'msg'=>'No se encontró el reporte asociado a la apelación.'];

        $tipoRep = $rep['TIPO_REPORTE'];
        $idComentario = (int)($rep['ID_COMENTARIO'] ?? 0);
        $idArticulo   = (int)($rep['ID_ARTICULO'] ?? 0);
        $idUsuario    = (int)($rep['ID_USUARIO_REPORTADO'] ?? 0);

        // Obtener información del contenido para el email y el usuario que hizo la apelación
        $contenidoParaEmail = '';
        $usuarioApelacionId = 0;
        
        // El usuario que hizo la apelación es el que está en ID_USUARIO_REPORTADO del reporte
        $usuarioApelacionId = (int)$idUsuario;
        
        if ($tipoRep === 'comentario' && $idComentario > 0) {
            $comentario = $db->get('TBL_CUSTOM_BLOGUI_COMENTARIO', [
                'ID','ID_ARTICULO','ARCHIVADO','THREAD','CONTENIDO','AUTHOR'
            ], ['ID' => $idComentario]);
            if (!$comentario) return ['ok'=>false, 'msg'=>'No se encontró el comentario asociado al reporte.'];
            $idArticulo = (int)$comentario['ID_ARTICULO'];
            $contenidoParaEmail = $comentario['CONTENIDO'] ?? '';
        } elseif ($tipoRep === 'articulo' && $idArticulo > 0) {
            $articulo = $db->get('TBL_CUSTOM_BLOGUI_ARTICULO', [
                'ID','TITULO','AUTHOR'
            ], ['ID' => $idArticulo]);
            if ($articulo) {
                $contenidoParaEmail = $articulo['TITULO'] ?? '';
            }
        } elseif ($tipoRep === 'usuario' && $idUsuario > 0) {
            $usuario = $db->get('TBL_CUSTOM_BLOGUI_USUARIOS', [
                'ID','USUARIO'
            ], ['ID' => $idUsuario]);
            if ($usuario) {
                $contenidoParaEmail = '@' . ($usuario['USUARIO'] ?? '');
            }
        }

        if ($decision === 'restaurar') {
            if ($tipoRep === 'comentario' && $idComentario > 0) {
                $db->update('TBL_CUSTOM_BLOGUI_COMENTARIO', ['ARCHIVADO' => 0], ['ID' => $idComentario]);
                if ($db->error()[1] > 0) return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al desarchivar el comentario.'];

                $count = $db->count('TBL_CUSTOM_BLOGUI_COMENTARIO', '*', ['ID_ARTICULO' => $idArticulo, 'ARCHIVADO' => 0]);
                $db->update('TBL_CUSTOM_BLOGUI_ARTICULO', ['COMENTARIOS' => (int)$count], ['ID' => $idArticulo]);
                if ($db->error()[1] > 0) return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al actualizar contador de comentarios.'];

                $whereRep = ['ID_COMENTARIO' => $idComentario];
                if (isset($INSTANCIA)) $whereRep['ID_INSTANCIA'] = $INSTANCIA;
                $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [ 'STATUS' => 'close', 'ARCHIVADO' => 1 ], $whereRep);

            } elseif ($tipoRep === 'articulo' && $idArticulo > 0) {
                $db->update('TBL_CUSTOM_BLOGUI_ARTICULO', ['ARCHIVADO' => 0], ['ID' => $idArticulo]);
                if ($db->error()[1] > 0) return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al desarchivar el artículo.'];

                $whereRep = ['ID_ARTICULO' => $idArticulo];
                if (isset($INSTANCIA)) $whereRep['ID_INSTANCIA'] = $INSTANCIA;
                $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [ 'STATUS' => 'close', 'ARCHIVADO' => 1 ], $whereRep);

            } elseif ($tipoRep === 'usuario' && $idUsuario > 0) {
                $db->update('TBL_CUSTOM_BLOGUI_USUARIOS', ['ACTIVO' => 1, 'ARCHIVADO' => 0], ['ID' => $idUsuario]);
                if ($db->error()[1] > 0) return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al reactivar el usuario.'];

                $whereRep = ['ID_USUARIO_REPORTADO' => $idUsuario];
                if (isset($INSTANCIA)) $whereRep['ID_INSTANCIA'] = $INSTANCIA;
                $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [ 'STATUS' => 'close', 'ARCHIVADO' => 1 ], $whereRep);
            }

            $db->update('TBL_CUSTOM_BLOGUI_APELACIONES', [ 'STATUS' => 'aceptada', 'USUARIO_ACTUALIZACION'=> 'sys' ], ['ID' => $idApelacion]);
            if ($db->error()[1] > 0) return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al actualizar la apelación.'];
            
            // Enviar email de resultado al usuario que hizo la apelación (ID_USUARIO_REPORTADO)
            $sendAppealResultEmail($usuarioApelacionId, 'aceptada', $tipoRep, $contenidoParaEmail);
            
            return ['ok'=>true, 'msg'=>'Apelación aceptada: contenido restaurado y reportes cerrados.'];
        }


        if ($tipoRep === 'comentario' && $idComentario > 0) {
            $whereRep2 = ['ID_COMENTARIO' => $idComentario];
            if (isset($INSTANCIA)) $whereRep2['ID_INSTANCIA'] = $INSTANCIA;
            $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [ 'STATUS' => 'close', 'ARCHIVADO' => 1 ], $whereRep2);
        } elseif ($tipoRep === 'articulo' && $idArticulo > 0) {
            $whereRep2 = ['ID_ARTICULO' => $idArticulo];
            if (isset($INSTANCIA)) $whereRep2['ID_INSTANCIA'] = $INSTANCIA;
            $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [ 'STATUS' => 'close', 'ARCHIVADO' => 1 ], $whereRep2);
        } elseif ($tipoRep === 'usuario' && $idUsuario > 0) {
            $whereRep2 = ['ID_USUARIO_REPORTADO' => $idUsuario];
            if (isset($INSTANCIA)) $whereRep2['ID_INSTANCIA'] = $INSTANCIA;
            $db->update('TBL_CUSTOM_BLOGUI_REPORTES', [ 'STATUS' => 'close', 'ARCHIVADO' => 1 ], $whereRep2);
        }

        $db->update('TBL_CUSTOM_BLOGUI_APELACIONES', [
            'STATUS'               => 'rechazada',
            'USUARIO_ACTUALIZACION' => 'sys'
        ], ['ID' => $idApelacion]);
        if ($db->error()[1] > 0) return ['ok'=>false,'msg'=>$db->error()[2] ?? 'Error al actualizar la apelación.'];

        // Enviar email de resultado al usuario que hizo la apelación (ID_USUARIO_REPORTADO)
        $sendAppealResultEmail($usuarioApelacionId, 'rechazada', $tipoRep, $contenidoParaEmail);

        return ['ok'=>true, 'msg'=>'Apelación rechazada: se mantiene eliminado y reportes cerrados.'];
    }, true);

    if (!$result || (isset($result['ok']) && $result['ok'] === false)) {
        $message = is_array($result) ? ($result['msg'] ?? 'Error al resolver la apelación.') : 'Error al resolver la apelación.';
        echo json_encode(["response"=>"error","message"=>$message], JSON_UNESCAPED_UNICODE);
        return;
    }

    echo json_encode(["response"=>"success","message"=>$result['msg']], JSON_UNESCAPED_UNICODE);
}, $entidad . "_resolver_apelacion_comentario");

// ============== CONSULTAR TODOS LOS REPORTES DE SOPORTE (ADMIN) =====================
$router->map('GET', "$entidad/soporte/reportes/todos", function () {
    global $database, $INSTANCIA, $response;

    // Consulta de todos los reportes no archivados con JOIN a la tabla de usuarios
    $reportes = $database->select("TBL_CUSTOM_BLOGUI_SOPORTE (S)", [
        "[>]TBL_CUSTOM_BLOGUI_USUARIOS (U)" => ["S.ID_USUARIO" => "ID"]
    ], [
        "S.ID",
        "S.ID_USUARIO",
        "U.USUARIO",          // <-- Campo traído de usuarios
        "S.ASUNTO",
        "S.TIPO",
        "S.STATUS",
        "S.DETALLES",
        "S.ARCHIVO_ADJUNTO",
        "S.FECHA_CREACION",
        "S.FECHA_ACTUALIZACION"
    ], [
        "S.ARCHIVADO" => 0, // Solo los no archivados
        "ORDER" => ["S.FECHA_CREACION" => "DESC"]
    ]);

    if ($database->error()[1] > 0) {
        $response = [
            "response" => "error",
            "message" => $database->error()[2]
        ];
        print_r(json_encode($response));
        die();
    }

    $response = [
        "response" => "success",
        "total" => count($reportes),
        "reportes" => $reportes
    ];

    print_r(json_encode($response));
    die();
}, $entidad . "_consultar_reportes_todos");

// ============== ACTUALIZAR STATUS REPORTE DE SOPORTE (ADMIN) =====================
$router->map('POST', "$entidad/soporte/status", function () {
    global $database, $INSTANCIA, $response;

    $json = file_get_contents("php://input");
    $data = json_decode($json);

    // Validaciones mínimas
    if (!isset($data->ID) || !isset($data->ID_USUARIO) || !isset($data->STATUS)) {
        $response = ["response" => "error", "message" => "Faltan campos obligatorios (ID, ID_USUARIO, STATUS)"];
        print_r(json_encode($response));
        die();
    }

    $id_reporte = intval($data->ID);
    $id_usuario = intval($data->ID_USUARIO);
    $nuevo_status = trim($data->STATUS);

    // Lista de valores permitidos
    $status_permitidos = ['Abierto', 'En progreso', 'Esperando respuesta', 'Resuelto', 'Cerrado'];

    if (!in_array($nuevo_status, $status_permitidos)) {
        $response = ["response" => "error", "message" => "STATUS no válido. Valores permitidos: " . implode(", ", $status_permitidos)];
        print_r(json_encode($response));
        die();
    }

    $database->action(function ($database) use ($id_reporte, $id_usuario, $nuevo_status) {
        global $response;

        // Verificar que el reporte existe y pertenece al usuario
        $existe = $database->has("TBL_CUSTOM_BLOGUI_SOPORTE", [
            "AND" => [
                "ID" => $id_reporte,
                "ID_USUARIO" => $id_usuario,
                "ARCHIVADO" => 0
            ]
        ]);

        if (!$existe) {
            $response = ["response" => "error", "message" => "El reporte no existe, está archivado o no pertenece al usuario"];
            print_r(json_encode($response));
            die();
        }

        // Actualizar STATUS
        $actualizado = $database->update("TBL_CUSTOM_BLOGUI_SOPORTE", [
            "STATUS" => $nuevo_status,
            "USUARIO_ACTUALIZACION" => 'sys',
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "AND" => [
                "ID" => $id_reporte,
                "ID_USUARIO" => $id_usuario
            ]
        ]);

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }

        $response = [
            "response" => "success",
            "id_reporte" => $id_reporte,
            "nuevo_status" => $nuevo_status,
            "message" => "Reporte actualizado correctamente"
        ];
    });

    print_r(json_encode($response));
    die();
}, $entidad . "_actualizar_status_reporteSoporte");

// ============== ARCHIVAR REPORTE DE SOPORTE (ADMIN) =====================
$router->map('POST', "$entidad/soporte/archivar", function () {
    global $database, $INSTANCIA, $response;

    $json = file_get_contents("php://input");
    $data = json_decode($json);

    // Validaciones mínimas
    if (!isset($data->ID) || !isset($data->ID_USUARIO)) {
        $response = ["response" => "error", "message" => "Faltan campos obligatorios (ID, ID_USUARIO)"];
        print_r(json_encode($response));
        die();
    }

    $id_reporte = intval($data->ID);
    $id_usuario = intval($data->ID_USUARIO);

    $database->action(function ($database) use ($id_reporte, $id_usuario) {
        global $response;

        // Verificar que el reporte existe y pertenece al usuario
        $existe = $database->has("TBL_CUSTOM_BLOGUI_SOPORTE", [
            "AND" => [
                "ID" => $id_reporte,
                "ID_USUARIO" => $id_usuario,
                "ARCHIVADO" => 0
            ]
        ]);

        if (!$existe) {
            $response = ["response" => "error", "message" => "El reporte no existe, ya está archivado o no pertenece al usuario"];
            print_r(json_encode($response));
            die();
        }

        // Actualizar campo ARCHIVADO
        $actualizado = $database->update("TBL_CUSTOM_BLOGUI_SOPORTE", [
            "ARCHIVADO" => 1,
            "USUARIO_ACTUALIZACION" => 'sys',
            "FECHA_ACTUALIZACION" => date("Y-m-d H:i:s")
        ], [
            "AND" => [
                "ID" => $id_reporte,
                "ID_USUARIO" => $id_usuario
            ]
        ]);

        if ($database->error()[1] > 0) {
            $response = ["response" => "error", "message" => $database->error()[2]];
            print_r(json_encode($response));
            die();
        }

        $response = [
            "response" => "success",
            "id_archivado" => $id_reporte,
            "message" => "Reporte archivado correctamente"
        ];
    });

    print_r(json_encode($response));
    die();
}, $entidad . "_archivar_reporteSoporte");

// ========= GET ALL FAQ ============
$router->map('GET', "$entidad/allfaqs/", function() {
    global $database;

   
    $data = $database->query(
        "SELECT 
            ID, 
            ORDEN, 
            PREGUNTA, 
            RESPUESTA, 
            LINK_EXTERNO,
            ARCHIVADO
        FROM 
            TBL_CUSTOM_BLOGUI_FAQ
        ORDER BY 
            ORDEN ASC"
    )->fetchAll();

    $response = array(
        "success" => true,
        "data" => $data
    );

    echo json_encode($response);
}, $entidad."get_faqs");

// ========= POST CREAR FAQ ============
$router->map('POST', "$entidad/faqs/crear", function () {
    global $database, $INSTANCIA, $USUARIO;
    header('Content-Type: application/json; charset=utf-8');

    try {
        $input = json_decode(file_get_contents('php://input'), true);

        $orden       = isset($input['ORDEN'])        ? (int)$input['ORDEN'] : null;
        $pregunta    = isset($input['PREGUNTA'])     ? trim($input['PREGUNTA']) : '';
        $respuesta   = isset($input['RESPUESTA'])    ? trim($input['RESPUESTA']) : '';
        $link        = isset($input['LINK_EXTERNO']) ? trim($input['LINK_EXTERNO']) : null;

        if (!$orden || !$pregunta || !$respuesta) {
            throw new Exception("ORDEN, PREGUNTA y RESPUESTA son obligatorios.");
        }

        if ($link && !preg_match('/^https?:\/\//i', $link)) {
            $link = 'https://' . $link;
        }

        $sql = "
            INSERT INTO TBL_CUSTOM_BLOGUI_FAQ (
                ID_INSTANCIA,
                ORDEN,
                PREGUNTA,
                RESPUESTA,
                LINK_EXTERNO,
                ARCHIVADO,
                USUARIO_CREACION
            ) VALUES (
                :instancia,
                :orden,
                :pregunta,
                :respuesta,
                :link,
                0,
                :usuario
            )
        ";

        $stmt = $database->pdo->prepare($sql);
        $stmt->bindParam(':instancia', $INSTANCIA, PDO::PARAM_INT);
        $stmt->bindParam(':orden', $orden, PDO::PARAM_INT);
        $stmt->bindParam(':pregunta', $pregunta, PDO::PARAM_STR);
        $stmt->bindParam(':respuesta', $respuesta, PDO::PARAM_STR);
        $stmt->bindParam(':link', $link, PDO::PARAM_STR);
        $stmt->bindParam(':usuario', $USUARIO, PDO::PARAM_INT);

        $stmt->execute();

        echo json_encode([
            "success" => true,
            "message" => "Pregunta creada exitosamente."
        ], JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {
        echo json_encode([
            "success" => false,
            "message" => "Error al crear pregunta: " . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
}, $entidad . "_crear_faq");

// ========= PUT ACTUALIZAR FAQ ============
$router->map('PUT', "$entidad/faqs/actualizar", function () {
    global $database, $INSTANCIA, $USUARIO;
    header('Content-Type: application/json; charset=utf-8');

    try {
        $input = json_decode(file_get_contents('php://input'), true);

        $id         = isset($input['ID'])         ? (int)$input['ID'] : null;
        $orden      = isset($input['ORDEN'])      ? (int)$input['ORDEN'] : null;
        $pregunta   = isset($input['PREGUNTA'])   ? trim($input['PREGUNTA']) : '';
        $respuesta  = isset($input['RESPUESTA'])  ? trim($input['RESPUESTA']) : '';
        $link       = isset($input['LINK_EXTERNO']) ? trim($input['LINK_EXTERNO']) : null;

        if (!$id || !$orden || !$pregunta || !$respuesta) {
            throw new Exception("ID, ORDEN, PREGUNTA y RESPUESTA son obligatorios.");
        }

        if ($link && !preg_match('/^https?:\/\//i', $link)) {
            $link = 'https://' . $link;
        }

        $sql = "
            UPDATE TBL_CUSTOM_BLOGUI_FAQ
            SET
                ORDEN = :orden,
                PREGUNTA = :pregunta,
                RESPUESTA = :respuesta,
                LINK_EXTERNO = :link,
                USUARIO_ACTUALIZACION = :usuario,
                FECHA_ACTUALIZACION = NOW()
            WHERE ID = :id
            AND ID_INSTANCIA = :instancia
        ";

        $stmt = $database->pdo->prepare($sql);
        $stmt->bindParam(':orden', $orden, PDO::PARAM_INT);
        $stmt->bindParam(':pregunta', $pregunta, PDO::PARAM_STR);
        $stmt->bindParam(':respuesta', $respuesta, PDO::PARAM_STR);
        $stmt->bindParam(':link', $link, PDO::PARAM_STR);
        $stmt->bindParam(':usuario', $USUARIO, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':instancia', $INSTANCIA, PDO::PARAM_INT);

        $stmt->execute();

        echo json_encode([
            "success" => true,
            "message" => "Pregunta actualizada exitosamente."
        ], JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {
        echo json_encode([
            "success" => false,
            "message" => "Error al actualizar pregunta: " . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
}, $entidad . "_actualizar_faq");

// ========= PUT ARCHIVAR FAQ ============
$router->map('PUT', "$entidad/faqs/archivar", function () {
    global $database, $INSTANCIA, $USUARIO;
    header('Content-Type: application/json; charset=utf-8');

    try {
        $input = json_decode(file_get_contents('php://input'), true);
        $id = isset($input['ID']) ? (int)$input['ID'] : null;

        if (!$id) {
            throw new Exception("ID es obligatorio para archivar la pregunta.");
        }

        $sql = "
            UPDATE TBL_CUSTOM_BLOGUI_FAQ
            SET ARCHIVADO = 1,
                USUARIO_ACTUALIZACION = :usuario,
                FECHA_ACTUALIZACION = NOW()
            WHERE ID = :id
            AND ID_INSTANCIA = :instancia
        ";

        $stmt = $database->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':instancia', $INSTANCIA, PDO::PARAM_INT);
        $stmt->bindParam(':usuario', $USUARIO, PDO::PARAM_INT);
        $stmt->execute();

        echo json_encode([
            "success" => true,
            "message" => "Pregunta archivada exitosamente."
        ], JSON_UNESCAPED_UNICODE);

    } catch (Throwable $e) {
        echo json_encode([
            "success" => false,
            "message" => "Error al archivar pregunta: " . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
}, $entidad . "_archivar_faq");

// ============= ENDPOINTS DE CHALLENGES =============

/*
 * endpoint: GET /private/custom-blogui/challenges/
 * output:  objeto JSON que describe todos los challenges
*/

$router->map('GET', "$entidad/challenges/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$challenges)
    {
        $challenges = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGES",
            [
                "[>]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TITULO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.DESCRIPCION",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TAG",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.REGLAS",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.CRITERIOS_EVALUACION",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.PREMIOS",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_INICIO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ORGANIZADOR",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_CREACION",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_CATEGORIA",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.IMAGEN",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TIPO",
                "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(CATEGORIA_NOMBRE)"
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO[!]" => "pendiente_aprobacion",
                "ORDER" => ["TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_CREACION" => "DESC"]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000001 | ".$error_info[1];
           $mensaje_error = $error_info[2];
           $tipo_error = "CONSULTA SQL";
           return false;
        }

        foreach($challenges as &$challenge) {
            $challenge_id = $challenge['ID'];
            
            $num_participantes = $database->count("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
                [
                    "ID_CHALLENGE" => $challenge_id,
                    "ARCHIVADO" => 0,
                    "ESTADO_INSCRIPCION" => "activa"
                ]
            );
            
            $publicaciones = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                ["ID_BLOGUI"],
                [
                    "ID_CHALLENGE" => $challenge_id,
                    "ARCHIVADO" => 0
                ]
            );
            
            $num_publicaciones = 0;
            $likes_totales = 0;
            $vistas_totales = 0;
            
            if($publicaciones && count($publicaciones) > 0) {
                $ids_blogui = array_column($publicaciones, 'ID_BLOGUI');
                
                $tag_challenge = strtolower(ltrim($challenge['TAG'], '#'));
                
                $articulos = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO",
                    ["ID", "LIKES", "VISTAS", "ETIQUETAS"],
                    [
                        "AND" => [
                            "ID" => $ids_blogui,
                            "ARCHIVADO" => 0,
                            "STATUS" => 1
                        ]
                    ]
                );
                
                if($articulos) {
                    foreach($articulos as $articulo) {
                        $tags = array_map(
                            'trim',
                            explode(',', strtolower($articulo['ETIQUETAS']))
                        );
                        
                        if(!in_array($tag_challenge, $tags, true))
                        {
                            continue;
                        }
                        
                        $num_publicaciones++;
                        $likes_totales += (int)$articulo['LIKES'];
                        $vistas_totales += (int)$articulo['VISTAS'];
                    }
                }
            }
            
            $challenge['PARTICIPANTES'] = (int)$num_participantes;
            $challenge['PUBLICACIONES'] = (int)$num_publicaciones;
            $challenge['LIKES_TOTALES'] = $likes_totales;
            $challenge['VISUALIZACIONES'] = $vistas_totales;
        }
        unset($challenge);

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos obtenidos correctamente!",
                        "message" => "Se han obtenido los challenges correctamente",
                        "data" => $challenges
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
                                    "RUTA_SERVICIO" => "GET::/challenges/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."_get_challenges");

/*
 * endpoint: POST /private/custom-blogui/challenges/insert/
 * input:   objeto JSON que describe un challenge con los campos a insertar
 * output:  objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/challenges/insert/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["TITULO", "DESCRIPCION", "TAG", "REGLAS", "CRITERIOS_EVALUACION", "PREMIOS", "ESTADO", "FECHA_INICIO", "FECHA_FIN", "ORGANIZADOR", "ID_CATEGORIA", "IMAGEN", "TIPO"];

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
            $codigo_error = "ERR-000000001 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $insert_objeto["ID_INSTANCIA"] = $INSTANCIA;
        $insert_objeto["USUARIO_CREACION"] = $USUARIO;

        $data_insert = $database->insert("TBL_CUSTOM_BLOGUI_CHALLENGES", $insert_objeto);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000002 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_insert->rowCount();
        $other_returns["inserted"] = $insert_objeto;
        $other_returns["id"] = $database->id();

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $id_challenge = $other_returns["id"];

        // =====================================
        // CREAR NOTIFICACIONES A USUARIOS
        // =====================================
        $usuarios = $database->select("TBL_CUSTOM_BLOGUI_USUARIOS", ["ID"], [
            "AND" => [
                "ID_INSTANCIA" => $INSTANCIA,
                "ACTIVO" => 1,
                "VERIFICADO" => 1,
                "ARCHIVADO" => 0
            ]
        ]);

        if ($usuarios) {
            foreach ($usuarios as $usuario) {

                $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                    "ID_USUARIO" => $usuario["ID"],
                    "FROM_USER" => NULL,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "TIPO" => "challenge-notification",
                    "ID_CHALLENGE" => $id_challenge,
                    "NUEVA" => 1,
                    "VISTO" => 0,
                    "ARCHIVADO" => 0,
                    "FECHA_CREACION" => date('Y-m-d H:i:s')
                ]);
            }
        }

        $response = [
            "response" => "success",
            "title" => "¡Challenge creado correctamente!",
            "message" => "Se ha creado el challenge exitosamente y se notificó a los usuarios verificados.",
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
                                    "RUTA_SERVICIO" => "POST::/challenges/insert/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
                "message" => "No se pudo guardar la información <br><br> 
                              <b> Contacte a su administrador o soporte y facilite el 
                              <u>número de seguimiento: </u> 
                              <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo guardar la información",
                "message" => "No se pudo guardar la información. <br> CODIGO: <b>".$codigo_error."</b> 
                              <br>Mensaje: <b>".$mensaje_error."</b>
                              <br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_insert_challenge");

/*
 * endpoint: PUT /private/custom-blogui/challenges/update/
 * Actualiza un challenge por su ID.
 * params:  objeto JSON que describe un challenge con los campos que se requieran actualizar
 * output:  objeto JSON con el resultado del intento de actualización
*/

$router->map('PUT', "$entidad/challenges/update/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID", "TITULO", "DESCRIPCION", "TAG", "REGLAS", "CRITERIOS_EVALUACION", "PREMIOS", "ESTADO", "FECHA_INICIO", "FECHA_FIN", "ORGANIZADOR", "ID_CATEGORIA", "IMAGEN", "TIPO"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_objeto = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_objeto, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_objeto["ID"]))
        {
            $codigo_error = "ERR-000000003 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($update_objeto);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000004 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_objeto["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000005 | Registro no encontrado";
            $mensaje_error = "No existe un challenge con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_objeto["USUARIO_ACTUALIZACION"] = $USUARIO;

        $id_challenge = $update_objeto["ID"];
        unset($update_objeto["ID"]);

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGES",
                                            $update_objeto,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $id_challenge
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000003 | ". $error_info[1];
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
                        "title" => "¡Challenge actualizado correctamente!",
                        "message" => "Se ha actualizado el challenge exitosamente",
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
                                    "RUTA_SERVICIO" => "PUT::/challenges/update/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
    // ACTUALIZAR CHALLENGES VENCIDOS
    // Un challenge vence al día siguiente de su FECHA_FIN
    $fecha_hoy = date('Y-m-d');
    
    $challenges_vencidos = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGES", ["ID", 
        "TITULO", 
        "FECHA_FIN", 
        "USUARIO_CREACION"], [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ESTADO" => "activo",
            "FECHA_FIN[<]" => $fecha_hoy
        ]
    ]);

    if ($challenges_vencidos && count($challenges_vencidos) > 0) {
        $ids_vencidos = array_column($challenges_vencidos, 'ID');

        // Actualizar estado a "finalizado"
        $database->update("TBL_CUSTOM_BLOGUI_CHALLENGES", [
            "ESTADO" => "finalizado",
            "ARCHIVADO" => 0
        ], [
            "ID" => $ids_vencidos
        ]);
        // === ENVIAR NOTIFICACIONES POR CHALLENGE FINALIZADO ===
        foreach ($challenges_vencidos as $challenge) {
            $id_challenge = $challenge['ID'];
            $from_user = $challenge['USUARIO_CREACION'];

            // Obtener participantes activos
            $participantes = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", ["ID_USUARIO"], [
                "AND" => [
                    "ID_CHALLENGE" => $id_challenge,
                    "ARCHIVADO" => 0,
                    "ESTADO_INSCRIPCION" => "activa"
                ]
            ]);

            if ($participantes && count($participantes) > 0) {
                foreach ($participantes as $p) {
                    $id_usuario = $p['ID_USUARIO'];
                    $fecha_fin = $challenge['FECHA_FIN'];
                    $hoy = date('Y-m-d H:i:s');

                    // Si la fecha_fin es mayor que hoy, usamos la fecha actual
                    $fecha_creacion = ($fecha_fin > $hoy) ? $hoy : $fecha_fin;

                    $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                        "ID_USUARIO" => $id_usuario,
                        "FROM_USER" => null,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => "challenge-ended",
                        "ID_CHALLENGE" => $id_challenge,
                        "VISTO" => 0,
                        "NUEVA" => 1,
                        "FECHA_CREACION" => $fecha_creacion
                    ]);
                }
            }
        }
    }

    $challenges_finalizados_sin_notif = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGES", [
        "ID",
        "TITULO",
        "FECHA_FIN",
        "USUARIO_CREACION"
    ], [
        "AND" => [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ESTADO" => "finalizado",
        ]
    ]);

    if ($challenges_finalizados_sin_notif && count($challenges_finalizados_sin_notif) > 0) {
        foreach ($challenges_finalizados_sin_notif as $challenge) {
            $id_challenge = $challenge["ID"];

            // Verificar si YA existe una notificación para este challenge
            $existe_notif = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                "AND" => [
                    "TIPO" => "challenge-ended",
                    "ID_CHALLENGE" => $id_challenge
                ]
            ]);

            if ($existe_notif) continue; // ya tiene notificación, saltar

            // Obtener participantes activos
            $participantes = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", ["ID_USUARIO"], [
                "AND" => [
                    "ID_CHALLENGE" => $id_challenge,
                    "ARCHIVADO" => 0,
                    "ESTADO_INSCRIPCION" => "activa"
                ]
            ]);

            if ($participantes && count($participantes) > 0) {
                foreach ($participantes as $p) {
                    $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                        "ID_USUARIO" => $p["ID_USUARIO"],
                        "FROM_USER" => null,
                        "ID_INSTANCIA" => $INSTANCIA,
                        "TIPO" => "challenge-ended",
                        "ID_CHALLENGE" => $id_challenge,
                        "VISTO" => 0,
                        "NUEVA" => 1,
                        "FECHA_CREACION" => $challenge["FECHA_FIN"]
                    ]);
                }
            }
        }
    }

    print_r(json_encode($response));
}, $entidad."_update_challenge");

/*
 * endpoint: DELETE /private/custom-blogui/challenges/delete/
 * Archiva un challenge.
 * params:  id
 * output:  objeto JSON con el resultado del intento del borrado lógico
*/

$router->map('DELETE', "$entidad/challenges/delete/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000006 | Registro no encontrado";
            $mensaje_error = "No existe un challenge con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGES",
                                            [
                                                "ARCHIVADO" => 1,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000004 | ".$error_info[1];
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
                        "title" => "¡Challenge eliminado correctamente!",
                        "message" => "Se ha eliminado el challenge exitosamente",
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
                                    "RUTA_SERVICIO" => "DELETE::/challenges/delete/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."_delete_challenge");

/*
 * endpoint: GET /private/custom-blogui/challenges_pendientes/
 * Obtiene todos los challenges con estado pendiente_aprobacion
 * output:  objeto JSON con los challenges pendientes
*/

$router->map('GET', "$entidad/challenges_pendientes/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$challenges)
    {
        $challenges = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGES",
            [
                "[>]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TITULO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.DESCRIPCION",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TAG",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.REGLAS",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.CRITERIOS_EVALUACION",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.PREMIOS",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_INICIO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ORGANIZADOR",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_CREACION",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_CATEGORIA",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.IMAGEN",
                "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(CATEGORIA_NOMBRE)"
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ARCHIVADO" => 0,
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO" => "pendiente_aprobacion",
                "ORDER" => ["TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_CREACION" => "DESC"]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000007 | ".$error_info[1];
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
                        "message" => "Se han obtenido las solicitudes pendientes correctamente",
                        "data" => $challenges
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
                                    "RUTA_SERVICIO" => "GET::/challenges_pendientes/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."_get_challenges_pendientes");

/*
 * endpoint: GET /private/custom-blogui/categorias/
 * Obtiene todas las categorías de challenges
 * output:  objeto JSON con las categorías
*/

$router->map('GET', "$entidad/categorias/", function(){
    global $database;

    $categorias = $database->select("TBL_CUSTOM_BLOGUI_CATEGORIA",
        ["ID", "NOMBRE"],
        [
            "ORDER" => ["NOMBRE" => "ASC"]
        ]
    );

    $error_info = $database->error();
    if($error_info[2])
    {
        $response = [
            "response" => "error",
            "title" => "Error",
            "message" => "Error al obtener categorías: " . $error_info[2]
        ];
    }
    else
    {
        $response = [
            "response" => "success",
            "data" => $categorias
        ];
    }

    print_r(json_encode($response));
}, $entidad."_categorias");

/*
 * endpoint: PUT /private/custom-blogui/challenges_aprobar/
 * Aprueba un challenge cambiando su estado a activo
 * params:  id
 * output:  objeto JSON con el resultado
*/

$router->map('PUT', "$entidad/challenges_aprobar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ESTADO" => "pendiente_aprobacion",
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000008 | Registro no encontrado";
            $mensaje_error = "No existe un challenge pendiente con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGES",
                                            [
                                                "ESTADO" => "activo",
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000008 | ".$error_info[1];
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
                        "title" => "¡Challenge aprobado!",
                        "message" => "El challenge ha sido aprobado y está activo",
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
                                    "RUTA_SERVICIO" => "PUT::/challenges_aprobar/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
                            "title" =>  "No se pudo aprobar",
                            "message" => "No se pudo aprobar el challenge <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo aprobar",
                            "message" => "No se pudo aprobar el challenge. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_aprobar_challenge");

/*
 * endpoint: PUT /private/custom-blogui/challenges_rechazar/
 * Rechaza un challenge archivándolo
 * params:  id
 * output:  objeto JSON con el resultado
*/

$router->map('PUT', "$entidad/challenges_rechazar/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ESTADO" => "pendiente_aprobacion",
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000009 | Registro no encontrado";
            $mensaje_error = "No existe un challenge pendiente con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGES",
                                            [
                                                "ARCHIVADO" => 1,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
                                            ],
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ID" => $id
                                            ]
        );

        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BD-000000009 | ".$error_info[1];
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
                        "title" => "¡Challenge rechazado!",
                        "message" => "El challenge ha sido rechazado",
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
                                    "RUTA_SERVICIO" => "PUT::/challenges_rechazar/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
                            "title" =>  "No se pudo rechazar",
                            "message" => "No se pudo rechazar el challenge <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudo rechazar",
                            "message" => "No se pudo rechazar el challenge. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_rechazar_challenge");
// =======================================================================
// INICIO: ENDPOINT QUE PROCESA POR LOTES LAS RECOMENDACIONES DE USUARIOS 
// =======================================================================

$router->map('POST', "$entidad/recomendaciones/procesar-lote/", function () {
    global $database;
    set_time_limit(60); 


    $body = json_decode(file_get_contents('php://input'), true);
    $pagina = $body['pagina'] ?? 1;
    $tamano_lote = 10;
    $offset = ($pagina - 1) * $tamano_lote;


    $usuarios_lote = $database->select("TBL_CUSTOM_BLOGUI_USUARIOS",
        ["ID", "ID_INSTANCIA"],
        [
            "VERIFICADO" => 1, "ACTIVO" => 1, "NOTIFICACIONES_EMAIL" => 1,
            "ORDER" => ["ID" => "ASC"],
            "LIMIT" => [$offset, $tamano_lote]
        ]
    );

    if (empty($usuarios_lote)) {
        print_r(json_encode(["procesados" => 0, "terminado" => true]));
        return;
    }

    $procesados_en_este_lote = 0;
    $fecha_limite_7d = date('Y-m-d H:i:s', strtotime('-7 days'));
    $fecha_limite_1mes = date('Y-m-d H:i:s', strtotime('-1 month'));
    $max_recos_total = 3;

    foreach ($usuarios_lote as $usuario) {
        $id_usuario = (int)$usuario['ID'];
        $id_instancia = (int)$usuario['ID_INSTANCIA'];

        try {
            $ids_recomendaciones = [];
            $sql_stats = "
                SELECT a.ID_CATEGORIA
                FROM (
                    SELECT ID_ARTICULO FROM TBL_CUSTOM_BLOGUI_LIKE        WHERE ID_USUARIO = :id_usuario
                    UNION ALL
                    SELECT ID_ARTICULO FROM TBL_CUSTOM_BLOGUI_COMENTARIO  WHERE AUTHOR     = :id_usuario
                    UNION ALL
                    SELECT ID_ARTICULO FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA WHERE ID_USUARIO = :id_usuario AND PROGRESO_LECTURA > 0
                    UNION ALL
                    SELECT ID            FROM TBL_CUSTOM_BLOGUI_ARTICULO  WHERE AUTHOR     = :id_usuario
                ) AS interacciones
                JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON interacciones.ID_ARTICULO = a.ID
                WHERE a.STATUS = 1 AND a.ARCHIVADO = 0
                GROUP BY a.ID_CATEGORIA
                ORDER BY COUNT(a.ID_CATEGORIA) DESC
            ";
            $categorias_favoritas = $database->query($sql_stats, [":id_usuario" => $id_usuario])->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($categorias_favoritas)) {
                $categorias_objetivo = array_slice($categorias_favoritas, 0, 2);
                foreach ($categorias_objetivo as $idcat) {
                    $faltan = 2 - count($ids_recomendaciones);
                    if ($faltan <= 0) break;

                    $cond_cat = [
                        "ID_CATEGORIA" => (int)$idcat,
                        "STATUS" => 1,
                        "ARCHIVADO" => 0,
                        "FECHA_CREACION[>=]" => $fecha_limite_7d, 
                        "LIMIT" => $faltan
                    ];
                    if (!empty($ids_recomendaciones)) {
                        $cond_cat["ID[!]"] = $ids_recomendaciones;
                    }

                    $chunk = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO", "ID", $cond_cat);
                    if (!empty($chunk)) $ids_recomendaciones = array_merge($ids_recomendaciones, $chunk);
                }
            }

            if (count($ids_recomendaciones) < $max_recos_total) {
                $sql_autor_favorito = "
                    SELECT a.AUTHOR AS ID_AUTOR_FAVORITO
                    FROM (
                        SELECT ID_ARTICULO FROM TBL_CUSTOM_BLOGUI_LIKE       WHERE ID_USUARIO = :id_usuario
                        UNION ALL
                        SELECT ID_ARTICULO FROM TBL_CUSTOM_BLOGUI_COMENTARIO WHERE AUTHOR     = :id_usuario
                        UNION ALL
                        SELECT ID_ARTICULO FROM TBL_CUSTOM_BLOGUI_BOOKMARK   WHERE ID_USUARIO = :id_usuario
                        UNION ALL
                        SELECT ID_ARTICULO FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA WHERE ID_USUARIO = :id_usuario AND PROGRESO_LECTURA > 80
                    ) AS interacciones
                    JOIN TBL_CUSTOM_BLOGUI_ARTICULO a ON interacciones.ID_ARTICULO = a.ID
                    WHERE a.STATUS = 1 AND a.ARCHIVADO = 0 AND a.AUTHOR != :id_usuario
                    GROUP BY a.AUTHOR
                    ORDER BY COUNT(a.ID) DESC
                    LIMIT 1
                ";
                $autor_favorito = $database->query($sql_autor_favorito, [":id_usuario" => $id_usuario])->fetch(PDO::FETCH_ASSOC);

                if ($autor_favorito && isset($autor_favorito['ID_AUTOR_FAVORITO'])) {
                    $cond_autor = [
                        "AUTHOR" => $autor_favorito['ID_AUTOR_FAVORITO'],
                        "STATUS" => 1,
                        "ARCHIVADO" => 0,
                        "FECHA_CREACION[>=]" => $fecha_limite_1mes, 
                        "ORDER" => ["FECHA_CREACION" => "DESC"],
                        "LIMIT" => 1
                    ];
                    if (!empty($ids_recomendaciones)) {
                        $cond_autor["ID[!]"] = $ids_recomendaciones;
                    }
                    $articulo_de_autor = $database->get("TBL_CUSTOM_BLOGUI_ARTICULO", "ID", $cond_autor);
                    if ($articulo_de_autor) $ids_recomendaciones[] = $articulo_de_autor;
                }
            }

            if (count($ids_recomendaciones) < $max_recos_total) {
                $faltan = $max_recos_total - count($ids_recomendaciones);
                $cond_global = [
                    "STATUS" => 1,
                    "ARCHIVADO" => 0,
                    "FECHA_CREACION[>=]" => $fecha_limite_7d, 
                    "ORDER" => ["VISTAS" => "DESC"],
                    "LIMIT" => $faltan
                ];
                if (!empty($ids_recomendaciones)) {
                    $cond_global["ID[!]"] = $ids_recomendaciones;
                }
                $chunk = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO", "ID", $cond_global);
                if (!empty($chunk)) $ids_recomendaciones = array_merge($ids_recomendaciones, $chunk);
            }

            if (count($ids_recomendaciones) < $max_recos_total) {
                $faltan = $max_recos_total - count($ids_recomendaciones);
                $cond_recientes_mes = [
                    "STATUS" => 1,
                    "ARCHIVADO" => 0,
                    "FECHA_CREACION[>=]" => $fecha_limite_1mes,
                    "ORDER" => ["FECHA_CREACION" => "DESC"],
                    "LIMIT" => $faltan
                ];
                if (!empty($ids_recomendaciones)) {
                    $cond_recientes_mes["ID[!]"] = $ids_recomendaciones;
                }
                $chunk = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO", "ID", $cond_recientes_mes);
                if (!empty($chunk)) $ids_recomendaciones = array_merge($ids_recomendaciones, $chunk);
            }

            if (count($ids_recomendaciones) < $max_recos_total) {
                $faltan = $max_recos_total - count($ids_recomendaciones);
                
                $cond_random_mes = [
                    "STATUS" => 1,
                    "ARCHIVADO" => 0,
                    "FECHA_CREACION[>=]" => $fecha_limite_1mes, 
                    "ORDER" => $database->raw("RAND()"), 
                    "LIMIT" => $faltan
                ];

                if (!empty($ids_recomendaciones)) {
                    $cond_random_mes["ID[!]"] = $ids_recomendaciones;
                }

                $chunk = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO", "ID", $cond_random_mes);
                
                if (!empty($chunk)) {
                    $ids_recomendaciones = array_merge($ids_recomendaciones, $chunk);
                }
            }

            // --- Guardado (UPSERT por ID_USUARIO, sin tocar índices)
            $ids_recomendaciones = array_slice(array_unique($ids_recomendaciones), 0, $max_recos_total);
            $art1 = $ids_recomendaciones[0] ?? null;
            $art2 = $ids_recomendaciones[1] ?? null;
            $art3 = $ids_recomendaciones[2] ?? null;

            if (count($ids_recomendaciones) === 0) {
                error_log("Sin recos para usuario {$id_usuario} (inst {$id_instancia}) en página {$pagina}");
            }

            $sql_upsert = "
                INSERT INTO TBL_CUSTOM_BLOGUI_RECOMENDACIONES_CALCULADAS
                    (ID_INSTANCIA, ID_USUARIO, ID_ARTICULO_1, ID_ARTICULO_2, ID_ARTICULO_3, FECHA_ACTUALIZACION)
                VALUES
                    (:ID_INSTANCIA, :ID_USUARIO, :ID_ARTICULO_1, :ID_ARTICULO_2, :ID_ARTICULO_3, NOW())
                ON DUPLICATE KEY UPDATE
                    ID_INSTANCIA        = VALUES(ID_INSTANCIA),
                    ID_ARTICULO_1       = VALUES(ID_ARTICULO_1),
                    ID_ARTICULO_2       = VALUES(ID_ARTICULO_2),
                    ID_ARTICULO_3       = VALUES(ID_ARTICULO_3),
                    FECHA_ACTUALIZACION = NOW()
            ";

            $params = [
                ':ID_INSTANCIA'  => $id_instancia,
                ':ID_USUARIO'    => $id_usuario,
                ':ID_ARTICULO_1' => $art1,
                ':ID_ARTICULO_2' => $art2,
                ':ID_ARTICULO_3' => $art3,
            ];

            $stmt = $database->query($sql_upsert, $params);

            if ($stmt === false) {
                $info = $database->error(); // Medoo: [$sql_state, $code, $message]
                error_log("UPSERT falló para usuario {$id_usuario} (inst {$id_instancia}). Error: " . json_encode($info));
            } else {
                $procesados_en_este_lote++;
            }

        } catch (Exception $e) {
            error_log("Error en lote, página {$pagina}, usuario {$id_usuario}: " . $e->getMessage());
        }
    }

    // 3) Respuesta al front
    print_r(json_encode([
        "procesados" => $procesados_en_este_lote,
        "pagina_actual" => $pagina,
        "terminado" => count($usuarios_lote) < $tamano_lote
    ]));
}, $entidad . "_recomendaciones_procesar_lote");


// =================================================================================
// INICIO: ENDPOINT PARA VERIFICAR EL ESTADO DEL CÁLCULO DE RECOMENDACIONES
// =================================================================================
$router->map('GET', "$entidad/recomendaciones/estado/", function () {
    global $database;


    $total_usuarios_aptos = $database->count("TBL_CUSTOM_BLOGUI_USUARIOS", [
        "VERIFICADO" => 1,
        "ACTIVO" => 1,
        "NOTIFICACIONES_EMAIL" => 1
    ]);

    $total_calculados = $database->count("TBL_CUSTOM_BLOGUI_RECOMENDACIONES_CALCULADAS");
    

    $ultima_actualizacion = $database->max("TBL_CUSTOM_BLOGUI_RECOMENDACIONES_CALCULADAS", "FECHA_ACTUALIZACION");

    print_r(json_encode([
        "response" => "success",
        "data" => [
            "total_a_procesar"   => (int)$total_usuarios_aptos,
            "total_procesados"   => (int)$total_calculados,
            "ultima_actualizacion" => $ultima_actualizacion
        ]
    ]));
}, $entidad . "_recomendaciones_estado");
// =================================================================================
// INICIO: ENDPOINT DE ENVÍO POR LOTES 
// =================================================================================
$router->map('POST', "$entidad/usuarios/verificados/enviar-recomendaciones-lote/", function () {
    global $database, $mailjet, $mailjet_resources;
    set_time_limit(60);

    $body = json_decode(file_get_contents('php://input'), true);
    $pagina = $body['pagina'] ?? 1;
    $tamano_lote = 20;
    $offset = ($pagina - 1) * $tamano_lote;

    // Obtenemos los Ids seleccionados (si es que hay)
    $ids_seleccionados = $body['usuarios_seleccionados'] ?? null;

    if (!isset($mailjet) || !isset($mailjet_resources)) {
        print_r(json_encode(["response" => "error", "message" => "Configuración de Mailjet no disponible", "detalles" => ["El servicio de correo no está configurado."]]));
        return;
    }
    $configs = $database->select("TBL_SUPERADMIN_INSTANCIA_CONFIG", 
        ["ID_INSTANCIA", "KEY", "VALUE"], 
        ["KEY" => ["SitioBlogui", "RutaBaseImagenes"]]
    );

    $urls_por_instancia = [];
    $rutas_imagenes_por_instancia = [];
    foreach ($configs as $config) {
        if ($config['KEY'] === 'SitioBlogui') {
            $urls_por_instancia[$config['ID_INSTANCIA']] = $config['VALUE'];
        } elseif ($config['KEY'] === 'RutaBaseImagenes') {
            $rutas_imagenes_por_instancia[$config['ID_INSTANCIA']] = $config['VALUE'];
        }
    }

    if (empty($urls_por_instancia)) {
        print_r(json_encode(["response" => "error", "message" => "No hay URLs de instancias configuradas.", "detalles" => ["No se encontró la configuración 'SitioBlogui'."]]));
        return;
    }

    $condiciones = [
        "usuarios.VERIFICADO" => 1,
        "usuarios.ACTIVO" => 1,
        "usuarios.NOTIFICACIONES_EMAIL" => 1,
        "ORDER" => ["usuarios.ID" => "ASC"]
    ];

    // Si hay IDS seleccionados, se aplica el filtro
    if (is_array($ids_seleccionados) && !empty($ids_seleccionados)) {
        // Calcular offset/limit basados en los IDs seleccionados
        $ids_paginados = array_slice($ids_seleccionados, $offset, $tamano_lote);
        
        if (empty($ids_paginados)) {
            print_r(json_encode([
                "enviados" => 0, 
                "errores" => 0, 
                "terminado" => true, 
                "detalles" => []
            ]));
            return;
        }
        
        $condiciones["usuarios.ID"] = $ids_paginados;
    } else {
        // Si NO hay filtro, dr uds paginación normal
        $condiciones["LIMIT"] = [$offset, $tamano_lote];
    }

    $usuarios_lote = $database->select(
        "TBL_CUSTOM_BLOGUI_RECOMENDACIONES_CALCULADAS(recos)",
        ["[><]TBL_CUSTOM_BLOGUI_USUARIOS(usuarios)" => ["recos.ID_USUARIO" => "ID"]],
        [
            "usuarios.ID", 
            "usuarios.NOMBRE", 
            "usuarios.EMAIL", 
            "usuarios.ID_INSTANCIA", 
            "recos.ID_ARTICULO_1", 
            "recos.ID_ARTICULO_2", 
            "recos.ID_ARTICULO_3"
        ],
        $condiciones
    );

    if (empty($usuarios_lote)) {
        print_r(json_encode(["enviados" => 0, "errores" => 0, "terminado" => true, "detalles" => []]));
        return;
    }

    $enviados_exitosos = 0;
    $errores = 0;
    $detalles_error = [];

    function build_profile_url(string $url_sitio_base, ?string $url_base_imagenes_db, ?string $nombre_archivo_foto): string {
        if (empty($nombre_archivo_foto)) {
            return rtrim($url_sitio_base, '/') . '/assets/images/perfil.png';
        }

        if (!empty($url_base_imagenes_db)) {
            return rtrim($url_base_imagenes_db, '/') . '/' . ltrim($nombre_archivo_foto, '/');
        }

        return rtrim($url_sitio_base, '/') . '/assets/images/perfil.png';
    }

    foreach ($usuarios_lote as $usuario) {
        try {
            $id_instancia_usuario = (int)$usuario['ID_INSTANCIA'];
            $user_email = $usuario['EMAIL'];

            if (!isset($urls_por_instancia[$id_instancia_usuario])) {
                $msg = "Para {$user_email}: No se encontró URL para su instancia ({$id_instancia_usuario}).";
                $detalles_error[] = $msg; $errores++; continue;
            }

            $url_sitio = $urls_por_instancia[$id_instancia_usuario];
            $url_base_imagenes = $rutas_imagenes_por_instancia[$id_instancia_usuario] ?? null;
            $base_url_articulo = rtrim($url_sitio, '/') . '/articulo';
            $base_url_imagenes_default = rtrim($url_sitio, '/') . '/assets/images';


            $ids_recomendaciones = array_filter([$usuario['ID_ARTICULO_1'], $usuario['ID_ARTICULO_2'], $usuario['ID_ARTICULO_3']]);
                if (empty($ids_recomendaciones)) {
                   $msg = "Para {$user_email}: No tiene IDs de recomendación asignados.";
                   $detalles_error[] = $msg; $errores++; continue;
                }

            $id_usuario_actual = $usuario['ID'];
            $articulos_detallados = $database->select("TBL_CUSTOM_BLOGUI_ARTICULO(articulo)",
                ["[><]TBL_CUSTOM_BLOGUI_USUARIOS(autor)" => ["articulo.AUTHOR" => "ID"], "[>]TBL_CUSTOM_BLOGUI_CATEGORIA(categoria)" => ["articulo.ID_CATEGORIA" => "ID"]],
                ["articulo.ID", "articulo.TITULO", "articulo.DESCRIPCION", "articulo.CONTENIDO", "articulo.FECHA_PUBLICACION", "articulo.LIKES", "articulo.COMENTARIOS", "articulo.TIEMPO_LECTURA", "articulo.VISTAS", "autor.NOMBRE(AUTOR_NOMBRE)", "autor.USUARIO(AUTOR_USUARIO)", "autor.BIOGRAFIA(AUTOR_BIOGRAFIA)", "autor.FOTO_PERFIL(AUTOR_FOTO_PERFIL)", "categoria.NOMBRE(CATEGORIA_NOMBRE)"],
                ["AND" => [
                    "articulo.ID" => $ids_recomendaciones, 
                    "articulo.STATUS" => 1, 
                    "articulo.ARCHIVADO" => 0,
                    "articulo.AUTHOR[!]" => $id_usuario_actual,     
                ]]
            );

            if (empty($articulos_detallados)) {
                $msg = "Para {$user_email}: Sus IDs (" . implode(',', $ids_recomendaciones) . ") no corresponden a artículos válidos (borrados/archivados).";
                $detalles_error[] = $msg; $errores++; continue;
            }

            $counts_guardados_raw = $database->select("TBL_CUSTOM_BLOGUI_BOOKMARK", ["ID_ARTICULO", "total" => $database->raw("COUNT(ID)")], ["ID_ARTICULO" => $ids_recomendaciones, "GROUP" => "ID_ARTICULO"]);
            $counts_guardados_map = array_column($counts_guardados_raw, 'total', 'ID_ARTICULO');
            $variables_email = [];
            $contador = 1;

            foreach ($articulos_detallados as $articulo) {

                $primer_parrafo = 'Lee más para descubrir...';
                if (!empty($articulo['CONTENIDO']) && preg_match('/<p[^>]*>(.*?)<\/p>/is', $articulo['CONTENIDO'], $matches)) {
                    $texto_completo = htmlspecialchars(trim(strip_tags($matches[1])), ENT_QUOTES, 'UTF-8');
                    $palabras = explode(' ', $texto_completo);
                    $limite_palabras = 25;
                    $primer_parrafo = implode(' ', array_slice($palabras, 0, $limite_palabras)) . (count($palabras) > $limite_palabras ? '...' : '');
                }

                $variables_email['url_' . $contador] = "{$base_url_articulo}?id=" . ($articulo['ID'] ?? '');
                $variables_email['fecha_' . $contador] = date("d M, Y", strtotime($articulo['FECHA_PUBLICACION'] ?? 'now'));
                $variables_email['categoria_' . $contador] = $articulo['CATEGORIA_NOMBRE'] ?? 'General';
                $variables_email['titulo_blogui_' . $contador] = $articulo['TITULO'] ?? 'Artículo recomendado';
                $variables_email['descripcion_' . $contador] = $articulo['DESCRIPCION'] ?? '';
                $variables_email['contenido_' . $contador] = $primer_parrafo;
                $variables_email['profile_picture_' . $contador] =
                    build_profile_url($url_sitio, $url_base_imagenes, $articulo['AUTOR_FOTO_PERFIL'] ?? '');
                $variables_email['nombre_usuario_' . $contador] = $articulo['AUTOR_NOMBRE'] ?? 'Autor';
                $variables_email['usuario_' . $contador] = '@' . ($articulo['AUTOR_USUARIO'] ?? 'blogui');
                $variables_email['descripcion_usuario_' . $contador] = $articulo['AUTOR_BIOGRAFIA'] ?? '';
                $variables_email['tiempo_lectura_' . $contador] = max(1, ceil((float)($articulo['TIEMPO_LECTURA'] ?? 1))) . ' min';
                $variables_email['lecturas_' . $contador] = (string)($articulo['VISTAS'] ?? 0);
                $variables_email['likes_' . $contador] = (string)($articulo['LIKES'] ?? 0);
                $variables_email['comentarios_' . $contador] = (string)($articulo['COMENTARIOS'] ?? 0);
                $contador++;
            }

            while ($contador <= 3) {
                $variables_email['url_' . $contador] = rtrim($url_sitio, '/');
                $variables_email['fecha_' . $contador] = date("d M, Y");
                $variables_email['categoria_' . $contador] = 'Explorar';
                $variables_email['titulo_blogui_' . $contador] = 'Descubre más en Blogui';
                $variables_email['descripcion_' . $contador] = 'Tenemos muchos artículos interesantes esperando por ti.';
                $variables_email['contenido_' . $contador] = 'Haz clic para seguir explorando el contenido que te gusta.';
                $variables_email['profile_picture_' . $contador] = "{$base_url_imagenes_default}/perfil.png";
                $variables_email['nombre_usuario_' . $contador] = 'Blogui';
                $variables_email['usuario_' . $contador] = '@blogui';
                $variables_email['descripcion_usuario_' . $contador] = 'Tu plataforma de contenido favorito.';
                $variables_email['tiempo_lectura_' . $contador] = '-';
                $variables_email['lecturas_' . $contador] = '0';
                $variables_email['likes_' . $contador] = '0';
                $variables_email['comentarios_' . $contador] = '0';
                $contador++;
            }

            $body = ['Messages' => [['From' => ['Email' => 'noreply@clevertechnology.com.mx', 'Name' => "Blogui"],'To' => [['Email' => $user_email]],'TemplateID' => 7368371,'TemplateLanguage' => true,'Subject' => '¡Tenemos nuevos bloguis para ti, ' . ($usuario['NOMBRE'] ?? 'crack') . '!','Variables' => $variables_email]]];
            $response = $mailjet->post(\Mailjet\Resources::$Email, ['body' => $body]);

            if ($response->success() && ($response->getData()['Messages'][0]['Status'] ?? 'error') === 'success') {
                $enviados_exitosos++;
            } else {
                $reason = $response->getReasonPhrase() ?? json_encode($response->getData());
                $msg = "Mailjet falló para {$user_email}: {$reason}";
                $detalles_error[] = $msg; $errores++;
            }

        } catch (Exception $e) {
            $msg = "Excepción crítica procesando a {$usuario['EMAIL']}: " . $e->getMessage();
            $detalles_error[] = $msg; $errores++;
        }
        sleep(1);
    }
    
    $terminado = false;
    if (is_array($ids_seleccionados) && !empty($ids_seleccionados)) {
        // Si hay filtro, verificar si ya procesamos todos los IDs
        $siguiente_offset = $offset + $tamano_lote;
        $terminado = $siguiente_offset >= count($ids_seleccionados);
    } else {
        // Sin filtro se usa la lógica normal
        $terminado = count($usuarios_lote) < $tamano_lote;
    }

    print_r(json_encode(["enviados" => $enviados_exitosos, "errores" => $errores, "pagina_actual" => $pagina, "terminado" => $terminado, "detalles" => $detalles_error]));
});

// =================================================================================
// ENDPOINT PARA ENVÍO MASIVO DE ANUNCIOS IMPORTANTES
// =================================================================================
$router->map('POST', "$entidad/usuarios/verificados/enviar-anuncios-personalizados", function () {
    global $database, $mailjet, $mailjet_resources;
    set_time_limit(0);
    ignore_user_abort(true);
    
    // VALIDACIÓN DE CONFIGURACIÓN DE MAILJET
    if (!isset($mailjet) || !isset($mailjet_resources)) {
        error_log("ERROR: Variables de Mailjet no están configuradas");
        http_response_code(500);
        print_r(json_encode(["response" => "error", "message" => "Configuración de Mailjet no disponible"]));
        return;
    }

    // OBTENER TIPOS DESDE EL PAYLOAD
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    if (!isset($data['tipos']) || !is_array($data['tipos'])) {
        http_response_code(400);
        print_r(json_encode(["response" => "error", "message" => "Se requiere un array de tipos."]));
        return;
    }

    $tipos = $data['tipos'];
    $max_tipos = 5; // Máximo 5 tipos como en el template original
    
    if (count($tipos) > $max_tipos) {
        $tipos = array_slice($tipos, 0, $max_tipos);
    }

    // OBTENER CONFIGURACIONES DE URLS POR INSTANCIA
    $configs = $database->select("TBL_SUPERADMIN_INSTANCIA_CONFIG", 
        ["ID_INSTANCIA", "VALUE"],
        ["KEY" => "SitioBlogui"]
    );
    $urls_por_instancia = [];
    foreach ($configs as $config) {
        $urls_por_instancia[$config['ID_INSTANCIA']] = $config['VALUE'];
    }

    if (empty($urls_por_instancia)) {
        error_log("FATAL: No se encontraron configuraciones con la KEY 'SitioBlogui' en la base de datos.");
        http_response_code(404);
        print_r(json_encode(["response" => "error", "message" => "No hay URLs de instancias configuradas con la KEY 'SitioBlogui'."]));
        return;
    }
    
    // OBTENER USUARIOS VERIFICADOS CON NOTIFICACIONES ACTIVAS
    $usuarios_verificados = $database->select("TBL_CUSTOM_BLOGUI_USUARIOS",
        ["ID", "NOMBRE", "EMAIL", "ID_INSTANCIA"],
        ["VERIFICADO" => 1, "ACTIVO" => 1, "NOTIFICACIONES_EMAIL" => 1]
    );
    
    if (empty($usuarios_verificados)) {
        http_response_code(404);
        print_r(json_encode(["response" => "warning", "message" => "No se encontraron usuarios verificados con notificaciones activas."]));
        return;
    }
    
    // CONFIRMAR INICIO DEL PROCESO
    $num_usuarios = count($usuarios_verificados);
    http_response_code(202);
    print_r(json_encode([
        "response" => "success",
        "message" => "Proceso de anuncios personalizados iniciado. Se enviarán correos a {$num_usuarios} usuarios en segundo plano."
    ]));
    if (function_exists('fastcgi_finish_request')) { fastcgi_finish_request(); }

    // PROCESAR ENVÍO DE ANUNCIOS A CADA USUARIO
    $enviados_exitosos = 0;
    $errores = 0;
    
    foreach ($usuarios_verificados as $usuario) {
        $id_usuario = (int)$usuario['ID'];
        $id_instancia_usuario = (int)$usuario['ID_INSTANCIA'];

        try {
            // VALIDAR URL DE INSTANCIA DEL USUARIO
            if (!isset($urls_por_instancia[$id_instancia_usuario])) {
                error_log("ADVERTENCIA: No se encontró URL para la instancia {$id_instancia_usuario}. Saltando al usuario {$usuario['EMAIL']}.");
                $errores++;
                continue;
            }
            $url_sitio = $urls_por_instancia[$id_instancia_usuario];
            $parsed_url = parse_url($url_sitio);
            $base_url_perfil = ($parsed_url['scheme'] ?? 'https') . '://' . ($parsed_url['host'] ?? '') . '/demo/clevercloud/repo/public';
            
            // PREPARAR VARIABLES PARA EL TEMPLATE DE ANUNCIOS DINÁMICAS
            $variables_email = [
                // VARIABLES PRINCIPALES DEL TEMPLATE
                'badge_title' => '📣 ANUNCIOS IMPORTANTES',
                
                // VARIABLES ADICIONALES PARA PERSONALIZACIÓN
                'nombre_usuario' => $usuario['NOMBRE'],
                'url_sitio' => rtrim($url_sitio, '/'),
                'url_challenge' => rtrim($url_sitio, '/') . '/challenges',
                'url_comunidad' => rtrim($url_sitio, '/') . '/comunidad',
                'url_buscador' => rtrim($url_sitio, '/') . '/buscar',
                'logo_blogui' => "{$base_url_perfil}/logo-blogui.png"
            ];
            
            // AGREGAR CATEGORÍAS DINÁMICAS (máximo 5)
            for ($i = 1; $i <= 5; $i++) {
                $tipo_index = $i - 1;
                if (isset($tipos[$tipo_index])) {
                    $tipo = $tipos[$tipo_index];
                    $variables_email["categoria{$i}_titulo"] = $tipo['emoji_tipo'] . ' ' . $tipo['tipo_personalizado'] . ':';
                    $variables_email["categoria{$i}_descripcion"] = $tipo['descripcion_corta'];
                } else {
                    // Rellenar con valores por defecto si no hay suficientes tipos
                    $variables_email["categoria{$i}_titulo"] = '';
                    $variables_email["categoria{$i}_descripcion"] = '';
                }
            }
            
            // ENVIAR CORREO CON TEMPLATE DE ANUNCIOS
            $body = [
                'Messages' => [[
                    'From' => ['Email' => 'noreply@clevertechnology.com.mx', 'Name' => "Blogui"], 
                    'To' => [['Email' => $usuario['EMAIL']]], 
                    'TemplateID' => 7388209, 
                    'TemplateLanguage' => true, 
                    'Subject' => '¡Anuncios importantes de Blogui, ' . $usuario['NOMBRE'] . '!', 
                    'Variables' => $variables_email
                ]]
            ];
            $response = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            
            // VALIDAR RESPUESTA DEL ENVÍO
            if ($response->success() && ($response->getData()['Messages'][0]['Status'] ?? 'error') === 'success') {
                error_log("Correo de anuncios personalizados enviado exitosamente a: " . $usuario['EMAIL']);
                $enviados_exitosos++;
            } else {
                error_log("FALLO al enviar correo de anuncios a " . $usuario['EMAIL'] . ": " . ($response->getReasonPhrase() ?: json_encode($response->getData())));
                $errores++;
            }

        } catch (Exception $e) {
            error_log("EXCEPCIÓN al procesar usuario " . $usuario['EMAIL'] . ": " . $e->getMessage());
            $errores++;
        }
        
        // Pausa de 1 segundo entre envíos para evitar rate limiting
        sleep(1);
    }
    
    // REGISTRAR RESULTADO FINAL DEL PROCESO
    error_log("Proceso de anuncios personalizados completado. Exitosos: {$enviados_exitosos}, Errores: {$errores}");
    
}, $entidad . "_enviar_anuncios_personalizados");

// ================== ENDPOINTS PARA GESTIÓN DE GANADORES DE CHALLENGES ===========================

/*
 * endpoint: GET /private/custom-blogui/challenge_ganadores/
 * params: id_challenge (opcional, si se envía filtra por challenge)
 * output: objeto JSON con los ganadores
*/

$router->map('GET', "$entidad/challenge_ganadores/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_challenge = isset($_REQUEST["id_challenge"]) ? $_REQUEST["id_challenge"] : null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_challenge, &$ganadores)
    {
        $where = [
            "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_INSTANCIA" => $INSTANCIA,
            "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ARCHIVADO" => 0
        ];

        if($id_challenge)
        {
            $where["TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_CHALLENGE"] = $id_challenge;
        }

        $ganadores = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES",
            [
                "[>]TBL_CUSTOM_BLOGUI_CHALLENGES" => ["ID_CHALLENGE" => "ID"],
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_USUARIO" => "ID"],
                "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_BLOGUI" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_CHALLENGE",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_USUARIO",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.ID_BLOGUI",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.LUGAR",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.PUESTO_NOMBRE",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.PREMIO",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.NOTAS",
                "TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.FECHA_CREACION",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TITULO(CHALLENGE_TITULO)",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TAG(CHALLENGE_TAG)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE(USUARIO_NOMBRE)",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO(USUARIO_USERNAME)",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO(BLOGUI_TITULO)"
            ],
            [
                "AND" => $where,
                "ORDER" => ["TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES.LUGAR" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000007 | ".$error_info[1];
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
                        "message" => "Se han obtenido los ganadores correctamente",
                        "data" => $ganadores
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
                                    "RUTA_SERVICIO" => "GET::/challenge_ganadores/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."_get_challenge_ganadores");

/*
 * endpoint: POST /private/custom-blogui/challenge_ganadores/insert/
 * input: objeto JSON con los datos del ganador
 * output: objeto JSON con el resultado de la operación
*/

$router->map('POST', "$entidad/challenge_ganadores/insert/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID_CHALLENGE", "ID_USUARIO", "ID_BLOGUI", "LUGAR", "PUESTO_NOMBRE", "PREMIO", "NOTAS"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $insert_ganador = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_ganador, &$columnas_permitidas, &$other_returns)
    {
        $keys = array_keys($insert_ganador);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000008 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite insertar";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        $existe_challenge = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGES",
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $insert_ganador["ID_CHALLENGE"]
            ]
        );

        if(!$existe_challenge)
        {
            $codigo_error = "ERR-000000009 | Challenge no encontrado";
            $mensaje_error = "No existe un challenge con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $insert_ganador["ID_INSTANCIA"] = $INSTANCIA;
        $insert_ganador["USUARIO_CREACION"] = $USUARIO;

        // Insertar ganador
        $data_insert = $database->insert("TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES", $insert_ganador);
        $error_info = $database->error();
        if($error_info[2]) {
            $codigo_error = "BD-000000008";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $id_ganador = $database->id();

        // ============================================
        // Marcar artículo como DESTACADO si tiene ID_BLOGUI
        // ============================================
        if(isset($insert_ganador["ID_BLOGUI"]) && $insert_ganador["ID_BLOGUI"] && $insert_ganador["ID_BLOGUI"] != '')
        {
            $database->update("TBL_CUSTOM_BLOGUI_ARTICULO",
                [
                    "DESTACADO" => 1
                ],
                [
                    "ARCHIVADO" => 0,
                    "ID" => $insert_ganador["ID_BLOGUI"]
                ]
            );
        }

        // ============================================
        // Crear notificación tipo challenge-podium
        // ============================================
        $notificacion_data = [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $insert_ganador["ID_USUARIO"],
            "TIPO" => "challenge-podium",
            "ID_CHALLENGE" => $insert_ganador["ID_CHALLENGE"],
            "NUEVA" => 1,
            "VISTO" => 0,
        ];

        if(isset($insert_ganador["ID_BLOGUI"]) && $insert_ganador["ID_BLOGUI"] && $insert_ganador["ID_BLOGUI"] != '')
        {
            $notificacion_data["ID_ARTICLE"] = $insert_ganador["ID_BLOGUI"];
        }

        $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", $notificacion_data);

        $other_returns["inserted_id"] = $id_ganador;
        return true;
    }, true);

    if(!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Ganador asignado correctamente!",
            "message" => "Se ha asignado el ganador y notificado exitosamente",
            "data" => $other_returns
        ];
    } else {
        include_once "errores_genericos.php"; 
    }

    print_r(json_encode($response));
}, $entidad."_insert_challenge_ganador");

/*
 * endpoint: PUT /private/custom-blogui/challenge_ganadores/update/
 * input: objeto JSON con los campos a actualizar
 * output: objeto JSON con el resultado de la operación
*/

$router->map('PUT', "$entidad/challenge_ganadores/update/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $columnas_permitidas = ["ID", "ID_CHALLENGE", "ID_USUARIO", "ID_BLOGUI", "LUGAR", "PUESTO_NOMBRE", "PREMIO", "NOTAS"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_objeto = file_get_contents("php://input");
    $update_ganador = json_decode($json_objeto, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_ganador, &$columnas_permitidas ,&$other_returns)
    {
        if(!isset($update_ganador["ID"]))
        {
            $codigo_error = "ERR-000000010 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $keys = array_keys($update_ganador);
        if(array_diff($keys, $columnas_permitidas))
        {
            $codigo_error = "ERR-000000011 | Campo(s) no permitidos en el payload";
            $mensaje_error = "Se encontraron campos que no existen o no se permite actualizarlos";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $other_returns["diff"] = array_diff($keys, $columnas_permitidas);
            return false;
        }

        // Verificar existencia del registro actual
        $ganador_actual = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES", [
            "ID_CHALLENGE",
            "ID_USUARIO",
            "ID_BLOGUI"
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID" => $update_ganador["ID"]
        ]);

        if(!$ganador_actual)
        {
            $codigo_error = "ERR-000000012 | Registro no encontrado";
            $mensaje_error = "No existe un ganador con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_ganador["USUARIO_ACTUALIZACION"] = $USUARIO;

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES",
            $update_ganador,
            [
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0,
                "ID" => $update_ganador["ID"]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BD-000000009 | ". $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            $other_returns["query"] = $database->last();
            return false;
        }

        $other_returns["count"] = $data_update->rowCount();

        // ============================================
        // Manejar DESTACADO del artículo
        // ============================================
        if(isset($update_ganador["ID_BLOGUI"]))
        {
            $id_blogui_anterior = $ganador_actual["ID_BLOGUI"];
            $id_blogui_nuevo = $update_ganador["ID_BLOGUI"];

            // Si cambió el ID_BLOGUI o se quitó
            if($id_blogui_anterior != $id_blogui_nuevo)
            {
                // Desmarcar artículo anterior si existía
                if($id_blogui_anterior && $id_blogui_anterior != '')
                {
                    $database->update("TBL_CUSTOM_BLOGUI_ARTICULO",
                        [
                            "DESTACADO" => 0
                        ],
                        [
                            "ARCHIVADO" => 0,
                            "ID" => $id_blogui_anterior
                        ]
                    );
                }

                // Marcar nuevo artículo como DESTACADO si existe
                if($id_blogui_nuevo && $id_blogui_nuevo != '')
                {
                    $database->update("TBL_CUSTOM_BLOGUI_ARTICULO",
                        [
                            "DESTACADO" => 1
                        ],
                        [
                            "ARCHIVADO" => 0,
                            "ID" => $id_blogui_nuevo
                        ]
                    );
                }

                // Actualizar notificación challenge-podium con nuevo ID_ARTICLE
                $update_notificacion = [];
                if($id_blogui_nuevo && $id_blogui_nuevo != '')
                {
                    $update_notificacion["ID_ARTICLE"] = $id_blogui_nuevo;
                }
                else
                {
                    $update_notificacion["ID_ARTICLE"] = null;
                }

                $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                    $update_notificacion,
                    [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_USUARIO" => $update_ganador["ID_USUARIO"],
                        "TIPO" => "challenge-podium",
                        "ID_CHALLENGE" => $ganador_actual["ID_CHALLENGE"],
                        "ARCHIVADO" => 0
                    ]
                );
            }
        }

        // ============================================
        //  Enviar notificación al nuevo ganador
        // ============================================
        if(isset($update_ganador["ID_USUARIO"]) && $update_ganador["ID_USUARIO"] != $ganador_actual["ID_USUARIO"])
        {
            $nuevo_usuario = $update_ganador["ID_USUARIO"];
            $challenge_id = $ganador_actual["ID_CHALLENGE"];

            // Evitar duplicados
            $existe_notificacion = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_USUARIO" => $nuevo_usuario,
                "FROM_USER" => $USUARIO,
                "TIPO" => "challenge-podium",
                "ID_CHALLENGE" => $challenge_id
            ]);

            if(!$existe_notificacion)
            {
                $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_USUARIO" => $nuevo_usuario,
                    "FROM_USER" => $USUARIO,
                    "NUEVA" => 1,
                    "VISTO" => 0,
                    "TIPO" => "challenge-podium",
                    "ID_CHALLENGE" => $challenge_id,
                    "FECHA_CREACION" => date("Y-m-d H:i:s"),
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
            "message" => "Se ha actualizado el ganador exitosamente",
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
                    "RUTA_SERVICIO" => "PUT::/challenge_ganadores/update/",
                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
                "message" => "No se pudo actualizar la información <br><br> 
                    <b> Contacte a su administrador o soporte y facilite el 
                    <u>número de seguimiento: </u> 
                    <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
            ];
        }
        else
        {
            $response = [
                "response" => "error",
                "title" => "No se pudo actualizar la información",
                "message" => "No se pudo actualizar la información. 
                    <br> CODIGO: <b>".$codigo_error."</b> 
                    <br>Mensaje: <b>".$mensaje_error."</b>
                    <br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
            ];
        }
    }

    print_r(json_encode($response));
}, $entidad."_update_challenge_ganador");

/*
 * endpoint: DELETE /private/custom-blogui/challenge_ganadores/delete/
 * params: id
 * output: objeto JSON con el resultado del borrado lógico
*/

$router->map('DELETE', "$entidad/challenge_ganadores/delete/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];
    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        // Verificar existencia
        $ganador = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES", [
            "ID_CHALLENGE",
            "ID_USUARIO",
            "ID_BLOGUI"
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0,
            "ID" => $id
        ]);

        if(!$ganador) {
            $codigo_error = "ERR-000000013";
            $mensaje_error = "No existe un ganador con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        // Borrado lógico
        $database->update("TBL_CUSTOM_BLOGUI_CHALLENGE_GANADORES", [
            "ARCHIVADO" => 1,
            "USUARIO_ACTUALIZACION" => $USUARIO
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id
        ]);

        $error_info = $database->error();
        if($error_info[2]) {
            $codigo_error = "BD-000000010";
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // ============================================
        // Desmarcar artículo como DESTACADO si tiene ID_BLOGUI
        // ============================================
        if(isset($ganador["ID_BLOGUI"]) && $ganador["ID_BLOGUI"] && $ganador["ID_BLOGUI"] != '')
        {
            $database->update("TBL_CUSTOM_BLOGUI_ARTICULO",
                [
                    "DESTACADO" => 0
                ],
                [
                    "ARCHIVADO" => 0,
                    "ID" => $ganador["ID_BLOGUI"]
                ]
            );
        }

        // ============================================
        // Archivar notificación asociada (borrado lógico)
        // ============================================
        $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", [
            "ARCHIVADO" => 1
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $ganador["ID_USUARIO"],
            "TIPO" => "challenge-podium",
            "ID_CHALLENGE" => $ganador["ID_CHALLENGE"],
            "ARCHIVADO" => 0
        ]);

        $other_returns["count"] = 1;
        return true;
    }, true);

    if(!$mensaje_error) {
        $response = [
            "response" => "success",
            "title" => "¡Ganador eliminado correctamente!",
            "message" => "Se eliminó el ganador y su notificación asociada",
            "data" => $other_returns
        ];
    } else {
        include_once "errores_genericos.php"; // reutiliza tu manejo de errores
    }

    print_r(json_encode($response));
}, $entidad."_delete_challenge_ganador");

/*
 * endpoint: GET /private/custom-blogui/challenges_finalizados/
 * output: objeto JSON con los challenges finalizados
*/

$router->map('GET', "$entidad/challenges_finalizados/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$challenges)
    {
        $challenges = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGES",
            [
                "[>]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TITULO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.TAG",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_INICIO",
                "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN",
                "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(CATEGORIA_NOMBRE)"
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_INSTANCIA" => $INSTANCIA,
                    "TBL_CUSTOM_BLOGUI_CHALLENGES.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO" => "finalizado"
                ],
                "ORDER" => ["TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN" => "DESC"]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000011 | ".$error_info[1];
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
                        "message" => "Se han obtenido los challenges finalizados",
                        "data" => $challenges
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo obtener la información",
                        "message" => "Error al obtener challenges finalizados"
                    ];
    }

    print_r(json_encode($response));
}, $entidad."_get_challenges_finalizados");

/*
 * endpoint: GET /private/custom-blogui/challenge_participantes/
 * params: id_challenge
 * output: objeto JSON con los participantes del challenge
*/

$router->map('GET', "$entidad/challenge_participantes/", function(){
    global $database, $INSTANCIA;

    $id_challenge = $_REQUEST["id_challenge"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_challenge, &$participantes)
    {
        $participantes = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_USUARIO" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_USUARIOS.ID",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO"
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES.ID_CHALLENGE" => $id_challenge,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES.ESTADO_INSCRIPCION" => "activa"
                ],
                "ORDER" => ["TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE" => "ASC"]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000012 | ".$error_info[1];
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
                        "data" => $participantes
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "message" => "Error al obtener participantes"
                    ];
    }

    print_r(json_encode($response));
}, $entidad."_get_challenge_participantes");

/*
 * endpoint: GET /private/custom-blogui/challenge_publicaciones_usuario/
 * params: id_challenge, id_usuario
 * output: objeto JSON con las publicaciones del usuario en el challenge
*/

$router->map('GET', "$entidad/challenge_publicaciones_usuario/", function(){
    global $database, $INSTANCIA;

    $id_challenge = $_REQUEST["id_challenge"];
    $id_usuario = $_REQUEST["id_usuario"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_challenge, $id_usuario, &$publicaciones)
    {
        $publicaciones = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
            [
                "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_BLOGUI" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_ARTICULO.ID",
                "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO",
                "TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION"
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_CHALLENGE" => $id_challenge,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_USUARIO" => $id_usuario,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0
                ],
                "ORDER" => ["TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION" => "DESC"]
            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000013 | ".$error_info[1];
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
                        "data" => $publicaciones
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "message" => "Error al obtener publicaciones"
                    ];
    }

    print_r(json_encode($response));
}, $entidad."_get_challenge_publicaciones_usuario");

/*
 * endpoint: GET /private/custom-blogui/challenge_participantes_detalle/
 * params: id_challenge
 * output: objeto JSON con los participantes del challenge con sus publicaciones y estadísticas
*/

$router->map('GET', "$entidad/challenge_participantes_detalle/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id_challenge = isset($_REQUEST["id_challenge"]) ? $_REQUEST["id_challenge"] : null;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_challenge, &$participantes)
    {
        if(!$id_challenge)
        {
            $codigo_error = "ERR-000000014 | Falta parámetro id_challenge";
            $mensaje_error = "El endpoint requiere el parámetro id_challenge";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $inscripciones = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            [
                "[>]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_USUARIO" => "ID"]
            ],
            [
                "TBL_CUSTOM_BLOGUI_USUARIOS.ID",
                "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE",
                "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO"
            ],
            [
                "AND" => [
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES.ID_CHALLENGE" => $id_challenge,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES.ARCHIVADO" => 0,
                    "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES.ESTADO_INSCRIPCION" => "activa"
                ],
                "ORDER" => ["TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE" => "ASC"]
            ]
        );

        $participantes = [];
        foreach($inscripciones as $inscripcion)
        {
            $id_usuario = $inscripcion["ID"];
            $publicacion = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
                [
                    "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => ["ID_BLOGUI" => "ID"]
                ],
                [
                    "TBL_CUSTOM_BLOGUI_ARTICULO.ID(BLOGUI_ID)",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.TITULO(BLOGUI_TITULO)",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.LIKES",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.COMENTARIOS",
                    "TBL_CUSTOM_BLOGUI_ARTICULO.VISTAS"
                ],
                [
                    "AND" => [
                        "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_CHALLENGE" => $id_challenge,
                        "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_USUARIO" => $id_usuario,
                        "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ARCHIVADO" => 0,
                        "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0
                    ],
                    "ORDER" => ["TBL_CUSTOM_BLOGUI_ARTICULO.FECHA_CREACION" => "DESC"],
                    "LIMIT" => 1
                ]
            );

            $participante = [
                "ID" => (int)$inscripcion["ID"],
                "NOMBRE" => $inscripcion["NOMBRE"],
                "USUARIO" => $inscripcion["USUARIO"],
                "BLOGUI_ID" => $publicacion && $publicacion["BLOGUI_ID"] ? (int)$publicacion["BLOGUI_ID"] : null,
                "BLOGUI_TITULO" => $publicacion && $publicacion["BLOGUI_TITULO"] ? $publicacion["BLOGUI_TITULO"] : null,
                "LIKES" => $publicacion && $publicacion["LIKES"] ? (int)$publicacion["LIKES"] : 0,
                "COMENTARIOS" => $publicacion && $publicacion["COMENTARIOS"] ? (int)$publicacion["COMENTARIOS"] : 0,
                "VISTAS" => $publicacion && $publicacion["VISTAS"] ? (int)$publicacion["VISTAS"] : 0
            ];

            $participantes[] = $participante;
        }

        $error_info = $database->error();
        if($error_info[2])
        {
           $codigo_error = "BD-000000014 | ".$error_info[1];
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
                        "message" => "Se han obtenido los participantes correctamente",
                        "data" => $participantes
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
                                    "RUTA_SERVICIO" => "GET::/challenge_participantes_detalle/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
}, $entidad."_get_challenge_participantes_detalle");

/*
 * endpoint: POST /private/custom-blogui/challenge_email_anuncio/
 * params: id_challenge, hashtag, usuarios (opcional), pagina (opcional)
 * output: JSON compatible con pruebas y envío masivo por lotes
*/

$router->map('POST', "$entidad/challenge_email_anuncio/", function() {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    @date_default_timezone_set('America/Mexico_City');
    set_time_limit(0);
    ignore_user_abort(true);

    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    // === Validación ===
    if (!isset($data['id_challenge']) && !isset($data['hashtag'])) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Falta id_challenge o hashtag"]);
        return;
    }

    $id_challenge = (int)($data['id_challenge'] ?? 0);
    $hashtag      = $data['hashtag'] ?? null;

    // usuarios seleccionados (pruebas o masivo)
    $usuarios_ids = $data['usuarios'] ?? null;

    // página del envío masivo
    $pagina = isset($data['pagina']) ? max(1, intval($data['pagina'])) : 1;

    $tamaño_lote = 3; 

    $base_url = $data["BASE_URL"] ?? "https://blogui.com";


    // === Obtener challenge ===
    $challenge = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGES", [
        "TITULO", "FECHA_FIN", "TAG", "IMAGEN", "REGLAS",
        "CRITERIOS_EVALUACION", "DESCRIPCION"
    ], [
        "ID_INSTANCIA" => $INSTANCIA,
        "OR" => [
            "ID" => $id_challenge,
            "TAG" => $hashtag
        ]
    ]);

    if (!$challenge) {
        echo json_encode(["status" => "error", "message" => "Challenge no encontrado"]);
        return;
    }

    // === Reposerver ===
    $host = $_SERVER['HTTP_HOST'];
    if (strpos($host, 'dev') !== false) {
        $reposerver = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo";
    } elseif (strpos($host, 'testing') !== false) {
        $reposerver = "https://demo.clevercloudapp.com/repo";
    } else {
        $reposerver = "https://demo.clevercloudapp.com/repo";
    }

    // Variables finales del challenge
    $imagen_challenge = $reposerver . "/public/" . $challenge["IMAGEN"];
    $titulo_challenge = $challenge["TITULO"];
    $hashtag_ch       = $challenge["TAG"];
    $reglas           = $challenge["REGLAS"];
    $descripcion      = $challenge["DESCRIPCION"];
    $criterios        = $challenge["CRITERIOS_EVALUACION"];


    // === Obtener usuarios ===
    if ($usuarios_ids && is_array($usuarios_ids)) {
        // solo seleccionados (pruebas o envío masivo)
        $usuarios_full = $database->select("TBL_CUSTOM_BLOGUI_USUARIOS", [
            "ID", "EMAIL", "NOMBRE"
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $usuarios_ids
        ]);
    } else {
        // modo normal (todos)
        $usuarios_full = $database->select("TBL_CUSTOM_BLOGUI_USUARIOS", [
            "ID", "EMAIL", "NOMBRE"
        ], [
            "ID_INSTANCIA" => $INSTANCIA,
            "VERIFICADO" => 1,
            "ACTIVO" => 1,
            "NOTIFICACIONES_EMAIL" => 1
        ]);
    }

    if (empty($usuarios_full)) {
        echo json_encode(["status" => "warning", "message" => "No hay usuarios destinatarios"]);
        return;
    }


    // === PAGINADO PARA ENVÍO MASIVO ===
    $total_usuarios = count($usuarios_full);
    $total_paginas = ceil($total_usuarios / $tamaño_lote);

    // slice del lote actual
    $offset = ($pagina - 1) * $tamaño_lote;
    $usuarios_lote = array_slice($usuarios_full, $offset, $tamaño_lote);


    // === Variables de envío ===
    $enviados = 0;
    $erroresCount = 0;
    $detalles = [];


    // === Enviar lote ===
    foreach ($usuarios_lote as $u) {
        try {
            $body = [
                'Messages' => [
                    [
                        'From' => [
                            'Email' => 'noresponder@blogui.com',
                            'Name'  => "Blogui",
                        ],
                        'To' => [[ 'Email' => $u["EMAIL"] ]],
                        'TemplateID'       => 7468167,
                        'TemplateLanguage' => true,
                        'Subject'          => "¡Nuevo Challenge! - " . $titulo_challenge,
                        'Variables'        => [
                            'encabezado'        => "🎉¡Nuevo Blogui Challenge!",
                            'imagen_challenge'  => $imagen_challenge,
                            'nombre_challenge'  => $titulo_challenge,
                            'hashtag'           => $hashtag_ch,
                            'reglas'            => $reglas,
                            'criterios'         => $criterios,
                            'descripcion'       => $descripcion,
                            'link_challenge'    => "{$base_url}/challenges?share={$id_challenge}",
                            'boton_texto'       => "Participar Ahora",
                            'mensaje_footer'    => "¡Exprésate y forma parte del challenge!"
                        ],
                    ]
                ]
            ];

            $response = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $result = $response->getData()['Messages'][0] ?? null;

            if ($result && $result['Status'] === 'success') {
                $enviados++;
                $detalles[] = [
                    "usuario" => $u["EMAIL"],
                    "mensaje" => "Enviado correctamente"
                ];
            } else {
                $erroresCount++;
                $detalles[] = [
                    "usuario" => $u["EMAIL"],
                    "mensaje" => "Falló el envío"
                ];
            }

            usleep(400000); // 0.4s por correo = 2.5 correos/seg
        } catch (Exception $e) {
            $erroresCount++;
            $detalles[] = [
                "usuario" => $u["EMAIL"],
                "mensaje" => "Error: " . $e->getMessage()
            ];
        }
    }


    // === Respuesta por lote ===
    echo json_encode([
        "status" => "success",
        "pagina" => $pagina,
        "total_paginas" => $total_paginas,
        "total" => count($usuarios_lote),
        "enviados" => $enviados,
        "errores" => $erroresCount,
        "detalles" => $detalles,
        "terminado" => ($pagina >= $total_paginas)
    ]);
    return;
});

/*
 * endpoint: GET /private/blogui/challenge_email/
 * output: objeto JSON con el resultado del envío de recordatorios
*/
$router->map('GET', "$entidad/challenge_email/", function(){
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    @date_default_timezone_set('America/Mexico_City');
    $ahora = date('Y-m-d H:i:s');

    // Buscar inscripciones que ya deberían recibir recordatorio
    $inscripciones = $database->select("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", [
        "ID_CHALLENGE",
        "ID_USUARIO"
    ], [
        "AND" => [
            "FECHA_RECORDATORIO[!]" => null,         //Excluye los ya enviados
            "FECHA_RECORDATORIO[<=]" => $ahora,
            "ESTADO_INSCRIPCION" => "activa",
            "ARCHIVADO" => 0
        ]
    ]);

    $enviados = 0;
    $omitidos = 0;
    $errores  = [];

    foreach ($inscripciones as $i) {
        $id_usuario   = $i["ID_USUARIO"];
        $id_challenge = $i["ID_CHALLENGE"];

        // --- Verificar si el usuario ya publicó ---
        $ya_publico = $database->has("TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES", [
            "AND" => [
                "ID_USUARIO"   => $id_usuario,
                "ID_CHALLENGE" => $id_challenge,
                "ESTADO"       => "publicado",
                "ARCHIVADO"    => 0
            ]
        ]);

        if ($ya_publico) {
            $omitidos++;
            continue;
        }

        // --- Obtener info del usuario ---
        $usuario = $database->get("TBL_CUSTOM_BLOGUI_USUARIOS", ["EMAIL", "NOMBRE"], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID" => $id_usuario,
            "NOTIFICACIONES_EMAIL" => 1
        ]);

        if (!$usuario || empty($usuario['EMAIL'])) {
            $errores[] = [
                "usuario" => $id_usuario,
                "motivo"  => "sin email válido o notificaciones desactivadas"
            ];
            continue;
        }

        // --- Obtener info del challenge ---
        $challenge = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGES", [
            "TITULO", "FECHA_FIN", "TAG", "IMAGEN","REGLAS","CRITERIOS_EVALUACION"
        ], [
            "ID" => $id_challenge,
            "ID_INSTANCIA" => $INSTANCIA,
            "ESTADO" => "activo",
            "ARCHIVADO" => 0
        ]);

        if (!$challenge) {
            $errores[] = [
                "usuario" => $id_usuario,
                "motivo"  => "challenge no encontrado"
            ];
            continue;
        }

        // --- Determinar repo según entorno ---
        $host = $_SERVER['HTTP_HOST'];
        if (strpos($host, 'dev') !== false) {
            $reposerver = "https://dev.clevertechnology.com.mx/demo/clevercloud/repo";
        } elseif (strpos($host, 'testing') !== false) {
            $reposerver = "https://demo.clevercloudapp.com/repo";
        } else {
            $reposerver = "https://demo.clevercloudapp.com/repo";
        }

        // --- Preparar datos del correo ---
        $email_receptor = $usuario["EMAIL"];
        $usuario_nombre = $usuario["NOMBRE"];
        $imagen_challenge = $reposerver . "/public/" . $challenge["IMAGEN"];
        $reglas = $challenge["REGLAS"];
        $criterios = $challenge["CRITERIOS_EVALUACION"];
        $titulo_challenge = $challenge["TITULO"];
        $hashtag = $challenge["TAG"];
        $fecha_fin = date("d/m/Y", strtotime($challenge["FECHA_FIN"]));

        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noresponder@blogui.com',
                        'Name'  => "Blogui",
                    ],
                    'To' => [
                        [ 'Email' => $email_receptor ]
                    ],
                    'TemplateID'       => 7468167, 
                    'TemplateLanguage' => true,
                    'Subject'          => "BloguiChallenge",
                    'Variables'        => [
                        'encabezado'        => "¡Recuerda participar!",
                        'imagen_challenge'  => $imagen_challenge,
                        'nombre_challenge'  => $titulo_challenge,
                        'hashtag'           => $hashtag,
                        'reglas'            => $reglas,
                        'criterios'         => $criterios,
                        'descripcion'       => "Han pasado 3 días desde que te inscribiste, ¡Aún puedes publicar tu Blogui sobre este tema!",
                        'link_challenge'    => "https://blogui.com/crear-articulo",
                        'boton_texto'       => "Escribir mi Blogui",
                        'mensaje_footer'    => "Tu voz cuenta, ¡No dejes pasar la oportunidad!"
                    ],
                ]
            ]
        ];

        // --- Envío del correo ---
        try {
            $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
            $envio_response = $email_result->getData()['Messages'][0];

            if ($envio_response['Status'] === 'success') {
                $enviados++;
                // Desactivar FECHA_RECORDATORIO para no reenviar
                $database->update("TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES", [
                "FECHA_RECORDATORIO" => null
                ], ["ID_USUARIO" => $id_usuario, "ID_CHALLENGE" => $id_challenge]);
            } else {
                $errores[] = [
                    "usuario" => $id_usuario,
                    "motivo"  => "fallo envío",
                    "detalle" => $envio_response
                ];
            }
        } catch (Exception $e) {
            $errores[] = [
                "usuario" => $id_usuario,
                "motivo"  => "excepción",
                "detalle" => $e->getMessage()
            ];
        }
    }

    echo json_encode([
        "status"    => "ok",
        "total"     => count($inscripciones),
        "enviados"  => $enviados,
        "omitidos"  => $omitidos,
        "errores"   => $errores
    ]);
});

//===========================Sugerencias de categorias==========================
$router->map('GET',"$entidad/get_all_sugerencias_categorias/",function(){
    global $database, $INSTANCIA;

    //Parametros
    $filtro = isset($_GET["filtro"])?strtoupper(trim($_GET["filtro"])): "PENDIENTE";

    $where = [
        "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS.ID_INSTANCIA" => $INSTANCIA
    ];

    //validacion de filtro
    if (in_array($filtro,["PENDIENTE","APROBADO","RECHAZADO"])) {
        $where["TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS.ESTATUS"] = $filtro;
    }

    $sugerencias = $database->select(
        "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS",
        [
            "[<]TBL_CUSTOM_BLOGUI_USUARIOS" => ["ID_USUARIO" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS.ID",
            "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS.NOMBRE (NOMBRE_CATEGORIA)",
            "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS.MOTIVO",
            "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS.ESTATUS",
            "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS.FECHA_CREACION",
            "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS.ID_USUARIO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.USUARIO",
            "TBL_CUSTOM_BLOGUI_USUARIOS.NOMBRE (NOMBRE_USUARIO)"
        ],
        array_merge($where,[
            "ORDER" => ["TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS.FECHA_CREACION" => "DESC"]
        ])
    );

    if($database->error()[2]){
        $response = [
            "response" => "error",
            "message"  => "MySQL Error:" . $database->error()[2],
            "query"    => $database->last()
        ];

        print_r(json_encode($response));
        die();
    }

    $response= [
        "response" => "success",
        "message" => "sugerencias obtenidas correctamente",
        "total" => count($sugerencias),
        "data" =>$sugerencias
    ];

    print_r(json_encode($response));

}, $entidad . "_get_all_sugerencias_categorias");

$router->map('PUT', "$entidad/update_sugerencia_categoria/", function () {
    global $database, $INSTANCIA;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    // Validaciones básicas
    if (empty($data["ID"]) || empty($data["ESTATUS"])) {
        $response = [
            "response" => "error",
            "message" => "El ID y el ESTATUS son obligatorios"
        ];
        print_r(json_encode($response));
        die();
    }

    $id = intval($data["ID"]);
    $estatus = strtoupper(trim($data["ESTATUS"]));

    // Validar que el estatus sea válido
    if (!in_array($estatus, ["PENDIENTE", "APROBADO", "RECHAZADO"])) {
        $response = [
            "response" => "error",
            "message" => "Estatus inválido. Solo se permiten: PENDIENTE, APROBADO o RECHAZADO"
        ];
        print_r(json_encode($response));
        die();
    }

    // Buscar sugerencia existente
    $sugerencia = $database->get("TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS", "*", [
        "ID" => $id,
        "ID_INSTANCIA" => $INSTANCIA
    ]);

    if (!$sugerencia) {
        $response = [
            "response" => "error",
            "message" => "No se encontró la sugerencia especificada"
        ];
        print_r(json_encode($response));
        die();
    }

    // Actualizar estatus
    $database->update(
        "TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS",
        ["ESTATUS" => $estatus],
        ["ID" => $id]
    );

    if ($database->error()[2]) {
        $response = [
            "response" => "error",
            "message" => "MySQL Error: " . $database->error()[2],
            "query" => $database->last()
        ];
        print_r(json_encode($response));
        die();
    }

    // Si fue aprobada, insertar automáticamente en categorías
    if ($estatus === "APROBADO") {
        $nuevo_nombre = $sugerencia["NOMBRE"];
        $id_categoria_creada = null;

        $existe_categoria = $database->has("TBL_CUSTOM_BLOGUI_CATEGORIA", [
            "NOMBRE" => $nuevo_nombre,
        ]);

        if (!$existe_categoria) {
            // No existe -> se inserta
            $database->insert("TBL_CUSTOM_BLOGUI_CATEGORIA", [
                "NOMBRE" => $nuevo_nombre,
                "FECHA_CREACION" => date("Y-m-d H:i:s"),
            ]);

            if ($database->error()[2]) {
                $response = [
                    "response" => "error",
                    "message" => "Error al insertar en la tabla de categorías: " . $database->error()[2],
                    "query" => $database->last()
                ];
                print_r(json_encode($response));
                die();
            }
                
            $id_categoria_creada = $database->id();

            $articulo_publicado = false;
            if(!empty($sugerencia["ID_ARTICULO"])){
                $articulo = $database->get(
                    "TBL_CUSTOM_BLOGUI_ARTICULO",[
                        "STATUS",
                        "AUTHOR"
                    ],[
                        "ID" => $sugerencia["ID_ARTICULO"],
                        "ARCHIVADO" => 0
                    ]);

                    if ($articulo && intval($articulo["STATUS"]) === 1) {
                        $articulo_publicado = true;
                    }
            }



                // Notificacion para el usuario que creo la categoria
                $database->insert(
                "TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                [
                    "ID_USUARIO"   => $sugerencia["ID_USUARIO"],
                    "ID_INSTANCIA" => $INSTANCIA,
                    "NUEVA"        => 1,
                    "VISTO"        => 0,
                    "FROM_USER"    => $sugerencia["ID_USUARIO"],
                    "TIPO"         => "approved-category",
                    "ID_ARTICLE"   => null,
                    "FROM_ARTICLE" => !empty($sugerencia["ID_ARTICULO"]) ? $sugerencia["ID_ARTICULO"] : null,
                    "ID_COMMENT"   => null,
                    "ID_SUGGESTION"   => $id_categoria_creada,
                    "ARCHIVADO"    => 0
                    ]
                );

                // Obtener seguidores del usuario creador
                if ($articulo_publicado) {
                    $seguidores = $database->select(
                        "TBL_CUSTOM_BLOGUI_FOLLOWER",
                        ["ID_FOLLOWER"],
                        [
                            "ID_USUARIO" => $sugerencia["ID_USUARIO"],
                            "ARCHIVADO" => 0
                        ],
                        [
                            "ORDER" => ["FECHA_CREACION" => "DESC"],
                            "LIMIT" => 10
                        ]
                    );

                    // Notificaciones para los seguidores
                    foreach ($seguidores as $seguidor) {
                        $database->insert(
                            "TBL_CUSTOM_BLOGUI_NOTIFICACIONES",
                            [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_USUARIO" => $seguidor["ID_FOLLOWER"],
                                "FROM_USER" => $sugerencia["ID_USUARIO"],
                                "TIPO" => "follower-new-category",
                                "NUEVA" => 1,
                                "VISTO" => 0,
                                "ID_SUGGESTION" => $id_categoria_creada,
                                "FROM_ARTICLE" => $sugerencia["ID_ARTICULO"],
                                "ARCHIVADO" =>0
                            ]
                        );
                    }
                }
            

            
            $insert_msg = "Categoría creada exitosamente.";
        } else {
            $insert_msg = "La categoría ya existía, se marcó como aprobada sin duplicar.";
        }

        // Actualizar artículo solo si ACTUALIZAR_ARTICULO = 1 y ARTICULO_ACTUALIZADO = 0
        if ($sugerencia["ACTUALIZAR_ARTICULO"] == 1 && !empty($sugerencia["ID_ARTICULO"]) && $sugerencia["ARTICULO_ACTUALIZADO"] != 1) {
            $database->update("TBL_CUSTOM_BLOGUI_ARTICULO", ["ID_CATEGORIA" => $id_categoria_creada], ["ID" => $sugerencia["ID_ARTICULO"]]);

            // Marcar la sugerencia como artículo actualizado
            $database->update("TBL_CUSTOM_BLOGUI_SUGERENCIAS_CATEGORIAS", ["ARTICULO_ACTUALIZADO" => 1], ["ID" => $id]);

            $insert_msg .= " El artículo asociado fue actualizado con la nueva categoría.";
        }
    }


    // Respuesta final
    $response = [
        "response" => "success",
        "message" => "Sugerencia actualizada correctamente"
            . ($estatus === "APROBADO" && isset($insert_msg) ? " $insert_msg" : ""),
        "data" => [
            "ID" => $id,
            "ESTATUS" => $estatus
        ]
    ];


    print_r(json_encode($response));

}, $entidad . "_update_sugerencia_categoria");
//===========================CRUD de Categorias==========================

/**
 * 1. GET (Read): Obtener todas las categorías existentes
 * Se usará para llenar la nueva tabla de "Gestionar".
 */
$router->map('GET', "$entidad/get_all_categorias/", function () {
    global $database, $INSTANCIA;

    // (Opcional: Si quieres filtrar por instancia, aunque las categorías suelen ser globales)
    // $where = ["ID_INSTANCIA" => $INSTANCIA];
    // Por ahora, las traemos todas
    $where = [
        "ARCHIVADO" => 0
    ];

    $categorias = $database->select(
        "TBL_CUSTOM_BLOGUI_CATEGORIA",
        [
            "ID",
            "NOMBRE",
            "IMAGEN_URL",
            "FECHA_CREACION"
        ],
        array_merge($where, [
            "ORDER" => ["NOMBRE" => "ASC"]
        ])
    );

    if ($database->error()[2]) {
        $response = [
            "response" => "error",
            "message"  => "MySQL Error:" . $database->error()[2],
            "query"    => $database->last()
        ];
        print_r(json_encode($response));
        die();
    }

    $response = [
        "response" => "success",
        "message" => "Categorías obtenidas correctamente",
        "total" => count($categorias),
        "data" => $categorias
    ];

    print_r(json_encode($response));
}, $entidad . "_get_all_categorias");

//===========================CRUD de Categorias (VERSIÓN 2)==========================
// Estos endpoints ya NO manejan archivos, solo reciben la URL del repositorio.

/**
 * 2. POST (Create): Crear una nueva categoría
 * Recibe JSON (php://input)
 */
$router->map('POST', "$entidad/create_categoria/", function () {
    global $database, $INSTANCIA;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    // --- Validación de datos ---
    if (empty($data['NOMBRE'])) {
        $response = ["response" => "error", "message" => "El NOMBRE es obligatorio."];
        print_r(json_encode($response));
        die();
    }
    
    // La IMAGEN_URL ahora es opcional, puede venir vacía o no
    $nombre_categoria = trim($data['NOMBRE']);
    $imagen_url = isset($data['IMAGEN_URL']) ? trim($data['IMAGEN_URL']) : null;

    // --- Inserción en BBDD ---
    $database->insert("TBL_CUSTOM_BLOGUI_CATEGORIA", [
        "NOMBRE" => $nombre_categoria,
        "IMAGEN_URL" => $imagen_url,
        "FECHA_CREACION" => date("Y-m-d H:i:s"),
        "ARCHIVADO" => 0
    ]);

    if ($database->error()[2]) {
        $response = [
            "response" => "error",
            "message"  => "MySQL Error:" . $database->error()[2],
            "query"    => $database->last()
        ];
        print_r(json_encode($response));
        die();
    }

    $response = [
        "response" => "success",
        "message" => "Categoría creada exitosamente",
        "data" => [ "ID" => $database->id() ]
    ];
    print_r(json_encode($response));
}, $entidad . "_create_categoria");


/**
 * 3. PUT (Update): Actualizar una categoría
 * Recibe JSON (php://input)
 * (Usamos PUT porque es lo correcto para JSON, pero POST también funcionaría)
 */
$router->map('PUT', "$entidad/update_categoria/", function () {
    global $database, $INSTANCIA;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    // --- Validación de datos ---
    if (empty($data['ID'])) {
        $response = ["response" => "error", "message" => "El ID es obligatorio."];
        print_r(json_encode($response));
        die();
    }
    if (empty($data['NOMBRE'])) {
        $response = ["response" => "error", "message" => "El NOMBRE es obligatorio."];
        print_r(json_encode($response));
        die();
    }

    $id_categoria = intval($data['ID']);
    $datos_a_actualizar = [
        "NOMBRE" => trim($data['NOMBRE'])
    ];

    // Solo actualizamos la imagen si nos la envían
    if (isset($data['IMAGEN_URL'])) {
        $datos_a_actualizar["IMAGEN_URL"] = trim($data['IMAGEN_URL']);
    }

    // --- Actualización en BBDD ---
    $database->update("TBL_CUSTOM_BLOGUI_CATEGORIA", $datos_a_actualizar, [
        "ID" => $id_categoria
    ]);

    if ($database->error()[2]) {
        $response = [
            "response" => "error",
            "message"  => "MySQL Error:" . $database->error()[2],
            "query"    => $database->last()
        ];
        print_r(json_encode($response));
        die();
    }

    $response = [
        "response" => "success",
        "message" => "Categoría actualizada exitosamente"
    ];
    print_r(json_encode($response));
}, $entidad . "_update_categoria");
/**
 * 4. DELETE (Delete): Eliminar una categoría
 * * Aquí sí podemos usar 'php://input' como en tu PUT,
 * porque solo necesitamos el ID (un JSON simple).
 */
$router->map('DELETE', "$entidad/delete_categoria/", function () {
    global $database, $INSTANCIA;

    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    if (empty($data["ID"])) {
        $response = ["response" => "error", "message" => "El ID es obligatorio"];
        print_r(json_encode($response));
        die();
    }

    $id_categoria = intval($data["ID"]);
/*
    $categoria_actual = $database->get("TBL_CUSTOM_BLOGUI_CATEGORIA", ["IMAGEN_URL"], ["ID" => $id_categoria]);
    if ($categoria_actual && !empty($categoria_actual["IMAGEN_URL"])) {
        $file_to_delete = str_replace("/uploads/icons/", "uploads/icons/", $categoria_actual["IMAGEN_URL"]);
        if (file_exists($file_to_delete)) {
            unlink($file_to_delete);
        }
    }  */

    // --- Archivar en BBDD (¡AQUÍ ESTÁ CORREGIDO!) ---
    $database->update("TBL_CUSTOM_BLOGUI_CATEGORIA", 
    [
        // 1. Esto es lo que se va a cambiar
        "ARCHIVADO" => 1 
    ],
    [
        // 2. Donde el ID coincida
        "ID" => $id_categoria
    ]); // <-- 3. ¡Se cerró la instrucción!

    // Ahora este "if" ya es válido
    if ($database->error()[2]) {
        $response = [
            "response" => "error",
            "message"  => "MySQL Error:" . $database->error()[2],
            "query"    => $database->last()
        ];
        print_r(json_encode($response));
        die();
    }

    $response = [
        "response" => "success",
        "message" => "Categoría eliminada exitosamente"
    ];
    print_r(json_encode($response));
}, $entidad . "_delete_categoria");

// =================================================================================
// ENDPOINT PARA OBTENER USUARIOS VERIFICADOS CON SUS DATOS
// =================================================================================
$router->map('GET', "$entidad/usuarios/verificados/", function () {
    global $database;
    
    $usuarios_verificados = $database->select(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        [
            "ID", 
            "NOMBRE",
            "EMAIL",
            "USUARIO",
            "VERIFICADO",
            "FECHA_CREACION"
        ],
        [
            "VERIFICADO" => 1,              
            "ACTIVO" => 1,                  
            "NOTIFICACIONES_EMAIL" => 1,   
            "ARCHIVADO" => 0,             
            "ORDER" => ["NOMBRE" => "ASC"]
        ]
    );
    
    print_r(json_encode([
        "response" => "success",
        "data" => $usuarios_verificados,
        "total" => count($usuarios_verificados)
    ]));
    
}, $entidad . "_usuarios_verificados_lista");

// =================================================================================
// ENDPOINT PARA ENVÍO DE CORREOS DE PRUEBA
// =================================================================================
$router->map('POST', "$entidad/recomendaciones/enviar-prueba/", function () {
    global $database, $mailjet, $mailjet_resources;
    set_time_limit(60);

    $body = json_decode(file_get_contents('php://input'), true);
    $ids_usuarios_prueba = $body['usuarios_prueba'] ?? []; // Array de IDs

    if (empty($ids_usuarios_prueba)) {
        print_r(json_encode([
            "response" => "error",
            "message" => "No se seleccionaron usuarios para prueba"
        ]));
        return;
    }

    if (!isset($mailjet) || !isset($mailjet_resources)) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Configuración de Mailjet no disponible"
        ]));
        return;
    }

    // Obtener configuraciones de URLs
    $configs = $database->select(
        "TBL_SUPERADMIN_INSTANCIA_CONFIG",
        ["ID_INSTANCIA", "KEY", "VALUE"],
        ["KEY" => ["SitioBlogui", "RutaBaseImagenes"]]
    );

    $urls_por_instancia = [];
    $rutas_imagenes_por_instancia = [];
    foreach ($configs as $config) {
        if ($config['KEY'] === 'SitioBlogui') {
            $urls_por_instancia[$config['ID_INSTANCIA']] = $config['VALUE'];
        } elseif ($config['KEY'] === 'RutaBaseImagenes') {
            $rutas_imagenes_por_instancia[$config['ID_INSTANCIA']] = $config['VALUE'];
        }
    }

    // Obtener solo los usuarios seleccionados para prueba
    $usuarios_prueba = $database->select(
        "TBL_CUSTOM_BLOGUI_RECOMENDACIONES_CALCULADAS(recos)",
        ["[><]TBL_CUSTOM_BLOGUI_USUARIOS(usuarios)" => ["recos.ID_USUARIO" => "ID"]],
        [
            "usuarios.ID",
            "usuarios.NOMBRE",
            "usuarios.EMAIL",
            "usuarios.ID_INSTANCIA",
            "recos.ID_ARTICULO_1",
            "recos.ID_ARTICULO_2",
            "recos.ID_ARTICULO_3"
        ],
        [
            "usuarios.ID" => $ids_usuarios_prueba,
            "usuarios.VERIFICADO" => 1,
            "usuarios.ACTIVO" => 1,
            "usuarios.NOTIFICACIONES_EMAIL" => 1
        ]
    );

    if (empty($usuarios_prueba)) {
        print_r(json_encode([
            "response" => "error",
            "message" => "No se encontraron usuarios válidos con recomendaciones"
        ]));
        return;
    }

    $enviados_exitosos = 0;
    $errores = 0;
    $detalles = [];

    function build_profile_url(string $url_sitio_base, ?string $url_base_imagenes_db, ?string $nombre_archivo_foto): string
    {
        if (empty($nombre_archivo_foto)) {
            return rtrim($url_sitio_base, '/') . '/assets/images/perfil.png';
        }
        if (!empty($url_base_imagenes_db)) {
            return rtrim($url_base_imagenes_db, '/') . '/' . ltrim($nombre_archivo_foto, '/');
        }
        return rtrim($url_sitio_base, '/') . '/assets/images/perfil.png';
    }

    // Proceso de envío (mismo que el endpoint masivo)
    foreach ($usuarios_prueba as $usuario) {
        try {
            $id_instancia_usuario = (int) $usuario['ID_INSTANCIA'];
            $user_email = $usuario['EMAIL'];

            if (!isset($urls_por_instancia[$id_instancia_usuario])) {
                $detalles[] = [
                    "usuario" => $user_email,
                    "estado" => "error",
                    "mensaje" => "No se encontró URL para la instancia"
                ];
                $errores++;
                continue;
            }

            $url_sitio = $urls_por_instancia[$id_instancia_usuario];
            $url_base_imagenes = $rutas_imagenes_por_instancia[$id_instancia_usuario] ?? null;
            $base_url_articulo = rtrim($url_sitio, '/') . '/articulo';
            $base_url_imagenes_default = rtrim($url_sitio, '/') . '/assets/images';

            $ids_recomendaciones = array_filter([
                $usuario['ID_ARTICULO_1'],
                $usuario['ID_ARTICULO_2'],
                $usuario['ID_ARTICULO_3']
            ]);

            if (empty($ids_recomendaciones)) {
                $detalles[] = [
                    "usuario" => $user_email,
                    "estado" => "error",
                    "mensaje" => "No tiene recomendaciones asignadas"
                ];
                $errores++;
                continue;
            }

            $id_usuario_actual = $usuario['ID'];
            $articulos_detallados = $database->select(
                "TBL_CUSTOM_BLOGUI_ARTICULO(articulo)",
                [
                    "[><]TBL_CUSTOM_BLOGUI_USUARIOS(autor)" => ["articulo.AUTHOR" => "ID"],
                    "[>]TBL_CUSTOM_BLOGUI_CATEGORIA(categoria)" => ["articulo.ID_CATEGORIA" => "ID"]
                ],
                [
                    "articulo.ID",
                    "articulo.TITULO",
                    "articulo.DESCRIPCION",
                    "articulo.CONTENIDO",
                    "articulo.FECHA_PUBLICACION",
                    "articulo.LIKES",
                    "articulo.COMENTARIOS",
                    "articulo.TIEMPO_LECTURA",
                    "articulo.VISTAS",
                    "autor.NOMBRE(AUTOR_NOMBRE)",
                    "autor.USUARIO(AUTOR_USUARIO)",
                    "autor.BIOGRAFIA(AUTOR_BIOGRAFIA)",
                    "autor.FOTO_PERFIL(AUTOR_FOTO_PERFIL)",
                    "categoria.NOMBRE(CATEGORIA_NOMBRE)"
                ],
                [
                    "AND" => [
                        "articulo.ID" => $ids_recomendaciones,
                        "articulo.STATUS" => 1,
                        "articulo.ARCHIVADO" => 0,
                        "articulo.AUTHOR[!]" => $id_usuario_actual
                    ]
                ]
            );

            if (empty($articulos_detallados)) {
                $detalles[] = [
                    "usuario" => $user_email,
                    "estado" => "error",
                    "mensaje" => "No se encontraron artículos válidos"
                ];
                $errores++;
                continue;
            }

            // Construir variables del email
            $variables_email = [];
            $contador = 1;

            foreach ($articulos_detallados as $articulo) {
                $primer_parrafo = 'Lee más para descubrir...';
                if (!empty($articulo['CONTENIDO']) && preg_match('/<p[^>]*>(.*?)<\/p>/is', $articulo['CONTENIDO'], $matches)) {
                    $texto_completo = htmlspecialchars(trim(strip_tags($matches[1])), ENT_QUOTES, 'UTF-8');
                    $palabras = explode(' ', $texto_completo);
                    $limite_palabras = 25;
                    $primer_parrafo = implode(' ', array_slice($palabras, 0, $limite_palabras)) . (count($palabras) > $limite_palabras ? '...' : '');
                }

                $variables_email['url_' . $contador] = "{$base_url_articulo}?id=" . ($articulo['ID'] ?? '');
                $variables_email['fecha_' . $contador] = date("d M, Y", strtotime($articulo['FECHA_PUBLICACION'] ?? 'now'));
                $variables_email['categoria_' . $contador] = $articulo['CATEGORIA_NOMBRE'] ?? 'General';
                $variables_email['titulo_blogui_' . $contador] = $articulo['TITULO'] ?? 'Artículo recomendado';
                $variables_email['descripcion_' . $contador] = $articulo['DESCRIPCION'] ?? '';
                $variables_email['contenido_' . $contador] = $primer_parrafo;
                $variables_email['profile_picture_' . $contador] = build_profile_url($url_sitio, $url_base_imagenes, $articulo['AUTOR_FOTO_PERFIL'] ?? '');
                $variables_email['nombre_usuario_' . $contador] = $articulo['AUTOR_NOMBRE'] ?? 'Autor';
                $variables_email['usuario_' . $contador] = '@' . ($articulo['AUTOR_USUARIO'] ?? 'blogui');
                $variables_email['descripcion_usuario_' . $contador] = $articulo['AUTOR_BIOGRAFIA'] ?? '';
                $variables_email['tiempo_lectura_' . $contador] = max(1, ceil((float) ($articulo['TIEMPO_LECTURA'] ?? 1))) . ' min';
                $variables_email['lecturas_' . $contador] = (string) ($articulo['VISTAS'] ?? 0);
                $variables_email['likes_' . $contador] = (string) ($articulo['LIKES'] ?? 0);
                $variables_email['comentarios_' . $contador] = (string) ($articulo['COMENTARIOS'] ?? 0);
                $contador++;
            }

            while ($contador <= 3) {
                $variables_email['url_' . $contador] = rtrim($url_sitio, '/');
                $variables_email['fecha_' . $contador] = date("d M, Y");
                $variables_email['categoria_' . $contador] = 'Explorar';
                $variables_email['titulo_blogui_' . $contador] = 'Descubre más en Blogui';
                $variables_email['descripcion_' . $contador] = 'Tenemos muchos artículos interesantes esperando por ti.';
                $variables_email['contenido_' . $contador] = 'Haz clic para seguir explorando el contenido que te gusta.';
                $variables_email['profile_picture_' . $contador] = "{$base_url_imagenes_default}/perfil.png";
                $variables_email['nombre_usuario_' . $contador] = 'Blogui';
                $variables_email['usuario_' . $contador] = '@blogui';
                $variables_email['descripcion_usuario_' . $contador] = 'Tu plataforma de contenido favorito.';
                $variables_email['tiempo_lectura_' . $contador] = '-';
                $variables_email['lecturas_' . $contador] = '0';
                $variables_email['likes_' . $contador] = '0';
                $variables_email['comentarios_' . $contador] = '0';
                $contador++;
            }

            // Enviar correo de prueba con marcador especial en el asunto
            $body = [
                'Messages' => [
                    [
                        'From' => ['Email' => 'noreply@clevertechnology.com.mx', 'Name' => "Blogui"],
                        'To' => [['Email' => $user_email]],
                        'TemplateID' => 7368371,
                        'TemplateLanguage' => true,
                        'Subject' => '[PRUEBA] ¡Tenemos nuevos bloguis para ti, ' . ($usuario['NOMBRE'] ?? 'crack') . '!',
                        'Variables' => $variables_email
                    ]
                ]
            ];

            $response = $mailjet->post(\Mailjet\Resources::$Email, ['body' => $body]);

            if ($response->success() && ($response->getData()['Messages'][0]['Status'] ?? 'error') === 'success') {
                $detalles[] = [
                    "usuario" => $user_email,
                    "estado" => "success",
                    "mensaje" => "Correo de prueba enviado exitosamente"
                ];
                $enviados_exitosos++;
            } else {
                $reason = $response->getReasonPhrase() ?? json_encode($response->getData());
                $detalles[] = [
                    "usuario" => $user_email,
                    "estado" => "error",
                    "mensaje" => "Error de Mailjet: {$reason}"
                ];
                $errores++;
            }

        } catch (Exception $e) {
            $detalles[] = [
                "usuario" => $usuario['EMAIL'],
                "estado" => "error",
                "mensaje" => "Excepción: " . $e->getMessage()
            ];
            $errores++;
        }

        sleep(1); // Pausa entre envíos
    }

    print_r(json_encode([
        "response" => "success",
        "enviados" => $enviados_exitosos,
        "errores" => $errores,
        "total" => count($usuarios_prueba),
        "detalles" => $detalles
    ]));

}, $entidad . "_recomendaciones_enviar_prueba");


//===========================Estadisticas de challenges==========================
$router->map("GET", "$entidad/challenges/lista/", function () {
    global $database, $INSTANCIA;

    $where = [
        "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_INSTANCIA" => $INSTANCIA,
        "TBL_CUSTOM_BLOGUI_CHALLENGES.ARCHIVADO" => 0,
        "TBL_CUSTOM_BLOGUI_CHALLENGES.ESTADO[!]" => "pendiente_aprobacion"
    ];

    $challenges = $database->select(
        "TBL_CUSTOM_BLOGUI_CHALLENGES",
        [
            "ID",
            "TITULO"
        ],
        array_merge($where, [
            "ORDER" => ["TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_CREACION" => "DESC"]
        ])
    );

    if ($database->error()[2]) {
        $response = [
            "response" => "error",
            "message" => "MySQL Error: " . $database->error()[2],
            "query" => $database->last()
        ];
        print_r(json_encode($response));
        die();
    }

    $response = [
        "response" => "success",
        "message" => "lista de challenges obtenida correctamente",
        "total" => count($challenges),
        "data" => $challenges
    ];

    print_r(json_encode($response));
}, $entidad . "_get_challenges_lista");


$router->map("GET", "$entidad/challenges/[i:challenge_id]/metricas/", function ($challenge_id) {
    global $database, $INSTANCIA;

    header('Content-Type: application/json');

    $challenge = $database->get(
        "TBL_CUSTOM_BLOGUI_CHALLENGES",
        "*",
        [
            "AND" => [
                "ID" => $challenge_id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );

    if (!$challenge) {
        print_r(json_encode([
            "response" => "error",
            "message" => "El Challenge no existe"
        ]));
        die();
    }

    $fechaInicio = $challenge["FECHA_INICIO"];
    $fechaFin = $challenge["FECHA_FIN"];

    $total_participantes = $database->count(
        "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
        [
            "AND" => [
                "ID_CHALLENGE" => $challenge_id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );

    $total_bloguis = 0;

    $tag_challenge = $database->get(
        "TBL_CUSTOM_BLOGUI_CHALLENGES",
        "TAG",
        ["ID" => $challenge_id]
    );

    $tag_challenge = strtolower(ltrim($tag_challenge, '#'));

    $publicaciones = $database->select(
        "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
        [
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => [
                "ID_BLOGUI" => "ID"
            ],
            "[>]TBL_CUSTOM_BLOGUI_CHALLENGES" => [
                "ID_CHALLENGE" => "ID"
            ]
        ],
        [
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_BLOGUI"
        ],
        [
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_CHALLENGE" => $challenge_id,
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
        ]
    );

    if ($publicaciones) {

        $ids_blogui = array_column($publicaciones, 'ID_BLOGUI');

        $articulos = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            ["ID", "ETIQUETAS"],
            [
                "AND" => [
                    "ID" => $ids_blogui,
                    "ARCHIVADO" => 0,
                    "STATUS" => 1
                ]
            ]
        );

        foreach ($articulos as $a) {
            $tags = array_map(
                'trim',
                explode(',', strtolower($a['ETIQUETAS']))
            );

            if (in_array($tag_challenge, $tags, true)) {
                $total_bloguis++;
            }
        }
    }

    $usuarios_antes = $database->count(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        [
            "AND" => [
                "FECHA_CREACION[<]" => $fechaInicio,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );

    $usuarios_durante = $database->count(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        [
            "AND" => [
                "FECHA_CREACION[>=]" => $fechaInicio,
                "FECHA_CREACION[<=]" => $fechaFin . " 23:59:59",
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );

    $usuarios_despues = $database->count(
        "TBL_CUSTOM_BLOGUI_USUARIOS",
        [
            "AND" => [
                "FECHA_CREACION[>]" => $fechaFin . " 23:59:59",
                "FECHA_CREACION[<=]" => date("Y-m-d") . " 23:59:59",
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );


    $tasa_participacion = 0;
    if ($total_participantes > 0)
        $tasa_participacion = ($total_bloguis / $total_participantes) * 100;

    $publicaciones = $database->select(
        "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
        ["ID_BLOGUI"],
        [
            "AND" => [
                "ID_CHALLENGE" => $challenge_id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );
    $publicaciones_filtradas = [];

    if ($publicaciones) {

        $ids_blogui = array_column($publicaciones, 'ID_BLOGUI');

        $articulos = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            ["ID", "ETIQUETAS"],
            [
                "AND" => [
                    "ID" => $ids_blogui,
                    "ARCHIVADO" => 0,
                    "STATUS" => 1
                ]
            ]
        );

        foreach ($articulos as $a) {
            $tags = array_map(
                'trim',
                explode(',', strtolower($a['ETIQUETAS']))
            );

            if (in_array($tag_challenge, $tags, true)) {
                $publicaciones_filtradas[] = $a['ID'];
            }
        }
    }
    $bloguis_ids = $publicaciones_filtradas;

    $usuarios_interactuaron = 0;
    if (!empty($bloguis_ids)) {
        $ids = implode(",", $bloguis_ids);

        $likes_users = $database->query("
            SELECT DISTINCT ID_USUARIO
            FROM TBL_CUSTOM_BLOGUI_LIKE
            WHERE ID_ARTICULO IN ($ids)
            AND ARCHIVADO = 0
        ")->fetchAll(PDO::FETCH_COLUMN);

        $coment_users = $database->query("
            SELECT DISTINCT ID_USUARIO
            FROM TBL_CUSTOM_BLOGUI_COMENTARIO
            WHERE ID_ARTICULO IN ($ids)
            AND ARCHIVADO = 0
        ")->fetchAll(PDO::FETCH_COLUMN);

        $usuarios_interactuaron = count(array_unique(array_merge($likes_users, $coment_users)));
    }

    $nivel_interaccion = 0;
    if ($total_participantes > 0)
        $nivel_interaccion = ($usuarios_interactuaron / $total_participantes) * 100;


    $response = [
        "response" => "success",
        "message" => "metricas obtenidas correctamente",
        "total_participantes" => $total_participantes,
        "total_bloguis" => $total_bloguis,
        "tasa_participacion" => round($tasa_participacion, 2),
        "nivel_interaccion" => round($nivel_interaccion, 2),
        "usuarios_antes" => $usuarios_antes,
        "usuarios_durante" => $usuarios_durante,
        "usuarios_despues" => $usuarios_despues,
    ];

    print_r(json_encode($response));

}, $entidad . "_get_challenges_metricas");


$router->map("GET", "$entidad/challenges/[i:challenge_id]/interacciones-diarias/", function ($challenge_id) {
    global $database, $INSTANCIA;

    header('Content-Type: application/json');

    $challenge = $database->get("TBL_CUSTOM_BLOGUI_CHALLENGES", "*", [
        "AND" => [
            "ID" => $challenge_id,
            "ID_INSTANCIA" => $INSTANCIA,
            "ARCHIVADO" => 0
        ]
    ]);

    if (!$challenge) {
        print_r(json_encode([
            "response" => "error",
            "message" => "El challenge no existe"
        ]));
        die();
    }

    // Rango real de fechas
    $fechaInicio = date("Y-m-d", strtotime($challenge["FECHA_INICIO"] . " -2 days"));
    $fechaFinOriginal = date("Y-m-d", strtotime($challenge["FECHA_FIN"] . " +2 days"));

    $hoy = date("Y-m-d");
    $fechaFin = ($fechaFinOriginal > $hoy) ? $hoy : $fechaFinOriginal;

    $publicaciones = $database->select(
        "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
        [
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => [
                "ID_BLOGUI" => "ID"
            ],
            "[>]TBL_CUSTOM_BLOGUI_CHALLENGES" => [
                "ID_CHALLENGE" => "ID"
            ]
        ],
        [
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_BLOGUI"
        ],
        [
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_CHALLENGE" => $challenge_id,
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
        ]
    );
    $tag_challenge = strtolower(ltrim(
        $database->get(
            "TBL_CUSTOM_BLOGUI_CHALLENGES",
            "TAG",
            ["ID" => $challenge_id]
        ),
        '#'
    ));
    $bloguis_ids = [];

    if ($publicaciones) {

        $ids_blogui = array_column($publicaciones, 'ID_BLOGUI');

        $articulos = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            ["ID", "ETIQUETAS"],
            [
                "AND" => [
                    "ID" => $ids_blogui,
                    "ARCHIVADO" => 0,
                    "STATUS" => 1
                ]
            ]
        );

        foreach ($articulos as $a) {
            $tags = array_map(
                'trim',
                explode(',', strtolower($a['ETIQUETAS']))
            );

            if (in_array($tag_challenge, $tags, true)) {
                $bloguis_ids[] = $a['ID'];
            }
        }
    }

    if (empty($bloguis_ids)) {
        print_r(json_encode([
            "response" => "success",
            "message" => "Sin interacciones registradas",
            "data" => []
        ]));
        die();
    }

    $ids = implode(',', $bloguis_ids);

    $likes = $database->query("
        SELECT DATE(FECHA_CREACION) AS fecha, COUNT(*) AS total
        FROM TBL_CUSTOM_BLOGUI_LIKE
        WHERE ID_ARTICULO IN ($ids)
        AND ARCHIVADO = 0
        AND DATE(FECHA_CREACION) BETWEEN '$fechaInicio' AND '$fechaFin'
        GROUP BY DATE(FECHA_CREACION)
    ")->fetchAll();
    
    $comentarios = $database->query("
        SELECT DATE(FECHA_CREACION) AS fecha, COUNT(*) AS total
        FROM TBL_CUSTOM_BLOGUI_COMENTARIO
        WHERE ID_ARTICULO IN ($ids)
        AND ARCHIVADO = 0
        AND DATE(FECHA_CREACION) BETWEEN '$fechaInicio' AND '$fechaFin'
        GROUP BY DATE(FECHA_CREACION)
    ")->fetchAll();
    
    $vistas = $database->query("
        SELECT DATE(FECHA_CREACION) AS fecha, COUNT(*) AS total
        FROM TBL_CUSTOM_BLOGUI_VISTA
        WHERE ID_ARTICULO IN ($ids)
        AND ARCHIVADO = 0
        AND DATE(FECHA_CREACION) BETWEEN '$fechaInicio' AND '$fechaFin'
        GROUP BY DATE(FECHA_CREACION)
    ")->fetchAll();

    // Inicializar rango completo
    $interacciones = [];
    $current = strtotime($fechaInicio);
    $end = strtotime($fechaFin);

    while ($current <= $end) {
        $fecha = date("Y-m-d", $current);
        $interacciones[$fecha] = [
            "likes" => 0,
            "comentarios" => 0,
            "vistas" => 0
        ];
        $current = strtotime("+1 day", $current);
    }

    // Merge de datos
    foreach ($likes as $l) {
        $interacciones[$l["fecha"]]["likes"] = (int) $l["total"];
    }
    foreach ($comentarios as $c) {
        $interacciones[$c["fecha"]]["comentarios"] = (int) $c["total"];
    }
    foreach ($vistas as $v) {
        $interacciones[$v["fecha"]]["vistas"] = (int)$v["total"];
    }

    print_r(json_encode([
        "response" => "success",
        "message" => "Interacciones obtenidas correctamente",
        "data" => $interacciones
    ]));

}, $entidad . "_get_challenges_interacciones");


$router->map("GET", "$entidad/challenges/[i:challenge_id]/crecimiento-usuarios/", function ($challenge_id) {
    global $database, $INSTANCIA;

    header('Content-Type: application/json');

    $challenge = $database->get(
        "TBL_CUSTOM_BLOGUI_CHALLENGES",
        ["FECHA_INICIO", "FECHA_FIN"],
        [
            "AND" => [
                "ID" => $challenge_id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );

    if (!$challenge) {
        print_r(json_encode([
            "response" => "error",
            "message" => "Challenge no encontrado"
        ]));
        die();
    }

    $fecha_inicio = date("Y-m-d", strtotime($challenge["FECHA_INICIO"] . " -2 days"));
    
    $fecha_fin_original = date("Y-m-d", strtotime($challenge["FECHA_FIN"] . " +2 days"));
    $hoy = date("Y-m-d");

    $fecha_fin = ($fecha_fin_original > $hoy) ? $hoy : $fecha_fin_original;

    $periodo = new DatePeriod(
        new DateTime($fecha_inicio),
        new DateInterval('P1D'),
        (new DateTime($fecha_fin))->modify('+1 day')
    );

    $resultados = [];

    foreach ($periodo as $dia) {
        $fecha = $dia->format("Y-m-d");

        $nuevos = $database->count(
            "TBL_CUSTOM_BLOGUI_USUARIOS",
            [
                "AND" => [
                    "FECHA_CREACION[>=]" => $fecha . " 00:00:00",
                    "FECHA_CREACION[<=]" => $fecha . " 23:59:59",
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        $resultados[] = [
            "fecha" => $fecha,
            "nuevos_usuarios" => intval($nuevos)
        ];
    }

    $response = [
        "response" => "success",
        "message" => "Crecimiento obtenido correctamente",
        "data" => $resultados
    ];

    print_r(json_encode($response));
}, $entidad . "_get_challenge_crecimiento_usuarios");

$router->map("GET", "$entidad/challenges/[i:challenge_id]/ranking-bloguis/", function ($challenge_id) {
    global $database, $INSTANCIA;

    header('Content-Type: application/json');

    $challenge = $database->get(
        "TBL_CUSTOM_BLOGUI_CHALLENGES",
        "*",
        [
            "AND" => [
                "ID" => $challenge_id,
                "ID_INSTANCIA" => $INSTANCIA,
                "ARCHIVADO" => 0
            ]
        ]
    );

    if (!$challenge) {
        $response = [
            "response" => "error",
            "message" => "Challenge no encontrado"
        ];
        print_r(json_encode($response));
        die();
    }

    $fechaInicio = $challenge["FECHA_INICIO"];
    $fechaFin = $challenge["FECHA_FIN"];

    $publicaciones = $database->select(
        "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
        [
            "[>]TBL_CUSTOM_BLOGUI_ARTICULO" => [
                "ID_BLOGUI" => "ID"
            ],
            "[>]TBL_CUSTOM_BLOGUI_CHALLENGES" => [
                "ID_CHALLENGE" => "ID"
            ]
        ],
        [
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_BLOGUI"
        ],
        [
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ID_CHALLENGE" => $challenge_id,
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.ARCHIVADO" => 0,
            "TBL_CUSTOM_BLOGUI_ARTICULO.STATUS" => 1,
        ]
    );
    $tag_challenge = strtolower(ltrim(
        $database->get(
            "TBL_CUSTOM_BLOGUI_CHALLENGES",
            "TAG",
            ["ID" => $challenge_id]
        ),
        '#'
    ));
    $bloguis_ids = [];

    if ($publicaciones) {

        $ids_blogui = array_column($publicaciones, 'ID_BLOGUI');

        $articulos = $database->select(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            ["ID", "ETIQUETAS"],
            [
                "AND" => [
                    "ID" => $ids_blogui,
                    "ARCHIVADO" => 0,
                    "STATUS" => 1
                ]
            ]
        );

        foreach ($articulos as $a) {
            $tags = array_map(
                'trim',
                explode(',', strtolower($a['ETIQUETAS']))
            );

            if (in_array($tag_challenge, $tags, true)) {
                $bloguis_ids[] = $a['ID'];
            }
        }
    }

    if (!$bloguis_ids) {
        $response= [
            "response" => "error",
            "message" => "Este challenge no tiene bloguis publicados",
            "data" => []
        ];
        print_r(json_encode($response));
        die();
    }

    $resultados = [];

    foreach ($bloguis_ids as $idBlogui) {
        $blogui = $database->get(
            "TBL_CUSTOM_BLOGUI_ARTICULO",
            [
                "ID",
                "TITULO",
                "AUTHOR",
                "FECHA_CREACION"
            ],
            [
                "AND" => [
                    "ID" => $idBlogui,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        if (!$blogui) continue;

        // Datos del autor
        $autor = $database->get(
            "TBL_CUSTOM_BLOGUI_USUARIOS",
            ["ID", "NOMBRE", "USUARIO"],
            [
                "ID" => $blogui["AUTHOR"],
                "ARCHIVADO" => 0
            ]
        );

        // ===============================
        // FILTRO POR PERÍODO DEL CHALLENGE
        // ===============================

        $likes = $database->count(
            "TBL_CUSTOM_BLOGUI_LIKE",
            [
                "AND" => [
                    "ID_ARTICULO" => $idBlogui,
                    "ARCHIVADO" => 0,
                    "FECHA_CREACION[>=]" => $fechaInicio,
                    "FECHA_CREACION[<=]" => $fechaFin
                ]
            ]
        );

        $comentarios = $database->count(
            "TBL_CUSTOM_BLOGUI_COMENTARIO",
            [
                "AND" => [
                    "ID_ARTICULO" => $idBlogui,
                    "ARCHIVADO" => 0,
                    "FECHA_CREACION[>=]" => $fechaInicio,
                    "FECHA_CREACION[<=]" => $fechaFin
                ]
            ]
        );

        $vistas = $database->count(
            "TBL_CUSTOM_BLOGUI_VISTA",
            [
                "AND" => [
                    "ID_ARTICULO" => $idBlogui,
                    "ARCHIVADO" => 0,
                    "FECHA_CREACION[>=]" => $fechaInicio,
                    "FECHA_CREACION[<=]" => $fechaFin
                ]
            ]
        );

        // Score
        $score = ($likes * 1) + ($vistas * 2) + ($comentarios * 3);

        $resultados[] = [
            "id_blogui" => $blogui["ID"],
            "titulo" => $blogui["TITULO"],
            "autor" => [
                "id" => $autor["ID"] ?? null,
                "nombre" => $autor["NOMBRE"] ?? null,
                "usuario" => $autor["USUARIO"] ?? null,
            ],
            "likes" => $likes,
            "comentarios" => $comentarios,
            "vistas" => $vistas,
            "fecha_creacion" => $blogui["FECHA_CREACION"],
            "score" => $score
        ];
    }

    // Orden por score
    usort($resultados, function ($a, $b) {
        return $b["score"] <=> $a["score"];
    });

    $response = [
        "response" => "success",
        "message" => "Ranking de bloguis obtenido correctamente",
        "data" => $resultados
    ];

    print_r(json_encode($response));
}, $entidad . "_get_challenge_ranking_bloguis");


$router->map("GET", "$entidad/challenges/top-desempeno/", function () {
    global $database, $INSTANCIA;

    header('Content-Type: application/json');

    $challenges = $database->select(
        "TBL_CUSTOM_BLOGUI_CHALLENGES",
        [
            "[>]TBL_CUSTOM_BLOGUI_CATEGORIA" => ["ID_CATEGORIA" => "ID"]
        ],
        [
            "TBL_CUSTOM_BLOGUI_CHALLENGES.ID",
            "TBL_CUSTOM_BLOGUI_CHALLENGES.TITULO",
            "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_CATEGORIA",
            "TBL_CUSTOM_BLOGUI_CATEGORIA.NOMBRE(CATEGORIA_NOMBRE)",
            "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_INICIO",
            "TBL_CUSTOM_BLOGUI_CHALLENGES.FECHA_FIN"
        ],
        [
            "AND" => [
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ID_INSTANCIA" => $INSTANCIA,
                "TBL_CUSTOM_BLOGUI_CHALLENGES.ARCHIVADO" => 0
            ]
        ]
    );

    if (!$challenges) {
        print_r(json_encode([
            "response" => "error",
            "message" => "No hay challenges registrados",
            "data" => []
        ]));
        die();
    }

    $resultados = [];

    foreach ($challenges as $ch) {
        $idChallenge = $ch["ID"];
        $inicio = $ch["FECHA_INICIO"];
        $fin = $ch["FECHA_FIN"];

        // Participantes
        $participantes = $database->count(
            "TBL_CUSTOM_BLOGUI_CHALLENGE_INSCRIPCIONES",
            [
                "AND" => [
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ID_CHALLENGE" => $idChallenge,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        // Bloguis del challenge
        $bloguis_ids = $database->select(
            "TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES",
            "ID_BLOGUI",
            [
                "AND" => [
                    "ID_CHALLENGE" => $idChallenge,
                    "ID_INSTANCIA" => $INSTANCIA,
                    "ARCHIVADO" => 0
                ]
            ]
        );

        $total_bloguis = count($bloguis_ids);
        $interacciones = 0;

        if (!empty($bloguis_ids)) {
            $ids = implode(",", $bloguis_ids);

            // Likes dentro del challenge
            $likes = $database->query("
                SELECT COUNT(*) AS total
                FROM TBL_CUSTOM_BLOGUI_LIKE
                WHERE ID_ARTICULO IN ($ids)
                  AND ARCHIVADO = 0
                  AND FECHA_CREACION BETWEEN '$inicio' AND '$fin'
            ")->fetchColumn();

            // Comentarios dentro del challenge
            $comentarios = $database->query("
                SELECT COUNT(*) AS total
                FROM TBL_CUSTOM_BLOGUI_COMENTARIO
                WHERE ID_ARTICULO IN ($ids)
                  AND ARCHIVADO = 0
                  AND FECHA_CREACION BETWEEN '$inicio' AND '$fin'
            ")->fetchColumn();

            // Vistas dentro del challenge
            $vistas = $database->query("
                SELECT COUNT(*) AS total
                FROM TBL_CUSTOM_BLOGUI_VISTA
                WHERE ID_ARTICULO IN ($ids)
                  AND ARCHIVADO = 0
                  AND FECHA_CREACION BETWEEN '$inicio' AND '$fin'
            ")->fetchColumn();

            $interacciones = intval($likes) + intval($comentarios) + intval($vistas);
        }

        // % completado
        $porcentaje_completado = 0;
        if ($participantes > 0) {
            $porcentaje_completado = round(($total_bloguis / $participantes) * 100);
        }

        // Score desempeño
        $score = $participantes + $total_bloguis + $interacciones;

        $resultados[] = [
            "id" => $idChallenge,
            "titulo" => $ch["TITULO"],
            "categoria" => $ch["CATEGORIA_NOMBRE"],
            "participantes" => $participantes,
            "bloguis" => $total_bloguis,
            "interacciones" => $interacciones,
            "porcentaje_completado" => $porcentaje_completado,
            "score" => $score
        ];
    }

    // Ordenar
    usort($resultados, function ($a, $b) {
        return $b["score"] <=> $a["score"];
    });

    $top5 = array_slice($resultados, 0, 5);

    print_r(json_encode([
        "response" => "success",
        "message" => "Top challenges obtenidos correctamente",
        "data" => $top5
    ]));
}, $entidad . "_get_challenges_top_desempeno");

// ================== ENDPOINTS PARA DASHBOARD ===========================
$router->map("GET","$entidad/usuarios/estadisticas/kpis/",function(){
    global $database;

    $response = [];

    $response["TOTAL_USUARIOS"] = $database->count("TBL_CUSTOM_BLOGUI_USUARIOS",[
        "ACTIVO" => 1
    ]);


    $response["TOTAL_BLOGUIS"] = $database->count("TBL_CUSTOM_BLOGUI_ARTICULO",[
        "STATUS" => 1,
        "ARCHIVADO" => 0
    ]);

    $response["TOTAL_LECTURAS"] = (int) $database->sum("TBL_CUSTOM_BLOGUI_ARTICULO", "VISTAS", [
        "STATUS" => 1,
        "ARCHIVADO" => 0
    ]);

    print_r(json_encode($response));

}, $entidad."_get_usuarios_estadisticas_kpis");

$router->map("GET","$entidad/usuarios/estadisticas/porcentajes/",function(){
    global $database;

    $response = [];

    $totalUsuarios = $database->count("TBL_CUSTOM_BLOGUI_USUARIOS",[
        "ACTIVO"=>1
    ]);

    $escritores = $database->query("
    SELECT COUNT(DISTINCT AUTHOR) AS TOTAL
    FROM TBL_CUSTOM_BLOGUI_ARTICULO
    WHERE STATUS = 1 AND ARCHIVADO = 0
    ")->fetchColumn();

    $lectores = $database->query("
        SELECT COUNT(DISTINCT ID_USUARIO) AS TOTAL
        FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA
    ")->fetchColumn();

    $interactuados = $database->query("
        SELECT COUNT(DISTINCT ID_USUARIO) AS TOTAL FROM (
            SELECT ID_USUARIO FROM TBL_CUSTOM_BLOGUI_LIKE WHERE ARCHIVADO = 0
            UNION
            SELECT AUTHOR AS ID_USUARIO FROM TBL_CUSTOM_BLOGUI_COMENTARIO WHERE ARCHIVADO = 0
            UNION
            SELECT ID_USUARIO FROM TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES WHERE ARCHIVADO = 0
        ) AS T
    ")->fetchColumn();

    $usuarios_actividades = $database->query("
        SELECT DISTINCT ID FROM TBL_CUSTOM_BLOGUI_USUARIOS WHERE ACTIVO = 1
    ")->fetchAll(PDO::FETCH_COLUMN);

    $usuarios_activos = count($usuarios_actividades);
    $usuarios_que_participaron = $database->query("
        SELECT DISTINCT ID_USUARIO FROM (
            SELECT AUTHOR AS ID_USUARIO FROM TBL_CUSTOM_BLOGUI_ARTICULO WHERE STATUS = 1 AND ARCHIVADO = 0
            UNION
            SELECT ID_USUARIO FROM TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA
            UNION
            SELECT ID_USUARIO FROM TBL_CUSTOM_BLOGUI_LIKE WHERE ARCHIVADO = 0
            UNION
            SELECT AUTHOR AS ID_USUARIO FROM TBL_CUSTOM_BLOGUI_COMENTARIO WHERE ARCHIVADO = 0
            UNION
            SELECT ID_USUARIO FROM TBL_CUSTOM_BLOGUI_CHALLENGE_PUBLICACIONES WHERE ARCHIVADO = 0
        ) AS U
    ")->fetchAll(PDO::FETCH_COLUMN);

    $soloRegistrados = $usuarios_activos - count($usuarios_que_participaron);

    $response["USUARIOS_ESCRITORES"] = [
        "PORCENTAJE" => round(($escritores / $totalUsuarios) * 100, 2),
        "TOTAL" => (int)$escritores,
        "BASE" => (int)$totalUsuarios
    ];

    $response["USUARIOS_LECTORES"] = [
        "PORCENTAJE" => round(($lectores / $totalUsuarios) * 100, 2),
        "TOTAL" => (int)$lectores,
        "BASE" => (int)$totalUsuarios
    ];

    $response["USUARIOS_INTERACTUADOS"] = [
        "PORCENTAJE" => round(($interactuados / $totalUsuarios) * 100, 2),
        "TOTAL" => (int)$interactuados,
        "BASE" => (int)$totalUsuarios
    ];

    $response["USUARIOS_SOLO_REGISTRADOS"] = [
        "PORCENTAJE" => round(($soloRegistrados / $totalUsuarios) * 100, 2),
        "TOTAL" => (int)$soloRegistrados,
        "BASE" => (int)$totalUsuarios
    ];

    print_r(json_encode($response));

},$entidad."_get_usuarios_estadisticas_porcentajes");

$router->map("GET","$entidad/usuarios/estadisticas/tendencias/",function(){
    global $database;

    // Obtener parámetro periodo
    $periodo = isset($_GET['periodo']) ? (int)$_GET['periodo'] : 1;
    if(!in_array($periodo, [3,6,12])) $periodo = 1;

    // Fechas base
    $fechaActual = new DateTime();
    $meses = [];
    $nuevosUsuarios = [];
    $bloguisEscritos = [];
    $lecturas = [];

    for ($i = $periodo - 1; $i >= 0; $i--) {
        $mesIterado = (clone $fechaActual)->modify("-$i month");
        $inicioMes = $mesIterado->format('Y-m-01 00:00:00');
        $finMes = $mesIterado->format('Y-m-t 23:59:59');

        $meses[] = $mesIterado->format('M'); 

        // === Nuevos usuarios ===
        $countUsuarios = $database->count("TBL_CUSTOM_BLOGUI_USUARIOS", [
            "FECHA_CREACION[>=]" => $inicioMes,
            "FECHA_CREACION[<=]" => $finMes,
            "ACTIVO" => 1
        ]);
        $nuevosUsuarios[] = (int)$countUsuarios;

        // === Bloguis escritos ===
        $countBloguis = $database->count("TBL_CUSTOM_BLOGUI_ARTICULO", [
            "FECHA_CREACION[>=]" => $inicioMes,
            "FECHA_CREACION[<=]" => $finMes,
            "STATUS" => 1,
            "ARCHIVADO" => 0
        ]);
        $bloguisEscritos[] = (int)$countBloguis;

        // === Lecturas registradas ===
        $countLecturas = $database->count("TBL_CUSTOM_BLOGUI_REGISTRO_LECTURA", [
            "FECHA_CREACION[>=]" => $inicioMes,
            "FECHA_CREACION[<=]" => $finMes
        ]);
        $lecturas[] = (int)$countLecturas;
    }

    // Armar respuesta
    $response = [
        "MESES" => $meses,
        "NUEVOS_USUARIOS" => $nuevosUsuarios,
        "BLOGUIS_ESCRITOS" => $bloguisEscritos,
        "LECTURAS" => $lecturas
    ];

    print_r(json_encode($response));

}, $entidad."_get_usuarios_estadisticas_tendencias");

$router->map('GET', "$entidad/banners-contextuales/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $banners = [];

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$banners)
    {
        $pdo = $database->pdo;
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");
        $pdo->exec("SET character_set_connection=utf8mb4");

        $banners = $database->select("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ORDER" => ["PRIORIDAD" => "DESC", "FECHA_CREACION" => "DESC"]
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
                        "message" => "Se han obtenido los banners correctamente",
                        "data" => $banners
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
                                    "RUTA_SERVICIO" => "GET::/banners-contextuales/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_banners_contextuales_obtener");

$router->map('POST', "$entidad/banners-contextuales/insert/", function(){
    global $database, $INSTANCIA, $USUARIO;

    header('Content-Type: application/json; charset=utf-8');

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_banner = file_get_contents("php://input");
    $json_banner = mb_convert_encoding($json_banner, 'UTF-8', 'auto');
    $insert_banner = json_decode($json_banner, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_banner, &$other_returns)
    {
        $pdo = $database->pdo;
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");
        $pdo->exec("SET character_set_connection=utf8mb4");

        if(!isset($insert_banner["TEXTO"]) || empty(trim($insert_banner["TEXTO"])))
        {
            $codigo_error = "ERR-000000000 | Falta campo TEXTO";
            $mensaje_error = "El campo TEXTO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($insert_banner["TIPO"])) $insert_banner["TIPO"] = 'contextual';

        if($insert_banner["TIPO"] == 'challenge')
        {
            if(!isset($insert_banner["RUTA"]) || $insert_banner["RUTA"] === null || $insert_banner["RUTA"] === '' || (is_string($insert_banner["RUTA"]) && trim($insert_banner["RUTA"]) === ''))
            {
                $insert_banner["RUTA"] = null;
            }
        }
        else if($insert_banner["TIPO"] == 'contextual')
        {
            if(!isset($insert_banner["RUTA"]) || $insert_banner["RUTA"] === null || $insert_banner["RUTA"] === '' || (is_string($insert_banner["RUTA"]) && trim($insert_banner["RUTA"]) === ''))
            {
                $codigo_error = "ERR-000000000 | Falta campo RUTA";
                $mensaje_error = "El campo RUTA es obligatorio para banners contextuales";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        $insert_banner["ID_INSTANCIA"] = $INSTANCIA;
        $insert_banner["USUARIO_CREACION"] = $USUARIO;
        $insert_banner["ARCHIVADO"] = 0;
        if(!isset($insert_banner["ACTIVO"])) $insert_banner["ACTIVO"] = 1;
        if(!isset($insert_banner["PRIORIDAD"])) $insert_banner["PRIORIDAD"] = 20;
        if(!isset($insert_banner["DISMISS_HOURS"])) $insert_banner["DISMISS_HOURS"] = 24;
        if(!isset($insert_banner["MOSTRAR_TAG"])) $insert_banner["MOSTRAR_TAG"] = 0;
        if(!isset($insert_banner["ABRIR_MODAL"])) $insert_banner["ABRIR_MODAL"] = 0;

        $data_insert = $database->insert("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES", $insert_banner);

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
        $other_returns["inserted_id"] = $database->id();
        $other_returns["inserted"] = $insert_banner;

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
                                    "RUTA_SERVICIO" => "POST::/banners-contextuales/insert/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_banners_contextuales_insert");

$router->map('PUT', "$entidad/banners-contextuales/update/", function(){
    global $database, $INSTANCIA, $USUARIO;

    header('Content-Type: application/json; charset=utf-8');

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_banner = file_get_contents("php://input");
    $json_banner = mb_convert_encoding($json_banner, 'UTF-8', 'auto');
    $update_banner = json_decode($json_banner, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_banner, &$other_returns)
    {
        $pdo = $database->pdo;
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");
        $pdo->exec("SET character_set_connection=utf8mb4");

        if(!isset($update_banner["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_banner["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un banner con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $tipo_banner = isset($update_banner["TIPO"]) ? $update_banner["TIPO"] : null;
        if(!$tipo_banner)
        {
            $banner_actual = $database->get("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES", "TIPO", ["ID" => $update_banner["ID"]]);
            $tipo_banner = $banner_actual ? $banner_actual : 'contextual';
        }

        if(isset($update_banner["RUTA"]))
        {
            if($tipo_banner == 'challenge' && ($update_banner["RUTA"] === '' || $update_banner["RUTA"] === null || (is_string($update_banner["RUTA"]) && trim($update_banner["RUTA"]) === '')))
            {
                $update_banner["RUTA"] = null;
            }
            else if($tipo_banner == 'contextual' && ($update_banner["RUTA"] === '' || $update_banner["RUTA"] === null || (is_string($update_banner["RUTA"]) && trim($update_banner["RUTA"]) === '')))
            {
                $codigo_error = "ERR-000000000 | Falta campo RUTA";
                $mensaje_error = "El campo RUTA es obligatorio para banners contextuales";
                $tipo_error = "VALIDACIÓN DE PARÁMETROS";
                return false;
            }
        }

        $update_banner["USUARIO_ACTUALIZACION"] = $USUARIO;

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES",
                                            $update_banner,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_banner["ID"]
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
        $other_returns["updated"] = $update_banner;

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
                                    "RUTA_SERVICIO" => "PUT::/banners-contextuales/update/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_banners_contextuales_update");

$router->map('DELETE', "$entidad/banners-contextuales/delete/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe un banner con este ID o no está vinculado con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_BANNERS_CONTEXTUALES",
                                            [
                                                "ARCHIVADO" => 1,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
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
                                    "RUTA_SERVICIO" => "DELETE::/banners-contextuales/delete/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_banners_contextuales_delete");

$router->map('GET', "$entidad/notificaciones-plantillas/", function(){
    global $database, $INSTANCIA;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, &$plantillas)
    {
        $plantillas = $database->select("TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS", "*",
                                                [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ARCHIVADO" => 0,
                                                    "ORDER" => ["FECHA_CREACION" => "DESC"]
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
                        "data" => $plantillas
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
                                    "RUTA_SERVICIO" => "GET::/notificaciones-plantillas/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_notificaciones_plantillas_get");

$router->map('POST', "$entidad/notificaciones-plantillas/insert/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_plantilla = file_get_contents("php://input");
    $json_plantilla = mb_convert_encoding($json_plantilla, 'UTF-8', 'auto');
    $insert_plantilla = json_decode($json_plantilla, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$insert_plantilla, &$other_returns)
    {
        $pdo = $database->pdo;
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");
        $pdo->exec("SET character_set_connection=utf8mb4");

        if(!isset($insert_plantilla["TITULO"]) || empty(trim($insert_plantilla["TITULO"])))
        {
            $codigo_error = "ERR-000000000 | Falta campo TITULO";
            $mensaje_error = "El campo TITULO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($insert_plantilla["TEXTO"]) || empty(trim($insert_plantilla["TEXTO"])))
        {
            $codigo_error = "ERR-000000000 | Falta campo TEXTO";
            $mensaje_error = "El campo TEXTO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($insert_plantilla["TIPO"])) $insert_plantilla["TIPO"] = 'custom';

        $insert_plantilla["ID_INSTANCIA"] = $INSTANCIA;
        $insert_plantilla["USUARIO_CREACION"] = $USUARIO;
        $insert_plantilla["ARCHIVADO"] = 0;

        $data_insert = $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS", $insert_plantilla);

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
        $other_returns["inserted"] = $insert_plantilla;
        $other_returns["id"] = $database->id();

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Datos guardados correctamente!",
                        "message" => "Se ha(n) insertado ".$other_returns["count"]." registro(s)",
                        "data" => $other_returns,
                        "id" => $other_returns["id"]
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
                                    "RUTA_SERVICIO" => "POST::/notificaciones-plantillas/insert/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_notificaciones_plantillas_insert");

$router->map('PUT', "$entidad/notificaciones-plantillas/update/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_plantilla = file_get_contents("php://input");
    $json_plantilla = mb_convert_encoding($json_plantilla, 'UTF-8', 'auto');
    $update_plantilla = json_decode($json_plantilla, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$update_plantilla, &$other_returns)
    {
        $pdo = $database->pdo;
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");
        $pdo->exec("SET character_set_connection=utf8mb4");

        if(!isset($update_plantilla["ID"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo ID";
            $mensaje_error = "El endpoint requiere el campo ID para actualizar el registro";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($update_plantilla["TITULO"]) || empty(trim($update_plantilla["TITULO"])))
        {
            $codigo_error = "ERR-000000000 | Falta campo TITULO";
            $mensaje_error = "El campo TITULO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($update_plantilla["TEXTO"]) || empty(trim($update_plantilla["TEXTO"])))
        {
            $codigo_error = "ERR-000000000 | Falta campo TEXTO";
            $mensaje_error = "El campo TEXTO es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $existe = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $update_plantilla["ID"]
                                    ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una plantilla con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $update_plantilla["USUARIO_ACTUALIZACION"] = $USUARIO;

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS",
                                            $update_plantilla,
                                            [
                                                "ID_INSTANCIA" => $INSTANCIA,
                                                "ARCHIVADO" => 0,
                                                "ID" => $update_plantilla["ID"]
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
        $other_returns["updated"] = $update_plantilla;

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
                                    "RUTA_SERVICIO" => "PUT::/notificaciones-plantillas/update/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_notificaciones_plantillas_update");

$router->map('DELETE', "$entidad/notificaciones-plantillas/delete/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $id = $_REQUEST["id"];

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id, &$other_returns)
    {
        $existe = $database->has("TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS",
                                       [
                                           "ID_INSTANCIA" => $INSTANCIA,
                                           "ARCHIVADO" => 0,
                                           "ID" => $id
                                       ]
        );

        if(!$existe)
        {
            $codigo_error = "ERR-000000000 | Registro no encontrado";
            $mensaje_error = "No existe una plantilla con este ID o no está vinculada con la instancia";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $data_update = $database->update("TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS",
                                            [
                                                "ARCHIVADO" => 1,
                                                "USUARIO_ACTUALIZACION" => $USUARIO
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
                                    "RUTA_SERVICIO" => "DELETE::/notificaciones-plantillas/delete/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_notificaciones_plantillas_delete");

$router->map('POST', "$entidad/notificaciones/enviar-prueba/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $json_data = mb_convert_encoding($json_data, 'UTF-8', 'auto');
    $data = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, &$other_returns)
    {
        $pdo = $database->pdo;
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");
        $pdo->exec("SET character_set_connection=utf8mb4");

        if(!isset($data["id_plantilla"]) || empty($data["id_plantilla"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo id_plantilla";
            $mensaje_error = "El campo id_plantilla es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($data["usuarios"]) || !is_array($data["usuarios"]) || empty($data["usuarios"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo usuarios";
            $mensaje_error = "El campo usuarios es obligatorio y debe ser un array";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $plantilla = $database->get("TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS", "*",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $data["id_plantilla"]
                                    ]
        );

        if(!$plantilla)
        {
            $codigo_error = "ERR-000000000 | Plantilla no encontrada";
            $mensaje_error = "No existe una plantilla con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $usuarios_ids = array_map('intval', $data["usuarios"]);
        $usuarios = $database->select("TBL_CUSTOM_BLOGUI_USUARIOS", ["ID", "NOMBRE", "EMAIL"],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID" => $usuarios_ids,
                                        "ARCHIVADO" => 0
                                    ]
        );

        $enviados = 0;
        $errores = 0;
        $detalles = [];

        foreach($usuarios as $usuario)
        {
            $notificacion_data = [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_USUARIO" => $usuario["ID"],
                "FROM_USER" => isset($data["id_usuario_interactor"]) ? $data["id_usuario_interactor"] : null,
                "TIPO" => "custom",
                "NUEVA" => 1,
                "VISTO" => 0,
                "ID_ARTICLE" => isset($data["id_articulo"]) ? $data["id_articulo"] : null,
                "FROM_ARTICLE" => null,
                "ID_COMMENT" => null,
                "ID_SUGGESTION" => null,
                "ID_CHALLENGE" => isset($data["id_challenge"]) ? $data["id_challenge"] : null,
                "ARCHIVADO" => 0,
                "FECHA_CREACION" => date("Y-m-d H:i:s")
            ];

            if(isset($data["id_plantilla"]))
            {
                $notificacion_data["ID_PLANTILLA"] = $data["id_plantilla"];
            }

            $result = $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", $notificacion_data);

            $error_info = $database->error();
            if($error_info[2])
            {
                $errores++;
                $detalles[] = [
                    "usuario" => $usuario["NOMBRE"],
                    "mensaje" => "Error al insertar: " . $error_info[2]
                ];
            }
            else
            {
                $enviados++;
                $detalles[] = [
                    "usuario" => $usuario["NOMBRE"],
                    "mensaje" => "Notificación enviada correctamente"
                ];
            }
        }

        $other_returns["enviados"] = $enviados;
        $other_returns["errores"] = $errores;
        $other_returns["total"] = count($usuarios);
        $other_returns["detalles"] = $detalles;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Notificaciones de prueba enviadas!",
                        "message" => "Se enviaron ".$other_returns["enviados"]." notificaciones de prueba",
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
                                    "RUTA_SERVICIO" => "POST::/notificaciones/enviar-prueba/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
                            "title" =>  "No se pudieron enviar las notificaciones",
                            "message" => "No se pudieron enviar las notificaciones <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudieron enviar las notificaciones",
                            "message" => "No se pudieron enviar las notificaciones. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_notificaciones_enviar_prueba");

$router->map('POST', "$entidad/notificaciones/enviar-masivo/", function(){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $json_data = file_get_contents("php://input");
    $json_data = mb_convert_encoding($json_data, 'UTF-8', 'auto');
    $data = json_decode($json_data, true);

    $respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$data, &$other_returns)
    {
        $pdo = $database->pdo;
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");
        $pdo->exec("SET character_set_connection=utf8mb4");

        if(!isset($data["id_plantilla"]) || empty($data["id_plantilla"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo id_plantilla";
            $mensaje_error = "El campo id_plantilla es obligatorio";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(!isset($data["usuarios"]) || !is_array($data["usuarios"]) || empty($data["usuarios"]))
        {
            $codigo_error = "ERR-000000000 | Falta campo usuarios";
            $mensaje_error = "El campo usuarios es obligatorio y debe ser un array";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $plantilla = $database->get("TBL_CUSTOM_BLOGUI_NOTIFICACIONES_PLANTILLAS", "*",
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ARCHIVADO" => 0,
                                        "ID" => $data["id_plantilla"]
                                    ]
        );

        if(!$plantilla)
        {
            $codigo_error = "ERR-000000000 | Plantilla no encontrada";
            $mensaje_error = "No existe una plantilla con este ID";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $pagina = isset($data["pagina"]) ? intval($data["pagina"]) : 1;
        $por_pagina = 50;
        $offset = ($pagina - 1) * $por_pagina;

        $usuarios_ids = array_map('intval', $data["usuarios"]);
        $usuarios = $database->select("TBL_CUSTOM_BLOGUI_USUARIOS", ["ID", "NOMBRE", "EMAIL"],
                                    [
                                        "ID_INSTANCIA" => $INSTANCIA,
                                        "ID" => $usuarios_ids,
                                        "ARCHIVADO" => 0,
                                        "LIMIT" => [$offset, $por_pagina]
                                    ]
        );

        $enviados = 0;
        $errores = 0;
        $detalles = [];

        foreach($usuarios as $usuario)
        {
            $notificacion_data = [
                "ID_INSTANCIA" => $INSTANCIA,
                "ID_USUARIO" => $usuario["ID"],
                "FROM_USER" => isset($data["id_usuario_interactor"]) ? $data["id_usuario_interactor"] : null,
                "TIPO" => "custom",
                "NUEVA" => 1,
                "VISTO" => 0,
                "ID_ARTICLE" => isset($data["id_articulo"]) ? $data["id_articulo"] : null,
                "FROM_ARTICLE" => null,
                "ID_COMMENT" => null,
                "ID_SUGGESTION" => null,
                "ID_CHALLENGE" => isset($data["id_challenge"]) ? $data["id_challenge"] : null,
                "ARCHIVADO" => 0,
                "FECHA_CREACION" => date("Y-m-d H:i:s")
            ];

            if(isset($data["id_plantilla"]))
            {
                $notificacion_data["ID_PLANTILLA"] = $data["id_plantilla"];
            }

            $result = $database->insert("TBL_CUSTOM_BLOGUI_NOTIFICACIONES", $notificacion_data);

            $error_info = $database->error();
            if($error_info[2])
            {
                $errores++;
                $detalles[] = [
                    "usuario" => $usuario["NOMBRE"],
                    "mensaje" => "Error al insertar: " . $error_info[2]
                ];
            }
            else
            {
                $enviados++;
            }
        }

        $total_usuarios = count($usuarios_ids);
        $procesados = $enviados + $errores;
        $terminado = ($offset + count($usuarios)) >= $total_usuarios;

        $other_returns["enviados"] = $enviados;
        $other_returns["errores"] = $errores;
        $other_returns["total"] = $total_usuarios;
        $other_returns["procesados"] = $procesados;
        $other_returns["terminado"] = $terminado;
        $other_returns["detalles"] = $detalles;

        return true;
    }, true);

    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "¡Notificaciones enviadas!",
                        "message" => "Procesando envío masivo de notificaciones",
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
                                    "RUTA_SERVICIO" => "POST::/notificaciones/enviar-masivo/",
                                    "UBICACION_ARCHIVO" => "custom-blogui.php",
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
                            "title" =>  "No se pudieron enviar las notificaciones",
                            "message" => "No se pudieron enviar las notificaciones <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
                        ];
        }
        else
        {
            $response = [
                            "response" => "error",
                            "title" => "No se pudieron enviar las notificaciones",
                            "message" => "No se pudieron enviar las notificaciones. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
                        ];
        }
    }

    print_r(json_encode($response, JSON_UNESCAPED_UNICODE));
}, $entidad."_notificaciones_enviar_masivo");

?>
